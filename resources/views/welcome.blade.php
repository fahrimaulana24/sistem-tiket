<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Sistem Gate Akses Stadion</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&family=Archivo+Narrow:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<style>
:root {
  --bg:        #F4F6F5;
  --bg2:       #ECEEED;
  --surface:   #FFFFFF;
  --surface2:  #F8FAF9;
  --border:    #DDE4DF;
  --border2:   #C8D4CB;
  --text:      #0F1F14;
  --text2:     #3A5042;
  --muted:     #718C7A;
  --dim:       #A8BCB0;
  --green:     #1A7A3C;
  --green-l:   #228B47;
  --green-bg:  #E8F5ED;
  --green-mid: #4CAF72;
  --ok:        #1A7A3C;
  --ok-bg:     #E6F4EC;
  --ok-border: #A8D5B5;
  --err:       #C0392B;
  --err-bg:    #FDECEA;
  --err-border:#F1A89F;
  --dup:       #92660A;
  --dup-bg:    #FEF7E6;
  --dup-border:#F0D080;
  --mono: 'DM Mono', monospace;
  --display: 'Archivo Narrow', sans-serif;
  --body: 'DM Sans', sans-serif;
  --shadow-sm: 0 1px 3px rgba(15,31,20,.06), 0 1px 2px rgba(15,31,20,.04);
  --shadow-md: 0 4px 12px rgba(15,31,20,.08), 0 2px 4px rgba(15,31,20,.04);
}
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
body { background:var(--bg); color:var(--text); font-family:var(--body); font-size:14px; line-height:1.5; min-height:100vh; }

/* HEADER */
header { position:sticky; top:0; z-index:100; background:var(--surface); border-bottom:1px solid var(--border); box-shadow:var(--shadow-sm); }
.hdr { max-width:1300px; margin:auto; display:flex; align-items:center; justify-content:space-between; padding:0 24px; height:64px; gap:20px; }
.brand { display:flex; align-items:center; gap:12px; }
.logo-mark { width:38px; height:38px; background:var(--green); border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.brand-name { font-family:var(--display); font-size:13px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--text); line-height:1.2; }
.brand-sub { font-size:10px; color:var(--muted); letter-spacing:0.5px; font-family:var(--mono); margin-top:1px; }
.match { text-align:center; flex:1; }
.match-title { font-family:var(--display); font-size:15px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--text); line-height:1.2; }
.match-title .vs { color:var(--green); margin:0 6px; }
.match-sub { font-size:11px; color:var(--muted); font-family:var(--mono); margin-top:2px; }
.hdr-right { display:flex; align-items:center; gap:10px; }
.sys-badge { display:flex; align-items:center; gap:6px; background:var(--ok-bg); border:1px solid var(--ok-border); border-radius:20px; padding:5px 12px; font-size:11px; font-weight:600; font-family:var(--mono); color:var(--ok); letter-spacing:0.5px; white-space:nowrap; }
.dot-live { width:7px; height:7px; background:var(--ok); border-radius:50%; animation:pulseDot 2s ease-in-out infinite; }
@keyframes pulseDot { 0%,100%{opacity:1;transform:scale(1);} 50%{opacity:.5;transform:scale(1.3);} }
.clock { font-family:var(--mono); font-size:14px; font-weight:500; color:var(--text2); background:var(--surface2); border:1px solid var(--border); border-radius:8px; padding:6px 12px; letter-spacing:1px; white-space:nowrap; }

/* LAYOUT */
.container { max-width:1300px; margin:auto; padding:20px 24px 80px; display:grid; grid-template-columns:400px 1fr; gap:16px; }
.card { background:var(--surface); border:1px solid var(--border); border-radius:14px; box-shadow:var(--shadow-md); overflow:hidden; }
.section-label { padding:11px 18px; font-size:10px; font-family:var(--mono); font-weight:500; letter-spacing:2px; text-transform:uppercase; color:var(--muted); border-bottom:1px solid var(--border); background:var(--surface2); display:flex; align-items:center; gap:8px; }
.section-label::before { content:''; width:3px; height:14px; background:var(--green); border-radius:2px; flex-shrink:0; }

