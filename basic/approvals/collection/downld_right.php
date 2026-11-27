<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('conditionsformatrix.php'); ?>
<?php include_once('functions.php'); ?>

<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<script>
  $(document).ready(function(){
    //Pagination numbers
    $('.tbl').DataTable();
  });
</script>

            
<?php $sessionid=$_SESSION['ERP_SESS_ID'];
if(isset($_POST['menu_id'])){
  $appr_menu_id=$_POST['menu_id'];
  $con_appr_menu_id="appr_menu_id='$appr_menu_id'";
}else{
  $con_appr_menu_id='1=1';
}
?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
		<div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
         
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade in active" id="tab-primary-1">
            <?php 
            //$stage_no=Getappr_stage_menu($con,$sessionid,$appr_menu_id);
            $appr_menu_sql = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$appr_menu_id'");
            $appr_menu_r = mysqli_fetch_object($appr_menu_sql);
            $appr_menu_link=$appr_menu_r->menu_link;
            ?>
            <?php
            $query1 = "SELECT * FROM module_download_access WHERE appr_menu_id='$appr_menu_id' AND approve_status!='1' AND approve_status!='5'";
            $result1 = mysqli_query($con, $query1);
            ?>
      <div class="table-responsive">    
            <table class="table table-striped table-hover table-bordered tbl">
              <thead> 
                  <tr> 
                    <th>SlNO</th>
                    <th>Module</th>
                    <th>Sub-Module</th>
                    <th>Next Menu</th>
                    <th>Request On</th>
                    <th>Request By</th>
                    <th>Action</th>
                  </tr> 
              </thead> 
              <tbody>
                  <?php
                    $total_results = mysqli_num_rows($result1);
                    if ($total_results == 0) { // Set For Record Not Found
                       $Error_message = "NO RECORDS FOUND.";
                    }


                    $i = 1;
                    while ($fetch1 = mysqli_fetch_object($result1)) {

                    $query = "SELECT * FROM module_inputter_matrix  WHERE id='$fetch1->inputter_id'";
                    $result = mysqli_query($con, $query);
                    if(mysqli_num_rows($result)>0){
                    $fetch = mysqli_fetch_object($result);

                    $emp_details_sql=mysqli_query($con,"SELECT * FROM hr_employee_service_register WHERE emp_name='$fetch1->request_by'");
                  if(mysqli_num_rows($emp_details_sql)>0){
                  $emp_details_res=mysqli_fetch_object($emp_details_sql);
                  $dept_id=$emp_details_res->department_id;
                  }else{
                  $dept_id="";
                  }
                  $currentstage =  $fetch1->currentapprovalstage;
                  $stage_no=$currentstage+1;
                  $status = $fetch1->approve_status;

                  if($dept_id!=""){
                  $emp_ids = checkbutton($con,$appr_menu_id,$currentstage,$status,$dept_id);

                  if($emp_ids!=0){
                  $emp_id_array=explode(",", $emp_ids);
                  }else{
                  $emp_id_array=array();
                  }
                  }else{
                  $emp_ids=0;
                  $emp_id_array=array();
                  }
                  //print_r($emp_id_array);
                  if($emp_ids!=0 && in_array($sessionid, $emp_id_array)) {
                  ?>
                  <tr> 
                    <td><?php echo $i; ?></td>
                      <td>
                      <?php
                      $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
                      $ftchmod = mysqli_fetch_object($getmod);
                      echo $ftchmod->menu_nme;
                      ?>
                      </td>
                      <td>
                      <?php
                      $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
                      $ftchsubmod = mysqli_fetch_object($getsubsubmod);
                      echo $ftchsubmod->menu_nme;
                      ?>
                      </td>
                      <td>
                      <?php
                      $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
                      $ftchsubmod = mysqli_fetch_object($getsubsubmod);
                      echo $ftchsubmod->menu_nme;
                      ?>
                      </td>

                      <td><?php 
                      // $getcreated = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE parent_id = '$fetch->id'");
                      //  if(mysqli_num_rows($getcreated)>0){
                      //  $fetch_created = mysqli_fetch_assoc($getcreated);
                      //  $crted= $fetch_created['created_on'];
                      //  echo $crted; 
                      //  }
                      //  else{
                      //  echo "Not Available";
                      //  }
                      echo $fetch1->current_date_time;
                      ?>
                      </td>
                      <td>
                      <?php 
                      $getcreator = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '$fetch1->request_by'");
                      // echo "SELECT * FROM mstr_emp WHERE id = '$fetch->created_by'";
                      if(mysqli_num_rows($getcreator)>0){
                      $fetch_creator = mysqli_fetch_assoc($getcreator);
                      $crtr= $fetch_creator['fullname'];
                      echo $crtr; 
                      }
                      else{
                      echo "Not Available";
                      }

                      ?>

                      </td>
                      

                      <td>
                      <a href="../collection/unexe_order_download_access.php?id=<?php echo $fetch->id; ?>&access_id=<?php echo $fetch1->id;?>&menu_link=<?php echo $appr_menu_link;?>&page=pending_approval" class="btn btn-success btn-md"><b>View </b></a>
                      <!-- <a href="inputter_matrix_editform.php?id=<?php echo $fetch->id; ?>" class="btn btn-warning btn-md"><b>Edit</b></a> -->
                      </td>
                    </tr>
                <?php }$z++;} }?>
                 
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
<!-- /row ends here -->