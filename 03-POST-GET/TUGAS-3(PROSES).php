<html>
    <head>
        <title>Form Pendaftaran Mahasiswa Baru</title>
    </head>
    <body>
        <h1>Form Pendaftaran Mahasiswa Baru Universitas Muhammadiyah Kalimantan Timur</h1>
        <?php
        $nama = $_POST['nama'];
        $tempat = $_POST['tempat'];
        $tanggal = $_POST['tanggal'];
        $bulan = $_POST['bulan'];
        $tahun = $_POST['tahun'];
        $alamat = $_POST['alamat'];
        $kelamin = $_POST['kelamin'];
        $sekolah = $_POST['sekolah'];
        $nilai = $_POST['nilai'];

        echo "Terimakasih <b>$nama</b> sudah mengisi form pendaftaran.<br><br>";
        echo "Nama Lengkap : $nama<br>";
        echo "Tempat Lahir : $tempat<br>";
        echo "Tanggal Lahir : $tanggal-$bulan-$tahun<br>";
        echo "Alamat Rumah : $alamat<br>";
        echo "Jenis Kelamin : $kelamin<br>";
        echo "Asal Sekolah : $sekolah<br>";
        echo "Nilai UAN : $nilai<br>";
        ?>
    </body>
</html>