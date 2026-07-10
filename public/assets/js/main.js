/**
 * ==========================================================================
 * MAIN.JS - Global JavaScript
 * Project: Lapak Pedagang Desa Pangkalan
 * Description: Core JavaScript functionality used across all pages including
 *              sidebar toggle, alert auto-dismiss, delete confirmation,
 *              image preview, back-to-top, active menu, and tooltips.
 * ==========================================================================
 */

'use strict';

/**
 * --------------------------------------------------------------------------
 * 1. DOM Ready Wrapper
 * --------------------------------------------------------------------------
 * All initialization code runs after the DOM is fully loaded or Turbo visits.
 */
function initializeApp() {
    initSidebarToggle();
    initAutoDismissAlerts();
    initConfirmDelete();
    initImagePreview();
    initBackToTop();
    initActiveMenu();
    initBootstrapTooltips();
    initScrollAnimations();
    initNavbarScroll();
}

document.addEventListener('DOMContentLoaded', initializeApp);
document.addEventListener('turbo:load', initializeApp);

/**
 * --------------------------------------------------------------------------
 * 2. Sidebar Toggle Function
 * --------------------------------------------------------------------------
 * Controls the sidebar show/hide behavior on dashboard pages.
 * Adds overlay on mobile when sidebar is open.
 */
function initSidebarToggle() {
    var toggleBtn = document.querySelector('.sidebar-toggle');
    var sidebar = document.querySelector('.sidebar');
    var overlay = document.querySelector('.sidebar-overlay');

    if (!toggleBtn || !sidebar) return;

    // Toggle sidebar visibility
    toggleBtn.addEventListener('click', function (e) {
        e.preventDefault();
        sidebar.classList.toggle('show');
        sidebar.classList.toggle('collapsed');

        // Show/hide overlay on mobile
        if (overlay) {
            overlay.classList.toggle('show');
        }

        // Toggle body scroll on mobile
        document.body.classList.toggle('sidebar-open');
    });

    // Close sidebar when overlay is clicked
    if (overlay) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('show');
            sidebar.classList.add('collapsed');
            overlay.classList.remove('show');
            document.body.classList.remove('sidebar-open');
        });
    }

    // Close sidebar on window resize to desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) {
            sidebar.classList.remove('collapsed');
            sidebar.classList.remove('show');
            if (overlay) {
                overlay.classList.remove('show');
            }
            document.body.classList.remove('sidebar-open');
        }
    });
}

/**
 * --------------------------------------------------------------------------
 * 3. Auto-Dismiss Alerts After 5 Seconds
 * --------------------------------------------------------------------------
 * Automatically fades out and removes Bootstrap alert messages.
 */
function initAutoDismissAlerts() {
    var alerts = document.querySelectorAll('.alert-auto-dismiss, .alert-dismissible');

    alerts.forEach(function (alert) {
        // Skip alerts that have the 'no-auto-dismiss' class
        if (alert.classList.contains('no-auto-dismiss')) return;

        setTimeout(function () {
            // Use Bootstrap's alert dismiss if available
            if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            } else {
                // Fallback: fade out manually
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(function () {
                    alert.remove();
                }, 500);
            }
        }, 5000); // 5 seconds delay
    });
}

/**
 * --------------------------------------------------------------------------
 * 4. Confirm Delete with SweetAlert2 (fallback to native confirm)
 * --------------------------------------------------------------------------
 * Intercepts delete actions and shows a confirmation dialog.
 * Usage: Add class "btn-delete" to any delete button/link.
 *        Optionally set data-name="Item Name" for custom message.
 */
function initConfirmDelete() {
    document.addEventListener('click', function (e) {
        var deleteBtn = e.target.closest('.btn-delete, [data-confirm-delete]');
        if (!deleteBtn) return;

        e.preventDefault();

        var itemName = deleteBtn.getAttribute('data-name') || 'item ini';
        var targetUrl = deleteBtn.getAttribute('href') || deleteBtn.getAttribute('data-url');
        var form = deleteBtn.closest('form');

        // Build confirmation message
        var message = 'Apakah Anda yakin ingin menghapus ' + itemName + '?';

        // Check if SweetAlert2 is available
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'swal-themed'
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    if (form) {
                        form.submit();
                    } else if (targetUrl) {
                        window.location.href = targetUrl;
                    }
                }
            });
        } else {
            // Fallback to native confirm
            if (confirm(message)) {
                if (form) {
                    form.submit();
                } else if (targetUrl) {
                    window.location.href = targetUrl;
                }
            }
        }
    });
}

