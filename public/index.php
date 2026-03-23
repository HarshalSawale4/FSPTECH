<php?
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FSPTech · modern IT consulting</title>
    <!-- Font & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: "Inter", sans-serif;
            background-color: #fbfdff;
            color: #1b2635;
            line-height: 1.5;
            scroll-behavior: smooth;
        }
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }
        /* modern nav */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 0;
            border-bottom: 1px solid #e9edf4;
            background-color: #ffffffcc;
            backdrop-filter: blur(6px);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .logo {
            font-weight: 700;
            font-size: 1.8rem;
            letter-spacing: -0.02em;
            color: #0a2942;
        }
        .logo span {
            color: #2b6ef0;
        }
        .nav-links {
            display: flex;
            gap: 40px;
            font-weight: 500;
        }
        .nav-links a {
            text-decoration: none;
            color: #1f2a41;
            transition: 0.2s;
            font-size: 1rem;
        }
        .nav-links a:hover {
            color: #2b6ef0;
        }
        .lang-time {
            display: flex;
            align-items: center;
            gap: 24px;
            color: #2c3e5c;
            font-weight: 500;
            font-size: 0.95rem;
        }
        .lang-time i {
            margin-right: 6px;
            color: #2b6ef0;
        }
        .btn-outline {
            border: 1.5px solid #2b6ef0;
            background: transparent;
            padding: 8px 20px;
            border-radius: 40px;
            font-weight: 600;
            color: #2b6ef0;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-outline:hover {
            background: #2b6ef0;
            color: white;
        }
        /* hero */
        .hero {
            padding: 70px 0 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .hero-content {
            flex: 1 1 500px;
        }
        .hero-badge {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #2b6ef0;
            font-weight: 600;
            margin-bottom: 16px;
            background: #eaf1fe;
            display: inline-block;
            padding: 6px 18px;
            border-radius: 40px;
        }
        .hero-content h1 {
            font-size: 3.4rem;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: #0a1b30;
            margin: 20px 0 24px;
        }
        .hero-content p {
            font-size: 1.3rem;
            color: #3f4e6b;
            max-width: 550px;
            margin-bottom: 40px;
        }
        .btn-primary {
            background: #0a1b30;
            color: white;
            border: none;
            padding: 14px 42px;
            border-radius: 60px;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 12px 22px -8px rgba(10,27,48,0.2);
            cursor: pointer;
            transition: 0.2s;
            display: inline-block;
            text-decoration: none;
        }
        .btn-primary:hover {
            background: #2b6ef0;
            transform: translateY(-3px);
        }
        .hero-stats {
            display: flex;
            gap: 48px;
            margin-top: 50px;
        }
        .stat-item h3 {
            font-size: 1.9rem;
            font-weight: 700;
            color: #0a1b30;
        }
        .stat-item p {
            font-size: 0.95rem;
            color: #596f8f;
            margin: 0;
        }
        .hero-visual {
            flex: 1 1 320px;
            background: radial-gradient(circle at 70% 30%, #e2ecfe, #ffffff);
            height: 340px;
            border-radius: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1d3a73;
            font-size: 1.2rem;
            font-weight: 300;
            box-shadow: 0 40px 50px -20px rgba(0,50,90,0.25);
            border: 1px solid #ffffff70;
        }
        /* section headings */
        .section-head {
            text-align: center;
            margin-bottom: 48px;
        }
        .section-head h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #0f2940;
        }
        .section-head p {
            font-size: 1.2rem;
            color: #557194;
            max-width: 700px;
            margin: 12px auto 0;
        }
        /* cards */
        .service-grid, .how-grid, .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 32px;
            margin: 40px 0;
        }
        .service-card {
            background: white;
            border-radius: 28px;
            padding: 32px 28px;
            box-shadow: 0 15px 30px -10px rgba(0,20,50,0.1);
            transition: 0.2s ease;
            border: 1px solid #f0f4fb;
        }
        .service-card:hover {
            transform: scale(1.02);
            box-shadow: 0 25px 35px -10px #0a29421a;
            border-color: #c8dcff;
        }
        .service-card i {
            font-size: 2.4rem;
            color: #2b6ef0;
            margin-bottom: 28px;
        }
        .service-card h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 12px;
        }
        .service-card p {
            color: #3f5375;
        }

        /* blog card with image */
        .blog-card {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 15px 30px -10px rgba(0,20,50,0.1);
            transition: 0.25s ease;
            border: 1px solid #f0f4fb;
            display: flex;
            flex-direction: column;
        }
        .blog-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 40px -10px #2b6ef080;
            border-color: #c8dcff;
        }
        .blog-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #d6e4ff;
            display: block;
        }
        .blog-content {
            padding: 24px 24px 28px;
        }
        .blog-content h3 {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 12px;
            color: #0f2940;
        }
        .blog-content p {
            color: #3f5375;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }
        .blog-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #6a7f9f;
            font-size: 0.85rem;
        }
        .blog-meta i {
            color: #2b6ef0;
            margin-right: 4px;
        }
        .read-link {
            font-weight: 600;
            color: #2b6ef0;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .read-link:hover {
            text-decoration: underline;
        }

        .text-block {
            background: #f4f8ff;
            border-radius: 40px;
            padding: 64px;
            margin: 40px 0;
            text-align: center;
        }
        .text-block p {
            max-width: 760px;
            margin: 24px auto 0;
            font-size: 1.2rem;
            color: #1d3557;
        }
        .about-stats {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            background: white;
            border-radius: 70px;
            padding: 50px 30px;
            box-shadow: 0 4px 30px #e8edf9;
            margin: 50px 0;
        }
        .stat-center {
            text-align: center;
        }
        .stat-center .number {
            font-size: 3.2rem;
            font-weight: 800;
            color: #0a1b30;
            line-height: 1.2;
        }
        .stat-center .label {
            color: #3b5780;
            font-weight: 500;
        }
        .pill-transparency {
            background: #eef4fe;
            padding: 12px 28px;
            border-radius: 100px;
            display: inline-block;
            font-weight: 600;
            color: #1e3f74;
            margin-top: 20px;
            font-size: 1rem;
        }
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin: 60px 0;
        }
        .testimonial-card {
            background: white;
            border-radius: 32px;
            padding: 32px;
            box-shadow: 0 20px 30px -10px #cfdff0;
            border: 1px solid #dfecfe;
        }
        .testimonial-card i.fa-quote-left {
            color: #2b6ef0;
            font-size: 1.5rem;
            opacity: 0.6;
            margin-bottom: 16px;
        }
        .testimonial-card p {
            font-size: 1rem;
            color: #1d2f4a;
            margin: 16px 0 20px;
        }
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .author-avatar {
            width: 48px;
            height: 48px;
            background: #d6e4ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #1a3f77;
        }
        .author-info h4 {
            font-weight: 700;
        }
        .author-info span {
            color: #5c739b;
            font-size: 0.85rem;
        }
        .badge-66 {
            background: #e7edfb;
            border-radius: 40px;
            padding: 4px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #2b6ef0;
            display: inline-block;
            margin-top: 8px;
        }
        .blog-cta {
            background: #0d2742;
            color: white;
            border-radius: 48px;
            padding: 60px 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            margin: 50px 0 30px;
        }
        .blog-cta h3 {
            font-size: 2.2rem;
            font-weight: 600;
            max-width: 500px;
        }
        .blog-cta p {
            opacity: 0.8;
        }
        .btn-light {
            background: white;
            color: #0a1b30;
            border: none;
            padding: 14px 38px;
            border-radius: 60px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            background: white;
            border-radius: 48px;
            padding: 48px;
            box-shadow: 0 25px 45px -18px #b0c9f0;
            margin: 50px 0;
        }
        .contact-info h3 {
            font-size: 1.9rem;
            margin-bottom: 16px;
        }
        .contact-info .item {
            display: flex;
            gap: 14px;
            margin: 28px 0;
            align-items: center;
        }
        .item i {
            width: 32px;
            color: #2b6ef0;
            font-size: 1.3rem;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 16px 20px;
            border: 1px solid #ced9f0;
            border-radius: 34px;
            font-family: inherit;
            font-size: 1rem;
            background: #f8fbff;
        }
        .form-group textarea {
            border-radius: 28px;
            resize: vertical;
        }
        .submit-btn {
            background: #0a1b30;
            color: white;
            padding: 16px 30px;
            border: none;
            border-radius: 40px;
            font-weight: 600;
            width: 100%;
            font-size: 1.1rem;
            cursor: pointer;
        }
        footer {
            background: #0d1d32;
            color: #cfdff5;
            border-radius: 48px 48px 0 0;
            padding: 60px 40px 30px;
            margin-top: 80px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 40px;
        }
        .footer-col h5 {
            color: white;
            margin-bottom: 24px;
            font-weight: 600;
            font-size: 1.2rem;
        }
        .footer-col ul {
            list-style: none;
        }
        .footer-col ul li {
            margin: 14px 0;
        }
        .footer-col ul li a {
            color: #a6c1ee;
            text-decoration: none;
        }
        .footer-col ul li a:hover {
            color: white;
        }
        .footer-copyright {
            border-top: 1px solid #25456b;
            margin-top: 40px;
            padding-top: 30px;
            text-align: center;
            color: #93adcf;
            font-size: 0.9rem;
        }
        hr {
            opacity: 0.3;
        }
        .mobile-time {
            display: flex;
            gap: 4px;
            align-items: center;
        }
        @media (max-width: 800px) {
            .navbar { flex-wrap: wrap; gap: 15px; }
            .nav-links { order: 3; width: 100%; justify-content: center; gap: 20px; }
            .hero-content h1 { font-size: 2.5rem; }
            .contact-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- header -->
        <nav class="navbar">
            <div class="logo">FSP<span>Tech</span></div>
            <div class="nav-links">
                <a href="#">Home</a>
                <a href="#">Services</a>
                <a href="#">About us</a>
                <a href="#blog-section">Blogs</a>
                <a href="#">Career</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="lang-time">
                <span><i class="fa-solid fa-globe"></i> ENG</span>
                <span class="mobile-time"><i class="fa-regular fa-clock"></i> 09:44 PM</span>
                <span class="btn-outline"><i class="fa-regular fa-calendar-check"></i> Schedule</span>
            </div>
        </nav>

        <!-- hero -->
        <section class="hero">
            <div class="hero-content">
                <span class="hero-badge">FSPTECH CONSULTING</span>
                <h1>Empowering IT through <br>Automation & Expertise</h1>
                <p>Beyond Solutions. We Deliver Results.</p>
                <a href="#" class="btn-primary"><i class="fa-regular fa-calendar" style="margin-right: 8px;"></i> Schedule a call now</a>
                <div class="hero-stats">
                    <div class="stat-item"><h3>5+</h3><p>Years of experience</p></div>
                    <div class="stat-item"><h3>100%</h3><p>Client satisfaction</p></div>
                    <div class="stat-item"><h3>100+</h3><p>Assignments</p></div>
                </div>
            </div>
            <div class="hero-visual">
                <i class="fa-solid fa-chart-line" style="font-size: 4rem; opacity: 0.5;"></i>
                <span style="margin-left: 12px;">automate · innovate</span>
            </div>
        </section>

        <!-- OUR SERVICES -->
        <section style="margin: 60px 0;">
            <div class="section-head">
                <h2>Our Services</h2>
                <p>Achieve More. We'll Handle the IT. Elevate your business with tailored services to meet every need</p>
            </div>
            <div class="service-grid">
                <div class="service-card"><i class="fa-solid fa-microchip"></i><h3>IoT Solutions</h3><p>From data to insights to action. We deliver the power of IoT.</p></div>
                <div class="service-card"><i class="fa-solid fa-diagram-project"></i><h3>Enterprise Service Management</h3><p>Optimize workflows for better efficiency & happier customers.</p></div>
                <div class="service-card"><i class="fa-solid fa-database"></i><h3>ETL Consulting</h3><p>Data silos to clarity: ETL experts help select tools, optimize processes.</p></div>
                <div class="service-card"><i class="fa-solid fa-people-group"></i><h3>IT Recruitment & Staffing</h3><p>Connecting Leaders & Talent. Build your dream workforce.</p></div>
            </div>
        </section>

        <!-- WHAT WE DO -->
        <div class="text-block">
            <h2 style="font-size: 2.2rem;">What We Do</h2>
            <p>Committed to empowering your business through advanced technology. We are deeply committed to supporting and enabling your business, exemplifying a steadfast promise ingrained in fostering your success.</p>
        </div>

        <!-- ABOUT US (stats + transparency) -->
        <section>
            <div class="section-head">
                <h2>About Us</h2>
                <p>Empower your goals with our services</p>
            </div>
            <div class="about-stats">
                <div class="stat-center"><span class="number">5+</span> <div class="label">Years of Experience</div></div>
                <div class="stat-center"><span class="number">100%</span> <div class="label">Client satisfaction</div></div>
                <div class="stat-center"><span class="number">100+</span> <div class="label">Completed assignments</div></div>
            </div>
            <div class="pill-transparency"><i class="fa-regular fa-eye" style="margin-right: 8px;"></i> Transparency, every step of the way</div>
        </section>

        <!-- HOW WE DO -->
        <section style="margin: 80px 0;">
            <div class="section-head">
                <h2>How We Do</h2>
                <p>Our proven approach: invest time in your project before commencement</p>
            </div>
            <div class="how-grid">
                <div class="service-card"><i class="fa-regular fa-handshake"></i><h3>Transparency</h3><p>Every step of the way, from kickoff to delivery.</p></div>
                <div class="service-card"><i class="fa-solid fa-rotate"></i><h3>Agile / Kanban</h3><p>Adopt industry popular management styles for fast delivery.</p></div>
                <div class="service-card"><i class="fa-regular fa-circle-check"></i><h3>Dedicated support</h3><p>Exclusive and dedicated support for every client.</p></div>
            </div>
        </section>

 <!-- TESTIMONIALS SECTION - Dynamic -->
<section id="testimonials">
    <div class="section-head">
        <h2>Testimonials</h2>
        <p>This is what our clients feel about us</p>
    </div>
    <div id="testimonialsContainer" class="testimonial-grid">
        <!-- Loading placeholder -->
        <div style="text-align: center; grid-column: 1/-1;">Loading testimonials...</div>
    </div>
</section>

<!-- BLOG SECTION - Dynamic from database -->
<section id="blog-section" style="margin: 70px 0;">
    <div class="section-head">
        <h2>Our Blogs</h2>
        <p>Insights Unleashed: Exploring the Depths of Knowledge in Every Post!</p>
    </div>
    <div id="blogsContainer" class="blog-grid">
        <!-- Blogs will be inserted here -->
        <div style="text-align: center; grid-column: 1/-1;">Loading latest insights...</div>
    </div>
    <div style="text-align: center; margin-top: 20px;">
        <a href="#" class="btn-outline" style="padding: 12px 42px;">View all articles <i class="fa-solid fa-arrow-right"></i></a>
    </div>

<!-- Blog call to action (optional) -->
<div class="blog-cta">
    <div><h3>Insights Unleashed</h3><p style="max-width: 400px;">Exploring the depths of knowledge in every post! Diverse topics, community & engagement.</p></div>
    <a href="#" class="btn-light"><i class="fa-regular fa-newspaper"></i> Read our blogs</a>
</div>

<!-- CONTACT US -->
<section id="contact">
    <div class="section-head">
        <h2>Contact Us</h2>
        <p>Get in touch with us — Let's Connect and Explore Possibilities Together</p>
    </div>
    <div class="contact-grid">
        <div class="contact-info">
            <h3>Let's talk</h3>
            <div class="item"><i class="fa-regular fa-user"></i> Full Name · you</div>
            <div class="item"><i class="fa-regular fa-envelope"></i> info@fsptech.ae</div>
            <div class="item"><i class="fa-regular fa-phone"></i> +971 56 159 8229</div>
            <div class="item"><i class="fa-regular fa-location-dot"></i> Premises No.44086 – 001, IFZA Business Park, DDP, Dubai Silicon Oasis, Dubai, UAE</div>
        </div>
        <div>
            <form id="contactForm">
                <div class="form-group"><input type="text" name="name" placeholder="Full Name" required></div>
                <div class="form-group"><input type="email" name="email" placeholder="Email" required></div>
                <div class="form-group"><input type="tel" name="phone" placeholder="Phone"></div>
                <div class="form-group"><textarea name="message" rows="3" placeholder="Message" required></textarea></div>
                <button type="submit" class="submit-btn">Submit <i class="fa-regular fa-paper-plane"></i></button>
            </form>
            <div id="formMessage" style="margin-top: 16px;"></div>
        </div>
    </div>
</section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-grid container">
            <div class="footer-col">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="#">About us</a></li>
                    <li><a href="#">Career</a></li>
                    <li><a href="#">Blogs</a></li>
                    <li><a href="#">Enterprise Service Management</a></li>
                    <li><a href="#">ETL Consulting</a></li>
                    <li><a href="#">IoT Solutions</a></li>
                    <li><a href="#">IT Recruitment and Staffing</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>Legal</h5>
                <ul>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Contact us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>Contact Us</h5>
                <p><i class="fa-regular fa-building"></i> Premises No.44086 – 001, IFZA Business Park, DDP, Dubai Silicon Oasis, Dubai, United Arab Emirates</p>
                <p><i class="fa-regular fa-envelope"></i> info@fsptech.ae</p>
                <p><i class="fa-regular fa-phone"></i> +971 56 159 8229</p>
            </div>
        </div>
        <div class="footer-copyright container">
            Copyrights © 2024 All Rights Reserved — FSPTech
        </div>
    </footer>

    <!-- small extra: transparency note -->
    <div style="text-align: center; margin: 20px; color: #647b9f;">
        <span class="pill-transparency" style="background: #e4edfe;">Transparency, every step of the way</span>
    </div>
</body>
<script>

function loadTestimonials() {
    const container = document.getElementById('testimonialsContainer');
    if (!container) return;

    fetch('api/get_testimonials.php')
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = '<div style="text-align: center; grid-column: 1/-1;">⚠️ Failed to load testimonials.</div>';
                return;
            }
            if (!data.length) {
                container.innerHTML = '<div style="text-align: center; grid-column: 1/-1;">No testimonials yet. Check back soon!</div>';
                return;
            }

            let html = '';
            data.forEach(t => {
                html += `
                    <div class="testimonial-card">
                        <i class="fa-solid fa-quote-left"></i>
                        <p>${escapeHtml(t.text)}</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">${escapeHtml(t.avatar)}</div>
                            <div class="author-info">
                                <h4>${escapeHtml(t.name)}</h4>
                                <span>${escapeHtml(t.role)}</span>
                            </div>
                        </div>
                        <div class="badge-66"><i class="fa-regular fa-thumbs-up"></i> 66</div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            container.innerHTML = '<div style="text-align: center; grid-column: 1/-1;">⚠️ Unable to load testimonials.</div>';
        });
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

// Load testimonials when page loads
document.addEventListener('DOMContentLoaded', loadTestimonials);

        // Load services
        fetch('api/get_services.php')
            .then(res => res.json())
            .then(data => {
                let html = '';
                data.forEach(service => {
                    html += `<div class="service-card">
                                <i class="fas ${service.icon_class}"></i>
                                <h3>${service.title}</h3>
                                <p>${service.description}</p>
                            </div>`;
                });
                document.getElementById('services-container').innerHTML = html;
            });

// Function to load and display blogs
function loadBlogs() {
    const container = document.getElementById('blogsContainer');
    if (!container) {
        console.error('Container #blogsContainer not found');
        return;
    }

    // Show loading state
    container.innerHTML = '<div style="text-align: center; grid-column: 1/-1;">Loading latest insights...</div>';

    fetch('api/get_blogs.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('HTTP error ' + response.status);
            }
            return response.json();
        })
        .then(blogs => {
            if (blogs.error) {
                container.innerHTML = `<div style="text-align: center; grid-column: 1/-1;">⚠️ Error: ${blogs.error}</div>`;
                return;
            }
            if (!blogs.length) {
                container.innerHTML = '<div style="text-align: center; grid-column: 1/-1;">No blog posts yet. Check back soon!</div>';
                return;
            }

            // Build HTML for each blog
            let html = '';
            blogs.forEach(blog => {
                html += `
                    <div class="blog-card">
                        <img class="blog-image" src="${escapeHtml(blog.image_url)}" alt="${escapeHtml(blog.title)}" loading="lazy">
                        <div class="blog-content">
                            <h3>${escapeHtml(blog.title)}</h3>
                            <p>${escapeHtml(blog.description.substring(0, 120))}${blog.description.length > 120 ? '...' : ''}</p>
                            <div class="blog-meta">
                                <span><i class="fa-regular fa-calendar"></i> ${escapeHtml(blog.date)}</span>
                                <a href="#" class="read-link" data-id="${blog.id}">Read <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            console.error('Fetch error:', error);
            container.innerHTML = '<div style="text-align: center; grid-column: 1/-1;">⚠️ Unable to load blogs. Please try again later.</div>';
        });
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

// Load blogs when page finishes loading
document.addEventListener('DOMContentLoaded', loadBlogs);
            

        // Load testimonials
        fetch('api/get_testimonials.php')
            .then(res => res.json())
            .then(data => {
                let html = '';
                data.forEach(t => {
                    html += `<div class="testimonial-card">
                                <i class="fa-solid fa-quote-left"></i>
                                <p>${t.text}</p>
                                <div class="testimonial-author">
                                    <div class="author-avatar">${t.avatar}</div>
                                    <div class="author-info">
                                        <h4>${t.name}</h4>
                                        <span>${t.role}</span>
                                    </div>
                                </div>
                            </div>`;
                });
                document.getElementById('testimonials-container').innerHTML = html;
            });

        // Contact form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('api/submit_contact.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('formMessage').innerHTML = `<div class="alert">${data.message}</div>`;
                if (data.success) this.reset();
            });
        });
 
</script>
</html>

