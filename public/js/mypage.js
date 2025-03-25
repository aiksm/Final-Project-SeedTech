document.addEventListener("DOMContentLoaded", function () {
    const images = document.querySelectorAll(".fade-img");

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("fade-in");
                observer.unobserve(entry.target); // 一度表示されたら監視を解除
            }
        });
    }, { threshold: 0.3 }); // 30%見えたら発火

    images.forEach(img => observer.observe(img));
});