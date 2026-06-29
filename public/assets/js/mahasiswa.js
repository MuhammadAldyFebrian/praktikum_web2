document.addEventListener("DOMContentLoaded", function () {

    const forms = document.querySelectorAll(".delete-form");

    forms.forEach(function (form) {

        form.addEventListener("submit", function (e) {

            e.preventDefault();

            Swal.fire({

                title: "Hapus Data?",

                text: "Data mahasiswa akan dihapus permanen.",

                icon: "warning",

                showCancelButton: true,

                confirmButtonColor: "#dc3545",

                cancelButtonColor: "#6c757d",

                confirmButtonText: "Ya, Hapus",

                cancelButtonText: "Batal"

            }).then((result) => {

                if (result.isConfirmed) {

                    form.submit();

                }

            });

        });

    });

});
