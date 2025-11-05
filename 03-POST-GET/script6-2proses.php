<html>
    <head>
        <title>Menghitung Komisi Salesmen</title>
    </head>
    <body>
        <h1>Menghitung Komisi Salesmen</h1>
        <?php
        $nilaiJual = $_POST['penjualan']; // membaca nilai penjualan
        $persenKomisi = $_POST['komisi']; // membaca nilai persentase komisi
        $komisi = $nilaiJual * $persenKomisi / 100;

        echo "<p>Nilai penjualan salesmen: Rp. " . $nilaiJual . "<p>"; // menampilkan nilai penjualan salesmen
        echo "<p>Persentase komisi: " . $persenKomisi . "%<p>"; // menampilkan nilai persentase komisi salesmen
        echo "<p>Komisi yang didapat salesmen adalah Rp. " . $komisi . "<p>"; // menampilkan hasil perhitungan komisi
        ?>
    </body>
</html>