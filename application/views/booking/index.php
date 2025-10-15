<!DOCTYPE html>
<html>
<head>
    <title>Daftar Booking</title>
</head>
<body>
    <h2>Daftar Booking Saya</h2>
    <a href="<?php echo site_url('booking/add'); ?>">Booking Baru</a> | <a href="<?php echo site_url('auth/logout'); ?>">Logout</a>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php foreach($bookings as $b): ?>
        <tr>
            <td><?php echo $b->id; ?></td>
            <td><?php echo $b->tanggal_booking; ?></td>
            <td><?php echo $b->keterangan; ?></td>
            <td><?php echo $b->status; ?></td>
            <td>
                <?php if($b->status == 'pending'): ?>
                    <a href="<?php echo site_url('booking/cancel/'.$b->id); ?>" onclick="return confirm('Batalkan booking ini?')">Batal</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html> 