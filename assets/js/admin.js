/* Rich text fields for the staff area. */
(function () {
    "use strict";

    document.querySelectorAll("[data-confirm]").forEach(function (el) {
        el.addEventListener("click", function (event) {
            if (!window.confirm(el.getAttribute("data-confirm") || "Are you sure?")) {
                event.preventDefault();
            }
        });
    });

    if (typeof Quill === "undefined") {
        return;
    }
    var toolbar = [
        [{ header: [2, 3, false] }],
        ["bold", "italic", "underline"],
        [{ list: "ordered" }, { list: "bullet" }],
        ["blockquote", "link", "clean"]
    ];
    document.querySelectorAll("[data-editor]").forEach(function (holder) {
        var inputId = holder.getAttribute("data-editor");
        var input = document.getElementById(inputId);
        if (!input || !input.form) {
            return;
        }
        var quill = new Quill(holder, { theme: "snow", modules: { toolbar: toolbar } });
        if (input.value) {
            quill.root.innerHTML = input.value;
        }
        input.form.addEventListener("submit", function () {
            input.value = quill.root.innerHTML === "<p><br></p>" ? "" : quill.root.innerHTML;
        });
    });
})();
