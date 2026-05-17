<?php require_once __DIR__ . '/../auth/auth-pages.php';?>

<header class="flex flex-col gap-3.5 mb-5.5 md:items-center md:justify-between md:flex-row">
    <!-- Title -->
    <div>
        <h1 class="font-[inter] font-semibold text-2xl">Status Pembayaran</h1>
        <p class="text-slate-500">Status pembayaran kas per murid</p> 
    </div>

    <div>
        <select class="form-payment-periode bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl cursor-pointer duration-200 transition-all focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
        </select>       
    </div>
</header>

<!-- Payment Status Card --> 
<div class="animate__animated animate__fadeInUp animate__fast grid gap-5.5 mb-5.5 lg:grid-cols-3">
    <!-- Paid Off Card --> 
    <div class="bg-[#E2F1E8] text-[#16A249] border border-[#16A249] flex items-center gap-3.5 p-5.5 rounded-xl">
        <!-- Icon --> 
        <div class="bg-[#B9E1C9] w-11 h-11 flex items-center justify-center p-5 text-xl rounded-xl">
            <i class="fa-regular fa-circle-check"></i>   
        </div>

        <div>
            <h1 class="paid-off font-[inter] font-semibold text-2xl"></h1> 
            <p>Lunas</p>
        </div>
    </div>

    <!-- Partial Payment Card--> 
    <div class="bg-[#F8F1E2] text-[#F59F0A] border border-[#F59F0A] flex items-center gap-3.5 p-5.5 rounded-xl">
        <!-- Icon --> 
        <div class="bg-[#F7E1B7] w-11 h-11 flex items-center justify-center p-5 text-xl rounded-xl">
            <i class="fa-regular fa-circle-dot"></i>   
        </div>

        <div>
            <h1 class="partial-payment font-[inter] font-semibold text-2xl"></h1> 
            <p>Sebagian Bayar</p>
        </div>
    </div>
    
    <!-- Unpaid Card --> 
    <div class="bg-[#F8E8E8] text-[#EF4343] border border-[#EF4343] flex items-center gap-3.5 p-5.5 rounded-xl">
        <!-- Icon --> 
        <div class="bg-[#F6C7C7] w-11 h-11 flex items-center justify-center p-5 text-xl rounded-xl">
            <i class="fa-regular fa-circle"></i>   
        </div>

        <div>
            <h1 class="unpaid font-[inter] font-semibold text-2xl"></h1> 
            <p>Belum Bayar</p>
        </div>
    </div>
</div>

<!-- Table --> 
<div class="animate__animated animate__fadeInUp animate__fast bg-white border border-slate-500/15 shadow-sm rounded-xl overflow-x-auto">
    <!-- Header Table -->
    <header class="p-5.5">
        <h1 class="font-medium text-lg">Detail Pembayaran - <span class="current-date-option"></span></h1> 
        <p class="text-slate-500">Kas Wajib : Rp. 20 000</p>
    </header>

    <!-- Table -->
    <table class="w-full border-t border-slate-500/15">
      <thead class="bg-[#F7F9FB] text-[#7E8695]">
        <tr class="tracking-wider text-left">
          <th class="px-4 py-3">NO</th>
          <th class="px-4 py-3">NAMA MURID</th>
          <th class="px-4 py-3">KELAS</th>
          <th class="px-4 py-3">TOTAL BAYAR</th>
          <th class="px-4 py-3">KEKURANGAN</th>
          <th class="px-4 py-3">STATUS</th>
        </tr>
      </thead>
      <tbody id="paymentStatusTableBody" class="text-slate-700">
        <!-- Payment Status Data -->
      </tbody>
    </table>
</div>
