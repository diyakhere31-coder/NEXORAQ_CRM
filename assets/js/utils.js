(function protectRoute() {
  const session = JSON.parse(localStorage.getItem("session"));

  if (!session) {
    window.location.href = "login.html";
    return;
  }

  if (Date.now() > session.expiresAt) {
    localStorage.removeItem("session");
    alert("Session expired. Please login again.");
    window.location.href = "login.html";
  }
})();
