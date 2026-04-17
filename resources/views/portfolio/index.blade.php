<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->name ?? 'Portfolio' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="bg-glow glow-1"></div>
    <div class="bg-glow glow-2"></div>

    <nav>
        <a href="#" class="nav-logo">{{ $profile->name ?? 'Portfolio' }}</a>
        <div class="nav-links">
            <a href="#projects">Projects</a>
            <a href="#education">Education</a>
            <a href="#about">Skills</a>
            <a href="#contact">Contact</a>
            <a href="/admin" target="_blank" style="color: var(--accent); font-weight: bold;">Admin</a>
        </div>
    </nav>

    <div class="container">
        <!-- HERO SECTION -->
        <section id="hero" class="hero reveal">
            <div class="hero-image-container">
                <div class="hero-image-glow"></div>
                @if(isset($profile) && $profile->photo)
                    <img src="{{ asset('storage/' . $profile->photo) }}" alt="Profile Photo" class="hero-image">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($profile->name ?? 'User') }}&background=212121&color=fff&size=400" alt="Avatar" class="hero-image">
                @endif
            </div>
            
            <div class="hero-content">
                <h1 class="hero-title">Hi, I'm <br> <span style="color: var(--accent);">{{ explode(' ', trim($profile->name ?? 'Software Engineer'))[0] }}</span></h1>
                <p class="hero-subtitle">
                    {{ $profile->about_me ?? 'I build modern, scalable, and beautiful web applications.' }}
                </p>
                <a href="#projects" class="btn">View My Work</a>
            </div>
        </section>

        <!-- PROJECTS SECTION -->
        <section id="projects" class="reveal">
            <h2 class="section-title">Selected <span>Projects</span></h2>
            <div class="projects-grid">
                @forelse($projects as $project)
                    <div class="project-card">
                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="project-image">
                        @else
                            <div class="project-placeholder">No Image Available</div>
                        @endif
                        <div class="project-content">
                            <h3 class="project-title">{{ $project->title }}</h3>
                            <p class="project-desc">{{ $project->description }}</p>
                            @if($project->url)
                                <a href="{{ $project->url }}" target="_blank" class="project-link">
                                    View Project →
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <p style="color: var(--text-muted);">Projects will be showcased here.</p>
                @endforelse
            </div>
        </section>

        <!-- EDUCATION SECTION -->
        <section id="education" class="reveal">
            <h2 class="section-title">Education <span>History</span></h2>
            <div class="timeline">
                @forelse($educations as $edu)
                    <div class="timeline-item">
                        <div class="timeline-date">{{ $edu->start_year }} - {{ $edu->end_year ?? 'Present' }}</div>
                        <h3 class="timeline-title">{{ $edu->institution }}</h3>
                        <div style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 10px;">{{ $edu->degree }}</div>
                        @if($edu->description)
                            <p style="color: var(--text-muted);">{{ $edu->description }}</p>
                        @endif
                    </div>
                @empty
                    <p>No education history recorded.</p>
                @endforelse
            </div>
        </section>

        <!-- ABOUT & SKILLS SECTION -->
        <section id="about" class="reveal">
            <h2 class="section-title">My <span>Expertise</span></h2>
            @if(isset($profile) && $profile->skills)
                @php
                    // Assuming skills are comma separated
                    $skills = array_map('trim', explode(',', $profile->skills));
                @endphp
                <div class="skills-container">
                    @foreach($skills as $skill)
                        <div class="skill-tag">{{ $skill }}</div>
                    @endforeach
                </div>
            @else
                <p>No skills listed yet.</p>
            @endif
        </section>

        <!-- CONTACT SECTION -->
        <section id="contact" class="reveal">
            <div class="contact-card">
                <h2 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 20px;">Contact <span>Me</span></h2>
                <p style="color: var(--text-muted); font-size: 1.2rem;">Hubungi email Saya jika anda tertarik untuk berkolaborasi atau untuk menghubungi saya</p>
                
                @if(isset($profile) && $profile->contact_email)
                    <a href="mailto:{{ $profile->contact_email }}" class="contact-email">{{ $profile->contact_email }}</a>
                @else
                    <a href="#" class="contact-email">hello@example.com</a>
                @endif
                
                <p style="color: var(--text-muted);">Drop me a line anytime!</p>
            </div>
        </section>
    </div>

    <!-- Scroll Reveal Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const reveals = document.querySelectorAll('.reveal');
            
            const revealOnScroll = () => {
                for (let i = 0; i < reveals.length; i++) {
                    const windowHeight = window.innerHeight;
                    const elementTop = reveals[i].getBoundingClientRect().top;
                    const elementVisible = 100;
                    
                    if (elementTop < windowHeight - elementVisible) {
                        reveals[i].classList.add('active');
                    }
                }
            };

            window.addEventListener('scroll', revealOnScroll);
            // Trigger once on load
            revealOnScroll();
            // Trigger instantly for hero section to prevent flash
            document.getElementById('hero').classList.add('active');
        });
    </script>
</body>
</html>
