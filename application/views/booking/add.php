<!DOCTYPE html>
<html>
<head>
    <title>Booking Baru</title>
</head>
<body>
    <h2>Booking Baru</h2>
    <form method="post">
        <label>Tanggal Booking</label><br>
        <input type="date" name="tanggal_booking" required><br>
        <label>Keterangan</label><br>
        <textarea name="keterangan" required></textarea><br><br>
        <button type="submit">Simpan</button>
    </form>
    <p><a href="<?php echo site_url('booking'); ?>">Kembali</a></p>
</body>
</html> 