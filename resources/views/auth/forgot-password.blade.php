<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LearnMore - Forgot Password</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
    <link rel="stylesheet" href="{{ asset('css/auth/auth-forgot-password.css') }}" />
    <!-- Custom Tailwind Config -->
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              primary: "#10B981",
            },
          },
        },
      };
    </script>
  </head>
  <body class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
    <!-- Main Container -->
    <main class="w-full max-w-5xl mx-auto">
      <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="flex flex-col lg:flex-row min-h-[600px]">
          <!-- Left Side - Info Panel -->
          <section
            class="lg:w-2/5 bg-gradient-primary p-8 lg:p-12 flex flex-col justify-center relative"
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
              </div>

              <div id="infoContent" class="space-y-6">
                <!-- Step 1 Info -->
                <div id="info-step1" class="info-section">
                  <div
                    class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center mb-6"
                  >
                    <i class="fas fa-lock text-2xl"></i>
                  </div>
                  <h2 class="text-3xl font-bold mb-4">Forgot Password?</h2>
                  <p class="text-lg text-white/90 mb-6 leading-relaxed">
                    No worries! Enter your email address and we'll send you a
                    reset link to get you back on track.
                  </p>
                  <ul class="space-y-3">
                    <li class="flex items-center gap-3">
                      <i class="fas fa-shield-alt text-white/80"></i>
                      <span>Secure password reset</span>
                    </li>
                    <li class="flex items-center gap-3">
                      <i class="fas fa-clock text-white/80"></i>
                      <span>Link valid for 1 hour</span>
                    </li>
                    <li class="flex items-center gap-3">
                      <i class="fas fa-envelope text-white/80"></i>
                      <span>Check your inbox</span>
                    </li>
                  </ul>
                </div>

                <!-- Step 2 Info -->
                <div id="info-step2" class="info-section hidden">
                  <div
                    class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center mb-6"
                  >
                    <i class="fas fa-envelope-open text-2xl"></i>
                  </div>
                  <h2 class="text-3xl font-bold mb-4">Check Your Email</h2>
                  <p class="text-lg text-white/90 mb-6 leading-relaxed">
                    We've sent a password reset link to your email. Click the
                    link to create a new password.
                  </p>
                  <div class="bg-white/10 rounded-lg p-4 backdrop-blur-sm">
                    <p class="text-sm text-white/80 mb-2">
                      Didn't receive the email?
                    </p>
                    <ul class="text-sm text-white/70 space-y-1">
                      <li>• Check your spam folder</li>
                      <li>• Verify your email address</li>
                      <li>• Wait a few minutes</li>
                    </ul>
                  </div>
                </div>

                <!-- Step 3 Info -->
                <div id="info-step3" class="info-section hidden">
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
                      <i class="fas fa-check-circle text-white/80"></i>
                      <span>At least 8 characters</span>
                    </li>
                    <li class="flex items-center gap-3">
                      <i class="fas fa-check-circle text-white/80"></i>
                      <span>Mix of letters & numbers</span>
                    </li>
                    <li class="flex items-center gap-3">
                      <i class="fas fa-check-circle text-white/80"></i>
                      <span>Special characters</span>
                    </li>
                  </ul>
                </div>

                <!-- Step 4 Info -->
                <div id="info-step4" class="info-section hidden">
                  <div
                    class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center mb-6"
                  >
                    <i class="fas fa-check-circle text-2xl"></i>
                  </div>
                  <h2 class="text-3xl font-bold mb-4">All Set!</h2>
                  <p class="text-lg text-white/90 mb-6 leading-relaxed">
                    Your password has been successfully reset. You can now sign
                    in with your new password.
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
            </div>
          </section>

          <!-- Right Side - Forms -->
          <section
            class="lg:w-3/5 p-8 lg:p-12 flex items-center justify-center relative overflow-hidden"
          >
            <div class="w-full max-w-md relative">
              <!-- Step 1: Request Reset -->
              <div id="step1" class="step-container step-visible">
                <header class="mb-8">
                  <button
                    onclick="window.history.back()"
                    class="text-gray-600 hover:text-gray-900 mb-4 inline-flex items-center gap-2 transition-colors"
                  >
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to login</span>
                  </button>
                  <h2 class="text-3xl font-bold text-gray-900 mb-2">
                    Reset Password
                  </h2>
                  <p class="text-gray-600">
                    Enter your email to receive reset instructions
                  </p>
                </header>

                <form
                  id="requestResetForm"
                  class="space-y-6"
                  method="POST"
                  action="{{ route('password.email') }}"
                >
                  @csrf
                  <div>
                    <label
                      for="resetEmail"
                      class="block text-sm font-medium text-gray-700 mb-2"
                    >
                      Email address
                    </label>
                    <div class="relative">
                      <input
                        type="email"
                        id="resetEmail"
                        name="email"
                        required
                        class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition-colors duration-200"
                        placeholder="Enter your email"
                        :value="old('email')"
                        autofocus
                        autocomplete="username"
                      />
                      <i
                        class="fas fa-envelope absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"
                      ></i>
                    </div>
                    <p class="mt-2 text-sm text-gray-500">
                      We'll send a reset link to this email address
                    </p>
                  </div>

                  <button
                    type="submit"
                    class="w-full bg-primary text-white py-3 rounded-lg font-medium hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all duration-200 transform hover:-translate-y-0.5 shadow-lg"
                  >
                    Send Reset Link
                  </button>
                </form>
              </div>

              <!-- Step 2: Email Sent -->
              <div id="step2" class="step-container step-hidden">
                <div class="text-center">
                  <div
                    class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 animate-scale-in"
                  >
                    <i class="fas fa-envelope text-3xl text-primary"></i>
                  </div>
                  <h2 class="text-3xl font-bold text-gray-900 mb-3">
                    Check Your Email
                  </h2>
                  <p class="text-gray-600 mb-2">We sent a reset link to:</p>
                  <p
                    id="sentEmailDisplay"
                    class="text-primary font-semibold mb-6"
                  ></p>
                  <p class="text-sm text-gray-500 mb-8">
                    Click the link in the email to reset your password. The link
                    will expire in 1 hour.
                  </p>

                  <div class="space-y-4">
                    <button
                      id="resendButton"
                      class="w-full bg-gray-100 text-gray-700 py-3 rounded-lg font-medium hover:bg-gray-200 transition-colors duration-200"
                    >
                      Resend Email
                    </button>
                    <a
                      href="#"
                      onclick="window.history.back()"
                      class="block text-center text-sm text-primary hover:text-primary/80"
                    >
                      Back to login
                    </a>
                  </div>
                </div>
              </div>

              {{-- <!-- Step 3: Reset Password -->
              <div id="step3" class="step-container step-hidden">
                <header class="mb-8">
                  <h2 class="text-3xl font-bold text-gray-900 mb-2">
                    Set New Password
                  </h2>
                  <p class="text-gray-600">
                    Choose a strong password for your account
                  </p>
                </header>

                <form id="resetPasswordForm" class="space-y-6">
                  <div>
                    <label
                      for="newPassword"
                      class="block text-sm font-medium text-gray-700 mb-2"
                    >
                      New Password
                    </label>
                    <div class="relative">
                      <input
                        type="password"
                        id="newPassword"
                        name="password"
                        required
                        class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition-colors duration-200"
                        placeholder="Enter new password"
                      />
                      <button
                        type="button"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                        onclick="togglePassword('newPassword')"
                      >
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                    <!-- Password Strength Meter -->
                    <div class="mt-2">
                      <div
                        class="password-strength-meter bg-gray-200"
                        id="strengthMeter"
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
                    >
                      Confirm Password
                    </label>
                    <div class="relative">
                      <input
                        type="password"
                        id="confirmPassword"
                        name="confirmPassword"
                        required
                        class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition-colors duration-200"
                        placeholder="Confirm new password"
                      />
                      <button
                        type="button"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                        onclick="togglePassword('confirmPassword')"
                      >
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                    <p id="matchText" class="mt-2 text-xs text-gray-500"></p>
                  </div>

                  <button
                    type="submit"
                    class="w-full bg-primary text-white py-3 rounded-lg font-medium hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all duration-200 transform hover:-translate-y-0.5 shadow-lg"
                  >
                    Reset Password
                  </button>
                </form>
              </div> --}}

              {{-- <!-- Step 4: Success -->
              <div id="step4" class="step-container step-hidden">
                <div class="text-center">
                  <div
                    class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 animate-scale-in"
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
                    href="#"
                    onclick="alert('Redirecting to login page...'); return false;"
                    class="inline-block w-full bg-primary text-white py-3 rounded-lg font-medium hover:bg-primary/90 transition-all duration-200 transform hover:-translate-y-0.5 shadow-lg"
                  >
                    Continue to Login
                  </a>

                  <p class="mt-6 text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    For security, you'll need to sign in with your new password
                  </p>
                </div>
              </div> --}}
            </div>
          </section>
        </div>
      </div>
    </main>

    <script>
      class PasswordResetFlow {
        constructor() {
          this.currentStep = 1;
          this.userEmail = "";

          this.init();
        }

        init() {
          this.bindEvents();
          this.setupPasswordValidation();
        }

        bindEvents() {
          // Step 1: Request reset
          document
            .getElementById("requestResetForm")
            .addEventListener("submit", (e) => {
              e.preventDefault();
              this.handleRequestReset();
            });

          // Step 2: Resend email
          document
            .getElementById("resendButton")
            .addEventListener("click", () => {
              this.handleResend();
            });

          // Step 3: Reset password
          // document
          //   .getElementById("resetPasswordForm")
          //   .addEventListener("submit", (e) => {
          //     e.preventDefault();
          //     this.handleResetPassword();
          //   });
        }

        showStep(stepNumber) {
          // Hide current step
          const currentStepEl = document.getElementById(
            `step${this.currentStep}`
          );
          const currentInfoEl = document.getElementById(
            `info-step${this.currentStep}`
          );

          if (currentStepEl) {
            currentStepEl.classList.remove("step-visible");
            currentStepEl.classList.add("step-hidden");
          }

          if (currentInfoEl) {
            currentInfoEl.classList.add("hidden");
          }

          // Show new step
          const newStepEl = document.getElementById(`step${stepNumber}`);
          const newInfoEl = document.getElementById(`info-step${stepNumber}`);

          setTimeout(() => {
            if (newStepEl) {
              newStepEl.classList.remove("step-hidden");
              newStepEl.classList.add("step-visible");
            }

            if (newInfoEl) {
              newInfoEl.classList.remove("hidden");
            }
          }, 100);

          this.currentStep = stepNumber;
        }

        // Step 1: Handle request reset
        async handleRequestReset() {
            const emailInput = document.getElementById("resetEmail");
            const email = emailInput.value.trim();
            const submitBtn = document.querySelector('#requestResetForm button[type="submit"]');
            const form = document.getElementById("requestResetForm");

            if (!this.validateEmail(email)) {
                this.showInlineError(emailInput, "Format email tidak valid");
                return;
            } else {
                this.clearInlineError(emailInput);
            }

            // Loading state
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...';
            submitBtn.disabled = true;

            try {
                const formData = new FormData();
                formData.append("email", email);

                const response = await fetch(form.action, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
                },
                body: formData,
                });

                // Laravel redirect (302) = success
                if (response.ok) {
                this.userEmail = email;
                document.getElementById("sentEmailDisplay").textContent = email;

                // Delay for Transition effect
                setTimeout(() => {
                    this.showStep(2);
                    setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                    }, 600);
                }, 800);
                } else {
                // Try Read response text for error details
                const text = await response.text();
                if (text.includes("email")) {
                    this.showInlineError(emailInput, "Email tidak ditemukan atau tidak valid");
                } else {
                    this.showInlineError(emailInput, "Gagal mengirim link reset password");
                }
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                }
            } catch (err) {
                console.error(err);
                this.showInlineError(emailInput, "Terjadi kesalahan saat mengirim permintaan");
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        }

        // Add inline error display
        showInlineError(input, message) {
            let errorEl = input.parentElement.querySelector(".error-text");
            if (!errorEl) {
                errorEl = document.createElement("p");
                errorEl.className = "error-text text-red-500 text-sm mt-1 animate-shake";
                input.parentElement.appendChild(errorEl);
            }
            errorEl.textContent = message;
            input.classList.add("border-red-500", "animate-shake");
            setTimeout(() => input.classList.remove("animate-shake"), 400);
        }

        clearInlineError(input) {
            const errorEl = input.parentElement.querySelector(".error-text");
            if (errorEl) errorEl.remove();
            input.classList.remove("border-red-500");
        }


        // Step 2: Handle resend email
        async handleResend() {
          const resendBtn = document.getElementById("resendButton");
          const originalText = "Resend Email";
          const cooldownTime = 60;
          let remaining = cooldownTime;

          // Disable button and start cooldown
          resendBtn.disabled = true;
          resendBtn.classList.add("cursor-not-allowed", "opacity-70");
          resendBtn.innerHTML = `Resend Email (${remaining}s)`;

          // Run countdown
          const countdown = setInterval(() => {
            remaining--;
            resendBtn.innerHTML = `Resend Email (${remaining}s)`;

            if (remaining <= 0) {
              clearInterval(countdown);
              resendBtn.disabled = false;
              resendBtn.classList.remove("cursor-not-allowed", "opacity-70");
              resendBtn.innerHTML = originalText;
            }
          }, 1000);

          // Get email from previous step
          const email = this.userEmail || document.getElementById("sentEmailDisplay").textContent.trim();
          if (!email) return;

          try {
            const formData = new FormData();
            formData.append("email", email);

            // Send Request to Laravel route
            const response = await fetch("{{ route('password.email') }}", {
              method: "POST",
              headers: {
                "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
              },
              body: formData,
            });

            if (response.ok) {
              // Display animation countdown complete
              setTimeout(() => {
                resendBtn.innerHTML = '<i class="fas fa-check mr-2 text-green-600"></i>Email Sent!';
              }, 800);
            } else {
              this.showInlineError(
                document.getElementById("resetEmail"),
                "Gagal mengirim ulang email reset"
              );
            }
          } catch (err) {
            console.error(err);
            this.showInlineError(
              document.getElementById("resetEmail"),
              "Terjadi kesalahan saat mengirim ulang email"
            );
          }
        }


        // Step 3: Handle reset password
        handleResetPassword() {
          const newPassword = document.getElementById("newPassword").value;
          const confirmPassword =
            document.getElementById("confirmPassword").value;
          const submitBtn = document.querySelector(
            '#resetPasswordForm button[type="submit"]'
          );

          // Validate passwords
          if (newPassword !== confirmPassword) {
            alert("Passwords do not match");
            return;
          }

          if (!this.validatePassword(newPassword)) {
            alert(
              "Password must be at least 8 characters with letters and numbers"
            );
            return;
          }

          // Loading state
          const originalText = submitBtn.innerHTML;
          submitBtn.innerHTML =
            '<i class="fas fa-spinner fa-spin mr-2"></i>Resetting...';
          submitBtn.disabled = true;

          // Simulate API call
          setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;

            this.showStep(4);
          }, 1500);
        }

        setupPasswordValidation() {
          const newPasswordInput = document.getElementById("newPassword");
          const confirmPasswordInput =
            document.getElementById("confirmPassword");

          // Password strength meter
          newPasswordInput.addEventListener("input", (e) => {
            this.updatePasswordStrength(e.target.value);
          });

          // Password match checker
          confirmPasswordInput.addEventListener("input", (e) => {
            this.checkPasswordMatch();
          });

          newPasswordInput.addEventListener("input", () => {
            if (confirmPasswordInput.value) {
              this.checkPasswordMatch();
            }
          });
        }

        updatePasswordStrength(password) {
          const meter = document.getElementById("strengthMeter");
          const text = document.getElementById("strengthText");

          let strength = 0;
          let strengthLabel = "";
          let color = "";

          if (password.length >= 8) strength++;
          if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
          if (password.match(/[0-9]/)) strength++;
          if (password.match(/[^a-zA-Z0-9]/)) strength++;

          switch (strength) {
            case 0:
            case 1:
              strengthLabel = "Weak password";
              color = "bg-red-500";
              meter.style.width = "25%";
              text.className = "mt-1 text-xs text-red-600";
              break;
            case 2:
              strengthLabel = "Fair password";
              color = "bg-orange-500";
              meter.style.width = "50%";
              text.className = "mt-1 text-xs text-orange-600";
              break;
            case 3:
              strengthLabel = "Good password";
              color = "bg-yellow-500";
              meter.style.width = "75%";
              text.className = "mt-1 text-xs text-yellow-600";
              break;
            case 4:
              strengthLabel = "Strong password";
              color = "bg-green-500";
              meter.style.width = "100%";
              text.className = "mt-1 text-xs text-green-600";
              break;
          }

          meter.className = `password-strength-meter ${color}`;
          text.innerHTML = `<i class="fas fa-shield-alt mr-1"></i>${strengthLabel}`;
        }

        checkPasswordMatch() {
          const newPassword = document.getElementById("newPassword").value;
          const confirmPassword =
            document.getElementById("confirmPassword").value;
          const matchText = document.getElementById("matchText");

          if (confirmPassword.length === 0) {
            matchText.textContent = "";
            return;
          }

          if (newPassword === confirmPassword) {
            matchText.className = "mt-2 text-xs text-green-600";
            matchText.innerHTML =
              '<i class="fas fa-check mr-1"></i>Passwords match';
          } else {
            matchText.className = "mt-2 text-xs text-red-600";
            matchText.innerHTML =
              '<i class="fas fa-times mr-1"></i>Passwords do not match';
          }
        }

        validateEmail(email) {
          const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          return re.test(email);
        }

        validatePassword(password) {
          return (
            password.length >= 8 &&
            /\d/.test(password) &&
            /[a-zA-Z]/.test(password)
          );
        }
      }

      // Password toggle function
      function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = field.nextElementSibling.querySelector("i");

        if (field.type === "password") {
          field.type = "text";
          icon.classList.remove("fa-eye");
          icon.classList.add("fa-eye-slash");
        } else {
          field.type = "password";
          icon.classList.remove("fa-eye-slash");
          icon.classList.add("fa-eye");
        }
      }

      // Initialize
      let passwordResetFlow;
      document.addEventListener("DOMContentLoaded", () => {
        passwordResetFlow = new PasswordResetFlow();
      });
    </script>
  </body>
</html>
