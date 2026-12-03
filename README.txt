============================================================
  ARCHIPELAGO & CO. — PHP + MySQL Travel Website
  Hostinger Deployment Guide (Roman Urdu + English)
============================================================

Ye website 100% PHP + MySQL hai — Hostinger shared hosting par
bina kisi Node.js/Composer ke seedha chalti hai.

---------- PACKAGE CONTENTS ----------
- Frontend : Home (3D flight hero), Tours, Tour detail,
             Destinations, Services, Gallery, News, Contact
- Admin    : /admin  (login, dashboard, enquiries, tours,
             destinations, news, services, FAQs, settings)
- database.sql : MySQL import file (phpMyAdmin ke liye —
             ye file ZIP ke andar bhi shamil hai)

---------- ADMIN LOGIN (default) ----------
URL      : https://apkidomain.com/admin
Username : admin  (baad mein Site Settings se apna
           email bana ke email se bhi login ho sakte hain)
Password : admin123
(Pehli login ke baad Site Settings > Change Password se
password foran change kar lein!)

============================================================
  3 LANGUAGES — FULL SITE TRANSLATION (English / Hindi / Filipino)
============================================================
- Header mein language button hai (globe icon + EN/HI/TL).
  English = default. Hindi + Filipino dono mein POORI SITE
  translate hoti hai — sirf menu/buttons nahi, balke DB ka
  content bhi: tours (title, tagline, day-by-day plan, ops
  notes), destinations, services, FAQs, news bulletin, footer.
- Translations do jagah bake hoti hain:
  1) Static UI strings   → includes/lang/hi.php + tl.php
  2) Database content    → `content_translations` table
     (database.sql import ke sath hi aa jati hai — kuch
      karne ki zaroorat nahi)
- Admin panel mein naya content ENGLISH mein likhein — wo
  English mein live hoga (baked hi/tl translations sirf
  shuruati demo content ke liye hain).
- Language choice 90-din ki cookie mein save rehti hai
  (?lang=hi / ?lang=tl URL par bhi kaam karta hai).

============================================================
  HOSTINGER PAR INSTALL — STEP BY STEP
============================================================

STEP 1 — Database banayein
  a) hPanel > Databases > "MySQL Databases" kholein
  b) Naya MySQL database banayein (naam e.g. u123456_db)
  c) Database user + password note kar lein
     (Hostinger user ka naam database naam jaisa hi hota hai)

STEP 2 — database.sql import karein
  a) hPanel > Databases > "phpMyAdmin" kholein
  b) Apna database select karein (left sidebar)
  c) "Import" tab > Choose File > database.sql > Go
  d) Saari tables + demo content import ho jayengi
     (settings, admin_users, tours, destinations, bulletin,
      services, faqs, enquiries)

STEP 3 — Files upload karein
  a) hPanel > Files > "File Manager" kholein
  b) public_html folder ke ANDAR ye ZIP upload karein
  c) ZIP par right-click > Extract
     (public_html/index.php aisa hona chahiye —
      agar public_html/travora-php/ ban gaya to contents
      ko public_html mein move kar dein)

STEP 4 — config.php update karein
  File Manager mein config.php edit karein — DATABASE
  section mein apne Step-1 ki values dalein:

     'db_name' => 'u123456789_dbname',   // apna DB naam
     'db_user' => 'u123456789_admin',    // apna DB user
     'db_pass' => 'YOUR_DB_PASSWORD',    // apna DB password

  db_host 'localhost' hi rehne dein (Hostinger default).
  base_url '' hi rehne dein (site root par hai to).
  'debug' => false kar dein production ke liye.

STEP 5 — Website kholein
  https://apkidomain.com  → Home page (3D hero + sound)
  https://apkidomain.com/admin/ → Admin panel

============================================================
  ADMIN PANEL — KYA KYA CONTROL HAI
============================================================
- Dashboard   : sab counts + recent enquiries ek nazar mein
- Enquiries   : website ke SAB forms ki queries (status
                filters: New/Read/Replied/Closed, view,
                status change, delete)
- Tours       : signature itineraries — poora day-by-day
                plan editor (day/timing/activity/route/
                transport/stay/meals), image upload,
                price, highlights, ops notes, featured
- Destinations: reel cards (name, country PH/IN, image,
                tags, blurb)
- News        : corridor bulletin cards (policy updates)
- Services    : Travel Info Hub cards
- FAQs        : FAQ accordion entries
- Site Settings:
    * Brand name + tagline (header/footer mein live)
    * WhatsApp number + phone + email (poori site se
      dynamically use hote hain)
    * Cities + desks line
    * HERO SOUND DEFAULT ON/OFF  ← homepage cabin-sound
      default band ho ya on, admin khud set kar sakta hai
    * Footer text + credit + SEO title
    * Admin Account — LOGIN EMAIL/USERNAME change
      (email set karte hi agli login isi email se hogi)
    * Change password

============================================================
  IMPORTANT NOTES
============================================================
1. Uploads: admin se images upload karne par uploads/
   folder mein save hoti hain (auto-create ho jata hai).
2. Sound: hero cabin-sound browsers ko pehle user gesture
   chahiye hota hai — jab tak visitor click/scroll nahi
   karta, sound button par tap karke enable hota hai
   (ye browser policy hai, bug nahi).
3. Phone/email/WhatsApp sirf Site Settings se aate hain —
   wahan change karein, poori site par update ho jayega.
4. Agar site subfolder mein rakhi hai (e.g. /site) to
   config.php mein 'base_url' => '/site' kar dein.
5. PHP version: Hostinger hPanel > PHP Configuration —
   PHP 8.0+ select karein (8.1/8.2 best).

Troubleshooting:
- "Database connection failed" → config.php credentials
- Blank page → hPanel PHP log ya debug true karke dekhein
- Images upload fail → uploads/ folder permission 755

DEPLOY KE BAAD SITE KHALI / UNSTYLED DIKHE?
============================================================
Browser mein kholo:  https://apka-domain/check.php

Ye self-check page batayega exactly kya galat hai:
 1. PHP version + extensions
 2. Database connect + tables import (database.sql)
 3. Har zaroori file (style.css, JS, images, audio) server par hai ya nahi
    — agar style.css MISSING dikhe to naya ZIP upload karke File Manager
    mein Extract karein (overwrite ON)
 4. BASE_URL sahi hai ya nahi (domain root par khali hona chahiye)
 5. LIVE CSS RESPONSE TEST — server khud apne CSS link ko fetch karke
    confirm karta hai ki browser ko asli CSS mil rahi hai (na ke HTML).
    Agar yahan FAIL dikhe: assets/ folder public_html ke andar poora
    extract nahi hua — ZIP dobara Extract karein (overwrite ON).

Sab OK hone ke baad check.php DELETE kar dein.

IMPORTANT: ZIP File Manager mein extract karte waqt poora content
public_html ke ANDAR seedha aana chahiye (na ke ek aur folder ke andar).
Extract ke baad public_html/index.php + public_html/assets/... aise
dikhna chahiye. Sabse common galti: assets folder ka adhoora move hona —
page khulta hai lekin design bilkul kachcha (white + purple plane)
dikhta hai. File Manager mein "Extract to ." use karein aur baad mein
check.php se confirm karein.

Happy travels!
============================================================
