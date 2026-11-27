<?php require_once('../../auth.php'); require_once('../../config.php'); 
require_once '../../new_header.php';
error_reporting(0);
function getdateformat($con)
{ // get currency form dynamic table

    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

    $getdate = mysqli_fetch_assoc($getdateformatdetails);

    return $getdate['value'];
}
?>
<title>Expired Online Payment</title>
<?php
$requestfor = isset($_GET['requestfor']) ? $_GET['requestfor'] : 'Supplier';
$sessionid = $_SESSION['ERP_SESS_ID'];
$requestTypes = ['Supplier', 'Vendor', 'Transporter','Rent','Operator','Others','Expense','HR'];
$pendingCounts = [];
foreach ($requestTypes as $type) {
    $query = "SELECT COUNT(*) AS count FROM fin_online_payment_details  WHERE `request_for` = '$type' AND `status_code` = 'j'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $pendingCounts[$type] = $row['count'];
}
// Assign pending counts
$supplierpending = $pendingCounts['Supplier'];
$vendorpending = $pendingCounts['Vendor'];
$transpending = $pendingCounts['Transporter'];
$rentpending = $pendingCounts['Rent'];
$operatorpending = $pendingCounts['Operator'];
$otherspending = $pendingCounts['Others'];
$expensepending = $pendingCounts['Expense'];
$hrpending = $pendingCounts['HR'];
?>
<style>
    .redcls{
        color:blue;
        font-weight:800px;
    }
    #listing_tableID thead {
    position: sticky;
    top: -1px;
    z-index: 999;
    background: #f9f9f9;
    }
    #listing_reqtab .table-responsive {
        overflow-x: auto;
        overflow-y: auto;
        max-height: 500px;
    }
