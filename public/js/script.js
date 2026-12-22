(() => {
    const menuButton = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('#primary-navigation');

    if (!menuButton || !navigation) return;

    const closeMenu = () => {
        navigation.classList.remove('is-open');
        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute('aria-label', 'Open navigation menu');
        document.body.classList.remove('menu-open');
    };

    menuButton.addEventListener('click', () => {
        const isOpen = menuButton.getAttribute('aria-expanded') === 'true';

        if (isOpen) {
            closeMenu();
        } else {
            navigation.classList.add('is-open');
            menuButton.setAttribute('aria-expanded', 'true');
            menuButton.setAttribute('aria-label', 'Close navigation menu');
            document.body.classList.add('menu-open');
        }
    });

    navigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeMenu();
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 680) closeMenu();
    });
})();


/**
 * Jadeite Africa - Scroll Reveal Animations
 */

document.addEventListener('DOMContentLoaded', () => {
    const revealElements = document.querySelectorAll('.reveal');

    // Respect accessibility preferences.
    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    if (reducedMotion || !('IntersectionObserver' in window)) {
        revealElements.forEach(element => {
            element.classList.add('is-visible');
        });

        return;
    }

    const revealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;

                entry.target.classList.add('is-visible');

                // Animate each element only once.
                observer.unobserve(entry.target);
            });
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -50px 0px'
        }
    );

    revealElements.forEach((element, index) => {
        // Slight stagger between the service rows.
        if (element.classList.contains('service-row')) {
            element.style.transitionDelay = `${Math.min(index * 80, 160)}ms`;
        }

        revealObserver.observe(element);
    });
});


document.addEventListener('DOMContentLoaded', () => {

    // FAQ accordion
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach((item) => {
        const button = item.querySelector('.faq-question');

        if (!button) return;

        button.addEventListener('click', () => {
            const isCurrentlyOpen = item.classList.contains('is-open');

            // Close other FAQ items.
            faqItems.forEach((otherItem) => {
                otherItem.classList.remove('is-open');

                const otherButton = otherItem.querySelector('.faq-question');

                if (otherButton) {
                    otherButton.setAttribute('aria-expanded', 'false');
                }
            });

            // Toggle the selected item.
            if (!isCurrentlyOpen) {
                item.classList.add('is-open');
                button.setAttribute('aria-expanded', 'true');
            }
        });
    });

    // Newsletter placeholder handling.
    // Connect this form to a Laravel endpoint before accepting subscriptions.
    const newsletterForm = document.querySelector('.newsletter-form');

    if (newsletterForm) {
        newsletterForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const feedback = newsletterForm.querySelector(
                '.newsletter-feedback'
            );

            if (feedback) {
                feedback.textContent =
                    'Newsletter subscriptions are not available yet. Please contact us by email.';
            }
        });
    }

});


document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    // Enable animation styles only when JavaScript is available.
    document.documentElement.classList.add('js-enabled');

    // Scroll reveal animations.
    const revealElements = document.querySelectorAll('.reveal');

    if (!('IntersectionObserver' in window)) {
        revealElements.forEach((element) => {
            element.classList.add('is-visible');
        });
        return;
    }

    const revealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -45px 0px'
        }
    );

    revealElements.forEach((element) => {
        revealObserver.observe(element);
    });
});


document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contactForm');
    const submitButton = document.getElementById('contactSubmit');

    if (!contactForm || !submitButton) return;

    contactForm.addEventListener('submit', () => {
        if (!contactForm.checkValidity()) return;

        submitButton.disabled = true;
        submitButton.querySelector('span').textContent = 'Sending...';
    });
});

