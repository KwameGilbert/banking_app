<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to_account = trim($_POST['to_account']);
    $amount = floatval($_POST['amount']);
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare('SELECT * FROM users WHERE account_number = ?');
    $stmt->execute([$to_account]);
    $to_user = $stmt->fetch();
    $from_stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $from_stmt->execute([$user_id]);
    $from_user = $from_stmt->fetch();
    if (!$to_user) {
        $error = 'Recipient account not found.';
    } elseif ($to_user['id'] == $user_id) {
        $error = 'Cannot transfer to your own account.';
    } elseif ($amount <= 0 || $amount > $from_user['balance']) {
        $error = 'Invalid amount or insufficient funds.';
    } else {
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE users SET balance = balance - ? WHERE id = ?')->execute([$amount, $user_id]);
        $pdo->prepare('UPDATE users SET balance = balance + ? WHERE id = ?')->execute([$amount, $to_user['id']]);
        $pdo->prepare('INSERT INTO transactions (user_id, type, amount, description) VALUES (?, ?, ?, ?)')->execute([$user_id, 'transfer_out', $amount, 'Transfer to ' . $to_user['account_number']]);
        $pdo->prepare('INSERT INTO transactions (user_id, type, amount, description) VALUES (?, ?, ?, ?)')->execute([$to_user['id'], 'transfer_in', $amount, 'Transfer from ' . $from_user['account_number']]);
        $pdo->commit();
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UBS Bank of Africa - Transfer</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-gradient-to-br from-red-700 via-white to-red-200 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 mt-10 border border-red-200">
        <div class="flex flex-col items-center mb-6">
            <div class="bg-gradient-to-tr from-red-700 to-red-500 rounded-full p-3 mb-2 shadow">
                <i class="fa-solid fa-paper-plane text-2xl text-white"></i>
            </div>
            <h2 class="text-2xl font-bold text-red-700">Transfer Funds</h2>
        </div>
        <?php if (isset($error)): ?>
            <div class="mb-4 text-red-600 text-center flex items-center justify-center gap-2"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post" class="space-y-4">
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-red-400"><i class="fa-solid fa-user"></i></span>
                <input type="text" name="to_account" placeholder="Recipient Account Number" required class="w-full pl-10 px-3 py-2 border rounded focus:ring-2 focus:ring-red-200">
            </div>
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-red-400"><i class="fa-solid fa-naira-sign"></i></span>
                <input type="number" name="amount" min="1" step="0.01" placeholder="Amount" required class="w-full pl-10 px-3 py-2 border rounded focus:ring-2 focus:ring-red-200">
            </div>
            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 transition text-white py-2 rounded shadow flex items-center justify-center gap-2"><i class="fa-solid fa-paper-plane"></i> Transfer</button>
        </form>
        <a href="dashboard.php" class="block mt-4 text-center text-red-600 hover:text-red-800 flex items-center justify-center gap-1"><i class="fa-solid fa-chevron-left"></i> Back to Dashboard</a>
    </div>
</body>

</html>