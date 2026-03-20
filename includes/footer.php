    <!-- Footer -->
    <footer class="footer">
        <div class="footer-top">
            <div class="container">
                <div class="footer-grid">

                    <!-- About Column -->
                    <div class="footer-col footer-about">
                        <div class="footer-logo">
                            <i class="fas fa-comments"></i>
                            <div>
                                <span>Let's <strong>Talk</strong></span>
                                <small>Foundation</small>
                            </div>
                        </div>
                        <p>Dedicated to healing minds, transforming lives, and building futures through professional counselling, mental health advocacy, and career guidance services across Uganda.</p>
                        <div class="footer-social">
                            <a href="<?php echo SOCIAL_FACEBOOK; ?>" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="<?php echo SOCIAL_TWITTER; ?>" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                            <a href="<?php echo SOCIAL_INSTAGRAM; ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="<?php echo SOCIAL_LINKEDIN; ?>" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="<?php echo SOCIAL_YOUTUBE; ?>" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="footer-col">
                        <h4 class="footer-heading"><i class="fas fa-link"></i> Quick Links</h4>
                        <ul class="footer-links">
                            <li><a href="/index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                            <li><a href="/about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                            <li><a href="/services.php"><i class="fas fa-chevron-right"></i> Our Services</a></li>
                            <li><a href="/gallery.php"><i class="fas fa-chevron-right"></i> Gallery</a></li>
                            <li><a href="/ebook.php"><i class="fas fa-chevron-right"></i> E-Books & Articles</a></li>
                            <li><a href="/contact.php"><i class="fas fa-chevron-right"></i> Contact Us</a></li>
                        </ul>
                    </div>

                    <!-- Services -->
                    <div class="footer-col">
                        <h4 class="footer-heading"><i class="fas fa-concierge-bell"></i> Our Services</h4>
                        <ul class="footer-links">
                            <li><a href="/services.php#mental"><i class="fas fa-chevron-right"></i> Mental Counselling</a></li>
                            <li><a href="/services.php#hiv"><i class="fas fa-chevron-right"></i> HIV Counselling</a></li>
                            <li><a href="/services.php#marriage"><i class="fas fa-chevron-right"></i> Marriage Counselling</a></li>
                            <li><a href="/services.php#youth"><i class="fas fa-chevron-right"></i> Youth Empowerment</a></li>
                            <li><a href="/services.php#employment"><i class="fas fa-chevron-right"></i> Employment Guidance</a></li>
                            <li><a href="/services.php#advocacy"><i class="fas fa-chevron-right"></i> Mental Health Advocacy</a></li>
                        </ul>
                    </div>

                    <!-- Contact -->
                    <div class="footer-col footer-contact-col">
                        <h4 class="footer-heading"><i class="fas fa-address-book"></i> Get In Touch</h4>
                        <ul class="footer-contact-list">
                            <li>
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Plot 7 Kulubya Close,<br>Bugolobi, Kampala, Uganda</span>
                            </li>
                            <li>
                                <i class="fas fa-phone-alt"></i>
                                <span>
                                    <a href="tel:<?php echo formatTel(SITE_PHONE1); ?>"><?php echo SITE_PHONE1; ?></a><br>
                                    <a href="tel:<?php echo formatTel(SITE_PHONE2); ?>"><?php echo SITE_PHONE2; ?></a>
                                </span>
                            </li>
                            <li>
                                <i class="fas fa-envelope"></i>
                                <span>
                                    <a href="mailto:<?php echo SITE_EMAIL_INFO; ?>"><?php echo SITE_EMAIL_INFO; ?></a><br>
                                    <a href="mailto:<?php echo SITE_EMAIL_SALES; ?>"><?php echo SITE_EMAIL_SALES; ?></a><br>
                                    <a href="mailto:<?php echo SITE_EMAIL_DIRECTOR; ?>"><?php echo SITE_EMAIL_DIRECTOR; ?></a>
                                </span>
                            </li>
                        </ul>
                        <div class="footer-emergency">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>Mental Health Crisis Line:<br><strong>0779 572037</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All Rights Reserved. | Designed with <i class="fas fa-heart" style="color:#e74c3c"></i> for Mental Wellness</p>
                <p class="footer-bottom-links">
                    <a href="#">Privacy Policy</a> &bull;
                    <a href="#">Terms of Service</a> &bull;
                    <a href="#">Disclaimer</a>
                </p>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <button class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Main JS -->
    <script src="/assets/js/main.js"></script>
</body>
</html>
