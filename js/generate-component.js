// Import 
import { renderPage } from "./history-page.js";
import { validationEmptyInput , duplicateNameAlert , succesfullAlert , erorrAlert } from "./sweet-alert.js";

export const generateAddStudentForm = () => {
    const overlay = document.createElement('div');  
    overlay.className = `popup-overlay bg-black/15 flex items-center justify-center fixed inset-0 backdrop-blur-sm`

    const popup = document.createElement('div'); 
    popup.className = `animate__animated animate__fadeInUp animate__faster bg-white w-[90%] max-w-md p-5.5 rounded-xl`;  
    popup.innerHTML = 
    `
    <!-- Pop Up Header --> 
    <header class="flex justify-between items-center py-3.5 mb-1.5 border-b border-slate-500/15">
        <!-- Title --> 
        <h1 class="text-lg font-[inter] font-medium">Tambah Murid Baru</h1> 

        <!-- Close Toggle --> 
        <button type="button" class="close-button h-10 w-10 p-5 flex justify-center items-center text-xl outline-transparent outline-2 ring-4 ring-transparent cursor-pointer rounded-xl transition-all duration-200 focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
            <i class="fa-solid fa-xmark"></i>
        </button>    
    </header>

    <!-- Pop Up Body --> 
    <div>
        <form method="POST">
            <!-- Student Name --> 
            <div class="mb-5.5">
                <label for="fAddStudent" class="font-[inter] block mb-1.5">Nama Murid</label>
                <input type="text" name="fAddStudent" id="fAddStudent" placeholder="Masukan Nama Murid" class="bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all placeholder:text-slate-500/55 focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
            </div>  

            <!-- Student Class --> 
            <div class="mb-5.5">
                <label for="fStudentClass" class="font-[inter] block mb-1.5">Kelas</label>
                <input type="text" name="fStudentClass" id="fStudentClass" placeholder="XI PPLG 1" class="bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all placeholder:text-slate-500/55 focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
            </div>  
            
            <!-- Button --> 
            <div class="grid gap-3.5 md:grid-cols-2">
                <button type="button" class="close-button bg-[#F1F5F9] font-[inter] font-medium w-full gap-2 px-5.5 py-3.5 flex items-center justify-center outline-transparent outline-2 ring-transparent ring-4 cursor-pointer rounded-xl focus:outline-white focus:ring-[#3C83F6]">Batal</button>
                <button type="submit" class="bg-blue-600 text-slate-100 font-[inter] font-medium w-full gap-2 px-5.5 py-3.5 flex items-center justify-center outline-transparent outline-2 ring-transparent ring-4 cursor-pointer rounded-xl hover:bg-blue-800 transition-all duration-200 focus:outline-white focus:ring-[#3C83F6]">Tambah Murid</button>
            </div>
        </form> 
    </div>
    `
    ;

    overlay.appendChild(popup); 
    document.body.appendChild(overlay);   

    // Get Close Button 
    const closeButtons = popup.querySelectorAll('.close-button');  
    closeButtons.forEach(button => {
        button.addEventListener('click' , (e) => {
            e.preventDefault(); 

            popup.classList.remove('animate__fadeInUp'); 
            popup.classList.add('animate__fadeOutDown'); 
            
            popup.addEventListener('animationend' , () => {
                popup?.remove(); 
                overlay?.remove(); 
            });
        });
    });

    // Get Form 
    const form = popup.querySelector('form'); 
    form.addEventListener('submit' , async (e) => {
        e.preventDefault(); 

        const studentName = popup.querySelector('#fAddStudent').value.trim() ; 
        const studentClass = popup.querySelector('#fStudentClass').value.trim();  
        
        // Check If Input Empty
        if(!studentName || !studentClass) {
            return validationEmptyInput(); 
        }

        try {
            const res = await fetch(`/cash-application/api/add-student.php`, {
                method : `POST`, 
                headers : {
                    'Content-type' : `application/json` 
                },
                body : JSON.stringify({
                    name : studentName, 
                    class : studentClass 
                })
            });

            if(!res.ok) {
                //  Check if this class has students with the same name
                if(res.status === 409) {
                    // Alert 
                    duplicateNameAlert(); 
                    return null;     
                }

                erorrAlert(); 
                throw new Error(`Failed To Post : , ${res.status} , ${res.statusText}`); 
            }

            // Alert 
            succesfullAlert(); 

            // Reset Form & Focus 
            form.reset();  
            popup.querySelector('#fAddStudent').focus(); 

            // Run Generate Student Data 
            await generateStudentData(); 

            return res || null; 
        }catch (err) {
            console.error(`erorr : ${err}`)
        }
    });    
}

