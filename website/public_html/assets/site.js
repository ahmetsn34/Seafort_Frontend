(() => {
  const header=document.getElementById('site-header');
  const menuButton=document.getElementById('menu-toggle');
  const nav=document.getElementById('primary-nav');
  const dropdownButtons = [...nav.querySelectorAll('.dropdown-toggle')];
  function setDropdown(button, open) {
    button.setAttribute('aria-expanded', String(open));
    const panel = document.getElementById(button.getAttribute('aria-controls'));
    panel.hidden = !open;
    return panel;
  }
  function closeDropdowns(except = null) {
    for (const button of dropdownButtons) {
      if (button !== except && button.getAttribute('aria-expanded') === 'true') setDropdown(button, false);
    }
  }
  function closeMenu() {
    closeDropdowns();
    if (!nav.classList.contains('open')) return;
    menuButton.setAttribute('aria-expanded', 'false');
    menuButton.setAttribute('aria-label', 'Open menu');
    nav.classList.remove('open');
  }
  const syncHeader=()=>header.classList.toggle('scrolled',window.scrollY>18);
  syncHeader();window.addEventListener('scroll',syncHeader,{passive:true});
  menuButton.addEventListener('click',()=>{
    const open=menuButton.getAttribute('aria-expanded')!=='true';
    menuButton.setAttribute('aria-expanded',String(open));menuButton.setAttribute('aria-label',open?'Close menu':'Open menu');nav.classList.toggle('open',open);
    if(open)nav.querySelector('a[href]')?.focus({preventScroll:true});
    else closeDropdowns();
  });
  for (const button of dropdownButtons) {
    button.addEventListener('click', () => {
      const open = button.getAttribute('aria-expanded') !== 'true';
      closeDropdowns(button);
      setDropdown(button, open);
    });
    button.addEventListener('keydown', event => {
      if (event.key !== 'ArrowDown') return;
      event.preventDefault();
      closeDropdowns(button);
      setDropdown(button, true).querySelector('a').focus();
    });
    const group = button.closest('.nav-group');
    group.addEventListener('focusout', event => {
      if (event.relatedTarget && !group.contains(event.relatedTarget)) setDropdown(button, false);
    });
  }
  document.addEventListener('click', event => {
    if (!header.contains(event.target)) closeMenu();
    else if (!event.target.closest('.nav-group')) closeDropdowns();
  });
  header.addEventListener('focusout',event=>{
    if(event.relatedTarget&&!header.contains(event.relatedTarget))closeMenu();
  });
  document.addEventListener('keydown',event=>{
    if(event.key==='Escape'){
      const active=dropdownButtons.find(button=>button.getAttribute('aria-expanded')==='true');
      if(active){closeDropdowns();active.focus();}else if(nav.classList.contains('open')){closeMenu();menuButton.focus();}
    }
  });
  nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',closeMenu));
  window.matchMedia('(min-width:1181px)').addEventListener('change', event => {
    const focused = document.activeElement;
    closeMenu();
    if (!event.matches && nav.contains(focused)) menuButton.focus();
    else if (event.matches && focused === menuButton) nav.querySelector('a[href]').focus();
  });

  const tabs=[...document.querySelectorAll('[role="tab"]')];
  function activate(tab,focus=false){
    tabs.forEach(item=>{
      const selected=item===tab;item.setAttribute('aria-selected',String(selected));item.tabIndex=selected?0:-1;
      document.getElementById(item.getAttribute('aria-controls')).hidden=!selected;
    });
    if(focus)tab.focus();
  }
  tabs.forEach((tab,index)=>{
    tab.addEventListener('click',()=>activate(tab));
    tab.addEventListener('keydown',event=>{
      let next=null;
      const direction=document.documentElement.dir==='rtl'?-1:1;
      if(event.key==='ArrowRight')next=(index+direction+tabs.length)%tabs.length;
      if(event.key==='ArrowLeft')next=(index-direction+tabs.length)%tabs.length;
      if(event.key==='Home')next=0;if(event.key==='End')next=tabs.length-1;
      if(next!==null){event.preventDefault();activate(tabs[next],true);}
    });
  });
})();
