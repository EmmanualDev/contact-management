<dialog id="updateModal">
    <div class="modal">
        <div class="modal-heading-container">
            <span class="update-modal-heading-text">
                <h2>Update Contact</h2>
            </span>
        </div>

        <div class="update-modal-form">
            <form action="contact-features/update.php" method="POST">
                <input type="hidden" name="id" id="update-id">
                
                <input type="text" name="name" id="update-name" placeholder="Name">
                <input type="text" name="surname" id="update-surname" placeholder="Surname">
                <input type="email" name="email" id="update-email" placeholder="Email Address">
                <input type="text" name="home_address" id="update-home_address" placeholder="Home Address">
                <input type="number" name="cell" id="update-cell" placeholder="Cell">
                <input type="text" name="department" id="update-department" placeholder="Department">
                <input type="text" name="company" id="update-company" placeholder="Company">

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