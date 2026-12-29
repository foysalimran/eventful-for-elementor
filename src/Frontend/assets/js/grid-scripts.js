(function ($) {
  $(window).on("elementor/frontend/init", function () {
    // Named so more than one widget can share it — the Minimal List behaves exactly like
    // the Grid here (same filtering, pagination and same-height handling).
    var efe_widget_handler = function (scope, $) {
        var eventful_for_elementor_myScript = function () {
          if ($(".ta-efpe-section").length > 0) {
            $(scope)
              .find(".ta-efpe-section")
              .each(function () {
                var eventful_for_elementor_container = $(this),
                  eventful_for_elementor_container_id =
                    eventful_for_elementor_container.attr("id"),
                  EFPE_Wrapper_ID = "#" + eventful_for_elementor_container_id,
                  pc_sid = $(EFPE_Wrapper_ID).data("sid"),
                  pc_pagination = $(EFPE_Wrapper_ID).data("pagination"),
                  post_per_page = $(EFPE_Wrapper_ID).data("post_per_page"),
                  eventful_for_elementor_settings = $(EFPE_Wrapper_ID).data(
                    "eventful_for_elementor_settings",
                  ),
                  eventful_for_elementor_post_limit = $(EFPE_Wrapper_ID).data(
                    "eventful_for_elementor_post_limit",
                  ),
                  efpeAccordion = $(
                    "#" + eventful_for_elementor_container_id + " .ta-collapse",
                  ),
                  ajaxurl = ta_eventful_for_elementor.ajaxurl,
                  nonce = ta_eventful_for_elementor.nonce;
                $(
                  ".ta-overlay.ta-efpe-post,.ta-content-box.ta-efpe-post",
                  EFPE_Wrapper_ID,
                ).on("mouseover", function () {
                  $(this)
                    .find(
                      ".eventful__item__content.animated:not(.eventful_for_elementor_hover)",
                    )
                    .addClass("eventful_for_elementor_hover");
                });

                function eventful_for_elementor_item_same_height() {
                  var maxHeight = 0;
                  $(
                    EFPE_Wrapper_ID +
                      ".eventful_for_elementor_same_height .item",
                  ).each(function () {
                    if ($(this).find(".ta-efpe-post").height() > maxHeight) {
                      maxHeight = $(this).find(".ta-efpe-post").height();
                    }
                  });
                  $(
                    EFPE_Wrapper_ID +
                      ".eventful_for_elementor_same_height .ta-efpe-post",
                  ).height(maxHeight);
                }
                if (
                  $(
                    EFPE_Wrapper_ID + ".eventful_for_elementor_same_height",
                  ).hasClass("efpe-filter-wrapper")
                ) {
                  eventful_for_elementor_item_same_height();
                }

                // Ajax Action for Live filter.
                var keyword = "",
                  orderby = "",
                  taxonomy = "",
                  order = "",
                  term_id = "",
                  page = "",
                  eventful_for_elementor_lang = $(EFPE_Wrapper_ID).data("lang");
                var author_id = "",
                  custom_field_key = "",
                  custom_field_value = "",
                  eventful_for_elementor_hash_url = Array(),
                  eventful_for_elementor_last_filter = "",
                  custom_fields_array = Array(),
                  is_pagination_url_change = true;
                function eventful_for_elementor_ajax_action(
                  selected_term_list = null,
                ) {
                  jQuery.ajax({
                    url: ajaxurl,
                    type: "POST",
                    data: {
                      page: page,
                      id: pc_sid,
                      pagination_type: pc_pagination,
                      post_per_page: post_per_page,
                      eventful_for_elementor_settings:
                        eventful_for_elementor_settings,
                      eventful_for_elementor_post_limit:
                        eventful_for_elementor_post_limit,
                      action: "eventful_for_elementor_event_order",
                      author_id: author_id,
                      lang: eventful_for_elementor_lang,
                      order: order,
                      keyword: keyword,
                      orderby: orderby,
                      taxonomy: taxonomy,
                      term_id: term_id,
                      nonce: nonce,
                      term_list: selected_term_list,
                      custom_fields_array: custom_fields_array,
                    },
                    success: function (data) {
                      var $data = window.efpe_no_events(
                        EFPE_Wrapper_ID,
                        $(data),
                      );
                      var $newElements = $data;

                      if ($(EFPE_Wrapper_ID).hasClass("efpe-masonry")) {
                        var $post_wrapper = $(".ta_efpe", EFPE_Wrapper_ID);
                        $post_wrapper.masonry("destroy");
                        $post_wrapper
                          .html($newElements)
                          .imagesLoaded(function () {
                            $post_wrapper.masonry();
                          });
                      } else if (
                        $(EFPE_Wrapper_ID).hasClass("efpe-filter-wrapper")
                      ) {
                        $(
                          ".ta_efpe, .efpe-timeline-grid, .ta-efpe-collapse, .table-responsive tbody",
                          EFPE_Wrapper_ID,
                        ).html($newElements);
                        $grid
                          .append($newElements)
                          .isotope("appended", $newElements)
                          .imagesLoaded(function () {
                            $grid.isotope("layout");
                          });
                        eventful_for_elementor_item_same_height();
                      } else {
                        var $newElements = $data.css({
                          opacity: 0,
                        });
                        $(
                          ".ta_efpe, .efpe-timeline-grid, .ta-efpe-collapse, .table-responsive tbody",
                          EFPE_Wrapper_ID,
                        ).html($newElements);
                        if (efpeAccordion.length > 0) {
                          efpeAccordion.accordion("refresh");
                          if (accordion_mode === "multi-open") {
                            efpeAccordion
                              .find(".efpe-collapse-header")
                              .next()
                              .slideDown();
                            efpeAccordion
                              .find(".efpe-collapse-header .fa")
                              .removeClass("fa-plus")
                              .addClass("fa-minus");
                          }
                        }
                        var $newElements = $data.css({
                          opacity: 1,
                        });
                      }
                      eventful_for_elementor_lazyload();
                    },
                  });
                }

                // Pagination.
                function eventful_for_elementor_pagination_action(
                  selected_term_list = null,
                ) {
                  var LoadMoreText = $(
                    ".ta-efpe-pagination-data",
                    EFPE_Wrapper_ID,
                  ).data("loadmoretext");
                  var EndingMessage = $(
                    ".ta-efpe-pagination-data",
                    EFPE_Wrapper_ID,
                  ).data("endingtext");
                  jQuery.ajax({
                    url: ajaxurl,
                    type: "POST",
                    data: {
                      page: page,
                      id: pc_sid,
                      pagination_type: pc_pagination,
                      post_per_page: post_per_page,
                      eventful_for_elementor_settings:
                        eventful_for_elementor_settings,
                      eventful_for_elementor_post_limit:
                        eventful_for_elementor_post_limit,
                      action: "event_pagination_bar",
                      author_id: author_id,
                      order: order,
                      lang: eventful_for_elementor_lang,
                      keyword: keyword,
                      orderby: orderby,
                      taxonomy: taxonomy,
                      term_id: term_id,
                      term_list: selected_term_list,
                      custom_fields_array: custom_fields_array,
                      nonce: nonce,
                    },

                    success: function (data) {
                      var $data = $(data);
                      var $newElements = $data;
                      $(
                        ".efpe-post-pagination.efpe-on-desktop:not(.no_ajax)",
                        EFPE_Wrapper_ID,
                      ).html($newElements);
                      if (
                        Pagination_Type == "ajax_load_more"
                      ) {
                        $(".efpe-load-more", EFPE_Wrapper_ID)
                          .removeClass("finished")
                          .removeClass("efpe-hide")
                          .html(
                            '<button efpe-processing="0">' +
                              LoadMoreText +
                              "</button>",
                          );
                      }
                      if (
                        !$(".efpe-post-pagination a", EFPE_Wrapper_ID).length
                      ) {
                        $(".efpe-load-more", EFPE_Wrapper_ID)
                          .show()
                          .html(EndingMessage);
                      }
                      eventful_for_elementor_lazyload();
                    },
                    error: function (jqXHR, exception) {
                      var msg = "";
                      if (jqXHR.status === 0) {
                        msg = "Not connect.\n Verify Network.";
                      } else if (jqXHR.status == 404) {
                        msg = "Requested page not found. [404]";
                      } else if (jqXHR.status == 500) {
                        msg = "Internal Server Error [500].";
                      } else if (exception === "parsererror") {
                        msg = "Requested JSON parse failed.";
                      } else if (exception === "timeout") {
                        msg = "Time out error.";
                      } else if (exception === "abort") {
                        msg = "Ajax request aborted.";
                      } else {
                        msg = "Uncaught Error.\n" + jqXHR.responseText;
                      }
                      $("#post").html(msg);
                    },
                  });
                }

                // Live filter button reset on ajax call.
                function eventful_for_elementor_live_filter_reset(
                  selected_term_list = null,
                ) {
                  // Show reset button when any filter is active
                  var hasActiveFilter =
                    keyword !== "" ||
                    (selected_term_list && selected_term_list.length > 0) ||
                    author_id !== "" ||
                    custom_fields_array.length > 0;
                  if (hasActiveFilter) {
                    $(".reset_search_filter", EFPE_Wrapper_ID).show();
                  } else {
                    $(".reset_search_filter", EFPE_Wrapper_ID).hide();
                  }

                  jQuery.ajax({
                    url: ajaxurl,
                    type: "POST",
                    data: {
                      page: page,
                      id: pc_sid,
                      pagination_type: pc_pagination,
                      post_per_page: post_per_page,
                      eventful_for_elementor_settings:
                        eventful_for_elementor_settings,
                      eventful_for_elementor_post_limit:
                        eventful_for_elementor_post_limit,
                      action: "eventful_for_elementor_live_filter_reset",
                      author_id: author_id,
                      order: order,
                      lang: eventful_for_elementor_lang,
                      keyword: keyword,
                      orderby: orderby,
                      taxonomy: taxonomy,
                      term_id: term_id,
                      term_list: selected_term_list,
                      last_filter: eventful_for_elementor_last_filter,
                      custom_fields_array: custom_fields_array,
                      nonce: nonce,
                    },
                    success: function (data) {
                      var $data = $(data);
                      var $newElements = $data.animate({
                        opacity: 0.5,
                      });
                      $(".efpe-filter-bar", EFPE_Wrapper_ID).html($newElements);
                      custom_field_filter_slider();
                      $newElements.animate({
                        opacity: 1,
                      });
                    },
                  });
                }
                // Update Hash url array.
                function eventful_for_elementor_hash_update_arr(
                  eventful_for_elementor_filter_keyword,
                  filter_arr,
                  key,
                ) {
                  if (eventful_for_elementor_hash_url.length > 0) {
                    eventful_for_elementor_hash_url.forEach(function (row) {
                      if (
                        $.inArray(
                          eventful_for_elementor_filter_keyword,
                          row.eventful_for_elementor_filter_keyword,
                        )
                      ) {
                        row[key] = eventful_for_elementor_filter_keyword;
                      } else {
                        eventful_for_elementor_hash_url.push(filter_arr);
                      }
                    });
                  } else {
                    eventful_for_elementor_hash_url.push(filter_arr);
                  }
                  return eventful_for_elementor_hash_url;
                }
                // On normal pagination go to current shortcode.
                var url_hash = window.location.search;
                if (url_hash.indexOf("paged") >= 0) {
                  var s_id = /paged(\w+)/.exec(url_hash)[1];
                  var spscurrent_id = document.getElementById(
                    "eventful_for_elementor_wrapper-" + s_id,
                  );
                  spscurrent_id.scrollIntoView();
                }
                // Update url.
                var selected_term_list = Array();
                function eventful_for_elementor_update_url() {
                  var p_search = window.location.search;
                  if (p_search.indexOf("page_id") >= 0) {
                    var eventful_for_elementor_page = /page_id\=(\d+)/.exec(
                      p_search,
                    )[1];
                    var eventful_for_elementor_url =
                      "?page_id=" + eventful_for_elementor_page + "&";
                  } else {
                    var eventful_for_elementor_url = "&";
                  }
                  if (eventful_for_elementor_hash_url.length > 0) {
                    $.map(
                      eventful_for_elementor_hash_url,
                      function (value, index) {
                        $.map(value, function (value2, index2) {
                          if (
                            value2 == "all" ||
                            value2 == "none" ||
                            value2 == "" ||
                            value2 == "page"
                          ) {
                            eventful_for_elementor_url += "";
                          } else {
                            eventful_for_elementor_url +=
                              "eventful_for_elementor_" +
                              index2 +
                              "=" +
                              value2 +
                              "&";
                          }
                        });
                      },
                    );
                  }
                  if (selected_term_list.length > 0) {
                    var term_total_length = selected_term_list.length;
                    $.map(selected_term_list, function (value, index) {
                      if (value.term_id == "all" || value.term_id == "") {
                        eventful_for_elementor_url += "";
                      } else {
                        if (index == term_total_length - 1) {
                          eventful_for_elementor_url +=
                            "tx_" + value.taxonomy + "=" + value.term_id + "";
                        } else {
                          eventful_for_elementor_url +=
                            "tx_" + value.taxonomy + "=" + value.term_id + "&";
                        }
                      }
                    });
                  }
                  if (custom_fields_array.length > 0) {
                    var meta_field_total_length = custom_fields_array.length;
                    $.map(custom_fields_array, function (value, index) {
                      //  if (index == meta_field_total_length - 1) {
                      eventful_for_elementor_url +=
                        "cf" +
                        value.custom_field_key +
                        "=" +
                        value.custom_field_value +
                        "&";
                      // }
                    });
                  }
                  if (
                    eventful_for_elementor_hash_url.length < 0 ||
                    selected_term_list.length < 0
                  ) {
                    eventful_for_elementor_url = "";
                  }
                  if (eventful_for_elementor_url.length > 1) {
                    var slf = "";
                    if (eventful_for_elementor_last_filter.length > 0) {
                      var slf = "&slf=" + eventful_for_elementor_last_filter;
                    }

                    eventful_for_elementor_url =
                      "?efpe=" + pc_sid + slf + eventful_for_elementor_url;

                    history.pushState(
                      null,
                      null,
                      encodeURI(eventful_for_elementor_url) +
                        (window.efpe_foreign_query ? window.efpe_foreign_query("&") : ""),
                    );
                  } else {
                    var uri = window.location.toString();
                    if (uri.indexOf("?") > 0) {
                      var clean_uri =
                        uri.substring(0, uri.indexOf("?")) +
                        (window.efpe_foreign_query ? window.efpe_foreign_query("?") : "");
                      window.history.replaceState(
                        {},
                        document.title,
                        clean_uri,
                      );
                    }
                  }
                }

                function custom_field_filter_slider() {
                  $(EFPE_Wrapper_ID + " .efpe-custom-field-filter-slider").each(
                    function () {
                      var _that = $(this);
                      var _input = _that.find(".efpe-input");
                      var custom_field_key = _input.attr("name");
                      var _min = _input.data("min");
                      var _crmin = _input.data("crmin");
                      var _crmax = _input.data("crmax");
                      var _max = _input.data("max");
                      _that.find(".efpe-slider").slider({
                        range: true,
                        min: _crmin,
                        max: _crmax,
                        values: [_min, _max],
                        slide: function (event, ui) {
                          _input.val(ui.values[0] + " - " + ui.values[1]);
                        },
                        stop: function (event, ui) {
                          _input.data("max", ui.values[1]);

                          custom_field_value =
                            ui.values[0] + " " + ui.values[1];
                          custom_fields_array.push({
                            custom_field_key,
                            custom_field_value,
                          });
                          custom_fields_array.map(function (person) {
                            if (person.custom_field_key === custom_field_key) {
                              person.custom_field_value = custom_field_value;
                            }
                          });
                          custom_fields_array = $.grep(
                            custom_fields_array,
                            function (e, i) {
                              return e.custom_field_value.length;
                            },
                          );
                          custom_fields_array = custom_fields_array
                            .map(JSON.stringify)
                            .reverse() // convert to JSON string the array content, then reverse it (to check from end to beginning)
                            .filter(function (item, index, arr) {
                              return arr.indexOf(item, index + 1) === -1;
                            }) // check if there is any occurrence of the item in whole array
                            .reverse()
                            .map(JSON.parse);
                          eventful_for_elementor_update_url();
                          eventful_for_elementor_last_filter = custom_field_key;
                          eventful_for_elementor_ajax_action(
                            selected_term_list,
                          );
                          eventful_for_elementor_live_filter_reset(
                            selected_term_list,
                          );
                        },
                      });
                    },
                  );
                }
                custom_field_filter_slider();
                // Ajax post search.
                $("input.efpe-search-field", EFPE_Wrapper_ID).on(
                  "keyup",
                  function () {
                    var that = $(this);
                    keyword = that.val();
                    eventful_for_elementor_last_filter = "keyword";
                    var eventful_for_elementor_search_arr = {
                      keyword,
                      keyword,
                    };
                    eventful_for_elementor_live_filter_reset(
                      selected_term_list,
                    );
                    eventful_for_elementor_hash_update_arr(
                      keyword,
                      eventful_for_elementor_search_arr,
                      "keyword",
                    );
                    eventful_for_elementor_update_url();
                    eventful_for_elementor_ajax_action(selected_term_list);
                    eventful_for_elementor_pagination_action(
                      selected_term_list,
                    );
                    is_pagination_url_change = false;
                    eventful_for_elementor_hash_update_arr(
                      "page",
                      { page: "" },
                      "page",
                    );
                    eventful_for_elementor_update_url();
                  },
                );

                // Reset search filter button (clears all active filters).
                $(EFPE_Wrapper_ID).on(
                  "click",
                  ".reset_search_filter",
                  function (e) {
                    e.preventDefault();
                    $("input.efpe-search-field", EFPE_Wrapper_ID).val("");
                    keyword = "";
                    author_id = "";
                    order = "";
                    orderby = "";
                    custom_fields_array = [];
                    eventful_for_elementor_last_filter = "keyword";
                    selected_term_list = [];
                    eventful_for_elementor_live_filter_reset(
                      selected_term_list,
                    );
                    eventful_for_elementor_hash_update_arr(
                      "",
                      { keyword: "" },
                      "keyword",
                    );
                    eventful_for_elementor_update_url();
                    eventful_for_elementor_ajax_action(selected_term_list);
                    eventful_for_elementor_pagination_action(
                      selected_term_list,
                    );
                    is_pagination_url_change = false;
                    eventful_for_elementor_hash_update_arr(
                      "page",
                      { page: "" },
                      "page",
                    );
                    eventful_for_elementor_update_url();
                  },
                );

                // Event order by.
                $(".efpe-order-by", EFPE_Wrapper_ID).on("change", function () {
                  var that;
                  $(this)
                    .find("option:selected, input:radio:checked")
                    .each(function () {
                      that = $(this);
                      orderby = that.val();
                    });
                  var orerbyarr = { orderby, orderby };
                  eventful_for_elementor_hash_update_arr(
                    orderby,
                    orerbyarr,
                    "orderby",
                  );
                  eventful_for_elementor_update_url();
                  eventful_for_elementor_ajax_action(selected_term_list);
                  eventful_for_elementor_pagination_action(selected_term_list);
                  eventful_for_elementor_hash_update_arr(
                    "page",
                    { page: "" },
                    "page",
                  );
                  eventful_for_elementor_update_url();
                });

                function eventful_for_elementor_filter_push(myarr, item) {
                  var found = false;
                  var i = 0;
                  while (i < myarr.length) {
                    if (myarr[i] === item) {
                      // Do the logic (delete or replace)
                      found = true;
                      break;
                    }
                    i++;
                  }
                  // Add the item
                  if (!found) myarr.push(item);
                  return myarr;
                }

                // Pre Filter Init.
                var tax_list = Array();
                $(".efpe-filter-by", EFPE_Wrapper_ID)
                  .find("option:selected, input:radio:checked")
                  .each(function () {
                    term_id = $(this).val();
                    taxonomy = $(this).data("taxonomy");
                    var selected_tax_length = selected_term_list.length;
                    if (selected_tax_length > 0) {
                      var selected_tax =
                        selected_term_list[selected_tax_length - 1]["taxonomy"];
                      selected_term_list.map(function (person) {
                        if (person.taxonomy === taxonomy) {
                          person.term_id = term_id;
                        }
                      });
                      // if ($.inArray(taxonomy, tax_list) == -1) {
                      selected_term_list.push({
                        taxonomy,
                        term_id,
                      });
                      //  }
                      if (
                        selected_term_list[selected_tax_length - 1][
                          "term_id"
                        ] == "all" &&
                        selected_tax === taxonomy
                      ) {
                        tax_list = tax_list.filter(function (val) {
                          return val !== taxonomy;
                        });
                      } else {
                        tax_list = eventful_for_elementor_filter_push(
                          tax_list,
                          taxonomy,
                        );
                      }
                      selected_term_list = $.grep(
                        selected_term_list,
                        function (e, i) {
                          return e.term_id != "all";
                        },
                      );
                    } else {
                      selected_term_list.push({
                        taxonomy,
                        term_id,
                      });
                      selected_term_list = $.grep(
                        selected_term_list,
                        function (e, i) {
                          return e.term_id != "all";
                        },
                      );
                      tax_list = Array(taxonomy);
                    }
                  });
                $(".efpe-author-filter", EFPE_Wrapper_ID)
                  .find("option:selected, input:radio:checked")
                  .each(function () {
                    that = $(this);
                    author_id = that.val();
                  });
                $(".efpe-order", EFPE_Wrapper_ID)
                  .find("option:selected, input:radio:checked")
                  .each(function () {
                    that = $(this);
                    order = $(this).val();
                  });
                $(".efpe-order-by", EFPE_Wrapper_ID)
                  .find("option:selected, input:radio:checked")
                  .each(function () {
                    that = $(this);
                    orderby = that.val();
                  });
                $("input.efpe-search-field", EFPE_Wrapper_ID).each(function () {
                  var that = $(this);
                  keyword = that.val();
                });
                $(".efpe-filter-by-checkbox", EFPE_Wrapper_ID).each(
                  function () {
                    var current_tax = $(this).data("taxonomy");
                    var term_ids = "";
                    $(this)
                      .find(
                        "input[name='" + current_tax + "']:checkbox:checked",
                      )
                      .each(function () {
                        term_ids += $(this).val() + ",";
                        taxonomy = $(this).data("taxonomy");
                      });
                    term_id = term_ids.replace(/,(?=\s*$)/, "");
                    selected_term_list.map(function (person) {
                      if (person.taxonomy === current_tax) {
                        person.term_id = term_id;
                      }
                    });
                    selected_term_list.push({
                      taxonomy,
                      term_id,
                    });
                  },
                );
                selected_term_list = $.grep(
                  selected_term_list,
                  function (e, i) {
                    return e.term_id.length;
                  },
                );
                // Custom field filter.
                $(".efpe-custom-field-filter", EFPE_Wrapper_ID).each(
                  function () {
                    $(this)
                      .find("option:selected, input:radio:checked")
                      .each(function () {
                        custom_field_key = $(this).attr("name");
                        custom_field_value = $(this).val();
                        custom_fields_array.map(function (person) {
                          if (person.custom_field_key === custom_field_key) {
                            person.custom_field_value = custom_field_value;
                          }
                        });
                        custom_fields_array.push({
                          custom_field_key,
                          custom_field_value,
                        });
                      });
                  },
                );
                selected_term_list = selected_term_list
                  .map(JSON.stringify)
                  .reverse() // convert to JSON string the array content, then reverse it (to check from end to beginning)
                  .filter(function (item, index, arr) {
                    return arr.indexOf(item, index + 1) === -1;
                  }) // check if there is any occurence of the item in whole array
                  .reverse()
                  .map(JSON.parse);
                // Filter by checkbox.
                $(EFPE_Wrapper_ID).on(
                  "change",
                  ".efpe-filter-by-checkbox",
                  function (e) {
                    e.stopPropagation();
                    e.preventDefault();
                    $(".efpe-filter-by-checkbox", EFPE_Wrapper_ID).each(
                      function () {
                        var current_tax = $(this).data("taxonomy");
                        var term_ids = "";
                        $(this)
                          .find(
                            "input[name='" +
                              current_tax +
                              "']:checkbox:checked",
                          )
                          .each(function () {
                            term_ids += $(this).val() + ",";
                            taxonomy = $(this).data("taxonomy");
                          });
                        term_id = term_ids.replace(/,(?=\s*$)/, "");
                        selected_term_list.map(function (person) {
                          if (person.taxonomy === current_tax) {
                            person.term_id = term_id;
                          }
                        });
                        selected_term_list.push({
                          taxonomy,
                          term_id,
                        });
                      },
                    );
                    selected_term_list = $.grep(
                      selected_term_list,
                      function (e, i) {
                        return e.term_id.length;
                      },
                    );
                    selected_term_list = selected_term_list
                      .map(JSON.stringify)
                      .reverse() // convert to JSON string the array content, then reverse it (to check from end to beginning)
                      .filter(function (item, index, arr) {
                        return arr.indexOf(item, index + 1) === -1;
                      }) // check if there is any occurence of the item in whole array
                      .reverse()
                      .map(JSON.parse);
                    var term_ids = "";
                    $(this)
                      .find("input:checkbox:checked")
                      .each(function () {
                        term_ids += $(this).val() + ",";
                        taxonomy = $(this).data("taxonomy");
                      });
                    taxonomy = $(this).data("taxonomy");
                    term_id = term_ids.replace(/,(?=\s*$)/, "");
                    if (term_id.length > 0) {
                      eventful_for_elementor_last_filter = taxonomy;
                    } else {
                      eventful_for_elementor_last_filter =
                        eventful_for_elementor_last_filter;
                    }
                    eventful_for_elementor_hash_update_arr(
                      "page",
                      { page: "" },
                      "page",
                    );
                    eventful_for_elementor_update_url();
                    eventful_for_elementor_live_filter_reset(
                      selected_term_list,
                    );
                    eventful_for_elementor_ajax_action(selected_term_list);
                    eventful_for_elementor_pagination_action(
                      selected_term_list,
                    );
                  },
                );

                // Filter by custom field.
                $(EFPE_Wrapper_ID).on(
                  "change",
                  ".efpe-custom-field-filter",
                  function (e) {
                    e.stopPropagation();
                    e.preventDefault();
                    $(".efpe-custom-field-filter", EFPE_Wrapper_ID).each(
                      function () {
                        $(this)
                          .find("option:selected, input:radio:checked")
                          .each(function () {
                            custom_field_key = $(this).attr("name");
                            custom_field_value = $(this).val();
                            custom_fields_array.map(function (person) {
                              if (
                                person.custom_field_key === custom_field_key
                              ) {
                                person.custom_field_value = custom_field_value;
                              }
                            });
                            custom_fields_array.push({
                              custom_field_key,
                              custom_field_value,
                            });
                          });
                      },
                    );
                    eventful_for_elementor_last_filter = $(this)
                      .find("option:selected, input:radio:checked")
                      .attr("name");
                    custom_fields_array = $.grep(
                      custom_fields_array,
                      function (e, i) {
                        return e.custom_field_value != "all";
                      },
                    );
                    custom_fields_array = custom_fields_array
                      .map(JSON.stringify)
                      .reverse() // convert to JSON string the array content, then reverse it (to check from end to beginning)
                      .filter(function (item, index, arr) {
                        return arr.indexOf(item, index + 1) === -1;
                      }) // check if there is any occurence of the item in whole array
                      .reverse()
                      .map(JSON.parse);
                    eventful_for_elementor_ajax_action(selected_term_list);
                    eventful_for_elementor_pagination_action(
                      selected_term_list,
                    );
                    eventful_for_elementor_live_filter_reset(
                      selected_term_list,
                    );
                    eventful_for_elementor_update_url();
                  },
                );
                // Filter by checkbox custom field.
                $(EFPE_Wrapper_ID).on(
                  "change",
                  ".efpe-custom-field-filter-checkbox",
                  function (e) {
                    e.stopPropagation();
                    e.preventDefault();
                    $(
                      ".efpe-custom-field-filter-checkbox",
                      EFPE_Wrapper_ID,
                    ).each(function () {
                      var custom_field_key = $(this)
                        .find("input:checkbox")
                        .attr("name");
                      var custom_field_value = "";
                      $(this)
                        .find(
                          "input[name='" +
                            custom_field_key +
                            "']:checkbox:checked",
                        )
                        .each(function () {
                          custom_field_key = $(this).attr("name");
                          custom_field_value += $(this).val() + ",";
                        });
                      custom_field_value = custom_field_value.replace(
                        /,(?=\s*$)/,
                        "",
                      );
                      custom_fields_array.push({
                        custom_field_key,
                        custom_field_value,
                      });
                      custom_fields_array.map(function (person) {
                        if (person.custom_field_key === custom_field_key) {
                          person.custom_field_value = custom_field_value;
                        }
                      });
                      custom_fields_array = $.grep(
                        custom_fields_array,
                        function (e, i) {
                          return e.custom_field_value.length;
                        },
                      );
                    });
                    eventful_for_elementor_last_filter = $(this)
                      .find("input:checkbox:checked")
                      .attr("name");
                    custom_fields_array = custom_fields_array
                      .map(JSON.stringify)
                      .reverse() // convert to JSON string the array content, then reverse it (to check from end to beginning)
                      .filter(function (item, index, arr) {
                        return arr.indexOf(item, index + 1) === -1;
                      }) // check if there is any occurrence of the item in whole array
                      .reverse()
                      .map(JSON.parse);
                    eventful_for_elementor_ajax_action(selected_term_list);
                    eventful_for_elementor_pagination_action(
                      selected_term_list,
                    );
                    eventful_for_elementor_live_filter_reset(
                      selected_term_list,
                    );
                    eventful_for_elementor_update_url();
                  },
                );
                // Filter by taxonomy.
                $(EFPE_Wrapper_ID).on(
                  "change",
                  ".efpe-filter-by",
                  function (e) {
                    e.stopPropagation();
                    e.preventDefault();
                    $(this)
                      .find("option:selected, input:radio:checked")
                      .each(function () {
                        term_id = $(this).val();
                        taxonomy = $(this).data("taxonomy");
                        var selected_tax_length = selected_term_list.length;
                        if (selected_tax_length > 0) {
                          var selected_tax =
                            selected_term_list[selected_tax_length - 1][
                              "taxonomy"
                            ];
                          selected_term_list.map(function (person) {
                            if (person.taxonomy === taxonomy) {
                              person.term_id = term_id;
                            }
                          });
                          // if ($.inArray(taxonomy, tax_list) == -1) {
                          selected_term_list.push({
                            taxonomy,
                            term_id,
                          });
                          //  }
                          if (
                            selected_term_list[selected_tax_length - 1][
                              "term_id"
                            ] == "all" &&
                            selected_tax === taxonomy
                          ) {
                            tax_list = tax_list.filter(function (val) {
                              return val !== taxonomy;
                            });
                          } else {
                            tax_list = eventful_for_elementor_filter_push(
                              tax_list,
                              taxonomy,
                            );
                          }
                          selected_term_list = $.grep(
                            selected_term_list,
                            function (e, i) {
                              return e.term_id != "all";
                            },
                          );
                        } else {
                          selected_term_list.push({
                            taxonomy,
                            term_id,
                          });
                          tax_list = Array(taxonomy);
                        }
                      });
                    if (term_id == "all") {
                      eventful_for_elementor_last_filter =
                        eventful_for_elementor_last_filter;
                    } else {
                      eventful_for_elementor_last_filter = taxonomy;
                    }
                    selected_term_list = selected_term_list
                      .map(JSON.stringify)
                      .reverse()
                      .filter(function (item, index, selected_term_list) {
                        return (
                          selected_term_list.indexOf(item, index + 1) === -1
                        );
                      })
                      .reverse()
                      .map(JSON.parse);
                    eventful_for_elementor_hash_update_arr(
                      "page",
                      { page: "" },
                      "page",
                    );
                    eventful_for_elementor_update_url();
                    // if ($('.efpe-filter-by', EFPE_Wrapper_ID).length > 1) {
                    eventful_for_elementor_live_filter_reset(
                      selected_term_list,
                    );
                    //}
                    eventful_for_elementor_ajax_action(selected_term_list);
                    eventful_for_elementor_pagination_action(
                      selected_term_list,
                    );
                  },
                );
                // Author filter.
                $(EFPE_Wrapper_ID).on(
                  "change",
                  ".efpe-author-filter",
                  function (e) {
                    var that;
                    $(this)
                      .find("option:selected, input:radio:checked")
                      .each(function () {
                        that = $(this);
                        author_id = that.val();
                      });
                    var author_arr = { author_id, author_id };
                    if (author_id == "all") {
                      eventful_for_elementor_last_filter =
                        eventful_for_elementor_last_filter;
                    } else {
                      eventful_for_elementor_last_filter = "author_id";
                    }
                    eventful_for_elementor_hash_update_arr(
                      author_id,
                      author_arr,
                      "author_id",
                    );
                    eventful_for_elementor_update_url();
                    eventful_for_elementor_live_filter_reset(
                      selected_term_list,
                    );
                    eventful_for_elementor_ajax_action(selected_term_list);
                    eventful_for_elementor_pagination_action(
                      selected_term_list,
                    );
                  },
                );

                // Event order asc/dsc.
                $(EFPE_Wrapper_ID).on("change", ".efpe-order", function (e) {
                  var that;
                  $(this)
                    .find("option:selected, input:radio:checked")
                    .each(function () {
                      that = $(this);
                      order = $(this).val();
                    });
                  var order_arr = { order, order };
                  eventful_for_elementor_hash_update_arr(
                    order,
                    order_arr,
                    "order",
                  );
                  eventful_for_elementor_update_url();
                  eventful_for_elementor_ajax_action(selected_term_list);
                  eventful_for_elementor_pagination_action(selected_term_list);
                  eventful_for_elementor_hash_update_arr(
                    "page",
                    { page: "" },
                    "page",
                  );
                  eventful_for_elementor_update_url();
                });
                /**
                 * Grid masonry.
                 */
                if ($(EFPE_Wrapper_ID).hasClass("efpe-masonry")) {
                  var $post_wrapper = $(".ta_efpe", EFPE_Wrapper_ID);
                  $post_wrapper.imagesLoaded(function () {
                    $post_wrapper.masonry(/* {
                itemSelector: 'div[class*=efpe-item-]',
                //fitWidth: true,
                percentPosition: true
              } */);
                  });
                }

                /**
                 * The Pagination effects.
                 *
                 * The effects for pagination to work for both mobile and other screens.
                 */
                var Pagination_Type = $(EFPE_Wrapper_ID).data("pagination");
                if ($(window).width() <= 480) {
                  var Pagination_Type =
                    $(EFPE_Wrapper_ID).data("pagination_mobile");
                }

                /**
                 * Ajax load on click and Infinite scroll.
                 */
                if (Pagination_Type == "ajax_load_more") {
                  $(EFPE_Wrapper_ID).each(function () {
                    var EndingMessage = $(this)
                      .find(".ta-efpe-pagination-data")
                      .data("endingtext");
                    var LoadMoreText = $(this)
                      .find(".ta-efpe-pagination-data")
                      .data("loadmoretext");
                    if (
                      !$(this)
                        .find(".efpe-load-more")
                        .hasClass("efpe-load-more-initialize")
                    ) {
                      if (
                        $(".efpe-post-pagination a", EFPE_Wrapper_ID).length
                      ) {
                        $(".efpe-post-pagination", EFPE_Wrapper_ID)
                          .eq(0)
                          .before(
                            '<div class="efpe-load-more"><button efpe-processing="0">' +
                              LoadMoreText +
                              "</button></div>",
                          );
                      }
                      $(".efpe-post-pagination", EFPE_Wrapper_ID).addClass(
                        "efpe-hide",
                      );
                      $(
                        ".ta_efpe div[class*=efpe-item-]",
                        EFPE_Wrapper_ID,
                      ).addClass("efpe-added");
                      $(this)
                        .find(".efpe-load-more")
                        .addClass("efpe-load-more-initialize");
                      $(this).on(
                        "click",
                        ".efpe-load-more button",
                        function (e) {
                          e.preventDefault();
                          if (
                            $(
                              ".efpe-post-pagination a.active:not(.eventful_for_elementor_next, .eventful_for_elementor_prev)",
                              EFPE_Wrapper_ID,
                            ).length
                          ) {
                            $(".efpe-load-more button").attr(
                              "efpe-processing",
                              1,
                            );
                            var current_page = parseInt(
                              $(
                                ".efpe-post-pagination a.active:not(.eventful_for_elementor_next, .eventful_for_elementor_prev)",
                                EFPE_Wrapper_ID,
                              ).data("page"),
                            );
                            current_page = current_page + 1;
                            $(".efpe-load-more", EFPE_Wrapper_ID).hide();
                            $(".efpe-post-pagination", EFPE_Wrapper_ID)
                              .eq(0)
                              .before(
                                '<div class="efpe-infinite-scroll-loader"><svg width="44" height="44" viewBox="0 0 44 44" xmlns="http://www.w3.org/2000/svg" stroke="#444"><g fill="none" fill-rule="evenodd" stroke-width="2"><circle cx="22" cy="22" r="1"><animate attributeName="r" begin="0s" dur="1.8s" values="1; 20" calcMode="spline" keyTimes="0; 1" keySplines="0.165, 0.84, 0.44, 1" repeatCount="indefinite" /> <animate attributeName="stroke-opacity" begin="0s" dur="1.8s" values="1; 0" calcMode="spline" keyTimes="0; 1" keySplines="0.3, 0.61, 0.355, 1" repeatCount="indefinite" /> </circle> <circle cx="22" cy="22" r="1"> <animate attributeName="r" begin="-0.9s" dur="1.8s" values="1; 20" calcMode="spline" keyTimes="0; 1" keySplines="0.165, 0.84, 0.44, 1" repeatCount="indefinite" /> <animate attributeName="stroke-opacity" begin="-0.9s" dur="1.8s" values="1; 0" calcMode="spline" keyTimes="0; 1" keySplines="0.3, 0.61, 0.355, 1" repeatCount="indefinite"/></circle></g></svg></div>',
                              );
                            var totalPage = $(
                              ".efpe-post-pagination.efpe-on-desktop.ajax_load_more a:not(.eventful_for_elementor_next, .eventful_for_elementor_prev)",
                              EFPE_Wrapper_ID,
                            ).length;
                            if ($(window).width() <= 480) {
                              var totalPage = $(
                                ".efpe-post-pagination.efpe-on-mobile.ajax_load_more a:not(.eventful_for_elementor_next, .eventful_for_elementor_prev)",
                                EFPE_Wrapper_ID,
                              ).length;
                            }
                            page = current_page;
                            $.ajax({
                              url: ajaxurl,
                              type: "post",
                              data: {
                                page: page,
                                id: pc_sid,
                                pagination_type: pc_pagination,
                                post_per_page: post_per_page,
                                eventful_for_elementor_settings:
                                  eventful_for_elementor_settings,
                                eventful_for_elementor_post_limit:
                                  eventful_for_elementor_post_limit,
                                action: "event_grid_ajax",
                                author_id: author_id,
                                order: order,
                                lang: eventful_for_elementor_lang,
                                keyword: keyword,
                                orderby: orderby,
                                taxonomy: taxonomy,
                                term_id: term_id,
                                term_list: selected_term_list,
                                custom_fields_array: custom_fields_array,
                                nonce: nonce,
                              },
                              error: function (response) {},
                              success: function (response) {
                                var $data = $(response);
                                var $newElements = $data;
                                if (
                                  $(EFPE_Wrapper_ID).hasClass("efpe-masonry")
                                ) {
                                  var $post_wrapper = $(
                                    ".ta_efpe",
                                    EFPE_Wrapper_ID,
                                  );
                                  $post_wrapper.masonry("destroy");
                                  $post_wrapper
                                    .append($newElements)
                                    .imagesLoaded(function () {
                                      $post_wrapper.masonry();
                                    });
                                } else if (
                                  $(EFPE_Wrapper_ID).hasClass(
                                    "efpe-filter-wrapper",
                                  )
                                ) {
                                  $grid
                                    .append($newElements)
                                    .isotope("appended", $newElements)
                                    .imagesLoaded(function () {
                                      $grid.isotope("layout");
                                    });
                                  eventful_for_elementor_item_same_height();
                                } else {
                                  var $newElements = $data.css({
                                    opacity: 0,
                                  });
                                  $(
                                    ".ta_efpe, .efpe-timeline-grid, .ta-collapse, .table-responsive tbody",
                                    EFPE_Wrapper_ID,
                                  ).append($newElements);
                                  if (efpeAccordion.length > 0) {
                                    efpeAccordion.accordion("refresh");
                                    if (accordion_mode === "multi-open") {
                                      efpeAccordion
                                        .find(".efpe-collapse-header")
                                        .next()
                                        .slideDown();
                                      efpeAccordion
                                        .find(".efpe-collapse-header .fa")
                                        .removeClass("fa-plus")
                                        .addClass("fa-minus");
                                    }
                                  }
                                  var $newElements = $data.css({
                                    opacity: 1,
                                  });
                                }
                                $(".page-numbers", EFPE_Wrapper_ID).removeClass(
                                  "active",
                                );
                                $(".page-numbers", EFPE_Wrapper_ID).each(
                                  function () {
                                    $(
                                      ".efpe-post-pagination a[data-page=" +
                                        page +
                                        "]",
                                      EFPE_Wrapper_ID,
                                    ).addClass("active");
                                  },
                                );
                                $(
                                  ".efpe-infinite-scroll-loader",
                                  EFPE_Wrapper_ID,
                                ).remove();
                                if (Pagination_Type == "ajax_load_more") {
                                  $(".efpe-load-more").show();
                                }
                                $(".efpe-load-more button").attr(
                                  "efpe-processing",
                                  0,
                                );
                                $(
                                  ".ta_efpe div[class*=efpe-item-]",
                                  EFPE_Wrapper_ID,
                                )
                                  .not(".efpe-added")
                                  .addClass("animated efpeFadeIn")
                                  .one(
                                    "webkitAnimationEnd animationEnd",
                                    function () {
                                      $(this)
                                        .removeClass("animated efpeFadeIn")
                                        .addClass("efpe-added");
                                    },
                                  );
                                if (totalPage == current_page) {
                                  $(".efpe-load-more", EFPE_Wrapper_ID)
                                    .addClass("finished")
                                    .removeClass("efpe-hide");
                                  $(".efpe-load-more", EFPE_Wrapper_ID)
                                    .show()
                                    .html(EndingMessage);
                                }
                                eventful_for_elementor_lazyload();
                              },
                            });
                          } else {
                            $(".efpe-load-more", EFPE_Wrapper_ID)
                              .addClass("finished")
                              .removeClass("efpe-hide");
                            $(".efpe-load-more", EFPE_Wrapper_ID)
                              .show()
                              .html(EndingMessage);
                          }
                        },
                      );
                    }
                  });
                }

                /* Preloader js */
                $(document).ready(function () {
                  $(".efpe-preloader", EFPE_Wrapper_ID).css({
                    backgroundImage: "none",
                    visibility: "hidden",
                  });
                });
                // This function added for efpe-Lazyload.
                function eventful_for_elementor_lazyload() {
                  var $is_find = $(".eventful__item--thumbnail img").hasClass(
                    "efpe-lazyload",
                  );
                  if ($is_find) {
                    $("img.efpe-lazyload")
                      .eventful_for_elementor_lazyload({
                        effect: "fadeIn",
                        effectTime: 2000,
                      })
                      .removeClass("efpe-lazyload")
                      .addClass("efpe-lazyloaded");
                  }
                }
                eventful_for_elementor_lazyload();
              });
          }
        };
        eventful_for_elementor_myScript();
    };
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/eventful-event-grid-widget.default",
      efe_widget_handler,
    );
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/eventful-event-minimal-list-widget.default",
      efe_widget_handler,
    );
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/eventful-event-timeline-widget.default",
      efe_widget_handler,
    );
  });
  // Select the list item
  const event_meta_address = document.querySelectorAll(".event_meta_address");
  event_meta_address.forEach((address) => {
    const spans = address.querySelectorAll("a");

    spans.forEach((span, index) => {
      span.textContent = span.textContent.replace(/,\s*$/, "");

      if (spans.length === 2 && index === 0) {
        span.textContent += ",";
      } else if (spans.length === 3 && (index === 0 || index === 1)) {
        span.textContent += ",";
      }
    });
  });
})(jQuery);
