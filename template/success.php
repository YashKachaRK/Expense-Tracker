<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Password Reset Successful - Travel Expense Tracker</title>

    <!-- Google Fonts -->
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&family=Noto+Sans:wght@400;500;700&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"
      rel="stylesheet"
    />

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  </head>
  <body
    class="flex items-center justify-center min-h-screen bg-cover bg-center relative"
    style="
      background-image: url('https://images.unsplash.com/photo-1526772662000-3f88f10405ff?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3');
      font-family: Inter, 'Noto Sans', sans-serif;
    "
  >
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black/30"></div>

    <!-- Main Card -->
    <main class="w-full max-w-md mx-auto p-6 md:p-8 relative z-10">
      <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg p-8">
        <!-- Success Icon -->
        <div
          class="mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-green-100 text-green-500 mx-auto"
        >
          <span class="material-symbols-outlined" style="font-size: 40px">
            check_circle
          </span>
        </div>

        <!-- Heading -->
        <div class="text-center">
          <h1 class="text-3xl font-bold text-slate-900">
            Password Reset Successful
          </h1>
          <p class="mt-2 text-slate-600">
            Your password has been successfully reset.  
            You can now log in with your new password.
          </p>
        </div>

        <!-- Back to Login Button -->
        <div class="mt-8 w-full">
          <a href="index.php">
            <button
              class="w-full rounded-lg bg-[#13a4ec] py-3 text-sm font-bold text-white shadow-lg shadow-[#13a4ec]/30 transition-all duration-300 ease-in-out hover:bg-[#108ac9]"
            >
              Back to Login
            </button>
          </a>
        </div>
      </div>

      <!-- Footer -->
      <p class="text-center text-xs text-white mt-8 font-medium">
        Travel Expense Tracker © 2024
      </p>
    </main>
  </body>
</html>
