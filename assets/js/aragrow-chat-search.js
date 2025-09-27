/* assets/js/aragrow-chat-search.js */
(function () {
  'use strict';

  function qs(selector, ctx) { return (ctx || document).querySelector(selector); }
  function ce(tag, cls) { var e = document.createElement(tag); if (cls) e.className = cls; return e; }

  document.addEventListener('DOMContentLoaded', function () {
    var form = qs('.aragrow-chat-search-form');
    if (! form) return;

    var input = qs('#aragrow-chat-input', form);
    var messages = qs('#aragrowChatMessages', form);
    var submit = qs('.aragrow-chat-submit', form);

    // helper to append message bubble
    function appendMessage(type, htmlContent) {
      var el = ce('div', 'aragrow-msg ' + (type === 'user' ? 'user' : 'assistant'));
      if (typeof htmlContent === 'string') el.innerHTML = htmlContent;
      else el.appendChild(htmlContent);
      messages.appendChild(el);
      messages.scrollTop = messages.scrollHeight;
      return el;
    }

    // typing indicator element
    function createTypingEl() {
      var el = ce('div', 'aragrow-msg assistant');
      var inner = ce('div', '');
      var typing = ce('div', 'aragrow-typing');
      typing.innerHTML = '<span></span><span></span><span></span>';
      inner.appendChild(typing);
      el.appendChild(inner);
      return el;
    }

    // do AJAX search
    function doSearch(q) {
      var typingEl = createTypingEl();
      messages.appendChild(typingEl);
      messages.scrollTop = messages.scrollHeight;

      var data = new URLSearchParams();
      data.append('action', 'aragrow_search');
      data.append('q', q);
      data.append('nonce', AragrowChatSearch.nonce);

      fetch(AragrowChatSearch.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: data.toString()
      })
      .then(function (r) { return r.json(); })
      .then(function (json) {
        typingEl.remove();
        if (! json.success) {
          appendMessage('assistant', '<div>' + (json.data && json.data.message ? json.data.message : 'Error') + '</div>');
          return;
        }

        var payload = json.data;
        var results = payload.results;
        if (! results || results.length === 0) {
          appendMessage('assistant', '<div>' + AragrowChatSearch.no_results + '</div>');
          return;
        }

        var container = document.createElement('div');
        var ul = document.createElement('ul');
        ul.className = 'aragrow-results';
        results.forEach(function (r) {
          var li = document.createElement('li');
          li.innerHTML = '<a href="' + r.link + '"><strong>' + escapeHtml(r.title) + '</strong><div class="meta">' + escapeHtml(r.excerpt) + '</div></a>';
          ul.appendChild(li);
        });
        container.appendChild(ul);
        appendMessage('assistant', container);
      })
      .catch(function (err) {
        try { typingEl.remove(); } catch(e){}
        appendMessage('assistant', '<div>' + (err.message || 'Network error') + '</div>');
        console.error(err);
      });
    }

    // small escape helper
    function escapeHtml(s) {
      if (! s) return '';
      return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    }

    // handle submit
    form.addEventListener('submit', function (e) {
      // allow the noscript GET fallback to work if JS not present — but since we have JS, prevent default
      e.preventDefault();
      var q = input.value.trim();
      if (! q) return;

      appendMessage('user', '<div>' + escapeHtml(q) + '</div>');
      input.value = '';
      input.focus();

      doSearch(q);
    });

    // optional: press Enter to submit (already default), but disable if composition
    input.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
      }
    });

  });
})();