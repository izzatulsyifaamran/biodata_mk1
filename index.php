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
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Borang Biodata Pelajar</h2>

    <form action="proses.php" method="POST">

        Nama Penuh:
        <input type="text" name="nama" required>

        No. Matrik:
        <input type="text" name="matrik" required>

        Umur:
        <input type="number" name="umur" required>

        Jantina:
        <select name="jantina" required>
            <option value="">-- Pilih Jantina --</option>
            <option value="Lelaki">Lelaki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        Kursus:
        <input type="text" name="kursus" required>

        <button type="submit">Hantar</button>

    </form>

</div>

</body>
</html>