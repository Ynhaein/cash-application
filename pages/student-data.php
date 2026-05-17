<?php require_once __DIR__ . '/../auth/auth-pages.php';?>

<!-- Header Main Body -->
<header class="flex flex-col gap-3.5 md:flex-row  md:items-center md:justify-between"> 
    <!-- Title -->
    <div class="mb-5.5">
        <h1 class="font-[inter] font-semibold text-2xl">Data Murid</h1>
        <p class="text-slate-500">Kelola data murid kelas</p>
    </div>

    <!-- Add Student Button --> 
    <div>
        <button id="openStudentFormBtn" type="button" class="bg-blue-600 text-slate-100 font-[inter] font-medium w-full gap-2 px-5.5 py-3.5 flex items-center justify-center outline-transparent outline-2 ring-transparent ring-4 cursor-pointer rounded-xl hover:bg-blue-800 group transition-all duration-200 focus:outline-white focus:ring-[#3C83F6]">
            + Tambah Murid
        </button>
    </div>
 </header> 

 <!-- Table -->
<div class="animate__animated animate__fadeInUp animate__fast overflow-x-auto">
  <table class="w-full border border-slate-500/15 shadow-sm rounded-xl">
    <thead class="bg-[#F7F9FB] text-[#7E8695]">
      <tr class="tracking-wider text-left">
        <th class="px-4 py-3">NO</th>
        <th class="px-4 py-3">NAMA MURID</th>
        <th class="px-4 py-3">KELAS</th>
        <th class="px-4 py-3">STATUS</th>
        <th class="px-4 py-3">AKSI</th>
      </tr>
    </thead>
    <tbody id="studentTableBody" class="text-slate-700">
      <!-- Student Data -->
    </tbody>
  </table>
</div>
