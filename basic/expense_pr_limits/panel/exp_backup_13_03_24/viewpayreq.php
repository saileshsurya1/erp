<?php 
   require_once('../../auth.php'); 

   require_once('../../config.php'); 

   include_once('../../workflownotif.php');  // Workflow Notification
   require_once '../../new_header.php';
  $history="-1";
?>
<?php

  if(isset($_POST['aprvreq']) || isset($_POST['holdreq']) || isset($_POST['objreq']) || isset($_POST['rjctreq'])) // Add query

  { 

    $payreqid = $_GET['id'];  // pyrq id

    // $allpayreqid = $_GET['reqid'];

    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);    // review msg

    $stg_count_progrs = mysqli_real_escape_string($con, $_POST['stg_count_progrs']);    // count stage for comparsion

    $ttl_stg = mysqli_real_escape_string($con, $_POST['ttl_stg']);    // total stage for comparsion

    $stat_msg_by = $_SESSION['ERP_SESS_ID'];    // aprvr id = aprvr name

    $created_on = date('Y-m-d H:i:s');

    $mainchk=mysqli_query($con,"SELECT `req_no`,`total_amount`,`amt_range_id`,`stg_count_progrs`,`nxt_aprvl_stage`,`created_by` FROM `exp_payment_request` WHERE id='$payreqid'");

    $data=mysqli_fetch_object($mainchk);



    if (isset($_POST['aprvreq'])) {

      $action = "Approved";

    }

    else if (isset($_POST['holdreq'])) {

      $action = "Hold";

    }

    else if (isset($_POST['objreq'])) {

      $action = "Objection";

    }

    else if (isset($_POST['rjctreq'])) {

      $action = "Rejected";

    }



    $sql = mysqli_query($con, "INSERT INTO `exp_pyrq_aprvl_rcrd` (`exp_pyrq_id`, `aprvl_msg`, `aprvl_stg`, `action`, `aprvr_id`, `created_on`) VALUES ('$payreqid', '$reqaprvlmsg', '$stg_count_progrs', '$action', '$stat_msg_by', '$created_on')");



    if (isset($_POST['aprvreq'])) { 

      // ---------------------------------------------------- //

      $newnxtstg = $stg_count_progrs + 1;



      $updstat = mysqli_query($con, "UPDATE `exp_payment_request` SET `stg_count_progrs`='$stg_count_progrs', `nxt_aprvl_stage`='$newnxtstg', `is_approve_show`='2' WHERE `id`='$payreqid'");



      if ($ttl_stg == $stg_count_progrs) {

        $notmsg = "Request no. ". $data->req_no. " of Rs.". $data->total_amount ." ".$action ." By ".$_SESSION['ERP_SESS_FULLNAME'];

        sendWfnotification($con,$notmsg,$payreqid,"Expense Payment Request",$data->req_no,$data->total_amount,$data->created_by,"expense/panel/exp_payapproval.php",$stat_msg_by);

      }else{

        $apprvchk=mysqli_query($con,"SELECT GROUP_CONCAT(`pyrq_empnm`) AS Frstemp  FROM exp_pyrq_payaprv_emp WHERE `pyrq_amtid`='$data->amt_range_id' AND `pyrq_stage`='$newnxtstg'");

        $apprvdata=mysqli_fetch_object($apprvchk);

        $notmsg = "Request no. ". $data->req_no. " of Rs.". $data->total_amount ." ".$action ." By ".$_SESSION['ERP_SESS_FULLNAME'];

        sendWfnotification($con,$notmsg,$payreqid,"Expense Payment Request",$data->req_no,$data->total_amount,$apprvdata->Frstemp,"expense/panel/exp_payapproval.php",$stat_msg_by);

      }



      if ($ttl_stg == $stg_count_progrs) {  // final approval

        $fnlstat = mysqli_query($con, "UPDATE `exp_payment_request` SET `is_approve_show`='3' WHERE `id`='$payreqid'");

      }



      $msg = "Payment Request Has Been Approved";

    }



    else if (isset($_POST['holdreq'])) {

      $fnlstat = mysqli_query($con, "UPDATE `exp_payment_request` SET `is_approve_show`='4' WHERE `id`='$payreqid'");



      $notmsg = "Request no. ". $data->req_no. " of Rs.". $data->total_amount ." ".$action ." By ".$_SESSION['ERP_SESS_FULLNAME'];

        sendWfnotification($con,$notmsg,$payreqid,"Expense Payment Request",$data->req_no,$data->total_amount,$data->created_by,"expense/panel/exp_payapproval.php",$stat_msg_by);

      $msg = "Payment Request Has Been Hold";

    }

    else if (isset($_POST['objreq'])) {

      $fnlstat = mysqli_query($con, "UPDATE `exp_payment_request` SET `is_approve_show`='5' WHERE `id`='$payreqid'");

      $notmsg = "Request no. ". $data->req_no. " of Rs.". $data->total_amount ." ".$action ." By ".$_SESSION['ERP_SESS_FULLNAME'];

        sendWfnotification($con,$notmsg,$payreqid,"Expense Payment Request",$data->req_no,$data->total_amount,$data->created_by,"expense/panel/exp_payapproval.php",$stat_msg_by);

      $msg = "Payment Request Has Been Objected";

    }

    else if (isset($_POST['rjctreq'])) {

      $fnlstat = mysqli_query($con, "UPDATE `exp_payment_request` SET `is_approve_show`='6' WHERE `id`='$payreqid'");

      $notmsg = "Request no. ". $data->req_no. " of Rs.". $data->total_amount ." ".$action ." By ".$_SESSION['ERP_SESS_FULLNAME'];

        sendWfnotification($con,$notmsg,$payreqid,"Expense Payment Request",$data->req_no,$data->total_amount,$data->created_by,"expense/panel/exp_payapproval.php",$stat_msg_by);

      $msg = "Payment Request Has Been Rejected";

    }

     else {

      $msg = "Review Can Not Be Added Twice for The Same Stage Approval";    //   exp_payapproval.php

    }

  }

