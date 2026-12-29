(function ($) {
    'use strict';

    /**
     * Locks Pro-only choices in the Elementor widget panel.
     *
     * Two rules govern this file:
     *
     * 1. It is read-only with respect to control values. It disables and styles Pro
     *    options so they cannot be picked, but never writes a value or fires a
     *    `change` event — Elementor's control views listen for those and write
     *    straight to the model, which re-renders the section and swallows whatever
     *    the user was clicking at the time.
     *
     * 2. It never assumes the panel is rendered. This script is enqueued on
     *    `elementor/editor/before_enqueue_scripts`, long before Elementor renders
     *    the panel, and sections re-render constantly as controls are shown and
     *    hidden. So every Pro option is locked from several independent angles:
     *    a sweep on load, a MutationObserver on <body>, and — most importantly —
     *    a lazy lock on the interaction that precedes any dropdown opening. The
     *    lazy path is what makes this correct regardless of render timing.
     *
     * Enforcement itself does not live here. Any Pro value that reaches the server
     * by any route is neutralised by
     * EventfulForElementorFunctions::eventful_for_elementor_restrict_free_settings(),
     * so a programmatic selection still cannot activate a Pro feature.
     */

    var lockTimer;

    // True when an <option>/data item represents a Pro-only choice.
    function isProText(text) {
        return typeof text === 'string' && text.indexOf('(Pro)') !== -1;
    }

    // Disable every option whose label contains "(Pro)" within a given scope.
    // Always re-applies rather than skipping already-tagged nodes: Select2 and
    // Elementor both recycle option elements, and a stale class must never be
    // taken as proof that `disabled` is still set.
    function disableProOptions($scope) {
        $scope.find('select option').each(function () {
            if (!isProText($(this).text())) {
                return;
            }
            this.disabled = true;
            this.classList.add('efpe-pro-option');
        });
    }

    function lockProFields() {
        var $panel = $('#elementor-panel');

        // Disable (Pro) options inside select controls.
        disableProOptions($panel);

        // Style labels that contain (Pro) — covers checkbox / radio / switcher controls.
        $panel.find('.elementor-control-field label').filter(function () {
            return isProText($(this).text());
        }).addClass('efpe-pro-label')
            .find('input').prop('disabled', true);
    }

    function scheduleLock() {
        clearTimeout(lockTimer);
        lockTimer = setTimeout(lockProFields, 150);
    }

    // Lazy lock: runs on the interaction that precedes a dropdown opening, so a
    // native <select> is always disabled before its list can be shown — even if
    // the control was rendered after the last sweep. `mousedown` fires before the
    // browser opens the list; `focusin`/`keydown` cover keyboard access.
    $(document).on('mousedown focusin keydown', '#elementor-panel select', function () {
        disableProOptions($(this).closest('.elementor-control'));
    });

    // Select2 renders its dropdown fresh on open. Disable the Pro options the
    // moment it starts opening so they are locked before the results are built
    // (covers multi-selects like Replace With and Social Share).
    $(document).on('select2:opening', '#elementor-panel select', function () {
        disableProOptions($(this).closest('.elementor-control'));
    });

    // Once the dropdown is open, tag its rendered Pro rows as disabled so they
    // look and behave exactly like the greyed-out Pro options in Zoom Effect,
    // regardless of how Select2 reflected the underlying option state.
    $(document).on('select2:open', '#elementor-panel select', function () {
        $('.select2-container--open .select2-results__option').each(function () {
            if (isProText($(this).text())) {
                $(this).attr('aria-disabled', 'true').addClass('efpe-pro-option');
            }
        });
    });

    // Veto selecting a Pro option. `select2:selecting` fires before the choice is
    // committed, so preventing it leaves the control's existing value untouched —
    // no value is written and no change event is emitted.
    $(document).on('select2:selecting', '#elementor-panel select', function (e) {
        var data = e.params && e.params.args ? e.params.args.data : null;
        var text = data ? data.text : '';
        if (isProText(text) || (data && data.element && $(data.element).hasClass('efpe-pro-option'))) {
            e.preventDefault();
            var instance = $(this).data('select2');
            if (instance && typeof instance.close === 'function') {
                instance.close();
            }
        }
    });

    // Last line of defence for pointer input: swallow any click that lands on a
    // Pro row before it can reach Select2's own handlers. Capture phase, so it
    // runs ahead of every listener bound later on the way down.
    document.addEventListener('click', function (e) {
        var target = e.target;
        if (!target || !target.closest) {
            return;
        }
        if (target.closest('.efpe-pro-option') || target.closest('[aria-disabled="true"].select2-results__option')) {
            e.stopPropagation();
            e.preventDefault();
        }
    }, true);

    // Re-apply when new controls render (panel boot, tab switch, section expand,
    // repeater row added, …). Observed on <body> because #elementor-panel-inner
    // does not exist yet when this script runs — observing it directly silently
    // does nothing. Only `childList` is watched and the lock changes nothing but
    // properties and classes, so this cannot feed itself.
    var observer = new MutationObserver(scheduleLock);

    function startObserving() {
        if (document.body) {
            observer.observe(document.body, { childList: true, subtree: true });
        }
        lockProFields();
    }

    $(window).on('elementor:init', function () {
        elementor.hooks.addAction('panel/open_editor/widget', scheduleLock);
    });

    $(document).ready(startObserving);

})(jQuery);

