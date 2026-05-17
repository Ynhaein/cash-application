// Import 
import { renderPage , renderInitialPage } from "./history-page.js";
import { generateAddStudentForm} from "./generate-component.js";
import { failedLoginAlert, failedLogOutAlert, succesfullAlert, succesfullLoginAlert, succesfullLogOutAlert, validationEmptyInput, checkMonthsAlert } from "./sweet-alert.js";
import { updateStudentStatus, updateTotalCash } from "./update-ui.js";

// Get Sidebar & Sidebar Toggle
const sidebar = document.getElementById('sidebar'); 
const sidebarToggle = document.getElementById('sidebarToggle'); 

// Get Toggle Icon 
const toggleIcon = document.querySelector('.toggle-icon'); 

// Get link Buttons 
const linkButtons = document.querySelectorAll('.link-button');  

if(sidebarToggle) {
    sidebarToggle.addEventListener('click' , (e) => {
        e.preventDefault(); 
    
        // Create Overlay   
        const overlay = document.createElement('div'); 
        overlay.className = `sidebar-overlay bg-black/15 backdrop-blur-xs fixed inset-0 z-20`; 
    
        overlay.addEventListener('click' , (e) => {
            e.preventDefault(); 
            overlay?.remove();    
    
            toggleIcon.classList.remove('fa-xmark'); 
            toggleIcon.classList.add('fa-bars'); 
    
            sidebar.classList.remove('animate__fadeInLeft'); 
            sidebar.classList.add('animate__fadeOutLeft'); 
            
            sidebar.addEventListener('animationend' , () => {
                sidebar.classList.add('hidden');  
            }, {once : true})
        })
    
        if(sidebar.classList.contains('hidden')) {
            // Remove Class
            sidebar.classList.remove('hidden' , 'animate__fadeOutLeft');
            toggleIcon.classList.remove('fa-bars');
             
            // Add Class 
            toggleIcon.classList.add('fa-xmark');  
            sidebar.classList.add('animate__fadeInLeft'); 
    
            document.body.appendChild(overlay);  
        }else {
            // Remove Class
            toggleIcon.classList.remove('fa-xmark'); 
            sidebar.classList.remove('animate__fadeInLeft'); 
    
            // Add Class 
            toggleIcon.classList.add('fa-bars'); 
            sidebar.classList.add('animate__fadeOutLeft'); 
    
            sidebar.addEventListener('animationend', () => {
                sidebar.classList.add('hidden'); 
    
                const overlay = document.querySelector('.sidebar-overlay'); 
                if(overlay) {
                    overlay?.remove(); 
                }
            }, {once : true}); 
        }
    }); 
}

const checkDevice = () => {
  const deviceWidth = window.innerWidth;

  if (deviceWidth >= 1024) {
    sidebar.classList.remove('hidden', 'animate__fadeOutLeft');
    sidebar.classList.add('animate__fadeInLeft');   

    toggleIcon.classList.remove('fa-xmark');
    toggleIcon.classList.add('fa-bars');

    const overlay = document.querySelector('.sidebar-overlay');
    if (overlay) overlay.remove();
  } else {
    sidebar.classList.remove('animate__fadeInLeft', 'animate__fadeOutLeft');
    sidebar.classList.add('hidden');

    toggleIcon.classList.remove('fa-xmark');
    toggleIcon.classList.add('fa-bars');

    const overlay = document.querySelector('.overlay');
    if (overlay) overlay.remove();
  }
};

if(linkButtons.length > 0) {
    // Buttons Links Event Listener
    linkButtons.forEach(button => {
        button.addEventListener('click' , (e) => { 
            e.preventDefault();
            // Remove Class
            linkButtons.forEach(btn => btn.classList.remove('!bg-[#3C83F6]' , '!text-slate-100'))
    
            // Add Class 
            button.classList.add('!bg-[#3C83F6]' , '!text-slate-100'); 
            
            const page = button.dataset.page; 
            renderPage(page); 
    
            // Save Page
            history.pushState({route : page} , "" , `?page=${page}`);   
        });
    });
}

window.addEventListener('popstate', (e) => {
  const page = e.state?.route || 'dashboard';  

  // Remove Style    
  linkButtons.forEach(btn => btn.classList.remove('!bg-[#3C83F6]' , '!text-slate-100')); 

  // Add Style   
  linkButtons.forEach(button => {
    if(button.dataset.page === page) button.classList.add('!bg-[#3C83F6]' , '!text-slate-100') ; 
  }) 

  renderPage(page);
});

