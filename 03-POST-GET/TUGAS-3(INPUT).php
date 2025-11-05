<html>
    <head>
        <title>Form Pendaftaran Mahasiswa Baru</title>
    </head>
    <body>
        <h1>Form Pendaftaran Mahasiswa Baru Universitas Muhammadiyah Kalimantan Timur</h1>
        <form action="TUGAS-3(PROSES).php" method="post">
            <table>
                <tr><td>Nama Lengkap</td><td>:</td><td><input type="text" name="nama"></td></tr>
                <tr><td>Tempat Lahir</td><td>:</td><td><input type="text" name="tempat"></td></tr>
                <tr><td>Tanggal Lahir</td><td>:</td><td>
                    <select name="tanggal">
                        <?php
                        for($i=1; $i<=31; $i++){
                            echo "<option value='$i'>$i</option>";
                        }
                        ?>
                    </select>
                    <select name="bulan">
                        <?php
                        for($i=1; $i<=12; $i++){
                            echo "<option value='$i'>$i</option>";
                        }
                        ?>
                    </select>
                    <select name="tahun">
                        <?php
                        for($i=1990; $i<=2010; $i++){
                            echo "<option value='$i'>$i</option>";
                        }
                        ?>
                    </select>
                </td></tr>
                <tr><td>Alamat Rumah</td><td>:</td><td><textarea name="alamat" rows="4" cols="30"></textarea></td></tr>
                <tr><td>Jenis Kelamin</td><td>:</td><td>
                    <input type="radio" name="kelamin" value="Pria"> Pria
                    <input type="radio" name="kelamin" value="Wanita"> Wanita
                </td></tr>
                <tr><td>Asal Sekolah</td><td>:</td><td><input type="text" name="sekolah"></td></tr>
                <tr><td>Nilai UAN</td><td>:</td><td><input type="text" name="nilai"></td></tr>
            </table>
            <input type="submit" name="submit" value="Submit"> <input type="reset" name="reset" value="Reset">
        </form>
    </body>
</html>