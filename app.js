document.addEventListener("DOMContentLoaded", () => {
  // DOM Elements
  const tabLogin = document.getElementById("tab-login");
  const tabRegister = document.getElementById("tab-register");
  const formTitle = document.getElementById("form-title");
  const formSubtitle = document.getElementById("form-subtitle");
  const nameGroup = document.getElementById("name-group");
  const confirmGroup = document.getElementById("confirm-group");
  const submitBtn = document.getElementById("submit-btn");
  const switchPrompt = document.getElementById("switch-prompt");
  const switchLink = document.getElementById("switch-link");
  const authForm = document.getElementById("auth-form");
  const alertBox = document.getElementById("alert-box");

  const fullNameInput = document.getElementById("full-name");
  const emailInput = document.getElementById("email");
  const passwordInput = document.getElementById("password");
  const confirmInput = document.getElementById("confirm-password");
  const togglePwBtn = document.getElementById("toggle-password");

  let isRegisterMode = false;

  // Toggle between Login and Register UI
  function setMode(register) {
    isRegisterMode = register;
    clearAlert();
    authForm.reset();

    if (isRegisterMode) {
      tabRegister.classList.add("active");
      tabLogin.classList.remove("active");
      formTitle.textContent = "Create an account";
      formSubtitle.textContent = "Register to build and manage your timetable.";
      nameGroup.classList.remove("hidden");
      confirmGroup.classList.remove("hidden");
      submitBtn.textContent = "Register & Open Timetable";
      switchPrompt.textContent = "Already have an account?";
      switchLink.textContent = "Log in";
    } else {
      tabLogin.classList.add("active");
      tabRegister.classList.remove("active");
      formTitle.textContent = "Welcome back";
      formSubtitle.textContent = "Sign in to access your timetable workspace.";
      nameGroup.classList.add("hidden");
      confirmGroup.classList.add("hidden");
      submitBtn.textContent = "Open Timetable";
      switchPrompt.textContent = "New to the timetable system?";
      switchLink.textContent = "Create an account";
    }
  }

  tabLogin.addEventListener("click", () => setMode(false));
  tabRegister.addEventListener("click", () => setMode(true));
  switchLink.addEventListener("click", (e) => {
    e.preventDefault();
    setMode(!isRegisterMode);
  });

  // Show / Hide Password
  togglePwBtn.addEventListener("click", () => {
    const isPassword = passwordInput.type === "password";
    passwordInput.type = isPassword ? "text" : "password";
    togglePwBtn.textContent = isPassword ? "Hide" : "Show";
  });

  // Helper: Show feedback messages
  function showAlert(message, type) {
    alertBox.textContent = message;
    alertBox.className = `alert ${type}`;
  }

  function clearAlert() {
    alertBox.textContent = "";
    alertBox.className = "alert hidden";
  }

  // Handle Login / Registration using localStorage
  authForm.addEventListener("submit", (e) => {
    e.preventDefault();
    clearAlert();

    const email = emailInput.value.trim().toLowerCase();
    const password = passwordInput.value;
    const users = JSON.parse(localStorage.getItem("timetable_users")) || [];

    if (!email || !password) {
      showAlert("Please fill in both email and password.", "error");
      return;
    }

    if (isRegisterMode) {
      const fullName = fullNameInput.value.trim();
      const confirmPassword = confirmInput.value;

      if (!fullName) {
        showAlert("Please enter your full name.", "error");
        return;
      }
      if (password.length < 6) {
        showAlert("Password must be at least 6 characters long.", "error");
        return;
      }
      if (password !== confirmPassword) {
        showAlert("Passwords do not match.", "error");
        return;
      }
      if (users.some((u) => u.email === email)) {
        showAlert("An account with this email already exists.", "error");
        return;
      }

      // Save new user & set active session
      const newUser = { fullName, email, password };
      users.push(newUser);
      localStorage.setItem("timetable_users", JSON.stringify(users));
      localStorage.setItem("timetable_current_user", JSON.stringify(newUser));

      showAlert("Account created! Redirecting to timetable...", "success");
      setTimeout(() => {
        window.location.href = "timetable.html"; // Change to your timetable page filename
      }, 1000);
    } else {
      // Verify existing user
      const matchedUser = users.find(
        (u) => u.email === email && u.password === password
      );

      if (!matchedUser) {
        showAlert("Invalid email or password. Try registering if you're new.", "error");
        return;
      }

      localStorage.setItem("timetable_current_user", JSON.stringify(matchedUser));
      showAlert(`Welcome back, ${matchedUser.fullName}! Opening timetable...`, "success");
      setTimeout(() => {
        window.location.href = "timetable.html"; // Change to your timetable page filename
      }, 1000);
    }
  });
});
