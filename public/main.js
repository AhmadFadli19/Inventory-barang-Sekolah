var sidebar = document.getElementById('sidebar');

function sidebarToggle() {
    if (sidebar.style.display === "none") {
        sidebar.style.display = "block";
    } else {
        sidebar.style.display = "none";
    }
}

var profileDropdown = document.getElementById('ProfileDropDown');

function profileToggle() {
    if (profileDropdown.style.display === "none") {
        profileDropdown.style.display = "block";
    } else {
        profileDropdown.style.display = "none";
    }
}


/**
 * ### Modals ###
 */

function toggleModal(action, elem_trigger)
{
    elem_trigger.addEventListener('click', function () {
        if (action == 'add') {
            let modal_id = this.dataset.modal;
            document.getElementById(`${modal_id}`).classList.add('modal-is-open');
        } else {
            // Automaticlly get the opned modal ID
            let modal_id = elem_trigger.closest('.modal-wrapper').getAttribute('id');
            document.getElementById(`${modal_id}`).classList.remove('modal-is-open');
        }
    });
}


// Check if there is modals on the page
if (document.querySelector('.modal-wrapper'))
{
    // Open the modal
    document.querySelectorAll('.modal-trigger').forEach(btn => {
        toggleModal('add', btn);
    });
    
    // close the modal
    document.querySelectorAll('.close-modal').forEach(btn => {
        toggleModal('remove', btn);
    });
}

const toggleSwitch = document.getElementById("toggleSwitch");
const actionCells = document.querySelectorAll(".action-cell");

toggleSwitch.addEventListener("change", function () {
    actionCells.forEach((cell) => {
        const id = cell.dataset.id; // Get the id from the data attribute
        if (this.checked) {
            cell.dataset.originalContent = cell.innerHTML;
            cell.innerHTML = `<input class="fa fa-printbg-black cursor-pointer rounded p-1 mx-1 text-white" type="checkbox" name="selected_siswa[]" value="{{ $data->id }}">`;
        } else {
            if (cell.dataset.originalContent) {
                cell.innerHTML = cell.dataset.originalContent;
            }
        }
    });
});

document.addEventListener("DOMContentLoaded", () => {
    // Ensure correct modal is triggered by checking the correct attribute or ID
    document.querySelectorAll(".modal-trigger").forEach((trigger) => {
        trigger.addEventListener("click", function (event) {
            const modalId = this.getAttribute("data-modal");
            // Open the corresponding modal
            document.getElementById(modalId).classList.remove("hidden");
        });
    });
});