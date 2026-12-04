<?php
/* /about-us/ */
$page = [
    'title' => 'About Keach Digital Agency | Houston Digital Marketing Agency',
    'description' => 'Keach Digital Agency is a Houston digital marketing agency founded in 2024. Meet the team, read verified client reviews and see how we work.',
    'path' => '/about-us/',
    'preload' => '/assets/img/face-ruth.jpg',
    'schema' => <<<'JSONLD'
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "AboutPage",
"@id": "https://www.keachagency.com/about-us/#page",
"name": "About Keach Digital Agency | Houston Digital Marketing Agency",
"url": "https://www.keachagency.com/about-us/",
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
"name": "About",
"item": "https://www.keachagency.com/about-us/"
}
]
},
{
"@type": "FAQPage",
"mainEntity": [
{
"@type": "Question",
"name": "Where is Keach Digital Agency based?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Our office is at 5906 Jessamine St, Suite B4, Houston, Texas 77081. It is our only office, and we work with businesses across the United States from there."
}
},
{
"@type": "Question",
"name": "When did Keach start?",
"acceptedAnswer": {
"@type": "Answer",
"text": "In 2024, in Houston."
}
},
{
"@type": "Question",
"name": "When are you open?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Monday to Friday, 9am to 6pm Central Time."
}
},
{
"@type": "Question",
"name": "Do you only work with Houston businesses?",
"acceptedAnswer": {
"@type": "Answer",
"text": "No. Most of the work is done online, so we work with businesses anywhere in the United States."
}
},
{
"@type": "Question",
"name": "How do I know what I'll pay?",
"acceptedAnswer": {
"@type": "Answer",
"text": "You get a written quote after the free audit call, before you commit to anything."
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
      <nav aria-label="Breadcrumb"><ol class="bc rise" style="--n:0"><li><a href="/">Home</a></li><li aria-current="page">About</li></ol></nav>
      <h1 id="h1">A Houston agency that <mark>answers fast.</mark></h1>
      <p class="lede rise" style="--n:1">Keach Digital Agency started in Houston in 2024. We run marketing and AI follow-up for businesses that can’t afford to lose a lead.</p>
      <div class="cta rise" style="--n:2"><a class="btn btn-ink" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a><a class="tlink" href="/portfolio/">See our work</a></div>
    </div>
    <figure class="faces-fig"><div class="faces"><img src="/assets/img/face-ruth.jpg" alt="Ruth Oluwole, founder of Starry Psychiatry and Wellness" width="480" height="600" style="--k:0"><img src="/assets/img/poster-edward.jpg" alt="Edward Durante, founder of AllAboutTheFeds.com" width="480" height="600" style="--k:1"><img src="/assets/img/face-beryl.jpg" alt="Beryl, owner of Luxe Radiance" width="480" height="600" style="--k:2"><img src="/assets/img/poster-fabio.jpg" alt="Fabio, founder of Umi Haiku" width="480" height="600" style="--k:3"></div><figcaption>Some of the business owners we work with.</figcaption></figure>
  </div>
</section>

<section class="signs clip" id="beliefs">
  <div class="wrap">
    <div class="head rv">
      <h2>Three things we think you’re owed.</h2>
    </div>
    <ul class="sign-list">
      <li class="rv" style="--i:0"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>A new lead should get an answer in seconds, at any hour.</p></li>
      <li class="rv" style="--i:1"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>You should see what every dollar brought in.</p></li>
      <li class="rv" style="--i:2"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="var(--ink)"/><path class="draw" pathLength="1" d="M14 25l7 7 14-15" stroke="var(--gold)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><p>You should know the price before you commit.</p></li>
    </ul>
  </div>
</section>

<section id="founder">
  <div class="wrap">
    <div class="head rv">
      <h2>Who you’ll be working with.</h2>
    </div>
    <div class="founder rv">
      <div class="photo"><img src="/assets/img/founder-aman.jpg" alt="Aman Ullah Baloch, founder and CEO of Keach Digital Agency" width="560" height="700" loading="lazy"></div>
      <div>
        <h3>Aman Ullah Baloch</h3>
        <p class="role">Founder and CEO</p>
        <div class="bio">
          <p>Aman holds a master’s degree in business marketing from the University of Houston-Downtown. He moved from New York City to Houston in 2015 and started Keach here in 2024.</p>
          <p>What interests him is the practical side of marketing: simpler processes, lower overhead, and a closer connection between a business and its customers.</p>
          <p>He leads a team of SEO specialists, marketers, designers, developers and content writers. We work as part of your team. We learn how your business runs, then build each campaign around your customers and your goals.</p>
        </div>
        <blockquote>“What stood out most was Aman’s willingness to listen to my feedback and make adjustments.”</blockquote>
        <p class="by">Fabio Serra, founder of Umi Haiku, in a Clutch review</p>
      </div>
    </div>
  </div>
</section>

<section id="reviews" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>What clients wrote about us.</h2>
    </div>
    <ul class="ratings rv"><li style="--i:0"><a href="https://clutch.co/profile/keach-digital-agency" rel="noopener"><b class="num" data-count="4.9">4.9</b><span class="stars" aria-hidden="true"><i style="--f:100%;--k:0"></i><i style="--f:100%;--k:1"></i><i style="--f:100%;--k:2"></i><i style="--f:100%;--k:3"></i><i style="--f:90%;--k:4"></i></span><span>out of 5 from 8 reviews on <b>Clutch</b></span></a></li><li style="--i:1"><a href="https://www.trustpilot.com/review/keachagency.com" rel="noopener"><b class="num" data-count="4.3">4.3</b><span class="stars" aria-hidden="true"><i style="--f:100%;--k:0"></i><i style="--f:100%;--k:1"></i><i style="--f:100%;--k:2"></i><i style="--f:100%;--k:3"></i><i style="--f:30%;--k:4"></i></span><span>out of 5 from 16 reviews on <b>Trustpilot</b></span></a></li><li style="--i:2"><a class="more" href="https://www.google.com/search?q=Keach+Digital+Agency" rel="noopener"><span>We’re on Google too.</span><span class="go">Read our Google reviews <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a></li></ul>
    <div class="revs n3">
      <figure class="rev rv" style="--i:0"><blockquote>“Everything was top-notch, with excellent communication and results.”</blockquote><figcaption><p class="who"><b>Christopher Van Vliet</b><span>Owner, house cleaning company</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">SEO. Clutch review, September 2026</a></figcaption></figure>
      <figure class="rev rv" style="--i:1"><blockquote>“The amount of detail that went into preparing the strategy and posts was impressive.”</blockquote><figcaption><p class="who"><b>Hannah Bornstein</b><span>Esthetician, Rooted In Radiance Beauty</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">Social media marketing. Clutch review, May 2026</a></figcaption></figure>
      <figure class="rev rv" style="--i:2"><blockquote>“They were always open to feedback and very quick to resolve any issues we had.”</blockquote><figcaption><p class="who"><b>Marivon Sama</b><span>Founder and CEO, Zoe Creative Studio</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">Web development. Clutch review, September 2025</a></figcaption></figure>
    </div>
  </div>
</section>

<section id="stories" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>And what they said on camera.</h2>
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

<section class="faq" id="faq" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Questions about us.</h2>
    </div>
    <div class="acc rv" id="acc">
      <div class="acc-item open"><h3><button class="acc-btn" aria-expanded="true" aria-controls="f1" id="q1">Where is Keach Digital Agency based?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f1" role="region" aria-labelledby="q1"><div class="acc-inner"><p>Our office is at 5906 Jessamine St, Suite B4, Houston, Texas 77081. It is our only office, and we work with businesses across the United States from there.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f2" id="q2">When did Keach start?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f2" role="region" aria-labelledby="q2"><div class="acc-inner"><p>In 2024, in Houston.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f3" id="q3">When are you open?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f3" role="region" aria-labelledby="q3"><div class="acc-inner"><p>Monday to Friday, 9am to 6pm Central Time.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f4" id="q4">Do you only work with Houston businesses?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f4" role="region" aria-labelledby="q4"><div class="acc-inner"><p>No. Most of the work is done online, so we work with businesses anywhere in the United States.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f5" id="q5">How do I know what I’ll pay?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f5" role="region" aria-labelledby="q5"><div class="acc-inner"><p>You get a written quote after the free audit call, before you commit to anything.</p></div></div></div>
    </div>
  </div>
</section>

<?php require KEACH_INC . '/book.php'; ?>
</main>

<?php require KEACH_INC . '/footer.php'; ?>
