<!doctype html>
<html lang="en" data-theme="light" data-assets-path="../assets/" data-layout-path="dashboard-free/" dir="ltr" class="scroll-smooth">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Users Page</title>
    <meta name="description" content=" FlyonUIPro is the best FlyonUI dashboard for responsive web apps. Streamline your app development process with ease." />
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/dashboard/favicon/favicon.ico') }}" />
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&ampdisplay=swap" rel="stylesheet" />
    <!-- Font Awesome -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('dist/libs/apexcharts/dist/apexcharts.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist/libs/flyonui/src/vendor/apexcharts.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/dashboard/dashboard-dataTable.css')}}">
    <!-- build:css -->
    <link rel="stylesheet" href="{{ asset('dist/css/output.css') }}" />
    <!-- Theme JS -->
    <script type="text/javascript">
      (function () {
        try {
          const root = document.documentElement;
          const layoutPath = root.getAttribute('data-layout-path')?.replace('/', '') || 'dashboard-default';
          const localStorageKey = `${layoutPath}-theme`;

          // Theme configuration loaded from page-config.json at build time
          window.THEME_CONFIG = { 'dashboard-free': { default: 'light', light: 'light', dark: 'dark', system: { light: 'light', dark: 'dark' } } };

          // Get current system theme preference
          const getSystemPreference = () => window.matchMedia('(prefers-color-scheme: dark)').matches;

          // Resolve theme based on user selection and layout configuration
          const resolveTheme = (selectedTheme, layoutPath) => {
            const layoutConfig = window.THEME_CONFIG[layoutPath];
            if (!layoutConfig) return selectedTheme === 'system' ? (getSystemPreference() ? 'dark' : 'light') : selectedTheme;

            if (selectedTheme === 'system') {
              const systemConfig = layoutConfig.system;
              const prefersDark = getSystemPreference();
              return prefersDark ? systemConfig.dark : systemConfig.light;
            }

            return layoutConfig[selectedTheme] || selectedTheme || layoutConfig.default || 'light';
          };

          const savedTheme = localStorage.getItem(localStorageKey) || 'system';
          const resolvedTheme = resolveTheme(savedTheme, layoutPath);

          root.setAttribute('data-theme', resolvedTheme);
        } catch (e) {
          console.warn('Early theme script error:', e);
        }
      })();
    </script>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="bg-base-200 flex min-h-screen flex-col">
      <!-- Layout Navbar -->

      <!-- ---------- Header ---------- -->
      <div class="bg-base-100 border-base-content/20 lg:ps-75 sticky top-0 z-50 flex border-b">
        <div class="mx-auto w-full max-w-7xl">
          <nav class="navbar py-2">
            <div class="navbar-start items-center gap-2">
              <button type="button" class="btn btn-soft btn-square btn-sm lg:hidden" aria-haspopup="dialog" aria-expanded="false" aria-controls="layout-sidebar" data-overlay="#layout-sidebar">
                <span class="icon-[tabler--menu-2] size-4.5"></span>
              </button>

              <!-- Search  -->
              <div class="input no-focus border-0 px-0">
                <span class="icon-[tabler--search] text-base-content/80 my-auto me-2 size-4 shrink-0"></span>
                <input type="search" class="grow placeholder:text-sm" placeholder="Type to Search..." id="kbdInput" />
                <label class="sr-only" for="kbdInput">Search</label>
              </div>
            </div>

            <div class="navbar-end items-end gap-6">
              <!-- Profile Dropdown -->
              <div class="dropdown relative inline-flex [--offset:21]">
                <button id="profile-dropdown" type="button" class="dropdown-toggle avatar" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                  <span class="rounded-field size-9.5">
                    <img src="{{ asset('images/dashboard/avatars/2.png') }}" alt="User Avatar" />
                  </span>
                </button>
                <ul class="dropdown-menu dropdown-open:opacity-100 max-w-75 hidden w-full space-y-0.5" role="menu" aria-orientation="vertical" aria-labelledby="profile-dropdown">
                  <li class="dropdown-header pt-4.5 mb-1 gap-4 px-5 pb-3.5">
                    <div class="avatar avatar-online-top">
                      <div class="w-10 rounded-full">
                        <img src="{{ asset('images/dashboard/avatars/2.png') }}" alt="avatar" />
                      </div>
                    </div>
                    <div>
                      <h6 class="text-base-content mb-0.5 font-semibold">Mitchell Johnson</h6>
                      <p class="text-base-content/80 font-medium">Influencer</p>
                    </div>
                  </li>
                  <li>
                    <a class="dropdown-item px-3" href="#">
                      <span class="icon-[tabler--user] size-5"></span>
                      My account
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item px-3" href="#">
                      <span class="icon-[tabler--settings] size-5"></span>
                      Setting
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item px-3" href="#">
                      <span class="icon-[tabler--credit-card] size-5"></span>
                      Billing
                    </a>
                  </li>
                  <li>
                    <hr class="border-base-content/20 -mx-2 my-1" />
                  </li>
                  <li>
                    <a class="dropdown-item px-3" href="#">
                      <span class="icon-[tabler--users] size-5"></span>
                      Manage team
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item px-3" href="#">
                      <span class="icon-[tabler--edit] size-5"></span>
                      Customisation
                    </a>
                  </li>
                  <li class="mb-1">
                    <a class="dropdown-item px-3" href="#">
                      <span class="icon-[tabler--circle-plus] size-5"></span>
                      Add team account
                    </a>
                  </li>
                  <li class="dropdown-footer p-2 pt-1">
                    <a class="btn btn-text btn-error btn-block h-11 justify-start px-3 font-normal" href="#">
                      <span class="icon-[tabler--logout] size-5"></span>
                      Logout
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </nav>
        </div>
      </div>
      <!-- ---------- End Header ---------- -->

      <!-- Layout Menu -->
      <!-- Menu -->
      <aside id="layout-sidebar" class="overlay overlay-open:translate-x-0 drawer drawer-start sm:w-75 inset-y-0 start-0 hidden h-full [--auto-close:lg] lg:z-50 lg:block lg:translate-x-0 lg:shadow-none" aria-label="Sidebar" tabindex="-1">
        <div class="drawer-body border-base-content/20 h-full border-e p-0">
          <div class="flex h-full max-h-full flex-col">
            <button type="button" class="btn btn-text btn-circle btn-sm absolute end-3 top-3 lg:hidden" aria-label="Close" data-overlay="#layout-sidebar">
              <span class="icon-[tabler--x] size-4.5"></span>
            </button>
            <div class="text-base-content border-base-content/20 flex flex-col items-center gap-4 border-b px-4 py-6">
              <div class="avatar">
                <div class="size-17 rounded-full">
                  <img src="{{ asset('images/dashboard/avatars/2.png') }}" alt="avatar" />
                </div>
              </div>
              <div class="text-center">
                <h3 class="text-base-content text-lg font-semibold">Mitchell Johnson</h3>
                <p class="text-base-content/80">superadmin@codelearn.co.id</p>
              </div>
              <div class="flex gap-3">
                <a href="#" class="link size-4.5" aria-label="Facebook Link">
                  <span class="icon-[tabler--brand-facebook] size-4.5"></span>
                </a>
                <a href="#" class="link size-4.5" aria-label="Instagram Link">
                  <span class="icon-[tabler--brand-instagram] size-4.5"></span>
                </a>
                <a href="#" class="link size-4.5" aria-label="X Link">
                  <span class="icon-[tabler--brand-twitter] size-4.5"></span>
                </a>
                <a href="#" class="link size-4.5" aria-label="Github Link">
                  <span class="icon-[tabler--brand-github] size-4.5"></span>
                </a>
              </div>
            </div>
            <div class="h-full overflow-y-auto">
              <ul class="accordion menu menu-sm gap-1 p-3">
                <!-- Accordion Menu Item (Level 0) -->
                <li class="accordion-item" id="account-settings">
                  <button class="accordion-toggle accordion-item-active:bg-neutral/10 inline-flex w-full items-center p-2 text-start text-sm font-normal" aria-controls="account-settings-collapse-account-settings" aria-expanded="true">
                    <span class="icon-[tabler--dashboard] size-4.5"></span>
                    <span class="grow">Dashboard</span>
                    <span class="icon-[tabler--chevron-right] accordion-item-active:rotate-90 size-4.5 shrink-0 transition-transform duration-300 rtl:rotate-180"></span>
                  </button>
                  <div id="account-settings-collapse-account-settings" class="accordion-content mt-1 hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="account-settings" role="region">
                    <ul class="space-y-1">
                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="{{ route('dashboard') }}" class="inline-flex w-full items-center px-2">
                          <span>Homepage</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>

                <!-- Section Divider -->
                <li class="text-base-content/50 before:bg-base-content/20 mt-2 p-2 text-xs uppercase before:absolute before:-start-3 before:top-1/2 before:h-0.5 before:w-2.5">Pages</li>
                <!-- Accordion Menu Item (Level 0) -->
                <li class="accordion-item" id="management-data-users">
                  <button class="accordion-toggle accordion-item-active:bg-neutral/10 inline-flex w-full items-center p-2 text-start text-sm font-normal" aria-controls="management-data-users-collapse" aria-expanded="true">
                    <span class="icon-[tabler--lock] size-4.5"></span>
                    <span class="grow">Management Data Users</span>
                    <span class="icon-[tabler--chevron-right] accordion-item-active:rotate-90 size-4.5 shrink-0 transition-transform duration-300 rtl:rotate-180"></span>
                  </button>
                  <div id="management-data-users-collapse" class="accordion-content mt-1 hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="management-data-users" role="region">
                    <ul class="accordion space-y-1">
                      <!-- Accordion Menu Item (Level 1) -->
                      <li class="accordion-item" id="management-data-users-list-users">
                        <button class="accordion-toggle accordion-item-active:bg-neutral/10 inline-flex w-full items-center p-2 text-start text-sm font-normal" aria-controls="management-data-users" aria-expanded="true">
                          <a href="{{ route('super-admin.users') }}" class="inline-flex w-full items-center px-2">
                            <span class="grow">List Users</span>
                          </a>
                        </button>
                      </li>

                      <!-- Accordion Menu Item (Level 1) -->
                      <li class="accordion-item" id="authentications-register">
                        <button class="accordion-toggle accordion-item-active:bg-neutral/10 inline-flex w-full items-center p-2 text-start text-sm font-normal" aria-controls="register-collapse-authentications-register" aria-expanded="true">
                          <span class="grow">Roles & Permission</span>
                          <span class="icon-[tabler--chevron-right] accordion-item-active:rotate-90 size-4.5 shrink-0 transition-transform duration-300 rtl:rotate-180"></span>
                        </button>
                        <div id="register-collapse-authentications-register" class="accordion-content mt-1 hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="authentications-register" role="region">
                          <ul class="space-y-1">
                            <!-- Simple Link Item (for nested items) -->
                            <li>
                              <a href="auth-register-1.html" class="inline-flex w-full items-center px-2" target="_blank">
                                <span>Roles</span>
                              </a>
                            </li>

                            <!-- Simple Link Item (for nested items) -->
                            <li>
                              <a href="https://demos.flyonui.com/templates/html/dashboard-default/auth-register-2.html" class="inline-flex w-full items-center px-2" target="_blank">
                                <span class="grow">Permission</span>
                                <span class="badge badge-primary badge-sm badge-soft">Pro</span>
                              </a>
                            </li>
                          </ul>
                        </div>
                      </li>
                    </ul>
                  </div>
                </li>

                <!-- Accordion Menu Item (Level 0) -->
                <li class="accordion-item" id="account-settings">
                  <button class="accordion-toggle accordion-item-active:bg-neutral/10 inline-flex w-full items-center p-2 text-start text-sm font-normal" aria-controls="account-settings-collapse-account-settings" aria-expanded="true">
                    <span class="icon-[tabler--settings] size-4.5"></span>
                    <span class="grow">Account Setting</span>
                    <span class="icon-[tabler--chevron-right] accordion-item-active:rotate-90 size-4.5 shrink-0 transition-transform duration-300 rtl:rotate-180"></span>
                  </button>
                  <div id="account-settings-collapse-account-settings" class="accordion-content mt-1 hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="account-settings" role="region">
                    <ul class="space-y-1">
                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="pages-account-settings-account.html" class="inline-flex w-full items-center px-2">
                          <span>Account</span>
                        </a>
                      </li>

                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="pages-account-settings-connections.html" class="inline-flex w-full items-center px-2">
                          <span>Connections</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>

                <!-- Accordion Menu Item (Level 0) -->
                <li class="accordion-item" id="misc">
                  <button class="accordion-toggle accordion-item-active:bg-neutral/10 inline-flex w-full items-center p-2 text-start text-sm font-normal" aria-controls="misc-collapse-misc" aria-expanded="true">
                    <span class="icon-[tabler--layout-grid] size-4.5"></span>
                    <span class="grow">Misc</span>
                    <span class="icon-[tabler--chevron-right] accordion-item-active:rotate-90 size-4.5 shrink-0 transition-transform duration-300 rtl:rotate-180"></span>
                  </button>
                  <div id="misc-collapse-misc" class="accordion-content mt-1 hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="misc" role="region">
                    <ul class="space-y-1">
                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="pages-misc-error.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Error</span>
                        </a>
                      </li>

                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="pages-misc-under-maintenance.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Under Maintenance</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>

                <!-- Regular Menu Item (Level 0) -->
                <li>
                  <a href="https://demos.flyonui.com/templates/html/dashboard-default/pages-faq.html" class="px-2" target="_blank">
                    <span class="icon-[tabler--help] size-4.5"></span>
                    <span class="grow">FAQ</span>
                    <span class="badge badge-primary badge-sm badge-soft">Pro</span>
                  </a>
                </li>

                <!-- Regular Menu Item (Level 0) -->
                <li>
                  <a href="https://demos.flyonui.com/templates/html/dashboard-default/pages-pricing.html" class="px-2" target="_blank">
                    <span class="icon-[tabler--currency-dollar] size-4.5"></span>
                    <span class="grow">Pricing</span>
                    <span class="badge badge-primary badge-sm badge-soft">Pro</span>
                  </a>
                </li>

                <!-- Section Divider -->
                <li class="text-base-content/50 before:bg-base-content/20 mt-2 p-2 text-xs uppercase before:absolute before:-start-3 before:top-1/2 before:h-0.5 before:w-2.5">Forms & Tables</li>

                <!-- Regular Menu Item (Level 0) -->
                <li>
                  <a href="https://demos.flyonui.com/templates/html/dashboard-default/form-validation.html" class="px-2" target="_blank">
                    <span class="icon-[tabler--checklist] size-4.5"></span>
                    <span class="grow">Form Validation</span>
                    <span class="badge badge-primary badge-soft badge-sm">Pro</span>
                  </a>
                </li>

                <!-- Accordion Menu Item (Level 0) -->
                <li class="accordion-item" id="datatable">
                  <button class="accordion-toggle accordion-item-active:bg-neutral/10 inline-flex w-full items-center p-2 text-start text-sm font-normal" aria-controls="datatable-collapse-datatable" aria-expanded="true">
                    <span class="icon-[tabler--table] size-4.5"></span>
                    <span class="grow">DataTables</span>
                    <span class="badge badge-primary badge-soft badge-sm me-2">Pro</span>
                    <span class="icon-[tabler--chevron-right] accordion-item-active:rotate-90 size-4.5 shrink-0 transition-transform duration-300 rtl:rotate-180"></span>
                  </button>
                  <div id="datatable-collapse-datatable" class="accordion-content mt-1 hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="datatable" role="region">
                    <ul class="space-y-1">
                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="https://demos.flyonui.com/templates/html/dashboard-default/tables-datatables-basic.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Basic</span>
                        </a>
                      </li>

                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="https://demos.flyonui.com/templates/html/dashboard-default/tables-datatables-advanced.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Advanced</span>
                        </a>
                      </li>

                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="https://demos.flyonui.com/templates/html/dashboard-default/tables-datatables-extensions.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Extensions</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>

                <!-- Section Divider -->
                <li class="text-base-content/50 before:bg-base-content/20 mt-2 p-2 text-xs uppercase before:absolute before:-start-3 before:top-1/2 before:h-0.5 before:w-2.5">Applications</li>

                <!-- Accordion Menu Item (Level 0) -->
                <li class="accordion-item" id="app-user">
                  <button class="accordion-toggle accordion-item-active:bg-neutral/10 inline-flex w-full items-center p-2 text-start text-sm font-normal" aria-controls="app-user-collapse-app-user" aria-expanded="true">
                    <span class="text-bg-neutral rounded-field flex size-6 items-center justify-center">
                      <span class="icon-[tabler--user] size-4.5"></span>
                    </span>
                    <span class="grow">User</span>
                    <span class="badge badge-primary badge-sm badge-soft me-2">Pro</span>
                    <span class="icon-[tabler--chevron-right] accordion-item-active:rotate-90 size-4.5 shrink-0 transition-transform duration-300 rtl:rotate-180"></span>
                  </button>
                  <div id="app-user-collapse-app-user" class="accordion-content mt-1 hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="app-user" role="region">
                    <ul class="accordion space-y-1">
                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="https://demos.flyonui.com/templates/html/dashboard-default/app-user-list.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>List</span>
                        </a>
                      </li>

                      <!-- Accordion Menu Item (Level 1) -->
                      <li class="accordion-item" id="app-user-view">
                        <button class="accordion-toggle accordion-item-active:bg-neutral/10 inline-flex w-full items-center p-2 text-start text-sm font-normal" aria-controls="view-collapse-app-user-view" aria-expanded="true">
                          <span class="grow">View</span>
                          <span class="icon-[tabler--chevron-right] accordion-item-active:rotate-90 size-4.5 shrink-0 transition-transform duration-300 rtl:rotate-180"></span>
                        </button>
                        <div id="view-collapse-app-user-view" class="accordion-content mt-1 hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="app-user-view" role="region">
                          <ul class="space-y-1">
                            <!-- Simple Link Item (for nested items) -->
                            <li>
                              <a href="https://demos.flyonui.com/templates/html/dashboard-default/app-user-view-account.html" class="inline-flex w-full items-center px-2" target="_blank">
                                <span>Account</span>
                              </a>
                            </li>

                            <!-- Simple Link Item (for nested items) -->
                            <li>
                              <a href="https://demos.flyonui.com/templates/html/dashboard-default/app-user-view-security.html" class="inline-flex w-full items-center px-2" target="_blank">
                                <span>Security</span>
                              </a>
                            </li>

                            <!-- Simple Link Item (for nested items) -->
                            <li>
                              <a href="https://demos.flyonui.com/templates/html/dashboard-default/app-user-view-billing.html" class="inline-flex w-full items-center px-2" target="_blank">
                                <span>Billing & Plans</span>
                              </a>
                            </li>

                            <!-- Simple Link Item (for nested items) -->
                            <li>
                              <a href="https://demos.flyonui.com/templates/html/dashboard-default/app-user-view-notifications.html" class="inline-flex w-full items-center px-2" target="_blank">
                                <span>Notifications</span>
                              </a>
                            </li>

                            <!-- Simple Link Item (for nested items) -->
                            <li>
                              <a href="https://demos.flyonui.com/templates/html/dashboard-default/app-user-view-connections.html" class="inline-flex w-full items-center px-2" target="_blank">
                                <span>Connections</span>
                              </a>
                            </li>
                          </ul>
                        </div>
                      </li>
                    </ul>
                  </div>
                </li>

                <!-- Accordion Menu Item (Level 0) -->
                <li class="accordion-item" id="roles-permission">
                  <button class="accordion-toggle accordion-item-active:bg-neutral/10 inline-flex w-full items-center p-2 text-start text-sm font-normal" aria-controls="roles-permission-collapse-roles-permission" aria-expanded="true">
                    <span class="text-bg-neutral rounded-field flex size-6 items-center justify-center">
                      <span class="icon-[tabler--shield-check] size-4.5"></span>
                    </span>
                    <span class="grow">Roles & Permissions</span>
                    <span class="badge badge-primary badge-sm badge-soft me-2">Pro</span>
                    <span class="icon-[tabler--chevron-right] accordion-item-active:rotate-90 size-4.5 shrink-0 transition-transform duration-300 rtl:rotate-180"></span>
                  </button>
                  <div id="roles-permission-collapse-roles-permission" class="accordion-content mt-1 hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="roles-permission" role="region">
                    <ul class="space-y-1">
                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="https://demos.flyonui.com/templates/html/dashboard-default/app-access-roles.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Roles</span>
                        </a>
                      </li>

                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="https://demos.flyonui.com/templates/html/dashboard-default/app-access-permission.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Permission</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>

                <!-- Section Divider -->
                <li class="text-base-content/50 before:bg-base-content/20 mt-2 p-2 text-xs uppercase before:absolute before:-start-3 before:top-1/2 before:h-0.5 before:w-2.5">eCommerce</li>

                <!-- Accordion Menu Item (Level 0) -->
                <li class="accordion-item" id="order">
                  <button class="accordion-toggle accordion-item-active:bg-neutral/10 inline-flex w-full items-center p-2 text-start text-sm font-normal" aria-controls="order-collapse-order" aria-expanded="true">
                    <span class="text-bg-neutral rounded-field flex size-6 items-center justify-center">
                      <span class="icon-[tabler--receipt] size-4.5"></span>
                    </span>
                    <span class="grow">Order</span>
                    <span class="badge badge-primary badge-sm badge-soft me-2">Pro</span>
                    <span class="icon-[tabler--chevron-right] accordion-item-active:rotate-90 size-4.5 shrink-0 transition-transform duration-300 rtl:rotate-180"></span>
                  </button>
                  <div id="order-collapse-order" class="accordion-content mt-1 hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="order" role="region">
                    <ul class="space-y-1">
                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="https://demos.flyonui.com/templates/html/dashboard-ecommerce/ecommerce-order-list.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Order List</span>
                        </a>
                      </li>

                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="https://demos.flyonui.com/templates/html/dashboard-ecommerce/ecommerce-order-details.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Order Details</span>
                        </a>
                      </li>

                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="https://demos.flyonui.com/templates/html/dashboard-ecommerce/ecommerce-order-tracking.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Order Tracking</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>

                <!-- Accordion Menu Item (Level 0) -->
                <li class="accordion-item" id="Vendor">
                  <button class="accordion-toggle accordion-item-active:bg-neutral/10 inline-flex w-full items-center p-2 text-start text-sm font-normal" aria-controls="Vendor-collapse-Vendor" aria-expanded="true">
                    <span class="text-bg-neutral rounded-field flex size-6 items-center justify-center">
                      <span class="icon-[tabler--building-store] size-4.5"></span>
                    </span>
                    <span class="grow">Vendor</span>
                    <span class="badge badge-primary badge-sm badge-soft me-2">Pro</span>
                    <span class="icon-[tabler--chevron-right] accordion-item-active:rotate-90 size-4.5 shrink-0 transition-transform duration-300 rtl:rotate-180"></span>
                  </button>
                  <div id="Vendor-collapse-Vendor" class="accordion-content mt-1 hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="Vendor" role="region">
                    <ul class="space-y-1">
                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="https://demos.flyonui.com/templates/html/dashboard-ecommerce/ecommerce-vendor-list.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Vendor List</span>
                        </a>
                      </li>

                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="https://demos.flyonui.com/templates/html/dashboard-ecommerce/ecommerce-vendor-create.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Vendor Create</span>
                        </a>
                      </li>

                      <!-- Simple Link Item (for nested items) -->
                      <li>
                        <a href="https://demos.flyonui.com/templates/html/dashboard-ecommerce/ecommerce-vendor-details.html" class="inline-flex w-full items-center px-2" target="_blank">
                          <span>Vendor Details</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>
              </ul>
            </div>
            <div class="dropdown relative inline-flex w-full p-2 [--offset:5] [--placement:bottom]">
              <button id="workshop-dropdown" type="button" class="dropdown-toggle bg-base-200 rounded-box flex w-full items-center gap-4 px-4 py-2.5" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                <span class="avatar">
                  <span class="size-9.5">
                    <span class="text-primary">
                      <svg width="38" height="38" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_18078_104881)">
                          <mask id="mask0_18078_104881" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="34" height="34">
                            <path d="M25.5 0H8.5C3.80558 0 0 3.80558 0 8.5V25.5C0 30.1944 3.80558 34 8.5 34H25.5C30.1944 34 34 30.1944 34 25.5V8.5C34 3.80558 30.1944 0 25.5 0Z" fill="white" />
                          </mask>
                          <g mask="url(#mask0_18078_104881)">
                            <path d="M25.5 0H8.5C3.80558 0 0 3.80558 0 8.5V25.5C0 30.1944 3.80558 34 8.5 34H25.5C30.1944 34 34 30.1944 34 25.5V8.5C34 3.80558 30.1944 0 25.5 0Z" fill="url(#paint0_linear_18078_104881)" />
                            <path
                              d="M16.1238 20.1522C16.511 19.662 17.2479 19.6428 17.66 20.1122L20.5526 23.41C21.1194 24.0563 20.6611 25.0689 19.8016 25.0692H14.3055C13.47 25.0692 13.0026 24.1059 13.5203 23.4501L16.1238 20.1522ZM16.1326 8.45497C16.5308 7.95801 17.286 7.95453 17.6883 8.44813L27.5164 20.5077C28.0488 21.161 27.5838 22.1395 26.741 22.1395H24.4442C24.1428 22.1395 23.8577 22.0034 23.6678 21.7694L17.7029 14.4188C17.2962 13.9175 16.5285 13.927 16.1346 14.4384L10.7303 21.454C10.5411 21.6996 10.2484 21.8435 9.9383 21.8436H7.4881C6.64925 21.8436 6.18332 20.8733 6.70783 20.2186L16.1326 8.45497Z"
                              fill="url(#paint1_linear_18078_104881)" />
                          </g>
                          <path d="M25.5002 0.707886H8.50017C4.19695 0.707886 0.708496 4.19634 0.708496 8.49956V25.4996C0.708496 29.8028 4.19695 33.2912 8.50017 33.2912H25.5002C29.8034 33.2912 33.2918 29.8028 33.2918 25.4996V8.49956C33.2918 4.19634 29.8034 0.707886 25.5002 0.707886Z" stroke="url(#paint2_linear_18078_104881)" stroke-width="2" />
                        </g>
                        <defs>
                          <linearGradient id="paint0_linear_18078_104881" x1="30.2812" y1="2.65625" x2="4.25" y2="32.4063" gradientUnits="userSpaceOnUse">
                            <stop offset="0" stop-color="currentColor" />
                            <stop offset="1" stop-color="currentColor" />
                          </linearGradient>
                          <linearGradient id="paint1_linear_18078_104881" x1="17.1147" y1="8.08008" x2="17.1147" y2="25.0692" gradientUnits="userSpaceOnUse">
                            <stop offset="0" stop-color="white" />
                            <stop offset="1" stop-color="white" stop-opacity="0.6" />
                          </linearGradient>
                          <linearGradient id="paint2_linear_18078_104881" x1="17.0002" y1="-0.000447931" x2="17.0002" y2="33.9996" gradientUnits="userSpaceOnUse">
                            <stop offset="0" stop-color="white" stop-opacity="0.28" />
                            <stop offset="1" stop-color="white" stop-opacity="0.04" />
                          </linearGradient>
                          <clipPath id="clip0_18078_104881">
                            <rect width="34" height="34" fill="white" />
                          </clipPath>
                        </defs>
                      </svg>
                    </span>
                  </span>
                </span>

                <span class="flex flex-1 flex-col text-start">
                  <span class="text-base-content font-semibold">FlyonUI</span>
                  <span class="text-base-content/80 text-sm">Workspace</span>
                </span>
                <span class="icon-[tabler--chevron-up] dropdown-open:rotate-180 size-6 transition-transform duration-300"></span>
              </button>
              <ul class="dropdown-menu dropdown-open:opacity-100 hidden w-full max-w-60 space-y-2" role="menu" aria-orientation="vertical" aria-labelledby="workshop-dropdown">
                <!-- FlyonUI -->
                <li>
                  <a class="dropdown-item dropdown-active" href="#">
                    <div class="flex items-center gap-3">
                      <div class="avatar">
                        <div class="size-9.5">
                          <span class="text-primary">
                            <svg width="38" height="38" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <g clip-path="url(#clip0_18078_104881)">
                                <mask id="mask0_18078_104881" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="34" height="34">
                                  <path d="M25.5 0H8.5C3.80558 0 0 3.80558 0 8.5V25.5C0 30.1944 3.80558 34 8.5 34H25.5C30.1944 34 34 30.1944 34 25.5V8.5C34 3.80558 30.1944 0 25.5 0Z" fill="white" />
                                </mask>
                                <g mask="url(#mask0_18078_104881)">
                                  <path d="M25.5 0H8.5C3.80558 0 0 3.80558 0 8.5V25.5C0 30.1944 3.80558 34 8.5 34H25.5C30.1944 34 34 30.1944 34 25.5V8.5C34 3.80558 30.1944 0 25.5 0Z" fill="url(#paint0_linear_18078_104881)" />
                                  <path
                                    d="M16.1238 20.1522C16.511 19.662 17.2479 19.6428 17.66 20.1122L20.5526 23.41C21.1194 24.0563 20.6611 25.0689 19.8016 25.0692H14.3055C13.47 25.0692 13.0026 24.1059 13.5203 23.4501L16.1238 20.1522ZM16.1326 8.45497C16.5308 7.95801 17.286 7.95453 17.6883 8.44813L27.5164 20.5077C28.0488 21.161 27.5838 22.1395 26.741 22.1395H24.4442C24.1428 22.1395 23.8577 22.0034 23.6678 21.7694L17.7029 14.4188C17.2962 13.9175 16.5285 13.927 16.1346 14.4384L10.7303 21.454C10.5411 21.6996 10.2484 21.8435 9.9383 21.8436H7.4881C6.64925 21.8436 6.18332 20.8733 6.70783 20.2186L16.1326 8.45497Z"
                                    fill="url(#paint1_linear_18078_104881)" />
                                </g>
                                <path d="M25.5002 0.707886H8.50017C4.19695 0.707886 0.708496 4.19634 0.708496 8.49956V25.4996C0.708496 29.8028 4.19695 33.2912 8.50017 33.2912H25.5002C29.8034 33.2912 33.2918 29.8028 33.2918 25.4996V8.49956C33.2918 4.19634 29.8034 0.707886 25.5002 0.707886Z" stroke="url(#paint2_linear_18078_104881)" stroke-width="2" />
                              </g>
                              <defs>
                                <linearGradient id="paint0_linear_18078_104881" x1="30.2812" y1="2.65625" x2="4.25" y2="32.4063" gradientUnits="userSpaceOnUse">
                                  <stop offset="0" stop-color="currentColor" />
                                  <stop offset="1" stop-color="currentColor" />
                                </linearGradient>
                                <linearGradient id="paint1_linear_18078_104881" x1="17.1147" y1="8.08008" x2="17.1147" y2="25.0692" gradientUnits="userSpaceOnUse">
                                  <stop offset="0" stop-color="white" />
                                  <stop offset="1" stop-color="white" stop-opacity="0.6" />
                                </linearGradient>
                                <linearGradient id="paint2_linear_18078_104881" x1="17.0002" y1="-0.000447931" x2="17.0002" y2="33.9996" gradientUnits="userSpaceOnUse">
                                  <stop offset="0" stop-color="white" stop-opacity="0.28" />
                                  <stop offset="1" stop-color="white" stop-opacity="0.04" />
                                </linearGradient>
                                <clipPath id="clip0_18078_104881">
                                  <rect width="34" height="34" fill="white" />
                                </clipPath>
                              </defs>
                            </svg>
                          </span>
                        </div>
                      </div>
                      <div class="flex-1 text-start">
                        <h6 class="text-base-content font-semibold">FlyonUI</h6>
                        <p class="text-base-content/80 text-sm">Workspace</p>
                      </div>
                    </div>
                  </a>
                </li>
                <!-- ShadCN Studio -->
                <li>
                  <a class="dropdown-item px-3 py-2" href="#">
                    <div class="flex items-center gap-3">
                      <div class="avatar">
                        <div class="size-9.5">
                          <img src="{{ asset('images/dashboard/shadcn-logo.png') }}" alt="shadcn-studio" />
                        </div>
                      </div>
                      <div class="flex-1 text-start">
                        <h6 class="text-base-content font-semibold">Shadcn/Studio</h6>
                        <p class="text-base-content/80 text-sm">Workspace</p>
                      </div>
                    </div>
                  </a>
                </li>
                <!-- Themeselection -->
                <li>
                  <a class="dropdown-item px-3 py-2" href="#">
                    <div class="flex items-center gap-3">
                      <div class="avatar">
                        <div class="size-9.5">
                          <img src="{{ asset('images/dashboard/themeselection-logo.png') }}" alt="themeselection" />
                        </div>
                      </div>
                      <div class="flex-1 text-start">
                        <h6 class="text-base-content font-semibold">Themeselection</h6>
                        <p class="text-base-content/80 text-sm">Workspace</p>
                      </div>
                    </div>
                  </a>
                </li>
                <!-- Pixinvent -->
                <li>
                  <a class="dropdown-item px-3 py-2" href="#">
                    <div class="flex items-center gap-3">
                      <div class="avatar">
                        <div class="size-9.5">
                          <img src="{{ asset('images/dashboard/pixinvent-logo.png') }}" alt="pixinvent" />
                        </div>
                      </div>
                      <div class="flex-1 text-start">
                        <h6 class="text-base-content font-semibold">Pixinvent</h6>
                        <p class="text-base-content/80 text-sm">Workspace</p>
                      </div>
                    </div>
                  </a>
                </li>
                <!-- Add Workspace -->
                <li>
                  <a class="btn btn-primary btn-soft btn-block" href="#">
                    Add New Workspace
                    <span class="icon-[tabler--plus] size-5"></span>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </aside>
      <!-- / Menu -->

      <!-- Layout Container -->
      <div class="lg:ps-75 flex grow flex-col">
        <!-- Content -->
        <main class="mx-auto w-full max-w-[1280px] flex-1 grow space-y-6 p-6">
          <!-- Stats -->
          <div class="shadow-base-300/10 rounded-box bg-base-100 flex gap-4 p-6 shadow-md max-xl:flex-col">
            <div class="flex flex-1 gap-4 max-sm:flex-col">
              <div class="flex flex-1 flex-col gap-4">
                <div class="text-base-content flex items-center gap-2">
                  <div class="avatar avatar-placeholder">
                    <div class="bg-base-200 rounded-field size-9">
                      <span class="icon-[tabler--users] size-5"></span>
                    </div>
                  </div>
                  <h5 class="text-lg font-medium">Sessions</h5>
                </div>
                <div>
                  <div id="sessions-count" class="text-base-content text-xl font-semibold">Loading...</div>
                  <div class="flex items-center gap-2 text-sm font-semibold">
                    <span id="sessions-growth" class="text-success inline-flex items-center gap-1">
                      <span class="icon-[tabler--arrow-up] size-4"></span>
                      Loading...
                    </span>
                    <span class="text-base-content/50 font-medium">EPC: <span id="sessions-epc">Loading...</span></span>
                  </div>
                </div>
              </div>
              <div class="divider sm:divider-horizontal"></div>
              <div class="flex flex-1 flex-col gap-4">
                <div class="text-base-content flex items-center gap-2">
                  <div class="avatar avatar-placeholder">
                    <div class="bg-base-200 rounded-field size-9">
                      <span class="icon-[tabler--currency-dollar] size-6"></span>
                    </div>
                  </div>
                  <h5 class="text-lg font-medium">Premium Users</h5>
                </div>
                <div>
                  <div id="premium-users-count" class="text-base-content text-xl font-semibold">Loading...</div>
                  <div class="flex items-center gap-2 text-sm font-semibold">
                    <span id="premium-users-growth" class="text-error inline-flex items-center gap-1">
                      <span class="icon-[tabler--arrow-down] size-4"></span>
                      Loading...
                    </span>
                    <span class="text-base-content/50 font-medium">Related Value: <span id="premium-users-value">Loading...</span></span>
                  </div>
                </div>
              </div>
            </div>
            <div class="divider xl:divider-horizontal"></div>
            <div class="flex flex-1 gap-4 max-sm:flex-col">
              <div class="flex flex-1 flex-col gap-4">
                <div class="text-base-content flex items-center gap-2">
                  <div class="avatar avatar-placeholder">
                    <div class="bg-base-200 rounded-field size-9">
                      <span class="icon-[tabler--chart-bar] size-6"></span>
                    </div>
                  </div>
                  <h5 class="text-lg font-medium">Active Users</h5>
                </div>
                <div>
                  <div id="active-users-count" class="text-base-content text-xl font-semibold">Loading...</div>
                  <div class="flex items-center gap-2 text-sm font-semibold">
                    <span id="active-users-growth" class="text-success inline-flex items-center gap-1">
                      <span class="icon-[tabler--arrow-up] size-4"></span>
                      Loading...
                    </span>
                    <span class="text-base-content/50 font-medium">Related Value: <span id="active-users-value">Loading...</span></span>
                  </div>
                </div>
              </div>
              <div class="divider sm:divider-horizontal"></div>
              <div class="flex flex-1 flex-col gap-4">
                <div class="text-base-content flex items-center gap-2">
                  <div class="avatar avatar-placeholder">
                    <div class="bg-base-200 rounded-field size-9">
                      <span class="icon-[tabler--user] size-6"></span>
                    </div>
                  </div>
                  <h5 class="text-lg font-medium">Pending Users</h5>
                </div>
                <div>
                  <div id="pending-users-count" class="text-base-content text-xl font-semibold">Loading...</div>
                  <div class="flex items-center gap-2 text-sm font-semibold">
                    <span id="pending-users-growth" class="text-success inline-flex items-center gap-1">
                      <span class="icon-[tabler--arrow-up] size-4"></span>
                      Loading...
                    </span>
                    <span class="text-base-content/50 font-medium">Related Value: <span id="pending-users-value">Loading...</span></span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- List Users -->
          <div class="um-container">
            <header class="um-page-header">
              <h1 class="um-page-title">Search Filters</h1>
            </header>
            <section class="um-filters-section">
              <div class="um-filters-grid">
                <!-- Role Filter -->
                <div class="um-filter-select-wrapper">
                  <select id="umRoleFilter" class="um-filter-select">
                    <option value="All Role">All Role</option>
                    <option value="Super-Admin">Super Admin</option>
                    <option value="Teacher">Teacher</option>
                    <option value="Teacher-Assistant">Teacher Assistant</option>
                    <option value="Student">Student</option>
                  </select>
                  <svg class="um-filter-select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                  </svg>
                </div>

                <!-- Plan Filter -->
                <div class="um-filter-select-wrapper">
                  <select id="umPlanFilter" class="um-filter-select">
                    <option value="All Plan">All Plan</option>
                    <option value="Free">Free</option>
                    <option value="Premium">Premium</option>
                    <option value="Super-Premium">Super Premium</option>
                  </select>
                  <svg class="um-filter-select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                  </svg>
                </div>

                <!-- Status Filter -->
                <div class="um-filter-select-wrapper">
                  <select id="umStatusFilter" class="um-filter-select">
                    <option value="All Status">All Status</option>
                    <option value="Active">Active</option>
                    <option value="Pending">Pending</option>
                    <option value="Inactive">Inactive</option>
                  </select>
                  <svg class="um-filter-select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                  </svg>
                </div>
              </div>
            </section>

            <section class="um-table-controls">
              <!-- Entries per page -->
              <div class="um-entries-dropdown">
                <button id="umEntriesButton" class="um-entries-button">
                  <span id="umSelectedEntries">10</span>
                  <svg
                    class="um-entries-arrow"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7"
                    ></path>
                  </svg>
                </button>
                <div id="umEntriesDropdownMenu" class="um-entries-dropdown-menu">
                  <div class="um-entries-dropdown-item um-active" data-value="10">
                    <span>10</span>
                    <svg
                      class="um-checkmark"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M5 13l4 4L19 7"
                      ></path>
                    </svg>
                  </div>
                  <div class="um-entries-dropdown-item" data-value="25">
                    <span>25</span>
                  </div>
                  <div class="um-entries-dropdown-item" data-value="50">
                    <span>50</span>
                  </div>
                  <div class="um-entries-dropdown-item" data-value="100">
                    <span>100</span>
                  </div>
                </div>
              </div>

              <div class="um-controls-right">
                <!-- Search -->
                <div class="um-search-container">
                  <svg
                    class="um-search-icon"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                    ></path>
                  </svg>
                  <input
                    type="text"
                    id="umSearchInput"
                    placeholder="Search User"
                    class="um-search-input"
                  />
                </div>

                <!-- Export Button with Dropdown -->
                <div class="um-custom-dropdown">
                  <button id="umExportButton" class="um-export-button" onclick="umToggleExportDropdown()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                      ></path>
                    </svg>
                    Export
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7"
                      ></path>
                    </svg>
                  </button>
                  <div id="umExportDropdown" class="um-dropdown-menu">
                    <div class="um-dropdown-item" data-export-type="print">
                      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"
                        ></path>
                      </svg>
                      <span>Print</span>
                    </div>
                    <div class="um-dropdown-item" data-export-type="csv">
                      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                        ></path>
                      </svg>
                      <span>CSV</span>
                    </div>
                    <div class="um-dropdown-item" data-export-type="excel">
                      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"
                        ></path>
                      </svg>
                      <span>Excel</span>
                    </div>
                    <div class="um-dropdown-item" data-export-type="pdf">
                      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                        ></path>
                      </svg>
                      <span>PDF</span>
                    </div>
                    <div class="um-dropdown-item" data-export-type="copy">
                      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"
                        ></path>
                      </svg>
                      <span>Copy</span>
                    </div>
                  </div>
                </div>

                <!-- Add New User Button -->
                <a href="{{ route('super-admin.users.add') }}">
                  <button class="um-add-user-button">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 4v16m8-8H4"
                      ></path>
                    </svg>
                    Add New User
                  </button>
                </a>
              </div>
            </section>

            <section class="um-table-container">
              <table class="um-users-table">
                <thead>
                  <tr>
                    <th>
                      <div class="um-checkbox-container">
                        <input type="checkbox" id="umSelectAll" class="um-checkbox" />
                      </div>
                    </th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Plan</th>
                    <th>Created By</th>
                    <th>Updated By</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="umUserTableBody">
                  <!-- Data will be inserted here by JavaScript -->
                </tbody>
              </table>

              <!-- Mobile Cards Container -->
              <div id="umMobileCardsContainer">
                <!-- Mobile cards will be inserted here by JavaScript -->
              </div>
            </section>

            <footer class="um-pagination">
              <p class="um-pagination-info" id="umPaginationInfo">
                Showing 1 to 10 of 50 entries
              </p>
              <div class="um-pagination-controls" id="umPaginationControls">
                <!-- Pagination buttons will be inserted here -->
              </div>
            </footer>
          </div>

          <!-- Delete Confirmation Modal -->
          <div id="umDeleteModal" class="um-modal-overlay">
            <div class="um-modal">
              <div class="um-modal-header">
                <h2 class="um-modal-title">Delete User</h2>
                <button class="um-modal-close" onclick="umCloseDeleteModal()">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"
                    ></path>
                  </svg>
                </button>
              </div>
              <div class="um-modal-body">
                <p>
                  Are you sure you want to delete
                  <strong id="umDeleteUserName">this user</strong>? This action cannot
                  be undone.
                </p>
              </div>
              <div class="um-modal-footer">
                <button
                  class="um-modal-button um-modal-button-cancel"
                  onclick="umCloseDeleteModal()"
                >
                  Cancel
                </button>
                <button
                  class="um-modal-button um-modal-button-confirm"
                  onclick="umConfirmDelete()"
                >
                  Delete
                </button>
              </div>
            </div>
          </div>

          <!-- User Detail Modal -->
          <div id="umUserDetailModal" class="um-modal-overlay">
            <div class="um-modal">
              <div class="um-modal-header">
                <h2 class="um-modal-title">User Details</h2>
                <button class="um-modal-close" onclick="umCloseUserDetailModal()">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"
                    ></path>
                  </svg>
                </button>
              </div>
              <div class="um-modal-body">
                <div id="umUserDetailContent">
                  <!-- User details will be inserted here -->
                </div>
              </div>
              <div class="um-modal-footer">
                <button
                  class="um-modal-button um-modal-button-cancel"
                  onclick="umCloseUserDetailModal()"
                >
                  Close
                </button>
              </div>
            </div>
          </div>

          <!-- Edit User Modal -->
          <div id="um-users-edit-modal" class="um-users-modal-wrapper" style="display: none;">
            <div class="um-users-modal-overlay"></div>
            <div class="um-users-modal-container">
              <div class="um-users-modal-header">
                <div class="um-users-modal-icon">
                  <i class="fas fa-user-edit"></i>
                </div>
                <h2 class="um-users-modal-title">Update User</h2>
                <button class="um-users-modal-close" id="um-users-close-edit-modal">
                  <i class="fas fa-times"></i>
                </button>
              </div>
                  
              <form class="um-users-modal-body" id="um-users-edit-form" enctype="multipart/form-data">
                <input type="hidden" name="id" id="um-users-edit-user-id">
                <input type="hidden" name="_method" value="POST">
                @csrf

                <div class="um-users-form-group">
                  <label for="um-users-edit-name" class="um-users-form-label">Full Name</label>
                  <input type="text" id="um-users-edit-name" name="name" class="um-users-form-input" placeholder="Enter full name" required>
                </div>
                      
                <div class="um-users-form-group">
                  <label for="um-users-edit-email" class="um-users-form-label">Email Address</label>
                  <input type="email" id="um-users-edit-email" name="email" class="um-users-form-input" placeholder="ex@email.com" required>
                </div>
                      
                <div class="um-users-form-group um-users-full-width">
                  <label for="um-users-edit-password" class="um-users-form-label">Password (Leave blank to keep current)</label>
                  <div class="um-users-password-container">
                    <input type="password" id="um-users-edit-password" name="password" class="um-users-form-input" placeholder="Enter new password">
                    <button type="button" class="um-users-password-toggle" id="um-users-edit-password-toggle">
                      <i class="fas fa-eye"></i>
                    </button>
                  </div>
                </div>
                
                <div class="um-users-form-group">
                  <label for="um-users-edit-plan" class="um-users-form-label">Plan</label>
                  <div class="um-users-select-container">
                    <select id="um-users-edit-plan" name="plan" class="um-users-form-select" required>
                      <option value="" disabled selected>Select a User Plan</option>
                      <option value="Free">Free</option>
                      <option value="Premium">Premium</option>
                      <option value="Super-Premium">Super Premium</option>
                    </select>
                  </div>
                </div>

                <div class="um-users-form-group">
                  <label for="um-users-edit-status" class="um-users-form-label">Status</label>
                  <div class="um-users-select-container">
                    <select id="um-users-edit-status" name="status" class="um-users-form-select" required>
                      <option value="" disabled selected>Select a User Status</option>
                      <option value="Active">Active</option>
                      <option value="Pending">Pending</option>
                      <option value="Inactive">Inactive</option>
                    </select>
                  </div>
                </div>

                <div class="um-users-form-group um-users-full-width">
                  <label class="um-users-form-label">Avatar (Optional)</label>
                  <div class="um-users-avatar-preview" id="um-users-edit-avatar-preview">
                    <i class="fas fa-user"></i>
                  </div>
                  <input type="file" id="um-users-edit-avatar" name="avatar" class="um-users-custom-file-input" accept="image/*">
                  <label for="um-users-edit-avatar" class="um-users-custom-file-label">Select New Avatar Image</label>
                </div>
              </form>
                  
              <div class="um-users-modal-actions">
                <button type="button" class="um-users-btn um-users-btn-cancel" id="um-users-cancel-edit">
                  Cancel
                </button>
                <button type="submit" id="um-users-edit-submit-btn" class="um-users-btn um-users-btn-submit">
                  <i class="fas fa-save"></i> Update User
                </button>
              </div>
            </div>
          </div>
        </main>
        <!-- / Content -->

        <!-- Footer: Start -->
        <footer class="mx-auto w-full max-w-[1280px] px-6 py-3.5 text-sm">
          <div class="flex items-center justify-between gap-3 max-lg:flex-col">
            <p class="text-base-content text-center">
              Copyright &copy; 2025
              All Rights Reserved | This Design Was Made By <a href="https://flyonui.com/" class="text-primary">Codelearn</a>
            </p>
          </div>
        </footer>
        <!-- Footer: End -->
      </div>
      <!-- / Layout Container -->
    </div>
    <!-- / Layout Wrapper -->

    <!-- Vendors JS -->
    <script src="{{ asset('dist/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('dist/libs/flyonui/dist/helper-apexcharts.js') }}"></script>
    <script src="{{ asset('js/dashboard/dashboard-datatable.js') }}"></script>
    <!-- FlyonUI JS -->
    <script src="{{ asset('dist/libs/flyonui/flyonui.js') }}"></script>
    <!-- Theme Utils JS -->
    <script src="{{ asset('dist/js/theme-utils.js') }}"></script>
    <!-- Main JS -->
    <script src="{{ asset('dist/js/main.js') }}"></script>
    <!-- Page JS -->
    <script src="{{ asset('dist/js/common-dashboard-free.js') }}"></script>
    <!-- SheetJS for Excel export -->
    <script src="https://cdn.sheetjs.com/xlsx-0.19.3/package/dist/xlsx.full.min.js"></script>
    <!-- jsPDF for PDF export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
  </body>
</html>
