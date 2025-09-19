<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Expense Tracker - Add Expense</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />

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
  <div id="overlay" class="fixed inset-0 z-40 hidden bg-black opacity-50 transition-opacity md:hidden"
    onclick="toggleSidebar()"></div>

  <div class="flex flex-col md:flex-row min-h-screen">
    <aside id="sidebar"
      class="fixed -left-64 top-0 z-50 flex h-full w-64 flex-col bg-white shadow-lg transition-all duration-300 ease-in-out md:static md:left-0 md:h-auto md:w-64">
      <div class="p-4 md:p-6 flex-shrink-0">
        <h1 class="text-lg md:text-xl font-bold text-gray-800">
          ExpenseTracker
        </h1>
      </div>
      <nav class="flex flex-col flex-1 px-2 md:px-4 py-2 gap-2 overflow-y-auto">
        <a class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-gray-700 hover:bg-gray-100 rounded-md whitespace-nowrap"
          href="dashboard.php">
          <span class="material-symbols-outlined">dashboard</span>
          <span class="text-sm font-medium">Dashboard</span>
        </a>
        <a class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-white bg-blue-500 rounded-md whitespace-nowrap"
          href="expense.php">
          <span class="material-symbols-outlined">receipt_long</span>
          <span class="text-sm font-medium">Expenses</span>
        </a>
        <a class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-gray-700 hover:bg-gray-100 rounded-md whitespace-nowrap"
          href="report.php">
          <span class="material-symbols-outlined">bar_chart</span>
          <span class="text-sm font-medium">Reports</span>
        </a>
        <a class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-gray-700 hover:bg-gray-100 rounded-md whitespace-nowrap"
          href="#">
          <span class="material-symbols-outlined">settings</span>
          <span class="text-sm font-medium">Settings</span>
        </a>
        <a class="flex items-center gap-2 md:gap-3 px-3 py-2 md:px-4 md:py-3 text-gray-700 hover:bg-gray-100 rounded-md whitespace-nowrap"
          href="#">
          <span class="material-symbols-outlined">help_outline</span>
          <span class="text-sm font-medium">Help</span>
        </a>
      </nav>
      <div class="px-4 py-4 border-t">
        <a class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-md" href="index.php">
          <span class="material-symbols-outlined">logout</span>
          <span class="text-sm font-medium">Logout</span>
        </a>
      </div>
    </aside>

    <main class="flex-1 p-4 md:p-8 bg-gray-100">
      <div class="flex items-center md:hidden mb-4">
        <button onclick="toggleSidebar()" class="p-2 text-gray-600 hover:bg-gray-200 rounded-md">
          <span class="material-symbols-outlined">menu</span>
        </button>
      </div>

      <div class="w-full max-w-2xl mx-auto bg-white p-6 md:p-8 rounded-xl shadow-md">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6 md:mb-8">
          Add New Expense
        </h2>
        <form class="space-y-5 md:space-y-6" action="add_expense.php" method="POST" id="expenseForm"
          onsubmit="return validateForm()">
          <!-- Amount -->
          <div>
            <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
            <div class="relative">
              <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">₹</span>
              <input id="amount" name="amount" type="number" placeholder="0.00" min="0.01" step="0.01" required
                class="form-input w-full pl-7 pr-4 py-3 rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500" />
            </div>
          </div>

          <!-- Category -->
          <div>
            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
            <select id="category" name="category" required
              class="w-full px-4 py-3 rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 appearance-none">
              <option disabled selected value="">Select a category</option>
              <option>Food</option>
              <option>Transport</option>
              <option>Hotel</option>
              <option>Shopping</option>
              <option>Entertainment</option>
              <option>Other</option>
            </select>
          </div>

          <!-- Notes -->
          <div>
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
            <textarea id="notes" name="notes" rows="4" placeholder="e.g. Lunch with client" required
              class="form-textarea w-full px-4 py-3 rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500"></textarea>
          </div>

          <!-- Date -->
          <div>
            <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Date</label>
            <input id="date" type="date" name="date" required
              class="form-input w-full px-4 py-3 rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-gray-500" />
          </div>

          <div class="flex justify-end pt-2 md:pt-4">
            <button type="submit"
              class="flex items-center justify-center min-w-[120px] rounded-md h-12 px-6 bg-blue-500 text-white text-sm font-bold hover:bg-blue-600 transition-colors">
              <span class="material-symbols-outlined mr-2">add</span>
              Add Expense
            </button>
          </div>
        </form>

        <script>
          // Set today's date as default
          const today = new Date().toISOString().split("T")[0];
          document.getElementById("date").value = today;

          function validateForm() {
            const amount = document.getElementById('amount').value;
            const category = document.getElementById('category').value;
            const notes = document.getElementById('notes').value.trim();
            const date = document.getElementById('date').value;

            if (!amount || amount <= 0) {
              alert("Please enter a valid amount greater than 0.");
              return false;
            }
            if (!category) {
              alert("Please select a category.");
              return false;
            }
            if (!notes) {
              alert("Please enter notes.");
              return false;
            }
            if (!date) {
              alert("Please select a date.");
              return false;
            }
            return true; // form is valid
          }
        </script>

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