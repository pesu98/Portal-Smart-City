const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(require('node:path').join(__dirname, '../../public/js/gallery.js'), 'utf8');
function harness(hash = '') {
  const document = { activeElement: null, body: { style: { overflow: 'auto' } }, fullscreenElement: null };
  function element() {
    const classes = new Set();
    return { hidden: false, value: '', attrs: {}, children: [], dataset: {}, listeners: {}, textContent: '',
      classList: { add: c=>classes.add(c), remove: c=>classes.delete(c), contains: c=>classes.has(c) },
      setAttribute(k,v){this.attrs[k]=v;}, addEventListener(t,fn){(this.listeners[t] ||= []).push(fn);},
      fire(type, values={}) { const event={target:this,button:0,preventDefault(){this.prevented=true;},...values}; (this.listeners[type]||[]).forEach(fn=>fn(event)); return event; },
      click(){this.fire('click');}, focus(){document.activeElement=this;}, append(...nodes){this.children.push(...nodes);}, replaceChildren(...nodes){this.children=nodes;},
    };
  }
  const albums = [
    {id:5,title:'Community Album',description:'Solar energy showcase',date:'2026-10-14',location:null,photos:[
      ['http://localhost/project/public/storage/gallery/images/one.jpg','First caption'],
      ['http://localhost/project/public/storage/gallery/images/two.jpg','Second caption'],
    ]},
    {id:6,title:'Empty Album',description:'Coming soon',date:'2025-01-01',location:null,photos:[]},
  ];
  const ids = ['gallery-data','gallery-photo','gallery-year','gallery-search','gallery-more','gallery-results','gallery-reset','gallery-photo-error','gallery-download','gallery-photo-caption','gallery-photo-count','gallery-prev','gallery-next','gallery-album-title','gallery-event-date','gallery-location','gallery-close','gallery-fullscreen','gallery-viewer-status'];
  const nodes = Object.fromEntries(ids.map(id=>['#'+id,element()]));
  for(const cls of ['gallery-viewer','gallery-thumbnails','gallery-empty','gallery-filters','gallery-photo-stage']) nodes['.'+cls]=element();
  nodes['#gallery-data'].textContent=JSON.stringify(albums);
  nodes['#gallery-year'].value='all';
  const cards = albums.map((a,index)=>{const el=element();el.dataset.album=String(index);el.id='album-'+a.id;return el;});
  const dialog=nodes['.gallery-viewer']; dialog.querySelector=s=>nodes[s];
  dialog.showModal=()=>{dialog.open=true;}; dialog.close=()=>{dialog.open=false;dialog.fire('close');};
  dialog.getBoundingClientRect=()=>({left:10,right:100,top:10,bottom:100});
  nodes['#gallery-fullscreen'].querySelector=()=>({className:''});
  document.querySelector=s=>nodes[s]; document.querySelectorAll=()=>cards;
  document.createElement=()=>element(); document.addEventListener=()=>{};
  vm.runInNewContext(source,{document,window:{location:{hash}},console});
  return {nodes,cards,dialog,document};
}
test('database image URLs open unchanged, navigate and download with captions',()=>{
  const h=harness();h.cards[0].click();
  assert.equal(h.dialog.open,true);
  assert.equal(h.nodes['#gallery-photo'].src,'http://localhost/project/public/storage/gallery/images/one.jpg');
  assert.equal(h.nodes['#gallery-download'].href,h.nodes['#gallery-photo'].src);
  assert.equal(h.nodes['#gallery-download'].download,'one.jpg');
  assert.equal(h.nodes['.gallery-thumbnails'].children.length,2);
  h.nodes['#gallery-next'].click();
  assert.match(h.nodes['#gallery-photo'].src,/two.jpg$/);
  assert.equal(h.nodes['#gallery-photo-caption'].textContent,'Second caption');
  assert.equal(h.nodes['#gallery-photo-count'].textContent,'Photo 2 of 2');
  h.nodes['#gallery-close'].click();
  assert.equal(h.document.body.style.overflow,'auto');
  assert.equal(h.document.activeElement,h.cards[0]);
});
test('empty albums do not open a broken viewer and descriptions are searchable',()=>{
  const h=harness();h.cards[1].click();assert.notEqual(h.dialog.open,true);
  h.nodes['#gallery-search'].value='solar';h.nodes['#gallery-search'].fire('input');
  assert.equal(h.cards[0].hidden,false);assert.equal(h.cards[1].hidden,true);
  h.nodes['#gallery-reset'].click();assert.equal(h.cards[1].hidden,false);
});
test('album preview hash opens the matching database album',()=>{
  const h=harness('#album-5');assert.equal(h.dialog.open,true);
  assert.equal(h.nodes['#gallery-album-title'].textContent,'Community Album');
  const empty=harness('#album-6');assert.notEqual(empty.dialog.open,true);
});
