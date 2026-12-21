// Shared AJAX navigation, forms and user list.
let latestPageRequest = 0;

function updateNavigation(url) {
    const current = new URL(url, document.baseURI);
    document.querySelectorAll('#sidebar [data-page]').forEach(function (link) {
        const destination = new URL(link.dataset.page, document.baseURI);
        link.classList.toggle('active', destination.pathname === current.pathname);
    });
}

async function loadPage(url) {
    const content = document.getElementById('content');
    const request = ++latestPageRequest;
    try {
        const response = await fetch(url, { credentials: 'same-origin', cache: 'no-store' });
        if (request !== latestPageRequest) return;
        if (response.status === 401) {
            window.location.href = 'index.php';
            return;
        }
        if (!response.ok) throw new Error('Could not load page (HTTP ' + response.status + ').');
        const data = await response.text();
        if (request !== latestPageRequest) return;
        content.innerHTML = data;
        window.currentPage = url;
        updateNavigation(url);

        if (typeof window.initDashboard === 'function') {
            window.initDashboard(content);
        }
        if (content.querySelector('#users-body')) initUsers(content);
    } catch (error) {
        if (request !== latestPageRequest) return;
        console.error(error);
        content.replaceChildren();
        const message = document.createElement('p');
        message.className = 'form-message error';
        message.textContent = error.message || 'Could not load this page.';
        content.appendChild(message);
    }
}

async function readJSON(response) {
    if (response.status === 401) {
        window.location.href = 'index.php';
        return { success: false, message: 'Please log in.' };
    }
    try {
        const result = await response.json();
        if (!response.ok) result.success = false;
        return result;
    } catch (error) {
        console.error(error);
        return { success: false, message: 'Server returned an invalid response (HTTP ' + response.status + ').' };
    }
}

async function postForm(url, data) {
    let body = data;
    if (!(data instanceof FormData)) {
        body = new FormData();
        for (const key in data) body.append(key, data[key]);
    }
    return readJSON(await fetch(url, { method: 'POST', body: body, credentials: 'same-origin' }));
}

async function getJSON(url) {
    return readJSON(await fetch(url, { credentials: 'same-origin', cache: 'no-store' }));
}

function showMessage(form, text, isSuccess) {
    let box = form.querySelector('.form-message');
    if (!box) {
        box = document.createElement('div');
        box.setAttribute('role', 'status');
        form.prepend(box);
    }
    box.className = 'form-message ' + (isSuccess ? 'success' : 'error');
    box.textContent = text;
}

async function initUsers(root) {
    const body = root.querySelector('#users-body');
    if (!body) return;
    function status(text) {
        body.replaceChildren();
        const row = body.insertRow();
        const cell = row.insertCell();
        cell.colSpan = 4;
        cell.textContent = text;
    }
    try {
        const result = await getJSON('api/list_users.php');
        if (!body.isConnected) return;
        if (!result.success || !Array.isArray(result.data)) {
            status(result.message || 'Could not load users.');
            return;
        }
        if (!result.data.length) {
            status('No users found.');
            return;
        }
        body.replaceChildren();
        result.data.forEach(function (user) {
            const row = body.insertRow();
            [user.firstname + ' ' + user.lastname, user.email, user.role, user.created_at].forEach(function (value) {
                row.insertCell().textContent = value || '';
            });
        });
    } catch (error) {
        if (body.isConnected) status('Could not load users.');
        console.error(error);
    }
}

document.addEventListener('click', async function (event) {
    const link = event.target.closest('[data-page]');
    if (link) {
        event.preventDefault();
        loadPage(link.getAttribute('data-page'));
        return;
    }
    if (event.target.closest('#logout-link')) {
        event.preventDefault();
        try {
            const result = await postForm('api/logout.php', {});
            if (result.success) window.location.href = 'index.php';
            else alert(result.message || 'Unable to log out.');
        } catch (error) { alert('Unable to log out.'); }
        return;
    }
    const button = event.target.closest('[data-post]');
    if (button) {
        event.preventDefault();
        try {
            const fields = JSON.parse(button.getAttribute('data-fields') || '{}');
            const result = await postForm(button.getAttribute('data-post'), fields);
            if (result.success) loadPage(window.currentPage);
            else alert(result.message || 'Request failed.');
        } catch (error) { alert('Request failed.'); }
    }
});

document.addEventListener('submit', async function (event) {
    const form = event.target.closest('form[data-ajax]');
    if (!form) return;
    event.preventDefault();
    const submit = form.querySelector('[type="submit"]');
    if (submit) submit.disabled = true;
    try {
        const result = await postForm(form.getAttribute('action'), new FormData(form));
        if (!form.isConnected) return;
        const extra = result.data || {};
        if (!result.success) {
            const errors = extra.errors;
            const detail = errors ? Object.values(errors).join(' ') : '';
            showMessage(form, [result.message || 'Request failed.', detail].filter(Boolean).join(' '), false);
            return;
        }
        if (extra.redirect_url) window.location.href = extra.redirect_url;
        else if (extra.redirect_page) loadPage(extra.redirect_page);
        else if (extra.reload) loadPage(window.currentPage);
        else {
            if (form.hasAttribute('data-reset')) form.reset();
            showMessage(form, result.message || 'Saved successfully.', true);
        }
    } catch (error) {
        if (form.isConnected) showMessage(form, 'Could not submit the form. Please try again.', false);
        console.error(error);
    } finally {
        if (submit) submit.disabled = false;
    }
});
