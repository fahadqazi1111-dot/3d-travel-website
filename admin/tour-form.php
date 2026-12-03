<?php
require_once __DIR__ . '/init.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$tour = null;
if ($id > 0) {
    $tour = qrow('SELECT * FROM tours WHERE id = ?', [$id]);
    if (!$tour) {
        flash_set('error', 'Itinerary not found.');
        header('Location: tours.php');
        exit;
    }
}
$pageTitle = $tour ? 'Edit Itinerary' : 'Add New Itinerary';
$backTo = $id > 0 ? 'tour-form.php?id=' . $id : 'tour-form.php';

/* ---------- POST: save ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        flash_set('error', 'Security token invalid. Please try again.');
        header('Location: tours.php');
        exit;
    }

    $title = trim((string) ($_POST['title'] ?? ''));
    if ($title === '') {
        flash_set('error', 'Title required hai.');
        header('Location: ' . $backTo);
        exit;
    }

    /* ---- Day-by-day rows parse + validate (minimal) ---- */
    $daysRaw = json_decode((string) ($_POST['days_json'] ?? ''), true);
    if (!is_array($daysRaw)) {
        $daysRaw = [];
    }
    $days   = [];
    $dayErr = '';
    foreach ($daysRaw as $row) {
        if (!is_array($row)) {
            continue;
        }
        $dayNum  = trim((string) ($row['day'] ?? ''));
        $timing  = trim((string) ($row['timing'] ?? ''));
        $act     = trim((string) ($row['activity'] ?? ''));
        $route   = trim((string) ($row['route'] ?? ''));
        $trans   = trim((string) ($row['transport'] ?? ''));
        $stay    = trim((string) ($row['stay'] ?? ''));
        $meals   = trim((string) ($row['meals'] ?? ''));

        /* Poori tarah khali row ko chupchap drop karo */
        if ($dayNum === '' && $act === '' && $timing === '' && $route === '' && $trans === '' && $stay === '' && $meals === '') {
            continue;
        }
        if (!ctype_digit($dayNum) || (int) $dayNum < 1) {
            $dayErr = 'Har day row ka Day number (1, 2, 3…) required hai.';
            break;
        }
        if ($act === '') {
            $dayErr = 'Day ' . $dayNum . ' ki activity khali hai — likhein ya wo row remove karein.';
            break;
        }
        $days[] = [
            'day'       => (int) $dayNum,
            'timing'    => $timing,
            'activity'  => $act,
            'route'     => $route,
            'transport' => $trans,
            'stay'      => $stay,
            'meals'     => $meals,
        ];
    }
    /* Clean sequential renumber (1..n) */
    $days = array_values($days);
    foreach ($days as $i => $d) {
        $days[$i]['day'] = $i + 1;
    }
    if ($dayErr !== '') {
        flash_set('error', $dayErr);
        header('Location: ' . $backTo);
        exit;
    }

    /* ---- Slug (auto from title if empty) + uniqueness ---- */
    $slugInput = trim((string) ($_POST['slug'] ?? ''));
    $slug = slugify($slugInput !== '' ? $slugInput : $title);
    $slug = unique_slug($slug, 'tours', $id);

    /* ---- Image: upload > manual path > existing ---- */
    $oldImage = (string) ($tour['image'] ?? '');
    $newImage = handle_image_upload('image', 'tour');
    if ($newImage === null && trim((string) ($_POST['image_path'] ?? '')) !== '') {
        $newImage = trim((string) $_POST['image_path']);
    }
    if ($newImage !== null && $newImage !== $oldImage) {
        delete_upload($oldImage);
    }
    $image = $newImage !== null ? $newImage : $oldImage;

    $data = [
        'title'      => $title,
        'slug'       => $slug,
        'nights'     => trim((string) ($_POST['nights'] ?? '')),
        'segment'    => trim((string) ($_POST['segment'] ?? '')),
        'direction'  => ($_POST['direction'] ?? '') === 'Philippines → India' ? 'Philippines → India' : 'India → Philippines',
        'best_for'   => trim((string) ($_POST['best_for'] ?? '')),
        'entry_req'  => trim((string) ($_POST['entry_req'] ?? '')),
        'price_inr'  => (int) ($_POST['price_inr'] ?? 0),
        'image'      => $image,
        'tagline'    => trim((string) ($_POST['tagline'] ?? '')),
        'highlights' => trim((string) ($_POST['highlights'] ?? '')),
        'days'       => json_encode($days, JSON_UNESCAPED_UNICODE),
        'ops_notes'  => trim((string) ($_POST['ops_notes'] ?? '')),
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        'status'     => isset($_POST['status']) ? 1 : 0,
        'featured'   => isset($_POST['featured']) ? 1 : 0,
    ];

    if ($id > 0) {
        qupdate('tours', $data, 'id = ?', [$id]);
        flash_set('success', 'Itinerary "' . $title . '" update ho gayi.');
    } else {
        $data['created_at'] = date('Y-m-d H:i:s');
        qinsert('tours', $data);
        flash_set('success', 'Nayi itinerary "' . $title . '" add ho gayi.');
    }
    header('Location: tours.php');
    exit;
}

