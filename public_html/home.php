<?php
/* Homepage. The address / is pointed at this file by the rules in .htaccess. */
$page = [
    'title' => 'Houston Digital Marketing Agency | Keach Digital Agency',
    'description' => 'Keach Digital Agency is a Houston digital marketing agency. Ads, SEO, social media, websites and AI agents that answer every lead. Book a free audit call.',
    'path' => '/',
    'og_description' => 'Ads, SEO, social media, websites and AI agents that answer every lead. Book a free audit call.',
    'preload' => '/assets/img/face-ruth.jpg',
    'script' => 'home',
    'schema' => <<<'JSONLD'
{"@context":"https://schema.org","@graph":[
{"@type":"ProfessionalService","@id":"https://www.keachagency.com/#organization","name":"Keach Digital Agency","alternateName":"Keach Agency","url":"https://www.keachagency.com/","logo":"https://www.keachagency.com/wp-content/uploads/2024/04/logo.png","image":"https://www.keachagency.com/wp-content/uploads/2024/05/Home.webp","telephone":"+1-888-839-6228","description":"Houston digital marketing agency: ads, SEO, social media, websites, e-commerce management and AI agents.","email":"info@keachagency.com","foundingDate":"2024","founder":{"@type":"Person","name":"Aman Ullah Baloch","jobTitle":"Founder and CEO","alumniOf":{"@type":"CollegeOrUniversity","name":"University of Houston-Downtown"}},"openingHoursSpecification":[{"@type":"OpeningHoursSpecification","dayOfWeek":["Monday","Tuesday","Wednesday","Thursday","Friday"],"opens":"09:00","closes":"18:00"}],"address":{"@type":"PostalAddress","streetAddress":"5906 Jessamine St, Suite B4","addressLocality":"Houston","addressRegion":"TX","postalCode":"77081","addressCountry":"US"},"areaServed":[{"@type":"City","name":"Houston"},{"@type":"State","name":"Texas"},{"@type":"Country","name":"United States"}],"knowsAbout":["Local SEO","Google Ads","Social media marketing","AI agents","Marketing automation","Web design","E-commerce management"],"sameAs":["https://www.facebook.com/keachagency/","https://www.instagram.com/keachagency/","https://www.linkedin.com/company/keachagency/","https://twitter.com/keachagency","https://clutch.co/profile/keach-digital-agency","https://www.trustpilot.com/review/keachagency.com","https://www.designrush.com/agency/profile/keach-digital-agency","https://upcity.com/profiles/keach-digital-agency"]},
{"@type":"WebSite","@id":"https://www.keachagency.com/#website","url":"https://www.keachagency.com/","name":"Keach Digital Agency","publisher":{"@id":"https://www.keachagency.com/#organization"}},
{"@type":"FAQPage","mainEntity":[
{"@type":"Question","name":"What happens on the free audit call?","acceptedAnswer":{"@type":"Answer","text":"We audit your SEO, social media, website and business profiles, and walk you through what we found in 30 minutes. Afterwards you get the full audit as a written report, yours to keep whether or not you hire us."}},
{"@type":"Question","name":"How much does it cost?","acceptedAnswer":{"@type":"Answer","text":"It depends on how many services you need and how competitive your area is. Most businesses start with one or two services. You get a written quote after the audit call, before you commit to anything."}},
{"@type":"Question","name":"How soon will I see results?","acceptedAnswer":{"@type":"Answer","text":"Ads and AI agents can start producing leads in the first few weeks, because they work on demand that already exists. SEO takes longer, usually three to six months, depending on your market and where your site is starting from."}},
{"@type":"Question","name":"Do you only work with Houston businesses?","acceptedAnswer":{"@type":"Answer","text":"No. We're based in Houston and know the Texas market well, and we work with businesses across the United States."}},
{"@type":"Question","name":"Will an AI agent sound like a robot?","acceptedAnswer":{"@type":"Answer","text":"You approve the wording and tone before it goes live. The agent tells people it is an assistant, sticks to the questions you've approved, and hands the conversation to your team whenever a customer asks for a person."}},
{"@type":"Question","name":"What do you need from me to start?","acceptedAnswer":{"@type":"Answer","text":"Access to your Google Business Profile, website and ad accounts, plus about an hour of your time in the first week so we can learn how your business runs."}}
]}]}
JSONLD,
];
require __DIR__ . '/includes/header.php';
?>

