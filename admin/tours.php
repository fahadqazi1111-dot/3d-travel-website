<?php
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'Signature Itineraries';

/* ---------- POST: status toggle / delete (PRG) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_GET['act'] ?? '';
    $id  = (int) ($_GET['id'] ?? 0);
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid. Please try again.');
    } elseif ($act === 'toggle' && $id > 0) {
        $cur = (int) qval('SELECT status FROM tours WHERE id = ?', [$id]);
        qupdate('tours', ['status' => $cur ? 0 : 1], 'id = ?', [$id]);
        flash_set('success', $cur ? 'Itinerary draft (unpublish) kar diya gaya.' : 'Itinerary publish (live) kar diya gaya.');
    } elseif ($act === 'delete' && $id > 0) {
        $row = qrow('SELECT title, image FROM tours WHERE id = ?', [$id]);
        if ($row) {
            delete_upload($row['image']);
            qdelete('tours', 'id = ?', [$id]);
            flash_set('success', '"' . $row['title'] . '" delete ho gaya.');
        }
    } else {
        flash_set('error', 'Unknown action.');
    }
    header('Location: tours.php');
    exit;
}

$tours = [];
try {
    $tours = qall('SELECT * FROM tours ORDER BY sort_order ASC, id DESC');
} catch (Throwable $e) {}

require __DIR__ . '/includes/admin_header.php';
?>

<div class="a-card">
  <div class="a-card-head">
    <h2>All Itineraries (<?php echo count($tours); ?>)</h2>
    <a href="tour-form.php" class="btn btn-primary btn-sm">+ Add New Itinerary</a>
  </div>
  <div class="a-card-body flush a-table-wrap">
    <?php if (!$tours): ?>
      <div class="empty-note">Koi itinerary nahi mili. <a href="tour-form.php" style="color:var(--a-primary);font-weight:700;">Pehla itinerary add karein &rarr;</a></div>
    <?php else: ?>
    <table class="a-table">
      <thead>
        <tr><th>Image</th><th>Tour</th><th>Nights</th><th>Price</th><th>Direction</th><th>Sort</th><th>Status</th><th class="text-right">Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($tours as $t): $tid = (int) $t['id']; ?>
        <tr>
          <td><img src="<?php echo img_url((string) $t['image']); ?>" alt="" class="t-img" loading="lazy"></td>
          <td>
            <span class="t-title"><?php echo e(excerpt($t['title'], 46)); ?></span><br>
            <span class="t-sub"><?php echo e($t['segment'] ?: $t['slug']); ?></span>
            <?php if ($t['featured']): ?> <span class="badge badge-featured">Featured</span><?php endif; ?>
          </td>
          <td><?php echo e($t['nights'] ?: '—'); ?></td>
          <td><?php echo (int) $t['price_inr'] > 0 ? inr($t['price_inr']) : '—'; ?></td>
          <td class="small"><?php echo e($t['direction'] ?: '—'); ?></td>
          <td class="muted"><?php echo (int) $t['sort_order']; ?></td>
          <td>
            <form method="post" action="tours.php?act=toggle&amp;id=<?php echo $tid; ?>" class="status-toggle">
              <?php echo csrf_field(); ?>
              <span class="badge <?php echo $t['status'] ? 'badge-green' : 'badge-gray'; ?>"><?php echo $t['status'] ? 'Published' : 'Draft'; ?></span>
              <button type="submit" class="btn btn-outline btn-sm"><?php echo $t['status'] ? 'Unpublish' : 'Publish'; ?></button>
            </form>
          </td>
          <td>
            <div class="row-actions">
              <a href="tour-form.php?id=<?php echo $tid; ?>" class="btn btn-outline btn-sm">Edit</a>
              <form method="post" action="tours.php?act=delete&amp;id=<?php echo $tid; ?>" onsubmit="return confirm('Ye itinerary permanently delete karni hai?');">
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
