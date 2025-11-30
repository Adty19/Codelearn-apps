<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Codelearn - Authentication</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
    <!-- Custom CSS Login -->
    <link rel="stylesheet" href="{{ asset('css/auth/auth-login.css')}}">
    <!-- Tailwind Config -->
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              primary: "#10B981",
            },
            animation: {
              "slide-in-right": "slideInRight 0.6s ease-out forwards",
              "slide-in-left": "slideInLeft 0.6s ease-out forwards",
              "fade-in": "fadeIn 0.4s ease-out forwards",
            },
          },
        },
      };
    </script>
  </head>
  <body class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
    <!-- Main Container -->
    <main
      class="w-full max-w-4xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden"
    >
      <div class="flex min-h-[600px]">
        <!-- Left Side - Info Panel -->
        <section
          class="hidden lg:flex lg:w-1/2 bg-gradient-primary p-12 flex-col justify-center relative"
        >
          <!-- Floating Shapes -->
          <div class="floating-shapes">
            <div class="shape w-16 h-16 bg-white rounded-full"></div>
            <div class="shape w-20 h-20 bg-white rounded-lg"></div>
            <div class="shape w-12 h-12 bg-white rounded-full"></div>
          </div>

          <!-- Content -->
          <div class="relative z-10 text-white">
            <div class="mb-8">
              <div class="flex items-center gap-3 mb-6">
                <div
                  class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center"
                >
                  <i class="fas fa-graduation-cap text-xl"></i>
                </div>
                <h1 class="text-2xl font-bold">Codelearn</h1>
              </div>
            </div>

            <div id="infoContent" class="space-y-6">
              <!-- Login Info (default) -->
              <div id="loginInfo" class="info-panel">
                <h2 class="text-3xl font-bold mb-4">Welcome Back!</h2>
                <p class="text-lg text-white/90 mb-6 leading-relaxed">
                  Sign in to continue your learning journey. Access your
                  courses, track your progress, and achieve your goals.
                </p>
                <ul class="space-y-3">
                  <li class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-white/80"></i>
                    <span>Access your enrolled courses</span>
                  </li>
                  <li class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-white/80"></i>
                    <span>Track learning progress</span>
                  </li>
                  <li class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-white/80"></i>
                    <span>Connect with instructors</span>
                  </li>
                </ul>
              </div>

              <!-- Register Info (hidden) -->
              <div id="registerInfo" class="info-panel hidden">
                <h2 class="text-3xl font-bold mb-4">Join Our Community!</h2>
                <p class="text-lg text-white/90 mb-6 leading-relaxed">
                  Create your account and start learning today. Join thousands
                  of students advancing their careers.
                </p>
                <ul class="space-y-3">
                  <li class="flex items-center gap-3">
                    <i class="fas fa-star text-white/80"></i>
                    <span>2000+ Premium Courses</span>
                  </li>
                  <li class="flex items-center gap-3">
                    <i class="fas fa-star text-white/80"></i>
                    <span>Expert Instructors</span>
                  </li>
                  <li class="flex items-center gap-3">
                    <i class="fas fa-star text-white/80"></i>
                    <span>Lifetime Access</span>
                  </li>
                </ul>
              </div>
            </div>

            <!-- Social Proof -->
            <div class="mt-12 pt-6 border-t border-white/20">
              <p class="text-sm text-white/70 mb-4">
                Trusted by professionals from
              </p>
              <div class="flex items-center gap-6 text-white/60">
                <i class="fab fa-google text-2xl"></i>
                <i class="fab fa-microsoft text-2xl"></i>
                <i class="fab fa-apple text-2xl"></i>
                <i class="fab fa-amazon text-2xl"></i>
              </div>
            </div>
          </div>
        </section>

        <!-- Right Side - Forms Container -->
        <section class="w-full lg:w-1/2 relative overflow-hidden">
          <!-- Toggle Buttons (Mobile) -->
          <div class="lg:hidden flex bg-gray-100 rounded-lg p-1 m-6 mb-0">
            <button
              id="mobileLoginBtn"
              class="flex-1 py-2 px-4 rounded-md text-sm font-medium transition-all duration-200 bg-white text-gray-900 shadow-sm"
            >
              Login
            </button>
            <button
              id="mobileRegisterBtn"
              class="flex-1 py-2 px-4 rounded-md text-sm font-medium transition-all duration-200 text-gray-600 hover:text-gray-900"
            >
              Register
            </button>
          </div>

          <!-- Forms Wrapper -->
          <div id="formsWrapper" class="form-container flex w-[200%] h-full">
            <!-- Login Form -->
            <form
              id="loginForm"
              class="w-1/2 p-6 lg:p-12 flex flex-col justify-center"
              method="POST"
              action="{{ route('login') }}"
            >
              @csrf
              <header class="mb-8">
                <!-- Desktop Logo -->
                <div class="hidden lg:block mb-8">
                  <div class="flex items-center gap-3 mb-6">
                    <div
                      class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-white"
                    >
                      <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h1 class="text-xl font-bold text-gray-900">Codelearn</h1>
                  </div>
                </div>

                <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">
                  Sign in to your account
                </h2>
                <p class="text-gray-600">
                  Enter your credentials to access your account
                </p>
              </header>

              <div class="space-y-6">
                <!-- Email Field -->
                <div>
                  <label
                    for="loginEmail"
                    class="block text-sm font-medium text-gray-700 mb-2"
                    value="{{ __('Email') }}"
                  >
                    Email address
                  </label>
                  <div class="relative">
                    <input
                      type="email"
                      id="loginEmail"
                      name="email"
                      required
                      class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition-colors duration-200"
                      placeholder="Enter your email"
                      autofocus
                      autocomplete="username"
                      :value="old('email')"
                    />
                    <i
                      class="fas fa-envelope absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"
                    ></i>
                  </div>
                </div>

                <!-- Password Field -->
                <div>
                  <label
                    for="loginPassword"
                    class="block text-sm font-medium text-gray-700 mb-2"
                    value="{{ __('Password') }}"
                  >
                    Password
                  </label>
                  <div class="relative">
                    <input
                      type="password"
                      id="loginPassword"
                      name="password"
                      required
                      class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition-colors duration-200"
                      placeholder="Enter your password"
                      autocomplete="current-password"
                    />
                    <button
                      type="button"
                      class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                      onclick="togglePassword('loginPassword', this)"
                    >
                      <i class="fas fa-eye"></i>
                    </button>
                  </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between">
                  <label class="flex items-center">
                    <input
                      type="checkbox"
                      class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary"
                      name="remember"
                    />
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                  </label>
                  @if (Route::has('password.request'))
                  <a
                    href="{{ route('password.request') }}"
                    class="text-sm text-primary hover:text-primary/80 font-medium"
                  >
                    Forgot your password?
                  </a>
                  @endif
                </div>

                <!-- Submit Button -->
                <button
                  type="submit"
                  class="w-full bg-primary text-white py-3 rounded-lg font-medium hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all duration-200 transform hover:-translate-y-0.5"
                >
                  Sign in
                </button>

                <!-- Divider -->
                <div class="relative my-6">
                  <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                  </div>
                  <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white text-gray-500"
                      >Or continue with</span
                    >
                  </div>
                </div>

                <!-- Social Login -->
                <div class="grid grid-cols-2 gap-3">
                  <button
                    type="button"
                    onclick="window.location.href='{{ route('social.redirect', ['provider' => 'google']) }}'"
                    class="flex items-center justify-center gap-2 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200"
                  >
                    <i class="fab fa-google text-red-500"></i>
                    <span class="text-sm font-medium">Google</span>
                  </button>
                  <button
                    type="button"
                    onclick="window.location.href='{{ route('social.redirect', ['provider' => 'facebook']) }}'"
                    class="flex items-center justify-center gap-2 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200"
                  >
                    <i class="fab fa-facebook text-blue-900"></i>
                    <span class="text-sm font-medium">Facebook</span>
                  </button>
                </div>
              </div>

              <!-- Switch to Register -->
              <footer class="mt-8 text-center">
                <p class="text-sm text-gray-600">
                  Don't have an account?
                  <button
                    type="button"
                    id="switchToRegister"
                    class="text-primary hover:text-primary/80 font-medium"
                  >
                    Sign up here
                  </button>
                </p>
              </footer>
            </form>

            <!-- Register Form -->
            <form
              id="registerForm"
              class="w-1/2 p-6 lg:p-12 flex flex-col justify-center"
              method="POST"
              action="{{ route('register') }}"
            >
              @csrf
              <header class="mb-8">
                <!-- Desktop Logo -->
                <div class="hidden lg:block mb-8">
                  <div class="flex items-center gap-3 mb-6">
                    <div
                      class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-white"
                    >
                      <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h1 class="text-xl font-bold text-gray-900">Codelearn</h1>
                  </div>
                </div>

                <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">
                  Create your account
                </h2>
                <p class="text-gray-600">Join our learning community today</p>
              </header>

              <div class="space-y-6">
                <!-- Name & Email Fields -->
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label
                      for="registerName"
                      class="block text-sm font-medium text-gray-700 mb-2"
                      value="{{ __('Name') }}"
                    >
                      Full Name
                    </label>
                    <input
                      type="text"
                      id="registerName"
                      name="name"
                      :value="old('name')"
                      required
                      autofocus
                      autocomplete="name"
                      class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition-colors duration-200"
                      placeholder="Fullname"
                    />
                  </div>
                  <div>
                    <label
                      for="registerEmail"
                      class="block text-sm font-medium text-gray-700 mb-2"
                      value="{{ __('Email') }}"
                    >
                      Email
                    </label>
                    <input
                      type="email"
                      id="registerEmail"
                      name="email"
                      :value="old('email')"
                      required
                      autocomplete="username"
                      class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition-colors duration-200"
                      placeholder="Email address"
                    />
                  </div>
                </div>

                <!-- Password Field -->
                <div>
                  <label
                    for="registerPassword"
                    class="block text-sm font-medium text-gray-700 mb-2"
                    value="{{ __('Password') }}"
                  >
                    Password
                  </label>
                  <div class="relative">
                    <input
                      type="password"
                      id="registerPassword"
                      name="password"
                      required
                      autocomplete="new-password"
                      class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition-colors duration-200"
                      placeholder="Enter your password"
                    />
                    <button
                      type="button"
                      class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                      onclick="togglePassword('registerPassword', this)"
                    >
                      <i class="fas fa-eye"></i>
                    </button>
                  </div>
                </div>

                <!-- Confirm Password Field -->
                <div>
                  <label
                    for="registerConfirmPassword"
                    class="block text-sm font-medium text-gray-700 mb-2"
                    value="{{ __('Confirm Password') }}"
                  >
                    Confirm Password
                  </label>
                  <div class="relative">
                    <input
                      type="password"
                      id="registerConfirmPassword"
                      name="password_confirmation"
                      required
                      autocomplete="new-password"
                      class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition-colors duration-200"
                      placeholder="Confirm your password"
                    />
                    <button
                      type="button"
                      class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                      onclick="togglePassword('registerConfirmPassword', this)"
                    >
                      <i class="fas fa-eye"></i>
                    </button>
                  </div>
                  <p class="mt-2 text-xs text-gray-500">
                    Must be at least 8 characters with uppercase, lowercase, and
                    numbers
                  </p>
                </div>

                <!-- Terms & Conditions -->
                <div>
                  <label class="flex items-start gap-3">
                    <input
                      type="checkbox"
                      id="termsCheckbox"
                      required
                      class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary mt-1"
                    />
                    <span class="text-sm text-gray-600 leading-relaxed">
                      I agree to the
                      <a
                        href="#"
                        class="text-primary hover:text-primary/80 font-medium"
                        >Terms of Service</a
                      >
                      and
                      <a
                        href="#"
                        class="text-primary hover:text-primary/80 font-medium"
                        >Privacy Policy</a
                      >
                    </span>
                  </label>
                </div>

                <!-- Submit Button -->
                <button
                  type="submit"
                  class="w-full bg-primary text-white py-3 rounded-lg font-medium hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all duration-200 transform hover:-translate-y-0.5"
                >
                  Create account
                </button>

                <!-- Divider -->
                <div class="relative my-6">
                  <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                  </div>
                  <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white text-gray-500"
                      >Or sign up with</span
                    >
                  </div>
                </div>

                <!-- Social Login -->
                <div class="grid grid-cols-2 gap-3">
                  <button
                    type="button"
                    class="flex items-center justify-center gap-2 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200"
                  >
                    <i class="fab fa-google text-red-500"></i>
                    <span class="text-sm font-medium">Google</span>
                  </button>
                  <button
                    type="button"
                    class="flex items-center justify-center gap-2 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200"
                  >
                    <i class="fab fa-facebook text-blue-900"></i>
                    <span class="text-sm font-medium">Facebook</span>
                  </button>
                </div>
              </div>

              <!-- Switch to Login -->
              <footer class="mt-8 text-center">
                <p class="text-sm text-gray-600">
                  Already have an account?
                  <button
                    type="button"
                    id="switchToLogin"
                    class="text-primary hover:text-primary/80 font-medium"
                  >
                    Sign in here
                  </button>
                </p>
              </footer>
            </form>
          </div>
        </section>
      </div>
    </main>

    <script>
      /* ========= Helpers & State ========= */
      const state = { mode: "login" };
      const qs = (id) => document.getElementById(id);

      /* ========= Toggle Password Visibility ========= */
      function togglePassword(inputId, btn) {
        const input = qs(inputId);
        if (!input) return;

        const icon = btn.querySelector("i");
        if (input.type === "password") {
          input.type = "text";
          icon.classList.remove("fa-eye");
          icon.classList.add("fa-eye-slash");
        } else {
          input.type = "password";
          icon.classList.remove("fa-eye-slash");
          icon.classList.add("fa-eye");
        }
      }

      /* ========= Switch Forms ========= */
      function switchToRegister() {
        const formsWrapper = qs("formsWrapper");
        formsWrapper.style.transform = "translateX(-50%)";

        // Update info panel
        qs("loginInfo").classList.add("hidden");
        qs("registerInfo").classList.remove("hidden");

        // Update mobile buttons
        qs("mobileLoginBtn").classList.remove(
          "bg-white",
          "text-gray-900",
          "shadow-sm"
        );
        qs("mobileLoginBtn").classList.add("text-gray-600");
        qs("mobileRegisterBtn").classList.remove("text-gray-600");
        qs("mobileRegisterBtn").classList.add(
          "bg-white",
          "text-gray-900",
          "shadow-sm"
        );

        state.mode = "register";
      }

      function switchToLogin() {
        const formsWrapper = qs("formsWrapper");
        formsWrapper.style.transform = "translateX(0)";

        // Update info panel
        qs("registerInfo").classList.add("hidden");
        qs("loginInfo").classList.remove("hidden");

        // Update mobile buttons
        qs("mobileRegisterBtn").classList.remove(
          "bg-white",
          "text-gray-900",
          "shadow-sm"
        );
        qs("mobileRegisterBtn").classList.add("text-gray-600");
        qs("mobileLoginBtn").classList.remove("text-gray-600");
        qs("mobileLoginBtn").classList.add(
          "bg-white",
          "text-gray-900",
          "shadow-sm"
        );

        state.mode = "login";
      }

      /* ========= Form Validation ========= */
      function isEmailValid(value) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(String(value).toLowerCase());
      }

      function validateLoginForm() {
        const email = qs("loginEmail").value.trim();
        const password = qs("loginPassword").value;

        if (!email) {
          alert("Email harus diisi");
          qs("loginEmail").focus();
          return false;
        }

        if (!isEmailValid(email)) {
          alert("Format email tidak valid");
          qs("loginEmail").focus();
          return false;
        }

        if (!password) {
          alert("Password harus diisi");
          qs("loginPassword").focus();
          return false;
        }

        if (password.length < 6) {
          alert("Password minimal 6 karakter");
          qs("loginPassword").focus();
          return false;
        }

        return true;
      }

      function validateRegisterForm() {
        const name = qs("registerName").value.trim();
        const email = qs("registerEmail").value.trim();
        const password = qs("registerPassword").value;
        const confirmPassword = qs("registerConfirmPassword").value;
        const terms = qs("termsCheckbox").checked;

        if (!name) {
          alert("Nama harus diisi");
          qs("registerName").focus();
          return false;
        }

        if (name.length < 3) {
          alert("Nama minimal 3 karakter");
          qs("registerName").focus();
          return false;
        }

        if (!/^[a-zA-Z\s]+$/.test(name)) {
          alert("Nama hanya boleh berisi huruf dan spasi");
          qs("registerName").focus();
          return false;
        }

        if (!email) {
          alert("Email harus diisi");
          qs("registerEmail").focus();
          return false;
        }

        if (!isEmailValid(email)) {
          alert("Format email tidak valid");
          qs("registerEmail").focus();
          return false;
        }

        if (!password) {
          alert("Password harus diisi");
          qs("registerPassword").focus();
          return false;
        }

        if (password.length < 8) {
          alert("Password minimal 8 karakter");
          qs("registerPassword").focus();
          return false;
        }

        if (!/[a-z]/.test(password)) {
          alert("Password harus mengandung huruf kecil");
          qs("registerPassword").focus();
          return false;
        }

        if (!/[A-Z]/.test(password)) {
          alert("Password harus mengandung huruf besar");
          qs("registerPassword").focus();
          return false;
        }

        if (!/\d/.test(password)) {
          alert("Password harus mengandung angka");
          qs("registerPassword").focus();
          return false;
        }

        if (!confirmPassword) {
          alert("Konfirmasi password harus diisi");
          qs("registerConfirmPassword").focus();
          return false;
        }

        if (password !== confirmPassword) {
          alert("Password dan konfirmasi password tidak sama");
          qs("registerConfirmPassword").focus();
          return false;
        }

        if (!terms) {
          alert("Anda harus menyetujui Terms of Service dan Privacy Policy");
          qs("termsCheckbox").focus();
          return false;
        }

        return true;
      }

      /* ========= Form Submit Handlers ========= */
      function handleLogin(e) {
        e.preventDefault();
        if (validateLoginForm()) {
          alert("Login berhasil!\nEmail: " + qs("loginEmail").value);
          // Uncomment untuk submit ke server:
          e.target.submit();
        }
      }

      function handleRegister(e) {
        e.preventDefault();
        if (validateRegisterForm()) {
          alert(
            "Registrasi berhasil!\nNama: " +
              qs("registerName").value +
              "\nEmail: " +
              qs("registerEmail").value
          );
          // Uncomment untuk submit ke server:
          e.target.submit();
        }
      }

      /* ========= Init & Event Wiring ========= */
      document.addEventListener("DOMContentLoaded", () => {
        // Wire switch buttons
        qs("switchToRegister").addEventListener("click", switchToRegister);
        qs("switchToLogin").addEventListener("click", switchToLogin);
        qs("mobileRegisterBtn").addEventListener("click", switchToRegister);
        qs("mobileLoginBtn").addEventListener("click", switchToLogin);

        // Wire form submissions
        qs("loginForm").addEventListener("submit", handleLogin);
        qs("registerForm").addEventListener("submit", handleRegister);
      });
    </script>
  </body>
</html>