export const generateEditStudentForm  =  async (student) => {
    const overlay = document.createElement('div');  
    overlay.className = `popup-overlay bg-black/15 flex items-center justify-center fixed inset-0 backdrop-blur-sm`

    const popup = document.createElement('div'); 
    popup.className = `animate__animated animate__fadeInUp animate__faster bg-white w-[90%] max-w-md p-5.5 rounded-xl`;  
    popup.innerHTML = 
    `
    <!-- Pop Up Header --> 
    <header class="flex justify-between items-center py-3.5 mb-1.5 border-b border-slate-500/15">
        <!-- Title --> 
        <h1 class="text-lg font-[inter] font-medium">Edit Murid</h1> 

        <!-- Close Toggle --> 
        <button type="button" class="close-button h-10 w-10 p-5 flex justify-center items-center text-xl outline-transparent outline-2 ring-4 ring-transparent cursor-pointer rounded-xl transition-all duration-200 focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
            <i class="fa-solid fa-xmark"></i>
        </button>    
    </header>

    <!-- Pop Up Body --> 
    <div>
        <form method="POST">
            <!-- Student Name --> 
            <div class="mb-5.5">
                <label for="fAddStudent" class="font-[inter] block mb-1.5">Nama Murid</label>
                <input type="text" name="fAddStudent" id="fAddStudent" placeholder="Masukan Nama Murid" class="bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all placeholder:text-slate-500/55 focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
            </div>  

            <!-- Student Class --> 
            <div class="mb-5.5">
                <label for="fStudentClass" class="font-[inter] block mb-1.5">Kelas</label>
                <input type="text" name="fStudentClass" id="fStudentClass" placeholder="XI PPLG 1" class="bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all placeholder:text-slate-500/55 focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
            </div>  

            <!-- Student Status --> 
            <div class="mb-5.5">
                <label for="fStudentStatus" class="font-[inter] block mb-1.5">Kelas</label>
                <select name="fStudentStatus" id="fStudentStatus" class="bg-[#F9FAFB] w-full px-5.5 py-3.5 border border-slate-500/25 ring-3 ring-transparent outline-transparent rounded-xl duration-200 transition-all focus:outline-[#3C83F6] focus:ring-[#E3ECFC]">
                    <option value="aktif">Aktif</option> 
                    <option value="non-aktif">Non-Aktif</option> 
                </select>   
            </div>  
            
            <!-- Button --> 
            <div class="grid gap-3.5 md:grid-cols-2">
                <button type="button" class="close-button bg-[#F1F5F9] font-[inter] font-medium w-full gap-2 px-5.5 py-3.5 flex items-center justify-center outline-transparent outline-2 ring-transparent ring-4 cursor-pointer rounded-xl focus:outline-white focus:ring-[#3C83F6]">Batal</button>
                <button type="submit" class="bg-blue-600 text-slate-100 font-[inter] font-medium w-full gap-2 px-5.5 py-3.5 flex items-center justify-center outline-transparent outline-2 ring-transparent ring-4 cursor-pointer rounded-xl hover:bg-blue-800 transition-all duration-200 focus:outline-white focus:ring-[#3C83F6]">Ubah Murid</button>
            </div>
        </form> 
    </div>
    `
    ;

    overlay.appendChild(popup); 
    document.body.appendChild(overlay);   

    // Get Close Button 
    const closeButtons = popup.querySelectorAll('.close-button');  
    closeButtons.forEach(button => {
        button.addEventListener('click' , (e) => {
            e.preventDefault(); 

            popup.classList.remove('animate__fadeInUp'); 
            popup.classList.add('animate__fadeOutDown'); 
            
            popup.addEventListener('animationend' , () => {
                popup?.remove(); 
                overlay?.remove(); 
            });
        });
    });

    // Get Form 
    const form = popup.querySelector('form'); 
    const fstudentName = popup.querySelector('#fAddStudent');
    const fstudentClass = popup.querySelector('#fStudentClass'); 
    const fStudentStatus = popup.querySelector('#fStudentStatus'); 

    // Prefill input values with existing student data
    fstudentName.value = student.nama;
    fstudentClass.value = student.kelas;
    fStudentStatus.value = student.status; 

    form.addEventListener('submit' , async (e) => {
        e.preventDefault(); 

        if(!fstudentName.value || !fstudentClass.value) {
            // Alert 
            return validationEmptyInput(); 
        }

        try {
            const res = await fetch(`/cash-application/api/edit-student.php/${student.id_murid}` , {
                method : `PUT`, 
                headers : {
                    'Content-Type' : `application/json` 
                },
    
                body : JSON.stringify({
                    id : student.id_murid, 
                    name : fstudentName.value.trim(), 
                    class : fstudentClass.value.trim(),
                    status : fStudentStatus.value.trim()
                })    
            }); 

            if(!res.ok) { 
                if(res.status === 409) {
                    duplicateNameAlert(); 
                    return null; 
                }

                // Erorr Alert 
                erorrAlert();  
                throw new Error(`Failed To Edit Data ${res.status} , ${res.statusText}`); 
            } 

            // Remove Popup
            popup.classList.remove('animate__fadeInUp'); 
            popup.classList.add('animate__fadeOutDown'); 
            
            popup.addEventListener('animationend' , () => {
                overlay?.remove(); 
            },{once : true}); 

            // Alert
            succesfullAlert(); 

            // Run Generate Student Data
            await generateStudentData(); 

            return res || null;  
        }catch (err) {
            console.error(`erorr : ${err}`); 
        }
    })
}


