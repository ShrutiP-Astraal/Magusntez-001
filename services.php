<?php include_once('header.php'); ?> 

 <!-- Services Section -->
            <div class="content-section active" id="services">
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
            <button class="back-btn" onclick="window.location.href='index.php'">
    ← Back to Menu
</button>


                <div class="section-header">
                    <h2 class="section-title">Our Services</h2>
                    <p class="section-subtitle">Comprehensive solutions for the digital age</p>
                </div>

                <div class="tab-buttons">
    <button class="tab-btn active" onclick="switchTab(this, 'development')">Development</button>
    <button class="tab-btn" onclick="switchTab(this, 'branding')">Branding</button>
    <button class="tab-btn" onclick="switchTab(this, 'marketing')">Marketing</button>
</div>


                    <div class="tab-content">
                        <div class="tab-pane active" id="development">
    <div class="services-list">

        <div class="service-row">
            <div class="service-row-icon">
                <img src="images/coding-screen.jpg" alt="Web Development">
            </div>
            <div class="service-row-content">
                <h4>Web Development</h4>
                <p>Custom, responsive websites and web platforms engineered for performance, scalability, and modern user experience.</p>
            </div>
            <div class="service-row-arrow">→</div>
        </div>

        <div class="service-row">
            <div class="service-row-icon">
                <img src="images/ai-mobile-app.jpg" alt="Mobile App Development">
            </div>
            <div class="service-row-content">
                <h4>Mobile Application Development</h4>
                <p>High-performance Android and iOS applications built with native and cross-platform technologies.</p>
            </div>
            <div class="service-row-arrow">→</div>
        </div>

    </div>
</div>


                        <div class="tab-pane" id="branding">
    <div class="services-list">

        <div class="service-row">
            <div class="service-row-icon">
                <img src="images/brand-identity.jpg" alt="Logo Design">
            </div>
            <div class="service-row-content">
                <h4>Logo Designing</h4>
                <p>Distinctive, memorable logos that define your brand identity and create a lasting visual impact.</p>
            </div>
            <div class="service-row-arrow">→</div>
        </div>

    </div>
</div>

                       <div class="tab-pane" id="marketing">
    <div class="services-list">

        <div class="service-row">
            <div class="service-row-icon">
                <img src="images/digital-strategy.jpg" alt="Social Media Handling">
            </div>
            <div class="service-row-content">
                <h4>Social Media Handling</h4>
                <p>Strategic content creation, posting, and audience engagement to build a strong digital presence.</p>
            </div>
            <div class="service-row-arrow">→</div>
        </div>

        <div class="service-row">
            <div class="service-row-icon">
                <img src="images/digital-strategy.jpg" alt="Digital Marketing">
            </div>
            <div class="service-row-content">
                <h4>Digital Marketing</h4>
                <p>Performance-driven marketing campaigns designed to generate leads, traffic, and conversions.</p>
            </div>
            <div class="service-row-arrow">→</div>
        </div>

        <div class="service-row">
            <div class="service-row-icon">
                <img src="images/tech-audit.jpg" alt="SEO Setup">
            </div>
            <div class="service-row-content">
                <h4>SEO Setup</h4>
                <p>Complete on-page and technical SEO setup to improve search visibility and organic rankings.</p>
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
            </div>


<?php include_once('footer.php'); ?>
