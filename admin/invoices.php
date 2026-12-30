<?php
$pageTitle = 'Invoices — Affinity Villa Admin';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/pdf_invoice.php';
requireAdmin();

$pdo = getDB();
if ($pdo) {
    ensureInvoiceTables($pdo);
}

$bankAccounts = $pdo ? getBankAccounts($pdo, true) : [];

// Fetch bookings with latest invoice metadata
$bookings = $pdo ? $pdo->query("
    SELECT b.*,
           u.full_name,
           u.email,
           u.phone,
           v.name AS villa_name,
           (SELECT i.id FROM invoices i WHERE i.booking_id = b.id ORDER BY i.id DESC LIMIT 1) AS invoice_id,
           (SELECT i.invoice_number FROM invoices i WHERE i.booking_id = b.id ORDER BY i.id DESC LIMIT 1) AS invoice_number,
           (SELECT i.sent_at FROM invoices i WHERE i.booking_id = b.id ORDER BY i.id DESC LIMIT 1) AS invoice_sent_at
    FROM bookings b
    JOIN users u ON u.id = b.user_id
    JOIN villas v ON v.id = b.villa_id
    ORDER BY b.created_at DESC
")->fetchAll() : [];

// Handle Save / Download / Send PDF Invoice
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $bookingId = (int)($_POST['booking_id'] ?? 0);
    $action    = (string)($_POST['action'] ?? 'send');

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid security token.');
        header('Location: ' . url('admin/invoices.php' . ($bookingId > 0 ? '?booking_id=' . $bookingId : '')));
        exit;
    }

    // Fetch authoritative booking record
    $bStmt = $pdo->prepare("
        SELECT b.*, u.full_name, u.email, u.phone, v.name AS villa_name
        FROM bookings b
        JOIN users u ON u.id = b.user_id
        JOIN villas v ON v.id = b.villa_id
        WHERE b.id = :id
        LIMIT 1
    ");
    $bStmt->execute([':id' => $bookingId]);
    $bookingRow = $bStmt->fetch();

    if (!$bookingRow) {
        setFlash('error', 'Selected booking was not found.');
        header('Location: ' . url('admin/invoices.php'));
        exit;
    }

    $guestName   = trim((string)($_POST['guest_name'] ?? ''));
    $guestEmail  = trim((string)($_POST['guest_email'] ?? ''));
    $guestPhone  = trim((string)($_POST['guest_contact'] ?? ''));
    $guestIdNo   = trim((string)($_POST['guest_identity_no'] ?? ''));
    $adults      = max(0, (int)($_POST['adults'] ?? 1));
    $kids        = max(0, (int)($_POST['kids'] ?? 0));
    $dueHours    = max(1, min(168, (int)($_POST['payment_due_hours'] ?? 24)));
    $totalRaw    = str_replace([',', ' '], '', trim((string)($_POST['total_amount'] ?? '0')));
    $advanceRaw  = str_replace([',', ' '], '', trim((string)($_POST['advance_amount'] ?? '0')));
    $totalAmt    = round(max(0, (float)$totalRaw), 2);
    $advanceAmt  = round(max(0, min($totalAmt, (float)$advanceRaw)), 2);
    $balanceAmt  = round(max(0, $totalAmt - $advanceAmt), 2);
    $notes       = trim((string)($_POST['notes'] ?? ''));

    $selectedBankIds = array_values(array_unique(array_filter(array_map('intval', (array)($_POST['bank_account_ids'] ?? [])))));

    if ($guestName === '' || !filter_var($guestEmail, FILTER_VALIDATE_EMAIL)) {
        setFlash('error', 'Please enter a valid Guest Name and Email Address.');
        header('Location: ' . url('admin/invoices.php?booking_id=' . $bookingId));
        exit;
    }
    if (($adults + $kids) < 1) {
        setFlash('error', 'No. of pax (Adults + Kids) must be at least 1.');
        header('Location: ' . url('admin/invoices.php?booking_id=' . $bookingId));
        exit;
    }
    if ($totalAmt <= 0) {
        setFlash('error', 'Total amount must be greater than zero.');
        header('Location: ' . url('admin/invoices.php?booking_id=' . $bookingId));
        exit;
    }

    // Resolve chosen bank accounts
    $chosenBanks = [];
    foreach ($bankAccounts as $acct) {
        if (in_array((int)$acct['id'], $selectedBankIds, true)) {
            $chosenBanks[] = $acct;
        }
    }
    $bankIdsJson = json_encode($selectedBankIds);

    // Upsert invoice record for this booking
    $existingStmt = $pdo->prepare("SELECT * FROM invoices WHERE booking_id = :bid ORDER BY id DESC LIMIT 1");
    $existingStmt->execute([':bid' => $bookingId]);
    $existingInv = $existingStmt->fetch();

    if ($existingInv) {
        $invoiceId = (int)$existingInv['id'];
        $invoiceNo = (string)$existingInv['invoice_number'];
        $upd = $pdo->prepare("
            UPDATE invoices
            SET guest_name = :guest_name,
                guest_email = :guest_email,
                guest_contact = :guest_contact,
                guest_identity_no = :guest_identity_no,
                adults = :adults,
                kids = :kids,
                total_amount = :total_amount,
                advance_amount = :advance_amount,
                balance_amount = :balance_amount,
                payment_due_hours = :due_hours,
                bank_account_ids = :bank_ids,
                notes = :notes
            WHERE id = :id
        ");
        $upd->execute([
            ':guest_name'        => $guestName,
            ':guest_email'       => $guestEmail,
            ':guest_contact'     => $guestPhone,
            ':guest_identity_no' => $guestIdNo,
            ':adults'            => $adults,
            ':kids'              => $kids,
            ':total_amount'      => $totalAmt,
            ':advance_amount'    => $advanceAmt,
            ':balance_amount'    => $balanceAmt,
            ':due_hours'         => $dueHours,
            ':bank_ids'          => $bankIdsJson,
            ':notes'             => $notes,
            ':id'                => $invoiceId,
        ]);
    } else {
        $invoiceNo = generateInvoiceNumber($pdo, (string)$bookingRow['booking_ref']);
        $ins = $pdo->prepare("
            INSERT INTO invoices (
                invoice_number, booking_id, guest_name, guest_email, guest_contact,
                guest_identity_no, adults, kids, total_amount, advance_amount,
                balance_amount, payment_due_hours, bank_account_ids, notes
            ) VALUES (
                :inv_no, :bid, :guest_name, :guest_email, :guest_contact,
                :guest_identity_no, :adults, :kids, :total_amount, :advance_amount,
                :balance_amount, :due_hours, :bank_ids, :notes
            )
        ");
        $ins->execute([
            ':inv_no'            => $invoiceNo,
            ':bid'               => $bookingId,
            ':guest_name'        => $guestName,
            ':guest_email'       => $guestEmail,
            ':guest_contact'     => $guestPhone,
            ':guest_identity_no' => $guestIdNo,
            ':adults'            => $adults,
            ':kids'              => $kids,
            ':total_amount'      => $totalAmt,
            ':advance_amount'    => $advanceAmt,
            ':balance_amount'    => $balanceAmt,
            ':due_hours'         => $dueHours,
            ':bank_ids'          => $bankIdsJson,
            ':notes'             => $notes,
        ]);
        $invoiceId = (int)$pdo->lastInsertId();
    }

    // Fetch saved invoice for PDF generation
    $invFetch = $pdo->prepare("SELECT * FROM invoices WHERE id = :id LIMIT 1");
    $invFetch->execute([':id' => $invoiceId]);
    $invoiceData = $invFetch->fetch();

    if ($action === 'download') {
        $pdfBinary = generateInvoicePdf($invoiceData, $bookingRow, $chosenBanks);
        $safeNo = preg_replace('/[^A-Za-z0-9_-]+/', '-', $invoiceNo);
        $filename = 'Affinity-Villa-Invoice-' . $safeNo . '.pdf';
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdfBinary));
        header('Cache-Control: private, max-age=0, must-revalidate');
        echo $pdfBinary;
        exit;
    }

    if ($action === 'save') {
        setFlash('success', "Invoice {$invoiceNo} saved as draft. You can preview the PDF or email it to the guest anytime.");
        header('Location: ' . url('admin/invoices.php?booking_id=' . $bookingId));
        exit;
    }

    // Default action: send PDF invoice via email
    $pdfBinary = generateInvoicePdf($invoiceData, $bookingRow, $chosenBanks);
    $mailResult = sendInvoiceEmail($invoiceData, $bookingRow, $chosenBanks, $pdfBinary);

    if ($mailResult['ok']) {
        $mark = $pdo->prepare("UPDATE invoices SET sent_at = NOW() WHERE id = :id");
        $mark->execute([':id' => $invoiceId]);
        setFlash('success', "PDF Invoice {$invoiceNo} emailed to {$guestEmail} successfully!");
    } else {
        error_log('Affinity Villa invoice mail failed [' . $invoiceNo . ']: ' . ($mailResult['error'] ?? 'unknown'));
        setFlash('error', "Invoice {$invoiceNo} was saved, but the email could not be sent: " . ($mailResult['error'] ?? 'SMTP error'));
    }

    header('Location: ' . url('admin/invoices.php?booking_id=' . $bookingId));
    exit;
}

