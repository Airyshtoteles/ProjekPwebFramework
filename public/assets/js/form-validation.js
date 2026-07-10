/**
 * ==========================================================================
 * FORM-VALIDATION.JS - Form Validation
 * Project: Lapak Pedagang Desa Pangkalan
 * Description: Bootstrap 5 form validation initialization with custom
 *              validators for WhatsApp numbers, file size limits,
 *              password matching, and double-submit prevention.
 * ==========================================================================
 */

'use strict';

/**
 * --------------------------------------------------------------------------
 * Initialize on DOM Ready or Turbo
 * --------------------------------------------------------------------------
 */
function initializeFormValidation() {
    initBootstrapValidation();
    initWhatsAppValidation();
    initFileSizeValidation();
    initPasswordMatchValidation();
    initPreventDoubleSubmit();
}

document.addEventListener('DOMContentLoaded', initializeFormValidation);
document.addEventListener('turbo:load', initializeFormValidation);

/**
 * --------------------------------------------------------------------------
 * 1. Bootstrap 5 Form Validation Initialization
 * --------------------------------------------------------------------------
 * Enables Bootstrap's built-in validation styles on forms with the
 * 'needs-validation' class. Prevents form submission when invalid and
 * adds the 'was-validated' class for visual feedback.
 */
function initBootstrapValidation() {
    var forms = document.querySelectorAll('.needs-validation');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            // Run custom validations before checking Bootstrap validity
            var customValid = runCustomValidations(form);

            if (!form.checkValidity() || !customValid) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        }, false);
    });
}

/**
 * --------------------------------------------------------------------------
 * 2. Run All Custom Validations for a Form
 * --------------------------------------------------------------------------
 * Aggregates results from all custom validators on a given form.
 *
 * @param {HTMLFormElement} form - The form element to validate
 * @returns {boolean} True if all custom validations pass
 */
function runCustomValidations(form) {
    var isValid = true;

    // Validate WhatsApp fields
    var waInputs = form.querySelectorAll('[data-validate-wa]');
    waInputs.forEach(function (input) {
        if (!validateWhatsAppNumber(input)) {
            isValid = false;
        }
    });

    // Validate file size fields
    var fileInputs = form.querySelectorAll('[data-max-size]');
    fileInputs.forEach(function (input) {
        if (!validateFileSize(input)) {
            isValid = false;
        }
    });

    // Validate password match
    var confirmInputs = form.querySelectorAll('[data-match]');
    confirmInputs.forEach(function (input) {
        if (!validatePasswordMatch(input)) {
            isValid = false;
        }
    });

    return isValid;
}

/**
 * --------------------------------------------------------------------------
 * 3. WhatsApp Number Format Validation
 * --------------------------------------------------------------------------
 * Validates that a phone number is in a valid WhatsApp format:
 * - Starts with 08, +62, or 62
 * - Contains 10-15 digits
 * - Only digits (after optional + prefix)
 *
 * Usage: Add data-validate-wa attribute to the input element.
 *        Optionally add data-wa-message for custom error message.
 *
 * <input type="text" name="whatsapp" data-validate-wa
 *        data-wa-message="Format nomor WA tidak valid">
 */
function initWhatsAppValidation() {
    var waInputs = document.querySelectorAll('[data-validate-wa]');

    waInputs.forEach(function (input) {
        // Validate on blur (when user leaves the field)
        input.addEventListener('blur', function () {
            validateWhatsAppNumber(this);
        });

        // Clear error on focus
        input.addEventListener('focus', function () {
            clearCustomError(this);
        });

        // Auto-format: remove non-digit characters except +
        input.addEventListener('input', function () {
            var value = this.value;
            // Allow only digits and leading +
            this.value = value.replace(/(?!^\+)\D/g, '');
        });
    });
}

/**
 * Validates a single WhatsApp number input.
 *
 * @param {HTMLInputElement} input - The input element to validate
 * @returns {boolean} True if valid or empty (required check is separate)
 */
