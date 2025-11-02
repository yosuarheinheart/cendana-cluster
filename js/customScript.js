document.getElementById('product_image').addEventListener('change', function(event) {
    const preview = document.getElementById('preview');
    const file = event.target.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        preview.src = '#';
        preview.style.display = 'none';
    }
});
    document.getElementById('product_image').addEventListener('change', function(event) {
        const preview = document.getElementById('preview');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }

            reader.readAsDataURL(file);
        } else {
            preview.src = '#';
            preview.style.display = 'none';
        }
    });

    // Fitur Replace dan Remove (Opsional)
    document.querySelector('.replace').addEventListener('click', function() {
        document.getElementById('product_image').click();
    });

    document.querySelector('.remove').addEventListener('click', function() {
        const fileInput = document.getElementById('product_image');
        const preview = document.getElementById('preview');

        if (!fileInput.value) {
            preview.src = '#';
            preview.style.display = 'none';
}
    });
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    var swiper = new Swiper('.swiper-container', {
        loop: true,
        slidesPerView: 4, // Jumlah produk yang ditampilkan
        spaceBetween: 20,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
                spaceBetween: 15,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 20,
            },
        }
    });

    var swiper = new Swiper('.product-slider', {
        loop: true, // Slider akan terus berputar
        slidesPerView: 4, // Jumlah produk per tampilan
        spaceBetween: 20, // Jarak antar produk
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 2, // Untuk layar tablet
                spaceBetween: 15,
            },
            1024: {
                slidesPerView: 3, // Untuk layar lebih besar
                spaceBetween: 20,
            },
        },
    });


// Fungsi untuk memuat konten berdasarkan menu yang dipilih
function loadContent(page) {
    const content = document.getElementById('main-content');

    // Konten dinamis untuk setiap halaman
    const pages = {
        profile: `
            <h1>Detail Profile</h1>
            <div class="profile-card">
                <p><strong>Full Name:</strong> Cristiano Ronaldo</p>
                <p><strong>Email:</strong> cristiano.ronaldo@gmail.com</p>
                <p><strong>Address:</strong> Jalan Cendana Cove 6 ADA KOK</p>
            </div>
        `,
        shop: `
            <h1>Shop</h1>
            <p>Here you can browse products and make purchases.</p>
        `,
        cart: `
            <h1>Shopping Cart</h1>
            <p>Your shopping cart is empty. Start shopping now!</p>
        `,
        wallet: `
            <h1>Wallet</h1>
            <p>Manage your wallet and payment methods.</p>
        `,
        settings: `
            <h1>Settings</h1>
            <p>Configure your account settings here.</p>
        `
    };

    // Ganti konten berdasarkan menu yang dipilih
    content.innerHTML = pages[page] || '<h1>Page Not Found</h1>';
}
