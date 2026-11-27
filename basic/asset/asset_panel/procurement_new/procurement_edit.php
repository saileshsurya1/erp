<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../workflownotif.php');
   include_once('../../../approvalmatrixfunction.php');
   require_once '../../../new_header.php';
   ?>

 <?php 
if(isset($_POST['update'])) { // Update querya
 //echo "<pre>"; print_r($_POST);exit;
  $id            = $_GET['id']; 
  $pname         = $_POST['pname'];
  $subprjct         = $_POST['subproject'];
  $organization  = $_POST['organization'];
  $godown        = $_POST['godown'];
  $purpose       = mysqli_real_escape_string($con,$_POST['purpose']);

  $stage_no = 0;
  $status = 0;

  $sql2=mysqli_query($con,"UPDATE `aset_pr` SET `project`='$pname',`sub_prj`='$subprjct',`organization_id`='$organization',`godown`='$godown',`purpose`='$purpose',`status`='0',`stage_no`='0' WHERE id='$id'");

  $amount=$_POST['amount'];
  $o = count($amount);
  for($i=0; $i < $o; $i++){
  $itemmsg       = mysqli_real_escape_string($con,$_POST['itemmsg']);
  $amount   =$_POST['amount'][$i];
  $total_lpp_amount=$_POST['total_lpp_amount'][$i];
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];

  $sql3=mysqli_query($con,"UPDATE `aset_pr_req_to` SET `amount`='$amount',`total_lpp_amount`='$total_lpp_amount',`ip_addrs`='$ip_addrs',`message`='$itemmsg' WHERE pr_id='$id'");
}

$sql = mysqli_query($con, "DELETE FROM aset_pr_to WHERE last_id='$id'");
$taskto=$_POST['taskto'];
$N = count($taskto);
for($i=0; $i < $N; $i++){
    $taskto        = $_POST['taskto'][$i];
    $Dept          = $_POST['Dept'][$i];
    $sql = mysqli_query($con, "INSERT INTO aset_pr_to(`last_id`, `req_for`, `dept`) VALUES('$id', '$taskto', '$Dept')");
}

$sql1=mysqli_query($con,"DELETE FROM aset_pr_detail WHERE last_id='$id'");
$ass_name=$_POST['ass_name'];
$m=count($ass_name);
for($i=0;$i<$m;$i++){
    $ass_name      = $_POST['ass_name'][$i];
  $uom           = $_POST['uom'][$i];
  $qty           = $_POST['qty'][$i];
  $rate          = $_POST['rate'][$i];
  $lpp_amount    = $_POST['lpp_amount'][$i];
  $total_amount  = $_POST['total_amount'][$i];
  $total_lpp_amount = $_POST['total_lpp_amount'][$i];
  $itemdesc      = mysqli_real_escape_string($con,$_POST['itemdesc'][$i]);
  $sql1=mysqli_query($con,"INSERT INTO `aset_pr_detail`(`last_id`, `aset_name`, `uom`, `qty`, `rate`, `lpp_amount`, `total_amount`, `total_lpp_amount`, `description`) VALUES('$id','$ass_name','$uom','$qty','$rate','$lpp_amount','$total_amount','$total_lpp_amount','$itemdesc')");
}
// $taskto=$_POST['taskto'];
// $N = count($taskto);
// for($i=0; $i < $N; $i++){

