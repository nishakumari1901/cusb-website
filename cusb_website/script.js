// script.js
document.addEventListener('DOMContentLoaded', () => {
    // Smooth Scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Mobile Menu Toggle (Simple implementation)
    const burger = document.querySelector('.burger');
    const nav = document.querySelector('.nav-links');

    if(burger) {
        burger.addEventListener('click', () => {
            if (nav.style.display === 'flex') {
                nav.style.display = 'none';
            } else {
                nav.style.display = 'flex';
                nav.style.flexDirection = 'column';
                nav.style.position = 'absolute';
                nav.style.top = '60px';
                nav.style.right = '0';
                nav.style.background = '#003366';
                nav.style.width = '100%';
                nav.style.textAlign = 'center';
                nav.style.padding = '20px';
            }
        });
    }
});