/**
 * Shared behaviour for every Eventful layout.
 *
 * Loaded as a dependency of the grid and carousel scripts, so it is present wherever a
 * widget renders.
 */
(function ($) {
  "use strict";

  // Live search and filters: show "no events found" (`.efpe-no-events` in the answer) in the
  // status line above the results, or clear it. Returns the events to put in the results.
  // The calendar has its own message for a range without events.
  window.efpe_no_events = function (wrapper, $data) {
    var $message = $data.filter(".efpe-no-events");
    var $events = $message.length ? $() : $data;
    if ($(".efpe-calendar-app", wrapper).length) {
      return $events;
    }
    var $results = $(".efpe-events", wrapper).first();
    var $status = $results.prev(".efpe-no-events");
    if (!$status.length) {
      // A template copied to the theme before this line was added.
      $status = $('<div class="efpe-no-events" role="status"></div>').insertBefore($results);
    }
    $status.text($message.text());
    return $events;
  };

  // The live filters rewrite the address bar with their own parameters; this returns the
  // page's other parameters (e.g. state=hawaii), so they are kept there and still reach
  // the server. Empty string when there are none, otherwise prefixed with `prefix`.
  window.efpe_foreign_query = function (prefix) {
    if (typeof URLSearchParams === "undefined") {
      return "";
    }
    var params = new URLSearchParams(window.location.search);
    var keep = new URLSearchParams();
    params.forEach(function (value, key) {
      if (
        !/^(efpe|slf|pop|page_id|eventful_for_elementor_.*|tx_.*|cf.*|paged.*)$/.test(
          key,
        )
      ) {
        keep.append(key, value);
      }
    });
    var query = keep.toString();
    return query ? prefix + query : "";
  };

  $.ajaxPrefilter(function (options) {
    if (
      typeof options.data !== "string" ||
      !/(^|&)action=(efpe_|event_|eventful_for_elementor_)/.test(options.data) ||
      /(^|&)efpe_page_query=/.test(options.data)
    ) {
      return;
    }
    options.data +=
      "&efpe_page_query=" + encodeURIComponent(window.location.search);
    // Match Current Page's Terms: the post being viewed, from WordPress's body classes
    // (postid-12 on single posts of any type, page-id-12 on pages).
    var pageId = /(?:^|\s)(?:postid|page-id)-(\d+)(?:\s|$)/.exec(
      document.body ? document.body.className : "",
    );
    if (pageId) {
      options.data += "&efpe_page_id=" + pageId[1];
    }
  });

  // Show / Hide Filter button: toggles the advanced filter bar of its own widget.
  $(document).on("click", ".efpe_show_hide_filter", function (e) {
    e.preventDefault();
    var $button = $(this);
    var $bar = $button.closest(".efpe-filter-section").find(".efpe-filter-bar");
    $bar.toggleClass("active");
    $button.text(
      $bar.hasClass("active")
        ? $button.data("hide_button")
        : $button.data("show_button"),
    );
  });

  // ── List / Minimal List: Stack on Mobile ──────────────────────────────────────────────
  // With the switch on, the widget gets efpe-list-stacked while its list is no wider than
  // the breakpoint (the stylesheet then puts the image above the text). The list itself is
  // measured, not the screen, so a list in a narrow column stacks too. An Elementor handler
  // reads the breakpoint on the page and in the editor, and follows edits there live.
  function efpe_list_stack_apply(el, breakpoint) {
    var list = el.querySelector(".ta-efpe-section");
    if (!list) {
      return;
    }
    var on = el.classList.contains("efpe-list-stack-yes");
    el.classList.toggle(
      "efpe-list-stacked",
      on && list.getBoundingClientRect().width <= breakpoint,
    );
  }

  $(window).on("elementor/frontend/init", function () {
    if (
      !window.elementorFrontend ||
      !window.elementorModules ||
      !elementorModules.frontend ||
      !elementorModules.frontend.handlers
    ) {
      return;
    }
    var ListStack = elementorModules.frontend.handlers.Base.extend({
      breakpoint: function () {
        var bp = parseInt(this.getElementSettings("list_stack_breakpoint"), 10);
        return bp > 0 ? bp : 767;
      },
      apply: function () {
        efpe_list_stack_apply(this.$element[0], this.breakpoint());
      },
      onInit: function () {
        elementorModules.frontend.handlers.Base.prototype.onInit.apply(this, arguments);
        var self = this;
        var list = this.$element[0].querySelector(".ta-efpe-section");
        if (list && typeof window.ResizeObserver === "function") {
          // Only the list's width matters; stacking changes its height, not its width.
          var lastWidth = -1;
          this.efpeObserver = new ResizeObserver(function () {
            var w = Math.round(list.getBoundingClientRect().width);
            if (w !== lastWidth) {
              lastWidth = w;
              self.apply();
            }
          });
          this.efpeObserver.observe(list);
        } else {
          this.efpeResize = function () {
            self.apply();
          };
          $(window).on("resize", this.efpeResize);
        }
        this.apply();
      },
      onElementChange: function (prop) {
        if (0 === prop.indexOf("list_stack_")) {
          this.apply();
        }
      },
      onDestroy: function () {
        if (this.efpeObserver) {
          this.efpeObserver.disconnect();
        }
        if (this.efpeResize) {
          $(window).off("resize", this.efpeResize);
        }
        elementorModules.frontend.handlers.Base.prototype.onDestroy.apply(this, arguments);
      },
    });
    $.each(
      ["eventful-event-list-widget", "eventful-event-minimal-list-widget"],
      function (i, name) {
        elementorFrontend.hooks.addAction(
          "frontend/element_ready/" + name + ".default",
          function ($element) {
            elementorFrontend.elementsHandler.addHandler(ListStack, {
              $element: $element,
            });
          },
        );
      },
    );
  });
})(jQuery);

