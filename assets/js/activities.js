const params = new URLSearchParams(window.location.search);
const leadId = params.get("id");

const lead = Storage.getLeads().find(l => l.id === leadId);

document.getElementById("leadName").textContent = lead.name;
document.getElementById("leadMeta").textContent =
  `${lead.email} | ${lead.phone} | Status: ${lead.status}`;

const form = document.getElementById("activityForm");
const timeline = document.getElementById("timeline");

function renderTimeline() {
  const activities = Storage.getActivitiesByLead(leadId);
  timeline.innerHTML = "";

  activities.forEach(a => {
    timeline.innerHTML += `
      <li>
        <strong>${a.type}</strong> – ${a.note}
        <br/>
        <small>
          Next follow-up: ${a.nextFollowUp || "N/A"}
        </small>
      </li>
    `;
  });
}

form.addEventListener("submit", e => {
  e.preventDefault();

  const activity = {
    id: "A" + Date.now(),
    leadId,
    type: document.getElementById("type").value,
    note: document.getElementById("note").value,
    nextFollowUp: document.getElementById("nextFollowUp").value,
    createdAt: new Date().toISOString()
  };

  Storage.addActivity(activity);
  form.reset();
  renderTimeline();
});

renderTimeline();
