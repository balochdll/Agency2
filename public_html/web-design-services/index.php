<?php
/* /web-design-services/ */
$page = [
    'title' => 'Responsive Web Design Services | Keach Digital Agency, Houston',
    'description' => 'Responsive web design services for businesses that want bookings, calls or orders from their site. Fast, mobile-first WordPress and Shopify websites by Keach Digital Agency, Houston.',
    'path' => '/web-design-services/',
    'schema' => <<<'JSONLD'
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "Service",
"@id": "https://www.keachagency.com/web-design-services/#service",
"name": "Website design and development",
"serviceType": "Website design and development",
"description": "Responsive web design services for businesses that want bookings, calls or orders from their site. Fast, mobile-first WordPress and Shopify websites by Keach Digital Agency, Houston.",
"url": "https://www.keachagency.com/web-design-services/",
"provider": {
"@id": "https://www.keachagency.com/#organization"
},
"areaServed": [
{
"@type": "City",
"name": "Houston"
},
{
"@type": "Country",
"name": "United States"
}
]
},
{
"@type": "BreadcrumbList",
"itemListElement": [
{
"@type": "ListItem",
"position": 1,
"name": "Home",
"item": "https://www.keachagency.com/"
},
{
"@type": "ListItem",
"position": 2,
"name": "Services",
"item": "https://www.keachagency.com/services/"
},
{
"@type": "ListItem",
"position": 3,
"name": "Website design and development",
"item": "https://www.keachagency.com/web-design-services/"
}
]
},
{
"@type": "FAQPage",
"mainEntity": [
{
"@type": "Question",
"name": "How long does a website take?",
"acceptedAnswer": {
"@type": "Answer",
"text": "It depends on its size and on how quickly we get content and feedback. Ruth's clinic site went live in about a week. You get a timeline in writing before we start."
}
},
{
"@type": "Question",
"name": "Which platforms do you build on?",
"acceptedAnswer": {
"@type": "Answer",
"text": "WordPress for most business sites, and Shopify or WooCommerce when you sell online."
}
},
{
"@type": "Question",
"name": "Will I be able to edit it myself?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Yes. We set it up so you can change text, images and pages, and show you how."
}
},
{
"@type": "Question",
"name": "Will my Google rankings survive a redesign?",
"acceptedAnswer": {
"@type": "Answer",
"text": "We keep your page addresses or redirect them, and carry over titles and descriptions, so search engines see the same pages in a better site."
}
},
{
"@type": "Question",
"name": "How much does it cost?",
"acceptedAnswer": {
"@type": "Answer",
"text": "It depends on the scope. You get a written quote after the audit call, before you commit to anything."
}
},
{
"@type": "Question",
"name": "Is there a long contract?",
"acceptedAnswer": {
"@type": "Answer",
"text": "No. You can cancel with 30 days' notice."
}
},
{
"@type": "Question",
"name": "Can I change package later?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Yes. Most clients start with one service and add more once it is working."
}
},
{
"@type": "Question",
"name": "What do I get each month?",
"acceptedAnswer": {
"@type": "Answer",
"text": "The work in your plan, one point of contact and one report showing what it brought in."
}
}
]
}
]
}
JSONLD,
];
require __DIR__ . '/../includes/header.php';
?>

