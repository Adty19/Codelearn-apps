<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>CodeLearn - Unlock Your Coding Potential with CodeLearn</title>
    <meta
      name="description"
      content="CodeLearn is your gateway to mastering coding and design skills. Explore our wide range of online courses, learn from expert instructors, and join a community of passionate learners."
    />
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Swiper CSS -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />
    <!-- Font Awesome -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <!-- Google Font -->
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
      rel="stylesheet"
    />
    <!-- Landing Page CSS Custom -->
    <link rel="stylesheet" href="{{ asset('css/landingPage/landing-page.css') }}" />
    <!-- Tailwind Config -->
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              primary: "#10B981",
              secondary: "#0f172a",
              accent: "#F59E0B",
            },
            keyframes: {
              float: {
                "0%,100%": { transform: "translateY(0)" },
                "50%": { transform: "translateY(-12px)" },
              },
              slideUp: {
                "0%": { transform: "translateY(18px)", opacity: "0" },
                "100%": { transform: "translateY(0)", opacity: "1" },
              },
            },
            animation: {
              float: "float 6s ease-in-out infinite",
              slideUp: "slideUp 0.7s ease-out both",
            },
          },
        },
      };
    </script>
  </head>
  <body class="antialiased font-sans">
    <!-- NAV -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-white shadow-sm">
      <div
        class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between"
      >
        <!-- Logo -->
        <div class="flex items-center gap-3">
          <div
            class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-white shadow-sm"
          >
            <i class="fas fa-graduation-cap"></i>
          </div>
          <div class="text-lg font-extrabold tracking-tight text-gray-900">
            CodeLearn
          </div>
        </div>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center gap-8">
          <a
            href="#home"
            class="text-sm font-medium text-slate-700 hover:text-primary transition-colors duration-200"
            >Home</a
          >
          <a
            href="#courses"
            class="text-sm font-medium text-slate-700 hover:text-primary transition-colors duration-200"
            >Courses</a
          >
          <a
            href="#instructors"
            class="text-sm font-medium text-slate-700 hover:text-primary transition-colors duration-200"
            >Instructor</a
          >
          <a
            href="#blog"
            class="text-sm font-medium text-slate-700 hover:text-primary transition-colors duration-200"
            >Blog</a
          >
          <a
            href="{{ route('login') }}"
            class="w-full bg-primary text-white px-4 py-3 rounded-lg font-medium shadow-lg hover:bg-primary/90 transition-all duration-200"
            >Sign In</a
          >
        </div>

        <!-- Mobile Menu Button -->
        <button
          id="mobileToggle"
          class="md:hidden p-2 text-slate-700 hover:text-primary hover:bg-gray-50 rounded-lg transition-all duration-200"
        >
          <i id="menuIcon" class="fas fa-bars text-xl"></i>
        </button>
      </div>

      <!-- Mobile Menu Dropdown -->
      <div
        id="mobileMenu"
        class="md:hidden bg-white border-t border-gray-100 shadow-lg overflow-hidden max-h-0 transition-all duration-300 ease-out"
      >
        <nav class="px-4 py-2 space-y-1">
          <a
            href="#home"
            class="mobile-nav-link block px-4 py-3 text-gray-700 hover:text-primary hover:bg-primary/5 rounded-lg transition-all duration-200 font-medium"
          >
            <i class="fas fa-home w-5 mr-3 text-gray-400"></i>
            Home
          </a>
          <a
            href="#courses"
            class="mobile-nav-link block px-4 py-3 text-gray-700 hover:text-primary hover:bg-primary/5 rounded-lg transition-all duration-200 font-medium"
          >
            <i class="fas fa-book-open w-5 mr-3 text-gray-400"></i>
            Courses
          </a>
          <a
            href="#instructors"
            class="mobile-nav-link block px-4 py-3 text-gray-700 hover:text-primary hover:bg-primary/5 rounded-lg transition-all duration-200 font-medium"
          >
            <i class="fas fa-chalkboard-teacher w-5 mr-3 text-gray-400"></i>
            Instructor
          </a>
          <a
            href="#blog"
            class="mobile-nav-link block px-4 py-3 text-gray-700 hover:text-primary hover:bg-primary/5 rounded-lg transition-all duration-200 font-medium"
          >
            <i class="fas fa-blog w-5 mr-3 text-gray-400"></i>
            Blog
          </a>
          <div class="px-4 py-3">
            <button
              class="w-full bg-primary text-white px-4 py-3 rounded-lg font-medium shadow-lg hover:bg-primary/90 transition-all duration-200"
            >
              <i class="fas fa-user-plus mr-2"></i>
              Register Now
            </button>
          </div>
        </nav>
      </div>
    </nav>

    <!-- HERO -->
    <header id="home" class="pt-24 pb-20 relative overflow-hidden">
      <!-- decorative -->
      <div
        class="hero-deco right-10 top-6 w-48 h-48 bg-[rgba(16,185,129,0.08)]"
      ></div>
      <div
        class="hero-deco left-6 bottom-4 w-36 h-36 bg-[rgba(99,102,241,0.06)]"
      ></div>

      <div
        class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center"
      >
        <div class="space-y-6">
          <div
            class="inline-flex items-center gap-3 bg-white rounded-full px-3 py-1 shadow-sm"
          >
            <span class="w-2 h-2 rounded-full bg-primary inline-block"></span>
            <span class="text-sm font-medium text-slate-600"
              >Get to Know Us</span
            >
          </div>

          <h1
            class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight text-slate-900 animate-slideUp"
          >
            Turn Your Vision into Reality with a
            <span class="block text-primary">Scalable Learning Experience</span>
          </h1>

          <p class="text-slate-600 max-w-xl text-lg">
            Explore a wide range of online courses in coding and design — all in
            one place. Learn anytime, anywhere, with expert instructors and
            interactive lessons specifically designed to enhance your skills to
            the fullest.
          </p>

          <div class="flex gap-4 flex-wrap">
            <button
              class="relative overflow-hidden bg-primary text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1"
            >
              Let's start
            </button>
            <button
              class="relative overflow-hidden border border-slate-200 text-slate-700 px-6 py-3 rounded-lg font-semibold hover:border-primary hover:text-primary"
            >
              Learn More
            </button>
          </div>

          <!-- quick stats inline (small) -->
          <div class="mt-8 flex gap-6">
            <div class="text-center">
              <div class="text-2xl font-bold text-slate-900">15k+</div>
              <div class="text-sm text-slate-600">Trained Students</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-slate-900">45k+</div>
              <div class="text-sm text-slate-600">Student Enrolled</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-slate-900">125+</div>
              <div class="text-sm text-slate-600">Top Instructors</div>
            </div>
          </div>
        </div>

        <!-- right hero image with badges -->
        <div class="relative flex justify-center lg:justify-end">
          <div class="relative w-full max-w-md">
            <img
              class="rounded-2xl shadow-2xl w-full h-auto object-cover"
              src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
              alt="Hero"
            />
            <!-- badges -->
            <div
              class="absolute -top-4 -right-6 bg-white p-3 rounded-2xl shadow-lg flex items-center gap-3 parallax"
              data-speed="5"
            >
              <div
                class="w-9 h-9 bg-primary rounded-full flex items-center justify-center text-white"
              >
                <i class="fas fa-trophy"></i>
              </div>
              <div class="text-sm font-medium">Top Rated</div>
            </div>
            <div
              class="absolute -bottom-4 -left-6 bg-white p-2 rounded-full shadow-md animate-float"
            >
              <i class="fas fa-rocket text-primary"></i>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 pb-20">
      <!-- About / Empowering Section -->
      <section id="about" class="mt-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          <!-- Left side (images + phone box) -->
          <div class="flex gap-6 relative">
            <!-- Portrait image -->
            <div class="relative flex-1">
              <img
                src="https://images.unsplash.com/photo-1607746882042-944635dfe10e"
                alt="student"
                class="w-full h-[340px] object-cover rounded-l-3xl"
              />
              <!-- Phone box -->
              <div
                class="absolute -bottom-8 left-6 bg-green-100 text-slate-900 px-6 py-4 rounded-xl shadow-md flex items-center gap-3"
              >
                <div
                  class="w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center"
                >
                  <i class="fas fa-phone"></i>
                </div>
                <div>
                  <p class="text-sm text-slate-600">Our Phone Number</p>
                  <p class="font-semibold">+258 123 1234</p>
                </div>
              </div>
            </div>
            <!-- Landscape image -->
            <div class="flex-1">
              <img
                src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b"
                alt="team"
                class="w-full h-[300px] object-cover rounded-r-3xl"
              />
            </div>
          </div>

          <!-- Right side (text + stats + CTA + illustration) -->
          <div class="space-y-6 relative">
            <span
              class="inline-flex items-center gap-2 bg-green-100 text-primary px-4 py-1 rounded-full text-sm font-medium"
            >
              <i class="fas fa-bolt"></i> Get to Know Us
            </span>
            <h2 class="text-3xl md:text-4xl font-bold">
              Unlock Your Potential with Innovative Learning
            </h2>
            <p class="text-slate-600 max-w-xl">
              At CodeLearn, we provide a diverse range of online courses in
              coding, design, and more, all led by experienced instructors.
              Whether you're looking to boost your career or develop new skills,
              our flexible platform supports your learning journey—anytime,
              anywhere.
            </p>
            <div class="grid grid-cols-2 gap-6 mb-8">
              <div class="flex items-center space-x-3">
                <div
                  class="w-8 h-8 bg-primary/20 rounded-full flex items-center justify-center"
                >
                  <i class="fas fa-check text-primary"></i>
                </div>
                <span class="text-gray-700">2.6K+ Registered Students</span>
              </div>
              <div class="flex items-center space-x-3">
                <div
                  class="w-8 h-8 bg-primary/20 rounded-full flex items-center justify-center"
                >
                  <i class="fas fa-check text-primary"></i>
                </div>
                <span class="text-gray-700">2.8K+ Premium Courses</span>
              </div>
            </div>
            <button
              class="mt-6 bg-primary text-white px-6 py-3 rounded-lg font-medium shadow-md hover:shadow-lg hover:-translate-y-1 transform transition-all duration-200"
            >
              Read More
            </button>
          </div>
        </div>
      </section>

      <!-- Courses Section -->
      <section id="courses" class="mt-24">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
          <!-- sidebar -->
          <aside
            class="w-full lg:w-64 bg-white rounded-2xl p-4 lg:p-6 shadow-sm lg:sticky lg:top-28 lg:self-start"
          >
            <h4 class="text-sm text-slate-500 font-semibold mb-4">
              Explore Our Featured Courses
            </h4>
            <input
              id="searchInput"
              placeholder="Search courses..."
              class="w-full border rounded-lg px-3 py-2 text-sm mb-4"
            />

            <!-- Mobile: Horizontal scrollable nav -->
            <div class="lg:hidden relative">
              <!-- Gradient fade indicators -->
              <div
                class="absolute left-0 top-0 bottom-0 w-4 bg-gradient-to-r from-white to-transparent z-10 pointer-events-none"
              ></div>
              <div
                class="absolute right-0 top-0 bottom-0 w-4 bg-gradient-to-l from-white to-transparent z-10 pointer-events-none"
              ></div>

              <nav
                id="mobileNav"
                class="flex gap-3 overflow-x-auto pb-2 mobile-scrollbar"
              >
                <button
                  class="course-filter text-nowrap px-4 py-2 rounded-lg bg-primary text-white font-medium text-sm flex-shrink-0"
                  data-category="all"
                >
                  All Courses
                </button>
                <button
                  class="course-filter text-nowrap px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm flex-shrink-0"
                  data-category="study-skills"
                >
                  Smart Study Skills
                </button>
                <button
                  class="course-filter text-nowrap px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm flex-shrink-0"
                  data-category="digital-basics"
                >
                  Digital Basics
                </button>
                <button
                  class="course-filter text-nowrap px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm flex-shrink-0"
                  data-category="web-development"
                >
                  Web Development
                </button>
                <button
                  class="course-filter text-nowrap px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm flex-shrink-0"
                  data-category="ui-ux"
                >
                  UI/UX
                </button>
                <button
                  class="course-filter text-nowrap px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm flex-shrink-0"
                  data-category="business"
                >
                  Business
                </button>
              </nav>
            </div>

            <!-- Desktop: Vertical nav -->
            <div class="hidden lg:block">
              <nav class="flex flex-col gap-3">
                <button
                  class="course-filter text-left px-3 py-2 rounded-lg bg-primary text-white font-medium"
                  data-category="all"
                >
                  All Courses
                </button>
                <button
                  class="course-filter text-left px-3 py-2 rounded-lg bg-slate-100 text-slate-700"
                  data-category="study-skills"
                >
                  Smart Study Skills
                </button>
                <button
                  class="course-filter text-left px-3 py-2 rounded-lg bg-slate-100 text-slate-700"
                  data-category="digital-basics"
                >
                  Digital Basics
                </button>
                <button
                  class="course-filter text-left px-3 py-2 rounded-lg bg-slate-100 text-slate-700"
                  data-category="web-development"
                >
                  Web Development
                </button>
                <button
                  class="course-filter text-left px-3 py-2 rounded-lg bg-slate-100 text-slate-700"
                  data-category="ui-ux"
                >
                  UI/UX
                </button>
                <button
                  class="course-filter text-left px-3 py-2 rounded-lg bg-slate-100 text-slate-700"
                  data-category="business"
                >
                  Business
                </button>
              </nav>
            </div>
          </aside>

          <!-- grid -->
          <div class="flex-1 min-w-0">
            <div class="text-center mb-8 lg:mb-16">
              <h2
                class="text-2xl lg:text-3xl xl:text-4xl font-bold text-gray-900 mb-4"
              >
                Find Your From The Feature Courses
              </h2>
              <p
                class="text-base lg:text-lg text-gray-600 max-w-2xl mx-auto px-4"
              >
                Choose from hundreds of high-quality courses designed by experts
                in their fields.
              </p>
            </div>
            <div
              id="coursesGrid"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-4 lg:gap-6"
            >
              <!-- Loading indicator -->
              <div
                id="loadingIndicator"
                class="col-span-full text-center py-8 hidden"
              >
                <div class="inline-flex items-center gap-2 text-primary">
                  <i class="fas fa-spinner fa-spin"></i>
                  Loading courses...
                </div>
              </div>

              <!-- No results message -->
              <div id="noResults" class="col-span-full text-center py-8 hidden">
                <div class="text-gray-500">
                  <i class="fas fa-search text-4xl mb-4"></i>
                  <p>No courses found matching your criteria.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Instructors Section -->
      <section id="instructors" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="text-center mb-16">
            <div class="flex items-center justify-center mb-4">
              <i
                class="fas fa-chalkboard-teacher text-primary text-2xl mr-3"
              ></i>
              <span class="text-primary font-semibold">Instructor Team</span>
            </div>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">
              Meet Our Expert Instructor
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
              Learn from experienced experts who have helped thousands of
              students achieve their career goals.
            </p>
          </div>

          <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Instructor 1 -->
            <div
              class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 instructor-card group"
            >
              <div class="relative overflow-hidden rounded-t-xl">
                <img
                  src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                  alt="Michael Johnson"
                  class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500"
                />
                <div
                  class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                ></div>
                <div
                  class="absolute bottom-4 left-4 right-4 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                >
                  <div class="flex space-x-3 justify-center">
                    <a
                      href="#"
                      class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30"
                    >
                      <i class="fab fa-linkedin text-sm"></i>
                    </a>
                    <a
                      href="#"
                      class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30"
                    >
                      <i class="fab fa-twitter text-sm"></i>
                    </a>
                    <a
                      href="#"
                      class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30"
                    >
                      <i class="fas fa-envelope text-sm"></i>
                    </a>
                  </div>
                </div>
              </div>
              <div class="p-6 text-center">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">
                  Michael Johnson
                </h3>
                <p class="text-primary font-medium mb-2">
                  Senior UI/UX Designer
                </p>
                <p class="text-gray-600 text-sm mb-4">
                  UI/UX at Google & Apple
                </p>
                <div
                  class="flex items-center justify-center space-x-4 text-sm text-gray-500"
                >
                  <span class="flex items-center">
                    <i class="fas fa-users mr-1"></i>
                    15K+ siswa
                  </span>
                  <span class="flex items-center">
                    <i class="fas fa-star mr-1 text-yellow-400"></i>
                    4.9
                  </span>
                </div>
              </div>
            </div>

            <!-- Instructor 2 -->
            <div
              class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 instructor-card group"
            >
              <div class="relative overflow-hidden rounded-t-xl">
                <img
                  src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                  alt="Daniel Smith"
                  class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500"
                />
                <div
                  class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                ></div>
                <div
                  class="absolute bottom-4 left-4 right-4 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                >
                  <div class="flex space-x-3 justify-center">
                    <a
                      href="#"
                      class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30"
                    >
                      <i class="fab fa-linkedin text-sm"></i>
                    </a>
                    <a
                      href="#"
                      class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30"
                    >
                      <i class="fab fa-github text-sm"></i>
                    </a>
                    <a
                      href="#"
                      class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30"
                    >
                      <i class="fas fa-envelope text-sm"></i>
                    </a>
                  </div>
                </div>
              </div>
              <div class="p-6 text-center">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">
                  Daniel Smith
                </h3>
                <p class="text-primary font-medium mb-2">
                  Full Stack Developer
                </p>
                <p class="text-gray-600 text-sm mb-4">
                  Ex-Lead Engineer di Netflix
                </p>
                <div
                  class="flex items-center justify-center space-x-4 text-sm text-gray-500"
                >
                  <span class="flex items-center">
                    <i class="fas fa-users mr-1"></i>
                    12K+ siswa
                  </span>
                  <span class="flex items-center">
                    <i class="fas fa-star mr-1 text-yellow-400"></i>
                    4.8
                  </span>
                </div>
              </div>
            </div>

            <!-- Instructor 3 -->
            <div
              class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 instructor-card group"
            >
              <div class="relative overflow-hidden rounded-t-xl">
                <img
                  src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                  alt="Olivia Davis"
                  class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500"
                />
                <div
                  class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                ></div>
                <div
                  class="absolute bottom-4 left-4 right-4 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                >
                  <div class="flex space-x-3 justify-center">
                    <a
                      href="#"
                      class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30"
                    >
                      <i class="fab fa-linkedin text-sm"></i>
                    </a>
                    <a
                      href="#"
                      class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30"
                    >
                      <i class="fab fa-instagram text-sm"></i>
                    </a>
                    <a
                      href="#"
                      class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30"
                    >
                      <i class="fas fa-envelope text-sm"></i>
                    </a>
                  </div>
                </div>
              </div>
              <div class="p-6 text-center">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">
                  Olivia Davis
                </h3>
                <p class="text-primary font-medium mb-2">
                  Marketing Strategist
                </p>
                <p class="text-gray-600 text-sm mb-4">CMO di startup unicorn</p>
                <div
                  class="flex items-center justify-center space-x-4 text-sm text-gray-500"
                >
                  <span class="flex items-center">
                    <i class="fas fa-users mr-1"></i>
                    8K+ siswa
                  </span>
                  <span class="flex items-center">
                    <i class="fas fa-star mr-1 text-yellow-400"></i>
                    4.7
                  </span>
                </div>
              </div>
            </div>

            <!-- Instructor 4 -->
            <div
              class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 instructor-card group"
            >
              <div class="relative overflow-hidden rounded-t-xl">
                <img
                  src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                  alt="Ava Martinez"
                  class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500"
                />
                <div
                  class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                ></div>
                <div
                  class="absolute bottom-4 left-4 right-4 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                >
                  <div class="flex space-x-3 justify-center">
                    <a
                      href="#"
                      class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30"
                    >
                      <i class="fab fa-linkedin text-sm"></i>
                    </a>
                    <a
                      href="#"
                      class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30"
                    >
                      <i class="fab fa-dribbble text-sm"></i>
                    </a>
                    <a
                      href="#"
                      class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30"
                    >
                      <i class="fas fa-envelope text-sm"></i>
                    </a>
                  </div>
                </div>
              </div>
              <div class="p-6 text-center">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">
                  Ava Martinez
                </h3>
                <p class="text-primary font-medium mb-2">Data Scientist</p>
                <p class="text-gray-600 text-sm mb-4">
                  AI Research Lead di Microsoft
                </p>
                <div
                  class="flex items-center justify-center space-x-4 text-sm text-gray-500"
                >
                  <span class="flex items-center">
                    <i class="fas fa-users mr-1"></i>
                    9K+ siswa
                  </span>
                  <span class="flex items-center">
                    <i class="fas fa-star mr-1 text-yellow-400"></i>
                    4.9
                  </span>
                </div>
              </div>
            </div>
          </div>

          <div class="text-center mt-12">
            <button
              class="bg-primary text-white px-8 py-3 rounded-lg font-semibold hover:bg-primary/90 transform hover:scale-105"
            >
              Lihat Semua Instruktur
            </button>
          </div>
        </div>
      </section>

      <!-- Testimonials Section -->
      <section
        id="testimonials"
        class="mt-16 py-16 bg-gradient-to-br from-gray-50 to-white"
      >
        <div class="max-w-6xl mx-auto px-4">
          <!-- Header with decorative elements -->
          <div class="text-center mb-16 relative">
            <!-- Decorative ribbon -->
            <div class="inline-block mb-4">
              <div class="relative">
                <span
                  class="bg-primary/10 text-primary px-4 py-2 rounded-full text-sm font-medium border border-primary/20"
                >
                  Testimonial
                </span>
              </div>
            </div>

            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">
              What Our Student Have To Say
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
              Our students are at the core of everything we do. We create
              simple, effective learning that builds skills, boosts confidence,
              and delivers real results. Their success stories inspire us every
              day.
            </p>

            <!-- Decorative rocket -->
            <div class="absolute top-0 right-8 hidden lg:block">
              <i
                class="fas fa-rocket text-4xl text-primary/20 transform rotate-45"
              ></i>
            </div>
          </div>

          <!-- Testimonials Carousel -->
          <div class="relative">
            <div class="testimonials-container pb-10 overflow-hidden">
              <div
                class="testimonials-wrapper flex transition-transform duration-500 ease-in-out"
                id="testimonialsWrapper"
              >
                <!-- Testimonial 1 -->
                <div class="testimonial-slide w-full flex-shrink-0 px-4">
                  <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                    <!-- Left Testimonial -->
                    <div
                      class="testimonial-card bg-white rounded-2xl p-8 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300"
                    >
                      <div class="flex items-center gap-1 text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                      </div>
                      <p class="text-gray-700 mb-6 leading-relaxed">
                        "I can't thank enough for the incredible courses they
                        offer. I completed the Web Development Fundamentals
                        course, and it not only gave me the skills."
                      </p>
                      <div class="flex items-center gap-3">
                        <img
                          src="https://images.unsplash.com/photo-1534528741775-53994a69daeb"
                          class="w-12 h-12 rounded-full object-cover border-2 border-gray-200"
                          alt="Kabir Nishat"
                        />
                        <div>
                          <div class="font-semibold text-gray-900">
                            Kabir Nishat
                          </div>
                          <div class="text-sm text-gray-500">
                            UI/UX Designer
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Right Testimonial -->
                    <div
                      class="testimonial-card bg-white rounded-2xl p-8 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300"
                    >
                      <div class="flex items-center gap-1 text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                      </div>
                      <p class="text-gray-700 mb-6 leading-relaxed">
                        "I can't thank enough for the incredible courses they
                        offer. I completed the Web Development Fundamentals
                        course, and it not only gave me the skills."
                      </p>
                      <div class="flex items-center gap-3">
                        <img
                          src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d"
                          class="w-12 h-12 rounded-full object-cover border-2 border-gray-200"
                          alt="Kabir Nishat"
                        />
                        <div>
                          <div class="font-semibold text-gray-900">
                            Kabir Nishat
                          </div>
                          <div class="text-sm text-gray-500">
                            UI/UX Designer
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-slide w-full flex-shrink-0 px-4">
                  <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                    <!-- Left Testimonial -->
                    <div
                      class="testimonial-card bg-white rounded-2xl p-8 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300"
                    >
                      <div class="flex items-center gap-1 text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                      </div>
                      <p class="text-gray-700 mb-6 leading-relaxed">
                        "I can't thank enough for the incredible courses they
                        offer. I completed the Web Development Fundamentals
                        course, and it not only gave me the skills."
                      </p>
                      <div class="flex items-center gap-3">
                        <img
                          src="https://images.unsplash.com/photo-1534528741775-53994a69daeb"
                          class="w-12 h-12 rounded-full object-cover border-2 border-gray-200"
                          alt="Kabir Nishat"
                        />
                        <div>
                          <div class="font-semibold text-gray-900">
                            Kabir Nishat
                          </div>
                          <div class="text-sm text-gray-500">
                            UI/UX Designer
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Right Testimonial -->
                    <div
                      class="testimonial-card bg-white rounded-2xl p-8 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300"
                    >
                      <div class="flex items-center gap-1 text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                      </div>
                      <p class="text-gray-700 mb-6 leading-relaxed">
                        "I can't thank enough for the incredible courses they
                        offer. I completed the Web Development Fundamentals
                        course, and it not only gave me the skills."
                      </p>
                      <div class="flex items-center gap-3">
                        <img
                          src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d"
                          class="w-12 h-12 rounded-full object-cover border-2 border-gray-200"
                          alt="Kabir Nishat"
                        />
                        <div>
                          <div class="font-semibold text-gray-900">
                            Kabir Nishat
                          </div>
                          <div class="text-sm text-gray-500">
                            UI/UX Designer
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-slide w-full flex-shrink-0 px-4">
                  <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                    <!-- Left Testimonial -->
                    <div
                      class="testimonial-card bg-white rounded-2xl p-8 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300"
                    >
                      <div class="flex items-center gap-1 text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                      </div>
                      <p class="text-gray-700 mb-6 leading-relaxed">
                        "I can't thank enough for the incredible courses they
                        offer. I completed the Web Development Fundamentals
                        course, and it not only gave me the skills."
                      </p>
                      <div class="flex items-center gap-3">
                        <img
                          src="https://images.unsplash.com/photo-1534528741775-53994a69daeb"
                          class="w-12 h-12 rounded-full object-cover border-2 border-gray-200"
                          alt="Kabir Nishat"
                        />
                        <div>
                          <div class="font-semibold text-gray-900">
                            Kabir Nishat
                          </div>
                          <div class="text-sm text-gray-500">
                            UI/UX Designer
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Right Testimonial -->
                    <div
                      class="testimonial-card bg-white rounded-2xl p-8 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300"
                    >
                      <div class="flex items-center gap-1 text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                      </div>
                      <p class="text-gray-700 mb-6 leading-relaxed">
                        "I can't thank enough for the incredible courses they
                        offer. I completed the Web Development Fundamentals
                        course, and it not only gave me the skills."
                      </p>
                      <div class="flex items-center gap-3">
                        <img
                          src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d"
                          class="w-12 h-12 rounded-full object-cover border-2 border-gray-200"
                          alt="Kabir Nishat"
                        />
                        <div>
                          <div class="font-semibold text-gray-900">
                            Kabir Nishat
                          </div>
                          <div class="text-sm text-gray-500">
                            UI/UX Designer
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Navigation Controls -->
            <div class="flex items-center justify-center mt-8 gap-4">
              <button
                id="prevBtn"
                class="w-12 h-12 rounded-full bg-white shadow-lg border border-gray-200 flex items-center justify-center hover:bg-gray-50 transition-all duration-200 hover:shadow-xl"
              >
                <i class="fas fa-chevron-left text-gray-600"></i>
              </button>

              <!-- Pagination dots -->
              <div class="flex items-center gap-2" id="pagination">
                <button
                  class="pagination-dot w-3 h-3 rounded-full bg-primary transition-all duration-200"
                  data-slide="0"
                ></button>
                <button
                  class="pagination-dot w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-all duration-200"
                  data-slide="1"
                ></button>
                <button
                  class="pagination-dot w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-all duration-200"
                  data-slide="2"
                ></button>
              </div>

              <button
                id="nextBtn"
                class="w-12 h-12 rounded-full bg-primary text-white shadow-lg flex items-center justify-center hover:bg-primary/90 transition-all duration-200 hover:shadow-xl"
              >
                <i class="fas fa-chevron-right"></i>
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- Blog Section -->
      <section id="blog" class="mt-20">
        <div class="grid lg:grid-cols-2 gap-12 items-start">
          <!-- Left side (title + desc + btn + illustration) -->
          <div class="flex flex-col justify-center h-full">
            <div class="space-y-6">
              <h3 class="text-3xl font-bold">Latest Blog</h3>
              <p class="text-slate-600 max-w-md">
                In today's fast-paced world, online classes have become more
                than just a trend—they're a necessity. With the flexibility to
                learn anytime, anywhere, students can now balance education with
                their personal lives.
              </p>
              <button
                class="bg-primary text-white px-6 py-3 rounded-lg font-medium shadow-md hover:shadow-lg hover:-translate-y-1 transform transition-all duration-200"
              >
                Read More
              </button>
            </div>

            <!-- Centered Illustration -->
            <div class="flex justify-center items-center mt-4">
              <div class="relative">
                <img
                  src="assets/images/stikers/social-media-marketing.png"
                  alt="Blog Illustration"
                  class="w-80"
                />
              </div>
            </div>
          </div>

          <!-- Right side (blog cards) -->
          <div class="space-y-6">
            <!-- Blog Card 1 -->
            <article
              class="rounded-2xl bg-green-100 p-6 shadow hover:shadow-lg transition-shadow duration-200"
            >
              <div class="flex gap-5">
                <img
                  src="https://images.unsplash.com/photo-1581291518857-4e27b48ff24e"
                  alt="blog1"
                  class="w-28 h-28 rounded-lg object-cover flex-shrink-0"
                />
                <div class="flex-1 min-w-0">
                  <p class="text-sm text-slate-500 mb-1">Aug 27, 2024</p>
                  <h4 class="text-lg font-semibold mb-2 text-gray-900">
                    Why Household Management Matter
                  </h4>
                  <p class="text-slate-600 text-sm mb-3 leading-relaxed">
                    Whether you're preparing for exams, learning a new skill, or
                    upgrading your career, online learning gives you access...
                  </p>
                  <button
                    class="text-sm bg-primary text-white px-4 py-2 rounded-lg font-medium hover:bg-primary/90 transition-colors duration-200"
                  >
                    Read More
                  </button>
                </div>
              </div>
            </article>

            <!-- Blog Card 2 -->
            <article
              class="rounded-2xl bg-green-50 p-6 shadow hover:shadow-lg transition-shadow duration-200"
            >
              <div class="flex gap-5">
                <img
                  src="https://images.unsplash.com/photo-1552664730-d307ca884978"
                  alt="blog2"
                  class="w-28 h-28 rounded-lg object-cover flex-shrink-0"
                />
                <div class="flex-1 min-w-0">
                  <p class="text-sm text-slate-500 mb-1">Aug 27, 2024</p>
                  <h4 class="text-lg font-semibold mb-2 text-gray-900">
                    Why Choose Caring Heart for Household Managem...
                  </h4>
                  <p class="text-slate-600 text-sm mb-3 leading-relaxed">
                    Whether you're preparing for exams, learning a new skill, or
                    upgrading your career, online learning gives you access...
                  </p>
                  <button
                    class="text-sm bg-primary text-white px-4 py-2 rounded-lg font-medium hover:bg-primary/90 transition-colors duration-200"
                  >
                    Read More
                  </button>
                </div>
              </div>
            </article>
          </div>
        </div>
      </section>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white py-16 relative overflow-hidden">
      <div class="max-w-7xl mx-auto px-6">
        <div
          class="grid md:grid-cols-4 gap-10 md:gap-0 divide-y md:divide-y-0 md:divide-x divide-slate-700"
        >
          <!-- Left: Tagline + desc + socials -->
          <div class="pb-10 md:pb-0 md:pr-12">
            <h3 class="text-2xl font-bold mb-4">
              Let’s <span class="text-primary">Work</span> Together
            </h3>
            <p class="text-slate-300 text-sm leading-relaxed mb-6">
              Join us on your learning journey from the comfort of your home.
              Our online classes are designed to be interactive, flexible, and
              student-friendly. Whether you’re starting fresh or leveling up
              your skills, we’re here to support you every step of the way.
            </p>
            <!-- Social Icons -->
            <div class="flex gap-3">
              <a
                href="#"
                class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-primary hover:text-white transition"
              >
                <i class="fab fa-facebook-f"></i>
              </a>
              <a
                href="#"
                class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-primary hover:text-white transition"
              >
                <i class="fab fa-twitter"></i>
              </a>
              <a
                href="#"
                class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-primary hover:text-white transition"
              >
                <i class="fab fa-linkedin-in"></i>
              </a>
              <a
                href="#"
                class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-primary hover:text-white transition"
              >
                <i class="fab fa-instagram"></i>
              </a>
              <a
                href="#"
                class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-primary hover:text-white transition"
              >
                <i class="fab fa-telegram-plane"></i>
              </a>
            </div>
          </div>

          <!-- Quick Links -->
          <div class="pt-10 md:pt-0 md:px-12">
            <h6 class="font-semibold mb-4">Quick Link</h6>
            <ul class="space-y-3 text-slate-300 text-sm">
              <li><a href="#home" class="hover:text-primary">Home</a></li>
              <li><a href="#about" class="hover:text-primary">About Us</a></li>
              <li><a href="#courses" class="hover:text-primary">Course</a></li>
              <li><a href="#blog" class="hover:text-primary">Blog</a></li>
              <li>
                <a href="#contact" class="hover:text-primary">Contact Us</a>
              </li>
            </ul>
          </div>

          <!-- Contact -->
          <div class="pt-10 md:pt-0 md:px-12">
            <h6 class="font-semibold mb-4">Contact Us</h6>
            <ul class="space-y-3 text-slate-300 text-sm">
              <li class="flex items-center gap-2">
                <i class="fas fa-phone text-primary"></i> (303) 555-5558
              </li>
              <li class="flex items-center gap-2">
                <i class="fas fa-envelope text-primary"></i> example@gmail.com
              </li>
              <li class="flex items-center gap-2">
                <i class="fas fa-map-marker-alt text-primary"></i> 3605 Packer
                Rd
              </li>
            </ul>
          </div>

          <!-- Legal -->
          <div class="pt-10 md:pt-0 md:pl-12">
            <h6 class="font-semibold mb-4">Legal</h6>
            <ul class="space-y-3 text-slate-300 text-sm">
              <li>
                <a href="#" class="hover:text-primary">Privacy & Policy</a>
              </li>
              <li>
                <a href="#" class="hover:text-primary">Terms of Condition</a>
              </li>
            </ul>
          </div>
        </div>

        <!-- Bottom -->
        <div
          class="mt-12 border-t border-slate-800 pt-6 text-slate-400 text-sm text-center"
        >
          © 2025 Let’s Work Together. All rights reserved
        </div>
      </div>
    </footer>

    <!-- back to top -->
    <button
      id="backToTop"
      class="fixed right-6 bottom-6 w-12 h-12 rounded-full bg-primary text-white shadow-lg hidden"
    >
      <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Scripts Main.js Module Landing Page -->
    <script src="{{ asset('js/main.js') }}" type="module"></script>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></s>
    <script>
      const testiSwiper = new Swiper(".swiper", {
        loop: true,
        autoplay: { delay: 4000, disableOnInteraction: false },
        pagination: { el: ".swiper-pagination", clickable: true },
      });
    </script>

    <script>
      // Parallax effect untuk hero image badges
      document.addEventListener("mousemove", (e) => {
        document.querySelectorAll(".parallax").forEach((el) => {
          const speed = el.getAttribute("data-speed");
          const x = (window.innerWidth - e.pageX * speed) / 100;
          const y = (window.innerHeight - e.pageY * speed) / 100;
          el.style.transform = `translateX(${x}px) translateY(${y}px)`;
        });
      });
    </script>
  </body>
</html>
