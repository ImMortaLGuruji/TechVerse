/**
 * ==============================================================================
 * TechVerse - Client-Side Application Script
 *
 * Clean, lightweight vanilla JavaScript for interactive news features:
 * 1. Bookmarking & Reading List (localStorage)
 * 2. URL Copy & Native Share API
 * 3. Dynamic Comments
 * 4. Reading Progress Bar
 * 5. Font Size Controls
 * ==============================================================================
 */

// Global State Object: Stores active state during a browser session
const appState = {
  savedArticleIds: JSON.parse(localStorage.getItem("techverse-saved") || "[]"),
};

/**
 * Utility: Safe HTML Escaping
 */
function escapeHtml(str = "") {
  return String(str).replace(
    /[&<>"']/g,
    (tag) =>
      ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;",
      })[tag],
  );
}

/**
 * Utility: Friendly Date Formatter
 */
function formatDate(isoString) {
  if (!isoString) return "Recently";
  return new Intl.DateTimeFormat("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric",
  }).format(new Date(isoString));
}

/**
 * Utility: TechVerse Toast Notification
 */
function showToast(message) {
  const toastEl = document.querySelector("#techverse-toast");
  const msgEl = document.querySelector("#techverse-toast-message");
  if (!toastEl || !msgEl) return;

  msgEl.textContent = message;
  toastEl.classList.add("show");

  clearTimeout(toastEl._timer);
  toastEl._timer = setTimeout(() => {
    toastEl.classList.remove("show");
  }, 2600);
}

/**
 * Update Header Saved Counter
 */
function updateHeaderSavedBadge() {
  const countEl = document.querySelector("#nav-saved-count");
  if (countEl) {
    countEl.textContent = appState.savedArticleIds.length;
  }
}

/**
 * Feature 1: Bookmark / Save Toggle (Using browser localStorage)
 */
function toggleSaveArticle(articleId) {
  articleId = Number(articleId);
  if (!articleId) return;

  const index = appState.savedArticleIds.indexOf(articleId);
  const wasSaved = index > -1;

  if (wasSaved) {
    appState.savedArticleIds.splice(index, 1);
    showToast("Article removed from your reading list.");
  } else {
    appState.savedArticleIds.push(articleId);
    showToast("Article saved to your reading list!");
  }

  // Persist updated array in browser storage
  localStorage.setItem(
    "techverse-saved",
    JSON.stringify(appState.savedArticleIds),
  );

  // Update UI button state & header badge
  updateSaveButtonUI(articleId);
  updateAllCardBookmarkButtons();
  updateHeaderSavedBadge();
}

function updateSaveButtonUI(articleId) {
  const isSaved = appState.savedArticleIds.includes(Number(articleId));
  const saveBtn = document.querySelector("#article-save-btn");

  if (saveBtn) {
    if (isSaved) {
      saveBtn.classList.remove("btn-dark");
      saveBtn.classList.add("btn-primary");
      saveBtn.innerHTML = `<i class="bi bi-bookmark-fill text-white"></i> <span>Saved</span>`;
    } else {
      saveBtn.classList.remove("btn-primary");
      saveBtn.classList.add("btn-dark");
      saveBtn.innerHTML = `<i class="bi bi-bookmark"></i> <span>Save Article</span>`;
    }
  }
}

/**
 * Update all card quick bookmark buttons on the page
 */
function updateAllCardBookmarkButtons() {
  const bookmarkButtons = document.querySelectorAll(".card-bookmark-btn");
  bookmarkButtons.forEach((btn) => {
    const artId = Number(btn.dataset.articleId);
    if (!artId) return;
    const isSaved = appState.savedArticleIds.includes(artId);
    const icon = btn.querySelector("i");
    if (isSaved) {
      btn.classList.add("active");
      if (icon) {
        icon.className = "bi bi-bookmark-fill text-moss";
      }
    } else {
      btn.classList.remove("active");
      if (icon) {
        icon.className = "bi bi-bookmark";
      }
    }
  });
}

function initCardBookmarkButtons() {
  document.addEventListener("click", (e) => {
    const btn = e.target.closest(".card-bookmark-btn");
    if (!btn) return;
    e.preventDefault();
    e.stopPropagation();
    const artId = Number(btn.dataset.articleId);
    if (artId) {
      toggleSaveArticle(artId);
    }
  });
  updateAllCardBookmarkButtons();
}

/**
 * Feature 2: Interactive Share Button (Article Page)
 */
