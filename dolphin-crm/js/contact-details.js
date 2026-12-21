// Contact details actions use the same AJAX utilities as the other pages.
function loadContact(id) {
    return loadPage('views/contact-details.php?id=' + encodeURIComponent(id));
}

async function contactAction(endpoint, id, fields, successMessage) {
    const view = document.querySelector('#content .contact-details');
    const status = view ? view.querySelector('#contact-action-message') : null;
    const buttons = view ? Array.from(view.querySelectorAll('button')) : [];
    buttons.forEach(button => { button.disabled = true; });
    try {
        const result = await postForm(endpoint, Object.assign({ id: id }, fields));
        if (!result.success) {
            if (status && status.isConnected) status.textContent = result.message || 'Request failed.';
            else alert(result.message || 'Request failed.');
            return;
        }
        if (view && view.isConnected) {
            await loadContact(id);
            const feedback = document.getElementById('contact-action-message');
            if (feedback) {
                feedback.className = 'form-message success';
                feedback.textContent = result.message || successMessage;
            }
        }
    } catch (error) {
        if (status && status.isConnected) status.textContent = 'Request failed. Please try again.';
        console.error(error);
    } finally {
        buttons.forEach(button => { button.disabled = false; });
    }
}

function assignToMe(id) {
    return contactAction('api/assign-contact.php', id, {}, 'Contact assigned.');
}

function switchType(id) {
    return contactAction('api/switch-type.php', id, {}, 'Contact type updated.');
}

function addNote(id) {
    const field = document.getElementById('note-text');
    const comment = field ? field.value.trim() : '';
    if (!comment) {
        alert('Please enter a note.');
        return;
    }
    return contactAction('api/add-note.php', id, { comment: comment }, 'Note added.');
}
