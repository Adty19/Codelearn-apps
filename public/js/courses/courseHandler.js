// Courses Handler
import { filterCourses } from "./courseFilter.js";
import { renderCourses } from "./courseRenderer.js";

export function setupEventListeners(courses) {
    // Category filter buttons (both mobile and desktop)
    document.querySelectorAll(".course-filter").forEach((button) => {
        button.addEventListener("click", function () {
            const category = this.getAttribute("data-category");
            const filteredCourses = filterCourses(courses, category, "");
            renderCourses(filteredCourses);
            updateActiveButton(this);
        });
    });

    // Search input
    const searchInput = document.getElementById("searchInput");
    searchInput.addEventListener("input", function () {
        const searchTerm = this.value.toLowerCase();
        const filteredCourses = filterCourses(courses, "all", searchTerm);
        renderCourses(filteredCourses);
    });
}

export function updateActiveButton(activeButton) {
    const category = activeButton.getAttribute("data-category");
    document.querySelectorAll(".course-filter").forEach((button) => {
        button.classList.toggle("active", button === activeButton);
    });
}
