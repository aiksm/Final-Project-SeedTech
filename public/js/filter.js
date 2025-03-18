document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll(".filter-btn");

    buttons.forEach(button => {
        button.addEventListener("click", function () {
            let genre = this.dataset.genre; // dataset.category → dataset.genre

            fetch(`/posts/filter?genre=${genre}`) // URLパラメータも category → genre
                .then(response => response.json())
                .then(posts => {
                    let postList = document.getElementById("post-list");
                    postList.innerHTML = "";

                    posts.forEach(post => {
                        let postHTML = `
                            <div class="card mb-3" style="max-width: 540px;">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        <img src="" class="img-fluid rounded-start" alt="...">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">title: ${post.title}</h5>
                                            <p class="card-text">${post.body}</p>
                                            <p class="card-text"><small class="text-muted">${post.created_at}</small></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        postList.innerHTML += postHTML;
                    });
                })
                .catch(error => console.error("Error:", error));
        });
    });
});
