<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reset Password | LearnMore</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/auth/auth-reset-password.css') }}" />
    <!-- Custom Tailwind Config -->
    <script>
      tailwind.config = {
        theme: { extend: { colors: { primary: "#10B981" } } },
      };
    </script>
  </head>

  <body class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
    <main class="w-full max-w-5xl mx-auto">
      <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="flex flex-col lg:flex-row min-h-[600px]">
          <!-- Left Panel -->
          <section
            class="lg:w-2/5 bg-gradient-primary p-8 lg:p-12 flex flex-col justify-center relative text-white"
          >
            <div class="floating-shapes">
              <div class="shape w-16 h-16 bg-white rounded-full"></div>
              <div class="shape w-20 h-20 bg-white rounded-lg"></div>
              <div class="shape w-12 h-12 bg-white rounded-full"></div>
            </div>

            <div class="relative z-10">
              <header class="mb-8">
                <a
                  href="#"
                  class="inline-flex items-center gap-3 mb-6 hover:opacity-90 transition-opacity"
                >
                  <div
                    class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center"
                  >
                    <i class="fas fa-graduation-cap text-xl"></i>
                  </div>
                  <h1 class="text-2xl font-bold">LearnMore</h1>
                </a>
              </header>

              <div id="info-step3">
                <div
                  class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center mb-6"
                >
                  <i class="fas fa-key text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold mb-4">Create New Password</h2>
                <p class="text-lg text-white/90 mb-6 leading-relaxed">
                  Choose a strong password to keep your account secure.
                </p>
                <ul class="space-y-3">
                  <li class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-white/80"></i
                    ><span>At least 8 characters</span>
                  </li>
                  <li class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-white/80"></i
                    ><span>Mix of letters & numbers</span>
                  </li>
                  <li class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-white/80"></i
                    ><span>Special characters</span>
                  </li>
                </ul>
              </div>

              <div id="info-step4" class="hidden">
                <div
                  class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center mb-6"
                >
                  <i class="fas fa-check-circle text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold mb-4">All Set!</h2>
                <p class="text-lg text-white/90 mb-6 leading-relaxed">
                  Your password has been successfully reset. You can now sign in
                  with your new password.
                </p>
                <div class="bg-white/10 rounded-lg p-4 backdrop-blur-sm">
                  <p class="text-sm text-white/80">
                    <i class="fas fa-lightbulb mr-2"></i>
                    Remember to keep your password secure and don't share it
                    with anyone.
                  </p>
                </div>
              </div>
            </div>
          </section>

          <!-- Right Panel -->
          <section
            class="lg:w-3/5 p-8 lg:p-12 flex items-center justify-center relative overflow-hidden"
          >
            <div class="w-full max-w-md relative transition-wrapper">
              <!-- Step 3: Reset Password -->
              <section id="step3" class="step-container step-visible">
                <header class="mb-8">
                  <h2 class="text-3xl font-bold text-gray-900 mb-2">
                    Set New Password
                  </h2>
                  <p class="text-gray-600">
                    Choose a strong password for your account
                  </p>
                </header>

                <form
                  id="resetPasswordForm"
                  class="space-y-6"
                  method="POST"
                  action="{{ route('password.update') }}"
                >
                  @csrf
                  <input
                    type="hidden"
                    name="token"
                    value="{{ $request->route('token') }}"
                  />
                  <div>
                    <label
                      for="newPassword"
                      class="block text-sm font-medium text-gray-700 mb-2"
                      >New Password</label
                    >
                    <div class="relative">
                      <input
                        type="password"
                        id="newPassword"
                        name="password"
                        required
                        class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary"
                        placeholder="Enter new password"
                        autocomplete="new-password"
                        autofocus
                      />
                      <button
                        type="button"
                        onclick="togglePassword('newPassword')"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                      >
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                    <div class="mt-2">
                      <div
                        id="strengthMeter"
                        class="password-strength-meter bg-gray-200"
                      ></div>
                      <p id="strengthText" class="mt-1 text-xs text-gray-500">
                        At least 8 characters with letters and numbers
                      </p>
                    </div>
                  </div>

                  <div>
                    <label
                      for="confirmPassword"
                      class="block text-sm font-medium text-gray-700 mb-2"
                      >Confirm Password</label
                    >
                    <div class="relative">
                      <input
                        type="password"
                        id="confirmPassword"
                        name="password_confirmation"
                        required
                        class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary"
                        placeholder="Confirm new password"
                        autocomplete="new-password"
                        autofocus
                      />
                      <button
                        type="button"
                        onclick="togglePassword('confirmPassword')"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                      >
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                    <p id="matchText" class="mt-2 text-xs text-gray-500"></p>
                  </div>

                  <button
                    type="submit"
                    class="w-full bg-primary text-white py-3 rounded-lg font-medium hover:bg-primary/90 focus:ring-2 focus:ring-primary shadow-lg transition-all duration-200 transform hover:-translate-y-0.5"
                  >
                    Reset Password
                  </button>
                </form>
              </section>

              <!-- Step 4: Success -->
              <section id="step4" class="step-container step-hidden">
                <div class="text-center">
                  <div
                    class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6"
                  >
                    <i class="fas fa-check text-4xl text-green-600"></i>
                  </div>
                  <h2 class="text-3xl font-bold text-gray-900 mb-3">
                    Password Reset Successful!
                  </h2>
                  <p class="text-gray-600 mb-8">
                    Your password has been updated successfully. You can now
                    sign in with your new password.
                  </p>
                  <a
                    href="/login"
                    class="inline-block w-full bg-primary text-white py-3 rounded-lg font-medium hover:bg-primary/90 transition"
                  >
                    Continue to Login
                  </a>
                  <p class="mt-6 text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    For security, you'll need to sign in with your new password
                  </p>
                </div>
              </section>
            </div>
          </section>
        </div>
      </div>
    </main>

    <script>
      const newPass = document.getElementById("newPassword");
      const confirmPass = document.getElementById("confirmPassword");
      const strengthMeter = document.getElementById("strengthMeter");
      const strengthText = document.getElementById("strengthText");
      const matchText = document.getElementById("matchText");

      // Realtime Strength & Match
      newPass.addEventListener("input", () =>
        updatePasswordStrength(newPass.value)
      );
      confirmPass.addEventListener("input", () => checkPasswordMatch());

      function updatePasswordStrength(password) {
        let s = 0,
          label = "",
          color = "";
        if (password.length >= 8) s++;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) s++;
        if (/[0-9]/.test(password)) s++;
        if (/[^a-zA-Z0-9]/.test(password)) s++;

        switch (s) {
          case 0:
          case 1:
            label = "Weak password";
            color = "bg-red-500";
            strengthMeter.style.width = "25%";
            strengthText.className = "mt-1 text-xs text-red-600";
            break;
          case 2:
            label = "Fair password";
            color = "bg-orange-500";
            strengthMeter.style.width = "50%";
            strengthText.className = "mt-1 text-xs text-orange-600";
            break;
          case 3:
            label = "Good password";
            color = "bg-yellow-500";
            strengthMeter.style.width = "75%";
            strengthText.className = "mt-1 text-xs text-yellow-600";
            break;
          case 4:
            label = "Strong password";
            color = "bg-green-500";
            strengthMeter.style.width = "100%";
            strengthText.className = "mt-1 text-xs text-green-600";
            break;
        }
        strengthMeter.className = `password-strength-meter ${color}`;
        strengthText.innerHTML = `<i class="fas fa-shield-alt mr-1"></i>${label}`;
      }

      function checkPasswordMatch() {
        if (!confirmPass.value) return (matchText.textContent = "");
        if (newPass.value === confirmPass.value) {
          matchText.className = "mt-2 text-xs text-green-600";
          matchText.innerHTML =
            '<i class="fas fa-check mr-1"></i>Passwords match';
        } else {
          matchText.className = "mt-2 text-xs text-red-600";
          matchText.innerHTML =
            '<i class="fas fa-times mr-1"></i>Passwords do not match';
        }
      }

      // Handle submit with loading animation
      document
        .getElementById("resetPasswordForm")
        .addEventListener("submit", (e) => {
          e.preventDefault();
          const btn = e.target.querySelector("button[type='submit']");
          const original = btn.innerHTML;
          btn.innerHTML =
            '<i class="fas fa-spinner fa-spin mr-2"></i>Resetting...';
          btn.disabled = true;

          setTimeout(() => {
            btn.innerHTML = original;
            btn.disabled = false;

            document.getElementById("step3").classList.add("step-hidden");
            document.getElementById("step4").classList.remove("step-hidden");
            document.getElementById("info-step3").classList.add("hidden");
            document.getElementById("info-step4").classList.remove("hidden");
          }, 1500);
        });

      function togglePassword(id) {
        const f = document.getElementById(id);
        const icon = f.nextElementSibling.querySelector("i");
        f.type = f.type === "password" ? "text" : "password";
        icon.classList.toggle("fa-eye");
        icon.classList.toggle("fa-eye-slash");
      }
    </script>
    <script>
      const step3 = document.getElementById("step3");
      const step4 = document.getElementById("step4");
      const info3 = document.getElementById("info-step3");
      const info4 = document.getElementById("info-step4");

      document
        .getElementById("resetPasswordForm")
        .addEventListener("submit", async (e) => {
          e.preventDefault();

          const form = e.target;
          const btn = form.querySelector("button[type='submit']");
          const original = btn.innerHTML;

          const newPassword = form.querySelector("#newPassword").value;
          const confirmPassword = form.querySelector("#confirmPassword").value;

          // Basic validation
          if (newPassword !== confirmPassword) {
            alert("Passwords do not match!");
            return;
          }

          // tampilkan loading
          btn.innerHTML =
            '<i class="fas fa-spinner fa-spin mr-2"></i>Resetting...';
          btn.disabled = true;

          // kirim data ke backend Laravel via POST
          try {
            const response = await fetch(form.action, {
              method: form.method,
              headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('input[name="_token"]')
                  .value,
              },
              body: JSON.stringify({
                email: "{{ request()->email }}",
                token: "{{ request()->route('token') }}",
                password: newPassword,
                password_confirmation: confirmPassword,
              }),
            });

            if (response.ok) {
                // Smooth transition out
                step3.classList.add("slide-exit");
                info3.classList.add("hidden");

                setTimeout(() => {
                step3.classList.remove("step-visible");
                step3.classList.add("step-hidden");
                step3.classList.remove("slide-exit");

                // Smooth transition in
                step4.classList.remove("step-hidden");
                void step4.offsetWidth; // trigger reflow
                step4.classList.add("step-visible");
                info4.classList.remove("hidden");

                btn.innerHTML = original;
                btn.disabled = false;
                }, 500);
            } else {
              const err = await response.json();
              alert(err.message || "Something went wrong!");
              btn.innerHTML = original;
              btn.disabled = false;
            }
          } catch (error) {
            alert("Network error or backend unreachable!");
            btn.innerHTML = original;
            btn.disabled = false;
          }
        });
    </script>
  </body>
</html>
