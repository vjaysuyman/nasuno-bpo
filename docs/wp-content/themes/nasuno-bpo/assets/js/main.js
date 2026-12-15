(function(){
    const ambientVideos=document.querySelectorAll('.ambient-background-video');
    const dataConnection=navigator.connection||navigator.mozConnection||navigator.webkitConnection;
    const reducedMotion=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const smallScreen=window.matchMedia('(max-width: 700px)').matches;
    if(!reducedMotion&&!smallScreen&&!(dataConnection&&dataConnection.saveData)){
        ambientVideos.forEach(video=>{
            const source=video.querySelector('source[data-src]');
            if(!source) return;
            source.src=source.dataset.src;
            source.removeAttribute('data-src');
            video.autoplay=true;
            video.load();
            const playback=video.play();
            if(playback&&playback.catch) playback.catch(()=>{});
        });
    }
    const button=document.querySelector('.menu-toggle');
    const nav=document.querySelector('.primary-navigation');
    const header=document.querySelector('#site-header');
    const backdrop=document.querySelector('#menu-backdrop');
    const megaMenu=document.querySelector('#mega-menu');
    const dropdownToggles=Array.from(document.querySelectorAll('.nav-dropdown-toggle'));
    const desktopToggles=Array.from(document.querySelectorAll('.desktop-mega-toggle'));
    const dropdownItems=Array.from(document.querySelectorAll('.menu-item-has-children'));
    const megaPanels=Array.from(document.querySelectorAll('[data-menu-panel]'));
    const themeToggle=document.querySelector('#theme-toggle');
    const desktopMode=window.matchMedia('(min-width: 901px)');
    let activeMega=null, closeTimer=null;

    if(themeToggle){
        const root=document.documentElement;
        const syncThemeControl=function(){
            const dark=root.classList.contains('nasuno-dark');
            themeToggle.setAttribute('aria-checked',String(dark));
            themeToggle.setAttribute('aria-label','Dark mode');
            themeToggle.setAttribute('title',dark?'Switch to light mode':'Switch to dark mode');
        };
        syncThemeControl();
        themeToggle.addEventListener('click',function(){
            const dark=!root.classList.contains('nasuno-dark');
            root.classList.toggle('nasuno-dark',dark);
            syncThemeControl();
            try{localStorage.setItem('nasuno-color-mode',dark?'dark':'light');}catch(e){}
        });
    }

    function setBackdrop(open){
        if(!backdrop) return;
        backdrop.classList.toggle('is-active',open);
        backdrop.setAttribute('aria-hidden',String(!open));
        document.body.classList.toggle('navigation-open',open);
    }
    function closeMega(){
        if(!megaMenu) return;
        activeMega=null;
        megaMenu.classList.remove('is-open');
        megaMenu.setAttribute('aria-hidden','true');
        megaPanels.forEach(panel=>{panel.classList.remove('is-active');panel.setAttribute('aria-hidden','true');});
        desktopToggles.forEach(toggle=>toggle.setAttribute('aria-expanded','false'));
        setBackdrop(false);
    }
    function openMega(name){
        if(!megaMenu||!desktopMode.matches) return;
        window.clearTimeout(closeTimer);
        activeMega=name;
        megaPanels.forEach(panel=>{
            const selected=panel.dataset.menuPanel===name;
            panel.classList.toggle('is-active',selected);
            panel.setAttribute('aria-hidden',String(!selected));
        });
        desktopToggles.forEach(toggle=>toggle.setAttribute('aria-expanded',String(toggle.dataset.menuToggle===name)));
        megaMenu.classList.add('is-open');
        megaMenu.setAttribute('aria-hidden','false');
        setBackdrop(true);
    }
    function closeMobile(){
        if(!nav||!button) return;
        nav.classList.remove('is-open');
        button.setAttribute('aria-expanded','false');
        button.setAttribute('aria-label','Open navigation');
        dropdownItems.forEach(item=>item.classList.remove('is-submenu-open'));
        dropdownToggles.forEach(toggle=>toggle.setAttribute('aria-expanded','false'));
        setBackdrop(false);
    }

    if(button&&nav){
        button.addEventListener('click',function(){
            const open=this.getAttribute('aria-expanded')!=='true';
            if(open) closeMega();
            this.setAttribute('aria-expanded',String(open));
            this.setAttribute('aria-label',open?'Close navigation':'Open navigation');
            nav.classList.toggle('is-open',open);
            if(!open){
                dropdownItems.forEach(item=>item.classList.remove('is-submenu-open'));
                dropdownToggles.forEach(toggle=>toggle.setAttribute('aria-expanded','false'));
            }
            setBackdrop(open);
        });
        nav.addEventListener('click',function(event){
            if(event.target.closest('a')&&!desktopMode.matches) closeMobile();
        });
    }
    desktopToggles.forEach(toggle=>{
        toggle.addEventListener('pointerenter',()=>openMega(toggle.dataset.menuToggle));
        toggle.addEventListener('focus',()=>openMega(toggle.dataset.menuToggle));
        toggle.addEventListener('click',()=>openMega(toggle.dataset.menuToggle));
    });
    if(header){
        header.addEventListener('pointerenter',()=>window.clearTimeout(closeTimer));
        header.addEventListener('pointerleave',event=>{
            if(desktopMode.matches&&!header.contains(event.relatedTarget)) closeTimer=window.setTimeout(closeMega,140);
        });
    }
    dropdownToggles.forEach(toggle=>toggle.addEventListener('click',function(){
        if(desktopMode.matches) return;
        const item=this.closest('.menu-item-has-children');
        const expanded=this.getAttribute('aria-expanded')==='true';
        dropdownItems.forEach(other=>{
            if(other!==item){
                other.classList.remove('is-submenu-open');
                const otherToggle=other.querySelector('.nav-dropdown-toggle');
                if(otherToggle) otherToggle.setAttribute('aria-expanded','false');
            }
        });
        this.setAttribute('aria-expanded',String(!expanded));
        item.classList.toggle('is-submenu-open',!expanded);
    }));
    if(backdrop){
        backdrop.addEventListener('click',()=>{closeMega();closeMobile();});
        backdrop.addEventListener('pointerenter',()=>{if(desktopMode.matches) closeMega();});
    }
    document.addEventListener('click',event=>{
        if(header&&!header.contains(event.target)){closeMega();closeMobile();}
    });
    document.addEventListener('keydown',event=>{
        if(event.key==='Escape'){
            const focusedToggle=desktopToggles.find(toggle=>toggle.getAttribute('aria-expanded')==='true');
            closeMega();
            closeMobile();
            if(focusedToggle) focusedToggle.focus();
        }
    });
    desktopMode.addEventListener('change',event=>{
        closeMega();
        if(event.matches) closeMobile();
    });
    const revealItems=document.querySelectorAll('.hero-grid > *, .section-heading, .service-card, .about-grid > *, .benefit-grid article, .cta-inner > *');
    if('IntersectionObserver' in window&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
        const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{
            if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}
        }),{threshold:.12});
        revealItems.forEach((item,index)=>{item.classList.add('reveal');item.style.transitionDelay=(index%4)*70+'ms';observer.observe(item);});
    }
    const panel=document.querySelector('.about-scroll-panel');
    const chapters=panel&&panel.querySelectorAll('.about-chapter');
    const chapterLinks=document.querySelectorAll('.about-toc a');
    if(panel&&chapters&&'IntersectionObserver' in window){
        const chapterObserver=new IntersectionObserver(entries=>entries.forEach(entry=>{
            if(entry.isIntersecting){
                chapterLinks.forEach(link=>{
                    if(link.hash==='#'+entry.target.id) link.setAttribute('aria-current','location');
                    else link.removeAttribute('aria-current');
                });
            }
        }),{root:panel,threshold:.35});
        chapters.forEach(chapter=>chapterObserver.observe(chapter));
    }
    const mapModal=document.querySelector('.map-modal');
    if(mapModal){
        const closeButton=mapModal.querySelector('.map-modal-close');
        const mapFrame=mapModal.querySelector('.map-modal-frame');
        let previousFocus=null;
        const focusGuard=function(event){
            if(!mapModal.hidden&&!mapModal.contains(event.target)) closeButton.focus();
        };
        const closeMap=function(){
            mapModal.hidden=true;
            mapModal.setAttribute('aria-hidden','true');
            document.removeEventListener('focusin',focusGuard,true);
            document.body.classList.remove('map-modal-open');
            if(mapFrame) mapFrame.removeAttribute('src');
            if(previousFocus) previousFocus.focus();
        };
        document.querySelectorAll('[data-map-modal]').forEach(trigger=>trigger.addEventListener('click',function(event){
            event.preventDefault();
            previousFocus=this;
            mapModal.hidden=false;
            mapModal.setAttribute('aria-hidden','false');
            document.body.classList.add('map-modal-open');
            if(mapFrame&&!mapFrame.getAttribute('src')) mapFrame.setAttribute('src',mapFrame.dataset.mapSrc);
            document.addEventListener('focusin',focusGuard,true);
            closeButton.focus();
        }));
        closeButton.addEventListener('click',closeMap);
        mapModal.addEventListener('click',event=>{if(event.target===mapModal) closeMap();});
        mapModal.addEventListener('keydown',event=>{
            if(event.key==='Escape'){event.preventDefault();closeMap();return;}
            if(event.key!=='Tab') return;
            const focusable=Array.from(mapModal.querySelectorAll('a[href],button:not([disabled]),iframe')).filter(node=>!node.hidden);
            const first=focusable[0],last=focusable[focusable.length-1];
            if(!first) return;
            if(event.shiftKey&&(document.activeElement===first||!mapModal.contains(document.activeElement))){event.preventDefault();last.focus();}
            else if(!event.shiftKey&&(document.activeElement===last||!mapModal.contains(document.activeElement))){event.preventDefault();first.focus();}
        });
    }
    const serviceModal=document.querySelector('#service-details-modal');
    if(serviceModal){
        const triggers=document.querySelectorAll('.service-modal-trigger');
        const closeButton=serviceModal.querySelector('.service-modal-close');
        const modalImage=serviceModal.querySelector('.service-modal-image img');
        const modalEyebrow=serviceModal.querySelector('#service-modal-eyebrow');
        const modalTitle=serviceModal.querySelector('#service-modal-title');
        const modalDescription=serviceModal.querySelector('#service-modal-description');
        const modalAudience=serviceModal.querySelector('#service-modal-audience');
        const modalContent=serviceModal.querySelector('.service-modal-content');
        const modalList=serviceModal.querySelector('#service-modal-list');
        const modalCta=serviceModal.querySelector('.service-modal-content .button');
        let lastTrigger=null, closeTimer=null;
        const closeServiceModal=function(){
            if(serviceModal.hidden) return;
            serviceModal.classList.remove('is-visible');
            document.body.classList.remove('service-modal-open');
            window.clearTimeout(closeTimer);
            closeTimer=window.setTimeout(()=>{
                serviceModal.hidden=true;
                modalImage.removeAttribute('src');
                if(lastTrigger) lastTrigger.focus();
            },window.matchMedia('(prefers-reduced-motion: reduce)').matches?0:220);
        };
        const openServiceModal=function(card){
            lastTrigger=card;
            const image=card.querySelector('.service-feature-image img');
            modalImage.src=image.currentSrc||image.src;
            modalImage.alt=image.alt;
            modalEyebrow.textContent=card.querySelector('.service-image-tag').textContent;
            modalTitle.textContent=card.querySelector('h2').textContent;
            const contactUrl=new URL(modalCta.href,window.location.href);
            contactUrl.searchParams.set('service',modalTitle.textContent);
            modalCta.href=contactUrl.toString();
            const expandedDescription=card.querySelector('.service-modal-expanded');
            const audience=card.querySelector('.service-modal-audience');
            modalDescription.textContent=expandedDescription?expandedDescription.textContent:card.querySelector('.service-feature-card>p').textContent;
            modalAudience.textContent=audience?audience.textContent:'';
            modalList.replaceChildren(...Array.from(card.querySelectorAll('.service-modal-points li'),item=>{
                const li=document.createElement('li'); li.textContent=item.textContent; return li;
            }));
            modalContent.scrollTop=0;
            window.clearTimeout(closeTimer);
            serviceModal.hidden=false;
            document.body.classList.add('service-modal-open');
            requestAnimationFrame(()=>serviceModal.classList.add('is-visible'));
            closeButton.focus();
        };
        triggers.forEach(card=>{
            card.addEventListener('click',()=>openServiceModal(card));
            card.addEventListener('keydown',event=>{
                if(event.key==='Enter'||event.key===' '){event.preventDefault();openServiceModal(card);}
            });
        });
        closeButton.addEventListener('click',closeServiceModal);
        serviceModal.addEventListener('click',event=>{if(event.target===serviceModal) closeServiceModal();});
        serviceModal.addEventListener('keydown',event=>{
            if(event.key==='Escape'){event.preventDefault();closeServiceModal();return;}
            if(event.key==='Tab'){
                const focusable=Array.from(serviceModal.querySelectorAll('a[href],button:not([disabled])')).filter(node=>!node.hidden&&node.getAttribute('aria-hidden')!=='true');
                const first=focusable[0],last=focusable[focusable.length-1];
                if(!first) return;
                if(event.shiftKey&&(document.activeElement===first||!serviceModal.contains(document.activeElement))){event.preventDefault();last.focus();}
                else if(!event.shiftKey&&(document.activeElement===last||!serviceModal.contains(document.activeElement))){event.preventDefault();first.focus();}
            }
        });
    }
})();
