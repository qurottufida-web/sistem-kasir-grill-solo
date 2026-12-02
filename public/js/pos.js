const $=s=>document.querySelector(s),rp=n=>"Rp "+Number(n).toLocaleString("id-ID");
const num=v=>+String(v==null?"":v).replace(/\D/g,"")||0;
const esc=s=>String(s==null?"":s).replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const iso=d=>{const z=new Date(d.getTime()-d.getTimezoneOffset()*6e4);return z.toISOString().slice(0,10)};
const ymd=s=>s.split("-").map(Number),addDays=(s,n)=>{const [y,m,d]=ymd(s);return iso(new Date(y,m-1,d+n))};
const utc=s=>{const [y,m,d]=ymd(s);return Date.UTC(y,m-1,d)},fmtD=s=>s.split("-").reverse().join("/");
const MENU=window.MENU,CATS=["Semua",...new Set(MENU.map(m=>m.c))],item=id=>MENU.find(m=>m.id==id);
let cat="Semua",cart={},method="tunai",busy=false;
const sub=()=>Object.entries(cart).reduce((a,[id,q])=>a+item(id).p*q,0);
const disc=()=>Math.min(num($("#disc").value),sub()),total=()=>sub()-disc();
const hasRental=()=>Object.keys(cart).some(id=>item(id).r);

function renderMenu(){const k=$("#q").value.toLowerCase();
 $("#tabs").innerHTML=CATS.map(c=>`<button class="tab ${c==cat?"on":""}" data-c="${esc(c)}">${esc(c)}</button>`).join("");
 const l=MENU.filter(m=>(cat=="Semua"||m.c==cat)&&m.n.toLowerCase().includes(k));
 $("#grid").innerHTML=l.map((m,i)=>`<div class="item" style="--i:${Math.min(i,14)}"><div class="ic ${m.m?"has":""}">${m.m?`<img src="${esc(m.m)}" alt="" loading="lazy">`:ico(m.i)}</div>${m.r?'<span class="tag">Pinjam</span>':""}<div class="nm">${esc(m.n)}</div><div class="sub">${esc(m.d||m.c)}</div><div class="pr">${rp(m.p)}</div><button class="btn" data-a="${m.id}">+ Tambah</button></div>`).join("")||'<div class="empty">Menu tidak ditemukan</div>'}

function renderQuick(){const t=total(),q=$("#quick");if(!t){q.innerHTML="";return}
 const c=new Set([t]);[5000,10000,20000,50000,100000].forEach(d=>{const v=Math.ceil(t/d)*d;if(v>t)c.add(v)});
 q.innerHTML=[...c].sort((a,b)=>a-b).slice(0,4).map(v=>`<button type="button" data-p="${v}">${v==t?"Uang pas":Number(v).toLocaleString("id-ID")}</button>`).join("")}

function renderCart(){const e=Object.entries(cart),rent=hasRental();cartbar(e);
 $("#cart").innerHTML=e.length?e.map(([id,q])=>{const m=item(id);return `<div class="line"><div class="n"><b>${esc(m.n)}</b><small>${rp(m.p)}</small></div><div class="q"><button data-d="${id}">−</button><b>${q}</b><button data-a="${id}">+</button></div><b>${rp(m.p*q)}</b></div>`}).join(""):'<div class="empty">Belum ada pesanan</div>';
 $("#sub").textContent=rp(sub());$("#tot").textContent=rp(total());
 const ch=num($("#paid").value)-total(),chg=$("#chg");chg.textContent=ch>=0?rp(ch):"Kurang "+rp(-ch);chg.className=ch>=0?"okc":"badc";
 renderQuick();
 $("#rent").style.display=rent?"block":"none";$("#cust").placeholder=rent?"Nama pelanggan (wajib)":"Nama pelanggan (opsional)";
 const rs=$("#rs").value,rd=$("#rd").value,okDate=!!(rs&&rd&&rd>=rs);
 $("#rsum").textContent=rent&&okDate?"Dipinjam "+fmtD(rs)+" sampai "+fmtD(rd)+" ("+(Math.round((utc(rd)-utc(rs))/864e5)||1)+" hari)":(rent&&rs&&rd?"Tanggal kembali tidak boleh sebelum tanggal pinjam.":"");
 const rentOk=!rent||($("#cust").value.trim()&&$("#phone").value.trim()&&okDate);
 $("#pay").disabled=busy||!e.length||(method=="tunai"&&ch<0)||!rentOk}

