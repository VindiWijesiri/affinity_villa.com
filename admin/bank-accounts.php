<?php
$pageTitle = 'Bank Accounts — Affinity Villa Admin';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pdo = getDB();
if ($pdo) {
    ensureInvoiceTables($pdo);
}

$editingAccount = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid security token.');
        header('Location: ' . url('admin/bank-accounts.php'));
        exit;
    }

    $action = (string)($_POST['action'] ?? 'save');

    if ($action === 'delete' && isset($_POST['account_id'])) {
        $stmt = $pdo->prepare("DELETE FROM bank_accounts WHERE id = :id");
        $stmt->execute([':id' => (int)$_POST['account_id']]);
        setFlash('success', 'Bank account removed.');
    } elseif ($action === 'set_default' && isset($_POST['account_id'])) {
        $pdo->exec("UPDATE bank_accounts SET is_default = 0");
        $stmt = $pdo->prepare("UPDATE bank_accounts SET is_default = 1, is_active = 1 WHERE id = :id");
        $stmt->execute([':id' => (int)$_POST['account_id']]);
        setFlash('success', 'Default bank account updated.');
    } elseif ($action === 'toggle_active' && isset($_POST['account_id'])) {
        $stmt = $pdo->prepare("UPDATE bank_accounts SET is_active = IF(is_active = 1, 0, 1) WHERE id = :id");
        $stmt->execute([':id' => (int)$_POST['account_id']]);
        setFlash('success', 'Bank account status updated.');
    } elseif ($action === 'save') {
        $accountId  = (int)($_POST['account_id'] ?? 0);
        $bankName   = trim((string)($_POST['bank_name'] ?? ''));
        $branch     = trim((string)($_POST['branch'] ?? ''));
        $acctName   = trim((string)($_POST['account_name'] ?? ''));
        $acctNumber = trim((string)($_POST['account_number'] ?? ''));
        $swiftCode  = trim((string)($_POST['swift_code'] ?? ''));
        $isDefault  = !empty($_POST['is_default']) ? 1 : 0;

        if ($bankName === '' || $acctName === '' || $acctNumber === '') {
            setFlash('error', 'Please fill in Bank Name, Account Holder Name, and Account Number.');
        } else {
            if ($isDefault) {
                $pdo->exec("UPDATE bank_accounts SET is_default = 0");
            }

            if ($accountId > 0) {
                $stmt = $pdo->prepare("
                    UPDATE bank_accounts
                    SET bank_name = :bank_name,
                        branch = :branch,
                        account_name = :account_name,
                        account_number = :account_number,
                        swift_code = :swift_code,
                        is_default = :is_default
                    WHERE id = :id
                ");
                $stmt->execute([
                    ':bank_name'      => $bankName,
                    ':branch'         => $branch,
                    ':account_name'   => $acctName,
                    ':account_number' => $acctNumber,
                    ':swift_code'     => $swiftCode,
                    ':is_default'     => $isDefault,
                    ':id'             => $accountId,
                ]);
                setFlash('success', 'Bank account updated.');
            } else {
                // First bank account automatically becomes default
                $existingCount = (int)$pdo->query("SELECT COUNT(*) FROM bank_accounts")->fetchColumn();
                if ($existingCount === 0) {
                    $isDefault = 1;
                }
                $stmt = $pdo->prepare("
                    INSERT INTO bank_accounts (bank_name, branch, account_name, account_number, swift_code, is_active, is_default)
                    VALUES (:bank_name, :branch, :account_name, :account_number, :swift_code, 1, :is_default)
                ");
                $stmt->execute([
                    ':bank_name'      => $bankName,
                    ':branch'         => $branch,
                    ':account_name'   => $acctName,
                    ':account_number' => $acctNumber,
                    ':swift_code'     => $swiftCode,
                    ':is_default'     => $isDefault,
                ]);
                setFlash('success', 'Bank account added successfully.');
            }
        }
    }

    header('Location: ' . url('admin/bank-accounts.php'));
    exit;
}

$accounts = $pdo ? getBankAccounts($pdo, false) : [];
if ($pdo && isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    foreach ($accounts as $acct) {
        if ((int)$acct['id'] === $editId) {
            $editingAccount = $acct;
            break;
        }
    }
}

$adminPage = 'bank-accounts';
$adminTitle = 'Bank Accounts';
$adminSubtitle = 'Manage bank transfer details shown on guest PDF invoices';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2><?= $editingAccount ? 'Edit Bank Account' : 'Add Bank Account' ?></h2>
      <p>These bank transfer details can be selected when generating and emailing PDF invoices to customers.</p>
    </div>
    <a href="<?= e(url('admin/invoices.php')) ?>" class="btn btn-outline-green btn-sm">
      <i class="fa-solid fa-file-invoice-dollar"></i> Go to Invoices
    </a>
  </div>
  <div class="admin-panel-body">
    <form method="POST" action="" style="display:grid;gap:16px;max-width:760px;">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="account_id" value="<?= (int)($editingAccount['id'] ?? 0) ?>">

      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;">
        <div>
          <label class="form-label" for="bank_name">Bank Name *</label>
          <input type="text" id="bank_name" name="bank_name" class="form-control" placeholder="e.g. Commercial Bank of Ceylon" value="<?= e((string)($editingAccount['bank_name'] ?? '')) ?>" required>
        </div>
        <div>
          <label class="form-label" for="branch">Branch</label>
          <input type="text" id="branch" name="branch" class="form-control" placeholder="e.g. Hatton Branch" value="<?= e((string)($editingAccount['branch'] ?? '')) ?>">
        </div>
      </div>

      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;">
        <div>
          <label class="form-label" for="account_name">Account Holder Name *</label>
          <input type="text" id="account_name" name="account_name" class="form-control" placeholder="e.g. Affinity Villa Dikoya" value="<?= e((string)($editingAccount['account_name'] ?? '')) ?>" required>
        </div>
        <div>
          <label class="form-label" for="account_number">Account Number *</label>
          <input type="text" id="account_number" name="account_number" class="form-control" placeholder="e.g. 1000 1234 5678" value="<?= e((string)($editingAccount['account_number'] ?? '')) ?>" required>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;align-items:end;">
        <div>
          <label class="form-label" for="swift_code">SWIFT / Bank Code (optional)</label>
          <input type="text" id="swift_code" name="swift_code" class="form-control" placeholder="e.g. CCEYLKLX" value="<?= e((string)($editingAccount['swift_code'] ?? '')) ?>">
        </div>
        <div style="padding-bottom:10px;">
          <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;font-size:0.9rem;font-weight:700;color:var(--navy);">
            <input type="checkbox" name="is_default" value="1" <?= !empty($editingAccount['is_default']) ? 'checked' : '' ?> style="width:17px;height:17px;accent-color:var(--green);">
            Pre-select this account by default on invoices
          </label>
        </div>
      </div>

      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-floppy-disk"></i> <?= $editingAccount ? 'Update Bank Account' : 'Add Bank Account' ?>
        </button>
        <?php if ($editingAccount): ?>
          <a href="<?= e(url('admin/bank-accounts.php')) ?>" class="btn btn-outline-green">Cancel Edit</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<div class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2>Saved Bank Accounts</h2>
      <p><?= count($accounts) ?> account<?= count($accounts) === 1 ? '' : 's' ?> configured</p>
    </div>
  </div>
  <div class="admin-panel-body">
    <?php if (empty($accounts)): ?>
      <div class="admin-empty">
        <i class="fa-solid fa-building-columns"></i>
        <p>No bank accounts added yet. Add one above so it appears on your PDF invoices.</p>
      </div>
    <?php else: ?>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Bank &amp; Branch</th>
              <th>Account Name</th>
              <th>Account Number</th>
              <th>SWIFT / Code</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($accounts as $acct): ?>
              <tr>
                <td>
                  <strong><?= e((string)$acct['bank_name']) ?></strong>
                  <?php if (!empty($acct['branch'])): ?>
                    <br><small style="color:var(--text-light);"><?= e((string)$acct['branch']) ?></small>
                  <?php endif; ?>
                </td>
                <td><?= e((string)$acct['account_name']) ?></td>
                <td><strong><?= e((string)$acct['account_number']) ?></strong></td>
                <td><?= e((string)($acct['swift_code'] ?: '—')) ?></td>
                <td>
                  <?php if (!empty($acct['is_default'])): ?>
                    <span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:0.74rem;font-weight:700;background:#e6f6ec;color:#166534;">Default</span>
                  <?php endif; ?>
                  <span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:0.74rem;font-weight:700;background:<?= !empty($acct['is_active']) ? '#eff6ff' : '#fef2f2' ?>;color:<?= !empty($acct['is_active']) ? '#1d4ed8' : '#991b1b' ?>;">
                    <?= !empty($acct['is_active']) ? 'Active' : 'Hidden' ?>
                  </span>
                </td>
                <td>
                  <div style="display:flex;gap:6px;flex-wrap:wrap;">
                    <a href="<?= e(url('admin/bank-accounts.php?edit=' . (int)$acct['id'])) ?>" class="btn btn-outline-green btn-sm">Edit</a>
                    <?php if (empty($acct['is_default'])): ?>
                      <form method="POST" action="" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="action" value="set_default">
                        <input type="hidden" name="account_id" value="<?= (int)$acct['id'] ?>">
                        <button type="submit" class="btn btn-sm" style="background:var(--mint-soft);color:var(--navy);border:1px solid var(--border);">Set Default</button>
                      </form>
                    <?php endif; ?>
                    <form method="POST" action="" style="display:inline;">
                      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                      <input type="hidden" name="action" value="toggle_active">
                      <input type="hidden" name="account_id" value="<?= (int)$acct['id'] ?>">
                      <button type="submit" class="btn btn-sm" style="background:#fff;color:var(--navy);border:1px solid var(--border);">
                        <?= !empty($acct['is_active']) ? 'Hide' : 'Show' ?>
                      </button>
                    </form>
                    <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Delete this bank account?');">
                      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="account_id" value="<?= (int)$acct['id'] ?>">
                      <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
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

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
