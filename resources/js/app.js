import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import 'flickity/css/flickity.css';
import Flickity from 'flickity';
import gsap from 'gsap';
import chroma from 'chroma-js';

window.Flickity = Flickity;
window.gsap = gsap;
window.chroma = chroma;

// ==========================================================================
// Glow Button Interactive Animation (GSAP & Chroma.js)
// ==========================================================================
function generateGlowButtons() {
    document.querySelectorAll(".glow-button").forEach((button) => {
        if (button.dataset.glowInitialized) return;
        button.dataset.glowInitialized = "true";

        button.addEventListener("pointermove", (e) => {
            const rect = button.getBoundingClientRect();

            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            gsap.to(button, {
                "--pointer-x": `${x}px`,
                "--pointer-y": `${y}px`,
                duration: 0.6,
            });

            const glowStart = getComputedStyle(button).getPropertyValue("--button-glow-start").trim() || '#00e5ff';
            const glowEnd = getComputedStyle(button).getPropertyValue("--button-glow-end").trim() || '#007bff';

            gsap.to(button, {
                "--button-glow": chroma
                    .mix(
                        glowStart,
                        glowEnd,
                        Math.max(0, Math.min(1, x / rect.width))
                    )
                    .hex(),
                duration: 0.2,
            });
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', generateGlowButtons);
} else {
    generateGlowButtons();
}

window.addEventListener('resize', generateGlowButtons);

// Slider Kegiatan Kami
document.addEventListener('DOMContentLoaded', function() {
    const kegiatanSection = document.querySelector('.kegiatan-kami');
    if (!kegiatanSection) return;

    const slidesData = JSON.parse(kegiatanSection.getAttribute('data-kegiatan') || '[]');
    if (slidesData.length === 0) return;

    let currentIndex = 0;
    const sliderContainer = document.getElementById('activity-slider-images');
    const bgImage = document.getElementById('kegiatan-bg');
    const titleEl = document.getElementById('activity-title');
    const descEl = document.getElementById('activity-desc');

    const slideElements = [];
    slidesData.forEach((data) => {
        const img = document.createElement('img');
        img.src = data.image;
        img.className = 'activity-slide';
        sliderContainer.appendChild(img);
        slideElements.push(img);
    });

    function updateSlider() {
        slideElements.forEach((slide, index) => {
            slide.className = 'activity-slide';
            
            if (index === currentIndex) {
                slide.classList.add('active');
            } else if (index === (currentIndex - 1 + slidesData.length) % slidesData.length) {
                slide.classList.add('prev');
            } else if (index === (currentIndex + 1) % slidesData.length) {
                slide.classList.add('next');
            } else {
                slide.classList.add('hidden-slide');
            }
        });

        const currentData = slidesData[currentIndex];
        bgImage.style.backgroundImage = `url('${currentData.image}')`;
        
        titleEl.style.opacity = 0;
        descEl.style.opacity = 0;
        
        setTimeout(() => {
            titleEl.textContent = currentData.title;
            descEl.textContent = currentData.description;
            titleEl.style.opacity = 1;
            descEl.style.opacity = 1;
        }, 300);
    }

    let isAnimating = false;

    document.getElementById('slider-up').addEventListener('click', () => {
        if (isAnimating) return;
        isAnimating = true;
        currentIndex = (currentIndex - 1 + slidesData.length) % slidesData.length;
        updateSlider();
        setTimeout(() => { isAnimating = false; }, 500);
    });

    document.getElementById('slider-down').addEventListener('click', () => {
        if (isAnimating) return;
        isAnimating = true;
        currentIndex = (currentIndex + 1) % slidesData.length;
        updateSlider();
        setTimeout(() => { isAnimating = false; }, 500);
    });

    updateSlider();

    // Parallax effect background turun pas scroll
    window.addEventListener('scroll', () => {
        const scrolled = window.scrollY;
        const offsetTop = kegiatanSection.offsetTop;
        const sectionHeight = kegiatanSection.offsetHeight;
        
        if (scrolled + window.innerHeight > offsetTop && scrolled < offsetTop + sectionHeight) {

            const yPos = (scrolled - offsetTop) * 0.4;

            bgImage.style.transform = `scale(1.05) translateY(${yPos}px)`;
        }
    });
});

// Navbar mengecil ketika di scroll
document.addEventListener('DOMContentLoaded', function() {
    const navTab = document.querySelector('.navigation-tab');
    if (navTab) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navTab.classList.add('scrolled');
            } else {
                navTab.classList.remove('scrolled');
            }
        });
    }
    
});

// Menu hover bertahan ketika di klik
document.addEventListener('DOMContentLoaded', function () {
    const menuItems = document.querySelectorAll('.menu-nav-2');

    menuItems.forEach(item => {
        item.addEventListener('click', function () {
            menuItems.forEach(nav => nav.classList.remove('active'));

            this.classList.add('active');
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    // Slider Berita
    const newsItems = document.querySelectorAll('.news-bottom-item');
    const newsBg = document.getElementById('news-bg-layer');
    const newsBgOld = document.getElementById('news-bg-layer-old');
    const newsTitle = document.getElementById('news-main-title');
    const newsLink = document.getElementById('news-main-link');
    const newsAuthorName = document.querySelector('.news-author-name');
    let autoNewsSlide;

    // Preload foto menghindari blink putih
    newsItems.forEach(item => {
        const img = new Image();
        img.src = item.getAttribute('data-bg');
    });

    function changeNews(item) {
        newsItems.forEach(nav => {
            nav.classList.remove('active');
            const line = nav.querySelector('.news-line');
            if (line) {
                line.classList.remove('loading-start');
                void line.offsetWidth;
            }
        });
        item.classList.add('active');

        const activeLine = item.querySelector('.news-line');
        if (activeLine) {
            activeLine.classList.add('loading-start');
        }

        const newBg = item.getAttribute('data-bg');
        
        // Crossfade background
        if (newsBgOld && newsBg) {
            newsBgOld.style.backgroundImage = newsBg.style.backgroundImage;
            newsBg.style.transition = 'none';
            newsBg.style.opacity = 0;
            newsBg.style.backgroundImage = `url('${newBg}')`;
            
            void newsBg.offsetWidth;
            
            newsBg.style.transition = 'opacity 0.5s ease-in-out';
            newsBg.style.opacity = 1;
        } else if (newsBg) {
            newsBg.style.backgroundImage = `url('${newBg}')`;
        }

        newsTitle.style.opacity = 0;
        newsTitle.style.transform = 'translateY(30px)';
        setTimeout(() => {
            // textContent, bukan innerHTML: judul datang dari basis data dan tidak boleh
            // ditafsirkan sebagai markup.
            newsTitle.textContent = item.getAttribute('data-title');
            newsTitle.style.opacity = 1;
            newsTitle.style.transform = 'translateY(0)';

            if (newsLink) newsLink.setAttribute('href', item.getAttribute('data-link'));
            if (newsAuthorName) newsAuthorName.textContent = item.getAttribute('data-author');
        }, 300);
    }

    function startAutoNewsSlide() {
        autoNewsSlide = setInterval(() => {
            let activeIndex = Array.from(newsItems).findIndex(item => item.classList.contains('active'));
            let nextIndex = (activeIndex + 1) % newsItems.length;
            changeNews(newsItems[nextIndex]);
        }, 5000);
    }

    function resetAutoNewsSlide() {
        clearInterval(autoNewsSlide);
        startAutoNewsSlide();
    }

    newsItems.forEach(item => {
        item.addEventListener('click', function () {
            changeNews(this);
            resetAutoNewsSlide();
        });
    });

    // Nama penulis sudah tampil sebagai tautan tetapi halamannya belum ada, jadi klik
    // ditahan di tempat agar pengunjung tidak melompat ke puncak halaman.
    document.querySelectorAll('.news-author-name').forEach(nama => {
        nama.addEventListener('click', event => event.preventDefault());
    });

    const initialActive = Array.from(newsItems).find(item => item.classList.contains('active'));
    if (initialActive) {
        const line = initialActive.querySelector('.news-line');
        if (line) line.classList.add('loading-start');
    }

    startAutoNewsSlide();

        // Efek Parallax background turun pas scroll section berita-highlight
        const newsSection = document.querySelector('.news-highlight');
            
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY;
            if (newsSection) {
                const offsetTop = newsSection.offsetTop;
                const sectionHeight = newsSection.offsetHeight;
                    
                if (scrolled + window.innerHeight > offsetTop && scrolled < offsetTop + sectionHeight) {
                    const yPos = (scrolled - offsetTop) * 0.4;
                    if (newsBg) newsBg.style.transform = `scale(1.05) translateY(${yPos}px)`;
                    if (newsBgOld) newsBgOld.style.transform = `scale(1.05) translateY(${yPos}px)`;
                }
            }

            const newsPageSection = document.querySelector('.news-page');
            const newsPageBg = document.getElementById('news-page-bg');
            if (newsPageSection && newsPageBg) {
                const offsetTop = newsPageSection.offsetTop;
                const sectionHeight = newsPageSection.offsetHeight;
                    
                if (scrolled + window.innerHeight > offsetTop && scrolled < offsetTop + sectionHeight) {
                    const yPos = (scrolled - offsetTop) * 0.4;
                    newsPageBg.style.transform = `scale(1.05) translateY(${yPos}px)`;
                }
            }
        });
    });

//effect paralax background struktur
document.addEventListener('DOMContentLoaded', function() {
    const bgImage = document.getElementById('bgImage');
    const kegiatanSection = document.getElementById('kegiatanSection');
    
    window.addEventListener('scroll', () => {
        const scrolled = window.scrollY;
        const offsetTop = kegiatanSection.offsetTop;
        const sectionHeight = kegiatanSection.offsetHeight;
        
        if (scrolled + window.innerHeight > offsetTop && scrolled < offsetTop + sectionHeight) {
            const yPos = (scrolled - offsetTop) * 0.4;
            bgImage.style.transform = `scale(1.05) translateY(${yPos}px)`;
        }
    });
});

// Effect Transisi Perpindahan Menu/Page (Screen Wipe Transition)

function getTransitionContainer() {
    return document.querySelector('.page-transition');
}

// Navigation Lock & State Management
let isPageNavigating = false;

// Tangani Browser Back/Forward Cache (bfcache) & History Navigation
window.addEventListener('pageshow', function (event) {
    const transitionContainer = getTransitionContainer();
    if (!transitionContainer) return;

    const navEntry = window.performance && window.performance.getEntriesByType
        ? window.performance.getEntriesByType('navigation')[0]
        : null;
    const isBackForward = event.persisted || (navEntry && navEntry.type === 'back_forward');

    if (isBackForward) {
        isPageNavigating = false;
        document.documentElement.classList.remove('internal-nav');
        sessionStorage.removeItem('is_internal_nav');
        transitionContainer.classList.remove('active-in', 'active-out', 'initial-cover');
        const layers = transitionContainer.querySelectorAll('.transition-layer');
        layers.forEach(layer => {
            layer.style.transition = 'none';
            layer.style.transform = '';
        });
        void transitionContainer.offsetWidth;
        layers.forEach(layer => {
            layer.style.transition = '';
        });
    }
});

window.addEventListener('popstate', function () {
    const transitionContainer = getTransitionContainer();
    if (transitionContainer) {
        isPageNavigating = false;
        document.documentElement.classList.remove('internal-nav');
        sessionStorage.removeItem('is_internal_nav');
        transitionContainer.classList.remove('active-in', 'active-out', 'initial-cover');
    }
});

window.addEventListener('pagehide', function () {
    isPageNavigating = false;
});

// Inisialisasi Transisi Halaman pada DOMContentLoaded
document.addEventListener('DOMContentLoaded', function () {
    const transitionContainer = getTransitionContainer();
    if (!transitionContainer) return;

    const isInternalNav = sessionStorage.getItem('is_internal_nav') === 'true';
    sessionStorage.removeItem('is_internal_nav');

    const navEntry = window.performance && window.performance.getEntriesByType
        ? window.performance.getEntriesByType('navigation')[0]
        : null;
    const isBackNav = navEntry && navEntry.type === 'back_forward';

    let hasRevealed = false;

    function executeReveal() {
        if (hasRevealed) return;
        hasRevealed = true;

        const layers = transitionContainer.querySelectorAll('.transition-layer');

        if (isInternalNav || isBackNav) {
            
            setTimeout(() => {
                
                layers.forEach(layer => {
                    layer.style.transition = 'none';
                    layer.style.transform = 'translateX(0)';
                });
                void transitionContainer.offsetWidth; 

                document.documentElement.classList.remove('internal-nav');

                transitionContainer.classList.remove('initial-cover', 'active-in');
                transitionContainer.classList.add('active-out');

                layers.forEach(layer => {
                    layer.style.transition = '';
                    layer.style.transform = '';
                });

                setTimeout(() => {
                    transitionContainer.classList.remove('active-out');
                    layers.forEach(layer => {
                        layer.style.transition = 'none';
                        layer.style.transform = 'translateX(100%)';
                    });
                    void transitionContainer.offsetWidth;
                    layers.forEach(layer => {
                        layer.style.transition = '';
                        layer.style.transform = '';
                    });
                    isPageNavigating = false;
                }, 1000);
            }, 220);
        } else {
            
            if (transitionContainer.classList.contains('initial-cover')) {
                requestAnimationFrame(() => {
                    transitionContainer.classList.add('active-in');
                });

                setTimeout(() => {
                    transitionContainer.classList.remove('initial-cover', 'active-in');
                    transitionContainer.classList.add('active-out');

                    setTimeout(() => {
                        transitionContainer.classList.remove('active-out');
                        layers.forEach(layer => {
                            layer.style.transition = 'none';
                            layer.style.transform = 'translateX(100%)';
                        });
                        void transitionContainer.offsetWidth;
                        layers.forEach(layer => {
                            layer.style.transition = '';
                            layer.style.transform = '';
                        });
                        isPageNavigating = false;
                    }, 1000);
                }, 850);
            } else {
                isPageNavigating = false;
            }
        }
    }

    // Tunggu gambar penting selesai dimuat sebelum membuka layar
    function waitForImagesAndReveal() {
        const images = document.querySelectorAll('img');
        const pendingImages = [];

        images.forEach(img => {
            if (!img.complete || img.naturalWidth === 0) {
                pendingImages.push(img);
            }
        });

        const totalImages = pendingImages.length;
        if (totalImages === 0) {
            executeReveal();
        } else {
            let loadedCount = 0;
            // Fallback maksimum jika ada gambar berat/lambat
            const fallbackTimer = setTimeout(() => {
                executeReveal();
            }, 1200);

            function onSingleImageLoad() {
                loadedCount++;
                if (loadedCount >= totalImages) {
                    clearTimeout(fallbackTimer);
                    executeReveal();
                }
            }

            pendingImages.forEach(img => {
                img.addEventListener('load', onSingleImageLoad, { once: true });
                img.addEventListener('error', onSingleImageLoad, { once: true });
            });
        }
    }

    waitForImagesAndReveal();

    // Tangani Klik Tautan Internal (Dengan Proteksi Spam-Click & State Anti-Balap)
    const currentHost = window.location.host;
    document.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function (e) {
            const rawHref = this.getAttribute('href');
            if (
                !rawHref ||
                rawHref === '#' ||
                rawHref.startsWith('#') ||
                rawHref.startsWith('javascript:') ||
                this.hasAttribute('download') ||
                this.target === '_blank' ||
                this.host !== currentHost
            ) {
                return;
            }

            // Normalisasi URL untuk memastikan link bukan mengarah ke halaman yang sama persis
            const cleanTarget = this.href.split('#')[0].replace(/\/$/, '');
            const cleanCurrent = window.location.href.split('#')[0].replace(/\/$/, '');
            if (cleanTarget === cleanCurrent) {
                e.preventDefault();
                return;
            }

            // KUNCI MULTI-CLICK: Jika transisi sedang berjalan, abaikan klik berikutnya
            if (isPageNavigating) {
                e.preventDefault();
                return;
            }

            // Jika link ini adalah tombol back profil dan data profil sedang dirty, tangguhkan transisi
            if (typeof window.isProfileFormDirty === 'function' && window.isProfileFormDirty()) {
                if (this.id === 'profileBackBtn' || this.classList.contains('back-round-btn')) {
                    e.preventDefault();
                    if (typeof window.openUnsavedChangesModal === 'function') {
                        window.openUnsavedChangesModal(this.href);
                    }
                    return;
                }
            }

            e.preventDefault();
            window.performPageTransition(this.href);
        });
    });

    // Fungsi pemicu transisi animasi penutup halaman (Screen Wipe Transition)
    window.performPageTransition = function(targetUrl) {
        if (!targetUrl || isPageNavigating) return;

        isPageNavigating = true;
        sessionStorage.setItem('is_internal_nav', 'true');

        transitionContainer.classList.remove('active-out', 'initial-cover');
        const layers = transitionContainer.querySelectorAll('.transition-layer');
        layers.forEach(layer => {
            layer.style.transition = 'none';
            layer.style.transform = 'translateX(100%)';
        });
        void transitionContainer.offsetWidth; 
        layers.forEach(layer => {
            layer.style.transition = '';
            layer.style.transform = '';
        });

        transitionContainer.classList.add('active-in');

        // Navigasi dilakukan pada 950ms saat ketiga layer sudah menutup layar penuh
        setTimeout(() => {
            window.location.href = targetUrl;
        }, 950);

        // Safety unlock jika navigasi dibatalkan browser
        setTimeout(() => {
            isPageNavigating = false;
        }, 3500);
    };
});

//logika clip-path timeline
document.addEventListener('DOMContentLoaded', function() {
        const timeline = document.getElementById('timeline-container');
        const fillLine = document.getElementById('timeline-line-fill');
        const items = document.querySelectorAll('.timeline-item');

        function updateTimeline() {
            if (!timeline) return;
            const windowCenter = window.scrollY + (window.innerHeight / 2);
            const timelineRect = timeline.getBoundingClientRect();

            const timelineTop = timelineRect.top + window.scrollY;
            const timelineHeight = timeline.offsetHeight;

            const lineStart = 80;
            const lineEnd = timelineHeight - 80;
            const maxFillHeight = lineEnd - lineStart;

            let effectiveTipY = windowCenter - timelineTop;

            const isNearBottom = (window.scrollY + window.innerHeight) >= (document.body.scrollHeight - 50);
            if (isNearBottom) effectiveTipY = timelineHeight;

            let lineTipY = effectiveTipY;
            if (lineTipY < lineStart) lineTipY = lineStart;
            if (lineTipY > lineEnd)   lineTipY = lineEnd;

            fillLine.style.height = (lineTipY - lineStart) + 'px';

            items.forEach(item => {
                const checkpoint = item.querySelector('.timeline-checkpoint');
                const borderFill = item.querySelector('.checkpoint-border-fill');

                const checkpointCenterY = item.offsetTop + checkpoint.offsetTop;
                const radius = 35;
                const checkpointTopY = checkpointCenterY - radius;
                let percentage = 0;
                if (effectiveTipY > checkpointTopY) {
                    percentage = ((effectiveTipY - checkpointTopY) / (radius * 2)) * 100;
                    if (percentage > 100) percentage = 100;
                }

                if (borderFill) {
                    // Animasi border menggunakan clip-path
                    // Saat percentage = 0, inset bawah adalah 100% (tersembunyi)
                    // Saat percentage = 100, inset bawah adalah 0% (terlihat penuh)
                    let bottomInset = 100 - percentage;
                    borderFill.style.clipPath = `inset(0 0 ${bottomInset}% 0)`;
                }

                if (percentage >= 100) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
        }

        window.addEventListener('scroll', updateTimeline);
        window.addEventListener('resize', updateTimeline);
        updateTimeline();
    });

    //modal foto kepala bnn
document.addEventListener('DOMContentLoaded', function () {
    const modalKepalaEl = document.getElementById('modalKepala');
    if (!modalKepalaEl) return;

    // Isi data ketika modal dibuka
    modalKepalaEl.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const nama               = button.getAttribute('data-nama');
        const foto               = button.getAttribute('data-foto');
        const tempatTanggalLahir = button.getAttribute('data-tempat-tanggal-lahir');
        const agama              = button.getAttribute('data-agama');
        const pendidikan         = button.getAttribute('data-pendidikan');
        const mulaiMenjabat      = button.getAttribute('data-mulai-menjabat');

        document.getElementById('modal-nama').textContent                = nama;
        document.getElementById('modal-foto').src                        = foto;
        document.getElementById('modal-tempat-tanggal-lahir').textContent = tempatTanggalLahir;
        document.getElementById('modal-agama').textContent               = agama;
        document.getElementById('modal-pendidikan').textContent          = pendidikan;
        document.getElementById('modal-mulai-menjabat').textContent      = mulaiMenjabat;
    });

    // Tombol close tutup modal via Bootstrap API
    const closeBtn = modalKepalaEl.querySelector('.modal-kepala-close');
    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            const modalInstance = bootstrap.Modal.getInstance(modalKepalaEl)
                || new bootstrap.Modal(modalKepalaEl);
            modalInstance.hide();
        });
    }
});

// Map via leaflet API
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
    iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
    shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
});

function initMap() {
    const mapContainer = document.getElementById('map-kantor');
    if (!mapContainer) return;
    if (mapContainer._leaflet_id) return;

    const lat = -3.3073021203374093;
    const lng = 114.6145565186026;
    const zoomLevel = 17;

    const map = L.map('map-kantor').setView([lat, lng], zoomLevel);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    const marker = L.marker([lat, lng]).addTo(map);
    marker.bindPopup(
        '<strong>BNN Kota Banjarmasin</strong><br>' +
        'Jl. Pangeran Hidayatullah, Benua Anyar,<br>' +
        'Kec. Banjarmasin Tim., Kota Banjarmasin'
    ).openPopup();
    
    setTimeout(() => {
        map.invalidateSize();
    }, 500);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMap);
} else {
    initMap();
}

