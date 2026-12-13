<?php
/**
 * ============================================================
 *  Hero template: SPLIT — Content + Photo
 *  Two-column 100vh split. LEFT (~55%): deep charcoal content panel
 *  with eyebrow, large display heading (italic Fraunces accent on
 *  "one corridor"), description and two sharp-rectangle CTAs
 *  (warm-orange "Explore tours" + WhatsApp-green "Plan my trip").
 *  RIGHT (~45%): full-bleed Palawan photo, slightly zoomed, with
 *  an inner-edge dark gradient for depth.
 *  Stacks vertically on mobile (photo on top, content below).
 * ============================================================
 */

$brandName  = brand();
$exploreUrl = url('tours.php');
$waTrip     = wa_link('Hi ' . $brandName . '! I would like to plan a trip on the India ⇄ Philippines corridor — please share itinerary options and pricing.');
?>
<style>
.ht-split {
  position: relative;
  min-height: 100vh;
  min-height: 100svh;
  background: #0d1419;
  color: var(--sand);
  display: grid;
  grid-template-columns: 55fr 45fr;
  overflow: hidden;
  isolation: isolate;
  font-family: 'DM Sans', system-ui, sans-serif;
}
.ht-split__content {
  position: relative;
  z-index: 2;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding:
    calc(env(safe-area-inset-top, 0px) + 110px)
    clamp(24px, 5vw, 72px)
    clamp(48px, 6vw, 80px)
    clamp(24px, 5vw, 72px);
}
.ht-split__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 14px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.28em;
  text-transform: uppercase;
  color: var(--terracotta);
  margin: 0 0 24px;
}
.ht-split__eyebrow::before {
  content: '';
  width: 30px;
  height: 1.5px;
  background: currentColor;
  opacity: 0.65;
}
.ht-split__title {
  font-family: 'Bricolage Grotesque', sans-serif;
  font-weight: 800;
  font-size: clamp(2.4rem, 5.4vw, 4.4rem);
  line-height: 1.02;
  letter-spacing: -0.025em;
  color: #f6ecd9;
  margin: 0 0 26px;
  max-width: 14ch;
}
.ht-split__title em {
  font-family: 'Fraunces Variable', Georgia, serif;
  font-style: italic;
  font-weight: 500;
  color: #f0a45c;
  letter-spacing: -0.01em;
}
.ht-split__desc {
  font-size: clamp(15px, 1.15vw, 17px);
  line-height: 1.65;
  color: rgba(246, 236, 217, 0.72);
  max-width: 52ch;
  margin: 0 0 38px;
}
.ht-split__btns {
  display: flex;
  flex-wrap: wrap;
  gap: 14px;
}
.ht-split__btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 16px 28px;
  font-family: 'DM Sans', sans-serif;
  font-size: 14.5px;
  font-weight: 700;
  letter-spacing: 0.01em;
  border-radius: 999px;
  text-decoration: none;
  border: 1.5px solid transparent;
  cursor: pointer;
  transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
  white-space: nowrap;
}
.ht-split__btn--primary {
  background: var(--terracotta);
  color: #fff;
  box-shadow: 0 14px 30px -12px rgba(216, 110, 60, 0.7);
}
.ht-split__btn--primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 20px 38px -14px rgba(216, 110, 60, 0.85);
  background: #d97045;
}
.ht-split__btn--primary:active { transform: translateY(0); }
.ht-split__btn--primary svg {
  width: 18px; height: 18px;
  stroke: currentColor;
  transition: transform 0.25s ease;
}
.ht-split__btn--primary:hover svg { transform: translateX(3px); }
.ht-split__btn--wa {
  background: var(--whatsapp);
  color: #fff;
  box-shadow: 0 14px 30px -12px rgba(34, 160, 107, 0.65);
}
.ht-split__btn--wa:hover {
  transform: translateY(-2px);
  box-shadow: 0 20px 38px -14px rgba(34, 160, 107, 0.8);
  background: #1f9a66;
}
.ht-split__btn--wa:active { transform: translateY(0); }
.ht-split__btn--wa .wa-ic { width: 18px; height: 18px; fill: currentColor; }

