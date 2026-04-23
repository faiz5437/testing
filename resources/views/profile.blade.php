@extends('layouts.app')

@section('title', $profile['name'] . ' | ' . $profile['title'])

@section('meta')
    <meta name="description" content="{{ $profile['bio'] }}">
@endsection

@section('footer_name', $profile['name'])

@push('styles')
    <style>
        :root {
            --bg-color: #030712;
            --card-bg: #111827;
            --accent-color: #3b82f6;
            --accent-glow: rgba(59, 130, 246, 0.5);
            --text-primary: #f9fafb;
            --text-secondary: #9ca3af;
            --glass-bg: rgba(17, 24, 39, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1, h2, h3 {
            font-family: 'Outfit', sans-serif;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("{{ asset('images/hero.png') }}") no-repeat center center/cover;
            opacity: 0.2;
            z-index: -1;
        }

        .hero-content {
            z-index: 1;
        }

        .hero-title {
            font-size: clamp(3rem, 8vw, 5rem);
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(to right, #fff, var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s forwards;
        }

        .hero-subtitle {
            font-size: clamp(1.2rem, 3vw, 1.8rem);
            color: var(--text-secondary);
            margin-bottom: 2.5rem;
            max-width: 600px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s 0.2s forwards;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s 0.4s forwards;
        }

        .btn {
            padding: 0.8rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-primary {
            background-color: var(--accent-color);
            color: white;
            box-shadow: 0 4px 20px var(--accent-glow);
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 25px var(--accent-glow);
        }

        .btn-secondary {
            border: 1px solid var(--glass-border);
            color: white;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* Sections */
        section {
            padding: 100px 0;
        }

        .section-title {
            font-size: 2.5rem;
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        /* Skills */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .skill-card {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .skill-card:hover {
            transform: translateY(-10px);
            border-color: var(--accent-color);
        }

        .skill-name {
            font-weight: 600;
            margin-bottom: 1rem;
            display: block;
        }

        .skill-bar {
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            overflow: hidden;
        }

        .skill-progress {
            height: 100%;
            background: var(--accent-color);
            border-radius: 3px;
            width: 0;
            transition: width 1.5s ease-out;
        }

        /* Projects */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2.5rem;
        }

        .project-card {
            background: var(--card-bg);
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid var(--glass-border);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .project-card:hover {
            transform: scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            border-color: var(--accent-color);
        }

        .project-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .project-content {
            padding: 1.5rem;
        }

        .project-tags {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .tag {
            background: rgba(59, 130, 246, 0.1);
            color: var(--accent-color);
            padding: 0.2rem 0.8rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .project-title {
            font-size: 1.4rem;
            margin-bottom: 0.5rem;
        }

        .project-description {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        /* Contact */
        .contact-card {
            background: linear-gradient(135deg, var(--card-bg), #1e293b);
            padding: 4rem;
            border-radius: 30px;
            text-align: center;
            border: 1px solid var(--glass-border);
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
        }

        .social-link {
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .social-link:hover {
            color: var(--accent-color);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Reveal on scroll */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        footer {
            padding: 2rem 0;
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.9rem;
            border-top: 1px solid var(--glass-border);
        }

        @media (max-width: 768px) {
            .hero-title { font-size: 3rem; }
            .contact-card { padding: 2rem; }
        }
    </style>
@endpush

@section('content')
    <section class="hero">
        <div class="container hero-content">
            <h1 class="hero-title">{{ $profile['name'] }}</h1>
            <p class="hero-subtitle">{{ $profile['title'] }}. {{ $profile['bio'] }}</p>
            <div class="cta-buttons">
                <a href="#contact" class="btn btn-primary">Get In Touch</a>
                <a href="#projects" class="btn btn-secondary">View Projects</a>
            </div>
        </div>
    </section>

    <div class="container">
        <section id="skills" class="reveal">
            <h2 class="section-title">Tech Stack</h2>
            <div class="skills-grid">
                @foreach($profile['skills'] as $skill)
                    <div class="skill-card">
                        <span class="skill-name">{{ $skill['name'] }}</span>
                        <div class="skill-bar">
                            <div class="skill-progress" data-level="{{ $skill['level'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="projects" class="reveal">
            <h2 class="section-title">Featured Projects</h2>
            <div class="projects-grid">
                @foreach($profile['projects'] as $project)
                    <div class="project-card">
                        <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" class="project-image">
                        <div class="project-content">
                            <div class="project-tags">
                                @foreach($project['tags'] as $tag)
                                    <span class="tag">{{ $tag }}</span>
                                @endforeach
                            </div>
                            <h3 class="project-title">{{ $project['title'] }}</h3>
                            <p class="project-description">{{ $project['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="contact" class="reveal">
            <div class="contact-card">
                <h2 class="section-title">Let's Work Together</h2>
                <p>I'm currently available for freelance work and full-time opportunities.</p>
                <div class="social-links">
                    @foreach($profile['social'] as $platform => $url)
                        <a href="{{ $url }}" class="social-link" target="_blank">{{ ucfirst($platform) }}</a>
                    @endforeach
                </div>
                <p style="margin-top: 2rem;">{{ $profile['email'] }}</p>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        // Reveal on scroll logic
        function reveal() {
            var reveals = document.querySelectorAll(".reveal");
            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var elementTop = reveals[i].getBoundingClientRect().top;
                var elementVisible = 150;
                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                    
                    // Animate skill bars if it's the skills section
                    if (reveals[i].id === 'skills') {
                        var bars = reveals[i].querySelectorAll('.skill-progress');
                        bars.forEach(bar => {
                            bar.style.width = bar.getAttribute('data-level');
                        });
                    }
                }
            }
        }

        window.addEventListener("scroll", reveal);
        // Trigger once on load
        reveal();
    </script>
@endpush
