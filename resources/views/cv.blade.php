<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muhammad Ayaz - Senior Full Stack Web Developer Resume</title>
    <!-- Google Fonts & Bootstrap Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #7c3aed;
            --dark: #0f172a;
            --slate-800: #1e293b;
            --slate-700: #334155;
            --slate-600: #475569;
            --slate-500: #64748b;
            --light-bg: #f8fafc;
            --border-color: #e2e8f0;
            --text-dark: #0f172a;
            --text-muted: #475569;
            --font-main: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-main);
            background-color: #f1f5f9;
            color: var(--text-dark);
            line-height: 1.5;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .cv-wrapper {
            max-width: 900px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        /* Header Styling */
        .cv-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 40px 48px;
            position: relative;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 24px;
        }

        .name-title h1 {
            font-size: 2.4rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
            color: #ffffff;
        }

        .name-title .title {
            font-size: 1.15rem;
            font-weight: 600;
            color: #60a5fa;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(180px, 1fr));
            gap: 10px 24px;
            font-size: 0.88rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #cbd5e1;
            text-decoration: none;
        }

        .contact-item i {
            color: #3b82f6;
            font-size: 1rem;
        }

        .contact-item a {
            color: #cbd5e1;
            text-decoration: none;
            transition: color 0.2s;
        }

        .contact-item a:hover {
            color: #ffffff;
        }

        /* CV Body Grid */
        .cv-body {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 800px;
        }

        /* Sidebar Styling */
        .cv-sidebar {
            background-color: #f8fafc;
            padding: 36px 30px;
            border-right: 1px solid var(--border-color);
        }

        .sidebar-section {
            margin-bottom: 32px;
        }

        .sidebar-section:last-child {
            margin-bottom: 0;
        }

        .section-title-sm {
            font-size: 0.85rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--primary-dark);
            margin-bottom: 14px;
            padding-bottom: 6px;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .skill-group {
            margin-bottom: 14px;
        }

        .skill-group-name {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--slate-700);
            margin-bottom: 6px;
        }

        .skill-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .badge-skill {
            background-color: #ffffff;
            color: var(--slate-700);
            border: 1px solid #cbd5e1;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .badge-skill.primary {
            background: rgba(37, 99, 235, 0.08);
            border-color: rgba(37, 99, 235, 0.25);
            color: var(--primary-dark);
        }

        .education-item {
            margin-bottom: 14px;
        }

        .degree {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .institution {
            font-size: 0.82rem;
            color: var(--slate-600);
            font-weight: 500;
        }

        .edu-date {
            font-size: 0.78rem;
            color: var(--slate-500);
            margin-top: 2px;
        }

        /* Main Content Styling */
        .cv-main {
            padding: 36px 40px;
        }

        .main-section {
            margin-bottom: 32px;
        }

        .main-section:last-child {
            margin-bottom: 0;
        }

        .section-title-lg {
            font-size: 1.1rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--dark);
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .summary-text {
            font-size: 0.92rem;
            color: var(--slate-600);
            line-height: 1.7;
        }

        /* Experience Timeline */
        .exp-card {
            margin-bottom: 24px;
            position: relative;
        }

        .exp-card:last-child {
            margin-bottom: 0;
        }

        .exp-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 6px;
        }

        .job-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .company-name {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--primary);
        }

        .exp-date {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--slate-500);
            background: #f1f5f9;
            padding: 3px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .exp-bullets {
            list-style: none;
            margin-top: 8px;
        }

        .exp-bullets li {
            position: relative;
            padding-left: 18px;
            font-size: 0.88rem;
            color: var(--slate-600);
            margin-bottom: 6px;
            line-height: 1.5;
        }

        .exp-bullets li::before {
            content: "•";
            position: absolute;
            left: 4px;
            top: 0;
            color: var(--primary);
            font-weight: bold;
            font-size: 1.1rem;
        }

        /* Projects Section */
        .project-item {
            background-color: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 14px;
        }

        .project-item:last-child {
            margin-bottom: 0;
        }

        .project-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }

        .project-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dark);
        }

        .project-desc {
            font-size: 0.85rem;
            color: var(--slate-600);
            margin-bottom: 10px;
        }

        .project-tech {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .tech-pill {
            font-size: 0.72rem;
            font-weight: 700;
            background: #ffffff;
            color: var(--primary-dark);
            border: 1px solid #cbd5e1;
            padding: 2px 8px;
            border-radius: 4px;
        }

        /* Print Controls Bar */
        .no-print-bar {
            max-width: 900px;
            margin: 20px auto 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-print {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            text-decoration: none;
            transition: transform 0.2s;
        }

        .btn-print:hover {
            transform: translateY(-2px);
        }

        /* Print Media Styles */
        @media print {
            body {
                background: #ffffff !important;
            }

            .no-print-bar {
                display: none !important;
            }

            .cv-wrapper {
                max-width: 100% !important;
                margin: 0 !important;
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }

            @page {
                size: A4 portrait;
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Action Bar for Web Visitors -->
    <div class="no-print-bar">
        <a href="/" class="btn-print" style="background: #334155;">
            <i class="bi bi-arrow-left"></i> Back to Portfolio
        </a>
        <button onclick="window.print()" class="btn-print">
            <i class="bi bi-printer-fill"></i> Print / Save as PDF
        </button>
    </div>



    <!-- Executive Professional Resume -->
    <div class="cv-wrapper">
        <!-- Header -->
        <header class="cv-header">
            <div class="header-content">
                <div class="name-title">
                    <h1>MUHAMMAD AYAZ</h1>
                    <div class="title">Full Stack Web Developer &amp; Software Engineer</div>
                </div>

                <div class="contact-grid">
                    <div class="contact-item">
                        <i class="bi bi-envelope-fill"></i>
                        <a href="mailto:muhammadayaz0764@gmail.com">muhammadayaz0764@gmail.com</a>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-phone-fill"></i>
                        <a href="tel:+923061975787">+92 306 1975787</a>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>Pakistan (GMT+5)</span>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-globe"></i>
                        <a href="https://github.com/malikayaz219" target="_blank">github.com/malikayaz219</a>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-linkedin"></i>
                        <a href="https://linkedin.com/in/mayaz0764" target="_blank">linkedin.com/in/mayaz0764</a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Body Grid -->
        <div class="cv-body">
            <!-- Sidebar -->
            <aside class="cv-sidebar">
                <!-- Core Competencies -->
                <div class="sidebar-section">
                    <div class="section-title-sm">
                        <i class="bi bi-code-slash"></i> Backend Skills
                    </div>
                    <div class="skill-tags">
                        <span class="badge-skill primary">PHP 8.x</span>
                        <span class="badge-skill primary">Laravel 12</span>
                        <span class="badge-skill primary">REST APIs</span>
                        <span class="badge-skill">MySQL</span>
                        <span class="badge-skill">PostgreSQL</span>
                        <span class="badge-skill">Redis Caching</span>
                        <span class="badge-skill">Service Layer</span>
                        <span class="badge-skill">OOP &amp; SOLID</span>
                    </div>
                </div>

                <!-- Frontend Skills -->
                <div class="sidebar-section">
                    <div class="section-title-sm">
                        <i class="bi bi-layers-fill"></i> Frontend Stack
                    </div>
                    <div class="skill-tags">
                        <span class="badge-skill primary">Vue 3</span>
                        <span class="badge-skill primary">Inertia.js</span>
                        <span class="badge-skill">JavaScript ES6+</span>
                        <span class="badge-skill">Tailwind CSS v4</span>
                        <span class="badge-skill">Bootstrap 5</span>
                        <span class="badge-skill">HTML5 &amp; SASS</span>
                        <span class="badge-skill">Responsive Design</span>
                    </div>
                </div>

                <!-- Tools & Architecture -->
                <div class="sidebar-section">
                    <div class="section-title-sm">
                        <i class="bi bi-gear-fill"></i> Tools &amp; Workflow
                    </div>
                    <div class="skill-tags">
                        <span class="badge-skill">Git &amp; GitHub</span>
                        <span class="badge-skill">Vite / Webpack</span>
                        <span class="badge-skill">Composer &amp; NPM</span>
                        <span class="badge-skill">Linux Admin</span>
                        <span class="badge-skill">Nginx Hosting</span>
                        <span class="badge-skill">Agile / Scrum</span>
                    </div>
                </div>

                <!-- Education -->
                <div class="sidebar-section">
                    <div class="section-title-sm">
                        <i class="bi bi-mortarboard-fill"></i> Education
                    </div>
                    <div class="education-item">
                        <div class="degree">BS Computer Science</div>
                        <div class="institution">University of Computer Science</div>
                        <div class="edu-date">2020 — 2024 &bull; First Division</div>
                    </div>
                </div>

                <!-- Languages -->
                <div class="sidebar-section">
                    <div class="section-title-sm">
                        <i class="bi bi-translate"></i> Languages
                    </div>
                    <div class="skill-tags">
                        <span class="badge-skill">English (Professional)</span>
                        <span class="badge-skill">Urdu (Native)</span>
                    </div>
                </div>
            </aside>

            <!-- Main Column -->
            <main class="cv-main">
                <!-- Executive Summary -->
                <section class="main-section">
                    <div class="section-title-lg">
                        <i class="bi bi-person-fill text-primary"></i> Professional Profile
                    </div>
                    <p class="summary-text">
                        Dynamic, results-driven **Full Stack Developer** with extensive experience engineering scalable web applications, RESTful microservices, and modern single-page interfaces. Specialized in the **PHP/Laravel** framework, **Vue.js / Inertia.js**, and custom database systems. Passionate about writing clean, maintainable code adhering to SOLID principles, Service-Repository architecture, and modern security standards.
                    </p>
                </section>

                <!-- Professional Experience -->
                <section class="main-section">
                    <div class="section-title-lg">
                        <i class="bi bi-briefcase-fill text-primary"></i> Work Experience
                    </div>

                    <!-- Job 1 -->
                    <div class="exp-card">
                        <div class="exp-header">
                            <div>
                                <div class="job-title">Senior Full Stack Developer</div>
                                <div class="company-name">Software Tech Solutions</div>
                            </div>
                            <span class="exp-date">2024 — Present</span>
                        </div>
                        <ul class="exp-bullets">
                            <li>Architected and deployed high-performance Laravel 12 &amp; Vue 3 web applications, improving client application speed by 40%.</li>
                            <li>Engineered secure REST APIs serving 50k+ daily transactions with sub-120ms latency.</li>
                            <li>Designed modular database structures, implementing query optimizations and Redis caching layer.</li>
                            <li>Led sprint planning, enforced code quality standards, and mentored junior developers.</li>
                        </ul>
                    </div>

                    <!-- Job 2 -->
                    <div class="exp-card">
                        <div class="exp-header">
                            <div>
                                <div class="job-title">Full Stack Web Developer</div>
                                <div class="company-name">Digital Innovations Agency</div>
                            </div>
                            <span class="exp-date">2022 — 2024</span>
                        </div>
                        <ul class="exp-bullets">
                            <li>Developed over 15 custom enterprise management portals, SaaS platforms, and e-commerce web applications.</li>
                            <li>Integrated third-party APIs including Stripe, PayPal payment gateways, and automated email services.</li>
                            <li>Crafted accessible, pixel-perfect user interfaces using Bootstrap 5, SCSS, and Vue.js components.</li>
                        </ul>
                    </div>
                </section>

                <!-- Key Featured Projects -->
                <section class="main-section">
                    <div class="section-title-lg">
                        <i class="bi bi-folder-check text-primary"></i> Featured Projects
                    </div>

                    <div class="project-item">
                        <div class="project-header">
                            <div class="project-name">Multi-Tenant SaaS Management Platform</div>
                        </div>
                        <p class="project-desc">
                            Engineered an enterprise SaaS platform featuring subscription billing, multi-role RBAC permissions, real-time analytics, and automated reporting.
                        </p>
                        <div class="project-tech">
                            <span class="tech-pill">Laravel 12</span>
                            <span class="tech-pill">Vue 3</span>
                            <span class="tech-pill">Inertia.js</span>
                            <span class="tech-pill">MySQL</span>
                            <span class="tech-pill">Stripe</span>
                        </div>
                    </div>

                    <div class="project-item">
                        <div class="project-header">
                            <div class="project-name">E-Commerce &amp; Inventory Management Engine</div>
                        </div>
                        <p class="project-desc">
                            Built a fast e-commerce platform with real-time stock sync, advanced search filtering, order tracking, and an interactive admin CMS dashboard.
                        </p>
                        <div class="project-tech">
                            <span class="tech-pill">PHP 8.3</span>
                            <span class="tech-pill">Laravel</span>
                            <span class="tech-pill">Vue.js</span>
                            <span class="tech-pill">Tailwind CSS</span>
                            <span class="tech-pill">REST API</span>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

</body>
</html>
