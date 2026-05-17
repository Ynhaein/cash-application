<?php require_once __DIR__ . '/../auth/auth-pages.php';?>

<header class="flex flex-col gap-3.5 mb-5.5 md:flex-row md:items-center md:justify-between">
    <!-- Title -->
    <div>
        <h1 class="font-[inter] font-semibold text-2xl">Laporan</h1>
        <p class="text-slate-500">Rekap transaksi kas kelas</p> 
    </div>
    
    <div>
        <select class="form-payment-periode bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
        </select>       
    </div>
</header>

<!-- Info Card --> 
<div class="animate__animated animate__fadeInUp animate__fast grid gap-5.5 mb-5.5 lg:grid-cols-3">
    <!-- Cash Inflow Card -->
    <div class="bg-white p-5.5 space-y-5.5 border border-slate-500/15 shadow-sm rounded-xl hover:shadow-md duration-200 transition-all">
        <!-- Icon -->
        <div class="bg-[#E7F5EC] text-[#1CA44E] w-13 h-13 text-2xl flex items-center justify-center rounded-xl">
                <i class="fa-regular fa-circle-down"></i>
        </div> 

        <!-- Text -->
        <div class="space-y-1.5">
            <p class="text-slate-500">Total Kas Masuk</p>
            <p class="total-cash-inflow-month text-green-600 text-2xl font-semibold"></p>
        </div>
    </div>

    <!-- Cash Out Card --> 
    <div class="bg-white p-5.5 space-y-5.5 border border-slate-500/15 shadow-sm rounded-xl hover:shadow-md duration-200 transition-all">
        <!-- Icon -->
        <div class="bg-[#FDECEC] text-[#EF4848] w-13 h-13 text-2xl flex items-center justify-center rounded-xl">
            <i class="fa-regular fa-circle-up"></i>
        </div> 

        <!-- Text -->
        <div class="space-y-1.5">
            <p class="text-slate-500">Total Kas Keluar</p>
            <p class="total-cash-out-month text-red-600 text-2xl font-semibold"></p>
        </div>
    </div>

    <!-- Total Cash Card -->
    <div class="bg-[#0B64F4] p-5.5 space-y-5.5 border border-slate-500/15 shadow-sm rounded-xl hover:shadow-md duration-200 transition-all">
        <!-- Icon -->
        <div class="bg-[#3C83F6] text-slate-100 w-13 h-13 text-2xl flex items-center justify-center rounded-xl">
            <i class="fa-solid fa-wallet"></i>
        </div> 

        <!-- Text -->
        <div class="space-y-1.5">
            <p class="text-slate-300">Saldo Bulan Ini</p>
            <p class="total-cash-month text-slate-100 text-2xl font-semibold"></p>
        </div>
    </div>
</div> 

<!-- Table --> 
<div class="animate__animated animate__fadeInUp animate__fast bg-white border border-slate-500/15 shadow-sm rounded-xl overflow-x-auto">
    <header class="flex items-center justify-between p-5.5">
        <div class="flex gap-3.5">
            <!-- Icon --> 
            <div class="bg-[#E6EFFD] text-[#0B64F4] w-10 h-10 flex items-center justify-center p-5 rounded-xl">
                <i class="fa-regular fa-clipboard"></i>
            </div> 

            <!-- Title -->
            <div>
                <h1 class="font-[inter] font-semibold text-lg">Rekap Transaksi - <span class="current-date-option"></span></h1>
                <p class="total-transaksi text-slate-500"></p>   
            </div>
        </div> 
    </header> 

    <!-- Table -->
    <table class="w-full border-t border-slate-500/15">
      <thead class="bg-[#F7F9FB] text-[#7E8695]">
        <tr class="tracking-wider text-left">
          <th class="px-4 py-3">NO</th>
          <th class="px-4 py-3">TANGGAL</th>
          <th class="px-4 py-3">KETERANGAN</th>
          <th class="px-4 py-3">KAS MASUK</th>
          <th class="px-4 py-3">KAS KELUAR</th>
        </tr>
      </thead>
      <tbody id="reportTableBody" class="text-slate-700">
        <!-- Report Data -->
      </tbody>   
      <tfoot>
        <tr class="bg-[#F7F9FB]"> 
            <td colspan="3" class="px-4 py-3 font-semibold">Total</td> 
            <td class="total-cash-inflow-month px-4 py-3 text-green-600 font-semibold"></td> 
            <td class="total-cash-out-month px-4 py-3 text-red-500 font-semibold"></td> 
        </tr>
      </tfoot>
    </table> 
</div>

