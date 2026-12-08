(() => {
 const data = document.querySelector('#gallery-data');
 if (!data) return;
 const albums = JSON.parse(data.textContent);
 const dialog = document.querySelector('.gallery-viewer');
 const image = dialog.querySelector('#gallery-photo');
 const thumbs = dialog.querySelector('.gallery-thumbnails');
 const cards = [...document.querySelectorAll('.gallery-album')];
 const featuredSection = document.querySelector('.gallery-featured');
 const featuredCard = featuredSection?.querySelector('.gallery-featured-card');
 const year = document.querySelector('#gallery-year');
 const search = document.querySelector('#gallery-search');
 const more = document.querySelector('#gallery-more');
 let albumIndex = 0, photoIndex = 0, limit = 8, returnFocus, oldOverflow, touchStart = null;
 function filter() {
   const words = search.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
   const matched = cards.filter(card => {
     const album = albums[Number(card.dataset.album)];
     const text = [album.title,album.location,...album.photos.map(p=>p[1])].join(' ').toLowerCase();
     return (year.value === 'all' || (album.date ? album.date.slice(0,4) : 'undated') === year.value) && words.every(word=>text.includes(word));
   });
   cards.forEach(card => { card.hidden = !matched.slice(0,limit).includes(card); });
   if (featuredSection && featuredCard) featuredSection.hidden = featuredCard.hidden;
   document.querySelector('#gallery-results').textContent = 'Showing '+Math.min(limit,matched.length)+' of '+matched.length+' albums';
   document.querySelector('.gallery-empty').hidden = matched.length !== 0;
   more.hidden = matched.length <= limit;
 }
 document.querySelector('.gallery-filters').hidden = false;
 document.querySelector('.gallery-filters').addEventListener('submit',event=>{event.preventDefault();limit=8;filter();});
 year.addEventListener('change',()=>{limit=8;filter();});
 search.addEventListener('input',()=>{limit=8;filter();});
 more.addEventListener('click',()=>{limit+=8;filter();});
 document.querySelector('#gallery-reset').addEventListener('click',()=>{year.value='all';search.value='';limit=8;filter();search.focus();});
 function photo(index) {
   const album = albums[albumIndex];
   if (!album.photos.length) return;
   photoIndex = Math.max(0,Math.min(index,album.photos.length-1));
   const [file,caption] = album.photos[photoIndex];
   dialog.querySelector('#gallery-photo-error').hidden = true;
   image.alt = caption;
   image.src = file;
   const download = dialog.querySelector('#gallery-download');
   download.href = image.src;
   download.download = file.split('/').pop();
   dialog.querySelector('#gallery-photo-caption').textContent = caption;
   dialog.querySelector('#gallery-photo-count').textContent = 'Photo '+(photoIndex+1)+' of '+album.photos.length;
   dialog.querySelector('#gallery-prev').disabled = photoIndex === 0;
   dialog.querySelector('#gallery-next').disabled = photoIndex === album.photos.length-1;
   [...thumbs.children].forEach((button,i)=>button.setAttribute('aria-pressed',String(i===photoIndex)));
 }
 image.addEventListener('error',()=>{dialog.querySelector('#gallery-photo-error').hidden=false;});
 cards.forEach(card=>card.addEventListener('click',event=>{
   if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0 || !dialog.showModal) return;
   event.preventDefault();
   if (!albums[Number(card.dataset.album)].photos.length) return;
   returnFocus=card;albumIndex=Number(card.dataset.album);
   const album=albums[albumIndex];
   dialog.querySelector('#gallery-album-title').textContent=album.title;
   dialog.querySelector('#gallery-event-date').textContent=album.date ? 'Event date: '+new Date(album.date+'T12:00:00').toLocaleDateString('en-GB',{day:'numeric',month:'long',year:'numeric'}) : 'Event date: not provided';
   dialog.querySelector('#gallery-location').textContent=album.location ? 'Location: '+album.location : '';
   thumbs.replaceChildren();
   album.photos.forEach(([file,caption],i)=>{
     const button=document.createElement('button');button.type='button';button.setAttribute('aria-label','Show photo '+(i+1)+': '+caption);
     const img=document.createElement('img');img.src=file;img.alt='';button.append(img);
     button.addEventListener('click',()=>photo(i));thumbs.append(button);
   });
   photo(0);oldOverflow=document.body.style.overflow;document.body.style.overflow='hidden';
   dialog.showModal();dialog.querySelector('#gallery-close').focus();
 }));
 async function close() {
   if(document.fullscreenElement===dialog) {try{await document.exitFullscreen();}catch(_){}}
   dialog.close();
 }
 dialog.querySelector('#gallery-close').addEventListener('click',close);
 dialog.addEventListener('close',()=>{
   document.body.style.overflow=oldOverflow ?? '';
   dialog.classList.remove('gallery-expanded');
   fullscreenLabel();
   returnFocus?.focus();
 });
 dialog.addEventListener('click',event=>{if(event.target===dialog){const r=dialog.getBoundingClientRect();if(event.clientX<r.left||event.clientX>r.right||event.clientY<r.top||event.clientY>r.bottom)close();}});
 dialog.querySelector('#gallery-prev').addEventListener('click',()=>photo(photoIndex-1));
 dialog.querySelector('#gallery-next').addEventListener('click',()=>photo(photoIndex+1));
 dialog.addEventListener('keydown',event=>{
   if(event.key==='ArrowLeft'||event.key==='ArrowRight'){event.preventDefault();photo(photoIndex+(event.key==='ArrowRight'?1:-1));}
   if(event.key==='Home'){event.preventDefault();photo(0);}
   if(event.key==='End'){event.preventDefault();photo(albums[albumIndex].photos.length-1);}
 });
 const stage=dialog.querySelector('.gallery-photo-stage');
 stage.addEventListener('touchstart',event=>{if(event.touches.length===1)touchStart=[event.touches[0].clientX,event.touches[0].clientY];else touchStart=null;},{passive:true});
 stage.addEventListener('touchend',event=>{if(!touchStart)return;const dx=event.changedTouches[0].clientX-touchStart[0],dy=event.changedTouches[0].clientY-touchStart[1];if(Math.abs(dx)>50&&Math.abs(dx)>Math.abs(dy)*1.5)photo(photoIndex+(dx<0?1:-1));touchStart=null;},{passive:true});
 stage.addEventListener('touchcancel',()=>{touchStart=null;});
 const fullscreen=dialog.querySelector('#gallery-fullscreen');
 function fullscreenLabel(){
   const expanded = document.fullscreenElement===dialog || dialog.classList.contains('gallery-expanded');
   fullscreen.setAttribute('aria-label',expanded?'Exit fullscreen':'Enter fullscreen');
   fullscreen.setAttribute('aria-pressed',String(expanded));
   fullscreen.querySelector('i').className = 'fa-solid ' + (expanded ? 'fa-compress' : 'fa-expand');
 }
 dialog.addEventListener('cancel',event=>{
   if(dialog.classList.contains('gallery-expanded')) {
     event.preventDefault();dialog.classList.remove('gallery-expanded');fullscreenLabel();fullscreen.focus();
   }
 });
 fullscreen.addEventListener('click',async()=>{
   try{
     if(document.fullscreenElement===dialog)await document.exitFullscreen();
     else if(dialog.classList.contains('gallery-expanded'))dialog.classList.remove('gallery-expanded');
     else if(dialog.requestFullscreen)await dialog.requestFullscreen();
     else dialog.classList.add('gallery-expanded');
   }catch(_){dialog.classList.add('gallery-expanded');}
   fullscreenLabel();
 });
 document.addEventListener('fullscreenchange',fullscreenLabel);
 filter();
 const previewCard = cards.find(card => '#' + card.id === window.location.hash);
 if (previewCard && albums[Number(previewCard.dataset.album)].photos.length) previewCard.click();
})();
