import { generateCashFlowChart, generatePaymentStatusChart } from "./chart.js";
import { generateStudentData , generateStudentName , generateOptionDate, generatePaymentStatusData, generateReportData, generateNonActiveStudent} from "./generate-component.js";
import { updateCash, updateStudentStatus, updateTotalCash , updateDate, updatePaymentStatus, updateDateOption, updateReportStatus, checkHightScreen, checkSession } from "./update-ui.js"; 

export const renderPage = async (page) => {
    const sidebar = document.getElementById('sidebar'); 
    const mainContent = document.getElementById('mainContent');  

    if(!sidebar || !mainContent) return; 
    // Erorr Response 
    const errorResponseHTML = 
    `
    <div class="min-h-[60vh] flex flex-col items-center justify-center text-center">
      <div class="bg-[#F1F5F9] text-[#0B64F4] w-20 h-20 flex items-center justify-center rounded-3xl mb-5">
        <i class="fa-solid fa-triangle-exclamation text-4xl"></i>
      </div>

      <h1 class="font-[inter] text-2xl font-semibold mb-2">
        Halaman Tidak Ditemukan
      </h1>

      <p class="text-slate-500 max-w-md">
        Data yang kamu minta tidak tersedia atau sudah dipindahkan.
        Coba refresh halaman atau pilih menu lain.
      </p>
    </div>
    `
    ;  

    // Erorr Catch 
    const errorCatchHTML = 
    `
    <div class="min-h-[60vh] flex flex-col items-center justify-center text-center">
      <div class="bg-red-400/10 text-red-600 w-20 h-20 flex items-center justify-center rounded-3xl mb-5">
        <i class="fa-solid fa-wifi text-4xl"></i>
      </div>
      <h1 class="font-[inter] text-2xl font-semibold mb-2">
        Gagal Memuat Halaman
      </h1>
      <p class="text-slate-500 max-w-md">
        Terjadi kesalahan saat mengambil data.
        Periksa koneksi atau coba beberapa saat lagi.
      </p>
    </div>
    `
    ;
    
    try {
        const res = await fetch(`/cash-application/router.php?page=${page}`);
        if(!res.ok)  {  
            mainContent.innerHTML = errorResponseHTML;
            throw new Error(`Failed To Fetch : ${res.status} , ${res.statusText}`); 
        }; 
        
        const html = await res.text();
        mainContent.innerHTML = html;

        // Check Page 
        if(page === `dashboard`) {   
          if(!sidebar.classList.contains('h-screen')) {
            sidebar.classList.remove('min-h-screen'); 
            sidebar.classList.add('h-screen'); 
          }

          await updateCash();
          await updateTotalCash(); 
          await updateStudentStatus();  
          updateDate();   
          await generateCashFlowChart(); 
          await generatePaymentStatusChart(); 
          await generateNonActiveStudent(); 
        }

        if(page === `student-data`) {
          checkHightScreen(); 
          await updateTotalCash(); 
          await generateStudentData();  
        }

        if(page === `cash-inflow`) {
          checkHightScreen(); 
          await updateTotalCash(); 
          await generateStudentName(); 
          await updateStudentStatus();  
        }

        if(page === `cash-out`) {
          checkHightScreen(); 
          await updateTotalCash();  
        }

        if(page === `payment-status`) {
          if(!sidebar.classList.contains('h-screen')) {
            sidebar.classList.remove('min-h-screen'); 
            sidebar.classList.add('h-screen'); 
          }

          await updateTotalCash(); 
          const defaultPeriode = generateOptionDate();     
          updateDateOption(defaultPeriode); 
          await updatePaymentStatus(defaultPeriode);  
          await generatePaymentStatusData(defaultPeriode); 


          const select = document.querySelector('.form-payment-periode'); 
          select.addEventListener('change' , async (e) => {
            updateDateOption(e.target.value); 
            await updatePaymentStatus(e.target.value) ; 
            await generatePaymentStatusData(e.target.value);   
          })
        }  

        if(page === `report`) { 
          checkHightScreen(); 
          await updateTotalCash(); 
          const defaultPeriode = generateOptionDate(); 
          updateDateOption(defaultPeriode); 
          await generateReportData(defaultPeriode); 
          await updateReportStatus(defaultPeriode); 
          
          const select = document.querySelector('.form-payment-periode'); 
          select.addEventListener('change' , async (e) => {
            updateDateOption(e.target.value); 
            await generateReportData(e.target.value); 
            await updateReportStatus(e.target.value);  
          })
        }

    } catch (err) {
        mainContent.innerHTML = errorCatchHTML;
        return; 
    }
};

// Default Page Render
export const renderInitialPage = async() => {
  await checkSession();  
  const params = new URLSearchParams(location.search); 
  const initialPage = params.get('page') || 'dashboard' ;  
  
  // Set Active State Button 
  const linkButtons = document.querySelectorAll('.link-button'); 
  linkButtons.forEach(button => {
    if(button.dataset.page === initialPage) button.classList.add('!bg-[#3C83F6]' , '!text-slate-100') ; 
  })  
  
  // Render Page
  renderPage(initialPage);  
}