<?php  
require_once('../../auth.php'); 
require_once('../../config.php');
require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible
require_once '../../new_header.php';
?>
<!-- 
   ::Page Nomenclature:: 
   # Module Name: Finance Module
   # Page Name: mngpayoverview.php
   # About Page: This page is used for uploaded payment list page with different approval stages and final bank statement as well.
   # Creation By: Gayatri Gochhayat
   # Creation Date: 16/01/2023
   # Linked Page(s): 
   # Database Tables: 
   -->

   
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                        <?php
                            if (isset($_GET['accid'])) {
                                $accid = $_GET['accid'];
                                $accqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='$accid'");
                                $fthacc = mysqli_fetch_object($accqr);
                            }
                        ?>
                     <h4 class="page-header p-3 mb-2">
                        <span class="text-danger"><?php if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?></span> Payment Overview
                     </h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                     <div class="text-right">
                        <button onClick='<?php if(isset($msg)) { echo 'javascript:history.go(-2)';} else{ echo 'javascript:history.go(-1)';}?>' class="btn btn-warning fw-bolder">Back</button>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <!-- Body Starts Here -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel tabbed-panel panel-info">
                        <!-- Approvals -->
                        <?php if(isset($msge)) { echo "<b><p style=color:#05b832;>".$msge."</p></b>"; } ?>
                        <div class="panel-heading clearfix">
                           <div class="panel-title pull-left"><strong style="color: #e50808;">Opening Balance of <?php if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?>: &#8377; <?php if (isset($_GET['accid'])) { echo $fthacc->accamount; } ?></strong>
                           </div>
                           <div class="pull-right">
                              <ul class="nav nav-tabs fw-bolder">
                                 <li class="active">
                                    <a href="mngpayoverview.php?accid=<?php if (isset($_GET['accid'])) { echo $_GET['accid']; } ?>">Initial Assignment</a>
                                 </li>
                                 <li>
                                    <a href="confirmation.php?accid=<?php if (isset($_GET['accid'])) { echo $_GET['accid']; } ?>">Confirmation</a>
                                 </li>
                                 <li>
                                    <a href="finalstatement.php?accid=<?php if (isset($_GET['accid'])) { echo $_GET['accid']; } ?>">Final Statement</a>
                                 </li>
                              </ul>
                           </div>
                        </div>
                        <div class="panel-body">
                           <!-- search section -->
                           <div class="row">
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Transaction Form</label>
                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()"/>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Transaction To</label>
                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()"/>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Payee Name</label>
                                    <select name="payee_name" id="payee_name" class="form-control select2" onChange="load_data('', 0)">
                                    <option value="">-- Select Payee Name-- </option>
                                       <?php
                                          $dptqry = "SELECT DISTINCT `payee_name` FROM `fin_banking_imports` ORDER by `payee_name` desc";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->payee_name . '">' . $getdptj->payee_name . '</option>';
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Account Number</label>
                                    <select name="account_num" id="account_num" class="form-control select2" onChange="load_data('', 0)">
                                    <option value="">-- Select Account Number-- </option>
                                       <?php
                                          $dptqry = "SELECT DISTINCT `account_num` FROM `fin_banking_imports` ORDER by `account_num` desc";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->account_num . '">' . $getdptj->account_num . '</option>';
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Transaction Type</label>
                                    <select name="transac_type" id="transac_type" class="form-control select2" onChange="load_data('', 0)">
                                       <option value="">-- Select Transaction Type-- </option>
                                       <option value="Debit">Debit</option>
                                       <option value="Credit">Credit </option>
                                    </select>
                                 </div>
                              </div>

                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <label for="pname">Search </label>
                                 <div class="form-group input-group ">
                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                    <span class="input-group-btn">
                                       <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                       </button>
                                    </span>
                                 </div>
                              </div>

                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4 mt-3">
                                  <div class="num_rows">
                                      <!--Show Numbers Of Rows -->
                                      <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                          <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                          <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                          <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                          <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                          <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                          
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-3">
                                 <input type="hidden" name="bankaccid" id="bankaccid" value="<?php echo $_GET['accid'];?>"/>
                                 <input type="hidden" name="parameter" id="parameter" value="initial"/>
                                 <!-- <input type="button" name="filter" id="filter" value="Filter" class="btn btn-info" />  -->
                                 <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info" /> 
                                 <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                              </div>
                           </div>
                           <!-- search end -->
                           <div class="tab-content" id="filterdata">
                              <div class="tab-pane fade in active" id="initial">
                                 <!------------------- Initial Assignment Table ------------------->
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="assgnPays">
                                       <thead>
                                          <tr class="bg-dark">
                                             <th id="sl_no">#</th>
                                             <th id="transac_dt">Transaction Date</th>
                                             <th id="pr_no">PR No.</th>
                                             <th id="pyee_nm">Payee Name</th>
                                             <th id="acc_no">Account No</th>
                                             <th id="transc_type">Transaction Type</th>
                                             <th id="deposits">Deposits</th>
                                             <th id="withdrawal">Withdrawals</th>
                                             <th>Operations</th>
                                          </tr>
                                       </thead>

                                       <tbody>
                                       <?php
                                          $bnkacc = $_GET['accid'];
                                          $result1 = "SELECT x.*, x.id as paymntid, y.*, y.id as stmntid FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND y.`status`='1' AND y.`bnkacc_id`='$bnkacc' AND x.`is_pay_aprvd`='0' ";
                                       ?>
                                       </tbody>
                                    </table>
                                 </div>
                                 <div id="rows_count"></div>
                                 <!------------------- Initial Assignment End ------------------->
                              </div>
                           </div>
                        </div>
                        <!-- /.panel-body -->
                     </div>
                     <!-- /.panel -->
                  </div>
                  <!-- //Body Ends Here -->
               </div>
            </section>
            <!-- Modal -->
            <div class="modal fade" id="paymentassignModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
               <div class="modal-dialog modal-lg" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Payment Assignment</h5>
                     </div>
                     <div class="modal-body" id="payassign_result">
                        
                     </div>
                     <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                     </div>
                  </div>
               </div>
            </div>
            <!-- modal end -->
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../new_footer.php'); ?>
      

