// ========== FORM VALIDATION ==========

// Register Form Validation
function validateRegisterForm() {
    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    let isValid = true;
    
    // Clear previous errors
    clearErrors();
    
    // Name validation
    if (!name.value.trim()) {
        showError('name', 'Name is required');
        isValid = false;
    } else if (name.value.trim().length < 2) {
        showError('name', 'Name must be at least 2 characters');
        isValid = false;
    }
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email.value.trim()) {
        showError('email', 'Email is required');
        isValid = false;
    } else if (!emailRegex.test(email.value)) {
        showError('email', 'Enter a valid email address');
        isValid = false;
    }
    
    // Password validation
    if (!password.value) {
        showError('password', 'Password is required');
        isValid = false;
    } else if (password.value.length < 6) {
        showError('password', 'Password must be at least 6 characters');
        isValid = false;
    }
    
    // Confirm password validation
    if (password.value !== confirmPassword.value) {
        showError('confirm_password', 'Passwords do not match');
        isValid = false;
    }
    
    return isValid;
}

// Login Form Validation
function validateLoginForm() {
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    let isValid = true;
    
    clearErrors();
    
    if (!email.value.trim()) {
        showError('email', 'Email is required');
        isValid = false;
    }
    
    if (!password.value) {
        showError('password', 'Password is required');
        isValid = false;
    }
    
    return isValid;
}

// Review Form Validation
function validateReviewForm() {
    const rating = document.querySelector('input[name="rating"]:checked');
    const comment = document.getElementById('comment');
    let isValid = true;
    
    clearErrors();
    
    if (!rating) {
        showError('rating-group', 'Please select a rating (1-5 stars)');
        isValid = false;
    }
    
    if (!comment.value.trim()) {
        showError('comment', 'Please write a review comment');
        isValid = false;
    } else if (comment.value.trim().length < 10) {
        showError('comment', 'Review must be at least 10 characters');
        isValid = false;
    } else if (comment.value.trim().length > 1000) {
        showError('comment', 'Review cannot exceed 1000 characters');
        isValid = false;
    }
    
    return isValid;
}

// Helper functions for validation
function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    if (field) {
        const errorSpan = document.createElement('span');
        errorSpan.className = 'error-message';
        errorSpan.id = fieldId + '-error';
        errorSpan.innerText = message;
        
        // Remove existing error
        const existingError = document.getElementById(fieldId + '-error');
        if (existingError) existingError.remove();
        
        field.parentNode.appendChild(errorSpan);
        field.style.borderColor = '#c44';
    }
}

function clearErrors() {
    const errors = document.querySelectorAll('.error-message');
    errors.forEach(error => error.remove());
    
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.style.borderColor = '#ddd';
    });
}

// Real-time validation (optional enhancement)
document.addEventListener('DOMContentLoaded', function() {
    // Clear error when user starts typing
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.style.borderColor = '#ddd';
            const error = document.getElementById(this.id + '-error');
            if (error) error.remove();
        });
    });
});