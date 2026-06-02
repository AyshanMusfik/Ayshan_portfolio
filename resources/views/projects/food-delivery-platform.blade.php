@php
    $features = ['Online Food Ordering', 'Dynamic Menu Management', 'Shopping Cart', 'Order Tracking', 'Rider Assignment', 'Admin Dashboard', 'Delivery Management', 'Customer Management', 'Responsive Design', 'Cash on Delivery Support'];
    $technologies = ['Laravel', 'Tailwind CSS', 'JavaScript', 'MySQL'];
    $flows = [
        ['role' => 'Customer', 'steps' => ['Browse Menu', 'Add to Cart', 'Checkout', 'Place Order']],
        ['role' => 'Admin', 'steps' => ['Manage Orders', 'Assign Riders', 'Monitor Deliveries']],
        ['role' => 'Rider', 'steps' => ['Accept Delivery', 'Update Status', 'Complete Delivery']],
    ];
    $plans = [
        ['title' => 'Delivery workflow management', 'copy' => 'Planning how orders move from customer checkout to kitchen preparation, rider assignment, delivery tracking, and completion.'],
        ['title' => 'Rider assignment system', 'copy' => 'Designing an admin-friendly process for assigning riders and keeping delivery status visible.'],
        ['title' => 'Real-time order updates', 'copy' => 'Structuring the system so customers, admins, and riders can follow order progress clearly.'],
        ['title' => 'Mobile-first experience', 'copy' => 'Prioritizing responsive screens for customers placing orders and riders managing deliveries on mobile devices.'],
    ];
    $solutions = [
        ['title' => 'Simple user ordering flow', 'copy' => 'A clear customer journey from menu browsing to cart, checkout, and order confirmation.'],
        ['title' => 'Dedicated admin management', 'copy' => 'Admin-side screens for managing menus, orders, customers, riders, and delivery operations.'],
        ['title' => 'Rider delivery tracking workflow', 'copy' => 'A planned rider flow for accepting deliveries, updating status, and completing orders.'],
        ['title' => 'Clean responsive UI', 'copy' => 'Tailwind CSS layouts designed for fast scanning, smooth interaction, and mobile-friendly use.'],
    ];
    $screenshots = ['Home Page', 'Menu Page', 'Cart Page', 'Checkout Page', 'Admin Dashboard', 'Rider Dashboard'];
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
        <meta name="description" content="Food Delivery Platform project detail by Ayshan Musfik, Founder @ CodeZorex.">
        <title>Food Delivery Platform | CodeZorex</title>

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
                border: 1px solid rgba(125, 211, 252, 0.16);
                background: linear-gradient(145deg, rgba(15, 23, 42, 0.82), rgba(8, 13, 27, 0.66));
                box-shadow: 0 18px 46px rgba(0, 0, 0, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.06);
                backdrop-filter: blur(10px);
                contain: paint;
            }

            .glass-panel::before {
                content: "";
                position: absolute;
                inset: 0;
                pointer-events: none;
                background: linear-gradient(115deg, rgba(255, 255, 255, 0.07), transparent 30%, transparent 74%, rgba(103, 232, 249, 0.05));
                opacity: 0.28;
            }

            .cyan-glow {
                box-shadow: 0 0 22px rgba(34, 211, 238, 0.14), 0 0 48px rgba(37, 99, 235, 0.1);
            }

            .section-line {
                width: 5.5rem;
                height: 2px;
                margin-top: 1rem;
                border-radius: 999px;
                background: linear-gradient(90deg, #67e8f9, #3b82f6);
                box-shadow: 0 0 12px rgba(34, 211, 238, 0.45);
                transform: scaleX(0);
                transform-origin: left center;
                transition: transform 800ms cubic-bezier(0.22, 1, 0.36, 1);
            }

            .section-line.is-visible {
                transform: scaleX(1);
            }

            .reveal {
                opacity: 0;
                transform: translateY(24px);
                transition: opacity 850ms ease, transform 850ms cubic-bezier(0.22, 1, 0.36, 1);
            }

            .reveal.is-visible {
                opacity: 1;
                transform: translateY(0);
            }

            .premium-hover {
                transition: transform 300ms ease, border-color 300ms ease, box-shadow 300ms ease, background-color 300ms ease;
            }

            .premium-hover:hover {
                transform: translateY(-4px);
                border-color: rgba(103, 232, 249, 0.44);
                box-shadow: 0 0 22px rgba(34, 211, 238, 0.14), 0 14px 32px rgba(0, 0, 0, 0.24);
            }

            .ambient {
                position: fixed;
                inset: 0;
                z-index: -1;
                pointer-events: none;
                background:
                    radial-gradient(circle at 12% 18%, rgba(34, 211, 238, 0.16), transparent 28%),
                    radial-gradient(circle at 86% 26%, rgba(37, 99, 235, 0.18), transparent 30%),
                    linear-gradient(180deg, #020617, #050b18 42%, #020617);
            }

            @media (prefers-reduced-motion: reduce) {
                html {
                    scroll-behavior: auto;
                }

                .reveal,
                .premium-hover,
                .premium-hover:hover,
                .section-line {
                    opacity: 1;
                    transform: none;
                    transition: none;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="ambient" aria-hidden="true"></div>

        <header class="sticky top-0 z-50 border-b border-white/10 bg-[#020617]/88 backdrop-blur-xl">
            <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 lg:px-8">
                <a href="{{ url('/') }}" class="group flex items-center gap-3">
                    <span class="grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-xl border border-cyan-300/30 bg-white shadow-[0_0_28px_rgba(34,211,238,0.24)] transition group-hover:border-cyan-200/70">
                        <img src="{{ asset('images/codezorex-logo.png') }}" alt="CodeZorex logo" class="h-full w-full object-contain" loading="eager" decoding="async">
                    </span>
                    <span>
                        <span class="block text-sm font-extrabold text-white sm:text-base">Ayshan Musfik</span>
                        <span class="mt-1 block text-[11px] font-semibold text-cyan-200/85 sm:text-xs">Founder @ CodeZorex</span>
                    </span>
                </a>

                <a href="{{ url('/#projects') }}" class="rounded-lg border border-cyan-300/25 bg-cyan-300/10 px-4 py-2 text-sm font-bold text-cyan-100 transition hover:border-cyan-200/60 hover:bg-cyan-300/15">
                    Back to Portfolio
                </a>
            </nav>
        </header>

        <main>
            <section class="mx-auto grid min-h-[82vh] max-w-7xl items-center gap-10 px-5 py-20 lg:grid-cols-[1.05fr_0.95fr] lg:px-8">
                <div class="reveal">
                    <p class="inline-flex rounded-lg border border-cyan-300/20 bg-cyan-300/10 px-3 py-2 text-sm font-bold uppercase tracking-widest text-cyan-200">Concept &amp; Development Planning</p>
                    <h1 class="mt-6 text-4xl font-black leading-tight text-white sm:text-6xl">Food Delivery Platform</h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                        A complete restaurant ordering and delivery platform designed to streamline customer orders, rider management, and business operations.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <span class="rounded-lg border border-cyan-300/20 bg-cyan-300/10 px-4 py-2 text-sm font-bold text-cyan-100">Restaurant Ordering &amp; Delivery System</span>
                        @foreach ($technologies as $technology)
                            <span class="rounded-lg border border-white/10 bg-white/5 px-4 py-2 text-sm font-bold text-slate-200">{{ $technology }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="glass-panel cyan-glow reveal rounded-2xl p-6 sm:p-8">
                    <div class="rounded-xl border border-cyan-200/20 bg-[linear-gradient(135deg,rgba(8,47,73,0.9),rgba(15,23,42,0.72)),linear-gradient(90deg,rgba(34,211,238,0.14)_1px,transparent_1px),linear-gradient(rgba(34,211,238,0.12)_1px,transparent_1px)] bg-[size:auto,24px_24px,24px_24px] p-5">
                        <div class="rounded-lg border border-white/10 bg-slate-950/60 p-5">
                            <p class="text-xs font-bold uppercase tracking-widest text-cyan-300">Ordering Platform Preview</p>
                            <div class="mt-5 grid gap-3">
                                <div class="h-12 rounded-lg border border-cyan-200/15 bg-cyan-300/10"></div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="h-28 rounded-lg border border-white/10 bg-white/5"></div>
                                    <div class="h-28 rounded-lg border border-white/10 bg-white/5"></div>
                                </div>
                                <div class="h-24 rounded-lg border border-white/10 bg-white/5"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-2">
                    <article class="glass-panel premium-hover reveal rounded-2xl p-6 sm:p-8">
                        <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Project Overview</p>
                        <h2 class="mt-4 text-2xl font-extrabold text-white sm:text-3xl">A complete ordering concept for restaurants.</h2>
                        <div class="section-line" aria-hidden="true"></div>
                        <p class="mt-5 leading-8 text-slate-300">A food ordering platform concept created to help restaurants manage menus, orders, deliveries, and customer interactions through a modern web experience.</p>
                    </article>

                    <article class="glass-panel premium-hover reveal rounded-2xl p-6 sm:p-8">
                        <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Business Requirement</p>
                        <h2 class="mt-4 text-2xl font-extrabold text-white sm:text-3xl">Restaurant-owned ordering instead of full third-party reliance.</h2>
                        <div class="section-line" aria-hidden="true"></div>
                        <p class="mt-5 leading-8 text-slate-300">The goal was to provide restaurants with their own ordering platform instead of relying entirely on third-party delivery applications.</p>
                    </article>
                </div>
            </section>

            <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
                <div class="mb-8 reveal">
                    <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Key Features</p>
                    <h2 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl">Planned platform capabilities</h2>
                    <div class="section-line" aria-hidden="true"></div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach ($features as $feature)
                        <article class="glass-panel premium-hover reveal rounded-xl p-5">
                            <div class="mb-4 h-2 w-12 rounded-full bg-cyan-300 shadow-[0_0_18px_rgba(34,211,238,0.6)]"></div>
                            <h3 class="text-base font-bold text-white">{{ $feature }}</h3>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
                <div class="mb-8 reveal">
                    <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">User Flow</p>
                    <h2 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl">Customer, admin, and rider journeys</h2>
                    <div class="section-line" aria-hidden="true"></div>
                </div>

                <div class="grid gap-5 lg:grid-cols-3">
                    @foreach ($flows as $flow)
                        <article class="glass-panel premium-hover reveal rounded-2xl p-6">
                            <h3 class="text-xl font-extrabold text-white">{{ $flow['role'] }}</h3>
                            <div class="mt-5 grid gap-3">
                                @foreach ($flow['steps'] as $step)
                                    <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3">
                                        <span class="h-2 w-2 rounded-full bg-cyan-300 shadow-[0_0_14px_rgba(34,211,238,0.75)]"></span>
                                        <span class="text-sm font-semibold text-slate-300">{{ $step }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="mx-auto grid max-w-7xl gap-8 px-5 py-12 lg:grid-cols-[0.8fr_1.2fr] lg:px-8">
                <div class="glass-panel reveal rounded-2xl p-6 sm:p-8">
                    <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Technologies Used</p>
                    <h2 class="mt-4 text-3xl font-extrabold text-white">A practical full-stack web foundation.</h2>
                    <div class="section-line" aria-hidden="true"></div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($technologies as $technology)
                        <article class="glass-panel premium-hover reveal rounded-xl p-5">
                            <p class="text-xl font-extrabold text-white">{{ $technology }}</p>
                            <p class="mt-2 text-sm text-slate-400">Used to plan responsive screens, database-backed workflows, and a scalable restaurant ordering system.</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-2">
                    <article class="glass-panel reveal rounded-2xl p-6 sm:p-8">
                        <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Challenges &amp; Planning</p>
                        <h2 class="mt-4 text-2xl font-extrabold text-white sm:text-3xl">Important system decisions</h2>
                        <div class="section-line" aria-hidden="true"></div>
                        <div class="mt-6 grid gap-4">
                            @foreach ($plans as $plan)
                                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                                    <h3 class="font-bold text-white">{{ $plan['title'] }}</h3>
                                    <p class="mt-2 text-sm leading-6 text-slate-400">{{ $plan['copy'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </article>

                    <article class="glass-panel reveal rounded-2xl p-6 sm:p-8">
                        <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Solutions</p>
                        <h2 class="mt-4 text-2xl font-extrabold text-white sm:text-3xl">Planned implementation approach</h2>
                        <div class="section-line" aria-hidden="true"></div>
                        <div class="mt-6 grid gap-4">
                            @foreach ($solutions as $solution)
                                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                                    <h3 class="font-bold text-white">{{ $solution['title'] }}</h3>
                                    <p class="mt-2 text-sm leading-6 text-slate-400">{{ $solution['copy'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </article>
                </div>
            </section>

            <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
                <div class="mb-8 reveal">
                    <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Screenshot Gallery</p>
                    <h2 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl">Screenshots Coming Soon</h2>
                    <div class="section-line" aria-hidden="true"></div>
                </div>

                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($screenshots as $shot)
                        <article class="glass-panel premium-hover reveal rounded-2xl p-4">
                            <div class="aspect-[16/10] rounded-xl border border-cyan-200/15 bg-[linear-gradient(135deg,rgba(8,47,73,0.85),rgba(15,23,42,0.75)),linear-gradient(90deg,rgba(34,211,238,0.14)_1px,transparent_1px),linear-gradient(rgba(34,211,238,0.12)_1px,transparent_1px)] bg-[size:auto,22px_22px,22px_22px]"></div>
                            <div class="mt-4 flex items-center justify-between gap-3">
                                <h3 class="font-bold text-white">{{ $shot }}</h3>
                                <span class="rounded-md border border-cyan-300/20 bg-cyan-300/10 px-2.5 py-1 text-[11px] font-bold uppercase tracking-widest text-cyan-200">Soon</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
                <article class="glass-panel cyan-glow reveal rounded-2xl p-6 sm:p-10">
                    <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Project Outcome</p>
                    <h2 class="mt-4 text-3xl font-black text-white">A recruiter-friendly full-stack planning showcase.</h2>
                    <div class="section-line" aria-hidden="true"></div>
                    <p class="mt-5 max-w-4xl leading-8 text-slate-300">
                        This project demonstrates planning, UI/UX thinking, system architecture design, and full-stack development skills for restaurant and delivery businesses.
                    </p>
                </article>
            </section>

            <section class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
                <div class="glass-panel reveal rounded-2xl p-6 sm:p-8">
                    <div class="flex flex-col justify-center gap-4 sm:flex-row sm:items-center">
                        <a href="{{ route('projects.jr-marketing-pos-system') }}" class="w-full rounded-lg border border-white/10 bg-white/5 px-5 py-3 text-center text-sm font-bold text-slate-200 transition hover:-translate-y-0.5 hover:border-cyan-200/60 hover:text-cyan-100 sm:w-44">
                            Previous Project
                        </a>
                        <a href="{{ url('/#projects') }}" class="w-full rounded-lg border border-cyan-300/30 bg-cyan-300/10 px-5 py-3 text-center text-sm font-bold text-cyan-100 transition hover:-translate-y-0.5 hover:border-cyan-200/70 hover:bg-cyan-300/15 sm:w-44">
                            Back to Portfolio
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const revealItems = document.querySelectorAll('.reveal');
                const sectionLines = document.querySelectorAll('.section-line');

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

                    revealItems.forEach((item, index) => {
                        item.style.transitionDelay = `${Math.min(index * 60, 360)}ms`;
                        observer.observe(item);
                    });

                    sectionLines.forEach((line) => observer.observe(line));
                } else {
                    revealItems.forEach((item) => item.classList.add('is-visible'));
                    sectionLines.forEach((line) => line.classList.add('is-visible'));
                }
            });
        </script>
    </body>
</html>
