<?php
/* /contact-us/ */
$page = [
    'title' => 'Contact Keach Digital Agency | Houston',
    'description' => 'Contact Keach Digital Agency in Houston: call +1 (888) 839-6228, email info@keachagency.com, or book a free Growth Audit call.',
    'path' => '/contact-us/',
    'schema' => <<<'JSONLD'
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "ContactPage",
"@id": "https://www.keachagency.com/contact-us/#page",
"name": "Contact Keach Digital Agency | Houston",
"url": "https://www.keachagency.com/contact-us/",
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
"name": "Contact",
"item": "https://www.keachagency.com/contact-us/"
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
      <h1 id="h1">Talk to <mark>Keach.</mark></h1>
      <p class="lede rise" style="--n:1">Book a free audit call, phone us, or send a message. A person replies.</p>
      <dl class="details rise" style="--n:2">
        <div><dt>Call</dt><dd><a href="tel:+18888396228"><b>+1 (888) 839-6228</b></a></dd></div>
        <div><dt>Email</dt><dd><a href="mailto:info@keachagency.com"><b>info@keachagency.com</b></a></dd></div>
        <div><dt>Office</dt><dd>5906 Jessamine St, Suite B4,<br>Houston, Texas 77081<br><a class="tlink" href="https://www.google.com/maps/search/?api=1&query=5906+Jessamine+St+Suite+B4+Houston+TX+77081" rel="noopener">Open in Google Maps</a></dd></div>
        <div><dt>Hours</dt><dd>Monday to Friday<br>9am to 6pm, Central Time</dd></div>
      </dl>
    </div>
    <?php $lead_class = 'rise'; $lead_style = '--n:2'; $lead_message = true; require KEACH_INC . '/lead-form.php'; ?>
  </div>
</section>

<section id="reviews">
  <div class="wrap">
    <div class="head rv">
      <h2>What clients wrote about us.</h2>
    </div>
    <ul class="ratings rv"><li style="--i:0"><a href="https://clutch.co/profile/keach-digital-agency" rel="noopener"><b class="num" data-count="4.9">4.9</b><span class="stars" aria-hidden="true"><i style="--f:100%;--k:0"></i><i style="--f:100%;--k:1"></i><i style="--f:100%;--k:2"></i><i style="--f:100%;--k:3"></i><i style="--f:90%;--k:4"></i></span><span>out of 5 from 8 reviews on <b>Clutch</b></span></a></li><li style="--i:1"><a href="https://www.trustpilot.com/review/keachagency.com" rel="noopener"><b class="num" data-count="4.3">4.3</b><span class="stars" aria-hidden="true"><i style="--f:100%;--k:0"></i><i style="--f:100%;--k:1"></i><i style="--f:100%;--k:2"></i><i style="--f:100%;--k:3"></i><i style="--f:30%;--k:4"></i></span><span>out of 5 from 16 reviews on <b>Trustpilot</b></span></a></li><li style="--i:2"><a class="more" href="https://www.google.com/search?q=Keach+Digital+Agency" rel="noopener"><span>We’re on Google too.</span><span class="go">Read our Google reviews <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a></li></ul>
    <div class="revs n3">
      <figure class="rev rv" style="--i:0"><blockquote>“Everything was top-notch, with excellent communication and results.”</blockquote><figcaption><p class="who"><b>Christopher Van Vliet</b><span>Owner, house cleaning company</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">SEO. Clutch review, September 2026</a></figcaption></figure>
      <figure class="rev rv" style="--i:1"><blockquote>“They actually study my brand, understand my audience, and build a plan that makes sense.”</blockquote><figcaption><p class="who"><b>Antonio Jones</b><span>Founder and CEO, clothing and accessories retailer</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">Social media marketing. Clutch review, October 2025</a></figcaption></figure>
      <figure class="rev rv" style="--i:2"><blockquote>“They were always open to feedback and very quick to resolve any issues we had.”</blockquote><figcaption><p class="who"><b>Marivon Sama</b><span>Founder and CEO, Zoe Creative Studio</span></p><a class="src" href="https://clutch.co/profile/keach-digital-agency" rel="noopener">Web development. Clutch review, September 2025</a></figcaption></figure>
    </div>
  </div>
</section>

</main>

<?php require KEACH_INC . '/footer.php'; ?>
