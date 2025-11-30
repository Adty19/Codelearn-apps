// Global variables
let umUsers = [];
let umFilteredUsers = [];
let umCurrentPage = 1;
let umEntriesPerPage = 10;
let umUserToDelete = null;
let umActiveMoreMenu = null;
let umUserToEdit = null;

// Function to get client timezone
function umGetClientTimezone() {
    try {
        return Intl.DateTimeFormat().resolvedOptions().timeZone;
    } catch (error) {
        console.error("Timezone detection error:", error);
        return "Asia/Jakarta"; // Fallback timezone
    }
}

// Function to get current time in client timezone (FIXED)
function umGetCurrentClientTime() {
    const now = new Date();

    // Format: YYYY-MM-DD HH:MM:SS sesuai timezone client
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, "0");
    const day = String(now.getDate()).padStart(2, "0");
    const hours = String(now.getHours()).padStart(2, "0");
    const minutes = String(now.getMinutes()).padStart(2, "0");
    const seconds = String(now.getSeconds()).padStart(2, "0");

    return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
}

// Function to get formatted client datetime untuk display
function umGetFormattedClientTime() {
    const now = new Date();
    return now.toLocaleString("en-US", {
        year: "numeric",
        month: "short",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
        hour12: true,
    });
}

// Function tambahan untuk mendapatkan timestamp lengkap
function umGetFullClientTimestamp() {
    const now = new Date();
    return {
        iso: now.toISOString(),
        local: now.toString(),
        locale: now.toLocaleString(),
        timestamp: now.getTime(),
        timezone: umGetClientTimezone(),
    };
}

// Function to toggle dropdowns
function umToggleDropdown(dropdownId, buttonId) {
    const dropdown = document.getElementById(dropdownId);
    const button = document.getElementById(buttonId);

    // Close all other dropdowns
    document
        .querySelectorAll(
            ".um-dropdown-menu.um-show, .um-entries-dropdown-menu.um-show, .um-more-actions-menu.um-show"
        )
        .forEach((menu) => {
            if (
                menu.id !== dropdownId &&
                !menu.classList.contains("um-more-actions-menu")
            ) {
                menu.classList.remove("um-show");
            }
        });

    // Toggle current dropdown
    dropdown.classList.toggle("um-show");

    // Close dropdown when clicking outside
    document.addEventListener("click", function umCloseDropdown(e) {
        if (!dropdown.contains(e.target) && !button.contains(e.target)) {
            dropdown.classList.remove("um-show");
            document.removeEventListener("click", umCloseDropdown);
        }
    });
}

// Function to toggle more actions menu with smart positioning
function umToggleMoreActions(button, userId) {
    const menu = button.nextElementSibling;

    // Close other more actions menus
    if (umActiveMoreMenu && umActiveMoreMenu !== menu) {
        umActiveMoreMenu.classList.remove("um-show");
    }

    // Check if we're on mobile
    const isMobile = window.innerWidth <= 768;

    if (isMobile) {
        // On mobile, always show as centered modal
        menu.classList.toggle("um-show");
    } else {
        // On desktop, check if there's enough space below
        const buttonRect = button.getBoundingClientRect();
        const menuHeight = 132; // Approximate height of the menu
        const spaceBelow = window.innerHeight - buttonRect.bottom;

        if (spaceBelow < menuHeight && buttonRect.top > menuHeight) {
            // Not enough space below, show above the button
            menu.classList.add("um-bottom-up");
        } else {
            // Enough space below, show below the button
            menu.classList.remove("um-bottom-up");
        }

        menu.classList.toggle("um-show");
    }

    umActiveMoreMenu = menu.classList.contains("um-show") ? menu : null;

    // Close menu when clicking outside
    document.addEventListener("click", function umCloseMenu(e) {
        if (!menu.contains(e.target) && !button.contains(e.target)) {
            menu.classList.remove("um-show");
            umActiveMoreMenu = null;
            document.removeEventListener("click", umCloseMenu);
        }
    });
}

