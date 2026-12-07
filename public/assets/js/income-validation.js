var incomenameError = document.getElementById('income_name_error');
var incomeamountError = document.getElementById('income_amount_error');
var submitError = document.getElementById('submit_error');

function validateIncomeName() {
    var name = document.getElementById('input_income_name').value;

    if (name.length == 0) {
        incomenameError.innerHTML = 'Income Name is Required';
        return false;
    }
    incomenameError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateIncomeAmount() {
    var amount = document.getElementById('input_income_amount').value;

    if (amount.length == 0) {
        incomeamountError.innerHTML = 'Income Amount is Required';
        return false;
    }
    if (!amount.match(/^\d+(\.\d{1,3})?$/)) {
        incomeamountError.innerHTML = 'Enter valid Amount (123.321)';
        return false;
    }
    incomeamountError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateForm() {
    if (!validateIncomeName() || !validateIncomeAmount()) {
        submitError.style.display = 'block';
        submitError.innerHTML = 'Please Fix Input Filed than Submit';
        setTimeout(function() { submitError.style.display = 'none'; }, 3000);
        return false;
    }
}