// js/contact.js
document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contact-form');
    const formMessage = document.getElementById('form-message');

    if (!contactForm) return;

    contactForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Get button and change state
        const submitBtn = contactForm.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn.textContent;
        submitBtn.textContent = 'Sending...';
        submitBtn.disabled = true;

        const formData = new FormData(contactForm);

        try {
            const response = await fetch('php/contact.php', {
                method: 'POST',
                body: formData
            });

            // If the server returns valid JSON
            const result = await response.json();

            formMessage.style.display = 'block';
            formMessage.className = result.status === 'success' ? 'msg-success' : 'msg-error';
            formMessage.textContent = result.message;

            if (result.status === 'success') {
                contactForm.reset();
            }

        } catch (error) {
            console.error('Error submitting form:', error);
            formMessage.style.display = 'block';
            formMessage.className = 'msg-error';
            formMessage.textContent = 'A network error occurred. Please try again later.';
        } finally {
            submitBtn.textContent = originalBtnText;
            submitBtn.disabled = false;
        }
    });
});
