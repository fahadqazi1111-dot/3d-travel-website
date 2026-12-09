<?php
/**
 * ============================================================
 *  CONTENT TRANSLATIONS SEED (Hindi + Filipino)
 * ============================================================
 *  MySQL auto-upgrade: agar hosting DB mein content_translations
 *  table missing ho (purana database.sql import), to db.php is
 *  file se table banata aur seed karta hai — phpMyAdmin ki zaroorat
 *  nahi. Sirf production upgrade ke liye; sqlite local.sqlite pehle
 *  se seeded hai.
 * ============================================================
 */

function aco_ct_seed_rows(): array
{
    return [
        'dest.1.blurb' => [
            'hi' => 'राजधानी गेटवे — इन्ट्रामुरोस के स्पेनिश-युग की दीवारें, फोर्ट सैंटियागो और मनीला बे सनसेट, बीच में मकाटी मॉल-हॉपिंग। अधिकांश भारतीय यात्राएं यहां द्वीर दौरे से पहले यहां ठहरती हैं।',
            'tl' => 'Ang kabisang tarikan — mga pader ng panahon ng Kastila sa Intramuros, Fort Santiago at mga paglubog ng araw sa Manila Bay, na may mall-hopping sa Makati sa pagitan. Karamihan ng biyahe mula sa India ay dito nagsisimula bago ang paglalakad sa mga isla.',
        ],
        'dest.1.name' => [
            'hi' => 'मनीला',
            'tl' => 'Manila',
        ],
        'dest.1.tags.0' => [
            'hi' => 'हेरिटेज',
            'tl' => 'Heritage',
        ],
        'dest.1.tags.1' => [
            'hi' => 'सिटी ब्रेक्स',
            'tl' => 'Paglalakbay sa lungsod',
        ],
        'dest.1.tags.2' => [
            'hi' => 'शॉपिंग',
            'tl' => 'Shopping',
        ],
        'dest.2.blurb' => [
            'hi' => 'चार किलोमीटर लंबे वाइट बीच का चाप, पराव सनसेट सेल्स और पुका शेल और क्रिस्टल कोव तक द्वीर दौरा। क्लासिक बीच एड-ऑन, मनीला से एक छोटी उड़ान।',
            'tl' => 'Ang apat-na-kilometrong White Beach arc, paraw sunset sails at island-hopping sa Puka Shell at Crystal Cove. Ang klasikong dagdag na beach, isang maikli na lipad mula sa Manila.',
        ],
        'dest.2.name' => [
            'hi' => 'बोराके',
            'tl' => 'Boracay',
        ],
        'dest.2.tags.0' => [
            'hi' => 'बीचेस',
            'tl' => 'Beaches',
        ],
        'dest.2.tags.1' => [
            'hi' => 'द्वीर-दौरा',
            'tl' => 'Paglalakbay sa mga isla',
        ],
        'dest.2.tags.2' => [
            'hi' => 'सनसेट्स',
            'tl' => 'Sunsets',
        ],
        'dest.3.blurb' => [
            'hi' => 'कयाक से बड़े और छोटे लैगून, सीक्रेट बीच का लो-टाइड पासेज और कायांग — जिसे अक्सर एशिया की सबसे साफ झील कहा जाता है। हम टाइड चार्ट के आसपास अनुक्रमित करते हैं, जो हमारा विशिष्ट प्रकृति और फोटोग्राफी गंतव्य है।',
            'tl' => 'Mga lagoon ng Big at Small sa bangka, Secret Beach\'s low-tide passage at Kayangan — madalas tinatawag na pinakamalinaw na lawa sa Asia. Ang signature nature-and-photography destination na naka-sequence sa tide charts.',
        ],
        'dest.3.name' => [
            'hi' => 'पलावान — एल निडो और कोरोन',
            'tl' => 'Palawan — El Nido & Coron',
        ],
        'dest.3.tags.0' => [
            'hi' => 'लैगून्स',
            'tl' => 'Lagoons',
        ],
        'dest.3.tags.1' => [
            'hi' => 'स्नोर्कलिंग',
            'tl' => 'Snorkeling',
        ],
        'dest.3.tags.2' => [
            'hi' => 'फोटोग्राफी',
            'tl' => 'Potograpiya',
        ],
        'dest.4.blurb' => [
            'hi' => 'सेबु पर कावासन फॉल्स कैनियनिंग और ओस्लोब के व्हेल शार्क; बोहोल पर चॉकलेट हिल्स, टार्शियर और लोबोक नदी क्रूज़ — दो द्वीप जिन्हें दो घंटे की फास्टक्राफ्ट द्वारा जोड़ा गया है।',
            'tl' => 'Canyoneering sa Kawasan Falls at mga whale shark sa Oslob sa Cebu; ang Chocolate Hills, mga tarsier at cruise sa Ilog Loboc sa Bohol — dalawang pulo na pinag-uugnay ng dalawang-oras na fastcraft.',
        ],
        'dest.4.name' => [
            'hi' => 'सेबु और बोहोल',
            'tl' => 'Cebu at Bohol',
        ],
        'dest.4.tags.0' => [
            'hi' => '冒险',
            'tl' => 'Adbentura',
        ],
        'dest.4.tags.1' => [
            'hi' => '野生动物',
            'tl' => 'Wildlife',
        ],
        'dest.4.tags.2' => [
            'hi' => '传统',
            'tl' => 'Pamanang Kultural',
        ],
        'dest.5.blurb' => [
            'hi' => 'सर्फिंग द्वीप — क्लाउड 9 के ब्रेक्स, नेकेड और गुयाम तक द्वीप-हॉपिंग, और तालाब के किनारे के साथ रोड। फिलीपींस के दोबारा आने वाले यात्रियों के लिए धीमी यात्रा एड-ऑन के रूप में सबसे अच्छा।',
            'tl' => 'Ang pulo ng surf — mga waves sa Cloud 9, island-hopping patungo sa Naked at Guyam, at mga linya ng lagoon na puno ng niyog. Pinakamabisa bilang isang slow-travel add-on para sa mga umuulit na bisita sa Pilipinas.',
        ],
        'dest.5.name' => [
            'hi' => 'सियार्गाओ',
            'tl' => 'Siargao',
        ],
        'dest.5.tags.0' => [
            'hi' => '冲浪',
            'tl' => 'Surf',
        ],
        'dest.5.tags.1' => [
            'hi' => '慢旅行',
            'tl' => 'Mabagal na paglalakbay',
        ],
        'dest.5.tags.2' => [
            'hi' => '岛屿',
            'tl' => 'Mga Pulo',
        ],
        'dest.6.blurb' => [
            'hi' => 'कुमारकोम में चिकित्सक-नेतृत्व वाला आयुर्वेद, हाउसबोट बैकवाटर और मुन्नार के चाय के पहाड़ — फिलीपीनो यात्रियों के लिए बनाया गया एक वास्तविक रिट्रीट सर्किट, जो भारत e-टूरिस्ट मार्ग पर है।',
            'tl' => 'Ayurveda na pinamunuan ng mga manggagamot sa Kumarakom, mga houseboat sa backwaters at mga burol ng tsaa sa Munnar — isang tunay na circuit ng retreat na inilikha para sa mga manlalakbay na Pilipino sa ruta ng India e-Tourist.',
        ],
        'dest.6.name' => [
            'hi' => 'केरल वेलनेस और आयुर्वेद',
            'tl' => 'Kerala Wellness at Ayurveda',
        ],
        'dest.6.tags.0' => [
            'hi' => '阿育吠陀',
            'tl' => 'Ayurveda',
        ],
        'dest.6.tags.1' => [
            'hi' => 'बैकवाटर्स',
            'tl' => 'Mga ilog at lawa',
        ],
        'dest.6.tags.2' => [
            'hi' => '健康',
            'tl' => 'Kalusugan',
        ],
        'dest.7.blurb' => [
            'hi' => 'दिल्ली, आगरा और जयपुर — ताज महल के सूर्योदय के आसपास टाइम किया गया मुगल-और-राजपुत क्लासिक। वाराणसी के साथ विस्तारण यात्रियों द्वारा एक आध्यात्मिक लेग जोड़ने के लिए।',
            'tl' => 'Delhi, Agra at Jaipur — ang klasikong Mughal-and-Rajput na naka-timelyo sa paligid ng isang bukang-liwayway sa Taj Mahal. Maaaring palawigin kasama ang Varanasi para sa mga manlalakbay na nagdaragdag ng isang spiritual leg.',
        ],
        'dest.7.name' => [
            'hi' => 'गोल्डन ट्रायंगल',
            'tl' => 'Golden Triangle',
        ],
        'dest.7.tags.0' => [
            'hi' => '传统',
            'tl' => 'Pamanang Kultural',
        ],
        'dest.7.tags.1' => [
            'hi' => '标志性印度',
            'tl' => 'Ikonikong India',
        ],
        'dest.7.tags.2' => [
            'hi' => '5-7天',
            'tl' => '5–7 na araw',
        ],
        'dest.8.blurb' => [
            'hi' => 'त्रिवेणी घाट पर गंगा आरती, नदी किनारे के योग आश्रम और हिमालय की पहाड़ियों के फुटट्रेल — भारत का योग राजधानी, दिल्ली से एक आसान विस्तार।',
            'tl' => 'Ganga aarti sa Triveni Ghat, mga yoga ashram sa tabing-ilog at mga trak sa Himalayan foothills — ang kabisera ng yoga ng India, isang madaling extension mula sa Delhi.',
        ],
        'dest.8.name' => [
            'hi' => 'रिशिकेश और आध्यात्मिक सर्किट',
            'tl' => 'Rishikesh at Mga Spiritual na Circuit',
        ],
        'dest.8.tags.0' => [
            'hi' => '瑜伽',
            'tl' => 'Yoga',
        ],
        'dest.8.tags.1' => [
            'hi' => '精神',
            'tl' => 'Espesyal na espirituwal',
        ],
        'dest.8.tags.2' => [
            'hi' => '喜马拉雅',
            'tl' => 'Himalayas',
        ],
        'dest.9.blurb' => [
            'hi' => 'वेलांकन्नी की गुड हेल्थ ऑफ अवर लेडी बेसिलिका और चेन्नई और केरल में सेंट थॉमस साइट्स — फिलीपीनो कैथोलिक यात्रियों के लिए लंबे समय से परिचित तीर्थयात्रा मार्ग।',
            'tl' => 'Basilica of Our Lady of Good Health sa Velankanni at ang mga site ni St. Thomas sa buong Chennai at Kerala — mga ruta ng pilgrimahe na matagal nang familiar sa mga manlalakbay na Katolikong Pilipino.',
        ],
        'dest.9.name' => [
            'hi' => 'विश्वास सर्किट',
            'tl' => 'Mga Circuit ng Pananampalataya',
        ],
        'dest.9.tags.0' => [
            'hi' => '朝圣',
            'tl' => 'Pilgrimahe',
        ],
        'dest.9.tags.1' => [
            'hi' => '传统',
            'tl' => 'Pamanang Kultural',
        ],
        'dest.9.tags.2' => [
            'hi' => 'दक्षिण भारत',
            'tl' => 'Timog India',
        ],
        'faq.1.answer' => [
            'hi' => 'हाँ। भारतीय पासपोर्ट धारकों को फिलीपीन्स में 14 दिवसीय वीजा-मुक्त प्रवेश DFA MC 2025-003 के तहत मिलता है, आगमन के 72 घंटे के भीतर eTravel पंजीकरक अनिवार्य है। लंबे ठहराव e-वीजा प्रक्रिया के माध्यम से रूट करते हैं। हम हर बुकिंग से पहले फिलीपीन्स डीएफए के खिलाफ इसे फिर से सत्यापित करते हैं।',
            'tl' => 'Oo. Mga may-ari ng pasaporte ng India ay makakakuha ng 14-araw na visa-free entry sa Pilipinas sa ilalim ng DFA MC 2025-003, na may mandatory na eTravel registration loob sa 72 oras pagdating. Mas mahabang pagbabawas ay dumadaan sa e-visa process. Nai-reverify nito ng aming Philippine bago bawat booking.',
        ],
        'faq.1.question' => [
            'hi' => 'क्या फिलीपीन्स भारतीय पासपोर्ट धारकों के लिए वास्तव में वीजा-मुक्त है?',
            'tl' => 'Totoo bang visa-free ang Pilipinas para sa mga may-ari ng pasaporte ng India?',
        ],
        'faq.2.answer' => [
            'hi' => 'हाँ। एयर इंडिया ने अक्टूबर 2025 में पहली बार दिल्ली-मनीला सेवा शुरू की। सिंगापुर, बैंकॉक या कुआलालंपुर के माध्यम से एक-स्टॉप रूटिंग सीबू जैसे दक्षिणी प्रवेश के लिए अभी भी उपयोगी हैं। हमारे फ्लाइट्स गाइड अंतरराष्ट्रीय लेग के आसपास घरेलू हॉप्स (कैटिकलान, लियो, बुसुआंगा) को सीक्वेंस करता है।',
            'tl' => 'Oo. Air India ang nag-launch ng unang non-stop Delhi–Manila service noong Oktubre 2025. One-stop routings via Singapore, Bangkok o Kuala Lumpur ay patuloy na mahalaga para sa mga southern entries tulad ng Cebu. Ang aming flights guide ay nag-sequence ng mga domestic hops (Caticlan, Lio, Busuanga) sa palibot ng international leg mo.',
        ],
        'faq.2.question' => [
            'hi' => 'क्या भारत से फिलीपीन्स के लिए सीधा फ्लाइट है?',
            'tl' => 'May tuwingan na flight mula India patungong Pilipinas?',
        ],
        'faq.3.answer' => [
            'hi' => 'फिलिपिनो नागरिकों के लिए एक मुफ्त 30-दिवसीय डबल-एंट्री ई-टूरिस्ट वीजा अगस्त 2025 से जुलाई 2026 तक पायलट के रूप में चला। उस पायलट विंडो बंद हो गया है, इसलिए वर्तमान में मानक भारतीय ई-वीजा प्रक्रिया लागू होती है — हम बुकिंग से पहले आधिकारिक एमईए स्रोतों के साथ लाइव नियम की पुष्टि करते हैं।',
            'tl' => 'Isang libreng 30-araw na double-entry e-Tourist visa para sa mga Filipino nationals ay naging pilot mula Agosto 2025 hanggang Hulyo 2026. Ang pilot window na iyan ay naka-close, kaya ang standard na Indian e-Visa processing ay kasalukuyang nangyayari — kinukumpirma namin ang live rule sa opisyal na MEA sources bago mag-book.',
        ],
        'faq.3.question' => [
            'hi' => 'क्या फिलिपिनो भारत के लिए वीजा की आवश्यकता है?',
            'tl' => 'Kailangan ba ng visa ang mga Pilipino para sa India?',
        ],
        'faq.4.answer' => [
            'hi' => 'हमारे प्रकाशित ग्राउंड पैकेज व्यक्ति के लिए ₹78,000 से ₹95,000 (6–7 दिन, जुड़वां शेयरिंग) चलते हैं, जो ठहरने, निजी ट्रांसफर, गाइड किए गए दिनों और सूचीबद्ध भोजन को कवर करते हैं। प्रीमियम हनीमून सर्किट ₹1.35 लाख है। अंतरराष्ट्रीय फ्लाइट्स अलग से वास्तविक लागत पर क्वोट की जाती हैं।',
            'tl' => 'Ang aming published na ground packages ay mula ₹78,000 hanggang ₹95,000 bawat tao (6–7 araw, twin sharing) na nag-a-cover ng mga stay, private transfers, guided days at naka-listang meals. Ang premium honeymoon circuit ay ₹1.35 lakh. Ang mga international flights ay na-quote nang hiwalay sa totoong presyo.',
        ],
        'faq.4.question' => [
            'hi' => 'भारत से फिलीपीन्स की 7 दिवसीय यात्रा कितनी कीमत की होती है?',
            'tl' => 'Magkano ang halaga ng 7-araw na trip sa Pilipinas mula India?',
        ],
        'faq.5.answer' => [
            'hi' => 'हाँ — भोजन की व्यवस्था हमारी ऑप्स शीट में लिखी जाती है और हर योजना पर होटलों और गाइड्स से 24 घंटे पहले पुष्टि कर ली जाती है। यह हमारी ग्राउंड-पार्टनर ब्रीफिंग में एक मानक फील्ड है, न कि आपको लड़ना पड़ने वाला एक विशेष अनुरोध।',
            'tl' => 'Oo — ang mga inuming flag ay nakalagay sa aming ops sheet at nakumpirma sa mga hotel at guide 24 oras bago ang bawat itinerary. Ito ay isang standard na field sa aming ground-partner briefings, hindi isang special request na kailangan mong harapin.',
        ],
        'faq.5.question' => [
            'hi' => 'क्या आप शाकाहारी, जैन या हलाल भोजन की आवश्यकताओं को पूरा कर सकते हैं?',
            'tl' => 'Kayo ba ang mag-aalaga ng mga kinakailangan para sa vegetarian, Jain o Halal na pagkain?',
        ],
        'faq.6.answer' => [
            'hi' => 'दिसंबर से अप्रैल तक द्वीपों पर सूखा मौसम रहता है। नवंबर से फरवरी तक एल निडो-कोरन बोट यात्रा झझट वाली हो सकती है, इसलिए हम उस सीजन में फ्लाइट विकल्प की सलाह देते हैं। बोराके का मौसम वर्ष भर अच्छा रहता है, और ट्रांसफर में मौसमी बफर शामिल होते हैं।',
            'tl' => 'Disyembre hanggang Abril ang panahon ng tag-araw sa buong kapuluan. Mahirap ang biyahe sa El Nido–Coron mula Nobyembre hanggang Pebrero, kaya inirerekomenda namin ang opsyon ng eroplano sa panahong iyon. Maganda ang Boracay buong taon may mga weather buffer na idinagdag sa mga transfer.',
        ],
        'faq.6.question' => [
            'hi' => 'भारत से फिलीपींस का सबसे अच्छा समय कब होता है?',
            'tl' => 'Anong oras ng taon ang pinakamainam para magbisita sa Pilipinas mula sa India?',
        ],
        'faq.7.answer' => [
            'hi' => 'व्हाट्सएप्स-पहल। फ्लाइट तक आपके योजना बनाने से लेकर घर लौटने तक काम के घंटों के भीतर ही एक ही थ्रेड में जवाब मिलता है, और यात्रा के दौरान 24/7 ग्राउंड लाइन भी उपलब्ध रहती है। भुगतान INR (भारत पक्ष) या PHP (फिलीपींस पक्ष) में होता है।',
            'tl' => 'Unahang gamitin ang WhatsApp. Mga sagot ang makikita mo sa loob ng oras ng pagtatrabaho sa parehong thread mula sa pagpaplano hanggang sa iyong pagbalik sa eroplano, may 24/7 ground line habang naglalakbay. Ang mga bayad ay naaayon sa INR (India-side) o PHP (Philippines-side).',
        ],
        'faq.7.question' => [
            'hi' => 'क्वेरी और सपोर्ट वास्तव में कैसे काम करता है?',
            'tl' => 'Paano talaga nagtatrabaho ang mga tanong at suporta?',
        ],
        'faq.8.answer' => [
            'hi' => 'हाँ — मनीला-क्लार्क ऑपरेशन वाले IT/ITES कंपनियों के लिए एक डिडिकेटेड B2B फनल के माध्यम से: ऑफसाइट्स और इन्सेंटिव ट्रिप्स, फ्लाइट और होटल ब्लॉक, ग्रुप eTravel और वीजा डॉक्यूमेंटेशन, और नामांकित अकाउंट मैनेजर के साथ प्रतिक्रिया SLA।',
            'tl' => 'Oo — sa pamamagitan ng isang dedicated B2B funnel para sa IT/ITES na may Manila–Clark operations: offsites at incentive trips, flight at hotel blocks, group eTravel at visa documentation, at isang named account manager na may response SLAs.',
        ],
        'faq.8.question' => [
            'hi' => 'क्या आप कॉर्पोरेट और MICE यात्रा का प्रबंधन करते हैं?',
            'tl' => 'Kayo ba ang nag-aalaga ng corporate at MICE travel?',
        ],
        'news.1.facts.0' => [
            'hi' => 'भारतीय पासपोर्ट धारक DFA MC 2025-003 के तहत 14 दिवसीय वीजा-मुक्त प्रवेश पाते हैं',
            'tl' => 'Mga may-ari ng Indian passport ay nakakatanggap ng 14-araw na walang visa entry sa ilalim ng DFA MC 2025-003',
        ],
        'news.1.facts.1' => [
            'hi' => 'आगमन से 72 घंटे पहले eरेजिस्ट्रेशन अनिवार्य है — प्रिंटेड QR के साथ रखें',
            'tl' => 'Kailangan ang eTravel registration sa loob ng 72 oras bago dumating — dalhin ang naka-print na QR',
        ],
        'news.1.facts.2' => [
            'hi' => 'लंबे ठहराव के लिए फिलीपीनी e-वीजा प्रक्रिया का मार्ग; पासपोर्ट वैधता 6+ महीने',
            'tl' => 'Mahabang pagbisita ay sa pamamagitan ng Philippine e-visa process; passport validity 6+ buwan',
        ],
        'news.1.kicker' => [
            'hi' => 'नीति जांच · भारत → फिलीपींस',
            'tl' => 'Policy check · India → Pilipinas',
        ],
        'news.1.title' => [
            'hi' => 'क्या फिलीपींस भारतीयों के लिए वास्तव में वीजा-मुक्त है?',
            'tl' => 'Totoo ba na walang visa para sa mga Indian sa Pilipinas?',
        ],
        'news.2.facts.0' => [
            'hi' => 'अक्टूबर 2025 में एयर इंडिया ने दिल्ली-मनीला सेवा शुरू की',
            'tl' => 'Air India ang nag-launch ng unang non-stop Delhi–Manila service noong Oktubre 2025',
        ],
        'news.2.facts.1' => [
            'hi' => 'यह नॉन-स्टॉप फ्लाइट सिंगापोर / बैंकॉक हब स्टॉप पूरी तरह हटा देती है',
            'tl' => 'Ang non-stop leg ay buong-tanggal ang usual Singapore / Bangkok hub stop',
        ],
        'news.2.facts.2' => [
            'hi' => 'दक्षिणी मार्ग CEB (सेबू) के माध्यम से अभी भी एक-स्टॉप एशियाई हब्स से अच्छी तरह जुड़ते हैं',
            'tl' => 'Ang mga southern route ay maganda pa rin na konekta sa pamamagitan ng CEB (Cebu) na may isang-stop Asian hubs',
        ],
        'news.2.kicker' => [
            'hi' => 'कनेक्टिविटी · दिल्ली → मनीला',
            'tl' => 'Pagkakakonekta · Delhi → Manila',
        ],
        'news.2.title' => [
            'hi' => 'पहला नॉन-स्टॉप भारत-फिलीपींस फ्लाइट उड़ रहा है',
            'tl' => 'Ang unang non-stop India–Pilipinas flight ay naglilipad na',
        ],
        'news.3.facts.0' => [
            'hi' => 'मुफ्त 30 दिवसीय डबल-एंट्री e-टूरिस्ट पायलट अगस्त 2025 – जुलाई 2026 तक चला',
            'tl' => 'Ang libreng 30-araw na double-entry e-Tourist pilot ay nagtagpo sa Ago 2025 – Hul 2026',
        ],
        'news.3.facts.1' => [
            'hi' => 'वह पायलट विंडो अब बंद हो गया है; मानक भारतीय e-वीजा प्रक्रिया लागू होती है',
            'tl' => 'Na-close na ang pilot window; ang standard Indian e-Visa processing ay nag-apply',
        ],
        'news.3.facts.2' => [
            'hi' => 'हर बुकिंग से पहले हम वीजा नियमों की आधिकारिक MEA स्रोतों के खिलाफ फिर से जांच करते हैं',
            'tl' => 'Kami ay reverify ang visa rules laban sa opisyal na MEA sources bago bawat booking',
        ],
        'news.3.kicker' => [
            'hi' => 'नीति जांच · फिलीपींस → भारत',
            'tl' => 'Policy check · Pilipinas → India',
        ],
        'news.3.title' => [
            'hi' => 'फिलीपीन नागरिकों के लिए मुफ्त 30 दिवसीय e-टूरिस्ट वीजा',
            'tl' => 'Libreng 30-araw na e-Tourist visa para sa mga Filipino',
        ],
        'setting.brand_tagline' => [
            'hi' => 'भारत ⇄ फिलीपींस यात्रा विशेषज्ञ',
            'tl' => 'India ⇄ Pilipinas Travel Specialist',
        ],
        'setting.cities' => [
            'hi' => 'नई दिल्ली · मनीला',
            'tl' => 'New Delhi · Manila',
        ],
        'setting.desks_line' => [
            'hi' => 'नई दिल्ली · मनीला में डेस्क्स · सोम-शनि, 9:30–19:00 IST · व्हाट्सएप जवाब 21:00 IST तक',
            'tl' => 'Desks sa New Delhi · Manila · Mon–Sat, 9:30–19:00 IST · WhatsApp replies hanggang 21:00 IST',
        ],
        'setting.footer_about' => [
            'hi' => 'भारत ⇄ फिलीपींस कॉरिडोर के लिए बुटीक यात्रा विशेषज्ञ — लेजर, हनीमून, वेलनेस और कॉर्पोरेट यात्राएं, दोनों दिशाओं में।',
            'tl' => 'Ang boutique travel specialist para sa India ⇄ Pilipinas corridor — leisure, honeymoon, wellness at corporate journeys, parehong direksyon.',
        ],
        'setting.footer_credit' => [
            'hi' => 'IATA-प्रमाणित टिकटिंग पार्टनर · DOT-प्रमाणित ग्राउंड हैंडलर · वीजा नियमों की DFA / MEA स्रोतों के खिलाफ मासिक रूप से फिर से जांच।',
            'tl' => 'IATA-accredited ticketing partners · DOT-accredited ground handlers · visa rules reverified buwanan laban sa DFA / MEA sources.',
        ],
        'setting.meta_title' => [
            'hi' => 'भारत ⇄ फिलीपींस यात्रा विशेषज्ञ — वीजा-मुक्त यात्राएं, सीधी दिल्ली-मनीला फ्लाइट्स',
            'tl' => 'India ⇄ Pilipinas Travel Specialist — Visa-Free Trips, Direct Delhi–Manila Flights',
        ],
        'svc.1.body' => [
            'hi' => 'दोनों दिशाओं के लिए लिविंग पिलर मार्गदर्शन — एक ब्लॉग पोस्ट नहीं जिसका प्रकाशन तिथि भूल गए हैं।',
            'tl' => 'Gabay na matibay para sa parehong direksyon — hindi isang blog post na may nakalimutang petsa ng publikasyon.',
        ],
        'svc.1.points.0' => [
            'hi' => 'फिलीपीन्स के लिए eTravel QR, आगमन से 72 घंटे पहले पंजीकृत',
            'tl' => 'eTravel QR para sa Pilipinas, naka-register ≤72 oras b dumating',
        ],
        'svc.1.points.1' => [
            'hi' => 'भारतीय और फिलिपिनो पासपोर्ट के लिए वीजा-मुक्त बनाम e-वीजा नियम, हर महीने फिर से सत्यापित',
            'tl' => 'Mga patakaran para sa visa-free at e-visa para sa mga pasaporte ng India at Pilipinas, bawalang na-reverify bawat buwan',
        ],
        'svc.1.points.2' => [
            'hi' => 'इमिग्रेशन पर आगे के टिकट, होटल वाउचर और यात्रा बीमा जांच',
            'tl' => 'Pag-check ng mga onward ticket, voucher sa hotel at travel insurance sa immigration',
        ],
        'svc.1.title' => [
            'hi' => 'वीजा और प्रवेश आवश्यकताएं',
            'tl' => 'Mga Kinakailangan sa Visa at Pagpasok',
        ],
        'svc.2.body' => [
            'hi' => 'कॉरिडोर वास्तव में कैसे उड़ता है — नॉन-स्टॉप ध्वजांक लेग से लेकर द्वीप की कूद तक।',
            'tl' => 'Paano talaga nag-uugnay ang koridor — mula sa hindi-stop na flagship leg hanggang sa mga island hop.',
        ],
        'svc.2.points.0' => [
            'hi' => 'दिल्ली ⇄ मनीला के लिए नॉन-स्टॉप; मुंबई और दक्षिणी शहरों से एशियाई हब्स के माध्यम से CEB में',
            'tl' => 'Hindi-stop na Delhi ⇄ Manila; Mumbai at mga lungsod sa timog via Asian hubs patungong CEB',
        ],
        'svc.2.points.1' => [
            'hi' => 'डोमेस्टिक हॉप्स: MNL → कैटिकलान/कालिबो (बोराके), लियो (एल निडो), USU (कोरोन)',
            'tl' => 'Mga lokal na paglilibot: MNL → Caticlan/Kalibo (Boracay), Lio (El Nido), USU (Coron)',
        ],
        'svc.2.points.2' => [
            'hi' => 'सीबू → बोहोल फेरी सीक्वेंसिंग, चोटी के मौसम में सीट ब्लॉक (दिसम्बर–फरवरी, अप्रैल–मई)',
            'tl' => 'Pagsunod ng ferry mula Cebu → Bohol may peak-season seat blocks (Disyembre–Pebrero, Abril–Mayo)',
        ],
        'svc.2.title' => [
            'hi' => 'फ्लाइट्स और कनेक्टिविटी',
            'tl' => 'Mga Paglipad at Pag-uugnay',
        ],
        'svc.3.body' => [
            'hi' => 'पारदर्शी, स्रोत-आधारित संख्याएं — हर पैकेज पर प्रकाशित होने वाली शुरुआती कीमतें।',
            'tl' => 'Transparent, may pinagmulang mga numero — mula-sa presyo sa bawat package na nai-publish namin.',
        ],
        'svc.3.points.0' => [
            'hi' => 'जुड़वां शेयरिंग पर व्यक्ति के लिए 6–7 दिवसीय ग्राउंड पैकेज ₹78,000–₹95,000 से',
            'tl' => '6–7 araw na ground packages mula ₹78,000–₹95,000 bawat tao sa twin sharing',
        ],
        'svc.3.points.1' => [
            'hi' => 'प्रीमियम हनीमून सर्किट ₹1.35 लाख; केरल वेलनेस ₹65,000 से',
            'tl' => 'Premium honeymoon circuits ₹1.35 lakh; Kerala wellness mula ₹65,000',
        ],
        'svc.3.points.2' => [
            'hi' => 'अंतरराष्ट्रीय फ्लाइट्स वास्तविक लागत पर बिल की जाती हैं; INR या PHP निपटान, ड्युल कोट्स',
            'tl' => 'Mga international flights binili sa totoong presyo; settlement sa INR o PHP, dual quotes',
        ],
        'svc.3.title' => [
            'hi' => 'लागत और बजट गाइड',
            'tl' => 'Mga Gabay sa Halaga at Badyet',
        ],
        'svc.4.body' => [
            'hi' => 'सीज़ोनैलिटी जो यात्रा-योजनाओं को बदलती है, न कि मौसम के पूर्वानुमान पर मौसम के आइकन।',
            'tl' => 'Seasonality na nagbabago sa mga itinerary, hindi lamang mga weather icon sa isang forecast.',
        ],
        'svc.4.points.0' => [
            'hi' => 'फिलीपीन्स द्वीपों में दिसम्बर–अप्रैल सूखा मौसम; जनवरी में सिनुलोग त्योहार का विंडो',
            'tl' => 'Disyembre–Abril na dry season sa mga isla ng Pilipinas; Sinulog festival window sa Enero',
        ],
        'svc.4.points.1' => [
            'hi' => 'एल निडो → कोरोन बोट लेग रफ नवम्बर–फरवरी चलते हैं — हम फ्लाइट विकल्प पर स्विच करते हैं',
            'tl' => 'El Nido → Coron boat legs mag-habang Nov–Feb — ginagawa naming switch sa flight option',
        ],
        'svc.4.points.2' => [
            'hi' => 'केरल वेलनेस सीजन सितम्बर–मार्च; हिल-स्टेशन की रातें ठंडी रहती हैं, लेयर पैक करें',
            'tl' => 'Kerala wellness season Setyembre–Marso; malamig ang gabi sa hill-station, magdala ng layers',
        ],
        'svc.4.title' => [
            'hi' => 'यात्रा करने का सबसे अच्छा समय',
            'tl' => 'Panahon ng Pinakamainam na Pagbisita',
        ],
        'tour.1.best_for' => [
            'hi' => 'पहली बार आने वाले, परिवार और आराम से यात्रा करने वाले जो एक यात्रा में शहर + क्लासिक बीच चाहते हैं।',
            'tl' => 'Mga unang bisita, pamilya, at mga manlalakbay na naghahanap ng lungsod + klasikong beach sa isang biyahe.',
        ],
        'tour.1.day.0.activity' => [
            'hi' => 'निनॉय अक्विनो इंटरनेशनल एयरपोर्ट (MNL) पर आगमन। स्थानीय प्रतिनिधि द्वारा मिलना और स्वागत, निजी ट्रांसफर से होटल, चेक-इन। स्वागत ब्रीफिंग + रात्रिभोज।',
            'tl' => 'Pagdating sa Ninoy Aquino Intl Airport (MNL). Pagkikita at pagbati ng local rep, private transfer sa hotel, check-in. Welcome briefing + dinner.',
        ],
        'tour.1.day.0.route' => [
            'hi' => 'MNL एयरपोर्ट → मनीला होटल',
            'tl' => 'MNL Airport → Manila hotel',
        ],
        'tour.1.day.0.stay' => [
            'hi' => 'मनीला होटल [पुष्टि] (4-स्टार, शहर का केंद्र)',
            'tl' => 'Manila hotel [confirm] (4-star, city center)',
        ],
        'tour.1.day.0.timing' => [
            'hi' => 'दोपहर',
            'tl' => 'Hapon',
        ],
        'tour.1.day.0.transport' => [
            'hi' => 'निजी वैन, ~45–60 मिनट (ट्रैफिक पर निर्भर)',
            'tl' => 'Private van, ~45–60 min ( depende sa trapiko)',
        ],
        'tour.1.day.1.activity' => [
            'hi' => 'मनीला शहर दौरा: इन्ट्रामुरोस वाल्ड सिटी, फोर्ट सैंटियागो, सैन अगुस्टिन चर्च, रिज़ाल पार्क। दोपहर शॉपिंग के लिए फ्री (ग्रीनबेल्ट / SM मॉल ऑफ एशिया)।',
            'tl' => 'Manila city tour: Intramuros walled city, Fort Santiago, San Agustin Church, Rizal Park. Hapon libre para sa shopping (Greenbelt / SM Mall of Asia).',
        ],
        'tour.1.day.1.route' => [
            'hi' => 'मनीला शहर सर्किट',
            'tl' => 'Manila city circuit',
        ],
        'tour.1.day.1.stay' => [
            'hi' => 'मनीला होटल',
            'tl' => 'Manila hotel',
        ],
        'tour.1.day.1.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Full day',
        ],
        'tour.1.day.1.transport' => [
            'hi' => 'अंग्रेजी बोलने वाले गाइड के साथ निजी ए/सी वाहन',
            'tl' => 'Private A/C vehicle na may English-speaking guide',
        ],
        'tour.1.day.2.activity' => [
            'hi' => 'चेक-आउट, डोमेस्टिक टर्मिनल में ट्रांसफर, फ्लाइट MNL → कैटिक्लैन (कालीबो वैकल्पिक), बोराके के लिए बोट ट्रांसफर, रिसॉर्ट चेक-इन। शाम: वाइट बीच पर सनसेट।',
            'tl' => 'Check-out, transfer sa domestic terminal, flight MNL → Caticlan (Kalibo alt.), boat transfer sa Boracay, resort check-in. Gabi: sunset sa White Beach.',
        ],
        'tour.1.day.2.route' => [
            'hi' => 'मनीला → कैटिक्लैन → बोराके',
            'tl' => 'Maynila → Katiclan → Boracay',
        ],
        'tour.1.day.2.stay' => [
            'hi' => 'बोराके बीचफ्रंट रिसॉर्ट [पुष्टि]',
            'tl' => 'Boracay beachfront resort [confirm]',
        ],
        'tour.1.day.2.timing' => [
            'hi' => 'सुबह',
            'tl' => 'Morning',
        ],
        'tour.1.day.2.transport' => [
            'hi' => 'डोमेस्टिक फ्लाइट ~1h10m + बोट ट्रांसफर ~15–20 मिनट + वैन ~15 मिनट',
            'tl' => 'Domestikong flight ~1h10m + bangka transfer ~15–20 min + van ~15 min',
        ],
        'tour.1.day.3.activity' => [
            'hi' => 'बोराके आइलैंड-हॉपिंग: पुका शेल बीच, क्रिस्टल कोव, स्नोर्कलिंग स्टॉप। वैकल्पिक एड-ऑन: पैरासेलिंग / हेलमेट डाइविंग।',
            'tl' => 'Island-hopping sa Boracay: Beach ng Puka Shell, Crystal Cove, stop para sa snorkeling. Opsyonal na add-on: parasailing / helmet diving.',
        ],
        'tour.1.day.3.route' => [
            'hi' => 'बोराके आइलैंड सर्किट (नाव)',
            'tl' => 'Boracay island circuit (bangka)',
        ],
        'tour.1.day.3.stay' => [
            'hi' => 'बोराके बीचफ्रंट रिसॉर्ट',
            'tl' => 'Beachfront resort sa Boracay',
        ],
        'tour.1.day.3.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.1.day.3.transport' => [
            'hi' => 'आउट्रिगर नाव, ~5–6 घंटे (स्टॉप समेत)',
            'tl' => 'Bangka, ~5–6 oras kabilang ang mga stop',
        ],
        'tour.1.day.4.activity' => [
            'hi' => 'रिसॉर्ट में आराम करने का दिन। वैकल्पिक: स्पा ट्रीटमेंट, सूर्यास्त सेलिंग (पराव नाव), स्टेशन 1/2 में वॉटर स्पोर्ट्स।',
            'tl' => 'Araw-pahinga sa resort. Opsyonal: spa treatment, paglalayag sa paglubog ng araw (paraw boat), water sports sa Station 1/2.',
        ],
        'tour.1.day.4.route' => [
            'hi' => 'रिसॉर्ट / बोराके बीच फ्रंट में',
            'tl' => 'Sa resort / tabing-dagat ng Boracay',
        ],
        'tour.1.day.4.stay' => [
            'hi' => 'बोराके बीचफ्रंट रिसॉर्ट',
            'tl' => 'Beachfront resort sa Boracay',
        ],
        'tour.1.day.4.timing' => [
            'hi' => 'फ्री दिन',
            'tl' => 'Araw na libre',
        ],
        'tour.1.day.4.transport' => [
            'hi' => 'N/A — पैदल चलने की दूरी',
            'tl' => 'Hindi magagamit — malapit na maglakad',
        ],
        'tour.1.day.5.activity' => [
            'hi' => 'चेक-आउट, कैटिक्लान तक नाव से ट्रांसफर, कैटिक्लान → मनीला फ्लाइट (यदि उपलब्ध हो तो सीधी इंटरनेशनल कनेक्शन), रवाना।',
            'tl' => 'Check-out, transfer sa bangka papunta sa Caticlan, flight Caticlan → Manila (o direktang koneksyon sa internasyonal kung available), pagalis.',
        ],
        'tour.1.day.5.route' => [
            'hi' => 'बोराके → कैटिक्लान → मनीला / आगे',
            'tl' => 'Boracay → Caticlan → Manila / susunod na destinasyon',
        ],
        'tour.1.day.5.stay' => [
            'hi' => '—',
            'tl' => '—',
        ],
        'tour.1.day.5.timing' => [
            'hi' => 'सुबह',
            'tl' => 'Umaga',
        ],
        'tour.1.day.5.transport' => [
            'hi' => 'नाव ~15–20 मिनट + डोमेस्टिक फ्लाइट ~1h10m',
            'tl' => 'Bangka ~15–20 min + flight domestiko ~1h10m',
        ],
        'tour.1.entry_req' => [
            'hi' => 'भारतीय पासपोर्ट धारकों के लिए 14 दिन का वीज़ा-मुक्त प्रवेश (DFA MC 2025-003) — आगमन से 72 घंटे पहले eTravel पंजीकरन अनिवार्य है।',
            'tl' => '14-araw na visa-free entry para sa mga may Indian passport (DFA MC 2025-003) — kinakailangan ang eTravel registration loob ng 72 oras bago ang pagdating.',
        ],
        'tour.1.highlights.0' => [
            'hi' => 'इन्ट्रामुरोस हेरिटेज वॉक',
            'tl' => 'Intramuros heritage walk',
        ],
        'tour.1.highlights.1' => [
            'hi' => 'बोराके आइलैंड-हॉपिंग',
            'tl' => 'Boracay island-hopping',
        ],
        'tour.1.highlights.2' => [
            'hi' => 'वाइट बीच सनसेट',
            'tl' => 'White Beach sunset',
        ],
        'tour.1.highlights.3' => [
            'hi' => 'पराव सनसेट सेलिंग',
            'tl' => 'Paraw sunset sailing',
        ],
        'tour.1.ops_notes.0' => [
            'hi' => '48 घंटे पहले फ्लाइट नंबर और लैंडिंग समय की पुष्टि करें; प्रिंटेड eTravel QR + होटल वाउचर ले जाएं',
            'tl' => 'Kumpirmahin ang flight no. & oras ng pagbagsak 48 oras bago; dalhin ang printed na eTravel QR + voucher ng hotel',
        ],
        'tour.1.ops_notes.1' => [
            'hi' => 'शाकाहारी / जैन भोजन को गाइड से 24 घंटे पहले पुष्टि करें',
            'tl' => 'I-kumpirma ang vegetarian / Jain meal flag sa guide 24 oras bago',
        ],
        'tour.1.ops_notes.2' => [
            'hi' => 'बोट ट्रांसफर मौसम/समुद्र की स्थिति पर निर्भर करता है — आगे कनेक्शन से पहले 1 घंटे का बफर रखें',
            'tl' => 'Boat transfer na subject sa weather/sea conditions — magdagdag ng 1-oras na buffer bago mga onward connections',
        ],
        'tour.1.ops_notes.3' => [
            'hi' => 'टाइड/मौसम-निर्भर क्रम — नाविक से सुबह की रूट की पुष्टि करें',
            'tl' => 'Sequence na depende sa tide/weather — kumpirmahin mulang ruta sa umaga kasama ang boatman',
        ],
        'tour.1.ops_notes.4' => [
            'hi' => 'दिन 5 विशेष अनुरोध (निजी रात्रिभोज, विवाह वार्षिकोत्सव व्यवस्था) के लिए आदर्श दिन है',
            'tl' => 'Araw 5 ang perpektong araw para i-schedule ang mga espesyal na hiling (private dinner, anniversary set-up)',
        ],
        'tour.1.ops_notes.5' => [
            'hi' => 'बोराके बोट डिपार्चर और अंतरराष्ट्रीय फ्लाइट के बीच कम से कम 3 घंटे का बफर अनुशंसित है',
            'tl' => 'Inirerekomenda ang min. 3-oras na buffer sa pagitan ng Boracay boat departure at international flight',
        ],
        'tour.1.segment' => [
            'hi' => 'B2C लेज़र / परिवार',
            'tl' => 'B2C Leisure / Pamilya',
        ],
        'tour.1.tagline' => [
            'hi' => 'इन्ट्रामुरोस में शहर का विरासत, फिर क्लासिक वाइट बीच का आर्क — आदर्श पहली बार आने वालों का लूप।',
            'tl' => 'Pamanang lungsod sa Intramuros, tapos ang klasikong White Beach arc — ang perpektong loop para sa mga unang bisita.',
        ],
        'tour.1.title' => [
            'hi' => 'मनीला + बोराके बीच एस्केप',
            'tl' => 'Manila + Boracay Beach Escape',
        ],
        'tour.2.best_for' => [
            'hi' => 'एडवेंचर-प्रेमी यात्री और समूह जो एक लूप में प्रकृति + संस्कृति + हल्के एडवेंचर चाहते हैं।',
            'tl' => 'Mga manlalakbay na adventure at grupo na nais ng kalikasan + kultura + light adventure sa isang loop.',
        ],
        'tour.2.day.0.activity' => [
            'hi' => 'मक्तान-सेबु इंटरनेशनल हवाई अड्डे (CEB) पर आगमन। मिलन-अभिवादन, होटल तक निजी ट्रांसफर, चेक-इन, स्वागत रात्रिभोज।',
            'tl' => 'Pagdating sa Palipugan ng Pandaigdigang Cebu-Mactan (CEB). Pagbati at pagtanggap, pribadong transportasyon sa hotel, pag-check in, tanghaliang pagbati.',
        ],
        'tour.2.day.0.route' => [
            'hi' => 'CEB हवाई अड्डा → सेबु सिटी होटल',
            'tl' => 'Palipugan ng CEB → Hotel sa Lungsod ng Cebu',
        ],
        'tour.2.day.0.stay' => [
            'hi' => 'सेबु सिटी होटल [पुष्टि]',
            'tl' => 'Hotel sa Lungsod ng Cebu [kumpirma]',
        ],
        'tour.2.day.0.timing' => [
            'hi' => 'दोपहर',
            'tl' => 'Hapon',
        ],
        'tour.2.day.0.transport' => [
            'hi' => 'निजी वैन, ~30–45 मिनट',
            'tl' => 'Pribadong van, ~30–45 min',
        ],
        'tour.2.day.1.activity' => [
            'hi' => 'सेबु सिटी और हेरिटेज टूर: मैगेलन्स क्रॉस, बेसिलिका डेल सांतो निनो, ताओ मंदिर, सिराओ फ्लावर गार्डन (सेबु का \'लिटल अम्स्टरडम\')।',
            'tl' => 'Pamamasyal sa lungsod at pamana ng Cebu: Krus ni Magellan, Basilica del Santo Niño, Templo ng Taoista, Hardin ng mga Bulaklakan ng Sirao (ang \'Little Amsterdam\' ng Cebu).',
        ],
        'tour.2.day.1.route' => [
            'hi' => 'सेबु सिटी सर्किट',
            'tl' => 'Siklo sa Lungsod ng Cebu',
        ],
        'tour.2.day.1.stay' => [
            'hi' => 'सेबु सिटी होटल',
            'tl' => 'Hotel sa Lungsod ng Cebu',
        ],
        'tour.2.day.1.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.2.day.1.transport' => [
            'hi' => 'गाइड के साथ निजी ए/सी वाहन',
            'tl' => 'Pribadong sasakyan na may A/C at tagapamagitan',
        ],
        'tour.2.day.2.activity' => [
            'hi' => 'कावासन फॉल्स कैनियोनियरिंग (मध्यम गतिविधि स्तर) या मोअलबोल डे ट्रिप; वैकल्पिक सुबह-उदय ओस्लॉब में व्हेल-शार्क अनुभव (अतिरिक्त लागत, केवल नैतिक-संचालक)।',
            'tl' => 'Pagtalon sa Kawasan Falls (angkop sa katamtamang antas ng aktibidad) o arawang pagbisita sa Moalboal; opsyon na maagang pagkakataon sa pagtagpo sa mga whale-shark sa Oslob (karagdagang bayad, lamang sa etikal na operator).',
        ],
        'tour.2.day.2.route' => [
            'hi' => 'सेबु दक्षिण सर्किट',
            'tl' => 'Siklo sa timog ng Cebu',
        ],
        'tour.2.day.2.stay' => [
            'hi' => 'सेबु सिटी होटल',
            'tl' => 'Hotel sa Lungsod ng Cebu',
        ],
        'tour.2.day.2.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.2.day.2.transport' => [
            'hi' => 'निजी वैन, ~2.5–3 घंटे प्रति दिन',
            'tl' => 'Pribadong van, ~2.5–3 oras bawat direksyon',
        ],
        'tour.2.day.3.activity' => [
            'hi' => 'चेक-आउट, फेरी ट्रांसफर सेबु → टैगबिलरान (बोहोल), रिसॉर्ट में चेक-इन।',
            'tl' => 'Pag-check out, paglulunsad ng ferry mula Cebu → Tagbilaran (Bohol), pag-check in sa resort.',
        ],
        'tour.2.day.3.route' => [
            'hi' => 'सेबु → बोहोल (फेरी)',
            'tl' => 'Cebu → Bohol (ferry)',
        ],
        'tour.2.day.3.stay' => [
            'hi' => 'बोहोल रिसॉर्ट [पुष्टि]',
            'tl' => 'Resort sa Bohol [kumpirma]',
        ],
        'tour.2.day.3.timing' => [
            'hi' => 'सुबह',
            'tl' => 'Umaga',
        ],
        'tour.2.day.3.transport' => [
            'hi' => 'फास्टक्राफ्ट फेरी, ~2 घंटे',
            'tl' => 'Fastcraft ferry, ~2 oras',
        ],
        'tour.2.day.4.activity' => [
            'hi' => 'बोहोल काउंट्रासाइड टूर: चॉकलेट हिल्स व्यूपॉइंट, टार्सियर सैंक्चुअरी (केवल संरक्षण-प्रमाणित), लोबोक नदी लंच क्रूज, कृत्रिम महोगनी वन।',
            'tl' => 'Pamamasyal sa probinsiya ng Bohol: Tanawang Chocolate Hills, Tarsier Sanctuary (lamang ang may sertipikasyon sa pagpapanatili), cruise ng tanghalian sa Ilog Loboc, gawaing kahoy na mahogany.',
        ],
        'tour.2.day.4.route' => [
            'hi' => 'बोहोल काउंट्रासाइड सर्किट',
            'tl' => 'Siklo sa probinsiya ng Bohol',
        ],
        'tour.2.day.4.stay' => [
            'hi' => 'बोहोल रिसॉर्ट',
            'tl' => 'Resort sa Bohol',
        ],
        'tour.2.day.4.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.2.day.4.transport' => [
            'hi' => 'निजी वैन + नदी क्रूज नाव',
            'tl' => 'Pribadong van + bangka ng cruise sa ilog',
        ],
        'tour.2.day.5.activity' => [
            'hi' => 'पैंगलाओ द्वीप समुद्र तट दिन। वैकल्पिक: बालिकासाग द्वीप स्नॉर्कलिंग/डाइविंग ट्रिप, डॉल्फिन देखना (सुबह-उदय)।',
            'tl' => 'Araw ng beach sa Pulo ng Panglao. Opsyon: Paglalangoy sa ilalim ng tubig/pag-sa-salba sa Pulo ng Balicasag, pagmamasid sa mga dolphin (maagang umaga).',
        ],
        'tour.2.day.5.route' => [
            'hi' => 'पैंगलाओ द्वीप',
            'tl' => 'Pulo ng Panglao',
        ],
        'tour.2.day.5.stay' => [
            'hi' => 'बोहोल रिसॉर्ट',
            'tl' => 'Bohol resort',
        ],
        'tour.2.day.5.timing' => [
            'hi' => 'फ्री दिन',
            'tl' => 'Libre na araw',
        ],
        'tour.2.day.5.transport' => [
            'hi' => 'छोटा ट्रांसफर + वैकल्पिक एड-ऑन के लिए नाव',
            'tl' => 'Maikli transportasyon + bangka para sa mga opsyonong karagdagang serbisyo',
        ],
        'tour.2.day.6.activity' => [
            'hi' => 'चेक-आउट, सेबू वापस फेरी, एयरपोर्ट तक ट्रांसफर, निकास।',
            'tl' => 'Check-out, ferry balik sa Cebu, transfer sa airport, departure.',
        ],
        'tour.2.day.6.route' => [
            'hi' => 'बोहोल → सेबू → CEB एयरपोर्ट',
            'tl' => 'Bohol → Cebu → CEB Airport',
        ],
        'tour.2.day.6.stay' => [
            'hi' => '—',
            'tl' => '—',
        ],
        'tour.2.day.6.timing' => [
            'hi' => 'सुबह',
            'tl' => 'Umaga',
        ],
        'tour.2.day.6.transport' => [
            'hi' => 'Fastcraft फेरी ~2 घंटे + वैन ~30 मिनट',
            'tl' => 'Fastcraft ferry ~2 hrs + van ~30 min',
        ],
        'tour.2.entry_req' => [
            'hi' => 'भारतीय पासपोर्ट धारकों के लिए 14-दिवसीय वीजा-मुक्त प्रवेश — eTravel पंजीकरन अनिवार्य है।',
            'tl' => '14-day visa-free entry para sa mga may Indian passport — eTravel registration required.',
        ],
        'tour.2.highlights.0' => [
            'hi' => 'कावासन फॉल्स कैनियोनियरिंग',
            'tl' => 'Canyoneering sa Kawasan Falls',
        ],
        'tour.2.highlights.1' => [
            'hi' => 'चॉकलेट हिल्स व्यूपॉइंट',
            'tl' => 'Tanawing ng Chocolate Hills',
        ],
        'tour.2.highlights.2' => [
            'hi' => 'टार्सियर सैंक्चुअरी',
            'tl' => 'Sanctuary ng Tarsier',
        ],
        'tour.2.highlights.3' => [
            'hi' => 'पैंगलाओ बीच दिन',
            'tl' => 'Beach day sa Panglao',
        ],
        'tour.2.ops_notes.0' => [
            'hi' => 'फ्लाइट और भारतीय भोजन की प्राथमिकता की पुष्टि होटल की किचन से बाद में करें',
            'tl' => 'Kumpirma ang flight at preference sa Indian meal sa hotel kitchen nang maaga',
        ],
        'tour.2.ops_notes.1' => [
            'hi' => 'बेसिलिका ड्रेस कोड लागू है — कंधे और घुटने ढके होने की सलाह दें',
            'tl' => 'Dress code sa Basilica — ipaalam na mag-cover ang balikat at tuhod',
        ],
        'tour.2.ops_notes.2' => [
            'hi' => 'दिन 3 शारीरिक रूप से सक्रिय है — यात्रियों की फिटनेस स्तर की पुष्टि बाद में करें; लाइव जैकेट उपलब्ध हैं',
            'tl' => 'Araw 3 ay pisikal na aktibo — kumpirmahin ang fitness level ng mga manlalakbay nang maaga; life jackets ay provided',
        ],
        'tour.2.ops_notes.3' => [
            'hi' => 'चरम मौसम (दिसंबर-फरवरी, अप्रैल-मई) के दौरान फेरी सीटें बाद में बुक करें',
            'tl' => 'Book ferry seats nang maaga sa panahon ng peak (Dec–Feb, Apr–May)',
        ],
        'tour.2.ops_notes.4' => [
            'hi' => 'टार्सियर दर्शन — सैंक्चुअरी द्वारा शांति / नो-फ्लैश नीति का कड़ाई से पालन किया जाता है',
            'tl' => 'Pagtingin sa tarsier — patakaran ng tahimik / walang-flash ay ipinatutupad nang matatag sa sanctuary',
        ],
        'tour.2.ops_notes.5' => [
            'hi' => 'डॉल्फिन-वॉचिंग टूर्स ~6 AM निकलते हैं — रिसॉर्ट कॉन्सियर्ज से रात भर बाद में पुष्टि करें',
            'tl' => 'Dolphin-watching tours umalis ~6 AM — kumpirmahin sa gabi bago sa resort concierge',
        ],
        'tour.2.ops_notes.6' => [
            'hi' => 'फेरी आने और फ्लाइट रवाना होने के बीच कम से कम 3 घंटे का अंतर रखें',
            'tl' => 'Gumawa ng hindi bababa sa 3-oras na buffer pagitan ng pagdating ng ferry at paglabas ng eroplano',
        ],
        'tour.2.segment' => [
            'hi' => 'B2C लेजर / एडवेंचर',
            'tl' => 'B2C Leisure / Adventure',
        ],
        'tour.2.tagline' => [
            'hi' => 'कावासन में कैनियोनियरिंग, व्हेल-शार्क की सुबह और चॉकलेट हिल्स — एड्रेनालिन और प्रकृति, एक फेरी से एक दूर।',
            'tl' => 'Canyoneering sa Kawasan, umaga paghanap ng butanding at ang Chocolate Hills — adrenalin at kalikasan, isang ferry lang ang layo.',
        ],
        'tour.2.title' => [
            'hi' => 'सेबू + बोहोल आइलैंड एक्सप्लोरर',
            'tl' => 'Cebu + Bohol Island Explorer',
        ],
        'tour.3.best_for' => [
            'hi' => 'प्रकृति और फोटोग्राफी पर ध्यान केंद्रित यात्री, फिलीपींस के दोबारा आने वाले यात्री, तोहफे यात्रा।',
            'tl' => 'Mga biyahero na nakatuon sa kalikasan at potograpiya, mga balikbisita sa Pilipinas, at mga honeymoon na gusto ng gala sa mga lagoon',
        ],
        'tour.3.day.0.activity' => [
            'hi' => 'एल निडो एयरपोर्ट (लियो) या पुएर्टो प्रिंसेसा (PPS) पर आगमन + सड़क ट्रांसफर। बीच रिसॉर्ट में चेक-इन, स्वागत ब्रीफिंग।',
            'tl' => 'Pagdating sa El Nido Airport (Lio) o Puerto Princesa (PPS) + road transfer. Check-in sa beach resort, welcome briefing.',
        ],
        'tour.3.day.0.route' => [
            'hi' => 'एल निडो एयरपोर्ट → एल निडो शहर',
            'tl' => 'El Nido Airport → El Nido town',
        ],
        'tour.3.day.0.stay' => [
            'hi' => 'एल निडो रिसॉर्ट [पुष्टि करें]',
            'tl' => 'El Nido resort [kumpirmahin]',
        ],
        'tour.3.day.0.timing' => [
            'hi' => 'दोपहर',
            'tl' => 'Hapon',
        ],
        'tour.3.day.0.transport' => [
            'hi' => 'यदि सीधे लियो में उड़ान भरते हैं तो सीधे (~10 मिनट); PPS रूट ~5 घंटे वैन से (छोटे ठहरने के लिए अनुशंसित नहीं)',
            'tl' => 'Direkta kung papunta sa Lio (~10 min); PPS route ~5 hrs by van (hindi inirerekomenda para sa maikling stay)',
        ],
        'tour.3.day.1.activity' => [
            'hi' => 'एल निडो आइलैंड हॉपिंग टूर A: बिग लैगून, स्मॉल लैगून (कयाक प्रवेश), सीक्रेट लैगून, शिमिजू आइलैंड स्नॉर्कलिंग।',
            'tl' => 'El Nido Island Hopping Tour A: Big Lagoon, Small Lagoon (kayak entry), Secret Lagoon, Shimizu Island snorkeling.',
        ],
        'tour.3.day.1.route' => [
            'hi' => 'एल निडो आइलैंड सर्किट (टूर A)',
            'tl' => 'El Nido island circuit (Tour A)',
        ],
        'tour.3.day.1.stay' => [
            'hi' => 'एल निडो रिसॉर्ट',
            'tl' => 'Resort sa El Nido',
        ],
        'tour.3.day.1.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.3.day.1.transport' => [
            'hi' => 'आउट्रिगर बोट, ~6 घंटे (शामिल हैं रुकने के समय)',
            'tl' => 'Bangka, ~6 oras kasama ang mga pahinga',
        ],
        'tour.3.day.2.activity' => [
            'hi' => 'एल निडो आइलैंड हॉपिंग टूर सी: मैटिनलॉक श्राइन, सीक्रेट बीच (छिपा हुआ कोव), टैलिसे बीच, हेलीकॉप्टर आइलैंड।',
            'tl' => 'Island Hopping Tour C sa El Nido: Shrine ng Matinloc, Secret Beach (ikli na ilugan), Talisay Beach, Helicopter Island.',
        ],
        'tour.3.day.2.route' => [
            'hi' => 'एल निडो आइलैंड सर्किट (टूर सी)',
            'tl' => 'Cirkito ng mga isla sa El Nido (Tour C)',
        ],
        'tour.3.day.2.stay' => [
            'hi' => 'एल निडो रिसॉर्ट',
            'tl' => 'Resort sa El Nido',
        ],
        'tour.3.day.2.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.3.day.2.transport' => [
            'hi' => 'आउट्रिगर बोट, ~6–7 घंटे (शामिल हैं रुकने के समय)',
            'tl' => 'Bangka, ~6–7 oras kasama ang mga pahinga',
        ],
        'tour.3.day.3.activity' => [
            'hi' => 'चेक-आउट, एल निडो → कोरोन (बोट या बुसुआंगा एयरपोर्ट फ्लाइट के जरिए), चेक-इन।',
            'tl' => 'Check-out, paglipat mula sa El Nido patungong Coron (bangka o sa pamamagitan ng paliparan ng Busuanga), check-in.',
        ],
        'tour.3.day.3.route' => [
            'hi' => 'एल निडो → कोरोन',
            'tl' => 'El Nido → Coron',
        ],
        'tour.3.day.3.stay' => [
            'hi' => 'कोरोन रिसॉर्ट [पुष्टि करें]',
            'tl' => 'Resort sa Coron [kumpirmahin]',
        ],
        'tour.3.day.3.timing' => [
            'hi' => 'सुबह',
            'tl' => 'Umaga',
        ],
        'tour.3.day.3.transport' => [
            'hi' => 'बोट ~4–5 घंटे (मौसम पर निर्भर) या कनेक्टिंग हब के जरिए फ्लाइट — आराम के लिए फ्लाइट पसंदीदा',
            'tl' => 'Bangka ~4–5 oras (depende sa panahon) O lipad sa pamamagitan ng connecting hub — ang lipad ay mas pinipili para sa komportableng paglalakbay',
        ],
        'tour.3.day.4.activity' => [
            'hi' => 'कोरोन आइलैंड टूर: कायांगन लेक (एशिया का सबसे साफ लेक चुना गया), ट्विन लैगून, बैराकुडा लेक, स्केलेटन रेक स्नॉर्कलिंग।',
            'tl' => 'Tour ng mga isla sa Coron: Lawa ng Kayangan (binotoang pinakalimpong lawa sa Asya), Twin Lagoon, Lawa ng Barracuda, snorkeling sa Skeleton Wreck.',
        ],
        'tour.3.day.4.route' => [
            'hi' => 'कोरोन आइलैंड सर्किट',
            'tl' => 'Cirkito ng mga isla sa Coron',
        ],
        'tour.3.day.4.stay' => [
            'hi' => 'कोरोन रिसॉर्ट',
            'tl' => 'Resort sa Coron',
        ],
        'tour.3.day.4.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.3.day.4.transport' => [
            'hi' => 'आउट्रिगर बोट, ~7–8 घंटे (शामिल हैं रुकने के समय)',
            'tl' => 'Bangka, ~7–8 oras kasama ang mga pahinga',
        ],
        'tour.3.day.5.activity' => [
            'hi' => 'आराम का दिन / वैकल्पिक कलाउइट सफारी पार्क डे ट्रिप (जिराफे, जेब्रा — पलावान के लिए अनोखे) या कोरोन टाउन + हॉट स्प्रिंग दौरा।',
            'tl' => 'Araw ng kasiyahan / opsyonal na day trip sa Calauit Safari Park (giraffe, zebra — natatangi sa Palawan) o pagbisita sa bayan ng Coron at mainit na tubig.',
        ],
        'tour.3.day.5.route' => [
            'hi' => 'कोरोन क्षेत्र',
            'tl' => 'Lugar ng Coron',
        ],
        'tour.3.day.5.stay' => [
            'hi' => 'कोरोन रिसॉर्ट',
            'tl' => 'Resort sa Coron',
        ],
        'tour.3.day.5.timing' => [
            'hi' => 'आराम का दिन',
            'tl' => 'Araw ng libre',
        ],
        'tour.3.day.5.transport' => [
            'hi' => 'वैन ट्रांसफर वैकल्पिक एड-ऑन के लिए',
            'tl' => 'Van para sa opsyon na mga add-on',
        ],
        'tour.3.day.6.activity' => [
            'hi' => 'चेक-आउट, फ्रांसिस्को बी. रेयेज एयरपोर्ट (USU, बुसुआंगा) के लिए ट्रांसफर, मनीला के लिए फ्लाइट, कनेक्ट ऑनवर्ड, निकासी।',
            'tl' => 'Check-out, paglipat sa Paliparan ng Francisco B. Reyes (USU, Busuanga), lumipad patungong Maynila, konektahin sa susunod, paglabas.',
        ],
        'tour.3.day.6.route' => [
            'hi' => 'कोरोन → बुसुआंगा एयरपोर्ट → मनीला / आगे बढ़ना',
            'tl' => 'Coron → Paliparan ng Busuanga → Maynila / patuloy na paglalakbay',
        ],
        'tour.3.day.6.stay' => [
            'hi' => '—',
            'tl' => '—',
        ],
        'tour.3.day.6.timing' => [
            'hi' => 'सुबह',
            'tl' => 'Umaga',
        ],
        'tour.3.day.6.transport' => [
            'hi' => 'वैन ~30 मिनट + डोमेस्टिक फ्लाइट ~1 घंटा',
            'tl' => 'Van ~30 min + domestikong lipad ~1 oras',
        ],
        'tour.3.entry_req' => [
            'hi' => 'भारतीय पासपोर्ट धारकों के लिए 14 दिन का वीजा-मुक्त प्रवेश — eTravel पंजीकरन अनिवार्य है।',
            'tl' => '14-araw na visa-free entry para sa mga may-ari ng Indian passport — eTravel registration required.',
        ],
        'tour.3.highlights.0' => [
            'hi' => 'बिग और स्मॉल लैगून',
            'tl' => 'Big & Small Lagoon',
        ],
        'tour.3.highlights.1' => [
            'hi' => 'सीक्रेट बीच कोव',
            'tl' => 'Secret Beach cove',
        ],
        'tour.3.highlights.2' => [
            'hi' => 'कायांग झील',
            'tl' => 'Kayangan Lake',
        ],
        'tour.3.highlights.3' => [
            'hi' => 'स्केलेटन रेक स्नॉर्कलिंग',
            'tl' => 'Skeleton Wreck snorkeling',
        ],
        'tour.3.ops_notes.0' => [
            'hi' => 'इस यात्रा के लिए पुएर्टो प्रिंसेसा की बजाय सीधे एल निडो/लियो एयरपोर्ट रूटिंग को प्राथमिकता दें',
            'tl' => 'Mas gusto namin ang direktong ruta sa El Nido/Lio airport kaysa sa Puerto Princesa para sa itinerary na ito',
        ],
        'tour.3.ops_notes.1' => [
            'hi' => 'स्मॉल लैगून प्रवेश समय ज्वार पर निर्भर करता है — भीड़ से बचने के लिए नाविक से सुबह का स्लॉट पुष्टि करें',
            'tl' => 'Oras ng pasok sa Small Lagoon ay depende sa潮汐 — kumpirmahin ang morning slot sa boatman para maiwasan ang mga tao',
        ],
        'tour.3.ops_notes.2' => [
            'hi' => 'सीक्रेट बीच तक पहुंच एक संकरी अंडरवाटर / निम्न-ज्वार पथ है — यात्रा को ज्वार चार्ट के आधार पर शेड्यूल करें',
            'tl' => 'Pagganap sa Secret Beach ay isang makitid na underwater / low-tide pass — ayusin ang tour batay sa潮汐 charts',
        ],
        'tour.3.ops_notes.3' => [
            'hi' => 'नवंबर–फरवरी तक नाव मार्ग उबड़-खाबड़ हो सकता है — उस सीज़न के लिए फ्लाइट विकल्प की सिफारिश करें',
            'tl' => 'Boat route ay maaaring matigas Nov–Feb — inirerekomenda ang flight option para sa panahong iyon',
        ],
        'tour.3.ops_notes.4' => [
            'hi' => 'कायांग झील में एक तीव्र प्रवेश चढ़ाव है — आगे से गतिशीलता की जरूरतों को झंझट मत दें',
            'tl' => 'Kayangan Lake may isang malalim na entry climb — ipaalam nang pauna ang mga pangangailangan sa mobility',
        ],
        'tour.3.ops_notes.5' => [
            'hi' => 'माक्विनिट गर्म चश्मे मुक्त दिन के लिए आरामदायक कम गतिविधि विकल्प हैं',
            'tl' => 'Maquinit hot springs ay isang relaxing lower-activity option para sa araw na libre',
        ],
        'tour.3.ops_notes.6' => [
            'hi' => 'USU से दैनिक फ्लाइट आवृत्ति सीमित है — बहुत पहले बुक करें और पुष्टि करें',
            'tl' => 'Limitadong daily flight frequency mula USU — book at kumpirmahin nang maaga',
        ],
        'tour.3.segment' => [
            'hi' => 'B2C लेज़र / आइलैंड हॉपिंग',
            'tl' => 'B2C Leisure / Island Hopping',
        ],
        'tour.3.tagline' => [
            'hi' => 'कयाक से झीलें, छुपी निम्न-ज्वार खाड़ियाँ और कायांग — जिसे अक्सर एशिया की सबसे साफ झील कहा जाता है।',
            'tl' => 'Mga lagoon sa pamamagitan ng kayak, mga lihit na cove sa mababang潮汐 at Kayangan — madalas tinatawag na pinakamalinis na lawa sa Asya.',
        ],
        'tour.3.title' => [
            'hi' => 'पलावन — एल निडो + कोरन आइलैंड हॉपिंग',
            'tl' => 'Palawan — El Nido + Coron Island Hopping',
        ],
        'tour.4.best_for' => [
            'hi' => 'हनीमूनर और वार्षिक यात्रा करने वाले जो शहर-प्लस-द्वीप प्रीमियम अनुभव चाहते हैं।',
            'tl' => 'Mga bagong kasal at nagdiriwang ng anibersaryo na nais na premium na karanasan sa lungsod-at-dagat.',
        ],
        'tour.4.day.0.activity' => [
            'hi' => 'मनीला (MNL) पहुंच, निजी ट्रांसफर, प्रीमियम होटल में चेक-इन, कमरे में स्वागत आराम (फूल/केक)।',
            'tl' => 'Arrival sa Manila (MNL), private transfer, check-in sa premium hotel, welcome amenities (flowers/cake) sa kwarto.',
        ],
        'tour.4.day.0.route' => [
            'hi' => 'MNL एयरपोर्ट → मनीला होटल',
            'tl' => 'MNL Airport → Manila hotel',
        ],
        'tour.4.day.0.stay' => [
            'hi' => 'मनीला 5-सितारा होटल [पुष्टि करें]',
            'tl' => 'Manila 5-star hotel [confirm]',
        ],
        'tour.4.day.0.timing' => [
            'hi' => 'दोपहर',
            'tl' => 'Hapon',
        ],
        'tour.4.day.0.transport' => [
            'hi' => 'निजी प्रीमियम सेडान, ~45–60 मिनट',
            'tl' => 'Pribadong premium na sedan, ~45–60 min',
        ],
        'tour.4.day.1.activity' => [
            'hi' => 'मनीला में आरामदायक सुबह (वैकल्पिक स्पा / शहर दौरा); दोपहर में चेक-आउट, एल निडो के लिए घरेलू फ्लाइट, रिसॉर्ट चेक-इन।',
            'tl' => 'Leisure morning sa Manila (optional spa / city tour); afternoon check-out, domestic flight papunta sa El Nido, resort check-in.',
        ],
        'tour.4.day.1.route' => [
            'hi' => 'मनीला → एल निडो',
            'tl' => 'Manila → El Nido',
        ],
        'tour.4.day.1.stay' => [
            'hi' => 'एल निडो प्रीमियम बीच रिसॉर्ट [पुष्टि करें]',
            'tl' => 'El Nido premium beach resort [confirm]',
        ],
        'tour.4.day.1.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.4.day.1.transport' => [
            'hi' => 'घरेलू फ्लाइट, ~1h15m',
            'tl' => 'Domestikong lipad, ~1h15m',
        ],
        'tour.4.day.2.activity' => [
            'hi' => 'निजी एल निडो द्वीर-घूमने वाला चार्टर (बिग / स्मॉल लैगून, सीक्रेट लैगून) — एक्सक्लूसिव नाव, साझा टूर नहीं।',
            'tl' => 'Private El Nido island-hopping charter (Big / Small Lagoon, Secret Lagoon) — eksklusibong bangka, hindi shared tour.',
        ],
        'tour.4.day.2.route' => [
            'hi' => 'एल निडो द्वीर परिपथ (निजी चार्टर)',
            'tl' => 'El Nido island circuit (pribadong charter)',
        ],
        'tour.4.day.2.stay' => [
            'hi' => 'एल निडो रिसॉर्ट',
            'tl' => 'El Nido resort',
        ],
        'tour.4.day.2.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.4.day.2.transport' => [
            'hi' => 'निजी आउटरिगर नाव, ~6 घंटे',
            'tl' => 'Pribadong bangkang outrigger, ~6 oras',
        ],
        'tour.4.day.3.activity' => [
            'hi' => 'रिसॉर्ट में जोड़े का स्पा दिवस। वैकल्पिक: सूर्यास्त के समय कयाकिंग, निजी समुद्र तट पिकनिक।',
            'tl' => 'Pampangang spa ng mag-asawa sa resort. Opsyonal: pagkayak sa paglubog ng araw, pribadong piknik sa beach.',
        ],
        'tour.4.day.3.route' => [
            'hi' => 'रिसॉर्ट में',
            'tl' => 'Sa resort',
        ],
        'tour.4.day.3.stay' => [
            'hi' => 'El Nido resort',
            'tl' => 'El Nido resort',
        ],
        'tour.4.day.3.timing' => [
            'hi' => 'फ्री दिन',
            'tl' => 'Libre na araw',
        ],
        'tour.4.day.3.transport' => [
            'hi' => 'N/A',
            'tl' => 'Hindi available',
        ],
        'tour.4.day.4.activity' => [
            'hi' => 'सूर्यास्त के समय नौकायन क्रूज़ (निजी पराव नाव) और उस पर बोर्ड डिनर सेवा।',
            'tl' => 'Kruzsayl sa paglubog ng araw (pribadong paraw boat) na may serbisyo ng hapunan sa barko.',
        ],
        'tour.4.day.4.route' => [
            'hi' => 'El Nido के समुद्री जल में',
            'tl' => 'Mga tubig-dagat sa baybayin ng El Nido',
        ],
        'tour.4.day.4.stay' => [
            'hi' => 'El Nido resort',
            'tl' => 'El Nido resort',
        ],
        'tour.4.day.4.timing' => [
            'hi' => 'सांय',
            'tl' => 'Gabi',
        ],
        'tour.4.day.4.transport' => [
            'hi' => 'निजी नौका, ~2–3 घंटे',
            'tl' => 'Pribadong bangkang layag, ~2–3 oras',
        ],
        'tour.4.day.5.activity' => [
            'hi' => 'आराम / फ्री दिन — वैकल्पिक दिन की यात्रा Nacpan Beach & Duli Beach (जुड़वा समुद्र तट, कम भीड़) या रिसॉर्ट में आराम करें।',
            'tl' => 'Pahinga / libre na araw — opsyonal na day trip sa Nacpan Beach & Duli Beach (magkaparehong beach, mas kaunting tao) o pagpahinga sa loob ng resort.',
        ],
        'tour.4.day.5.route' => [
            'hi' => 'Nacpan / Duli Beach (वैकल्पिक)',
            'tl' => 'Nacpan / Duli Beach (opsyonal)',
        ],
        'tour.4.day.5.stay' => [
            'hi' => 'El Nido resort',
            'tl' => 'El Nido resort',
        ],
        'tour.4.day.5.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.4.day.5.transport' => [
            'hi' => 'वैन ट्रांसफर ~45 मिनट प्रति दिशा',
            'tl' => 'Van transfer ~45 min bawat direksyon',
        ],
        'tour.4.day.6.activity' => [
            'hi' => 'चेक-आउट, El Nido/Lio हवाई अड्डे में ट्रांसफर, मनीला की उड़ान, सांय का आराम / वैकल्पिक आखिरी मिनट की खरीदारी।',
            'tl' => 'Check-out, transfer sa El Nido/Lio Airport, lumipad sa Manila, gabi para sa pahinga / opsyonal na huling-minuto na pagbili.',
        ],
        'tour.4.day.6.route' => [
            'hi' => 'El Nido → मनीला',
            'tl' => 'El Nido → Manila',
        ],
        'tour.4.day.6.stay' => [
            'hi' => 'Manila hotel [पुष्टि करें]',
            'tl' => 'Manila hotel [kumpirma]',
        ],
        'tour.4.day.6.timing' => [
            'hi' => 'सुबह',
            'tl' => 'Umaga',
        ],
        'tour.4.day.6.transport' => [
            'hi' => 'घरेलू उड़ान ~1h15m',
            'tl' => 'Domestikong lipad ~1h15m',
        ],
        'tour.4.day.7.activity' => [
            'hi' => 'चेक-आउट, MNL हवाई अड्डे के लिए निजी ट्रांसफर, रवाना।',
            'tl' => 'Check-out, pribadong transfer sa MNL Airport, pagluluwas.',
        ],
        'tour.4.day.7.route' => [
            'hi' => 'मनीला होटल → MNL Airport',
            'tl' => 'Manila hotel → MNL Airport',
        ],
        'tour.4.day.7.stay' => [
            'hi' => '—',
            'tl' => '—',
        ],
        'tour.4.day.7.timing' => [
            'hi' => 'सुबह',
            'tl' => 'Umaga',
        ],
        'tour.4.day.7.transport' => [
            'hi' => 'निजी वैन, ~45–60 मिनट',
            'tl' => 'Pribadong van, ~45–60 min',
        ],
        'tour.4.entry_req' => [
            'hi' => 'भारतीय पासपोर्ट धारकों के लिए 14-दिवसीय वीजा-मुक्त प्रवेश — eTravel पंजीकरन अनिवार्य है।',
            'tl' => '14-araw na walang visa para sa mga may-Indian passport — eTravel registration required.',
        ],
        'tour.4.highlights.0' => [
            'hi' => 'निजी नाव चार्टर',
            'tl' => 'Private boat charter',
        ],
        'tour.4.highlights.1' => [
            'hi' => 'सूर्यास्त नाव पर रात्रि भोजन',
            'tl' => 'Sunset sailing dinner',
        ],
        'tour.4.highlights.2' => [
            'hi' => 'जोड़े का स्पा दिवस',
            'tl' => 'Pang-araw-araw na spa para sa mag-asawa',
        ],
        'tour.4.highlights.3' => [
            'hi' => 'नाकपन जुड़वा बीच',
            'tl' => 'Mga dalampasigan ng Nacpan',
        ],
        'tour.4.ops_notes.0' => [
            'hi' => 'होनीमून आराम पैकेज की पुष्टि होटल से 1 सप्ताह पहले करें',
            'tl' => 'Kumpirma ang honeymoon package amenities sa hotel 1 linggo bago',
        ],
        'tour.4.ops_notes.1' => [
            'hi' => 'बीच पर निजी कैंडललाइट डिनर — रिसॉर्ट से कम से कम 48 घंटे पहले बुक करें',
            'tl' => 'Private candlelight dinner sa beach — i-book nang minimum 48 oras bago sa resort',
        ],
        'tour.4.ops_notes.2' => [
            'hi' => 'होनीमून गोपनीयता के लिए साझा टूर की बजाय निजी चार्टर की सलाह दी जाती है',
            'tl' => 'Private charter ang inirerekomenda kaysa sa shared tour para sa privacy ng honeymoon',
        ],
        'tour.4.ops_notes.3' => [
            'hi' => 'यदि अनुरोध किया गया हो तो दिन 4 आश्चर्य प्रस्ताव / वर्षगांठ सेटअप के लिए आदर्श है',
            'tl' => 'Araw 4 ang perpektong oras para sa surprise proposal / anniversary set-up kung kinakailangan',
        ],
        'tour.4.ops_notes.4' => [
            'hi' => 'सूर्यास्त क्रूज मौसम पर निर्भर है — एक इनडोर निजी डिनर बैकअप को तैयार रखें',
            'tl' => 'Sunset cruise ay weather-dependent — mag-ingat ng indoor private-dinner backup',
        ],
        'tour.4.ops_notes.5' => [
            'hi' => 'दिन 6 द्वीर-घूमने के लिए एक आराम दिवस के रूप में एक कम-कुछता विकल्प के रूप में काम करता है',
            'tl' => 'Araw 6 ay isang mas-relaxed na alternatiba sa island-hopping para sa isang rest day',
        ],
        'tour.4.ops_notes.6' => [
            'hi' => 'पिछले मौसम से संबंधित देरी की स्थिति में दिन 7 को बफर दिवस के रूप में रखें',
            'tl' => 'Panatilihing Araw 7 bilang buffer day sa kaso ng mas maaga na weather-related delays',
        ],
        'tour.4.ops_notes.7' => [
            'hi' => 'अंतर्राष्ट्रीय चेक-इन से पहले 3 घंटे का बफर बनाए रखें',
            'tl' => 'Mag-prepare ng 3-hr buffer bago international check-in',
        ],
        'tour.4.segment' => [
            'hi' => 'हनीमून / प्रीमियम',
            'tl' => 'Honeymoon / Premium',
        ],
        'tour.4.tagline' => [
            'hi' => 'प्राइवेट चार्टर, एक कैंडल-लिट बीच और मनीला और एल निडो में प्रीमियम रिसॉर्ट।',
            'tl' => 'Private charter, beach na may kandila at premium resort sa Maynila at El Nido.',
        ],
        'tour.4.title' => [
            'hi' => 'मनीला + पलावान हनीमून स्पेशल',
            'tl' => 'Espesyal na Honeymoon sa Manila + Palawan',
        ],
        'tour.5.best_for' => [
            'hi' => 'फिलिपिनो वेलनेस यात्री जो आधुनिक आयुर्वेद, योग, और बैकवाटर + हिल-स्टेशन के संयोजन की तलाश में हैं।',
            'tl' => 'Mga manlalakbay para sa wellness mula sa Pilipinas na hanap ng totoong Ayurveda, yoga, at kombinasyon ng backwater + hill station.',
        ],
        'tour.5.day.0.activity' => [
            'hi' => 'कोचिन इंटरनेशनल एयरपोर्ट (COK) पर आगमन, कुमारकोम/अल्लेप्पे बैकवाटर रिसॉर्ट में ट्रांसफर, चेक-इन, आयुर्वेदिक चिकित्सक सलाह और शरीर-प्रकार (दोष) का मूल्यांकन।',
            'tl' => 'Pagdating sa Cochin Intl Airport (COK), transfer sa Kumarakom/Alleppey backwater resort, check-in, Ayurveda physician consultation & body-type (dosha) assessment.',
        ],
        'tour.5.day.0.route' => [
            'hi' => 'COK एयरपोर्ट → कुमारकोम / अल्लेप्पे',
            'tl' => 'COK Airport → Kumarakom / Alleppey',
        ],
        'tour.5.day.0.stay' => [
            'hi' => 'आयुर्वेदिक रिसॉर्ट [पुष्टि करें]',
            'tl' => 'Ayurveda resort [confirm]',
        ],
        'tour.5.day.0.timing' => [
            'hi' => 'दोपहर',
            'tl' => 'Hapon',
        ],
        'tour.5.day.0.transport' => [
            'hi' => 'निजी ए/सी वाहन, ~1.5–2 घंटे',
            'tl' => 'Pribadong sasakyan na A/C, ~1.5–2 oras',
        ],
        'tour.5.day.1.activity' => [
            'hi' => 'आयुर्वेदिक उपचार सत्र शुरू (चिकित्सक योजना के अनुसार); दोपहर में केरल के नहरों में हाउसबोट बैकवाटर क्रूज़।',
            'tl' => 'Simulan ang mga session ng Ayurveda treatment (ayon sa plano ng manggagamawal); hapon na houseboat backwater cruise sa mga kanal ng Kerala.',
        ],
        'tour.5.day.1.meals' => [
            'hi' => 'B, L, D (आयुर्वेदिक आहार)',
            'tl' => 'B, L, D (dietang Ayurvedic)',
        ],
        'tour.5.day.1.route' => [
            'hi' => 'कुमारकोम / अल्लेप्पे बैकवाटर्स',
            'tl' => 'Kumarakom / Alleppey backwaters',
        ],
        'tour.5.day.1.stay' => [
            'hi' => 'आयुर्वेदिक रिसॉर्ट',
            'tl' => 'Ayurveda resort',
        ],
        'tour.5.day.1.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.5.day.1.transport' => [
            'hi' => 'पारंपरिक हाउसबोट, ~4–5 घंटे',
            'tl' => 'Traditional na bangka, ~4–5 oras',
        ],
        'tour.5.day.2.activity' => [
            'hi' => 'पूरा-दिन आयुर्वेदिक थेरेपी (अभ्यंग / शिरोधारा योजना के अनुसार) + मार्गदर्शित सुबह की योग और ध्यान सत्र।',
            'tl' => 'Buong-araw na Ayurveda therapy (Abhyanga / Shirodhara ayon sa plano) + guided morning yoga & meditation session.',
        ],
        'tour.5.day.2.route' => [
            'hi' => 'रिसॉर्ट पर',
            'tl' => 'Sa resort',
        ],
        'tour.5.day.2.stay' => [
            'hi' => 'आयुर्वेदिक रिसॉर्ट',
            'tl' => 'Ayurveda resort',
        ],
        'tour.5.day.2.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.5.day.2.transport' => [
            'hi' => 'N/A',
            'tl' => 'N/A',
        ],
        'tour.5.day.3.activity' => [
            'hi' => 'चेक-आउट, मुन्नार हिल स्टेशन में ट्रांसफर, रास्ते में चाय के बागान की यात्रा, चेक-इन।',
            'tl' => 'Check-out, transfer sa Munnar hill station, sa daan bisita sa tea plantation, check-in.',
        ],
        'tour.5.day.3.route' => [
            'hi' => 'कुमारकोम → मुन्नार',
            'tl' => 'Kumarakom → Munnar',
        ],
        'tour.5.day.3.stay' => [
            'hi' => 'मुन्नर रिसॉर्ट [कन्फर्म]',
            'tl' => 'Munnar resort [confirm]',
        ],
        'tour.5.day.3.timing' => [
            'hi' => 'सुबह',
            'tl' => 'Umaga',
        ],
        'tour.5.day.3.transport' => [
            'hi' => 'निजी वाहन, ~4 घंटे (सुंदर पहाड़ी मार्ग)',
            'tl' => 'Pribadong sasakyan, ~4 oras (tanawing burol)',
        ],
        'tour.5.day.4.activity' => [
            'hi' => 'मुन्नर वेलनेस दिवस: प्रकृति थेरेपी वॉक, आयुर्वेद स्पा सत्र, वैकल्पिक चाय संग्रहालय दौरा।',
            'tl' => 'Araw ng kapakanan sa Munnar: lakad sa kalikasan, session sa Ayurveda spa, opsyonal na pagbisita sa museo ng tsaa.',
        ],
        'tour.5.day.4.route' => [
            'hi' => 'मुन्नर',
            'tl' => 'Munnar',
        ],
        'tour.5.day.4.stay' => [
            'hi' => 'मुन्नर रिसॉर्ट',
            'tl' => 'Munnar resort',
        ],
        'tour.5.day.4.timing' => [
            'hi' => 'पूरा दिन',
            'tl' => 'Buong araw',
        ],
        'tour.5.day.4.transport' => [
            'hi' => 'छोटे स्थानीय ट्रांसफर',
            'tl' => 'Maikli na lokal na transportasyon',
        ],
        'tour.5.day.5.activity' => [
            'hi' => 'कोची वापस ट्रांसफर, फोर्ट कोची हेरिटेज वॉकिंग टूर (चीनी मछली पकड़ने का जाल, डच पैलेस, स्पाइस मार्केट), कथकली नृत्य प्रदर्शन के साथ विदाई रात्रि भोज।',
            'tl' => 'Pagbalik sa Kochi, heritage walking tour sa Fort Kochi (tsinang fishing nets, Dutch Palace, spice market), farewell dinner na may palabas na sayaw ng Kathakali.',
        ],
        'tour.5.day.5.route' => [
            'hi' => 'मुन्नर → कोची',
            'tl' => 'Munnar → Kochi',
        ],
        'tour.5.day.5.stay' => [
            'hi' => 'कोची होटल [कन्फर्म]',
            'tl' => 'Kochi hotel [confirm]',
        ],
        'tour.5.day.5.timing' => [
            'hi' => 'सुबह',
            'tl' => 'Umaga',
        ],
        'tour.5.day.5.transport' => [
            'hi' => 'निजी वाहन, ~4 घंटे + वॉकिंग टूर',
            'tl' => 'Pribadong sasakyan, ~4 oras + walking tour',
        ],
        'tour.5.day.6.activity' => [
            'hi' => 'चेक-आउट, कोचि इंटरनेशनल एयरपोर्ट तक ट्रांसफर, व्यक्तिगत पोस्ट-रिट्रीट वेलनेस प्लान हस्तांतरण के साथ निर्गमन।',
            'tl' => 'Check-out, paglalakad sa Cochin Intl Airport, pag-uwi na may personalized post-retreat wellness plan.',
        ],
        'tour.5.day.6.route' => [
            'hi' => 'कोची होटल → COK एयरपोर्ट',
            'tl' => 'Kochi hotel → COK Airport',
        ],
        'tour.5.day.6.stay' => [
            'hi' => '—',
            'tl' => '—',
        ],
        'tour.5.day.6.timing' => [
            'hi' => 'सुबह',
            'tl' => 'Umaga',
        ],
        'tour.5.day.6.transport' => [
            'hi' => 'निजी वाहन, ~45 मिनट',
            'tl' => 'Pribadong sasakyan, ~45 min',
        ],
        'tour.5.entry_req' => [
            'hi' => 'फिलिपिनो नागरिकों के लिए मुफ्त 30-दिवसीय डबल-एंट्री e-टूरिस्ट वीज़ा (पायलट विंडो अगस्त 2025 – जुलाई 2026 — बुकिंग से पहले आधिकारिक भारतीय MEA स्रोतों से फिर से सत्यापित करें)।',
            'tl' => 'Libre na 30-araw na double-entry e-Tourist visa para sa mga mamamayan ng Pilipinas (pilot window Ago 2025 – Hul 2026 — kumpirmahin mulang opisyal na mga sanggunian ng MEA ng India bago mag-book).',
        ],
        'tour.5.highlights.0' => [
            'hi' => 'आयुर्वेड चिकित्सक की परामर्श',
            'tl' => 'Konsultasyon sa manggagamot ng Ayurveda',
        ],
        'tour.5.highlights.1' => [
            'hi' => 'हाउसबोट बैकवाटर्स',
            'tl' => 'Houseboat backwaters',
        ],
        'tour.5.highlights.2' => [
            'hi' => 'मुन्नार चाय का देश',
            'tl' => 'Mga taniman ng tsaa sa Munnar',
        ],
        'tour.5.highlights.3' => [
            'hi' => 'कथकली विदाई शाम',
            'tl' => 'Kathakali farewell evening',
        ],
        'tour.5.ops_notes.0' => [
            'hi' => 'चिकित्सा सलाहकार निजीकृत उपचार योजना निर्धारित करते हैं — आगमन शाम को शेड्यूल करें',
            'tl' => 'Ang konsultasyon ng manggagamawal ang magtatakda ng personalized treatment plan — ischedule sa gabing pagdating',
        ],
        'tour.5.ops_notes.1' => [
            'hi' => 'भोजन निर्धारित आयुर्वेदिक आहार है — आगमन से पहले आहार प्रतिबंध / एलर्जी की पुष्टि करें',
            'tl' => 'Ang mga pagkain ay ayurvedic diet na preskribido — kumpirma ang mga dietary restrictions / allergies bago pagdating',
        ],
        'tour.5.ops_notes.2' => [
            'hi' => 'उपचारों के लिए आराम की अवधि की आवश्यकता होती है — दोपहर का शेड्यूल हल्का रखें',
            'tl' => 'Ang mga treatment ay nangangailangan ng rest periods — panatilihing magaan ang hapon na schedule',
        ],
        'tour.5.ops_notes.3' => [
            'hi' => 'घुमावदार पहाड़ी सड़कें — निकलने से पहले भारी भोजन से बचें',
            'tl' => 'Mga winding hill roads — iminumungkahi na huwag kumain ng mabigat bago ang paglalakbay',
        ],
        'tour.5.ops_notes.4' => [
            'hi' => 'मुन्नार में ठंडा मौसम है — परतदार पहनावा सलाह दें',
            'tl' => 'Ang Munnar ay may malamig na klima — iminumungkahi ang paggamit ng layered clothing',
        ],
        'tour.5.ops_notes.5' => [
            'hi' => 'कथकली शो के लिए पहले से सीट बुकिंग आवश्यक है — कम से कम 48 घंटे पहले आरक्षित करें',
            'tl' => 'Ang Kathakali show ay nangangailangan ng advance seat booking — reserve ng hindi bababa sa 48 hrs bago',
        ],
        'tour.5.ops_notes.6' => [
            'hi' => 'एक घर ले जाने वाले आयुर्वेदिक दिनचर्या को प्रिंटेड / डिजिटल रूप में प्रदान करें',
            'tl' => 'Magbigay ng printed / digital take-home Ayurvedic routine bilang retention touchpoint',
        ],
        'tour.5.segment' => [
            'hi' => 'वेलनेस / चरण 3',
            'tl' => 'Wellness / Phase 3',
        ],
        'tour.5.tagline' => [
            'hi' => 'चिकित्सक द्वारा नेतृत्वित आयुर्वेद, हाउसबोट बैकवाटर और मुन्नार के चाय के पहाड़ — फिलिपिनो यात्रियों के लिए बनाया गया।',
            'tl' => 'Pinamunuan ng manggagamot na Ayurveda, houseboat backwaters at mga burol ng tsaa sa Munnar — idinisenyo para sa mga manlalakbay mula sa Pilipinas.',
        ],
        'tour.5.title' => [
            'hi' => 'केरल आयुर्वेद और वेलनेस रिट्रीट',
            'tl' => 'Kerala Ayurveda at Wellness Retreat',
        ],
    ];
}
