var projectnameError = document.getElementById('project_name_error');
var expensetypeError = document.getElementById('expense_type_error');
var expensenameError = document.getElementById('expense_name_error');
var suppliernameError = document.getElementById('supplier_name_error');
var amountError = document.getElementById('amount_error');
var requestbyError = document.getElementById('request_by_error');
var givendateError = document.getElementById('given_date_error');
var submitError = document.getElementById('submit_error');

function validateProjectName() {
    var project = document.getElementById('project').value;

    if (project.length == 0) {
        projectnameError.innerHTML = 'Project Name is Required';
        return false;
    }
    projectnameError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateExpenseType() {
    var expense_type = document.getElementById('select_expense_type').value;

    if (expense_type.length == 0) {
        expensetypeError.innerHTML = 'Expense Type is Required';
        return false;
    }
    expensetypeError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateExpenseName() {
    var expense_name = document.getElementById('expense_name').value;

    if (expense_name.length == 0) {
        expensenameError.innerHTML = 'Enter Expense Name';
        return false;
    }
    if (!expense_name.match(/^([a-zA-Z]+[\'-]?[a-zA-Z]+[ ]?)+$/)) {
        expensenameError.innerHTML = 'Enter valid Name';
        return false;
    }
    expensenameError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateSupplierName() {
    var supplier_name = document.getElementById('select_supplier_name').value;

    if (supplier_name.length == 0) {
        suppliernameError.innerHTML = 'Supplier Name is Required';
        return false;
    }
    suppliernameError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateAmount() {
    var amount = document.getElementById('input_amount').value;

    if (!amount.match(/^\d+(\.\d{1,3})?$/)) {
        amountError.innerHTML = 'Enter valid Amount (Only Number)';
        return false;
    }
    amountError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateRequestName() {
    var requested = document.getElementById('input_request_name').value;

    if (requested.length == 0) {
        requestbyError.innerHTML = 'Requested Name is Required';
        return false;
    }
    if (!requested.match(/^([a-zA-Z]+[\'-]?[a-zA-Z]+[ ]?)+$/)) {
        requestbyError.innerHTML = 'Enter valid Name';
        return false;
    }
    requestbyError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateGivenDate() {
    var given_date = document.getElementById('input_given_date').value;

    if (given_date.length == 0) {
        givendateError.innerHTML = 'Given Date is Required';
        return false;
    }
    if (!given_date.match(/^([0-9]{2})\-([0-9]{2})\-([0-9]{4})$/)) {
        givendateError.innerHTML = 'Enter valid Date of Birth';
        return false;
    }
    givendateError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateForm() {
    if (!validateProjectName() || !validateExpenseType() || !validateExpenseName() || !validateSupplierName() || !validateAmount() || !validateRequestName() || !validateGivenDate()) {
        submitError.style.display = 'block';
        submitError.innerHTML = 'Please Fix Input Filed than Submit';
        setTimeout(function() { submitError.style.display = 'none'; }, 3000);
        return false;
    }
}