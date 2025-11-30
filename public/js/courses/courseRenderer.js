// courseRenderer.js
export function renderCourses(courses) {
    const grid = document.getElementById("coursesGrid");
    const loadingIndicator = document.getElementById("loadingIndicator");
    const noResults = document.getElementById("noResults");

    const existingCourses = grid.querySelectorAll(".course-card");
    existingCourses.forEach((card) => card.remove());

    if (courses.length === 0) {
        noResults.classList.remove("hidden");
        return;
    } else {
        noResults.classList.add("hidden");
    }

    courses.forEach((course) => {
        const courseCard = createCourseCard(course);
        grid.appendChild(courseCard);
    });
}

function createCourseCard(course) {
    const article = document.createElement("article");
    article.className =
        "course-card bg-white rounded-2xl shadow-md overflow-hidden group transition-transform hover:-translate-y-2";

    article.innerHTML = `
        <div class="relative h-48 overflow-hidden">
            <img src="${course.image}" class="w-full h-full object-cover" alt="${course.title}" />
            <span class="absolute top-4 left-4 bg-white/90 text-xs font-semibold px-3 py-1 rounded-full shadow">
                ${course.categoryLabel}
            </span>
        </div>
        <div class="p-4 lg:p-5">
            <div class="flex items-center gap-3 mb-3">
                <img src="${course.instructorImage}" class="w-8 h-8 lg:w-9 lg:h-9 rounded-full border-2 border-white shadow" alt="${course.instructor}" />
                <div class="text-sm text-slate-600">${course.instructor}</div>
            </div>
            <h3 class="font-semibold text-slate-900 mb-2 group-hover:text-primary text-sm lg:text-base leading-tight">
                ${course.title}
            </h3>
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-1 text-yellow-400">
                    <i class="fas fa-star text-xs"></i>
                    <i class="fas fa-star text-xs"></i>
                    <i class="fas fa-star text-xs"></i>
                    <i class="fas fa-star text-xs"></i>
                    <i class="fas fa-star text-xs"></i>
                    <span class="text-xs text-slate-500 ml-2">(${course.rating})</span>
                </div>
                <div class="text-primary font-semibold text-sm lg:text-base">${course.price}</div>
            </div>
            <button class="w-full bg-primary text-white py-2 rounded-lg font-medium text-sm lg:text-base relative overflow-hidden">
                Daftar Kursus
            </button>
        </div>
    `;
    return article;
}
