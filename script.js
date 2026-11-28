document.addEventListener('DOMContentLoaded', () => {
    // 1. Navbar Scroll Effect
    const navbar = document.querySelector('.navbar');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // 2. Tab Switching Logic for Booking forms
    const bookingForm = document.getElementById('bookingForm');

    if (bookingForm) {
        const classTabs = document.querySelectorAll('.class-tabs .tab');
        let selectedClass = 'classique'; // Default class

        classTabs.forEach(tab => {
            tab.addEventListener('click', (e) => {
                e.preventDefault();

                // Remove active class from all tabs
                classTabs.forEach(t => t.classList.remove('active'));
                // Add active class to clicked tab
                tab.classList.add('active');

                selectedClass = tab.getAttribute('data-class');
            });
        });

        // Prices Configuration
        const prices = {
            classique: {
                bangangte: 5000,
                douala: 6000,
                bafoussam: 6000,
                dschang: 5000,
                mbouda: 5000
            },
            vip: {
                bangangte: 6500,
                douala: 8000,
                bafoussam: 8000,
                dschang: 6500,
                mbouda: 6500
            }
        };

        // 3. Form Submission Handling with Price Calculation
        bookingForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const destination = bookingForm.querySelector('select:nth-of-type(1)').value;
            const ticketClass = selectedClass; // Obtenu via les onglets
            const passengers = parseInt(bookingForm.querySelector('input[type="number"]').value);

            if (!destination) {
                alert("Veuillez choisir une destination !");
                return;
            }

            const unitPrice = prices[ticketClass][destination];
            const totalPrice = unitPrice * passengers;

            const btn = bookingForm.querySelector('.btn-search');
            const originalText = btn.innerHTML;

            // Add loading state
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Recherche...';
            btn.style.opacity = '0.9';
            btn.style.pointerEvents = 'none';

            // Simulate network request
            setTimeout(() => {
                btn.innerHTML = '<i class="fa-solid fa-check"></i> Terminé';
                btn.style.background = '#28a745';

                setTimeout(() => {
                    // Reset to normal
                    btn.innerHTML = originalText;
                    btn.style.background = ''; // back to css default
                    btn.style.opacity = '1';
                    btn.style.pointerEvents = 'auto';

                    // Show success logic or direct to result page
                    alert(`Billet trouvé !\n\nTrajet : Yaoundé ➔ ${destination.charAt(0).toUpperCase() + destination.slice(1)}\nClasse : ${ticketClass.toUpperCase()}\nPassagers : ${passengers}\n\nPrix Total : ${totalPrice} FCFA`);
                }, 1000);
            }, 1000);
        });
    }

    // 4. Smooth scrolling for nav links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            if (this.getAttribute('href') !== '#') {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80, // Adjust for fixed navbar
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // 5. Auth Tabs Logic
    const authTabs = document.querySelectorAll('.auth-tabs .tab');
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');
    const authBox = document.querySelector('.auth-box');

    if (authTabs.length > 0 && loginForm && signupForm) {
        authTabs.forEach(tab => {
            tab.addEventListener('click', (e) => {
                e.preventDefault();

                authTabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                const type = tab.getAttribute('data-type');

                loginForm.style.display = 'none';
                signupForm.style.display = 'none';

                if (type === 'login') {
                    loginForm.style.display = 'flex';
                } else if (type === 'signup') {
                    signupForm.style.display = 'flex';
                }
            });
        });


    }
});
