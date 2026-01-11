const leads = Storage.getLeads();
const activities = Storage.getActivities();

const total = leads.length;
const converted = leads.filter(l => l.status === "Converted").length;
const lost = leads.filter(l => l.status === "Lost").length;

document.getElementById("totalLeads").textContent = total;
document.getElementById("convertedLeads").textContent = converted;
document.getElementById("lostLeads").textContent = lost;

const rate = total ? ((converted / total) * 100).toFixed(1) : 0;
document.getElementById("conversionRate").textContent = rate + "%";

// ---- Upcoming Follow-Ups (next 7 days) ----
const followUpList = document.getElementById("followUps");
const today = new Date();

const upcoming = activities.filter(a => {
  if (!a.nextFollowUp) return false;
  const followDate = new Date(a.nextFollowUp);
  const diffDays = (followDate - today) / (1000 * 60 * 60 * 24);
  return diffDays >= 0 && diffDays <= 7;
});

upcoming.forEach(a => {
  const lead = leads.find(l => l.id === a.leadId);
  followUpList.innerHTML += `
    <li>
      ${lead?.name || "Unknown Lead"} – ${a.type}
      <small>(${a.nextFollowUp})</small>
    </li>
  `;
});

const dueToday = activities.filter(a => {
  if (!a.nextFollowUp) return false;
  return new Date(a.nextFollowUp).toDateString() === new Date().toDateString();
}).length;

console.log("Follow-ups due today:", dueToday);
