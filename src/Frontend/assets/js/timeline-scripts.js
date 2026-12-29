// ─── Vertical timeline scroll-driven progress fill ──────────────────────────
// Updates `--timeline-progress` on each `.layout_timeline` so the `::after` overlay
// (defined in _layouts.scss) fills from top to bottom as the user scrolls. Ported from
// Eventful, where the same behaviour drives its vertical timeline.
//
// When inside `.eventful_preview_box` (a live preview container), scroll and viewport
// dimensions are taken from that container rather than from the window.
(function () {
  "use strict";

  var timelines = []; // array of { el, container } — container is null on the front end
  var ticking = false;

  function getScrollContainer(el) {
    var node = el.parentElement;
    while (node) {
      if (node.classList && node.classList.contains("eventful_preview_box")) {
        return node;
      }
      node = node.parentElement;
    }
    return null;
  }

  function computeProgress(el, container) {
    var rect = el.getBoundingClientRect();
    var relTop, vh;

    if (container) {
      var cRect = container.getBoundingClientRect();
      relTop = rect.top - cRect.top;
      vh = container.clientHeight;
    } else {
      relTop = rect.top;
      vh = window.innerHeight || document.documentElement.clientHeight;
    }

    // Start filling once the top of the timeline crosses 75% down the viewport;
    // finish once the bottom passes 25% down. The 50%-of-viewport "active band"
    // tracks the user's reading focus rather than the raw scroll position.
    var startOffset = vh * 0.75;
    var endOffset = vh * 0.25;
    var travel = rect.height + startOffset - endOffset;
    if (travel <= 0) return 1;

    var progress = (startOffset - relTop) / travel;
    if (progress < 0) return 0;
    if (progress > 1) return 1;
    return progress;
  }

  function update() {
    ticking = false;
    for (var i = 0; i < timelines.length; i++) {
      var item = timelines[i];
      var p = computeProgress(item.el, item.container);
      var px = p * item.el.offsetHeight;
      item.el.style.setProperty("--timeline-progress", px.toFixed(2) + "px");
    }
  }

  function request() {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(update);
  }

  function refresh() {
    var nodes = document.querySelectorAll(".layout_timeline");
    timelines = Array.prototype.slice.call(nodes).map(function (el) {
      return { el: el, container: getScrollContainer(el) };
    });
    if (timelines.length) update();
  }

  function init() {
    refresh();
    if (!timelines.length) return;

    // Attach a scroll listener to each unique preview-box container found, plus window
    // for any front-end (non-preview) timelines.
    var attached = [];
    for (var i = 0; i < timelines.length; i++) {
      var c = timelines[i].container;
      if (c && attached.indexOf(c) === -1) {
        attached.push(c);
        c.addEventListener("scroll", request, { passive: true });
      }
    }
    window.addEventListener("scroll", request, { passive: true });
    window.addEventListener("resize", request);
    // Re-measure after images / fonts load — the timeline height grows.
    window.addEventListener("load", function () {
      refresh();
      request();
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }

  // Elementor re-renders a widget in the editor without a page load, and AJAX pagination
  // replaces the events; re-measure so the fill matches the new height.
  if (window.jQuery) {
    window.jQuery(window).on("elementor/frontend/init", function () {
      if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction(
          "frontend/element_ready/eventful-event-timeline-widget.default",
          function () {
            refresh();
            request();
          },
        );
      }
    });
  }
})();
