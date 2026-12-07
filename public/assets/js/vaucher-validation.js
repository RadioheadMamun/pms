var vaucherdateError = document.getElementById('vaucher_date_error');
var vauchertypeError = document.getElementById('vaucher_type_error');
var givenbyError = document.getElementById('given_by_error');
var remarksError = document.getElementById('remarks_error');
var amountError = document.getElementById('amount_error');
var paymentmethodError = document.getElementById('payment_method_error');
var submitError = document.getElementById('submit_error');

function validateVaucherDate() {
    var date = document.getElementById('input_vaucher_date').value;

    if (date.length == 0) {
        vaucherdateError.innerHTML = 'Vaucher Date is Required';
        return false;
    }
    if (!date.match(/^([0-9]{2})\-([0-9]{2})\-([0-9]{4})$/)) {
        vaucherdateError.innerHTML = 'Enter valid Date';
        return false;
    }
    vaucherdateError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateVaucherType() {
    var vaucher_type = document.getElementById('input_vaucher_type').value;

    if (vaucher_type.length == 0) {
        vauchertypeError.innerHTML = 'Vaucher Type is Required';
        return false;
    }
    vauchertypeError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateGivenBy() {
    givenbyError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateRemarks() {
    remarksError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateVaucherAmount() {
    var amount = document.getElementById('input_amount').value;

    if (amount.length == 0) {
        amountError.innerHTML = 'Amount is Required';
        return false;
    }
    if (!amount.match(/^\d+(\.\d{1,3})?$/)) {
        amountError.innerHTML = 'Enter valid Amount (123.321)';
        return false;
    }
    amountError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validatePaymentMethod() {
    var payment_method = document.getElementById('select_payment_method').value;

    if (payment_method.length == 0) {
        paymentmethodError.innerHTML = 'Payment Method is Required';
        return false;
    }
    paymentmethodError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateForm() {
    if (!validateVaucherDate() || !validateVaucherType() || !validateGivenBy() || !validateRemarks() || !validateVaucherAmount() || !validatePaymentMethod()) {
        submitError.style.display = 'block';
        submitError.innerHTML = 'Please Fix Input Filed than Submit';
        setTimeout(function() { submitError.style.display = 'none'; }, 3000);
        return false;
    }
}