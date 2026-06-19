(function ($) {
  'use strict';

  function setCookie(name, value, days) {
    var d = new Date();
    d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
    var expires = 'expires=' + d.toUTCString();
    document.cookie = name + '=' + value + ';' + expires + ';path=/;SameSite=Lax';
  }

  function getCookie(name) {
    var cname = name + '=';
    var ca = document.cookie.split(';');
    for (var i = 0; i < ca.length; i++) {
      var c = ca[i].trim();
      if (c.indexOf(cname) === 0) return c.substring(cname.length, c.length);
    }
    return '';
  }

  function safeText(v, fallback) {
    return (typeof v === 'string' && v.length) ? v : fallback;
  }

  function showBanner(data) {
    var $b = $('#ws-cookie-consent');
    if (!$b.length) return; // no markup, bail

    var $msg = $('#ws-cookie-message');
    var acceptText   = safeText(data.accept_text, 'Accept All');
    var rejectText   = safeText(data.reject_text, 'Reject');
    var settingsText = safeText(data.settings_text, 'Privacy Policy');

    if ($msg.length) $msg.text(safeText(data.message, 'This website uses cookies.'));

    $('#ws-cookie-accept').text(acceptText).attr('aria-label', acceptText);
    $('#ws-cookie-reject').text(rejectText).attr('aria-label', rejectText);
    $('#ws-cookie-settings').text(settingsText).attr('aria-label', settingsText);

    if (data.background) $b.css('background', data.background);
    if (data.text_color) $b.css('color', data.text_color);

    var size = parseInt(data.text_size, 10);
    if (!isNaN(size) && size > 0) {
      $b.css('font-size', size + 'px');
    }

    if (data.position === 'top') {
      $b.addClass('ws-top').removeClass('ws-bottom');
    } else {
      $b.addClass('ws-bottom').removeClass('ws-top');
    }

    // Show branding only if explicitly enabled
    if (String(data.branding) === '1' && !$b.find('.ws-branding').length) {
      $b.append(
        '<div class="ws-branding" style="font-size:12px;opacity:.8;margin-top:8px;">' +
          'Powered by Web Solution Network' +
        '</div>'
      );
    }

    $b.attr('role', 'region').attr('aria-live', 'polite').show();
  }

  $(function () {
    var data = window.WS_COOKIE_DATA || {};
    if (String(data.enabled) !== '1') return;

    var consent = getCookie('ws_cookie_consent');
    if (consent === 'accepted' || consent === 'rejected') return;

    showBanner(data);

    $('#ws-cookie-accept').on('click', function () {
      setCookie('ws_cookie_consent', 'accepted', parseInt(data.expire_days, 10) || 30);
      $('#ws-cookie-consent').slideUp(150);
    });

    $('#ws-cookie-reject').on('click', function () {
      setCookie('ws_cookie_consent', 'rejected', parseInt(data.expire_days, 10) || 30);
      $('#ws-cookie-consent').slideUp(150);
    });

    $('#ws-cookie-settings').on('click', function () {
      var url = safeText(data.privacy_link, '');
      if (url) {
        window.open(url, '_blank', 'noopener');
      } else {
        alert('No privacy policy URL set in plugin settings.');
      }
    });
  });
})(jQuery);
