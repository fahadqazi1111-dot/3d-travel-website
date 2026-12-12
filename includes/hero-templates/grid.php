<?php
/**
 * ============================================================
 *  Hero template: GRID — Image Grid Magazine
 *  100vh hero with a magazine-style 3-image composition:
 *  LEFT (~50%) = two images stacked vertically (Boracay + Kerala);
 *  RIGHT (~50%) = one tall image (Manila). Small gaps between tiles.
 *  A content panel overlays the bottom-left with a dark gradient
 *  for readability: eyebrow, large heading, short description, a
 *  single pill "Explore tours" CTA + a "View destinations" text link.
 *  Distinct: the multi-image grid composition (not a single image).
 *  Pill button shape (radius 999px) — different from split's
 *  sharp rectangles.
 *  Responsive: grid collapses to a single column on mobile, the
 *  content panel overlays the bottom of the stack.
 * ============================================================
 */

$brandName  = brand();
$exploreUrl = url('tours.php');
$destUrl    = url('destinations.php');
$waTrip     = wa_link('Hi ' . $brandName . '! I would like to plan a trip on the India ⇄ Philippines corridor — please share itinerary options.');
?>
<style>
.ht-grid {
  position: relative;
  min-height: 100vh;
  min-height: 100svh;
  background: #0a0f14;
  color: #f6ecd9;
  overflow: hidden;
  isolation: isolate;
  font-family: 'DM Sans', system-ui, sans-serif;
}
.ht-grid__mosaic {
  position: absolute;
  inset: 0;
  display: grid;
  grid-template-columns: 1fr 1fr;
  grid-template-rows: 1fr 1fr;
  gap: 8px;
}
.ht-grid__cell {
  position: relative;
  overflow: hidden;
}
.ht-grid__cell img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transform: scale(1.04);
  transition: transform 1.2s ease;
}
.ht-grid__cell--tl { grid-column: 1; grid-row: 1; }
.ht-grid__cell--bl { grid-column: 1; grid-row: 2; }
.ht-grid__cell--tr { grid-column: 2; grid-row: 1 / span 2; }

/* readability gradients */
.ht-grid__cell--bl::after {
  content: '';
  position: absolute;
  inset: 0;
  background:
    linear-gradient(to top, rgba(8, 12, 16, 0.92) 0%, rgba(8, 12, 16, 0.55) 35%, rgba(8, 12, 16, 0) 65%),
    linear-gradient(to right, rgba(8, 12, 16, 0.55) 0%, rgba(8, 12, 16, 0) 45%);
  pointer-events: none;
}
.ht-grid__cell--tl::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(to bottom, rgba(8, 12, 16, 0.5) 0%, rgba(8, 12, 16, 0) 50%);
  pointer-events: none;
}
.ht-grid__cellTag {
  position: absolute;
  top: 14px;
  left: 14px;
  z-index: 2;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 11px;
  background: rgba(8, 12, 16, 0.5);
  -webkit-backdrop-filter: blur(8px);
  backdrop-filter: blur(8px);
  border: 1px solid rgba(246, 236, 217, 0.14);
  border-radius: 999px;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: rgba(246, 236, 217, 0.85);
}
.ht-grid__cellTag::before {
  content: '';
  width: 5px; height: 5px;
  border-radius: 50%;
  background: var(--terracotta);
}

.ht-grid__panel {
  position: absolute;
  left: clamp(24px, 5vw, 64px);
  bottom: clamp(24px, 5vw, 64px);
  z-index: 4;
  max-width: 540px;
}
.ht-grid__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.28em;
  text-transform: uppercase;
  color: var(--terracotta);
  margin: 0 0 18px;
}
.ht-grid__eyebrow::before {
  content: '';
  width: 28px; height: 1.5px;
  background: currentColor;
  opacity: 0.65;
}
.ht-grid__title {
  font-family: 'Bricolage Grotesque', sans-serif;
  font-weight: 700;
  font-size: clamp(2.1rem, 4.6vw, 3.6rem);
  line-height: 1.04;
  letter-spacing: -0.022em;
  color: #fbf3e3;
  margin: 0 0 18px;
  max-width: 15ch;
}
.ht-grid__title em {
  font-family: 'Fraunces Variable', Georgia, serif;
  font-style: italic;
  font-weight: 400;
  color: #e8b567;
  text-shadow: 0 0 30px rgba(232, 181, 103, 0.35);
  letter-spacing: 0;
}
.ht-grid__desc {
  font-size: clamp(14px, 1.05vw, 16px);
  line-height: 1.6;
  color: rgba(251, 243, 227, 0.78);
  max-width: 46ch;
  margin: 0 0 26px;
}
.ht-grid__actions {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 18px;
}
.ht-grid__btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 14px 26px;
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 700;
  letter-spacing: 0.02em;
  border-radius: 999px;
  text-decoration: none;
  background: var(--terracotta);
  color: #fff;
  border: 1.5px solid transparent;
  cursor: pointer;
  transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
  box-shadow: 0 12px 28px -12px rgba(216, 110, 60, 0.75);
}
.ht-grid__btn:hover {
  transform: translateY(-2px);
  background: #d97045;
  box-shadow: 0 18px 36px -14px rgba(216, 110, 60, 0.9);
}
.ht-grid__btn svg {
  width: 16px; height: 16px;
  stroke: currentColor;
  transition: transform 0.25s ease;
}
.ht-grid__btn:hover svg { transform: translateX(3px); }
.ht-grid__link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-family: 'DM Sans', sans-serif;
  font-size: 13.5px;
  font-weight: 700;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  color: #fbf3e3;
  text-decoration: none;
  padding-bottom: 4px;
  border-bottom: 1.5px solid rgba(251, 243, 227, 0.45);
  transition: border-color 0.25s ease, color 0.25s ease;
}
.ht-grid__link:hover {
  color: #fff;
  border-bottom-color: var(--terracotta);
}
.ht-grid__link svg {
  width: 14px; height: 14px;
  stroke: currentColor;
  transition: transform 0.25s ease;
}
.ht-grid__link:hover svg { transform: translate(2px, -2px); }

