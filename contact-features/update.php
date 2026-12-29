<dialog id="updateModal">
    <div class="modal">
        <div class="modal-heading-container">
            <span class="update-modal-heading-text">
                <h2>Update Contact</h2>
            </span>
        </div>

        <div class="update-modal-form">
            <form action="contact-features/update.php" method="POST">
                <input type="text" name="name" placeholder="Name">
                <input type="text" name="surname" placeholder="Surname">
                <input type="email" name="email" placeholder="Email Address">
                <input type="text" name="home_address" placeholder="Home Address">
                <input type="number" name="cell" placeholder="Cell">
                <input type="text" name="department" placeholder="Department">
                <input type="text" name="company" placeholder="Company">

                <div class="buttons-container">
                    <button class="actions-button" type="submit">Update Contact</button>
                
                    <button class="close-button" type="button"
                        onclick="document.getElementById('updateModal').close()">
                        Close
                    </button>
                </div>
            </form>
        </div>
    </div>
</dialog>