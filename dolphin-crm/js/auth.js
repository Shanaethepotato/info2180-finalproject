const loginForm = document.getElementById('login-form');
const loginMessage = document.getElementById('login-message');

if (loginForm) {
    loginForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        const button = loginForm.querySelector('button[type="submit"]');
        button.disabled = true;
        loginMessage.textContent = '';
        try {
            const response = await fetch(loginForm.action, {
                method: 'POST',
                body: new FormData(loginForm),
                credentials: 'same-origin'
            });
            const result = await response.json();
            if (response.ok && result.success) {
                window.location.href = 'dashboard.php';
            } else {
                loginMessage.textContent = result.message || 'Unable to log in.';
            }
        } catch (error) {
            loginMessage.textContent = 'Unable to log in. Check your server and try again.';
            console.error(error);
        } finally {
            button.disabled = false;
        }
    });
}
