// ===== Intro: tutup setelah animasi logo selesai =====
const root = document.documentElement;

if (!root.classList.contains('is-ready')) {
    const minDuration = 2200; // waktu minimal intro tampil (ms)
    const start = performance.now();

    const finishIntro = () => {
        if (root.classList.contains('is-ready')) return;
        root.classList.add('is-ready');
        try { sessionStorage.setItem('introSeen', '1'); } catch (e) {}
    };

    window.addEventListener('load', () => {
        const wait = Math.max(0, minDuration - (performance.now() - start));
        setTimeout(finishIntro, wait);
    });

    // Pengaman: apa pun yang terjadi, intro pasti tertutup setelah 5 detik
    setTimeout(finishIntro, 5000);
}

// Navbar jadi gelap + blur saat halaman di-scroll
const navbar = document.getElementById("navbar");
const onScroll = () => {
    navbar.classList.toggle("bg-ink/80", window.scrollY > 40);
    navbar.classList.toggle("backdrop-blur-md", window.scrollY > 40);
    navbar.classList.toggle("border-b", window.scrollY > 40);
    navbar.classList.toggle("border-line", window.scrollY > 40);
};
window.addEventListener("scroll", onScroll);
onScroll();

// Buka-tutup menu di HP
const menuBtn = document.getElementById("menu-btn");
const mobileMenu = document.getElementById("mobile-menu");
menuBtn.addEventListener("click", () => mobileMenu.classList.toggle("hidden"));
mobileMenu
    .querySelectorAll("a")
    .forEach((a) =>
        a.addEventListener("click", () => mobileMenu.classList.add("hidden")),
    );

// Scroll halus HANYA saat link #section diklik di halaman yang sama
document.querySelectorAll('a[href*="#"]').forEach((link) => {
    link.addEventListener("click", (e) => {
        const url = new URL(link.href);
        if (url.pathname !== location.pathname || !url.hash) return;

        const target = document.querySelector(url.hash);
        if (!target) return;

        e.preventDefault();
        target.scrollIntoView({ behavior: "smooth" });
        history.pushState(null, "", url.hash);
    });
});

// ===== Contact form tanpa reload =====
const form = document.getElementById("contact-form");

if (form) {
    const statusBox = document.getElementById("contact-status");
    const button = form.querySelector('button[type="submit"]');

    const showStatus = (text, ok) => {
        statusBox.textContent = text;
        statusBox.className = ok
            ? "rounded-lg border border-gold/40 bg-gold/10 px-4 py-3 text-sm text-gold"
            : "rounded-lg border border-red-400/40 bg-red-400/10 px-4 py-3 text-sm text-red-300";
    };

    form.addEventListener("submit", async (e) => {
        e.preventDefault(); // cegah reload halaman

        // Bersihkan error & notifikasi sebelumnya
        form.querySelectorAll("[data-error]").forEach(
            (el) => (el.textContent = ""),
        );
        statusBox.classList.add("hidden");

        button.disabled = true;
        button.textContent = "Sending...";

        try {
            const res = await fetch(form.action, {
                method: "POST",
                headers: { Accept: "application/json" },
                body: new FormData(form),
            });
            const data = await res.json();

            if (res.status === 422) {
                // Tampilkan error merah di bawah field yang salah
                for (const [field, messages] of Object.entries(data.errors)) {
                    const el = form.querySelector(`[data-error="${field}"]`);
                    if (el) el.textContent = messages[0];
                }
            } else if (res.ok) {
                showStatus("Thank you! Your message has been sent.", true);
                form.reset();
            } else {
                showStatus(
                    "Sorry, the message couldn't be sent. Please email me directly.",
                    false,
                );
            }
        } catch {
            showStatus("Connection problem. Please try again.", false);
        } finally {
            button.disabled = false;
            button.textContent = "Send Message";
        }
    });
}

// Three.js dimuat terpisah supaya teks halaman tampil duluan
const bgCanvas = document.getElementById("bg-canvas");
if (bgCanvas) {
    import("./three/background").then(({ initBackground }) =>
        initBackground(bgCanvas),
    );
}

const gemCanvas = document.getElementById("gem-canvas");
if (gemCanvas) {
    import("./three/gem").then(({ initGem }) => initGem(gemCanvas));
}

