<?php
include "db.php";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Current logged-in user (replace with actual login session ID)
session_start();
$user_id = $_SESSION['user_id'] ?? 1; // default to 1 if not set

// Handle Delete
if(isset($_GET['delete_id'])){
    $delete_id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM expenses WHERE expense_id=$delete_id AND user_id=$user_id");
    header("Location: report.php"); exit;
}

// Handle Edit Submission
if(isset($_POST['edit_id'])){
    $edit_id = (int)$_POST['edit_id'];
    $notes = $_POST['notes'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $date = $_POST['expense_date'];
    $stmt = $conn->prepare("UPDATE expenses SET notes=?, category=?, amount=?, expense_date=? WHERE expense_id=? AND user_id=?");
    $stmt->bind_param("ssdsii",$notes,$category,$amount,$date,$edit_id,$user_id);
    $stmt->execute();
    header("Location: report.php"); exit;
}

// Fetch expenses for this user
$stmt = $conn->prepare("SELECT * FROM expenses WHERE user_id=? ORDER BY expense_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Stats calculation
$total = $thisMonth = $thisWeek = 0;
$today = date('Y-m-d');
$thisMonthStart = date('Y-m-01');
$thisWeekStart = date('Y-m-d', strtotime('monday this week', strtotime($today)));
$thisWeekEnd = date('Y-m-d', strtotime('sunday this week', strtotime($today)));

$expenses = [];
if($result){
    while($row = $result->fetch_assoc()){
        $expenses[] = $row;
        $amount = $row['amount'];
        $date = $row['expense_date'];

        $total += $amount;

        if($date >= $thisMonthStart && $date <= $today) $thisMonth += $amount;
        if($date >= $thisWeekStart && $date <= $thisWeekEnd) $thisWeek += $amount;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Expense Tracker - Report</title>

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
            class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-gray-700 hover:bg-gray-100 rounded-md whitespace-nowrap"
            href="dashboard.php"
          >
            <span class="material-symbols-outlined">dashboard</span>
            <span class="text-sm font-medium">Dashboard</span>
          </a>
          <a
            class="fflex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-gray-700 hover:bg-gray-100 rounded-md whitespace-nowrap"
            href="expense.php"
          >
            <span class="material-symbols-outlined">receipt_long</span>
            <span class="text-sm font-medium">Expenses</span>
          </a>
          <a
            class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-white bg-blue-500 rounded-md whitespace-nowrap"
            href="report.php"
          >
            <span class="material-symbols-outlined">bar_chart</span>
            <span class="text-sm font-medium">Reports</span>
          </a>
          <a
            class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-gray-700 hover:bg-gray-100 rounded-md whitespace-nowrap"
            href="#"
          >
            <span class="material-symbols-outlined">settings</span>
            <span class="text-sm font-medium">Settings</span>
          </a>
          <a
            class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-gray-700 hover:bg-gray-100 rounded-md whitespace-nowrap"
            href="#"
          >
            <span class="material-symbols-outlined">help_outline</span>
            <span class="text-sm font-medium">Help</span>
          </a>
        </nav>
        <div class="px-4 py-4 border-t">
          <a
            class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-md"
            href="index.php"
          >
            <span class="material-symbols-outlined">logout</span>
            <span class="text-sm font-medium">Logout</span>
          </a>
        </div>
      </aside>

<main class="flex-1 p-4 md:p-8">
  <!-- Mobile topbar -->
<div class="flex items-center justify-between md:hidden mb-6">
  <button
    onclick="toggleSidebar()"
    class="p-2 text-gray-600 hover:bg-gray-200 rounded-md"
  >
    <span class="material-symbols-outlined">menu</span>
  </button>


</div>
<h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6 md:mb-8">Report</h1>
  <!-- Stats Cards -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="rounded-xl border bg-white p-6 shadow-md hover:shadow-lg transition">
      <div class="flex items-center justify-between">
        <h3 class="text-sm font-medium text-slate-500">Total Spent</h3>
        <span class="material-symbols-outlined text-blue-500">account_balance_wallet</span>
      </div>
      <p class="mt-2 text-3xl font-bold text-slate-800">₹<?=number_format($total,2)?></p>
    </div>
    <div class="rounded-xl border bg-white p-6 shadow-md hover:shadow-lg transition">
      <div class="flex items-center justify-between">
        <h3 class="text-sm font-medium text-slate-500">This Month</h3>
        <span class="material-symbols-outlined text-green-500">calendar_month</span>
      </div>
      <p class="mt-2 text-3xl font-bold text-slate-800">₹<?=number_format($thisMonth,2)?></p>
    </div>
    <div class="rounded-xl border bg-white p-6 shadow-md hover:shadow-lg transition">
      <div class="flex items-center justify-between">
        <h3 class="text-sm font-medium text-slate-500">This Week</h3>
        <span class="material-symbols-outlined text-orange-500">today</span>
      </div>
      <p class="mt-2 text-3xl font-bold text-slate-800">₹<?=number_format($thisWeek,2)?></p>
    </div>
  </div>

  <!-- Expenses Table -->
  <div class="overflow-x-auto rounded-xl border bg-white shadow-md">
    <table class="w-full text-left text-sm">
      <thead class="bg-slate-50 text-xs uppercase text-slate-700">
        <tr>
          <th class="px-6 py-3">Description</th>
          <th class="px-6 py-3">Category</th>
          <th class="px-6 py-3">Date</th>
          <th class="px-6 py-3 text-right">Amount</th>
          <th class="px-6 py-3 text-center">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-200">
      <?php foreach($expenses as $exp): ?>
        <tr class="hover:bg-slate-50">
          <td class="px-6 py-4 font-medium text-slate-800"><?=htmlspecialchars($exp['notes'])?></td>
          <td class="px-6 py-4">
            <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800"><?=htmlspecialchars($exp['category'])?></span>
          </td>
          <td class="px-6 py-4"><?=htmlspecialchars($exp['expense_date'])?></td>
          <td class="px-6 py-4 text-right font-semibold">₹<?=number_format($exp['amount'],2)?></td>
          <td class="px-6 py-4 text-center flex justify-center gap-2">
            <button onclick="openEditModal(<?=$exp['expense_id']?>)" class="text-slate-500 hover:text-[var(--primary-color)]" title="Edit">
              <span class="material-symbols-outlined">edit</span>
            </button>
            <a href="?delete_id=<?=$exp['expense_id']?>" onclick="return confirm('Are you sure?');" class="text-slate-500 hover:text-red-500" title="Delete">
              <span class="material-symbols-outlined">delete</span>
            </a>
          </td>
        </tr>

        <!-- Tailwind Modal -->
        <div id="editModal<?=$exp['expense_id']?>" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50 p-4 overflow-auto">
          <div class="bg-white rounded-lg w-full max-w-md mx-auto p-6 relative">
            <h2 class="text-xl font-bold mb-4">Edit Expense</h2>
            <form method="post" class="space-y-3">
              <input type="hidden" name="edit_id" value="<?=$exp['expense_id']?>">
              <div>
                <label class="block mb-1 text-sm font-medium">Description</label>
                <input type="text" name="notes" value="<?=htmlspecialchars($exp['notes'])?>" class="w-full border rounded px-2 py-1">
              </div>
              <div>
                <label class="block mb-1 text-sm font-medium">Category</label>
                <input type="text" name="category" value="<?=htmlspecialchars($exp['category'])?>" class="w-full border rounded px-2 py-1">
              </div>
              <div>
                <label class="block mb-1 text-sm font-medium">Amount</label>
                <input type="number" step="0.01" name="amount" value="<?=$exp['amount']?>" class="w-full border rounded px-2 py-1">
              </div>
              <div>
                <label class="block mb-1 text-sm font-medium">Date</label>
                <input type="date" name="expense_date" value="<?=$exp['expense_date']?>" class="w-full border rounded px-2 py-1">
              </div>
              <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closeEditModal(<?=$exp['expense_id']?>)" class="px-4 py-2 border rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Save</button>
              </div>
            </form>
          </div>
        </div>

      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>

    </div>
  <script>
  function openEditModal(id){ document.getElementById('editModal'+id).classList.remove('hidden'); }
  function closeEditModal(id){ document.getElementById('editModal'+id).classList.add('hidden'); }
  </script>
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




