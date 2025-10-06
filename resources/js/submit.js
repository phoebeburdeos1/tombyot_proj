// Form validation and submission handling
document.addEventListener('DOMContentLoaded', function() {
    
    // Handle registration form submission
    const registerForm = document.querySelector('form[action*="profiles"]');
    if (registerForm && !registerForm.querySelector('input[name="_method"]')) {
        registerForm.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    }

    // Handle update form submissions
    const updateForms = document.querySelectorAll('form[action*="profiles"] input[name="_method"][value="PUT"]');
    updateForms.forEach(function(methodInput) {
        const form = methodInput.closest('form');
        form.addEventListener('submit', function(e) {
            if (!validateUpdateForm(this)) {
                e.preventDefault();
            }
        });
    });

    // Handle delete confirmations
    const deleteForms = document.querySelectorAll('form[action*="profiles"] input[name="_method"][value="DELETE"]');
    deleteForms.forEach(function(methodInput) {
        const form = methodInput.closest('form');
        form.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to delete this profile?')) {
                e.preventDefault();
            }
        });
    });
});

// Validate registration form
function validateForm(form) {
    const firstname = form.querySelector('input[name="firstname"]').value.trim();
    const lastname = form.querySelector('input[name="lastname"]').value.trim();
    const email = form.querySelector('input[name="email"]').value.trim();
    const password = form.querySelector('input[name="password"]').value;

    if (!firstname) {
        alert('First name is required');
        return false;
    }
    if (!lastname) {
        alert('Last name is required');
        return false;
    }
    if (!email || !isValidEmail(email)) {
        alert('Valid email is required');
        return false;
    }
    if (!password || password.length < 6) {
        alert('Password must be at least 6 characters');
        return false;
    }
    return true;
}

// Validate update form
function validateUpdateForm(form) {
    const firstname = form.querySelector('input[name="firstname"]').value.trim();
    const lastname = form.querySelector('input[name="lastname"]').value.trim();
    const email = form.querySelector('input[name="email"]').value.trim();

    if (!firstname) {
        alert('First name is required');
        return false;
    }
    if (!lastname) {
        alert('Last name is required');
        return false;
    }
    if (!email || !isValidEmail(email)) {
        alert('Valid email is required');
        return false;
    }
    return true;
}

// Email validation
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}