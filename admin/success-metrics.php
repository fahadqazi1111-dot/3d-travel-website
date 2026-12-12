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
<div class="a-card">
  <div class="a-card-head"><h2>Success Metrics — KPI baselines</h2></div>
  <div class="a-card-body">
    <p class="small muted">
      These baselines power the UX framework's success criteria. They are <strong>placeholder values</strong> —
      <strong>update with real data from GA4</strong> once analytics is connected and a representative
      sample (≈ 4 weeks) has been collected. Reviewed monthly.
    </p>
    <p class="small muted" style="margin-top:6px;">
      <strong>Connected sources:</strong> GA4 (events: <code>wa_click</code>, <code>form_submit_success</code>,
      <code>itinerary_view</code>) via <code>assets/js/analytics.js</code> · Microsoft Clarity (UX-33) ·
      CrUX / PageSpeed Insights for Core Web Vitals.
    </p>
  </div>
</div>

<div class="a-card">
  <div class="a-card-head"><h2>Baseline KPIs</h2></div>
  <div class="a-card-body">
    <div class="table-wrap">
      <table class="a-table">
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
            <td><strong><?php echo e($k['label']); ?></strong></td>
            <td><?php echo e($k['baseline']); ?></td>
            <td><?php echo e($k['target']); ?></td>
            <td><span class="muted"><?php echo e($k['source']); ?></span></td>
            <td><?php echo e($k['owner']); ?></td>
            <td><?php echo e($k['last_reviewed']); ?></td>
            <td><span class="muted"><?php echo e($k['note']); ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="small muted" style="margin-top:10px;">
      How to update: replace the placeholder baseline value with the live GA4 figure
      (GA4 → Engagements → Events / Conversions). Set <strong>Last reviewed</strong> to today.
    </p>
  </div>
</div>

<div class="a-card">
  <div class="a-card-head"><h2>Funnel model</h2></div>
  <div class="a-card-body">
    <p class="small muted">
      The corridor conversion funnel the KPIs sit on:
    </p>
    <ol class="small" style="margin-left:18px; line-height:1.7;">
      <li><strong>Reach</strong> — search / paid / direct traffic lands on a guide or pillar page.</li>
      <li><strong>Engage</strong> — visitor reads an itinerary or guide (≥ 30s, scroll ≥ 50%).</li>
      <li><strong>Consider</strong> — visitor opens a tour.php detail page (UX-22 fires <code>itinerary_view</code>).</li>
      <li><strong>Contact</strong> — WhatsApp click or enquiry form submission.</li>
      <li><strong>Book</strong> — deposit received against an itinerary (offline, WhatsApp-side).</li>
      <li><strong>Travel</strong> — departure confirmed, on-trip ground line live.</li>
    </ol>
    <p class="small muted" style="margin-top:8px;">
      KPIs above measure steps 1–4. Steps 5–6 are tracked on the WhatsApp side and in the
      admin Enquiries sheet.
    </p>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