// Logika toggle mata hide password dinamis (Login, Register & Profil Reset Password)
function initPasswordToggles() {
    const toggleButtons = document.querySelectorAll('.eye-btn, .eye-toggle-btn');

    toggleButtons.forEach(btn => {
        if (btn.dataset.toggleInitialized === 'true') return;
        btn.dataset.toggleInitialized = 'true';

        btn.addEventListener('click', function(e) {
            e.preventDefault();
            // Cari input di dalam container yang sama (.input-wrap atau .input-box)
            const wrap = this.closest('.input-wrap') || this.closest('.input-box');
            if (!wrap) return;

            const input = wrap.querySelector('input');
            const icon = this.querySelector('i');

            if (!input || !icon) return;

            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);

            if (type === 'password') {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPasswordToggles);
} else {
    initPasswordToggles();
}

document.querySelectorAll('.input-wrap.input-error input').forEach(function(input) {
    input.addEventListener('focus', function() {
        this.closest('.input-wrap').classList.remove('input-error');
    });
});

// ANIMASI SPLIT TRANSISI 5-FRAME (LOGIN <-> REGISTER)
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('authSplitContainer');
    if (!container) return;

    const btnToRegister = document.getElementById('btnToRegister');
    const btnToLogin = document.getElementById('btnToLogin');
    const backBtn = document.getElementById('authBackBtn');
    const loginCard = document.getElementById('loginCard');
    const registerCard = document.getElementById('registerCard');
    const verifySuccessCard = document.getElementById('verifySuccessCard');
    const pageTitle = document.getElementById('authPageTitle');

    let isTransitioning = false;

    function transitionToRegister() {
        if (isTransitioning) return;
        isTransitioning = true;
        
        container.classList.remove('animating-to-login', 'mode-login');
        container.classList.add('animating-to-register');

        setTimeout(function () {
            if (backBtn) {
                backBtn.classList.add('back-btn-dark');
            }

            if (loginCard) {
                loginCard.classList.add('morph-out');
            }

            setTimeout(function () {
                if (loginCard) {
                    loginCard.style.display = 'none';
                    loginCard.classList.remove('morph-out');
                }
                if (registerCard) {
                    const regForm = registerCard.querySelector('form');
                    if (regForm) {
                        regForm.reset();
                        regForm.querySelectorAll('.input-wrap.input-error').forEach(wrap => wrap.classList.remove('input-error'));
                        regForm.querySelectorAll('.field-label.label-error').forEach(label => label.classList.remove('label-error'));
                        regForm.querySelectorAll('.do-shake').forEach(el => el.classList.remove('do-shake'));
                        const regAlert = registerCard.querySelector('.alert-error');
                        if (regAlert) regAlert.remove();
                        registerCard.classList.remove('has-error');
                    }
                    registerCard.style.display = 'block';
                    registerCard.classList.add('morph-in');
                    setTimeout(function () {
                        registerCard.classList.remove('morph-in');
                    }, 220);
                }
            }, 180);
        }, 360);

        setTimeout(function () {
            container.classList.remove('animating-to-register');
            container.classList.add('mode-register');

            window.history.pushState({ mode: 'register' }, '', '/register');
            if (pageTitle) pageTitle.textContent = 'Daftar - BNN Kota Banjarmasin';
            document.title = 'Daftar - BNN Kota Banjarmasin';

            isTransitioning = false;
        }, 1050);
    }

    function transitionToLogin() {
        if (isTransitioning) return;
        isTransitioning = true;

        const fromCard = (verifySuccessCard && verifySuccessCard.style.display !== 'none')
            ? verifySuccessCard
            : registerCard;

        container.classList.remove('animating-to-register', 'mode-register');
        container.classList.add('animating-to-login');

        setTimeout(function () {
            if (backBtn) {
                backBtn.classList.remove('back-btn-dark');
            }

            if (fromCard) {
                fromCard.classList.add('morph-out');
            }

            setTimeout(function () {
                if (fromCard) {
                    fromCard.style.display = 'none';
                    fromCard.classList.remove('morph-out');
                }
                if (loginCard) {
                    loginCard.style.display = 'block';
                    loginCard.classList.add('morph-in');
                    setTimeout(function () {
                        loginCard.classList.remove('morph-in');
                    }, 220);
                }
            }, 180);
        }, 360);

        setTimeout(function () {
            container.classList.remove('animating-to-login');
            container.classList.add('mode-login');

            window.history.pushState({ mode: 'login' }, '', '/login');
            if (pageTitle) pageTitle.textContent = 'Masuk - BNN Kota Banjarmasin';
            document.title = 'Masuk - BNN Kota Banjarmasin';

            isTransitioning = false;
        }, 1050);
    }

    if (btnToRegister) {
        btnToRegister.addEventListener('click', function (e) {
            if (!registerCard) return;
            e.preventDefault();
            transitionToRegister();
        });
    }

    if (btnToLogin) {
        btnToLogin.addEventListener('click', function (e) {
            e.preventDefault();
            transitionToLogin();
        });
    }

    if (backBtn) {
        backBtn.addEventListener('click', function (e) {
            if (container.classList.contains('mode-register') || container.classList.contains('animating-to-register')) {
                e.preventDefault();
                transitionToLogin();
            }
        });
    }

    window.addEventListener('popstate', function () {
        const isRegisterPath = window.location.pathname.includes('register');
        if (isRegisterPath && !container.classList.contains('mode-register')) {
            transitionToRegister();
        } else if (!isRegisterPath && !container.classList.contains('mode-login')) {
            transitionToLogin();
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const loginCards = document.querySelectorAll('.login-card');
    if (!loginCards.length) return;

    loginCards.forEach(function (loginCard) {
        const loginForm = loginCard.querySelector('form');
        const alertContainer = loginCard.querySelector('#alert-container') || document.getElementById('alert-container');
        if (!loginForm) return;

        function autoDismissAlert(alertEl) {
            if (loginCard.alertTimeout) {
                clearTimeout(loginCard.alertTimeout);
            }
            loginCard.alertTimeout = setTimeout(function () {
                alertEl.classList.remove('alert-visible');
                alertEl.classList.add('alert-hiding');

                alertEl.addEventListener('transitionend', function () {
                    alertEl.remove();

                    loginCard.classList.remove('has-error');
                    loginCard.querySelectorAll('.input-wrap.input-error').forEach(function (wrap) {
                        wrap.classList.remove('input-error', 'do-shake');
                    });
                }, { once: true });
            }, 5000);
        }

        const serverAlert = loginCard.querySelector('#server-alert');
        if (serverAlert) {
            autoDismissAlert(serverAlert);
        }

        // Hapus input-error saat user klik/fokus ke input
        loginCard.addEventListener('focusin', function (e) {
            const input = e.target;
            const wrap = input.closest('.input-wrap');
            if (wrap && wrap.classList.contains('input-error')) {
                wrap.classList.remove('input-error', 'do-shake');
            }
        });

        loginForm.addEventListener('submit', function (e) {
            const isForgotPassword = loginForm.id === 'forgotPasswordForm' || (loginForm.action && loginForm.action.includes('forgot-password'));
            const isResetPassword = loginForm.id === 'resetPasswordForm' || (loginForm.action && loginForm.action.includes('reset-password'));

            function showAlert(message, errorInputs) {
                e.preventDefault();

                if (alertContainer) {
                    const existingAlert = alertContainer.querySelector('.alert-error');
                    if (existingAlert) {
                        existingAlert.remove();
                    }
                }

                const newAlert = document.createElement('div');
                newAlert.className = 'alert-error';
                newAlert.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> <span>' + message + '</span>';
                if (alertContainer) {
                    alertContainer.appendChild(newAlert);
                }

                loginCard.classList.remove('has-error');
                loginCard.querySelectorAll('.do-shake').forEach(el => el.classList.remove('do-shake'));
                void loginCard.offsetWidth;

                loginCard.classList.add('has-error');

                errorInputs.forEach(input => {
                    if (input) {
                        const wrap = input.closest('.input-wrap');
                        if (wrap) wrap.classList.add('input-error', 'do-shake');
                    }
                });

                void newAlert.offsetWidth;
                newAlert.classList.add('alert-visible', 'do-shake');

                autoDismissAlert(newAlert);
            }

            if (isForgotPassword) {
                const emailInput = loginForm.querySelector('input[name="email"]');
                const emailVal = emailInput ? emailInput.value.trim() : '';
                if (emailVal === '') {
                    showAlert('Alamat email wajib diisi.', [emailInput]);
                } else {
                    const submitBtn = loginForm.querySelector('.btn-masuk');
                    if (submitBtn) submitBtn.classList.add('is-loading');
                }
                return;
            }

            if (isResetPassword) {
                const passwordInput = loginForm.querySelector('input[name="password"]');
                const confirmInput = loginForm.querySelector('input[name="password_confirmation"]');
                const passwordVal = passwordInput ? passwordInput.value.trim() : '';
                const confirmVal = confirmInput ? confirmInput.value.trim() : '';

                if (passwordVal === '' && confirmVal === '') {
                    showAlert('Kata sandi baru dan konfirmasi kata sandi wajib diisi.', [passwordInput, confirmInput]);
                } else if (passwordVal === '') {
                    showAlert('Kata sandi baru wajib diisi.', [passwordInput]);
                } else if (passwordVal.length < 8) {
                    showAlert('Kata sandi baru minimal 8 karakter.', [passwordInput]);
                } else if (confirmVal === '') {
                    showAlert('Konfirmasi kata sandi baru wajib diisi.', [confirmInput]);
                } else if (passwordVal !== confirmVal) {
                    showAlert('Konfirmasi kata sandi tidak cocok.', [confirmInput]);
                } else {
                    const submitBtn = loginForm.querySelector('.btn-masuk');
                    if (submitBtn) submitBtn.classList.add('is-loading');
                }
                return;
            }

            // Standard Login Form
            const loginInput = loginForm.querySelector('input[name="login"], input[name="email"]');
            const passwordInput = loginForm.querySelector('input[name="password"]');
            const loginVal = loginInput ? loginInput.value.trim() : '';
            const passwordVal = passwordInput ? passwordInput.value.trim() : '';

            if (loginVal === '' || passwordVal === '') {
                let message = '';
                const isStaff = !!loginForm.querySelector('input[name="login"]');
                const errInputs = [];

                if (loginVal === '' && passwordVal === '') {
                    message = isStaff ? 'Nama pengguna/email dan kata sandi wajib diisi.' : 'Isi email dan password untuk melanjutkan.';
                    if (loginInput) errInputs.push(loginInput);
                    if (passwordInput) errInputs.push(passwordInput);
                } else if (loginVal === '') {
                    message = isStaff ? 'Nama pengguna atau alamat email wajib diisi.' : 'Alamat email wajib diisi.';
                    if (loginInput) errInputs.push(loginInput);
                } else {
                    message = 'Kata sandi wajib diisi.';
                    if (passwordInput) errInputs.push(passwordInput);
                }

                showAlert(message, errInputs);
            } else {
                const submitBtn = loginForm.querySelector('.btn-masuk');
                if (submitBtn) submitBtn.classList.add('is-loading');
            }
        });
    });
});

// Logika alert register page
document.addEventListener('DOMContentLoaded', function () {
    const registerCard = document.querySelector('.register-card');
    const alertContainer = document.getElementById('alert-container-reg') || document.getElementById('alert-container');
    if (!registerCard || !alertContainer) return;

    const registerForm = registerCard.querySelector('form');
    if (!registerForm) return;

    function autoDismissAlert(alertEl) {
        if (registerCard.alertTimeout) {
            clearTimeout(registerCard.alertTimeout);
        }
        registerCard.alertTimeout = setTimeout(function () {
            alertEl.classList.remove('alert-visible');
            alertEl.classList.add('alert-hiding');

            alertEl.addEventListener('transitionend', function () {
                alertEl.remove();

                registerCard.classList.remove('has-error');
                registerCard.querySelectorAll('.input-wrap.input-error').forEach(function (wrap) {
                    wrap.classList.remove('input-error');
                });
                registerCard.querySelectorAll('.field-label.label-error').forEach(function (label) {
                    label.classList.remove('label-error');
                });
                registerCard.querySelectorAll('.do-shake').forEach(function (el) {
                    el.classList.remove('do-shake');
                });
            }, { once: true });
        }, 5000);
    }

    var serverAlert = document.getElementById('server-alert');
    if (serverAlert) {
        autoDismissAlert(serverAlert);
    }

    // Hapus border merah saat user klik/focus kolom input yang error
    registerCard.addEventListener('focusin', function (e) {
        const input = e.target;
        const wrap = input.closest('.input-wrap');
        if (wrap && wrap.classList.contains('input-error')) {
            wrap.classList.remove('input-error', 'do-shake');
            const label = wrap.previousElementSibling;
            if (label && label.classList.contains('label-error')) {
                label.classList.remove('label-error', 'do-shake');
            }
        }
    });

    registerForm.addEventListener('submit', function (e) {
        const nameInput = registerForm.querySelector('input[name="name"]');
        const emailInput = registerForm.querySelector('input[name="email"]');
        const passwordInput = registerForm.querySelector('input[name="password"]');
        const confirmInput = registerForm.querySelector('input[name="password_confirmation"]');

        const nameVal = nameInput.value.trim();
        const emailVal = emailInput.value.trim();
        const passwordVal = passwordInput.value.trim();
        const confirmVal = confirmInput.value.trim();

        let errorMessage = "";
        let errorInputs = [];

        // 1. Cek kekosongan
        if (nameVal === '' || emailVal === '' || passwordVal === '' || confirmVal === '') {
            errorMessage = 'Silakan lengkapi semua data terlebih dahulu.';
            if (nameVal === '') errorInputs.push(nameInput);
            if (emailVal === '') errorInputs.push(emailInput);
            if (passwordVal === '') errorInputs.push(passwordInput);
            if (confirmVal === '') errorInputs.push(confirmInput);
        }
        // 2. Cek panjang password (Minimal 7)
        else if (passwordVal.length < 7) {
            errorMessage = 'Password minimal 7 karakter.';
            errorInputs.push(passwordInput);
        }
        // 3. Cek kesesuaian password
        else if (passwordVal !== confirmVal) {
            errorMessage = 'Konfirmasi password tidak sesuai.';
            errorInputs.push(confirmInput);
        }

        if (errorMessage !== "") {
            e.preventDefault();

            let alertEl = alertContainer.querySelector('.alert-error');
            let isPhase2 = !!alertEl;

            if (!isPhase2) {
                // Phase 1: Buat alert baru, menyebabkan card memanjang
                alertEl = document.createElement('div');
                alertEl.className = 'alert-error';
                alertContainer.appendChild(alertEl);
            }

            alertEl.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> <span>' + errorMessage + '</span>';

            // Reset error state dan animasi
            registerCard.querySelectorAll('.do-shake').forEach(el => el.classList.remove('do-shake'));
            registerCard.querySelectorAll('.input-wrap.input-error').forEach(wrap => wrap.classList.remove('input-error'));
            registerCard.querySelectorAll('.field-label.label-error').forEach(label => label.classList.remove('label-error'));
            registerCard.classList.remove('has-error');
            alertEl.classList.remove('alert-hiding');

            void registerCard.offsetWidth;

            registerCard.classList.add('has-error');
            errorInputs.forEach(input => {
                const wrap = input.closest('.input-wrap');
                wrap.classList.add('input-error', 'do-shake');
                
                const label = wrap.previousElementSibling;
                if (label && label.classList.contains('field-label')) {
                    label.classList.add('label-error', 'do-shake');
                }
            });

            if (!isPhase2) {
                void alertEl.offsetWidth;
                alertEl.classList.add('alert-visible');
            }
            alertEl.classList.add('do-shake');

            autoDismissAlert(alertEl);
        } else {
            const submitBtn = registerForm.querySelector('.btn-masuk');
            if (submitBtn) submitBtn.classList.add('is-loading');
        }
    });
});

// Logika Input OTP & Timer (Email Verification)
document.addEventListener('DOMContentLoaded', function() {
    const codeBoxes = document.querySelectorAll('.code-box');
    const verifyForm = document.getElementById('verifyForm');
    
    if (codeBoxes.length > 0) {
        codeBoxes.forEach((box, index) => {

            box.addEventListener('keypress', function(e) {
                if (e.key < '0' || e.key > '9') {
                    e.preventDefault();
                }
            });

            box.addEventListener('input', (e) => {
                box.classList.remove('code-box-error', 'do-shake');
                if (box.value !== '' && index < codeBoxes.length - 1) {
                    codeBoxes[index + 1].focus();
                }
            });

            box.addEventListener('focus', () => {
                box.classList.remove('code-box-error', 'do-shake');
            });

            box.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && box.value === '') {
                    if (index > 0) {
                        codeBoxes[index - 1].focus();
                    }
                }
            });

            box.addEventListener('paste', (e) => {
                e.preventDefault();
                const pasteData = e.clipboardData.getData('text').replace(/[^0-9]/g, '');
                if (pasteData) {
                    let pasteArray = pasteData.split('');
                    for (let i = 0; i < codeBoxes.length; i++) {
                        if (pasteArray[i]) {
                            codeBoxes[i].value = pasteArray[i];
                            codeBoxes[i].classList.remove('code-box-error', 'do-shake');

                            if(i === pasteArray.length - 1 || i === codeBoxes.length - 1) {
                                codeBoxes[i].focus();
                            }
                        }
                    }
                }
            });
        });
    }

    if (verifyForm) {
        let verifyAlertTimeout = null;

        function autoDismissVerifyAlert(alertEl) {
            if (verifyAlertTimeout) {
                clearTimeout(verifyAlertTimeout);
            }
            verifyAlertTimeout = setTimeout(function () {
                alertEl.classList.remove('alert-visible');
                alertEl.classList.add('alert-hiding');

                alertEl.addEventListener('transitionend', function () {
                    alertEl.remove();
                    verifyForm.querySelectorAll('.code-box.code-box-error').forEach(function (box) {
                        box.classList.remove('code-box-error');
                    });
                    verifyForm.querySelectorAll('.do-shake').forEach(function (el) {
                        el.classList.remove('do-shake');
                    });
                }, { once: true });
            }, 5000);
        }

        const serverAlert = document.getElementById('server-alert');
        if (serverAlert && verifyForm.contains(serverAlert)) {
            autoDismissVerifyAlert(serverAlert);
        }

        verifyForm.addEventListener('submit', function(e) {
            let isComplete = true;
            const emptyBoxes = [];

            codeBoxes.forEach(box => {
                if (box.value.trim() === '') {
                    isComplete = false;
                    emptyBoxes.push(box);
                }
            });

            if (!isComplete) {
                e.preventDefault();

                let container = document.getElementById('alert-container-verify');
                if (!container) {
                    container = document.createElement('div');
                    container.id = 'alert-container-verify';
                    const codeInputs = verifyForm.querySelector('.code-inputs');
                    codeInputs.parentNode.insertBefore(container, codeInputs.nextSibling);
                }

                let alertEl = container.querySelector('.alert-error');
                let isPhase2 = !!alertEl;

                if (!alertEl) {
                    alertEl = document.createElement('div');
                    alertEl.className = 'alert-error';
                    container.appendChild(alertEl);
                }

                alertEl.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> <span>Kode verifikasi telah dikirim ke alamat email Anda. Silakan periksa kotak masuk atau folder Spam untuk melanjutkan proses verifikasi.</span>';

                // Reset shake classes & animation
                verifyForm.querySelectorAll('.do-shake').forEach(el => el.classList.remove('do-shake'));
                alertEl.classList.remove('alert-hiding');

                void verifyForm.offsetWidth;

                emptyBoxes.forEach(box => {
                    box.classList.add('code-box-error', 'do-shake');
                });

                if (!isPhase2) {
                    void alertEl.offsetWidth;
                    alertEl.classList.add('alert-visible');
                }
                alertEl.classList.add('do-shake');

                autoDismissVerifyAlert(alertEl);
            } else {
                const submitBtn = verifyForm.querySelector('.btn-masuk');
                if (submitBtn) submitBtn.classList.add('is-loading');
            }
        });
    }

    // Fallback: tambahkan spinner loading berputar pada semua tombol .btn-masuk saat form auth disubmit
    document.addEventListener('submit', function (e) {
        if (!e.defaultPrevented) {
            const form = e.target;
            const btn = form && form.querySelector ? form.querySelector('.btn-masuk') : null;
            if (btn && !btn.classList.contains('is-loading')) {
                btn.classList.add('is-loading');
            }
        }
    });

    const countdownEl = document.getElementById('countdown');
    const resendBtn = document.getElementById('resendBtn');
    
    if (countdownEl && resendBtn) {
        let timeLeft = 119;
        const expiresAtAttr = countdownEl.getAttribute('data-expires-at');
        if (expiresAtAttr) {
            const nowSec = Math.floor(Date.now() / 1000);
            const targetSec = parseInt(expiresAtAttr, 10);
            if (!isNaN(targetSec) && targetSec > 0) {
                timeLeft = Math.max(0, targetSec - nowSec);
            }
        }

        const updateCountdownUI = () => {
            if (timeLeft <= 0) {
                countdownEl.textContent = "00:00";
                
                resendBtn.style.pointerEvents = 'auto';
                resendBtn.style.color = '#287be0';
                resendBtn.style.textDecoration = 'underline';
            } else {
                resendBtn.style.pointerEvents = 'none';
                resendBtn.style.color = '#888888';
                resendBtn.style.textDecoration = 'none';

                let m = Math.floor(timeLeft / 60);
                let s = timeLeft % 60;
                
                let mStr = m < 10 ? '0' + m : m;
                let sStr = s < 10 ? '0' + s : s;
                
                countdownEl.textContent = mStr + ':' + sStr;
            }
        };

        updateCountdownUI();

        if (timeLeft > 0) {
            const timerId = setInterval(() => {
                timeLeft--;
                updateCountdownUI();
                if (timeLeft <= 0) {
                    clearInterval(timerId);
                }
            }, 1000);
        }
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const profileDropdownBtn = document.getElementById('profileDropdownBtn');
    const profileDropdownMenu = document.getElementById('profileDropdownMenu');
    const profileDropdownIcon = document.getElementById('profileDropdownIcon');

    if (profileDropdownBtn && profileDropdownMenu) {
        profileDropdownBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            profileDropdownMenu.classList.toggle('show');
            if (profileDropdownIcon) {
                profileDropdownIcon.classList.toggle('rotate');
            }
        });

        document.addEventListener('click', function(e) {
            if (!profileDropdownBtn.contains(e.target) && !profileDropdownMenu.contains(e.target)) {
                profileDropdownMenu.classList.remove('show');
                if (profileDropdownIcon) {
                    profileDropdownIcon.classList.remove('rotate');
                }
            }
        });
    }
});

// Modal Logic untuk Logout
window.confirmLogout = function(e) {
    if(e) e.preventDefault();
    const modal = document.getElementById('logoutModal');
    if (modal) {
        const profileDropdownMenu = document.getElementById('profileDropdownMenu');
        const profileDropdownIcon = document.getElementById('profileDropdownIcon');

        if (profileDropdownMenu) profileDropdownMenu.classList.remove('show');
        if (profileDropdownIcon) profileDropdownIcon.classList.remove('rotate');

        modal.classList.add('show');
    }
}

window.closeLogoutModal = function() {
    const modal = document.getElementById('logoutModal');
    if (modal) {
        modal.classList.remove('show');
    }
}

