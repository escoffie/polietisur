/* ==========================================================================
   Polietisur — Progressive Vanilla JavaScript
   ==========================================================================
   Designed with clean state boundaries so interactive behaviors map 1:1 to
   the WordPress Interactivity API (data-wp-interactive) in Phase 3.
   ========================================================================== */

(function () {
  "use strict";

  var prefersReducedMotion = window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ------------------------------------------------------------------------
     1. Accessible Mobile Navigation
     ------------------------------------------------------------------------ */
  function initNavigation() {
    var toggle = document.querySelector("[data-nav-toggle]");
    var nav = document.getElementById("primary-nav");
    if (!toggle || !nav) return;

    function closeNav() {
      nav.classList.remove("is-open");
      toggle.setAttribute("aria-expanded", "false");
    }

    toggle.addEventListener("click", function () {
      var expanded = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", String(!expanded));
      nav.classList.toggle("is-open", !expanded);
    });

    nav.addEventListener("click", function (event) {
      if (event.target.closest("a")) {
        closeNav();
      }
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && nav.classList.contains("is-open")) {
        closeNav();
        toggle.focus();
      }
    });
  }

  /* ------------------------------------------------------------------------
     2. Hero Editorial Cross-Fade (Desktop Frame + Mobile Full-Bleed BG)
     ------------------------------------------------------------------------ */
  function initHeroCrossfade() {
    var root = document.querySelector('[data-wp-interactive="polietisur-hero"]');
    if (!root) return;

    var slides = Array.prototype.slice.call(root.querySelectorAll("[data-hero-slide]"));
    if (slides.length < 2) return;

    var labelEl = root.querySelector("[data-hero-caption-label]");
    var descEl = root.querySelector("[data-hero-caption-desc]");
    var pauseBtn = root.querySelector("[data-hero-pause]");
    var pauseIcon = root.querySelector("[data-hero-pause-icon]");
    var playIcon = root.querySelector("[data-hero-play-icon]");

    var currentIndex = 0;
    var intervalMs = 6200;
    var timerId = null;
    var userPaused = prefersReducedMotion;
    var inViewport = true;

    function setHidden(el, hidden) {
      if (!el) return;
      if (hidden) {
        el.setAttribute("hidden", "");
      } else {
        el.removeAttribute("hidden");
      }
    }

    function syncPauseControl() {
      if (!pauseBtn) return;
      pauseBtn.setAttribute(
        "aria-label",
        userPaused ? "Reanudar presentación de imágenes" : "Pausar presentación de imágenes"
      );
      setHidden(pauseIcon, userPaused);
      setHidden(playIcon, !userPaused);
    }

    function showSlide(index) {
      currentIndex = (index + slides.length) % slides.length;
      slides.forEach(function (slide, idx) {
        slide.classList.toggle("is-active", idx === currentIndex);
      });
      var active = slides[currentIndex];
      if (labelEl && active.dataset.captionLabel) {
        labelEl.textContent = active.dataset.captionLabel;
      }
      if (descEl && active.dataset.captionDesc) {
        descEl.textContent = active.dataset.captionDesc;
      }
    }

    function stopTimer() {
      if (timerId !== null) {
        window.clearInterval(timerId);
        timerId = null;
      }
    }

    function startTimer() {
      stopTimer();
      if (userPaused || document.hidden || !inViewport) return;
      timerId = window.setInterval(function () {
        showSlide(currentIndex + 1);
      }, intervalMs);
    }

    if (pauseBtn) {
      pauseBtn.addEventListener("click", function () {
        userPaused = !userPaused;
        syncPauseControl();
        if (userPaused) {
          stopTimer();
        } else {
          showSlide(currentIndex + 1);
          startTimer();
        }
      });
    }

    document.addEventListener("visibilitychange", function () {
      if (document.hidden) {
        stopTimer();
      } else {
        startTimer();
      }
    });

    if ("IntersectionObserver" in window) {
      var heroObserver = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            inViewport = entry.isIntersecting;
            if (inViewport) {
              startTimer();
            } else {
              stopTimer();
            }
          });
        },
        { threshold: 0.15 }
      );
      heroObserver.observe(root);
    }

    syncPauseControl();
    showSlide(0);
    startTimer();
  }

  /* ------------------------------------------------------------------------
     3. Scroll Reveals (IntersectionObserver)
     ------------------------------------------------------------------------ */
  function initReveals() {
    var nodes = document.querySelectorAll(".pol-reveal");
    if (!nodes.length) return;

    if (prefersReducedMotion || !("IntersectionObserver" in window)) {
      nodes.forEach(function (el) {
        el.classList.add("is-revealed");
      });
      return;
    }

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-revealed");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: "0px 0px -32px 0px" }
    );

    nodes.forEach(function (el) {
      observer.observe(el);
    });
  }

  /* ------------------------------------------------------------------------
     3. Lightweight Passive Scroll Parallax (Grupo AES Pattern)
     ------------------------------------------------------------------------ */
  function initParallax() {
    var targets = document.querySelectorAll("[data-parallax]");
    if (!targets.length || prefersReducedMotion) return;

    var ticking = false;

    function update() {
      ticking = false;
      var viewportH = window.innerHeight || document.documentElement.clientHeight;
      targets.forEach(function (el) {
        var parent = el.parentElement;
        if (!parent) return;
        var rect = parent.getBoundingClientRect();
        if (rect.bottom < 0 || rect.top > viewportH) return;
        var progress = (rect.top + rect.height / 2 - viewportH / 2) / viewportH;
        var shift = Math.max(-36, Math.min(36, progress * -48));
        el.style.transform = "scale(1.14) translate3d(0, " + shift.toFixed(2) + "px, 0)";
      });
    }

    window.addEventListener(
      "scroll",
      function () {
        if (!ticking) {
          ticking = true;
          window.requestAnimationFrame(update);
        }
      },
      { passive: true }
    );

    update();
  }

  /* ------------------------------------------------------------------------
     4. Informative Catalog Category Filter
     ------------------------------------------------------------------------ */
  function initCatalogFilter() {
    var root = document.querySelector('[data-wp-interactive="polietisur-catalog"]');
    if (!root) return;

    var buttons = root.querySelectorAll("[data-filter]");
    var cards = root.querySelectorAll("[data-product-category]");
    var countEl = root.querySelector("[data-catalog-count]");

    function applyFilter(category) {
      var visible = 0;
      cards.forEach(function (card) {
        var match = category === "all" || card.getAttribute("data-product-category") === category;
        card.hidden = !match;
        if (match) visible += 1;
      });

      buttons.forEach(function (btn) {
        var active = btn.getAttribute("data-filter") === category;
        btn.setAttribute("aria-pressed", String(active));
      });

      if (countEl) {
        countEl.textContent = "Mostrando " + visible + " de " + cards.length + " líneas de producto";
      }
    }

    buttons.forEach(function (btn) {
      btn.addEventListener("click", function () {
        applyFilter(btn.getAttribute("data-filter") || "all");
      });
    });

    applyFilter("all");
  }

  /* ------------------------------------------------------------------------
     5. Quote Form Pre-Fill Bridge & Validation
     ------------------------------------------------------------------------ */
  function initQuoteBridgeAndForm() {
    var form = document.getElementById("quote-form");
    if (!form) return;

    var productSelect = document.getElementById("quote-product");
    var specsInput = document.getElementById("quote-specs");
    var statusBox = document.getElementById("quote-status");
    var contactSection = document.getElementById("contacto");

    function selectProductForQuote(productName, defaultSpecs) {
      if (productSelect && productName) {
        var matched = false;
        Array.prototype.slice.call(productSelect.options).forEach(function (opt) {
          if (opt.value === productName) {
            productSelect.value = productName;
            matched = true;
          }
        });
        if (!matched) {
          productSelect.value = "Otro / Desarrollo especial";
        }
      }

      if (specsInput && defaultSpecs && !specsInput.value.trim()) {
        specsInput.value = defaultSpecs;
      }

      form.classList.add("is-highlighted");
      window.setTimeout(function () {
        form.classList.remove("is-highlighted");
      }, 1800);
    }

    // Handle inline product card "Solicitar cotización" clicks
    document.addEventListener("click", function (event) {
      var trigger = event.target.closest("[data-quote-product]");
      if (!trigger) return;

      var skuName = trigger.getAttribute("data-quote-product") || "";
      var skuSpecs = trigger.getAttribute("data-quote-specs") || "";
      selectProductForQuote(skuName, skuSpecs);

      if (contactSection) {
        contactSection.scrollIntoView({ behavior: prefersReducedMotion ? "auto" : "smooth" });
      }
      if (productSelect) {
        window.setTimeout(function () {
          productSelect.focus({ preventScroll: true });
        }, 250);
      }
    });

    // Handle cross-page navigation from super-rollito.html (?producto=<slug>)
    if (window.URLSearchParams) {
      var params = new URLSearchParams(window.location.search);
      var slug = params.get("producto");
      var sizeParam = params.get("medida");
      var slugMap = {
        "super-rollito-negro": "Bolsa para basura en rollo sello estrella (Súper Rollito Negro)",
        "super-rollito-dorado": "Bolsa dorada en rollo sello estrella oxo biodegradable (Súper Rollito Dorado)"
      };
      if (slug && slugMap[slug]) {
        var prefillSpecs = sizeParam ? "Medida " + sizeParam + " — bulto de 20 rollos" : "";
        selectProductForQuote(slugMap[slug], prefillSpecs);
      }
    }

    // Static Phase 1 form validation + client confirmation preview
    form.addEventListener("submit", function (event) {
      event.preventDefault();
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      var clientName = (document.getElementById("quote-name") || {}).value || "";
      var clientCompany = (document.getElementById("quote-company") || {}).value || "";
      var selectedProduct = productSelect ? productSelect.value : "";

      if (statusBox) {
        var identity = clientName.trim();
        if (identity && clientCompany.trim()) {
          identity += " (" + clientCompany.trim() + ")";
        }
        statusBox.hidden = false;
        statusBox.innerHTML =
          "<strong>¡Gracias por contactar a Polietisur" +
          (identity ? ", " + escapeHtml(identity) : "") +
          "!</strong> Hemos recibido tu solicitud" +
          (selectedProduct ? " para <strong>" + escapeHtml(selectedProduct) + "</strong>" : "") +
          ". Nuestro equipo comercial se pondrá en contacto contigo a través de los datos que compartiste." +
          "<br><small><em>Vista previa de prototipo (Fase 1): el envío real por correo/SMTP se conectará en WordPress (Fase 3).</em></small>";
      }

      form.reset();
    });
  }

  /* ------------------------------------------------------------------------
     6. Súper Rollito Dedicated Landing — Size Presentation Switcher
     ------------------------------------------------------------------------ */
  function initSuperRollitoShowcase() {
    var root = document.querySelector('[data-wp-interactive="super-rollito-showcase"]');
    if (!root) return;

    var sizeButtons = root.querySelectorAll("[data-rollito-size]");
    var heroImg = root.querySelector("[data-rollito-hero-img]");
    var heroBadge = root.querySelector("[data-rollito-hero-badge]");
    var negroImg = root.querySelector("[data-rollito-img='negro']");
    var doradoImg = root.querySelector("[data-rollito-img='dorado']");
    var negroCount = root.querySelector("[data-rollito-count='negro']");
    var doradoCount = root.querySelector("[data-rollito-count='dorado']");
    var quoteLinks = root.querySelectorAll("[data-rollito-quote-link]");

    var presets = {
      "60x90": {
        label: "60 × 90 cm · 20 bolsas por rollo",
        duoSrc: "assets/images/rollito-60x90-duo.png",
        duoAlt: "Súper Rollito 60x90 cm con 20 bolsas en versiones dorado y negro",
        negroSrc: "assets/images/rollito-60x90-negro.png",
        doradoSrc: "assets/images/rollito-60x90-dorado.png",
        countText: "60 × 90 cm — 20 bolsas por rollo (20 rollos por bulto)"
      },
      "90x120": {
        label: "90 × 120 cm · 10 bolsas por rollo",
        duoSrc: "assets/images/rollito-90x120-duo.png",
        duoAlt: "Súper Rollito 90x120 cm con 10 bolsas en versiones dorado y negro",
        negroSrc: "assets/images/rollito-90x120-negro.png",
        doradoSrc: "assets/images/rollito-90x120-dorado.png",
        countText: "90 × 120 cm — 10 bolsas por rollo (20 rollos por bulto)"
      }
    };

    function applySize(sizeKey) {
      var cfg = presets[sizeKey];
      if (!cfg) return;

      sizeButtons.forEach(function (btn) {
        btn.setAttribute("aria-pressed", String(btn.getAttribute("data-rollito-size") === sizeKey));
      });

      if (heroImg) {
        heroImg.src = cfg.duoSrc;
        heroImg.alt = cfg.duoAlt;
      }
      if (heroBadge) heroBadge.textContent = cfg.label;
      if (negroImg) negroImg.src = cfg.negroSrc;
      if (doradoImg) doradoImg.src = cfg.doradoSrc;
      if (negroCount) negroCount.textContent = cfg.countText;
      if (doradoCount) doradoCount.textContent = cfg.countText;

      quoteLinks.forEach(function (link) {
        var variant = link.getAttribute("data-rollito-quote-link");
        link.href = "index.html?producto=" + encodeURIComponent(variant) + "&medida=" + encodeURIComponent(sizeKey) + "#contacto";
      });
    }

    sizeButtons.forEach(function (btn) {
      btn.addEventListener("click", function () {
        applySize(btn.getAttribute("data-rollito-size"));
      });
    });

    applySize("60x90");
  }

  function escapeHtml(str) {
    return str
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");
  }

  document.addEventListener("DOMContentLoaded", function () {
    initNavigation();
    initHeroCrossfade();
    initReveals();
    initParallax();
    initCatalogFilter();
    initQuoteBridgeAndForm();
    initSuperRollitoShowcase();
  });
})();
