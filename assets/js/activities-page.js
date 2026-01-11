const table = document.getElementById("activityTable");
const searchInput = document.getElementById("searchActivity");

function renderActivities() {
  const activities = Storage.getActivities();
  const leads = Storage.getLeads();
  const search = searchInput.value.toLowerCase();

  table.innerHTML = "";

  activities
    .filter(a => {
      const lead = leads.find(l => l.id === a.leadId);
      return (
        !search ||
        lead?.name.toLowerCase().includes(search) ||
        a.note.toLowerCase().includes(search)
      );
    })
    .forEach(a => {
      const lead = leads.find(l => l.id === a.leadId);

      table.innerHTML += `
        <tr>
          <td>${lead?.name || "Deleted Lead"}</td>
          <td>${a.type}</td>
          <td>${a.note}</td>
          <td>${a.nextFollowUp || "—"}</td>
          <td>${new Date(a.createdAt).toLocaleDateString()}</td>
        </tr>
      `;
    });
}

searchInput.addEventListener("input", renderActivities);
renderActivities();
