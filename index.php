<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>

    <!-- Tailwind CDN --> 
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <!-- Animated CSS CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>  
    
    <!-- Google Font CDN -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Favicon Logo --> 
    <link rel="icon" href="/cash-application/assets/favicon-brand.png">
</head>
<body class="font-[poppins] bg-[#F9FAFB] min-h-screen flex flex-col justify-center">
    <header class="flex flex-col items-center justify-center gap-5.5 mb-10 text-center">
        <!-- Icon --> 
        <div class="h-15 w-14 bg-[#E3ECFC] text-[#3C83F6] text-2xl flex items-center justify-center p-5 rounded-xl">
            <i class="fa-solid fa-wallet"></i>
        </div>

        <!-- Title --> 
        <div>
            <h1 class="font-[inter] text-3xl font-bold mb-1.5">Kas Kelas XI PPLG 1</h1>
            <p class="text-slate-500">Selamat datang kembali, silakan masuk ke akun anda</p>
        </div>
    </header>

    <main>
        <section class="w-[90%] max-w-md mx-auto">
            <!-- Login Form --> 
            <div class="bg-white p-7.5 border border-slate-500/15 shadow-sm rounded-xl">
                <form id="loginForm" method="POST">
                    <!-- Username Input --> 
                    <div class="mb-3.5">
                        <label for="fUsername" class="font-[inter] text-lg font-medium block mb-1.5">Username</label>
                        <div class="relative">
                            <i class="fa-regular fa-user absolute -translate-y-1/2 top-1/2 left-5"></i>
                            <input type="text" name="fUsername" id="fUsername" placeholder="Masukan Username Anda" class="w-full px-15.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl placeholder:text-slate-500/50 duration-200 transition-all placeholder:font-medium focus:outline-[#3C83F6] focus:ring-[#E3ECFC]"> 
                        </div> 
                    </div> 

                    <!-- Password Input -->
                    <div class="mb-5.5"> 
                        <label for="fPassword" class="font-[inter] text-lg font-medium block mb-1.5">Password</label>
                        <div class="relative">
                            <i class="fa-solid fa-lock absolute -translate-y-1/2 top-1/2 left-5"></i>
                            <input type="password" name="fPassword" id="fPassword" placeholder="Masukan Kata Sandi" class="w-full px-15.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl placeholder:text-slate-500/50 duration-200 transition-all placeholder:font-medium focus:outline-[#3C83F6] focus:ring-[#E3ECFC]"> 
                        </div>
                    </div> 

                    <!-- Button --> 
                    <div>
                        <button type="submit" class="bg-blue-600 text-slate-100 font-[inter] font-medium w-full gap-2 px-5.5 py-3.5 flex items-center justify-center outline-transparent outline-2 ring-transparent ring-4 cursor-pointer rounded-xl hover:bg-blue-800 group transition-all duration-200 focus:outline-white focus:ring-[#3C83F6]">
                            Masuk Sekarang  
                            <i class="fa-solid fa-arrow-right group-hover:translate-x-2 duration-200 transition-all"></i>
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>
    
    <footer class="mt-10">
        <p class="
        text-slate-500 text-sm text-center">© Ynhaein88. All rights reserved.</p>    
    </footer> 

    <!-- Sweet Alert CDN --> 
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- JavaScript Internal -->
    <script src="/cash-application/js/app.js" type="module"></script>
</body>
</html>