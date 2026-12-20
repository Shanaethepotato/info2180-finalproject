const form = document.querySelector('#contact-from');

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const response = await fetch('create_contact.php', {
        method: 'POST',
        body: new FormData(form)
    });

    const result = await response.json();
    document.querySelector('#form-message').textContent = result.message;

    if (result.success) form.reset();
});