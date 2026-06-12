<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="PureBar Soaps – Handcrafted artisan soaps made with natural botanicals, essential oils, and skin-loving ingredients. Shop lavender, charcoal, oatmeal, rose, aloe vera, and citrus soaps." />
  <meta name="keywords" content="handmade soap, artisan soap, natural soap, organic soap, lavender soap, charcoal soap, oatmeal soap, rose soap, aloe vera soap, citrus soap" />
  <meta name="author" content="PureBar Soaps" />
  <meta property="og:title" content="PureBar Soaps – Handcrafted Natural Soaps" />
  <meta property="og:description" content="Artisan soaps made with love, botanicals & essential oils." />
  <meta property="og:type" content="website" />
  <title>PureBar Soaps – Handcrafted Natural Artisan Soaps</title>

  <!-- Google Fonts: Cormorant Garamond (display) + DM Sans (body) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet" />

  <style>
    /* ============================================================
       CSS CUSTOM PROPERTIES – Natural Artisan Palette
    ============================================================ */
    :root {
      --cream:        #faf6f0;
      --parchment:    #f2ebe0;
      --sand:         #e8ddd0;
      --clay:         #c8a882;
      --terracotta:   #b5724a;
      --bark:         #7a4f35;
      --forest:       #4a6741;
      --sage:         #8aaa7e;
      --dusty-rose:   #c9898b;
      --charcoal:     #2c2c2c;
      --ink:          #1a1a1a;
      --white:        #ffffff;
      --muted:        #8a7f74;
      --border:       #ddd5c8;
      --shadow:       rgba(90,60,30,0.12);
      --shadow-deep:  rgba(90,60,30,0.22);

      --font-display: 'Cormorant Garamond', Georgia, serif;
      --font-body:    'DM Sans', system-ui, sans-serif;

      --radius-sm:    6px;
      --radius-md:    12px;
      --radius-lg:    20px;
      --radius-xl:    32px;

      --transition:   0.3s cubic-bezier(0.4, 0, 0.2, 1);
      --transition-slow: 0.6s cubic-bezier(0.4, 0, 0.2, 1);

      --max-width:    1280px;
      --header-h:     72px;
    }

    /* ============================================================
       RESET & BASE
    ============================================================ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; font-size: 16px; }
    body {
      font-family: var(--font-body);
      background: var(--cream);
      color: var(--charcoal);
      line-height: 1.6;
      overflow-x: hidden;
    }
    img { max-width: 100%; display: block; }
    a { color: inherit; text-decoration: none; }
    ul { list-style: none; }
    button { cursor: pointer; border: none; background: none; font-family: inherit; }
    input, textarea, select { font-family: inherit; }

    /* Visually hidden (accessibility) */
    .sr-only {
      position: absolute; width: 1px; height: 1px;
      padding: 0; margin: -1px; overflow: hidden;
      clip: rect(0,0,0,0); white-space: nowrap; border: 0;
    }

    /* Skip link */
    .skip-link {
      position: absolute; top: -100%; left: 1rem;
      background: var(--bark); color: var(--white);
      padding: 0.5rem 1rem; border-radius: var(--radius-sm);
      z-index: 9999; transition: top 0.2s;
    }
    .skip-link:focus { top: 1rem; }

    /* ============================================================
       TYPOGRAPHY HELPERS
    ============================================================ */
    .display-xl {
      font-family: var(--font-display);
      font-size: clamp(2.8rem, 6vw, 5.5rem);
      font-weight: 300;
      line-height: 1.1;
      letter-spacing: -0.02em;
    }
    .display-lg {
      font-family: var(--font-display);
      font-size: clamp(2rem, 4vw, 3.5rem);
      font-weight: 400;
      line-height: 1.2;
    }
    .display-md {
      font-family: var(--font-display);
      font-size: clamp(1.5rem, 3vw, 2.4rem);
      font-weight: 500;
      line-height: 1.25;
    }
    .section-label {
      font-size: 0.7rem;
      font-weight: 600;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--terracotta);
    }
    .body-lg { font-size: 1.125rem; line-height: 1.7; }
    .body-sm { font-size: 0.875rem; }
    .muted { color: var(--muted); }

    /* ============================================================
       LAYOUT HELPERS
    ============================================================ */
    .container { max-width: var(--max-width); margin: 0 auto; padding: 0 1.5rem; }
    .section { padding: 6rem 0; }
    .section-sm { padding: 3rem 0; }
    .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; }
    .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
    .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; }
    .flex { display: flex; }
    .flex-center { display: flex; align-items: center; justify-content: center; }
    .flex-between { display: flex; align-items: center; justify-content: space-between; }
    .gap-1 { gap: 0.5rem; }
    .gap-2 { gap: 1rem; }
    .gap-3 { gap: 1.5rem; }
    .text-center { text-align: center; }

    /* ============================================================
       BUTTONS
    ============================================================ */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.75rem 1.75rem;
      border-radius: var(--radius-sm);
      font-size: 0.875rem;
      font-weight: 500;
      letter-spacing: 0.04em;
      transition: var(--transition);
      cursor: pointer;
    }
    .btn-primary {
      background: var(--bark);
      color: var(--white);
      border: 2px solid var(--bark);
    }
    .btn-primary:hover {
      background: var(--terracotta);
      border-color: var(--terracotta);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px var(--shadow-deep);
    }
    .btn-outline {
      background: transparent;
      color: var(--bark);
      border: 2px solid var(--bark);
    }
    .btn-outline:hover {
      background: var(--bark);
      color: var(--white);
      transform: translateY(-2px);
    }
    .btn-ghost {
      background: transparent;
      color: var(--charcoal);
      border: 2px solid var(--border);
      padding: 0.6rem 1.25rem;
    }
    .btn-ghost:hover { border-color: var(--clay); color: var(--bark); }
    .btn-sm { padding: 0.5rem 1.1rem; font-size: 0.8rem; }
    .btn-lg { padding: 1rem 2.5rem; font-size: 1rem; }
    .btn-full { width: 100%; justify-content: center; }

    /* ============================================================
       HEADER & NAVIGATION
    ============================================================ */
    #header {
      position: fixed; top: 0; left: 0; right: 0;
      height: var(--header-h);
      background: rgba(250,246,240,0.95);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
      z-index: 1000;
      transition: box-shadow var(--transition);
    }
    #header.scrolled { box-shadow: 0 4px 24px var(--shadow); }
    .header-inner {
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 2rem;
    }
    .logo {
      display: flex;
      flex-direction: column;
      line-height: 1;
    }
    .logo-name {
      font-family: var(--font-display);
      font-size: 1.6rem;
      font-weight: 600;
      color: var(--bark);
      letter-spacing: -0.01em;
    }
    .logo-tagline {
      font-size: 0.6rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--muted);
      font-weight: 500;
    }
    .nav-links {
      display: flex;
      align-items: center;
      gap: 2rem;
    }
    .nav-links a {
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--charcoal);
      transition: color var(--transition);
      position: relative;
    }
    .nav-links a::after {
      content: '';
      position: absolute;
      bottom: -4px; left: 0; right: 0;
      height: 2px;
      background: var(--terracotta);
      transform: scaleX(0);
      transform-origin: center;
      transition: transform var(--transition);
    }
    .nav-links a:hover { color: var(--terracotta); }
    .nav-links a:hover::after { transform: scaleX(1); }

    .header-actions { display: flex; align-items: center; gap: 0.75rem; }
    .icon-btn {
      width: 40px; height: 40px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      color: var(--charcoal);
      transition: var(--transition);
      background: transparent;
      border: 1.5px solid transparent;
      position: relative;
    }
    .icon-btn:hover {
      background: var(--parchment);
      border-color: var(--border);
      color: var(--bark);
    }
    .icon-btn svg { width: 20px; height: 20px; }
    .cart-badge {
      position: absolute;
      top: -4px; right: -4px;
      background: var(--terracotta);
      color: var(--white);
      font-size: 0.65rem;
      font-weight: 700;
      width: 18px; height: 18px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      display: none;
    }
    .cart-badge.visible { display: flex; }

    /* Search bar */
    .search-overlay {
      position: fixed; inset: 0;
      background: rgba(26,26,26,0.6);
      z-index: 2000;
      display: none;
      align-items: flex-start;
      justify-content: center;
      padding-top: 100px;
    }
    .search-overlay.open { display: flex; }
    .search-box {
      background: var(--white);
      border-radius: var(--radius-lg);
      padding: 2rem;
      width: min(600px, 92vw);
      box-shadow: 0 24px 64px rgba(0,0,0,0.2);
    }
    .search-box h3 {
      font-family: var(--font-display);
      font-size: 1.4rem;
      margin-bottom: 1rem;
    }
    .search-input-wrap { position: relative; }
    .search-input-wrap input {
      width: 100%;
      padding: 0.85rem 3rem 0.85rem 1.25rem;
      border: 2px solid var(--border);
      border-radius: var(--radius-sm);
      font-size: 1rem;
      background: var(--cream);
      outline: none;
      transition: border-color var(--transition);
    }
    .search-input-wrap input:focus { border-color: var(--clay); }
    .search-close {
      position: absolute; right: 0.75rem; top: 50%;
      transform: translateY(-50%);
      background: none; border: none; color: var(--muted);
      cursor: pointer; font-size: 1.2rem;
    }
    #search-results {
      margin-top: 1.25rem;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
      gap: 0.75rem;
      max-height: 360px;
      overflow-y: auto;
    }
    .search-result-item {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.75rem;
      border: 1.5px solid var(--border);
      border-radius: var(--radius-sm);
      cursor: pointer;
      transition: var(--transition);
      text-align: left;
    }
    .search-result-item:hover { border-color: var(--clay); background: var(--parchment); }
    .search-result-img {
      width: 48px; height: 48px;
      border-radius: var(--radius-sm);
      object-fit: cover;
      flex-shrink: 0;
    }
    .search-result-info { flex: 1; overflow: hidden; }
    .search-result-name { font-size: 0.8rem; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .search-result-price { font-size: 0.75rem; color: var(--terracotta); font-weight: 600; }

    /* Mobile menu */
    .hamburger {
      display: none;
      flex-direction: column;
      gap: 5px;
      padding: 6px;
      cursor: pointer;
    }
    .hamburger span {
      display: block;
      width: 22px; height: 2px;
      background: var(--charcoal);
      border-radius: 2px;
      transition: var(--transition);
    }
    .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .hamburger.open span:nth-child(2) { opacity: 0; }
    .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

    .mobile-menu {
      display: none;
      position: fixed;
      top: var(--header-h); left: 0; right: 0;
      background: var(--cream);
      border-bottom: 1px solid var(--border);
      padding: 1.5rem;
      z-index: 999;
      flex-direction: column;
      gap: 0.5rem;
      box-shadow: 0 8px 32px var(--shadow);
    }
    .mobile-menu.open { display: flex; }
    .mobile-menu a {
      display: block;
      padding: 0.75rem 0.5rem;
      font-size: 1rem;
      font-weight: 500;
      border-bottom: 1px solid var(--border);
      color: var(--charcoal);
    }
    .mobile-menu a:last-child { border-bottom: none; }

    /* ============================================================
       HERO SECTION
    ============================================================ */
    #hero {
      min-height: 100vh;
      display: flex;
      align-items: center;
      position: relative;
      overflow: hidden;
      padding-top: var(--header-h);
      background: var(--parchment);
    }
    .hero-bg {
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 80% 60% at 70% 40%, rgba(200,168,130,0.18) 0%, transparent 60%),
        radial-gradient(ellipse 60% 80% at 20% 80%, rgba(138,170,126,0.12) 0%, transparent 55%),
        linear-gradient(160deg, var(--parchment) 0%, var(--cream) 100%);
    }
    /* Decorative circles */
    .hero-bg::before {
      content: '';
      position: absolute;
      width: 500px; height: 500px;
      border-radius: 50%;
      border: 1px solid rgba(200,168,130,0.3);
      top: 10%; right: -100px;
      animation: rotateRing 40s linear infinite;
    }
    .hero-bg::after {
      content: '';
      position: absolute;
      width: 300px; height: 300px;
      border-radius: 50%;
      border: 1px solid rgba(138,170,126,0.25);
      bottom: 15%; right: 5%;
      animation: rotateRing 28s linear infinite reverse;
    }
    @keyframes rotateRing { to { transform: rotate(360deg); } }

    .hero-content {
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4rem;
      align-items: center;
      min-height: calc(100vh - var(--header-h));
      padding: 4rem 0;
    }
    .hero-text {}
    .hero-text .section-label { margin-bottom: 1.5rem; display: block; }
    .hero-title { color: var(--ink); margin-bottom: 1.5rem; }
    .hero-title em { color: var(--terracotta); font-style: italic; }
    .hero-desc { color: var(--muted); margin-bottom: 2.5rem; max-width: 480px; }
    .hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 3rem; }
    .hero-stats { display: flex; gap: 2.5rem; }
    .stat-item {}
    .stat-num {
      font-family: var(--font-display);
      font-size: 2rem;
      font-weight: 600;
      color: var(--bark);
      line-height: 1;
    }
    .stat-label { font-size: 0.75rem; color: var(--muted); margin-top: 0.25rem; letter-spacing: 0.05em; }

    .hero-visual {
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }
    .hero-soap-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1rem;
      width: 100%;
      max-width: 420px;
    }
    .hero-soap-card {
      background: var(--white);
      border-radius: var(--radius-lg);
      overflow: hidden;
      box-shadow: 0 8px 32px var(--shadow);
      transition: transform var(--transition);
      animation: floatUp 0.8s ease both;
    }
    .hero-soap-card:nth-child(1) { animation-delay: 0.1s; }
    .hero-soap-card:nth-child(2) { animation-delay: 0.2s; margin-top: 1.5rem; }
    .hero-soap-card:nth-child(3) { animation-delay: 0.3s; }
    .hero-soap-card:nth-child(4) { animation-delay: 0.4s; margin-top: 1.5rem; }
    .hero-soap-card:hover { transform: translateY(-6px); }
    .hero-soap-img-wrap {
      aspect-ratio: 1;
      overflow: hidden;
    }
    .hero-soap-img-wrap img {
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform var(--transition-slow);
    }
    .hero-soap-card:hover .hero-soap-img-wrap img { transform: scale(1.08); }
    .hero-soap-label {
      padding: 0.6rem 0.75rem;
      font-size: 0.75rem;
      font-weight: 500;
      color: var(--bark);
    }
    @keyframes floatUp {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* ============================================================
       MARQUEE / TICKER STRIP
    ============================================================ */
    .marquee-strip {
      background: var(--bark);
      color: var(--cream);
      padding: 0.85rem 0;
      overflow: hidden;
    }
    .marquee-inner {
      display: flex;
      white-space: nowrap;
      animation: marquee 28s linear infinite;
    }
    .marquee-item {
      display: inline-flex;
      align-items: center;
      gap: 1rem;
      padding: 0 2.5rem;
      font-size: 0.78rem;
      font-weight: 500;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }
    .marquee-dot { color: var(--clay); font-size: 1.2rem; }
    @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }

    /* ============================================================
       SECTION HEADERS
    ============================================================ */
    .section-header { text-align: center; margin-bottom: 3.5rem; }
    .section-header .section-label { display: block; margin-bottom: 1rem; }
    .section-header p { color: var(--muted); max-width: 520px; margin: 1rem auto 0; }

    /* ============================================================
       PRODUCT CARDS / SHOP
    ============================================================ */
    #shop { background: var(--cream); }
    .shop-filters {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      margin-bottom: 2.5rem;
      flex-wrap: wrap;
    }
    .filter-btn {
      padding: 0.5rem 1.25rem;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 500;
      border: 1.5px solid var(--border);
      background: var(--white);
      color: var(--charcoal);
      transition: var(--transition);
      cursor: pointer;
    }
    .filter-btn:hover, .filter-btn.active {
      background: var(--bark);
      border-color: var(--bark);
      color: var(--white);
    }
    .products-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 2rem;
    }
    .product-card {
      background: var(--white);
      border-radius: var(--radius-lg);
      overflow: hidden;
      border: 1.5px solid var(--border);
      transition: var(--transition);
      display: flex;
      flex-direction: column;
      animation: fadeInCard 0.5s ease both;
    }
    @keyframes fadeInCard {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .product-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 48px var(--shadow-deep);
      border-color: transparent;
    }
    .product-img-wrap {
      position: relative;
      aspect-ratio: 4/3;
      overflow: hidden;
      background: var(--parchment);
    }
    .product-img-wrap img {
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform var(--transition-slow);
    }
    .product-card:hover .product-img-wrap img { transform: scale(1.07); }
    .product-img-placeholder {
      width: 100%; height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      background: linear-gradient(135deg, var(--parchment) 0%, var(--sand) 100%);
    }
    .product-img-placeholder .placeholder-icon {
      font-size: 3rem;
      opacity: 0.7;
    }
    .product-img-placeholder .placeholder-text {
      font-size: 0.7rem;
      color: var(--muted);
      letter-spacing: 0.1em;
      text-transform: uppercase;
    }
    .product-badge {
      position: absolute;
      top: 0.75rem; left: 0.75rem;
      background: var(--terracotta);
      color: var(--white);
      font-size: 0.65rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 0.3rem 0.65rem;
      border-radius: 999px;
    }
    .product-badge.new { background: var(--forest); }
    .product-badge.sale { background: var(--dusty-rose); }
    .product-wishlist {
      position: absolute;
      top: 0.75rem; right: 0.75rem;
      width: 36px; height: 36px;
      background: rgba(255,255,255,0.92);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      border: none; cursor: pointer;
      transition: var(--transition);
      color: var(--muted);
      opacity: 0;
      transform: scale(0.8);
    }
    .product-card:hover .product-wishlist { opacity: 1; transform: scale(1); }
    .product-wishlist:hover { color: var(--dusty-rose); background: var(--white); }
    .product-wishlist.liked { color: var(--dusty-rose); opacity: 1; transform: scale(1); }

    .product-info { padding: 1.25rem; flex: 1; display: flex; flex-direction: column; }
    .product-category {
      font-size: 0.65rem;
      font-weight: 600;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--sage);
      margin-bottom: 0.4rem;
    }
    .product-name {
      font-family: var(--font-display);
      font-size: 1.25rem;
      font-weight: 500;
      color: var(--ink);
      margin-bottom: 0.4rem;
    }
    .product-desc {
      font-size: 0.825rem;
      color: var(--muted);
      line-height: 1.5;
      flex: 1;
      margin-bottom: 0.75rem;
    }
    .product-rating { display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; }
    .stars { color: var(--clay); font-size: 0.85rem; letter-spacing: 0.05em; }
    .rating-count { font-size: 0.75rem; color: var(--muted); }
    .product-footer { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
    .product-price {
      font-family: var(--font-display);
      font-size: 1.4rem;
      font-weight: 600;
      color: var(--bark);
    }
    .add-to-cart-btn {
      padding: 0.55rem 1.1rem;
      background: var(--bark);
      color: var(--white);
      border-radius: var(--radius-sm);
      font-size: 0.8rem;
      font-weight: 500;
      transition: var(--transition);
      display: flex; align-items: center; gap: 0.4rem;
      white-space: nowrap;
    }
    .add-to-cart-btn:hover { background: var(--terracotta); transform: scale(1.05); }
    .add-to-cart-btn svg { width: 15px; height: 15px; }

    /* ============================================================
       CART SIDEBAR
    ============================================================ */
    .cart-overlay {
      position: fixed; inset: 0;
      background: rgba(26,26,26,0.5);
      z-index: 1500;
      display: none;
    }
    .cart-overlay.open { display: block; }
    .cart-sidebar {
      position: fixed;
      top: 0; right: 0; bottom: 0;
      width: min(420px, 100vw);
      background: var(--cream);
      z-index: 1501;
      transform: translateX(100%);
      transition: transform var(--transition);
      display: flex;
      flex-direction: column;
      box-shadow: -8px 0 48px rgba(0,0,0,0.15);
    }
    .cart-sidebar.open { transform: translateX(0); }
    .cart-header {
      padding: 1.5rem;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .cart-header h2 {
      font-family: var(--font-display);
      font-size: 1.5rem;
      font-weight: 500;
    }
    .cart-close { color: var(--muted); font-size: 1.5rem; }
    .cart-body {
      flex: 1;
      overflow-y: auto;
      padding: 1.25rem;
    }
    .cart-empty {
      text-align: center;
      padding: 4rem 1rem;
      color: var(--muted);
    }
    .cart-empty-icon { font-size: 3rem; margin-bottom: 1rem; }
    .cart-empty p { font-size: 0.9rem; }
    .cart-items { display: flex; flex-direction: column; gap: 1rem; }
    .cart-item {
      display: flex;
      gap: 1rem;
      background: var(--white);
      padding: 0.75rem;
      border-radius: var(--radius-md);
      border: 1px solid var(--border);
    }
    .cart-item-img {
      width: 72px; height: 72px;
      border-radius: var(--radius-sm);
      object-fit: cover;
      flex-shrink: 0;
      background: var(--parchment);
    }
    .cart-item-img-placeholder {
      width: 72px; height: 72px;
      border-radius: var(--radius-sm);
      background: linear-gradient(135deg, var(--parchment), var(--sand));
      display: flex; align-items: center; justify-content: center;
      font-size: 1.5rem;
      flex-shrink: 0;
    }
    .cart-item-info { flex: 1; }
    .cart-item-name { font-weight: 500; font-size: 0.9rem; margin-bottom: 0.25rem; }
    .cart-item-price { font-size: 0.85rem; color: var(--terracotta); font-weight: 600; margin-bottom: 0.5rem; }
    .cart-item-qty { display: flex; align-items: center; gap: 0.5rem; }
    .qty-btn {
      width: 26px; height: 26px;
      border-radius: 50%;
      background: var(--parchment);
      color: var(--charcoal);
      font-size: 1rem;
      display: flex; align-items: center; justify-content: center;
      transition: var(--transition);
    }
    .qty-btn:hover { background: var(--bark); color: var(--white); }
    .qty-num { font-size: 0.9rem; font-weight: 600; min-width: 20px; text-align: center; }
    .cart-item-remove { color: var(--muted); font-size: 1.1rem; transition: color var(--transition); align-self: flex-start; }
    .cart-item-remove:hover { color: var(--dusty-rose); }
    .cart-footer {
      padding: 1.5rem;
      border-top: 1px solid var(--border);
      background: var(--white);
    }
    .cart-subtotal {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 0.5rem;
    }
    .cart-subtotal span { font-size: 0.9rem; color: var(--muted); }
    .cart-subtotal strong {
      font-family: var(--font-display);
      font-size: 1.3rem;
      color: var(--bark);
    }
    .cart-note { font-size: 0.75rem; color: var(--muted); margin-bottom: 1rem; }
    .cart-footer .btn { margin-bottom: 0.75rem; }

    /* ============================================================
       FEATURED PRODUCTS / HIGHLIGHT
    ============================================================ */
    #featured { background: var(--parchment); }
    .featured-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 1.5rem;
    }

    /* ============================================================
       ABOUT SECTION
    ============================================================ */
    #about { background: var(--cream); }
    .about-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 5rem;
      align-items: center;
    }
    .about-visual {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }
    .about-img-block {
      border-radius: var(--radius-lg);
      overflow: hidden;
      aspect-ratio: 3/4;
      background: var(--parchment);
      display: flex; align-items: center; justify-content: center;
      font-size: 2rem;
    }
    .about-img-block:nth-child(2) { margin-top: 2rem; }
    .about-text .section-label { display: block; margin-bottom: 1.5rem; }
    .about-text h2 { margin-bottom: 1.5rem; }
    .about-text p { color: var(--muted); margin-bottom: 1rem; }
    .about-pillars { margin-top: 2rem; display: flex; flex-direction: column; gap: 1.25rem; }
    .pillar { display: flex; gap: 1rem; align-items: flex-start; }
    .pillar-icon {
      width: 44px; height: 44px;
      background: var(--parchment);
      border-radius: var(--radius-sm);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.25rem;
      flex-shrink: 0;
    }
    .pillar-name { font-weight: 600; font-size: 0.9rem; margin-bottom: 0.2rem; }
    .pillar-desc { font-size: 0.825rem; color: var(--muted); }

    /* ============================================================
       TESTIMONIALS
    ============================================================ */
    #testimonials { background: var(--bark); color: var(--cream); overflow: hidden; }
    #testimonials .section-label { color: var(--clay); }
    #testimonials .display-lg { color: var(--white); }
    .testimonials-slider { position: relative; overflow: hidden; margin-top: 3rem; }
    .testimonials-track {
      display: flex;
      gap: 2rem;
      transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .testimonial-card {
      flex: 0 0 calc(33.333% - 1.35rem);
      background: rgba(255,255,255,0.07);
      border: 1px solid rgba(255,255,255,0.12);
      border-radius: var(--radius-lg);
      padding: 2rem;
    }
    .testimonial-stars { color: var(--clay); margin-bottom: 1rem; font-size: 0.9rem; letter-spacing: 0.1em; }
    .testimonial-text {
      font-family: var(--font-display);
      font-size: 1.2rem;
      font-style: italic;
      color: rgba(250,246,240,0.9);
      line-height: 1.6;
      margin-bottom: 1.5rem;
    }
    .testimonial-author { display: flex; align-items: center; gap: 0.75rem; }
    .author-avatar {
      width: 42px; height: 42px;
      border-radius: 50%;
      background: var(--clay);
      display: flex; align-items: center; justify-content: center;
      font-weight: 700;
      font-size: 0.875rem;
      color: var(--white);
      flex-shrink: 0;
    }
    .author-name { font-weight: 500; font-size: 0.9rem; color: var(--cream); }
    .author-location { font-size: 0.75rem; color: var(--clay); }
    .slider-controls { display: flex; gap: 1rem; margin-top: 2rem; justify-content: center; }
    .slider-btn {
      width: 44px; height: 44px;
      border-radius: 50%;
      border: 1.5px solid rgba(255,255,255,0.3);
      background: transparent;
      color: var(--cream);
      display: flex; align-items: center; justify-content: center;
      transition: var(--transition);
    }
    .slider-btn:hover { background: var(--clay); border-color: var(--clay); }

    /* ============================================================
       WHY CHOOSE US / FEATURES
    ============================================================ */
    #why-us { background: var(--parchment); }
    .features-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 2rem; }
    .feature-card {
      text-align: center;
      padding: 2rem 1.5rem;
      background: var(--white);
      border-radius: var(--radius-lg);
      border: 1.5px solid var(--border);
      transition: var(--transition);
    }
    .feature-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 36px var(--shadow);
    }
    .feature-icon {
      font-size: 2.4rem;
      margin-bottom: 1.25rem;
      display: block;
    }
    .feature-title { font-weight: 600; font-size: 1rem; margin-bottom: 0.5rem; }
    .feature-desc { font-size: 0.825rem; color: var(--muted); line-height: 1.55; }

    /* ============================================================
       FAQ SECTION
    ============================================================ */
    #faq { background: var(--cream); }
    .faq-wrap { max-width: 780px; margin: 0 auto; }
    .faq-item {
      border-bottom: 1px solid var(--border);
      overflow: hidden;
    }
    .faq-question {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1.25rem 0;
      cursor: pointer;
      font-weight: 500;
      font-size: 0.95rem;
      transition: color var(--transition);
    }
    .faq-question:hover { color: var(--bark); }
    .faq-icon {
      width: 28px; height: 28px;
      border-radius: 50%;
      background: var(--parchment);
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
      transition: background var(--transition), transform var(--transition);
      font-size: 1.1rem;
    }
    .faq-item.open .faq-icon { background: var(--bark); color: var(--white); transform: rotate(45deg); }
    .faq-answer {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.4s ease, padding 0.3s ease;
      font-size: 0.875rem;
      color: var(--muted);
      line-height: 1.7;
    }
    .faq-item.open .faq-answer { max-height: 400px; padding-bottom: 1.25rem; }

    /* ============================================================
       NEWSLETTER SECTION
    ============================================================ */
    #newsletter {
      background: linear-gradient(135deg, var(--forest) 0%, #3a5432 100%);
      color: var(--cream);
      text-align: center;
    }
    #newsletter .section-label { color: var(--sage); }
    #newsletter h2 { color: var(--white); margin-bottom: 0.75rem; }
    #newsletter p { color: rgba(250,246,240,0.7); margin-bottom: 2.5rem; }
    .newsletter-form {
      display: flex;
      max-width: 480px;
      margin: 0 auto;
      gap: 0;
      border-radius: var(--radius-sm);
      overflow: hidden;
      box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    }
    .newsletter-form input {
      flex: 1;
      padding: 0.9rem 1.25rem;
      border: none;
      font-size: 0.9rem;
      outline: none;
      background: var(--white);
    }
    .newsletter-form button {
      padding: 0.9rem 1.75rem;
      background: var(--terracotta);
      color: var(--white);
      font-size: 0.875rem;
      font-weight: 600;
      white-space: nowrap;
      transition: background var(--transition);
    }
    .newsletter-form button:hover { background: var(--bark); }
    .newsletter-privacy { font-size: 0.72rem; color: rgba(250,246,240,0.5); margin-top: 0.85rem; }

    /* ============================================================
       CHECKOUT SECTION
    ============================================================ */
    #checkout { display: none; background: var(--cream); padding-top: calc(var(--header-h) + 3rem); padding-bottom: 5rem; }
    #checkout.active { display: block; }
    .checkout-grid { display: grid; grid-template-columns: 1fr 380px; gap: 3rem; align-items: flex-start; }
    .checkout-form-wrap {
      background: var(--white);
      border-radius: var(--radius-lg);
      padding: 2rem;
      border: 1.5px solid var(--border);
    }
    .checkout-form-wrap h2 {
      font-family: var(--font-display);
      font-size: 1.6rem;
      margin-bottom: 1.75rem;
    }
    .form-section-title {
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--terracotta);
      margin-bottom: 1.25rem;
      padding-bottom: 0.6rem;
      border-bottom: 1px solid var(--border);
    }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-group { margin-bottom: 1.25rem; }
    .form-group label { display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 0.4rem; }
    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1.5px solid var(--border);
      border-radius: var(--radius-sm);
      font-size: 0.875rem;
      background: var(--cream);
      outline: none;
      transition: border-color var(--transition);
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus { border-color: var(--clay); }
    .form-group textarea { resize: vertical; min-height: 80px; }
    .payment-methods { display: flex; gap: 1rem; margin-bottom: 1.5rem; }
    .payment-option {
      flex: 1;
      padding: 0.85rem;
      border: 2px solid var(--border);
      border-radius: var(--radius-sm);
      cursor: pointer;
      text-align: center;
      font-size: 0.8rem;
      font-weight: 500;
      transition: var(--transition);
      display: flex; align-items: center; justify-content: center; gap: 0.5rem;
    }
    .payment-option.active { border-color: var(--bark); background: var(--parchment); color: var(--bark); }

    .checkout-summary {
      background: var(--white);
      border-radius: var(--radius-lg);
      padding: 2rem;
      border: 1.5px solid var(--border);
      position: sticky;
      top: calc(var(--header-h) + 2rem);
    }
    .checkout-summary h3 {
      font-family: var(--font-display);
      font-size: 1.3rem;
      margin-bottom: 1.5rem;
      padding-bottom: 0.75rem;
      border-bottom: 1px solid var(--border);
    }
    .summary-items { display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1.5rem; }
    .summary-item {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-size: 0.875rem;
    }
    .summary-item-img {
      width: 52px; height: 52px;
      border-radius: var(--radius-sm);
      object-fit: cover;
      background: var(--parchment);
    }
    .summary-item-img-placeholder {
      width: 52px; height: 52px;
      border-radius: var(--radius-sm);
      background: linear-gradient(135deg, var(--parchment), var(--sand));
      display: flex; align-items: center; justify-content: center;
      font-size: 1.2rem;
    }
    .summary-item-name { flex: 1; font-weight: 500; }
    .summary-item-qty { color: var(--muted); font-size: 0.8rem; }
    .summary-item-price { font-weight: 600; color: var(--bark); }
    .summary-divider { border: none; border-top: 1px solid var(--border); margin: 1rem 0; }
    .summary-row { display: flex; justify-content: space-between; font-size: 0.875rem; margin-bottom: 0.5rem; }
    .summary-row.total { font-size: 1.05rem; font-weight: 700; color: var(--bark); margin-top: 0.5rem; }

    /* ============================================================
       ORDERS PAGE
    ============================================================ */
    #orders { display: none; background: var(--cream); padding-top: calc(var(--header-h) + 3rem); padding-bottom: 5rem; }
    #orders.active { display: block; }
    .orders-empty {
      text-align: center;
      padding: 5rem 1rem;
      color: var(--muted);
    }
    .orders-empty-icon { font-size: 4rem; margin-bottom: 1.5rem; }
    .order-card {
      background: var(--white);
      border-radius: var(--radius-lg);
      border: 1.5px solid var(--border);
      overflow: hidden;
      margin-bottom: 1.5rem;
    }
    .order-header {
      padding: 1.25rem 1.5rem;
      background: var(--parchment);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 0.75rem;
    }
    .order-id { font-size: 0.78rem; font-weight: 700; letter-spacing: 0.1em; color: var(--bark); }
    .order-date { font-size: 0.8rem; color: var(--muted); }
    .order-status {
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 0.3rem 0.85rem;
      border-radius: 999px;
      background: var(--sage);
      color: var(--white);
    }
    .order-body { padding: 1.5rem; }
    .order-items-list { display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1.25rem; }
    .order-item {
      display: flex;
      align-items: center;
      gap: 1rem;
      font-size: 0.875rem;
    }
    .order-item-img {
      width: 48px; height: 48px;
      border-radius: var(--radius-sm);
      object-fit: cover;
      background: var(--parchment);
    }
    .order-item-img-placeholder {
      width: 48px; height: 48px;
      border-radius: var(--radius-sm);
      background: linear-gradient(135deg, var(--parchment), var(--sand));
      display: flex; align-items: center; justify-content: center;
      font-size: 1rem;
    }
    .order-item-name { flex: 1; font-weight: 500; }
    .order-item-qty { color: var(--muted); }
    .order-item-price { font-weight: 600; color: var(--bark); }
    .order-total-row {
      display: flex;
      justify-content: flex-end;
      gap: 1rem;
      font-size: 0.9rem;
      padding-top: 1rem;
      border-top: 1px solid var(--border);
    }
    .order-total-row strong { font-family: var(--font-display); font-size: 1.1rem; color: var(--bark); }

    /* ============================================================
       FOOTER
    ============================================================ */
    #footer { background: var(--ink); color: rgba(250,246,240,0.8); padding: 5rem 0 2rem; }
    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 3rem;
      margin-bottom: 4rem;
    }
    .footer-brand .logo-name { color: var(--clay); }
    .footer-brand .logo-tagline { color: rgba(200,168,130,0.5); }
    .footer-brand p { font-size: 0.85rem; line-height: 1.7; margin-top: 1rem; color: rgba(250,246,240,0.55); max-width: 280px; }
    .footer-socials { display: flex; gap: 0.75rem; margin-top: 1.5rem; }
    .social-link {
      width: 36px; height: 36px;
      border-radius: 50%;
      background: rgba(255,255,255,0.07);
      border: 1px solid rgba(255,255,255,0.12);
      display: flex; align-items: center; justify-content: center;
      font-size: 0.85rem;
      transition: var(--transition);
      color: var(--clay);
    }
    .social-link:hover { background: var(--clay); color: var(--white); }
    .footer-col h4 {
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: rgba(250,246,240,0.9);
      margin-bottom: 1.25rem;
    }
    .footer-col ul { display: flex; flex-direction: column; gap: 0.75rem; }
    .footer-col ul a {
      font-size: 0.85rem;
      color: rgba(250,246,240,0.5);
      transition: color var(--transition);
    }
    .footer-col ul a:hover { color: var(--clay); }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.08);
      padding-top: 2rem;
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 1.5rem;
      flex-wrap: wrap;
    }
    .footer-copy { font-size: 0.78rem; color: rgba(250,246,240,0.35); }
    .footer-disclaimer {
      font-size: 0.72rem;
      color: rgba(250,246,240,0.3);
      max-width: 640px;
      line-height: 1.5;
    }

    /* ============================================================
       PAGE OVERLAYS: Privacy / Terms / About / Contact
    ============================================================ */
    .page-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: var(--cream);
      z-index: 2500;
      overflow-y: auto;
    }
    .page-overlay.open { display: block; }
    .page-overlay-inner {
      max-width: 820px;
      margin: 0 auto;
      padding: 7rem 2rem 5rem;
    }
    .page-overlay-close {
      position: fixed;
      top: 1.25rem; right: 1.5rem;
      width: 44px; height: 44px;
      border-radius: 50%;
      background: var(--parchment);
      border: 1.5px solid var(--border);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.3rem;
      color: var(--charcoal);
      z-index: 2501;
      transition: var(--transition);
    }
    .page-overlay-close:hover { background: var(--bark); color: var(--white); }
    .page-overlay h1 {
      font-family: var(--font-display);
      font-size: clamp(2rem, 4vw, 3rem);
      margin-bottom: 2rem;
      color: var(--ink);
    }
    .page-overlay h2 {
      font-family: var(--font-display);
      font-size: 1.4rem;
      margin: 2rem 0 0.75rem;
      color: var(--bark);
    }
    .page-overlay p { font-size: 0.9rem; color: var(--muted); line-height: 1.8; margin-bottom: 1rem; }
    .page-overlay ul { margin: 0.75rem 0 1rem 1.25rem; }
    .page-overlay ul li { font-size: 0.9rem; color: var(--muted); line-height: 1.8; list-style: disc; }

    /* Contact form */
    .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start; margin-top: 2rem; }
    .contact-info { display: flex; flex-direction: column; gap: 1.5rem; }
    .contact-info-item { display: flex; gap: 1rem; align-items: flex-start; }
    .contact-info-icon { font-size: 1.4rem; flex-shrink: 0; margin-top: 0.1rem; }
    .contact-info-label { font-weight: 600; font-size: 0.85rem; margin-bottom: 0.2rem; }
    .contact-info-value { font-size: 0.85rem; color: var(--muted); }
    #contact-form { display: flex; flex-direction: column; gap: 1rem; }
    #contact-form input,
    #contact-form textarea,
    #contact-form select {
      padding: 0.8rem 1rem;
      border: 1.5px solid var(--border);
      border-radius: var(--radius-sm);
      font-size: 0.875rem;
      background: var(--white);
      outline: none;
      transition: border-color var(--transition);
    }
    #contact-form input:focus,
    #contact-form textarea:focus,
    #contact-form select:focus { border-color: var(--clay); }
    #contact-form textarea { resize: vertical; min-height: 120px; }
    .form-success-msg {
      background: var(--sage);
      color: var(--white);
      padding: 0.85rem 1.25rem;
      border-radius: var(--radius-sm);
      font-size: 0.875rem;
      display: none;
    }
    .form-success-msg.visible { display: block; }

    /* ============================================================
       BACK TO TOP
    ============================================================ */
    #back-to-top {
      position: fixed;
      bottom: 2rem; right: 2rem;
      width: 48px; height: 48px;
      background: var(--bark);
      color: var(--white);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      z-index: 1200;
      box-shadow: 0 4px 20px var(--shadow-deep);
      transform: translateY(80px);
      opacity: 0;
      transition: transform var(--transition), opacity var(--transition), background var(--transition);
    }
    #back-to-top.visible { transform: translateY(0); opacity: 1; }
    #back-to-top:hover { background: var(--terracotta); }
    #back-to-top svg { width: 20px; height: 20px; }

    /* ============================================================
       TOAST NOTIFICATION
    ============================================================ */
    .toast-container {
      position: fixed;
      bottom: 2rem; left: 50%;
      transform: translateX(-50%);
      z-index: 3000;
      display: flex; flex-direction: column; gap: 0.5rem; align-items: center;
      pointer-events: none;
    }
    .toast {
      background: var(--ink);
      color: var(--cream);
      padding: 0.75rem 1.5rem;
      border-radius: 999px;
      font-size: 0.85rem;
      font-weight: 500;
      box-shadow: 0 4px 20px rgba(0,0,0,0.25);
      opacity: 0;
      transform: translateY(16px);
      transition: opacity 0.3s, transform 0.3s;
    }
    .toast.show { opacity: 1; transform: translateY(0); }
    .toast.success { background: var(--forest); }
    .toast.error { background: var(--dusty-rose); }

    /* ============================================================
       ORDER SUCCESS MODAL
    ============================================================ */
    .modal-overlay {
      position: fixed; inset: 0;
      background: rgba(26,26,26,0.6);
      z-index: 3500;
      display: none;
      align-items: center; justify-content: center;
    }
    .modal-overlay.open { display: flex; }
    .modal-box {
      background: var(--white);
      border-radius: var(--radius-xl);
      padding: 3rem 2.5rem;
      width: min(480px, 92vw);
      text-align: center;
      box-shadow: 0 32px 80px rgba(0,0,0,0.2);
    }
    .modal-icon { font-size: 3.5rem; margin-bottom: 1rem; }
    .modal-box h2 {
      font-family: var(--font-display);
      font-size: 1.8rem;
      margin-bottom: 0.75rem;
    }
    .modal-box p { color: var(--muted); font-size: 0.9rem; margin-bottom: 2rem; }
    .modal-order-id {
      background: var(--parchment);
      border-radius: var(--radius-sm);
      padding: 0.75rem 1.25rem;
      font-size: 0.85rem;
      font-weight: 600;
      letter-spacing: 0.1em;
      color: var(--bark);
      margin-bottom: 2rem;
    }
    .modal-actions { display: flex; gap: 1rem; justify-content: center; }

    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 1100px) {
      .footer-grid { grid-template-columns: 1fr 1fr; }
      .checkout-grid { grid-template-columns: 1fr; }
      .checkout-summary { position: static; }
    }
    @media (max-width: 900px) {
      .nav-links, .header-actions > .btn { display: none; }
      .hamburger { display: flex; }
      .hero-content { grid-template-columns: 1fr; text-align: center; }
      .hero-actions { justify-content: center; }
      .hero-stats { justify-content: center; }
      .hero-desc { margin: 0 auto 2.5rem; }
      .hero-visual { display: none; }
      .about-grid { grid-template-columns: 1fr; }
      .about-visual { display: none; }
      .testimonial-card { flex: 0 0 calc(100% - 0px); }
      .contact-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
      .section { padding: 4rem 0; }
      .container { padding: 0 1rem; }
      .footer-grid { grid-template-columns: 1fr; gap: 2rem; }
      .form-row { grid-template-columns: 1fr; }
      .products-grid { grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); }
    }
  </style>

  <!-- 100% privacy-first analytics -->
