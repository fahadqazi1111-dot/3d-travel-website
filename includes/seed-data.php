<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Seed data (single source of truth)
 *  Original "Travel web 3d" landing content, 1:1.
 *  Used by: includes/seed.php (SQLite local test)
 *           tools/gen-sql.php (database.sql for phpMyAdmin)
 * ============================================================
 */

function acolink_seed_data(): array
{
    /* ---------------- settings ---------------- */
    $settings = [
        'brand_name'         => 'Archipelago & Co.',
        'brand_tagline'      => 'India ⇄ Philippines Travel Specialist',
        'wa_number'          => '919876543210',
        'phone_display'      => '+91 98765 43210',
        'contact_email'      => 'hello@archipelagoandco.com',
        'cities'             => 'New Delhi · Manila',
        'desks_line'         => 'Desks in New Delhi · Manila · Mon–Sat, 9:30–19:00 IST · WhatsApp replies until 21:00 IST',
        'hero_audio_default' => 'on',
        'footer_about'       => 'The boutique travel specialist for the India ⇄ Philippines corridor — leisure, honeymoon, wellness and corporate journeys, both directions.',
        'footer_credit'      => 'IATA-accredited ticketing partners · DOT-accredited ground handlers · visa rules reverified monthly against DFA / MEA sources.',
        'meta_title'         => 'India ⇄ Philippines Travel Specialist — Visa-Free Trips, Direct Delhi–Manila Flights',
        'notify_email'       => '',
    ];

    /* ---------------- destinations (the reel — 9 stops) ---------------- */
    $destinations = [
        ['name' => 'Manila', 'slug' => 'manila', 'country' => 'PH', 'image' => 'assets/img/dest-manila.webp',
         'blurb' => 'The capital gateway — Spanish-era walls of Intramuros, Fort Santiago and Manila Bay sunsets, with Makati mall-hopping in between. Most India-side journeys stage here before the island hop.',
         'tags' => 'Heritage, City breaks, Shopping', 'sort_order' => 1],
        ['name' => 'Boracay', 'slug' => 'boracay', 'country' => 'PH', 'image' => 'assets/img/dest-boracay.webp',
         'blurb' => 'The four-kilometre White Beach arc, paraw sunset sails and island-hopping to Puka Shell and Crystal Cove. The classic beach add-on, one short flight from Manila.',
         'tags' => 'Beaches, Island-hopping, Sunsets', 'sort_order' => 2],
        ['name' => 'Palawan — El Nido & Coron', 'slug' => 'palawan-el-nido-coron', 'country' => 'PH', 'image' => 'assets/img/dest-palawan.webp',
         'blurb' => 'Big and Small Lagoons by kayak, Secret Beach’s low-tide passage and Kayangan — often called Asia’s cleanest lake. The signature nature-and-photography destination we sequence around tide charts.',
         'tags' => 'Lagoons, Snorkeling, Photography', 'sort_order' => 3],
        ['name' => 'Cebu & Bohol', 'slug' => 'cebu-bohol', 'country' => 'PH', 'image' => 'assets/img/dest-cebu-bohol.webp',
         'blurb' => 'Kawasan Falls canyoneering and Oslob’s whale sharks on Cebu; the Chocolate Hills, tarsiers and Loboc River cruises on Bohol — two islands joined by a two-hour fastcraft.',
         'tags' => 'Adventure, Wildlife, Heritage', 'sort_order' => 4],
        ['name' => 'Siargao', 'slug' => 'siargao', 'country' => 'PH', 'image' => 'assets/img/dest-siargao.webp',
         'blurb' => 'The surf island — Cloud 9’s breaks, island-hopping to Naked and Guyam, and palm-lined lagoon roads. Best as a slow-travel add-on for repeat Philippines visitors.',
         'tags' => 'Surf, Slow travel, Islands', 'sort_order' => 5],
        ['name' => 'Kerala Wellness & Ayurveda', 'slug' => 'kerala-wellness', 'country' => 'IN', 'image' => 'assets/img/dest-kerala.webp',
         'blurb' => 'Physician-led Ayurveda in Kumarakom, houseboat backwaters and Munnar’s tea hills — a genuine retreat circuit built for Filipino travelers on the India e-Tourist route.',
         'tags' => 'Ayurveda, Backwaters, Wellness', 'sort_order' => 6],
        ['name' => 'Golden Triangle', 'slug' => 'golden-triangle', 'country' => 'IN', 'image' => 'assets/img/dest-golden-triangle.webp',
         'blurb' => 'Delhi, Agra and Jaipur — the Mughal-and-Rajput classic timed around a Taj Mahal sunrise. Extendable with Varanasi for travelers adding a spiritual leg.',
         'tags' => 'Heritage, Iconic India, 5–7 days', 'sort_order' => 7],
        ['name' => 'Rishikesh & Spiritual Circuits', 'slug' => 'rishikesh', 'country' => 'IN', 'image' => 'assets/img/dest-rishikesh.webp',
         'blurb' => 'Ganga aarti at Triveni Ghat, riverside yoga ashrams and Himalayan foothill trails — India’s yoga capital, an easy extension out of Delhi.',
         'tags' => 'Yoga, Spiritual, Himalayas', 'sort_order' => 8],
        ['name' => 'Faith Circuits', 'slug' => 'faith-circuits', 'country' => 'IN', 'image' => 'assets/img/dest-faith.webp',
         'blurb' => 'Velankanni’s Basilica of Our Lady of Good Health and the St. Thomas sites across Chennai and Kerala — pilgrimage routes long familiar to Filipino Catholic travelers.',
         'tags' => 'Pilgrimage, Heritage, South India', 'sort_order' => 9],
    ];

    /* ---------------- tours (signature itineraries — day-by-day ops sheets) ---------------- */
    $tours = [
        [
            'title' => 'Manila + Boracay Beach Escape', 'slug' => 'manila-boracay', 'nights' => '5N / 6D',
            'segment' => 'Leisure / Family', 'direction' => 'India → Philippines',
            'best_for' => 'First-time visitors, families and leisure travelers who want city + classic beach in one trip.',
            'entry_req' => '14-day visa-free entry for Indian passport holders (DFA MC 2025-003) — eTravel registration mandatory within 72 hrs pre-arrival.',
            'price_inr' => 78000, 'image' => 'assets/img/itin-manila-boracay.webp', 'sort_order' => 1,
            'tagline' => 'City heritage in Intramuros, then the classic White Beach arc — the perfect first-timers’ loop.',
            'highlights' => 'Intramuros heritage walk, Boracay island-hopping, White Beach sunset, Paraw sunset sailing',
            'days' => [
                ['day' => 1, 'timing' => 'Afternoon', 'activity' => 'Arrival at Ninoy Aquino Intl Airport (MNL). Meet & greet by local rep, private transfer to hotel, check-in. Welcome briefing + dinner.', 'route' => 'MNL Airport → Manila hotel', 'transport' => 'Private van, ~45–60 min (traffic dependent)', 'stay' => 'Manila hotel (4-star, city center)', 'meals' => 'D'],
                ['day' => 2, 'timing' => 'Full day', 'activity' => 'Manila city tour: Intramuros walled city, Fort Santiago, San Agustin Church, Rizal Park. Afternoon free for shopping (Greenbelt / SM Mall of Asia).', 'route' => 'Manila city circuit', 'transport' => 'Private A/C vehicle with English-speaking guide', 'stay' => 'Manila hotel', 'meals' => 'B'],
                ['day' => 3, 'timing' => 'Morning', 'activity' => 'Check-out, transfer to domestic terminal, flight MNL → Caticlan (Kalibo alt.), boat transfer to Boracay, resort check-in. Evening: sunset at White Beach.', 'route' => 'Manila → Caticlan → Boracay', 'transport' => 'Domestic flight ~1h10m + boat transfer ~15–20 min + van ~15 min', 'stay' => 'Boracay beachfront resort', 'meals' => 'B, D'],
                ['day' => 4, 'timing' => 'Full day', 'activity' => 'Boracay island-hopping: Puka Shell Beach, Crystal Cove, snorkeling stop. Optional add-on: parasailing / helmet diving.', 'route' => 'Boracay island circuit (boat)', 'transport' => 'Outrigger boat, ~5–6 hrs incl. stops', 'stay' => 'Boracay beachfront resort', 'meals' => 'B, L'],
                ['day' => 5, 'timing' => 'Free day', 'activity' => 'Leisure day at resort. Optional: spa treatment, sunset sailing (paraw boat), water sports at Station 1/2.', 'route' => 'At resort / Boracay beach front', 'transport' => 'N/A — walking distance', 'stay' => 'Boracay beachfront resort', 'meals' => 'B'],
                ['day' => 6, 'timing' => 'Morning', 'activity' => 'Check-out, boat transfer to Caticlan, flight Caticlan → Manila (or direct int’l connection if available), departure.', 'route' => 'Boracay → Caticlan → Manila / onward', 'transport' => 'Boat ~15–20 min + domestic flight ~1h10m', 'stay' => '—', 'meals' => 'B'],
            ],
            'ops_notes' => "Confirm flight no. & landing time 48 hrs prior; carry printed eTravel QR + hotel voucher\nVegetarian / Jain meal flag to be confirmed with guide 24 hrs ahead\nBoat transfer subject to weather/sea conditions — build 1-hr buffer before onward connections\nTide/weather-dependent sequencing — reconfirm route morning-of with boatman\nDay 5 is the ideal day to schedule special requests (private dinner, anniversary set-up)\nRecommend min. 3-hr buffer between Boracay boat departure and international flight",
        ],
        [
            'title' => 'Cebu + Bohol Island Explorer', 'slug' => 'cebu-bohol', 'nights' => '6N / 7D',
            'segment' => 'Leisure / Adventure', 'direction' => 'India → Philippines',
            'best_for' => 'Adventure-leaning travelers and groups who want nature + culture + light adventure in one loop.',
            'entry_req' => '14-day visa-free entry for Indian passport holders — eTravel registration mandatory.',
            'price_inr' => 82000, 'image' => 'assets/img/itin-cebu-bohol.webp', 'sort_order' => 2,
            'tagline' => 'Canyoneering at Kawasan, whale-shark mornings and the Chocolate Hills — adrenaline and nature, one ferry apart.',
            'highlights' => 'Kawasan Falls canyoneering, Chocolate Hills viewpoint, Tarsier Sanctuary, Panglao beach day',
            'days' => [
                ['day' => 1, 'timing' => 'Afternoon', 'activity' => 'Arrival at Mactan-Cebu Intl Airport (CEB). Meet & greet, private transfer to hotel, check-in, welcome dinner.', 'route' => 'CEB Airport → Cebu City hotel', 'transport' => 'Private van, ~30–45 min', 'stay' => 'Cebu City hotel', 'meals' => 'D'],
                ['day' => 2, 'timing' => 'Full day', 'activity' => 'Cebu city & heritage tour: Magellan’s Cross, Basilica del Santo Niño, Taoist Temple, Sirao Flower Garden (Cebu’s “Little Amsterdam”).', 'route' => 'Cebu City circuit', 'transport' => 'Private A/C vehicle with guide', 'stay' => 'Cebu City hotel', 'meals' => 'B'],
                ['day' => 3, 'timing' => 'Full day', 'activity' => 'Kawasan Falls canyoneering (moderate activity level) or Moalboal day trip; optional early-morning Oslob whale-shark encounter (extra cost, ethical-operator only).', 'route' => 'Cebu south circuit', 'transport' => 'Private van, ~2.5–3 hrs each way', 'stay' => 'Cebu City hotel', 'meals' => 'B, L'],
                ['day' => 4, 'timing' => 'Morning', 'activity' => 'Check-out, ferry transfer Cebu → Tagbilaran (Bohol), check-in resort.', 'route' => 'Cebu → Bohol (ferry)', 'transport' => 'Fastcraft ferry, ~2 hrs', 'stay' => 'Bohol resort', 'meals' => 'B'],
                ['day' => 5, 'timing' => 'Full day', 'activity' => 'Bohol countryside tour: Chocolate Hills viewpoint, Tarsier Sanctuary (conservation-certified only), Loboc River lunch cruise, man-made mahogany forest.', 'route' => 'Bohol countryside circuit', 'transport' => 'Private van + river cruise boat', 'stay' => 'Bohol resort', 'meals' => 'B, L'],
                ['day' => 6, 'timing' => 'Free day', 'activity' => 'Panglao Island beach day. Optional: Balicasag Island snorkeling/diving trip, dolphin watching (early morning).', 'route' => 'Panglao Island', 'transport' => 'Short transfer + boat for optional add-ons', 'stay' => 'Bohol resort', 'meals' => 'B'],
                ['day' => 7, 'timing' => 'Morning', 'activity' => 'Check-out, ferry back to Cebu, transfer to airport, departure.', 'route' => 'Bohol → Cebu → CEB Airport', 'transport' => 'Fastcraft ferry ~2 hrs + van ~30 min', 'stay' => '—', 'meals' => 'B'],
            ],
            'ops_notes' => "Confirm flight & Indian-meal preference with hotel kitchen in advance\nBasilica dress code applies — advise shoulders/knees covered\nDay 3 is physically active — confirm fitness level of travelers in advance; life jackets provided\nBook ferry seats in advance during peak season (Dec–Feb, Apr–May)\nTarsier viewing — silence / no-flash policy strictly enforced by sanctuary\nDolphin-watching tours depart ~6 AM — confirm night-before with resort concierge\nBuild min. 3-hr buffer between ferry arrival and flight departure",
        ],
        [
            'title' => 'Palawan — El Nido + Coron Island Hopping', 'slug' => 'palawan-el-nido-coron', 'nights' => '6N / 7D',
            'segment' => 'Leisure / Island Hopping', 'direction' => 'India → Philippines',
            'best_for' => 'Nature and photography-focused travelers, repeat Philippines visitors, honeymoon-adjacent leisure.',
            'entry_req' => '14-day visa-free entry for Indian passport holders — eTravel registration mandatory.',
            'price_inr' => 95000, 'image' => 'assets/img/itin-palawan.webp', 'sort_order' => 3,
            'tagline' => 'Lagoons by kayak, hidden low-tide coves and Kayangan — often called Asia’s cleanest lake.',
            'highlights' => 'Big & Small Lagoon, Secret Beach cove, Kayangan Lake, Skeleton Wreck snorkeling',
            'days' => [
                ['day' => 1, 'timing' => 'Afternoon', 'activity' => 'Arrival at El Nido Airport (Lio) or Puerto Princesa (PPS) + road transfer. Check-in beach resort, welcome briefing.', 'route' => 'El Nido Airport → El Nido town', 'transport' => 'Direct if flying into Lio (~10 min); PPS route ~5 hrs by van (not recommended for short stays)', 'stay' => 'El Nido resort', 'meals' => 'D'],
                ['day' => 2, 'timing' => 'Full day', 'activity' => 'El Nido Island Hopping Tour A: Big Lagoon, Small Lagoon (kayak entry), Secret Lagoon, Shimizu Island snorkeling.', 'route' => 'El Nido island circuit (Tour A)', 'transport' => 'Outrigger boat, ~6 hrs incl. stops', 'stay' => 'El Nido resort', 'meals' => 'B, L'],
                ['day' => 3, 'timing' => 'Full day', 'activity' => 'El Nido Island Hopping Tour C: Matinloc Shrine, Secret Beach (hidden cove), Talisay Beach, Helicopter Island.', 'route' => 'El Nido island circuit (Tour C)', 'transport' => 'Outrigger boat, ~6–7 hrs incl. stops', 'stay' => 'El Nido resort', 'meals' => 'B, L'],
                ['day' => 4, 'timing' => 'Morning', 'activity' => 'Check-out, transfer El Nido → Coron (boat or via Busuanga airport flight), check-in.', 'route' => 'El Nido → Coron', 'transport' => 'Boat ~4–5 hrs (weather-dependent) OR flight via connecting hub — flight preferred for comfort', 'stay' => 'Coron resort', 'meals' => 'B'],
                ['day' => 5, 'timing' => 'Full day', 'activity' => 'Coron island tour: Kayangan Lake (voted cleanest lake in Asia), Twin Lagoon, Barracuda Lake, Skeleton Wreck snorkeling.', 'route' => 'Coron island circuit', 'transport' => 'Outrigger boat, ~7–8 hrs incl. stops', 'stay' => 'Coron resort', 'meals' => 'B, L'],
                ['day' => 6, 'timing' => 'Free day', 'activity' => 'Leisure day / optional Calauit Safari Park day trip (giraffes, zebras — unique to Palawan) or Coron town + hot springs visit.', 'route' => 'Coron area', 'transport' => 'Van transfer for optional add-ons', 'stay' => 'Coron resort', 'meals' => 'B'],
                ['day' => 7, 'timing' => 'Morning', 'activity' => 'Check-out, transfer to Francisco B. Reyes Airport (USU, Busuanga), fly to Manila, connect onward, departure.', 'route' => 'Coron → Busuanga Airport → Manila / onward', 'transport' => 'Van ~30 min + domestic flight ~1 hr', 'stay' => '—', 'meals' => 'B'],
            ],
            'ops_notes' => "Strongly prefer direct El Nido/Lio airport routing over Puerto Princesa for this itinerary\nSmall Lagoon entry timing is tide-dependent — confirm morning slot with boatman to avoid crowds\nSecret Beach access is a narrow underwater / low-tide passage — sequence tour around tide charts\nBoat route can be rough Nov–Feb — recommend the flight option for that season\nKayangan Lake has a steep entry climb — flag mobility needs in advance\nMaquinit hot springs is a relaxing lower-activity option for the free day\nLimited daily flight frequency from USU — book and reconfirm well ahead",
        ],
        [
            'title' => 'Manila + Palawan Honeymoon Special', 'slug' => 'manila-palawan-honeymoon', 'nights' => '7N / 8D',
            'segment' => 'Honeymoon / Premium', 'direction' => 'India → Philippines',
            'best_for' => 'Honeymooners and anniversary travelers who want a city-plus-island premium experience.',
            'entry_req' => '14-day visa-free entry for Indian passport holders — eTravel registration mandatory.',
            'price_inr' => 135000, 'image' => 'assets/img/itin-honeymoon.webp', 'sort_order' => 4,
            'tagline' => 'Private charters, a candlelit beach and premium resorts across Manila and El Nido.',
            'highlights' => 'Private boat charter, Sunset sailing dinner, Couple’s spa day, Nacpan twin beaches',
            'days' => [
                ['day' => 1, 'timing' => 'Afternoon', 'activity' => 'Arrival Manila (MNL), private transfer, check-in premium hotel, welcome amenities (flowers/cake) in room.', 'route' => 'MNL Airport → Manila hotel', 'transport' => 'Private premium sedan, ~45–60 min', 'stay' => 'Manila 5-star hotel', 'meals' => 'D'],
                ['day' => 2, 'timing' => 'Full day', 'activity' => 'Leisure morning in Manila (optional spa / city tour); afternoon check-out, domestic flight to El Nido, resort check-in.', 'route' => 'Manila → El Nido', 'transport' => 'Domestic flight, ~1h15m', 'stay' => 'El Nido premium beach resort', 'meals' => 'B, D'],
                ['day' => 3, 'timing' => 'Full day', 'activity' => 'Private El Nido island-hopping charter (Big / Small Lagoon, Secret Lagoon) — exclusive boat, not a shared tour.', 'route' => 'El Nido island circuit (private charter)', 'transport' => 'Private outrigger boat, ~6 hrs', 'stay' => 'El Nido resort', 'meals' => 'B, L'],
                ['day' => 4, 'timing' => 'Free day', 'activity' => 'Couple’s spa day at resort. Optional: sunset kayaking, private beach picnic.', 'route' => 'At resort', 'transport' => 'N/A', 'stay' => 'El Nido resort', 'meals' => 'B'],
                ['day' => 5, 'timing' => 'Evening', 'activity' => 'Sunset sailing cruise (private paraw boat) with onboard dinner service.', 'route' => 'El Nido coastal waters', 'transport' => 'Private sailboat, ~2–3 hrs', 'stay' => 'El Nido resort', 'meals' => 'B, D'],
                ['day' => 6, 'timing' => 'Full day', 'activity' => 'Leisure / free day — optional day trip to Nacpan Beach & Duli Beach (twin beaches, less crowded) or in-resort relaxation.', 'route' => 'Nacpan / Duli Beach (optional)', 'transport' => 'Van transfer ~45 min each way', 'stay' => 'El Nido resort', 'meals' => 'B'],
                ['day' => 7, 'timing' => 'Morning', 'activity' => 'Check-out, transfer to El Nido/Lio Airport, fly to Manila, evening at leisure / optional last-minute shopping.', 'route' => 'El Nido → Manila', 'transport' => 'Domestic flight ~1h15m', 'stay' => 'Manila hotel', 'meals' => 'B'],
                ['day' => 8, 'timing' => 'Morning', 'activity' => 'Check-out, private transfer to MNL Airport, departure.', 'route' => 'Manila hotel → MNL Airport', 'transport' => 'Private van, ~45–60 min', 'stay' => '—', 'meals' => 'B'],
            ],
            'ops_notes' => "Confirm honeymoon amenities package with hotel 1 week ahead\nPrivate candlelight dinner on beach — reserve minimum 48 hrs ahead with resort\nPrivate charter recommended over shared tour for honeymoon privacy\nDay 4 is ideal for surprise proposal / anniversary set-ups if requested\nSunset cruise is weather-dependent — keep an indoor private-dinner backup on standby\nDay 6 works as a lower-key alternative to island-hopping for a rest day\nKeep Day 7 as a buffer day in case of earlier weather-related delays\nBuild 3-hr buffer before international check-in",
        ],
        [
            'title' => 'Kerala Ayurveda & Wellness Retreat', 'slug' => 'kerala-wellness', 'nights' => '6N / 7D',
            'segment' => 'Wellness / Retreat', 'direction' => 'Philippines → India',
            'best_for' => 'Filipino wellness travelers seeking authentic Ayurveda, yoga, and a backwater + hill-station combination.',
            'entry_req' => 'Filipino nationals: standard Indian e-Visa applies (the free 30-day pilot ran Aug 2025 – Jul 2026 and has closed). We reverify the live rule with official Indian MEA sources before every booking.',
            'price_inr' => 65000, 'image' => 'assets/img/itin-kerala.webp', 'sort_order' => 5,
            'tagline' => 'Physician-led Ayurveda, houseboat backwaters and Munnar’s tea hills — built for Filipino travelers.',
            'highlights' => 'Ayurveda physician consult, Houseboat backwaters, Munnar tea country, Kathakali farewell evening',
            'days' => [
                ['day' => 1, 'timing' => 'Afternoon', 'activity' => 'Arrival Cochin Intl Airport (COK), transfer to Kumarakom/Alleppey backwater resort, check-in, Ayurveda physician consultation & body-type (dosha) assessment.', 'route' => 'COK Airport → Kumarakom / Alleppey', 'transport' => 'Private A/C vehicle, ~1.5–2 hrs', 'stay' => 'Ayurveda resort', 'meals' => 'D'],
                ['day' => 2, 'timing' => 'Full day', 'activity' => 'Ayurveda treatment sessions begin (per physician plan); afternoon houseboat backwater cruise through Kerala’s canals.', 'route' => 'Kumarakom / Alleppey backwaters', 'transport' => 'Traditional houseboat, ~4–5 hrs', 'stay' => 'Ayurveda resort', 'meals' => 'B, L, D (Ayurvedic diet)'],
                ['day' => 3, 'timing' => 'Full day', 'activity' => 'Full-day Ayurveda therapy (Abhyanga / Shirodhara per plan) + guided morning yoga & meditation session.', 'route' => 'At resort', 'transport' => 'N/A', 'stay' => 'Ayurveda resort', 'meals' => 'B, L, D'],
                ['day' => 4, 'timing' => 'Morning', 'activity' => 'Check-out, transfer to Munnar hill station, en-route tea plantation visit, check-in.', 'route' => 'Kumarakom → Munnar', 'transport' => 'Private vehicle, ~4 hrs (scenic hill route)', 'stay' => 'Munnar resort', 'meals' => 'B, D'],
                ['day' => 5, 'timing' => 'Full day', 'activity' => 'Munnar wellness day: nature therapy walk, Ayurveda spa session, optional tea museum visit.', 'route' => 'Munnar', 'transport' => 'Short local transfers', 'stay' => 'Munnar resort', 'meals' => 'B, L, D'],
                ['day' => 6, 'timing' => 'Morning', 'activity' => 'Transfer back to Kochi, Fort Kochi heritage walking tour (Chinese fishing nets, Dutch Palace, spice market), farewell dinner with Kathakali dance show.', 'route' => 'Munnar → Kochi', 'transport' => 'Private vehicle, ~4 hrs + walking tour', 'stay' => 'Kochi hotel', 'meals' => 'B, D'],
                ['day' => 7, 'timing' => 'Morning', 'activity' => 'Check-out, transfer to Cochin Intl Airport, departure with personalized post-retreat wellness plan handout.', 'route' => 'Kochi hotel → COK Airport', 'transport' => 'Private vehicle, ~45 min', 'stay' => '—', 'meals' => 'B'],
            ],
            'ops_notes' => "Physician consult determines the personalized treatment plan — schedule on arrival evening\nMeals are a prescribed Ayurvedic diet — confirm dietary restrictions / allergies pre-arrival\nTreatments require rest periods — keep the afternoon schedule light\nWinding hill roads — advise against a heavy meal immediately before departure\nMunnar is cooler climate — advise layered clothing\nKathakali show requires advance seat booking — reserve min. 48 hrs ahead\nProvide a printed / digital take-home Ayurvedic routine as a retention touchpoint",
        ],
    ];

    /* ---------------- bulletin (News — policy updates) ---------------- */
    $bulletin = [
        ['kicker' => 'Policy check · India → Philippines', 'title' => 'Is the Philippines really visa-free for Indians?',
         'status_label' => 'In effect', 'status_tone' => 'live', 'sort_order' => 1,
         'facts' => "Indian passport holders get 14-day visa-free entry under DFA MC 2025-003\neTravel registration is mandatory within 72 hrs pre-arrival — carry the printed QR\nLonger stays route through the Philippine e-visa process; passport validity 6+ months",
         'source' => 'Philippine Department of Foreign Affairs (DFA MC 2025-003)', 'verified' => 'November 2026'],
        ['kicker' => 'Connectivity · Delhi → Manila', 'title' => 'The first non-stop India–Philippines flight is flying',
         'status_label' => 'Flying since Oct 2025', 'status_tone' => 'live', 'sort_order' => 2,
         'facts' => "Air India launched the first-ever non-stop Delhi–Manila service in October 2025\nThe non-stop leg removes the usual Singapore / Bangkok hub stop entirely\nSouthern routes still connect well via CEB (Cebu) with one-stop Asian hubs",
         'source' => 'Air India route announcements', 'verified' => 'November 2026'],
        ['kicker' => 'Policy check · Philippines → India', 'title' => 'Philippines → India visa: pilot closed, e-Visa applies',
         'status_label' => 'Pilot closed — reverify', 'status_tone' => 'info', 'sort_order' => 3,
         'facts' => "The free 30-day double-entry e-Tourist pilot ran Aug 2025 – Jul 2026\nThat pilot window has now closed; standard Indian e-Visa processing applies\nWe reverify visa rules against official MEA sources before every booking. This information is general — always confirm current requirements with the Embassy of India Manila / MEA before travel. Last verified: December 2026.",
         'source' => 'Indian MEA e-Visa program', 'verified' => 'November 2026'],
    ];

    /* ---------------- services (Travel Info Hub cards) ---------------- */
    $services = [
        ['icon' => 'passport', 'title' => 'Visa & Entry Requirements', 'sort_order' => 1,
         'body' => 'Living pillar guidance for both directions — not a blog post with a forgotten publish date.',
         'points' => "Indian passport holders with valid visas/residence permits for US, UK, Canada, Australia, Japan, Schengen or Singapore enter the Philippines visa-free for up to 14 days (DFA MC 2025-003)\nIndian travellers without one of those qualifying visas use the Philippines e-Visa process — we reverify both routes each month\nMandatory eTravel QR for the Philippines, registered ≤72 hrs before arrival; onward tickets, hotel vouchers and insurance checks at immigration"],
        ['icon' => 'plane', 'title' => 'Flights & Connectivity', 'sort_order' => 2,
         'body' => 'How the corridor actually flies — from the non-stop flagship leg to the island hops.',
         'points' => "Non-stop Delhi ⇄ Manila; Mumbai and southern cities via Asian hubs into CEB\nDomestic hops: MNL → Caticlan/Kalibo (Boracay), Lio (El Nido), USU (Coron)\nFerry sequencing Cebu → Bohol with peak-season seat blocks (Dec–Feb, Apr–May)"],
        ['icon' => 'wallet', 'title' => 'Cost & Budget Guides', 'sort_order' => 3,
         'body' => 'Transparent, sourced numbers — starting-from pricing on every package we publish.',
         'points' => "6–7 day ground packages from ₹78,000–₹95,000 per person on twin sharing\nPremium honeymoon circuits ₹1.35 lakh; Kerala wellness from ₹65,000\nInternational flights billed at actuals; INR or PHP settlement, dual quotes"],
        ['icon' => 'calendar', 'title' => 'Best Time to Visit', 'sort_order' => 4,
         'body' => 'Seasonality that changes itineraries, not just weather icons on a forecast.',
         'points' => "Dec–Apr dry season across the Philippine islands; Sinulog festival window in January\nEl Nido → Coron boat legs run rough Nov–Feb — we switch to the flight option\nKerala wellness season Sep–Mar; hill-station nights stay cool, pack layers"],
    ];

    /* ---------------- FAQs ---------------- */
    $faqs = [
        ['question' => 'Is the Philippines really visa-free for Indian passport holders?',
         'answer' => 'Yes — but with a qualifying condition. Under DFA Memorandum Circular 2025-003, Indian passport holders who hold a valid visa or residence permit for the United States, the United Kingdom, Canada, Australia, Japan, any Schengen state or Singapore can enter the Philippines visa-free for up to 14 days, with mandatory eTravel registration within 72 hours of arrival. Indian travellers without one of those qualifying visas use the Philippines e-Visa process. We reverify the live rule against the Philippine DFA before every booking. See the official DFA advisory at https://dfa.gov.ph/ for the current circular.'],
        ['question' => 'Is there a direct flight from India to the Philippines?',
         'answer' => 'Yes. Air India launched the first-ever non-stop Delhi–Manila service in October 2025. One-stop routings via Singapore, Bangkok or Kuala Lumpur remain useful for southern entries like Cebu. Our flights guide sequences the domestic hops (Caticlan, Lio, Busuanga) around your international leg.'],
        ['question' => 'Do Filipinos need a visa for India?',
         'answer' => 'A free 30-day double-entry e-Tourist visa for Filipino nationals ran as a pilot from Aug 2025 to Jul 2026. That pilot window has closed, so standard Indian e-Visa processing currently applies — we confirm the live rule with official MEA sources before booking.'],
        ['question' => 'How much does a 7-day Philippines trip from India cost?',
         'answer' => 'Our published ground packages run from ₹78,000 to ₹95,000 per person (6–7 days, twin sharing) covering stays, private transfers, guided days and listed meals. The premium honeymoon circuit is ₹1.35 lakh. International flights are quoted separately at actuals.'],
        ['question' => 'Can you handle vegetarian, Jain or Halal meal requirements?',
         'answer' => 'Yes — meal flags are written into our ops sheets and confirmed with hotels and guides 24 hours ahead on every itinerary. It’s a standard field in our ground-partner briefings, not a special request you have to fight for.'],
        ['question' => 'When is the best time to visit the Philippines from India?',
         'answer' => 'December to April is the dry season across the islands. The El Nido–Coron boat leg gets rough from November to February, so we recommend the flight option that season. Boracay works year-round with weather buffers built into transfers.'],
        ['question' => 'How do enquiries and support actually work?',
         'answer' => 'WhatsApp-first. You get replies inside working hours in the same thread from planning through your flight home, with a 24/7 ground line while travelling. Payments settle in INR (India-side) or PHP (Philippines-side).'],
        ['question' => 'What is your cancellation and refund policy?',
         'answer' => 'A planning and facilitation fee is non-refundable once work begins. For the ground package, the refund depends on supplier cancellation windows — typically high recovery 45+ days before departure, minimal under 15 days. See our Cancellation & Refund Policy page for the full schedule.'],
        ['question' => 'How do payments work?',
         'answer' => 'A deposit confirms your booking; the balance is due before departure. We accept UPI, bank transfer and cards (India-side) and can arrange GCash or local bank transfer for Philippine travellers. GST invoices are provided. This website does not process card payments directly.'],
        ['question' => 'Do I need travel insurance?',
         'answer' => 'Yes — we strongly recommend comprehensive travel insurance covering cancellation, medical and disruption. Insurance can recover costs that are non-refundable under supplier terms. We can suggest suitable providers.'],
        ['question' => 'Can I use my Indian cards and forex in the Philippines?',
         'answer' => 'International cards work at hotels and malls in major cities. For smaller places and islands, carry PHP cash. Forex cards and some INR-to-PHP exchange desks are available at Indian airports. GCash is widely used locally.'],
        ['question' => 'Should I get a Philippine eSIM?',
         'answer' => 'A local eSIM or SIM (Globe or Smart) is recommended for data outside hotel Wi-Fi. eTravel registration requires an internet connection on arrival, so have roaming or airport Wi-Fi ready.'],
        ['question' => 'What about typhoon season?',
         'answer' => 'The wet season runs roughly June to October, overlapping Indian peak holiday months. We build weather buffers into transfers, recommend travel insurance, and have rebooking contingency plans. December to April is the safest dry-season window.'],
        ['question' => 'Do you handle corporate and MICE travel?',
         'answer' => 'Yes — through a dedicated B2B funnel for IT/ITES companies with Manila–Clark operations: offsites and incentive trips, flight and hotel blocks, group eTravel and visa documentation, and a named account manager with response SLAs.'],
    ];

    /* ---------------- sample enquiries (admin demo) ---------------- */
    $sampleEnquiries = [
        ['name' => 'Meera Krishnan', 'email' => 'meera.k@example.com', 'phone' => '+91 98111 22334',
         'origin_city' => 'Bengaluru', 'destination' => 'Cebu & Bohol', 'travel_month' => 'March 2027',
         'travelers' => 2, 'trip_type' => 'LEISURE', 'status' => 'new',
         'message' => 'Hi! We are two adults planning the Cebu + Bohol loop around the second week of March. Vegetarian meals please — is whale-shark morning included or optional?'],
        ['name' => 'Anna Lopez', 'email' => 'anna.lopez@example.com', 'phone' => '+63 917 555 0132',
         'origin_city' => 'Manila', 'destination' => 'Kerala', 'travel_month' => 'October 2027',
         'travelers' => 4, 'trip_type' => 'WELLNESS', 'status' => 'new',
         'message' => 'My parents (both 60+) and I want the 7-day Kerala Ayurveda retreat. Please share physician details and a light-paced itinerary.'],
    ];

    return [
        'settings'        => $settings,
        'destinations'    => $destinations,
        'tours'           => $tours,
        'bulletin'        => $bulletin,
        'services'        => $services,
        'faqs'            => $faqs,
        'sampleEnquiries' => $sampleEnquiries,
    ];
}
