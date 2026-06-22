import "./bootstrap";

document
    .querySelector(".dropdown-selected")
    .addEventListener("click", function () {
        this.classList.toggle("active");
    });

const selected = document.querySelector(".dropdown-selected");
const opsiContainer = document.querySelector(".dropdown-container");

const opsiList = document.querySelectorAll(".dropdown-option");

selected.addEventListener("click", () => {
    opsiContainer.classList.toggle("active");
});

opsiList.forEach((directList) => {
    directList.addEventListener("click", () => {
        const text = directList.querySelector("label").innerHTML;
        selected.querySelector(".selected-text").innerHTML = text;
        // selected.innerHTML = directList.querySelector("label").innerHTML;
        opsiContainer.classList.remove("active");
        selected.classList.remove("active");
    });
});

// Untuk nominal harga
document.querySelector(".form-tambah").addEventListener("submit", function () {
    document.getElementById("hbeli").value = document
        .getElementById("hbeli")
        .value.replace(/\./g, "");
    document.getElementById("hjual").value = document
        .getElementById("hjual")
        .value.replace(/\./g, "");
});

// untuk modal
document.addEventListener("submit", function (e) {
    e.target.querySelectorAll(".harga-input").forEach((input) => {
        input.value = input.value.replace(/\./g, "");
    });
});

// MODAL DELETE
window.openDeleteModal = function (btn) {
    document.getElementById("deleteNama").textContent = btn.dataset.nama;
    document.getElementById("deleteForm").action = btn.dataset.action;
    document.getElementById("modal-delete").classList.add("show");
};

window.closeDeleteModal = function () {
    document.getElementById("modal-delete").classList.remove("show");
};
