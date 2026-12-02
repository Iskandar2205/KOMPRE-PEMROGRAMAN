const form = document.getElementById('editMenuForm');

const saveButton = document.getElementById('saveButton');

const formAlert = document.getElementById('formAlert');

const API_URL = form.dataset.apiUrl;

const REDIRECT_URL = form.dataset.redirectUrl;


// MENAMPILKAN NOTIFIKASI
function showAlert(message, type = 'danger') {

    formAlert.className = `alert alert-${type}`;

    formAlert.textContent = message;

    formAlert.scrollIntoView({
        behavior: 'smooth',
        block: 'nearest'
    });

}


// PROSES UPDATE MENU
form.addEventListener('submit', async function (event) {

    // Mencegah reload halaman
    event.preventDefault();


    // MENGAMBIL NILAI INPUT
    const name = document
        .getElementById('name')
        .value
        .trim();

    const description = document
        .getElementById('description')
        .value
        .trim();

    const categoryId = document
        .getElementById('category_id')
        .value;

    const price = document
        .getElementById('price')
        .value;

    const availability = document
        .getElementById('availability')
        .value;


    // VALIDASI NAMA
    if (name.length < 2) {

        showAlert('Nama menu minimal 2 karakter.');

        return;

    }


    // VALIDASI KATEGORI
    if (categoryId === '') {

        showAlert('Kategori wajib dipilih.');

        return;

    }


    // VALIDASI HARGA
    if (!Number.isFinite(Number(price)) ||
        Number(price) <= 0 ||
        Number(price) > 9999999999.99) {

        showAlert('Harga menu tidak valid.');

        return;

    }


    // MEMBENTUK OBJECT DATA
    const data = {

        name: name,

        description: description,

        category_id: Number(categoryId),

        price: price,

        availability: availability

    };


    // MENCEGAH KLIK BERULANG
    saveButton.disabled = true;

    saveButton.textContent = 'Menyimpan...';

    formAlert.classList.add('d-none');

    let saved = false;


    try {

        // MENGIRIM REQUEST PUT
        const response = await fetch(API_URL, {

            method: 'PUT',

            headers: {

                'Content-Type': 'application/json',

                'Accept': 'application/json'

            },

            body: JSON.stringify(data)

        });


        // MEMBACA RESPONS JSON
        let result;

        try {

            result = await response.json();

        } catch {

            throw new Error(
                'Server tidak memberikan respons JSON yang valid.'
            );

        }


        // MEMERIKSA RESPONS API
        if (!response.ok || result.success !== true) {

            throw new Error(
                result.message || 'Gagal memperbarui menu.'
            );

        }


        saved = true;


        // NOTIFIKASI BERHASIL
        showAlert(

            result.message || 'Menu berhasil diperbarui.',

            'success'

        );


        // KEMBALI KE DAFTAR MENU
        setTimeout(() => {

            window.location.href = REDIRECT_URL;

        }, 1500);


    } catch (error) {

        showAlert(error.message, 'danger');

    } finally {

        if (!saved) {

            saveButton.disabled = false;

            saveButton.textContent = 'Simpan Perubahan';

        }

    }

});
