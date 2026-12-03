<?php
require_once __DIR__ . '/init.php';

// Already logged in? Dashboard par bhejo
if (admin_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Security token invalid. Page refresh karke dobara try karein.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        if ($username === '' || $password === '') {
            $error = 'Username aur password dono required hain.';
        } else {
            try {
                /* Login email YA username dono accept karte hain */
                $user = qrow('SELECT * FROM admin_users WHERE username = ? OR email = ? LIMIT 1', [$username, $username]);
                if ($user && password_verify($password, (string) $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_id'] = (int) $user['id'];
                    $_SESSION['admin_name'] = $user['name'] ?: $user['username'];
                    header('Location: index.php');
                    exit;
                }
                $error = 'Invalid username or password.';
            } catch (Throwable $e) {
                $error = 'Database error. Kya database import ho chuka hai aur config.php settings sahi hain?';
            }
        }
    }
}
$brandName = brand();
/* Pehla admin account — default hint sirf tab dikhayein jab login username abhi bhi 'admin' ho */
try {
    $firstLogin = (string) qval('SELECT username FROM admin_users ORDER BY id ASC LIMIT 1');
} catch (Throwable $e) {
    $firstLogin = 'admin';
}
$isDefaultLogin = ($firstLogin === '' || strtolower($firstLogin) === 'admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel — <?php echo e($brandName); ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" type="image/svg+xml" href="<?php echo url('assets/img/favicon.svg'); ?>?v=2">
<link rel="shortcut icon" type="image/x-icon" href="<?php echo url('favicon.ico'); ?>?v=2">
<link rel="stylesheet" href="<?php echo url('admin/assets/admin.css'); ?>">
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <div class="login-brand">
      <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.8"/><path d="M2 12h20M12 2c2.8 2.6 4.2 6 4.2 10S14.8 19.4 12 22c-2.8-2.6-4.2-6-4.2-10S9.2 4.6 12 2Z" stroke="currentColor" stroke-width="1.8"/></svg>
      <h1><?php echo e($brandName); ?></h1>
      <p>Admin Panel — sign in to manage your website</p>
    </div>

    <?php if ($error): ?><div class="flash flash-error" style="margin-bottom:16px" role="alert"><?php echo e($error); ?></div><?php endif; ?>

    <form method="post" action="login.php" class="a-form">
      <?php echo csrf_field(); ?>
      <div class="a-group">
        <label for="username">Email or Username</label>
        <input class="a-input" type="text" id="username" name="username" required autofocus autocomplete="username">
      </div>
      <div class="a-group">
        <label for="password">Password</label>
        <input class="a-input" type="password" id="password" name="password" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn btn-primary btn-block">Sign In</button>
    </form>

    <?php if ($isDefaultLogin): ?>
    <div class="login-note">Default login: <strong>admin</strong> / <strong>admin123</strong><br>Agar Site Settings mein login email set kiya hai to email se bhi login ho jayegi.<br>Pehli login ke baad password change kar lein (Site Settings mein).</div>
    <?php else: ?>
    <div class="login-note">Apne admin email (<strong><?php echo e($firstLogin); ?></strong>) se login karein.<br>Email/username aur password dono Site Settings mein change kiye ja sakte hain.</div>
    <?php endif; ?>
    <div style="text-align:center;margin-top:16px;"><a href="<?php echo url('index.php'); ?>" style="color:var(--a-primary);font-weight:700;font-size:.86rem;">&larr; Back to website</a></div>
  </div>
</div>
</body>
</html>
