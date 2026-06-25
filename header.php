<?php
$currentPage = basename($_SERVER['PHP_SELF']);

/* Dynamic Title + Description */
if($currentPage == 'about.php'){
    $pageTitle = "About MAGUSNETZ | Web Development & Digital Marketing Company in Goa";
    $pageDescription = "Learn about MAGUSNETZ, a Goa-based web development and digital marketing company offering SEO, mobile apps, branding and growth-focused digital solutions.";
}
elseif($currentPage == 'services.php'){
    $pageTitle = "Digital Services | Web, SEO, Apps | MAGUSNETZ Goa";
    $pageDescription = "Explore MAGUSNETZ digital services including web development, mobile app development, SEO and digital marketing solutions in Goa.";
}
elseif($currentPage == 'testimonials.php'){
    $pageTitle = "Client Testimonials | AEW Website Development by MAGUSNETZ";
    $pageDescription = "Read client testimonials about AEW website development by MAGUSNETZ and discover how our SEO-optimized web solutions help businesses grow.";
}
else {
    $pageTitle = "MAGUSNETZ | Web Development & Digital Marketing Services in Goa";
    $pageDescription = "MAGUSNETZ is a Goa-based web development and digital marketing company offering websites, mobile apps, SEO, branding and AI solutions.";
}

/* Canonical */
if($currentPage == 'index.php'){
    $canonicalURL = "https://www.magusnetz.com/";
} else {
    $canonicalURL = "https://www.magusnetz.com/".$currentPage;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $pageTitle; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo $canonicalURL; ?>">

    <link rel="icon" type="image/png" sizes="32x32" href="images/Untitled_design.jpg">
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon-64.jpg">
    <link rel="apple-touch-icon" sizes="180x180" href="images/favicon-64.jpg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@200;300;400;500;600&family=Syne:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="templatemo-nexaverse.css">
    <?php if($currentPage == 'index.php') { ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ProfessionalService",
  "@id": "https://www.magusnetz.com/#business",
  "name": "MAGUSNETZ",
  "url": "https://www.magusnetz.com/",
  "logo": "https://www.magusnetz.com/images/logo4.png",
  "image": "https://www.magusnetz.com/images/logo4.png",
  "description": "MAGUSNETZ is a Goa-based digital solutions company specializing in web development, mobile apps, SEO, branding and AI services.",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Goa",
    "addressRegion": "GA",
    "addressCountry": "IN"
  },
  "areaServed": {
    "@type": "Country",
    "name": "India"
  },
  "sameAs": []
}
</script>
<?php } ?>
</head>
    <!-- Loading Screen -->
    <div class="loading-screen" id="loadingScreen">
        <div class="loader-ring"></div>
        <div class="loading-text">Initializing Experience...</div>
    </div>

    <!-- Ambient Background -->
    <div class="ambient-bg">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <!-- Grid Overlay -->
    <div class="grid-overlay"></div>

    <!-- Main Container -->
    <!-- <div class="container">
        <div class="header" id="mainHeader">
                <div class="logo">
                    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#00f0ff"/>
                                <stop offset="100%" style="stop-color:#ff00d4"/>
                            </linearGradient>
                        </defs>
                        
                        <image 
                            href="images/logo.png" 
                            x="10" y="10" 
                            width="80" height="80" 
                        />
                        
                    </svg>
                </div>
            </div>
            <h1 class="brand-name">MAGUSNETZ</h1>
            <p class="tagline">INNOVATION | DEVELOPMENT | SOLUTION | AI</p>
        </div> -->
  