<?php 
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../workflownotif.php');
   include_once('../../approvalmatrixfunction.php');
   require_once '../../new_header.php';
   ?>

<?php
   if(isset($_POST['tsksbmt'])) { // Add query{
       //echo "<pre>";print_r($_POST);exit;
     $qu = "SELECT id FROM aset_pr ORDER BY id DESC LIMIT 1";
     $qu_con = mysqli_query($con, $qu);
     $fetch_ser = mysqli_fetch_object($qu_con);
     $ser_id = $fetch_ser->id + 1;
     $string = "ASTPR00";
     $auto_ser = $string . $ser_id;
     $created_by   = $_SESSION['ERP_SESS_ID'];
     $req_by =$_POST['req_by'];
     $project =$_POST['pname'];
     $subproj =$_POST['subproject'];
     if($subproj != '') {
         $subproject = $_POST['subproject'];
     } else {
         $subproject = '0';
     }
     $org_id = $_POST['organization'];
     $godown = $_POST['godown'];
     $purpose = $_POST['purpose'];
     $created_on = date("Y-m-d H:i:s");
     //$check = mysqli_query($con, "SELECT * FROM aset_pr WHERE req_by = '$req_by' AND ")
     $sql=  "INSERT INTO `aset_pr`(`req_by`, `aset_pr_no`, `project`,`sub_project`, `organization_id`, `godown`, `purpose`, `created_on`, `OLDstatus`, `status`, `stage_no`, `created_by`) VALUES ('$req_by ','$auto_ser', '$project','$subproject', '$org_id', '$godown', '$purpose', '$created_on', '0','0','0','$created_by')";
   
     $sql2 = mysqli_query($con, $sql);
     $last_insert = mysqli_insert_id($con);
     $total = count($_POST['taskto']);
     for($i = 0; $i < $total; $i++) {
       $add_item = $_POST['taskto'][$i];
       $add_item_dept =  $_POST['Dept'][$i];
       if(isset($_POST['taskto'][$i]) ) {
         if(($_POST['taskto'][$i] )!="" && ($_POST['Dept'][$i])!="") {
           $sql3=  "INSERT INTO aset_pr_to (`last_id`, `req_for`, `dept`, `status`) VALUES ('$last_insert','$add_item', '$add_item_dept', '1')";
           $sql4 = mysqli_query($con, $sql3);
         }
       }
     }
     $pr_to = mysqli_insert_id($con);
     $total_asset_name = count($_POST['ass_name']);
     for($i = 0; $i < $total_asset_name; $i++) {
       $add_aset_item = $_POST['ass_name'][$i];
       $add_item_uom =  $_POST['uom'][$i];
       $add_item_qty =  $_POST['qty'][$i];
       $add_item_rate =  $_POST['rate'][$i];
       $add_item_lpp_rate =  $_POST['lpp_amount'][$i];
       $add_item_desc =  $_POST['itemdesc'][$i];
       if(isset($_POST['ass_name'][$i]) ) {
         if(($_POST['ass_name'][$i] )!="" && ($_POST['uom'][$i])!="" && ($_POST['qty'][$i])!="" && ($_POST['itemdesc'][$i])!= "") {
           $sql5=  "INSERT INTO aset_pr_detail (`last_id`, `aset_name`, `uom`, `qty`,`rate`,`lpp_amount`,`total_amount`,`total_lpp_amount`,`description`) VALUES ('$last_insert',' $add_aset_item', '$add_item_uom', '$add_item_qty','$add_item_rate', '$add_item_lpp_rate','0','0','$add_item_desc')";
           $sql6 = mysqli_query($con, $sql5);
           }
         }
       }
       // $sql2 = mysqli_query($con, $sql);
       // $last_insert = mysqli_insert_id($con);
   
       $created_on = date('Y-m-d H:i:s');
       $date = date('Y-m-d ');
       $rate = $_POST['tot_rate']; 
       $llp_rate = $_POST['tot_lpp_rate']; 
       $amount = $_POST['amount'];
       $totallpp_amount = $_POST['totallpp_amount'];
       $req_to = $_POST['forto']; 
       $itemmsg      = $_POST['itemmsg'];
       $sql9 = "INSERT INTO `aset_pr_req_to`(`pr_id`, `req_to`, `req_by`, `rate`, `amount`, `total_lpp_amount`, `date`, `time`, `OLDstatus`, `status`, `stage_no`, `tbl_status`, `stage_remark`, `message`) VALUES ('$last_insert','$created_by','$req_by','','$amount','$totallpp_amount', '$date','$created_on','0','0','0','0','','$itemmsg')";
      
       $sql10 = mysqli_query($con, $sql9);
       if( $sql10) {
         // Notification start
       $created_on = date('Y-m-d H:i:s');
       $page_url = "asset/asset_panel/procurement_list.php";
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
        // $sqlqry = mysqli_query($con, $sql);  
        //$last_id = mysqli_insert_id($con);
        $pr_req_amt_qry = mysqli_query($con,"SELECT * FROM `aset_pr_req_to` WHERE  `pr_id`='$last_insert'");
          $pr_req_amt = mysqli_fetch_object($pr_req_amt_qry);
       
        $notificationmsg = "In Procurement Request with request no. ".$auto_ser." is raised by ".$_SESSION['ERP_SESS_FULLNAME']." with amount ".$pr_req_amt->amount." is pending for approval in your side";
        
        // sendWfnotification($con, $notificationmsg, $last_id, "Procurement Request", '', '',$reciever,"asset/asset_panel/procurement_list.php?id=".$last_id."&menuid=".$menuid."", $sessionid);
   
       //$abc= sendWfnotification($con,$notificationmsg,$last_id,"Asset",'','',$employeeid,"asset/asset_panel/asset_listing.php",'');
        saveNotice($con, $last_insert,"Procurement Request", '', "asset/asset_panel/procurement_view.php?id=" . $last_insert . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $sessionid, $created_on);
        //=========Work Flow Notification============
        
         echo "<script>alert('Procurement request created successfully.');window.location.replace('procurement_list.php');</script>";
   }
   }
   ?>

