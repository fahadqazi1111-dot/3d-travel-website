<?php
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'Destinations';

/* ---------- POST: status toggle / delete (PRG) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_GET['act'] ?? '';
    $id  = (int) ($_GET['id'] ?? 0);
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid. Please try again.');
    } elseif ($act === 'toggle' && $id > 0) {
        $cur = (int) qval('SELECT status FROM destinations WHERE id = ?', [$id]);
        qupdate('destinations', ['status' => $cur ? 0 : 1], 'id = ?', [$id]);
        flash_set('success', $cur ? 'Destination draft (unpublish) kar di gayi.' : 'Destination publish (live) kar di gayi.');
    } elseif ($act === 'delete' && $id > 0) {
        $row = qrow('SELECT name, image FROM destinations WHERE id = ?', [$id]);
        if ($row) {
            delete_upload($row['image']);
            qdelete('destinations', 'id = ?', [$id]);
            flash_set('success', '"' . $row['name'] . '" delete ho gayi.');
        }
    } else {
        flash_set('error', 'Unknown action.');
    }
    header('Location: destinations.php');
    exit;
}

$destinations = [];
try {
    $destinations = qall('SELECT * FROM destinations ORDER BY sort_order ASC, id ASC');
} catch (Throwable $e) {}

require __DIR__ . '/includes/admin_header.php';
?>

<div class="a-card">
  <div class="a-card-head">
    <h2>All Destinations (<?php echo count($destinations); ?>)</h2>
    <a href="destination-form.php" class="btn btn-primary btn-sm">+ Add New Destination</a>
  </div>
  <div class="a-card-body flush a-table-wrap">
    <?php if (!$destinations): ?>
      <div class="empty-note">Koi destination nahi mili. <a href="destination-form.php" style="color:var(--a-primary);font-weight:700;">Pehli destination add karein &rarr;</a></div>
    <?php else: ?>
    <table class="a-table">
      <thead>
        <tr><th>Image</th><th>Name</th><th>Country</th><th>Tags</th><th>Sort</th><th>Status</th><th class="text-right">Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($destinations as $d): $did = (int) $d['id']; ?>
        <tr>
          <td><img src="<?php echo img_url((string) $d['image']); ?>" alt="" class="t-img" loading="lazy"></td>
          <td>
            <span class="t-title"><?php echo e($d['name']); ?></span><br>
            <span class="t-sub"><?php echo e($d['slug']); ?></span>
          </td>
          <td><span class="badge <?php echo $d['country'] === 'IN' ? 'badge-amber' : 'badge-teal'; ?>"><?php echo e($d['country'] ?: 'PH'); ?></span></td>
          <td class="small"><?php echo e(excerpt($d['tags'], 40)); ?></td>
          <td class="muted"><?php echo (int) $d['sort_order']; ?></td>
          <td>
            <form method="post" action="destinations.php?act=toggle&amp;id=<?php echo $did; ?>" class="status-toggle">
              <?php echo csrf_field(); ?>
              <span class="badge <?php echo $d['status'] ? 'badge-green' : 'badge-gray'; ?>"><?php echo $d['status'] ? 'Published' : 'Draft'; ?></span>
              <button type="submit" class="btn btn-outline btn-sm"><?php echo $d['status'] ? 'Unpublish' : 'Publish'; ?></button>
            </form>
          </td>
          <td>
            <div class="row-actions">
              <a href="destination-form.php?id=<?php echo $did; ?>" class="btn btn-outline btn-sm">Edit</a>
              <form method="post" action="destinations.php?act=delete&amp;id=<?php echo $did; ?>" onsubmit="return confirm('Ye destination permanently delete karni hai?');">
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

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
