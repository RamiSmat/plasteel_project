document.addEventListener('DOMContentLoaded', function () {
    var canvas = document.getElementById('signature-pad');
    
    // Only initialize signature pad if canvas exists
    if (canvas) {
        var signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)'
        });

        var clearButton = document.getElementById('clear-signature');
        if (clearButton) {
            clearButton.addEventListener('click', function () {
                signaturePad.clear();
            });
        }

        // Handle form submission
        var form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function (e) {
                var signatureInput = document.getElementById('signature');
                if (signatureInput && !signaturePad.isEmpty()) {
                    signatureInput.value = signaturePad.toDataURL();
                } else if (signatureInput && signaturePad.isEmpty()) {
                    e.preventDefault();
                    alert('Veuillez signer dans la zone de signature.');
                }
            });
        }
    }
});