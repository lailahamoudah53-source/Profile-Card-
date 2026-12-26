
// ============================================
// PROFILECRAFT - JAVASCRIPT
// ============================================

document.addEventListener("DOMContentLoaded", function () {

    // Get form elements
    const nameInput = document.getElementById("name");
    const roleInput = document.getElementById("role");
    const skillsInput = document.getElementById("skills");
    const imageInput = document.getElementById("image_url");

    // Get preview elements
    const previewName = document.getElementById("previewName");
    const previewRole = document.getElementById("previewRole");
    const previewSkills = document.getElementById("previewSkills");
    const previewImage = document.getElementById("previewImage");

    // Template selection
    const templateButtons = document.querySelectorAll(".template-option");
    const selectedTemplateInput = document.getElementById("selectedTemplate");
    const liveCard = document.getElementById("liveCard");

    // Different colors for professional roles
    const roleColors = {
        Developer: "#8b3dff",
        Designer: "#ed55a5",
        Manager: "#19b86b",
        Analyst: "#f39b32",
        Tester: "#168bff"
    };

    // Update name while typing
    nameInput.addEventListener("input", function () {
        previewName.textContent = this.value.trim() || "Your Name";
    });

    // Update role and its color
    roleInput.addEventListener("change", function () {
        const selectedRole = this.value;

        previewRole.textContent = selectedRole || "Your Role";

        const roleColor = roleColors[selectedRole] || "#8b3dff";
        previewRole.style.backgroundColor = roleColor;
    });

    // Update skills while typing
    skillsInput.addEventListener("input", function () {
        previewSkills.textContent =
            this.value.trim() || "Your skills will appear here";
    });

    // Update profile image
    imageInput.addEventListener("input", function () {
        const imageUrl = this.value.trim();

        if (imageUrl !== "") {
            previewImage.src = imageUrl;
        } else {
            previewImage.src = "https://i.pravatar.cc/300?img=1";
        }
    });

    // Display a default image if the selected image fails
    previewImage.addEventListener("error", function () {
        this.src = "https://i.pravatar.cc/300?img=1";
    });

    // Change selected template
    templateButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            // Remove selection from all templates
            templateButtons.forEach(function (item) {
                item.classList.remove("selected");
            });

            // Select clicked template
            this.classList.add("selected");

            const templateName = this.dataset.template;

            // Update hidden form input
            selectedTemplateInput.value = templateName;

            // Update preview design
            liveCard.className =
                "profile-card preview-card template-" + templateName;
        });

    });

    // Check the initial role color
    if (roleInput.value !== "") {
        previewRole.style.backgroundColor =
            roleColors[roleInput.value] || "#8b3dff";
    }

    // Scroll smoothly to the generator
    const createButton = document.querySelector(".hero-button");

    if (createButton) {
        createButton.addEventListener("click", function (event) {
            event.preventDefault();

            document.querySelector("#generator").scrollIntoView({
                behavior: "smooth"
            });
        });
    }

});