// Dynamic Dropdown Positioning & Smart Hover
document.addEventListener('DOMContentLoaded', function() {
    
    const mainDropdowns = document.querySelectorAll('.nav-item-dropdown');
    const subDropdowns = document.querySelectorAll('.nav-item-dropdown-2');
    let globalCloseTimer = null;

    // Ambil semua menu-nav-2 yang TIDAK berada di dalam .nav-item-dropdown (menu tanpa dropdown)
    const plainMenuLinks = document.querySelectorAll('.menu-nav-2-container > a.menu-nav-2');

    // Ketika cursor masuk ke menu tanpa dropdown, tutup semua dropdown yang tersisa
    plainMenuLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            clearTimeout(globalCloseTimer);

            globalCloseTimer = setTimeout(() => {
                document.querySelectorAll('.nav-item-dropdown.js-keep-open').forEach(el => {
                    el.classList.remove('js-keep-open');
                });
                document.querySelectorAll('.nav-item-dropdown-2.js-keep-open').forEach(el => {
                    el.classList.remove('js-keep-open');
                });
            }, 800);
        });
    });

    // Menu induk yang tidak punya halaman sendiri (href="#") hanya membuka/menutup dropdown
    const tutupDropdownKlik = () => {
        document.querySelectorAll('.nav-item-dropdown.js-click-open').forEach(el => {
            el.classList.remove('js-click-open');
        });
    };

    document.querySelectorAll('.nav-item-dropdown > .menu-nav-2[href="#"]').forEach(menu => {
        menu.addEventListener('click', function (event) {
            event.preventDefault();

            const induk = this.closest('.nav-item-dropdown');
            const sudahTerbuka = induk.classList.contains('js-click-open');

            tutupDropdownKlik();

            if (!sudahTerbuka) {
                induk.classList.add('js-click-open');
            }
        });
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.nav-item-dropdown')) {
            tutupDropdownKlik();
        }
    });

    mainDropdowns.forEach(dropdown => {
        dropdown.addEventListener('mouseenter', function() {
            clearTimeout(globalCloseTimer);

            document.querySelectorAll('.nav-item-dropdown.js-keep-open').forEach(el => {
                if (el !== this) el.classList.remove('js-keep-open');
            });
            
            // Dynamic Positioning (flip to left jika mentok layar)
            const content = this.querySelector('.dropdown-content');
            if (content) {
                content.style.left = '';
                content.style.right = '';
                content.style.transform = '';
                const rect = content.getBoundingClientRect();
                const viewportWidth = window.innerWidth || document.documentElement.clientWidth;
                if (rect.right > viewportWidth) {
                    content.style.left = 'auto';
                    content.style.right = '0';
                    content.style.transform = 'none';
                } else if (rect.left < 0) {
                    content.style.left = '0';
                    content.style.right = 'auto';
                    content.style.transform = 'none';
                }
            }
        });
        
        dropdown.addEventListener('mouseleave', function() {
            const self = this;
            self.classList.add('js-keep-open');

            globalCloseTimer = setTimeout(() => {
                self.classList.remove('js-keep-open');
            }, 800);
        });
    });

    subDropdowns.forEach(sub => {
        sub.addEventListener('mouseenter', function() {
            clearTimeout(globalCloseTimer);

            document.querySelectorAll('.nav-item-dropdown-2.js-keep-open').forEach(el => {
                if (el !== this) el.classList.remove('js-keep-open');
            });
            
            // Dynamic Positioning (flip to left jika mentok layar)
            const content = this.querySelector('.dropdown-content-2');
            if (content) {
                content.style.left = '';
                content.style.right = '';
                const rect = content.getBoundingClientRect();
                const viewportWidth = window.innerWidth || document.documentElement.clientWidth;
                if (rect.right > viewportWidth) {
                    content.style.left = 'auto';
                    content.style.right = '100%';
                } else if (rect.left < 0) {
                    content.style.left = '100%';
                    content.style.right = 'auto';
                }
            }
        });
        
        sub.addEventListener('mouseleave', function() {
            this.classList.add('js-keep-open');
            const self = this;
            setTimeout(() => {
                if (!self.matches(':hover')) {
                    self.classList.remove('js-keep-open');
                }
            }, 800);
        });
    });

    const currentUrl = window.location.href.split('#')[0].split('?')[0].replace(/\/$/, "");
    
    if (currentUrl) {
        const dropdownLinks = document.querySelectorAll('.dropdown-content a, .dropdown-content-2 a');
        
        dropdownLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (!href || href === '#') return;
            
            let linkUrl = link.href.split('#')[0].split('?')[0].replace(/\/$/, "");
            
            if (linkUrl === currentUrl) {
                link.classList.add('active');
                
                const parentSub = link.closest('.nav-item-dropdown-2');
                if (parentSub) {
                    parentSub.classList.add('active');
                }
                
                const parentMain = link.closest('.nav-item-dropdown');
                if (parentMain) {
                    const mainNav = parentMain.querySelector('.menu-nav-2');
                    if (mainNav && !mainNav.classList.contains('active')) {
                        mainNav.classList.add('active');
                    }
                }
            }
        });
    }
});

//logika animasi hero content muncul jika animasi keluar sudah selesai
document.addEventListener("DOMContentLoaded", () => {
    const transitionContainer = document.querySelector('.page-transition');
    const heroLogo = document.getElementById('hero-logo');
    const heroSubtitle = document.getElementById('hero-subtitle');
    const heroTitle = document.getElementById('hero-title');
    const heroLine = document.getElementById('hero-line');

    function playHeroAnimations() {
        if (heroLogo) heroLogo.classList.add('hero-logo-anim');
        if (heroSubtitle) heroSubtitle.classList.add('hero-subtitle-anim');
        if (heroTitle) heroTitle.classList.add('hero-title-anim');
        if (heroLine) heroLine.classList.add('hero-line-anim');
    }

    if (transitionContainer) {
        if (transitionContainer.classList.contains('active-out')) {
            setTimeout(playHeroAnimations, 900);
        } else if (!transitionContainer.classList.contains('initial-cover')) {
            playHeroAnimations();
        } else {
            const observer = new MutationObserver((mutations) => {
                for (const mutation of mutations) {
                    if (mutation.attributeName === 'class' && transitionContainer.classList.contains('active-out')) {
                        setTimeout(playHeroAnimations, 900);
                        observer.disconnect();
                        break;
                    }
                }
            });

            observer.observe(transitionContainer, { attributes: true });
        }
    } else {
        playHeroAnimations();
    }
});

//flikity API foto slider
document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.querySelector('.main-carousel');

    if (!carousel || carousel.classList.contains('flickity-enabled')) {
        return;
    }

    new Flickity(carousel, {
        cellAlign: 'center',
        contain: false,
        wrapAround: true,

        prevNextButtons: false,
        pageDots: false,

        autoPlay: 4000,
        pauseAutoPlayOnHover: false,

        draggable: true,
        accessibility: true,
        imagesLoaded: true,

        selectedAttraction: 0.018,
        friction: 0.28
    });
});

//tombol nav Informasi-Profil & Satuan Kerja
document.addEventListener("DOMContentLoaded", () => {
    const navButtons = document.querySelectorAll(".profil-sidebar .btn-menu");
    const panels = document.querySelectorAll(".profil-content .profil-panel");
    const headerTitles = document.querySelectorAll(".information-header-title[data-target]");

    if (!navButtons.length || !panels.length) return;

    function showPanel(targetId) {
        const targetPanel = document.getElementById(targetId);

        if (!targetPanel || !targetPanel.classList.contains("profil-panel")) {
            return;
        }

        panels.forEach((panel) => {
            const isActive = panel === targetPanel;

            panel.hidden = !isActive;
            panel.classList.toggle("active", isActive);
            panel.setAttribute("aria-hidden", String(!isActive));
        });

        navButtons.forEach((button) => {
            const isActive = button.dataset.target === targetId;

            button.classList.toggle("active", isActive);
            button.setAttribute("aria-selected", String(isActive));
        });

        if (headerTitles.length > 0) {
            headerTitles.forEach((title) => {
                const isActive = title.dataset.target === targetId;
                title.hidden = !isActive;
                title.classList.toggle("active", isActive);
            });
        }
    }

    navButtons.forEach((button) => {
        button.addEventListener("click", () => {
            showPanel(button.dataset.target);
        
            const wrapper = document.querySelector(".profil-wrapper");
            if (wrapper) {
                const navTab = document.querySelector(".navigation-tab");
                const staffBar = document.getElementById('catatanBar');
                const navHeight = navTab ? navTab.offsetHeight : (staffBar ? staffBar.offsetHeight : 100);
                const offsetTop = wrapper.getBoundingClientRect().top + window.scrollY - navHeight - 20;

                window.scrollTo({
                    top: Math.max(0, offsetTop),
                    behavior: 'smooth'
                });
            }
        });
    });

    const activeBtn = document.querySelector(".profil-sidebar .btn-menu.active") || navButtons[0];
    const initialTarget = activeBtn ? activeBtn.dataset.target : (panels[0]?.id || "sejarah");
    showPanel(initialTarget);
});

// 1. CARD FLIP EFFECT & PROFIL LOGIC
function initProfileLogic() {
    const cardFlipper = document.getElementById('cardFlipper');
    const btnFlipToReset = document.getElementById('btnFlipToReset');
    const btnFlipBack = document.getElementById('btnFlipBack');

    function clearAlerts() {
        const pAlert = document.getElementById('profileAlert');
        const passAlertContainer = document.getElementById('passwordAlertContainer');
        const passAlert = document.getElementById('passwordAlert');
        const flipWrapper = document.querySelector('.flip-card-wrapper');

        if (pAlert) {
            pAlert.className = '';
            pAlert.innerHTML = '';
            pAlert.style.display = 'none';
        }
        if (passAlertContainer) {
            passAlertContainer.innerHTML = '<div id="passwordAlert"></div>';
        } else if (passAlert) {
            passAlert.className = '';
            passAlert.innerHTML = '';
            passAlert.style.display = 'none';
        }
        if (flipWrapper) {
            flipWrapper.classList.remove('has-error');
            flipWrapper.querySelectorAll('.input-error, .do-shake').forEach(el => {
                el.classList.remove('input-error', 'do-shake');
            });
        }
    }

    if (btnFlipToReset && cardFlipper) {
        btnFlipToReset.addEventListener('click', () => {
            cardFlipper.classList.add('is-flipped');
            clearAlerts();
        });
    }

    if (btnFlipBack && cardFlipper) {
        btnFlipBack.addEventListener('click', () => {
            cardFlipper.classList.remove('is-flipped');
            clearAlerts();
        });
    }

    window.togglePassVisibility = function(inputId, btn) {
        let input = inputId ? document.getElementById(inputId) : null;
        let button = btn || (typeof event !== 'undefined' ? event?.currentTarget : null);
        if (!input && button) {
            const wrap = button.closest('.input-box') || button.closest('.input-wrap');
            if (wrap) input = wrap.querySelector('input');
        }
        if (!input) return;

        const icon = button ? button.querySelector('i') : null;
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);

        if (icon) {
            if (type === 'password') {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    };

    // 2. FOTO PROFIL & DROPDOWN LOGIC
    const profileAvatarWrapper = document.getElementById('profileAvatarWrapper');
    const avatarPickerBtn = document.getElementById('avatarPickerBtn');
    const avatarBadgeBtn = document.getElementById('avatarBadgeBtn');
    const avatarDropdownMenu = document.getElementById('avatarDropdownMenu');
    const fileAvatarInput = document.getElementById('fileAvatarInput');
    const cameraAvatarData = document.getElementById('cameraAvatarData');
    const deleteAvatarInput = document.getElementById('deleteAvatarInput');
    const currentAvatarImg = document.getElementById('currentAvatarImg');
    const viewPhotoModal = document.getElementById('viewPhotoModal');
    const fullPhotoPreview = document.getElementById('fullPhotoPreview');
    const confirmDeletePhotoModal = document.getElementById('confirmDeletePhotoModal');

    function openAvatarDropdown() {
        if (avatarDropdownMenu) avatarDropdownMenu.classList.add('show');
        if (avatarPickerBtn) avatarPickerBtn.classList.add('dropdown-active');
    }

    function closeAvatarDropdown() {
        if (avatarDropdownMenu) avatarDropdownMenu.classList.remove('show');
        if (avatarPickerBtn) avatarPickerBtn.classList.remove('dropdown-active');
    }

    function toggleAvatarDropdown(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        if (!avatarDropdownMenu) return;
        if (avatarDropdownMenu.classList.contains('show')) {
            closeAvatarDropdown();
        } else {
            openAvatarDropdown();
        }
    }

    if (avatarPickerBtn) {
        avatarPickerBtn.addEventListener('click', toggleAvatarDropdown);
    }

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', (e) => {
        if (avatarDropdownMenu && avatarDropdownMenu.classList.contains('show')) {
            if (!profileAvatarWrapper || !profileAvatarWrapper.contains(e.target)) {
                closeAvatarDropdown();
            }
        }
    });

    // Tutup dropdown saat tekan tombol Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAvatarDropdown();
        }
    });

    // 1. Menu Lihat Foto
    const btnLihatFoto = document.getElementById('btnLihatFoto');
    if (btnLihatFoto) {
        btnLihatFoto.addEventListener('click', (e) => {
            e.stopPropagation();
            closeAvatarDropdown();
            if (currentAvatarImg && fullPhotoPreview) {
                fullPhotoPreview.src = currentAvatarImg.src;
            }
            if (viewPhotoModal) viewPhotoModal.classList.add('active');
        });
    }

    window.closeViewPhotoModal = function() {
        if (viewPhotoModal) viewPhotoModal.classList.remove('active');
    };

    // 2. Menu Ambil Foto (Kamera)
    const btnAmbilFoto = document.getElementById('btnAmbilFoto');
    if (btnAmbilFoto) {
        btnAmbilFoto.addEventListener('click', (e) => {
            e.stopPropagation();
            closeAvatarDropdown();
            window.openCameraModal();
        });
    }

    // 3. Menu Unggah Foto (File dari Perangkat)
    const btnUnggahFoto = document.getElementById('btnUnggahFoto');
    if (btnUnggahFoto) {
        btnUnggahFoto.addEventListener('click', (e) => {
            e.stopPropagation();
            closeAvatarDropdown();
            window.chooseFromDevice();
        });
    }

    window.chooseFromDevice = function() {
        if (fileAvatarInput) fileAvatarInput.click();
    };

    // 4. Menu Hapus Foto
    const btnHapusFoto = document.getElementById('btnHapusFoto');
    if (btnHapusFoto) {
        btnHapusFoto.addEventListener('click', (e) => {
            e.stopPropagation();
            closeAvatarDropdown();

            const isDefault = currentAvatarImg && currentAvatarImg.getAttribute('data-is-default') === '1'
                && (!fileAvatarInput || !fileAvatarInput.files || !fileAvatarInput.files.length)
                && (!cameraAvatarData || !cameraAvatarData.value);

            if (isDefault) {
                const profileAlertEl = document.getElementById('profileAlert');
                if (profileAlertEl) {
                    profileAlertEl.className = 'alert-box alert-error';
                    profileAlertEl.innerHTML = '<i class="fa-solid fa-circle-info"></i> <span>Foto profil Anda saat ini sudah menggunakan foto default.</span>';
                    profileAlertEl.style.display = 'flex';
                }
                return;
            }

            if (confirmDeletePhotoModal) {
                confirmDeletePhotoModal.classList.add('active');
            }
        });
    }

    window.closeConfirmDeleteModal = function() {
        if (confirmDeletePhotoModal) confirmDeletePhotoModal.classList.remove('active');
    };

    window.executeDeletePhoto = function() {
        window.closeConfirmDeleteModal();
        const defaultUrl = (currentAvatarImg && currentAvatarImg.getAttribute('data-default-src')) || '/images/assets/public/logo/photo-profile-default-user.avif';
        if (currentAvatarImg) {
            currentAvatarImg.src = defaultUrl;
            currentAvatarImg.setAttribute('data-is-default', '1');
        }
        if (deleteAvatarInput) deleteAvatarInput.value = '1';
        if (fileAvatarInput) fileAvatarInput.value = '';
        if (cameraAvatarData) cameraAvatarData.value = '';

        const profileAlertEl = document.getElementById('profileAlert');
        if (profileAlertEl) {
            profileAlertEl.className = 'alert-box alert-success';
            profileAlertEl.innerHTML = '<i class="fa-solid fa-circle-check"></i> <span>Foto profil direset. Klik tombol <strong>Simpan</strong> untuk menerapkan perubahan.</span>';
            profileAlertEl.style.display = 'flex';
        }
    };

    if (fileAvatarInput) {
        fileAvatarInput.addEventListener('change', (e) => {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();

                reader.onload = function(evt) {
                    if (currentAvatarImg) {
                        currentAvatarImg.src = evt.target.result;
                        currentAvatarImg.setAttribute('data-is-default', '0');
                    }
                    if (cameraAvatarData) cameraAvatarData.value = '';
                    if (deleteAvatarInput) deleteAvatarInput.value = '0';
                };

                reader.readAsDataURL(e.target.files[0]);
            }
        });
    }

    // 3. KAMERA LIVE WEBCAM LOGIC
    const cameraModal = document.getElementById('cameraModal');
    const cameraVideo = document.getElementById('cameraVideo');
    const cameraCanvas = document.getElementById('cameraCanvas');
    const btnCapturePhoto = document.getElementById('btnCapturePhoto');
    const btnRetakePhoto = document.getElementById('btnRetakePhoto');
    const btnUsePhoto = document.getElementById('btnUsePhoto');
    let cameraStream = null;

    window.openCameraModal = function() {
        if (!cameraModal) return;

        cameraModal.classList.add('active');
        if (cameraCanvas) cameraCanvas.style.display = 'none';
        if (cameraVideo) cameraVideo.style.display = 'block';
        if (btnCapturePhoto) btnCapturePhoto.style.display = 'inline-block';
        if (btnRetakePhoto) btnRetakePhoto.style.display = 'none';
        if (btnUsePhoto) btnUsePhoto.style.display = 'none';

        navigator.mediaDevices.getUserMedia({ video: { width: 400, height: 400, facingMode: 'user' } })
            .then(stream => {
                cameraStream = stream;
                if (cameraVideo) cameraVideo.srcObject = stream;
            })
            .catch(err => {
                alert('Tidak dapat mengakses kamera: ' + err.message);
                window.closeCameraModal();
            });
    };

    window.closeCameraModal = function() {
        if (cameraModal) cameraModal.classList.remove('active');

        if (cameraStream) {
            cameraStream.getTracks().forEach(track => track.stop());
            cameraStream = null;
        }
    };

    window.capturePhoto = function() {
        if (!cameraCanvas || !cameraVideo) return;
        cameraCanvas.width = cameraVideo.videoWidth || 400;
        cameraCanvas.height = cameraVideo.videoHeight || 400;
        const ctx = cameraCanvas.getContext('2d');
        ctx.drawImage(cameraVideo, 0, 0, cameraCanvas.width, cameraCanvas.height);

        cameraVideo.style.display = 'none';
        cameraCanvas.style.display = 'block';

        if (btnCapturePhoto) btnCapturePhoto.style.display = 'none';
        if (btnRetakePhoto) btnRetakePhoto.style.display = 'inline-block';
        if (btnUsePhoto) btnUsePhoto.style.display = 'inline-block';
    };

    window.retakePhoto = function() {
        if (cameraCanvas) cameraCanvas.style.display = 'none';
        if (cameraVideo) cameraVideo.style.display = 'block';
        if (btnCapturePhoto) btnCapturePhoto.style.display = 'inline-block';
        if (btnRetakePhoto) btnRetakePhoto.style.display = 'none';
        if (btnUsePhoto) btnUsePhoto.style.display = 'none';
    };

    window.useCapturedPhoto = function() {
        if (!cameraCanvas) return;
        const dataUrl = cameraCanvas.toDataURL('image/jpeg', 0.9);
        if (currentAvatarImg) {
            currentAvatarImg.src = dataUrl;
            currentAvatarImg.setAttribute('data-is-default', '0');
        }
        if (cameraAvatarData) cameraAvatarData.value = dataUrl;
        if (fileAvatarInput) fileAvatarInput.value = '';
        if (deleteAvatarInput) deleteAvatarInput.value = '0';
        window.closeCameraModal();
    };

    // 4. MODAL KONFIRMASI SIMPAN (WARNING)
    const confirmSaveModal = document.getElementById('confirmSaveModal');
    const btnPromptSave = document.getElementById('btnPromptSave');
    const profileForm = document.getElementById('profileForm');
    const profileAlert = document.getElementById('profileAlert');

    if (btnPromptSave) {
        btnPromptSave.addEventListener('click', function() {
            const nameInput = document.getElementById('userNameInput');

            if (!nameInput || !nameInput.value.trim()) {
                if (nameInput) nameInput.focus();
                if (profileAlert) {
                    profileAlert.className = 'alert-box alert-error';
                    profileAlert.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> <span>Nama pengguna tidak boleh kosong.</span>';
                    profileAlert.style.display = 'flex';
                }
                return;
            }

            if (confirmSaveModal) confirmSaveModal.classList.add('active');
        });
    }

    window.closeConfirmModal = function() {
        if (confirmSaveModal) confirmSaveModal.classList.remove('active');
    };

    window.executeSaveProfile = function() {
        window.closeConfirmModal();
        if (!profileForm) return;

        if (btnPromptSave) {
            btnPromptSave.disabled = true;
            btnPromptSave.innerText = 'Menyimpan...';
        }

        const formData = new FormData(profileForm);
        const postUrl = profileForm.action || window.location.href;

        fetch(postUrl, {
            method: "POST",
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (btnPromptSave) {
                btnPromptSave.disabled = false;
                btnPromptSave.innerText = 'Simpan';
            }

            if (data.success) {
                if (profileAlert) {
                    profileAlert.className = 'alert-box alert-success';
                    profileAlert.innerHTML = '<i class="fa-solid fa-circle-check"></i> <span>' + data.message + '</span>';
                    profileAlert.style.display = 'flex';
                }

                if (data.avatar && currentAvatarImg) {
                    currentAvatarImg.src = data.avatar;
                    currentAvatarImg.setAttribute('data-is-default', data.is_default ? '1' : '0');
                    if (deleteAvatarInput) deleteAvatarInput.value = '0';
                }
                if (userNameInput) {
                    initialUserName = userNameInput.value.trim();
                }
                if (fileAvatarInput) fileAvatarInput.value = '';
                if (cameraAvatarData) cameraAvatarData.value = '';
            } else {
                if (profileAlert) {
                    profileAlert.className = 'alert-box alert-error';
                    profileAlert.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> <span>' + (data.message || 'Gagal menyimpan profil.') + '</span>';
                    profileAlert.style.display = 'flex';
                }
            }
        })
        .catch(err => {
            if (btnPromptSave) {
                btnPromptSave.disabled = false;
                btnPromptSave.innerText = 'Simpan';
            }
            if (profileAlert) {
                profileAlert.className = 'alert-box alert-error';
                profileAlert.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> <span>Terjadi kesalahan sistem.</span>';
                profileAlert.style.display = 'flex';
            }
        });
    };

    // 5. FORM RESET PASSWORD
    const passwordForm = document.getElementById('passwordForm');
    const passwordCardWrapper = document.querySelector('.flip-card-wrapper');
    const passwordAlertContainer = document.getElementById('passwordAlertContainer') || document.getElementById('passwordAlert');
    const btnSubmitReset = document.getElementById('btnSubmitReset');
    let passwordAlertTimeout = null;

    function showPasswordAlert(type, message, errorInputs = []) {
        if (!passwordAlertContainer) return;

        if (passwordCardWrapper) {
            passwordCardWrapper.classList.remove('has-error');
            passwordCardWrapper.querySelectorAll('.do-shake').forEach(el => el.classList.remove('do-shake'));
            void passwordCardWrapper.offsetWidth; // Force reflow
        }

        if (type === 'error') {
            if (passwordCardWrapper) {
                passwordCardWrapper.classList.add('has-error');
            }

            errorInputs.forEach(input => {
                if (input) {
                    const wrap = input.closest('.input-wrap') || input.closest('.input-box');
                    if (wrap) {
                        wrap.classList.add('input-error', 'do-shake');
                    }
                }
            });

            passwordAlertContainer.innerHTML = `
                <div class="alert-error alert-visible do-shake" id="server-alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>${message}</span>
                </div>
            `;

            const alertEl = passwordAlertContainer.querySelector('.alert-error');
            if (passwordAlertTimeout) clearTimeout(passwordAlertTimeout);
            passwordAlertTimeout = setTimeout(() => {
                if (alertEl) {
                    alertEl.classList.remove('alert-visible');
                    alertEl.classList.add('alert-hiding');
                    alertEl.addEventListener('transitionend', () => {
                        alertEl.remove();
                        if (passwordCardWrapper) passwordCardWrapper.classList.remove('has-error');
                        errorInputs.forEach(input => {
                            const wrap = input?.closest('.input-wrap') || input?.closest('.input-box');
                            if (wrap) wrap.classList.remove('input-error', 'do-shake');
                        });
                    }, { once: true });
                }
            }, 5000);
        } else {
            passwordAlertContainer.innerHTML = `
                <div class="alert-success alert-visible" id="success-alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>${message}</span>
                </div>
            `;
        }
    }

    if (passwordForm) {
        // Hapus input-error saat user klik/fokus ke input
        passwordForm.addEventListener('focusin', function(e) {
            const input = e.target;
            const wrap = input.closest('.input-wrap') || input.closest('.input-box');
            if (wrap && wrap.classList.contains('input-error')) {
                wrap.classList.remove('input-error', 'do-shake');
            }
            if (passwordCardWrapper) {
                passwordCardWrapper.classList.remove('has-error');
            }
        });

        passwordForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const curPassInput = passwordForm.querySelector('input[name="current_password"]');
            const newPassInput = passwordForm.querySelector('input[name="password"]');
            const confPassInput = passwordForm.querySelector('input[name="password_confirmation"]');

            const curVal = curPassInput ? curPassInput.value.trim() : '';
            const newVal = newPassInput ? newPassInput.value.trim() : '';
            const confVal = confPassInput ? confPassInput.value.trim() : '';

            // Validasi Sisi Client dengan Pesan & Efek Shake
            if (curVal === '' && newVal === '' && confVal === '') {
                showPasswordAlert('error', 'Semua kolom kata sandi wajib diisi.', [curPassInput, newPassInput, confPassInput]);
                return;
            }
            if (curVal === '') {
                showPasswordAlert('error', 'Password saat ini wajib diisi.', [curPassInput]);
                return;
            }
            if (newVal === '') {
                showPasswordAlert('error', 'Password baru wajib diisi.', [newPassInput]);
                return;
            }
            if (newVal.length < 8) {
                showPasswordAlert('error', 'Password baru minimal harus 8 karakter.', [newPassInput]);
                return;
            }
            if (confVal === '') {
                showPasswordAlert('error', 'Konfirmasi password baru wajib diisi.', [confPassInput]);
                return;
            }
            if (newVal !== confVal) {
                showPasswordAlert('error', 'Konfirmasi password baru tidak cocok.', [confPassInput]);
                return;
            }

            if (btnSubmitReset) {
                btnSubmitReset.disabled = true;
                btnSubmitReset.innerText = 'Memproses...';
            }

            const formData = new FormData(this);
            const postUrl = this.action || window.location.href;

            fetch(postUrl, {
                method: "POST",
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(async res => {
                const data = await res.json().catch(() => ({}));
                if (btnSubmitReset) {
                    btnSubmitReset.disabled = false;
                    btnSubmitReset.innerText = 'Reset Password';
                }

                if (res.ok && data.success) {
                    showPasswordAlert('success', data.message || 'Password berhasil diubah!');
                    passwordForm.reset();

                    setTimeout(() => {
                        if (cardFlipper) cardFlipper.classList.remove('is-flipped');
                        const pAlert = document.getElementById('profileAlert');
                        if (pAlert) {
                            pAlert.className = 'alert-success alert-visible';
                            pAlert.innerHTML = '<i class="fa-solid fa-circle-check"></i> <span>Password berhasil diubah!</span>';
                            pAlert.style.display = 'flex';
                            setTimeout(() => {
                                pAlert.classList.remove('alert-visible');
                                pAlert.classList.add('alert-hiding');
                            }, 4000);
                        }
                    }, 1400);
                } else {
                    let errMsg = data.message || 'Gagal memperbarui password.';
                    let errInputs = [];

                    if (data.errors) {
                        const firstKey = Object.keys(data.errors)[0];
                        if (firstKey && data.errors[firstKey].length) {
                            errMsg = data.errors[firstKey][0];
                        }
                        if (data.errors.current_password) errInputs.push(curPassInput);
                        if (data.errors.password) errInputs.push(newPassInput);
                        if (data.errors.password_confirmation) errInputs.push(confPassInput);
                    } else if (errMsg.includes('Password saat ini')) {
                        errInputs.push(curPassInput);
                    }

                    showPasswordAlert('error', errMsg, errInputs);
                }
            })
            .catch(err => {
                if (btnSubmitReset) {
                    btnSubmitReset.disabled = false;
                    btnSubmitReset.innerText = 'Reset Password';
                }
                showPasswordAlert('error', 'Terjadi kesalahan sistem. Silakan coba lagi.', [curPassInput]);
            });
        });
    }

    // 6. DETEKSI PERUBAHAN DATA PROFIL (DIRTY STATE) & MODAL PERINGATAN KELUAR
    const unsavedChangesModal = document.getElementById('unsavedChangesModal');
    const profileBackBtns = document.querySelectorAll('#profileBackBtn, .back-round-btn');
    const userNameInput = document.getElementById('userNameInput');
    let initialUserName = userNameInput ? userNameInput.value.trim() : '';
    let pendingLeaveUrl = null;
    let isDiscardingChanges = false;

    function isFormDirty() {
        if (isDiscardingChanges) return false;

        // 1. Cek perubahan nama pengguna
        if (userNameInput && userNameInput.value.trim() !== initialUserName) {
            return true;
        }

        // 2. Cek apakah ada file foto yang dipilih dari komputer
        if (fileAvatarInput && fileAvatarInput.files && fileAvatarInput.files.length > 0) {
            return true;
        }

        // 3. Cek apakah ada data foto baru dari kamera
        if (cameraAvatarData && cameraAvatarData.value) {
            return true;
        }

        // 4. Cek apakah foto profil ditandai untuk dihapus
        if (deleteAvatarInput && deleteAvatarInput.value === '1') {
            return true;
        }

        // 5. Cek apakah ada inputan di form password
        if (passwordForm) {
            const curPass = passwordForm.querySelector('input[name="current_password"]');
            const newPass = passwordForm.querySelector('input[name="password"]');
            const confPass = passwordForm.querySelector('input[name="password_confirmation"]');
            if ((curPass && curPass.value) || (newPass && newPass.value) || (confPass && confPass.value)) {
                return true;
            }
        }

        return false;
    }

    window.openUnsavedChangesModal = function(targetUrl) {
        pendingLeaveUrl = targetUrl || '/';
        if (unsavedChangesModal) unsavedChangesModal.classList.add('active');
    };

    window.closeUnsavedChangesModal = function() {
        if (unsavedChangesModal) unsavedChangesModal.classList.remove('active');
    };

    window.isProfileFormDirty = isFormDirty;

    window.executeDiscardChanges = function() {
        isDiscardingChanges = true;
        window.closeUnsavedChangesModal();
        const dest = pendingLeaveUrl || (document.getElementById('profileBackBtn') ? document.getElementById('profileBackBtn').getAttribute('href') : '/');
        
        // Syarat: Animasi transisi penutup antar page HANYA muncul jika user mengklik tombol Buang Perubahan
        if (typeof window.performPageTransition === 'function') {
            window.performPageTransition(dest);
        } else {
            window.location.href = dest;
        }
    };

    // Tangani tombol back di capture-phase agar menghentikan transisi sebelum berjalan
    profileBackBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (isFormDirty()) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                const dest = this.getAttribute('href') || '/';
                window.openUnsavedChangesModal(dest);
            }
        }, true);
    });

    window.addEventListener('beforeunload', function(e) {
        if (!isDiscardingChanges && isFormDirty()) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initProfileLogic);
} else {
    initProfileLogic();
}

