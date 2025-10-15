<!DOCTYPE html>
<html>
<head>
    <title>Register Admin</title>
</head>
<body>
    <h2>Register Admin</h2>
    <form method="post">
        <label>Username</label><br>
        <input type="text" name="username" required><br>
        <label>Password</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">Register Admin</button>
    </form>
    <p><a href="<?php echo site_url('auth/login'); ?>">Kembali ke Login</a></p>
</body>
</html> 