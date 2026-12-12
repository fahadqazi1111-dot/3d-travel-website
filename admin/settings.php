<?php
require_once __DIR__ . '/init.php';
require_admin();

$pageTitle = 'Site Settings';

/* Settings keys jo is panel se manage hoti hain */
$settingKeys = [
    'brand_name', 'brand_tagline', 'wa_number', 'phone_display', 'contact_email',
    'cities', 'desks_line', 'hero_style', 'hero_audio_default', 'footer_about', 'footer_credit',
    'meta_title', 'notify_email',
    // P0/P1 admin-editable business info (UX-01, UX-03, UX-08, UX-09, UX-11)
    'registered_entity', 'gstin', 'office_address_in', 'office_address_ph',
    'accreditation_iata', 'accreditation_dot',
    'about_story', 'founder_1_name', 'founder_1_role', 'founder_1_bio',
    'founder_2_name', 'founder_2_role', 'founder_2_bio',
    'flight_airline', 'flight_route', 'flight_frequency', 'flight_times',
    'payment_deposit_pct', 'payment_methods', 'payment_note',
    // UX-33: Search Console verification + Microsoft Clarity (loaded post-consent)
    'search_console_verification', 'clarity_project_id',
    // UX-54: Manila contact line + Philippine-side pricing note (audience=PH)
    'manila_phone', 'manila_phone_display', 'php_payment_note',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid. Please try again.');
        header('Location: settings.php');
        exit;
    }

    /* ---------- Change login email / username (act=change_account) ---------- */
    if (($_POST['act'] ?? '') === 'change_account') {
        $loginEmail = strtolower(trim((string) ($_POST['login_email'] ?? '')));
        $admin      = qrow('SELECT * FROM admin_users WHERE id = ?', [$_SESSION['admin_id']]);
        if (!$admin) {
            flash_set('error', 'Admin account nahi mila — dobara login karke try karein.');
        } elseif ($loginEmail === '' || !filter_var($loginEmail, FILTER_VALIDATE_EMAIL)) {
            flash_set('error', 'Valid email address likhein — yahi email login username ban jata hai.');
        } elseif (qrow('SELECT id FROM admin_users WHERE (username = ? OR email = ?) AND id != ?', [$loginEmail, $loginEmail, $_SESSION['admin_id']])) {
            flash_set('error', 'Yeh email pehle se kisi doosre admin account par use mein hai.');
        } else {
            qupdate('admin_users', ['username' => $loginEmail, 'email' => $loginEmail], 'id = ?', [$_SESSION['admin_id']]);
            flash_set('success', 'Login email update ho gaya — agli dafa admin panel isi email se open hoga.');
        }
        header('Location: settings.php');
        exit;
    }

    /* ---------- Change password (separate form, act=change_password) ---------- */
    if (($_POST['act'] ?? '') === 'change_password') {
        $current = (string) ($_POST['current_password'] ?? '');
        $new     = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $admin   = qrow('SELECT * FROM admin_users WHERE id = ?', [$_SESSION['admin_id']]);
        if (!$admin || !password_verify($current, (string) $admin['password'])) {
            flash_set('error', 'Current password ghalat hai.');
        } elseif (strlen($new) < 6) {
            flash_set('error', 'New password kam az kam 6 characters ka hona chahiye.');
        } elseif ($new !== $confirm) {
            flash_set('error', 'New password aur confirm password match nahi kar rahe.');
        } else {
            qupdate('admin_users', ['password' => password_hash($new, PASSWORD_BCRYPT)], 'id = ?', [$_SESSION['admin_id']]);
            flash_set('success', 'Password successfully change ho gaya hai.');
        }
        header('Location: settings.php');
        exit;
    }

    /* ---------- Save site settings ---------- */
    foreach ($settingKeys as $k) {
        if (!array_key_exists($k, $_POST)) {
            continue;
        }
        $val = trim((string) $_POST[$k]);
        if ($k === 'hero_style') {
            $val = array_key_exists($val, hero_styles()) ? $val : 'cinematic';
        }
        save_setting($k, $val);
    }
    flash_set('success', 'Settings save ho gayi hain.');
    header('Location: settings.php');
    exit;
}

require __DIR__ . '/includes/admin_header.php';