<main id="main">
<section class="hero">
  <div class="wrap">
    <div>
      <h1 id="h1">Houston marketing that fills <mark>local calendars.</mark></h1>
      <p class="lede rise" style="--n:0">Ads, SEO, social media and websites, plus AI agents that answer every lead in seconds.</p>
      <div class="cta rise" style="--n:1">
        <a class="btn btn-ink" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <a class="tlink" href="#stories">Watch client stories</a>
      </div>
      <a class="mech rise" style="--n:2" href="#ai-agents"><img src="/assets/img/mark-light.webp" alt="" width="60" height="70"><span>See how an AI agent answers a missed call</span><svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      
    </div>
    <div class="stage" id="stage">
      <div class="slides">
        <article class="slide on">
          <div class="proj"><img src="/assets/img/work-starry.jpg" alt="The Starry Psychiatry and Wellness website Keach built" width="480" height="640"></div>
          <button class="face" type="button" data-video="/assets/media/ruth.mp4" data-poster="/assets/img/face-ruth.jpg" aria-label="Play Ruth Oluwole’s story">
            <img src="/assets/img/face-ruth.jpg" alt="Ruth Oluwole" width="480" height="600">
            <span class="play"></span>
            <span class="tagline"><b>Ruth Oluwole</b><small>Starry Psychiatry &amp; Wellness</small></span>
          </button>
          <blockquote class="quote">“In about a week, my website came to life.”</blockquote>
        </article>
        <article class="slide">
          <div class="proj stat"><b>500,000+</b><span>views on his first four videos, in under two weeks</span></div>
          <button class="face" type="button" data-video="/assets/media/edward.mp4" data-poster="/assets/img/edward-wide.jpg" aria-label="Play Edward Durante’s story">
            <img src="/assets/img/poster-edward.jpg" alt="Edward Durante" width="480" height="600">
            <span class="play"></span>
            <span class="tagline"><b>Edward Durante</b><small>AllAboutTheFeds.com</small></span>
          </button>
          <blockquote class="quote">“I didn’t find any that were as professional.”</blockquote>
        </article>
        <article class="slide">
          <div class="proj"><img src="/assets/img/work-luxe.jpg" alt="The Luxe Radiance website Keach built" width="480" height="640"></div>
          <button class="face" type="button" data-video="/assets/media/beryl.mp4" data-poster="/assets/img/face-beryl.jpg" aria-label="Play Beryl’s story">
            <img src="/assets/img/face-beryl.jpg" alt="Beryl" width="480" height="600">
            <span class="play"></span>
            <span class="tagline"><b>Beryl</b><small>Luxe Radiance Beauty and Wellness</small></span>
          </button>
          <blockquote class="quote">“Everything was seamless, and my website is absolutely beautiful.”</blockquote>
        </article>
        <article class="slide">
          <div class="proj"><img src="/assets/img/proj-fabio.jpg" alt="A framed print from the Umi Haiku Etsy shop" width="480" height="640"></div>
          <button class="face" type="button" data-video="/assets/media/fabio.mp4" data-poster="/assets/img/poster-fabio.jpg" aria-label="Play Fabio’s story">
            <img src="/assets/img/poster-fabio.jpg" alt="Fabio" width="480" height="600">
            <span class="play"></span>
            <span class="tagline"><b>Fabio</b><small>Umi Haiku</small></span>
          </button>
          <blockquote class="quote">“Professional, responsive and always willing to listen to my ideas.”</blockquote>
        </article>
        <article class="slide">
          <div class="proj"><img src="/assets/img/work-estatekings.jpg" alt="The Estate Kings store on eBay" width="480" height="640"></div>
          <button class="face" type="button" data-video="/assets/media/brian.mp4" data-poster="/assets/img/poster-brian.jpg" aria-label="Play Brian’s story">
            <img src="/assets/img/face-brian.jpg" alt="Brian" width="480" height="600">
            <span class="play"></span>
            <span class="tagline"><b>Brian</b><small>The Estate Kings</small></span>
          </button>
          <blockquote class="quote">“They’re a partner for your business.”</blockquote>
        </article>
      </div>
      <div class="picker" role="group" aria-label="Client stories">
        <button type="button" aria-pressed="true" aria-label="Show Ruth’s story"><img src="/assets/img/face-ruth.jpg" alt="" width="52" height="52"></button><button type="button" aria-pressed="false" aria-label="Show Edward’s story"><img src="/assets/img/poster-edward.jpg" alt="" width="52" height="52"></button><button type="button" aria-pressed="false" aria-label="Show Beryl’s story"><img src="/assets/img/face-beryl.jpg" alt="" width="52" height="52"></button><button type="button" aria-pressed="false" aria-label="Show Fabio’s story"><img src="/assets/img/poster-fabio.jpg" alt="" width="52" height="52"></button><button type="button" aria-pressed="false" aria-label="Show Brian’s story"><img src="/assets/img/face-brian.jpg" alt="" width="52" height="52"></button>
        <a class="tlink" href="#stories">All stories</a>
      </div>
    </div>
  </div>
</section>

<div class="reviews" id="reviews">
  <div class="wrap">
    <span class="lbl">Read our reviews on</span>
    <div class="belt">
      <ul class="track">
        <li><a href="https://www.google.com/search?q=Keach+Digital+Agency" rel="noopener"><img src="/assets/img/logo-google.svg" alt="Google" width="86" height="28"></a></li>
        <li><a href="https://www.trustpilot.com/review/keachagency.com" rel="noopener"><img src="/assets/img/logo-trustpilot.svg" alt="" width="26" height="26"><span>Trustpilot</span><b class="score">4.3<span class="vh"> out of 5</span></b><span class="cnt">16 reviews</span></a></li>
        <li><a href="https://clutch.co/profile/keach-digital-agency" rel="noopener" data-logo-slot="clutch"><span>Clutch</span><b class="score">4.9<span class="vh"> out of 5</span></b><span class="cnt">8 reviews</span></a></li>
        <li><a href="https://www.designrush.com/agency/profile/keach-digital-agency" rel="noopener" data-logo-slot="designrush"><span>DesignRush</span></a></li>
        <li><a href="https://upcity.com/profiles/keach-digital-agency" rel="noopener" data-logo-slot="upcity"><span>UpCity</span></a></li>
      </ul>
      <ul class="track" aria-hidden="true">
        <li><a href="https://www.google.com/search?q=Keach+Digital+Agency" rel="noopener" tabindex="-1"><img src="/assets/img/logo-google.svg" alt="Google" width="86" height="28"></a></li>
        <li><a href="https://www.trustpilot.com/review/keachagency.com" rel="noopener" tabindex="-1"><img src="/assets/img/logo-trustpilot.svg" alt="" width="26" height="26"><span>Trustpilot</span><b class="score">4.3<span class="vh"> out of 5</span></b><span class="cnt">16 reviews</span></a></li>
        <li><a href="https://clutch.co/profile/keach-digital-agency" rel="noopener" tabindex="-1" data-logo-slot="clutch"><span>Clutch</span><b class="score">4.9<span class="vh"> out of 5</span></b><span class="cnt">8 reviews</span></a></li>
        <li><a href="https://www.designrush.com/agency/profile/keach-digital-agency" rel="noopener" tabindex="-1" data-logo-slot="designrush"><span>DesignRush</span></a></li>
        <li><a href="https://upcity.com/profiles/keach-digital-agency" rel="noopener" tabindex="-1" data-logo-slot="upcity"><span>UpCity</span></a></li>
      </ul>
    </div>
  </div>
