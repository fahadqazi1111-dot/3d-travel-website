<?php
/**
 * ============================================================
 *  Hero template: EDITORIAL — Asymmetric Editorial
 *  100vh asymmetric layout with editorial restraint and LOTS of
 *  negative space.
 *  - Large bold heading OFFSET to the top-left (multi-line, with
 *    an italic Fraunces accent word in warm amber).
 *  - Large photo (Cebu-Bohol) BLEEDING from the right edge,
 *    ~60% width, full height.
 *  - Bottom-left: short description + a row of two buttons.
 *  - Top-right corner: a small glassy stat card
 *    ("14 days visa-free · Indian passports").
 *  Typography: mixed — big bold Bricolage heading + a Fraunces
 *  italic accent word.
 *  Buttons: minimal — a square flat solid button + an underline
 *  text-link with arrow. Different shape language again.
 *  Responsive: photo becomes a bottom band, content stacks.
 * ============================================================
 */

$brandName  = brand();
$exploreUrl = url('tours.php');
$waTrip     = wa_link('Hi ' . $brandName . '! I would like to plan a visa-free island trip on the India ⇄ Philippines corridor — please share options.');
?>
<style>
.ht-editorial {
  position: relative;
  min-height: 100vh;
  min-height: 100svh;
  background: #0f1620;
  color: #f5ead7;
  overflow: hidden;
  isolation: isolate;
  font-family: 'DM Sans', system-ui, sans-serif;
}

/* photo bleeds from the right edge */
.ht-editorial__photo {
  position: absolute;
  top: 0; right: 0; bottom: 0;
  width: 60%;
  z-index: 1;
  overflow: hidden;
}
.ht-editorial__photo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: 50% 50%;
  display: block;
  transform: scale(1.05);
}
.ht-editorial__photo::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(to right,
    rgba(15, 22, 32, 0.55) 0%,
    rgba(15, 22, 32, 0.10) 22%,
    rgba(15, 22, 32, 0) 50%);
  pointer-events: none;
}
.ht-editorial__photoTag {
  position: absolute;
  left: 22px;
  bottom: 22px;
  z-index: 3;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 9px 14px;
  background: rgba(15, 22, 32, 0.55);
  -webkit-backdrop-filter: blur(10px);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(245, 234, 215, 0.16);
  border-radius: 999px;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: #f5ead7;
}
.ht-editorial__photoTag::before {
  content: '';
  width: 6px; height: 6px;
  border-radius: 50%;
  background: var(--terracotta);
}

/* editorial grid layer for content positioning */
.ht-editorial__grid {
  position: relative;
  z-index: 3;
  min-height: 100vh;
  min-height: 100svh;
  display: grid;
  grid-template-columns: 42% 1fr;
  grid-template-rows: auto 1fr auto;
  gap: 0;
  padding:
    calc(env(safe-area-inset-top, 0px) + 110px)
    clamp(24px, 5vw, 64px)
    calc(env(safe-area-inset-bottom, 0px) + 56px)
    clamp(24px, 5vw, 64px);
}

/* heading offset to top-left */
.ht-editorial__heading {
  grid-column: 1;
  grid-row: 1;
  font-family: 'Bricolage Grotesque', sans-serif;
  font-weight: 800;
  font-size: clamp(2.6rem, 5.8vw, 5.2rem);
  line-height: 0.98;
  letter-spacing: -0.028em;
  color: #fbf3e3;
  margin: 0;
  max-width: 14ch;
}
.ht-editorial__heading em {
  font-family: 'Fraunces Variable', Georgia, serif;
  font-style: italic;
  font-weight: 600;
  color: #d8966a;
  letter-spacing: -0.005em;
}
.ht-editorial__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  font-family: 'DM Sans', sans-serif;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.28em;
  text-transform: uppercase;
  color: var(--terracotta);
  margin: 0 0 18px;
}
.ht-editorial__eyebrow::before {
  content: '';
  width: 30px; height: 1.5px;
  background: currentColor;
  opacity: 0.6;
}

/* stat card top-right (overlaps photo) */
.ht-editorial__stat {
  grid-column: 2;
  grid-row: 1;
  justify-self: end;
  align-self: start;
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 14px 18px;
  background: rgba(15, 22, 32, 0.45);
  -webkit-backdrop-filter: blur(14px);
  backdrop-filter: blur(14px);
  border: 1px solid rgba(245, 234, 215, 0.18);
  border-radius: 14px;
  box-shadow: 0 20px 50px -20px rgba(0, 0, 0, 0.7);
  max-width: 280px;
}
.ht-editorial__statNum {
  font-family: 'Bricolage Grotesque', sans-serif;
  font-weight: 800;
  font-size: 30px;
  line-height: 1;
  color: #f4b074;
  letter-spacing: -0.02em;
  flex-shrink: 0;
}
.ht-editorial__statLabel {
  font-family: 'DM Sans', sans-serif;
  font-size: 11px;
  font-weight: 600;
  line-height: 1.4;
  color: rgba(245, 234, 215, 0.82);
  letter-spacing: 0.04em;
}

