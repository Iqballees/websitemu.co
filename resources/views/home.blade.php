<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>websitemu.co — Jasa Pembuatan Website</title>
<meta name="description" content="Jasa pembuatan website mulai Rp800rb. Desain rapi, cepat, siap online — sudah termasuk domain, hosting, dan gratis logo. Konsultasi gratis via WhatsApp.">
<meta property="og:title" content="websitemu.co — Jasa Pembuatan Website">
<meta property="og:image" content="{{ asset('img/logo-horizontal.png') }}">
<meta property="og:description" content="Desain rapi, cepat, dan siap online. Mulai Rp800rb, gratis logo. Konsultasi gratis via WhatsApp.">
<link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
<link rel="apple-touch-icon" href="{{ asset('img/apple-touch-icon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@verbatim
<style>
  :root{
    --bg:#F2F4F8;
    --surface:#FFFFFF;
    --ink:#0A0F2C;
    --gray:#9AA1B8;
    --muted:#5E6584;
    --line:#E3E7EF;
    --dark:#0A1150;
    --dark-2:#0E1A6B;
    --navy:#1A2FA8;
    --navy-deep:#101B66;
    --blue:#2F7BF6;
    --blue-strong:#2563EB;
    --sky:#5BC8FA;
    --wa:#1FAF54;
    --gold-1:#F7DD8A;
    --gold-2:#D9A521;
    --r-xl:28px;
    --r-lg:20px;
    --max:1240px;
    --ease:cubic-bezier(.22,1,.36,1);
  }
  *{box-sizing:border-box;margin:0;padding:0}
  html{scroll-behavior:smooth;scroll-padding-top:90px}
  body{font-family:Inter,system-ui,-apple-system,sans-serif;color:var(--ink);background:var(--bg);line-height:1.55;font-size:16px;-webkit-font-smoothing:antialiased;overflow-x:hidden}
  h1,h2,h3,h4,h5{font-family:Inter,system-ui,sans-serif;letter-spacing:-.035em;line-height:1.04;font-weight:600}
  a{color:inherit;text-decoration:none}
  img{display:block;max-width:100%}
  button{font:inherit}
  .wrap{max-width:var(--max);margin:0 auto;padding:0 32px}
  section{padding:120px 0;position:relative}
  .muted{color:var(--gray)}

  /* section head: label kiri, judul kanan */
  .sec-head{display:grid;grid-template-columns:1fr 3fr;gap:32px;align-items:start;margin-bottom:64px}
  .label{font-size:14px;font-weight:500;color:var(--muted);padding-top:12px;display:flex;align-items:center;gap:8px}
  .label::before{content:"";width:6px;height:6px;border-radius:50%;background:var(--blue)}
  .sec-head h2,.h2{font-size:clamp(34px,4.6vw,60px)}
  .sec-head p{margin-top:22px;font-size:17px;color:var(--muted);max-width:520px}

  /* pill buttons dengan dot */
  .pill-btn{display:inline-flex;align-items:center;gap:14px;font-weight:600;font-size:15px;padding:8px 8px 8px 22px;border-radius:999px;border:0;cursor:pointer;transition:background .3s var(--ease),color .3s var(--ease),transform .3s var(--ease);white-space:nowrap}
  .pill-btn .dot{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;transition:transform .4s var(--ease)}
  .pill-btn .dot svg{width:18px;height:18px;fill:currentColor}
  .pill-btn:hover .dot{transform:rotate(-45deg) scale(1.08)}
  .pill-btn.wa .dot svg{width:18px;height:18px}
  .pill-btn.wa:hover .dot{transform:scale(1.12)}
  .pb-dark{background:var(--ink);color:#fff}.pb-dark .dot{background:#fff;color:var(--ink)}
  .pb-dark:hover{background:var(--navy)}
  .pb-light{background:#fff;color:var(--ink)}.pb-light .dot{background:var(--ink);color:#fff}
  .pb-light:hover{background:var(--sky)}
  .pb-wa{background:var(--wa);color:#fff}.pb-wa .dot{background:#fff;color:var(--wa)}
  .pb-wa:hover{background:#18984A}
  .pb-sm{font-size:14px;padding:6px 6px 6px 18px;gap:10px}
  .pb-sm .dot{width:28px;height:28px}
  .pb-sm .dot svg{width:15px;height:15px}

  /* ===== header ===== */
  header{position:fixed;top:14px;left:0;right:0;z-index:80;transition:transform .45s var(--ease)}
  header.hide{transform:translateY(-130%)}
  .nav{display:flex;align-items:center;justify-content:space-between;gap:16px;max-width:1400px;margin:0 auto;padding:0 24px}
  .logo{display:flex;align-items:center;background:#fff;border-radius:999px;padding:8px 18px;box-shadow:0 6px 24px -12px rgba(10,15,44,.35)}
  .logo img{height:34px;width:auto}
  .nav-links{display:flex;gap:4px;background:#fff;border-radius:999px;padding:5px;box-shadow:0 6px 24px -12px rgba(10,15,44,.35)}
  .nav-links a{font-size:14.5px;font-weight:500;padding:9px 18px;border-radius:999px;transition:background .25s,color .25s}
  .nav-links a:hover{background:var(--bg)}
  .nav-links a.active{background:var(--ink);color:#fff}
  .nav-right{display:flex;align-items:center;gap:8px}
  .icon-btn{width:48px;height:48px;border-radius:50%;background:#fff;display:grid;place-items:center;box-shadow:0 6px 24px -12px rgba(10,15,44,.35);transition:transform .3s var(--ease),background .3s}
  .icon-btn svg{width:21px;height:21px}
  .icon-btn:hover{transform:translateY(-2px) rotate(-6deg)}
  .icon-btn.ig svg{fill:url(#igGrad)}
  .icon-btn.wa svg{fill:var(--wa)}
  .burger{display:none;width:48px;height:48px;border-radius:50%;border:0;background:var(--ink);cursor:pointer;flex-direction:column;justify-content:center;align-items:center;gap:5px}
  .burger span{display:block;width:18px;height:2px;border-radius:2px;background:#fff;transition:transform .3s var(--ease),opacity .2s}
  .burger[aria-expanded="true"] span:nth-child(1){transform:translateY(7px) rotate(45deg)}
  .burger[aria-expanded="true"] span:nth-child(2){opacity:0}
  .burger[aria-expanded="true"] span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
  .mnav{display:none}

  /* ===== hero ===== */
  .hero{margin:8px;border-radius:var(--r-xl);min-height:calc(100vh - 16px);min-height:calc(100svh - 16px);background:var(--dark);color:#fff;overflow:hidden;display:flex;align-items:flex-end;padding:140px 0 56px;isolation:isolate}
  .hero-bg{position:absolute;inset:0;z-index:-1;overflow:hidden}
  .hero-bg::before{content:"";position:absolute;inset:-20%;background:
      radial-gradient(40% 50% at 78% 30%, rgba(47,123,246,.55), transparent 70%),
      radial-gradient(30% 40% at 90% 80%, rgba(91,200,250,.35), transparent 70%),
      radial-gradient(45% 55% at 10% 100%, rgba(26,47,168,.8), transparent 70%);
    animation:drift 18s ease-in-out infinite alternate}
  .hero-bg::after{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,.16) 1px,transparent 1px);background-size:22px 22px;-webkit-mask-image:radial-gradient(ellipse 70% 70% at 70% 35%,#000,transparent);mask-image:radial-gradient(ellipse 70% 70% at 70% 35%,#000,transparent)}
  @keyframes drift{to{transform:translate(-4%,3%) scale(1.08)}}
  .hero-chev{position:absolute;right:6%;top:14%;width:min(42vw,560px);opacity:.9;z-index:-1;animation:floaty 7s ease-in-out infinite}
  @keyframes floaty{50%{transform:translateY(-14px)}}
  .hero .wrap{width:100%;max-width:1400px}
  .hero-kicker{display:inline-flex;align-items:center;gap:10px;font-size:14px;color:rgba(255,255,255,.75);margin-bottom:22px}
  .hero-kicker b{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#fff;font-weight:600;padding:5px 12px;border-radius:999px}
  .hero h1{font-size:clamp(46px,8.6vw,136px);font-weight:600;letter-spacing:-.055em;line-height:.95}
  .hero h1 .ln{display:block;overflow:hidden;padding-bottom:.06em}
  .hero h1 .ln > span{display:inline-block;transform:translateY(105%);transition:transform 1.1s var(--ease)}
  .hero h1 .grad{background:linear-gradient(90deg,var(--sky),#9FDBFF 40%,var(--blue));-webkit-background-clip:text;background-clip:text;color:transparent}
  .loaded .hero h1 .ln > span{transform:none}
  .loaded .hero h1 .ln:nth-child(2) > span{transition-delay:.12s}
  .hero-row{display:grid;grid-template-columns:1.2fr 1fr auto;gap:40px;align-items:end;margin-top:44px}
  .fade-in{opacity:0;transform:translateY(16px);transition:opacity .9s var(--ease) .45s,transform .9s var(--ease) .45s}
  .loaded .fade-in{opacity:1;transform:none}
  .facts{display:flex;gap:28px;flex-wrap:wrap;font-size:17px;font-weight:600;margin-bottom:22px}
  .facts span{display:flex;align-items:center;gap:8px}
  .facts span::before{content:"";width:6px;height:6px;border-radius:50%;background:var(--sky)}
  .hero-desc{font-size:17px;color:rgba(255,255,255,.72);max-width:520px}
  .hero-desc b{color:#fff;font-weight:600}
  .hero-actions{display:flex;flex-direction:column;gap:18px}
  .socials{display:flex;gap:10px;align-items:center}
  .soc{display:inline-flex;align-items:center;gap:10px;padding:6px 16px 6px 6px;border-radius:999px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.16);font-size:14px;font-weight:500;transition:background .3s,transform .3s var(--ease)}
  .soc:hover{background:rgba(255,255,255,.16);transform:translateY(-2px)}
  .soc i{width:34px;height:34px;border-radius:50%;display:grid;place-items:center}
  .soc i svg{width:18px;height:18px;fill:#fff}
  .soc.ig i{background:linear-gradient(45deg,#F9CE34,#EE2A7B 50%,#6228D7)}
  .soc.wa i{background:var(--wa)}
  .hero-card{background:#fff;color:var(--ink);border-radius:var(--r-lg);padding:10px;display:flex;gap:14px;align-items:stretch;width:330px;box-shadow:0 30px 60px -30px rgba(0,0,0,.6)}
  .hero-card .hc-img{width:96px;border-radius:14px;background:linear-gradient(150deg,var(--blue),var(--navy-deep));display:grid;place-items:center;flex:none;position:relative;overflow:hidden}
  .hero-card .hc-img svg{width:58px}
  .hero-card .hc-img::after{content:"";position:absolute;width:10px;height:10px;border-radius:50%;background:#3DDC84;right:10px;top:10px;box-shadow:0 0 0 3px rgba(255,255,255,.9)}
  .hc-body{display:flex;flex-direction:column;justify-content:space-between;padding:6px 4px 2px 0;gap:10px}
  .hc-body small{font-size:12px;color:var(--muted);line-height:1.3}
  .hc-body strong{font-size:17px;letter-spacing:-.02em;line-height:1.2}

  /* ===== cocok untuk (tile grid) ===== */
  .tiles-sec{padding:110px 0 40px}
  .tiles{display:grid;grid-template-columns:repeat(6,1fr);gap:8px}
  .tile{background:var(--surface);border-radius:16px;height:104px;display:grid;place-items:center;text-align:center;padding:10px;font-weight:600;font-size:16.5px;letter-spacing:-.02em;transition:background .35s var(--ease),color .35s,transform .35s var(--ease)}
  .tile small{display:block;font-weight:500;font-size:12px;color:var(--gray);letter-spacing:0;margin-top:2px}
  .tile:hover{background:var(--ink);color:#fff;transform:translateY(-3px)}

  /* ===== portofolio ===== */
  .filters{display:flex;flex-wrap:wrap;gap:8px;margin:-24px 0 36px}
  .chip{font:500 14px Inter,sans-serif;color:var(--ink);background:var(--surface);border:0;border-radius:999px;padding:10px 18px;cursor:pointer;transition:all .25s var(--ease)}
  .chip:hover{background:#E6EAF2}
  .chip[aria-pressed="true"]{background:var(--ink);color:#fff}
  .p-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}
  .proj{background:var(--surface);border-radius:var(--r-lg);overflow:hidden;display:grid;grid-template-columns:1fr auto;align-content:start}
  .proj.hide{display:none}
  .proj-body,.proj-meta{display:contents}
  .proj-meta .cat{grid-column:1;grid-row:1;padding:18px 20px 0;font-size:13px;color:var(--gray);font-weight:500}
  .proj-meta .pkg{grid-column:2;grid-row:1 / 3;align-self:center;margin-right:20px;font-size:12px;font-weight:600;background:var(--bg);padding:5px 11px;border-radius:999px;color:var(--muted)}
  .pkg.std{background:#E6EEFF;color:var(--blue-strong)}
  .pkg.prem{background:#FFF3D1;color:#7A5A06}
  .proj h3{grid-column:1;grid-row:2;padding:2px 20px 18px;font-size:20px;letter-spacing:-.03em}
  .proj-body > p,.proj .feats{display:none}
  .thumb{position:relative;grid-column:1 / -1;grid-row:3;aspect-ratio:16/10;background:linear-gradient(160deg,var(--t-frame1),var(--t-frame2));padding:30px 30px 0;overflow:hidden}
  .thumb > img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:top}
  .mini{height:100%;background:var(--t-bg);border-radius:12px 12px 0 0;box-shadow:0 -6px 30px -10px rgba(0,0,0,.25);overflow:hidden;color:var(--t-ink);transition:transform .8s var(--ease)}
  .proj:hover .mini{transform:translateY(-10px) scale(1.02)}
  .mini-bar{display:flex;gap:5px;padding:9px 12px;background:rgba(0,0,0,.05)}
  .mini-bar i{width:7px;height:7px;border-radius:50%;background:rgba(0,0,0,.18)}
  .mini-nav{display:flex;justify-content:space-between;align-items:center;padding:12px 18px;font-size:10px;opacity:.85}
  .mini-nav b{font-size:13px;opacity:1}
  .mini-body{display:grid;grid-template-columns:1.1fr .9fr;gap:16px;padding:8px 18px 0;align-items:center}
  .mini-body.center{grid-template-columns:1fr;text-align:center;justify-items:center}
  .mini h5{font-size:clamp(15px,1.9vw,22px);line-height:1.12;font-weight:700;letter-spacing:-.03em}
  .mini p{font-size:10.5px;opacity:.75;margin-top:6px;line-height:1.45}
  .mini .mb{display:inline-block;margin-top:10px;background:var(--t-acc);color:var(--t-acc-ink);font-size:10px;font-weight:600;padding:6px 11px;border-radius:6px}
  .mini .art{aspect-ratio:1/1;border-radius:14px;background:var(--t-art)}
  .mini .art.round{border-radius:50%}
  .mini .art.wide{aspect-ratio:4/3}
  .mini-row{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;padding:14px 18px}
  .mini-row i{height:44px;border-radius:8px;background:var(--t-card)}
  .proj-link{grid-column:1 / -1;grid-row:4;display:flex;align-items:center;gap:10px;padding:16px 20px;font-weight:600;font-size:14.5px;transition:background .3s,color .3s}
  .proj-link svg{width:18px;height:18px;fill:var(--wa);flex:none}
  .proj-link::after{content:"↗";margin-left:auto;transition:transform .3s var(--ease)}
  .proj-link:hover{background:var(--wa);color:#fff}
  .proj-link:hover svg{fill:#fff}
  .proj-link:hover::after{transform:translate(3px,-3px)}
  .thumb.has-img{padding:0;aspect-ratio:16/9;background:var(--bg)}
  .thumb.has-img img{transition:transform 1s var(--ease)}
  .proj:hover .thumb.has-img img{transform:scale(1.05)}
  .proj-body > p{display:block;grid-column:1 / -1;grid-row:5;padding:0 20px;font-size:14.5px;color:var(--muted);margin-top:16px}
  .proj-link{grid-row:6;margin-top:8px;border-top:1px solid var(--line)}
  .p-grid .proj{grid-template-rows:auto auto auto auto}
  .more-card{background:var(--dark);color:#fff;border-radius:var(--r-lg);padding:34px;display:flex;flex-direction:column;justify-content:space-between;gap:32px;min-height:320px;position:relative;overflow:hidden;isolation:isolate}
  .more-card::after{content:"";position:absolute;right:-90px;bottom:-90px;width:320px;height:320px;border-radius:50%;background:radial-gradient(circle,rgba(47,123,246,.65),transparent 70%);z-index:-1}
  .more-title{font-size:clamp(26px,2.6vw,38px);font-weight:600;letter-spacing:-.035em;line-height:1.12;max-width:520px}
  .more-title span{color:#8E9BD8}
  .more-actions{display:flex;flex-wrap:wrap;gap:10px}
  .more-actions .pb-light .dot svg{fill:url(#igGrad)}
  .more-actions .pb-light .dot{background:#fff;box-shadow:inset 0 0 0 1.5px var(--line)}
  .empty{display:none;text-align:center;color:var(--muted);padding:40px 0}

  /* ===== why: judul dua warna + kartu angka ===== */
  .reveal-words .w{color:#C7CCDA;transition:color .4s}
  .reveal-words .w.on{color:var(--ink)}
  .why-row{display:grid;grid-template-columns:1.25fr 1fr 1fr;gap:12px;margin-top:64px}
  .why-big{background:var(--dark);border-radius:var(--r-lg);color:#fff;padding:34px;display:flex;flex-direction:column;justify-content:space-between;min-height:360px;position:relative;overflow:hidden}
  .why-big::after{content:"";position:absolute;right:-80px;bottom:-80px;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(47,123,246,.7),transparent 70%)}
  .why-big p{font-size:24px;letter-spacing:-.03em;line-height:1.25;font-weight:500;max-width:420px;position:relative;z-index:1}
  .why-big p span{color:#8E9BD8}
  .stat{background:var(--surface);border-radius:var(--r-lg);padding:30px;display:flex;flex-direction:column;justify-content:space-between;min-height:360px}
  .stat .num{font-size:clamp(52px,5.6vw,80px);font-weight:600;letter-spacing:-.05em;line-height:1}
  .stat .num sup{font-size:.42em;vertical-align:top;position:relative;top:.25em;margin-left:4px;color:var(--blue)}
  .stat h4{font-size:17px;letter-spacing:-.01em;margin-top:10px;font-weight:600}
  .stat p{font-size:15px;color:var(--muted)}
  .stat-pair{display:grid;grid-template-rows:1fr 1fr;gap:12px}
  .stat-pair .stat{min-height:0;gap:18px}

  /* ===== layanan (accordion gelap) ===== */
  .services{background:var(--dark);color:#fff;margin:0 8px;border-radius:var(--r-xl)}
  .services .label{color:rgba(255,255,255,.6)}
  .services .label::before{background:var(--sky)}
  .services .sec-head p{color:rgba(255,255,255,.65)}
  .acc{border-top:1px solid rgba(255,255,255,.14)}
  .acc-item{display:grid;grid-template-columns:1fr 3fr;gap:32px;border-bottom:1px solid rgba(255,255,255,.14)}
  .acc-num{padding-top:30px;font-size:14px;color:rgba(255,255,255,.55);font-variant-numeric:tabular-nums}
  .acc-btn{width:100%;display:flex;justify-content:space-between;align-items:center;gap:20px;background:none;border:0;color:#fff;text-align:left;cursor:pointer;padding:24px 0}
  .acc-btn h3{font-size:clamp(24px,2.8vw,36px);letter-spacing:-.035em;font-weight:500;transition:transform .4s var(--ease),color .3s}
  .acc-btn:hover h3{transform:translateX(8px);color:var(--sky)}
  .plus{width:42px;height:42px;border-radius:50%;border:1px solid rgba(255,255,255,.35);flex:none;position:relative;transition:background .3s,transform .5s var(--ease)}
  .plus::before,.plus::after{content:"";position:absolute;left:50%;top:50%;width:14px;height:1.6px;background:#fff;transform:translate(-50%,-50%)}
  .plus::after{transform:translate(-50%,-50%) rotate(90deg);transition:transform .4s var(--ease)}
  .acc-item.open .plus{background:#fff;transform:rotate(180deg)}
  .acc-item.open .plus::before{background:var(--ink)}
  .acc-item.open .plus::after{transform:translate(-50%,-50%) rotate(0);background:var(--ink)}
  .acc-panel{display:grid;grid-template-rows:0fr;transition:grid-template-rows .55s var(--ease)}
  .acc-item.open .acc-panel{grid-template-rows:1fr}
  .acc-panel > div{overflow:hidden}
  .acc-inner{display:grid;grid-template-columns:1fr 1fr;gap:32px;padding:0 0 32px}
  .acc-inner p{color:rgba(255,255,255,.7);font-size:16px;max-width:420px}
  .acc-inner small{display:block;font-size:12.5px;color:rgba(255,255,255,.5);margin-bottom:10px}
  .tags{display:flex;flex-wrap:wrap;gap:6px}
  .tags span{background:#fff;color:var(--ink);font-size:13px;font-weight:500;padding:6px 12px;border-radius:999px}
  .services .after{margin-top:48px;display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap}
  .services .after p{color:rgba(255,255,255,.6);font-size:15px}

  /* ===== proses (kartu putih) ===== */
  .steps{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
  .step{background:var(--surface);border-radius:var(--r-lg);padding:28px;min-height:300px;display:flex;flex-direction:column;justify-content:space-between;transition:transform .45s var(--ease),background .35s,color .35s}
  .step:hover{transform:translateY(-6px);background:var(--ink);color:#fff}
  .step:hover p{color:rgba(255,255,255,.7)}
  .step:hover .s-ic{border-color:rgba(255,255,255,.3)}
  .step:hover .s-ic svg{stroke:#fff}
  .s-top{display:flex;justify-content:space-between;align-items:flex-start}
  .s-ic{width:52px;height:52px;border-radius:50%;border:1.5px solid var(--line);display:grid;place-items:center}
  .s-ic svg{width:24px;height:24px;stroke:var(--ink);fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round;transition:stroke .3s}
  .s-n{font-size:13px;color:var(--gray);font-variant-numeric:tabular-nums}
  .step h3{font-size:26px;letter-spacing:-.035em;margin-bottom:10px}
  .step p{font-size:14.5px;color:var(--muted);transition:color .3s}

  /* ===== harga ===== */
  .price-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;align-items:stretch}
  .plan{position:relative;border-radius:var(--r-lg);padding:30px 26px 26px;display:flex;flex-direction:column;background:var(--surface);transition:transform .45s var(--ease),box-shadow .45s}
  .plan:hover{transform:translateY(-6px);box-shadow:0 30px 60px -40px rgba(10,15,44,.5)}
  .plan.std{background:var(--dark);color:#fff}
  .plan.prem{background:linear-gradient(170deg,var(--gold-1) 0%,#EFC75A 55%,var(--gold-2) 100%);color:#3A2A03}
  .plan-top{display:flex;justify-content:space-between;align-items:center;gap:8px;min-height:28px}
  .plan h3{font-size:19px;font-weight:600;letter-spacing:-.02em}
  .badge{font-size:11px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;padding:5px 10px;border-radius:999px}
  .std .badge{background:var(--sky);color:var(--dark)}
  .prem .badge{background:#2B1F03;color:var(--gold-1)}
  .price{font-size:clamp(40px,3.8vw,52px);font-weight:600;letter-spacing:-.05em;margin-top:26px;line-height:1}
  .per{font-size:13.5px;color:var(--muted);margin-top:6px}
  .std .per{color:rgba(255,255,255,.6)}
  .prem .per{color:#6B5112}
  .plan hr{border:0;border-top:1px solid var(--line);margin:24px 0 18px}
  .std hr{border-color:rgba(255,255,255,.16)}
  .prem hr{border-color:rgba(58,42,3,.18)}
  .plan ul{list-style:none;display:grid;gap:10px;font-size:14.5px;margin-bottom:26px}
  .plan li{display:flex;gap:10px;align-items:flex-start;line-height:1.45}
  .plan li svg{width:18px;height:18px;flex:none;margin-top:1px}
  .plan{--ck-bg:#EEF1F6;--ck-fg:var(--ink)}
  .plan.std{--ck-bg:rgba(91,200,250,.2);--ck-fg:var(--sky)}
  .plan.prem{--ck-bg:rgba(58,42,3,.14);--ck-fg:#3A2A03}
  .plan li.hl{font-weight:700}
  .plan li.renew{font-size:13.5px;opacity:.8}
  .plan .pill-btn{margin-top:auto;justify-content:space-between;width:100%}
  .std .pill-btn{background:#fff;color:var(--ink)}.std .pill-btn .dot{background:var(--ink);color:#fff}
  .std .pill-btn:hover{background:var(--sky)}
  .prem .pill-btn{background:#2B1F03;color:var(--gold-1)}.prem .pill-btn .dot{background:var(--gold-1);color:#2B1F03}
  /* enterprise */
  .ent{position:relative;overflow:hidden;margin-top:12px;border-radius:var(--r-lg);padding:40px 40px 36px;color:#fff;
    background:radial-gradient(520px 320px at 100% 0%,rgba(91,200,250,.35),transparent 70%),radial-gradient(420px 300px at 0% 100%,rgba(47,123,246,.35),transparent 70%),linear-gradient(135deg,var(--dark) 0%,var(--navy-deep) 55%,var(--navy) 100%);
    display:grid;grid-template-columns:1fr 1.35fr;gap:40px;align-items:center;--ck-bg:rgba(91,200,250,.2);--ck-fg:var(--sky);transition:transform .45s var(--ease),box-shadow .45s}
  .ent:hover{transform:translateY(-4px);box-shadow:0 30px 60px -40px rgba(10,15,44,.6)}
  .ent::before{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,.09) 1px,transparent 1px);background-size:22px 22px;-webkit-mask-image:linear-gradient(90deg,transparent,#000 70%);mask-image:linear-gradient(90deg,transparent,#000 70%);pointer-events:none}
  .ent > *{position:relative}
  .ent .badge{background:rgba(255,255,255,.12);color:var(--sky);border:1px solid rgba(91,200,250,.35)}
  .ent h3{font-size:clamp(30px,3.2vw,42px);font-weight:600;letter-spacing:-.04em;line-height:1.05;margin:18px 0 12px}
  .ent-lead{font-size:15.5px;color:rgba(255,255,255,.7);max-width:420px}
  .ent-price{display:flex;flex-wrap:wrap;align-items:baseline;gap:4px 10px;margin:22px 0 24px;font-size:15px;color:rgba(255,255,255,.6)}
  .ent-price b{white-space:nowrap;font-size:24px;font-weight:600;color:#fff;letter-spacing:-.03em}
  .ent ul{list-style:none;display:grid;grid-template-columns:1fr 1fr;gap:12px 24px;font-size:14.5px}
  .ent li{display:flex;gap:10px;align-items:flex-start;line-height:1.45}
  .ent li svg{width:18px;height:18px;flex:none;margin-top:1px}
  .ent li.hl{font-weight:700}
  .extra{display:grid;grid-template-columns:1.3fr 1fr;gap:12px;margin-top:12px}
  .addon,.terms{background:var(--surface);border-radius:var(--r-lg);padding:30px}
  .addon h3{font-size:20px;letter-spacing:-.02em;margin-bottom:10px}
  .addon-row{display:flex;justify-content:space-between;gap:16px;padding:14px 0;border-bottom:1px solid var(--line);font-size:15.5px}
  .addon-row:last-child{border-bottom:0}
  .addon-row b{font-weight:600;white-space:nowrap}
  .terms{background:var(--ink);color:#fff;display:flex;flex-direction:column;justify-content:space-between;gap:18px}
  .terms .big{font-size:24px;font-weight:600;letter-spacing:-.03em;line-height:1.2}
  .terms p{font-size:13.5px;color:rgba(255,255,255,.6)}

  /* ===== FAQ ===== */
  .faq-grid{display:grid;grid-template-columns:1fr 1.25fr;gap:48px;align-items:start}
  .faq-title{font-size:clamp(90px,14vw,200px);font-weight:700;letter-spacing:-.07em;line-height:.85}
  .faq-grid > div:first-child p{margin-top:24px;color:var(--muted);max-width:340px}
  .faq-list{display:grid;gap:8px}
  details{background:var(--surface);border-radius:16px;padding:20px 22px;transition:background .3s}
  summary{list-style:none;cursor:pointer;font-weight:500;font-size:16.5px;display:flex;justify-content:space-between;align-items:center;gap:20px;letter-spacing:-.01em}
  summary::-webkit-details-marker{display:none}
  summary::after{content:"";flex:none;width:10px;height:10px;border-radius:50%;background:var(--ink);box-shadow:0 0 0 6px var(--bg);transition:transform .4s var(--ease),background .3s}
  details[open] summary::after{background:var(--blue);transform:scale(1.25)}
  details p{margin-top:12px;color:var(--muted);font-size:15px;max-width:620px}

  /* ===== kontak + footer (panel gelap) ===== */
  .contact{margin:0 8px 8px;border-radius:var(--r-xl);background:var(--dark);color:#fff;padding:110px 0 36px;overflow:hidden;isolation:isolate}
  .contact::before{content:"";position:absolute;inset:0;z-index:-1;background:radial-gradient(40% 50% at 90% 10%,rgba(47,123,246,.45),transparent 70%),radial-gradient(30% 40% at 0% 60%,rgba(91,200,250,.18),transparent 70%)}
  .contact-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:56px;align-items:start}
  .talk{font-size:clamp(70px,10.5vw,160px);font-weight:600;letter-spacing:-.06em;line-height:.88}
  .talk span{display:block}
  .talk .grad{background:linear-gradient(90deg,var(--sky),var(--blue));-webkit-background-clip:text;background-clip:text;color:transparent}
  .contact-sub{font-size:clamp(20px,2vw,26px);letter-spacing:-.03em;line-height:1.3;margin-top:40px;max-width:520px;font-weight:500}
  .contact-sub span{color:#8E9BD8}
  .perks{display:grid;grid-template-columns:1fr 1fr;gap:28px;margin-top:36px;padding-top:32px;border-top:1px solid rgba(255,255,255,.14);max-width:560px}
  .perks h4{font-size:17px;letter-spacing:-.02em;display:flex;align-items:center;gap:10px;margin-bottom:8px}
  .perks h4 svg{width:20px;height:20px;stroke:var(--sky);fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
  .perks p{font-size:14px;color:rgba(255,255,255,.6)}
  .form-card{background:#fff;color:var(--ink);border-radius:var(--r-lg);padding:30px}
  .form-card h3{font-size:26px;letter-spacing:-.035em;margin-bottom:6px}
  .form-card h3 span{color:var(--gray)}
  .form-card > p{font-size:14px;color:var(--muted);margin-bottom:22px}
  .field{margin-bottom:14px}
  .field label{display:block;font-size:13px;font-weight:600;margin-bottom:6px}
  .field input,.field select,.field textarea{width:100%;font:inherit;font-size:15px;color:var(--ink);background:var(--bg);border:1.5px solid transparent;border-radius:12px;padding:13px 16px;outline:none;transition:border-color .2s,background .2s}
  .field textarea{resize:vertical;min-height:90px}
  .field input:focus,.field select:focus,.field textarea:focus{border-color:var(--blue);background:#fff}
  .field.err input{border-color:#E5484D}
  .form-card .pill-btn{width:100%;justify-content:space-between;margin-top:6px}
  .form-card small.note{display:block;margin-top:12px;font-size:12.5px;color:var(--muted)}

  .foot{margin-top:110px;padding-top:40px;border-top:1px solid rgba(255,255,255,.14);display:grid;grid-template-columns:1.2fr 1fr 1fr 1.2fr;gap:32px}
  .foot-logo{height:40px;width:auto}
  .foot-brand p{margin-top:16px;font-size:14px;color:rgba(255,255,255,.6);max-width:280px}
  .foot h5{font-size:13px;font-weight:500;color:rgba(255,255,255,.5);letter-spacing:0;margin-bottom:16px}
  .foot ul{list-style:none;display:grid;gap:10px}
  .foot a{font-size:17px;font-weight:500;letter-spacing:-.02em;display:inline-flex;align-items:center;gap:6px;transition:color .25s}
  .foot a:hover{color:var(--sky)}
  .foot a .arr{font-size:14px;opacity:.6;transition:transform .3s var(--ease)}
  .foot a:hover .arr{transform:translate(3px,-3px);opacity:1}
  .foot-bottom{display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-top:56px;font-size:14px;color:rgba(255,255,255,.5)}
  .foot-end{display:inline-flex;gap:22px;flex-wrap:wrap}
  .foot-bottom a{transition:color .25s}
  .foot-bottom a:hover{color:#fff}
  .admin-link{color:rgba(255,255,255,.4)}
  .giant{font-size:clamp(44px,12.4vw,176px);font-weight:700;letter-spacing:-.07em;line-height:.8;margin-top:40px;text-align:center;background:linear-gradient(180deg,rgba(255,255,255,.16),rgba(255,255,255,0) 90%);-webkit-background-clip:text;background-clip:text;color:transparent;user-select:none;white-space:nowrap}

  /* floating WA */
  .wa-float{position:fixed;right:20px;bottom:20px;z-index:70;width:58px;height:58px;border-radius:50%;background:var(--wa);display:grid;place-items:center;box-shadow:0 12px 28px -8px rgba(0,0,0,.35);transition:transform .3s var(--ease)}
  .wa-float::before{content:"";position:absolute;inset:0;border-radius:50%;background:var(--wa);animation:ping 2.4s ease-out infinite;z-index:-1}
  .wa-float:hover{transform:scale(1.08)}
  .wa-float svg{width:30px;height:30px;fill:#fff}
  @keyframes ping{0%{transform:scale(1);opacity:.5}80%,100%{transform:scale(1.6);opacity:0}}

  /* scroll reveal */
  .reveal{opacity:0;transform:translateY(40px);transition:opacity 1s var(--ease),transform 1s var(--ease)}
  .reveal.in{opacity:1;transform:none}
  .js-off .reveal,.js-off .fade-in{opacity:1;transform:none}
  .js-off .hero h1 .ln > span{transform:none}

  @media (prefers-reduced-motion:reduce){
    *,*::before,*::after{animation:none!important;transition:none!important}
    .reveal,.fade-in{opacity:1;transform:none}
    .hero h1 .ln > span{transform:none}
    html{scroll-behavior:auto}
  }

  @media (max-width:1100px){
    .nav-links a{padding:9px 12px}
    .hero-row{grid-template-columns:1fr 1fr}
    .hero-card{grid-column:1 / -1;justify-self:start}
    .tiles{grid-template-columns:repeat(4,1fr)}
    .price-grid{grid-template-columns:1fr 1fr}
    .ent{grid-template-columns:1fr;gap:28px}
    .why-row{grid-template-columns:1fr 1fr}
    .why-big{grid-column:1 / -1;min-height:260px}
    .foot{grid-template-columns:1fr 1fr}
  }
  @media (max-width:900px){
    .nav-links,.nav-right .pill-btn{display:none}
    .burger{display:flex}
    .mnav{display:grid;position:fixed;left:12px;right:12px;top:82px;background:#fff;border-radius:var(--r-lg);box-shadow:0 30px 60px -30px rgba(10,15,44,.5);padding:10px 20px 20px;transform:translateY(-10px) scale(.98);opacity:0;visibility:hidden;transition:opacity .3s var(--ease),transform .3s var(--ease),visibility .3s;z-index:79}
    .mnav.open{opacity:1;transform:none;visibility:visible}
    .mnav a:not(.pill-btn){font-size:24px;font-weight:600;letter-spacing:-.03em;padding:12px 0;border-bottom:1px solid var(--line)}
    .mnav .m-soc{display:flex;gap:8px;margin-top:16px}
    .mnav .m-soc a{flex:1;justify-content:center;display:flex;align-items:center;gap:8px;font-weight:600;font-size:15px;padding:12px;border-radius:999px;background:var(--bg)}
    .mnav .m-soc svg{width:18px;height:18px}
    .mnav .pill-btn{margin-top:10px;justify-content:space-between}
    .sec-head{grid-template-columns:1fr;gap:10px;margin-bottom:44px}
    .label{padding-top:0}
    .acc-item{grid-template-columns:44px 1fr;gap:12px}
    .acc-num{padding-top:32px}
    .acc-inner{grid-template-columns:1fr;gap:18px}
    .steps{grid-template-columns:1fr 1fr}
    .faq-grid,.contact-grid,.extra{grid-template-columns:1fr}
  }
  @media (max-width:640px){
    .wrap{padding:0 18px}
    section{padding:84px 0}
    header{top:10px}
    .nav{padding:0 12px}
    .logo{padding:7px 14px}
    .logo img{height:28px}
    .icon-btn{width:44px;height:44px}
    .icon-btn.wa{display:none}
    .burger{width:44px;height:44px}
    .hero{margin:6px;padding:120px 0 28px;border-radius:22px}
    .hero-chev{width:78vw;right:-12vw;top:12%;opacity:.55}
    .hero-row{grid-template-columns:1fr;gap:28px;margin-top:28px}
    .facts{gap:8px 18px;font-size:15px}
    .hero-desc{font-size:16px}
    .hero-card{width:100%}
    .socials{flex-wrap:wrap}
    .tiles{grid-template-columns:repeat(2,1fr)}
    .tile{height:86px;font-size:15px}
    .filters{flex-wrap:nowrap;overflow-x:auto;margin:-20px -18px 28px;padding:2px 18px 6px;scrollbar-width:none}
    .filters::-webkit-scrollbar{display:none}
    .chip{flex:none}
    .p-grid{grid-template-columns:1fr}
    .thumb{padding:18px 18px 0}
    .mini-row i{height:30px}
    .why-row{grid-template-columns:1fr}
    .why-big,.stat{min-height:0;gap:40px}
    .services,.contact{margin-left:6px;margin-right:6px;border-radius:22px}
    .steps,.price-grid{grid-template-columns:1fr}
    .ent{grid-template-columns:1fr;gap:26px;padding:30px 22px}
    .ent ul{grid-template-columns:1fr}
    .ent .pill-btn{width:100%;justify-content:space-between}
    .step{min-height:240px}
    .addon,.terms,.form-card{padding:24px 20px}
    .addon-row{flex-direction:column;gap:2px}
    .perks{grid-template-columns:1fr;gap:20px}
    .contact{padding:84px 0 28px}
    .foot{grid-template-columns:1fr;margin-top:72px}
  }
</style>
@endverbatim
</head>
<body class="js-off">
<script>document.body.classList.remove("js-off")</script>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <linearGradient id="igGrad" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#F9CE34"/><stop offset=".5" stop-color="#EE2A7B"/><stop offset="1" stop-color="#6228D7"/></linearGradient>
    <linearGradient id="chevG" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#5BC8FA"/><stop offset=".55" stop-color="#2F7BF6"/><stop offset="1" stop-color="#1A2FA8"/></linearGradient>
  </defs>
  <symbol id="wa" viewBox="0 0 24 24"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.8.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.2-.5-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.6-.1 1.7-.7 1.9-1.4.2-.7.2-1.2.2-1.4-.1-.1-.3-.2-.6-.3zM12 21.8c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4C2.7 15.6 2.2 13.8 2.2 12 2.2 6.6 6.6 2.2 12 2.2c2.6 0 5.1 1 6.9 2.9 1.8 1.8 2.9 4.3 2.9 6.9 0 5.4-4.4 9.8-9.8 9.8zm8.4-18.2C18.1 1.3 15.2.1 12 .1 5.5.1.2 5.4.2 11.9c0 2.1.5 4.1 1.6 5.9L.1 24l6.3-1.7c1.7.9 3.7 1.4 5.6 1.4 6.5 0 11.8-5.3 11.8-11.8 0-3.2-1.2-6.1-3.4-8.3z"/></symbol>
  <symbol id="ig" viewBox="0 0 24 24"><path d="M12 2.2c3.2 0 3.6 0 4.8.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-3.3-.1-4.8-1.7-4.9-4.9C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.8C2.4 3.9 3.9 2.4 7.2 2.3 8.4 2.2 8.8 2.2 12 2.2zM12 0C8.7 0 8.3 0 7.1.1 2.7.3.3 2.7.1 7.1 0 8.3 0 8.7 0 12s0 3.7.1 4.9c.2 4.4 2.6 6.8 7 7C8.3 24 8.7 24 12 24s3.7 0 4.9-.1c4.4-.2 6.8-2.6 7-7 .1-1.2.1-1.6.1-4.9s0-3.7-.1-4.9c-.2-4.4-2.6-6.8-7-7C15.7 0 15.3 0 12 0zm0 5.8a6.2 6.2 0 1 0 0 12.4 6.2 6.2 0 0 0 0-12.4zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.4-11.8a1.4 1.4 0 1 0 0 2.9 1.4 1.4 0 0 0 0-2.9z"/></symbol>
  <symbol id="arrow" viewBox="0 0 24 24"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="ck" viewBox="0 0 18 18"><circle cx="9" cy="9" r="9" fill="var(--ck-bg)"/><path d="M5.2 9.3l2.4 2.3 5-5" fill="none" stroke="var(--ck-fg)" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></symbol>
</svg>

<header id="hdr">
  <div class="nav">
    <a href="#top" class="logo" aria-label="websitemu.co — ke atas">
      <img src="{{ asset('img/logo-horizontal.png') }}" alt="websitemu.co" width="682" height="120">
    </a>
    <nav class="nav-links" aria-label="Navigasi utama">
      <a href="#layanan">Layanan</a>
      <a href="#portofolio">Portofolio</a>
      <a href="#proses">Cara Kerja</a>
      <a href="#paket">Harga</a>
      <a href="#faq">FAQ</a>
    </nav>
    <div class="nav-right">
      <a class="icon-btn ig ig-link" href="https://www.instagram.com/websitemu.co/" target="_blank" rel="noopener" aria-label="Instagram @websitemu.co"><svg><use href="#ig"/></svg></a>
      <a class="icon-btn wa wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co, saya mau tanya soal pembuatan website." aria-label="WhatsApp"><svg><use href="#wa"/></svg></a>
      <a class="pill-btn pb-dark pb-sm" href="#kontak">Mulai Proyek <span class="dot"><svg><use href="#arrow"/></svg></span></a>
      <button class="burger" aria-label="Buka menu" aria-expanded="false" aria-controls="mnav"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
<nav class="mnav" id="mnav" aria-label="Menu mobile">
  <a href="#layanan">Layanan</a>
  <a href="#portofolio">Portofolio</a>
  <a href="#proses">Cara Kerja</a>
  <a href="#paket">Harga</a>
  <a href="#faq">FAQ</a>
  <div class="m-soc">
    <a class="ig-link" href="https://www.instagram.com/websitemu.co/" target="_blank" rel="noopener"><svg style="fill:url(#igGrad)"><use href="#ig"/></svg>Instagram</a>
    <a class="wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co, saya mau tanya soal pembuatan website."><svg style="fill:var(--wa)"><use href="#wa"/></svg>WhatsApp</a>
  </div>
  <a class="pill-btn pb-dark" href="#kontak">Mulai Proyek <span class="dot"><svg><use href="#arrow"/></svg></span></a>
</nav>

<main id="top">
  <!-- HERO -->
  <section class="hero">
    <div class="hero-bg"></div>
    <svg class="hero-chev" viewBox="0 0 560 300" aria-hidden="true">
      <path d="M120 40 L30 150 L120 260" stroke="url(#chevG)" stroke-width="44" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M440 40 L530 150 L440 260" stroke="url(#chevG)" stroke-width="44" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <div class="wrap">
      <p class="hero-kicker fade-in"><b>websitemu.co</b> Jasa pembuatan website</p>
      <h1>
        <span class="ln"><span>Website rapi,</span></span>
        <span class="ln"><span class="grad">siap jualan.</span></span>
      </h1>
      <div class="hero-row">
        <div class="fade-in">
          <div class="facts"><span>Mulai Rp800rb</span><span>Gratis logo</span><span>Domain + hosting</span></div>
          <p class="hero-desc">Kami membuatkan website untuk <b>UMKM, bisnis jasa, dan personal brand</b> — dari desain, domain, sampai online. Anda cukup ceritakan usahanya, urusan teknis biar kami yang pegang.</p>
        </div>
        <div class="hero-actions fade-in">
          <a class="pill-btn pb-light" href="#paket" style="align-self:flex-start">Lihat paket &amp; harga <span class="dot"><svg><use href="#arrow"/></svg></span></a>
          <div class="socials">
            <a class="soc ig ig-link" href="https://www.instagram.com/websitemu.co/" target="_blank" rel="noopener"><i><svg><use href="#ig"/></svg></i>@websitemu.co</a>
            <a class="soc wa wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co, saya mau konsultasi pembuatan website."><i><svg><use href="#wa"/></svg></i>0858-6381-2073</a>
          </div>
        </div>
        <div class="hero-card fade-in">
          <div class="hc-img"><svg viewBox="0 0 560 300" aria-hidden="true"><path d="M120 40 L30 150 L120 260" stroke="#fff" stroke-width="50" fill="none" stroke-linecap="round" stroke-linejoin="round"/><path d="M440 40 L530 150 L440 260" stroke="#fff" stroke-width="50" fill="none" stroke-linecap="round" stroke-linejoin="round"/><path d="M200 50 L250 250 L280 160 L310 250 L360 50" stroke="#5BC8FA" stroke-width="44" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
          <div class="hc-body">
            <small>Konsultasi gratis<br>Online di jam kerja</small>
            <strong>Ceritakan usaha Anda</strong>
            <a class="pill-btn pb-wa pb-sm wa wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co, saya mau konsultasi gratis.">Chat WhatsApp <span class="dot"><svg><use href="#wa"/></svg></span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- COCOK UNTUK -->
  <section class="tiles-sec">
    <div class="wrap">
      <div class="sec-head reveal">
        <span class="label">Cocok untuk</span>
        <h2>Usaha apa pun, <span class="muted">kami buatkan website yang pas.</span></h2>
      </div>
      <div class="tiles reveal">
        <div class="tile"><div>Katering<small>Kuliner</small></div></div>
        <div class="tile"><div>Bengkel<small>Otomotif</small></div></div>
        <div class="tile"><div>Klinik<small>Kesehatan</small></div></div>
        <div class="tile"><div>Bimbel<small>Pendidikan</small></div></div>
        <div class="tile"><div>Toko Kue<small>Kuliner</small></div></div>
        <div class="tile"><div>Properti<small>Perumahan</small></div></div>
        <div class="tile"><div>Fotografer<small>Kreatif</small></div></div>
        <div class="tile"><div>Konsultan<small>Jasa</small></div></div>
        <div class="tile"><div>Travel<small>Wisata</small></div></div>
        <div class="tile"><div>Laundry<small>Jasa</small></div></div>
        <div class="tile"><div>Salon<small>Kecantikan</small></div></div>
        <div class="tile"><div>Personal<small>Brand</small></div></div>
      </div>
    </div>
  </section>

  <!-- PORTOFOLIO -->
  <section id="portofolio">
    <div class="wrap">
      <div class="sec-head reveal">
        <span class="label">Contoh hasil kerja</span>
        <h2>Portofolio <span class="muted">untuk berbagai jenis usaha.</span></h2>
      </div>
      <div class="filters" role="group" aria-label="Filter kategori"><button class="chip" aria-pressed="true" data-f="all">Semua</button>@foreach ($categories as $c)<button class="chip" aria-pressed="false" data-f="{{ $c }}">{{ $c }}</button>@endforeach</div>
      <div class="p-grid" id="pgrid">
@foreach ($portfolios as $p)
      <article class="proj reveal" data-cat="{{ $p->category }}">
        <div class="thumb has-img"><img src="{{ $p->imageUrl() }}" alt="{{ $p->title }}" loading="lazy" decoding="async"></div>
        <div class="proj-body">
          <div class="proj-meta"><span class="cat">{{ $p->category }}</span>@if ($p->package)<span class="pkg {{ $p->packageClass() }}">Paket {{ $p->package }}</span>@endif</div>
          <h3>{{ $p->title }}</h3>
          @if ($p->description)<p>{{ $p->description }}</p>@endif
          @if ($p->link_url)
          <a class="proj-link" href="{{ $p->link_url }}" target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#arrow"/></svg> Lihat website</a>
          @else
          <a class="proj-link wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co, saya lihat contoh website {{ $p->title }} di portofolio. Saya mau dibuatkan website seperti itu untuk usaha saya."><svg aria-hidden="true"><use href="#wa"/></svg> Mau website seperti ini</a>
          @endif
        </div>
      </article>
@endforeach
      <div class="more-card reveal">
        <span class="label" style="color:rgba(255,255,255,.6)">Dan masih banyak lagi</span>
        <p class="more-title">Ini baru sebagian. <span>Masih banyak proyek lain yang sudah kami kerjakan untuk berbagai jenis usaha.</span></p>
        <div class="more-actions">
          <a class="pill-btn pb-light ig-link" href="https://www.instagram.com/websitemu.co/" target="_blank" rel="noopener">Lihat di Instagram <span class="dot"><svg><use href="#ig"/></svg></span></a>
          <a class="pill-btn pb-wa wa wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co, boleh minta contoh website lain yang sudah dibuat?">Minta contoh lain <span class="dot"><svg><use href="#wa"/></svg></span></a>
        </div>
      </div>
      </div>
      <p class="empty" id="empty">Belum ada contoh untuk kategori ini.</p>
    </div>
  </section>

  <!-- KENAPA -->
  <section style="padding-top:40px">
    <div class="wrap">
      <div class="sec-head">
        <span class="label">Kenapa websitemu.co</span>
        <h2 class="reveal-words" id="whyTitle">Kami bikin website yang membantu usaha Anda dapat pelanggan — bukan sekadar tampil cantik.</h2>
      </div>
      <div class="why-row">
        <div class="why-big reveal">
          <span class="label" style="color:rgba(255,255,255,.6)">Prinsip kami</span>
          <p>Bahasa yang mudah, harga jelas di awal, <span>dan website yang cepat dibuka di HP dengan sinyal pas-pasan.</span></p>
        </div>
        <div class="stat reveal">
          <div class="num"><span class="count" data-to="4">4</span></div>
          <div><h4>Pilihan paket</h4><p>Dari Starter Rp800rb sampai Enterprise untuk sistem custom berskala besar.</p></div>
        </div>
        <div class="stat-pair">
          <div class="stat reveal"><div class="num"><span class="count" data-to="50">50</span><sup>%</sup></div><h4>DP di awal, sisanya sebelum live</h4></div>
          <div class="stat reveal"><div class="num"><span class="count" data-to="1">1</span><sup>thn</sup></div><h4>Domain &amp; hosting sudah termasuk</h4></div>
        </div>
      </div>
    </div>
  </section>

  <!-- LAYANAN -->
  <section class="services" id="layanan">
    <div class="wrap">
      <div class="sec-head reveal">
        <span class="label">Yang kami kerjakan</span>
        <div>
          <h2>Layanan</h2>
          <p>Tidak semua usaha butuh website besar. Kami bantu pilih yang paling masuk akal untuk tahap usaha Anda sekarang.</p>
        </div>
      </div>
      <div class="acc reveal">
        <div class="acc-item open">
          <span class="acc-num">001</span>
          <div>
            <button class="acc-btn" aria-expanded="true"><h3>Website Company Profile</h3><span class="plus" aria-hidden="true"></span></button>
            <div class="acc-panel"><div><div class="acc-inner">
              <p>Halaman lengkap untuk menjelaskan siapa Anda, layanan, galeri, lokasi, dan cara menghubungi. Bikin usaha terlihat serius di mata calon pelanggan.</p>
              <div><small>Termasuk</small><div class="tags"><span>4–20 halaman</span><span>Responsif</span><span>SSL gratis</span><span>Tombol WhatsApp</span><span>Form kontak</span><span>Gratis logo</span></div></div>
            </div></div></div>
          </div>
        </div>
        <div class="acc-item">
          <span class="acc-num">002</span>
          <div>
            <button class="acc-btn" aria-expanded="false"><h3>Desain Custom dari Nol</h3><span class="plus" aria-hidden="true"></span></button>
            <div class="acc-panel"><div><div class="acc-inner">
              <p>Tampilan dirancang khusus di Figma sesuai karakter brand Anda, disetujui dulu sebelum mulai coding, lengkap dengan animasi halus.</p>
              <div><small>Paket Premium</small><div class="tags"><span>Desain Figma</span><span>Animasi halus</span><span>Hingga 20 halaman</span><span>Prioritas pengerjaan</span></div></div>
            </div></div></div>
          </div>
        </div>
        <div class="acc-item">
          <span class="acc-num">003</span>
          <div>
            <button class="acc-btn" aria-expanded="false"><h3>SEO &amp; Google Maps</h3><span class="plus" aria-hidden="true"></span></button>
            <div class="acc-panel"><div><div class="acc-inner">
              <p>Supaya usaha Anda lebih mudah ditemukan saat orang mencari di Google, dan lokasinya langsung muncul di peta.</p>
              <div><small>Termasuk</small><div class="tags"><span>SEO dasar</span><span>Integrasi Google Maps</span><span>Google Analytics</span><span>Optimasi visibilitas</span></div></div>
            </div></div></div>
          </div>
        </div>
        <div class="acc-item">
          <span class="acc-num">004</span>
          <div>
            <button class="acc-btn" aria-expanded="false"><h3>Logo Gratis</h3><span class="plus" aria-hidden="true"></span></button>
            <div class="acc-panel"><div><div class="acc-inner">
              <p>Belum punya logo? Kami buatkan sekalian. Berlaku di semua paket, dari Starter sampai Enterprise.</p>
              <div><small>Semua paket</small><div class="tags"><span>Free logo</span><span>File siap pakai</span></div></div>
            </div></div></div>
          </div>
        </div>
        <div class="acc-item">
          <span class="acc-num">005</span>
          <div>
            <button class="acc-btn" aria-expanded="false"><h3>Maintenance</h3><span class="plus" aria-hidden="true"></span></button>
            <div class="acc-panel"><div><div class="acc-inner">
              <p>Update konten, perbaikan, dan pengecekan rutin agar website tetap jalan tanpa Anda harus repot.</p>
              <div><small>Layanan tambahan</small><div class="tags"><span>Rp100–200rb / bulan</span><span>Update konten</span><span>Perbaikan</span></div></div>
            </div></div></div>
          </div>
        </div>
      </div>
      <div class="after reveal">
        <p>Bingung mulai dari mana? Konsultasinya gratis.</p>
        <a class="pill-btn pb-light" href="#kontak">Mulai sekarang <span class="dot"><svg><use href="#arrow"/></svg></span></a>
      </div>
    </div>
  </section>

  <!-- PROSES -->
  <section id="proses">
    <div class="wrap">
      <div class="sec-head reveal">
        <span class="label">Cara kerja</span>
        <h2>Empat langkah, <span class="muted">dari obrolan sampai website online.</span></h2>
      </div>
      <div class="steps">
        <div class="step reveal">
          <div class="s-top"><span class="s-ic"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span><span class="s-n">01</span></div>
          <div><h3>Konsultasi gratis</h3><p>Ceritakan usaha dan kebutuhan Anda lewat WhatsApp. Kami bantu pilih paket yang pas.</p></div>
        </div>
        <div class="step reveal">
          <div class="s-top"><span class="s-ic"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/></svg></span><span class="s-n">02</span></div>
          <div><h3>DP &amp; materi</h3><p>Bayar DP 50%, lalu kirim foto, info layanan, dan kontak. Belum lengkap? Kami bantu susun.</p></div>
        </div>
        <div class="step reveal">
          <div class="s-top"><span class="s-ic"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg></span><span class="s-n">03</span></div>
          <div><h3>Pengerjaan &amp; revisi</h3><p>Kami kirim tautan pratinjau supaya Anda bisa lihat hasilnya dan minta perubahan sesuai jatah revisi.</p></div>
        </div>
        <div class="step reveal">
          <div class="s-top"><span class="s-ic"><svg viewBox="0 0 24 24"><path d="M5 12l5 5L20 7"/></svg></span><span class="s-n">04</span></div>
          <div><h3>Lunas &amp; live</h3><p>Setelah Anda setuju, lakukan pelunasan dan website langsung online di domain Anda.</p></div>
        </div>
      </div>
    </div>
  </section>

  <!-- HARGA -->
  <section id="paket" style="padding-top:20px">
    <div class="wrap">
      <div class="sec-head reveal">
        <span class="label">Paket &amp; harga</span>
        <div>
          <h2>Pilih paket <span class="muted">yang pas untuk usaha Anda.</span></h2>
          <p>Harga sekali bayar per website, sudah termasuk domain &amp; hosting tahun pertama.</p>
        </div>
      </div>
      <div class="price-grid">
        <div class="plan reveal">
          <div class="plan-top"><h3>Starter</h3></div>
          <div class="price">Rp800rb</div><div class="per">per website</div>
          <hr>
          <ul>
            <li><svg><use href="#ck"/></svg>Template siap pakai</li>
            <li><svg><use href="#ck"/></svg>4 menu halaman</li>
            <li><svg><use href="#ck"/></svg>Hosting 500 MB</li>
            <li><svg><use href="#ck"/></svg>Revisi 1x</li>
            <li><svg><use href="#ck"/></svg>Tombol WhatsApp</li>
            <li class="hl"><svg><use href="#ck"/></svg>Free logo</li>
            <li><svg><use href="#ck"/></svg>Domain .my.id / .asia (1 tahun)</li>
          </ul>
          <a class="pill-btn pb-dark wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co, saya tertarik dengan paket Starter (Rp800rb).">Pilih Starter <span class="dot"><svg><use href="#arrow"/></svg></span></a>
        </div>
        <div class="plan reveal">
          <div class="plan-top"><h3>Basic</h3></div>
          <div class="price">Rp1,5jt</div><div class="per">per website</div>
          <hr>
          <ul>
            <li><svg><use href="#ck"/></svg>Template siap pakai</li>
            <li><svg><use href="#ck"/></svg>8 menu halaman</li>
            <li><svg><use href="#ck"/></svg>Hosting 2 GB</li>
            <li><svg><use href="#ck"/></svg>Revisi 2x</li>
            <li><svg><use href="#ck"/></svg>Tampilan responsif di semua perangkat</li>
            <li><svg><use href="#ck"/></svg>Sertifikat SSL (HTTPS) gratis</li>
            <li><svg><use href="#ck"/></svg>Tombol WhatsApp &amp; form kontak</li>
            <li><svg><use href="#ck"/></svg>Alamat &amp; lokasi bisnis</li>
            <li class="hl"><svg><use href="#ck"/></svg>Free logo</li>
            <li><svg><use href="#ck"/></svg>Domain .com / .web.id / .my.id / .online / .asia / .click / .net (1 tahun)</li>
            <li class="renew"><svg><use href="#ck"/></svg>Perpanjangan Rp600rb / tahun</li>
          </ul>
          <a class="pill-btn pb-dark wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co, saya tertarik dengan paket Basic (Rp1,5jt).">Pilih Basic <span class="dot"><svg><use href="#arrow"/></svg></span></a>
        </div>
        <div class="plan std reveal">
          <div class="plan-top"><h3>Standar</h3><span class="badge">Paling populer</span></div>
          <div class="price">Rp2jt</div><div class="per">per website</div>
          <hr>
          <ul>
            <li><svg><use href="#ck"/></svg>Template + penyesuaian</li>
            <li><svg><use href="#ck"/></svg>13 menu halaman</li>
            <li><svg><use href="#ck"/></svg>Hosting 3 GB</li>
            <li><svg><use href="#ck"/></svg>Revisi 3x</li>
            <li><svg><use href="#ck"/></svg>Tampilan responsif di semua perangkat</li>
            <li><svg><use href="#ck"/></svg>Sertifikat SSL (HTTPS) gratis</li>
            <li><svg><use href="#ck"/></svg>Tombol WhatsApp &amp; form kontak</li>
            <li><svg><use href="#ck"/></svg>Integrasi Google Maps</li>
            <li><svg><use href="#ck"/></svg>Tautan media sosial</li>
            <li><svg><use href="#ck"/></svg>Galeri / portofolio</li>
            <li><svg><use href="#ck"/></svg>SEO dasar</li>
            <li class="hl"><svg><use href="#ck"/></svg>Free logo</li>
            <li><svg><use href="#ck"/></svg>Gratis 1x update konten setelah live</li>
            <li><svg><use href="#ck"/></svg>Domain .com / .id / .co.id* / .web.id / .my.id / .online / .asia / .click / .net (1 tahun)</li>
            <li class="renew"><svg><use href="#ck"/></svg>Perpanjangan Rp800rb / tahun</li>
          </ul>
          <a class="pill-btn wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co, saya tertarik dengan paket Standar (Rp2jt).">Pilih Standar <span class="dot"><svg><use href="#arrow"/></svg></span></a>
        </div>
        <div class="plan prem reveal">
          <div class="plan-top"><h3>Premium</h3><span class="badge">Eksklusif</span></div>
          <div class="price">Rp3,5jt</div><div class="per">per website</div>
          <hr>
          <ul>
            <li><svg><use href="#ck"/></svg>Desain custom dari nol di Figma</li>
            <li><svg><use href="#ck"/></svg>Desain disetujui dulu sebelum coding</li>
            <li><svg><use href="#ck"/></svg>Hingga 20 menu halaman</li>
            <li><svg><use href="#ck"/></svg>Hosting 5 GB</li>
            <li><svg><use href="#ck"/></svg>Revisi 3x desain + 3x coding</li>
            <li><svg><use href="#ck"/></svg>Tampilan responsif &amp; animasi halus</li>
            <li><svg><use href="#ck"/></svg>Sertifikat SSL (HTTPS) gratis</li>
            <li><svg><use href="#ck"/></svg>Tombol WhatsApp &amp; form kontak</li>
            <li><svg><use href="#ck"/></svg>Optimasi visibilitas di Google</li>
            <li><svg><use href="#ck"/></svg>Pemasangan Google Analytics</li>
            <li><svg><use href="#ck"/></svg>Blog / artikel</li>
            <li><svg><use href="#ck"/></svg>Integrasi Google Maps &amp; media sosial</li>
            <li class="hl"><svg><use href="#ck"/></svg>Free logo</li>
            <li><svg><use href="#ck"/></svg>Prioritas pengerjaan</li>
            <li><svg><use href="#ck"/></svg>Panduan penggunaan website</li>
            <li><svg><use href="#ck"/></svg>Gratis maintenance 1 bulan</li>
            <li><svg><use href="#ck"/></svg>Pilihan domain (1 tahun): .com, .id, .co.id*, .studio, .site, .co, .live, .web.id, .my.id, .online, .asia, .click, .net</li>
            <li class="renew"><svg><use href="#ck"/></svg>Perpanjangan Rp1,5jt / tahun</li>
          </ul>
          <a class="pill-btn wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co, saya tertarik dengan paket Premium (Rp3,5jt).">Pilih Premium <span class="dot"><svg><use href="#arrow"/></svg></span></a>
        </div>
      </div>
      <div class="ent reveal">
        <div>
          <span class="badge">Enterprise</span>
          <h3>Butuh sistem yang lebih besar?</h3>
          <p class="ent-lead">Untuk perusahaan, instansi, dan bisnis yang butuh website atau aplikasi web custom, dengan fitur dan skala sesuai kebutuhan.</p>
          <div class="ent-price"><b>Harga custom</b> sesuai kebutuhan proyek</div>
          <a class="pill-btn pb-wa wa wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co, saya tertarik dengan paket Enterprise. Boleh diskusi kebutuhan proyek saya?">Hubungi kami <span class="dot"><svg><use href="#wa"/></svg></span></a>
        </div>
        <ul>
          <li><svg><use href="#ck"/></svg>Desain &amp; fitur custom sepenuhnya</li>
          <li><svg><use href="#ck"/></svg>Jumlah halaman tanpa batas</li>
          <li><svg><use href="#ck"/></svg>Panel admin untuk kelola konten sendiri</li>
          <li><svg><use href="#ck"/></svg>Sistem custom: booking, katalog, membership, dll.</li>
          <li><svg><use href="#ck"/></svg>Integrasi payment gateway &amp; API</li>
          <li><svg><use href="#ck"/></svg>Website multi-bahasa</li>
          <li><svg><use href="#ck"/></svg>Hosting &amp; kapasitas sesuai kebutuhan</li>
          <li><svg><use href="#ck"/></svg>Optimasi kecepatan &amp; keamanan</li>
          <li><svg><use href="#ck"/></svg>Maintenance &amp; dukungan prioritas</li>
          <li class="hl"><svg><use href="#ck"/></svg>Free logo</li>
        </ul>
      </div>
      <div class="extra">
        <div class="addon reveal">
          <h3>Layanan tambahan</h3>
          <div class="addon-row"><span>Halaman tambahan</span><b>Rp150–250rb / halaman</b></div>
          <div class="addon-row"><span>Maintenance bulanan</span><b>Rp100–200rb / bulan</b></div>
          <div class="addon-row"><span>Revisi tambahan</span><b>Rp100rb / kali</b></div>
        </div>
        <div class="terms reveal">
          <div>
            <p class="big">DP 50% di awal, pelunasan sebelum website live.</p>
            <p style="margin-top:12px">*Domain .co.id memerlukan dokumen usaha (NIB/akta). Harga belum termasuk perpanjangan tahun ke-2.</p>
          </div>
          <a class="pill-btn pb-light wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co, saya mau tanya paket yang cocok untuk usaha saya." style="align-self:flex-start">Bingung pilih paket? <span class="dot"><svg><use href="#arrow"/></svg></span></a>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" style="padding-top:40px">
    <div class="wrap faq-grid">
      <div class="reveal">
        <div class="faq-title">FAQ</div>
        <p>Pertanyaan yang sering ditanyakan. Ada yang lain? Langsung tanya lewat WhatsApp atau DM Instagram kami.</p>
      </div>
      <div class="faq-list reveal">
        <details open>
          <summary>Saya belum punya domain, bagaimana?</summary>
          <p>Tidak masalah. Domain dan hosting untuk tahun pertama sudah termasuk di semua paket. Pilihan ekstensi domain (.com, .id, .my.id, dll.) tergantung paket yang dipilih.</p>
        </details>
        <details>
          <summary>Bagaimana sistem pembayarannya?</summary>
          <p>DP 50% di awal sebelum pengerjaan dimulai, lalu pelunasan sebelum website live.</p>
        </details>
        <details>
          <summary>Berapa biaya perpanjangan tahun berikutnya?</summary>
          <p>Perpanjangan domain &amp; hosting: Basic Rp600rb/tahun, Standar Rp800rb/tahun, dan Premium Rp1,5jt/tahun. Harga paket belum termasuk perpanjangan tahun ke-2.</p>
        </details>
        <details>
          <summary>Apa yang perlu saya siapkan?</summary>
          <p>Cukup foto produk atau usaha, serta informasi dasar seperti layanan, harga, alamat, dan kontak. Logo tidak perlu disiapkan — semua paket sudah gratis logo.</p>
        </details>
        <details>
          <summary>Kalau butuh halaman atau revisi lebih banyak?</summary>
          <p>Bisa. Halaman tambahan Rp150–250rb per halaman dan revisi tambahan Rp100rb per kali.</p>
        </details>
        <details>
          <summary>Bisakah pakai domain .co.id?</summary>
          <p>Bisa untuk paket Standar dan Premium. Domain .co.id memerlukan dokumen usaha seperti NIB atau akta pendirian.</p>
        </details>
      </div>
    </div>
  </section>

  <!-- KONTAK + FOOTER -->
  <section class="contact" id="kontak">
    <div class="wrap">
      <div class="contact-grid">
        <div>
          <h2 class="talk reveal"><span>Ayo</span><span class="grad">mulai.</span></h2>
          <p class="contact-sub reveal">Punya usaha yang butuh website? <span>Ceritakan sedikit, kami bantu wujudkan.</span></p>
          <div class="perks reveal">
            <div><h4><svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>Respon cepat</h4><p>Kami balas di jam kerja untuk membahas kebutuhan dan tujuan website Anda.</p></div>
            <div><h4><svg viewBox="0 0 24 24"><path d="M3 17l6-6 4 4 8-8"/><path d="M14 7h7v7"/></svg>Langkah jelas</h4><p>Setelah konsultasi, Anda dapat rekomendasi paket, harga, dan perkiraan waktu.</p></div>
          </div>
        </div>
        <form class="form-card reveal" id="waForm" novalidate>
          <h3>Punya rencana <span>website?</span></h3>
          <p>Isi singkat di bawah, lalu pesan Anda langsung terkirim lewat WhatsApp.</p>
          <div class="field"><label for="fName">Nama Anda*</label><input id="fName" name="nama" placeholder="Nama Anda" autocomplete="name" required></div>
          <div class="field"><label for="fBiz">Nama / jenis usaha</label><input id="fBiz" name="usaha" placeholder="Contoh: Katering rumahan"></div>
          <div class="field"><label for="fPkg">Paket yang diminati</label>
            <select id="fPkg" name="paket">
              <option>Belum tahu, mau konsultasi dulu</option>
              <option>Starter (Rp800rb)</option>
              <option>Basic (Rp1,5jt)</option>
              <option>Standar (Rp2jt)</option>
              <option>Premium (Rp3,5jt)</option>
              <option>Enterprise (harga custom)</option>
            </select>
          </div>
          <div class="field"><label for="fMsg">Pesan</label><textarea id="fMsg" name="pesan" placeholder="Ceritakan kebutuhan website Anda"></textarea></div>
          <button type="submit" class="pill-btn pb-wa wa">Kirim via WhatsApp <span class="dot"><svg><use href="#wa"/></svg></span></button>
          <small class="note">Atau DM Instagram kami di <a class="ig-link" href="https://www.instagram.com/websitemu.co/" target="_blank" rel="noopener" style="color:var(--blue);font-weight:600">@websitemu.co</a></small>
        </form>
      </div>

      <footer class="foot">
        <div class="foot-brand">
          <img class="foot-logo" src="{{ asset('img/logo-horizontal-white.png') }}" alt="websitemu.co" width="455" height="80">
          <p>Jasa pembuatan website untuk UMKM, bisnis jasa, dan personal brand. Rapi, cepat, siap online.</p>
        </div>
        <div>
          <h5>Menu</h5>
          <ul>
            <li><a href="#layanan">Layanan</a></li>
            <li><a href="#portofolio">Portofolio</a></li>
            <li><a href="#proses">Cara Kerja</a></li>
            <li><a href="#paket">Harga</a></li>
            <li><a href="#faq">FAQ</a></li>
          </ul>
        </div>
        <div>
          <h5>Paket</h5>
          <ul>
            <li><a href="#paket">Starter</a></li>
            <li><a href="#paket">Basic</a></li>
            <li><a href="#paket">Standar</a></li>
            <li><a href="#paket">Premium</a></li>
            <li><a href="#paket">Enterprise</a></li>
          </ul>
        </div>
        <div>
          <h5>Kontak</h5>
          <ul>
            <li><a class="wa-link" href="https://wa.me/6285863812073" data-msg="Halo websitemu.co">WhatsApp <span class="arr">↗</span></a></li>
            <li><a class="ig-link" href="https://www.instagram.com/websitemu.co/" target="_blank" rel="noopener">Instagram <span class="arr">↗</span></a></li>
            <li style="font-size:14px;color:rgba(255,255,255,.6);margin-top:6px">0858-6381-2073<br>@websitemu.co</li>
          </ul>
        </div>
      </footer>
      <div class="foot-bottom">
        <span>© <span id="yr">2026</span> websitemu.co. Semua hak dilindungi.</span>
        <span class="foot-end">
          @auth
            <a class="admin-link" href="{{ route('admin.portfolios.index') }}">Panel Admin</a>
          @else
            <a class="admin-link" href="{{ route('login') }}">Login Admin</a>
          @endauth
          <a href="#top">Kembali ke atas ↑</a>
        </span>
      </div>
      <div class="giant" aria-hidden="true">websitemu.co</div>
    </div>
  </section>
</main>

<a class="wa-float wa-link" href="https://wa.me/6285863812073" aria-label="Chat via WhatsApp" data-msg="Halo websitemu.co, saya mau tanya soal pembuatan website.">
  <svg aria-hidden="true"><use href="#wa"/></svg>
</a>

@verbatim
<script>
  // Nomor WhatsApp (format internasional, tanpa 0 di depan)
  const WA_NUMBER = "6285863812073";
  const waUrl = msg => "https://wa.me/" + WA_NUMBER + "?text=" + encodeURIComponent(msg);

  document.querySelectorAll(".wa-link").forEach(a => {
    a.href = waUrl(a.dataset.msg || "Halo websitemu.co");
    a.target = "_blank";
    a.rel = "noopener";
  });

  document.getElementById("yr").textContent = new Date().getFullYear();

  // Animasi masuk hero
  requestAnimationFrame(() => setTimeout(() => document.body.classList.add("loaded"), 60));

  // Header: sembunyi saat scroll ke bawah, muncul saat scroll ke atas
  const hdr = document.getElementById("hdr");
  let lastY = scrollY;
  addEventListener("scroll", () => {
    const y = scrollY;
    if (!document.getElementById("mnav").classList.contains("open")) {
      hdr.classList.toggle("hide", y > lastY && y > 200);
    }
    lastY = y;
  }, { passive: true });

  // Menu mobile
  const burger = document.querySelector(".burger");
  const mnav = document.getElementById("mnav");
  const setMenu = open => {
    burger.setAttribute("aria-expanded", open);
    burger.setAttribute("aria-label", open ? "Tutup menu" : "Buka menu");
    mnav.classList.toggle("open", open);
  };
  burger.addEventListener("click", () => setMenu(burger.getAttribute("aria-expanded") !== "true"));
  mnav.querySelectorAll("a").forEach(a => a.addEventListener("click", () => setMenu(false)));
  addEventListener("keydown", e => { if (e.key === "Escape") setMenu(false); });

  // Menu aktif sesuai section
  const navLinks = [...document.querySelectorAll(".nav-links a")];
  const secObs = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) navLinks.forEach(a => a.classList.toggle("active", a.getAttribute("href") === "#" + e.target.id));
  }), { rootMargin: "-45% 0px -50% 0px" });
  ["layanan","portofolio","proses","paket","faq"].forEach(id => { const el = document.getElementById(id); if (el) secObs.observe(el); });

  // Scroll reveal
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); } });
  }, { threshold: .12 });
  document.querySelectorAll(".reveal").forEach(el => {
    const sib = [...el.parentElement.children].filter(c => c.classList.contains("reveal"));
    el.style.transitionDelay = Math.min(sib.indexOf(el), 5) * 90 + "ms";
    io.observe(el);
  });

  // Judul dua warna: kata menyala saat di-scroll
  const why = document.getElementById("whyTitle");
  why.innerHTML = why.textContent.split(" ").map(w => `<span class="w">${w}</span>`).join(" ");
  const words = why.querySelectorAll(".w");
  const paintWords = () => {
    const r = why.getBoundingClientRect();
    const p = Math.min(1, Math.max(0, (innerHeight * .85 - r.top) / (innerHeight * .5)));
    const n = Math.round(p * words.length);
    words.forEach((w, i) => w.classList.toggle("on", i < n));
  };
  addEventListener("scroll", paintWords, { passive: true }); paintWords();

  // Angka berhitung
  const cio = new IntersectionObserver(es => es.forEach(e => {
    if (!e.isIntersecting) return;
    cio.unobserve(e.target);
    const to = +e.target.dataset.to, t0 = performance.now(), dur = 1400;
    const tick = t => { const k = Math.min(1, (t - t0) / dur); e.target.textContent = Math.round(to * (1 - Math.pow(1 - k, 3))); if (k < 1) requestAnimationFrame(tick); };
    requestAnimationFrame(tick);
  }), { threshold: .6 });
  document.querySelectorAll(".count").forEach(c => { c.textContent = "0"; cio.observe(c); });

  // Accordion layanan
  document.querySelectorAll(".acc-item").forEach(item => {
    item.querySelector(".acc-btn").addEventListener("click", () => {
      const open = !item.classList.contains("open");
      document.querySelectorAll(".acc-item").forEach(i => { i.classList.remove("open"); i.querySelector(".acc-btn").setAttribute("aria-expanded", "false"); });
      if (open) { item.classList.add("open"); item.querySelector(".acc-btn").setAttribute("aria-expanded", "true"); }
    });
  });

  // FAQ: satu terbuka dalam satu waktu
  document.querySelectorAll(".faq-list details").forEach(d => d.addEventListener("toggle", () => {
    if (d.open) document.querySelectorAll(".faq-list details").forEach(o => { if (o !== d) o.open = false; });
  }));

  // Filter portofolio
  const chipsEl = document.querySelectorAll(".chip");
  const projs = document.querySelectorAll(".proj");
  chipsEl.forEach(c => c.addEventListener("click", () => {
    const f = c.dataset.f;
    chipsEl.forEach(x => x.setAttribute("aria-pressed", x === c));
    let shown = 0;
    projs.forEach(pj => {
      const ok = f === "all" || pj.dataset.cat === f;
      pj.classList.toggle("hide", !ok);
      if (ok) { shown++; pj.classList.add("in"); }
    });
    document.getElementById("empty").style.display = shown ? "none" : "block";
  }));

  // Form → WhatsApp
  document.getElementById("waForm").addEventListener("submit", e => {
    e.preventDefault();
    const f = e.target, nama = f.nama.value.trim();
    const field = f.nama.closest(".field");
    if (!nama) { field.classList.add("err"); f.nama.focus(); return; }
    field.classList.remove("err");
    const lines = [
      "Halo websitemu.co, saya " + nama + ".",
      f.usaha.value.trim() && "Usaha: " + f.usaha.value.trim(),
      "Paket: " + f.paket.value,
      f.pesan.value.trim() && "Pesan: " + f.pesan.value.trim()
    ].filter(Boolean);
    window.open(waUrl(lines.join("\n")), "_blank", "noopener");
  });
</script>
@endverbatim
</body>
</html>
