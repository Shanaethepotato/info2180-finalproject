const form = document.getElementById('login-form');
const message = document.getElementById('login-message');

function showError(text) {
    message.textContent = text;
    message.className = 'message error';
}

if (form) {
    form.addEventListener('submit', async function(event) {
        event.preventDefault();
        message.textContent = '';
        message.className = 'message';

        try {
            const response = await fetch('api/login.php', {
                method: 'POST',
                body: new FormData(form)
            });
            const result = await response.json();

            if (result.success) {
                window.location.href = 'dashboard.php';
            } else {
                showError(result.message);
            }
        } catch (error) {
            console.error('login failed:', error);
            showError('Could not reach the server. Please try again.');
        }
    });
}