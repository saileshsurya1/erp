$(document).ready(function() {
    startclock();
})

$(document).ready(function() {
    $('#filter').click(function() { //for filter
        if ($('#currentstatus').val() == '') {
            var currentstatus = 10;
        } else {
            var currentstatus = $('#currentstatus').val();
        }
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var prmcontact = $('#prmcontact').val();
        var companynm = $('#companynm').val();
        var subtypenm = $('#subtypenm').val();
        var workph = $('#workph').val();
        var gsttreat = $('#gsttreat').val();
        var fullname = $('#fullname').val();
        $.ajax({
            url: "mng_crdtr_other_filter.php",
            method: "POST",
            data: {
                from_date: from_date,
                to_date: to_date,
                prmcontact: prmcontact,
                companynm: companynm,
                subtypenm: subtypenm,
                workph: workph,
                gsttreat: gsttreat,
                fullname: fullname,
                currentstatus: currentstatus
            },
            success: function(response) {
                if (response == 5) {
                    alert('Please Select At least One option');
                } else {
                    if (currentstatus == 1) {
                        $("#tab-info-1 #filterdata").html(response);
                        $('#data_Tbl').DataTable({
                            "pagingType": "full_numbers",
                            "searching": false
                        });
                    } else if (currentstatus == 0) {
                        $("#tab-info-2 #filterdata2").html(response);
                        $('#data_Tbl1').DataTable({
                            "pagingType": "full_numbers",
                            "searching": false
                        });
                    } else if (currentstatus == 6) {
                        $("#tab-info-3 #filterdata3").html(response);
                        $('#data_Tbl2').DataTable({
                            "pagingType": "full_numbers",
                            "searching": false
                        });
                    } else if (currentstatus == 10) {
                        $("#tab-info-4 #filterdata4").html(response);
                        $('#data_Tbl3').DataTable({
                            "pagingType": "full_numbers",
                            "searching": false
                        });
                    } else if (currentstatus == 4) {
                        $("#tab-info-5 #filterdata5").html(response);
                        $('#data_Tbl4').DataTable({
                            "pagingType": "full_numbers",
                            "searching": false
                        });
                    } else if (currentstatus == 3) {
                        $("#tab-info-6 #filterdata6").html(response);
                        $('#data_Tbl5').DataTable({
                            "pagingType": "full_numbers",
                            "searching": false
                        });
                    }
                }
            }
        });
    });
});