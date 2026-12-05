<?php
$pageTitle = 'Hero Banners — Affinity Villa Admin';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pdo = getDB();
ensureBannersTable($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid security token.');
    } elseif (isset($_POST['save_banner_slot'])) {
        $slot = (int)$_POST['save_banner_slot'];
        if ($slot < 1 || $slot > 3) {
            setFlash('error', 'Invalid banner slot.');
        } else {
            $title = trim($_POST['banner_title'] ?? '');
            if (mb_strlen($title) > 120) {
                $title = mb_substr($title, 0, 120);
            }

            $current = $pdo->prepare("SELECT image_path FROM banners WHERE slot = :slot LIMIT 1");
            $current->execute([':slot' => $slot]);
            $row = $current->fetch();
            $imagePath = $row['image_path'] ?? defaultHeroBanners()[$slot - 1]['image_path'];

            if (!empty($_FILES['banner_image']['name'])) {
                $uploaded = uploadBannerImage($_FILES['banner_image'], $slot);
                if ($uploaded === null) {
                    setFlash('error', 'Banner image upload failed. Use JPG, PNG, or WebP under 5MB.');
                    header('Location: ' . url('admin/banners.php'));
                    exit;
                }
                if ($row && str_starts_with($row['image_path'], 'assets/uploads/banners/')) {
                    $oldFile = dirname(__DIR__) . '/' . $row['image_path'];
                    if (is_file($oldFile)) {
                        @unlink($oldFile);
                    }
                }
                $imagePath = $uploaded;
            }

            $stmt = $pdo->prepare("INSERT INTO banners (slot, title, image_path, is_active)
                VALUES (:slot, :title, :image_path, 1)
                ON DUPLICATE KEY UPDATE title = VALUES(title), image_path = VALUES(image_path), is_active = 1");
            $stmt->execute([
                ':slot' => $slot,
                ':title' => $title !== '' ? $title : ('Banner ' . $slot),
                ':image_path' => $imagePath,
            ]);
            setFlash('success', 'Homepage banner ' . $slot . ' saved successfully.');
        }
    }
    header('Location: ' . url('admin/banners.php'));
    exit;
}

$banners = getHeroBanners();

$adminPage = 'banners';
$adminTitle = 'Hero Banners';
$adminSubtitle = 'Manage the 3 rotating homepage banner images';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2>Homepage Hero Slides</h2>
      <p>Upload or replace each banner. Changes appear on the live home page immediately.</p>
    </div>
    <a href="<?= e(url('index.php')) ?>" target="_blank" class="btn btn-outline-green btn-sm">
      <i class="fa-solid fa-eye"></i> Preview Homepage
    </a>
  </div>
  <div class="admin-panel-body">
    <div class="admin-banner-grid">
      <?php foreach ($banners as $banner): ?>
        <?php $slot = (int)$banner['slot']; ?>
        <form method="POST" action="" enctype="multipart/form-data" class="admin-banner-card">
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
          <input type="hidden" name="save_banner_slot" value="<?= $slot ?>">

          <div class="preview">
            <img src="<?= e(url($banner['image_path'])) ?>"
                 alt="<?= e($banner['title'] ?: 'Banner ' . $slot) ?>"
                 onerror="this.src='<?= e(url('assets/images/hero-villa.jpg')) ?>'">
            <span class="slot-pill">Banner <?= $slot ?></span>
          </div>

          <div class="fields">
            <div>
              <label class="form-label" for="banner_title_<?= $slot ?>">Title / Label</label>
              <input type="text"
                     id="banner_title_<?= $slot ?>"
                     name="banner_title"
                     class="form-control"
                     maxlength="120"
                     value="<?= e($banner['title'] ?? '') ?>"
                     placeholder="e.g. Villa Exterior at Dawn">
            </div>
            <div>
              <label class="form-label" for="banner_image_<?= $slot ?>">Replace Image</label>
              <input type="file"
                     id="banner_image_<?= $slot ?>"
                     name="banner_image"
                     class="form-control"
                     accept="image/jpeg,image/png,image/webp">
              <small style="color:var(--text-light);display:block;margin-top:6px;">JPG, PNG or WebP · max 5MB · leave empty to keep current</small>
            </div>
            <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">
              <i class="fa-solid fa-floppy-disk"></i> Save Banner <?= $slot ?>
            </button>
          </div>
        </form>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