<script type="text/javascript">
     $(document).ready(function(){
       $('#assgnPays th').addClass('sorting');  
        load_data(); 
     });

     $('#assgnPays th').on("click", function(){                 
        if ($(this).hasClass("desc")){
            $('#assgnPays th').removeClass('desc');
            $('#assgnPays th').removeClass('asc');
            $(this).addClass('asc');
            
        } else{
            $('#assgnPays th').removeClass('desc');
            $('#assgnPays th').removeClass('asc');
            $(this).addClass('desc');

            
        }
        load_data(); 
     }); 
    function load_data(current, start){
        var limit = $('#maxRows').val();
        
       
        var pgNm = "mngpayoverview";  //sailesh 
        
        if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
        var query = "<?php echo $result1;?>";

        var from_date = $('#from_date').val();  
        var to_date = $('#to_date').val(); 
        var payee_name = $('#payee_name').val();  
        var account_num = $('#account_num').val(); 
        var transac_type = $('#transac_type').val(); 
        var altbsurch = $('#altbsurch').val();

       if(from_date!='' && to_date!=''){
            query += " AND x.`transac_dt` BETWEEN '"+from_date+"' AND '"+to_date+"'";
        }
        else if(from_date!=''){
            query += " AND x.`transac_dt` = '"+from_date+"'";
        }
        else if(to_date!=''){
            query += " AND x.`transac_dt` = '"+to_date+"'";
        }
        if( payee_name!=''){
            query += " AND x.`payee_name` = '"+payee_name+"'";
        }
        if (transac_type != '') {
            query += " AND x.`transac_type` ='" + transac_type + "' ";
        }
        if (account_num != '') {
            query += " AND x.`account_num` ='" + account_num + "' ";
        }
        if (altbsurch != '') {
         query += " AND (x.`transac_amt` LIKE '%" + altbsurch + "%' OR  x.`transac_type` LIKE '%" + altbsurch + "%' OR  x.`payee_name` LIKE '%" + altbsurch + "%' OR x.`transac_dt` LIKE '%" + altbsurch + "%' OR x.`account_num` LIKE '%" + altbsurch + "%')";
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
            sortby = "ORDER BY x.`transac_dt` ASC";
        }

        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'transac_dt') {
            query += " ORDER BY `x`.`transac_dt` ";
        }
        if (field == 'pr_no') {
            query += " ORDER BY `x`.`pr_num`";
        }
        if (field == 'pyee_nm') {
            query += " ORDER BY `x`.`payee_name`";
        }
        if (field == 'acc_no') {
            query += "ORDER BY `x`.`account_num`";
        }
        if (field == 'transc_type') {
            query += " ORDER BY `x`.`transac_type`";
        }
        if (field == 'deposits') {
            query += " ORDER BY `x`.`transac_amt`";
        }
        if (field == 'withdrawal') {
            query += " ORDER BY `x`.`transac_amt` ";
        }


        query += sortby;
        //alert(query);
        $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/finance/payment_overview/getmngoverview.php",
            method:"POST",                   
            data:{query:query,page:current,limit:limit,pageName:pgNm,start:start},                    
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

   
     function handleDateSelection() {
      var startDate = document.getElementById("from_date").value;
      var endDate = document.getElementById("to_date").value;
      load_data('', 0);
     }

     function downloadexcel() {

        var from_date = $('#from_date').val();  
        var to_date = $('#to_date').val(); 
        var payee_name = $('#payee_name').val();  
        var account_num = $('#account_num').val(); 
        var transac_type = $('#transac_type').val(); 
        var altbsurch = $('#altbsurch').val();
        var bankaccid = $('#bankaccid').val();
        
       window.location.replace("<?php echo SITE_URL; ?>/basic/finance/payment_overview/mngpayoverview_excel.php?from_date=" + from_date
       + "&to_date="+to_date + "&payee_name="+payee_name + "&account_num="+account_num+"&transac_type="+transac_type+ "&altbsurch="+altbsurch + "&bankaccid="+ bankaccid);
       
    }

</script>