/**
 * --------------------------------------------------------------------------
 * 5. Image Preview on File Input Change
 * --------------------------------------------------------------------------
 * Basic image preview (see image-preview.js for the full-featured version).
 * This provides a simple fallback for pages that only include main.js.
 * Usage: Add data-preview="#previewElementId" to file input.
 */
function initImagePreview() {
    var fileInputs = document.querySelectorAll('input[type="file"][data-preview]');

    fileInputs.forEach(function (input) {
        input.addEventListener('change', function (e) {
            var previewSelector = this.getAttribute('data-preview');
            var previewEl = document.querySelector(previewSelector);

            if (!previewEl || !this.files || !this.files[0]) return;

            var file = this.files[0];

            // Check if file is an image
            if (!file.type.startsWith('image/')) {
                alert('File yang dipilih bukan gambar. Silakan pilih file gambar.');
                this.value = '';
                return;
            }

            var reader = new FileReader();
            reader.onload = function (event) {
                previewEl.src = event.target.result;
                previewEl.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    });
}

/**
 * --------------------------------------------------------------------------
 * 6. Back to Top Button
 * --------------------------------------------------------------------------
 * Shows/hides a "back to top" button based on scroll position.
 * Scrolls smoothly to the top when clicked.
 */
function initBackToTop() {
    var backToTopBtn = document.querySelector('.back-to-top');
    if (!backToTopBtn) return;

    var scrollThreshold = 300; // Show button after scrolling 300px

    // Show/hide on scroll
    window.addEventListener('scroll', function () {
        if (window.scrollY > scrollThreshold) {
            backToTopBtn.classList.add('show');
        } else {
            backToTopBtn.classList.remove('show');
        }
    });

    // Scroll to top on click
    backToTopBtn.addEventListener('click', function (e) {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

/**
 * --------------------------------------------------------------------------
 * 7. Active Sidebar Menu Based on Current URL
 * --------------------------------------------------------------------------
 * Highlights the sidebar nav item that matches the current page URL.
 */
function initActiveMenu() {
    var currentPath = window.location.pathname;
    var currentHref = window.location.href;
    var navLinks = document.querySelectorAll('.sidebar-nav .nav-link');

    if (navLinks.length === 0) return;

    var bestMatch = null;
    var bestMatchLength = 0;

    navLinks.forEach(function (link) {
        // Remove any existing active class
        link.classList.remove('active');

        var linkHref = link.getAttribute('href');
        if (!linkHref || linkHref === '#') return;

        // Normalize the link href
        try {
            var linkUrl = new URL(linkHref, window.location.origin);
            var linkPath = linkUrl.pathname;

            // Check for exact match first
            if (linkPath === currentPath || linkHref === currentHref) {
                if (linkPath.length > bestMatchLength) {
                    bestMatch = link;
                    bestMatchLength = linkPath.length;
                }
            }
            // Check for partial match (current path starts with link path)
            else if (currentPath.startsWith(linkPath) && linkPath !== '/') {
                if (linkPath.length > bestMatchLength) {
                    bestMatch = link;
                    bestMatchLength = linkPath.length;
                }
            }
            // Check for query parameter match (PHP pages using ?page=xxx)
            else if (linkUrl.search && currentHref.includes(linkUrl.search)) {
                if (linkHref.length > bestMatchLength) {
                    bestMatch = link;
                    bestMatchLength = linkHref.length;
                }
            }
        } catch (e) {
            // If URL parsing fails, do simple string comparison
            if (currentHref.includes(linkHref)) {
                if (linkHref.length > bestMatchLength) {
                    bestMatch = link;
                    bestMatchLength = linkHref.length;
                }
            }
        }
    });

    // Apply active class to best match
    if (bestMatch) {
        bestMatch.classList.add('active');
    }
}

/**
 * --------------------------------------------------------------------------
 * 8. Bootstrap Tooltip Initialization
 * --------------------------------------------------------------------------
 * Initializes Bootstrap 5 tooltips on elements with data-bs-toggle="tooltip".
 */
function initBootstrapTooltips() {
    if (typeof bootstrap === 'undefined' || !bootstrap.Tooltip) return;

    var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

/**
 * --------------------------------------------------------------------------
 * 9. Scroll Animations (Intersection Observer)
 * --------------------------------------------------------------------------
 * Adds 'visible' class to elements with animation classes when they
 * enter the viewport. Used on the landing page for fade-in effects.
 */
function initScrollAnimations() {
    var animatedElements = document.querySelectorAll(
        '.fade-in-up, .fade-in-left, .fade-in-right, .fade-in'
    );

    if (animatedElements.length === 0) return;

    // Check if IntersectionObserver is supported
    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target); // Only animate once
                    }
                });
            },
            {
                root: null,
                rootMargin: '0px 0px -50px 0px', // Trigger slightly before fully visible
                threshold: 0.1
            }
        );

        animatedElements.forEach(function (el) {
            observer.observe(el);
        });
    } else {
        // Fallback for older browsers: show all elements immediately
        animatedElements.forEach(function (el) {
            el.classList.add('visible');
        });
    }
}

