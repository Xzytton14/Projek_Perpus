<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
</head>
<body>
    <h2>Login</h2>
    <form method="post" action="proses_login.php">
        <label for="user">Username</label><br>
        <input type="text" id="user" name="username"><br><br>
        <label for="password">Password</label><br>
        <input type="password" id="password" name="password"><br><br>
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>