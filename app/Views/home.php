<!-- Home Page -->
<div class="hero-section" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 80px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Welcome to AstroVision</h1>
                <p class="lead mb-4">Discover your cosmic destiny with our AI-powered astrology platform. Get personalized insights, consult with expert astrologers, and unlock your potential.</p>
                <div>
                    <?php if (!isset($user) || !$user): ?>
                        <a href="/register" class="btn btn-light btn-lg me-3 mb-2">
                            <i class="fas fa-rocket"></i> Get Started
                        </a>
                        <a href="/login" class="btn btn-outline-light btn-lg mb-2">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    <?php else: ?>
                        <a href="/dashboard" class="btn btn-light btn-lg me-3 mb-2">
                            <i class="fas fa-chart-line"></i> Go to Dashboard
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div style="font-size: 150px; line-height: 1;">
                    <i class="fas fa-moon"></i> <i class="fas fa-star"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Our Services</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-alt text-primary mb-3" style="font-size: 2.5rem;"></i>
                        <h5 class="card-title">Daily Horoscope</h5>
                        <p class="card-text">Get your daily predictions based on your zodiac sign.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-ring text-primary mb-3" style="font-size: 2.5rem;"></i>
                        <h5 class="card-title">Kundli Analysis</h5>
                        <p class="card-text">Generate and analyze your complete birth chart (Kundli).</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-comments text-primary mb-3" style="font-size: 2.5rem;"></i>
                        <h5 class="card-title">Expert Consultation</h5>
                        <p class="card-text">Chat, call, or video consult with certified astrologers.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Zodiac Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Explore Your Zodiac Sign</h2>
        <div class="zodiac-grid">
            <?php
            $zodiacs = [
                ['name' => 'Aries', 'symbol' => '♈', 'dates' => 'Mar 21 - Apr 19'],
                ['name' => 'Taurus', 'symbol' => '♉', 'dates' => 'Apr 20 - May 20'],
                ['name' => 'Gemini', 'symbol' => '♊', 'dates' => 'May 21 - Jun 20'],
                ['name' => 'Cancer', 'symbol' => '♋', 'dates' => 'Jun 21 - Jul 22'],
                ['name' => 'Leo', 'symbol' => '♌', 'dates' => 'Jul 23 - Aug 22'],
                ['name' => 'Virgo', 'symbol' => '♍', 'dates' => 'Aug 23 - Sep 22'],
                ['name' => 'Libra', 'symbol' => '♎', 'dates' => 'Sep 23 - Oct 22'],
                ['name' => 'Scorpio', 'symbol' => '♏', 'dates' => 'Oct 23 - Nov 21'],
                ['name' => 'Sagittarius', 'symbol' => '♐', 'dates' => 'Nov 22 - Dec 21'],
                ['name' => 'Capricorn', 'symbol' => '♑', 'dates' => 'Dec 22 - Jan 19'],
                ['name' => 'Aquarius', 'symbol' => '♒', 'dates' => 'Jan 20 - Feb 18'],
                ['name' => 'Pisces', 'symbol' => '♓', 'dates' => 'Feb 19 - Mar 20']
            ];
            foreach ($zodiacs as $zodiac):
            ?>
                <a href="/horoscope/daily?zodiac_id=<?php echo strtolower($zodiac['name']); ?>" class="zodiac-card text-decoration-none text-dark">
                    <div class="zodiac-symbol"><?php echo $zodiac['symbol']; ?></div>
                    <div class="zodiac-name"><?php echo $zodiac['name']; ?></div>
                    <small class="text-muted"><?php echo $zodiac['dates']; ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">What Our Users Say</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"AstroVision helped me understand myself better. The horoscope readings are accurate and insightful!"</p>
                        <strong>- Sarah Johnson</strong>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"The kundli matching feature helped my family make an important decision. Highly recommended!"</p>
                        <strong>- Raj Patel</strong>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"Amazing platform! The expert astrologers are knowledgeable and the AI insights are mind-blowing."</p>
                        <strong>- Priya Singh</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 60px 0;">
    <div class="container text-center">
        <h2 class="mb-4">Ready to Explore Your Cosmic Journey?</h2>
        <p class="lead mb-4">Join thousands of users discovering their potential through astrology.</p>
        <a href="/register" class="btn btn-light btn-lg">
            <i class="fas fa-rocket"></i> Start Your Journey Today
        </a>
    </div>
</section>
