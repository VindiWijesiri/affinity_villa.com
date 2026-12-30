<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/pdf_invoice.php';
requireAdmin();

$pdo = getDB();
if (!$pdo) {
    http_response_code(503);
    exit('Database offline.');
}

ensureInvoiceTables($pdo);

$invoiceId = (int)($_GET['id'] ?? 0);
if ($invoiceId <= 0) {
    http_response_code(400);
    exit('Missing invoice ID.');
}

$stmt = $pdo->prepare("
    SELECT b.booking_ref, b.check_in, b.check_out, b.total_nights, b.total_price, b.guests, v.name AS villa_name, i.*
    FROM invoices i
    JOIN bookings b ON b.id = i.booking_id
    JOIN villas v ON v.id = b.villa_id
    WHERE i.id = :id
    LIMIT 1
");
$stmt->execute([':id' => $invoiceId]);
$row = $stmt->fetch();

if (!$row) {
    http_response_code(404);
    exit('Invoice not found.');
}

$selectedIds = json_decode((string)($row['bank_account_ids'] ?? '[]'), true);
if (!is_array($selectedIds)) {
    $selectedIds = [];
}
$selectedIds = array_map('intval', $selectedIds);

$allBanks = getBankAccounts($pdo, false);
$chosenBanks = [];
if (!empty($selectedIds)) {
    foreach ($allBanks as $acct) {
        if (in_array((int)$acct['id'], $selectedIds, true)) {
            $chosenBanks[] = $acct;
        }
    }
}
if (empty($chosenBanks)) {
    $chosenBanks = getBankAccounts($pdo, true);
}

$pdfBinary = generateInvoicePdf($row, $row, $chosenBanks);
$safeNo = preg_replace('/[^A-Za-z0-9_-]+/', '-', (string)$row['invoice_number']);
$filename = 'Affinity-Villa-Invoice-' . $safeNo . '.pdf';
$disposition = !empty($_GET['download']) ? 'attachment' : 'inline';

header('Content-Type: application/pdf');
header('Content-Disposition: ' . $disposition . '; filename="' . $filename . '"');
header('Content-Length: ' . strlen($pdfBinary));
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

echo $pdfBinary;
exit;
