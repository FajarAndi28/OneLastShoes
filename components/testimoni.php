<?php

/**
 * COMPONENT TESTIMONI
 * Perbaikan:
 * - Seamless looping dengan duplicate cards
 * - Button navigation yang responsive
 * - Highlight semua card jika <= 3 items
 * - Updated color palette
 * - Improved empty state
 */

$testimoniData = [
    [
        'id' => 1,
        'nama' => 'Andi Saputra',
        'tanggal' => '2025-07-15',
        'deskripsi' => 'Hasil repaint sepatu sangat rapi dan warnanya sesuai ekspektasi. Pelayanannya juga cepat.',
        'gambar' => ['assets/images/client-image.jpg', 'assets/images/client-image.jpg'],
        'bintang' => 3.5,
    ],
    [
        'id' => 2,
        'nama' => 'Budi Santoso',
        'tanggal' => '2025-07-18',
        'deskripsi' => 'Cleaning premium membuat sepatu saya terlihat seperti baru lagi. Sangat direkomendasikan.',
        'gambar' => ['assets/images/client-image.jpg'],
        'bintang' => 5,
    ],
    [
        'id' => 3,
        'nama' => 'Citra Lestari',
        'tanggal' => '2025-07-22',
        'deskripsi' => 'Respon admin cepat dan pengerjaan sesuai estimasi waktu yang diberikan.',
        'gambar' => ['assets/images/client-image.jpg', 'assets/images/client-image.jpg', 'assets/images/client-image.jpg'],
        'bintang' => 4,
    ],
];
?>

