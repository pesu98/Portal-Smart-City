(() => {
 const root=document.querySelector('.initiatives-page');
 if(!root)return;
 const grid=root.querySelector('.il-grid'), cards=[...grid.children];
 const keyword=root.querySelector('#initiative-keyword'), domain=root.querySelector('#initiative-domain'), year=root.querySelector('#initiative-year'), sort=root.querySelector('#initiative-sort'), more=root.querySelector('#initiative-more');
 let status='all',limit=12;
 function render(){
  const words=keyword.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
  const matches=cards.filter(card=>(domain.value==='all'||card.dataset.domain===domain.value)&&(year.value==='all'||card.dataset.year===year.value)&&(status==='all'||(status==='featured'?card.dataset.featured==='true':card.dataset.status===status))&&words.every(word=>card.textContent.toLowerCase().includes(word)));
  if(sort.value==='name')matches.sort((a,b)=>a.dataset.name.localeCompare(b.dataset.name));
  if(sort.value==='newest')matches.sort((a,b)=>(Number(b.dataset.year)||0)-(Number(a.dataset.year)||0));
  cards.forEach(card=>{card.hidden=true;});
  matches.forEach((card,index)=>{grid.append(card);card.hidden=index>=limit;});
  root.querySelector('#initiative-count').textContent=`Showing ${Math.min(limit,matches.length)} of ${matches.length} initiatives`;
  root.querySelector('.il-empty').hidden=matches.length>0;
  more.hidden=matches.length<=limit;
  root.querySelector('#initiative-status').value=status;
 }
 function update(){limit=12;render();}
 keyword.addEventListener('input',update);
 [domain,year,sort].forEach(input=>input.addEventListener('change',update));
 root.querySelector('#initiative-status').addEventListener('change',event=>{status=event.target.value;update();});
 root.querySelectorAll('.il-reset').forEach(button=>button.addEventListener('click',()=>{keyword.value='';domain.value='all';year.value='all';sort.value='default';status='all';update();}));
 root.querySelector('.il-filters').addEventListener('submit',event=>{event.preventDefault();update();});
 more.addEventListener('click',()=>{limit+=12;render();});
 root.querySelector('.il-filters').hidden=false;root.querySelector('.il-sort').hidden=false;
 const requestedId=new URLSearchParams(window.location.search).get('initiative');
 const requestedCard=requestedId?cards.find(card=>card.dataset.id===requestedId):null;
 if(requestedCard){keyword.value=requestedCard.dataset.name;domain.value=requestedCard.dataset.domain;year.value='all';status='all';limit=cards.length;}
 render();
 if(requestedCard)requestAnimationFrame(()=>requestedCard.scrollIntoView({behavior:'smooth',block:'center'}));
})();
