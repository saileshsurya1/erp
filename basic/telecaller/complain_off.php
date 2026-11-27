<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_GET['p_id'])) // Fetch query w.r.t `id` 
{
$p_id = $_GET['p_id'];
}
?>
<?php
if(isset($_GET['sub_id'])) // Fetch query w.r.t `id`  
{
$sub_id = $_GET['sub_id'];
}
?>

<?php
if(isset($_GET['off_id'])) // Fetch query w.r.t `id` 
{
$off_id = $_GET['off_id'];
}
?>
<?php
if(isset($_GET['issue_check'])) // Fetch query w.r.t `id` 
{
$issue_check = $_GET['issue_check'];
}
?>
<?php
if(isset($_GET['date'])) // Fetch query w.r.t `id` 
{
$date = $_GET['date'];
}
?>
<?php
if(isset($_GET['comment'])) // Fetch query w.r.t `id` 
{
$comment = $_GET['comment'];
}
?>
<?php
if(isset($_GET['date_nxt'])) // Fetch query w.r.t `id` 
{
$date_nxt = $_GET['date_nxt'];
}
?>
<?php
if((isset($issue_check))){
$data_com = mysqli_query($con,"SELECT * FROM main_complaints WHERE id = $issue_check AND status = '0'");
$data_check = mysqli_num_rows($data_com);
}
?>
<?php
$query = mysqli_query($con , "SELECT main_officer_contact.*,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
prj_state.id as s_id,prj_district.id as d_id,prj_block.id as b_id,prj_gpanchayat.id as g_id,prj_village.id as v_id,prj_habitat.habitatname

FROM
((((((`main_officer_contact`
LEFT JOIN prj_state ON main_officer_contact.state_id = prj_state.id)
LEFT JOIN prj_district ON main_officer_contact.dist_id = prj_district.id)
LEFT JOIN prj_block ON main_officer_contact.block_id = prj_block.id)
LEFT JOIN prj_gpanchayat ON main_officer_contact.gp_id = prj_gpanchayat.id)
LEFT JOIN prj_village ON main_officer_contact.vill_id = prj_village.id)
LEFT JOIN prj_habitat ON main_officer_contact.habi_id = prj_habitat.id)
WHERE main_officer_contact.project_id = $p_id  AND main_officer_contact.sub_project_id=$sub_id AND main_officer_contact.id = $off_id;");
                 $all_fatch = mysqli_fetch_object($query);

?>

<?php
// if(isset($_POST['usrsbmt']))
// {
// $p_id = $_GET['p_id'];
// $sub_id = $_GET['sub_id'];
// $state = $_POST['sid'];
// $dist = $_POST['did'];
// $block = $_POST['bid'];
// $gp = $_POST['gid'];
// $village = $_POST['vid'];
// $habi = $_POST['hid'];
// $c_contact = $_POST['cuscontact'];
// $complaint = mysqli_real_escape_string($con, $_POST['complaint']);
// $c_type = $_POST['cid'];
// $clsdur = $_POST['clsdur'];
// $created_on = date('Y-m-d H:i:s');
// $inquery = "INSERT INTO `main_register_comp` (`p_id`,`sub_id`, `state_id`, `dist_id`,`block_id`,`gp_id`,`vill_id`,`habi_name`,`ben_id`,`c_contact`,`complain`,`complain_type`,`c_duration`,`create_date`) VALUES 
// ('$p_id', '$sub_id', '$state', '$dist','$block','$gp','$village','$habi','$ben_id','$c_contact','$complaint','$c_type','$clsdur','$created_on')";

// $newsql = mysqli_query($con, $inquery);
// $last_id= mysqli_insert_id($con);

// $num_results = count($_POST['cmplnt_assignedto']);
// for($i = 0; $i < $num_results; $i++) {
//   $id_c = $last_id;
//   $cmplnt_assignedto = $_POST['cmplnt_assignedto'][$i];
//   $inquery = "INSERT INTO `main_complain_assign` (`main_register_comp_id`,`user`, `date`) VALUES ('$id_c', '$cmplnt_assignedto', '$created_on')";

//   $newsql = mysqli_query($con, $inquery);
//   header( 'Location: caller_c.php');
// }


// }


?>
<?php
if(isset($_POST['usrsup']))
{
  $update_id = $_POST['update_id'];
  $token_id = $_POST['token_id'];
  $complaintby_id = $_SESSION['ERP_SESS_ID'];
  $c_contact1 = $_POST['cuscontactup'];
  $complaint1 = mysqli_real_escape_string($con, $_POST['complaintup']);
  $cid1 = $_POST['cidup'];
  $clsdur1 = $_POST['clsdurup'];
  $created_on = date('Y-m-d H:i:s');

$inquery = "UPDATE `main_complaints` SET `cuscontact` = '$c_contact1',`complaint` = '$complaint1',`cid`= '$cid1',`clsdur` = '$clsdur1'
WHERE id = '$update_id' AND status = '0'";
$newsql = mysqli_query($con, $inquery);

$del="DELETE  FROM `main_complaints_assigned_to` WHERE `ticket_number`=".$token_id;
$delsql = mysqli_query($con , $del);


$sqlqry = mysqli_query($con, "INSERT INTO `main_complaints_assigned_to` (`cmplnt_assignedto`, `ticket_number`, `created_on`, `status`) VALUES ('$complaintby_id','$token_id','$created_on', '1')");    

$num_results = count($_POST['cmplnt_assignedto']);

for($i = 0; $i < $num_results; $i++) {
  $cmplnt_assignedto = $_POST['cmplnt_assignedto'][$i];

  $inquery = "INSERT INTO `main_complaints_assigned_to` (`cmplnt_assignedto`,`ticket_number`, `created_on`, `status`) VALUES ('$cmplnt_assignedto', '$token_id', '$created_on', '1')";

  $newsql = mysqli_query($con, $inquery);
}
  // header( 'Location: scheduled_contact_list.php?issue_check='.$update_id.'&p_id='.$p_id.'&sub_id='.$sub_id.'&off_id='.$off_id);
  // header('Location:scheduled_contact_list.php?issue_check='.$update_id.'&p_id='.$p_id.'&sub_id='.$sub_id.'&off_id='.$off_id.'&date='.$date.'&date_nxt='.$date_nxt.'&comment='.$comment);
  echo "<script>window.location.href = 'scheduled_contact_list.php?issue_check=$update_id&p_id=$p_id&sub_id=$sub_id&off_id=$off_id&date=$date&date_nxt=$date_nxt&comment=$comment';</script>";
}


?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  $tktqry = mysqli_query($con, "SELECT * FROM `main_complaints` ORDER BY `id` DESC");
  $trows = mysqli_num_rows($tktqry);
  $pad_length = 5;
  $pad_char = 0;

  if ($trows > 0) {
    $rows = mysqli_fetch_object($tktqry);
    
    $tktnum = $rows->ticket_number;
    $number = explode('_',$tktnum);
    $tktno = $number[1]+1;
 
  $str = str_pad($tktno, $pad_length, $pad_char, STR_PAD_LEFT);
  }
  else {
    $tktno = 1;
    $str = str_pad($tktno, $pad_length, $pad_char, STR_PAD_LEFT);
  }

  if(isset($_POST['usrsbmt'])) // Add query
  {
    $complaintby_id = $_SESSION['ERP_SESS_ID'];
    $complaint_by = $_SESSION['ERP_SESS_FULLNAME'];
    $costcent = $p_id;
    $sub_proj = $sub_id;
    $ticket_number = "SIMAIN_".$str;
    $sid = $_POST['sid'];
    $did = $_POST['did'];
    $bid = $_POST['bid'];
    $gpid = $_POST['gpid'];
    $vid = $_POST['vid'];
    $hid = $_POST['hid'];
    $cuscontact = $_POST['cuscontact'];
    $complaint = mysqli_real_escape_string($con, $_POST['complaint']);
    $cid = $_POST['cid'];
    $clsdur = $_POST['clsdur'];
    $closingdt = $_POST['closedt']; // Complaint Register Date
    $closedt = date("Y-m-d", strtotime($closingdt. ' + '.$clsdur.' days')); // Complaint Closing Date

    $created_on = date('Y-m-d H:i:s');
    
    $insquery = "INSERT INTO `main_complaints` (`complaintby_id`, `complaint_by`, `costcent`, `sub_proj`, `ticket_number`, `sid`, `did`, `bid`, `gpid`, `vid`,`hid`, `cuscontact`, `complaint`,`cid`, `clsdur`, `closedt`, `complaint_status`, `created_on`, `status`) VALUES ('$complaintby_id', '$complaint_by', '$costcent','$sub_proj', '$ticket_number', '$sid', '$did', '$bid', '$gpid', '$vid','$hid', '$cuscontact', '$complaint','$cid', '$clsdur', '$closedt', '1', '$created_on', '0')";

    $sql = mysqli_query($con, $insquery); 
    $last_id= mysqli_insert_id($con);
    if ($insquery) { 
  
    $sqlqry = mysqli_query($con, "INSERT INTO `main_complaints_assigned_to` (`cmplnt_assignedto`, `ticket_number`, `created_on`, `status`) VALUES ('$complaintby_id','$ticket_number','$created_on', '1')");    

      $num_results = count($_POST['cmplnt_assignedto']);

      for($i = 0; $i < $num_results; $i++) {
        $cmplnt_assignedto = $_POST['cmplnt_assignedto'][$i];

        $inquery = "INSERT INTO `main_complaints_assigned_to` (`cmplnt_assignedto`,`ticket_number`, `created_on`, `status`) VALUES ('$cmplnt_assignedto', '$ticket_number', '$created_on', '1')";

        $newsql = mysqli_query($con, $inquery);
        echo "<script>window.location.href = 'scheduled_contact_list.php?issue_check=$last_id&p_id=$p_id&sub_id=$sub_id&off_id=$off_id&date=$date&date_nxt=$date_nxt&comment=$comment';</script>";
        // header( 'Location: scheduled_contact_list.php?issue_check='.$last_id.'&p_id='.$p_id.'&sub_id='.$sub_id.'&off_id='.$off_id);
        // header('Location:scheduled_contact_list.php?issue_check='.$last_id.'&p_id='.$p_id.'&sub_id='.$sub_id.'&off_id='.$off_id.'&date='.$date.'&date_nxt='.$date_nxt.'&comment='.$comment);
// print_r($inquery);
// die();
        if ($newsql) {
          $msg = "<p style='color:#1578a5;'><strong>Complaint has been registered Successfully</strong></p>";
        }

        else {
          $msg = "<p style='color:#1578a5;'><strong>Complaint can't be registered</strong></p>";
        }
      }
    }

    else {
      $msg = "<p style='color:#1578a5;'><strong>Your complaint is already registered.</strong></p>";
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Register A Complaint : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
    
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>

 <script>
  // Form Validation
  $(document).ready(function(){
    
    $("#usrsbmt").click(function(){
      
      var project = $("#project").val();
      var sub_proj = $("#sub_proj").val();
      var sid = $("#sid").val();
      var did = $("#did").val();
      // var bid = $("#bid").val();
      // var gid = $("#gid").val();
      // var vid = $("#vid").val();
      // var hid = $("#hid").val();
      var cuscontact = $("#cuscontact").val();
      var complaint = $("#complaint").val();
      var clsdur = $("#clsdur").val();
      var cmplnt_assignedto = $("cmplnt_assignedto").val();
      var cmplnt_contno = $("cmplnt_contno").val();

      // Checking for Blank Fields.
      var numbers = /^[0-9]+\.?[0-9]*$/;

      if( project ==''){
        $('#project').css("border","2px solid #ec1313");
        alert("Select The Project The Complaint Belongs To");
        $('#project').focus();
        return false;
      }
     else if( sub_proj ==''){
        $('#project').css("border","1px solid #D3D3D3");

        $('#sub_proj').css("border","2px solid #ec1313");
        alert("Select Subproject");
        $('#sub_proj').focus();
        return false;
      }
      else if( sid ==''){
        $('#project,#sub_proj').css("border","1px solid #D3D3D3");

        $('#sid').css("border","2px solid #ec1313");
        alert("Select State");
        $('#sid').focus();
        return false;
      }

      else if( did ==''){
        $('#project,#sub_proj, #sid').css("border","1px solid #D3D3D3");

        $('#did').css("border","2px solid #ec1313");
        alert("Select District");
        $('#did').focus();
        return false;
      }

      else if( bid == ''){
        $('#project, #sid, #did').css("border","1px solid #D3D3D3");

        $('#bid').css("border","2px solid #ec1313");
        alert("Select Block");
        $('#bid').focus();
        return false;
      }

      else if( gid ==''){
        $('#project, #sid, #did, #bid').css("border","1px solid #D3D3D3");

        $('#gid').css("border","2px solid #ec1313");
        alert("Select Gram Panchayat");
        $('#gid').focus();
        return false;
      }

      else if( vid ==''){
        $('#project, #sid, #did, #bid, #gid').css("border","1px solid #D3D3D3");

        $('#vid').css("border","2px solid #ec1313");
        alert("Select Village");
        $('#vid').focus();
        return false;
      }
     else if( hid ==''){
        $('#project, #sid, #did, #bid, #gid ,#vid').css("border","1px solid #D3D3D3");

        $('#hid').css("border","2px solid #ec1313");
        alert("Select Habitat");
        $('#hid').focus();
        return false;
      }
      else if( cuscontact ==''){
        $('#project, #sid, #did, #bid, #gid, #vid,#hid').css("border","1px solid #D3D3D3");

        $('#cuscontact').css("border","2px solid #ec1313");
        alert("Provide Customer's Contact Number Who Lodged The Complain");
        $('#cuscontact').focus();
        return false;
      }

      else if (!cuscontact.match(numbers)) {
        $('#cuscontact').css("border","2px solid #ec1313");
        alert("Provide The Correct Contact Number");
        $('#cuscontact').focus();
        return false;
      }

      else if ( complaint =='') {
        $('#project, #sid, #did, #bid, #gid, #vid,#hid, #cuscontact').css("border","1px solid #D3D3D3");

        $('#complaint').css("border","2px solid #ec1313");
        alert("Briefly Mention About The Complain");
        $('#complaint').focus();
        return false;
      }

      else if ( clsdur == '') {
        $('#project, #sid, #did, #bid, #gid, #vid,#hid, #cuscontact, #complaint').css("border","1px solid #D3D3D3");

        $('#clsdur').css("border","2px solid #ec1313");
        alert("Mention The Deadline Or Closing Duration of This Complaint");
        $('#clsdur').focus();
        return false;
      }

      else if (!clsdur.match(numbers)) {
        $('#clsdur').css("border","2px solid #ec1313");
        alert("Provide The Duration In Number Format");
        $('#clsdur').focus();
        return false;
      }

      else if ( cmplnt_assignedto =='') {
        $('#project, #sid, #did, #bid, #gid, #vid,#hid, #cuscontact, #complaint, #clsdur').css("border","1px solid #D3D3D3");

        $('#cmplnt_assignedto').css("border","2px solid #ec1313");
        alert("Assign The Complaint To The Supervisors");
        $('#cmplnt_assignedto').focus();
        return false;
      }

      else {
        return true;
      }

    });
  });

</script>



<script>
  // Form Validation
  $(document).ready(function(){
    
    $("#usrsup").click(function(){
      
      var project = $("#project").val();
      var sub_proj = $("#sub_proj").val();
      var sid = $("#sid").val();
      var did = $("#did").val();
      // var bid = $("#bid").val();
      // var gid = $("#gid").val();
      // var vid = $("#vid").val();
      // var hid = $("#hid").val();
      var cuscontact = $("#cuscontactup").val();
      var complaint = $("#complaintup").val();
      var clsdur = $("#clsdurup").val();
      var cmplnt_assignedto = $("cmplnt_assignedto").val();
      var cmplnt_contno = $("cmplnt_contno").val();

      // Checking for Blank Fields.
      var numbers = /^[0-9]+\.?[0-9]*$/;

      if( project ==''){
        $('#project').css("border","2px solid #ec1313");
        alert("Select The Project The Complaint Belongs To");
        $('#project').focus();
        return false;
      }
     else if( sub_proj ==''){
        $('#project').css("border","1px solid #D3D3D3");

        $('#sub_proj').css("border","2px solid #ec1313");
        alert("Select Subproject");
        $('#sub_proj').focus();
        return false;
      }
      else if( sid ==''){
        $('#project,#sub_proj').css("border","1px solid #D3D3D3");

        $('#sid').css("border","2px solid #ec1313");
        alert("Select State");
        $('#sid').focus();
        return false;
      }

      else if( did ==''){
        $('#project,#sub_proj, #sid').css("border","1px solid #D3D3D3");

        $('#did').css("border","2px solid #ec1313");
        alert("Select District");
        $('#did').focus();
        return false;
      }

      else if( bid == ''){
        $('#project, #sid, #did').css("border","1px solid #D3D3D3");

        $('#bid').css("border","2px solid #ec1313");
        alert("Select Block");
        $('#bid').focus();
        return false;
      }

      else if( gid ==''){
        $('#project, #sid, #did, #bid').css("border","1px solid #D3D3D3");

        $('#gid').css("border","2px solid #ec1313");
        alert("Select Gram Panchayat");
        $('#gid').focus();
        return false;
      }

      else if( vid ==''){
        $('#project, #sid, #did, #bid, #gid').css("border","1px solid #D3D3D3");

        $('#vid').css("border","2px solid #ec1313");
        alert("Select Village");
        $('#vid').focus();
        return false;
      }
     else if( hid ==''){
        $('#project, #sid, #did, #bid, #gid ,#vid').css("border","1px solid #D3D3D3");

        $('#hid').css("border","2px solid #ec1313");
        alert("Select Habitat");
        $('#hid').focus();
        return false;
      }
      else if( cuscontact ==''){
        $('#project, #sid, #did, #bid, #gid, #vid,#hid').css("border","1px solid #D3D3D3");

        $('#cuscontact').css("border","2px solid #ec1313");
        alert("Provide Customer's Contact Number Who Lodged The Complain");
        $('#cuscontact').focus();
        return false;
      }

      else if (!cuscontact.match(numbers)) {
        $('#cuscontact').css("border","2px solid #ec1313");
        alert("Provide The Correct Contact Number");
        $('#cuscontact').focus();
        return false;
      }

      else if ( complaint =='') {
        $('#project, #sid, #did, #bid, #gid, #vid,#hid, #cuscontact').css("border","1px solid #D3D3D3");

        $('#complaint').css("border","2px solid #ec1313");
        alert("Briefly Mention About The Complain");
        $('#complaint').focus();
        return false;
      }

      else if ( clsdur == '') {
        $('#project, #sid, #did, #bid, #gid, #vid,#hid, #cuscontact, #complaint').css("border","1px solid #D3D3D3");

        $('#clsdur').css("border","2px solid #ec1313");
        alert("Mention The Deadline Or Closing Duration of This Complaint");
        $('#clsdur').focus();
        return false;
      }

      else if (!clsdur.match(numbers)) {
        $('#clsdur').css("border","2px solid #ec1313");
        alert("Provide The Duration In Number Format");
        $('#clsdur').focus();
        return false;
      }

      else if ( cmplnt_assignedto =='') {
        $('#project, #sid, #did, #bid, #gid, #vid,#hid, #cuscontact, #complaint, #clsdur').css("border","1px solid #D3D3D3");

        $('#cmplnt_assignedto').css("border","2px solid #ec1313");
        alert("Assign The Complaint To The Supervisors");
        $('#cmplnt_assignedto').focus();
        return false;
      }

      else {
        return true;
      }

    });
  });

</script>

<script type="text/javascript">
  $(document).ready(function() {
    var maxfields = 10; //Maximum input boxes allowed
    var wrapper = $(".assignComplaint"); //Fields wrapper
    var addbtn = $(".Add"); //Add button ID
   
    var i = 1; //initlal text box count
    $(addbtn).click(function(e){ //on add input button click
      e.preventDefault();
      if(i < maxfields){ //max input box allowed
        i++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-5"><div class="form-group"><label for="cmplnt_assignedto">Select User</label><select class="form-control" name="cmplnt_assignedto[]" id="cmplnt_assignedto"><option value="">------ SELECT ------</option><?php $qry = "SELECT DISTINCT p.*,v.department_id FROM mstr_emp p LEFT JOIN hr_employee_service_register v ON p.fullname=v.emp_name OR v.emp_name=p.id WHERE v.department_id='7' AND p.status='1' order by `fullname` ASC "; $fqry = mysqli_query($con, $qry); WHILE ($getqry = mysqli_fetch_object($fqry)) { echo '<option value="'. $getqry->id . '">' . $getqry->fullname .'('.$getqry->contact.')</option>'; }?></select></div></div><label>Action</label><br><button class="btn btn-danger remove_user">Remove</button></div>'); //add input box
      }
    });

    $(wrapper).on("click",".remove_user", function(e){ //user click on remove text
      e.preventDefault();
      $(this).parent('#append').remove();
      i--;
    });
  });
</script>

    </head>
    <body>

        <div id="wrapper">

          <!-- Navigation -->
          <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">   
            <?php require_once('../header.php'); // include Header Portion ?>                 
            <?php require_once('../menu.php'); // include Menu Portion ?>              
          </nav>

            <div id="page-wrapper">
              <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header">Register A Complaint</h4>
                </div>
                <!-- /.col-lg-12 -->
              </div>
              <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
                <span style="float:right;">
                <?php if(isset($issue_check) == ''){ ?>
                  <a href="scheduled_contact_list.php?&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&off_id=<?php echo $off_id; ?>"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button></a>
               <?php } ?>
               
              
              </span>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
          
            <!-- START OF WORKING-PROJECT -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Complaint Under Project:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-6">
                  <div class="form-group">
                      <label for="project">Project</label>
                      <?php
                      $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             ?>
                      <input type="text"  name="costcent" id="project" value="<?php echo $f_prj_name->pname;?>" class="form-control" disabled>
                  </div>
                </div>
                <div class="col-lg-6">  
                <div class="form-group" id="sub" > 
                  <label for="sub_project">Sub Project</label>
                  <?php
                  $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'AND status='1'");

                  $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                  
                  ?>
                  <input type="text"  name="sub_proj" id="sub_proj" value="<?php echo $f_subprj_name->spname;?>" class="form-control" disabled>
                 
                </div>
              </div>
              </div>
            </fieldset>
            <!-- END OF WORKING-PROJECT -->

            <!-- START OF SITE-DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Site Details Related To Complaint:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="sname">State</label>
                      <!-- <select name="sid" id="sid" class="form-control" disabled>
                        <option value="<?php echo $all_fatch->s_id;?>"><?php echo $all_fatch->sname;?></option>
                      </select> -->
                      <input type="text" value="<?php echo $all_fatch->sname;?>" class="form-control" disabled>
                      <input type="hidden"  name="sid" id="sid" value="<?php echo $all_fatch->s_id;?>" class="form-control">

                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="dname">District</label>
                      <!-- <select name="did" id="did" class="form-control" disabled>
                        <option value="<?php echo $all_fatch->d_id;?>"><?php echo $all_fatch->distname;?></option>
                      </select> -->
                      <input type="text"   value="<?php echo $all_fatch->distname;?>" class="form-control" disabled>
                      <input type="hidden"  name="did" id="did" value="<?php echo $all_fatch->d_id;?>" class="form-control" >
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="bname">Block</label>
                      <!-- <select name="bid" id="bid" class="form-control" disabled>
                        <option value="<?php echo $all_fatch->b_id;?>"><?php echo $all_fatch->blockname;?></option>
                      </select> -->
                      <input type="text" value="<?php echo $all_fatch->blockname;?>" class="form-control" disabled>
                      <input type="hidden" name="bid" id="bid" value="<?php echo $all_fatch->b_id;?>" class="form-control" >
                  </div>
                </div>
                
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="gpname">Gram Panchayat</label>
                    <!-- <select name="gpid" id="gid" class="form-control" disabled>
                      <option value="<?php echo $all_fatch->g_id;?>"><?php echo $all_fatch->gpname;?></option>
                    </select> -->
                    <input type="text" value="<?php echo $all_fatch->gpname;?>" class="form-control" disabled>
                    <input type="hidden" name="gpid" id="gid" value="<?php echo $all_fatch->g_id;?>" class="form-control" >
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="vname">Village</label>
                    <!-- <select name="vid" id="vid" class="form-control" disabled>
                      <option value="<?php echo $all_fatch->v_id;?>"><?php echo $all_fatch->villagename;?></option>
                    </select> -->
                    <input type="text" value="<?php echo $all_fatch->villagename;?>" class="form-control" disabled>
                    <input type="hidden" name="vid" id="vid" value="<?php echo $all_fatch->v_id;?>" class="form-control" >
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="hname">Habitat</label>
                    <!-- <select name="hid" id="hid" class="form-control" required>
                      <option value="">--No Data--</option>
                    </select> -->
                    <input type="text"  value="<?php echo $all_fatch->habitatname;?>" class="form-control" disabled>
                    <input type="hidden" name="hid" id="hid" value="<?php echo $all_fatch->habi_id;?>" class="form-control" >
                  </div>
                </div>
              </div>
            </fieldset>
            <!-- END OF SITE-DETAILS -->
            
           
            <?php if((isset($issue_check)) == 0){  ?>
            <!-- START OF COMPLAINT-DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Complaint Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="cuscontact">Customer's Contact Number</label>
                    <input type="number" class="form-control" name="cuscontact" id="cuscontact" placeholder="Contact Number" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="complaint">Complaint</label>
                    <textarea class="form-control" name="complaint" id="complaint" rows="4" placeholder="Briefly mention the complaint details" style="resize: none;"></textarea>
                  </div>
                </div>
                 <div class="col-lg-2">
                  <div class="form-group">
                    <label for="complaint">Complaint Type</label>
                    <select name="cid" id="cid" class="form-control" >
                        <option value="">Select Complaint</option>
                        <?php

                         $qry = "SELECT * FROM `main_complain_mstr` WHERE `status`='1' ORDER BY `id`";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->id . '">' . $getqry->cname .'</option>';
                           }
                        ?>
                      </select>
                  </div>
                </div> 
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="clsdur">Closing Duration</label>
                    <div class="input-group">
                      <input type="number" class="form-control" name="clsdur" id="clsdur" placeholder="Complaint Closing Duration" autocomplete="off">
                      <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <input type="hidden" class="form-control" name="closedt" id="closedt" value="<?php echo date("Y-m-d"); ?>">
                  </div>
                </div>
              </div>
            </fieldset>
            <?php }else{?>	
              
             <!-- START OF COMPLAINT-DETAILS -->
             <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Complaint Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="cuscontact">Customer's Contact Number</label>
                    <?php
                      $contact = mysqli_query($con,"SELECT * FROM main_complaints WHERE id = '$issue_check' AND status='0'");
                             $contact_up = mysqli_fetch_object($contact);
                             ?>
                    <input type="text" class="form-control" name="cuscontactup" id="cuscontactup" value="<?php echo $contact_up->cuscontact;?>" autocomplete="off">
                  </div>
                </div>
                <input type="hidden"  name="update_id" value="<?php echo $contact_up->id;?>" class="form-control">
                <input type="hidden"  name="token_id" value="<?php echo $contact_up->ticket_number;?>" class="form-control">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="complaint">Complaint</label>
                    <input type="text" class="form-control" name="complaintup" id="complaintup" value="<?php echo $contact_up->complaint;?>"  style="resize: none;">
                  </div>
                </div>
                 <div class="col-lg-2">
                  <div class="form-group">
                    <label for="complaint">Complaint Type</label>
                    <select name="cidup" id="cidup" class="form-control" >
                        <!-- <option value="<?php echo $contact->complain_type;?>"><?php echo $contact_up->cid;?></option> -->
                        <?php

                         $qry = "SELECT * FROM `main_complain_mstr` WHERE `status`='1' ORDER BY `id`";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->id . '">' . $getqry->cname .'</option>';
                           }
                        ?>
                      </select>
                  </div>
                </div> 
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="clsdur">Closing Duration</label>
                    <div class="input-group">
                      <input type="number" class="form-control" name="clsdurup" id="clsdurup" value="<?php echo $contact_up->clsdur;?>" placeholder="Complaint Closing Duration" autocomplete="off">
                      <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <input type="hidden" class="form-control" name="closedt" id="closedt" value="<?php echo date("Y-m-d"); ?>">
                  </div>
                </div>
              </div>
            </fieldset>
              <?php }?>

            <!-- END OF COMPLAINT-DETAILS -->

            <!-- START OF COMPLAINT-ASSIGNMENT -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Complaint Assignment:</b></h5></legend>
              <div class="assignComplaint">
                <div class="col-lg-12">
                  <div class="col-lg-5">
                    <div class="form-group">
                      <label for="cmplnt_assignedto">Assign Complaint To</label>
                      <select class="form-control" name="cmplnt_assignedto[]" id="cmplnt_assignedto">
                        <?php
                          $qry = "SELECT DISTINCT p.*,v.department_id FROM mstr_emp p LEFT JOIN hr_employee_service_register v ON p.fullname=v.emp_name OR v.emp_name=p.id WHERE v.department_id='7' AND p.status='1' order by `fullname` ASC";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->id . '">' . $getqry->fullname .'('.$getqry->contact.')</option>';
                          }

                        ?>
                      </select>

                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label>Add More Users</label>
                      <div id="Add">
                        <a href="javascript:void(0)" class="btn btn-primary Add" id="add">Add</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </fieldset>
            <!-- END OF COMPLAINT-ASSIGNMENT -->


            <div class="col-lg-12">
               <!-- <input type="submit" name="usrsbmt" id="usrsbmt" value="REGISTER THE COMPLAINT" class="btn btn-success mr-2" style="float:right;"> -->
               <input type="submit" name="<?php if((isset($issue_check)) == 0) { echo "usrsbmt"; } else { echo "usrsup" ;} ?>" id="
               <?php if((isset($issue_check)) == 0) { echo "usrsbmt"; } else { echo "usrsup" ;} ?>"
						value="<?php if((isset($issue_check)) == 0) { echo "REGISTER THE COMPLAINT"; } else { echo "Update" ;} ?>" class="btn btn-success mr-2" style="float:right;">
            </div>                   
                    
          </form>
        
        <p style="padding-top:20px;">&nbsp;</p>
              
         <!-- //Body Ends Here -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->      

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
