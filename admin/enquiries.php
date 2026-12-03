<?php
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'Enquiries';

/* Valid enquiry statuses */
$enqStatuses = ['new', 'read', 'replied', 'closed'];

/* ---------- POST: status change / delete (PRG) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_GET['act'] ?? '';
    $id  = (int) ($_GET['id'] ?? 0);
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid. Please try again.');
    } elseif ($act === 'status' && $id > 0) {
        $status = trim((string) ($_POST['status'] ?? ''));
        if (in_array($status, $enqStatuses, true)) {
            qupdate('enquiries', ['status' => $status], 'id = ?', [$id]);
            flash_set('success', 'Enquiry status "' . strtoupper($status) . '" set kar diya gaya.');
        } else {
            flash_set('error', 'Invalid status value.');
        }
    } elseif ($act === 'delete' && $id > 0) {
        $row = qrow('SELECT name FROM enquiries WHERE id = ?', [$id]);
        if ($row) {
            qdelete('enquiries', 'id = ?', [$id]);
            flash_set('success', '"' . $row['name'] . '" ki enquiry delete ho gayi.');
        }
    } else {
        flash_set('error', 'Unknown action.');
    }
    header('Location: enquiries.php');
    exit;
}

/* ---------- Filter tabs (GET ?status=) ---------- */
$filter = trim((string) ($_GET['status'] ?? ''));
if (!in_array($filter, $enqStatuses, true)) {
    $filter = '';
}

$counts = ['all' => 0, 'new' => 0, 'read' => 0, 'replied' => 0, 'closed' => 0];
try {
    $counts['all'] = (int) qval('SELECT COUNT(*) FROM enquiries');
    foreach ($enqStatuses as $st) {
        $counts[$st] = (int) qval('SELECT COUNT(*) FROM enquiries WHERE status = ?', [$st]);
    }
} catch (Throwable $e) {}

$enquiries = [];
try {
    if ($filter !== '') {
        $enquiries = qall('SELECT * FROM enquiries WHERE status = ? ORDER BY id DESC', [$filter]);
    } else {
        $enquiries = qall('SELECT * FROM enquiries ORDER BY id DESC');
    }
} catch (Throwable $e) {}

require __DIR__ . '/includes/admin_header.php';
?>

<div class="a-card">
  <div class="a-card-head">
    <h2>Website Form Enquiries (<?php echo $counts['all']; ?>)</h2>
    <span class="t-sub">Har form submit yahan sab se pehle "New" status mein aata hai.</span>
  </div>
  <div class="a-card-body">
    <div class="filter-tabs">
      <a href="enquiries.php" class="<?php echo $filter === '' ? 'active' : ''; ?>">All <span class="cnt"><?php echo $counts['all']; ?></span></a>
      <?php foreach ($enqStatuses as $st): ?>
        <a href="enquiries.php?status=<?php echo e($st); ?>" class="<?php echo $filter === $st ? 'active' : ''; ?>"><?php echo e(ucfirst($st)); ?> <span class="cnt"><?php echo $counts[$st]; ?></span></a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="a-card">
  <div class="a-card-body flush a-table-wrap">
    <?php if (!$enquiries): ?>
      <div class="empty-note">Koi enquiry nahi mili<?php echo $filter !== '' ? ' is status filter mein' : ''; ?>.</div>
    <?php else: ?>
    <table class="a-table a-table-wide">
      <thead>
        <tr>
          <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Trip</th><th>Destination</th>
          <th>Travelers</th><th>Received</th><th>Status</th><th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($enquiries as $en): $eid = (int) $en['id']; ?>
        <tr>
          <td class="muted"><?php echo $eid; ?></td>
          <td>
            <span class="t-title"><?php echo e($en['name']); ?></span><br>
            <span class="t-sub"><?php echo e($en['origin_city'] ?: '—'); ?></span>
          </td>
          <td><a href="mailto:<?php echo e($en['email']); ?>" class="t-link"><?php echo e($en['email']); ?></a></td>
          <td><span class="t-sub"><?php echo e($en['phone'] ?: '—'); ?></span></td>
          <td><span class="badge badge-teal"><?php echo e($en['trip_type'] ?: '—'); ?></span></td>
          <td><?php echo e(excerpt($en['destination'] ?: '—', 24)); ?><br><span class="t-sub"><?php echo e($en['travel_month'] ?: ''); ?></span></td>
          <td><?php echo $en['travelers'] !== null && $en['travelers'] !== '' ? (int) $en['travelers'] : '—'; ?></td>
          <td class="muted small"><?php echo e(date('d M Y, h:i A', strtotime($en['created_at']))); ?></td>
          <td><?php echo enquiry_pill((string) $en['status']); ?></td>
          <td>
            <div class="row-actions">
              <button type="button" class="btn btn-outline btn-sm" onclick="openEnqDialog(<?php echo $eid; ?>)">View</button>
              <form method="post" action="enquiries.php?act=status&amp;id=<?php echo $eid; ?>" class="status-set">
                <?php echo csrf_field(); ?>
                <select name="status" class="a-select a-select-xs" aria-label="Set status">
                  <?php foreach ($enqStatuses as $st): ?>
                    <option value="<?php echo e($st); ?>" <?php echo $en['status'] === $st ? 'selected' : ''; ?>><?php echo e(ucfirst($st)); ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-outline btn-sm">Set</button>
              </form>
              <form method="post" action="enquiries.php?act=delete&amp;id=<?php echo $eid; ?>" onsubmit="return confirm('Ye enquiry permanently delete karni hai?');">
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

