<?php
/**
 * ============================================================
 *  Hero template: PHOTO — Full-bleed Destination Photo
 *  100vh single full-bleed destination photo (El Nido) covering the
 *  entire hero. CENTERED content over the photo: a small pill
 *  "Welcome" badge, a large serif heading, a one-line description,
 *  and a centered row of TWO rounded buttons.
 *  Strong dark gradient overlay (top + bottom) for text contrast.
 *  A thin meta strip at the bottom ("New Delhi · Manila") for an
 *  editorial finishing touch.
 *  Distinct: full-bleed single photo + centered composition + meta
 *  strip. Typography: serif heading (Fraunces) — a different
 *  pairing than the other templates.
 *  Buttons: 10px rounded, centered.
 *  Responsive: text scales down, buttons stack on mobile.
 * ============================================================
 */

$brandName  = brand();
$exploreUrl = url('tours.php');
$waTrip     = wa_link('Hi ' . $brandName . '! I would like to plan a trip on the India ⇄ Philippines corridor — please share itinerary options and pricing.');
$citiesLine = setting('cities', 'New Delhi · Manila');
?>
<style>
.ht-photo {
  position: relative;
  min-height: 100vh;
  min-height: 100svh;
  color: #fbf3e3;
  overflow: hidden;
  isolation: isolate;
  font-family: 'DM Sans', system-ui, sans-serif;
}
.ht-photo__bg {
  position: absolute;
  inset: 0;
  z-index: 1;
}
.ht-photo__bg img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center 42%;
  display: block;
  transform: scale(1.04);
}
.ht-photo__bg::after {
  content: '';
  position: absolute;
  inset: 0;
  background:
    linear-gradient(to bottom,
      rgba(6, 11, 18, 0.78) 0%,
      rgba(6, 11, 18, 0.30) 32%,
      rgba(6, 11, 18, 0.20) 50%,
      rgba(6, 11, 18, 0.45) 72%,
      rgba(6, 11, 18, 0.92) 100%),
    linear-gradient(to right,
      rgba(6, 11, 18, 0.35) 0%,
      rgba(6, 11, 18, 0) 30%,
      rgba(6, 11, 18, 0) 70%,
      rgba(6, 11, 18, 0.35) 100%);
  pointer-events: none;
}

.ht-photo__inner {
  position: relative;
  z-index: 3;
  min-height: 100vh;
  min-height: 100svh;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding:
    calc(env(safe-area-inset-top, 0px) + 110px)
    clamp(24px, 6vw, 80px)
    calc(env(safe-area-inset-bottom, 0px) + 76px);
}

.ht-photo__badge {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 8px 18px 8px 14px;
  background: rgba(251, 243, 227, 0.10);
  -webkit-backdrop-filter: blur(10px);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(251, 243, 227, 0.22);
  border-radius: 999px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.26em;
  text-transform: uppercase;
  color: #fbf3e3;
  margin: 0 0 28px;
}
.ht-photo__badge::before {
  content: '';
  width: 7px; height: 7px;
  border-radius: 50%;
  background: var(--terracotta);
  box-shadow: 0 0 10px rgba(216, 110, 60, 0.9);
}

.ht-photo__title {
  font-family: 'Fraunces Variable', Georgia, serif;
  font-weight: 500;
  font-size: clamp(2.6rem, 6.4vw, 5.4rem);
  line-height: 1.04;
  letter-spacing: -0.018em;
  color: #fff;
  margin: 0 0 22px;
  max-width: 16ch;
}
.ht-photo__title em {
  font-style: italic;
  color: #f4b074;
  font-weight: 400;
}

.ht-photo__desc {
  font-size: clamp(15px, 1.4vw, 19px);
  line-height: 1.55;
  color: rgba(251, 243, 227, 0.86);
  max-width: 56ch;
  margin: 0 auto 36px;
}

