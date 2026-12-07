var employnameError = document.getElementById('employ_name_error');
var tasktitleError = document.getElementById('task_title_error');
var taskdescriptionError = document.getElementById('task_description_error');
var submitError = document.getElementById('submit_error');

function validateEmployName() {
    var employee = document.getElementById('input_employ_name').value;

    if (employee.length == 0) {
        employnameError.innerHTML = 'Employe Name is Required';
        return false;
    }
    employnameError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateTaskTitle() {
    var title = document.getElementById('input_task_title').value;

    if (title.length == 0) {
        tasktitleError.innerHTML = 'Task Title is Required';
        return false;
    }
    tasktitleError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateTaskDescription() {
    taskdescriptionError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateForm() {
    if (!validateEmployName() || !validateTaskTitle() || !validateTaskDescription()) {
        submitError.style.display = 'block';
        submitError.innerHTML = 'Please Fix Input Filed than Submit';
        setTimeout(function() { submitError.style.display = 'none'; }, 3000);
        return false;
    }
}