$s = settings();
$V = function (string $k, string $d = '') use ($s) { return e($s[$k] ?? $d); };
$audioDefault = ($s['hero_audio_default'] ?? 'on') === 'off' ? 'off' : 'on';
$heroStyle = hero_style();
$account = qrow('SELECT * FROM admin_users WHERE id = ?', [$_SESSION['admin_id']]);
$loginName = $account['username'] ?? 'admin';
?>

<form method="post" action="settings.php">
  <?php echo csrf_field(); ?>

  <div class="detail-grid">
    <div style="display:grid;gap:22px;">
      <!-- Brand & Contact -->
      <div class="a-card">
        <div class="a-card-head"><h2>Brand &amp; Contact</h2></div>
        <div class="a-card-body a-form">
          <div class="a-form-row">
            <div class="a-group">
              <label for="brand_name">Brand Name <span class="req">*</span></label>
              <input class="a-input" id="brand_name" name="brand_name" value="<?php echo $V('brand_name', 'Archipelago & Co.'); ?>" required>
            </div>
            <div class="a-group">
              <label for="brand_tagline">Brand Tagline</label>
              <input class="a-input" id="brand_tagline" name="brand_tagline" value="<?php echo $V('brand_tagline', 'India ⇄ Philippines Travel Specialist'); ?>">
            </div>
          </div>
          <div class="a-form-row">
            <div class="a-group">
              <label for="wa_number">WhatsApp Number</label>
              <input class="a-input" id="wa_number" name="wa_number" value="<?php echo $V('wa_number', '919876543210'); ?>">
              <span class="hint">Digits only, country code ke sath bina + ke (e.g. 919876543210).</span>
            </div>
            <div class="a-group">
              <label for="phone_display">Phone Display</label>
              <input class="a-input" id="phone_display" name="phone_display" value="<?php echo $V('phone_display', '+91 98765 43210'); ?>">
              <span class="hint">Website par jaise dikhna hai waise likhein (e.g. +91 98765 43210).</span>
            </div>
          </div>
          <div class="a-form-row">
            <div class="a-group">
              <label for="contact_email">Contact Email</label>
              <input class="a-input" type="email" id="contact_email" name="contact_email" value="<?php echo $V('contact_email', 'hello@archipelagoandco.com'); ?>">
              <span class="hint">Footer aur contact section mein use hoga.</span>
            </div>
            <div class="a-group">
              <label for="cities">Cities Line</label>
              <input class="a-input" id="cities" name="cities" value="<?php echo $V('cities', 'New Delhi · Manila'); ?>">
              <span class="hint">Header/footer ki cities strip (e.g. New Delhi · Manila).</span>
            </div>
          </div>
          <div class="a-group">
            <label for="desks_line">Desks Line</label>
            <input class="a-input" id="desks_line" name="desks_line" value="<?php echo $V('desks_line', 'Desks in New Delhi · Manila · Mon–Sat, 9:30–19:00 IST · WhatsApp replies until 21:00 IST'); ?>">
            <span class="hint">Office desks / working hours ki poori line.</span>
          </div>
        </div>
      </div>

      <!-- Hero -->
      <div class="a-card">
        <div class="a-card-head"><h2>Hero</h2></div>
        <div class="a-card-body a-form">
          <div class="a-group">
            <label>Hero Section (prebuilt styles)</label>
            <div class="hero-style-grid">
              <?php foreach (hero_styles() as $code => $info): ?>
              <div class="hero-style-card<?php echo $heroStyle === $code ? ' selected' : ''; ?>" data-style="<?php echo e($code); ?>">
                <label class="hero-style-pick">
                  <input type="radio" name="hero_style" value="<?php echo e($code); ?>" <?php echo $heroStyle === $code ? 'checked' : ''; ?>>
                  <span class="hero-style-thumb hero-style-thumb--<?php echo e($code); ?>" aria-hidden="true"></span>
                  <span class="hero-style-meta">
                    <span class="hero-style-name"><?php echo e($info['label']); ?></span>
                    <span class="hero-style-tag"><?php echo $info['type'] === 'pro' ? 'Pro' : 'Simple'; ?> · <?php echo e($code); ?></span>
                  </span>
                </label>
                <button type="button" class="hero-style-preview-btn" data-style="<?php echo e($code); ?>">Preview</button>
              </div>
              <?php endforeach; ?>
            </div>
            <span class="hint">Home page ka hero section choose karein. <strong>Cinematic</strong> = aapki di hui video, scroll se scrub hoti hai (scroll down = aage, scroll up = peeche, smooth). <strong>3D Flight World</strong> = original legacy engine. <strong>Aurora</strong> = lightweight procedural aurora sky. <strong>Poster</strong> = static image + Ken Burns parallax. <strong>Preview</strong> button se koi bhi style live dekhein, phir <strong>Save</strong> se apply karein.</span>
          </div>
          <div class="a-group">
            <label>Hero Cabin-Sound Default State</label>
            <div class="radio-pills">
              <label>
                <input type="radio" name="hero_audio_default" value="on" <?php echo $audioDefault === 'on' ? 'checked' : ''; ?>>
                Sound ON by default
              </label>
              <label>
                <input type="radio" name="hero_audio_default" value="off" <?php echo $audioDefault === 'off' ? 'checked' : ''; ?>>
                Sound OFF by default
              </label>
            </div>
            <span class="hint">Home page hero ki cabin-sound default state — ON rakhein to page khulte hi ambient sound play hoga (browser block kare to visitor ko button dikhega), OFF rakhein to visitor button se sound on kar sakta hai.</span>
          </div>
        </div>
      </div>

      <!-- Business & Legal Info (UX-01, UX-03, UX-08, UX-09, UX-11) -->
      <div class="a-card">
        <div class="a-card-head"><h2>Business &amp; Legal Info</h2></div>
        <div class="a-card-body a-form">
          <div class="a-form-row">
            <div class="a-group">
              <label for="registered_entity">Registered Entity Name</label>
              <input class="a-input" id="registered_entity" name="registered_entity" value="<?php echo $V('registered_entity', ''); ?>" placeholder="e.g. Namaste Mabuhay Travel Pvt Ltd">
              <span class="hint">Company name for footer + legal pages. Empty = not shown.</span>
            </div>
            <div class="a-group">
              <label for="gstin">GSTIN / CIN</label>
              <input class="a-input" id="gstin" name="gstin" value="<?php echo $V('gstin', ''); ?>" placeholder="e.g. 27ABCDE1234F1Z5">
              <span class="hint">Tax ID for invoices + footer. Empty = not shown.</span>
            </div>
          </div>
          <div class="a-form-row">
            <div class="a-group">
              <label for="office_address_in">India Office Address</label>
              <textarea class="a-textarea" id="office_address_in" name="office_address_in" rows="2" placeholder="Full address, New Delhi"><?php echo $V('office_address_in', ''); ?></textarea>
            </div>
            <div class="a-group">
              <label for="office_address_ph">Manila Office Address</label>
              <textarea class="a-textarea" id="office_address_ph" name="office_address_ph" rows="2" placeholder="Full address, Manila"><?php echo $V('office_address_ph', ''); ?></textarea>
            </div>
          </div>
          <div class="a-form-row">
            <div class="a-group">
              <label for="accreditation_iata">IATA Accreditation Number</label>
              <input class="a-input" id="accreditation_iata" name="accreditation_iata" value="<?php echo $V('accreditation_iata', ''); ?>" placeholder="e.g. 12345678">
              <span class="hint">Empty = IATA claim not shown (honest until granted).</span>
            </div>
            <div class="a-group">
              <label for="accreditation_dot">DOT Accreditation Number (PH)</label>
              <input class="a-input" id="accreditation_dot" name="accreditation_dot" value="<?php echo $V('accreditation_dot', ''); ?>" placeholder="e.g. DOT-R-IX-1234">
              <span class="hint">Empty = DOT claim not shown.</span>
            </div>
          </div>
          <div class="a-group">
            <label for="about_story">About Page — Brand Story</label>
            <textarea class="a-textarea" id="about_story" name="about_story" rows="3" placeholder="2-3 paragraphs about why you started this corridor-only travel brand."><?php echo $V('about_story', ''); ?></textarea>
          </div>
          <div class="a-form-row">
            <div class="a-group">
              <label for="founder_1_name">Founder 1 — Name</label>
              <input class="a-input" id="founder_1_name" name="founder_1_name" value="<?php echo $V('founder_1_name', ''); ?>" placeholder="Full name">
            </div>
            <div class="a-group">
              <label for="founder_1_role">Founder 1 — Role</label>
              <input class="a-input" id="founder_1_role" name="founder_1_role" value="<?php echo $V('founder_1_role', ''); ?>" placeholder="e.g. Co-founder & Trip Designer">
            </div>
          </div>
          <div class="a-group">
            <label for="founder_1_bio">Founder 1 — Bio</label>
            <textarea class="a-textarea" id="founder_1_bio" name="founder_1_bio" rows="2" placeholder="Short bio — background, travel experience, why this corridor."><?php echo $V('founder_1_bio', ''); ?></textarea>
          </div>
          <div class="a-form-row">
            <div class="a-group">
              <label for="founder_2_name">Founder 2 — Name</label>
              <input class="a-input" id="founder_2_name" name="founder_2_name" value="<?php echo $V('founder_2_name', ''); ?>" placeholder="Full name">
            </div>
            <div class="a-group">
              <label for="founder_2_role">Founder 2 — Role</label>
              <input class="a-input" id="founder_2_role" name="founder_2_role" value="<?php echo $V('founder_2_role', ''); ?>" placeholder="e.g. Co-founder & Operations Lead">
            </div>
          </div>
          <div class="a-group">
            <label for="founder_2_bio">Founder 2 — Bio</label>
            <textarea class="a-textarea" id="founder_2_bio" name="founder_2_bio" rows="2" placeholder="Short bio."><?php echo $V('founder_2_bio', ''); ?></textarea>
          </div>
        </div>
      </div>

      <!-- Flight Info (UX-11) -->
      <div class="a-card">
        <div class="a-card-head"><h2>Flight &amp; Connectivity Info</h2></div>
        <div class="a-card-body a-form">
          <div class="a-form-row">
            <div class="a-group">
              <label for="flight_airline">Airline</label>
              <input class="a-input" id="flight_airline" name="flight_airline" value="<?php echo $V('flight_airline', 'Air India'); ?>">
            </div>
            <div class="a-group">
              <label for="flight_route">Route</label>
              <input class="a-input" id="flight_route" name="flight_route" value="<?php echo $V('flight_route', 'Delhi (DEL) ⇄ Manila (MNL) — non-stop'); ?>">
            </div>
          </div>
          <div class="a-form-row">
            <div class="a-group">
              <label for="flight_frequency">Frequency</label>
              <input class="a-input" id="flight_frequency" name="flight_frequency" value="<?php echo $V('flight_frequency', 'Daily'); ?>">
              <span class="hint">e.g. Daily, 5x weekly, etc.</span>
            </div>
            <div class="a-group">
              <label for="flight_times">Departure / Arrival Times</label>
              <input class="a-input" id="flight_times" name="flight_times" value="<?php echo $V('flight_times', ''); ?>" placeholder="e.g. DEL→MNL 23:30→08:00 | MNL→DEL 10:30→15:00">
            </div>
          </div>
        </div>
      </div>

      <!-- Payment Info (UX-09) -->
      <div class="a-card">
        <div class="a-card-head"><h2>Payment &amp; Booking Info</h2></div>
        <div class="a-card-body a-form">
          <div class="a-form-row">
            <div class="a-group">
              <label for="payment_deposit_pct">Deposit Percentage</label>
              <input class="a-input" id="payment_deposit_pct" name="payment_deposit_pct" value="<?php echo $V('payment_deposit_pct', '25'); ?>">
              <span class="hint">% of total to confirm booking.</span>
            </div>
            <div class="a-group">
              <label for="payment_methods">Payment Methods</label>
              <input class="a-input" id="payment_methods" name="payment_methods" value="<?php echo $V('payment_methods', 'UPI, Bank Transfer, Cards (India) · GCash, Bank Transfer (Philippines)'); ?>">
            </div>
          </div>
          <div class="a-group">
            <label for="payment_note">Payment Note</label>
            <textarea class="a-textarea" id="payment_note" name="payment_note" rows="2"><?php echo $V('payment_note', 'Balance due before departure. GST invoices provided. This website does not process card payments directly.'); ?></textarea>
          </div>
        </div>
      </div>

      <!-- Footer & SEO -->
      <div class="a-card">
        <div class="a-card-head"><h2>Footer &amp; SEO</h2></div>
        <div class="a-card-body a-form">
          <div class="a-group">
            <label for="footer_about">Footer About</label>
            <textarea class="a-textarea" id="footer_about" name="footer_about" rows="3"><?php echo $V('footer_about', 'The boutique travel specialist for the India ⇄ Philippines corridor — leisure, honeymoon, wellness and corporate journeys, both directions.'); ?></textarea>
          </div>
          <div class="a-group">
            <label for="footer_credit">Footer Credit</label>
            <textarea class="a-textarea" id="footer_credit" name="footer_credit" rows="2"><?php echo $V('footer_credit', 'IATA-accredited ticketing partners · DOT-accredited ground handlers · visa rules reverified monthly against DFA / MEA sources.'); ?></textarea>
          </div>
          <div class="a-form-row">
            <div class="a-group">
              <label for="meta_title">Meta Title</label>
              <input class="a-input" id="meta_title" name="meta_title" value="<?php echo $V('meta_title', 'India ⇄ Philippines Travel Specialist — Visa-Free Trips, Direct Delhi–Manila Flights'); ?>">
              <span class="hint">Browser tab / search result title.</span>
            </div>
            <div class="a-group">
              <label for="notify_email">Notification Email</label>
              <input class="a-input" type="email" id="notify_email" name="notify_email" value="<?php echo $V('notify_email'); ?>">
              <span class="hint">Nayi enquiry ki email notification yahan aayegi (khali = contact_email).</span>
            </div>
          </div>
          <div class="a-form-row">
            <div class="a-group">
              <label for="search_console_verification">Google Search Console Verification</label>
              <input class="a-input" id="search_console_verification" name="search_console_verification" value="<?php echo $V('search_console_verification'); ?>" placeholder="e.g. google-site-verification=abcDEF123…">
              <span class="hint">Empty = no verification meta tag. Loaded only after cookie consent = 'all' (UX-33).</span>
            </div>
            <div class="a-group">
              <label for="clarity_project_id">Microsoft Clarity Project ID</label>
              <input class="a-input" id="clarity_project_id" name="clarity_project_id" value="<?php echo $V('clarity_project_id', 'YOUR_CLARITY_PROJECT_ID'); ?>" placeholder="e.g. abc123def4">
              <span class="hint">Placeholder ID — replace with your real Clarity project id. Loaded only after consent (UX-33).</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Manila contact & PHP pricing (UX-54) -->
      <div class="a-card">
        <div class="a-card-head"><h2>Manila Contact &amp; PHP Pricing (audience = Philippines)</h2></div>
        <div class="a-card-body a-form">
          <p class="small muted">Shown to visitors who switch the audience toggle to <strong>Philippines</strong>. The Manila phone replaces the India number in the header/footer; the PHP payment note appears alongside the WhatsApp CTA.</p>
          <div class="a-form-row">
            <div class="a-group">
              <label for="manila_phone">Manila Phone (digits only)</label>
              <input class="a-input" id="manila_phone" name="manila_phone" value="<?php echo $V('manila_phone', '639178005599'); ?>" placeholder="e.g. 639178005599">
              <span class="hint">Country code + number, digits only — used in <code>tel:+</code> links.</span>
            </div>
            <div class="a-group">
              <label for="manila_phone_display">Manila Phone (display)</label>
              <input class="a-input" id="manila_phone_display" name="manila_phone_display" value="<?php echo $V('manila_phone_display', '+63 917 800 5599'); ?>" placeholder="e.g. +63 917 800 5599">
              <span class="hint">As it appears in the header / footer / mobile CTA bar.</span>
            </div>
          </div>
          <div class="a-group">
            <label for="php_payment_note">PHP Pricing / Payment Note</label>
            <textarea class="a-textarea" id="php_payment_note" name="php_payment_note" rows="2"><?php echo $V('php_payment_note', 'Prices shown in INR are indicative — PHP quotes available on request. GCash and local bank transfer accepted on the Philippine side.'); ?></textarea>
            <span class="hint">Inline note shown in the audience banner when audience = Philippines.</span>
          </div>
        </div>
      </div>
    </div>

    <div style="display:grid;gap:22px;align-content:start;">
      <div style="position:sticky;top:80px;">
        <button type="submit" class="btn btn-primary btn-block">Save All Settings</button>
      </div>

      <div class="a-card">
        <div class="a-card-head"><h2>Default Values</h2></div>
        <div class="a-card-body">
          <p class="small muted">Khali field chhorne par website built-in defaults use karti hai (upar placeholder values dikhti hain). WhatsApp link aur INR formatting helpers bhi in settings se drive hoti hain.</p>
        </div>
      </div>
    </div>
  </div>
