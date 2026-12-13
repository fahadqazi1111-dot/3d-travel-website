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
<div class="apx-page">
<style>
/* ---- Scoped re-skin — Archipelago & Co. design system tokens (mirrors assets/css/style.css) ---- */
@font-face {
  font-family: 'Fraunces Variable';
  font-style: normal;
  font-display: swap;
  font-weight: 100 900;
  src: url('../assets/fonts/files/fraunces-latin-soft-normal.woff2') format('woff2-variations');
}
.apx-page {
  --apx-fg: oklch(0.26 0.032 218);
  --apx-muted: oklch(0.42 0.02 218);
  --apx-card: oklch(0.996 0.004 90);
  --apx-butter: oklch(0.89 0.07 88);
  --apx-lagoon: oklch(0.62 0.09 205);
  --apx-terracotta: oklch(0.63 0.16 38);
  --apx-whatsapp: oklch(0.62 0.135 152);
  --apx-border: oklch(0.26 0.032 218 / 0.10);
  --apx-border-soft: oklch(0.26 0.032 218 / 0.06);
  --apx-shadow: 0 1px 2px oklch(0.28 0.03 214 / 0.05), 0 14px 34px -14px oklch(0.5 0.09 55 / 0.15);
  color: var(--apx-fg);
}
/* Cards: rounded-[1.75rem] + shadow-soft, p-5/p-6 rhythm inside */
.apx-page .a-card { border-radius: 1.75rem; border-color: var(--apx-border); background: var(--apx-card); box-shadow: var(--apx-shadow); overflow: hidden; }
.apx-page .a-card-head { display: block; padding: 20px 24px 16px; border-bottom: 1px solid var(--apx-border-soft); }
.apx-page .a-card-body { padding: 20px 24px 24px; }
/* Eyebrow label */
.apx-eyebrow { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.22em; color: var(--apx-terracotta); margin: 0 0 8px; }
/* Display headings */
.apx-page .apx-h { font-family: 'Fraunces Variable', Georgia, 'Times New Roman', serif; font-variation-settings: "SOFT" 100; letter-spacing: -0.015em; font-weight: 600; color: var(--apx-fg); margin: 0; }
.apx-page .apx-h.apx-h-lg { font-size: 1.7rem; line-height: 1.2; }
.apx-page .apx-h.apx-h-md { font-size: 1.25rem; line-height: 1.25; }
/* Copy */
.apx-lead { font-size: 14.5px; line-height: 1.65; color: var(--apx-muted); margin: 12px 0 0; max-width: 72ch; }
.apx-note { font-size: 13px; line-height: 1.65; color: var(--apx-muted); margin: 14px 0 0; }
.apx-note strong { color: var(--apx-fg); }
.apx-page code { background: oklch(0.26 0.032 218 / 0.06); border: 1px solid var(--apx-border-soft); border-radius: 6px; padding: 1px 6px; font-size: 0.85em; color: var(--apx-fg); }
.apx-page a:not(.btn) { color: var(--apx-lagoon); font-weight: 600; text-decoration: none; border-bottom: 1px solid oklch(0.62 0.09 205 / 0.3); }
.apx-page a:not(.btn):hover { border-bottom-color: var(--apx-lagoon); }
/* KPI tiles: grid gap-4 · sm:2 · lg:4 */
.apx-tiles { display: grid; gap: 16px; grid-template-columns: minmax(0, 1fr); }
@media (min-width: 640px) { .apx-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (min-width: 1024px) { .apx-tiles { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
.apx-tile { background: var(--apx-card); border: 1px solid var(--apx-border); border-radius: 1rem; padding: 20px; box-shadow: var(--apx-shadow); min-width: 0; }
.apx-tile .t-lbl { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.14em; color: var(--apx-muted); margin: 0; }
.apx-tile .t-val { font-family: 'Fraunces Variable', Georgia, 'Times New Roman', serif; font-variation-settings: "SOFT" 100; letter-spacing: -0.015em; font-size: 1.75rem; font-weight: 600; line-height: 1.15; color: var(--apx-fg); margin: 10px 0 0; }
.apx-tile .t-note { font-size: 12.5px; line-height: 1.5; color: var(--apx-muted); margin: 12px 0 0; padding-top: 10px; border-top: 1px dashed var(--apx-border); }
.apx-tile .t-note strong { color: var(--apx-fg); }
/* Tables: overflow-x-auto rounded-2xl border bg-card wrapper */
.apx-twrap { overflow-x: auto; max-height: 24rem; overflow-y: auto; background: var(--apx-card); border: 1px solid var(--apx-border); border-radius: 1rem; box-shadow: var(--apx-shadow); scrollbar-width: thin; scrollbar-color: oklch(0.26 0.032 218 / 0.28) transparent; }
.apx-table { width: 100%; min-width: 640px; border-collapse: separate; border-spacing: 0; text-align: left; font-size: 13.5px; color: var(--apx-fg); }
.apx-table th { position: sticky; top: 0; z-index: 1; background: oklch(0.953 0.012 88); font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.14em; color: var(--apx-muted); padding: 12px 16px; text-align: left; white-space: nowrap; }
.apx-table td { padding: 12px 16px; border-top: 1px solid var(--apx-border-soft); vertical-align: top; line-height: 1.55; }
.apx-table tbody tr:hover td { background: oklch(0.26 0.032 218 / 0.025); }
.apx-table .t-strong { font-weight: 700; color: var(--apx-fg); }
.apx-table .t-muted { color: var(--apx-muted); }
.apx-table .t-nowrap { white-space: nowrap; }
/* Status pills */
.apx-pill { display: inline-flex; align-items: center; gap: 6px; border-radius: 999px; padding: 4px 10px; font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; white-space: nowrap; }
.apx-pill::before { content: ""; width: 6px; height: 6px; border-radius: 999px; background: currentColor; }
.apx-pill--ok { background: oklch(0.62 0.135 152 / 0.12); color: var(--apx-whatsapp); }
.apx-pill--wait { background: oklch(0.89 0.07 88 / 0.25); color: oklch(0.26 0.032 218 / 0.7); }
.apx-pill--bad { background: oklch(0.63 0.16 38 / 0.15); color: var(--apx-terracotta); }
/* Callout strip */
.apx-callout { margin: 16px 0 0; background: oklch(0.89 0.07 88 / 0.18); border: 1px solid var(--apx-border); border-radius: 12px; padding: 14px 16px; font-size: 13px; line-height: 1.65; color: var(--apx-muted); }
.apx-callout strong { color: var(--apx-fg); }
</style>

  <!-- Page intro -->
  <div class="a-card">
    <div class="a-card-body">
      <p class="apx-eyebrow">Content Integrity &middot; UX-35</p>
      <h2 class="apx-h apx-h-lg">Verification Log</h2>
      <p class="apx-lead">
        Every fact on the public site that is checked against an official source —
        visa rules, flight schedules, festival dates, typhoon handling, payment methods.
        Reviewed monthly by the desk before the homepage "Last verified" badge is bumped.
      </p>
      <p class="apx-note">
        The same table renders on the public <a href="<?php echo e(url('about.php')); ?>#verification-log" target="_blank" rel="noopener">About page</a>
        (anchor <code>#verification-log</code>) so travellers can audit it too.
      </p>
    </div>
  </div>

  <?php
  /* Status roll-up tiles — derived from verification_log_entries() (view-only, no business logic change). */
  $totalEntries  = count($entries);
  $verifiedCount = 0;
  $pendingCount  = 0;
  $staleCount    = 0;
  foreach ($entries as $entryRow) {
      if (($entryRow['status'] ?? '') === 'verified') {
          $verifiedCount++;
      } elseif (($entryRow['status'] ?? '') === 'pending') {
          $pendingCount++;
      } elseif (($entryRow['status'] ?? '') === 'stale') {
          $staleCount++;
      }
  }
  $latestReview = verification_last_date();
  ?>
  <div class="apx-tiles">
    <div class="apx-tile">
      <p class="t-lbl">Entries tracked</p>
      <p class="t-val"><?php echo e(number_format((float) $totalEntries)); ?></p>
      <p class="t-note"><strong>Latest review:</strong> <?php echo $latestReview !== '' ? e($latestReview) : '—'; ?></p>
    </div>
    <div class="apx-tile">
      <p class="t-lbl">Verified</p>
      <p class="t-val"><?php echo e(number_format((float) $verifiedCount)); ?></p>
      <p class="t-note">Current against the official source.</p>
    </div>
    <div class="apx-tile">
      <p class="t-lbl">Pending recheck</p>
      <p class="t-val"><?php echo e(number_format((float) $pendingCount)); ?></p>
      <p class="t-note">Scheduled for the monthly desk review.</p>
    </div>
    <div class="apx-tile">
      <p class="t-lbl">Stale — recheck</p>
      <p class="t-val"><?php echo e(number_format((float) $staleCount)); ?></p>
      <p class="t-note">Flagged for an out-of-cycle source check.</p>
    </div>
  </div>

  <!-- Last verified table -->
  <div class="a-card">
    <div class="a-card-head">
      <p class="apx-eyebrow">Monthly Recheck</p>
      <h2 class="apx-h apx-h-md">Last verified — current entries</h2>
    </div>
    <div class="a-card-body">
      <?php
      $statusPill = [
          'verified' => ['ok',   'Verified'],
          'pending'  => ['wait', 'Pending'],
          'stale'    => ['bad',  'Stale — recheck'],
      ];
      ?>
      <div class="apx-twrap">
        <table class="apx-table">
          <thead>
            <tr>
              <th>Claim</th>
              <th>Official source</th>
              <th>Last verified</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($entries as $entryRow): ?>
            <?php $pill = $statusPill[$entryRow['status']] ?? ['wait', ucfirst((string) ($entryRow['status'] ?? 'pending'))]; ?>
            <tr>
              <td class="t-strong"><?php echo e($entryRow['claim']); ?></td>
              <td class="t-muted"><?php echo e($entryRow['source']); ?></td>
              <td class="t-nowrap t-muted"><?php echo e($entryRow['last_verified']); ?></td>
              <td><span class="apx-pill apx-pill--<?php echo e($pill[0]); ?>"><?php echo e($pill[1]); ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="apx-callout">
        <strong>To edit:</strong> open <code>includes/verification-log.php</code> and update
        <code>last_verified</code> (ISO date) and <code>status</code> ('verified' | 'pending' | 'stale').
        Source code lives in the repo; no admin form for now — changes are reviewed in the same PR as the copy edit.
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
