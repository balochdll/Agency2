<?php
/* /ecommerce-development-services/ */
$page = [
    'title' => 'eCommerce Development Services | Keach Digital Agency, Houston',
    'description' => 'E-commerce development and store management: Shopify, WooCommerce, Etsy and eBay stores built and run day to day, with listings, product photos, promotions and email. Keach Digital Agency, Houston.',
    'path' => '/ecommerce-development-services/',
    'schema' => <<<'JSONLD'
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "Service",
"@id": "https://www.keachagency.com/ecommerce-development-services/#service",
"name": "E-commerce",
"serviceType": "E-commerce",
"description": "E-commerce development and store management: Shopify, WooCommerce, Etsy and eBay stores built and run day to day, with listings, product photos, promotions and email. Keach Digital Agency, Houston.",
"url": "https://www.keachagency.com/ecommerce-development-services/",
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
"name": "E-commerce",
"item": "https://www.keachagency.com/ecommerce-development-services/"
}
]
},
{
"@type": "FAQPage",
"mainEntity": [
{
"@type": "Question",
"name": "Which platforms do you work with?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Shopify, WooCommerce and Etsy."
}
},
{
"@type": "Question",
"name": "Can you take over a store I already have?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Yes. The audit shows what to keep and what to fix first."
}
},
{
"@type": "Question",
"name": "Do you handle product photos?",
"acceptedAnswer": {
"@type": "Answer",
"text": "We edit your photos and design the graphics. If you need new photos, we plan the shoot with you."
}
},
{
"@type": "Question",
"name": "Do you build new stores as well as manage them?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Yes. We build stores from scratch and can keep running them after launch."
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
      <nav aria-label="Breadcrumb"><ol class="bc rise" style="--n:0"><li><a href="/">Home</a></li><li><a href="/services/">Services</a></li><li aria-current="page">E-commerce</li></ol></nav>
      <h1 id="h1">E-commerce stores, built and <mark>run for you.</mark></h1>
      <p class="lede rise" style="--n:1">E-commerce development on Shopify, WooCommerce, Etsy and eBay, then the store managed day to day.</p>
      <div class="cta rise" style="--n:2">
        <a class="btn btn-ink" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <a class="tlink" href="#included">See what’s included</a>
      </div>
    </div>
    <div class="sv-stage" data-play>
      <div class="sv-scene"><span class="scene sc-shop" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="30" cy="10" r="88" class="k-hi"/><circle cx="284" cy="196" r="70" class="k-ring"/><g class="k-a1 k-fb k-p1"><rect x="50" y="28" width="60" height="84" rx="10" class="k-shade"/><rect x="50" y="24" width="60" height="84" rx="10" class="k-paper"/><rect x="56" y="30" width="48" height="44" rx="7" class="k-sand"/><rect x="64" y="40" width="20" height="26" rx="4" class="k-ink"/><path d="M68 40v-3a6 6 0 0 1 12 0v3" class="k-ln k-thin"/><rect x="56" y="82" width="40" height="6" rx="3" class="k-ink"/><rect x="56" y="93" width="24" height="6" rx="3" class="k-sand"/></g><g class="k-a1 k-fb k-p2"><rect x="120" y="28" width="60" height="84" rx="10" class="k-shade"/><rect x="120" y="24" width="60" height="84" rx="10" class="k-paper"/><rect x="126" y="30" width="48" height="44" rx="7" class="k-sand"/><circle cx="150" cy="52" r="13" class="k-ink"/><circle cx="150" cy="52" r="6" class="k-gold-f"/><rect x="126" y="82" width="40" height="6" rx="3" class="k-ink"/><rect x="126" y="93" width="24" height="6" rx="3" class="k-sand"/></g><g class="k-a1 k-fb k-p3"><rect x="190" y="28" width="60" height="84" rx="10" class="k-shade"/><rect x="190" y="24" width="60" height="84" rx="10" class="k-paper"/><rect x="196" y="30" width="48" height="44" rx="7" class="k-sand"/><path d="M206 44l8-5h12l8 5-4 7-4-2v17h-12v-17l-4 2z" class="k-ink"/><rect x="196" y="82" width="40" height="6" rx="3" class="k-ink"/><rect x="196" y="93" width="24" height="6" rx="3" class="k-sand"/></g><g class="k-a2 k-fs"><circle cx="106" cy="30" r="9" class="k-ink"/><path d="M102 30h8M106 26v8" class="k-ln k-ln-g k-thin"/></g><g class="k-a3 k-fs"><circle cx="176" cy="30" r="9" class="k-ink"/><path d="M172 30h8M176 26v8" class="k-ln k-ln-g k-thin"/></g><g class="k-a4 k-fs"><circle cx="246" cy="30" r="9" class="k-ink"/><path d="M242 30h8M246 26v8" class="k-ln k-ln-g k-thin"/></g><g class="k-a1 k-nomove"><rect x="50" y="126" width="200" height="44" rx="12" class="k-shade"/><rect x="50" y="122" width="200" height="44" rx="12" class="k-ink"/><path d="M64 136h4l4 13h14l3-9H70" class="k-ln k-ln-g k-thin"/><circle cx="74" cy="154" r="2" class="k-gold-f"/><circle cx="84" cy="154" r="2" class="k-gold-f"/><rect x="100" y="147" width="138" height="6" rx="3" class="k-track"/></g><g class="k-fill"><rect x="100" y="147" width="138" height="6" rx="3" class="k-gold-f"/></g><g class="k-a5 k-nomove"><text x="100" y="140" class="k-on-ink">Order placed</text></g><g class="k-a6 k-fs"><circle cx="232" cy="136" r="7" class="k-gold-f"/><path d="M228.6 136.4 l3.5 3.5 l7 -8" class="k-ln k-thin" pathLength="1"/></g><g class="k-a4 k-fs k-badge"><circle cx="88" cy="132" r="7" class="k-gold-f"/><text x="88" y="135.6" class="k-tiny" text-anchor="middle">3</text></g></svg></span><button class="sv-pause" type="button" aria-pressed="false" aria-label="Pause the animation"></button></div>
      <button class="sv-card" type="button" data-video="/assets/media/fabio.mp4" data-poster="/assets/img/poster-fabio.jpg" aria-label="Play Fabio’s story"><img src="/assets/img/poster-fabio.jpg" alt="" width="56" height="56"><span><b>“My experience has been very positive.”</b><small>Fabio, Umi Haiku</small></span></button>
    </div>
  </div>
</section>

<section class="signs clip" id="signs">
  <div class="wrap">
    <div class="head rv">
      <h2>It’s time to get help with your store if</h2>
    </div>
    <ul class="sign-list">
      <li class="rv" style="--i:0"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Your store is live and orders are a trickle.</p></li>
      <li class="rv" style="--i:1"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Listings have thin descriptions and phone photos.</p></li>
      <li class="rv" style="--i:2"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>You would rather make the product than manage the shop.</p></li>
    </ul>
  </div>
</section>

<section id="included">
  <div class="wrap">
    <div class="pk incl rv">
      <div class="incl-left">
        <h2>What running your store includes.</h2>
        <p>We build it, fill it and keep it selling, and you see the numbers every month.</p>
        <a class="btn btn-gold" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      </div>
      <ul class="mods" aria-label="What is included"><li class="on" style="--k:0"><b>Store setup</b><span>Shopify, WooCommerce or Etsy, built or taken over.</span></li><li class="on" style="--k:1"><b>Product listings</b><span>Titles, descriptions and tags that get found.</span></li><li class="on" style="--k:2"><b>Photos and graphics</b><span>Product images edited and designed to sell.</span></li><li class="on" style="--k:3"><b>Store design</b><span>A shop that looks like your brand.</span></li><li class="on" style="--k:4"><b>Promotions</b><span>Sales, bundles and seasonal offers planned ahead.</span></li><li class="on" style="--k:5"><b>Email and SMS</b><span>Abandoned carts recovered, past buyers brought back.</span></li><li class="on" style="--k:6"><b>Product ads</b><span>Google Shopping and Meta ads for what sells.</span></li><li class="on" style="--k:7"><b>Reviews</b><span>Collected and shown where buyers decide.</span></li><li class="on" style="--k:8"><b>Monthly report</b><span>Orders, revenue and what sold.</span></li></ul>
    </div>
  </div>
</section>

<section id="fit" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Is store management right for you?</h2>
    </div>
    <div class="fit">
      <div class="fit-col yes rv"><h3>A good fit if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You sell a product people already want.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You would rather spend your time on the product than on listings.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You can ship orders reliably when they come in.</span></li></ul></div>
      <div class="fit-col rv" style="--i:1"><h3>Probably not if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You haven’t decided what to sell yet.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You need someone to hold stock and ship it. We run the store, and you handle fulfilment.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You expect sales with nothing spent on ads or promotions.</span></li></ul></div>
    </div>
  </div>
</section>

<section class="proof" id="proof" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>An eBay store, listed for more than two years.</h2>
    </div>
    <article class="case wide feature rv">
      <button class="vid" type="button" data-video="/assets/media/brian.mp4" data-poster="/assets/img/poster-brian.jpg" aria-label="Play Brian’s video"><img src="/assets/img/poster-brian.jpg" alt="Brian" loading="lazy" width="640" height="400" style="object-position:center 30%"><span class="play"></span></button>
      <div class="info"><blockquote>“I would highly recommend using them because they’re a partner for your business.”</blockquote><p class="who"><b>Brian</b><span>Owner, The Estate Kings</span></p></div>
    </article>
  </div>
</section>

<section id="related" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Stores sell more with these behind them.</h2>
    </div>
    <div class="rels">
      <a class="rel rv" href="/paid-advertising-services/" style="--i:0"><span class="scene sc-ads" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="276" cy="190" r="104" class="k-hi"/><circle cx="18" cy="6" r="60" class="k-ring"/><g class="k-a1 k-ft"><rect x="50" y="30" width="156" height="94" rx="12" class="k-shade"/><rect x="50" y="26" width="156" height="94" rx="12" class="k-paper"/><rect x="62" y="38" width="26" height="16" rx="8" class="k-ink"/><text x="75" y="50" class="k-gold-t" text-anchor="middle">Ad</text><rect x="94" y="43" width="70" height="6" rx="3" class="k-sand"/><rect x="62" y="62" width="126" height="9" rx="4.5" class="k-ink"/><rect x="62" y="79" width="132" height="6" rx="3.0" class="k-sand"/><rect x="62" y="90" width="96" height="6" rx="3.0" class="k-sand"/></g><g class="k-a1 k-ft"><rect x="62" y="100" width="74" height="14" rx="7" class="k-gold-f"/><text x="99" y="110.5" class="k-tiny" text-anchor="middle">Book now</text></g><circle cx="118" cy="107" r="9" class="k-ring2 k-tripple"/><circle cx="118" cy="107" r="9" class="k-ring2 k-tripple k-r2"/><g transform="translate(118 104)"><g class="k-cursor"><polygon points="0,0 0,17 4.6,13.2 7.6,19.8 10.4,18.6 7.4,12.2 13.2,12.2" class="k-ink k-cur"/></g></g><g class="k-a4 k-fr"><rect x="150" y="132" width="102" height="30" rx="15" class="k-shade"/><rect x="150" y="128" width="102" height="30" rx="15" class="k-ink"/><circle cx="166" cy="143" r="9" class="k-gold-f"/><path d="M162.4 140a5.6 5.6 0 0 0 6.4 6" class="k-ln k-thin"/><text x="181" y="147" class="k-on-ink">New lead</text></g><g class="k-a2 k-fl"><rect x="50" y="134" width="86" height="46" rx="10" class="k-shade"/><rect x="50" y="130" width="86" height="46" rx="10" class="k-paper"/><text x="60" y="144" class="k-small">Calls</text></g><g class="k-a2 k-grow"><rect x="60" y="163" width="10" height="7" rx="2" class="k-sand"/></g><g class="k-a3 k-grow"><rect x="75" y="158" width="10" height="12" rx="2" class="k-sand"/></g><g class="k-a4 k-grow"><rect x="90" y="153" width="10" height="17" rx="2" class="k-sand"/></g><g class="k-a5 k-grow"><rect x="105" y="146" width="10" height="24" rx="2" class="k-ink"/></g><g class="k-a5 k-fs"><rect x="120" y="150" width="6" height="6" rx="3" class="k-gold-f"/></g></svg></span><h3>Paid ads</h3><p>Google and Meta campaigns built around booked appointments and calls.</p><span class="go">See paid ads <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/social-media-marketing/" style="--i:1"><span class="scene sc-social" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="30" cy="10" r="88" class="k-hi"/><circle cx="284" cy="196" r="70" class="k-ring"/><g transform="translate(150 110) rotate(-11)"><g class="k-a1 k-fs"><rect x="-46" y="-70" width="92" height="132" rx="12" class="k-sand"/><rect x="-36" y="-60" width="72" height="58" rx="8" class="k-shade"/></g></g><g transform="translate(150 110) rotate(11)"><g class="k-a1 k-fs"><rect x="-46" y="-70" width="92" height="132" rx="12" class="k-sand"/><rect x="-36" y="-60" width="72" height="58" rx="8" class="k-shade"/></g></g><g class="k-a2 k-fb"><rect x="96" y="26" width="108" height="156" rx="12" class="k-shade"/><rect x="96" y="22" width="108" height="156" rx="12" class="k-paper"/><rect x="104" y="30" width="92" height="76" rx="8" class="k-ink"/><circle cx="128" cy="52" r="16" class="k-hi"/><path d="M104 98l26-28 20 18 16-12 30 22v8h-92z" class="k-gold-f"/><circle cx="150" cy="68" r="15" class="k-paper"/><polygon points="145.5,60 145.5,76 158.5,68" class="k-ink"/><rect x="104" y="114" width="78" height="6" rx="3.0" class="k-sand"/><rect x="104" y="126" width="54" height="6" rx="3.0" class="k-sand"/></g><g class="k-a3 k-fs"><rect x="104" y="146" width="46" height="24" rx="12" class="k-ink"/><g transform="translate(118 158)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-gold-f k-heart"/></g><rect x="128" y="155" width="14" height="6" rx="3" class="k-track"/></g><g class="k-a3 k-fs"><circle cx="184" cy="158" r="12" class="k-sand"/><path d="M179 158h10M184 153v10" class="k-ln k-thin"/></g><g transform="translate(118 150)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-ink k-tfloat k-f1"/></g><g transform="translate(132 146)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-paper k-tfloat k-f2"/></g><g transform="translate(108 144)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-ink k-tfloat k-f3"/></g><g class="k-a5 k-fr"><rect x="176" y="18" width="76" height="26" rx="13" class="k-shade"/><rect x="176" y="14" width="76" height="26" rx="13" class="k-ink"/><circle cx="191" cy="27" r="7" class="k-gold-f"/><path d="M187.4 27.4 l3.5 3.5 l7 -8" class="k-ln k-thin" pathLength="1"/><text x="203" y="31" class="k-on-ink">Posted</text></g><g class="k-a6 k-fl"><rect x="46" y="126" width="44" height="50" rx="10" class="k-shade"/><rect x="46" y="122" width="44" height="50" rx="10" class="k-paper"/><text x="54" y="137" class="k-small">Week</text><circle cx="56" cy="148" r="4" class="k-ink"/><circle cx="68" cy="148" r="4" class="k-ink"/><circle cx="80" cy="148" r="4" class="k-ink"/><circle cx="56" cy="161" r="4" class="k-ink"/><circle cx="68" cy="161" r="4" class="k-sand"/><circle cx="80" cy="161" r="4" class="k-sand"/></g></svg></span><h3>Social media and content</h3><p>We plan, shoot, edit and post for you, so your pages look active every week.</p><span class="go">See social media <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/web-design-services/" style="--i:2"><span class="scene sc-web" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><rect x="50" y="30" width="172" height="138" rx="10" class="k-shade"/><rect x="50" y="26" width="172" height="138" rx="10" class="k-paper"/><rect x="50" y="26" width="172" height="20" rx="10" class="k-sand"/><rect x="50" y="36" width="172" height="10" class="k-sand"/><circle cx="61" cy="36" r="2.6" class="k-ink"/><circle cx="70" cy="36" r="2.6" class="k-ink"/><circle cx="79" cy="36" r="2.6" class="k-ink"/><rect x="92" y="31" width="96" height="10" rx="5" class="k-paper"/><g class="k-a1 k-ft"><rect x="60" y="54" width="22" height="6" rx="3" class="k-ink"/><rect x="150" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="170" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="190" y="54" width="22" height="6" rx="3" class="k-sand"/></g><g class="k-a2 k-fl"><rect x="60" y="72" width="78" height="10" rx="5" class="k-ink"/><rect x="60" y="87" width="60" height="10" rx="5" class="k-ink"/><rect x="60" y="104" width="72" height="5" rx="2.5" class="k-sand"/><rect x="60" y="114" width="50" height="5" rx="2.5" class="k-sand"/></g><g class="k-a3 k-fr"><rect x="148" y="68" width="64" height="62" rx="8" class="k-ink"/><circle cx="196" cy="84" r="8" class="k-gold-f"/><path d="M148 122l22-24 16 16 10-8 16 14v10h-64z" class="k-gold-f"/></g><g class="k-a4 k-fs"><rect x="60" y="126" width="56" height="16" rx="8" class="k-gold-f"/><text x="88" y="137.5" class="k-tiny" text-anchor="middle">Book a call</text></g><g class="k-a4 k-nomove"><rect x="60" y="150" width="152" height="6" rx="3" class="k-sand"/></g><g class="k-a5 k-fb"><rect x="196" y="82" width="58" height="100" rx="11" class="k-shade"/><rect x="196" y="78" width="58" height="100" rx="11" class="k-ink"/><rect x="201" y="86" width="48" height="84" rx="6" class="k-paper"/><rect x="206" y="92" width="24" height="5" rx="2.5" class="k-ink"/><rect x="206" y="102" width="38" height="26" rx="5" class="k-ink"/><circle cx="236" cy="110" r="4" class="k-gold-f"/><rect x="206" y="134" width="34" height="4" rx="2.0" class="k-sand"/><rect x="206" y="142" width="26" height="4" rx="2.0" class="k-sand"/><rect x="206" y="152" width="38" height="11" rx="5.5" class="k-gold-f"/></g><g class="k-a6 k-ft"><rect x="166" y="18" width="56" height="24" rx="12" class="k-shade"/><rect x="166" y="14" width="56" height="24" rx="12" class="k-ink"/><circle cx="180" cy="26" r="4.5" class="k-gold-f k-pulse"/><text x="190" y="29.6" class="k-on-ink">Live</text></g></svg></span><h3>Website design and development</h3><p>Fast, good-looking sites built to turn visitors into bookings.</p><span class="go">See web design <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
    </div>
  </div>
</section>

<section class="signs clip" id="packages">
  <div class="wrap">
    <div class="head rv">
      <h2>E-commerce packages.</h2>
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
      <h2>Questions about e-commerce.</h2>
    </div>
    <div class="acc rv" id="acc">
      <div class="acc-item open"><h3><button class="acc-btn" aria-expanded="true" aria-controls="f1" id="q1">Which platforms do you work with?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f1" role="region" aria-labelledby="q1"><div class="acc-inner"><p>Shopify, WooCommerce and Etsy.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f2" id="q2">Can you take over a store I already have?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f2" role="region" aria-labelledby="q2"><div class="acc-inner"><p>Yes. The audit shows what to keep and what to fix first.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f3" id="q3">Do you handle product photos?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f3" role="region" aria-labelledby="q3"><div class="acc-inner"><p>We edit your photos and design the graphics. If you need new photos, we plan the shoot with you.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f4" id="q4">Do you build new stores as well as manage them?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f4" role="region" aria-labelledby="q4"><div class="acc-inner"><p>Yes. We build stores from scratch and can keep running them after launch.</p></div></div></div>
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
