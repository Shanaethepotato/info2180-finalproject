<?php
require_once __DIR__ . '/../includes/auth.php';
requires_login();
require_once __DIR__ . '/../config.php';
header('Cache-Control: no-store');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(400);
    echo '<p class="contact-error">Invalid contact ID.</p>';
    exit;
}
$db = get_db();

$stmt = $db->prepare("SELECT * FROM Contacts WHERE id = ?");
$stmt->execute([$id]);
$contact = $stmt->fetch();
if (!$contact) {
    http_response_code(404);
    echo '<p class="contact-error">Sorry, that contact could not be found.</p>';
    exit;
}

$assignedName = 'Unassigned';
$stmt = $db->prepare("SELECT firstname, lastname FROM Users WHERE id = ?");
$stmt->execute([$contact['assigned_to']]);
$assigned = $stmt->fetch();
if ($assigned) $assignedName = $assigned['firstname'] . ' ' . $assigned['lastname'];

$stmt = $db->prepare("SELECT firstname, lastname FROM Users WHERE id = ?");
$stmt->execute([$contact['created_by']]);
$creator = $stmt->fetch();
$creatorName = $creator ? $creator['firstname'] . ' ' . $creator['lastname'] : 'Unknown';
$stmt = $db->prepare(
    "SELECT Notes.comment, Notes.created_at, Users.firstname, Users.lastname
     FROM Notes JOIN Users ON Users.id = Notes.created_by
     WHERE Notes.contact_id = ? ORDER BY Notes.created_at DESC, Notes.id DESC"
);
$stmt->execute([$id]);
$notes = $stmt->fetchAll();

function check($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}
?>
<div class="contact-details">
    <a href="views/home.php" data-page="views/home.php">Back to Dashboard</a>
    <div class="contact-header">
        <div>
            <h1><?= check($contact['title'] . ' ' . $contact['firstname'] . ' ' . $contact['lastname']) ?></h1>
            <p class="small-text">Created on <?= check($contact['created_at']) ?> by <?= check($creatorName) ?></p>
            <p class="small-text">Updated on <?= check($contact['updated_at']) ?></p>
        </div>
        <div>
            <button type="button" class="assign-button" onclick="assignToMe(<?= (int) $id ?>)">Assign to me</button>
            <button type="button" class="switch-button" onclick="switchType(<?= (int) $id ?>)">Switch type</button>
        </div>
    </div>
    <p id="contact-action-message" class="form-message error" role="status"></p>
    <div class="details-area">
        <div><p class="label">Email</p><p><?= check($contact['email']) ?></p></div>
        <div><p class="label">Telephone</p><p><?= check($contact['telephone']) ?></p></div>
        <div><p class="label">Company</p><p><?= check($contact['company']) ?></p></div>
        <div><p class="label">Assigned To</p><p><?= check($assignedName) ?></p></div>
        <div><p class="label">Type</p><p><?= check($contact['type']) ?></p></div>
    </div>
    <div class="notes-area">
        <h2>Notes</h2>
        <?php if (!$notes): ?><p>No notes yet.</p><?php endif; ?>
        <?php foreach ($notes as $n): ?>
            <div class="note">
                <p class="note-author"><?= check($n['firstname'] . ' ' . $n['lastname']) ?></p>
                <p class="note-comment"><?= check($n['comment']) ?></p>
                <p class="small-text"><?= check($n['created_at']) ?></p>
            </div>
        <?php endforeach; ?>
        <div class="add-note">
            <label class="label" for="note-text">Add a note about <?= check($contact['firstname']) ?></label>
            <textarea id="note-text" placeholder="Enter details here" maxlength="10000"></textarea>
            <button type="button" class="note-button" onclick="addNote(<?= (int) $id ?>)">Add Note</button>
        </div>
    </div>
</div>
