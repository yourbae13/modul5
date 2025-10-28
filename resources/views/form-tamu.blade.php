<!DOCTYPE html>
<html>
<head>
    <title>Form Input Tamu Hotel</title>
</head>
<body>
    <h2>Input Data Tamu Hotel</h2>

    <form action="/simpan" method="POST">
        @csrf
        <label>Nama Tamu:</label><br>
        <input type="text" name="nama_tamu" required><br><br>

        <label>Nomor Kamar:</label><br>
        <input type="text" name="nomor_kamar" required><br><br>

        <label>Tanggal Check-in:</label><br>
        <input type="date" name="tanggal_checkin" required><br><br>

        <label>Tanggal Check-out:</label><br>
        <input type="date" name="tanggal_checkout" required><br><br>

        <label>Status Pembayaran:</label><br>
        <select name="status_pembayaran" required>
            <option value="Lunas">Lunas</option>
            <option value="Belum Lunas">Belum Lunas</option>
        </select><br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>
    <a href="/daftar-tamu">Lihat Daftar Tamu</a>
</body>
</html>