// ===== Reveal saat scroll =====
const revealObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("is-visible");
            revealObserver.unobserve(entry.target); // cukup animasi sekali
        });
    },
    { threshold: 0.15, rootMargin: "0px 0px -40px 0px" },
);

document.querySelectorAll(".reveal, .draw-line").forEach((el) => {
    // Elemen bersaudara diberi jeda bertahap: 0s, 0.08s, 0.16s, ...
    const siblings = [...el.parentElement.children].filter((c) =>
        c.classList.contains("reveal"),
    );
    el.style.setProperty(
        "--delay",
        `${Math.min(siblings.indexOf(el), 6) * 0.08}s`,
    );

    revealObserver.observe(el);
});

// ===== Navbar aktif sesuai section =====
const navLinks = document.querySelectorAll(".nav-link[data-section]");

if (navLinks.length) {
    const sectionObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                navLinks.forEach((link) => {
                    link.classList.toggle(
                        "is-active",
                        link.dataset.section === entry.target.id,
                    );
                });
            });
        },
        { rootMargin: "-45% 0px -50% 0px" },
    );

    navLinks.forEach((link) => {
        const section = document.getElementById(link.dataset.section);
        if (section) sectionObserver.observe(section);
    });

    // Di paling atas (Hero), tidak ada menu yang aktif
    window.addEventListener("scroll", () => {
        if (window.scrollY < window.innerHeight * 0.5) {
            navLinks.forEach((link) => link.classList.remove("is-active"));
        }
    });

    // ===== Tombol back to top =====
    const backToTop = document.getElementById("back-to-top");

    if (backToTop) {
        const hiddenClasses = [
            "opacity-0",
            "translate-y-4",
            "pointer-events-none",
        ];

        const toggleBackToTop = () => {
            const show = window.scrollY > window.innerHeight; // muncul setelah lewat 1 layar
            hiddenClasses.forEach((cls) =>
                backToTop.classList.toggle(cls, !show),
            );
        };

        window.addEventListener("scroll", toggleBackToTop, { passive: true });
        toggleBackToTop();

        backToTop.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }

    // ===== Lightbox galeri =====
    const lightbox = document.getElementById("lightbox");

    if (lightbox) {
        const img = document.getElementById("lightbox-img");
        const caption = document.getElementById("lightbox-caption");

        const open = (src, text) => {
            img.src = src;
            img.alt = text;
            caption.textContent = text;
            lightbox.classList.replace("hidden", "flex");
            document.body.style.overflow = "hidden";
        };

        const close = () => {
            lightbox.classList.replace("flex", "hidden");
            document.body.style.overflow = "";
        };

        document
            .querySelectorAll("[data-full]")
            .forEach((btn) =>
                btn.addEventListener("click", () =>
                    open(btn.dataset.full, btn.dataset.caption),
                ),
            );

        document
            .getElementById("lightbox-close")
            .addEventListener("click", close);
        lightbox.addEventListener("click", (e) => {
            if (e.target === lightbox) close();
        });
        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape") close();
        });
    }
}


// ===== Paragraf About menyala per kata saat di-scroll =====
document.querySelectorAll('.word-reveal').forEach((block) => {
    const words = block.querySelectorAll('.word');

    const update = () => {
        const rect = block.getBoundingClientRect();
        const vh = window.innerHeight;
        // Mulai menyala saat atas paragraf di 85% layar, selesai saat bawahnya di 55% layar
        const start = vh * 0.85;
        const end = vh * 0.55 - rect.height;
        const progress = Math.min(Math.max((start - rect.top) / (start - end), 0), 1);
        const lit = Math.round(progress * words.length);
        words.forEach((word, i) => word.classList.toggle('is-lit', i < lit));
    };

    window.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
    window.addEventListener('resize', update);
    update();
});

// ===== Outro sinematik: foto membesar mengikuti scroll =====
const outro = document.getElementById('outro');

if (outro) {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const updateOutro = () => {
        const total = outro.offsetHeight - window.innerHeight;
        const scrolled = -outro.getBoundingClientRect().top;
        const p = reduceMotion ? 1 : Math.min(Math.max(scrolled / total, 0), 1);
        outro.style.setProperty('--p', p.toFixed(4));
    };

    window.addEventListener('scroll', () => requestAnimationFrame(updateOutro), { passive: true });
    window.addEventListener('resize', updateOutro);
    updateOutro();
}
