const form = document.getElementById('contactForm');
const successMessage = document.getElementById('successMessage');

form.addEventListener('submit', function () {
    successMessage.textContent =
        'Submitting your message...';
});