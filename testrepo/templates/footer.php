<?php
// Define BASE_URL if not already defined
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/testrepo/');
}
?>
<!-- Bootstrap JS -->
<script src="<?php echo BASE_URL; ?>js/bootstrap.bundle.min.js"></script>

<!-- Signature Pad JS - Only load if canvas exists -->
<script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature_pad.min.js"></script>
<script>
// Only initialize signature pad if canvas exists
document.addEventListener('DOMContentLoaded', function() {
    var canvas = document.getElementById('signature-pad');
    if (canvas) {
        // Load signature.js only when canvas exists
        var script = document.createElement('script');
        script.src = '<?php echo BASE_URL; ?>js/signature.js';
        document.head.appendChild(script);
    }
});
</script>

<!--
NEW: Add jQuery library from a CDN
-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!--
NEW: Add the dynamic search script
-->
<script>
// Function to handle the admin's "Approve" click
function validateRequest(requestId) {
    // Use showConfirmation if available, otherwise fallback to confirm
    if (typeof showConfirmation === 'function') {
        showConfirmation('Are you sure you want to approve this request?', function() {
            proceedWithValidation(requestId);
        });
    } else {
        if (!confirm('Are you sure you want to approve this request?')) {
            return;
        }
        proceedWithValidation(requestId);
    }
}

function proceedWithValidation(requestId) {
    $.ajax({
        url: '<?php echo BASE_URL; ?>ajax_validate_request.php',
        type: 'POST',
        data: {
            request_id: requestId
        },
        success: function(response) {
            if (response === 'success') {
                // Find the table row for this request
                var row = $('#request-row-' + requestId);
                
                // Update the status cell
                row.find('.status-cell').text('Validated');
                
                // Remove the approve button
                row.find('.approve-btn').remove();
                
                // Add a temporary success highlight
                row.addClass('table-success');
                setTimeout(function() {
                    row.removeClass('table-success');
                }, 2000);
            } else {
                // Use showError if available, otherwise fallback to console
                if (typeof showError === 'function') {
                    showError('An error occurred while validating the request.');
                } else {
                    console.error('An error occurred while validating the request.');
                }
            }
        }
    });
}

// Existing search functionality
$(document).ready(function() {
    $('#requestSearchInput').on('keyup', function() {
        var searchTerm = $(this).val();
        
        $.ajax({
            url: '<?php echo BASE_URL; ?>ajax_search_requests.php',
            type: 'POST',
            data: {
                searchTerm: searchTerm
            },
            success: function(response) {
                $('#requestsTableBody').html(response);
            },
            error: function() {
                $('#requestsTableBody').html('<tr><td colspan="5" class="text-center text-danger">An error occurred.</td></tr>');
            }
        });
    });
});
</script>

</body>
</html>