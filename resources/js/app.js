import "./bootstrap";

document.addEventListener("DOMContentLoaded", () => {

  // -------------------------
  // Mobile Drawer
  // -------------------------
  const drawer = document.querySelector("[data-mobile-drawer]");
  const openBtn = document.querySelector("[data-mobile-open]");
  const closeBtns = Array.from(document.querySelectorAll("[data-mobile-close]"));

  const openDrawer = () => {
    if (!drawer) return;
    closeDropdowns();
    drawer.classList.add("is-open");
    drawer.setAttribute("aria-hidden", "false");
    document.documentElement.style.overflow = "hidden";
  };

  const closeDrawer = () => {
    if (!drawer) return;
    drawer.classList.remove("is-open");
    drawer.setAttribute("aria-hidden", "true");
    document.documentElement.style.overflow = "";
  };

  if (openBtn) {
    openBtn.addEventListener("click", (e) => {
      e.preventDefault();
      openDrawer();
    });
  }

  closeBtns.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      closeDrawer();
    });
  });
  const header = document.getElementById("siteHeader");

const syncHeaderHeight = () => {
  if (!header) return;
  document.documentElement.style.setProperty("--header-h", header.offsetHeight + "px");
};

syncHeaderHeight();
window.addEventListener("resize", syncHeaderHeight);

// -------------------------
// Desktop Dropdowns (Hover desktop, Click touch)
// -------------------------
const dropdowns = Array.from(document.querySelectorAll("[data-dropdown]"));

const isHoverDevice = () =>
  window.matchMedia("(hover:hover) and (pointer:fine)").matches;

const closeDropdowns = (except = null) => {
  dropdowns.forEach((dd) => {
    if (except && dd === except) return;
    dd.classList.remove("is-open");
    dd.querySelector("[data-dropdown-toggle]")?.setAttribute("aria-expanded", "false");
  });
};

dropdowns.forEach((dd) => {
  const btn = dd.querySelector("[data-dropdown-toggle]");
  const menu = dd.querySelector("[data-dropdown-menu]");
  if (!btn || !menu) return;

  // Hover للديسكتوب
  dd.addEventListener("mouseenter", () => {
    if (!isHoverDevice()) return;
    closeDropdowns(dd);
    dd.classList.add("is-open");
    btn.setAttribute("aria-expanded", "true");
  });

  dd.addEventListener("mouseleave", (e) => {
    if (!isHoverDevice()) return;

    const to = e.relatedTarget;
    if (to && dd.contains(to)) return;

    dd.classList.remove("is-open");
    btn.setAttribute("aria-expanded", "false");
  });

  // Click (لللمس + كخطة احتياط حتى على الديسكتوب)
  btn.addEventListener("click", (e) => {
    e.preventDefault();
    e.stopPropagation();

    const willOpen = !dd.classList.contains("is-open");
    closeDropdowns(dd);
    dd.classList.toggle("is-open", willOpen);
    btn.setAttribute("aria-expanded", String(willOpen));
  });

  menu.addEventListener("click", (e) => e.stopPropagation());
});

document.addEventListener("click", (e) => {
  if (!e.target.closest("[data-dropdown]")) closeDropdowns();
});

  // -------------------------
  // Mobile Accordions
  // -------------------------
  const accs = Array.from(document.querySelectorAll("[data-mobile-acc]"));

  const closeAllAccs = (except = null) => {
    accs.forEach((acc) => {
      if (except && acc === except) return;
      acc.classList.remove("is-open");
      const b = acc.querySelector("[data-mobile-acc-btn]");
      if (b) b.setAttribute("aria-expanded", "false");
    });
  };

  accs.forEach((acc) => {
    const btn = acc.querySelector("[data-mobile-acc-btn]");
    if (!btn) return;

    btn.addEventListener("click", (e) => {
      e.preventDefault();
      const isOpen = acc.classList.contains("is-open");
      closeAllAccs(acc);
      acc.classList.toggle("is-open", !isOpen);
      btn.setAttribute("aria-expanded", String(!isOpen));
    });
  });

  // -------------------------
  // Global controls
  // -------------------------
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      closeDropdowns();
      closeDrawer();
      closeAllAccs();
    }
  });

  window.addEventListener("resize", () => {
    closeDropdowns();
    closeDrawer();
    closeAllAccs();
  });

  // -------------------------
  // Back to top
  // -------------------------
  const backToTop = document.getElementById("backToTop");

  const toggleBackToTop = () => {
    if (!backToTop) return;
    if (window.scrollY > 600) backToTop.classList.add("is-visible");
    else backToTop.classList.remove("is-visible");
  };

  toggleBackToTop();
  window.addEventListener("scroll", toggleBackToTop);

  backToTop?.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  // -------------------------
  // Hero slider (بسيط)
  // -------------------------
  const slider = document.querySelector("[data-hero-slider]");
  const slides = slider ? Array.from(slider.querySelectorAll(".hero-slide")) : [];
  const prev = slider?.querySelector("[data-hero-prev]");
  const next = slider?.querySelector("[data-hero-next]");

  if (slides.length > 1) {
    let index = 0;

    const show = (i) => {
      slides.forEach((s, idx) => {
        if (idx === i) s.classList.remove("hidden");
        else s.classList.add("hidden");
      });
    };

    show(index);

    prev?.addEventListener("click", () => {
      index = (index - 1 + slides.length) % slides.length;
      show(index);
    });

    next?.addEventListener("click", () => {
      index = (index + 1) % slides.length;
      show(index);
    });

    setInterval(() => {
      index = (index + 1) % slides.length;
      show(index);
    }, 7000);
  }

  // -------------------------
  // Media Center Tabs (same page)
  // -------------------------
  const mediaRoot = document.querySelector("[data-media]");
  if (mediaRoot) {
    const tabs = Array.from(mediaRoot.querySelectorAll("[data-media-tab]"));
    const panels = Array.from(mediaRoot.querySelectorAll("[data-media-panel]"));

    const activate = (name) => {
      tabs.forEach((t) => {
        const isActive = t.dataset.mediaTab === name;
        t.classList.toggle("is-active", isActive);
        t.setAttribute("aria-selected", String(isActive));
        t.setAttribute("tabindex", isActive ? "0" : "-1");
      });

      panels.forEach((p) => {
        const isActive = p.dataset.mediaPanel === name;
        p.classList.toggle("hidden", !isActive);
      });
    };

    tabs.forEach((t) => {
      t.addEventListener("click", () => activate(t.dataset.mediaTab));
    });

    // Keyboard support (RTL-aware)
    mediaRoot
      .querySelector('[role="tablist"]')
      ?.addEventListener("keydown", (e) => {
        const keys = ["ArrowLeft", "ArrowRight", "Home", "End"];
        if (!keys.includes(e.key)) return;

        const current = document.activeElement;
        const idx = tabs.indexOf(current);
        if (idx === -1) return;

        const isRTL = document.documentElement.getAttribute("dir") === "rtl";

        const nextIndex = () => {
          // In RTL, ArrowLeft goes forward visually, ArrowRight goes backward.
          if (e.key === "ArrowLeft")
            return (idx + (isRTL ? 1 : -1) + tabs.length) % tabs.length;
          if (e.key === "ArrowRight")
            return (idx + (isRTL ? -1 : 1) + tabs.length) % tabs.length;
          if (e.key === "Home") return 0;
          if (e.key === "End") return tabs.length - 1;
          return idx;
        };

        e.preventDefault();
        const ni = nextIndex();
        tabs[ni].focus();
        activate(tabs[ni].dataset.mediaTab);
      });

    // default
    activate("news");
  }

});
