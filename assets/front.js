/* VoteTap front-end. The server owns vote state, including on cached pages. */
(() => {
'use strict';
const {url,config,postId}=window.VoteTapSite;
const words=window.VoteTapWords;
const comments=config.scopes.comment;
const selector='.votetap[data-vt-key]';
const contentSelector='.comment-content, .wp-block-comment-content';
const entries=new Map(),pending=new Set(),generated=new WeakSet();
let token='',guest=false,identifying=null,loading=false;

function tone(area){
 for(let el=area.parentElement;el;el=el.parentElement){
  const parts=getComputedStyle(el).backgroundColor.match(/[\d.]+/g);
  if(!parts||parts.length<3||(parts[3]!==undefined&&Number(parts[3])<.55))continue;
  return +parts[0]*.299+parts[1]*.587+parts[2]*.114<135?'dark':'light';
 }
 return matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';
}
async function request(data){
 const controller=new AbortController(),timer=setTimeout(()=>controller.abort(),15000);
 try{
  const res=await fetch(url,{method:'POST',credentials:'same-origin',cache:'no-store',
   headers:{'X-VoteTap':'1'},body:new URLSearchParams({action:'votetap_ballot',post_id:postId||'',...data}),signal:controller.signal});
  const json=await res.json();
  if(!res.ok||!json.success)throw new Error(json.data?.code||'storage');
  return json.data;
 }finally{clearTimeout(timer)}
}
function notice(entry,msg,silent=false){
 for(const {status} of entry.blocks.values()){
  status.textContent=msg;
  status.classList.toggle('sr',silent||!msg);
 }
}
async function vote(entry,sign){
 if(entry.working||entry.locked||!entry.state)return;
 const old=entry.state.vote;
 const choice=old===sign?0:sign;
 if(!choice&&!config.undo){notice(entry,words.noUndo);return}
 if(old&&choice&&!config.change){notice(entry,words.noChange);return}
 entry.working=true;
 for(const area of entry.blocks.keys())area.setAttribute('aria-busy','true');
 notice(entry,'');
 try{
  if(guest){
   if(!identifying){
    identifying=request({mode:'identify',item:entry.key,token}).then(result=>{token=result.token;guest=false}).finally(()=>{identifying=null});
   }
   await identifying;
  }
  const state=await request({mode:'vote',item:entry.key,token,choice});
  entry.state=state;
  for(const b of entry.blocks.values())b.widget.paint(state,true);
  if(state.vote!==choice)notice(entry,words.noChange);
  else notice(entry,choice?words.added:words.removed,true);
 }catch(err){
  const codes=['expired','cookies','unavailable','login','noUndo','noChange'];
  notice(entry,codes.includes(err.message)?words[err.message]:words.storage);
 }finally{
  entry.working=false;
  for(const area of entry.blocks.keys())area.removeAttribute('aria-busy');
  release(entry);
 }
}
function render(entry,area){
 const sample=document.createElement('div');sample.className='sample';
 const widget=window.VoteTapUI.create(area.dataset.vtStyle,entry.state,config,(_root,sign)=>vote(entry,sign));
 const status=document.createElement('div');status.className='vt-note sr';status.setAttribute('role','status');
 if(entry.locked){
  for(const button of widget.querySelectorAll('button'))button.disabled=true;
  status.textContent=words.login;status.classList.remove('sr');
 }
 entry.blocks.set(area,{widget,status});
 sample.append(widget);area.replaceChildren(sample,status);
 area.dataset.theme=tone(area);
 if(entry.working)area.setAttribute('aria-busy','true');
 area.hidden=false;
}
function release(entry){
 if(!entry.blocks.size&&!entry.working){
  pending.delete(entry);
  if(entries.get(entry.key)===entry)entries.delete(entry.key);
 }
}
function register(area){
 const key=area.dataset.vtKey;
 if(!/^(post|page|comment):[1-9]\d{0,17}$/.test(key))return;
 let entry=entries.get(key);
 if(!entry){
  entry={key,blocks:new Map(),state:null,working:false,locked:false};
  entries.set(key,entry);
  pending.add(entry);
 }
 if(entry.blocks.has(area))return;
 // A cloned element may contain another instance's buttons but no event listeners.
 area.hidden=true;
 area.removeAttribute('aria-busy');
 entry.blocks.set(area,null);
 if(entry.state)render(entry,area);
 else if(entry.failed)retryButton(entry,area);
}
function retryButton(entry,area){
 const retry=document.createElement('button');retry.type='button';retry.className='vt-retry';retry.textContent=words.retry;
 retry.addEventListener('click',()=>{
  if(!entry.failed)return;
  entry.failed=false;
  for(const node of entry.blocks.keys())node.querySelector('.vt-retry').disabled=true;
  pending.add(entry);flush();
 });
 area.replaceChildren(document.createTextNode(words.loadingError+' '),retry);area.hidden=false;
}
async function load(batch){
 const initialToken=token;
 const before=batch.map(entry=>entry.state);
 let response;
 try{
  response=await request({mode:'state',items:batch.map(entry=>entry.key).join(',')});
 }catch{
  response=null;
 }
 // An older anonymous read must not replace the token acquired by the first vote.
 if(response&&token===initialToken){
  token=response.token;guest=response.guest;
 }
 batch.forEach((entry,index)=>{
  if(entries.get(entry.key)!==entry||entry.working||entry.state!==before[index])return;
  entry.failed=!response;
  entry.state=response?.states[entry.key]||null;
  entry.locked=!!response?.locked;
  for(const area of entry.blocks.keys()){
   if(entry.failed)retryButton(entry,area);
   else if(entry.state)render(entry,area);
   else if(generated.has(area))area.remove();
   else area.hidden=true;
  }
 });
}
async function flush(){
 if(loading)return;
 loading=true;
 try{
  while(pending.size){
   const batch=[];
   for(const entry of pending){
    pending.delete(entry);batch.push(entry);
    if(batch.length===50)break;
   }
   await load(batch);
  }
 }finally{loading=false}
}

// Some AJAX templates omit the comment_text filter. Use only WordPress comment
// containers and let the server check approval, visibility and the parent post.
function addPlaceholder(content){
 const owner=content.closest('li[id^="comment-"], .comment[id^="comment-"], [id^="div-comment-"]');
 const id=owner?.id.match(/^(?:div-)?comment-([1-9]\d{0,17})$/)?.[1];
 if(!id||!postId||content.querySelector('.comment-awaiting-moderation'))return;
 const key='comment:'+id;
 if(owner.querySelector('.votetap[data-vt-key="'+key+'"]'))return;
 const area=document.createElement('div');
 area.className='votetap';area.hidden=true;
 Object.assign(area.dataset,{vtKey:key,vtStyle:comments.style==='inherit'?config.style:comments.style,
  align:comments.align,size:config.size,motion:config.motion?'yes':'no'});
 generated.add(area);
 if(comments.pos==='before')content.prepend(area);else content.append(area);
 register(area);
}
function eachMatch(root,query,visit){
 if(root.matches(query))visit(root);
 root.querySelectorAll(query).forEach(visit);
}
function detach(area){
 if(area.isConnected)return;
 const entry=entries.get(area.dataset.vtKey);
 if(!entry)return;
 entry.blocks.delete(area);release(entry);
}
function observeComments(){
 const observer=new MutationObserver(records=>{
  const added=[];
  for(const record of records){
   if(record.target.closest(selector))continue;
   for(const node of record.removedNodes){
    if(node.nodeType===1)eachMatch(node,selector,detach);
   }
   for(const node of record.addedNodes){
    if(node.nodeType===1&&node.isConnected)added.push(node);
   }
  }
  for(const root of added){
   eachMatch(root,selector,register);
   eachMatch(root,contentSelector,addPlaceholder);
  }
  if(pending.size)flush();
 });
 observer.observe(document.body,{childList:true,subtree:true});
}

document.querySelectorAll(selector).forEach(register);
if(comments.on)observeComments();
flush();
window.addEventListener('pageshow',event=>{
 if(!event.persisted)return;
 for(const entry of entries.values())if(!entry.working)pending.add(entry);
 flush();
});
})();
