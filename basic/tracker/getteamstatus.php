<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
$team_status=$_POST['team_status'];
  $date=date('Y-m-d');
  if($team_status==1)
  {
  $splyqr = mysqli_query($con, "SELECT * FROM `api_user_punchin` v, mstr_emp e WHERE  v.`date`='$date' and e.id=v.user_id  and v.`status`='1'");
  }
  else if($team_status==2)
  {
  $splyqr = mysqli_query($con, "SELECT * FROM `api_user_punchin` v, mstr_emp e,api_user_profile_details p WHERE  v.`date`='$date' and e.id=v.user_id and p.emp_id=e.id and p.`emp_type`='On-field'  ");
  }
  else if($team_status==3)
  {
  $splyqr = mysqli_query($con, "SELECT * FROM `api_user_punchin` v, mstr_emp e,api_user_profile_details p WHERE  v.`date`='$date' and e.id=v.user_id and p.emp_id=e.id and p.`emp_type`='In-office'   ");
  }
  else if($team_status==4)
  {
  $splyqr = mysqli_query($con, "SELECT * FROM `api_user_punchin` v, mstr_emp e WHERE  v.`date`='$date' and e.id=v.user_id and v.`status`='2'  ");
  }
  else if($team_status==5)
  {
    //echo "SELECT * FROM  mstr_emp e WHERE e.id NOT IN (SELECT user_id from api_user_punchin WHERE  `date`='$date' ) ";
  $splyqr = mysqli_query($con, "SELECT * FROM  mstr_emp e WHERE e.id NOT IN (SELECT user_id from api_user_punchin WHERE  `date`='$date' ) ");
  }
  $i=1;
    while($fthst = mysqli_fetch_object($splyqr))
    {
?>
<div class="panel panel-default">
    <div class="panel-heading">
        <h4 class="panel-title">
            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne<?php echo $i ?>"><?php echo $fthst->fullname; ?> <span> <?php if(@$fthst->punch_in){ ?>|Punched-in:<?php echo date('h:i A',strtotime($fthst->punch_in)); ?><span style="float: right;"><?php if($fthst->punch_out!='0000-00-00 00:00:00'){ echo date('h:i A',strtotime($fthst->punch_out)); } } ?></span></span></a>
        </h4>
    </div>
    <div id="collapseOne<?php echo $i ?>" class="panel-collapse collapse">
      <div class="panel-body">
          <?php echo $fthst->punchin_address;  ?> 
       </div>
    </div>
</div>
<?php $i++; } ?>