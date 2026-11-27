<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php require_once('../../project/panel/function.php');
error_reporting(0);
$empid = $_SESSION['ERP_SESS_ID'];

function empname($con,$emp_id){

     $empname = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'");
            $fthe = mysqli_fetch_object($empname);
            return $fthe->fullname;
 }
 ?>
<!-- Custom CSS -->
<script>
$(document).ready(function() {  
  $('#bmsm').DataTable();


});
</script>
              
                <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>     
                      <div class ="row">
                  <div class="col-lg-12">
                    <div class="panel panel-default">
                      <div class="panel-body">
                      <!-- uy -->
                        <div class="panel tabbed-panel panel-info">
                          
                                            <div class="panel-body">
                                                <div class="tab-content">

                <div class="table-responsive">
                                    <table class="table table-striped" id="bmsm">
                                        <thead> 
                                            <tr> 
                                               <th width="5%" style="text-align:center;">SL</th>
                                                <th width="10%" style="text-align:center;">JO. Date</th>
                                                <th width="10%" style="text-align:center;">JO. No</th>
                                                <th width="10%" style="text-align:center;">Project</th>
                                                <th width="10%" style="text-align:center;">Sub Project.</th>
                                                <th width="15%" style="text-align:center;">Vendor Name</th>
                                                <th width="20%" style="text-align:center;">Amount</th>
                                                <th width="10%" style="text-align:center;">status</th>  
                                                <th width="10%" style="text-align:center;">Action</th> 
                                            </tr> 
                                        </thead> 
   <tbody>

<?php   
$appfirstid=array('18');
$appsecondid=array('1');

if(in_array($empid,$appfirstid)){
$result = mysqli_query($con,"select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and jon!='' and jo_status=0 and  jon_cancel_first_stage='0' and jon_cancel_sec_stage='0' and raise_reqs!='0'"); 
}
if(in_array($empid,$appsecondid)){
$result = mysqli_query($con,"select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and jon!='' and jo_status=0 and jon_cancel_first_stage='1' and jon_cancel_sec_stage='0' and raise_reqs!='0'"); 
}
  
    $total_results = mysqli_num_rows($result);
    if($total_results == 0) // Set For Record Not Found 
    {
      $Error_message="NO RECORDS FOUND.";
    }
   
    $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
      {
      $jobid = $fetchp->id;
      //$apv_dt = $fetchp->apv_dt;
      $first_stage_approve = $fetchp->first_stage_approve;
      $jon_cancel_first_stage = $fetchp->jon_cancel_first_stage;
      $jon_cancel_sec_stage = $fetchp->jon_cancel_sec_stage;
      $second_stage_approve = $fetchp->second_stage_approve;
      $first_stage_approve_by = $fetchp->first_stage_approve_by;
      $second_stage_approve_by = $fetchp->second_stage_approve_by;
      $jon = $fetchp->jon;
        $jondt = $fetchp->jondt;
        $uniqval = $fetchp->uniqval;
      
      $jondts = date('d-m-Y',strtotime($jondt));
      
      // first_stage_approve, second_stage_approve, first_stage_approve_by, second_stage_approve_by

      $ssq = mysqli_query($con,"select sub_proj_id,sum(total) as tot from prj_joborder_req_dtls where uniqcode='$uniqval'") or die($con);
      while($ro = mysqli_fetch_object($ssq))
      {
        $totval = $ro->tot;
        $sub_id = $ro->sub_proj_id;

        $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_id'") or die($con);

        $get_subprj = mysqli_fetch_object($get_subname);

        $sub_name =  $get_subprj->spname;

       }
      
      $projnm = getDtls($con,'pname','prj_project','id',$fetchp->proj_id);
      $vendor = getDtls($con,'vendor_name','prj_vendor','id',$fetchp->vendor);
      
      
?>
  <tr> 
  <td style="text-align:center;"><?php echo $cnt; ?></td> 
  <td style="text-align:center;"><?php echo $jondts; ?></td> 
  <td style="text-align:center;"><?php echo $jon; ?></td> 
  <td style="text-align:center;"><?php echo $projnm; ?></td>
  <td style="text-align:center;"><?php echo $sub_name; ?></td>
  <td style="text-align:center;"><?php echo $vendor; ?></td>
  <td style="text-align:center;"><?php echo number_format($totval,2); ?></td>
  <td style="text-align:center;">
      
 <?php 
  $get_result = mysqli_query($con,"SELECT `work_value`  FROM `prj_dpr_subwork` WHERE  jo_no ='$jon'");
  $get_data = mysqli_num_rows($get_result); 
  if($get_data>0){  
    $resw =  mysqli_query($con, "SELECT sum(`work_value`) as work FROM `prj_dpr_subwork` WHERE `jo_no`='$jon'");
    $reswq = mysqli_fetch_object($resw);
    $get_workv  = $reswq->work;
    if($get_workv == $totval)

    {

    ?>  
<span style="font-size:11px; color:green;">COMPLETE</span>
 <?php
}
else{
?>
<span style="font-size:11px; color:green;">INPROGRESS</span>
<?Php 
}  

}else{ ?>
<span style="font-size:11px; color:red;">PENDING</span>
<?php  } ?>

    </td>
 
  <td nowrap style="text-align:center;">
  <a href="../../basic/project/panel/job_order_report.php?id=<?=$jon;?>&get_id=pending" class="btn btn-success btn-xs"><b>View</b></a>
 
 <?php 
  if($raise!= "0" &&  $jon_cancel_first_stage == '0' && $jon_cancel_sec_stage == '0' )
   {
    ?>
    <a href="javascript:void(0);" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Cancel reuest generated</b></a>
    <?php

   }

  else if ($raise!= "0" &&  $jon_cancel_first_stage == '1' && $jon_cancel_sec_stage == '1')

   {

    ?>

    <a href="javascript:void(0);" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Cancel reuest Aprrove</b></a>

    <?php

    }
    else if($raise!= "0" &&   $jon_cancel_first_stage == '2' || $jon_cancel_sec_stage == '2'){

    ?>

    <a href="javascript:void(0);" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Cancel reuest Rejected</b></a>

    <?php

    }
    else if($raise!= "0" &&  $jon_cancel_first_stage == '1' && $jon_cancel_sec_stage == '0'){

    ?>

    <a href="javascript:void(0);" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Cancel reuest Pass</b></a>

    <?php

    }
 
  else
  {
    ?>

    <a href="job_order_cancelform.php?jid=<?=$jon;?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Cancel Reuest</b></a>

  <?php
    }
  ?>
  </td>
  </tr> 
<?php 
  $cnt++;
  }
?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
    }
?>
 </tbody>
                                  </div>
                         </div>                                    

                      </div>
                  </div>
              </div>
<!-- uy -->
<!-- /.table-responsive -->
      </div>
    <!-- panel body ends-->
           </div>
      </div>
  </div>