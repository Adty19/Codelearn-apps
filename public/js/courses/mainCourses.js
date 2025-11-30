console.log("main-courses.js loaded");

import { coursesData } from "./coursesData.js";
import { renderCourses } from "./courseRenderer.js";
import { setupEventListeners } from "./courseHandler.js";

document.addEventListener("DOMContentLoaded", function () {
    console.log("DOM loaded, initializing courses");
    console.log("Total courses:", coursesData.length);

    renderCourses(coursesData);
    setupEventListeners(coursesData);
});
