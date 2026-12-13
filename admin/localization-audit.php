<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Localization Audit (UX-52)
 *  Admin view. Lists every t() key the public site uses (per language)
 *  with completion status, and a placeholder note about auditing the
 *  Hindi / Filipino translations against the English defaults.
 * ============================================================
 */
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'Localization Audit';

/* Pull hi / tl dictionary counts from includes/lang/{hi,tl}.php */
$hiDict = is_file(ROOT_PATH . '/includes/lang/hi.php') ? (require ROOT_PATH . '/includes/lang/hi.php') : [];
$tlDict = is_file(ROOT_PATH . '/includes/lang/tl.php') ? (require ROOT_PATH . '/includes/lang/tl.php') : [];

/* Pull DB-content translation counts per language (hi / tl). */
$hiDB = 0; $tlDB = 0;
try {
    $hiDB = (int) qval("SELECT COUNT(*) FROM content_translations WHERE lang = 'hi'");
    $tlDB = (int) qval("SELECT COUNT(*) FROM content_translations WHERE lang = 'tl'");
} catch (Throwable $ex) {
    /* table missing — non-fatal */
}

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
/* Numbered step list */
.apx-steps { list-style: none; counter-reset: apxstep; margin: 0; padding: 0; display: grid; gap: 12px; }
.apx-steps li { counter-increment: apxstep; display: flex; align-items: flex-start; gap: 12px; font-size: 13.5px; line-height: 1.6; color: var(--apx-muted); }
.apx-steps li::before { content: counter(apxstep); flex-shrink: 0; display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border-radius: 999px; background: oklch(0.89 0.07 88 / 0.35); border: 1px solid var(--apx-border-soft); font-size: 12px; font-weight: 700; color: var(--apx-fg); }
.apx-steps li strong { color: var(--apx-fg); }
/* Callout strip */
.apx-callout { margin: 16px 0 0; background: oklch(0.89 0.07 88 / 0.18); border: 1px solid var(--apx-border); border-radius: 12px; padding: 14px 16px; font-size: 13px; line-height: 1.65; color: var(--apx-muted); }
.apx-callout strong { color: var(--apx-fg); }
</style>

  <!-- Page intro -->
  <div class="a-card">
    <div class="a-card-body">
      <p class="apx-eyebrow">Internationalization &middot; UX-52</p>
      <h2 class="apx-h apx-h-lg">Localization audit &mdash; Hindi &amp; Filipino</h2>
      <p class="apx-lead">
        Audit the <strong>Hindi</strong> and <strong>Filipino</strong> translations against the
        English defaults. Every new static string the public site uses must be wrapped in
        <code>t('key', 'English default')</code> — the fallback is shipped to users if the
        translated string is missing. DB content (tours, destinations, FAQs, services, news)
        is translated separately via the <code>content_translations</code> table.
      </p>
    </div>
  </div>

  <!-- Coverage tiles (data-driven from the dictionaries + content_translations counts above) -->
  <div class="apx-tiles">
    <div class="apx-tile">
      <p class="t-lbl">Hindi &middot; static keys</p>
      <p class="t-val"><?php echo e(number_format((float) count($hiDict))); ?></p>
      <p class="t-note"><strong>Source:</strong> includes/lang/hi.php</p>
    </div>
    <div class="apx-tile">
      <p class="t-lbl">Hindi &middot; DB rows</p>
      <p class="t-val"><?php echo e(number_format($hiDB)); ?></p>
      <p class="t-note"><strong>Source:</strong> content_translations (lang = 'hi')</p>
    </div>
    <div class="apx-tile">
      <p class="t-lbl">Filipino &middot; static keys</p>
      <p class="t-val"><?php echo e(number_format((float) count($tlDict))); ?></p>
      <p class="t-note"><strong>Source:</strong> includes/lang/tl.php</p>
    </div>
    <div class="apx-tile">
      <p class="t-lbl">Filipino &middot; DB rows</p>
      <p class="t-val"><?php echo e(number_format($tlDB)); ?></p>
      <p class="t-note"><strong>Source:</strong> content_translations (lang = 'tl')</p>
    </div>
  </div>

  <!-- Audit process -->
  <div class="a-card">
    <div class="a-card-head">
      <p class="apx-eyebrow">Audit Process</p>
      <h2 class="apx-h apx-h-md">How the desk audits translations</h2>
    </div>
    <div class="a-card-body">
      <ol class="apx-steps">
        <li><span>Read every page in <code>?lang=hi</code> and <code>?lang=tl</code> on the staging site.</span></li>
        <li><span>For each English string that does not render in the translated language, add the missing key to <code>includes/lang/{hi,tl}.php</code> (for static text) or to the <code>content_translations</code> table (for DB content).</span></li>
        <li><span><strong>Proofread:</strong> have a native speaker proofread the translated strings — do not rely solely on machine translation for premium B2B copy.</span></li>
        <li><span><strong>Lang attribute:</strong> set the <code>lang</code> attribute on translated pages — already done via <code>&lt;html lang="&lt;?php echo current_lang(); ?&gt;"&gt;</code> in <code>includes/head.php</code>.</span></li>
      </ol>
    </div>
  </div>

  <!-- Dictionary coverage table -->
  <div class="a-card">
    <div class="a-card-head">
      <p class="apx-eyebrow">Coverage</p>
      <h2 class="apx-h apx-h-md">Dictionary coverage</h2>
    </div>
    <div class="a-card-body">
      <div class="apx-twrap">
        <table class="apx-table">
          <thead>
            <tr>
              <th>Language</th>
              <th>Static string keys (includes/lang/xx.php)</th>
              <th>DB-content translations</th>
              <th>Last reviewed</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><span class="t-strong">Hindi</span> <span class="t-muted">(hi)</span></td>
              <td><?php echo e(number_format((float) count($hiDict))); ?> keys</td>
              <td><?php echo e(number_format($hiDB)); ?> rows</td>
              <td class="t-muted">—</td>
            </tr>
            <tr>
              <td><span class="t-strong">Filipino</span> <span class="t-muted">(tl)</span></td>
              <td><?php echo e(number_format((float) count($tlDict))); ?> keys</td>
              <td><?php echo e(number_format($tlDB)); ?> rows</td>
              <td class="t-muted">—</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="apx-callout">
        <strong>Tip:</strong> grep the codebase for <code>t(</code> calls — every key not present in the hi/tl file
        falls back to the English default at runtime. New strings added in P2/P3 are wrapped
        in <code>t()</code> with English defaults; the translation keys still need to be added.
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
