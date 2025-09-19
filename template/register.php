<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link crossorigin href="https://fonts.gstatic.com/" rel="preconnect" />
    <link
      as="style"
      href="https://fonts.googleapis.com/css2?display=swap&family=Inter:wght@400;500;700;900&family=Noto+Sans:wght@400;500;700;900"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"
      rel="stylesheet"
    />
    <title>Stitch Design</title>
    <link href="data:image/x-icon;base64," rel="icon" type="image/x-icon" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style type="text/tailwindcss">
      :root {
        --primary-color: #13a4ec;
      }
      body {
        background-image: url("back.avif");
        background-size: cover;
        background-position: center;
      }
      .form-checkbox:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
      }
    </style>
  </head>
  <form action="signup.php" method="post">
  <body class="bg-slate-50" style="font-family: Inter, 'Noto Sans', sans-serif">
    <div
      class="relative flex min-h-screen w-full flex-col items-center justify-center bg-black/50 overflow-x-hidden p-4"
    >
      <div class="w-full max-w-sm sm:max-w-md md:max-w-lg space-y-6">
        <div class="text-center">
          <div
            class="flex flex-col sm:flex-row items-center justify-center gap-4 text-white mb-6"
          >
            <svg class="h-12 w-12 text-white" fill="none" viewBox="0 0 48 48">
              <path
                clip-rule="evenodd"
                d="M39.475 21.6262C40.358 21.4363 40.6863 21.5589 40.7581 21.5934C40.7876 21.655 40.8547 21.857 40.8082 22.3336C40.7408 23.0255 40.4502 24.0046 39.8572 25.2301C38.6799 27.6631 36.5085 30.6631 33.5858 33.5858C30.6631 36.5085 27.6632 38.6799 25.2301 39.8572C24.0046 40.4502 23.0255 40.7407 22.3336 40.8082C21.8571 40.8547 21.6551 40.7875 21.5934 40.7581C21.5589 40.6863 21.4363 40.358 21.6262 39.475C21.8562 38.4054 22.4689 36.9657 23.5038 35.2817C24.7575 33.2417 26.5497 30.9744 28.7621 28.762C30.9744 26.5497 33.2417 24.7574 35.2817 23.5037C36.9657 22.4689 38.4054 21.8562 39.475 21.6262ZM4.41189 29.2403L18.7597 43.5881C19.8813 44.7097 21.4027 44.9179 22.7217 44.7893C24.0585 44.659 25.5148 44.1631 26.9723 43.4579C29.9052 42.0387 33.2618 39.5667 36.4142 36.4142C39.5667 33.2618 42.0387 29.9052 43.4579 26.9723C44.1631 25.5148 44.659 24.0585 44.7893 22.7217C44.9179 21.4027 44.7097 19.8813 43.5881 18.7597L29.2403 4.41187C27.8527 3.02428 25.8765 3.02573 24.2861 3.36776C22.6081 3.72863 20.7334 4.58419 18.8396 5.74801C16.4978 7.18716 13.9881 9.18353 11.5858 11.5858C9.18354 13.988 7.18717 16.4978 5.74802 18.8396C4.58421 20.7334 3.72865 22.6081 3.36778 24.2861C3.02574 25.8765 3.02429 27.8527 4.41189 29.2403Z"
                fill="currentColor"
                fill-rule="evenodd"
              ></path>
            </svg>
            <h1
              class="text-white text-4xl font-bold leading-tight tracking-tighter"
            >
              ExpenseTracker
            </h1>
          </div>
          <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
            Create an account
          </h2>
          <p class="mt-2 text-md text-slate-200">
            Start tracking your travel expenses with ease.
          </p>
        </div>

        <div
          class="bg-white/10 backdrop-blur-lg p-6 sm:p-8 rounded-2xl shadow-2xl space-y-6 border border-white/20"
        >
          <form action="/submit-form-endpoint" method="post">
            <div class="space-y-6">
              <div>
                <label
                  class="block text-sm font-medium text-slate-200 pb-2"
                  for="email"
                  >Email</label
                >
                <div class="relative">
                  <span
                    class="material-symbols-outlined absolute inset-y-0 left-0 flex items-center pl-3 text-slate-300"
                    >mail</span
                  >
                  <input
                    class="form-input w-full rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-[var(--primary-color)] border-slate-600 bg-black/30 h-12 sm:h-14 placeholder:text-slate-400 pl-12"
                    id="email"
                    name="email"
                    placeholder="you@example.com"
                    type="email"
                  />
                </div>
              </div>

              <div>
                <label
                  class="block text-sm font-medium text-slate-200 pb-2"
                  for="password"
                  >Password</label
                >
                <div class="relative">
                  <span
                    class="material-symbols-outlined absolute inset-y-0 left-0 flex items-center pl-3 text-slate-300"
                    >lock</span
                  >
                  <input
                    class="form-input w-full rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-[var(--primary-color)] border-slate-600 bg-black/30 h-12 sm:h-14 placeholder:text-slate-400 pl-12 pr-12"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    type="password"
                  />
                  <button
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-300 hover:text-white"
                    onclick="const p=document.getElementById('password'); const i=this.querySelector('span'); if(p.type==='password'){p.type='text';i.textContent='visibility_off'}else{p.type='password';i.textContent='visibility'}"
                    type="button"
                  >
                    <span class="material-symbols-outlined">visibility</span>
                  </button>
                </div>
              </div>

              <div>
                <label
                  class="block text-sm font-medium text-slate-200 pb-2"
                  for="confirm-password"
                  >Confirm Password</label
                >
                <div class="relative">
                  <span
                    class="material-symbols-outlined absolute inset-y-0 left-0 flex items-center pl-3 text-slate-300"
                    >lock</span
                  >
                  <input
                    class="form-input w-full rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-[var(--primary-color)] border-slate-600 bg-black/30 h-12 sm:h-14 placeholder:text-slate-400 pl-12 pr-12"
                    id="confirm-password"
                    name="confirm-password"
                    placeholder="••••••••"
                    type="password"
                  />
                  <button
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-300 hover:text-white"
                    onclick="const p=document.getElementById('confirm-password'); const i=this.querySelector('span'); if(p.type==='password'){p.type='text';i.textContent='visibility_off'}else{p.type='password';i.textContent='visibility'}"
                    type="button"
                  >
                    <span class="material-symbols-outlined">visibility</span>
                  </button>
                </div>
              </div>
            </div>

            <div class="flex items-start gap-2 mt-6">
              <input
                class="form-checkbox h-4 w-4 rounded bg-black/30 border-slate-600 text-[var(--primary-color)] focus:ring-[var(--primary-color)]"
                id="terms"
                name="terms"
                type="checkbox"
              />
              <label class="text-sm text-slate-300" for="terms">
                I agree to the
                <a
                  class="font-medium text-[var(--primary-color)] hover:text-blue-400"
                  href="#"
                  >Terms and Conditions</a
                >
              </label>
            </div>

            <div class="mt-6">
              <button
                class="w-full h-12 sm:h-14 rounded-lg bg-[var(--primary-color)] text-white text-lg font-bold shadow-lg hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-900 focus:ring-[var(--primary-color)] transition-all duration-300 transform hover:scale-105"
                type="submit"
              >
                Sign Up
              </button>
            </div>
          </form>
        </div>

        <p class="text-center text-sm text-slate-200">
          Already have an account?
          <a
            class="font-semibold text-[var(--primary-color)] hover:text-blue-400"
            href="index.php"
            >Log in</a
          >
        </p>
      </div>
    </div>
    </form>
  </body>
</html>