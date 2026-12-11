/**
 * TechVerse - jQuery 3 REST API Client (/api/v1)
 * Consumes CodeIgniter 4 RESTful endpoints using $.ajax and $.getJSON.
 */
(function ($) {
  'use strict';
  if (!$) return;

  const API_BASE = '/api/v1';

  const TechVerseApi = {
    getToken() {
      return localStorage.getItem('techverse_api_token') || '';
    },
    setToken(token) {
      if (token) {
        localStorage.setItem('techverse_api_token', token);
      } else {
        localStorage.removeItem('techverse_api_token');
      }
    },
    fetchArticles(params = {}) {
      return $.getJSON(`${API_BASE}/articles`, params);
    },
    postComment(articleId, authorName, body) {
      return $.ajax({
        url: `${API_BASE}/articles/${articleId}/comments`,
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ author_name: authorName, body: body }),
      });
    },
    createArticle(payload) {
      return $.ajax({
        url: `${API_BASE}/articles`,
        method: 'POST',
        contentType: 'application/json',
        headers: { Authorization: `Bearer ${this.getToken()}` },
        data: JSON.stringify(payload),
      });
    },
  };

  window.TechVerseApi = TechVerseApi;

  $(function () {
    // 1. AJAX Comment Submission without page reload
    const $commentForm = $('#comment-form[data-article-id]');
    if ($commentForm.length) {
      // Remove duplicate vanilla submit handler by cloning or handling via jQuery
      $commentForm.on('submit', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        const articleId = Number($commentForm.data('article-id'));
        const authorName = $.trim($('#comment-name').val());
        const body = $.trim($('#comment-text').val());
        const $submitBtn = $commentForm.find('button[type="submit"]');

        if (authorName.length < 2 || body.length < 3) {
          if (typeof showToast === 'function') {
            showToast('Please enter your name and a comment (min 3 chars).');
          }
          return;
        }

        $submitBtn.prop('disabled', true).text('Posting...');

        TechVerseApi.postComment(articleId, authorName, body)
          .done(function (res) {
            const cm = res.data || { author_name: authorName, body: body };
            const initial = (cm.author_name || 'R').charAt(0).toUpperCase();
            const safeName = typeof escapeHtml === 'function' ? escapeHtml(cm.author_name) : cm.author_name;
            const safeBody = typeof escapeHtml === 'function' ? escapeHtml(cm.body) : cm.body;

            const $card = $(`
              <div class="card border p-3 bg-surface mb-3 comment-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <div class="bg-dark text-secondary d-flex align-items-center justify-content-center fw-bold small"
                    style="width: 32px; height: 32px; font-family: var(--type-label-md-font);">${initial}</div>
                  <div>
                    <span class="fw-semibold text-dark small">${safeName}</span>
                    <span class="label-md text-muted ms-2">&bull; Just now</span>
                  </div>
                </div>
                <p class="mb-0 text-secondary" style="font-family: var(--font-body); font-size: 1.15rem; line-height: 1.6;">${safeBody}</p>
              </div>
            `);

            $('#comments-list').prepend($card);
            const count = $('#comments-list .comment-card').length;
            $('#comment-count-badge').text(`${count} Comments`);
            $('#comment-text').val('');

            if (typeof showToast === 'function') {
              showToast('Comment published via REST API!');
            }
          })
          .fail(function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.messages)
              ? Object.values(xhr.responseJSON.messages).join(' ')
              : 'Could not post comment. Please try again.';
            if (typeof showToast === 'function') {
              showToast(msg);
            }
          })
          .always(function () {
            $submitBtn.prop('disabled', false).html('<i class="bi bi-chat-left-text me-1"></i> Post Comment');
          });
      });
    }
  });
})(window.jQuery);
