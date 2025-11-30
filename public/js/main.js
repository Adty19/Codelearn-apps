// Main.js - Entry point for initializing UI components and effects
import MobileNavigation from "./landingPage/landingBackTop.js";
import NavbarScrollEffect from "./landingPage/landingIntersectionObserver.js";
import backToTop from "./landingPage/landingMobileNavigation.js";
import intersectionObserver from "./landingPage/landingNavbarScrollEffect.js";
import rippleEffect from "./landingPage/landingRippleEffect.js";
import TestimonialsCarousel from "./landingPage/landingTestimonials.js";
import "./courses/mainCourses.js";

document.addEventListener("DOMContentLoaded", () => {
    // Instantiate classes with 'new' keyword
    new MobileNavigation();
    new NavbarScrollEffect();
    new TestimonialsCarousel();

    // Call functions directly (no 'new' keyword)
    backToTop();
    intersectionObserver();
    rippleEffect();
});
