@php
    $navLinks = ['About', 'Experience', 'Skills', 'Services', 'Projects', 'Contact'];
    $techStack = ['Laravel', 'Livewire', 'PHP', 'Tailwind CSS', 'JavaScript', 'MySQL', 'GitHub', 'Figma'];
    $skillLabels = [
        'Laravel' => 'Backend Framework',
        'Livewire' => 'Full-Stack Framework',
        'PHP' => 'Programming Language',
        'Tailwind CSS' => 'Frontend Styling',
        'JavaScript' => 'Frontend Language',
        'MySQL' => 'Database System',
        'GitHub' => 'Version Control',
        'Figma' => 'UI/UX Design Tool',
    ];
    $techIcons = [
        'HTML' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/html5/html5-original.svg',
        'CSS' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/css3/css3-original.svg',
        'Laravel' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg',
        'Livewire' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/livewire/livewire-original.svg',
        'PHP' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg',
        'Tailwind CSS' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tailwindcss/tailwindcss-original.svg',
        'JavaScript' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/javascript/javascript-original.svg',
        'MySQL' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg',
        'SQL' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/azuresqldatabase/azuresqldatabase-original.svg',
        'GitHub' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/github/github-original.svg',
        'VS Code' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/vscode/vscode-original.svg',
        'Figma' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/figma/figma-original.svg',
        'React' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/react/react-original.svg',
        'TypeScript' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/typescript/typescript-original.svg',
        'APIs' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/fastapi/fastapi-original.svg',
    ];
    $skillCategories = [
        ['title' => 'Frontend', 'skills' => ['HTML', 'CSS', 'JavaScript', 'Tailwind CSS']],
        ['title' => 'Backend', 'skills' => ['PHP', 'Laravel', 'Livewire']],
        ['title' => 'Database', 'skills' => ['MySQL', 'SQL']],
        ['title' => 'Tools & Design', 'skills' => ['GitHub', 'VS Code', 'Figma']],
        ['title' => 'Currently Learning', 'skills' => ['React', 'TypeScript', 'APIs']],
    ];
    $stats = [
        ['value' => '10+', 'label' => 'Projects Completed'],
        ['value' => '3+', 'label' => 'Business Systems'],
        ['value' => '1', 'label' => 'Startup Founded'],
        ['value' => '2026', 'label' => 'Active Developer'],
    ];
    $services = [
        ['title' => 'Web Development', 'icon' => 'code', 'copy' => 'Modern, fast, responsive websites and full-stack Laravel applications.'],
        ['title' => 'UI/UX Design', 'icon' => 'design', 'copy' => 'Clean, premium interfaces designed for clarity, trust, and conversion.'],
        ['title' => 'Business Systems', 'icon' => 'system', 'copy' => 'Custom dashboards, portals, automations, and workflow tools.'],
        ['title' => 'Digital Solutions', 'icon' => 'solution', 'copy' => 'End-to-end digital products for brands, founders, and growing businesses.'],
    ];
    $projects = [
        [
            'title' => 'HHMA Sri Lanka Website',
            'status' => 'Completed',
            'type' => 'Non-profit / Organization Website',
            'tech' => ['Laravel', 'Livewire', 'Tailwind CSS'],
            'description' => 'A completed responsive website project focused on clean layout, smooth user experience, and organized content sections.',
            'overview' => 'A completed responsive organization website built to present HHMA Sri Lanka with clear content structure, clean sections, and a smooth browsing experience across devices.',
            'features' => ['Responsive page layout', 'Organized content sections', 'Clean navigation flow', 'Modern UI sections ready for future updates'],
            'role' => 'Designed and developed the website structure, frontend layout, and Laravel/Livewire implementation.',
            'process' => 'Planned the content structure, built reusable sections, refined responsiveness, and polished the user experience for desktop and mobile visitors.',
            'improvements' => ['Add real project screenshots', 'Add content management features', 'Improve analytics and SEO tracking'],
            'detailsUrl' => route('projects.hhma-sri-lanka-website'),
            'githubUrl' => null,
            'demoUrl' => null,
        ],
        [
            'title' => 'JR Marketing POS System',
            'status' => 'In Progress',
            'type' => 'Business Management / POS System',
            'tech' => ['Laravel', 'Livewire', 'MySQL'],
            'description' => 'A business management and POS system currently in development for handling products, sales, stock, invoices, and daily operations.',
            'overview' => 'A business management and POS system being developed to support product handling, stock control, invoices, sales tracking, and daily business operations.',
            'features' => ['Product and stock management', 'Sales and invoice handling', 'Daily operation tracking', 'Admin-focused business workflow'],
            'role' => 'Building the full-stack Laravel and Livewire system, including database structure, business workflows, and dashboard interfaces.',
            'process' => 'Started with core business requirements, planned database entities, built the main operation modules, and continue improving the POS workflow iteratively.',
            'improvements' => ['Add advanced reporting', 'Add role-based permissions', 'Add printable invoices and analytics dashboard'],
            'detailsUrl' => route('projects.jr-marketing-pos-system'),
            'githubUrl' => null,
            'demoUrl' => null,
        ],
        [
            'title' => 'Food Delivery Platform',
            'status' => 'Concept',
            'type' => 'Web Application',
            'tech' => ['Laravel', 'Tailwind CSS', 'MySQL'],
            'description' => 'A modern food delivery web application concept with user ordering flow, admin management, and responsive UI.',
            'overview' => 'A modern food delivery web application concept focused on a clear customer ordering journey, responsive screens, and admin-side management.',
            'features' => ['Customer ordering flow', 'Responsive food listing pages', 'Admin management concept', 'Database-ready ordering structure'],
            'role' => 'Created the application concept, UI structure, and Laravel-ready flow for customers and administrators.',
            'process' => 'Mapped the ordering journey, planned the admin workflow, designed responsive pages, and prepared the project for future feature expansion.',
            'improvements' => ['Add payment integration', 'Add restaurant dashboard', 'Add order tracking and notifications'],
            'detailsUrl' => route('projects.food-delivery-platform'),
            'githubUrl' => null,
            'demoUrl' => null,
        ],
        [
            'title' => 'Velvet Vogue E-Commerce',
            'status' => 'Academic Project',
            'type' => 'E-Commerce Website',
            'tech' => ['HTML', 'CSS', 'JavaScript'],
            'description' => 'A clothing store e-commerce website with product listing, cart flow, and user-friendly layout.',
            'overview' => 'An academic e-commerce website for a clothing store, focused on product browsing, cart flow, and a user-friendly shopping layout.',
            'features' => ['Product listing layout', 'Cart flow concept', 'Responsive frontend pages', 'Clean shopping interface'],
            'role' => 'Built the frontend structure, user interface, and JavaScript interactions for the academic project.',
            'process' => 'Created the page structure, styled the shopping interface, added JavaScript interactions, and refined the layout for usability.',
            'improvements' => ['Connect to backend checkout', 'Add product filters', 'Add authentication and order history'],
            'detailsUrl' => null,
            'githubUrl' => null,
            'demoUrl' => null,
        ],
    ];
    $experience = [
        ['year' => '2024', 'title' => 'Started HND in Software Engineering', 'description' => 'Built strong foundations in programming, databases, and modern web technologies.'],
        ['year' => '2025', 'title' => 'Founded CodeZorex', 'description' => 'Started delivering software solutions, UI/UX experiences, and business systems.'],
        ['year' => '2025', 'title' => 'Started Real-World Client Projects', 'description' => 'Worked on practical software projects focused on solving business challenges.'],
        ['year' => '2026', 'title' => 'Full-Stack Development Focus', 'description' => 'Specializing in Laravel, Livewire, UI/UX, and scalable business applications.'],
    ];
    $achievements = [
        ['icon' => '🏆', 'title' => 'Founder of CodeZorex', 'description' => 'Built and managing a growing software and digital solutions brand focused on web applications and UI/UX experiences.'],
        ['icon' => '💻', 'title' => '10+ Projects Built', 'description' => 'Worked on academic, personal, and real-world software projects using modern technologies.'],
        ['icon' => '🎓', 'title' => 'HND in Software Engineering', 'description' => 'Completed coursework and practical projects focused on software engineering and full-stack development.'],
        ['icon' => '🚀', 'title' => 'Full-Stack Development Focus', 'description' => 'Specializing in Laravel, Livewire, modern UI/UX, and scalable business applications.'],
    ];
    $contacts = [
        ['label' => 'Email', 'value' => 'ayshanmusfik@gmail.com', 'url' => 'mailto:ayshanmusfik@gmail.com'],
        ['label' => 'LinkedIn', 'value' => 'linkedin.com/in/ayshan-musfik-876b78296', 'url' => 'https://linkedin.com/in/ayshan-musfik-876b78296'],
        ['label' => 'GitHub', 'value' => 'github.com/AyshanMusfik', 'url' => 'https://github.com/AyshanMusfik'],
        ['label' => 'WhatsApp', 'value' => '+94 75 999 2494', 'url' => 'https://wa.me/94759992494'],
    ];
    $contactIcons = [
        'Email' => '<path d="M4 6.5h16v11H4z"/><path d="m4 7 8 6 8-6"/>',
        'LinkedIn' => '<rect x="3" y="8.5" width="4" height="12"/><circle cx="5" cy="4.5" r="2"/><path d="M11 8.5h3.8v1.8c.7-1.1 1.9-2.1 4-2.1 3 0 5.2 2 5.2 6.2v6.1h-4v-5.7c0-1.7-.7-2.8-2.1-2.8-1.2 0-1.9.8-2.2 1.6-.1.3-.1.7-.1 1.1v5.8H11z"/>',
        'GitHub' => '<path d="M15 22v-3.5a3.5 3.5 0 0 0-1-2.5c3.3-.4 6.8-1.6 6.8-7.1a5.5 5.5 0 0 0-1.5-3.8 5.1 5.1 0 0 0-.1-3.7s-1.2-.4-3.9 1.5a13.4 13.4 0 0 0-7.1 0C5.5.5 4.3.9 4.3.9a5.1 5.1 0 0 0-.1 3.7 5.5 5.5 0 0 0-1.5 3.8c0 5.5 3.4 6.7 6.7 7.1a3.5 3.5 0 0 0-1 2.5V22"/><path d="M8 19c-2.5.8-3.5-1-4-2"/>',
        'WhatsApp' => '<path d="M3 21l1.4-5A8.8 8.8 0 1 1 8 19.5z"/><path d="M9.2 7.8c.2-.4.4-.4.7-.4h.6c.2 0 .4.1.5.4l.8 1.9c.1.3.1.5-.1.7l-.6.7c-.2.2-.2.4 0 .7.5.8 1.2 1.5 2.1 2 .3.2.5.2.7-.1l.7-.8c.2-.2.4-.3.7-.2l1.8.8c.3.1.5.3.5.6 0 .8-.6 1.7-1.4 2-1 .4-2.5.1-4.4-1-1.8-1-3.1-2.4-3.8-3.8-.8-1.6-.9-2.9-.4-3.8z"/>',
    ];
