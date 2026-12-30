
// =========================
// UPDATE CONTACT MODAL
// =========================

function openUpdateModal(button) {

    const id = button.dataset.id;
    const name = button.dataset.name;
    const surname = button.dataset.surname;
    const email = button.dataset.email;
    const home_address = button.dataset.home_address;
    const cell = button.dataset.cell;
    const department = button.dataset.department;
    const company = button.dataset.company;

    document.getElementById('update-id').value = id;
    document.getElementById('update-name').value = name;
    document.getElementById('update-surname').value = surname;
    document.getElementById('update-email').value = email;
    document.getElementById('update-home_address').value = home_address;
    document.getElementById('update-cell').value = cell;
    document.getElementById('update-department').value = department;
    document.getElementById('update-company').value = company;

    document.getElementById('updateModal').showModal();
}


// =========================
// SEARCH CONTACTS
// =========================

const searchInput = document.getElementById('searchInput');

if (searchInput) {

    searchInput.addEventListener('input', function () {

        const searchValue = this.value;

        fetch(`contact-features/search.php?search=${encodeURIComponent(searchValue)}`)
            .then(response => response.json())
            .then(data => {

                const tableBody = document.getElementById('contactsTableBody');

                if (!tableBody) return;

                tableBody.innerHTML = '';

                data.forEach(contact => {

                    const row = document.createElement('tr');

                    row.innerHTML = `
                        <td>${escapeHTML(contact.name)}</td>
                        <td>${escapeHTML(contact.surname)}</td>
                        <td>${escapeHTML(contact.email)}</td>
                        <td>${escapeHTML(contact.home_address)}</td>
                        <td>${escapeHTML(contact.cell)}</td>
                        <td>${escapeHTML(contact.department)}</td>
                        <td>${escapeHTML(contact.company)}</td>

                        <td>
                            <div class="action-buttons">
                                <div class="update-button">
                                    <button
                                        onclick="openUpdateModal(this)"
                                        data-id="${escapeHTML(contact.id)}"
                                        data-name="${escapeHTML(contact.name)}"
                                        data-surname="${escapeHTML(contact.surname)}"
                                        data-email="${escapeHTML(contact.email)}"
                                        data-home_address="${escapeHTML(contact.home_address)}"
                                        data-cell="${escapeHTML(contact.cell)}"
                                        data-department="${escapeHTML(contact.department)}"
                                        data-company="${escapeHTML(contact.company)}"
                                    >
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                </div>

                                <div class="delete-button">
                                    <button onclick="window.location.href='?page=dashboard&pane=contacts&delete_id=${encodeURIComponent(contact.id)}'">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </div>
                        </td>
                    `;

                    tableBody.appendChild(row);

                });

            })
            .catch(error => console.error('Search error:', error));

    });
}


// =========================
// ESCAPE HTML
// =========================

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}


// =========================
// MOBILE BURGER MENU
// =========================

const burgerMenu = document.getElementById('burgerMenu');
const sidebar = document.getElementById('sidebar');
const mobileOverlay = document.getElementById('mobileOverlay');

if (burgerMenu && sidebar && mobileOverlay) {

    burgerMenu.addEventListener('click', function () {

        document.body.classList.toggle('sidebar-open');

        const isOpen = document.body.classList.contains('sidebar-open');

        burgerMenu.textContent = isOpen ? '✕' : '☰';

        burgerMenu.setAttribute('aria-expanded', isOpen);

        burgerMenu.setAttribute(
            'aria-label',
            isOpen ? 'Close navigation menu' : 'Open navigation menu'
        );

    });

    mobileOverlay.addEventListener('click', closeSidebar);

    sidebar.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeSidebar);
    });

    function closeSidebar() {

        document.body.classList.remove('sidebar-open');

        burgerMenu.textContent = '☰';

        burgerMenu.setAttribute('aria-expanded', 'false');

        burgerMenu.setAttribute('aria-label', 'Open navigation menu');

    }

}