<?php 
   $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
   $efq=mysqli_query($con,$eq);
   $bq = "SELECT * FROM `hr_department` WHERE `status`='1' ORDER BY `id` ";
   $bfq = mysqli_query($con,$bq); 
   ?>

<style type="text/css">
 .form-control  {
   width: 100;
 }
</style>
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
                   '" class="form-control" Required><option selected value="">--Select Dept--</option><?php while ($edq = mysqli_fetch_object($bfq))  { echo '<option value="'. $edq->id . '">' . $edq->dept_name .'</option>';} ?></select></div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'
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
                   '</td><td><div class="form-group" style="width: 140px;">  <!-- ID For Who given the Task to TaskToMatchId --><select name="ass_name[]" id="ass_name' +
                   x + '" class="form-control ass_name " onchange="getuom(' + x +
                   ');" Required><option value="">Type to Select Name</option><?php while ($sql2 = mysqli_fetch_object($sql))  { echo '<option value="'. $sql2->id . '">' . $sql2->name .'</option>';} ?></select></div></td> <td> <div class="form-group"><input type="text" name="uom[]" id="uom' +
                   x +
                   '" class="form-control uom" Required> </div></td> <td> <div class="form-group"><input type="text" name="qty[]" id="qty" onkeyup="return getTotal()" class="form-control" Required > </div></td><td> <div class="form-group"><input type="text" name="rate[]" id="rate" onkeyup="return getTotal()"  class="form-control" Required > </div></td><td> <div class="form-group"><input type="text" name="lpp_amount[]" id="lpp_amount' +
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
            <h4 class="alert-success p-3 fw-bolder">Procurement Form
               <span class="float-right list_icon mt-1">
                   <a href="procurement_list.php" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
         </div>
      </div>
      <?php
         if(isset($_GET['id']))
         {
           $id = $_GET['id'];
           $idquery = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE  id = '$id'");
           $id_fetch = mysqli_fetch_object($idquery);
           $category = $id_fetch->aset_category; 
           $subcategory = $id_fetch->aset_subcatagory;
           ?>
      <input type="hidden" name="cat_name" id="cat_name" value="<?php echo $category;?>">
      <input type="hidden" name="subcat_name" id="subcat_name" value="<?php echo $subcategory;?>">
      <?php } ?>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-body p-1">
                  <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                     <input type="hidden" name="req_by" id="req_by" class="form-control" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>" readonly>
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
                           <script type="text/javascript">
                              // $(document).ready(function() {
                              //     $('#pname').selectize({
                              //         sortField: 'text'
                              //     });
                              // });
                           </script>
                           <label for="req_by">Project</label>
                           <select name="pname" id="pname" class="form-control-select_project select2"
                              <?php if(isset($_GET['id'])){echo "readonly";} ?>>
                              <option selected value="">--Select Project--</option>
                              <?php
                                 $pq = "SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `id` DESC"; 
                                 $pfq=mysqli_query($con,$pq);
                                 while ($pgq = mysqli_fetch_object($pfq)) { 
                                   echo '<option value="'. $pgq->id . '">' . $pgq->pname .'</option>';
                                 } 
                                 ?>
                           </select>
                           <!-- ID For Who given the Task -->
                           <div class="col-lg-10">
                              <h6 class="itemnamediv " id="itemnamestr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class=form-group>
                           <label for="subproject">Sub project:</label>
                           <select name="subproject" id="subproject" class="form-control-select_subproject select2" >
                              <option value="">--Select Sub project--</option>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="organization">Organization</label>
                           <span id="organization">
                           </span>
                        </div>
                        <div class="col-lg-10">
                           <h6 class="asetnamediv " id="asetnamestr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="godown">Location</label>
                           <input type="text" name="godown" id="godown" class="form-control" autocomplete="off">
                           <!-- ID For Who given the Task -->
                        </div>
                        <div class="col-lg-10">
                           <h6 class="item_qtydiv " id="item_qtystr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="purpose">Purpose</label>
                           <input type="text" name="purpose" id="purpose" class="form-control" autocomplete="off"> 
                           <div class="col-lg-10">
                              <h6 class="subdiv " id="substr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                        </div>
                     </div>
                     <div class="clearfix"></div>
                     <div class="input_fields_wrap">
                        <div class="form-row">
                           <input type="hidden" class="form-control" name="taskbyname" id="taskbyname" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
                           <input type="hidden" name="taskby" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>">
                           <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="taskto">Required For</label>
                                 <input type="hidden" name="matchid" id="matchid"
                                    value="<?php echo rand(10,99).time().rand(100,999); ?>">
                                 <select name="taskto[]" id="taskto" class="form-control-select_req select2" required>
                                    <option value=''>Type to Select Name</option>
                                    <?php
                                       $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='0' order by `fullname` ASC";
                                       $efq=mysqli_query($con,$eq); 
                                       while ($egq = mysqli_fetch_object($efq)) { 
                                         echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                                       }   
                                       ?>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="Dept">Dept</label>
                                 <select name="Dept[]" id="Dept" class="form-control-select_dept select2" required>
                                    <option selected value="">--Select Dept--</option>
                                    <?php
                                       $pq = "SELECT * FROM `hr_department` WHERE `status`='1' ORDER BY `id`"; 
                                       $pfq=mysqli_query($con,$pq);
                                       while ($pgq = mysqli_fetch_object($pfq)) { 
                                         echo '<option value="'. $pgq->id . '">' . $pgq->dept_name .'</option>';
                                       } 
                                       ?>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <button class="btn btn-primary btn-xs add_field_button">+</button>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- <div class="row"> -->
                     <div class="col-lg-12 col-md-12">
                        <div class="table-responsive">
                           <table class="table table-striped append_feild" id="quantity">
                              <thead>
                                 <tr class="bg-dark">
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
                              <tbody>
                                 <tr id="append">
                                    <td>1</td>
                                    <td>
                                       <div class="form-group" style="width: 140px;">
                                          <select name="ass_name[]" id="ass_name1"
                                             class="form-control-select_name ass_name select2">
                                             <option value=''>Select</option>
                                             <?php
                                                // $eq = "SELECT * FROM `aset_item_creation` WHERE `status`='1' order by `name` ASC";
                                                $eq = "SELECT * FROM `aset_item_creation` GROUP BY `name` ASC";
                                                $efq=mysqli_query($con,$eq); 
                                                
                                                while ($egq = mysqli_fetch_object($efq))
                                                { 
                                                echo '<option value="'. $egq->id . '">' . $egq->name .'</option>';
                                                }
                                                ?>
                                          </select>
                                       </div>
                                    </td>
                                    <td>
                                       <div class="form-group">
                                          <input type="text" name="uom[]" id="uom1" class="form-control uom " autocomplete="off" value="">
                                       </div>
                                    </td>
                                    <td>
                                       <div class="form-group">
                                          <input type="text" name="qty[]" id="qty" class="form-control" onkeyup="return getTotal()" autocomplete="off" required>
                                       </div>
                                    </td>
                                    <td>
                                       <div class="form-group">
                                          <input type="text" class="form-control " name="rate[]" id="rate" onkeyup="return getTotal()" value="">
                                       </div>
                                    </td>
                                    <td>
                                       <div class="form-group">
                                          <input type="text" class="form-control lpp_amount" name="lpp_amount[]" id="lpp_amount1" readonly autocomplete="off" value="">
                                       </div>
                                    </td>
                                    <td>
                                       <div class="form-group">
                                          <input type="text" name="total_amount[]" id="total_amount" class="form-control"  placeholder="Enter Total Amount" readonly onkeyup="getTotal()" value="0">
                                       </div>
                                    </td>
                                    <td>
                                       <div class="form-group">
                                          <input type="text" name="total_lpp_amount[]" id="total_lpp_amount" class="form-control"  placeholder="Enter Total LLP Amount" readonly onkeyup="getTotal()" value="0">
                                       </div>
                                    </td>
                                    <td>
                                       <div class="form-group">
                                          <textarea name="itemdesc[]" id="itemdesc" class="form-control"rows="1" required></textarea>
                                       </div>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <label for="rate">Total Amount</label>
                        <input type="number" step="0.01" class="form-control" name="amount" readonly id="amount"
                           value="">
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <label for="rate">Total LPP Amount</label>
                        <input type="number" step="0.01" class="form-control" name="totallpp_amount" readonly id="totallpp_amount"
                           value="">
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
                           <textarea name="itemmsg" id="itemmsg" <?php if (isset($_GET['id'])) {echo 'disabled';}?> class="form-control" rows="2"><?php if (isset($_GET['id'])) {
                              echo $ftch_dtl->description;
                              } ?></textarea>
                           <!-- <input type="text" name="itemdesc" id="itemdesc" class="form-control" rows="2" value="<?php if (isset($_GET['id'])) {
                              echo $ftch_dtl->description;
                              } ?>" > -->
                        </div>
                        <div class="col-lg-10">
                           <h6 class="msgdiv " id="msgstr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <input type="reset" name="reset" value="reset" id="reset" class="btn btn-warning mr-2" style="float:right;margin-top: 10px; ">
                        <input type="submit" name="tsksbmt" id="tsksbmt" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script type="text/javascript">
   $(document).ready(function() {
       $("#organization").html('<input type="text" class="form-control " readonly="readonly">');
       $("#reset").on("click", function() {
           window.location.href = "procurement_form.php";
       });
   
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
       $("#tsksbmt").click(function() {
           var org = $('select[name="organization"]').val();
           var req_by = $("#req").val();
           var project = $("#pname").val();
           var subproject = $("#subproject").val();
          // var organization = $("#org").val();
           var godown = $("#godown").val();
           var purpose = $("#purpose").val();
           var taskto = $("#taskto").val();
           var dept = $("#Dept").val();
           var name = $("#ass_name1").val();
           var uom = $("#uom1").val();
           var qty = $("#qty").val();
           var itemdesc = $("#itemdesc").val();
           var message = $("#itemmsg").val();
           var req_to = $("#forto").val();
   
           if (project != '' && subproject !='' && org != '' && godown != '' && purpose != '' && taskto != '' && dept != '' && name !='' && uom != '' && qty != '' && itemdesc != '' && message != '' && req_to != '') {
               $('#tsksbmt').css('display', 'none');
           } else {
               if (project == '') {
                   $('.form-control-select_project').css("border", "2px solid #f2100c");
                   alert("Please mention project for which asset is required");
                   $('.form-control-select_project').focus();
                   return false;
               }
               // if (subproject == '') {
               //     $('.form-control-select_subproject').css("border", "2px solid #f2100c");
               //     alert("Please mention sub project for which asset is required");
               //     $('.form-control-select_project').focus();
               //     return false;
               // }
                  if (org == '') {
                 $('.prjctorg').css("border", "2px solid #ec1313");
                 alert("Please mention Organization");
                 $('.prjctorg').focus();
                 return false;
               }
               if (godown == '') {
                   $('#godown').css("border", "2px solid #ec1313");
                   $('#pname').css("border", "1px solid #D3D3D3");
                   $('.form-control-select_project').css("border", "1px solid #D3D3D3");
                   alert("Please mention location");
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
   
   $("#pname").on('change', function() {
       var prjName = $("#pname").val();
       $.ajax({
           url: "function.php",
           data: {
               prjName: prjName
           },
           type: 'POST',
           success: function(response) {
               console.log(response);
               $('#').html(response);
               var data = JSON.parse(response);
               if (data.status == "0") {
                   $("#organization").html(data.data);
                   //$("#organization").removeAttr("readonly");
               } else {
                   $("#organization").html(data.data);
               }
               //console.log(data);
           }
       });
   });
</script>
<script type="text/javascript">
   $("#pname").change(function(){
    get_subproject();
   });
</script>
<script type="text/javascript">
   function get_subproject() {
   
     //var name = $("#itemname").val();
     var pname = $('#pname').val();
   //alert(pname);
   
   if(pname != '')
   {
   
    $.ajax({
      url:"add_subproject.php",
      data:{a_t:pname},
      type:'POST',
      success:function(data) {
   
        var sd = $.trim(data);
              //alert(sd);
              $("#subproject").html(sd);
            }
          });
   }
   else
   {
    $("#assetcode").html('');
   }
   } 
</script>