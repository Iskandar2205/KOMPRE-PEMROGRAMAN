const API_URL = document
    .getElementById('menuConfig')
    .dataset.apiUrl;

let menus = [];

const EDIT_URL = document
    .getElementById('menuConfig')
    .dataset.editUrl;

const menuTable = document.getElementById('menuTable');
const searchInput = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');
const statusFilter = document.getElementById('statusFilter');
const menuCount = document.getElementById('menuCount');


// FORMAT HARGA RUPIAH
function formatRupiah(price) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(Number(price));
}


// NOTIFIKASI
function showAlert(message, type = 'success') {
    const alertBox = document.getElementById('alertBox');

    alertBox.className = `alert alert-${type}`;
    alertBox.textContent = message;

    setTimeout(() => {
        alertBox.classList.add('d-none');
    }, 4000);
}


// PESAN PADA TABEL
function showTableMessage(message) {
    menuTable.replaceChildren();

    const row = menuTable.insertRow();
    const cell = row.insertCell();

    cell.colSpan = 6;
    cell.className = 'text-center text-secondary py-5';
    cell.textContent = message;
}


// MEMPROSES REQUEST API
async function requestApi(url, options = {}) {
    const response = await fetch(url, options);

    let result;

    try {
        result = await response.json();
    } catch {
        throw new Error(
            'Server tidak memberikan respons JSON yang valid.'
        );
    }

    if (!response.ok || result.success !== true) {
        throw new Error(
            result.message || 'Permintaan API gagal.'
        );
    }

    return result;
}


// MENGAMBIL DATA DARI REST API
async function loadMenus() {
    showTableMessage('Memuat data menu...');

    try {
        const result = await requestApi(API_URL);

        menus = result.data;

        renderMenus();

        return true;

    } catch (error) {
        menus = [];

        showTableMessage('Gagal mengambil data menu.');

        menuCount.textContent = '';

        showAlert(error.message, 'danger');

        return false;
    }
}


// MEMBUAT KOLOM TABEL
function addCell(row, value) {
    const cell = row.insertCell();

    cell.textContent = value;

    return cell;
}


// MENAMPILKAN DATA MENU
function renderMenus() {

    const keyword = searchInput.value
        .trim()
        .toLowerCase();

    const selectedCategory = categoryFilter.value;

    const selectedStatus = statusFilter.value;

    // FILTER DATA
    const filteredMenus = menus.filter(menu => {

        const matchSearch = menu.name
            .toLowerCase()
            .includes(keyword);

        const matchCategory =
            selectedCategory === '' ||
            menu.category_name === selectedCategory;

        const matchStatus =
            selectedStatus === '' ||
            menu.availability === selectedStatus;

        return matchSearch &&
               matchCategory &&
               matchStatus;
    });

    menuTable.replaceChildren();

    if (filteredMenus.length === 0) {
        showTableMessage('Tidak ada menu yang ditemukan.');
    }

    // PERULANGAN DATA MENU
    filteredMenus.forEach((menu, index) => {

        const row = menuTable.insertRow();

        addCell(row, index + 1);

        const nameCell = addCell(row, menu.name);
        nameCell.className = 'fw-semibold';

        addCell(row, menu.category_name);

        addCell(row, formatRupiah(menu.price));

        // STATUS KETERSEDIAAN
        const statusCell = row.insertCell();

        const statusBadge =
            document.createElement('span');

        const isAvailable =
            menu.availability === 'available';

        statusBadge.className = isAvailable
            ? 'badge text-bg-success'
            : 'badge text-bg-danger';

        statusBadge.textContent = isAvailable
            ? 'Tersedia'
            : 'Habis';

        statusCell.appendChild(statusBadge);


        // KOLOM AKSI
        const actionCell = row.insertCell();

        const actions = document.createElement('div');

        actions.className = 'd-flex flex-wrap gap-2';


        
        // TOMBOL EDIT
        const editButton =
            document.createElement('a');

        editButton.className =
            'btn btn-sm btn-outline-secondary';

        editButton.textContent = 'Edit';

        editButton.href = `${EDIT_URL}/${menu.id}`;



        // TOMBOL UBAH STATUS
        const statusButton =
            document.createElement('button');

        statusButton.className =
            'btn btn-sm btn-outline-success';

        statusButton.textContent = isAvailable
            ? 'Tandai Habis'
            : 'Tandai Tersedia';

        statusButton.addEventListener('click', () => {
            updateAvailability(
                menu.id,
                isAvailable ? 'sold_out' : 'available',
                statusButton
            );
        });


        // TOMBOL HAPUS
        const deleteButton =
            document.createElement('button');

        deleteButton.className =
            'btn btn-sm btn-outline-danger';

        deleteButton.textContent = 'Hapus';

        deleteButton.addEventListener('click', () => {
            deleteMenu(
                menu.id,
                menu.name,
                deleteButton
            );
        });

        actions.append(
            editButton,
            statusButton,
            deleteButton
        );

        actionCell.appendChild(actions);
    });


    menuCount.textContent =
        `Menampilkan ${filteredMenus.length} ` +
        `dari ${menus.length} menu`;
}


// MENGUBAH STATUS MENU
async function updateAvailability(id, status, button) {

    button.disabled = true;

    try {
        const result = await requestApi(
            `${API_URL}/${id}/availability`,
            {
                method: 'PATCH',

                headers: {
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify({
                    availability: status
                })
            }
        );

        showAlert(result.message);

        await loadMenus();

    } catch (error) {
        showAlert(error.message, 'danger');

    } finally {
        button.disabled = false;
    }
}


// MENGHAPUS MENU
async function deleteMenu(id, name, button) {

    const confirmed = confirm(
        `Apakah Anda yakin ingin menghapus ${name}?`
    );

    if (!confirmed) {
        return;
    }

    button.disabled = true;

    try {
        const result = await requestApi(
            `${API_URL}/${id}`,
            {
                method: 'DELETE'
            }
        );

        showAlert(result.message);

        await loadMenus();

    } catch (error) {
        showAlert(error.message, 'danger');

    } finally {
        button.disabled = false;
    }
}


// EVENT PENCARIAN DAN FILTER
searchInput.addEventListener('input', renderMenus);

categoryFilter.addEventListener('change', renderMenus);

statusFilter.addEventListener('change', renderMenus);


// MENJALANKAN API KETIKA HALAMAN DIBUKA
loadMenus();