function validateWhatsAppNumber(input) {
    var value = input.value.trim();

    // Skip if empty (let 'required' attribute handle that)
    if (!value) return true;

    // Normalize: remove spaces, dashes, parentheses
    var cleaned = value.replace(/[\s\-\(\)]/g, '');

    // Valid patterns:
    // 08xxxxxxxxx  (Indonesian local format, 10-13 digits)
    // +62xxxxxxxxx (International format with +, 11-15 chars)
    // 62xxxxxxxxx  (International format without +, 11-14 digits)
    var patterns = [
        /^08\d{8,11}$/,       // 08xx format (10-13 digits total)
        /^\+62\d{9,12}$/,     // +62xx format
        /^62\d{9,12}$/        // 62xx format
    ];

    var isValid = patterns.some(function (pattern) {
        return pattern.test(cleaned);
    });

    var errorMessage = input.getAttribute('data-wa-message') ||
        'Format nomor WhatsApp tidak valid. Gunakan format 08xx atau +62xx.';

    if (!isValid) {
        setCustomError(input, errorMessage);
        return false;
    } else {
        clearCustomError(input);
        return true;
    }
}

/**
 * --------------------------------------------------------------------------
 * 4. File Size Validation Before Upload
 * --------------------------------------------------------------------------
 * Validates that selected files do not exceed a maximum size limit.
 *
 * Usage: Add data-max-size="2" attribute (value in MB) to file input.
 *        Optionally add data-size-message for custom error message.
 *
 * <input type="file" name="foto" data-max-size="2"
 *        data-size-message="Ukuran file maksimal 2MB">
 */
function initFileSizeValidation() {
    var fileInputs = document.querySelectorAll('input[type="file"][data-max-size]');

    fileInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            validateFileSize(this);
        });
    });
}

/**
 * Validates the file size of a single file input.
 *
 * @param {HTMLInputElement} input - The file input element
 * @returns {boolean} True if file size is within limits or no file selected
 */
function validateFileSize(input) {
    var maxSizeMB = parseFloat(input.getAttribute('data-max-size'));

    if (isNaN(maxSizeMB) || !input.files || input.files.length === 0) {
        clearCustomError(input);
        return true;
    }

    var maxSizeBytes = maxSizeMB * 1024 * 1024;
    var oversizedFiles = [];

    for (var i = 0; i < input.files.length; i++) {
        var file = input.files[i];
        if (file.size > maxSizeBytes) {
            var fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
            oversizedFiles.push(file.name + ' (' + fileSizeMB + ' MB)');
        }
    }

    if (oversizedFiles.length > 0) {
        var defaultMessage = 'Ukuran file melebihi batas maksimal ' + maxSizeMB + ' MB.';
        var errorMessage = input.getAttribute('data-size-message') || defaultMessage;

        // Add file details
        errorMessage += ' File terlalu besar: ' + oversizedFiles.join(', ');

        setCustomError(input, errorMessage);

        // Clear the file input
        input.value = '';

        return false;
    }

    clearCustomError(input);
    return true;
}

/**
 * --------------------------------------------------------------------------
 * 5. Password Match Validation on Registration
 * --------------------------------------------------------------------------
 * Ensures the confirmation password matches the original password field.
 *
 * Usage: Add data-match="#passwordFieldId" to confirmation input.
 *        Optionally add data-match-message for custom error message.
 *
 * <input type="password" id="password" name="password">
 * <input type="password" name="password_confirm"
 *        data-match="#password" data-match-message="Password tidak cocok">
 */
function initPasswordMatchValidation() {
    var confirmInputs = document.querySelectorAll('[data-match]');

    confirmInputs.forEach(function (confirmInput) {
        var targetSelector = confirmInput.getAttribute('data-match');
        var targetInput = document.querySelector(targetSelector);

        if (!targetInput) return;

        // Validate on input in the confirmation field
        confirmInput.addEventListener('input', function () {
            validatePasswordMatch(this);
        });

        // Also validate when original password changes
        targetInput.addEventListener('input', function () {
            if (confirmInput.value.length > 0) {
                validatePasswordMatch(confirmInput);
            }
        });

        // Validate on blur
        confirmInput.addEventListener('blur', function () {
            if (this.value.length > 0) {
                validatePasswordMatch(this);
            }
        });
    });
}

/**
 * Validates that a confirmation input matches its target.
 *
 * @param {HTMLInputElement} confirmInput - The confirmation input element
 * @returns {boolean} True if passwords match or confirmation is empty
 */
function validatePasswordMatch(confirmInput) {
    var targetSelector = confirmInput.getAttribute('data-match');
    var targetInput = document.querySelector(targetSelector);

    if (!targetInput) return true;

    var confirmValue = confirmInput.value;
    var targetValue = targetInput.value;

    // Skip if confirmation is empty (let 'required' handle that)
    if (!confirmValue) return true;

    var errorMessage = confirmInput.getAttribute('data-match-message') ||
        'Password konfirmasi tidak cocok.';

    if (confirmValue !== targetValue) {
        setCustomError(confirmInput, errorMessage);
        return false;
    } else {
        clearCustomError(confirmInput);
        return true;
    }
}

