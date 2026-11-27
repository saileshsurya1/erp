<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
include_once('../../../approvalmatrixfunction.php');
?>

<title>LC Request View : Suryam Group</title>
<div id="page-wrapper">

   <section class="top-sec">

      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success fw-bolder p-3 text-center">LC Request View Details
               <span class="float-right list_icon mt-1">
                  <a href="lcreqlist.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
               </span>
            </h4>
         </div>
      </div>


      <?php

   $query = mysqli_query($con, "SELECT
        x.*,
        y.organisation,
        CASE
            WHEN x.purpose='Supplier' THEN s.supplier_name
            WHEN x.purpose='Vendor' THEN v.vendor_name
        END AS Party_Name,
        a.pname,
        c.fullname,
        d.spname
    FROM fin_lcr x
    LEFT JOIN prj_organisation y ON x.org = y.id
    LEFT JOIN prj_supplier s
        ON x.party = s.id AND x.purpose = 'Supplier'
    LEFT JOIN prj_vendor v
        ON x.party = v.id AND x.purpose = 'Vendor'
    LEFT JOIN prj_project a ON x.pr_id = a.id
    LEFT JOIN prj_subproject d ON x.spr_id = d.id
    LEFT JOIN mstr_emp c ON x.enter_by = c.id
    WHERE x.status='1'
    AND x.id='" . $_GET['id'] . "'");



      $fetch = mysqli_fetch_object($query);
      $id = $_GET['id'];

      ?>

      <div class="row">

         <?php if (isset($msg)) {
            echo "<i style=color:#33D15B;>" . $msg . "</i>";
         } ?>

         <div class="col-lg-12 col-md-12 col-sm-12">

            <div class="panel-body">

               <div class="table-responsive">
                  

                  <div class="col-lg-12">
                     <h5 class="fw-bolder border-bottom">Basic:</h5>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                        <div class="form-group">

                           <label>Organisation :</label>

                           <span style="font-weight:600"><?php echo $fetch->organisation; ?></span>

                        </div>

                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                        <div class="form-group">

                           <label>LC Request No :</label>

                           <span style="color:blue;font-weight:600"><?php echo $fetch->lcrno; ?></span>

                        </div>

                     </div>

                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                        <div class="form-group">

                           <label>Project :</label>

                           <?php echo $fetch->pname; ?>

                        </div>

                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                        <div class="form-group">

                           <label>Sub Project :</label>

                           <?php echo $fetch->spname; ?>

                        </div>

                     </div>

                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                        <div class="form-group">

                           <label>Purpose :</label>

                           <?php echo $fetch->purpose; ?>

                        </div>

                     </div>

                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                        <div class="form-group">

                           <label>Party Name :</label>

                           <?php echo $fetch->Party_Name; ?>

                        </div>

                     </div>

                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                        <div class="form-group">

                           <label>Credit Days :</label>

                           <?php echo $fetch->cday; ?>

                        </div>

                     </div>

                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                        <div class="form-group">

                           <label>Expected Supply Date :</label>

                           <?php echo $fetch->esd; ?>

                        </div>

                     </div>

                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                        <div class="form-group">

                           <label>Expected Expire Date :</label>

                           <?php echo $fetch->eed; ?>

                        </div>

                     </div>
                     
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                        <div class="form-group">

                           <label>Created By :</label>

                           <?php echo getAllemployeedetails($con, $fetch->created_by, $isExcelExport = true); ?>

                        </div>

                     </div>


                  </div>

                  <div class="col-lg-12">

                     <h5><b>PO / JO Details: </b></h5>

                     <div class="col-lg-12">

                        <table id="dlrtbl" class="table table-striped table-hover table-bordered" >

                           <thead>
                                <tr>
                                    <th style="text-align:center;">JO / PO No.</th>
                                    <th style="text-align:center;">Amount</th>
                                    <th style="text-align:center;">Amount In Words</th>
                                    <th style="text-align:center;">Project</th>
                                    <th style="text-align:center;">Sub Project</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                            
                            <?php
                            if ($fetch->purpose == 'Supplier') {
                            
                                $sqlquery = mysqli_query($con, "
                                    SELECT
                                        x.*,
                                        y.po_no AS ponoorginal,
                                        y.id AS poid,
                                        y.sp_id,
                                        y.prj_id,
                                        p.pname,
                                        sp.spname
                                    FROM fin_lcr_po_dtls x
                                    LEFT JOIN prj_po_order y
                                        ON x.po_no = y.id
                                    LEFT JOIN prj_project p
                                        ON y.prj_id = p.id
                                    LEFT JOIN prj_subproject sp
                                        ON y.sp_id = sp.id
                                    WHERE x.status='1'
                                    AND x.lcr_id='" . $_GET['id'] . "'
                                ");
                            
                                while ($data = mysqli_fetch_object($sqlquery)) {
                            ?>
                            
                                    <tr>
                                        <td class="openpomodal"
                                            data-toggle="modal"
                                            data-target="#poopenmodal"
                                            data-poid="<?php echo $data->poid; ?>"
                                            style="color:#0000FF;cursor:pointer;font-size:12px;font-weight:800;">
                                            <?php echo $data->ponoorginal; ?>
                                        </td>
                            
                                        <td style="text-align:center;">
                                            <?php echo $data->amnt; ?>
                                        </td>
                            
                                        <td style="text-align:center;">
                                            <span style="color:blue;font-weight:600;">
                                                <?php echo convertToIndianCurrency($data->amnt) . " Only."; ?>
                                            </span>
                                        </td>
                            
                                        <td style="text-align:center;">
                                            <?php echo $data->pname; ?>
                                        </td>
                            
                                        <td style="text-align:center;">
                                            <?php echo $data->spname; ?>
                                        </td>
                                    </tr>
                            
                            <?php
                                }
                            
                            } elseif ($fetch->purpose == 'Vendor') {
                            
                                $sqlquery = mysqli_query($con, "SELECT x.*, y.jon AS jobnorginal, z.pr_id, z.spr_id, p.pname, sp.spname FROM fin_lcr_po_dtls x LEFT JOIN fin_lcr z ON x.lcr_id = z.id LEFT JOIN prj_joborder_req y ON x.po_no = y.id LEFT JOIN prj_project p ON z.pr_id = p.id LEFT JOIN prj_subproject sp ON z.spr_id = sp.id
                                    WHERE x.status='1'
                                    AND x.lcr_id='" . $_GET['id'] . "'
                                ");
                            
                                while ($data = mysqli_fetch_object($sqlquery)) {
                            ?>
                            
                                    <tr>
                                        <td>
                                            <?php echo $data->jobnorginal; ?>
                                        </td>
                            
                                        <td style="text-align:center;">
                                            <?php echo $data->amnt; ?>
                                        </td>
                            
                                        <td style="text-align:center;">
                                            <span style="color:blue;font-weight:600;">
                                                <?php echo convertToIndianCurrency($data->amnt) . " Only."; ?>
                                            </span>
                                        </td>
                            
                                        <td style="text-align:center;">
                                            <?php echo $data->pname; ?>
                                        </td>
                            
                                        <td style="text-align:center;">
                                            <?php echo $data->spname; ?>
                                        </td>
                                    </tr>
                            
                            <?php
                                }
                            }
                            ?>
                            
                            </tbody>
                        </table>

                     </div>

                  </div>

                     <div class="col-lg-12">
                         <div class="col-lg-12">
                            <table id="dlrtbl" class="table table-striped table-hover table-bordered">
    
                               <thead>
    
                                  <tr>
    
                                     <th>Description</th>
    
                                  </tr>
    
                               </thead>
    
                               <tbody>
    
                                     <tr>
    
                                        <td><?php echo $fetch->descpp; ?></td>
    
                                     </tr>
                               </tbody>
    
                            </table>
                         </div>



                     </div>

                  <div class="col-lg-12">

                     <h5><b>Other Terms Details: </b></h5>

                     <div class="col-lg-12">

                        <table id="dlrtbl" class="table table-striped table-hover table-bordered">

                           <thead>

                              <tr>

                                 <th>Other Terms</th>

                              </tr>

                           </thead>

                           <tbody>

                              <?php

                              $ttlpramnt = 0;

                              $sqlquery = mysqli_query($con, "SELECT * FROM `fin_lcr_other_terms` WHERE lcr_id='" . $_GET['id'] . "'  ");



                              while ($data = mysqli_fetch_object($sqlquery)) {

                              ?>

                                 <tr>

                                    <td><?php echo $data->txt; ?></td>

                                 </tr>

                              <?php } ?>

                           </tbody>

                        </table>

                     </div>

                  </div>

               </div>

               <?php
                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $menuurl = 'finance/LC_Processing/LC_Request/pending_lcreqlist.php';
                  $menuid = getMenuById($con, $menuurl);
                  $total_aprv_stage = getTotalapprovalstage($con, $menuid);
                  $lcdocs = mysqli_query($con, "SELECT `stage_no`,`aprv_status`,`created_by`,`pr_id`,`spr_id`,`amntt`,`org` FROM fin_lcr WHERE id = '$id' ");
                  $lcdata = mysqli_fetch_object($lcdocs);
                  $stage_no =  $lcdata->stage_no;
                  $created_by = $lcdata->created_by;
                  $apval_status = $lcdata->aprv_status;
                  $gettable = 'fin_lcr_req_aprv';
                  $colfield1 = 'lc_rq_id';
                  $colfield2 = 'aprvr_id';
                  $colfield3 = 'check_status';
                  $refdata1 = $id;
                  $dept_id = getdeptid($con, $created_by);
                  $project_id = $lcdata->pr_id;
                  $subproj_id = $lcdata->spr_id;
                  $orgn_id = $lcdata->org;
                  $request_amount = $lcdata->amntt;
                  $stageColumnHistory = "aprvr_stg";
                  $group_id_nm = "group_id";
                  $tblid = 'id';
                  $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";
                  $group_id = getDbResult($con, $group_id_nm, $gettable, $where);
                  $appfirstid = checkbutton($con, $menuid, $stage_no, $apval_status, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id);

                  //print_r($appfirstid);
                  $approver = explode(',', $appfirstid);
                  $cntapprvrs = count($approver);
                  $appr_code = "";
                  if ($apval_status == 1) {
                     $appr_code = "post";
                  } else {
                     $appr_code = "during";
                  }

                  $approver_query = mysqli_query($con, "SELECT `aprvr_id` FROM fin_lcr_req_aprv WHERE  lc_rq_id = '$id' AND check_status = '4' ORDER BY `updated_on` DESC LIMIT 1");
                  $rent_approver = mysqli_fetch_object($approver_query);
                  $approved_by = $rent_approver->aprvr_id;

                  $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

                  $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
                  ?>

                  <!-- Approval Section -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                     <div class="panel panel-default">
                        <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4)) { ?>
                           <div class="panel-heading clearfix p-1 bg-dark">
                              <div class="pull-left">

                                 <div class="nav nav-pills">
                                    <?php while ($fetch = mysqli_fetch_array($qry)) {
                                       if ($apval_status != 4 && $fetch['name'] != "Release") {

                                    ?>

                                          <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                             data-toggle="tab" aria-expanded="false"
                                             style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                       <?php } else if ($fetch['name'] == "Release" && $apval_status == 4 && $approved_by == $sessionid) { ?>
                                          <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                             data-toggle="tab" aria-expanded="false"
                                             style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php
                                       }
                                    } ?>

                                 </div>
                              </div>
                           </div>
                           <div class="panel-body p-1">
                              <div class="tab-content p-0">
                                 <?php
                                 $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
                                 while ($fetch1 = mysqli_fetch_array($qry2)) {

                                 ?>

                                    <div class="tab-pane fade <?php if ($act_rels != '') {
                                                                  echo $act_rels;
                                                               } else {
                                                                  $act_rels == '';
                                                               } ?>"
                                       id="tab_<?php echo $fetch1['name']; ?>">
                                       <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                          id="submit<?php echo $fetch1['name']; ?>Form">
                                          <div class="row">
                                             <?php if ($fetch1['name'] == "Hold") { ?>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                   <div class="form-group">
                                                      <label>Hold Days</label>
                                                      <input type="number" class="form-control" name="hold_days"
                                                         id="hold_days">
                                                      <div class="error-message" id="hold_days_error"
                                                         style="color: red; display: none;">Please enter a valid number
                                                         of days.</div>
                                                   </div>
                                                </div>
                                             <?php }
                                             if ($fetch['name'] != "Release") {

                                                $act_rels = "";
                                             } ?>
                                             <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                   <div class="form-group">
                                                      <label for="cancel_rf">
                                                         <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                            Reason</h5>
                                                      </label>

                                                      <textarea class="form-control"
                                                         name="<?php echo $fetch1['name']; ?>"
                                                         id="<?php echo $fetch1['name']; ?>" rows="3"
                                                         style="resize: none;" required=""
                                                         placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                      <div class="error-message"
                                                         id="<?php echo $fetch1['name']; ?>_error"
                                                         style="color: red; display: none;">Please enter a message.
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id']; ?>" name="parent_id"
                                                   id="parent_id">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>"
                                                   id="menu_id">
                                                <input type="hidden" name="req_amntt" value="<?= $request_amount; ?>"
                                                   id="req_amntt">
                                                <input type="hidden" name="apval_status" value="<?= $apval_status; ?>"
                                                   id="apval_status">
                                                <input type="hidden" name="created_by" value="<?= $created_by; ?>"
                                                   id="created_by">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                   id="stage_no">
                                                <input type="hidden" name="group_id" value="<?= $group_id; ?>"
                                                   id="group_id">

                                                <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                   $button_active = $fetch_button['name'];
                                                } ?>
                                                <input type="hidden" name="dynamic_button"
                                                   value="<?= $button_active; ?>" id="dynamic_button">
                                                <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                   id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                   class="btn btn-success mr-2 mt-4"
                                                   onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                </button>

                                             </div>
                                          </div>
                                       </form>
                                    </div>

                                 <?php }
                                 ?>
                              </div>
                           </div>
                        <?php } ?>
                     </div>
                  </div>
                  <!-- Approval Trail -->
                  <?php
                  $lchistry = mysqli_query($con, "SELECT * FROM `fin_lcr_req_aprv` WHERE `lc_rq_id` = " . $_GET['id'] . " ORDER BY  `id`  ASC");
                  if (mysqli_num_rows($lchistry) > 0) {
                  ?>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                           <h5 class="fw-bolder m-0">Approval Trail:</h5>
                        </div>
                        <div class="panel-body">
                           <div class="panel-group" id="accordion">
                              <div class="panel panel-default">
                                 <div class="panel-heading">
                                    <h4 class="panel-title">
                                       <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                          class="text-decoration-none"> <i
                                             class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                                          :</a>
                                    </h4>
                                 </div>
                                 <div id="collapseOne" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                          <div class="table-responsive">
                                             <table class="table table-striped table-bordered table-hover">
                                                <thead class="bg-success">
                                                   <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                   <th class="text-center">Status</th>
                                                   <th class="text-center">Action By</th>
                                                   <th class="text-center">Message</th>
                                                   <th class="text-center">Trail Date and Time</th>
                                                   <th class="text-center">IP Address</th>
                                                </thead>
                                                <tbody>
                                                   <?php
                                                   $i = 1;
                                                   while ($row = mysqli_fetch_object($lchistry)) {
                                                      $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->aprvr_id");
                                                      $employee = mysqli_fetch_object($employeeQuery);
                                                   ?>
                                                      <tr>
                                                         <td class="text-center"><?php echo $i; ?></td>
                                                         <td class="text-center"><?php echo $row->remark ? $row->remark : 'Not Available'; ?>
                                                         </td>
                                                         <td class="text-center">
                                                            <?php echo $employee->fullname; ?></td>
                                                         <td class="text-center"><?php echo $row->message ? $row->message : 'Not Available'; ?>
                                                         </td>
                                                         <td class="text-center">
                                                            <?php
                                                            $created_on = $row->updated_on;
                                                            $con_datefomat = getdateformat($con); //D-M-Y
                                                            $con_dt = date($con_datefomat, strtotime($created_on));
                                                            $your_array = explode(" ", $created_on);
                                                            ?>
                                                            <?php echo $con_dt . " " . $your_array[1]; ?></td>
                                                         <td class="text-center">
                                                            <?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                                      </tr>
                                                   <?php
                                                      $i++;
                                                   }
                                                   ?>
                                                </tbody>
                                             </table>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               <?php } ?>


            </div>


         </div>

         <!-- /.panel -->
         <div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">
            <!--- today changed sreedhar--->
            <div class="modal-dialog">
               <div class="modal-content">
                  <div class="modal-header">
                     <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                     <h4 class="modal-title" id="po_Details">PO Details</h4>
                  </div>
                  <div class="modal-body">
                     <div class="loader">
                        Your request is processing.....please wait
                     </div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                  </div>
               </div>
            </div>
         </div>

      </div>

   </section>

