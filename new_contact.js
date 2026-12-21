const form = document.querySelector('#contact-form');
const message = document.querySelector('#form-message');

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    try{
        const response = await fetch('create_contact.php', {
            method: 'POST',
            body: new FormData(form)
        });
        const result = await response.json();

        message.textContent = result.message;
        if (result.success) form.reset();
    } catch {
        message.textContent = 'Could not submit the form. Please try again.';
    }
});