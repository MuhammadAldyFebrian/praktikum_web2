console.log("PROFILE JS BERHASIL");

document.addEventListener("DOMContentLoaded", () => {

    const photo = document.getElementById("photo");
    const preview = document.getElementById("preview-image");

    if (!photo || !preview) {
        console.log("Elemen tidak ditemukan");
        return;
    }

    photo.addEventListener("change", function () {

        const file = this.files[0];

        if (!file) return;

        console.log(file);

        const url = URL.createObjectURL(file);

        preview.src = url;

    });


});

const deleteForm = document.getElementById("delete-photo-form");

if (deleteForm) {

    deleteForm.addEventListener("submit", function (e) {

        e.preventDefault();

        Swal.fire({

            title: "Hapus Foto?",

            text: "Foto profil akan dihapus dan tidak dapat dikembalikan.",

            icon: "warning",

            showCancelButton: true,

            confirmButtonColor: "#dc3545",

            cancelButtonColor: "#6c757d",

            confirmButtonText: "Ya, Hapus",

            cancelButtonText: "Batal"

        }).then((result) => {

            if (result.isConfirmed) {

                deleteForm.submit();

            }

        });

    });

}
