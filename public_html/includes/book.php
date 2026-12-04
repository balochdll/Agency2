<?php
/**
 * The dark "Get your free Growth Audit" band with the booking form.
 * Pages pull it in with one line, so its wording is changed here once.
 */
?>
<section class="book clip" id="book">
  <div class="wrap">
    <div class="rv">
      <h2>Get your free <mark>Growth Audit.</mark></h2>
      <p class="lede">Book a free 30-minute call. Afterwards you get a written report: a full audit of your SEO, social media, website and business profiles.</p>
      <div class="audit rv" aria-label="Sample of the Growth Audit report">
        <div class="audit-head"><img src="/assets/img/mark-light.webp" alt="" width="60" height="70"><b>Growth Audit</b><span>Sample report</span></div>
        <div class="audit-row"><b>SEO</b><span class="pill warn">Needs work</span><p>Search rankings, visibility in AI answers</p></div>
        <div class="audit-row"><b>Social media</b><span class="pill good">Strong</span><p>Profile setup, posting activity, engagement</p></div>
        <div class="audit-row"><b>Website</b><span class="pill warn">Needs work</span><p>Speed and mobile, how easy it is to book, tracking</p></div>
        <div class="audit-row"><b>Business profiles</b><span class="pill good">Strong</span><p>Google Business Profile and other listings, reviews</p></div>
        <div class="audit-fix"><b>Then your full written report</b><i></i><i></i><i></i></div>
      </div>
      <p class="callus">Prefer to talk now? Call <a href="tel:+18888396228"><b>+1 (888) 839-6228</b></a></p>
    </div>
    <?php require __DIR__ . '/lead-form.php'; ?>
  </div>
</section>
