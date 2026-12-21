<?php
require_once __DIR__ . '/../includes/auth.php';
requires_login();
header('Cache-Control: no-store');
?>

<section class="crm-dashboard" data-dashboard
         data-contacts-url="api/contacts-list.php"
         data-details-url="views/contact-details.php">
    <div class="crm-dashboard-header">
        <h1>Dashboard</h1>
        <a class="crm-add-contact" href="views/new_contact.php" data-page="views/new_contact.php">
            + Add Contact
        </a>
    </div>

    <div class="crm-dashboard-card">
        <div class="crm-filters" aria-label="Filter contacts">
            <strong>Filter By:</strong>
            <button type="button" data-filter="all" aria-pressed="true">All</button>
            <button type="button" data-filter="sales" aria-pressed="false">Sales Leads</button>
            <button type="button" data-filter="support" aria-pressed="false">Support</button>
            <button type="button" data-filter="assigned" aria-pressed="false">Assigned to Me</button>
        </div>

        <p class="crm-dashboard-status" data-dashboard-status role="status"></p>

        <div class="crm-table-wrap">
            <table class="crm-contacts-table">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Company</th>
                        <th scope="col">Type</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody data-contact-rows>
                    <tr><td colspan="5" class="crm-empty">Loading contacts...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