//     $sql = mysqli_query($con, "UPDATE aset_pr a, aset_pr_to b, aset_pr_detail c,aset_pr_req_to d
//     SET a.project = '$pname', a.organization_id='$organization',a.godown='$godown',a.purpose='$purpose',a.stage_no='0',a.status='0',
//     b.req_for = '$taskto[$i]',b.dept='$Dept[$i]',
//     c.aset_name = '$ass_name[$i]',c.uom='$uom[$i]',c.qty='$qty[$i]',c.rate='$rate[$i]',c.lpp_amount='$lpp_amount[$i]',c.total_amount='$total_amount[$i]',c.total_lpp_amount='$total_lpp_amount[$i]',c.description='$itemdesc[$i]',
//     d.message = '$itemmsg',d.amount = '$total_amount[$i]',d.total_lpp_amount = '$total_lpp_amount[$i]'
//     WHERE a.id=b.last_id AND a.id=c.last_id AND a.id=d.pr_id AND a.id=$id AND b.last_id=$id AND c.last_id=$id AND d.pr_id=$id");

    if ($sql2) {
    $created_on = date('Y-m-d H:i:s');
    $page_url = "asset/asset_panel/procurement_new/procurement_list.php";
    $menuid = getMenuById($con,$page_url);
    $sessionid      = $_SESSION['ERP_SESS_ID'];
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

     $stage_no = 0;
     $status = 0;
     $sessionid      = $_SESSION['ERP_SESS_ID'];
     $deptid = getdeptid($con,$sessionid);
     $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
      //$sqlqry = mysqli_query($con, $sql);  
      $last_id = mysqli_insert_id($con);
      
      $qu = "SELECT id FROM aset_pr ORDER BY id DESC LIMIT 1";
      $qu_con = mysqli_query($con, $qu);
      $fetch_ser = mysqli_fetch_object($qu_con);
      $ser_id = $fetch_ser->id + 1;
      $string = "ASTPR00";
      $auto_ser = $string . $ser_id;

     $pr_req_amt_qry = mysqli_query($con,"SELECT * FROM `aset_pr_req_to` WHERE  `pr_id`='$last_id'");
       $pr_req_amt = mysqli_fetch_object($pr_req_amt_qry);
    
     $notificationmsg = "In Procurement Request with request no. ".$auto_ser." AFTER RECHECKED by ".$_SESSION['ERP_SESS_FULLNAME']." is pending for approval in your side";
     
     //sendWfnotification($con, $notificationmsg, $last_id, "Procurement Request", '', '',$reciever,"asset/asset_panel/procurement_appr.php?id=".$last_id."&menuid=".$menuid."", $sessionid);

    //$abc= sendWfnotification($con,$notificationmsg,$last_id,"Asset",'','',$employeeid,"asset/asset_panel/asset_listing.php",'');
     saveNotice($con, $id,"Procurement Request", '', "asset/asset_panel/procurement_new/procurement_list.php?id=" . $id . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $sessionid, $created_on);
     
     //=========Work Flow Notification============
     
      echo "<script>alert('Procurement request created successfully.');window.location.replace('procurement_list.php');</script>";
    }
}

