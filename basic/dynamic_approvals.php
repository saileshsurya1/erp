<?php require_once('auth.php'); ?>
<?php require_once('config.php'); ?>

<?php require_once 'new_header.php' ?>

<link href="https://unpkg.com/gijgo@1.9.13/css/gijgo.min.css" rel="stylesheet" type="text/css" />
<script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js" type="text/javascript"></script>

<?php
include "settings/siteSettingFun.php";
$objSettingfun = new Settingfun($con);
?>

<?php
$sesid = $_SESSION['ERP_SESS_ID'];
?>

<?php
if(isset($_POST['releasedbtn']))
{
   $optr_id = mysqli_real_escape_string($con, $_POST['hidoptrno']);
}
?>

<div id="page-wrapper"> 
	<section class="top-sec animatePageIn" id="pageContent">
   	<div class="row">
      	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
            <div class="alert-success table-responsive">
               <div class="col-lg-5 col-md-5 col-sm-5 col-xs-6">
                  <h4>Dynamic Approval List View</h4>
               </div>
               
            </div>
      	</div>
   	</div>

   	<div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="my-1">
               <?php
               $type1 = "during";
               $type2 = "post";

               $totTabs = $objSettingfun->fetchTabs($type1, $type2);
               foreach($totTabs as $value)
               {?>
                  <a href="dynamic_approvals.php?type=<?=$value->name;?>" class="btn mb-1" role="button" style="color:#FFF; background-color:<?=$value->color;?>" id="<?=$value->id;?>"> <?=$value->name;?> </a>
               <?php 
               }?>

               
            </div>
         </div>
   	</div>

      <div class="panel panel-default">
         <div class="panel-heading">
            <div class="row">
               <form class="" name="search" method="get" action="">
                  <div class="form-row">
                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Department</label>
                           <select class="form-control" name="seldept">
                              <option value=""> Select </option>
                              <?php
                              $getdeptrecord = mysqli_query($con, "SELECT id, dept_name FROM `hr_department` WHERE status='1' ORDER BY dept_name");
                              $num_rows = mysqli_num_rows($getdeptrecord);
                              if($num_rows>0){
                                 while($fetchDatas = mysqli_fetch_object($getdeptrecord)){
                                    echo "<option value='$fetchDatas->dept_name'> $fetchDatas->dept_name </option>";
                                 }
                              }?>
                           </select>
                        </div>
                     </div>

                     <!-- <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="pname">Assigned by Department</label>
                           <select name="assbydpt" class="form-control">
                              <option value="">Select</option>
                           </select>
                        </div>
                     </div> -->

                     <!-- <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="pname">Holding Date</label>
                           <div class="input-group" id="datepicker2">
                              <input type="text" name="ddate" id="ddate" class="form-control">
                              
                           </div>
                        </div>
                     </div> -->

                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="pname">Assigned By</label>
                           <select name="assignby" class="form-control selectized">
                              <option value="">Select</option>
                              <?php
                              $getemprecord = mysqli_query($con, "SELECT id, fullname FROM `mstr_emp` WHERE status='1' ORDER BY fullname");
                              $tot_rows = mysqli_num_rows($getemprecord);
                              if($tot_rows>0){
                                 while($fetchEmpDatas = mysqli_fetch_object($getemprecord)){
                                    echo "<option value='$fetchEmpDatas->id'> $fetchEmpDatas->fullname </option>";
                                 }
                              }?>
                           </select>
                        </div>
                     </div>

                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="pname">Assigned To</label>
                           <select name="assignto" class="form-control selectized">
                              <option value="">Select</option>
                              <?php
                              $getemprecord = mysqli_query($con, "SELECT id, fullname FROM `mstr_emp` WHERE status='1' ORDER BY fullname");
                              $tot_rows = mysqli_num_rows($getemprecord);
                              if($tot_rows>0){
                                 while($fetchEmpDatas = mysqli_fetch_object($getemprecord)){
                                    echo "<option value='$fetchEmpDatas->id'> $fetchEmpDatas->fullname </option>";
                                 }
                              }?>
                           </select>
                        </div>
                     </div>

                     <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                        <div class="form-group">
                           <label for="pname">&nbsp;</label>
                           <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control">
                        </div>
                     </div>

                     <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6 mt-1">
                       <label for="pname">&nbsp;</label>
                       <a href="dynamic_approvals.php" class="btn btn-sm btn-success"> Refresh </a>
                     </div>
                  </div>
               </form>
            </div>
         </div>

        <div class="panel-body">
            <div class="dataTable_wrapper">
               <div  class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                  <div class="row">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover dataTable" id="data_Tbl">
                              <thead>
                                 <tr role="row" class="bg-primary">
                                   <th>SL</th>
                                   <th>Module Name</th>
                                   <th>Activity Name</th>
                                   <th>Reffno</th>
                                   <th>Requested By</th>
                                   <th>Pending At</th>
                                   <th>Requested Date</th>
                                   <th>Message Type</th>
                                   <th>Message</th>
                                   <th>Holding Date</th>
                                   <th>Operation</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                 if(isset($_GET['type']) && $_GET['type']!=''){
                                    $type = $_GET['type'];
                                    $sql = "SELECT * FROM `tbl_dynamic_approval` WHERE pending_at='$sesid' AND tabname='$type'";
                                    $getrecord = mysqli_query($con, $sql);
                                 }

                                 else if(isset($_GET['seldept']) && $_GET['seldept']!=''){
                                    $deptname = $_GET['seldept'];
                                    $sql = "SELECT * FROM `tbl_dynamic_approval` WHERE pending_at='$sesid' AND `module_name`='$deptname'";
                                    $getrecord = mysqli_query($con, $sql);
                                 }

                                 else if(isset($_GET['assignby']) && $_GET['assignby']!=''){
                                    $assignby = $_GET['assignby'];
                                    $sql = "SELECT * FROM `tbl_dynamic_approval` WHERE pending_at='$sesid' AND `raised_by`='$assignby'";
                                    $getrecord = mysqli_query($con, $sql);
                                 }

                                 else if(isset($_GET['assignto']) && $_GET['assignto']!=''){
                                    $assignto = $_GET['assignto'];
                                    $sql = "SELECT * FROM `tbl_dynamic_approval` WHERE pending_at='$sesid' AND `pending_at`='$assignto'";
                                    $getrecord = mysqli_query($con, $sql);
                                 }

                                 else{
                                    $sql = "SELECT * FROM `tbl_dynamic_approval` WHERE pending_at='$sesid'";
                                    //$sql = "SELECT * FROM `tbl_dynamic_approval`";
                                    $getrecord = mysqli_query($con, $sql);
                                 }
                                 $numrows = mysqli_num_rows($getrecord);
                                 if($numrows>0){
                                    $i = 1;
                                    while($fetchData = mysqli_fetch_object($getrecord))
                                    {
                                       $rowid = $fetchData->id;
                                       $module_name = ucfirst($fetchData->module_name);
                                       $activity_name = $fetchData->activity_name;
                                       $reffno = $fetchData->reffno;
                                       $raised_by = $fetchData->raised_by;
                                       $pending_at = $fetchData->pending_at;
                                       $raised_date = $fetchData->raised_date;
                                       $tabname = $fetchData->tabname;
                                       $msg_type = $fetchData->message_type;
                                       if($msg_type==0){
                                          $message_type = "New Message";
                                       }
                                       if($msg_type==1){
                                          $message_type = "Reply Message";
                                       }
                                       $message = $fetchData->message;
                                       $holdupto = $fetchData->holdupto;
                                    ?>
                                    <tr class="gradeA odd">
                                       <td class="sorting_1"> <?=$i;?> </td>
                                       <td><?=$module_name;?></td>
                                       <td><?=$activity_name;?></td>
                                       <td><?=$reffno;?></td>
                                       <td>
                                          <?php
                                          $sqlemp = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$raised_by' AND status='1'");
                                          $fetchEMPData = mysqli_fetch_object($sqlemp);
                                          echo $fetchEMPData->fullname;
                                          ?>
                                       </td>
                                       <td>
                                          <?php
                                          $sqlemp1 = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$pending_at' AND status='1'");
                                          $fetchEMPData1 = mysqli_fetch_object($sqlemp1);
                                          echo $fetchEMPData1->fullname;
                                          ?>
                                       </td>
                                       <td><?=$raised_date;?></td>
                                       <td><?=$message_type;?></td>
                                       <td><?=$message;?></td>
                                       <td><?=$holdupto;?></td>
                                       
                                       <?php
                                       if($tabname!="Hold"){?>
                                          <td class="text-center">
                                             <a href="dyn_apprv_view.php?vid=<?=$rowid;?>" class="btn btn-info btn-xs">View</a>
                                          </td>
                                       <?php
                                       }
                                       else{ ?>
                                          <form method="post">
                                             <td class="text-center">
                                                <!-- <a href="dyn_apprv_view.php?vid=<?=$rowid;?>" class="btn btn-info btn-xs">Details</a> -->
                                                <input type="hidden" name="hidoptrno" id="hidoptrno" value="<?=$reffno;?>" readonly />
                                                <button type="submit" class="btn btn-sm btn-success" name="releasedbtn"> Release </button>
                                                <a href="dyn_apprv_view.php?vid=<?=$rowid;?>" class="btn btn-info btn-xs">View</a>
                                             </td>
                                          </form>
                                       <?php } ?>
                                    </tr>
                                    <?php
                                    $i++;
                                    }
                                 }?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>

               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<!-- /#page-wrapper -->
</div>
<script>
   $(function (){
      $('[data-toggle="tooltip"]').tooltip()
   });

   $(document).ready(function(){
      //$('#ddate').();

      // DATE PICKER CODE
      $('#ddate').datepicker({
         uiLibrary: 'materialdesign',
         inline: false,
         format: 'dd-mm-yyyy', //dd-mm-yyyy (Format - 31-05-1996), dd-mmmm-yyyy (Format - 31-May-1996), d-m-yyyy (Format - 1-5-1996), d-mmm-yyyy (Format - 1-May-1996)
         modal: true,
         header: true,
         footer: true
      });

      $("#data_Tbl").dataTable();
   });
</script>

<?php require_once('new_footer.php'); ?>