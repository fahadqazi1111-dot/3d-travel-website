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
<div class="a-card">
  <div class="a-card-head"><h2>Localization audit — Hindi &amp; Filipino</h2></div>
  <div class="a-card-body">
    <p class="small muted">
      Audit the <strong>Hindi</strong> and <strong>Filipino</strong> translations against the
      English defaults. Every new static string the public site uses must be wrapped in
      <code>t('key', 'English default')</code> — the fallback is shipped to users if the
      translated string is missing. DB content (tours, destinations, FAQs, services, news)
      is translated separately via the <code>content_translations</code> table.
    </p>
    <p class="small" style="margin-top:8px;">
      <strong>Process:</strong>
    </p>
    <ol class="small" style="margin-left:18px; line-height:1.7;">
      <li>Read every page in <code>?lang=hi</code> and <code>?lang=tl</code> on the staging site.</li>
      <li>For each English string that does not render in the translated language, add the missing key to <code>includes/lang/{hi,tl}.php</code> (for static text) or to the <code>content_translations</code> table (for DB content).</li>
      <li>Have a native speaker proofread the translated strings — do not rely solely on machine translation for premium B2B copy.</li>
      <li>Set the <code>lang</code> attribute on translated pages — already done via <code>&lt;html lang="&lt;?php echo current_lang(); ?&gt;"&gt;</code> in <code>includes/head.php</code>.</li>
    </ol>
  </div>
</div>

<div class="a-card">
  <div class="a-card-head"><h2>Dictionary coverage</h2></div>
  <div class="a-card-body">
    <div class="table-wrap">
      <table class="a-table">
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
            <td><strong>Hindi</strong> (hi)</td>
            <td><?php echo e(number_format((float) count($hiDict))); ?> keys</td>
            <td><?php echo e(number_format($hiDB)); ?> rows</td>
            <td>—</td>
          </tr>
          <tr>
            <td><strong>Filipino</strong> (tl)</td>
            <td><?php echo e(number_format((float) count($tlDict))); ?> keys</td>
            <td><?php echo e(number_format($tlDB)); ?> rows</td>
            <td>—</td>
          </tr>
        </tbody>
      </table>
    </div>
    <p class="small muted" style="margin-top:10px;">
      Tip: grep the codebase for <code>t(</code> calls — every key not present in the hi/tl file
      falls back to the English default at runtime. New strings added in P2/P3 are wrapped
      in <code>t()</code> with English defaults; the translation keys still need to be added.
    </p>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