// Function to handle entries per page selection
function umSetEntriesPerPage(value) {
    umEntriesPerPage = parseInt(value);
    umCurrentPage = 1;

    // Update selected entries display
    document.getElementById("umSelectedEntries").textContent = value;

    // Update active state in dropdown
    document.querySelectorAll(".um-entries-dropdown-item").forEach((item) => {
        if (item.dataset.value === value) {
            item.classList.add("um-active");
            item.innerHTML = `<span>${value}</span>
                                <svg class="um-checkmark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>`;
        } else {
            item.classList.remove("um-active");
            item.innerHTML = `<span>${item.dataset.value}</span>`;
        }
    });

    umRenderTable();
}

// Function to handle export
function umExportData(type) {
    alert(`Exporting data as ${type.toUpperCase()}`);
    // In a real application, you would implement the actual export logic here
}

// Function to show delete confirmation modal
function umShowDeleteModal(userId) {
    const user = umUsersData.find((u) => u.id === userId);
    if (user) {
        document.getElementById("umDeleteUserName").textContent = user.name;
        umUserToDelete = userId;
        document.getElementById("umDeleteModal").classList.add("um-show");
    }
}

// Function to close delete confirmation modal
function umCloseDeleteModal() {
    document.getElementById("umDeleteModal").classList.remove("um-show");
    umUserToDelete = null;
}

// Function to confirm delete
async function umConfirmDelete() {
    // Ensure a user is selected
    if (!umUserToDelete) return;

    // Send delete request to server
    try {
        const response = await fetch(
            `/dashboard/super-admin/users/delete/${umUserToDelete}`,
            {
                method: "DELETE",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
            }
        );

        // Check if response is OK before parsing JSON
        const result = await response.json();

        if (result.success) {
            // Delete from frontend data
            umUsersData = umUsersData.filter((u) => u.id !== umUserToDelete);
            umFilteredUsers = [...umUsersData];

            // Re-render table
            umRenderTable();

            // close modal and show success
            umCloseDeleteModal();

            // Show custom notification instead of alert
            umShowNotification("success", "User successfully deleted!");
        } else {
            // Show error notification
            umShowNotification(
                "error",
                "Failed to delete user: " + result.message
            );
        }
    } catch (error) {
        console.error("Delete error:", error);
        // Show error notification
        umShowNotification("error", "Server error while deleting user.");
    }
}

