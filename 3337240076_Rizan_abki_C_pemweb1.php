<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Biodata Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f9f9f9;
        }
        h2 {
            color: #333;
            border-left: 5px solid #4CAF50;
            padding-left: 10px;
        }
        form {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
            width: 420px;
        }
        label {
            font-weight: bold;
        }
        input[type=text], select, textarea {
            width: 95%;
            padding: 8px;
            margin: 6px 0 12px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type=submit] {
            background-color: #4CAF50;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type=submit]:hover {
            background-color: #45a049;
        }
        table {
            border-collapse: collapse;
            width: 420px;
            margin-top: 15px;
            background: #fff;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background: #f2f2f2;
        }
        p {
            font-size: 14px;
            background: #eaf7ea;
            padding: 8px;
            border-left: 4px solid #4CAF50;
            width: fit-content;
        }
    </style>
</head>
<body>

    <h2>Form Biodata Mahasiswa</h2>
    <form method="POST" action="">
        <label>Nama Lengkap:</label><br>
        <input type="text" name="nama"><br>

        <label>NIM:</label><br>
        <input type="text" name="nim"><br>

        <label>Program Studi:</label><br>
        <select name="prodi">
            <option value="Informatika">Informatika</option>
            <option value="Sistem Informasi">Sistem Informasi</option>
            <option value="Teknik Elektro">Teknik Elektro</option>
        </select><br>

        <label>Jenis Kelamin:</label><br>
        <input type="radio" name="gender" value="Laki-laki"> Laki-laki
        <input type="radio" name="gender" value="Perempuan"> Perempuan<br><br>

        <label>Hobi:</label><br>
        <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
        <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga
        <input type="checkbox" name="hobi[]" value="Musik"> Musik
        <input type="checkbox" name="hobi[]" value="Traveling"> Traveling<br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat" rows="3" cols="30"></textarea><br>

        <input type="submit" name="submit_biodata" value="Kirim Biodata">
    </form>

    <?php
    if (isset($_POST['submit_biodata'])) {
        $nama = $_POST['nama'];
        $nim = $_POST['nim'];
        $prodi = $_POST['prodi'];
        $gender = $_POST['gender'];
        $hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "-";
        $alamat = $_POST['alamat'];

        echo "<h3>Data Biodata:</h3>";
        echo "<table>
                <tr><th>Nama</th><td>$nama</td></tr>
                <tr><th>NIM</th><td>$nim</td></tr>
                <tr><th>Program Studi</th><td>$prodi</td></tr>
                <tr><th>Jenis Kelamin</th><td>$gender</td></tr>
                <tr><th>Hobi</th><td>$hobi</td></tr>
                <tr><th>Alamat</th><td>$alamat</td></tr>
              </table>";
    }
    ?>

    <h2>Form Pencarian</h2>
    <form method="GET" action="">
        <label>Kata Kunci:</label><br>
        <input type="text" name="keyword">
        <input type="submit" name="cari" value="Cari">
    </form>

    <?php
    if (isset($_GET['cari'])) {
        $keyword = $_GET['keyword'];
        echo "<p>Anda mencari data dengan kata kunci: <b>$keyword</b></p>";
    }
    ?>

</body>
</html>
