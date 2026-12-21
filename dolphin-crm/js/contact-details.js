// loads the details page into the content area
function loadContact(id) {
    fetch('views/contact-details.php?id=' + id)
        .then(function (response) {
            return response.text();
        })
        .then(function (html) {
            document.getElementById('content').innerHTML = html;
        });
}

function assignToMe(id) {
    fetch('api/assign-contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id
    }).then(function () {
        loadContact(id);
    });
}

function switchType(id) {
    fetch('api/switch-type.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id
    }).then(function () {
        loadContact(id);
    });
}

function addNote(id) {
    var comment = document.getElementById('note-text').value;

    if (comment.trim() == '') {
        alert('Please enter a note.');
        return;
    }

    fetch('api/add-note.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id + '&comment=' + encodeURIComponent(comment)}).then(function () {
        loadContact(id);
    });
}