var tenderidError = document.getElementById('tender_id_error');
var referencenoError = document.getElementById('reference_no_error');
var projectnameError = document.getElementById('project_name_error');
var ministerError = document.getElementById('minister_error');
var startdateError = document.getElementById('start_date_error');
var enddateError = document.getElementById('end_date_error');
var projectcostError = document.getElementById('project_cost_error');
var submitError = document.getElementById('submit_error');

function validateTenderID() {
    var tender_id = document.getElementById('input_tender_id').value;

    if (tender_id.length == 0) {
        tenderidError.innerHTML = 'Tender ID is Required';
        return false;
    }
    if (!tender_id.match(/^[0-9]+$/)) {
        tenderidError.innerHTML = 'Enter valid Tender ID (Only Number)';
        return false;
    }
    tenderidError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateReferenceNo() {
    var reference_no = document.getElementById('input_reference_no').value;

    if (reference_no.length == 0) {
        referencenoError.innerHTML = 'Reference No is Required';
        return false;
    }
    referencenoError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateProjectName() {
    var project_name = document.getElementById('project_name').value;

    if (project_name.length == 0) {
        projectnameError.innerHTML = 'Project Name is Required';
        return false;
    }
    projectnameError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateMinistry() {
    var minister = document.getElementById('input_minister').value;

    if (minister.length == 0) {
        ministerError.innerHTML = 'Ministry & Division is Required';
        return false;
    }
    ministerError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateStartDate() {
    var start_date = document.getElementById('input_start_date').value;

    if (start_date.length == 0) {
        startdateError.innerHTML = 'Start Date is Required';
        return false;
    }
    if (!start_date.match(/^([0-9]{2})\-([0-9]{2})\-([0-9]{4})$/)) {
        startdateError.innerHTML = 'Enter valid Date';
        return false;
    }
    startdateError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateEndDate() {
    var end_date = document.getElementById('input_end_date').value;

    if (end_date.length == 0) {
        enddateError.innerHTML = 'End Date is Required';
        return false;
    }
    if (!end_date.match(/^([0-9]{2})\-([0-9]{2})\-([0-9]{4})$/)) {
        enddateError.innerHTML = 'Enter valid Date';
        return false;
    }
    enddateError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateProjectCost() {
    var project_cost = document.getElementById('input_project_cost').value;

    if (!project_cost.match(/^\d+(\.\d{1,3})?$/)) {
        projectcostError.innerHTML = 'Enter valid Amount (123.321)';
        return false;
    }
    projectcostError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateForm() {
    if (!validateTenderID() || !validateReferenceNo() || !validateProjectName() || !validateMinistry() || !validateStartDate() || !validateEndDate() || !validateProjectCost()) {
        submitError.style.display = 'block';
        submitError.innerHTML = 'Please Fix Input Filed than Submit';
        setTimeout(function() { submitError.style.display = 'none'; }, 3000);
        return false;
    }
}