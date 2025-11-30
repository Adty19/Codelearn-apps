// Navbar Scroll Effect Module
export default class NavbarScrollEffect {
    constructor() {
        this.navbar = document.getElementById("navbar");
        this.init();
    }

    init() {
        window.addEventListener("scroll", () => this.handleScroll());
    }

    handleScroll() {
        if (window.scrollY > 20) {
            this.navbar.classList.add("shadow-lg");
            this.navbar.classList.remove("shadow-sm");
        } else {
            this.navbar.classList.remove("shadow-lg");
            this.navbar.classList.add("shadow-sm");
        }
    }
}