// Page Form Penyalahangaan Narkoba
// File upload preview
function handleFileSelect(input, previewContainerId) {
    const previewContainer = document.getElementById(previewContainerId);
    previewContainer.innerHTML = '';
    if (input.files && input.files.length > 0) {
        const count = Math.min(input.files.length, 5);
        for (let i = 0; i < count; i++) {
            const badge = document.createElement('span');
            badge.className = 'p4gn-file-preview-badge';
            badge.innerHTML = '<i class="fa-solid fa-file-image me-1 text-primary"></i> ' + input.files[i].name;
            previewContainer.appendChild(badge);
        }
    }
}

// Toggle Dynamic "Lainnya" Jenis Narkoba with Smooth Fade In / Fade Out
function toggleJenisNarkobaLainnya(checkbox) {
    const wrapper = document.getElementById('wrapperJenisNarkobaLainnya');
    const input = document.getElementById('inputJenisNarkobaLainnya');
    if (checkbox.checked) {
        wrapper.classList.add('is-visible');
        input.setAttribute('required', 'required');
        input.focus();
    } else {
        wrapper.classList.remove('is-visible');
        input.removeAttribute('required');
        input.value = '';
    }
}

// Toggle Dynamic "Lainnya" Peran Terlapor with Smooth Fade In / Fade Out
function togglePeranTerlaporLainnya(select) {
    const wrapper = document.getElementById('wrapperPeranTerlaporLainnya');
    const input = document.getElementById('inputPeranTerlaporLainnya');
    if (select.value === 'Lainnya') {
        wrapper.classList.add('is-visible');
        input.setAttribute('required', 'required');
        input.focus();
    } else {
        wrapper.classList.remove('is-visible');
        input.removeAttribute('required');
        input.value = '';
    }
}

// Initial check on page load (in case of validation error or back-navigation)
document.addEventListener('DOMContentLoaded', function () {
    const checkJenis = document.getElementById('checkJenisLainnya');
    if (checkJenis && checkJenis.checked) {
        const wrapper = document.getElementById('wrapperJenisNarkobaLainnya');
        wrapper.classList.add('is-visible');
    }

    const selectPeran = document.getElementById('selectPeranTerlapor');
    if (selectPeran && selectPeran.value === 'Lainnya') {
        const wrapper = document.getElementById('wrapperPeranTerlaporLainnya');
        wrapper.classList.add('is-visible');
    }
});

document.addEventListener('DOMContentLoaded', function() {

    // Toggle Submenu Sidebar (pola dropdown admin: Lihat Statistik Unggahan & Postingan Berita)
    document.querySelectorAll('.admin-nav-parent').forEach(function(btnToggle) {
        var wrapper = btnToggle.parentElement;
        var submenu = wrapper ? wrapper.querySelector('.admin-nav-submenu') : null;
        if (!submenu) return;

        btnToggle.addEventListener('click', function(e) {
            e.preventDefault();
            var isHidden = submenu.style.display === 'none' || getComputedStyle(submenu).display === 'none';
            if (isHidden) {
                submenu.style.display = 'flex';
                wrapper.classList.add('open');
            } else {
                submenu.style.display = 'none';
                wrapper.classList.remove('open');
            }
        });
    });

    // Universal Custom Vertical Scrollpad
    var viewport = document.getElementById('tableScrollViewport');
    var track = document.getElementById('scrollpadTrack');
    var thumb = document.getElementById('scrollpadThumb');
    var upBtn = document.getElementById('scrollUpBtn');
    var downBtn = document.getElementById('scrollDownBtn');

    if (viewport && track && thumb) {
        function updateThumb() {
            var scrollHeight = viewport.scrollHeight;
            var clientHeight = viewport.clientHeight;
            var scrollTop = viewport.scrollTop;
            var trackHeight = track.clientHeight;

            if (trackHeight <= 0) return;

            if (scrollHeight <= clientHeight) {
                thumb.style.height = (trackHeight - 4) + 'px';
                thumb.style.top = '2px';
                return;
            }

            var thumbHeight = Math.max(32, Math.floor((clientHeight / scrollHeight) * trackHeight));
            var maxScrollTop = scrollHeight - clientHeight;
            var maxThumbTop = trackHeight - thumbHeight;
            var thumbTop = Math.min(maxThumbTop, Math.max(0, (scrollTop / maxScrollTop) * maxThumbTop));

            thumb.style.height = thumbHeight + 'px';
            thumb.style.top = thumbTop + 'px';
        }

        viewport.addEventListener('scroll', updateThumb);
        window.addEventListener('resize', updateThumb);

        if (upBtn) {
            upBtn.addEventListener('click', function(e) {
                e.preventDefault();
                viewport.scrollBy({ top: -50, behavior: 'smooth' });
            });
        }

        if (downBtn) {
            downBtn.addEventListener('click', function(e) {
                e.preventDefault();
                viewport.scrollBy({ top: 50, behavior: 'smooth' });
            });
        }

        track.addEventListener('click', function(e) {
            if (e.target === thumb) return;
            var trackRect = track.getBoundingClientRect();
            var clickY = e.clientY - trackRect.top;
            var trackH = track.clientHeight;
            var scrollRatio = clickY / trackH;
            viewport.scrollTop = scrollRatio * (viewport.scrollHeight - viewport.clientHeight);
        });

        var isDragging = false;
        var startY = 0;
        var startScrollTop = 0;

        thumb.addEventListener('mousedown', function(e) {
            isDragging = true;
            startY = e.clientY;
            startScrollTop = viewport.scrollTop;
            document.body.style.userSelect = 'none';
        });

        window.addEventListener('mousemove', function(e) {
            if (!isDragging) return;
            var deltaY = e.clientY - startY;
            var trackH = track.clientHeight;
            var thumbH = thumb.clientHeight;
            var scrollableTrackHeight = trackH - thumbH;
            if (scrollableTrackHeight <= 0) return;

            var scrollRatio = deltaY / scrollableTrackHeight;
            var scrollDelta = scrollRatio * (viewport.scrollHeight - viewport.clientHeight);
            viewport.scrollTop = startScrollTop + scrollDelta;
        });

        window.addEventListener('mouseup', function() {
            if (isDragging) {
                isDragging = false;
                document.body.style.userSelect = '';
            }
        });

        setTimeout(updateThumb, 50);
    }

    //  Kelola Akun Petugas Handlers 
    var filterPetugasForm = document.getElementById('filter-petugas-form');
    var sortOrderInput = document.getElementById('sort-order-input');

    if (filterPetugasForm) {
        function applySort(order) {
            if (sortOrderInput) sortOrderInput.value = order;

            document.querySelectorAll('.sort-arrow-btn').forEach(function(btn) {
                btn.classList.remove('active');
            });
            if (order === 'asc') {
                document.querySelector('.sort-arrow-up')?.classList.add('active');
            } else {
                document.querySelector('.sort-arrow-down')?.classList.add('active');
            }

            filterPetugasForm.submit();
        }

        function toggleSort() {
            var currentOrder = sortOrderInput ? sortOrderInput.value : 'asc';
            var nextOrder = currentOrder === 'asc' ? 'desc' : 'asc';
            applySort(nextOrder);
        }

        var thSortWrapper = document.getElementById('thSortWrapper');
        if (thSortWrapper) {
            thSortWrapper.addEventListener('click', function() {
                toggleSort();
            });
        }

        document.querySelectorAll('.sort-arrow-btn[data-sort-order]').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                applySort(btn.getAttribute('data-sort-order'));
            });
        });

        var roleSelect = document.getElementById('role-select');
        if (roleSelect) {
            roleSelect.addEventListener('change', function() {
                filterPetugasForm.submit();
            });
        }

        var modalTambah = document.getElementById('modalTambahAkun');
        var btnTambah = document.getElementById('btnTambahAkun');
        if (btnTambah && modalTambah) {
            btnTambah.addEventListener('click', function() {
                modalTambah.style.display = 'flex';
            });
        }

        var modalEdit = document.getElementById('modalEditAkun');
        document.addEventListener('click', function(e) {
            var editBtn = e.target.closest('.btn-edit:not(.btn-edit-berita)');
            if (editBtn && modalEdit) {
                var userId = editBtn.getAttribute('data-user-id');
                var userName = editBtn.getAttribute('data-user-name');
                var userEmail = editBtn.getAttribute('data-user-email');
                var userRole = editBtn.getAttribute('data-user-role');

                var form = document.getElementById('formEditAkun');
                if (form) form.action = '/admin/users/' + userId;

                var nameInput = document.getElementById('edit_name');
                var emailInput = document.getElementById('edit_email');
                var roleInput = document.getElementById('edit_role');
                var passInput = document.getElementById('edit_password');
                var passConfInput = document.getElementById('edit_password_confirmation');

                if (nameInput) nameInput.value = userName || '';
                if (emailInput) emailInput.value = userEmail || '';
                if (roleInput) roleInput.value = userRole || 'author';
                if (passInput) passInput.value = '';
                if (passConfInput) passConfInput.value = '';

                modalEdit.style.display = 'flex';
            }
        });

        var modalHapus = document.getElementById('modalHapusAkun');
        document.addEventListener('click', function(e) {
            var deleteBtn = e.target.closest('.btn-delete:not(.btn-delete-berita)');
            if (deleteBtn && modalHapus) {
                var userId = deleteBtn.getAttribute('data-user-id');
                var userName = deleteBtn.getAttribute('data-user-name');

                var form = document.getElementById('formHapusAkun');
                if (form) form.action = '/admin/users/' + userId;

                var nameLabel = document.getElementById('hapus_user_name');
                if (nameLabel) nameLabel.textContent = userName || '-';

                modalHapus.style.display = 'flex';
            }
        });
    }

    var filterStatistikForm = document.getElementById('filter-statistik-form');
    if (filterStatistikForm) {
        var kategoriSelect = document.getElementById('kategori-select');
        if (kategoriSelect) {
            kategoriSelect.addEventListener('change', function() {
                filterStatistikForm.submit();
            });
        }

        // Tombol sort Diunggah Oleh & Dibuat sejak
        document.querySelectorAll('.table-statistik-berita .sort-arrow-btn').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                var sortBy = btn.getAttribute('data-sort-by');
                var sortOrder = btn.getAttribute('data-sort-order');
                var sortByInput = document.getElementById('sort-by-input');
                var sortOrderInput = document.getElementById('sort-order-input');

                if (sortByInput) sortByInput.value = sortBy;
                if (sortOrderInput) sortOrderInput.value = sortOrder;

                filterStatistikForm.submit();
            });
        });

        // Modal Tanggapan / Komentar
        var modalTanggapan = document.getElementById('modalTanggapanBerita');
        document.addEventListener('click', function(e) {
            var tanggapanBtn = e.target.closest('.btn-view-tanggapan');
            if (tanggapanBtn && modalTanggapan) {
                var title = tanggapanBtn.getAttribute('data-article-title') || '-';
                var commentsRaw = tanggapanBtn.getAttribute('data-comments') || '[]';
                var comments = [];
                try {
                    comments = JSON.parse(commentsRaw);
                } catch (err) {
                    comments = [];
                }

                var titleElem = document.getElementById('tanggapan_article_title');
                if (titleElem) titleElem.textContent = title;

                var listElem = document.getElementById('tanggapan_comments_list');
                if (listElem) {
                    listElem.innerHTML = '';
                    if (comments.length === 0) {
                        listElem.innerHTML = '<div class="text-muted text-center py-3">Belum ada tanggapan atau komentar untuk berita ini.</div>';
                    } else {
                        comments.forEach(function(comm) {
                            var authorName = (comm.user && comm.user.name) ? comm.user.name : 'Pengguna Publik';
                            var card = document.createElement('div');
                            card.className = 'comment-card';
                            card.innerHTML = '<div class="comment-author">' + authorName + '</div><p class="comment-body">' + (comm.body || '-') + '</p>';
                            listElem.appendChild(card);
                        });
                    }
                }

                modalTanggapan.style.display = 'flex';
            }
        });

        // Modal Hapus Berita / Laporan
        var modalHapusBerita = document.getElementById('modalHapusBerita');
        document.addEventListener('click', function(e) {
            var delBtn = e.target.closest('.btn-delete-berita');
            if (delBtn && modalHapusBerita) {
                var artId = delBtn.getAttribute('data-article-id');
                var artTitle = delBtn.getAttribute('data-article-title') || '-';
                var deleteUrl = delBtn.getAttribute('data-delete-url') || ('/admin/statistik/berita/' + artId);
                var deleteLabel = delBtn.getAttribute('data-delete-label') || 'Berita';

                var form = document.getElementById('formHapusBerita');
                if (form) form.action = deleteUrl;

                var titleEl = document.getElementById('modalHapusBeritaTitle');
                if (titleEl) titleEl.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-2"></i> Hapus ' + deleteLabel;

                var descEl = document.getElementById('modalHapusBeritaDesc');
                if (descEl) descEl.textContent = 'Apakah Anda yakin ingin menghapus ' + deleteLabel.toLowerCase() + ' berikut?';

                var label = document.getElementById('hapus_article_title');
                if (label) label.textContent = artTitle;

                modalHapusBerita.style.display = 'flex';
            }
        });
    }

    // Tanggapan Berita / Laporan Handlers
    var modalHapusTanggapan = document.getElementById('modalHapusTanggapan');
    document.addEventListener('click', function(e) {
        var delBtn = e.target.closest('.btn-delete-tanggapan');
        if (delBtn && modalHapusTanggapan) {
            var commentId = delBtn.getAttribute('data-comment-id');
            var commentEmail = delBtn.getAttribute('data-comment-email') || '-';
            var deleteUrl = delBtn.getAttribute('data-delete-url') || ('/admin/statistik/tanggapan/' + commentId);

            var form = document.getElementById('formHapusTanggapan');
            if (form) form.action = deleteUrl;

            var label = document.getElementById('hapus_comment_email');
            if (label) label.textContent = commentEmail;

            modalHapusTanggapan.style.display = 'flex';
        }
    });

    // Klik judul Detail Berita Satuan Kerja (saat ini dapat diklik terlebih dahulu)
    document.addEventListener('click', function(e) {
        var titleDetailLink = e.target.closest('.article-title-detail-link');
        if (titleDetailLink) {
            e.preventDefault();
        }
    });

    // Universal Tutup Modal (data-modal-close & backdrop click) ──
    document.addEventListener('click', function(e) {
        var closeBtn = e.target.closest('[data-modal-close]');
        if (closeBtn) {
            var modalId = closeBtn.getAttribute('data-modal-close');
            var modal = document.getElementById(modalId);
            if (modal) modal.style.display = 'none';
            return;
        }

        var allModals = document.querySelectorAll('.admin-modal-backdrop, .beranda-modal-backdrop, .author-modal-backdrop');
        allModals.forEach(function(modal) {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    });

    // Universal Tutup Alert Notifikasi
    document.addEventListener('click', function(e) {
        var alertCloseBtn = e.target.closest('.admin-alert-close');
        if (alertCloseBtn) {
            var alertBox = alertCloseBtn.parentElement;
            if (alertBox) alertBox.remove();
        }
    });

});
// Notifikasi mengambang (tanggapan berita): rata tepi kanan foto profil, ditutup lewat klik atau otomatis
(function () {
    const IKON = {
        sukses: 'fa-solid fa-circle-check',
        gagal: 'fa-solid fa-circle-exclamation',
    };

    const wadahNotifikasi = () => {
        let wadah = document.getElementById('notifFlashLayer');

        if (!wadah) {
            wadah = document.createElement('div');
            wadah.id = 'notifFlashLayer';
            wadah.className = 'notif-flash-layer';
            wadah.innerHTML = '<div class="notif-flash-stack"></div>';
            document.body.appendChild(wadah);
        }

        return wadah;
    };

    const tempatkan = (wadah) => {
        if (document.body.classList.contains('admin-body')) {
            wadah.style.top = '58px';
            wadah.style.right = window.innerWidth <= 900 ? '16px' : '19px';
            wadah.style.left = 'auto';
            return;
        }

        const navbar = document.querySelector('.navigation-tab') || document.querySelector('.admin-topbar');

        if (navbar) {
            wadah.style.top = (navbar.getBoundingClientRect().bottom + 10) + 'px';
        }

        const jangkar = document.querySelector('.admin-profile-badge') || document.querySelector('.user-icon') || document.querySelector('.login-user');

        if (jangkar) {
            wadah.style.right = Math.max(16, Math.round(document.documentElement.clientWidth - jangkar.getBoundingClientRect().right)) + 'px';
            wadah.style.left = 'auto';
        } else {
            wadah.style.right = '20px';
            wadah.style.left = 'auto';
        }
    };

    const tempatkanSemua = () => {
        document.querySelectorAll('.notif-flash-layer').forEach(tempatkan);
    };

    const tutup = (kotak) => {
        if (!kotak || kotak.classList.contains('notif-flash-keluar')) return;

        const tinggi = kotak.offsetHeight;
        kotak.style.maxHeight = tinggi + 'px';
        kotak.style.overflow = 'hidden';
        void kotak.offsetWidth;

        kotak.classList.add('notif-flash-keluar');
        kotak.style.maxHeight = '0px';
        kotak.style.paddingTop = '0px';
        kotak.style.paddingBottom = '0px';
        kotak.style.borderTopWidth = '0px';
        kotak.style.borderBottomWidth = '0px';
        kotak.style.marginBottom = '-8px';

        setTimeout(() => kotak.remove(), 320);
    };

    const pasang = (kotak) => {
        kotak.addEventListener('click', () => tutup(kotak));
        setTimeout(() => {
            if (kotak.isConnected) {
                tutup(kotak);
            }
        }, 5000);
    };

    window.tampilkanNotifikasi = function (pesan, tipe = 'sukses') {
        const wadah = wadahNotifikasi();
        const stack = wadah.querySelector('.notif-flash-stack');
        const aktif = Array.from(stack.querySelectorAll('.notif-flash:not(.notif-flash-keluar)'));

        // Batasi maksimal 3 notifikasi aktif; jika masuk yang ke-4, yang paling atas digeser keluar ke kanan.
        while (aktif.length >= 3) {
            const palingAtas = aktif.shift();
            tutup(palingAtas);
        }

        const kotak = document.createElement('div');
        const teks = document.createElement('span');

        kotak.className = 'notif-flash notif-' + tipe;
        kotak.setAttribute('role', tipe === 'sukses' ? 'status' : 'alert');
        teks.textContent = pesan;

        const ikon = document.createElement('i');
        ikon.className = IKON[tipe] || IKON.gagal;

        kotak.append(ikon, teks);
        stack.appendChild(kotak);

        tempatkan(wadah);
        pasang(kotak);
    };

    document.addEventListener('DOMContentLoaded', function () {
        const wadah = document.getElementById('notifFlashLayer');

        if (wadah) {
            wadah.querySelectorAll('.notif-flash').forEach(pasang);
            tempatkan(wadah);
        }

        window.addEventListener('scroll', tempatkanSemua, { passive: true });
        window.addEventListener('resize', tempatkanSemua);
    });
})();