<?php foreach ($enquiries as $en): $eid = (int) $en['id']; ?>
<dialog class="enq-dialog" id="enq-dialog-<?php echo $eid; ?>">
  <div class="enq-dialog-head">
    <h3>Enquiry #<?php echo $eid; ?> — <?php echo e($en['name']); ?></h3>
    <button type="button" class="flash-close" onclick="this.closest('dialog').close()" aria-label="Close">&times;</button>
  </div>
  <div class="enq-dialog-body">
    <div class="enq-meta">
      <div><span class="k">Email</span><span class="v"><?php echo e($en['email']); ?></span></div>
      <div><span class="k">Phone</span><span class="v"><?php echo e($en['phone'] ?: '—'); ?></span></div>
      <div><span class="k">Origin City</span><span class="v"><?php echo e($en['origin_city'] ?: '—'); ?></span></div>
      <div><span class="k">Destination</span><span class="v"><?php echo e($en['destination'] ?: '—'); ?></span></div>
      <div><span class="k">Travel Month</span><span class="v"><?php echo e($en['travel_month'] ?: '—'); ?></span></div>
      <div><span class="k">Travelers</span><span class="v"><?php echo $en['travelers'] !== null && $en['travelers'] !== '' ? (int) $en['travelers'] : '—'; ?></span></div>
      <div><span class="k">Trip Type</span><span class="v"><?php echo e($en['trip_type'] ?: '—'); ?></span></div>
      <div><span class="k">Received</span><span class="v"><?php echo e(date('d M Y, h:i A', strtotime($en['created_at']))); ?></span></div>
      <div><span class="k">Status</span><span class="v"><?php echo enquiry_pill((string) $en['status']); ?></span></div>
    </div>
    <div>
      <span class="enq-msg-label">Message</span>
      <div class="msg-box"><?php echo e($en['message'] ?: '(khali)'); ?></div>
    </div>
    <div class="enq-dialog-actions">
      <form method="post" action="enquiries.php?act=status&amp;id=<?php echo $eid; ?>" class="status-set">
        <?php echo csrf_field(); ?>
        <select name="status" class="a-select a-select-xs">
          <?php foreach ($enqStatuses as $st): ?>
            <option value="<?php echo e($st); ?>" <?php echo $en['status'] === $st ? 'selected' : ''; ?>><?php echo e(ucfirst($st)); ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Update Status</button>
      </form>
      <a href="mailto:<?php echo e($en['email']); ?>" class="btn btn-outline btn-sm">Reply by Email</a>
      <button type="button" class="btn btn-outline btn-sm" onclick="this.closest('dialog').close()">Close</button>
    </div>
  </div>
</dialog>
<?php endforeach; ?>

<script>
function openEnqDialog(id) {
  var d = document.getElementById('enq-dialog-' + id);
  if (d && typeof d.showModal === 'function') { d.showModal(); }
}
/* Backdrop click par dialog band (dialog ke andar click ignore) */
document.querySelectorAll('dialog.enq-dialog').forEach(function (d) {
  d.addEventListener('click', function (e) { if (e.target === d) { d.close(); } });
});
</script>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
