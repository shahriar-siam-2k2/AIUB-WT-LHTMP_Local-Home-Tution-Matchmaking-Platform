// Student: live tutor search

const tutorSearch = document.getElementById("q");
const tutorSubject = document.getElementById("subject");
const tutorRate = document.getElementById("rate");
const tutorGrid = document.getElementById("tutors");

function showTutors(tutors) {
    tutorGrid.innerHTML = "";
    document.getElementById("count").textContent = tutors.length + " results";

    if (tutors.length === 0) {
        addElement(tutorGrid, "p", "No tutor was found.", "empty-state");
    }

    tutors.forEach(function (tutor) {
        const card = addElement(tutorGrid, "article", "", "tutor-card");
        const header = addElement(card, "div", "", "tutor-card-header");
        const image = addElement(header, "img", "", "header-user-img");
        image.setAttribute("src", tutor.picture ? "uploads/pictures/" + tutor.picture : "assets/img/default.svg");
        image.setAttribute("alt", "Profile picture");

        const title = addElement(header, "div", "");
        addElement(title, "strong", tutor.full_name);
        addElement(title, "p", tutor.detailed_grade, "text-muted");

        addElement(card, "p", tutor.name + " - " + tutor.level);
        addElement(card, "p", tutor.area + ", " + tutor.division + " (" + tutor.mode + ")", "text-muted");
        addElement(card, "p", tutor.reviews > 0 ? "★ " + tutor.rating + " / 5 (" + tutor.reviews + " reviews)" : "No review yet", "stars");
        addElement(card, "strong", "৳" + tutor.fee + " / month");

        const actions = addElement(card, "div", "", "form-actions");
        const book = addElement(actions, "a", "Book Session", "btn-primary");
        book.setAttribute("href", "index.php?action=booking_create&subject_id=" + tutor.id);
        const profile = addElement(actions, "a", "View Profile", "btn-secondary");
        profile.setAttribute("href", "index.php?action=tutor_show&id=" + tutor.tutor_id);
    });
}

function tutorQuery() {
    return "&q=" + encodeURIComponent(tutorSearch.value)
        + "&subject=" + encodeURIComponent(tutorSubject.value)
        + "&rate=" + encodeURIComponent(tutorRate.value);
}

async function loadTutors() {
    const query = tutorQuery();
    const res = await fetch("index.php?action=tutors_json" + query);

    if (!res.ok) {
        tutorGrid.innerHTML = "";
        addElement(tutorGrid, "p", "The tutors could not be loaded.", "empty-state");
        return;
    }

    const tutors = await res.json();

    // Skip an old answer when the search has changed in the meantime
    if (query === tutorQuery()) {
        showTutors(tutors);
    }
}

tutorSearch.addEventListener("keyup", loadTutors);
tutorSubject.addEventListener("change", loadTutors);
tutorRate.addEventListener("change", loadTutors);
loadTutors();
