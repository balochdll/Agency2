<?php
/* /free-growth-audit/ */
$page = [
    'title' => 'Free Growth Audit | Keach Digital Agency',
    'description' => 'A free audit of your SEO, social media, website and business profiles from Keach Digital Agency in Houston: a 30-minute call, then a written report.',
    'path' => '/free-growth-audit/',
    'body_class' => 'lp',
    'schema' => <<<'JSONLD'
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "CollectionPage",
"@id": "https://www.keachagency.com/free-growth-audit/#page",
"name": "Free Growth Audit | Keach Digital Agency",
"url": "https://www.keachagency.com/free-growth-audit/",
"isPartOf": {
"@id": "https://www.keachagency.com/#website"
},
"about": {
"@id": "https://www.keachagency.com/#organization"
}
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
"name": "Free Growth Audit",
"item": "https://www.keachagency.com/free-growth-audit/"
}
]
},
{
"@type": "FAQPage",
"mainEntity": [
{
"@type": "Question",
"name": "Is the audit really free?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Yes. There is no charge and no obligation, and you keep the written report whether or not you hire us."
}
},
{
"@type": "Question",
"name": "What happens on the call?",
"acceptedAnswer": {
"@type": "Answer",
"text": "We walk you through what we found in your SEO, social media, website and business profiles. The written report follows after the call."
}
},
{
"@type": "Question",
"name": "Do I need to prepare anything?",
"acceptedAnswer": {
"@type": "Answer",
"text": "No. Your business name and website are enough for us to do the audit before we talk."
}
},
{
"@type": "Question",
"name": "Will you try to sell me something?",
"acceptedAnswer": {
"@type": "Answer",
"text": "We'll tell you what we would fix. If you want us to do it, you get a written quote. If you don't, the audit is still yours."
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
<section class="book lp-hero hero" id="book">
  <div class="wrap">
    <div>
      <h1 id="h1">Get your free <mark>Growth Audit.</mark></h1>
      <p class="lede rise" style="--n:1">A 30-minute call, then a written report: a full audit of your SEO, social media, website and business profiles.</p>
      <ul class="gets rise" style="--n:2"><li>A 30-minute call, at a time you choose</li><li>A written report afterwards, covering your SEO, social media, website and business profiles</li><li>Yours to keep, whether or not you hire us</li></ul>
      <p class="callus rise" style="--n:3">Prefer to talk now? Call <a href="tel:+18888396228"><b>+1 (888) 839-6228</b></a></p>
    </div>
    <?php $lead_class = 'rise'; $lead_style = '--n:2'; require KEACH_INC . '/lead-form.php'; ?>
  </div>
</section>

<section id="covers">
  <div class="wrap">
    <div class="head rv">
      <h2>What we check before the call.</h2>
    </div>
    <div class="covers">
      <div class="audit rv" aria-label="Sample of the Growth Audit report">
        <div class="audit-head"><img src="/assets/img/mark-light.webp" alt="" width="60" height="70"><b>Growth Audit</b><span>Sample report</span></div>
        <div class="audit-row"><b>SEO</b><span class="pill warn">Needs work</span><p>Search rankings, visibility in AI answers</p></div>
        <div class="audit-row"><b>Social media</b><span class="pill good">Strong</span><p>Profile setup, posting activity, engagement</p></div>
        <div class="audit-row"><b>Website</b><span class="pill warn">Needs work</span><p>Speed and mobile, how easy it is to book, tracking</p></div>
        <div class="audit-row"><b>Business profiles</b><span class="pill good">Strong</span><p>Google Business Profile and other listings, reviews</p></div>
        <div class="audit-fix"><b>Then your full written report</b><i></i><i></i><i></i></div>
      </div>
      <ul class="cover-list"><li class="rv" style="--i:0"><h3>SEO</h3><p>Where you rank for what you sell, and whether AI answers mention you.</p></li><li class="rv" style="--i:1"><h3>Social media</h3><p>How your profiles are set up, how often you post and what gets a response.</p></li><li class="rv" style="--i:2"><h3>Website</h3><p>How fast it loads, how it works on a phone and how easy it is for a visitor to book or call.</p></li><li class="rv" style="--i:3"><h3>Business profiles</h3><p>The state of your Google Business Profile and other listings, and your reviews.</p></li></ul>
    </div>
  </div>
</section>

<section id="process" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>How the audit works.</h2>
    </div>
    <div class="journey" id="journey">
      <svg class="jpath" viewBox="0 0 1200 96" aria-hidden="true">
        <path class="jp-bg" d="M0 60 C80 60 120 20 200 20 C300 20 420 76 600 76 C780 76 900 20 1000 20 C1080 20 1140 60 1200 60"/>
        <path class="jp-fg" id="jp" d="M0 60 C80 60 120 20 200 20 C300 20 420 76 600 76 C780 76 900 20 1000 20 C1080 20 1140 60 1200 60"/>
        <circle class="jnode" cx="200" cy="20" r="7"/><circle class="jnode" cx="600" cy="76" r="7"/><circle class="jnode" cx="1000" cy="20" r="7"/>
        <circle class="jdot" id="jdot" cx="0" cy="60" r="10"/>
      </svg>
      <ol class="jsteps">
        <li class="jstep">
          <svg class="mini" viewBox="0 0 160 96" aria-hidden="true"><g class="chk"><rect x="12" y="10" width="20" height="20" rx="5"/><path pathLength="1" d="M16 20l5 5 8-9"/><line x1="44" y1="20" x2="148" y2="20"/></g><g class="chk"><rect x="12" y="38" width="20" height="20" rx="5"/><path pathLength="1" d="M16 48l5 5 8-9"/><line x1="44" y1="48" x2="124" y2="48"/></g><g class="chk"><rect x="12" y="66" width="20" height="20" rx="5"/><path pathLength="1" d="M16 76l5 5 8-9"/><line x1="44" y1="76" x2="136" y2="76"/></g></svg>
          <span class="n">1</span><h3>Book a time</h3><p>Tell us your business name and website, then pick a slot on our calendar.</p></li>
        <li class="jstep">
          <svg class="mini" viewBox="0 0 160 96" aria-hidden="true"><rect class="sheet" x="36" y="4" width="88" height="88" rx="8"/><line class="ln" x1="50" y1="24" x2="110" y2="24"/><line class="ln" x1="50" y1="40" x2="98" y2="40"/><line class="ln" x1="50" y1="56" x2="106" y2="56"/><rect class="tagr" x="84" y="66" width="56" height="22" rx="6"/></svg>
          <span class="n">2</span><h3>We do the audit</h3><p>Before the call we go through your SEO, social media, website and business profiles.</p></li>
        <li class="jstep">
          <svg class="mini" viewBox="0 0 160 96" aria-hidden="true"><path class="axis" d="M14 8V86H150"/><path class="trend" pathLength="1" d="M22 74 L52 62 L78 68 L108 38 L140 16"/><circle class="tip" cx="140" cy="16" r="7"/></svg>
          <span class="n">3</span><h3>We walk you through it</h3><p>In 30 minutes you see what we found. The written report follows after the call.</p></li>
      </ol>
    </div>
  </div>
</section>

<section id="stories" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>What clients say about working with us.</h2>
    </div>
    <div class="rows three">
        <article class="row rv" style="--i:0">
          <button class="vid" data-video="/assets/media/edward.mp4" data-poster="/assets/img/edward-wide.jpg" aria-label="Play Edward Durante’s video, 1 minute 40 seconds"><img src="/assets/img/poster-edward.jpg" alt="Edward Durante" loading="lazy" width="420" height="560"><span class="play"></span></button>
          <div class="txt"><blockquote>“The first four videos that went up on Facebook and Instagram have garnered more than 500,000 views in less than two weeks.”</blockquote>
            <p class="who"><b>Edward Durante</b><span>Founder, AllAboutTheFeds.com</span></p></div>
        </article>
        <article class="row rv" style="--i:1">
          <button class="vid" data-video="/assets/media/jocelyn.mp4" data-poster="/assets/img/poster-jocelyn.jpg" aria-label="Play Jocelyn’s video, 46 seconds"><img src="/assets/img/poster-jocelyn.jpg" alt="Jocelyn" loading="lazy" width="420" height="560"><span class="play"></span></button>
          <div class="txt"><blockquote>“I’ve been seeing better results, engagement, stronger visibility, and more qualified leads.”</blockquote>
            <p class="who"><b>Jocelyn</b><span>Owner and founder, Vasquez Enterprises. Social media, content and ads.</span></p></div>
        </article>
        <article class="row rv" style="--i:2">
          <button class="vid" data-video="/assets/media/brian.mp4" data-poster="/assets/img/poster-brian.jpg" aria-label="Play Brian’s video, 1 minute 15 seconds"><img src="/assets/img/poster-brian.jpg" alt="Brian" loading="lazy" width="420" height="560"><span class="play"></span></button>
          <div class="txt"><blockquote>“I would highly recommend using them because they’re a partner for your business.”</blockquote>
            <p class="who"><b>Brian</b><span>Owner, The Estate Kings. eBay listings.</span></p></div>
        </article>
        <article class="row rv" style="--i:3">
          <button class="vid" data-video="/assets/media/ruth.mp4" data-poster="/assets/img/face-ruth.jpg" aria-label="Play Ruth Oluwole’s video, 50 seconds"><img src="/assets/img/face-ruth.jpg" alt="Ruth Oluwole" loading="lazy" width="420" height="560"><span class="play"></span></button>
          <div class="txt"><blockquote>“I told them I needed a website done and they told me to say no more. In about a week, my website came to life.”</blockquote>
            <p class="who"><b>Ruth Oluwole</b><span>Founder, Starry Psychiatry &amp; Wellness</span></p></div>
        </article>
        <article class="row rv" style="--i:4">
          <button class="vid" data-video="/assets/media/beryl.mp4" data-poster="/assets/img/face-beryl.jpg" aria-label="Play Beryl’s video, 51 seconds"><img src="/assets/img/face-beryl.jpg" alt="Beryl" loading="lazy" width="420" height="560"><span class="play"></span></button>
          <div class="txt"><blockquote>“What stood out most for me was their communication. Everything was seamless, and my website is absolutely beautiful.”</blockquote>
            <p class="who"><b>Beryl</b><span>Owner, Luxe Radiance Beauty and Wellness Med Spa</span></p></div>
        </article>
        <article class="row rv" style="--i:5">
          <button class="vid" data-video="/assets/media/fabio.mp4" data-poster="/assets/img/poster-fabio.jpg" aria-label="Play Fabio’s video, 46 seconds"><img src="/assets/img/poster-fabio.jpg" alt="Fabio, founder of Umi Haiku" loading="lazy" width="420" height="560"><span class="play"></span></button>
          <div class="txt"><blockquote>“Aman is professional, responsive and always willing to listen to my ideas and make adjustments based on my feedback.”</blockquote>
            <p class="who"><b>Fabio</b><span>Founder, Umi Haiku. Etsy shop, brand and social.</span></p></div>
        </article>
        <article class="row rv" style="--i:6">
          <button class="vid" data-video="/assets/media/leshana.mp4" data-poster="/assets/img/poster-leshana.jpg" aria-label="Play LeShana Johnson’s video, 40 seconds"><img src="/assets/img/poster-leshana.jpg" alt="LeShana Johnson" loading="lazy" width="420" height="560"><span class="play"></span></button>
          <div class="txt"><blockquote>“They are very timely in communication, definitely great in execution with the direction that I give them, and also always open to any adjustments.”</blockquote>
            <p class="who"><b>LeShana Johnson</b><span>Owner, Be Bold and Courageous. Coaching.</span></p></div>
        </article>
        <article class="row rv" style="--i:7">
          <button class="vid" data-video="/assets/media/neal.mp4" data-poster="/assets/img/poster-neal.jpg" aria-label="Play Neal Schneider’s video, 32 seconds"><img src="/assets/img/poster-neal.jpg" alt="Neal Schneider" loading="lazy" width="420" height="560"><span class="play"></span></button>
          <div class="txt"><blockquote>“They are a professional company with professional results.”</blockquote>
            <p class="who"><b>Neal Schneider</b><span>Author of “Because I Believe Life’s Everlasting”. Illustrations, editing and publishing.</span></p></div>
        </article>
      </div>
  </div>
</section>

<section style="padding-block:0 clamp(72px,9vw,128px)"><div class="wrap">
    <div class="pledge rv" style="margin-top:0">
      <div class="pledge-head"><img src="/assets/img/mark-dark.webp" alt="" width="400" height="465" loading="lazy"><h3>What we guarantee</h3></div>
      <ul class="pledges">
        <li><b>No long contract</b><span>Cancel with 30 days’ notice.</span></li>
        <li><b>An honest audit</b><span>If your audit doesn’t show at least three fixes worth making, we’ll tell you so.</span></li>
        <li><b>A timeline in writing</b><span>Dates for our part and for what we need from you. If anything on our side slips, you hear it from us first.</span></li>
      </ul>
    </div>
</div></section>

<section class="faq" id="faq" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Questions about the audit.</h2>
    </div>
    <div class="acc rv" id="acc">
      <div class="acc-item open"><h3><button class="acc-btn" aria-expanded="true" aria-controls="f1" id="q1">Is the audit really free?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f1" role="region" aria-labelledby="q1"><div class="acc-inner"><p>Yes. There is no charge and no obligation, and you keep the written report whether or not you hire us.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f2" id="q2">What happens on the call?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f2" role="region" aria-labelledby="q2"><div class="acc-inner"><p>We walk you through what we found in your SEO, social media, website and business profiles. The written report follows after the call.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f3" id="q3">Do I need to prepare anything?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f3" role="region" aria-labelledby="q3"><div class="acc-inner"><p>No. Your business name and website are enough for us to do the audit before we talk.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f4" id="q4">Will you try to sell me something?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f4" role="region" aria-labelledby="q4"><div class="acc-inner"><p>We’ll tell you what we would fix. If you want us to do it, you get a written quote. If you don’t, the audit is still yours.</p></div></div></div>
    </div>
  </div>
</section>

<section style="padding-top:0"><div class="wrap" style="text-align:center">
  <a class="btn btn-ink rv" href="#book">Book my free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
</div></section>
</main>

<?php require KEACH_INC . '/footer.php'; ?>