// Kirim tanggapan berita lewat AJAX supaya halaman tidak berpindah dan URL tidak berubah
(function () {
    const sisipkanTanggapan = (form, data) => {
        const bagian = form.closest('.tanggapan-section');
        const daftar = bagian ? bagian.querySelector('[data-tanggapan="daftar"]') : null;
        const jumlah = bagian ? bagian.querySelector('[data-tanggapan="jumlah"]') : null;
        const kosong = bagian ? bagian.querySelector('[data-tanggapan="kosong"]') : null;

        if (daftar && data.tanggapan) {
            daftar.insertAdjacentHTML('afterbegin', data.tanggapan);
        }

        if (jumlah) {
            jumlah.hidden = false;
            jumlah.textContent = data.jumlah + ' Tanggapan';
        }

        if (kosong) {
            kosong.hidden = true;
        }

        const textarea = form.querySelector('textarea[name="body"]');
        if (textarea) {
            textarea.value = '';
        }

        const captchaBox = form.querySelector('[data-tanggapan="captcha-box"]');
        const captchaInput = form.querySelector('[data-tanggapan="captcha-input"]');
        if (captchaBox) {
            captchaBox.hidden = true;
        }
        if (captchaInput) {
            captchaInput.value = '';
        }
    };

    document.addEventListener('submit', function (event) {
        const form = event.target.closest('form.tanggapan-form');

        if (!form) {
            return;
        }

        const kotakTeks = form.querySelector('textarea[name="body"]');

        // Form tamu dikunci, jadi biarkan perilaku default berlaku.
        if (!kotakTeks || kotakTeks.disabled) {
            return;
        }

        event.preventDefault();

        const token = form.querySelector('input[name="_token"]')?.value
            || document.querySelector('meta[name="csrf-token"]')?.content;

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': token,
            },
            body: new FormData(form),
            credentials: 'same-origin',
        })
            .then((respons) => respons.json()
                .catch(() => null)
                .then((data) => ({ respons, data })))
            .then(({ respons, data }) => {
                if (respons.ok && data && data.sukses) {
                    sisipkanTanggapan(form, data);
                    window.tampilkanNotifikasi(data.pesan, 'sukses');
                    return;
                }

                if (respons.status === 401 || respons.status === 419) {
                    window.location.reload();
                    return;
                }

                if (data && data.captcha_required) {
                    const captchaBox = form.querySelector('[data-tanggapan="captcha-box"]');
                    const captchaQuestion = form.querySelector('[data-tanggapan="captcha-question"]');
                    const captchaInput = form.querySelector('[data-tanggapan="captcha-input"]');
                    if (captchaQuestion && data.captcha_question) {
                        captchaQuestion.textContent = data.captcha_question;
                    }
                    if (captchaBox) {
                        captchaBox.hidden = false;
                    }
                    if (captchaInput) {
                        captchaInput.value = '';
                        captchaInput.focus();
                    }
                }

                const pesan = (data && data.message)
                    || (data && data.errors && data.errors.body && data.errors.body[0])
                    || 'Tanggapan gagal dikirim. Silakan coba lagi.';

                window.tampilkanNotifikasi(pesan, 'gagal');
            })
            .catch(() => {
                window.tampilkanNotifikasi('Tanggapan gagal dikirim. Periksa koneksi internet Anda.', 'gagal');
            });
    });
})();

/**
 * Galeri berita foto: klik thumbnail menampilkan gambarnya di header besar.
 */
(function () {
    const track = document.querySelector('.article-gallery-track');
    const gambarHeader = document.getElementById('articleMainImg');

    if (!track || !gambarHeader) {
        return;
    }

    track.addEventListener('click', function (event) {
        const item = event.target.closest('.article-gallery-item');

        if (!item || !item.dataset.full) {
            return;
        }

        gambarHeader.src = item.dataset.full;
        track.querySelectorAll('.article-gallery-item').forEach((thumb) => {
            thumb.classList.toggle('is-active', thumb === item);
        });
    });
})();

/**
 * Akordeon poster (berita & Reformasi Birokrasi): tombol tahun membuka dan menutup panel gambar.
 */
(function () {
    document.addEventListener('click', function (event) {
        const toggle = event.target.closest('.lhkpn-accordion-toggle');
        if (!toggle) return;

        const item = toggle.closest('.lhkpn-accordion-item');
        if (!item) return;

        const terbuka = item.classList.toggle('is-open');

        if (terbuka) {
            // Img lazy yang belum termuat bertinggi 0 sehingga tidak pernah dianggap
            // masuk viewport; paksa muat begitu panelnya dibuka.
            item.querySelectorAll('img[loading="lazy"]').forEach(function (img) {
                img.loading = 'eager';
            });
        }

        toggle.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
        const icon = toggle.querySelector('.lhkpn-accordion-icon i');
        if (icon) {
            icon.className = 'fa-solid fa-' + (terbuka ? 'minus' : 'plus');
        }
    });
})();

