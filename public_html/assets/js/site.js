(function(){
  var root=document.documentElement, reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $=function(s,c){return (c||document).querySelector(s)}, $$=function(s,c){return [].slice.call((c||document).querySelectorAll(s))};
  var hasIO='IntersectionObserver' in window;

  // split the headline into words before the entrance runs
  var h1=$('#h1'), n=0;
  if(h1)(function split(node){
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

  // scroll-linked: header shadow, progress bar, mobile bar, process line, band reveal
  var header=$('header.site'), bar=$('#progress'), mbar=$('#mbar'), book=$('#book'), clips=$$('.clip'), tick=false;
  var journey=$('#journey'), jp=$('#jp'), jdot=$('#jdot'), jsteps=$$('.jstep'), jlen=jp?jp.getTotalLength():0, jat=[.17,.5,.83];
  if(jp) jp.style.strokeDasharray=jlen;
  function onScroll(){
    tick=false;
    var y=window.scrollY, vh=innerHeight, h=document.documentElement.scrollHeight-vh;
    if(header) header.classList.toggle('stuck',y>8);
    if(bar) bar.style.transform='scaleX('+(h>0?Math.min(1,y/h):0)+')';
    if(mbar) mbar.classList.toggle('show',y>520 && (!book || book.getBoundingClientRect().top>vh*0.6));
    if(journey && innerWidth>820){
      var r=journey.getBoundingClientRect(), jpr=reduce?1:Math.max(0,Math.min(1,(vh*0.82-r.top)/(vh*0.6)));
      jp.style.strokeDashoffset=jlen*(1-jpr);
      var pt=jp.getPointAtLength(jlen*jpr);jdot.setAttribute('cx',pt.x);jdot.setAttribute('cy',pt.y);
      jsteps.forEach(function(st,i){st.classList.toggle('on',jpr>=jat[i])});
    }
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
  if(nav && mb){
    var setMenu=function(o){nav.classList.toggle('open',o);mb.setAttribute('aria-expanded',o);mb.setAttribute('aria-label',o?'Close menu':'Open menu')};
    mb.addEventListener('click',function(){setMenu(!nav.classList.contains('open'))});
    $$('a',nav).forEach(function(a){a.addEventListener('click',function(){setMenu(false)})});
  }

  // services menu: opens on hover, on its button, or with the keyboard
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
  if(hasIO && !reduce){
    var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{rootMargin:'0px 0px -8% 0px',threshold:.08});
    rv.forEach(function(el){io.observe(el)});
  } else rv.forEach(function(el){el.classList.add('in')});

  // process steps on small screens light up as they reach the middle of the screen
  if(jsteps.length){
    if(hasIO && !reduce){
      var jo=new IntersectionObserver(function(es){if(innerWidth>820)return;es.forEach(function(e){if(e.isIntersecting)e.target.classList.add('on')})},{rootMargin:'-30% 0px -30% 0px'});
      jsteps.forEach(function(s){jo.observe(s)});
    } else jsteps.forEach(function(s){s.classList.add('on')});
  }

  // scenes play only while they are on screen; the hero scene has a pause button
  if(matchMedia('(hover: none)').matches) $$('.rel').forEach(function(c){c.setAttribute('data-play','')});
  var players=$$('[data-play]');
  if(hasIO && !reduce){
    var po=new IntersectionObserver(function(es){es.forEach(function(e){if(!e.target.dataset.paused)e.target.classList.toggle('playing',e.isIntersecting)})},{threshold:.25});
    players.forEach(function(p){po.observe(p)});
  }
  $$('.sv-pause').forEach(function(b){
    var host=b.closest('[data-play]');
    if(reduce){b.hidden=true;return}
    b.addEventListener('click',function(){
      var paused=b.getAttribute('aria-pressed')!=='true';
      b.setAttribute('aria-pressed',paused);b.setAttribute('aria-label',paused?'Play the animation':'Pause the animation');
      host.dataset.paused=paused?'1':'';host.classList.toggle('playing',!paused);
    });
  });

  // "what's included" board: tiles light up in order when the board scrolls into view
  $$('.incl').forEach(function(board){
    var tiles=$$('.mods li',board);
    if(!hasIO || reduce) return;
    tiles.forEach(function(t){t.classList.remove('on')});
    var bo=new IntersectionObserver(function(es){if(es[0].isIntersecting){tiles.forEach(function(t){t.classList.add('on')});bo.disconnect()}},{threshold:.25});
    bo.observe($('.mods',board));
  });

  // AI story: pinned on wide screens (scroll sets the stage), autoplay on small ones
  var beats=$$('#beats li'), items=$$('#chat > *'), timers=[];
  if(beats.length && items.length){
    var wide=matchMedia('(min-width:901px)');
    var setStage=function(s){items.forEach(function(el){el.classList.toggle('on',+el.dataset.at<=s)});beats.forEach(function(b){b.classList.toggle('on',+b.dataset.stage===s)})};
    var autoplay=function(){timers.forEach(clearTimeout);timers=[];items.forEach(function(i){i.classList.remove('on')});items.forEach(function(el,i){timers.push(setTimeout(function(){el.classList.add('on')},350+i*1000))})};
    if(reduce || !hasIO){items.forEach(function(i){i.classList.add('on')});beats.forEach(function(b){b.classList.add('on')})}
    else{
      setStage(-1);
      var so=new IntersectionObserver(function(es){if(!wide.matches)return;es.forEach(function(e){if(e.isIntersecting)setStage(+e.target.dataset.stage)})},{rootMargin:'-45% 0px -45% 0px'});
      beats.forEach(function(b){so.observe(b)});
      var co=new IntersectionObserver(function(es){if(es[0].isIntersecting && !wide.matches){beats.forEach(function(b){b.classList.add('on')});autoplay();co.disconnect()}},{threshold:.4});
      co.observe($('.device'));
    }
    var rp=$('#replay'); if(rp) rp.addEventListener('click',autoplay);
  }

  // FAQ accordion
  $$('.acc-btn').forEach(function(b){b.addEventListener('click',function(){var o=b.getAttribute('aria-expanded')!=='true';b.setAttribute('aria-expanded',o);b.closest('.acc-item').classList.toggle('open',o)})});

  // video modal
  var modal=$('#modal'), player=$('#player'), last=null;
  if(modal && player){
    var openV=function(btn){last=btn;player.poster=btn.dataset.poster||'';player.src=btn.dataset.video;modal.hidden=false;void modal.offsetWidth;modal.classList.add('open');$('#modalX').focus();var p=player.play();if(p&&p.catch)p.catch(function(){})};
    var closeV=function(){if(!modal.classList.contains('open'))return;modal.classList.remove('open');player.pause();setTimeout(function(){modal.hidden=true;player.removeAttribute('src');player.load()},260);if(last)last.focus()};
    $$('[data-video]').forEach(function(b){b.addEventListener('click',function(){openV(b)})});
    $('#modalX').addEventListener('click',closeV);
    modal.addEventListener('click',function(e){if(e.target===modal)closeV()});
    addEventListener('keydown',function(e){if(e.key==='Escape')closeV()});
  }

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

(function(){
  var reduce=matchMedia('(prefers-reduced-motion: reduce)').matches, hasIO='IntersectionObserver' in window;
  var $$=function(s,c){return [].slice.call((c||document).querySelectorAll(s))};

  // packages board: choose one of three; the modules it includes light up
  var board=document.getElementById('pk');
  if(board){
    var tabs=$$('.seg button',board), panels=$$('.pk-panel',board), mods=$$('.mods li',board), plan=1, coreAt=0, manual=false, cycle=null;
    var paint=function(){mods.forEach(function(m){var min=+m.dataset.min, core=m.dataset.core;m.classList.toggle('on',plan===0?(core!==undefined?+core===coreAt:min===0):min<=plan)})};
    var setPlan=function(i){plan=i;board.setAttribute('data-plan',i);tabs.forEach(function(t,k){t.setAttribute('aria-pressed',k===i)});panels.forEach(function(p,k){p.classList.toggle('on',k===i)});paint()};
    tabs.forEach(function(t,i){t.addEventListener('click',function(){manual=true;setPlan(i)})});
    if(!reduce){
      setInterval(function(){if(plan===0){coreAt=(coreAt+1)%3;paint()}},1500);
      if(hasIO) new IntersectionObserver(function(es){
        clearInterval(cycle);
        if(es[0].isIntersecting) cycle=setInterval(function(){if(!manual)setPlan((plan+1)%3)},4800);
      },{threshold:.4}).observe(board);
    }
  }

  // ratings: the score counts up when it scrolls into view
  var nums=$$('.num[data-count]');
  if(nums.length && hasIO && !reduce){
    var co=new IntersectionObserver(function(es){es.forEach(function(e){
      if(!e.isIntersecting) return;
      co.unobserve(e.target);
      var el=e.target, to=parseFloat(el.dataset.count), t0=null;
      var step=function(t){if(!t0)t0=t;var k=Math.min(1,(t-t0)/900), v=to*(1-Math.pow(1-k,3));el.textContent=v.toFixed(1);if(k<1)requestAnimationFrame(step);else el.textContent=el.dataset.count};
      el.textContent='0.0';requestAnimationFrame(step);
    })},{threshold:.6});
    nums.forEach(function(n){co.observe(n)});
  }
})();
