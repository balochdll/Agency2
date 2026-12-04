<?php
/**
 * Shared top of every page: the <head>, the site header and the menu.
 *
 * A page sets $page (its title, description, address and so on) and then requires this file.
 * Any page shows the pattern, for example about-us/index.php.
 * To change the menu, edit the links below once; every page picks the change up.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
$page = keach_page($page ?? []);
$canonical = KEACH_SITE_URL . $page['path'];
$og_description = $page['og_description'] ?? $page['description'];
?>
<!doctype html>
<html lang="en-US">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php if ($page['wordpress']): // blog pages: WordPress and Yoast print the title and the search tags ?>
<?php wp_head(); ?>
<?php else: ?>
<title><?= keach_e($page['title']) ?></title>
<meta name="description" content="<?= keach_e($page['description']) ?>">
<link rel="canonical" href="<?= keach_e($canonical) ?>">
<meta name="robots" content="<?= keach_e($page['robots']) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_US">
<meta property="og:site_name" content="Keach Digital Agency">
<meta property="og:url" content="<?= keach_e($canonical) ?>">
<meta property="og:title" content="<?= keach_e($page['title']) ?>">
<meta property="og:description" content="<?= keach_e($og_description) ?>">
<meta property="og:image" content="https://www.keachagency.com/wp-content/uploads/2024/05/Home.webp">
<meta name="twitter:card" content="summary_large_image">
<?php endif; ?>
<meta name="theme-color" content="#FBF8F0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Instrument+Sans:wght@400;500;600;700&display=swap">
<?php if ($page['preload'] !== ''): ?>
<link rel="preload" as="image" href="<?= keach_e($page['preload']) ?>">
<?php endif; ?>
<link rel="stylesheet" href="<?= keach_e(keach_asset('css/site.css')) ?>">
<?php if (KEACH_GTM_ID !== ''): ?>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= keach_e(KEACH_GTM_ID) ?>');</script>
<?php endif; ?>
</head>
<body<?= $page['body_class'] !== '' ? ' class="' . keach_e($page['body_class']) . '"' : '' ?>>
<?php if (KEACH_GTM_ID !== ''): ?>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= keach_e(KEACH_GTM_ID) ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<?php endif; ?>
<a class="skip" href="#main">Skip to content</a>
<div class="progress" id="progress" aria-hidden="true"></div>

<header class="site" id="top">
  <div class="wrap bar">
    <a class="logo" href="/" aria-label="Keach Digital Agency home"><img src="/assets/img/logo-light.webp" alt="Keach Digital Agency" width="540" height="220"></a>
    <nav id="nav" aria-label="Main">
      <ul>
        <li class="has-sub"><a href="/services/"<?= keach_current('/services/', $page) ?>>Services</a><button class="sub-btn" type="button" aria-expanded="false" aria-controls="subServices" aria-label="Show the services menu"><svg width="14" height="14" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button>
          <div class="sub" id="subServices"><ul>
            <li><a href="/ai-automation-services/"<?= keach_current('/ai-automation-services/', $page) ?>><b>AI agents and automation</b><span>Every lead answered, day or night</span></a></li>
            <li><a href="/social-media-marketing/"<?= keach_current('/social-media-marketing/', $page) ?>><b>Social media and content</b><span>Planned, shot, edited and posted for you</span></a></li>
            <li><a href="/paid-advertising-services/"<?= keach_current('/paid-advertising-services/', $page) ?>><b>Paid ads</b><span>Google and Meta campaigns built around bookings</span></a></li>
            <li><a href="/organic-seo-services/"<?= keach_current('/organic-seo-services/', $page) ?>><b>Local SEO and AI search</b><span>Found on Google, Maps and in AI answers</span></a></li>
            <li><a href="/web-design-services/"<?= keach_current('/web-design-services/', $page) ?>><b>Website design and development</b><span>Fast sites that turn visitors into bookings</span></a></li>
            <li><a href="/ecommerce-development-services/"<?= keach_current('/ecommerce-development-services/', $page) ?>><b>E-commerce</b><span>Your store built and run day to day</span></a></li>
            <li class="all"><a href="/services/"<?= keach_current('/services/', $page) ?>>All services</a></li>
          </ul></div></li>
        <li><a href="/portfolio/"<?= keach_current('/portfolio/', $page) ?>>Work</a></li>
        <li><a href="/about-us/"<?= keach_current('/about-us/', $page) ?>>About</a></li>
        <li><a href="/blog/"<?= keach_current('/blog/', $page) ?>>Blog</a></li>
        <li><a href="/contact-us/"<?= keach_current('/contact-us/', $page) ?>>Contact</a></li>
      </ul>
    </nav>
    <div class="right">
      <a class="phone" href="tel:+18888396228">(888) 839-6228</a>
      <a class="btn btn-ink btn-sm" href="<?= keach_e(keach_book_href($page)) ?>">Book a free audit call</a>
      <button class="menu-btn" id="menuBtn" aria-controls="nav" aria-expanded="false" aria-label="Open menu"><span></span></button>
    </div>
  </div>
</header>
