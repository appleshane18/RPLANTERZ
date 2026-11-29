<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Change Password | RPLANTERZ</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            agri: {
              50: "#edf8ef",
              100: "#d8efdc",
              500: "#2e7d32",
              600: "#23823b",
              700: "#176b31",
              800: "#0f522b",
              900: "#09391f",
            },
          },
          boxShadow: {
            form: "0 24px 70px rgba(19, 55, 31, 0.18)",
          },
        },
      },
    };
  </script>

  <style>
    body {
      min-width: 320px;
    }

    .password-input:focus {
      border-color: #2e7d32;
      box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.12);
    }
  </style>
</head>

<body class="bg-[#eaf1ec] font-sans text-slate-900">
  @php
    $user = auth()->user();
    $role = strtolower($user?->role ?? request('role', 'cashier'));
    $roleBadge = match ($role) {
      'checker' => 'Checker Account',
      'owner' => 'Owner Account',
      default => 'Cashier Account',
    };
  @endphp

  <main class="relative isolate flex min-h-screen items-center justify-center overflow-hidden px-4 py-10 sm:px-6">
    <img
      src="{{ asset('assets/rplanterz-farm-landscape.png') }}"
      alt="RPLANTERZ agricultural farm"
      class="absolute inset-0 -z-30 h-full w-full object-cover object-center"
    />

    <div class="absolute inset-0 -z-20 bg-gradient-to-b from-white/35 via-white/15 to-[#0b4025]/20"></div>
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_center,rgba(255,255,255,.2),rgba(255,255,255,0)_55%)]"></div>

    <a
      href="{{ url('/') }}"
      class="absolute left-5 top-5 flex items-center gap-3 rounded-xl bg-white/20 px-3 py-2 backdrop-blur-sm sm:left-8 sm:top-7"
    >
      <span class="grid h-11 w-11 place-items-center rounded-full bg-white/70 text-[#147534]">
        <i data-lucide="sprout" class="h-7 w-7"></i>
      </span>
      <span>
        <strong class="block text-lg font-extrabold tracking-[0.05em] text-[#126d30] sm:text-2xl">
          RPLANTERZ
        </strong>
        <small class="mt-0.5 hidden text-xs font-semibold text-[#14672e] sm:block">
          RBS Planterz Agri-Supply
        </small>
      </span>
    </a>

    <section class="mt-20 w-full max-w-[700px] rounded-3xl border border-white/80 bg-white/95 p-6 shadow-form backdrop-blur-md sm:p-10">
      <div class="mx-auto grid h-24 w-24 place-items-center rounded-full bg-agri-50 text-agri-700">
        <i data-lucide="lock-keyhole" class="h-12 w-12"></i>
      </div>

      <div class="mt-5 text-center">
        <span
          id="roleBadge"
          class="inline-flex rounded-full bg-agri-50 px-3 py-1 text-xs font-bold uppercase tracking-wide text-agri-700"
        >
          {{ $roleBadge }}
        </span>

        <h1 class="mt-3 text-2xl font-extrabold text-[#104c2c] sm:text-4xl">
          Password Change Required
        </h1>

        <p class="mx-auto mt-3 max-w-lg text-sm leading-6 text-slate-500 sm:text-lg sm:leading-8">
          For your security, you need to create a new password before continuing to your workspace.
        </p>
      </div>

      <div
        id="requiredAlert"
        class="mt-6 flex items-center gap-3 rounded-xl border border-red-300 bg-red-50 px-4 py-4 text-sm font-semibold text-red-700 sm:text-base"
        role="alert"
      >
        <i data-lucide="triangle-alert" class="h-6 w-6 flex-none"></i>
        <span>You need to change your temporary password before continuing.</span>
      </div>

      @if ($errors->any())
        <div
          class="mt-4 flex items-center gap-3 rounded-xl border border-red-300 bg-red-50 px-4 py-4 text-sm font-semibold text-red-700"
          role="alert"
        >
          <i data-lucide="circle-alert" class="h-5 w-5 flex-none"></i>
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <div
        id="errorAlert"
        class="mt-4 hidden items-center gap-3 rounded-xl border border-red-300 bg-red-50 px-4 py-4 text-sm font-semibold text-red-700"
        role="alert"
      >
        <i data-lucide="circle-alert" class="h-5 w-5 flex-none"></i>
        <span id="errorMessage">Please check your password.</span>
        <button
          id="closeError"
          type="button"
          aria-label="Close error"
          class="ml-auto rounded p-1 hover:bg-red-100"
        >
          <i data-lucide="x" class="h-4 w-4"></i>
        </button>
      </div>

      <form
        id="passwordForm"
        method="POST"
        action="{{ route('password.change.update') }}"
        class="mt-7"
        novalidate
      >
        @csrf

        <div>
          <label for="newPassword" class="mb-2 block text-sm font-bold text-slate-800 sm:text-base">
            New Password
          </label>

          <div class="relative">
            <i
              data-lucide="lock-keyhole"
              class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"
            ></i>

            <input
              id="newPassword"
              name="password"
              type="password"
              autocomplete="new-password"
              placeholder="Enter your new password"
              class="password-input h-14 w-full rounded-xl border border-slate-300 bg-white pl-12 pr-14 text-sm outline-none transition placeholder:text-slate-400 sm:text-base"
              required
            />

            <button
              id="toggleNewPassword"
              type="button"
              aria-label="Show new password"
              class="absolute right-4 top-1/2 -translate-y-1/2 rounded p-1 text-slate-500 transition hover:bg-slate-100 hover:text-slate-900"
            >
              <i data-lucide="eye" class="h-5 w-5"></i>
            </button>
          </div>
        </div>

        <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
          <p class="text-xs font-bold text-slate-700 sm:text-sm">
            Your password must contain:
          </p>

          <div class="mt-3 grid gap-2 sm:grid-cols-2">
            <p id="lengthRule" class="flex items-center gap-2 text-xs text-slate-500">
              <span class="rule-icon grid h-5 w-5 place-items-center rounded-full bg-slate-200 text-slate-500">
                <i data-lucide="x" class="h-3 w-3"></i>
              </span>
              At least 8 characters
            </p>

            <p id="uppercaseRule" class="flex items-center gap-2 text-xs text-slate-500">
              <span class="rule-icon grid h-5 w-5 place-items-center rounded-full bg-slate-200 text-slate-500">
                <i data-lucide="x" class="h-3 w-3"></i>
              </span>
              One uppercase letter
            </p>

            <p id="lowercaseRule" class="flex items-center gap-2 text-xs text-slate-500">
              <span class="rule-icon grid h-5 w-5 place-items-center rounded-full bg-slate-200 text-slate-500">
                <i data-lucide="x" class="h-3 w-3"></i>
              </span>
              One lowercase letter
            </p>

            <p id="numberRule" class="flex items-center gap-2 text-xs text-slate-500">
              <span class="rule-icon grid h-5 w-5 place-items-center rounded-full bg-slate-200 text-slate-500">
                <i data-lucide="x" class="h-3 w-3"></i>
              </span>
              One number
            </p>

            <p id="specialRule" class="flex items-center gap-2 text-xs text-slate-500 sm:col-span-2">
              <span class="rule-icon grid h-5 w-5 place-items-center rounded-full bg-slate-200 text-slate-500">
                <i data-lucide="x" class="h-3 w-3"></i>
              </span>
              One special character, such as ! @ # $ %
            </p>
          </div>
        </div>

        <div class="mt-5">
          <label for="confirmPassword" class="mb-2 block text-sm font-bold text-slate-800 sm:text-base">
            Confirm New Password
          </label>

          <div class="relative">
            <i
              data-lucide="lock-keyhole"
              class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"
            ></i>

            <input
              id="confirmPassword"
              name="password_confirmation"
              type="password"
              autocomplete="new-password"
              placeholder="Re-enter your new password"
              class="password-input h-14 w-full rounded-xl border border-slate-300 bg-white pl-12 pr-14 text-sm outline-none transition placeholder:text-slate-400 sm:text-base"
              required
            />

            <button
              id="toggleConfirmPassword"
              type="button"
              aria-label="Show confirmation password"
              class="absolute right-4 top-1/2 -translate-y-1/2 rounded p-1 text-slate-500 transition hover:bg-slate-100 hover:text-slate-900"
            >
              <i data-lucide="eye" class="h-5 w-5"></i>
            </button>
          </div>

          <p id="passwordMatchMessage" class="mt-2 hidden items-center gap-2 text-xs font-semibold"></p>
        </div>

        <button
          id="updatePasswordButton"
          type="submit"
          class="mt-7 flex h-14 w-full items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-[#168039] to-[#08752e] text-sm font-bold text-white shadow-lg transition hover:-translate-y-0.5 hover:shadow-xl disabled:cursor-not-allowed disabled:opacity-60 sm:text-base"
        >
          <i data-lucide="refresh-cw" class="h-5 w-5"></i>
          <span id="buttonText">Update Password</span>
        </button>
      </form>

      <div class="mt-6 flex items-start gap-3 rounded-xl bg-agri-50 p-4">
        <span class="grid h-9 w-9 flex-none place-items-center rounded-full bg-white text-agri-700">
          <i data-lucide="shield-check" class="h-5 w-5"></i>
        </span>
        <div>
          <strong class="block text-sm text-agri-800">Keep your account secure</strong>
          <p class="mt-1 text-xs leading-5 text-slate-500">
            Do not share your password with anyone. RPLANTERZ staff will never ask for your password.
          </p>
        </div>
      </div>
    </section>
  </main>

  <script>
    lucide.createIcons();

    const passwordForm = document.getElementById("passwordForm");
    const newPasswordInput = document.getElementById("newPassword");
    const confirmPasswordInput = document.getElementById("confirmPassword");
    const errorAlert = document.getElementById("errorAlert");
    const errorMessage = document.getElementById("errorMessage");
    const closeError = document.getElementById("closeError");
    const updateButton = document.getElementById("updatePasswordButton");
    const buttonText = document.getElementById("buttonText");
    const passwordMatchMessage = document.getElementById("passwordMatchMessage");

    const passwordRules = {
      lengthRule: (password) => password.length >= 8,
      uppercaseRule: (password) => /[A-Z]/.test(password),
      lowercaseRule: (password) => /[a-z]/.test(password),
      numberRule: (password) => /[0-9]/.test(password),
      specialRule: (password) => /[^A-Za-z0-9]/.test(password),
    };

    function showError(message) {
      errorMessage.textContent = message;
      errorAlert.classList.remove("hidden");
      errorAlert.classList.add("flex");
    }

    function hideError() {
      errorAlert.classList.add("hidden");
      errorAlert.classList.remove("flex");
    }

    closeError.addEventListener("click", hideError);

    function updateRuleElement(ruleId, passed) {
      const ruleElement = document.getElementById(ruleId);
      const iconContainer = ruleElement.querySelector(".rule-icon");

      if (passed) {
        ruleElement.classList.remove("text-slate-500");
        ruleElement.classList.add("text-green-700");
        iconContainer.classList.remove("bg-slate-200", "text-slate-500");
        iconContainer.classList.add("bg-green-100", "text-green-700");
        iconContainer.innerHTML = '<i data-lucide="check" class="h-3 w-3"></i>';
      } else {
        ruleElement.classList.remove("text-green-700");
        ruleElement.classList.add("text-slate-500");
        iconContainer.classList.remove("bg-green-100", "text-green-700");
        iconContainer.classList.add("bg-slate-200", "text-slate-500");
        iconContainer.innerHTML = '<i data-lucide="x" class="h-3 w-3"></i>';
      }
    }

    function validatePasswordRules(password) {
      const ruleResults = {};
      Object.entries(passwordRules).forEach(([ruleId, validationFunction]) => {
        const passed = validationFunction(password);
        ruleResults[ruleId] = passed;
        updateRuleElement(ruleId, passed);
      });
      lucide.createIcons();
      return Object.values(ruleResults).every(Boolean);
    }

    function checkPasswordMatch() {
      const password = newPasswordInput.value;
      const confirmation = confirmPasswordInput.value;

      if (!confirmation) {
        passwordMatchMessage.classList.add("hidden");
        passwordMatchMessage.classList.remove("flex");
        return false;
      }

      passwordMatchMessage.classList.remove("hidden", "text-red-600", "text-green-700");
      passwordMatchMessage.classList.add("flex");

      if (password === confirmation) {
        passwordMatchMessage.classList.add("text-green-700");
        passwordMatchMessage.innerHTML = `
          <i data-lucide="circle-check" class="h-4 w-4"></i>
          Passwords match
        `;
        lucide.createIcons();
        return true;
      }

      passwordMatchMessage.classList.add("text-red-600");
      passwordMatchMessage.innerHTML = `
        <i data-lucide="circle-x" class="h-4 w-4"></i>
        Passwords do not match
      `;
      lucide.createIcons();
      return false;
    }

    newPasswordInput.addEventListener("input", () => {
      validatePasswordRules(newPasswordInput.value);
      if (confirmPasswordInput.value) {
        checkPasswordMatch();
      }
    });

    confirmPasswordInput.addEventListener("input", checkPasswordMatch);

    function setupPasswordToggle(buttonId, inputId) {
      const button = document.getElementById(buttonId);
      const input = document.getElementById(inputId);

      button.addEventListener("click", () => {
        const passwordIsHidden = input.type === "password";
        input.type = passwordIsHidden ? "text" : "password";
        button.innerHTML = passwordIsHidden
          ? '<i data-lucide="eye-off" class="h-5 w-5"></i>'
          : '<i data-lucide="eye" class="h-5 w-5"></i>';
        button.setAttribute("aria-label", passwordIsHidden ? "Hide password" : "Show password");
        lucide.createIcons();
      });
    }

    setupPasswordToggle("toggleNewPassword", "newPassword");
    setupPasswordToggle("toggleConfirmPassword", "confirmPassword");

    passwordForm.addEventListener("submit", (event) => {
      hideError();

      const newPassword = newPasswordInput.value;
      const confirmPassword = confirmPasswordInput.value;

      if (!newPassword || !confirmPassword) {
        event.preventDefault();
        showError("Please complete both password fields.");
        return;
      }

      if (!validatePasswordRules(newPassword)) {
        event.preventDefault();
        showError("Your password does not meet all security requirements.");
        return;
      }

      if (newPassword !== confirmPassword) {
        event.preventDefault();
        showError("The passwords do not match. Please try again.");
        return;
      }

      updateButton.disabled = true;
      buttonText.textContent = "Updating password...";
    });
  </script>
</body>
</html>
