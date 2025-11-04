<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZyloxToday - Professional Interior Design Solutions</title>
    <meta name="description" content="ZyloxToday offers comprehensive interior design services for residential and commercial spaces. Transform your environment with our expert design team and innovative solutions.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .zx7nav-container {
            background: #2c3e50;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .zx7nav-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .zx7logo-text {
            color: #ecf0f1;
            font-size: 1.8rem;
            font-weight: bold;
        }

        .zx7nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .zx7nav-link {
            color: #ecf0f1;
            text-decoration: none;
            transition: color 0.3s;
        }

        .zx7nav-link:hover {
            color: #3498db;
        }

        .zx7hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 120px 0 80px;
            text-align: center;
        }

        .zx7hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .zx7hero-title {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .zx7hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .zx7btn-primary {
            background: #e74c3c;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }

        .zx7btn-primary:hover {
            background: #c0392b;
        }

        .zx7section-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .zx7about-block {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .zx7about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .zx7about-text h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: #2c3e50;
        }

        .zx7about-text p {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            color: #555;
        }

        .zx7about-image {
            text-align: center;
        }

        .zx7about-image img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .zx7services-container {
            padding: 80px 0;
            background: white;
        }

        .zx7services-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .zx7services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .zx7service-card {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s;
        }

        .zx7service-card:hover {
            transform: translateY(-5px);
        }

        .zx7service-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .zx7service-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .zx7history-section {
            padding: 80px 0;
            background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .zx7history-timeline {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .zx7timeline-item {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }

        .zx7timeline-year {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .zx7portfolio-area {
            padding: 80px 0;
            background: #ecf0f1;
        }

        .zx7portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .zx7portfolio-item {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .zx7portfolio-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .zx7portfolio-content {
            padding: 1.5rem;
        }

        .zx7reviews-section {
            padding: 80px 0;
            background: #34495e;
            color: white;
        }

        .zx7reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .zx7review-card {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
            backdrop-filter: blur(5px);
        }

        .zx7review-stars {
            color: #f39c12;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .zx7review-text {
            font-style: italic;
            margin-bottom: 1rem;
        }

        .zx7review-author {
            font-weight: bold;
            color: #3498db;
        }

        .zx7contact-section {
            padding: 80px 0;
            background: #2c3e50;
            color: white;
        }

        .zx7contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            margin-top: 3rem;
        }

        .zx7contact-info h3 {
            margin-bottom: 1rem;
            color: #3498db;
        }

        .zx7contact-item {
            margin-bottom: 1rem;
        }

        .zx7phone-link {
            color: #3498db;
            text-decoration: none;
        }

        .zx7footer-area {
            background: #1a252f;
            color: #bdc3c7;
            padding: 2rem 0;
            text-align: center;
        }

        .zx7footer-links {
            margin-bottom: 1rem;
        }

        .zx7footer-link {
            color: #3498db;
            text-decoration: none;
            margin: 0 1rem;
            cursor: pointer;
        }

        .zx7modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .zx7modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            color: #333;
        }

        .zx7modal-close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 2rem;
            cursor: pointer;
            color: #e74c3c;
        }

        .zx7specialties-block {
            padding: 80px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .zx7specialties-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .zx7specialty-card {
            background: rgba(255,255,255,0.15);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        @media (max-width: 768px) {
            .zx7nav-menu {
                display: none;
            }
            
            .zx7hero-title {
                font-size: 2rem;
            }
            
            .zx7about-grid,
            .zx7contact-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }
    </style>
</head>
<body>
    <nav class="zx7nav-container">
        <div class="zx7nav-wrapper">
            <div class="zx7logo-text">ZyloxToday</div>
            <ul class="zx7nav-menu">
                <li><a href="#zx7about" class="zx7nav-link">About</a></li>
                <li><a href="#zx7services" class="zx7nav-link">Services</a></li>
                <li><a href="#zx7history" class="zx7nav-link">History</a></li>
                <li><a href="#zx7portfolio" class="zx7nav-link">Portfolio</a></li>
                <li><a href="#zx7specialties" class="zx7nav-link">Specialties</a></li>
                <li><a href="#zx7reviews" class="zx7nav-link">Reviews</a></li>
                <li><a href="#zx7contact" class="zx7nav-link">Contact</a></li>
            </ul>
        </div>
    </nav>

    <section class="zx7hero-section">
        <div class="zx7hero-content">
            <h1 class="zx7hero-title">Transform Your Space</h1>
            <p class="zx7hero-subtitle">Professional interior design solutions that bring your vision to life with creativity and functionality</p>
            <a href="#zx7contact" class="zx7btn-primary">Get Started Today</a>
        </div>
    </section>

    <section id="zx7about" class="zx7about-block">
        <div class="zx7section-wrapper">
            <div class="zx7about-grid">
                <div class="zx7about-text">
                    <h2>About ZyloxToday</h2>
                    <p>We are a dedicated team of interior design professionals committed to creating beautiful, functional spaces that reflect your unique style and needs. Our approach combines innovative design concepts with practical solutions.</p>
                    <p>With years of experience in residential and commercial design, we understand that every space tells a story. Our mission is to help you tell yours through thoughtful design choices and expert craftsmanship.</p>
                    <p>From concept to completion, we work closely with our clients to ensure every detail meets their expectations and enhances their daily experience.</p>
                </div>
                <div class="zx7about-image">
                    <img src="https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg" alt="Interior Design Team">
                </div>
            </div>
        </div>
    </section>

    <section id="zx7services" class="zx7services-container">
        <div class="zx7section-wrapper">
            <h2 class="zx7services-title">Our Services</h2>
            <div class="zx7services-grid">
                <div class="zx7service-card">
                    <div class="zx7service-icon">🏠</div>
                    <h3>Residential Design</h3>
                    <p>Complete home makeovers, room redesigns, and space optimization for comfortable living environments.</p>
                </div>
                <div class="zx7service-card">
                    <div class="zx7service-icon">🏢</div>
                    <h3>Commercial Spaces</h3>
                    <p>Office design, retail spaces, and hospitality interiors that enhance productivity and customer experience.</p>
                </div>
                <div class="zx7service-card">
                    <div class="zx7service-icon">🎨</div>
                    <h3>Color Consultation</h3>
                    <p>Expert color selection and coordination to create harmonious and appealing visual environments.</p>
                </div>
                <div class="zx7service-card">
                    <div class="zx7service-icon">🪑</div>
                    <h3>Furniture Selection</h3>
                    <p>Curated furniture recommendations that balance style, comfort, and functionality for your space.</p>
                </div>
                <div class="zx7service-card">
                    <div class="zx7service-icon">💡</div>
                    <h3>Lighting Design</h3>
                    <p>Strategic lighting solutions that enhance ambiance and functionality throughout your space.</p>
                </div>
                <div class="zx7service-card">
                    <div class="zx7service-icon">📐</div>
                    <h3>Space Planning</h3>
                    <p>Optimal layout design and space utilization to maximize both form and function.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="zx7history" class="zx7history-section">
        <div class="zx7section-wrapper">
            <h2 class="zx7services-title">Our Journey</h2>
            <div class="zx7history-timeline">
                <div class="zx7timeline-item">
                    <div class="zx7timeline-year">2018</div>
                    <p>Founded ZyloxToday with a vision to make quality interior design accessible to everyone. Started with residential projects in the local community.</p>
                </div>
                <div class="zx7timeline-item">
                    <div class="zx7timeline-year">2019</div>
                    <p>Expanded our team and began offering commercial design services. Completed our first major office renovation project.</p>
                </div>
                <div class="zx7timeline-item">
                    <div class="zx7timeline-year">2020</div>
                    <p>Adapted to new challenges by offering virtual consultations and 3D design services. Helped clients create better home workspaces.</p>
                </div>
                <div class="zx7timeline-item">
                    <div class="zx7timeline-year">2021</div>
                    <p>Launched our sustainable design initiative, focusing on eco-friendly materials and energy-efficient solutions.</p>
                </div>
                <div class="zx7timeline-item">
                    <div class="zx7timeline-year">2022</div>
                    <p>Reached 500+ completed projects and established partnerships with leading furniture and material suppliers.</p>
                </div>
                <div class="zx7timeline-item">
                    <div class="zx7timeline-year">2023</div>
                    <p>Introduced smart home integration services and expanded into multi-state operations with a growing client base.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="zx7portfolio" class="zx7portfolio-area">
        <div class="zx7section-wrapper">
            <h2 class="zx7services-title">Recent Projects</h2>
            <div class="zx7portfolio-grid">
                <div class="zx7portfolio-item">
                    <img src="https://images.pexels.com/photos/1571468/pexels-photo-1571468.jpeg" alt="Modern Living Room">
                    <div class="zx7portfolio-content">
                        <h3>Contemporary Living Space</h3>
                        <p>A complete transformation of a family living room featuring modern furniture, strategic lighting, and a cohesive color palette.</p>
                    </div>
                </div>
                <div class="zx7portfolio-item">
                    <img src="https://images.pexels.com/photos/1571453/pexels-photo-1571453.jpeg" alt="Office Design">
                    <div class="zx7portfolio-content">
                        <h3>Corporate Office Redesign</h3>
                        <p>Professional workspace optimization focusing on productivity, collaboration areas, and employee comfort.</p>
                    </div>
                </div>
                <div class="zx7portfolio-item">
                    <img src="https://images.pexels.com/photos/1571467/pexels-photo-1571467.jpeg" alt="Kitchen Design">
                    <div class="zx7portfolio-content">
                        <h3>Kitchen Renovation</h3>
                        <p>Complete kitchen makeover with improved functionality, storage solutions, and contemporary aesthetic appeal.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="zx7specialties" class="zx7specialties-block">
        <div class="zx7section-wrapper">
            <h2 class="zx7services-title">Our Specialties</h2>
            <div class="zx7specialties-cards">
                <div class="zx7specialty-card">
                    <h3>Sustainable Design</h3>
                    <p>Environmentally conscious design choices using recycled materials, energy-efficient solutions, and sustainable practices that benefit both you and the planet.</p>
                </div>
                <div class="zx7specialty-card">
                    <h3>Small Space Solutions</h3>
                    <p>Maximizing functionality in compact areas through clever storage solutions, multi-purpose furniture, and strategic design elements.</p>
                </div>
                <div class="zx7specialty-card">
                    <h3>Smart Home Integration</h3>
                    <p>Incorporating modern technology seamlessly into your design, from automated lighting to smart storage solutions and connected home systems.</p>
                </div>
                <div class="zx7specialty-card">
                    <h3>Accessibility Design</h3>
                    <p>Creating beautiful spaces that are accessible to everyone, incorporating universal design principles without compromising on style.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="zx7reviews" class="zx7reviews-section">
        <div class="zx7section-wrapper">
            <h2 class="zx7services-title">Client Reviews</h2>
            <div class="zx7reviews-grid">
                <div class="zx7review-card">
                    <div class="zx7review-stars">★★★★★</div>
                    <p class="zx7review-text">"ZyloxToday completely transformed our living space. The team was professional, creative, and really listened to our needs. We couldn't be happier with the results!"</p>
                    <p class="zx7review-author">- Sarah Mitchell</p>
                </div>
                <div class="zx7review-card">
                    <div class="zx7review-stars">★★★★★</div>
                    <p class="zx7review-text">"Outstanding work on our office renovation. The new design has improved our team's productivity and created a much more welcoming environment for clients."</p>
                    <p class="zx7review-author">- David Chen</p>
                </div>
                <div class="zx7review-card">
                    <div class="zx7review-stars">★★★★★</div>
                    <p class="zx7review-text">"From concept to completion, the entire process was smooth and professional. They stayed within budget and delivered exactly what we envisioned."</p>
                    <p class="zx7review-author">- Maria Rodriguez</p>
                </div>
                <div class="zx7review-card">
                    <div class="zx7review-stars">★★★★★</div>
                    <p class="zx7review-text">"The attention to detail and creative solutions for our small apartment were incredible. They made our space feel twice as large and so much more functional."</p>
                    <p class="zx7review-author">- James Wilson</p>
                </div>
                <div class="zx7review-card">
                    <div class="zx7review-stars">★★★★★</div>
                    <p class="zx7review-text">"Excellent communication throughout the project. The team was always available to answer questions and made sure we were happy with every decision."</p>
                    <p class="zx7review-author">- Lisa Thompson</p>
                </div>
                <div class="zx7review-card">
                    <div class="zx7review-stars">★★★★★</div>
                    <p class="zx7review-text">"The sustainable design approach was exactly what we were looking for. Beautiful results with environmentally responsible choices."</p>
                    <p class="zx7review-author">- Robert Anderson</p>
                </div>
            </div>
        </div>
    </section>

    <section id="zx7contact" class="zx7contact-section">
        <div class="zx7section-wrapper">
            <h2 class="zx7services-title">Contact Us</h2>
            <div class="zx7contact-grid">
                <div class="zx7contact-info">
                    <h3>Get In Touch</h3>
                    <div class="zx7contact-item">
                        <strong>Phone:</strong> <a href="tel:+15551234567" class="zx7phone-link">+1 (555) 123-4567</a>
                    </div>
                    <div class="zx7contact-item">
                        <strong>Email:</strong> info@zyloxtoday.com
                    </div>
                    <div class="zx7contact-item">
                        <strong>Address:</strong> 123 Design Avenue, Creative District, NY 10001
                    </div>
                    <div class="zx7contact-item">
                        <strong>Business Hours:</strong><br>
                        Monday - Friday: 9:00 AM - 6:00 PM<br>
                        Saturday: 10:00 AM - 4:00 PM<br>
                        Sunday: By appointment only
                    </div>
                </div>
                <div class="zx7contact-form">
                    <h3>Schedule a Consultation</h3>
                    <p>Ready to transform your space? Contact us today to schedule a consultation and discuss your interior design needs. We'll work with you to create a space that perfectly reflects your style and enhances your daily life.</p>
                    <p>Our team is experienced in handling projects of all sizes, from single room makeovers to complete home and office renovations. We pride ourselves on delivering exceptional results on time and within budget.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="zx7footer-area">
        <div class="zx7section-wrapper">
            <div class="zx7footer-links">
                <a href="#" class="zx7footer-link" onclick="openModal('privacy')">Privacy Policy</a>
                <a href="#" class="zx7footer-link" onclick="openModal('terms')">Terms of Service</a>
            </div>
            <p>© 2023 ZyloxToday. All rights reserved.</p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacyModal" class="zx7modal-overlay">
        <div class="zx7modal-content">
            <span class="zx7modal-close" onclick="closeModal('privacy')">×</span>
            <h2>Privacy Policy</h2>
            <p><strong>Last updated: December 2023</strong></p>
            
            <h3>Information We Collect</h3>
            <p>We collect information you provide directly to us, such as when you contact us for consultations, request quotes, or communicate with our team.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to provide, maintain, and improve our services, communicate with you, and fulfill your requests for interior design services.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
            
            <h3>Contact Information</h3>
            <p>If you have questions about this Privacy Policy, please contact us at info@zyloxtoday.com or call +1 (555) 123-4567.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="termsModal" class="zx7modal-overlay">
        <div class="zx7modal-content">
            <span class="zx7modal-close" onclick="closeModal('terms')">×</span>
            <h2>Terms of Service</h2>
            <p><strong>Last updated: December 2023</strong></p>
            
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using ZyloxToday's services, you accept and agree to be bound by the terms and provision of this agreement.</p>
            
            <h3>Services</h3>
            <p>ZyloxToday provides interior design consultation, space planning, and related design services. All services are subject to availability and our professional standards.</p>
            
            <h3>Client Responsibilities</h3>
            <p>Clients are responsible for providing accurate information, timely feedback, and access to spaces as needed for project completion.</p>
            
            <h3>Payment Terms</h3>
            <p>Payment terms will be specified in individual project agreements. All fees are due as specified in the signed contract.</p>
            
            <h3>Intellectual Property</h3>
            <p>All design concepts, plans, and materials created by ZyloxToday remain our intellectual property until full payment is received.</p>
            
            <h3>Limitation of Liability</h3>
            <p>ZyloxToday's liability is limited to the amount paid for services. We are not responsible for indirect or consequential damages.</p>
            
            <h3>Contact</h3>
            <p>For questions regarding these terms, contact us at info@zyloxtoday.com or +1 (555) 123-4567.</p>
        </div>
    </div>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Modal functions
        function openModal(type) {
            const modal = document.getElementById(type + 'Modal');
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(type) {
            const modal = document.getElementById(type + 'Modal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target.classList.contains('zx7modal-overlay')) {
                e.target.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modals = document.querySelectorAll('.zx7modal-overlay');
                modals.forEach(modal => {
                    modal.style.display = 'none';
                });
                document.body.style.overflow = 'auto';
            }
        });
    </script>
</body>
</html>
