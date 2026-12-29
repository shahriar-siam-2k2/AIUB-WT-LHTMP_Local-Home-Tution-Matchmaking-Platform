// Registration, add user, edit user and edit profile

const role = document.getElementById("role");
const division = document.getElementById("division");

// Load the areas of the chosen division
async function loadAreas() {
    const res = await fetch("index.php?action=areas_json&division=" + encodeURIComponent(division.value));
    if (!res.ok) {
        return;
    }

    const areas = await res.json();
    const area = document.getElementById("area");
    area.innerHTML = "";

    const first = document.createElement("option");
    first.setAttribute("value", "");
    first.textContent = "Select Area";
    area.appendChild(first);

    areas.forEach(function (name) {
        const option = document.createElement("option");
        option.setAttribute("value", name);
        option.textContent = name;
        area.appendChild(option);
    });
}

// Tell the user at once when an email address or phone number is already used
async function checkTaken(field, errorId, text) {
    const input = document.getElementById(field);
    const value = input.value;
    const id = document.getElementById("user_id").value;
    const res = await fetch("index.php?action=taken_json&field=" + field + "&id=" + id + "&value=" + encodeURIComponent(value));
    if (!res.ok || value !== input.value) {
        return;
    }

    const data = await res.json();
    document.getElementById(errorId).textContent = data.taken ? text : "";
}

// A coordinator cannot change the own area, so the field may be missing
if (division) {
    division.addEventListener("change", loadAreas);
}

// Only tutors and students have a grade
if (role) {
    role.addEventListener("change", function () {
        const show = role.value === "Tutor" || role.value === "Student";
        document.getElementById("gradeSection").setAttribute("class", show ? "form-fieldset" : "form-fieldset hidden");
    });
}

document.getElementById("email").addEventListener("change", function () {
    checkTaken("email", "emailTaken", "This email address is already used by another account.");
});

document.getElementById("phone").addEventListener("change", function () {
    checkTaken("phone", "phoneTaken", "This phone number is already used by another account.");
});