</style>
<div id="page-wrapper"> 
        <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                           <ul class="nav nav-tabs">
                            <?php echo $pendstatement1;?>
                              <li class="<?php if($requestfor == 'Supplier'){?>active<?php }?>"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true" onclick="addToUrl('Supplier')">Supplier<span class="redcls"> <?php echo "(".$supplierpending.")";?></span></a></li>
                              <li class="<?php if($requestfor == 'Vendor'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Vendor')">Vendor<span class="redcls"> <?php echo "(".$vendorpending.")";?></span></a></li>
                              <li class="<?php if($requestfor == 'Transporter'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Transporter')">Transporter<span class="redcls"> <?php echo "(".$transpending.")";?></span></a></li>
                              <li class="<?php if($requestfor == 'Rent'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Rent')">Rent<span class="redcls"> <?php echo "(".$rentpending.")";?></span></a></li>
                              <li class="<?php if($requestfor == 'Operator'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Operator')">Operator<span class="redcls"> <?php echo "(".$operatorpending.")";?></span></a></li>
                              <li class="<?php if($requestfor == 'Others'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Others')">Others<span class="redcls"> <?php echo "(".$otherspending.")";?></span></a></li>
                              <li class="<?php if($requestfor == 'Expense'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Expense')">Expense<span class="redcls"> <?php echo "(".$expensepending.")";?></span></a></li>
                              <li class="<?php if($requestfor == 'HR'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('HR')">HR<span class="redcls"> <?php echo "(".$hrpending.")";?></span></a></li>
                           </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Expired Online Payment</h5>
                            <marquee><p class="mb-0 text-danger">Expired Online Payment / Expired Online Payment /Expired Online Payment</p></marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                     </div>
                     <?php
                        $query = "SELECT bene_ficiary_account_number, request_number, debit_account, bene_ficiary_name FROM `fin_online_payment_details` WHERE `request_for` = '".$requestfor."' AND `status_code` = 'j'";
                        $fetch_data = mysqli_query($con, $query);
                        // Store the results in an array
                        $all_data = [];
                        while ($row = mysqli_fetch_object($fetch_data)) {
                            $all_data[] = $row;
                        }
                     ?>
                     <div class="panel-body p-0">
                        <div class="tab-content">
                            <input name="requestfor" value="<?php echo $requestfor; ?>" id="requestfor" type ="hidden">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                    <form class="" name="search" method="get" action="">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="from_date"><b>From Date:</b></label>
                                                <input type="date" id="from_date" class="form-control" onChange="load_data('', 0)">
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="to_date"><b>To Date:</b></label>
                                                <input type="date" id="to_date" class="form-control" onChange="load_data('', 0)">
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                <label for="from_date"><b>Organisation Name:</b></label>
                                                    <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">Select Organisation</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="from_date"><b>Request Number:</b></label>
                                                    <select name="req_num" id="req_num" class="form-control select2" onChange="load_data('', 0)">
                                                      <option value="">Request Number</option>
                                                      <?php
                                                        $unique_req_num = [];
                                                        foreach ($all_data as $row1) {
                                                            if ($row1->request_number != '' && !in_array($row1->request_number, $unique_req_num)) {
                                                                $unique_req_num[] = $row1->request_number;
                                                                echo '<option value="' . $row1->request_number . '">' . $row1->request_number . '</option>';
                                                            }
                                                        }
                                                      ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="from_date"><b>Beneficiary Account:</b></label>
                                                   <select name="ben_acc_num" id="ben_acc_num" class="form-control select2" onChange="load_data('', 0)">
                                                      <option value="">Beneficiary Account</option>
                                                      <?php
                                                        $unique_ben_acc = [];
                                                        foreach ($all_data as $rowf) {
                                                            if ($rowf->bene_ficiary_account_number != '' && !in_array($rowf->bene_ficiary_account_number, $unique_ben_acc)) {
                                                                $unique_ben_acc[] = $rowf->bene_ficiary_account_number;
                                                                echo '<option value="' . $rowf->bene_ficiary_account_number . '">' . $rowf->bene_ficiary_account_number . '</option>';
                                                            }
                                                        }
                                                      ?>
                                                   </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="from_date"><b>Beneficiary Name:</b></label>
                                                   <select name="ben_acc_nm" id="ben_acc_nm" class="form-control select2" onChange="load_data('', 0)">
                                                      <option value="">Beneficiary Name</option>
                                                      <?php
                                                        $unique_ben_name = [];
                                                        foreach ($all_data as $rowbenm) {
                                                            if ($rowbenm->bene_ficiary_name != '' && !in_array($rowbenm->bene_ficiary_name, $unique_ben_name)) {
                                                                $unique_ben_name[] = $rowbenm->bene_ficiary_name;
                                                                echo '<option value="' . $rowbenm->bene_ficiary_name . '">' . $rowbenm->bene_ficiary_name . '</option>';
                                                            }
                                                        }
                                                      ?>
                                                   </select>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <select name="dem_acc" id="dem_acc" class="form-control select2" onChange="load_data('', 0)">
                                                      <option value="">Demant Account</option>
                                                      <?php
                                                        $unique_dem_acc = [];
                                                        foreach ($all_data as $row3) {
                                                            if ($row3->debit_account != '' && !in_array($row3->debit_account, $unique_dem_acc)) {
                                                                $unique_dem_acc[] = $row3->debit_account;
                                                                echo '<option value="' . $row3->debit_account . '">' . $row3->debit_account . '</option>';
                                                            }
                                                        }
                                                      ?>
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group input-group ">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onChange="load_data('', 0)">
                                                           <option value="10">10</option>
                                                           <option value="25">25</option>
                                                           <option value="50">50</option>
                                                           <option value="100">100</option>
                                                           <option value="200">200</option>
                                                           <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                  </div>
                                            </div>
                                            <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1">
                                                        <a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/expired_payment.php?requestfor=Supplier" class="btn" onClick="history.go(0);">Refresh Page</a>
                                                    </div>
                                            </div>
                                           </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100 text-nowrap" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sorting">SN</th>
                                                <th class="text-center sorting">Organization  Name</th>
                                                <th class="text-center sorting">Request Number</th>
                                                <th class="text-center sorting">Request To/For</th>
                                                <th class="text-center sorting">Request BY</th>
                                                <th class="text-center sorting">Request Date</th>
                                                <th class="text-center sorting">Request Amount</th>
                                                <th class="text-center sorting">Beneficiary Name</th>
                                                <th class="text-center sorting">Beneficiary Account</th>
                                                <th class="text-center sorting">Demant Account</th>
                                                <th class="text-center sorting">Customer Refnum</th>
                                                <th class="text-center sorting">Transaction Date</th>
                                                <th class="text-center sorting">IBLRefNo</th>
                                                <th class="text-center sorting">Status Description</th>
                                                <th class="text-center sorting">Payment By</th>
                                                <th class="text-center sorting">Operation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $baseQuery = "SELECT x.*,y.organisation,z.fullname FROM `fin_online_payment_details` x LEFT JOIN `prj_organisation` y ON x.organisation_id = y.id LEFT JOIN `mstr_emp` z ON x.`request_by` = z.id WHERE x.`request_for` = '".$requestfor."' AND x.`status_code` = 'j'";
                                            ?>
                                        </tbody>
                                    </table>
                                     <div id="rows_count"></div>
                                </div>
                            </div>
                           
                        </div>
                     </div>
                  </div>
                </div>
           </div>
        </section>
    </div>
    <!-- Start trail modal -->
