(function () {
    const steps = [
        {
            title: 'Selamat Datang di Tempat Bicara!',
            desc: 'Ini adalah ruang amanmu. Mulai dari sini untuk menulis jurnal refleksi harian atau bercerita bersama Sora.',
            getTarget: () => findFirstVisible(['#tab-beranda .hero-card', '#tab-beranda']),
            padding: 4,
            radius: 24
        },
        {
            title: 'Teman Cerita AI (Sora)',
            desc: 'Butuh teman cerita kapan saja? Buka ruang obrolan untuk bercerita dengan Sora secara aman dan tanpa menghakimi.',
            getTarget: () => findFirstVisible([
                'aside button[onclick*="chat"]',
                '#tab-beranda .hero-card button[onclick*="chat"]',
                'button[onclick*="chat"]'
            ]),
            padding: 6,
            radius: 20
        },
        {
            title: 'Wawasan & Kalender Mood',
            desc: 'Setiap check-in harian akan tercatat otomatis di sini untuk membantumu mengenali pola emosimu dari waktu ke waktu.',
            // Sorot seluruh kartu Wawasan Mood beserta tombol Check-in Ulang di bagian bawah
            getTarget: () => {
                const inner = document.getElementById('dashboard-mood-card');
                if (inner) {
                    return inner.closest('.surface-card') || inner;
                }
                return findFirstVisible(['#mood-calendar-card']);
            },
            padding: 4,
            radius: 24
        },
        {
            title: 'Jurnal & Cek Kondisi Mandiri',
            desc: 'Pantau catatan jurnal terakhirmu serta lakukan skrining mandiri PHQ-9 dan GAD-7 untuk mengukur kondisi pikiranmu.',
            getTarget: () => {
                const sidebarBtn = findFirstVisible(['aside button[onclick*="skrining"]']);
                if (sidebarBtn) return sidebarBtn;

                const skriningBtn = findFirstVisible(['#tab-beranda button[onclick*="skrining"]']);
                if (skriningBtn) {
                    return skriningBtn.closest('.surface-card') || skriningBtn;
                }
                return findFirstVisible(['button[onclick*="skrining"]']);
            },
            padding: 4,
            radius: 24
        },
        {
            title: 'Ruang Musik, Komunitas & Jeda',
            desc: 'Dengarkan audio relaksasi, baca artikel psikoedukasi, atau lakukan latihan napas grounding saat pikiran terasa penuh.',
            getTarget: () => {
                const sidebarBtn = findFirstVisible(['aside button[onclick*="musik"]']);
                if (sidebarBtn) return sidebarBtn;

                const musikBtn = findFirstVisible(['#tab-beranda button[onclick*="musik"]']);
                if (musikBtn) {
                    return musikBtn.closest('.surface-card') || musikBtn;
                }
                return findFirstVisible(['button[onclick*="musik"]']);
            },
            padding: 4,
            radius: 24
        },
        {
            title: 'Level, EXP & Tema Dashboard',
            desc: 'Setiap aktivitas positif memberimu EXP untuk naik level, menyelesaikan misi, dan membuka tema dashboard baru!',
            getTarget: () => {
                const pill = findFirstVisible(['#header-level-pill']);
                if (pill) return pill;

                const journey = document.getElementById('home-journey-level');
                if (journey) {
                    return journey.closest('.surface-card') || journey;
                }
                return findFirstVisible(['#tb-main-header']);
            },
            padding: 4,
            radius: 24
        }
    ];

    let currentStep   = 0;
    let isTourRunning = false;
    let syncTimer     = null;

    function getUserStorageKey() {
        const uid = (window.APP_CONFIG && window.APP_CONFIG.userId) ? window.APP_CONFIG.userId : 'guest';
        return 'tb_onboarding_done_' + uid;
    }

    function getHeaderBottom() {
        const header = document.getElementById('tb-main-header');
        if (!header) return 56;
        const rect = header.getBoundingClientRect();
        return rect.height > 0 ? rect.bottom : 56;
    }

    function isMoodModalClosed() {
        const ids = ['mood-checkin-modal', 'mood-modal'];
        for (let i = 0; i < ids.length; i++) {
            const m = document.getElementById(ids[i]);
            if (!m) continue;
            if (!m.classList.contains('hidden')) {
                const st = window.getComputedStyle(m);
                if (st.display !== 'none' && st.visibility !== 'hidden' && st.opacity !== '0') {
                    return false;
                }
            }
        }
        return true;
    }

    function findFirstVisible(selectors) {
        if (!Array.isArray(selectors)) return null;
        for (let i = 0; i < selectors.length; i++) {
            const candidates = document.querySelectorAll(selectors[i]);
            for (let j = 0; j < candidates.length; j++) {
                const el = candidates[j];
                if (el.offsetParent === null && window.getComputedStyle(el).position !== 'fixed') continue;
                const rect = el.getBoundingClientRect();
                if (rect.width > 0 && rect.height > 0) {
                    return el;
                }
            }
        }
        return null;
    }

    function isFixedElement(el) {
        let curr = el;
        while (curr && curr !== document.body) {
            if (window.getComputedStyle(curr).position === 'fixed') return true;
            curr = curr.parentElement;
        }
        return false;
    }

    function positionTourElements(targetEl, stepConfig) {
        const spotlight = document.getElementById('tutorial-spotlight');
        const container = document.getElementById('tutorial-container');
        if (!spotlight || !container) return;

        const vw      = window.innerWidth;
        const vh      = window.innerHeight;
        const headerH = getHeaderBottom();

        container.style.transform = 'none';
        const boxW = container.offsetWidth || Math.min(390, vw - 24);
        const boxH = container.offsetHeight || 205;

        if (!targetEl) {
            spotlight.style.top    = (vh / 2) + 'px';
            spotlight.style.left   = (vw / 2) + 'px';
            spotlight.style.width  = '0px';
            spotlight.style.height = '0px';

            container.style.left = Math.max(12, Math.round((vw - boxW) / 2)) + 'px';
            container.style.top  = Math.max(headerH + 16, Math.round((vh - boxH) / 2)) + 'px';
            return;
        }

        const rect   = targetEl.getBoundingClientRect();
        const pad    = (stepConfig && typeof stepConfig.padding === 'number') ? stepConfig.padding : 4;
        const radius = (stepConfig && typeof stepConfig.radius === 'number') ? stepConfig.radius : 24;

        const top    = Math.max(4, rect.top - pad);
        const left   = Math.max(4, rect.left - pad);
        const width  = Math.min(vw - left - 4, rect.width + pad * 2);
        const height = rect.height + pad * 2;

        spotlight.style.top          = Math.round(top) + 'px';
        spotlight.style.left         = Math.round(left) + 'px';
        spotlight.style.width        = Math.round(width) + 'px';
        spotlight.style.height       = Math.round(height) + 'px';
        spotlight.style.borderRadius = radius + 'px';

        let boxLeft;
        let boxTop;
        const gap = 14;

        // Desktop: jika target ada di sidebar kiri, posisikan kartu tour di sebelah kanan sidebar
        if (vw >= 768 && width < 320 && left < vw * 0.3) {
            boxLeft = left + width + 18;
            boxTop  = Math.max(headerH + 14, Math.min(vh - boxH - 16, top - 12));
        } else {
            boxLeft = left + (width - boxW) / 2;
            const spaceBelow = vh - (top + height) - gap;
            const spaceAbove = top - headerH - gap;

            if (spaceBelow >= boxH + 8) {
                boxTop = top + height + gap;
            } else if (spaceAbove >= boxH + 8) {
                boxTop = top - boxH - gap;
            } else {
                boxTop = Math.max(headerH + 12, vh - boxH - 14);
            }
        }

        boxLeft = Math.max(12, Math.min(vw - boxW - 12, boxLeft));
        boxTop  = Math.max(headerH + 10, Math.min(vh - boxH - 12, boxTop));

        container.style.left = Math.round(boxLeft) + 'px';
        container.style.top  = Math.round(boxTop) + 'px';
    }

    function renderTutorialStep() {
        const overlay = document.getElementById('tutorial-overlay');
        if (!overlay) return;

        const step = steps[currentStep];
        if (!step) return;

        if (typeof switchTab === 'function') {
            const beranda = document.getElementById('tab-beranda');
            if (beranda && beranda.classList.contains('hidden')) {
                switchTab('beranda');
            }
        }

        const titleEl    = document.getElementById('tutorial-title');
        const descEl     = document.getElementById('tutorial-desc');
        const progressEl = document.getElementById('tutorial-progress-bar');
        const stepTextEl = document.getElementById('tutorial-step-text');
        const pctTextEl  = document.getElementById('tutorial-percent-text');
        const prevBtn    = document.getElementById('tutorial-prev-btn');
        const nextBtn    = document.getElementById('tutorial-next-btn');

        const pct = Math.round(((currentStep + 1) / steps.length) * 100);

        if (titleEl)    titleEl.textContent    = step.title;
        if (descEl)     descEl.textContent     = step.desc;
        if (stepTextEl) stepTextEl.textContent = 'Langkah ' + (currentStep + 1) + ' dari ' + steps.length;
        if (pctTextEl)  pctTextEl.textContent  = pct + '%';
        if (progressEl) progressEl.style.width = pct + '%';

        if (prevBtn) {
            prevBtn.classList.toggle('hidden', currentStep === 0);
        }
        if (nextBtn) {
            nextBtn.textContent = currentStep === steps.length - 1 ? 'Mulai Jelajahi ✓' : 'Lanjut ›';
        }

        const targetEl = typeof step.getTarget === 'function' ? step.getTarget() : null;
        if (targetEl && !isFixedElement(targetEl)) {
            const headerH    = getHeaderBottom();
            const rect       = targetEl.getBoundingClientRect();
            const targetAbsY = window.scrollY + rect.top;
            // Gulir kartu target ke bagian atas tepat di bawah header agar menyisakan ruang luas di bawah untuk kartu tour
            const scrollDest = Math.max(0, targetAbsY - headerH - 12);

            window.scrollTo({ top: scrollDest, behavior: 'smooth' });
            positionTourElements(targetEl, step);

            clearTimeout(syncTimer);
            syncTimer = setTimeout(function () {
                positionTourElements(targetEl, step);
            }, 340);
        } else {
            positionTourElements(targetEl, step);
        }
    }

    window.startOnboardingTutorial = function (force) {
        if (!force && localStorage.getItem(getUserStorageKey()) === '1') {
            return;
        }
        const overlay = document.getElementById('tutorial-overlay');
        if (!overlay) return;

        document.body.classList.remove('overflow-y-hidden');
        document.getElementById('account-dropdown')?.classList.add('hidden');
        document.getElementById('theme-dropdown')?.classList.add('hidden');

        isTourRunning = true;
        currentStep = 0;
        overlay.classList.remove('hidden');
        renderTutorialStep();
    };

    window.nextTutorialStep = function () {
        if (currentStep < steps.length - 1) {
            currentStep++;
            renderTutorialStep();
        } else {
            window.finishOnboardingTutorial();
        }
    };

    window.prevTutorialStep = function () {
        if (currentStep > 0) {
            currentStep--;
            renderTutorialStep();
        }
    };

    window.finishOnboardingTutorial = function () {
        isTourRunning = false;
        clearTimeout(syncTimer);
        localStorage.setItem(getUserStorageKey(), '1');
        const overlay = document.getElementById('tutorial-overlay');
        if (overlay) {
            overlay.classList.add('hidden');
        }
    };

    function syncActiveStepPosition() {
        if (!isTourRunning) return;
        const step = steps[currentStep];
        const targetEl = step && typeof step.getTarget === 'function' ? step.getTarget() : null;
        positionTourElements(targetEl, step);
    }

    window.addEventListener('resize', syncActiveStepPosition);
    window.addEventListener('scroll', syncActiveStepPosition, { passive: true });

    function initOnboardingTour() {
        const isNewReg = Boolean(window.APP_CONFIG && window.APP_CONFIG.isNewRegistration);
        if (isNewReg) {
            localStorage.removeItem(getUserStorageKey());
        }

        const shouldRun = isNewReg || localStorage.getItem(getUserStorageKey()) !== '1';
        if (!shouldRun) return;

        if (isMoodModalClosed()) {
            setTimeout(function () {
                window.startOnboardingTutorial(true);
            }, 450);
            return;
        }

        const waitInterval = setInterval(function () {
            if (isMoodModalClosed()) {
                clearInterval(waitInterval);
                setTimeout(function () {
                    window.startOnboardingTutorial(true);
                }, 450);
            }
        }, 250);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initOnboardingTour);
    } else {
        initOnboardingTour();
    }
})();