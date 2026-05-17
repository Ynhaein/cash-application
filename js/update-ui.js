export const updateStudentStatus =  async () => {
    const activeStudent = document.querySelector('.active-student');  
    const nonActiveStudent = document.querySelector('.non-active-student'); 
    
    if(!activeStudent || !nonActiveStudent) return; 

    // Fetch 
    try {
        const activeRes = await fetch(`/cash-application/api/get-student-active-total.php`); 
        const nonActiveRes = await fetch(`/cash-application/api/get-student-non-active-total.php`);
        
        if(!activeRes.ok) throw new Error(`Failed To Fetch : ${activeRes.status} , ${activeRes.statusText}`); 
        if(!nonActiveRes.ok) throw new Error(`Failed To Fetch : ${nonActiveRes.status} , ${nonActiveRes.statusText} `); 

        const activeData = await activeRes.json(); 
        const nonActiveData = await nonActiveRes.json(); 
        activeStudent.textContent = `${activeData.total} Orang`; 
        nonActiveStudent.textContent = `${nonActiveData.total} Orang`; 

    }catch(err) {
        console.error(`erorr : ${err}`); 
        return null;  
    }
}

export const updateTotalCash = async () => {
    const totalCash = document.querySelectorAll('.total-cash'); 
    if(!totalCash.length) return; 
    // Fetch 
    try {
        const res = await fetch(`/cash-application/api/get-total-cash.php`); 
        if(!res.ok) throw new Error(`Failed To Fetch : ${res.status} , ${res.statusText}`); 

        const data = await res.json(); 
        totalCash.forEach(cash => {
            cash.textContent = `Rp ${Number(data.total_cash).toLocaleString('id-ID')}`;
        }); 

        return res || null; 
    }catch(err) {
        console.error(err)
    }
}

export const updateCash = async () => {
    const cashInFlow = document.querySelector('.total-cash-inflow'); 
    const cashOut = document.querySelector('.total-cash-out');  

    if(!cashInFlow || !cashOut) return; 

    try {
        const res = await fetch(`/cash-application/api/get-total-cash.php`); 
        if(!res.ok) throw new Error(`Failed To Fetch : ${res.status} , ${res.statusText}`); 

        const data = await res.json(); 
        cashInFlow.textContent = `Rp ${Number(data.total_masuk).toLocaleString('id-ID')}`;
        cashOut.textContent = `Rp ${Number(data.total_keluar).toLocaleString('id-ID')}`;

        return res || null; 
    }catch(err) {
        console.error(err)
    }
}

export const updateDate = () => {
    // Get current Date
    const currentDate = document.querySelector('.current-date');  
    if(!currentDate) return;  

    // Create Date Object 
    const date = new Date(); 
    const formattedDate = date.toLocaleString("id-ID" , {month : 'long' , year : 'numeric'}); 

    currentDate.textContent = formattedDate; 

}

export const updateDateOption = async (periode) => {
    // Get current Date
    const currentDate = document.querySelector('.current-date-option');  
    if(!currentDate) return;  

    // Create Date Object 
    const date = new Date(periode); 
    const formattedDate = date.toLocaleString("id-ID" , {month : 'long' , year : 'numeric'}); 

    currentDate.textContent = formattedDate;  

}

export const updatePaymentStatus = async (periode) => {
    const paidOff = document.querySelector('.paid-off'); 
    const partialPayment = document.querySelector('.partial-payment'); 
    const unpaid = document.querySelector('.unpaid');  

    try {
        const res = await fetch(`/cash-application/api/get-payment-status.php?periode=${periode}`); 
        if(!res.ok) throw new Error(`Failed To Fetch : ${res.status} , ${res.statusText}`);  

        const result = await res.json();

        const students = result.data;
        const kasWajib = result.kas_wajib;

        let paidCount = 0;
        let partialCount = 0;
        let unpaidCount = 0;

        students.forEach(student => {
            if (student.total_bayar >= kasWajib) {
                paidCount++;
            } else if (student.total_bayar > 0) {
                partialCount++;
            } else {
                unpaidCount++;
            }
        });

        paidOff.textContent = paidCount;
        partialPayment.textContent = partialCount;
        unpaid.textContent = unpaidCount;

    } catch (err) {
        console.error(`Error: ${err}`);
        return null;
    }
};
 

export const updateReportStatus = async (periode) => {
    const totalCashInflowMonth = document.querySelectorAll('.total-cash-inflow-month'); 
    const totalCashOutMonth = document.querySelectorAll('.total-cash-out-month');  
    const totalCashMonth = document.querySelector('.total-cash-month'); 
    const totalTransaksi = document.querySelector('.total-transaksi');  

    if(totalCashInflowMonth.length === 0 || totalCashOutMonth.length === 0 || !totalCashMonth || !totalTransaksi) return;

    try {   
        const res = await fetch(`/cash-application/api/get-report.php?periode=${periode}`);  
        if(!res.ok) throw new Error(`Failed To Fetch : ${res.status}`);

        const data = await res.json();  

        totalCashInflowMonth.forEach(el => {
            el.textContent = `Rp ${Number(data.total_masuk).toLocaleString('id-ID')}`;  
        });

        totalCashOutMonth.forEach(el => {
            el.textContent = `Rp ${Number(data.total_keluar).toLocaleString('id-ID')}`;  
        });

        totalCashMonth.textContent = `Rp ${Number(data.saldo).toLocaleString('id-ID')}`;
        totalTransaksi.textContent = `${data.total_transaksi} Transaksi`;

    } catch(err) {
        console.error("Update Report Error:", err);
    }
}

export const checkHightScreen = () => {
    const sidebar = document.getElementById('sidebar'); 
    if(!sidebar) return;  
    
    if(!sidebar.classList.contains('min-h-screen')) {
        sidebar.classList.remove('h-screen'); 
        sidebar.classList.add('min-h-screen');    
    }
}

export const checkSession = async () => {
    const linkButtons = document.querySelectorAll('.link-button');  
    if(linkButtons.length === 0) return;  

    try {
        const res = await fetch(`/cash-application/auth/session-user.php`); 
        if(!res.ok) {
            location.href = `/cash-application/index.php` 
            throw new Error(`Failed To Fetch : ${res.status} , ${res.statusText}`);
        } 

        const data = await res.json(); 

        if(data.role !== `bendahara`) {
            linkButtons.forEach(btn => {
                if( btn.dataset.page === `cash-inflow` || btn.dataset.page === `cash-out`) {
                    btn?.remove(); 
                }
            }) 
        } 

        if(data.role !== `walikelas`) {
            linkButtons.forEach(btn => {
                if( btn.dataset.page === `student-data`) {
                    btn?.remove(); 
                }
            }) 
        } 

    }catch(err) {
        location.href = `/cash-application/index.php`
    }
}