<style>
    :root {
        --chat-primary: #3776ac;
        --chat-primary-hover: #232222;
        --chat-bg: #ffffff;
        --chat-text: #1F2937;
        --chat-text-secondary: #6B7280;
        --chat-border: #E5E7EB;
        --chat-bubble-bg: #F3F4F6;
        --chat-user-bg: #3776ac;
        --chat-user-text: #ffffff;
        --chat-accent: #3776ac;
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    /* Layout Carousel Dasar - Center Mode */
    #Testimoni .testimoni-wrapper {
        position: relative;
        width: 100%;
        overflow: hidden;
        padding: 25px 0 45px;
    }

    #Testimoni .testimoni-track {
        display: flex;
        align-items: stretch;
        will-change: transform;
    }

    #Testimoni .testimoni-card {
        /* Setiap card memiliki porsi fix agar perhitungan presisi */
        flex: 0 0 33.333333%;
        max-width: 33.333333%;
        padding: 15px;
        box-sizing: border-box;
        opacity: 0.45;
        transform: scale(0.85);
        transition: all 0.6s cubic-bezier(0.25, 1, 0.5, 1);
    }

    #Testimoni .testimoni-card.active {
        opacity: 1;
        transform: scale(1);
        z-index: 2;
    }

    /* Jika data <= 3, semua card highlight */
    #Testimoni.data-small .testimoni-card {
        opacity: 1;
        transform: scale(1);
    }

    #Testimoni .testimoni-card-inner {
        min-height: 430px;
        height: 100%;
        padding: 28px 24px;
        background: var(--chat-bg);
        border-radius: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: box-shadow 0.6s ease;
        border: 2px solid transparent;
    }

    #Testimoni .testimoni-card.active .testimoni-card-inner,
    #Testimoni.data-small .testimoni-card .testimoni-card-inner {
        box-shadow: var(--shadow-lg);
        border-color: var(--chat-border);
    }

    /* Tipografi & Konten Card */
    #Testimoni .testimoni-name {
        margin-bottom: 5px;
        font-size: 20px;
        font-weight: 700;
        color: var(--chat-text);
    }

    #Testimoni .testimoni-date {
        margin-bottom: 18px;
        font-size: 14px;
        color: var(--chat-text-secondary);
        opacity: 0.85;
    }

    #Testimoni .testimoni-description {
        width: 100%;
        min-height: 95px;
        margin-bottom: 20px;
        font-size: 15px;
        line-height: 1.7;
        color: var(--chat-text);
    }

    #Testimoni .testimoni-rating {
        display: flex;
        gap: 3px;
        font-size: 22px;
        line-height: 1;
    }

    #Testimoni .testimoni-rating .star {
        opacity: 0.25;
        color: var(--chat-text-secondary);
    }

    #Testimoni .testimoni-rating .star.filled {
        opacity: 1;
        color: #ffc107;
    }

    /* Efek Tumpukan (Stack) Foto Card */
    #Testimoni .testimoni-image-wrapper {
        position: relative;
        width: 100%;
        max-width: 210px;
        height: 145px;
        margin-top: auto;
        margin-bottom: 20px;
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    #Testimoni .testimoni-image-wrapper:hover {
        transform: translateY(-5px);
    }

    #Testimoni .testimoni-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    #Testimoni .photo-badge {
        position: absolute;
        bottom: -10px;
        right: -10px;
        z-index: 3;
        background: var(--chat-primary);
        color: var(--chat-user-text);
        font-size: 12px;
        font-weight: bold;
        padding: 5px 10px;
        border-radius: 20px;
        border: 2px solid var(--chat-bg);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    /* Navigasi Carousel (Z-index dinaikkan agar klik tembus) */
    #Testimoni .testimoni-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
        width: 46px;
        height: 46px;
        border: 2px solid var(--chat-primary);
        border-radius: 50%;
        cursor: pointer;
        background: var(--chat-primary);
        color: var(--chat-user-text);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        line-height: 1;
        box-shadow: var(--shadow-lg);
        transition: all 0.3s ease;
        padding: 0;
    }

    #Testimoni .testimoni-nav:hover:not(:disabled) {
        opacity: 0.9;
        transform: translateY(-50%) scale(1.1);
        background: var(--chat-primary-hover);
    }

    #Testimoni .testimoni-nav:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    #Testimoni .testimoni-prev {
        left: 15px;
    }

    #Testimoni .testimoni-next {
        right: 15px;
    }

    #Testimoni .testimoni-dots {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 5px;
    }

    #Testimoni .testimoni-dot {
        width: 9px;
        height: 9px;
        padding: 0;
        border: 0;
        border-radius: 50%;
        cursor: pointer;
        background: var(--chat-text-secondary);
        opacity: 0.25;
        transition: all 0.3s ease;
    }

    #Testimoni .testimoni-dot.active {
        opacity: 1;
        transform: scale(1.3);
        background: var(--chat-primary);
    }

    #Testimoni .testimoni-dot:hover {
        opacity: 0.6;
    }

    /* Modal Lightbox & Multi-Foto Simetris */
    .testimoni-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(5px);
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .testimoni-modal.show {
        display: flex;
        opacity: 1;
    }

    .testimoni-modal-content {
        background: var(--chat-bg);
        width: 90%;
        max-width: 600px;
        border-radius: 16px;
        overflow: hidden;
        position: relative;
        transform: scale(0.9);
        transition: transform 0.3s ease;
    }

    .testimoni-modal.show .testimoni-modal-content {
        transform: scale(1);
    }

    .testimoni-modal-close {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 28px;
        font-weight: bold;
        color: #fff;
        cursor: pointer;
        z-index: 10;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        background: none;
        border: none;
        padding: 0;
    }

    /* Container fleksibel mengikuti tinggi gambar, membuat tombol selalu sejajar di tengah */
    .modal-gallery-container {
        position: relative;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #111;
    }

    .modal-gallery-img {
        width: 100%;
        max-height: 65vh;
        object-fit: contain;
        display: none;
    }

    .modal-gallery-img.active {
        display: block;
        animation: fadeInImg 0.3s ease-in-out;
    }

    @keyframes fadeInImg {
        from {
            opacity: 0;
            transform: scale(0.98);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .modal-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        padding: 0;
    }

    .modal-nav:hover {
        background: rgba(0, 0, 0, 0.6);
        scale: 1.1;
    }

    .modal-prev {
        left: 15px;
    }

    .modal-next {
        right: 15px;
    }

    .modal-text-content {
        padding: 25px;
        text-align: center;
    }

    .modal-text-content h4 {
        color: var(--chat-text);
    }

    .modal-text-content p {
        color: var(--chat-text);
    }

    /* Empty State */
    #Testimoni .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    #Testimoni .empty-state-icon {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.3;
    }

    #Testimoni .empty-state-title {
        font-size: 24px;
        font-weight: 700;
        color: var(--chat-text);
        margin-bottom: 10px;
    }

    #Testimoni .empty-state-desc {
        font-size: 16px;
        color: var(--chat-text-secondary);
    }

    /* Responsif */
    @media (max-width: 991px) {
        #Testimoni .testimoni-card {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }

    @media (max-width: 575px) {
        #Testimoni .testimoni-card {
            flex: 0 0 100%;
            max-width: 100%;
            padding: 10px;
        }

        #Testimoni .testimoni-nav {
            width: 40px;
            height: 40px;
            font-size: 16px;
        }

        #Testimoni .testimoni-card-inner {
            min-height: auto;
        }
    }
