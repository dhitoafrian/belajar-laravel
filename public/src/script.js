// src/script.js
function showTab(tabName) {
    // Hide all tabs
    const tabs = document.querySelectorAll('.tab-content');
    tabs.forEach(tab => {
        tab.style.display = 'none';
    });

    // Remove active class from all buttons
    const buttons = document.querySelectorAll('.tab-btn');
    buttons.forEach(btn => {
        btn.classList.remove('active');
    });

    // Show selected tab
    document.getElementById(tabName).style.display = 'block';

    // Add active class to clicked button
    event.target.classList.add('active');
}

// Portfolio focus effect
function focusImage(clickedItem) {
    const allItems = document.querySelectorAll(".portfolio-item");

    // Remove all focus and blur classes
    allItems.forEach((item) => {
        item.classList.remove("focused", "blurred");
    });

    // Add focused class to clicked item and blur others
    allItems.forEach((item) => {
        if (item === clickedItem) {
            item.classList.add("focused");
        } else {
            item.classList.add("blurred");
        }
    });

    // Show modal after a short delay
    setTimeout(() => {
        openModal(clickedItem);
    }, 300);
}

function openModal(item) {
    const modal = document.getElementById("imageModal");
    const modalImg = document.getElementById("modalImage");
    const modalTitle = document.getElementById("modalTitle");
    const modalDesc = document.getElementById("modalDesc");
    const modalLink = document.getElementById("modalLink");

    const img = item.querySelector("img");
    const title = item.querySelector("h4").textContent;
    const desc = item.querySelector("p").textContent;
    const link = item.querySelector(".portfolio-link").href;

    modalImg.src = img.src;
    modalImg.alt = img.alt;
    modalTitle.textContent = title;
    modalDesc.textContent = desc;
    modalLink.href = link;

    modal.classList.add("show");
}

function closeModal() {
    const modal = document.getElementById("imageModal");
    const allItems = document.querySelectorAll(".portfolio-item");

    modal.classList.remove("show");

    // Remove focus and blur effects
    allItems.forEach((item) => {
        item.classList.remove("focused", "blurred");
    });
}

// Close modal with ESC key
document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
        closeModal();
    }
});
