<?php
session_start();
require 'db.php';

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'register') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $account_number = rand(1000000000, 9999999999);
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, account_number, balance) VALUES (?, ?, ?, ?, 0.00)');
        try {
            $stmt->execute([$name, $email, $password_hash, $account_number]);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            header('Location: dashboard.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Registration failed: Email may already be in use.';
        }
    }
    // Handle login
    if ($_POST['action'] === 'login') {
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banking App - Login/Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-gradient-to-br from-red-700 via-white to-red-200 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 border border-red-200">
        <div class="flex flex-col items-center mb-6">
            <div class="bg-gradient-to-tr from-red-700 to-red-500 rounded-full p-4 mb-2 shadow">
                <i class="fa-solid fa-building-columns text-3xl text-white"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-red-700 tracking-tight">UBA Bank of Africa</h2>
            <p class="text-red-400 text-sm mt-1">Your secure digital bank</p>
        </div>
        <?php if (isset($error)): ?>
            <div class="mb-4 text-red-600 text-center flex items-center justify-center gap-2"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div>
        <?php endif; ?>
        <div id="form-toggle" class="flex justify-center mb-4 gap-2">
            <button onclick="showForm('login')" type="button" class="px-4 py-2 text-sm font-medium text-red-700 border-b-2 border-red-700 focus:outline-none flex items-center gap-2"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
            <button onclick="showForm('register')" type="button" class="px-4 py-2 text-sm font-medium text-gray-600 border-b-2 border-transparent focus:outline-none flex items-center gap-2"><i class="fa-solid fa-user-plus"></i> Register</button>
        </div>
        <form id="login-form" action="" method="post" class="space-y-4">
            <input type="hidden" name="action" value="login">
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-red-400"><i class="fa-solid fa-envelope"></i></span>
                <input type="email" name="email" placeholder="Email" required class="w-full pl-10 px-3 py-2 border rounded focus:ring-2 focus:ring-red-200">
            </div>
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-red-400"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="password" placeholder="Password" required class="w-full pl-10 px-3 py-2 border rounded focus:ring-2 focus:ring-red-200">
            </div>
            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 transition text-white py-2 rounded shadow flex items-center justify-center gap-2"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
        </form>
        <form id="register-form" action="" method="post" class="space-y-4 hidden">
            <input type="hidden" name="action" value="register">
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-red-400"><i class="fa-solid fa-user"></i></span>
                <input type="text" name="name" placeholder="Full Name" required class="w-full pl-10 px-3 py-2 border rounded focus:ring-2 focus:ring-red-200">
            </div>
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-red-400"><i class="fa-solid fa-envelope"></i></span>
                <input type="email" name="email" placeholder="Email" required class="w-full pl-10 px-3 py-2 border rounded focus:ring-2 focus:ring-red-200">
            </div>
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-red-400"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="password" placeholder="Password" required class="w-full pl-10 px-3 py-2 border rounded focus:ring-2 focus:ring-red-200">
            </div>
            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 transition text-white py-2 rounded shadow flex items-center justify-center gap-2"><i class="fa-solid fa-user-plus"></i> Register</button>
        </form>
        <script>
            function showForm(form) {
                document.getElementById('login-form').classList.toggle('hidden', form !== 'login');
                document.getElementById('register-form').classList.toggle('hidden', form !== 'register');
                // Toggle button styles
                const loginBtn = document.querySelector('#form-toggle button:nth-child(1)');
                const regBtn = document.querySelector('#form-toggle button:nth-child(2)');
                if (form === 'login') {
                    loginBtn.classList.add('text-red-700', 'border-red-700');
                    regBtn.classList.remove('text-red-700', 'border-red-700');
                } else {
                    regBtn.classList.add('text-red-700', 'border-red-700');
                    loginBtn.classList.remove('text-red-700', 'border-red-700');
                }
            }
        </script>
    </div>
</body>

</html>