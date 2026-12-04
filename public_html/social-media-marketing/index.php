<?php
/* /social-media-marketing/ */
$page = [
    'title' => 'Social Media Marketing Services | Keach Digital Agency, Houston',
    'description' => 'Social media marketing done for you: a content plan, short video, graphics and captions, posted every week on Instagram, Facebook and TikTok. Keach Digital Agency, Houston.',
    'path' => '/social-media-marketing/',
    'schema' => <<<'JSONLD'
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "Service",
"@id": "https://www.keachagency.com/social-media-marketing/#service",
"name": "Social media and content",
"serviceType": "Social media and content",
"description": "Social media marketing done for you: a content plan, short video, graphics and captions, posted every week on Instagram, Facebook and TikTok. Keach Digital Agency, Houston.",
"url": "https://www.keachagency.com/social-media-marketing/",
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
"name": "Social media and content",
"item": "https://www.keachagency.com/social-media-marketing/"
}
]
},
{
"@type": "FAQPage",
"mainEntity": [
{
"@type": "Question",
"name": "Which platforms do you manage?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Instagram, Facebook and TikTok for most clients, and LinkedIn, Pinterest or X where your customers spend their time."
}
},
{
"@type": "Question",
"name": "Do you film the videos?",
"acceptedAnswer": {
"@type": "Answer",
"text": "We plan, edit and caption them. For filming, we work from footage you record with our guidance, or shoot on site where that is possible."
}
},
{
"@type": "Question",
"name": "How often will you post?",
"acceptedAnswer": {
"@type": "Answer",
"text": "The schedule is set in your content plan, and you approve it before anything goes out."
}
},
{
"@type": "Question",
"name": "How soon will I see results?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Your pages look active from the first month. Inquiries usually build over the first few months of steady posting."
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
      <nav aria-label="Breadcrumb"><ol class="bc rise" style="--n:0"><li><a href="/">Home</a></li><li><a href="/services/">Services</a></li><li aria-current="page">Social media and content</li></ol></nav>
      <h1 id="h1">Social media marketing, <mark>done for you.</mark></h1>
      <p class="lede rise" style="--n:1">We plan, edit and post every week, so your pages stay active while you run the business.</p>
      <div class="cta rise" style="--n:2">
        <a class="btn btn-ink" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <a class="tlink" href="#included">See what’s included</a>
      </div>
    </div>
    <div class="sv-stage" data-play>
      <div class="sv-scene"><span class="scene sc-social" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="30" cy="10" r="88" class="k-hi"/><circle cx="284" cy="196" r="70" class="k-ring"/><g transform="translate(150 110) rotate(-11)"><g class="k-a1 k-fs"><rect x="-46" y="-70" width="92" height="132" rx="12" class="k-sand"/><rect x="-36" y="-60" width="72" height="58" rx="8" class="k-shade"/></g></g><g transform="translate(150 110) rotate(11)"><g class="k-a1 k-fs"><rect x="-46" y="-70" width="92" height="132" rx="12" class="k-sand"/><rect x="-36" y="-60" width="72" height="58" rx="8" class="k-shade"/></g></g><g class="k-a2 k-fb"><rect x="96" y="26" width="108" height="156" rx="12" class="k-shade"/><rect x="96" y="22" width="108" height="156" rx="12" class="k-paper"/><rect x="104" y="30" width="92" height="76" rx="8" class="k-ink"/><circle cx="128" cy="52" r="16" class="k-hi"/><path d="M104 98l26-28 20 18 16-12 30 22v8h-92z" class="k-gold-f"/><circle cx="150" cy="68" r="15" class="k-paper"/><polygon points="145.5,60 145.5,76 158.5,68" class="k-ink"/><rect x="104" y="114" width="78" height="6" rx="3.0" class="k-sand"/><rect x="104" y="126" width="54" height="6" rx="3.0" class="k-sand"/></g><g class="k-a3 k-fs"><rect x="104" y="146" width="46" height="24" rx="12" class="k-ink"/><g transform="translate(118 158)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-gold-f k-heart"/></g><rect x="128" y="155" width="14" height="6" rx="3" class="k-track"/></g><g class="k-a3 k-fs"><circle cx="184" cy="158" r="12" class="k-sand"/><path d="M179 158h10M184 153v10" class="k-ln k-thin"/></g><g transform="translate(118 150)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-ink k-tfloat k-f1"/></g><g transform="translate(132 146)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-paper k-tfloat k-f2"/></g><g transform="translate(108 144)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-ink k-tfloat k-f3"/></g><g class="k-a5 k-fr"><rect x="176" y="18" width="76" height="26" rx="13" class="k-shade"/><rect x="176" y="14" width="76" height="26" rx="13" class="k-ink"/><circle cx="191" cy="27" r="7" class="k-gold-f"/><path d="M187.4 27.4 l3.5 3.5 l7 -8" class="k-ln k-thin" pathLength="1"/><text x="203" y="31" class="k-on-ink">Posted</text></g><g class="k-a6 k-fl"><rect x="46" y="126" width="44" height="50" rx="10" class="k-shade"/><rect x="46" y="122" width="44" height="50" rx="10" class="k-paper"/><text x="54" y="137" class="k-small">Week</text><circle cx="56" cy="148" r="4" class="k-ink"/><circle cx="68" cy="148" r="4" class="k-ink"/><circle cx="80" cy="148" r="4" class="k-ink"/><circle cx="56" cy="161" r="4" class="k-ink"/><circle cx="68" cy="161" r="4" class="k-sand"/><circle cx="80" cy="161" r="4" class="k-sand"/></g></svg></span><button class="sv-pause" type="button" aria-pressed="false" aria-label="Pause the animation"></button></div>
      <button class="sv-card" type="button" data-video="/assets/media/edward.mp4" data-poster="/assets/img/edward-wide.jpg" aria-label="Play Edward Durante’s story"><img src="/assets/img/poster-edward.jpg" alt="" width="56" height="56"><span><b>“I’m glad that I chose Keach Agency.”</b><small>Edward Durante, AllAboutTheFeds.com</small></span></button>
    </div>
  </div>
</section>

<section class="signs clip" id="signs">
  <div class="wrap">
    <div class="head rv">
      <h2>It’s time to hand over your social media if</h2>
    </div>
    <ul class="sign-list">
      <li class="rv" style="--i:0"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>Your last post went up weeks ago.</p></li>
      <li class="rv" style="--i:1"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>You post, and nobody calls, books or messages.</p></li>
      <li class="rv" style="--i:2"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>You know video works and never have time to make it.</p></li>
    </ul>
  </div>
</section>

<section id="included">
  <div class="wrap">
    <div class="pk incl rv">
      <div class="incl-left">
        <h2>What we do each month.</h2>
        <p>You approve the plan. We make the content, post it and report on what it brought in.</p>
        <a class="btn btn-gold" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      </div>
      <ul class="mods" aria-label="What is included"><li class="on" style="--k:0"><b>Content plan</b><span>A month of posts mapped to what you sell.</span></li><li class="on" style="--k:1"><b>Short video</b><span>Edited and captioned for Reels, TikTok and Shorts.</span></li><li class="on" style="--k:2"><b>Graphics and photos</b><span>Designed to match your brand.</span></li><li class="on" style="--k:3"><b>Captions</b><span>Written for you, with the right hashtags.</span></li><li class="on" style="--k:4"><b>Posting</b><span>Scheduled and published on every channel.</span></li><li class="on" style="--k:5"><b>Profile setup</b><span>Bios, links and highlights that send people to book.</span></li><li class="on" style="--k:6"><b>Replies</b><span>Comments and messages answered so nobody waits.</span></li><li class="on" style="--k:7"><b>Paid boosts</b><span>Budget put behind the posts that are working.</span></li><li class="on" style="--k:8"><b>Monthly report</b><span>Reach, messages and bookings in one place.</span></li></ul>
    </div>
  </div>
</section>

<section id="fit" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Is done-for-you social media right for you?</h2>
    </div>
    <div class="fit">
      <div class="fit-col yes rv"><h3>A good fit if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You have something worth showing: a place, a product or results.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You don’t have time to plan, film and post every week.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You care more about inquiries than follower counts.</span></li></ul></div>
      <div class="fit-col rv" style="--i:1"><h3>Probably not if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You want to go viral next week. Steady posting takes a few months to pay off.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>Nobody on your side can approve content or answer our questions.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You want followers bought overnight. We don’t do that.</span></li></ul></div>
    </div>
  </div>
</section>

<section class="proof" id="proof" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>What steady video did for one client.</h2>
    </div>
    <article class="case wide rv">
        <div class="pic"><img src="/assets/img/edward-wide.jpg" alt="Edward Durante, founder of AllAboutTheFeds.com" loading="lazy" width="640" height="362"></div>
        <div class="info"><h3>AllAboutTheFeds.com</h3>
          <dl class="story">
            <div><dt>The brief</dt><dd>Edward wanted videos online to promote his advocacy company.</dd></div>
            <div><dt>What we did</dt><dd>Produced his videos with professional backgrounds and captions, and posted them on Facebook and Instagram.</dd></div>
          </dl>
          <p class="result"><b>500,000+ views</b><span>on the first four videos, in under two weeks.</span></p>
          <button class="go watch" type="button" data-video="/assets/media/edward.mp4" data-poster="/assets/img/edward-wide.jpg">Watch Edward’s story <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button></div>
      </article>
  </div>
</section>

<section id="reviews" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>What social media clients wrote.</h2>
    </div>
    <div class="revs n2">
      <figure class="rev rv" style="--i:0"><blockquote>“The amount of detail that went into preparing the strategy and posts was impressive.”</blockquote><figcaption><p class="who"><b>Hannah Bornstein</b><span>Esthetician, Rooted In Radiance Beauty</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">Social media marketing. Clutch review, May 2026</a></figcaption></figure>
      <figure class="rev rv" style="--i:1"><blockquote>“They actually study my brand, understand my audience, and build a plan that makes sense.”</blockquote><figcaption><p class="who"><b>Antonio Jones</b><span>Founder and CEO, clothing and accessories retailer</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">Social media marketing. Clutch review, October 2025</a></figcaption></figure>
    </div>
  </div>
</section>

<section id="related" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Social media works harder alongside these.</h2>
    </div>
    <div class="rels">
      <a class="rel rv" href="/paid-advertising-services/" style="--i:0"><span class="scene sc-ads" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="276" cy="190" r="104" class="k-hi"/><circle cx="18" cy="6" r="60" class="k-ring"/><g class="k-a1 k-ft"><rect x="50" y="30" width="156" height="94" rx="12" class="k-shade"/><rect x="50" y="26" width="156" height="94" rx="12" class="k-paper"/><rect x="62" y="38" width="26" height="16" rx="8" class="k-ink"/><text x="75" y="50" class="k-gold-t" text-anchor="middle">Ad</text><rect x="94" y="43" width="70" height="6" rx="3" class="k-sand"/><rect x="62" y="62" width="126" height="9" rx="4.5" class="k-ink"/><rect x="62" y="79" width="132" height="6" rx="3.0" class="k-sand"/><rect x="62" y="90" width="96" height="6" rx="3.0" class="k-sand"/></g><g class="k-a1 k-ft"><rect x="62" y="100" width="74" height="14" rx="7" class="k-gold-f"/><text x="99" y="110.5" class="k-tiny" text-anchor="middle">Book now</text></g><circle cx="118" cy="107" r="9" class="k-ring2 k-tripple"/><circle cx="118" cy="107" r="9" class="k-ring2 k-tripple k-r2"/><g transform="translate(118 104)"><g class="k-cursor"><polygon points="0,0 0,17 4.6,13.2 7.6,19.8 10.4,18.6 7.4,12.2 13.2,12.2" class="k-ink k-cur"/></g></g><g class="k-a4 k-fr"><rect x="150" y="132" width="102" height="30" rx="15" class="k-shade"/><rect x="150" y="128" width="102" height="30" rx="15" class="k-ink"/><circle cx="166" cy="143" r="9" class="k-gold-f"/><path d="M162.4 140a5.6 5.6 0 0 0 6.4 6" class="k-ln k-thin"/><text x="181" y="147" class="k-on-ink">New lead</text></g><g class="k-a2 k-fl"><rect x="50" y="134" width="86" height="46" rx="10" class="k-shade"/><rect x="50" y="130" width="86" height="46" rx="10" class="k-paper"/><text x="60" y="144" class="k-small">Calls</text></g><g class="k-a2 k-grow"><rect x="60" y="163" width="10" height="7" rx="2" class="k-sand"/></g><g class="k-a3 k-grow"><rect x="75" y="158" width="10" height="12" rx="2" class="k-sand"/></g><g class="k-a4 k-grow"><rect x="90" y="153" width="10" height="17" rx="2" class="k-sand"/></g><g class="k-a5 k-grow"><rect x="105" y="146" width="10" height="24" rx="2" class="k-ink"/></g><g class="k-a5 k-fs"><rect x="120" y="150" width="6" height="6" rx="3" class="k-gold-f"/></g></svg></span><h3>Paid ads</h3><p>Google and Meta campaigns built around booked appointments and calls.</p><span class="go">See paid ads <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/web-design-services/" style="--i:1"><span class="scene sc-web" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><rect x="50" y="30" width="172" height="138" rx="10" class="k-shade"/><rect x="50" y="26" width="172" height="138" rx="10" class="k-paper"/><rect x="50" y="26" width="172" height="20" rx="10" class="k-sand"/><rect x="50" y="36" width="172" height="10" class="k-sand"/><circle cx="61" cy="36" r="2.6" class="k-ink"/><circle cx="70" cy="36" r="2.6" class="k-ink"/><circle cx="79" cy="36" r="2.6" class="k-ink"/><rect x="92" y="31" width="96" height="10" rx="5" class="k-paper"/><g class="k-a1 k-ft"><rect x="60" y="54" width="22" height="6" rx="3" class="k-ink"/><rect x="150" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="170" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="190" y="54" width="22" height="6" rx="3" class="k-sand"/></g><g class="k-a2 k-fl"><rect x="60" y="72" width="78" height="10" rx="5" class="k-ink"/><rect x="60" y="87" width="60" height="10" rx="5" class="k-ink"/><rect x="60" y="104" width="72" height="5" rx="2.5" class="k-sand"/><rect x="60" y="114" width="50" height="5" rx="2.5" class="k-sand"/></g><g class="k-a3 k-fr"><rect x="148" y="68" width="64" height="62" rx="8" class="k-ink"/><circle cx="196" cy="84" r="8" class="k-gold-f"/><path d="M148 122l22-24 16 16 10-8 16 14v10h-64z" class="k-gold-f"/></g><g class="k-a4 k-fs"><rect x="60" y="126" width="56" height="16" rx="8" class="k-gold-f"/><text x="88" y="137.5" class="k-tiny" text-anchor="middle">Book a call</text></g><g class="k-a4 k-nomove"><rect x="60" y="150" width="152" height="6" rx="3" class="k-sand"/></g><g class="k-a5 k-fb"><rect x="196" y="82" width="58" height="100" rx="11" class="k-shade"/><rect x="196" y="78" width="58" height="100" rx="11" class="k-ink"/><rect x="201" y="86" width="48" height="84" rx="6" class="k-paper"/><rect x="206" y="92" width="24" height="5" rx="2.5" class="k-ink"/><rect x="206" y="102" width="38" height="26" rx="5" class="k-ink"/><circle cx="236" cy="110" r="4" class="k-gold-f"/><rect x="206" y="134" width="34" height="4" rx="2.0" class="k-sand"/><rect x="206" y="142" width="26" height="4" rx="2.0" class="k-sand"/><rect x="206" y="152" width="38" height="11" rx="5.5" class="k-gold-f"/></g><g class="k-a6 k-ft"><rect x="166" y="18" width="56" height="24" rx="12" class="k-shade"/><rect x="166" y="14" width="56" height="24" rx="12" class="k-ink"/><circle cx="180" cy="26" r="4.5" class="k-gold-f k-pulse"/><text x="190" y="29.6" class="k-on-ink">Live</text></g></svg></span><h3>Website design and development</h3><p>Fast, good-looking sites built to turn visitors into bookings.</p><span class="go">See web design <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/ai-automation-services/" style="--i:2"><span class="scene sc-chat" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><g class="k-a1 k-ft"><rect x="50" y="26" width="122" height="24" rx="12" class="k-shade"/><rect x="50" y="22" width="122" height="24" rx="12" class="k-paper"/><circle cx="64" cy="34" r="7" class="k-ink"/><path d="M61 31.5a5.4 5.4 0 0 0 6 5.6" class="k-ln k-ln-p k-thin"/><text x="77" y="37.4" class="k-small">Missed call 9:12 PM</text></g><g class="k-a2 k-fr"><rect x="110" y="58" width="140" height="40" rx="12" class="k-shade"/><rect x="110" y="54" width="140" height="40" rx="12" class="k-ink"/><rect x="236" y="82" width="14" height="12" class="k-ink"/><text x="122" y="71" class="k-on-ink">Sorry we missed you.</text><text x="122" y="85" class="k-on-ink">Want to book a time?</text></g><g transform="translate(104 52)"><path d="M0 -6 L1.6 -1.6 L6 0 L1.6 1.6 L0 6 L-1.6 1.6 L-6 0 L-1.6 -1.6Z" class="k-paper k-spark"/></g><g class="k-tdots"><rect x="50" y="104" width="44" height="24" rx="12" class="k-paper"/><circle cx="63" cy="116" r="3" class="k-ink k-d1"/><circle cx="72" cy="116" r="3" class="k-ink k-d2"/><circle cx="81" cy="116" r="3" class="k-ink k-d3"/></g><g class="k-a3 k-fl"><rect x="50" y="106" width="118" height="26" rx="12" class="k-shade"/><rect x="50" y="102" width="118" height="26" rx="12" class="k-paper"/><rect x="50" y="116" width="14" height="12" class="k-paper"/><text x="62" y="119">Tomorrow morning?</text></g><g class="k-a4 k-fb"><rect x="96" y="142" width="154" height="36" rx="12" class="k-shade"/><rect x="96" y="138" width="154" height="36" rx="12" class="k-paper"/><circle cx="116" cy="156" r="11" class="k-ink"/><path d="M110.5 156.5 l3.5 3.5 l7 -8" class="k-ln k-ln-g" pathLength="1"/><text x="134" y="153" class="k-big">Booked</text><text x="134" y="166" class="k-small">Tuesday, 10:00 AM</text></g></svg></span><h3>AI agents and automation</h3><p>Agents that answer calls, chats and messages, and automations that take admin off your team.</p><span class="go">See AI services <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
    </div>
  </div>
</section>

<section class="signs clip" id="packages">
  <div class="wrap">
    <div class="head rv">
      <h2>Social media marketing packages.</h2>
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
      <h2>Questions about social media marketing.</h2>
    </div>
    <div class="acc rv" id="acc">
      <div class="acc-item open"><h3><button class="acc-btn" aria-expanded="true" aria-controls="f1" id="q1">Which platforms do you manage?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f1" role="region" aria-labelledby="q1"><div class="acc-inner"><p>Instagram, Facebook and TikTok for most clients, and LinkedIn, Pinterest or X where your customers spend their time.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f2" id="q2">Do you film the videos?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f2" role="region" aria-labelledby="q2"><div class="acc-inner"><p>We plan, edit and caption them. For filming, we work from footage you record with our guidance, or shoot on site where that is possible.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f3" id="q3">How often will you post?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f3" role="region" aria-labelledby="q3"><div class="acc-inner"><p>The schedule is set in your content plan, and you approve it before anything goes out.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f4" id="q4">How soon will I see results?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f4" role="region" aria-labelledby="q4"><div class="acc-inner"><p>Your pages look active from the first month. Inquiries usually build over the first few months of steady posting.</p></div></div></div>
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
