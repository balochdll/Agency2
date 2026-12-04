<?php
/* /content-marketing-services/ */
$page = [
    'title' => 'Content Marketing Services | Keach Digital Agency, Houston',
    'description' => 'Content marketing services: a plan built on what your customers search for, then articles, website copy, video scripts and email content written and published for you. Keach Digital Agency, Houston.',
    'path' => '/content-marketing-services/',
    'schema' => <<<'JSONLD'
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "Service",
"@id": "https://www.keachagency.com/content-marketing-services/#service",
"name": "Content marketing",
"serviceType": "Content marketing",
"description": "Content marketing services: a plan built on what your customers search for, then articles, website copy, video scripts and email content written and published for you. Keach Digital Agency, Houston.",
"url": "https://www.keachagency.com/content-marketing-services/",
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
"name": "Content marketing",
"item": "https://www.keachagency.com/content-marketing-services/"
}
]
},
{
"@type": "FAQPage",
"mainEntity": [
{
"@type": "Question",
"name": "Who writes the content?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Our writers, working from a brief you approve. You see each piece before it is published."
}
},
{
"@type": "Question",
"name": "How often should we publish?",
"acceptedAnswer": {
"@type": "Answer",
"text": "It depends on your market. The plan sets a pace that can be kept up month after month."
}
},
{
"@type": "Question",
"name": "How long until content brings traffic?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Search traffic usually takes three to six months to build. Social and email content can bring visits straight away."
}
},
{
"@type": "Question",
"name": "Can you rewrite the pages I already have?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Yes. The audit shows which pages to rewrite, which to merge and which to leave alone."
}
},
{
"@type": "Question",
"name": "How much does it cost?",
"acceptedAnswer": {
"@type": "Answer",
"text": "It depends on the scope. You get a written quote after the audit call, before you commit to anything."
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
      <nav aria-label="Breadcrumb"><ol class="bc rise" style="--n:0"><li><a href="/">Home</a></li><li><a href="/services/">Services</a></li><li aria-current="page">Content marketing</li></ol></nav>
      <h1 id="h1">Content marketing that answers <mark>what customers ask.</mark></h1>
      <p class="lede rise" style="--n:1">We plan, write and publish the articles, pages and videos your customers are searching for.</p>
      <div class="cta rise" style="--n:2">
        <a class="btn btn-ink" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <a class="tlink" href="#included">See what’s included</a>
      </div>
    </div>
    <div class="sv-stage" data-play>
      <div class="sv-scene"><span class="scene sc-content" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="150" cy="-40" r="120" class="k-hi"/><circle cx="300" cy="210" r="60" class="k-ring"/><g transform="translate(128 104) rotate(-7)"><g class="k-a1 k-fs"><rect x="-52" y="-76" width="104" height="148" rx="10" class="k-sand"/></g></g><rect x="76" y="26" width="112" height="152" rx="10" class="k-shade"/><rect x="76" y="22" width="112" height="152" rx="10" class="k-paper"/><g class="k-a1 k-wr"><rect x="88" y="36" width="70" height="9" rx="4.5" class="k-ink"/><rect x="88" y="50" width="44" height="9" rx="4.5" class="k-ink"/></g><g class="k-a2 k-wr"><rect x="88" y="70" width="88" height="5" rx="2.5" class="k-sand"/></g><g class="k-a2 k-wr k-s2"><rect x="88" y="80" width="80" height="5" rx="2.5" class="k-sand"/></g><g class="k-a2 k-wr k-s3"><rect x="88" y="90" width="86" height="5" rx="2.5" class="k-sand"/></g><g class="k-a3 k-fs"><rect x="88" y="104" width="88" height="36" rx="7" class="k-ink"/><circle cx="104" cy="118" r="6" class="k-gold-f"/><path d="M88 136l24-18 18 10 14-8 32 16v4h-88z" class="k-gold-f"/></g><g class="k-a4 k-wr"><rect x="88" y="148" width="84" height="5" rx="2.5" class="k-sand"/></g><g class="k-a4 k-wr k-s2"><rect x="88" y="158" width="52" height="5" rx="2.5" class="k-sand"/></g><rect x="144" y="155" width="2" height="11" rx="1" class="k-ink k-caret"/><g class="k-a5 k-fr"><rect x="168" y="34" width="86" height="26" rx="13" class="k-shade"/><rect x="168" y="30" width="86" height="26" rx="13" class="k-ink"/><circle cx="183" cy="43" r="7" class="k-gold-f"/><path d="M179.4 43.4 l3.5 3.5 l7 -8" class="k-ln k-thin" pathLength="1"/><text x="195" y="47" class="k-on-ink">Published</text></g><g class="k-a6 k-fr"><rect x="176" y="116" width="78" height="56" rx="10" class="k-shade"/><rect x="176" y="112" width="78" height="56" rx="10" class="k-paper"/><text x="186" y="127" class="k-small">Readers</text><path d="M186 158l14-8 12 4 12-14 18-6" class="k-ln k-thin k-draw6" pathLength="1"/><circle cx="242" cy="134" r="3.6" class="k-ink"/></g><g class="k-a1 k-fl"><rect x="46" y="64" width="44" height="24" rx="12" class="k-shade"/><rect x="46" y="60" width="44" height="24" rx="12" class="k-paper"/><g transform="translate(60 72)"><path d="M0 -6 L1.6 -1.6 L6 0 L1.6 1.6 L0 6 L-1.6 1.6 L-6 0 L-1.6 -1.6Z" class="k-ink k-spark"/></g><text x="70" y="76" class="k-small">Idea</text></g></svg></span><button class="sv-pause" type="button" aria-pressed="false" aria-label="Pause the animation"></button></div>
      <a class="sv-card" href="#book"><img class="palm" src="/assets/img/mark-dark.webp" alt="" width="400" height="465"><span><b>Not sure where you stand?</b><small>Get your free Growth Audit</small></span></a>
    </div>
  </div>
</section>

<section class="signs clip" id="signs">
  <div class="wrap">
    <div class="head rv">
      <h2>It’s time for content marketing if</h2>
    </div>
    <ul class="sign-list">
      <li class="rv" style="--i:0"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Your blog hasn’t had a new post in months.</p></li>
      <li class="rv" style="--i:1"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Customers ask the same questions on every call.</p></li>
      <li class="rv" style="--i:2"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>A competitor’s article shows up when people search your topic.</p></li>
    </ul>
  </div>
</section>

<section id="included">
  <div class="wrap">
    <div class="pk incl rv">
      <div class="incl-left">
        <h2>What content marketing with us covers.</h2>
        <p>We start from what people search for, then write, publish and measure it.</p>
        <a class="btn btn-gold" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      </div>
      <ul class="mods" aria-label="What is included"><li class="on" style="--k:0"><b>Topic research</b><span>What your customers type into Google.</span></li><li class="on" style="--k:1"><b>Content plan</b><span>A calendar you approve each month.</span></li><li class="on" style="--k:2"><b>Blog articles</b><span>Written to rank and to be read.</span></li><li class="on" style="--k:3"><b>Website copy</b><span>Service and landing pages that explain and sell.</span></li><li class="on" style="--k:4"><b>Video scripts</b><span>Short scripts for Reels, TikTok and YouTube.</span></li><li class="on" style="--k:5"><b>Email content</b><span>Newsletters built from the same ideas.</span></li><li class="on" style="--k:6"><b>Editing</b><span>Checked for facts, tone and spelling.</span></li><li class="on" style="--k:7"><b>Publishing</b><span>Uploaded, formatted and linked for you.</span></li><li class="on" style="--k:8"><b>Monthly report</b><span>Which pieces brought visitors and leads.</span></li></ul>
    </div>
  </div>
</section>

<section id="fit" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Is content marketing right for you now?</h2>
    </div>
    <div class="fit">
      <div class="fit-col yes rv"><h3>A good fit if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Customers research before they buy from you.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You can give it a few months to build.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Someone on your side can answer our questions about the business.</span></li></ul></div>
      <div class="fit-col rv" style="--i:1"><h3>Probably not if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You need leads this month. Start with ads.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You want as many posts as possible, whatever the quality.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>Your website can’t be updated.</span></li></ul></div>
    </div>
  </div>
</section>

<section id="related" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Content goes further with these.</h2>
    </div>
    <div class="rels">
      <a class="rel rv" href="/organic-seo-services/" style="--i:0"><span class="scene sc-seo" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="150" cy="-40" r="120" class="k-hi"/><circle cx="300" cy="210" r="60" class="k-ring"/><rect x="50" y="24" width="200" height="28" rx="14" class="k-shade"/><rect x="50" y="20" width="200" height="28" rx="14" class="k-paper"/><circle cx="66" cy="34" r="5.5" class="k-ln k-thin"/><path d="M70 38l4.5 4.5" class="k-ln k-thin"/><g class="k-a1 k-nomove"><text x="82" y="38.5">near me</text></g><rect x="122" y="26" width="2" height="16" rx="1" class="k-ink k-caret"/><text x="58" y="77" class="k-rank" text-anchor="middle">1</text><text x="58" y="109" class="k-rank" text-anchor="middle">2</text><text x="58" y="141" class="k-rank" text-anchor="middle">3</text><g class="k-o1"><rect x="74" y="92" width="176" height="26" rx="8" class="k-paper"/><rect x="84" y="102" width="84" height="6" rx="3" class="k-sand"/><rect x="174" y="102" width="40" height="6" rx="3" class="k-sand"/></g><g class="k-o2"><rect x="74" y="124" width="176" height="26" rx="8" class="k-paper"/><rect x="84" y="134" width="64" height="6" rx="3" class="k-sand"/><rect x="154" y="134" width="52" height="6" rx="3" class="k-sand"/></g><g class="k-you"><rect x="74" y="64" width="176" height="26" rx="8" class="k-shade"/><rect x="74" y="60" width="176" height="26" rx="8" class="k-ink"/><text x="86" y="77" class="k-on-ink">Your business</text><g transform="translate(232 73)"><polygon points="0,-7 2,-2.2 7.2,-2.2 3,1 4.6,6 0,3 -4.6,6 -3,1 -7.2,-2.2 -2,-2.2" class="k-gold-f k-star"/></g></g><g class="k-a5 k-fl"><rect x="50" y="160" width="96" height="26" rx="13" class="k-shade"/><rect x="50" y="156" width="96" height="26" rx="13" class="k-paper"/><g transform="translate(66 177)"><path d="M0 0C-4 -7 -11 -11 -11 -18A11 11 0 1 1 11 -18C11 -11 4 -7 0 0Z" class="k-ink" transform="scale(.6)"/></g><circle cx="66" cy="166.2" r="2.2" class="k-paper"/><text x="79" y="172.4" class="k-small">Map pack</text></g><g class="k-a6 k-fr"><rect x="154" y="160" width="96" height="26" rx="13" class="k-shade"/><rect x="154" y="156" width="96" height="26" rx="13" class="k-ink"/><g transform="translate(169 169)"><path d="M0 -6 L1.6 -1.6 L6 0 L1.6 1.6 L0 6 L-1.6 1.6 L-6 0 L-1.6 -1.6Z" class="k-gold-f k-spark"/></g><text x="180" y="172.4" class="k-small k-on-ink">AI answers</text></g></svg></span><h3>Local SEO and AI search</h3><p>Show up in the map pack, in Google results and in AI answers about your area.</p><span class="go">See SEO <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/social-media-marketing/" style="--i:1"><span class="scene sc-social" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="30" cy="10" r="88" class="k-hi"/><circle cx="284" cy="196" r="70" class="k-ring"/><g transform="translate(150 110) rotate(-11)"><g class="k-a1 k-fs"><rect x="-46" y="-70" width="92" height="132" rx="12" class="k-sand"/><rect x="-36" y="-60" width="72" height="58" rx="8" class="k-shade"/></g></g><g transform="translate(150 110) rotate(11)"><g class="k-a1 k-fs"><rect x="-46" y="-70" width="92" height="132" rx="12" class="k-sand"/><rect x="-36" y="-60" width="72" height="58" rx="8" class="k-shade"/></g></g><g class="k-a2 k-fb"><rect x="96" y="26" width="108" height="156" rx="12" class="k-shade"/><rect x="96" y="22" width="108" height="156" rx="12" class="k-paper"/><rect x="104" y="30" width="92" height="76" rx="8" class="k-ink"/><circle cx="128" cy="52" r="16" class="k-hi"/><path d="M104 98l26-28 20 18 16-12 30 22v8h-92z" class="k-gold-f"/><circle cx="150" cy="68" r="15" class="k-paper"/><polygon points="145.5,60 145.5,76 158.5,68" class="k-ink"/><rect x="104" y="114" width="78" height="6" rx="3.0" class="k-sand"/><rect x="104" y="126" width="54" height="6" rx="3.0" class="k-sand"/></g><g class="k-a3 k-fs"><rect x="104" y="146" width="46" height="24" rx="12" class="k-ink"/><g transform="translate(118 158)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-gold-f k-heart"/></g><rect x="128" y="155" width="14" height="6" rx="3" class="k-track"/></g><g class="k-a3 k-fs"><circle cx="184" cy="158" r="12" class="k-sand"/><path d="M179 158h10M184 153v10" class="k-ln k-thin"/></g><g transform="translate(118 150)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-ink k-tfloat k-f1"/></g><g transform="translate(132 146)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-paper k-tfloat k-f2"/></g><g transform="translate(108 144)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-ink k-tfloat k-f3"/></g><g class="k-a5 k-fr"><rect x="176" y="18" width="76" height="26" rx="13" class="k-shade"/><rect x="176" y="14" width="76" height="26" rx="13" class="k-ink"/><circle cx="191" cy="27" r="7" class="k-gold-f"/><path d="M187.4 27.4 l3.5 3.5 l7 -8" class="k-ln k-thin" pathLength="1"/><text x="203" y="31" class="k-on-ink">Posted</text></g><g class="k-a6 k-fl"><rect x="46" y="126" width="44" height="50" rx="10" class="k-shade"/><rect x="46" y="122" width="44" height="50" rx="10" class="k-paper"/><text x="54" y="137" class="k-small">Week</text><circle cx="56" cy="148" r="4" class="k-ink"/><circle cx="68" cy="148" r="4" class="k-ink"/><circle cx="80" cy="148" r="4" class="k-ink"/><circle cx="56" cy="161" r="4" class="k-ink"/><circle cx="68" cy="161" r="4" class="k-sand"/><circle cx="80" cy="161" r="4" class="k-sand"/></g></svg></span><h3>Social media and content</h3><p>We plan, shoot, edit and post for you, so your pages look active every week.</p><span class="go">See social media <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/targeted-email-marketing-services/" style="--i:2"><span class="scene sc-mail" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><g class="k-letter"><rect x="98" y="30" width="104" height="110" rx="9" class="k-shade"/><rect x="98" y="26" width="104" height="110" rx="9" class="k-paper"/><rect x="110" y="38" width="50" height="8" rx="4" class="k-ink"/><rect x="110" y="53" width="80" height="5" rx="2.5" class="k-sand"/><rect x="110" y="63" width="70" height="5" rx="2.5" class="k-sand"/><rect x="110" y="74" width="46" height="14" rx="7" class="k-gold-f"/><text x="133" y="84.2" class="k-tiny" text-anchor="middle">Open</text></g><rect x="78" y="98" width="144" height="84" rx="10" class="k-shade"/><rect x="78" y="94" width="144" height="84" rx="10" class="k-sand"/><path d="M78 104l72 48 72-48v64a10 10 0 0 1-10 10H88a10 10 0 0 1-10-10z" class="k-paper"/><path d="M80 174l52-40M220 174l-52-40" class="k-ln k-hair"/><g class="k-a3 k-fs k-badge"><circle cx="222" cy="96" r="12" class="k-ink"/><text x="222" y="100.4" class="k-gold-t" text-anchor="middle">1</text></g><g class="k-a4 k-fl"><rect x="46" y="38" width="62" height="26" rx="13" class="k-shade"/><rect x="46" y="34" width="62" height="26" rx="13" class="k-ink"/><polygon points="57,49 72,41 66,54 63.4,49.4" class="k-gold-f"/><text x="78" y="51" class="k-on-ink">Sent</text></g><g class="k-a5 k-fr"><rect x="196" y="38" width="58" height="48" rx="10" class="k-shade"/><rect x="196" y="34" width="58" height="48" rx="10" class="k-paper"/><text x="204" y="48" class="k-small">Opened</text><circle cx="210" cy="64" r="7" class="k-ink"/><circle cx="224" cy="64" r="7" class="k-sand"/><circle cx="238" cy="64" r="7" class="k-ink"/><path d="M206.6 64.4 l3.5 3.5 l7 -8" class="k-ln k-ln-g k-hair" pathLength="1"/><path d="M234.6 64.4 l3.5 3.5 l7 -8" class="k-ln k-ln-g k-hair" pathLength="1"/></g><g class="k-a6 k-fl"><rect x="46" y="146" width="70" height="30" rx="15" class="k-shade"/><rect x="46" y="142" width="70" height="30" rx="15" class="k-paper"/><circle cx="61" cy="157" r="8" class="k-ink"/><path d="M57.4 157.4l3 3 5-6" class="k-ln k-ln-g k-hair"/><text x="74" y="161" class="k-small">Rebooked</text></g></svg></span><h3>Email marketing</h3><p>Newsletters, offers and automatic follow-ups for the people who already know you.</p><span class="go">See email marketing <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
    </div>
  </div>
</section>

<section class="faq" id="faq" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Questions about content marketing.</h2>
    </div>
    <div class="acc rv" id="acc">
      <div class="acc-item open"><h3><button class="acc-btn" aria-expanded="true" aria-controls="f1" id="q1">Who writes the content?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f1" role="region" aria-labelledby="q1"><div class="acc-inner"><p>Our writers, working from a brief you approve. You see each piece before it is published.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f2" id="q2">How often should we publish?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f2" role="region" aria-labelledby="q2"><div class="acc-inner"><p>It depends on your market. The plan sets a pace that can be kept up month after month.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f3" id="q3">How long until content brings traffic?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f3" role="region" aria-labelledby="q3"><div class="acc-inner"><p>Search traffic usually takes three to six months to build. Social and email content can bring visits straight away.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f4" id="q4">Can you rewrite the pages I already have?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f4" role="region" aria-labelledby="q4"><div class="acc-inner"><p>Yes. The audit shows which pages to rewrite, which to merge and which to leave alone.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f5" id="q5">How much does it cost?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f5" role="region" aria-labelledby="q5"><div class="acc-inner"><p>It depends on the scope. You get a written quote after the audit call, before you commit to anything.</p></div></div></div>
    </div>
  </div>
</section>

<?php require KEACH_INC . '/book.php'; ?>
</main>

<?php require KEACH_INC . '/footer.php'; ?>
