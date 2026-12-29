// "Remove Profile Picture" button beside the file chooser.
// It clears the chosen file and tells PHP to remove the saved picture when the form is saved.
document.getElementById("removePicture").addEventListener("click", function () {
    document.getElementById("picture").value = "";
    document.getElementById("remove_picture").value = "1";
    document.getElementById("picturePreview").setAttribute("src", "assets/img/default.svg");
});
