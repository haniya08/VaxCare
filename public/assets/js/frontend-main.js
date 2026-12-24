
/* VaxCare Landing Page - Frontend Behaviours */

(function () {
    'use strict';

    /* ---------- Header Shadow on Scroll ---------- */

    var header = document.getElementById('siteHeader');

    function onScroll() {
        if (header) {
            header.classList.toggle('scrolled', window.scrollY > 8);
        }
    }

    if (header) {
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }


    /* ---------- Mobile Navigation ---------- */

    var toggle = document.getElementById('navToggle');
    var menu = document.getElementById('navMenu');

    function setMenu(open) {
        if (!menu || !toggle) return;

        menu.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', String(open));
    }

    if (toggle && menu) {

        toggle.addEventListener('click', function () {
            var isOpen = toggle.getAttribute('aria-expanded') === 'true';
            setMenu(!isOpen);
        });

        menu.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                setMenu(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setMenu(false);
                toggle.focus();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 960) {
                setMenu(false);
            }
        });
    }


    /* ---------- Active Navigation Link ---------- */

    var links = document.querySelectorAll('.nav-links a');

    var sections = ['home', 'about', 'contact']
        .map(function (id) {
            return document.getElementById(id);
        })
        .filter(Boolean);

    if ('IntersectionObserver' in window && sections.length > 0) {

        var observer = new IntersectionObserver(function (entries) {

            entries.forEach(function (entry) {

                if (!entry.isIntersecting) return;

                links.forEach(function (link) {
                    link.classList.toggle(
                        'active',
                        link.getAttribute('href') === '#' + entry.target.id
                    );
                });

            });

        }, {
            rootMargin: '-45% 0px -50% 0px'
        });

        sections.forEach(function (section) {
            observer.observe(section);
        });
    }


    /* ---------- Contact Form Validation ---------- */

    var form = document.getElementById('contactForm');
    var note = document.getElementById('formNote');

    var rules = {

        name: function (value) {
            return value.trim().length >= 2
                ? ''
                : 'Enter your full name.';
        },

        email: function (value) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim())
                ? ''
                : 'Enter a valid email address.';
        },

        subject: function (value) {
            return value.trim().length >= 3
                ? ''
                : 'Enter a subject.';
        },

        message: function (value) {
            return value.trim().length >= 10
                ? ''
                : 'Write a message of at least 10 characters.';
        }

    };


    /* ---------- Validate Individual Fields ---------- */

    function validateField(input) {

        if (!input || !rules[input.name]) return true;

        var errorMessage = rules[input.name](input.value);
        var field = input.closest('.field');
        var errorElement = document.getElementById(input.id + '-error');

        if (field) {
            field.classList.toggle('invalid', !!errorMessage);
        }

        input.setAttribute(
            'aria-invalid',
            errorMessage ? 'true' : 'false'
        );

        if (errorElement) {
            errorElement.textContent = errorMessage;
        }

        return !errorMessage;
    }


    /* ---------- Contact Form Events ---------- */

    if (form) {

        // Validate fields when the user leaves them.
        Object.keys(rules).forEach(function (name) {

            var input = form.elements[name];

            if (!input) return;

            input.addEventListener('blur', function () {
                validateField(input);
            });

            input.addEventListener('input', function () {

                var field = input.closest('.field');

                if (field && field.classList.contains('invalid')) {
                    validateField(input);
                }

            });

        });


        // Validate the complete form before submission.
        form.addEventListener('submit', function (event) {

            if (note) {
                note.className = 'form-note';
                note.textContent = '';
            }

            var firstInvalid = null;

            Object.keys(rules).forEach(function (name) {

                var input = form.elements[name];

                if (!validateField(input) && !firstInvalid) {
                    firstInvalid = input;
                }

            });


            // Stop submission if any field is invalid.
            if (firstInvalid) {

                event.preventDefault();

                firstInvalid.focus();

                if (note) {
                    note.textContent = 'Please fix the highlighted fields.';
                }

                return;
            }


            // Valid form: allow FormSubmit to process the submission.
            if (note) {
                note.textContent = 'Sending your message...';
            }

        });

    }


    /* ---------- Footer Year ---------- */

    var year = document.getElementById('year');

    if (year) {
        year.textContent = new Date().getFullYear();
    }

})();
