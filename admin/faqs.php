<?php
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'FAQs';

/* ---------- POST: status toggle / delete (PRG) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_GET['act'] ?? '';
    $id  = (int) ($_GET['id'] ?? 0);
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid. Please try again.');
    } elseif ($act === 'toggle' && $id > 0) {
        $cur = (int) qval('SELECT status FROM faqs WHERE id = ?', [$id]);
        qupdate('faqs', ['status' => $cur ? 0 : 1], 'id = ?', [$id]);
        flash_set('success', $cur ? 'FAQ draft (unpublish) kar di gayi.' : 'FAQ publish (live) kar di gayi.');
    } elseif ($act === 'delete' && $id > 0) {
        $row = qrow('SELECT question FROM faqs WHERE id = ?', [$id]);
        if ($row) {
            qdelete('faqs', 'id = ?', [$id]);
            flash_set('success', 'FAQ delete ho gayi.');
        }
    } else {
        flash_set('error', 'Unknown action.');
    }
    header('Location: faqs.php');
    exit;
}

$faqs = [];
try {
    $faqs = qall('SELECT * FROM faqs ORDER BY sort_order ASC, id ASC');
} catch (Throwable $e) {}

require __DIR__ . '/includes/admin_header.php';
?>

<div class="a-card">
  <div class="a-card-head">
    <h2>All FAQs (<?php echo count($faqs); ?>)</h2>
    <a href="faq-form.php" class="btn btn-primary btn-sm">+ Add New FAQ</a>
  </div>
  <div class="a-card-body flush a-table-wrap">
    <?php if (!$faqs): ?>
      <div class="empty-note">Koi FAQ nahi mili. <a href="faq-form.php" style="color:var(--a-primary);font-weight:700;">Pehli FAQ add karein &rarr;</a></div>
    <?php else: ?>
    <table class="a-table">
      <thead>
        <tr><th>Sort</th><th>Question</th><th>Status</th><th class="text-right">Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($faqs as $f): $fid = (int) $f['id']; ?>
        <tr>
          <td class="muted"><?php echo (int) $f['sort_order']; ?></td>
          <td>
            <span class="t-title"><?php echo e($f['question']); ?></span><br>
            <span class="t-sub"><?php echo e(excerpt((string) $f['answer'], 90)); ?></span>
          </td>
          <td>
            <form method="post" action="faqs.php?act=toggle&amp;id=<?php echo $fid; ?>" class="status-toggle">
              <?php echo csrf_field(); ?>
              <span class="badge <?php echo $f['status'] ? 'badge-green' : 'badge-gray'; ?>"><?php echo $f['status'] ? 'Published' : 'Draft'; ?></span>
              <button type="submit" class="btn btn-outline btn-sm"><?php echo $f['status'] ? 'Unpublish' : 'Publish'; ?></button>
            </form>
          </td>
          <td>
            <div class="row-actions">
              <a href="faq-form.php?id=<?php echo $fid; ?>" class="btn btn-outline btn-sm">Edit</a>
              <form method="post" action="faqs.php?act=delete&amp;id=<?php echo $fid; ?>" onsubmit="return confirm('Ye FAQ permanently delete karni hai?');">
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
