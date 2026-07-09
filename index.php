<?php
// Menghubungkan ke file konfigurasi database
include_once("config.php");

// Logika untuk Fitur Pencarian Data Alat
$search = isset($_GET['search']) ? mysqli_real_escape_string($mysqli, $_GET['search']) : '';

if ($search != '') {
    // Jika user sedang mencari kata kunci tertentu
    $result = mysqli_query($mysqli, "SELECT * FROM alat WHERE nama_alat LIKE '%$search%' OR merek LIKE '%$search%' OR lokasi LIKE '%$search%' ORDER BY id DESC");
} else {
    // Tampilan default (ambil semua data)
    $result = mysqli_query($mysqli, "SELECT * FROM alat ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Manajemen RS - Data Alat Kesehatan</title>
    <style>
        /* Pengaturan Dasar & Font */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #fbf7f8; /* Background putih dengan sedikit tint pink hangat */
            color: #4a3b3d; 
            margin: 0; 
            padding: 0; 
        }
        
        /* Container Pembungkus Utama */
        .container { 
            max-width: 1100px; 
            margin: 40px auto; 
            padding: 30px; 
            background: #ffffff; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(219, 148, 161, 0.15); /* Shadow berwarna pink lembut */
        }
        
        /* Judul Aplikasi (Warna Plum/Maroon Feminin) */
        .main-header {
            margin-top: 0;
            margin-bottom: 25px;
            color: #6b3e4c;
            font-size: 24px;
            font-weight: 600;
        }

        /* Navigasi Atas (Tombol Tambah & Kolom Cari) */
        .top-bar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px; 
        }
        
        /* Style Tombol Tambah Alat (Warna Dusty Pink/Rose) */
        .btn-tambah { 
            background-color: #d17a8c; 
            color: white; 
            padding: 10px 18px; 
            text-decoration: none; 
            border-radius: 6px; 
            font-weight: bold; 
            font-size: 14px;
            transition: background 0.2s;
        }
        .btn-tambah:hover {
            background-color: #b86273;
        }

        /* Form Pencarian */
        .search-form {
            display: flex;
            gap: 5px;
        }
        .search-input { 
            padding: 9px 12px; 
            width: 260px; 
            border: 1px solid #e0cbd0; 
            border-radius: 6px; 
            font-size: 14px;
            outline: none;
        }
        .search-input:focus {
            border-color: #d17a8c;
        }
        .btn-cari { 
            background-color: #8c5265; /* Warna Deep Plum */
            color: white; 
            padding: 9px 18px; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-weight: bold;
            font-size: 14px;
            transition: background 0.2s;
        }
        .btn-cari:hover {
            background-color: #6b3e4c;
        }
        
        /* --- DESAIN TABEL TEMA PEREMPUAN (ROSE GOLD / PASTEL) --- */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
            font-size: 15px; 
        }
        
        /* Kolom Header Berwarna Berry / Rose Elegant */
        table th { 
            background-color: #a65b6f; 
            color: #ffffff; 
            font-weight: 600; 
            padding: 14px;
            text-align: left;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
            border-bottom: 3px solid #8c4558;
        }
        
        /* Isian data tabel */
        table td { 
            padding: 14px; 
            border-bottom: 1px solid #f2e4e7; 
            color: #594649;
        }
        
        /* Nama alat dibuat tebal */
        .device-name {
            font-weight: 600;
            color: #3b2a2c;
        }
        
        /* Efek Zebra-Striping (Baris Genap Berwarna Pink Soft Pastel) */
        table tr:nth-child(even) { 
            background-color: #fdf2f4; 
        }
        
        /* Efek Hover (Baris menyala soft rose saat disorot) */
        table tr:hover { 
            background-color: #fae4e8; 
            transition: background-color 0.15s ease-in-out; 
        }

        /* Tombol Aksi */
        .btn-edit { 
            color: #a65b6f; 
            text-decoration: none; 
            font-weight: 600; 
        }
        .btn-edit:hover { text-decoration: underline; }
        
        .btn-delete { 
            color: #c44555; 
            text-decoration: none; 
            font-weight: 600; 
            margin-left: 12px; 
        }
        .btn-delete:hover { text-decoration: underline; }

        /* Footer Copyright */
        .footer-credit { 
            text-align: center; 
            margin-top: 35px; 
            color: #8c7679; 
            font-size: 13px; 
            border-top: 1px solid #f2e4e7;
            padding-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="main-header">Sistem Informasi Manajemen RS - Data Alat Kesehatan</h2>
    
    <div class="top-bar">
        <a href="add.php" class="btn-tambah">+ Tambah Alat Baru</a>
        
        <form method="GET" action="index.php" class="search-form">
            <input type="text" name="search" class="search-input" placeholder="Cari nama alat, merek, atau lokasi..." value="<?php echo htmlspecialchars($search); ?>">
            <input type="submit" value="Cari" class="btn-cari">
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Alat</th>
                <th>Tahun</th>
                <th>Merek</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Looping data dari database ke baris tabel HTML
            if (mysqli_num_rows($result) > 0) {
                while($user_data = mysqli_fetch_array($result)) {
                    echo "<tr>";
                    echo "<td class='device-name'>".$user_data['nama_alat']."</td>";
                    echo "<td>".$user_data['tahun']."</td>";
                    echo "<td>".$user_data['merek']."</td>";
                    echo "<td>".$user_data['lokasi']."</td>";
                    echo "<td>
                            <a href='edit.php?id=$user_data[id]' class='btn-edit'>Edit</a>
                            <a href='delete.php?id=$user_data[id]' class='btn-delete' onclick='return confirm(\"Yakin ingin menghapus data alat ini?\")'>Delete</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                // Tampilan jika hasil pencarian/tabel kosong
                echo "<tr><td colspan='5' style='text-align: center; color: #b59fa3; padding: 30px;'>Belum ada data alat kesehatan yang tersedia.</td></tr>";
            }
            ?>
        </tbody>
    </table>
    
    <p class="footer-credit">Aplikasi dikembangkan oleh: <strong>BERNANDA OKVITA ARDANA_2202505019</strong></p>
</div>

</body>
</html>