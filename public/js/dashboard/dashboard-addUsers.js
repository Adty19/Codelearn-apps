// Function to get client timezone
function umGetClientTimezone() {
    try {
        return Intl.DateTimeFormat().resolvedOptions().timeZone;
    } catch (error) {
        console.error("Timezone detection error:", error);
        return "Asia/Jakarta"; // Fallback timezone
    }
}

// Function to get current time in client timezone (DIPERBAIKI)
function umGetCurrentClientTime() {
    const now = new Date();

    // Format: YYYY-MM-DD HH:MM:SS dalam waktu lokal client
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, "0");
    const day = String(now.getDate()).padStart(2, "0");
    const hours = String(now.getHours()).padStart(2, "0");
    const minutes = String(now.getMinutes()).padStart(2, "0");
    const seconds = String(now.getSeconds()).padStart(2, "0");

    return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
}

// Function untuk debug
function umDebugTimeInfo() {
    const now = new Date();
    console.log("=== DETAILED TIME DEBUG ===");
    console.log("Client Timezone:", umGetClientTimezone());
    console.log("Client Local Time:", now.toString());
    console.log("Client Formatted Time:", umGetCurrentClientTime());
    console.log("ISO Time (UTC):", now.toISOString());
    console.log("Timezone Offset (minutes):", now.getTimezoneOffset());
    console.log("===========================");
}

document.addEventListener("DOMContentLoaded", function () {
    // Set created_at timestamp
    const now = new Date();
    document.getElementById("userCreatedAt").value = now.toISOString();

    // Password visibility toggle
    const passwordToggle = document.getElementById("passwordToggle");
    const passwordInput = document.getElementById("userPassword");
    const passwordConfirmationInput = document.getElementById(
        "userPasswordConfirmation"
    );

    passwordToggle.addEventListener("click", function () {
        const type =
            passwordInput.getAttribute("type") === "password"
                ? "text"
                : "password";
        passwordInput.setAttribute("type", type);

        // Toggle eye icon
        const icon = this.querySelector("i");
        if (type === "text") {
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    });

    // Avatar preview
    const avatarInput = document.getElementById("userAvatar");
    const avatarPreview = document.getElementById("avatarPreview");

    avatarInput.addEventListener("change", function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();

            reader.addEventListener("load", function () {
                avatarPreview.innerHTML = `<img src="${reader.result}" alt="Avatar Preview">`;
            });

            reader.readAsDataURL(file);
        }
    });

    // Form submission
    const form = document.getElementById("userAddForm");
    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        // Debug time info
        umDebugTimeInfo();

        // Show loading state
        const submitBtn = form.querySelector(".btn-submit");
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        submitBtn.disabled = true;

        try {
            // Get form data
            const formData = new FormData(form);

            // Add timezone dan waktu client
            const clientTimezone = umGetClientTimezone();
            const clientTime = umGetCurrentClientTime();

            formData.append("client_timezone", clientTimezone);
            formData.append("client_time", clientTime);

            // DEBUG: Log data yang dikirim
            console.log("=== DATA YANG DIKIRIM ===");
            console.log("Client Timezone:", clientTimezone);
            console.log("Client Time:", clientTime);
            console.log("=========================");

            // Add CSRF token
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");

            const formAction =
                form.getAttribute("data-action") ||
                "/dashboard/super-admin/users/store";

            // Send data to backend
            const response = await fetch(formAction, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: formData,
            });

            const contentType = response.headers.get("content-type");
            let result;

            if (contentType && contentType.includes("application/json")) {
                result = await response.json();

                // DEBUG: Log response dari server
                console.log("=== SERVER RESPONSE ===");
                console.log("Debug Info:", result.debug);
                console.log("=======================");
            } else {
                result = { success: true };
            }

            if (response.ok && result.success) {
                showNotification("success", "User added successfully!");
                form.reset();

                if (typeof avatarPreview !== "undefined") {
                    avatarPreview.innerHTML = '<i class="fas fa-user"></i>';
                }

                setTimeout(() => {
                    window.location.href = "/dashboard/super-admin/users";
                }, 1500);
            } else {
                let errorMessage = "Error saving data.";
                if (result.errors) {
                    errorMessage = Object.values(result.errors)
                        .flat()
                        .join("<br>");
                } else if (result.message) {
                    errorMessage = result.message;
                }
                showNotification("error", errorMessage);
            }
        } catch (error) {
            console.error("Error:", error);
            showNotification("error", "Network error. Please try again.");
        } finally {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });

    // Reset form handler
    form.addEventListener("reset", function () {
        // Reset avatar preview
        avatarPreview.innerHTML = '<i class="fas fa-user"></i>';

        // Reset password visibility
        passwordInput.setAttribute("type", "password");
        const icon = passwordToggle.querySelector("i");
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    });

    // Notification function
    function showNotification(type, message) {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll(
            ".custom-notification"
        );
        existingNotifications.forEach((notification) => notification.remove());

        const notification = document.createElement("div");
        notification.className = `custom-notification ${type}`;
        notification.innerHTML = `
                <div class="notification-content">
                    <i class="fas fa-${
                        type === "success"
                            ? "check-circle"
                            : "exclamation-circle"
                    }"></i>
                    <span>${message}</span>
                    <button class="notification-close"><i class="fas fa-times"></i></button>
                </div>
            `;

        document.body.appendChild(notification);

        // Add styles for notification
        if (!document.querySelector("#notification-styles")) {
            const styles = document.createElement("style");
            styles.id = "notification-styles";
            styles.textContent = `
                    .custom-notification {
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        padding: 15px 20px;
                        border-radius: 8px;
                        color: white;
                        z-index: 10000;
                        min-width: 300px;
                        max-width: 500px;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
                        animation: slideInRight 0.3s ease;
                    }
                    
                    .custom-notification.success {
                        background: linear-gradient(135deg, #10b981, #059669);
                    }
                    
                    .custom-notification.error {
                        background: linear-gradient(135deg, #ef4444, #dc2626);
                    }
                    
                    .notification-content {
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }
                    
                    .notification-close {
                        background: none;
                        border: none;
                        color: white;
                        cursor: pointer;
                        margin-left: auto;
                    }
                    
                    @keyframes slideInRight {
                        from {
                            transform: translateX(100%);
                            opacity: 0;
                        }
                        to {
                            transform: translateX(0);
                            opacity: 1;
                        }
                    }
                `;
            document.head.appendChild(styles);
        }

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);

        // Close button functionality
        notification
            .querySelector(".notification-close")
            .addEventListener("click", () => {
                notification.remove();
            });
    }
});
