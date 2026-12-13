<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — print-tour.php (?slug=)
 *  Proper print sheet for an itinerary: a standalone, beautifully
 *  typeset A4 document — NOT a raw browser print of the page.
 *  Opened from tour.php "Save as PDF". Toolbar prints / saves PDF;
 *  everything chrome is stripped when the print dialog renders.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$t = null;
try {
    if ($slug !== '') {
        $t = qrow('SELECT * FROM tours WHERE slug = ? AND status = 1', [$slug]);
    }
} catch (Throwable $ex) {
    $t = null;
}

if (!$t) {
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>Itinerary not found — ' . e(brand()) . '</title></head>';
    echo '<body style="font-family:system-ui,sans-serif;background:#faf6ef;color:#1c1a16;display:grid;place-items:center;min-height:100vh;margin:0">';
    echo '<div style="text-align:center;padding:32px">';
    echo '<p style="font-size:13px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:#b4552d;margin:0 0 10px">Itinerary sheet</p>';
    echo '<h1 style="font-size:26px;margin:0 0 8px">This sheet has moved on</h1>';
    echo '<p style="color:#6c665c;margin:0 0 22px">The itinerary you opened is no longer live. Browse the current journeys instead.</p>';
    echo '<a href="' . e(url('tours.php')) . '" style="display:inline-flex;padding:12px 22px;border-radius:999px;background:#1c1a16;color:#fff;text-decoration:none;font-weight:600;font-size:14px">Browse itineraries</a>';
    echo '</div></body></html>';
    return;
}

/* FULL SITE translation overlay (hi/tl) */
$tid = (string) $t['id'];
$tRows = [$t];
apply_content_translations($tRows, 'tour');
$t = $tRows[0];

$days = tour_days_tr($t['days'], $tid);
$directionChip = ($t['direction'] === 'Philippines → India') ? 'Philippines → India' : 'India → Philippines';
$coverImg = trim((string) $t['image']) !== '' ? img_url($t['image']) : '';

$indiaPhoneDisp = setting('phone_display', '+91 98765 43210');
$indiaPhone     = preg_replace('/\D+/', '', setting('wa_number', '919876543210'));
$manilaPhoneDisp = setting('manila_phone_display', '+63 917 800 5599');
$manilaPhone     = preg_replace('/\D+/', '', setting('manila_phone', '639178005599'));
$emailAddr       = setting('contact_email', 'hello@archipelagoandco.com');
$siteUrl         = rtrim(BASE_URL, '/');
$generatedOn     = date('j M Y');

