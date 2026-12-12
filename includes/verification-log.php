<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Verification Log (UX-35)
 *  A simple PHP array of every fact on the site that we have
 *  reverified against an official source, with the date we last
 *  checked it. Renders a "Last verified" table on the About page
 *  and is viewable from the admin (admin/verification-log.php).
 *
 *  Each entry: [key, claim, source, last_verified, status]
 *    status: 'verified' | 'pending' | 'stale'
 * ============================================================
 */

function verification_log_entries(): array
{
    /* NOTE: update last_verified whenever the desk rechecks a fact.
       ISO date format — YYYY-MM-DD — preferred. */
    return [
        [
            'key'            => 'visa-free-philippines',
            'claim'          => 'Indian passport holders can enter the Philippines visa-free for up to 14 days with eTravel registration.',
            'source'         => 'DFA Memorandum Circular No. 2025-003',
            'last_verified'  => '2026-11-04',
            'status'         => 'verified',
        ],
        [
            'key'            => 'etravel-registration',
            'claim'          => 'eTravel QR registration is mandatory for all arrivals into the Philippines (air / sea).',
            'source'         => 'Philippine Bureau of Immigration (etravel.gov.ph)',
            'last_verified'  => '2026-11-04',
            'status'         => 'verified',
        ],
        [
            'key'            => 'non-stop-del-manila',
            'claim'          => 'Air India operates a non-stop Delhi (DEL) ⇄ Manila (MNL) flight, daily from October 2025.',
            'source'         => 'Air India public schedule + Delhi Airport flight board',
            'last_verified'  => '2026-11-08',
            'status'         => 'verified',
        ],
        [
            'key'            => 'india-evisa-filipinos',
            'claim'          => 'Filipino passport holders require an e-Visa for tourism entry into India. 30-day, 1-year and 5-year e-Tourist visas are issued.',
            'source'         => 'Indian MEA / e-Visa portal (indianvisaonline.gov.in)',
            'last_verified'  => '2026-11-04',
            'status'         => 'verified',
        ],
        [
            'key'            => 'kerala-ayurveda-physician-led',
            'claim'          => 'Wellness retreats in Kerala are run with physician-led Ayurveda consultations — not spa-only treatments.',
            'source'         => 'Kerala Tourism registered Ayurveda wellness centres',
            'last_verified'  => '2026-10-22',
            'status'         => 'verified',
        ],
        [
            'key'            => 'palawan-el-nido-coron-boat',
            'claim'          => 'El Nido → Coron inter-island transfer operates on a fixed banca-boat schedule with morning departures (rougher Nov–Feb mornings — flight alternative offered that window).',
            'source'         => 'El Nido Tourism Office + Atianga/Port Captain bulletins',
            'last_verified'  => '2026-10-30',
            'status'         => 'verified',
        ],
        [
            'key'            => 'sinulog-festival-dates',
            'claim'          => 'Sinulog Festival (Cebu) — main parade falls on the third Sunday of January each year.',
            'source'         => 'Sinulog Foundation official calendar',
            'last_verified'  => '2026-11-04',
            'status'         => 'verified',
        ],
        [
            'key'            => 'pagasa-typhoon-forecast',
            'claim'          => 'PAGASA issues 3–5 day tropical cyclone track forecasts accurate enough to reroute island-hopping around.',
            'source'         => 'PAGASA Tropical Cyclone Bulletins + JTWC tracks',
            'last_verified'  => '2026-11-04',
            'status'         => 'verified',
        ],
        [
            'key'            => 'gcash-accepted',
            'claim'          => 'GCash accepted for Philippine-side settlements and booking deposits.',
            'source'         => 'GCash merchant directory + internal merchant confirmation',
            'last_verified'  => '2026-10-15',
            'status'         => 'verified',
        ],
        [
            'key'            => 'manila-clark-bus',
            'claim'          => 'Clark International Airport connects to Manila via Genesis P2P bus (~90–110 min, every 60–90 min).',
            'source'         => 'Genesis P2P schedule + Clark International Airport website',
            'last_verified'  => '2026-09-28',
            'status'         => 'pending',
        ],
    ];
}

/**
 * Render the verification log as an HTML table (used on the About page
 * and the admin view). Returns the markup as a string.
 */
function verification_log_render_table(): string
{
    $rows = verification_log_entries();
    if (!$rows) {
        return '<p class="text-muted-foreground text-[13px]">No entries yet.</p>';
    }
    $statusBadge = [
        'verified' => '<span class="badge badge-green">Verified</span>',
        'pending'  => '<span class="badge badge-amber">Pending</span>',
        'stale'    => '<span class="badge badge-gray">Stale — recheck</span>',
    ];
    $out  = '<div class="overflow-x-auto rounded-2xl border border-foreground/10 bg-card/60">';
    $out .= '<table class="w-full min-w-[640px] text-[13px] leading-relaxed text-left">';
    $out .= '<thead class="bg-sea/60 text-[11px] font-bold uppercase tracking-[0.14em] text-foreground/70">';
    $out .= '<tr>';
    $out .= '<th class="px-4 py-3">Claim</th>';
    $out .= '<th class="px-4 py-3">Official source</th>';
    $out .= '<th class="px-4 py-3 whitespace-nowrap">Last verified</th>';
    $out .= '<th class="px-4 py-3">Status</th>';
    $out .= '</tr></thead><tbody class="divide-y divide-foreground/8">';
    foreach ($rows as $r) {
        $badge = $statusBadge[$r['status']] ?? '';
        $out .= '<tr class="align-top">';
        $out .= '<td class="px-4 py-3 text-foreground/85">' . e($r['claim']) . '</td>';
        $out .= '<td class="px-4 py-3 text-muted-foreground">' . e($r['source']) . '</td>';
        $out .= '<td class="px-4 py-3 whitespace-nowrap text-foreground/70">' . e($r['last_verified']) . '</td>';
        $out .= '<td class="px-4 py-3">' . $badge . '</td>';
        $out .= '</tr>';
    }
    $out .= '</tbody></table></div>';
    return $out;
}

/**
 * Compact "last verified" footnote string for header badges / hero chips.
 */
function verification_last_date(): string
{
    $rows = verification_log_entries();
    $latest = '';
    foreach ($rows as $r) {
        if ($r['last_verified'] > $latest) {
            $latest = $r['last_verified'];
        }
    }
    if ($latest === '') {
        return '';
    }
    /* Pretty-print "November 2026" */
    $ts = strtotime($latest);
    return $ts ? date('F Y', $ts) : $latest;
}
