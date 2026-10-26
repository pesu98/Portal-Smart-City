/** Render the Domains page as a script-free, inert background, never as a second active portal. */
export async function prepareDomainIntroBackground(dialog) {
 const backdrop=dialog.querySelector('[data-domain-intro-background]');
 if(!backdrop||!dialog.open)return;
 const abort=new AbortController();
 let frame;
 const cleanup=()=>{abort.abort();frame?.remove();};
 dialog.addEventListener('close',cleanup,{once:true});
 try {
  const url=new URL(backdrop.dataset.domainsUrl,location.href);
  const overview=document.querySelector('main.domains-page');
  let doc;
  if(overview) {
   // Domain-card navigation already has the actual overview in the document.
   doc=document.implementation.createHTMLDocument(document.title);
   doc.head.replaceChildren(...[...document.head.childNodes].map(node=>node.cloneNode(true)));
   const nav=document.querySelector('header#top');
   if(nav)doc.body.append(nav.cloneNode(true));
   const clone=overview.cloneNode(true);
   clone.querySelectorAll('.domain-indicator-view').forEach(node=>node.remove());
   clone.querySelectorAll('.domains-hero,.domains-overview').forEach(node=>{node.hidden=false;node.removeAttribute('aria-hidden');});
   clone.removeAttribute('aria-busy');doc.body.append(clone);
  } else {
   // A direct visit or refresh uses the same real Domains markup and styles.
   const response=await fetch(url,{signal:abort.signal,credentials:'same-origin'});
   if(!response.ok)throw new Error('Domains background unavailable');
   doc=new DOMParser().parseFromString(await response.text(),'text/html');
  }
  if(abort.signal.aborted||!dialog.open||!dialog.isConnected)return;
  doc.querySelectorAll('script,iframe,dialog,base,link[rel="modulepreload"],meta[http-equiv="refresh"]').forEach(node=>node.remove());
  doc.querySelectorAll('*').forEach(node=>{
   [...node.attributes].filter(attr=>attr.name.startsWith('on')).forEach(attr=>node.removeAttribute(attr.name));
  });
  doc.documentElement.dataset.bsTheme=document.documentElement.dataset.bsTheme||'light';
  doc.documentElement.classList.remove('has-js');
  const base=doc.createElement('base');base.href=url.href;doc.head.prepend(base);
  const style=doc.createElement('style');
  style.textContent='html,body{overflow:hidden!important;scroll-behavior:auto!important}*,*::before,*::after{animation:none!important;transition:none!important;pointer-events:none!important}.reveal{opacity:1!important;visibility:visible!important;transform:none!important}';
  doc.head.append(style);
  frame=document.createElement('iframe');frame.className='domain-intro-background-frame';
  frame.title='Domains background preview';frame.tabIndex=-1;frame.setAttribute('aria-hidden','true');frame.setAttribute('inert','');
  frame.setAttribute('sandbox','allow-same-origin');
  const ready=new Promise((resolve,reject)=>{
   abort.signal.addEventListener('abort',()=>reject(new DOMException('Intro closed','AbortError')),{once:true});
   frame.addEventListener('load',()=>{
    if(!dialog.open||abort.signal.aborted){reject(new DOMException('Intro closed','AbortError'));return;}
    const scroll=Number(backdrop.dataset.backgroundScroll)||0;
    frame.contentWindow?.scrollTo(0,scroll);
    frame.contentDocument?.querySelector('header#top')?.classList.toggle('is-scrolled',scroll>64);
    backdrop.dataset.ready='true';resolve();
   },{once:true});
   frame.addEventListener('error',()=>reject(new Error('Domains preview unavailable')),{once:true});
  });
  frame.srcdoc='<!doctype html>'+doc.documentElement.outerHTML;
  backdrop.append(frame);
  await ready;
 } catch(error) {
  cleanup();throw error;
 }
}
