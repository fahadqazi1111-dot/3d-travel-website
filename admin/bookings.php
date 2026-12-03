<?php
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'Tour Bookings';

/* ---------- Actions ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    if (csrf_verify() && $id > 0) {
        if (isset($_POST['delete'])) {
            qdelete('bookings', 'id = ?', [$id]);
            flash_set('success', 'Booking delete ho gayi.');
            header('Location: bookings.php');
            exit;
        }
        if (isset($_POST['set_status'])) {
            $st = trim($_POST['status'] ?? '');
            if (in_array($st, ['new', 'confirmed', 'cancelled'], true)) {
                qupdate('bookings', ['status' => $st], 'id = ?', [$id]);
                flash_set('success', 'Booking status "' . $st . '" kar diya gaya.');
            }
        }
    }
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'bookings.php'));
    exit;
}

/* ---------- View single ---------- */
$viewId = (int) ($_GET['view'] ?? 0);
if ($viewId > 0) {
    $b = qrow('SELECT b.*, t.title AS tour_title, t.price AS tour_price, t.duration_days FROM bookings b LEFT JOIN tours t ON t.id = b.tour_id WHERE b.id = ?', [$viewId]);
}

/* ---------- List ---------- */
$filter = $_GET['filter'] ?? 'all';
$where = match ($filter) {
    'new'       => "WHERE b.status = 'new'",
    'confirmed' => "WHERE b.status = 'confirmed'",
    'cancelled' => "WHERE b.status = 'cancelled'",
    default     => '',
};
$bookings = qall("SELECT b.*, t.title AS tour_title FROM bookings b LEFT JOIN tours t ON t.id = b.tour_id $where ORDER BY b.id DESC");
$counts = ['all' => 0, 'new' => 0, 'confirmed' => 0, 'cancelled' => 0];
try {
    foreach (qall('SELECT status, COUNT(*) AS c FROM bookings GROUP BY status') as $r) {
        $counts[$r['status']] = (int) $r['c'];
        $counts['all'] += (int) $r['c'];
    }
} catch (Throwable $e) {}

require __DIR__ . '/includes/admin_header.php';

