<html>
<head>
<title>Penggunaan List</title>
</head>
<body>

<?php
$program = array('Bobo','Doraemon','Spiderman');
list($Majalah, $Komik, $Film) = $program;

echo "Jenis Buku & Hiburan :<br>";
echo "Cerpen : $Majalah<br>";
echo "Cerita Bergambar : $Komik<br>";
echo "Bioskop : $Film";
?>

</body>
</html>