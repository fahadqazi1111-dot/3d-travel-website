<?php
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'Contact Messages';

/* ---------- Actions ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    if (csrf_verify() && $id > 0) {
        if (isset($_POST['delete'])) {
            qdelete('contact_messages', 'id = ?', [$id]);
            flash_set('success', 'Message delete ho gaya.');
            header('Location: messages.php');
            exit;
        }
        if (isset($_POST['toggle_read'])) {
            $cur = (int) qval('SELECT is_read FROM contact_messages WHERE id = ?', [$id]);
            qupdate('contact_messages', ['is_read' => $cur ? 0 : 1], 'id = ?', [$id]);
            flash_set('success', $cur ? 'Message unread mark kar diya.' : 'Message read mark ho gaya.');
        }
    }
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'messages.php'));
    exit;
}

/* ---------- View single ---------- */
$viewId = (int) ($_GET['view'] ?? 0);
if ($viewId > 0) {
    $msg = qrow('SELECT * FROM contact_messages WHERE id = ?', [$viewId]);
    if ($msg && !$msg['is_read']) {
        qupdate('contact_messages', ['is_read' => 1], 'id = ?', [$viewId]);
        $msg['is_read'] = 1;
    }
}

/* ---------- List ---------- */
$filter = $_GET['filter'] ?? 'all';
if ($filter === 'unread') {
    $messages = qall('SELECT * FROM contact_messages WHERE is_read = 0 ORDER BY id DESC');
} elseif ($filter === 'read') {
    $messages = qall('SELECT * FROM contact_messages WHERE is_read = 1 ORDER BY id DESC');
} else {
    $messages = qall('SELECT * FROM contact_messages ORDER BY id DESC');
}
$unread = unread_messages_count();

require __DIR__ . '/includes/admin_header.php';

if (isset($msg) && $msg):
?>
  <div class="a-card">
    <div class="a-card-head">
      <h2>Message #<?php echo (int) $msg['id']; ?></h2>
      <a href="messages.php" class="btn btn-outline btn-sm">&larr; Back to Inbox</a>
    </div>
    <div class="a-card-body">
      <div class="detail-grid">
        <div>
          <div class="a-form-row" style="margin-bottom:14px;">
            <div><span class="muted small">From</span><br><strong><?php echo e($msg['name']); ?></strong></div>
            <div><span class="muted small">Email</span><br><a href="mailto:<?php echo e($msg['email']); ?>" style="color:var(--a-primary);font-weight:700;"><?php echo e($msg['email']); ?></a></div>
            <div><span class="muted small">Phone</span><br><strong><?php echo e($msg['phone'] ?: '-'); ?></strong></div>
            <div><span class="muted small">Received</span><br><strong><?php echo e(date('d M Y, h:i A', strtotime($msg['created_at']))); ?></strong></div>
          </div>
          <p style="margin-bottom:10px;"><span class="badge badge-teal"><?php echo e($msg['subject'] ?: 'General Inquiry'); ?></span></p>
          <div class="msg-box"><?php echo e($msg['message']); ?></div>
        </div>
        <div style="display:grid;gap:10px;align-content:start;">
          <a href="mailto:<?php echo e($msg['email']); ?>?subject=Re: <?php echo e($msg['subject']); ?>" class="btn btn-primary btn-block">Reply via Email</a>
          <?php if ($msg['phone']): ?>
            <a href="tel:<?php echo e(str_replace(' ', '', $msg['phone'])); ?>" class="btn btn-outline btn-block">Call: <?php echo e($msg['phone']); ?></a>
            <a href="https://wa.me/<?php echo e(preg_replace('/\D/', '', $msg['phone'])); ?>" target="_blank" rel="noopener" class="btn btn-outline btn-block">WhatsApp</a>
          <?php endif; ?>
          <form method="post" action="messages.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo (int) $msg['id']; ?>">
            <button type="submit" name="toggle_read" value="1" class="btn btn-outline btn-block"><?php echo $msg['is_read'] ? 'Mark as Unread' : 'Mark as Read'; ?></button>
          </form>
          <form method="post" action="messages.php" onsubmit="return confirm('Ye message delete karna hai?');">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo (int) $msg['id']; ?>">
            <button type="submit" name="delete" value="1" class="btn btn-danger-solid btn-block">Delete Message</button>
          </form>
        </div>
      </div>
    </div>
  </div>

<?php else: ?>
  <div class="a-card">
    <div class="a-card-head">
      <h2>
        All Messages (<?php echo count($messages); ?>)
        <?php if ($unread): ?><span class="badge badge-amber" style="vertical-align:middle"><?php echo $unread; ?> unread</span><?php endif; ?>
      </h2>
      <div class="a-pagination">
        <a href="messages.php?filter=all" class="<?php echo $filter === 'all' ? 'current' : ''; ?>">All</a>
        <a href="messages.php?filter=unread" class="<?php echo $filter === 'unread' ? 'current' : ''; ?>">Unread</a>
        <a href="messages.php?filter=read" class="<?php echo $filter === 'read' ? 'current' : ''; ?>">Read</a>
      </div>
    </div>
    <div class="a-card-body flush a-table-wrap">
      <?php if (!$messages): ?>
        <div class="empty-note">Koi message nahi aaya. Website ke contact form se messages yahan auto appear honge.</div>
      <?php else: ?>
      <table class="a-table">
        <thead><tr><th>#</th><th>Name / Email</th><th>Subject</th><th>Message</th><th>Received</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($messages as $m): ?>
          <tr>
            <td><?php echo (int) $m['id']; ?></td>
            <td>
              <span class="t-title"><?php echo e($m['name']); ?></span><br>
              <span class="t-sub"><?php echo e($m['email']); ?></span>
            </td>
            <td><span class="badge badge-teal"><?php echo e(excerpt($m['subject'] ?: 'General', 24)); ?></span></td>
            <td class="muted small"><?php echo e(excerpt($m['message'], 70)); ?></td>
            <td class="muted small"><?php echo e(date('d M Y, h:i A', strtotime($m['created_at']))); ?></td>
            <td><?php echo $m['is_read'] ? '<span class="badge badge-gray">Read</span>' : '<span class="badge badge-amber">Unread</span>'; ?></td>
            <td>
              <div class="row-actions">
                <a href="messages.php?view=<?php echo (int) $m['id']; ?>" class="btn btn-outline btn-sm">View</a>
                <form method="post" action="messages.php" onsubmit="return confirm('Ye message delete karna hai?');">
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="id" value="<?php echo (int) $m['id']; ?>">
                  <button type="submit" name="delete" value="1" class="btn btn-danger btn-sm">Delete</button>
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