@endphp

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">
        <meta name="theme-color" content="#020617">
        <title>Ayshan Musfik | Founder @ CodeZorex | Full-Stack Developer</title>
        <meta name="description" content="Software Engineering Student, Founder of CodeZorex, and Full-Stack Developer specializing in Laravel, Livewire, UI/UX Design, Business Systems, and Modern Web Applications.">
        <meta name="keywords" content="Ayshan Musfik, CodeZorex, Full-Stack Developer, Laravel Developer, Livewire Developer, Software Engineer, UI UX Designer, Business Systems, Web Development, Sri Lanka Developer">
        <meta name="author" content="Ayshan Musfik">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ url('/') }}">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url('/') }}">
        <meta property="og:title" content="Ayshan Musfik | Founder @ CodeZorex">
        <meta property="og:description" content="Building modern websites, business systems, and digital solutions using Laravel, Livewire, and UI/UX principles.">
        <meta property="og:image" content="{{ asset('images/og-image.png') }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Ayshan Musfik, Founder @ CodeZorex and Full-Stack Developer">
        <meta property="og:site_name" content="Ayshan Musfik | CodeZorex">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Ayshan Musfik | Founder @ CodeZorex">
        <meta name="twitter:description" content="Building modern websites, business systems, and digital solutions using Laravel, Livewire, and UI/UX principles.">
        <meta name="twitter:image" content="{{ asset('images/og-image.png') }}">

        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        },
                    },
                },
            }
        </script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
        <style>
            body {
                background: #020617;
                color: #e5eefb;
            }

            .glass-panel {
                position: relative;
                overflow: hidden;
                background: linear-gradient(145deg, rgba(15, 23, 42, 0.82), rgba(8, 13, 27, 0.62));
                border: 1px solid rgba(125, 211, 252, 0.16);
                box-shadow: 0 18px 46px rgba(0, 0, 0, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.06);
                backdrop-filter: blur(10px);
                contain: paint;
            }

            .glass-panel::before {
                content: "";
                position: absolute;
                inset: 0;
                pointer-events: none;
                background: linear-gradient(115deg, rgba(255, 255, 255, 0.08), transparent 28%, transparent 72%, rgba(103, 232, 249, 0.05));
                opacity: 0.32;
            }

            .cyan-glow {
                box-shadow: 0 0 22px rgba(34, 211, 238, 0.14), 0 0 48px rgba(37, 99, 235, 0.1);
            }

            .ambient-sweep {
                animation: ambient-sweep 18s ease-in-out infinite alternate;
                animation-play-state: paused;
                transform: translate3d(0, 0, 0);
            }

            .ambient-sweep.is-running {
                animation-play-state: running;
                will-change: transform, opacity;
            }

            @keyframes ambient-sweep {
                0% {
                    opacity: 0.72;
                    transform: translate3d(-1.5%, 0, 0);
                }

                100% {
                    opacity: 1;
                    transform: translate3d(1.5%, -1%, 0);
                }
            }

            .site-loader {
                position: fixed;
                inset: 0;
                z-index: 9999;
                display: grid;
                place-items: center;
                background:
                    radial-gradient(circle at 50% 42%, rgba(34, 211, 238, 0.1), transparent 28%),
                    linear-gradient(145deg, #020617, #050b18 55%, #020617);
                opacity: 1;
                visibility: visible;
                transition: opacity 650ms ease, visibility 650ms ease;
            }

            .site-loader.is-hidden {
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
            }

            .loader-brand {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 1rem;
                padding: 2rem;
                text-align: center;
            }

            .loader-profile-wrap {
                position: relative;
                display: grid;
                width: clamp(8rem, 24vw, 10.5rem);
                height: clamp(8rem, 24vw, 10.5rem);
                place-items: center;
                overflow: hidden;
                border: 2px solid rgba(103, 232, 249, 0.55);
                border-radius: 999px;
                background: rgba(8, 13, 27, 0.9);
                box-shadow: 0 0 34px rgba(34, 211, 238, 0.28), 0 0 92px rgba(37, 99, 235, 0.2);
                animation: loader-profile-glow 2.1s ease-in-out infinite;
            }

            .loader-profile-wrap img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: 50% 28%;
            }

            .loader-pulse-ring {
                position: absolute;
                inset: -12px;
                border: 1px solid rgba(103, 232, 249, 0.34);
                border-radius: 999px;
                animation: loader-ring-pulse 1.8s ease-out infinite;
            }

            .loader-brand-mark {
                display: inline-flex;
                align-items: center;
                gap: 0.55rem;
                margin-top: 0.35rem;
                color: #a5f3fc;
                font-size: 0.78rem;
                font-weight: 800;
                letter-spacing: 0.08em;
                text-transform: uppercase;
            }

            .loader-brand-mark img {
                width: 1.45rem;
                height: 1.45rem;
                border-radius: 0.35rem;
                background: #fff;
                object-fit: contain;
                box-shadow: 0 0 16px rgba(34, 211, 238, 0.22);
            }

            .loader-name {
                margin-top: 0.2rem;
                color: #fff;
                font-size: clamp(1.65rem, 5vw, 2.35rem);
                font-weight: 900;
                line-height: 1;
                letter-spacing: 0;
            }

            .loader-role {
                color: rgba(207, 250, 254, 0.86);
                font-size: clamp(0.8rem, 2vw, 0.98rem);
                font-weight: 700;
            }

            .loader-text {
                color: #cffafe;
                font-size: clamp(0.9rem, 2.3vw, 1rem);
                font-weight: 700;
                letter-spacing: 0.01em;
                text-shadow: 0 0 18px rgba(34, 211, 238, 0.22);
            }

            .loader-progress {
                width: min(12rem, 56vw);
                height: 2px;
                overflow: hidden;
                border-radius: 999px;
                background: rgba(125, 211, 252, 0.12);
                box-shadow: inset 0 0 10px rgba(34, 211, 238, 0.12);
            }

            .loader-progress::before {
                content: "";
                display: block;
                width: 46%;
                height: 100%;
                border-radius: inherit;
                background: linear-gradient(90deg, transparent, #67e8f9, #3b82f6, transparent);
                box-shadow: 0 0 18px rgba(34, 211, 238, 0.75);
                animation: loader-progress-sweep 1.25s ease-in-out infinite;
            }

            @keyframes loader-profile-glow {
                0%, 100% {
                    box-shadow: 0 0 28px rgba(34, 211, 238, 0.2), 0 0 70px rgba(37, 99, 235, 0.14);
                }

                50% {
                    box-shadow: 0 0 46px rgba(34, 211, 238, 0.36), 0 0 110px rgba(37, 99, 235, 0.24);
                }
            }

            @keyframes loader-ring-pulse {
                0% {
                    opacity: 0.65;
                    transform: scale(0.94);
                }

                100% {
                    opacity: 0;
                    transform: scale(1.18);
                }
            }

            @keyframes loader-progress-sweep {
                0% {
                    transform: translateX(-110%);
                }

                100% {
                    transform: translateX(235%);
                }
            }

            .section-neon-line {
                width: clamp(4.5rem, 8vw, 7.5rem);
                height: 2px;
                margin-top: 1rem;
                border-radius: 999px;
                background: linear-gradient(90deg, rgba(34, 211, 238, 0.95), rgba(59, 130, 246, 0.9), rgba(103, 232, 249, 0.7));
                box-shadow: 0 0 10px rgba(34, 211, 238, 0.42), 0 0 18px rgba(59, 130, 246, 0.18);
                opacity: 0;
                transform: scaleX(0);
                transform-origin: left center;
                transition: opacity 700ms ease, transform 900ms cubic-bezier(0.22, 1, 0.36, 1);
            }

            .section-neon-line.is-visible {
                opacity: 1;
                transform: scaleX(1);
                animation: neon-line-pulse 3s ease-in-out 3;
                will-change: opacity, transform;
            }

            .text-brand-highlight {
                color: #67e8f9;
                font-weight: 700;
                text-shadow: 0 0 10px rgba(34, 211, 238, 0.18);
            }

            @keyframes neon-line-pulse {
                0%, 100% {
                    opacity: 0.55;
                    box-shadow: 0 0 8px rgba(34, 211, 238, 0.32), 0 0 16px rgba(59, 130, 246, 0.14);
                }

                50% {
                    opacity: 1;
                    box-shadow: 0 0 14px rgba(34, 211, 238, 0.52), 0 0 24px rgba(59, 130, 246, 0.22);
                }
            }

            .skill-reel {
                position: relative;
                height: 29rem;
                overflow: hidden;
                border-radius: 1.5rem;
                -webkit-mask-image: linear-gradient(to bottom, transparent, #000 12%, #000 88%, transparent);
                mask-image: linear-gradient(to bottom, transparent, #000 12%, #000 88%, transparent);
            }

            .skill-reel::before {
                content: "";
                position: absolute;
                inset: 0;
                z-index: 1;
                pointer-events: none;
                background:
                    radial-gradient(circle at 68% 42%, rgba(34, 211, 238, 0.16), transparent 36%),
                    linear-gradient(90deg, transparent, rgba(37, 99, 235, 0.14), transparent);
            }

            .skill-reel-track {
                position: relative;
                z-index: 2;
                display: grid;
                gap: 0.8rem;
                width: min(32rem, 94%);
                margin-inline: auto;
                padding-block: 1rem;
                animation: skill-stack-scroll 26s linear infinite;
                animation-play-state: paused;
                transform: translate3d(0, 0, 0);
            }

            .skill-reel.is-running .skill-reel-track {
                animation-play-state: running;
                will-change: transform;
            }

            .skill-reel:hover .skill-reel-track {
                animation-play-state: paused;
            }

            .skill-reel-card {
                display: flex;
                min-height: 4.85rem;
                align-items: center;
                gap: 1rem;
                border: 1px solid rgba(125, 211, 252, 0.18);
                border-radius: 1rem;
                background: linear-gradient(145deg, rgba(15, 23, 42, 0.88), rgba(8, 13, 27, 0.72));
                box-shadow: 0 14px 32px rgba(0, 0, 0, 0.3), 0 0 18px rgba(34, 211, 238, 0.07);
                padding: 1rem;
                transform: rotate(-2deg);
                transition: transform 320ms ease, border-color 320ms ease, box-shadow 320ms ease;
                backdrop-filter: blur(8px);
                contain: paint;
            }

            .skill-reel-card:nth-child(2n) {
                margin-left: 0.65rem;
                transform: rotate(2deg);
            }

            .skill-reel-card:nth-child(3n) {
                margin-left: -0.45rem;
                transform: rotate(-1deg);
            }

            .skill-reel-card:hover {
                border-color: rgba(103, 232, 249, 0.55);
                box-shadow: 0 0 22px rgba(34, 211, 238, 0.16), 0 16px 36px rgba(0, 0, 0, 0.32);
                transform: translateY(-5px) scale(1.035) rotate(0deg);
            }

            .skill-reel-icon {
                display: grid;
                width: 3.25rem;
                height: 3.25rem;
                flex: none;
                place-items: center;
                border-radius: 0.85rem;
                background: rgba(34, 211, 238, 0.1);
                box-shadow: inset 0 0 12px rgba(34, 211, 238, 0.07), 0 0 14px rgba(34, 211, 238, 0.1);
                color: #a5f3fc;
                font-weight: 900;
            }

            .skill-reel-icon img,
            .skill-chip-icon img {
                width: 1.75rem;
                height: 1.75rem;
                object-fit: contain;
                filter: drop-shadow(0 0 10px rgba(103, 232, 249, 0.25));
            }

            .skill-reel-icon img.skill-icon-github,
            .skill-chip-icon img.skill-icon-github {
                filter: invert(1) drop-shadow(0 0 10px rgba(103, 232, 249, 0.25));
            }

            .skill-chip-icon {
                display: grid;
                width: 1.85rem;
                height: 1.85rem;
                flex: none;
                place-items: center;
                border-radius: 0.55rem;
                background: rgba(34, 211, 238, 0.08);
            }

            .skill-category {
                min-height: 13rem;
                transition: transform 320ms ease, border-color 320ms ease, box-shadow 320ms ease;
            }

            .skill-category:hover {
                border-color: rgba(103, 232, 249, 0.45);
                box-shadow: 0 0 22px rgba(34, 211, 238, 0.14), 0 14px 32px rgba(0, 0, 0, 0.24);
                transform: translateY(-4px);
            }

            .skill-loop {
                position: relative;
                overflow: hidden;
                -webkit-mask-image: linear-gradient(to right, transparent, #000 10%, #000 90%, transparent);
                mask-image: linear-gradient(to right, transparent, #000 10%, #000 90%, transparent);
            }

            .skill-loop-track {
                display: flex;
                width: max-content;
                gap: 0.75rem;
                animation: skill-loop-scroll 24s linear infinite;
                animation-play-state: paused;
                transform: translate3d(0, 0, 0);
            }

            .skill-category.is-running .skill-loop-track {
                animation-play-state: running;
                will-change: transform;
            }

            .skill-category:hover .skill-loop-track {
                animation-play-state: paused;
            }

            .skill-loop-chip {
                display: inline-flex;
                min-width: max-content;
                align-items: center;
                gap: 0.65rem;
                border: 1px solid rgba(125, 211, 252, 0.16);
                border-radius: 0.9rem;
                background: rgba(255, 255, 255, 0.055);
                padding: 0.75rem 0.95rem;
                color: #e2e8f0;
                font-size: 0.88rem;
                font-weight: 700;
            }

            .skill-loop-chip img {
                width: 1.65rem;
                height: 1.65rem;
                object-fit: contain;
                filter: drop-shadow(0 0 8px rgba(103, 232, 249, 0.22));
            }

            .skill-loop-chip img.skill-icon-github,
            .skill-loop-chip img.skill-icon-api {
                filter: invert(1) drop-shadow(0 0 8px rgba(103, 232, 249, 0.22));
            }

            @keyframes skill-stack-scroll {
                from {
                    transform: translateY(0);
                }

                to {
                    transform: translateY(-50%);
                }
            }

            @keyframes skill-loop-scroll {
                from {
                    transform: translate3d(0, 0, 0);
                }

                to {
                    transform: translate3d(-50%, 0, 0);
                }
            }

            .reveal {
                opacity: 0;
                transform: translateY(28px);
                transition: opacity 900ms ease, transform 900ms cubic-bezier(0.22, 1, 0.36, 1);
            }

            .reveal.is-visible {
                opacity: 1;
                transform: translateY(0);
                will-change: auto;
            }

            .premium-hover {
                transition: transform 320ms ease, border-color 320ms ease, box-shadow 320ms ease, background-color 320ms ease, color 320ms ease;
            }

            .premium-hover:hover {
                transform: translateY(-4px);
                border-color: rgba(103, 232, 249, 0.45);
                box-shadow: 0 0 22px rgba(34, 211, 238, 0.13), 0 14px 32px rgba(0, 0, 0, 0.24);
            }

            .cta-premium {
                position: relative;
                overflow: hidden;
                transition: transform 320ms ease, border-color 320ms ease, box-shadow 320ms ease, background-color 320ms ease;
            }

            .cta-premium::after {
                content: "";
                position: absolute;
                inset: 0;
                border-radius: inherit;
                border: 1px solid transparent;
                background: linear-gradient(90deg, transparent, rgba(103, 232, 249, 0.55), transparent) border-box;
                opacity: 0;
                pointer-events: none;
                transition: opacity 320ms ease;
            }

            .cta-premium:hover {
                transform: translateY(-2px) scale(1.025);
                border-color: rgba(103, 232, 249, 0.68);
                box-shadow: 0 0 22px rgba(34, 211, 238, 0.18), 0 12px 28px rgba(0, 0, 0, 0.22);
            }

            .cta-premium:hover::after {
                opacity: 1;
            }

            .service-icon {
                display: grid;
                width: 2.75rem;
                height: 2.75rem;
                flex: none;
                place-items: center;
                border: 1px solid rgba(125, 211, 252, 0.18);
                border-radius: 0.85rem;
                background: rgba(34, 211, 238, 0.1);
                color: #a5f3fc;
                box-shadow: inset 0 0 12px rgba(34, 211, 238, 0.07);
            }

            .project-shot {
                transition: transform 420ms ease, border-color 320ms ease;
            }

            .group:hover .project-shot {
                transform: scale(1.03);
            }

            .project-modal {
                position: fixed;
                inset: 0;
                z-index: 120;
                display: grid;
                place-items: center;
                padding: 1.25rem;
                background: rgba(2, 6, 23, 0.9);
                opacity: 0;
                visibility: hidden;
                transition: opacity 260ms ease, visibility 260ms ease;
            }

            .project-modal.is-open {
                opacity: 1;
                visibility: visible;
            }

            .project-modal__panel {
                width: min(58rem, 100%);
                max-height: min(86vh, 56rem);
                overflow: hidden;
                border: 1px solid rgba(125, 211, 252, 0.2);
                border-radius: 1.5rem;
                background: rgba(8, 13, 27, 0.96);
                box-shadow: 0 0 18px rgba(34, 211, 238, 0.1), 0 16px 38px rgba(0, 0, 0, 0.42);
                transform: translateY(18px) scale(0.98);
                transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1);
                will-change: transform;
                contain: layout paint style;
            }

            .project-modal.is-open .project-modal__panel {
                transform: translateY(0) scale(1);
            }

            .project-modal__body {
                max-height: min(86vh, 56rem);
                overflow-y: auto;
                overscroll-behavior: contain;
                padding: clamp(1.25rem, 3vw, 2rem);
                scrollbar-gutter: stable;
                -webkit-overflow-scrolling: touch;
            }

            .project-modal__close {
                display: grid;
                width: 2.5rem;
                height: 2.5rem;
                place-items: center;
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 0.8rem;
                background: rgba(255, 255, 255, 0.06);
                color: #e0f2fe;
                transition: border-color 240ms ease, background-color 240ms ease, transform 240ms ease;
            }

            .project-modal__close:hover {
                border-color: rgba(103, 232, 249, 0.45);
                background: rgba(34, 211, 238, 0.1);
                transform: translateY(-1px);
            }

            .project-detail-card {
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 1rem;
                background: rgba(255, 255, 255, 0.045);
                padding: 1rem;
                box-shadow: none;
                contain: paint;
            }

            body.modal-open {
                overflow: hidden;
            }

            body.modal-open .ambient-sweep,
            body.modal-open .skill-reel-track,
            body.modal-open .skill-loop-track,
            body.modal-open .section-neon-line {
                animation-play-state: paused !important;
                will-change: auto !important;
            }

            body.modal-open .ambient-sweep {
                opacity: 0.28;
            }

            body.modal-open .glass-panel::before {
                opacity: 0.14;
            }

            body.modal-open main .premium-hover,
            body.modal-open main .project-shot {
                transition: none;
            }

            body.modal-open main .premium-hover:hover {
                box-shadow: inherit;
                transform: none;
            }

            body.modal-open .scroll-progress {
                opacity: 0;
            }

            .scroll-progress {
                position: fixed;
                top: 16vh;
                right: 18px;
                z-index: 60;
                width: 3px;
                height: 68vh;
                border-radius: 999px;
                background: rgba(125, 211, 252, 0.12);
                box-shadow: inset 0 0 8px rgba(34, 211, 238, 0.1);
                pointer-events: none;
                --scroll-progress: 0;
            }

            .scroll-progress__bar {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                border-radius: inherit;
                background: linear-gradient(to bottom, #67e8f9, #3b82f6);
                box-shadow: 0 0 12px rgba(34, 211, 238, 0.68), 0 0 22px rgba(59, 130, 246, 0.34);
                transform: scaleY(var(--scroll-progress));
                transform-origin: top center;
                will-change: transform;
            }

            .scroll-progress__dot {
                position: absolute;
                left: 50%;
                top: calc(var(--scroll-progress) * 100%);
                width: 12px;
                height: 12px;
                border-radius: 999px;
                background: #a5f3fc;
                box-shadow: 0 0 12px rgba(34, 211, 238, 0.82), 0 0 24px rgba(59, 130, 246, 0.52);
                transform: translate(-50%, -50%);
                will-change: top;
            }

            @media (max-width: 768px) {
                .scroll-progress {
                    right: 8px;
                    top: 24vh;
                    width: 2px;
                    height: 48vh;
                    opacity: 0.55;
                }

                .scroll-progress__dot {
                    width: 9px;
                    height: 9px;
                }

                .skill-reel {
                    height: 25rem;
                }

                .skill-reel-track {
                    width: 100%;
                    margin-right: 0;
                    animation-duration: 36s;
                }

                .skill-reel-card,
                .skill-reel-card:nth-child(2n),
                .skill-reel-card:nth-child(3n) {
                    margin-left: 0;
                    transform: none;
                }

                .skill-category {
                    min-height: 11.5rem;
                }

                .skill-loop-track {
                    animation-duration: 36s;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                html {
                    scroll-behavior: auto;
                }

                .reveal,
                .premium-hover,
                .premium-hover:hover {
                    opacity: 1;
                    transform: none;
                    transition: none;
                }

                .skill-reel-track {
                    animation: none;
                }

                .skill-loop-track {
                    animation: none;
                }

                .section-neon-line {
                    animation: none;
                    opacity: 1;
                    transform: none;
                }

                .project-modal,
                .project-modal__panel {
                    transition: none;
                }

                .loader-profile-wrap,
                .loader-pulse-ring,
                .loader-progress::before,
                .ambient-sweep {
                    animation: none;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div id="siteLoader" class="site-loader" aria-label="Loading portfolio" role="status">
            <div class="loader-brand">
                <div class="loader-profile-wrap">
                    <span class="loader-pulse-ring" aria-hidden="true"></span>
                    <img src="{{ asset('images/ayshan-musfik-profile.jpeg') }}" alt="Ayshan Musfik" loading="eager" decoding="async">
                </div>
                <div class="loader-brand-mark">
                    <img src="{{ asset('images/codezorex-logo.png') }}" alt="CodeZorex logo" loading="eager" decoding="async">
                    <span>CodeZorex</span>
                </div>
                <h1 class="loader-name">Ayshan Musfik</h1>
                <p class="loader-role">Founder @ CodeZorex | Full-stack Developer</p>
                <p class="loader-text">Building Digital Experiences...</p>
                <div class="loader-progress" aria-hidden="true"></div>
            </div>
        </div>

        <div class="scroll-progress" aria-hidden="true">
            <div class="scroll-progress__bar" id="scrollProgressBar"></div>
            <div class="scroll-progress__dot" id="scrollProgressDot"></div>
        </div>

        <div class="min-h-screen overflow-hidden bg-[#020617] text-slate-100">
            <div class="pointer-events-none fixed inset-0 -z-10">
                <div class="absolute inset-0 bg-[linear-gradient(rgba(14,165,233,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(14,165,233,0.05)_1px,transparent_1px)] bg-[size:72px_72px]"></div>
                <div class="ambient-sweep absolute inset-x-0 top-0 h-72 bg-gradient-to-b from-cyan-500/10 via-blue-500/5 to-transparent"></div>
                <div class="ambient-sweep absolute bottom-0 left-0 right-0 h-80 bg-gradient-to-t from-blue-950/45 via-transparent to-transparent"></div>
            </div>

            <header class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-[#020617]/80 backdrop-blur-2xl">
                <input id="mobile-menu" type="checkbox" class="peer hidden">
                <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
                    <a href="#home" class="group inline-flex items-center gap-3.5">
                        <span class="grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-xl border border-cyan-300/30 bg-white shadow-[0_0_28px_rgba(34,211,238,0.24)] transition group-hover:border-cyan-200/70 group-hover:shadow-[0_0_34px_rgba(34,211,238,0.3)]">
                            <img src="{{ asset('images/codezorex-logo.png') }}" alt="CodeZorex logo" class="h-full w-full object-contain" loading="eager" decoding="async">
                        </span>
                        <span class="flex flex-col leading-none">
                            <span class="text-[15px] font-extrabold tracking-tight text-white sm:text-base">Ayshan Musfik</span>
                            <span class="mt-1 text-[11px] font-semibold text-cyan-200/85 sm:text-xs">Founder @ CodeZorex</span>
                        </span>
                    </a>

                    <div class="hidden items-center gap-1 md:flex">
                        @foreach ($navLinks as $link)
                            <a href="#{{ strtolower($link) }}" class="rounded-lg px-4 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-cyan-200">{{ $link }}</a>
                        @endforeach
                    </div>

                    <a href="#contact" class="cta-premium hidden rounded-lg border border-cyan-300/30 bg-cyan-300/10 px-4 py-2 text-sm font-semibold text-cyan-100 transition hover:border-cyan-200/70 hover:bg-cyan-300/15 md:inline-flex">
                        Let's Work Together
                    </a>

                    <label for="mobile-menu" class="grid h-10 w-10 cursor-pointer place-items-center rounded-lg border border-white/10 bg-white/5 text-slate-100 md:hidden">
                        <span class="h-0.5 w-5 bg-current shadow-[0_7px_0_currentColor,0_-7px_0_currentColor]"></span>
                    </label>
                </nav>

                <div class="hidden border-t border-white/10 bg-[#020617]/96 px-5 py-4 peer-checked:block md:hidden">
                    <div class="mx-auto grid max-w-7xl gap-2">
                        @foreach ($navLinks as $link)
                            <a href="#{{ strtolower($link) }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-cyan-200">{{ $link }}</a>
                        @endforeach
                    </div>
                </div>
            </header>

            <main id="home">
                <section class="mx-auto grid min-h-screen max-w-7xl items-center gap-14 px-5 pb-20 pt-32 lg:grid-cols-[1.05fr_0.95fr] lg:px-8 lg:pt-28">
                    <div class="max-w-3xl">
                        <div class="mb-6 inline-flex items-center gap-3 rounded-lg border border-cyan-300/20 bg-cyan-300/10 px-3 py-2 text-sm font-semibold text-cyan-100">
                            <span class="h-2 w-2 rounded-full bg-cyan-300 shadow-[0_0_18px_rgba(103,232,249,0.9)]"></span>
                            Founder at CodeZorex
                        </div>

                        <h1 class="text-5xl font-black leading-[1.02] text-white sm:text-6xl lg:text-7xl">
                            Ayshan Musfik
                        </h1>
                        <p class="mt-5 max-w-2xl text-xl font-semibold text-cyan-100 sm:text-2xl">
                            Founder at <span class="text-brand-highlight">CodeZorex</span> | <span class="text-brand-highlight">Full-Stack Developer</span>
                        </p>
                        <p class="mt-6 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                            Helping businesses build modern websites, scalable systems, and <span class="text-brand-highlight">Digital Products</span> that deliver real results through clean development and thoughtful design.
                        </p>

                        <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                            <a href="#projects" class="rounded-lg bg-cyan-300 px-6 py-3 text-center text-sm font-bold text-slate-950 shadow-[0_0_36px_rgba(34,211,238,0.28)] transition hover:-translate-y-0.5 hover:bg-cyan-200">
                                View Projects
                            </a>
                            <a href="#contact" class="cta-premium rounded-lg border border-white/15 bg-white/10 px-6 py-3 text-center text-sm font-bold text-white transition hover:-translate-y-0.5 hover:border-cyan-200/60 hover:bg-white/15">
                                Contact Me
                            </a>
                            <a href="{{ asset('assets/docs/Ayshan_CV.pdf') }}" download class="cta-premium rounded-lg border border-cyan-300/35 bg-cyan-300/10 px-6 py-3 text-center text-sm font-bold text-cyan-100 transition hover:-translate-y-0.5 hover:border-cyan-200/75 hover:bg-cyan-300/15 hover:shadow-[0_0_28px_rgba(34,211,238,0.22)]">
                                Download CV
                            </a>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="glass-panel cyan-glow relative rounded-2xl p-5 transition duration-500 hover:-translate-y-1 hover:border-cyan-200/35 sm:p-7">
                            <div class="flex items-center justify-between border-b border-white/10 pb-5">
                                <div>
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-12 w-12 place-items-center overflow-hidden rounded-xl border border-cyan-300/30 bg-white shadow-[0_0_30px_rgba(34,211,238,0.24)]">
                                            <img src="{{ asset('images/codezorex-logo.png') }}" alt="CodeZorex logo" class="h-full w-full object-contain" loading="lazy" decoding="async">
                                        </span>
                                        <div>
                                            <p class="text-sm font-semibold text-cyan-200">CodeZorex</p>
                                            <p class="mt-1 text-xs text-slate-400">Digital products and systems</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <span class="h-3 w-3 rounded-full bg-cyan-300/80"></span>
                                    <span class="h-3 w-3 rounded-full bg-blue-400/80"></span>
                                    <span class="h-3 w-3 rounded-full bg-slate-500/80"></span>
                                </div>
                            </div>

                            <div class="mt-6 rounded-xl border border-white/10 bg-[#050b18]/80 p-4 font-mono text-sm text-slate-300">
                                <p><span class="text-cyan-300">const</span> founder = <span class="text-blue-200">'Ayshan Musfik'</span>;</p>
                                <p class="mt-3"><span class="text-cyan-300">stack</span>.build([<span class="text-blue-200">'Laravel'</span>, <span class="text-blue-200">'Livewire'</span>]);</p>
                                <p class="mt-3"><span class="text-cyan-300">ship</span>(<span class="text-blue-200">'business systems'</span>);</p>
                            </div>

                            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                                @foreach ($stats as $stat)
                                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                                        <p class="text-2xl font-extrabold text-white">{{ $stat['value'] }}</p>
                                        <p class="mt-1 text-xs text-slate-400">{{ $stat['label'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>

                <section id="about" class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
                    <div class="grid items-center gap-8 lg:grid-cols-[0.9fr_1.1fr]">
                        <div class="glass-panel cyan-glow mx-auto w-full max-w-sm rounded-2xl p-6 text-center transition hover:-translate-y-1 hover:border-cyan-200/35">
                            <div class="mx-auto h-52 w-52 overflow-hidden rounded-full border-2 border-cyan-300/40 bg-cyan-300/10 shadow-[0_0_42px_rgba(34,211,238,0.22)] sm:h-60 sm:w-60">
                                <img
                                    src="{{ asset('images/ayshan-musfik-profile.jpeg') }}"
                                    alt="Ayshan Musfik"
                                    class="h-full w-full object-cover object-[50%_28%]"
                                >
                            </div>
                            <div class="mt-5 rounded-xl border border-white/10 bg-white/5 p-4">
                                <p class="text-sm font-bold text-white">Ayshan Musfik</p>
                                <p class="mt-1 text-xs font-semibold text-cyan-200">Founder at CodeZorex | Full-stack Developer</p>
                            </div>
                        </div>

                        <div class="glass-panel rounded-2xl p-6 sm:p-8">
                            <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">About Me</p>
                            <h2 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl">Developer thinking with founder ownership.</h2>
                            <div class="section-neon-line" aria-hidden="true"></div>
                            <p class="mt-6 text-lg leading-8 text-slate-300">
                                I am Ayshan Musfik, Founder of CodeZorex and a Full-stack Developer focused on building modern websites, business systems, and digital solutions. My work combines clean UI/UX design with scalable backend development using Laravel, Livewire, JavaScript, and MySQL.
                            </p>

                            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                                    <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Name</p>
                                    <p class="mt-2 font-bold text-white">Ayshan Musfik</p>
                                </div>
                                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                                    <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Role</p>
                                    <p class="mt-2 font-bold text-white">Founder at CodeZorex</p>
                                </div>
                                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                                    <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Location</p>
                                    <p class="mt-2 font-bold text-white">Sri Lanka</p>
                                </div>
                                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                                    <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Specialization</p>
                                    <p class="mt-2 font-bold text-white">Full-stack Development, Laravel, Livewire, UI/UX Design</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="experience" class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
                    <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Experience Timeline</p>
                            <h2 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl">Professional growth path</h2>
                            <div class="section-neon-line" aria-hidden="true"></div>
                        </div>
                        <p class="max-w-xl text-sm leading-6 text-slate-400">A recruiter-friendly snapshot of education, startup building, client work, and full-stack development focus.</p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                        @foreach ($experience as $item)
                            <article class="glass-panel rounded-xl p-5 transition duration-300 hover:-translate-y-1.5 hover:border-cyan-200/40">
                                <div class="mb-5 inline-flex rounded-lg border border-cyan-300/20 bg-cyan-300/10 px-3 py-2 text-sm font-extrabold text-cyan-200">{{ $item['year'] }}</div>
                                <h3 class="text-lg font-bold text-white">{{ $item['title'] }}</h3>
                                <p class="mt-3 text-sm leading-6 text-slate-400">{{ $item['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section id="achievements" class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
                    <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Achievements</p>
                            <h2 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl">Achievements &amp; Highlights</h2>
                            <div class="section-neon-line" aria-hidden="true"></div>
                        </div>
                        <p class="max-w-xl text-sm leading-6 text-slate-400">Key milestones and accomplishments from my software engineering and development journey.</p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                        @foreach ($achievements as $achievement)
                            <article class="group glass-panel flex h-full flex-col rounded-xl p-6 transition duration-300 hover:-translate-y-1.5 hover:border-cyan-200/45">
                                <div class="mb-5 grid h-14 w-14 place-items-center rounded-2xl border border-cyan-300/20 bg-cyan-300/10 text-3xl shadow-[0_0_24px_rgba(34,211,238,0.12)] transition duration-300 group-hover:scale-110 group-hover:border-cyan-200/45 group-hover:shadow-[0_0_26px_rgba(34,211,238,0.22)]">
                                    <span aria-hidden="true">{{ $achievement['icon'] }}</span>
                                </div>
                                <h3 class="text-xl font-extrabold text-white">{{ $achievement['title'] }}</h3>
                                <p class="mt-4 flex-1 text-sm leading-7 text-slate-400">{{ $achievement['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section id="skills" class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
                    <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">TECH STACK</p>
                            <h2 class="mt-4 text-4xl font-extrabold leading-tight text-white sm:text-5xl">Software Skills</h2>
                            <div class="section-neon-line" aria-hidden="true"></div>
                        </div>
                        <p class="max-w-xl text-sm leading-6 text-slate-400">
                            A focused toolkit for building modern web applications, responsive interfaces, and business systems.
                        </p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($skillCategories as $category)
                            <article class="skill-category glass-panel rounded-2xl p-6">
                                <div class="flex items-center gap-3">
                                    <span class="h-2.5 w-2.5 rounded-full bg-cyan-300 shadow-[0_0_18px_rgba(103,232,249,0.85)]"></span>
                                    <h3 class="text-xl font-extrabold text-white">{{ $category['title'] }}</h3>
                                </div>

                                <div class="skill-loop mt-7">
                                    <div class="skill-loop-track">
                                        @for ($i = 0; $i < 2; $i++)
                                            @foreach ($category['skills'] as $skill)
                                                <span class="skill-loop-chip">
                                                    <img src="{{ $techIcons[$skill] }}" alt="{{ $skill }} icon" loading="lazy" decoding="async" class="{{ $skill === 'GitHub' ? 'skill-icon-github' : ($skill === 'APIs' ? 'skill-icon-api' : '') }}">
                                                    <span>{{ $skill }}</span>
                                                </span>
                                            @endforeach
                                        @endfor
                                    </div>
                                </div>

                                <p class="mt-6 text-sm leading-6 text-slate-400">
                                    @switch($category['title'])
                                        @case('Frontend')
                                            Interface technologies for clean, responsive user experiences.
                                            @break
                                        @case('Backend')
                                            Server-side tools for scalable web applications and business systems.
                                            @break
                                        @case('Database')
                                            Data tools for storing, querying, and managing application records.
                                            @break
                                        @case('Tools & Design')
                                            Workflow and design tools used to plan, build, and ship projects.
                                            @break
                                        @default
                                            New technologies I am actively improving for future development work.
                                    @endswitch
                                </p>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section id="services" class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
                    <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">CodeZorex Services</p>
                    <h2 class="mt-4 max-w-3xl text-3xl font-extrabold text-white sm:text-4xl">Digital services for founders, teams, and growing businesses.</h2>
                    <div class="section-neon-line" aria-hidden="true"></div>

                    <div class="mt-10 grid gap-5 md:grid-cols-2">
                        @foreach ($services as $service)
                            <article class="glass-panel rounded-2xl p-6 transition hover:-translate-y-1 hover:border-cyan-200/35">
                                <div class="flex items-center gap-4">
                                    <span class="service-icon" aria-hidden="true">
                                        @switch($service['icon'])
                                            @case('code')
                                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m8 9-4 3 4 3"/><path d="m16 9 4 3-4 3"/><path d="m14 5-4 14"/></svg>
                                                @break
                                            @case('design')
                                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                                @break
                                            @case('system')
                                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 22h8"/><path d="M12 18v4"/><path d="M7 9h10"/><path d="M7 13h6"/></svg>
                                                @break
                                            @default
                                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20"/><path d="m19 5-7 7-7-7"/><path d="m19 19-7-7-7 7"/></svg>
                                        @endswitch
                                    </span>
                                    <h3 class="text-xl font-bold text-white">{{ $service['title'] }}</h3>
                                </div>
                                <p class="mt-4 leading-7 text-slate-400">{{ $service['copy'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section id="projects" class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
                    <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Featured Projects</p>
                            <h2 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl">Ready for future project screenshots.</h2>
                            <div class="section-neon-line" aria-hidden="true"></div>
                        </div>
                        <a href="#contact" class="rounded-lg border border-white/15 px-4 py-2 text-sm font-bold text-slate-200 transition hover:border-cyan-200/60 hover:text-cyan-100">Discuss a Build</a>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        @foreach ($projects as $project)
                            <article class="group glass-panel overflow-hidden rounded-2xl transition hover:-translate-y-1 hover:border-cyan-200/35">
                                <div class="aspect-[16/10] overflow-hidden border-b border-white/10 bg-[linear-gradient(135deg,rgba(8,47,73,0.9),rgba(15,23,42,0.7)),linear-gradient(90deg,rgba(34,211,238,0.18)_1px,transparent_1px),linear-gradient(rgba(34,211,238,0.14)_1px,transparent_1px)] bg-[size:auto,24px_24px,24px_24px] p-5">
                                    <div class="project-shot flex h-full flex-col justify-between rounded-xl border border-cyan-200/20 bg-slate-950/45 p-4 transition group-hover:border-cyan-200/45">
                                        <div class="flex items-center justify-between gap-4">
                                            <span class="rounded-lg bg-cyan-300/10 px-3 py-2 text-xs font-bold uppercase tracking-widest text-cyan-200">{{ $project['status'] }}</span>
                                            <span class="grid h-9 w-9 place-items-center rounded-lg border border-white/10 bg-white/10 text-xs font-black text-cyan-100">{{ substr($project['title'], 0, 2) }}</span>
                                        </div>
                                        <div>
                                            <p class="text-2xl font-black text-white">{{ $project['title'] }}</p>
                                            <div class="mt-4 flex flex-wrap gap-2">
                                                @foreach ($project['tech'] as $tech)
                                                    <span class="rounded-md border border-white/10 bg-white/10 px-2.5 py-1 text-xs font-semibold text-slate-300">{{ $tech }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-6">
                                    @php
                                        $statusClass = match ($project['status']) {
                                            'Completed' => 'border-cyan-300/25 bg-cyan-300/10 text-cyan-100 shadow-[0_0_18px_rgba(34,211,238,0.16)]',
                                            'In Progress' => 'border-amber-300/25 bg-amber-300/10 text-amber-100 shadow-[0_0_18px_rgba(251,191,36,0.14)]',
                                            'Concept' => 'border-purple-300/25 bg-purple-300/10 text-purple-100 shadow-[0_0_18px_rgba(168,85,247,0.14)]',
                                            default => 'border-cyan-300/20 bg-cyan-300/10 text-cyan-100',
                                        };
                                    @endphp

                                    <div class="flex flex-wrap items-center gap-3">
                                        <p class="text-xs font-bold uppercase tracking-widest text-cyan-300">{{ $project['type'] }}</p>
                                        <span class="rounded-lg border px-3 py-1.5 text-[11px] font-bold uppercase tracking-widest {{ $statusClass }}">{{ $project['status'] }}</span>
                                    </div>
                                    <h3 class="mt-3 text-xl font-bold text-white">{{ $project['title'] }}</h3>
                                    <p class="mt-3 leading-7 text-slate-400">{{ $project['description'] }}</p>
                                    <div class="mt-5 flex flex-wrap gap-3">
                                        @if ($project['detailsUrl'])
                                            <a href="{{ $project['detailsUrl'] }}" class="cta-premium rounded-lg border border-cyan-300/30 bg-cyan-300/10 px-4 py-2 text-sm font-bold text-cyan-100">
                                                View Details
                                            </a>
                                        @else
                                            <button type="button" class="project-detail-trigger cta-premium rounded-lg border border-cyan-300/30 bg-cyan-300/10 px-4 py-2 text-sm font-bold text-cyan-100" data-project-index="{{ $loop->index }}">
                                                View Details
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section id="contact" class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
                    <div class="glass-panel rounded-2xl p-6 sm:p-10">
                        <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                            <div>
                                <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Contact</p>
                                <h2 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl">Let's build something sharp and useful.</h2>
                                <div class="section-neon-line" aria-hidden="true"></div>
                                <p class="mt-5 leading-8 text-slate-300">Reach out for Laravel websites, business systems, UI/UX design, or long-term digital product support through CodeZorex.</p>
                                <div class="mt-7">
                                    <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Available For</p>
                                    <div class="mt-4 grid gap-3 text-sm font-semibold text-slate-300 sm:grid-cols-2">
                                        <p><span class="text-cyan-300">✓</span> Freelance Projects</p>
                                        <p><span class="text-cyan-300">✓</span> Internship Opportunities</p>
                                        <p><span class="text-cyan-300">✓</span> Junior Developer Roles</p>
                                        <p><span class="text-cyan-300">✓</span> Startup Collaborations</p>
                                    </div>
                                </div>
                            </div>
                            <div class="grid gap-4">
                                @foreach ($contacts as $contact)
                                    <a href="{{ $contact['url'] }}" target="{{ str_starts_with($contact['url'], 'mailto:') ? '_self' : '_blank' }}" rel="noreferrer" class="group flex items-center gap-4 rounded-xl border border-white/10 bg-white/5 p-5 transition duration-300 hover:-translate-y-1 hover:border-cyan-200/50 hover:bg-white/10 hover:shadow-[0_0_24px_rgba(34,211,238,0.13)]">
                                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl border border-cyan-300/25 bg-cyan-300/10 p-2.5 text-cyan-300 shadow-[0_0_18px_rgba(34,211,238,0.14)] transition duration-300 group-hover:-translate-y-0.5 group-hover:border-cyan-200/50 group-hover:text-cyan-100 group-hover:shadow-[0_0_26px_rgba(34,211,238,0.28)]">
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                {!! $contactIcons[$contact['label']] !!}
                                            </svg>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="text-sm font-semibold text-slate-400">{{ $contact['label'] }}</span>
                                            <span class="mt-1 block break-words font-bold text-white">{{ $contact['value'] }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <footer class="px-5 pb-8 pt-4 lg:px-8">
                <div class="glass-panel mx-auto max-w-7xl rounded-2xl p-6 sm:p-8">
                    <div class="grid gap-8 md:grid-cols-[1.3fr_0.8fr_0.8fr]">
                        <div>
                            <div class="flex items-center gap-4">
                                <span class="grid h-12 w-12 shrink-0 place-items-center overflow-hidden rounded-xl border border-cyan-300/25 bg-white shadow-[0_0_24px_rgba(34,211,238,0.18)]">
                                    <img src="{{ asset('images/codezorex-logo.png') }}" alt="CodeZorex logo" class="h-full w-full object-contain" loading="lazy" decoding="async">
                                </span>
                                <div>
                                    <p class="text-lg font-extrabold text-white">Ayshan Musfik</p>
                                    <p class="mt-1 text-sm font-semibold text-cyan-200">Founder @ CodeZorex</p>
                                </div>
                            </div>
                            <p class="mt-5 max-w-md text-sm leading-7 text-slate-400">
                                Building modern websites, business systems, and digital solutions with a focus on clean design and scalable development.
                            </p>
                        </div>

                        <div>
                            <h3 class="text-sm font-bold uppercase tracking-widest text-cyan-300">Quick Links</h3>
                            <nav class="mt-4 grid gap-2 text-sm" aria-label="Footer navigation">
                                @foreach ($navLinks as $link)
                                    <a href="#{{ strtolower($link) }}" class="w-fit text-slate-400 transition duration-300 hover:translate-x-1 hover:text-cyan-200">{{ $link }}</a>
                                @endforeach
                            </nav>
                        </div>

                        <div>
                            <h3 class="text-sm font-bold uppercase tracking-widest text-cyan-300">Connect</h3>
                            <div class="mt-4 grid gap-2 text-sm">
                                @foreach (['LinkedIn', 'GitHub', 'Email', 'WhatsApp'] as $label)
                                    @php
                                        $contact = collect($contacts)->firstWhere('label', $label);
                                    @endphp

                                    @if ($contact)
                                        <a href="{{ $contact['url'] }}" target="{{ str_starts_with($contact['url'], 'mailto:') ? '_self' : '_blank' }}" rel="noreferrer" class="w-fit text-slate-400 transition duration-300 hover:translate-x-1 hover:text-cyan-200">
                                            {{ $contact['label'] }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="mt-7 border-t border-cyan-300/20 pt-5 text-sm text-slate-500">
                        &copy; 2026 CodeZorex. All rights reserved.
                    </div>
                </div>
            </footer>
        </div>

        <div id="projectModal" class="project-modal" aria-hidden="true">
            <div class="project-modal__panel" role="dialog" aria-modal="true" aria-labelledby="projectModalTitle">
                <div class="project-modal__body">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p id="projectModalStatus" class="inline-flex rounded-lg border border-cyan-300/20 bg-cyan-300/10 px-3 py-2 text-xs font-bold uppercase tracking-widest text-cyan-200"></p>
                            <h2 id="projectModalTitle" class="mt-4 text-3xl font-black text-white sm:text-4xl"></h2>
                            <p id="projectModalType" class="mt-3 text-sm font-bold uppercase tracking-widest text-slate-400"></p>
                        </div>
                        <button type="button" class="project-modal__close" data-modal-close aria-label="Close project details">
                            <span class="text-xl leading-none">&times;</span>
                        </button>
                    </div>

                    <div class="mt-7 grid gap-4 sm:grid-cols-3">
                        <div class="project-detail-card sm:col-span-2">
                            <p class="text-xs font-bold uppercase tracking-widest text-cyan-300">Placeholder Screenshot Gallery</p>
                            <div class="mt-4 grid gap-3 sm:grid-cols-3">
                                <div class="aspect-[16/10] rounded-xl border border-cyan-200/15 bg-[linear-gradient(135deg,rgba(8,47,73,0.85),rgba(15,23,42,0.75)),linear-gradient(90deg,rgba(34,211,238,0.14)_1px,transparent_1px),linear-gradient(rgba(34,211,238,0.12)_1px,transparent_1px)] bg-[size:auto,22px_22px,22px_22px]"></div>
                                <div class="aspect-[16/10] rounded-xl border border-white/10 bg-white/5"></div>
                                <div class="aspect-[16/10] rounded-xl border border-white/10 bg-white/5"></div>
                            </div>
                        </div>
                        <div class="project-detail-card">
                            <p class="text-xs font-bold uppercase tracking-widest text-cyan-300">Technologies Used</p>
                            <div id="projectModalTech" class="mt-4 flex flex-wrap gap-2"></div>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-4 lg:grid-cols-2">
                        <section class="project-detail-card lg:col-span-2">
                            <h3 class="text-lg font-bold text-white">Project Overview</h3>
                            <p id="projectModalOverview" class="mt-3 leading-7 text-slate-300"></p>
                        </section>

                        <section class="project-detail-card">
                            <h3 class="text-lg font-bold text-white">Key Features</h3>
                            <ul id="projectModalFeatures" class="mt-3 grid gap-2 text-sm leading-6 text-slate-300"></ul>
                        </section>

                        <section class="project-detail-card">
                            <h3 class="text-lg font-bold text-white">My Role</h3>
                            <p id="projectModalRole" class="mt-3 leading-7 text-slate-300"></p>
                        </section>

                        <section class="project-detail-card">
                            <h3 class="text-lg font-bold text-white">Development Process</h3>
                            <p id="projectModalProcess" class="mt-3 leading-7 text-slate-300"></p>
                        </section>

                        <section class="project-detail-card">
                            <h3 class="text-lg font-bold text-white">Future Improvements</h3>
                            <ul id="projectModalImprovements" class="mt-3 grid gap-2 text-sm leading-6 text-slate-300"></ul>
                        </section>
                    </div>
                </div>
            </div>
        </div>

        <script>
            window.portfolioProjects = @json($projects);

            (() => {
                const loader = document.getElementById('siteLoader');

                if (!loader) {
                    return;
                }

                const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const startedAt = performance.now();
                const minimumVisibleTime = prefersReducedMotion ? 300 : 3000;

                const hideLoader = () => {
                    const elapsed = performance.now() - startedAt;
                    const delay = Math.max(minimumVisibleTime - elapsed, 0);

                    window.setTimeout(() => {
                        loader.classList.add('is-hidden');
                        window.setTimeout(() => loader.remove(), prefersReducedMotion ? 0 : 700);
                    }, delay);
                };

                if (document.readyState === 'complete') {
                    hideLoader();
                } else {
                    window.addEventListener('load', hideLoader, { once: true });
                }
            })();

            document.addEventListener('DOMContentLoaded', () => {
                const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const scrollProgress = document.querySelector('.scroll-progress');
                const projectModal = document.getElementById('projectModal');
                const projectModalPanel = projectModal?.querySelector('.project-modal__panel');
                const projectData = window.portfolioProjects || [];
                let lastFocusedElement = null;
                let scrollTicking = false;
                let pageScrollListenersActive = false;
                let requestScrollProgressUpdate = () => {};

                const pausePageScrollListeners = () => {
                    if (!pageScrollListenersActive) {
                        return;
                    }

                    window.removeEventListener('scroll', requestScrollProgressUpdate);
                    window.removeEventListener('resize', requestScrollProgressUpdate);
                    pageScrollListenersActive = false;
                };

                const resumePageScrollListeners = () => {
                    if (pageScrollListenersActive) {
                        return;
                    }

                    window.addEventListener('scroll', requestScrollProgressUpdate, { passive: true });
                    window.addEventListener('resize', requestScrollProgressUpdate);
                    pageScrollListenersActive = true;
                };

                const revealSelectors = [
                    'main > section:first-child > div:first-child',
                    'main > section:first-child > div:last-child',
                    '#about',
                    '#experience',
                    '#achievements article',
                    '#skills article',
                    '#services article',
                    '#projects article',
                    '#contact',
                    '#contact a',
                ];

                const hoverSelectors = [
                    'header a',
                    'main a',
                    'article',
                    '.glass-panel',
                    '#contact a',
                    '#achievements article',
                    '#skills article',
                    '#services article',
                    '#projects article',
                ];

                document.querySelectorAll(revealSelectors.join(',')).forEach((item) => {
                    item.classList.add('reveal');
                });

                document.querySelectorAll('#experience article, #achievements article, #skills article, #services article, #projects article, #contact a').forEach((item, index) => {
                    item.style.transitionDelay = reduceMotion ? '0ms' : `${Math.min(index * 70, 420)}ms`;
                });

                document.querySelectorAll(hoverSelectors.join(',')).forEach((item) => {
                    item.classList.add('premium-hover');
                });

                document.querySelectorAll('a[href^="#"]').forEach((link) => {
                    link.addEventListener('click', (event) => {
                        const targetId = link.getAttribute('href');
                        const target = targetId && targetId.length > 1 ? document.querySelector(targetId) : null;

                        if (!target) {
                            return;
                        }

                        event.preventDefault();
                        target.scrollIntoView({
                            behavior: reduceMotion ? 'auto' : 'smooth',
                            block: 'start',
                        });
                    });
                });

                const setListItems = (container, items) => {
                    if (!container) {
                        return;
                    }

                    container.innerHTML = '';
                    (items || []).forEach((item) => {
                        const listItem = document.createElement('li');
                        listItem.className = 'flex gap-2';
                        listItem.innerHTML = `<span class="text-cyan-300">-</span><span>${item}</span>`;
                        container.appendChild(listItem);
                    });
                };

                const openProjectModal = (project) => {
                    if (!projectModal || !project) {
                        return;
                    }

                    lastFocusedElement = document.activeElement;
                    document.getElementById('projectModalStatus').textContent = project.status;
                    document.getElementById('projectModalTitle').textContent = project.title;
                    document.getElementById('projectModalType').textContent = project.type;
                    document.getElementById('projectModalOverview').textContent = project.overview || project.description;
                    document.getElementById('projectModalRole').textContent = project.role || 'Full project planning, interface design, and development support.';
                    document.getElementById('projectModalProcess').textContent = project.process || 'Planned the product flow, built the core interface, and refined the project for responsive use.';

                    const techContainer = document.getElementById('projectModalTech');
                    techContainer.innerHTML = '';
                    (project.tech || []).forEach((tech) => {
                        const chip = document.createElement('span');
                        chip.className = 'rounded-md border border-white/10 bg-white/10 px-2.5 py-1 text-xs font-semibold text-slate-200';
                        chip.textContent = tech;
                        techContainer.appendChild(chip);
                    });

                    setListItems(document.getElementById('projectModalFeatures'), project.features);
                    setListItems(document.getElementById('projectModalImprovements'), project.improvements);

                    projectModal.classList.add('is-open');
                    projectModal.setAttribute('aria-hidden', 'false');
                    document.body.classList.add('modal-open');
                    pausePageScrollListeners();
                    projectModal.querySelector('[data-modal-close]')?.focus();
                };

                const closeProjectModal = () => {
                    if (!projectModal || !projectModal.classList.contains('is-open')) {
                        return;
                    }

                    projectModal.classList.remove('is-open');
                    projectModal.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('modal-open');
                    resumePageScrollListeners();
                    requestScrollProgressUpdate();
                    lastFocusedElement?.focus?.();
                };

                document.querySelectorAll('.project-detail-trigger').forEach((button) => {
                    button.addEventListener('click', () => {
                        const project = projectData[Number(button.dataset.projectIndex)];
                        openProjectModal(project);
                    });
                });

                projectModal?.querySelectorAll('[data-modal-close]').forEach((button) => {
                    button.addEventListener('click', closeProjectModal);
                });

                projectModal?.addEventListener('click', (event) => {
                    if (event.target === projectModal) {
                        closeProjectModal();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        closeProjectModal();
                    }
                });

                const revealItems = document.querySelectorAll('.reveal');
                const sectionLines = document.querySelectorAll('.section-neon-line');
                const runningAnimationItems = document.querySelectorAll('.skill-reel, .skill-category, .ambient-sweep');

                sectionLines.forEach((line) => {
                    line.addEventListener('animationend', () => {
                        line.style.willChange = 'auto';
                    }, { once: true });
                });

                if ('IntersectionObserver' in window && !reduceMotion) {
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.12,
                        rootMargin: '0px 0px -8% 0px',
                    });

                    revealItems.forEach((item) => observer.observe(item));

                    const lineObserver = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                lineObserver.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.5,
                        rootMargin: '0px 0px -10% 0px',
                    });

                    sectionLines.forEach((line) => lineObserver.observe(line));

                    const animationObserver = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            entry.target.classList.toggle('is-running', entry.isIntersecting);
                        });
                    }, {
                        threshold: 0.08,
                        rootMargin: '120px 0px 120px 0px',
                    });

                    runningAnimationItems.forEach((item) => animationObserver.observe(item));
                } else {
                    revealItems.forEach((item) => item.classList.add('is-visible'));
                    sectionLines.forEach((line) => line.classList.add('is-visible'));
                    runningAnimationItems.forEach((item) => item.classList.add('is-running'));
                }

                const updateScrollProgress = () => {
                    const scrollTop = window.scrollY || document.documentElement.scrollTop;
                    const maxScroll = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
                    const progress = Math.min(Math.max(scrollTop / maxScroll, 0), 1);

                    if (scrollProgress) {
                        scrollProgress.style.setProperty('--scroll-progress', progress.toFixed(4));
                    }
                };

                requestScrollProgressUpdate = () => {
                    if (document.body.classList.contains('modal-open')) {
                        return;
                    }

                    if (scrollTicking) {
                        return;
                    }

                    scrollTicking = true;
                    window.requestAnimationFrame(() => {
                        updateScrollProgress();
                        scrollTicking = false;
                    });
                };

                updateScrollProgress();
                resumePageScrollListeners();
            });
        </script>
    </body>
</html>
