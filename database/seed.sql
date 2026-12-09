USE portfolio_db;

-- 1. Sinov foydalanuvchilari
-- Eslatma: Quyidagi standart test bcrypt xeshi "password" so'ziga tegishli.
-- "123456" paroli uchun PHP da: password_hash('123456', PASSWORD_BCRYPT) orqali yangilang.
INSERT IGNORE INTO users (id, full_name, email, password_hash, role, phone) VALUES
(1, 'Asadbek (Administrator)', 'admin@asadbek.uz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '+998901234567'),
(2, 'Sardorbek (Operator)', 'operator@asadbek.uz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operator', '+998912345678'),
(3, 'Jasurbek Karimov', 'jasur@mijoz.uz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+998933456789'),
(4, 'Malika Toshmatova', 'malika@mijoz.uz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+998944567890');

-- 2. Ko'nikmalar (8 ta yozuv)
INSERT IGNORE INTO skills (id, name, category, proficiency, icon_class) VALUES
(1, 'HTML5 va Semantik tuzilma', 'Frontend', 95, 'html5'),
(2, 'CSS3, Flexbox va Grid', 'Frontend', 92, 'css3'),
(3, 'JavaScript va jQuery', 'Frontend', 85, 'js'),
(4, 'UI/UX Dizayn (Figma)', 'UI/UX Dizayn', 92, 'figma'),
(5, 'Sof PHP (MVC arxitektura)', 'Backend', 82, 'php'),
(6, 'MySQL va Ma''lumotlar bazasi', 'Backend', 80, 'database'),
(7, 'C++ Dasturlash asoslari', 'Dasturlash tillari', 88, 'code'),
(8, 'Python Dasturlash tili', 'Dasturlash tillari', 78, 'python');

-- 3. Xizmatlar (5 ta yozuv)
INSERT IGNORE INTO services (id, title, slug, short_description, full_description, base_price, delivery_days) VALUES
(1, 'UI/UX Dizayn (Figma)', 'ui-ux-dizayn', 'Zamonaviy veb va mobil ilovalar interfeysini loyihalash.', 'Foydalanuvchi tajribasiga asoslangan zamonaviy maketlar, prototiplar va dizayn tizimlarini Figma dasturida noldan yaratib berish.', 150.00, 5),
(2, 'Landing Page Yaratish', 'landing-page', 'Mahsulot va xizmatlar uchun tezkor bir sahifali sayt.', 'Yuqori konversiyali, mobil qurilmalarga to''liq moslashgan (responsive) va tezkor yuklanuvchi bir sahifali veb-sayt.', 200.00, 7),
(3, 'Korporativ Veb-sayt', 'korporativ-veb-sayt', 'Kompaniya va tashkilotlar uchun ko''p sahifali rasmiy sayt.', 'Kompaniya faoliyati, xizmatlari, yangiliklari va mijozlar bilan aloqa tizimini o''z ichiga olgan to''liq veb-sayt.', 400.00, 14),
(4, 'Shaxsiy Portfolio va Rezyume', 'shaxsiy-portfolio', 'Mutaxassislar uchun shaxsiy brend va ishlar katalogi.', 'Dasturchi, dizayner yoki frilanserlarning loyihalari va rezyumesini namoyish etuvchi boshqaruv panelli sayt.', 180.00, 6),
(5, 'Web-ilova (PHP & MySQL)', 'web-ilova-php', 'Ma''lumotlar bazasi bilan ishlovchi dinamik boshqaruv tizimi.', 'Buyurtmalar, foydalanuvchilar va hisobotlarni boshqarish imkonini beruvchi maxsus server dasturiy ta''minoti.', 550.00, 20);

-- 4. Portfolio loyihalari (20 ta yozuv)
INSERT IGNORE INTO projects (id, service_id, title, slug, category, summary, description, technologies, client_name, cover_image, completed_date) VALUES
(1, 1, 'Andijon IT Akademiyasi UI Dizayni', 'andijon-it-akademiyasi-ui', 'UI/UX Dizayn', 'O''quv markazi uchun zamonaviy platforma maketi.', 'Talabalar va o''qituvchilar uchun qulay shaxsiy kabinet va kurslar katalogi dizayni.', 'Figma, UI Kit, Prototyping', 'Andijon IT Park', 'Web Designs (4).png', '2026-01-15'),
(2, 2, 'Smart O''quv Markazi Landing Page', 'smart-oquv-markazi', 'Web Dizayn', 'Abituriyentlar uchun ro''yxatdan o''tish sahifasi.', 'Kurslar jadvali, o''qituvchilar tarkibi va tezkor ariza qoldirish formasi.', 'HTML5, CSS3, jQuery', 'Smart Academy', 'Web Designs (5).png', '2026-01-28'),
(3, 4, 'UI/UX Dizayner Shaxsiy Portfoliysi', 'ui-ux-dizayner-portfolio', 'Frontend', 'Figma maketi asosida yaratilgan portfolio sayti.', 'Loyihalar filtri, mijozlar fikri slayderi va aloqa bo''limiga ega responsiv sayt.', 'HTML5, CSS3, JavaScript', 'Shaxsiy loyiha', 'Web Designs (2).png', '2026-02-10'),
(4, 3, 'Vodiy Qurilish Kompaniyasi Sayti', 'vodiy-qurilish-sayti', 'Web Dizayn', 'Turar-joy majmualari katalogi va narxlar kalkulyatori.', 'Xonadonlar rejasini ko''rish va menejer bilan bog''lanish tizimi.', 'HTML5, CSS3, jQuery, PHP', 'Vodiy Stroy Invest', 'Web Designs (3).png', '2026-02-22'),
(5, 5, 'Elektron Kutubxona Boshqaruv Tizimi', 'elektron-kutubxona-tizimi', 'To''liq Web-ilova', 'Kitoblar hisobi va band qilish axborot tizimi.', 'Kitob nusxalarini berish, qaytarish muddatini nazorat qilish va CSV hisobot.', 'PHP MVC, MySQL, Bootstrap', 'KUAF Kutubxonasi', 'Web Designs (1).png', '2026-03-05'),
(6, 1, 'MedClinic Mobil Ilova Interfeysi', 'medclinic-mobil-ui', 'Ilova Dizayni', 'Shifokor qabuliga onlayn yozilish ilovasi dizayni.', 'Bemorlar uchun qulay qidiruv, shifokor reytingi va elektron navbat ekranlari.', 'Figma, Auto Layout', 'MedClinic Andijon', 'Web Designs (5).png', '2026-03-18'),
(7, 2, 'Organic Mevalar Eksporti Landing', 'organic-mevalar-eksporti', 'Frontend', 'Qishloq xo''jaligi mahsulotlari eksporti uchun sahifa.', 'Uch tilda ishlovchi katalog va ulgurji buyurtma so''rovi formasi.', 'HTML5, CSS3, JavaScript', 'AgroExport UZ', 'Web Designs.png', '2026-04-02'),
(8, 3, 'AvtoServis va Ehtiyot Qismlar Portali', 'avtoservis-portali', 'To''liq Web-ilova', 'Avtomobil ta''mirlash xizmatlari va diagnostika qaydlari.', 'Mijozlar avtomobil tarixini tekshirishi va ustaga navbat olishi mumkin.', 'PHP, MySQL, jQuery', 'AvtoMaster Pro', 'Web Designs (2).png', '2026-04-19'),
(9, 4, 'Fotograf va Videograf Portfoliysi', 'fotograf-portfoliysi', 'Web Dizayn', 'Yuqori sifatli galereya va xizmat paketlari sayti.', 'To''y va tadbirlar uchun foto-video xizmatlar narxlari va bron qilish.', 'HTML5, CSS3, Lightbox JS', 'Studio Art', 'Web Designs (3).png', '2026-05-04'),
(10, 1, 'E-Commerce Kiyim Do''koni Dizayni', 'ecommerce-kiyim-dokoni', 'UI/UX Dizayn', 'Onlayn do''kon uchun savatcha va to''lov sahifalari.', 'O''lcham va rang tanlash, chegirmalar bloki hamda mobil versiya maketi.', 'Figma, Design System', 'TrendWear', 'Web Designs.png', '2026-05-20'),
(11, 2, 'Ingliz Tili Intensiv Kurslari Sahifasi', 'ingliz-tili-kurslari', 'Frontend', 'IELTS tayyorlov kurslari uchun reklama sahifasi.', 'Darajani aniqlash testi va bepul sinov darsiga yozilish formasi.', 'HTML5, CSS3, jQuery', 'Lingua Center', 'Web Designs (4).png', '2026-06-08'),
(12, 5, 'O''quv Markazi Davomat va To''lov Tizimi', 'oquv-markazi-crm', 'To''liq Web-ilova', 'Guruhlar, talabalar davomati va oylik to''lovlar nazorati.', 'Administrator va o''qituvchilar uchun alohida huquqli boshqaruv paneli.', 'Sof PHP, MySQL, PDO', 'Billion Education', 'Web Designs (2).png', '2026-06-25'),
(13, 3, 'Turizm va Sayohat Agentligi Veb-sayti', 'turizm-agentligi-sayti', 'Web Dizayn', 'O''zbekiston bo''ylab sayohat paketlari va gid xizmatlari.', 'Samarqand, Buxoro va Xiva turlarini tanlash va band qilish imkoniyati.', 'HTML5, CSS3, JS, PHP', 'SilkRoad Travel', 'Web Designs (1).png', '2026-07-11'),
(14, 1, 'Kripto va Moliya Dashboard UI', 'moliya-dashboard-ui', 'UI/UX Dizayn', 'Xarajatlar va daromadlarni tahlil qiluvchi boshqaruv paneli.', 'Grafiklar, tranzaksiyalar jadvali va qorong''i (Dark Mode) mavzu dizayni.', 'Figma, Charts UI', 'FinTech Lab', 'Web Designs (4).png', '2026-07-29'),
(15, 4, 'Arxitektor va Interyer Dizayner Sayti', 'arxitektor-portfoliysi', 'Frontend', 'Uy va ofis dizayni loyihalari taqdimoti.', 'Loyihalarni toifalar bo''yicha filtrlash va smeta hisoblash kalkulyatori.', 'HTML5, CSS3, jQuery', 'ArchStudio', 'Web Designs (3).png', '2026-08-14'),
(16, 2, 'Mebel Ishlab Chiqarish Katalogi', 'mebel-katalogi-landing', 'Web Dizayn', 'Buyurtma asosida oshxona va ofis mebellari sayti.', 'Material va o''lcham tanlash hamda bepul o''lchovchi chaqirish formasi.', 'HTML5, CSS3, JavaScript', 'Comfort Mebel', 'Web Designs.png', '2026-09-03'),
(17, 5, 'Talabalar Turar Joyi Joylashtirish Tizimi', 'ttj-joylashtirish-tizimi', 'To''liq Web-ilova', 'Yotoqxona xonalari sig''imi va arizalar navbati tizimi.', 'Talaba arizasini ko''rib chiqish va bo''sh o''ringa biriktirish algoritmi.', 'PHP MVC, MySQL', 'Universitet Loyihasi', 'Web Designs (1).png', '2026-09-21'),
(18, 1, 'Oziq-ovqat Yetkazib Berish Ilovasi UI', 'food-delivery-ui', 'Ilova Dizayni', 'Restoran menyusi va kuryer kuzatuvi dizayni.', 'Tezkor buyurtma berish va buyurtma holatini xaritada ko''rish ekranlari.', 'Figma, Mobile UI', 'TezTaom', 'Web Designs (5).png', '2026-10-10'),
(19, 3, 'Yuridik Maslahat Markazi Sayti', 'yuridik-maslahat-sayti', 'Web Dizayn', 'Advokatlik byurosi xizmatlari va onlayn konsultatsiya.', 'Mijozlar savollarini qabul qilish va hujjat namunalarini yuklab olish.', 'HTML5, CSS3, PHP', 'Adolat Konsalt', 'Web Designs (2).png', '2026-10-27'),
(20, 4, 'Frontend Dasturchi Rezyume Shablon', 'frontend-rezyume-shablon', 'Grafik Dizayn', 'Minimalist va chop etishga mos elektron rezyume hamda brend materiallari.', 'Ko''nikmalar darajasi, ish tajribasi va PDF shaklda yuklab olish tugmasi.', 'Figma, HTML5, CSS3', 'Open Source', 'Web Designs.png', '2026-11-15');

-- 5. Mijoz xizmat so'rovlari (6 ta yozuv)
INSERT IGNORE INTO client_requests (id, user_id, service_id, project_id, assigned_to, project_title, requirements, proposed_budget, estimated_price, deadline, status, operator_note) VALUES
(1, 3, 2, 2, 2, 'O''quv markazi uchun Landing Page', 'Bizga abituriyentlarni jalb qilish uchun tezkor va chiroyli 1 sahifali sayt kerak. Telegram botga ariza tushishi maqsadga muvofiq.', 180.00, 200.00, '2026-12-20', 'yakunlandi', 'Loyiha muvaffaqiyatli topshirildi va portfolioga qo''shildi.'),
(2, 4, 1, NULL, 2, 'Go''zallik saloni mobil ilova dizayni', 'Mijozlar usta va vaqtni tanlab yozilishi uchun 8 ta ekrandan iborat Figma dizayn kerak.', 140.00, 150.00, '2026-12-25', 'qabul_qilindi', 'Texnik topshiriq tasdiqlandi, ish boshlandi.'),
(3, 3, 5, NULL, 2, 'Omborxona hisob-kitob web-ilovasi', 'Kirim-chiqim mahsulotlar qoldig''ini nazorat qiluvchi PHP va MySQL tizimi kerak.', 500.00, 550.00, '2027-01-15', 'baholanmoqda', 'Jadvallar tuzilmasi va funksional talablar o''rganilmoqda.'),
(4, 4, 4, NULL, NULL, 'Shaxsiy blog va portfolio sayti', 'O''zimning maqolalarim va dizayn ishlarimni joylashtirish uchun shaxsiy sayt buyurtma qilmoqchiman.', 160.00, NULL, '2026-12-30', 'yangi', NULL),
(5, 3, 3, NULL, 2, 'Kichik biznes uchun korporativ sayt', 'Kompaniya haqida ma''lumot va xizmatlar katalogi bo''lishi kerak.', 250.00, 400.00, '2027-01-10', 'rad_etildi', 'Belgilangan byudjet ko''p sahifali korporativ sayt hajmiga mos kelmadi.'),
(6, 4, 2, NULL, 2, 'Yangi yil aksiyasi uchun promo sahifa', 'Chegirmalar va taymerga ega qisqa muddatli reklama sahifasi.', 120.00, 130.00, '2026-12-18', 'qabul_qilindi', 'Tezkor tartibda bajarishga qabul qilindi.');

-- 6. Yuklangan fayllar metama'lumotlari (3 ta yozuv)
INSERT IGNORE INTO files (id, related_type, related_id, original_name, stored_name, file_type, mime_type, file_size, uploaded_by) VALUES
(1, 'project', 1, 'andijon-it-akademiyasi-ui.png', 'proj_1_cover_2026.png', 'image', 'image/png', 82896, 1),
(2, 'request', 2, 'texnik-topshiriq-salon.pdf', 'req_2_brief_2026.pdf', 'pdf', 'application/pdf', 245760, 4),
(3, 'resume', 1, 'Asadbek-UIUX-CV.pdf', 'asadbek_cv_2026.pdf', 'pdf', 'application/pdf', 154320, 1);

-- 7. Mijozlar fikri (4 ta yozuv - saytdagi karusel bilan mos)
INSERT IGNORE INTO testimonials (id, client_name, client_role, quote, avatar_image, is_active, sort_order) VALUES
(1, 'Sardorbek', 'Bosh direktor (CEO)', 'Asadbek bilan ishlash juda qulay bo''ldi. Saytimiz dizayni zamonaviy, tushunarli va foydalanuvchilar uchun ancha qulay ko''rinishga keldi.', 'Ellipse 10.png', 1, 1),
(2, 'Dilshod', 'Bosh direktor (CEO)', 'Loyihaning har bir bosqichida tezkor aloqa va sifatli yondashuvni ko''rdik. Yakuniy natija kutganimizdan ham a''lo darajada chiqdi.', 'Ellipse 10.png', 1, 2),
(3, 'Asadbek', 'Mahsulot rahbari', 'Asadbek belgilangan muddatdan oldin toza va tushunarli interfeys topshirdi. Foydalanuvchi oqimlari yengillashdi va mahsulot konversiyasi oshdi.', 'Photo.png', 1, 3),
(4, 'Kamron', 'Asoschi', 'Tipografika, bo''shliq va vizual iyerarxiyaga bo''lgan e''tibori tahsinga loyiq. Veb va mobil qayta dizayn jarayoni juda silliq o''tdi.', 'Ellipse 10.png', 1, 4);

-- 8. Aloqa xabarlari (2 ta yozuv)
INSERT IGNORE INTO contact_messages (id, sender_name, sender_email, subject, message, email_sent, is_read) VALUES
(1, NULL, 'hamkor@kompaniya.uz', 'Sayt orqali murojaat', NULL, 1, 0),
(2, 'Azizbek Rahimov', 'azizbek@startup.uz', 'Mobil ilova dizayni bo''yicha taklif', 'Assalomu alaykum! Yangi fintech ilovamiz uchun UI/UX dizayn bo''yicha hamkorlik qilmoqchi edik.', 1, 1);
