<?php
require_once('../../auth.php');
 require_once('../../config.php');
if(!empty($_POST['hid'])){
  $hid =$_POST['hid'];
  $resultsr = mysqli_query($con, "SELECT hi_desc FROM hi_tomi_details WHERE hi_id = '$hid' ");
  $fetchpv = mysqli_fetch_object($resultsr);
  $desc = $fetchpv->hi_desc;
  $output .= '<div class="modal-dialog"><div class="modal-content"><div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Modal Header</h4></div><div class="modal-body"><p>'.$desc.'</p></div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div></div></div></div>';
  echo $output;
}

if(isset($_POST['parameter']) && ($_POST['parameter']=='taskdetails')){
  $hid = $_REQUEST['id'];
  $result = mysqli_query($con, "SELECT hi_parentid FROM `hi_tomi_details` WHERE hi_id = '$hid'");
  $fetch = mysqli_fetch_object($result);
  $output = '';
  if(!empty($fetch->hi_parentid)){
    $nhid = $fetch->hi_parentid;
    $resultn = mysqli_query($con, "SELECT hi_key,hi_desc FROM `hi_tomi_details` WHERE hi_id = '$nhid'");
    $fetchn = mysqli_fetch_object($resultn);
    $output.='<div class="modal-dialog"><div class="modal-content"><div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Parent Task</h4></div><div class="modal-body"><table class="table table-hover table-bordered" id="appstage" style="margin-bottom: 0px;" width="100%"><thead><tr><th>Sl.No.</th><th>Hitomi Key</th><th>Description</th></tr></thead><tbody><tr><td>1</td><td>'.$fetchn->hi_key.'</td><td>'.$fetchn->hi_desc.'</td></tr></tbody></table></div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div></div></div>';
  }else{
    $resultn1 = mysqli_query($con, "SELECT hi_key,hi_desc FROM `hi_tomi_details` WHERE hi_parentid = '$hid'");
    if(mysqli_num_rows($resultn1) > 0){
      $output.='<div class="modal-dialog"><div class="modal-content"><div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Sub Task</h4></div><div class="modal-body"><table class="table table-hover table-bordered" id="appstage" style="margin-bottom: 0px;" width="100%"><thead><tr><th>Sl.No.</th><th>Hitomi Key</th><th>Description</th></tr></thead><tbody>';
      while($fetchn1 = mysqli_fetch_object($resultn1)){
      $output.='<tr><td>1</td><td>'.$fetchn1->hi_key.'</td><td>'.$fetchn1->hi_desc.'</td></tr></tbody></table></div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div></div></div>';
      }
    }else{
      $output.='<div class="modal-dialog"><div class="modal-content"><div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button></div><div class="modal-body">No sub tasks Available</div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div></div></div>';
    }
  }
  echo $output;
  }
  ?>

?>
