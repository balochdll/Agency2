<?php
/* /locations/ */
$page = [
    'title' => 'Locations | Keach Digital Agency, Houston',
    'description' => 'Keach Digital Agency has one office, in Houston, and works with businesses across Texas and the United States.',
    'path' => '/locations/',
    'schema' => <<<'JSONLD'
{
"@context": "https://schema.org",
"@graph": [
{
"@type": "CollectionPage",
"@id": "https://www.keachagency.com/locations/#page",
"name": "Locations | Keach Digital Agency, Houston",
"url": "https://www.keachagency.com/locations/",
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
"name": "Locations",
"item": "https://www.keachagency.com/locations/"
}
]
},
{
"@type": "FAQPage",
"@id": "https://www.keachagency.com/locations/#faq",
"mainEntity": [
{
"@type": "Question",
"name": "Do you have an office in Dallas or Austin?",
"acceptedAnswer": {
"@type": "Answer",
"text": "No. Our only office is in Houston, at 5906 Jessamine St, Suite B4, Houston, Texas 77081. We work with Dallas and Austin businesses remotely."
}
},
{
"@type": "Question",
"name": "Does it matter that you're not in Dallas or Austin?",
"acceptedAnswer": {
"@type": "Answer",
"text": "For ads, SEO, social media and websites the work is done online, and you have one point of contact who replies quickly."
}
},
{
"@type": "Question",
"name": "Do you know the Dallas and Austin markets?",
"acceptedAnswer": {
"@type": "Answer",
"text": "We know Texas. For your part of Dallas or Austin we start with the audit: who shows up when your customers search, and what they are doing that you aren't."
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
  <div class="wrap" style="grid-template-columns:minmax(0,1fr)">
    <div style="max-width:920px">
      <nav aria-label="Breadcrumb"><ol class="bc rise" style="--n:0"><li><a href="/">Home</a></li><li aria-current="page">Locations</li></ol></nav>
      <h1 id="h1">Where <mark>we work.</mark></h1>
      <p class="lede rise" style="--n:1">One office in Houston, and clients across Texas and the rest of the United States.</p>
      <div class="cta rise" style="--n:2"><a class="btn btn-ink" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a><a class="tlink" href="https://www.google.com/maps/search/?api=1&query=5906+Jessamine+St+Suite+B4+Houston+TX+77081">Get directions</a></div>
    </div>
    
  </div>
</section>

<section id="office" style="padding-top:0"><div class="wrap">
    <div class="office rv">
      <img src="/assets/img/mark-dark.webp" alt="" width="400" height="465" loading="lazy">
      <div><h3>Keach Digital Agency</h3><p>5906 Jessamine St, Suite B4, Houston, Texas 77081</p></div>
      <dl><div><dt>Call</dt><dd><a href="tel:+18888396228">+1 (888) 839-6228</a></dd></div><div><dt>Email</dt><dd>info@keachagency.com</dd></div></dl>
      <a class="btn btn-gold" href="https://www.google.com/maps/search/?api=1&query=5906+Jessamine+St+Suite+B4+Houston+TX+77081" rel="noopener">Open in Google Maps <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
    </div>
</div></section>

<section id="cities" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Texas cities we work in most.</h2>
    </div>
    <div class="rels">
      <a class="rel rv" href="/digital-marketing-agency-in-houston/" style="--i:0"><span class="scene sc-pin" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="276" cy="190" r="104" class="k-hi"/><circle cx="18" cy="6" r="60" class="k-ring"/><path d="M-10 150L310 96M96 -10L150 210M214 -10L186 210" class="k-road"/><path d="M-10 60L310 22" class="k-road k-thin-road"/><g class="k-a1 k-nomove"><rect x="34" y="86" width="46" height="34" rx="7" class="k-hi"/><rect x="204" y="44" width="54" height="30" rx="7" class="k-hi"/><rect x="212" y="132" width="46" height="40" rx="7" class="k-hi"/><rect x="118" y="28" width="40" height="28" rx="7" class="k-hi"/></g><path d="M150 112Q110 60 76 54" class="k-ln k-hair k-draw4" pathLength="1"/><path d="M150 112Q200 70 236 104" class="k-ln k-hair k-draw5" pathLength="1"/><g class="k-a4 k-fs"><circle cx="76" cy="54" r="7" class="k-paper"/><circle cx="76" cy="54" r="3" class="k-ink"/></g><g class="k-a5 k-fs"><circle cx="236" cy="104" r="7" class="k-paper"/><circle cx="236" cy="104" r="3" class="k-ink"/></g><circle cx="150" cy="112" r="10" class="k-ring2 k-tradar"/><circle cx="150" cy="112" r="10" class="k-ring2 k-tradar k-r2"/><ellipse cx="150" cy="114" rx="12" ry="4" class="k-shade"/><g transform="translate(150 112)"><g class="k-drop"><path d="M0 0C-4 -7 -11 -11 -11 -18A11 11 0 1 1 11 -18C11 -11 4 -7 0 0Z" class="k-ink" transform="scale(1.5)"/><circle cx="0" cy="-27" r="6" class="k-gold-f"/></g></g><g class="k-a6 k-fr"><rect x="166" y="154" width="76" height="26" rx="13" class="k-shade"/><rect x="166" y="150" width="76" height="26" rx="13" class="k-paper"/><circle cx="180" cy="163" r="5" class="k-ink"/><text x="190" y="167" class="k-small">Our office</text></g></svg></span><h3>Houston</h3><p>Our office. Meet us here or work with us online.</p><span class="go">Digital marketing in Houston <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="#dallas-austin" style="--i:1"><span class="scene sc-pin" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="276" cy="190" r="104" class="k-hi"/><circle cx="18" cy="6" r="60" class="k-ring"/><path d="M-10 150L310 96M96 -10L150 210M214 -10L186 210" class="k-road"/><path d="M-10 60L310 22" class="k-road k-thin-road"/><g class="k-a1 k-nomove"><rect x="34" y="86" width="46" height="34" rx="7" class="k-hi"/><rect x="204" y="44" width="54" height="30" rx="7" class="k-hi"/><rect x="212" y="132" width="46" height="40" rx="7" class="k-hi"/><rect x="118" y="28" width="40" height="28" rx="7" class="k-hi"/></g><path d="M150 112Q110 60 76 54" class="k-ln k-hair k-draw4" pathLength="1"/><path d="M150 112Q200 70 236 104" class="k-ln k-hair k-draw5" pathLength="1"/><g class="k-a4 k-fs"><circle cx="76" cy="54" r="7" class="k-paper"/><circle cx="76" cy="54" r="3" class="k-ink"/></g><g class="k-a5 k-fs"><circle cx="236" cy="104" r="7" class="k-paper"/><circle cx="236" cy="104" r="3" class="k-ink"/></g><circle cx="150" cy="112" r="10" class="k-ring2 k-tradar"/><circle cx="150" cy="112" r="10" class="k-ring2 k-tradar k-r2"/><ellipse cx="150" cy="114" rx="12" ry="4" class="k-shade"/><g transform="translate(150 112)"><g class="k-drop"><path d="M0 0C-4 -7 -11 -11 -11 -18A11 11 0 1 1 11 -18C11 -11 4 -7 0 0Z" class="k-ink" transform="scale(1.5)"/><circle cx="0" cy="-27" r="6" class="k-gold-f"/></g></g></svg></span><h3>Dallas</h3><p>Served remotely from Houston.</p><span class="go">How we work with Dallas <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
      <a class="rel rv" href="#dallas-austin" style="--i:2"><span class="scene sc-pin" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="276" cy="190" r="104" class="k-hi"/><circle cx="18" cy="6" r="60" class="k-ring"/><path d="M-10 150L310 96M96 -10L150 210M214 -10L186 210" class="k-road"/><path d="M-10 60L310 22" class="k-road k-thin-road"/><g class="k-a1 k-nomove"><rect x="34" y="86" width="46" height="34" rx="7" class="k-hi"/><rect x="204" y="44" width="54" height="30" rx="7" class="k-hi"/><rect x="212" y="132" width="46" height="40" rx="7" class="k-hi"/><rect x="118" y="28" width="40" height="28" rx="7" class="k-hi"/></g><path d="M150 112Q110 60 76 54" class="k-ln k-hair k-draw4" pathLength="1"/><path d="M150 112Q200 70 236 104" class="k-ln k-hair k-draw5" pathLength="1"/><g class="k-a4 k-fs"><circle cx="76" cy="54" r="7" class="k-paper"/><circle cx="76" cy="54" r="3" class="k-ink"/></g><g class="k-a5 k-fs"><circle cx="236" cy="104" r="7" class="k-paper"/><circle cx="236" cy="104" r="3" class="k-ink"/></g><circle cx="150" cy="112" r="10" class="k-ring2 k-tradar"/><circle cx="150" cy="112" r="10" class="k-ring2 k-tradar k-r2"/><ellipse cx="150" cy="114" rx="12" ry="4" class="k-shade"/><g transform="translate(150 112)"><g class="k-drop"><path d="M0 0C-4 -7 -11 -11 -11 -18A11 11 0 1 1 11 -18C11 -11 4 -7 0 0Z" class="k-ink" transform="scale(1.5)"/><circle cx="0" cy="-27" r="6" class="k-gold-f"/></g></g></svg></span><h3>Austin</h3><p>Served remotely from Houston.</p><span class="go">How we work with Austin <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
    </div>
  </div>
</section>

<section class="faq" id="dallas-austin" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>Working with us from Dallas or Austin.</h2>
      <p class="lede">We don’t have an office in either city. We work with Dallas and Austin businesses from Houston, on video calls and shared screens, with one point of contact.</p>
    </div>
    <div class="acc rv" id="acc">
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f1" id="q1">Do you have an office in Dallas or Austin?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f1" role="region" aria-labelledby="q1"><div class="acc-inner"><p>No. Our only office is in Houston, at 5906 Jessamine St, Suite B4, Houston, Texas 77081. We work with Dallas and Austin businesses remotely.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f2" id="q2">Does it matter that you’re not in Dallas or Austin?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f2" role="region" aria-labelledby="q2"><div class="acc-inner"><p>For ads, SEO, social media and websites the work is done online, and you have one point of contact who replies quickly.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f3" id="q3">Do you know the Dallas and Austin markets?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f3" role="region" aria-labelledby="q3"><div class="acc-inner"><p>We know Texas. For your part of Dallas or Austin we start with the audit: who shows up when your customers search, and what they are doing that you aren’t.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f4" id="q4">How much does it cost?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f4" role="region" aria-labelledby="q4"><div class="acc-inner"><p>It depends on the scope. You get a written quote after the audit call, before you commit to anything.</p></div></div></div>
    </div>
  </div>
</section>

<?php require KEACH_INC . '/book.php'; ?>
</main>

<?php require KEACH_INC . '/footer.php'; ?>
