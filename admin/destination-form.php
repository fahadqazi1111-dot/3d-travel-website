<?php
require_once __DIR__ . '/init.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$dest = null;
if ($id > 0) {
    $dest = qrow('SELECT * FROM destinations WHERE id = ?', [$id]);
    if (!$dest) {
        flash_set('error', 'Destination not found.');
        header('Location: destinations.php');
        exit;
    }
}
$pageTitle = $dest ? 'Edit Destination' : 'Add New Destination';
$backTo = $id > 0 ? 'destination-form.php?id=' . $id : 'destination-form.php';

/* ---------- POST: save ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid. Please try again.');
        header('Location: destinations.php');
        exit;
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    if ($name === '') {
        flash_set('error', 'Destination name required hai.');
        header('Location: ' . $backTo);
        exit;
    }

    /* Slug (auto from name if empty) + uniqueness */
    $slugInput = trim((string) ($_POST['slug'] ?? ''));
    $slug = slugify($slugInput !== '' ? $slugInput : $name);
    $slug = unique_slug($slug, 'destinations', $id);

    /* Image: upload > manual path > existing */
    $oldImage = (string) ($dest['image'] ?? '');
    $newImage = handle_image_upload('image', 'dest');
    if ($newImage === null && trim((string) ($_POST['image_path'] ?? '')) !== '') {
        $newImage = trim((string) $_POST['image_path']);
    }
    if ($newImage !== null && $newImage !== $oldImage) {
        delete_upload($oldImage);
    }
    $image = $newImage !== null ? $newImage : $oldImage;

    $country = trim((string) ($_POST['country'] ?? 'PH'));
    $data = [
        'name'       => $name,
        'slug'       => $slug,
        'country'    => $country === 'IN' ? 'IN' : 'PH',
        'image'      => $image,
        'blurb'      => trim((string) ($_POST['blurb'] ?? '')),
        'tags'       => trim((string) ($_POST['tags'] ?? '')),
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        'status'     => isset($_POST['status']) ? 1 : 0,
    ];

    if ($id > 0) {
        qupdate('destinations', $data, 'id = ?', [$id]);
        flash_set('success', 'Destination "' . $name . '" update ho gayi.');
    } else {
        $data['created_at'] = date('Y-m-d H:i:s');
        qinsert('destinations', $data);
        flash_set('success', 'Nayi destination "' . $name . '" add ho gayi.');
    }
    header('Location: destinations.php');
    exit;
}

$baseUploadUrl = url('');
require __DIR__ . '/includes/admin_header.php';
?>

<div class="a-card">
  <div class="a-card-head">
    <h2><?php echo $dest ? 'Edit Destination: ' . e($dest['name']) : 'Add New Destination'; ?></h2>
    <a href="destinations.php" class="btn btn-outline btn-sm">&larr; Back to List</a>
  </div>
  <div class="a-card-body">
    <form method="post" enctype="multipart/form-data" class="a-form" id="destForm">
      <?php echo csrf_field(); ?>

      <div class="a-form-row">
        <div class="a-group">
          <label for="name">Name <span class="req">*</span></label>
          <input class="a-input" id="name" name="name" value="<?php echo e($dest['name'] ?? ''); ?>" required>
        </div>
        <div class="a-group">
          <label for="slug">Slug</label>
          <input class="a-input" id="slug" name="slug" value="<?php echo e($dest['slug'] ?? ''); ?>" placeholder="khali chhorein to name se auto ban jayega">
          <span class="hint">Khali chhorein to name se auto-generate hoga (duplicacy par -2, -3 lagega).</span>
        </div>
        <div class="a-group">
          <label for="country">Country</label>
          <select class="a-select" id="country" name="country">
            <option value="PH" <?php echo ($dest['country'] ?? 'PH') === 'PH' ? 'selected' : ''; ?>>PH — Philippines</option>
            <option value="IN" <?php echo ($dest['country'] ?? '') === 'IN' ? 'selected' : ''; ?>>IN — India</option>
          </select>
        </div>
      </div>

      <div class="a-group">
        <label for="blurb">Blurb</label>
        <textarea class="a-textarea" id="blurb" name="blurb" rows="4"><?php echo e($dest['blurb'] ?? ''); ?></textarea>
        <span class="hint">Destination reel/card par 2-3 line ka intro text.</span>
      </div>

      <div class="a-form-row">
        <div class="a-group">
          <label for="tags">Tags (comma-separated)</label>
          <input class="a-input" id="tags" name="tags" value="<?php echo e($dest['tags'] ?? ''); ?>" placeholder="Beaches, Island-hopping, Sunsets">
        </div>
        <div class="a-group">
          <label for="sort_order">Sort Order</label>
          <input class="a-input" type="number" id="sort_order" name="sort_order" value="<?php echo e($dest['sort_order'] ?? '0'); ?>">
          <span class="hint">Chota number pehle show hoga.</span>
        </div>
      </div>

      <div class="a-form-row">
        <div class="a-group">
          <label for="image_path">Image Path</label>
          <input class="a-input" id="image_path" name="image_path" value="<?php echo e($dest['image'] ?? ''); ?>" placeholder="assets/img/dest-boracay.webp">
          <span class="hint">Ya existing path likhein (e.g. assets/img/dest-boracay.webp).</span>
          <?php if (!empty($dest['image'])): ?>
            <img src="<?php echo img_url((string) $dest['image']); ?>" alt="Current image" class="img-preview" style="display:block">
          <?php endif; ?>
          <img src="" alt="Image preview" class="img-preview" id="imagePreview">
        </div>
        <div class="a-group">
          <label for="image">Ya Nayi Image Upload Karein</label>
          <input class="a-input" type="file" id="image" name="image" accept="image/*">
          <span class="hint">JPG/PNG/WebP (max 5MB). Upload &gt; path &gt; existing — isi priority se save hoga.</span>
        </div>
      </div>

      <div class="switch-row">
        <div class="s-info"><strong>Published</strong><small>Website par visible rahegi</small></div>
        <label class="switch"><input type="checkbox" name="status" value="1" <?php echo (isset($dest['status']) ? (int) $dest['status'] : 1) ? 'checked' : ''; ?>><span class="slider"></span></label>
      </div>

      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary"><?php echo $dest ? 'Update Destination' : 'Add Destination'; ?></button>
        <a href="destinations.php" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>

<script>
(function () {
  'use strict';
  var nameI = document.getElementById('name');
  var slugI = document.getElementById('slug');
  var slugTouched = slugI && slugI.value.trim() !== '';
  if (nameI && slugI) {
    slugI.addEventListener('input', function () { slugTouched = slugI.value.trim() !== ''; });
    nameI.addEventListener('input', function () {
      if (slugTouched) { return; }
      slugI.value = nameI.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    });
  }
  var pathI = document.getElementById('image_path');
  var prev = document.getElementById('imagePreview');
  if (pathI && prev) {
    pathI.addEventListener('change', function () {
      var v = pathI.value.trim();
      if (v === '') { prev.style.display = 'none'; return; }
      prev.src = /^https?:\/\//i.test(v) ? v : <?php echo json_encode($baseUploadUrl); ?> + v.replace(/^\/+/, '');
      prev.style.display = 'block';
    });
  }
})();
</script>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
