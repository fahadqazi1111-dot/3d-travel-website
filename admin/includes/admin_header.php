<?php
require_once __DIR__ . '/../init.php';

require_admin();
$admin = current_admin();
$curAdminPage = basename($_SERVER['PHP_SELF']);

/* Form pages ko unki list page ke sath highlight karo */
$navAlias = [
    'tour-form.php'        => 'tours.php',
    'destination-form.php' => 'destinations.php',
    'news-form.php'        => 'news.php',
    'service-form.php'     => 'services.php',
    'faq-form.php'         => 'faqs.php',
];
$activePage = $navAlias[$curAdminPage] ?? $curAdminPage;
$newEnquiries = new_enquiries_count();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo e($pageTitle ?? 'Admin'); ?> - <?php echo e(brand()); ?> Admin</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" type="image/svg+xml" href="<?php echo url('assets/img/favicon.svg'); ?>?v=2">
<link rel="shortcut icon" type="image/x-icon" href="<?php echo url('favicon.ico'); ?>?v=2">
<link rel="stylesheet" href="<?php echo url('admin/assets/admin.css'); ?>">
</head>
<body class="admin-body">
<div class="admin-layout">
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-brand">
      <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.8"/><path d="M2 12h20M12 2c2.8 2.6 4.2 6 4.2 10S14.8 19.4 12 22c-2.8-2.6-4.2-6-4.2-10S9.2 4.6 12 2Z" stroke="currentColor" stroke-width="1.8"/></svg>
      <span><?php echo e(brand()); ?></span>
      <small>Admin Panel</small>
    </div>
    <nav class="admin-nav">
      <a href="<?php echo admin_url('index.php'); ?>" class="<?php echo $activePage === 'index.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
        Dashboard
      </a>
      <a href="<?php echo admin_url('enquiries.php'); ?>" class="<?php echo $activePage === 'enquiries.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/><path d="M8 9h8M8 12.5h5"/></svg>
        Enquiries <?php if ($newEnquiries): ?><span class="nav-badge"><?php echo $newEnquiries; ?></span><?php endif; ?>
      </a>
      <div class="nav-sep">Content</div>
      <a href="<?php echo admin_url('tours.php'); ?>" class="<?php echo $activePage === 'tours.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 3 3 5v16l6-2 6 2 6-2V3l-6 2-6-2ZM9 3v16M15 5v16"/></svg>
        Tours
      </a>
      <a href="<?php echo admin_url('destinations.php'); ?>" class="<?php echo $activePage === 'destinations.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
        Destinations
      </a>
      <a href="<?php echo admin_url('news.php'); ?>" class="<?php echo $activePage === 'news.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8M15 18h-5M10 6h8v4h-8V6Z"/></svg>
        News
      </a>
      <a href="<?php echo admin_url('services.php'); ?>" class="<?php echo $activePage === 'services.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 7h-4V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2ZM10 5h4v2h-4V5Z"/></svg>
        Services
      </a>
      <a href="<?php echo admin_url('faqs.php'); ?>" class="<?php echo $activePage === 'faqs.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
        FAQs
      </a>
      <div class="nav-sep">Site</div>
      <a href="<?php echo admin_url('settings.php'); ?>" class="<?php echo $activePage === 'settings.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>
        Site Settings
      </a>
      <a href="<?php echo admin_url('success-metrics.php'); ?>" class="<?php echo $activePage === 'success-metrics.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 4 5-5"/></svg>
        Success Metrics
      </a>
      <a href="<?php echo admin_url('verification-log.php'); ?>" class="<?php echo $activePage === 'verification-log.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        Verification Log
      </a>
      <a href="<?php echo admin_url('localization-audit.php'); ?>" class="<?php echo $activePage === 'localization-audit.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="M22 22l-5-10-5 10"/><path d="M14 18h6"/></svg>
        Localization Audit
      </a>
      <a href="<?php echo url('index.php'); ?>" target="_blank">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/></svg>
        View Website
      </a>
      <a href="<?php echo admin_url('logout.php'); ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
        Logout
      </a>
    </nav>
  </aside>

  <main class="admin-main">
    <header class="admin-topbar">
      <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar"><span></span><span></span><span></span></button>
      <h1><?php echo e($pageTitle ?? 'Dashboard'); ?></h1>
      <div class="admin-user">
        <span class="admin-ava"><?php echo e(strtoupper(mb_substr($admin['name'] ?? $admin['username'] ?? 'A', 0, 1))); ?></span>
        <div class="admin-user-info">
          <strong><?php echo e($admin['name'] ?? $admin['username'] ?? 'Admin'); ?></strong>
          <small>Administrator</small>
        </div>
      </div>
    </header>
    <div class="admin-content">
    <?php $flash = flash_get(); if ($flash): ?>
      <div class="flash flash-<?php echo e($flash['type']); ?>" role="alert"><?php echo e($flash['msg']); ?><button class="flash-close" onclick="this.parentElement.remove()">&times;</button></div>
    <?php endif; ?>
