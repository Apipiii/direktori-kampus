
document.addEventListener('DOMContentLoaded', function () {

    // Animasi saat halaman dimuat
    document.body.classList.add('page-loaded');

    // Animasi elemen ketika masuk layar
    const elements = document.querySelectorAll(
        '.hero-copy, .hero-side, .room-card, ' +
        '.building-row, .form-panel, .admin-table-wrap, ' +
        '.login-card, .section-heading'
    );

    elements.forEach(function (element) {
        element.classList.add('reveal');
    });

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12
    });

    elements.forEach(function (element) {
        observer.observe(element);
    });

    // Animasi kartu dengan jeda bertahap
    document.querySelectorAll('.room-card').forEach(function (card, index) {
        card.style.transitionDelay = (index * 80) + 'ms';
    });

    // Tampilkan atau sembunyikan password
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    if (togglePassword && password) {
        togglePassword.addEventListener('click', function () {
            const isPassword = password.type === 'password';

            password.type = isPassword ? 'text' : 'password';
            togglePassword.textContent = isPassword ? 'Sembunyikan' : 'Lihat';
        });
    }

    // Konfirmasi sebelum logout
    document.querySelectorAll('.nav-logout').forEach(function (button) {
        button.addEventListener('click', function (event) {
            if (!confirm('Yakin ingin keluar dari dashboard?')) {
                event.preventDefault();
            }
        });
    });

// NAVBAR SCROLL EFFECT
const header = document.querySelector('header');

if (header) {
    window.addEventListener('scroll', function () {
        if (window.scrollY > 30) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }, { passive: true });
}

// SCROLL REVEAL ANIMATION

const revealElements = document.querySelectorAll(
    '.room-card, .building-row, .section-heading, ' +
    '.form-panel, .admin-table-wrap'
);

const revealObserver = new IntersectionObserver(
    function (entries, observer) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {

                entry.target.classList.add('show');

                observer.unobserve(entry.target);

            }

        });

    },
    {
        threshold: 0.15,
        rootMargin: '0px 0px -40px 0px'
    }
);

revealElements.forEach(function (element, index) {

    element.classList.add('reveal');

    element.style.transitionDelay =
        (index % 4) * 100 + 'ms';

    revealObserver.observe(element);

});

/* KONFIRMASI HAPUS DATA */

window.confirmDelete = function(button) {

    const form = button.closest('.delete-form');

    if (!form) return;

    const confirmed = window.confirm(
        'Apakah kamu yakin ingin menghapus data ini?'
    );

    if (confirmed) {
        form.submit();
    }

};

});