</div>

<section id="stories">
  <div class="wrap">
    <div class="head rv">
      <h2>Business owners, in their own words.</h2>
    </div>
    <div class="stories">
      <article class="feature rv">
        <button class="vid" data-video="/assets/media/edward.mp4" data-poster="/assets/img/edward-wide.jpg" aria-label="Play Edward Durante’s video, 1 minute 40 seconds"><img src="/assets/img/edward-wide.jpg" alt="Edward Durante in his office" loading="lazy" width="640" height="362"><span class="play"></span><span class="len">1:40</span></button>
        <blockquote>“The first four videos that went up on Facebook and Instagram have garnered more than 500,000 views in less than two weeks.”</blockquote>
        <p class="who"><b>Edward Durante</b><span>Founder, AllAboutTheFeds.com. Video and social media.</span></p>
      </article>
      <div class="rows swipe">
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
  </div>
</section>

<section class="ai ai-one clip" id="ai-agents">
  <div class="wrap">
    <div class="head rv">
      <h2>A missed call is a lead you already paid for.</h2>
      <p class="lede">You can’t pick up at 9 PM. An AI agent can, and it sounds like your front desk.</p>
    </div>
    <div class="pinned">
      <div class="ai-left">
      <ol class="beats" id="beats">
        <li data-stage="0"><span class="when">7:42 PM</span><p>A new customer calls your business. Everyone has gone home.</p></li>
        <li data-stage="1"><span class="when">Seconds later</span><p>The agent texts back in your business’s voice.</p></li>
        <li data-stage="2"><span class="when">7:43 PM</span><p>It asks what your front desk would ask and offers real openings.</p></li>
        <li data-stage="3"><span class="when">7:44 PM</span><p>The appointment is on your calendar before you’ve finished dinner.</p></li>
      </ol>
      <ul class="agents">
        <li class="rv" style="--i:0"><b>AI receptionist</b><span>Answers calls and texts back the ones you miss.</span></li>
        <li class="rv" style="--i:1"><b>Website chat agent</b><span>Replies to visitors and qualifies them before they leave.</span></li>
        <li class="rv" style="--i:2"><b>Follow-up agent</b><span>Chases no-shows, asks for reviews and wakes up old leads.</span></li>
        <li class="rv" style="--i:3"><b>Workflow automation</b><span>Connects your forms, CRM, calendar and invoices.</span></li>
      </ul>
      <p class="after rv"><a class="btn btn-ink" href="#book">See it on your business <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></p>
      </div>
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

<section class="flow" id="system">
  <div class="wrap">
    <div class="head rv">
      <h2>How a search becomes a booking.</h2>
      <p class="lede">Four steps, all run by us. The gold one is where most businesses lose the lead.</p>
    </div>
    <div class="pipe-panel rv" id="pipe">
      <ol class="pipe">
        <li class="pstage" style="--d:0s">
          <svg class="s-ico" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
          <h3>They find you</h3>
          <ul class="srcs"><li>Google search and Maps</li><li>Instagram and Facebook</li><li>Paid ads</li></ul>
          <span class="by">SEO, social media, ads</span>
        </li>
        <li class="link" aria-hidden="true" style="--d:1s"><i></i></li>
        <li class="pstage" style="--d:1.5s">
          <svg class="s-ico" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2.5"/><path d="M8 21h8M12 17v4"/></svg>
          <h3>They look you up</h3>
          <p>Your website and Google profile have to convince them in a few seconds.</p>
          <span class="by">Web design</span>
        </li>
        <li class="link" aria-hidden="true" style="--d:2.5s"><i></i></li>
        <li class="pstage focal" style="--d:3s">
          <svg class="s-ico" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 01-11.6 7.1L4 20l1-4.6A8 8 0 1121 12z"/><path d="M9 11h.01M12 11h.01M15 11h.01"/></svg>
          <h3>An agent answers</h3>
          <p>Calls, texts and chat get a reply in seconds, day or night.</p>
          <span class="by">AI agents</span>
        </li>
        <li class="link" aria-hidden="true" style="--d:4s"><i></i></li>
        <li class="pstage" style="--d:4.5s">
          <svg class="s-ico" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2.5"/><path d="M3 10h18M8 3v4M16 3v4M9 15.5l2 2 4-4"/></svg>
          <h3>They’re booked</h3>
          <p>The appointment lands on your calendar with a reminder set.</p>
          <span class="by">Automation</span>
        </li>
      </ol>
      <div class="loop"><i aria-hidden="true"></i><p>Then follow-up asks for a review. Reviews lift your ranking, so more people find you.</p></div>
      <button type="button" class="pipe-btn" id="flowBtn" aria-pressed="false">Pause animation</button>
    </div>
  </div>
</section>

