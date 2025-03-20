document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll(".filter-btn");
    const posts = document.querySelectorAll("#post-list .card");

    buttons.forEach(button => {
        button.addEventListener("click", function () {
            let selectedGenre = this.dataset.genre;

            posts.forEach(post => {
                let postGenre = post.dataset.genre;

                if (selectedGenre === "all" || postGenre === selectedGenre) {
                    post.style.display = "block"; // 表示
                } else {
                    post.style.display = "none";  // 非表示
                }
            });
        });
    });
});