<main id="main">
<section class="hero sv-hero">
  <div class="wrap">
    <div>
      <nav aria-label="Breadcrumb"><ol class="bc rise" style="--n:0"><li><a href="/">Home</a></li><li><a href="/services/">Services</a></li><li aria-current="page">Website design and development</li></ol></nav>
      <h1 id="h1">Responsive web design that turns visitors <mark>into bookings.</mark></h1>
      <p class="lede rise" style="--n:1">Fast, good-looking websites that work on every screen, with a clear next step on every page.</p>
      <div class="cta rise" style="--n:2">
        <a class="btn btn-ink" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <a class="tlink" href="#included">See what’s included</a>
      </div>
    </div>
    <div class="sv-stage" data-play>
      <div class="sv-scene"><span class="scene sc-web" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><rect x="50" y="30" width="172" height="138" rx="10" class="k-shade"/><rect x="50" y="26" width="172" height="138" rx="10" class="k-paper"/><rect x="50" y="26" width="172" height="20" rx="10" class="k-sand"/><rect x="50" y="36" width="172" height="10" class="k-sand"/><circle cx="61" cy="36" r="2.6" class="k-ink"/><circle cx="70" cy="36" r="2.6" class="k-ink"/><circle cx="79" cy="36" r="2.6" class="k-ink"/><rect x="92" y="31" width="96" height="10" rx="5" class="k-paper"/><g class="k-a1 k-ft"><rect x="60" y="54" width="22" height="6" rx="3" class="k-ink"/><rect x="150" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="170" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="190" y="54" width="22" height="6" rx="3" class="k-sand"/></g><g class="k-a2 k-fl"><rect x="60" y="72" width="78" height="10" rx="5" class="k-ink"/><rect x="60" y="87" width="60" height="10" rx="5" class="k-ink"/><rect x="60" y="104" width="72" height="5" rx="2.5" class="k-sand"/><rect x="60" y="114" width="50" height="5" rx="2.5" class="k-sand"/></g><g class="k-a3 k-fr"><rect x="148" y="68" width="64" height="62" rx="8" class="k-ink"/><circle cx="196" cy="84" r="8" class="k-gold-f"/><path d="M148 122l22-24 16 16 10-8 16 14v10h-64z" class="k-gold-f"/></g><g class="k-a4 k-fs"><rect x="60" y="126" width="56" height="16" rx="8" class="k-gold-f"/><text x="88" y="137.5" class="k-tiny" text-anchor="middle">Book a call</text></g><g class="k-a4 k-nomove"><rect x="60" y="150" width="152" height="6" rx="3" class="k-sand"/></g><g class="k-a5 k-fb"><rect x="196" y="82" width="58" height="100" rx="11" class="k-shade"/><rect x="196" y="78" width="58" height="100" rx="11" class="k-ink"/><rect x="201" y="86" width="48" height="84" rx="6" class="k-paper"/><rect x="206" y="92" width="24" height="5" rx="2.5" class="k-ink"/><rect x="206" y="102" width="38" height="26" rx="5" class="k-ink"/><circle cx="236" cy="110" r="4" class="k-gold-f"/><rect x="206" y="134" width="34" height="4" rx="2.0" class="k-sand"/><rect x="206" y="142" width="26" height="4" rx="2.0" class="k-sand"/><rect x="206" y="152" width="38" height="11" rx="5.5" class="k-gold-f"/></g><g class="k-a6 k-ft"><rect x="166" y="18" width="56" height="24" rx="12" class="k-shade"/><rect x="166" y="14" width="56" height="24" rx="12" class="k-ink"/><circle cx="180" cy="26" r="4.5" class="k-gold-f k-pulse"/><text x="190" y="29.6" class="k-on-ink">Live</text></g></svg></span><button class="sv-pause" type="button" aria-pressed="false" aria-label="Pause the animation"></button></div>
      <button class="sv-card" type="button" data-video="/assets/media/ruth.mp4" data-poster="/assets/img/face-ruth.jpg" aria-label="Play Ruth Oluwole’s story"><img src="/assets/img/face-ruth.jpg" alt="" width="56" height="56"><span><b>“In about a week, my website came to life.”</b><small>Ruth Oluwole, Starry Psychiatry &amp; Wellness</small></span></button>
    </div>
  </div>
</section>

<section class="signs clip" id="signs">
  <div class="wrap">
    <div class="head rv">
      <h2>It’s time for a new website if</h2>
    </div>
    <ul class="sign-list">
      <li class="rv" style="--i:0"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>It looks fine on a laptop and falls apart on a phone.</p></li>
      <li class="rv" style="--i:1"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Visitors read and leave, because there is no obvious next step.</p></li>
      <li class="rv" style="--i:2"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>It takes a developer to change a sentence.</p></li>
    </ul>
  </div>
