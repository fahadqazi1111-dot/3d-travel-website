<?php
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'Manage Gallery';
$action = $_GET['action'] ?? 'list';
$id = (int) ($_GET['id'] ?? 0);

/* ---------- DELETE ---------- */
if ($action === 'delete' && $id > 0 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (csrf_verify()) {
        $row = qrow('SELECT image FROM gallery WHERE id = ?', [$id]);
        if ($row) {
            delete_upload($row['image']);
            qdelete('gallery', 'id = ?', [$id]);
            flash_set('success', 'Gallery photo delete ho gaya.');
        }
    }
    header('Location: gallery.php');
    exit;
}

/* ---------- SAVE ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_photo'])) {
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid.');
        header('Location: gallery.php');
        exit;
    }
    $data = [
        'title' => trim($_POST['title'] ?? ''),
        'category' => trim($_POST['category'] ?? ''),
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        'status' => isset($_POST['status']) ? 1 : 0,
    ];
    if ($id > 0) {
        $cur = qrow('SELECT image FROM gallery WHERE id = ?', [$id]);
        $data['image'] = $cur['image'];
    } else {
        $data['image'] = null;
        $data['created_at'] = date('Y-m-d H:i:s');
    }
    $up = handle_image_upload('image_upload', 'gal');
    if ($up) {
        if ($id > 0) { delete_upload($data['image']); }
        $data['image'] = $up;
    } elseif (trim($_POST['image_url'] ?? '') !== '') {
        if ($id > 0) { delete_upload($data['image']); }
        $data['image'] = trim($_POST['image_url']);
    }
    if (!$data['image']) {
        flash_set('error', 'Image required hai - upload karein ya URL dein.');
        header('Location: gallery.php?action=' . ($id ? 'edit&id=' . $id : 'new'));
        exit;
    }

    if ($id > 0) {
        qupdate('gallery', $data, 'id = ?', [$id]);
        flash_set('success', 'Photo update ho gaya.');
    } else {
        qinsert('gallery', $data);
        flash_set('success', 'Naya photo gallery mein add ho gaya.');
    }
    header('Location: gallery.php');
    exit;
}

/* ---------- VIEW ---------- */
$photo = null;
if (($action === 'edit' || $action === 'new') && $id > 0) {
    $photo = qrow('SELECT * FROM gallery WHERE id = ?', [$id]);
    if (!$photo) {
        flash_set('error', 'Photo not found.');
        header('Location: gallery.php');
        exit;
    }
}

require __DIR__ . '/includes/admin_header.php';

if ($action === 'edit' || $action === 'new'):
?>
  <div class="a-card">
    <div class="a-card-head">
      <h2><?php echo $photo ? 'Edit Gallery Photo' : 'Add Gallery Photo'; ?></h2>
      <a href="gallery.php" class="btn btn-outline btn-sm">&larr; Back to List</a>
    </div>
    <div class="a-card-body">
      <form method="post" enctype="multipart/form-data" class="a-form">
        <?php echo csrf_field(); ?>
        <div class="a-form-row">
          <div class="a-group">
            <label for="title">Photo Title / Caption</label>
            <input class="a-input" id="title" name="title" value="<?php echo e($photo['title'] ?? ''); ?>" placeholder="e.g. Sunrise at Maldives">
          </div>
          <div class="a-group">
            <label for="category">Category</label>
            <input class="a-input" id="category" name="category" value="<?php echo e($photo['category'] ?? ''); ?>" placeholder="e.g. Tours, Beaches, Mountains">
            <span class="hint">Filter chips isi category se bante hain</span>
          </div>
          <div class="a-group">
            <label for="sort_order">Sort Order</label>
            <input class="a-input" type="number" id="sort_order" name="sort_order" value="<?php echo e($photo['sort_order'] ?? '0'); ?>">
          </div>
        </div>
        <div class="a-form-row">
          <div class="a-group">
            <label for="image_url">Image URL / Path</label>
            <input class="a-input" id="image_url" name="image_url" value="<?php echo e($photo['image'] ?? ''); ?>" placeholder="assets/img/gallery-1.jpg">
            <?php if (!empty($photo['image'])): ?><img src="<?php echo img_url($photo['image']); ?>" alt="" class="img-preview" style="display:block"><?php endif; ?>
          </div>
          <div class="a-group">
            <label for="image_upload">Ya Image Upload Karein <?php echo $photo ? '' : '<span class="req">*</span>'; ?></label>
            <input class="a-input" type="file" id="image_upload" name="image_upload" accept="image/*">
            <span class="hint">JPG/PNG/WebP (max 5MB)</span>
          </div>
        </div>
        <div class="switch-row">
          <div class="s-info"><strong>Published</strong><small>Website gallery mein visible rahega</small></div>
          <label class="switch"><input type="checkbox" name="status" value="1" <?php echo (isset($photo['status']) ? $photo['status'] : 1) ? 'checked' : ''; ?>><span class="slider"></span></label>
        </div>
        <div style="display:flex;gap:10px;">
          <button type="submit" name="save_photo" value="1" class="btn btn-primary"><?php echo $photo ? 'Update Photo' : 'Add Photo'; ?></button>
          <a href="gallery.php" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>

<?php else:
    $photos = qall('SELECT * FROM gallery ORDER BY sort_order ASC, id DESC');
?>
  <div class="a-card">
    <div class="a-card-head">
      <h2>All Gallery Photos (<?php echo count($photos); ?>)</h2>
      <a href="gallery.php?action=new" class="btn btn-primary btn-sm">+ Add New Photo</a>
    </div>
    <div class="a-card-body flush a-table-wrap">
      <?php if (!$photos): ?>
        <div class="empty-note">Gallery khali hai.</div>
      <?php else: ?>
      <table class="a-table">
        <thead><tr><th>Photo</th><th>Title</th><th>Category</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($photos as $p): ?>
          <tr>
            <td><img src="<?php echo img_url($p['image']); ?>" alt="" class="t-img" loading="lazy" style="width:90px;height:56px;"></td>
            <td><span class="t-title"><?php echo e($p['title'] ?: '-'); ?></span></td>
            <td><?php echo e($p['category'] ?: '-'); ?></td>
            <td><?php echo $p['status'] ? '<span class="badge badge-green">Published</span>' : '<span class="badge badge-gray">Hidden</span>'; ?></td>
            <td>
              <div class="row-actions">
                <a href="gallery.php?action=edit&id=<?php echo (int) $p['id']; ?>" class="btn btn-outline btn-sm">Edit</a>
                <form method="post" action="gallery.php?action=delete&id=<?php echo (int) $p['id']; ?>" onsubmit="return confirm('Ye photo delete karna hai?');">
                  <?php echo csrf_field(); ?>
                  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