/**
 * Minimal List — Template Five (Launch Countdown).
 *
 * Keeps each row's flip-clock ticking. The template renders the starting values and the
 * state (counting / live / ended), so this only moves them on: once a second it re-reads
 * every `.efpe-countdown[data-start]` row, which also picks up rows that arrive later
 * through pagination, filters or the Elementor editor, and does nothing on pages without one.
 * As in Eventful 2.5.0.
 */
(function () {
  "use strict";

  var DAY = 86400,
    HOUR = 3600,
    MINUTE = 60,
    FUSE_WINDOW = 30 * DAY;

  function pad(value) {
    return value < 10 ? "0" + value : String(value);
  }

  function setText(row, unit, value) {
    var node = row.querySelector('.event__clock-value[data-unit="' + unit + '"]');
    if (node && node.textContent !== value) {
      node.textContent = value;
    }
  }

  function tick() {
    var rows = document.querySelectorAll(".efpe-countdown[data-start]");
    if (!rows.length) {
      return;
    }
    var now = Math.floor(Date.now() / 1000);

    for (var i = 0; i < rows.length; i++) {
      var row = rows[i];
      var start = parseInt(row.getAttribute("data-start"), 10) || 0;
      var end = parseInt(row.getAttribute("data-end"), 10) || start;
      var state = !start || now > end ? "ended" : now >= start ? "live" : "counting";

      if (row.getAttribute("data-state") !== state) {
        row.setAttribute("data-state", state);
      }
      if (state !== "counting") {
        row.style.setProperty("--fuse", "1");
        if (state === "ended") {
          setText(row, "d", "0");
          setText(row, "h", "00");
          setText(row, "m", "00");
          setText(row, "s", "00");
        }
        continue;
      }

      var left = start - now;
      setText(row, "d", String(Math.floor(left / DAY)));
      setText(row, "h", pad(Math.floor((left % DAY) / HOUR)));
      setText(row, "m", pad(Math.floor((left % HOUR) / MINUTE)));
      setText(row, "s", pad(left % MINUTE));
      row.style.setProperty("--fuse", String(Math.max(0.03, 1 - Math.min(left, FUSE_WINDOW) / FUSE_WINDOW)));
    }
  }

  // Loaded once per page; guard against a second copy (both Eventful for Elementor plugins).
  if (window.efpeCountdownTicking) {
    return;
  }
  window.efpeCountdownTicking = true;
  tick();
  window.setInterval(tick, 1000);
})();
