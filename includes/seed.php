<?php
/**
 * Seed data (SQLite local testing ke liye — pehli baar auto-run hota hai).
 * Hostinger par database.sql import karein — usme bhi yehi data hai.
 */
require_once __DIR__ . '/seed-data.php';

function seed_demo_data(PDO $pdo): void
{
    $data = acolink_seed_data();
    $now = date('Y-m-d H:i:s');

    // Admin: admin / admin123
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->prepare('INSERT INTO admin_users (username, password, name, created_at) VALUES (?, ?, ?, ?)')
        ->execute(['admin', $hash, 'Admin', $now]);

    $st = $pdo->prepare('INSERT INTO settings (skey, svalue) VALUES (?, ?)');
    foreach ($data['settings'] as $k => $v) {
        $st->execute([$k, $v]);
    }

    $st = $pdo->prepare('INSERT INTO destinations (name, slug, country, image, blurb, tags, sort_order, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?)');
    foreach ($data['destinations'] as $d) {
        $st->execute([$d['name'], $d['slug'], $d['country'], $d['image'], $d['blurb'], $d['tags'], $d['sort_order'], $now]);
    }

    $st = $pdo->prepare('INSERT INTO tours (title, slug, nights, segment, direction, best_for, entry_req, price_inr, image, tagline, highlights, days, ops_notes, sort_order, status, featured, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, 0, ?)');
    foreach ($data['tours'] as $t) {
        $st->execute([
            $t['title'], $t['slug'], $t['nights'], $t['segment'], $t['direction'], $t['best_for'], $t['entry_req'],
            $t['price_inr'], $t['image'], $t['tagline'], $t['highlights'],
            json_encode($t['days'], JSON_UNESCAPED_UNICODE), $t['ops_notes'], $t['sort_order'], $now,
        ]);
    }

    $st = $pdo->prepare('INSERT INTO bulletin (kicker, title, status_label, status_tone, facts, source, verified, sort_order, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, ?)');
    foreach ($data['bulletin'] as $b) {
        $st->execute([$b['kicker'], $b['title'], $b['status'], $b['status_tone'], $b['facts'], $b['source'], $b['verified'], $b['sort_order'], $now]);
    }

    $st = $pdo->prepare('INSERT INTO services (icon, title, body, points, sort_order, status) VALUES (?, ?, ?, ?, ?, 1)');
    foreach ($data['services'] as $s) {
        $st->execute([$s['icon'], $s['title'], $s['body'], $s['points'], $s['sort_order']]);
    }

    $st = $pdo->prepare('INSERT INTO faqs (question, answer, sort_order, status) VALUES (?, ?, ?, 1)');
    foreach ($data['faqs'] as $i => $f) {
        $st->execute([$f['question'], $f['answer'], $i + 1]);
    }

    $st = $pdo->prepare('INSERT INTO enquiries (name, email, phone, origin_city, destination, travel_month, travelers, trip_type, message, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    foreach ($data['sampleEnquiries'] as $i => $en) {
        $st->execute([$en['name'], $en['email'], $en['phone'], $en['origin_city'], $en['destination'], $en['travel_month'], $en['travelers'], $en['trip_type'], $en['message'], $en['status'], $now]);
    }
}
