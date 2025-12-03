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

        // Delete old event listeners and add new ones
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
        // Delete old event listener
        editForm.removeEventListener("submit", umUsersUpdateUser);
        // Add new event listener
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
            document.getElementById("um-users-edit-plan").value = user.plan;
            document.getElementById("um-users-edit-status").value = user.status;

            // Set avatar preview
            const avatarPreview = document.getElementById(
                "um-users-edit-avatar-preview"
            );
            if (user.avatar) {
                avatarPreview.innerHTML = `<img src="${user.avatar}" alt="Avatar Preview">`;
            } else {
                avatarPreview.innerHTML = '<i class="fas fa-user"></i>';
            }

            // Setup event listeners
            umUsersSetupEditModalEvents();

            console.log("Edit Modal Populated Successfully");
        } else {
            console.error("Edit failed:", result.message);
            umShowNotification(
                "error",
                "Failed to Load User Data: " + result.message
            );
            umUsersCloseEditModal();
        }
    } catch (error) {
        console.error("Edit User Error:", error);
        console.error("Error Details:", error.message);
        umShowNotification(
            "Error",
            "Failed to Load User Data: " + error.message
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

    // Check if button is already in loading state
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

        // Add client timezone and time info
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

// Function to toggle export dropdown
function umToggleExportDropdown() {
    const dropdown = document.getElementById("umExportDropdown");
    dropdown.classList.toggle("show");

    // Prevent event propagation
    event.stopPropagation();
}

// Function to export data (FIXED)
async function umExportData(type) {
    console.log(`Exporting as ${type}...`);

    // Hide dropdown
    const dropdown = document.getElementById("umExportDropdown");
    dropdown.classList.remove("show");

    // Show loading state
    umShowExportLoading(type);

    try {
        // Prepare data based on current filters
        const exportData = umPrepareExportData();

        switch (type) {
            case "print":
                umExportPrint(exportData);
                break;
            case "csv":
                umExportCSV(exportData);
                break;
            case "excel":
                await umExportExcel(exportData);
                break;
            case "pdf":
                await umExportPDF(exportData);
                break;
            case "copy":
                umExportCopy(exportData);
                break;
            default:
                console.error("Unknown export type:", type);
        }

        // Show success notification
        umShowNotification(
            "success",
            `Data exported successfully as ${type.toUpperCase()}!`
        );
    } catch (error) {
        console.error("Export error:", error);
        umShowNotification("error", `Failed to export data: ${error.message}`);
    } finally {
        umHideExportLoading();
    }
}

// Function to prepare export data
function umPrepareExportData() {
    const data = umFilteredUsers.map((user) => ({
        Name: user.name,
        Email: user.email,
        Role: user.role,
        Plan: user.plan || "Free",
        "Created At": user.created_at,
        "Updated At": user.updated_at,
        Status: user.status,
    }));

    const filters = {
        Role: document.getElementById("umRoleFilter").value,
        Plan: document.getElementById("umPlanFilter").value,
        Status: document.getElementById("umStatusFilter").value,
        Search: document.getElementById("umSearchInput").value,
    };

    return {
        data: data,
        filters: filters,
        totalRecords: umFilteredUsers.length,
        exportDate: new Date().toLocaleString(),
    };
}

// Function to export as CSV
function umExportCSV(exportData) {
    const { data, filters, totalRecords, exportDate } = exportData;

    // Create CSV header
    let csvContent = "data:text/csv;charset=utf-8,";

    // Add metadata
    csvContent += "Users Export\n";
    csvContent += `Export Date: ${exportDate}\n`;
    csvContent += `Total Records: ${totalRecords}\n`;
    csvContent += `Filters - Role: ${filters.Role}, Plan: ${filters.Plan}, Status: ${filters.Status}, Search: ${filters.Search}\n\n`;

    // Add headers
    const headers = Object.keys(data[0] || {});
    csvContent += headers.join(",") + "\n";

    // Add data rows
    data.forEach((user) => {
        const row = headers.map((header) => {
            let value = user[header] || "";
            // Escape quotes and wrap in quotes if contains comma
            value = String(value).replace(/"/g, '""');
            if (
                value.includes(",") ||
                value.includes('"') ||
                value.includes("\n")
            ) {
                value = `"${value}"`;
            }
            return value;
        });
        csvContent += row.join(",") + "\n";
    });

    // Create download link
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", `users_export_${Date.now()}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Function to export as Excel (using SheetJS library)
async function umExportExcel(exportData) {
    const { data, filters, totalRecords, exportDate } = exportData;

    // Check if SheetJS is loaded
    if (typeof XLSX === "undefined") {
        // Load SheetJS library dynamically
        await umLoadScript(
            "https://cdn.sheetjs.com/xlsx-0.19.3/package/dist/xlsx.full.min.js"
        );
    }

    // Create workbook
    const wb = XLSX.utils.book_new();

    // Create worksheet from data
    const ws = XLSX.utils.json_to_sheet(data);

    // Add metadata as first rows
    const metadata = [
        ["Users Export"],
        [`Export Date: ${exportDate}`],
        [`Total Records: ${totalRecords}`],
        [
            `Filters - Role: ${filters.Role}, Plan: ${filters.Plan}, Status: ${filters.Status}, Search: ${filters.Search}`,
        ],
        [], // Empty row
    ];

    XLSX.utils.sheet_add_aoa(ws, metadata, { origin: "A1" });

    // Adjust column widths
    const wscols = [
        { wch: 25 }, // Name
        { wch: 30 }, // Email
        { wch: 20 }, // Role
        { wch: 15 }, // Plan
        { wch: 20 }, // Created At
        { wch: 20 }, // Updated At
        { wch: 15 }, // Status
    ];
    ws["!cols"] = wscols;

    // Add worksheet to workbook
    XLSX.utils.book_append_sheet(wb, ws, "Users");

    // Generate and download file
    XLSX.writeFile(wb, `users_export_${Date.now()}.xlsx`);
}

// Function to export as PDF (using jsPDF library)
async function umExportPDF(exportData) {
    const { data, filters, totalRecords, exportDate } = exportData;

    try {
        // Check if jsPDF is available
        if (typeof window.jspdf === "undefined") {
            // Load jsPDF library dynamically
            await new Promise((resolve, reject) => {
                const script = document.createElement("script");
                script.src =
                    "https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js";
                script.onload = () => {
                    // Load autotable plugin
                    const script2 = document.createElement("script");
                    script2.src =
                        "https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js";
                    script2.onload = resolve;
                    script2.onerror = reject;
                    document.head.appendChild(script2);
                };
                script.onerror = reject;
                document.head.appendChild(script);
            });
        }

        // Create PDF document
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF("p", "mm", "a4");

        // Add title
        doc.setFontSize(20);
        doc.setFont("helvetica", "bold");
        doc.text("Users Export", 105, 20, { align: "center" });

        // Add metadata
        doc.setFontSize(10);
        doc.setFont("helvetica", "normal");
        doc.text(`Export Date: ${exportDate}`, 14, 35);
        doc.text(`Total Records: ${totalRecords}`, 14, 42);
        doc.text(
            `Filters - Role: ${filters.Role}, Plan: ${filters.Plan}, Status: ${filters.Status}`,
            14,
            49
        );

        let yPosition = 56;
        if (filters.Search) {
            doc.text(`Search: ${filters.Search}`, 14, 56);
            yPosition = 63;
        }

        // Prepare table data
        const headers = [
            [
                "Name",
                "Email",
                "Role",
                "Plan",
                "Created At",
                "Updated At",
                "Status",
            ],
        ];
        const tableData = data.map((user) => [
            user.Name,
            user.Email,
            user.Role,
            user.Plan,
            user["Created At"],
            user["Updated At"],
            user.Status,
        ]);

        // Add table
        doc.autoTable({
            head: headers,
            body: tableData,
            startY: yPosition,
            theme: "grid",
            headStyles: {
                fillColor: [59, 130, 246],
                textColor: [255, 255, 255],
                fontStyle: "bold",
            },
            styles: {
                fontSize: 9,
                cellPadding: 3,
            },
            columnStyles: {
                0: { cellWidth: 30 },
                1: { cellWidth: 40 },
                2: { cellWidth: 25 },
                3: { cellWidth: 20 },
                4: { cellWidth: 25 },
                5: { cellWidth: 25 },
                6: { cellWidth: 20 },
            },
            margin: { top: 10 },
        });

        // Add page numbers
        const pageCount = doc.internal.getNumberOfPages();
        for (let i = 1; i <= pageCount; i++) {
            doc.setPage(i);
            doc.setFontSize(8);
            doc.text(`Page ${i} of ${pageCount}`, 200, 290, { align: "right" });
        }

        // Save PDF
        doc.save(`users_export_${Date.now()}.pdf`);
    } catch (error) {
        console.error("PDF export error:", error);
        throw new Error(`PDF export failed: ${error.message}`);
    }
}

// Function to export as Print
function umExportPrint(exportData) {
    const { data, filters, totalRecords, exportDate } = exportData;

    // Create print window content
    const printContent = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Users Export</title>
            <style>
                @media print {
                    @page { margin: 0.5in; }
                    body { margin: 0; }
                }
                body { 
                    font-family: Arial, sans-serif; 
                    margin: 20px; 
                    color: #333;
                }
                .print-header {
                    text-align: center;
                    margin-bottom: 30px;
                    border-bottom: 2px solid #3b82f6;
                    padding-bottom: 15px;
                }
                h1 { 
                    color: #1f2937; 
                    margin: 0 0 10px 0;
                    font-size: 24px;
                }
                .metadata { 
                    margin-bottom: 25px; 
                    color: #6b7280;
                    font-size: 14px;
                    line-height: 1.5;
                }
                .metadata p { margin: 5px 0; }
                table { 
                    width: 100%; 
                    border-collapse: collapse; 
                    margin-top: 20px;
                    font-size: 12px;
                }
                th { 
                    background-color: #3b82f6; 
                    color: white; 
                    padding: 10px 8px; 
                    text-align: left; 
                    font-weight: 600;
                    border: 1px solid #ddd;
                }
                td { 
                    padding: 8px; 
                    border: 1px solid #ddd; 
                    vertical-align: top;
                }
                tr:nth-child(even) { background-color: #f9fafb; }
                .print-controls { 
                    margin-top: 20px; 
                    text-align: center;
                    padding-top: 20px;
                    border-top: 1px solid #e5e7eb;
                }
                .print-btn {
                    background-color: #3b82f6;
                    color: white;
                    border: none;
                    padding: 10px 20px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-size: 14px;
                    margin: 0 10px;
                    transition: background-color 0.2s;
                }
                .print-btn:hover {
                    background-color: #2563eb;
                }
                .close-btn {
                    background-color: #6b7280;
                    color: white;
                    border: none;
                    padding: 10px 20px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-size: 14px;
                    margin: 0 10px;
                    transition: background-color 0.2s;
                }
                .close-btn:hover {
                    background-color: #4b5563;
                }
            </style>
        </head>
        <body>
            <div class="print-header">
                <h1>Users Export Report</h1>
            </div>
            
            <div class="metadata">
                <p><strong>Export Date:</strong> ${exportDate}</p>
                <p><strong>Total Records:</strong> ${totalRecords}</p>
                <p><strong>Filters Applied:</strong></p>
                <ul style="margin: 5px 0 0 20px; padding: 0;">
                    <li><strong>Role:</strong> ${filters.Role}</li>
                    <li><strong>Plan:</strong> ${filters.Plan}</li>
                    <li><strong>Status:</strong> ${filters.Status}</li>
                    ${
                        filters.Search
                            ? `<li><strong>Search:</strong> ${filters.Search}</li>`
                            : ""
                    }
                </ul>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Plan</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    ${data
                        .map(
                            (user) => `
                        <tr>
                            <td>${user.Name}</td>
                            <td>${user.Email}</td>
                            <td>${user.Role}</td>
                            <td>${user.Plan}</td>
                            <td>${user["Created At"]}</td>
                            <td>${user["Updated At"]}</td>
                            <td><span style="color: ${
                                user.Status === "Active"
                                    ? "#10b981"
                                    : user.Status === "Pending"
                                    ? "#f59e0b"
                                    : "#ef4444"
                            }; font-weight: 500;">${user.Status}</span></td>
                        </tr>
                    `
                        )
                        .join("")}
                </tbody>
            </table>
            
            <div class="print-controls">
                <button class="print-btn" onclick="window.print()">Print Report</button>
                <button class="close-btn" onclick="window.close()">Close Window</button>
            </div>
            
            <script>
                // Focus pada window baru
                window.focus();
                
                // Optional: Auto print setelah 500ms
                // setTimeout(() => {
                //     window.print();
                // }, 500);
            </script>
        </body>
        </html>
    `;

    // Open print window (tidak auto print)
    const printWindow = window.open(
        "",
        "_blank",
        "width=1200,height=800,scrollbars=yes"
    );
    printWindow.document.write(printContent);
    printWindow.document.close();

    // Focus on the new window
    printWindow.focus();
}

// Function to export as Copy (to clipboard)
function umExportCopy(exportData) {
    const { data } = exportData;

    // Convert data to tab-separated values
    const headers = Object.keys(data[0] || {});
    const rows = data.map((user) =>
        headers.map((header) => user[header] || "").join("\t")
    );

    const textToCopy = [headers.join("\t"), ...rows].join("\n");

    // Copy to clipboard
    navigator.clipboard
        .writeText(textToCopy)
        .then(() => {
            umShowNotification("success", "Data copied to clipboard!");
        })
        .catch((err) => {
            console.error("Failed to copy:", err);
            umShowNotification("error", "Failed to copy to clipboard");
        });
}

// Helper function to load scripts dynamically
function umLoadScript(src) {
    return new Promise((resolve, reject) => {
        const script = document.createElement("script");
        script.src = src;
        script.onload = resolve;
        script.onerror = reject;
        document.head.appendChild(script);
    });
}

// Function to show export loading
function umShowExportLoading(type) {
    const button = document.getElementById("umExportButton");
    if (button) {
        const originalHTML = button.innerHTML;
        button.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Exporting ${type.toUpperCase()}...`;
        button.disabled = true;
        button.dataset.originalHTML = originalHTML;
    }
}

// Function to hide export loading
function umHideExportLoading() {
    const button = document.getElementById("umExportButton");
    if (button && button.dataset.originalHTML) {
        button.innerHTML = button.dataset.originalHTML;
        button.disabled = false;
        delete button.dataset.originalHTML;
    }
}

// Initialize export event listeners
function umInitExport() {
    const dropdown = document.getElementById("umExportDropdown");

    if (dropdown) {
        // Event delegation untuk dropdown items
        dropdown.addEventListener("click", function (event) {
            const dropdownItem = event.target.closest(".um-dropdown-item");

            if (dropdownItem && dropdownItem.dataset.exportType) {
                const exportType = dropdownItem.dataset.exportType;
                event.stopPropagation(); // Prevent parent click
                umExportData(exportType);
            }
        });
    }

    // Close dropdown when clicking outside
    document.addEventListener("click", function (event) {
        const dropdown = document.getElementById("umExportDropdown");
        const exportButton = document.getElementById("umExportButton");

        if (
            dropdown &&
            exportButton &&
            !dropdown.contains(event.target) &&
            !exportButton.contains(event.target)
        ) {
            dropdown.classList.remove("show");
        }
    });

    // Close dropdown with Escape key
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            const dropdown = document.getElementById("umExportDropdown");
            if (dropdown) {
                dropdown.classList.remove("show");
            }
        }
    });
}

// Call initialization
document.addEventListener("DOMContentLoaded", umInitExport);

document.addEventListener("DOMContentLoaded", function () {
    console.log("Loading dashboard statistics...");

    // URL endpoint untuk super admin stats
    const statsUrl = "/dashboard/super-admin/stats";

    fetch(statsUrl, {
        headers: {
            "X-Requested-With": "XMLHttpRequest",
            Accept: "application/json",
            "Content-Type": "application/json",
        },
        credentials: "same-origin", // Include cookies for auth
    })
        .then((response) => {
            console.log(
                "Response status:",
                response.status,
                response.statusText
            );

            if (response.status === 401 || response.status === 403) {
                throw new Error("Authentication required");
            }

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return response.json();
        })
        .then((data) => {
            console.log("Stats data received:", data);

            // Cek jika ada error dari server
            if (data.error) {
                console.warn("Server returned error:", data.message);
                // Use fallback data if available
                if (data.data) {
                    updateUI(data.data);
                } else {
                    setFallbackData();
                }
                return;
            }

            // Update UI dengan data dari server
            updateUI(data);
        })
        .catch((error) => {
            console.error("Error fetching dashboard stats:", error);
            setFallbackData();
        });

    /**
     * Update UI dengan data
     */
    function updateUI(data) {
        // Update Sessions
        document.getElementById("sessions-count").textContent =
            data.sessions.count;
        updateGrowthIndicator("sessions-growth", data.sessions.growth);
        document.getElementById("sessions-epc").textContent = data.sessions.epc;

        // Update Premium Users
        document.getElementById("premium-users-count").textContent =
            data.premium_users.count;
        updateGrowthIndicator(
            "premium-users-growth",
            data.premium_users.growth
        );
        document.getElementById("premium-users-value").textContent =
            data.premium_users.related_value;

        // Update Active Users
        document.getElementById("active-users-count").textContent =
            data.active_users.count;
        updateGrowthIndicator("active-users-growth", data.active_users.growth);
        document.getElementById("active-users-value").textContent =
            data.active_users.related_value;

        // Update Pending Users
        document.getElementById("pending-users-count").textContent =
            data.pending_users.count;
        updateGrowthIndicator(
            "pending-users-growth",
            data.pending_users.growth
        );
        document.getElementById("pending-users-value").textContent =
            data.pending_users.related_value;

        console.log("UI updated successfully");
    }

    /**
     * Update growth indicator dengan icon dan warna yang sesuai
     */
    function updateGrowthIndicator(elementId, growthValue) {
        const element = document.getElementById(elementId);
        if (!element) {
            console.error("Element not found:", elementId);
            return;
        }

        const isPositive = growthValue >= 0;
        const icon = isPositive ? "arrow-up" : "arrow-down";
        const colorClass = isPositive ? "text-success" : "text-error";

        // Update class dan konten
        element.className = `${colorClass} inline-flex items-center gap-1`;
        element.innerHTML = `
                  <span class="icon-[tabler--${icon}] size-4"></span>
                  ${Math.abs(growthValue)}%
              `;
    }

    /**
     * Fallback data jika semua gagal
     */
    function setFallbackData() {
        console.log("Setting fallback data");

        const fallbackData = {
            sessions: { count: "17,356", growth: 25.6, epc: "308.20" },
            premium_users: {
                count: "2,784",
                growth: -25.6,
                related_value: "77,359",
            },
            active_users: {
                count: "1,658",
                growth: 25.6,
                related_value: "77,359",
            },
            pending_users: {
                count: "8,759",
                growth: 25.6,
                related_value: "13.85",
            },
        };

        updateUI(fallbackData);
    }
});