?>  
<?php
if(isset($_GET['id'])) {
$id = $_GET['id'];
$edit_data = mysqli_query($con,"SELECT x.*,y.id,y.last_id,y.dept,y.req_for,z.last_id,z.aset_name,z.uom,z.qty,z.rate,z.lpp_amount,z.description,a.message,a.pr_id,a.amount,a.total_lpp_amount 
    FROM aset_pr x 
    LEFT JOIN aset_pr_to y ON x.id=y.last_id 
    LEFT JOIN aset_pr_detail z ON x.id=z.last_id 
    LEFT JOIN aset_pr_req_to a ON x.id=a.pr_id 
    WHERE x.id=$id ORDER BY x.id DESC");

$edit_value = mysqli_fetch_object($edit_data);
//echo"<pre>";print_r($edit_value);
}
?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<!-- // Used For Auto Typing Search-->
<style type="text/css">
   .iti {
   position: relative;
   display: block;
   }
</style>
<?php 
  $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
  $efq=mysqli_query($con,$eq);
  $bq = "SELECT * FROM `hr_department` WHERE `status`='1' ORDER BY `id` ";
  $bfq = mysqli_query($con,$bq); 
  ?>
    <script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 5; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap"); //Fields wrapper
        var add_button = $(".add_field_button"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append(
                    '<div id="append" class="row"><div><div class="col-lg-3"><div class="form-group"><select name="taskto[]" id="taskto' +
                    x +
                    '" class="form-control" required><option value="">Type to Select Name</option><?php while ($egq = mysqli_fetch_object($efq))  { echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';} ?></select></div></div> <div class="col-lg-3"><div class="form-group"><select name="Dept[]" id="Dept' +
                    x +
                    '" class="form-control" Required><option selected value="">--Select Project--</option><?php while ($edq = mysqli_fetch_object($bfq))  { echo '<option value="'. $edq->id . '">' . $edq->dept_name .'</option>';} ?></select></div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'
                ); //add input box
            }
            $('#taskto' + x).selectize({
                sortField: 'text'
            });
            $('#Dept' + x).selectize({
                sortField: 'text'
            });
        });

        $(wrapper).on("click", ".remove_field", function(e) { //user click on remove text
            e.preventDefault();
            $(this).parent('#append').remove();
            x--;
        })
    });
    </script>

    <?php
  $eqd = "SELECT * FROM `aset_item_creation` WHERE `status`='1' order by `name` ASC";
  $sql=mysqli_query($con,$eqd);?>
    <script type="text/javascript">
    $(document).ready(function() {
        var max_fields1 = 20; //Maximum input boxes allowed
        var wrapper1 = $(".append_feild"); //Fields wrapper
        var add_button1 = $(".add_append_button"); //Add button ID

        var x = 1; //initlal text box count
        $(add_button1).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields1) { //max input box allowed
                x++; //text box increment
                var item = x;
                $(wrapper1).append('<tr id="append" data-id="'+ x +'"><td>' + x +
                    '</td><td><div class="form-group">  <!-- ID For Who given the Task to TaskToMatchId --><select name="ass_name[]" id="ass_name' +
                    x + '" class="form-control ass_name" onchange="getuom(' + x +
                    ');" Required><option value="">Type to Select Name</option><?php while ($sql2 = mysqli_fetch_object($sql))  { echo '<option value="'. $sql2->id . '">' . $sql2->name .'</option>';} ?></select></div></td> <td> <div class="form-group"><input type="text" name="uom[]" id="uom' +
                    x +
                    '" class="form-control uom" Required readonly> </div></td> <td> <div class="form-group"><input type="text" name="qty[]" id="qty" onkeyup="return getTotal()" class="form-control" Required > </div></td><td> <div class="form-group"><input type="text" name="rate[]" id="rate" onkeyup="return getTotal()"  class="form-control" Required > </div></td><td> <div class="form-group"><input type="text" name="lpp_amount[]" id="lpp_amount' +
                    x +
                    '" class="form-control lpp_amount" readonly value="" Required> </div></td><td> <div class="form-group"><input type="text" name="total_amount[]" id="total_amount" class="form-control" placeholder="Enter Total Amount" readonly onkeyup="getTotal()" value="0"> </div></td><td> <div class="form-group"><input type="text" name="total_lpp_amount[]" id="total_lpp_amount" class="form-control" placeholder="Enter Total LLP Amount" readonly onkeyup="getTotal()" value="0"> </div></td><td><div class="form-group"><textarea name="itemdesc[]" id="itemdesc" class="form-control" rows="1" Required></textarea></div></td> <td><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td></tr>'
                ); //add input box
            }
            $('#ass_name' + x).selectize({
                sortField: 'text'
            });
        });

        $(wrapper1).on("click", ".remove_field", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })
    });
    </script>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <h4 class="alert-success p-3 fw-bolder text-center">Update Procurement Request
             <span class="float-right list_icon mt-1">
                 <a href="procurement_apprvl.php" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
              </span>
          </h4>
       </div>
      </div>
      <?php
         // if(isset($_GET['id'])) {
         //   $id = $_GET['id'];
         //   $idquery = mysqli_query($con,"SELECT * FROM `aset_pr` WHERE  id = '$id'");
         //   $id_fetch = mysqli_fetch_object($idquery);
           ?>
      <input type="hidden" name="cat_name" id="cat_name" value="<?php echo $category;?>">
      <input type="hidden" name="subcat_name" id="subcat_name" value="<?php echo $subcategory;?>">
      <?php //} ?>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-body p-1">
                  <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                    <input type="hidden" name="req_by" id="req_by" class="form-control" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>" readonly>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="req">Requested By</label>
                            <input type="text" name="req" id="req" class="form-control" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
                           <div class="col-lg-10">
                              <h6 class="orgdiv " id="orgstr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="req_by">Project</label>
                            <select name="pname" id="pname" class="form-control-select_project select2">
                                <option selected value="">--Select Project--</option>
                                <?php
                                    $get_arr_cal = mysqli_query($con, "SELECT id,pname,status FROM `prj_project` WHERE `status`='1' ORDER BY `id` DESC");
                                    while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                        <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->project == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->pname; ?></option>

                                    <?php } ?>
                            </select>
                           <!-- ID For Who given the Task -->
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="req_by">Sub Project</label>
                            <select name="subproject" id="subproject" class="form-control-select_project select2">
                                <option selected value="">--Select Sub Project--</option>
                                <?php
                                    $get_arr_cal = mysqli_query($con, "SELECT id,spname,status FROM `prj_subproject` WHERE `status`='1' ORDER BY `id` DESC");
                                    while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                        <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->sub_prj == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->spname; ?></option>

                                    <?php } ?>
                            </select>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="organization">Organization</label>
                            <select name="organization" id="organization" class="form-control-select_project select2">
                                <option selected value="">--Select Organization--</option>
                                <?php
                                    $get_arr_cal = mysqli_query($con, "SELECT id,organisation,status FROM `prj_organisation` WHERE `status`='1'");
                                    while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                        <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->organization_id == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->organisation; ?></option>
                                    <?php } ?>
                            </select>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="godown">Location</label>
                           <input type="text" name="godown" id="godown" class="form-control" autocomplete="off" value="<?php echo $edit_value->godown; ?>">
                           <!-- ID For Who given the Task -->
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="purpose">Purpose</label>
                           <input type="text" name="purpose" id="purpose" class="form-control" autocomplete="off" value="<?php echo $edit_value->purpose; ?>"> 
                        </div>
                     </div>
                 </div>
                     <div class="input_fields_wrap">
                        <div class="row">
                          <input type="hidden" class="form-control" name="taskbyname" id="taskbyname" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
                          <input type="hidden" name="taskby" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>">
                          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                  <label for="taskto">Required For</label>
                                  <input type="hidden" name="matchid" id="matchid"
                                      value="<?php echo rand(10,99).time().rand(100,999); ?>">
                              </div>
                          </div>
                          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="Dept">Dept</label>
                            </div>
                          </div>
                          <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <button class="btn btn-primary btn-xs add_field_button">+</button>
                            </div>
                          </div>
                        </div>


                    <?php
                      $query1 = mysqli_query($con,"SELECT x.*,y.fullname,y.designation,z.dept_name FROM aset_pr_to x, mstr_emp y, hr_department z WHERE x.last_id = '$id' AND  x.req_for = y.id AND x.dept = z.id");
                      while ($ftch_req = mysqli_fetch_object($query1)) {
                    ?>
                        <div class="row">
                          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                  <select name="taskto[]" id="taskto" class="form-control-select_req select2" required>
                                      <option value=''>Type to Select Name</option>
                                      <?php
                                    $get_arr_cal = mysqli_query($con, "SELECT id,fullname,status FROM `mstr_emp` WHERE `status`='1' AND `id`!='0' order by `fullname` ASC");
                                    while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                        <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($ftch_req->req_for == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->fullname; ?></option>
                                    <?php } ?>

                                  </select>
                              </div>
                          </div>
                          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <select name="Dept[]" id="Dept" class="form-control-select_dept select2" required>
                                <option selected value="">--Select Dept--</option>
                                <?php
                                    $get_arr_cal = mysqli_query($con, "SELECT id,dept_name,status FROM `hr_department` WHERE `status`='1' ORDER BY `id`");
                                    while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                        <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($ftch_req->dept == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->dept_name; ?></option>
                                    <?php } ?>
                              </select>
                            </div>
                          </div>
                          <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                          </div>
                        <?php } ?>


                      </div>
            <!-- <div class="row"> -->
                      <div class="table-responsive" style="overflow: unset;">
                        <table class="table table-striped append_feild" id="quantity">
                          <thead>
                            <tr>
                              <th>Slno</th>
                              <th> Name</th>
                              <th>UOM</th>
                              <th>QTY</th>
                              <th>Rate</th>
                              <th>LPP amount</th>
                              <th>Total amount</th>
                              <th>Total LPP Amount</th>
                              <th>Specification</th>
                              <th><button class="btn btn-primary btn-xs add_append_button">+</button></th>
                            </tr>
                          </thead>
                    <?php
                      $query1 = mysqli_query($con,"SELECT x.*,y.name,z.pr_id,z.amount FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id WHERE z.pr_id = '$id' GROUP BY x.id");
                      $i=1;
                      while ($ftch_req = mysqli_fetch_object($query1)) {
                       // echo "<pre>";print_r($ftch_req);exit;
                    ?>
                          <tbody>
                            <tr id="append">
                              <td><?php echo $i++;?></td>
                              <td>
                                <div class="form-group">
                                    <select name="ass_name[]" id="ass_name1"
                                        class="form-control-select_name ass_name select2">
                                        <option value=''>Select</option>
                                   <?php
                                    $get_arr_cal = mysqli_query($con, "SELECT id,name FROM `aset_item_creation` ORDER BY `name` ASC");
                                    while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                        <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($ftch_req->aset_name == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->name; ?></option>
                                    <?php } ?>
                                    </select>
                                </div>
                              </td>
                              <td>
                                <div class="form-group">
                                  <input type="text" name="uom[]" id="uom1" class="form-control uom" autocomplete="off" value="<?php echo $ftch_req->uom; ?>" readonly>
                                </div>
                              </td>
                              <td>
                                  <div class="form-group">
                                    <input type="text" name="qty[]" id="qty" class="form-control" onkeyup="return getTotal()" autocomplete="off" required value="<?php echo $ftch_req->qty; ?>">
                                  </div>
                              </td>
                              <td>
                                  <div class="form-group">

                                    <input type="text" class="form-control " name="rate[]" id="rate" onkeyup="return getTotal()" value="<?php 
                                    // $que = mysqli_query($con,"SELECT x.* FROM aset_pr_req_to x ORDER BY x.pr_id DESC LIMIT 1");
                                    // $qrt = mysqli_fetch_object($que);
                                    echo $ftch_req->rate; ?>">
                                  </div>
                              </td>
                              <td>
                                  <div class="form-group">
                                    <input type="text" class="form-control lpp_amount" name="lpp_amount[]" id="lpp_amount1" readonly autocomplete="off" value="<?php echo $ftch_req->lpp_amount; ?>">
                                  </div>
                              </td>
                              <td>
                                  <div class="form-group">
                                    <input type="text" name="total_amount[]" id="total_amount" class="form-control"  placeholder="Enter Total Amount" readonly onkeyup="getTotal()" value="<?php echo $ftch_req->total_amount; ?>">
                                  </div>
                              </td>
                              <td>
                                  <div class="form-group">
                                    <input type="text" name="total_lpp_amount[]" id="total_lpp_amount" class="form-control"  placeholder="Enter Total LLP Amount" readonly onkeyup="getTotal()" value="<?php echo $ftch_req->total_lpp_amount; ?>">
                                  </div>
                              </td>
                              <td>
                                  <div class="form-group">
                                    <textarea name="itemdesc[]" id="itemdesc" class="form-control"rows="1"><?php echo $ftch_req->description; ?></textarea>
                                  </div>
                                  
                              </td>
                              <td><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td>
                            </tr>
                          </tbody>
                      <?php }?>
                        </table>
                      </div>
                    
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <label for="rate">Total Amount</label>
                          <input type="number" step="0.01" class="form-control" name="amount[]" readonly id="amount" value="<?php 
                             $qry = mysqli_query($con,"SELECT amount FROM aset_pr_req_to WHERE pr_id=$id ORDER BY id DESC LIMIT 1");
                             $amnt_qry = mysqli_fetch_object($qry);
                          echo $amnt_qry->amount;?>">
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <label for="rate">Total LLP Amount</label>
                          <input type="number" step="0.01" class="form-control" name="totallpp_amount[]" readonly id="totallpp_amount" value="<?php echo $edit_value->total_lpp_amount;?>">
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <label for="rate" class="hide">Total Rate</label>
                          <input type="hidden" class="form-control" name="tot_rate" id="tot_rate" value="">
                          <input type="hidden" class="form-control" name="tot_lpp_rate" id="tot_lpp_rate" value="">
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                      <!-- <div class="buttons-group text-right mt-3">
                          &nbsp;
                      </div> -->
                  </div>
                      <!-- <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                      <label for="forto">Request To</label>
                      <select name="forto" id="forto" class="form-control-select select2">
                        <option selected value="">-- Select --</option> -->
                        <?php
                          // $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' AND `id` != '0' order by `fullname` ASC";
                          // $efq=mysqli_query($con,$eq); 
                          // while ($egq = mysqli_fetch_object($efq)) { 
                          //   echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                          // }
                        ?>
                      <!-- </select>
                    </div> -->

                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="itemmsg">Message :</label>
                              <textarea name="itemmsg" id="itemmsg" class="form-control" rows="2"><?php echo $edit_value->message; ?></textarea>
                           </div>
                           <div class="col-lg-10">
                              <h6 class="msgdiv " id="msgstr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                        </div>
                    <div class="col-lg-12">
                    <input type="submit" value="Update" name="update" id="update" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script type="text/javascript">
