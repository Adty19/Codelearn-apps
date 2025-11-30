// testimonials-carousel.js
export default class TestimonialsCarousel {
    constructor() {
        this.currentSlide = 0;
        this.totalSlides = 3;
        this.wrapper = document.getElementById("testimonialsWrapper");
        this.prevBtn = document.getElementById("prevBtn");
        this.nextBtn = document.getElementById("nextBtn");
        this.paginationDots = document.querySelectorAll(".pagination-dot");

        this.init();
    }

    init() {
        this.setupEventListeners();
        this.updateCarousel();

        // Auto-play carousel
        setInterval(() => {
            this.nextSlide();
        }, 5000);
    }

    setupEventListeners() {
        this.prevBtn.addEventListener("click", () => this.prevSlide());
        this.nextBtn.addEventListener("click", () => this.nextSlide());

        this.paginationDots.forEach((dot, index) => {
            dot.addEventListener("click", () => this.goToSlide(index));
        });
    }

    updateCarousel() {
        const translateX = -this.currentSlide * 100;
        this.wrapper.style.transform = `translateX(${translateX}%)`;

        // Update pagination dots
        this.paginationDots.forEach((dot, index) => {
            if (index === this.currentSlide) {
                dot.className =
                    "pagination-dot w-3 h-3 rounded-full bg-primary transition-all duration-200";
            } else {
                dot.className =
                    "pagination-dot w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-all duration-200";
            }
        });
    }

    nextSlide() {
        this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
        this.updateCarousel();
    }

    prevSlide() {
        this.currentSlide =
            (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
        this.updateCarousel();
    }

    goToSlide(slideIndex) {
        this.currentSlide = slideIndex;
        this.updateCarousel();
    }
}
