function getBillType(gst_no){
    if(!gst_no) return;
    $.ajax({
        url: 'get_billtyp_bygst.php',
        type: 'POST',
        data: { gst_no: gst_no },
        success: function(res){
            //console.log("RAW RESPONSE:", res);
            try {
                let data;
                try {
                    data = JSON.parse(res);
                } catch (e) {
                    console.error("Invalid JSON from server:", res);
                    return; // VERY IMPORTANT
                }
                console.log("PARSED DATA:", data);
                var typeMap = {
                    "1": "Supplier",
                    "2": "Vendor",
                    "3": "Transporter"
                };

                $('#bill_type').empty();
                $('#bill_type').append('<option value="">Select Bill Type</option>');
                if(data.bill_type && data.bill_type.length > 0){
                    data.bill_type.forEach(function(type){
                        let label = typeMap[type] || type;
                        $('#bill_type').append(
                            `<option value="${type}">${label}</option>`
                        );
                    });
                } else {
                    $('#bill_type').append('<option value="">No Data</option>');
                }
                if (editMode && initialEditLoad && editData.bill_type) {
                    $('#bill_type').val(editData.bill_type).trigger('change');
                }

            } catch(e){
                console.log("JSON ERROR:", e);
            }
        },

        error: function(xhr){
            console.log("AJAX ERROR:", xhr.responseText);
        }
    });
}
    
function getPartyByType(gst_no, bill_type) {
    $.ajax({
        url: 'get_party_by_type.php',
        type: 'POST',
        data: { gst_no: gst_no, bill_type: bill_type },

        success: function (res) {
            //console.log(res);
            try {
                let data;
                try {
                    data = JSON.parse(res);
                } catch (e) {
                    console.error("Invalid JSON from server:", res);
                    return; // VERY IMPORTANT
                }

                $('#erp_party_name').empty();
                $('#erp_party_name').append('<option value="">Select Party Name</option>');

                if (data.length > 0) {
                    data.forEach(function (row) {
                        $('#erp_party_name').append(
                            `<option value="${row.party_id}">${row.party_name}</option>`
                        );
                    });

                    if (editMode && initialEditLoad && editData.party_id) {
                        $('#erp_party_name').val(editData.party_id).trigger('change');
                    }
                } else {
                    $('#erp_party_name').append('<option value="">No Party Found</option>');
                }


            } catch (e) {
                console.log("JSON ERROR:", e);
            }
        },

        error: function (xhr) {
            console.log("AJAX ERROR:", xhr.responseText);
        }
    });
}

function getInvoiceList(gst_no, bill_type, party_id) {
    //console.log("GST:", gst_no, "TYPE:", bill_type, "PARTY:", party_id);

    $.ajax({
        url: 'get_invoice_by_party.php',
        type: 'POST',
        data: { gst_no: gst_no, bill_type: bill_type, party_id: party_id },
        success: function (res) {
            //console.log("Invoice Response:", res);
            try {
                let data;
                try {
                    data = JSON.parse(res);
                } catch (e) {
                    console.error("Invalid JSON from server:", res);
                    return; // VERY IMPORTANT
                }
                $('#erp_gst_inv_num').empty();
                $('#erp_gst_inv_num').append('<option value="">Select Invoice</option>');
                
                if (data.length > 0) {
                    data.forEach(function (row) {
                          //console.log("ROW:", row);
                        $('#erp_gst_inv_num').append(
                            `<option 
                                value="${row.invoice_number}"
                                data-org="${row.party_org}"
                                data-prj="${row.party_prj}"
                                data-subprj="${row.party_subprj}"
                            >
                                ${row.invoice_number}
                            </option>`
                        );
                    });
                    
                    if (editMode && initialEditLoad && editData.invoice_no) {
                        $('#erp_gst_inv_num').val(editData.invoice_no).trigger('change');
                        // edit loading finished
                        initialEditLoad = false;
                    }
                } else {
                    $('#erp_gst_inv_num').append('<option>No Invoice Found</option>');
                }

            } catch (e) {
                console.log("JSON ERROR:", e);
            }
        },

        error: function (xhr) {
            console.log("AJAX ERROR:", xhr.responseText);
        }
    });
}

function getInvoiceDetails(gst_no, bill_type, party_id, invoice_number) {
    $.ajax({
        url: 'get_invoice_details.php',
        type: 'POST',
        data: {
            gst_no: gst_no,
            bill_type: bill_type,
            party_id: party_id,
            invoice_number: invoice_number
        },

        success: function (res) {
            //console.log("Invoice Details:", res);
            try {
               let data;
                try {
                    data = JSON.parse(res);
                } catch (e) {
                    console.error("Invalid JSON from server:", res);
                    return; // VERY IMPORTANT
                }

                if (data) {
                    $('#erp_inv_date').val(data.invoice_date);
                    $('#erp_inv_value').val(data.invoice_value);
                    $('#erp_pos').val(data.place_of_supply);

                    $('#erp_taxable').val(data.taxable_value);
                    $('#erp_igst').val(data.igst);
                    $('#erp_cgst').val(data.cgst);
                    $('#erp_sgst').val(data.sgst);
                    $('#erp_cess').val(data.cess);
                }

            } catch (e) {
                console.log("JSON ERROR:", e);
            }
        },

        error: function (xhr) {
            console.log("AJAX ERROR:", xhr.responseText);
        }
    });
}

function validateInvoiceDifference() {

    let gst_value = parseFloat($('#invoice_value').val()) || 0;
    let erp_value = parseFloat($('#erp_inv_value').val()) || 0;

    let diff = Math.abs(gst_value - erp_value);

    //console.log("GST:", gst_value, "ERP:", erp_value, "DIFF:", diff);

    if (diff <= 1) {
        //  Allow submit
        $('#imprtsbmt').prop('disabled', false);

        $('#imprtsbmt').removeClass('btn-danger').addClass('btn-success');
    } else {
        //  Block submit
        $('#imprtsbmt').prop('disabled', true);

        $('#imprtsbmt').removeClass('btn-success').addClass('btn-danger');

        Swal.fire({
            icon: 'warning',
            title: 'Invoice Mismatch',
            text: 'Difference is greater than ₹1. Cannot assign.',
        });
    }
}

function dmy(dt){
    if(!dt || dt === '0000-00-00 00:00:00') return '0000-00-00';
    let d = new Date(dt);
    return ('0'+d.getDate()).slice(-2)+'-'+('0'+(d.getMonth()+1)).slice(-2)+'-'+d.getFullYear();
}