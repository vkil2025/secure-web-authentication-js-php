async function getCsrfToken() {
  const res = await fetch("./api/get_csrf.php", { credentials: "include" });
  const data = await res.json();
  if (!res.ok) throw new Error(data.error || "Failed to get CSRF token");
  return data.csrfToken;
}

async function postJson(url, payload) {
  const res = await fetch(url, {
    method: "POST",
    credentials: "include",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(payload),
  });
  const data = await res.json().catch(() => ({}));
  return { res, data };
}

document.querySelector("#registerForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const out = document.querySelector("#registerStatus");
  out.textContent = "Registering...";

  try {
    const csrfToken = await getCsrfToken();
    const email = document.querySelector("#regEmail").value.trim();
    const password = document.querySelector("#regPassword").value;

    const { res, data } = await postJson("./api/register.php", { email, password, csrfToken });
    if (!res.ok) throw new Error(data.error || "Registration failed");

    out.textContent = "Registration successful. You can login now.";
  } catch (err) {
    out.textContent = err.message;
  }
});

document.querySelector("#loginForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const out = document.querySelector("#status");
  out.textContent = "Signing in...";

  try {
    const csrfToken = await getCsrfToken();
    const email = document.querySelector("#email").value.trim();
    const password = document.querySelector("#password").value;

    const { res, data } = await postJson("./api/login.php", { email, password, csrfToken });
    if (!res.ok) throw new Error(data.error || "Login failed");

    out.textContent = "Login successful.";
  } catch (err) {
    out.textContent = err.message;
  }
});
