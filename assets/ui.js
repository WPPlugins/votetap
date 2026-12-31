/* VoteTap. Shared widget renderer for the site and the WordPress preview. */
(() => {
'use strict';
const words=window.VoteTapWords;
const reduceMotion=matchMedia('(prefers-reduced-motion: reduce)');
const $=(s,root)=>root.querySelector(s);
const $$=(s,root)=>Array.from(root.querySelectorAll(s));
const skins={A:'split',B:'words',C:'bare',D:'ratio',E:'keys',F:'feedback'};
const types={A:'b2',B:'b4',C:'outline',D:'b4',E:'b2',F:'outline'};
const symbols=document.createElement('div');
symbols.setAttribute('aria-hidden','true');
symbols.style.cssText='position:absolute;width:0;height:0;overflow:hidden;pointer-events:none';
symbols.innerHTML=`<svg width="0" height="0" class="library" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <symbol id="vt-b2-up" viewBox="316 147 470 492"><path d="M420 350 C479 326 516 278 549 201 C563 167 584 150.5 614 150.5 C661 150.5 674 191 635 286 C667 280 708 272 730 271.5 C779 269.5 783 334 733 342.5 C780 344 780 411 728 414 C766 429 756 477 707 487 C686 493 666 494.5 627 494.5 C483 494.5 427.5 539 433.5 631 Q433 634.5 417.5 634.5 C360.5 634.5 321 574 329.5 495 C337 426 355 376.5 420 350 Z"/></symbol>
    <symbol id="vt-b2-down" viewBox="449 408 470 492"><path d="M793.5 414 C794.5 409 811 410 825 414 C867 426 918 493 902 574 C892 627 868 662 816 676 C735 698 704 757 667 853 C656 882 631 899 607 899 C560 899 543 849 589 758 C560 764 517 772 497 772 C449 772 447 703 496 698 C450 696 447.5 628 503 625 C465 616 475 567 520 550 C549 539 580 539.5 628 539.5 C748 539.5 807 496 793.5 414 Z"/></symbol>
    <symbol id="vt-b4-up" viewBox="358 116 404 460"><path d="M596 123.5 C627 123.5 644 149 644 186 C644 207 637 228 627 247.5 H714 C751 247.5 761 298 722 307 C760.5 312 760.5 363 722 369 C762 380 750 439.5 691 439.5 H589 C516 439.5 463 484.5 463 546 Q463 559 463.5 570 C411.5 565 369 525 369 471 V397 C369 353 397 316 445 300 C497 283 529 235.5 549 169 C558 138 573 123.5 596 123.5 Z"/></symbol>
    <symbol id="vt-b4-down" viewBox="491 354 404 460"><path d="M783 362 C838 365 884.5 412 884.5 471.5 V537 C884.5 584 853 619 806 630 C745.5 644 718.5 692 698 765 C690 793 674.5 807.5 652 807.5 C610 807.5 594.5 752 623.5 690 H535 C495.5 690 485.5 637 525 628.5 C486.5 622.5 486 570 525 563.5 C489.5 557.5 489 482 582 482 H680 C738 482 784 445 784 395 Q784 376 783 362 Z"/></symbol>
    <symbol id="vt-outline-up" viewBox="0 0 28 28">
      <path d="M8.1 12.3c2.9-2 4.6-4.9 5.5-8.4.35-1.3 1.2-1.89 2.37-1.34 2.38 1.1 2.72 3.35 1.27 8.17h5.1c2.16 0 3.46 1.48 3.03 3.68l-1.43 7.26c-.43 2.3-1.74 3.29-4.02 3.29h-6.18c-1.32 0-2.62-.31-3.84-.89l-1.8-.85Z"/>
      <rect x="2.48" y="11.8" width="5.62" height="12.96" rx="1.86"/>
    </symbol>
    <symbol id="vt-outline-down" viewBox="0 0 28 28"><use href="#vt-outline-up" transform="rotate(180 14 14)"/></symbol>
    <symbol id="vt-yes" viewBox="0 0 24 24"><path d="m4 12.5 5 5 11-11"/></symbol>
    <symbol id="vt-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 1.5v2M12 20.5v2M1.5 12h2M20.5 12h2M4.6 4.6 6 6M18 18l1.4 1.4M4.6 19.4 6 18M18 6l1.4-1.4"/></symbol>
    <symbol id="vt-moon" viewBox="0 0 24 24"><path d="M21 13.5A9.2 9.2 0 0 1 10.5 3 9.2 9.2 0 1 0 21 13.5Z"/></symbol>
    <symbol id="vt-tale" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2.5"/><path d="M8 7.5h8M8 11.8h8M8 16h4.5"/></symbol>
    <symbol id="vt-back" viewBox="0 0 24 24"><path d="M4 10a8.45 8.45 0 1 1 1 7M3.6 4.6v5.75h5.8"/></symbol>
    <symbol id="vt-close" viewBox="0 0 24 24"><path d="m5 5 14 14M19 5 5 19"/></symbol>
    <symbol id="vt-drop" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
    <clipPath id="vt-left-curve" clipPathUnits="objectBoundingBox"><path d="M.25 0H.956Q1 0 .985 .088C.933 .43 .794 .54 .747 .927Q.74 1 .699 1H.25C.112 1 0 .776 0 .5S.112 0 .25 0Z"/></clipPath>
    <clipPath id="vt-right-curve" clipPathUnits="objectBoundingBox"><path d="M.25 0H.956Q1 0 .985 .088C.933 .43 .794 .54 .747 .927Q.74 1 .699 1H.25C.112 1 0 .776 0 .5S.112 0 .25 0Z" transform="translate(1 1) rotate(180)"/></clipPath>
  </defs>
</svg>
`;
document.body.appendChild(symbols);
const ray=`<svg class="rays" viewBox="0 0 40 24" aria-hidden="true"><path d="m13.2 18.4-5.3-6.1M20 15.5V5.2m6.8 13.2 6.3-6.1"/></svg>`;
const meter=`<span class="meter" aria-hidden="true"><svg viewBox="0 0 64 64"><circle class="red" cx="32" cy="32" r="28" pathLength="100"/><circle class="green" cx="32" cy="32" r="28" pathLength="100"/></svg><span class="share"></span></span>`;
function animate(el,frames,ms=400,easing='cubic-bezier(.22,.61,.36,1)'){
  if(!el || reduceMotion.matches || !el.animate) return;
  return el.animate(frames,{duration:ms, easing});
}
function roll(box,from,to,moving){
  $('.prior',box)?.remove();
  const value = $('.value',box);
  value.textContent = to;
  if(!moving || from===to) return;
  const direction = from<to ? 1 : -1;
  const old = document.createElement('span');
  old.className='prior'; old.textContent=from; box.append(old);
  const finish = ()=>old.remove();
  const prior = animate(old,[{transform:'translateY(0)',opacity:1},{transform:`translateY(${-direction*110}%)`,opacity:0}],210);
  if(prior){
    prior.effect.updateTiming({fill:'forwards'});
    prior.onfinish=finish;prior.oncancel=finish;
  } else finish();
  animate(value,[{transform:`translateY(${direction*110}%)`,opacity:.22},{transform:'translateY(0)',opacity:1}],325,'cubic-bezier(.17,.75,.19,1)');
}
function feedback(btn,item,sign,active){
  const hand = $('.hand',btn);
  if(!active){
    animate(hand,[{transform:'scale(1)'},{transform:'scale(.8)',offset:.32},{transform:'scale(1)'}],240);
    return;
  }
  const swing = sign === 1 ? -1 : 1;
  const dist = item.id==='A' ? 8 : item.id==='C' ? 4 : 6;
  const punch = item.id==='A' || item.id==='E' ? 1.21 : 1.13;
  animate(hand,[
    {transform:'translateY(0) scale(1) rotate(0deg)'},
    {transform:`translateY(${2*sign}px) scale(.88) rotate(${6*sign}deg)`,offset:.14},
    {transform:`translateY(${dist*swing}px) scale(${punch}) rotate(${12*swing}deg)`,offset:.44},
    {transform:`translateY(${1.2*sign}px) scale(.975) rotate(${1.5*sign}deg)`,offset:.77},
    {transform:'translateY(0) scale(1) rotate(0deg)'}
  ],465,'cubic-bezier(.32,0,.25,1)');
  if(['A','B','E'].includes(item.id)){
    const turn = sign===1 ? 14 : 194;
    animate($('.rays',btn),[
      {offset:0,opacity:0,transform:`rotate(${turn}deg) scale(.2)`},
      {offset:.18,opacity:0,transform:`rotate(${turn}deg) scale(.25)`},
      {offset:.33,opacity:1,transform:`rotate(${turn}deg) scale(.89)`},
      {offset:.57,opacity:1,transform:`translateY(${-3*sign}px) rotate(${turn}deg) scale(1)`},
      {offset:1,opacity:0,transform:`translateY(${-11*sign}px) rotate(${turn}deg) scale(1)`}
    ],520,'ease-out');
  }
  if(item.id==='E') animate($('.keycap',btn),[
    {transform:'translateY(0)'},{transform:'translateY(4px)',offset:.15},{transform:'translateY(-1px)',offset:.52},{transform:'translateY(3px)'}],330);
  if(item.id==='A') animate(btn,[
    {transform:'scale(1)'},{transform:'scale(.956)',offset:.2},{transform:'scale(1.036)',offset:.52},{transform:'scale(1)'}],360);
}

function create(id,state,settings,onVote){
 const item={id};
 const root=document.createElement('div');
 root.className='vt-widget '+skins[id];
 root.setAttribute('data-demo',id);
 root.setAttribute('role','group');
 const labels=settings.texts;
 const question=labels.question||words.question;
 const name=dir=>id==='F'?(dir===1?words.yes:words.no):dir===1?(id==='B'&&labels.positive||words.like):(id==='B'&&labels.negative||words.dislike);
 const control=dir=>{
  const side=dir===1?'up':'down',type=types[id];
  const label=['B','F'].includes(id)?'<span class="word"></span>':'';
  const amount=id==='F'?'':'<span class="amount" aria-hidden="true"><span class="value"></span></span>';
  const thumb=`<span class="hand" aria-hidden="true">${ray}<svg class="thumb ${type}"><use href="#vt-${type}-${side}"/></svg></span>`;
  const surface=id==='A'?'<span class="petal" aria-hidden="true"><span class="pool"></span></span>':'';
  const inner=id==='E'?`<span class="keycap">${thumb}${amount}</span>`:surface+thumb+label+amount;
  return `<button type="button" class="vote ${side}${id==='E'?' ts-button':''}" data-dir="${dir}" aria-pressed="false">${inner}<span class="tick" aria-hidden="true"><svg class="ui"><use href="#vt-yes"/></svg></span></button>`;
 };
 root.innerHTML=(id==='F'?'<div class="question"></div>':'')+`<div class="pair">${control(1)}${id==='D'?meter:''}${control(-1)}</div>`;
 for(const btn of $$('.vote',root)){
  const dir=Number(btn.dataset.dir);
  if($('.word',btn))$('.word',btn).textContent=name(dir);
  if(onVote)btn.addEventListener('click',()=>onVote(root,dir));
 }
 let current=null;
 root.paint=(next,moving=false)=>{
  const last=current||{vote:0,up:0,down:0};
  moving=!!(moving&&current&&settings.motion&&!reduceMotion.matches);
  current=next;
  const choice=next.vote;
  const hide=id!=='F'&&(settings.totals==='never'||(settings.totals==='after'&&!choice)||next.up===undefined);
  root.classList.toggle('no-count',hide);
  root.setAttribute('aria-label',id==='F'?question:words.voting);
  for(const animation of root.getAnimations?.({subtree:true})||[]){
   if(!animation.transitionProperty)animation.cancel();
  }
  for(const btn of $$('.vote',root)){
   const dir=Number(btn.dataset.dir), side=dir===1?'up':'down';
   const chosen=dir===choice;
   btn.setAttribute('aria-pressed',String(chosen));
   btn.setAttribute('aria-label',name(dir)+(!hide&&id!=='F'?', '+words.total+': '+next[side]:''));
   const amount=$('.amount',btn);
   if(amount)roll(amount,last[side]||0,next[side]||0,moving&&!hide&&last[side]!==undefined);
   if(moving&&(chosen||(!choice&&last.vote===dir)))feedback(btn,item,dir,chosen);
  }
  const count=(next.up||0)+(next.down||0);
  if(id==='D'){
   const share=$('.share',root),pct=count?100*next.up/count:0;
   const a=$('.green',root),b=$('.red',root);
   const gap=Math.min(2.1,pct*.32,(100-pct)*.32);
   a.style.strokeDasharray=(pct-gap)+' '+(100-pct+gap);
   b.style.strokeDasharray=(100-pct-gap)+' '+(pct+gap);
   b.style.strokeDashoffset=-pct;
   b.style.stroke=count?'':'var(--dim-border)';
   share.textContent=count?Math.round(pct)+'%':'–';
   if(count&&!hide)root.setAttribute('aria-label',words.positive+': '+Math.round(pct)+'%');
   if(moving)animate(share,[{transform:'scale(.85)'},{transform:'scale(1.07)',offset:.52},{transform:'scale(1)'}],340);
  }
  if(id==='F'){
   const q=$('.question',root);
   const share=next.share??(count?Math.round(100*(choice===1?next.up:next.down)/count):0);
   q.textContent=choice?words.matches.replace('%s',share+'%'):question;
   if(moving)animate(q,[{opacity:.3,transform:'translateY(3px)'},{opacity:1,transform:'translateY(0)'}],260);
  }
 };
 root.paint(state);
 return root;
}
window.VoteTapUI={create,reduceMotion};
})();
