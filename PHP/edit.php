<?php
include "koneksi.php";

// FIX: cek id supaya tidak error
if (!isset($_GET['id'])) {
  header("Location: ../index.php");
  exit;
}

$id = intval($_GET['id']); // Konversi ke integer untuk keamanan

// FIX: query + validasi data
$query = mysqli_query($conn, "SELECT * FROM testimoni WHERE ID=$id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
  header("Location: ../index.php");
  exit;
}

// PROSES UPDATE
if (isset($_POST['update'])) {
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

  $result = mysqli_query($conn, "
    UPDATE testimoni 
    SET Email='$email', Pesan='$pesan' 
    WHERE ID=$id
  ");

  if ($result) {
    // FIX: balik ke index dengan pesan sukses
    header("Location: ../index.php#testimoni?updated=success");
  } else {
    header("Location: ../index.php#testimoni?updated=error");
  }
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Testimoni - Coffee Shop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .edit-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
        }
        
        .edit-container h2 {
            color: #c49b3f;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #c49b3f;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }
        
        .btn-primary {
            background-color: #c49b3f;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #a78432;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #545b62;
            transform: translateY(-2px);
        }
        
        .current-data {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #c49b3f;
        }
        
        .current-data h4 {
            color: #c49b3f;
            margin-bottom: 10px;
        }
        
        .current-data p {
            color: #666;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <h2>Edit Testimoni</h2>
        
        <div class="current-data">
            <h4>Data Saat Ini:</h4>
            <p><strong>Email:</strong> <?= htmlspecialchars($data['Email']) ?></p>
            <p><strong>Pesan:</strong> <?= htmlspecialchars($data['Pesan']) ?></p>
            <p><strong>Tanggal:</strong> <?= $data['Tanggal'] ?></p>
        </div>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($data['Email']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="pesan">Pesan Testimoni:</label>
                <textarea id="pesan" name="pesan" required><?= htmlspecialchars($data['Pesan']) ?></textarea>
            </div>
            
            <div class="btn-group">
                <button type="submit" name="update" class="btn btn-primary">
                    Update Testimoni
                </button>
                <a href="../index.php#testimoni" class="btn btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</body>
</html>