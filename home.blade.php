<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Timetable System — Login</title>
  <link rel="stylesheet" href="/css/app.css">
</head>
<body>
  <div class="auth-wrapper">
    <!-- Left Info Panel (Timetable Context) -->
    <div class="brand-panel">
      <div class="brand-badge">ACADEMIC & STAFF PORTAL</div>
      <h1>ChronoGrid</h1>
      <p class="subtitle">Smart Class & Room Scheduling System</p>

      <div class="mini-timetable" aria-hidden="true">
        <div class="tt-header">
          <span>MON</span>
          <span>TUE</span>
          <span>WED</span>
          <span>THU</span>
        </div>
        <div class="tt-grid">
          <div class="tt-slot active-slot">08:00<br><strong>CS101</strong></div>
          <div class="tt-slot"></div>
          <div class="tt-slot active-slot light">08:00<br><strong>LAB B</strong></div>
          <div class="tt-slot"></div>

          <div class="tt-slot"></div>
          <div class="tt-slot active-slot">10:00<br><strong>MATH2</strong></div>
          <div class="tt-slot"></div>
          <div class="tt-slot active-slot light">10:00<br><strong>SEMINAR</strong></div>
        </div>
      </div>

      <p class="panel-footer">Manage sessions, prevent room clashes, and export schedules in one place.</p>
    </div>

    <!-- Right Form Panel -->
    <div class="form-panel">
      <div class="form-header">
        <h2 id="form-title">Welcome back</h2>
        <p id="form-subtitle">Sign in to access your timetable workspace.</p>
      </div>

      <!-- Mode Switcher Tabs -->
      <div class="tab-switcher">
        <button type="button" id="tab-login" class="tab-btn active">Log In</button>
        <button type="button" id="tab-register" class="tab-btn">Register</button>
      </div>

      <!-- Alert Message Box -->
      <div id="alert-box" class="alert hidden" role="alert"></div>

      <!-- Auth Form -->
      <form id="auth-form" novalidate>
        <div class="input-group hidden" id="name-group">
          <label for="full-name">Full Name</label>
          <input type="text" id="full-name" placeholder="e.g., Alex Morgan">
        </div>

        <div class="input-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" placeholder="name@institution.edu" required>
        </div>

        <div class="input-group">
          <label for="password">Password</label>
          <div class="password-wrapper">
            <input type="password" id="password" placeholder="Enter your password" required>
            <button type="button" id="toggle-password" class="toggle-pw">Show</button>
          </div>
        </div>

        <div class="input-group hidden" id="confirm-group">
          <label for="confirm-password">Confirm Password</label>
          <input type="password" id="confirm-password" placeholder="Re-enter your password">
        </div>

        <button type="submit" id="submit-btn" class="primary-btn">Open Timetable</button>
      </form>

      <p class="switch-text">
        <span id="switch-prompt">New to the timetable system?</span>
        <a href="#" id="switch-link">Create an account</a>
      </p>
    </div>
  </div>

  <script src="/js/app.js" ></script>
</body>
</html>