// Selected booking for invoice builder
$selectedBookingId = (int)($_GET['booking_id'] ?? 0);
$selectedBooking = null;
$selectedInvoice = null;
foreach ($bookings as $b) {
    if ((int)$b['id'] === $selectedBookingId) {
        $selectedBooking = $b;
        break;
    }
}
if ($selectedBooking && $pdo) {
    $invStmt = $pdo->prepare("SELECT * FROM invoices WHERE booking_id = :bid ORDER BY id DESC LIMIT 1");
    $invStmt->execute([':bid' => $selectedBookingId]);
    $selectedInvoice = $invStmt->fetch() ?: null;
}

// Pre-fill form defaults
$formDefaults = [];
$defaultBankIds = [];
foreach ($bankAccounts as $acct) {
    if (!empty($acct['is_default'])) {
        $defaultBankIds[] = (int)$acct['id'];
    }
}
if (empty($defaultBankIds) && !empty($bankAccounts)) {
    $defaultBankIds[] = (int)$bankAccounts[0]['id'];
}

if ($selectedBooking) {
    $totalDefault = $selectedInvoice ? (float)$selectedInvoice['total_amount'] : (float)$selectedBooking['total_price'];
    $advDefault   = $selectedInvoice ? (float)$selectedInvoice['advance_amount'] : round($totalDefault * 0.5, 2);
    $savedBankIds = $selectedInvoice ? json_decode((string)($selectedInvoice['bank_account_ids'] ?? '[]'), true) : null;
    $checkedBanks = is_array($savedBankIds) && !empty($savedBankIds) ? array_map('intval', $savedBankIds) : $defaultBankIds;

    $formDefaults = [
        'guest_name'        => (string)($selectedInvoice['guest_name'] ?? $selectedBooking['full_name']),
        'guest_email'       => (string)($selectedInvoice['guest_email'] ?? $selectedBooking['email']),
        'guest_contact'     => (string)($selectedInvoice['guest_contact'] ?? ($selectedBooking['phone'] ?? '')),
        'guest_identity_no' => (string)(!empty($selectedInvoice['guest_identity_no']) ? $selectedInvoice['guest_identity_no'] : ($selectedBooking['guest_identity_no'] ?? '')),
        'adults'            => $selectedInvoice ? (int)$selectedInvoice['adults'] : max(1, (int)$selectedBooking['guests']),
        'kids'              => $selectedInvoice ? (int)$selectedInvoice['kids'] : 0,
        'total_amount'      => $totalDefault,
        'advance_amount'    => $advDefault,
        'payment_due_hours' => $selectedInvoice ? (int)$selectedInvoice['payment_due_hours'] : 24,
        'notes'             => (string)($selectedInvoice['notes'] ?? ($selectedBooking['special_requests'] ?? '')),
        'bank_ids'          => $checkedBanks,
    ];
}

