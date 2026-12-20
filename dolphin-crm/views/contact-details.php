<?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    
    require_once __DIR__ . '/../config.php';
    require_once __DIR__ . '/../includes/auth.php';
    requires_login();

    header('Cache-Control: no-store');

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $db = get_db();

    //get contact
    $stmt = $db->prepare("SELECT * FROM Contacts WHERE id = ?");
    $stmt->execute([$id]);
    $contact = $stmt->fetch();

    if (!$contact) {
        echo '<p class="contact-error">Sorry, that contact could not be found.</p>';
        exit;
    }

    //get name of the user the contact is assigned to
    $assignedName = 'Unassigned';
    $stmt = $db->prepare("SELECT firstname, lastname FROM Users WHERE id = ?");
    $stmt->execute([$contact['assigned_to']]);
    $assigned = $stmt->fetch();
    if ($assigned) {
        $assignedName = $assigned['firstname'] . ' ' . $assigned['lastname'];
    }

    //get the name of the user it is created by
    $stmt = $db->prepare("SELECT firstname, lastname FROM Users WHERE id = ?");
    $stmt->execute([$contact['created_by']]);
    $creator = $stmt->fetch();

    // get the notes
    $stmt = $db->prepare(
        "SELECT Notes.comment, Notes.created_at, Users.firstname, Users.lastname
        FROM Notes
        JOIN Users ON Users.id = Notes.created_by
        WHERE Notes.contact_id = ?");

        $stmt->execute([$id]);
        $notes = $stmt->fetchAll();

    function check($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }

?>

<div class="contact-details">

    <div class = "contact-header">

        <div>

            <h1><?php echo check($contact['title'] . ' ' . $contact['firstname'] . ' ' . $contact['lastname']); ?></h1>
            <p class="small-text">Created on <?php echo $contact['created_at']; ?> by <?php echo check($creator['firstname'] . ' ' . $creator['lastname']); ?></p>
            <p class="small-text">Updated on <?php echo $contact['updated_at']; ?></p>
        
        </div>

        <div>
            <button class="assign-button" onclick="assignToMe(<?php echo $id; ?>)">Assign to me</button>
            <button class="switch-button" onclick="switchType(<?php echo $id; ?>)">Switch type</button>
        </div>
    </div>

    <div class = "details-area">

        <div>
            <p class="label">Email</p>
            <p><?php echo check($contact['email']); ?></p>
        </div>

        <div>
            <p class="label">Telephone</p>
            <p><?php echo check($contact['telephone']); ?></p>
        </div>

        <div>
            <p class="label">Company</p>
            <p><?php echo check($contact['company']); ?></p>
        </div>

        <div>
            <p class="label">Assigned To</p>
            <p><?php echo check($assignedName); ?></p>
        </div>

    </div>

    <div class="notes-area">

        <h2>Notes</h2>

        <?php foreach ($notes as $n): ?>
            <div class="note">
                <p class="note-author"><?php echo check($n['firstname'] . ' ' . $n['lastname']); ?></p>
                <p><?php echo check($n['comment']); ?></p>
                <p class="small-text"><?php echo $n['created_at']; ?></p>

            </div>
        <?php endforeach; ?>

        <div class="add-note">
            <p class="label">Add a note about <?php echo check($contact['firstname']); ?></p>
            <textarea id="note-text" placeholder="Enter details here"></textarea>
            <button class="note-button" onclick="addNote(<?php echo $id; ?>)">Add Note</button>
        </div>

    </div>
</div>
