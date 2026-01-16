<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | My Daily Journal</title>

<style>
body {
    margin: 0;
    height: 100vh;
    background: #f3eaea;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial, sans-serif;
}

.login-card {
    width: 360px;
    background: #eef3f3;
    border-radius: 18px;
    padding: 35px 30px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.2);
}

.login-card h2 {
    text-align: center;
    margin-bottom: 5px;
    font-weight: bold;
}

.login-card p {
    text-align: center;
    margin-bottom: 30px;
    color: #555;
}

.login-card input {
    width: 100%;
    padding: 14px;
    margin-bottom: 18px;
    border: none;
    border-radius: 10px;
    background: #fff;
    outline: none;
    font-size: 14px;
}

.login-card button {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 25px;
    background: #e53935;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.login-card button:hover {
    background: #c62828;
}
</style>
</head>

<body>

<div class="login-card">
    <h2>My Daily Journal</h2>
    <p>Login Admin</p>

<form action="dashboard.php" method="POST">
    <input type="text" name="username" required>
    <input type="password" name="password" required>
    <button type="submit">Login Admin</button>
</form>

</div>
</body>
</html>