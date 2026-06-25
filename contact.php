<?php 
session_start();
include_once('header.php'); 
?>

<!-- Contact Section -->
            <div class="content-section active" id="contact">
                <div class="section-header-small">
                    <div class="small-logo" >
                <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" style="width: 100%; height: 100%;">
                    <defs>
                        <linearGradient id="smallLogoGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#00f0ff"/>
                                    <stop offset="100%" style="stop-color:#ff00d4"/>
                                </linearGradient>
                    </defs>
                    <image href="images/logo4.png" x="0" y="0" width="100" height="100" />
                </svg>
            </div>
                    <div class="small-brand">
                        <h3>MAGUSNETZ</h3>
                        <p>INNOVATION | DEVELOPMENT | SOLUTION | AI</p>
                    </div>
                </div>
                <button class="back-btn" onclick="window.location.href='index.php'">← Back to Menu</button>

                <div class="section-header">
                 <h2 class="section-title">Contact MAGUSNETZ</h2>
                     <p class="section-subtitle">
            Web Development & Digital Marketing Company in Goa – Let’s Grow Your Business Online
        </p> </div>
        <!-- alert message -->
<?php if(isset($_SESSION['form_status'])): ?>

    <div class="form-alert <?php echo $_SESSION['form_status']; ?>">
        <?php 
            if($_SESSION['form_status'] == "success"){
                echo "✅ Thank you! Your message has been sent successfully.";
            } else {
                echo "❌ Something went wrong. Please try again.";
            }
        ?>
    </div>

    <?php unset($_SESSION['form_status']); ?>

<?php endif; ?>
   <!-- end alert message -->
                <div class="contact-grid">
                    
                    <div class="contact-form">
    <form action="forms.php" method="POST" class="contact-form">

        <div class="form-group">
            <input type="text" name="name" placeholder="Your Full Name" required>
        </div>

        <div class="form-group">
            <input type="email" name="email" placeholder="Your Email Address" required>
        </div>

        <div class="form-group">
            <input type="tel" name="phone" placeholder="Your Contact Number" required>
        </div>

        <div class="form-group">
            <input type="text" name="subject" placeholder="Service Required (Web Development, SEO, etc.)">
        </div>

        <div class="form-group">
            <textarea name="message" placeholder="Tell us about your project..." required></textarea>
        </div>

        <button type="submit" class="submit-btn">
            Request Free Consultation
        </button>

    </form>
</div>
                    <div class="contact-info">
                            <div class="contact-item">
                <div class="contact-icon">📍</div>
                <div class="contact-details">
                    <h4>Location</h4>
                    <p>Goa, India</p>
                </div>
            </div>
                        <div class="contact-item">
                <div class="contact-icon">📧</div>
                <div class="contact-details">
                    <h4>Email</h4>
                    <p>info@magusnetz.com</p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon">📞</div>
                <div class="contact-details">
                    <h4>Phone</h4>
                    <p>+91 9136331289</p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon">🌐</div>
                <div class="contact-details">
                    <h4>Services</h4>
                    <p>Website Development | Mobile Apps | SEO | Social Media | Digital Marketing</p>
                </div>
            </div>
                    </div>  
                </div>
            </div>
        </div>
<script>
setTimeout(function() {
    const alertBox = document.querySelector('.form-alert');
    if(alertBox){
        alertBox.style.transition = "opacity 0.5s ease";
        alertBox.style.opacity = "0";
        setTimeout(() => alertBox.remove(), 500);
    }
}, 5000);
</script>
<?php include_once('footer.php'); ?>