</section>

<section id="included">
  <div class="wrap">
    <div class="pk incl rv">
      <div class="incl-left">
        <h2>What a website from us includes.</h2>
        <p>Design, writing, build and launch, handled by one team.</p>
        <a class="btn btn-gold" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      </div>
      <ul class="mods" aria-label="What is included"><li class="on" style="--k:0"><b>Design</b><span>Made for your brand and your customers.</span></li><li class="on" style="--k:1"><b>Copywriting</b><span>Plain words that say what you do and why to choose you.</span></li><li class="on" style="--k:2"><b>Mobile first</b><span>Built for the phone, where most visitors are.</span></li><li class="on" style="--k:3"><b>Booking and forms</b><span>One clear next step on every page.</span></li><li class="on" style="--k:4"><b>Speed</b><span>Pages that load fast on any connection.</span></li><li class="on" style="--k:5"><b>SEO carried over</b><span>Titles, redirects and schema, so rankings survive the move.</span></li><li class="on" style="--k:6"><b>Easy editing</b><span>WordPress set up so you can change things yourself.</span></li><li class="on" style="--k:7"><b>Online store</b><span>Shopify or WooCommerce when you sell online.</span></li><li class="on" style="--k:8"><b>Launch and care</b><span>Going live, then updates and fixes.</span></li></ul>
    </div>
  </div>
</section>

<section id="fit" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Is a new website the right move?</h2>
    </div>
    <div class="fit">
      <div class="fit-col yes rv"><h3>A good fit if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Your current site is slow, dated or hard to edit.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You know what you want visitors to do: book, call or buy.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You can give feedback within a few days, so the project keeps moving.</span></li></ul></div>
      <div class="fit-col rv" style="--i:1"><h3>Probably not if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You want the cheapest template with nothing changed.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You need a complex web application. That is our software development service.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>Nobody can supply photos, text or approvals.</span></li></ul></div>
    </div>
  </div>
</section>

<section class="proof" id="proof" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>A clinic website, live in about a week.</h2>
    </div>
    <article class="case wide rv">
        <div class="pic"><img src="/assets/img/work-starry.jpg" alt="Starry Psychiatry and Wellness homepage with booking buttons" loading="lazy" width="480" height="603"></div>
        <div class="info"><h3>Starry Psychiatry &amp; Wellness</h3>
          <dl class="story">
            <div><dt>The brief</dt><dd>Ruth needed a website for her practice.</dd></div>
            <div><dt>What we did</dt><dd>Designed and built the site, with appointment requests and a patient portal link.</dd></div>
          </dl>
          <p class="result"><b>Live in about a week</b><span>from the first conversation.</span></p>
          <button class="go watch" type="button" data-video="/assets/media/ruth.mp4" data-poster="/assets/img/poster-ruth.jpg">Watch Ruth’s story <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button></div>
      </article>
  </div>
</section>

<section id="reviews" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>What a web client wrote.</h2>
    </div>
    <div class="revs n1">
      <figure class="rev rv" style="--i:0"><blockquote>“They were always open to feedback and very quick to resolve any issues we had.”</blockquote><figcaption><p class="who"><b>Marivon Sama</b><span>Founder and CEO, Zoe Creative Studio</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">Web development. Clutch review, September 2025</a></figcaption></figure>
    </div>
  </div>
</section>

