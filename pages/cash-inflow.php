<?php require_once __DIR__ . '/../auth/auth-pages.php'; ?>

<!-- Title -->
<div class="mb-5.5">
    <h1 class="font-[inter] font-semibold text-2xl">Kas Masuk</h1>
    <p class="text-slate-500">Catat Pembayaran Dari Kas Murid</p>
</div>

<!-- Form Cash Inflow -->
<div class="animate__animated animate__fadeInUp animate__fast grid gap-5.5 lg:grid-cols-3">
    <!-- Form -->
    <div class="bg-white border border-slate-500/15 p-5.5 rounded-xl lg:col-span-2">
        <!-- Title -->
        <div class="flex gap-3.5 mb-5.5">
            <!-- Icon -->
            <div class="bg-[#E7F5EC] text-[#1CA44E] w-13 h-13 text-2xl flex items-center justify-center rounded-xl">
                <i class="fa-regular fa-circle-down"></i>
            </div>

            <!-- Text -->
            <div class="font-[inter]">
                <h1 class="text-xl font-semibold">Form Kas Masuk</h1>
                <p class="text-slate-500">Input Pembayaran Kas Murid</p>
            </div>
        </div>

        <form id="cashInflowForm" method="POST">
            <!-- Student Name -->
            <div class="mb-3.5">
                <label for="fStudentName" class="font-[inter] block mb-1.5">Nama Murid</label>
                <select name="fStudentName" id="fStudentName" class="bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
                </select>
            </div>

            <!-- Month Period -->
            <div class="mb-3.5">
                <label for="fMonthInflow" class="font-[inter] block mb-1.5">Periode Bulan</label>
                <input type="month" name="fMonthInflow" id="fMonthInflow" class="bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
            </div>

            <!-- Number of entries -->
            <div class="mb-3.5">
                <label for="fNumberInflow" class="font-[inter] block mb-1.5">Jumlah (Rp)</label>
                <input type="number" name="fNumberInflow" step="1000" max="20000" id="fNumberInflow" placeholder="Contoh : 20000" class="bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all placeholder:text-slate-500/55 focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
            </div>

            <!-- Cash Receipt Details -->
            <div class="mb-5.5">
                <label for="fCashInflowReceiptDetails" class="font-[inter] block mb-1.5">Keterangan</label>
                <input type="text" name="fCashInflowReceiptDetails" id="fCashInflowReceiptDetails" placeholder="Contoh : Kas Januari 2026" class="bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all placeholder:text-slate-500/55 focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
            </div>

            <!-- Button -->
            <div>
                <button type="submit" class="bg-green-600 text-slate-100 w-full font-[inter] font-medium px-5.5 py-3.5 rounded-xl cursor-pointer duration-200 transition-all hover:bg-green-700 lg:w-fit">
                    <i class="fa-regular fa-circle-check"></i>
                    Simpan Kas Masuk
                </button>
            </div>
        </form>
    </div>

    <!-- Information  & Tips -->
    <div class="space-y-5.5">
        <!-- Information -->
        <div class="bg-white border border-slate-500/15 p-5.5 rounded-xl">
            <h1 class="font-semibold text-lg mb-5.5">Informasi</h1>

            <!-- Cash / Month -->
            <div class="font-[inter] text-sm flex items-center justify-between mb-3.5">
                <p class="text-slate-500">Kas Wajib/Bulan :</p>
                <p class="font-semibold">Rp.20 000</p>
            </div>

            <!-- Active Student -->
            <div class="font-[inter] text-sm flex items-center justify-between mb-1.5">
                <p class="text-slate-500">Murid Aktif :</p>
                <p class="active-student font-semibold"></p>
            </div>

            <!-- Non Active Student -->
            <div class="font-[inter] text-sm flex items-center justify-between">
                <p class="text-slate-500">Murid Tidak Aktif :</p>
                <p class="non-active-student font-semibold"></p>
            </div>

        </div>

        <!-- Tips -->
        <div class="bg-[#EDF2FA] border border-[#0B64F4] p-5.5 space-y-5.5 rounded-xl">
            <h1 class="text-[#0B64F4] font-[inter] font-semibold text-lg">💡 Tips</h1>
            <p class="text-slate-500">Lengkapi form kas bulanan dengan nominal dan keterangan sesuai data wajib bulanan</p>
        </div>
    </div>
</div>