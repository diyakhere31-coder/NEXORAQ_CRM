const table = document.getElementById("leadTable");
const form = document.getElementById("leadForm");

// 🔹 Explicit input selectors
const nameInput = document.getElementById("name");
const emailInput = document.getElementById("email");
const phoneInput = document.getElementById("phone");
const statusInput = document.getElementById("status");

// 🔹 Pagination state
let currentPage = 1;
const leadsPerPage = 5;

// 🔹 render lead list with search, filter & pagination
function renderLeads() {
  const leads = Storage.getLeads();
  const search = document.getElementById("search").value.toLowerCase();
  const filter = document.getElementById("filterStatus").value;

  // 🔹 apply search & filter first
  const filteredLeads = leads.filter(l =>
    (!search || l.name.toLowerCase().includes(search)) &&
    (!filter || l.status === filter)
  );

  // 🔹 pagination logic
  const totalPages = Math.ceil(filteredLeads.length / leadsPerPage) || 1;
  if (currentPage > totalPages) currentPage = totalPages;

  const start = (currentPage - 1) * leadsPerPage;
  const paginatedLeads = filteredLeads.slice(start, start + leadsPerPage);

  table.innerHTML = "";

  paginatedLeads.forEach(lead => {
    table.innerHTML += `
      <tr>
        <td>${lead.name}</td>
        <td>
          <select onchange="changeStatus('${lead.id}', this.value)">
            ${["New","Contacted","Qualified","Proposal","Converted","Lost"]
              .map(s => `<option ${lead.status===s?"selected":""}>${s}</option>`)
              .join("")}
          </select>
        </td>
        <td>${lead.owner}</td>
        <td>
          <button onclick="editLead('${lead.id}')">Edit</button>
          <button onclick="viewLead('${lead.id}')">View</button>
          <button onclick="removeLead('${lead.id}')">Delete</button>
        </td>
      </tr>
    `;
  });

  renderPagination(totalPages);
}

// 🔹 Pagination UI renderer
function renderPagination(totalPages) {
  let pagination = document.getElementById("pagination");

  if (!pagination) {
    pagination = document.createElement("div");
    pagination.id = "pagination";
    pagination.style.marginTop = "10px";
    pagination.style.display = "flex";
    pagination.style.justifyContent = "center";
    pagination.style.gap = "10px";
    table.parentElement.appendChild(pagination);
  }

  pagination.innerHTML = `
    <button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? "disabled" : ""}>
      Prev
    </button>

    <span>Page ${currentPage} of ${totalPages}</span>

    <button onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? "disabled" : ""}>
      Next
    </button>
  `;
}

// 🔹 Change page
function changePage(page) {
  if (page < 1) return;
  currentPage = page;
  renderLeads();
}

// 🔹 Search & filter listeners (reset page)
document.getElementById("search").addEventListener("input", () => {
  currentPage = 1;
  renderLeads();
});

document.getElementById("filterStatus").addEventListener("change", () => {
  currentPage = 1;
  renderLeads();
});

// 🔹 Form submit (add / update)
form.addEventListener("submit", e => {
  e.preventDefault();

  const session = Storage.getSession();
  const editId = form.dataset.editId;

  const leadData = {
    id: editId || "L" + Date.now(),
    name: nameInput.value,
    email: emailInput.value,
    phone: phoneInput.value,
    status: statusInput.value,
    owner: session.userId,
    createdAt: new Date().toISOString()
  };

  if (editId) {
    Storage.updateLead(leadData);
    delete form.dataset.editId;
  } else {
    Storage.addLead(leadData);
  }

  form.reset();
  currentPage = 1;
  renderLeads();
});

// 🔹 Delete
function removeLead(id) {
  Storage.deleteLead(id);
  currentPage = 1;
  renderLeads();
}

// 🔹 View lead
function viewLead(id) {
  window.location.href = `lead-detail.html?id=${id}`;
}

// 🔹 Change lead status
function changeStatus(id, status) {
  const lead = Storage.getLeads().find(l => l.id === id);
  lead.status = status;
  Storage.updateLead(lead);
}

// 🔹 Edit lead
function editLead(id) {
  const lead = Storage.getLeads().find(l => l.id === id);

  nameInput.value = lead.name;
  emailInput.value = lead.email;
  phoneInput.value = lead.phone;
  statusInput.value = lead.status;

  form.dataset.editId = id;
}

renderLeads();
