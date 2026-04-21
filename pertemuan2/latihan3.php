<html>
<head>
<title>Latihan 3 - Perhitungan Sederhana</title>
</head>

<body>
<h2>Perhitungan Nilai Mahasiswa</h2>

<form method="post">
    Nilai Tugas : <input type="text" name="tugas"><br><br>
    Nilai UTS   : <input type="text" name="uts"><br><br>
    Nilai UAS   : <input type="text" name="uas"><br><br>
    <input type="submit" value="Hitung">
</form>

<?php
if (isset($_POST['tugas'])) {
    $tugas = $_POST['tugas'];
    $uts   = $_POST['uts'];
    $uas   = $_POST['uas'];

    // hitung rata-rata
    $rata = ($tugas + $uts + $uas) / 3;

    echo "<h3>Hasil Perhitungan:</h3>";
    echo "Nilai Tugas = $tugas <br>";
    echo "Nilai UTS = $uts <br>";
    echo "Nilai UAS = $uas <br>";
    echo "Rata-rata = $rata <br>";
}
?>

</body>
</html>