<section class="work" id="work">
  <div class="wrap">
    <div class="head rv">
      <h2>What we did, and what happened.</h2>
    </div>
    <div class="cases swipe">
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
      <article class="case rv" style="--i:0">
        <div class="pic"><img src="/assets/img/work-starry.jpg" alt="Starry Psychiatry and Wellness homepage with booking buttons" loading="lazy" width="480" height="603"></div>
        <div class="info"><h3>Starry Psychiatry &amp; Wellness</h3>
          <dl class="story">
            <div><dt>The brief</dt><dd>Ruth needed a website for her practice.</dd></div>
            <div><dt>What we did</dt><dd>Designed and built the site, with appointment requests and a patient portal link.</dd></div>
          </dl>
          <p class="result"><b>Live in about a week</b><span>from the first conversation.</span></p>
          <button class="go watch" type="button" data-video="/assets/media/ruth.mp4" data-poster="/assets/img/poster-ruth.jpg">Watch Ruth’s story <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button></div>
      </article>
      <article class="case rv" style="--i:1">
        <div class="pic"><img src="/assets/img/work-luxe.jpg" alt="Luxe Radiance homepage with a book your consultation button" loading="lazy" width="480" height="666"></div>
        <div class="info"><h3>Luxe Radiance Beauty and Wellness</h3>
          <dl class="story">
            <div><dt>The brief</dt><dd>Beryl needed a website for her med spa.</dd></div>
            <div><dt>What we did</dt><dd>Built the site with treatment pages, a product shop and a consultation booking flow.</dd></div>
          </dl>
          <p class="result"><b>Live within three weeks</b><span>and Beryl now gets regular appointments and product sales.</span></p>
          <button class="go watch" type="button" data-video="/assets/media/beryl.mp4" data-poster="/assets/img/poster-beryl.jpg">Watch Beryl’s story <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button></div>
      </article>
    </div>
  </div>
</section>

