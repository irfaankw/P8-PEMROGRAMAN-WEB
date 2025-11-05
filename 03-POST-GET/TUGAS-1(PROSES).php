<html>
    <head>
        <title>Hasil Perhitungan Saldo</title>
    </head>
    <body>
        <h2>Hasil Perhitungan Saldo Akhir</h2>

        <?php
        $saldoAwal = $_POST['saldoAwal'];
        $bunga = $_POST['bunga'];
        $bulan = $_POST['bulan'];

        $saldoAkhir = $saldoAwal + ($saldoAwal * ($bunga / 100) * $bulan);

        echo "Saldo Awal: Rp. $saldoAwal<br>";
        echo "Bunga per Bulan: $bunga %<br>";
        echo "Lama: $bulan bulan<br><br>";
        echo "<b>Saldo Akhir: Rp. $saldoAkhir</b>";
        ?>
    </body>
</html>
