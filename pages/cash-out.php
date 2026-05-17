<?php require_once __DIR__ . '/../auth/auth-pages.php';?>

<!-- Title -->
<div class="mb-5.5">
    <h1 class="font-[inter] font-semibold text-2xl">Kas Keluar</h1>
    <p class="text-slate-500">Catat Pengeluaran Kas Kelas</p> 
</div>

<!-- Form Cash Out -->
<div class="animate__animated animate__fadeInUp animate__fast grid gap-5.5 lg:grid-cols-3">
    <!-- Form -->
    <div class="bg-white border border-slate-500/15 p-5.5 rounded-xl lg:col-span-2">
        <!-- Title --> 
        <div class="flex gap-3.5 mb-5.5">
            <!-- Icon --> 
            <div class="bg-[#FDECEC] text-[#EF4848] w-13 h-13 text-2xl flex items-center justify-center rounded-xl">
                <i class="fa-regular fa-circle-up"></i>
            </div> 

            <!-- Text --> 
            <div class="font-[inter]">
                <h1 class="text-xl font-semibold">Form Kas Keluar</h1> 
                <p class="text-slate-500">Input Pengeluaran Kelas</p>   
            </div>
        </div>

        <form id="cashOutForm" method="POST">
            <!-- Date -->
            <div class="mb-3.5">
                <label for="fDateOut" class="font-[inter] block mb-1.5">Tanggal</label>
                <input type="date" name="fDateOut" id="fDateOut" class="bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
            </div> 

            <!-- Number of entries -->
            <div class="mb-3.5">
                <label for="fNumberOut" class="font-[inter] block mb-1.5">Jumlah (Rp)</label>
                <input type="number" name="fNumberOut" id="fNumberOut" placeholder="Contoh : 5000" class="bg-[#F9FAFB] w-full px-5.5 py-3.5 mb-0.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all placeholder:text-slate-500/55 focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
                <p id="erorrText" class="text-red-500 font-[inter] text-sm hidden">Pengeluaran Melebihi Saldo Kas!</p>
            </div>  

            <!-- Cash Receipt Details -->
            <div class="mb-5.5">
                <label for="fCashOutReceiptDetails" class="font-[inter] block mb-1.5">Keterangan</label>
                <input type="text" name="fCashOutReceiptDetails" id="fCashOutReceiptDetails" placeholder="Contoh : Beli Spidol Dan Penghapus" class="bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all placeholder:text-slate-500/55 focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
            </div>  

            <!-- Button --> 
            <div>
                <button type="submit" class="bg-red-600 text-slate-100 w-full font-[inter] font-medium px-5.5 py-3.5 rounded-xl cursor-pointer duration-200 transition-all hover:bg-red-700 lg:w-fit"> 
                    <i class="fa-regular fa-circle-check"></i>
                    Simpan Kas Keluar
                </button>   
            </div>
        </form>
    </div>

    <!-- Information  & Tips -->
    <div class="space-y-5.5">
        <!-- Information --> 
        <div class="bg-white border border-slate-500/15 p-5.5 rounded-xl">
            <h1 class="font-semibold text-lg mb-5.5">Saldo Tersedia</h1> 

            <div>
                <p class="total-cash text-[#0B64F4] font-bold text-3xl mb-3.5"></p>
                <p class="text-slate-500">Maksimal Pengeluaran</p>
            </div>
        </div>

        <!-- Tips --> 
        <div class="bg-[#F8F5EF] border border-[#F59F0A] p-5.5 space-y-5.5 rounded-xl">
            <h1 class="text-[#F59F0A] font-[inter] font-semibold text-lg">
                <i class="fa-solid fa-triangle-exclamation"></i> 
                Perhatian
            </h1>
            <p class="text-slate-500">Kas keluar tidak boleh melebihi saldo kas yang tersedia. Pastikan nominal yang dimasukkan sudah benar.</p>
        </div>
    </div>
</div>