// ===== Catatan Pos: drawer chat revisi + tanda teks pada isi berita =====
(function () {
    var drawer = document.getElementById('catatanDrawer');
    if (!drawer) return;

    var toggle = document.getElementById('catatanBarToggle');
    var closeBtn = document.getElementById('catatanDrawerClose');
    var scrollBody = document.getElementById('catatanDrawerBody');
    var list = document.getElementById('catatanList');
    var empty = document.getElementById('catatanEmpty');
    var count = document.getElementById('catatanBarCount');
    var hint = document.getElementById('catatanModeHint');
    var composer = document.getElementById('catatanComposer');
    var pinBtn = document.getElementById('catatanPinBtn');
    var input = document.getElementById('catatanInput');
    var sendBtn = document.getElementById('catatanSendBtn');
    var errorEl = document.getElementById('catatanComposerError');
    var articleBody = document.querySelector('[data-catatan-body]') || document.querySelector('.article-body');
    var titleEl = document.querySelector('.article-title');
    var dateEl = document.querySelector('.meta-date');
    var mainImg = document.querySelector('img.article-main-img');
    var mainVideo = document.querySelector('video.article-main-img');
    var textRoots = { body: articleBody, title: titleEl, date: dateEl };

    var bolehMenulis = drawer.getAttribute('data-boleh-menulis') === '1';
    var peran = drawer.getAttribute('data-peran') || '';
    var bolehSelesai = peran === 'admin' || peran === 'author';
    var csrfToken = drawer.getAttribute('data-csrf') || '';
    var storeUrl = drawer.getAttribute('data-store-url');
    var notes = [];
    try { notes = JSON.parse(drawer.getAttribute('data-notes') || '[]'); } catch (e) { notes = []; }
    var pending = null;
    var pinActive = false;

    function notePunyaTanda(n) {
        return n.mark_target === 'image' || n.mark_target === 'video' || (!!n.quote && n.mark_start !== null && n.mark_end !== null);
    }

    // Jam kirim tampil lokal peramban (HH:MM) dari timestamp ISO server.
    function jamKirim(iso) {
        if (!iso) return '';
        var d = new Date(iso);
        if (isNaN(d.getTime())) return '';
        return ('0' + d.getHours()).slice(-2) + ':' + ('0' + d.getMinutes()).slice(-2);
    }

    function badgeSelesai() {
        var b = document.createElement('span');
        b.className = 'catatan-avatar-badge';
        b.innerHTML = 'selesai revisi <i class="fa-solid fa-circle-check" aria-hidden="true"></i>';
        return b;
    }

    var hintSelesai = notes.some(notePunyaTanda);

    var reopenKnob = document.getElementById('catatanReopenKnob');
    if (!reopenKnob) {
        reopenKnob = document.createElement('button');
        reopenKnob.type = 'button';
        reopenKnob.className = 'catatan-reopen-knob catatan-reopen-tersembunyi';
        reopenKnob.id = 'catatanReopenKnob';
        reopenKnob.setAttribute('aria-label', 'Buka kembali catatan pos');
        reopenKnob.title = 'Buka Catatan Pos';
        reopenKnob.innerHTML = '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i>';
        document.body.appendChild(reopenKnob);
    }

    var showReopenAfterClose = false;
    var reopenTimer = null;

    function sembunyikanReopenKnob() {
        if (reopenTimer) {
            clearTimeout(reopenTimer);
            reopenTimer = null;
        }
        if (reopenKnob) {
            reopenKnob.classList.add('catatan-reopen-tersembunyi');
        }
    }

    function jadwalkanReopenKnob() {
        if (reopenTimer) clearTimeout(reopenTimer);
        // Tunggu animasi drawer bergeser ke kanan selesai (durasi CSS transition 300ms)
        reopenTimer = setTimeout(function () {
            if (!document.body.classList.contains('catatan-terbuka') && reopenKnob) {
                reopenKnob.classList.remove('catatan-reopen-tersembunyi');
            }
        }, 320);
    }

    function setOpen(open) {
        document.body.classList.toggle('catatan-terbuka', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            sembunyikanReopenKnob();
        } else {
            if (!showReopenAfterClose) {
                setPin(false);
            }
            list.querySelectorAll('.catatan-item.aksi-terbuka').forEach(function (li) {
                li.classList.remove('aksi-terbuka');
            });
            if (showReopenAfterClose) {
                jadwalkanReopenKnob();
                showReopenAfterClose = false;
            } else {
                sembunyikanReopenKnob();
            }
        }
        if (open && bolehMenulis && input) setTimeout(function () { input.focus(); }, 320);
    }

    if (toggle) toggle.addEventListener('click', function () {
        setOpen(!document.body.classList.contains('catatan-terbuka'));
    });
    if (closeBtn) closeBtn.addEventListener('click', function () { setOpen(false); });
    if (reopenKnob) {
        reopenKnob.addEventListener('click', function () {
            sembunyikanReopenKnob();
            setOpen(true);
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setOpen(false);
    });

    // ---- geser tepi kiri: lebar drawer fleksibel ----
    // Ke kiri maksimal selebar posisi bawaan (min(460px, 92vw)); ke kanan
    // bebas hingga 300px — di bawah itu tombol composer mulai sesak.
    var resizeHandle = document.getElementById('catatanResizeHandle');
    if (resizeHandle) {
        var LEBAR_MIN = 300;
        var lebarBawaan = null;
        var resizing = false;
        var pointerDownTime = 0;
        var startX = 0;
        var startY = 0;
        var clickedKnob = false;
        var lastKnobClickTime = 0;
        var resizeKnob = resizeHandle.querySelector('.catatan-resize-knob');

        function tutupViaKnob() {
            var now = Date.now();
            if (now - lastKnobClickTime < 300) return;
            lastKnobClickTime = now;
            showReopenAfterClose = true;
            setOpen(false);
        }

        function lebarMaks() {
            if (lebarBawaan === null) {
                var inline = drawer.style.width;
                drawer.style.width = '';
                lebarBawaan = drawer.offsetWidth;
                drawer.style.width = inline;
            }
            return Math.min(lebarBawaan, window.innerWidth);
        }

        function setLebar(px) {
            var w = Math.max(Math.min(LEBAR_MIN, lebarMaks()), Math.min(px, lebarMaks()));
            drawer.style.width = Math.round(w) + 'px';
            resizeHandle.setAttribute('aria-valuenow', String(Math.round(w)));
        }

        resizeHandle.setAttribute('aria-valuemin', String(LEBAR_MIN));

        resizeHandle.addEventListener('pointerdown', function (e) {
            if (e.button !== 0 && e.pointerType === 'mouse') return;
            e.preventDefault();
            resizing = true;
            pointerDownTime = Date.now();
            startX = e.clientX;
            startY = e.clientY;
            clickedKnob = !!(e.target && e.target.closest && e.target.closest('.catatan-resize-knob'));
            resizeHandle.setPointerCapture(e.pointerId);
            document.body.classList.add('catatan-resizing');
            resizeHandle.setAttribute('aria-valuemax', String(Math.round(lebarMaks())));
        });

        resizeHandle.addEventListener('pointermove', function (e) {
            if (!resizing) return;
            setLebar(window.innerWidth - e.clientX);
        });

        function stopResize(e) {
            if (!resizing) return;
            resizing = false;
            document.body.classList.remove('catatan-resizing');

            var dx = e ? Math.abs(e.clientX - startX) : 0;
            var dy = e ? Math.abs(e.clientY - startY) : 0;
            var elapsed = Date.now() - pointerDownTime;

            if (clickedKnob && dx < 6 && dy < 6 && elapsed < 600) {
                tutupViaKnob();
            }
            clickedKnob = false;
        }
        resizeHandle.addEventListener('pointerup', stopResize);
        resizeHandle.addEventListener('pointercancel', stopResize);

        if (resizeKnob) {
            resizeKnob.addEventListener('click', function (e) {
                e.stopPropagation();
                tutupViaKnob();
            });
        }

        resizeHandle.addEventListener('keydown', function (e) {
            if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
            e.preventDefault();
            var sekarang = drawer.offsetWidth;
            setLebar(sekarang + (e.key === 'ArrowLeft' ? 24 : -24));
        });

        resizeHandle.addEventListener('dblclick', function () {
            drawer.style.width = '';
            resizeHandle.setAttribute('aria-valuenow', String(Math.round(lebarMaks())));
        });

        window.addEventListener('resize', function () {
            if (drawer.style.width) setLebar(drawer.offsetWidth);
        });
    }

    // ---- daftar bubble catatan ----
    function bubbleEl(note) {
        var li = document.createElement('li');
        li.className = 'catatan-item';
        li.setAttribute('data-note-id', note.id);

        var col = document.createElement('div');
        col.className = 'catatan-item-col';

        var bubble = document.createElement('div');
        bubble.className = 'catatan-bubble';

        // Nama pengirim di atas teks, tetap di dalam bubble; badge status
        // selesai duduk di kiri nama bila revisi sudah dikonfirmasi.
        var header = document.createElement('div');
        header.className = 'catatan-bubble-header';
        if (note.resolved) header.appendChild(badgeSelesai());
        var nama = document.createElement('span');
        nama.className = 'catatan-bubble-nama';
        nama.textContent = note.author_name || note.author_label;
        header.appendChild(nama);
        bubble.appendChild(header);

        var text = document.createElement('p');
        text.className = 'catatan-bubble-text';
        text.textContent = note.body;
        bubble.appendChild(text);

        var waktu = document.createElement('span');
        waktu.className = 'catatan-bubble-waktu';
        waktu.textContent = jamKirim(note.time);
        bubble.appendChild(waktu);

        var avatar = document.createElement('img');
        avatar.className = 'catatan-avatar';
        avatar.src = note.avatar_url;
        avatar.alt = '';

        var punyaTanda = notePunyaTanda(note);

        // Slot aksi di ujung kanan bawah bubble: pill "Lihat" + icon pin menutupi
        // slot trash saat hidden; klik bubble menggeser pill kiri (smooth) dan
        // trash fade-in di sudut kanan bubble. Pill di-append terakhir agar
        // berada di atas trash selama menutupi slot.
        if (note.mark_active || (punyaTanda && bolehSelesai) || bolehMenulis) {
            var wrap = document.createElement('div');
            wrap.className = 'catatan-lihat-wrap' + (bolehMenulis ? ' catatan-lihat-wrap-aksi' : '');
            var lihatBtn = null;
            var hapusBtn = null;
            var editBtn = null;

            if (bolehMenulis) {
                hapusBtn = document.createElement('button');
                hapusBtn.type = 'button';
                hapusBtn.className = 'catatan-bubble-hapus';
                hapusBtn.setAttribute('aria-label', 'Hapus chat catatan ini');
                hapusBtn.title = 'Hapus chat';
                hapusBtn.innerHTML = '<i class="fa-solid fa-trash-can" aria-hidden="true"></i>';
                hapusBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    konfirmasiHapusChat(note.id, li, hapusBtn);
                });
                wrap.appendChild(hapusBtn);

                editBtn = document.createElement('button');
                editBtn.type = 'button';
                editBtn.className = 'catatan-bubble-edit';
                editBtn.setAttribute('aria-label', 'Edit catatan ini');
                editBtn.title = 'Edit catatan';
                editBtn.innerHTML = '<i class="fa-solid fa-pen" aria-hidden="true"></i>';
                editBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    bukaModalEdit(note, text, li);
                });
                wrap.appendChild(editBtn);
            }

            if (note.mark_active || (punyaTanda && bolehSelesai)) {
                lihatBtn = document.createElement('button');
                lihatBtn.type = 'button';
                if (bolehSelesai && !note.mark_active) {
                    lihatBtn.className = 'catatan-lihat-tanda catatan-pill-selesai';
                    lihatBtn.innerHTML = 'Selesai <i class="fa-solid fa-check" aria-hidden="true"></i>';
                    lihatBtn.title = 'Klik jika revisi yang ditandai sudah dikerjakan';
                    if (note.resolved) {
                        lihatBtn.classList.add('terpasang');
                        lihatBtn.disabled = true;
                        lihatBtn.title = 'Revisi sudah dikonfirmasi selesai';
                    }
                    lihatBtn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        selesaiRevisi(note, lihatBtn, li);
                    });
                } else {
                    lihatBtn.className = 'catatan-lihat-tanda';
                    lihatBtn.innerHTML = 'Lihat <i class="fa-solid fa-thumbtack" aria-hidden="true"></i>';
                    lihatBtn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        lihatTanda(note.id);
                    });
                }
                wrap.appendChild(lihatBtn);
            }

            if (bolehMenulis) {
                bubble.classList.add('catatan-bubble-bisa-aksi');
                bubble.addEventListener('click', function () {
                    var terbuka = li.classList.contains('aksi-terbuka');
                    list.querySelectorAll('.catatan-item.aksi-terbuka').forEach(function (lain) {
                        lain.classList.remove('aksi-terbuka');
                    });
                    if (!terbuka && lihatBtn) {
                        wrap.style.setProperty('--geser', (editBtn ? 64 : (wrap.offsetWidth + 6)) + 'px');
                    }
                    li.classList.toggle('aksi-terbuka', !terbuka);
                });
            }

            bubble.appendChild(wrap);
        }

        col.appendChild(bubble);

        li.appendChild(col);
        li.appendChild(avatar);
        return li;
    }

    function refreshCount() {
        if (count) {
            count.textContent = String(notes.length);
            count.hidden = notes.length === 0;
        }
        if (empty) empty.hidden = notes.length > 0;
    }

    function renderAll() {
        list.innerHTML = '';
        notes.forEach(function (n) { list.appendChild(bubbleEl(n)); });
        refreshCount();
    }

    // ---- tanda lavender pada isi berita ----
    function wrapRange(root, start, end, noteId, isPending) {
        var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null);
        var targets = [];
        var pos = 0;
        while (walker.nextNode()) {
            var node = walker.currentNode;
            var len = node.nodeValue.length;
            var nodeStart = pos;
            var nodeEnd = pos + len;
            pos = nodeEnd;
            if (nodeEnd <= start || nodeStart >= end) continue;
            targets.push({ node: node, s: Math.max(0, start - nodeStart), e: Math.min(len, end - nodeStart) });
        }

        var marks = [];
        targets.forEach(function (t) {
            var node = t.node;
            if (t.e < node.nodeValue.length) node.splitText(t.e);
            var mid = node;
            if (t.s > 0) mid = node.splitText(t.s);
            var el = document.createElement('mark');
            el.className = 'catatan-mark' + (isPending ? ' catatan-mark-pending' : '');
            el.setAttribute('data-note-id', noteId);
            mid.parentNode.replaceChild(el, mid);
            el.appendChild(mid);
            marks.push(el);
        });
        return marks;
    }

    // Label sekali per tanda, di jangkar lebar-nol sebelum fragmen pertama;
    // teksnya tetap di pseudo-element agar offset isi berita tidak bergeser.
    function addAnchor(noteId, label, firstMark) {
        var anchor = document.createElement('span');
        anchor.className = 'catatan-mark-anchor';
        anchor.setAttribute('data-note-id', noteId);
        anchor.setAttribute('data-label', label);
        firstMark.parentNode.insertBefore(anchor, firstMark);
        return anchor;
    }

    // ---- tanda gambar: per foto galeri + gambar andalan ----
    // Tanda menempel pada thumbnail foto masing-masing (key "galeri-{id}");
    // viewer besar hanya memantulkan tanda foto yang sedang ditampilkannya,
    // sehingga berganti foto tidak pernah "memindahkan" tanda ke foto lain.
    var viewerImg = mainImg;
    var viewerHost = viewerImg ? viewerImg.parentNode : null;
    var galleryItems = [].slice.call(document.querySelectorAll('.article-gallery-item[data-image-key]'));
    var imageRoots = {};
    galleryItems.forEach(function (btn) {
        var img = btn.querySelector('img');
        if (img) imageRoots[btn.getAttribute('data-image-key')] = { img: img, host: btn };
    });
    var punyaGaleri = galleryItems.length > 0;
    if (viewerImg) imageRoots['andalan'] = { img: viewerImg, host: viewerHost };
    if (mainVideo) imageRoots['video'] = { img: mainVideo, host: mainVideo.parentNode };

    function urlKey(u) {
        try { return new URL(u, document.baseURI).pathname; } catch (e) { return u; }
    }

    function currentViewerKey() {
        if (!viewerImg || !punyaGaleri) return null;
        var src = urlKey(viewerImg.getAttribute('src'));
        for (var i = 0; i < galleryItems.length; i++) {
            if (urlKey(galleryItems[i].getAttribute('data-full')) === src) {
                return galleryItems[i].getAttribute('data-image-key');
            }
        }
        return null;
    }

    function imgLabelBox(key, create) {
        var root = imageRoots[key];
        if (!root) return null;
        var box = root.host.querySelector('.catatan-img-labels');
        if (!box && create) {
            root.host.classList.add('catatan-img-host');
            box = document.createElement('span');
            box.className = 'catatan-img-labels';
            root.host.appendChild(box);
        }
        return box;
    }

    function setOverlay(host, on) {
        if (!host) return;
        var ov = host.querySelector('.catatan-img-overlay');
        if (on && !ov) {
            ov = document.createElement('span');
            ov.className = 'catatan-img-overlay';
            host.appendChild(ov);
        } else if (!on && ov) {
            ov.remove();
        }
    }

    function rootState(key) {
        var box = imgLabelBox(key, false);
        return {
            ada: !!box && box.querySelectorAll('.catatan-img-label').length > 0,
            pending: !!box && !!box.querySelector('.catatan-img-label[data-note-id="pending"]'),
        };
    }

    function refreshImageVisuals() {
        Object.keys(imageRoots).forEach(function (key) {
            var root = imageRoots[key];
            var st = rootState(key);
            root.img.classList.toggle('catatan-mark-img', st.ada);
            root.img.classList.toggle('catatan-mark-img-pending', st.pending);
            setOverlay(root.host, st.ada);
        });
        if (!punyaGaleri || !viewerImg) return;
        var st = rootState(currentViewerKey() || 'andalan');
        viewerImg.classList.toggle('catatan-mark-img', st.ada);
        viewerImg.classList.toggle('catatan-mark-img-pending', st.pending);
        setOverlay(viewerHost, st.ada);
        var boxAndalan = imgLabelBox('andalan', false);
        if (boxAndalan) boxAndalan.style.visibility = currentViewerKey() ? 'hidden' : 'visible';
    }

    function addImageMark(key, noteId, isPending, label) {
        if (!imageRoots[key]) return;
        var box = imgLabelBox(key, true);
        if (!box || box.querySelector('.catatan-img-label[data-note-id="' + noteId + '"]')) return;
        var badge = document.createElement('span');
        badge.className = 'catatan-img-label' + (isPending ? ' catatan-img-label-pending' : '');
        badge.setAttribute('data-note-id', noteId);
        badge.textContent = isPending ? (key === 'video' ? 'Menandai video…' : 'Menandai gambar…') : ('Ditandai oleh ' + label);
        box.appendChild(badge);
        refreshImageVisuals();
    }

    function convertImagePending(key, noteId, label) {
        var box = imgLabelBox(key, false);
        var pend = box ? box.querySelector('.catatan-img-label[data-note-id="pending"]') : null;
        if (pend) {
            pend.setAttribute('data-note-id', noteId);
            pend.classList.remove('catatan-img-label-pending');
            pend.textContent = 'Ditandai oleh ' + label;
        }
        refreshImageVisuals();
    }

    function findImageBadge(noteId) {
        var keys = Object.keys(imageRoots);
        for (var i = 0; i < keys.length; i++) {
            var box = imgLabelBox(keys[i], false);
            var badge = box ? box.querySelector('.catatan-img-label[data-note-id="' + noteId + '"]') : null;
            if (badge) return { key: keys[i], badge: badge, box: box };
        }
        return null;
    }

    function removeImageMark(noteId) {
        var found = findImageBadge(noteId);
        if (!found) return;
        found.badge.remove();
        if (found.box.querySelectorAll('.catatan-img-label').length === 0) {
            found.box.remove();
            imageRoots[found.key].host.classList.remove('catatan-img-host');
        }
        refreshImageVisuals();
    }

    function unwrapMarks(noteId) {
        Object.keys(textRoots).forEach(function (key) {
            var root = textRoots[key];
            if (!root) return;
            root.querySelectorAll('.catatan-mark[data-note-id="' + noteId + '"]').forEach(function (m) {
                var parent = m.parentNode;
                while (m.firstChild) parent.insertBefore(m.firstChild, m);
                parent.removeChild(m);
                parent.normalize();
            });
            root.querySelectorAll('.catatan-mark-anchor[data-note-id="' + noteId + '"]').forEach(function (a) {
                a.remove();
            });
        });
        removeImageMark(noteId);
    }

    function applyMark(note, isPending) {
        if (!isPending && !note.mark_active) return [];
        var target = note.mark_target || 'body';
        if (target === 'image' || target === 'video') {
            addImageMark(target === 'video' ? 'video' : (note.mark_image || 'andalan'), isPending ? 'pending' : note.id, isPending, note.author_label);
            return [];
        }
        var root = textRoots[target];
        if (!root || !note.quote || note.mark_start === null || note.mark_end === null) return [];
        var full = root.textContent;
        var s = note.mark_start;
        var e = note.mark_end;
        if (full.slice(s, e) !== note.quote) {
            var idx = full.indexOf(note.quote);
            if (idx === -1) return [];
            s = idx;
            e = idx + note.quote.length;
        }
        var marks = wrapRange(root, s, e, isPending ? 'pending' : note.id, isPending);
        if (!isPending && marks.length) addAnchor(note.id, 'Ditandai oleh ' + note.author_label, marks[0]);
        return marks;
    }

    function clearPending() {
        if (!pending) return;
        unwrapMarks('pending');
        pending = null;
    }

    function flashMark(m) {
        m.classList.remove('catatan-mark-flash');
        void m.offsetWidth;
        m.classList.add('catatan-mark-flash');
        setTimeout(function () { m.classList.remove('catatan-mark-flash'); }, 2000);
    }

    function lihatTanda(noteId) {
        var marks = [];
        Object.keys(textRoots).forEach(function (key) {
            var root = textRoots[key];
            if (!root) return;
            root.querySelectorAll('.catatan-mark[data-note-id="' + noteId + '"]').forEach(function (m) { marks.push(m); });
        });
        if (marks.length) {
            marks[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            marks.forEach(flashMark);
            return;
        }
        var imgKey = (findImageBadge(noteId) || {}).key || null;
        if (imgKey) {
            var img = imageRoots[imgKey].img;
            img.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'nearest' });
            flashImg(img);
            if (viewerImg && currentViewerKey() === imgKey) flashImg(viewerImg);
        }
    }

    function flashImg(img) {
        img.classList.remove('catatan-mark-img-flash');
        void img.offsetWidth;
        img.classList.add('catatan-mark-img-flash');
        setTimeout(function () { img.classList.remove('catatan-mark-img-flash'); }, 2000);
    }

    // ---- mode pin: klik & drag memilih teks yang direvisi ----
    function setPin(on) {
        pinActive = !!on && bolehMenulis;
        if (pinBtn) pinBtn.setAttribute('aria-pressed', pinActive ? 'true' : 'false');
        if (reopenKnob) reopenKnob.classList.toggle('is-pin-active', pinActive);
        if (hint) hint.hidden = !pinActive || hintSelesai;
        if (mainVideo) mainVideo.controls = !pinActive;
        [articleBody, titleEl, dateEl, viewerImg, mainVideo].concat(galleryItems.map(function (btn) {
            return btn.querySelector('img');
        })).forEach(function (root) {
            if (root) root.classList.toggle('catatan-marking', pinActive);
        });
        if (!pinActive) clearPending();
    }

    // Bubble petunjuk memudar saat tanda pertama dibuat; sekali hilang ia tidak
    // muncul lagi selama halaman ini dibuka, termasuk saat pin di-toggle ulang.
    function redupkanHint() {
        if (hintSelesai || !hint || hint.hidden) return;
        hintSelesai = true;
        hint.classList.add('memudar');
        setTimeout(function () {
            hint.hidden = true;
            hint.classList.remove('memudar');
        }, 500);
    }

    if (pinBtn) pinBtn.addEventListener('click', function () { setPin(!pinActive); });

    function tandaiTeks(root, target) {
        if (!pinActive) return;
        var sel = window.getSelection();
        if (!sel || sel.rangeCount === 0 || sel.isCollapsed) return;
        var range = sel.getRangeAt(0);
        if (!root.contains(range.commonAncestorContainer)) return;
        var quote = range.toString();
        if (!quote.trim()) { sel.removeAllRanges(); return; }

        var pre = range.cloneRange();
        pre.selectNodeContents(root);
        pre.setEnd(range.startContainer, range.startOffset);
        var start = pre.toString().length;

        clearPending();
        var marks = wrapRange(root, start, start + quote.length, 'pending', true);
        pending = { target: target, start: start, end: start + quote.length, quote: quote, marks: marks };
        sel.removeAllRanges();
        redupkanHint();
    }

    if (articleBody) articleBody.addEventListener('mouseup', function () { tandaiTeks(articleBody, 'body'); });
    if (titleEl) titleEl.addEventListener('mouseup', function () { tandaiTeks(titleEl, 'title'); });
    if (dateEl) dateEl.addEventListener('mouseup', function () { tandaiTeks(dateEl, 'date'); });

    // Foto ditandai dengan klik (bukan drag) saat mode pin aktif; klik ulang
    // pada foto yang sama membatalkan pilihan. Viewer besar meneruskan klik ke
    // foto yang sedang ditampilkannya agar tanda tidak menempel di viewer.
    function toggleImageMark(key) {
        if (!pinActive || !imageRoots[key]) return;
        if (pending && pending.imageKey === key) {
            clearPending();
            return;
        }
        clearPending();
        addImageMark(key, 'pending', true, null);
        pending = { target: key === 'video' ? 'video' : 'image', imageKey: key, marks: [] };
        redupkanHint();
    }

    galleryItems.forEach(function (btn) {
        btn.addEventListener('click', function () {
            toggleImageMark(btn.getAttribute('data-image-key'));
        });
    });
    var galleryTrack = document.querySelector('.article-gallery-track');
    if (galleryTrack) galleryTrack.addEventListener('click', function () { refreshImageVisuals(); });
    if (viewerImg) viewerImg.addEventListener('click', function () {
        toggleImageMark(currentViewerKey() || 'andalan');
    });

    if (mainVideo) mainVideo.addEventListener('click', function (event) {
        if (!pinActive) return;
        event.preventDefault();
        mainVideo.pause();
        toggleImageMark('video');
    });

    function selesaiRevisi(note, btn, li) {
        if (note.resolved || note.mark_active || btn.disabled) return;
        btn.disabled = true;

        fetch(storeUrl + '/notes/' + note.id + '/selesai', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(function (res) {
            if (!res.ok) throw new Error('Gagal menyimpan status selesai.');
            return res.json();
        }).then(function () {
            note.resolved = true;
            btn.classList.add('terpasang');
            btn.title = 'Revisi sudah dikonfirmasi selesai';
            var header = li.querySelector('.catatan-bubble-header');
            if (header && !header.querySelector('.catatan-avatar-badge')) {
                header.insertBefore(badgeSelesai(), header.firstChild);
            }
        }).catch(function () {
            btn.disabled = false;
            btn.classList.add('gagal');
            btn.innerHTML = 'Gagal, coba lagi <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>';
            setTimeout(function () {
                btn.classList.remove('gagal');
                btn.innerHTML = 'Selesai <i class="fa-solid fa-check" aria-hidden="true"></i>';
            }, 2500);
        });
    }

    // ---- modal hapus & edit catatan ----
    function getCsrfToken() {
        return csrfToken || (composer && composer.querySelector('input[name="_token"]')?.value) || '';
    }

    var hapusModal = null;
    var hapusTarget = null;
    function ensureHapusModal() {
        if (hapusModal) return hapusModal;
        var backdrop = document.createElement('div');
        backdrop.className = 'catatan-modal-backdrop';
        backdrop.hidden = true;
        backdrop.setAttribute('role', 'dialog');
        backdrop.setAttribute('aria-modal', 'true');
        backdrop.setAttribute('aria-labelledby', 'catatanHapusModalTitle');
        backdrop.innerHTML =
            '<div class="admin-modal-card admin-modal-card-sm">' +
                '<div class="admin-modal-header border-0 pb-0">' +
                    '<h3 class="admin-modal-title text-danger" id="catatanHapusModalTitle">' +
                        '<i class="fa-solid fa-triangle-exclamation me-2" aria-hidden="true"></i> Hapus Catatan' +
                    '</h3>' +
                    '<button type="button" class="admin-modal-close-btn" data-catatan-close aria-label="Tutup">&times;</button>' +
                '</div>' +
                '<div class="admin-modal-body py-3">' +
                    '<p class="text-secondary mb-0">Apakah Anda yakin ingin menghapus catatan ini?</p>' +
                    '<p class="catatan-modal-error" hidden></p>' +
                '</div>' +
                '<div class="admin-modal-footer">' +
                    '<button type="button" class="admin-modal-btn btn-secondary" data-catatan-batal>Batal</button>' +
                    '<button type="button" class="admin-modal-btn btn-primary-red" data-catatan-ya>Ya</button>' +
                '</div>' +
            '</div>';
        document.body.appendChild(backdrop);

        var closeBtn = backdrop.querySelector('[data-catatan-close]');
        var batalBtn = backdrop.querySelector('[data-catatan-batal]');
        var yaBtn = backdrop.querySelector('[data-catatan-ya]');
        var errEl = backdrop.querySelector('.catatan-modal-error');

        function tutup() {
            if (yaBtn.disabled) return;
            backdrop.hidden = true;
            hapusTarget = null;
            errEl.hidden = true;
        }

        if (closeBtn) closeBtn.addEventListener('click', tutup);
        batalBtn.addEventListener('click', tutup);
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) tutup();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !backdrop.hidden) tutup();
        });

        yaBtn.addEventListener('click', function () {
            if (!hapusTarget || yaBtn.disabled) return;
            var current = hapusTarget;
            yaBtn.disabled = true;
            batalBtn.disabled = true;
            errEl.hidden = true;

            fetch(storeUrl + '/notes/' + current.noteId, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(function (res) {
                if (!res.ok) throw new Error('Chat gagal dihapus.');
                return res.json();
            }).then(function () {
                unwrapMarks(current.noteId);
                current.li.remove();
                notes = notes.filter(function (n) { return String(n.id) !== String(current.noteId); });
                refreshCount();
                yaBtn.disabled = false;
                batalBtn.disabled = false;
                backdrop.hidden = true;
                hapusTarget = null;
            }).catch(function (err) {
                yaBtn.disabled = false;
                batalBtn.disabled = false;
                errEl.textContent = err.message || 'Chat gagal dihapus.';
                errEl.hidden = false;
            });
        });

        hapusModal = { backdrop: backdrop, errEl: errEl, batalBtn: batalBtn };
        return hapusModal;
    }

    function konfirmasiHapusChat(noteId, li, btn) {
        var modal = ensureHapusModal();
        hapusTarget = { noteId: noteId, li: li, btn: btn };
        modal.errEl.hidden = true;
        modal.backdrop.hidden = false;
        modal.batalBtn.focus();
    }

    var editModal = null;
    var editTarget = null;
    function ensureEditModal() {
        if (editModal) return editModal;
        var backdrop = document.createElement('div');
        backdrop.className = 'catatan-modal-backdrop';
        backdrop.hidden = true;
        backdrop.setAttribute('role', 'dialog');
        backdrop.setAttribute('aria-modal', 'true');
        backdrop.setAttribute('aria-labelledby', 'catatanEditModalTitle');
        backdrop.innerHTML =
            '<form class="catatan-modal">' +
                '<div class="catatan-modal-head">' +
                    '<span class="catatan-modal-icon catatan-modal-icon-edit"><i class="fa-solid fa-pen" aria-hidden="true"></i></span>' +
                    '<h3 class="catatan-modal-title" id="catatanEditModalTitle">Edit Catatan</h3>' +
                '</div>' +
                '<textarea class="catatan-modal-textarea" maxlength="2000" placeholder="Tulis catatan revisi..."></textarea>' +
                '<p class="catatan-modal-error" hidden></p>' +
                '<div class="catatan-modal-actions">' +
                    '<button type="button" class="catatan-modal-btn catatan-modal-btn-cancel" data-catatan-edit-batal>Batal</button>' +
                    '<button type="submit" class="catatan-modal-btn catatan-modal-btn-primary" data-catatan-edit-simpan>Simpan</button>' +
                '</div>' +
            '</form>';
        document.body.appendChild(backdrop);

        var form = backdrop.querySelector('form');
        var textarea = backdrop.querySelector('.catatan-modal-textarea');
        var errEl = backdrop.querySelector('.catatan-modal-error');
        var batalBtn = backdrop.querySelector('[data-catatan-edit-batal]');
        var simpanBtn = backdrop.querySelector('[data-catatan-edit-simpan]');

        function tutup() {
            if (simpanBtn.disabled) return;
            backdrop.hidden = true;
            editTarget = null;
            errEl.hidden = true;
        }

        batalBtn.addEventListener('click', tutup);
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) tutup();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !backdrop.hidden) tutup();
        });
        textarea.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                e.preventDefault();
                form.requestSubmit();
            }
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!editTarget || simpanBtn.disabled) return;
            var bodyText = textarea.value.trim();
            if (!bodyText) {
                errEl.textContent = 'Catatan tidak boleh kosong.';
                errEl.hidden = false;
                textarea.focus();
                return;
            }
            var current = editTarget;
            simpanBtn.disabled = true;
            batalBtn.disabled = true;
            errEl.hidden = true;

            fetch(storeUrl + '/notes/' + current.note.id, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ body: bodyText })
            }).then(function (res) {
                if (!res.ok) throw new Error('Catatan gagal diperbarui.');
                return res.json();
            }).then(function (data) {
                var updatedBody = (data && data.body) ? data.body : bodyText;
                current.note.body = updatedBody;
                current.textEl.textContent = updatedBody;
                if (current.li) current.li.classList.remove('aksi-terbuka');
                simpanBtn.disabled = false;
                batalBtn.disabled = false;
                backdrop.hidden = true;
                editTarget = null;
            }).catch(function (err) {
                simpanBtn.disabled = false;
                batalBtn.disabled = false;
                errEl.textContent = err.message || 'Catatan gagal diperbarui.';
                errEl.hidden = false;
            });
        });

        editModal = { backdrop: backdrop, textarea: textarea, errEl: errEl };
        return editModal;
    }

    function bukaModalEdit(note, textEl, li) {
        var modal = ensureEditModal();
        editTarget = { note: note, textEl: textEl, li: li };
        modal.textarea.value = note.body || '';
        modal.errEl.hidden = true;
        modal.backdrop.hidden = false;
        modal.textarea.focus();
        modal.textarea.setSelectionRange(modal.textarea.value.length, modal.textarea.value.length);
    }

    // ---- kirim catatan ----
    function showError(msg) {
        if (!errorEl) return;
        errorEl.textContent = msg;
        errorEl.hidden = false;
    }

    if (composer) composer.addEventListener('submit', function (e) {
        e.preventDefault();
        var bodyText = input.value.trim();
        if (!bodyText) { showError('Tulis pesan terlebih dahulu.'); return; }
        if (errorEl) errorEl.hidden = true;
        sendBtn.disabled = true;

        var payload = { body: bodyText };
        if (pending) {
            payload.mark_target = pending.target;
            if (!pending.imageKey) {
                payload.quote = pending.quote;
                payload.mark_start = pending.start;
                payload.mark_end = pending.end;
            } else {
                payload.mark_image = pending.imageKey;
            }
        }

        fetch(storeUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': composer.querySelector('input[name="_token"]').value,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload)
        }).then(function (res) {
            if (!res.ok) {
                return res.json().catch(function () { return null; }).then(function (d) {
                    throw new Error((d && d.message) || 'Catatan gagal dikirim.');
                });
            }
            return res.json();
        }).then(function (data) {
            var note = data.note;
            if (pending) {
                if (pending.imageKey) {
                    convertImagePending(pending.imageKey, note.id, note.author_label);
                } else {
                    pending.marks.forEach(function (m) {
                        m.classList.remove('catatan-mark-pending');
                        m.setAttribute('data-note-id', note.id);
                    });
                    if (pending.marks.length) addAnchor(note.id, 'Ditandai oleh ' + note.author_label, pending.marks[0]);
                }
                pending = null;
            }
            notes.push(note);
            list.appendChild(bubbleEl(note));
            refreshCount();
            input.value = '';
            scrollBody.scrollTop = scrollBody.scrollHeight;
        }).catch(function (err) {
            showError(err.message || 'Catatan gagal dikirim.');
        }).finally(function () {
            sendBtn.disabled = false;
        });
    });

    renderAll();
    notes.forEach(function (n) { applyMark(n, false); });
})();

