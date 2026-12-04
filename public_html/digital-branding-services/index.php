<?php
/* /digital-branding-services/ */
$page = [
    'title' => 'Digital Branding Services | Branding Agency in Houston | Keach Digital Agency',
    'description' => 'Digital branding services from a Houston branding agency: logo, colors, typography, brand voice and guidelines, applied to your website, social profiles and ads.',
    'path' => '/digital-branding-services/',
    'schema' => <<<'JSONLD'
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "Service",
"@id": "https://www.keachagency.com/digital-branding-services/#service",
"name": "Branding",
"serviceType": "Branding",
"description": "Digital branding services from a Houston branding agency: logo, colors, typography, brand voice and guidelines, applied to your website, social profiles and ads.",
"url": "https://www.keachagency.com/digital-branding-services/",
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
"name": "Branding",
"item": "https://www.keachagency.com/digital-branding-services/"
}
]
},
{
"@type": "FAQPage",
"mainEntity": [
{
"@type": "Question",
"name": "What do I get at the end?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Logo files in the formats you'll need, your colors and fonts, and a guidelines document."
}
},
{
"@type": "Question",
"name": "How many logo options will I see?",
"acceptedAnswer": {
"@type": "Answer",
"text": "That is set in your quote, along with the number of rounds of changes."
}
},
{
"@type": "Question",
"name": "Can you refresh a brand without starting again?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Yes. Often the best move is to tidy up what you have and use it consistently."
}
},
{
"@type": "Question",
"name": "Do you design packaging and signs?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Yes. We prepare the files and can work with your printer."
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
      <nav aria-label="Breadcrumb"><ol class="bc rise" style="--n:0"><li><a href="/">Home</a></li><li><a href="/services/">Services</a></li><li aria-current="page">Branding</li></ol></nav>
      <h1 id="h1">Digital branding that looks the same <mark>everywhere.</mark></h1>
      <p class="lede rise" style="--n:1">Logo, colors, typography and voice, then applied to your website, social profiles and ads.</p>
      <div class="cta rise" style="--n:2">
        <a class="btn btn-ink" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <a class="tlink" href="#included">See what’s included</a>
      </div>
    </div>
    <div class="sv-stage" data-play>
      <div class="sv-scene"><span class="scene sc-brand" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="30" cy="10" r="88" class="k-hi"/><circle cx="284" cy="196" r="70" class="k-ring"/><g class="k-a1 k-fs"><rect x="50" y="30" width="84" height="84" rx="16" class="k-shade"/><rect x="50" y="26" width="84" height="84" rx="16" class="k-ink"/><circle cx="92" cy="68" r="22" class="k-ln k-ln-g k-draw2" pathLength="1"/><circle cx="92" cy="68" r="9" class="k-gold-f"/><path d="M92 46v-8M92 98v-8" class="k-ln k-ln-g k-thin"/></g><g class="k-a2 k-fr"><rect x="144" y="30" width="106" height="52" rx="12" class="k-shade"/><rect x="144" y="26" width="106" height="52" rx="12" class="k-paper"/><text x="156" y="62" class="k-display">Aa</text><rect x="204" y="42" width="34" height="6" rx="3" class="k-ink"/><rect x="204" y="54" width="34" height="5" rx="2.5" class="k-sand"/><rect x="204" y="64" width="22" height="5" rx="2.5" class="k-sand"/></g><g class="k-a3 k-fs"><circle cx="158" cy="100" r="13" class="k-shade" transform="translate(0 3)"/><circle cx="158" cy="100" r="13" class="k-ink"/></g><g class="k-a3 k-fs k-s2"><circle cx="190" cy="100" r="13" class="k-shade" transform="translate(0 3)"/><circle cx="190" cy="100" r="13" class="k-paper"/></g><g class="k-a4 k-fs"><circle cx="222" cy="100" r="13" class="k-shade" transform="translate(0 3)"/><circle cx="222" cy="100" r="13" class="k-sand"/></g><g class="k-a4 k-fs k-s2"><circle cx="250" cy="100" r="9" class="k-hi"/><circle cx="250" cy="100" r="9" class="k-ln k-hair"/></g><g class="k-a5 k-fb"><rect x="50" y="130" width="118" height="48" rx="10" class="k-shade"/><rect x="50" y="126" width="118" height="48" rx="10" class="k-paper"/><circle cx="70" cy="150" r="10" class="k-ink"/><circle cx="70" cy="150" r="4" class="k-gold-f"/><rect x="88" y="140" width="52" height="7" rx="3.5" class="k-ink"/><rect x="88" y="153" width="66" height="5" rx="2.5" class="k-sand"/><rect x="88" y="163" width="40" height="5" rx="2.5" class="k-sand"/></g><g class="k-a6 k-fs"><circle cx="214" cy="152" r="26" class="k-shade" transform="translate(0 4)"/><circle cx="214" cy="152" r="26" class="k-ink"/><circle cx="214" cy="152" r="12" class="k-ln k-ln-g"/><circle cx="214" cy="152" r="5" class="k-gold-f"/></g></svg></span><button class="sv-pause" type="button" aria-pressed="false" aria-label="Pause the animation"></button></div>
      <a class="sv-card" href="#book"><img class="palm" src="/assets/img/mark-dark.webp" alt="" width="400" height="465"><span><b>Not sure where you stand?</b><small>Get your free Growth Audit</small></span></a>
    </div>
  </div>
</section>

<section class="signs clip" id="signs">
  <div class="wrap">
    <div class="head rv">
      <h2>It’s time to work on your brand if</h2>
    </div>
    <ul class="sign-list">
      <li class="rv" style="--i:0"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Your logo looks different on your website, your sign and your Instagram.</p></li>
      <li class="rv" style="--i:1"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>You’ve outgrown the logo you made yourself.</p></li>
      <li class="rv" style="--i:2"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>People can’t tell you apart from the business down the road.</p></li>
    </ul>
  </div>
</section>

<section id="included">
  <div class="wrap">
    <div class="pk incl rv">
      <div class="incl-left">
        <h2>What branding with us covers.</h2>
        <p>We work out what sets you apart, design the pieces and put them to use.</p>
        <a class="btn btn-gold" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      </div>
      <ul class="mods" aria-label="What is included"><li class="on" style="--k:0"><b>Brand discovery</b><span>Who you serve and what sets you apart.</span></li><li class="on" style="--k:1"><b>Logo</b><span>A main mark and the versions you’ll need.</span></li><li class="on" style="--k:2"><b>Colors</b><span>A palette that works on screen and in print.</span></li><li class="on" style="--k:3"><b>Typography</b><span>Fonts for headings and text.</span></li><li class="on" style="--k:4"><b>Brand voice</b><span>How you sound in posts, ads and emails.</span></li><li class="on" style="--k:5"><b>Guidelines</b><span>One document your team and suppliers can follow.</span></li><li class="on" style="--k:6"><b>Social kit</b><span>Profile images, covers and post templates.</span></li><li class="on" style="--k:7"><b>Print files</b><span>Business cards, signs and packaging.</span></li><li class="on" style="--k:8"><b>Rollout</b><span>Applied to your website, profiles and ads.</span></li></ul>
    </div>
  </div>
</section>

<section id="fit" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Is branding right for you now?</h2>
    </div>
    <div class="fit">
      <div class="fit-col yes rv"><h3>A good fit if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You’re launching, or the business has changed since the last logo.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Your brand looks different from one place to the next.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You’re about to invest in a website or ads and want them to look right.</span></li></ul></div>
      <div class="fit-col rv" style="--i:1"><h3>Probably not if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You need leads this month. A new logo won’t bring them on its own.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>Your brand already works and is used consistently.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You want a logo by tomorrow.</span></li></ul></div>
    </div>
  </div>
</section>

<section class="proof" id="proof" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>An Etsy shop, a brand and its social media.</h2>
    </div>
    <article class="case wide feature rv">
      <button class="vid" type="button" data-video="/assets/media/fabio.mp4" data-poster="/assets/img/poster-fabio.jpg" aria-label="Play Fabio’s video"><img src="/assets/img/poster-fabio.jpg" alt="Fabio" loading="lazy" width="640" height="400" style="object-position:center 85%"><span class="play"></span></button>
      <div class="info"><blockquote>“Aman is professional, responsive and always willing to listen to my ideas and make adjustments based on my feedback.”</blockquote><p class="who"><b>Fabio</b><span>Founder, Umi Haiku. Etsy shop, brand and social media.</span></p></div>
    </article>
  </div>
</section>

<section id="related" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>A brand needs somewhere to live.</h2>
    </div>
    <div class="rels">
      <a class="rel rv" href="/web-design-services/" style="--i:0"><span class="scene sc-web" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><rect x="50" y="30" width="172" height="138" rx="10" class="k-shade"/><rect x="50" y="26" width="172" height="138" rx="10" class="k-paper"/><rect x="50" y="26" width="172" height="20" rx="10" class="k-sand"/><rect x="50" y="36" width="172" height="10" class="k-sand"/><circle cx="61" cy="36" r="2.6" class="k-ink"/><circle cx="70" cy="36" r="2.6" class="k-ink"/><circle cx="79" cy="36" r="2.6" class="k-ink"/><rect x="92" y="31" width="96" height="10" rx="5" class="k-paper"/><g class="k-a1 k-ft"><rect x="60" y="54" width="22" height="6" rx="3" class="k-ink"/><rect x="150" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="170" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="190" y="54" width="22" height="6" rx="3" class="k-sand"/></g><g class="k-a2 k-fl"><rect x="60" y="72" width="78" height="10" rx="5" class="k-ink"/><rect x="60" y="87" width="60" height="10" rx="5" class="k-ink"/><rect x="60" y="104" width="72" height="5" rx="2.5" class="k-sand"/><rect x="60" y="114" width="50" height="5" rx="2.5" class="k-sand"/></g><g class="k-a3 k-fr"><rect x="148" y="68" width="64" height="62" rx="8" class="k-ink"/><circle cx="196" cy="84" r="8" class="k-gold-f"/><path d="M148 122l22-24 16 16 10-8 16 14v10h-64z" class="k-gold-f"/></g><g class="k-a4 k-fs"><rect x="60" y="126" width="56" height="16" rx="8" class="k-gold-f"/><text x="88" y="137.5" class="k-tiny" text-anchor="middle">Book a call</text></g><g class="k-a4 k-nomove"><rect x="60" y="150" width="152" height="6" rx="3" class="k-sand"/></g><g class="k-a5 k-fb"><rect x="196" y="82" width="58" height="100" rx="11" class="k-shade"/><rect x="196" y="78" width="58" height="100" rx="11" class="k-ink"/><rect x="201" y="86" width="48" height="84" rx="6" class="k-paper"/><rect x="206" y="92" width="24" height="5" rx="2.5" class="k-ink"/><rect x="206" y="102" width="38" height="26" rx="5" class="k-ink"/><circle cx="236" cy="110" r="4" class="k-gold-f"/><rect x="206" y="134" width="34" height="4" rx="2.0" class="k-sand"/><rect x="206" y="142" width="26" height="4" rx="2.0" class="k-sand"/><rect x="206" y="152" width="38" height="11" rx="5.5" class="k-gold-f"/></g><g class="k-a6 k-ft"><rect x="166" y="18" width="56" height="24" rx="12" class="k-shade"/><rect x="166" y="14" width="56" height="24" rx="12" class="k-ink"/><circle cx="180" cy="26" r="4.5" class="k-gold-f k-pulse"/><text x="190" y="29.6" class="k-on-ink">Live</text></g></svg></span><h3>Website design and development</h3><p>Fast, good-looking sites built to turn visitors into bookings.</p><span class="go">See web design <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/social-media-marketing/" style="--i:1"><span class="scene sc-social" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="30" cy="10" r="88" class="k-hi"/><circle cx="284" cy="196" r="70" class="k-ring"/><g transform="translate(150 110) rotate(-11)"><g class="k-a1 k-fs"><rect x="-46" y="-70" width="92" height="132" rx="12" class="k-sand"/><rect x="-36" y="-60" width="72" height="58" rx="8" class="k-shade"/></g></g><g transform="translate(150 110) rotate(11)"><g class="k-a1 k-fs"><rect x="-46" y="-70" width="92" height="132" rx="12" class="k-sand"/><rect x="-36" y="-60" width="72" height="58" rx="8" class="k-shade"/></g></g><g class="k-a2 k-fb"><rect x="96" y="26" width="108" height="156" rx="12" class="k-shade"/><rect x="96" y="22" width="108" height="156" rx="12" class="k-paper"/><rect x="104" y="30" width="92" height="76" rx="8" class="k-ink"/><circle cx="128" cy="52" r="16" class="k-hi"/><path d="M104 98l26-28 20 18 16-12 30 22v8h-92z" class="k-gold-f"/><circle cx="150" cy="68" r="15" class="k-paper"/><polygon points="145.5,60 145.5,76 158.5,68" class="k-ink"/><rect x="104" y="114" width="78" height="6" rx="3.0" class="k-sand"/><rect x="104" y="126" width="54" height="6" rx="3.0" class="k-sand"/></g><g class="k-a3 k-fs"><rect x="104" y="146" width="46" height="24" rx="12" class="k-ink"/><g transform="translate(118 158)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-gold-f k-heart"/></g><rect x="128" y="155" width="14" height="6" rx="3" class="k-track"/></g><g class="k-a3 k-fs"><circle cx="184" cy="158" r="12" class="k-sand"/><path d="M179 158h10M184 153v10" class="k-ln k-thin"/></g><g transform="translate(118 150)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-ink k-tfloat k-f1"/></g><g transform="translate(132 146)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-paper k-tfloat k-f2"/></g><g transform="translate(108 144)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-ink k-tfloat k-f3"/></g><g class="k-a5 k-fr"><rect x="176" y="18" width="76" height="26" rx="13" class="k-shade"/><rect x="176" y="14" width="76" height="26" rx="13" class="k-ink"/><circle cx="191" cy="27" r="7" class="k-gold-f"/><path d="M187.4 27.4 l3.5 3.5 l7 -8" class="k-ln k-thin" pathLength="1"/><text x="203" y="31" class="k-on-ink">Posted</text></g><g class="k-a6 k-fl"><rect x="46" y="126" width="44" height="50" rx="10" class="k-shade"/><rect x="46" y="122" width="44" height="50" rx="10" class="k-paper"/><text x="54" y="137" class="k-small">Week</text><circle cx="56" cy="148" r="4" class="k-ink"/><circle cx="68" cy="148" r="4" class="k-ink"/><circle cx="80" cy="148" r="4" class="k-ink"/><circle cx="56" cy="161" r="4" class="k-ink"/><circle cx="68" cy="161" r="4" class="k-sand"/><circle cx="80" cy="161" r="4" class="k-sand"/></g></svg></span><h3>Social media and content</h3><p>We plan, shoot, edit and post for you, so your pages look active every week.</p><span class="go">See social media <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/content-marketing-services/" style="--i:2"><span class="scene sc-content" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="150" cy="-40" r="120" class="k-hi"/><circle cx="300" cy="210" r="60" class="k-ring"/><g transform="translate(128 104) rotate(-7)"><g class="k-a1 k-fs"><rect x="-52" y="-76" width="104" height="148" rx="10" class="k-sand"/></g></g><rect x="76" y="26" width="112" height="152" rx="10" class="k-shade"/><rect x="76" y="22" width="112" height="152" rx="10" class="k-paper"/><g class="k-a1 k-wr"><rect x="88" y="36" width="70" height="9" rx="4.5" class="k-ink"/><rect x="88" y="50" width="44" height="9" rx="4.5" class="k-ink"/></g><g class="k-a2 k-wr"><rect x="88" y="70" width="88" height="5" rx="2.5" class="k-sand"/></g><g class="k-a2 k-wr k-s2"><rect x="88" y="80" width="80" height="5" rx="2.5" class="k-sand"/></g><g class="k-a2 k-wr k-s3"><rect x="88" y="90" width="86" height="5" rx="2.5" class="k-sand"/></g><g class="k-a3 k-fs"><rect x="88" y="104" width="88" height="36" rx="7" class="k-ink"/><circle cx="104" cy="118" r="6" class="k-gold-f"/><path d="M88 136l24-18 18 10 14-8 32 16v4h-88z" class="k-gold-f"/></g><g class="k-a4 k-wr"><rect x="88" y="148" width="84" height="5" rx="2.5" class="k-sand"/></g><g class="k-a4 k-wr k-s2"><rect x="88" y="158" width="52" height="5" rx="2.5" class="k-sand"/></g><rect x="144" y="155" width="2" height="11" rx="1" class="k-ink k-caret"/><g class="k-a5 k-fr"><rect x="168" y="34" width="86" height="26" rx="13" class="k-shade"/><rect x="168" y="30" width="86" height="26" rx="13" class="k-ink"/><circle cx="183" cy="43" r="7" class="k-gold-f"/><path d="M179.4 43.4 l3.5 3.5 l7 -8" class="k-ln k-thin" pathLength="1"/><text x="195" y="47" class="k-on-ink">Published</text></g><g class="k-a6 k-fr"><rect x="176" y="116" width="78" height="56" rx="10" class="k-shade"/><rect x="176" y="112" width="78" height="56" rx="10" class="k-paper"/><text x="186" y="127" class="k-small">Readers</text><path d="M186 158l14-8 12 4 12-14 18-6" class="k-ln k-thin k-draw6" pathLength="1"/><circle cx="242" cy="134" r="3.6" class="k-ink"/></g><g class="k-a1 k-fl"><rect x="46" y="64" width="44" height="24" rx="12" class="k-shade"/><rect x="46" y="60" width="44" height="24" rx="12" class="k-paper"/><g transform="translate(60 72)"><path d="M0 -6 L1.6 -1.6 L6 0 L1.6 1.6 L0 6 L-1.6 1.6 L-6 0 L-1.6 -1.6Z" class="k-ink k-spark"/></g><text x="70" y="76" class="k-small">Idea</text></g></svg></span><h3>Content marketing</h3><p>Articles, pages and videos that answer what your customers search for.</p><span class="go">See content marketing <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
    </div>
  </div>
</section>

<section class="signs clip" id="packages">
  <div class="wrap">
    <div class="head rv">
      <h2>Branding packages.</h2>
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
      <h2>Questions about branding.</h2>
    </div>
    <div class="acc rv" id="acc">
      <div class="acc-item open"><h3><button class="acc-btn" aria-expanded="true" aria-controls="f1" id="q1">What do I get at the end?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f1" role="region" aria-labelledby="q1"><div class="acc-inner"><p>Logo files in the formats you’ll need, your colors and fonts, and a guidelines document.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f2" id="q2">How many logo options will I see?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f2" role="region" aria-labelledby="q2"><div class="acc-inner"><p>That is set in your quote, along with the number of rounds of changes.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f3" id="q3">Can you refresh a brand without starting again?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f3" role="region" aria-labelledby="q3"><div class="acc-inner"><p>Yes. Often the best move is to tidy up what you have and use it consistently.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f4" id="q4">Do you design packaging and signs?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f4" role="region" aria-labelledby="q4"><div class="acc-inner"><p>Yes. We prepare the files and can work with your printer.</p></div></div></div>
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
