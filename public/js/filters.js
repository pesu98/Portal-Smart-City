(() => {
 const definitions = [
  ['.il-filters','#initiative-keyword','.il-reset'],
  ['.aw-filters','#aw-search','#aw-reset'],
  ['.gallery-filters','#gallery-search','#gallery-reset'],
  ['.news-filterbar','#news-keyword','#news-reset'],
  ['.db-filters',null,'button[type="reset"]']
 ];
 function enhance(){
  definitions.forEach(([selector,inputSelector,resetSelector])=>{
   document.querySelectorAll(selector).forEach(toolbar=>{
    if(toolbar.dataset.filterEnhanced)return;
    const input=inputSelector?toolbar.querySelector(inputSelector):null;
    const scope=toolbar.closest('main') || document;
    const reset=toolbar.querySelector(resetSelector) || scope.querySelector(resetSelector);
    if(!reset)return;
    toolbar.dataset.filterEnhanced='true';toolbar.classList.add('portal-filter-enhanced');
    if(input){
     input.placeholder='Search by keyword…';
     const label=toolbar.querySelector(`label[for="${input.id}"]`) || input.closest('label');
     if(label && !label.classList.contains('visually-hidden')){
      // Keep an accessible name without a visible heading above the search box.
      [...label.childNodes].filter(node=>node.nodeType===Node.TEXT_NODE&&node.textContent.trim()).forEach(node=>{
       const hidden=document.createElement('span');
       hidden.className='visually-hidden';hidden.textContent=node.textContent;
       node.replaceWith(hidden);
      });
     }
    }
    const actions=document.createElement('div');actions.className='portal-filter-actions';
    const clear=document.createElement('button');clear.type='button';clear.className='portal-filter-reset';clear.textContent='Reset filters';clear.addEventListener('click',()=>{reset.click();if(input)input.focus({preventScroll:true});});actions.append(clear);toolbar.append(actions);
   });
  });
 }
 enhance();
 // Enhance filter toolbars added dynamically.
 new MutationObserver(enhance).observe(document.body,{childList:true,subtree:true});
})();
