<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php include('../conditionsformatrix.php'); ?>

<?php include('../functions.php'); ?>

<?php include('common_fn.php'); ?>

<script>

  $(document).ready(function() {

    $('#telecaller_table').DataTable({

      pagingType: "full_numbers",

      stateSave: true

    });

  });

</script>


<?php session_start(); ?>



<div class="table-responsive">
  <table class="table table-striped table-bordered" id="telecaller_table">
    <thead>
    <tr style="background:#5cb85c"> 

<th>#</th>

<th>Tender Number</th>

<th>LOI/LOA/AG No</th>

<th>PREPARE DT</th>

<th>Prepared By</th>

<th>STATUS WITH</th>

<th>VIEW</th>

</tr> 
		</thead> 
    <tbody>
    <?php 
      /*if(in_array($_SESSION['ERP_SESS_ID'], array("26","175"))){
        $query = mysqli_query($con,"select * FROM
        tend_orderentry toe WHERE
        toe.status!='1' AND
        toe.unique_code IN (SELECT tli.order_entry_id oid FROM 
                            tend_loi tli WHERE 
                            tli.status_loi=0 UNION
                            SELECT tla.order_entry_id oid FROM 
                            tend_loa tla WHERE 
                            tla.status = 0 UNION
                           SELECT tg.order_entry_id oid FROM 
                            tend_ga tg WHERE 
                            tg.approval_status =0) ORDER BY toe.created_on DESC");
      }
      else if(in_array($_SESSION['ERP_SESS_ID'], array("1"))){
        $query = mysqli_query($con,"select * FROM
        tend_orderentry toe WHERE
        toe.status!='1' AND
        toe.unique_code IN (SELECT tli.order_entry_id oid FROM 
                            tend_loi tli WHERE 
                            tli.status_loi=1 UNION
                            SELECT tla.order_entry_id oid FROM 
                            tend_loa tla WHERE 
                            tla.status = 1 UNION
                           SELECT tg.order_entry_id oid FROM 
                            tend_ga tg WHERE 
                            tg.approval_status =1) ORDER BY toe.created_on DESC");
      }*/

      
      $status_acess_loi = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry LOI'");
      $loi_acess=mysqli_fetch_object($status_acess_loi);
      $status_acess_loa = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry LOA'");
      $loa_acess=mysqli_fetch_object($status_acess_loa);
      $status_acess_ga = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry Agreement'");
      $ag_acess=mysqli_fetch_object($status_acess_ga);
      

      /*
      if(in_array($_SESSION['ERP_SESS_ID'], array($loi_acess->thstgemp,$loa_acess->thstgemp,$ag_acess->thstgemp))){
        $query = mysqli_query($con,"SELECT tend_orderentry.*,tend_orderentry.id as iid,tend_orderentry.created_on as cr,tend_loi.*,tend_loa.*,tend_ga.* FROM 
        (((`tend_orderentry` LEFT JOIN tend_loi ON tend_orderentry.unique_code = tend_loi.order_entry_id AND tend_loi.status_loi = 2) 
        LEFT JOIN tend_loa ON tend_orderentry.unique_code = tend_loa.order_entry_id AND tend_loa.status = 2)
        LEFT JOIN tend_ga ON tend_orderentry.unique_code = tend_ga.order_entry_id AND tend_ga.approval_status = 2)
        WHERE tend_orderentry.status != '1' ORDER BY tend_orderentry.id DESC;");
      }
      */
      
      if(in_array($_SESSION['ERP_SESS_ID'], array($loi_acess->frstgemp,$loi_acess->scstgemp,$loa_acess->frstgemp,$loa_acess->scstgemp,$ag_acess->frstgemp,$ag_acess->scstgemp))){
        $query = mysqli_query($con,"SELECT tend_orderentry.*,tend_orderentry.id as iid,tend_orderentry.created_on as cr,tend_loi.*,tend_loa.*,tend_ga.* FROM 
        (((`tend_orderentry` LEFT JOIN tend_loi ON tend_orderentry.unique_code = tend_loi.order_entry_id AND tend_loi.status_loi = 0) 
        LEFT JOIN tend_loa ON tend_orderentry.unique_code = tend_loa.order_entry_id AND tend_loa.status = 0)
        LEFT JOIN tend_ga ON tend_orderentry.unique_code = tend_ga.order_entry_id AND tend_ga.approval_status = 0)
        WHERE tend_orderentry.status != '1' ORDER BY tend_orderentry.id DESC;");
      }else if(in_array($_SESSION['ERP_SESS_ID'], array($loi_acess->thstgemp,$loa_acess->thstgemp,$ag_acess->thstgemp,'42'))){
        $query = mysqli_query($con,"SELECT tend_orderentry.*,tend_orderentry.id as iid,tend_orderentry.created_on as cr,tend_loi.*,tend_loa.*,tend_ga.* FROM 
        (((`tend_orderentry` LEFT JOIN tend_loi ON tend_orderentry.unique_code = tend_loi.order_entry_id AND tend_loi.status_loi = 1) 
        LEFT JOIN tend_loa ON tend_orderentry.unique_code = tend_loa.order_entry_id AND tend_loa.status = 1)
        LEFT JOIN tend_ga ON tend_orderentry.unique_code = tend_ga.order_entry_id AND tend_ga.approval_status = 1)
        WHERE tend_orderentry.status != '1' ORDER BY tend_orderentry.id DESC;");
      }

      // $query = mysqli_query($con,"SELECT x.* FROM `tend_orderentry` x ORDER BY x.`created_on` DESC"); 
 
      // echo 'qryCheck :- '.$_SESSION['ERP_SESS_ID']."----".$loi_acess->thstgemp.", ".$loa_acess->thstgemp.", ".$ag_acess->thstgemp;

      $i=1;
      while($fetch=mysqli_fetch_object($query))
      {
        // *******getOrderEntryApproverFn Start
        $loi_approver = "$loi_acess->frstgemp|$loi_acess->scstgemp|$loi_acess->thstgemp";
        $loa_approver = "$loa_acess->frstgemp|$loa_acess->scstgemp|$loa_acess->thstgemp";
        $ag_approver = "$ag_acess->frstgemp|$ag_acess->scstgemp|$ag_acess->thstgemp";
        $approverName = getOrderEntryApproverFn($con,$loi_approver,$loa_approver,$ag_approver);
        $loi_user = $approverName[0]['loiAprvr'];
        $loi_user_a = explode('|',$loi_user);
        $loi_1st = $loi_user_a[0];
        $loi_2nd = $loi_user_a[1];
        $loi_3rd = $loi_user_a[2];
        $loa_user = $approverName[0]['loaAprvr'];
        $loa_user_a = explode('|',$loa_user);
        $loa_1st = $loa_user_a[0];
        $loa_2nd = $loa_user_a[1];
        $loa_3rd = $loa_user_a[2];
        $ag_user = $approverName[0]['agAprvr'];
        $ag_user_a = explode('|',$ag_user);
        $ag_1st = $ag_user_a[0];
        $ag_2nd = $ag_user_a[1];
        $ag_3rd = $ag_user_a[2];
        // *******getOrderEntryApproverFn End
?>
                     
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $fetch->tndrnum; ?></td>
        <td>
        <?php $old = $fetch->wrkordr;
          $query_loi = mysqli_query($con, "SELECT * FROM `tend_loi` WHERE `order_entry_id` = '$fetch->unique_code'");
          $loi_count = mysqli_num_rows($query_loi);
          if($loi_count != 0){
            $loi=mysqli_fetch_object($query_loi);
            $loi_no = $loi->loi_no;
          }else{
            $loi_no = '';
          }
          $query_loa = mysqli_query($con, "SELECT * FROM `tend_loa` WHERE `order_entry_id` = '$fetch->unique_code'");
          $loa_count = mysqli_num_rows($query_loa);
          if($loa_count != 0){
            $loa=mysqli_fetch_object($query_loa);
            $loa_no = $loa->loa_no;
          }else{
            $loa_no = '';
          }
          $query_ga = mysqli_query($con, "SELECT * FROM `tend_ga` WHERE `order_entry_id` = '$fetch->unique_code'");
          $ga_count = mysqli_num_rows($query_ga);
          if($ga_count != 0){
            $ga=mysqli_fetch_object($query_ga);
            $ag_no = $ga->agreement_latter;
          }else{
            $ag_no = '';
          }
          echo "$old $loi_no/$loa_no/$ag_no";
        ?>
        </td>
        <td><?php echo $fetch->created_on; ?></td>
        <td nowrap>
        <?php
          if($fetch->preparedby ==0){
            echo "NA";
          } else{
            $creatby=$fetch->preparedby;
            $crtqr=mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id='$creatby'");
            $fetct= mysqli_fetch_object($crtqr);
            echo $fetct->fullname;
          }
        ?>
        </td>
        <td>
        <?php
        $query_main = mysqli_query($con, "SELECT * FROM `tend_orderentry` WHERE `unique_code` = '$fetch->unique_code'");
        $query_main_data = mysqli_fetch_object($query_main);
        if(($query_main_data->status) == '1'){
          echo "<b style='color:#54c502;text-align:center;'>All Stage approved Done</b>";
        }else if(($query_main_data->status) == '0'){
          $query_loi = mysqli_query($con, "SELECT * FROM `tend_loi` WHERE `order_entry_id` = '$fetch->unique_code'");
          $loi_count = mysqli_num_rows($query_loi);
          if($loi_count != 0){
            $loi=mysqli_fetch_object($query_loi);
            $loi_status = $loi->status_loi;
            if($loi_status == 0){
              echo "<b style='color:#ec0606;text-align:center;'>LOI first Stage Approve Pending with <span style='color: #751a1a;'>".$loi_1st." & ".$loi_2nd."</span></b>";
            }else if($loi_status == 1){
              echo "<b style='color:#3c06ec;text-align:center;'>LOI Second Stage Approve Pending with <span style='color: #751a1a;'>".$loi_3rd."</span></b>";
            }else if($loi_status == 2){
              echo "<b style='color:#bd7e06;text-align:center;'>LOI All Stage Approved.</b>";
            }
        //  else if($loi_status == 3){
        //  echo "<b style='color:#54c502;text-align:center;'>LOI All Stage Approved</b>";
        //  }
            else if($loi_status == 4){
            echo "<b style='color:red;text-align:center;'>LOI Rejected</b>";
            }
          }
        ?>
          <br>
        <?php
          $query_loa = mysqli_query($con, "SELECT * FROM `tend_loa` WHERE `order_entry_id` = '$fetch->unique_code'");
          $loa_count = mysqli_num_rows($query_loa);
          if($loa_count != 0){
            $loa=mysqli_fetch_object($query_loa);
            $loa_status = $loa->status;
            if($loa_status == 0){
              echo "<b style='color:#ec0606;text-align:center;'>LOA first Stage Approve Pending with <span style='color: #751a1a;'>".$loa_1st." & ".$loa_2nd."</span></b>";
            }else if($loa_status == 1){
              echo "<b style='color:#3c06ec;text-align:center;'>LOA Second Stage Approve Pending with <span style='color: #751a1a;'>".$loa_3rd."</span></b>";
            }else if($loa_status == 2){
              echo "<b style='color:#bd7e06;text-align:center;'>LOA All Stage Approved.</b>";
            }
          //  else if($loa_status == 3){
          //  echo "<b style='color:#54c502;text-align:center;'>LOA All Stage Approved.</b>";
          //  }
            else if($loa_status == 4){
              echo "<b style='color:red;text-align:center;'>LOA Rejected.</b>";
            }
          }
        ?>
          <br>
        <?php
          $query_ga = mysqli_query($con, "SELECT * FROM `tend_ga` WHERE `order_entry_id` = '$fetch->unique_code'");
          $ga_count = mysqli_num_rows($query_ga);
          if($ga_count != 0){
            $ga=mysqli_fetch_object($query_ga);
            $ga_status = $ga->approval_status;
            if($ga_status == 0){
              echo "<b style='color:#ec0606;text-align:center;'>AGREEMENT first Stage Approve Pending with <span style='color: #751a1a;'>".$ag_1st." & ".$ag_2nd."</span></b>";
            }else if($ga_status == 1){
              echo "<b style='color:#3c06ec;text-align:center;'>AGREEMENT Second Stage Approve Pending with <span style='color: #751a1a;'>".$ag_3rd."</span></b>";
            }else if($ga_status == 2){
              echo "<b style='color:#bd7e06;text-align:center;'>AGREEMENT All Stage Approved.</b>";
            }
          //  else if($ga_status == 3){
          //  echo "<b style='color:#54c502;text-align:center;'>AGREEMENT All Stage Approved.</b>";
          //  }
            else if($ga_status == 4){
              echo "<b style='color:red;text-align:center;'>AGREEMENT Rejected.</b>";
            }
          }
        }
        ?>
        </td>
        <td>
          <a href="<?php echo SITE_URL; ?>/basic/approvals/tender/vworderentry_new.php?id=<?php echo $fetch->iid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

<?php

// $status_acess_loi = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry LOI'");
// $loi_acess=mysqli_fetch_object($status_acess_loi);
// $status_acess_loa = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry LOA'");
// $loa_acess=mysqli_fetch_object($status_acess_loa);
// $status_acess_ga = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry Agreement'");
// $ag_acess=mysqli_fetch_object($status_acess_ga);

$query_loi = mysqli_query($con, "SELECT * FROM `tend_loi` WHERE `order_entry_id` = '$fetch->unique_code'");
$loi_count = mysqli_num_rows($query_loi);
if($loi_count != 0){
$loi=mysqli_fetch_object($query_loi);
$loi_status = $loi->status_loi;
}else{
  $loi_no = '';
}
$query_loa = mysqli_query($con, "SELECT * FROM `tend_loa` WHERE `order_entry_id` = '$fetch->unique_code'");
$loa_count = mysqli_num_rows($query_loa);
if($loa_count != 0){
  $loa=mysqli_fetch_object($query_loa);
  $loa_status = $loa->status;
}else{
  $loa_no = '';
}
$query_ga = mysqli_query($con, "SELECT * FROM `tend_ga` WHERE `order_entry_id` = '$fetch->unique_code'");
$ga_count = mysqli_num_rows($query_ga);
if($ga_count != 0){
$ga=mysqli_fetch_object($query_ga);
$ag_status = $ga->approval_status;
}else{
  $ag_no = '';
}
?>
 <!-- LOI START -->
<?php
  if($loi_count != 0){
    if($loi_status == 0){
      // if(in_array($_SESSION['ERP_SESS_ID'], array($loi_acess->frstgemp,$loi_acess->scstgemp,$loa_acess->frstgemp,$loa_acess->scstgemp,$ag_acess->frstgemp,$ag_acess->scstgemp))){
      if(in_array($_SESSION['ERP_SESS_ID'], array($loi_acess->frstgemp,$loi_acess->scstgemp))){
  ?>
      <!-- <input type="hidden" id="unik_id" value="1"> -->
      <!-- <button class="btn btn-warning btn-xs" data-title="1" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "approve_loi(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-type="<?php //echo $fetch->unique_code; ?>" data-title="4" onclick = "reject_loi(this)">Reject</button> -->
  <?php
      }
    } else if($loi_status == 1){
      if(in_array($_SESSION['ERP_SESS_ID'], array($loi_acess->thstgemp))){
  ?>
      <!-- <input type="hidden" id="unik_id" value=""> -->
      <!-- <button class="btn btn-success btn-xs" data-title ="2" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "approve_loi(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-type="<?php //echo $fetch->unique_code; ?>" data-title ="4" onclick = "reject_loi(this)">Reject</button> -->
<?php
      }
    }
  }
?>
<!-- LOI END -->

<!-- LOA START -->
<?php
  if($loi_count == 0 && $loa_count != 0){
    if($loa_status == 0){
      if(in_array($_SESSION['ERP_SESS_ID'], array($loa_acess->frstgemp,$loa_acess->scstgemp))){
    ?>
        <!-- <input type="hidden" id="unik_id" value=""> -->
        <!-- <button class="btn btn-warning btn-xs" data-title="1"  data-type="<?php //echo $fetch->unique_code; ?>" onclick = "approve_loa(this)">Approve</button>
        <button class="btn btn-danger btn-xs" data-type="<?php //echo $fetch->unique_code; ?>" data-title="4" onclick = "reject_loa(this)">Reject</button> -->
<?php
      }
    } else if($loa_status == 1){
      if(in_array($_SESSION['ERP_SESS_ID'], array($loa_acess->thstgemp))){
?>
        <!-- <input type="hidden" id="unik_id" value="<?php //echo $fetch->unique_code; ?>"> -->
        <!-- <button class="btn btn-success btn-xs" data-title="2" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "approve_loa(this)">Approve</button>
        <button class="btn btn-danger btn-xs" data-type="<?php //echo $fetch->unique_code; ?>" data-title="4" onclick = "reject_loa(this)">Reject</button> -->
<?php
      }
    } 
  }
?>
<?php
  if($loi_count != 0 && $loa_count != 0 && $loi_status == 2){
    if($loa_status == 0){
      if(in_array($_SESSION['ERP_SESS_ID'], array($loa_acess->frstgemp,$loa_acess->scstgemp))){
?>
        <!-- <input type="hidden" id="unik_id" value="<?php //echo $fetch->unique_code; ?>"> -->
        <!-- <button class="btn btn-warning btn-xs" data-title="1" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "approve_loa(this)">Approve</button>
        <button class="btn btn-danger btn-xs" data-title="4" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "reject_loa(this)">Reject</button> -->
<?php
      }
    }else if($loa_status == 1){
      if(in_array($_SESSION['ERP_SESS_ID'], array($loa_acess->thstgemp))){
?>
        <!-- <input type="hidden" id="unik_id" value="<?php //echo $fetch->unique_code; ?>"> -->
        <!-- <button class="btn btn-success btn-xs" data-title="2" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "approve_loa(this)">Approve</button>
        <button class="btn btn-danger btn-xs" data-title="4" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "reject_loa(this)">Reject</button> -->
<?php
      }
    }
  }
?>
<!-- LOA END -->

<!-- AG START -->
<?php
if($loi_count == 0 && $loa_count == 0 && $ga_count != 0){
  if($ag_status == 0){
    if(in_array($_SESSION['ERP_SESS_ID'], array($ag_acess->frstgemp,$ag_acess->scstgemp))){
?>
      <!-- <input type="hidden" id="unik_id" value="<?php //echo $fetch->unique_code; ?>"> -->
      <!-- <button class="btn btn-warning btn-xs" data-title="1" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "approve_ga(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-title="4" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "reject_ga(this)">Reject</button> -->
<?php
    }
  } else if($ag_status == 1){
    if(in_array($_SESSION['ERP_SESS_ID'], array($ag_acess->thstgemp))){
?>
      <!-- <input type="hidden" id="unik_id" value="<?php //echo $fetch->unique_code; ?>"> -->
      <!-- <button class="btn btn-success btn-xs" data-title="2" data-type="<?php// echo $fetch->unique_code; ?>" onclick = "approve_ga(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-title="4" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "reject_ga(this)">Reject</button> -->
<?php
    }
  }
}
?>
<?php
if($loa_count != 0 && $ga_count != 0 && $loa_status == 2){
  if($ag_status == 0){
    if(in_array($_SESSION['ERP_SESS_ID'], array($ag_acess->frstgemp,$ag_acess->scstgemp))){
?>
      <!-- <input type="hidden" id="unik_id" value="<?php //echo $fetch->unique_code; ?>"> -->
      <!-- <button class="btn btn-warning btn-xs" data-title="1" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "approve_ga(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-title="4" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "reject_ga(this)">Reject</button> -->
<?php
    }
  } else if($ag_status == 1){
    if(in_array($_SESSION['ERP_SESS_ID'], array($ag_acess->thstgemp))){
?>
      <!-- <input type="hidden" id="unik_id" value="<?php //echo $fetch->unique_code; ?>"> -->
      <!-- <button class="btn btn-success btn-xs" data-title="2" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "approve_ga(this)">Approve</button>
      <button class="btn btn-danger btn-xs" data-title="4" data-type="<?php //echo $fetch->unique_code; ?>" onclick = "reject_ga(this)">Reject</button> -->
<?php
    }
  }
}
?>
<!-- AG END -->
        </td>        
      </tr>
<?php
    $i++;
}
?>

			
                                        </tbody>

                                        </table>
                                  

                                   <script>    

function approve_loi(id)

{
    
if (confirm('Are you sure you want to Approve this?')) {
var unik_id = id.getAttribute('data-type');
var approve_data = id.getAttribute('data-title');
var stage = 'loi';
console.log(unik_id+', '+approve_data+', '+stage);
return false;
$.ajax({

url:"tender/aprove_order_entry.php",

data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
type:'POST',
success:function(response) {
    console.log(response);
window.location.reload();
}

});

}           

} 

</script>
<script>    

function approve_loa(id)

{
    
    if (confirm('Are you sure you want to Approve this LOA?')) {
      var unik_id = id.getAttribute('data-type');
var approve_data = id.getAttribute('data-title')
var stage = 'loa';
$.ajax({

url:"tender/aprove_order_entry.php",

data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}           

} 

</script>

<script>    

function approve_ga(id)

{
    
    if (confirm('Are you sure you want to Approve this?')) {
      var unik_id = id.getAttribute('data-type');
var approve_data = id.getAttribute('data-title')
var stage = 'ga';
$.ajax({

url:"tender/aprove_order_entry.php",

data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}           

} 

</script>




<script>    

function reject_loi(id)

{
    
    if (confirm('Are you sure you want to Reject this?')) {
      var unik_id = id.getAttribute('data-type');
var approve_data = id.getAttribute('data-title')
var stage = 'loi';
$.ajax({

url:"tender/reject_order_entry.php",

data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}           

} 

</script>
<script>    

function reject_loa(id)

{
    
    if (confirm('Are you sure you want to Reject this?')) {
      var unik_id = id.getAttribute('data-type');
var approve_data = id.getAttribute('data-title')
var stage = 'loa';
$.ajax({

url:"tender/reject_order_entry.php",

data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}           

} 

</script>

<script>    

function reject_ga(id)

{
    
    if (confirm('Are you sure you want to Reject this?')) {
      var unik_id = id.getAttribute('data-type');
var approve_data = id.getAttribute('data-title')
var stage = 'ga';
$.ajax({

url:"tender/reject_order_entry.php",

data:{approve_data : approve_data,unik_id:unik_id,stage : stage},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}           

} 

</script>


    <!-- 
            ::Page Nomenclature::

            # Module Name: HR(Pending Approvel)
            # Page Name: jobdes_1.php
            # About Page: 
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-11-23

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: hr_jd_action_msg,hr_job_description
        -->