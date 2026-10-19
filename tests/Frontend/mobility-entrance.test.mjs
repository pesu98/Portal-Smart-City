import { test } from 'node:test';
import assert from 'node:assert/strict';
import { ENTRANCE, entranceFrame } from '../../resources/js/home-car/entrance.js';

test('car and text share an initial state, with the large car entering on the left', () => {
 const frame=entranceFrame(0,10,2.3,-160);
 assert.equal(frame.scale,ENTRANCE.startScale);
 assert.equal(frame.textX,-160);
 assert.equal(frame.textOpacity,0);
 assert.ok(frame.x < -10 && frame.x+2.3*frame.scale > -10);
});
test('text settles exactly at its original position while the car continues', () => {
 const settled=entranceFrame(ENTRANCE.textStopMs,10,2.3,-160);
 const later=entranceFrame(3200,10,2.3,-160);
 assert.equal(settled.textX,0);
 assert.equal(settled.textOpacity,1);
 assert.equal(settled.textSettled,true);
 assert.equal(later.textX,0);
 assert.ok(later.x>settled.x);
 assert.equal(settled.done,false);
 assert.equal(settled.scale,ENTRANCE.finalScale);
});
test('car exits completely on desktop and mobile, then never loops', () => {
 for(const halfWidth of [5.5,20]) {
  const end=entranceFrame(ENTRANCE.durationMs,halfWidth,2.3,-100);
  assert.ok(end.x-2.3*end.scale>halfWidth);
  assert.equal(end.done,true);
  assert.deepEqual(entranceFrame(20000,halfWidth,2.3,-100),end);
 }
});
test('motion moves monotonically right and shrinks smoothly without overshoot', () => {
 let last=entranceFrame(0,10,2.3,-160);
 for(let time=16;time<=4800;time+=16) {
  const next=entranceFrame(time,10,2.3,-160);
  assert.ok(next.x>=last.x && next.textX>=last.textX);
  assert.ok(next.scale<=last.scale && next.scale>=ENTRANCE.finalScale);
  last=next;
 }
});
import { INTRO, introFrame } from '../../resources/js/home-car/intro.js';
test('intro reveals the centered car before handing it to the hero', () => {
 assert.deepEqual(introFrame(0),{reveal:0,handoff:0,complete:false});
 assert.deepEqual(introFrame(INTRO.revealMs),{reveal:1,handoff:0,complete:false});
 assert.equal(introFrame(INTRO.holdMs).handoff,0);
 const halfway=introFrame(INTRO.holdMs+INTRO.handoffMs/2);
 assert.equal(halfway.handoff,.5);
 assert.equal(halfway.complete,false);
 assert.deepEqual(introFrame(INTRO.holdMs+INTRO.handoffMs),{reveal:1,handoff:1,complete:true});
});
