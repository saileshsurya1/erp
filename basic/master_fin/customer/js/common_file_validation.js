function validateAttachment(inputId, fieldName, allowedExtensions, maxSizeMB) {
  var input = document.getElementById(inputId);
  if (!input || input.files.length === 0) return true;

  var file = input.files[0];
  var parts = file.name.split('.');
  var extension = parts.length > 1 ? parts.pop().toLowerCase() : '';

  var mimeMap = {
    jpg: ['image/jpeg'],
    jpeg: ['image/jpeg'],
    png: ['image/png'],
    pdf: ['application/pdf']
  };

  var fail = function (msg) {
    alert(fieldName + ': ' + msg);
    input.value = '';
    $(input).css("border", "1px solid #ec1313");
    input.focus();
    return false;
  };

  if (!allowedExtensions.includes(extension)) {
    return fail('Only ' + allowedExtensions.join(', ').toUpperCase() + ' files are allowed.');
  }

  if (file.type && mimeMap[extension] && !mimeMap[extension].includes(file.type)) {
    return fail('Invalid file type.');
  }

    if (extension === 'pdf' && file.size >= maxSizeMB * 1024 * 1024) {
        return fail('PDF file size must be less than ' + maxSizeMB + ' MB.');
    }

  return true;
}

function validateOtherAttachments(maxSizeMB) {
    var allowed = ['jpg', 'jpeg', 'png', 'pdf'];
    var isValid = true;

    $("input[type='file'][name='other_attach[]']").each(function () {
        var input = this;

        // Skip empty file inputs
        if (!input.files || input.files.length === 0) {
            return true;
        }

        var file = input.files[0];
        var parts = file.name.split('.');
        var ext = parts.length > 1
            ? parts.pop().toLowerCase()
            : '';

        var msg = '';

        // Extension validation
        if (allowed.indexOf(ext) === -1) {
            msg = 'Only JPG, JPEG, PNG and PDF files are allowed.';
        }
        // MIME type validation
        else {
            var mimeMap = {
                jpg: ['image/jpeg'],
                jpeg: ['image/jpeg'],
                png: ['image/png'],
                pdf: ['application/pdf']
            };

            if (
                file.type &&
                mimeMap[ext] &&
                !mimeMap[ext].includes(file.type)
            ) {
                msg = 'Invalid file type.';
            }
        }

        // File size validation
        // if (!msg && file.size >= maxSizeMB * 1024 * 1024) {
        //     msg = 'File size must be less than ' + maxSizeMB + ' MB.';
        // }
        if (!msg && ext === 'pdf' && file.size >=  maxSizeMB * 1024 * 1024) {
            msg = 'PDF file size must be less than ' + maxSizeMB + ' MB.';
        }

        if (msg) {
            alert('Other Attachment: ' + msg);

            input.value = '';
            $(input).css('border', '1px solid #ec1313');
            input.focus();

            isValid = false;

            return false; // Stop .each() loop
        } else {
            $(input).css('border', '');
        }
    });

    return isValid;
}