// Generate Empty Message  
export const generateEmptyMessage = (type , container) => {    
    // Accept either element or id string
    if (typeof container === 'string') {
        const el = document.getElementById(container);
        if (el) container = el;
    }

    const message = document.createElement('div');    
    message.className = `space-y-5.5 my-5`;     
    message.innerHTML = 
    `
    <div class="flex items-center justify-center mb-4">
        <div class="big-icon text-lg h-15 w-15 p-5 flex items-center justify-center rounded-full"></div>
    </div>
    <div>
        <p class="description text-slate-500 text-lg text-center"></p>
    </div>
    `
    ; 
    
    // Get Big Icon & Description 
    const bigIcon = message.querySelector('.big-icon'); 
    const description = message.querySelector('.description');   

    if(type === `studentNonActive`) {
        bigIcon.classList.remove('bg-[#F1F5F9]' , 'text-[#65758B]');  
        bigIcon.classList.add('bg-[#E7F5EC]' , 'text-green-600');    
        bigIcon.innerHTML = `<i class="fa-regular fa-circle-check"></i>`; 

        description.textContent = `Semua Murid Aktif`; 
     } else if (type === `student`) {
        bigIcon.classList.add('bg-[#F1F5F9]' , 'text-[#65758B]');   
        bigIcon.classList.remove('bg-[#E7F5EC]' , 'text-green-600');    
        bigIcon.innerHTML = `<i class="fa-regular fa-user"></i>`; 

        description.textContent = `Tidak Ada Murid Yang Terdaftar`; 
    } else if (type === `report`) {
        bigIcon.classList.remove('bg-[#E7F5EC]' , 'text-green-600');    
        bigIcon.classList.add('bg-[#F1F5F9]' , 'text-[#65758B]');   
        bigIcon.innerHTML = `<i class="fa-regular fa-clipboard"></i>`; 

        description.textContent = `Tidak ada transaksi pada periode ini`;         
    } 

    // If container is a tbody, wrap message in a full-width table row
    if (container && container.tagName && container.tagName.toLowerCase() === 'tbody') {
        let cols = null;

        // Simple mapping by container id (easy to extend) 
        if(container.id === 'studentNonActiveTableBody') cols = 5; 
        if (container.id === 'studentTableBody') cols = 5;
        else if (container.id === 'paymentStatusTableBody') cols = 6;
        else if (container.id === 'reportTableBody') cols = 5;

        // Fallback: detect from the table header or first row
        if (!cols) {
            const table = container.closest('table');
            if (table) {
                const ths = table.querySelectorAll('thead th');
                if (ths && ths.length) cols = ths.length;
                else {
                    const firstRow = table.querySelector('tr');
                    cols = firstRow ? firstRow.children.length || 1 : 1;
                }
            } else {
                const firstRow = container.querySelector('tr');
                cols = firstRow ? firstRow.children.length || 1 : 1;
            }
        }

        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.setAttribute('colspan', cols);
        td.className = 'px-4 py-6 text-center';
        td.appendChild(message);
        tr.appendChild(td);
        container.appendChild(tr);
        return;
    }

    container.appendChild(message);  
}

