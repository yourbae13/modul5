<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tamu Hotel</title>
</head>
<body>
    <h2>Daftar Tamu Hotel</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Tamu</th>
            <th>Nomor Kamar</th>
            <th>Tanggal Check-in</th>
            <th>Tanggal Check-out</th>
            <th>Status Pembayaran</th>
        </tr>

        @foreach ($tamu as $index => $data)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $data->nama_tamu }}</td>
            <td>{{ $data->nomor_kamar }}</td>
            <td>{{ $data->tanggal_checkin }}</td>
            <td>{{ $data->tanggal_checkout }}</td>
            <td>{{ $data->status_pembayaran }}</td>
        </tr>
        @endforeach
    </table>

    <br>
    <a href="/form-tamu">Kembali ke Form</a>
</body>
</html>