document.addEventListener('click' , async (e) => {
    // Event Open Student Form Button
    if(e.target.closest('#openStudentFormBtn')) {
        generateAddStudentForm();    
    } 

    if(e.target.closest('#logOutBtn')) {
        try {
            const res = await fetch(`/cash-application/auth/log-out-user.php`); 
            if(!res.ok) {
                failedLogOutAlert(); 
                throw new Error(`Log Out Failed : ${res.status} , ${res.statusText}`);  
            }

            // Alert & Direct
            succesfullLogOutAlert();  
        }catch(err) {
            console.error(`Erorr : ${err}`)
        }
    }
})

document.addEventListener('submit' , async (e) => {
    e.preventDefault(); 

    // Get Cash Inflow Form 
    if(e.target.closest('#cashInflowForm')) {
        const studentName = document.getElementById('fStudentName'); 
        const monthInflow = document.getElementById('fMonthInflow');
        const numberInflow = document.getElementById('fNumberInflow'); 
        const cashInflowReceiptDetails = document.getElementById('fCashInflowReceiptDetails'); 

        if(!studentName.value || !monthInflow.value || !numberInflow.value || !cashInflowReceiptDetails.value) {
            return validationEmptyInput(); 
        }

        try {
            const res = await fetch(`/cash-application/api/add-cash-inflow.php`, {
                method : `POST` , 
                headers : {
                    "Content-type" : `application/json` 
                },

                body : JSON.stringify({ 
                    studentId : studentName.value, 
                    monthInflow : monthInflow.value, 
                    numberInflow : numberInflow.value, 
                    cashDetail  : cashInflowReceiptDetails.value                       
                })
            });   

            if(!res.ok) {
                // Check if month is already paid
                if(res.status === 400) {
                    return checkMonthsAlert();
                }
                throw new Error(`Failed To POST : ${res.status} , ${res.statusText}`); 
            }

            // Alert 
            succesfullAlert(); 

            // Reset Form & Focus
            document.getElementById('cashInflowForm').reset(); 
            studentName.focus();  

            // Update Statistik UI  
            await updateStudentStatus(); 
            await updateTotalCash();  
            
            return res || null; 

        }catch(err) {
            console.error(`Erorr : ${err}`); 
        }
    }

    // Get Cash Out Form 
    if(e.target.closest('#cashOutForm')) {
        const erorrText = document.getElementById('erorrText'); 

        const dateOut = document.getElementById('fDateOut'); 
        const numberOut = document.getElementById('fNumberOut'); 
        const cashOutReceiptDetails = document.getElementById('fCashOutReceiptDetails');    

        // Check If Empty
        if(!dateOut.value || !numberOut.value || !cashOutReceiptDetails.value) {
            erorrText.classList.add('hidden'); 
            return  validationEmptyInput(); 
        }

        try {
            const res = await fetch(`/cash-application/api/add-cash-out.php`, {
                method : `POST`, 
                headers : {
                    'Content-Type' : `application/json`
                },
                
                body : JSON.stringify({
                    dateOut : dateOut.value, 
                    numberOut : numberOut.value, 
                    cashOutReceiptDetails : cashOutReceiptDetails.value        
                })
            });  

            if(!res.ok) {
                if(res.status === 400) {
                    return erorrText.classList.remove('hidden');    
                }

                throw new Error(`Failed To POST : ${res.status} , ${res.statusText}`); 
            } 

            if(!erorrText.classList.contains('hidden')) erorrText.classList.add('hidden'); 
            
            // Alert
            succesfullAlert(); 

            // Reset Form & Focus
            document.getElementById('cashOutForm').reset(); 
            dateOut.focus();  

            // Update Statistik UI 
            await updateTotalCash();

            return res || null;             
        }catch(err) {
            console.error(`Erorr : ${err}`)
        }
    } 


    // Get Login Form 
    if(e.target.closest('#loginForm')) {
        // Get All Inputs 
        const fUsername = document.getElementById('fUsername');  
        const fPassword = document.getElementById('fPassword'); 
        
        if(!fUsername.value || !fPassword.value) {
            return validationEmptyInput();  
        }

        try {
            const res = await fetch(`/cash-application/auth/login-user.php`, {
                method : `POST`, 
                headers : {
                    'Content-Type' : 'application/json' 
                }, 

                body : JSON.stringify({
                    username : fUsername.value, 
                    password : fPassword.value 
                })
               
            }); 

            if(!res.ok) {
                failedLoginAlert(); 
                throw new Error(`Failed To Fetch ${res.status} , ${res.statusText}`); 
            }

            // Alert & Direct
            succesfullLoginAlert();  

            return res || null; 
        }catch(err) {
            console.error(`Error : ${err}`);  
            return null; 
        }
    }
})


window.addEventListener('DOMContentLoaded' , async () => {
    // Initiate Default 
    window.addEventListener('resize' , checkDevice);  
    renderInitialPage();    
})