export const generateStudentData = async () => {
    // Fetch Data  
    const res = await fetch(`/cash-application/api/get-student.php`);
    const data = await res.json();  

    const tbody = document.getElementById('studentTableBody');       
    if(!tbody) return ; 

    tbody.innerHTML = ``;  

    if(!data || data.length === 0 ) {
        generateEmptyMessage('student' , tbody); 
        return;  
    }

    data.forEach((student , index) => {
        const tr = document.createElement('tr'); 
        tr.className = `bg-white border-t border-slate-500/10 hover:bg-[#F1F5F9] duration-200 transition-all`; 
        
        tr.innerHTML = 
        `
        <td class="px-4 py-3 font-semibold">
            ${index + 1}
        </td>
        <td class="px-4 py-3">
            ${student.nama}
        </td>
        <td class="px-4 py-3"> 
            ${student.kelas}
        </td>
        <td class="px-4 py-3">
          <span class="${student.status === "aktif" ? "text-green-600" : "text-red-600"} font-medium">
            ${student.status}
          </span>
        </td>
        <td class="px-4 py-3 flex items-center  gap-1.5">
            <!-- Edit Button -->  
            <button class="student-edit-button text-[#0B64F4] h-10 w-10 p-5 flex items-center justify-center outline-2 outline-transparent ring-4 ring-transparent rounded-xl cursor-pointer transition-all duration-200 focus:outline-[#3C83F6] focus:ring-[#E3ECFC] hover:bg-[#3C83F6]/15">
                <i class="fa-solid fa-pencil"></i>
            </button> 

            <!-- Delete Button --> 
            <button class="student-delete-button text-[#EF4848] h-10 w-10 p-5 flex items-center justify-center outline-2 outline-transparent ring-4 ring-transparent rounded-xl cursor-pointer transition-all duration-200 focus:outline-[#3C83F6] focus:ring-[#E3ECFC] hover:bg-[#FDECEC]">
                <i class="fa-regular fa-trash-can"></i>
            </button> 
        </td>
        `
        ;

        tbody.appendChild(tr);   

        // Get Edit Button 
        const editBtn = tr.querySelector('.student-edit-button'); 
        editBtn.addEventListener('click' , async (e) => {
            e.preventDefault(); 
            await generateEditStudentForm(student); 
        }); 
        
        // Get Delete Button 
        const deleteBtn = tr.querySelector('.student-delete-button'); 
        deleteBtn.addEventListener('click' , async (e) => {
            e.preventDefault(); 

            const confirmation = confirm(`Anda Yakin Ingin Menghapus Murid "${student.nama}" Ini?`); 

            if(confirmation) {
                try {
                    const res = await fetch(`/cash-application/api/delete-student.php/${student.id_murid}` , {
                        method : `DELETE`, 
                    });
    
                    if(!res.ok) {
                        erorrAlert(); 
                        throw new Error(`Failed To Delete ${res.status} , ${res.statusText}`); 
                    }; 
    
                    // Alert
                    succesfullAlert(); 
    
                    // Run Student Data 
                    await generateStudentData(); 
    
                    return res || null; 
                }catch(err) {
                    console.error(`erorr : ${err}`); 
                }
            }

        }); 
    });
}

