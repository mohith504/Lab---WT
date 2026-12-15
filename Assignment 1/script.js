/* global jQuery */
(function ($) {
  "use strict";

  $(function () {
    const $menuButton = $(".menu-toggle");
    const $navigation = $(".primary-navigation");

    // Mobile navigation: toggle, close after choosing a link, and close on Escape.
    $menuButton.on("click", function () {
      const isOpen = $(this).attr("aria-expanded") === "true";
      $(this).attr("aria-expanded", String(!isOpen));
      $(this).attr("aria-label", isOpen ? "Open navigation" : "Close navigation");
      $navigation.toggleClass("is-open", !isOpen);
    });

    $navigation.find("a").on("click", function () {
      $navigation.removeClass("is-open");
      $menuButton.attr({ "aria-expanded": "false", "aria-label": "Open navigation" });
    });

    $(document).on("keydown", function (event) {
      if (event.key === "Escape") {
        $navigation.removeClass("is-open");
        $menuButton.attr({ "aria-expanded": "false", "aria-label": "Open navigation" });
      }
    });

    // Reveal cards as they enter the viewport. The fallback keeps all content visible.
    const $revealItems = $(".reveal");
    if ("IntersectionObserver" in window) {
      const observer = new IntersectionObserver(function (entries, currentObserver) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            $(entry.target).addClass("is-visible");
            currentObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: "0px 0px -35px 0px" });

      $revealItems.each(function () { observer.observe(this); });
    } else {
      $revealItems.addClass("is-visible");
    }

    // Load the supplied profile photo only when the expected file exists.
    // This avoids a broken-image icon while keeping the site usable before the photo is copied in.
    $("[data-profile-src]").each(function () {
      const image = this;
      const imagePath = $(image).attr("data-profile-src");
      fetch(imagePath, { method: "HEAD" })
        .then(function (response) {
          if (!response.ok) throw new Error("Profile photo is not available yet.");
          image.setAttribute("src", imagePath);
        })
        .catch(function () {
          $(image).closest(".portrait-card, .biodata-mini-card").addClass("no-photo");
        });
    });

    // Dynamic copyright year.
    $(".current-year").text(new Date().getFullYear());

    // Print action is used by the Bio-data page and its navigation button.
    $("[data-print]").on("click", function () {
      window.print();
    });

    // Close the mobile menu if the viewport is resized back to desktop.
    $(window).on("resize", function () {
      if (window.matchMedia("(min-width: 721px)").matches) {
        $navigation.removeClass("is-open");
        $menuButton.attr({ "aria-expanded": "false", "aria-label": "Open navigation" });
      }
    });
  });
})(jQuery);