$pageTitle = $t['title'] . ' — Itinerary sheet — ' . brand();
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="<?php echo e(current_lang()); ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?php echo e($pageTitle); ?></title>
<style>
  :root {
    --ink: #201d18;
    --muted: #6f6a60;
    --line: #e5ddcd;
    --butter: #f5c76a;
    --butter-soft: #faf1dc;
    --sand: #faf6ef;
    --terracotta: #b4552d;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { background: #f1ede4; }
  body {
    font-family: 'DM Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
    color: var(--ink);
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }
  .sheet {
    max-width: 800px;
    margin: 0 auto;
    background: #fff;
    padding: 34px 40px 40px;
  }

  /* — floating toolbar (screen only) — */
  .toolbar {
    position: sticky;
    top: 0;
    z-index: 10;
    display: flex;
    justify-content: center;
    gap: 10px;
    padding: 14px;
    background: rgba(241, 237, 228, 0.9);
    backdrop-filter: blur(8px);
  }
  .toolbar a, .toolbar button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 44px;
    padding: 11px 20px;
    border-radius: 999px;
    font: 600 14px/1 'DM Sans', system-ui, sans-serif;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid transparent;
    transition: transform 0.18s, filter 0.18s;
  }
  .toolbar a:hover, .toolbar button:hover { transform: translateY(-1px); filter: brightness(1.04); }
  .toolbar .tb-back { background: #fff; color: var(--ink); border-color: var(--line); }
  .toolbar .tb-print { background: var(--butter); color: #201a0b; box-shadow: 0 10px 26px -12px rgba(120, 84, 20, 0.55); }
  .toolbar svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

  /* — masthead — */
  .masthead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 14px;
    border-bottom: 2px solid var(--ink);
  }
  .brandline { display: flex; align-items: center; gap: 10px; }
  .brandline .mark {
    width: 30px; height: 30px;
    display: grid; place-items: center;
    border-radius: 9px;
    background: var(--butter);
    color: #201a0b;
  }
  .brandline .mark svg { width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; transform: rotate(-45deg); }
  .brandline .name { font-size: 16.5px; font-weight: 800; letter-spacing: -0.01em; }
  .masthead .doc-tag {
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--terracotta);
    text-align: right;
  }
  .masthead .doc-tag small { display: block; font-weight: 600; letter-spacing: 0.06em; text-transform: none; color: var(--muted); margin-top: 3px; font-size: 10.5px; }

  /* — title block — */
  h1.title {
    margin-top: 22px;
    font-size: 30px;
    line-height: 1.12;
    letter-spacing: -0.02em;
    font-weight: 800;
  }
  .tagline {
    margin-top: 6px;
    font-family: Georgia, 'Times New Roman', serif;
    font-style: italic;
    font-size: 15.5px;
    color: var(--muted);
  }
  .meta-chips { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 14px; }
  .chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    background: var(--sand);
    border: 1px solid var(--line);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.02em;
    color: var(--ink);
  }
  .chip svg { width: 12px; height: 12px; fill: none; stroke: var(--terracotta); stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

  .cover { margin-top: 18px; }
  .cover img {
    width: 100%;
    max-height: 190px;
    object-fit: cover;
    border-radius: 14px;
    border: 1px solid var(--line);
  }

  /* — day-by-day — */
  .section-label {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 28px 0 14px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--terracotta);
  }
  .section-label::after { content: ''; flex: 1; height: 1px; background: var(--line); }
  .day {
    display: flex;
    gap: 14px;
    padding: 13px 0;
    border-bottom: 1px solid var(--line);
    break-inside: avoid;
    page-break-inside: avoid;
  }
  .day:last-child { border-bottom: 0; }
  .day .num {
    flex: none;
    width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    border-radius: 999px;
    background: var(--butter);
    color: #201a0b;
    font-size: 13px;
    font-weight: 800;
  }
  .day .day-body { flex: 1; min-width: 0; }
  .day h3 { font-size: 14.5px; font-weight: 700; letter-spacing: -0.01em; }
  .day .day-text { margin-top: 4px; font-size: 12.8px; line-height: 1.62; color: #4c463c; }
  .day .day-text p + p { margin-top: 6px; }

  /* — price panel — */
  .price-panel {
    margin-top: 26px;
    padding: 20px 22px;
    border-radius: 16px;
    background: var(--butter-soft);
    border: 1px solid #ecd9a8;
    break-inside: avoid;
    page-break-inside: avoid;
  }
  .price-panel .pp-label { font-size: 10.5px; font-weight: 800; letter-spacing: 0.18em; text-transform: uppercase; color: var(--terracotta); }
  .price-panel .pp-amount { margin-top: 6px; font-size: 24px; font-weight: 800; letter-spacing: -0.02em; }
  .price-panel .pp-amount span { font-size: 13px; font-weight: 600; color: var(--muted); letter-spacing: 0; }
  .price-panel .pp-note { margin-top: 8px; font-size: 11.3px; line-height: 1.6; color: var(--muted); }

  /* — booking footer strip — */
  .book-strip {
    margin-top: 26px;
    padding: 16px 20px;
    border-radius: 16px;
    background: var(--ink);
    color: #fff;
    display: flex;
    flex-wrap: wrap;
    gap: 10px 26px;
    align-items: center;
    justify-content: space-between;
    break-inside: avoid;
    page-break-inside: avoid;
  }
  .book-strip .bs-brand { font-weight: 800; font-size: 13.5px; letter-spacing: -0.01em; }
  .book-strip .bs-contact { display: flex; flex-wrap: wrap; gap: 6px 18px; font-size: 11.5px; color: rgba(255,255,255,0.82); }
  .book-strip .bs-contact b { color: #fff; font-weight: 700; }
  .fineprint {
    margin-top: 14px;
    font-size: 10px;
    line-height: 1.6;
    color: var(--muted);
  }

  @page { size: A4; margin: 12mm; }

  @media print {
    html, body { background: #fff; }
    .toolbar { display: none !important; }
    .sheet {
      max-width: none;
      margin: 0;
      padding: 0;
      background: #fff;
    }
    .cover img { max-height: 150px; }
    .day, .price-panel, .book-strip { break-inside: avoid; page-break-inside: avoid; }
  }

  @media (max-width: 560px) {
    .sheet { padding: 22px 18px 26px; }
    h1.title { font-size: 24px; }
    .masthead { flex-wrap: wrap; }
  }
</style>
</head>
<body>
  <div class="toolbar no-print" role="toolbar" aria-label="Print actions">
    <a class="tb-back" href="<?php echo e(url('tour.php') . '?slug=' . rawurlencode($slug)); ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
      Back to itinerary
    </a>
    <button type="button" class="tb-print" onclick="window.print()">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8" rx="1"/></svg>
      Print / Save as PDF
    </button>
  </div>

  <article class="sheet">
    <header class="masthead">
      <div class="brandline">
        <span class="mark" aria-hidden="true">
          <svg viewBox="0 0 24 24"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
        </span>
        <span class="name"><?php echo e(brand()); ?></span>
      </div>
      <div class="doc-tag">
        Itinerary sheet
        <small>Prepared <?php echo e($generatedOn); ?> · reverified monthly</small>
      </div>
    </header>

    <h1 class="title"><?php echo e($t['title']); ?></h1>
    <?php if (trim((string) $t['tagline']) !== ''): ?>
    <p class="tagline"><?php echo e($t['tagline']); ?></p>
    <?php endif; ?>

    <div class="meta-chips">
      <span class="chip">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M3 10h18M8 2v4"/></svg>
        <?php echo e($t['nights']); ?>
      </span>
      <span class="chip">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3 4 7l4 4"/><path d="M4 7h16"/><path d="m16 21 4-4-4-4"/><path d="M20 17H4"/></svg>
        <?php echo e($directionChip); ?>
      </span>
      <?php if (trim((string) $t['best_for']) !== ''): ?>
      <span class="chip">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <?php echo e($t['best_for']); ?>
      </span>
      <?php endif; ?>
    </div>

    <?php if ($coverImg !== ''): ?>
    <figure class="cover">
      <img src="<?php echo e($coverImg); ?>" alt="<?php echo e($t['title']); ?> — itinerary cover">
    </figure>
    <?php endif; ?>

    <p class="section-label">Day-by-day plan</p>
    <?php foreach ($days as $di => $d): ?>
    <div class="day">
      <span class="num" aria-hidden="true"><?php echo (int) ($di + 1); ?></span>
      <div class="day-body">
        <h3><?php echo e(trim((string) ($d['timing'] ?? ('Day ' . ($di + 1))))); ?></h3>
        <div class="day-text"><?php echo nl2p((string) ($d['activity'] ?? '')); ?></div>
      </div>
    </div>
    <?php endforeach; ?>

    <div class="price-panel">
      <p class="pp-label">Land package · from</p>
      <p class="pp-amount"><?php echo e(inr((int) $t['price_inr'])); ?> <span>/ person <span aria-hidden="true">·</span> twin sharing</span></p>
      <p class="pp-note">
        International flights are billed separately at actuals. A PHP quote is available on request at the day's rate.
        Stays, private transfers, guided days and listed meals as per the plan above; named hotels and photos are shared at booking confirmation.
      </p>
    </div>

    <div class="book-strip">
      <span class="bs-brand"><?php echo e(brand()); ?></span>
      <span class="bs-contact">
        <span><b>India</b> <?php echo e($indiaPhoneDisp); ?></span>
        <span><b>Manila</b> <?php echo e($manilaPhoneDisp); ?></span>
        <span><?php echo e($emailAddr); ?></span>
        <span><?php echo e(preg_replace('#^https?://#', '', $siteUrl)); ?></span>
      </span>
    </div>

    <p class="fineprint">
      Prices are indicative and reconfirmed in writing before any booking. Visa and entry rules are reverified monthly against official DFA / MEA sources.
      Generated from the live itinerary sheet on <?php echo e($generatedOn); ?> — ask your trip designer for the latest version before you book.
    </p>
  </article>
</body>
</html>