</div>

<!-- /#page-wrapper -->

<?php require_once('../../../new_footer.php'); ?>


<script>

   function tab_submit(tab_name) {
      var msg = $('#' + tab_name).val();
      var errorDiv = $('#' + tab_name + '_error');
      var rejform = $('#submit' + tab_name + 'Form');

      if (tab_name == "Hold") {
         var holdDays = $('#hold_days').val();

         if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <=
               0) {
               $('#hold_days').css("border", "2px solid #ec1313");
               $('#hold_days').focus();
               $('#hold_days_error').text(
                  "Please enter a valid number of days.").show();
               return false;
         }
      }

      if (msg == '') {
         $('#' + tab_name).css("border",
               "2px solid #ec1313");
         $('#' + tab_name).focus();
         errorDiv.text("Please enter a message.").show();
         return false;
      }

      $.ajax({
         url: "submit_lcr_apvl.php",
         data: rejform.serialize() +
               "&action=" + tab_name,
         type: 'POST',
         beforeSend: function() {
               $('#loading').html(
                  '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
               );
         },
         success: function(data) {
               if (data == 1) {
                  swal({
                     title: 'LC Request Number ' + tab_name,
                     text: 'Successfully ' + tab_name + '!',
                     type: 'success',
                     confirmButtonColor: '#DD6B55'
                  }, function() {
                     window.location.href = 'pending_lcreqlist.php'
                  });
               }
         }
      });


   }
</script>

<script>
   $('.openpomodal').on('click', function() {
      var poid = $(this).data("poid");
      //alert(poid);
      $.ajax({
         type: 'POST',
         url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",
         data: {
            poid: poid
         },
         cache: false,
         beforeSend: function() {
            $('.loader').show(); // Assuming that you have some loader defined
         },
         success: function(html) {
            $("#poopenmodal").find(".modal-body").empty();
            $("#poopenmodal").find(".modal-body").append(html);
         },
      });
   });
</script>