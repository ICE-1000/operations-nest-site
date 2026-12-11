/* Header, lifecycle tabs, value calculator and responsive table labels. */
{
const hdr=document.getElementById('hdr'),hero=document.getElementById('hero');
const onS=()=>hdr.classList.toggle('solid',!hero||scrollY>hero.offsetHeight-80);addEventListener('scroll',onS,{passive:true});onS();
const yr=document.getElementById('yr');if(yr)yr.textContent=new Date().getFullYear();

for(const c of document.querySelectorAll('.stack td:not([data-l])')){let i=0,p=c;while(p=p.previousElementSibling)i+=p.colSpan;c.dataset.l=c.closest('table').rows[0].cells[i]?.textContent||''}

const tabs=[...document.querySelectorAll('[role=tab]')];
function pick(t,focus){tabs.forEach(x=>{const on=x===t;x.setAttribute('aria-selected',on);x.tabIndex=on?0:-1;document.getElementById(x.getAttribute('aria-controls')).hidden=!on});if(focus)t.focus()}
tabs.forEach((t,i)=>{t.addEventListener('click',()=>pick(t));t.addEventListener('keydown',e=>{const d=e.key==='ArrowRight'?1:e.key==='ArrowLeft'?-1:0;if(e.key==='Home')pick(tabs[0],1);else if(e.key==='End')pick(tabs[tabs.length-1],1);else if(d)pick(tabs[(i+d+tabs.length)%tabs.length],1)})});

const calcEl=document.getElementById('calc');
if(calcEl){const d=calcEl.dataset,$=id=>document.getElementById(id),fmt=n=>Math.round(n).toLocaleString('en-US'),cur=d.currency||'$';
 const calc=()=>{const dev=+$('c-dev').value,cost=+$('c-cost').value,share=+$('c-share').value/100,h=dev*(+d.hours)*share*(+d.weeks);
  $('o-dev').textContent=dev;$('o-cost').textContent=cur+cost;$('o-share').textContent=Math.round(share*100)+'%';
  $('r-hours').textContent=fmt(h)+' hours';$('r-value').textContent=cur+fmt(h*cost);$('r-fte').textContent=(h/((+d.week)*(+d.weeks))).toFixed(1)};
 ['c-dev','c-cost','c-share'].forEach(id=>$(id).addEventListener('input',calc));calc()}
}
