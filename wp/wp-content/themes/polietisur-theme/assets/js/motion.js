/* ==========================================================================
   Polietisur — Progressive Motion Enhancements (Frontend Only)
   ==========================================================================
   Mobile navigation is handled natively by core/navigation, and interactive
   catalog/form controls live in custom Gutenberg blocks (Step 4).
   ========================================================================== */

(function () {
  "use strict";

  var prefersReducedMotion =
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function initReveals() {
    var nodes = document.querySelectorAll(".pol-reveal");
    if (!nodes.length) return;

    if (prefersReducedMotion || !("IntersectionObserver" in window)) {
      nodes.forEach(function (el) {
        el.classList.add("is-revealed");
      });
      return;
    }

    document.body.classList.add("pol-js-enabled");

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
        el.style.transform =
          "scale(1.14) translate3d(0, " + shift.toFixed(2) + "px, 0)";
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

  document.addEventListener("DOMContentLoaded", function () {
    initReveals();
    initParallax();
  });
})();