// Unique notification function for user management
function umShowNotification(type, message) {
    // Remove existing um notifications
    const existingNotifications = document.querySelectorAll(
        ".um-custom-notification"
    );
    existingNotifications.forEach((notification) => {
        notification.classList.add("um-notification-hiding");
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    });

    // Create new notification
    const notification = document.createElement("div");
    notification.className = `um-custom-notification ${type}`;
    notification.innerHTML = `
        <div class="um-notification-content">
            <i class="fas fa-${
                type === "success"
                    ? "check-circle"
                    : type === "error"
                    ? "exclamation-circle"
                    : "info-circle"
            }"></i>
            <span>${message}</span>
            <button class="um-notification-close" onclick="umRemoveNotification(this)">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;

    document.body.appendChild(notification);

    // Auto remove after 5 seconds
    const autoRemoveTimer = setTimeout(() => {
        umRemoveNotification(
            notification.querySelector(".um-notification-close")
        );
    }, 5000);

    // Store timer reference for cleanup
    notification.dataset.timer = autoRemoveTimer;
}

// Function to remove notification
function umRemoveNotification(closeButton) {
    const notification = closeButton.closest(".um-custom-notification");
    if (notification) {
        // Clear the auto-remove timer
        if (notification.dataset.timer) {
            clearTimeout(notification.dataset.timer);
        }

        // Add hiding animation
        notification.classList.add("um-notification-hiding");

        // Remove after animation
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }
}

// Function to show user detail modal
function umShowUserDetail(userId) {
    const user = umUsersData.find((u) => u.id === userId);
    if (user) {
        const detailContent = document.getElementById("umUserDetailContent");
        detailContent.innerHTML = `
                    <div class="um-user-detail-item">
                        <div class="um-user-detail-label">Name:</div>
                        <div class="um-user-detail-value">${user.name}</div>
                    </div>
                    <div class="um-user-detail-item">
                        <div class="um-user-detail-label">Email:</div>
                        <div class="um-user-detail-value">${user.email}</div>
                    </div>
                    <div class="um-user-detail-item">
                        <div class="um-user-detail-label">Role:</div>
                        <div class="um-user-detail-value">${user.role}</div>
                    </div>
                    <div class="um-user-detail-item">
                        <div class="um-user-detail-label">Plan:</div>
                        <div class="um-user-detail-value">${user.status}</div>
                    </div>
                    <div class="um-user-detail-item">
                        <div class="um-user-detail-label">Billing:</div>
                        <div class="um-user-detail-value">${user.created_at}</div>
                    </div>
                    <div class="um-user-detail-item">
                        <div class="um-user-detail-label">Status:</div>
                        <div class="um-user-detail-value">${user.updated_at}</div>
                    </div>
                `;
        document.getElementById("umUserDetailModal").classList.add("um-show");
    }
}

// Function to close user detail modal
function umCloseUserDetailModal() {
    document.getElementById("umUserDetailModal").classList.remove("um-show");
}

// Function to setup edit modal events
function umUsersSetupEditModalEvents() {
    console.log("Setting up edit modal events...");

    const form = document.getElementById("um-users-edit-form");
    const cancelBtn = document.getElementById("um-users-edit-cancel-btn");
    const closeBtn = document.querySelector(".um-users-edit-close");

    // Close modal events
    document.getElementById("um-users-close-edit-modal").onclick =
        umUsersCloseEditModal;
    document.getElementById("um-users-cancel-edit").onclick =
        umUsersCloseEditModal;
    document.querySelector(".um-users-modal-overlay").onclick =
        umUsersCloseEditModal;

    // Password toggle
    const passwordToggle = document.getElementById(
        "um-users-edit-password-toggle"
    );

    if (passwordToggle) {
        passwordToggle.onclick = function () {
            const passwordInput = document.getElementById(
                "um-users-edit-password"
            );
            const type =
                passwordInput.getAttribute("type") === "password"
                    ? "text"
                    : "password";
            passwordInput.setAttribute("type", type);

            const icon = this.querySelector("i");
            if (type === "text") {
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        };

        // Hapus event listener lama sebelum menambahkan yang baru
        if (form) {
            form.removeEventListener("submit", umUsersUpdateUser);
            form.addEventListener("submit", umUsersUpdateUser);
        }

        if (cancelBtn) {
            cancelBtn.onclick = umUsersCloseEditModal;
        }

        if (closeBtn) {
            closeBtn.onclick = umUsersCloseEditModal;
        }
    }

    // Avatar preview
    const avatarInput = document.getElementById("um-users-edit-avatar");
    if (avatarInput) {
        avatarInput.onchange = function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById(
                        "um-users-edit-avatar-preview"
                    ).innerHTML = `<img src="${e.target.result}" alt="Avatar Preview">`;
                };
                reader.readAsDataURL(file);
            }
        };
    }

    // Form submission
    const editForm = document.getElementById("um-users-edit-form");
    if (editForm) {
        // Hapus event listener lama jika ada
        editForm.removeEventListener("submit", umUsersUpdateUser);
        // Tambah event listener baru
        editForm.addEventListener("submit", umUsersUpdateUser);
        console.log("Form submit event listener attached");
    } else {
        console.error("Edit form not found!");
    }

    // Submit button click event
    const submitBtn = document.getElementById("um-users-edit-submit-btn");
    if (submitBtn) {
        submitBtn.onclick = function (e) {
            e.preventDefault();
            umUsersUpdateUser(e);
        };
        console.log("Submit button click event attached");
    }
}

// Function to open edit modal
async function umEditUser(userId) {
    umUserToEdit = userId;

    try {
        // Reset submit button state
        const submitBtn = document.getElementById("um-users-edit-submit-btn");
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-save"></i> Update User';
            submitBtn.disabled = false;
        }

        // Show loading state
        const editModal = document.getElementById("um-users-edit-modal");
        editModal.style.display = "flex";

        // Debug elements
        umDebugEditModal();

        // Fetch user data
        const response = await fetch(
            `/dashboard/super-admin/users/edit/${userId}`
        );

        console.log("Edit response status:", response.status);

        // Check if response is OK before parsing JSON
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();
        console.log("Edit response data:", result);

        if (result.success) {
            const user = result.user;
            console.log("User data loaded:", user);

            // Populate form fields
            document.getElementById("um-users-edit-user-id").value = user.id;
            document.getElementById("um-users-edit-name").value = user.name;
            document.getElementById("um-users-edit-email").value = user.email;

            // Set avatar preview
            const avatarPreview = document.getElementById(
                "um-users-edit-avatar-preview"
            );
            if (user.avatar) {
                avatarPreview.innerHTML = `<img src="${user.avatar}" alt="Avatar Preview">`;
            } else {
                avatarPreview.innerHTML = '<i class="fas fa-user"></i>';
            }

            // Setup event listeners (pastikan tidak duplikat)
            umUsersSetupEditModalEvents();

            console.log("Edit modal populated successfully");
        } else {
            console.error("Edit failed:", result.message);
            umShowNotification(
                "error",
                "Failed to load user data: " + result.message
            );
            umUsersCloseEditModal();
        }
    } catch (error) {
        console.error("Edit user error:", error);
        console.error("Error details:", error.message);
        umShowNotification(
            "error",
            "Failed to load user data: " + error.message
        );
        umUsersCloseEditModal();
    }
}

// Function to update user
async function umUsersUpdateUser(e) {
    console.log("umUsersUpdateUser called!");
    e.preventDefault();

    if (!umUserToEdit) {
        console.error("No user selected for editing");
        return;
    }

    // Get submit button
    const submitBtn = document.getElementById("um-users-edit-submit-btn");
    if (!submitBtn) {
        console.error("Submit button not found!");
        umShowNotification("error", "System error: Submit button not found");
        return;
    }

    // Cek jika button sudah dalam state loading
    if (submitBtn.disabled) {
        console.warn("Button already in loading state, ignoring click");
        return;
    }

    try {
        console.log("Starting update process...");

        // Show loading state
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Updating...';
        submitBtn.disabled = true;

        const formData = new FormData(
            document.getElementById("um-users-edit-form")
        );

        // TAMBAHKAN TIMEZONE CLIENT KE FORM DATA
        formData.append("client_timezone", umGetClientTimezone());
        formData.append("client_time", umGetCurrentClientTime());
        formData.append("client_datetime", umGetFormattedClientTime());

        // Debug: log timezone info
        console.log("Client Timezone (Update):", umGetClientTimezone());
        console.log("Client Time (Update):", umGetCurrentClientTime());

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;

        console.log("Sending update request for user:", umUserToEdit);
        console.log("Form data:", Object.fromEntries(formData));

        const response = await fetch(
            `/dashboard/super-admin/users/update/${umUserToEdit}`,
            {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: formData,
            }
        );

        console.log("Response status:", response.status);

        // Check if response is OK before parsing JSON
        if (!response.ok) {
            const errorText = await response.text();
            console.error("Response error:", errorText);
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();
        console.log("Response data:", result);

        if (result.success) {
            console.log("Update successful!");

            // Refresh user data
            await umFetchUsers();

            // Close modal and show success
            umUsersCloseEditModal();
            umShowNotification("success", "User updated successfully!");
        } else {
            console.log("Update failed:", result);
            let errorMessage = "Failed to update user";
            if (result.errors) {
                errorMessage = Object.values(result.errors).flat().join(", ");
            } else if (result.message) {
                errorMessage = result.message;
            }
            umShowNotification("error", errorMessage);

            // Reset button state
            submitBtn.innerHTML = '<i class="fas fa-save"></i> Update User';
            submitBtn.disabled = false;
        }
    } catch (error) {
        console.error("Update user error:", error);
        console.error("Error details:", error.message);

        let errorMessage = "Server error while updating user";
        if (error.message.includes("HTTP error")) {
            errorMessage = "Network error. Please check your connection.";
        }

        umShowNotification("error", errorMessage);

        // Reset button state
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-save"></i> Update User';
            submitBtn.disabled = false;
        }
    }
}

// ESC key to close modal
document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
        umUsersCloseEditModal();
    }
});

// Debug function untuk check element existence
function umDebugEditModal() {
    const elements = [
        "um-users-edit-modal",
        "um-users-edit-form",
        "um-users-edit-submit-btn",
        "um-users-edit-user-id",
        "um-users-edit-name",
        "um-users-edit-email",
        "um-users-edit-password",
        "um-users-edit-avatar-preview",
    ];

    elements.forEach((id) => {
        const element = document.getElementById(id);
        console.log(`${id}:`, element ? "FOUND" : "NOT FOUND");
    });
}

// Function to close edit modal
function umUsersCloseEditModal() {
    const editModal = document.getElementById("um-users-edit-modal");
    if (editModal) {
        editModal.style.display = "none";
    }

    // Reset form fields
    const form = document.getElementById("um-users-edit-form");
    if (form) {
        form.reset();
    }

    // Reset button state
    const submitBtn = document.getElementById("um-users-edit-submit-btn");
    if (submitBtn) {
        submitBtn.innerHTML = '<i class="fas fa-save"></i> Update User';
        submitBtn.disabled = false;
    }

    // Reset avatar preview
    const avatarPreview = document.getElementById(
        "um-users-edit-avatar-preview"
    );
    if (avatarPreview) {
        avatarPreview.innerHTML = '<i class="fas fa-user"></i>';
    }

    // Clear event listeners untuk menghindari duplikasi
    umUsersRemoveEditModalEvents();

    umUserToEdit = null;
    console.log("Edit modal closed and reset");
}

// Function to remove edit modal event listeners
function umUsersRemoveEditModalEvents() {
    const form = document.getElementById("um-users-edit-form");
    const cancelBtn = document.getElementById("um-users-edit-cancel-btn");
    const closeBtn = document.querySelector(".um-users-edit-close");

    if (form) {
        // Clone dan replace form untuk remove event listeners
        const newForm = form.cloneNode(true);
        form.parentNode.replaceChild(newForm, form);
    }

    if (cancelBtn) {
        cancelBtn.onclick = null;
    }

    if (closeBtn) {
        closeBtn.onclick = null;
    }
}

// Helper functions to get role icon and status color
function umGetRoleIcon(role) {
    const icons = {
        "Super-Admin": '<i class="fas fa-crown um-role-superadmin"></i>',
        Teacher: '<i class="fas fa-chalkboard-teacher um-role-teacher"></i>',
        "Teacher-Assistant":
            '<i class="fas fa-user-graduate um-role-teacher"></i>',
        Student: '<i class="fas fa-user um-role-student"></i>',
    };
    return icons[role] || "";
}

// Function to get status color class
function umGetStatusColor(status) {
    const colors = {
        Active: "um-status-active",
        Pending: "um-status-pending",
        Inactive: "um-status-inactive",
    };
    return colors[status] || "um-status-inactive";
}

// Function to fetch users data from server
async function umFetchUsers() {
    try {
        // Show loading animation
        umShowLoading();

        const response = await fetch("/dashboard/super-admin/users/data", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
            },
        });

        const data = await response.json();

        // Support both {users: [...]} or direct array
        umUsersData = data.users || data;
        umFilteredUsers = [...umUsersData];

        // Hide loading and render table
        umHideLoading();
        umRenderTable();
    } catch (error) {
        console.error("Failed to fetch users:", error);
        umHideLoading();
        umShowErrorState();
    }
}

// Function to show loading animation
function umShowLoading() {
    const tbody = document.getElementById("umUserTableBody");
    const mobileContainer = document.getElementById("umMobileCardsContainer");

    if (!tbody || !mobileContainer) return;

    // Clear existing content
    tbody.innerHTML = "";
    mobileContainer.innerHTML = "";

    // Detect current view mode
    const isMobile = window.innerWidth <= 768;

    const loadingHTML = `
        <tr class="um-loading-row">
            <td colspan="8">
                <div class="um-loading-content">
                    <div class="um-spinner-container">
                        <div class="um-spinner">
                            <div class="um-spinner-circle"></div>
                            <div class="um-spinner-circle"></div>
                            <div class="um-spinner-circle"></div>
                            <div class="um-spinner-circle"></div>
                        </div>
                    </div>
                    <div class="um-loading-text">
                        <span class="um-loading-main-text">Waiting For Data</span>
                        <span class="um-loading-sub-text">Please wait while we load your content</span>
                    </div>
                </div>
            </td>
        </tr>
    `;

    const mobileLoadingHTML = `
        <div class="um-mobile-loading">
            <div class="um-loading-content">
                <div class="um-spinner-container">
                    <div class="um-spinner">
                        <div class="um-spinner-circle"></div>
                        <div class="um-spinner-circle"></div>
                        <div class="um-spinner-circle"></div>
                        <div class="um-spinner-circle"></div>
                    </div>
                </div>
                <div class="um-loading-text">
                    <span class="um-loading-main-text">Waiting For Data</span>
                    <span class="um-loading-sub-text">Please wait while we load your content</span>
                </div>
            </div>
        </div>
    `;

    // Only show loading in the appropriate container
    if (isMobile) {
        mobileContainer.innerHTML = mobileLoadingHTML;
        tbody.innerHTML = ""; // Ensure desktop table is empty
    } else {
        tbody.innerHTML = loadingHTML;
        mobileContainer.innerHTML = ""; // Ensure mobile container is empty
    }
}

// Function to hide loading animation
function umHideLoading() {
    // No need for special hiding since content will be replaced
}

// Function to show error state
function umShowErrorState() {
    const tbody = document.getElementById("umUserTableBody");
    const mobileContainer = document.getElementById("umMobileCardsContainer");

    if (!tbody || !mobileContainer) return;

    // Detect current view mode
    const isMobile = window.innerWidth <= 768;

    const errorHTML = `
        <tr class="um-error-row">
            <td colspan="8">
                <div class="um-error-state">
                    <div class="um-error-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="um-error-content">
                        <h3>Something went wrong</h3>
                        <p>We couldn't load the data. Please try again.</p>
                        <button class="um-retry-btn" onclick="umFetchUsers()">
                            <i class="fas fa-redo"></i>
                            Try Again
                        </button>
                    </div>
                </div>
            </td>
        </tr>
    `;

    const mobileErrorHTML = `
        <div class="um-mobile-error">
            <div class="um-error-state">
                <div class="um-error-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="um-error-content">
                    <h3>Something went wrong</h3>
                    <p>We couldn't load the data. Please try again.</p>
                    <button class="um-retry-btn" onclick="umFetchUsers()">
                        <i class="fas fa-redo"></i>
                        Try Again
                    </button>
                </div>
            </div>
        </div>
    `;

    // Only show error in the appropriate container
    if (isMobile) {
        mobileContainer.innerHTML = mobileErrorHTML;
        tbody.innerHTML = "";
    } else {
        tbody.innerHTML = errorHTML;
        mobileContainer.innerHTML = "";
    }
}

// Function to render the user table
function umRenderTable() {
    const tbody = document.getElementById("umUserTableBody");
    const mobileContainer = document.getElementById("umMobileCardsContainer");

    if (!tbody || !mobileContainer) {
        console.warn("Table body or mobile container not found.");
        return;
    }

    // Add fade-out effect before rendering new content
    tbody.style.opacity = "0.7";
    mobileContainer.style.opacity = "0.7";

    setTimeout(() => {
        const start = (umCurrentPage - 1) * umEntriesPerPage;
        const end = start + umEntriesPerPage;
        const paginatedUsers = umFilteredUsers.slice(start, end);
        const isMobile = window.innerWidth <= 768;

        // === DESKTOP VIEW ===
        tbody.innerHTML = isMobile
            ? ""
            : paginatedUsers
                  .map(
                      (user, index) => `
              <tr class="um-table-row" style="animation-delay: ${
                  index * 0.05
              }s">
                <td>
                    <div class="um-checkbox-container">
                        <input type="checkbox" class="um-checkbox um-row-checkbox">
                    </div>
                </td>
                <td>
                  <div class="flex items-center gap-3">
                    <div class="um-user-avatar">
                      <img src="${user.avatar}">
                    </div>
                    <div class="flex flex-col">
                      <span class="font-semibold text-gray-500">${
                          user.name
                      }</span>
                      <span class="text-sm text-gray-500">${user.email}</span>
                    </div>
                  </div>
                </td>
                <td>
                    <div class="um-role-info">
                        ${umGetRoleIcon(user.role)}
                        <span class="um-role-name">${user.role}</span>
                    </div>
                </td>
                <td>
                    <span class="um-plan-name">${user.plan}</span>
                </td>
                <td>${user.created_at}</td>
                <td>${user.updated_at}</td>
                <td>
                    <span class="um-status ${umGetStatusColor(user.status)}">${
                          user.status
                      }</span>
                </td>
                <td>
                    <div class="um-actions">
                        <button class="um-action-button um-delete" title="Delete" onclick="umShowDeleteModal(${
                            user.id
                        })">
                            <i class="fas fa-trash um-action-icon"></i>
                        </button>
                        <button class="um-action-button" title="View" onclick="umShowUserDetail(${
                            user.id
                        })">
                            <i class="fas fa-eye um-action-icon"></i>
                        </button>
                        <div class="um-more-actions-dropdown">
                            <button class="um-action-button" title="More" onclick="umToggleMoreActions(this, ${
                                user.id
                            })">
                                <i class="fas fa-ellipsis-v um-action-icon"></i>
                            </button>
                            <div class="um-more-actions-menu">
                                <div class="um-more-actions-item" onclick="umEditUser(${
                                    user.id
                                })">
                                    <i class="fas fa-edit"></i>
                                    <span>Edit</span>
                                </div>
                                <div class="um-more-actions-item" onclick="alert('Sending email to ${
                                    user.name
                                }')">
                                    <i class="fas fa-envelope"></i>
                                    <span>Send Email</span>
                                </div>
                                <div class="um-more-actions-item" onclick="alert('Resetting password for ${
                                    user.name
                                }')">
                                    <i class="fas fa-key"></i>
                                    <span>Reset Password</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
              </tr>
            `
                  )
                  .join("");

        // === MOBILE VIEW ===
        mobileContainer.innerHTML = isMobile
            ? paginatedUsers
                  .map(
                      (user, index) => `
              <div class="um-mobile-user-card" style="animation-delay: ${
                  index * 0.05
              }s">
                <div class="um-mobile-user-header">
                  <input type="checkbox" class="um-checkbox um-row-checkbox">
                  <span class="um-status um-status-active">${user.status}</span>
                </div>
                <div class="um-mobile-user-main">
                  <img src="${user.avatar}" class="um-mobile-user-avatar">
                  <div class="um-mobile-user-details">
                    <div class="um-mobile-user-name">${user.name}</div>
                    <div class="um-mobile-user-email">${user.email}</div>
                  </div>
                </div>
                <div class="um-mobile-user-info">
                  <span class="um-role-badge">${user.role}</span>
                  <span class="text-sm text-gray-400">Joined: ${
                      user.created_at
                  }</span>
                </div>
                <div class="um-mobile-user-actions">
                  <button class="um-mobile-action-button" onclick="umViewUser(${
                      user.id
                  })"><i class="fas fa-eye"></i></button>
                  <button class="um-mobile-action-button" onclick="umEditUser(${
                      user.id
                  })"><i class="fas fa-edit"></i></button>
                  <button class="um-mobile-action-button um-delete" onclick="umOpenDeleteModal(${
                      user.id
                  }, '${user.name}')"><i class="fas fa-trash"></i></button>
                </div>
              </div>
            `
                  )
                  .join("")
            : "";

        // Restore opacity
        tbody.style.opacity = "1";
        mobileContainer.style.opacity = "1";

        umRenderPagination();
    }, 150);
}

function umRenderPagination() {
    const totalPages = Math.ceil(umFilteredUsers.length / umEntriesPerPage);
    const controls = document.getElementById("umPaginationControls");
    const info = document.getElementById("umPaginationInfo");

    const start = (umCurrentPage - 1) * umEntriesPerPage + 1;
    const end = Math.min(
        umCurrentPage * umEntriesPerPage,
        umFilteredUsers.length
    );
    info.textContent = `Showing ${start} to ${end} of ${umFilteredUsers.length} entries`;

    let buttons = "";

    // Previous button
    buttons += `<button class="um-pagination-button ${
        umCurrentPage === 1 ? "disabled" : ""
    }" ${umCurrentPage === 1 ? "disabled" : ""} onclick="umChangePage(${
        umCurrentPage - 1
    })">
                    <i class="fas fa-chevron-left"></i>
                </button>`;

    // Page numbers
    for (let i = 1; i <= totalPages; i++) {
        if (
            i === 1 ||
            i === totalPages ||
            (i >= umCurrentPage - 1 && i <= umCurrentPage + 1)
        ) {
            buttons += `<button class="um-pagination-button ${
                i === umCurrentPage ? "um-active" : ""
            }" onclick="umChangePage(${i})">${i}</button>`;
        } else if (i === umCurrentPage - 2 || i === umCurrentPage + 2) {
            buttons += `<span class="um-pagination-ellipsis">...</span>`;
        }
    }

    // Next button
    buttons += `<button class="um-pagination-button ${
        umCurrentPage === totalPages ? "disabled" : ""
    }" ${
        umCurrentPage === totalPages ? "disabled" : ""
    } onclick="umChangePage(${umCurrentPage + 1})">
                    <i class="fas fa-chevron-right"></i>
                </button>`;

    controls.innerHTML = buttons;
}