/**
 * Hide the Style tab while a widget is set to Pre-made Templates.
 *
 * The Style controls all target the Custom template's markup (`.eventful__item--title`,
 * `.eventful__item__content`, …), which the ready-made designs do not render, so the tab
 * has nothing to act on there. This only toggles the visibility of the tab button — no
 * control is read, written or unregistered, so saved settings and the rendered output are
 * completely unaffected.
 */
(function ($) {
    'use strict';

    var WIDGETS = [
        'eventful-event-grid-widget',
        'eventful-event-list-widget',
        'eventful-event-carousel-widget'
    ];

    var HIDDEN = 'efpe-tab-hidden';
    var settingsModel = null;
    var timer;

    function $tab(slug) {
        return $('#elementor-panel').find('.elementor-panel-navigation-tab.elementor-tab-control-' + slug);
    }

    function apply() {
        var $style = $tab('style');

        if (!$style.length) {
            return;
        }

        var hide = !!settingsModel && 'pre-made' === settingsModel.get('template_style');

        // Only touch the DOM on a real state change: the MutationObserver below watches
        // <body>, so an unconditional write here would keep waking itself up.
        if ($style.hasClass(HIDDEN) !== hide) {
            $style.toggleClass(HIDDEN, hide);
        }

        // Never leave the user stranded on a tab that just disappeared.
        if (hide && $style.hasClass('elementor-active')) {
            $tab('content').trigger('click');
        }
    }

    function scheduleApply() {
        clearTimeout(timer);
        timer = setTimeout(apply, 150);
    }

    $(window).on('elementor:init', function () {
        elementor.hooks.addAction('panel/open_editor/widget', function (panel, model) {
            if (settingsModel) {
                settingsModel.off('change:template_style', apply);
                settingsModel = null;
            }

            $tab('style').removeClass(HIDDEN);

            if (!model || -1 === $.inArray(model.get('widgetType'), WIDGETS)) {
                return;
            }

            settingsModel = model.get('settings');

            if (!settingsModel) {
                return;
            }

            settingsModel.on('change:template_style', apply);
            apply();
            // The panel navigation is rendered immediately after this hook fires.
            scheduleApply();
        });
    });

    // The panel re-renders as sections open and close; re-assert the state when it does.
    $(document).ready(function () {
        if (document.body) {
            new MutationObserver(scheduleApply).observe(document.body, { childList: true, subtree: true });
        }
    });

})(jQuery);

/**
 * Eventful Pro layouts in the widget panel.
 *
 * The locked tiles themselves come from PHP (`promotionWidgets`), which is what puts the
 * padlock on them. Clicking one makes Elementor open its promotion card, and that card
 * reads `ctaUrl`, `ctaText`, `title` and `content` from the event it is given, falling back
 * to Elementor's own "upgrade to Elementor Pro" copy only when they are missing. Filling
 * them in here means the card offers Eventful Pro instead — without touching the promotion
 * shown for any other plugin's widgets, and without the site-wide promotion filters, which
 * Elementor restricts to elementor.com links anyway.
 *
 * This runs while the editor's scripts load, before Elementor builds its promotions app on
 * `elementor:init`, so the listener is in place by the first click.
 */
(function () {
    'use strict';

    if ('undefined' === typeof efpeProPromotions || !efpeProPromotions.widgets) {
        return;
    }

    document.addEventListener('widget-promotion:open', function (event) {
        var detail = event.detail;

        if (!detail) {
            return;
        }

        var promo = efpeProPromotions.widgets[detail.widgetType];

        if (!promo) {
            return;
        }

        detail.title = promo.title;
        detail.content = promo.content;
        detail.ctaUrl = efpeProPromotions.ctaUrl;
        detail.ctaText = efpeProPromotions.ctaText;
        // These are not Elementor Pro widgets, so Elementor's own Pro badge is left off.
        detail.hideProTag = true;
    });
})();
