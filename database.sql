-- ============================================================
--  ARCHIPELAGO & CO. — Travel Specialist Website
--  MySQL database for phpMyAdmin import (Hostinger)
--  Generated: 2026-12-02 19:21:58
--  Admin login: admin / admin123  (login ke baad password change karein!)
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------- settings ----------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `skey` VARCHAR(100) NOT NULL,
  `svalue` TEXT NULL,
  PRIMARY KEY (`skey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`skey`, `svalue`) VALUES ('brand_name', 'Archipelago & Co.');
INSERT INTO `settings` (`skey`, `svalue`) VALUES ('brand_tagline', 'India ⇄ Philippines Travel Specialist');
INSERT INTO `settings` (`skey`, `svalue`) VALUES ('wa_number', '919876543210');
INSERT INTO `settings` (`skey`, `svalue`) VALUES ('phone_display', '+91 98765 43210');
INSERT INTO `settings` (`skey`, `svalue`) VALUES ('contact_email', 'hello@archipelagoandco.com');
INSERT INTO `settings` (`skey`, `svalue`) VALUES ('cities', 'New Delhi · Manila');
INSERT INTO `settings` (`skey`, `svalue`) VALUES ('desks_line', 'Desks in New Delhi · Manila · Mon–Sat, 9:30–19:00 IST · WhatsApp replies until 21:00 IST');
INSERT INTO `settings` (`skey`, `svalue`) VALUES ('hero_audio_default', 'on');
INSERT INTO `settings` (`skey`, `svalue`) VALUES ('footer_about', 'The boutique travel specialist for the India ⇄ Philippines corridor — leisure, honeymoon, wellness and corporate journeys, both directions.');
INSERT INTO `settings` (`skey`, `svalue`) VALUES ('footer_credit', 'IATA-accredited ticketing partners · DOT-accredited ground handlers · visa rules reverified monthly against DFA / MEA sources.');
INSERT INTO `settings` (`skey`, `svalue`) VALUES ('meta_title', 'India ⇄ Philippines Travel Specialist — Visa-Free Trips, Direct Delhi–Manila Flights');
INSERT INTO `settings` (`skey`, `svalue`) VALUES ('notify_email', '');

-- ---------------- admin_users ----------------
DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE `admin_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(100) DEFAULT '',
  `email` VARCHAR(150) DEFAULT '',
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admin_users` (`id`, `username`, `password`, `name`, `email`, `created_at`) VALUES (1, 'admin', '$2y$12$47hqKUO3HhQg0LnGUIwz4O19NQfWM7Xk/BFib.KYEiivA3RwzixGK', 'Admin', '', '2026-12-02 19:21:58');

-- ---------------- destinations ----------------
DROP TABLE IF EXISTS `destinations`;
CREATE TABLE `destinations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(150) NOT NULL,
  `country` VARCHAR(4) DEFAULT 'PH',
  `image` VARCHAR(255) DEFAULT '',
  `blurb` TEXT NULL,
  `tags` VARCHAR(255) DEFAULT '',
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_destination_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `destinations` (`name`, `slug`, `country`, `image`, `blurb`, `tags`, `sort_order`, `status`, `created_at`) VALUES ('Manila', 'manila', 'PH', 'assets/img/dest-manila.webp', 'The capital gateway — Spanish-era walls of Intramuros, Fort Santiago and Manila Bay sunsets, with Makati mall-hopping in between. Most India-side journeys stage here before the island hop.', 'Heritage, City breaks, Shopping', 1, 1, '2026-12-02 19:21:58');
INSERT INTO `destinations` (`name`, `slug`, `country`, `image`, `blurb`, `tags`, `sort_order`, `status`, `created_at`) VALUES ('Boracay', 'boracay', 'PH', 'assets/img/dest-boracay.webp', 'The four-kilometre White Beach arc, paraw sunset sails and island-hopping to Puka Shell and Crystal Cove. The classic beach add-on, one short flight from Manila.', 'Beaches, Island-hopping, Sunsets', 2, 1, '2026-12-02 19:21:58');
INSERT INTO `destinations` (`name`, `slug`, `country`, `image`, `blurb`, `tags`, `sort_order`, `status`, `created_at`) VALUES ('Palawan — El Nido & Coron', 'palawan-el-nido-coron', 'PH', 'assets/img/dest-palawan.webp', 'Big and Small Lagoons by kayak, Secret Beach’s low-tide passage and Kayangan — often called Asia’s cleanest lake. The signature nature-and-photography destination we sequence around tide charts.', 'Lagoons, Snorkeling, Photography', 3, 1, '2026-12-02 19:21:58');
INSERT INTO `destinations` (`name`, `slug`, `country`, `image`, `blurb`, `tags`, `sort_order`, `status`, `created_at`) VALUES ('Cebu & Bohol', 'cebu-bohol', 'PH', 'assets/img/dest-cebu-bohol.webp', 'Kawasan Falls canyoneering and Oslob’s whale sharks on Cebu; the Chocolate Hills, tarsiers and Loboc River cruises on Bohol — two islands joined by a two-hour fastcraft.', 'Adventure, Wildlife, Heritage', 4, 1, '2026-12-02 19:21:58');
INSERT INTO `destinations` (`name`, `slug`, `country`, `image`, `blurb`, `tags`, `sort_order`, `status`, `created_at`) VALUES ('Siargao', 'siargao', 'PH', 'assets/img/dest-siargao.webp', 'The surf island — Cloud 9’s breaks, island-hopping to Naked and Guyam, and palm-lined lagoon roads. Best as a slow-travel add-on for repeat Philippines visitors.', 'Surf, Slow travel, Islands', 5, 1, '2026-12-02 19:21:58');
INSERT INTO `destinations` (`name`, `slug`, `country`, `image`, `blurb`, `tags`, `sort_order`, `status`, `created_at`) VALUES ('Kerala Wellness & Ayurveda', 'kerala-wellness', 'IN', 'assets/img/dest-kerala.webp', 'Physician-led Ayurveda in Kumarakom, houseboat backwaters and Munnar’s tea hills — a genuine retreat circuit built for Filipino travelers on the India e-Tourist route.', 'Ayurveda, Backwaters, Wellness', 6, 1, '2026-12-02 19:21:58');
INSERT INTO `destinations` (`name`, `slug`, `country`, `image`, `blurb`, `tags`, `sort_order`, `status`, `created_at`) VALUES ('Golden Triangle', 'golden-triangle', 'IN', 'assets/img/dest-golden-triangle.webp', 'Delhi, Agra and Jaipur — the Mughal-and-Rajput classic timed around a Taj Mahal sunrise. Extendable with Varanasi for travelers adding a spiritual leg.', 'Heritage, Iconic India, 5–7 days', 7, 1, '2026-12-02 19:21:58');
INSERT INTO `destinations` (`name`, `slug`, `country`, `image`, `blurb`, `tags`, `sort_order`, `status`, `created_at`) VALUES ('Rishikesh & Spiritual Circuits', 'rishikesh', 'IN', 'assets/img/dest-rishikesh.webp', 'Ganga aarti at Triveni Ghat, riverside yoga ashrams and Himalayan foothill trails — India’s yoga capital, an easy extension out of Delhi.', 'Yoga, Spiritual, Himalayas', 8, 1, '2026-12-02 19:21:58');
INSERT INTO `destinations` (`name`, `slug`, `country`, `image`, `blurb`, `tags`, `sort_order`, `status`, `created_at`) VALUES ('Faith Circuits', 'faith-circuits', 'IN', 'assets/img/dest-faith.webp', 'Velankanni’s Basilica of Our Lady of Good Health and the St. Thomas sites across Chennai and Kerala — pilgrimage routes long familiar to Filipino Catholic travelers.', 'Pilgrimage, Heritage, South India', 9, 1, '2026-12-02 19:21:58');

-- ---------------- tours (signature itineraries) ----------------
DROP TABLE IF EXISTS `tours`;
CREATE TABLE `tours` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(200) NOT NULL,
  `nights` VARCHAR(30) DEFAULT '',
  `segment` VARCHAR(100) DEFAULT '',
  `direction` VARCHAR(40) DEFAULT 'India → Philippines',
  `best_for` TEXT NULL,
  `entry_req` TEXT NULL,
  `price_inr` INT UNSIGNED DEFAULT 0,
  `image` VARCHAR(255) DEFAULT '',
  `tagline` TEXT NULL,
  `highlights` TEXT NULL,
  `days` LONGTEXT NULL COMMENT 'JSON day-by-day ops sheet',
  `ops_notes` TEXT NULL,
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1,
  `featured` TINYINT DEFAULT 0,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tour_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tours` (`title`, `slug`, `nights`, `segment`, `direction`, `best_for`, `entry_req`, `price_inr`, `image`, `tagline`, `highlights`, `days`, `ops_notes`, `sort_order`, `status`, `featured`, `created_at`) VALUES ('Manila + Boracay Beach Escape', 'manila-boracay', '5N / 6D', 'B2C Leisure / Family', 'India → Philippines', 'First-time visitors, families and leisure travelers who want city + classic beach in one trip.', '14-day visa-free entry for Indian passport holders (DFA MC 2025-003) — eTravel registration mandatory within 72 hrs pre-arrival.', 78000, 'assets/img/itin-manila-boracay.webp', 'City heritage in Intramuros, then the classic White Beach arc — the perfect first-timers’ loop.', 'Intramuros heritage walk, Boracay island-hopping, White Beach sunset, Paraw sunset sailing', '[{"day":1,"timing":"Afternoon","activity":"Arrival at Ninoy Aquino Intl Airport (MNL). Meet & greet by local rep, private transfer to hotel, check-in. Welcome briefing + dinner.","route":"MNL Airport → Manila hotel","transport":"Private van, ~45–60 min (traffic dependent)","stay":"Manila hotel [confirm] (4-star, city center)","meals":"D"},{"day":2,"timing":"Full day","activity":"Manila city tour: Intramuros walled city, Fort Santiago, San Agustin Church, Rizal Park. Afternoon free for shopping (Greenbelt \\/ SM Mall of Asia).","route":"Manila city circuit","transport":"Private A\\/C vehicle with English-speaking guide","stay":"Manila hotel","meals":"B"},{"day":3,"timing":"Morning","activity":"Check-out, transfer to domestic terminal, flight MNL → Caticlan (Kalibo alt.), boat transfer to Boracay, resort check-in. Evening: sunset at White Beach.","route":"Manila → Caticlan → Boracay","transport":"Domestic flight ~1h10m + boat transfer ~15–20 min + van ~15 min","stay":"Boracay beachfront resort [confirm]","meals":"B, D"},{"day":4,"timing":"Full day","activity":"Boracay island-hopping: Puka Shell Beach, Crystal Cove, snorkeling stop. Optional add-on: parasailing \\/ helmet diving.","route":"Boracay island circuit (boat)","transport":"Outrigger boat, ~5–6 hrs incl. stops","stay":"Boracay beachfront resort","meals":"B, L"},{"day":5,"timing":"Free day","activity":"Leisure day at resort. Optional: spa treatment, sunset sailing (paraw boat), water sports at Station 1\\/2.","route":"At resort \\/ Boracay beach front","transport":"N\\/A — walking distance","stay":"Boracay beachfront resort","meals":"B"},{"day":6,"timing":"Morning","activity":"Check-out, boat transfer to Caticlan, flight Caticlan → Manila (or direct int’l connection if available), departure.","route":"Boracay → Caticlan → Manila \\/ onward","transport":"Boat ~15–20 min + domestic flight ~1h10m","stay":"—","meals":"B"}]', 'Confirm flight no. & landing time 48 hrs prior; carry printed eTravel QR + hotel voucher
Vegetarian / Jain meal flag to be confirmed with guide 24 hrs ahead
Boat transfer subject to weather/sea conditions — build 1-hr buffer before onward connections
Tide/weather-dependent sequencing — reconfirm route morning-of with boatman
Day 5 is the ideal day to schedule special requests (private dinner, anniversary set-up)
Recommend min. 3-hr buffer between Boracay boat departure and international flight', 1, 1, 0, '2026-12-02 19:21:58');
INSERT INTO `tours` (`title`, `slug`, `nights`, `segment`, `direction`, `best_for`, `entry_req`, `price_inr`, `image`, `tagline`, `highlights`, `days`, `ops_notes`, `sort_order`, `status`, `featured`, `created_at`) VALUES ('Cebu + Bohol Island Explorer', 'cebu-bohol', '6N / 7D', 'B2C Leisure / Adventure', 'India → Philippines', 'Adventure-leaning travelers and groups who want nature + culture + light adventure in one loop.', '14-day visa-free entry for Indian passport holders — eTravel registration mandatory.', 82000, 'assets/img/itin-cebu-bohol.webp', 'Canyoneering at Kawasan, whale-shark mornings and the Chocolate Hills — adrenaline and nature, one ferry apart.', 'Kawasan Falls canyoneering, Chocolate Hills viewpoint, Tarsier Sanctuary, Panglao beach day', '[{"day":1,"timing":"Afternoon","activity":"Arrival at Mactan-Cebu Intl Airport (CEB). Meet & greet, private transfer to hotel, check-in, welcome dinner.","route":"CEB Airport → Cebu City hotel","transport":"Private van, ~30–45 min","stay":"Cebu City hotel [confirm]","meals":"D"},{"day":2,"timing":"Full day","activity":"Cebu city & heritage tour: Magellan’s Cross, Basilica del Santo Niño, Taoist Temple, Sirao Flower Garden (Cebu’s “Little Amsterdam”).","route":"Cebu City circuit","transport":"Private A\\/C vehicle with guide","stay":"Cebu City hotel","meals":"B"},{"day":3,"timing":"Full day","activity":"Kawasan Falls canyoneering (moderate activity level) or Moalboal day trip; optional early-morning Oslob whale-shark encounter (extra cost, ethical-operator only).","route":"Cebu south circuit","transport":"Private van, ~2.5–3 hrs each way","stay":"Cebu City hotel","meals":"B, L"},{"day":4,"timing":"Morning","activity":"Check-out, ferry transfer Cebu → Tagbilaran (Bohol), check-in resort.","route":"Cebu → Bohol (ferry)","transport":"Fastcraft ferry, ~2 hrs","stay":"Bohol resort [confirm]","meals":"B"},{"day":5,"timing":"Full day","activity":"Bohol countryside tour: Chocolate Hills viewpoint, Tarsier Sanctuary (conservation-certified only), Loboc River lunch cruise, man-made mahogany forest.","route":"Bohol countryside circuit","transport":"Private van + river cruise boat","stay":"Bohol resort","meals":"B, L"},{"day":6,"timing":"Free day","activity":"Panglao Island beach day. Optional: Balicasag Island snorkeling\\/diving trip, dolphin watching (early morning).","route":"Panglao Island","transport":"Short transfer + boat for optional add-ons","stay":"Bohol resort","meals":"B"},{"day":7,"timing":"Morning","activity":"Check-out, ferry back to Cebu, transfer to airport, departure.","route":"Bohol → Cebu → CEB Airport","transport":"Fastcraft ferry ~2 hrs + van ~30 min","stay":"—","meals":"B"}]', 'Confirm flight & Indian-meal preference with hotel kitchen in advance
Basilica dress code applies — advise shoulders/knees covered
Day 3 is physically active — confirm fitness level of travelers in advance; life jackets provided
Book ferry seats in advance during peak season (Dec–Feb, Apr–May)
Tarsier viewing — silence / no-flash policy strictly enforced by sanctuary
Dolphin-watching tours depart ~6 AM — confirm night-before with resort concierge
Build min. 3-hr buffer between ferry arrival and flight departure', 2, 1, 0, '2026-12-02 19:21:58');
INSERT INTO `tours` (`title`, `slug`, `nights`, `segment`, `direction`, `best_for`, `entry_req`, `price_inr`, `image`, `tagline`, `highlights`, `days`, `ops_notes`, `sort_order`, `status`, `featured`, `created_at`) VALUES ('Palawan — El Nido + Coron Island Hopping', 'palawan-el-nido-coron', '6N / 7D', 'B2C Leisure / Island Hopping', 'India → Philippines', 'Nature and photography-focused travelers, repeat Philippines visitors, honeymoon-adjacent leisure.', '14-day visa-free entry for Indian passport holders — eTravel registration mandatory.', 95000, 'assets/img/itin-palawan.webp', 'Lagoons by kayak, hidden low-tide coves and Kayangan — often called Asia’s cleanest lake.', 'Big & Small Lagoon, Secret Beach cove, Kayangan Lake, Skeleton Wreck snorkeling', '[{"day":1,"timing":"Afternoon","activity":"Arrival at El Nido Airport (Lio) or Puerto Princesa (PPS) + road transfer. Check-in beach resort, welcome briefing.","route":"El Nido Airport → El Nido town","transport":"Direct if flying into Lio (~10 min); PPS route ~5 hrs by van (not recommended for short stays)","stay":"El Nido resort [confirm]","meals":"D"},{"day":2,"timing":"Full day","activity":"El Nido Island Hopping Tour A: Big Lagoon, Small Lagoon (kayak entry), Secret Lagoon, Shimizu Island snorkeling.","route":"El Nido island circuit (Tour A)","transport":"Outrigger boat, ~6 hrs incl. stops","stay":"El Nido resort","meals":"B, L"},{"day":3,"timing":"Full day","activity":"El Nido Island Hopping Tour C: Matinloc Shrine, Secret Beach (hidden cove), Talisay Beach, Helicopter Island.","route":"El Nido island circuit (Tour C)","transport":"Outrigger boat, ~6–7 hrs incl. stops","stay":"El Nido resort","meals":"B, L"},{"day":4,"timing":"Morning","activity":"Check-out, transfer El Nido → Coron (boat or via Busuanga airport flight), check-in.","route":"El Nido → Coron","transport":"Boat ~4–5 hrs (weather-dependent) OR flight via connecting hub — flight preferred for comfort","stay":"Coron resort [confirm]","meals":"B"},{"day":5,"timing":"Full day","activity":"Coron island tour: Kayangan Lake (voted cleanest lake in Asia), Twin Lagoon, Barracuda Lake, Skeleton Wreck snorkeling.","route":"Coron island circuit","transport":"Outrigger boat, ~7–8 hrs incl. stops","stay":"Coron resort","meals":"B, L"},{"day":6,"timing":"Free day","activity":"Leisure day \\/ optional Calauit Safari Park day trip (giraffes, zebras — unique to Palawan) or Coron town + hot springs visit.","route":"Coron area","transport":"Van transfer for optional add-ons","stay":"Coron resort","meals":"B"},{"day":7,"timing":"Morning","activity":"Check-out, transfer to Francisco B. Reyes Airport (USU, Busuanga), fly to Manila, connect onward, departure.","route":"Coron → Busuanga Airport → Manila \\/ onward","transport":"Van ~30 min + domestic flight ~1 hr","stay":"—","meals":"B"}]', 'Strongly prefer direct El Nido/Lio airport routing over Puerto Princesa for this itinerary
Small Lagoon entry timing is tide-dependent — confirm morning slot with boatman to avoid crowds
Secret Beach access is a narrow underwater / low-tide passage — sequence tour around tide charts
Boat route can be rough Nov–Feb — recommend the flight option for that season
Kayangan Lake has a steep entry climb — flag mobility needs in advance
Maquinit hot springs is a relaxing lower-activity option for the free day
Limited daily flight frequency from USU — book and reconfirm well ahead', 3, 1, 0, '2026-12-02 19:21:58');
INSERT INTO `tours` (`title`, `slug`, `nights`, `segment`, `direction`, `best_for`, `entry_req`, `price_inr`, `image`, `tagline`, `highlights`, `days`, `ops_notes`, `sort_order`, `status`, `featured`, `created_at`) VALUES ('Manila + Palawan Honeymoon Special', 'manila-palawan-honeymoon', '7N / 8D', 'Honeymoon / Premium', 'India → Philippines', 'Honeymooners and anniversary travelers who want a city-plus-island premium experience.', '14-day visa-free entry for Indian passport holders — eTravel registration mandatory.', 135000, 'assets/img/itin-honeymoon.webp', 'Private charters, a candlelit beach and premium resorts across Manila and El Nido.', 'Private boat charter, Sunset sailing dinner, Couple’s spa day, Nacpan twin beaches', '[{"day":1,"timing":"Afternoon","activity":"Arrival Manila (MNL), private transfer, check-in premium hotel, welcome amenities (flowers\\/cake) in room.","route":"MNL Airport → Manila hotel","transport":"Private premium sedan, ~45–60 min","stay":"Manila 5-star hotel [confirm]","meals":"D"},{"day":2,"timing":"Full day","activity":"Leisure morning in Manila (optional spa \\/ city tour); afternoon check-out, domestic flight to El Nido, resort check-in.","route":"Manila → El Nido","transport":"Domestic flight, ~1h15m","stay":"El Nido premium beach resort [confirm]","meals":"B, D"},{"day":3,"timing":"Full day","activity":"Private El Nido island-hopping charter (Big \\/ Small Lagoon, Secret Lagoon) — exclusive boat, not a shared tour.","route":"El Nido island circuit (private charter)","transport":"Private outrigger boat, ~6 hrs","stay":"El Nido resort","meals":"B, L"},{"day":4,"timing":"Free day","activity":"Couple’s spa day at resort. Optional: sunset kayaking, private beach picnic.","route":"At resort","transport":"N\\/A","stay":"El Nido resort","meals":"B"},{"day":5,"timing":"Evening","activity":"Sunset sailing cruise (private paraw boat) with onboard dinner service.","route":"El Nido coastal waters","transport":"Private sailboat, ~2–3 hrs","stay":"El Nido resort","meals":"B, D"},{"day":6,"timing":"Full day","activity":"Leisure \\/ free day — optional day trip to Nacpan Beach & Duli Beach (twin beaches, less crowded) or in-resort relaxation.","route":"Nacpan \\/ Duli Beach (optional)","transport":"Van transfer ~45 min each way","stay":"El Nido resort","meals":"B"},{"day":7,"timing":"Morning","activity":"Check-out, transfer to El Nido\\/Lio Airport, fly to Manila, evening at leisure \\/ optional last-minute shopping.","route":"El Nido → Manila","transport":"Domestic flight ~1h15m","stay":"Manila hotel [confirm]","meals":"B"},{"day":8,"timing":"Morning","activity":"Check-out, private transfer to MNL Airport, departure.","route":"Manila hotel → MNL Airport","transport":"Private van, ~45–60 min","stay":"—","meals":"B"}]', 'Confirm honeymoon amenities package with hotel 1 week ahead
Private candlelight dinner on beach — reserve minimum 48 hrs ahead with resort
Private charter recommended over shared tour for honeymoon privacy
Day 4 is ideal for surprise proposal / anniversary set-ups if requested
Sunset cruise is weather-dependent — keep an indoor private-dinner backup on standby
Day 6 works as a lower-key alternative to island-hopping for a rest day
Keep Day 7 as a buffer day in case of earlier weather-related delays
Build 3-hr buffer before international check-in', 4, 1, 0, '2026-12-02 19:21:58');
INSERT INTO `tours` (`title`, `slug`, `nights`, `segment`, `direction`, `best_for`, `entry_req`, `price_inr`, `image`, `tagline`, `highlights`, `days`, `ops_notes`, `sort_order`, `status`, `featured`, `created_at`) VALUES ('Kerala Ayurveda & Wellness Retreat', 'kerala-wellness', '6N / 7D', 'Wellness / Phase 3', 'Philippines → India', 'Filipino wellness travelers seeking authentic Ayurveda, yoga, and a backwater + hill-station combination.', 'Free 30-day double-entry e-Tourist visa for Filipino nationals (pilot window Aug 2025 – Jul 2026 — reverify with official Indian MEA sources before booking).', 65000, 'assets/img/itin-kerala.webp', 'Physician-led Ayurveda, houseboat backwaters and Munnar’s tea hills — built for Filipino travelers.', 'Ayurveda physician consult, Houseboat backwaters, Munnar tea country, Kathakali farewell evening', '[{"day":1,"timing":"Afternoon","activity":"Arrival Cochin Intl Airport (COK), transfer to Kumarakom\\/Alleppey backwater resort, check-in, Ayurveda physician consultation & body-type (dosha) assessment.","route":"COK Airport → Kumarakom \\/ Alleppey","transport":"Private A\\/C vehicle, ~1.5–2 hrs","stay":"Ayurveda resort [confirm]","meals":"D"},{"day":2,"timing":"Full day","activity":"Ayurveda treatment sessions begin (per physician plan); afternoon houseboat backwater cruise through Kerala’s canals.","route":"Kumarakom \\/ Alleppey backwaters","transport":"Traditional houseboat, ~4–5 hrs","stay":"Ayurveda resort","meals":"B, L, D (Ayurvedic diet)"},{"day":3,"timing":"Full day","activity":"Full-day Ayurveda therapy (Abhyanga \\/ Shirodhara per plan) + guided morning yoga & meditation session.","route":"At resort","transport":"N\\/A","stay":"Ayurveda resort","meals":"B, L, D"},{"day":4,"timing":"Morning","activity":"Check-out, transfer to Munnar hill station, en-route tea plantation visit, check-in.","route":"Kumarakom → Munnar","transport":"Private vehicle, ~4 hrs (scenic hill route)","stay":"Munnar resort [confirm]","meals":"B, D"},{"day":5,"timing":"Full day","activity":"Munnar wellness day: nature therapy walk, Ayurveda spa session, optional tea museum visit.","route":"Munnar","transport":"Short local transfers","stay":"Munnar resort","meals":"B, L, D"},{"day":6,"timing":"Morning","activity":"Transfer back to Kochi, Fort Kochi heritage walking tour (Chinese fishing nets, Dutch Palace, spice market), farewell dinner with Kathakali dance show.","route":"Munnar → Kochi","transport":"Private vehicle, ~4 hrs + walking tour","stay":"Kochi hotel [confirm]","meals":"B, D"},{"day":7,"timing":"Morning","activity":"Check-out, transfer to Cochin Intl Airport, departure with personalized post-retreat wellness plan handout.","route":"Kochi hotel → COK Airport","transport":"Private vehicle, ~45 min","stay":"—","meals":"B"}]', 'Physician consult determines the personalized treatment plan — schedule on arrival evening
Meals are a prescribed Ayurvedic diet — confirm dietary restrictions / allergies pre-arrival
Treatments require rest periods — keep the afternoon schedule light
Winding hill roads — advise against a heavy meal immediately before departure
Munnar is cooler climate — advise layered clothing
Kathakali show requires advance seat booking — reserve min. 48 hrs ahead
Provide a printed / digital take-home Ayurvedic routine as a retention touchpoint', 5, 1, 0, '2026-12-02 19:21:58');

-- ---------------- bulletin (news) ----------------
DROP TABLE IF EXISTS `bulletin`;
CREATE TABLE `bulletin` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kicker` VARCHAR(120) DEFAULT '',
  `title` VARCHAR(200) NOT NULL,
  `status_label` VARCHAR(60) DEFAULT '',
  `status_tone` VARCHAR(10) DEFAULT 'live',
  `facts` TEXT NULL,
  `source` VARCHAR(200) DEFAULT '',
  `verified` VARCHAR(60) DEFAULT '',
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `bulletin` (`kicker`, `title`, `status_label`, `status_tone`, `facts`, `source`, `verified`, `sort_order`, `status`, `created_at`) VALUES ('Policy check · India → Philippines', 'Is the Philippines really visa-free for Indians?', 'In effect', 'live', 'Indian passport holders get 14-day visa-free entry under DFA MC 2025-003
eTravel registration is mandatory within 72 hrs pre-arrival — carry the printed QR
Longer stays route through the Philippine e-visa process; passport validity 6+ months', 'Philippine Department of Foreign Affairs (DFA MC 2025-003)', 'November 2026', 1, 1, '2026-12-02 19:21:58');
INSERT INTO `bulletin` (`kicker`, `title`, `status_label`, `status_tone`, `facts`, `source`, `verified`, `sort_order`, `status`, `created_at`) VALUES ('Connectivity · Delhi → Manila', 'The first non-stop India–Philippines flight is flying', 'Flying since Oct 2025', 'live', 'Air India launched the first-ever non-stop Delhi–Manila service in October 2025
The non-stop leg removes the usual Singapore / Bangkok hub stop entirely
Southern routes still connect well via CEB (Cebu) with one-stop Asian hubs', 'Air India route announcements', 'November 2026', 2, 1, '2026-12-02 19:21:58');
INSERT INTO `bulletin` (`kicker`, `title`, `status_label`, `status_tone`, `facts`, `source`, `verified`, `sort_order`, `status`, `created_at`) VALUES ('Policy check · Philippines → India', 'Free 30-day e-Tourist visa for Filipino nationals', 'Pilot closed — reverify', 'info', 'The free 30-day double-entry e-Tourist pilot ran Aug 2025 – Jul 2026
That pilot window has now closed; standard Indian e-Visa processing applies
We reverify visa rules against official MEA sources before every booking', 'Indian MEA e-Visa program', 'November 2026', 3, 1, '2026-12-02 19:21:58');

-- ---------------- services (travel info hub) ----------------
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `icon` VARCHAR(30) DEFAULT 'passport',
  `title` VARCHAR(150) NOT NULL,
  `body` TEXT NULL,
  `points` TEXT NULL,
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` (`icon`, `title`, `body`, `points`, `sort_order`, `status`) VALUES ('passport', 'Visa & Entry Requirements', 'Living pillar guidance for both directions — not a blog post with a forgotten publish date.', 'eTravel QR for the Philippines, registered ≤72 hrs before arrival
Visa-free vs e-visa rules for Indian and Filipino passports, reverified each month
Onward tickets, hotel vouchers and travel insurance checks at immigration', 1, 1);
INSERT INTO `services` (`icon`, `title`, `body`, `points`, `sort_order`, `status`) VALUES ('plane', 'Flights & Connectivity', 'How the corridor actually flies — from the non-stop flagship leg to the island hops.', 'Non-stop Delhi ⇄ Manila; Mumbai and southern cities via Asian hubs into CEB
Domestic hops: MNL → Caticlan/Kalibo (Boracay), Lio (El Nido), USU (Coron)
Ferry sequencing Cebu → Bohol with peak-season seat blocks (Dec–Feb, Apr–May)', 2, 1);
INSERT INTO `services` (`icon`, `title`, `body`, `points`, `sort_order`, `status`) VALUES ('wallet', 'Cost & Budget Guides', 'Transparent, sourced numbers — starting-from pricing on every package we publish.', '6–7 day ground packages from ₹78,000–₹95,000 per person on twin sharing
Premium honeymoon circuits ₹1.35 lakh; Kerala wellness from ₹65,000
International flights billed at actuals; INR or PHP settlement, dual quotes', 3, 1);
INSERT INTO `services` (`icon`, `title`, `body`, `points`, `sort_order`, `status`) VALUES ('calendar', 'Best Time to Visit', 'Seasonality that changes itineraries, not just weather icons on a forecast.', 'Dec–Apr dry season across the Philippine islands; Sinulog festival window in January
El Nido → Coron boat legs run rough Nov–Feb — we switch to the flight option
Kerala wellness season Sep–Mar; hill-station nights stay cool, pack layers', 4, 1);

-- ---------------- faqs ----------------
DROP TABLE IF EXISTS `faqs`;
CREATE TABLE `faqs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` VARCHAR(255) NOT NULL,
  `answer` TEXT NULL,
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `faqs` (`question`, `answer`, `sort_order`, `status`) VALUES ('Is the Philippines really visa-free for Indian passport holders?', 'Yes. Indian passport holders get 14-day visa-free entry to the Philippines under DFA MC 2025-003, with mandatory eTravel registration within 72 hours of arrival. Longer stays route through the e-visa process. We reverify this against the Philippine DFA before every booking.', 1, 1);
INSERT INTO `faqs` (`question`, `answer`, `sort_order`, `status`) VALUES ('Is there a direct flight from India to the Philippines?', 'Yes. Air India launched the first-ever non-stop Delhi–Manila service in October 2025. One-stop routings via Singapore, Bangkok or Kuala Lumpur remain useful for southern entries like Cebu. Our flights guide sequences the domestic hops (Caticlan, Lio, Busuanga) around your international leg.', 2, 1);
INSERT INTO `faqs` (`question`, `answer`, `sort_order`, `status`) VALUES ('Do Filipinos need a visa for India?', 'A free 30-day double-entry e-Tourist visa for Filipino nationals ran as a pilot from Aug 2025 to Jul 2026. That pilot window has closed, so standard Indian e-Visa processing currently applies — we confirm the live rule with official MEA sources before booking.', 3, 1);
INSERT INTO `faqs` (`question`, `answer`, `sort_order`, `status`) VALUES ('How much does a 7-day Philippines trip from India cost?', 'Our published ground packages run from ₹78,000 to ₹95,000 per person (6–7 days, twin sharing) covering stays, private transfers, guided days and listed meals. The premium honeymoon circuit is ₹1.35 lakh. International flights are quoted separately at actuals.', 4, 1);
INSERT INTO `faqs` (`question`, `answer`, `sort_order`, `status`) VALUES ('Can you handle vegetarian, Jain or Halal meal requirements?', 'Yes — meal flags are written into our ops sheets and confirmed with hotels and guides 24 hours ahead on every itinerary. It’s a standard field in our ground-partner briefings, not a special request you have to fight for.', 5, 1);
INSERT INTO `faqs` (`question`, `answer`, `sort_order`, `status`) VALUES ('When is the best time to visit the Philippines from India?', 'December to April is the dry season across the islands. The El Nido–Coron boat leg gets rough from November to February, so we recommend the flight option that season. Boracay works year-round with weather buffers built into transfers.', 6, 1);
INSERT INTO `faqs` (`question`, `answer`, `sort_order`, `status`) VALUES ('How do enquiries and support actually work?', 'WhatsApp-first. You get replies inside working hours in the same thread from planning through your flight home, with a 24/7 ground line while travelling. Payments settle in INR (India-side) or PHP (Philippines-side).', 7, 1);
INSERT INTO `faqs` (`question`, `answer`, `sort_order`, `status`) VALUES ('Do you handle corporate and MICE travel?', 'Yes — through a dedicated B2B funnel for IT/ITES companies with Manila–Clark operations: offsites and incentive trips, flight and hotel blocks, group eTravel and visa documentation, and a named account manager with response SLAs.', 8, 1);

-- ---------------- enquiries (sab forms ki queries) ----------------
DROP TABLE IF EXISTS `enquiries`;
CREATE TABLE `enquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(200) NOT NULL,
  `phone` VARCHAR(30) DEFAULT '',
  `origin_city` VARCHAR(80) DEFAULT '',
  `destination` VARCHAR(80) DEFAULT '',
  `travel_month` VARCHAR(20) DEFAULT '',
  `travelers` INT DEFAULT NULL,
  `trip_type` VARCHAR(20) DEFAULT 'LEISURE',
  `message` TEXT NULL,
  `status` VARCHAR(20) DEFAULT 'new',
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `enquiries` (`name`, `email`, `phone`, `origin_city`, `destination`, `travel_month`, `travelers`, `trip_type`, `message`, `status`, `created_at`) VALUES ('Meera Krishnan', 'meera.k@example.com', '+91 98111 22334', 'Bengaluru', 'Cebu & Bohol', 'March 2027', 2, 'LEISURE', 'Hi! We are two adults planning the Cebu + Bohol loop around the second week of March. Vegetarian meals please — is whale-shark morning included or optional?', 'new', '2026-12-02 19:21:58');
INSERT INTO `enquiries` (`name`, `email`, `phone`, `origin_city`, `destination`, `travel_month`, `travelers`, `trip_type`, `message`, `status`, `created_at`) VALUES ('Anna Lopez', 'anna.lopez@example.com', '+63 917 555 0132', 'Manila', 'Kerala', 'October 2027', 4, 'WELLNESS', 'My parents (both 60+) and I want the 7-day Kerala Ayurveda retreat. Please share physician details and a light-paced itinerary.', 'new', '2026-12-02 19:21:58');

SET FOREIGN_KEY_CHECKS = 1;
-- ================= END — happy travels! =================
