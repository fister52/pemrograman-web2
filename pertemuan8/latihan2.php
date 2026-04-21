<html>
<head>
<title>Contoh Penggunaan UDF</title>
</head>
<body>

<form method="post">
Masukkan Bilangan Pertama : <br>
<input type="text" name="A"><br>

Masukkan Bilangan Kedua : <br>
<input type="text" name="B"><br><br>

<input type="submit" value="Hitung">
</form>

<?php
if (isset($_POST['A'])) {

    $A = $_POST['A'];
    $B = $_POST['B'];

    function jumlah($A, $B) {
        return $A + $B;
    }

    function kurang($A, $B) {
        return $A - $B;
    }

    function kali($A, $B) {
        return $A * $B;
    }

    function bagi($A, $B) {
        return $A / $B;
    }

    echo "<br>Bilangan Pertama : $A<br>";
    echo "Bilangan Kedua : $B<br><br>";

    printf("Penjumlahan : %d + %d = %d<br>", $A, $B, jumlah($A,$B));
    printf("Pengurangan : %d - %d = %d<br>", $A, $B, kurang($A,$B));
    printf("Perkalian : %d * %d = %d<br>", $A, $B, kali($A,$B));
    printf("Pembagian : %d / %d = %d<br>", $A, $B, bagi($A,$B));
}
?>

</body>
</html>