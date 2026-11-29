<!-- Landing Page Hero -->
<div class="landing-hero">
    <div class="hero-content">
        <span class="hero-label">ENYAW System</span>
        
        <h1 class="hero-title">
            Run your motorcycle parts shop<br>with <span class="accent">clarity.</span>
        </h1>
        
        <p class="hero-subtitle">
            Manage inventory, process sales, and keep your business running smoothly all in one place.
        </p>
        
        <div class="hero-buttons">
            <a href="<?= htmlspecialchars(url('/login'), ENT_QUOTES, 'UTF-8') ?>" class="hero-btn primary">
                Sign in to dashboard
            </a>
            <a href="#features" class="hero-btn secondary">
                View features
            </a>
        </div>
    </div>
</div>

<!-- Features Section -->
<section id="features" class="features-section">
    <div class="section-container">
        <h2 class="section-title">
            Powerful features<br>for your <span class="accent">business.</span>
        </h2>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M5 12a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-6zM14 12a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-3a1 1 0 0 1-1-1v-6z"/>
                    </svg>
                </div>
                <h3>Inventory Control</h3>
                <p>Track stock levels, adjust quantities, and manage 25+ motorcycle parts across categories.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12h18M3 6h18M3 18h18"/>
                    </svg>
                </div>
                <h3>Accounting & Reports</h3>
                <p>Monitor sales performance and generate detailed reports (coming soon).</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2"/>
                    </svg>
                </div>
                <h3>Fast Checkout</h3>
                <p>Streamlined POS system for quick transactions and accurate payments.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer included by layout -->
