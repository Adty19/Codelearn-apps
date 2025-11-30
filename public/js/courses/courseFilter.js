// Courses Filtering Logic
let currentCategory = "all";
let currentSearchTerm = "";

// Filter courses based on category and search term
export function filterCourses(courses, category, searchTerm) {
    currentCategory = category;
    currentSearchTerm = searchTerm;
    let filteredCourses = courses;

    // Filter by category
    if (category !== "all") {
        filteredCourses = filteredCourses.filter(
            (course) => course.category === category
        );
    }

    // Filter by search term
    if (searchTerm) {
        filteredCourses = filteredCourses.filter(
            (course) =>
                course.title.toLowerCase().includes(searchTerm) ||
                course.instructor.toLowerCase().includes(searchTerm) ||
                course.categoryLabel.toLowerCase().includes(searchTerm)
        );
    }

    return filteredCourses;
}
