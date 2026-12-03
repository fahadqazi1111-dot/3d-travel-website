<?php
require_once __DIR__ . '/init.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$service = null;
if ($id > 0) {
    $service = qrow('SELECT * FROM services WHERE id = ?', [$id]);
    if (!$service) {
        flash_set('error', 'Service not found.');
        header('Location: services.php');
        exit;
    }
}
$pageTitle = $service ? 'Edit Service' : 'Add New Service';
$backTo = $id > 0 ? 'service-form.php?id=' . $id : 'service-form.php';

/* ---------- POST: save ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid. Please try again.');
        header('Location: services.php');
        exit;
    }

    $title = trim((string) ($_POST['title'] ?? ''));
    if ($title === '') {
        flash_set('error', 'Service title required hai.');
        header('Location: ' . $backTo);
        exit;
    }

    $icon = trim((string) ($_POST['icon'] ?? 'passport'));
    if (!array_key_exists($icon, ['passport' => 1, 'plane' => 1, 'wallet' => 1, 'calendar' => 1])) {
        $icon = 'passport';
    }
    $data = [
        'icon'       => $icon,
        'title'      => $title,
        'body'       => trim((string) ($_POST['body'] ?? '')),
        'points'     => trim((string) ($_POST['points'] ?? '')),
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        'status'     => isset($_POST['status']) ? 1 : 0,
    ];

    if ($id > 0) {
        qupdate('services', $data, 'id = ?', [$id]);
        flash_set('success', 'Service "' . $title . '" update ho gayi.');
    } else {
        qinsert('services', $data);
        flash_set('success', 'Nayi service "' . $title . '" add ho gayi.');
    }
    header('Location: services.php');
    exit;
}

require __DIR__ . '/includes/admin_header.php';

$iconOptions = [
    'passport' => 'Passport & Visa',
    'plane'    => 'Flights',
    'wallet'   => 'Wallet & Costs',
    'calendar' => 'Calendar & Season',
];
?>

<div class="a-card">
  <div class="a-card-head">
    <h2><?php echo $service ? 'Edit Service: ' . e($service['title']) : 'Add New Service'; ?></h2>
    <a href="services.php" class="btn btn-outline btn-sm">&larr; Back to List</a>
  </div>
  <div class="a-card-body">
    <form method="post" class="a-form">
      <?php echo csrf_field(); ?>

      <div class="a-form-row">
        <div class="a-group">
          <label for="title">Title <span class="req">*</span></label>
          <input class="a-input" id="title" name="title" value="<?php echo e($service['title'] ?? ''); ?>" required>
        </div>
        <div class="a-group">
          <label for="icon">Icon</label>
          <select class="a-select" id="icon" name="icon">
            <?php foreach ($iconOptions as $val => $lbl): ?>
              <option value="<?php echo e($val); ?>" <?php echo (($service['icon'] ?? 'passport') === $val) ? 'selected' : ''; ?>><?php echo e($lbl); ?></option>
            <?php endforeach; ?>
          </select>
          <span class="hint">Website par isi icon ke sath card render hoga.</span>
        </div>
        <div class="a-group">
          <label for="sort_order">Sort Order</label>
          <input class="a-input" type="number" id="sort_order" name="sort_order" value="<?php echo e($service['sort_order'] ?? '0'); ?>">
          <span class="hint">Chota number pehle show hoga.</span>
        </div>
      </div>

      <div class="a-group">
        <label for="body">Body</label>
        <textarea class="a-textarea" id="body" name="body" rows="3"><?php echo e($service['body'] ?? ''); ?></textarea>
        <span class="hint">Card ka 1-2 line intro paragraph.</span>
      </div>

      <div class="a-group">
        <label for="points">Points (har line ek point)</label>
        <textarea class="a-textarea" id="points" name="points" rows="6" placeholder="eTravel QR for the Philippines, registered ≤72 hrs before arrival
Visa-free vs e-visa rules, reverified each month"><?php echo e($service['points'] ?? ''); ?></textarea>
      </div>

      <div class="switch-row">
        <div class="s-info"><strong>Published</strong><small>Website par visible rahegi</small></div>
        <label class="switch"><input type="checkbox" name="status" value="1" <?php echo (isset($service['status']) ? (int) $service['status'] : 1) ? 'checked' : ''; ?>><span class="slider"></span></label>
      </div>

      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary"><?php echo $service ? 'Update Service' : 'Add Service'; ?></button>
        <a href="services.php" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
