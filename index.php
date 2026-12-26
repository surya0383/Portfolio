<?php
$form_status = '';
$form_feedback = '';
$old_values = [
    'name'    => '',
    'company' => '',
    'email'   => '',
    'phone'   => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['submit']) || isset($_POST['ajax']))) {
    $old_values['name']    = trim((string) ($_POST['name'] ?? ''));
    $old_values['company'] = trim((string) ($_POST['company'] ?? ''));
    $old_values['email']   = trim((string) ($_POST['email'] ?? ''));
    $old_values['phone']   = trim((string) ($_POST['phone'] ?? ''));
    $old_values['message'] = trim((string) ($_POST['message'] ?? ''));

    if (
        $old_values['name'] === '' ||
        $old_values['company'] === '' ||
        $old_values['email'] === '' ||
        $old_values['phone'] === '' ||
        $old_values['message'] === ''
    ) {
        $form_status = 'error';
        $form_feedback = 'Please fill in all required fields before sending your message.';
    } elseif (!filter_var($old_values['email'], FILTER_VALIDATE_EMAIL)) {
        $form_status = 'error';
        $form_feedback = 'Please enter a valid email address.';
    } else {
        $smtp_config = require __DIR__ . '/smtp_config.php';
        require_once __DIR__ . '/smtp_mailer.php';
        $sendResult = portfolio_send_smtp_mail($smtp_config, $old_values);
        if ($sendResult['ok']) {
            $safeName = htmlspecialchars($old_values['name'], ENT_QUOTES, 'UTF-8');
            $safeEmail = htmlspecialchars($old_values['email'], ENT_QUOTES, 'UTF-8');
            $form_status = 'success';
            $form_feedback = !empty($sendResult['auto_reply_sent'])
                ? "Thank you, {$safeName}! Your message has been sent to Surya, and a confirmation email has been sent to {$safeEmail}."
                : "Thank you, {$safeName}! Your message has been sent directly via SMTP. Surya will get back to you shortly.";
            $old_values = ['name' => '', 'company' => '', 'email' => '', 'phone' => '', 'message' => ''];
        } else {
            $form_status = 'error';
            $form_feedback = htmlspecialchars($sendResult['error'] ?: 'Unable to send message right now.', ENT_QUOTES, 'UTF-8');
        }
    }

    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    if ($isAjax) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'status'  => $form_status,
            'message' => html_entity_decode($form_feedback, ENT_QUOTES, 'UTF-8'),
        ]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

	<head>
		<!-- Meta -->
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta name="description" content="Surya Kant Tiwari — Results-driven Digital Marketing Manager with 5+ years of experience in Performance Marketing, PPC, Google Ads, Meta Ads, Technical SEO, and GA4 across India, the UK, and the USA.">
		<!-- SITE TITLE -->
		<title>Surya Kant Tiwari — Digital Marketing Manager &amp; Performance Marketer</title>
		<link rel="icon" type="image/png" href="assets/img/logo.png">
		<!-- Latest Bootstrap min CSS -->
		<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
		<!-- Google Font -->
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Rubik:wght@400;500;600;700;800&display=swap" rel="stylesheet">
		<!-- Icon CSS -->
		<link rel="stylesheet" href="assets/fonts/themify-icons.css">
		<link rel="stylesheet" href="assets/css/line-awesome.css">
		<link rel="stylesheet" href="assets/fonts/fontawesome/fontawesome.css">
		<!--- owl carousel Css-->
		<link rel="stylesheet" href="assets/owlcarousel/css/owl.carousel.min.css">
		<link rel="stylesheet" href="assets/owlcarousel/css/owl.theme.default.min.css">
		<!--jquery-simple-mobilemenu Css-->
		<link rel="stylesheet" href="assets/css/jquery-simple-mobilemenu.css">
		<!--magnific-popup Css-->
		<link rel="stylesheet" href="assets/css/magnific-popup.css">
		<!--animate Css-->
		<link rel="stylesheet" href="assets/css/animate.css">
		<!--YouTubePopUp Css-->
		<link rel="stylesheet" href="assets/css/YouTubePopUp.css">
		<!--Slick Css-->
		<link rel="stylesheet" href="assets/css/slick.css">
		<!--slick theme Css-->
		<link rel="stylesheet" href="assets/css/slick-theme.css">
		<!-- Style CSS -->
		<link rel="stylesheet" href="assets/css/style.css">
	</head>

    <body data-spy="scroll" data-offset="80">

		<!-- START PRELOADER -->
		<div class="preloader">
			<span class="loader"></span>
		</div>
		<!-- END PRELOADER -->

		<!-- START NAVBAR -->
		<div id="navigation" class="navbar-light bg-faded site-navigation">
			<div class="container-fluid">
				<div class="row">
					<div class="col-20 align-self-center">
						<div class="site-logo">
							<a href="#home"><img src="assets/img/logo.png" alt="Suryakant Tiwari"></a>
						</div>
					</div><!--- END Col -->

					<div class="col-60 d-flex justify-content-center">
						<nav id="main-menu">
							<ul>
								<li><a href="#home">Home</a></li>
								<li><a href="#about">About</a></li>
								<li><a href="#experience">Experience</a></li>
								<li><a href="#education">Education</a></li>
								<li><a href="#skills">Skills</a></li>
								<li><a href="#services">Services</a></li>
								<li><a href="#contact">Contact</a></li>
							</ul>
						</nav>
					</div><!--- END Col -->

					<div class="col-20 d-none d-xl-flex align-items-center justify-content-end header-actions-col">
						<a href="https://www.linkedin.com/in/surya-kant-tiwari-a42b17239" target="_blank" rel="noopener" class="header-btn">LinkedIn</a>
						<a href="#contactModalOverlay" class="border-btn open-contact-modal">Let’s Talk</a>
					</div><!--- END Col -->

					<ul class="mobile_menu">
						<li><a href="#home">Home</a></li>
						<li><a href="#about">About</a></li>
						<li><a href="#experience">Experience</a></li>
						<li><a href="#education">Education</a></li>
						<li><a href="#skills">Skills</a></li>
						<li><a href="#services">Services</a></li>
						<li><a href="#contact">Contact</a></li>
						<li><a href="#contactModalOverlay" class="open-contact-modal">Let’s Talk</a></li>
						<li><a href="#cvModalOverlay" class="open-cv-modal">Explore CV</a></li>
					</ul>
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</div>
		<!-- END NAVBAR -->

		<!-- START Home Banner -->
		<section id="home" class="home-banner" style="background-image: url('assets/img/banner.jpg');">
			<div class="container">
				<div class="row">
					<div class="col-xl-6 col-lg-12 col-12 align-self-center">
						<div class="home_banner_content">
							<h3>Hello I’m Surya !</h3>
							<h2>Performance <span>Marketer</span></h2>
							<p>
								Results-driven Digital Marketing Manager with 5+ years of experience across India,
								the UK &amp; the USA — managing ₹15–20L monthly ad spend and delivering 8X–10X ROAS.
							</p>
							<div class="hero-cta-group">
								<a href="#contactModalOverlay" class="yellow_btn open-contact-modal">Let’s Talk</a>
								<a href="#cvModalOverlay" class="normal_btn open-cv-modal"><i class="fas fa-file-alt"></i> Explore CV</a>
							</div>
						</div>
					</div><!-- End Col -->
				</div>
			</div>

			<div class="about-con">
				<img src="assets/img/icons/about-icon.svg" alt="about-icon">
			</div>

			<!-- Mobile-only Non-Fixed Hero WhatsApp Button -->
			<a href="https://wa.me/917634960383?text=Hi%20Surya%2C%20I%20visited%20your%20portfolio%20and%20would%20like%20to%20connect." target="_blank" rel="noopener" class="whatsapp-float no-print" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
				<svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
					<path fill="#ffffff" d="M16.002 3C8.832 3 3 8.832 3 16c0 2.29.598 4.527 1.734 6.494L3.06 28.94l6.605-1.64A12.94 12.94 0 0016.002 29C23.172 29 29 23.168 29 16S23.172 3 16.002 3zm0 23.58a10.55 10.55 0 01-5.38-1.47l-.386-.23-3.92.974.994-3.822-.252-.398A10.54 10.54 0 015.42 16c0-5.834 4.748-10.58 10.582-10.58 5.834 0 10.58 4.746 10.58 10.58 0 5.834-4.746 10.58-10.58 10.58zm5.802-7.926c-.318-.16-1.882-.928-2.174-1.034-.29-.106-.502-.16-.714.16-.212.318-.82 1.034-1.006 1.246-.186.212-.37.238-.688.08-.318-.16-1.344-.496-2.56-1.58-.946-.844-1.584-1.886-1.77-2.204-.186-.318-.02-.49.14-.648.144-.144.318-.37.478-.556.16-.186.212-.318.318-.53.106-.212.054-.398-.026-.556-.08-.16-.714-1.722-.978-2.356-.258-.618-.52-.534-.714-.544l-.61-.01c-.212 0-.556.08-.846.398-.29.318-1.112 1.086-1.112 2.65 0 1.564 1.138 3.074 1.298 3.286.16.212 2.24 3.42 5.428 4.796.758.328 1.35.524 1.812.67.762.242 1.454.208 2.002.126.61-.092 1.882-.77 2.148-1.512.264-.742.264-1.378.186-1.512-.08-.132-.29-.212-.608-.37z"/>
				</svg>
			</a>
			<div class="bshape_1"><img src="assets/img/bg/bshape1.svg" alt="shape"></div>
			<div class="bshape_2"><img src="assets/img/bg/bshape2.svg" alt="shape"></div>
			<div class="bshape_3"><img src="assets/img/bg/bshape3.svg" alt="shape"></div>
		</section>
		<!-- END Home Banner -->

		<!-- Fixed Left Social Bar (Desktop & Tablet) -->
		<div class="social_link fixed-social-dock no-print" aria-label="Quick Contact Links">
			<ul>
				<li><a href="https://www.linkedin.com/in/surya-kant-tiwari-a42b17239" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn"><i class='fab fa-linkedin-in'></i></a></li>
				<li><a href="mailto:suryatiwary55@gmail.com" aria-label="Mail" title="Email Surya"><i class='fas fa-envelope'></i></a></li>
				<li><a href="tel:+917634960383" aria-label="Call" title="Call +91 76349 60383"><i class='fas fa-phone'></i></a></li>
				<li><a href="https://wa.me/917634960383?text=Hi%20Surya%2C%20I%20visited%20your%20portfolio%20and%20would%20like%20to%20connect." target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp"><i class='fab fa-whatsapp'></i></a></li>
			</ul>
		</div>

		<!-- START Counter -->
		<section class="counter section-padding">
			<div class="container">
				<div class="row g-4">
					<div class="col-xl-3 col-sm-6 col-12">
						<div class="single-counter">
							<div class="counter-top">
								<div class="counter-num"><h4>15</h4><span>+</span></div>
								<span class="counter-icon"><i class="fas fa-coins"></i></span>
							</div>
							<p>Lakhs Monthly Ad Spend (₹15–20L)</p>
						</div>
					</div><!-- END Col -->

					<div class="col-xl-3 col-sm-6 col-12">
						<div class="single-counter">
							<div class="counter-top">
								<div class="counter-num"><h4>8X</h4><span>+</span></div>
								<span class="counter-icon"><i class="fas fa-chart-line"></i></span>
							</div>
							<p>Peak E-Commerce ROAS (8X–10X)</p>
						</div>
					</div><!-- END Col -->

					<div class="col-xl-3 col-sm-6 col-12">
						<div class="single-counter">
							<div class="counter-top">
								<div class="counter-num"><h4>6</h4><span>+</span></div>
								<span class="counter-icon"><i class="fas fa-layer-group"></i></span>
							</div>
							<p>Industries &amp; 7–10 Client Accounts</p>
						</div>
					</div><!-- END Col -->

					<div class="col-xl-3 col-sm-6 col-12">
						<div class="single-counter">
							<div class="counter-top">
								<div class="counter-num"><h4>5</h4><span>+</span></div>
								<span class="counter-icon"><i class="fas fa-globe"></i></span>
							</div>
							<p>Years Global Experience (IN · UK · US)</p>
						</div>
					</div><!-- END Col -->
				</div>
			</div>
		</section>
		<!-- END Counter -->

		<!-- START About Me (Photo-Free Editorial Two-Card Layout) -->
		<section id="about" class="about-me pb130">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="section-title text-center">
							<span>About Me</span>
							<h2>Results-Driven Digital Marketing Manager <br>
							Across India, the UK &amp; the USA</h2>
						</div>
					</div><!-- End Col -->
				</div>

				<div class="row g-4 align-items-stretch">
					<div class="col-lg-7 col-12">
						<div class="about-bio-card">
							<div class="about-bio-top">
								<span class="about-kicker">Performance Marketing Lead · 5+ Years</span>
								<div class="about-regions">
									<span>India</span>
									<span>UK</span>
									<span>USA</span>
								</div>
							</div>

							<p class="about-lead">
								Hello! I’m Surya Kant Tiwari — Performance Marketing, PPC &amp; SEO Manager managing up to ₹15–20 lakh in monthly ad spend across 7–10 client accounts.
							</p>
							<p class="about-body">
								I drive high-intent lead generation and e-commerce growth (delivering 8X–10X ROAS) through Google Ads, Meta Ads, Technical SEO, GA4, Google Tag Manager, Meta Pixel, and Microsoft Clarity — applying AI-driven marketing, Smart Bidding, and Performance Max to maximize ROI.
							</p>

							<div class="about-highlights">
								<div class="about-hl-item">
									<strong>7–10 Accounts</strong>
									<span>Active Client Portfolio</span>
								</div>
								<div class="about-hl-item">
									<strong>8X–10X ROAS</strong>
									<span>E-Commerce Scaling</span>
								</div>
								<div class="about-hl-item">
									<strong>GA4 + GTM</strong>
									<span>Precision Attribution</span>
								</div>
							</div>

							<div class="about-cta-row">
								<a href="#contactModalOverlay" class="about-btn-primary open-contact-modal">
									<span>Let’s Talk</span>
									<span aria-hidden="true">&#8599;</span>
								</a>
								<a href="#cvModalOverlay" class="about-btn-outline open-cv-modal">
									<i class="fas fa-file-alt"></i>
									<span>Explore CV</span>
								</a>
							</div>
						</div>
					</div><!-- End Col -->

					<div class="col-lg-5 col-12">
						<div class="about-strengths-card skill-area">
							<span class="strengths-eyebrow">Core Capabilities</span>
							<h4 class="subtitle">Core Strengths</h4>

							<div class="single_skill">
								<h5>Google Ads &amp; PPC Strategy</h5>
								<span class="spercent">95%</span>
								<div class="skillbar"><span class="filled" data-percent="95"></span></div>
							</div>

							<div class="single_skill">
								<h5>Meta Ads &amp; Paid Social</h5>
								<span class="spercent">92%</span>
								<div class="skillbar"><span class="filled" data-percent="92"></span></div>
							</div>

							<div class="single_skill">
								<h5>GA4, GTM &amp; Conversion Tracking</h5>
								<span class="spercent">94%</span>
								<div class="skillbar"><span class="filled" data-percent="94"></span></div>
							</div>

							<div class="single_skill">
								<h5>Technical &amp; On-Page SEO</h5>
								<span class="spercent">90%</span>
								<div class="skillbar"><span class="filled" data-percent="90"></span></div>
							</div>

							<div class="strengths-tags">
								<span>Performance Max</span>
								<span>Smart Bidding</span>
								<span>Meta Advantage+</span>
								<span>Search Term Mining</span>
							</div>
						</div>
					</div><!-- End Col -->
				</div>
			</div>
		</section>
		<!-- END About Me -->

		<!-- START Professional Experience (Dedicated Section with Dates, Roles & Descriptions) -->
		<section id="experience" class="experience-section section-padding">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="section-title text-center">
							<span>Career Journey</span>
							<h2>Professional Experience &amp; <br>
							Agency Leadership</h2>
						</div>
					</div>

					<div class="col-lg-6 col-12">
						<div class="exp-card">
							<div class="exp-top">
								<span class="exnumber">01</span>
								<span class="exp-date-badge">Jun 2026 – Dec 2026</span>
							</div>
							<h3>PPC Manager</h3>
							<span class="exp-company">AdsRole · Digital Marketing / IT Agency</span>
							<p class="exp-desc">
								Led end-to-end Google Ads and Meta Ads strategy across India, UK, and USA accounts, managing 7–10 client portfolios with ₹15–20 lakh monthly paid media budgets.
							</p>
							<ul class="exp-bullets">
								<li>Built full-funnel Search, PMax, and Meta structures optimizing bidding, remarketing, and budget allocation for leads &amp; e-commerce.</li>
								<li>Ran search term mining &amp; Quality Score tuning while tracking CPC, CTR, CPL, CPA, and ROAS.</li>
								<li>Configured &amp; troubleshot GA4, Google Tag Manager, Meta Pixel, and mentored team members via campaign reviews.</li>
							</ul>
						</div>
					</div><!-- End Col -->

					<div class="col-lg-6 col-12">
						<div class="exp-card">
							<div class="exp-top">
								<span class="exnumber">02</span>
								<span class="exp-date-badge">Jun 2024 – Jun 2026</span>
							</div>
							<h3>Performance Marketer | Sr SEO Specialist</h3>
							<span class="exp-company">Multivision Wizards · Digital Marketing Agency</span>
							<p class="exp-desc">
								Owned Google Ads, Meta Ads, and Technical SEO execution for multiple client accounts focused on lead generation, conversions, and organic growth.
							</p>
							<ul class="exp-bullets">
								<li>Optimized keyword targeting, bidding, and audience segments through continuous performance analysis.</li>
								<li>Led technical &amp; on-page SEO audits, content optimization, indexing fixes, and website security improvements.</li>
								<li>Reviewed campaign execution and provided optimization guidance to cross-functional team members.</li>
							</ul>
						</div>
					</div><!-- End Col -->

					<div class="col-lg-6 col-12">
						<div class="exp-card">
							<div class="exp-top">
								<span class="exnumber">03</span>
								<span class="exp-date-badge">Jan 2022 – Feb 2024</span>
							</div>
							<h3>PPC &amp; SEO Executive</h3>
							<span class="exp-company">Acme Infolabs · Digital Marketing Agency</span>
							<p class="exp-desc">
								Managed day-to-day Google Ads, Meta Ads, and organic search optimization across diverse agency client accounts to drive qualified leads.
							</p>
							<ul class="exp-bullets">
								<li>Executed keyword research, audience targeting, and regular bid adjustments for lead-generation campaigns.</li>
								<li>Implemented on-page and technical SEO fixes from website audits to lift search rankings and visibility.</li>
							</ul>
						</div>
					</div><!-- End Col -->

					<div class="col-lg-6 col-12">
						<div class="exp-card">
							<div class="exp-top">
								<span class="exnumber">04</span>
								<span class="exp-date-badge">Nov 2021 – Jan 2022</span>
							</div>
							<h3>Digital Marketing Intern</h3>
							<span class="exp-company">Henry Harvin · EdTech</span>
							<p class="exp-desc">
								Supported foundational SEO, content optimization, and social media marketing initiatives to grow organic reach and learner engagement.
							</p>
							<ul class="exp-bullets">
								<li>Assisted with keyword research, on-page content improvements, and social media campaign support.</li>
								<li>Contributed to website visibility and digital engagement initiatives across EdTech programs.</li>
							</ul>
						</div>
					</div><!-- End Col -->
				</div>
			</div>
		</section>
		<!-- END Professional Experience -->

		<!-- START Education & Certification (Separate Section) -->
		<section id="education" class="section-padding">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="section-title text-center">
							<span>Academic &amp; Training</span>
							<h2>Education &amp; Professional <br>
							Certifications</h2>
						</div>
					</div>

					<div class="col-md-6 col-12">
						<div class="edu-card">
							<span class="exnumber">01</span>
							<div>
								<span class="edu-tag">Degree · Education</span>
								<h4>Bachelor of Computer Applications (BCA)</h4>
								<span class="edu-inst">Swami Vivekanand Subharti University</span>
								<p>
									Strong technical foundation in computer applications, web architecture, and analytical problem-solving supporting technical SEO, GTM tagging, and site security audits.
								</p>
							</div>
						</div>
					</div><!-- End Col -->

					<div class="col-md-6 col-12">
						<div class="edu-card">
							<span class="exnumber">02</span>
							<div>
								<span class="edu-tag">Certification · Performance</span>
								<h4>Digital Marketing &amp; Performance Marketing</h4>
								<span class="edu-inst">CodeSquadz</span>
								<p>
									Specialized certification covering Paid Media (Google Ads &amp; Meta Ads), Technical &amp; On-Page SEO, Google Analytics 4 (GA4), Conversion Tracking, and ROI optimization.
								</p>
							</div>
						</div>
					</div><!-- End Col -->
				</div>
			</div>
		</section>
		<!-- END Education & Certification -->

		<!-- START Core Skills & Industry Matrix -->
		<section id="skills" class="skills-matrix-section section-padding">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="section-title text-center">
							<span>Full Skill Stack</span>
							<h2>Tools, Platforms &amp; <br>
							Industry Expertise</h2>
						</div>
					</div>

					<div class="col-xl-4 col-md-6 col-12">
						<div class="skill-pillar-card">
							<div class="skill-card-head">
								<div class="skill-card-title-wrap">
									<span class="skill-icon-badge"><i class="fas fa-bullseye"></i></span>
									<div>
										<h4>Paid Media</h4>
										<span class="skill-sub">Multi-channel Ad Acquisition</span>
									</div>
								</div>
								<span class="skill-num">01</span>
							</div>
							<div class="skill-tags">
								<span class="skill-tag">Google Ads</span>
								<span class="skill-tag">Meta Ads</span>
								<span class="skill-tag">LinkedIn Ads</span>
								<span class="skill-tag">TikTok Ads</span>
								<span class="skill-tag">Amazon Ads</span>
							</div>
						</div>
					</div>

					<div class="col-xl-4 col-md-6 col-12">
						<div class="skill-pillar-card">
							<div class="skill-card-head">
								<div class="skill-card-title-wrap">
									<span class="skill-icon-badge"><i class="fas fa-sliders-h"></i></span>
									<div>
										<h4>Campaigns &amp; Optimization</h4>
										<span class="skill-sub">Full-Funnel Scale &amp; ROAS</span>
									</div>
								</div>
								<span class="skill-num">02</span>
							</div>
							<div class="skill-tags">
								<span class="skill-tag">Lead Generation</span>
								<span class="skill-tag">E-commerce</span>
								<span class="skill-tag">Audience Targeting</span>
								<span class="skill-tag">Bid Strategy</span>
								<span class="skill-tag">Budget Allocation</span>
								<span class="skill-tag">Remarketing</span>
								<span class="skill-tag">A/B Testing</span>
								<span class="skill-tag">ROAS Optimization</span>
							</div>
						</div>
					</div>

					<div class="col-xl-4 col-md-6 col-12">
						<div class="skill-pillar-card">
							<div class="skill-card-head">
								<div class="skill-card-title-wrap">
									<span class="skill-icon-badge"><i class="fas fa-chart-line"></i></span>
									<div>
										<h4>Analytics &amp; Tracking</h4>
										<span class="skill-sub">Attribution &amp; Data Integrity</span>
									</div>
								</div>
								<span class="skill-num">03</span>
							</div>
							<div class="skill-tags">
								<span class="skill-tag">Google Analytics 4 (GA4)</span>
								<span class="skill-tag">Google Tag Manager (GTM)</span>
								<span class="skill-tag">Conversion Tracking</span>
								<span class="skill-tag">Meta Pixel</span>
								<span class="skill-tag">Event Setup</span>
								<span class="skill-tag">Google Search Console</span>
								<span class="skill-tag">Microsoft Clarity</span>
							</div>
						</div>
					</div>

					<div class="col-xl-4 col-md-6 col-12">
						<div class="skill-pillar-card">
							<div class="skill-card-head">
								<div class="skill-card-title-wrap">
									<span class="skill-icon-badge"><i class="fas fa-search"></i></span>
									<div>
										<h4>SEO &amp; Site Health</h4>
										<span class="skill-sub">Organic Growth &amp; Audits</span>
									</div>
								</div>
								<span class="skill-num">04</span>
							</div>
							<div class="skill-tags">
								<span class="skill-tag">Technical SEO</span>
								<span class="skill-tag">On-Page SEO</span>
								<span class="skill-tag">Local SEO</span>
								<span class="skill-tag">Keyword Research</span>
								<span class="skill-tag">Website Audits</span>
								<span class="skill-tag">Link Building</span>
								<span class="skill-tag">Indexing</span>
								<span class="skill-tag">Site Security</span>
							</div>
						</div>
					</div>

					<div class="col-xl-4 col-md-6 col-12">
						<div class="skill-pillar-card">
							<div class="skill-card-head">
								<div class="skill-card-title-wrap">
									<span class="skill-icon-badge"><i class="fas fa-bolt"></i></span>
									<div>
										<h4>AI &amp; Automation</h4>
										<span class="skill-sub">Smart Bidding &amp; AI Workflows</span>
									</div>
								</div>
								<span class="skill-num">05</span>
							</div>
							<div class="skill-tags">
								<span class="skill-tag">AI-Driven Marketing</span>
								<span class="skill-tag">Smart Bidding</span>
								<span class="skill-tag">Performance Max</span>
								<span class="skill-tag">Meta Advantage+</span>
								<span class="skill-tag">ChatGPT &amp; Claude</span>
							</div>
						</div>
					</div>

					<div class="col-xl-4 col-md-6 col-12">
						<div class="skill-pillar-card">
							<div class="skill-card-head">
								<div class="skill-card-title-wrap">
									<span class="skill-icon-badge"><i class="fas fa-users"></i></span>
									<div>
										<h4>Leadership</h4>
										<span class="skill-sub">Team Direction &amp; Strategy</span>
									</div>
								</div>
								<span class="skill-num">06</span>
							</div>
							<div class="skill-tags">
								<span class="skill-tag">Team Guidance &amp; Mentoring</span>
								<span class="skill-tag">Campaign Reviews</span>
								<span class="skill-tag">Task Prioritization</span>
								<span class="skill-tag">Training &amp; Development</span>
								<span class="skill-tag">Performance Planning</span>
							</div>
						</div>
					</div>

					<div class="col-12">
						<div class="industry-box">
							<div class="industry-header">
								<div>
									<span class="industry-eyebrow">Global Vertical Expertise</span>
									<h4>10+ Industries Served Across Domestic &amp; International Clients</h4>
									<p>Managed and optimized high-ROI performance marketing campaigns tailored to diverse customer journeys:</p>
								</div>
								<div class="industry-regions">
									<span>India</span>
									<span>UK</span>
									<span>USA</span>
								</div>
							</div>
							<div class="industry-pills">
								<div class="industry-pill"><i class="fas fa-shopping-bag"></i><span>E-commerce &amp; D2C</span></div>
								<div class="industry-pill"><i class="fas fa-graduation-cap"></i><span>Education &amp; EdTech</span></div>
								<div class="industry-pill"><i class="fas fa-building"></i><span>Real Estate</span></div>
								<div class="industry-pill"><i class="fas fa-heartbeat"></i><span>Healthcare</span></div>
								<div class="industry-pill"><i class="fas fa-briefcase"></i><span>B2B</span></div>
								<div class="industry-pill"><i class="fas fa-calendar-check"></i><span>Events &amp; Conferences</span></div>
								<div class="industry-pill"><i class="fas fa-concierge-bell"></i><span>Hospitality</span></div>
								<div class="industry-pill"><i class="fas fa-tools"></i><span>Home Services</span></div>
								<div class="industry-pill"><i class="fas fa-plane"></i><span>Travel &amp; Tourism</span></div>
								<div class="industry-pill"><i class="fas fa-coins"></i><span>Finance &amp; Consulting</span></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- END Core Skills & Industry Matrix -->

		<!-- START Services (3 Visible Equal-Height Cards at a Time, 1-by-1 Slide Across All 8) -->
		<section id="services" class="services section-padding">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="section-title text-center">
							<span>My Services</span>
							<h2>Full-Funnel Performance Marketing <br>
							&amp; Technical SEO Services</h2>
						</div>
					</div>
				</div>

				<div class="service-slider owl-carousel">
					<div class="service">
						<div class="ser-icon">
							<svg viewBox="0 0 24 24" fill="none"><path fill="#0F4C4A" d="M12 2a10 10 0 1010 10A10.011 10.011 0 0012 2zm0 18a8 8 0 118-8 8.009 8.009 0 01-8 8zm0-14a6 6 0 106 6 6.007 6.007 0 00-6-6zm0 10a4 4 0 114-4 4.004 4.004 0 01-4 4zm0-6a2 2 0 102 2 2 2 0 00-2-2z"/></svg>
						</div>
						<h3>Google Ads &amp; PPC</h3>
						<p>Search, Shopping &amp; Performance Max campaigns with search term analysis &amp; Quality Score tuning.</p>
						<a href="#contact"><span>01</span> <svg fill="none" viewBox="0 0 87 8"><path fill="#0F4C4A" d="M86.354 4.354a.5.5 0 000-.708L83.172.464a.5.5 0 10-.707.708L85.293 4l-2.829 2.828a.5.5 0 10.708.708l3.182-3.182zM0 4.5h86v-1H0v1z"/></svg></a>
					</div>

					<div class="service">
						<div class="ser-icon">
							<svg viewBox="0 0 24 24" fill="none"><path fill="#0F4C4A" d="M19.5 3.09L15 5.45V4a1 1 0 00-1.45-.89L4.72 7.5A3 3 0 003 10.2v3.6a3 3 0 001.72 2.7L7 17.64V20a2 2 0 002 2h1a2 2 0 002-2v-.56l1.55.78A1 1 0 0015 19.33V18.55l4.5 2.36A1 1 0 0021 20V4a1 1 0 00-1.5-.91zM10 20H9v-1.4l1 .5V20zm9-1.66l-4-2.1V7.76l4-2.1v12.68z"/></svg>
						</div>
						<h3>Meta Ads &amp; Paid Social</h3>
						<p>Meta Ads, Advantage+, LinkedIn &amp; TikTok Ads engineered for scalable full-funnel conversions.</p>
						<a href="#contact"><span>02</span> <svg fill="none" viewBox="0 0 87 8"><path fill="#0F4C4A" d="M86.354 4.354a.5.5 0 000-.708L83.172.464a.5.5 0 10-.707.708L85.293 4l-2.829 2.828a.5.5 0 10.708.708l3.182-3.182zM0 4.5h86v-1H0v1z"/></svg></a>
					</div>

					<div class="service">
						<div class="ser-icon">
							<svg viewBox="0 0 24 24" fill="none"><path fill="#0F4C4A" d="M18 6h-2a4 4 0 00-8 0H6a2 2 0 00-2 2v11a3 3 0 003 3h10a3 3 0 003-3V8a2 2 0 00-2-2zm-6-2a2 2 0 012 2h-4a2 2 0 012-2zm6 15a1 1 0 01-1 1H7a1 1 0 01-1-1V8h2v2a1 1 0 002 0V8h4v2a1 1 0 002 0V8h2v11z"/></svg>
						</div>
						<h3>E-Commerce ROAS</h3>
						<p>Scaling D2C &amp; Amazon Ads campaigns to 8X–10X ROAS via feed, bidding &amp; remarketing.</p>
						<a href="#contact"><span>03</span> <svg fill="none" viewBox="0 0 87 8"><path fill="#0F4C4A" d="M86.354 4.354a.5.5 0 000-.708L83.172.464a.5.5 0 10-.707.708L85.293 4l-2.829 2.828a.5.5 0 10.708.708l3.182-3.182zM0 4.5h86v-1H0v1z"/></svg></a>
					</div>

					<div class="service">
						<div class="ser-icon">
							<svg viewBox="0 0 24 24" fill="none"><path fill="#0F4C4A" d="M10.5 2a8.5 8.5 0 105.26 15.17l4.53 4.54a1 1 0 001.42-1.42l-4.54-4.53A8.5 8.5 0 0010.5 2zm0 2a6.5 6.5 0 11-6.5 6.5A6.508 6.508 0 0110.5 4zm0 3a1 1 0 00-1 1v1.5H8a1 1 0 000 2h1.5V13a1 1 0 002 0v-1.5H13a1 1 0 000-2h-1.5V8a1 1 0 00-1-1z"/></svg>
						</div>
						<h3>Technical &amp; On-Page SEO</h3>
						<p>Site audits, indexing &amp; security fixes, keyword research, local SEO &amp; link building.</p>
						<a href="#contact"><span>04</span> <svg fill="none" viewBox="0 0 87 8"><path fill="#0F4C4A" d="M86.354 4.354a.5.5 0 000-.708L83.172.464a.5.5 0 10-.707.708L85.293 4l-2.829 2.828a.5.5 0 10.708.708l3.182-3.182zM0 4.5h86v-1H0v1z"/></svg></a>
					</div>

					<div class="service">
						<div class="ser-icon">
							<svg viewBox="0 0 24 24" fill="none"><path fill="#0F4C4A" d="M4 20h16a1 1 0 000-2H5V4a1 1 0 00-2 0v15a1 1 0 001 1zm4-3a1 1 0 001-1v-4a1 1 0 00-2 0v4a1 1 0 001 1zm4 0a1 1 0 001-1V8a1 1 0 00-2 0v8a1 1 0 001 1zm4 0a1 1 0 001-1V5a1 1 0 00-2 0v11a1 1 0 001 1z"/></svg>
						</div>
						<h3>GA4 &amp; GTM Tracking</h3>
						<p>Accurate conversion setup with GA4, Tag Manager, Meta Pixel, Search Console &amp; Clarity.</p>
						<a href="#contact"><span>05</span> <svg fill="none" viewBox="0 0 87 8"><path fill="#0F4C4A" d="M86.354 4.354a.5.5 0 000-.708L83.172.464a.5.5 0 10-.707.708L85.293 4l-2.829 2.828a.5.5 0 10.708.708l3.182-3.182zM0 4.5h86v-1H0v1z"/></svg></a>
					</div>

					<div class="service">
						<div class="ser-icon">
							<svg viewBox="0 0 24 24" fill="none"><path fill="#0F4C4A" d="M21 7a1 1 0 00-1-1h-5a1 1 0 000 2h2.59l-4.3 4.29-3.29-3.3a1 1 0 00-1.42 0l-6 6a1 1 0 101.42 1.42L9.29 11.1l3.3 3.3a1 1 0 001.41 0L19 9.41V12a1 1 0 002 0V7z"/></svg>
						</div>
						<h3>Lead Generation &amp; CRO</h3>
						<p>Audience targeting, budget allocation &amp; A/B testing to lower CPL &amp; CPA consistently.</p>
						<a href="#contact"><span>06</span> <svg fill="none" viewBox="0 0 87 8"><path fill="#0F4C4A" d="M86.354 4.354a.5.5 0 000-.708L83.172.464a.5.5 0 10-.707.708L85.293 4l-2.829 2.828a.5.5 0 10.708.708l3.182-3.182zM0 4.5h86v-1H0v1z"/></svg></a>
					</div>

					<div class="service">
						<div class="ser-icon">
							<svg viewBox="0 0 24 24" fill="none"><path fill="#0F4C4A" d="M12 2l2.09 6.26L20 10l-5.91 1.74L12 18l-2.09-6.26L4 10l5.91-1.74L12 2zm7 13l.94 2.06L22 18l-2.06.94L19 21l-.94-2.06L16 18l2.06-.94L19 15zM5 15l.94 2.06L8 18l-2.06.94L5 21l-.94-2.06L2 18l2.06-.94L5 15z"/></svg>
						</div>
						<h3>AI-Driven Marketing</h3>
						<p>Smart Bidding, Performance Max, Meta Advantage+, ChatGPT &amp; Claude ROI workflows.</p>
						<a href="#contact"><span>07</span> <svg fill="none" viewBox="0 0 87 8"><path fill="#0F4C4A" d="M86.354 4.354a.5.5 0 000-.708L83.172.464a.5.5 0 10-.707.708L85.293 4l-2.829 2.828a.5.5 0 10.708.708l3.182-3.182zM0 4.5h86v-1H0v1z"/></svg></a>
					</div>

					<div class="service">
						<div class="ser-icon">
							<svg viewBox="0 0 24 24" fill="none"><path fill="#0F4C4A" d="M16 11a4 4 0 10-4-4 4 4 0 004 4zm-8 1a3 3 0 10-3-3 3 3 0 003 3zm8 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4zm-8 0c-.29 0-.62.02-.97.05C4.84 14.37 2 15.56 2 18v2h4v-2c0-1.45.73-2.67 2-3.48z"/></svg>
						</div>
						<h3>Account Leadership</h3>
						<p>Managing 7–10 accounts (₹15–20L/mo), team mentoring, campaign reviews &amp; planning.</p>
						<a href="#contact"><span>08</span> <svg fill="none" viewBox="0 0 87 8"><path fill="#0F4C4A" d="M86.354 4.354a.5.5 0 000-.708L83.172.464a.5.5 0 10-.707.708L85.293 4l-2.829 2.828a.5.5 0 10.708.708l3.182-3.182zM0 4.5h86v-1H0v1z"/></svg></a>
					</div>
				</div>
			</div>
		</section>
		<!-- END Services -->

		<!-- START Showcase Banner -->
		<div class="container">
			<div class="video-area" style="background-image: url(assets/img/video.jpg);">
				<a href="#cvModalOverlay" class="vid-btn open-cv-modal">Resume</a>
			</div>
		</div>
		<!-- END Showcase Banner -->

		<!-- START Engagement Models -->
		<section id="engagement" class="pricing-table section-padding">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="section-title text-center">
							<span>Engagement &amp; Hiring</span>
							<h2>Available For Full-Time Roles,<br>
							Agency Leadership &amp; Consulting</h2>
						</div>
					</div>
				</div>

				<div class="row g-4 align-items-stretch">
					<div class="col-xl-4 col-lg-4 col-md-6 col-12">
						<div class="pricing">
							<div class="pricing-top">
								<span class="pricing-badge">Diagnostic</span>
								<span class="pricing-icon"><i class="fas fa-clipboard-check"></i></span>
							</div>
							<h3>Campaign Audit</h3>
							<div class="price">
								<span class="price-kicker">Scope</span>
								<strong>One-Time</strong>
							</div>
							<ul>
								<li>Google &amp; Meta Ads Audit</li>
								<li>Wasted Spend Review</li>
								<li>GA4, GTM &amp; Pixel Check</li>
								<li>Technical SEO &amp; Indexing</li>
								<li>90-Day Scaling Roadmap</li>
							</ul>
							<a href="#contact" class="pricing-btn"><span>Book Audit</span><span aria-hidden="true">&#8599;</span></a>
						</div>
					</div><!-- End Col -->

					<div class="col-xl-4 col-lg-4 col-md-6 col-12">
						<div class="pricing pricing-featured">
							<div class="pricing-top">
								<span class="pricing-badge">Most Popular</span>
								<span class="pricing-icon"><i class="fas fa-rocket"></i></span>
							</div>
							<h3>Growth Retainer</h3>
							<div class="price">
								<span class="price-kicker">Scope</span>
								<strong>Monthly</strong>
							</div>
							<ul>
								<li>Google &amp; Meta Management</li>
								<li>Smart Bidding &amp; PMax</li>
								<li>A/B Testing &amp; Scaling</li>
								<li>Weekly CPA &amp; ROAS Reports</li>
								<li>Clarity &amp; Event Insights</li>
							</ul>
							<a href="#contact" class="pricing-btn"><span>Get Started</span><span aria-hidden="true">&#8599;</span></a>
						</div>
					</div><!-- End Col -->

					<div class="col-xl-4 col-lg-4 col-md-12 col-12">
						<div class="pricing">
							<div class="pricing-top">
								<span class="pricing-badge">Hiring &amp; Advisory</span>
								<span class="pricing-icon"><i class="fas fa-user-tie"></i></span>
							</div>
							<h3>Full-Time / Lead</h3>
							<div class="price">
								<span class="price-kicker">Scope</span>
								<strong>Dedicated</strong>
							</div>
							<ul>
								<li>7–10 Account Ownership</li>
								<li>Cross-Channel Paid Media</li>
								<li>Technical &amp; On-Page SEO</li>
								<li>Team Mentoring &amp; Reviews</li>
								<li>India, UK &amp; USA Strategy</li>
							</ul>
							<a href="#contactModalOverlay" class="pricing-btn open-contact-modal"><span>Let’s Talk</span><span aria-hidden="true">&#8599;</span></a>
						</div>
					</div><!-- End Col -->
				</div>
			</div>
		</section>
		<!-- END Engagement Models -->

		<!-- START Platforms Carousel -->
		<section class="clients pb130">
			<div class="container">
				<div class="client-slider owl-carousel text-center">
					<div class="client"><a href="#skills"><img src="assets/img/partners/1.png" alt="Google Ads"></a></div>
					<div class="client"><a href="#skills"><img src="assets/img/partners/2.png" alt="Meta Ads"></a></div>
					<div class="client"><a href="#skills"><img src="assets/img/partners/3.png" alt="GA4 Analytics"></a></div>
					<div class="client"><a href="#skills"><img src="assets/img/partners/4.png" alt="Google Tag Manager"></a></div>
					<div class="client"><a href="#skills"><img src="assets/img/partners/5.png" alt="LinkedIn Ads"></a></div>
					<div class="client"><a href="#skills"><img src="assets/img/partners/6.png" alt="Amazon Ads"></a></div>
				</div>
			</div>
		</section>
		<!-- END Platforms Carousel -->

		<!-- START Direct Contact Details -->
		<section id="contact-details" class="contact-details-section">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="section-title text-center">
							<span>Direct Reach</span>
							<h2>Contact Details</h2>
						</div>
					</div>
				</div>

				<div class="row g-4">
					<div class="col-xl-3 col-md-6 col-12">
						<a href="tel:+917634960383" class="contact-detail-card">
							<div class="cd-icon"><i class="fas fa-phone"></i></div>
							<h4>Phone Number</h4>
							<p class="cd-value">+91 76349 60383</p>
							<span class="cd-meta">Mon–Sat · Call / WhatsApp</span>
						</a>
					</div>

					<div class="col-xl-3 col-md-6 col-12">
						<a href="mailto:suryatiwary55@gmail.com" class="contact-detail-card">
							<div class="cd-icon"><i class="fas fa-envelope"></i></div>
							<h4>Email Address</h4>
							<p class="cd-value">suryatiwary55@gmail.com</p>
							<span class="cd-meta">Direct Inquiries &amp; Audits</span>
						</a>
					</div>

					<div class="col-xl-3 col-md-6 col-12">
						<div class="contact-detail-card">
							<div class="cd-icon"><i class="fas fa-map-marker-alt"></i></div>
							<h4>Location</h4>
							<p class="cd-value">Sector 34, Noida</p>
							<span class="cd-meta">Uttar Pradesh – 201307, India</span>
						</div>
					</div>

					<div class="col-xl-3 col-md-6 col-12">
						<a href="https://www.linkedin.com/in/surya-kant-tiwari-a42b17239" target="_blank" rel="noopener" class="contact-detail-card">
							<div class="cd-icon"><i class="fab fa-linkedin-in"></i></div>
							<h4>LinkedIn Profile</h4>
							<p class="cd-value">Surya Kant Tiwari</p>
							<span class="cd-meta">Connect on LinkedIn &#8599;</span>
						</a>
					</div>
				</div>
			</div>
		</section>
		<!-- END Direct Contact Details -->

		<!-- START Final Dark Let's Talk Section (With SMTP Form) -->
		<footer id="contact" class="lets-talk-section">
			<div class="container">
				<div class="row align-items-center gy-4 gx-lg-5">
					<div class="col-lg-6 col-12">
						<div class="lt-left">
							<span class="lt-eyebrow">LET’S TALK</span>
							<h2>
								Good marketing <br>
								starts with a <br>
								<span>good conversation.</span>
							</h2>

							<div class="lt-actions">
								<a href="mailto:suryatiwary55@gmail.com" class="lt-btn-primary">
									Email me <span aria-hidden="true">&#8599;</span>
								</a>
								<a href="https://www.linkedin.com/in/surya-kant-tiwari-a42b17239" target="_blank" rel="noopener" class="lt-btn-outline">
									Connect on LinkedIn <span aria-hidden="true">&#8599;</span>
								</a>
							</div>

							<p class="lt-desc">
								Open to conversations about performance marketing, B2B demand generation, growth
								strategy and leadership opportunities.
							</p>
						</div>
					</div>

					<div class="col-lg-6 col-12">
						<div class="lt-form-card">
							<div class="lt-card-top">
								<div>
									<span class="lt-card-eyebrow">START A CONVERSATION</span>
									<h3>Tell me about your project.</h3>
									<p class="lt-card-sub">Fill in the details and I’ll get back to you.</p>
								</div>
								<span class="lt-corner-arrow" aria-hidden="true">&#8599;</span>
							</div>

							<div id="ltFormAlert" class="lt-form-alert<?php echo $form_status ? ' is-' . $form_status : ''; ?>" <?php echo $form_status ? '' : 'style="display:none;"'; ?>>
								<?php echo $form_feedback; ?>
							</div>

							<form id="portfolioContactForm" class="ajax-smtp-form" action="index.php#contact" method="post" novalidate>
								<div class="row g-3">
									<div class="col-sm-6 col-12">
										<label class="lt-label" for="cf_name">Your Name <span>*</span></label>
										<input type="text" id="cf_name" name="name" class="lt-input" placeholder="Your full name" value="<?php echo htmlspecialchars($old_values['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
									</div>
									<div class="col-sm-6 col-12">
										<label class="lt-label" for="cf_company">Company Name <span>*</span></label>
										<input type="text" id="cf_company" name="company" class="lt-input" placeholder="Company / organisation" value="<?php echo htmlspecialchars($old_values['company'], ENT_QUOTES, 'UTF-8'); ?>" required>
									</div>
									<div class="col-sm-6 col-12">
										<label class="lt-label" for="cf_email">Email Address <span>*</span></label>
										<input type="email" id="cf_email" name="email" class="lt-input" placeholder="you@company.com" value="<?php echo htmlspecialchars($old_values['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
									</div>
									<div class="col-sm-6 col-12">
										<label class="lt-label" for="cf_phone">Phone Number <span>*</span></label>
										<input type="tel" id="cf_phone" name="phone" class="lt-input" placeholder="+91 98765 43210" value="<?php echo htmlspecialchars($old_values['phone'], ENT_QUOTES, 'UTF-8'); ?>" required>
									</div>
									<div class="col-12">
										<label class="lt-label" for="cf_message">Message / Requirement <span>*</span></label>
										<textarea id="cf_message" name="message" class="lt-input lt-textarea" rows="4" placeholder="Tell me a little about your business, goals or requirements..." required><?php echo htmlspecialchars($old_values['message'], ENT_QUOTES, 'UTF-8'); ?></textarea>
									</div>
									<div class="col-12">
										<button type="submit" name="submit" id="ltSubmitBtn" class="lt-submit-btn">
											<span class="lt-submit-label">Send Message</span>
											<span aria-hidden="true">&#8599;</span>
										</button>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>

				<div class="lt-footer-bottom">
					<p class="lt-copy">
						Copyright © 2026 Surya Kant Tiwari · Sector 34, Noida, UP 201307
					</p>
					<div class="lt-foot-links">
						<a href="#about">About</a>
						<a href="#experience">Experience</a>
						<a href="#skills">Skills</a>
						<a href="#services">Services</a>
						<a href="#cvModalOverlay" class="open-cv-modal">Explore CV</a>
					</div>
				</div>
			</div>
		</footer>
		<!-- END Final Dark Let's Talk Section -->

		<!-- Printable ATS Resume Overlay (Inside Single-Page index.php) -->
		<div id="cvModalOverlay" class="cv-modal-overlay" role="dialog" aria-modal="true" aria-label="Surya Kant Tiwari Resume">
			<div class="cv-modal-card">
				<div class="cv-modal-actions">
					<div>
						<h2>SURYA KANT TIWARI</h2>
						<p class="mb-0">
							<strong>Phone:</strong> 7634960383 &nbsp;|&nbsp;
							<strong>Email:</strong> suryatiwary55@gmail.com &nbsp;|&nbsp;
							<strong>Location:</strong> Sector 34, Noida, UP 201307
						</p>
						<p class="mb-0"><strong>LinkedIn:</strong> https://www.linkedin.com/in/surya-kant-tiwari-a42b17239</p>
					</div>
					<div class="d-flex gap-2 no-print">
						<button type="button" onclick="window.print()" class="yellow_btn yb2">Print / Save PDF</button>
						<button type="button" class="border-btn close-cv-modal">Close</button>
					</div>
				</div>

				<h4>Professional Summary</h4>
				<p>
					Results-driven Digital Marketing Manager with 5+ years of experience in Performance Marketing, PPC, and SEO across India, the UK and the USA. Manage up to ₹15–20 lakh in monthly ad spend across 7–10 client accounts, driving lead generation and e-commerce growth through Google Ads and Meta Ads. Delivered 8X–10X ROAS on e-commerce campaigns. Skilled in campaign strategy, budget allocation, bid optimization, audience targeting, A/B testing, Technical SEO, GA4, Google Tag Manager and conversion tracking. Apply AI-driven marketing, Smart Bidding and Performance Max to improve ROI.
				</p>

				<h4>Industry Experience</h4>
				<p>
					E-commerce &amp; D2C • Education &amp; EdTech • Real Estate • Healthcare • B2B • Events &amp; Conferences • Hospitality • Home Services • Travel &amp; Tourism • Finance &amp; Consulting
				</p>

				<h4>Core Skills</h4>
				<ul>
					<li><strong>Paid Media:</strong> Google Ads, Meta Ads, LinkedIn Ads, TikTok Ads, Amazon Ads.</li>
					<li><strong>Campaigns &amp; Optimization:</strong> Lead Generation, E-commerce, Audience Targeting, Bid Strategy, Budget Allocation, Remarketing, A/B Testing, ROAS Optimization.</li>
					<li><strong>Analytics &amp; Tracking:</strong> Google Analytics 4 (GA4), Google Tag Manager (GTM), Conversion Tracking, Meta Pixel, Event Setup, Google Search Console, Microsoft Clarity.</li>
					<li><strong>SEO:</strong> Technical SEO, On-Page SEO, Local SEO, Keyword Research, Website Audits, Link Building, Indexing, Site Security.</li>
					<li><strong>AI &amp; Automation:</strong> AI-Driven Marketing, Smart Bidding, Performance Max, Meta Advantage+, ChatGPT &amp; Claude.</li>
					<li><strong>Leadership:</strong> Team Guidance &amp; Mentoring, Campaign Reviews, Task Prioritization, Training &amp; Development, Performance Planning.</li>
				</ul>

				<h4>Professional Experience</h4>
				<p class="mb-1"><strong>PPC Manager | AdsRole | Digital Marketing / IT Agency</strong> (Jun 2026 – Dec 2026)</p>
				<ul>
					<li>Plan, execute, and optimize Google Ads and Meta Ads campaigns for clients in India, the UK, and the USA.</li>
					<li>Manage a portfolio of approximately 7–10 client accounts and paid media budgets of up to ₹15–20 lakh per month.</li>
					<li>Run search term analysis and Quality Score optimization to cut wasted spend and improve ad relevance.</li>
					<li>Build campaign structures and optimize audience targeting, bidding, remarketing, and budget allocation for lead-generation and e-commerce objectives.</li>
					<li>Monitor campaign performance using CPC, CTR, CPL, CPA, conversion volume, and ROAS; identify and implement optimization opportunities.</li>
					<li>Set up and troubleshoot conversion measurement using GA4, Google Tag Manager, Meta Pixel, and event tracking.</li>
					<li>Guide team members, review campaign execution, and provide strategic recommendations to support business objectives.</li>
				</ul>

				<p class="mb-1"><strong>Performance Marketer | Sr SEO Specialist | Multivision Wizards | Digital Marketing Agency</strong> (Jun 2024 – Jun 2026)</p>
				<ul>
					<li>Owned Google Ads and Meta Ads strategy for multiple clients, focused on lead generation, conversions and ROI.</li>
					<li>Optimized keyword targeting, bidding and audience segments through ongoing performance analysis.</li>
					<li>Led technical and on-page SEO, including website audits, content optimization and organic search improvements.</li>
					<li>Resolved indexing, website security and technical SEO issues to improve site health.</li>
					<li>Reviewed campaign performance and provided execution guidance and optimization inputs to team members.</li>
				</ul>

				<p class="mb-1"><strong>PPC &amp; SEO Executive | Acme Infolabs | Digital Marketing Agency</strong> (Jan 2022 – Feb 2024)</p>
				<ul>
					<li>Managed day-to-day Google Ads and Meta Ads campaigns for multiple clients.</li>
					<li>Performed keyword research, audience targeting and bid adjustments to support lead generation.</li>
					<li>Implemented on-page and technical SEO fixes based on website audits and optimized website content for organic search visibility.</li>
				</ul>

				<p class="mb-1"><strong>Digital Marketing Intern | Henry Harvin | EdTech</strong> (Nov 2021 – Jan 2022)</p>
				<ul>
					<li>Supported SEO and digital marketing activities, including keyword research, content optimization, and social media marketing.</li>
					<li>Contributed to website visibility and online engagement initiatives through ongoing digital marketing support.</li>
				</ul>

				<div class="row mt-3">
					<div class="col-md-6">
						<h4>Education</h4>
						<ul><li>Bachelor of Computer Applications (BCA) | Swami Vivekanand Subharti University</li></ul>
					</div>
					<div class="col-md-6">
						<h4>Certification</h4>
						<ul><li>Digital Marketing &amp; Performance Marketing | CodeSquadz</li></ul>
					</div>
				</div>
			</div>
		</div>

		<!-- Let's Talk Contact Popup Modal (Compact & Scroll-Free) -->
		<div id="contactModalOverlay" class="contact-modal-overlay no-print" role="dialog" aria-modal="true" aria-label="Let's Talk with Surya Kant Tiwari">
			<div class="contact-modal-card lt-form-card">
				<button type="button" class="contact-modal-close close-contact-modal" aria-label="Close popup">&times;</button>
				<div class="lt-card-top">
					<div>
						<span class="lt-card-eyebrow">LET’S TALK</span>
						<h3>Tell me about your project.</h3>
						<p class="lt-card-sub">Fill in the details and I’ll get back to you.</p>
					</div>
				</div>

				<div class="lt-form-alert" style="display:none;"></div>

				<form id="popupContactForm" class="ajax-smtp-form" action="index.php#contact" method="post" novalidate>
					<div class="row g-2">
						<div class="col-6">
							<label class="lt-label" for="mcf_name">Your Name <span>*</span></label>
							<input type="text" id="mcf_name" name="name" class="lt-input" placeholder="Your full name" required>
						</div>
						<div class="col-6">
							<label class="lt-label" for="mcf_company">Company Name <span>*</span></label>
							<input type="text" id="mcf_company" name="company" class="lt-input" placeholder="Company / organisation" required>
						</div>
						<div class="col-6">
							<label class="lt-label" for="mcf_email">Email Address <span>*</span></label>
							<input type="email" id="mcf_email" name="email" class="lt-input" placeholder="you@company.com" required>
						</div>
						<div class="col-6">
							<label class="lt-label" for="mcf_phone">Phone Number <span>*</span></label>
							<input type="tel" id="mcf_phone" name="phone" class="lt-input" placeholder="+91 98765 43210" required>
						</div>
						<div class="col-12">
							<label class="lt-label" for="mcf_message">Message <span>*</span></label>
							<textarea id="mcf_message" name="message" class="lt-input lt-textarea" rows="2" placeholder="Tell me about your goals or requirements..." required></textarea>
						</div>
						<div class="col-12">
							<button type="submit" name="submit" class="lt-submit-btn">
								<span class="lt-submit-label">Send Message</span>
								<span aria-hidden="true">&#8599;</span>
							</button>
						</div>
					</div>
				</form>
			</div>
		</div>

		<!-- Latest jQuery -->
		<script src="assets/js/jquery.min.js"></script>
		<!-- Latest compiled and minified Bootstrap -->
		<script src="assets/bootstrap/js/bootstrap.min.js"></script>
		<!-- jquery-simple-mobilemenu.min -->
		<script src="assets/js/jquery-simple-mobilemenu.js"></script>
		<!-- imagesloaded.pkgd -->
		<script src="assets/js/imagesloaded.pkgd.min.js"></script>
		<!-- masonry -->
		<script src="assets/js/masonry.pkgd.min.js"></script>
		<!-- modernizer JS -->
		<script src="assets/js/modernizr-2.8.3.min.js"></script>
		<!-- owl-carousel min js -->
		<script src="assets/owlcarousel/js/owl.carousel.min.js"></script>
		<!-- waypoints -->
		<script src="assets/js/waypoints.min.js"></script>
		<!-- counterup -->
		<script src="assets/js/jquery.counterup.min.js"></script>
		<!-- jquery appear js -->
		<script src="assets/js/jquery.appear.js"></script>
		<!-- magnific-popup js -->
		<script src="assets/js/jquery.magnific-popup.js"></script>
		<!-- YouTubePopUp js -->
		<script src="assets/js/YouTubePopUp.jquery.js"></script>
		<!-- yvpopup-active js -->
		<script src="assets/js/yvpopup-active.js"></script>
		<!-- scrolltopcontrol js -->
		<script src="assets/js/scrolltopcontrol.js"></script>
		<!-- Wow js -->
		<script src="assets/js/wow.js"></script>
		<!-- slick js -->
		<script src="assets/js/slick.js"></script>
		<!-- scripts js -->
		<script src="assets/js/scripts.js"></script>
    </body>
</html>
