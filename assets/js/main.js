// =========================
// assets/js/main.js (COMPLETE)
// Put this as: assets/js/main.js
// =========================
(function () {
  // Set year
  const y = document.getElementById("year");
  if (y) y.textContent = String(new Date().getFullYear());

  // Fix tel: links from data-phone
  const phoneLinks = document.querySelectorAll('a[data-phone][href="tel:"]');
  phoneLinks.forEach((a) => {
    const p = a.getAttribute("data-phone") || "";
    if (!p) return;
    a.setAttribute("href", "tel:" + p.replace(/\s+/g, ""));
  });

  // Mobile menu
  const menuBtn = document.getElementById("menuBtn");
  const mobilePanel = document.getElementById("mobilePanel");

  if (menuBtn && mobilePanel) {
    const closeMenu = () => {
      mobilePanel.classList.remove("open");
      menuBtn.setAttribute("aria-expanded", "false");
    };

    menuBtn.addEventListener("click", (e) => {
      e.preventDefault();
      e.stopPropagation();
      const isOpen = mobilePanel.classList.toggle("open");
      menuBtn.setAttribute("aria-expanded", isOpen ? "true" : "false");
    });

    // Close on outside click
    document.addEventListener("click", (e) => {
      if (!mobilePanel.classList.contains("open")) return;
      const t = e.target;
      if (t === menuBtn || menuBtn.contains(t)) return;
      if (mobilePanel.contains(t)) return;
      closeMenu();
    });

    // Close after clicking a link
    mobilePanel.querySelectorAll("a").forEach((a) => {
      a.addEventListener("click", () => closeMenu());
    });
  }

  // Gallery load more (prevents duplicate button issues)
  const loadBtn = document.getElementById("loadMore");
  if (loadBtn) {
    loadBtn.addEventListener("click", () => {
      const hiddenItems = document.querySelectorAll('[data-gallery-item][hidden]');
      const batch = 6; // show 6 per click
      let shown = 0;

      hiddenItems.forEach((el) => {
        if (shown >= batch) return;
        el.hidden = false;
        shown++;
      });

      // If no more items, hide button
      const stillHidden = document.querySelectorAll('[data-gallery-item][hidden]').length;
      if (stillHidden === 0) {
        loadBtn.hidden = true;
      }
    });
  }

  // Branch tabs switcher
  const tabs = document.querySelectorAll(".branch-tab");
  const cards = document.querySelectorAll("[data-branch-card]");
  const map = document.getElementById("branchMap");

  if (tabs.length && cards.length && map) {
    const mapMain = "https://www.google.com/maps?q=Sanciangko%20Street%203rd%20Floor%20Emall%202%20Cebu%20City%206000&output=embed";
    const mapBarili = "https://www.google.com/maps?q=Barili%20Cebu&output=embed";

    tabs.forEach((t) => {
      t.addEventListener("click", () => {
        tabs.forEach((x) => {
          x.classList.remove("active");
          x.setAttribute("aria-selected", "false");
        });
        t.classList.add("active");
        t.setAttribute("aria-selected", "true");

        const target = t.getAttribute("data-branch");

        cards.forEach((c) => {
          c.hidden = c.getAttribute("data-branch-card") !== target;
        });

        map.src = target === "barili" ? mapBarili : mapMain;
      });
    });
  }
})();
