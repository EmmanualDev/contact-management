<dialog id="addModal">
    <div class="modal">
        <div class="modal-heading-container">
            <span class="add-modal-heading-text">
                <h2>Add Contact</h2>
            </span>
        </div>

        <div class="add-modal-form">
            <form action="/contact-features/add.php" method="POST">
                <input type="text" name="name" placeholder="Name">
                <input type="text" name="surname" placeholder="Surname">
                <input type="email" name="email" placeholder="Email Address">
                <input type="text" name="home_address" placeholder="Home Address">
                <input type="number" name="cell" placeholder="Cell">
                <input type="text" name="department" placeholder="Department">
                <input type="text" name="company" placeholder="Company">

                <div class="buttons-container">
                    <button class="actions-button" type="submit">Save Contact</button>
                
                    <button class="close-button" type="button"
                        onclick="document.getElementById('addModal').close()">
                        Close
                    </button>
                </div>
            </form>
        </div>
    </div>
</dialog>