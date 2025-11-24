<?php
session_start();
$userName = $_SESSION['user_name'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>ZentroBuy – Unified Shopping Launch Engine</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="ZentroBuy is a unified shopping launch engine – search once and open product results instantly on Amazon, Flipkart, Meesho, Croma, Reliance Digital and more.">

  <style>
    /* ---------- RESET ---------- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Poppins", sans-serif;
    }

    body {
      min-height: 100vh;
      background: radial-gradient(circle at top, #ffe9b3 0, #161623 45%, #050509 100%);
      color: #f9fafb;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      padding: 20px;
      overflow-x: hidden;
    }

    /* ---------- BACKGROUND ORNAMENTS ---------- */
    .blob {
      position: fixed;
      border-radius: 999px;
      filter: blur(70px);
      opacity: 0.6;
      z-index: -1;
      pointer-events: none;
      mix-blend-mode: screen;
    }
    .blob-1 {
      width: 260px;
      height: 260px;
      background: #facc15;
      top: -60px;
      left: -30px;
      animation: float 10s infinite alternate ease-in-out;
    }
    .blob-2 {
      width: 260px;
      height: 260px;
      background: #f97316;
      bottom: -80px;
      right: -40px;
      animation: float 12s infinite alternate ease-in-out;
    }

    @keyframes float {
      0% { transform: translate(0, 0) scale(1); }
      100% { transform: translate(25px, -30px) scale(1.1); }
    }

    @keyframes cardIn {
      from {
        opacity: 0;
        transform: translateY(20px) scale(.98);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    /* ---------- HERO HEADER BOX ---------- */
    .hero-header {
      width: 100%;
      max-width: 1100px;
      margin: 0 auto 16px auto;
      padding: 18px 28px;
      background: linear-gradient(135deg, rgba(15,23,42,0.96), rgba(30,64,175,0.95));
      border-radius: 28px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      box-shadow:
        0 10px 30px rgba(0,0,0,0.65),
        0 0 22px rgba(250,204,21,0.35);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255,255,255,0.08);
      animation: cardIn 0.7s ease-out;
    }

    .hero-left {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .logo-image-wrap {
      width: 48px;
      height: 48px;
      border-radius: 999px;
      border: 1px dashed rgba(249,250,251,0.7);
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(15,23,42,0.9);
      box-shadow: 0 10px 20px rgba(15,23,42,0.8);
      font-size: 0.75rem;
      color: #e5e7eb;
    }

    .logo-image {
      max-width: 100%;
      max-height: 100%;
      border-radius: 999px;
      object-fit: cover;
    }

    .hero-text {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .hero-title {
      font-size: 1.8rem;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .hero-pill {
      width: 28px;
      height: 28px;
      border-radius: 999px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      background: radial-gradient(circle at 30% 30%, #facc15, #f97316);
      color: #111827;
      box-shadow: 0 0 18px rgba(250,204,21,0.8);
    }

    .hero-subtitle {
      font-size: 0.92rem;
      color: #cbd5f5;
      max-width: 460px;
    }

    .hero-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .hero-btn {
      padding: 8px 18px;
      border-radius: 999px;
      cursor: pointer;
      font-size: 0.85rem;
      transition: all .2s;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 1px solid transparent;
    }

    .hero-btn.outline {
      background: rgba(15,23,42,0.6);
      border-color: rgba(248,250,252,0.6);
      color: #e5e7eb;
    }

    .hero-btn.outline:hover {
      background: rgba(15,23,42,1);
      box-shadow: 0 10px 20px rgba(15,23,42,0.7);
      transform: translateY(-1px);
    }

    .hero-btn.fill {
      background: linear-gradient(135deg,#fde047,#f97316);
      color: #111827;
      font-weight: 700;
      border-color: rgba(250,204,21,0.9);
      box-shadow: 0 0 18px rgba(250,204,21,0.7);
    }

    .hero-btn.fill:hover {
      transform: translateY(-1px);
      box-shadow: 0 14px 28px rgba(250,204,21,0.7);
    }

    .user-pill {
      padding: 7px 16px;
      border-radius: 999px;
      border: 1px solid rgba(148,163,184,0.6);
      background: rgba(15,23,42,0.85);
      color: #e5e7eb;
      font-size: 0.83rem;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      box-shadow: 0 8px 18px rgba(15,23,42,0.7);
    }

    /* ---------- MAIN APP BOX (MIDDLE BOX) ---------- */
    .app {
      width: 100%;
      max-width: 1100px;
      background: linear-gradient(145deg, rgba(15,23,42,0.95), rgba(30,64,175,0.9));
      border-radius: 28px;
      padding: 22px 24px 12px;
      box-shadow:
        0 26px 60px rgba(0, 0, 0, 0.7),
        0 0 0 1px rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(18px);
      border: 1px solid rgba(255,255,255,0.06);
      animation: cardIn 0.7s ease-out;
    }

    .tag-strip {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 18px;
      gap: 10px;
      flex-wrap: wrap;
    }

    .tag {
      font-size: 0.75rem;
      padding: 5px 10px;
      border-radius: 999px;
      background: rgba(15, 118, 110, 0.2);
      color: #a5f3fc;
      border: 1px solid rgba(34, 211, 238, 0.3);
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .tag-dot {
      width: 6px;
      height: 6px;
      border-radius: 999px;
      background: #22c55e;
      box-shadow: 0 0 10px rgba(34, 197, 94, 0.9);
    }

    .tag-helper {
      font-size: 0.75rem;
      color: #e5e7eb;
      opacity: 0.9;
    }

    /* ---------- FEATURE STRIP ---------- */
    .feature-strip {
      display: grid;
      grid-template-columns: repeat(auto-fit,minmax(180px,1fr));
      gap: 10px;
      margin-bottom: 16px;
    }

    .feature-card {
      border-radius: 18px;
      padding: 10px 12px;
      background: rgba(15,23,42,0.85);
      border: 1px solid rgba(148,163,184,0.35);
      font-size: 0.78rem;
      color: #e5e7eb;
    }

    .feature-title {
      font-weight: 600;
      margin-bottom: 4px;
      font-size: 0.8rem;
    }

    /* ---------- SEARCH BAR ---------- */
    .search-section {
      margin-bottom: 18px;
    }

    .search-label {
      font-size: 0.85rem;
      color: #e5e7eb;
      margin-bottom: 6px;
      opacity: 0.9;
    }

    .search-row {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .search-wrapper {
      flex: 1 1 240px;
      position: relative;
    }

    .search-input {
      width: 100%;
      padding: 12px 44px 12px 40px;
      border-radius: 999px;
      border: 1px solid rgba(148, 163, 184, 0.35);
      background: rgba(15,23,42,0.85);
      color: #f9fafb;
      font-size: 0.95rem;
      outline: none;
      transition: all 0.2s ease;
      box-shadow: inset 0 0 0 1px rgba(15,23,42,0.6);
    }

    .search-input::placeholder {
      color: #64748b;
    }

    .search-input:focus {
      border-color: rgba(250, 204, 21, 0.9);
      box-shadow:
        0 0 0 1px rgba(250, 204, 21, 0.6),
        0 0 24px rgba(250, 204, 21, 0.3);
      background: rgba(15,23,42,1);
    }

    .search-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 1.05rem;
      opacity: 0.85;
    }

    .clear-btn {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      outline: none;
      background: transparent;
      color: #9ca3af;
      font-size: 0.95rem;
      cursor: pointer;
      display: none;
    }

    .search-btn {
      flex: 0 0 auto;
      padding: 11px 22px;
      border-radius: 999px;
      border: none;
      cursor: pointer;
      font-size: 0.9rem;
      font-weight: 600;
      letter-spacing: 0.03em;
      text-transform: uppercase;
      background: linear-gradient(135deg, #fde047, #f97316);
      color: #111827;
      box-shadow:
        0 10px 20px rgba(248, 181, 33, 0.45),
        0 0 0 1px rgba(180, 83, 9, 0.5);
      transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .search-btn:hover {
      transform: translateY(-1px) scale(1.01);
      filter: brightness(1.05);
      box-shadow:
        0 14px 30px rgba(248, 181, 33, 0.55),
        0 0 0 1px rgba(180, 83, 9, 0.7);
    }

    .search-btn:active {
      transform: translateY(1px) scale(0.99);
      box-shadow:
        0 4px 12px rgba(248, 181, 33, 0.4),
        0 0 0 1px rgba(180, 83, 9, 0.4);
    }

    /* ---------- RESULT HEADER ---------- */
    .results-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 4px 4px 10px;
      font-size: 0.8rem;
      color: #9ca3af;
      gap: 8px;
      flex-wrap: wrap;
    }

    .query-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 3px 9px;
      border-radius: 999px;
      background: rgba(15, 23, 42, 0.75);
      border: 1px solid rgba(148, 163, 184, 0.5);
      font-size: 0.8rem;
    }

    .query-pill span {
      max-width: 180px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    /* ---------- GRID OF SITES ---------- */
    .sites-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 14px;
      margin-bottom: 18px;
    }

    .site-card {
      position: relative;
      padding: 18px 16px 16px;
      border-radius: 22px;
      background: radial-gradient(circle at top left, rgba(248, 250, 252, 0.10), rgba(15,23,42,0.98));
      border: 1px solid rgba(148, 163, 184, 0.5);
      box-shadow:
        0 16px 30px rgba(15, 23, 42, 0.9),
        inset 0 0 0 1px rgba(15, 23, 42, 0.95);
      cursor: pointer;
      overflow: visible;
      transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
      transform-origin: center;
      min-height: 220px;
    }

    .site-card::before {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at top right, rgba(250,204,21,0.15), transparent 55%);
      opacity: 0;
      transition: opacity 0.25s ease;
    }

    .site-card:hover {
      transform: translateY(-6px) scale(1.05);
      border-color: rgba(250, 204, 21, 0.9);
      box-shadow:
        0 22px 50px rgba(15, 23, 42, 0.98),
        0 0 0 1px rgba(250, 204, 21, 0.65);
      background: radial-gradient(circle at top left, rgba(248, 250, 252, 0.18), rgba(15,23,42,1));
    }

    .site-card:hover::before {
      opacity: 1;
    }

    .site-top-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 7px;
    }

    .site-info {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .site-icon {
      width: 34px;
      height: 34px;
      border-radius: 30%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 0.9rem;
      color: #020617;
      box-shadow: 0 0 18px rgba(15,23,42,0.8);
    }

    .site-logo-img {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      object-fit: contain;
      background: #ffffff;
      padding: 4px;
      box-shadow: 0 0 16px rgba(15, 23, 42, 0.9);
    }

    .site-name {
      font-size: 0.95rem;
      font-weight: 600;
    }

    .site-url {
      font-size: 0.7rem;
      color: #9ca3af;
    }

    .badge {
      font-size: 0.7rem;
      padding: 3px 8px;
      border-radius: 999px;
      border: 1px solid rgba(59, 130, 246, 0.6);
      background: rgba(37, 99, 235, 0.2);
      color: #dbeafe;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    .site-desc {
      font-size: 0.8rem;
      color: #e5e7eb;
      margin-bottom: 8px;
      min-height: 32px;
    }

    .site-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 6px;
      font-size: 0.78rem;
      color: #9ca3af;
    }

    .open-btn {
      padding: 6px 12px;
      border-radius: 999px;
      border: none;
      font-size: 0.78rem;
      font-weight: 600;
      cursor: pointer;
      background: rgba(250, 204, 21, 0.9);
      color: #111827;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      box-shadow:
        0 6px 10px rgba(250, 204, 21, 0.4),
        0 0 0 1px rgba(180, 83, 9, 0.5);
      transition: transform 0.12s ease, box-shadow 0.12s ease, filter 0.12s ease;
    }

    .open-btn:hover {
      transform: translateY(-1px);
      filter: brightness(1.03);
      box-shadow:
        0 10px 16px rgba(250, 204, 21, 0.5),
        0 0 0 1px rgba(180, 83, 9, 0.7);
    }

    .open-btn:active {
      transform: translateY(1px);
      box-shadow:
        0 4px 8px rgba(250, 204, 21, 0.45),
        0 0 0 1px rgba(180, 83, 9, 0.6);
    }

    .note {
      font-size: 0.7rem;
      opacity: 0.85;
    }

    .empty-state {
      text-align: center;
      padding: 26px 14px 14px;
      font-size: 0.9rem;
      color: #cbd5f5;
      opacity: 0.9;
      animation: fadeIn 0.6s ease-out;
    }

    .empty-state span {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 999px;
      border: 1px dashed rgba(148,163,184,0.6);
      font-size: 0.8rem;
      margin-top: 6px;
      color: #e5e7eb;
      background: rgba(15,23,42,0.8);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(4px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .analysis-panel {
      position: relative;
      margin-top: 10px;
      background: #0f172a;
      border-radius: 16px;
      padding: 10px 12px;
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.7);
      border: 1px solid #facc15;
      opacity: 0;
      max-height: 0;
      overflow: hidden;
      pointer-events: none;
      transition: opacity 0.2s ease, max-height 0.25s ease;
      z-index: 1;
    }

    .site-card:hover .analysis-panel {
      opacity: 1;
      max-height: 260px;
      pointer-events: auto;
    }

    .analysis-title {
      font-size: 0.8rem;
      font-weight: 600;
      margin-bottom: 6px;
      color: #fef9c3;
    }

    .analysis-list {
      list-style: none;
      font-size: 0.75rem;
      color: #e5e7eb;
      max-height: 200px;
      overflow-y: auto;
    }

    .analysis-list li + li {
      margin-top: 3px;
    }

    .footer {
      border-top: 1px solid rgba(148,163,184,0.4);
      padding-top: 10px;
      margin-top: 4px;
      display: grid;
      grid-template-columns: repeat(auto-fit,minmax(180px,1fr));
      gap: 10px;
      font-size: 0.78rem;
      color: #e5e7eb;
    }

    .footer-section-title {
      font-weight: 600;
      margin-bottom: 4px;
      font-size: 0.8rem;
    }

    .footer a {
      color: #e5e7eb;
      text-decoration: none;
      font-size: 0.76rem;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    .footer-bottom {
      grid-column: 1 / -1;
      text-align: center;
      font-size: 0.72rem;
      color: #9ca3af;
      margin-top: 2px;
    }

    @media (max-width: 640px) {
      .hero-header {
        flex-direction: column;
        align-items: flex-start;
      }
      .hero-actions {
        width: 100%;
        justify-content: flex-start;
      }
      .app {
        padding: 20px 18px 10px;
        border-radius: 22px;
      }
      .hero-title {
        font-size: 1.4rem;
      }
    }
  </style>
</head>
<body>
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>

  <!-- HERO HEADER BOX -->
  <div class="hero-header">
    <div class="hero-left">
      <div class="logo-image-wrap">
        <!-- Replace with your logo later -->
       <div class="logo-image-wrap">
    <img src="logo.png" alt="ZentroBuy Logo" class="logo-image" />
</div>

      </div>
      <div class="hero-text">
        <div class="hero-title">
          <span class="hero-pill">Z</span>
            ZENTROBUY
        </div>
        <p class="hero-subtitle">
          ZentroBuy is your unified shopping launch engine – search once and open results instantly across Amazon, Flipkart, Meesho & more.
        </p>
      </div>
    </div>

    <div class="hero-actions">
      <?php if ($userName): ?>
        <!-- Logged in: contact + username pill only -->
        <button class="hero-btn outline" onclick="location.href='contact.php'">Contact</button>
        <div class="user-pill">
          <span>👋</span>
          <span>Hello, <?= htmlspecialchars($userName) ?></span>
        </div>
      <?php else: ?>
        <!-- Not logged in: show all three buttons -->
        <button class="hero-btn outline" onclick="location.href='contact.php'">Contact</button>
        <button class="hero-btn outline" onclick="location.href='login.php'">Login</button>
        <button class="hero-btn fill" onclick="location.href='register.php'">Register</button>
      <?php endif; ?>
    </div>
  </div>

  <!-- MAIN APP BOX -->
  <div class="app">
    <div class="tag-strip">
      <div class="tag">
        <span class="tag-dot"></span>
        Multi-store product launcher by ZentroBuy
      </div>
      <div class="tag-helper">
        Type once, then jump to every store’s search results in new tabs.
      </div>
    </div>

    <section class="feature-strip">
      <div class="feature-card">
        <div class="feature-title">Unified search</div>
        <p>ZentroBuy connects your query to multiple Indian shopping sites at once.</p>
      </div>
      <div class="feature-card">
        <div class="feature-title">One-click launch</div>
        <p>Open Amazon, Flipkart, Meesho, Croma and more with a single tap.</p>
      </div>
      <div class="feature-card">
        <div class="feature-title">Clean & focused</div>
        <p>No ads, no chaos – just a smooth launchpad for smarter shopping.</p>
      </div>
    </section>

    <!-- Search -->
    <section class="search-section">
      <div class="search-label">What are you shopping for today?</div>
      <form id="searchForm">
        <div class="search-row">
          <div class="search-wrapper">
            <span class="search-icon">🔍</span>
            <input
              type="text"
              id="searchInput"
              class="search-input"
              placeholder="Example: mechanical keyboard, gaming laptop, wireless earbuds..."
              autocomplete="off"
            />
            <button type="button" class="clear-btn" id="clearBtn" title="Clear search">✕</button>
          </div>
          <button type="submit" class="search-btn">
            Search
            <span>↵</span>
          </button>
        </div>
      </form>
    </section>

    <div class="results-header">
      <div id="resultInfo">Type a product name and hit search.</div>
      <div id="queryTag" style="display:none;" class="query-pill">
        <strong>Query:</strong>
        <span id="queryText"></span>
      </div>
    </div>

    <section id="sitesSection">
      <div class="empty-state" id="emptyState">
        Start by searching for something like <strong>“keyboards”</strong> or <strong>“gaming mouse”</strong>.
        <br />
        <span>ZentroBuy will open your search on each supported shopping site in a new tab.</span>
      </div>

      <div class="sites-grid" id="sitesGrid" style="display:none;"></div>
    </section>

    <footer class="footer">
      <div>
        <div class="footer-section-title">Contact</div>
        <p>Email: zentrobuyforyou69@gmail.com</p>
        <p>Phone: +91-9113963499</p>
      </div>
      <div>
        <div class="footer-section-title">Quick links</div>
        <p><a href="login.php">Login</a> · <a href="register.php">Register</a></p>
        <p><a href="privacy.html">Privacy policy</a></p>
      </div>
      <div>
        <div class="footer-section-title">About ZentroBuy</div>
        <p>ZentroBuy is a unified shopping launch engine that helps you explore products across your favourite Indian stores from a single search box.</p>
      </div>
      <div class="footer-bottom">
        © <span id="yearSpan"></span> ZentroBuy. All rights reserved.
      </div>
    </footer>
  </div>

  <script>
    const shoppingSites = [
      {
        name: "Amazon",
        domain: "amazon.in",
        searchUrl: "https://www.amazon.in/s?k=",
        iconLabel: "A",
        iconBg: "linear-gradient(135deg,#facc15,#f97316)",
        image: "amz.jpg",
        desc: "Huge variety, fast delivery & frequent deals across categories.",
        tag: "Popular",
        highlights: [
          "Great for almost every category – from electronics to daily essentials.",
          "Fast delivery options and easy returns with Prime services.",
          "Strong review system to help you judge products quickly."
        ]
      },
      {
        name: "Flipkart",
        domain: "flipkart.com",
        searchUrl: "https://www.flipkart.com/search?q=",
        iconLabel: "F",
        iconBg: "linear-gradient(135deg,#38bdf8,#2563eb)",
        image: "flk.jpg",
        desc: "Electronics, fashion, and home essentials with big discounts.",
        tag: "Top pick",
        highlights: [
          "Known for strong offers on mobiles, laptops and electronics.",
          "Frequently runs big sale events with heavy discounts.",
          "Good mix of branded and budget products for most categories."
        ]
      },
      {
        name: "Meesho",
        domain: "meesho.com",
        searchUrl: "https://www.meesho.com/search?q=",
        iconLabel: "M",
        iconBg: "linear-gradient(135deg,#fb7185,#ec4899)",
        image: "mesho.jpg",
        desc: "Budget-friendly products and trendy collections from sellers.",
        tag: "Budget",
        highlights: [
          "Focused on budget-friendly and value-for-money products.",
          "Lots of fashion and home items from small sellers.",
          "Good choice when you want lower priced options."
        ]
      },
      {
        name: "Croma",
        domain: "croma.com",
        searchUrl: "https://www.croma.com/search/?text=",
        iconLabel: "C",
        iconBg: "linear-gradient(135deg,#4ade80,#22c55e)",
        image: "croma.png",
        desc: "Trusted place for electronics, gadgets & appliances.",
        tag: "Electronics",
        highlights: [
          "Specialises in electronics, gadgets and large appliances.",
          "Backed by an offline store network for support.",
          "Good for buying from official and well-known brands."
        ]
      },
      {
        name: "Reliance Digital",
        domain: "reliancedigital.in",
        searchUrl: "https://www.reliancedigital.in/search?q=",
        iconLabel: "R",
        iconBg: "linear-gradient(135deg,#f97316,#ef4444)",
        image: "re.png",
        desc: "Latest devices and home tech from major brands.",
        tag: "Gadgets",
        highlights: [
          "Strong focus on electronics, TVs, gadgets and home tech.",
          "Backed by Reliance stores for offline experience and support.",
          "Often has exchange and finance offers on big purchases."
        ]
      }
    ];

    const searchForm = document.getElementById("searchForm");
    const searchInput = document.getElementById("searchInput");
    const clearBtn = document.getElementById("clearBtn");
    const resultInfo = document.getElementById("resultInfo");
    const sitesGrid = document.getElementById("sitesGrid");
    const emptyState = document.getElementById("emptyState");
    const queryTag = document.getElementById("queryTag");
    const queryText = document.getElementById("queryText");
    const yearSpan = document.getElementById("yearSpan");

    if (yearSpan) {
      yearSpan.textContent = new Date().getFullYear();
    }

    function buildSiteCards(query) {
      const trimmed = query.trim();
      if (!trimmed) return;

      const encoded = encodeURIComponent(trimmed);
      sitesGrid.innerHTML = "";

      shoppingSites.forEach((site, index) => {
        const url = site.searchUrl + encoded;

        const card = document.createElement("article");
        card.className = "site-card";
        card.style.animation = `fadeIn 0.35s ease-out ${index * 0.05}s both`;

        card.onclick = () => {
          window.open(url, "_blank");
        };

        const stopClick = (e) => e.stopPropagation();

        let iconEl;
        if (site.image) {
          iconEl = document.createElement("img");
          iconEl.src = site.image;
          iconEl.alt = site.name + " logo";
          iconEl.className = "site-logo-img";
        } else {
          iconEl = document.createElement("div");
          iconEl.className = "site-icon";
          iconEl.textContent = site.iconLabel;
          iconEl.style.background = site.iconBg;
        }

        const siteInfo = document.createElement("div");
        siteInfo.className = "site-info";

        const textBlock = document.createElement("div");
        const nameEl = document.createElement("div");
        nameEl.className = "site-name";
        nameEl.textContent = site.name;

        const urlEl = document.createElement("div");
        urlEl.className = "site-url";
        urlEl.textContent = site.domain;

        textBlock.appendChild(nameEl);
        textBlock.appendChild(urlEl);

        siteInfo.appendChild(iconEl);
        siteInfo.appendChild(textBlock);

        const badge = document.createElement("div");
        badge.className = "badge";
        badge.textContent = site.tag;

        const topRow = document.createElement("div");
        topRow.className = "site-top-row";
        topRow.appendChild(siteInfo);
        topRow.appendChild(badge);

        const descEl = document.createElement("p");
        descEl.className = "site-desc";
        descEl.textContent = site.desc;

        const footer = document.createElement("div");
        footer.className = "site-footer";

        const note = document.createElement("span");
        note.className = "note";
        note.textContent = "Opens search results in a new tab";

        const btn = document.createElement("button");
        btn.className = "open-btn";
        btn.type = "button";
        btn.innerHTML = `Open <span>↗</span>`;
        btn.addEventListener("click", (e) => {
          stopClick(e);
          window.open(url, "_blank");
        });

        footer.appendChild(note);
        footer.appendChild(btn);

        const analysis = document.createElement("div");
        analysis.className = "analysis-panel";

        const title = document.createElement("div");
        title.className = "analysis-title";
        title.textContent = site.name + " – why use it with ZentroBuy for \"" + trimmed + "\"?";

        const list = document.createElement("ul");
        list.className = "analysis-list";

        const highlights = site.highlights || [];
        highlights.forEach(point => {
          const li = document.createElement("li");
          li.textContent = point;
          list.appendChild(li);
        });

        const liExtra = document.createElement("li");
        liExtra.style.marginTop = "6px";
        liExtra.textContent =
          "Click 'Open' to see live results for \"" + trimmed + "\" on " + site.name + ".";
        list.appendChild(liExtra);

        analysis.appendChild(title);
        analysis.appendChild(list);

        card.appendChild(topRow);
        card.appendChild(descEl);
        card.appendChild(footer);
        card.appendChild(analysis);

        sitesGrid.appendChild(card);
      });

      emptyState.style.display = "none";
      sitesGrid.style.display = "grid";
      queryTag.style.display = "inline-flex";
      queryText.textContent = trimmed;
      resultInfo.textContent = `Showing shopping sites for “${trimmed}” via ZentroBuy`;
    }

    searchForm.addEventListener("submit", (event) => {
      event.preventDefault();
      const value = searchInput.value;
      if (!value.trim()) {
        resultInfo.textContent = "Please type a product name before searching.";
        return;
      }
      buildSiteCards(value);
      toggleClearButton();

      fetch('log_search.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ query: value })
      }).catch(() => {});
    });

    function toggleClearButton() {
      if (searchInput.value.trim()) {
        clearBtn.style.display = "block";
      } else {
        clearBtn.style.display = "none";
      }
    }

    searchInput.addEventListener("input", () => {
      toggleClearButton();
    });

    clearBtn.addEventListener("click", () => {
      searchInput.value = "";
      toggleClearButton();
      sitesGrid.style.display = "none";
      emptyState.style.display = "block";
      queryTag.style.display = "none";
      resultInfo.textContent = "Type a product name and hit search.";
      searchInput.focus();
    });

    setTimeout(() => {
      if (!searchInput.value.trim()) {
        searchInput.placeholder = "Try: keyboards, gaming mouse, smart watch...";
      }
    }, 1200);
  </script>
</body>
</html>
