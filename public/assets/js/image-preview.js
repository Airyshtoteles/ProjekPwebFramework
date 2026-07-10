/**
 * ==========================================================================
 * IMAGE-PREVIEW.JS - Image Preview Module
 * Project: Lapak Pedagang Desa Pangkalan
 * Description: Full-featured image preview module that displays uploaded
 *              images before form submission. Supports multiple file inputs,
 *              file type validation, and file size warnings.
 * ==========================================================================
 */

'use strict';

/**
 * --------------------------------------------------------------------------
 * Initialize on DOM Ready or Turbo Visit
 * --------------------------------------------------------------------------
 */
function initializeImagePreviews() {
    initImagePreviews();
}

document.addEventListener('DOMContentLoaded', initializeImagePreviews);
document.addEventListener('turbo:load', initializeImagePreviews);

/**
 * --------------------------------------------------------------------------
 * 1. Initialize All Image Preview Inputs
 * --------------------------------------------------------------------------
 * Finds all file inputs with the data-image-preview attribute and sets up
 * preview functionality for each.
 *
 * Usage:
 *   <input type="file" name="foto"
 *          data-image-preview="#previewContainer"
 *          data-max-size="2"
 *          accept="image/*">
 *   <div id="previewContainer"></div>
 *
 * Alternative (single img target):
 *   <input type="file" name="foto"
 *          data-image-preview="#previewImg"
 *          accept="image/*">
 *   <img id="previewImg" src="" alt="Preview" style="display:none;">
 *
 * Attributes:
 *   data-image-preview   - CSS selector for the preview target (img or div)
 *   data-max-size        - Maximum file size in MB (optional, shows warning)
 *   data-preview-width   - Preview image max width in pixels (default: 300)
 *   data-preview-height  - Preview image max height in pixels (default: 300)
 */
function initImagePreviews() {
    var fileInputs = document.querySelectorAll('input[type="file"][data-image-preview]');

    fileInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            handleImagePreview(this);
        });
    });
}

/**
 * --------------------------------------------------------------------------
 * 2. Handle Image Preview on File Input Change
 * --------------------------------------------------------------------------
 * Main handler that processes the selected file and displays the preview.
 *
 * @param {HTMLInputElement} input - The file input element
 */
function handleImagePreview(input) {
    var targetSelector = input.getAttribute('data-image-preview');
    var targetElement = document.querySelector(targetSelector);

    if (!targetElement) {
        console.warn('Image preview target not found: ' + targetSelector);
        return;
    }

    // Clear previous preview and errors
    clearPreviewErrors(input);

    // Check if files are selected
    if (!input.files || input.files.length === 0) {
        resetPreview(targetElement);
        return;
    }

    var file = input.files[0];

    // Validate file type
    if (!isImageFile(file)) {
        showPreviewError(input, 'File yang dipilih bukan gambar. Silakan pilih file dengan format JPG, PNG, GIF, atau WebP.');
        input.value = '';
        resetPreview(targetElement);
        return;
    }

    // Check file size and show warning if needed
    var maxSizeMB = parseFloat(input.getAttribute('data-max-size'));
    if (!isNaN(maxSizeMB) && maxSizeMB > 0) {
        var fileSizeMB = file.size / (1024 * 1024);
        if (fileSizeMB > maxSizeMB) {
            showPreviewError(
                input,
                'Ukuran file (' + fileSizeMB.toFixed(2) + ' MB) melebihi batas maksimal ' + maxSizeMB + ' MB. Silakan pilih file yang lebih kecil.'
            );
            input.value = '';
            resetPreview(targetElement);
            return;
        } else if (fileSizeMB > maxSizeMB * 0.8) {
            // Show soft warning if file is close to the limit (>80%)
            showPreviewWarning(
                input,
                'Ukuran file ' + fileSizeMB.toFixed(2) + ' MB mendekati batas maksimal ' + maxSizeMB + ' MB.'
            );
        }
    }

    // Read and display the image
    readAndDisplayImage(file, targetElement, input);
}