function mk(m){method=m;$("#m-tunai").className=m=="tunai"?"on":"";$("#m-qris").className=m=="qris"?"on":"";$("#cashbox").style.display=m=="tunai"?"block":"none";renderCart()}
document.addEventListener("click",e=>{const t=e.target.closest("[data-c],[data-a],[data-d],[data-p],[data-days]");if(!t)return;const d=t.dataset;
 if(d.c!==undefined){cat=d.c;renderMenu()}
 if(d.a){cart[d.a]=(cart[d.a]||0)+1;renderCart()}
 if(d.d){if(--cart[d.d]<=0)delete cart[d.d];renderCart()}
 if(d.p){$("#paid").value=Number(d.p).toLocaleString("id-ID");renderCart()}
 if(d.days){$("#rd").value=addDays($("#rs").value||iso(new Date()),+d.days);renderCart()}});
$("#q").oninput=renderMenu;["#disc","#paid","#cust","#phone","#rs","#rd"].forEach(k=>{$(k).addEventListener("input",renderCart);$(k).addEventListener("change",renderCart)});
$("#m-tunai").onclick=()=>mk("tunai");$("#m-qris").onclick=()=>mk("qris");$("#clr").onclick=reset;
function reset(){cart={};$("#disc").value="0";$("#paid").value="";["#cust","#phone","#rd"].forEach(k=>$(k).value="");$("#rs").value=iso(new Date());$("#err").style.display="none";renderCart()}
$("#pay").onclick=()=>{if(method=="qris"){$("#qt").textContent=rp(total());$("#qok").checked=false;$("#qgo").disabled=true;$("#mq").classList.add("on")}else finish()};
$("#qok").onchange=e=>$("#qgo").disabled=!e.target.checked;$("#qx").onclick=()=>$("#mq").classList.remove("on");
$("#qgo").onclick=()=>{$("#mq").classList.remove("on");finish()};$("#rx").onclick=()=>$("#mr").classList.remove("on");

async function finish(){busy=true;renderCart();const er=$("#err");er.style.display="none";const m=method,rent=hasRental();
 try{const res=await fetch(window.CHECKOUT_URL,{method:"POST",headers:{"Content-Type":"application/json","Accept":"application/json","X-CSRF-TOKEN":document.querySelector('meta[name=csrf-token]').content},
  body:JSON.stringify({items:Object.entries(cart).map(([id,qty])=>({id:+id,qty})),payment_method:m,discount:disc(),paid:num($("#paid").value),customer_name:$("#cust").value.trim(),
   customer_phone:rent?$("#phone").value.trim():"",rental_start:rent?$("#rs").value:null,rental_due:rent?$("#rd").value:null,qris_confirmed:m=="qris"})});
  const d=await res.json().catch(()=>({}));
  if(!res.ok){throw new Error(d.errors?Object.values(d.errors).flat().join(" "):res.status==419?"Sesi habis. Muat ulang halaman lalu coba lagi.":(d.message||"Gagal menyimpan transaksi."))}
  $("#mrinv").textContent=d.invoice_no;$("#mrchg").textContent=m=="tunai"?"Kembalian: "+rp(d.change):"Dibayar via QRIS";
  $("#mrview").href=d.receipt_url;$("#mrdl").href=d.download_url;$("#mr").classList.add("on");reset();
 }catch(x){er.textContent=x.message;er.style.display="block"}
 busy=false;renderCart()}

function cartbar(e){const n=e.reduce((a,[,q])=>a+q,0);$("#cb-n").innerHTML=ico("bag")+"<span>"+n+" item</span>";$("#cb-t").textContent=rp(total())+"  ›";$("#cartbar").classList.toggle("show",n>0);if(!n)openCart(false)}
function openCart(o){document.body.classList.toggle("cart-open",o)}
$("#cartbar").onclick=()=>openCart(true);$("#cx").onclick=()=>openCart(false);$("#scrim").onclick=()=>openCart(false);
$("#tgl").textContent=new Date().toLocaleDateString("id-ID",{weekday:"long",day:"numeric",month:"long",year:"numeric"});
$("#rs").value=iso(new Date());renderMenu();renderCart();mk("tunai");
