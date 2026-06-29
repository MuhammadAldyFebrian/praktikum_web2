document.addEventListener('DOMContentLoaded', function () {

    const deleteForms = document.querySelectorAll('.delete-form');

    deleteForms.forEach(function (form) {

        form.addEventListener('submit', function (e) {

            e.preventDefault();

            Swal.fire({

                title: 'Hapus Data Nilai?',

                text: 'Data yang sudah dihapus tidak dapat dikembalikan.',

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#dc3545',

                cancelButtonColor: '#6c757d',

                confirmButtonText: 'Ya, Hapus',

                cancelButtonText: 'Batal'

            }).then((result) => {

                if (result.isConfirmed) {

                    form.submit();

                }

            });

        });

    });

});

// ==========================================
// Filter Mata Kuliah Berdasarkan Jurusan
// ==========================================

const mahasiswaSelect = document.querySelector('select[name="mahasiswa_id"]');
const mataKuliahSelect = document.querySelector('select[name="mata_kuliah_id"]');

if (mahasiswaSelect && mataKuliahSelect) {

    function loadMataKuliah(selected = null) {

        const option = mahasiswaSelect.options[mahasiswaSelect.selectedIndex];

        const jurusan = option.dataset.jurusan;

        if (!jurusan) {

            mataKuliahSelect.innerHTML =
                '<option value="">-- Pilih Mata Kuliah --</option>';

            return;
        }

        fetch('/mata-kuliah/' + jurusan)

            .then(response => response.json())

            .then(data => {

                mataKuliahSelect.innerHTML =
                    '<option value="">-- Pilih Mata Kuliah --</option>';

                data.forEach(function(item){

                    mataKuliahSelect.innerHTML += `
                        <option value="${item.id}"
                            ${selected == item.id ? 'selected' : ''}>
                            ${item.kode_mk} - ${item.nama_mata_kuliah}
                        </option>
                    `;

                });

            });

    }

    mahasiswaSelect.addEventListener('change', function(){

        loadMataKuliah();

    });

    // Untuk halaman edit, langsung tampilkan mata kuliah yang sesuai
    if (mahasiswaSelect.value !== '') {

        const selectedMk = mataKuliahSelect.value;

        loadMataKuliah(selectedMk);

    }

}

// =============================
// Klasifikasi Nilai
// =============================

const nilai = document.getElementById('nilai');
const klasifikasi = document.getElementById('klasifikasi');

if (nilai && klasifikasi) {

    nilai.addEventListener('input', function () {

        let n = parseFloat(this.value);

        if (isNaN(n)) {

            klasifikasi.value = '';

        } else if (n >= 85) {

            klasifikasi.value = 'A';

        } else if (n >= 70) {

            klasifikasi.value = 'B';

        } else if (n >= 55) {

            klasifikasi.value = 'C';

        } else if (n >= 40) {

            klasifikasi.value = 'D';

        } else {

            klasifikasi.value = 'E';

        }

    });

}