// Generate  Non Active Student 
export const generateNonActiveStudent = async () => { 
    const sessionRes = await fetch(`/cash-application/auth/session-user.php`); 
    const sessionData = await sessionRes.json(); 

    const res = await fetch(`/cash-application/api/get-student-non-active.php`);
    const data = await res.json();      

    const linkButtons = document.querySelectorAll('.link-button');   

    const tbody = document.getElementById('studentNonActiveTableBody');       
    if(!tbody) return ; 

    tbody.innerHTML = ``;  

    if(!data || data.length === 0 ) {
        generateEmptyMessage('student' , tbody); 
        return;  
    } 
    
    data.forEach((student, index) => {
        const tr = document.createElement('tr');
        tr.className = `bg-white border-t border-slate-500/10 hover:bg-[#F1F5F9] duration-200 transition-all`;

        tr.innerHTML = 
        `
        <td class="px-4 py-3 font-semibold">${index + 1}</td>
        <td class="px-4 py-3">${student.nama}</td>
        <td class="px-4 py-3">${student.kelas}</td>
        <td class="text-red-500 font-semibold px-4 py-3">${student.status}</td>
        <td class="action-table-data px-4 py-3">   
            <a data-page="student-data" class="navigation-button bg-[#0B64F4] text-slate-100 text-sm w-fit px-3.5 py-1.5 gap-1.5 flex items-center justify-center text-center rounded-full cursor-pointer transition-all duration-200 hover:gap-2.5">
                <i class="fa-solid fa-arrow-right"></i>
                Data Murid
            </a>
        </td>
        `;

        tbody.appendChild(tr);

        const navigationBtn = tr.querySelector('.navigation-button');   
        
        // Check Role
        if(sessionData.role !== `bendahara`) {
            document.querySelector('.action-table-head')?.remove();     
            tr.querySelector('.action-table-data')?.remove();
        }

        navigationBtn.addEventListener('click' , async (e) => {
            e.preventDefault();  
            const page = navigationBtn.dataset.page;   
            
            // Remove Style 
            linkButtons.forEach(btn => btn.classList.remove('!bg-[#3C83F6]' , '!text-slate-100'));  

            // Add Style 
            linkButtons.forEach(btn => {
                if(btn.dataset.page === page) btn.classList.add('!bg-[#3C83F6]' , '!text-slate-100');  
            })
            
            await renderPage(page);    
            history.pushState({route : page} , "" , `?page=${page}`);   
        }); 

    });
} 

// Generate Option FStudentName 
export const generateStudentName = async () => {
    const fstudentName = document.getElementById('fStudentName');  
    if(!fstudentName) return; 

    // Fetch 
    const res = await fetch(`/cash-application/api/get-student-option.php`); 
    const data = await res.json(); 

    data.forEach(student => {
        const option = document.createElement('option'); 
        option.value = student.id_murid; 
        option.textContent = student.nama; 
        
        fstudentName.appendChild(option); 
    })

}

// Generate Option Date   
export const generateOptionDate = () => {
    const select = document.querySelector('.form-payment-periode');
    select.innerHTML = ``; 

    const now = new Date();
    const currentYear = now.getFullYear();
    const currentMonth = String(now.getMonth() + 1).padStart(2, '0');

    const months = [
      'Januari','Februari','Maret','April','Mei','Juni',
      'Juli','Agustus','September','Oktober','November','Desember'
    ];

    months.forEach((month, index) => {
        const monthNumber = String(index + 1).padStart(2, '0');
        const value = `${currentYear}-${monthNumber}`;

        const option = document.createElement('option');
        option.value = value; 
        option.textContent = `${month} ${currentYear}`;

        // Set Default Current Month
        if (monthNumber === currentMonth) {
            option.selected = true;
        }

        select.appendChild(option);
    });

    // Return periode default
    return `${currentYear}-${currentMonth}`;
}