function initShareButton() {
  const shareBtn = document.querySelector("#article-share-btn");
  if (!shareBtn) return;

  shareBtn.addEventListener("click", async () => {
    const url = window.location.href;
    let copied = false;
    if (navigator.clipboard && window.isSecureContext) {
      try {
        await navigator.clipboard.writeText(url);
        copied = true;
      } catch (_) {}
    }
    if (!copied) {
      const ta = document.createElement("textarea");
      ta.value = url;
      ta.style.position = "fixed";
      ta.style.opacity = "0";
      document.body.appendChild(ta);
      ta.select();
      try {
        copied = document.execCommand("copy");
      } catch (_) {}
      document.body.removeChild(ta);
    }
    showToast("Article link copied to clipboard!");
    const originalHtml = shareBtn.innerHTML;
    shareBtn.innerHTML = `<i class="bi bi-check-lg text-success"></i> <span>Link Copied!</span>`;
    setTimeout(() => {
      shareBtn.innerHTML = originalHtml;
    }, 2000);
  });
}

/**
 * Feature 3: Live Image Preview (Article Editor Form)
 */
function initImagePreview() {
  const imageInput = document.querySelector("#article-image");
  const fileInput = document.querySelector("#image-file");
  const previewImg = document.querySelector(
    ".form-image-preview, .img-fluid[alt='Featured Image Preview']",
  );

  if (!previewImg) return;

  if (imageInput) {
    imageInput.addEventListener("input", (e) => {
      const url = e.target.value.trim();
      if (url) {
        previewImg.src = url;
      }
    });
  }

  if (fileInput) {
    fileInput.addEventListener("change", (e) => {
      const file = e.target.files?.[0];
      if (file && file.type.startsWith("image/")) {
        const objectUrl = URL.createObjectURL(file);
        previewImg.src = objectUrl;
      }
    });
  }
}

/**
 * Feature 4: Comments Section
 */
function initCommentsSection() {
  const form = document.querySelector("#comment-form");
  const list = document.querySelector("#comments-list");
  const countBadge = document.querySelector("#comment-count-badge");
  if (!form || !list || form.dataset.articleId) return;

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const nameInput = form.querySelector("#comment-name");
    const textInput = form.querySelector("#comment-text");
    const name = nameInput?.value.trim() || "Reader";
    const text = textInput?.value.trim() || "";

    if (!text) return;

    const initial = name.charAt(0).toUpperCase() || "R";
    const now = "Just now";

    const commentHtml = `
      <div class="card border p-3 bg-surface mb-3 comment-card">
        <div class="d-flex align-items-center gap-2 mb-2">
          <div class="bg-dark text-secondary d-flex align-items-center justify-content-center fw-bold small" style="width: 32px; height: 32px; font-family: var(--type-label-md-font);">
            ${escapeHtml(initial)}
          </div>
          <div>
            <span class="fw-semibold text-dark small" style="font-family: var(--font-sans);">${escapeHtml(name)}</span>
            <span class="label-md text-muted ms-2">&bull; ${now}</span>
          </div>
        </div>
        <p class="mb-0 text-secondary" style="font-family: var(--font-body); font-size: 1.15rem; line-height: 1.6;">${escapeHtml(text)}</p>
      </div>
    `;

    // Remove empty placeholder if present
    const emptyState = document.querySelector("#comments-empty-state");
    if (emptyState) emptyState.remove();

    list.insertAdjacentHTML("afterbegin", commentHtml);
    form.reset();
    showToast("Comment posted!");

    const count = list.querySelectorAll(".comment-card").length;
    if (countBadge) {
      countBadge.textContent = `${count} Comments`;
    }
  });
}

/**
 * Feature 5: Login Helper
 */
