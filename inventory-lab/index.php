<?php
// Function untuk membaca data
function readData()
{
    $file = "inventory.json"; // Menentukan nama file JSON yang digunakan untuk menyimpan data

    // Cek file json apakah sudah ada
    if (!file_exists($file)) { // Jika file belum ada
        file_put_contents($file, json_encode([])); // Buat file baru dengan isi array kosong
    }

    // Membaca data dari inventory.json disimpan ke variabel $data
    $data = file_get_contents($file); // Membaca isi file JSON

    // mengembalikan nilai berbentuk array dari object
    return json_decode($data, true); // Mengubah JSON menjadi array PHP lalu dikembalikan
}

// Function untuk menyimpan data
function saveData($data)
{
    file_put_contents( // Menyimpan data ke file JSON
        "inventory.json", // Nama file tujuan
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) // Mengubah array ke JSON dengan format rapi
    );
}

$errors = []; // Membuat array kosong untuk menampung pesan error

// Jika tombol tambah ditekan
if (isset($_POST["tambah"])) {

    // Ambil semua nilai di dalam input
    $nama = $_POST["nama"]; // Ambil input nama perangkat
    $foto = $_POST["foto"]; // Ambil input URL foto
    $kategori = $_POST["kategori"]; // Ambil input kategori

    // Validasi Input Nama Perangkat
    if ($nama == "") { // Jika nama kosong
        $errors[] = "Nama perangkat wajib diisi."; // Tambahkan pesan error
    }

    // Validasi Input untuk url foto
    if ($foto == "") { // Jika foto kosong
        $errors[] = "URL foto wajib diisi."; // Tambahkan error
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) { // Jika format URL tidak valid
        $errors[] = "Format URL tidak valid."; // Tambahkan error
    } else {

        // Validasi ekstensi gambar
        $allowedExtensions = ["jpg"]; // Hanya mengizinkan file jpg

        // Mendapatkan ekstensi dari sebuah url
        $ext = strtolower( // Mengubah ekstensi menjadi huruf kecil
            pathinfo( // Mengambil informasi file
                parse_url($foto, PHP_URL_PATH), // Mengambil path URL
                PATHINFO_EXTENSION // Mengambil ekstensi file
            )
        );

        // Jika ekstensi tidak sesuai
        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = "URL harus berupa file gambar .jpg"; // Tambahkan error
        }
    }

    // Jika tidak ada error simpan data
    if (empty($errors)) {

        // panggil function readData()
        $data = readData(); // Ambil data lama dari file JSON

        // Tambahkan data baru
        $data[] = [
            "id" => time(), // Membuat ID unik menggunakan timestamp
            "nama" => $nama, // Simpan nama perangkat
            "foto" => $foto, // Simpan URL foto
            "kategori" => $kategori // Simpan kategori
        ];

        // simpan data
        saveData($data); // Simpan data ke file JSON

        header("Location: index.php"); // Redirect ke halaman utama
        exit; // Menghentikan proses
    }
}

// Jika tombol hapus ditekan
if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"]; // Ambil ID yang akan dihapus
    $data = readData(); // Ambil semua data

    // Menghapus data berdasarkan ID
    $data = array_filter($data, function ($item) use ($id) {
        return $item["id"] != $id; // Simpan data selain ID yang dihapus
    });

    saveData(array_values($data)); // Simpan kembali data setelah dihapus
    header("Location: index.php"); // Redirect halaman
    exit; // Stop proses
}

// Ambil data untuk ditampilkan
$data = readData();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container py-5">
        <h1 class="mb-4 text-center">Lab Inventory Manger</h1>

        <div class="card mb-4">
            <div class="card-body">
                <!-- Menampilkan pesan validasi error -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Perangkat" />
                    </div>

                    <div class="mb-3">
                        <input type="text" name="foto" class="form-control" placeholder="Link Gambar .jpg" />
                    </div>

                    <div class="mb-3">
                        <select name="kategori" class="form-select">
                            <option value="PC">PC</option>
                            <option value="Laptop">Laptop</option>
                            <option value="Networking">Networking</option>
                        </select>
                    </div>

                    <button type="submit" name="tambah" class="btn btn-md btn-primary">
                        Simpan
                    </button>

                </form>

            </div>
        </div>

        <div class="text-center mb-4">
            <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
            <button class="btn btn-primary filter-btn" data-filter="PC">PC</button>
            <button class="btn btn-primary filter-btn" data-filter="Laptop">Laptop</button>
            <button class="btn btn-primary filter-btn" data-filter="Networking">Networking</button>
        </div>

        <div class="row">
            <?php foreach ($data as $item): ?> <!-- Loop data -->
                <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">

                    <!-- Menampilkan gambar -->
                    <img src="<?= $item["foto"] ?>" style="height: 200px; object-fit: cover;" />

                    <div class="card-body text-center">
                        <h5 class="card-title"><?= $item["nama"] ?></h5> <!-- Nama -->
                        <p class="mb-1"><?= $item["kategori"] ?></p> <!-- kategori -->

                        <!-- tombol hapus -->
                        <a href="?hapus=<?= $item['id'] ?>" class="btn btn-sm btn-danger"
                            onclick="return confirm('Yakin ingin menghapus?')">
                            Hapus
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script>
        document.querySelectorAll(".filter-btn").forEach((button) => { // Ambil semua tombol filter
            button.addEventListener("click", function () { // Event klik
                let kategori = this.dataset.filter; // Ambil kategori

                document.querySelectorAll(".card-item").forEach((card) => { // Loop semua card

                    if (kategori === "Semua" || card.dataset.kategori === kategori) {
                        card.style.display = "block"; // Tampilkan card
                    } else {
                        card.style.display = "none"; // Sembunyikan card
                    }

                });
            });
        });
    </script>
</body>

</html>