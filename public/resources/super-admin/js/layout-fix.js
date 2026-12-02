(function ($) {
  'use strict';

  var STORAGE_KEY = 'rb_sidebar_collapsed';

  function isMobile() {
    return window.innerWidth < 992;
  }

  function applyCollapsed(collapsed) {
    var $nav = $('.pcoded-navbar');
    if (!$nav.length) return;
    if (isMobile()) {
      $nav.removeClass('navbar-collapsed');
      return;
    }
    $nav.toggleClass('navbar-collapsed', !!collapsed);
  }

  function saveState(collapsed) {
    try { localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0'); } catch (e) {}
  }

  function currentCollapsed() {
    try { return localStorage.getItem(STORAGE_KEY) === '1'; } catch (e) { return false; }
  }

  // Override pcoded theme behavior that forces collapse on 992-1200
  window.togglemenu = function () {
    var $nav = $('.pcoded-navbar');
    if (!$nav.length || $nav.hasClass('theme-horizontal')) return;
    if (isMobile()) {
      $nav.removeClass('navbar-collapsed');
    } else {
      applyCollapsed(currentCollapsed());
    }
  };

  $(function () {
    var $nav = $('.pcoded-navbar');
    if (!$nav.length) return;

    // Apply persisted state on desktop
    if (!isMobile()) {
      applyCollapsed(currentCollapsed());
    } else {
      $nav.removeClass('navbar-collapsed');
    }

    // Desktop toggle button
    $(document).on('click', '#desktop-sidebar-toggle', function (e) {
      e.preventDefault();
      e.stopPropagation();
      if (isMobile()) {
        $nav.toggleClass('mob-open');
        return;
      }
      var collapsed = !$nav.hasClass('navbar-collapsed');
      applyCollapsed(collapsed);
      saveState(collapsed);
    });

    // Sidebar brand toggle: pcoded.min.js toggles on desktop, we just persist state
    $(document).on('click', '#mobile-collapse', function () {
      if (isMobile()) return;
      setTimeout(function () { saveState($nav.hasClass('navbar-collapsed')); }, 0);
    });

    // Close mobile sidebar when clicking outside
    $(document).on('click', function (e) {
      if (!isMobile()) return;
      if ($nav.hasClass('mob-open') && !$(e.target).closest('.pcoded-navbar, #mobile-collapse, #mobile-collapse1, #desktop-sidebar-toggle').length) {
        $nav.removeClass('mob-open');
      }
    });

    $(window).on('resize', function () {
      if (isMobile()) {
        $nav.removeClass('navbar-collapsed');
      } else {
        $nav.removeClass('mob-open');
        applyCollapsed(currentCollapsed());
      }
    });
  });
})(jQuery);
