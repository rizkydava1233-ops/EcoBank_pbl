/* Halaman beranda publik EcoBank. Ubah teks kontak/alamat di CONFIG di bawah. */
const CONFIG={
  nama:'EcoBank',
  tagline:'Bank sampah digital: setor, kumpulkan poin, tukar reward.',
  admin:[['Admin 1','0812-0000-0001'],['Admin 2','0812-0000-0002']],
  alamat:'Jl. Contoh No. 1, Singosari, Kab. Malang, Jawa Timur',
  jam:['Senin - Jumat','08.00 - 15.00 WIB'],
  regulasi:[
    ['Permen LHK No. 14/2021','Peraturan Menteri Lingkungan Hidup dan Kehutanan Nomor 14 Tahun 2021','Mengatur pengelolaan sampah pada bank sampah: pembentukan, kegiatan, dan pelaporan bank sampah.'],
    ['PP No. 81/2012','Pengelolaan Sampah Rumah Tangga dan Sampah Sejenis Sampah Rumah Tangga','Menjabarkan kewajiban pengurangan dan penanganan sampah rumah tangga, termasuk pemilahan dan pengumpulan.'],
    ['UU No. 18/2008','Undang-Undang Nomor 18 Tahun 2008 tentang Pengelolaan Sampah','Dasar hukum pengelolaan sampah nasional, termasuk hak dan kewajiban masyarakat, pemerintah, dan pelaku usaha.']
  ]
};
let PUB={stats:null},LMAP=null;
const PH='<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>';
const sc=id=>{const e=document.getElementById(id);if(e)e.scrollIntoView({behavior:'smooth'});const l=document.querySelector('.ld .links');l&&l.classList.remove('on');return false};
const NAVL=[['hero','Beranda'],['tentang','Tentang'],['regulasi','Regulasi'],['lokasi','Lokasi'],['panduan','Panduan'],['helpdesk','Helpdesk']];
const ROLES=[
 ['Nasabah','home',['Daftar dan masuk sebagai nasabah.','Buka menu Setor, pilih jenis dan perkiraan berat sampah, lalu tentukan jadwal dan alamat jemput.','Petugas datang, menimbang, dan memotret setoran.','Poin masuk ke akun. Tukarkan di menu Tukar dengan reward yang tersedia.']],
 ['Petugas','truck',['Daftar sebagai petugas, lalu tunggu persetujuan admin.','Ambil permintaan jemput yang masih menunggu.','Tekan Berangkat saat menuju lokasi nasabah.','Masukkan berat aktual dan foto bukti untuk menyelesaikan tugas.']],
 ['Admin','chart',['Setujui pendaftaran petugas baru.','Atur tarif poin per kg dan katalog reward.','Terbitkan konten edukasi dan pengumuman.','Pantau ringkasan dan ekspor laporan bulanan (CSV).']]
];
function landing(){
 const L=window.LOKASI||[];
 return `<div class="ld">
 <header class="nv" id="nv"><div class="wr">
  <a class="brand" onclick="return sc('hero')" href="#"><div class="mk">${ic('leaf')}</div><span>${CONFIG.nama}</span></a>
  <div class="links" id="lk">${NAVL.map(x=>`<a onclick="return sc('${x[0]}')">${x[1]}</a>`).join('')}</div>
  <div class="right"><button class="login" onclick="showAuth('login')">Login</button><button class="burger" aria-label="Menu" onclick="document.getElementById('lk').classList.toggle('on')">${ic('menu')}</button></div>
 </div></header>

 <section class="hero" id="hero"><div class="wr">
  <h1>${CONFIG.nama}<br><em>Bank Sampah</em> Digital</h1>
  <p>${esc(CONFIG.tagline)}</p>
  <div class="cta"><button class="bt ow" onclick="showAuth('reg','nasabah')">Pendaftaran Nasabah</button><button class="bt ow" onclick="showAuth('reg','petugas')">Pendaftaran Petugas</button></div>
 </div></section>

 <section id="tentang"><div class="wr about">
  <div class="art"><div class="c1">${ic('recycle')}</div><div class="c2"></div><div class="c3">${ic('leaf')}</div></div>
  <div><span class="eyebrow pill">Tentang Kami</span><h2 class="t">${CONFIG.nama}</h2>
   <p>${CONFIG.nama} adalah platform digital berbasis website yang menghubungkan nasabah dengan petugas penjemputan untuk mengelola sampah yang bisa didaur ulang.</p>
   <p>Nasabah cukup meminta jemput, petugas menimbang di tempat, dan poin otomatis masuk ke akun. Poin bisa ditukar dengan reward. Semua catatan transaksi tersimpan rapi dan transparan, sehingga mempermudah pemantauan oleh admin.</p></div>
 </div></section>

 <section class="sts"><div class="wr sg" id="stt">
  <div><b data-k="nasabah">0</b><span>Nasabah</span></div><div><b data-k="petugas">0</b><span>Petugas</span></div>
  <div><b data-k="setoran">0</b><span>Setoran Selesai</span></div><div><b data-k="kg">0</b><span>Total Reduksi Sampah (kg)</span></div>
 </div></section>

 <section id="panduan"><div class="wr">
  <span class="eyebrow">Panduan Pengguna</span><h2 class="t">Cara Menggunakan <em>${CONFIG.nama}</em></h2>
  <p style="max-width:620px;margin-bottom:36px">Ikuti langkah singkat sesuai jenis akun Anda.</p>
  <div class="cards">${ROLES.map(r=>`<div class="card"><div class="bd"><div class="role"><i>${ic(r[1])}</i><h3>Panduan ${r[0]}</h3></div><ol class="steps">${r[2].map(s=>`<li>${s}</li>`).join('')}</ol></div></div>`).join('')}</div>
  <div class="help"><div><b>Masih membutuhkan bantuan?</b><p>Hubungi Help Desk untuk informasi dan bantuan lebih lanjut.</p></div><button class="bt gr" onclick="sc('helpdesk')">Hubungi Help Desk</button></div>
 </div></section>

 <section class="alt" id="regulasi"><div class="wr">
  <span class="eyebrow">Dasar Hukum</span><h2 class="t" style="margin-bottom:28px">Regulasi Terkait</h2>
  ${CONFIG.regulasi.map(r=>`<details><summary><div><b>${esc(r[0])}</b><span>${esc(r[1])}</span></div></summary><p>${esc(r[2])}</p></details>`).join('')}
  <div class="tri">
   <div class="ph"><i>${ic('home')}</i><h3>Kumpulkan</h3><div>Mulai dari rumah, kumpulkan sampah terpilah dan jadikan langkah kecil untuk perubahan besar</div></div>
   <div class="ph b"><i>${ic('recycle')}</i><h3>Pilah</h3><div>Ayo pilah sampahmu! Bedakan yang bisa didaur ulang dan yang tidak agar bumi tetap bersih</div></div>
   <div class="ph c"><i>${ic('leaf')}</i><h3>Kelola</h3><div>Kelola sampah jadi manfaat: ubah limbah jadi peluang demi lingkungan yang lebih hijau</div></div>
  </div>
 </div></section>

 <section id="lokasi"><div class="wr">
  <span class="eyebrow">Titik Lokasi</span><h2 class="t" style="margin-bottom:24px">Lokasi Bank Sampah</h2>
  <div class="flt">
   <div><label>Jenis Bank Sampah</label><select id="fj" onchange="mapF('j')"></select></div>
   <div><label>Kota / Kabupaten</label><select id="fk" onchange="mapF('k')"></select></div>
   <div><label>Kecamatan</label><select id="fc" onchange="mapF('c')"></select></div>
   <div><label>Kelurahan / Desa</label><select id="fl" onchange="mapF('l')"></select></div>
  </div>
  <div id="map"></div><p class="cnt" id="mc"></p>
 </div></section>

 <section class="alt" id="helpdesk"><div class="wr hd">
  <div class="art"><div class="c1">${ic('users')}</div><div class="c2"></div><div class="c3">${ic('leaf')}</div></div>
  <div><span class="eyebrow pill">Ada kendala terkait bank sampah?</span><h2 class="t">Hubungi Help Desk kami</h2>
   <div class="cts">${CONFIG.admin.map(a=>`<a class="ct" href="tel:${a[1].replace(/[^0-9+]/g,'')}"><div><b>${esc(a[0])}</b><span>${esc(a[1])}</span></div><i>${PH}</i></a>`).join('')}</div>
   <p class="addr"><b>Alamat:</b><br>${esc(CONFIG.alamat)}<br><b>Jam Operasional:</b><br>${esc(CONFIG.jam[0])}, ${esc(CONFIG.jam[1])}</p></div>
 </div></section>

 <footer><div class="wr"><div class="fg">
  <div><h4>${CONFIG.nama}</h4><p>${esc(CONFIG.tagline)}</p></div>
  <div><h4>Tautan Cepat</h4><ul>${[['hero','Beranda'],['tentang','Tentang Kami'],['regulasi','Regulasi'],['helpdesk','Hubungi Kami']].map(x=>`<li><a onclick="return sc('${x[0]}')">${x[1]}</a></li>`).join('')}</ul></div>
  <div><h4>Layanan</h4><ul><li><a onclick="showAuth('reg','nasabah')">Pendaftaran Nasabah</a></li><li><a onclick="showAuth('reg','petugas')">Pendaftaran Petugas</a></li><li><a onclick="return sc('lokasi')">Lokasi Bank Sampah</a></li><li><a onclick="showAuth('login')">Login</a></li></ul></div>
  <div><h4>Kontak</h4><p><b>Alamat:</b><br>${esc(CONFIG.alamat)}<br><b>Jam Operasional:</b><br>${esc(CONFIG.jam[0])}<br>${esc(CONFIG.jam[1])}</p></div>
 </div><div class="cp">© ${new Date().getFullYear()} ${CONFIG.nama}. Bank sampah digital.</div></div></footer>
 </div>`}
