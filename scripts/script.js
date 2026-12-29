function openUpdateModal(button) {

    // GETTING DATA FROM BUTTON
    const id = button.dataset.id;
    const name = button.dataset.name;
    const surname = button.dataset.surname;
    const email = button.dataset.email;
    const home_address = button.dataset.home_address;
    const cell = button.dataset.cell;
    const department = button.dataset.department;
    const company = button.dataset.company;

    // POPULATING INPUT FIELDS
    document.getElementById('update-id').value = id;
    document.getElementById('update-name').value = name;
    document.getElementById('update-surname').value = surname;
    document.getElementById('update-email').value = email;
    document.getElementById('update-home_address').value = home_address;
    document.getElementById('update-cell').value = cell;
    document.getElementById('update-department').value = department;
    document.getElementById('update-company').value = company;

    // OPEN MODAL
    document.getElementById('updateModal').showModal();
}