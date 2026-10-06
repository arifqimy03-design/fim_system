<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Finnger - Login</title>
    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        .bg-cyber-body {
            background-color: #0f172a;
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin: 0;
        }

        .bg-cyber-body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://cdn.dailymaverick.co.za/i/BL7rs7ZR5ae94XHGKK9YgQUek-8=/1200x0/smart/filters:strip_exif()/file/dailymaverick/wp-content/uploads/2024/03/img-Federal-cybersecurity-image-iStock-1420039900.jpg');
            background-size: cover;
            background-position: center;
            filter: blur(8px) brightness(0.4);
            opacity: 0.4;
            z-index: -1;
        }
    </style>
</head>
<body class="bg-cyber-body">

    <!-- Card Wrapper -->
    <div class="bg-white rounded-[32px] shadow-2xl border border-gray-100 w-full max-w-5xl min-h-[600px] flex overflow-hidden">
        
        <!-- LEFT: Login Form -->
        <div class="w-1/2 p-16 flex flex-col justify-center">
            <div class="space-y-6">
                <div class="text-indigo-600 font-bold text-sm uppercase tracking-widest flex items-center gap-2">
                    <span class="w-2 h-4 bg-indigo-600 rounded-sm"></span> File Integrity Monitoring
                </div>
                <h1 class="text-4xl font-black text-slate-900">Hello,<br>Welcome Back</h1>
                
                <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    
                    <!-- Error Message Display -->
                    <?php if($errors->any()): ?>
                        <div class="bg-red-50 text-red-600 p-3 rounded-xl text-xs font-semibold border border-red-200">
                            <?php echo e($errors->first()); ?>

                        </div>
                    <?php endif; ?>

                    <input type="email" name="email" placeholder="stanley@gmail.com" class="w-full p-4 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    <input type="password" name="password" placeholder="••••••••••••" class="w-full p-4 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    
                    <div class="flex justify-between text-xs text-slate-400 font-semibold">
                        <label class="flex items-center gap-2"><input type="checkbox"> Remember me</label>
                        <a href="#" class="hover:text-indigo-600">Forgot Password?</a>
                    </div>
                    
                    <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-xl font-bold hover:bg-indigo-700 transition">Sign In</button>
                </form>

                <div class="text-center pt-2">
                    <p class="text-xs font-semibold text-slate-400">
                        Don't have an account? 
                        <a href="<?php echo e(route('register')); ?>" class="text-indigo-600 hover:text-indigo-700 font-bold ml-1">Sign Up</a>
                    </p>
                </div>
            </div>
        </div>

        <!-- RIGHT: Cybersecurity Graphic -->
        <div class="w-1/2 bg-slate-900 flex items-center justify-center overflow-hidden">
            <img src="https://theforage.wpengine.com/wp-content/uploads/2022/12/what-is-cybersecurity-1536x947.jpg" 
                 alt="Cybersecurity Infrastructure" 
                 class="w-full h-full object-cover opacity-90">
        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/auth/login.blade.php ENDPATH**/ ?>