function landFill(){
 const s=PUB.stats;
 if(s)document.querySelectorAll('#stt b').forEach(b=>{const t=+s[b.dataset.k]||0,d=b.dataset.k=='kg'?1:0;if(b.dataset.v==t)return;b.dataset.v=t;let i=0;const f=()=>{i=Math.min(1,i+.04);const v=t*(1-Math.pow(1-i,3));b.textContent=v.toLocaleString('id-ID',{maximumFractionDigits:d});if(i<1)requestAnimationFrame(f)};f()});
}
async function landInit(){
 const nv=document.getElementById('nv'),f=()=>nv&&nv.classList.toggle('sc',scrollY>40);
 if(window._lsc)removeEventListener('scroll',window._lsc);window._lsc=f;addEventListener('scroll',f,{passive:true});f();
 landMap();landFill();
 const j=await api('public');if(j){PUB=j;landFill()}
}
const uniq=a=>[...new Set(a)].sort();
function opt(id,all,vals,cur){const e=document.getElementById(id);e.innerHTML=`<option value="">${all}</option>`+vals.map(v=>`<option${v==cur?' selected':''}>${esc(v)}</option>`).join('')}
function mapF(from){
 const L=window.LOKASI||[],g=id=>document.getElementById(id).value;
 let j=g('fj'),k=g('fk'),c=g('fc'),l=g('fl');
 if(from=='k'){c='';l=''}if(from=='c')l='';
 const A=L.filter(x=>(!j||x.jenis==j)),B=A.filter(x=>!k||x.kota==k),C=B.filter(x=>!c||x.kec==c);
 opt('fj','Semua Jenis',uniq(L.map(x=>x.jenis)),j);opt('fk','Semua Kota',uniq(A.map(x=>x.kota)),k);
 opt('fc','Semua Kecamatan',uniq(B.map(x=>x.kec)),c);opt('fl','Semua Kelurahan',uniq(C.map(x=>x.kel)),l);
 const R=C.filter(x=>!l||x.kel==l);
 if(!LMAP)return;LMAP.g.clearLayers();
 R.forEach(x=>L_.circleMarker([x.lat,x.lng],{radius:8,color:'#fff',weight:2,fillColor:x.jenis=='Bank Sampah Induk'?'#e08a1e':'#00a557',fillOpacity:1}).bindPopup(`<b>${esc(x.nama)}</b><br>${esc(x.jenis)}<br>${esc(x.kel)}, ${esc(x.kec)}<br>${esc(x.kota)}`).addTo(LMAP.g));
 if(R.length)LMAP.fitBounds(R.map(x=>[x.lat,x.lng]),{padding:[40,40],maxZoom:15});
 document.getElementById('mc').textContent=R.length+' lokasi ditampilkan. Oranye: Bank Sampah Induk, hijau: Bank Sampah Unit.';
}
let L_=window.L;
function landMap(){
 L_=window.L;const el=document.getElementById('map');
 if(!L_){el.innerHTML='<p style="padding:24px">Peta tidak dapat dimuat. Periksa koneksi internet.</p>';mapF();return}
 if(LMAP){LMAP.remove();LMAP=null}
 LMAP=L_.map(el,{scrollWheelZoom:false}).setView([-7.95,112.63],11);
 L_.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; OpenStreetMap'}).addTo(LMAP);
 LMAP.g=L_.layerGroup().addTo(LMAP);
 LMAP.on('click',()=>LMAP.scrollWheelZoom.enable());
 mapF();
}
