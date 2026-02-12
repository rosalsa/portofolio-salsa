<?php
session_start();
include '../includes/db.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = true;
            $_SESSION['user'] = $row['username'];
            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin | ADMIN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050505] text-white h-screen flex items-center justify-center">
    <div class="bg-white/5 p-8 rounded-3xl border border-white/10 w-96 backdrop-blur-xl">
        <h2 class="text-3xl font-bold mb-6 text-center tracking-tighter">ADMIN <span class="text-blue-500">LOGIN</span></h2>
        <?php if(isset($error)) : ?>
            <p class="text-red-500 text-sm mb-4 text-center">Username/Password Salah!</p>
        <?php endif; ?>
        <form action="" method="POST" class="space-y-4">
            <input type="text" name="username" placeholder="Username" class="w-full bg-white/5 border border-white/10 p-3 rounded-xl focus:outline-blue-500" required>
            <input type="password" name="password" placeholder="Password" class="w-full bg-white/5 border border-white/10 p-3 rounded-xl focus:outline-blue-500" required>
            <button type="submit" name="login" class="w-full bg-blue-600 hover:bg-blue-700 py-3 rounded-xl font-bold transition-all">Masuk Dashboard</button>
        </form>
    </div>
</body>
</html>