<section id="related" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>A new website does more with these.</h2>
    </div>
    <div class="rels">
      <a class="rel rv" href="/organic-seo-services/" style="--i:0"><span class="scene sc-seo" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="150" cy="-40" r="120" class="k-hi"/><circle cx="300" cy="210" r="60" class="k-ring"/><rect x="50" y="24" width="200" height="28" rx="14" class="k-shade"/><rect x="50" y="20" width="200" height="28" rx="14" class="k-paper"/><circle cx="66" cy="34" r="5.5" class="k-ln k-thin"/><path d="M70 38l4.5 4.5" class="k-ln k-thin"/><g class="k-a1 k-nomove"><text x="82" y="38.5">near me</text></g><rect x="122" y="26" width="2" height="16" rx="1" class="k-ink k-caret"/><text x="58" y="77" class="k-rank" text-anchor="middle">1</text><text x="58" y="109" class="k-rank" text-anchor="middle">2</text><text x="58" y="141" class="k-rank" text-anchor="middle">3</text><g class="k-o1"><rect x="74" y="92" width="176" height="26" rx="8" class="k-paper"/><rect x="84" y="102" width="84" height="6" rx="3" class="k-sand"/><rect x="174" y="102" width="40" height="6" rx="3" class="k-sand"/></g><g class="k-o2"><rect x="74" y="124" width="176" height="26" rx="8" class="k-paper"/><rect x="84" y="134" width="64" height="6" rx="3" class="k-sand"/><rect x="154" y="134" width="52" height="6" rx="3" class="k-sand"/></g><g class="k-you"><rect x="74" y="64" width="176" height="26" rx="8" class="k-shade"/><rect x="74" y="60" width="176" height="26" rx="8" class="k-ink"/><text x="86" y="77" class="k-on-ink">Your business</text><g transform="translate(232 73)"><polygon points="0,-7 2,-2.2 7.2,-2.2 3,1 4.6,6 0,3 -4.6,6 -3,1 -7.2,-2.2 -2,-2.2" class="k-gold-f k-star"/></g></g><g class="k-a5 k-fl"><rect x="50" y="160" width="96" height="26" rx="13" class="k-shade"/><rect x="50" y="156" width="96" height="26" rx="13" class="k-paper"/><g transform="translate(66 177)"><path d="M0 0C-4 -7 -11 -11 -11 -18A11 11 0 1 1 11 -18C11 -11 4 -7 0 0Z" class="k-ink" transform="scale(.6)"/></g><circle cx="66" cy="166.2" r="2.2" class="k-paper"/><text x="79" y="172.4" class="k-small">Map pack</text></g><g class="k-a6 k-fr"><rect x="154" y="160" width="96" height="26" rx="13" class="k-shade"/><rect x="154" y="156" width="96" height="26" rx="13" class="k-ink"/><g transform="translate(169 169)"><path d="M0 -6 L1.6 -1.6 L6 0 L1.6 1.6 L0 6 L-1.6 1.6 L-6 0 L-1.6 -1.6Z" class="k-gold-f k-spark"/></g><text x="180" y="172.4" class="k-small k-on-ink">AI answers</text></g></svg></span><h3>Local SEO and AI search</h3><p>Show up in the map pack, in Google results and in AI answers about your area.</p><span class="go">See SEO <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/ecommerce-development-services/" style="--i:1"><span class="scene sc-shop" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="30" cy="10" r="88" class="k-hi"/><circle cx="284" cy="196" r="70" class="k-ring"/><g class="k-a1 k-fb k-p1"><rect x="50" y="28" width="60" height="84" rx="10" class="k-shade"/><rect x="50" y="24" width="60" height="84" rx="10" class="k-paper"/><rect x="56" y="30" width="48" height="44" rx="7" class="k-sand"/><rect x="64" y="40" width="20" height="26" rx="4" class="k-ink"/><path d="M68 40v-3a6 6 0 0 1 12 0v3" class="k-ln k-thin"/><rect x="56" y="82" width="40" height="6" rx="3" class="k-ink"/><rect x="56" y="93" width="24" height="6" rx="3" class="k-sand"/></g><g class="k-a1 k-fb k-p2"><rect x="120" y="28" width="60" height="84" rx="10" class="k-shade"/><rect x="120" y="24" width="60" height="84" rx="10" class="k-paper"/><rect x="126" y="30" width="48" height="44" rx="7" class="k-sand"/><circle cx="150" cy="52" r="13" class="k-ink"/><circle cx="150" cy="52" r="6" class="k-gold-f"/><rect x="126" y="82" width="40" height="6" rx="3" class="k-ink"/><rect x="126" y="93" width="24" height="6" rx="3" class="k-sand"/></g><g class="k-a1 k-fb k-p3"><rect x="190" y="28" width="60" height="84" rx="10" class="k-shade"/><rect x="190" y="24" width="60" height="84" rx="10" class="k-paper"/><rect x="196" y="30" width="48" height="44" rx="7" class="k-sand"/><path d="M206 44l8-5h12l8 5-4 7-4-2v17h-12v-17l-4 2z" class="k-ink"/><rect x="196" y="82" width="40" height="6" rx="3" class="k-ink"/><rect x="196" y="93" width="24" height="6" rx="3" class="k-sand"/></g><g class="k-a2 k-fs"><circle cx="106" cy="30" r="9" class="k-ink"/><path d="M102 30h8M106 26v8" class="k-ln k-ln-g k-thin"/></g><g class="k-a3 k-fs"><circle cx="176" cy="30" r="9" class="k-ink"/><path d="M172 30h8M176 26v8" class="k-ln k-ln-g k-thin"/></g><g class="k-a4 k-fs"><circle cx="246" cy="30" r="9" class="k-ink"/><path d="M242 30h8M246 26v8" class="k-ln k-ln-g k-thin"/></g><g class="k-a1 k-nomove"><rect x="50" y="126" width="200" height="44" rx="12" class="k-shade"/><rect x="50" y="122" width="200" height="44" rx="12" class="k-ink"/><path d="M64 136h4l4 13h14l3-9H70" class="k-ln k-ln-g k-thin"/><circle cx="74" cy="154" r="2" class="k-gold-f"/><circle cx="84" cy="154" r="2" class="k-gold-f"/><rect x="100" y="147" width="138" height="6" rx="3" class="k-track"/></g><g class="k-fill"><rect x="100" y="147" width="138" height="6" rx="3" class="k-gold-f"/></g><g class="k-a5 k-nomove"><text x="100" y="140" class="k-on-ink">Order placed</text></g><g class="k-a6 k-fs"><circle cx="232" cy="136" r="7" class="k-gold-f"/><path d="M228.6 136.4 l3.5 3.5 l7 -8" class="k-ln k-thin" pathLength="1"/></g><g class="k-a4 k-fs k-badge"><circle cx="88" cy="132" r="7" class="k-gold-f"/><text x="88" y="135.6" class="k-tiny" text-anchor="middle">3</text></g></svg></span><h3>E-commerce</h3><p>Your Shopify, Etsy, eBay or WooCommerce store built and run day to day.</p><span class="go">See e-commerce <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/ai-automation-services/" style="--i:2"><span class="scene sc-chat" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><g class="k-a1 k-ft"><rect x="50" y="26" width="122" height="24" rx="12" class="k-shade"/><rect x="50" y="22" width="122" height="24" rx="12" class="k-paper"/><circle cx="64" cy="34" r="7" class="k-ink"/><path d="M61 31.5a5.4 5.4 0 0 0 6 5.6" class="k-ln k-ln-p k-thin"/><text x="77" y="37.4" class="k-small">Missed call 9:12 PM</text></g><g class="k-a2 k-fr"><rect x="110" y="58" width="140" height="40" rx="12" class="k-shade"/><rect x="110" y="54" width="140" height="40" rx="12" class="k-ink"/><rect x="236" y="82" width="14" height="12" class="k-ink"/><text x="122" y="71" class="k-on-ink">Sorry we missed you.</text><text x="122" y="85" class="k-on-ink">Want to book a time?</text></g><g transform="translate(104 52)"><path d="M0 -6 L1.6 -1.6 L6 0 L1.6 1.6 L0 6 L-1.6 1.6 L-6 0 L-1.6 -1.6Z" class="k-paper k-spark"/></g><g class="k-tdots"><rect x="50" y="104" width="44" height="24" rx="12" class="k-paper"/><circle cx="63" cy="116" r="3" class="k-ink k-d1"/><circle cx="72" cy="116" r="3" class="k-ink k-d2"/><circle cx="81" cy="116" r="3" class="k-ink k-d3"/></g><g class="k-a3 k-fl"><rect x="50" y="106" width="118" height="26" rx="12" class="k-shade"/><rect x="50" y="102" width="118" height="26" rx="12" class="k-paper"/><rect x="50" y="116" width="14" height="12" class="k-paper"/><text x="62" y="119">Tomorrow morning?</text></g><g class="k-a4 k-fb"><rect x="96" y="142" width="154" height="36" rx="12" class="k-shade"/><rect x="96" y="138" width="154" height="36" rx="12" class="k-paper"/><circle cx="116" cy="156" r="11" class="k-ink"/><path d="M110.5 156.5 l3.5 3.5 l7 -8" class="k-ln k-ln-g" pathLength="1"/><text x="134" y="153" class="k-big">Booked</text><text x="134" y="166" class="k-small">Tuesday, 10:00 AM</text></g></svg></span><h3>AI agents and automation</h3><p>Agents that answer calls, chats and messages, and automations that take admin off your team.</p><span class="go">See AI services <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
    </div>
  </div>
