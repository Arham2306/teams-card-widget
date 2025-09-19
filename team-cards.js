function openModal(name, description) {
  document.getElementById("modalTitle").innerText = name; // Title stays plain text
  document.getElementById("modalDescription").innerHTML = description; // Bio supports HTML
  document.getElementById("profileModal").style.display = "flex";
}

function closeModal() {
  document.getElementById("profileModal").style.display = "none";
}

window.onclick = function (event) {
  const modal = document.getElementById("profileModal");
  if (event.target === modal) {
    modal.style.display = "none";
  }
};
