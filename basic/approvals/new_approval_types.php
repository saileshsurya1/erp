<?php include("../config.php"); ?>
<?php include_once('conditionsformatrix.php'); ?>
<?php include_once('functions.php'); ?>
<!--hold-->
<?php include_once('master_functions.php'); ?>
<!--hold-->
<!--intimation-->
<?php include_once('master_intimation_functions.php'); ?>
<!--intimation-->
<?php include_once('../../download_right_function.php'); ?>
<?php include_once('../../approvalmatrixfunction.php'); ?>

<?php 
  if (isset($_POST['aprvtyps'])) {
    $aprvtyp = mysqli_real_escape_string($con, $_POST['aprvtyps']);
    $module = mysqli_real_escape_string($con, $_POST['module']);
?>
  
  <div class="tab-pane" id="<?php echo $aprvtyp; ?>">
    <ul class="nav nav-pills">
      <!-- Finance Section -->
     <?php
      if($aprvtyp == "dwld_right") { 
      $dwnld_access_sql=mysqli_query($con,"SELECT * FROM module_download_access GROUP BY appr_menu_id");
      if(mysqli_num_rows($dwnld_access_sql)>0){
      $d_sl=1;
      While($da_row=mysqli_fetch_object($dwnld_access_sql)){
      $menu_id=$da_row->appr_menu_id;

      $mstr_menu_sql=mysqli_query($con,"SELECT * FROM master_menu WHERE id='$menu_id'");
      $mstr_menu_row=mysqli_fetch_object($mstr_menu_sql);
      ?>
      <li class="download_pend<?php echo $d_sl;?>" data-id=""><a href="#download_pend<?php echo $d_sl;?>" class="btn-vertical" data-toggle="pill" onclick="getAprvl_daPage1('download_pend<?php echo $d_sl;?>',<?php echo $menu_id;?>)"><span><?php echo $mstr_menu_row->menu_nme;?><span class="badge"><?php if((Totaldwnld_hold($con,$sessionid,$menu_id))>0){ echo Totaldwnld_hold($con,$sessionid,$menu_id);}?></span></span></a></li>
      <?php $d_sl++;}}}?>
     
       <!------------Telecaller Ends Here--------->
    </ul>
  </div>
  <?php
  $_SESSION['types'] = $aprvtyp;
  $_SESSION['module'] = $module;
} ?>

<!-- Fetching of Approval Section (Pages) -->
<script type="text/javascript">

//Added by krushna start
// function setSessiondata_hold(aprvtyp){
//   $.ajax({
//     url:"set_sessiondata_hold.php",
//     data:{aprvtyp:aprvtyp},
//     type:'POST',
//     success:function(result) {
//       var res = $.trim(result);
//       //alert(res);
//       if(res!=''){
//         document.location=res;
//       }
//     }
//   });
// }


function getAprvl_daPage1(aprvtyp,menu_id) {
      //setSessiondata_hold(aprvtyp);
    
    
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/new_pend_appr/collection/download_right_hold.php",
        data:{aprvtyp:aprvtyp,menu_id:menu_id},
        type:'POST',
        success:function(result) {
          var res = $.trim(result);
          
          $("#aprvSection1").html(res);
          //alert("hii");
          // var holist_num=getHoldlist_num(menu_id);
          // if(holist_num>0){
          // getAprvl_daPage1(aprvtyp,menu_id);
          // }
        }
      });
  }

</script> 