var suppliernameError = document.getElementById('supplier_name_error');
var supplieraddressError = document.getElementById('supplier_address_error');
var suppliercontactError = document.getElementById('supplier_contact_error');
var submitError = document.getElementById('submit_error');

function validateSupplierName() {
    var name = document.getElementById('input_supplier_name').value;

    if (name.length == 0) {
        suppliernameError.innerHTML = 'Supplier Name is Required';
        return false;
    }
    suppliernameError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateSupplierAddress() {
    supplieraddressError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateSupplierContact() {
    var contact = document.getElementById('input_supplier_contact').value;

    if (contact.length == 0) {
        suppliercontactError.innerHTML = 'Supplier Contact is Required';
        return false;
    }
    if (!contact.match(/^(\+\d{2}\s?)?1?\-?\.?\s?\(?\d{3}\)?[\s.-]?\d{3}[\s.-]?\d{5}$/)) {
        suppliercontactError.innerHTML = 'Enter valid Phone Number';
        return false;
    }
    suppliercontactError.innerHTML = '<i class="fas fa-check-circle ok"></i>';
    return true;
}

function validateForm() {
    if (!validateSupplierName() || !validateSupplierAddress() || !validateSupplierContact()) {
        submitError.style.display = 'block';
        submitError.innerHTML = 'Please Fix Input Filed than Submit';
        setTimeout(function() { submitError.style.display = 'none'; }, 3000);
        return false;
    }
}