?>
    <script>
      $(document).ready(function() {
        startclock ();
      })
    </script>

         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                     <h4 class="m-1"><span style="color: brown">View Details :</span></h4>
                  </div>  
                  <?php 
                  $id=$_GET['id'];
                  $query = mysqli_query($con,"SELECT x.*, a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a, `prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`id`='$id'");
                  $fetch = mysqli_fetch_object($query); 
                  ?>
                  <!-- /.row -->
                  <div class="row">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h5 class="fw-bolder border-bottom"><h4 class="m-1"><span style="color: #191970">Payment Basic Info:-</span></h5>
                        <div class="float-right"> 
                           <div class="list_icon text-right mt-1">
                              <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-12 col-md-12">
                        <?php
                           $sqlqwerty=mysqli_query($con,"SELECT x.fullname from `mstr_emp` x, `exp_payment_request` y where x.id=y.req_by and y.id='$id'");

                           $fetchqwerty=mysqli_fetch_object($sqlqwerty);

                           ?>

                        <div class="panel-body">

                           <div class="table-responsive pt-2">

                              <form class="form">

                                 <div class="form-body">

                                    <div class="form-row">

                                       <div class="col-xs-6 col-lg-4">

                                          <div class="form-group">

                                             <label>Request By : </label>

                                             <?php echo $fetchqwerty->fullname; ?>

                                          </div>

                                       </div>

                                       <div class="col-xs-6 col-lg-4">

                                          <div class="form-group">

                                             <label>Request by Employee Code : </label>

                                             <?php if($fetch->req_by_emp_code == 0){ echo "NA"; }else{ echo "$fetch->req_by_emp_code"; } ?>

                                          </div>

                                       </div>

                                    </div>



                                    <div class="form-row">

                                       <div class="col-xs-6 col-lg-4">

                                          <div class="form-group">

                                             <label>Request No :  </label>

                                             <?php echo $fetch->req_no; ?>

                                          </div>

                                       </div>

                                       <div class="col-xs-6 col-lg-4">

                                          <div class="form-group">

                                             <label>Request Time :  </label>

                                             <?php echo $fetch->req_time; ?>

                                          </div>

                                       </div>

                                    </div>

                                    <div class="form-row">

                                       <div class="col-xs-6 col-lg-4">

                                          <div class="form-group">

                                             <label>Request For : </label>

                                             <?php echo $fetch->fullname; ?>

                                          </div>

                                       </div>

                                       <div class="col-xs-6 col-lg-4">

                                          <div class="form-group">

                                             <label>Request For Employee Code : </label>

                                             <?php 

                                                $req_for_emp_code=$fetch->req_for_emp_code; 

                                                if($req_for_emp_code=="0"){

                                                  echo   "NA"; //

                                                }else{

                                                  echo $req_for_emp_code;

                                                }   

                                                ?>

                                          </div>

                                       </div>

                                    </div>

                                    <div class="form-row">

                                       <div class="col-xs-6 col-lg-4">

                                          <div class="form-group">

                                             <label>Debit Credit Balance : </label>

                                             <?php if(isset($_GET['id'])) {  echo "&#x20B9; "."$fetch->dr_cr_balnc"; } ?>                    

                                          </div>

                                       </div>

                                       <div class="col-xs-6 col-lg-4">

                                          <div class="form-group">

                                             <label>Credit Limit : </label>

                                             <?php if(isset($_GET['id'])) { if($fetch->credit_limit!=0){ echo "&#x20B9; "."$fetch->credit_limit";} else{ echo "NA";} } ?>

                                          </div>

                                       </div>

                                    </div>

                                    <div class="form-row">

                                       <div class="col-xs-6 col-lg-4">

                                          <div class="form-group">

                                             <label>Project name : </label>

                                             <?php echo $fetch->pname; ?>

                                          </div>

                                       </div>

                                       <div class="col-xs-6 col-lg-4">

                                          <div class="form-group">

                                             <label>Sub Project Name :  </label>

                                             <?php  

                                                $subprojectid=$fetch->sub_project_id;

                                                if($subprojectid == 0){ ?>

                                             <td> <?php echo "NA"; ?></td>

                                             <?php 

                                                } else { 

                                                  $sqlsubprojnm=mysqli_query($con,"SELECT `spname` FROM `prj_subproject` WHERE `id`= '$subprojectid'");

                                                  $fetchsubprojnm=mysqli_fetch_object($sqlsubprojnm);

                                                ?>

                                             <?php echo $fetchsubprojnm->spname; ?> 

                                             <?php } ?>

                                          </div>

                                       </div>

                                    </div>

                                    <div class="form-row">

                                       <div class="col-xs-6 col-lg-4">

                                          <div class="form-group">

                                             <label>Bill Milestone :  </label>

                                             <?php 

                                                $billmilestoneid=$fetch->bill_milestone;

                                                if($billmilestoneid==0) { 

                                                ?>

                                             <?php echo "NA"; ?>

                                             <?php  

                                                } else {  

                                                  $sqlbill=mysqli_query($con,"SELECT `sub_bms` FROM `prj_sub_bms` WHERE `id`= '$billmilestoneid'");

                                                  $fetchbillmilestone=mysqli_fetch_object($sqlbill); 

                                                ?>

                                             <?php echo $fetchbillmilestone->sub_bms; ?>

                                             <?php } ?> 

                                          </div>

                                       </div>

                                       <div class="col-xs-6 col-lg-4">

                                          <div class="form-group">

                                             <label>Purpose : </label>

                                             <?php if($fetch->purpose==''){ echo "NA"; } else { echo "$fetch->purpose"; } ?>

                                          </div>

                                       </div>

                                    </div>

                                    <div class="form-row">

                                       <div class="col-xs-12 col-lg-12">

                                          <div class="form-group">

                                             <label>Total Amount :  </label>

                                             &#x20B9; <?php echo "$fetch->total_amount"; ?>

                                          </div>

                                       </div>

                                    </div>

                                    <div class="form-row">

                                       <div class="col-xs-12 col-lg-12">

                                          <div class="form-group">

                                             <label>Status :  </label>

                                             <?php 

                                                $stat = $fetch->is_approve_show;

                                                if ($stat == 1) {

                                                  echo "<span style='color: #0f6d69;'>Request Raised</span>";

                                                }

                                                else if ($stat == 2) {

                                                  echo "<span style='color: #305837bf;'>Awaiting Approval</span>";

                                                }

                                                else if ($stat == 3) {

                                                  echo "<span style='color: #10e034f7;'>Approved</span>";

                                                }

                                                else if ($stat == 4) {

                                                  echo "<span style='color: #9da706;'>Hold</span>";

                                                }

                                                else if ($stat == 5) {

                                                  echo "<span style='color: #af750b;'>Object</span>";

                                                }

                                                else if($stat == 6) {

                                                  echo "<span style='color: #ff0000f7;'>Reject</span>";

                                                }

                                                ?> 

                                          </div>

                                       </div>

                                    </div>

                                 </div>

                              </form>

                           </div>





                           <legend>

                              <h5 class="px-2"><b>Expense Info:-</b></h5>

                           </legend>



                           <div class="col-lg-12 col-md-12">

                                <div class="table-responsive">

                                 <table class="table table-bordered">

                                    <thead>

                                       <tr>

                                          <th class="text-center"><label>Description : </label></th>

                                          <th class="text-center"><label>Amount :</label></th>

                                       </tr>

                                       <?php

                                          $payreqid=$id;

                                          $expenditure = mysqli_query($con,"SELECT * from exp_expenditure where payreq_id='$payreqid'");

                                          while($expendituredata = mysqli_fetch_object($expenditure)) {  ?>

                                       <tr>

                                          <td align="center"> <?php echo $expendituredata->description; ?></td>

                                          <td align="center">&#x20B9; <?php echo $expendituredata->amount; ?></td>

                                       </tr>

                                       <?php } ?>

                                    </thead>

                                    <tbody>

                                    </tbody>

                                 </table>

                              </div>

                           </div>



                           <legend>

                              <h5 class="px-2"><b>Approval Status:-</b></h5>

                           </legend>

                           <div class="col-lg-12 col-md-12">

                               <div class="table-responsive">

                              <table class="table table-bordered">

                                 <thead>

                                    <tr>

                                       <th class="text-center"><label>Sl No.</label></th>

                                       <th class="text-center"><label>Approval Stage</label></th>

                                       <th class="text-center"><label>Action</label></th>

                                       <th class="text-center"><label>Action Taken By</label></th>

                                       <th class="text-center"><label>Message/Instruction</label></th>
                                        <th class="text-center"><label>Date</label></th>

                                    </tr>

                                    <?php

                                       $payreqid=$id;

                                       $slno=1;

                                       $expenditure = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `exp_pyrq_aprvl_rcrd` x,`mstr_emp` y WHERE exp_pyrq_id='$payreqid'  and x.`aprvr_id`=y.`id` order by x.`created_on`");

                                       $cont=mysqli_num_rows($expenditure);

                                       if($cont>0){

                                       while($expendituredata = mysqli_fetch_object($expenditure)) { 

                                       ?>

                                    <tr>

                                       <td> <?php echo $slno; ?></td>

                                       <td> <?php echo $expendituredata->aprvl_stg; ?></td>

                                       <td> <?php echo $expendituredata->action; ?></td>

                                       <td> <?php echo $expendituredata->fullname; ?></td>

                                       <td><?php echo $expendituredata->aprvl_msg; ?></td>
                                       
                                       <td> <?php echo $expendituredata->created_on; ?></td>
                                    </tr>

                                    <?php  $slno++; } }else{ ?>

                                    <tr>

                                       <td colspan="5">

                                          <center>No Records Found ...</center>

                                       </td>

                                       <?php } ?>

                                    </tr>

                                 </thead>

                                 <tbody>

                                 </tbody>

                              </table>

                           </div>

                           </div>

                          

                           <div>

                              <?php

                                 $enteredid=$_SESSION['ERP_SESS_ID'];

                                 $id=$_GET['id'];

                                 $sql=mysqli_query($con,"SELECT * FROM exp_payment_request  WHERE id='$id' ORDER BY id DESC LIMIT 1");

                                 if(mysqli_num_rows($sql)>0){

                                 $data=mysqli_fetch_object($sql);

                                 $is_approve=$data->is_approve_show;

                                 if(($enteredid==74 && $is_approve=='0')){ 

                                 ?>

                              <form name="form" method="POST" class="forms-sample">

                                 <fieldset>

                                    <legend>

                                       <h5><b>Expense Payment Request Status:</b></h5>

                                    </legend>

                                    <div class="col-lg-4">

                                       <div class="form-group">

                                          <label for="ltr_ctg_nm"> Update Status :</label>

                                          <select class="form-control" name="apsts" id="apsts">

                                             <option value="approve">Approve</option>

                                             <option value="hold">Hold</option>

                                             <option value="cancel">Cancel</option>

                                          </select>

                                       </div>

                                    </div>

                                    <div class="col-lg-4">

                                       <div class="form-group">

                                          <label for="ltr_ctg_nm"> Add Message :</label>

                                          <textarea name="msg" id="msg" class="form-control"  rows="1" cols="40"  placeholder="description of expenses" style="resize:none" required></textarea>

                                       </div>

                                    </div>

                                    <div class="col-lg-4">

                                       <div class="form-group">

                                          <input type="submit" name="approve" id="submit" value="APPR0VE" class="btn btn-success" style="margin-top:20px">

                                       </div>

                                    </div>

                                 </fieldset>

                              </form>

                              <?php  }  

                                 } ?>

                           </div>

                           <!-- Withdraw Review Section -->

                           <?php 

                              if (!isset($msg)) {

                              if(isset($_GET['id']) && isset($_GET['reqid'])) { ?>

                           <legend>

                              <h5 style="font-weight: bolder; color: #bf5306;">Review Section</h5>

                           </legend>

                           <form name="form" method="post" class="forms-sample">

                              <fieldset>

                                 <div class="row">

                                    <div class="col-lg-12">

                                       <div class="form-group">

                                          <label for="reqaprvlmsg">Any Message/Instruction</label>

                                          <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off" required></textarea>

                                          <input type="hidden" name="stg_count_progrs" id="stg_count_progrs" value="<?php echo $fetch->nxt_aprvl_stage; ?>" readonly>

                                          <input type="hidden" name="ttl_stg" id="ttl_stg" value="<?php echo $fetch->ttl_stg; ?>" readonly>

                                       </div>

                                    </div>

                                    <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">

                                       <div style="float: right;">

                                          <input type="submit" name="aprvreq" id="aprvreq" value="Approve" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Approve This Payment Request?');">

                                          <input type="submit" name="holdreq" id="holdreq" value="Hold" class="btn btn-primary mr-2" onclick="return confirm('Are You Sure You Want To Hold This Payment Request?');">

                                          <input type="submit" name="objreq" id="objreq" value="Object" class="btn btn-warning mr-2" onclick="return confirm('Are You Sure You Want To Object This Payment Request?');">

                                          <input type="submit" name="rjctreq" id="rjctreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">

                                       </div>

                                    </div>

                                 </div>

                              </fieldset>

                           </form>

                           <?php } }  ?>

                           <!-- End of Withdraw Review Section -->

                           <!-- End of Withdraw Details -->

                        </div>

                        <!-- /.table-responsive -->

                     </div>

                     <!-- /.panel-body -->

               </div>
            </section>
         </div>
      <?php require_once('../../new_footer.php'); ?>

      