$existingDays = tour_days($tour['days'] ?? null);
$baseUploadUrl = url(''); /* manual path preview ke liye */
require __DIR__ . '/includes/admin_header.php';
?>

<div class="a-card">
  <div class="a-card-head">
    <h2><?php echo $tour ? 'Edit Itinerary: ' . e($tour['title']) : 'Add New Itinerary'; ?></h2>
    <a href="tours.php" class="btn btn-outline btn-sm">&larr; Back to List</a>
  </div>
  <div class="a-card-body">
    <form method="post" enctype="multipart/form-data" class="a-form" id="tourForm">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="days_json" id="daysJson" value="<?php echo e(json_encode($existingDays, JSON_UNESCAPED_UNICODE)); ?>">

      <div class="a-form-row">
        <div class="a-group">
          <label for="title">Title <span class="req">*</span></label>
          <input class="a-input" id="title" name="title" value="<?php echo e($tour['title'] ?? ''); ?>" required>
        </div>
        <div class="a-group">
          <label for="slug">Slug</label>
          <input class="a-input" id="slug" name="slug" value="<?php echo e($tour['slug'] ?? ''); ?>" placeholder="khali chhorein to title se auto ban jayega">
          <span class="hint">Khali chhorein to title se auto-generate hoga (duplicacy par -2, -3 lagega).</span>
        </div>
      </div>

      <div class="a-form-row">
        <div class="a-group">
          <label for="nights">Nights</label>
          <input class="a-input" id="nights" name="nights" value="<?php echo e($tour['nights'] ?? ''); ?>" placeholder="e.g. 5N / 6D">
        </div>
        <div class="a-group">
          <label for="segment">Segment</label>
          <input class="a-input" id="segment" name="segment" value="<?php echo e($tour['segment'] ?? ''); ?>" placeholder="e.g. B2C Leisure / Family">
        </div>
        <div class="a-group">
          <label for="direction">Direction</label>
          <select class="a-select" id="direction" name="direction">
            <option value="India → Philippines" <?php echo ($tour['direction'] ?? 'India → Philippines') === 'India → Philippines' ? 'selected' : ''; ?>>India → Philippines</option>
            <option value="Philippines → India" <?php echo ($tour['direction'] ?? '') === 'Philippines → India' ? 'selected' : ''; ?>>Philippines → India</option>
          </select>
        </div>
      </div>

      <div class="a-form-row">
        <div class="a-group">
          <label for="price_inr">Price (INR)</label>
          <input class="a-input" type="number" min="0" step="1" id="price_inr" name="price_inr" value="<?php echo e($tour['price_inr'] ?? ''); ?>" placeholder="e.g. 78000">
          <span class="hint">Website par ₹ formatter ke sath show hoga.</span>
        </div>
        <div class="a-group">
          <label for="highlights">Highlights (comma-separated)</label>
          <input class="a-input" id="highlights" name="highlights" value="<?php echo e($tour['highlights'] ?? ''); ?>" placeholder="Intramuros heritage walk, Boracay island-hopping, White Beach sunset">
        </div>
      </div>

      <div class="a-form-row">
        <div class="a-group">
          <label for="best_for">Best For</label>
          <textarea class="a-textarea" id="best_for" name="best_for" rows="3"><?php echo e($tour['best_for'] ?? ''); ?></textarea>
        </div>
        <div class="a-group">
          <label for="entry_req">Entry Requirements</label>
          <textarea class="a-textarea" id="entry_req" name="entry_req" rows="3"><?php echo e($tour['entry_req'] ?? ''); ?></textarea>
        </div>
      </div>

      <div class="a-group">
        <label for="tagline">Tagline</label>
        <textarea class="a-textarea" id="tagline" name="tagline" rows="2"><?php echo e($tour['tagline'] ?? ''); ?></textarea>
      </div>

      <div class="a-form-row">
        <div class="a-group">
          <label for="image_path">Image Path</label>
          <input class="a-input" id="image_path" name="image_path" value="<?php echo e($tour['image'] ?? ''); ?>" placeholder="assets/img/itin-palawan.webp">
          <span class="hint">Ya existing path likhein (e.g. assets/img/itin-palawan.webp).</span>
          <?php if (!empty($tour['image'])): ?>
            <img src="<?php echo img_url((string) $tour['image']); ?>" alt="Current image" class="img-preview" style="display:block">
          <?php endif; ?>
          <img src="" alt="Image preview" class="img-preview" id="imagePreview">
        </div>
        <div class="a-group">
          <label for="image">Ya Nayi Image Upload Karein</label>
          <input class="a-input" type="file" id="image" name="image" accept="image/*">
          <span class="hint">JPG/PNG/WebP (max 5MB). Upload &gt; path &gt; existing — isi priority se save hoga.</span>
        </div>
      </div>

      <!-- Day-by-day editor -->
      <div class="day-editor-wrap">
        <div class="day-editor-head">
          <label>Day-by-Day Plan <span class="req">*</span></label>
          <span class="hint">Day aur Activity required hain; baaki columns ops sheet ke liye hain.</span>
        </div>
        <div class="day-editor" id="dayEditor">
          <?php foreach ($existingDays as $d): ?>
          <div class="day-row">
            <input type="number" min="1" class="a-input d-day" value="<?php echo e($d['day'] ?? ''); ?>" placeholder="Day #">
            <input type="text" class="a-input d-timing" value="<?php echo e($d['timing'] ?? ''); ?>" placeholder="Timing">
            <input type="text" class="a-input d-activity" value="<?php echo e($d['activity'] ?? ''); ?>" placeholder="Activity *">
            <input type="text" class="a-input d-route" value="<?php echo e($d['route'] ?? ''); ?>" placeholder="Route">
            <input type="text" class="a-input d-transport" value="<?php echo e($d['transport'] ?? ''); ?>" placeholder="Transport">
            <input type="text" class="a-input d-stay" value="<?php echo e($d['stay'] ?? ''); ?>" placeholder="Stay">
            <input type="text" class="a-input d-meals" value="<?php echo e($d['meals'] ?? ''); ?>" placeholder="Meals">
            <button type="button" class="btn btn-danger btn-sm day-remove" title="Remove day">&times;</button>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="day-editor-foot">
          <button type="button" class="btn btn-outline btn-sm" id="addDay">+ Add day</button>
        </div>
        <template id="dayRowTpl">
          <div class="day-row">
            <input type="number" min="1" class="a-input d-day" placeholder="Day #">
            <input type="text" class="a-input d-timing" placeholder="Timing">
            <input type="text" class="a-input d-activity" placeholder="Activity *">
            <input type="text" class="a-input d-route" placeholder="Route">
            <input type="text" class="a-input d-transport" placeholder="Transport">
            <input type="text" class="a-input d-stay" placeholder="Stay">
            <input type="text" class="a-input d-meals" placeholder="Meals">
            <button type="button" class="btn btn-danger btn-sm day-remove" title="Remove day">&times;</button>
          </div>
        </template>
      </div>

      <div class="a-group">
        <label for="ops_notes">Ops Notes (har line ek note)</label>
        <textarea class="a-textarea" id="ops_notes" name="ops_notes" rows="5" placeholder="Confirm flight no. & landing time 48 hrs prior