// Fetch invoice history
$invoices = $pdo ? $pdo->query("
    SELECT i.*, b.booking_ref, b.check_in, b.check_out
    FROM invoices i
    JOIN bookings b ON b.id = i.booking_id
    ORDER BY i.updated_at DESC
")->fetchAll() : [];

$adminPage = 'invoices';
$adminTitle = 'Invoices';
$adminSubtitle = 'Generate and email PDF reservation invoices requesting 24-hour bank transfer advance payment';
require_once __DIR__ . '/includes/admin_header.php';
?>

<?php if (empty($bankAccounts)): ?>
  <div class="alert alert-warning" style="justify-content:space-between;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:10px;">
      <i class="fa-solid fa-building-columns"></i>
      <span><strong>No bank account configured yet.</strong> Add your bank transfer details so they appear on customer PDF invoices.</span>
    </div>
    <a href="<?= e(url('admin/bank-accounts.php')) ?>" class="btn btn-primary btn-sm">
      <i class="fa-solid fa-plus"></i> Add Bank Account
    </a>
  </div>
<?php endif; ?>

<?php if ($selectedBooking): ?>
<div class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2>
        <?= $selectedInvoice ? 'Edit &amp; Resend Invoice ' . e((string)$selectedInvoice['invoice_number']) : 'Create &amp; Send PDF Invoice' ?>
        — <?= e((string)$selectedBooking['booking_ref']) ?>
      </h2>
      <p>
        <?= e((string)$selectedBooking['villa_name']) ?> ·
        Check-in: <strong><?= e((string)$selectedBooking['check_in']) ?></strong> ·
        Check-out: <strong><?= e((string)$selectedBooking['check_out']) ?></strong> ·
        <?= (int)$selectedBooking['total_nights'] ?> night<?= (int)$selectedBooking['total_nights'] === 1 ? '' : 's' ?>
      </p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <?php if ($selectedInvoice): ?>
        <a href="<?= e(url('admin/invoice-pdf.php?id=' . (int)$selectedInvoice['id'])) ?>" target="_blank" class="btn btn-outline-green btn-sm">
          <i class="fa-regular fa-file-pdf"></i> View PDF
        </a>
      <?php endif; ?>
      <a href="<?= e(url('admin/invoices.php')) ?>" class="btn btn-sm" style="background:#fff;color:var(--navy);border:1px solid var(--border);">Close</a>
    </div>
  </div>
  <div class="admin-panel-body">
    <form method="POST" action="" id="invoiceBuilderForm" style="display:grid;gap:20px;">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="booking_id" value="<?= (int)$selectedBooking['id'] ?>">

      <!-- Guest Details -->
      <div>
        <h3 style="font-family:var(--font-sans);font-size:0.95rem;color:var(--navy);margin-bottom:12px;">
          <i class="fa-regular fa-user" style="color:var(--green);margin-right:6px;"></i> Guest Details (Shown on PDF)
        </h3>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;">
          <div>
            <label class="form-label" for="guest_name">Guest Name *</label>
            <input type="text" id="guest_name" name="guest_name" class="form-control" value="<?= e($formDefaults['guest_name']) ?>" required>
          </div>
          <div>
            <label class="form-label" for="guest_email">Guest Email *</label>
            <input type="email" id="guest_email" name="guest_email" class="form-control" value="<?= e($formDefaults['guest_email']) ?>" required>
          </div>
          <div>
            <label class="form-label" for="guest_contact">Guest Contact No *</label>
            <input type="text" id="guest_contact" name="guest_contact" class="form-control" placeholder="+94 77 ..." value="<?= e($formDefaults['guest_contact']) ?>" required>
          </div>
          <div>
            <label class="form-label" for="guest_identity_no">Guest Identity No (NIC / Passport) *</label>
            <input type="text" id="guest_identity_no" name="guest_identity_no" class="form-control" placeholder="e.g. 951234567V or N1234567" value="<?= e($formDefaults['guest_identity_no']) ?>" required>
          </div>
        </div>
      </div>

      <!-- Reservation & Pax -->
      <div>
        <h3 style="font-family:var(--font-sans);font-size:0.95rem;color:var(--navy);margin-bottom:12px;">
          <i class="fa-solid fa-users" style="color:var(--green);margin-right:6px;"></i> Reservation Dates &amp; No. of Pax
        </h3>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;align-items:end;">
          <div>
            <label class="form-label">Check-in Date</label>
            <input type="text" class="form-control" value="<?= e((string)$selectedBooking['check_in']) ?>" readonly style="background:#f8faf9;">
          </div>
          <div>
            <label class="form-label">Check-out Date</label>
            <input type="text" class="form-control" value="<?= e((string)$selectedBooking['check_out']) ?>" readonly style="background:#f8faf9;">
          </div>
          <div>
            <label class="form-label" for="adults">Adults *</label>
            <input type="number" id="adults" name="adults" class="form-control" min="0" max="20" value="<?= (int)$formDefaults['adults'] ?>" required>
          </div>
          <div>
            <label class="form-label" for="kids">Kids *</label>
            <input type="number" id="kids" name="kids" class="form-control" min="0" max="20" value="<?= (int)$formDefaults['kids'] ?>" required>
          </div>
          <div style="padding:11px 14px;border-radius:12px;background:var(--mint-soft);border:1px solid var(--border);font-size:0.9rem;">
            <span style="color:var(--text-light);display:block;font-size:0.74rem;font-weight:700;text-transform:uppercase;">Total Pax</span>
            <strong id="totalPaxReadout" style="color:var(--navy);font-size:1.05rem;"><?= (int)$formDefaults['adults'] + (int)$formDefaults['kids'] ?> Guests</strong>
          </div>
        </div>
      </div>

      <!-- Payment Breakdown -->
      <div>
        <h3 style="font-family:var(--font-sans);font-size:0.95rem;color:var(--navy);margin-bottom:12px;">
          <i class="fa-solid fa-money-bill-transfer" style="color:var(--green);margin-right:6px;"></i> Advance Payment &amp; Balance on Arrival (Bank Transfer Only)
        </h3>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;align-items:end;">
          <div>
            <label class="form-label" for="total_amount">Total Amount (LKR) *</label>
            <input type="number" id="total_amount" name="total_amount" class="form-control" min="1" step="0.01" value="<?= e(number_format((float)$formDefaults['total_amount'], 2, '.', '')) ?>" required>
          </div>
          <div>
            <label class="form-label" for="advance_amount">Advance Payment Requested (LKR) *</label>
            <input type="number" id="advance_amount" name="advance_amount" class="form-control" min="0" step="0.01" value="<?= e(number_format((float)$formDefaults['advance_amount'], 2, '.', '')) ?>" required>
          </div>
          <div>
            <label class="form-label" for="payment_due_hours">Pay Advance Within (Hours)</label>
            <input type="number" id="payment_due_hours" name="payment_due_hours" class="form-control" min="1" max="168" value="<?= (int)$formDefaults['payment_due_hours'] ?>" required>
          </div>
          <div style="padding:11px 14px;border-radius:12px;background:#0b2239;color:#fff;">
            <span style="display:block;font-size:0.72rem;font-weight:700;text-transform:uppercase;color:rgba(255,255,255,0.72);">Balance on Arrival</span>
            <strong id="balanceReadout" style="font-size:1.1rem;color:#8ce67c;">LKR <?= number_format(max(0, (float)$formDefaults['total_amount'] - (float)$formDefaults['advance_amount']), 2) ?></strong>
          </div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;align-items:center;">
          <span style="font-size:0.8rem;color:var(--text-light);font-weight:700;">Quick advance:</span>
          <button type="button" class="btn btn-sm js-adv-pct" data-pct="30" style="background:var(--mint-soft);color:var(--navy);border:1px solid var(--border);">30%</button>
          <button type="button" class="btn btn-sm js-adv-pct" data-pct="50" style="background:var(--mint-soft);color:var(--navy);border:1px solid var(--border);">50%</button>
          <button type="button" class="btn btn-sm js-adv-pct" data-pct="100" style="background:var(--mint-soft);color:var(--navy);border:1px solid var(--border);">100% Full</button>
        </div>
      </div>

      <!-- Bank Accounts Selection -->
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
          <h3 style="font-family:var(--font-sans);font-size:0.95rem;color:var(--navy);margin:0;">
            <i class="fa-solid fa-building-columns" style="color:var(--green);margin-right:6px;"></i> Bank Account Details on Invoice
          </h3>
          <a href="<?= e(url('admin/bank-accounts.php')) ?>" style="font-size:0.82rem;color:var(--green-dark);font-weight:700;">
            + Add / Manage Bank Accounts
          </a>
        </div>
        <?php if (empty($bankAccounts)): ?>
          <div style="padding:14px 16px;border-radius:12px;background:#fffbeb;border:1px solid #fde68a;font-size:0.88rem;color:#92400e;">
            No active bank accounts saved. Add one on the <a href="<?= e(url('admin/bank-accounts.php')) ?>" style="color:#92400e;font-weight:700;text-decoration:underline;">Bank Accounts</a> page so your account number prints on the PDF invoice.
          </div>
        <?php else: ?>
          <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:10px;">
            <?php foreach ($bankAccounts as $acct): ?>
              <label style="display:flex;gap:10px;align-items:flex-start;padding:12px 14px;border:1px solid var(--border);border-radius:12px;background:var(--mint-bg);cursor:pointer;">
                <input type="checkbox" name="bank_account_ids[]" value="<?= (int)$acct['id'] ?>" <?= in_array((int)$acct['id'], $formDefaults['bank_ids'], true) ? 'checked' : '' ?> style="margin-top:4px;width:16px;height:16px;accent-color:var(--green);">
                <span style="font-size:0.86rem;line-height:1.4;">
                  <strong style="color:var(--navy);display:block;"><?= e((string)$acct['bank_name']) ?><?= !empty($acct['branch']) ? ' — ' . e((string)$acct['branch']) : '' ?></strong>
                  <?= e((string)$acct['account_name']) ?><br>
                  <strong><?= e((string)$acct['account_number']) ?></strong>
                </span>
              </label>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Notes -->
      <div>
        <label class="form-label" for="notes">Special Requests / Additional Invoice Notes (optional)</label>
        <textarea id="notes" name="notes" rows="2" class="form-control" placeholder="e.g. Early check-in request, in-house chef meals arranged separately..."><?= e($formDefaults['notes']) ?></textarea>
      </div>

      <div style="display:flex;gap:10px;flex-wrap:wrap;padding-top:6px;border-top:1px solid var(--border);">
        <button type="submit" name="action" value="send" class="btn btn-primary">
          <i class="fa-regular fa-paper-plane"></i> Send PDF Invoice via Email
        </button>
        <button type="submit" name="action" value="download" class="btn btn-outline-green">
          <i class="fa-solid fa-file-arrow-down"></i> Save &amp; Download PDF
        </button>
        <button type="submit" name="action" value="save" class="btn" style="background:#fff;color:var(--navy);border:1px solid var(--border);">
          <i class="fa-solid fa-floppy-disk"></i> Save Draft
        </button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- Bookings List: Choose a booking to invoice -->
<div class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2>Booked Customers</h2>
      <p>Select a booking to generate, preview PDF, and email an invoice</p>
    </div>
    <a href="<?= e(url('admin/bank-accounts.php')) ?>" class="btn btn-outline-green btn-sm">
      <i class="fa-solid fa-building-columns"></i> Bank Accounts
    </a>
  </div>
  <div class="admin-panel-body">
    <?php if (empty($bookings)): ?>
      <div class="admin-empty">
        <i class="fa-regular fa-calendar"></i>
        <p>No bookings recorded yet.</p>
      </div>
    <?php else: ?>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Ref</th>
              <th>Guest</th>
              <th>Check-in / Out</th>
              <th>Pax</th>
              <th>Total (LKR)</th>
              <th>Invoice</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bookings as $b): ?>
              <tr>
                <td><strong><?= e((string)$b['booking_ref']) ?></strong></td>
                <td>
                  <?= e((string)$b['full_name']) ?><br>
                  <small style="color:var(--text-light);"><?= e((string)$b['email']) ?></small>
                </td>
                <td><?= e((string)$b['check_in']) ?> → <?= e((string)$b['check_out']) ?></td>
                <td><?= (int)$b['guests'] ?></td>
                <td><strong><?= number_format((float)$b['total_price']) ?></strong></td>
                <td>
                  <?php if (!empty($b['invoice_sent_at'])): ?>
                    <span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:0.74rem;font-weight:700;background:#e6f6ec;color:#166534;">
                      Sent (<?= e((string)$b['invoice_number']) ?>)
                    </span>
                  <?php elseif (!empty($b['invoice_id'])): ?>
                    <span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:0.74rem;font-weight:700;background:#fffbeb;color:#92400e;">
                      Draft (<?= e((string)$b['invoice_number']) ?>)
                    </span>
                  <?php else: ?>
                    <span style="font-size:0.8rem;color:var(--text-light);">Not created</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div style="display:flex;gap:6px;flex-wrap:wrap;">
                    <a href="<?= e(url('admin/invoices.php?booking_id=' . (int)$b['id'])) ?>" class="btn btn-primary btn-sm">
                      <i class="fa-solid fa-file-invoice-dollar"></i> <?= !empty($b['invoice_id']) ? 'Edit / Send' : 'Send Invoice' ?>
                    </a>
                    <?php if (!empty($b['invoice_id'])): ?>
                      <a href="<?= e(url('admin/invoice-pdf.php?id=' . (int)$b['invoice_id'] . '&download=1')) ?>" class="btn btn-outline-green btn-sm" title="Download PDF">
                        <i class="fa-regular fa-file-pdf"></i>
                      </a>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Saved / Sent Invoices History -->