<section id="services">
  <div class="wrap">
    <div class="head rv">
      <h2>What we do most.</h2>
      <p class="lede">Hire us for one or let us run all of it. You get one point of contact and one monthly report.</p>
    </div>
    <div class="index rv">
      <ul class="svc-list" id="svc">
        <li class="svc on"><button class="svc-btn" type="button" aria-expanded="true">AI agents and automation<span class="num">01</span></button>
          <div class="svc-body"><div><span class="scene sc-chat" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><g class="k-a1 k-ft"><rect x="50" y="26" width="122" height="24" rx="12" class="k-shade"/><rect x="50" y="22" width="122" height="24" rx="12" class="k-paper"/><circle cx="64" cy="34" r="7" class="k-ink"/><path d="M61 31.5a5.4 5.4 0 0 0 6 5.6" class="k-ln k-ln-p k-thin"/><text x="77" y="37.4" class="k-small">Missed call 9:12 PM</text></g><g class="k-a2 k-fr"><rect x="110" y="58" width="140" height="40" rx="12" class="k-shade"/><rect x="110" y="54" width="140" height="40" rx="12" class="k-ink"/><rect x="236" y="82" width="14" height="12" class="k-ink"/><text x="122" y="71" class="k-on-ink">Sorry we missed you.</text><text x="122" y="85" class="k-on-ink">Want to book a time?</text></g><g transform="translate(104 52)"><path d="M0 -6 L1.6 -1.6 L6 0 L1.6 1.6 L0 6 L-1.6 1.6 L-6 0 L-1.6 -1.6Z" class="k-paper k-spark"/></g><g class="k-tdots"><rect x="50" y="104" width="44" height="24" rx="12" class="k-paper"/><circle cx="63" cy="116" r="3" class="k-ink k-d1"/><circle cx="72" cy="116" r="3" class="k-ink k-d2"/><circle cx="81" cy="116" r="3" class="k-ink k-d3"/></g><g class="k-a3 k-fl"><rect x="50" y="106" width="118" height="26" rx="12" class="k-shade"/><rect x="50" y="102" width="118" height="26" rx="12" class="k-paper"/><rect x="50" y="116" width="14" height="12" class="k-paper"/><text x="62" y="119">Tomorrow morning?</text></g><g class="k-a4 k-fb"><rect x="96" y="142" width="154" height="36" rx="12" class="k-shade"/><rect x="96" y="138" width="154" height="36" rx="12" class="k-paper"/><circle cx="116" cy="156" r="11" class="k-ink"/><path d="M110.5 156.5 l3.5 3.5 l7 -8" class="k-ln k-ln-g" pathLength="1"/><text x="134" y="153" class="k-big">Booked</text><text x="134" y="166" class="k-small">Tuesday, 10:00 AM</text></g></svg></span>
            <h3>AI agents and automation</h3><p>Agents that answer calls, chats and messages, plus automations that take the repetitive admin off your team.</p>
            <ul><li>AI receptionist</li><li>Chat agents</li><li>CRM automation</li></ul>
            <a class="go" href="/ai-automation-services/">See AI services <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div></div></li>
        <li class="svc"><button class="svc-btn" type="button" aria-expanded="false">Social media and content<span class="num">02</span></button>
          <div class="svc-body"><div><span class="scene sc-social" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="30" cy="10" r="88" class="k-hi"/><circle cx="284" cy="196" r="70" class="k-ring"/><g transform="translate(150 110) rotate(-11)"><g class="k-a1 k-fs"><rect x="-46" y="-70" width="92" height="132" rx="12" class="k-sand"/><rect x="-36" y="-60" width="72" height="58" rx="8" class="k-shade"/></g></g><g transform="translate(150 110) rotate(11)"><g class="k-a1 k-fs"><rect x="-46" y="-70" width="92" height="132" rx="12" class="k-sand"/><rect x="-36" y="-60" width="72" height="58" rx="8" class="k-shade"/></g></g><g class="k-a2 k-fb"><rect x="96" y="26" width="108" height="156" rx="12" class="k-shade"/><rect x="96" y="22" width="108" height="156" rx="12" class="k-paper"/><rect x="104" y="30" width="92" height="76" rx="8" class="k-ink"/><circle cx="128" cy="52" r="16" class="k-hi"/><path d="M104 98l26-28 20 18 16-12 30 22v8h-92z" class="k-gold-f"/><circle cx="150" cy="68" r="15" class="k-paper"/><polygon points="145.5,60 145.5,76 158.5,68" class="k-ink"/><rect x="104" y="114" width="78" height="6" rx="3.0" class="k-sand"/><rect x="104" y="126" width="54" height="6" rx="3.0" class="k-sand"/></g><g class="k-a3 k-fs"><rect x="104" y="146" width="46" height="24" rx="12" class="k-ink"/><g transform="translate(118 158)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-gold-f k-heart"/></g><rect x="128" y="155" width="14" height="6" rx="3" class="k-track"/></g><g class="k-a3 k-fs"><circle cx="184" cy="158" r="12" class="k-sand"/><path d="M179 158h10M184 153v10" class="k-ln k-thin"/></g><g transform="translate(118 150)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-ink k-tfloat k-f1"/></g><g transform="translate(132 146)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-paper k-tfloat k-f2"/></g><g transform="translate(108 144)"><path d="M0 5.2C-7.8 -0.6 -4.6 -6.8 0 -3C4.6 -6.8 7.8 -0.6 0 5.2Z" class="k-ink k-tfloat k-f3"/></g><g class="k-a5 k-fr"><rect x="176" y="18" width="76" height="26" rx="13" class="k-shade"/><rect x="176" y="14" width="76" height="26" rx="13" class="k-ink"/><circle cx="191" cy="27" r="7" class="k-gold-f"/><path d="M187.4 27.4 l3.5 3.5 l7 -8" class="k-ln k-thin" pathLength="1"/><text x="203" y="31" class="k-on-ink">Posted</text></g><g class="k-a6 k-fl"><rect x="46" y="126" width="44" height="50" rx="10" class="k-shade"/><rect x="46" y="122" width="44" height="50" rx="10" class="k-paper"/><text x="54" y="137" class="k-small">Week</text><circle cx="56" cy="148" r="4" class="k-ink"/><circle cx="68" cy="148" r="4" class="k-ink"/><circle cx="80" cy="148" r="4" class="k-ink"/><circle cx="56" cy="161" r="4" class="k-ink"/><circle cx="68" cy="161" r="4" class="k-sand"/><circle cx="80" cy="161" r="4" class="k-sand"/></g></svg></span>
            <h3>Social media and content</h3><p>We plan, shoot, edit and post for you, so your pages look active every week.</p>
            <ul><li>Short video</li><li>Instagram</li><li>Facebook</li><li>TikTok</li></ul>
            <a class="go" href="/social-media-marketing/">See social media <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div></div></li>
        <li class="svc"><button class="svc-btn" type="button" aria-expanded="false">Paid ads<span class="num">03</span></button>
          <div class="svc-body"><div><span class="scene sc-ads" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="276" cy="190" r="104" class="k-hi"/><circle cx="18" cy="6" r="60" class="k-ring"/><g class="k-a1 k-ft"><rect x="50" y="30" width="156" height="94" rx="12" class="k-shade"/><rect x="50" y="26" width="156" height="94" rx="12" class="k-paper"/><rect x="62" y="38" width="26" height="16" rx="8" class="k-ink"/><text x="75" y="50" class="k-gold-t" text-anchor="middle">Ad</text><rect x="94" y="43" width="70" height="6" rx="3" class="k-sand"/><rect x="62" y="62" width="126" height="9" rx="4.5" class="k-ink"/><rect x="62" y="79" width="132" height="6" rx="3.0" class="k-sand"/><rect x="62" y="90" width="96" height="6" rx="3.0" class="k-sand"/></g><g class="k-a1 k-ft"><rect x="62" y="100" width="74" height="14" rx="7" class="k-gold-f"/><text x="99" y="110.5" class="k-tiny" text-anchor="middle">Book now</text></g><circle cx="118" cy="107" r="9" class="k-ring2 k-tripple"/><circle cx="118" cy="107" r="9" class="k-ring2 k-tripple k-r2"/><g transform="translate(118 104)"><g class="k-cursor"><polygon points="0,0 0,17 4.6,13.2 7.6,19.8 10.4,18.6 7.4,12.2 13.2,12.2" class="k-ink k-cur"/></g></g><g class="k-a4 k-fr"><rect x="150" y="132" width="102" height="30" rx="15" class="k-shade"/><rect x="150" y="128" width="102" height="30" rx="15" class="k-ink"/><circle cx="166" cy="143" r="9" class="k-gold-f"/><path d="M162.4 140a5.6 5.6 0 0 0 6.4 6" class="k-ln k-thin"/><text x="181" y="147" class="k-on-ink">New lead</text></g><g class="k-a2 k-fl"><rect x="50" y="134" width="86" height="46" rx="10" class="k-shade"/><rect x="50" y="130" width="86" height="46" rx="10" class="k-paper"/><text x="60" y="144" class="k-small">Calls</text></g><g class="k-a2 k-grow"><rect x="60" y="163" width="10" height="7" rx="2" class="k-sand"/></g><g class="k-a3 k-grow"><rect x="75" y="158" width="10" height="12" rx="2" class="k-sand"/></g><g class="k-a4 k-grow"><rect x="90" y="153" width="10" height="17" rx="2" class="k-sand"/></g><g class="k-a5 k-grow"><rect x="105" y="146" width="10" height="24" rx="2" class="k-ink"/></g><g class="k-a5 k-fs"><rect x="120" y="150" width="6" height="6" rx="3" class="k-gold-f"/></g></svg></span>
            <h3>Paid ads</h3><p>Google and Meta campaigns built around booked appointments and calls, with every lead tracked back to its ad.</p>
            <ul><li>Google Ads</li><li>Meta Ads</li><li>Call tracking</li></ul>
            <a class="go" href="/paid-advertising-services/">See paid ads <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div></div></li>
        <li class="svc"><button class="svc-btn" type="button" aria-expanded="false">Local SEO and AI search<span class="num">04</span></button>
          <div class="svc-body"><div><span class="scene sc-seo" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="150" cy="-40" r="120" class="k-hi"/><circle cx="300" cy="210" r="60" class="k-ring"/><rect x="50" y="24" width="200" height="28" rx="14" class="k-shade"/><rect x="50" y="20" width="200" height="28" rx="14" class="k-paper"/><circle cx="66" cy="34" r="5.5" class="k-ln k-thin"/><path d="M70 38l4.5 4.5" class="k-ln k-thin"/><g class="k-a1 k-nomove"><text x="82" y="38.5">near me</text></g><rect x="122" y="26" width="2" height="16" rx="1" class="k-ink k-caret"/><text x="58" y="77" class="k-rank" text-anchor="middle">1</text><text x="58" y="109" class="k-rank" text-anchor="middle">2</text><text x="58" y="141" class="k-rank" text-anchor="middle">3</text><g class="k-o1"><rect x="74" y="92" width="176" height="26" rx="8" class="k-paper"/><rect x="84" y="102" width="84" height="6" rx="3" class="k-sand"/><rect x="174" y="102" width="40" height="6" rx="3" class="k-sand"/></g><g class="k-o2"><rect x="74" y="124" width="176" height="26" rx="8" class="k-paper"/><rect x="84" y="134" width="64" height="6" rx="3" class="k-sand"/><rect x="154" y="134" width="52" height="6" rx="3" class="k-sand"/></g><g class="k-you"><rect x="74" y="64" width="176" height="26" rx="8" class="k-shade"/><rect x="74" y="60" width="176" height="26" rx="8" class="k-ink"/><text x="86" y="77" class="k-on-ink">Your business</text><g transform="translate(232 73)"><polygon points="0,-7 2,-2.2 7.2,-2.2 3,1 4.6,6 0,3 -4.6,6 -3,1 -7.2,-2.2 -2,-2.2" class="k-gold-f k-star"/></g></g><g class="k-a5 k-fl"><rect x="50" y="160" width="96" height="26" rx="13" class="k-shade"/><rect x="50" y="156" width="96" height="26" rx="13" class="k-paper"/><g transform="translate(66 177)"><path d="M0 0C-4 -7 -11 -11 -11 -18A11 11 0 1 1 11 -18C11 -11 4 -7 0 0Z" class="k-ink" transform="scale(.6)"/></g><circle cx="66" cy="166.2" r="2.2" class="k-paper"/><text x="79" y="172.4" class="k-small">Map pack</text></g><g class="k-a6 k-fr"><rect x="154" y="160" width="96" height="26" rx="13" class="k-shade"/><rect x="154" y="156" width="96" height="26" rx="13" class="k-ink"/><g transform="translate(169 169)"><path d="M0 -6 L1.6 -1.6 L6 0 L1.6 1.6 L0 6 L-1.6 1.6 L-6 0 L-1.6 -1.6Z" class="k-gold-f k-spark"/></g><text x="180" y="172.4" class="k-small k-on-ink">AI answers</text></g></svg></span>
            <h3>Local SEO and AI search</h3><p>Show up in the map pack, in Google results and in the answers ChatGPT and Google’s AI give about your area.</p>
            <ul><li>Google Business Profile</li><li>Local SEO</li><li>AI search</li></ul>
            <a class="go" href="/organic-seo-services/">See SEO <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div></div></li>
        <li class="svc"><button class="svc-btn" type="button" aria-expanded="false">Website design and development<span class="num">05</span></button>
          <div class="svc-body"><div><span class="scene sc-web" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="266" cy="14" r="96" class="k-hi"/><circle cx="22" cy="204" r="64" class="k-ring"/><rect x="50" y="30" width="172" height="138" rx="10" class="k-shade"/><rect x="50" y="26" width="172" height="138" rx="10" class="k-paper"/><rect x="50" y="26" width="172" height="20" rx="10" class="k-sand"/><rect x="50" y="36" width="172" height="10" class="k-sand"/><circle cx="61" cy="36" r="2.6" class="k-ink"/><circle cx="70" cy="36" r="2.6" class="k-ink"/><circle cx="79" cy="36" r="2.6" class="k-ink"/><rect x="92" y="31" width="96" height="10" rx="5" class="k-paper"/><g class="k-a1 k-ft"><rect x="60" y="54" width="22" height="6" rx="3" class="k-ink"/><rect x="150" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="170" y="54" width="16" height="6" rx="3" class="k-sand"/><rect x="190" y="54" width="22" height="6" rx="3" class="k-sand"/></g><g class="k-a2 k-fl"><rect x="60" y="72" width="78" height="10" rx="5" class="k-ink"/><rect x="60" y="87" width="60" height="10" rx="5" class="k-ink"/><rect x="60" y="104" width="72" height="5" rx="2.5" class="k-sand"/><rect x="60" y="114" width="50" height="5" rx="2.5" class="k-sand"/></g><g class="k-a3 k-fr"><rect x="148" y="68" width="64" height="62" rx="8" class="k-ink"/><circle cx="196" cy="84" r="8" class="k-gold-f"/><path d="M148 122l22-24 16 16 10-8 16 14v10h-64z" class="k-gold-f"/></g><g class="k-a4 k-fs"><rect x="60" y="126" width="56" height="16" rx="8" class="k-gold-f"/><text x="88" y="137.5" class="k-tiny" text-anchor="middle">Book a call</text></g><g class="k-a4 k-nomove"><rect x="60" y="150" width="152" height="6" rx="3" class="k-sand"/></g><g class="k-a5 k-fb"><rect x="196" y="82" width="58" height="100" rx="11" class="k-shade"/><rect x="196" y="78" width="58" height="100" rx="11" class="k-ink"/><rect x="201" y="86" width="48" height="84" rx="6" class="k-paper"/><rect x="206" y="92" width="24" height="5" rx="2.5" class="k-ink"/><rect x="206" y="102" width="38" height="26" rx="5" class="k-ink"/><circle cx="236" cy="110" r="4" class="k-gold-f"/><rect x="206" y="134" width="34" height="4" rx="2.0" class="k-sand"/><rect x="206" y="142" width="26" height="4" rx="2.0" class="k-sand"/><rect x="206" y="152" width="38" height="11" rx="5.5" class="k-gold-f"/></g><g class="k-a6 k-ft"><rect x="166" y="18" width="56" height="24" rx="12" class="k-shade"/><rect x="166" y="14" width="56" height="24" rx="12" class="k-ink"/><circle cx="180" cy="26" r="4.5" class="k-gold-f k-pulse"/><text x="190" y="29.6" class="k-on-ink">Live</text></g></svg></span>
            <h3>Website design and development</h3><p>Fast, good-looking sites built to turn visitors into bookings. Ruth’s clinic site went live in about a week.</p>
            <ul><li>WordPress</li><li>Landing pages</li><li>Booking flows</li></ul>
            <a class="go" href="/web-design-services/">See web design <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div></div></li>
        <li class="svc"><button class="svc-btn" type="button" aria-expanded="false">E-commerce management<span class="num">06</span></button>
          <div class="svc-body"><div><span class="scene sc-shop" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice" focusable="false"><circle cx="30" cy="10" r="88" class="k-hi"/><circle cx="284" cy="196" r="70" class="k-ring"/><g class="k-a1 k-fb k-p1"><rect x="50" y="28" width="60" height="84" rx="10" class="k-shade"/><rect x="50" y="24" width="60" height="84" rx="10" class="k-paper"/><rect x="56" y="30" width="48" height="44" rx="7" class="k-sand"/><rect x="64" y="40" width="20" height="26" rx="4" class="k-ink"/><path d="M68 40v-3a6 6 0 0 1 12 0v3" class="k-ln k-thin"/><rect x="56" y="82" width="40" height="6" rx="3" class="k-ink"/><rect x="56" y="93" width="24" height="6" rx="3" class="k-sand"/></g><g class="k-a1 k-fb k-p2"><rect x="120" y="28" width="60" height="84" rx="10" class="k-shade"/><rect x="120" y="24" width="60" height="84" rx="10" class="k-paper"/><rect x="126" y="30" width="48" height="44" rx="7" class="k-sand"/><circle cx="150" cy="52" r="13" class="k-ink"/><circle cx="150" cy="52" r="6" class="k-gold-f"/><rect x="126" y="82" width="40" height="6" rx="3" class="k-ink"/><rect x="126" y="93" width="24" height="6" rx="3" class="k-sand"/></g><g class="k-a1 k-fb k-p3"><rect x="190" y="28" width="60" height="84" rx="10" class="k-shade"/><rect x="190" y="24" width="60" height="84" rx="10" class="k-paper"/><rect x="196" y="30" width="48" height="44" rx="7" class="k-sand"/><path d="M206 44l8-5h12l8 5-4 7-4-2v17h-12v-17l-4 2z" class="k-ink"/><rect x="196" y="82" width="40" height="6" rx="3" class="k-ink"/><rect x="196" y="93" width="24" height="6" rx="3" class="k-sand"/></g><g class="k-a2 k-fs"><circle cx="106" cy="30" r="9" class="k-ink"/><path d="M102 30h8M106 26v8" class="k-ln k-ln-g k-thin"/></g><g class="k-a3 k-fs"><circle cx="176" cy="30" r="9" class="k-ink"/><path d="M172 30h8M176 26v8" class="k-ln k-ln-g k-thin"/></g><g class="k-a4 k-fs"><circle cx="246" cy="30" r="9" class="k-ink"/><path d="M242 30h8M246 26v8" class="k-ln k-ln-g k-thin"/></g><g class="k-a1 k-nomove"><rect x="50" y="126" width="200" height="44" rx="12" class="k-shade"/><rect x="50" y="122" width="200" height="44" rx="12" class="k-ink"/><path d="M64 136h4l4 13h14l3-9H70" class="k-ln k-ln-g k-thin"/><circle cx="74" cy="154" r="2" class="k-gold-f"/><circle cx="84" cy="154" r="2" class="k-gold-f"/><rect x="100" y="147" width="138" height="6" rx="3" class="k-track"/></g><g class="k-fill"><rect x="100" y="147" width="138" height="6" rx="3" class="k-gold-f"/></g><g class="k-a5 k-nomove"><text x="100" y="140" class="k-on-ink">Order placed</text></g><g class="k-a6 k-fs"><circle cx="232" cy="136" r="7" class="k-gold-f"/><path d="M228.6 136.4 l3.5 3.5 l7 -8" class="k-ln k-thin" pathLength="1"/></g><g class="k-a4 k-fs k-badge"><circle cx="88" cy="132" r="7" class="k-gold-f"/><text x="88" y="135.6" class="k-tiny" text-anchor="middle">3</text></g></svg></span>
            <h3>E-commerce management</h3><p>We run your Shopify, Etsy or WooCommerce store day to day: listings, product photos, promotions and email.</p>
            <ul><li>Shopify</li><li>Etsy</li><li>WooCommerce</li></ul>
            <a class="go" href="/ecommerce-development-services/">See e-commerce <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div></div></li>
      </ul>
    </div>
  <div class="more rv">
      <p>We also do email marketing, SMS marketing, content marketing, branding and logo design, UI and UX design, app development and software development.</p>
      <a class="go" href="/services/">See all services <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
    </div>
  </div>