.ht-photo__btns {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 16px;
}
.ht-photo__btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 15px 30px;
  font-family: 'DM Sans', sans-serif;
  font-size: 14.5px;
  font-weight: 700;
  letter-spacing: 0.015em;
  border-radius: 999px;
  text-decoration: none;
  border: 1.5px solid transparent;
  cursor: pointer;
  transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease, border-color 0.25s ease;
  white-space: nowrap;
}
.ht-photo__btn--primary {
  background: var(--terracotta);
  color: #fff;
  box-shadow: 0 14px 32px -12px rgba(216, 110, 60, 0.75);
}
.ht-photo__btn--primary:hover {
  transform: translateY(-2px);
  background: #d97045;
  box-shadow: 0 20px 40px -14px rgba(216, 110, 60, 0.9);
}
.ht-photo__btn--primary svg {
  width: 18px; height: 18px;
  stroke: currentColor;
  transition: transform 0.25s ease;
}
.ht-photo__btn--primary:hover svg { transform: translateX(3px); }
.ht-photo__btn--wa {
  background: rgba(251, 243, 227, 0.10);
  -webkit-backdrop-filter: blur(8px);
  backdrop-filter: blur(8px);
  color: #fff;
  border-color: rgba(251, 243, 227, 0.35);
}
.ht-photo__btn--wa:hover {
  transform: translateY(-2px);
  background: rgba(34, 160, 107, 0.92);
  border-color: transparent;
  box-shadow: 0 18px 36px -14px rgba(34, 160, 107, 0.7);
}
.ht-photo__btn--wa .wa-ic { width: 18px; height: 18px; fill: currentColor; }

/* bottom meta strip */
.ht-photo__meta {
  position: absolute;
  left: 0; right: 0;
  bottom: 0;
  z-index: 4;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 18px;
  padding:
    18px clamp(24px, 5vw, 64px)
    calc(env(safe-area-inset-bottom, 0px) + 18px);
  font-family: 'DM Sans', sans-serif;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.28em;
  text-transform: uppercase;
  color: rgba(251, 243, 227, 0.78);
  border-top: 1px solid rgba(251, 243, 227, 0.14);
  background: linear-gradient(to top, rgba(6, 11, 18, 0.55), rgba(6, 11, 18, 0));
}
.ht-photo__metaCities {
  display: inline-flex;
  align-items: center;
  gap: 12px;
}
.ht-photo__metaCities::before {
  content: '';
  width: 22px; height: 1.5px;
  background: currentColor;
  opacity: 0.5;
}
.ht-photo__metaHint {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: rgba(251, 243, 227, 0.6);
}
.ht-photo__metaHint svg {
  width: 13px; height: 13px;
  stroke: currentColor;
}

/* ---- responsive ---- */
@media (max-width: 720px) {
  .ht-photo__inner { padding-top: calc(env(safe-area-inset-top, 0px) + 96px); }
  .ht-photo__btns { flex-direction: column; align-items: stretch; width: 100%; max-width: 320px; }
  .ht-photo__btn { justify-content: center; }
  .ht-photo__meta {
    font-size: 10px;
    letter-spacing: 0.22em;
    flex-wrap: wrap;
  }
  .ht-photo__metaHint { display: none; }
}
</style>

<section class="ht-photo" id="top" aria-label="<?php echo e($brandName); ?> — full-bleed destination hero">
  <div class="travora header-scope">
    <?php require ROOT_PATH . '/includes/hero-header.php'; ?>
  </div>

  <div class="ht-photo__bg">
    <img src="<?php echo e(url('assets/img/hero-el-nido.webp')); ?>" alt="El Nido limestone cliffs rising from turquoise water — Philippines" fetchpriority="high" decoding="async" />
  </div>

  <div class="ht-photo__inner">
    <span class="ht-photo__badge"><?php echo e(t('hero.photo.badge', 'Welcome')); ?></span>
    <h1 class="ht-photo__title">
      <?php echo t('hero.photo.title_pre', 'Two island worlds,'); ?><br>
      <em><?php echo t('hero.photo.title_em', 'one corridor'); ?></em>
    </h1>
    <p class="ht-photo__desc"><?php echo e(t('hero.photo.desc', 'Visa-free island escapes, direct Delhi–Manila flights, and a boutique desk that handles every detail end to end.')); ?></p>
    <div class="ht-photo__btns">
      <a class="ht-photo__btn ht-photo__btn--primary" href="<?php echo e($exploreUrl); ?>">
        <?php echo e(t('hero.cta.explore', 'Explore tours')); ?>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
      <a class="ht-photo__btn ht-photo__btn--wa" href="<?php echo e($waTrip); ?>" target="_blank" rel="noopener noreferrer">
        <svg class="wa-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
        <?php echo e(t('hero.cta.plan', 'Plan my trip')); ?>
      </a>
    </div>
  </div>

  <div class="ht-photo__meta">
    <span class="ht-photo__metaCities"><?php echo e($citiesLine); ?></span>
    <span class="ht-photo__metaHint">
      <?php echo e(t('hero.photo.scroll', 'Scroll to explore')); ?>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>
    </span>
  </div>
</section>
