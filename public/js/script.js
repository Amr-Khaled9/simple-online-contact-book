
particlesJS("particles-js", {
  particles: {
    number: { value: 80, density: { enable: true, value_area: 800 } },
    color: { value: "#ffffff" },
    shape: { type: "circle" },
    opacity: { value: 0.5, random: false },
    size: { value: 3, random: true },
    line_linked: { enable: true, distance: 150, color: "#ffffff", opacity: 0.4, width: 1 },
    move: { enable: true, speed: 3, direction: "none", random: false, straight: false, out_mode: "out" }
  },
  interactivity: {
    detect_on: "canvas",
    events: { onhover: { enable: true, mode: "grab" }, onclick: { enable: true, mode: "push" }, resize: true },
    modes: { grab: { distance: 200, line_linked: { opacity: 0.8 } }, push: { particles_nb: 4 } }
  },
  retina_detect: true
});

let editIndex = null;
const contactTable = document.querySelector("table tbody");
const addForm = document.getElementById("addForm");
const editForm = document.getElementById("editForm");

addForm.addEventListener("submit", function (e) {
  e.preventDefault();
  const name = document.getElementById("addName").value;
  const email = document.getElementById("addEmail").value;

  const row = document.createElement("tr");
  row.innerHTML = `
    <td>${name}</td>
    <td>${email}</td>
    <td>
      <a href="#edit" class="btn editBtn">Edit</a>
      <a href="#" class="btn delete deleteBtn">Delete</a>
    </td>
  `;
  contactTable.appendChild(row);
  addForm.reset();
});

contactTable.addEventListener("click", function (e) {
  if (e.target.classList.contains("editBtn")) {
    e.preventDefault();
    editIndex = Array.from(contactTable.children).indexOf(e.target.closest("tr"));
    const row = contactTable.children[editIndex];
    document.getElementById("editName").value = row.cells[0].textContent;
    document.getElementById("editEmail").value = row.cells[1].textContent;
    document.getElementById("editPassword").value = "";
    location.hash = "#edit";
  }
  if (e.target.classList.contains("deleteBtn")) {
    e.preventDefault();
    e.target.closest("tr").remove();
  }
});

editForm.addEventListener("submit", function (e) {
  e.preventDefault();
  if (editIndex !== null) {
    const row = contactTable.children[editIndex];
    row.cells[0].textContent = document.getElementById("editName").value;
    row.cells[1].textContent = document.getElementById("editEmail").value;
    editForm.reset();
    editIndex = null;
    location.hash = "#contacts";
  }
});

$(document).ready(function () {
  $('#contactsTable').DataTable({
    paging: true,
    searching: true,
    ordering: true,
    info: true,
    lengthChange: false,
    pageLength: 10,
    language: {
      search: "Search:"
    },
    pagingType: 'simple_numbers',
    dom: 'frtip'
  });
});
document.addEventListener("DOMContentLoaded", function () {
  const toggle = document.getElementById('userMenuToggle');
  const menu = document.getElementById('userMenu');
  if (toggle) {
    toggle.addEventListener('click', function (e) {
      e.preventDefault();
      menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    });
  }
});
document.addEventListener("DOMContentLoaded", function () {
  const toggle = document.getElementById('userMenuToggle');
  const menu = document.getElementById('userMenu');
  if (toggle) {
    toggle.addEventListener('click', function (e) {
      e.preventDefault();
      menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    });
  }
});