</section>

<section class="signs clip" id="packages">
  <div class="wrap">
    <div class="head rv">
      <h2>Website packages.</h2>
      <p class="lede">There is no fixed price list. You choose how much of the work we take on, and you get a written quote after a free audit call. Three things decide the price:</p>
    </div>
    <ul class="sign-list">
      <li class="rv" style="--i:0"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>How much of the work we take on.</p></li>
      <li class="rv" style="--i:1"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>How competitive your market is.</p></li>
      <li class="rv" style="--i:2"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Where you are starting from.</p></li>
    </ul>
  </div>
</section>

<section class="faq" id="faq" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Questions about web design.</h2>
    </div>
    <div class="acc rv" id="acc">
      <div class="acc-item open"><h3><button class="acc-btn" aria-expanded="true" aria-controls="f1" id="q1">How long does a website take?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f1" role="region" aria-labelledby="q1"><div class="acc-inner"><p>It depends on its size and on how quickly we get content and feedback. Ruth’s clinic site went live in about a week. You get a timeline in writing before we start.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f2" id="q2">Which platforms do you build on?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f2" role="region" aria-labelledby="q2"><div class="acc-inner"><p>WordPress for most business sites, and Shopify or WooCommerce when you sell online.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f3" id="q3">Will I be able to edit it myself?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f3" role="region" aria-labelledby="q3"><div class="acc-inner"><p>Yes. We set it up so you can change text, images and pages, and show you how.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f4" id="q4">Will my Google rankings survive a redesign?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f4" role="region" aria-labelledby="q4"><div class="acc-inner"><p>We keep your page addresses or redirect them, and carry over titles and descriptions, so search engines see the same pages in a better site.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f5" id="q5">How much does it cost?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f5" role="region" aria-labelledby="q5"><div class="acc-inner"><p>It depends on the scope. You get a written quote after the audit call, before you commit to anything.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f6" id="q6">Is there a long contract?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f6" role="region" aria-labelledby="q6"><div class="acc-inner"><p>No. You can cancel with 30 days’ notice.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f7" id="q7">Can I change package later?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f7" role="region" aria-labelledby="q7"><div class="acc-inner"><p>Yes. Most clients start with one service and add more once it is working.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f8" id="q8">What do I get each month?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f8" role="region" aria-labelledby="q8"><div class="acc-inner"><p>The work in your plan, one point of contact and one report showing what it brought in.</p></div></div></div>
    </div>
  </div>
</section>

<?php require KEACH_INC . '/book.php'; ?>
</main>

<?php require KEACH_INC . '/footer.php'; ?>