/**
 * --------------------------------------------------------------------------
 * 6. Prevent Double-Submit
 * --------------------------------------------------------------------------
 * Disables the submit button after the first click to prevent duplicate
 * form submissions. Re-enables after 5 seconds as a safety fallback.
 *
 * Usage: Add data-prevent-double-submit attribute to the form.
 *
 * <form data-prevent-double-submit>
 */
function initPreventDoubleSubmit() {
    var forms = document.querySelectorAll('form[data-prevent-double-submit], form.prevent-double-submit');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var submitButtons = form.querySelectorAll('[type="submit"], button:not([type="button"]):not([type="reset"])');

            // Check if form is valid before disabling buttons
            if (!form.checkValidity()) return;

            submitButtons.forEach(function (btn) {
                // Don't disable if already processing
                if (btn.disabled) return;

                // Store original content
                var originalHtml = btn.innerHTML;
                var originalText = btn.textContent;

                // Disable and show loading state
                btn.disabled = true;
                btn.classList.add('loading');
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memproses...';

                // Safety: re-enable after 5 seconds in case of network issues
                setTimeout(function () {
                    btn.disabled = false;
                    btn.classList.remove('loading');
                    btn.innerHTML = originalHtml;
                }, 5000);
            });
        });
    });
}

/**
 * --------------------------------------------------------------------------
 * 7. Custom Error Helpers
 * --------------------------------------------------------------------------
 * Utility functions to set and clear custom validation error messages
 * in a way that works with Bootstrap 5's validation styles.
 */

/**
 * Sets a custom error message on an input field.
 * Creates or updates an invalid-feedback element below the input.
 *
 * @param {HTMLInputElement} input - The input element
 * @param {string} message - The error message to display
 */
function setCustomError(input, message) {
    // Set custom validity (for browser validation)
    input.setCustomValidity(message);

    // Add Bootstrap invalid class
    input.classList.add('is-invalid');
    input.classList.remove('is-valid');

    // Find or create feedback element
    var feedbackEl = getOrCreateFeedback(input);
    feedbackEl.textContent = message;
    feedbackEl.style.display = 'block';
}

/**
 * Clears custom error from an input field.
 *
 * @param {HTMLInputElement} input - The input element
 */
function clearCustomError(input) {
    input.setCustomValidity('');
    input.classList.remove('is-invalid');

    // Find and hide feedback element
    var feedbackEl = input.parentElement.querySelector('.invalid-feedback.custom-feedback');
    if (feedbackEl) {
        feedbackEl.style.display = 'none';
    }
}

/**
 * Gets or creates an invalid-feedback element for an input.
 *
 * @param {HTMLInputElement} input - The input element
 * @returns {HTMLElement} The feedback element
 */
function getOrCreateFeedback(input) {
    var parent = input.parentElement;
    var feedbackEl = parent.querySelector('.invalid-feedback.custom-feedback');

    if (!feedbackEl) {
        feedbackEl = document.createElement('div');
        feedbackEl.className = 'invalid-feedback custom-feedback';

        // Insert after the input (or after input-group)
        if (parent.classList.contains('input-group')) {
            parent.parentElement.appendChild(feedbackEl);
        } else {
            // Insert right after the input
            input.insertAdjacentElement('afterend', feedbackEl);
        }
    }

    return feedbackEl;
}

/**
 * --------------------------------------------------------------------------
 * 8. Password Visibility Toggle
 * --------------------------------------------------------------------------
 * Toggles password field between text and password type.
 *
 * Usage: Add a button with data-toggle-password="#passwordFieldId"
 *
 * <button type="button" data-toggle-password="#password">
 *   <i class="bi bi-eye"></i>
 * </button>
 */
document.addEventListener('click', function (e) {
    var toggleBtn = e.target.closest('[data-toggle-password]');
    if (!toggleBtn) return;

    var targetSelector = toggleBtn.getAttribute('data-toggle-password');
    var passwordInput = document.querySelector(targetSelector);
    if (!passwordInput) return;

    // Toggle type
    var isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';

    // Toggle icon (supports both Bootstrap Icons and Font Awesome)
    var icon = toggleBtn.querySelector('i');
    if (icon) {
        if (icon.classList.contains('bi-eye')) {
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else if (icon.classList.contains('bi-eye-slash')) {
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        } else if (icon.classList.contains('fa-eye')) {
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else if (icon.classList.contains('fa-eye-slash')) {
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
});