function umChangePage(page) {
    const totalPages = Math.ceil(umFilteredUsers.length / umEntriesPerPage);
    if (page >= 1 && page <= totalPages) {
        umCurrentPage = page;
        umRenderTable();
    }
}

function umApplyFilters() {
    const roleFilter = document.getElementById("umRoleFilter").value;
    const planFilter = document.getElementById("umPlanFilter").value;
    const statusFilter = document.getElementById("umStatusFilter").value;
    const searchTerm = document
        .getElementById("umSearchInput")
        .value.toLowerCase();

    umFilteredUsers = umUsersData.filter((user) => {
        const matchesRole =
            roleFilter === "All Role" || user.role === roleFilter;
        const matchesPlan =
            planFilter === "All Plan" || user.plan === planFilter;
        const matchesStatus =
            statusFilter === "All Status" || user.status === statusFilter;
        const matchesSearch =
            user.name.toLowerCase().includes(searchTerm) ||
            user.email.toLowerCase().includes(searchTerm);

        return matchesRole && matchesPlan && matchesStatus && matchesSearch;
    });

    umCurrentPage = 1;
    umRenderTable();
}

// Event listeners
document
    .getElementById("umRoleFilter")
    .addEventListener("change", umApplyFilters);
document
    .getElementById("umPlanFilter")
    .addEventListener("change", umApplyFilters);
