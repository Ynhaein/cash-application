// Empty Validation Alert 
export const validationEmptyInput = () => {
    return Swal.fire({
        icon : `info`,  
        title : `Warning`,  
        toast : true, 
        timer : 1500, 
        html : `<p class="text-slate-800 font-[inter] text-sm">Harap Isi Semua Input Sebelum Submit!</p>`,   
        position : `bottom-right`,  
        showConfirmButton : false  
    })
}

// Duplicate Name Alert
export const duplicateNameAlert = () => {
     return Swal.fire({
        icon : `info`, 
        title : `warning`,  
        toast : true, 
        timer : 1500, 
        html : `<p class="text-slate-800 font-[inter] text-sm">Nama Sudah Tersedia!</p>`,    
        position : `bottom-right`, 
        showConfirmButton : false  
    })
}

// Erorr Alert 
export const erorrAlert = () => {
    return Swal.fire({
        icon : `erorr`, 
        title : `Failed`,  
        toast : true, 
        timer : 1500, 
        html : `<p class="text-slate-800 font-[inter] text-sm">Data Gagal Disimpan!</p>`,    
        position : `bottom-right`, 
        showConfirmButton : false  
    })
}

// Succesfull Alert 
export const succesfullAlert = () => {
    return Swal.fire({
        icon : `success`, 
        title : `successfully`,  
        toast : true, 
        timer : 1500, 
        html : `<p class="text-slate-800 font-[inter] text-sm">Data Berhasil Disimpan!</p>`,    
        position : `bottom-right`, 
        showConfirmButton : false  
    })
} 

export const succesfullLoginAlert = () => {
    return Swal.fire({
        icon : `success`,
        title : `Login Success`, 
        html : `<p class="text-slate-800 font-[inter] text-sm">Login Berhasil!</p>`,    
        showConfirmButton : true
    }).then(result => {
        if(result.isConfirmed) {
            location.href = `/cash-application/pages/main.php`; 
        }
    })
}

export const succesfullLogOutAlert = () => {
    return Swal.fire({
        icon : `success`,
        title : `Log Out Success`, 
        html : `<p class="text-slate-800 font-[inter] text-sm">Log Out Berhasil!</p>`,    
        showConfirmButton : true, 
    }).then(result => {
        if(result.isConfirmed) {
            location.href = `/cash-application/index.php`; 
        }
    })
}

export const failedLoginAlert = () => {
    return Swal.fire({
        icon : `erorr`,
        title : `Login Failed`, 
        toast : true, 
        timer : 1500, 
        html : `<p class="text-slate-800 font-[inter] text-sm">Login Gagal!</p>`,    
        position : `bottom-right`, 
        showConfirmButton : false  
    })
}

export const failedLogOutAlert = () => {
    return Swal.fire({
        icon : `erorr`,
        title : `Log Out failed`, 
        toast : true, 
        timer : 1500, 
        html : `<p class="text-slate-800 font-[inter] text-sm">Log Out Gagal!</p>`,    
        position : `bottom-right`, 
        showConfirmButton : false  
    })
}

export const checkMonthsAlert = () => {
    return Swal.fire({
        icon : `info`,
        title : `Can't select this periode`, 
        toast : true, 
        timer : 1500, 
        html : `<p class="text-slate-800 font-[inter] text-sm">Bulan ini sudah lunas</p>`,    
        position : `bottom-right`, 
        showConfirmButton : false  
    })
}

