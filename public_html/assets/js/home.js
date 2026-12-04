(function(){
  var root=document.documentElement, reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $=function(s,c){return (c||document).querySelector(s)}, $$=function(s,c){return [].slice.call((c||document).querySelectorAll(s))};

  // split the headline into words before the entrance runs
  var h1=$('#h1'), n=0;
  (function split(node){
    [].slice.call(node.childNodes).forEach(function(c){
      if(c.nodeType===3){
        var frag=document.createDocumentFragment();
        c.textContent.split(/(\s+)/).forEach(function(t){
          if(!t)return;
          if(/^\s+$/.test(t)){frag.appendChild(document.createTextNode(' '));return}
          var s=document.createElement('span');s.className='w';s.style.setProperty('--n',n++);s.textContent=t;frag.appendChild(s);
        });
        node.replaceChild(frag,c);
      } else if(c.nodeType===1) split(c);
    });
  })(h1);
  root.classList.add('js');

  // scroll-linked: header, progress, mobile bar, hero parallax, step rail, band reveal
  var header=$('header.site'), bar=$('#progress'), mbar=$('#mbar'), stage=$('#stage'), book=$('#book'), clips=$$('.clip'), tick=false;
  var journey=$('#journey'), jp=$('#jp'), jdot=$('#jdot'), jsteps=$$('.jstep'), jlen=jp.getTotalLength(), jat=[.17,.5,.83];
  jp.style.strokeDasharray=jlen;
  function onScroll(){
    tick=false;
    var y=window.scrollY, vh=innerHeight, h=document.documentElement.scrollHeight-vh;
    header.classList.toggle('stuck',y>8);
    bar.style.transform='scaleX('+(h>0?Math.min(1,y/h):0)+')';
    mbar.classList.toggle('show',y>520 && book.getBoundingClientRect().top>vh*0.6);
    if(innerWidth>820){var r=journey.getBoundingClientRect(), jpr=reduce?1:Math.max(0,Math.min(1,(vh*0.82-r.top)/(vh*0.6)));
      jp.style.strokeDashoffset=jlen*(1-jpr);var pt=jp.getPointAtLength(jlen*jpr);jdot.setAttribute('cx',pt.x);jdot.setAttribute('cy',pt.y);
      jsteps.forEach(function(st,i){st.classList.toggle('on',jpr>=jat[i])});}
    if(!reduce) clips.forEach(function(el){
      var t=el.getBoundingClientRect().top, k=Math.max(0,Math.min(1,(t-vh*0.25)/(vh*0.75)));
      el.style.setProperty('--inset',(k*Math.min(40,innerWidth*0.03)).toFixed(1)+'px');
      el.style.setProperty('--round',(k*36).toFixed(1)+'px');
    });
  }
  addEventListener('scroll',function(){if(!tick){tick=true;requestAnimationFrame(onScroll)}},{passive:true});
  addEventListener('resize',onScroll); onScroll();

  // mobile menu
  var nav=$('#nav'), mb=$('#menuBtn');
  function setMenu(o){nav.classList.toggle('open',o);mb.setAttribute('aria-expanded',o);mb.setAttribute('aria-label',o?'Close menu':'Open menu')}
  mb.addEventListener('click',function(){setMenu(!nav.classList.contains('open'))});
  $$('a',nav).forEach(function(a){a.addEventListener('click',function(){setMenu(false)})});

  // process steps on small screens light up as they reach the middle of the screen
  if('IntersectionObserver' in window && !reduce){
    var jo=new IntersectionObserver(function(es){if(innerWidth>820)return;es.forEach(function(e){if(e.isIntersecting)e.target.classList.add('on')})},{rootMargin:'-30% 0px -30% 0px'});
    jsteps.forEach(function(st){jo.observe(st)});
  } else jsteps.forEach(function(st){st.classList.add('on')});

  // packages: choose one of three; the modules it includes light up
  var pk=$('#pk'), ptabs=$$('.seg button',pk), ppanels=$$('.pk-panel',pk), pmods=$$('.mods li',pk), plan=1, corePick=0, pkManual=false, pkTimer=null;
  function paintMods(){pmods.forEach(function(m){var min=+m.dataset.min, core=m.dataset.core;m.classList.toggle('on',plan===0?(core!==undefined?+core===corePick:min===0):min<=plan)})}
  function setPlan(i){plan=i;pk.setAttribute('data-plan',i);ptabs.forEach(function(t,k){t.setAttribute('aria-pressed',k===i)});ppanels.forEach(function(p,k){p.classList.toggle('on',k===i)});paintMods()}
  ptabs.forEach(function(t,i){t.addEventListener('click',function(){pkManual=true;setPlan(i)})});
  if(!reduce){
    setInterval(function(){if(plan===0){corePick=(corePick+1)%3;paintMods()}},1500);
    if('IntersectionObserver' in window) new IntersectionObserver(function(es){
      clearInterval(pkTimer);
      if(es[0].isIntersecting) pkTimer=setInterval(function(){if(!pkManual)setPlan((plan+1)%3)},4800);
    },{threshold:.4}).observe(pk);
  }

  // services menu: opens on hover, on focus of its button, or on click
  var hs=$('.has-sub');
  if(hs){
    var sb=$('.sub-btn',hs), st=null;
    var setSub=function(o){hs.classList.toggle('open',o);sb.setAttribute('aria-expanded',o)};
    sb.addEventListener('click',function(){setSub(!hs.classList.contains('open'))});
    hs.addEventListener('pointerenter',function(e){if(e.pointerType==='mouse'){clearTimeout(st);setSub(true)}});
    hs.addEventListener('pointerleave',function(e){if(e.pointerType==='mouse'){st=setTimeout(function(){setSub(false)},180)}});
    hs.addEventListener('focusout',function(e){if(!hs.contains(e.relatedTarget))setSub(false)});
    addEventListener('keydown',function(e){if(e.key==='Escape'&&hs.classList.contains('open')){setSub(false);sb.focus()}});
  }

  // reveal on scroll
  var rv=$$('.rv');
  if('IntersectionObserver' in window && !reduce){
    var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{rootMargin:'0px 0px -8% 0px',threshold:.08});
    rv.forEach(function(el){io.observe(el)});
  } else rv.forEach(function(el){el.classList.add('in')});

  // hero: looping client site reel, booking toast, count up
  // hero: one client at a time (face, project, quote); cycles until someone picks
  var slides=$$('.slide',stage), picks=$$('.picker button',stage), si=0, sManual=false;
  function setSlide(i){si=i;slides.forEach(function(sl,k){sl.classList.toggle('on',k===i)});picks.forEach(function(pb,k){pb.setAttribute('aria-pressed',k===i)})}
  picks.forEach(function(pb,i){pb.addEventListener('click',function(){sManual=true;setSlide(i)})});
  stage.addEventListener('pointerenter',function(){stage.dataset.hover='1'});
  stage.addEventListener('pointerleave',function(){stage.dataset.hover=''});
  if(!reduce) setInterval(function(){if(!sManual && !stage.dataset.hover && !document.hidden && scrollY<600 && !modal.classList.contains('open'))setSlide((si+1)%slides.length)},6000);
  var c=$('#count');
  if(c && !reduce){
    var to=+c.dataset.to, t0=null; c.textContent='0';
    setTimeout(function(){requestAnimationFrame(function step(t){if(!t0)t0=t;var k=Math.min(1,(t-t0)/1400);k=1-Math.pow(1-k,4);c.textContent=Math.round(to*k).toLocaleString('en-US')+(k===1?'+':'');if(k<1)requestAnimationFrame(step)})},900);
  }

  // AI story (one screen): the conversation plays by itself when it comes into view, and the matching line beside it lights up
  var items=$$('#chat > *'), beats=$$('#beats li'), timers=[];
  var wide=matchMedia('(min-width:901px)');
  function setStage(s){items.forEach(function(el){el.classList.toggle('on',+el.dataset.at<=s)});beats.forEach(function(b){b.classList.toggle('on',+b.dataset.stage===s)})}
  function autoplay(){
    timers.forEach(clearTimeout);timers=[];setStage(-1);
    [0,1,2,3].forEach(function(st){timers.push(setTimeout(function(){setStage(st)},400+st*1700))});
  }
  if(reduce || !('IntersectionObserver' in window)){items.forEach(function(i){i.classList.add('on')});beats.forEach(function(b){b.classList.add('on')})}
  else{
    setStage(-1);
    var co=new IntersectionObserver(function(es){if(es[0].isIntersecting){autoplay();co.disconnect()}},{threshold:.5});
    co.observe($('.device'));
  }
  $('#replay').addEventListener('click',autoplay);

  // flow diagram pause
  var pipe=$('#pipe'), fb=$('#flowBtn');
  fb.addEventListener('click',function(){var on=fb.getAttribute('aria-pressed')!=='true';fb.setAttribute('aria-pressed',on);fb.textContent=on?'Play animation':'Pause animation';pipe.classList.toggle('paused',on)});
  if(reduce) fb.hidden=true;

  // services index: hover or focus on wide screens, tap to toggle on small ones
  var svcs=$$('#svc .svc');
  function pick(li,toggle){
    var was=li.classList.contains('on');
    svcs.forEach(function(s){var on=(s===li)&&!(toggle&&was);s.classList.toggle('on',on);$('.svc-btn',s).setAttribute('aria-expanded',on)});
  }
  svcs.forEach(function(li){
    var b=$('.svc-btn',li);
    b.addEventListener('click',function(){pick(li,!wide.matches)});
    b.addEventListener('focus',function(){if(wide.matches)pick(li,false)});
    li.addEventListener('pointerenter',function(e){if(wide.matches && e.pointerType==='mouse')pick(li,false)});
  });

  // reviews belt pause

  // FAQ accordion
  $$('.acc-btn').forEach(function(b){b.addEventListener('click',function(){var o=b.getAttribute('aria-expanded')!=='true';b.setAttribute('aria-expanded',o);b.closest('.acc-item').classList.toggle('open',o)})});

  // video modal
  var modal=$('#modal'), player=$('#player'), last=null;
  function openV(btn){last=btn;player.poster=btn.dataset.poster||'';player.src=btn.dataset.video;modal.hidden=false;void modal.offsetWidth;modal.classList.add('open');$('#modalX').focus();var p=player.play();if(p&&p.catch)p.catch(function(){})}
  function closeV(){if(!modal.classList.contains('open'))return;modal.classList.remove('open');player.pause();setTimeout(function(){modal.hidden=true;player.removeAttribute('src');player.load()},260);if(last)last.focus()}
  $$('[data-video]').forEach(function(b){b.addEventListener('click',function(){openV(b)})});
  $('#modalX').addEventListener('click',closeV);
  modal.addEventListener('click',function(e){if(e.target===modal)closeV()});
  addEventListener('keydown',function(e){if(e.key==='Escape')closeV()});

  // lead form: check the fields, send the details to the site's own address (it emails them to the agency),
  // then show the booking calendar in place of the form
  var form=$('#lead');
  if(form){
    var track=function(name){(window.dataLayer=window.dataLayer||[]).push({event:name})};
    var showCal=function(d){
      var base=form.getAttribute('data-calendly')||'', join=base.indexOf('?')<0?'?':'&';
      var who='name='+encodeURIComponent(d.name||'')+'&email='+encodeURIComponent(d.email||'');
      var box=document.createElement('div');box.className='handoff cal-step';
      var h=document.createElement('h3');h.textContent='Now choose a time';h.tabIndex=-1;
      var p=document.createElement('p');p.textContent='Your details are with us. Pick a slot below and your call is booked.';
      var f=document.createElement('iframe');f.title='Choose a time for your free audit call';
      f.src=base+join+who+'&hide_gdpr_banner=1&embed_type=Inline&embed_domain='+encodeURIComponent(location.hostname||'localhost');
      var a=document.createElement('a');a.className='tlink';a.href=base+join+who;a.target='_blank';a.rel='noopener';a.textContent='Calendar not showing? Open it in a new tab';
      box.appendChild(h);box.appendChild(p);box.appendChild(f);box.appendChild(a);
      form.replaceChildren(box);form.classList.remove('is-sending');h.focus({preventScroll:true});
      track('lead_submitted');
    };
    form.addEventListener('submit',function(e){
      e.preventDefault();
      var bad=null;
      $$('input[required]',form).forEach(function(inp){
        var f=inp.closest('.field'), v=inp.value.trim(), ok=v.length>1;
        if(inp.type==='tel') ok=v.replace(/\D/g,'').length>=7;
        if(inp.type==='email') ok=/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
        f.classList.toggle('bad',!ok);
        if(!ok){f.classList.remove('shake');void f.offsetWidth;f.classList.add('shake');if(!bad)bad=inp}
      });
      if(bad){bad.focus();return}
      var data=new FormData(form), d={name:data.get('name'),email:data.get('email')}, btn=$('button[type="submit"]',form), ep=form.getAttribute('action');
      if(!ep){showCal(d);return} // static preview: there is nowhere to send the details
      btn.disabled=true;form.classList.add('is-sending');
      data.append('page',location.href);
      fetch(ep,{method:'POST',body:data,headers:{'X-Requested-With':'fetch'}})
        .then(function(r){return r.json()})
        .then(function(j){
          if(j&&j.fields&&j.fields.length){
            btn.disabled=false;form.classList.remove('is-sending');
            j.fields.forEach(function(n){var i=form.elements[n];if(i&&i.closest)i.closest('.field').classList.add('bad')});
            var first=form.elements[j.fields[0]];if(first&&first.focus)first.focus();
            return;
          }
          showCal(d);
        })
        .catch(function(){showCal(d)}); // never block a booking because the email step failed
    });
    $$('input',form).forEach(function(i){i.addEventListener('input',function(){var f=i.closest('.field');if(f)f.classList.remove('bad')})});
    // Calendly tells the page when a time has been booked
    addEventListener('message',function(e){
      if(e.origin==='https://calendly.com'&&e.data&&e.data.event==='calendly.event_scheduled'){
        track('call_booked');
        var next=form.getAttribute('data-thanks');
        if(next) setTimeout(function(){location.href=next},1500);
      }
    });
  }
})();
