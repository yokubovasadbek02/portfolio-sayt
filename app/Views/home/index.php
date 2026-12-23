<?php
$assetBasePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
?>
<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asadbek — UI &amp; UX Dizayner</title>
    <meta name="description"
        content="Asadbek — zamonaviy, qulay va foydalanuvchilar uchun samarali veb-saytlar, mobil ilovalar va brend dizaynini yaratuvchi UI &amp; UX dizayner.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($assetBasePath, ENT_QUOTES, 'UTF-8') ?>/css/style.css">
</head>

<body>

    <!-- ================= HEADER ================= -->
    <header class="header" id="header">
        <div class="container nav-inner">

            <a href="#home" class="logo" aria-label="AsadbekUIUX — bosh sahifaga o‘tish">
                <span class="logo-text"><strong>Asadbek</strong>UIUX</span>
            </a>

            <div class="nav-group">
                <nav class="navbar" id="navbar" aria-label="Asosiy menyu">
                    <ul class="nav-list">
                        <li><a href="#home" class="nav-link active">Bosh sahifa</a></li>
                        <li><a href="#about" class="nav-link">Men haqimda</a></li>
                        <li><a href="#services" class="nav-link">Xizmatlar</a></li>
                        <li><a href="#projects" class="nav-link">Loyihalar</a></li>
                        <li><a href="#testimonials" class="nav-link">Fikrlar</a></li>
                        <li><a href="#contact" class="nav-link">Aloqa</a></li>
                        <?php if (\App\Core\Auth::check()): ?>
                            <?php
                            $displayName = trim(preg_replace('/\s*\([^)]*\)\s*$/', '', \App\Core\Auth::fullName() ?? ''));
                            $roleLabel = ucfirst(\App\Core\Auth::role() ?? 'user');
                            ?>
                            <?php if (\App\Core\Auth::isUser()): ?>
                                <li><a href="/submit" class="nav-link">Ariza yuborish</a></li>
                            <?php endif; ?>
                            <?php if (\App\Core\Auth::hasRole([\App\Core\Auth::ROLE_ADMIN, \App\Core\Auth::ROLE_OPERATOR])): ?>
                                <li><a href="/submissions" class="nav-link">Arizalar</a></li>
                            <?php endif; ?>
                            <li><span class="nav-link nav-user"><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8') ?>)</span></li>
                            <li><a href="/logout" class="nav-link">Chiqish</a></li>
                        <?php else: ?>
                            <li><a href="/login" class="nav-link">Kirish</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>

                <button type="button" class="btn btn-primary hire-btn" id="downloadCvBtn">CV yuklab olish</button>

                <button class="nav-toggle" id="navToggle" aria-label="Menyuni ochish yoki yopish" aria-expanded="false"
                    aria-controls="navbar">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <main id="main">

        <!-- ================= HERO ================= -->
        <section class="hero section" id="home">
            <div class="container hero-inner">

                <div class="hero-text">
                    <p class="hero-eyebrow">Salom, men</p>
                    <p class="hero-name">Asadbek</p>
                    <h1 class="hero-title">
                        <span class="title-line-1">UI &amp; UX</span>
                        <span class="title-line-2">Dizayner</span>
                    </h1>
                    <p class="hero-desc">
                        Foydalanuvchilar uchun qulay, zamonaviy va estetik raqamli mahsulotlar
                        yarataman. Har bir interfeysda aniqlik, qulaylik va biznes maqsadlariga
                        mos yechimga e’tibor qarataman.
                    </p>
                    <div class="hero-actions">
                        <a href="#contact" class="btn btn-primary btn-hire">Ishga taklif qilish</a>
                    </div>
                </div>

                <div class="hero-media">
                    <div class="hero-avatar">
                        <img src="../images/logo_1.png" alt="UI va UX dizayner Asadbekning portreti" class="avatar-img">
                    </div>
                    <ul class="social-list">
                        <li>
                            <a href="#" class="social-link" aria-label="Facebook">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M12 2.04c-5.5 0-9.96 4.46-9.96 9.96 0 4.97 3.64 9.09 8.4 9.84v-6.96H7.9v-2.88h2.54V9.8c0-2.51 1.5-3.9 3.78-3.9 1.1 0 2.24.2 2.24.2v2.46H15.2c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.44 2.88h-2.34v6.96c4.76-.75 8.4-4.87 8.4-9.84 0-5.5-4.46-9.96-9.96-9.96z" />
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="social-link" aria-label="Twitter">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z" />
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="social-link" aria-label="Instagram">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"
                                    aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="5" />
                                    <circle cx="12" cy="12" r="4" />
                                    <circle cx="17.4" cy="6.6" r="1.2" fill="currentColor" stroke="none" />
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="social-link" aria-label="LinkedIn">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z" />
                                </svg>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </section>

        <!-- ================= ABOUT ME ================= -->
        <section class="about section" id="about">
            <div class="container about-inner">

                <div class="about-media">
                    <div class="about-avatar">
                        <img src="../images/Background copy 2.png" alt="Asadbek — UI va UX dizayner" class="avatar-img">
                    </div>
                </div>

                <div class="about-content">
                    <h2 class="section-title">Men haqimda</h2>
                    <p class="about-bio">
                        Veb-saytlar, mobil ilovalar va brend tizimlari uchun interfeyslar
                        loyihalash bo‘yicha tajribali dizaynerman. Foydalanuvchi tajribasini
                        chuqur tahlil qilib, sodda va samarali dizaynlar yarataman.
                    </p>

                    <div class="skills-list">
                        <div class="skill-item">
                            <div class="skill-label">UX dizayn</div>
                            <div class="skill-track" role="progressbar" aria-label="UX dizayn" aria-valuenow="92"
                                aria-valuemin="0" aria-valuemax="100">
                                <div class="skill-fill" style="--level: 92%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-label">Veb-sayt dizayni</div>
                            <div class="skill-track" role="progressbar" aria-label="Veb-sayt dizayni" aria-valuenow="86"
                                aria-valuemin="0" aria-valuemax="100">
                                <div class="skill-fill" style="--level: 86%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-label">Ilova dizayni</div>
                            <div class="skill-track" role="progressbar" aria-label="Ilova dizayni" aria-valuenow="95"
                                aria-valuemin="0" aria-valuemax="100">
                                <div class="skill-fill" style="--level: 95%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-label">Grafik dizayn</div>
                            <div class="skill-track" role="progressbar" aria-label="Grafik dizayn" aria-valuenow="90"
                                aria-valuemin="0" aria-valuemax="100">
                                <div class="skill-fill" style="--level: 90%"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ================= SERVICES ================= -->
        <section class="services section" id="services">
            <div class="container">

                <div class="section-head">
                    <h2 class="section-title">Xizmatlar</h2>
                    <p class="section-sub">Raqamli mahsulotingizni g‘oyadan tortib tayyor dizayn tizimigacha
                        professional darajada ishlab chiqishda yordam beraman.</p>
                </div>

                <div class="services-grid">

                    <article class="service-card">
                        <div class="service-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="6" y="7" width="22" height="16" rx="2.5" />
                                <path d="M6 13h22" />
                                <rect x="20" y="25" width="22" height="16" rx="2.5" />
                                <path d="M24 31h10" />
                                <path d="M24 36h6" />
                                <path d="M36 11l3 3-3 3" />
                                <path d="M12 29l-3 3 3 3" />
                            </svg>
                        </div>
                        <h3>UI/UX</h3>
                        <p>Foydalanuvchi oqimlari, prototiplar va qulay interfeyslarni loyihalash.</p>
                    </article>

                    <article class="service-card">
                        <div class="service-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="6" y="8" width="36" height="26" rx="3" />
                                <path d="M6 15h36" />
                                <path d="M16 40h16" />
                                <path d="M24 34v6" />
                                <path d="M17 22l-4 3.5 4 3.5" />
                                <path d="M31 22l4 3.5-4 3.5" />
                                <path d="M26 20l-4 11" />
                            </svg>
                        </div>
                        <h3>Veb dizayn</h3>
                        <p>Zamonaviy, responsiv va konversiyaga yo‘naltirilgan veb-saytlar yaratish.</p>
                    </article>

                    <article class="service-card">
                        <div class="service-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="13" y="5" width="22" height="38" rx="4" />
                                <path d="M20 9h8" />
                                <rect x="17" y="14" width="14" height="10" rx="1.5" />
                                <path d="M17 29h6" />
                                <path d="M26 29h5" />
                                <circle cx="24" cy="38" r="1.6" fill="currentColor" stroke="none" />
                            </svg>
                        </div>
                        <h3>Ilova dizayni</h3>
                        <p>iOS va Android platformalari uchun qulay hamda jozibador mobil ilovalar dizayni.</p>
                    </article>

                    <article class="service-card">
                        <div class="service-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="6" y="8" width="36" height="28" rx="3" />
                                <path d="M6 15h36" />
                                <path d="M14 27l7-7 6 6 5-4 4 5" />
                                <circle cx="17" cy="21" r="2" />
                                <path d="M18 41h12" />
                            </svg>
                        </div>
                        <h3>Grafik dizayn</h3>
                        <p>Logotip, brendbuk va vizual materiallar orqali kuchli brend qiyofasini yaratish.</p>
                    </article>

                </div>
            </div>
        </section>

        <!-- ================= PROJECTS ================= -->
        <section class="projects section" id="projects">
            <div class="container">

                <div class="section-head">
                    <h2 class="section-title">Loyihalarim</h2>
                    <p class="section-sub">Veb-saytlar, mobil ilovalar va brending yo‘nalishlarida amalga oshirilgan
                        saralangan ishlarim bilan tanishing.</p>
                </div>

                <div class="filter-bar" role="tablist" aria-label="Loyihalarni toifa bo‘yicha saralash">
                    <button type="button" class="filter-btn" data-filter="all">Barchasi</button>
                    <button type="button" class="filter-btn" data-filter="uiux">UI/UX</button>
                    <button type="button" class="filter-btn active" data-filter="web">Veb dizayn</button>
                    <button type="button" class="filter-btn" data-filter="app">Ilova dizayni</button>
                    <button type="button" class="filter-btn" data-filter="graphic">Grafik dizayn</button>
                </div>

                <div class="projects-grid" id="projectsGrid">

                    <article class="project-card" data-category="web">
                        <div class="project-thumb">
                            <img src="../images/Web Designs (5).png" alt="" class="shot-back" aria-hidden="true">
                            <img src="../images/Web Designs (4).png" alt="AirCalling Landing sahifa dizayni"
                                class="shot-front">
                        </div>
                        <div class="project-info">
                            <span class="project-tag">Veb dizayn</span>
                            <h3>AirCalling Landing sahifa dizayni</h3>
                        </div>
                    </article>

                    <article class="project-card" data-category="web">
                        <div class="project-thumb">
                            <img src="../images/Web Designs (3).png" alt="" class="shot-back" aria-hidden="true">
                            <img src="../images/Web Designs (2).png" alt="Biznes Landing sahifa dizayni"
                                class="shot-front">
                        </div>
                        <div class="project-info">
                            <span class="project-tag">Veb dizayn</span>
                            <h3>Biznes Landing sahifa dizayni</h3>
                        </div>
                    </article>

                    <article class="project-card" data-category="web">
                        <div class="project-thumb">
                            <img src="../images/Web Designs (1).png" alt="" class="shot-back" aria-hidden="true">
                            <img src="../images/Web Designs.png" alt="E-tijorat veb-sahifa dizayni" class="shot-front">
                        </div>
                        <div class="project-info">
                            <span class="project-tag">Veb dizayn</span>
                            <h3>E-tijorat veb-sahifa dizayni</h3>
                        </div>
                    </article>

                    <article class="project-card" data-category="uiux">
                        <div class="project-thumb">
                            <img src="../images/Web Designs (3).png" alt="" class="shot-back" aria-hidden="true">
                            <img src="../images/Web Designs (4).png" alt="SaaS tahliliy UI/UX tizimi"
                                class="shot-front">
                        </div>
                        <div class="project-info">
                            <span class="project-tag">UI/UX</span>
                            <h3>SaaS tahliliy UI/UX tizimi</h3>
                        </div>
                    </article>

                    <article class="project-card" data-category="app">
                        <div class="project-thumb">
                            <img src="../images/Web Designs (1).png" alt="" class="shot-back" aria-hidden="true">
                            <img src="../images/Web Designs (5).png" alt="Voice Connect mobil ilova dizayni"
                                class="shot-front">
                        </div>
                        <div class="project-info">
                            <span class="project-tag">Ilova dizayni</span>
                            <h3>Voice Connect ilova dizayni</h3>
                        </div>
                    </article>

                    <article class="project-card" data-category="graphic">
                        <div class="project-thumb">
                            <img src="../images/Web Designs (2).png" alt="" class="shot-back" aria-hidden="true">
                            <img src="../images/Web Designs.png" alt="Moda do‘koni brend identifikatsiyasi"
                                class="shot-front">
                        </div>
                        <div class="project-info">
                            <span class="project-tag">Grafik dizayn</span>
                            <h3>Moda do‘koni brend identifikatsiyasi</h3>
                        </div>
                    </article>

                </div>
            </div>
        </section>

        <!-- ================= TESTIMONIALS ================= -->
        <section class="testimonials section" id="testimonials">
            <div class="container">

                <div class="section-head">
                    <h2 class="section-title">Mijozlar fikri</h2>
                    <p class="section-sub">Hamkorlik qilgan mijozlar va jamoa rahbarlarining loyihalar sifati hamda
                        natijalar haqidagi fikrlari.</p>
                </div>

                <div class="testimonials-viewport">
                    <div class="testimonials-track" id="testimonialsTrack">

                        <article class="testimonial-card" data-slide="0">
                            <img src="../images/Ellipse 10.png" alt="Mijoz surati" class="client-avatar">
                            <div class="testimonial-body">
                                <p class="testimonial-text">
                                    <span class="quote-mark quote-open" aria-hidden="true">“</span>Asadbek bilan ishlash
                                    juda qulay bo‘ldi. Saytimiz dizayni zamonaviy, tushunarli va foydalanuvchilar uchun
                                    ancha qulay ko‘rinishga keldi.<span class="quote-mark quote-close"
                                        aria-hidden="true">”</span>
                                </p>
                                <div class="testimonial-client">
                                    <h4>Sardorbek</h4>
                                    <span class="client-role">Bosh direktor (CEO)</span>
                                </div>
                            </div>
                        </article>

                        <article class="testimonial-card is-active" data-slide="1">
                            <img src="../images/Ellipse 10.png" alt="Mijoz surati" class="client-avatar">
                            <div class="testimonial-body">
                                <p class="testimonial-text">
                                    <span class="quote-mark quote-open" aria-hidden="true">“</span>Loyihaning har bir
                                    bosqichida tezkor aloqa va sifatli yondashuvni ko‘rdik. Yakuniy natija kutganimizdan
                                    ham a’lo darajada chiqdi.<span class="quote-mark quote-close"
                                        aria-hidden="true">”</span>
                                </p>
                                <div class="testimonial-client">
                                    <h4>Dilshod</h4>
                                    <span class="client-role">Bosh direktor (CEO)</span>
                                </div>
                            </div>
                        </article>

                        <article class="testimonial-card" data-slide="2">
                            <img src="../images/Photo.png" alt="Mijoz surati" class="client-avatar">
                            <div class="testimonial-body">
                                <p class="testimonial-text">
                                    <span class="quote-mark quote-open" aria-hidden="true">“</span>Asadbek belgilangan
                                    muddatdan oldin toza va tushunarli interfeys topshirdi. Foydalanuvchi oqimlari
                                    yengillashdi va mahsulot konversiyasi oshdi.<span class="quote-mark quote-close"
                                        aria-hidden="true">”</span>
                                </p>
                                <div class="testimonial-client">
                                    <h4>Asadbek</h4>
                                    <span class="client-role">Mahsulot rahbari</span>
                                </div>
                            </div>
                        </article>

                        <article class="testimonial-card" data-slide="3">
                            <img src="../images/Ellipse 10.png" alt="Mijoz surati" class="client-avatar">
                            <div class="testimonial-body">
                                <p class="testimonial-text">
                                    <span class="quote-mark quote-open" aria-hidden="true">“</span>Tipografika, bo‘shliq
                                    va vizual iyerarxiyaga bo‘lgan e’tibori tahsinga loyiq. Veb va mobil qayta dizayn
                                    jarayoni juda silliq o‘tdi.<span class="quote-mark quote-close"
                                        aria-hidden="true">”</span>
                                </p>
                                <div class="testimonial-client">
                                    <h4>Kamron</h4>
                                    <span class="client-role">Asoschi</span>
                                </div>
                            </div>
                        </article>

                    </div>
                </div>

                <div class="testimonial-dots" id="testimonialDots" role="tablist" aria-label="Mijozlar fikri slaydlari">
                    <button type="button" class="dot-btn" data-slide="0" aria-label="Slayd 1"></button>
                    <button type="button" class="dot-btn is-active" data-slide="1" aria-label="Slayd 2"></button>
                    <button type="button" class="dot-btn" data-slide="2" aria-label="Slayd 3"></button>
                    <button type="button" class="dot-btn" data-slide="3" aria-label="Slayd 4"></button>
                </div>

            </div>
        </section>

        <!-- ================= CONTACT ================= -->
        <section class="contact section" id="contact">
            <div class="container contact-inner">
                <h2 class="section-title">Birgalikda dizayn yaratamiz</h2>
                <p class="contact-text">
                    Yangi loyiha boshlamoqchimisiz? Email manzilingizni qoldiring,
                    tez orada siz bilan bog‘lanaman.
                </p>
                <form class="contact-form" id="contactForm" novalidate>
                    <input type="email" id="email" name="email" placeholder="Email manzilingizni kiriting"
                        aria-label="Email manzilingiz" autocomplete="email" required>
                    <button type="submit" class="btn btn-primary btn-contact">Bog‘lanish</button>
                </form>
                <p class="form-status" id="formStatus" role="status" aria-live="polite"></p>
            </div>
        </section>

    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="footer">
        <div class="footer-main">
            <div class="container footer-top">

                <a href="#home" class="logo" aria-label="AsadbekUIUX — bosh sahifaga o‘tish">
                    <img src="../images/Photo.png" alt="" class="logo-icon" aria-hidden="true">
                    <span class="logo-text"><strong>Asadbek</strong>UIUX</span>
                </a>

                <ul class="footer-nav">
                    <li><a href="#home">Bosh sahifa</a></li>
                    <li><a href="#about">Men haqimda</a></li>
                    <li><a href="#services">Xizmatlar</a></li>
                    <li><a href="#projects">Loyihalar</a></li>
                    <li><a href="#testimonials">Fikrlar</a></li>
                    <li><a href="#contact">Aloqa</a></li>
                </ul>

                <ul class="social-list social-list-footer">
                    <li>
                        <a href="#" class="social-link" aria-label="Facebook">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M12 2.04c-5.5 0-9.96 4.46-9.96 9.96 0 4.97 3.64 9.09 8.4 9.84v-6.96H7.9v-2.88h2.54V9.8c0-2.51 1.5-3.9 3.78-3.9 1.1 0 2.24.2 2.24.2v2.46H15.2c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.44 2.88h-2.34v6.96c4.76-.75 8.4-4.87 8.4-9.84 0-5.5-4.46-9.96-9.96-9.96z" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"
                                aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" />
                                <circle cx="12" cy="12" r="4" />
                                <circle cx="17.4" cy="6.6" r="1.2" fill="currentColor" stroke="none" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="social-link" aria-label="LinkedIn">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z" />
                            </svg>
                        </a>
                    </li>
                </ul>

            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <p>© 2026 <span class="text-accent">AsadbekUIUX</span> Barcha huquqlar himoyalangan.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/jquery@4.1.0/dist/jquery.min.js"></script>
    <script src="<?= htmlspecialchars($assetBasePath, ENT_QUOTES, 'UTF-8') ?>/js/script.js"></script>
</body>

</html>