/* SCAN */
.scan-body { padding:18px; display:flex; flex-direction:column; gap:10px; }
.scan-input { width:100%; padding:13px 16px; background:var(--surface2); border:1.5px solid var(--border2); border-radius:10px; color:var(--text); font-family:var(--mono); font-size:14px; letter-spacing:2px; outline:none; transition:border-color .2s, box-shadow .2s, background .2s; }
.scan-input:focus { border-color:var(--green); background:#fff; box-shadow:0 0 0 3px rgba(26,122,60,.12); }
.scan-input::placeholder { color:var(--dim); letter-spacing:1px; font-size:12px; }
.scan-btn { width:100%; padding:13px; background:var(--green); border:none; border-radius:10px; color:#fff; font-family:var(--display); font-size:13px; font-weight:700; letter-spacing:2px; text-transform:uppercase; cursor:pointer; transition:background .2s, transform .1s, box-shadow .2s; box-shadow:0 2px 8px rgba(26,122,60,.25); }
.scan-btn:hover { background:var(--green-l); box-shadow:0 4px 14px rgba(26,122,60,.35); transform:translateY(-1px); }
.scan-btn:active { transform:translateY(0); }

/* QR */
.qr-area { padding:20px 18px; display:flex; flex-direction:column; align-items:center; gap:14px; border-top:1px solid var(--border); background:var(--surface2); }
.qr-frame { width:140px; height:140px; position:relative; display:flex; align-items:center; justify-content:center; }
.qr-frame::before,.qr-frame::after { content:''; position:absolute; width:22px; height:22px; border-color:var(--green); border-style:solid; }
.qr-frame::before { top:0; left:0; border-width:2.5px 0 0 2.5px; border-radius:3px 0 0 0; }
.qr-frame::after  { bottom:0; right:0; border-width:0 2.5px 2.5px 0; border-radius:0 0 3px 0; }
.qr-inner { position:relative; width:110px; height:110px; }
.qr-inner::before,.qr-inner::after { content:''; position:absolute; width:14px; height:14px; border-color:var(--border2); border-style:solid; }
.qr-inner::before { top:0; right:0; border-width:2px 2px 0 0; }
.qr-inner::after  { bottom:0; left:0; border-width:0 0 2px 2px; }
.qr-svg { width:100px; height:100px; animation:qrFloat 4s ease-in-out infinite; }
@keyframes qrFloat { 0%,100%{transform:translateY(0);} 50%{transform:translateY(-4px);} }
.scan-beam { position:absolute; left:8px; right:8px; height:1.5px; background:linear-gradient(90deg, transparent, var(--green), transparent); opacity:0.6; animation:beamMove 2.2s ease-in-out infinite; }
@keyframes beamMove { 0%{top:8px;} 100%{top:calc(100% - 10px);} }
.qr-caption { font-size:11px; font-family:var(--mono); color:var(--muted); letter-spacing:1.5px; text-transform:uppercase; transition:color .3s; }

/* RESULT */
.result-box { padding:22px 18px; text-align:center; border-top:1px solid var(--border); min-height:120px; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:6px; transition:background .3s; }
.result-box.s-ok  { background:var(--ok-bg); }
.result-box.s-err { background:var(--err-bg); }
.result-box.s-dup { background:var(--dup-bg); }
.result-box.s-wait{ background:var(--surface); }
.result-icon { width:40px; height:40px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:18px; font-weight:700; margin-bottom:2px; transition:all .25s; }
.s-ok  .result-icon { background:var(--ok);  color:#fff; }
.s-err .result-icon { background:var(--err); color:#fff; }
.s-dup .result-icon { background:var(--dup); color:#fff; }
.s-wait .result-icon { background:var(--border2); color:var(--muted); }
.result-status { font-family:var(--display); font-size:18px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; transition:color .3s; }
.s-ok  .result-status { color:var(--ok); }
.s-err .result-status { color:var(--err); }
.s-dup .result-status { color:var(--dup); }
.s-wait .result-status { color:var(--muted); }
.result-desc { font-size:12px; color:var(--muted); font-family:var(--mono); letter-spacing:0.5px; }
@keyframes flashBg { 0%{opacity:.6;} 100%{opacity:1;} }
.result-box.flashing { animation:flashBg .35s ease-out; }

/* INFO */
.info-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; padding:16px; }
.info-box { background:var(--surface2); border:1px solid var(--border); border-radius:10px; padding:12px 14px; transition:border-color .2s, background .2s; }
.info-box.active-box { border-color:var(--ok-border); background:var(--ok-bg); }
.info-label { font-size:10px; font-family:var(--mono); color:var(--dim); letter-spacing:1.5px; text-transform:uppercase; margin-bottom:5px; }
.info-val { font-family:var(--display); font-size:17px; font-weight:600; color:var(--text); transition:color .2s; }
.info-val.pop { animation:popIn .3s ease-out; color:var(--green); }
@keyframes popIn { 0%{transform:scale(.85);opacity:0;} 60%{transform:scale(1.05);} 100%{transform:scale(1);opacity:1;} }

/* STATS */
.stats-bar { display:grid; grid-template-columns:1fr 1fr 1fr; gap:10px; padding:0 16px 16px; }
.stat-box { background:var(--surface2); border:1px solid var(--border); border-radius:10px; padding:12px; text-align:center; }
.stat-num { font-family:var(--display); font-size:24px; font-weight:700; line-height:1; margin-bottom:4px; }
.stat-num.total { color:var(--text2); }
.stat-num.ok    { color:var(--ok); }
.stat-num.err   { color:var(--err); }
.stat-label { font-size:10px; font-family:var(--mono); color:var(--muted); letter-spacing:1px; text-transform:uppercase; }

/* LOG */
.log-wrap { overflow-y:auto; max-height:260px; }
.log-wrap::-webkit-scrollbar { width:5px; }
.log-wrap::-webkit-scrollbar-track { background:transparent; }
.log-wrap::-webkit-scrollbar-thumb { background:var(--border2); border-radius:3px; }
table { width:100%; border-collapse:collapse; }
th { padding:10px 14px; text-align:left; font-family:var(--mono); font-size:10px; letter-spacing:1.5px; color:var(--muted); border-bottom:1px solid var(--border); background:var(--surface2); position:sticky; top:0; font-weight:500; }
td { padding:10px 14px; border-bottom:1px solid var(--border); font-family:var(--mono); font-size:12px; color:var(--text2); transition:background .15s; }
tr:last-child td { border-bottom:none; }
tr:hover td { background:var(--surface2); }
.new-row td { animation:rowIn .35s ease-out; }
@keyframes rowIn { 0%{opacity:0;transform:translateY(-6px);} 100%{opacity:1;transform:translateY(0);} }
.badge-tag { display:inline-block; padding:3px 9px; border-radius:5px; font-size:10px; font-family:var(--mono); font-weight:500; letter-spacing:1px; text-transform:uppercase; }
.badge-ok  { background:var(--ok-bg);  color:var(--ok);  border:1px solid var(--ok-border); }
.badge-err { background:var(--err-bg); color:var(--err); border:1px solid var(--err-border); }
.badge-dup { background:var(--dup-bg); color:var(--dup); border:1px solid var(--dup-border); }

/* TICKER */
.ticker { position:fixed; bottom:0; left:0; right:0; background:var(--surface); border-top:1px solid var(--border); padding:7px 0; overflow:hidden; z-index:100; }
.ticker-inner { display:flex; gap:48px; white-space:nowrap; animation:tickScroll 25s linear infinite; }
@keyframes tickScroll { 0%{transform:translateX(0);} 100%{transform:translateX(-50%);} }
.ticker-item { font-family:var(--mono); font-size:11px; color:var(--muted); letter-spacing:1.5px; display:flex; align-items:center; gap:8px; }
.ticker-dot { width:5px; height:5px; background:var(--green); border-radius:50%; flex-shrink:0; }
.ticker-item strong { color:var(--green); font-weight:600; }

@media(max-width:900px){ .container{grid-template-columns:1fr;} }
</style>
</head>
<body>

<header>
  <div class="hdr">
    <div class="brand">
      <div class="logo-mark">
        <svg width="22" height="22" viewBox="0 0 22 22" fill="none">
          <path d="M3 11L9 17L19 6" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div>
        <div class="brand-name">Sistem Gate Akses Stadion</div>
        <div class="brand-sub">VALIDASI TIKET REAL-TIME</div>
      </div>
    </div>

    <div class="match">
      <div class="match-title">PERSEBAYA SURABAYA <span class="vs">VS</span> AREMA FC</div>
      <div class="match-sub">Liga 1 Indonesia &nbsp;·&nbsp; Gelora Bung Tomo</div>
    </div>

    <div class="hdr-right">
      <div class="sys-badge"><span class="dot-live"></span>SISTEM AKTIF</div>
      <div class="clock" id="clock">--:--:--</div>
    </div>
  </div>
</header>

<div class="container">

  <!-- LEFT -->
  <div class="card">
    <div class="section-label">Area Scan Tiket</div>
    <div class="scan-body">
      <input class="scan-input" id="barcode" placeholder="Scan atau ketik kode tiket..." autocomplete="off" onkeydown="if(event.key==='Enter') scan()"/>
      <button class="scan-btn" onclick="scan()">Proses Tiket</button>
    </div>

    <div class="qr-area">
      <div class="qr-frame">
        <div class="scan-beam"></div>
        <div class="qr-inner">
          <svg class="qr-svg" id="qrSvg" viewBox="0 0 100 100" fill="none">
            <rect x="5"  y="5"  width="30" height="30" rx="3" stroke="#1A7A3C" stroke-width="2"   fill="#E8F5ED"/>
            <rect x="11" y="11" width="18" height="18" rx="2" stroke="#1A7A3C" stroke-width="1.5" fill="#C2E4CC"/>
            <rect x="15" y="15" width="10" height="10" rx="1" fill="#1A7A3C"/>
            <rect x="65" y="5"  width="30" height="30" rx="3" stroke="#1A7A3C" stroke-width="2"   fill="#E8F5ED"/>
            <rect x="71" y="11" width="18" height="18" rx="2" stroke="#1A7A3C" stroke-width="1.5" fill="#C2E4CC"/>
            <rect x="75" y="15" width="10" height="10" rx="1" fill="#1A7A3C"/>
            <rect x="5"  y="65" width="30" height="30" rx="3" stroke="#1A7A3C" stroke-width="2"   fill="#E8F5ED"/>
            <rect x="11" y="71" width="18" height="18" rx="2" stroke="#1A7A3C" stroke-width="1.5" fill="#C2E4CC"/>
            <rect x="15" y="75" width="10" height="10" rx="1" fill="#1A7A3C"/>
            <rect class="dm" x="40" y="5"  width="6" height="6" rx="1" fill="#1A7A3C" opacity=".8"/>
            <rect class="dm" x="50" y="5"  width="6" height="6" rx="1" fill="#4CAF72" opacity=".6"/>
            <rect class="dm" x="40" y="14" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".9"/>
            <rect class="dm" x="50" y="14" width="6" height="6" rx="1" fill="#4CAF72" opacity=".5"/>
            <rect class="dm" x="58" y="14" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".7"/>
            <rect class="dm" x="40" y="22" width="6" height="6" rx="1" fill="#4CAF72" opacity=".6"/>
            <rect class="dm" x="58" y="22" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".8"/>
            <rect class="dm" x="5"  y="40" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".7"/>
            <rect class="dm" x="14" y="40" width="6" height="6" rx="1" fill="#4CAF72" opacity=".5"/>
            <rect class="dm" x="22" y="40" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".9"/>
            <rect class="dm" x="40" y="40" width="6" height="6" rx="1" fill="#4CAF72" opacity=".7"/>
            <rect class="dm" x="50" y="40" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".5"/>
            <rect class="dm" x="58" y="40" width="6" height="6" rx="1" fill="#4CAF72" opacity=".4"/>
            <rect class="dm" x="67" y="40" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".8"/>
            <rect class="dm" x="76" y="40" width="6" height="6" rx="1" fill="#4CAF72" opacity=".6"/>
            <rect class="dm" x="89" y="40" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".7"/>
            <rect class="dm" x="5"  y="50" width="6" height="6" rx="1" fill="#4CAF72" opacity=".5"/>
            <rect class="dm" x="22" y="50" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".7"/>
            <rect class="dm" x="40" y="50" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".9"/>
            <rect class="dm" x="58" y="50" width="6" height="6" rx="1" fill="#4CAF72" opacity=".6"/>
            <rect class="dm" x="76" y="50" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".8"/>
            <rect class="dm" x="89" y="50" width="6" height="6" rx="1" fill="#4CAF72" opacity=".4"/>
            <rect class="dm" x="5"  y="58" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".8"/>
            <rect class="dm" x="14" y="58" width="6" height="6" rx="1" fill="#4CAF72" opacity=".6"/>
            <rect class="dm" x="40" y="58" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".5"/>
            <rect class="dm" x="58" y="58" width="6" height="6" rx="1" fill="#4CAF72" opacity=".9"/>
            <rect class="dm" x="67" y="58" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".7"/>
            <rect class="dm" x="89" y="58" width="6" height="6" rx="1" fill="#4CAF72" opacity=".8"/>
            <rect class="dm" x="40" y="67" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".6"/>
            <rect class="dm" x="50" y="67" width="6" height="6" rx="1" fill="#4CAF72" opacity=".8"/>
            <rect class="dm" x="67" y="67" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".5"/>
            <rect class="dm" x="76" y="67" width="6" height="6" rx="1" fill="#4CAF72" opacity=".9"/>
            <rect class="dm" x="89" y="67" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".4"/>
            <rect class="dm" x="40" y="76" width="6" height="6" rx="1" fill="#4CAF72" opacity=".7"/>
            <rect class="dm" x="58" y="76" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".8"/>
            <rect class="dm" x="76" y="76" width="6" height="6" rx="1" fill="#4CAF72" opacity=".6"/>
            <rect class="dm" x="89" y="76" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".7"/>
            <rect class="dm" x="40" y="89" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".9"/>
            <rect class="dm" x="50" y="89" width="6" height="6" rx="1" fill="#4CAF72" opacity=".5"/>
            <rect class="dm" x="67" y="89" width="6" height="6" rx="1" fill="#1A7A3C" opacity=".7"/>
            <rect class="dm" x="89" y="89" width="6" height="6" rx="1" fill="#4CAF72" opacity=".6"/>
          </svg>
        </div>
      </div>
      <div class="qr-caption" id="qrCaption">Siap memindai tiket</div>
    </div>

    <div class="result-box s-wait" id="resultBox">
      <div class="result-icon" id="resultIcon">—</div>
      <div class="result-status" id="resultStatus">Menunggu Scan</div>
      <div class="result-desc" id="resultDesc">Arahkan tiket ke scanner...</div>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="card">
    <div class="section-label">Informasi Tiket</div>
    <div class="info-grid">
      <div class="info-box" id="boxName"><div class="info-label">Nama</div><div class="info-val" id="name">—</div></div>
      <div class="info-box" id="boxSeat"><div class="info-label">Nomor Kursi</div><div class="info-val" id="seat">—</div></div>
      <div class="info-box" id="boxTribune"><div class="info-label">Tribun</div><div class="info-val" id="tribune">—</div></div>
      <div class="info-box" id="boxGate"><div class="info-label">Gate Masuk</div><div class="info-val" id="gate">—</div></div>
    </div>

    <div class="stats-bar">
      <div class="stat-box"><div class="stat-num total" id="statTotal">0</div><div class="stat-label">Total Scan</div></div>
      <div class="stat-box"><div class="stat-num ok" id="statOk">0</div><div class="stat-label">Masuk</div></div>
      <div class="stat-box"><div class="stat-num err" id="statErr">0</div><div class="stat-label">Ditolak</div></div>
    </div>

    <div class="section-label">Log Scan</div>
    <div class="log-wrap">
      <table>
        <thead><tr><th>#</th><th>Kode</th><th>Nama</th><th>Status</th><th>Waktu</th></tr></thead>
        <tbody id="log"></tbody>
      </table>
    </div>
  </div>

</div>

<div class="ticker">
  <div class="ticker-inner">
    <span class="ticker-item"><span class="ticker-dot"></span>PERSEBAYA SURABAYA VS AREMA FC &nbsp;·&nbsp; GELORA BUNG TOMO &nbsp;·&nbsp; <strong>LIGA 1 INDONESIA</strong></span>
    <span class="ticker-item"><span class="ticker-dot"></span>GATE A BUKA &nbsp;·&nbsp; GATE B BUKA &nbsp;·&nbsp; GATE C BUKA &nbsp;·&nbsp; <strong>PINTU VIP BUKA</strong></span>
    <span class="ticker-item"><span class="ticker-dot"></span>MOHON SIAPKAN TIKET SEBELUM MEMASUKI GATE &nbsp;·&nbsp; DILARANG MEMBAWA BENDA BERBAHAYA</span>
    <span class="ticker-item"><span class="ticker-dot"></span>PERSEBAYA SURABAYA VS AREMA FC &nbsp;·&nbsp; GELORA BUNG TOMO &nbsp;·&nbsp; <strong>LIGA 1 INDONESIA</strong></span>
    <span class="ticker-item"><span class="ticker-dot"></span>GATE A BUKA &nbsp;·&nbsp; GATE B BUKA &nbsp;·&nbsp; GATE C BUKA &nbsp;·&nbsp; <strong>PINTU VIP BUKA</strong></span>
    <span class="ticker-item"><span class="ticker-dot"></span>MOHON SIAPKAN TIKET SEBELUM MEMASUKI GATE &nbsp;·&nbsp; DILARANG MEMBAWA BENDA BERBAHAYA</span>
  </div>
</div>

<script>
const db = {
  "T1":{name:"Ahmad Fauzi",    seat:"A-01",tribune:"VIP",    gate:"Gate B2"},
  "T2":{name:"Budi Santoso",   seat:"B-03",tribune:"Utara",  gate:"Gate B2"},
  "T3":{name:"Dewi Rahayu",    seat:"C-12",tribune:"Selatan",gate:"Gate C1"},
  "T4":{name:"Eko Prasetyo",   seat:"D-07",tribune:"Timur",  gate:"Gate A1"},
  "T5":{name:"Fitri Handayani",seat:"E-22",tribune:"VIP",    gate:"Gate B2"},
};
let used=new Set(), scanCount=0, okCount=0, errCount=0;

function nowTime(){ return new Date().toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit',second:'2-digit'}); }
setInterval(()=>{ document.getElementById('clock').textContent=nowTime(); },1000);
document.getElementById('clock').textContent=nowTime();

const modules=document.querySelectorAll('.dm');
setInterval(()=>{ modules.forEach(m=>{ if(Math.random()<.25) m.style.opacity=(Math.random()*.5+.4).toFixed(2); }); },300);

function scan(){
  const input=document.getElementById('barcode');
  const v=input.value.trim().toUpperCase();
  input.value=''; input.focus();
  if(!v) return;

  scanCount++;
  document.getElementById('statTotal').textContent=scanCount;
  const ticket=db[v];
  let sk,icon,statusText,desc;

  if(ticket){
    if(used.has(v)){ sk='dup';icon='!';statusText='Tiket Duplikat';desc='Tiket ini sudah digunakan sebelumnya.'; }
    else { used.add(v); okCount++; document.getElementById('statOk').textContent=okCount; sk='ok';icon='✓';statusText='Akses Diterima';desc='Selamat datang di Gelora Bung Tomo!'; }
  } else {
    errCount++; document.getElementById('statErr').textContent=errCount;
    sk='err';icon='✕';statusText='Tiket Tidak Valid';desc='Kode tiket tidak ditemukan dalam sistem.';
  }

  const box=document.getElementById('resultBox');
  box.className=`result-box s-${sk} flashing`;
  setTimeout(()=>box.classList.remove('flashing'),400);
  document.getElementById('resultIcon').textContent=icon;
  document.getElementById('resultStatus').textContent=statusText;
  document.getElementById('resultDesc').textContent=desc;

  ['name','seat','tribune','gate'].forEach((f,i)=>{
    const el=document.getElementById(f);
    const bx=document.getElementById(['boxName','boxSeat','boxTribune','boxGate'][i]);
    if(ticket){ el.textContent=ticket[f]; el.classList.add('pop'); bx.classList.add('active-box'); setTimeout(()=>{el.classList.remove('pop');bx.classList.remove('active-box');},600); }
    else el.textContent='—';
  });

  const cap=document.getElementById('qrCaption');
  cap.style.color=sk==='ok'?'var(--ok)':sk==='err'?'var(--err)':'var(--dup)';
  cap.textContent={ok:'Tiket valid — akses diberikan',err:'Tiket tidak valid',dup:'Tiket sudah digunakan'}[sk];
  setTimeout(()=>{cap.textContent='Siap memindai tiket';cap.style.color='';},3000);

  const qr=document.getElementById('qrSvg');
  const qrCol={ok:'#1A7A3C',err:'#C0392B',dup:'#92660A'}[sk];
  qr.querySelectorAll('[fill="#1A7A3C"],[fill="#4CAF72"],[fill="#C2E4CC"],[fill="#E8F5ED"]').forEach(e=>e.setAttribute('fill',qrCol));
  qr.querySelectorAll('[stroke="#1A7A3C"]').forEach(e=>e.setAttribute('stroke',qrCol));
  setTimeout(()=>{
    qr.querySelectorAll('[fill]').forEach(e=>{if(e.getAttribute('fill')===qrCol)e.setAttribute('fill','#1A7A3C');});
    qr.querySelectorAll('[stroke]').forEach(e=>{if(e.getAttribute('stroke')===qrCol)e.setAttribute('stroke','#1A7A3C');});
  },1200);

  const tbody=document.getElementById('log');
  const tr=document.createElement('tr');
  tr.className='new-row';
  const bc={ok:'badge-ok',err:'badge-err',dup:'badge-dup'}[sk];
  const bt={ok:'Valid',err:'Invalid',dup:'Duplikat'}[sk];
  tr.innerHTML=`<td style="color:var(--muted)">${scanCount}</td><td style="font-weight:500">${v}</td><td>${ticket?ticket.name:'—'}</td><td><span class="badge-tag ${bc}">${bt}</span></td><td style="color:var(--muted)">${nowTime()}</td>`;
  tbody.insertBefore(tr,tbody.firstChild);
}
</script>
</body>
</html>