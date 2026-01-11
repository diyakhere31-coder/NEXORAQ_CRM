const Storage = {

  init() {
    if (!localStorage.getItem("users")) {
      localStorage.setItem("users", JSON.stringify([
        {
          id: "u001",
          name: "Admin",
          email: "admin@nexoraq.com",
          password: "admin123",
          role: "admin"
        }
      ]));
    }
  },

  getUsers() {
    return JSON.parse(localStorage.getItem("users")) || [];
  },

  setSession(session) {
    localStorage.setItem("session", JSON.stringify(session));
  },

  getSession() {
    return JSON.parse(localStorage.getItem("session"));
  },

  clearSession() {
    localStorage.removeItem("session");
  }
};

// add leads methods

// ---- LEADS STORAGE ----
Storage.getLeads = function () {
  return JSON.parse(localStorage.getItem("leads")) || [];
};

Storage.saveLeads = function (leads) {
  localStorage.setItem("leads", JSON.stringify(leads));
};

Storage.addLead = function (lead) {
  const leads = this.getLeads();
  leads.push(lead);
  this.saveLeads(leads);
};

Storage.updateLead = function (updatedLead) {
  const leads = this.getLeads().map(lead =>
    lead.id === updatedLead.id ? updatedLead : lead
  );
  this.saveLeads(leads);
};


Storage.deleteLead = function (id) {
  const leads = this.getLeads().filter(l => l.id !== id);
  this.saveLeads(leads);
};

// ---- ACTIVITIES STORAGE ----
Storage.getActivities = function () {
  return JSON.parse(localStorage.getItem("activities")) || [];
};

Storage.saveActivities = function (activities) {
  localStorage.setItem("activities", JSON.stringify(activities));
};

Storage.addActivity = function (activity) {
  const activities = this.getActivities();
  activities.push(activity);
  this.saveActivities(activities);
};

Storage.getActivitiesByLead = function (leadId) {
  return this.getActivities().filter(a => a.leadId === leadId);
};




Storage.init();

