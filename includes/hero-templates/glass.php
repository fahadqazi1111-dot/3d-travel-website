<?php
/**
 * ============================================================
 *  Hero template: GLASS — Glass Card Overlay
 *  100vh full-bleed photo (Siargao) as the background, slightly
 *  darkened. A FLOATING GLASS CARD (backdrop-filter blur, semi-
 *  transparent dark background, subtle border, rounded) is the
 *  focal point — slightly left of center on desktop. The card
 *  contains: eyebrow, large heading, description and two pill
 *  buttons with a glass-tinted border.
 *  Typography: clean Bricolage Grotesque inside the card.
 *  Distinct: the floating glassmorphism card over a full photo.
 *  Buttons: pill (999px) with glass-tinted border on the secondary
 *  button — different from split (rectangles) and editorial (flat
 *  square + underline).
 *  Responsive: card becomes full-width with padding on mobile.
 * ============================================================
 */

$brandName  = brand();
$exploreUrl = url('tours.php');
$waTrip     = wa_link('Hi ' . $brandName . '! I would like to plan a trip on the India ⇄ Philippines corridor — please share itinerary options and pricing.');
?>
<style>
.ht-glass {
  position: relative;
  min-height: 100vh;
  min-height: 100svh;
  color: #fbf3e3;
  overflow: hidden;
  isolation: isolate;
  font-family: 'DM Sans', system-ui, sans-serif;
}
.ht-glass__bg {
  position: absolute;
  inset: 0;
  z-index: 1;
}
.ht-glass__bg img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: 60% 50%;
  display: block;
  transform: scale(1.06);
}
.ht-glass__bg::after {
  content: '';
  position: absolute;
  inset: 0;
  background:
    linear-gradient(115deg,
      rgba(6, 14, 22, 0.66) 0%,
      rgba(6, 14, 22, 0.40) 40%,
      rgba(6, 14, 22, 0.55) 100%),
    radial-gradient(ellipse at 25% 50%, rgba(6, 14, 22, 0.45), rgba(6, 14, 22, 0) 55%);
  pointer-events: none;
}

/* decorative ambient blobs to make the glass read clearly */
.ht-glass__ambient {
  position: absolute;
  z-index: 2;
  pointer-events: none;
  border-radius: 50%;
  filter: blur(60px);
  opacity: 0.55;
}
.ht-glass__ambient--a {
  width: 320px; height: 320px;
  top: 8%; left: 4%;
  background: radial-gradient(circle, rgba(216, 110, 60, 0.45), transparent 70%);
}
.ht-glass__ambient--b {
  width: 360px; height: 360px;
  bottom: 6%; right: 8%;
  background: radial-gradient(circle, rgba(36, 138, 156, 0.40), transparent 70%);
}

.ht-glass__inner {
  position: relative;
  z-index: 3;
  min-height: 100vh;
  min-height: 100svh;
  display: flex;
  align-items: center;
  justify-content: flex-start;
  padding:
    calc(env(safe-area-inset-top, 0px) + 110px)
    clamp(24px, 6vw, 80px)
    calc(env(safe-area-inset-bottom, 0px) + 48px);
}

.ht-glass__card {
  position: relative;
  width: min(560px, 100%);
  padding: clamp(28px, 4vw, 44px);
  background: rgba(8, 16, 24, 0.45);
  -webkit-backdrop-filter: blur(22px) saturate(140%);
  backdrop-filter: blur(22px) saturate(140%);
  border: 1px solid rgba(251, 243, 227, 0.18);
  border-radius: 22px;
  box-shadow:
    0 30px 80px -24px rgba(0, 0, 0, 0.7),
    inset 0 1px 0 rgba(255, 255, 255, 0.08);
  overflow: hidden;
}
/* glossy top sheen */
.ht-glass__card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 60%;
  background: linear-gradient(to bottom, rgba(255, 255, 255, 0.06), rgba(255, 255, 255, 0));
  pointer-events: none;
}

.ht-glass__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  font-family: 'DM Sans', sans-serif;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.28em;
  text-transform: uppercase;
  color: #f4b074;
  margin: 0 0 20px;
}
.ht-glass__eyebrow::before {
  content: '';
  width: 28px; height: 1.5px;
  background: currentColor;
  opacity: 0.65;
}

.ht-glass__title {
  font-family: 'Bricolage Grotesque', sans-serif;
  font-weight: 800;
  font-size: clamp(2.2rem, 4.4vw, 3.6rem);
  line-height: 1.02;
  letter-spacing: -0.025em;
  color: #fbf3e3;
  margin: 0 0 22px;
}
.ht-glass__title em {
  font-family: 'Fraunces Variable', Georgia, serif;
  font-style: italic;
  font-weight: 500;
  color: #f4c280;
  text-shadow: 0 0 22px rgba(244, 194, 128, 0.4);
}

.ht-glass__desc {
  font-size: clamp(14.5px, 1.15vw, 16.5px);
  line-height: 1.65;
  color: rgba(251, 243, 227, 0.82);
  margin: 0 0 32px;
  max-width: 48ch;
}

