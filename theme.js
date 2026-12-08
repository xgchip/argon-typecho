/* Native Typecho interactions for the Argon adaptation. GPL-3.0. */
(()=>{'use strict';
const root=document.documentElement,$=s=>document.querySelector(s),$$=s=>Array.from(document.querySelectorAll(s));
const key='yunqiwu-argon';let settings={};try{settings=JSON.parse(localStorage.getItem(key)||'{}')}catch{}
let layoutFrame=0;
function save(){try{localStorage.setItem(key,JSON.stringify(settings))}catch{}}
function masonry(){
 const main=$('#main.waterflow');if(!main)return;
 const items=Array.from(main.children).filter(e=>e.classList.contains('feed-item'));
 const bottom=Array.from(main.children).filter(e=>e.classList.contains('feed-bottom'));
 const columns=innerWidth<=600||settings.columns==='1'?1:2,gap=10,padding=0;
 const width=(main.clientWidth-padding*2-gap*(columns-1))/columns;if(width<=0)return;
 const heights=Array(columns).fill(0);main.classList.add('masonry-ready');
 items.forEach(item=>{const column=heights.indexOf(Math.min(...heights));item.style.width=width+'px';item.style.left=padding+column*(width+gap)+'px';item.style.top=heights[column]+'px';heights[column]+=item.offsetHeight+gap});
 let y=Math.max(0,...heights);bottom.forEach(e=>{e.style.position='absolute';e.style.left=padding+'px';e.style.top=y+'px';e.style.width=main.clientWidth-padding*2+'px';y+=e.offsetHeight+gap});main.style.height=y+'px';
}
function scheduleLayout(){cancelAnimationFrame(layoutFrame);layoutFrame=requestAnimationFrame(masonry)}
function apply(){
 root.classList.toggle('darkmode',settings.dark===true||settings.dark==='auto'&&matchMedia('(prefers-color-scheme:dark)').matches);
 root.classList.toggle('reading-serif',settings.font==='serif');root.style.setProperty('--reading-size',(settings.size||16)+'px');
 if(settings.color){const hex=settings.color.replace('#','');const r=parseInt(hex.slice(0,2),16),g=parseInt(hex.slice(2,4),16),b=parseInt(hex.slice(4,6),16);root.style.setProperty('--themecolor',settings.color);root.style.setProperty('--themecolor-R',r);root.style.setProperty('--themecolor-G',g);root.style.setProperty('--themecolor-B',b)}
 else['--themecolor','--themecolor-R','--themecolor-G','--themecolor-B'].forEach(p=>root.style.removeProperty(p));
 $('#fabtn_toggle_darkmode')?.setAttribute('aria-pressed',String(root.classList.contains('darkmode')));
 if($('#reading-font-size'))$('#reading-font-size').value=settings.size||16;
 if($('#font-size-output'))$('#font-size-output').value=settings.size||16;
 if($('#reading-font'))$('#reading-font').value=settings.font||'sans';
 if($('#reading-columns'))$('#reading-columns').value=settings.columns||'2';scheduleLayout();
}
const nav=$('#navbar-main'),top=$('#fabtn_back_to_top');
function scrollState(){nav?.classList.toggle('headroom--not-top',scrollY>40);if(top)top.hidden=scrollY<350}
addEventListener('scroll',scrollState,{passive:true});scrollState();
top?.addEventListener('click',()=>scrollTo({top:0,behavior:matchMedia('(prefers-reduced-motion:reduce)').matches?'instant':'smooth'}));
$('.mobile-menu-toggle')?.addEventListener('click',e=>{const open=nav.classList.toggle('menu-open');e.currentTarget.setAttribute('aria-expanded',String(open))});
$$('.dropdown-toggle-button').forEach(b=>b.addEventListener('click',()=>{const open=b.parentElement.classList.toggle('open');b.setAttribute('aria-expanded',String(open))}));
const searchTriggers=$$('[data-search-target]');
function closeSearch(form,restoreFocus=false){
 if(!form||form.hidden)return;
 form.hidden=true;const trigger=searchTriggers.find(button=>button.dataset.searchTarget===form.id);
 if(trigger){trigger.hidden=false;trigger.setAttribute('aria-expanded','false');if(restoreFocus)trigger.focus()}
}
function search(open,trigger){
 if(!open){$$('.inline-search').forEach(form=>closeSearch(form,form.contains(document.activeElement)));return}
 const form=document.getElementById(trigger.dataset.searchTarget);if(!form)return;
 $$('.inline-search').forEach(other=>{if(other!==form)closeSearch(other)});
 trigger.hidden=true;trigger.setAttribute('aria-expanded','true');form.hidden=false;form.querySelector('input')?.focus();
}
searchTriggers.forEach(button=>button.addEventListener('click',()=>search(true,button)));
$$('[data-close-search]').forEach(button=>button.addEventListener('click',()=>closeSearch(button.closest('form'),true)));
document.addEventListener('click',event=>{if(!event.target.closest('.inline-search,[data-search-target]'))search(false)});
$('[data-toggle-categories]')?.addEventListener('click',e=>{const list=$('#sidebar-categories');list.hidden=!list.hidden;e.currentTarget.setAttribute('aria-expanded',String(!list.hidden))});
const panel=$('#reading-settings'),gear=$('#fabtn_toggle_blog_settings_popup');
function reading(open){panel.hidden=!open;gear.setAttribute('aria-expanded',String(open));if(open)panel.querySelector('button')?.focus()}
gear?.addEventListener('click',()=>reading(panel.hidden));$('[data-close-settings]')?.addEventListener('click',()=>{reading(false);gear.focus()});
$('#fabtn_toggle_darkmode')?.addEventListener('click',()=>{settings.dark=!root.classList.contains('darkmode');save();apply()});
$('#reading-font-size')?.addEventListener('input',e=>{settings.size=Number(e.target.value);save();apply()});
$('#reading-font')?.addEventListener('change',e=>{settings.font=e.target.value;save();apply()});
$('#reading-columns')?.addEventListener('change',e=>{settings.columns=e.target.value;save();apply()});
$$('[data-theme-color]').forEach(b=>b.addEventListener('click',()=>{settings.color=b.dataset.themeColor;save();apply()}));
$('#reset-reading')?.addEventListener('click',()=>{settings={};save();apply()});
addEventListener('keydown',e=>{if(e.key==='Escape'){search(false);if(panel&&!panel.hidden)reading(false);nav?.classList.remove('menu-open');$('.mobile-menu-toggle')?.setAttribute('aria-expanded','false')}});
const headings=$$('#post_content h2,#post_content h3'),toc=$('#article-toc');
if(toc&&headings.length){headings.forEach((h,i)=>{if(!h.id)h.id='section-'+(i+1);h.style.scrollMarginTop='90px';const a=document.createElement('a');a.href='#'+h.id;a.textContent=h.textContent;a.className='toc-'+h.tagName.toLowerCase();toc.querySelector('nav').append(a)});toc.hidden=false}
const dialog=$('#image-viewer');const images=$$('#post_content img,.gallery-grid img');let current=0,returnFocus=null;
function showImage(index){if(!images.length)return;current=(index+images.length)%images.length;const source=images[current],target=dialog.querySelector('img');const link=source.closest('a');const full=link&&/\.(jpe?g|png|gif|webp|avif)(\?|$)/i.test(link.href)?link.href:source.currentSrc||source.src;target.src=full;target.alt=source.alt;dialog.querySelector('figcaption').textContent=(source.alt||'图片')+' · '+(current+1)+' / '+images.length}
if(dialog&&typeof dialog.showModal==='function'){
 images.forEach((image,i)=>{image.addEventListener('click',e=>{e.preventDefault();returnFocus=document.activeElement;showImage(i);dialog.showModal()})});
 dialog.querySelector('.viewer-close').addEventListener('click',()=>dialog.close());dialog.querySelector('.viewer-prev').addEventListener('click',()=>showImage(current-1));dialog.querySelector('.viewer-next').addEventListener('click',()=>showImage(current+1));
 dialog.addEventListener('click',e=>{if(e.target===dialog)dialog.close()});dialog.addEventListener('close',()=>returnFocus?.focus());dialog.addEventListener('keydown',e=>{if(e.key==='ArrowLeft'){e.preventDefault();showImage(current-1)}if(e.key==='ArrowRight'){e.preventDefault();showImage(current+1)}});
}
$$('img').forEach(img=>img.addEventListener('load',scheduleLayout,{once:true}));addEventListener('resize',scheduleLayout);document.fonts?.ready.then(scheduleLayout);apply();masonry();
})();