</section>

<section id="process" class="steps-tight">
  <div class="wrap">
    <div class="head rv">
      <h2>From first call to first leads in three steps.</h2>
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
          <span class="n">1</span><h3>Free audit call</h3><p>In 30 minutes we walk you through your Growth Audit of your SEO, social media, website and business profiles. The written report follows.</p></li>
        <li class="jstep">
          <svg class="mini" viewBox="0 0 160 96" aria-hidden="true"><rect class="sheet" x="36" y="4" width="88" height="88" rx="8"/><line class="ln" x1="50" y1="24" x2="110" y2="24"/><line class="ln" x1="50" y1="40" x2="98" y2="40"/><line class="ln" x1="50" y1="56" x2="106" y2="56"/><rect class="tagr" x="84" y="66" width="56" height="22" rx="6"/></svg>
          <span class="n">2</span><h3>A plan and a quote</h3><p>A written plan: what we would do first, what it costs and what result to expect.</p></li>
        <li class="jstep">
          <svg class="mini" viewBox="0 0 160 96" aria-hidden="true"><path class="axis" d="M14 8V86H150"/><path class="trend" pathLength="1" d="M22 74 L52 62 L78 68 L108 38 L140 16"/><circle class="tip" cx="140" cy="16" r="7"/></svg>
          <span class="n">3</span><h3>Launch and report</h3><p>We build and run it. Each month one report shows calls, bookings and what each one cost.</p></li>
      </ol>
    </div>
  </div>
