// Eye button that shows and hides a password
function addPasswordToggle(inputId, buttonId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    let visible = false;

    document.getElementById(buttonId).addEventListener("click", function () {
        visible = !visible;
        input.setAttribute("type", visible ? "text" : "password");
        icon.setAttribute("src", visible ? "assets/img/eye-off.svg" : "assets/img/eye.svg");
    });
}

addPasswordToggle("password", "togglePassword", "passwordIcon");

// The login page has no confirm field
if (document.getElementById("confirm_password")) {
    addPasswordToggle("confirm_password", "toggleConfirm", "confirmIcon");
}
