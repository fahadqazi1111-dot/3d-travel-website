================================================================
  ARCHIPELAGO & CO. — Travel Website (PHP + MySQL/SQLite)
  HOSTINGER DEPLOYMENT GUIDE  —  v7 (release r7)
================================================================

IS VERSION MEIN KYA FIX HAI
---------------------------
 1. Assets 404 FIX: assets/ folder mein self-heal .htaccess guard —
    kuch hosting setups static files (CSS/JS) par 404 dete hain
    (page unstyled/white dikhtha hai). Ye guard usko rokta hai.
 2. CACHE-BUST: sab CSS/JS URLs ab ?v=...-r7 salt ke sath hain —
    purana cached 404/broken response dobara kabhi load nahi hoga.
 3. ZERO-CONFIG: MySQL configure NAHI kiya to bhi site chalega!
    Site khud SQLite mode par chalti hai (sab tours, content,
    Hindi/Filipino translations + admin login pre-loaded).
 4. MySQL AUTO-UPGRADE: agar aap MySQL use karte ho, to purane
    DB mein missing translations table (content_translations)
    khud-ba-khud ban jati hai — phpMyAdmin import ki zaroorat
    NAHI. Hindi/Filipino poora site translate hoga.
 5. Language switch cache FIX: ab pages kabhi stale cached nahi
    milte (Hindi → English → Filipino switching turant effect
    dikhata hai).
 6. Filipino/Hindi header overflow FIX: nav labels compact —
    koi button screen se bahar nahi jata.
 7. Fonts ab ZIP mein included hain (pehle missing thi).
 8. check.php DIAGNOSTIC upgrade: live probe + stray-file scanner.


5-STEP DEPLOY (File Manager)
----------------------------
STEP 1 — PURANA FOLDER SAFAY (important!)
    hPanel > Files > File Manager > public_html kholen.
    Purani files (pehle ke deploys ka malba — purana .htaccess,
    purana index.php, stray folders) DELETE kar dein.
    (Fresh server ho to ye step skip karein.)

STEP 2 — ZIP UPLOAD
    is zip ko public_html ke ANDAR upload karein.

STEP 3 — EXTRACT (overwrite ON)
    zip par right-click > Extract. Path EXACTLY:
        public_html/          <- sab files yahan honi chahiye
        public_html/index.php
        public_html/assets/css/style.css
        public_html/.htaccess
    (Agar files kisi public_html/travora-deploy/ folder ke andar
     chali jayeun to unhe cut karke ek level upar move karein.)

STEP 4 — SITE KHOLIYE
    https://apka-domain/
    Bas. Kuch configure karne ki zaroorat NAHI (SQLite mode).
    Pehli baar purani cache clear karne ke liye browser mein
    HARD-REFRESH karein:  Cmd+Shift+R  (Mac)  /  Ctrl+F5 (Windows)

STEP 5 — CHECK.PHP SE VERIFY (agar kuch ajeeb lage)
    https://apka-domain/check.php
    Sab OK aana chahiye. Jo FAIL ho uska fix page par likha hota
    hai. Ho gaya to check.php ko DELETE kar dein.


MYSQL OPTION (optional — jab aap apna database chahen)
------------------------------------------------------
 hPanel > Databases > MySQL Databases mein database banayein, phir
 File Manager se config.php edit karke sirf ye 2 lines badlein:

    'db_name' => 'u1XXXXXXXX_travora',   // apna DB name
    'db_pass' => 'apna-password',        // apna DB password

 db_host 'localhost' hi rehne dein. Baqi sab automatic:
    - tables pehli request par khud ban jate hain (database.sql
      phpMyAdmin mein import karne ki zaroorat NAHI — lekin agar
      aap chahein to database.sql import bhi kar sakte hain)
    - Hindi/Filipino translations khud seed ho jati hain
    - agar MySQL details ghalat hon to site khud SQLite par
      fallback kar jayegi (white page KABHI nahi aayega)

ADMIN PANEL
-----------
 https://apka-domain/admin
 Default login:  admin / admin123   (Site Settings se badlein)


FILES OVERVIEW
--------------
 index.php / tours.php / tour.php / destinations.php / services.php
 gallery.php / news.php / contact.php / faqs.php   -> 8 public pages
 admin/                                            -> admin panel
 includes/                                         -> shared templates
 assets/                                           -> css/js/img/fonts/audio/video
 local.sqlite                                      -> SQLite DB (zero-config)
 database.sql                                      -> optional MySQL import
 schema.sqlite.sql + includes/seed.php             -> sqlite auto-create
 check.php                                         -> deploy diagnostic
 config.php                                        -> DB settings (OPTIONAL edit)


TROUBLESHOOTING
----------------
 * Page white/unstyled?       -> hard-refresh (Cmd+Shift+R). Phir
                                 check.php kholen aur uska screenshot
                                 rakhein — page khud fix batata hai.
 * assets 404 in console?     -> assets/.htaccess guard deploy hai?
                                 naya ZIP extract karein (overwrite ON).
 * Language switch slow?      -> ab impossible hai (no-cache headers);
                                 phir bhi ho to hard-refresh.
 * Tours khali?               -> SQLite mode use kar rahe ho to pre-loaded
                                 data aata hi hai; MySQL mein tours
                                 khali hon to database.sql import ya
                                 admin se add karein.
 * Admin login?               -> /admin  — admin / admin123
================================================================
