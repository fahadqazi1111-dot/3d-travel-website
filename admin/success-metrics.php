<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Success Metrics / KPI baselines (UX-32)
 *  Admin view. Defines baseline KPIs for the corridor funnel:
 *    - WhatsApp click-through rate
 *    - Enquiry form completion rate
 *    - Average itinerary views / session
 *    - Bounce rate
 *  Placeholder values — update with real GA4 data.
 * ============================================================
 */
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'Success Metrics — KPI baselines';

/* KPI rows: id, label, baseline, target, source, owner, last_reviewed.
   Placeholder values — admin should replace with real GA4 data. */
$kpis = [
    [
        'id'            => 'wa_ctr',
        'label'         => 'WhatsApp click-through rate',
        'baseline'      => '8.5%',
        'target'        => '12% within 6 months',
        'source'        => 'GA4 → outbound link clicks / sessions',
        'owner'         => 'Marketing desk',
        'last_reviewed' => '—',
        'note'          => 'Share of sessions that click a wa.me link (any page).',
    ],
    [
        'id'            => 'enq_completion',
        'label'         => 'Enquiry form completion rate',
        'baseline'      => '22%',
        'target'        => '30% within 6 months',
        'source'        => 'GA4 → form_submit_success / form_start',
        'owner'         => 'Marketing desk + UX',
        'last_reviewed' => '—',
        'note'          => 'Submitted enquiries / users who started the form.',
    ],
    [
        'id'            => 'avg_itin_views',
        'label'         => 'Average itinerary views / session',
        'baseline'      => '1.4',
        'target'        => '2.0 within 6 months',
        'source'        => 'GA4 → page_view (tour.php?slug=) / session',
        'owner'         => 'Marketing desk',
        'last_reviewed' => '—',
        'note'          => 'Average tour.php pageviews per session with ≥1 itinerary view.',
    ],
    [
        'id'            => 'bounce_rate',
        'label'         => 'Bounce rate (key landing pages)',
        'baseline'      => '48%',
        'target'        => '≤ 40% within 6 months',
        'source'        => 'GA4 → engagement_rate = 0',
        'owner'         => 'Marketing desk + UX',
        'last_reviewed' => '—',
        'note'          => 'Pages of interest: home, tours.php, tour.php?slug=…, contact.php',
    ],
    [
        'id'            => 'lcp',
        'label'         => 'LCP — Largest Contentful Paint',
        'baseline'      => '2.8s (mobile, 75th pctl)',
        'target'        => '≤ 2.5s',
        'source'        => 'CrUX / PageSpeed Insights',
        'owner'         => 'Tech desk',
        'last_reviewed' => '—',
        'note'          => 'UX-50 perf budget target — Core Web Vital "Good".',
    ],
    [
        'id'            => 'inp',
        'label'         => 'INP — Interaction to Next Paint',
        'baseline'      => '220ms (mobile, 75th pctl)',
        'target'        => '≤ 200ms',
        'source'        => 'CrUX / PageSpeed Insights',
        'owner'         => 'Tech desk',
        'last_reviewed' => '—',
        'note'          => 'UX-50 perf budget target.',
    ],
    [
        'id'            => 'cls',
        'label'         => 'CLS — Cumulative Layout Shift',
        'baseline'      => '0.12 (mobile, 75th pctl)',
        'target'        => '≤ 0.1',
        'source'        => 'CrUX / PageSpeed Insights',
        'owner'         => 'Tech desk',
        'last_reviewed' => '—',
        'note'          => 'UX-50 perf budget target.',
    ],
];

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
.apx-note.apx-note--block { margin: 0 0 16px; }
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
.apx-twrap { overflow-x: auto; background: var(--apx-card); border: 1px solid var(--apx-border); border-radius: 1rem; box-shadow: var(--apx-shadow); scrollbar-width: thin; scrollbar-color: oklch(0.26 0.032 218 / 0.28) transparent; }
.apx-table { width: 100%; min-width: 640px; border-collapse: separate; border-spacing: 0; text-align: left; font-size: 13.5px; color: var(--apx-fg); }
.apx-table th { background: oklch(0.953 0.012 88); font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.14em; color: var(--apx-muted); padding: 12px 16px; text-align: left; white-space: nowrap; }
.apx-table td { padding: 12px 16px; border-top: 1px solid var(--apx-border-soft); vertical-align: top; line-height: 1.55; }
.apx-table tbody tr:hover td { background: oklch(0.26 0.032 218 / 0.025); }
.apx-table .t-strong { font-weight: 700; color: var(--apx-fg); }
.apx-table .t-muted { color: var(--apx-muted); }
.apx-table .t-nowrap { white-space: nowrap; }
/* Numbered step list */
.apx-steps { list-style: none; counter-reset: apxstep; margin: 0; padding: 0; display: grid; gap: 12px; }
.apx-steps li { counter-increment: apxstep; display: flex; align-items: flex-start; gap: 12px; font-size: 13.5px; line-height: 1.6; color: var(--apx-muted); }
.apx-steps li::before { content: counter(apxstep); flex-shrink: 0; display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border-radius: 999px; background: oklch(0.89 0.07 88 / 0.35); border: 1px solid var(--apx-border-soft); font-size: 12px; font-weight: 700; color: var(--apx-fg); }
.apx-steps li strong { color: var(--apx-fg); }
</style>

  <!-- Page intro -->
  <div class="a-card">
    <div class="a-card-body">
      <p class="apx-eyebrow">UX Framework &middot; Success Criteria</p>
      <h2 class="apx-h apx-h-lg">Success Metrics &mdash; KPI Baselines</h2>
      <p class="apx-lead">
        These baselines power the UX framework's success criteria. They are <strong>placeholder values</strong> —
        <strong>update with real data from GA4</strong> once analytics is connected and a representative
        sample (&#8776; 4 weeks) has been collected. Reviewed monthly.
      </p>
      <p class="apx-note">
        <strong>Connected sources:</strong> GA4 (events: <code>wa_click</code>, <code>form_submit_success</code>,
        <code>itinerary_view</code>) via <code>assets/js/analytics.js</code> &middot; Microsoft Clarity (UX-33) &middot;
        CrUX / PageSpeed Insights for Core Web Vitals.
      </p>
    </div>
  </div>

  <?php
  /* Header tiles — mirror the four funnel KPIs from the table below (view-only, data-driven). */
  $kpiById = [];
  foreach ($kpis as $k) {
      $kpiById[$k['id']] = $k;
  }
  $metricTiles = [
      ['id' => 'wa_ctr',         'micro' => 'WhatsApp CTR'],
      ['id' => 'enq_completion', 'micro' => 'Enquiry completion'],
      ['id' => 'avg_itin_views', 'micro' => 'Itinerary views / session'],
      ['id' => 'bounce_rate',    'micro' => 'Bounce rate'],
  ];
  ?>
  <div class="apx-tiles">
    <?php foreach ($metricTiles as $tile): ?>
    <?php $kpi = $kpiById[$tile['id']] ?? null; if (!$kpi) { continue; } ?>
    <div class="apx-tile">
      <p class="t-lbl"><?php echo e($tile['micro']); ?></p>
      <p class="t-val"><?php echo e($kpi['baseline']); ?></p>
      <p class="t-note"><strong>Target:</strong> <?php echo e($kpi['target']); ?><br><strong>Owner:</strong> <?php echo e($kpi['owner']); ?></p>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Baseline KPI table -->
  <div class="a-card">
    <div class="a-card-head">
      <p class="apx-eyebrow">Baseline KPIs</p>
      <h2 class="apx-h apx-h-md">Corridor funnel &amp; performance baselines</h2>
    </div>
    <div class="a-card-body">
      <div class="apx-twrap">
        <table class="apx-table">
          <thead>
            <tr>
              <th>KPI</th>
              <th>Baseline</th>
              <th>Target</th>
              <th>Source</th>
              <th>Owner</th>
              <th>Last reviewed</th>
              <th>Notes</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($kpis as $k): ?>
            <tr>
              <td class="t-strong"><?php echo e($k['label']); ?></td>
              <td class="t-nowrap t-strong"><?php echo e($k['baseline']); ?></td>
              <td><?php echo e($k['target']); ?></td>
              <td class="t-muted"><?php echo e($k['source']); ?></td>
              <td class="t-nowrap"><?php echo e($k['owner']); ?></td>
              <td class="t-nowrap t-muted"><?php echo e($k['last_reviewed']); ?></td>
              <td class="t-muted"><?php echo e($k['note']); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="apx-note">
        How to update: replace the placeholder baseline value with the live GA4 figure
        (GA4 &rarr; Engagements &rarr; Events / Conversions). Set <strong>Last reviewed</strong> to today.
      </p>
    </div>
  </div>

  <!-- Funnel model -->
  <div class="a-card">
    <div class="a-card-head">
      <p class="apx-eyebrow">Funnel Model</p>
      <h2 class="apx-h apx-h-md">The corridor conversion funnel the KPIs sit on</h2>
    </div>
    <div class="a-card-body">
      <ol class="apx-steps">
        <li><span><strong>Reach</strong> — search / paid / direct traffic lands on a guide or pillar page.</span></li>
        <li><span><strong>Engage</strong> — visitor reads an itinerary or guide (≥ 30s, scroll ≥ 50%).</span></li>
        <li><span><strong>Consider</strong> — visitor opens a tour.php detail page (UX-22 fires <code>itinerary_view</code>).</span></li>
        <li><span><strong>Contact</strong> — WhatsApp click or enquiry form submission.</span></li>
        <li><span><strong>Book</strong> — deposit received against an itinerary (offline, WhatsApp-side).</span></li>
        <li><span><strong>Travel</strong> — departure confirmed, on-trip ground line live.</span></li>
      </ol>
      <p class="apx-note">
        KPIs above measure steps 1–4. Steps 5–6 are tracked on the WhatsApp side and in the
        admin Enquiries sheet.
      </p>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
