alert("script.js chargé ✅");

function confirmAction(message){return confirm(message);}
window.onload=function(){
    let chat=document.getElementById("chat");
    if(chat){chat.scrollTop=chat.scrollHeight;}
}


// TOAST
function showToast(message, duration = 3000) {
    const toast = document.getElementById('toast');
    if (!toast) return;

    toast.textContent = message;
    toast.classList.add('show');

    setTimeout(() => {
        toast.classList.remove('show');
    }, duration);
}

// LOADER
function showLoader() {
    const loader = document.getElementById('loader');
    if (loader) loader.style.display = 'flex';
}

function hideLoader() {
    const loader = document.getElementById('loader');
    if (loader) loader.style.display = 'none';
}



function confirmStatusChange(form){
    Swal.fire({
        title: 'Changer le statut ?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Oui',
        cancelButtonText: 'Annuler'
    }).then((result)=>{
        if(result.isConfirmed){
            form.submit();
        }
    });
}



