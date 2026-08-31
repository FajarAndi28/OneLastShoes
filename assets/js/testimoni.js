(function () {
    'use strict';

    const root = document.querySelector('[data-testimoni]');
    if (!root) return;

    const track = root.querySelector('[data-testimoni-track]');
    const cards = Array.from(root.querySelectorAll('[data-testimoni-card]'));
    const prev = root.querySelector('[data-testimoni-prev]');
    const next = root.querySelector('[data-testimoni-next]');
    const dots = document.querySelector('[data-testimoni-dots]');

    if (!track || !cards.length) return;

    let visible = getVisible();
    let current = 0;
    let moving = false;
    let autoTimer = null;

    function getVisible() {
        if (window.innerWidth <= 575) return 1;
        if (window.innerWidth <= 991) return 2;
        return 3;
    }

    function maxIndex() {
        return Math.max(0, cards.length - visible);
    }

    function render(animate) {
        visible = getVisible();
        current = Math.max(0, Math.min(current, maxIndex()));

        track.style.transition = animate
            ? 'transform .55s cubic-bezier(.22,.61,.36,1)'
            : 'none';

        track.style.transform =
            'translate3d(-' +
            (current * (100 / visible)) +
            '%,0,0)';

        // Highlight card tengah.
        const activeIndex = visible === 1 ? current : current + 1;

        cards.forEach(function (card, index) {
            card.classList.toggle('active', index === activeIndex);
        });

        if (dots) {
            Array.from(dots.children).forEach(function (dot, index) {
                dot.classList.toggle('active', index === current);
            });
        }
    }

    function buildDots() {
        if (!dots) return;

        dots.innerHTML = '';

        for (let i = 0; i <= maxIndex(); i++) {
            const dot = document.createElement('button');

            dot.type = 'button';
            dot.className = 'testimoni-dot';
            dot.setAttribute('aria-label', 'Tampilkan testimoni ' + (i + 1));

            dot.addEventListener('click', function (event) {
                event.preventDefault();
                if (moving) return;

                current = i;
                render(true);
                restartAuto();
            });

            dots.appendChild(dot);
        }
    }

    function move(direction) {
        if (moving || cards.length <= visible) return;

        const target = Math.max(
            0,
            Math.min(current + direction, maxIndex())
        );

        if (target === current) return;

        moving = true;
        current = target;
        render(true);

        window.setTimeout(function () {
            moving = false;
        }, 600);
    }

    prev?.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        move(-1);
        restartAuto();
    });

    next?.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        move(1);
        restartAuto();
    });

    function startAuto() {
        if (autoTimer || cards.length <= visible) return;

        autoTimer = window.setInterval(function () {
            if (current >= maxIndex()) {
                current = 0;
                render(true);
            } else {
                move(1);
            }
        }, 5000);
    }

    function stopAuto() {
        if (!autoTimer) return;
        window.clearInterval(autoTimer);
        autoTimer = null;
    }

    function restartAuto() {
        stopAuto();
        startAuto();
    }

    root.addEventListener('mouseenter', stopAuto);
    root.addEventListener('mouseleave', startAuto);

    // Touch swipe untuk carousel utama.
    let touchStartX = 0;
    let touchEndX = 0;

    root.addEventListener('touchstart', function (event) {
        if (event.touches.length !== 1) return;

        touchStartX = event.touches[0].clientX;
        touchEndX = touchStartX;
        stopAuto();
    }, { passive: true });

    root.addEventListener('touchmove', function (event) {
        if (event.touches.length !== 1) return;
        touchEndX = event.touches[0].clientX;
    }, { passive: true });

    root.addEventListener('touchend', function () {
        const distance = touchEndX - touchStartX;

        if (Math.abs(distance) >= 50) {
            move(distance < 0 ? 1 : -1);
        }

        restartAuto();
    });

    // Slideshow gambar pada masing-masing testimoni.
    root.querySelectorAll('[data-testimoni-gallery]').forEach(function (gallery) {
        const galleryTrack = gallery.querySelector('.testimoni-gallery-track');
        const slides = Array.from(
            gallery.querySelectorAll('.testimoni-gallery-slide')
        );
        const galleryPrev = gallery.querySelector('[data-gallery-prev]');
        const galleryNext = gallery.querySelector('[data-gallery-next]');
        const galleryDots = gallery.querySelector('[data-gallery-dots]');

        if (!galleryTrack || slides.length <= 1) return;

        let imageIndex = 0;
        let galleryTimer = null;

        function renderGallery(animate) {
            galleryTrack.style.transition = animate
                ? 'transform .45s ease'
                : 'none';

            galleryTrack.style.transform =
                'translate3d(-' + (imageIndex * 100) + '%,0,0)';

            if (galleryDots) {
                Array.from(galleryDots.children).forEach(function (dot, index) {
                    dot.classList.toggle('active', index === imageIndex);
                });
            }
        }

        function changeImage(direction) {
            imageIndex += direction;

            if (imageIndex >= slides.length) imageIndex = 0;
            if (imageIndex < 0) imageIndex = slides.length - 1;

            renderGallery(true);
        }

        function stopGallery() {
            if (!galleryTimer) return;
            window.clearInterval(galleryTimer);
            galleryTimer = null;
        }

        function startGallery() {
            if (galleryTimer) return;

            galleryTimer = window.setInterval(function () {
                changeImage(1);
            }, 3500);
        }

        if (galleryDots) {
            slides.forEach(function (_, index) {
                const dot = document.createElement('button');

                dot.type = 'button';
                dot.className = 'testimoni-gallery-dot';
                dot.setAttribute('aria-label', 'Foto ' + (index + 1));

                dot.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    imageIndex = index;
                    renderGallery(true);
                    stopGallery();
                    startGallery();
                });

                galleryDots.appendChild(dot);
            });
        }

        galleryPrev?.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            changeImage(-1);
            stopGallery();
            startGallery();
        });

        galleryNext?.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            changeImage(1);
            stopGallery();
            startGallery();
        });

        gallery.addEventListener('mouseenter', stopGallery);
        gallery.addEventListener('mouseleave', startGallery);

        renderGallery(false);
        startGallery();
    });

    // Jika breakpoint berubah, hitung ulang posisi tanpa reload halaman.
    let resizeTimer;

    window.addEventListener('resize', function () {
        window.clearTimeout(resizeTimer);

        resizeTimer = window.setTimeout(function () {
            visible = getVisible();
            current = Math.min(current, maxIndex());

            buildDots();
            render(false);
            restartAuto();
        }, 150);
    });

    buildDots();
    render(false);
    startAuto();
})();