Vegetarian / Jain meal flag to be confirmed with guide"><?php echo e($tour['ops_notes'] ?? ''); ?></textarea>
      </div>

      <div class="a-form-row">
        <div class="a-group">
          <label for="sort_order">Sort Order</label>
          <input class="a-input" type="number" id="sort_order" name="sort_order" value="<?php echo e($tour['sort_order'] ?? '0'); ?>">
          <span class="hint">Chota number website par pehle show hoga.</span>
        </div>
        <div class="switch-row">
          <div class="s-info"><strong>Published</strong><small>Website par visible rahega</small></div>
          <label class="switch"><input type="checkbox" name="status" value="1" <?php echo (isset($tour['status']) ? (int) $tour['status'] : 1) ? 'checked' : ''; ?>><span class="slider"></span></label>
        </div>
        <div class="switch-row">
          <div class="s-info"><strong>Featured</strong><small>Homepage par highlight hoga</small></div>
          <label class="switch"><input type="checkbox" name="featured" value="1" <?php echo ($tour['featured'] ?? 0) ? 'checked' : ''; ?>><span class="slider"></span></label>
        </div>
      </div>

      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary"><?php echo $tour ? 'Update Itinerary' : 'Add Itinerary'; ?></button>
        <a href="tours.php" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>

