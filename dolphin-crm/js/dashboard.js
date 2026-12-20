(function () {
    "use strict";

    function initDashboard(root = document) {
        const dashboard = root.matches && root.matches("[data-dashboard]")
            ? root
            : root.querySelector("[data-dashboard]");

        if (!dashboard || dashboard.dataset.initialized === "true") {
            return;
        }

        dashboard.dataset.initialized = "true";
        const rows = dashboard.querySelector("[data-contact-rows]");
        const status = dashboard.querySelector("[data-dashboard-status]");
        const filters = dashboard.querySelectorAll("[data-filter]");
        let latestRequest = 0;

        function showMessage(message) {
            rows.replaceChildren();
            const row = document.createElement("tr");
            const cell = document.createElement("td");
            cell.colSpan = 5;
            cell.className = "crm-empty";
            cell.textContent = message;
            row.appendChild(cell);
            rows.appendChild(row);
        }

        function addCell(row, value) {
            const cell = document.createElement("td");
            cell.textContent = value || "";
            row.appendChild(cell);
            return cell;
        }

        function makeDetailsLink(contact, label) {
            const link = document.createElement("a");
            const url = new URL(dashboard.dataset.detailsUrl, document.baseURI);
            url.searchParams.set("id", contact.id);
            link.href = url.href;
            link.dataset.page = "contact-details";
            link.dataset.contactId = String(contact.id);
            link.textContent = label;
            return link;
        }

        function renderContacts(contacts) {
            rows.replaceChildren();

            if (contacts.length === 0) {
                showMessage("No contacts match this filter.");
                return;
            }

            contacts.forEach(contact => {
                const row = document.createElement("tr");
                const fullName = [contact.title, contact.firstname, contact.lastname]
                    .filter(Boolean).join(" ");

                const nameCell = addCell(row, "");
                const nameLink = makeDetailsLink(contact, fullName);
                nameLink.className = "crm-name-link";
                nameCell.appendChild(nameLink);

                addCell(row, contact.email);
                addCell(row, contact.company);

                const typeCell = addCell(row, "");
                const badge = document.createElement("span");
                badge.className = "crm-type";
                if (contact.type === "Sales Lead") {
                    badge.classList.add("crm-type-sales");
                } else if (contact.type === "Support") {
                    badge.classList.add("crm-type-support");
                }
                badge.textContent = contact.type;
                typeCell.appendChild(badge);

                const actionCell = addCell(row, "");
                const viewLink = makeDetailsLink(contact, "View");
                viewLink.setAttribute("aria-label", "View " + fullName);
                actionCell.appendChild(viewLink);
                rows.appendChild(row);
            });
        }

        async function loadContacts(filter) {
            const request = ++latestRequest;

            filters.forEach(button => {
                button.setAttribute("aria-pressed", String(button.dataset.filter === filter));
            });

            status.textContent = "Loading contacts...";
            showMessage("Loading contacts...");

            try {
                const url = new URL(dashboard.dataset.contactsUrl, document.baseURI);
                url.searchParams.set("filter", filter);

                const response = await fetch(url, {
                    credentials: "same-origin",
                    headers: { "Accept": "application/json" },
                    cache: "no-store"
                });

                if (response.status === 401) {
                    throw new Error("Your session has expired. Please log in again.");
                }

                const result = await response.json();

                if (!response.ok || !result.success || !Array.isArray(result.data)) {
                    throw new Error(result.message || "Unable to load contacts.");
                }

                if (request !== latestRequest || !dashboard.isConnected) {
                    return;
                }

                renderContacts(result.data);
                status.textContent = "";
            } catch (error) {
                if (request !== latestRequest || !dashboard.isConnected) {
                    return;
                }

                showMessage("Contacts could not be loaded.");
                status.textContent = error.message;
            }
        }

        filters.forEach(button => {
            button.addEventListener("click", () => loadContacts(button.dataset.filter));
        });

        loadContacts("all");
    }

    window.initDashboard = initDashboard;

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", () => initDashboard());
    } else {
        initDashboard();
    }
})();
