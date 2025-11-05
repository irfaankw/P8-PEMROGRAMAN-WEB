<html>
<head>
    <title>Hasil Pecahan Uang</title>
</head>
<body>
    <h1>Hasil Pecahan Uang</h1>

    <?php
    // Ambil data dari form
    $jumlahUang = $_POST['jumlahUang'];
    $sisa = $jumlahUang;

    // 1. Pecahan Rp 100.000
    $a = (int)($sisa / 100000);
    $sisa = $sisa % 100000;

    // 2. Pecahan Rp 50.000
    $b = (int)($sisa / 50000);
    $sisa = $sisa % 50000;

    // 3. Pecahan Rp 20.000
    $c = (int)($sisa / 20000);
    $sisa = $sisa % 20000;

    // 4. Pecahan Rp 5.000
    $d = (int)($sisa / 5000);
    $sisa = $sisa % 5000;

    // 5. Pecahan Rp 100
    $e = (int)($sisa / 100);
    $sisa = $sisa % 100;

    // 6. Pecahan Rp 50
    $f = (int)($sisa / 50);
    $sisa = $sisa % 50;

    // Tampilkan hasil
    echo "<h3>Total uang yang akan diambil: Rp. " . $jumlahUang . "</h3>";
    echo "Jumlah pecahan:<br>";
    echo "Rp. 100.000 : $a lembar<br>";
    echo "Rp. 50.000 : $b lembar<br>";
    echo "Rp. 20.000 : $c lembar<br>";
    echo "Rp. 5.000 : $d lembar<br>";
    echo "Rp. 100 : $e keping<br>";
    echo "Rp. 50 : $f keping<br>";

    // Validasi jika ada sisa uang di bawah Rp 50 yang tidak terpecah
    if ($sisa > 0) {
        echo "<br/> **Catatan: Terdapat sisa uang sebesar Rp$sisa,- yang tidak dapat dipecah dengan pecahan yang tersedia.**";
    }
    ?>
</body>
</html>
