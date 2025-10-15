<!DOCTYPE html>
<html>
<head>
    <title>Admin - Kelola Booking</title>
</head>
<body>
    <h2>Kelola Booking</h2>
    <a href="<?php echo site_url('auth/logout'); ?>">Logout</a>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php foreach($bookings as $b): ?>
        <tr>
            <td><?php echo $b->id; ?></td>
            <td><?php echo $b->user_id; ?></td>
            <td><?php echo $b->tanggal_booking; ?></td>
            <td><?php echo $b->keterangan; ?></td>
            <td>
                <form method="post" action="<?php echo site_url('admin/update_status/'.$b->id); ?>">
                    <select name="status">
                        <option value="pending" <?php if($b->status=='pending') echo 'selected'; ?>>Pending</option>
                        <option value="approved" <?php if($b->status=='approved') echo 'selected'; ?>>Approved</option>
                        <option value="rejected" <?php if($b->status=='rejected') echo 'selected'; ?>>Rejected</option>
                        <option value="selesai" <?php if($b->status=='selesai') echo 'selected'; ?>>Selesai</option>
                        <option value="cancelled" <?php if($b->status=='cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                    <button type="submit">Ubah</button>
                </form>
            </td>
            <td>
                <a href="<?php echo site_url('admin/delete/'.$b->id); ?>" onclick="return confirm('Hapus booking ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html> 