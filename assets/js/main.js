/* Public interactions: AJAX forms and copy-link. Works without this file. */
(function () {
    "use strict";

    function showAlert(form, ok, message) {
        var slot = form.querySelector("[data-form-alert]");
        if (!slot) {
            return;
        }
        slot.hidden = false;
        slot.innerHTML = "";
        var box = document.createElement("div");
        box.className = "alert " + (ok ? "alert-success" : "alert-danger");
        box.textContent = message;
        slot.appendChild(box);
    }

    document.querySelectorAll(".ajax-form").forEach(function (form) {
        form.addEventListener("submit", function (event) {
            event.preventDefault();
            var button = form.querySelector('[type="submit"]');
            var original = button ? button.textContent : "";
            if (button) {
                button.disabled = true;
                button.textContent = form.getAttribute("data-sending") || original;
            }
            fetch(form.action, {
                method: "POST",
                headers: {
                    "X-Requested-With": "fetch",
                    "Accept": "application/json"
                },
                body: new FormData(form)
            }).then(function (response) {
                return response.json().then(function (data) {
                    return { okStatus: response.ok, data: data };
                });
            }).then(function (result) {
                var data = result.data || {};
                showAlert(form, !!data.ok, data.message || form.getAttribute("data-error-generic"));
                if (data.ok) {
                    form.reset();
                }
            }).catch(function () {
                showAlert(form, false, form.getAttribute("data-error-generic") || "Error");
            }).finally(function () {
                if (button) {
                    button.disabled = false;
                    button.textContent = original;
                }
            });
        });
    });

    document.querySelectorAll("[data-copy]").forEach(function (button) {
        button.addEventListener("click", function () {
            var value = button.getAttribute("data-copy") || "";
            var done = button.getAttribute("data-copied") || "Copied";
            var original = button.textContent;
            var restore = function () {
                button.textContent = done;
                window.setTimeout(function () {
                    button.textContent = original;
                }, 1800);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(value).then(restore).catch(function () {
                    window.prompt(original, value);
                });
            } else {
                window.prompt(original, value);
            }
        });
    });
})();
