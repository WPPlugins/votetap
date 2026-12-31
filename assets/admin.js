/* VoteTap settings and interactive preview. */
(() => {
'use strict';
const app=document.getElementById('votetap-admin');
if(!app)return;
const $=(s,root=app)=>root.querySelector(s), $$=(s,root=app)=>Array.from(root.querySelectorAll(s));
const {create,reduceMotion}=window.VoteTapUI;
const words={...window.VoteTapWords,...window.VoteTapAdmin.words};
const library=['signature','labels','minimal','ratio','keys','helpful'].map((key,i)=>({id:'ABCDEF'[i],name:words[key]}));
const clone=obj=>JSON.parse(JSON.stringify(obj));
const base=()=>clone(window.VoteTapAdmin.defaults);
const fallback={positive:words.like,negative:words.dislike,question:words.question};
function html(s){const e=document.createElement('span');e.textContent=s;return e.innerHTML;}
const widget=(item)=>create(item.id,{up:128,down:24,vote:0},{...base(),texts:fallback},null);
const icons={
 paint:'<path d="m13 12 7-7a1.6 1.6 0 0 0-2.3-2.3l-8 7a6 6 0 0 0-6.5 5.7q0 3-1.8 5c5.3 1.1 11.2-.7 10.2-6.5Z"/><path d="M8 10.1q3 .8 3.6 3.8"/>',
 layout:'<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 9h18M10 9v12"/>',
 hand:'<path d="M7 10q4-2 5-7 3-.7 3.1 3.4L14.4 10h4.5a2.5 2.5 0 0 1 2.45 3L20 19a2.6 2.6 0 0 1-2.6 2H11l-4-1Z"/><rect x="2.5" y="10" width="4.5" height="11" rx="1.3"/>',
 save:'<path d="M5 3h11l5 5v11q0 2-2 2H5q-2 0-2-2V5q0-2 2-2ZM7 3v6h9V3M7 21v-8h10v8Z"/>',
 reset:'<path d="M3 10a9 9 0 1 1 1.2 7M3 4v6h6"/>',
 desktop:'<rect x="2.5" y="3.5" width="19" height="13" rx="2"/><path d="M12 17v4m-4 0h8"/>',
 mobile:'<rect x="6" y="2" width="12" height="20" rx="2.4"/><path d="M11 18.5h2"/>',
 moon:'<path d="M21 13A9.2 9.2 0 0 1 11 3a9.18 9.18 0 1 0 10 10Z"/>',
 sun:'<circle cx="12" cy="12" r="4"/><path d="M12 1.5v2M12 20.5v2M1.5 12h2M20.5 12h2M4.6 4.6 6 6M18 18l1.4 1.4M4.6 19.4 6 18M18 6l1.4-1.4"/>',
 pointer:'<path d="m9 9 12 5-6 1-1 6zM4 5l2 2m-4 5h3m7-10v3M4 19l2-2M19 4l-2 2"/>',
 eye:'<path d="M1.5 12c5-10 16-10 21 0-5 10-16 10-21 0Z"/><circle cx="12" cy="12" r="3.4"/>',
 up:'<path d="M12 21V3m-7 7 7-7 7 7"/>',
 post:'<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 8h10M7 12h10M7 16h6"/>',
 page:'<path d="M5 4a1 1 0 0 1 1-1h9l5 5v12a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1Zm9-1v6h6"/>',
 comment:'<path d="M3 6q0-3 3-3h12q3 0 3 3v9q0 3-3 3H9l-6 4Z"/><path d="M8 9h8M8 13h5"/>',
 left:'<path d="M3 5h18M3 10h11M3 15h18M3 20h11"/>',center:'<path d="M3 5h18M7 10h10M3 15h18M7 20h10"/>',right:'<path d="M3 5h18M10 10h11M3 15h18M10 20h11"/>',
 done:'<path d="m4 12 5 5 11-11"/>'
};
const icon=name=>`<svg aria-hidden="true" class="ui" viewBox="0 0 24 24">${icons[name]}</svg>`;
$$('[data-icon]').forEach(el=>el.insertAdjacentHTML('afterbegin',icon(el.dataset.icon)));
const tabs=['design','place','rules'];
const names={post:words.posts,page:words.pages,comment:words.comments};
const labels={post:words.onPosts,page:words.onPages,comment:words.onComments};
const styleOf=id=>library.find(s=>s.id===id);
const styleName=id=>id+' · '+styleOf(id).name;
const initial=base();
let saved=clone(window.VoteTapAdmin.config),config=clone(saved),section='design',scope='post',user='guest',trial=0;
const isDirty=()=>JSON.stringify(saved)!==JSON.stringify(config);
let timeout;
function message(msg,err=false){
 clearTimeout(timeout);const toast=$('#toast');
 toast.classList.toggle('error',err);
 toast.replaceChildren();if(!err)toast.innerHTML=icon('done');
 toast.append(document.createTextNode(msg));toast.hidden=false;
 timeout=setTimeout(()=>toast.hidden=true,err?5100:2600);
}
function mark(){
 $('#toast').hidden=true;
 const changed=isDirty();$('#discard').hidden=!changed;
 $('#save').classList.toggle('dirty',changed);
 
}
function segments(target,data,handler){
 const group=$(target);
 group.innerHTML=data.map(([value,label,ico])=>`<button type="button" data-id="${value}" aria-pressed="false">${ico?icon(ico):''}${html(label)}</button>`).join('');
 group.addEventListener('click',e=>{
  const btn=e.target.closest('[data-id]');if(!btn)return;
  handler(btn.dataset.id);
 });
}
function choose(target,value){
 $$(target+' [data-id]').forEach(btn=>btn.setAttribute('aria-pressed',String(btn.dataset.id===value)));
}
segments('#size',[['small',words.small],['mid',words.medium],['large',words.large]],v=>{config.size=v;choose('#size',v);renderPreview()});
segments('#align',[['left',words.left,'left'],['center',words.center,'center'],['right',words.right,'right']],v=>{config.scopes[scope].align=v;choose('#align',v);renderPreview()});
segments('#ident',[['guest',words.guest],['member',words.member]],v=>{user=v;choose('#ident',v);trial=0;renderPreview()});
for(const item of library){
 const label=document.createElement('label');
 label.className='choice';
 label.innerHTML=`<input type="radio" name="style" value="${item.id}"><span class="choice-name"><b>${item.id}</b> ${html(item.name)}</span><span class="mini" aria-hidden="true" inert></span>`;
 const sample=widget(item);
 for(const btn of $$('.vote',sample)){
  const face=document.createElement('span');face.className=btn.className;face.innerHTML=btn.innerHTML;btn.replaceWith(face);
 }
 sample.removeAttribute('data-demo');
 $('.mini',label).append(sample);
 $('#choices').append(label);
}
$('#choices').addEventListener('change',e=>{config.style=e.target.value;refreshDesign();renderPreview()});
function refreshDesign(){
 $('input[name=style][value="'+config.style+'"]').checked=true;
 choose('#size',config.size);
 $('#totals').value=config.totals;
 $('#motion').checked=config.motion;
 $('#totals-row').hidden=config.style==='F';
 const custom=['F','B'].includes(config.style);
 $('#custom').hidden=!custom;$('#fields').replaceChildren();
 if(custom){
  const entries=config.style==='F'?[['question',words.prompt,68]]:[['positive',words.thumbUp,22],['negative',words.thumbDown,22]];
  for(const [field,title,limit] of entries){
   const label=document.createElement('label');
   label.textContent=title;
   const el=document.createElement('input');
   el.maxLength=limit;el.type='text';el.value=config.texts[field];el.placeholder=fallback[field];el.id=field;
   label.append(el);$('#fields').append(label);
   el.addEventListener('input',()=>{config.texts[field]=el.value;renderPreview()});
  }
 }
}
$('#totals').addEventListener('change',e=>{config.totals=e.target.value;renderPreview()});
$('#motion').addEventListener('change',e=>{config.motion=e.target.checked;renderPreview()});
for(const id of Object.keys(names)){
 const btn=document.createElement('button');btn.type='button';btn.dataset.id=id;
 btn.innerHTML=icon(id)+`<span>${html(names[id])}<small></small></span>`;
 btn.addEventListener('click',()=>{scope=id;trial=0;refreshPlace();renderPreview()});
 $('#scopes').append(btn);
}
function refreshPlace(){
 const cfg=config.scopes[scope];
 choose('#scopes',scope);
 $$('#scopes button').forEach(b=>{$('small',b).textContent=config.scopes[b.dataset.id].on?words.on:words.off});
 $('#where').textContent=labels[scope];
 $('#active').checked=cfg.on;
 $('#overrides').hidden=!cfg.on;
 const options=$('#override');
 options.replaceChildren(new Option(words.defaultStyle+' ('+config.style+')','inherit'),...library.map(s=>new Option(styleName(s.id),s.id)));
 options.value=cfg.style;
 const comment=scope==='comment';
 $('#position').replaceChildren(new Option(comment?words.beforeComment:words.before,'before'),new Option(comment?words.afterComment:words.after,'after'));
 $('#position').value=cfg.pos;
 choose('#align',cfg.align);
 $('#inherited').textContent=!cfg.on?words.scopeOff:cfg.style==='inherit'?words.inherit:words.custom;
}
for(const [id,property] of [['active','on'],['position','pos'],['override','style']]){
 $('#'+id).addEventListener('change',e=>{
  config.scopes[scope][property]=property==='on'?e.target.checked:e.target.value;
  refreshPlace();renderPreview();
 });
}
function refreshRules(){
 $('input[name=access][value="'+config.access+'"]').checked=true;
 $('#change').checked=config.change;$('#undo').checked=config.undo;
 $('#ruleTip').textContent=config.change||config.undo?words.oneVote:words.finalVote;
}
$$('[name=access]').forEach(input=>input.onchange=()=>{config.access=input.value;user='guest';trial=0;renderPreview()});
for(const id of ['change','undo']){
 $('#'+id).onchange=e=>{config[id]=e.target.checked;refreshRules();renderPreview()};
}
const copy={
 post:[words.weekend,words.travel,words.minutes,words.sample],
 page:[words.club,words.bike,words.about,words.samplePage],
 comment:[words.weekend,words.name,words.ago,words.sampleComment]
};
const status=(s='')=>{const n=$('#notice');n.hidden=!s;n.textContent=s};
function voteAllowed(next,old){
 if(section==='rules'&&config.access==='members'&&user==='guest'){status(words.login);return false}
 if(old && old===next&&!config.undo){status(words.noUndo);return false}
 if(old && old!==next&&!config.change){status(words.noChange);return false}
 status();return true;
}
function renderPreview(){
 const place=section==='place';
 const id=place?scope:'post', cfg=config.scopes[id];
 const style=place&&cfg.style!=='inherit'?cfg.style:config.style;
 const item=styleOf(style);
 const enabled=!place||cfg.on;
 const lock=section==='rules'&&config.access==='members'&&user==='guest';
 const [title,by,time,paragraph]=copy[id];
 $('#device').dataset.kind=id;
 $('#device').dataset.size=config.size;
 $('#device').dataset.motion=config.motion?'yes':'no';
 $('.post h3').textContent=title;
 $('.byline').textContent=by+'  ·  '+time;
 $('#paragraph p').textContent=paragraph;
 $('.post').classList.toggle('commentary',id==='comment');
 const box=$('.ballot');
 box.classList.toggle('first',place&&cfg.pos==='before');
 box.dataset.align=place?cfg.align:'left';
 box.hidden=!enabled;
 const spot=$('.sample');spot.replaceChildren();
 $('#who').hidden=section!=='rules'||config.access!=='members';
 choose('#ident',user);
 status(lock?words.login:'');
 const value=lock?0:trial;
 if(enabled){
  const state=()=>({up:128+(trial===1?1:0),down:24+(trial===-1?1:0),vote:trial});
  const root=create(item.id,state(),config,(button,dir)=>{
    if(!voteAllowed(dir,trial))return;
    trial=trial===dir?0:dir;
    button.paint(state(),true);
    $('#clear').hidden=!trial;
  });
  if(lock)$$('.vote',root).forEach(b=>b.disabled=true);
  spot.append(root);
 }
 $('#clear').hidden=!value||!enabled;
 $('#summary').textContent=enabled?styleName(style)+'  ·  '+({small:words.small,mid:words.medium,large:words.large})[config.size]:words.disabled;
 $('.help p').textContent=!enabled?words.enable:lock?words.memberHint:words.test;
 mark();
}
function refreshRetention(){
 const remove=config.deleteOnUninstall===true;
 $('#deleteOnUninstall').checked=remove;
 $('#vt-keep').hidden=remove;
 $('#vt-delete').hidden=!remove;
}
$('#deleteOnUninstall').addEventListener('change',e=>{
 config.deleteOnUninstall=e.target.checked;
 refreshRetention();
 mark();
});

function refresh(){
 refreshRetention();
 refreshDesign();refreshPlace();refreshRules();renderPreview();
}
function openTab(name){
 section=name;trial=0;user='guest';
 $('#'+name+' .heading').append($('#show'));
 tabs.forEach(id=>{
  const on=id===name,b=$('#t-'+id);
  $('#'+id).hidden=!on;
  b.tabIndex=on?0:-1;b.setAttribute('aria-selected',String(on));
 });
 refresh();
 window.scrollTo({top:0,behavior:'instant'});
}
for(const [i,tab] of tabs.entries()){
 const btn=$('#t-'+tab);
 btn.onclick=()=>openTab(tab);
 btn.onkeydown=e=>{
  const pos={ArrowLeft:(i+2)%3,ArrowRight:(i+1)%3,Home:0,End:2}[e.key];
  if(pos==null)return;
  e.preventDefault();openTab(tabs[pos]);$('#t-'+tabs[pos]).focus();
 };
}
$('#clear').onclick=()=>{
 trial=0;renderPreview();$('.sample .up')?.focus({preventScroll:true});
};
function device(phone){
 $('#device').classList.toggle('phone',phone);
 $('#narrow').setAttribute('aria-pressed',String(phone));
 $('#wide').setAttribute('aria-pressed',String(!phone));
}
$('#wide').onclick=()=>device(false);
$('#narrow').onclick=()=>device(true);
$('#theme').onclick=()=>{
 const dark=$('#device').dataset.theme==='light',button=$('#theme');
 $('#device').dataset.theme=dark?'dark':'light';
 button.setAttribute('aria-pressed',String(dark));button.innerHTML=icon(dark?'sun':'moon');
 button.title=dark?words.light:words.dark;button.setAttribute('aria-label',button.title);
};
$('#save').onclick=async()=>{
 const save=$('#save'), sent=JSON.stringify(config);
 if(save.disabled)return;
 save.disabled=true;
 const previous=save.lastChild.textContent;
 save.lastChild.textContent=words.saving;
 try {
  const {url,nonce}=window.VoteTapAdmin;
  const response=await fetch(url,{
   method:'POST',credentials:'same-origin',
   body:new URLSearchParams({action:'votetap_save',nonce,config:sent})
  });
  const result=await response.json();
  if(!result.success)throw new Error(response.status===403?'permission':'save');
  saved=clone(result.data.config);
  if(JSON.stringify(config)===sent){config=clone(saved);refresh()}else mark();
  message(words.saved);
 }catch(e){
   message(e.message==='permission'?words.accessError:words.error,true);
 }finally{save.disabled=false;save.lastChild.textContent=previous}
};

$('#discard').onclick=()=>{
 config=clone(saved);trial=0;refresh();message(words.discarded);$('#save').focus();
};
$$('.defaults').forEach(b=>b.onclick=()=>{
 const fields={design:['style','totals','size','motion','texts'],place:['scopes'],rules:['access','change','undo']}[section];
 for(const k of fields)config[k]=clone(initial[k]);
 trial=0;refresh();message(isDirty()?words.reset:words.defaulted);
});
const motionMode=()=>reduceMotion.matches?'instant':'smooth';
$('#show').onclick=()=>{$('.preview').scrollIntoView({behavior:motionMode()});$('#wide').focus({preventScroll:true})};
$('.back').onclick=()=>{window.scrollTo({top:0,behavior:motionMode()});$('#t-'+section).focus({preventScroll:true})};
$$('.defaults').forEach(btn=>{btn.title=btn.textContent.trim();btn.setAttribute('aria-label',btn.title)});
$('#design .heading').append($('#show'));
document.addEventListener('keydown',e=>{
 if((e.ctrlKey||e.metaKey)&&e.key==='s'){e.preventDefault();$('#save').click()}
});
refresh();
})();
