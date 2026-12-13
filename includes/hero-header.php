<?php
/**
 * Floating pill header (#hd) — clean, uncluttered nav.
 * Nav: Home, Tours, Destinations, Plan Your Trip, Corporate, About, Contact.
 * Vars: $currentPage (basename for active state)
 */
$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF']);

$navLinks = [
    ['label' => t('nav.home', 'Home'),            'href' => url('index.php'),      'key' => 'index.php'],
    ['label' => t('nav.tours', 'Tours'),          'href' => url('tours.php'),      'key' => 'tours.php'],
    ['label' => t('nav.destinations', 'Destinations'), 'href' => url('destinations.php'), 'key' => 'destinations.php'],
    ['label' => t('nav.plan', 'Plan Your Trip'),  'href' => url('services.php'),   'key' => 'services.php'],
    ['label' => t('nav.corporate', 'Corporate'),  'href' => url('corporate.php'),  'key' => 'corporate.php'],
    ['label' => t('nav.about', 'About'),          'href' => url('about.php'),      'key' => 'about.php'],
    ['label' => t('nav.contact', 'Contact'),      'href' => url('contact.php'),    'key' => 'contact.php'],
];

$WA_BOOK = wa_link('Hi ' . brand() . '! I want to book a trip on the India ⇄ Philippines corridor — please share options and pricing.');

/* Client-phase header features (restored, premium compact style):
   UX-26 audience selector, UX-46 currency toggle, UX-54 call pill. */
$manilaPhone     = preg_replace('/\D+/', '', setting('manila_phone', '639178005599'));
$manilaPhoneDisp = setting('manila_phone_display', '+63 917 800 5599');
$indiaPhone      = preg_replace('/\D+/', '', setting('wa_number', '919876543210'));
$indiaPhoneDisp  = setting('phone_display', '+91 98765 43210');
?>
<header id="hd">
  <div class="bar">
    <a class="logo" href="<?php echo e(url('index.php')); ?>" aria-label="<?php echo e(brand()); ?> home">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2l2.2 7.5L22 14v2l-7.8-2.2L13 20l2 1.5V23l-3-1-3 1v-1.5L11 20l-1.2-6.2L2 16v-2l7.8-4.5z"/></svg>
      <?php echo e(brand()); ?>
    </a>
    <nav aria-label="Main">
      <?php foreach ($navLinks as $link):
        $isActive = ($currentPage === $link['key']);
      ?>
      <a href="<?php echo e($link['href']); ?>"<?php echo $isActive ? ' aria-current="page"' : ''; ?>><?php echo e($link['label']); ?></a>
      <?php endforeach; ?>
      <!-- mobile language row (inside burger menu) -->
      <div class="hd-lang-row" role="group" aria-label="<?php echo e(t('lang.choose', 'Choose language')); ?>">
        <?php foreach (site_langs() as $lcode => $lname): ?>
        <a class="hd-lang-pill<?php echo current_lang() === $lcode ? ' active' : ''; ?>" href="<?php echo e(lang_url($lcode)); ?>" hreflang="<?php echo e($lcode); ?>"<?php echo current_lang() === $lcode ? ' aria-current="true"' : ''; ?>><?php echo e($lname); ?></a>
        <?php endforeach; ?>
      </div>
    </nav>
    <div class="hd-right">
      <!-- UX-26: audience selector — premium compact segmented control -->
      <div class="hd-seg hd-audience" role="group" aria-label="Travelling from">
        <button type="button" class="hd-seg-btn" data-audience-set="in" aria-pressed="true" title="Travelling from India"><span>India</span></button>
        <button type="button" class="hd-seg-btn" data-audience-set="ph" aria-pressed="false" title="Travelling from the Philippines"><span>Philippines</span></button>
      </div>
      <!-- UX-46: INR ⇄ PHP currency toggle -->
      <div class="hd-seg hd-currency" role="group" aria-label="Currency">
        <button type="button" class="hd-seg-btn" data-currency-set="inr" aria-pressed="true" title="Prices in Indian Rupees"><span>INR</span></button>
        <button type="button" class="hd-seg-btn" data-currency-set="php" aria-pressed="false" title="Prices in Philippine Pesos (indicative)"><span>PHP</span></button>
      </div>
      <div class="lang">
        <button type="button" class="lang-btn" aria-haspopup="true" aria-expanded="false" aria-label="<?php echo e(t('lang.change', 'Change language')); ?>">
          <svg class="lang-globe" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2c2.8 2.6 4.2 6 4.2 10S14.8 19.4 12 22c-2.8-2.6-4.2-6-4.2-10S9.2 4.6 12 2Z"/></svg>
          <span class="lang-code"><?php echo e(strtoupper(current_lang())); ?></span>
          <svg class="lang-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
        </button>
        <div class="lang-menu" role="menu" aria-label="<?php echo e(t('lang.choose', 'Choose language')); ?>" hidden>
          <?php foreach (site_langs() as $lcode => $lname): ?>
          <a role="menuitem" class="lang-item<?php echo current_lang() === $lcode ? ' active' : ''; ?>" href="<?php echo e(lang_url($lcode)); ?>" hreflang="<?php echo e($lcode); ?>"<?php echo current_lang() === $lcode ? ' aria-current="true"' : ''; ?>>
            <span class="lang-name"><?php echo e($lname); ?></span>
            <?php if (current_lang() === $lcode): ?><svg class="lang-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><?php endif; ?>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <!-- UX-54: call pills — India by default, Manila when audience = ph -->
      <a href="tel:+<?php echo e($indiaPhone); ?>" class="hd-call audience-in-phone" aria-label="Call <?php echo e($indiaPhoneDisp); ?>">
        <?php echo icon('phone', 'hd-call-ic'); ?><span class="hd-call-t"><?php echo e($indiaPhoneDisp); ?></span>
      </a>
      <a href="tel:+<?php echo e($manilaPhone); ?>" class="hd-call audience-ph-phone" aria-label="Call <?php echo e($manilaPhoneDisp); ?> Manila">
        <?php echo icon('phone', 'hd-call-ic'); ?><span class="hd-call-t"><?php echo e($manilaPhoneDisp); ?></span>
      </a>
      <a class="btn wa" href="<?php echo e($WA_BOOK); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp us to book a trip">
        <svg class="wa-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
        <span class="btn-t"><?php echo t('nav.whatsapp', 'WhatsApp us'); ?></span>
      </a>
    </div>
    <button class="burger" aria-label="Open menu" aria-expanded="false">
      <i></i>
    </button>
  </div>
</header>
