<?php
/* /portfolio/ */
$page = [
    'title' => 'Our Work | Keach Digital Agency Portfolio',
    'description' => 'Websites, social media and e-commerce work by Keach Digital Agency, each with the client’s own words on video or in a verified review.',
    'path' => '/portfolio/',
    'schema' => <<<'JSONLD'
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "CollectionPage",
"@id": "https://www.keachagency.com/portfolio/#page",
"name": "Our Work | Keach Digital Agency Portfolio",
"url": "https://www.keachagency.com/portfolio/",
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
"name": "Work",
"item": "https://www.keachagency.com/portfolio/"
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
  <div class="wrap" style="grid-template-columns:minmax(0,1fr)">
    <div style="max-width:920px">
      <nav aria-label="Breadcrumb"><ol class="bc rise" style="--n:0"><li><a href="/">Home</a></li><li aria-current="page">Work</li></ol></nav>
      <h1 id="h1">Work we can <mark>show you.</mark></h1>
      <p class="lede rise" style="--n:1">Every project here comes with the client’s own words, on video or in a public review.</p>
      <div class="cta rise" style="--n:2"><a class="btn btn-ink" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a><a class="tlink" href="#reviews">Read the reviews</a></div>
    </div>
    
  </div>
</section>

<section class="work" id="work">
  <div class="wrap">
    <div class="head rv">
      <h2>What we did, and what happened.</h2>
    </div>
    <div class="cases stack">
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
      <article class="case wide rv">
        <div class="pic"><img src="/assets/img/work-luxe.jpg" alt="Luxe Radiance homepage with a book your consultation button" loading="lazy" width="480" height="666"></div>
        <div class="info"><h3>Luxe Radiance Beauty and Wellness</h3>
          <dl class="story">
            <div><dt>The brief</dt><dd>Beryl needed a website for her med spa.</dd></div>
            <div><dt>What we did</dt><dd>Built the site with treatment pages, a product shop and a consultation booking flow.</dd></div>
          </dl>
          <p class="result"><b>Live within three weeks</b><span>and Beryl now gets regular appointments and product sales.</span></p>
          <button class="go watch" type="button" data-video="/assets/media/beryl.mp4" data-poster="/assets/img/poster-beryl.jpg">Watch Beryl’s story <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button></div>
      </article>
      <article class="case wide rv">
        <div class="pic"><img src="/assets/img/work-estatekings.jpg" alt="The Estate Kings store on eBay" loading="lazy" width="720" height="960" style="object-position:top"></div>
        <div class="info"><h3>The Estate Kings</h3>
          <dl class="story">
            <div><dt>The brief</dt><dd>Brian runs an auction house and an estate sale business, and had no time to list every item on eBay himself.</dd></div>
            <div><dt>What we did</dt><dd>Found and manage a dedicated assistant who has listed his items on eBay for more than two years.</dd></div>
          </dl>
          <p class="result"><b>42K items sold</b><span>on his eBay store, with 99.8% positive feedback, as of November 2026.</span></p>
          <button class="go watch" type="button" data-video="/assets/media/brian.mp4" data-poster="/assets/img/poster-brian.jpg">Watch Brian’s story <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
          <a class="tlink" href="https://www.ebay.com/str/theestatekings" rel="noopener">Visit the store on eBay</a></div>
      </article>
      <article class="case wide feature rv">
      <div class="shot"><button class="vid" type="button" data-video="/assets/media/jocelyn.mp4" data-poster="/assets/img/poster-jocelyn.jpg" aria-label="Play Jocelyn’s video"><img src="/assets/img/poster-jocelyn.jpg" alt="Jocelyn" loading="lazy" width="640" height="400" style="object-position:center 50%"><span class="play"></span></button></div>
      <div class="info"><h3>Vasquez Enterprises</h3><dl class="story"><div><dt>What we did</dt><dd>Social media and content, with Meta and Google ads, for the past eight months.</dd></div></dl><blockquote>“I’ve been seeing better results, engagement, stronger visibility, and more qualified leads.”</blockquote><p class="who"><b>Jocelyn</b><span>Owner and founder, Vasquez Enterprises</span></p></div>
    </article>
      <article class="case wide feature rv">
      <div class="shot"><button class="vid" type="button" data-video="/assets/media/fabio.mp4" data-poster="/assets/img/poster-fabio.jpg" aria-label="Play Fabio’s video"><img src="/assets/img/poster-fabio.jpg" alt="Fabio" loading="lazy" width="640" height="400" style="object-position:center 85%"><span class="play"></span></button></div>
      <div class="info"><h3>Umi Haiku</h3><blockquote>“Aman is professional, responsive and always willing to listen to my ideas and make adjustments based on my feedback.”</blockquote><p class="who"><b>Fabio</b><span>Founder, Umi Haiku. Etsy shop, brand and social media.</span></p></div>
    </article>
      <article class="case wide feature rv">
      <div class="shot"><button class="vid" type="button" data-video="/assets/media/leshana.mp4" data-poster="/assets/img/poster-leshana.jpg" aria-label="Play LeShana Johnson’s video"><img src="/assets/img/poster-leshana.jpg" alt="LeShana Johnson" loading="lazy" width="640" height="400" style="object-position:center 60%"><span class="play"></span></button></div>
      <div class="info"><h3>Be Bold and Courageous</h3><dl class="story"><div><dt>What we did</dt><dd>Social media and email marketing for her coaching business.</dd></div></dl><blockquote>“They are very timely in communication, definitely great in execution with the direction that I give them, and also always open to any adjustments.”</blockquote><p class="who"><b>LeShana Johnson</b><span>Owner, Be Bold and Courageous. Coaching.</span></p></div>
    </article>
      <article class="case wide feature rv">
      <div class="shot has-cover"><button class="vid" type="button" data-video="/assets/media/neal.mp4" data-poster="/assets/img/poster-neal.jpg" aria-label="Play Neal Schneider’s video"><img src="/assets/img/poster-neal.jpg" alt="Neal Schneider" loading="lazy" width="640" height="400" style="object-position:center 55%"><span class="play"></span></button><img class="cover" src="/assets/img/book-neal.jpg" alt="Cover of the book “Because I Believe Life’s Everlasting” by Neal Schneider" loading="lazy" width="463" height="625"></div>
      <div class="info"><h3>Because I Believe Life’s Everlasting</h3><dl class="story"><div><dt>What we did</dt><dd>Illustrations, editing and publishing, and help finding a publisher.</dd></div></dl><blockquote>“They are a professional company with professional results.”</blockquote><p class="who"><b>Neal Schneider</b><span>Author</span></p></div>
    </article>
    </div>
    <p class="rv" style="margin-top:32px"><span class="todo-note">More projects to add: client name, what was done, the result and a screenshot</span></p>
  </div>
</section>

<section id="reviews" >
  <div class="wrap">
    <div class="head rv">
      <h2>More clients, in their own reviews.</h2>
    </div>
    <ul class="ratings rv"><li style="--i:0"><a href="https://clutch.co/profile/keach-digital-agency" rel="noopener"><b class="num" data-count="4.9">4.9</b><span class="stars" aria-hidden="true"><i style="--f:100%;--k:0"></i><i style="--f:100%;--k:1"></i><i style="--f:100%;--k:2"></i><i style="--f:100%;--k:3"></i><i style="--f:90%;--k:4"></i></span><span>out of 5 from 8 reviews on <b>Clutch</b></span></a></li><li style="--i:1"><a href="https://www.trustpilot.com/review/keachagency.com" rel="noopener"><b class="num" data-count="4.3">4.3</b><span class="stars" aria-hidden="true"><i style="--f:100%;--k:0"></i><i style="--f:100%;--k:1"></i><i style="--f:100%;--k:2"></i><i style="--f:100%;--k:3"></i><i style="--f:30%;--k:4"></i></span><span>out of 5 from 16 reviews on <b>Trustpilot</b></span></a></li><li style="--i:2"><a class="more" href="https://www.google.com/search?q=Keach+Digital+Agency" rel="noopener"><span>We’re on Google too.</span><span class="go">Read our Google reviews <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a></li></ul>
    <div class="revs n3">
      <figure class="rev rv" style="--i:0"><blockquote>“Everything was top-notch, with excellent communication and results.”</blockquote><figcaption><p class="who"><b>Christopher Van Vliet</b><span>Owner, house cleaning company</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">SEO. Clutch review, September 2026</a></figcaption></figure>
      <figure class="rev rv" style="--i:1"><blockquote>“The amount of detail that went into preparing the strategy and posts was impressive.”</blockquote><figcaption><p class="who"><b>Hannah Bornstein</b><span>Esthetician, Rooted In Radiance Beauty</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">Social media marketing. Clutch review, May 2026</a></figcaption></figure>
      <figure class="rev rv" style="--i:2"><blockquote>“They actually study my brand, understand my audience, and build a plan that makes sense.”</blockquote><figcaption><p class="who"><b>Antonio Jones</b><span>Founder and CEO, clothing and accessories retailer</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">Social media marketing. Clutch review, October 2025</a></figcaption></figure>
      <figure class="rev rv" style="--i:0"><blockquote>“They were always open to feedback and very quick to resolve any issues we had.”</blockquote><figcaption><p class="who"><b>Marivon Sama</b><span>Founder and CEO, Zoe Creative Studio</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">Web development. Clutch review, September 2025</a></figcaption></figure>
      <figure class="rev rv" style="--i:1"><blockquote>“What stood out most was Aman’s willingness to listen to my feedback and make adjustments.”</blockquote><figcaption><p class="who"><b>Fabio Serra</b><span>Founder and writer, Umi Haiku</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">Etsy shop setup. Clutch review, September 2026</a></figcaption></figure>
      <figure class="rev rv" style="--i:2"><blockquote>“Keach Digital Agency delivered exactly what we needed ahead of schedule. Professional, responsive, and genuinely invested in our growth.”</blockquote><figcaption><a class="src" href="https://www.trustpilot.com/review/keachagency.com" rel="noopener">Trustpilot review, August 2026</a></figcaption></figure>
    </div>
  </div>
</section>

<?php require KEACH_INC . '/book.php'; ?>
</main>

<?php require KEACH_INC . '/footer.php'; ?>
