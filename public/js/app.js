(function(){
 const fmt=v=>{const d=String(v).replace(/\D/g,"");return d?Number(d).toLocaleString("id-ID"):""};
 // Kolom uang (class "money"): otomatis diberi titik ribuan; titik dibuang saat form dikirim
 document.addEventListener("input",e=>{const t=e.target;if(t.classList&&t.classList.contains("money"))t.value=fmt(t.value)});
 document.addEventListener("submit",e=>{[...e.target.elements].forEach(i=>{if(i.classList&&i.classList.contains("money"))i.value=String(i.value).replace(/\D/g,"")})},true);
 document.querySelectorAll(".money").forEach(i=>{if(i.id!=="disc"||i.value!=="0")i.value=fmt(i.value)});
 // Cari menu di halaman Kelola Menu
 const mq=document.getElementById("mq"),pg=document.getElementById("pgrid");
 if(mq&&pg)mq.addEventListener("input",()=>{const k=mq.value.toLowerCase();pg.querySelectorAll(".pwrap").forEach(w=>w.style.display=w.dataset.n.includes(k)?"":"none")});
// Menu samping di HP: geser agar menu aktif terlihat
 try{const on=document.querySelector("nav a.on");if(on&&window.matchMedia&&matchMedia("(max-width:900px)").matches)on.scrollIntoView({inline:"nearest",block:"nearest"})}catch(e){}
})();
