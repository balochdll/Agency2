<?php
/* /app-development-services/ */
$page = [
    'title' => 'Custom Mobile App Development Services | Keach Digital Agency, Houston',
    'description' => 'Custom app development services for iPhone, Android and the web: planning, design, build, testing, store submission and updates. Keach Digital Agency, Houston.',
    'path' => '/app-development-services/',
    'schema' => <<<'JSONLD'
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "Service",
"@id": "https://www.keachagency.com/app-development-services/#service",
"name": "App development",
"serviceType": "App development",
"description": "Custom app development services for iPhone, Android and the web: planning, design, build, testing, store submission and updates. Keach Digital Agency, Houston.",
"url": "https://www.keachagency.com/app-development-services/",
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
"name": "App development",
"item": "https://www.keachagency.com/app-development-services/"
}
]
},
{
"@type": "FAQPage",
"mainEntity": [
{
"@type": "Question",
"name": "How much does an app cost?",
"acceptedAnswer": {
"@type": "Answer",
"text": "It depends on the number of screens and features. You get a written quote once the scope is agreed, before any build starts."
}
},
{
"@type": "Question",
"name": "How long does it take?",
"acceptedAnswer": {
"@type": "Answer",
"text": "It depends on the scope. The timeline in your quote gives a date for each stage."
}
},
{
"@type": "Question",
"name": "Do you build for iPhone and Android?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Yes, and for the web."
}
},
{
"@type": "Question",
"name": "Do I need an app or a better website?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Often a fast mobile website does the job for less. We'll tell you on the first call which one fits."
}
},
{
"@type": "Question",
"name": "Do you look after the app after launch?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Yes. Updates, fixes and new features can be part of your plan."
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
      <nav aria-label="Breadcrumb"><ol class="bc rise" style="--n:0"><li><a href="/">Home</a></li><li><a href="/services/">Services</a></li><li aria-current="page">App development</li></ol></nav>
      <h1 id="h1">Custom app development that starts <mark>with one job.</mark></h1>
      <p class="lede rise" style="--n:1">We plan, design and build iPhone, Android and web apps. The first version does one thing well, and you see the price before any code is written.</p>
      <div class="cta rise" style="--n:2">
        <a class="btn btn-ink" href="#book">Book a free call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <a class="tlink" href="#included">See what’s included</a>
      </div>
    </div>
    <div class="sv-stage" data-play>
      <div class="sv-scene"><span class="scene sc-app" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="276" cy="190" r="104" class="k-hi"/><circle cx="18" cy="6" r="60" class="k-ring"/><rect x="108" y="22" width="84" height="162" rx="16" class="k-shade"/><rect x="108" y="18" width="84" height="162" rx="16" class="k-ink"/><rect x="114" y="26" width="72" height="146" rx="9" class="k-paper"/><rect x="138" y="29" width="24" height="5" rx="2.5" class="k-ink"/><g class="k-a1 k-ft"><rect x="122" y="42" width="34" height="7" rx="3.5" class="k-ink"/><circle cx="174" cy="45" r="6" class="k-sand"/></g><g class="k-a2 k-fs"><rect x="122" y="58" width="56" height="40" rx="8" class="k-ink"/><circle cx="136" cy="72" r="7" class="k-gold-f"/><rect x="148" y="68" width="22" height="5" rx="2.5" class="k-paper"/><rect x="148" y="78" width="16" height="5" rx="2.5" class="k-hi"/><rect x="130" y="88" width="40" height="4" rx="2" class="k-gold-f"/></g><g class="k-a3 k-fb"><rect x="122" y="106" width="56" height="14" rx="6" class="k-sand"/><rect x="122" y="125" width="56" height="14" rx="6" class="k-sand"/><circle cx="130" cy="113" r="3" class="k-ink"/><circle cx="130" cy="132" r="3" class="k-ink"/><rect x="138" y="110.5" width="28" height="5" rx="2.5" class="k-paper"/><rect x="138" y="129.5" width="22" height="5" rx="2.5" class="k-paper"/></g><g class="k-a4 k-fs"><rect x="122" y="148" width="56" height="16" rx="8" class="k-gold-f"/><text x="150" y="159.5" class="k-tiny" text-anchor="middle">Book</text></g><g class="k-a5 k-fl"><rect x="46" y="50" width="72" height="34" rx="10" class="k-shade"/><rect x="46" y="46" width="72" height="34" rx="10" class="k-paper"/><circle cx="60" cy="63" r="7" class="k-ink"/><circle cx="60" cy="63" r="2.6" class="k-gold-f"/><text x="72" y="60" class="k-small">Booking</text><text x="72" y="72" class="k-small">confirmed</text></g><g class="k-a6 k-fr"><rect x="184" y="90" width="68" height="72" rx="10" class="k-shade"/><rect x="184" y="86" width="68" height="72" rx="10" class="k-paper"/><text x="193" y="101" class="k-small">This week</text><circle cx="196" cy="113" r="3.6" class="k-ink"/><circle cx="207" cy="113" r="3.6" class="k-sand"/><circle cx="218" cy="113" r="3.6" class="k-sand"/><circle cx="229" cy="113" r="3.6" class="k-ink"/><circle cx="240" cy="113" r="3.6" class="k-sand"/><circle cx="196" cy="125" r="3.6" class="k-sand"/><circle cx="207" cy="125" r="3.6" class="k-sand"/><circle cx="218" cy="125" r="3.6" class="k-ink"/><circle cx="229" cy="125" r="3.6" class="k-sand"/><circle cx="240" cy="125" r="3.6" class="k-sand"/><circle cx="196" cy="137" r="3.6" class="k-sand"/><circle cx="207" cy="137" r="3.6" class="k-ink"/><circle cx="218" cy="137" r="3.6" class="k-sand"/><circle cx="229" cy="137" r="3.6" class="k-sand"/><circle cx="240" cy="137" r="3.6" class="k-ink"/></g></svg></span><button class="sv-pause" type="button" aria-pressed="false" aria-label="Pause the animation"></button></div>
      <a class="sv-card" href="#process"><img class="palm" src="/assets/img/mark-dark.webp" alt="" width="400" height="465"><span><b>Have an app idea?</b><small>See how the first call works</small></span></a>
    </div>
  </div>
</section>

<section class="signs clip" id="signs">
  <div class="wrap">
    <div class="head rv">
      <h2>An app is worth building if</h2>
    </div>
    <ul class="sign-list">
      <li class="rv" style="--i:0"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Customers book, order or check in with you again and again.</p></li>
      <li class="rv" style="--i:1"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Your team runs a daily job on paper or in spreadsheets.</p></li>
      <li class="rv" style="--i:2"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Your website can’t do what you need, even on a phone.</p></li>
    </ul>
  </div>
</section>

<section id="included">
  <div class="wrap">
    <div class="pk incl rv">
      <div class="incl-left">
        <h2>What app development covers.</h2>
        <p>One team takes it from the first sketch to the app stores, and keeps it updated after launch.</p>
        <a class="btn btn-gold" href="#book">Book a free call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      </div>
      <ul class="mods" aria-label="What is included"><li class="on" style="--k:0"><b>Discovery</b><span>What the app must do, and what it can skip.</span></li><li class="on" style="--k:1"><b>Wireframes</b><span>Every screen sketched before design starts.</span></li><li class="on" style="--k:2"><b>Design</b><span>Screens that match your brand.</span></li><li class="on" style="--k:3"><b>iPhone and Android</b><span>One app for both kinds of phone.</span></li><li class="on" style="--k:4"><b>Web apps</b><span>For tools that run in a browser.</span></li><li class="on" style="--k:5"><b>Back end</b><span>Accounts, data and payments behind the screens.</span></li><li class="on" style="--k:6"><b>Testing</b><span>On real phones before anyone downloads it.</span></li><li class="on" style="--k:7"><b>Store submission</b><span>Listed on the App Store and Google Play.</span></li><li class="on" style="--k:8"><b>Updates</b><span>Fixes and new features after launch.</span></li></ul>
    </div>
  </div>
</section>

<section id="fit" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Is an app right for you now?</h2>
    </div>
    <div class="fit">
      <div class="fit-col yes rv"><h3>A good fit if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Customers come back often enough to keep an app on their phone.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You can describe the one job it has to do.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You have a budget for updates after launch.</span></li></ul></div>
      <div class="fit-col rv" style="--i:1"><h3>Probably not if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>A good mobile website would do the same job. We’ll tell you if so.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You want every feature in the first version.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You need it live in two weeks.</span></li></ul></div>
    </div>
  </div>
</section>

<section id="related" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>An app needs people to find it and use it.</h2>
    </div>
    <div class="rels">
      <a class="rel rv" href="/web-design-services/" style="--i:0"><span class="scene sc-web" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><rect x="50" y="30" width="172" height="138" rx="10" class="k-shade"/><rect x="50" y="26" width="172" height="138" rx="10" class="k-paper"/><rect x="50" y="26" width="172" height="20" rx="10" class="k-sand"/><rect x="50" y="36" width="172" height="10" class="k-sand"/><circle cx="61" cy="36" r="2.6" class="k-ink"/><circle cx="70" cy="36" r="2.6" class="k-ink"/><circle cx="79" cy="36" r="2.6" class="k-ink"/><rect x="92" y="31" width="96" height="10" rx="5" class="k-paper"/><g class="k-a1 k-ft"><rect x="60" y="54" width="22" height="6" rx="3" class="k-ink"/><rect x="150" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="170" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="190" y="54" width="22" height="6" rx="3" class="k-sand"/></g><g class="k-a2 k-fl"><rect x="60" y="72" width="78" height="10" rx="5" class="k-ink"/><rect x="60" y="87" width="60" height="10" rx="5" class="k-ink"/><rect x="60" y="104" width="72" height="5" rx="2.5" class="k-sand"/><rect x="60" y="114" width="50" height="5" rx="2.5" class="k-sand"/></g><g class="k-a3 k-fr"><rect x="148" y="68" width="64" height="62" rx="8" class="k-ink"/><circle cx="196" cy="84" r="8" class="k-gold-f"/><path d="M148 122l22-24 16 16 10-8 16 14v10h-64z" class="k-gold-f"/></g><g class="k-a4 k-fs"><rect x="60" y="126" width="56" height="16" rx="8" class="k-gold-f"/><text x="88" y="137.5" class="k-tiny" text-anchor="middle">Book a call</text></g><g class="k-a4 k-nomove"><rect x="60" y="150" width="152" height="6" rx="3" class="k-sand"/></g><g class="k-a5 k-fb"><rect x="196" y="82" width="58" height="100" rx="11" class="k-shade"/><rect x="196" y="78" width="58" height="100" rx="11" class="k-ink"/><rect x="201" y="86" width="48" height="84" rx="6" class="k-paper"/><rect x="206" y="92" width="24" height="5" rx="2.5" class="k-ink"/><rect x="206" y="102" width="38" height="26" rx="5" class="k-ink"/><circle cx="236" cy="110" r="4" class="k-gold-f"/><rect x="206" y="134" width="34" height="4" rx="2.0" class="k-sand"/><rect x="206" y="142" width="26" height="4" rx="2.0" class="k-sand"/><rect x="206" y="152" width="38" height="11" rx="5.5" class="k-gold-f"/></g><g class="k-a6 k-ft"><rect x="166" y="18" width="56" height="24" rx="12" class="k-shade"/><rect x="166" y="14" width="56" height="24" rx="12" class="k-ink"/><circle cx="180" cy="26" r="4.5" class="k-gold-f k-pulse"/><text x="190" y="29.6" class="k-on-ink">Live</text></g></svg></span><h3>Website design and development</h3><p>Fast, good-looking sites built to turn visitors into bookings.</p><span class="go">See web design <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/ai-automation-services/" style="--i:1"><span class="scene sc-chat" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><g class="k-a1 k-ft"><rect x="50" y="26" width="122" height="24" rx="12" class="k-shade"/><rect x="50" y="22" width="122" height="24" rx="12" class="k-paper"/><circle cx="64" cy="34" r="7" class="k-ink"/><path d="M61 31.5a5.4 5.4 0 0 0 6 5.6" class="k-ln k-ln-p k-thin"/><text x="77" y="37.4" class="k-small">Missed call 9:12 PM</text></g><g class="k-a2 k-fr"><rect x="110" y="58" width="140" height="40" rx="12" class="k-shade"/><rect x="110" y="54" width="140" height="40" rx="12" class="k-ink"/><rect x="236" y="82" width="14" height="12" class="k-ink"/><text x="122" y="71" class="k-on-ink">Sorry we missed you.</text><text x="122" y="85" class="k-on-ink">Want to book a time?</text></g><g transform="translate(104 52)"><path d="M0 -6 L1.6 -1.6 L6 0 L1.6 1.6 L0 6 L-1.6 1.6 L-6 0 L-1.6 -1.6Z" class="k-paper k-spark"/></g><g class="k-tdots"><rect x="50" y="104" width="44" height="24" rx="12" class="k-paper"/><circle cx="63" cy="116" r="3" class="k-ink k-d1"/><circle cx="72" cy="116" r="3" class="k-ink k-d2"/><circle cx="81" cy="116" r="3" class="k-ink k-d3"/></g><g class="k-a3 k-fl"><rect x="50" y="106" width="118" height="26" rx="12" class="k-shade"/><rect x="50" y="102" width="118" height="26" rx="12" class="k-paper"/><rect x="50" y="116" width="14" height="12" class="k-paper"/><text x="62" y="119">Tomorrow morning?</text></g><g class="k-a4 k-fb"><rect x="96" y="142" width="154" height="36" rx="12" class="k-shade"/><rect x="96" y="138" width="154" height="36" rx="12" class="k-paper"/><circle cx="116" cy="156" r="11" class="k-ink"/><path d="M110.5 156.5 l3.5 3.5 l7 -8" class="k-ln k-ln-g" pathLength="1"/><text x="134" y="153" class="k-big">Booked</text><text x="134" y="166" class="k-small">Tuesday, 10:00 AM</text></g></svg></span><h3>AI agents and automation</h3><p>Agents that answer calls, chats and messages, and automations that take admin off your team.</p><span class="go">See AI services <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/paid-advertising-services/" style="--i:2"><span class="scene sc-ads" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="276" cy="190" r="104" class="k-hi"/><circle cx="18" cy="6" r="60" class="k-ring"/><g class="k-a1 k-ft"><rect x="50" y="30" width="156" height="94" rx="12" class="k-shade"/><rect x="50" y="26" width="156" height="94" rx="12" class="k-paper"/><rect x="62" y="38" width="26" height="16" rx="8" class="k-ink"/><text x="75" y="50" class="k-gold-t" text-anchor="middle">Ad</text><rect x="94" y="43" width="70" height="6" rx="3" class="k-sand"/><rect x="62" y="62" width="126" height="9" rx="4.5" class="k-ink"/><rect x="62" y="79" width="132" height="6" rx="3.0" class="k-sand"/><rect x="62" y="90" width="96" height="6" rx="3.0" class="k-sand"/></g><g class="k-a1 k-ft"><rect x="62" y="100" width="74" height="14" rx="7" class="k-gold-f"/><text x="99" y="110.5" class="k-tiny" text-anchor="middle">Book now</text></g><circle cx="118" cy="107" r="9" class="k-ring2 k-tripple"/><circle cx="118" cy="107" r="9" class="k-ring2 k-tripple k-r2"/><g transform="translate(118 104)"><g class="k-cursor"><polygon points="0,0 0,17 4.6,13.2 7.6,19.8 10.4,18.6 7.4,12.2 13.2,12.2" class="k-ink k-cur"/></g></g><g class="k-a4 k-fr"><rect x="150" y="132" width="102" height="30" rx="15" class="k-shade"/><rect x="150" y="128" width="102" height="30" rx="15" class="k-ink"/><circle cx="166" cy="143" r="9" class="k-gold-f"/><path d="M162.4 140a5.6 5.6 0 0 0 6.4 6" class="k-ln k-thin"/><text x="181" y="147" class="k-on-ink">New lead</text></g><g class="k-a2 k-fl"><rect x="50" y="134" width="86" height="46" rx="10" class="k-shade"/><rect x="50" y="130" width="86" height="46" rx="10" class="k-paper"/><text x="60" y="144" class="k-small">Calls</text></g><g class="k-a2 k-grow"><rect x="60" y="163" width="10" height="7" rx="2" class="k-sand"/></g><g class="k-a3 k-grow"><rect x="75" y="158" width="10" height="12" rx="2" class="k-sand"/></g><g class="k-a4 k-grow"><rect x="90" y="153" width="10" height="17" rx="2" class="k-sand"/></g><g class="k-a5 k-grow"><rect x="105" y="146" width="10" height="24" rx="2" class="k-ink"/></g><g class="k-a5 k-fs"><rect x="120" y="150" width="6" height="6" rx="3" class="k-gold-f"/></g></svg></span><h3>Paid ads</h3><p>Google and Meta campaigns built around booked appointments and calls.</p><span class="go">See paid ads <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
    </div>
  </div>
</section>

<section class="faq" id="faq" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Questions about app development.</h2>
    </div>
    <div class="acc rv" id="acc">
      <div class="acc-item open"><h3><button class="acc-btn" aria-expanded="true" aria-controls="f1" id="q1">How much does an app cost?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f1" role="region" aria-labelledby="q1"><div class="acc-inner"><p>It depends on the number of screens and features. You get a written quote once the scope is agreed, before any build starts.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f2" id="q2">How long does it take?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f2" role="region" aria-labelledby="q2"><div class="acc-inner"><p>It depends on the scope. The timeline in your quote gives a date for each stage.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f3" id="q3">Do you build for iPhone and Android?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f3" role="region" aria-labelledby="q3"><div class="acc-inner"><p>Yes, and for the web.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f4" id="q4">Do I need an app or a better website?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f4" role="region" aria-labelledby="q4"><div class="acc-inner"><p>Often a fast mobile website does the job for less. We’ll tell you on the first call which one fits.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f5" id="q5">Do you look after the app after launch?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f5" role="region" aria-labelledby="q5"><div class="acc-inner"><p>Yes. Updates, fixes and new features can be part of your plan.</p></div></div></div>
    </div>
  </div>
</section>

<?php require KEACH_INC . '/book.php'; ?>
</main>

<?php require KEACH_INC . '/footer.php'; ?>