<script>
(function () {
  'use strict';
  var wrap = document.getElementById('dayEditor');
  var tpl  = document.getElementById('dayRowTpl');
  var form = document.getElementById('tourForm');
  var hidden = document.getElementById('daysJson');
  if (!wrap || !tpl || !form || !hidden) { return; }

  function setRowValues(row, vals) {
    var map = { 'd-day': 'day', 'd-timing': 'timing', 'd-activity': 'activity', 'd-route': 'route', 'd-transport': 'transport', 'd-stay': 'stay', 'd-meals': 'meals' };
    Object.keys(map).forEach(function (cls) {
      var input = row.querySelector('.' + cls);
      if (input && vals && vals[map[cls]] !== undefined && vals[map[cls]] !== null) {
        input.value = vals[map[cls]];
      }
    });
  }

  function addRow(vals) {
    var row = tpl.content.firstElementChild.cloneNode(true);
    setRowValues(row, vals || {});
    if (!vals || !vals.day) {
      var n = wrap.querySelectorAll('.day-row').length + 1;
      row.querySelector('.d-day').value = n;
    }
    wrap.appendChild(row);
  }

  document.getElementById('addDay').addEventListener('click', function () { addRow({}); });

  wrap.addEventListener('click', function (e) {
    var btn = e.target.closest('.day-remove');
    if (btn) { btn.closest('.day-row').remove(); }
  });

  /* Submit par saari rows serialize karke days_json mein daalo */
  form.addEventListener('submit', function () {
    var out = [];
    wrap.querySelectorAll('.day-row').forEach(function (r) {
      out.push({
        day: r.querySelector('.d-day').value,
        timing: r.querySelector('.d-timing').value,
        activity: r.querySelector('.d-activity').value,
        route: r.querySelector('.d-route').value,
        transport: r.querySelector('.d-transport').value,
        stay: r.querySelector('.d-stay').value,
        meals: r.querySelector('.d-meals').value
      });
    });
    hidden.value = JSON.stringify(out);
  });

  /* Slug auto (title se) — jab tak slug manually touch na kiya jaye */
  var titleI = document.getElementById('title');
  var slugI = document.getElementById('slug');
  var slugTouched = slugI && slugI.value.trim() !== '';
  if (titleI && slugI) {
    slugI.addEventListener('input', function () { slugTouched = slugI.value.trim() !== ''; });
    titleI.addEventListener('input', function () {
      if (slugTouched) { return; }
      slugI.value = titleI.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    });
  }

  /* Manual image path live preview */
  var pathI = document.getElementById('image_path');
  var prev = document.getElementById('imagePreview');
  if (pathI && prev) {
    pathI.addEventListener('change', function () {
      var v = pathI.value.trim();
      if (v === '') { prev.style.display = 'none'; return; }
      prev.src = /^https?:\/\//i.test(v) ? v : <?php echo json_encode($baseUploadUrl); ?> + v.replace(/^\/+/, '');
      prev.style.display = 'block';
    });
  }
})();
</script>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