</form>

<!-- Admin account (login email) — separate form with its own CSRF token -->
<div class="a-card">
  <div class="a-card-head"><h2>Admin Account — Login Email / Username</h2></div>
  <div class="a-card-body a-form">
    <form method="post" action="settings.php" class="a-form">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="act" value="change_account">
      <div class="a-form-row">
        <div class="a-group">
          <label for="login_email">Login Email (username) <span class="req">*</span></label>
          <input class="a-input" type="email" id="login_email" name="login_email" value="<?php echo e($loginName); ?>" required autocomplete="username">
          <span class="hint">Abhi login <strong><?php echo e($loginName); ?></strong> se ho rahi hai — email change karte hi agli dafa isi email se login hoga (password wohi rahega).</span>
        </div>
        <div class="a-group">
          <label>Account</label>
          <input class="a-input" value="<?php echo e($account['name'] ?? 'Admin'); ?>" disabled>
          <span class="hint">Dashboard par yeh naam display hota hai.</span>
        </div>
      </div>
      <div><button type="submit" class="btn btn-outline">Update Login Email</button></div>
    </form>
  </div>
</div>

<!-- Change password — separate form with its own CSRF token -->
<div class="a-card">
  <div class="a-card-head"><h2>Change Admin Password</h2></div>
  <div class="a-card-body a-form">
    <form method="post" action="settings.php" class="a-form">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="act" value="change_password">
      <div class="a-form-row">
        <div class="a-group">
          <label for="current_password">Current Password <span class="req">*</span></label>
          <input class="a-input" type="password" id="current_password" name="current_password" required autocomplete="current-password">
        </div>
        <div class="a-group">
          <label for="new_password">New Password <span class="req">*</span></label>
          <input class="a-input" type="password" id="new_password" name="new_password" required minlength="6" autocomplete="new-password">
          <span class="hint">Kam az kam 6 characters.</span>
        </div>
        <div class="a-group">
          <label for="confirm_password">Confirm New Password <span class="req">*</span></label>
          <input class="a-input" type="password" id="confirm_password" name="confirm_password" required minlength="6" autocomplete="new-password">
        </div>
      </div>
      <div><button type="submit" class="btn btn-outline">Update Password</button></div>
    </form>
  </div>
</div>

<!-- Hero live-preview modal — admin can see any hero section before applying -->
<div id="heroPreviewModal" class="hero-preview-modal" role="dialog" aria-modal="true" aria-label="Hero section preview">
  <div class="hero-preview-box">
    <button type="button" class="hero-preview-close" aria-label="Close preview">&times;</button>
    <iframe id="heroPreviewFrame" src="about:blank" title="Hero preview"></iframe>
    <div class="hero-preview-hint">Scroll inside to preview the hero &middot; Esc to close</div>
  </div>
</div>
<script>
(function () {
  var modal = document.getElementById('heroPreviewModal');
  var frame = document.getElementById('heroPreviewFrame');
  if (!modal || !frame) return;
  var base = <?php echo json_encode(url('index.php')); ?>;
  function open(style) {
    frame.src = base + '?hero_preview=' + encodeURIComponent(style);
    modal.classList.add('open');
  }
  function close() {
    modal.classList.remove('open');
    frame.src = 'about:blank';
  }
  document.querySelectorAll('.hero-style-preview-btn').forEach(function (b) {
    b.addEventListener('click', function () { open(b.getAttribute('data-style')); });
  });
  modal.querySelector('.hero-preview-close').addEventListener('click', close);
  modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
})();
</script>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
