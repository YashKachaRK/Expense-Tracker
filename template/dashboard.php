

<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Database connection
include "db.php";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Fetch all expenses for this user
$result = $conn->query("SELECT * FROM expenses WHERE user_id=$user_id ORDER BY expense_date DESC");

// Initialize stats
$total = $thisMonth = $thisWeek = 0;
$today = date('Y-m-d');
$thisMonthStart = date('Y-m-01');
$thisWeekStart = date('Y-m-d', strtotime('monday this week'));
$expenses = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $expenses[] = $row;
        $total += $row['amount'];
        if ($row['expense_date'] >= $thisMonthStart) $thisMonth += $row['amount'];
        if ($row['expense_date'] >= $thisWeekStart) $thisWeek += $row['amount'];
    }
}

// Get last 5 transactions
$recentTransactions = array_slice($expenses, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Expense Tracker - Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap"
    />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"
    />

    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>

    <style>
      :root {
        --primary-color: #13a4ec;
      }
      .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.75rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
      }
      body {
        font-family: "Inter", sans-serif;
      }
    </style>
  </head>

  <body>
    <div
      id="overlay"
      class="fixed inset-0 z-40 hidden bg-black opacity-50 transition-opacity md:hidden"
      onclick="toggleSidebar()"
    ></div>

    <div class="flex flex-col md:flex-row min-h-screen">
      <aside
        id="sidebar"
        class="fixed -left-64 top-0 z-50 flex h-full w-64 flex-col bg-white shadow-lg transition-all duration-300 ease-in-out md:static md:left-0 md:h-auto md:w-64"
      >
        <div class="p-4 md:p-6 flex-shrink-0">
          <h1 class="text-lg md:text-xl font-bold text-gray-800">
            ExpenseTracker
          </h1>
        </div>
        <nav
          class="flex flex-col flex-1 px-2 md:px-4 py-2 gap-2 overflow-y-auto"
        >
          <a
            class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-white bg-blue-500 rounded-md whitespace-nowrap"
            href="dashboard.php"
          >
            <span class="material-symbols-outlined">dashboard</span>
            <span class="text-sm font-medium md:inline">Dashboard</span>
          </a>
          <a
            class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-gray-700 hover:bg-gray-100 rounded-md whitespace-nowrap"
            href="expense.php"
          >
            <span class="material-symbols-outlined">receipt_long</span>
            <span class="text-sm font-medium md:inline">Expenses</span>
          </a>
          <a
            class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-gray-700 hover:bg-gray-100 rounded-md whitespace-nowrap"
            href="report.php"
          >
            <span class="material-symbols-outlined">bar_chart</span>
            <span class="text-sm font-medium md:inline">Reports</span>
          </a>
          <a
            class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-gray-700 hover:bg-gray-100 rounded-md whitespace-nowrap"
            href="#"
          >
            <span class="material-symbols-outlined">settings</span>
            <span class="text-sm font-medium md:inline">Settings</span>
          </a>
          <a
            class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-gray-700 hover:bg-gray-100 rounded-md whitespace-nowrap"
            href="#"
          >
            <span class="material-symbols-outlined">help_outline</span>
            <span class="text-sm font-medium md:inline">Help</span>
          </a>
        </nav>
        <div class="px-4 py-4 border-t">
          <a
            class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-md"
            href="logout.php"
          >
            <span class="material-symbols-outlined">logout</span>
            <span class="text-sm font-medium">Logout</span>
          </a>
        </div>
      </aside>

    <main class="flex-1 p-4 md:p-8 bg-gradient-to-br from-gray-50 to-gray-100">
  <div class="flex items-center md:hidden mb-4">
    <button onclick="toggleSidebar()" class="p-2 text-gray-600 hover:bg-gray-200 rounded-md">
      <span class="material-symbols-outlined">menu</span>
    </button>
  </div>

  <div class="max-w-7xl mx-auto">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6 md:mb-8">Dashboard</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
      <div class="bg-white p-6 rounded-xl shadow-lg transition-transform transform hover:scale-105">
        <div class="flex items-center justify-between">
          <p class="text-sm text-gray-500 font-medium">Total Spent</p>
          <span class="material-symbols-outlined text-blue-500">attach_money</span>
        </div>
        <h2 class="text-3xl font-bold text-gray-800 mt-2">₹<?=number_format($total,2)?></h2>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-lg transition-transform transform hover:scale-105">
        <div class="flex items-center justify-between">
          <p class="text-sm text-gray-500 font-medium">This Month</p>
          <span class="material-symbols-outlined text-green-500">calendar_month</span>
        </div>
        <h2 class="text-3xl font-bold text-gray-800 mt-2">₹<?=number_format($thisMonth,2)?></h2>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-lg transition-transform transform hover:scale-105">
        <div class="flex items-center justify-between">
          <p class="text-sm text-gray-500 font-medium">This Week</p>
          <span class="material-symbols-outlined text-yellow-500">today</span>
        </div>
        <h2 class="text-3xl font-bold text-gray-800 mt-2">₹<?=number_format($thisWeek,2)?></h2>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
      <div class="bg-white p-6 rounded-xl shadow-lg">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Spending Trends</h3>
        <div class="h-64 bg-gray-50 rounded-lg flex items-center justify-center text-gray-400">
          Line chart placeholder
        </div>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-lg">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Category Breakdown</h3>
        <div class="h-64 bg-gray-50 rounded-lg flex items-center justify-center text-gray-400">
          Pie chart placeholder
        </div>
      </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-lg">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-bold text-gray-800">Recent Transactions</h3>
        <a href="report.php" class="text-sm font-medium text-blue-500 hover:underline">View All</a>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-gray-600">
          <thead>
            <tr class="border-b">
              <th class="py-2 text-left">Description</th>
              <th class="py-2 text-left">Category</th>
              <th class="py-2 text-left">Date</th>
              <th class="py-2 text-right">Amount</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($recentTransactions as $tx): ?>
            <tr class="border-b last:border-b-0">
              <td class="py-3"><?=htmlspecialchars($tx['notes'])?></td>
              <td class="py-3"><?=htmlspecialchars($tx['category'])?></td>
              <td class="py-3"><?=htmlspecialchars($tx['expense_date'])?></td>
              <td class="py-3 text-right">₹<?=number_format($tx['amount'],2)?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (count($recentTransactions) == 0): ?>
            <tr><td colspan="4" class="py-4 text-center text-gray-400">No transactions yet.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
    </div>

    <script>
      function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        const overlay = document.getElementById("overlay");
        sidebar.classList.toggle("-left-64");
        sidebar.classList.toggle("left-0");
        overlay.classList.toggle("hidden");
      }
    </script>
  </body>
</html>