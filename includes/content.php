<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Static editorial content
 *  (Original landing page copy — credentials, corridor panels,
 *   comparison, testimonials, MICE capabilities, hero stages)
 * ============================================================
 */

/* ---------- Hero stage copy (3D flight journey) ---------- */
function hero_stages(): array
{
    return [
        [
            'eb'      => trim(t('hero.s1.eb', 'Welcome to') . ' ' . brand()),
            'title'   => t('hero.s1.title', 'Two island worlds, <em>one corridor</em>'),
            'text'    => t('hero.s1.text', 'Visa-free Philippines packages from India with non-stop Delhi–Manila flights. INR pricing, WhatsApp support, day-by-day plans crafted by travel specialists.'),
            'buttons' => [
                ['label' => t('cta.explore_tours', 'Explore tours'), 'href' => 'tours.php', 'class' => 'btn'],
                ['label' => t('cta.plan_my_trip', 'Chat on WhatsApp'), 'href' => 'contact.php', 'class' => 'btn wa'],
            ],
            'chips'   => ['14-day visa-free', 'Non-stop Delhi–Manila', 'INR pricing', 'WhatsApp support'],
        ],
        [
            'eb'      => t('hero.s2.eb', 'Chase the sunset'),
            'title'   => t('hero.s2.title', 'Discover <em>unforgettable</em> tours for everyone'),
            'text'    => t('hero.s2.text', 'Family trips, group tours, honeymoon escapes and adventure routes — pick a place on the corridor and we handle the rest.'),
            'chips'   => ['Palawan', 'Boracay', 'Kerala', 'Manila'],
        ],
        [
            'eb'      => t('hero.s3.eb', 'Ready for landing?'),
            'title'   => t('hero.s3.title', 'Your next destination is <em>waiting</em>'),
            'text'    => t('hero.s3.text', 'Flight and hotel booking, custom packages, visa guidance and travel insurance — all in one place.'),
            'buttons' => [
                ['label' => t('cta.book_a_trip', 'Chat on WhatsApp'), 'href' => 'contact.php', 'class' => 'btn wa'],
                ['label' => t('cta.build_itinerary', 'Explore tours'), 'href' => 'contact.php', 'class' => 'btn ghost'],
            ],
        ],
    ];
}

/* ---------- Corridor panels (dark signature section) ---------- */
function corridor_panels(): array
{
    return [
        [
            'id'       => 'india-to-philippines',
            'image'    => 'assets/img/dest-boracay.webp',
            'thumb'    => 'assets/img/dest-boracay-thumb.webp',
            'video'    => 'assets/video/showreel-islands.mp4',
            'videoTag' => 'PH — 12.0° N · GOLDEN COAST',
            'title'    => t('panel1.title', 'India → Philippines'),
            'sub'      => t('panel1.sub', 'for Indian travelers'),
            'bullets'  => [
                t('panel1.b1', '14-day visa-free entry for Indian passports (DFA MC 2025-003)'),
                t('panel1.b2', 'INR pricing with dual INR / PHP quotes — no surprise FX'),
                t('panel1.b3', 'Vegetarian and Jain meal flags written into every ops sheet'),
                t('panel1.b4', 'WhatsApp-first planning and a 24/7 ground line while travelling'),
                t('panel1.b5', 'Island-hopping logistics, tide buffers and inter-island sequencing'),
            ],
            'href'      => 'tours.php',
            'linkLabel' => t('panel1.link', 'See the India → Philippines itineraries'),
        ],
        [
            'id'       => 'philippines-to-india',
            'image'    => 'assets/img/dest-kerala.webp',
            'thumb'    => 'assets/img/dest-kerala-thumb.webp',
            'video'    => 'assets/video/backwaters-india.mp4',
            'videoTag' => 'IN — 9.5° N · BACKWATERS',
            'title'    => t('panel2.title', 'Philippines → India'),
            'sub'      => t('panel2.sub', 'for Filipino travelers'),
            'bullets'  => [
                t('panel2.b1', 'e-Visa guidance reverified against Indian MEA sources before every booking'),
                t('panel2.b2', 'Physician-led Kerala Ayurveda, backwaters and Munnar tea hills'),
                t('panel2.b3', 'Golden Triangle heritage and Rishikesh spiritual circuits'),
                t('panel2.b4', 'Faith circuits — Velankanni and the St. Thomas sites — long familiar routes'),
                t('panel2.b5', 'English-speaking guides, Filipino-friendly pacing and meal planning'),
            ],
            'href'      => 'contact.php',
            'linkLabel' => t('panel2.link', 'Plan a Philippines → India journey'),
        ],
    ];
}