<script async src="https://scripts.simpleanalyticscdn.com/latest.js"></script>

</head>
<body>

  <!-- Skip Navigation -->
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <!-- Toast Container -->
  <div class="toast-container" id="toast-container" aria-live="polite"></div>

  <!-- Order Success Modal -->
  <div class="modal-overlay" id="order-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="modal-box">
      <div class="modal-icon">🎉</div>
      <h2 id="modal-title">Order Placed!</h2>
      <p>Thank you for your purchase. Your handcrafted soaps are being lovingly prepared for you.</p>
      <div class="modal-order-id" id="modal-order-id">ORDER #PUREBAR-0000</div>
      <div class="modal-actions">
        <button class="btn btn-outline" onclick="showPage('orders')">View Orders</button>
        <button class="btn btn-primary" onclick="closeModal()">Continue Shopping</button>
      </div>
    </div>
  </div>

  <!-- ============================================================
       HEADER
  ============================================================ -->
  <header id="header" role="banner">
    <div class="container header-inner">
      <a href="#hero" class="logo" onclick="showPage('home')" aria-label="PureBar Soaps – Home">
        <span class="logo-name">PureBar</span>
        <span class="logo-tagline">Handcrafted Soaps</span>
      </a>

      <nav class="nav-links" aria-label="Main Navigation">
        <a href="#shop" onclick="showPage('home')">Shop</a>
        <a href="#featured" onclick="showPage('home')">Featured</a>
        <a href="#about" onclick="showPage('home')">About</a>
        <a href="#faq" onclick="showPage('home')">FAQ</a>
        <a href="#" onclick="showPage('orders'); return false;">My Orders</a>
      </nav>

      <div class="header-actions">
        <button class="icon-btn" onclick="toggleSearch()" aria-label="Search products">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </button>
        <button class="icon-btn" onclick="toggleCart()" aria-label="Shopping cart">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
          <span class="cart-badge" id="cart-badge">0</span>
        </button>
        <button class="btn btn-primary btn-sm" onclick="showPage('checkout')">Checkout</button>
        <button class="hamburger" id="hamburger" onclick="toggleMobileMenu()" aria-label="Toggle menu" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Menu -->
  <nav class="mobile-menu" id="mobile-menu" aria-label="Mobile Navigation">
    <a href="#shop" onclick="showPage('home'); closeMobileMenu()">Shop All</a>
    <a href="#featured" onclick="showPage('home'); closeMobileMenu()">Featured</a>
    <a href="#about" onclick="showPage('home'); closeMobileMenu()">About Us</a>
    <a href="#testimonials" onclick="showPage('home'); closeMobileMenu()">Reviews</a>
    <a href="#faq" onclick="showPage('home'); closeMobileMenu()">FAQ</a>
    <a href="#" onclick="showPage('orders'); closeMobileMenu(); return false;">My Orders</a>
    <a href="#" onclick="showPage('checkout'); closeMobileMenu(); return false;">Checkout</a>
  </nav>

  <!-- Search Overlay -->
  <div class="search-overlay" id="search-overlay" role="dialog" aria-modal="true" aria-label="Product Search">
    <div class="search-box">
      <h3>Search Soaps</h3>
      <div class="search-input-wrap">
        <input type="search" id="search-input" placeholder="Try 'lavender' or 'charcoal'…" autocomplete="off" aria-label="Search products" oninput="handleSearch(this.value)" />
        <button class="search-close" onclick="toggleSearch()" aria-label="Close search">✕</button>
      </div>
      <div id="search-results" role="list" aria-label="Search results"></div>
    </div>
  </div>

  <!-- Cart Sidebar -->
  <div class="cart-overlay" id="cart-overlay" onclick="toggleCart()" aria-hidden="true"></div>
  <aside class="cart-sidebar" id="cart-sidebar" role="complementary" aria-label="Shopping cart">
    <div class="cart-header">
      <h2>Your Cart</h2>
      <button class="icon-btn cart-close" onclick="toggleCart()" aria-label="Close cart">✕</button>
    </div>
    <div class="cart-body" id="cart-body"></div>
    <div class="cart-footer">
      <div class="cart-subtotal">
        <span>Subtotal</span>
        <strong id="cart-total">₹0.00</strong>
      </div>
      <p class="cart-note">Shipping & taxes calculated at checkout.</p>
      <button class="btn btn-primary btn-full" onclick="toggleCart(); showPage('checkout');">Proceed to Checkout</button>
      <button class="btn btn-ghost btn-full btn-sm" onclick="toggleCart(); showPage('home');">Continue Shopping</button>
    </div>
  </aside>

  <!-- ============================================================
       MAIN CONTENT
  ============================================================ -->
  <main id="main-content">

    <!-- ======================= HOME PAGE ======================= -->
    <div id="page-home">

      <!-- HERO -->
      <section id="hero" aria-labelledby="hero-heading">
        <div class="hero-bg" aria-hidden="true"></div>
        <div class="container">
          <div class="hero-content">
            <div class="hero-text">
              <span class="section-label">Handcrafted with Love</span>
              <h1 class="display-xl hero-title" id="hero-heading">
                Soaps as<br>
                Pure as<br>
                <em>Nature Itself</em>
              </h1>
              <p class="hero-desc body-lg">
                Small-batch artisan soaps made with botanicals, cold-pressed oils, and essential ingredients sourced directly from nature. Every bar is a ritual.
              </p>
              <div class="hero-actions">
                <a href="#shop" class="btn btn-primary btn-lg">Shop All Soaps</a>
                <a href="#about" class="btn btn-outline btn-lg">Our Story</a>
              </div>
              <div class="hero-stats">
                <div class="stat-item">
                  <div class="stat-num">100%</div>
                  <div class="stat-label">Natural Ingredients</div>
                </div>
                <div class="stat-item">
                  <div class="stat-num">6</div>
                  <div class="stat-label">Unique Blends</div>
                </div>
                <div class="stat-item">
                  <div class="stat-num">2k+</div>
                  <div class="stat-label">Happy Customers</div>
                </div>
              </div>
            </div>
            <div class="hero-visual" aria-hidden="true">
              <div class="hero-soap-grid" id="hero-soap-grid">
                <!-- Filled by JS -->
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- MARQUEE STRIP -->
      <div class="marquee-strip" aria-hidden="true">
        <div class="marquee-inner">
          <!-- Doubled for seamless loop -->
          <span class="marquee-item"><span class="marquee-dot">✦</span> Free shipping on orders above ₹999</span>
          <span class="marquee-item"><span class="marquee-dot">✦</span> 100% Natural Ingredients</span>
          <span class="marquee-item"><span class="marquee-dot">✦</span> Cruelty-Free &amp; Vegan</span>
          <span class="marquee-item"><span class="marquee-dot">✦</span> Plastic-Free Packaging</span>
          <span class="marquee-item"><span class="marquee-dot">✦</span> Made in Small Batches</span>
          <span class="marquee-item"><span class="marquee-dot">✦</span> Dermatologist Tested</span>
          <span class="marquee-item"><span class="marquee-dot">✦</span> Free shipping on orders above ₹999</span>
          <span class="marquee-item"><span class="marquee-dot">✦</span> 100% Natural Ingredients</span>
          <span class="marquee-item"><span class="marquee-dot">✦</span> Cruelty-Free &amp; Vegan</span>
          <span class="marquee-item"><span class="marquee-dot">✦</span> Plastic-Free Packaging</span>
          <span class="marquee-item"><span class="marquee-dot">✦</span> Made in Small Batches</span>
          <span class="marquee-item"><span class="marquee-dot">✦</span> Dermatologist Tested</span>
        </div>
      </div>

      <!-- WHY CHOOSE US -->
      <section id="why-us" class="section" aria-labelledby="why-us-heading">
        <div class="container">
          <div class="section-header">
            <span class="section-label">Why PureBar</span>
            <h2 class="display-lg" id="why-us-heading">Crafted Different</h2>
            <p>We obsess over every ingredient, every batch, every bar — because your skin deserves nothing less.</p>
          </div>
          <div class="features-grid">
            <div class="feature-card">
              <span class="feature-icon" aria-hidden="true">🌿</span>
              <h3 class="feature-title">100% Natural</h3>
              <p class="feature-desc">No SLS, parabens, or synthetic fragrances. Every ingredient is plant-derived or mineral-based.</p>
            </div>
            <div class="feature-card">
              <span class="feature-icon" aria-hidden="true">🫙</span>
              <h3 class="feature-title">Cold-Processed</h3>
              <p class="feature-desc">Traditional cold-process method retains all natural glycerin and nutrients in every bar.</p>
            </div>
            <div class="feature-card">
              <span class="feature-icon" aria-hidden="true">🐰</span>
              <h3 class="feature-title">Cruelty-Free</h3>
              <p class="feature-desc">Never tested on animals. Proudly vegan-friendly with ethically sourced botanicals.</p>
            </div>
            <div class="feature-card">
              <span class="feature-icon" aria-hidden="true">♻️</span>
              <h3 class="feature-title">Eco Packaging</h3>
              <p class="feature-desc">Wrapped in recycled kraft paper. Zero plastic, 100% biodegradable packaging.</p>
            </div>
            <div class="feature-card">
              <span class="feature-icon" aria-hidden="true">🔬</span>
              <h3 class="feature-title">Dermatologist Tested</h3>
              <p class="feature-desc">Gentle enough for sensitive skin. Our formulas have been independently reviewed.</p>
            </div>
            <div class="feature-card">
              <span class="feature-icon" aria-hidden="true">📦</span>
              <h3 class="feature-title">Fast Delivery</h3>
              <p class="feature-desc">Orders dispatched within 1-2 business days. Free shipping on orders above ₹999.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- FEATURED PRODUCTS -->
      <section id="featured" class="section" aria-labelledby="featured-heading">
        <div class="container">
          <div class="section-header">
            <span class="section-label">Best Sellers</span>
            <h2 class="display-lg" id="featured-heading">Customer Favourites</h2>
            <p>Our most-loved soaps, chosen by thousands of satisfied customers.</p>
          </div>
          <div class="featured-grid" id="featured-grid">
            <!-- Filled by JS -->
          </div>
        </div>
      </section>

      <!-- ALL PRODUCTS / SHOP -->
      <section id="shop" class="section" aria-labelledby="shop-heading">
        <div class="container">
          <div class="section-header">
            <span class="section-label">Our Collection</span>
            <h2 class="display-lg" id="shop-heading">All Soaps</h2>
            <p>Explore our full range of handcrafted artisan soaps.</p>
          </div>

          <!-- Filter Buttons -->
          <div class="shop-filters" role="group" aria-label="Product filters">
            <button class="filter-btn active" onclick="filterProducts('all', this)">All</button>
            <button class="filter-btn" onclick="filterProducts('floral', this)">Floral</button>
            <button class="filter-btn" onclick="filterProducts('herbal', this)">Herbal</button>
            <button class="filter-btn" onclick="filterProducts('citrus', this)">Citrus</button>
            <button class="filter-btn" onclick="filterProducts('detox', this)">Detox</button>
          </div>

          <div class="products-grid" id="products-grid" aria-label="Product list">
            <!-- Filled by JS -->
          </div>
        </div>
      </section>

      <!-- ABOUT SECTION -->
      <section id="about" class="section" aria-labelledby="about-heading">
        <div class="container">
          <div class="about-grid">
            <div class="about-visual" aria-hidden="true">
              <div class="about-img-block">🌺</div>
              <div class="about-img-block">🫧</div>
              <div class="about-img-block">🌿</div>
              <div class="about-img-block">🧴</div>
            </div>
            <div class="about-text">
              <span class="section-label">Our Story</span>
              <h2 class="display-lg" id="about-heading">Born from a Kitchen, <em style="color:var(--terracotta); font-style:italic;">Grown with Purpose</em></h2>
              <p>PureBar Soaps started in 2018 in a small kitchen in Jaipur, India. Our founder, Priya Sharma, was frustrated by store-bought soaps full of synthetic chemicals that irritated her sensitive skin.</p>
              <p>She turned to traditional Ayurvedic soap-making recipes, combining ancient wisdom with modern botanicals. One bar became six. Six became a family business. Today, we handcraft every bar with the same love and care.</p>
              <div class="about-pillars">
                <div class="pillar">
                  <div class="pillar-icon" aria-hidden="true">🌱</div>
                  <div>
                    <div class="pillar-name">Sustainably Sourced</div>
                    <p class="pillar-desc">We partner with small farms across Rajasthan and Kerala for our botanicals and cold-pressed oils.</p>
                  </div>
                </div>
                <div class="pillar">
                  <div class="pillar-icon" aria-hidden="true">💛</div>
                  <div>
                    <div class="pillar-name">Small-Batch Quality</div>
                    <p class="pillar-desc">Every batch is hand-poured, hand-cut, and cured for a minimum of 4 weeks for perfect hardness.</p>
                  </div>
                </div>
                <div class="pillar">
                  <div class="pillar-icon" aria-hidden="true">🤝</div>
                  <div>
                    <div class="pillar-name">Community First</div>
                    <p class="pillar-desc">1% of every sale goes to rural women artisan collectives supporting self-employment in India.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- TESTIMONIALS -->
      <section id="testimonials" class="section" aria-labelledby="testimonials-heading">
        <div class="container">
          <div class="section-header">
            <span class="section-label">Honest Reviews</span>
            <h2 class="display-lg" id="testimonials-heading" style="color:var(--white)">What Our Customers Say</h2>
          </div>
          <div class="testimonials-slider" aria-label="Customer testimonials">
            <div class="testimonials-track" id="testimonials-track">

              <article class="testimonial-card">
                <div class="testimonial-stars" aria-label="5 out of 5 stars">★★★★★</div>
                <p class="testimonial-text">"The Lavender soap has completely transformed my nightly routine. My skin has never felt this soft — and it smells divine. I've ordered 6 bars already."</p>
                <div class="testimonial-author">
                  <div class="author-avatar" aria-hidden="true">AS</div>
                  <div>
                    <div class="author-name">Ananya Singh</div>
                    <div class="author-location">Mumbai, India</div>
                  </div>
                </div>
              </article>

              <article class="testimonial-card">
                <div class="testimonial-stars" aria-label="5 out of 5 stars">★★★★★</div>
                <p class="testimonial-text">"As someone with oily skin, the Activated Charcoal bar is a revelation. Deep clean without dryness. My dermatologist was actually impressed!"</p>
                <div class="testimonial-author">
                  <div class="author-avatar" aria-hidden="true">RK</div>
                  <div>
                    <div class="author-name">Rahul Kapoor</div>
                    <div class="author-location">Delhi, India</div>
                  </div>
                </div>
              </article>

              <article class="testimonial-card">
                <div class="testimonial-stars" aria-label="5 out of 5 stars">★★★★★</div>
                <p class="testimonial-text">"I gifted PureBar soaps to my whole family for Diwali. Everyone loved the eco-friendly packaging and the natural scents. Will definitely order more!"</p>
                <div class="testimonial-author">
                  <div class="author-avatar" aria-hidden="true">PM</div>
                  <div>
                    <div class="author-name">Preethi Menon</div>
                    <div class="author-location">Bengaluru, India</div>
                  </div>
                </div>
              </article>

              <article class="testimonial-card">
                <div class="testimonial-stars" aria-label="4 out of 5 stars">★★★★☆</div>
                <p class="testimonial-text">"The Oatmeal &amp; Honey soap is everything for my sensitive, eczema-prone skin. It's the only soap I've found that doesn't cause a flare-up. Absolutely brilliant."</p>
                <div class="testimonial-author">
                  <div class="author-avatar" aria-hidden="true">SR</div>
                  <div>
                    <div class="author-name">Sneha Reddy</div>
                    <div class="author-location">Hyderabad, India</div>
                  </div>
                </div>
              </article>

              <article class="testimonial-card">
                <div class="testimonial-stars" aria-label="5 out of 5 stars">★★★★★</div>
                <p class="testimonial-text">"Citrus Burst is my morning pick-me-up. The smell is so fresh and energising. My shower has never been a better experience. Thank you PureBar!"</p>
                <div class="testimonial-author">
                  <div class="author-avatar" aria-hidden="true">VJ</div>
                  <div>
                    <div class="author-name">Vikram Joshi</div>
                    <div class="author-location">Pune, India</div>
                  </div>
                </div>
              </article>

            </div>
          </div>
          <div class="slider-controls">
            <button class="slider-btn" onclick="slideTestimonials(-1)" aria-label="Previous testimonials">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <button class="slider-btn" onclick="slideTestimonials(1)" aria-label="Next testimonials">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
          </div>
        </div>
      </section>

      <!-- FAQ -->
      <section id="faq" class="section" aria-labelledby="faq-heading">
        <div class="container">
          <div class="section-header">
            <span class="section-label">Questions?</span>
            <h2 class="display-lg" id="faq-heading">Frequently Asked</h2>
          </div>
          <div class="faq-wrap">
            <div class="faq-item">
              <button class="faq-question" onclick="toggleFAQ(this)" aria-expanded="false">
                Are your soaps truly 100% natural?
                <span class="faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="faq-answer" role="region">
                Yes! Every PureBar soap is made using cold-pressed plant oils (coconut, olive, castor), shea butter, natural clays, and essential oils. We never use synthetic fragrance, sulfates, parabens, or artificial colouring. Our full ingredient lists are printed on each packaging and available on request.
              </div>
            </div>
            <div class="faq-item">
              <button class="faq-question" onclick="toggleFAQ(this)" aria-expanded="false">
                Are the soaps suitable for sensitive or eczema-prone skin?
                <span class="faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="faq-answer" role="region">
                Our Oatmeal &amp; Honey and Aloe Vera soaps are specifically formulated for sensitive skin. They are fragrance-light and rich in natural emollients. However, we always recommend doing a patch test first. If you have specific skin conditions, please consult a dermatologist.
              </div>
            </div>
            <div class="faq-item">
              <button class="faq-question" onclick="toggleFAQ(this)" aria-expanded="false">
                How long does one soap bar last?
                <span class="faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="faq-answer" role="region">
                Each bar weighs approximately 100–110g and typically lasts 4–6 weeks with regular use. We recommend using a soap dish with drainage to extend the life of your bar by keeping it dry between uses.
              </div>
            </div>
            <div class="faq-item">
              <button class="faq-question" onclick="toggleFAQ(this)" aria-expanded="false">
                How long does shipping take?
                <span class="faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="faq-answer" role="region">
                We dispatch orders within 1–2 business days. Delivery typically takes 3–5 business days within India. We offer free shipping on orders above ₹999. You will receive a tracking number once your order is dispatched.
              </div>
            </div>
            <div class="faq-item">
              <button class="faq-question" onclick="toggleFAQ(this)" aria-expanded="false">
                Can I return or exchange a product?
                <span class="faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="faq-answer" role="region">
                Due to the nature of handcrafted personal hygiene products, we do not accept returns. However, if your order arrives damaged or incorrect, please contact us within 48 hours with photos and we will arrange a replacement or full refund.
              </div>
            </div>
            <div class="faq-item">
              <button class="faq-question" onclick="toggleFAQ(this)" aria-expanded="false">
                Are your soaps vegan?
                <span class="faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="faq-answer" role="region">
                Most of our soaps are 100% vegan. The Oatmeal &amp; Honey soap contains raw honey, which is an animal-derived ingredient. All other soaps in our collection are completely plant-based and cruelty-free.
              </div>
            </div>
            <div class="faq-item">
              <button class="faq-question" onclick="toggleFAQ(this)" aria-expanded="false">
                Do you ship internationally?
                <span class="faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="faq-answer" role="region">
                Currently we ship only within India. We are working on expanding our international delivery options. Sign up for our newsletter to be the first to know when international shipping becomes available.
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- NEWSLETTER -->
      <section id="newsletter" class="section" aria-labelledby="newsletter-heading">
        <div class="container">
          <span class="section-label">Stay in the Loop</span>
          <h2 class="display-lg" id="newsletter-heading">Get 10% Off Your First Order</h2>
          <p class="body-lg">Subscribe for exclusive offers, new launches, and soap-making tips delivered straight to your inbox.</p>
          <form class="newsletter-form" onsubmit="handleNewsletter(event)" aria-label="Newsletter signup">
            <input type="email" placeholder="Your email address" required aria-label="Email address" />
            <button type="submit">Subscribe</button>
          </form>
          <p class="newsletter-privacy">By subscribing you agree to our Privacy Policy. Unsubscribe anytime.</p>
        </div>
      </section>

    </div><!-- end page-home -->

    <!-- ======================= CHECKOUT PAGE ======================= -->
    <div id="checkout" aria-labelledby="checkout-heading">
      <div class="container">
        <h1 class="display-md" id="checkout-heading" style="margin-bottom:2rem">Checkout</h1>
        <div class="checkout-grid">
          <!-- Form -->
          <div class="checkout-form-wrap">
            <h2>Delivery &amp; Payment</h2>

            <p class="form-section-title">Contact Information</p>
            <div class="form-row">
              <div class="form-group">
                <label for="co-fname">First Name *</label>
                <input type="text" id="co-fname" placeholder="Priya" required />
              </div>
              <div class="form-group">
                <label for="co-lname">Last Name *</label>
                <input type="text" id="co-lname" placeholder="Sharma" required />
              </div>
            </div>
            <div class="form-group">
              <label for="co-email">Email Address *</label>
              <input type="email" id="co-email" placeholder="priya@example.com" required />
            </div>
            <div class="form-group">
              <label for="co-phone">Phone Number *</label>
              <input type="tel" id="co-phone" placeholder="+91 98765 43210" required />
            </div>

            <p class="form-section-title" style="margin-top:1.75rem">Shipping Address</p>
            <div class="form-group">
              <label for="co-addr1">Address Line 1 *</label>
              <input type="text" id="co-addr1" placeholder="House / Flat Number, Street" required />
            </div>
            <div class="form-group">
              <label for="co-addr2">Address Line 2</label>
              <input type="text" id="co-addr2" placeholder="Area, Landmark (optional)" />
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="co-city">City *</label>
                <input type="text" id="co-city" placeholder="Mumbai" required />
              </div>
              <div class="form-group">
                <label for="co-state">State *</label>
                <select id="co-state" required>
                  <option value="">Select State</option>
                  <option>Andhra Pradesh</option><option>Arunachal Pradesh</option>
                  <option>Assam</option><option>Bihar</option><option>Chhattisgarh</option>
                  <option>Goa</option><option>Gujarat</option><option>Haryana</option>
                  <option>Himachal Pradesh</option><option>Jharkhand</option>
                  <option>Karnataka</option><option>Kerala</option><option>Madhya Pradesh</option>
                  <option>Maharashtra</option><option>Manipur</option><option>Meghalaya</option>
                  <option>Mizoram</option><option>Nagaland</option><option>Odisha</option>
                  <option>Punjab</option><option>Rajasthan</option><option>Sikkim</option>
                  <option>Tamil Nadu</option><option>Telangana</option><option>Tripura</option>
                  <option>Uttar Pradesh</option><option>Uttarakhand</option>
                  <option>West Bengal</option><option>Delhi</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label for="co-pin">Pincode *</label>
              <input type="text" id="co-pin" placeholder="400001" maxlength="6" required />
            </div>
            <div class="form-group">
              <label for="co-notes">Order Notes (optional)</label>
              <textarea id="co-notes" placeholder="Any special instructions…"></textarea>
            </div>

            <p class="form-section-title" style="margin-top:1.75rem">Payment Method</p>
            <div class="payment-methods" role="group" aria-label="Payment options">
              <button type="button" class="payment-option active" onclick="selectPayment(this)">💳 Card</button>
              <button type="button" class="payment-option" onclick="selectPayment(this)">📱 UPI</button>
              <button type="button" class="payment-option" onclick="selectPayment(this)">🏦 Net Banking</button>
              <button type="button" class="payment-option" onclick="selectPayment(this)">💵 COD</button>
            </div>
            <p style="font-size:0.78rem;color:var(--muted);margin-bottom:1.5rem;">
              ⚠️ This is a demo store. No real payment will be processed.
            </p>
            <button class="btn btn-primary btn-full btn-lg" onclick="placeOrder()">
              Place Order →
            </button>
          </div>

          <!-- Order Summary -->
          <aside class="checkout-summary" aria-label="Order summary">
            <h3>Order Summary</h3>
            <div class="summary-items" id="checkout-summary-items"></div>
            <hr class="summary-divider" />
            <div class="summary-row"><span>Subtotal</span><span id="co-subtotal">₹0.00</span></div>
            <div class="summary-row"><span>Shipping</span><span id="co-shipping">₹0.00</span></div>
            <div class="summary-row"><span>GST (18%)</span><span id="co-tax">₹0.00</span></div>
            <div class="summary-row total"><span>Total</span><span id="co-total">₹0.00</span></div>
          </aside>
        </div>
      </div>
    </div>

    <!-- ======================= ORDERS PAGE ======================= -->
    <div id="orders" aria-labelledby="orders-heading">
      <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
          <h1 class="display-md" id="orders-heading">My Orders</h1>
          <button class="btn btn-ghost btn-sm" onclick="showPage('home')">← Back to Shop</button>
        </div>
        <div id="orders-list"></div>
      </div>
    </div>

  </main><!-- end main -->

  <!-- ============================================================
       FOOTER
  ============================================================ -->
  <footer id="footer" role="contentinfo">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <div class="logo">
            <span class="logo-name">PureBar</span>
            <span class="logo-tagline">Handcrafted Soaps</span>
          </div>
          <p>Small-batch artisan soaps made with botanicals, cold-pressed oils, and essential ingredients sourced from nature.</p>
          <div class="footer-socials" aria-label="Social media links">
            <a href="#" class="social-link" aria-label="Instagram">📷</a>
            <a href="#" class="social-link" aria-label="Facebook">📘</a>
            <a href="#" class="social-link" aria-label="Pinterest">📌</a>
            <a href="#" class="social-link" aria-label="YouTube">▶️</a>
          </div>
        </div>
        <div class="footer-col">
          <h4>Shop</h4>
          <ul>
            <li><a href="#shop" onclick="showPage('home')">All Soaps</a></li>
            <li><a href="#featured" onclick="showPage('home')">Best Sellers</a></li>
            <li><a href="#shop" onclick="filterProducts('floral', null); showPage('home')">Floral</a></li>
            <li><a href="#shop" onclick="filterProducts('herbal', null); showPage('home')">Herbal</a></li>
            <li><a href="#shop" onclick="filterProducts('citrus', null); showPage('home')">Citrus</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Company</h4>
          <ul>
            <li><a href="#" onclick="openPage('about-page'); return false;">About Us</a></li>
            <li><a href="#" onclick="openPage('contact-page'); return false;">Contact Us</a></li>
            <li><a href="#" onclick="openPage('privacy-page'); return false;">Privacy Policy</a></li>
            <li><a href="#" onclick="openPage('terms-page'); return false;">Terms &amp; Conditions</a></li>
            <li><a href="#" onclick="openPage('tou-page'); return false;">Terms of Use</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Help</h4>
          <ul>
            <li><a href="#faq" onclick="showPage('home')">FAQ</a></li>
            <li><a href="#" onclick="showPage('orders'); return false;">Track Order</a></li>
            <li><a href="#" onclick="openPage('contact-page'); return false;">Returns &amp; Refunds</a></li>
            <li><a href="#newsletter" onclick="showPage('home')">Newsletter</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p class="footer-copy">© 2024 PureBar Soaps. All rights reserved. Handcrafted in India 🇮🇳</p>
        <p class="footer-disclaimer">
          <strong>Advertisement Disclaimer:</strong> This website may display Google Ads advertisements and other third-party ads. These ads are served by Google LLC and other advertising partners. PureBar Soaps is not responsible for the content of third-party advertisements. Ad content is determined by the advertiser and ad networks based on various factors including your browsing history and interests. To opt out of personalised ads, visit <a href="https://www.google.com/settings/ads" style="color:rgba(200,168,130,0.6)">Google Ad Settings</a>.
        </p>
      </div>
    </div>
  </footer>

  <!-- Back to Top -->
  <button id="back-to-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Back to top">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg>
  </button>

  <!-- ============================================================
       PAGE OVERLAYS
  ============================================================ -->

  <!-- ABOUT US PAGE -->
  <div class="page-overlay" id="about-page" role="dialog" aria-modal="true" aria-labelledby="about-page-title">
    <button class="page-overlay-close" onclick="closePage('about-page')" aria-label="Close">✕</button>
    <div class="page-overlay-inner">
      <span class="section-label">Company</span>
      <h1 id="about-page-title">About Us</h1>
      <p>PureBar Soaps was born in 2018 out of a deep love for natural skincare and traditional soap-making. Our founder, Priya Sharma, grew up watching her grandmother prepare herbal remedies in their home in Jaipur. Frustrated with commercial soaps that irritated her sensitive skin, she began experimenting with cold-process soap-making techniques combined with Ayurvedic botanical knowledge.</p>
      <p>What began as a weekend hobby quickly became a calling. After months of perfecting recipes and sharing bars with family and friends, PureBar Soaps officially launched in January 2018 with just two products. Today, we offer six handcrafted soap varieties, each formulated with purpose and care.</p>
      <h2>Our Mission</h2>
      <p>To create honestly made, beautifully crafted personal care products that are good for your skin, good for the planet, and fairly made. We believe skincare shouldn't come at the cost of your health, the environment, or the livelihoods of farmers and artisans.</p>
      <h2>Our Values</h2>
      <ul>
        <li><strong>Transparency:</strong> We publish full ingredient lists and sourcing information for every product.</li>
        <li><strong>Sustainability:</strong> All packaging is plastic-free and biodegradable. We minimise waste in our production process.</li>
        <li><strong>Community:</strong> 1% of all sales supports women artisan collectives in rural Rajasthan.</li>
        <li><strong>Quality:</strong> Every bar is hand-poured and cured for 4+ weeks for maximum quality.</li>
        <li><strong>Cruelty-Free:</strong> We never test on animals and source only ethically produced ingredients.</li>
      </ul>
      <h2>Our Team</h2>
      <p>We are a small team of 8 people based in Jaipur, India. From our soap-makers and botanists to our packaging team and customer support, everyone at PureBar is passionate about what they do. We're proud to be a women-led business with 6 of our 8 team members being women.</p>
      <h2>Contact</h2>
      <p>Have questions? We'd love to hear from you. Reach us at <strong>hello@purebarsoaps.in</strong> or via our <a href="#" onclick="closePage('about-page'); openPage('contact-page'); return false;" style="color:var(--bark)">Contact page</a>.</p>
    </div>
  </div>

  <!-- CONTACT US PAGE -->
  <div class="page-overlay" id="contact-page" role="dialog" aria-modal="true" aria-labelledby="contact-page-title">
    <button class="page-overlay-close" onclick="closePage('contact-page')" aria-label="Close">✕</button>
    <div class="page-overlay-inner">
      <span class="section-label">Get in Touch</span>
      <h1 id="contact-page-title">Contact Us</h1>
      <p>We're a small team and we love hearing from our customers. Whether you have a question about your order, a product enquiry, or just want to say hello — we're here.</p>
      <div class="contact-grid">
        <div class="contact-info">
          <div class="contact-info-item">
            <span class="contact-info-icon" aria-hidden="true">📧</span>
            <div>
              <div class="contact-info-label">Email Us</div>
              <div class="contact-info-value">hello@purebarsoaps.in</div>
              <div class="contact-info-value">We respond within 24 hours on business days.</div>
            </div>
          </div>
          <div class="contact-info-item">
            <span class="contact-info-icon" aria-hidden="true">📞</span>
            <div>
              <div class="contact-info-label">Call Us</div>
              <div class="contact-info-value">+91 98765 43210</div>
              <div class="contact-info-value">Mon–Sat, 10am–6pm IST</div>
            </div>
          </div>
          <div class="contact-info-item">
            <span class="contact-info-icon" aria-hidden="true">📍</span>
            <div>
              <div class="contact-info-label">Visit Us</div>
              <div class="contact-info-value">PureBar Soaps, Plot 14-B, Artisan Park,<br>Tonk Road, Jaipur – 302018,<br>Rajasthan, India</div>
            </div>
          </div>
          <div class="contact-info-item">
            <span class="contact-info-icon" aria-hidden="true">⏰</span>
            <div>
              <div class="contact-info-label">Business Hours</div>
              <div class="contact-info-value">Monday – Saturday: 10:00 AM – 6:00 PM<br>Sunday: Closed</div>
            </div>
          </div>
        </div>
        <div>
          <div id="contact-success" class="form-success-msg">✅ Thank you! We've received your message and will reply within 24 hours.</div>
          <form id="contact-form" onsubmit="handleContactForm(event)">
            <input type="text" placeholder="Your Full Name *" required aria-label="Full name" />
            <input type="email" placeholder="Email Address *" required aria-label="Email" />
            <input type="tel" placeholder="Phone Number" aria-label="Phone" />
            <select aria-label="Subject">
              <option value="">Subject</option>
              <option>Order Enquiry</option>
              <option>Product Question</option>
              <option>Returns &amp; Refunds</option>
              <option>Wholesale / Bulk Orders</option>
              <option>Other</option>
            </select>
            <textarea placeholder="Your message…" rows="4" required aria-label="Message"></textarea>
            <button type="submit" class="btn btn-primary btn-full">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- PRIVACY POLICY PAGE -->
  <div class="page-overlay" id="privacy-page" role="dialog" aria-modal="true" aria-labelledby="privacy-page-title">
    <button class="page-overlay-close" onclick="closePage('privacy-page')" aria-label="Close">✕</button>
    <div class="page-overlay-inner">
      <span class="section-label">Legal</span>
      <h1 id="privacy-page-title">Privacy Policy</h1>
      <p><em>Last updated: 1 January 2024</em></p>
      <p>PureBar Soaps ("we", "us", or "our") is committed to protecting your personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website or make a purchase.</p>
      <h2>1. Information We Collect</h2>
      <p>We may collect the following types of personal information:</p>
      <ul>
        <li>Name, email address, phone number, and postal address when you place an order or contact us.</li>
        <li>Payment information (processed securely by third-party payment providers — we do not store card details).</li>
        <li>Browsing data including IP address, browser type, pages visited, and time spent on the site.</li>
        <li>Email address when you subscribe to our newsletter.</li>
      </ul>
      <h2>2. How We Use Your Information</h2>
      <ul>
        <li>To process and fulfil your orders.</li>
        <li>To communicate with you about your order status.</li>
        <li>To send promotional emails if you have opted in (you may unsubscribe at any time).</li>
        <li>To improve our website and services.</li>
        <li>To comply with legal obligations.</li>
      </ul>
      <h2>3. Cookies</h2>
      <p>We use cookies and similar tracking technologies to improve your browsing experience. This includes Google Analytics cookies to understand site usage and Google Ads cookies for serving relevant advertisements. You may disable cookies through your browser settings, though this may affect site functionality.</p>
      <h2>4. Google Ads and Third-Party Advertising</h2>
      <p>We use Google Ads to display advertisements on our website. Google, as a third-party vendor, uses cookies to serve ads based on a user's prior visits to our website and other websites. Google's use of advertising cookies enables it and its partners to serve ads to our users based on their visit to our site and/or other sites on the Internet. Users may opt out of personalised advertising by visiting <strong>www.aboutads.info</strong>.</p>
      <h2>5. Data Sharing</h2>
      <p>We do not sell your personal data. We may share your data with third-party service providers (shipping partners, payment processors) solely for the purpose of fulfilling your order. All third parties are required to maintain the confidentiality of your information.</p>
      <h2>6. Data Retention</h2>
      <p>We retain your personal data for as long as necessary to fulfil the purposes for which it was collected and to comply with legal requirements.</p>
      <h2>7. Your Rights</h2>
      <p>You have the right to access, correct, or delete your personal information. To exercise these rights, contact us at privacy@purebarsoaps.in.</p>
      <h2>8. Contact</h2>
      <p>For privacy-related queries, contact us at: privacy@purebarsoaps.in</p>
    </div>
  </div>

  <!-- TERMS & CONDITIONS PAGE -->
  <div class="page-overlay" id="terms-page" role="dialog" aria-modal="true" aria-labelledby="terms-page-title">
    <button class="page-overlay-close" onclick="closePage('terms-page')" aria-label="Close">✕</button>
    <div class="page-overlay-inner">
      <span class="section-label">Legal</span>
      <h1 id="terms-page-title">Terms &amp; Conditions</h1>
      <p><em>Last updated: 1 January 2024</em></p>
      <p>Please read these Terms and Conditions carefully before using our website or placing an order. By accessing our site you agree to be bound by these terms.</p>
      <h2>1. Products</h2>
      <p>All products are handcrafted in small batches. Slight variations in colour, texture, and weight are normal and are not considered defects. Product weights may vary by ±5g.</p>
      <h2>2. Pricing</h2>
      <p>All prices are in Indian Rupees (INR) and are inclusive of applicable taxes unless stated otherwise. We reserve the right to change prices without prior notice.</p>
      <h2>3. Orders</h2>
      <p>By placing an order you represent that you are 18 years of age or older. We reserve the right to refuse or cancel any order for any reason, including suspicion of fraud. You will receive an order confirmation email upon successful placement.</p>
      <h2>4. Payment</h2>
      <p>We accept payments via credit/debit card, UPI, net banking, and cash on delivery. All online payments are processed through secure third-party payment gateways. We do not store payment card details.</p>
      <h2>5. Shipping &amp; Delivery</h2>
      <p>Orders are dispatched within 1–2 business days. Delivery typically takes 3–5 business days within India. Free shipping applies to orders above ₹999. We are not responsible for delays caused by the carrier or customs.</p>
      <h2>6. Returns &amp; Refunds</h2>
      <p>Due to the nature of handcrafted personal care products, we do not accept returns. If you receive a damaged or incorrect item, please contact us within 48 hours with photographic evidence for a replacement or refund.</p>
      <h2>7. Intellectual Property</h2>
      <p>All content on this website including text, images, logos, and product descriptions is the intellectual property of PureBar Soaps. Reproduction without written permission is prohibited.</p>
      <h2>8. Limitation of Liability</h2>
      <p>PureBar Soaps shall not be liable for any indirect, incidental, special, or consequential damages arising from the use of our products or website. Our liability is limited to the purchase price of the product.</p>
      <h2>9. Governing Law</h2>
      <p>These terms shall be governed by the laws of India. Disputes shall be subject to the exclusive jurisdiction of courts in Jaipur, Rajasthan.</p>
    </div>
  </div>

  <!-- TERMS OF USE PAGE -->
  <div class="page-overlay" id="tou-page" role="dialog" aria-modal="true" aria-labelledby="tou-page-title">
    <button class="page-overlay-close" onclick="closePage('tou-page')" aria-label="Close">✕</button>
    <div class="page-overlay-inner">
      <span class="section-label">Legal</span>
      <h1 id="tou-page-title">Terms of Use</h1>
      <p><em>Last updated: 1 January 2024</em></p>
      <p>These Terms of Use govern your access to and use of the PureBar Soaps website. By accessing the website you agree to these terms.</p>
      <h2>1. Acceptable Use</h2>
      <p>You agree to use our website only for lawful purposes and in a manner that does not infringe the rights of others. You must not:</p>
      <ul>
        <li>Use the site in any way that violates applicable laws or regulations.</li>
        <li>Transmit unsolicited commercial communications (spam).</li>
        <li>Attempt to gain unauthorised access to any part of the website or its systems.</li>
        <li>Reproduce, duplicate, or resell any part of the website without permission.</li>
        <li>Use automated tools to scrape, crawl, or harvest data from this site.</li>
      </ul>
      <h2>2. User Accounts</h2>
      <p>If you create an account on our website, you are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account.</p>
      <h2>3. Links to Third-Party Websites</h2>
      <p>Our website may contain links to third-party websites. These links are provided for convenience only. We have no control over the content of those sites and accept no responsibility for them or for any loss or damage that may arise from your use of them.</p>
      <h2>4. Advertisements</h2>
      <p>This website may display advertisements served by Google Ads and other third-party networks. PureBar Soaps does not control the content of these advertisements and is not responsible for them. If you click on a third-party advertisement, you do so at your own risk.</p>
      <h2>5. Disclaimer of Warranties</h2>
      <p>This website is provided on an "as is" basis without warranties of any kind, either express or implied. We do not warrant that the website will be uninterrupted, error-free, or free of viruses.</p>
      <h2>6. Changes to Terms</h2>
      <p>We reserve the right to modify these Terms of Use at any time. Continued use of the website after changes constitutes acceptance of the revised terms.</p>
      <h2>7. Contact</h2>
      <p>Questions regarding these Terms of Use may be directed to: legal@purebarsoaps.in</p>
    </div>
  </div>

  <!-- ============================================================
       JAVASCRIPT
  ============================================================ -->
  <script>
    /* ============================================================
       PRODUCT DATA — SINGLE SOURCE OF TRUTH
       ============================================================
       To add product images, fill in the `image` field with a
       direct URL to your image (JPG, PNG, WebP).
       Example: image: "https://your-cdn.com/lavender-soap.jpg"
    ============================================================ */
    const products = [
      {
        id: 1,
        name: "Lavender Dreams",
        price: 349,
        image: "images/a.png", // Add Product Image URL Here: Lavender Dreams Soap
        description: "Soothing lavender essential oil with shea butter and coconut oil. Perfect for winding down after a long day. Promotes relaxation and calm.",
        category: "floral",
        badge: "Best Seller",
        badgeType: "",
        rating: 4.9,
        reviewCount: 218,
        emoji: "🌸",
        ingredients: "Coconut Oil, Shea Butter, Lavender Essential Oil, Castor Oil, Lavender Buds",
        weight: "110g"
      },
      {
        id: 2,
        name: "Activated Charcoal",
        price: 399,
        image: "images/b.png", // Add Product Image URL Here: Activated Charcoal Soap
        description: "Deep-cleansing activated bamboo charcoal draws out impurities and toxins. Ideal for oily and acne-prone skin. Pore-perfecting powerhouse.",
        category: "detox",
        badge: "New",
        badgeType: "new",
        rating: 4.8,
        reviewCount: 183,
        emoji: "🖤",
        ingredients: "Coconut Oil, Castor Oil, Activated Bamboo Charcoal, Tea Tree Essential Oil, Kaolin Clay",
        weight: "100g"
      },
      {
        id: 3,
        name: "Oatmeal & Honey",
        price: 329,
        image: "images/c.png", // Add Product Image URL Here: Oatmeal & Honey Soap
        description: "Colloidal oatmeal and raw honey create a gentle, moisturising lather. Ideal for dry and sensitive skin. Calms irritation and redness naturally.",
        category: "herbal",
        badge: "Sensitive",
        badgeType: "",
        rating: 4.9,
        reviewCount: 302,
        emoji: "🍯",
        ingredients: "Olive Oil, Colloidal Oatmeal, Raw Honey, Almond Oil, Vitamin E",
        weight: "110g"
      },
      {
        id: 4,
        name: "Rose Petal Bliss",
        price: 379,
        image: "images/d.png", // Add Product Image URL Here: Rose Petal Bliss Soap
        description: "Rose kaolin clay and pure rose essential oil for a deeply romantic cleanse. Rich in antioxidants. Leaves skin radiant, soft, and youthful.",
        category: "floral",
        badge: "Limited",
        badgeType: "sale",
        rating: 4.7,
        reviewCount: 145,
        emoji: "🌹",
        ingredients: "Shea Butter, Rose Kaolin Clay, Rose Essential Oil, Rosehip Oil, Dried Rose Petals",
        weight: "100g"
      },
      {
        id: 5,
        name: "Aloe Vera Cool",
        price: 299,
        image: "images/e.png", // Add Product Image URL Here: Aloe Vera Cool Soap
        description: "Pure aloe vera gel and cucumber extract for ultra-soothing, cooling cleansing. Perfect for sun-exposed or irritated skin. Hydrates while it cleans.",
        category: "herbal",
        badge: "",
        badgeType: "",
        rating: 4.8,
        reviewCount: 167,
        emoji: "🌵",
        ingredients: "Organic Aloe Vera Gel, Cucumber Extract, Neem Oil, Peppermint Essential Oil, Glycerin",
        weight: "110g"
      },
      {
        id: 6,
        name: "Citrus Burst",
        price: 349,
        image: "images/f.png", // Add Product Image URL Here: Citrus Burst Soap
        description: "Invigorating blend of sweet orange, lemon, and grapefruit essential oils. A bright, energising morning cleanser that wakes up your senses.",
        category: "citrus",
        badge: "Best Seller",
        badgeType: "",
        rating: 4.9,
        reviewCount: 256,
        emoji: "🍋",
        ingredients: "Coconut Oil, Sweet Orange Essential Oil, Lemon Essential Oil, Grapefruit Extract, Calendula",
        weight: "110g"
      }
    ];

    /* ============================================================
       CART STATE
    ============================================================ */
    let cart = JSON.parse(localStorage.getItem('purebar_cart') || '[]');

    function saveCart() {
      localStorage.setItem('purebar_cart', JSON.stringify(cart));
    }

    function getCartTotal() {
      return cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    }

    function getCartCount() {
      return cart.reduce((sum, item) => sum + item.qty, 0);
    }

    function addToCart(productId) {
      const product = products.find(p => p.id === productId);
      if (!product) return;
      const existing = cart.find(item => item.id === productId);
      if (existing) {
        existing.qty += 1;
      } else {
        cart.push({ id: product.id, name: product.name, price: product.price, image: product.image, emoji: product.emoji, qty: 1 });
      }
      saveCart();
      renderCart();
      updateCartBadge();
      showToast(`${product.name} added to cart`, 'success');
    }

    function removeFromCart(productId) {
      cart = cart.filter(item => item.id !== productId);
      saveCart();
      renderCart();
      updateCartBadge();
    }

    function updateQty(productId, delta) {
      const item = cart.find(i => i.id === productId);
      if (!item) return;
      item.qty += delta;
      if (item.qty < 1) {
        removeFromCart(productId);
        return;
      }
      saveCart();
      renderCart();
      updateCartBadge();
    }

    function updateCartBadge() {
      const count = getCartCount();
      const badge = document.getElementById('cart-badge');
      badge.textContent = count;
      badge.classList.toggle('visible', count > 0);
    }

    /* Render product image (or placeholder) */
    function imgOrPlaceholder(image, emoji, cssClass, size) {
      if (image && image.trim()) {
        return `<img src="${image}" alt="" class="${cssClass}" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" /><div class="${cssClass}-placeholder" style="display:none;width:${size}px;height:${size}px;background:linear-gradient(135deg,var(--parchment),var(--sand));border-radius:var(--radius-sm);align-items:center;justify-content:center;font-size:1.5rem;">${emoji}</div>`;
      }
      return `<div class="${cssClass}-placeholder" style="width:${size}px;height:${size}px;background:linear-gradient(135deg,var(--parchment),var(--sand));border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:1.5rem;">${emoji}</div>`;
    }

    function renderCart() {
      const body = document.getElementById('cart-body');
      const total = document.getElementById('cart-total');

      if (cart.length === 0) {
        body.innerHTML = `
          <div class="cart-empty">
            <div class="cart-empty-icon" aria-hidden="true">🧺</div>
            <p>Your cart is empty.</p>
            <p style="margin-top:0.5rem">Add some handcrafted soaps to get started!</p>
          </div>`;
        total.textContent = '₹0.00';
        return;
      }

      const itemsHTML = cart.map(item => {
        const imgHTML = item.image && item.image.trim()
          ? `<img src="${item.image}" alt="${item.name}" class="cart-item-img" onerror="this.style.display='none'" />`
          : `<div class="cart-item-img-placeholder" aria-hidden="true">${item.emoji}</div>`;
        return `
          <div class="cart-item" data-id="${item.id}">
            ${imgHTML}
            <div class="cart-item-info">
              <div class="cart-item-name">${item.name}</div>
              <div class="cart-item-price">₹${(item.price * item.qty).toFixed(2)}</div>
              <div class="cart-item-qty">
                <button class="qty-btn" onclick="updateQty(${item.id},-1)" aria-label="Decrease quantity">−</button>
                <span class="qty-num">${item.qty}</span>
                <button class="qty-btn" onclick="updateQty(${item.id},1)" aria-label="Increase quantity">+</button>
              </div>
            </div>
            <button class="cart-item-remove" onclick="removeFromCart(${item.id})" aria-label="Remove ${item.name} from cart">✕</button>
          </div>`;
      }).join('');

      body.innerHTML = `<div class="cart-items">${itemsHTML}</div>`;
      total.textContent = `₹${getCartTotal().toFixed(2)}`;

      renderCheckoutSummary();
    }

    /* ============================================================
       PRODUCT CARD RENDERER
    ============================================================ */
    function renderStars(rating) {
      const full = Math.floor(rating);
      const half = rating % 1 >= 0.5;
      let stars = '★'.repeat(full);
      if (half) stars += '½';
      stars += '☆'.repeat(5 - full - (half ? 1 : 0));
      return stars;
    }

    function createProductCard(product, animDelay) {
      const imgBlock = product.image && product.image.trim()
        ? `<img src="${product.image}" alt="${product.name}" loading="lazy" onerror="this.parentNode.innerHTML='<div class=\'product-img-placeholder\'><span class=\'placeholder-icon\'>${product.emoji}</span><span class=\'placeholder-text\'>Add Image</span></div>'" />`
        : `<div class="product-img-placeholder" aria-hidden="true">
             <span class="placeholder-icon">${product.emoji}</span>
             <span class="placeholder-text">Add Image</span>
           </div>`;
      const badge = product.badge
        ? `<div class="product-badge ${product.badgeType || ''}" aria-label="${product.badge}">${product.badge}</div>`
        : '';
      return `
        <article class="product-card" style="animation-delay:${animDelay}ms" data-category="${product.category}" data-id="${product.id}" aria-label="${product.name}">
          <div class="product-img-wrap">
            ${imgBlock}
            ${badge}
            <button class="product-wishlist" onclick="toggleWishlist(this, ${product.id})" aria-label="Add ${product.name} to wishlist">♡</button>
          </div>
          <div class="product-info">
            <div class="product-category">${product.category}</div>
            <h3 class="product-name">${product.name}</h3>
            <p class="product-desc">${product.desc || product.description}</p>
            <div class="product-rating">
              <span class="stars" aria-label="${product.rating} out of 5 stars">${renderStars(product.rating)}</span>
              <span class="rating-count">(${product.reviewCount})</span>
            </div>
            <div class="product-footer">
              <span class="product-price">₹${product.price}</span>
              <button class="add-to-cart-btn" onclick="addToCart(${product.id})">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
                Add to Cart
              </button>
            </div>
          </div>
        </article>`;
    }

    function renderProducts(list) {
      const grid = document.getElementById('products-grid');
      if (!list || list.length === 0) {
        grid.innerHTML = '<p class="muted" style="text-align:center;padding:3rem 0;">No products found.</p>';
        return;
      }
      grid.innerHTML = list.map((p, i) => createProductCard(p, i * 60)).join('');
    }

    function renderFeatured() {
      const featuredGrid = document.getElementById('featured-grid');
      // Show top 3 by reviewCount
      const sorted = [...products].sort((a, b) => b.reviewCount - a.reviewCount).slice(0, 3);
      featuredGrid.innerHTML = sorted.map((p, i) => createProductCard(p, i * 80)).join('');
    }

    function renderHeroGrid() {
      const heroGrid = document.getElementById('hero-soap-grid');
      const heroItems = products.slice(0, 4);
      heroGrid.innerHTML = heroItems.map(p => `
        <div class="hero-soap-card">
          <div class="hero-soap-img-wrap">
            ${p.image && p.image.trim()
              ? `<img src="${p.image}" alt="${p.name}" loading="lazy" />`
              : `<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--parchment),var(--sand));font-size:2.5rem;">${p.emoji}</div>`
            }
          </div>
          <div class="hero-soap-label">${p.name}</div>
        </div>`).join('');
    }

    /* ============================================================
       FILTERING
    ============================================================ */
    let currentFilter = 'all';
    function filterProducts(category, btn) {
      currentFilter = category;
      const filtered = category === 'all' ? products : products.filter(p => p.category === category);
      renderProducts(filtered);
      // Update button states
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      if (btn) btn.classList.add('active');
    }

    /* ============================================================
       SEARCH
    ============================================================ */
    function toggleSearch() {
      const overlay = document.getElementById('search-overlay');
      const isOpen = overlay.classList.toggle('open');
      if (isOpen) {
        document.getElementById('search-input').focus();
        document.getElementById('search-results').innerHTML = renderSearchResults(products);
      }
    }

    function handleSearch(query) {
      const q = query.toLowerCase().trim();
      const results = q ? products.filter(p =>
        p.name.toLowerCase().includes(q) ||
        p.description.toLowerCase().includes(q) ||
        p.category.toLowerCase().includes(q)
      ) : products;
      document.getElementById('search-results').innerHTML = renderSearchResults(results);
    }

    function renderSearchResults(list) {
      if (list.length === 0) return '<p class="muted" style="padding:1rem 0;font-size:0.85rem;">No results found.</p>';
      return list.map(p => {
        const imgHTML = p.image && p.image.trim()
          ? `<img src="${p.image}" alt="${p.name}" class="search-result-img" onerror="this.style.display='none'" />`
          : `<div class="search-result-img" style="background:linear-gradient(135deg,var(--parchment),var(--sand));display:flex;align-items:center;justify-content:center;font-size:1.4rem;" aria-hidden="true">${p.emoji}</div>`;
        return `
          <div class="search-result-item" role="listitem" onclick="toggleSearch(); addToCart(${p.id});" tabindex="0" onkeydown="if(event.key==='Enter'){toggleSearch();addToCart(${p.id});}">
            ${imgHTML}
            <div class="search-result-info">
              <div class="search-result-name">${p.name}</div>
              <div class="search-result-price">₹${p.price}</div>
            </div>
          </div>`;
      }).join('');
    }

    /* Close search on Escape */
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        document.getElementById('search-overlay').classList.remove('open');
      }
    });

    /* ============================================================
       CART TOGGLE
    ============================================================ */
    function toggleCart() {
      document.getElementById('cart-overlay').classList.toggle('open');
      document.getElementById('cart-sidebar').classList.toggle('open');
      document.body.style.overflow = document.getElementById('cart-sidebar').classList.contains('open') ? 'hidden' : '';
    }

    /* ============================================================
       WISHLIST (visual only)
    ============================================================ */
    function toggleWishlist(btn, id) {
      btn.classList.toggle('liked');
      btn.textContent = btn.classList.contains('liked') ? '♥' : '♡';
      btn.setAttribute('aria-label', btn.classList.contains('liked') ? 'Remove from wishlist' : 'Add to wishlist');
    }

    /* ============================================================
       TESTIMONIALS SLIDER
    ============================================================ */
    let sliderIndex = 0;
    function slideTestimonials(dir) {
      const track = document.getElementById('testimonials-track');
      const cards = track.querySelectorAll('.testimonial-card');
      const visible = window.innerWidth > 900 ? 3 : 1;
      const max = Math.max(0, cards.length - visible);
      sliderIndex = Math.max(0, Math.min(sliderIndex + dir, max));
      const cardW = cards[0].offsetWidth + 32; // gap=2rem=32px
      track.style.transform = `translateX(-${sliderIndex * cardW}px)`;
    }

    /* Auto-slide */
    setInterval(() => slideTestimonials(1), 6000);

    /* ============================================================
       FAQ ACCORDION
    ============================================================ */
    function toggleFAQ(btn) {
      const item = btn.closest('.faq-item');
      const isOpen = item.classList.contains('open');
      // Close all
      document.querySelectorAll('.faq-item').forEach(i => {
        i.classList.remove('open');
        i.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
      });
      // Open clicked if not open
      if (!isOpen) {
        item.classList.add('open');
        btn.setAttribute('aria-expanded', 'true');
      }
    }

    /* ============================================================
       NEWSLETTER
    ============================================================ */
    function handleNewsletter(e) {
      e.preventDefault();
      showToast('🎉 Subscribed! Check your email for your 10% off code.', 'success');
      e.target.reset();
    }

    /* ============================================================
       MOBILE MENU
    ============================================================ */
    function toggleMobileMenu() {
      const menu = document.getElementById('mobile-menu');
      const ham = document.getElementById('hamburger');
      const isOpen = menu.classList.toggle('open');
      ham.classList.toggle('open');
      ham.setAttribute('aria-expanded', isOpen);
    }
    function closeMobileMenu() {
      document.getElementById('mobile-menu').classList.remove('open');
      document.getElementById('hamburger').classList.remove('open');
    }

    /* ============================================================
       PAGE NAVIGATION
    ============================================================ */
    function showPage(name) {
      document.getElementById('page-home').style.display = name === 'home' ? '' : 'none';
      document.getElementById('checkout').classList.toggle('active', name === 'checkout');
      document.getElementById('orders').classList.toggle('active', name === 'orders');
      window.scrollTo({ top: 0, behavior: 'smooth' });

      if (name === 'checkout') renderCheckoutSummary();
      if (name === 'orders') renderOrders();
      if (name === 'home') {
        document.getElementById('page-home').style.display = '';
      }
    }

    /* ============================================================
       PAGE OVERLAYS (legal/about/contact)
    ============================================================ */
    function openPage(id) {
      document.getElementById(id).classList.add('open');
      document.body.style.overflow = 'hidden';
    }
    function closePage(id) {
      document.getElementById(id).classList.remove('open');
      document.body.style.overflow = '';
    }

    /* ============================================================
       CHECKOUT
    ============================================================ */
    function renderCheckoutSummary() {
      const container = document.getElementById('checkout-summary-items');
      if (!container) return;

      if (cart.length === 0) {
        container.innerHTML = '<p class="muted" style="font-size:0.875rem">Your cart is empty.</p>';
        ['co-subtotal','co-shipping','co-tax','co-total'].forEach(id => {
          const el = document.getElementById(id);
          if (el) el.textContent = '₹0.00';
        });
        return;
      }

      container.innerHTML = cart.map(item => {
        const imgHTML = item.image && item.image.trim()
          ? `<img src="${item.image}" alt="${item.name}" class="summary-item-img" onerror="this.style.display='none'" />`
          : `<div class="summary-item-img-placeholder" aria-hidden="true">${item.emoji}</div>`;
        return `
          <div class="summary-item">
            ${imgHTML}
            <span class="summary-item-name">${item.name}</span>
            <span class="summary-item-qty">×${item.qty}</span>
            <span class="summary-item-price">₹${(item.price * item.qty).toFixed(2)}</span>
          </div>`;
      }).join('');

      const subtotal = getCartTotal();
      const shipping = subtotal >= 999 ? 0 : 80;
      const tax = subtotal * 0.18;
      const total = subtotal + shipping + tax;

      document.getElementById('co-subtotal').textContent = `₹${subtotal.toFixed(2)}`;
      document.getElementById('co-shipping').textContent = shipping === 0 ? 'FREE' : `₹${shipping.toFixed(2)}`;
      document.getElementById('co-tax').textContent = `₹${tax.toFixed(2)}`;
      document.getElementById('co-total').textContent = `₹${total.toFixed(2)}`;
    }

    function selectPayment(btn) {
      document.querySelectorAll('.payment-option').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    }

    function placeOrder() {
      if (cart.length === 0) {
        showToast('Your cart is empty!', 'error');
        return;
      }
      const fname = document.getElementById('co-fname').value.trim();
      const email = document.getElementById('co-email').value.trim();
      const addr = document.getElementById('co-addr1').value.trim();
      const city = document.getElementById('co-city').value.trim();
      const pin = document.getElementById('co-pin').value.trim();
      if (!fname || !email || !addr || !city || !pin) {
        showToast('Please fill all required fields.', 'error');
        return;
      }

      const orderId = 'PUREBAR-' + Date.now().toString().slice(-6);
      const subtotal = getCartTotal();
      const shipping = subtotal >= 999 ? 0 : 80;
      const tax = subtotal * 0.18;
      const total = subtotal + shipping + tax;

      const order = {
        id: orderId,
        date: new Date().toLocaleString('en-IN'),
        status: 'Confirmed',
        items: JSON.parse(JSON.stringify(cart)),
        subtotal, shipping, tax, total,
        customer: { name: fname, email, city, pin }
      };

      // Save to localStorage
      const orders = JSON.parse(localStorage.getItem('purebar_orders') || '[]');
      orders.unshift(order);
      localStorage.setItem('purebar_orders', JSON.stringify(orders));

      // Clear cart
      cart = [];
      saveCart();
      renderCart();
      updateCartBadge();

      // Show success modal
      document.getElementById('modal-order-id').textContent = `ORDER #${orderId}`;
      document.getElementById('order-modal').classList.add('open');
    }

    function closeModal() {
      document.getElementById('order-modal').classList.remove('open');
      showPage('home');
    }

    /* ============================================================
       ORDERS
    ============================================================ */
    function renderOrders() {
      const container = document.getElementById('orders-list');
      const orders = JSON.parse(localStorage.getItem('purebar_orders') || '[]');

      if (orders.length === 0) {
        container.innerHTML = `
          <div class="orders-empty">
            <div class="orders-empty-icon" aria-hidden="true">📦</div>
            <h3 style="font-family:var(--font-display);font-size:1.5rem;margin-bottom:0.75rem">No Orders Yet</h3>
            <p>Your order history will appear here once you make a purchase.</p>
            <button class="btn btn-primary" style="margin-top:1.5rem" onclick="showPage('home')">Start Shopping</button>
          </div>`;
        return;
      }

      container.innerHTML = orders.map(order => {
        const itemsHTML = order.items.map(item => {
          const imgHTML = item.image && item.image.trim()
            ? `<img src="${item.image}" alt="${item.name}" class="order-item-img" onerror="this.style.display='none'" />`
            : `<div class="order-item-img-placeholder" aria-hidden="true">${item.emoji}</div>`;
          return `
            <div class="order-item">
              ${imgHTML}
              <span class="order-item-name">${item.name}</span>
              <span class="order-item-qty">×${item.qty}</span>
              <span class="order-item-price">₹${(item.price * item.qty).toFixed(2)}</span>
            </div>`;
        }).join('');

        return `
          <div class="order-card" role="article" aria-label="Order ${order.id}">
            <div class="order-header">
              <div>
                <div class="order-id">#${order.id}</div>
                <div class="order-date">${order.date}</div>
              </div>
              <div class="order-status" aria-label="Order status: ${order.status}">${order.status}</div>
            </div>
            <div class="order-body">
              <div class="order-items-list">${itemsHTML}</div>
              <div class="order-total-row">
                <span style="color:var(--muted);font-size:0.85rem">Order Total</span>
                <strong>₹${order.total.toFixed(2)}</strong>
              </div>
            </div>
          </div>`;
      }).join('');
    }

    /* ============================================================
       CONTACT FORM
    ============================================================ */
    function handleContactForm(e) {
      e.preventDefault();
      document.getElementById('contact-success').classList.add('visible');
      e.target.reset();
      setTimeout(() => document.getElementById('contact-success').classList.remove('visible'), 6000);
    }

    /* ============================================================
       TOAST NOTIFICATIONS
    ============================================================ */
    function showToast(msg, type) {
      const container = document.getElementById('toast-container');
      const toast = document.createElement('div');
      toast.className = `toast ${type || ''}`;
      toast.textContent = msg;
      container.appendChild(toast);
      requestAnimationFrame(() => {
        requestAnimationFrame(() => toast.classList.add('show'));
      });
      setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 400);
      }, 3000);
    }

    /* ============================================================
       HEADER SCROLL EFFECT
    ============================================================ */
    const header = document.getElementById('header');
    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 30);
      document.getElementById('back-to-top').classList.toggle('visible', window.scrollY > 400);
    }, { passive: true });

    /* ============================================================
       INTERSECTION OBSERVER — animate on scroll
    ============================================================ */
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    /* ============================================================
       INIT
    ============================================================ */
    document.addEventListener('DOMContentLoaded', () => {
      // Render all product zones
      renderProducts(products);
      renderFeatured();
      renderHeroGrid();
      renderCart();
      updateCartBadge();

      // Observe animatable sections
      document.querySelectorAll('.feature-card, .product-card, .testimonial-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
      });

      // Default: show home
      showPage('home');
    });
  </script>

</body>
</html>