/* ==========================================================================
   PENGATURAN MENU — builder susunan navbar beranda.
   Dua scrollpad (kotak menu di kiri, "Menu yang tersedia" di kanan) berjalan
   berdampingan, pil diseret antar kotak, dan susunan hasilnya dikirim sekaligus
   saat tombol Simpan ditekan.
   ========================================================================== */
document.addEventListener('DOMContentLoaded', function () {
    const formBuilder = document.getElementById('menuBuilderForm');
    if (!formBuilder) return;

    // Scrollpad tanpa id: setiap .menu-builder-scrollpad berpasangan dengan
    // viewport di dalam .admin-table-layout-wrapper yang sama.
    const segarkanScrollpad = [];

    document.querySelectorAll('.menu-builder-scrollpad').forEach(function (scrollpad) {
        const wrapper = scrollpad.closest('.admin-table-layout-wrapper');
        const viewport = wrapper && wrapper.querySelector('.admin-table-scroll-viewport');
        const track = scrollpad.querySelector('.scrollpad-track');
        const thumb = scrollpad.querySelector('.scrollpad-thumb');

        if (!viewport || !track || !thumb) return;

        function updateThumb() {
            const scrollHeight = viewport.scrollHeight;
            const clientHeight = viewport.clientHeight;
            const trackHeight = track.clientHeight;

            if (trackHeight <= 0) return;

            if (scrollHeight <= clientHeight) {
                thumb.style.height = (trackHeight - 4) + 'px';
                thumb.style.top = '2px';
                return;
            }

            const thumbHeight = Math.min(trackHeight, Math.max(30, Math.floor((clientHeight / scrollHeight) * trackHeight)));
            const maxThumbTop = Math.max(0, trackHeight - thumbHeight);
            const thumbTop = Math.min(maxThumbTop, Math.max(0, (viewport.scrollTop / (scrollHeight - clientHeight)) * maxThumbTop));

            thumb.style.height = thumbHeight + 'px';
            thumb.style.top = thumbTop + 'px';
        }

        viewport.addEventListener('scroll', updateThumb);
        window.addEventListener('resize', updateThumb);

        const atas = scrollpad.querySelector('.scrollpad-arrow-up');
        const bawah = scrollpad.querySelector('.scrollpad-arrow-down');

        if (atas) {
            atas.addEventListener('click', function () {
                viewport.scrollBy({ top: -80, behavior: 'smooth' });
            });
        }

        if (bawah) {
            bawah.addEventListener('click', function () {
                viewport.scrollBy({ top: 80, behavior: 'smooth' });
            });
        }

        track.addEventListener('click', function (e) {
            if (e.target === thumb || !track.clientHeight) return;
            const rasio = (e.clientY - track.getBoundingClientRect().top) / track.clientHeight;
            viewport.scrollTop = Math.max(0, Math.min(1, rasio)) * (viewport.scrollHeight - viewport.clientHeight);
        });

        let sedangMenarik = false;
        let mulaiY = 0;
        let mulaiScroll = 0;

        thumb.addEventListener('mousedown', function (e) {
            sedangMenarik = true;
            mulaiY = e.clientY;
            mulaiScroll = viewport.scrollTop;
            document.body.style.userSelect = 'none';
        });

        window.addEventListener('mousemove', function (e) {
            if (!sedangMenarik) return;

            const jarakTrack = track.clientHeight - thumb.clientHeight;
            if (jarakTrack <= 0) return;

            const rasio = (e.clientY - mulaiY) / jarakTrack;
            viewport.scrollTop = mulaiScroll + rasio * (viewport.scrollHeight - viewport.clientHeight);
        });

        window.addEventListener('mouseup', function () {
            if (!sedangMenarik) return;
            sedangMenarik = false;
            document.body.style.userSelect = '';
        });

        segarkanScrollpad.push(updateThumb);
    });

    function segarkanSemua() {
        segarkanScrollpad.forEach(function (hitung) { hitung(); });
    }

    // Seret-lepas pil --------------------------------------------------------
    const semuaKotak = Array.from(formBuilder.querySelectorAll('.menu-drop-box'));
    const kotakPool = formBuilder.querySelector('.menu-drop-box--pool');
    const inputJumlah = document.getElementById('menuPoolJumlah');

    let pilYangDiseret = null;

    function itemLangsung(kotak) {
        return Array.from(kotak.children).filter(function (el) {
            return el.classList.contains('menu-item') && !el.classList.contains('is-dragging');
        });
    }

    function kotakInduk(kotak) {
        return kotak.parentElement ? kotak.parentElement.closest('.menu-drop-box') : null;
    }

    function bolehMasuk(kotak, item) {
        // Kotak anak hanya menerima pil biasa, dan bukan grup itu sendiri:
        // navbar beranda hanya punya dua tingkat.
        if (kotak.dataset.anak) {
            return !item.hasAttribute('data-grup') && kotak.dataset.anak !== item.dataset.id;
        }

        return true;
    }

    function posisiSisip(kotak, x, y) {
        let terdekat = null;
        let jarak = Infinity;
        let sebelum = true;

        itemLangsung(kotak).forEach(function (item) {
            const batas = item.getBoundingClientRect();
            const tengahX = batas.left + batas.width / 2;
            const tengahY = batas.top + batas.height / 2;
            const jarakItem = Math.hypot(tengahX - x, tengahY - y);

            if (jarakItem < jarak) {
                jarak = jarakItem;
                terdekat = item;
                sebelum = x < tengahX;
            }
        });

        return { terdekat: terdekat, sebelum: sebelum };
    }

    function perbaruiJumlah() {
        if (inputJumlah && kotakPool) inputJumlah.textContent = itemLangsung(kotakPool).length;
    }

    formBuilder.querySelectorAll('.menu-pill').forEach(function (pil) {
        pil.addEventListener('dragstart', function (e) {
            pilYangDiseret = pil.closest('.menu-item');
            pilYangDiseret.classList.add('is-dragging');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', pilYangDiseret.dataset.id);
        });

        pil.addEventListener('dragend', function (e) {
            // drop() sudah mengosongkan pilYangDiseret, jadi sumbernya diambil dari acaranya.
            // Tanpa itu kelas is-dragging tertinggal dan pil selamanya tidak ikut terkirim.
            const sumber = e.target.closest('.menu-item') || pilYangDiseret;

            if (sumber) sumber.classList.remove('is-dragging');
            pilYangDiseret = null;
            semuaKotak.forEach(function (kotak) { kotak.classList.remove('is-target'); });
            perbaruiJumlah();
            segarkanSemua();
        });
    });

    semuaKotak.forEach(function (kotak) {
        // Kotak anak berada di dalam kotak induknya, jadi acaranya ikut membubung ke atas.
        // Hanya kotak terdekat dengan kursor yang menentukan; tanpa ini, grup yang dilepas di
        // atas kotak anak diam-diam mendarat di menu induknya.
        kotak.addEventListener('dragover', function (e) {
            const induk = kotakInduk(kotak);
            const boleh = !!pilYangDiseret && bolehMasuk(kotak, pilYangDiseret);

            e.stopPropagation();

            if (induk) induk.classList.remove('is-target');

            if (!boleh) {
                kotak.classList.remove('is-target');
                return;
            }

            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            kotak.classList.add('is-target');
        });

        kotak.addEventListener('dragleave', function (e) {
            e.stopPropagation();
            kotak.classList.remove('is-target');
        });

        kotak.addEventListener('drop', function (e) {
            e.stopPropagation();

            if (!pilYangDiseret || !bolehMasuk(kotak, pilYangDiseret)) return;

            e.preventDefault();
            kotak.classList.remove('is-target');

            // Grup yang kembali ke sidebar dilepas anaknya lebih dulu, supaya tidak
            // ada pil yang tersembunyi di dalam grup yang sedang tidak dipakai.
            if (kotak === kotakPool && pilYangDiseret.hasAttribute('data-grup')) {
                const kotakAnak = pilYangDiseret.querySelector('.menu-drop-box--anak');

                if (kotakAnak) {
                    itemLangsung(kotakAnak).forEach(function (anak) {
                        kotakPool.appendChild(anak);
                    });
                }
            }

            const sisip = posisiSisip(kotak, e.clientX, e.clientY);

            if (sisip.terdekat) {
                kotak.insertBefore(pilYangDiseret, sisip.sebelum ? sisip.terdekat : sisip.terdekat.nextSibling);
            } else {
                kotak.appendChild(pilYangDiseret);
            }

            pilYangDiseret = null;
        });
    });

    // Susunan seluruh kotak dikirim sekali, sebagai JSON.
    const inputStruktur = document.getElementById('menuStruktur');

    formBuilder.addEventListener('submit', function () {
        const susunan = [];

        semuaKotak.forEach(function (kotak) {
            // Hanya kotak tingkat atas. Kotak anak tidak punya menu sendiri — pil di dalamnya
            // sudah ikut terkirim lewat grup induknya, jadi mengirimnya lagi membuat satu pil
            // menempati dua tempat dan simpanan seluruh navbar ditolak server.
            if (kotak === kotakPool || kotak.dataset.anak) return;

            itemLangsung(kotak).forEach(function (item) {
                const kotakAnak = item.querySelector('.menu-drop-box--anak');
                const anak = kotakAnak
                    ? itemLangsung(kotakAnak).map(function (baris) { return Number(baris.dataset.id); })
                    : [];

                susunan.push({ menu: kotak.dataset.menu, id: Number(item.dataset.id), anak: anak });
            });
        });

        if (inputStruktur) inputStruktur.value = JSON.stringify(susunan);
    });

    perbaruiJumlah();
    setTimeout(segarkanSemua, 50);
});

// ==========================================================================
// GLOBAL SCROLLPAD & STATE SYNC UNTUK SEMUA MODAL PUSTAKA MEDIA (CARD WRAPPER)
// ==========================================================================
window.initMediaCardScrollpads = function () {
    const cards = document.querySelectorAll('.media-gallery-card, .media-sidebar-card');
    cards.forEach(function (card) {
        if (card.dataset.mediaScrollpadInit === 'true') return;

        const viewport = card.querySelector('.media-gallery-scroll, .media-sidebar-panel');
        const scrollpad = card.querySelector('.media-gallery-scrollpad, .media-sidebar-scrollpad');
        if (!viewport || !scrollpad) return;

        const track = scrollpad.querySelector('.scrollpad-track');
        const thumb = scrollpad.querySelector('.scrollpad-thumb');
        const upBtn = scrollpad.querySelector('.scrollpad-arrow-up');
        const downBtn = scrollpad.querySelector('.scrollpad-arrow-down');
        if (!track || !thumb) return;

        card.dataset.mediaScrollpadInit = 'true';

        const modalCard = card.closest('.admin-modal-card');
        const isSidebar = card.classList.contains('media-sidebar-card');

        function syncLoadingAndSelection() {
            if (modalCard) {
                const hasSkeleton = Boolean(modalCard.querySelector('.media-thumb-skeleton'));
                if (hasSkeleton) {
                    modalCard.classList.add('is-loading-media');
                } else {
                    modalCard.classList.remove('is-loading-media');
                }
            }

            if (isSidebar) {
                const previewImg = viewport.querySelector('.media-preview-img');
                const previewVid = viewport.querySelector('.media-preview-video');
                const previewDoc = viewport.querySelector('.media-doc-preview-card');
                const hasImg = previewImg && previewImg.style.display !== 'none' && previewImg.getAttribute('src');
                const hasVid = previewVid && previewVid.style.display !== 'none' && previewVid.getAttribute('src');
                const hasDoc = previewDoc && previewDoc.style.display !== 'none';
                if (hasImg || hasVid || hasDoc) {
                    viewport.classList.add('has-selection');
                    viewport.style.overflowY = '';
                } else {
                    viewport.classList.remove('has-selection');
                    viewport.style.overflowY = '';
                }
            }
        }

        function updateThumb() {
            syncLoadingAndSelection();
            const scrollHeight = viewport.scrollHeight;
            const clientHeight = viewport.clientHeight;
            const scrollTop = viewport.scrollTop;
            const trackHeight = track.clientHeight;

            if (trackHeight <= 0) return;

            if (scrollHeight <= clientHeight + 1) {
                thumb.style.height = Math.max(28, trackHeight - 4) + 'px';
                thumb.style.top = '2px';
                return;
            }

            const thumbHeight = Math.max(28, Math.floor((clientHeight / scrollHeight) * trackHeight));
            const maxScrollTop = scrollHeight - clientHeight;
            const maxThumbTop = trackHeight - thumbHeight;
            const thumbTop = Math.min(maxThumbTop, Math.max(0, (scrollTop / maxScrollTop) * maxThumbTop));

            thumb.style.height = thumbHeight + 'px';
            thumb.style.top = thumbTop + 'px';
        }

        viewport.addEventListener('scroll', updateThumb);

        if (upBtn) {
            upBtn.addEventListener('click', function (e) {
                e.preventDefault();
                viewport.scrollBy({ top: -60, behavior: 'smooth' });
            });
        }

        if (downBtn) {
            downBtn.addEventListener('click', function (e) {
                e.preventDefault();
                viewport.scrollBy({ top: 60, behavior: 'smooth' });
            });
        }

        track.addEventListener('click', function (e) {
            if (e.target === thumb) return;
            const rect = track.getBoundingClientRect();
            const clickY = e.clientY - rect.top;
            const ratio = clickY / track.clientHeight;
            viewport.scrollTop = ratio * (viewport.scrollHeight - viewport.clientHeight);
        });

        let isDragging = false;
        let startY = 0;
        let startScrollTop = 0;

        thumb.addEventListener('mousedown', function (e) {
            e.preventDefault();
            isDragging = true;
            startY = e.clientY;
            startScrollTop = viewport.scrollTop;
            document.body.style.userSelect = 'none';
        });

        window.addEventListener('mousemove', function (e) {
            if (!isDragging) return;
            const deltaY = e.clientY - startY;
            const scrollableTrack = track.clientHeight - thumb.clientHeight;
            if (scrollableTrack <= 0) return;
            const scrollDelta = (deltaY / scrollableTrack) * (viewport.scrollHeight - viewport.clientHeight);
            viewport.scrollTop = startScrollTop + scrollDelta;
        });

        window.addEventListener('mouseup', function () {
            if (isDragging) {
                isDragging = false;
                document.body.style.userSelect = '';
            }
        });

        const observer = new MutationObserver(function () {
            setTimeout(updateThumb, 30);
        });
        observer.observe(viewport, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['style', 'class', 'src']
        });

        if (modalCard) {
            const modalParent = modalCard.closest('.beranda-modal-backdrop, .author-modal-backdrop, [id*="Modal"], [id*="modal"]');
            if (modalParent) {
                const modalObserver = new MutationObserver(function () {
                    setTimeout(updateThumb, 50);
                });
                modalObserver.observe(modalParent, { attributes: true, attributeFilter: ['style', 'class'] });
            }
        }

        window.addEventListener('resize', updateThumb);
        setTimeout(updateThumb, 50);
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', window.initMediaCardScrollpads);
} else {
    window.initMediaCardScrollpads();
}

// ==========================================================================
// MODAL PICKER TANGGAL & WAKTU KUSTOM (MENIMPA MODAL YANG SUDAH ADA)
// ==========================================================================
(function () {
    const NAMA_BULAN = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    let datePickerState = {
        viewYear: 2026,
        viewMonth: 1,
        selectedYear: 2026,
        selectedMonth: 1,
        selectedDay: 1,
        onConfirm: null,
        initialized: false,
    };

    function initDatePickerModal() {
        if (datePickerState.initialized) return true;
        const modal = document.getElementById('modalCustomDatePicker');
        if (!modal) return false;
        datePickerState.initialized = true;

        const prevBtn = document.getElementById('dtpPrevMonth');
        const nextBtn = document.getElementById('dtpNextMonth');
        const dayHeaderBtn = document.getElementById('dtpDayHeaderBtn');
        const monthBtn = document.getElementById('dtpMonthBtn');
        const yearBtn = document.getElementById('dtpYearBtn');
        const calView = document.getElementById('dtpCalendarView');
        const monthView = document.getElementById('dtpMonthView');
        const yearView = document.getElementById('dtpYearView');
        const confirmBtn = document.getElementById('dtpConfirmBtn');
        const cancelBtn = document.getElementById('dtpCancelBtn');

        dayHeaderBtn?.addEventListener('click', function () {
            if (monthView) monthView.style.display = 'none';
            if (yearView) yearView.style.display = 'none';
            if (calView) calView.style.display = 'block';
            renderCalendar();
        });

        function renderYearGrid() {
            if (!yearView) return;
            const start = datePickerState.yearRangeStart;
            if (dayHeaderBtn) dayHeaderBtn.textContent = String(datePickerState.selectedDay);
            if (monthBtn) monthBtn.textContent = NAMA_BULAN[datePickerState.viewMonth - 1] || '';
            if (yearBtn) yearBtn.textContent = String(datePickerState.viewYear);

            yearView.innerHTML = '';
            for (let i = 0; i < 30; i++) {
                const yr = start + i;
                const btn = document.createElement('button');
                btn.type = 'button';
                const isSelected = yr === datePickerState.viewYear;
                btn.className = 'dtp-year-cell' + (isSelected ? ' selected' : '');
                btn.textContent = String(yr);
                btn.addEventListener('click', function () {
                    datePickerState.viewYear = yr;
                    datePickerState.selectedYear = yr;
                    const maxDay = new Date(datePickerState.viewYear, datePickerState.viewMonth, 0).getDate();
                    datePickerState.selectedDay = Math.min(datePickerState.selectedDay, maxDay);
                    yearView.style.display = 'none';
                    calView.style.display = 'block';
                    renderCalendar();
                });
                yearView.appendChild(btn);
            }
        }

        function shiftYearRange(deltaPages) {
            const nextStart = datePickerState.yearRangeStart + deltaPages * 30;
            datePickerState.yearRangeStart = Math.min(2084, Math.max(1904, nextStart));
            renderYearGrid();
        }

        let lastYearWheelTime = 0;
        yearView?.addEventListener('wheel', function (e) {
            if (yearView.style.display === 'none') return;
            e.preventDefault();
            const now = Date.now();
            if (now - lastYearWheelTime < 220) return;
            if (Math.abs(e.deltaY) < 4) return;
            lastYearWheelTime = now;
            shiftYearRange(e.deltaY > 0 ? 1 : -1);
        }, { passive: false });

        let yearTouchStartY = null;
        yearView?.addEventListener('touchstart', function (e) {
            if (e.touches && e.touches.length === 1) {
                yearTouchStartY = e.touches[0].clientY;
            }
        }, { passive: true });

        yearView?.addEventListener('touchend', function (e) {
            if (yearTouchStartY === null || !e.changedTouches || e.changedTouches.length === 0) return;
            const diffY = yearTouchStartY - e.changedTouches[0].clientY;
            yearTouchStartY = null;
            if (Math.abs(diffY) > 25) {
                shiftYearRange(diffY > 0 ? 1 : -1);
            }
        }, { passive: true });

        prevBtn?.addEventListener('click', function () {
            if (yearView && yearView.style.display !== 'none') {
                shiftYearRange(-1);
                return;
            }
            datePickerState.viewMonth--;
            if (datePickerState.viewMonth < 1) {
                datePickerState.viewMonth = 12;
                datePickerState.viewYear = Math.max(1900, datePickerState.viewYear - 1);
            }
            datePickerState.selectedMonth = datePickerState.viewMonth;
            datePickerState.selectedYear = datePickerState.viewYear;
            const maxDay = new Date(datePickerState.viewYear, datePickerState.viewMonth, 0).getDate();
            datePickerState.selectedDay = Math.min(datePickerState.selectedDay, maxDay);
            renderCalendar();
        });

        nextBtn?.addEventListener('click', function () {
            if (yearView && yearView.style.display !== 'none') {
                shiftYearRange(1);
                return;
            }
            datePickerState.viewMonth++;
            if (datePickerState.viewMonth > 12) {
                datePickerState.viewMonth = 1;
                datePickerState.viewYear = Math.min(2100, datePickerState.viewYear + 1);
            }
            datePickerState.selectedMonth = datePickerState.viewMonth;
            datePickerState.selectedYear = datePickerState.viewYear;
            const maxDay = new Date(datePickerState.viewYear, datePickerState.viewMonth, 0).getDate();
            datePickerState.selectedDay = Math.min(datePickerState.selectedDay, maxDay);
            renderCalendar();
        });

        let isAdjustingMonthScroll = false;

        monthBtn?.addEventListener('click', function () {
            const isMonthOpen = monthView.style.display !== 'none';
            if (isMonthOpen) {
                monthView.style.display = 'none';
                calView.style.display = 'block';
                renderCalendar();
            } else {
                calView.style.display = 'none';
                if (yearView) yearView.style.display = 'none';
                monthView.style.display = 'flex';
                if (dayHeaderBtn) dayHeaderBtn.textContent = String(datePickerState.selectedDay);
                if (monthBtn) monthBtn.textContent = NAMA_BULAN[datePickerState.viewMonth - 1] || '';
                if (yearBtn) yearBtn.textContent = String(datePickerState.viewYear);
                const opts = monthView.querySelectorAll('.dtp-month-option');
                opts.forEach(function (opt) {
                    const m = Number(opt.dataset.month);
                    opt.classList.toggle('active', m === datePickerState.viewMonth);
                });
                const middleOpt = opts[12 + (datePickerState.viewMonth - 1)];
                if (middleOpt) {
                    isAdjustingMonthScroll = true;
                    monthView.scrollTop =
                        middleOpt.offsetTop - monthView.clientHeight / 2 + middleOpt.offsetHeight / 2;
                    isAdjustingMonthScroll = false;
                }
            }
        });

        monthView?.addEventListener('scroll', function () {
            if (isAdjustingMonthScroll) return;
            const singleSetHeight = monthView.scrollHeight / 3;
            if (singleSetHeight > 0) {
                if (monthView.scrollTop < singleSetHeight * 0.45) {
                    isAdjustingMonthScroll = true;
                    monthView.scrollTop += singleSetHeight;
                    isAdjustingMonthScroll = false;
                } else if (monthView.scrollTop > singleSetHeight * 1.65) {
                    isAdjustingMonthScroll = true;
                    monthView.scrollTop -= singleSetHeight;
                    isAdjustingMonthScroll = false;
                }
            }
        });

        monthView?.querySelectorAll('.dtp-month-option').forEach(function (opt) {
            opt.addEventListener('click', function () {
                datePickerState.viewMonth = Number(this.dataset.month);
                datePickerState.selectedMonth = datePickerState.viewMonth;
                const maxDay = new Date(datePickerState.viewYear, datePickerState.viewMonth, 0).getDate();
                datePickerState.selectedDay = Math.min(datePickerState.selectedDay, maxDay);
                monthView.style.display = 'none';
                calView.style.display = 'block';
                renderCalendar();
            });
        });

        yearBtn?.addEventListener('click', function () {
            const isYearOpen = yearView && yearView.style.display !== 'none';
            if (isYearOpen) {
                yearView.style.display = 'none';
                calView.style.display = 'block';
                renderCalendar();
            } else {
                calView.style.display = 'none';
                if (monthView) monthView.style.display = 'none';
                if (yearView) {
                    datePickerState.yearRangeStart = 2024 + Math.floor((datePickerState.viewYear - 2024) / 30) * 30;
                    yearView.style.display = 'grid';
                    renderYearGrid();
                }
            }
        });

        confirmBtn?.addEventListener('click', function () {
            const maxDay = new Date(datePickerState.selectedYear, datePickerState.selectedMonth, 0).getDate();
            const safeDay = Math.min(datePickerState.selectedDay, maxDay);
            modal.style.display = 'none';
            if (typeof datePickerState.onConfirm === 'function') {
                datePickerState.onConfirm({
                    year: datePickerState.selectedYear,
                    month: datePickerState.selectedMonth,
                    day: safeDay,
                    monthName: NAMA_BULAN[datePickerState.selectedMonth - 1] || '',
                });
            }
        });

        function closeDatePicker() {
            modal.style.display = 'none';
        }

        cancelBtn?.addEventListener('click', closeDatePicker);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeDatePicker();
        });

        return true;
    }

    function renderCalendar() {
        const dayHeaderBtn = document.getElementById('dtpDayHeaderBtn');
        const monthBtn = document.getElementById('dtpMonthBtn');
        const yearBtn = document.getElementById('dtpYearBtn');
        const daysGrid = document.getElementById('dtpDaysGrid');
        if (!daysGrid) return;

        if (dayHeaderBtn) dayHeaderBtn.textContent = String(datePickerState.selectedDay);
        if (monthBtn) monthBtn.textContent = NAMA_BULAN[datePickerState.viewMonth - 1] || '';
        if (yearBtn) yearBtn.textContent = String(datePickerState.viewYear);

        const y = datePickerState.viewYear;
        const m = datePickerState.viewMonth;
        const firstDayOfWeek = new Date(y, m - 1, 1).getDay();
        const daysInMonth = new Date(y, m, 0).getDate();
        const daysInPrevMonth = new Date(y, m - 1, 0).getDate();

        daysGrid.innerHTML = '';

        // Hari bulan sebelumnya
        for (let i = firstDayOfWeek - 1; i >= 0; i--) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'dtp-day-btn is-outside';
            btn.textContent = String(daysInPrevMonth - i).padStart(2, '0');
            btn.disabled = true;
            daysGrid.appendChild(btn);
        }

        // Hari bulan aktif
        for (let d = 1; d <= daysInMonth; d++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            const isSelected =
                datePickerState.selectedYear === y &&
                datePickerState.selectedMonth === m &&
                datePickerState.selectedDay === d;
            btn.className = 'dtp-day-btn' + (isSelected ? ' selected' : '');
            btn.textContent = String(d).padStart(2, '0');
            btn.addEventListener('click', function () {
                datePickerState.selectedYear = y;
                datePickerState.selectedMonth = m;
                datePickerState.selectedDay = d;
                renderCalendar();
            });
            daysGrid.appendChild(btn);
        }

        // Sisa kotak hingga kelipatan 7
        const totalCells = firstDayOfWeek + daysInMonth;
        const remaining = (7 - (totalCells % 7)) % 7;
        for (let d = 1; d <= remaining; d++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'dtp-day-btn is-outside';
            btn.textContent = String(d).padStart(2, '0');
            btn.disabled = true;
            daysGrid.appendChild(btn);
        }
    }

    window.openCustomDatePicker = function (options = {}) {
        if (!initDatePickerModal()) return;
        const modal = document.getElementById('modalCustomDatePicker');
        const titleEl = document.getElementById('datePickerModalTitle');
        const dayHeaderBtn = document.getElementById('dtpDayHeaderBtn');
        const monthBtn = document.getElementById('dtpMonthBtn');
        const calView = document.getElementById('dtpCalendarView');
        const monthView = document.getElementById('dtpMonthView');
        const yearView = document.getElementById('dtpYearView');
        const yearBtn = document.getElementById('dtpYearBtn');

        const now = new Date();
        const year = Number(options.year) || now.getFullYear();
        const month = Number(options.month) || (now.getMonth() + 1);
        const day = Number(options.day) || now.getDate();

        datePickerState.viewYear = Math.min(2100, Math.max(1900, year));
        datePickerState.viewMonth = Math.min(12, Math.max(1, month));
        datePickerState.selectedYear = datePickerState.viewYear;
        datePickerState.selectedMonth = datePickerState.viewMonth;
        datePickerState.selectedDay = Math.min(31, Math.max(1, day));
        datePickerState.onConfirm = options.onConfirm || null;

        if (titleEl) titleEl.textContent = options.title || 'Pilih Tanggal';
        if (dayHeaderBtn) dayHeaderBtn.textContent = String(datePickerState.selectedDay);
        if (monthBtn) monthBtn.textContent = NAMA_BULAN[datePickerState.viewMonth - 1] || '';
        if (yearBtn) yearBtn.textContent = String(datePickerState.viewYear);
        if (calView) calView.style.display = 'block';
        if (monthView) monthView.style.display = 'none';
        if (yearView) yearView.style.display = 'none';
        if (yearBtn) yearBtn.style.display = 'inline-block';

        renderCalendar();
        modal.style.display = 'flex';
    };

    // ===== TIME PICKER (ANALOG CLOCK) =====
    let timePickerInitialized = false;
    let timePickerOnConfirm = null;

    function initTimePickerModal() {
        if (timePickerInitialized) return true;
        const modal = document.getElementById('modalCustomTimePicker');
        if (!modal) return false;
        timePickerInitialized = true;

        const ticksEl = document.getElementById('dtpClockTicks');
        if (ticksEl && ticksEl.children.length === 0) {
            for (let i = 0; i < 60; i++) {
                const tick = document.createElement('div');
                tick.className = 'dtp-clock-tick' + (i % 5 === 0 ? ' is-major' : '');
                tick.style.transform = `rotate(${i * 6}deg)`;
                ticksEl.appendChild(tick);
            }
        }

        const hourSelect = document.getElementById('dtpTimeHour');
        const minuteSelect = document.getElementById('dtpTimeMinute');
        const periodSelect = document.getElementById('dtpTimePeriod');
        const confirmBtn = document.getElementById('dtpTimeConfirmBtn');
        const cancelBtn = document.getElementById('dtpTimeCancelBtn');

        function updateClockHands() {
            const h12 = Number(hourSelect.value) % 12;
            const m = Number(minuteSelect.value);
            const hourDeg = h12 * 30 + m * 0.5;
            const minuteDeg = m * 6;
            const hourHand = document.getElementById('dtpClockHourHand');
            const minuteHand = document.getElementById('dtpClockMinuteHand');
            if (hourHand) hourHand.style.transform = `rotate(${hourDeg}deg)`;
            if (minuteHand) minuteHand.style.transform = `rotate(${minuteDeg}deg)`;
        }

        hourSelect?.addEventListener('change', updateClockHands);
        minuteSelect?.addEventListener('change', updateClockHands);
        periodSelect?.addEventListener('change', updateClockHands);

        confirmBtn?.addEventListener('click', function () {
            const h12 = Number(hourSelect.value);
            const minute = Number(minuteSelect.value);
            const period = periodSelect.value;
            let hour24 = h12 % 12;
            if (period === 'PM') hour24 += 12;

            modal.style.display = 'none';
            if (typeof timePickerOnConfirm === 'function') {
                timePickerOnConfirm({ hour24, minute });
            }
        });

        function closeTimePicker() {
            modal.style.display = 'none';
        }

        cancelBtn?.addEventListener('click', closeTimePicker);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeTimePicker();
        });

        modal._updateClockHands = updateClockHands;
        return true;
    }

    window.openCustomTimePicker = function (options = {}) {
        if (!initTimePickerModal()) return;
        const modal = document.getElementById('modalCustomTimePicker');
        const titleEl = document.getElementById('timePickerModalTitle');
        const hourSelect = document.getElementById('dtpTimeHour');
        const minuteSelect = document.getElementById('dtpTimeMinute');
        const periodSelect = document.getElementById('dtpTimePeriod');

        const now = new Date();
        const h24 = (options.hour24 !== undefined && options.hour24 !== null && options.hour24 !== '') ? Number(options.hour24) : now.getHours();
        const min = (options.minute !== undefined && options.minute !== null && options.minute !== '') ? Number(options.minute) : now.getMinutes();

        const period = h24 >= 12 ? 'PM' : 'AM';
        let h12 = h24 % 12;
        if (h12 === 0) h12 = 12;

        if (titleEl) titleEl.textContent = options.title || 'Atur Waktu Rilis';
        if (hourSelect) hourSelect.value = String(h12);
        if (minuteSelect) minuteSelect.value = String(Math.min(59, Math.max(0, min)));
        if (periodSelect) periodSelect.value = period;

        timePickerOnConfirm = options.onConfirm || null;
        if (typeof modal._updateClockHands === 'function') modal._updateClockHands();
        modal.style.display = 'flex';
    };
})();

