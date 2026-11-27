<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../conditionsformatrix.php'); ?>
<?php include_once('../functions.php'); ?>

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

            
<?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
		<div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
         
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade in active" id="tab-primary-1">

            
          
      <div class="table-responsive">    
<table class="table table-striped table-hover table-bordered tbl">
              <thead> 
                      <tr> 
                        <th>SL.NO.</th>
                        <th>DATE</th>
                        <th>REQ&nbspNO</th>
                        <th>Invoice No</th>
                        <th>INSTRUMENT&nbspDATE</th>
                        <th>VALUE</th> 
                        <th>PROJ</th> 
                        <th>SUB&nbspPROJ</th>  
                        <th>COLLEXE</th>
                        <th>STATUS</th>
                       <!--  <th>PREPARED&nbspBY</th> -->
                        <th>OPERATION</th>  
                      </tr> 
                </thead> 
                <tbody>
                  <?php
                  $z = 1;
                  $head_query = "SELECT hesr.id, hesr.ref_id, hesr.emp_name, hesr.department_id, hesr.dept_head, hesr.hierarchy_level, emp.id AS empid, emp.mstr_ref_id, emp.fullname FROM hr_employee_service_register AS hesr ";

                  $where_fin = "AND emp.status='1' AND hesr.department_id='2' AND hesr.hierarchy_level='1'";
                  $where_com = "AND emp.status='1' AND hesr.department_id='9' AND hesr.hierarchy_level='1'";
                  $where_final = "AND emp.status='1' AND hesr.department_id='0' AND hesr.hierarchy_level='0'";

                  $fin_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_fin." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_fin.") ");

                  $first_approver = array();
                  foreach ($fin_head as $key => $fin_approve) 
                  {
                  $first_approver[] = $fin_approve['dept_head'];
                  }
                  //print_r($first_approver);

                  $comm_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_com." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_com.") ");// hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)

                  $second_approver = array();
                  foreach ($comm_head as $key => $comm_approve) 
                  {
                  $second_approver[] = $comm_approve['dept_head'];
                  }

                  $third_approver = array("1");

                  if(in_array($sessionid, $first_approver)) {
                  $cmc_bill_approve="approve_status='0' OR (approve_status='7' AND EI_inv_no='')";
                  }

                  else if (in_array($sessionid, $second_approver)) {
                  $cmc_bill_approve="approve_status='1'";
                  }

                  else if (in_array($sessionid, $third_approver)) {
                  $cmc_bill_approve="approve_status='4'";
                  }
                  $sql_ftch = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE $cmc_bill_approve ORDER BY id DESC");
                  if ( (in_array($sessionid, $first_approver)) || (in_array($sessionid, $second_approver))|| (in_array($sessionid, $third_approver)) ) 
                  {
                  while($fetch = mysqli_fetch_object($sql_ftch)){
                  ?>
                 <tr> 
                      <td><?php echo $z; ?></td> 
                      <td style="width:145px"><?php echo $fetch->dated; ?></td>
                      <td >
                      <?php
                      echo $fetch->req_no;  
                      ?>                  
                      </td>
                      <td><?php echo $fetch->EI_inv_no; ?></td> 
                      <td><?php echo $fetch->ins_date; ?></td> 
                      <td>
                      <?php
                      $result1 = mysqli_query($con,"SELECT main_basic FROM prj_valuation WHERE project_id='$fetch->project_id' AND subprj_id='$fetch->sp_id'");
                      if(mysqli_num_rows($result1) > 0){
                      $fetch_rate = mysqli_fetch_object($result1);
                      $rate =  $fetch_rate->main_basic;
                      echo $rate;
                      }else{
                      $result1 = mysqli_query($con,"SELECT basic_amount FROM main_valuation_add WHERE project_id='$fetch->project_id' AND subproject_id='$fetch->sp_id'");
                      if(mysqli_num_rows($result1) > 0){
                      $fetch_rate = mysqli_fetch_object($result1);
                      $rate =  $fetch_rate->main_basic;
                      echo $rate;
                      }
                      }

                      ?>
                      </td> 
                      <td><?php
                      $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
                      $fetch_project = mysqli_fetch_object($sql_pr);
                      echo $fetch_project->pname;

                      ?></td> 
                      <td>
                      <?php
                      $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
                      $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
                      echo $fetch_sub_project->spname;

                      ?>
                      </td> 

                      <td>
                      <!-- <button onClick='javascript:window.open("uptask.php?id=<?php echo $fetch->id; ?>", "_self", "scrollbars=yes,resizable=yes,top=100,left=500,width=400,height=450"); return false;' class="btn btn-warning btn-xs"><strong>Edit</strong></button> -->
                      <?php
                      $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
                      $fetch_coll = mysqli_fetch_object($sql_coll);
                      echo $fetch_coll->fullname;
                      ?>

                      </td>
                      <td>
                      <?php 
                        if( $fetch->approve_status == '0' )
                        {
                        $pending_bill="pending_bill";
                        echo $status = "<b style='color:maroon;'>Pending (Finance Department)</b>";
                        }

                        if( $fetch->approve_status == '1' )
                        {
                        $pending_bill="pending_bill";
                        echo $status = "<b style='color:maroon;'>Pending (Commerce Department)</b>"; //finance approve
                        }

                        if( $fetch->approve_status == '2' )
                        {
                        echo $status = "<b style='color:orange;'>Recheck (Finance Department)</b>";
                        }
                        if( $fetch->approve_status == '3' )
                        {
                        echo $status = "<b style='color:red;'>Reject (Finance Department)</b>";
                        }

                        if( $fetch->approve_status == '4' )
                        {
                        $pending_bill="pending_bill";
                        echo $status = "<b style='color:maroon;'>Pending (K.K)</b>"; //commercial approve
                        }

                        if( $fetch->approve_status == '5' )
                        {
                        echo $status = "<b style='color:orange;'>Recheck (Commercial Department)</b>";
                        }

                        if( $fetch->approve_status == '6' )
                        {
                        echo $status = "<b style='color:red;'>Rejected (Commercial Department)</b>";
                        }

                        if( $fetch->approve_status == '7' && $fetch->inv_no != '')
                        {
                        echo $status = "<b style='color:green;'>Approved</b>";
                        }

                        if( $fetch->approve_status == '7' && $fetch->inv_no == '' )
                        {
                        $pending_bill="invoice_bill";
                        echo $status = "<b style='color:red;'>Pending Finance (for Invoice)</b>";
                        }

                        if( $fetch->approve_status == '8' )
                        {
                        echo $status = "<b style='color:orange;'>Recheck (K.K)</b>";
                        }

                        if( $fetch->approve_status == '9' )
                        {
                        echo $status = "<b style='color:red;'>Rejected (K.K)</b>";
                        }
                        ?>

                      </td>
                      <td nowrap>
                     <a href="../collection/cmc_ei_appview.php?view_id=<?php echo $fetch->id;?>&unique_id=<?php echo $fetch->unique_id;?>&tabtype=<?php echo $pending_bill;?>&billtype=EI&view_page=1"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a>
                      </td>
                    </tr>
                <?php $z++;} }?>
                 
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