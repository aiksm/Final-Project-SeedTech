document.addEventListener("DOMContentLoaded", function() {
    const filterButtons = document.querySelectorAll(".filter-btn");
    const posts = document.querySelectorAll(".post-item");

    filterButtons.forEach(button => {
        button.addEventListener("click", function() {
            let selectedGenre = this.getAttribute("data-genre");

            posts.forEach(post => {
                let postGenre = post.getAttribute("data-genre");
                if (selectedGenre === "all" || postGenre == selectedGenre) {
                    post.style.display = "block"; // 表示
                } else {
                    post.style.display = "none";  // 非表示
                }
            });
        });
    });
});