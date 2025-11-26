<?php
// Shared header partial with site nav. Links use absolute path under /KidTech — adjust if your site is served from a different base.
?>
<div class="bg-stripes" aria-hidden="true"></div>
<nav class="site-nav" role="navigation" aria-label="Main navigation">
  <div class="container">
    <a href="/KidTech/index.php" class="brand">
      <span class="brand-text">KidTech Academy</span>
    </a>

    <button class="nav-toggle" aria-controls="primary-navigation" aria-expanded="false" aria-label="Open menu">
      <span class="hamburger" aria-hidden="true"></span>
    </button>

    <ul id="primary-navigation" class="nav-links" data-visible="false" aria-hidden="true">
      <li><a href="/KidTech/index.php">Home</a></li>
      <li><a href="/KidTech/view_courses.php">Courses</a></li>
      <li><a href="/KidTech/enroll_materials.php">Materials</a></li>
      <li><a href="/KidTech/contact_tutor.php">Contact</a></li>
      <li><a href="/KidTech/register.php" class="btn">Sign Up</a></li>
      <li><a href="/KidTech/login.php">Login</a></li>
      <li><a href="/KidTech/admin/dashboard.php">Admin</a></li>
    </ul>
  </div>
</nav>

<?php
// Note: include this partial from pages using a path appropriate to that file's directory, e.g.
// include __DIR__ . '/partials/header.php'; (from project root pages) or
// include __DIR__ . '/../partials/header.php'; (from admin/ pages)
?>
