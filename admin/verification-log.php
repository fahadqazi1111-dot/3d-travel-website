<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Verification Log (admin view) (UX-35)
 *  Renders the "Last verified" table from includes/verification-log.php
 *  in the admin so the desk can review and update it monthly.
 * ============================================================
 */
require_once __DIR__ . '/init.php';
require_admin();

require_once ROOT_PATH . '/includes/verification-log.php';

$pageTitle = 'Verification Log';

$entries = verification_log_entries();

require __DIR__ . '/includes/admin_header.php';
?>
<div class="a-card">
  <div class="a-card-head"><h2>Verification Log</h2></div>
  <div class="a-card-body">
    <p class="small muted">
      Every fact on the public site that is checked against an official source —
      visa rules, flight schedules, festival dates, typhoon handling, payment methods.
      Reviewed monthly by the desk before the homepage "Last verified" badge is bumped.
    </p>
    <p class="small muted" style="margin-top:6px;">
      The same table renders on the public <a href="<?php echo e(url('about.php')); ?>#verification-log" target="_blank">About page</a>
      (anchor <code>#verification-log</code>) so travellers can audit it too.
    </p>
    <p class="small" style="margin-top:8px;">
      <strong>To edit:</strong> open <code>includes/verification-log.php</code> and update
      <code>last_verified</code> (ISO date) and <code>status</code> ('verified' | 'pending' | 'stale').
      Source code lives in the repo; no admin form for now — changes are reviewed in the same PR as the copy edit.
    </p>
  </div>
</div>

<div class="a-card">
  <div class="a-card-head"><h2>Last verified — current entries</h2></div>
  <div class="a-card-body">
    <?php echo verification_log_render_table(); ?>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
