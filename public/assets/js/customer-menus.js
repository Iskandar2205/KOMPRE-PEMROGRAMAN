// =====================================
// KONFIGURASI
// =====================================

const API_URL = document
    .getElementById('menuConfig')
    .dataset.apiUrl;

const menuList = document.getElementById('menuList');

const searchInput = document.getElementById('searchInput');

const statusFilter = document.getElementById('statusFilter');

const menuCount = document.getElementById('menuCount');

const alertBox = document.getElementById('alertBox');

const categoryButtons = document.querySelectorAll(
    '.category-filter'
);


let menus = [];

let selectedCategory = '';


// =====================================
// FORMAT HARGA RUPIAH
// =====================================

function formatRupiah(price) {

    return new Intl.NumberFormat('id-ID', {

        style: 'currency',

        currency: 'IDR',

        minimumFractionDigits: 0,

        maximumFractionDigits: 2

    }).format(Number(price));

}


// =====================================
// MENGAMBIL DATA DARI RESTFUL API
// =====================================

async function loadMenus() {

    alertBox.classList.add('d-none');

    try {

        const response = await fetch(API_URL, {

            method: 'GET',

            headers: {
                'Accept': 'application/json'
            },

            cache: 'no-store'

        });


        let result;

        try {

            result = await response.json();

        } catch {

            throw new Error(
                'Server tidak memberikan respons JSON yang valid.'
            );

        }


        if (!response.ok ||
            result.success !== true ||
            !Array.isArray(result.data)) {

            throw new Error(
                result.message || 'Gagal mengambil daftar menu.'
            );

        }


        // MENYIMPAN DATA DALAM ARRAY
        menus = result.data;


        // MEMERIKSA KATEGORI DARI URL
        applyCategoryFromURL();


        // MENAMPILKAN MENU
        renderMenus();


    } catch (error) {

        menus = [];

        menuList.replaceChildren();

        menuCount.textContent = '';

        alertBox.textContent = error.message;

        alertBox.classList.remove('d-none');

        showEmptyState(
            'Daftar menu tidak dapat dimuat.',
            'Silakan periksa koneksi dan muat ulang halaman.'
        );

    }

}


// =====================================
// MEMBUAT KARTU MENU
// =====================================

function createMenuCard(menu) {

    const column = document.createElement('div');

    column.className = 'col-12 col-sm-6 col-lg-4';


    // CARD
    const card = document.createElement('article');

    card.className =
        'customer-menu-card h-100 d-flex flex-column';


    // MEMERIKSA KATEGORI
    const isDrink = menu.category_name === 'Minuman';

    const isAvailable =
        menu.availability === 'available';


    // ILUSTRASI MENU
    const visual = document.createElement('div');

    visual.className = isDrink
        ? 'menu-visual drink'
        : 'menu-visual';


    const icon = document.createElement('i');

   icon.className = isDrink
    ? 'bi bi-cup-straw'
    : 'bi bi-egg-fried';

    icon.setAttribute('aria-hidden', 'true');

    visual.appendChild(icon);


    // CARD BODY
    const body = document.createElement('div');

    body.className =
        'p-4 d-flex flex-column flex-grow-1';


    // KATEGORI
    const category = document.createElement('p');

    category.className = 'menu-category-label mb-2';

    category.textContent = menu.category_name;


    // NAMA MENU
    const name = document.createElement('h2');

    name.className = 'menu-name mb-2';

    name.textContent = menu.name;


    // DESKRIPSI
    const description = document.createElement('p');

    description.className = 'menu-description mb-4';

    description.textContent =
        menu.description || 'Belum ada deskripsi menu.';


    // FOOTER CARD
    const footer = document.createElement('div');

    footer.className =
        'd-flex flex-wrap justify-content-between ' +
        'align-items-center gap-2 border-top pt-3 mt-auto';


    // HARGA
    const price = document.createElement('span');

    price.className = 'menu-price';

    price.textContent = formatRupiah(menu.price);


    // STATUS
    const status = document.createElement('span');

    status.className = isAvailable
        ? 'status-available'
        : 'status-sold-out';

    status.textContent = isAvailable
        ? 'Tersedia'
        : 'Habis';


    // MENGGABUNGKAN ELEMEN
    footer.append(price, status);

    body.append(
        category,
        name,
        description,
        footer
    );

    card.append(
        visual,
        body
    );

    column.appendChild(card);


    return column;

}


// =====================================
// EMPTY STATE
// =====================================

function showEmptyState(title, description) {

    menuList.replaceChildren();

    const column = document.createElement('div');

    column.className = 'col-12';


    const empty = document.createElement('div');

    empty.className = 'empty-menu';


    const icon = document.createElement('i');

    icon.className = 'bi bi-search';

    icon.setAttribute('aria-hidden', 'true');


    const heading = document.createElement('h3');

    heading.className = 'h5 fw-bold mt-3';

    heading.textContent = title;


    const message = document.createElement('p');

    message.className = 'text-secondary mb-0';

    message.textContent = description;


    empty.append(icon, heading, message);

    column.appendChild(empty);

    menuList.appendChild(column);

}


// =====================================
// MENAMPILKAN DAN MEMFILTER MENU
// =====================================

function renderMenus() {

    const keyword = searchInput.value
        .trim()
        .toLowerCase();

    const selectedStatus = statusFilter.value;


    // FILTER MENU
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


    // MEMBERSIHKAN TAMPILAN SEBELUMNYA
    menuList.replaceChildren();


    // JIKA TIDAK ADA MENU
    if (filteredMenus.length === 0) {

        showEmptyState(

            'Menu tidak ditemukan',

            'Coba gunakan kata kunci atau kategori lain.'

        );

    } else {

        // PERULANGAN DATA MENU
        filteredMenus.forEach(menu => {

            const card = createMenuCard(menu);

            menuList.appendChild(card);

        });

    }


    // MENAMPILKAN JUMLAH MENU
    menuCount.textContent =
        `Menampilkan ${filteredMenus.length} ` +
        `dari ${menus.length} menu`;

}


// =====================================
// MENGATUR KATEGORI AKTIF
// =====================================

function setActiveCategory(category) {

    selectedCategory = category;


    categoryButtons.forEach(button => {

        const isActive =
            button.dataset.category === category;

        button.classList.toggle(
            'active',
            isActive
        );

        button.setAttribute(
            'aria-pressed',
            String(isActive)
        );

    });

}


// =====================================
// MEMBACA KATEGORI DARI URL
// =====================================

function applyCategoryFromURL() {

    const params = new URLSearchParams(
        window.location.search
    );

    const category = params.get('category');


    if (category === 'Makanan' ||
        category === 'Minuman') {

        setActiveCategory(category);

    } else {

        setActiveCategory('');

    }

}


// =====================================
// EVENT FILTER KATEGORI
// =====================================

categoryButtons.forEach(button => {

    button.addEventListener('click', function () {

        setActiveCategory(this.dataset.category);

        // Memperbarui parameter URL tanpa reload
        const url = new URL(window.location.href);

        if (selectedCategory) {

            url.searchParams.set(
                'category',
                selectedCategory
            );

        } else {

            url.searchParams.delete('category');

        }

        window.history.replaceState({}, '', url);

        renderMenus();

    });

});


// =====================================
// EVENT PENCARIAN DAN STATUS
// =====================================

searchInput.addEventListener(
    'input',
    renderMenus
);

statusFilter.addEventListener(
    'change',
    renderMenus
);


// =====================================
// MENJALANKAN API
// =====================================

loadMenus();