function initLoginHelpers() {
  const forgotBtn = document.querySelector("#forgot-password-link");
  if (forgotBtn) {
    forgotBtn.addEventListener("click", (e) => {
      e.preventDefault();
      alert("Administrator Account Credentials:\n\nEmail: admin@techverse.io\nPassword: admin123\n\nDatabase credentials can also be reset in db/seed.sql.");
    });
  }

  // Password visibility toggle
  const togglePassBtn = document.querySelector("#toggle-password-btn");
  const passInput = document.querySelector("#login-password");
  if (togglePassBtn && passInput) {
    togglePassBtn.addEventListener("click", () => {
      const isPass = passInput.getAttribute("type") === "password";
      passInput.setAttribute("type", isPass ? "text" : "password");
      togglePassBtn.innerHTML = isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
  }

  // Autofill button
  const autofillBtn = document.querySelector("#btn-fill-demo");
  const emailInput = document.querySelector("#login-email");
  if (autofillBtn && emailInput && passInput) {
    autofillBtn.addEventListener("click", () => {
      emailInput.value = "admin@techverse.io";
      passInput.value = "admin123";
      showToast("Demo credentials filled into form!");
    });
  }
}

/**
 * Feature 6: Admin Table Live Search & Filter
 */
function initAdminTableFilter() {
  const searchInput = document.querySelector(
    "input[placeholder='Filter articles by title...']",
  );
  const tableRows = document.querySelectorAll("tbody tr");

  if (!searchInput || !tableRows.length) return;

  searchInput.addEventListener("input", (e) => {
    const term = e.target.value.toLowerCase().trim();
    tableRows.forEach((row) => {
      const titleText =
        row.querySelector("td:nth-child(2)")?.textContent.toLowerCase() || "";
      row.style.display = titleText.includes(term) ? "" : "none";
    });
  });
}

/**
 * Feature 7: Interactive Bookmark Removals (Saved Page)
 */
function initSavedPageRemovals() {
  const removeButtons = document.querySelectorAll(".saved-row-card button");
  const countBadge = document.querySelector("#saved-count-badge");

  removeButtons.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const card = e.target.closest(".saved-row-card");
      if (card) {
        const artId = Number(card.dataset.articleId);
        if (artId) {
          const index = appState.savedArticleIds.indexOf(artId);
          if (index > -1) {
            appState.savedArticleIds.splice(index, 1);
            localStorage.setItem(
              "techverse-saved",
              JSON.stringify(appState.savedArticleIds),
            );
          }
        }
        card.style.transition = "opacity 0.25s ease, transform 0.25s ease";
        card.style.opacity = "0";
        card.style.transform = "translateX(15px)";
        setTimeout(() => {
          card.remove();
          const remaining = document.querySelectorAll(".saved-row-card").length;
          if (countBadge) {
            countBadge.textContent = `${remaining} ARTICLES BOOKMARKED`;
          }
          updateHeaderSavedBadge();
          showToast("Article removed from reading list.");
        }, 250);
      }
    });
  });
}

/**
 * Feature 8: Reading Progress Bar
 */
function initReadingProgressBar() {
  const bar = document.querySelector("#reading-progress-bar");
  if (!bar) return;

  window.addEventListener("scroll", () => {
    const scrollTop = window.scrollY || document.documentElement.scrollTop;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
    bar.style.width = `${Math.min(100, Math.max(0, progress))}%`;
  }, { passive: true });
}

/**
 * Feature 9: Typography Sizing Controls (Article Page)
 */
function initFontSizingControls() {
  const container = document.querySelector("#article-content-container");
  const btnDec = document.querySelector("#btn-font-decrease");
  const btnReset = document.querySelector("#btn-font-reset");
  const btnInc = document.querySelector("#btn-font-increase");

  if (!container || !btnDec || !btnReset || !btnInc) return;

  let currentScale = 1.0;

  btnDec.addEventListener("click", () => {
    if (currentScale > 0.85) {
      currentScale -= 0.1;
      container.style.fontSize = `${currentScale * 1.3}rem`;
    }
  });

  btnReset.addEventListener("click", () => {
    currentScale = 1.0;
    container.style.fontSize = "1.3rem";
  });

  btnInc.addEventListener("click", () => {
    if (currentScale < 1.35) {
      currentScale += 0.1;
      container.style.fontSize = `${currentScale * 1.3}rem`;
    }
  });
}

/**
 * DOMContentLoaded Lifecycle Event
 */
document.addEventListener("DOMContentLoaded", () => {
  initShareButton();
  initImagePreview();
  initAdminTableFilter();
  initSavedPageRemovals();
  initCommentsSection();
  initLoginHelpers();
  initReadingProgressBar();
  initFontSizingControls();
  initCardBookmarkButtons();
  updateHeaderSavedBadge();

  // Wire up save button on article page
  const saveBtn = document.querySelector("#article-save-btn");
  if (saveBtn) {
    const artId = Number(saveBtn.dataset.articleId) || 1;
    updateSaveButtonUI(artId);
    saveBtn.addEventListener("click", () => toggleSaveArticle(artId));
  }
});