/* bottom-left description + buttons */
.ht-editorial__foot {
  grid-column: 1;
  grid-row: 3;
  max-width: 460px;
}
.ht-editorial__desc {
  font-size: clamp(14.5px, 1.1vw, 16.5px);
  line-height: 1.6;
  color: rgba(245, 234, 215, 0.78);
  margin: 0 0 28px;
}
.ht-editorial__actions {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 22px;
}
.ht-editorial__btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 13px 22px;
  font-family: 'DM Sans', sans-serif;
  font-size: 13.5px;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  border-radius: 999px;
  text-decoration: none;
  background: var(--terracotta);
  color: #fff;
  border: 1.5px solid transparent;
  cursor: pointer;
  transition: transform 0.25s ease, background 0.25s ease, box-shadow 0.25s ease;
  box-shadow: 0 12px 28px -12px rgba(216, 110, 60, 0.7);
}
.ht-editorial__btn:hover {
  transform: translateY(-2px);
  background: #d97045;
  box-shadow: 0 18px 36px -14px rgba(216, 110, 60, 0.85);
}
.ht-editorial__btn svg {
  width: 15px; height: 15px;
  stroke: currentColor;
  transition: transform 0.25s ease;
}
.ht-editorial__btn:hover svg { transform: translateX(3px); }
.ht-editorial__link {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  font-family: 'DM Sans', sans-serif;
  font-size: 13.5px;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: #fbf3e3;
  text-decoration: none;
  padding-bottom: 5px;
  border-bottom: 1.5px solid rgba(251, 243, 227, 0.4);
  transition: border-color 0.25s ease, color 0.25s ease;
}
.ht-editorial__link:hover {
  color: #fff;
  border-bottom-color: var(--terracotta);
}
.ht-editorial__link svg {
  width: 14px; height: 14px;
  fill: currentColor;
  transition: transform 0.25s ease;
}
.ht-editorial__link:hover svg { transform: translate(2px, -2px); }

/* ---- responsive ---- */
@media (max-width: 920px) {
  .ht-editorial__photo {
    width: 100%;
    top: auto;
    height: 38vh;
    bottom: 0;
  }
  .ht-editorial__photo::after {
    background: linear-gradient(to top,
      rgba(15, 22, 32, 0.85) 0%,
      rgba(15, 22, 32, 0.30) 45%,
      rgba(15, 22, 32, 0) 100%);
  }
  .ht-editorial__photoTag { display: none; }
  .ht-editorial__grid {
    grid-template-columns: 1fr;
    grid-template-rows: auto auto 1fr auto;
    padding-bottom: calc(38vh + 28px);
  }
  .ht-editorial__stat {
    grid-column: 1;
    grid-row: 2;
    justify-self: start;
    align-self: start;
    margin-top: 14px;
  }
  .ht-editorial__heading { font-size: clamp(2.2rem, 8vw, 3.4rem); max-width: 18ch; }
  .ht-editorial__foot { grid-column: 1; grid-row: 4; }
}
@media (max-width: 480px) {
  .ht-editorial__stat { padding: 11px 14px; max-width: 100%; }
  .ht-editorial__statNum { font-size: 24px; }
  .ht-editorial__actions { gap: 16px; }
  .ht-editorial__btn { padding: 12px 18px; font-size: 12.5px; }
  .ht-editorial__link { font-size: 12.5px; }
}
</style>

<section class="ht-editorial" id="top" aria-label="<?php echo e($brandName); ?> — editorial hero">
  <div class="travora header-scope">
    <?php require ROOT_PATH . '/includes/hero-header.php'; ?>
  </div>

  <div class="ht-editorial__photo">
    <img src="<?php echo e(url('assets/img/dest-cebu-bohol.webp')); ?>" alt="Cebu and Bohol islands — Philippines" fetchpriority="high" decoding="async" />
    <span class="ht-editorial__photoTag"><?php echo e(t('hero.editorial.tag', 'Cebu · Bohol')); ?></span>
  </div>

  <div class="ht-editorial__grid">
    <div class="ht-editorial__heading">
      <span class="ht-editorial__eyebrow"><?php echo e(t('hero.welcome_short', 'Welcome aboard')); ?></span>
      <h1>
        <?php echo t('hero.editorial.title_l1', 'Two island'); ?><br>
        <?php echo t('hero.editorial.title_l2', 'worlds,'); ?>
        <em><?php echo t('hero.editorial.title_em', 'one corridor'); ?></em>
      </h1>
    </div>

    <div class="ht-editorial__stat" aria-label="14 days visa-free for Indian passports">
      <span class="ht-editorial__statNum">14</span>
      <span class="ht-editorial__statLabel"><?php echo e(t('hero.editorial.stat', 'days visa-free · Indian passports')); ?></span>
    </div>

    <div class="ht-editorial__foot">
      <p class="ht-editorial__desc"><?php echo e(t('hero.editorial.desc', 'Curated escapes across the India ⇄ Philippines corridor — visa-free island hops, direct flights, and a desk that picks up.')); ?></p>
      <div class="ht-editorial__actions">
        <a class="ht-editorial__btn" href="<?php echo e($exploreUrl); ?>">
          <?php echo e(t('hero.cta.explore', 'Explore tours')); ?>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
        <a class="ht-editorial__link" href="<?php echo e($waTrip); ?>" target="_blank" rel="noopener noreferrer">
          <svg class="wa-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
          <?php echo e(t('hero.cta.plan', 'Plan my trip')); ?>
        </a>
      </div>
    </div>
  </div>
</section>