$(document).ready(function() {
    // $("#organization").html('<input type="text" class="form-control" readonly="readonly">');
    // $("#reset").on("click", function() {
    //     window.location.href = "procurement_form.php";
    // });

    $("#tasksbmt").click(function() {
        var asset_no = $("#ass_no").val();
        if (asset_no == '') {
            $('#ass_no').css("border", "2px solid #ec1313");
            alert("Please provide the asset no.");
            $('#ass_no').focus();
            return false;
        }
    });

    $(".ass_name").change(function() {
        var str = 1;
        getuom(str);
    });
//Form Validation
    $("#update").click(function() {
        //var org = $('select[name="organization"]').val();
        var req_by = $("#req").val();
        var project = $("#pname").val();
        var subproject = $("#subproject").val();
        var godown = $("#godown").val();
        var purpose = $("#purpose").val();
        var taskto = $("#taskto").val();
        var dept = $("#Dept").val();
        var name = $("#ass_name1").val();
        var uom = $("#uom1").val();
        var qty = $("#qty").val();
        var itemdesc = $("#itemdesc").val();
        var message = $("#message").val();
        var req_to = $("#forto").val();

        if (project != '' && subproject != '' && godown != '' && purpose != '' && taskto != '' && dept != '' && name !=
            '' && uom != '' && qty != '' && itemdesc != '' && message != '' && req_to != '') {
            $('#update').css('display', 'none');
        } else {
            if (project == '') {
                $('.form-control-select_project').css("border", "2px solid #D3D3D3");
                alert("Please mention project for which asset is required");
                $('.form-control-select_project').focus();
                return false;
            }
            if (subproject == '') {
                $('#subproject').css("border", "2px solid #ec1313");
                $('#pname').css("border", "1px solid #D3D3D3");
                $('.form-control-select_project').css("border", "2px solid #D3D3D3");
                alert("Please mention subproject for which asset is required");
                $('.form-control-select_project').focus();
                return false;
            }
            // if (org == '') {
            //   $('.prjctorg').css("border", "2px solid #ec1313");
            //   alert("Please mention Organization");
            //   $('.prjctorg').focus();
            //   return false;
            // }
            if (godown == '') {
                $('#godown').css("border", "2px solid #ec1313");
                $('#pname').css("border", "1px solid #D3D3D3");
                $('.form-control-select_project').css("border", "1px solid #D3D3D3");
                alert("Please mention godown");
                $('#godown').focus();
                return false;
            }
            if (purpose == '') {
                $('#purpose').css("border", "2px solid #ec1313");
                $('#pname, #godown').css("border", "1px solid #D3D3D3");
                $('.form-control-select_project').css("border", "1px solid #D3D3D3");
                alert("Please mention your purpose");
                $('#purpose').focus();
                return false;
            }
            if (taskto == '') {
                $('#pname, #godown, #purpose').css("border", "1px solid #D3D3D3");
                $('.form-control-select_project').css("border", "1px solid #D3D3D3");
                $('.form-control-select_req').css("border", "2px solid #ec1313");
                alert("Provide name of person whom the request is sent ");
                $('.form-control-select_req').focus();
                return false;
            }
            if (dept == '') {
                $('#pname, #godown, #purpose').css("border", "1px solid #D3D3D3");
                $('.form-control-select_req').css("border", "1px solid #D3D3D3");
                $('.form-control-select_project').css("border", "1px solid #D3D3D3");
                $('.form-control-select_dept').css("border", "2px solid #ec1313");
                alert("Provide dept of person whom the request is sent ");
                $('.form-control-select_dept').focus();
                return false;
            }
            if (name == '') {
                $('#pname, #godown, #purpose').css("border", "1px solid #D3D3D3");
                $('.form-control-select_dept').css("border", "1px solid #D3D3D3");
                $('.form-control-select_project').css("border", "1px solid #D3D3D3");
                $('.ass_name').css("border", "2px solid #ec1313");
                alert("Provide name of asset  ");
                $('.ass_name').focus();
                return false;
            }
            if (uom == '') {
                $('. uom').css("border", "2px solid #ec1313");
                $('#pname, #godown, #purpose').css("border", "1px solid #D3D3D3");
                $('.form-control-select_project').css("border", "1px solid #D3D3D3");
                $('.form-control-select_req').css("border", "1px solid #D3D3D3");
                $('.form-control-select_dept').css("border", "1px solid #D3D3D3");
                $('.form-control-select_name').css("border", "1px solid #D3D3D3");

                alert("Please provide uom no for asset required");
                $('. uom').focus();
                return false;
            }
            if (qty == '') {
                $('#qty').css("border", "2px solid #ec1313");
                $('#pname,#godown, #purpose,#uom').css("border", "1px solid #D3D3D3");
                $('.form-control-select_project').css("border", "1px solid #D3D3D3");
                $('.form-control-select_req').css("border", "1px solid #D3D3D3");
                $('.form-control-select_dept').css("border", "1px solid #D3D3D3");
                $('.form-control-select_name').css("border", "1px solid #D3D3D3");
                alert("Please mention Qty of asset required");
                $('#qty').focus();
                return false;
            }
            if (itemdesc == '') {
                $('#itemdesc').css("border", "2px solid #ec1313");
                $('#pname, #godown, #purpose,#uom,#qty').css("border", "1px solid #D3D3D3");
                $('.form-control-select_project').css("border", "1px solid #D3D3D3");
                $('.form-control-select_req').css("border", "1px solid #D3D3D3");
                $('.form-control-select_dept').css("border", "1px solid #D3D3D3");
                $('.form-control-select_name').css("border", "1px solid #D3D3D3");
                alert("Please mention specification of asset");
                $('#itemdesc').focus();
                return false;
            }
            if (message == '') {
                $('#itemmsg').css("border", "2px solid #ec1313");
                $('#pname, #godown, #purpose').css("border", "1px solid #D3D3D3");
                $('.form-control-select_project').css("border", "1px solid #D3D3D3");

                $('.form-control-select_req').css("border", "1px solid #D3D3D3");
                $('.form-control-select_dept').css("border", "1px solid #D3D3D3");
                $('.form-control-select_name').css("border", "1px solid #D3D3D3");
                alert("Please mention message for your apply");
                $('#itemmsg').focus();
                return false;
            }
            if (req_to == '') {
                $('#pname, #godown, #purpose,#message,#qty,#itemdesc').css("border",
                    "1px solid #D3D3D3");
                $('.form-control-select_project').css("border", "1px solid #D3D3D3");

                $('.form-control-select_req').css("border", "1px solid #D3D3D3");
                $('.form-control-select_dept').css("border", "1px solid #D3D3D3");
                $('.form-control-select_name').css("border", "1px solid #D3D3D3");
                $('.form-control-select').css("border", "2px solid #ec1313");
                alert("Provide name of person whom the request is sent ");
                $('.form-control-select').focus();
                return false;
            }
        }
    });
});

