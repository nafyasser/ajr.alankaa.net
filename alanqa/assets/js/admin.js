/* Al-Anqa Foundation — Admin Panel JS */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // ---- Sidebar mobile toggle ----
    var sidebar = document.querySelector('.admin-sidebar');
    var toggle = document.querySelector('.admin-topbar__toggle');
    var backdrop = document.querySelector('.admin-backdrop');

    function openSidebar() {
      if (sidebar) sidebar.classList.add('is-open');
      if (backdrop) backdrop.classList.add('is-open');
    }
    function closeSidebar() {
      if (sidebar) sidebar.classList.remove('is-open');
      if (backdrop) backdrop.classList.remove('is-open');
    }
    if (toggle) {
      toggle.addEventListener('click', function () {
        if (sidebar && sidebar.classList.contains('is-open')) closeSidebar();
        else openSidebar();
      });
    }
    if (backdrop) backdrop.addEventListener('click', closeSidebar);

    // ---- Confirm before delete / destructive actions ----
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
      el.addEventListener('submit', function (e) {
        var msg = el.getAttribute('data-confirm') || 'Are you sure?';
        if (!window.confirm(msg)) {
          e.preventDefault();
          return false;
        }
      });
      // Also support links/buttons with data-confirm
      if (el.tagName === 'A' || el.tagName === 'BUTTON') {
        el.addEventListener('click', function (e) {
          if (el.tagName === 'BUTTON' && el.form) return; // handled by submit
          var msg = el.getAttribute('data-confirm') || 'Are you sure?';
          if (!window.confirm(msg)) {
            e.preventDefault();
            return false;
          }
        });
      }
    });

    // ---- Auto-dismiss flash messages after 4s ----
    document.querySelectorAll('.admin-flash').forEach(function (flash) {
      setTimeout(function () {
        flash.style.transition = 'opacity 0.4s ease';
        flash.style.opacity = '0';
        setTimeout(function () {
          if (flash.parentNode) flash.parentNode.removeChild(flash);
        }, 420);
      }, 4000);
    });

    // ---- Auto-submit forms on change ----
    document.querySelectorAll('form.js-autosubmit').forEach(function (form) {
      form.addEventListener('change', function () {
        form.submit();
      });
    });

    // ---- Expandable message rows ----
    document.querySelectorAll('.msg-expand').forEach(function (trigger) {
      trigger.addEventListener('click', function () {
        var target = document.getElementById(trigger.getAttribute('data-target'));
        if (target) {
          target.classList.toggle('open');
          trigger.textContent = target.classList.contains('open') ? 'Hide' : 'View';
        }
      });
    });
  });
})();
