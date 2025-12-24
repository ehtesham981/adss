// assets/js/main.js

document.addEventListener('DOMContentLoaded', function() {
    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu');
    const navLinks = document.getElementById('nav-links');
    
    if(mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });
    }
    
    // Dropdown Toggle for Mobile
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            if(window.innerWidth <= 768) {
                e.preventDefault();
                const dropdown = this.parentElement;
                dropdown.classList.toggle('active');
            }
        });
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if(!e.target.closest('.navbar') && navLinks.classList.contains('active')) {
            navLinks.classList.remove('active');
        }
    });
    
    // Wallet Deposit Form
    const depositBtn = document.querySelector('.deposit-btn');
    if(depositBtn) {
        depositBtn.addEventListener('click', function() {
            const amount = prompt('Enter deposit amount ($):');
            if(amount && !isNaN(amount) && amount > 0) {
                alert(`Deposit request of $${amount} submitted successfully!`);
            }
        });
    }
    
    // Task Timer
    const taskButtons = document.querySelectorAll('.task-btn');
    taskButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const taskDuration = 60; // seconds
            let timeLeft = taskDuration;
            
            this.disabled = true;
            this.innerHTML = `<i class="fas fa-spinner fa-spin"></i> ${timeLeft}s`;
            
            const timer = setInterval(() => {
                timeLeft--;
                this.innerHTML = `<i class="fas fa-spinner fa-spin"></i> ${timeLeft}s`;
                
                if(timeLeft <= 0) {
                    clearInterval(timer);
                    this.disabled = false;
                    this.innerHTML = `<i class="fas fa-check"></i> Complete`;
                    this.classList.add('success');
                    
                    // Simulate earning
                    setTimeout(() => {
                        alert('Task completed! $0.10 has been added to your wallet.');
                    }, 500);
                }
            }, 1000);
        });
    });
    
    // Form Validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let valid = true;
            
            requiredFields.forEach(field => {
                if(!field.value.trim()) {
                    field.style.borderColor = 'var(--danger)';
                    valid = false;
                } else {
                    field.style.borderColor = '';
                }
            });
            
            if(!valid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
    
    // Chart for Analytics (if Chart.js is loaded)
    if(typeof Chart !== 'undefined') {
        const ctx = document.getElementById('earningsChart');
        if(ctx) {
            new Chart(ctx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Earnings ($)',
                        data: [0, 50, 30, 80, 120, 150],
                        borderColor: 'var(--primary)',
                        backgroundColor: 'rgba(67, 97, 238, 0.1)',
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }
    }
});