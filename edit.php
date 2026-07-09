<?php
// Menghubungkan ke file konfigurasi database
include_once("config.php");

// Logika 1: Menyimpan perubahan data saat tombol "Update" diklik
if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($mysqli, $_POST['id']);
    $nama_alat = mysqli_real_escape_string($mysqli, $_POST['nama_alat']);
    $tahun = mysqli_real_escape_string($mysqli, $_POST['tahun']);
    $merek = mysqli_real_escape_string($mysqli, $_POST['merek']);
    $lokasi = mysqli_real_escape_string($mysqli, $_POST['lokasi']);

    // Update data ke database
    $result = mysqli_query($mysqli, "UPDATE alat SET nama_alat='$nama_alat', tahun='$tahun', merek='$merek', lokasi='$lokasi' WHERE id=$id");

    // Mengalihkan kembali ke halaman utama jika sukses
    header("Location: index.php");
    exit();
}

// Logika 2: Mengambil data alat lama berdasarkan ID yang dikirim dari URL
$id = isset($_GET['id']) ? mysqli_real_escape_string($mysqli, $_GET['id']) : '';

if ($id != '') {
    $result = mysqli_query($mysqli, "SELECT * FROM alat WHERE id=$id");
    
    if ($user_data = mysqli_fetch_array($result)) {
        $nama_alat = $user_data['nama_alat'];
        $tahun = $user_data['tahun'];
        $merek = $user_data['merek'];
        $lokasi = $user_data['lokasi'];
    } else {
        // Jika data dengan ID tersebut tidak ditemukan
        header("Location: index.php");
        exit();
    }
} else {
    // Jika tidak ada ID di URL, balikkan ke index
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Alat Kesehatan</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #fbf7f8; 
            color: #4a3b3d; 
            margin: 0; 
            padding: 0; 
        }
        .container { 
            max-width: 600px; 
            margin: 50px auto; 
            padding: 30px; 
            background: #ffffff; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(219, 148, 161, 0.15); 
        }
        .main-header {
            margin-top: 0;
            margin-bottom: 20px;
            color: #6b3e4c;
            font-size: 22px;
            font-weight: 600;
            border-bottom: 2px solid #f2e4e7;
            padding-bottom: 10px;
        }
        .btn-kembali {
            display: inline-block;
            margin-bottom: 20px;
            color: #a65b6f;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }
        .btn-kembali:hover { text-decoration: underline; }
        
        /* Desain Form */
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
            color: #594649;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #e0cbd0;
            border-radius: 6px;
            font-size: 15px;
            box-sizing: border-box;
            outline: none;
        }
        input[type="text"]:focus {
            border-color: #d17a8c;
        }
        .btn-update {
            background-color: #a65b6f;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 15px;
            width: 100%;
            transition: background 0.2s;
            margin-top: 10px;
        }
        .btn-update:hover {
            background-color: #8c4558;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="btn-kembali">← Kembali ke Dashboard</a>
    <h2 class="main-header">Edit Data Alat Kesehatan</h2>

    <form name="update_alat" method="post" action="edit.php">
        <div class="form-group">
            <label>Nama Alat Kesehatan</label>
            <input type="text" name="nama_alat" value="<?php echo htmlspecialchars($nama_alat); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Tahun Pengadaan</label>
            <input type="text" name="tahun" value="<?php echo htmlspecialchars($tahun); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Merek / Pabrikan</label>
            <input type="text" name="merek" value="<?php echo htmlspecialchars($merek); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Lokasi Penempatan / Poli</label>
            <input type="text" name="lokasi" value="<?php echo htmlspecialchars($lokasi); ?>" required>
        </div>
        
        <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
        
        <input type="submit" name="update" value="Simpan Perubahan" class="btn-update">
    </form>
</div>

</body>
</html>