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

-- ---------------- content_translations (FULL SITE translation hi/tl) ----------------
DROP TABLE IF EXISTS `content_translations`;
CREATE TABLE `content_translations` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `skey` VARCHAR(150) NOT NULL,
  `lang` VARCHAR(5) NOT NULL,
  `value` MEDIUMTEXT NOT NULL,
  `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_skey_lang` (`skey`, `lang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*__CONTENT_TRANSLATION_INSERTS__*/
-- Baked translations (Hindi + Filipino) for full-site language switching
-- lang: hi
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.1.blurb', 'hi', 'राजधानी गेटवे — इन्ट्रामुरोस के स्पेनिश-युग की दीवारें, फोर्ट सैंटियागो और मनीला बे सनसेट, बीच में मकाटी मॉल-हॉपिंग। अधिकांश भारतीय यात्राएं यहां द्वीर दौरे से पहले यहां ठहरती हैं।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.1.name', 'hi', 'मनीला') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.1.tags.0', 'hi', 'हेरिटेज') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.1.tags.1', 'hi', 'सिटी ब्रेक्स') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.1.tags.2', 'hi', 'शॉपिंग') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.2.blurb', 'hi', 'चार किलोमीटर लंबे वाइट बीच का चाप, पराव सनसेट सेल्स और पुका शेल और क्रिस्टल कोव तक द्वीर दौरा। क्लासिक बीच एड-ऑन, मनीला से एक छोटी उड़ान।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.2.name', 'hi', 'बोराके') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.2.tags.0', 'hi', 'बीचेस') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.2.tags.1', 'hi', 'द्वीर-दौरा') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.2.tags.2', 'hi', 'सनसेट्स') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.3.blurb', 'hi', 'कयाक से बड़े और छोटे लैगून, सीक्रेट बीच का लो-टाइड पासेज और कायांग — जिसे अक्सर एशिया की सबसे साफ झील कहा जाता है। हम टाइड चार्ट के आसपास अनुक्रमित करते हैं, जो हमारा विशिष्ट प्रकृति और फोटोग्राफी गंतव्य है।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.3.name', 'hi', 'पलावान — एल निडो और कोरोन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.3.tags.0', 'hi', 'लैगून्स') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.3.tags.1', 'hi', 'स्नोर्कलिंग') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.3.tags.2', 'hi', 'फोटोग्राफी') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.4.blurb', 'hi', 'सेबु पर कावासन फॉल्स कैनियनिंग और ओस्लोब के व्हेल शार्क; बोहोल पर चॉकलेट हिल्स, टार्शियर और लोबोक नदी क्रूज़ — दो द्वीप जिन्हें दो घंटे की फास्टक्राफ्ट द्वारा जोड़ा गया है।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.4.name', 'hi', 'सेबु और बोहोल') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.4.tags.0', 'hi', '冒险') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.4.tags.1', 'hi', '野生动物') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.4.tags.2', 'hi', '传统') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.5.blurb', 'hi', 'सर्फिंग द्वीप — क्लाउड 9 के ब्रेक्स, नेकेड और गुयाम तक द्वीप-हॉपिंग, और तालाब के किनारे के साथ रोड। फिलीपींस के दोबारा आने वाले यात्रियों के लिए धीमी यात्रा एड-ऑन के रूप में सबसे अच्छा।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.5.name', 'hi', 'सियार्गाओ') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.5.tags.0', 'hi', '冲浪') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.5.tags.1', 'hi', '慢旅行') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.5.tags.2', 'hi', '岛屿') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.6.blurb', 'hi', 'कुमारकोम में चिकित्सक-नेतृत्व वाला आयुर्वेद, हाउसबोट बैकवाटर और मुन्नार के चाय के पहाड़ — फिलीपीनो यात्रियों के लिए बनाया गया एक वास्तविक रिट्रीट सर्किट, जो भारत e-टूरिस्ट मार्ग पर है।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.6.name', 'hi', 'केरल वेलनेस और आयुर्वेद') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.6.tags.0', 'hi', '阿育吠陀') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.6.tags.1', 'hi', 'बैकवाटर्स') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.6.tags.2', 'hi', '健康') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.7.blurb', 'hi', 'दिल्ली, आगरा और जयपुर — ताज महल के सूर्योदय के आसपास टाइम किया गया मुगल-और-राजपुत क्लासिक। वाराणसी के साथ विस्तारण यात्रियों द्वारा एक आध्यात्मिक लेग जोड़ने के लिए।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.7.name', 'hi', 'गोल्डन ट्रायंगल') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.7.tags.0', 'hi', '传统') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.7.tags.1', 'hi', '标志性印度') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.7.tags.2', 'hi', '5-7天') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.8.blurb', 'hi', 'त्रिवेणी घाट पर गंगा आरती, नदी किनारे के योग आश्रम और हिमालय की पहाड़ियों के फुटट्रेल — भारत का योग राजधानी, दिल्ली से एक आसान विस्तार।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.8.name', 'hi', 'रिशिकेश और आध्यात्मिक सर्किट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.8.tags.0', 'hi', '瑜伽') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.8.tags.1', 'hi', '精神') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.8.tags.2', 'hi', '喜马拉雅') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.9.blurb', 'hi', 'वेलांकन्नी की गुड हेल्थ ऑफ अवर लेडी बेसिलिका और चेन्नई और केरल में सेंट थॉमस साइट्स — फिलीपीनो कैथोलिक यात्रियों के लिए लंबे समय से परिचित तीर्थयात्रा मार्ग।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.9.name', 'hi', 'विश्वास सर्किट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.9.tags.0', 'hi', '朝圣') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.9.tags.1', 'hi', '传统') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.9.tags.2', 'hi', 'दक्षिण भारत') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.1.answer', 'hi', 'हाँ। भारतीय पासपोर्ट धारकों को फिलीपीन्स में 14 दिवसीय वीजा-मुक्त प्रवेश DFA MC 2025-003 के तहत मिलता है, आगमन के 72 घंटे के भीतर eTravel पंजीकरक अनिवार्य है। लंबे ठहराव e-वीजा प्रक्रिया के माध्यम से रूट करते हैं। हम हर बुकिंग से पहले फिलीपीन्स डीएफए के खिलाफ इसे फिर से सत्यापित करते हैं।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.1.question', 'hi', 'क्या फिलीपीन्स भारतीय पासपोर्ट धारकों के लिए वास्तव में वीजा-मुक्त है?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.2.answer', 'hi', 'हाँ। एयर इंडिया ने अक्टूबर 2025 में पहली बार दिल्ली-मनीला सेवा शुरू की। सिंगापुर, बैंकॉक या कुआलालंपुर के माध्यम से एक-स्टॉप रूटिंग सीबू जैसे दक्षिणी प्रवेश के लिए अभी भी उपयोगी हैं। हमारे फ्लाइट्स गाइड अंतरराष्ट्रीय लेग के आसपास घरेलू हॉप्स (कैटिकलान, लियो, बुसुआंगा) को सीक्वेंस करता है।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.2.question', 'hi', 'क्या भारत से फिलीपीन्स के लिए सीधा फ्लाइट है?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.3.answer', 'hi', 'फिलिपिनो नागरिकों के लिए एक मुफ्त 30-दिवसीय डबल-एंट्री ई-टूरिस्ट वीजा अगस्त 2025 से जुलाई 2026 तक पायलट के रूप में चला। उस पायलट विंडो बंद हो गया है, इसलिए वर्तमान में मानक भारतीय ई-वीजा प्रक्रिया लागू होती है — हम बुकिंग से पहले आधिकारिक एमईए स्रोतों के साथ लाइव नियम की पुष्टि करते हैं।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.3.question', 'hi', 'क्या फिलिपिनो भारत के लिए वीजा की आवश्यकता है?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.4.answer', 'hi', 'हमारे प्रकाशित ग्राउंड पैकेज व्यक्ति के लिए ₹78,000 से ₹95,000 (6–7 दिन, जुड़वां शेयरिंग) चलते हैं, जो ठहरने, निजी ट्रांसफर, गाइड किए गए दिनों और सूचीबद्ध भोजन को कवर करते हैं। प्रीमियम हनीमून सर्किट ₹1.35 लाख है। अंतरराष्ट्रीय फ्लाइट्स अलग से वास्तविक लागत पर क्वोट की जाती हैं।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.4.question', 'hi', 'भारत से फिलीपीन्स की 7 दिवसीय यात्रा कितनी कीमत की होती है?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.5.answer', 'hi', 'हाँ — भोजन की व्यवस्था हमारी ऑप्स शीट में लिखी जाती है और हर योजना पर होटलों और गाइड्स से 24 घंटे पहले पुष्टि कर ली जाती है। यह हमारी ग्राउंड-पार्टनर ब्रीफिंग में एक मानक फील्ड है, न कि आपको लड़ना पड़ने वाला एक विशेष अनुरोध।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.5.question', 'hi', 'क्या आप शाकाहारी, जैन या हलाल भोजन की आवश्यकताओं को पूरा कर सकते हैं?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.6.answer', 'hi', 'दिसंबर से अप्रैल तक द्वीपों पर सूखा मौसम रहता है। नवंबर से फरवरी तक एल निडो-कोरन बोट यात्रा झझट वाली हो सकती है, इसलिए हम उस सीजन में फ्लाइट विकल्प की सलाह देते हैं। बोराके का मौसम वर्ष भर अच्छा रहता है, और ट्रांसफर में मौसमी बफर शामिल होते हैं।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.6.question', 'hi', 'भारत से फिलीपींस का सबसे अच्छा समय कब होता है?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.7.answer', 'hi', 'व्हाट्सएप्स-पहल। फ्लाइट तक आपके योजना बनाने से लेकर घर लौटने तक काम के घंटों के भीतर ही एक ही थ्रेड में जवाब मिलता है, और यात्रा के दौरान 24/7 ग्राउंड लाइन भी उपलब्ध रहती है। भुगतान INR (भारत पक्ष) या PHP (फिलीपींस पक्ष) में होता है।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.7.question', 'hi', 'क्वेरी और सपोर्ट वास्तव में कैसे काम करता है?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.8.answer', 'hi', 'हाँ — मनीला-क्लार्क ऑपरेशन वाले IT/ITES कंपनियों के लिए एक डिडिकेटेड B2B फनल के माध्यम से: ऑफसाइट्स और इन्सेंटिव ट्रिप्स, फ्लाइट और होटल ब्लॉक, ग्रुप eTravel और वीजा डॉक्यूमेंटेशन, और नामांकित अकाउंट मैनेजर के साथ प्रतिक्रिया SLA।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.8.question', 'hi', 'क्या आप कॉर्पोरेट और MICE यात्रा का प्रबंधन करते हैं?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.1.facts.0', 'hi', 'भारतीय पासपोर्ट धारक DFA MC 2025-003 के तहत 14 दिवसीय वीजा-मुक्त प्रवेश पाते हैं') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.1.facts.1', 'hi', 'आगमन से 72 घंटे पहले eरेजिस्ट्रेशन अनिवार्य है — प्रिंटेड QR के साथ रखें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.1.facts.2', 'hi', 'लंबे ठहराव के लिए फिलीपीनी e-वीजा प्रक्रिया का मार्ग; पासपोर्ट वैधता 6+ महीने') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.1.kicker', 'hi', 'नीति जांच · भारत → फिलीपींस') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.1.title', 'hi', 'क्या फिलीपींस भारतीयों के लिए वास्तव में वीजा-मुक्त है?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.2.facts.0', 'hi', 'अक्टूबर 2025 में एयर इंडिया ने दिल्ली-मनीला सेवा शुरू की') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.2.facts.1', 'hi', 'यह नॉन-स्टॉप फ्लाइट सिंगापोर / बैंकॉक हब स्टॉप पूरी तरह हटा देती है') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.2.facts.2', 'hi', 'दक्षिणी मार्ग CEB (सेबू) के माध्यम से अभी भी एक-स्टॉप एशियाई हब्स से अच्छी तरह जुड़ते हैं') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.2.kicker', 'hi', 'कनेक्टिविटी · दिल्ली → मनीला') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.2.title', 'hi', 'पहला नॉन-स्टॉप भारत-फिलीपींस फ्लाइट उड़ रहा है') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.3.facts.0', 'hi', 'मुफ्त 30 दिवसीय डबल-एंट्री e-टूरिस्ट पायलट अगस्त 2025 – जुलाई 2026 तक चला') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.3.facts.1', 'hi', 'वह पायलट विंडो अब बंद हो गया है; मानक भारतीय e-वीजा प्रक्रिया लागू होती है') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.3.facts.2', 'hi', 'हर बुकिंग से पहले हम वीजा नियमों की आधिकारिक MEA स्रोतों के खिलाफ फिर से जांच करते हैं') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.3.kicker', 'hi', 'नीति जांच · फिलीपींस → भारत') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.3.title', 'hi', 'फिलीपीन नागरिकों के लिए मुफ्त 30 दिवसीय e-टूरिस्ट वीजा') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('setting.brand_tagline', 'hi', 'भारत ⇄ फिलीपींस यात्रा विशेषज्ञ') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('setting.cities', 'hi', 'नई दिल्ली · मनीला') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('setting.desks_line', 'hi', 'नई दिल्ली · मनीला में डेस्क्स · सोम-शनि, 9:30–19:00 IST · व्हाट्सएप जवाब 21:00 IST तक') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('setting.footer_about', 'hi', 'भारत ⇄ फिलीपींस कॉरिडोर के लिए बुटीक यात्रा विशेषज्ञ — लेजर, हनीमून, वेलनेस और कॉर्पोरेट यात्राएं, दोनों दिशाओं में।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('setting.footer_credit', 'hi', 'IATA-प्रमाणित टिकटिंग पार्टनर · DOT-प्रमाणित ग्राउंड हैंडलर · वीजा नियमों की DFA / MEA स्रोतों के खिलाफ मासिक रूप से फिर से जांच।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('setting.meta_title', 'hi', 'भारत ⇄ फिलीपींस यात्रा विशेषज्ञ — वीजा-मुक्त यात्राएं, सीधी दिल्ली-मनीला फ्लाइट्स') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.1.body', 'hi', 'दोनों दिशाओं के लिए लिविंग पिलर मार्गदर्शन — एक ब्लॉग पोस्ट नहीं जिसका प्रकाशन तिथि भूल गए हैं।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.1.points.0', 'hi', 'फिलीपीन्स के लिए eTravel QR, आगमन से 72 घंटे पहले पंजीकृत') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.1.points.1', 'hi', 'भारतीय और फिलिपिनो पासपोर्ट के लिए वीजा-मुक्त बनाम e-वीजा नियम, हर महीने फिर से सत्यापित') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.1.points.2', 'hi', 'इमिग्रेशन पर आगे के टिकट, होटल वाउचर और यात्रा बीमा जांच') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.1.title', 'hi', 'वीजा और प्रवेश आवश्यकताएं') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.2.body', 'hi', 'कॉरिडोर वास्तव में कैसे उड़ता है — नॉन-स्टॉप ध्वजांक लेग से लेकर द्वीप की कूद तक।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.2.points.0', 'hi', 'दिल्ली ⇄ मनीला के लिए नॉन-स्टॉप; मुंबई और दक्षिणी शहरों से एशियाई हब्स के माध्यम से CEB में') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.2.points.1', 'hi', 'डोमेस्टिक हॉप्स: MNL → कैटिकलान/कालिबो (बोराके), लियो (एल निडो), USU (कोरोन)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.2.points.2', 'hi', 'सीबू → बोहोल फेरी सीक्वेंसिंग, चोटी के मौसम में सीट ब्लॉक (दिसम्बर–फरवरी, अप्रैल–मई)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.2.title', 'hi', 'फ्लाइट्स और कनेक्टिविटी') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.3.body', 'hi', 'पारदर्शी, स्रोत-आधारित संख्याएं — हर पैकेज पर प्रकाशित होने वाली शुरुआती कीमतें।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.3.points.0', 'hi', 'जुड़वां शेयरिंग पर व्यक्ति के लिए 6–7 दिवसीय ग्राउंड पैकेज ₹78,000–₹95,000 से') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.3.points.1', 'hi', 'प्रीमियम हनीमून सर्किट ₹1.35 लाख; केरल वेलनेस ₹65,000 से') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.3.points.2', 'hi', 'अंतरराष्ट्रीय फ्लाइट्स वास्तविक लागत पर बिल की जाती हैं; INR या PHP निपटान, ड्युल कोट्स') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.3.title', 'hi', 'लागत और बजट गाइड') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.4.body', 'hi', 'सीज़ोनैलिटी जो यात्रा-योजनाओं को बदलती है, न कि मौसम के पूर्वानुमान पर मौसम के आइकन।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.4.points.0', 'hi', 'फिलीपीन्स द्वीपों में दिसम्बर–अप्रैल सूखा मौसम; जनवरी में सिनुलोग त्योहार का विंडो') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.4.points.1', 'hi', 'एल निडो → कोरोन बोट लेग रफ नवम्बर–फरवरी चलते हैं — हम फ्लाइट विकल्प पर स्विच करते हैं') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.4.points.2', 'hi', 'केरल वेलनेस सीजन सितम्बर–मार्च; हिल-स्टेशन की रातें ठंडी रहती हैं, लेयर पैक करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.4.title', 'hi', 'यात्रा करने का सबसे अच्छा समय') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.best_for', 'hi', 'पहली बार आने वाले, परिवार और आराम से यात्रा करने वाले जो एक यात्रा में शहर + क्लासिक बीच चाहते हैं।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.0.activity', 'hi', 'निनॉय अक्विनो इंटरनेशनल एयरपोर्ट (MNL) पर आगमन। स्थानीय प्रतिनिधि द्वारा मिलना और स्वागत, निजी ट्रांसफर से होटल, चेक-इन। स्वागत ब्रीफिंग + रात्रिभोज।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.0.route', 'hi', 'MNL एयरपोर्ट → मनीला होटल') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.0.stay', 'hi', 'मनीला होटल [पुष्टि] (4-स्टार, शहर का केंद्र)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.0.timing', 'hi', 'दोपहर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.0.transport', 'hi', 'निजी वैन, ~45–60 मिनट (ट्रैफिक पर निर्भर)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.1.activity', 'hi', 'मनीला शहर दौरा: इन्ट्रामुरोस वाल्ड सिटी, फोर्ट सैंटियागो, सैन अगुस्टिन चर्च, रिज़ाल पार्क। दोपहर शॉपिंग के लिए फ्री (ग्रीनबेल्ट / SM मॉल ऑफ एशिया)।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.1.route', 'hi', 'मनीला शहर सर्किट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.1.stay', 'hi', 'मनीला होटल') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.1.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.1.transport', 'hi', 'अंग्रेजी बोलने वाले गाइड के साथ निजी ए/सी वाहन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.2.activity', 'hi', 'चेक-आउट, डोमेस्टिक टर्मिनल में ट्रांसफर, फ्लाइट MNL → कैटिक्लैन (कालीबो वैकल्पिक), बोराके के लिए बोट ट्रांसफर, रिसॉर्ट चेक-इन। शाम: वाइट बीच पर सनसेट।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.2.route', 'hi', 'मनीला → कैटिक्लैन → बोराके') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.2.stay', 'hi', 'बोराके बीचफ्रंट रिसॉर्ट [पुष्टि]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.2.timing', 'hi', 'सुबह') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.2.transport', 'hi', 'डोमेस्टिक फ्लाइट ~1h10m + बोट ट्रांसफर ~15–20 मिनट + वैन ~15 मिनट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.3.activity', 'hi', 'बोराके आइलैंड-हॉपिंग: पुका शेल बीच, क्रिस्टल कोव, स्नोर्कलिंग स्टॉप। वैकल्पिक एड-ऑन: पैरासेलिंग / हेलमेट डाइविंग।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.3.route', 'hi', 'बोराके आइलैंड सर्किट (नाव)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.3.stay', 'hi', 'बोराके बीचफ्रंट रिसॉर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.3.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.3.transport', 'hi', 'आउट्रिगर नाव, ~5–6 घंटे (स्टॉप समेत)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.4.activity', 'hi', 'रिसॉर्ट में आराम करने का दिन। वैकल्पिक: स्पा ट्रीटमेंट, सूर्यास्त सेलिंग (पराव नाव), स्टेशन 1/2 में वॉटर स्पोर्ट्स।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.4.route', 'hi', 'रिसॉर्ट / बोराके बीच फ्रंट में') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.4.stay', 'hi', 'बोराके बीचफ्रंट रिसॉर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.4.timing', 'hi', 'फ्री दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.4.transport', 'hi', 'N/A — पैदल चलने की दूरी') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.5.activity', 'hi', 'चेक-आउट, कैटिक्लान तक नाव से ट्रांसफर, कैटिक्लान → मनीला फ्लाइट (यदि उपलब्ध हो तो सीधी इंटरनेशनल कनेक्शन), रवाना।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.5.route', 'hi', 'बोराके → कैटिक्लान → मनीला / आगे') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.5.stay', 'hi', '—') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.5.timing', 'hi', 'सुबह') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.5.transport', 'hi', 'नाव ~15–20 मिनट + डोमेस्टिक फ्लाइट ~1h10m') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.entry_req', 'hi', 'भारतीय पासपोर्ट धारकों के लिए 14 दिन का वीज़ा-मुक्त प्रवेश (DFA MC 2025-003) — आगमन से 72 घंटे पहले eTravel पंजीकरन अनिवार्य है।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.highlights.0', 'hi', 'इन्ट्रामुरोस हेरिटेज वॉक') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.highlights.1', 'hi', 'बोराके आइलैंड-हॉपिंग') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.highlights.2', 'hi', 'वाइट बीच सनसेट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.highlights.3', 'hi', 'पराव सनसेट सेलिंग') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.ops_notes.0', 'hi', '48 घंटे पहले फ्लाइट नंबर और लैंडिंग समय की पुष्टि करें; प्रिंटेड eTravel QR + होटल वाउचर ले जाएं') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.ops_notes.1', 'hi', 'शाकाहारी / जैन भोजन को गाइड से 24 घंटे पहले पुष्टि करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.ops_notes.2', 'hi', 'बोट ट्रांसफर मौसम/समुद्र की स्थिति पर निर्भर करता है — आगे कनेक्शन से पहले 1 घंटे का बफर रखें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.ops_notes.3', 'hi', 'टाइड/मौसम-निर्भर क्रम — नाविक से सुबह की रूट की पुष्टि करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.ops_notes.4', 'hi', 'दिन 5 विशेष अनुरोध (निजी रात्रिभोज, विवाह वार्षिकोत्सव व्यवस्था) के लिए आदर्श दिन है') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.ops_notes.5', 'hi', 'बोराके बोट डिपार्चर और अंतरराष्ट्रीय फ्लाइट के बीच कम से कम 3 घंटे का बफर अनुशंसित है') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.segment', 'hi', 'B2C लेज़र / परिवार') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.tagline', 'hi', 'इन्ट्रामुरोस में शहर का विरासत, फिर क्लासिक वाइट बीच का आर्क — आदर्श पहली बार आने वालों का लूप।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.title', 'hi', 'मनीला + बोराके बीच एस्केप') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.best_for', 'hi', 'एडवेंचर-प्रेमी यात्री और समूह जो एक लूप में प्रकृति + संस्कृति + हल्के एडवेंचर चाहते हैं।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.0.activity', 'hi', 'मक्तान-सेबु इंटरनेशनल हवाई अड्डे (CEB) पर आगमन। मिलन-अभिवादन, होटल तक निजी ट्रांसफर, चेक-इन, स्वागत रात्रिभोज।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.0.route', 'hi', 'CEB हवाई अड्डा → सेबु सिटी होटल') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.0.stay', 'hi', 'सेबु सिटी होटल [पुष्टि]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.0.timing', 'hi', 'दोपहर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.0.transport', 'hi', 'निजी वैन, ~30–45 मिनट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.1.activity', 'hi', 'सेबु सिटी और हेरिटेज टूर: मैगेलन्स क्रॉस, बेसिलिका डेल सांतो निनो, ताओ मंदिर, सिराओ फ्लावर गार्डन (सेबु का ''लिटल अम्स्टरडम'')।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.1.route', 'hi', 'सेबु सिटी सर्किट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.1.stay', 'hi', 'सेबु सिटी होटल') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.1.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.1.transport', 'hi', 'गाइड के साथ निजी ए/सी वाहन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.2.activity', 'hi', 'कावासन फॉल्स कैनियोनियरिंग (मध्यम गतिविधि स्तर) या मोअलबोल डे ट्रिप; वैकल्पिक सुबह-उदय ओस्लॉब में व्हेल-शार्क अनुभव (अतिरिक्त लागत, केवल नैतिक-संचालक)।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.2.route', 'hi', 'सेबु दक्षिण सर्किट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.2.stay', 'hi', 'सेबु सिटी होटल') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.2.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.2.transport', 'hi', 'निजी वैन, ~2.5–3 घंटे प्रति दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.3.activity', 'hi', 'चेक-आउट, फेरी ट्रांसफर सेबु → टैगबिलरान (बोहोल), रिसॉर्ट में चेक-इन।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.3.route', 'hi', 'सेबु → बोहोल (फेरी)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.3.stay', 'hi', 'बोहोल रिसॉर्ट [पुष्टि]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.3.timing', 'hi', 'सुबह') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.3.transport', 'hi', 'फास्टक्राफ्ट फेरी, ~2 घंटे') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.4.activity', 'hi', 'बोहोल काउंट्रासाइड टूर: चॉकलेट हिल्स व्यूपॉइंट, टार्सियर सैंक्चुअरी (केवल संरक्षण-प्रमाणित), लोबोक नदी लंच क्रूज, कृत्रिम महोगनी वन।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.4.route', 'hi', 'बोहोल काउंट्रासाइड सर्किट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.4.stay', 'hi', 'बोहोल रिसॉर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.4.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.4.transport', 'hi', 'निजी वैन + नदी क्रूज नाव') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.5.activity', 'hi', 'पैंगलाओ द्वीप समुद्र तट दिन। वैकल्पिक: बालिकासाग द्वीप स्नॉर्कलिंग/डाइविंग ट्रिप, डॉल्फिन देखना (सुबह-उदय)।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.5.route', 'hi', 'पैंगलाओ द्वीप') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.5.stay', 'hi', 'बोहोल रिसॉर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.5.timing', 'hi', 'फ्री दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.5.transport', 'hi', 'छोटा ट्रांसफर + वैकल्पिक एड-ऑन के लिए नाव') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.6.activity', 'hi', 'चेक-आउट, सेबू वापस फेरी, एयरपोर्ट तक ट्रांसफर, निकास।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.6.route', 'hi', 'बोहोल → सेबू → CEB एयरपोर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.6.stay', 'hi', '—') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.6.timing', 'hi', 'सुबह') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.6.transport', 'hi', 'Fastcraft फेरी ~2 घंटे + वैन ~30 मिनट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.entry_req', 'hi', 'भारतीय पासपोर्ट धारकों के लिए 14-दिवसीय वीजा-मुक्त प्रवेश — eTravel पंजीकरन अनिवार्य है।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.highlights.0', 'hi', 'कावासन फॉल्स कैनियोनियरिंग') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.highlights.1', 'hi', 'चॉकलेट हिल्स व्यूपॉइंट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.highlights.2', 'hi', 'टार्सियर सैंक्चुअरी') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.highlights.3', 'hi', 'पैंगलाओ बीच दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.0', 'hi', 'फ्लाइट और भारतीय भोजन की प्राथमिकता की पुष्टि होटल की किचन से बाद में करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.1', 'hi', 'बेसिलिका ड्रेस कोड लागू है — कंधे और घुटने ढके होने की सलाह दें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.2', 'hi', 'दिन 3 शारीरिक रूप से सक्रिय है — यात्रियों की फिटनेस स्तर की पुष्टि बाद में करें; लाइव जैकेट उपलब्ध हैं') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.3', 'hi', 'चरम मौसम (दिसंबर-फरवरी, अप्रैल-मई) के दौरान फेरी सीटें बाद में बुक करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.4', 'hi', 'टार्सियर दर्शन — सैंक्चुअरी द्वारा शांति / नो-फ्लैश नीति का कड़ाई से पालन किया जाता है') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.5', 'hi', 'डॉल्फिन-वॉचिंग टूर्स ~6 AM निकलते हैं — रिसॉर्ट कॉन्सियर्ज से रात भर बाद में पुष्टि करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.6', 'hi', 'फेरी आने और फ्लाइट रवाना होने के बीच कम से कम 3 घंटे का अंतर रखें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.segment', 'hi', 'B2C लेजर / एडवेंचर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.tagline', 'hi', 'कावासन में कैनियोनियरिंग, व्हेल-शार्क की सुबह और चॉकलेट हिल्स — एड्रेनालिन और प्रकृति, एक फेरी से एक दूर।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.title', 'hi', 'सेबू + बोहोल आइलैंड एक्सप्लोरर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.best_for', 'hi', 'प्रकृति और फोटोग्राफी पर ध्यान केंद्रित यात्री, फिलीपींस के दोबारा आने वाले यात्री, तोहफे यात्रा।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.0.activity', 'hi', 'एल निडो एयरपोर्ट (लियो) या पुएर्टो प्रिंसेसा (PPS) पर आगमन + सड़क ट्रांसफर। बीच रिसॉर्ट में चेक-इन, स्वागत ब्रीफिंग।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.0.route', 'hi', 'एल निडो एयरपोर्ट → एल निडो शहर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.0.stay', 'hi', 'एल निडो रिसॉर्ट [पुष्टि करें]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.0.timing', 'hi', 'दोपहर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.0.transport', 'hi', 'यदि सीधे लियो में उड़ान भरते हैं तो सीधे (~10 मिनट); PPS रूट ~5 घंटे वैन से (छोटे ठहरने के लिए अनुशंसित नहीं)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.1.activity', 'hi', 'एल निडो आइलैंड हॉपिंग टूर A: बिग लैगून, स्मॉल लैगून (कयाक प्रवेश), सीक्रेट लैगून, शिमिजू आइलैंड स्नॉर्कलिंग।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.1.route', 'hi', 'एल निडो आइलैंड सर्किट (टूर A)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.1.stay', 'hi', 'एल निडो रिसॉर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.1.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.1.transport', 'hi', 'आउट्रिगर बोट, ~6 घंटे (शामिल हैं रुकने के समय)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.2.activity', 'hi', 'एल निडो आइलैंड हॉपिंग टूर सी: मैटिनलॉक श्राइन, सीक्रेट बीच (छिपा हुआ कोव), टैलिसे बीच, हेलीकॉप्टर आइलैंड।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.2.route', 'hi', 'एल निडो आइलैंड सर्किट (टूर सी)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.2.stay', 'hi', 'एल निडो रिसॉर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.2.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.2.transport', 'hi', 'आउट्रिगर बोट, ~6–7 घंटे (शामिल हैं रुकने के समय)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.3.activity', 'hi', 'चेक-आउट, एल निडो → कोरोन (बोट या बुसुआंगा एयरपोर्ट फ्लाइट के जरिए), चेक-इन।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.3.route', 'hi', 'एल निडो → कोरोन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.3.stay', 'hi', 'कोरोन रिसॉर्ट [पुष्टि करें]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.3.timing', 'hi', 'सुबह') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.3.transport', 'hi', 'बोट ~4–5 घंटे (मौसम पर निर्भर) या कनेक्टिंग हब के जरिए फ्लाइट — आराम के लिए फ्लाइट पसंदीदा') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.4.activity', 'hi', 'कोरोन आइलैंड टूर: कायांगन लेक (एशिया का सबसे साफ लेक चुना गया), ट्विन लैगून, बैराकुडा लेक, स्केलेटन रेक स्नॉर्कलिंग।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.4.route', 'hi', 'कोरोन आइलैंड सर्किट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.4.stay', 'hi', 'कोरोन रिसॉर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.4.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.4.transport', 'hi', 'आउट्रिगर बोट, ~7–8 घंटे (शामिल हैं रुकने के समय)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.5.activity', 'hi', 'आराम का दिन / वैकल्पिक कलाउइट सफारी पार्क डे ट्रिप (जिराफे, जेब्रा — पलावान के लिए अनोखे) या कोरोन टाउन + हॉट स्प्रिंग दौरा।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.5.route', 'hi', 'कोरोन क्षेत्र') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.5.stay', 'hi', 'कोरोन रिसॉर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.5.timing', 'hi', 'आराम का दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.5.transport', 'hi', 'वैन ट्रांसफर वैकल्पिक एड-ऑन के लिए') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.6.activity', 'hi', 'चेक-आउट, फ्रांसिस्को बी. रेयेज एयरपोर्ट (USU, बुसुआंगा) के लिए ट्रांसफर, मनीला के लिए फ्लाइट, कनेक्ट ऑनवर्ड, निकासी।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.6.route', 'hi', 'कोरोन → बुसुआंगा एयरपोर्ट → मनीला / आगे बढ़ना') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.6.stay', 'hi', '—') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.6.timing', 'hi', 'सुबह') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.6.transport', 'hi', 'वैन ~30 मिनट + डोमेस्टिक फ्लाइट ~1 घंटा') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.entry_req', 'hi', 'भारतीय पासपोर्ट धारकों के लिए 14 दिन का वीजा-मुक्त प्रवेश — eTravel पंजीकरन अनिवार्य है।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.highlights.0', 'hi', 'बिग और स्मॉल लैगून') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.highlights.1', 'hi', 'सीक्रेट बीच कोव') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.highlights.2', 'hi', 'कायांग झील') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.highlights.3', 'hi', 'स्केलेटन रेक स्नॉर्कलिंग') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.0', 'hi', 'इस यात्रा के लिए पुएर्टो प्रिंसेसा की बजाय सीधे एल निडो/लियो एयरपोर्ट रूटिंग को प्राथमिकता दें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.1', 'hi', 'स्मॉल लैगून प्रवेश समय ज्वार पर निर्भर करता है — भीड़ से बचने के लिए नाविक से सुबह का स्लॉट पुष्टि करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.2', 'hi', 'सीक्रेट बीच तक पहुंच एक संकरी अंडरवाटर / निम्न-ज्वार पथ है — यात्रा को ज्वार चार्ट के आधार पर शेड्यूल करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.3', 'hi', 'नवंबर–फरवरी तक नाव मार्ग उबड़-खाबड़ हो सकता है — उस सीज़न के लिए फ्लाइट विकल्प की सिफारिश करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.4', 'hi', 'कायांग झील में एक तीव्र प्रवेश चढ़ाव है — आगे से गतिशीलता की जरूरतों को झंझट मत दें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.5', 'hi', 'माक्विनिट गर्म चश्मे मुक्त दिन के लिए आरामदायक कम गतिविधि विकल्प हैं') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.6', 'hi', 'USU से दैनिक फ्लाइट आवृत्ति सीमित है — बहुत पहले बुक करें और पुष्टि करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.segment', 'hi', 'B2C लेज़र / आइलैंड हॉपिंग') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.tagline', 'hi', 'कयाक से झीलें, छुपी निम्न-ज्वार खाड़ियाँ और कायांग — जिसे अक्सर एशिया की सबसे साफ झील कहा जाता है।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.title', 'hi', 'पलावन — एल निडो + कोरन आइलैंड हॉपिंग') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.best_for', 'hi', 'हनीमूनर और वार्षिक यात्रा करने वाले जो शहर-प्लस-द्वीप प्रीमियम अनुभव चाहते हैं।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.0.activity', 'hi', 'मनीला (MNL) पहुंच, निजी ट्रांसफर, प्रीमियम होटल में चेक-इन, कमरे में स्वागत आराम (फूल/केक)।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.0.route', 'hi', 'MNL एयरपोर्ट → मनीला होटल') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.0.stay', 'hi', 'मनीला 5-सितारा होटल [पुष्टि करें]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.0.timing', 'hi', 'दोपहर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.0.transport', 'hi', 'निजी प्रीमियम सेडान, ~45–60 मिनट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.1.activity', 'hi', 'मनीला में आरामदायक सुबह (वैकल्पिक स्पा / शहर दौरा); दोपहर में चेक-आउट, एल निडो के लिए घरेलू फ्लाइट, रिसॉर्ट चेक-इन।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.1.route', 'hi', 'मनीला → एल निडो') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.1.stay', 'hi', 'एल निडो प्रीमियम बीच रिसॉर्ट [पुष्टि करें]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.1.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.1.transport', 'hi', 'घरेलू फ्लाइट, ~1h15m') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.2.activity', 'hi', 'निजी एल निडो द्वीर-घूमने वाला चार्टर (बिग / स्मॉल लैगून, सीक्रेट लैगून) — एक्सक्लूसिव नाव, साझा टूर नहीं।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.2.route', 'hi', 'एल निडो द्वीर परिपथ (निजी चार्टर)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.2.stay', 'hi', 'एल निडो रिसॉर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.2.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.2.transport', 'hi', 'निजी आउटरिगर नाव, ~6 घंटे') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.3.activity', 'hi', 'रिसॉर्ट में जोड़े का स्पा दिवस। वैकल्पिक: सूर्यास्त के समय कयाकिंग, निजी समुद्र तट पिकनिक।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.3.route', 'hi', 'रिसॉर्ट में') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.3.stay', 'hi', 'El Nido resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.3.timing', 'hi', 'फ्री दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.3.transport', 'hi', 'N/A') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.4.activity', 'hi', 'सूर्यास्त के समय नौकायन क्रूज़ (निजी पराव नाव) और उस पर बोर्ड डिनर सेवा।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.4.route', 'hi', 'El Nido के समुद्री जल में') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.4.stay', 'hi', 'El Nido resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.4.timing', 'hi', 'सांय') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.4.transport', 'hi', 'निजी नौका, ~2–3 घंटे') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.5.activity', 'hi', 'आराम / फ्री दिन — वैकल्पिक दिन की यात्रा Nacpan Beach & Duli Beach (जुड़वा समुद्र तट, कम भीड़) या रिसॉर्ट में आराम करें।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.5.route', 'hi', 'Nacpan / Duli Beach (वैकल्पिक)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.5.stay', 'hi', 'El Nido resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.5.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.5.transport', 'hi', 'वैन ट्रांसफर ~45 मिनट प्रति दिशा') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.6.activity', 'hi', 'चेक-आउट, El Nido/Lio हवाई अड्डे में ट्रांसफर, मनीला की उड़ान, सांय का आराम / वैकल्पिक आखिरी मिनट की खरीदारी।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.6.route', 'hi', 'El Nido → मनीला') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.6.stay', 'hi', 'Manila hotel [पुष्टि करें]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.6.timing', 'hi', 'सुबह') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.6.transport', 'hi', 'घरेलू उड़ान ~1h15m') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.7.activity', 'hi', 'चेक-आउट, MNL हवाई अड्डे के लिए निजी ट्रांसफर, रवाना।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.7.route', 'hi', 'मनीला होटल → MNL Airport') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.7.stay', 'hi', '—') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.7.timing', 'hi', 'सुबह') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.7.transport', 'hi', 'निजी वैन, ~45–60 मिनट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.entry_req', 'hi', 'भारतीय पासपोर्ट धारकों के लिए 14-दिवसीय वीजा-मुक्त प्रवेश — eTravel पंजीकरन अनिवार्य है।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.highlights.0', 'hi', 'निजी नाव चार्टर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.highlights.1', 'hi', 'सूर्यास्त नाव पर रात्रि भोजन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.highlights.2', 'hi', 'जोड़े का स्पा दिवस') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.highlights.3', 'hi', 'नाकपन जुड़वा बीच') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.0', 'hi', 'होनीमून आराम पैकेज की पुष्टि होटल से 1 सप्ताह पहले करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.1', 'hi', 'बीच पर निजी कैंडललाइट डिनर — रिसॉर्ट से कम से कम 48 घंटे पहले बुक करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.2', 'hi', 'होनीमून गोपनीयता के लिए साझा टूर की बजाय निजी चार्टर की सलाह दी जाती है') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.3', 'hi', 'यदि अनुरोध किया गया हो तो दिन 4 आश्चर्य प्रस्ताव / वर्षगांठ सेटअप के लिए आदर्श है') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.4', 'hi', 'सूर्यास्त क्रूज मौसम पर निर्भर है — एक इनडोर निजी डिनर बैकअप को तैयार रखें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.5', 'hi', 'दिन 6 द्वीर-घूमने के लिए एक आराम दिवस के रूप में एक कम-कुछता विकल्प के रूप में काम करता है') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.6', 'hi', 'पिछले मौसम से संबंधित देरी की स्थिति में दिन 7 को बफर दिवस के रूप में रखें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.7', 'hi', 'अंतर्राष्ट्रीय चेक-इन से पहले 3 घंटे का बफर बनाए रखें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.segment', 'hi', 'हनीमून / प्रीमियम') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.tagline', 'hi', 'प्राइवेट चार्टर, एक कैंडल-लिट बीच और मनीला और एल निडो में प्रीमियम रिसॉर्ट।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.title', 'hi', 'मनीला + पलावान हनीमून स्पेशल') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.best_for', 'hi', 'फिलिपिनो वेलनेस यात्री जो आधुनिक आयुर्वेद, योग, और बैकवाटर + हिल-स्टेशन के संयोजन की तलाश में हैं।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.0.activity', 'hi', 'कोचिन इंटरनेशनल एयरपोर्ट (COK) पर आगमन, कुमारकोम/अल्लेप्पे बैकवाटर रिसॉर्ट में ट्रांसफर, चेक-इन, आयुर्वेदिक चिकित्सक सलाह और शरीर-प्रकार (दोष) का मूल्यांकन।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.0.route', 'hi', 'COK एयरपोर्ट → कुमारकोम / अल्लेप्पे') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.0.stay', 'hi', 'आयुर्वेदिक रिसॉर्ट [पुष्टि करें]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.0.timing', 'hi', 'दोपहर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.0.transport', 'hi', 'निजी ए/सी वाहन, ~1.5–2 घंटे') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.1.activity', 'hi', 'आयुर्वेदिक उपचार सत्र शुरू (चिकित्सक योजना के अनुसार); दोपहर में केरल के नहरों में हाउसबोट बैकवाटर क्रूज़।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.1.meals', 'hi', 'B, L, D (आयुर्वेदिक आहार)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.1.route', 'hi', 'कुमारकोम / अल्लेप्पे बैकवाटर्स') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.1.stay', 'hi', 'आयुर्वेदिक रिसॉर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.1.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.1.transport', 'hi', 'पारंपरिक हाउसबोट, ~4–5 घंटे') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.2.activity', 'hi', 'पूरा-दिन आयुर्वेदिक थेरेपी (अभ्यंग / शिरोधारा योजना के अनुसार) + मार्गदर्शित सुबह की योग और ध्यान सत्र।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.2.route', 'hi', 'रिसॉर्ट पर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.2.stay', 'hi', 'आयुर्वेदिक रिसॉर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.2.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.2.transport', 'hi', 'N/A') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.3.activity', 'hi', 'चेक-आउट, मुन्नार हिल स्टेशन में ट्रांसफर, रास्ते में चाय के बागान की यात्रा, चेक-इन।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.3.route', 'hi', 'कुमारकोम → मुन्नार') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.3.stay', 'hi', 'मुन्नर रिसॉर्ट [कन्फर्म]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.3.timing', 'hi', 'सुबह') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.3.transport', 'hi', 'निजी वाहन, ~4 घंटे (सुंदर पहाड़ी मार्ग)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.4.activity', 'hi', 'मुन्नर वेलनेस दिवस: प्रकृति थेरेपी वॉक, आयुर्वेद स्पा सत्र, वैकल्पिक चाय संग्रहालय दौरा।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.4.route', 'hi', 'मुन्नर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.4.stay', 'hi', 'मुन्नर रिसॉर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.4.timing', 'hi', 'पूरा दिन') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.4.transport', 'hi', 'छोटे स्थानीय ट्रांसफर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.5.activity', 'hi', 'कोची वापस ट्रांसफर, फोर्ट कोची हेरिटेज वॉकिंग टूर (चीनी मछली पकड़ने का जाल, डच पैलेस, स्पाइस मार्केट), कथकली नृत्य प्रदर्शन के साथ विदाई रात्रि भोज।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.5.route', 'hi', 'मुन्नर → कोची') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.5.stay', 'hi', 'कोची होटल [कन्फर्म]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.5.timing', 'hi', 'सुबह') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.5.transport', 'hi', 'निजी वाहन, ~4 घंटे + वॉकिंग टूर') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.6.activity', 'hi', 'चेक-आउट, कोचि इंटरनेशनल एयरपोर्ट तक ट्रांसफर, व्यक्तिगत पोस्ट-रिट्रीट वेलनेस प्लान हस्तांतरण के साथ निर्गमन।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.6.route', 'hi', 'कोची होटल → COK एयरपोर्ट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.6.stay', 'hi', '—') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.6.timing', 'hi', 'सुबह') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.6.transport', 'hi', 'निजी वाहन, ~45 मिनट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.entry_req', 'hi', 'फिलिपिनो नागरिकों के लिए मुफ्त 30-दिवसीय डबल-एंट्री e-टूरिस्ट वीज़ा (पायलट विंडो अगस्त 2025 – जुलाई 2026 — बुकिंग से पहले आधिकारिक भारतीय MEA स्रोतों से फिर से सत्यापित करें)।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.highlights.0', 'hi', 'आयुर्वेड चिकित्सक की परामर्श') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.highlights.1', 'hi', 'हाउसबोट बैकवाटर्स') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.highlights.2', 'hi', 'मुन्नार चाय का देश') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.highlights.3', 'hi', 'कथकली विदाई शाम') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.0', 'hi', 'चिकित्सा सलाहकार निजीकृत उपचार योजना निर्धारित करते हैं — आगमन शाम को शेड्यूल करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.1', 'hi', 'भोजन निर्धारित आयुर्वेदिक आहार है — आगमन से पहले आहार प्रतिबंध / एलर्जी की पुष्टि करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.2', 'hi', 'उपचारों के लिए आराम की अवधि की आवश्यकता होती है — दोपहर का शेड्यूल हल्का रखें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.3', 'hi', 'घुमावदार पहाड़ी सड़कें — निकलने से पहले भारी भोजन से बचें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.4', 'hi', 'मुन्नार में ठंडा मौसम है — परतदार पहनावा सलाह दें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.5', 'hi', 'कथकली शो के लिए पहले से सीट बुकिंग आवश्यक है — कम से कम 48 घंटे पहले आरक्षित करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.6', 'hi', 'एक घर ले जाने वाले आयुर्वेदिक दिनचर्या को प्रिंटेड / डिजिटल रूप में प्रदान करें') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.segment', 'hi', 'वेलनेस / चरण 3') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.tagline', 'hi', 'चिकित्सक द्वारा नेतृत्वित आयुर्वेद, हाउसबोट बैकवाटर और मुन्नार के चाय के पहाड़ — फिलिपिनो यात्रियों के लिए बनाया गया।') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.title', 'hi', 'केरल आयुर्वेद और वेलनेस रिट्रीट') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
-- lang: tl
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.1.blurb', 'tl', 'Ang kabisang tarikan — mga pader ng panahon ng Kastila sa Intramuros, Fort Santiago at mga paglubog ng araw sa Manila Bay, na may mall-hopping sa Makati sa pagitan. Karamihan ng biyahe mula sa India ay dito nagsisimula bago ang paglalakad sa mga isla.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.1.name', 'tl', 'Manila') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.1.tags.0', 'tl', 'Heritage') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.1.tags.1', 'tl', 'Paglalakbay sa lungsod') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.1.tags.2', 'tl', 'Shopping') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.2.blurb', 'tl', 'Ang apat-na-kilometrong White Beach arc, paraw sunset sails at island-hopping sa Puka Shell at Crystal Cove. Ang klasikong dagdag na beach, isang maikli na lipad mula sa Manila.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.2.name', 'tl', 'Boracay') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.2.tags.0', 'tl', 'Beaches') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.2.tags.1', 'tl', 'Paglalakbay sa mga isla') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.2.tags.2', 'tl', 'Sunsets') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.3.blurb', 'tl', 'Mga lagoon ng Big at Small sa bangka, Secret Beach''s low-tide passage at Kayangan — madalas tinatawag na pinakamalinaw na lawa sa Asia. Ang signature nature-and-photography destination na naka-sequence sa tide charts.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.3.name', 'tl', 'Palawan — El Nido & Coron') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.3.tags.0', 'tl', 'Lagoons') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.3.tags.1', 'tl', 'Snorkeling') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.3.tags.2', 'tl', 'Potograpiya') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.4.blurb', 'tl', 'Canyoneering sa Kawasan Falls at mga whale shark sa Oslob sa Cebu; ang Chocolate Hills, mga tarsier at cruise sa Ilog Loboc sa Bohol — dalawang pulo na pinag-uugnay ng dalawang-oras na fastcraft.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.4.name', 'tl', 'Cebu at Bohol') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.4.tags.0', 'tl', 'Adbentura') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.4.tags.1', 'tl', 'Wildlife') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.4.tags.2', 'tl', 'Pamanang Kultural') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.5.blurb', 'tl', 'Ang pulo ng surf — mga waves sa Cloud 9, island-hopping patungo sa Naked at Guyam, at mga linya ng lagoon na puno ng niyog. Pinakamabisa bilang isang slow-travel add-on para sa mga umuulit na bisita sa Pilipinas.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.5.name', 'tl', 'Siargao') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.5.tags.0', 'tl', 'Surf') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.5.tags.1', 'tl', 'Mabagal na paglalakbay') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.5.tags.2', 'tl', 'Mga Pulo') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.6.blurb', 'tl', 'Ayurveda na pinamunuan ng mga manggagamot sa Kumarakom, mga houseboat sa backwaters at mga burol ng tsaa sa Munnar — isang tunay na circuit ng retreat na inilikha para sa mga manlalakbay na Pilipino sa ruta ng India e-Tourist.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.6.name', 'tl', 'Kerala Wellness at Ayurveda') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.6.tags.0', 'tl', 'Ayurveda') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.6.tags.1', 'tl', 'Mga ilog at lawa') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.6.tags.2', 'tl', 'Kalusugan') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.7.blurb', 'tl', 'Delhi, Agra at Jaipur — ang klasikong Mughal-and-Rajput na naka-timelyo sa paligid ng isang bukang-liwayway sa Taj Mahal. Maaaring palawigin kasama ang Varanasi para sa mga manlalakbay na nagdaragdag ng isang spiritual leg.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.7.name', 'tl', 'Golden Triangle') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.7.tags.0', 'tl', 'Pamanang Kultural') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.7.tags.1', 'tl', 'Ikonikong India') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.7.tags.2', 'tl', '5–7 na araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.8.blurb', 'tl', 'Ganga aarti sa Triveni Ghat, mga yoga ashram sa tabing-ilog at mga trak sa Himalayan foothills — ang kabisera ng yoga ng India, isang madaling extension mula sa Delhi.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.8.name', 'tl', 'Rishikesh at Mga Spiritual na Circuit') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.8.tags.0', 'tl', 'Yoga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.8.tags.1', 'tl', 'Espesyal na espirituwal') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.8.tags.2', 'tl', 'Himalayas') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.9.blurb', 'tl', 'Basilica of Our Lady of Good Health sa Velankanni at ang mga site ni St. Thomas sa buong Chennai at Kerala — mga ruta ng pilgrimahe na matagal nang familiar sa mga manlalakbay na Katolikong Pilipino.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.9.name', 'tl', 'Mga Circuit ng Pananampalataya') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.9.tags.0', 'tl', 'Pilgrimahe') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.9.tags.1', 'tl', 'Pamanang Kultural') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('dest.9.tags.2', 'tl', 'Timog India') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.1.answer', 'tl', 'Oo. Mga may-ari ng pasaporte ng India ay makakakuha ng 14-araw na visa-free entry sa Pilipinas sa ilalim ng DFA MC 2025-003, na may mandatory na eTravel registration loob sa 72 oras pagdating. Mas mahabang pagbabawas ay dumadaan sa e-visa process. Nai-reverify nito ng aming Philippine bago bawat booking.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.1.question', 'tl', 'Totoo bang visa-free ang Pilipinas para sa mga may-ari ng pasaporte ng India?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.2.answer', 'tl', 'Oo. Air India ang nag-launch ng unang non-stop Delhi–Manila service noong Oktubre 2025. One-stop routings via Singapore, Bangkok o Kuala Lumpur ay patuloy na mahalaga para sa mga southern entries tulad ng Cebu. Ang aming flights guide ay nag-sequence ng mga domestic hops (Caticlan, Lio, Busuanga) sa palibot ng international leg mo.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.2.question', 'tl', 'May tuwingan na flight mula India patungong Pilipinas?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.3.answer', 'tl', 'Isang libreng 30-araw na double-entry e-Tourist visa para sa mga Filipino nationals ay naging pilot mula Agosto 2025 hanggang Hulyo 2026. Ang pilot window na iyan ay naka-close, kaya ang standard na Indian e-Visa processing ay kasalukuyang nangyayari — kinukumpirma namin ang live rule sa opisyal na MEA sources bago mag-book.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.3.question', 'tl', 'Kailangan ba ng visa ang mga Pilipino para sa India?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.4.answer', 'tl', 'Ang aming published na ground packages ay mula ₹78,000 hanggang ₹95,000 bawat tao (6–7 araw, twin sharing) na nag-a-cover ng mga stay, private transfers, guided days at naka-listang meals. Ang premium honeymoon circuit ay ₹1.35 lakh. Ang mga international flights ay na-quote nang hiwalay sa totoong presyo.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.4.question', 'tl', 'Magkano ang halaga ng 7-araw na trip sa Pilipinas mula India?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.5.answer', 'tl', 'Oo — ang mga inuming flag ay nakalagay sa aming ops sheet at nakumpirma sa mga hotel at guide 24 oras bago ang bawat itinerary. Ito ay isang standard na field sa aming ground-partner briefings, hindi isang special request na kailangan mong harapin.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.5.question', 'tl', 'Kayo ba ang mag-aalaga ng mga kinakailangan para sa vegetarian, Jain o Halal na pagkain?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.6.answer', 'tl', 'Disyembre hanggang Abril ang panahon ng tag-araw sa buong kapuluan. Mahirap ang biyahe sa El Nido–Coron mula Nobyembre hanggang Pebrero, kaya inirerekomenda namin ang opsyon ng eroplano sa panahong iyon. Maganda ang Boracay buong taon may mga weather buffer na idinagdag sa mga transfer.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.6.question', 'tl', 'Anong oras ng taon ang pinakamainam para magbisita sa Pilipinas mula sa India?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.7.answer', 'tl', 'Unahang gamitin ang WhatsApp. Mga sagot ang makikita mo sa loob ng oras ng pagtatrabaho sa parehong thread mula sa pagpaplano hanggang sa iyong pagbalik sa eroplano, may 24/7 ground line habang naglalakbay. Ang mga bayad ay naaayon sa INR (India-side) o PHP (Philippines-side).') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.7.question', 'tl', 'Paano talaga nagtatrabaho ang mga tanong at suporta?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.8.answer', 'tl', 'Oo — sa pamamagitan ng isang dedicated B2B funnel para sa IT/ITES na may Manila–Clark operations: offsites at incentive trips, flight at hotel blocks, group eTravel at visa documentation, at isang named account manager na may response SLAs.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('faq.8.question', 'tl', 'Kayo ba ang nag-aalaga ng corporate at MICE travel?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.1.facts.0', 'tl', 'Mga may-ari ng Indian passport ay nakakatanggap ng 14-araw na walang visa entry sa ilalim ng DFA MC 2025-003') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.1.facts.1', 'tl', 'Kailangan ang eTravel registration sa loob ng 72 oras bago dumating — dalhin ang naka-print na QR') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.1.facts.2', 'tl', 'Mahabang pagbisita ay sa pamamagitan ng Philippine e-visa process; passport validity 6+ buwan') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.1.kicker', 'tl', 'Policy check · India → Pilipinas') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.1.title', 'tl', 'Totoo ba na walang visa para sa mga Indian sa Pilipinas?') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.2.facts.0', 'tl', 'Air India ang nag-launch ng unang non-stop Delhi–Manila service noong Oktubre 2025') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.2.facts.1', 'tl', 'Ang non-stop leg ay buong-tanggal ang usual Singapore / Bangkok hub stop') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.2.facts.2', 'tl', 'Ang mga southern route ay maganda pa rin na konekta sa pamamagitan ng CEB (Cebu) na may isang-stop Asian hubs') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.2.kicker', 'tl', 'Pagkakakonekta · Delhi → Manila') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.2.title', 'tl', 'Ang unang non-stop India–Pilipinas flight ay naglilipad na') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.3.facts.0', 'tl', 'Ang libreng 30-araw na double-entry e-Tourist pilot ay nagtagpo sa Ago 2025 – Hul 2026') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.3.facts.1', 'tl', 'Na-close na ang pilot window; ang standard Indian e-Visa processing ay nag-apply') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.3.facts.2', 'tl', 'Kami ay reverify ang visa rules laban sa opisyal na MEA sources bago bawat booking') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.3.kicker', 'tl', 'Policy check · Pilipinas → India') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('news.3.title', 'tl', 'Libreng 30-araw na e-Tourist visa para sa mga Filipino') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('setting.brand_tagline', 'tl', 'India ⇄ Pilipinas Travel Specialist') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('setting.cities', 'tl', 'New Delhi · Manila') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('setting.desks_line', 'tl', 'Desks sa New Delhi · Manila · Mon–Sat, 9:30–19:00 IST · WhatsApp replies hanggang 21:00 IST') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('setting.footer_about', 'tl', 'Ang boutique travel specialist para sa India ⇄ Pilipinas corridor — leisure, honeymoon, wellness at corporate journeys, parehong direksyon.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('setting.footer_credit', 'tl', 'IATA-accredited ticketing partners · DOT-accredited ground handlers · visa rules reverified buwanan laban sa DFA / MEA sources.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('setting.meta_title', 'tl', 'India ⇄ Pilipinas Travel Specialist — Visa-Free Trips, Direct Delhi–Manila Flights') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.1.body', 'tl', 'Gabay na matibay para sa parehong direksyon — hindi isang blog post na may nakalimutang petsa ng publikasyon.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.1.points.0', 'tl', 'eTravel QR para sa Pilipinas, naka-register ≤72 oras b dumating') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.1.points.1', 'tl', 'Mga patakaran para sa visa-free at e-visa para sa mga pasaporte ng India at Pilipinas, bawalang na-reverify bawat buwan') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.1.points.2', 'tl', 'Pag-check ng mga onward ticket, voucher sa hotel at travel insurance sa immigration') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.1.title', 'tl', 'Mga Kinakailangan sa Visa at Pagpasok') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.2.body', 'tl', 'Paano talaga nag-uugnay ang koridor — mula sa hindi-stop na flagship leg hanggang sa mga island hop.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.2.points.0', 'tl', 'Hindi-stop na Delhi ⇄ Manila; Mumbai at mga lungsod sa timog via Asian hubs patungong CEB') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.2.points.1', 'tl', 'Mga lokal na paglilibot: MNL → Caticlan/Kalibo (Boracay), Lio (El Nido), USU (Coron)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.2.points.2', 'tl', 'Pagsunod ng ferry mula Cebu → Bohol may peak-season seat blocks (Disyembre–Pebrero, Abril–Mayo)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.2.title', 'tl', 'Mga Paglipad at Pag-uugnay') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.3.body', 'tl', 'Transparent, may pinagmulang mga numero — mula-sa presyo sa bawat package na nai-publish namin.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.3.points.0', 'tl', '6–7 araw na ground packages mula ₹78,000–₹95,000 bawat tao sa twin sharing') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.3.points.1', 'tl', 'Premium honeymoon circuits ₹1.35 lakh; Kerala wellness mula ₹65,000') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.3.points.2', 'tl', 'Mga international flights binili sa totoong presyo; settlement sa INR o PHP, dual quotes') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.3.title', 'tl', 'Mga Gabay sa Halaga at Badyet') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.4.body', 'tl', 'Seasonality na nagbabago sa mga itinerary, hindi lamang mga weather icon sa isang forecast.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.4.points.0', 'tl', 'Disyembre–Abril na dry season sa mga isla ng Pilipinas; Sinulog festival window sa Enero') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.4.points.1', 'tl', 'El Nido → Coron boat legs mag-habang Nov–Feb — ginagawa naming switch sa flight option') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.4.points.2', 'tl', 'Kerala wellness season Setyembre–Marso; malamig ang gabi sa hill-station, magdala ng layers') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('svc.4.title', 'tl', 'Panahon ng Pinakamainam na Pagbisita') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.best_for', 'tl', 'Mga unang bisita, pamilya, at mga manlalakbay na naghahanap ng lungsod + klasikong beach sa isang biyahe.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.0.activity', 'tl', 'Pagdating sa Ninoy Aquino Intl Airport (MNL). Pagkikita at pagbati ng local rep, private transfer sa hotel, check-in. Welcome briefing + dinner.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.0.route', 'tl', 'MNL Airport → Manila hotel') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.0.stay', 'tl', 'Manila hotel [confirm] (4-star, city center)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.0.timing', 'tl', 'Hapon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.0.transport', 'tl', 'Private van, ~45–60 min ( depende sa trapiko)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.1.activity', 'tl', 'Manila city tour: Intramuros walled city, Fort Santiago, San Agustin Church, Rizal Park. Hapon libre para sa shopping (Greenbelt / SM Mall of Asia).') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.1.route', 'tl', 'Manila city circuit') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.1.stay', 'tl', 'Manila hotel') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.1.timing', 'tl', 'Full day') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.1.transport', 'tl', 'Private A/C vehicle na may English-speaking guide') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.2.activity', 'tl', 'Check-out, transfer sa domestic terminal, flight MNL → Caticlan (Kalibo alt.), boat transfer sa Boracay, resort check-in. Gabi: sunset sa White Beach.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.2.route', 'tl', 'Maynila → Katiclan → Boracay') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.2.stay', 'tl', 'Boracay beachfront resort [confirm]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.2.timing', 'tl', 'Morning') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.2.transport', 'tl', 'Domestikong flight ~1h10m + bangka transfer ~15–20 min + van ~15 min') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.3.activity', 'tl', 'Island-hopping sa Boracay: Beach ng Puka Shell, Crystal Cove, stop para sa snorkeling. Opsyonal na add-on: parasailing / helmet diving.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.3.route', 'tl', 'Boracay island circuit (bangka)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.3.stay', 'tl', 'Beachfront resort sa Boracay') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.3.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.3.transport', 'tl', 'Bangka, ~5–6 oras kabilang ang mga stop') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.4.activity', 'tl', 'Araw-pahinga sa resort. Opsyonal: spa treatment, paglalayag sa paglubog ng araw (paraw boat), water sports sa Station 1/2.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.4.route', 'tl', 'Sa resort / tabing-dagat ng Boracay') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.4.stay', 'tl', 'Beachfront resort sa Boracay') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.4.timing', 'tl', 'Araw na libre') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.4.transport', 'tl', 'Hindi magagamit — malapit na maglakad') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.5.activity', 'tl', 'Check-out, transfer sa bangka papunta sa Caticlan, flight Caticlan → Manila (o direktang koneksyon sa internasyonal kung available), pagalis.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.5.route', 'tl', 'Boracay → Caticlan → Manila / susunod na destinasyon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.5.stay', 'tl', '—') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.5.timing', 'tl', 'Umaga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.day.5.transport', 'tl', 'Bangka ~15–20 min + flight domestiko ~1h10m') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.entry_req', 'tl', '14-araw na visa-free entry para sa mga may Indian passport (DFA MC 2025-003) — kinakailangan ang eTravel registration loob ng 72 oras bago ang pagdating.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.highlights.0', 'tl', 'Intramuros heritage walk') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.highlights.1', 'tl', 'Boracay island-hopping') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.highlights.2', 'tl', 'White Beach sunset') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.highlights.3', 'tl', 'Paraw sunset sailing') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.ops_notes.0', 'tl', 'Kumpirmahin ang flight no. & oras ng pagbagsak 48 oras bago; dalhin ang printed na eTravel QR + voucher ng hotel') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.ops_notes.1', 'tl', 'I-kumpirma ang vegetarian / Jain meal flag sa guide 24 oras bago') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.ops_notes.2', 'tl', 'Boat transfer na subject sa weather/sea conditions — magdagdag ng 1-oras na buffer bago mga onward connections') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.ops_notes.3', 'tl', 'Sequence na depende sa tide/weather — kumpirmahin mulang ruta sa umaga kasama ang boatman') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.ops_notes.4', 'tl', 'Araw 5 ang perpektong araw para i-schedule ang mga espesyal na hiling (private dinner, anniversary set-up)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.ops_notes.5', 'tl', 'Inirerekomenda ang min. 3-oras na buffer sa pagitan ng Boracay boat departure at international flight') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.segment', 'tl', 'B2C Leisure / Pamilya') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.tagline', 'tl', 'Pamanang lungsod sa Intramuros, tapos ang klasikong White Beach arc — ang perpektong loop para sa mga unang bisita.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.1.title', 'tl', 'Manila + Boracay Beach Escape') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.best_for', 'tl', 'Mga manlalakbay na adventure at grupo na nais ng kalikasan + kultura + light adventure sa isang loop.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.0.activity', 'tl', 'Pagdating sa Palipugan ng Pandaigdigang Cebu-Mactan (CEB). Pagbati at pagtanggap, pribadong transportasyon sa hotel, pag-check in, tanghaliang pagbati.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.0.route', 'tl', 'Palipugan ng CEB → Hotel sa Lungsod ng Cebu') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.0.stay', 'tl', 'Hotel sa Lungsod ng Cebu [kumpirma]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.0.timing', 'tl', 'Hapon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.0.transport', 'tl', 'Pribadong van, ~30–45 min') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.1.activity', 'tl', 'Pamamasyal sa lungsod at pamana ng Cebu: Krus ni Magellan, Basilica del Santo Niño, Templo ng Taoista, Hardin ng mga Bulaklakan ng Sirao (ang ''Little Amsterdam'' ng Cebu).') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.1.route', 'tl', 'Siklo sa Lungsod ng Cebu') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.1.stay', 'tl', 'Hotel sa Lungsod ng Cebu') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.1.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.1.transport', 'tl', 'Pribadong sasakyan na may A/C at tagapamagitan') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.2.activity', 'tl', 'Pagtalon sa Kawasan Falls (angkop sa katamtamang antas ng aktibidad) o arawang pagbisita sa Moalboal; opsyon na maagang pagkakataon sa pagtagpo sa mga whale-shark sa Oslob (karagdagang bayad, lamang sa etikal na operator).') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.2.route', 'tl', 'Siklo sa timog ng Cebu') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.2.stay', 'tl', 'Hotel sa Lungsod ng Cebu') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.2.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.2.transport', 'tl', 'Pribadong van, ~2.5–3 oras bawat direksyon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.3.activity', 'tl', 'Pag-check out, paglulunsad ng ferry mula Cebu → Tagbilaran (Bohol), pag-check in sa resort.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.3.route', 'tl', 'Cebu → Bohol (ferry)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.3.stay', 'tl', 'Resort sa Bohol [kumpirma]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.3.timing', 'tl', 'Umaga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.3.transport', 'tl', 'Fastcraft ferry, ~2 oras') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.4.activity', 'tl', 'Pamamasyal sa probinsiya ng Bohol: Tanawang Chocolate Hills, Tarsier Sanctuary (lamang ang may sertipikasyon sa pagpapanatili), cruise ng tanghalian sa Ilog Loboc, gawaing kahoy na mahogany.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.4.route', 'tl', 'Siklo sa probinsiya ng Bohol') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.4.stay', 'tl', 'Resort sa Bohol') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.4.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.4.transport', 'tl', 'Pribadong van + bangka ng cruise sa ilog') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.5.activity', 'tl', 'Araw ng beach sa Pulo ng Panglao. Opsyon: Paglalangoy sa ilalim ng tubig/pag-sa-salba sa Pulo ng Balicasag, pagmamasid sa mga dolphin (maagang umaga).') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.5.route', 'tl', 'Pulo ng Panglao') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.5.stay', 'tl', 'Bohol resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.5.timing', 'tl', 'Libre na araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.5.transport', 'tl', 'Maikli transportasyon + bangka para sa mga opsyonong karagdagang serbisyo') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.6.activity', 'tl', 'Check-out, ferry balik sa Cebu, transfer sa airport, departure.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.6.route', 'tl', 'Bohol → Cebu → CEB Airport') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.6.stay', 'tl', '—') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.6.timing', 'tl', 'Umaga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.day.6.transport', 'tl', 'Fastcraft ferry ~2 hrs + van ~30 min') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.entry_req', 'tl', '14-day visa-free entry para sa mga may Indian passport — eTravel registration required.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.highlights.0', 'tl', 'Canyoneering sa Kawasan Falls') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.highlights.1', 'tl', 'Tanawing ng Chocolate Hills') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.highlights.2', 'tl', 'Sanctuary ng Tarsier') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.highlights.3', 'tl', 'Beach day sa Panglao') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.0', 'tl', 'Kumpirma ang flight at preference sa Indian meal sa hotel kitchen nang maaga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.1', 'tl', 'Dress code sa Basilica — ipaalam na mag-cover ang balikat at tuhod') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.2', 'tl', 'Araw 3 ay pisikal na aktibo — kumpirmahin ang fitness level ng mga manlalakbay nang maaga; life jackets ay provided') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.3', 'tl', 'Book ferry seats nang maaga sa panahon ng peak (Dec–Feb, Apr–May)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.4', 'tl', 'Pagtingin sa tarsier — patakaran ng tahimik / walang-flash ay ipinatutupad nang matatag sa sanctuary') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.5', 'tl', 'Dolphin-watching tours umalis ~6 AM — kumpirmahin sa gabi bago sa resort concierge') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.ops_notes.6', 'tl', 'Gumawa ng hindi bababa sa 3-oras na buffer pagitan ng pagdating ng ferry at paglabas ng eroplano') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.segment', 'tl', 'B2C Leisure / Adventure') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.tagline', 'tl', 'Canyoneering sa Kawasan, umaga paghanap ng butanding at ang Chocolate Hills — adrenalin at kalikasan, isang ferry lang ang layo.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.2.title', 'tl', 'Cebu + Bohol Island Explorer') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.best_for', 'tl', 'Mga biyahero na nakatuon sa kalikasan at potograpiya, mga balikbisita sa Pilipinas, at mga honeymoon na gusto ng gala sa mga lagoon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.0.activity', 'tl', 'Pagdating sa El Nido Airport (Lio) o Puerto Princesa (PPS) + road transfer. Check-in sa beach resort, welcome briefing.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.0.route', 'tl', 'El Nido Airport → El Nido town') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.0.stay', 'tl', 'El Nido resort [kumpirmahin]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.0.timing', 'tl', 'Hapon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.0.transport', 'tl', 'Direkta kung papunta sa Lio (~10 min); PPS route ~5 hrs by van (hindi inirerekomenda para sa maikling stay)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.1.activity', 'tl', 'El Nido Island Hopping Tour A: Big Lagoon, Small Lagoon (kayak entry), Secret Lagoon, Shimizu Island snorkeling.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.1.route', 'tl', 'El Nido island circuit (Tour A)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.1.stay', 'tl', 'Resort sa El Nido') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.1.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.1.transport', 'tl', 'Bangka, ~6 oras kasama ang mga pahinga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.2.activity', 'tl', 'Island Hopping Tour C sa El Nido: Shrine ng Matinloc, Secret Beach (ikli na ilugan), Talisay Beach, Helicopter Island.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.2.route', 'tl', 'Cirkito ng mga isla sa El Nido (Tour C)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.2.stay', 'tl', 'Resort sa El Nido') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.2.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.2.transport', 'tl', 'Bangka, ~6–7 oras kasama ang mga pahinga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.3.activity', 'tl', 'Check-out, paglipat mula sa El Nido patungong Coron (bangka o sa pamamagitan ng paliparan ng Busuanga), check-in.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.3.route', 'tl', 'El Nido → Coron') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.3.stay', 'tl', 'Resort sa Coron [kumpirmahin]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.3.timing', 'tl', 'Umaga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.3.transport', 'tl', 'Bangka ~4–5 oras (depende sa panahon) O lipad sa pamamagitan ng connecting hub — ang lipad ay mas pinipili para sa komportableng paglalakbay') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.4.activity', 'tl', 'Tour ng mga isla sa Coron: Lawa ng Kayangan (binotoang pinakalimpong lawa sa Asya), Twin Lagoon, Lawa ng Barracuda, snorkeling sa Skeleton Wreck.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.4.route', 'tl', 'Cirkito ng mga isla sa Coron') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.4.stay', 'tl', 'Resort sa Coron') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.4.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.4.transport', 'tl', 'Bangka, ~7–8 oras kasama ang mga pahinga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.5.activity', 'tl', 'Araw ng kasiyahan / opsyonal na day trip sa Calauit Safari Park (giraffe, zebra — natatangi sa Palawan) o pagbisita sa bayan ng Coron at mainit na tubig.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.5.route', 'tl', 'Lugar ng Coron') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.5.stay', 'tl', 'Resort sa Coron') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.5.timing', 'tl', 'Araw ng libre') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.5.transport', 'tl', 'Van para sa opsyon na mga add-on') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.6.activity', 'tl', 'Check-out, paglipat sa Paliparan ng Francisco B. Reyes (USU, Busuanga), lumipad patungong Maynila, konektahin sa susunod, paglabas.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.6.route', 'tl', 'Coron → Paliparan ng Busuanga → Maynila / patuloy na paglalakbay') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.6.stay', 'tl', '—') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.6.timing', 'tl', 'Umaga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.day.6.transport', 'tl', 'Van ~30 min + domestikong lipad ~1 oras') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.entry_req', 'tl', '14-araw na visa-free entry para sa mga may-ari ng Indian passport — eTravel registration required.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.highlights.0', 'tl', 'Big & Small Lagoon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.highlights.1', 'tl', 'Secret Beach cove') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.highlights.2', 'tl', 'Kayangan Lake') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.highlights.3', 'tl', 'Skeleton Wreck snorkeling') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.0', 'tl', 'Mas gusto namin ang direktong ruta sa El Nido/Lio airport kaysa sa Puerto Princesa para sa itinerary na ito') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.1', 'tl', 'Oras ng pasok sa Small Lagoon ay depende sa潮汐 — kumpirmahin ang morning slot sa boatman para maiwasan ang mga tao') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.2', 'tl', 'Pagganap sa Secret Beach ay isang makitid na underwater / low-tide pass — ayusin ang tour batay sa潮汐 charts') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.3', 'tl', 'Boat route ay maaaring matigas Nov–Feb — inirerekomenda ang flight option para sa panahong iyon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.4', 'tl', 'Kayangan Lake may isang malalim na entry climb — ipaalam nang pauna ang mga pangangailangan sa mobility') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.5', 'tl', 'Maquinit hot springs ay isang relaxing lower-activity option para sa araw na libre') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.ops_notes.6', 'tl', 'Limitadong daily flight frequency mula USU — book at kumpirmahin nang maaga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.segment', 'tl', 'B2C Leisure / Island Hopping') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.tagline', 'tl', 'Mga lagoon sa pamamagitan ng kayak, mga lihit na cove sa mababang潮汐 at Kayangan — madalas tinatawag na pinakamalinis na lawa sa Asya.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.3.title', 'tl', 'Palawan — El Nido + Coron Island Hopping') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.best_for', 'tl', 'Mga bagong kasal at nagdiriwang ng anibersaryo na nais na premium na karanasan sa lungsod-at-dagat.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.0.activity', 'tl', 'Arrival sa Manila (MNL), private transfer, check-in sa premium hotel, welcome amenities (flowers/cake) sa kwarto.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.0.route', 'tl', 'MNL Airport → Manila hotel') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.0.stay', 'tl', 'Manila 5-star hotel [confirm]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.0.timing', 'tl', 'Hapon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.0.transport', 'tl', 'Pribadong premium na sedan, ~45–60 min') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.1.activity', 'tl', 'Leisure morning sa Manila (optional spa / city tour); afternoon check-out, domestic flight papunta sa El Nido, resort check-in.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.1.route', 'tl', 'Manila → El Nido') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.1.stay', 'tl', 'El Nido premium beach resort [confirm]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.1.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.1.transport', 'tl', 'Domestikong lipad, ~1h15m') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.2.activity', 'tl', 'Private El Nido island-hopping charter (Big / Small Lagoon, Secret Lagoon) — eksklusibong bangka, hindi shared tour.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.2.route', 'tl', 'El Nido island circuit (pribadong charter)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.2.stay', 'tl', 'El Nido resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.2.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.2.transport', 'tl', 'Pribadong bangkang outrigger, ~6 oras') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.3.activity', 'tl', 'Pampangang spa ng mag-asawa sa resort. Opsyonal: pagkayak sa paglubog ng araw, pribadong piknik sa beach.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.3.route', 'tl', 'Sa resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.3.stay', 'tl', 'El Nido resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.3.timing', 'tl', 'Libre na araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.3.transport', 'tl', 'Hindi available') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.4.activity', 'tl', 'Kruzsayl sa paglubog ng araw (pribadong paraw boat) na may serbisyo ng hapunan sa barko.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.4.route', 'tl', 'Mga tubig-dagat sa baybayin ng El Nido') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.4.stay', 'tl', 'El Nido resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.4.timing', 'tl', 'Gabi') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.4.transport', 'tl', 'Pribadong bangkang layag, ~2–3 oras') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.5.activity', 'tl', 'Pahinga / libre na araw — opsyonal na day trip sa Nacpan Beach & Duli Beach (magkaparehong beach, mas kaunting tao) o pagpahinga sa loob ng resort.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.5.route', 'tl', 'Nacpan / Duli Beach (opsyonal)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.5.stay', 'tl', 'El Nido resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.5.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.5.transport', 'tl', 'Van transfer ~45 min bawat direksyon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.6.activity', 'tl', 'Check-out, transfer sa El Nido/Lio Airport, lumipad sa Manila, gabi para sa pahinga / opsyonal na huling-minuto na pagbili.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.6.route', 'tl', 'El Nido → Manila') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.6.stay', 'tl', 'Manila hotel [kumpirma]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.6.timing', 'tl', 'Umaga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.6.transport', 'tl', 'Domestikong lipad ~1h15m') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.7.activity', 'tl', 'Check-out, pribadong transfer sa MNL Airport, pagluluwas.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.7.route', 'tl', 'Manila hotel → MNL Airport') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.7.stay', 'tl', '—') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.7.timing', 'tl', 'Umaga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.day.7.transport', 'tl', 'Pribadong van, ~45–60 min') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.entry_req', 'tl', '14-araw na walang visa para sa mga may-Indian passport — eTravel registration required.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.highlights.0', 'tl', 'Private boat charter') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.highlights.1', 'tl', 'Sunset sailing dinner') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.highlights.2', 'tl', 'Pang-araw-araw na spa para sa mag-asawa') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.highlights.3', 'tl', 'Mga dalampasigan ng Nacpan') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.0', 'tl', 'Kumpirma ang honeymoon package amenities sa hotel 1 linggo bago') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.1', 'tl', 'Private candlelight dinner sa beach — i-book nang minimum 48 oras bago sa resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.2', 'tl', 'Private charter ang inirerekomenda kaysa sa shared tour para sa privacy ng honeymoon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.3', 'tl', 'Araw 4 ang perpektong oras para sa surprise proposal / anniversary set-up kung kinakailangan') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.4', 'tl', 'Sunset cruise ay weather-dependent — mag-ingat ng indoor private-dinner backup') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.5', 'tl', 'Araw 6 ay isang mas-relaxed na alternatiba sa island-hopping para sa isang rest day') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.6', 'tl', 'Panatilihing Araw 7 bilang buffer day sa kaso ng mas maaga na weather-related delays') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.ops_notes.7', 'tl', 'Mag-prepare ng 3-hr buffer bago international check-in') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.segment', 'tl', 'Honeymoon / Premium') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.tagline', 'tl', 'Private charter, beach na may kandila at premium resort sa Maynila at El Nido.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.4.title', 'tl', 'Espesyal na Honeymoon sa Manila + Palawan') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.best_for', 'tl', 'Mga manlalakbay para sa wellness mula sa Pilipinas na hanap ng totoong Ayurveda, yoga, at kombinasyon ng backwater + hill station.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.0.activity', 'tl', 'Pagdating sa Cochin Intl Airport (COK), transfer sa Kumarakom/Alleppey backwater resort, check-in, Ayurveda physician consultation & body-type (dosha) assessment.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.0.route', 'tl', 'COK Airport → Kumarakom / Alleppey') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.0.stay', 'tl', 'Ayurveda resort [confirm]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.0.timing', 'tl', 'Hapon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.0.transport', 'tl', 'Pribadong sasakyan na A/C, ~1.5–2 oras') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.1.activity', 'tl', 'Simulan ang mga session ng Ayurveda treatment (ayon sa plano ng manggagamawal); hapon na houseboat backwater cruise sa mga kanal ng Kerala.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.1.meals', 'tl', 'B, L, D (dietang Ayurvedic)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.1.route', 'tl', 'Kumarakom / Alleppey backwaters') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.1.stay', 'tl', 'Ayurveda resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.1.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.1.transport', 'tl', 'Traditional na bangka, ~4–5 oras') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.2.activity', 'tl', 'Buong-araw na Ayurveda therapy (Abhyanga / Shirodhara ayon sa plano) + guided morning yoga & meditation session.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.2.route', 'tl', 'Sa resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.2.stay', 'tl', 'Ayurveda resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.2.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.2.transport', 'tl', 'N/A') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.3.activity', 'tl', 'Check-out, transfer sa Munnar hill station, sa daan bisita sa tea plantation, check-in.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.3.route', 'tl', 'Kumarakom → Munnar') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.3.stay', 'tl', 'Munnar resort [confirm]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.3.timing', 'tl', 'Umaga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.3.transport', 'tl', 'Pribadong sasakyan, ~4 oras (tanawing burol)') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.4.activity', 'tl', 'Araw ng kapakanan sa Munnar: lakad sa kalikasan, session sa Ayurveda spa, opsyonal na pagbisita sa museo ng tsaa.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.4.route', 'tl', 'Munnar') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.4.stay', 'tl', 'Munnar resort') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.4.timing', 'tl', 'Buong araw') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.4.transport', 'tl', 'Maikli na lokal na transportasyon') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.5.activity', 'tl', 'Pagbalik sa Kochi, heritage walking tour sa Fort Kochi (tsinang fishing nets, Dutch Palace, spice market), farewell dinner na may palabas na sayaw ng Kathakali.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.5.route', 'tl', 'Munnar → Kochi') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.5.stay', 'tl', 'Kochi hotel [confirm]') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.5.timing', 'tl', 'Umaga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.5.transport', 'tl', 'Pribadong sasakyan, ~4 oras + walking tour') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.6.activity', 'tl', 'Check-out, paglalakad sa Cochin Intl Airport, pag-uwi na may personalized post-retreat wellness plan.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.6.route', 'tl', 'Kochi hotel → COK Airport') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.6.stay', 'tl', '—') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.6.timing', 'tl', 'Umaga') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.day.6.transport', 'tl', 'Pribadong sasakyan, ~45 min') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.entry_req', 'tl', 'Libre na 30-araw na double-entry e-Tourist visa para sa mga mamamayan ng Pilipinas (pilot window Ago 2025 – Hul 2026 — kumpirmahin mulang opisyal na mga sanggunian ng MEA ng India bago mag-book).') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.highlights.0', 'tl', 'Konsultasyon sa manggagamot ng Ayurveda') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.highlights.1', 'tl', 'Houseboat backwaters') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.highlights.2', 'tl', 'Mga taniman ng tsaa sa Munnar') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.highlights.3', 'tl', 'Kathakali farewell evening') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.0', 'tl', 'Ang konsultasyon ng manggagamawal ang magtatakda ng personalized treatment plan — ischedule sa gabing pagdating') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.1', 'tl', 'Ang mga pagkain ay ayurvedic diet na preskribido — kumpirma ang mga dietary restrictions / allergies bago pagdating') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.2', 'tl', 'Ang mga treatment ay nangangailangan ng rest periods — panatilihing magaan ang hapon na schedule') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.3', 'tl', 'Mga winding hill roads — iminumungkahi na huwag kumain ng mabigat bago ang paglalakbay') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.4', 'tl', 'Ang Munnar ay may malamig na klima — iminumungkahi ang paggamit ng layered clothing') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.5', 'tl', 'Ang Kathakali show ay nangangailangan ng advance seat booking — reserve ng hindi bababa sa 48 hrs bago') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.ops_notes.6', 'tl', 'Magbigay ng printed / digital take-home Ayurvedic routine bilang retention touchpoint') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.segment', 'tl', 'Wellness / Phase 3') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.tagline', 'tl', 'Pinamunuan ng manggagamot na Ayurveda, houseboat backwaters at mga burol ng tsaa sa Munnar — idinisenyo para sa mga manlalakbay mula sa Pilipinas.') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
INSERT INTO `content_translations` (`skey`, `lang`, `value`) VALUES ('tour.5.title', 'tl', 'Kerala Ayurveda at Wellness Retreat') ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
/*__END_CONTENT_TRANSLATION_INSERTS__*/




-- ================= END — happy travels! =================