function getTotal() {
    var obj = document.getElementsByTagName("*");
    var sumVal = 0;
    var tot_rate = 0;
    var tot_lpp_rate = 0;
    var lpp_amount = 0;
    var inputs = document.getElementsByName('total_amount[]');
    var inputslpp = document.getElementsByName('lpp_amount[]');
    var inputstlpp = document.getElementsByName('total_lpp_amount[]');
    //var lppid = this.data
    for (var i = 0; i < obj.length; i++) {
        if (obj[i].name == "qty[]") {
            var qty = obj[i].value;
        }
        if (obj[i].name == "rate[]") {
            var rate = obj[i].value;
        }
        if (obj[i].name == "lpp_amount[]") {
            var lpp_amount = obj[i].value;
        }
        
        if (obj[i].name == "total_amount[]") {
            if (qty > 0 && rate > 0) {
                obj[i].value = ((qty * rate)).toFixed(2);
            } else {
                obj[i].value = 0;
            }
        }
        if (obj[i].name == "total_lpp_amount[]") {
            if (qty > 0 && lpp_amount > 0) {
                obj[i].value = ((qty * lpp_amount)).toFixed(2);
            } else {
                obj[i].value = 0;
            }
        }
      }
      for (var j = 0; j < inputs.length; j++) {
          var ip = inputs[j];
          tot_rate += parseFloat(ip.value);
      }
      $('#amount').val(tot_rate);

      for (var l = 0; l < inputstlpp.length; l++) {
          var lpp = inputstlpp[l];
          tot_lpp_rate += parseFloat(lpp.value);
      }
      $('#totallpp_amount').val(tot_lpp_rate);
  }