// Generate Payement Status Data 
export const generatePaymentStatusData = async (periode) => { 
    if(!periode) return; 

    // Fetch Data
    const res = await fetch(`/cash-application/api/get-payment-status.php?periode=${periode}`);  
    const data = await res.json(); 
    
    // Get Payment Status Table Body 
    const tbody = document.getElementById('paymentStatusTableBody'); 
    if(!tbody) return;  
    tbody.innerHTML = ``;

    if (!data.data || data.data.length === 0) {
            generateEmptyMessage('student', tbody);
            return;
    }

    data.data.forEach((paymentdata, index) => {
        const tr = document.createElement('tr');
        tr.className = `bg-white border-t border-slate-500/10 hover:bg-[#F1F5F9] duration-200 transition-all`;

        tr.innerHTML = 
        `
            <td class="px-4 py-3 font-semibold">${index + 1}</td>
            <td class="px-4 py-3">${paymentdata.nama}</td>
            <td class="px-4 py-3">${paymentdata.kelas}</td>
            <td class="px-4 py-3 font-medium">Rp ${Number(paymentdata.total_bayar).toLocaleString('id-ID')}</td>
            <td class="px-4 py-3">Rp ${Number(paymentdata.kekurangan).toLocaleString('id-ID')}</td>
            <td class="px-4 py-3">
                <span class="status w-full font-medium text-sm flex items-center px-5.5 py-1.5 gap-1.5 rounded-full"> 
                </span> 
            </td>
        `;
        
        const status = tr.querySelector('.status');   

        // Unpaid
        if(paymentdata.total_bayar === 0) {
            status.classList.remove('text-yellow-500', 'bg-[#F8F1E2]', 'text-green-600', 'bg-[#E2F1E8]'); 
            status.classList.add('text-red-500', 'bg-[#F8E8E8]'); 
            status.innerHTML = 
            `
            <i class="fa-regular fa-circle"></i>
            Belum Bayar
            `; 
        }   

        // Partial Payment
        else if(paymentdata.total_bayar < data.kas_wajib) {
            status.classList.remove('text-red-500', 'bg-[#F8E8E8]', 'text-green-600', 'bg-[#E2F1E8]'); 
            status.classList.add('text-yellow-500', 'bg-[#F8F1E2]'); 
            status.innerHTML = 
            `
            <i class="fa-regular fa-circle-dot"></i>
            Sebagian Bayar
            `; 
        }  

        // Paid Off  
        else {
            status.classList.remove('text-red-500', 'bg-[#F8E8E8]', 'text-yellow-500', 'bg-[#F8F1E2]'); 
            status.classList.add('text-green-600', 'bg-[#E2F1E8]'); 
            status.innerHTML = 
            `
            <i class="fa-regular fa-circle-check"></i>
            Lunas
            `; 
        }   

        tbody.appendChild(tr); 
    });
}

// Generate Report Data 
export const generateReportData = async (periode) => { 
    if(!periode) return;  
    // Fetch Data 
    const res = await fetch(`/cash-application/api/get-report.php?periode=${periode}`);   
    const data = await res.json(); 

    const tbody = document.getElementById('reportTableBody');  
    if(!tbody) return;  

    tbody.innerHTML = ``; 

    if(!data.data || data.data.length === 0 ) {
        generateEmptyMessage('report' , tbody); 
    }   


    data.data.forEach((report, index) => {
        const tr = document.createElement('tr'); 
        tr.className = `bg-white border-t border-slate-500/10 hover:bg-[#F1F5F9] duration-200 transition-all`;   
        
        tr.innerHTML = 
        `
        <td class="px-4 py-3 font-semibold" >${index + 1}</td>
        <td class="px-4 py-3">${new Date(report.tanggal).toLocaleString('id-ID' , {day : 'numeric' , month : 'long' , year : 'numeric'})}</td>
        <td class="flex flex-col gap-0.5 px-4 py-3">
            <span class="font-medium">${report.nama}</span>
            <span class="text-sm text-slate-500">${report.keterangan}</span>  
        </td> 
        <td class="cash-inflow text-green-600 font-medium px-4 py-3"></td>
        <td class="cash-out text-red-500 font-medium px-4 py-3"></td>
        `
        ; 

        // Get Cash Inflow & Cash Out 
        const cashInflow = tr.querySelector('.cash-inflow'); 
        const cashOut = tr.querySelector('.cash-out');  
        
        cashInflow.textContent = `${report.jenis === `masuk` ? `Rp ${Number(report.jumlah).toLocaleString('id-ID')}` : `-`}`;  
        cashOut.textContent = `${report.jenis === `keluar` ? `Rp ${Number(report.jumlah).toLocaleString('id-ID')}` : `-`}`;  
        ; 
        
        tbody.appendChild(tr); 
    })
} 