// JavaScript Kustom untuk Fitur Interaktif

document.addEventListener('DOMContentLoaded', function() {
    // Feature 1: Fade-in/slide-in animations on homepage cards
    const animateElements = document.querySelectorAll('.animate-on-scroll');

    const observerOptions = {
        root: null, // Use the viewport as the root
        rootMargin: '0px',
        threshold: 0.1 // Trigger when 10% of the element is visible
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target); // Stop observing once animated
            }
        });
    }, observerOptions);

    animateElements.forEach(element => {
        observer.observe(element);
    });

    // Feature 2: Real-time form validation for NISN
    const nisnInput = document.getElementById('nisn');
    const nisnFeedback = document.getElementById('nisn-feedback');

    if (nisnInput && nisnFeedback) { // Ensure elements exist on the page
        nisnInput.addEventListener('input', function() {
            const nisnValue = this.value.trim();
            if (nisnValue === '' || isNaN(nisnValue)) {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
                nisnFeedback.style.display = 'block';
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                nisnFeedback.style.display = 'none';
            }
        });
    }

    // Feature 3: Scroll to Top Button
    const scrollTopBtn = document.getElementById('scrollTopBtn');

    if (scrollTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 200) { // Show button after scrolling 200px
                scrollTopBtn.style.display = 'flex';
            } else {
                scrollTopBtn.style.display = 'none';
            }
        });

        scrollTopBtn.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Feature 4: Confirmation dialog on registration form submission
    const registrationForm = document.getElementById('registrationForm');

    if (registrationForm) {
        registrationForm.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent default form submission

            // Perform basic form validation before showing confirmation
            // This is a simple example, more robust validation should be added here
            let isValid = true;
            const requiredInputs = registrationForm.querySelectorAll('[required]');
            requiredInputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            // Check NISN specifically if it's on this form
            const nisnInput = document.getElementById('nisn');
            if (nisnInput && (nisnInput.value.trim() === '' || isNaN(nisnInput.value.trim()))) {
                isValid = false;
                nisnInput.classList.add('is-invalid');
                document.getElementById('nisn-feedback').style.display = 'block';
            } else if (nisnInput) {
                nisnInput.classList.remove('is-invalid');
                document.getElementById('nisn-feedback').style.display = 'none';
            }


            if (!isValid) {
                alert('Harap lengkapi semua kolom yang wajib diisi dan perbaiki kesalahan.');
                return;
            }

            if (confirm('Apakah Anda yakin ingin mengirimkan data pendaftaran ini?')) {
                this.submit(); // Submit the form programmatically
            }
        });
    }
});