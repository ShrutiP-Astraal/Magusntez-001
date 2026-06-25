
<?php 
include_once('header.php');
?>
   <!-- Header -->
                <div class="header" id="mainHeader" style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 60px 20px; text-align: center; font-family: 'Syne', sans-serif;">
            
            <div class="logo" 
                style="width: 140px; height: 140px; margin-bottom: 10px; transition: transform 0.3s ease;" 
                onmouseover="this.style.transform='scale(1.1)'" 
                onmouseout="this.style.transform='scale(1.0)'">
                <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" style="width: 100%; height: 100%;">
                    <defs>
                        <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#00f0ff"/>
                            <stop offset="100%" style="stop-color:#ff00d4"/>
                        </linearGradient>
                    </defs>
                    <image href="images/logo4.png" x="0" y="0" width="100" height="100" />
                </svg>
            </div>

            <h1 class="brand-name" style="font-size: 3.5rem; font-weight: 700; letter-spacing: 8px; color: #00f0ff; margin: 0; text-transform: uppercase; text-shadow: 0 0 15px rgba(0, 240, 255, 0.7), 0 0 30px rgba(0, 240, 255, 0.3); transition: text-shadow 0.3s ease;"
                onmouseover="this.style.textShadow='0 0 25px rgba(0, 240, 255, 1), 0 0 40px rgba(0, 240, 255, 0.5)'"
                onmouseout="this.style.textShadow='0 0 15px rgba(0, 240, 255, 0.7), 0 0 30px rgba(0, 240, 255, 0.3)'">
                MAGUSNETZ
            </h1>

            <p class="tagline" style="font-family: 'Outfit', sans-serif; font-size: 0.85rem; letter-spacing: 4px; color: rgba(255, 255, 255, 0.7); margin-top: 10px; text-transform: uppercase;">
                INNOVATION | DEVELOPMENT | SOLUTION | AI
            </p>
        </div>
        <!-- Menu Grid -->
        <div class="menu-grid" id="menuGrid">
            <div class="menu-item initial-load" onclick="window.location.href='intro.php'">
                <div class="menu-badge">IN</div>
                <div class="menu-title">Introduction</div>
            </div>
            <div class="menu-item initial-load" onclick="window.location.href='services.php'">
                <div class="menu-badge">SV</div>
                <div class="menu-title">Services</div>
            </div>
            <div class="menu-item initial-load" data-section="gallery">
                <div class="menu-badge">GL</div>
                <div class="menu-title">Gallery</div>
            </div>
            <div class="menu-item initial-load" onclick="window.location.href='testimonials.php'">
                <div class="menu-badge">TM</div>
                <div class="menu-title">Testimonials</div>
            </div>
            <div class="menu-item initial-load" onclick="window.location.href='about.php'">
                <div class="menu-badge">AB</div>
                <div class="menu-title">About</div>
            </div>
            <div class="menu-item initial-load" onclick="window.location.href='contact.php'">
                <div class="menu-badge">CT</div>
                <div class="menu-title">Contact</div>
            </div>
        </div>

       
            <!-- Services Section -->
            <!-- <div class="content-section" id="services">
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
                <button class="back-btn" onclick="backToMenu()">← Back to Menu</button>

                <div class="section-header">
                    <h2 class="section-title">Our Services</h2>
                    <p class="section-subtitle">Comprehensive solutions for the digital age</p>
                </div>

                <div class="tabs-container">
                    <div class="tab-buttons">
                        <button class="tab-btn active" onclick="switchTab(this, 'development')">Development</button>
                        <button class="tab-btn" onclick="switchTab(this, 'design')">Design</button>
                        <button class="tab-btn" onclick="switchTab(this, 'consulting')">Consulting</button>
                        <button class="tab-btn" onclick="switchTab(this, 'support')">Support</button>
                    </div>

                    <div class="tab-content">
                        <div class="tab-pane active" id="development">
                            <div class="services-list">
                                <div class="service-row">
                                    <div class="service-row-icon">
                                        <img src="images/ai-optimized-templates.jpg" alt="AI Development">
                                    </div>
                                    <div class="service-row-content">
                                        <h4>AI Development</h4>
                                        <p>Custom AI solutions powered by machine learning and neural networks for intelligent automation and predictive analytics.</p>
                                    </div>
                                    <div class="service-row-arrow">→</div>
                                </div>
                                <div class="service-row">
                                    <div class="service-row-icon">
                                        <img src="images/coding-screen.jpg" alt="Web Applications">
                                    </div>
                                    <div class="service-row-content">
                                        <h4>Web Applications</h4>
                                        <p>Responsive, scalable web apps built with modern frameworks like React, Vue, and Next.js for optimal performance.</p>
                                    </div>
                                    <div class="service-row-arrow">→</div>
                                </div>
                                <div class="service-row">
                                    <div class="service-row-icon">
                                        <img src="images/ai-mobile-app.jpg" alt="Mobile Apps">
                                    </div>
                                    <div class="service-row-content">
                                        <h4>Mobile Apps</h4>
                                        <p>Native and cross-platform mobile solutions for iOS and Android that deliver seamless user experiences.</p>
                                    </div>
                                    <div class="service-row-arrow">→</div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="design">
                            <div class="services-list">
                                <div class="service-row">
                                    <div class="service-row-icon">
                                        <img src="images/design-screen.jpg" alt="UX/UI Design">
                                    </div>
                                    <div class="service-row-content">
                                        <h4>UX/UI Design</h4>
                                        <p>Beautiful, intuitive interfaces that delight users and drive engagement through research-backed design principles.</p>
                                    </div>
                                    <div class="service-row-arrow">→</div>
                                </div>
                                <div class="service-row">
                                    <div class="service-row-icon">
                                        <img src="images/brand-identity.jpg" alt="Brand Identity">
                                    </div>
                                    <div class="service-row-content">
                                        <h4>Brand Identity</h4>
                                        <p>Complete brand packages including logos, typography, color systems, and comprehensive brand guidelines.</p>
                                    </div>
                                    <div class="service-row-arrow">→</div>
                                </div>
                                <div class="service-row">
                                    <div class="service-row-icon">
                                        <img src="images/motion-design.jpg" alt="Motion Design">
                                    </div>
                                    <div class="service-row-content">
                                        <h4>Motion Design</h4>
                                        <p>Engaging animations and interactive experiences that bring your digital products to life.</p>
                                    </div>
                                    <div class="service-row-arrow">→</div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="consulting">
                            <div class="services-list">
                                <div class="service-row">
                                    <div class="service-row-icon">
                                        <img src="images/digital-strategy.jpg" alt="Digital Strategy">
                                    </div>
                                    <div class="service-row-content">
                                        <h4>Digital Strategy</h4>
                                        <p>Strategic planning for digital transformation initiatives that align technology with business objectives.</p>
                                    </div>
                                    <div class="service-row-arrow">→</div>
                                </div>
                                <div class="service-row">
                                    <div class="service-row-icon">
                                        <img src="images/tech-audit.jpg" alt="Technology Audit">
                                    </div>
                                    <div class="service-row-content">
                                        <h4>Technology Audit</h4>
                                        <p>Comprehensive assessment of your tech infrastructure to identify opportunities and optimize performance.</p>
                                    </div>
                                    <div class="service-row-arrow">→</div>
                                </div>
                                <div class="service-row">
                                    <div class="service-row-icon">
                                        <img src="images/process-optimized.jpg" alt="Process Optimization">
                                    </div>
                                    <div class="service-row-content">
                                        <h4>Process Optimization</h4>
                                        <p>Streamline workflows with automation and best practices for maximum efficiency and productivity.</p>
                                    </div>
                                    <div class="service-row-arrow">→</div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="support">
                            <div class="services-list">
                                <div class="service-row">
                                    <div class="service-row-icon">
                                        <img src="images/247-support.jpg" alt="24/7 Support">
                                    </div>
                                    <div class="service-row-content">
                                        <h4>24/7 Support</h4>
                                        <p>Round-the-clock technical assistance and maintenance to keep your systems running smoothly.</p>
                                    </div>
                                    <div class="service-row-arrow">→</div>
                                </div>
                                <div class="service-row">
                                    <div class="service-row-icon">
                                        <img src="images/training-center.jpg" alt="Training">
                                    </div>
                                    <div class="service-row-content">
                                        <h4>Training & Workshops</h4>
                                        <p>Empower your team with expert-led training sessions tailored to your technology stack.</p>
                                    </div>
                                    <div class="service-row-arrow">→</div>
                                </div>
                                <div class="service-row">
                                    <div class="service-row-icon">
                                        <img src="images/managed-service.jpg" alt="Managed Services">
                                    </div>
                                    <div class="service-row-content">
                                        <h4>Managed Services</h4>
                                        <p>End-to-end management of your digital infrastructure for worry-free operations.</p>
                                    </div>
                                    <div class="service-row-arrow">→</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- Gallery Section -->
            <!-- <div class="content-section" id="gallery">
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
                <button class="back-btn" onclick="backToMenu()">← Back to Menu</button>

                <div class="section-header">
                    <h2 class="section-title">Our Portfolio</h2>
                    <p class="section-subtitle">Explore our latest works</p>
                </div>

                <div class="filter-buttons">
                    <button class="filter-btn active" onclick="filterGallery('all', this)">All</button>
                    <button class="filter-btn" onclick="filterGallery('web', this)">Web</button>
                    <button class="filter-btn" onclick="filterGallery('mobile', this)">Mobile</button>
                    <button class="filter-btn" onclick="filterGallery('branding', this)">Branding</button>
                </div>

                <div class="gallery-grid">
                    <div class="gallery-item" data-category="web">
                        <img src="images/coding-screen.jpg" alt="Project 1">
                        <div class="gallery-overlay">
                            <h4>E-Commerce Platform</h4>
                            <p>Web Development</p>
                        </div>
                    </div>
                    <div class="gallery-item" data-category="mobile">
                        <img src="images/ai-mobile-app.jpg" alt="Project 2">
                        <div class="gallery-overlay">
                            <h4>Fitness App</h4>
                            <p>Mobile Development</p>
                        </div>
                    </div>
                    <div class="gallery-item" data-category="branding">
                        <img src="images/brand-identity.jpg" alt="Project 3">
                        <div class="gallery-overlay">
                            <h4>Brand Identity</h4>
                            <p>Design & Branding</p>
                        </div>
                    </div>
                    <div class="gallery-item" data-category="web">
                        <img src="images/managed-service.jpg" alt="Project 4">
                        <div class="gallery-overlay">
                            <h4>Analytics Dashboard</h4>
                            <p>Web Application</p>
                        </div>
                    </div>
                    <div class="gallery-item" data-category="mobile">
                        <img src="images/ai-optimized-templates.jpg" alt="Project 5">
                        <div class="gallery-overlay">
                            <h4>Banking App</h4>
                            <p>Mobile Development</p>
                        </div>
                    </div>
                    <div class="gallery-item" data-category="branding">
                        <img src="images/digital-strategy.jpg" alt="Project 6">
                        <div class="gallery-overlay">
                            <h4>Startup Branding</h4>
                            <p>Design & Identity</p>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- Testimonials Section -->
            <!-- <div class="content-section" id="testimonials">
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
                <button class="back-btn" onclick="backToMenu()">← Back to Menu</button>

                <div class="section-header">
                    <h2 class="section-title">Client Stories</h2>
                    <p class="section-subtitle">What our clients say about us</p>
                </div>

                <div class="testimonials-grid">
                    <div class="testimonial-card">
                        <p class="testimonial-text">Working with NexaVerse transformed our digital presence. Their innovative approach and attention to detail exceeded our expectations at every turn.</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop" alt="Client 1">
                            </div>
                            <div class="author-info">
                                <h5>Michael Chen</h5>
                                <p>CEO, TechVentures</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <p class="testimonial-text">The team's expertise in UX design helped us create an app that our users absolutely love. Our engagement metrics have increased by 200%.</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&h=200&fit=crop" alt="Client 2">
                            </div>
                            <div class="author-info">
                                <h5>Sarah Johnson</h5>
                                <p>Product Director, InnovateCo</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <p class="testimonial-text">From strategy to execution, NexaVerse delivered exceptional results. Their commitment to quality is unmatched in the industry.</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=200&h=200&fit=crop" alt="Client 3">
                            </div>
                            <div class="author-info">
                                <h5>David Park</h5>
                                <p>Founder, StartupHub</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <p class="testimonial-text">The AI solutions they built for us have revolutionized our operations. We've seen a 40% increase in efficiency since implementation.</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&h=200&fit=crop" alt="Client 4">
                            </div>
                            <div class="author-info">
                                <h5>Emily Zhang</h5>
                                <p>COO, DataFlow Inc</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- About Section -->
            <!-- <div class="content-section" id="about">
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
                <button class="back-btn" onclick="backToMenu()">← Back to Menu</button>

                <div class="section-header">
                    <h2 class="section-title">About Us</h2>
                    <p class="section-subtitle">Our story, mission, and values</p>
                </div>

                <div class="about-content">
                    <div class="about-text">
                        <h3>Pioneering Digital Innovation</h3>
                        <p>Founded in 2020, NexaVerse has grown from a small team of passionate developers into a leading digital agency. We believe in pushing boundaries and creating solutions that make a real difference.</p>
                        <p>Our diverse team brings together expertise from design, development, AI, and strategy to deliver holistic solutions that drive business growth and user engagement.</p>
                        <p>We're not just building products – we're shaping the future of digital experiences.</p>
                        <p>Discover AI-optimized web templates from <a href="https://templatemo.com" rel="nofollow" target="_blank">TemplateMo</a>. Maximize efficiency with the timer platform at <a href="https://timermo.com" rel="nofollow" target="_blank">TimerMo</a>. Design like a pro using vector stickers from <a href="https://www.vectorsticker.com" rel="nofollow" target="_blank">VectorSticker</a>.</p>
                    </div>
                    <div class="about-image">
                        <img src="images/about-our-team.jpg" alt="Our Team">
                    </div>
                </div>
            </div> -->

            <!-- Contact Section -->
            <!-- <div class="content-section" id="contact">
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
                <button class="back-btn" onclick="backToMenu()">← Back to Menu</button>

                <div class="section-header">
                    <h2 class="section-title">Get in Touch</h2>
                    <p class="section-subtitle">Let's create something amazing together</p>
                </div>

                <div class="contact-grid">
                    <div class="contact-form">
                        <div class="form-group">
                            <input type="text" placeholder="Your Name">
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="Your Email">
                        </div>
                        <div class="form-group">
                            <input type="text" placeholder="Subject">
                        </div>
                        <div class="form-group">
                            <textarea placeholder="Your Message"></textarea>
                        </div>
                        <button class="submit-btn">Send Message</button>
                    </div>
                    <div class="contact-info">
                        <div class="contact-item">
                            <div class="contact-icon">📍</div>
                            <div class="contact-details">
                                <h4>Location</h4>
                                <p>123 Innovation Drive, San Francisco, CA 94107</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">📧</div>
                            <div class="contact-details">
                                <h4>Email</h4>
                                <p>hello@nexaverse.com</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">📞</div>
                            <div class="contact-details">
                                <h4>Phone</h4>
                                <p>+1 (555) 123-4567</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->

      
    <?php
include_once('footer.php');
?>

</body>
</html>
