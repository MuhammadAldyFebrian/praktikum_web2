/**
 * =====================================================
 * Praktikum Web 2
 * Global Javascript
 * =====================================================
 */

console.log("App.js Loaded");

/*
|--------------------------------------------------------------------------
| SweetAlert Success Toast
|--------------------------------------------------------------------------
*/

function showSuccess(message) {

    Swal.fire({

        toast: true,

        position: 'top-end',

        icon: 'success',

        title: message,

        showConfirmButton: false,

        timer: 2500,

        timerProgressBar: true

    });

}

/*
|--------------------------------------------------------------------------
| SweetAlert Error Toast
|--------------------------------------------------------------------------
*/

function showError(message) {

    Swal.fire({

        toast: true,

        position: 'top-end',

        icon: 'error',

        title: message,

        showConfirmButton: false,

        timer: 2500,

        timerProgressBar: true

    });

}

/*
|--------------------------------------------------------------------------
| Confirm Delete
|--------------------------------------------------------------------------
*/

function confirmDelete(formId) {

    Swal.fire({

        title: 'Yakin?',

        text: 'Data yang dihapus tidak dapat dikembalikan.',

        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: 'Ya, Hapus',

        cancelButtonText: 'Batal',

        reverseButtons: true

    }).then((result) => {

        if (result.isConfirmed) {

            document.getElementById(formId).submit();

        }

    });

}

/*
|--------------------------------------------------------------------------
| Loading Button
|--------------------------------------------------------------------------
*/

document.addEventListener('submit', function(e){

    let button = e.target.querySelector('button[type="submit"]');

    if(button){

        button.disabled = true;

        button.innerHTML =

            '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

    }

});
