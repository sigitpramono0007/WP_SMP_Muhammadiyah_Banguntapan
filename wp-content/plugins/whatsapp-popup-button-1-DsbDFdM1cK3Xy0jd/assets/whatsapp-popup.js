(function () {
  'use strict';
  function initWhatsAppPopup() {
    var toggle = document.getElementById('wapb-toggle');
    var card = document.getElementById('wapb-card');
    var close = document.getElementById('wapb-close');
    if (!toggle || !card || !close) return;

    function openPopup() {
      card.classList.add('wapb-open');
      card.setAttribute('aria-hidden', 'false');
      toggle.setAttribute('aria-expanded', 'true');
    }
    function closePopup() {
      card.classList.remove('wapb-open');
      card.setAttribute('aria-hidden', 'true');
      toggle.setAttribute('aria-expanded', 'false');
    }
    toggle.addEventListener('click', function () {
      if (card.classList.contains('wapb-open')) closePopup();
      else openPopup();
    });
    close.addEventListener('click', closePopup);
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closePopup();
    });

    var delay = (window.WAPB_CONFIG && Number(WAPB_CONFIG.delay)) || 0;
    if (delay > 0) {
      window.setTimeout(function () {
        if (!sessionStorage.getItem('wapb-dismissed')) openPopup();
      }, delay * 1000);
    }
    close.addEventListener('click', function () {
      try { sessionStorage.setItem('wapb-dismissed', '1'); } catch (e) {}
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initWhatsAppPopup);
  } else {
    initWhatsAppPopup();
  }
}());
