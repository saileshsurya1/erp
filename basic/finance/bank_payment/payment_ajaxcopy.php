<script>
    $(document).ready(function() {
        $('.parent-panel li a').click(function() {
            var parentThis = $(this),
                dataAttr = parentThis.data('attr').toLowerCase();

            $('.parent-panel li, .child-panel li').removeClass('active');
            parentThis.parent().addClass('active');

            $('.panel-body .child-panel').each(function() {
                var childPanel = $(this);
                if (childPanel.data('value').toLowerCase() === dataAttr) {
                    childPanel.slideToggle(1000, function() {
                        if (childPanel.css('display') === 'none') {
                            parentThis.parent().removeClass('active');
                            parentThis.children().removeClass('active');
                        }
                    });
                } else {
                    childPanel.slideUp();
                }
            });
        });
    });
    function fetch_bodyexpreq(current, start, pgNm) {
        var limit = $('#maxRows').val();
        var organisation = $('#organisation').val();
        var req_number = $('#req_number').val();
        var req_to = $('#req_to').val();
        var req_amount = $('#req_amount').val();
        var query = "<?php echo $query; ?>";
        if (pgNm == '') {
            //pgNm = "<?php //echo $_SESSION['pageName']; ?>";
            var pageformhidden = $("#hidenpageiname").val();
            pgNm = pageformhidden;
        }
        if (organisation != '') {
            query += " AND x.`prj_org_id` = '" + organisation + "' ";
        }
        if (req_number != '') {
            query += " AND x.req_no  Like '" + req_number + "' ";
        }
        if (req_to != '') {
            query += " AND x.req_for  ='" + req_to + "'";
        }
        if (req_amount != '') {
            query += " AND x.total_amount  ='" + req_amount + "'";
        }
        sortby = " ORDER BY `x`.`id` DESC ";
        query += sortby;
        console.log(query);
        $.ajax({
            url: "get_data_allpending.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                console.log(obj);
                $('#dk').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                $('#hidenpageiname').val(obj['pagneNum']);

            }
        })
    }

    // function fetch_bodyFin(current, start, pgNm) {
    //     var limit = $('#maxRowsFin').val();
    //     if (pgNm == '') {
    //         var pageformhidden = $("#hidenpageiname").val();
    //         pgNm = pageformhidden;
    //     }
    //     if (pgNm == 'sup') {
    //         var query ="SELECT x.*,x.id AS reqid,y.fullname,z.*,s.organisation FROM `fin_payment_request` x JOIN `mstr_emp` y ON x.`reqbyid` = y.`id` JOIN `fin_all_pay_request` z ON x.`id` = z.`pay_request_id` LEFT JOIN `prj_organisation` s ON s.id = z.organisation_id WHERE x.`status` = '1' AND z.`payreq_status` = '1' AND z.`payment_status` = '0' AND z.`bank_payment_sts` = '0' AND z.`request_for` = 'Supplier' AND z.`payreq_dt` >= '2025-01-01' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` f WHERE f.preqnum = z.pr_num) ORDER BY x.`id` DESC";
    //     } else if (pgNm == 'vend') {
    //         var query ="SELECT x.*,x.id AS reqid,y.fullname,z.*,s.organisation FROM `fin_payment_request` x JOIN `mstr_emp` y ON x.`reqbyid` = y.`id` JOIN `fin_all_pay_request` z ON x.`id` = z.`pay_request_id` LEFT JOIN `prj_organisation` s ON s.id = z.organisation_id WHERE x.`status` = '1' AND z.`payreq_status` = '1' AND z.`payment_status` = '0' AND z.`bank_payment_sts` = '0' AND z.`request_for` = 'Vendor' AND z.`payreq_dt` >= '2025-01-01' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` f WHERE f.preqnum = z.pr_num) ORDER BY x.`id` DESC";
    //     } else if (pgNm == 'trans') {
    //         var query ="SELECT x.*,x.id AS reqid,y.fullname,z.*,s.organisation FROM `fin_payment_request` x JOIN `mstr_emp` y ON x.`reqbyid` = y.`id` JOIN `fin_all_pay_request` z ON x.`id` = z.`pay_request_id` LEFT JOIN `prj_organisation` s ON s.id = z.organisation_id WHERE x.`status` = '1' AND z.`payreq_status` = '1' AND z.`payment_status` = '0' AND z.`bank_payment_sts` = '0' AND z.`request_for` = 'Transporter' AND z.`payreq_dt` >= '2025-01-01' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` f WHERE f.preqnum = z.pr_num) ORDER BY x.`id` DESC";
    //     } else if (pgNm == 'othr') {
    //         var query ="SELECT x.*,x.id AS reqid,y.fullname,z.*,s.organisation FROM `fin_payment_request` x JOIN `mstr_emp` y ON x.`reqbyid` = y.`id` JOIN `fin_all_pay_request` z ON x.`id` = z.`pay_request_id` LEFT JOIN `prj_organisation` s ON s.id = z.organisation_id WHERE x.`status` = '1' AND z.`payreq_status` = '1' AND z.`payment_status` = '0' AND z.`bank_payment_sts` = '0' AND z.`request_for` = 'Others' AND z.`payreq_dt` >= '2025-01-01' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` f WHERE f.preqnum = z.pr_num) ORDER BY x.`id` DESC";
    //     } else if (pgNm == 'ren') {
    //         var query = "SELECT u.rnt_rqst_num, u.rnt_code, u.client, u.payreq_id, u.id AS rentdetailsid, u.payment_status, t.id AS rentid, s.organisation, t.type, t.purpose, t.ttl_rate AS totalratereq, u.rate AS particularrate, a.pname, b.spname, q.fullname, z.payreq_dt, z.request_for FROM fin_payment_request_rent_details u LEFT JOIN fin_payment_request_rent t ON t.id = u.last_rnt_req_id LEFT JOIN fin_all_pay_request z ON t.payreq_id = z.pay_request_id LEFT JOIN prj_organisation s ON s.id = t.org_id LEFT JOIN prj_project a ON u.p_id = a.id LEFT JOIN prj_subproject b ON u.sp_id = b.id LEFT JOIN mstr_emp q ON q.id = z.payreq_by_id WHERE u.payment_status = '0' AND z.payreq_status = '1' AND z.bank_payment_sts = '0' AND z.payreq_dt > '2024-12-01' AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rnt_rqst_num ) ORDER BY t.id DESC";
            
    //     }

    //     $.ajax({
    //         url: "get_data_allpending.php",
    //         method: "POST",
    //         data: {
    //             query: query,
    //             page: current,
    //             limit: limit,
    //             pageName: pgNm,
    //             start: start,
    //         },
    //         beforeSend: function() {
    //             $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
    //         },
    //         success: function(data) {
    //             var obj = jQuery.parseJSON(data);
    //             //console.log(obj);
    //             $('#fintbody').html(obj['tbl']);
    //             $('#rows_countfin').html(obj['pgHtml']);
    //             $('#hidenpageiname').val(obj['pagneNum']);
    //         }
    //     })
    // }
    function fetch_bodyFin(current, start, pgNm) {
    const limit = $('#maxRowsFin').val();
    const organisation = $('#organisation').val();
    const pageformhidden = $("#hidenpageiname").val();
    pgNm = pgNm || pageformhidden; // Default to hidden page name if not provided

    console.log("Page Name:", pgNm);
    console.log("Organisation:", organisation);

    let baseQuery = `
        SELECT x.*, x.id AS reqid, y.fullname, z.*, s.organisation
        FROM fin_payment_request x
        JOIN mstr_emp y ON x.reqbyid = y.id
        JOIN fin_all_pay_request z ON x.id = z.pay_request_id
        LEFT JOIN prj_organisation s ON s.id = z.organisation_id
        WHERE x.status = '1' 
        AND z.payreq_status = '1' 
        AND z.payment_status = '0' 
        AND z.bank_payment_sts = '0' 
        AND z.payreq_dt >= '2025-01-01'
        AND NOT EXISTS (
            SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num
        )
    `;

    // Apply condition based on page name
    if (pgNm === 'sup') {
        baseQuery += " AND z.request_for = 'Supplier'";
        if (organisation) {
            baseQuery += ` AND z.organisation_id = '${organisation}'`;
        }
    } else if (pgNm === 'vend') {
        baseQuery += " AND z.request_for = 'Vendor'";
    } else if (pgNm === 'trans') {
        baseQuery += " AND z.request_for = 'Transporter'";
    } else if (pgNm === 'othr') {
        baseQuery += " AND z.request_for = 'Others'";
    } else if (pgNm === 'ren') {
        // Different query structure for rentals
        baseQuery = `
            SELECT u.rnt_rqst_num, u.rnt_code, u.client, u.payreq_id, u.id AS rentdetailsid, 
                   u.payment_status, t.id AS rentid, s.organisation, t.type, t.purpose, 
                   t.ttl_rate AS totalratereq, u.rate AS particularrate, a.pname, b.spname, 
                   q.fullname, z.payreq_dt, z.request_for
            FROM fin_payment_request_rent_details u
            LEFT JOIN fin_payment_request_rent t ON t.id = u.last_rnt_req_id
            LEFT JOIN fin_all_pay_request z ON t.payreq_id = z.pay_request_id
            LEFT JOIN prj_organisation s ON s.id = t.org_id
            LEFT JOIN prj_project a ON u.p_id = a.id
            LEFT JOIN prj_subproject b ON u.sp_id = b.id
            LEFT JOIN mstr_emp q ON q.id = z.payreq_by_id
            WHERE u.payment_status = '0' 
            AND z.payreq_status = '1' 
            AND z.bank_payment_sts = '0' 
            AND z.payreq_dt > '2024-12-01'
            AND NOT EXISTS (
                SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rnt_rqst_num
            )
        `;
    }

    baseQuery += " ORDER BY z.id DESC"; // Ensure consistent ordering

    console.log("Generated Query:", baseQuery);

    $.ajax({
        url: "get_data_allpending.php",
        method: "POST",
        data: {
            query: baseQuery,
            page: current,
            limit: limit,
            pageName: pgNm,
            start: start,
        },
        beforeSend: function () {
            $('tbody').html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
        },
        success: function (data) {
            const obj = JSON.parse(data);
            $('#fintbody').html(obj.tbl);
            $('#rows_countfin').html(obj.pgHtml);
            $('#hidenpageiname').val(obj.pagneNum);
        }
    });
}

    function fetch_bodyhrreq(current, start, pgNm) {
        var limit = $('#maxRowsHr').val();
        var query = "<?php echo $hrquery; ?>";
        if (pgNm == '') {
            //pgNm = "<?php //echo $_SESSION['pageName']; ?>";
            var pageformhidden = $("#hidenpageiname").val();
            pgNm = pageformhidden;
        }
        //console.log(query);
        $.ajax({
            url: "get_data_allpending.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                console.log(obj);
                $('#hrreq').html(obj['tbl']);
                $('#hr_count').html(obj['pgHtml']);
                $('#hidenpageiname').val(obj['pagneNum']);

            }
        })
    }

    function navPage(current, pgname) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        if (pgname == 'expreq') {
            fetch_bodyexpreq(current, '', pgname);
        } else if (pgname == 'sup' || pgname == 'vend' || pgname == 'trans' || pgname == 'othr' || pgname == 'ren') {
            fetch_bodyFin(current, '', pgname);
        }else if (pgname == 'hrreq') {
            fetch_bodyhrreq(current, '', pgname);
        }else if (pgname == 'aprexpreq'){
            fetch_aprvexpreq(current, '', pgname);
        } else if (pgname == 'apvsup' || pgname == 'apvvend' || pgname == 'apvtrans' || pgname == 'apvothr' || pgname == 'apvren') {
            fetch_aprvFin(current, '', pgname);
        }else if (pgname == 'apvhrreq') {
            fetch_aprvhrreq(current, '', pgname);
        }
    }
    function fetch_aprvexpreq(current, start, pgNm) {
        var limit = $('#maxRows').val();
        var organisation = $('#organisation').val();
        var query = "<?php echo $query; ?>";
        if (pgNm == '') {
            //pgNm = "<?php //echo $_SESSION['pageName']; ?>";
            var pageformhidden = $("#hidenpageiname").val();
            pgNm = pageformhidden;
        }
        // if (organisation != '') {
        //     query += " AND x.`prj_org_id` LIKE '%" + organisation + "%' ";
        // }
        console.log(query);
        $.ajax({
            url: "get_data__approvallist.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                console.log(obj);
                $('#apvdk').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                $('#hidenpageiname').val(obj['pagneNum']);

            }
        })
    }

    function fetch_aprvFin(current, start, pgNm) {
        var limit = $('#maxRowsFin').val();
        if (pgNm == '') {
            var pageformhidden = $("#hidenpageiname").val();
            pgNm = pageformhidden;
        }
        if (pgNm == 'apvsup') {
            var query = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id)  WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`payment_status` ='2' AND z.request_for= 'Supplier' ORDER BY `x`.`id` DESC ";
        } else if (pgNm == 'apvvend') {
            var query = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id)  WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`payment_status` ='2' AND z.request_for= 'Vendor' ORDER BY `x`.`id` DESC ";
        } else if (pgNm == 'apvtrans') {
            var query = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id)  WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`payment_status` ='2' AND z.request_for= 'Transporter' ORDER BY `x`.`id` DESC ";
        } else if (pgNm == 'apvothr') {
            var query = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id)  WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`payment_status` ='2' AND z.request_for= 'Others' ORDER BY `x`.`id` DESC ";
        } else if (pgNm == 'apvren') {
            var query = "SELECT u.rnt_rqst_num,u.rnt_code,u.client, u.payreq_id, u.id as rentdetailsid,u.payment_status, t.id as rentid , s.organisation, t.type,t.purpose,t.ttl_rate as totalratereq, u.rate as particularrate,a.pname,b.spname,q.fullname,z.payreq_dt,z.request_for  FROM fin_payment_request_rent_details u LEFT JOIN fin_payment_request_rent t ON(t.id = u.last_rnt_req_id) LEFT JOIN `fin_all_pay_request` z ON(t.`payreq_id`=z.`pay_request_id`) LEFT JOIN prj_organisation s ON (s.id = t.org_id) LEFT JOIN prj_project a ON (u.p_id = a.id) LEFT JOIN prj_subproject b ON (u.sp_id = b.id) LEFT JOIN mstr_emp q ON (q.id = z.payreq_by_id) WHERE  z.`payreq_status` = '1' AND u.payment_status = '2' ORDER BY `t`.`id` DESC ";
        }

        $.ajax({
            url: "get_data__approvallist.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                //console.log(obj);
                $('#apvfintbody').html(obj['tbl']);
                $('#rows_countfin').html(obj['pgHtml']);
                $('#hidenpageiname').val(obj['pagneNum']);
            }
        })
    }
    function fetch_aprvhrreq(current, start, pgNm) {
        var limit = $('#maxRowsHr').val();
        var query = "<?php echo $hrquery; ?>";
        if (pgNm == '') {
            //pgNm = "<?php //echo $_SESSION['pageName']; ?>";
            var pageformhidden = $("#hidenpageiname").val();
            pgNm = pageformhidden;
        }
        //console.log(query);
        $.ajax({
            url: "get_data__approvallist.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                console.log(obj);
                $('#apvhrreq').html(obj['tbl']);
                $('#hr_count').html(obj['pgHtml']);
                $('#hidenpageiname').val(obj['pagneNum']);

            }
        })
    }
    function paymentDetailsfunction(reqid, reqfor, mode, currentmont = '') {
        $.ajax({
            type: 'POST',
            url: "requestdetails.php",
            data: {
                reqid: reqid,
                reqfor: reqfor,
                mode: mode,
                current_month: currentmont
            },
            cache: false,
            success: function(html) {
                $('#payment_request_details').modal('show');
                $("#payment_request_details").find(".payment_details_body").empty();
                $("#payment_request_details").find(".payment_details_body").append(html);
            },
        });
    }
    /*
    paymentid = row id means record id
    suppliername = beneficiary name to whhom payment is done
    requestamount = Amount to be paid 
    accountnumber = Account Number 
    bnkifsc = bank ifsc code  to which payment should be send
    bnkname =  bank name to which payment should be send
    bnkbranch = bank branch to which payment should be send
    tablename = mane table name in which payment status is store  
    modulename =  module name in which payment status is store.
    */
    function paymentfunction(paymentid, suppliername, requestamount, accountnumber, bnkifsc, bnkname, bnkbranch, tablename, modulename,benecode) {
        $.ajax({
            type: 'POST',
            url: "payment_modaldetails.php",
            data: {
                paymentid: paymentid,
                suppliername: suppliername,
                requestamount: requestamount,
                accountnumber: accountnumber,
                bnkifsc: bnkifsc,
                bnkbranch: bnkbranch,
                bankname: bnkname,
                tablename: tablename,
                modulename: modulename,
                benecode:benecode,
                mode: 'online'
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(html) {
                $('#payment_request_details').modal('hide');
                $('#paymentopenmodal').modal('show');
                $("#paymentopenmodal").find(".paymentmodal-body").empty();
                $("#paymentopenmodal").find(".paymentmodal-body").append(html);
            },
        });
    }

    function alertfunction() {
        e.preventDefault();
        $('#paymentalertmodal').modal('show');
    }

    function sendOTP(beneficiaryname, amount) {
        $(".error").html("").hide();
        var number = '9078084119';
        var beneficiaryname = beneficiaryname;
        var amount = amount;
        if (number.length == 10 && number != null && amount != '' && beneficiaryname != '') {
            var input = {
                "mobile_number": number,
                "beneficiaryname": beneficiaryname,
                "amount": amount,
                "action": "send_otp"
            };
            $.ajax({
                url: 'controller.php',
                type: 'POST',
                data: input,
                success: function(response) {
                    var result = JSON.parse(response);
                    var status = result['status'];
                    if (status = 'success') {

                    } else {
                        alert();
                    }
                    //$(".container").html(response);
                }
            });
        } else {
            $(".error").html('Please enter a valid number!')
            $(".error").show().delay(1000).fadeOut();
        }
    }
    function checkstatusfunction(iblrefno,customer_id){
        if(customer_id == '53036446'){
            $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/Api/gettransactionresponse.php",
            data: { iblrefno : iblrefno,customer_id:customer_id},
            cache: false,
            beforeSend: function() {
              $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(response){
            var data = jQuery.parseJSON(response);
                // if(data['STATUSDESC'] == 'Success'){
                //     var IBLREFNO = data['IBLREFNO'];
                //     var CUSTOMERREFNO = data['CUSTOMERREFNO'];
                //     var STATUSCODE = data['STATUSCODE'];
                //     var STATUSDESC = data['STATUSDESC'];
                //     var parameter = 'updatestatus';
                //     $.ajax({
                //     url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_online_update.php",
                //     type: "POST",
                //     data: {
                //         IBLREFNO:IBLREFNO,CUSTOMERREFNO:CUSTOMERREFNO,STATUSCODE:STATUSCODE,STATUSDESC:STATUSDESC,parameter:parameter,
                //     },
                //     success: function (response) {
                //       if(response == '1'){
                //           alert("Operation successful!");
                //         setTimeout(function () {
                //             window.location.reload(1);
                //         }, 1000);
                //       }else{
                //           alert("Operation failed. Please try again.");
                //         setTimeout(function () {
                //             window.location.reload(1);
                //         }, 1000);
                //       }
                //     }
                //   });
                // }
                if (data['IBLREFNO']) {
                    var IBLREFNO = data['IBLREFNO'];
                    var CUSTOMERREFNO = data['CUSTOMERREFNO'];
                    var STATUSCODE = data['STATUSCODE'];
                    var STATUSDESC = data['STATUSDESC'];
                    var parameter = 'updatestatus';
                    $.ajax({
                        url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_online_update.php",
                        type: "POST",
                        data: {
                            IBLREFNO:IBLREFNO,CUSTOMERREFNO:CUSTOMERREFNO,STATUSCODE:STATUSCODE,STATUSDESC:STATUSDESC,parameter:parameter,
                        },
                        success: function (response) {
                            //alert(response);
                          if(response == '1'){
                              alert("Operation successful!");
                            setTimeout(function () {
                                window.location.reload(1);
                            }, 1000);
                          }else if(response == '22'){
                              alert("Payment Already success!");
                            setTimeout(function () {
                                window.location.reload(1);
                            }, 1000);
                          }else if(response == '5'){
                              alert("Pending for authorization!");
                            setTimeout(function () {
                                window.location.reload(1);
                            }, 1000);
                          }else{
                              alert("Operation failed. Please try again.");
                            setTimeout(function () {
                                window.location.reload(1);
                            }, 1000);
                          }
                        }
                    });
                }
            },
        });
        }else{
          alert('please pass customer id');  
        }
    }
</script>