// intersection-observer.js
export default function intersectionObserver() {
    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = 1;
                    entry.target.style.transform = "translateY(0)";
                    entry.target.style.transition = "all 650ms ease-out";
                    io.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 }
    );

    document
        .querySelectorAll(
            "main section, header > div, .instructor-card, .course-card, .testimonial-card"
        )
        .forEach((el) => {
            el.style.opacity = 0;
            el.style.transform = "translateY(18px)";
            io.observe(el);
        });

    // Lazy load images with data-src
    const lazyImgs = document.querySelectorAll("img.lazy[data-src]");
    const imgObserver = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    const img = e.target;
                    img.src = img.dataset.src;
                    img.classList.remove("lazy");
                    obs.unobserve(img);
                }
            });
        },
        { threshold: 0.1 }
    );
    lazyImgs.forEach((i) => imgObserver.observe(i));
}
