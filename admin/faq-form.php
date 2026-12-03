<?php
require_once __DIR__ . '/init.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$faq = null;
if ($id > 0) {
    $faq = qrow('SELECT * FROM faqs WHERE id = ?', [$id]);
    if (!$faq) {
        flash_set('error', 'FAQ not found.');
        header('Location: faqs.php');
        exit;
    }
}
$pageTitle = $faq ? 'Edit FAQ' : 'Add New FAQ';
$backTo = $id > 0 ? 'faq-form.php?id=' . $id : 'faq-form.php';

/* ---------- POST: save ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid. Please try again.');
        header('Location: faqs.php');
        exit;
    }

    $question = trim((string) ($_POST['question'] ?? ''));
    if ($question === '') {
        flash_set('error', 'Question required hai.');
        header('Location: ' . $backTo);
        exit;
    }

    $data = [
        'question'   => $question,
        'answer'     => trim((string) ($_POST['answer'] ?? '')),
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        'status'     => isset($_POST['status']) ? 1 : 0,
    ];

    if ($id > 0) {
        qupdate('faqs', $data, 'id = ?', [$id]);
        flash_set('success', 'FAQ update ho gayi.');
    } else {
        qinsert('faqs', $data);
        flash_set('success', 'Nayi FAQ add ho gayi.');
    }
    header('Location: faqs.php');
    exit;
}

require __DIR__ . '/includes/admin_header.php';
?>

<div class="a-card">
  <div class="a-card-head">
    <h2><?php echo $faq ? 'Edit FAQ' : 'Add New FAQ'; ?></h2>
    <a href="faqs.php" class="btn btn-outline btn-sm">&larr; Back to List</a>
  </div>
  <div class="a-card-body">
    <form method="post" class="a-form">
      <?php echo csrf_field(); ?>

      <div class="a-group">
        <label for="question">Question <span class="req">*</span></label>
        <input class="a-input" id="question" name="question" value="<?php echo e($faq['question'] ?? ''); ?>" required>
      </div>

      <div class="a-group">
        <label for="answer">Answer</label>
        <textarea class="a-textarea" id="answer" name="answer" rows="6"><?php echo e($faq['answer'] ?? ''); ?></textarea>
      </div>

      <div class="a-form-row">
        <div class="a-group">
          <label for="sort_order">Sort Order</label>
          <input class="a-input" type="number" id="sort_order" name="sort_order" value="<?php echo e($faq['sort_order'] ?? '0'); ?>">
          <span class="hint">Chota number pehle show hoga.</span>
        </div>
        <div class="switch-row">
          <div class="s-info"><strong>Published</strong><small>Website par visible rahegi</small></div>
          <label class="switch"><input type="checkbox" name="status" value="1" <?php echo (isset($faq['status']) ? (int) $faq['status'] : 1) ? 'checked' : ''; ?>><span class="slider"></span></label>
        </div>
      </div>

      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary"><?php echo $faq ? 'Update FAQ' : 'Add FAQ'; ?></button>
        <a href="faqs.php" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
