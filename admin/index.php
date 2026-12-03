<?php
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'Dashboard';

$adminUser = current_admin();

/* Counts (missing table par panel crash na ho — try/catch) */
$stats = [
    'enquiries' => 0, 'new_enquiries' => 0, 'tours' => 0,
    'destinations' => 0, 'news' => 0, 'faqs' => 0,
];
try {
    $stats['enquiries']     = (int) qval('SELECT COUNT(*) FROM enquiries');
    $stats['new_enquiries'] = new_enquiries_count();
    $stats['tours']         = (int) qval('SELECT COUNT(*) FROM tours');
    $stats['destinations']  = (int) qval('SELECT COUNT(*) FROM destinations');
    $stats['news']          = (int) qval('SELECT COUNT(*) FROM bulletin');
    $stats['faqs']          = (int) qval('SELECT COUNT(*) FROM faqs');
} catch (Throwable $e) {}

$recentEnquiries = [];
try {
    $recentEnquiries = qall('SELECT * FROM enquiries ORDER BY id DESC LIMIT 5');
} catch (Throwable $e) {}

require __DIR__ . '/includes/admin_header.php';
?>

<div class="welcome-card">
  <div>
    <h2>Welcome back, <?php echo e(($adminUser['name'] ?? '') !== '' ? $adminUser['name'] : ($adminUser['username'] ?? 'Admin')); ?></h2>
    <p>Ye aapka <strong><?php echo e(brand()); ?></strong> control panel hai — enquiries, itineraries aur site content yahan se manage karein.</p>
  </div>
  <div class="welcome-actions">
    <a href="tour-form.php" class="btn btn-accent">+ New Itinerary</a>
    <a href="enquiries.php" class="btn btn-outline-light">View Enquiries</a>
  </div>
</div>

<div class="stats-grid c3">
  <div class="stat-card<?php echo $stats['new_enquiries'] > 0 ? ' accent' : ''; ?>">
    <span class="stat-ic ic-teal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/></svg></span>
    <div class="stat-info">
      <div class="num"><?php echo $stats['enquiries']; ?></div>
      <div class="lbl">Total Enquiries</div>
      <a class="mini" href="enquiries.php">Manage &rarr;</a>
    </div>
  </div>
  <div class="stat-card<?php echo $stats['new_enquiries'] > 0 ? ' accent' : ''; ?>">
    <span class="stat-ic ic-red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg></span>
    <div class="stat-info">
      <div class="num"><?php echo $stats['new_enquiries']; ?></div>
      <div class="lbl">New Enquiries</div>
      <a class="mini" href="enquiries.php?status=new">Review &rarr;</a>
    </div>
  </div>
  <div class="stat-card">
    <span class="stat-ic ic-teal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 3 3 5v16l6-2 6 2 6-2V3l-6 2-6-2ZM9 3v16M15 5v16"/></svg></span>
    <div class="stat-info">
      <div class="num"><?php echo $stats['tours']; ?></div>
      <div class="lbl">Signature Tours</div>
      <a class="mini" href="tours.php">Manage &rarr;</a>
    </div>
  </div>
  <div class="stat-card">
    <span class="stat-ic ic-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></span>
    <div class="stat-info">
      <div class="num"><?php echo $stats['destinations']; ?></div>
      <div class="lbl">Destinations</div>
      <a class="mini" href="destinations.php">Manage &rarr;</a>
    </div>
  </div>
  <div class="stat-card">
    <span class="stat-ic ic-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/></svg></span>
    <div class="stat-info">
      <div class="num"><?php echo $stats['news']; ?></div>
      <div class="lbl">News Items</div>
      <a class="mini" href="news.php">Manage &rarr;</a>
    </div>
  </div>
  <div class="stat-card">
    <span class="stat-ic ic-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg></span>
    <div class="stat-info">
      <div class="num"><?php echo $stats['faqs']; ?></div>
      <div class="lbl">FAQs</div>
      <a class="mini" href="faqs.php">Manage &rarr;</a>
    </div>
  </div>
</div>

<div class="detail-grid">
  <!-- Recent enquiries -->
  <div class="a-card">
    <div class="a-card-head">
      <h2>Recent Enquiries</h2>
      <a href="enquiries.php" class="btn btn-outline btn-sm">View All (<?php echo $stats['enquiries']; ?>)</a>
    </div>
    <div class="a-card-body flush a-table-wrap">
      <?php if (!$recentEnquiries): ?>
        <div class="empty-note">Abhi koi enquiry nahi aayi. Website ka form submit hone par yahan dikhegi.</div>
      <?php else: ?>
      <table class="a-table">
        <thead><tr><th>Name</th><th>Trip Type</th><th>Destination</th><th>Received</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($recentEnquiries as $en): ?>
          <tr>
            <td>
              <span class="t-title"><?php echo e($en['name']); ?></span><br>
              <span class="t-sub"><?php echo e($en['email']); ?></span>
            </td>
            <td><span class="badge badge-teal"><?php echo e($en['trip_type'] ?: '—'); ?></span></td>
            <td><?php echo e($en['destination'] ?: '—'); ?></td>
            <td class="muted small"><?php echo e(date('d M Y, h:i A', strtotime($en['created_at']))); ?></td>
            <td><?php echo enquiry_pill((string) $en['status']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>

  <!-- Quick links -->
  <div class="a-card">
    <div class="a-card-head"><h2>Quick Links</h2></div>
    <div class="a-card-body quick-links">
      <a href="tour-form.php" class="btn btn-primary btn-block">+ Add New Itinerary</a>
      <a href="destination-form.php" class="btn btn-outline btn-block">+ Add Destination</a>
      <a href="news-form.php" class="btn btn-outline btn-block">+ Add News Item</a>
      <a href="faqs.php" class="btn btn-outline btn-block">Manage FAQs</a>
      <a href="enquiries.php?status=new" class="btn btn-outline btn-block">New Enquiries<?php if ($stats['new_enquiries']): ?> (<?php echo $stats['new_enquiries']; ?>)<?php endif; ?></a>
      <a href="settings.php" class="btn btn-accent btn-block">Site Settings (Brand, Hero, SEO)</a>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
