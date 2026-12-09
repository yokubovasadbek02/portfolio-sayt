$(function () {

    /* ---------- Elements ---------- */
    const $header = $('#header');
    const $navToggle = $('#navToggle');
    const $navbar = $('#navbar');

    /* =====================================================
       1. Mobile navigation
       ===================================================== */
    function closeMenu() {
        $navbar.removeClass('open');
        $navToggle.removeClass('open');
        $navToggle.attr('aria-expanded', 'false');
    }

    $navToggle.on('click', (e) => {
        e.stopPropagation();
        const isOpen = $navbar.toggleClass('open').hasClass('open');
        $navToggle.toggleClass('open', isOpen);
        $navToggle.attr('aria-expanded', String(isOpen));
    });

    $navbar.find('a').on('click', closeMenu);

    $(document).on('click', (e) => {
        if ($navbar.hasClass('open') &&
            !$navbar.is(e.target) && !$navbar.has(e.target).length &&
            !$navToggle.is(e.target) && !$navToggle.has(e.target).length) {
            closeMenu();
        }
    });

    $(document).on('keydown', (e) => {
        if (e.key === 'Escape') closeMenu();
    });

    /* =====================================================
       2. Header shadow on scroll
       ===================================================== */
    function onScroll() {
        $header.toggleClass('scrolled', $(window).scrollTop() > 24);
    }

    $(window).on('scroll', onScroll);
    onScroll();

    /* =====================================================
       3. Active navigation link
       ===================================================== */
    const $navLinks = $('.nav-link');
    const $sections = $('section[id]');

    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const id = $(entry.target).attr('id');
            $navLinks.each(function () {
                $(this).toggleClass('active', $(this).attr('href') === '#' + id);
            });
        });
    }, { rootMargin: '-40% 0px -55% 0px' });

    $sections.each(function () { sectionObserver.observe(this); });

    /* =====================================================
       4. Projects filtering
       ===================================================== */
    const $filterBtns = $('.filter-btn');
    const $projectCards = $('.project-card');

    function applyProjectFilter(filter) {
        $projectCards.each(function () {
            $(this).toggleClass('hide', filter !== 'all' && $(this).data('category') !== filter);
        });
    }

    $filterBtns.on('click', function () {
        $filterBtns.removeClass('active');
        $(this).addClass('active');
        applyProjectFilter($(this).data('filter'));
    });

    const initialFilter = $filterBtns.filter('.active').data('filter') || 'all';
    applyProjectFilter(initialFilter);

    /* =====================================================
       5. Testimonials carousel
       ===================================================== */
    const $track = $('#testimonialsTrack');
    const $slides = $track.find('.testimonial-card');
    const $dots = $('#testimonialDots .dot-btn');
    let activeSlide = 1;

    function goToSlide(index) {
        if (!$slides.length) return;
        activeSlide = (index + $slides.length) % $slides.length;
        $track.css('transform', `translateX(-${activeSlide * 100}%)`);
        $slides.removeClass('is-active').eq(activeSlide).addClass('is-active');
        $dots.removeClass('is-active').eq(activeSlide).addClass('is-active');
    }

    $dots.on('click', function () {
        goToSlide(Number($(this).data('slide')));
    });

    $slides.on('click', function () {
        const idx = Number($(this).data('slide'));
        if (idx !== activeSlide) goToSlide(idx);
    });

    goToSlide(activeSlide);

    /* =====================================================
       6. Contact form feedback
       ===================================================== */
    const $form = $('#contactForm');
    const $email = $('#email');
    const $status = $('#formStatus');

    $form.on('submit', function (e) {
        e.preventDefault();
        const emailVal = $.trim($email.val());
        const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal);

        if (!isValid) {
            $status.removeClass('success').addClass('error').text('Iltimos, to‘g‘ri email manzilini kiriting.');
            $email.trigger('focus');
            return;
        }

        $status.removeClass('error').addClass('success').text('Rahmat! Asadbek tez orada siz bilan bog‘lanadi.');
        this.reset();
    });

    /* =====================================================
       7. Download CV action
       ===================================================== */
    $('#downloadCvBtn').on('click', function () {
        const cvText = [
            'ASADBEK — UI & UX DIZAYNER',
            '===========================',
            'Ko‘nikmalar: UX dizayn (92%), Veb-sayt dizayni (86%), Ilova dizayni (95%), Grafik dizayn (90%)',
            'Xizmatlar: UI/UX, Veb dizayn, Ilova dizayni, Grafik dizayn',
            'Loyihalar: AirCalling Landing sahifa dizayni, Biznes Landing sahifa dizayni, E-tijorat veb-sahifa dizayni'
        ].join('\n');

        const blob = new Blob([cvText], { type: 'text/plain;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'Asadbek-UIUX-CV.txt';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    });

});
