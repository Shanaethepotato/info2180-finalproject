async function loadPage(url) {
    const content = document.getElementById("content");
    try {
        const response = await fetch(url);

        if (response.status === 401) {
            window.location.href = 'index.php';
            return;
        }

        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }

        const data = await response.text();
        content.innerHTML = data;
        if (window.initDashboard) { window.initDashboard(content); }
        window.currentPage = url;
        document.querySelectorAll('#sidebar .nav-link').forEach(function(link) {
            link.classList.toggle('active', link.getAttribute('data-page') === url);
        });
    } catch (error) {
        console.error('fetch failed:', error);
        content.innerHTML = '<div class="form-message error">Could not load this page</div>'
    }
}

async function postForm(url, data) {

    let body = data;
    if (!(data instanceof FormData)) {
        body = new FormData();
        for (const key in data) {
            body.append(key, data[key]);
        }
    }
    const response = await fetch(url, { method: 'POST', body: body });

    if (response.status === 401) {
        window.location.href = 'index.php';
        return { success: false, message: 'Please log in.' };
    }
    return await response.json();

}

async function getJSON(url) {
    const response = await fetch(url);
    return await response.json();
}

function showMessage(form, text, isSuccess) {
    let box = form.querySelector('.form-message');
    if (!box) {
        box = document.createElement('div');
        form.prepend(box);
    }
    box.className = 'form-message ' + (isSuccess ? 'success' : 'error');
    box.textContent = text;
}

document.addEventListener('click', async function(event) {
    const navLink = event.target.closest('[data-page]');
    if (navLink) {
        event.preventDefault();
        loadPage(navLink.getAttribute('data-page'));
        return;
    }

    if (event.target.closest('#logout-link')) {
        event.preventDefault();
        await postForm('api/logout.php', {});
        window.location.href = 'index.php';
        return;
    }

    const button = event.target.closest('[data-post]');
    if (button) {
        event.preventDefault();
        const fields = JSON.parse(button.getAttribute('data-fields') || '{}');
        const result = await postForm(button.getAttribute('data-post'), fields);
        if (result.success) {
            loadPage(window.currentPage);
        } else {
            alert(result.message);
        }
    }
});

document.addEventListener('submit', async function(event) {
    const form = event.target.closest('form[data-ajax]');
    if (!form) return;
    event.preventDefault();

    const result = await postForm(form.getAttribute('action'), new FormData(form));
    const extra = result.data || {};

    if (!result.success) {
        showMessage(form, result.message, false);
        return;
    }

    if (extra.redirect_url) {
        window.location.href = extra.redirect_url;
    } else if (extra.redirect_page) {
        loadPage(extra.redirect_page);
    } else if (extra.reload) {
        loadPage(window.currentPage);
    } else {
        showMessage(form, result.message, true);
        if (form.hasAttribute('data-reset')) form.reset();
    }
});