</style>

<section id="Testimoni" class="the-clients">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="section-heading">
                    <h4>Testimoni <em>Pelanggan</em></h4>
                    <img src="assets/images/heading-line-dec.png" alt="">
                    <p>Lihat pengalaman pelanggan setelah menggunakan layanan One Last Shoes.</p>
                </div>
            </div>
        </div>

        <?php if (!empty($testimoniData)): ?>
            <!-- Menghapus container padding samping pada mobile agar slide bisa mulus ketengah layar -->
            <div class="testimoni-wrapper" data-testimoni>
                <button type="button" class="testimoni-nav testimoni-prev" data-testimoni-prev aria-label="Previous slide">&#10094;</button>

                <div class="testimoni-track" data-testimoni-track>
                    <?php
                    // Duplicate data untuk seamless looping
                    $displayData = $testimoniData;
                    $dataCount = count($testimoniData);
                    $isSmallData = $dataCount <= 3;

                    // Jika data kurang dari 3, tambahkan duplikat agar carousel bisa bergerak
                    if ($isSmallData) {
                        while (count($displayData) < 6) {
                            $displayData = array_merge($displayData, $testimoniData);
                        }
                    }

                    foreach ($displayData as $index => $testimoni):
                    ?>
                        <?php
                        $nama = htmlspecialchars($testimoni['nama'], ENT_QUOTES, 'UTF-8');
                        $deskripsi = htmlspecialchars($testimoni['deskripsi'], ENT_QUOTES, 'UTF-8');
                        $tanggal = date('d F Y', strtotime($testimoni['tanggal']));
                        $bintang = max(0, min(5, (int) $testimoni['bintang']));

                        $photos_json = htmlspecialchars(json_encode($testimoni['gambar']), ENT_QUOTES, 'UTF-8');
                        $first_photo = htmlspecialchars($testimoni['gambar'][0], ENT_QUOTES, 'UTF-8');
                        $photo_count = count($testimoni['gambar']);
                        ?>

                        <article class="testimoni-card" data-testimoni-card>
                            <div class="testimoni-card-inner">
                                <div class="testimoni-name"><?= $nama ?></div>
                                <div class="testimoni-date"><?= $tanggal ?></div>
                                <div class="testimoni-description"><?= $deskripsi ?></div>

                                <div class="testimoni-image-wrapper" onclick="openModal('<?= $nama ?>', '<?= $deskripsi ?>', '<?= $photos_json ?>', <?= $bintang ?>)" role="button" tabindex="0">
                                    <img src="<?= $first_photo ?>" alt="Testimoni <?= $nama ?>" class="testimoni-image" loading="lazy">
                                    <?php if ($photo_count > 1): ?>
                                        <span class="photo-badge">+<?= $photo_count - 1 ?> Foto</span>
                                    <?php endif; ?>
                                </div>

                                <div class="testimoni-rating" aria-label="Rating <?= $bintang ?> dari 5">
                                    <?php for ($star = 1; $star <= 5; $star++): ?>
                                        <span class="star<?= $star <= $bintang ? ' filled' : '' ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <button type="button" class="testimoni-nav testimoni-next" data-testimoni-next aria-label="Next slide">&#10095;</button>
            </div>
            <!-- <div class="testimoni-dots" data-testimoni-dots></div> -->
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">☆</div>
                <div class="empty-state-title">Belum Ada Testimoni</div>
                <div class="empty-state-desc">Jadilah yang pertama membagikan pengalaman Anda dengan layanan kami.</div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal Lightbox UI -->
    <div id="TestimoniModal" class="testimoni-modal">
        <div class="testimoni-modal-content">
            <div class="modal-gallery-container">
                <button class="testimoni-modal-close" onclick="closeModal()" aria-label="Close modal">&times;</button>
                <button class="modal-nav modal-prev" onclick="changeModalImg(-1)" aria-label="Previous image">&#10094;</button>
                <div id="ModalImagesContainer"></div>
                <button class="modal-nav modal-next" onclick="changeModalImg(1)" aria-label="Next image">&#10095;</button>
            </div>
            <div class="modal-text-content">
                <h4 id="ModalName" style="margin-bottom: 5px;"></h4>
                <div id="ModalRating" style="color: #ffc107; margin-bottom: 15px; font-size: 20px;"></div>
                <p id="ModalDesc"></p>
            </div>
        </div>
    </div>
