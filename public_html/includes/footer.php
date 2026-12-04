<?php
/**
 * Shared bottom of every page: the site footer, the Call / Book bar on phones,
 * the video pop-up, the page's structured data and the script.
 *
 * To change a footer link, the address or the phone number, edit it here once.
 */
$page = keach_page($page ?? []);
?>
<footer>
  <div class="wrap">
    <div class="mast">
      <img src="/assets/img/logo-dark.webp" alt="Keach Digital Agency" width="540" height="220" loading="lazy">
      <p>Keach Digital Agency<br>5906 Jessamine St, Suite B4<br>Houston, Texas 77081<br><a href="tel:+18888396228">+1 (888) 839-6228</a></p>
    </div>
    <div class="cols">
      <div><h3>Services</h3><ul>
        <li><a href="/ai-automation-services/">AI agents and automation</a></li>
        <li><a href="/social-media-marketing/">Social media marketing</a></li>
        <li><a href="/paid-advertising-services/">Paid advertising</a></li>
        <li><a href="/organic-seo-services/">SEO</a></li>
        <li><a href="/web-design-services/">Web design and development</a></li>
        <li><a href="/ecommerce-development-services/">E-commerce</a></li>
        <li><a href="/app-development-services/">App development</a></li>
        <li><a href="/services/">All services</a></li>
      </ul></div>
      <div><h3>Company</h3><ul>
        <li><a href="/about-us/">About</a></li>
        <li><a href="/portfolio/">Our work</a></li>
        <li><a href="/blog/">Blog</a></li>
        <li><a href="/locations/">Locations</a></li>
        <li><a href="/contact-us/">Contact</a></li>
      </ul></div>
      <div><h3>Follow</h3><ul>
        <li><a href="https://www.instagram.com/keachagency/" rel="noopener">Instagram</a></li>
        <li><a href="https://www.facebook.com/keachagency/" rel="noopener">Facebook</a></li>
        <li><a href="https://www.linkedin.com/company/keachagency/" rel="noopener">LinkedIn</a></li>
        <li><a href="https://twitter.com/keachagency" rel="noopener">X</a></li>
      </ul></div>
    </div>
    <div class="base"><span>© <?= date('Y') ?> Keach Digital Agency</span><span><a href="/privacy-policy/">Privacy policy</a><a href="/terms-and-conditions/">Terms</a></span></div>
  </div>
</footer>

<div class="mbar" id="mbar">
  <a class="btn btn-line" href="tel:+18888396228">Call</a>
  <a class="btn btn-ink" href="<?= keach_e(keach_book_href($page)) ?>">Book a free audit call</a>
</div>

<div class="modal" id="modal" role="dialog" aria-modal="true" aria-label="Client video" hidden>
  <div class="box"><button class="x" id="modalX" aria-label="Close video">×</button><video id="player" controls playsinline preload="none" poster="/assets/img/edward-wide.jpg"></video></div>
</div>

<?php if ($page['schema'] !== ''): ?>
<script type="application/ld+json">
<?= $page['schema'] ?>

</script>
<?php endif; ?>
<?php // The script lives in /assets/js. It is printed into the page so the animations start without a flash. ?>
<script>
<?php readfile(KEACH_ROOT . '/assets/js/' . ($page['script'] === 'home' ? 'home.js' : 'site.js')); ?>

</script>
<?php if ($page['wordpress']) { wp_footer(); } ?>
</body>
</html>
