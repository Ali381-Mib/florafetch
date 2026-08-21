<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name', 'FloraFetch')); ?></title>
      <style>
        @font-face { font-family:'Poppins'; src:url('/fonts/Poppins-Regular.ttf'); font-weight:400; }
        @font-face { font-family:'Poppins'; src:url('/fonts/Poppins-Medium.ttf'); font-weight:500; }
        @font-face { font-family:'Poppins'; src:url('/fonts/Poppins-SemiBold.ttf'); font-weight:600; }
        @font-face { font-family:'Poppins'; src:url('/fonts/Poppins-Bold.ttf'); font-weight:700; }
   </style>     
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            min-height: 100vh;
            display:flex; align-items:center; justify-content:center;
            background:
                radial-gradient(circle at 20% 20%, rgba(91,161,80,0.35), transparent 40%),
                radial-gradient(circle at 80% 75%, rgba(91,161,80,0.30), transparent 45%),
                url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4MCIgaGVpZ2h0PSI4MCI+PHBhdGggZD0iTTQwIDE1YzEwIDAgMTggOCAxOCAxOHMtOCAxOC0xOCAxOC0xOC04LTE4LTE4IDgtMTggMTgtMTh6IiBmaWxsPSJub25lIiBzdHJva2U9InJnYmEoMjU1LDI1NSwyNTUsMC4wOCkiIHN0cm9rZS13aWR0aD0iMS41Ii8+PC9zdmc+') repeat,
                #143c1e;
            padding: 20px;
        }
        .auth-card {
            background:#fff; border-radius:16px; padding:36px; max-width:420px; width:100%;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        }
        .auth-brand { text-align:center; font-weight:700; color:#5BA150; font-size:1.5rem; margin-bottom:20px; text-decoration:none; display:block; }
        .btn-green { background:#5BA150; color:#fff; border-color:#5BA150; font-weight:600; border-radius:8px; }
        .btn-green:hover { background:#3f7836; color:#fff; }
        .form-control { border-radius:8px; }
    </style>
</head>
<body>
    <div class="auth-card">
        <a href="<?php echo e(route('home')); ?>" class="auth-brand"><i class="bi bi-flower1"></i> FloraFetch</a>
        <?php echo e($slot); ?>

    </div>
</body>
</html><?php /**PATH D:\florafetch complete\florafetch\resources\views/layouts/guest.blade.php ENDPATH**/ ?>