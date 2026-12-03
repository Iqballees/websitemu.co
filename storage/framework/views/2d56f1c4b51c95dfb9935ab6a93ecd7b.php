<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo $__env->yieldContent('title', 'Panel Admin'); ?> — websitemu.co</title>
<link rel="icon" type="image/png" href="<?php echo e(asset('img/favicon.png')); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{--bg:#F2F4F8;--surface:#fff;--ink:#0A0F2C;--muted:#5E6584;--gray:#9AA1B8;--line:#E3E7EF;--dark:#0A1150;--blue:#2F7BF6;--sky:#5BC8FA;--wa:#1FAF54;--red:#E5484D;--r:16px}
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:Inter,system-ui,sans-serif;background:var(--bg);color:var(--ink);font-size:15px;line-height:1.5;-webkit-font-smoothing:antialiased}
  a{color:inherit;text-decoration:none}
  h1,h2,h3{letter-spacing:-.03em;line-height:1.15}
  .wrap{max-width:1100px;margin:0 auto;padding:0 20px}
  .topbar{background:var(--surface);border-bottom:1px solid var(--line);position:sticky;top:0;z-index:10}
  .topbar .wrap{display:flex;align-items:center;justify-content:space-between;gap:16px;height:68px}
  .topbar img{height:30px;width:auto}
  .topnav{display:flex;align-items:center;gap:4px;flex-wrap:wrap}
  .topnav a,.topnav button{font:500 14px Inter,sans-serif;padding:8px 14px;border-radius:999px;border:0;background:none;color:var(--ink);cursor:pointer}
  .topnav a:hover,.topnav button:hover{background:var(--bg)}
  .topnav a.on{background:var(--ink);color:#fff}
  main{padding:36px 0 80px}
  .head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:24px}
  .head h1{font-size:30px}
  .head p{color:var(--muted);margin-top:6px}
  .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;font:600 14px Inter,sans-serif;padding:11px 18px;border-radius:999px;border:0;cursor:pointer;transition:background .2s,transform .2s;white-space:nowrap}
  .btn:hover{transform:translateY(-1px)}
  .btn-dark{background:var(--ink);color:#fff}.btn-dark:hover{background:#1A2FA8}
  .btn-light{background:var(--surface);color:var(--ink);box-shadow:inset 0 0 0 1.5px var(--line)}
  .btn-red{background:#FDECEC;color:var(--red)}.btn-red:hover{background:var(--red);color:#fff}
  .btn-sm{padding:7px 12px;font-size:13px}
  .alert{background:#E8F8EE;color:#11663A;border-radius:12px;padding:12px 16px;margin-bottom:20px;font-weight:500}
  .alert.err{background:#FDECEC;color:#B42318}
  .card{background:var(--surface);border-radius:var(--r);padding:24px}
  .field{margin-bottom:16px}
  .field label{display:block;font-size:13px;font-weight:600;margin-bottom:6px}
  .field .hint{font-size:12.5px;color:var(--muted);margin-top:5px}
  input[type=text],input[type=email],input[type=password],input[type=url],input[type=number],select,textarea{width:100%;font:inherit;color:var(--ink);background:var(--bg);border:1.5px solid transparent;border-radius:10px;padding:11px 14px;outline:none;transition:border-color .2s,background .2s}
  input:focus,select:focus,textarea:focus{border-color:var(--blue);background:#fff}
  textarea{min-height:96px;resize:vertical}
  .error{color:var(--red);font-size:13px;margin-top:5px}
  .is-invalid{border-color:var(--red)!important}
  .check{display:flex;align-items:center;gap:10px;font-weight:500;cursor:pointer}
  .check input{width:18px;height:18px;accent-color:var(--blue)}
  @media (max-width:640px){.topbar .wrap{height:auto;padding-top:12px;padding-bottom:12px;flex-direction:column;align-items:flex-start}.head h1{font-size:25px}}
  <?php echo $__env->yieldContent('styles'); ?>
</style>
</head>
<body>
<?php if(auth()->guard()->check()): ?>
<header class="topbar">
  <div class="wrap">
    <a href="<?php echo e(route('admin.portfolios.index')); ?>"><img src="<?php echo e(asset('img/logo-horizontal.png')); ?>" alt="websitemu.co"></a>
    <nav class="topnav">
      <a href="<?php echo e(route('admin.portfolios.index')); ?>" class="<?php echo e(request()->routeIs('admin.portfolios.*') ? 'on' : ''); ?>">Portofolio</a>
      <a href="<?php echo e(route('admin.account')); ?>" class="<?php echo e(request()->routeIs('admin.account') ? 'on' : ''); ?>">Akun</a>
      <a href="<?php echo e(route('home')); ?>#portofolio" target="_blank" rel="noopener">Lihat website ↗</a>
      <form method="POST" action="<?php echo e(route('admin.logout')); ?>"><?php echo csrf_field(); ?><button type="submit">Keluar</button></form>
    </nav>
  </div>
</header>
<?php endif; ?>
<main>
  <div class="wrap">
    <?php if(session('status')): ?><div class="alert"><?php echo e(session('status')); ?></div><?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
  </div>
</main>
</body>
</html>
<?php /**PATH E:\download 2\websitemu-laravel-siap-upload\websitemu\resources\views/admin/layout.blade.php ENDPATH**/ ?>