<?php if (!empty($invoices)): ?>
<div class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2>Invoice History</h2>
      <p><?= count($invoices) ?> invoice<?= count($invoices) === 1 ? '' : 's' ?> generated</p>
    </div>
  </div>
  <div class="admin-panel-body">
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Invoice No</th>
            <th>Booking Ref</th>
            <th>Guest &amp; ID</th>
            <th>Pax</th>
            <th>Advance (LKR)</th>
            <th>Balance (LKR)</th>
            <th>Sent At</th>
            <th>PDF</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($invoices as $inv): ?>
            <tr>
              <td><strong><?= e((string)$inv['invoice_number']) ?></strong></td>
              <td><?= e((string)$inv['booking_ref']) ?></td>
              <td>
                <?= e((string)$inv['guest_name']) ?><br>
                <small style="color:var(--text-light);"><?= e((string)($inv['guest_identity_no'] ?: 'No ID')) ?></small>
              </td>
              <td><?= (int)$inv['adults'] ?>A / <?= (int)$inv['kids'] ?>K</td>
              <td><strong style="color:var(--green-dark);"><?= number_format((float)$inv['advance_amount'], 2) ?></strong></td>
              <td><?= number_format((float)$inv['balance_amount'], 2) ?></td>
              <td><?= !empty($inv['sent_at']) ? e((string)$inv['sent_at']) : '<span style="color:var(--text-light);">Draft</span>' ?></td>
              <td>
                <a href="<?= e(url('admin/invoice-pdf.php?id=' . (int)$inv['id'])) ?>" target="_blank" class="btn btn-outline-green btn-sm">View</a>
                <a href="<?= e(url('admin/invoice-pdf.php?id=' . (int)$inv['id'] . '&download=1')) ?>" class="btn btn-sm" style="background:var(--mint-soft);color:var(--navy);border:1px solid var(--border);">PDF</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const adultsEl = document.getElementById('adults');
  const kidsEl   = document.getElementById('kids');
  const paxEl    = document.getElementById('totalPaxReadout');
  const totalEl  = document.getElementById('total_amount');
  const advEl    = document.getElementById('advance_amount');
  const balEl    = document.getElementById('balanceReadout');

  const updatePax = () => {
    if (!adultsEl || !kidsEl || !paxEl) return;
    const sum = (parseInt(adultsEl.value || '0', 10) || 0) + (parseInt(kidsEl.value || '0', 10) || 0);
    paxEl.textContent = `${sum} ${sum === 1 ? 'Guest' : 'Guests'}`;
  };

  const formatLkrNum = (n) => n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

  const updateBalance = () => {
    if (!totalEl || !advEl || !balEl) return;
    const total = parseFloat(totalEl.value || '0') || 0;
    const adv   = parseFloat(advEl.value || '0') || 0;
    const bal   = Math.max(0, total - adv);
    balEl.textContent = `LKR ${formatLkrNum(bal)}`;
  };

  adultsEl?.addEventListener('input', updatePax);
  kidsEl?.addEventListener('input', updatePax);
  totalEl?.addEventListener('input', updateBalance);
  advEl?.addEventListener('input', updateBalance);

  document.querySelectorAll('.js-adv-pct').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!totalEl || !advEl) return;
      const pct = parseFloat(btn.dataset.pct || '50');
      const total = parseFloat(totalEl.value || '0') || 0;
      advEl.value = (total * (pct / 100)).toFixed(2);
      updateBalance();
    });
  });
});
</script>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
