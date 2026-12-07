<?php
/**
 * CIS324 Web Engineering - Global Footer Layout
 */
require_once __DIR__ . '/../../helpers/functions.php';
?>
    <!-- Footer Section Starts -->
    <footer class="footer">
        <section class="footer-container">
            <div class="box-container">
                <div class="box">
                    <h3>quick links</h3>
                    <a href="index.php?page=home#home">home</a>
                    <a href="index.php?page=home#products">products</a>
                    <a href="index.php?page=home#featured">featured</a>
                    <a href="index.php?page=home#deal">deal</a>
                    <a href="index.php?page=home#review">review</a>
                </div>

                <div class="box">
                    <h3>customer account</h3>
                    <?php if (is_authenticated()): ?>
                        <a href="index.php?page=orders">my order history</a>
                        <a href="index.php?page=cart">view my cart</a>
                        <?php if (is_admin()): ?>
                            <a href="index.php?page=admin">inventory admin</a>
                        <?php endif; ?>
                        <a href="index.php?page=logout">sign out</a>
                    <?php else: ?>
                        <a href="index.php?page=login">sign in</a>
                        <a href="index.php?page=register">create account</a>
                        <a href="index.php?page=cart">view cart</a>
                    <?php endif; ?>
                </div>

                <div class="box">
                    <h3>store downloads</h3>
                    <a href="#">windows store</a>
                    <a href="#">apple app store</a>
                    <a href="#">google play store</a>
                </div>

                <div class="box">
                    <h3>contact & location</h3>
                    <a href="tel:+8801905088840"><i class="fas fa-phone"></i> +8801905088840</a>
                    <a href="mailto:redwan241-16-043@diu.edu.bd"><i class="fas fa-envelope"></i> redwan241-16-043@diu.edu.bd</a>
                    <a href="#"><i class="fas fa-map-marker-alt"></i> Dhaka, Bangladesh - 1110</a>
                    <img src="images/payment.png" alt="Supported Payment Gateways">
                </div>
            </div>

            <div class="credit">
                Created by <span>MD Sabbir Sikder Redwan</span> | CIS324 Web Engineering Assignment
            </div>
        </section>
    </footer>
    <!-- Footer Section Ends -->

    <!-- Toast Notification Container -->
    <div id="toast-container"></div>

    <!-- External Swiper JS -->
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    <!-- Student's Original UI Interaction Script -->
    <script src="js/script.js"></script>

    <!-- Modern Architecture AJAX Fetch API Script -->
    <script src="js/app.js"></script>
</body>
</html>