.ht-split__photo {
  position: relative;
  z-index: 1;
  overflow: hidden;
}
.ht-split__photo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transform: scale(1.08);
  transform-origin: 55% 45%;
  display: block;
}
.ht-split__photo::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(to right,
    rgba(13, 20, 25, 0.96) 0%,
    rgba(13, 20, 25, 0.35) 14%,
    rgba(13, 20, 25, 0) 30%);
  pointer-events: none;
}
.ht-split__photoTag {
  position: absolute;
  left: 28px;
  bottom: 28px;
  z-index: 3;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 9px 16px;
  background: rgba(13, 20, 25, 0.55);
  -webkit-backdrop-filter: blur(10px);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(246, 236, 217, 0.16);
  border-radius: 999px;
  font-family: 'DM Sans', sans-serif;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: #f6ecd9;
}
.ht-split__photoTag::before {
  content: '';
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--terracotta);
  box-shadow: 0 0 8px rgba(216, 110, 60, 0.8);
}

/* ---- responsive ---- */
@media (max-width: 880px) {
  .ht-split {
    grid-template-columns: 1fr;
    grid-template-rows: 42vh 1fr;
  }
  .ht-split__photo { order: 1; }
  .ht-split__content {
    order: 2;
    padding:
      calc(env(safe-area-inset-top, 0px) + 32px)
      24px
      48px;
  }
  .ht-split__photo::after {
    background: linear-gradient(to bottom,
      rgba(13,20,25,0.55) 0%,
      rgba(13,20,25,0) 28%,
      rgba(13,20,25,0) 72%,
      rgba(13,20,25,0.55) 100%);
  }
  .ht-split__photoTag { display: none; }
  .ht-split__title { max-width: none; }
}
@media (max-width: 420px) {
  .ht-split__btn { flex: 1 1 auto; justify-content: center; padding: 14px 18px; }
}
</style>

<section class="ht-split" id="top" aria-label="<?php echo e($brandName); ?> — India Philippines corridor hero">
  <div class="travora header-scope">
    <?php require ROOT_PATH . '/includes/hero-header.php'; ?>
  </div>

  <div class="ht-split__content">
    <span class="ht-split__eyebrow"><?php echo e(t('hero.welcome', 'Welcome to ' . $brandName)); ?></span>
    <h1 class="ht-split__title">
      <?php echo t('hero.split.title_pre', 'Two island worlds,'); ?><br>
      <em><?php echo t('hero.split.title_em', 'one corridor'); ?></em>
    </h1>
    <p class="ht-split__desc"><?php echo e(t('hero.split.desc', 'Boutique journeys between India and the Philippines — visa-free island hops, direct Delhi–Manila flights, and a desk that answers in minutes, not days.')); ?></p>
    <div class="ht-split__btns">
      <a class="ht-split__btn ht-split__btn--primary" href="<?php echo e($exploreUrl); ?>">
        <?php echo e(t('hero.cta.explore', 'Explore tours')); ?>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
      <a class="ht-split__btn ht-split__btn--wa" href="<?php echo e($waTrip); ?>" target="_blank" rel="noopener noreferrer">
        <svg class="wa-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
        <?php echo e(t('hero.cta.plan', 'Plan my trip')); ?>
      </a>
    </div>
  </div>

  <div class="ht-split__photo">
    <img src="<?php echo e(url('assets/img/dest-palawan.webp')); ?>" alt="Palawan island lagoon — Philippines" fetchpriority="high" decoding="async" />
    <span class="ht-split__photoTag"><?php echo e(t('hero.split.tag', 'Palawan · Philippines')); ?></span>
  </div>
</section>
