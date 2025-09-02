<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user_id]);
$transactions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UBS Bank of Africa - Transactions</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-gradient-to-br from-red-700 via-white to-red-200 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl p-8 mt-10 border border-red-200">
        <div class="flex flex-col items-center mb-6">
            <div class="bg-gradient-to-tr from-red-700 to-red-500 rounded-full p-3 mb-2 shadow">
                <i class="fa-solid fa-list text-2xl text-white"></i>
            </div>
            <h2 class="text-2xl font-bold text-red-700">Transaction History</h2>
        </div>
        <div class="overflow-x-auto bg-red-50 p-4 rounded-xl border border-red-100 mb-6">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-red-200">
                        <th class="px-3 py-3 text-red-700">Type</th>
                        <th class="px-3 py-3 text-red-700">Amount</th>
                        <th class="px-3 py-3 text-red-700">Description</th>
                        <th class="px-3 py-3 text-red-700">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t): ?>
                        <tr class="border-b border-red-100 hover:bg-red-100">
                            <td class="px-3 py-3">
                                <?php if ($t['type'] == 'deposit'): ?>
                                    <span class="text-green-600 flex items-center gap-1"><i class="fa-solid fa-arrow-down"></i> <?php echo ucfirst($t['type']); ?></span>
                                <?php elseif ($t['type'] == 'transfer_in'): ?>
                                    <span class="text-green-600 flex items-center gap-1"><i class="fa-solid fa-arrow-right"></i> Received</span>
                                <?php else: ?>
                                    <span class="text-red-600 flex items-center gap-1"><i class="fa-solid fa-arrow-right"></i> Sent</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-3 py-3">GH₵<?php echo number_format($t['amount'], 2); ?></td>
                            <td class="px-3 py-3"><?php echo htmlspecialchars($t['description']); ?></td>
                            <td class="px-3 py-3"><?php echo date('M j, Y g:i A', strtotime($t['created_at'])); ?></td>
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
        <a href="dashboard.php" class="block text-center text-red-600 hover:text-red-800 flex items-center justify-center gap-1"><i class="fa-solid fa-chevron-left"></i> Back to Dashboard</a>
    </div>
</body>

</html>