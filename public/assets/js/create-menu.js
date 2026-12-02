const form = document.getElementById('createMenuForm');

const saveButton = document.getElementById('saveButton');

const formAlert = document.getElementById('formAlert');

const API_URL = form.dataset.apiUrl;

const REDIRECT_URL = form.dataset.redirectUrl;


// MENAMPILKAN NOTIFIKASI
function showAlert(message, type = 'danger') {

    formAlert.className = `alert alert-${type}`;

    formAlert.textContent = message;

}


// PROSES SIMPAN MENU
form.addEventListener('submit', async function (event) {

    // Mencegah reload halaman
    event.preventDefault();


    // Mengambil nilai input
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


    // VALIDASI INPUT
    if (name.length < 2) {

        showAlert(
            'Nama menu minimal 2 karakter.'
        );

        return;

    }

    if (categoryId === '') {

        showAlert(
            'Kategori wajib dipilih.'
        );

        return;

    }

    if (!Number.isFinite(Number(price)) ||
        Number(price) <= 0 ||
        Number(price) > 9999999999.99) {

        showAlert(
            'Harga menu tidak valid.'
        );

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

        // MENGIRIM DATA KE RESTFUL API
        const response = await fetch(API_URL, {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },

            body: JSON.stringify(data)

        });


        // MEMBACA RESPONSE JSON
        let result;

        try {

            result = await response.json();

        } catch {

            throw new Error(
                'Server tidak memberikan respons JSON yang valid.'
            );

        }


        // MEMERIKSA RESPONSE API
        if (!response.ok || result.success !== true) {

            throw new Error(
                result.message || 'Gagal menambahkan menu.'
            );

        }

        saved = true;


        // NOTIFIKASI BERHASIL
        showAlert(
            result.message || 'Menu berhasil ditambahkan.',
            'success'
        );


        // KEMBALI KE DAFTAR MENU
        setTimeout(() => {

            window.location.href = REDIRECT_URL;

        }, 1000);


    } catch (error) {

        showAlert(error.message, 'danger');

    } finally {

        if (!saved) {

            saveButton.disabled = false;

            saveButton.textContent = 'Simpan Menu';

        }

    }

});