/* ---- responsive ---- */
@media (max-width: 880px) {
  .ht-grid__mosaic {
    grid-template-columns: 1fr;
    grid-template-rows: 1fr 1fr 1.6fr;
    gap: 6px;
  }
  .ht-grid__cell--tl { grid-column: 1; grid-row: 1; }
  .ht-grid__cell--bl { grid-column: 1; grid-row: 2; }
  .ht-grid__cell--tr { grid-column: 1; grid-row: 3; }
  .ht-grid__cell--tl::after,
  .ht-grid__cell--bl::after {
    background: linear-gradient(to top, rgba(8,12,16,0.4) 0%, rgba(8,12,16,0) 60%);
  }
  .ht-grid__panel {
    left: 20px;
    right: 20px;
    bottom: 20px;
    max-width: none;
  }
  .ht-grid__title { font-size: clamp(1.9rem, 7vw, 2.6rem); }
  .ht-grid__desc { font-size: 14px; }
}
@media (max-width: 420px) {
  .ht-grid__actions { gap: 14px; }
  .ht-grid__btn { padding: 12px 20px; font-size: 13px; }
  .ht-grid__link { font-size: 12px; }
}
</style>

<section class="ht-grid" id="top" aria-label="<?php echo e($brandName); ?> — magazine grid hero">
  <div class="travora header-scope">
    <?php require ROOT_PATH . '/includes/hero-header.php'; ?>
  </div>

  <div class="ht-grid__mosaic" role="img" aria-label="Boracay beach, Kerala backwaters and Manila bay">
    <div class="ht-grid__cell ht-grid__cell--tl">
      <img src="<?php echo e(url('assets/img/dest-boracay.webp')); ?>" alt="White-sand beach on Boracay island" loading="eager" decoding="async" />
      <span class="ht-grid__cellTag">Boracay</span>
    </div>
    <div class="ht-grid__cell ht-grid__cell--bl">
      <img src="<?php echo e(url('assets/img/dest-kerala.webp')); ?>" alt="Kerala backwaters houseboat at dawn" loading="eager" decoding="async" />
    </div>
    <div class="ht-grid__cell ht-grid__cell--tr">
      <img src="<?php echo e(url('assets/img/dest-manila.webp')); ?>" alt="Manila skyline at golden hour" loading="eager" decoding="async" />
      <span class="ht-grid__cellTag">Manila</span>
    </div>
  </div>

  <div class="ht-grid__panel">
    <span class="ht-grid__eyebrow"><?php echo e(t('hero.welcome_short', 'Welcome aboard')); ?></span>
    <h1 class="ht-grid__title">
      <?php echo t('hero.grid.title_pre', 'Two island worlds,'); ?><br>
      <em><?php echo t('hero.grid.title_em', 'one corridor'); ?></em>
    </h1>
    <p class="ht-grid__desc"><?php echo e(t('hero.grid.desc', 'From the Kerala backwaters to Boracay sunsets — hand-curated journeys across the India ⇄ Philippines corridor, visa-free and stress-free.')); ?></p>
    <div class="ht-grid__actions">
      <a class="ht-grid__btn" href="<?php echo e($exploreUrl); ?>">
        <?php echo e(t('hero.cta.explore', 'Explore tours')); ?>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
      <a class="ht-grid__link" href="<?php echo e($destUrl); ?>">
        <?php echo e(t('hero.cta.view_dest', 'View destinations')); ?>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
      </a>
    </div>
  </div>
</section>
