<?php
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<div class="panel panel-default m-0">
    <div class="panel-heading">
        <h3 class="panel-title">New Operator Approvals</h3>
    </div>
    <div class="panel-body">
        <div class="row" id="listing_reqtab2">
            <div class="col-lg-12 col-sm-12 ">
                <div class="row">
                    <div class="form-row">
                        <div class="col-lg-2 col-md-1 col-sm-3 col-xs-6">
                            <div class="num_rows mb-1 ml-1">
                                <select class="form-control" name="state" id="maxRows" onChange="Call_data(1,0,'NewOperator')">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="200">200</option>
                                    <option value="5000">ALL </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 table-responsive">
                <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID_pending_tab">
                    <thead style="background-color: #dcf0ff;">
                        <tr>
                            <th class="text-center" id="id">Sl.no</th>
                            <th class="text-center" id="Operator">Operator</th>
                            <th class="text-center" id="Contact">Contact Number</th>
                            <th class="text-center" id="Project">Project</th>
                            <th class="text-center" id="SubProject">Sub Project</th>
                            <th class="text-center" id="State">State</th>
                            <th class="text-center" id="District">District</th>
                            <th class="text-center" id="Block">Block</th>
                            <th class="text-center" id="Habitat">Habitat</th>
                            <th class="text-center" id="Status">Status</th>
                            <th class="text-center" id="Action">Action</th>
                        </tr>
                    </thead>
                    <tbody id="pending_tab_data">
                        <?php
                        $query = "SELECT pom.id, pom.operatorid, pom.operatorname, pom.status, pom.approvalstatus, pom.holdstatus, podtls.habitatid, pom.enteredby, pj.pname, spj.spname, pjs.id AS stateid, pjs.sname, pjd.id AS distid, pjd.distname, pjb.id AS blockid, pjb.blockname, pom.operatorcontact FROM prj_optr_master pom  JOIN prj_optr_prjdetails podtls ON pom.operatorid=podtls.optrid  JOIN prj_project pj ON pj.id=podtls.prjid  JOIN prj_subproject spj ON spj.id=podtls.subprjid  JOIN prj_state pjs ON pjs.id=podtls.stateid  JOIN prj_district pjd ON pjd.id=podtls.distid JOIN prj_block pjb ON pjb.id=podtls.blockid ";

                        if ($sessionid == '74') {
                            $query .= " WHERE pom.approvalstatus='1' ORDER BY pom.createdon DESC";
                        } else if ($sessionid == '615') {
                            $query .= " WHERE pom.approvalstatus='0' AND pom.holdstatus='0' AND pom.status='1' ORDER BY pom.createdon DESC";
                        } else {
                            $query = ''; // Set query to an empty string if sessionid is not 89 or 615
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div id="rows_count"></div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        Call_data(1, 1, 'NewOperator');
    });

    function Call_data(current, start, typeS) {
        var limit = $('#maxRows').val();
        var query = '<?php echo addslashes($query); ?>';
     
        $.ajax({
            url: "finance/NewOperator/NewOperatorAjax.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                start: start,
                caltype: typeS
            },
            beforeSend: function() {
                $('tbody').html(`
                    <div id="preloader-background">
                        <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                        <svg id="centre-logo" width="0.833in" height="0.931in">
                            <image x="0px" y="0px" width="70px" height="70px" xlink:href="../basic/settings/images/logo2.png" />
                        </svg>
                    </div>
                `);
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('tbody').html(obj.tbl);
                $('#rows_count').html(obj.pgHtml);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching data:', error);
                console.log('XHR Status:', status);
                console.log('XHR Response:', xhr.responseText);
                $('tbody').html('<p>Error loading data.</p>');
            }
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        Call_data(current, '', 'NewOperator');
    }
</script>