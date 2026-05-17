<?php require_once __DIR__ . '/../auth/auth-pages.php';?>

<!-- Title -->
<div class="mb-5.5">
    <h1 class="font-[inter] font-semibold text-2xl">Dashboard</h1>
    <p class="text-slate-500">Selamat Datang Di Aplikasi Kas Kelas</p>
</div>

<!-- Info Card -->
<div class="animate__animated animate__fadeInUp animate__fast grid grid-cols-2 mb-5.5 gap-3.5 lg:grid-cols-4">
    <!-- Total Cash Card --> 
    <div class="bg-[#0B64F4] text-slate-100 p-5.5 space-y-5.5 rounded-xl">
        <!-- Icon -->
        <div class="bg-[#3C83F6] flex items-center justify-center p-5 w-8 h-8 text-lg shadow-sm rounded-xl">
            <i class="fa-solid fa-wallet"></i>
        </div>
        <!-- Text -->
        <div class="space-y-1.5">
            <p class="text-sm">Saldo Kas</p>
            <p class="total-cash text-xl font-semibold"></p>
        </div>
    </div>

    <!-- Total Cash Inflow Card --> 
    <div class="bg-white p-5.5 space-y-5.5 border border-slate-500/15 shadow-sm rounded-xl hover:shadow-md duration-200 transition-all">
        <!-- Icon -->
        <div class="bg-[#F1F5F9] text-green-600 flex items-center justify-center p-5 w-8 h-8 text-lg rounded-xl">
            <i class="fa-regular fa-circle-down"></i>
        </div>
        <!-- Text -->
        <div class="space-y-1.5">
            <p class="text-sm">Total Kas Masuk</p>
            <p class="total-cash-inflow text-xl font-semibold"></p>
        </div>
    </div>
    
    <!-- Total Cash Out Card --> 
    <div class="bg-white p-5.5 space-y-5.5 border border-slate-500/15 shadow-sm rounded-xl hover:shadow-md duration-200 transition-all">
        <!-- Icon -->
        <div class="bg-[#F1F5F9] text-red-600 flex items-center justify-center p-5 w-8 h-8 text-lg rounded-xl">
            <i class="fa-regular fa-circle-up"></i>
        </div>
        <!-- Text -->
        <div class="space-y-1.5">
            <p class="text-sm">Total Kas Keluar</p>
            <p class="total-cash-out text-xl font-semibold"></p>
        </div>
    </div>
    
    <!-- total active students Card -->
    <div class="bg-white p-5.5 space-y-5.5 border border-slate-500/15 shadow-sm rounded-xl hover:shadow-md duration-200 transition-all">
        <!-- Icon -->
        <div class="bg-[#F1F5F9] text-blue-600 flex items-center justify-center p-5 w-8 h-8 text-lg rounded-xl">
            <i class="fa-regular fa-user"></i>
        </div>
        <!-- Text -->
        <div class="space-y-1.5">
            <p class="text-sm">Total Murid Aktif</p>
            <p class="active-student text-xl font-semibold"></p>
        </div>
    </div>
</div>

<!-- Grafik Cash --> 
<div class="animate__animated animate__fadeInUp animate__fast grid gap-6 mb-6 lg:grid-cols-2">
    <!-- Cash Flow -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 overflow-hidden">
        <h2 class="text-lg font-semibold mb-4">Arus Kas 12 Bulan Terakhir</h2>
        <div class="h-80 w-full">
            <canvas id="cashFlowChart" class="w-full h-full max-w-full block"></canvas>
        </div>
    </div>

    <!-- Payment Status -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 overflow-hidden">
        <h2 class="text-lg font-semibold mb-4">Status Pembayaran Bulan Ini</h2>
        <div class="h-80 w-full flex items-center justify-center">
            <canvas id="paymentStatusChart" class="w-full h-full max-w-full block"></canvas>
        </div>
    </div>
</div>

<!-- Student Table -->
<div class="animate__animated animate__fadeInUp animate__fast bg-white border border-slate-500/15 rounded-xl overflow-x-auto">
    <header class="flex items-center justify-between p-5.5">
        <div class="flex gap-3.5">
            <!-- Icon --> 
            <div class="bg-[#FDECEC] text-red-500 w-10 h-10 flex items-center justify-center p-5 rounded-xl">
                <i class="fa-solid fa-exclamation"></i>
            </div> 

            <!-- Title -->
            <div>
                <h1 class="font-[inter] font-semibold text-lg">Murid Tidak Aktif</h1>
                <p class="current-date text-slate-500"></p>
            </div>
        </div>

        <!-- Non Active Student -->
        <div class="non-active-student bg-[#FDECEC] text-red-500 font-[inter] font-medium text-sm px-5.5 py-1.5 flex items-center justify-center rounded-full">
        </div>
    </header>

    <table class="w-full border-t border-slate-500/15 rounded-xl">
        <thead class="bg-[#F7F9FB] text-[#7E8695]">
          <tr class="tracking-wider text-left">
            <th class="px-4 py-3">NO</th>
            <th class="px-4 py-3">NAMA MURID</th>
            <th class="px-4 py-3">KELAS</th>
            <th class="px-4 py-3">STATUS MURID</th>
            <th class="action-table-head px-4 py-3">AKSI</th>
          </tr>
        </thead>
        <tbody id="studentNonActiveTableBody" class="text-slate-700">
          <!-- Student Data -->
        </tbody>
    </table>
</div>