/**
 * --------------------------------------------------------------------------
 * 3. Read File and Display Image Preview
 * --------------------------------------------------------------------------
 * Uses FileReader to read the image file and display it in the target element.
 *
 * @param {File} file - The selected file
 * @param {HTMLElement} targetElement - The preview target (img or div)
 * @param {HTMLInputElement} input - The file input element (for dimension config)
 */
function readAndDisplayImage(file, targetElement, input) {
    var reader = new FileReader();

    // Get configured dimensions
    var maxWidth = parseInt(input.getAttribute('data-preview-width')) || 300;
    var maxHeight = parseInt(input.getAttribute('data-preview-height')) || 300;

    reader.onload = function (e) {
        var dataUrl = e.target.result;

        if (targetElement.tagName === 'IMG') {
            // Target is an <img> element: set src directly
            targetElement.src = dataUrl;
            targetElement.style.display = 'block';
            targetElement.style.maxWidth = maxWidth + 'px';
            targetElement.style.maxHeight = maxHeight + 'px';
            targetElement.style.objectFit = 'cover';
            targetElement.style.borderRadius = '8px';
            targetElement.style.marginTop = '8px';
        } else {
            // Target is a div/container: create or update img inside
            displayPreviewInContainer(targetElement, dataUrl, file, maxWidth, maxHeight);
        }
    };

    reader.onerror = function () {
        showPreviewError(input, 'Gagal membaca file. Silakan coba lagi.');
    };

    reader.readAsDataURL(file);
}

/**
 * --------------------------------------------------------------------------
 * 4. Display Preview in Container Element
 * --------------------------------------------------------------------------
 * Creates a styled preview card inside a container div.
 *
 * @param {HTMLElement} container - The container element
 * @param {string} dataUrl - The image data URL
 * @param {File} file - The selected file
 * @param {number} maxWidth - Maximum preview width
 * @param {number} maxHeight - Maximum preview height
 */
function displayPreviewInContainer(container, dataUrl, file, maxWidth, maxHeight) {
    // Clear previous preview
    container.innerHTML = '';

    // Create preview wrapper
    var wrapper = document.createElement('div');
    wrapper.className = 'image-preview-wrapper';
    wrapper.style.cssText = 'position: relative; display: inline-block; margin-top: 8px;';

    // Create image element
    var img = document.createElement('img');
    img.src = dataUrl;
    img.alt = 'Preview: ' + file.name;
    img.className = 'image-preview-img';
    img.style.cssText =
        'max-width: ' + maxWidth + 'px;' +
        'max-height: ' + maxHeight + 'px;' +
        'object-fit: cover;' +
        'border-radius: 8px;' +
        'border: 2px solid #dee2e6;' +
        'box-shadow: 0 2px 8px rgba(0,0,0,0.1);' +
        'display: block;';

    // Create file info text
    var info = document.createElement('div');
    info.className = 'image-preview-info';
    var fileSizeFormatted = formatFileSize(file.size);
    info.style.cssText =
        'font-size: 0.78rem;' +
        'color: #6c757d;' +
        'margin-top: 6px;' +
        'display: flex;' +
        'align-items: center;' +
        'gap: 8px;' +
        'flex-wrap: wrap;';
    info.innerHTML =
        '<span><strong>' + truncateFileName(file.name, 30) + '</strong></span>' +
        '<span>' + fileSizeFormatted + '</span>';

    // Create remove button
    var removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'btn btn-sm btn-outline-danger image-preview-remove';
    removeBtn.style.cssText =
        'position: absolute;' +
        'top: -8px;' +
        'right: -8px;' +
        'width: 28px;' +
        'height: 28px;' +
        'border-radius: 50%;' +
        'padding: 0;' +
        'display: flex;' +
        'align-items: center;' +
        'justify-content: center;' +
        'font-size: 0.85rem;' +
        'background: #fff;' +
        'box-shadow: 0 2px 6px rgba(0,0,0,0.15);';
    removeBtn.innerHTML = '<i class="bi bi-x-lg"></i>&times;';
    removeBtn.title = 'Hapus gambar';

    // Find the associated file input and clear it on remove
    removeBtn.addEventListener('click', function () {
        // Find the file input that targets this container
        var fileInput = document.querySelector('[data-image-preview="#' + container.id + '"]');
        if (!fileInput) {
            // Try without #
            fileInput = document.querySelector('[data-image-preview=".' + container.className.split(' ')[0] + '"]');
        }
        if (fileInput) {
            fileInput.value = '';
            clearPreviewErrors(fileInput);
        }
        container.innerHTML = '';
    });

    // Assemble preview
    wrapper.appendChild(img);
    wrapper.appendChild(removeBtn);
    container.appendChild(wrapper);
    container.appendChild(info);
}

