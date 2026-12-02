const cFmt=n=>"Rp "+Number(n).toLocaleString("id-ID");
const cShort=n=>n>=1e6?+(n/1e6).toFixed(1)+" jt":n>=1e3?Math.round(n/1e3)+" rb":String(n);
function drawChart(el,pts){
 const W=Math.max(300,Math.round(el.clientWidth||640)),sm=W<480,H=sm?220:250,L=sm?42:48,R=sm?10:14,T=14,B=30,iw=W-L-R,ih=H-T-B,n=pts.length;
 const max=Math.max(1,...pts.map(p=>p.t)),m=Math.pow(10,Math.floor(Math.log10(max))),top=Math.ceil(max/m*2)/2*m||1;
 const x=i=>L+(n>1?iw*i/(n-1):iw/2),y=v=>T+ih*(1-v/top);
 let g="";for(let i=0;i<=4;i++){const v=top*i/4;g+=`<line class="cl-grid" x1="${L}" x2="${W-R}" y1="${y(v)}" y2="${y(v)}"/><text class="cl-tx" x="${L-8}" y="${y(v)+4}" text-anchor="end">${cShort(v)}</text>`}
 const step=Math.ceil(n/(sm?4:7));let xl="";pts.forEach((p,i)=>{if((n-1-i)%step==0)xl+=`<text class="cl-tx" x="${x(i)}" y="${H-8}" text-anchor="${x(i)>W-24?'end':'middle'}">${p.l}</text>`});
 const line=pts.map((p,i)=>(i?"L":"M")+x(i).toFixed(1)+" "+y(p.t).toFixed(1)).join(" ");
 const area=line+` L${x(n-1).toFixed(1)} ${y(0)} L${x(0).toFixed(1)} ${y(0)} Z`;
 const dots=pts.map((p,i)=>`<circle class="cl-dot" cx="${x(i)}" cy="${y(p.t)}" r="${i==n-1?5:3.5}"/><circle class="hit" data-l="${p.l}" data-t="${p.t}" cx="${x(i)}" cy="${y(p.t)}" r="16"/>`).join("");
 el.innerHTML=`<svg viewBox="0 0 ${W} ${H}" role="img" aria-label="Grafik tren omzet"><defs><linearGradient id="cg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" style="stop-color:var(--ac);stop-opacity:.28"/><stop offset="1" style="stop-color:var(--ac);stop-opacity:0"/></linearGradient></defs>${g}<path d="${area}" fill="url(#cg)"/><path class="cl-line" pathLength="1" d="${line}"/>${xl}${dots}</svg><div class="cread"></div>`;
 const rd=el.querySelector(".cread"),show=(l,t)=>rd.innerHTML=l+" · <b>"+cFmt(t)+"</b>";show(pts[n-1].l,pts[n-1].t);
 el.querySelectorAll(".hit").forEach(c=>{c.onmouseenter=c.onclick=()=>show(c.dataset.l,+c.dataset.t)})}
(function(){const el=document.querySelector("#chart");if(!(window.PTS&&el&&window.PTS.length))return;
 let w=el.clientWidth,t;drawChart(el,window.PTS);
 window.addEventListener("resize",()=>{clearTimeout(t);t=setTimeout(()=>{if(Math.abs(el.clientWidth-w)>20){w=el.clientWidth;drawChart(el,window.PTS)}},180)});
})();
