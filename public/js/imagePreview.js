document.addEventListener("DOMContentLoaded", function () {
    let imageInput = document.getElementById("imageInput");
    let preview = document.getElementById("preview");

    if (imageInput) {
        imageInput.addEventListener("change", function (event) {
            let file = event.target.files[0];

            if (file) {
                let reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = "block"; // 画像を表示
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = "none"; // 画像なしなら非表示
            }
        });
    }

 // 🔹 Location（選択 or 手入力）処理
 let select = document.getElementById("locateSelect");
 let input = document.getElementById("customLocation");

 if (select && input) {
     select.addEventListener("change", function () {
         if (select.value === "custom") {
             input.classList.remove("d-none");
             input.setAttribute("name", "custom_locate");
             select.removeAttribute("name");
         } else {
             input.classList.add("d-none");
             input.removeAttribute("name");
             select.setAttribute("name", "locate");
         }
     });
 }
});