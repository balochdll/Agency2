<?php
/* /ai-automation-services/ */
$page = [
    'title' => 'AI Agents and Automation Services | Keach Digital Agency, Houston',
    'description' => 'AI agents that answer calls, texts and chats, book appointments and follow up, plus automation for your CRM and admin. Set up and run for you by Keach Digital Agency in Houston.',
    'path' => '/ai-automation-services/',
    'schema' => <<<'JSONLD'
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "Service",
"@id": "https://www.keachagency.com/ai-automation-services/#service",
"name": "AI agents and automation",
"serviceType": "AI agents and automation",
"description": "AI agents that answer calls, texts and chats, book appointments and follow up, plus automation for your CRM and admin. Set up and run for you by Keach Digital Agency in Houston.",
"url": "https://www.keachagency.com/ai-automation-services/",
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
"name": "AI agents and automation",
"item": "https://www.keachagency.com/ai-automation-services/"
}
]
},
{
"@type": "FAQPage",
"mainEntity": [
{
"@type": "Question",
"name": "Will an AI agent sound like a robot?",
"acceptedAnswer": {
"@type": "Answer",
"text": "You approve the wording and tone before it goes live. The agent tells people it is an assistant, sticks to the questions you've approved, and hands the conversation to your team whenever a customer asks for a person."
}
},
{
"@type": "Question",
"name": "What happens when it can't answer something?",
"acceptedAnswer": {
"@type": "Answer",
"text": "It says so, takes the customer's details and passes the conversation to your team, so nobody is left guessing."
}
},
{
"@type": "Question",
"name": "Does it work with the calendar and CRM I already use?",
"acceptedAnswer": {
"@type": "Answer",
"text": "We connect it to the tools you already have where they allow it, and set up a CRM for you if you don't have one. We check your setup on the audit call."
}
},
{
"@type": "Question",
"name": "How long does it take to set up?",
"acceptedAnswer": {
"@type": "Answer",
"text": "It depends on how many channels it covers. You get a timeline in writing before we start, with dates for our part and for what we need from you."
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
      <nav aria-label="Breadcrumb"><ol class="bc rise" style="--n:0"><li><a href="/">Home</a></li><li><a href="/services/">Services</a></li><li aria-current="page">AI agents and automation</li></ol></nav>
      <h1 id="h1">AI agents that answer <mark>every lead.</mark></h1>
      <p class="lede rise" style="--n:1">They pick up calls, reply to texts and chats, book appointments and follow up, day or night.</p>
      <div class="cta rise" style="--n:2">
        <a class="btn btn-ink" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <a class="tlink" href="#included">See what’s included</a>
      </div>
    </div>
    <div class="sv-stage" data-play>
      <div class="sv-scene"><span class="scene sc-chat" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><g class="k-a1 k-ft"><rect x="50" y="26" width="122" height="24" rx="12" class="k-shade"/><rect x="50" y="22" width="122" height="24" rx="12" class="k-paper"/><circle cx="64" cy="34" r="7" class="k-ink"/><path d="M61 31.5a5.4 5.4 0 0 0 6 5.6" class="k-ln k-ln-p k-thin"/><text x="77" y="37.4" class="k-small">Missed call 9:12 PM</text></g><g class="k-a2 k-fr"><rect x="110" y="58" width="140" height="40" rx="12" class="k-shade"/><rect x="110" y="54" width="140" height="40" rx="12" class="k-ink"/><rect x="236" y="82" width="14" height="12" class="k-ink"/><text x="122" y="71" class="k-on-ink">Sorry we missed you.</text><text x="122" y="85" class="k-on-ink">Want to book a time?</text></g><g transform="translate(104 52)"><path d="M0 -6 L1.6 -1.6 L6 0 L1.6 1.6 L0 6 L-1.6 1.6 L-6 0 L-1.6 -1.6Z" class="k-paper k-spark"/></g><g class="k-tdots"><rect x="50" y="104" width="44" height="24" rx="12" class="k-paper"/><circle cx="63" cy="116" r="3" class="k-ink k-d1"/><circle cx="72" cy="116" r="3" class="k-ink k-d2"/><circle cx="81" cy="116" r="3" class="k-ink k-d3"/></g><g class="k-a3 k-fl"><rect x="50" y="106" width="118" height="26" rx="12" class="k-shade"/><rect x="50" y="102" width="118" height="26" rx="12" class="k-paper"/><rect x="50" y="116" width="14" height="12" class="k-paper"/><text x="62" y="119">Tomorrow morning?</text></g><g class="k-a4 k-fb"><rect x="96" y="142" width="154" height="36" rx="12" class="k-shade"/><rect x="96" y="138" width="154" height="36" rx="12" class="k-paper"/><circle cx="116" cy="156" r="11" class="k-ink"/><path d="M110.5 156.5 l3.5 3.5 l7 -8" class="k-ln k-ln-g" pathLength="1"/><text x="134" y="153" class="k-big">Booked</text><text x="134" y="166" class="k-small">Tuesday, 10:00 AM</text></g></svg></span><button class="sv-pause" type="button" aria-pressed="false" aria-label="Pause the animation"></button></div>
      <a class="sv-card" href="#demo"><img class="palm" src="/assets/img/mark-dark.webp" alt="" width="400" height="465"><span><b>Watch one handle a missed call</b><small>A two-minute example</small></span></a>
    </div>
  </div>
</section>

<section class="ai clip" id="demo">
  <div class="wrap">
    <div class="head rv">
      <h2>One missed call, turned into a booking.</h2>
      <p class="lede">Scroll through an example evening. Nobody on your team touches a phone.</p>
    </div>
    <div class="pinned">
      <ol class="beats" id="beats">
        <li data-stage="0"><span class="when">7:42 PM</span><p>A new customer calls your business. Everyone has gone home.</p></li>
        <li data-stage="1"><span class="when">Seconds later</span><p>The agent texts back in your business’s voice.</p></li>
        <li data-stage="2"><span class="when">7:43 PM</span><p>It asks what your front desk would ask and offers real openings.</p></li>
        <li data-stage="3"><span class="when">7:44 PM</span><p>The appointment is on your calendar before you’ve finished dinner.</p></li>
      </ol>
      <div class="pin">
        <div class="device">
          <div class="screen">
            <div class="dhead"><img src="/assets/img/mark-light.webp" alt="" width="60" height="70"><div>Front desk agent<small>After hours</small></div></div>
            <div class="chat" id="chat" style="display:contents" aria-label="Example conversation between an AI agent and a customer">
              <span class="sys" data-at="0">Missed call, 7:42 PM</span>
              <div class="msg them" data-at="1">Hi, sorry we missed you. I’m the front desk assistant. How can I help?</div>
              <div class="msg me" data-at="2">Do you have any openings this week?</div>
              <div class="msg them" data-at="2">Yes. Thursday at 2:30 PM or Friday at 11:00 AM. Which works for you?</div>
              <div class="msg me" data-at="3">Thursday works</div>
              <div class="booked" data-at="3"><svg width="34" height="34" viewBox="0 0 34 34" aria-hidden="true"><circle cx="17" cy="17" r="17" fill="var(--ink)"/><path d="M10 17.5l4.6 4.5L24 12.5" fill="none" stroke="var(--gold)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg><div>Booked: Thursday 2:30 PM<small>On the calendar, reminder set</small></div></div>
            </div>
            <button class="replay" id="replay" type="button">Replay</button>
          </div>
        </div>
        <span class="note">Example conversation</span>
      </div>
    </div>
    
  </div>
</section>

<section id="included">
  <div class="wrap">
    <div class="pk incl rv">
      <div class="incl-left">
        <h2>What we set up and run for you.</h2>
        <p>You approve the wording and tone. We build it, connect it and keep it working.</p>
        <a class="btn btn-gold" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      </div>
      <ul class="mods" aria-label="What is included"><li class="on" style="--k:0"><b>AI receptionist</b><span>Answers calls and texts back the ones you miss.</span></li><li class="on" style="--k:1"><b>Website chat agent</b><span>Replies to visitors while they are still on your site.</span></li><li class="on" style="--k:2"><b>Lead qualifying</b><span>Asks the questions your front desk would ask.</span></li><li class="on" style="--k:3"><b>Appointment booking</b><span>Offers real openings and books onto your calendar.</span></li><li class="on" style="--k:4"><b>Follow-up</b><span>Chases no-shows and wakes up old leads.</span></li><li class="on" style="--k:5"><b>Review requests</b><span>Asks happy customers for a review at the right moment.</span></li><li class="on" style="--k:6"><b>CRM setup</b><span>One place for every lead, call and message.</span></li><li class="on" style="--k:7"><b>Workflow automation</b><span>Connects your forms, calendar and invoices.</span></li><li class="on" style="--k:8"><b>Human handover</b><span>Passes the conversation to your team when asked.</span></li></ul>
    </div>
  </div>
</section>

<section id="fit" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Is an AI agent right for your business?</h2>
    </div>
    <div class="fit">
      <div class="fit-col yes rv"><h3>A good fit if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>You miss calls after hours or while you’re with customers.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Leads reach you on several channels, and some wait hours for a reply.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M3.5 9.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Your team repeats the same answers, reminders and data entry every day.</span></li></ul></div>
      <div class="fit-col rv" style="--i:1"><h3>Probably not if</h3><ul><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>Every inquiry needs a specialist from the first word.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You get a handful of leads a month and already answer them all quickly.</span></li><li><svg width="22" height="22" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path class="draw" pathLength="1" d="M4 4l10 10M14 4L4 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>You want it to pretend to be a person. Ours tells people it is an assistant.</span></li></ul></div>
    </div>
  </div>
</section>

<section id="related" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>AI agents work best with a steady flow of leads.</h2>
    </div>
    <div class="rels">
      <a class="rel rv" href="/organic-seo-services/" style="--i:0"><span class="scene sc-seo" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="150" cy="-40" r="120" class="k-hi"/><circle cx="300" cy="210" r="60" class="k-ring"/><rect x="50" y="24" width="200" height="28" rx="14" class="k-shade"/><rect x="50" y="20" width="200" height="28" rx="14" class="k-paper"/><circle cx="66" cy="34" r="5.5" class="k-ln k-thin"/><path d="M70 38l4.5 4.5" class="k-ln k-thin"/><g class="k-a1 k-nomove"><text x="82" y="38.5">near me</text></g><rect x="122" y="26" width="2" height="16" rx="1" class="k-ink k-caret"/><text x="58" y="77" class="k-rank" text-anchor="middle">1</text><text x="58" y="109" class="k-rank" text-anchor="middle">2</text><text x="58" y="141" class="k-rank" text-anchor="middle">3</text><g class="k-o1"><rect x="74" y="92" width="176" height="26" rx="8" class="k-paper"/><rect x="84" y="102" width="84" height="6" rx="3" class="k-sand"/><rect x="174" y="102" width="40" height="6" rx="3" class="k-sand"/></g><g class="k-o2"><rect x="74" y="124" width="176" height="26" rx="8" class="k-paper"/><rect x="84" y="134" width="64" height="6" rx="3" class="k-sand"/><rect x="154" y="134" width="52" height="6" rx="3" class="k-sand"/></g><g class="k-you"><rect x="74" y="64" width="176" height="26" rx="8" class="k-shade"/><rect x="74" y="60" width="176" height="26" rx="8" class="k-ink"/><text x="86" y="77" class="k-on-ink">Your business</text><g transform="translate(232 73)"><polygon points="0,-7 2,-2.2 7.2,-2.2 3,1 4.6,6 0,3 -4.6,6 -3,1 -7.2,-2.2 -2,-2.2" class="k-gold-f k-star"/></g></g><g class="k-a5 k-fl"><rect x="50" y="160" width="96" height="26" rx="13" class="k-shade"/><rect x="50" y="156" width="96" height="26" rx="13" class="k-paper"/><g transform="translate(66 177)"><path d="M0 0C-4 -7 -11 -11 -11 -18A11 11 0 1 1 11 -18C11 -11 4 -7 0 0Z" class="k-ink" transform="scale(.6)"/></g><circle cx="66" cy="166.2" r="2.2" class="k-paper"/><text x="79" y="172.4" class="k-small">Map pack</text></g><g class="k-a6 k-fr"><rect x="154" y="160" width="96" height="26" rx="13" class="k-shade"/><rect x="154" y="156" width="96" height="26" rx="13" class="k-ink"/><g transform="translate(169 169)"><path d="M0 -6 L1.6 -1.6 L6 0 L1.6 1.6 L0 6 L-1.6 1.6 L-6 0 L-1.6 -1.6Z" class="k-gold-f k-spark"/></g><text x="180" y="172.4" class="k-small k-on-ink">AI answers</text></g></svg></span><h3>Local SEO and AI search</h3><p>Show up in the map pack, in Google results and in AI answers about your area.</p><span class="go">See SEO <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/paid-advertising-services/" style="--i:1"><span class="scene sc-ads" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="276" cy="190" r="104" class="k-hi"/><circle cx="18" cy="6" r="60" class="k-ring"/><g class="k-a1 k-ft"><rect x="50" y="30" width="156" height="94" rx="12" class="k-shade"/><rect x="50" y="26" width="156" height="94" rx="12" class="k-paper"/><rect x="62" y="38" width="26" height="16" rx="8" class="k-ink"/><text x="75" y="50" class="k-gold-t" text-anchor="middle">Ad</text><rect x="94" y="43" width="70" height="6" rx="3" class="k-sand"/><rect x="62" y="62" width="126" height="9" rx="4.5" class="k-ink"/><rect x="62" y="79" width="132" height="6" rx="3.0" class="k-sand"/><rect x="62" y="90" width="96" height="6" rx="3.0" class="k-sand"/></g><g class="k-a1 k-ft"><rect x="62" y="100" width="74" height="14" rx="7" class="k-gold-f"/><text x="99" y="110.5" class="k-tiny" text-anchor="middle">Book now</text></g><circle cx="118" cy="107" r="9" class="k-ring2 k-tripple"/><circle cx="118" cy="107" r="9" class="k-ring2 k-tripple k-r2"/><g transform="translate(118 104)"><g class="k-cursor"><polygon points="0,0 0,17 4.6,13.2 7.6,19.8 10.4,18.6 7.4,12.2 13.2,12.2" class="k-ink k-cur"/></g></g><g class="k-a4 k-fr"><rect x="150" y="132" width="102" height="30" rx="15" class="k-shade"/><rect x="150" y="128" width="102" height="30" rx="15" class="k-ink"/><circle cx="166" cy="143" r="9" class="k-gold-f"/><path d="M162.4 140a5.6 5.6 0 0 0 6.4 6" class="k-ln k-thin"/><text x="181" y="147" class="k-on-ink">New lead</text></g><g class="k-a2 k-fl"><rect x="50" y="134" width="86" height="46" rx="10" class="k-shade"/><rect x="50" y="130" width="86" height="46" rx="10" class="k-paper"/><text x="60" y="144" class="k-small">Calls</text></g><g class="k-a2 k-grow"><rect x="60" y="163" width="10" height="7" rx="2" class="k-sand"/></g><g class="k-a3 k-grow"><rect x="75" y="158" width="10" height="12" rx="2" class="k-sand"/></g><g class="k-a4 k-grow"><rect x="90" y="153" width="10" height="17" rx="2" class="k-sand"/></g><g class="k-a5 k-grow"><rect x="105" y="146" width="10" height="24" rx="2" class="k-ink"/></g><g class="k-a5 k-fs"><rect x="120" y="150" width="6" height="6" rx="3" class="k-gold-f"/></g></svg></span><h3>Paid ads</h3><p>Google and Meta campaigns built around booked appointments and calls.</p><span class="go">See paid ads <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="/web-design-services/" style="--i:2"><span class="scene sc-web" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><rect x="50" y="30" width="172" height="138" rx="10" class="k-shade"/><rect x="50" y="26" width="172" height="138" rx="10" class="k-paper"/><rect x="50" y="26" width="172" height="20" rx="10" class="k-sand"/><rect x="50" y="36" width="172" height="10" class="k-sand"/><circle cx="61" cy="36" r="2.6" class="k-ink"/><circle cx="70" cy="36" r="2.6" class="k-ink"/><circle cx="79" cy="36" r="2.6" class="k-ink"/><rect x="92" y="31" width="96" height="10" rx="5" class="k-paper"/><g class="k-a1 k-ft"><rect x="60" y="54" width="22" height="6" rx="3" class="k-ink"/><rect x="150" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="170" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="190" y="54" width="22" height="6" rx="3" class="k-sand"/></g><g class="k-a2 k-fl"><rect x="60" y="72" width="78" height="10" rx="5" class="k-ink"/><rect x="60" y="87" width="60" height="10" rx="5" class="k-ink"/><rect x="60" y="104" width="72" height="5" rx="2.5" class="k-sand"/><rect x="60" y="114" width="50" height="5" rx="2.5" class="k-sand"/></g><g class="k-a3 k-fr"><rect x="148" y="68" width="64" height="62" rx="8" class="k-ink"/><circle cx="196" cy="84" r="8" class="k-gold-f"/><path d="M148 122l22-24 16 16 10-8 16 14v10h-64z" class="k-gold-f"/></g><g class="k-a4 k-fs"><rect x="60" y="126" width="56" height="16" rx="8" class="k-gold-f"/><text x="88" y="137.5" class="k-tiny" text-anchor="middle">Book a call</text></g><g class="k-a4 k-nomove"><rect x="60" y="150" width="152" height="6" rx="3" class="k-sand"/></g><g class="k-a5 k-fb"><rect x="196" y="82" width="58" height="100" rx="11" class="k-shade"/><rect x="196" y="78" width="58" height="100" rx="11" class="k-ink"/><rect x="201" y="86" width="48" height="84" rx="6" class="k-paper"/><rect x="206" y="92" width="24" height="5" rx="2.5" class="k-ink"/><rect x="206" y="102" width="38" height="26" rx="5" class="k-ink"/><circle cx="236" cy="110" r="4" class="k-gold-f"/><rect x="206" y="134" width="34" height="4" rx="2.0" class="k-sand"/><rect x="206" y="142" width="26" height="4" rx="2.0" class="k-sand"/><rect x="206" y="152" width="38" height="11" rx="5.5" class="k-gold-f"/></g><g class="k-a6 k-ft"><rect x="166" y="18" width="56" height="24" rx="12" class="k-shade"/><rect x="166" y="14" width="56" height="24" rx="12" class="k-ink"/><circle cx="180" cy="26" r="4.5" class="k-gold-f k-pulse"/><text x="190" y="29.6" class="k-on-ink">Live</text></g></svg></span><h3>Website design and development</h3><p>Fast, good-looking sites built to turn visitors into bookings.</p><span class="go">See web design <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
    </div>
  </div>
</section>

<section class="faq" id="faq" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Questions about AI agents.</h2>
    </div>
    <div class="acc rv" id="acc">
      <div class="acc-item open"><h3><button class="acc-btn" aria-expanded="true" aria-controls="f1" id="q1">Will an AI agent sound like a robot?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f1" role="region" aria-labelledby="q1"><div class="acc-inner"><p>You approve the wording and tone before it goes live. The agent tells people it is an assistant, sticks to the questions you’ve approved, and hands the conversation to your team whenever a customer asks for a person.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f2" id="q2">What happens when it can’t answer something?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f2" role="region" aria-labelledby="q2"><div class="acc-inner"><p>It says so, takes the customer’s details and passes the conversation to your team, so nobody is left guessing.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f3" id="q3">Does it work with the calendar and CRM I already use?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f3" role="region" aria-labelledby="q3"><div class="acc-inner"><p>We connect it to the tools you already have where they allow it, and set up a CRM for you if you don’t have one. We check your setup on the audit call.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f4" id="q4">How long does it take to set up?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f4" role="region" aria-labelledby="q4"><div class="acc-inner"><p>It depends on how many channels it covers. You get a timeline in writing before we start, with dates for our part and for what we need from you.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f5" id="q5">How much does it cost?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f5" role="region" aria-labelledby="q5"><div class="acc-inner"><p>It depends on the scope. You get a written quote after the audit call, before you commit to anything.</p></div></div></div>
    </div>
  </div>
</section>

<?php require KEACH_INC . '/book.php'; ?>
</main>

<?php require KEACH_INC . '/footer.php'; ?>