// ==========================================================================
// AUTO-WIDTH SELECT DROPDOWN (MENYESUAIKAN PANJANG TEKS OPSI YANG TERPILIH)
// ==========================================================================
(function () {
    let measureSpan = null;

    function getMeasureSpan() {
        if (!measureSpan) {
            measureSpan = document.createElement('span');
            measureSpan.setAttribute('aria-hidden', 'true');
            measureSpan.style.cssText =
                'position:fixed;visibility:hidden;height:0;overflow:hidden;white-space:nowrap;pointer-events:none;top:-9999px;left:-9999px;';
            document.body.appendChild(measureSpan);
        }
        return measureSpan;
    }

    function autoSizeSelect(select) {
        if (!select || select.tagName !== 'SELECT') return;
        const selectedOption = select.options && select.options[select.selectedIndex];
        const rawText = selectedOption ? (selectedOption.textContent || selectedOption.innerText || '') : '';
        const text = rawText.replace(/\s+/g, ' ').trim();
        if (!text) return;

        const span = getMeasureSpan();
        const style = window.getComputedStyle(select);

        span.style.fontFamily = style.fontFamily;
        span.style.fontSize = style.fontSize;
        span.style.fontWeight = style.fontWeight;
        span.style.letterSpacing = style.letterSpacing;
        span.style.textTransform = style.textTransform;
        span.textContent = text;

        const textWidth = Math.ceil(span.getBoundingClientRect().width);
        const paddingLeft = parseFloat(style.paddingLeft) || 0;
        const paddingRight = parseFloat(style.paddingRight) || 0;
        const borderLeft = parseFloat(style.borderLeftWidth) || 0;
        const borderRight = parseFloat(style.borderRightWidth) || 0;

        // Buffer 3px agar teks proporsional dan presisi tanpa whitespace berlebih
        const totalWidth = textWidth + paddingLeft + paddingRight + borderLeft + borderRight + 3;
        select.style.width = totalWidth + 'px';
        select.style.minWidth = '0px';

        if (select.parentElement && (
            select.parentElement.classList.contains('author-select-wrapper') ||
            select.parentElement.classList.contains('admin-select-wrapper') ||
            select.parentElement.classList.contains('media-select-wrap')
        )) {
            select.parentElement.style.width = 'auto';
        }
    }

    const SELECTOR = '.author-select, .admin-select, .media-select, select[data-auto-width]';

    function updateAll() {
        document.querySelectorAll(SELECTOR).forEach(autoSizeSelect);
    }

    window.updateAutoWidthSelects = updateAll;
    window.autoSizeSelect = autoSizeSelect;

    document.addEventListener('change', function (e) {
        if (e.target && e.target.matches && e.target.matches(SELECTOR)) {
            autoSizeSelect(e.target);
        }
    });

    document.addEventListener('input', function (e) {
        if (e.target && e.target.matches && e.target.matches(SELECTOR)) {
            autoSizeSelect(e.target);
        }
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', updateAll);
    } else {
        updateAll();
    }

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(updateAll);
    }

    // Observer untuk modal / elemen baru yang dirender dinamis
    if (typeof MutationObserver !== 'undefined') {
        const observer = new MutationObserver(function (mutations) {
            let shouldUpdate = false;
            for (const m of mutations) {
                if (m.type === 'childList') {
                    for (const node of m.addedNodes) {
                        if (node.nodeType === 1) {
                            if (node.matches && node.matches(SELECTOR)) {
                                shouldUpdate = true;
                                break;
                            }
                            if (node.querySelector && node.querySelector(SELECTOR)) {
                                shouldUpdate = true;
                                break;
                            }
                        }
                    }
                }
                if (shouldUpdate) break;
            }
            if (shouldUpdate) {
                updateAll();
            }
        });
        if (document.body) {
            observer.observe(document.body, { childList: true, subtree: true });
        } else {
            document.addEventListener('DOMContentLoaded', function () {
                observer.observe(document.body, { childList: true, subtree: true });
            });
        }
    }
})();

// ==========================================================================
// AKORDEON POSTER REFORMASI BIROKRASI (BUKA / TUTUP DI PRATINJAU & PUBLIK)
// ==========================================================================
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.article-body .birokrasi-accordion-item').forEach(function (item) {
        item.classList.remove('is-open');
        const icon = item.querySelector('.birokrasi-accordion-icon i');
        if (icon) {
            icon.className = 'fa-solid fa-plus';
        }
    });
});

document.addEventListener('click', function (e) {
    const toggle = e.target && e.target.closest ? e.target.closest('.article-body .birokrasi-accordion-toggle') : null;
    if (!toggle) return;
    const item = toggle.closest('.birokrasi-accordion-item');
    if (!item) return;

    const terbuka = item.classList.toggle('is-open');
    const icon = toggle.querySelector('.birokrasi-accordion-icon i');
    if (icon) {
        icon.className = 'fa-solid fa-' + (terbuka ? 'minus' : 'plus');
    }
});

// ==========================================================================
// TEXT-TO-SPEECH BERITA (DROPDOWN PLAY/PAUSE + TIMER + ANIMASI WAVE HEADSET)
// ==========================================================================
document.addEventListener('DOMContentLoaded', function () {
    const wrap = document.getElementById('beritaTtsWrap');
    const btnTts = document.getElementById('btnBeritaTts');
    const dropdown = document.getElementById('beritaTtsDropdown');
    const btnPlayPause = document.getElementById('btnBeritaTtsPlayPause');
    const iconPlayPause = document.getElementById('iconBeritaTtsPlayPause');
    const timerEl = document.getElementById('beritaTtsTimer');
    if (!wrap || !btnTts || !dropdown || !btnPlayPause || !iconPlayPause || !timerEl) return;

    let statusAudio = 'idle'; // 'idle' | 'playing' | 'paused'
    let antreanKalimat = [];
    let indeksKalimat = 0;
    let teksKalimatAktif = '';
    let posisiKarakter = 0;
    let detikBerjalan = 0;
    let intervalTimer = null;

    function formatTimer(totalDetik) {
        const menit = Math.floor(totalDetik / 60);
        const detik = totalDetik % 60;
        return menit + ':' + String(detik).padStart(2, '0');
    }

    function perbaruiTampilanTimer() {
        timerEl.textContent = formatTimer(detikBerjalan);
    }

    function mulaiTimer() {
        hentikanIntervalTimer();
        intervalTimer = window.setInterval(function () {
            if (statusAudio === 'playing') {
                detikBerjalan += 1;
                perbaruiTampilanTimer();
            }
        }, 1000);
    }

    function hentikanIntervalTimer() {
        if (intervalTimer !== null) {
            window.clearInterval(intervalTimer);
            intervalTimer = null;
        }
    }

    function setIkonPlay() {
        iconPlayPause.className = 'fa-solid fa-play';
        btnPlayPause.setAttribute('aria-label', 'Putar audio berita');
        btnPlayPause.title = statusAudio === 'paused' ? 'Lanjutkan' : 'Putar';
    }

    function setIkonPause() {
        iconPlayPause.className = 'fa-solid fa-pause';
        btnPlayPause.setAttribute('aria-label', 'Jeda audio berita');
        btnPlayPause.title = 'Jeda';
    }

    function resetTtsState() {
        statusAudio = 'idle';
        antreanKalimat = [];
        indeksKalimat = 0;
        teksKalimatAktif = '';
        posisiKarakter = 0;
        detikBerjalan = 0;
        hentikanIntervalTimer();
        perbaruiTampilanTimer();
        btnTts.classList.remove('is-speaking');
        setIkonPlay();
    }

    function hentikanTts() {
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
        resetTtsState();
    }

    function ambilTeksBerita() {
        const bagian = [];
        const judulEl = document.querySelector('.article-title');
        if (judulEl && judulEl.textContent.trim()) {
            bagian.push(judulEl.textContent.trim());
        }

        const isiEl = document.querySelector('.article-body');
        if (isiEl) {
            const clone = isiEl.cloneNode(true);
            clone.querySelectorAll('script, style, svg').forEach(el => el.remove());
            const teksIsi = (clone.innerText || clone.textContent || '')
                .replace(/\r?\n+/g, '. ')
                .replace(/\s+/g, ' ')
                .trim();
            if (teksIsi) bagian.push(teksIsi);
        }

        return bagian.join('. ');
    }

    function pecahKalimat(teks) {
        const potongan = teks.match(/[^.!?]+[.!?]*/g) || [teks];
        return potongan
            .map(s => s.trim())
            .filter(Boolean);
    }

    function pilihSuaraIndonesia() {
        if (!('speechSynthesis' in window)) return null;
        const daftar = window.speechSynthesis.getVoices() || [];
        return daftar.find(v => v.lang && v.lang.toLowerCase().startsWith('id')) || null;
    }

    function bacaKalimat(teksUntukDibaca) {
        if (statusAudio !== 'playing') return;

        teksKalimatAktif = teksUntukDibaca;
        posisiKarakter = 0;

        const utterance = new SpeechSynthesisUtterance(teksUntukDibaca);
        utterance.lang = 'id-ID';
        utterance.rate = 1;
        utterance.pitch = 1;

        const suara = pilihSuaraIndonesia();
        if (suara) utterance.voice = suara;

        utterance.onboundary = function (ev) {
            if (statusAudio === 'playing' && typeof ev.charIndex === 'number') {
                posisiKarakter = ev.charIndex;
            }
        };

        utterance.onend = function () {
            if (statusAudio !== 'playing') return;
            indeksKalimat += 1;
            bacaBerikutnya();
        };

        utterance.onerror = function (ev) {
            if (statusAudio === 'paused') return;
            if (ev && (ev.error === 'interrupted' || ev.error === 'canceled')) return;
            resetTtsState();
        };

        window.speechSynthesis.speak(utterance);
    }

    function bacaBerikutnya() {
        if (statusAudio !== 'playing' || indeksKalimat >= antreanKalimat.length) {
            if (statusAudio === 'playing' && indeksKalimat >= antreanKalimat.length) {
                resetTtsState();
            }
            return;
        }

        bacaKalimat(antreanKalimat[indeksKalimat]);
    }

    btnTts.addEventListener('click', function () {
        const akanBuka = dropdown.hidden;
        dropdown.hidden = !akanBuka;
        wrap.classList.toggle('is-open', akanBuka);
        btnTts.setAttribute('aria-expanded', akanBuka ? 'true' : 'false');
    });

    btnPlayPause.addEventListener('click', function () {
        if (!('speechSynthesis' in window)) {
            alert('Maaf, browser Anda belum mendukung fitur Text-to-Speech.');
            return;
        }

        if (statusAudio === 'playing') {
            statusAudio = 'paused';
            if (teksKalimatAktif && posisiKarakter > 0 && posisiKarakter < teksKalimatAktif.length) {
                teksKalimatAktif = teksKalimatAktif.slice(posisiKarakter).trim();
                posisiKarakter = 0;
            }
            window.speechSynthesis.cancel();
            hentikanIntervalTimer();
            btnTts.classList.remove('is-speaking');
            setIkonPlay();
            return;
        }

        if (statusAudio === 'paused') {
            statusAudio = 'playing';
            btnTts.classList.add('is-speaking');
            setIkonPause();
            mulaiTimer();
            if (teksKalimatAktif) {
                bacaKalimat(teksKalimatAktif);
            } else {
                bacaBerikutnya();
            }
            return;
        }

        const teks = ambilTeksBerita();
        if (!teks) return;

        window.speechSynthesis.cancel();
        antreanKalimat = pecahKalimat(teks);
        indeksKalimat = 0;
        detikBerjalan = 0;
        perbaruiTampilanTimer();
        statusAudio = 'playing';

        btnTts.classList.add('is-speaking');
        setIkonPause();
        mulaiTimer();
        bacaBerikutnya();
    });

    window.addEventListener('beforeunload', hentikanTts);
});

// Toggle ekspansi label notification-badge (geser kiri ke kanan saat diklik)
document.addEventListener('click', function (e) {
    const badge = e.target.closest('.notification-badge');
    if (!badge) return;

    e.preventDefault();
    e.stopPropagation();

    const expanded = badge.classList.toggle('is-expanded');
    badge.setAttribute('aria-expanded', expanded ? 'true' : 'false');
});