/* ---------- Trust strip credentials (boarding-pass deck) ---------- */
function trust_credentials(): array
{
    return [
        [
            'icon'    => 'badge',
            'chip'    => t('cred1.chip', 'Ticketing'),
            'title'   => t('cred1.title', 'IATA-accredited'),
            'caption' => t('cred1.caption', 'Ticketing partners on both ends — real fares, issued properly.'),
            'stub'    => 'bg-mint/70',
            'glyph'   => 'text-whatsapp',
        ],
        [
            'icon'    => 'shield',
            'chip'    => t('cred2.chip', 'On the ground'),
            'title'   => t('cred2.title', 'DOT-accredited'),
            'caption' => t('cred2.caption', 'Licensed ground handlers across the Philippines.'),
            'stub'    => 'bg-sea',
            'glyph'   => 'text-lagoon',
        ],
        [
            'icon'    => 'rupee',
            'chip'    => t('cred3.chip', 'Money'),
            'title'   => t('cred3.title', 'INR pricing'),
            'caption' => t('cred3.caption', 'Dual INR / PHP quotes on one sheet — no FX surprises.'),
            'stub'    => 'bg-butter/45',
            'glyph'   => 'text-terracotta',
        ],
        [
            'icon'    => 'utensils',
            'chip'    => t('cred4.chip', 'Meals'),
            'title'   => t('cred4.title', 'Veg & Jain handled'),
            'caption' => t('cred4.caption', 'Vegetarian and Jain meal notes on every booking sheet.'),
            'stub'    => 'bg-peach/75',
            'glyph'   => 'text-terracotta',
        ],
        [
            'icon'    => 'chat',
            'chip'    => t('cred5.chip', 'Support'),
            'title'   => t('cred5.title', 'WhatsApp-first'),
            'caption' => t('cred5.caption', '24/7 while you travel — one chat, take-off to landing.'),
            'stub'    => 'bg-white/18',
            'glyph'   => 'text-whatsapp-foreground',
            'wa'      => true,
        ],
    ];
}

/* ---------- Why-us comparison (OTA vs specialist) ---------- */
function comparison_rows(): array
{
    return [
        [
            'dimension' => t('comp1.dim', 'Scope'),
            'ota'       => t('comp1.ota', 'Hundreds of destinations — the Philippines is one more card in the grid.'),
            'us'        => t('comp1.us', 'Only the India ⇄ Philippines corridor, in both directions.'),
        ],
        [
            'dimension' => t('comp2.dim', 'India-side logistics'),
            'ota'       => t('comp2.ota', 'Generic checkout; meal and language needs are your problem.'),
            'us'        => t('comp2.us', 'INR pricing, vegetarian / Jain meal flags on every sheet, WhatsApp-first support.'),
        ],
        [
            'dimension' => t('comp3.dim', 'Ground expertise'),
            'ota'       => t('comp3.ota', 'Handed to a local desk you never speak to.'),
            'us'        => t('comp3.us', 'Island-sequencing, tide and weather buffers, 3-hr flight buffers written into ops sheets.'),
        ],
        [
            'dimension' => t('comp4.dim', 'Reverse direction'),
            'ota'       => t('comp4.ota', 'Rarely serves Philippines → India travelers.'),
            'us'        => t('comp4.us', 'Kerala wellness, Golden Triangle and faith circuits built for Filipino travelers.'),
        ],
        [
            'dimension' => t('comp5.dim', 'Planning depth'),
            'ota'       => t('comp5.ota', 'Marketing blurbs and stock photos.'),
            'us'        => t('comp5.us', 'Day-by-day operational sheets: transport, stays, meals and local ops notes.'),
        ],
    ];
}

/* ---------- Testimonials ----------
   UX-02: the brand has not yet run trips, so named customer testimonials
   would be fabricated. Show an honest placeholder instead — real reviews
   will appear here once the first confirmed journeys are complete. */
function testimonials(): array
{
    return [
        [
            'quote' => t('testi.placeholder_quote', 'We are preparing to welcome our first travellers on the India–Philippines corridor. Genuine reviews from confirmed trips will appear here once our first journeys are complete — we will not publish testimonials before then.'),
            'name'  => t('testi.placeholder_name', brand()),
            'meta'  => t('testi.placeholder_meta', 'A note from the founders'),
        ],
    ];
}

/* ---------- Corporate & MICE capabilities ---------- */
function mice_capabilities(): array
{
    return [
        t('mice.1', 'Offsites & incentive trips for IT/ITES teams with Manila–Clark operations'),
        t('mice.2', 'Flight + hotel blocks with invoicing in INR or PHP'),
        t('mice.3', 'Group eTravel & visa documentation handling'),
        t('mice.4', 'Conferences and team-building venues across Manila, Clark, Cebu and Boracay'),
        t('mice.5', 'Named account manager with agreed response SLAs'),
    ];
}

/* ---------- Trip type options (enquiry form) ---------- */
function trip_type_options(): array
{
    return [
        'LEISURE'   => t('triptype.leisure', 'Leisure'),
        'HONEYMOON' => t('triptype.honeymoon', 'Honeymoon & weddings'),
        'FAMILY'    => t('triptype.family', 'Family'),
        'WELLNESS'  => t('triptype.wellness', 'Wellness & Ayurveda'),
        'MICE'      => t('triptype.mice', 'Corporate / MICE'),
        /* UX-36: dedicated RFP trip_type for the corporate.php form.
           Same desk, different funnel — flagged distinctly on the
           enquiries sheet so the B2B lead isn't lost in leisure. */
        'CORPORATE' => t('triptype.corporate', 'Corporate RFP'),
    ];
}
