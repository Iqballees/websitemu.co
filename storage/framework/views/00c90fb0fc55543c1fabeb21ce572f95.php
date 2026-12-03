<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Login Admin — websitemu.co</title>
<link rel="icon" type="image/png" href="<?php echo e(asset('img/favicon.png')); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:Inter,system-ui,sans-serif;min-height:100vh;display:grid;place-items:center;padding:20px;color:#0A0F2C;-webkit-font-smoothing:antialiased;
    background:radial-gradient(40% 50% at 80% 20%,rgba(47,123,246,.55),transparent 70%),radial-gradient(40% 50% at 10% 90%,rgba(91,200,250,.3),transparent 70%),#0A1150}
  .box{width:100%;max-width:400px;background:#fff;border-radius:22px;padding:34px 30px;box-shadow:0 40px 80px -40px rgba(0,0,0,.6)}
  .box img{height:34px;width:auto;margin-bottom:28px}
  h1{font-size:26px;letter-spacing:-.03em}
  .sub{color:#5E6584;font-size:14.5px;margin:6px 0 24px}
  label{display:block;font-size:13px;font-weight:600;margin-bottom:6px}
  input[type=email],input[type=password]{width:100%;font:inherit;font-size:15px;background:#F2F4F8;border:1.5px solid transparent;border-radius:12px;padding:13px 16px;outline:none;margin-bottom:16px;transition:border-color .2s,background .2s}
  input:focus{border-color:#2F7BF6;background:#fff}
  .row{display:flex;align-items:center;gap:8px;font-size:14px;margin-bottom:22px;cursor:pointer}
  .row input{accent-color:#2F7BF6;width:16px;height:16px}
  button{width:100%;font:600 15px Inter,sans-serif;background:#0A0F2C;color:#fff;border:0;border-radius:999px;padding:14px;cursor:pointer;transition:background .2s}
  button:hover{background:#1A2FA8}
  .err{background:#FDECEC;color:#B42318;border-radius:10px;padding:10px 14px;font-size:14px;margin-bottom:16px}
  .ok{background:#E8F8EE;color:#11663A;border-radius:10px;padding:10px 14px;font-size:14px;margin-bottom:16px}
  .back{display:block;text-align:center;margin-top:18px;font-size:14px;color:#5E6584;text-decoration:none}
  .back:hover{color:#2F7BF6}
</style>
</head>
<body>
  <form class="box" method="POST" action="<?php echo e(route('login.attempt')); ?>">
    <?php echo csrf_field(); ?>
    <img src="<?php echo e(asset('img/logo-horizontal.png')); ?>" alt="websitemu.co">
    <h1>Panel Admin</h1>
    <p class="sub">Masuk untuk mengelola portofolio website.</p>
    <?php if(session('status')): ?><div class="ok"><?php echo e(session('status')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?><div class="err"><?php echo e($errors->first()); ?></div><?php endif; ?>
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="username" required autofocus>
    <label for="password">Password</label>
    <input id="password" type="password" name="password" autocomplete="current-password" required>
    <label class="row"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
    <button type="submit">Masuk</button>
    <a class="back" href="<?php echo e(route('home')); ?>">← Kembali ke website</a>
  </form>
</body>
</html>
<?php /**PATH E:\download 2\websitemu-laravel-siap-upload\websitemu\resources\views/admin/login.blade.php ENDPATH**/ ?>