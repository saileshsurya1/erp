<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php require_once('../../project/panel/function.php');
error_reporting(0);
$empid = $_SESSION['ERP_SESS_ID'];
 ?>
<!-- Custom CSS -->
<script>
$(document).ready(function() {  
  $('#proid').DataTable();


});
</script>
<div class="table-responsive">
<table id='proid' class="table table-striped" width="100%">
        <thead> 
        <tr> 
      <th width="5%" style="text-align:center;">Sl.no</th>
      <th width="10%" style="text-align:center;">Jr Dt.</th>
      <th width="10%" style="text-align:center;">Jr No.</th>
      <th width="15%" style="text-align:center;">Vendor Name</th>
      <th width="15%" style="text-align:center;">Project</th>
      <th  width="20%" style="text-align:center;">Sub Project</th>
      <th width="10%" style="text-align:center;">Placed By</th>  
      <th width="10%" style="text-align:center;">Apv Date</th>  
      <th width="15%" style="text-align:center;">Status</th>  
      <th width="10%" style="text-align:center;">Action</th>  
      
       </tr> 
         </thead> 
         <tbody>


   <?php

   $cnt = 1;

         if($_SESSION['ERP_SESS_ID'] == '82' || $_SESSION['ERP_SESS_ID'] == '288') //For Normal
           {
            $result = mysqli_query($con,"select * from prj_joborder_req where status=1 and (first_stage_approve  = '0'  AND second_stage_approve = '0' )"); 
             }
           if($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '12' ) //For Normal
            {
           $result = mysqli_query($con,"select * from prj_joborder_req where status=1 and (first_stage_approve = '1' AND second_stage_approve = '0')"); 
            }


//$result = mysqli_query($con,"select * from prj_joborder_req where status=1 and (first_stage_approve != '1' or second_stage_approve != '1')"); 
    
  
   
    while($fetchp=mysqli_fetch_object($result))
      {
      $jobid = $fetchp->id;
      $apv_dt = $fetchp->apv_dt;
      $first_stage_approve = $fetchp->first_stage_approve;
      $second_stage_approve = $fetchp->second_stage_approve;
      $first_stage_approve_by = $fetchp->first_stage_approve_by;
      $second_stage_approve_by = $fetchp->second_stage_approve_by;

       $uniqval = $fetchp->uniqval;



      $ssq = mysqli_query($con,"select sub_proj_id, sum(total) as tot from prj_joborder_req_dtls where uniqcode='$uniqval'") or die($con);
      while($ro = mysqli_fetch_object($ssq))
      {
        $totval = $ro->tot;
        $sub_id = $ro->sub_proj_id;

            $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_id'") or die($con);

                $get_subprj = mysqli_fetch_object($get_subname);

                $sub_name =  $get_subprj->spname;
      }
      
      
      // first_stage_approve, second_stage_approve, first_stage_approve_by, second_stage_approve_by
      if($apv_dt == "0000-00-00")
      {
        $dts = "00-00-0000";
        
      }
      else
      {
        $dts = date('d-m-Y',strtotime($apv_dt));
      }
      
      if($first_stage_approve == 0 and $second_stage_approve == 0)
      {
        $msg = "Job Req Raised";
      }
      else if($first_stage_approve == 1 and $second_stage_approve == 0)
      {
        $msg = "Passed by stage 1";
      }
      else if($first_stage_approve == 2 and $second_stage_approve == 0)
      {
        $msg = "Recheck by stage 1";
      }
      else if($first_stage_approve == 3 and $second_stage_approve == 0)
      {
        $msg = "Cancelled by stage 1";
      }
      else if($second_stage_approve == 2 and $first_stage_approve == 1)
      {
        $msg = "Recheck by stage 2";
      }
      else if($second_stage_approve == 3 and $first_stage_approve == 1)
      {
        $msg = "Cancelled by stage 2";
      }
      else if($second_stage_approve == 1 and $first_stage_approve == 1)
      {
        $msg = "Passed by stage 2";
      }
    
      else
      {
        $msg = "No action taken";
      }
      
      $projnm = getDtls($con,'pname','prj_project','id',$fetchp->proj_id);
      $vendor = getDtls($con,'vendor_name','prj_vendor','id',$fetchp->vendor);
      
?>
  <tr> 
     <td style="text-align:center;"><?php echo $cnt; ?></td> 
    <td style="text-align:center;"><?php echo date('d-m-Y',strtotime($fetchp->dt)); ?></td>
        <td style="text-align:center;"><?php echo $fetchp->job_req_no; ?></td>
        <td style="text-align:center;"><?php echo $vendor; ?></td>
        <td style="text-align:center;"><?php echo $projnm; ?></td>

   <td style="text-align:center;"><?php echo $sub_name; ?></td>
    <td style="text-align:center;"><?php echo $fetchp->req_by; ?></td>
    <td style="text-align:center;"><?php echo $dts; ?></td>
    <td style="text-align:center;"><?php echo $msg; ?></td>
    <td nowrap style="text-align:center;">
   
    <a href="<?php echo SITE_URL;?>/basic/project/panel/view_job_order_req.php?id=<?php echo $fetchp->id; ?>&url='joborder'" style="text-decoration:none;"  target="_blank" class="btn btn-success btn-xs"><b>View</b></a>
           
    

    </td>
  </tr> 
<?php $cnt++; } ?>

   </tbody>
 </table>
</div>
<!-- /row ends here -->