<div class="modal fade" id="releaseModal" tabindex="-1" aria-labelledby="releaseModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="releaseModalLabel">Enter Remark</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="requestNumber">
        <input type="hidden" id="requestFor">
        <input type="hidden" id="requestId">
        <input type="hidden" id="IBLRefNo">
        <div class="form-group">
          <label for="remark">Remark:</label>
          <textarea  class="form-control" id="remark" placeholder="Enter your remark"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="submitRelease()">Submit</button>
      </div>
    </div>
  </div>
</div>
<!-- end trail modal -->
    <?php require_once('../../new_footer.php'); ?>
</div>
<!-- /#wrapper -->
<script type="text/javascript">
    $(document).ready(function(){
       $('#listing_tableID th').addClass('sorting');  
        load_data('',0);
       });

      $('#listing_tableID th').on("click", function(){                 
        if ($(this).hasClass("desc")){
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('asc');
            
        } else{
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('desc');

            
        }
        load_data(); 
     }); 
    function load_data(current, start){
        var limit = $('#maxRows').val();
        var pgNm = "expirepaymentlist";
        if(start!=""){
            var start= "<?php echo $_SESSION['pgNum'];?>"; }
            var query = "<?php echo $baseQuery;?>";
            var requestfor = $('#requestfor').val();  
            var org_name = $('#org_name').val(); 
            var req_num = $('#req_num').val();
            var ben_acc_num = $('#ben_acc_num').val();
            var ben_acc_nm = $('#ben_acc_nm').val();
            var dem_acc = $('#dem_acc').val();
            var altbsurch = $('#altbsurch').val();
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();
            if( org_name!=''){
                query += " AND organisation_id = '"+org_name+"'";
            }
            if (req_num != '') {
                query += " AND request_number like '" + req_num + "' ";
            }
            if (ben_acc_num != '') {
                query += " AND bene_ficiary_account_number like '" + ben_acc_num + "' ";
            }
            if (dem_acc != '') {
                query += " AND debit_account like '" + dem_acc + "' ";
            }
            if (ben_acc_nm != '') {
                query += " AND bene_ficiary_name like '" + ben_acc_nm + "' ";
            }
            if (altbsurch != '') {
                query += " AND (request_number LIKE '%" + altbsurch +
                    "%' OR bene_ficiary_account_number LIKE '%" + altbsurch + "%' OR debit_account LIKE '%" + altbsurch +
                    "%' OR bene_ficiary_name LIKE '%" + altbsurch + "%' OR organisation LIKE '%" + altbsurch + "%' OR fullname LIKE '%" + altbsurch + "%' OR DATE_FORMAT(request_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(transaction_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR request_amount LIKE '%" + altbsurch + "%' OR customer_refnum LIKE '%" + altbsurch + "%' OR status_description LIKE '%" + altbsurch + "%')";
            }
            if (from_date != '' && to_date != '') {
                query += " AND DATE(x.transaction_date) BETWEEN '" + from_date + "' AND '" + to_date + "'";
            } else if (from_date != '') {
                query += " AND DATE(x.transaction_date) >= '" + from_date + "'";
            } else if (to_date != '') {
                query += " AND DATE(x.transaction_date) <= '" + to_date + "'";
            }
            var ascsortfield, ascsortfield, sortby, field = '';
            ascsortfield = $(".asc").attr('id');
            descsortfield = $(".desc").attr('id');
            if (ascsortfield) {
                sortby = " ASC";
                field = ascsortfield;
            } else if (descsortfield) {
                sortby = " DESC";
                field = descsortfield;
            } else {
                sortby = " ORDER BY id DESC";
            }
        query += sortby;
        console.log(query);
        $.ajax({
            url:"get_expirepayment.php",
            method:"POST",                   
            data:{query:query,page:current,limit:limit,pageName:pgNm,start:start,requestfor:requestfor},                    
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                  
            success:function(data)
            {
                var obj = jQuery.parseJSON(data);
                //var obj = JSON.stringify(data);
                console.log(obj['tbl']);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
    }
    function navPage(current){
      $('li.page-item').removeClass('active');
      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      load_data(current);
    }

</script>
<!-- script to disable right click -->
<script>
// document.addEventListener("contextmenu", function(event) {
//     event.preventDefault();
// });
</script>
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function () {
        const tables = document.querySelectorAll(
            "#listing_tableID, #listing_vendor, #listing_transport, #listing_rent, #listing_operator, #listing_others"
        );

        tables.forEach((table) => {
            const thead = table.querySelector("thead");

            if (thead) {
                const tableContainer = table.closest(".table-responsive");

                tableContainer.addEventListener("scroll", function () {
                    let scrollTop = tableContainer.scrollTop;
                    thead.style.position = "sticky";
                    thead.style.top = "0"; // Stick to the top of the container
                    thead.style.zIndex = "999";
                    thead.style.background = "#f9f9f9"; // Ensure visibility
                });
            }
        });
    });
    function addToUrl(requestfor) {
        let url = new URL(window.location.href);
        url.searchParams.set('requestfor', requestfor);
        window.location.href = url.toString(); // Reloads the page with updated URL
    }
    function downloadexcel_all() {
        var pgNm = "expirepaymentlist";
        var query = "<?php echo $baseQuery;?>";
        var requestfor = $('#requestfor').val();  
        var org_name = $('#org_name').val(); 
        var req_num = $('#req_num').val();
        var ben_acc_num = $('#ben_acc_num').val();
        var ben_acc_nm = $('#ben_acc_nm').val();
        var dem_acc = $('#dem_acc').val();
        var altbsurch = $('#altbsurch').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        if( org_name!=''){
            query += " AND organisation_id = '"+org_name+"'";
        }
        if (req_num != '') {
            query += " AND request_number like '" + req_num + "' ";
        }
        if (ben_acc_num != '') {
            query += " AND bene_ficiary_account_number like '" + ben_acc_num + "' ";
        }
        if (dem_acc != '') {
            query += " AND debit_account like '" + dem_acc + "' ";
        }
        if (ben_acc_nm != '') {
            query += " AND bene_ficiary_name like '" + ben_acc_nm + "' ";
        }
        if (altbsurch != '') {
            query += " AND (request_number LIKE '%" + altbsurch +
                "%' OR bene_ficiary_account_number LIKE '%" + altbsurch + "%' OR debit_account LIKE '%" + altbsurch +
                "%' OR bene_ficiary_name LIKE '%" + altbsurch + "%' OR organisation LIKE '%" + altbsurch + "%' OR fullname LIKE '%" + altbsurch + "%' OR DATE_FORMAT(request_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(transaction_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR request_amount LIKE '%" + altbsurch + "%' OR customer_refnum LIKE '%" + altbsurch + "%' OR status_description LIKE '%" + altbsurch + "%')";
        }
        if (from_date != '' && to_date != '') {
            query += " AND DATE(x.transaction_date) BETWEEN '" + from_date + "' AND '" + to_date + "'";
        } else if (from_date != '') {
            query += " AND DATE(x.transaction_date) >= '" + from_date + "'";
        } else if (to_date != '') {
            query += " AND DATE(x.transaction_date) <= '" + to_date + "'";
        }

        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY id ASC";
        }
        
        query += sortby;
        $.ajax({
            url: "expay_excel_download.php",
            method: "POST",
            data:{query:query,pageName:pgNm,requestfor:requestfor},    
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'expiry_payment_All.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>
<script>
    $(document).ready(function () {
        // When FROM DATE is selected
        $("#from_date").on("change", function () {
            var fromDate = $(this).val();
            $("#to_date").attr("min", fromDate); // Set min date for To Date
        });

        // When TO DATE is selected
        $("#to_date").on("change", function () {
            var toDate = $(this).val();
            $("#from_date").attr("max", toDate); // Set max date for From Date
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmRelease(requestNumber, reqFor, reqId ,IBLRefNo) {
    Swal.fire({
        title: "Are you sure?",
        text: "Do you want to release this request?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, release it!",
        cancelButtonText: "No, cancel",
        width: "600px", // Increased popup width
    }).then((result) => {
        if (result.isConfirmed) {
            // Store values in hidden fields
            document.getElementById("requestNumber").value = requestNumber;
            document.getElementById("requestFor").value = reqFor;
            document.getElementById("requestId").value = reqId;
            document.getElementById("IBLRefNo").value = IBLRefNo;
            // Show Bootstrap Modal
            $("#releaseModal").modal("show");
        }
    });
}
function submitRelease() {
    let requestNumber = document.getElementById("requestNumber").value;
    let reqFor = document.getElementById("requestFor").value;
    let reqId = document.getElementById("requestId").value;
    let remark = document.getElementById("remark").value;
    let IBLRefNo = document.getElementById("IBLRefNo").value;

    if (remark.trim() === "") {
        Swal.fire("Error", "Please enter a remark!", "error");
        return;
    }

    $.ajax({
        url: "release_request.php", // Update with correct PHP file
        type: "POST",
        data: {
            request_number: requestNumber,
            request_for: reqFor,
            request_id: reqId,
            remark: remark,
            iblRefNo : IBLRefNo
        },
        dataType: "json",
        success: function (response) {
            $("#releaseModal").modal("hide"); // Hide modal on success
            if (response.status === "success") {
                Swal.fire("Success", response.message, "success");
            } else {
                Swal.fire("Error", response.message, "error");
            }
        },
        error: function () {
            Swal.fire("Error", "Failed to connect to the server", "error");
        }
    });
}

</script>