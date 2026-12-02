(function ($) {
  'use strict';
  $(function () {
    // Mobile topbar toggle (pcoded slideToggle conflicts with our !important rules)
    $(document).on('click', '#mobile-header', function () {
      setTimeout(function () {
        var $c = $('.admin-topbar-collapse');
        $c.toggleClass('show').css('display', '');
      }, 0);
    });

    // Add required star to labels for required inputs/selects/textareas
    $('form').each(function () {
      $(this).find('[required]').each(function () {
        var $el = $(this);
        var id = $el.attr('id');
        var $label = id ? $('label[for="' + id + '"]') : $el.closest('.form-group').find('label').first();
        if ($label.hasClass('custom-file-label')) return;
        if ($label.length && !$label.find('.req-star').length) {
          $label.append('<span class="req-star">*</span>');
        }
      });
    });

    // Normalize table action controls so they sit on one clean line
    $('table td').each(function () {
      var $td = $(this);
      if ($td.closest('.modal').length) return;

      var isActionControl = function ($el) {
        if (!$el.length) return false;
        if ($el.closest('.modal, .dropdown-menu').length) return false;
        if ($el.is('input, select, textarea, label')) return false;
        if ($el.hasClass('label') || $el.hasClass('badge')) return false;
        if ($el.attr('id') === 'checkAll' || $el.attr('name') === 'id[]') return false;
        if ($el.is('[data-toggle="tooltip"]') && !$el.find('i.fa-edit, i.fa-trash, i.fa-pencil-alt, i.fa-eye').length) return false;
        return true;
      };

      var toIconBtn = function ($el, type) {
        if (!isActionControl($el)) return;
        var title = type === 'delete' ? 'Delete' : 'Edit';
        $el.addClass('action-btn action-' + type).attr({ title: title, 'aria-label': title });
        // Strip text-button styling so every module looks the same
        $el.removeClass('btn btn-primary btn-danger btn-success btn-warning btn-info btn-secondary btn-sm btn-lg btn-outline-primary btn-outline-danger btn-outline-success btn-outline-warning btn-outline-info btn-outline-secondary');
        // Keep only the icon for compact, consistent actions
        $el.contents().filter(function () { return this.nodeType === 3; }).remove();
        $el.find('i').first().addClass(type === 'delete' ? 'fas fa-trash' : 'fas fa-edit');
        if (!$el.find('i').length) {
          $el.prepend('<i class="fas ' + (type === 'delete' ? 'fa-trash' : 'fa-edit') + '"></i>');
        }
      };

      // Edit links/buttons (including text buttons like "Edit")
      $td.find('a[href*="edit"]').each(function () {
        var $a = $(this);
        if (!isActionControl($a)) return;
        if ($a.closest('.table-actions').length && $a.hasClass('action-btn')) return;
        // treat as edit action if it has an edit icon or short edit text
        var hasEditIcon = $a.find('i.fa-edit, i.fas.fa-edit, i.fa-pencil, i.fas.fa-pencil-alt, i.fa-pen').length > 0;
        var txt = $.trim($a.text()).toLowerCase();
        if (hasEditIcon || txt === 'edit') toIconBtn($a, 'edit');
      });

      // Bare edit icons that open modals
      $td.find('i.fa-edit[data-toggle], i.fas.fa-edit[data-toggle], i.fa-pencil-alt[data-toggle]').each(function () {
        var $i = $(this);
        if ($i.closest('a, button, .action-btn').length) return;
        if (!isActionControl($i)) return;
        $i.addClass('action-btn action-edit').attr({ title: 'Edit', 'aria-label': 'Edit' });
      });

      // Delete buttons/icons (modal triggers, destroy links, or text "Delete")
      $td.find('i.fa-trash[data-toggle], i.fas.fa-trash[data-toggle], i.fa-trash-alt[data-toggle]').each(function () {
        var $i = $(this);
        if ($i.closest('a, button, .action-btn').length) return;
        if (!isActionControl($i)) return;
        $i.addClass('action-btn action-delete').attr({ title: 'Delete', 'aria-label': 'Delete' });
      });

      $td.find('a.btn, button.btn, a[href*="destroy"]').each(function () {
        var $b = $(this);
        if (!isActionControl($b)) return;
        if ($b.closest('.table-actions').length && $b.hasClass('action-btn')) return;
        var hasTrash = $b.find('i.fa-trash, i.fas.fa-trash, i.fa-trash-alt').length > 0;
        var txt = $.trim($b.text()).toLowerCase();
        var isDestroy = ($b.attr('href') || '').indexOf('destroy') !== -1;
        if (hasTrash || txt === 'delete' || (isDestroy && $b.attr('data-toggle') !== undefined)) {
          toIconBtn($b, 'delete');
        }
      });

      // Hide leftover duplicate icon-only anchors when a normalized action already exists for same href/target
      var seen = {};
      $td.find('.action-btn').each(function () {
        var $a = $(this);
        var key = ($a.attr('href') || '') + '|' + ($a.data('target') || $a.attr('data-target') || '') + '|' + ($a.hasClass('action-delete') ? 'd' : 'e');
        if (seen[key]) { $a.addClass('action-duplicate'); } else { seen[key] = true; }
      });

      // Wrap visible row actions only (never modal footer buttons)
      var $controls = $td.find('a.action-btn:not(.action-duplicate), button.action-btn:not(.action-duplicate), i.action-btn:not(.action-duplicate)').filter(function () {
        return $(this).is(':visible') && !$(this).closest('.modal').length;
      });
      if ($controls.length) {
        var $wrap = $td.children('.table-actions');
        if (!$wrap.length) {
          $controls.first().before('<div class="table-actions"></div>');
          $wrap = $td.children('.table-actions');
        }
        $controls.each(function () {
          if ($(this).parent().is('.table-actions')) return;
          $wrap.append(this);
        });
      }
    });

    // Add table wrapper class for styling
    $('.table').not('.table-bordered').addClass('align-middle');

    // Fill empty page titles from last breadcrumb
    $('.page-header-title h5').each(function () {
      var $h = $(this);
      if ($.trim($h.text()) === '') {
        var $last = $h.closest('.page-header').find('.breadcrumb-item').last();
        var txt = $.trim($last.text());
        if (txt && txt.toLowerCase() !== 'dashboard') $h.text(txt);
      }
    });

    // Sync topbar context with current page
    (function () {
      var $title = $('.topbar-context-title');
      var $sub = $('.topbar-context-sub');
      if (!$title.length) return;
      var pageTitle = $.trim($('.page-header-title h5').first().text());
      var lastCrumb = $.trim($('.breadcrumb-item').last().text());
      if (pageTitle) $title.text(pageTitle);
      else if (lastCrumb) $title.text(lastCrumb);
      if (lastCrumb && $sub.length) $sub.text(lastCrumb);
    })();

  });
})(jQuery);

