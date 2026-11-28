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
        const classeInput = document.getElementById('classeInput');
        let selectedClass = 'classique'; // Default class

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

        classTabs.forEach(tab => {
            tab.addEventListener('click', (e) => {
                e.preventDefault();

                // Remove active class from all tabs
                classTabs.forEach(t => t.classList.remove('active'));
                // Add active class to clicked tab
                tab.classList.add('active');

                selectedClass = tab.getAttribute('data-class');
                if (classeInput) {
                    classeInput.value = selectedClass;
                }

                // Update popular destinations prices
                const priceElements = document.querySelectorAll('.popular-destinations .price strong[data-dest]');
                priceElements.forEach(el => {
                    const dest = el.getAttribute('data-dest');
                    if (prices[selectedClass] && prices[selectedClass][dest]) {
                        // Format with space as thousand separator
                        const newPrice = prices[selectedClass][dest].toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ");
                        el.textContent = `${newPrice} FCFA`;
                    }
                });
            });
        });

        // Le formulaire se soumettra maintenant normalement vers reserve.php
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

    // 6. Handle "Réserver" buttons on destination cards
    const bookButtons = document.querySelectorAll('.btn-book');
    if (bookButtons.length > 0) {
        bookButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                // Find destination name from the card header
                const destTitleEl = btn.closest('.card-content').querySelector('h3');
                if (!destTitleEl) return;
                
                const destTitle = destTitleEl.textContent.toLowerCase();

                // Remove accents for matching the select values (e.g. bangangté -> bangangte)
                const normalizedDest = destTitle.normalize("NFD").replace(/[\u0300-\u036f]/g, "").trim();

                // Vérifier si la carte correspond à un trajet VIP
                const badge = btn.closest('.card').querySelector('.card-badge');
                let classe = 'classique'; // par défaut
                if (badge && badge.textContent.toLowerCase().includes('vip')) {
                    classe = 'vip';
                }

                // Rediriger vers php/reserve.php
                window.location.href = `php/reserve.php?destination=${encodeURIComponent(normalizedDest)}&classe=${encodeURIComponent(classe)}`;
            });
        });
    }

    // 8. Handle "Voir l'offre" buttons
    const offerButtons = document.querySelectorAll('.btn-offer');
    if (offerButtons.length > 0) {
        offerButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const titleEl = btn.closest('.offer-content').querySelector('h3');
                if (!titleEl) return;
                
                const title = titleEl.textContent;

                // Parse destination and class from "Yaoundé - Destination (Class)"
                const match = title.match(/Yaoundé\s*-\s*([^\(]+)\s*\(([^)]+)\)/i);
                if (match) {
                    const destTitle = match[1].trim().toLowerCase();
                    const destClass = match[2].trim().toLowerCase();

                    const normalizedDest = destTitle.normalize("NFD").replace(/[\u0300-\u036f]/g, "");

                    // Rediriger vers php/offre.php avec la destination et la classe en paramètres
                    window.location.href = `php/offre.php?destination=${encodeURIComponent(normalizedDest)}&classe=${encodeURIComponent(destClass)}`;
                } else {
                    window.location.href = 'php/offre.php';
                }
            });
        });
    }

    // 9. Contact Form EmailJS Handler
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = contactForm.querySelector('.btn-submit');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Envoi en cours...';
            btn.style.opacity = '0.7';
            btn.style.pointerEvents = 'none';

            emailjs.sendForm('service_52ek90j', 'template_qmwouqt', this)
                .then(() => {
                    alert('Message envoyé avec succès ! Nous vous répondrons très vite.');
                    contactForm.reset();
                    btn.innerHTML = originalText;
                    btn.style.opacity = '1';
                    btn.style.pointerEvents = 'auto';
                }, (error) => {
                    alert('Erreur lors de l\'envoi : ' + error.text);
                    btn.innerHTML = originalText;
                    btn.style.opacity = '1';
                    btn.style.pointerEvents = 'auto';
                });
        });
    }
});