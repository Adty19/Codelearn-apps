// Mobile Navigation Module
export default class MobileNavigation {
    constructor() {
        this.mobileToggle = document.getElementById("mobileToggle");
        this.mobileMenu = document.getElementById("mobileMenu");
        this.menuIcon = document.getElementById("menuIcon");
        this.mobileNavLinks = document.querySelectorAll(".mobile-nav-link");
        this.isOpen = false;

        this.init();
    }

    init() {
        this.bindEvents();
    }

    bindEvents() {
        // Toggle menu
        this.mobileToggle.addEventListener("click", (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.toggleMenu();
        });

        // Close menu when clicking nav links
        this.mobileNavLinks.forEach((link) => {
            link.addEventListener("click", () => {
                setTimeout(() => this.closeMenu(), 150);
            });
        });

        // Close menu when clicking outside
        document.addEventListener("click", (e) => {
            if (this.isOpen && !e.target.closest("#navbar")) {
                this.closeMenu();
            }
        });

        // Close menu on escape key
        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape" && this.isOpen) {
                this.closeMenu();
            }
        });

        // Handle window resize
        window.addEventListener("resize", () => {
            if (window.innerWidth >= 768 && this.isOpen) {
                this.closeMenu();
            }
        });
    }

    toggleMenu() {
        if (this.isOpen) {
            this.closeMenu();
        } else {
            this.openMenu();
        }
    }

    openMenu() {
        this.isOpen = true;
        this.mobileMenu.style.maxHeight = this.mobileMenu.scrollHeight + "px";
        this.menuIcon.style.transform = "rotate(90deg)";
    }

    closeMenu() {
        this.isOpen = false;
        this.mobileMenu.style.maxHeight = "0px";
        this.menuIcon.style.transform = "rotate(0deg)";
    }
}
