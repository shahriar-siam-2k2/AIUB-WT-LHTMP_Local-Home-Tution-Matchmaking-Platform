// Student: load the open time slots of the tutor for the chosen date

const sessionDate = document.getElementById("session_date");
const slotSelect = document.getElementById("slot_id");

function addSlot(value, text) {
    const option = document.createElement("option");
    option.setAttribute("value", value);
    option.textContent = text;
    slotSelect.appendChild(option);
}

async function loadSlots() {
    const tutorId = document.getElementById("tutor_id").value;
    const res = await fetch("index.php?action=slots_json&tutor_id=" + tutorId + "&date=" + encodeURIComponent(sessionDate.value));
    slotSelect.innerHTML = "";

    if (!res.ok) {
        addSlot("", "The time slots could not be loaded");
        return;
    }

    const slots = await res.json();
    addSlot("", slots.length === 0 ? "No open slot on this date" : "Select Time Slot");

    slots.forEach(function (slot) {
        addSlot(slot.id, slot.label);
    });

    // Keep the slot that was chosen before
    const oldSlot = document.getElementById("old_slot").value;
    slots.forEach(function (slot) {
        if (String(slot.id) === oldSlot) {
            slotSelect.value = oldSlot;
        }
    });
}

sessionDate.addEventListener("change", loadSlots);

if (sessionDate.value !== "") {
    loadSlots();
}
