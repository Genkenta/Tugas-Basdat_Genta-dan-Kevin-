    <div class="container mt-2">
        <div class="row">
            <div class="col-md-4">
                <div class="d-flex justify-content-center align-items-center">
                    <a href="/" class="d-flex align-items-center mb-2 mb-md-0 text-dark text-decoration-none">
                        <img src="/CRUD/assets/logo.jpg" alt="" class="img-fluid" height="120">
                    </a>
                </div>
            </div>
            <div class="col-md-8">
                <div class="alert alert-success px-2">
                    <h3>Selamat Datang <?= strtoupper($_SESSION['data'][0]['nama'])  ?></h3>
                    <p> Anda Sedang Login Sebagai <?= $_SESSION['data'][0]['role'] ?>.</p>
                </div>
                <p>
                Dalam era digital saat ini, efisiensi dan kecepatan dalam pengelolaan informasi perpustakaan menjadi sangat penting. Dinas Pendidikan Provinsi Bangka Belitung menghadirkan sebuah solusi terintegrasi yang merevolusi cara kita mengelola data buku, anggota, dan layanan perpustakaan. Melalui aplikasi ini, kami menyediakan sistem yang modern dan mudah digunakan untuk mendukung peningkatan kualitas layanan perpustakaan di wilayah ini.
                </p>
            </div>
        </div>
    </div>