/**
 * --------------------------------------------------------------------------
 * 5. File Type Validation
 * --------------------------------------------------------------------------
 * Checks if a file is a valid image type.
 *
 * @param {File} file - The file to check
 * @returns {boolean} True if the file is a valid image type
 */
function isImageFile(file) {
    // Check MIME type
    var validMimeTypes = [
        'image/jpeg',
        'image/jpg',
        'image/png',
        'image/gif',
        'image/webp',
        'image/svg+xml',
        'image/bmp'
    ];

    if (validMimeTypes.indexOf(file.type) !== -1) {
        return true;
    }

    // Fallback: check file extension
    var fileName = file.name.toLowerCase();
    var validExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg', '.bmp'];

    return validExtensions.some(function (ext) {
        return fileName.endsWith(ext);
    });
}

/**
 * --------------------------------------------------------------------------
 * 6. Preview Error Display
 * --------------------------------------------------------------------------
 * Shows an error message near the file input.
 *
 * @param {HTMLInputElement} input - The file input element
 * @param {string} message - The error message
 */
function showPreviewError(input, message) {
    // Clear any existing errors first
    clearPreviewErrors(input);

    var errorDiv = document.createElement('div');
    errorDiv.className = 'image-preview-error text-danger';
    errorDiv.style.cssText =
        'font-size: 0.82rem;' +
        'margin-top: 6px;' +
        'display: flex;' +
        'align-items: flex-start;' +
        'gap: 6px;';
    errorDiv.innerHTML = '<i class="bi bi-exclamation-triangle-fill" style="flex-shrink:0; margin-top:2px;"></i>' +
        '<span>' + message + '</span>';

    // Insert after the input or its parent input-group
    var insertAfter = input.closest('.input-group') || input;
    insertAfter.insertAdjacentElement('afterend', errorDiv);
}

/**
 * --------------------------------------------------------------------------
 * 7. Preview Warning Display
 * --------------------------------------------------------------------------
 * Shows a warning message near the file input (non-blocking).
 *
 * @param {HTMLInputElement} input - The file input element
 * @param {string} message - The warning message
 */
function showPreviewWarning(input, message) {
    var warningDiv = document.createElement('div');
    warningDiv.className = 'image-preview-warning text-warning';
    warningDiv.style.cssText =
        'font-size: 0.82rem;' +
        'margin-top: 6px;' +
        'display: flex;' +
        'align-items: flex-start;' +
        'gap: 6px;';
    warningDiv.innerHTML = '<i class="bi bi-exclamation-circle-fill" style="flex-shrink:0; margin-top:2px;"></i>' +
        '<span>' + message + '</span>';

    var insertAfter = input.closest('.input-group') || input;
    insertAfter.insertAdjacentElement('afterend', warningDiv);
}

/**
 * --------------------------------------------------------------------------
 * 8. Clear Preview Errors and Warnings
 * --------------------------------------------------------------------------
 * Removes any error/warning messages associated with a file input.
 *
 * @param {HTMLInputElement} input - The file input element
 */
function clearPreviewErrors(input) {
    var parent = input.closest('.mb-3') || input.closest('.form-group') || input.parentElement;
    if (!parent) return;

    var errors = parent.querySelectorAll('.image-preview-error, .image-preview-warning');
    errors.forEach(function (el) {
        el.remove();
    });
}

