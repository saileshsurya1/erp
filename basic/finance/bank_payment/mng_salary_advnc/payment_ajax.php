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
     //===== Function to update dropdowns based on Tab
    function updateFinanceFilters(pgNm) {
        $.ajax({
            url: "get_filter_options.php", 
            method: "POST",
            data: { action: pgNm },
            success: function(data) {
                const options = JSON.parse(data);
                $('#req_no_fin').html(options.req_nos);
                $('#req_amount_fin').html(options.amounts);
                
                // Re-initialize select2 
                $('.select2').select2();
            }
        });
    }
    function fetch_bodyFin(current, start, pgNm) {
        // const limit = $('#maxRowsFin').val();
        // const organisation = $('#organisation').val();
        // const pageformhidden = $("#hidenpageiname").val();
        // pgNm = pgNm || pageformhidden; // Default to hidden page name if not provided
        
        const limit = $('#maxRowsFin').val();
        const organisation = $('#organisation_fin').val();
        const req_no       = $('#req_no_fin').val();
        const req_amount   = $('#req_amount_fin').val();
        
        const pageformhidden = $("#hidenpageiname").val();
        if (arguments.length > 2 && pgNm !== '' && pgNm !== null) {
            updateFinanceFilters(pgNm);
        }
        //pgNm = pgNm || pageformhidden; 

        const activeTab = pgNm || pageformhidden; // Default to hidden page name if not provided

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
        if (activeTab === 'sup') {
            baseQuery += " AND z.request_for = 'Supplier'";
            if (organisation) {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
        } else if (activeTab === 'vend') {
            baseQuery += " AND z.request_for = 'Vendor'";
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
        } else if (activeTab === 'trans') {
            baseQuery += " AND z.request_for = 'Transporter'";
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
        } else if (activeTab === 'othr') {
            baseQuery += " AND z.request_for = 'Others'";
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
        } else if (activeTab === 'ren') {
            // Different query structure for rentals
            baseQuery = `SELECT u.rnt_rqst_num, u.rnt_code, u.client, u.payreq_id, u.id AS rentdetailsid,u.payment_status, t.id AS rentid, s.organisation, t.type, t.purpose,t.ttl_rate AS totalratereq, u.rate AS particularrate, a.pname, b.spname,q.fullname, z.payreq_dt, z.request_for FROM fin_payment_request_rent_details u
            LEFT JOIN fin_payment_request_rent t ON t.id = u.last_rnt_req_id
            LEFT JOIN fin_all_pay_request z ON t.payreq_id = z.pay_request_id
            LEFT JOIN prj_organisation s ON s.id = t.org_id
            LEFT JOIN prj_project a ON u.p_id = a.id
            LEFT JOIN prj_subproject b ON u.sp_id = b.id
            LEFT JOIN mstr_emp q ON q.id = z.payreq_by_id
            WHERE u.payment_status = '0' 
            AND z.payreq_status = '1' 
            AND u.rnt_bank_payment_sts = '0' 
            AND z.payreq_dt > '2025-01-01'`;
            if (organisation!='') {
                baseQuery += ` AND t.org_id = '${organisation}'`;
            }
            if (req_no != '') baseQuery += ` AND u.rnt_rqst_num = '${req_no}'`;
            if (req_amount != '') baseQuery += ` AND u.rate = '${req_amount}'`;
            baseQuery += ` AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rnt_rqst_num )`;
            //AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rnt_rqst_num )`;
        } else if (activeTab === 'supTra') {
            baseQuery = ` SELECT x.*, x.id AS reqid, y.fullname, z.*, s.organisation FROM fin_payment_request x JOIN mstr_emp y ON x.reqbyid = y.id JOIN fin_all_pay_request z ON x.id = z.pay_request_id LEFT JOIN prj_organisation s ON s.id = z.organisation_id WHERE x.status = '1'  AND z.payreq_status = '1'  AND z.payment_status = '2'   AND z.payreq_dt >= '2025-01-01' AND z.request_for = 'Supplier' AND  EXISTS ( SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num )  `;

            baseQuery += " AND z.pay_request_id IN ('17290','17291','17279') ";
            if (organisation != '') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
        }else if (activeTab === 'optr') {
            baseQuery = `SELECT u.rqstno,u.pay_request_id, u.id AS optrdetails_mainId, u.payment_status, u.totalamnt, t.id AS optr_payid, o.organisation, m.fullname, p.pname, sp.spname,z.payreq_dt, z.request_for, z.pr_num, optr.id AS optrmstrId, optr.operatorname, optr.operatorid FROM prj_optr_payrqst u 
            LEFT JOIN fin_payment_request t ON t.id = u.pay_request_id 
            LEFT JOIN fin_all_pay_request z ON t.id = z.pay_request_id 
            LEFT JOIN prj_optr_master optr ON u.operatorid = optr.operatorid 
            LEFT JOIN prj_organisation o ON o.id = z.organisation_id
            LEFT JOIN mstr_emp m ON t.reqbyid = m.id
            LEFT JOIN prj_project p ON u.projectid = p.id
            LEFT JOIN prj_subproject sp ON u.subprojectid = sp.id
            WHERE u.payment_status = '0' AND z.payreq_status = '1' AND u.opr_bank_payment_sts = '0' AND z.payreq_dt > '2025-12-08' `;
             if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no != '') baseQuery += ` AND u.rqstno = '${req_no}'`;
            if (req_amount != '') baseQuery += ` AND u.rqst_amount = '${req_amount}'`;
            
            //baseQuery += `AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rqstno) OR u.rqstno IN ('OP/PR4223')`;
            
            baseQuery += `AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rqstno)`;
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
            beforeSend: function() {
                $('tbody').html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
            },
            success: function(data) {
                const obj = JSON.parse(data);
                $('#fintbody').html(obj.tbl);
                $('#rows_countfin').html(obj.pgHtml);
                $('#hidenpageiname').val(obj.pagneNum);
            }
        });
    }
    
    //==================Download EXCEL OF EXPENSE ===================
    function downdExcl_bodyexpreq(action){
        var organisation = $('#organisation').val();
        var req_number   = $('#req_number').val();
        var req_to       = $('#req_to').val();
        var req_amount   = $('#req_amount').val();
        var pageName     = 'Expense_req_List.csv';
        var query = "<?php echo $query; ?>";
        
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

        $.ajax({
            url: "downloadexcel_allpending.php",
            method: "POST",
            data: {
                query: query,
                action: action,
                pageName:pageName
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'Expense_req_List.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
    //==================Download EXCEL OF Finace Related ===================
    function downdExcl_bodyFin(){
        const organisation = $('#organisation_fin').val();
        const action       = $("#hidenpageiname").val();
        const req_no       = $('#req_no_fin').val();
        const req_amount   = $('#req_amount_fin').val();
        let pageName = 'Export.csv'; // Default name

        if (!action) {
            alert("Please select a request type first!");
            return;
        }

        // Logic for pageName assign
        const names = {
            'sup': 'Supplier_List.csv',
            'vend': 'Vendor_List.csv',
            'trans': 'Transport_List.csv',
            'othr': 'Others_List.csv',
            'ren': 'Rent_List.csv',
            'optr': 'Operator_List.csv',
            'supTra': 'Supplier_Transport_List.csv'
        };
        pageName = names[action] || 'Data_Export.csv';

        let baseQuery = `SELECT x.*, x.id AS reqid, y.fullname, z.*, s.organisation FROM fin_payment_request x JOIN mstr_emp y ON x.reqbyid = y.id JOIN fin_all_pay_request z ON x.id = z.pay_request_id LEFT JOIN prj_organisation s ON s.id = z.organisation_id WHERE x.status = '1' AND z.payreq_status = '1' AND z.payment_status = '0' AND z.bank_payment_sts = '0' AND z.payreq_dt >= '2025-01-01' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num
        ) `;

        // Apply condition based on page name
        if (action === 'sup') {
            baseQuery += " AND z.request_for = 'Supplier'";
            if (organisation) {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
        } else if (action === 'vend') {
            baseQuery += " AND z.request_for = 'Vendor'";
            if (organisation) {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
            
        } else if (action === 'trans') {
            baseQuery += " AND z.request_for = 'Transporter'";
            if (organisation) {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
            
        } else if (action === 'othr') {
            baseQuery += " AND z.request_for = 'Others'";
            if (organisation) {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }
            
        } else if (action === 'ren') {
            // Different query structure for rentals
            //pageName = 'Rent_List.csv';

            baseQuery = `SELECT u.rnt_rqst_num, u.rnt_code, u.client, u.payreq_id, u.id AS rentdetailsid,u.payment_status, t.id AS rentid, s.organisation, t.type, t.purpose,t.ttl_rate AS totalratereq, u.rate AS particularrate, a.pname, b.spname,q.fullname, z.payreq_dt, z.request_for FROM fin_payment_request_rent_details u
            LEFT JOIN fin_payment_request_rent t ON t.id = u.last_rnt_req_id
            LEFT JOIN fin_all_pay_request z ON t.payreq_id = z.pay_request_id
            LEFT JOIN prj_organisation s ON s.id = t.org_id
            LEFT JOIN prj_project a ON u.p_id = a.id
            LEFT JOIN prj_subproject b ON u.sp_id = b.id
            LEFT JOIN mstr_emp q ON q.id = z.payreq_by_id
            WHERE u.payment_status = '0' 
            AND z.payreq_status = '1' 
            AND u.rnt_bank_payment_sts = '0' 
            AND z.payreq_dt > '2025-01-01'`;
            if (organisation!='') {
                baseQuery += ` AND t.org_id = '${organisation}'`;
            }
            if (req_no != '') baseQuery += ` AND u.rnt_rqst_num = '${req_no}'`;
            if (req_amount != '') baseQuery += ` AND u.rate = '${req_amount}'`;
            baseQuery += ` AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rnt_rqst_num )`;
            
        }else if (action === 'optr') {
            //pageName = 'Operator_List.csv';

            baseQuery = `SELECT u.rqstno,u.pay_request_id, u.id AS optrdetails_mainId, u.payment_status, u.rqst_amount, t.id AS optr_payid, o.organisation, m.fullname, p.pname, sp.spname,z.payreq_dt, z.request_for, z.pr_num, optr.id AS optrmstrId, optr.operatorname, optr.operatorid FROM prj_optr_payrqst u 
            LEFT JOIN fin_payment_request t ON t.id = u.pay_request_id 
            LEFT JOIN fin_all_pay_request z ON t.id = z.pay_request_id 
            LEFT JOIN prj_optr_master optr ON u.operatorid = optr.operatorid 
            LEFT JOIN prj_organisation o ON o.id = z.organisation_id
            LEFT JOIN mstr_emp m ON t.reqbyid = m.id
            LEFT JOIN prj_project p ON u.projectid = p.id
            LEFT JOIN prj_subproject sp ON u.subprojectid = sp.id
            WHERE u.payment_status = '0' AND z.payreq_status = '1' AND u.opr_bank_payment_sts = '0' AND z.payreq_dt > '2025-01-01' `;
            if (organisation!='') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no != '') baseQuery += ` AND u.rqstno = '${req_no}'`;
            if (req_amount != '') baseQuery += ` AND u.rqst_amount = '${req_amount}'`;
            
            baseQuery += `AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rqstno)`;

        } else if (action === 'supTra') {
            //pageName = 'Supplier_Transport_List.csv';

            baseQuery = ` SELECT x.*, x.id AS reqid, y.fullname, z.*, s.organisation FROM fin_payment_request x JOIN mstr_emp y ON x.reqbyid = y.id JOIN fin_all_pay_request z ON x.id = z.pay_request_id LEFT JOIN prj_organisation s ON s.id = z.organisation_id WHERE x.status = '1'  AND z.payreq_status = '1'  AND z.payment_status = '2'   AND z.payreq_dt >= '2025-01-01' AND z.request_for = 'Supplier' AND  EXISTS ( SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num )  `;

            if (organisation != '') {
                baseQuery += ` AND z.organisation_id = '${organisation}'`;
            }
            if (req_no!='') {
                baseQuery += ` AND z.pr_num = '${req_no}'`;
            }
            if (req_amount!='') {
                baseQuery += ` AND z.payreq_amt = '${req_amount}'`;
            }

            baseQuery += " AND z.pay_request_id IN ('17290','17291','17279') ";
        }

        baseQuery += " ORDER BY z.id DESC"; // Ensure consistent ordering

        console.log("Generated Query:", baseQuery);

        $.ajax({
            url: "downloadexcel_allpending.php",
            method: "POST",
            data: {
                query: baseQuery,
                action: action,
                pageName:pageName
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = pageName; //-- Use the dynamic pageName here
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }
    // download end ===========================
     //===================Reject Modal Details Start===================
    function reject_Detailsfunction(reqid, requestfor, pr_num) {
        if (!confirm('Are you sure you want to reject this Request No. '  +  pr_num  +  ' ?')) {
            return;
        }
        $.ajax({
            url: 'sal_adv_rejectModal_allpending.php',
            type: 'POST',
            data: {
                action :"retrive_modal_detail",
                reqid:          reqid,
                requestfor:     requestfor,
                pr_num:         pr_num
            },
            success: function(response) {
                $('#rejct_modlBody').html(response);
                $('#rejectModal').modal('show');
            },
            error: function() {
                alert('Something went wrong. Please try again.'); 
            }
        });
    }
    function submitRejectForm() {
        const reason = $('#rejectReason').val().trim();
        if (!reason) {
            $('#reasonError').show();
            $('#rejectReason').addClass('is-invalid');
            return;
        }
        $('#reasonError').hide();
        $('#rejectReason').removeClass('is-invalid');

        $.ajax({
            url: 'sal_adv_rejectModal_allpending.php',
            type: 'POST',
            data: $('#rejectForm').serialize()+ '&action=formSubmit_modal_detail',
            beforeSend: function() {
                $('#rejectSubmitBtn').prop('disabled', true).text('Submitting...');
            },

            success: function(response) {
                const res = JSON.parse(response);
                
                if (res.status === 'success') {
                    $('#rejectModal').modal('hide'); 
                    alert('Request rejected successfully.');
                    location.reload(); 
                } else {
                    alert('Failed: ' + res.msg);
                    $('#rejectSubmitBtn').prop('disabled', false).text('Submit');
                }
            },

            error: function() {
                alert('Submission failed. Please try again.');
                $('#rejectSubmitBtn').prop('disabled', false).text('Submit'); // re-enables
            }
        });
    }
    //---Clears form and re-enables button every time modal closes
    $('#rejectModal').on('hidden.bs.modal', function () {
        $('#rejct_modlBody').html('');
        $('#rejectSubmitBtn').prop('disabled', false).text('Submit');
    });
    
    //===================Reject Model Details End===================
    function fetch_bodyhrreq(current, start, pgNm) {
        var limit = $('#maxRowsHr').val();
        var query = "<?php echo $hrquery; ?>";
        if (pgNm == '') {
            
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
        } else if (pgname == 'sup' || pgname == 'vend' || pgname == 'trans' || pgname == 'othr' || pgname == 'ren' || pgname == 'optr') {
            fetch_bodyFin(current, '', pgname);
        } else if (pgname == 'hrreq') {
            fetch_bodyhrreq(current, '', pgname);
        } else if (pgname == 'aprexpreq') {
            fetch_aprvexpreq(current, '', pgname);
        } else if (pgname == 'apvsup' || pgname == 'apvvend' || pgname == 'apvtrans' || pgname == 'apvothr' || pgname == 'apvren') {
            fetch_aprvFin(current, '', pgname);
        } else if (pgname == 'apvhrreq') {
            fetch_aprvhrreq(current, '', pgname);
        }
    }

    function fetch_aprvexpreq(current, start, pgNm) {
        var limit = $('#maxRows').val();
        var organisation = $('#organisation').val();
        var query = "<?php echo $query; ?>";
        if (pgNm == '') {
            
            var pageformhidden = $("#hidenpageiname").val();
            pgNm = pageformhidden;
        }
        if (organisation != '') {
            query += " AND x.`prj_org_id` LIKE '%" + organisation + "%' ";
        }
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

    function paymentDetailsfunction(reqid, reqfor, mode, currentmonth,reqNumber) { // Updated Code Sreedhar on 01-11-2025
        // alert(reqNumber)
        $.ajax({
            type: 'POST',
            url: 'Checkpayments.php',
            data: {
                action: 'checkPaymentStatus',
                rqNumber: reqNumber,
                reqid: reqid,
                reqfor: reqfor
            },
            cache: false,
            success: function(response) {
                // Trim any accidental whitespace
                response = $.trim(response);

                // Handle numeric and error cases
                if (response === '0') {
                    // Not paid — proceed to show payment details
                    $.ajax({
                        type: 'POST',
                        url: 'requestdetails.php',
                        data: {
                            reqid: reqid,
                            reqfor: reqfor,
                            mode: mode,
                            current_month: currentmonth
                        },
                        cache: false,
                        success: function(html) {
                            $('#payment_request_details').modal('show');
                            $("#payment_request_details .payment_details_body").html(html);
                        },
                        error: function() {
                            $('#payment_request_details').modal('show');
                            $("#payment_request_details .payment_details_body").html(
                                "<h4 class='text-danger'>Error loading payment details. Please try again.</h4>"
                            );
                        }
                    });
                } else if (parseInt(response) > 0) {
                    // Already paid
                    $('#payment_request_details').modal('show');
                    $("#payment_request_details .payment_details_body").html(
                        "<center><h4 class='text-warning'>This payment request is already paid!<br>Please check the report and refresh the page.</h4><center>"
                    );
                    // Optional auto-refresh after 3 sec
                    setTimeout(() => location.reload(), 3000);
                } else {
                    // Error
                    $('#payment_request_details').modal('show');
                    $("#payment_request_details .payment_details_body").html(
                        "<center><h4 class='text-danger'>There was an error while checking payment status. Please contact support.</h4><center>"
                    );
                }
            },
            error: function() {
                $('#payment_request_details').modal('show');
                $("#payment_request_details .payment_details_body").html(
                    "<center><h4 class='text-danger'>Request failed. Please check your network or contact support.</h4><center>"
                );
            }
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
    function paymentfunction(paymentid, suppliername, req_no, requestamount, accountnumber, bnkifsc, bnkname, bnkbranch, tablename, modulename, benecode,orgid) {
        // alert(req_no)
        $.ajax({
            type: 'POST',
            url: "payment_modaldetails.php",
            data: {
                paymentid: paymentid,
                suppliername: suppliername,
                req_no: req_no,
                requestamount: requestamount,
                accountnumber: accountnumber,
                bnkifsc: bnkifsc,
                bnkbranch: bnkbranch,
                bankname: bnkname,
                tablename: tablename,
                modulename: modulename,
                benecode: benecode,
                orgid: orgid,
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
    // Function to show alert messages
    function showAlert(message, type = "error") {
        let alertBox = $("#alertBox");
        alertBox.removeClass().addClass(`alert-${type}`).text(message).fadeIn();
        setTimeout(function() {
            alertBox.fadeOut();
        }, 3000);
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
    // status check for indusind Bank
    function checkstatusfunction(iblrefno, customer_id) {
        if (customer_id === '53036446') {
            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/Api/gettransactionresponse.php",
                data: {
                    iblrefno: iblrefno,
                    customer_id: customer_id
                },
                cache: false,
                beforeSend: function() {
                    $('.loader').show(); // Show loader before request
                },
                success: function(response) {
                    $('.loader').hide(); // Hide loader once response is received
                    try {
                        var data = JSON.parse(response);
                        if (data['IBLREFNO']) {
                            updateTransactionStatus(data);

                        } else {
                            //showAlert("Invalid transaction response.");
                            toastr.warning('Invalid transaction response.', 'Warning', {
                                timeOut: 2000,
                                closeButton: true
                            });
                        }
                    } catch (error) {
                        //showAlert("Error processing response.");
                        toastr.error('Error processing response.', 'Error', {
                            timeOut: 2000,
                            closeButton: true
                        });
                    }
                },
                error: function() {
                    $('.loader').hide();
                    //showAlert("Failed to connect to server.");
                    toastr.error('Failed to connect to server.', 'Error', {
                        timeOut: 2000,
                        closeButton: true
                    });

                }
            });
        } else {
            alert('Please pass a valid customer ID.');
        }
    }
    // Function to update transaction status without reloading the page for indusind bank
    function updateTransactionStatus(data) {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_online_update.php",
            type: "POST",
            data: {
                IBLREFNO: data.IBLREFNO,
                CUSTOMERREFNO: data.CUSTOMERREFNO,
                STATUSCODE: data.STATUSCODE,
                STATUSDESC: data.STATUSDESC,
                parameter: 'updatestatus',
            },
            success: function(response) {
                if (response == '1') {
                    //showAlert("Operation successful!", "success");
                    // $("#transaction_" + data.IBLREFNO).fadeOut(500, function () {
                    //     $(this).remove(); // Completely remove the row from the DOM
                    // });
                    const toast = toastr.success('Operation successful for IBLRefNo : ' + data.IBLREFNO, 'Success', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });

                    // Attach click event on entire toast div
                    setTimeout(function() {
                        toast.on('click', function() {
                            $("#transaction_" + data.IBLREFNO).fadeOut(500, function() {
                                $(this).remove(); // Remove row only when toast is closed by click
                            });
                            toast.remove(); // Also remove the toast itself if desired
                        });
                    }, 100);

                } else if (response == '5') {
                    //showAlert("Pending For Authorization!", "success");
                    // $("#transaction_" + data.IBLREFNO).fadeOut(500, function () {
                    //     $(this).remove(); // Completely remove the row from the DOM
                    // });
                    const toast1 = toastr.info('Pending For Authorization for IBLRefNo : ' + data.IBLREFNO, 'Info', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });
                    // Attach click event on entire toast div
                    setTimeout(function() {
                        toast1.on('click', function() {
                            $("#transaction_" + data.IBLREFNO).fadeOut(500, function() {
                                $(this).remove(); // Remove row only when toast is closed by click
                            });
                            toast1.remove(); // Also remove the toast itself if desired
                        });
                    }, 100);
                } else {
                    //showAlert("Operation failed. Please try again.", "error");
                    toastr.error('Operation failed. Please try again.', 'Error', {
                        timeOut: 2000,
                        closeButton: true
                    });
                }
            }
        });
    }
    // status check for Axis Bank
    function checkaxisstatusfunction(customer_refnum, rowid) {
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/axisbank/get-status.php",
            data: {
                customer_refnum: customer_refnum,
                rowid: rowid
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show();
            },
            success: function(response) {
                $('.loader').hide();
                try {
                    var responseData = JSON.parse(response);
                    var encryptedBody = responseData['GetStatusResponse']['GetStatusResponseBodyEncrypted'];
                    $.ajax({
                        type: 'POST',
                        url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/axisbank/decrypt_axis_response.php",
                        data: {
                            encryptedData: encryptedBody
                        },
                        success: function(decryptedResponse) {
                            try {
                                var result = JSON.parse(decryptedResponse);
                                console.log(JSON.stringify(result)); // for debugging

                                if (result.status === 'S' &&
                                    result.data &&
                                    result.data.CUR_TXN_ENQ &&
                                    result.data.CUR_TXN_ENQ.length > 0) {
                                    var txn = result.data.CUR_TXN_ENQ[0];

                                    // Prepare data for update
                                    var updateData = {
                                        IBLREFNO: txn.utrNo,
                                        CUSTOMERREFNO: txn.crn,
                                        STATUSCODE: txn.transactionStatus,
                                        STATUSDESC: txn.statusDescription,
                                        ROWID: rowid,
                                        BATCHNUMBER: txn.batchNo,
                                        RESPONSEDATE: txn.processingDate,
                                    };
                                    updateaxisTransactionStatus(updateData);
                                } else {
                                    toastr.warning('No transaction data found.', 'Warning', {
                                        timeOut: 3000,
                                        closeButton: true
                                    });
                                }

                            } catch (err) {
                                toastr.error('Invalid decrypted response format.', 'Error');
                            }
                        },
                        error: function() {
                            toastr.error('Failed to decrypt data.', 'Error');
                        }
                    });
                } catch (error) {
                    toastr.error('Invalid API response.', 'Error');
                }
            },
            error: function() {
                $('.loader').hide();
                toastr.error('Failed to connect to server.', 'Error', {
                    timeOut: 2000,
                    closeButton: true
                });
            }
        });
    }
    // Function to update transaction status without reloading the page for Axis bank
    function updateaxisTransactionStatus(data) {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_online_update_axis.php",
            type: "POST",
            data: {
                IBLREFNO: data.IBLREFNO,
                CUSTOMERREFNO: data.CUSTOMERREFNO,
                STATUSCODE: data.STATUSCODE,
                STATUSDESC: data.STATUSDESC,
                parameter: 'updatestatusaxis',
                ROWID: data.ROWID,
                BATCHNUMBER: data.BATCHNUMBER,
                RESPONSEDATE: data.RESPONSEDATE
            },
            success: function(response) {
                if (response == '1') {
                    const toast = toastr.success('Operation successful for CUSTOMER REF NO : ' + data.CUSTOMERREFNO, 'Success', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });
                    // Attach click event on entire toast div
                    setTimeout(function() {
                        toast.on('click', function(event) {
                            event.preventDefault(); // Prevent default link behavior
                            event.stopPropagation(); // Stop the event from bubbling up

                            $(".transaction_" + data.ROWID).fadeOut(500, function() {
                                $(this).remove(); // Remove row
                            });
                            toast.remove(); // Remove the toast 
                        });
                    }, 100);

                } else if (response == 'only_update_main_table') {
                    if (data.STATUSCODE === 'PENDING' && <?php echo $_SESSION['ERP_SESS_ID']; ?> == 42) {
                        // Show message without removing the row
                        toastr.warning('Still Pending for Authorization for CUSTOMER REF NO : ' + data.CUSTOMERREFNO, 'Info', {
                            timeOut: 0,
                            extendedTimeOut: 0,
                            tapToDismiss: true
                        });
                    } else {
                        const toast1 = toastr.info('Status Updated for CUSTOMER REF NO : ' + data.CUSTOMERREFNO, 'Info', {
                            timeOut: 0,
                            extendedTimeOut: 0,
                            tapToDismiss: false
                        });
                        setTimeout(function() {
                            toast1.on('click', function() {
                                $(".transaction_" + data.ROWID).fadeOut(500, function() {
                                    $(this).remove(); // Remove row only when toast is closed by click
                                });
                                toast1.remove();
                            });
                        }, 100);
                    }
                } else if (response == '5') {
                    const toast1 = toastr.info('Pending For Authorization', 'Info', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });
                    // Attach click event on entire toast div
                    setTimeout(function() {
                        toast1.on('click', function() {
                            $(".transaction_" + data.ROWID).fadeOut(500, function() {
                                $(this).remove(); // Remove row only when toast is closed by click
                            });
                            toast1.remove(); // Also remove the toast itself if desired
                        });
                    }, 100);
                } else {
                    //showAlert("Operation failed. Please try again.", "error");
                    toastr.error(response, 'Error', {
                        timeOut: 2000,
                        closeButton: true
                    });
                }
            }
        });
    }
    //Used to generate benecode 
    function generateBene(accountno, ifsc, banknm, beneID, subtype) {
        $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/axisbnkbeneficiaryadd.php',
            type: 'POST',
            data: {
                subtype: subtype,
                beneficiaryId: beneID,
                beneficiaryaccountno: accountno,
                beneficiaryifsc: ifsc,
                bankname: banknm
            },
            success: function(firstResponse) {
                if (firstResponse == 1) {
                    // If Axis API success, then call approval AJAX
                    alert('success');
                    $('#payment_request_details').modal('hide');
                } else if (firstResponse == 2) {
                    alert('Please Try Again! Record is not updated');
                }
            },
            error: function(xhr, status, error) {
                $('#responseerror').append('<br>Axis API call error: ' + error);
                $('#submit').prop('disabled', false).text('Submit');
            }
        });
    }
    //BOB section 
    //=======Check Sataus for BOB 
     function checkBobstatusfunction(customer_refnum, transaction_date, rowid) {
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/bobbank/get_status.php",
            data: {
                customer_refnum: customer_refnum,
                transaction_date: transaction_date,
                rowid: rowid
            },
            dataType: 'json',
            cache: false,
            beforeSend: function () {
                $('.loader').show();
            },
            success: function (result) {
                $('.loader').hide();
    
                console.log(result);
                var updateData = {
                    rowid:              rowid,
                    dateTime:           result.dateTime,
                    debitAccount:       result.debitAccount,
                    beneId:             result.beneId,
                    otherEnrichment5:   result.otherEnrichment5,
                    errorCode:          result.errorCode,
                    otherEnrichment3:   result.otherEnrichment3,
                    otherEnrichment4:   result.otherEnrichment4,
                    beneAddress:        result.beneAddress,
                    beneBankDetails:    result.beneBankDetails,
                    paymentType:        result.paymentType,
                    ddNo:               result.ddNo,
                    beneName:           result.beneName,
                    benebankIFSC:       result.benebankIFSC,
                    valDate:            result.valDate,
                    bankRef:            result.bankRef,
                    additionalInfo5:    result.additionalInfo5,
                    additionalInfo4:    result.additionalInfo4,
                    additionalInfo3:    result.additionalInfo3,
                    additionalInfo2:    result.additionalInfo2,
                    statusDesc:         result.statusDesc,
                    additionalInfo1:    result.additionalInfo1,
                    errorDesc:          result.errorDesc,
                    accName:            result.accName,
                    drAmt:              result.drAmt,
                    crditAccount:       result.crditAccount,
                    cmsRef:             result.cmsRef,
                    debitNarratation:   result.debitNarratation,
                    otherEnrichment1:   result.otherEnrichment1,
                    otherEnrichment2:   result.otherEnrichment2,
                    clientCode:         result.clientCode,
                    custRef:            result.custRef,
                    status:             result.status,
                };
                if (result.status === 'S') {
                    //toastr.success('Transaction Successful');
                    updatebobTransactionStatus(updateData);

                } else if (result.status === 'F' || result.status === 'R') {
                    //toastr.error(result.statusDesc || 'Transaction Failed');
                    updatebobTransactionStatus(updateData);
                } else {
                    toastr.warning('Unknown status');
                }
            },
            error: function () {
                $('.loader').hide();
                toastr.error('Failed to connect to server.', 'Error');
            }
        });
    }

    //================= Function to update transaction status without reloading the page for BOB bank
    function updatebobTransactionStatus(updateData) {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_online_bob_update.php",
            type: "POST",
            data: {
                rowid: updateData.rowid,
                dateTime: updateData.dateTime,
                debitAccount: updateData.debitAccount,
                beneId: updateData.beneId,
                otherEnrichment5: updateData.otherEnrichment5,
                errorCode: updateData.errorCode,
                otherEnrichment3: updateData.otherEnrichment3,
                otherEnrichment4: updateData.otherEnrichment4,
                beneAddress: updateData.beneAddress,
                beneBankDetails: updateData.beneBankDetails,
                paymentType: updateData.paymentType,
                ddNo: updateData.ddNo,
                beneName: updateData.beneName,
                benebankIFSC: updateData.benebankIFSC,
                valDate: updateData.valDate,
                bankRef: updateData.bankRef,
                additionalInfo5: updateData.additionalInfo5,
                additionalInfo4: updateData.additionalInfo4,
                additionalInfo3: updateData.additionalInfo3,
                additionalInfo2: updateData.additionalInfo2,
                statusDesc: updateData.statusDesc,
                additionalInfo1: updateData.additionalInfo1,
                errorDesc: updateData.errorDesc,
                accName: updateData.accName,
                drAmt: updateData.drAmt,
                crditAccount: updateData.crditAccount,
                cmsRef: updateData.cmsRef,
                debitNarratation: updateData.debitNarratation,
                otherEnrichment1: updateData.otherEnrichment1,
                otherEnrichment2: updateData.otherEnrichment2,
                clientCode: updateData.clientCode,
                custRef: updateData.custRef,
                status: updateData.status,
                parameter: 'updatestatus_Bob',
            },
            success: function(response) {
                if (response == '1') {
                    const toast = toastr.success('Operation successful for CUSTOMER REF NO : ' + updateData.custRef, 'Success', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });
                    // Attach click event on entire toast div
                    setTimeout(function() {
                        toast.on('click', function(event) {
                            event.preventDefault(); // Prevent default link behavior
                            event.stopPropagation(); // Stop the event from bubbling up

                            $(".transaction_" + updateData.rowid).fadeOut(500, function() {
                                $(this).remove(); // Remove row
                            });
                            toast.remove(); // Remove the toast 
                        });
                    }, 100);

                }else if (response == '2') {
                    const toast = toastr.error('Operation Not successful for CUSTOMER REF NO : ' + updateData.custRef, 'Error', {
                        timeOut: 0,
                        extendedTimeOut: 0,
                        tapToDismiss: false
                    });
                    // Attach click event on entire toast div
                    setTimeout(function() {
                        toast.on('click', function(event) {
                            event.preventDefault(); // Prevent default link behavior
                            event.stopPropagation(); // Stop the event from bubbling up

                            $(".transaction_" + updateData.rowid).fadeOut(500, function() {
                                $(this).remove(); // Remove row
                            });
                            toast.remove(); // Remove the toast 
                        });
                    }, 100);

                }else {
                    //showAlert("Operation failed. Please try again.", "error");
                    toastr.error(response, 'Error', {
                        timeOut: 2000,
                        closeButton: true
                    });
                }
            }
        });
    }

