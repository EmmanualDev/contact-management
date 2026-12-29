<dialog id="addModal">
    <div class="modal">
        <div class="modal-heading-container">
            <span class="add-modal-heading-text">
                <h2>Add Contacts</h2>
            </span>
        </div>

        <div >
            <div class="add-modal-form">
                <form action="" method="">
                    <input type="text" name="name" placeholder="Name">
                    <input type="text" name="surname" placeholder="Surname">
                    <input type="email" name="email" placeholder="Email Address">
                    <input type="text" name="home_address" placeholder="Home Address">
                    <input type="number" name="cell" placeholder="Cell">
                    <input type="text" name="department" placeholder="Department">
                    <input type="text" name="company" placeholder="Company">

                    <button type="submit">Save Contact</button>
                    <button type="button"
                        onclick="document.getElementById('addModal').close()">
                        Close
                    </button>
                </form>
            </div>
        </div>
    </div>
</dialog>