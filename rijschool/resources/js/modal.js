document.addEventListener("DOMContentLoaded", () => {
    console.log("Modal JS loaded");
    const modal = document.getElementById("serviceModal");
    const closeModal = document.getElementById("closeModal");
    const modalTitle = document.getElementById("modalTitle");
    const modalDescription = document.getElementById("modalDescription");
    const modalPrice = document.getElementById("modalPrice");

    // Alle knoppen met "Lees meer"
    document.querySelectorAll(".open-modal").forEach(button => {
        button.addEventListener("click", (e) => {
            e.preventDefault();
            modalTitle.textContent = button.dataset.name;
            modalDescription.textContent = button.dataset.description;
            modalPrice.innerHTML = button.dataset.price;
            modal.classList.remove("hidden");
            modal.classList.add("flex");
        });
    });

    // Sluit-knop
    closeModal.addEventListener("click", () => {
        modal.classList.add("hidden");
        modal.classList.remove("flex");
    });

    // Klik buiten de modal om te sluiten
    modal.addEventListener("click", (e) => {
        if (e.target === modal) {
            modal.classList.add("hidden");
            modal.classList.remove("flex");
        }
    });
});
