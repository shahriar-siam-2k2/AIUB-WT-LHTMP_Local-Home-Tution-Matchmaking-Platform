// Student: live study material search

const materialSearch = document.getElementById("q");
const materialSubject = document.getElementById("subject");
const materialRows = document.getElementById("rows");

function showMaterials(materials) {
    materialRows.innerHTML = "";
    document.getElementById("count").textContent = materials.length + " files";

    if (materials.length === 0) {
        showEmptyRow(materialRows, "No study material was found.", 7);
    }

    materials.forEach(function (material) {
        const row = document.createElement("tr");
        addElement(row, "td", material.title);
        addElement(row, "td", material.subject);
        addElement(row, "td", material.grade);
        addElement(row, "td", material.type);
        addElement(row, "td", material.full_name);
        addElement(row, "td", Math.round(material.file_size / 1024 * 10) / 10 + " KB");
        const action = addElement(row, "td", "");
        const link = addElement(action, "a", "Download", "btn-primary");
        link.setAttribute("href", "index.php?action=material_download&id=" + material.id);
        materialRows.appendChild(row);
    });
}

function materialQuery() {
    return "&q=" + encodeURIComponent(materialSearch.value) + "&subject=" + encodeURIComponent(materialSubject.value);
}

async function loadMaterials() {
    const query = materialQuery();
    const res = await fetch("index.php?action=materials_json" + query);

    if (!res.ok) {
        materialRows.innerHTML = "";
        showEmptyRow(materialRows, "The study materials could not be loaded.", 7);
        return;
    }

    const materials = await res.json();

    // Skip an old answer when the search has changed in the meantime
    if (query === materialQuery()) {
        showMaterials(materials);
    }
}

materialSearch.addEventListener("keyup", loadMaterials);
materialSubject.addEventListener("change", loadMaterials);
loadMaterials();
