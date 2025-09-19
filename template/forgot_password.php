<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Forgot Password - Travel Expense Tracker</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap"
      rel="stylesheet"
    />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <style type="text/tailwindcss">
      :root {
        --primary-color: #3b82f6;
        --secondary-color: #f3f4f6;
        --accent-color: #10b981;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
      }
      body {
        font-family: "Poppins", sans-serif;
      }
      .form-input {
        background-color: white;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        padding: 1rem;
        color: var(--text-primary);
        transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
      }
      .form-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
      }
      .btn-primary {
        background-color: var(--primary-color);
        color: white;
        font-weight: 600;
        border-radius: 0.5rem;
        padding: 1rem;
        transition: background-color 0.2s ease-in-out,
          transform 0.1s ease-in-out;
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1),
          0 2px 4px -2px rgb(0 0 0 / 0.1);
      }
      .btn-primary:hover {
        background-color: #2563eb;
      }
      .btn-primary:active {
        transform: translateY(1px);
      }
      .background-overlay::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(2px);
        z-index: 1;
      }
    </style>
  </head>
  <body
    class="flex items-center justify-center min-h-screen bg-cover bg-center relative"
    style="
      background-image: url('https://images.unsplash.com/photo-1526772662000-3f88f10405ff?q=80&amp;w=1974&amp;auto=format&amp;fit=crop&amp;ixlib=rb-4.0.3&amp;ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
    "
  >
    <div class="absolute inset-0 bg-black/30"></div>
    <main class="w-full max-w-md mx-auto p-6 md:p-8 relative z-10">
      <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg p-8">
        <div class="text-center mb-8">
          <div class="inline-block bg-blue-100 p-3 rounded-full mb-4">
            <svg
              class="h-8 w-8 text-blue-500"
              fill="none"
              stroke="currentColor"
              stroke-width="1.5"
              viewBox="0 0 24 24"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M12 16.5V9.75m0 0l-3 3m3-3l3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z"
                stroke-linecap="round"
                stroke-linejoin="round"
              ></path>
            </svg>
          </div>
          <h1
            class="text-3xl font-bold text-[var(--text-primary)] tracking-tight"
          >
            Forgot Password?
          </h1>
          <p class="text-md text-[var(--text-secondary)] mt-2">
            No worries, we'll send you reset instructions.
          </p>
        </div>
        <form action="new_password.php" class="space-y-6">
          <div>
            <label
              class="block text-sm font-medium text-gray-700 mb-1"
              for="email"
              >Email</label
            >
            <input
              autocomplete="email"
              class="form-input w-full"
              id="email"
              name="email"
              placeholder="Enter your email"
              required=""
              type="email"
            />
          </div>
          <div>
            <button
              class="btn-primary w-full flex justify-center"
              type="submit"
            >
              Reset Password
            </button>
          </div>
        </form>
        <div class="mt-6 text-center">
          <a
            class="font-medium text-sm text-[var(--primary-color)] hover:text-blue-700 flex items-center justify-center gap-1"
            href="index.php"
          >
            <svg
              class="h-4 w-4"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              viewBox="0 0 24 24"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M15 19l-7-7 7-7"
                stroke-linecap="round"
                stroke-linejoin="round"
              ></path>
            </svg>
            Back to Login
          </a>
        </div>
      </div>
      <p class="text-center text-xs text-white mt-8 font-medium">
        Travel Expense Tracker © 2024
      </p>
    </main>
  </body>
</html>
