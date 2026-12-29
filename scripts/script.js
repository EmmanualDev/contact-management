// Get all buttons that open modals
const openButtons = document.querySelectorAll("[data-modal]");

// Get all modals
const modals = document.querySelectorAll(".modal-overlay");

// Open modals
openButtons.forEach(button => {
    button.addEventListener("click", () => {
        const modalId = button.dataset.modal;
        document.getElementById(modalId).classList.add("active");
    });
});

// Close buttons
const closeButtons = document.querySelectorAll(".close-modal");

closeButtons.forEach(button => {
    button.addEventListener("click", () => {
        button.closest(".modal-overlay").classList.remove("active");
    });
});

// Close when clicking outside
modals.forEach(modal => {
    modal.addEventListener("click", (event) => {
        if (event.target === modal) {
            modal.classList.remove("active");
        }
    });
});