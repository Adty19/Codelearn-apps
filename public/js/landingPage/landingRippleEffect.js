// ripple-effect.js
export default function rippleEffect() {
    document.querySelectorAll("button").forEach((btn) => {
        btn.addEventListener("click", function (ev) {
            const rect = this.getBoundingClientRect();
            const circle = document.createElement("span");
            circle.className = "ripple";
            circle.style.left = ev.clientX - rect.left - 20 + "px";
            circle.style.top = ev.clientY - rect.top - 20 + "px";
            circle.style.width = circle.style.height = "40px";
            this.appendChild(circle);
            setTimeout(() => circle.remove(), 700);
        });
    });
}
