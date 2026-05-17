<aside id="sidebar" class="animate__animated animate__fadeInLeft animate__faster bg-[#0F1729] hidden w-72 min-h-screen z-100 fixed top-0 left-0 lg:block lg:sticky lg:top-0">
    <!-- Header Sidebar --> 
    <header class="px-4 sm:px-5.5 py-5 sm:py-6.5 border-b border-slate-500/15"> 
        <div class="flex gap-2.5 sm:gap-3.5 items-start sm:items-center">
            <!-- Icon -->
            <div class="bg-[#3C83F6] text-slate-100 text-xl sm:text-2xl flex items-center justify-center p-3 sm:p-5 w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex-shrink-0">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <!-- Title -->
            <div class="min-w-0 flex-1">
                <h1 class="font-[inter] text-lg sm:text-xl text-slate-100 font-bold truncate">Kas Kelas</h1>
                <p class="text-sm sm:text-lg text-slate-500 truncate">XI PPLG 1</p>
            </div>
        </div>
    </header>
    <!-- Body Sidebar -->
    <div class="p-4 sm:p-5.5 flex flex-col justify-between min-h-[calc(100vh-80px)] lg:min-h-[calc(100vh-94px)]">
        <!-- Navigation Buttons -->
        <ul class="space-y-2">
            <li>
                <a href="#" data-page="dashboard" class="link-button text-slate-500 flex items-center font-medium gap-2.5 sm:gap-3.5 px-4 sm:px-5.5 py-2.5 sm:py-3.5 text-sm sm:text-base outline-transparent outline-2 rounded-xl duration-200 transition-all focus-within:outline-white hover:bg-[#1D283A] hover:text-slate-100">
                    <i class="fa-solid fa-table-cells-large flex-shrink-0"></i>
                    <span class="truncate">Dashboard</span>
                </a>
            </li>
            <li>
              <a href="#" data-page="student-data" class="link-button text-slate-500 flex items-center font-medium gap-2.5 sm:gap-3.5 px-4 sm:px-5.5 py-2.5 sm:py-3.5 text-sm sm:text-base outline-transparent outline-2 rounded-xl duration-200 transition-all focus-within:outline-white hover:bg-[#1D283A] hover:text-slate-100">
                    <i class="fa-solid fa-users flex-shrink-0"></i>
                    <span class="truncate">Data Murid</span>
                </a>
            </li>
            <li>
                <a href="#" data-page="cash-inflow" class="link-button text-slate-500 flex items-center font-medium gap-2.5 sm:gap-3.5 px-4 sm:px-5.5 py-2.5 sm:py-3.5 text-sm sm:text-base outline-transparent outline-2 rounded-xl duration-200 transition-all focus-within:outline-white hover:bg-[#1D283A] hover:text-slate-100">
                    <i class="fa-regular fa-circle-down flex-shrink-0"></i>
                    <span class="truncate">Kas Masuk</span>
                </a>
            </li>
            <li>
               <a href="#" data-page="cash-out" class="link-button text-slate-500 flex items-center font-medium gap-2.5 sm:gap-3.5 px-4 sm:px-5.5 py-2.5 sm:py-3.5 text-sm sm:text-base outline-transparent outline-2 rounded-xl duration-200 transition-all focus-within:outline-white hover:bg-[#1D283A] hover:text-slate-100">
                    <i class="fa-regular fa-circle-up flex-shrink-0"></i>
                    <span class="truncate">Kas Keluar</span>
                </a>
            </li>
            <li>
                <a href="#" data-page="payment-status" class="link-button text-slate-500 flex items-center font-medium gap-2.5 sm:gap-3.5 px-4 sm:px-5.5 py-2.5 sm:py-3.5 text-sm sm:text-base outline-transparent outline-2 rounded-xl duration-200 transition-all focus-within:outline-white hover:bg-[#1D283A] hover:text-slate-100">
                    <i class="fa-regular fa-check-circle flex-shrink-0"></i>
                    <span class="truncate">Status Pembayaran</span>
                </a>
            </li>
            <li>
              <a href="#" data-page="report" class="link-button text-slate-500 flex items-center font-medium gap-2.5 sm:gap-3.5 px-4 sm:px-5.5 py-2.5 sm:py-3.5 text-sm sm:text-base outline-transparent outline-2 rounded-xl duration-200 transition-all focus-within:outline-white hover:bg-[#1D283A] hover:text-slate-100">
                   <i class="fa-regular fa-clipboard flex-shrink-0"></i>
                    <span class="truncate">Laporan</span>
                </a>
            </li>
        </ul>

        <!-- Log Out Button -->
        <button id="logOutBtn" type="button" aria-label="Log Out Button" class="w-full text-red-500 text-lg flex items-center gap-3.5 px-5.5 py-2.5 cursor-pointer rounded-xl transition-all duration-200 hover:bg-red-500/15">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            Keluar 
        </button> 
        
        <!-- Cash Total Class -->
        <div class="bg-[#1D283A] px-5.5 py-2.5 rounded-xl lg:mb-0">
            <h1 class="text-slate-500 text-lg mb-3.5">Saldo Kas</h1>
            <p class="total-cash text-slate-100 text-xl font-semibold"></p>
        </div>
    </div>
</aside>