<dialog id="deleteModal">
    <div class="modal">
        <div class="modal-heading-container">
            <span class="delete-modal-heading-text">
                <h2>Delete Contact</h2>
            </span>
        </div>

        <div class="delete-modal-form">
            <div class="delete-modal-msg-text">

            </div>
            <form action="contact-features/delete.php" method="POST">
                <input type="hidden" name="id" placeholder="Name">

                <div class="buttons-container">
                    <button class="actions-button" type="submit">Delete Contact</button>
                
                    <button class="close-button" type="button"
                        onclick="document.getElementById('deleteModal').close()">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</dialog>