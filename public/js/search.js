document.addEventListener("DOMContentLoaded", function () {
    const images = document.querySelectorAll(".fade-img");

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("fade-in");
                observer.unobserve(entry.target); 
            }
        });
    }, { threshold: 0.3 }); 

    images.forEach(img => observer.observe(img));
});