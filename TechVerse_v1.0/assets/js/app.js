/**
 * ==============================================================================
 * TechVerse - Client-Side Application Script
 *
 * TEACHING GUIDE FOR WEB TECH STUDENTS:
 * This script demonstrates core browser JavaScript fundamentals without frameworks:
 * 1. DOM Querying & Manipulation (document.querySelector, addEventListener)
 * 2. Asynchronous JavaScript & REST APIs (fetch, async/await, JSON parsing)
 * 3. Browser Storage (localStorage for persistent saved articles)
 * 4. Progressive Enhancement (HTML works standalone; JS enhances interactivity)
 * ==============================================================================
 */

// Global State Object: Stores active state during a browser session
const appState = {
  savedArticleIds: JSON.parse(localStorage.getItem("techverse-saved") || "[]"),
};

/**
 * Utility: Safe HTML Escaping
 * Prevents Cross-Site Scripting (XSS) when inserting dynamic strings into the DOM.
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
 * Uses standard Intl.DateTimeFormat built into modern web browsers.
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
 * Feature 1: Bookmark / Save Toggle (Using browser localStorage)
 * Demonstrates reading, modifying, and saving JSON arrays in localStorage.
 */
function toggleSaveArticle(articleId) {
  articleId = Number(articleId);
  const index = appState.savedArticleIds.indexOf(articleId);

  if (index > -1) {
    // Remove if already saved
    appState.savedArticleIds.splice(index, 1);
  } else {
    // Add if not present
    appState.savedArticleIds.push(articleId);
  }

  // Persist updated array in browser storage
  localStorage.setItem(
    "techverse-saved",
    JSON.stringify(appState.savedArticleIds),
  );

  // Update UI button state
  updateSaveButtonUI(articleId);
}

function updateSaveButtonUI(articleId) {
  const isSaved = appState.savedArticleIds.includes(Number(articleId));
  const saveBtn = document.querySelector("#article-save-btn");

  if (saveBtn) {
    if (isSaved) {
      saveBtn.classList.remove("btn-outline-secondary");
      saveBtn.classList.add("btn-warning", "text-dark");
      saveBtn.innerHTML = `<i class="bi bi-bookmark-fill"></i> <span>Saved</span>`;
    } else {
      saveBtn.classList.remove("btn-warning", "text-dark");
      saveBtn.classList.add("btn-outline-secondary");
      saveBtn.innerHTML = `<i class="bi bi-bookmark"></i> <span>Save</span>`;
    }
  }
}

/**
 * Feature 2: Interactive Share Button (Article Page)
 * Copies article URL with clipboard fallback and visual confirmation.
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
    const originalHtml = shareBtn.innerHTML;
    shareBtn.innerHTML = `<i class="bi bi-check-lg text-success"></i> <span>Copied!</span>`;
    setTimeout(() => {
      shareBtn.innerHTML = originalHtml;
    }, 2000);
  });
}

/**
 * Feature 3: Live Image Preview (Article Editor Form)
 * Handles both remote URL input and local file uploads in real-time.
 */
function initImagePreview() {
  const imageInput = document.querySelector("#article-image");
  const fileInput = document.querySelector("#image-file");
  const previewImg = document.querySelector(
    ".img-fluid[alt='Featured Image Preview']",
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
 * Feature 4: Interactive Discussion & Comments (Article Page)
 * Enables visitors and editors to post comments dynamically.
 */
function initCommentsSection() {
  const form = document.querySelector("#comment-form");
  const list = document.querySelector("#comments-list");
  const countBadge = document.querySelector("#comment-count-badge");
  if (!form || !list) return;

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
      <div class="card border rounded-3 p-3 bg-white mb-3 shadow-sm comment-card">
        <div class="d-flex align-items-center gap-2 mb-2">
          <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold small" style="width: 32px; height: 32px">
            ${escapeHtml(initial)}
          </div>
          <div>
            <span class="fw-semibold text-dark small">${escapeHtml(name)}</span>
            <span class="text-muted small">&bull; ${now}</span>
          </div>
        </div>
        <p class="mb-0 text-secondary small">${escapeHtml(text)}</p>
      </div>
    `;

    // Remove empty placeholder if present
    const emptyState = document.querySelector("#comments-empty-state");
    if (emptyState) emptyState.remove();

    list.insertAdjacentHTML("afterbegin", commentHtml);
    form.reset();

    const count = list.querySelectorAll(".comment-card").length;
    if (countBadge) {
      countBadge.textContent = `${count} Responses`;
    }
  });
}

/**
 * Feature 5: Login Helper (Forgot Password)
 */
function initLoginHelpers() {
  const forgotBtn = document.querySelector("#forgot-password-link");
  if (!forgotBtn) return;

  forgotBtn.addEventListener("click", (e) => {
    e.preventDefault();
    alert("Default Administrator Account:\n\nEmail: admin@techverse.io\nPassword: admin123\n\nDatabase credentials can also be reset in db/seed.sql.");
  });
}

/**
 * Feature 4: Admin Table Live Search & Filter
 * Demonstrates client-side table row filtering based on text inputs.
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
 * Feature 5: Interactive Bookmark Removals (Saved Page)
 * Demonstrates smooth DOM element deletion and state updating.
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
            countBadge.textContent = `${remaining} Articles Bookmarked`;
          }
        }, 250);
      }
    });
  });
}

/**
 * DOMContentLoaded Lifecycle Event
 * Initializes interactive features once the HTML document structure is fully parsed.
 */
document.addEventListener("DOMContentLoaded", () => {
  initShareButton();
  initImagePreview();
  initAdminTableFilter();
  initSavedPageRemovals();
  initCommentsSection();
  initLoginHelpers();

  // Wire up save button on article page
  const saveBtn = document.querySelector("#article-save-btn");
  if (saveBtn) {
    const artId = Number(saveBtn.dataset.articleId) || 1;
    updateSaveButtonUI(artId);
    saveBtn.addEventListener("click", () => toggleSaveArticle(artId));
  }
});