/* ============================================================
   Form page layout: group fields into clean two-column sections,
   add section icons, unify submit/cancel actions.
   ============================================================ */
(function ($) {
  'use strict';

  var sectionIcons = [
    { re: /seo|meta|search/i, icon: 'fa-search' },
    { re: /categor|tag/i, icon: 'fa-tags' },
    { re: /action|status|publish|visibility/i, icon: 'fa-toggle-on' },
    { re: /image|photo|gallery|upload|media/i, icon: 'fa-images' },
    { re: /type|showing|popular|feature/i, icon: 'fa-star' },
    { re: /content|description|overview|detail/i, icon: 'fa-align-left' },
    { re: /contact|address|location/i, icon: 'fa-address-card' },
    { re: /social|link/i, icon: 'fa-link' },
    { re: /setting|config|option/i, icon: 'fa-sliders-h' },
    { re: /price|payment|amount/i, icon: 'fa-tag' },
    { re: /mail|message|notification/i, icon: 'fa-envelope' },
    { re: /schedule|time|date/i, icon: 'fa-clock' },
    { re: /information|general|basic|profile|account/i, icon: 'fa-file-alt' }
  ];

  function iconFor(title) {
    for (var i = 0; i < sectionIcons.length; i++) {
      if (sectionIcons[i].re.test(title)) return sectionIcons[i].icon;
    }
    return 'fa-layer-group';
  }

  function buildCancelUrl() {
    var $crumb = $('.breadcrumb-item').eq(-2).find('a').first();
    var href = $crumb.attr('href');
    if (href && href !== 'javascript:' && href !== '#') return href;
    return '';
  }

  $(function () {
    // ---- List pages: merge the separate toolbar row into the card header ----
    $('.page-wrapper .card').each(function () {
      var $card = $(this);
      var $header = $card.children('.card-header');
      var $toolbar = $card.children('.button-card');
      if (!$header.length || !$toolbar.length) return;

      var $actions = $('<div class="list-toolbar"></div>');
      $toolbar.children().each(function () {
        $actions.append(this);
      });

      $header.addClass('card-header--toolbar').append($actions);
      $toolbar.remove();
    });

    // ---- Create / edit forms ----
    $('.page-wrapper').each(function () {
      var $wrapper = $(this);
      var $form = $wrapper.closest('form');
      if (!$form.length) $form = $wrapper.find('form').first();
      if (!$form.length) return;
      if ($form.closest('.modal').length) return;
      if ($form.hasClass('no-form-actions')) return;
      if (($form.attr('method') || 'get').toLowerCase() !== 'post') return;
      if (!$form.find('.form-group, input, select, textarea').length) return;

      $form.addClass('ui-form');
      $wrapper.addClass('ui-form-wrapper');

      // Section cards: icons + narrow detection
      $form.find('.card').each(function () {
        var $card = $(this);
        var $header = $card.children('.card-header');
        var $body = $card.children('.card-body, .card-block');
        if (!$header.length || !$body.length) return;
        if (!$body.find('.form-group, .custom-control, .form-check, input, select, textarea, button[type="submit"], input[type="submit"]').length) return;

        $card.addClass('ui-form-card');
        if ($card.closest('.col-sm-4, .col-md-4, .col-lg-4, .col-xl-4').length) {
          $card.addClass('ui-form-card--narrow');
        }

        var $title = $header.find('h5').first();
        if ($title.length && !$title.find('.ui-card-icon').length) {
          $title.prepend('<span class="ui-card-icon"><i class="fas ' + iconFor($.trim($title.text())) + '"></i></span>');
        }
      });

      // Build a responsive field grid inside each card
      $form.find('.ui-form-card > .card-body, .ui-form-card > .card-block').each(function () {
        var $body = $(this);
        var $container = $body.children('.row').children('.col-md-12').first();
        if (!$container.length) return;
        if ($container.children('[class*="col-"]').length) return;

        var $groups = $container.children('.form-group');
        if (!$groups.length) return;

        $container.addClass('ui-form-grid');

        $groups.each(function () {
          var $group = $(this);
          if ($group.parent().hasClass('ui-field')) return;

          var $field = $('<div class="ui-field"></div>');
          $group.before($field);
          $field.append($group);

          // Keep validation/help text attached to its field
          var $next = $field.next();
          while ($next.length && $next.is('span.text-danger, span.text-info, span.help-block, .help-block, .invalid-feedback, small.text-muted')) {
            var $move = $next;
            $next = $next.next();
            $field.append($move);
          }

          var isFull = $group.hasClass('form-group--full') ||
                       $group.find('textarea, .cke, .custom-file, .nav-tabs, .tab-content, ul, .tagsinput, iframe, table, .image-trap, .form-check').length > 0 ||
                       $group.children('.row').length > 0 ||
                       $group.find('input[type="checkbox"], input[type="radio"]').length > 0;
          if (isFull) $field.addClass('ui-field--full');
        });

        // Rows, tabs and other structural blocks span the full grid width
        $container.children().not('.ui-field').each(function () {
          $(this).addClass('ui-grid-full');
        });
      });

      // Unified submit + cancel action row
      $form.find('button[type="submit"], input[type="submit"]').each(function () {
        var $submit = $(this);
        if ($submit.closest('.ui-form-actions').length) return;
        if ($submit.closest('.modal').length) return;

        // Grab an existing cancel link before moving the submit button
        var $cancel = $submit.nextAll('.btn-cancel-auto').first();
        if (!$cancel.length) $cancel = $submit.siblings('a.btn-secondary').first();
        if (!$cancel.length) $cancel = $form.find('a.btn-secondary, .btn-cancel-auto').filter(':visible').first();

        var $actions = $('<div class="ui-form-actions"></div>');
        $submit.before($actions);
        $actions.append($submit);

        if ($cancel.length) {
          $actions.append($cancel);
        } else {
          var url = buildCancelUrl();
          var $link = $('<a href="' + (url || '#') + '" class="btn btn-secondary ui-cancel-btn"><i class="fas fa-times"></i> Cancel</a>');
          if (!url) {
            $link.on('click', function (event) {
              event.preventDefault();
              if (window.history.length > 1) window.history.back();
            });
          }
          $actions.append($link);
        }
      });
    });

    // Fallback: make sure content forms outside .page-wrapper still get a cancel action
    $('.pcoded-content form').each(function () {
      var $form = $(this);
      if ($form.closest('.modal, .admin-topbar, .navbar').length) return;
      if ($form.hasClass('no-form-actions')) return;
      if (($form.attr('method') || 'get').toLowerCase() !== 'post') return;
      if ($form.find('.ui-form-actions').length) return;

      var $submit = $form.find('button[type="submit"], input[type="submit"]').filter(':visible').first();
      if (!$submit.length) return;

      var $cancel = $form.find('a.btn-secondary, .btn-cancel-auto').filter(':visible').first();
      var $actions = $('<div class="ui-form-actions"></div>');
      $submit.before($actions);
      $actions.append($submit);

      if ($cancel.length) {
        $actions.append($cancel);
      } else {
        var url = buildCancelUrl();
        var $link = $('<a href="' + (url || '#') + '" class="btn btn-secondary ui-cancel-btn"><i class="fas fa-times"></i> Cancel</a>');
        if (!url) {
          $link.on('click', function (event) {
            event.preventDefault();
            if (window.history.length > 1) window.history.back();
          });
        }
        $actions.append($link);
      }
    });
  });
})(jQuery);