.ht-glass__btns {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
}
.ht-glass__btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 14px 26px;
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 700;
  letter-spacing: 0.015em;
  border-radius: 999px;
  text-decoration: none;
  cursor: pointer;
  transition: transform 0.25s ease, background 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
  white-space: nowrap;
  border: 1.5px solid transparent;
}
.ht-glass__btn--primary {
  background: var(--terracotta);
  color: #fff;
  box-shadow: 0 14px 32px -12px rgba(216, 110, 60, 0.7);
}
.ht-glass__btn--primary:hover {
  transform: translateY(-2px);
  background: #d97045;
  box-shadow: 0 20px 40px -14px rgba(216, 110, 60, 0.85);
}
.ht-glass__btn--primary svg {
  width: 16px; height: 16px;
  stroke: currentColor;
  transition: transform 0.25s ease;
}
.ht-glass__btn--primary:hover svg { transform: translateX(3px); }
.ht-glass__btn--wa {
  background: rgba(251, 243, 227, 0.08);
  color: #fbf3e3;
  border-color: rgba(251, 243, 227, 0.30);
  -webkit-backdrop-filter: blur(6px);
  backdrop-filter: blur(6px);
}
.ht-glass__btn--wa:hover {
  transform: translateY(-2px);
  background: rgba(34, 160, 107, 0.85);
  border-color: transparent;
  color: #fff;
  box-shadow: 0 18px 36px -14px rgba(34, 160, 107, 0.65);
}
.ht-glass__btn--wa .wa-ic { width: 16px; height: 16px; fill: currentColor; }

/* a small corner index card detail */
.ht-glass__index {
  position: absolute;
  right: clamp(24px, 6vw, 80px);
  bottom: calc(env(safe-area-inset-bottom, 0px) + 32px);
  z-index: 3;
  display: inline-flex;
  align-items: center;
  gap: 14px;
  padding: 12px 18px;
  background: rgba(8, 16, 24, 0.40);
  -webkit-backdrop-filter: blur(14px);
  backdrop-filter: blur(14px);
  border: 1px solid rgba(251, 243, 227, 0.16);
  border-radius: 14px;
  box-shadow: 0 18px 40px -18px rgba(0, 0, 0, 0.6);
}
.ht-glass__indexNum {
  font-family: 'Bricolage Grotesque', sans-serif;
  font-weight: 800;
  font-size: 22px;
  line-height: 1;
  color: #f4b074;
  letter-spacing: -0.02em;
}
.ht-glass__indexLabel {
  font-family: 'DM Sans', sans-serif;
  font-size: 10.5px;
  font-weight: 600;
  line-height: 1.35;
  color: rgba(251, 243, 227, 0.78);
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

/* ---- responsive ---- */
@media (max-width: 880px) {
  .ht-glass__inner {
    justify-content: center;
    padding: calc(env(safe-area-inset-top, 0px) + 96px) 18px calc(env(safe-area-inset-bottom, 0px) + 32px);
  }
  .ht-glass__card {
    width: 100%;
    padding: 24px 22px;
    border-radius: 18px;
  }
  .ht-glass__index { display: none; }
  .ht-glass__ambient { opacity: 0.4; }
}
@media (max-width: 420px) {
  .ht-glass__btn { flex: 1 1 auto; justify-content: center; padding: 13px 18px; font-size: 13px; }
}
</style>

<section class="ht-glass" id="top" aria-label="<?php echo e($brandName); ?> — glass card hero">
  <div class="travora header-scope">
    <?php require ROOT_PATH . '/includes/hero-header.php'; ?>
  </div>

  <div class="ht-glass__bg">
    <img src="<?php echo e(url('assets/img/dest-siargao.webp')); ?>" alt="Siargao island palm-fringed coastline — Philippines" fetchpriority="high" decoding="async" />
  </div>
  <div class="ht-glass__ambient ht-glass__ambient--a" aria-hidden="true"></div>
  <div class="ht-glass__ambient ht-glass__ambient--b" aria-hidden="true"></div>

  <div class="ht-glass__inner">
    <div class="ht-glass__card">
      <span class="ht-glass__eyebrow"><?php echo e(t('hero.welcome_short', 'Welcome aboard')); ?></span>
      <h1 class="ht-glass__title">
        <?php echo t('hero.glass.title_pre', 'Two island worlds,'); ?><br>
        <em><?php echo t('hero.glass.title_em', 'one corridor'); ?></em>
      </h1>
      <p class="ht-glass__desc"><?php echo e(t('hero.glass.desc', 'Visa-free island escapes between India and the Philippines — direct Delhi–Manila flights, curated itineraries, and a desk that answers in minutes.')); ?></p>
      <div class="ht-glass__btns">
        <a class="ht-glass__btn ht-glass__btn--primary" href="<?php echo e($exploreUrl); ?>">
          <?php echo e(t('hero.cta.explore', 'Explore tours')); ?>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
        <a class="ht-glass__btn ht-glass__btn--wa" href="<?php echo e($waTrip); ?>" target="_blank" rel="noopener noreferrer">
          <svg class="wa-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
          <?php echo e(t('hero.cta.plan', 'Plan my trip')); ?>
        </a>
      </div>
    </div>
  </div>

  <div class="ht-glass__index" aria-label="Direct corridor flights">
    <span class="ht-glass__indexNum">DEL ⇄ MNL</span>
    <span class="ht-glass__indexLabel"><?php echo e(t('hero.glass.index', 'Direct corridor flights · weekly')); ?></span>
  </div>
</section>