/**
 * --------------------------------------------------------------------------
 * 10. Navbar Scroll Effect (Landing Page)
 * --------------------------------------------------------------------------
 * Adds 'scrolled' class to the landing navbar when user scrolls down.
 */
function initNavbarScroll() {
    var navbar = document.querySelector('.navbar-landing');
    if (!navbar) return;

    var scrollThreshold = 80;

    function handleScroll() {
        if (window.scrollY > scrollThreshold) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    // Check on load
    handleScroll();

    // Check on scroll
    window.addEventListener('scroll', handleScroll);
}

/**
 * --------------------------------------------------------------------------
 * 11. Utility: Format Number to Indonesian Rupiah
 * --------------------------------------------------------------------------
 * Helper function to format numbers as Indonesian Rupiah currency.
 *
 * @param {number} amount - The number to format
 * @returns {string} Formatted Rupiah string (e.g., "Rp 1.500.000")
 */
function formatRupiah(amount) {
    if (typeof amount !== 'number' || isNaN(amount)) return 'Rp 0';

    return 'Rp ' + amount.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

/**
 * --------------------------------------------------------------------------
 * 12. Utility: Show Toast Notification
 * --------------------------------------------------------------------------
 * Shows a Bootstrap toast or a simple custom notification.
 *
 * @param {string} message - The message to display
 * @param {string} type - The type: 'success', 'danger', 'warning', 'info'
 */
function showToast(message, type) {
    type = type || 'info';

    // Try Bootstrap toast first
    var toastContainer = document.querySelector('.toast-container');

    if (toastContainer && typeof bootstrap !== 'undefined' && bootstrap.Toast) {
        var toastId = 'toast-' + Date.now();
        var bgClass = 'text-bg-' + type;

        var toastHtml = '<div id="' + toastId + '" class="toast ' + bgClass + '" role="alert">' +
            '<div class="toast-header">' +
            '<strong class="me-auto">Notifikasi</strong>' +
            '<button type="button" class="btn-close" data-bs-dismiss="toast"></button>' +
            '</div>' +
            '<div class="toast-body">' + message + '</div>' +
            '</div>';

        toastContainer.insertAdjacentHTML('beforeend', toastHtml);

        var toastElement = document.getElementById(toastId);
        var toast = new bootstrap.Toast(toastElement, { autohide: true, delay: 4000 });
        toast.show();

        // Remove element after hidden
        toastElement.addEventListener('hidden.bs.toast', function () {
            toastElement.remove();
        });
    } else {
        // Fallback: simple alert at top of page
        var alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-' + type + ' alert-dismissible fade show position-fixed';
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 280px; max-width: 400px;';
        alertDiv.innerHTML = message +
            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';

        document.body.appendChild(alertDiv);

        // Auto remove after 4 seconds
        setTimeout(function () {
            alertDiv.style.transition = 'opacity 0.5s';
            alertDiv.style.opacity = '0';
            setTimeout(function () {
                alertDiv.remove();
            }, 500);
        }, 4000);
    }
}