</section>

<script>
    // --- LOGIKA CAROUSEL: Center Mode dengan Seamless Looping ---
    (function() {
        const root = document.querySelector('[data-testimoni]');
        if (!root) return;

        const track = root.querySelector('[data-testimoni-track]');
        const cards = Array.from(root.querySelectorAll('[data-testimoni-card]'));
        const prevButton = root.querySelector('[data-testimoni-prev]');
        const nextButton = root.querySelector('[data-testimoni-next]');
        const dotsContainer = document.querySelector('[data-testimoni-dots]');

        let currentIndex = 1;
        let autoTimer = null;
        const totalRealCards = <?= $dataCount ?>;
        const isSmallData = <?= $isSmallData ? 'true' : 'false' ?>;
        const totalCards = cards.length;

        if (!track || !cards.length) return;

        // Set class jika data kecil
        if (isSmallData) {
            root.classList.add('data-small');
        }

        // Transisi smooth di handle via CSS flex box transform
        track.style.transition = 'transform 0.6s cubic-bezier(0.25, 1, 0.5, 1)';

        function createDots() {
            if (!dotsContainer) return;
            dotsContainer.innerHTML = '';

            // Hanya buat dot untuk original data, bukan duplikat
            for (let i = 0; i < totalRealCards; i++) {
                const dot = document.createElement('button');
                dot.className = 'testimoni-dot';
                dot.addEventListener('click', () => {
                    currentIndex = i;
                    update();
                    restartAuto();
                });
                dotsContainer.appendChild(dot);
            }
        }

        function update() {
            // Validasi dan looping yang mulus
            if (currentIndex >= totalCards) currentIndex = 0;
            if (currentIndex < 0) currentIndex = totalCards - 1;

            // Kalkulasi dinamis berdasarkan ukuran layar asli dan ukuran card
            const cardWidthPx = cards[0].offsetWidth;
            const wrapperWidth = track.parentElement.offsetWidth;

            // Rumus Center Mode: Memastikan card yg aktif ditarik tepat ke tengah layar
            const offsetPx = (wrapperWidth / 2) - ((currentIndex * cardWidthPx) + (cardWidthPx / 2));
            track.style.transform = `translate3d(${offsetPx}px, 0, 0)`;

            // Highlight Card yang Fokus (hanya untuk index sebenarnya)
            cards.forEach((card, index) => {
                const isActive = index === currentIndex;
                card.classList.toggle('active', isActive);
            });

            // Update dots berdasarkan index real
            if (dotsContainer) {
                const realIndex = currentIndex % totalRealCards;
                Array.from(dotsContainer.children).forEach((dot, index) => {
                    dot.classList.toggle('active', index === realIndex);
                });
            }

            // Update button state (disable jika data <= 3)
            if (isSmallData) {
                if (prevButton) prevButton.disabled = false;
                if (nextButton) nextButton.disabled = false;
            }
        }

        function moveNext() {
            currentIndex++;
            update();
        }

        function movePrev() {
            currentIndex--;
            update();
        }

        function startAuto() {
            if (autoTimer || cards.length <= 1) return;
            autoTimer = setInterval(moveNext, 4500);
        }

        function stopAuto() {
            if (autoTimer) clearInterval(autoTimer);
            autoTimer = null;
        }

        function restartAuto() {
            stopAuto();
            startAuto();
        }

        // Event Navigasi - Perbaikan untuk button kanan
        if (prevButton) {
            prevButton.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                movePrev();
                restartAuto();
            });
        }
        if (nextButton) {
            nextButton.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                moveNext();
                restartAuto();
            });
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                movePrev();
                restartAuto();
            } else if (e.key === 'ArrowRight') {
                moveNext();
                restartAuto();
            }
        });

        // Hentikan saat interaksi
        root.addEventListener('mouseenter', stopAuto);
        root.addEventListener('mouseleave', startAuto);

        // Update posisi saat rotasi layar atau resize
        window.addEventListener('resize', () => {
            update();
            restartAuto();
        });

        createDots();
        // Beri jeda kecil agar offsetWidth terbaca akurat oleh browser
        setTimeout(() => {
            update();
            startAuto();
        }, 100);
    })();

    // --- LOGIKA MODAL LIGHTBOX MULTI-FOTO ---
    let currentModalImgIndex = 0;
    let modalImagesArr = [];

    function openModal(nama, deskripsi, photosJson, bintang) {
        const modal = document.getElementById('TestimoniModal');
        const nameEl = document.getElementById('ModalName');
        const descEl = document.getElementById('ModalDesc');
        const ratingEl = document.getElementById('ModalRating');
        const imgContainer = document.getElementById('ModalImagesContainer');

        try {
            modalImagesArr = JSON.parse(photosJson);
        } catch (e) {
            console.error('Error parsing photos:', e);
            return;
        }

        currentModalImgIndex = 0;

        nameEl.textContent = nama;
        descEl.textContent = deskripsi;
        ratingEl.innerHTML = '★'.repeat(bintang) + '<span style="color:#e0e0e0;">' + '★'.repeat(5 - bintang) + '</span>';

        imgContainer.innerHTML = '';
        modalImagesArr.forEach((src, i) => {
            const img = document.createElement('img');
            img.src = src;
            img.className = `modal-gallery-img ${i === 0 ? 'active' : ''}`;
            img.alt = `Image ${i + 1}`;
            imgContainer.appendChild(img);
        });

        // Sembunyikan tombol slide modal jika foto hanya 1
        document.querySelectorAll('.modal-nav').forEach(btn => {
            btn.style.display = modalImagesArr.length > 1 ? 'flex' : 'none';
        });

        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('TestimoniModal');
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }

    function changeModalImg(direction) {
        const images = document.querySelectorAll('.modal-gallery-img');
        if (images.length === 0) return;

        images[currentModalImgIndex].classList.remove('active');

        currentModalImgIndex += direction;

        if (currentModalImgIndex >= modalImagesArr.length) currentModalImgIndex = 0;
        if (currentModalImgIndex < 0) currentModalImgIndex = modalImagesArr.length - 1;

        images[currentModalImgIndex].classList.add('active');
    }

    // Interaksi klik luar Modal
    window.onclick = function(event) {
        const modal = document.getElementById('TestimoniModal');
        if (event.target === modal) {
            closeModal();
        }
    }

    // Keyboard support di modal
    document.addEventListener('keydown', (e) => {
        const modal = document.getElementById('TestimoniModal');
        if (!modal.classList.contains('show')) return;

        if (e.key === 'ArrowLeft') changeModalImg(-1);
        if (e.key === 'ArrowRight') changeModalImg(1);
        if (e.key === 'Escape') closeModal();
    });
</script>