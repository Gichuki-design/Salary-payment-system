// Toggle menu functionality
const toggleBtn = document.getElementById('toggleBtn');
const navMenu = document.getElementById('navMenu');

toggleBtn.addEventListener('click', () => {
    navMenu.classList.toggle('active');
    toggleBtn.classList.toggle('active');
});

// Close menu when clicking on a link (for mobile)
const navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach(link => {
    link.addEventListener('click', () => {
        navMenu.classList.remove('active');
        toggleBtn.classList.remove('active');
    });
});

// Close menu when clicking outside (for mobile)
document.addEventListener('click', (event) => {
    const isClickInsideNav = navMenu.contains(event.target);
    const isClickInsideToggle = toggleBtn.contains(event.target);
    
    if (!isClickInsideNav && !isClickInsideToggle && navMenu.classList.contains('active')) {
        navMenu.classList.remove('active');
        toggleBtn.classList.remove('active');
    }
});

// Simple animation for chart bars
document.addEventListener('DOMContentLoaded', function() {
    const chartBars = document.querySelectorAll('.chart-bar');
    
    chartBars.forEach(bar => {
        // Store original height
        const originalHeight = bar.style.height;
        // Set initial height to 0 for animation
        bar.style.height = '0%';
        
        // Animate after a short delay
        setTimeout(() => {
            bar.style.height = originalHeight;
        }, 300);
    });
    
    // Add hover effect to stat cards
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});