/**
 * --------------------------------------------------------------------------
 * 9. Reset Preview
 * --------------------------------------------------------------------------
 * Resets the preview to its initial empty state.
 *
 * @param {HTMLElement} targetElement - The preview target element
 */
function resetPreview(targetElement) {
    if (targetElement.tagName === 'IMG') {
        // For img elements, hide and clear src
        targetElement.style.display = 'none';
        targetElement.src = '';
        targetElement.removeAttribute('src');
    } else {
        // For container elements, clear content
        targetElement.innerHTML = '';
    }
}

/**
 * --------------------------------------------------------------------------
 * 10. Utility: Format File Size
 * --------------------------------------------------------------------------
 * Converts bytes to a human-readable file size string.
 *
 * @param {number} bytes - File size in bytes
 * @returns {string} Formatted file size (e.g., "1.5 MB")
 */
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';

    var units = ['Bytes', 'KB', 'MB', 'GB'];
    var unitIndex = Math.floor(Math.log(bytes) / Math.log(1024));
    var size = bytes / Math.pow(1024, unitIndex);

    return size.toFixed(unitIndex > 0 ? 2 : 0) + ' ' + units[unitIndex];
}

/**
 * --------------------------------------------------------------------------
 * 11. Utility: Truncate File Name
 * --------------------------------------------------------------------------
 * Truncates a file name if it exceeds the maximum length, preserving
 * the file extension.
 *
 * @param {string} name - The file name
 * @param {number} maxLength - Maximum allowed length
 * @returns {string} Truncated file name
 */
function truncateFileName(name, maxLength) {
    if (name.length <= maxLength) return name;

    var extension = name.lastIndexOf('.') > -1
        ? name.substring(name.lastIndexOf('.'))
        : '';
    var baseName = name.substring(0, name.length - extension.length);
    var truncatedBase = baseName.substring(0, maxLength - extension.length - 3);

    return truncatedBase + '...' + extension;
}

/**
 * --------------------------------------------------------------------------
 * 12. Drag and Drop Support (Enhancement)
 * --------------------------------------------------------------------------
 * Adds drag-and-drop support to file input areas.
 *
 * Usage: Add data-image-dropzone to a container that wraps the file input.
 *
 * <div data-image-dropzone>
 *   <input type="file" data-image-preview="#preview" accept="image/*">
 *   <p>Drag & drop gambar di sini atau klik untuk memilih</p>
 * </div>
 */
function initializeDragAndDrop() {
    var dropzones = document.querySelectorAll('[data-image-dropzone]');

    dropzones.forEach(function (zone) {
        var fileInput = zone.querySelector('input[type="file"]');
        if (!fileInput) return;

        // Prevent default browser behavior
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(function (eventName) {
            zone.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
            });
        });

        // Highlight on drag enter/over
        ['dragenter', 'dragover'].forEach(function (eventName) {
            zone.addEventListener(eventName, function () {
                zone.style.borderColor = '#1a5632';
                zone.style.backgroundColor = 'rgba(26, 86, 50, 0.03)';
            });
        });

        // Remove highlight on drag leave/drop
        ['dragleave', 'drop'].forEach(function (eventName) {
            zone.addEventListener(eventName, function () {
                zone.style.borderColor = '';
                zone.style.backgroundColor = '';
            });
        });

        // Handle dropped files
        zone.addEventListener('drop', function (e) {
            var droppedFiles = e.dataTransfer.files;

            if (droppedFiles.length > 0) {
                // Set files on the file input
                fileInput.files = droppedFiles;

                // Trigger the change event to activate preview
                var changeEvent = new Event('change', { bubbles: true });
                fileInput.dispatchEvent(changeEvent);
            }
        });

        // Click on the dropzone triggers the file input
        zone.addEventListener('click', function (e) {
            // Don't trigger if clicking the file input itself or a button
            if (e.target === fileInput || e.target.closest('button')) return;
            fileInput.click();
        });
    });
}

document.addEventListener('DOMContentLoaded', initializeDragAndDrop);
document.addEventListener('turbo:load', initializeDragAndDrop);
