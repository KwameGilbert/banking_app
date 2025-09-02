<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();
if (!$user) {
    session_destroy();
    header('Location: index.php');
    exit;
}
// Fetch recent transactions
$tx = $pdo->prepare('SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
$tx->execute([$user_id]);
$transactions = $tx->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UBA Bank of Africa - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-gradient-to-br from-red-700 via-white to-red-200 min-h-screen">
    <div class="max-w-2xl mx-auto mt-10 bg-white rounded-2xl shadow-2xl p-8 border border-red-200">
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-3">
                <div class="bg-gradient-to-tr from-red-700 to-red-500 rounded-full p-2 shadow">
                    <i class="fa-solid fa-user text-xl text-white"></i>
                </div>
                <h2 class="text-xl font-bold text-red-700">Welcome, <?php echo htmlspecialchars($user['name']); ?></h2>
            </div>
            <a href="logout.php" class="text-red-600 hover:text-red-800 flex items-center gap-1"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
        <div class="mb-6 bg-red-50 p-4 rounded-xl border border-red-100">
            <div class="text-red-700 font-semibold flex items-center gap-2 mb-1"><i class="fa-solid fa-credit-card"></i> Account Number:</div>
            <div class="font-mono text-lg mb-3 pl-7"><?php echo $user['account_number']; ?></div>
            <div class="text-red-700 font-semibold flex items-center gap-2 mb-1"><i class="fa-solid fa-wallet"></i> Balance:</div>
            <div class="text-2xl font-bold text-red-700 mb-2 pl-7">GH₵<?php echo number_format($user['balance'], 2); ?></div>
        </div>
        <div class="flex gap-4 mb-8">
            <a href="deposit.php" class="bg-red-700 hover:bg-red-800 text-white px-4 py-2 rounded flex items-center gap-2 transition shadow"><i class="fa-solid fa-money-bill-transfer"></i> Deposit</a>
            <a href="transfer.php" class="bg-red-700 hover:bg-red-800 text-white px-4 py-2 rounded flex items-center gap-2 transition shadow"><i class="fa-solid fa-paper-plane"></i> Transfer</a>
            <a href="transactions.php" class="bg-red-700 hover:bg-red-800 text-white px-4 py-2 rounded flex items-center gap-2 transition shadow"><i class="fa-solid fa-list"></i> Transactions</a>
        </div>
        <h3 class="font-semibold text-red-700 mb-4 flex items-center gap-2"><i class="fa-solid fa-clock-rotate-left"></i> Recent Transactions</h3>
        <div class="overflow-x-auto bg-red-50 p-4 rounded-xl border border-red-100">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-red-200">
                        <th class="px-2 py-2 text-red-700">Type</th>
                        <th class="px-2 py-2 text-red-700">Amount</th>
                        <th class="px-2 py-2 text-red-700">Description</th>
                        <th class="px-2 py-2 text-red-700">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t): ?>
                        <tr class="border-b border-red-100 hover:bg-red-100">
                            <td class="px-2 py-3">
                                <?php if ($t['type'] == 'deposit'): ?>
                                    <span class="text-green-600 flex items-center gap-1"><i class="fa-solid fa-arrow-down"></i> <?php echo ucfirst($t['type']); ?></span>
                                <?php elseif ($t['type'] == 'transfer_in'): ?>
                                    <span class="text-green-600 flex items-center gap-1"><i class="fa-solid fa-arrow-right"></i> Received</span>
                                <?php else: ?>
                                    <span class="text-red-600 flex items-center gap-1"><i class="fa-solid fa-arrow-right"></i> Sent</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-2 py-3">GH₵<?php echo number_format($t['amount'], 2); ?></td>
                            <td class="px-2 py-3"><?php echo htmlspecialchars($t['description']); ?></td>
                            <td class="px-2 py-3"><?php echo date('M j, Y g:i A', strtotime($t['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-red-400"><i class="fa-solid fa-info-circle mr-1"></i> No transactions yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>