</section>

<section id="pricing">
  <div class="wrap">
    <div class="head rv">
      <h2>Three ways to work with us.</h2>
      <p class="lede">Each one starts with the free audit call and a written quote, so you see the cost before you commit.</p>
    </div>
    <div class="pk rv" id="pk" data-plan="1">
      <div class="pk-left">
        <div class="seg" role="group" aria-label="Choose a package">
          <span class="seg-pill" aria-hidden="true"></span>
          <button type="button" aria-pressed="false">One service</button>
          <button type="button" aria-pressed="true">Growth</button>
          <button type="button" aria-pressed="false">Growth with AI</button>
        </div>
        <div class="pk-panel"><h3>One service</h3><p>Pick the one thing you need most, such as ads, SEO or social media, and we run it for you.</p><a class="btn btn-gold" href="#book">Start with one service <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
        <div class="pk-panel on"><h3>Growth</h3><p>Ads, SEO and social media run together by one team, so each one feeds the others.</p><a class="btn btn-gold" href="#book">Book a free audit call <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
        <div class="pk-panel"><h3>Growth with AI</h3><p>Everything in Growth, plus AI agents on your phone, chat and follow-up.</p><a class="btn btn-gold" href="#book">Add AI agents <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
      </div>
      <ul class="mods" aria-label="What each package includes"><li class="on" data-min="1" data-core="0" style="--k:0">Ads</li><li class="on" data-min="1" data-core="1" style="--k:1">SEO</li><li class="on" data-min="1" data-core="2" style="--k:2">Social media</li><li class="on" data-min="1" style="--k:3">Google Business Profile</li><li class="on" data-min="1" style="--k:4">Call and booking tracking</li><li class="on" data-min="0" style="--k:5">Monthly report</li><li class="on" data-min="1" style="--k:6">Monthly review call</li><li class="on" data-min="0" style="--k:7">One point of contact</li><li class="" data-min="2" style="--k:8">AI receptionist</li><li class="" data-min="2" style="--k:9">Website chat agent</li><li class="" data-min="2" style="--k:10">Follow-up and review requests</li><li class="" data-min="2" style="--k:11">CRM setup</li></ul>
    </div>
    <div class="pledge rv">
      <div class="pledge-head"><img src="/assets/img/mark-dark.webp" alt="" width="400" height="465" loading="lazy"><h3>What we guarantee</h3></div>
      <ul class="pledges">
        <li><b>No long contract</b><span>Cancel with 30 days’ notice.</span></li>
        <li><b>An honest audit</b><span>If your audit doesn’t show at least three fixes worth making, we’ll tell you so.</span></li>
        <li><b>A timeline in writing</b><span>Dates for our part and for what we need from you. If anything on our side slips, you hear it from us first.</span></li>
      </ul>
    </div>
  </div>
