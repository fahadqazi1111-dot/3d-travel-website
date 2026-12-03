<?php
require_once __DIR__ . '/init.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$item = null;
if ($id > 0) {
    $item = qrow('SELECT * FROM bulletin WHERE id = ?', [$id]);
    if (!$item) {
        flash_set('error', 'News item not found.');
        header('Location: news.php');
        exit;
    }
}
$pageTitle = $item ? 'Edit News Item' : 'Add News Item';
$backTo = $id > 0 ? 'news-form.php?id=' . $id : 'news-form.php';

/* bulletin schema compat (status label vs published flag column) */
$labelCol = bulletin_label_col();
$pubCol   = bulletin_published_col();
$curLabel = (string) ($item[$labelCol] ?? '');
$curPub   = $pubCol !== '' ? (int) ($item[$pubCol] ?? 1) : 1;

/* ---------- POST: save ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid. Please try again.');
        header('Location: news.php');
        exit;
    }

    $title = trim((string) ($_POST['title'] ?? ''));
    if ($title === '') {
        flash_set('error', 'News title required hai.');
        header('Location: ' . $backTo);
        exit;
    }

    $tone = ($_POST['status_tone'] ?? '') === 'info' ? 'info' : 'live';
    $data = [
        'kicker'      => trim((string) ($_POST['kicker'] ?? '')),
        'title'       => $title,
        'status_tone' => $tone,
        'facts'       => trim((string) ($_POST['facts'] ?? '')),
        'source'      => trim((string) ($_POST['source'] ?? '')),
        'verified'    => trim((string) ($_POST['verified'] ?? '')),
        'sort_order'  => (int) ($_POST['sort_order'] ?? 0),
    ];
    /* Pill label + published flag — actual schema columns par map (compat) */
    $data[$labelCol] = trim((string) ($_POST['status_label'] ?? ''));
    if ($pubCol !== '') {
        $data[$pubCol] = isset($_POST['status']) ? 1 : 0;
    }

    try {
        if ($id > 0) {
            qupdate('bulletin', $data, 'id = ?', [$id]);
            flash_set('success', 'News item update ho gaya.');
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            qinsert('bulletin', $data);
            flash_set('success', 'Naya news item add ho gaya.');
        }
    } catch (Throwable $e) {
        flash_set('error', 'Save fail hua — bulletin table schema check karein.');
    }
    header('Location: news.php');
    exit;
}

require __DIR__ . '/includes/admin_header.php';
?>

<div class="a-card">
  <div class="a-card-head">
    <h2><?php echo $item ? 'Edit News Item: ' . e($item['title']) : 'Add News Item'; ?></h2>
    <a href="news.php" class="btn btn-outline btn-sm">&larr; Back to List</a>
  </div>
  <div class="a-card-body">
    <form method="post" class="a-form">
      <?php echo csrf_field(); ?>

      <div class="a-form-row">
        <div class="a-group">
          <label for="kicker">Kicker</label>
          <input class="a-input" id="kicker" name="kicker" value="<?php echo e($item['kicker'] ?? ''); ?>" placeholder="e.g. Policy check · India → Philippines">
          <span class="hint">Card ke upar wali choti category line.</span>
        </div>
        <div class="a-group">
          <label for="title">Title <span class="req">*</span></label>
          <input class="a-input" id="title" name="title" value="<?php echo e($item['title'] ?? ''); ?>" required>
        </div>
      </div>

      <div class="a-form-row">
        <div class="a-group">
          <label for="status_label">Pill Label (status text)</label>
          <input class="a-input" id="status_label" name="status_label" value="<?php echo e($curLabel); ?>" placeholder="e.g. In effect">
          <span class="hint">Website par jo pill text dikhega (e.g. "In effect", "Flying since Oct 2025").</span>
        </div>
        <div class="a-group">
          <label for="status_tone">Pill Tone</label>
          <select class="a-select" id="status_tone" name="status_tone">
            <option value="live" <?php echo ($item['status_tone'] ?? 'live') === 'live' ? 'selected' : ''; ?>>Live (green, pulsing dot)</option>
            <option value="info" <?php echo ($item['status_tone'] ?? '') === 'info' ? 'selected' : ''; ?>>Info (neutral)</option>
          </select>
        </div>
        <div class="a-group">
          <label for="verified">Verified</label>
          <input class="a-input" id="verified" name="verified" value="<?php echo e($item['verified'] ?? ''); ?>" placeholder="e.g. November 2026">
        </div>
      </div>

      <div class="a-group">
        <label for="facts">Facts (har line ek fact)</label>
        <textarea class="a-textarea" id="facts" name="facts" rows="5" placeholder="Indian passport holders get 14-day visa-free entry
eTravel registration mandatory within 72 hrs"><?php echo e($item['facts'] ?? ''); ?></textarea>
      </div>

      <div class="a-form-row">
        <div class="a-group">
          <label for="source">Source</label>
          <input class="a-input" id="source" name="source" value="<?php echo e($item['source'] ?? ''); ?>" placeholder="e.g. Philippine Department of Foreign Affairs">
        </div>
        <div class="a-group">
          <label for="sort_order">Sort Order</label>
          <input class="a-input" type="number" id="sort_order" name="sort_order" value="<?php echo e($item['sort_order'] ?? '0'); ?>">
          <span class="hint">Chota number pehle show hoga.</span>
        </div>
      </div>

      <div class="switch-row">
        <div class="s-info">
          <strong>Published</strong>
          <small>Website bulletin par visible rahega</small>
          <?php if ($pubCol === ''): ?>
            <small class="muted">Note: bulletin table mein published ke liye alag column nahi mila (schema conflict: `status` label vs published) — jab tak schema fix na ho ye flag save nahi hoga.</small>
          <?php endif; ?>
        </div>
        <label class="switch"><input type="checkbox" name="status" value="1" <?php echo $curPub ? 'checked' : ''; ?>><span class="slider"></span></label>
      </div>

      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary"><?php echo $item ? 'Update News Item' : 'Add News Item'; ?></button>
        <a href="news.php" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
