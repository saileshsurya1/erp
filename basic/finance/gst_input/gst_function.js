/**************************Retuen period validation***********************/
function validateReturnPeriod(val, rowNum) {
    var rawValue = val ? val.toString().trim() : '';
    var period = rawValue;

    //  Empty check
    if (!period) {
        Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Return Period is mandatory.
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    period = period.replace(/\s+/g, '');

    // Map full month → short month
    var monthMap = {
        "JANUARY": "Jan", "FEBRUARY": "Feb", "MARCH": "Mar",
        "APRIL": "Apr", "MAY": "May", "JUNE": "Jun",
        "JULY": "Jul", "AUGUST": "Aug", "SEPTEMBER": "Sep",
        "OCTOBER": "Oct", "NOVEMBER": "Nov", "DECEMBER": "Dec"
    };

    // Match: Month + ' + 2 digit year
    var match = period.match(/^([A-Za-z]+)'(\d{2})$/);

    if (!match) {
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Return Period</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid value → 
                    <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>
                    Expected format:<br>
                    ✔ Nov'25<br>
                    ✔ November'25
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    var monthInput = match[1].toUpperCase();
    var year = match[2];

    var finalMonth;

    if (monthMap[monthInput]) {
        finalMonth = monthMap[monthInput];
    } else {
        var shortMonths = ["JAN","FEB","MAR","APR","MAY","JUN","JUL","AUG","SEP","OCT","NOV","DEC"];

        if (shortMonths.includes(monthInput)) {
            finalMonth = monthInput.charAt(0) + monthInput.slice(1).toLowerCase();
        } else {
            Swal.fire({
                icon: 'error',
                title: '<span style="color:red;">Invalid Month</span>',
                html: `<span class='swal-bold-text'>
                        <b>Row ${rowNum}:</b> Invalid value → 
                        <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>
                        ❌ "${match[1]}" is not a valid month name.
                      </span>`,
                confirmButtonColor: '#198754'
            });
            throw new Error('stop');
        }
    }
    var finalPeriod = finalMonth + "'" + year;
    return finalPeriod;
}

/**************************Source validation***********************/
function validateSource(val, rowNum) {
    var rawValue = val ? val.toString().trim() : '';
    // Optional field → allow blank
    if (!rawValue) {
        return '';
    }
    var source = rawValue.toUpperCase();

    // Allow only E-INVOICE
    if (source !== 'E-INVOICE') {

        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Source</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid value entered → 
                    <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>
                    ✔ Only allowed value:<br>
                    <span style="color:green;">
                        <b>E-INVOICE</b>
                    </span>
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }

    return source;
}
/**************************IRN validation***********************/
function validateIRN(val, rowNum, source = '') {
    var rawValue = val ? val.toString().trim() : '';
    var irn = rawValue.toUpperCase();

    // Optional field
    if (!irn) {
        return '';
    }

    // Invalid characters
    var invalidChars = rawValue.replace(/[A-Za-z0-9]/g, '');

    // Length check
    if (irn.length !== 64) {

        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid IRN</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid value → 
                    <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>

                    ❌ Length must be exactly <b>64 characters</b><br>
                    Current length: <b>${irn.length}</b>
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }

    // Character validation
    if (!/^[A-Z0-9]+$/.test(irn)) {

        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid IRN</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid value → 
                    <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>

                    ❌ Invalid characters found:
                    <span style="color:#dc3545;"><b>${invalidChars}</b></span><br><br>

                    ✔ Only A-Z and 0-9 allowed
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }

    return irn;
}
/**************************Reason validation***********************/
function validateReason(val, rowNum) {
    var rawValue = val ? val.toString().trim() : '';

    // Optional field → allow blank
    if (!rawValue) {
        return '';
    }

    var reason = rawValue;

    var pattern = /^[A-Za-z0-9 &().,\/:-]+$/;

    // Find invalid characters
    var invalidChars = rawValue.replace(/[A-Za-z0-9 &().,\/:-]/g, '');

    if (!pattern.test(reason)) {
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Reason</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid value → 
                    <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>

                    ❌ Invalid characters: 
                    <span style="color:#dc3545;"><b>${invalidChars}</b></span><br><br>

                    ✔ Allowed:
                    Alphabets, numbers, space, & ( ) . , / : -
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }

    return reason;
}
/**************************ITC Availability validation***********************/
function validateITCAvailability(val, rowNum) {

    var rawValue = val !== undefined && val !== null
        ? val.toString().trim()
        : '';

    // Mandatory check
    if (!rawValue) {

        Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> ITC Availability is mandatory.
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }

    var itc = rawValue.toUpperCase();

    // Allowed values only
    var validITC = ["YES", "NO"];

    if (!validITC.includes(itc)) {

        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid ITC Availability</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid value → 
                    <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>

                    ✔ Allowed values only:<br>
                    <span style="color:green;"><b>YES</b></span> / 
                    <span style="color:green;"><b>NO</b></span>
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }

    return itc;
}
/**************************place of Supply validation***********************/
var validStates = [
    "ANDHRA PRADESH","ARUNACHAL PRADESH","ASSAM","BIHAR","CHHATTISGARH","GOA","GUJARAT","HARYANA",
    "HIMACHAL PRADESH","JHARKHAND","KARNATAKA","KERALA","MADHYA PRADESH","MAHARASHTRA","MANIPUR","MEGHALAYA","MIZORAM",
    "NAGALAND","ODISHA","PUNJAB","RAJASTHAN","SIKKIM","TAMIL NADU","TELANGANA","TRIPURA","UTTAR PRADESH","UTTARAKHAND","WEST BENGAL"
];
/**********************place of supply*************************************** */
function validatePlaceOfSupply(val, rowNum) {
    var pos = val ? val.toString().trim().toUpperCase() : '';

    //  Empty check
    if (!pos) {
        Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'><b>Row ${rowNum}:</b> Place of Supply is mandatory.</span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    //  Only alphabets + space allowed
    var pattern = /^[A-Z ]+$/;
    if (!pattern.test(pos)) {
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Place of Supply</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid characters found.<br>
                    Entered: <span style="color:#dc3545;font-weight:bold;">"${pos}"</span><br>
                    ✔ Only alphabets and spaces allowed.
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    //  Check valid state
    if (!validStates.includes(pos)) {
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid State</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid state entered.<br>
                    Entered: <span style="color:#dc3545;font-weight:bold;">"${pos}"</span>
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    return pos; //  
}
/***************************************************** */
/**************************Place of Supply validation***********************/
function validatesupplyrevcharge(val, rowNum) {
    var rawValue = val ? val.toString().trim() : '';
    var pos = rawValue.toUpperCase();
    // Empty check
    if (!pos) {
        Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Supply Attract Reverse Charge is mandatory.
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }
    // Allowed values only
    var allowedValues = ['YES', 'NO'];
    if (!allowedValues.includes(pos)) {
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Supply Attract Reverse Charge</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b><br><br>
                    Entered Value:
                    <span style="color:#d63384;">
                        <b>${rawValue}</b>
                    </span><br><br>
                    ✔ Allowed Values Only:<br>
                    <span style="color:green;"><b>YES</b></span><br>
                    <span style="color:green;"><b>NO</b></span>
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }
    return pos;
}
/*************************************************/
/**************************Invoice Type validation***********************/
function validateInvoiceType(val, rowNum) {
    var rawValue = val ? val.toString().trim() : '';
    var type = rawValue.toUpperCase();
    // Empty check
    if (!type) {
        Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invoice Type is mandatory.
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }
    // Allowed values only
    var allowedTypes = ['REGULAR', 'COMPOSITION'];
    if (!allowedTypes.includes(type)) {
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Invoice Type</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid Invoice Type entered<br><br>
                    Entered:
                    <span style="color:#d63384;">
                        <b>${rawValue}</b>
                    </span><br><br>
                    ✔ Allowed values only:<br>
                    • Regular<br>
                    • Composition
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }
    return type;
}

/**************************Invoice Number validation***********************/
function validateInvoiceNumber(val, rowNum) {
    var rawValue = val ? val.toString().trim() : '';
    var invoice = rawValue.toUpperCase();
    // Empty check
    if (!invoice) {
        Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invoice Number is mandatory.
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }

    // Allow Alphabets, Numbers, Space, / and -
    var pattern = /^[A-Z0-9\/\- ]+$/;
    if (!pattern.test(invoice)) {
        var invalidChars = rawValue.replace(/[A-Za-z0-9\/\- ]/g, '');

        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Invoice Number</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b><br><br>
                    Entered Value:
                    <span style="color:#d63384;">
                        <b>${rawValue}</b>
                    </span><br><br>
                    ❌ Invalid characters:
                    <span style="color:#dc3545;">
                        <b>${invalidChars || 'None'}</b>
                    </span><br><br>
                    ✔ Allowed:
                    Alphabets, Numbers, Space, /, -
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }
    return invoice;
}
/**************************org name validation***********************/
function validatetradeName(nameRaw, rowNum) {
    var rawValue = nameRaw ? nameRaw.toString().trim() : '';
    var name = rawValue.toUpperCase();

    //  Empty check
    if (!name) {
        Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Trade/Legal Name is mandatory.
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    //  Normalize spaces
    name = name.replace(/\s+/g, ' ').trim();

    // //  Match with DB list
    // var isValid = prj_organisation.some(function (org) {
    //     return org.trim().toUpperCase() === name;
    // });

    // if (!isValid) {
    //     //  Find invalid characters (optional extra safety)
    //     var invalidChars = rawValue.replace(/[A-Za-z0-9 &().-]/g, '');

    //     Swal.fire({
    //         icon: 'error',
    //         title: '<span style="color:red;">Invalid Organisation</span>',
    //         html: `<span class='swal-bold-text'>
    //                 <b style="color:#dc3545;">Row ${rowNum}:</b> Organisation not found<br><br>
    //                 Entered: 
    //                 <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>
    //                 ❌ Invalid characters: 
    //                 <span style="color:#dc3545;"><b>${invalidChars || 'None'}</b></span><br><br>
    //                 ❌ Issue: 
    //                 <span style="color:#dc3545;"><b>Not available in organisation list</b></span>
    //               </span>`,
    //         confirmButtonColor: '#198754'
    //     });

    //     throw new Error('stop');
    // }

    return name; //  valid
}
/*************************** function for gst no************/
function validateGSTIN(gstinRaw, rowNum) {
    var rawValue = gstinRaw ? gstinRaw.toString().trim() : '';
    var gstin = rawValue.toUpperCase();

    //  Empty check
    if (!gstin) {
        Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> GSTIN is mandatory.
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    //  Space check
    if (/\s/.test(gstin)) {
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid GSTIN</span>',
            html: `<span class='swal-bold-text'>
                    <b style="color:#dc3545;">Row ${rowNum}:</b> GSTIN should not contain spaces<br><br>

                    Entered: 
                    <span style="color:#d63384;"><b>${rawValue}</b></span>
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    //  Invalid characters
    if (!/^[A-Z0-9]+$/.test(gstin)) {

        var invalidChars = rawValue.replace(/[A-Za-z0-9]/g, '');
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid GSTIN</span>',
            html: `<span class='swal-bold-text'>
                    <b style="color:#dc3545;">Row ${rowNum}:</b> Invalid GSTIN characters<br><br>

                    Entered: 
                    <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>

                    ❌ Invalid characters: 
                    <span style="color:#dc3545;"><b>${invalidChars || 'None'}</b></span><br><br>

                    ✔ Only alphabets and numbers allowed
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }
    return gstin; //  valid
}

/***************************function for validation amount tax ************/
function validateTaxRate(value, rowNum, fieldName) {

    let rawValue = value !== undefined && value !== null
        ? value.toString().trim()
        : '';

    // Optional field
    if (!rawValue) {
        return '';
    }

    let numericVal;

    // If original value is number from Excel
    if (typeof value === 'number') {

        // Excel percentage handling
        if (value <= 1) {
            numericVal = value * 100;
        } else {
            numericVal = value;
        }

    } else {

        let val = rawValue.replace(/\s+/g, '');

        // Validation
        if (!/^\d+(\.\d+)?%?$/.test(val)) {

            let invalidChars = rawValue.replace(/[0-9.%]/g, '');

            Swal.fire({
                icon: 'error',
                title: 'Invalid Tax Rate',
                html: `Row ${rowNum}: Invalid Tax Rate`,
                confirmButtonColor: '#198754'
            });

            throw new Error('stop');
        }

        numericVal = parseFloat(val.replace('%', ''));
    }

    return numericVal + '%';
}
/*********************function for validate date */
function validateAndFormatDate(dateRaw, rowNum, fieldName) {
    let rawValue = dateRaw ? dateRaw.toString().trim() : '';

    //  Excel numeric date convert
    if (!isNaN(dateRaw) && Number(dateRaw) > 30000 && Number(dateRaw) < 60000) {
        const excelDate = new Date((Number(dateRaw) - 25569) * 86400 * 1000);
        const d = String(excelDate.getDate()).padStart(2, '0');
        const m = String(excelDate.getMonth() + 1).padStart(2, '0');
        const y = excelDate.getFullYear();
        rawValue = `${d}-${m}-${y}`;
    }

    //  Empty check
    if (!rawValue) {
        Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> ${fieldName} is mandatory.
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    let cleanInput = rawValue.replace(/\s+/g, '');

    //  Invalid characters
    if (/[^0-9\/-]/.test(cleanInput)) {
        let invalidChars = rawValue.replace(/[0-9\/-]/g, '');

        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Date</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid characters in ${fieldName}<br><br>
                    Entered: 
                    <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>
                    ❌ Invalid characters: 
                    <span style="color:#dc3545;"><b>${invalidChars}</b></span><br><br>
                    ✔ Only digits, / and - allowed
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    //  Separator check
    const separators = (cleanInput.match(/[\/-]/g) || []);
    if (separators.length !== 2 || separators[0] !== separators[1]) {
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Date Format</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Use same separator<br><br>
                    Entered: 
                    <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>
                    ✔ Allowed: dd-mm-yyyy OR dd/mm/yyyy
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    let cleanDate = cleanInput.replace(/\//g, '-');
    const match = cleanDate.match(/^(\d{1,2})-(\d{1,2})-(\d{4})$/);

    //  Format check
    if (!match) {
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Date Format</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid format<br><br>
                    Entered: 
                    <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>
                    ✔ Expected format: dd-mm-yyyy
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    let day = parseInt(match[1], 10);
    let month = parseInt(match[2], 10);
    let year = parseInt(match[3], 10);

    const dateObj = new Date(year, month - 1, day);

    //  Invalid calendar date
    if (
        dateObj.getFullYear() !== year ||
        dateObj.getMonth() !== (month - 1) ||
        dateObj.getDate() !== day
    ) {
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Date</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Not a valid calendar date<br><br>
                    Entered: 
                    <span style="color:#d63384;"><b>${rawValue}</b></span>
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    //  Final formatted value
    let finalDate = `${String(day).padStart(2,'0')}-${String(month).padStart(2,'0')}-${year}`;

    return finalDate;
}
/********************************************* */
/***************************function for validation amount tax ********************* */
function validateNumber(value, rowNum, fieldName) {
    let rawValue = value ? value.toString().trim() : '';
    let val = rawValue.replace(/,/g, '').trim();

    //  Empty check
    if (!val) {
        Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> ${fieldName} is mandatory.
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }

    //  Invalid number check
    if (!/^\d+(\.\d+)?$/.test(val)) {
        let invalidChars = rawValue.replace(/[0-9.,]/g, '');
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Number</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid numeric value in <b>${fieldName}</b><br><br>
                    Entered: 
                    <span style="color:#d63384;"><b>${rawValue}</b></span><br><br>
                    ❌ Invalid characters: 
                    <span style="color:#dc3545;"><b>${invalidChars || 'None'}</b></span><br><br>
                    ✔ Only numbers and decimal allowed (e.g., 100, 100.50)
                  </span>`,
            confirmButtonColor: '#198754'
        });
        throw new Error('stop');
    }
    return val;
}
/***************************End function for validation amount tax  */
function validateOptionalNumber(value, rowNum, fieldName) {
    let rawValue = value ? value.toString().trim() : '';
    // Empty = treat as 0
    if (rawValue === '') {
        return 0;
    }
    let val = rawValue.replace(/,/g, '').trim();
    // Number validation
    if (!/^\d+(\.\d+)?$/.test(val)) {
        let invalidChars = rawValue.replace(/[0-9.,]/g, '');
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Number</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid numeric value in <b>${fieldName}</b><br><br>
                    Entered:
                    <span style="color:#d63384;">
                        <b>${rawValue}</b>
                    </span><br><br>
                    ❌ Invalid characters:
                    <span style="color:#dc3545;">
                        <b>${invalidChars || 'None'}</b>
                    </span><br><br>
                    ✔ Only numbers and decimal allowed
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }

    return parseFloat(val);
}
/*************************** GST Tax Validation ***************************/
function validateGSTAmounts(igst, cgst, sgst, rowNum) {
    igst = parseFloat(igst || 0);
    cgst = parseFloat(cgst || 0);
    sgst = parseFloat(sgst || 0);

    // IGST with CGST/SGST not allowed
    if (igst > 0 && (cgst > 0 || sgst > 0)) {
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid GST Tax</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b><br><br>
                    ❌ IGST cannot be entered together with CGST/SGST<br><br>
                    Entered Values:<br>
                    IGST : <b>${igst}</b><br>
                    CGST : <b>${cgst}</b><br>
                    SGST : <b>${sgst}</b>
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }
    // CGST and SGST should be equal
    if ((cgst > 0 || sgst > 0) && cgst !== sgst) {
        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid GST Split</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b><br><br>
                    ❌ CGST and SGST must be equal<br><br>
                    Entered Values:<br>
                    CGST : <b>${cgst}</b><br>
                    SGST : <b>${sgst}</b>
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }
    return true;
}
/********************************************************* */
/*************************** Invoice Total Validation ***************************/
// function validateInvoiceTotal(invoiceValue, taxableValue, igst, cgst, sgst,rowNum) {
//     invoiceValue = parseFloat(invoiceValue || 0);
//     taxableValue = parseFloat(taxableValue || 0);
//     igst = parseFloat(igst || 0);
//     cgst = parseFloat(cgst || 0);
//     sgst = parseFloat(sgst || 0);

//     // Expected invoice total
//     var expectedTotal =
//         taxableValue +
//         igst +
//         cgst +
//         sgst;

//     // Round to 2 decimals
//     expectedTotal = parseFloat(expectedTotal.toFixed(2));
//     invoiceValue = parseFloat(invoiceValue.toFixed(2));

//     // Allow rounded values
//     var floorValue = Math.floor(expectedTotal);
//     var ceilValue  = Math.ceil(expectedTotal);

//     // Validation
//     if (invoiceValue !== expectedTotal &&
//         invoiceValue !== floorValue &&
//         invoiceValue !== ceilValue) {

//         Swal.fire({
//             icon: 'error',
//             title: '<span style="color:red;">Invalid Invoice Value</span>',
//             html: `<span class='swal-bold-text'>
//                     <b>Row ${rowNum}:</b><br><br>
//                     ❌ Invoice Value mismatch<br><br>
//                     Formula:<br>
//                     <b>
//                     Invoice Value = Taxable Value + IGST + CGST + SGST
//                     </b><br><br>
//                     Entered Values:<br>
//                     Invoice Value : <b>${invoiceValue}</b><br>
//                     Taxable Value : <b>${taxableValue}</b><br>
//                     IGST : <b>${igst}</b><br>
//                     CGST : <b>${cgst}</b><br>
//                     SGST : <b>${sgst}</b><br><br>
//                     Expected Invoice Value :
//                     <span style="color:green;">
//                         <b>${expectedTotal}</b>
//                     </span><br><br>
//                     Allowed Values :
//                     <span style="color:blue;">
//                         <b>${floorValue}</b>,
//                         <b>${ceilValue}</b>,
//                         or exact value
//                         <b>${expectedTotal}</b>
//                     </span>
//                   </span>`,
//             confirmButtonColor: '#198754'
//         });
//         throw new Error('stop');
//     }
//     return true;
// }
/***********************irn date************************** */
/**************************IRN Date validation***********************/
function validateIRNDate(dateRaw, rowNum, irn = '') {
    let rawValue = dateRaw ? dateRaw.toString().trim() : '';
    // Not mandatory
    // If blank → allow
    if (!rawValue) {
        return '';
    }
    // If user entered IRN Date → validate format
    return validateAndFormatDate(rawValue, rowNum, 'IRN Date');
}
/************************************************* */
/*************************** CESS AMOUNT Validation ***************************/
function validateCessAmount(value, rowNum, fieldName) {

    let rawValue = value !== undefined && value !== null
        ? value.toString().trim()
        : '';

    // Mandatory field
    // Blank not allowed
    if (rawValue === '') {

        Swal.fire({
            icon: 'warning',
            title: '<span style="color:red;">Invalid Data</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> ${fieldName} is mandatory.
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }

    let val = rawValue.replace(/,/g, '').trim();

    // Number validation
    if (!/^\d+(\.\d+)?$/.test(val)) {

        let invalidChars = rawValue.replace(/[0-9.,]/g, '');

        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Invalid Number</span>',
            html: `<span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b> Invalid numeric value in <b>${fieldName}</b><br><br>

                    Entered:
                    <span style="color:#d63384;">
                        <b>${rawValue}</b>
                    </span><br><br>

                    ❌ Invalid characters:
                    <span style="color:#dc3545;">
                        <b>${invalidChars || 'None'}</b>
                    </span><br><br>

                    ✔ Allowed:
                    0, 100, 100.50
                  </span>`,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }

    // 0 allowed
    return parseFloat(val);
}

//*********************************************** */
function validateReturnPeriodAgainstInvoiceDate(invoiceDate, returnPeriod, rowNum) {

    // Convert Invoice Date (DD-MM-YYYY)
    let dateStr = invoiceDate.replace(/\//g, '-');
    let parts = dateStr.split('-');

    let day   = parseInt(parts[0], 10);
    let month = parseInt(parts[1], 10);
    let year  = parseInt(parts[2], 10);

    const monthNames = [
        "Jan", "Feb", "Mar", "Apr", "May", "Jun",
        "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
    ];

    let expectedReturnPeriod =
        monthNames[month - 1] + "'" + year.toString().slice(-2);

    if (
        returnPeriod.toUpperCase() !==
        expectedReturnPeriod.toUpperCase()
    ) {

        Swal.fire({
            icon: 'error',
            title: '<span style="color:red;">Return Period Mismatch</span>',
            html: `
                <span class='swal-bold-text'>
                    <b>Row ${rowNum}:</b><br><br>

                    Invoice Date :
                    <span style="color:#0d6efd;">
                        <b>${invoiceDate}</b>
                    </span><br><br>

                    Entered Return Period :
                    <span style="color:#dc3545;">
                        <b>${returnPeriod}</b>
                    </span><br><br>

                    Expected Return Period :
                    <span style="color:green;">
                        <b>${expectedReturnPeriod}</b>
                    </span>
                </span>
            `,
            confirmButtonColor: '#198754'
        });

        throw new Error('stop');
    }

    return true;
}

/*********************************************** */
/***********excel instruction */
function showInstructions() {
    Swal.fire({
        width: 900,
        html: `
        <div style="background:#d1e7dd; color:green; padding:12px; font-size:18px; font-weight:bold;
            border-top-left-radius:5px; border-top-right-radius:5px;">
            📘 Excel Upload Instructions
        </div>
        <div style="text-align:left; max-height:500px; overflow-y:auto; font-size:14px; line-height:1.7; padding:10px;">
        <h4 style="color:#198754; font-weight:700;">◆ General Rules</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Use only the <b>provided sample Excel</b></li>
            <li>Do NOT change column names or order</li>
            <li>No blank rows between records</li>
            <li>Remove extra spaces before uploading</li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ GSTIN</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>GSTIN is mandatory</li>
            <li>Only <b>A-Z</b> and <b>0-9</b> allowed</li>
            <li>No spaces or special characters allowed</li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Trade / Legal Name</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Mandatory field</li>           
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Invoice Number</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Invoice Number is Mandatory</li>
            <li>Allowed: <b>A-Z</b>, <b>0-9</b>, <b>/</b>, <b>-</b></li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Invoice Type</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Mandatory field</li>
            <li>Allowed values only:<b>REGULAR</b>,<b>COMPOSITION</b></li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Dates</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Mandatory date fields cannot be blank</li>
            <li>Allowed formats:<b>DD-MM-YYYY</b>,<b>DD/MM/YYYY</b></li>
            <li>Only valid calendar Dates Allowed</li>            
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Amount Fields</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Only numeric values allowed</li>          
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Optional Amount Fields</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>If blank, value will be treated as <b>0</b></li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ GST Tax Validation</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>IGST cannot be entered together with CGST/SGST</li>
            <li>CGST and SGST must be equal</li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Invoice Total Validation</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Invoice Value must match:</li>
            <li><b>Taxable Value + IGST + CGST + SGST</b></li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Place of Supply / State</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Mandatory field</li>
            <li>Must be a valid Indian State Name</li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Supply Attract Reverse Charge</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Mandatory field</li>
            <li>Allowed values only: <b>YES</b> or <b>NO</b></li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Return Period</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Mandatory field</li>
            <li>Allowed formats:<b>Nov'25</b>,<b>November'25</b></li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ ITC Availability</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Mandatory field</li>
            <li>Allowed Values Only:<b>YES</b> or <b>NO</b></li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Reason</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Optional field</li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Tax Rate</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Optional field</li>
            <li>Allowed formats:10%</li>
            <li>% symbol must be at the end</li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ Source</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Optional field</li>
            <li>Only allowed value: <b>E-INVOICE</b></li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ IRN</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Optional field</li>
            <li>If entered, Must be exactly <b>64 characters</b></li>        
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ IRN Date</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Optional field</li>
            <li>If entered, valid date format is required</li>
            <li>Allowed formats:<b>DD-MM-YYYY</b>,<b>DD/MM/YYYY</b></li>
        </ul>
        <h4 style="color:#198754; font-weight:700;">◆ CESS Amount</h4>
        <ul style="font-size:15px; margin-left:15px;">
            <li>Mandatory field</li>
            <li>Only numeric values allowed</li>
        </ul>
        </div>
        `,
        confirmButtonColor: '#198754'
    });
}