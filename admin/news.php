<?php
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'News (Corridor Bulletin)';

/* bulletin schema compat (status label vs published flag column) */
$labelCol = bulletin_label_col();
$pubCol   = bulletin_published_col();

/* ---------- POST: status toggle / delete (PRG) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_GET['act'] ?? '';
    $id  = (int) ($_GET['id'] ?? 0);
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid. Please try again.');
    } elseif ($act === 'toggle' && $id > 0 && $pubCol !== '') {
        $cur = (int) qval("SELECT `{$pubCol}` FROM bulletin WHERE id = ?", [$id]);
        qupdate('bulletin', [$pubCol => $cur ? 0 : 1], 'id = ?', [$id]);
        flash_set('success', $cur ? 'News item draft (unpublish) kar diya gaya.' : 'News item publish (live) kar diya gaya.');
    } elseif ($act === 'delete' && $id > 0) {
        $row = qrow('SELECT title FROM bulletin WHERE id = ?', [$id]);
        if ($row) {
            qdelete('bulletin', 'id = ?', [$id]);
            flash_set('success', '"' . $row['title'] . '" delete ho gaya.');
        }
    } else {
        flash_set('error', $pubCol === '' && $act === 'toggle'
            ? 'Published column bulletin table mein mojood nahi (schema conflict) — toggle unavailable.'
            : 'Unknown action.');
    }
    header('Location: news.php');
    exit;
}

$items = [];
$newsTableErr = '';
try {
    $items = qall("SELECT * FROM bulletin ORDER BY sort_order ASC, id ASC");
} catch (Throwable $e) {
    $newsTableErr = 'bulletin table abhi database mein mojood nahi hai (schema import issue). News manage karne se pehle schema fix/import zaroori hai.';
}

require __DIR__ . '/includes/admin_header.php';
?>

<div class="a-card">
  <div class="a-card-head">
    <h2>All News Items (<?php echo count($items); ?>)</h2>
    <a href="news-form.php" class="btn btn-primary btn-sm">+ Add News Item</a>
  </div>
  <div class="a-card-body flush a-table-wrap">
    <?php if ($newsTableErr !== ''): ?>
      <div class="empty-note"><?php echo e($newsTableErr); ?></div>
    <?php elseif (!$items): ?>
      <div class="empty-note">Koi news item nahi mila. <a href="news-form.php" style="color:var(--a-primary);font-weight:700;">Pehla news item add karein &rarr;</a></div>
    <?php else: ?>
    <table class="a-table">
      <thead>
        <tr><th>Kicker</th><th>Title</th><th>Pill</th><th>Verified</th><th>Sort</th><th>Status</th><th class="text-right">Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($items as $n): $nid = (int) $n['id']; $isPub = $pubCol !== '' ? (int) ($n[$pubCol] ?? 0) : 1; ?>
        <tr>
          <td class="small"><?php echo e(excerpt((string) $n['kicker'], 30)); ?></td>
          <td>
            <span class="t-title"><?php echo e(excerpt((string) $n['title'], 52)); ?></span><br>
            <span class="t-sub"><?php echo count(lines_of((string) $n['facts'])); ?> facts &middot; <?php echo e(excerpt((string) $n['source'], 40)); ?></span>
          </td>
          <td>
            <span class="badge <?php echo ($n['status_tone'] ?? '') === 'live' ? 'badge-green' : 'badge-gray'; ?>">
              <?php echo ($n['status_tone'] ?? '') === 'live' ? '● ' : ''; ?><?php echo e($n[$labelCol] ?? ''); ?>
            </span>
          </td>
          <td class="small"><?php echo e($n['verified'] ?: '—'); ?></td>
          <td class="muted"><?php echo (int) $n['sort_order']; ?></td>
          <td>
            <?php if ($pubCol !== ''): ?>
            <form method="post" action="news.php?act=toggle&amp;id=<?php echo $nid; ?>" class="status-toggle">
              <?php echo csrf_field(); ?>
              <span class="badge <?php echo $isPub ? 'badge-green' : 'badge-gray'; ?>"><?php echo $isPub ? 'Published' : 'Draft'; ?></span>
              <button type="submit" class="btn btn-outline btn-sm"><?php echo $isPub ? 'Unpublish' : 'Publish'; ?></button>
            </form>
            <?php else: ?>
            <span class="t-sub">—</span>
            <?php endif; ?>
          </td>
          <td>
            <div class="row-actions">
              <a href="news-form.php?id=<?php echo $nid; ?>" class="btn btn-outline btn-sm">Edit</a>
              <form method="post" action="news.php?act=delete&amp;id=<?php echo $nid; ?>" onsubmit="return confirm('Ye news item permanently delete karna hai?');">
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
