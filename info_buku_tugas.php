<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Buku - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container mt-5">
        <h1 class="mb-4 text-center">Informasi Buku Perpustakaan</h1>

        <?php
            // Buku 1
            $judul1 = "Pemrograman PHP Modern";
            $pengarang1 = "Budi Raharjo";
            $penerbit1 = "Informatika";
            $tahun1 = 2023;
            $isbn1 = "978-602-1234-56-7";
            $harga1 = 85000;
            $stok1 = 15;
            $kategori1 = "Programming";
            $bahasa1 = "Indonesia";
            $halaman1 = 450;
            $berat1 = 700;

            // Buku 2
            $judul2 = "Laravel: From Beginner to Advanced";
            $pengarang2 = "Amin Setiabudi";
            $penerbit2 = "Erlangga Publisher";
            $tahun2 = 2022;
            $isbn2 = "978-602-9876-12-3";
            $harga2 = 125000;
            $stok2 = 8;
            $kategori2 = "Programming";
            $bahasa2 = "Inggris";
            $halaman2 = 520;
            $berat2 = 800;

            // Buku 3
            $judul3 = "MySQL Database Administration";
            $pengarang3 = "Fauzan Winata";
            $penerbit3 = "Pasti Pedia";
            $tahun3 = 2021;
            $isbn3 = "978-1449374027";
            $harga3 = 150000;
            $stok3 = 10;
            $kategori3 = "Database";
            $bahasa3 = "Inggris";
            $halaman3 = 600;
            $berat3 = 900;

            // Buku 4
            $judul4 = "Dasar-Dasar Web Design";
            $pengarang4 = "Andi Setiawan";
            $penerbit4 = "Jupiter Media";
            $tahun4 = 2020;
            $isbn4 = "978-602-041-234-5";
            $harga4 = 95000;
            $stok4 = 12;
            $kategori4 = "Web Design";
            $bahasa4 = "Indonesia";
            $halaman4 = 350;
            $berat4 = 650;
        ?>

        <div class="row">

            <!-- Buku 1 -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <?php echo $judul1; ?>
                        <span class="badge bg-warning text-dark"><?php echo $kategori1; ?></span>
                    </div>

                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th>Pengarang</th>
                                <td>: <?php echo $pengarang1; ?></td>
                            </tr>
                            <tr>
                                <th>Penerbit</th>
                                <td>: <?php echo $penerbit1; ?></td>
                            </tr>
                            <tr>
                                <th>Tahun Terbit</th>
                                <td>: <?php echo $tahun1; ?></td>
                            </tr>
                            <tr>
                                <th>ISBN</th>
                                <td>: <?php echo $isbn1; ?></td>
                            </tr>
                            <tr>
                                <th>Bahasa</th>
                                <td>: <?php echo $bahasa1; ?></td>
                            </tr>
                            <tr>
                                <th>Jumlah Halaman</th>
                                <td>: <?php echo $halaman1; ?></td>
                            </tr>
                            <tr>
                                <th>Berat</th>
                                <td>: <?php echo $berat1; ?> gram</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>: Rp <?php echo number_format($harga1,0,',','.'); ?></td>
                            </tr>
                            <tr>
                                <th>Stok</th>
                                <td>: <?php echo $stok1; ?> buku</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Buku 2 -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <?php echo $judul2; ?>
                        <span class="badge bg-warning text-dark"><?php echo $kategori2; ?></span>
                    </div>

                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th>Pengarang</th>
                                <td>: <?php echo $pengarang2; ?></td>
                            </tr>
                            <tr>
                                <th>Penerbit</th>
                                <td>: <?php echo $penerbit2; ?></td>
                            </tr>
                            <tr>
                                <th>Tahun</th>
                                <td>: <?php echo $tahun2; ?></td>
                            </tr>
                            <tr>
                                <th>ISBN</th>
                                <td>: <?php echo $isbn2; ?></td>
                            </tr>
                            <tr>
                                <th>Bahasa</th>
                                <td>: <?php echo $bahasa2; ?></td>
                            </tr>
                            <tr>
                                <th>Halaman</th>
                                <td>: <?php echo $halaman2; ?></td>
                            </tr>
                            <tr>
                                <th>Berat</th>
                                <td>: <?php echo $berat2; ?> gram</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>: Rp <?php echo number_format($harga2,0,',','.'); ?></td>
                            </tr>
                            <tr>
                                <th>Stok</th>
                                <td>: <?php echo $stok2; ?> buku</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Buku 3 -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <?php echo $judul3; ?>
                        <span class="badge bg-secondary"><?php echo $kategori3; ?></span>
                    </div>

                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th>Pengarang</th>
                                <td>: <?php echo $pengarang3; ?></td>
                            </tr>
                            <tr>
                                <th>Penerbit</th>
                                <td>: <?php echo $penerbit3; ?></td>
                            </tr>
                            <tr>
                                <th>Tahun</th>
                                <td>: <?php echo $tahun3; ?></td>
                            </tr>
                            <tr>
                                <th>ISBN</th>
                                <td>: <?php echo $isbn3; ?></td>
                            </tr>
                            <tr>
                                <th>Bahasa</th>
                                <td>: <?php echo $bahasa3; ?></td>
                            </tr>
                            <tr>
                                <th>Jumlah Halaman</th>
                                <td>: <?php echo $halaman3; ?></td>
                            </tr>
                            <tr>
                                <th>Berat</th>
                                <td>: <?php echo $berat3; ?> gram</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>: Rp <?php echo number_format($harga3,0,',','.'); ?></td>
                            </tr>
                            <tr>
                                <th>Stok</th>
                                <td>: <?php echo $stok3; ?> buku</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Buku 4 -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <?php echo $judul4; ?>
                        <span class="badge bg-danger"><?php echo $kategori4; ?></span>
                    </div>

                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th>Pengarang</th>
                                <td>: <?php echo $pengarang4; ?></td>
                            </tr>
                            <tr>
                                <th>Penerbit</th>
                                <td>: <?php echo $penerbit4; ?></td>
                            </tr>
                            <tr>
                                <th>Tahun</th>
                                <td>: <?php echo $tahun4; ?></td>
                            </tr>
                            <tr>
                                <th>ISBN</th>
                                <td>: <?php echo $isbn4; ?></td>
                            </tr>
                            <tr>
                                <th>Bahasa</th>
                                <td>: <?php echo $bahasa4; ?></td>
                            </tr>
                            <tr>
                                <th>Jumlah Halaman</th>
                                <td>: <?php echo $halaman4; ?></td>
                            </tr>
                            <tr>
                                <th>Berat</th>
                                <td>: <?php echo $berat4; ?> gram</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>: Rp <?php echo number_format($harga4,0,',','.'); ?></td>
                            </tr>
                            <tr>
                                <th>Stok</th>
                                <td>: <?php echo $stok4; ?> buku</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>