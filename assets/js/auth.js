document.getElementById("loginForm")?.addEventListener("submit", function (e) {
  e.preventDefault();

  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;
  const errorMsg = document.getElementById("errorMsg");

  const users = Storage.getUsers();

  const user = users.find(
    u => u.email === email && u.password === password
  );

  if (!user) {
    errorMsg.textContent = "Invalid credentials";
    return;
  }

  const now = Date.now();

  const session = {
    userId: user.id,
    role: user.role,
    loginAt: now,
    expiresAt: now + (60 * 60 * 1000) // 1 hour
  };

  Storage.setSession(session);

  window.location.href = "dashboard.html";
});
