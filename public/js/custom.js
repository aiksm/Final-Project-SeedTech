document.addEventListener("DOMContentLoaded", function () {
    var select = document.getElementById("locateSelect");
    var input = document.getElementById("customLocation");

    select.addEventListener("change", function () {
        if (select.value === "custom") {
            input.classList.remove("d-none");
            input.setAttribute("name", "locate"); // `input` の値をフォーム送信
            select.removeAttribute("name"); // `select` の値を無効化
        } else {
            input.classList.add("d-none");
            input.removeAttribute("name"); // `input` の値を無効化
            select.setAttribute("name", "locate"); // `select` を有効化
        }
    });
});
