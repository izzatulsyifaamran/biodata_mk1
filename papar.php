<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Pelajar</title>

    <style>
        body {
            font-family: Arial;
            background: #eef2f7;
            padding: 30px;
        }

        .container {
            background: white;
            width: 400px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
        }

        h2 {
            text-align: center;
            color: #2563eb;
        }

        p {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Biodata Pelajar</h2>

    <p>Nama: <?php echo htmlspecialchars($_SESSION['nama']); ?></p>

    <p>No. Matrik: <?php echo htmlspecialchars($_SESSION['matrik']); ?></p>

    <p>Umur: <?php echo htmlspecialchars($_SESSION['umur']); ?></p>

    <p>Jantina: <?php echo htmlspecialchars($_SESSION['jantina']); ?></p>

    <p>Kursus: <?php echo htmlspecialchars($_SESSION['kursus']); ?></p>

    <a href="index.php">Kembali ke Borang</a>

</div>

</body>
</html>