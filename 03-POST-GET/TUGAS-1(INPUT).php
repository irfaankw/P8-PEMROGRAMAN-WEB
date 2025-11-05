<html>
<head>
    <title>Menghitung Saldo Akhir</title>
</head>
<body>
    <h1>Menghitung Saldo Akhir Tabungan</h1>
    <form action="TUGAS-1(PROSES).php" method="post">
        <table>
            <tr><td>Saldo Awal (Rp)</td><td>:</td><td><input type="text" name="saldoAwal" required></td></tr>
            <tr><td>Bunga per Bulan (%)</td><td>:</td><td><input type="text" name="bunga" required></td></tr>
            <tr><td>Lama (bulan)</td><td>:</td><td><input type="text" name="bulan" required></td></tr>
        </table>
        <input type="submit" value="Hitung"> <input type="reset" value="Hapus">
    </form>
</body>
</html>
