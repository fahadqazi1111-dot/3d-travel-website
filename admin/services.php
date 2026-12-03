<?php
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'Services (Travel Info Hub)';

/* ---------- POST: status toggle / delete (PRG) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_GET['act'] ?? '';
    $id  = (int) ($_GET['id'] ?? 0);
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid. Please try again.');
    } elseif ($act === 'toggle' && $id > 0) {
        $cur = (int) qval('SELECT status FROM services WHERE id = ?', [$id]);
        qupdate('services', ['status' => $cur ? 0 : 1], 'id = ?', [$id]);
        flash_set('success', $cur ? 'Service draft (unpublish) kar di gayi.' : 'Service publish (live) kar di gayi.');
    } elseif ($act === 'delete' && $id > 0) {
        $row = qrow('SELECT title FROM services WHERE id = ?', [$id]);
        if ($row) {
            qdelete('services', 'id = ?', [$id]);
            flash_set('success', '"' . $row['title'] . '" service delete ho gayi.');
        }
    } else {
        flash_set('error', 'Unknown action.');
    }
    header('Location: services.php');
    exit;
}

$services = [];
try {
    $services = qall('SELECT * FROM services ORDER BY sort_order ASC, id ASC');
} catch (Throwable $e) {}

require __DIR__ . '/includes/admin_header.php';
?>

<div class="a-card">
  <div class="a-card-head">
    <h2>All Services (<?php echo count($services); ?>)</h2>
    <a href="service-form.php" class="btn btn-primary btn-sm">+ Add New Service</a>
  </div>
  <div class="a-card-body flush a-table-wrap">
    <?php if (!$services): ?>
      <div class="empty-note">Koi service nahi mili. <a href="service-form.php" style="color:var(--a-primary);font-weight:700;">Pehli service add karein &rarr;</a></div>
    <?php else: ?>
    <table class="a-table">
      <thead>
        <tr><th>Icon</th><th>Sort</th><th>Service</th><th>Points</th><th>Status</th><th class="text-right">Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($services as $s): $sid = (int) $s['id']; ?>
        <tr>
          <td><span class="badge badge-teal"><?php echo e(icon_label((string) $s['icon'])); ?></span></td>
          <td class="muted"><?php echo (int) $s['sort_order']; ?></td>
          <td>
            <span class="t-title"><?php echo e($s['title']); ?></span><br>
            <span class="t-sub"><?php echo e(excerpt((string) $s['body'], 70)); ?></span>
          </td>
          <td><?php echo count(lines_of((string) $s['points'])); ?> points</td>
          <td>
            <form method="post" action="services.php?act=toggle&amp;id=<?php echo $sid; ?>" class="status-toggle">
              <?php echo csrf_field(); ?>
              <span class="badge <?php echo $s['status'] ? 'badge-green' : 'badge-gray'; ?>"><?php echo $s['status'] ? 'Published' : 'Draft'; ?></span>
              <button type="submit" class="btn btn-outline btn-sm"><?php echo $s['status'] ? 'Unpublish' : 'Publish'; ?></button>
            </form>
          </td>
          <td>
            <div class="row-actions">
              <a href="service-form.php?id=<?php echo $sid; ?>" class="btn btn-outline btn-sm">Edit</a>
              <form method="post" action="services.php?act=delete&amp;id=<?php echo $sid; ?>" onsubmit="return confirm('Ye service permanently delete karni hai?');">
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