function getuom(str) {
    var asset_name = $('#ass_name' + str).val();
    if (asset_name != '') {
        $.ajax({
            url: "pr_uom_fetch.php",
            data: {
                s_id: asset_name
            },
            type: 'POST',
            success: function(data) {
                //console.log(data);
                var sd = $.trim(data);
                $('#uom' + str).val(sd);

            }
        });

        $.ajax({
            url: "get_lpp_rr.php",
            data: {
              mtrl_id_lpp: asset_name
            },
            type: 'POST',
            success: function(data) {
                var sd = $.trim(data);
                if(sd != '') {
                  $('#lpp_amount' + str).val(sd);
                } else {
                  $('#lpp_amount' + str).val('0');
                }
            }
        });
    }
}

// $("#pname").on('change', function() {
//     var prjName = $("#pname").val();
//     $.ajax({
//         url: "function.php",
//         data: {
//             prjName: prjName
//         },
//         type: 'POST',
//         success: function(response) {
//             console.log(response);
//             $('#organization').html(response);
//             var data = JSON.parse(response);
//             if (data.status == "0") {
//                 $("#organization").html(data.data);
//                 //$("#organization").removeAttr("readonly");
//             } else {
//                 $("#organization").html(data.data);
//             }
//             //console.log(data);
//         }
//     });
// });
</script>