</section>

<section class="faq" id="faq" style="padding-top:0">
  <div class="wrap">
    <div class="head rv">
      <h2>What owners ask before they book.</h2>
    </div>
    <div class="acc rv" id="acc">
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f1" id="q1">What happens on the free audit call?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f1" role="region" aria-labelledby="q1"><div class="acc-inner"><p>We audit your SEO, social media, website and business profiles, and walk you through what we found in 30 minutes. Afterwards you get the full audit as a written report, yours to keep whether or not you hire us.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f2" id="q2">How much does it cost?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f2" role="region" aria-labelledby="q2"><div class="acc-inner"><p>It depends on how many services you need and how competitive your area is. Most businesses start with one or two services. You get a written quote after the audit call, before you commit to anything.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f3" id="q3">How soon will I see results?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f3" role="region" aria-labelledby="q3"><div class="acc-inner"><p>Ads and AI agents can start producing leads in the first few weeks, because they work on demand that already exists. SEO takes longer, usually three to six months, depending on your market and where your site is starting from.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f4" id="q4">Do you only work with Houston businesses?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f4" role="region" aria-labelledby="q4"><div class="acc-inner"><p>No. We’re based in Houston and know the Texas market well, and we work with businesses across the United States.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f5" id="q5">Will an AI agent sound like a robot?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f5" role="region" aria-labelledby="q5"><div class="acc-inner"><p>You approve the wording and tone before it goes live. The agent tells people it is an assistant, sticks to the questions you’ve approved, and hands the conversation to your team whenever a customer asks for a person.</p></div></div></div>
      <div class="acc-item"><h3><button class="acc-btn" aria-expanded="false" aria-controls="f6" id="q6">What do you need from me to start?<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7.5l6 5 6-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></button></h3>
        <div class="acc-panel" id="f6" role="region" aria-labelledby="q6"><div class="acc-inner"><p>Access to your Google Business Profile, website and ad accounts, plus about an hour of your time in the first week so we can learn how your business runs. After that we handle the work and you approve it.</p></div></div></div>
    </div>
  </div>
</section>

<?php require KEACH_INC . '/book.php'; ?>
</main>

<?php require KEACH_INC . '/footer.php'; ?>