if (isset($b) && $b):
?>
  <div class="a-card">
    <div class="a-card-head">
      <h2>Booking #<?php echo (int) $b['id']; ?></h2>
      <a href="bookings.php" class="btn btn-outline btn-sm">&larr; Back to List</a>
    </div>
    <div class="a-card-body">
      <div class="detail-grid">
        <div>
          <div class="a-form-row" style="margin-bottom:14px;">
            <div><span class="muted small">Customer</span><br><strong><?php echo e($b['name']); ?></strong></div>
            <div><span class="muted small">Email</span><br><a href="mailto:<?php echo e($b['email']); ?>" style="color:var(--a-primary);font-weight:700;"><?php echo e($b['email']); ?></a></div>
            <div><span class="muted small">Phone</span><br><strong><?php echo e($b['phone']); ?></strong></div>
            <div><span class="muted small">Travel Date</span><br><strong><?php echo e(date('d M Y', strtotime($b['travel_date']))); ?></strong></div>
            <div><span class="muted small">Adults / Children</span><br><strong><?php echo (int) $b['adults']; ?> / <?php echo (int) $b['children']; ?></strong></div>
            <div><span class="muted small">Booked On</span><br><strong><?php echo e(date('d M Y, h:i A', strtotime($b['created_at']))); ?></strong></div>
          </div>
          <p style="margin-bottom:10px;">
            <span class="muted small">Tour:</span>
            <?php if ($b['tour_title']): ?>
              <a href="../tours.php?id=<?php echo (int) $b['tour_id']; ?>" target="_blank" style="color:var(--a-primary);font-weight:800;"><?php echo e($b['tour_title']); ?></a>
            <?php else: ?><strong>Tour deleted / custom</strong><?php endif; ?>
            <?php if ($b['tour_price'] !== null): ?><span class="badge badge-teal" style="margin-left:8px;"><?php echo money($b['tour_price']); ?></span><?php endif; ?>
          </p>
          <?php if ($b['message']): ?>
          <span class="muted small">Customer Message:</span>
          <div class="msg-box" style="margin-top:8px;"><?php echo e($b['message']); ?></div>
          <?php endif; ?>
        </div>
        <div style="display:grid;gap:10px;align-content:start;">
          <div class="switch-row">
            <div class="s-info">
              <strong>Status: <?php echo strtoupper($b['status']); ?></strong>
              <small>Booking status change karein</small>
            </div>
          </div>
          <form method="post" action="bookings.php" class="a-form-row" style="gap:8px;">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo (int) $b['id']; ?>">
            <select class="a-select" name="status">
              <option value="new" <?php echo $b['status'] === 'new' ? 'selected' : ''; ?>>New</option>
              <option value="confirmed" <?php echo $b['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
              <option value="cancelled" <?php echo $b['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            </select>
            <button type="submit" name="set_status" value="1" class="btn btn-primary">Update</button>
          </form>
          <a href="mailto:<?php echo e($b['email']); ?>" class="btn btn-outline btn-block">Reply via Email</a>
          <a href="tel:<?php echo e(str_replace(' ', '', $b['phone'])); ?>" class="btn btn-outline btn-block">Call: <?php echo e($b['phone']); ?></a>
          <a href="https://wa.me/<?php echo e(preg_replace('/\D/', '', $b['phone'])); ?>" target="_blank" rel="noopener" class="btn btn-outline btn-block">WhatsApp</a>
          <form method="post" action="bookings.php" onsubmit="return confirm('Ye booking delete karna hai?');">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo (int) $b['id']; ?>">
            <button type="submit" name="delete" value="1" class="btn btn-danger-solid btn-block">Delete Booking</button>
          </form>
        </div>
      </div>
    </div>
  </div>

<?php else: ?>
  <div class="a-card">
    <div class="a-card-head">
      <h2>
        All Bookings (<?php echo $counts['all']; ?>)
        <?php if ($counts['new']): ?><span class="badge badge-amber"><?php echo $counts['new']; ?> new</span><?php endif; ?>
      </h2>
      <div class="a-pagination">
        <a href="bookings.php?filter=all" class="<?php echo $filter === 'all' ? 'current' : ''; ?>">All (<?php echo $counts['all']; ?>)</a>
        <a href="bookings.php?filter=new" class="<?php echo $filter === 'new' ? 'current' : ''; ?>">New (<?php echo $counts['new']; ?>)</a>
        <a href="bookings.php?filter=confirmed" class="<?php echo $filter === 'confirmed' ? 'current' : ''; ?>">Confirmed (<?php echo $counts['confirmed']; ?>)</a>
        <a href="bookings.php?filter=cancelled" class="<?php echo $filter === 'cancelled' ? 'current' : ''; ?>">Cancelled (<?php echo $counts['cancelled']; ?>)</a>
      </div>
    </div>
    <div class="a-card-body flush a-table-wrap">
      <?php if (!$bookings): ?>
        <div class="empty-note">Koi booking nahi aayi. Tour pages ke booking form se bookings yahan appear hongi.</div>
      <?php else: ?>
      <table class="a-table">
        <thead><tr><th>#</th><th>Customer</th><th>Tour</th><th>Travel Date</th><th>People</th><th>Booked On</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($bookings as $bk): ?>
          <tr>
            <td><?php echo (int) $bk['id']; ?></td>
            <td>
              <span class="t-title"><?php echo e($bk['name']); ?></span><br>
              <span class="t-sub"><?php echo e($bk['phone']); ?> &middot; <?php echo e($bk['email']); ?></span>
            </td>
            <td><?php echo e(excerpt($bk['tour_title'] ?: 'Custom', 28)); ?></td>
            <td><?php echo e(date('d M Y', strtotime($bk['travel_date']))); ?></td>
            <td><?php echo (int) $bk['adults']; ?>A, <?php echo (int) $bk['children']; ?>C</td>
            <td class="muted small"><?php echo e(date('d M Y, h:i A', strtotime($bk['created_at']))); ?></td>
            <td><?php
              $st = $bk['status'];
              echo $st === 'new' ? '<span class="badge badge-amber">New</span>' : ($st === 'confirmed' ? '<span class="badge badge-green">Confirmed</span>' : '<span class="badge badge-red">Cancelled</span>');
            ?></td>
            <td>
              <div class="row-actions">
                <a href="bookings.php?view=<?php echo (int) $bk['id']; ?>" class="btn btn-outline btn-sm">View</a>
                <form method="post" action="bookings.php" onsubmit="return confirm('Ye booking delete karna hai?');">
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="id" value="<?php echo (int) $bk['id']; ?>">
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