</script>
<script>
    	 function paymentDetailsfunction(reqid, reqfor, mode, currentmonth,reqNumber) { 
        // alert(reqid)
        // alert(reqNumber)
        $.ajax({
            type: 'POST',
            url: 'Checksalpayments.php',
            data: {
                action: 'checkPaymentStatus',
                rqNumber: reqNumber,
                reqid: reqid,
                reqfor: reqfor
            },
            cache: false,
            success: function(response) {
                // Trim any accidental whitespace
                response = $.trim(response);

                // Handle numeric and error cases
                if (response === '0') {
                    // Not paid — proceed to show payment details
                    $.ajax({
                        type: 'POST',
                        url: 'requestdetails.php',
                        data: {
                            reqid: reqid,
                            reqfor: reqfor,
                            mode: mode,
                            current_month: currentmonth
                        },
                        cache: false,
                        success: function(html) {
                            $('#payment_request_details').modal('show');
                            $("#payment_request_details .payment_details_body").html(html);
                        },
                        error: function() {
                            $('#payment_request_details').modal('show');
                            $("#payment_request_details .payment_details_body").html(
                                "<h4 class='text-danger'>Error loading payment details. Please try again.</h4>"
                            );
                        }
                    });
                } else if (parseInt(response) > 0) {
                    // Already paid
                    $('#payment_request_details').modal('show');
                    $("#payment_request_details .payment_details_body").html(
                        "<center><h4 class='text-warning'>This payment request is already paid!<br>Please check the report and refresh the page.</h4><center>"
                    );
                    // Optional auto-refresh after 3 sec
                    setTimeout(() => location.reload(), 3000);
                } else {
                    // Error
                    $('#payment_request_details').modal('show');
                    $("#payment_request_details .payment_details_body").html(
                        "<center><h4 class='text-danger'>There was an error while checking payment status. Please contact support.</h4><center>"
                    );
                }
            },
            error: function() {
                $('#payment_request_details').modal('show');
                $("#payment_request_details .payment_details_body").html(
                    "<center><h4 class='text-danger'>Request failed. Please check your network or contact support.</h4><center>"
                );
            }
        });
    }
function reject_Detailsfunction(reqid, requestfor, pr_num) {
        if (!confirm('Are you sure you want to reject this Request No. '  +  pr_num  +  ' ?')) {
            return;
        }
        $.ajax({
            url: 'sal_adv_rejectModal_allpending.php',
            type: 'POST',
            data: {
                action :"retrive_modal_detail",
                reqid:          reqid,
                requestfor:     requestfor,
                pr_num:         pr_num
            },
            success: function(response) {
                $('#rejct_modlBody').html(response);
                $('#rejectModal').modal('show');
            },
            error: function() {
                alert('Something went wrong. Please try again.'); 
            }
        });
    }
</script>