document
    .getElementById("umStatusFilter")
    .addEventListener("change", umApplyFilters);
document
    .getElementById("umSearchInput")
    .addEventListener("input", umApplyFilters);

// Entries dropdown
document.getElementById("umEntriesButton").addEventListener("click", () => {
    umToggleDropdown("umEntriesDropdownMenu", "umEntriesButton");
});

// Export dropdown
document.getElementById("umExportButton").addEventListener("click", () => {
    umToggleDropdown("umExportDropdown", "umExportButton");
});

// Entries per page selection
document.querySelectorAll(".um-entries-dropdown-item").forEach((item) => {
    item.addEventListener("click", () => {
        umSetEntriesPerPage(item.dataset.value);
        document
            .getElementById("umEntriesDropdownMenu")
            .classList.remove("um-show");
    });
});

// Select all checkbox
document.getElementById("umSelectAll").addEventListener("change", (e) => {
    const checkboxes = document.querySelectorAll(".um-row-checkbox");
    checkboxes.forEach((cb) => (cb.checked = e.target.checked));
});

// Close modals when clicking outside
document.addEventListener("click", (e) => {
    if (e.target.classList.contains("um-modal-overlay")) {
        umCloseDeleteModal();
        umCloseUserDetailModal();
    }
});

// Handle window resize for responsive behavior
window.addEventListener("resize", () => {
    umRenderTable();
});

// Init
document.addEventListener("DOMContentLoaded", () => {
    umFetchUsers();
    window.addEventListener("resize", umRenderTable);
});
