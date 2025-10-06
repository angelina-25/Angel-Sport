<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php?pesan=belum_login");
    exit();
}

$username = $_SESSION["username"];

// Jika user melakukan pembelian
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["produk"])) {
    $produk = $_POST["produk"];
    $harga = (int) $_POST["harga"];
    $jumlah = (int) $_POST["jumlah"];
    $total = $harga * $jumlah;

    $data = "Pembeli: $username | Produk: $produk | Jumlah: $jumlah | Total: Rp $total | Waktu: " . date("d-m-Y H:i:s") . "\n";
    file_put_contents("transaksi.txt", $data, FILE_APPEND);

    echo "<script>alert('Pembelian $produk berhasil! Total: Rp $total');</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Toko Sport</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #09a9ff, #f8c307);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            width: 100%;
            text-align: center;
            padding: 1rem 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        header h1 { margin: 0; color: #0c2d57; }

        .dashboard-container {
            background: #ffffffd9;
            backdrop-filter: blur(8px);
            margin-top: 2rem;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
            width: 90%;
            max-width: 1000px;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        h2 { color: #0c2d57; font-size: 1.8rem; }

        p { color: #333; font-size: 1.1rem; margin-bottom: 1rem; }

        .btn {
            display: inline-block;
            margin: 0.5rem;
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-home { background: #09a9ff; color: #fff; }
        .btn-home:hover { background: #0076b6; transform: scale(1.05); }

        .btn-logout { background: #f14a3b; color: #fff; }
        .btn-logout:hover { background: #c0392b; transform: scale(1.05); }

        .btn-beli { background: #28a745; color: white; }
        .btn-beli:hover { background: #1e7e34; transform: scale(1.05); }

        .profile-card {
            margin-top: 1rem;
            background: linear-gradient(135deg, #ffffff, #f5f5f5);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        .profile-img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #09a9ff;
            margin-bottom: 1rem;
        }

        .produk-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 1rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .card:hover { transform: scale(1.03); }
        .card img { max-width: 100%; height: auto; border-radius: 8px; }

        footer {
            margin-top: auto;
            text-align: center;
            padding: 1rem;
            background: rgba(255,255,255,0.7);
            width: 100%;
            font-size: 0.9rem;
            color: #0c2d57;
        }

        /* Popup Form */
        .popup {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.6);
            justify-content: center;
            align-items: center;
            z-index: 10;
        }

        .popup-content {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            width: 300px;
            text-align: center;
        }

        .popup input {
            width: 80%;
            padding: 8px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .popup button {
            margin: 5px;
        }
    </style>
</head>
<body>
    <header>
        <h1>🏋️ Dashboard Toko Sport</h1>
    </header>

    <div class="dashboard-container">
        <div class="profile-card">
            <img src="foto/OIP (1).webp" alt="Foto Profil" class="profile-img">
            <h2>Selamat Datang, <span style="color:#09a9ff;"><?= htmlspecialchars($username) ?></span> 👋</h2>
            <p>Anda berhasil login ke dashboard <b>Toko Sport</b>.</p>
            <p>Berikut adalah daftar produk unggulan kami:</p>
        </div>

        <section id="produk">
            <h2>🛍️ Produk Kami</h2>
            <div class="produk-grid">

                <?php
                $produkList = [
                    ["Sepatu Olahraga Nike", "foto/OIP.webp", 1250000],
                    ["Sepatu Voli", "foto/OIP (1).webp", 550000],
                    ["Sepatu Running", "foto/id-11134207-7qul9-lfejb8f038b78e207b226f0.jpg", 300000],
                    ["Training Adidas", "foto/OIP (2).webp", 250000],
                    ["Jersey Voli", "foto/f9f7ea833a7daf8f038b78e207b226f0.jpg", 150000],
                    ["Bola Futsal Puma", "foto/OIP.jpg", 300000],
                    ["Bola Voli", "foto/R.jpg", 300000],
                ];

                foreach ($produkList as $p) {
                    echo "
                    <article class='card'>
                        <h3>{$p[0]}</h3>
                        <img src='{$p[1]}' alt='{$p[0]}' width='250' height='250'>
                        <p><b>Harga:</b> Rp " . number_format($p[2], 0, ',', '.') . "</p>
                        <button class='btn btn-beli' onclick=\"beliProduk('{$p[0]}', {$p[2]})\">🛒 Beli</button>
                    </article>
                    ";
                }
                ?>
            </div>
        </section>

        <div style="margin-top: 2rem;">
            <a href="index.php" class="btn btn-home">🏠 Kembali ke Beranda</a>
            <a href="logout.php" class="btn btn-logout">🚪 Logout</a>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Toko Sport | Desain oleh <?= htmlspecialchars($username) ?></p>
    </footer>

    <!-- Popup Form Beli -->
    <div class="popup" id="popupForm">
        <div class="popup-content">
            <h3 id="judulProduk"></h3>
            <form method="POST">
                <input type="hidden" name="produk" id="produkInput">
                <input type="hidden" name="harga" id="hargaInput">
                <label for="jumlah">Jumlah:</label><br>
                <input type="number" name="jumlah" id="jumlah" min="1" required><br>
                <button type="submit" class="btn btn-beli">Beli Sekarang</button>
                <button type="button" class="btn btn-logout" onclick="tutupPopup()">Batal</button>
            </form>
        </div>
    </div>

    <script>
        function beliProduk(nama, harga) {
            document.getElementById("judulProduk").textContent = "Beli " + nama;
            document.getElementById("produkInput").value = nama;
            document.getElementById("hargaInput").value = harga;
            document.getElementById("popupForm").style.display = "flex";
        }

        function tutupPopup() {
            document.getElementById("popupForm").style.display = "none";
        }
    </script>
</body>
</html>
