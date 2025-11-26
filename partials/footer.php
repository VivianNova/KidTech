<?php
// Shared footer partial. Adds a small footer and the main script include.
?>
<style>
  footer {
    background: linear-gradient(180deg, rgba(255,255,255,0.95), #ffffff);
    border-top: 1px solid rgba(15,23,42,0.05);
    box-shadow: 0 -10px 32px rgba(16,24,40,0.05);
    margin-top: 3rem;
    padding: 2.5rem 0 3rem;
    color: #072033;
    font-size: 1rem;
  }
  .footer-grid {
    display: grid;
    gap: 2rem;
    grid-template-columns: 1fr;
    align-items: flex-start;
  }
  .footer-brand h4 {
    margin: 0 0 0.4rem;
    font-size: 1.2rem;
    color: #ff6b6b;
  }
  .footer-brand p {
    margin: 0.3rem 0;
    color: #556070;
    font-size: 0.98rem;
  }
  .footer-links h5,
  .footer-contact h5 {
    margin: 0 0 0.6rem;
    font-size: 1.05rem;
    color: #072033;
  }
  .footer-links ul,
  .footer-contact ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    font-size: 0.98rem;
    color: #556070;
  }
  .footer-links a,
  .footer-contact a {
    color: #072033;
    text-decoration: none;
    transition: color 150ms ease, transform 150ms ease;
  }
  .footer-links a:hover,
  .footer-contact a:hover {
    color: #ff6b6b;
    transform: translateX(4px);
  }
  .footer-social {
    margin-top: 0.6rem;
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem;
    font-size: 0.95rem;
    color: #556070;
  }
  .footer-social a {
    color: #072033;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
  }
  .footer-social a:hover {
    color: #ff6b6b;
  }
  .footer-social svg {
    width: 18px;
    height: 18px;
    fill: currentColor;
  }
  @media (min-width: 720px) {
    .footer-grid {
      grid-template-columns: 2fr 1fr 1fr;
    }
  }
</style>
<footer>
  <div class="container footer-grid">
    <section class="footer-brand">
      <h4>KidTech Academy Kenya</h4>
      <p>Inspiring young innovators across Chuka and the wider Mount Kenya region.</p>
      <p>&copy; <?php echo date('Y'); ?> KidTech Academy Kenya. All rights reserved.</p>
    </section>

    <section class="footer-links">
      <h5>Explore</h5>
      <ul>
        <li><a href="/KidTech/index.php">Home</a></li>
        <li><a href="/KidTech/courses.php">Courses</a></li>
        <li><a href="/KidTech/contact_tutor.php">Contact a Tutor</a></li>
        <li><a href="/KidTech/about.php">About Us</a></li>
      </ul>
    </section>

    <section class="footer-contact">
      <h5>Stay in touch</h5>
      <ul>
        <li><a href="mailto:hello@kidtech.co.ke">hello@kidtech.co.ke</a></li>
        <li><a href="tel:+254712345678">+254 712 345 678</a></li>
        <li>Njukiini Road, Chuka, Kenya</li>
      </ul>
      <div class="footer-social">
        <a href="https://www.facebook.com/KidTechAcademy" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13 22v-8h3l1-4h-4V7.5c0-1.1.4-1.5 1.5-1.5H17V2.1C16.3 2 15.1 2 13.8 2 10.9 2 9 3.7 9 6.8V10H6v4h3v8h4z"/></svg>
          Facebook
        </a>
        <span aria-hidden="true">&nbsp;</span>
        <a href="https://www.instagram.com/KidTechAcademy" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2C4.2 2 2 4.2 2 7v10c0 2.8 2.2 5 5 5h10c2.8 0 5-2.2 5-5V7c0-2.8-2.2-5-5-5H7zm10 2c1.7 0 3 1.3 3 3v10c0 1.7-1.3 3-3 3H7c-1.7 0-3-1.3-3-3V7c0-1.7 1.3-3 3-3h10zm-5 3.5A4.5 4.5 0 0010.5 12 4.5 4.5 0 0012 16.5 4.5 4.5 0 0013.5 12 4.5 4.5 0 0012 7.5zm0 2A2.5 2.5 0 0114.5 12 2.5 2.5 0 0112 14.5 2.5 2.5 0 019.5 12 2.5 2.5 0 0112 9.5zm5.2-2.8a1 1 0 100 2 1 1 0 000-2z"/></svg>
          Instagram
        </a>
        <span aria-hidden="true">&nbsp;</span>
        <a href="https://www.youtube.com/@KidTechAcademy" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21.6 7.2a2.5 2.5 0 00-1.8-1.8C18 5 12 5 12 5s-6 0-7.8.4a2.5 2.5 0 00-1.8 1.8C2 9 2 12 2 12s0 3 .4 4.8a2.5 2.5 0 001.8 1.8C6 19 12 19 12 19s6 0 7.8-.4a2.5 2.5 0 001.8-1.8C22 15 22 12 22 12s0-3-.4-4.8zM10 15.3V8.7L15.2 12 10 15.3z"/></svg>
          YouTube
        </a>
      </div>
    </section>
  </div>
</footer>

<!-- Main script (menu toggle) -->
<script src="/KidTech/assets/js/main.js"></script>
