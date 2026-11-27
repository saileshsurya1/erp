<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['usrsbmt'])){
   //print_r($_POST); exit();
$flw_id= $_POST['flw_id'];
$unq_id= mysqli_real_escape_string($con, $_POST['unq_id']);
$tnd_num= mysqli_real_escape_string($con, $_POST['tnd_num']);
$msg_by= mysqli_real_escape_string($con, $_POST['msg_by']);
$folw_msg = mysqli_real_escape_string($con, $_POST['folw_msg']);
if(isset($_POST['chkbxt'])){
$chkbxt= mysqli_real_escape_string($con, $_POST['chkbxt']);
}
$qfist= mysqli_real_escape_string($con, $_POST['qfist']);
$tchdate = $_POST['tchdate'];
if(isset($_POST['chkbxf'])){
  $chkbxf = mysqli_real_escape_string($con, $_POST['chkbxf']);
}
$qfistf = mysqli_real_escape_string($con, $_POST['qfistf']);
$fincdate= $_POST['fincdate'];
if(isset($_POST['chktnd'])){
$chktnd= mysqli_real_escape_string($con, $_POST['chktnd']);

}
$qfistnd = mysqli_real_escape_string($con, $_POST['qfistnd']);
$tndate= $_POST['tndate'];
//if()
//echo $chkbxxi;
 $created_on = date('Y-m-d H:i:s');
if($folw_msg != ""){
  $insertqr= "INSERT INTO tend_techbid_followup_msg (`tech_id`,`unique_code`,`tend_num`,`msg_by`,`flowup_msg`,`create_on`,`status`) VALUES ('$flw_id','$unq_id','$tnd_num','$msg_by','$folw_msg','$created_on','1')";

   $sql = mysqli_query($con, $insertqr);
 } 
 $flwquery=mysqli_query($con,  "SELECT * FROM `tend_techbid_flowup` WHERE tech_id=$flw_id");
  $fthtndid = mysqli_fetch_object($flwquery);
 if(mysqli_num_rows($flwquery) > 0){
$id=$fthtndid->id;
//echo $id;
   if(isset($_POST['chkbxt'])){
     $updtech= mysqli_query($con, "UPDATE tend_techbid_flowup SET `chkbxt`='$chkbxt',`qfist`='$qfist',`tchdate`='$tchdate' WHERE id =$id");
     
   } 
   if(isset($_POST['chkbxf'])){
    $updfin= mysqli_query($con, "UPDATE tend_techbid_flowup SET `chkbxf`='$chkbxf',`qfistf`='$qfistf',`fincdate`='$fincdate' WHERE id =$id");
   
   }
    if(isset($_POST['chktnd'])){ 
       $chkbxxi = $_POST['chkbx']; 

    $updtnd= mysqli_query($con, "UPDATE tend_techbid_flowup SET `chktnd`='$chktnd',`qfistnd`='$qfistnd',`tndate`='$tndate',`chkbxval`='$chkbxxi' WHERE id =$id");
   
    // For tender status append follow up
 if($_POST['lno'][0]!=""){
      $cnt_smpc = count($_POST['lno']);
    
      for($x = 0; $x < $cnt_smpc;  $x++) {
             
        $lno =  mysqli_real_escape_string($con, $_POST['lno'][$x]);
        $tlname =  mysqli_real_escape_string($con, $_POST['tlname'][$x]);
        $tlvalue =  mysqli_real_escape_string($con, $_POST['tlvalue'][$x]);
           
       $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_apnd_folwup` (`fl_id`,`tend_numm`,`lno`,`tlname`,`tlvalue`,`status`) VALUES ('$id','$tnd_num','$lno','$tlname','$tlvalue','1')");
    
      
         }
      }
     
   }

   $flwupcquery=mysqli_query($con,  "SELECT * FROM `tend_techbid_flowup` WHERE tech_id=$flw_id");
  $fthflowup = mysqli_fetch_object($flwupcquery);
    if($fthflowup->chkbxt==1 && $fthflowup->chkbxf==2 && $fthflowup->chktnd==3){ 
   $upd= mysqli_query($con, "UPDATE tend_techbid_flowup SET `is_complete`='1' WHERE id =$id");
 }

 }
 else{
   if(isset($_POST['chkbxt'])){

   $insrtch= "INSERT INTO tend_techbid_flowup (`tech_id`,`tnd_num`,`chkbxt`,`qfist`,`tchdate`,`create_on`,`status`) VALUES('$flw_id','$tnd_num','$chkbxt','$qfist','$tchdate','$created_on','1')";
    $sql1 = mysqli_query($con, $insrtch);
 }

  if(isset($_POST['chkbxf'])){

   $insrfin= "INSERT INTO tend_techbid_flowup (`tech_id`,`tnd_num`,`chkbxf`,`qfistf`,`fincdate`,`create_on`,`status`) VALUES('$flw_id','$tnd_num','$chkbxf','$qfistf','$fincdate','$created_on','1')";
 
     $sql2 = mysqli_query($con, $insrfin);
 }
  
  if(isset($_POST['chktnd'])){

   $chkbxxi = $_POST['chkbx']; 
 
  $insrtnd= "INSERT INTO tend_techbid_flowup (`tech_id`,`tnd_num`,`chktnd`,`qfistnd`,`tndate`,`chkbxval`,`create_on`,`status`) VALUES('$flw_id','$tnd_num','$chktnd','$qfistnd','$tndate','$chkbxxi','$created_on','1')";


    $sql3 = mysqli_query($con, $insrtnd);
     $last_id = mysqli_insert_id($con);

if($_POST['lno'][0]!="") { //If first Field is blank 
        $cnt = count($_POST['lno']);

        for($i = 0; $i < $cnt; $i++) {
      
        $lno =  mysqli_real_escape_string($con, $_POST['lno'][$i]);
        $tlname =  mysqli_real_escape_string($con, $_POST['tlname'][$i]);
        $tlvalue =  mysqli_real_escape_string($con, $_POST['tlvalue'][$i]);
      

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_apnd_folwup` (`fl_id`,`tend_numm`,`lno`,`tlname`,`tlvalue`,`status`) VALUES ('$last_id','$tnd_num','$lno','$tlname','$tlvalue','1')");
          
    
    }
        }
//$apnd_id= mysqli_
        //$inserchku = mysqli_query($con, "INSERT INTO `tech_techbid_apnd_checkv` (`fl_id`,`tender_num`,`chkbx`,`lnum`,`status`) VALUES ('$last_id','$tnd_num','$chkbxxi','$lno','1')");  
 } 
 }

}

 ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>TechBid Follow Ups : Suryam Group</title>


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

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->
         <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->
         <script src="../js/bootstrap.min.js"></script>
          <link rel="shortcut icon" href="../images/favicon.png" />

              <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
        <link href = "https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel = "stylesheet"/>

      <script src = "https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
    
<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
    <script>
    $(document).ready(function() { 
      startclock ();
    });
    </script>

    <script>
      $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
      });
    </script>

    <style>
      .tooltip-inner {
        background-color: #0c967c;
      }
    </style>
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
              <h4 class="page-header">TechBid Followup</h4>

            </div>
            <!-- /.col-lg-12 -->
          </div><br>
        
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->
            <div class="col-lg-12">
          
            

              <div class="panel panel-default">
                <div class="panel-heading">
                   <span>
                     <button onClick='javascript:location.href="tbidrfolowup.php"' class="btn btn-danger btn-xs" style="font-weight: bold;">Running</button>
                      <button onClick='javascript:location.href="tbidcfolowup.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Complete</button>
                  </span>
                  <span style="float:right;">
                    <form name='search' method='get'>
                      <input type='text' name='tndrnum' placeholder='Tender Number' autocomplete='off' style="width:95px;" required>
                      <input type='submit' value='Search' class="btn btn-success btn-xs">
                    </form>
                  </span>
                  <?php if(isset($_GET['tndrnum']))  { // Show Only if Search Action Performed ?>
                  <span style="float:right; padding-right:10px;">
                    <button onClick='javascript:location.href="techbidfollowup.php"' class="btn btn-primary btn-xs">Refresh</button>
                  </span>
                  <?php } ?>
                  <br>
                </div>

                 <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Tender Number</th>
                          <th>Tech eng.</th>
                          <th>Submission Date</th>
                          <th>Status</th>
                          <th>Operations</th>
                        </tr>
                      </thead>
                            
                      <tbody>
<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num`, x.*,y.`fullname`, x.`id` as t_id FROM `tend_techbid` x, `mstr_emp` y WHERE x.`bidengg`= y.`id` AND x.`bidengg`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' AND x.`approval_stage`='4'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 15;                                 // How many items to show per page
    
  
  if(isset($_GET['page'])) {
    $page = $_GET['page'];
  } else {
    $page = 0;
  }
  
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
   
   
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
  
    $first_number = $prev+1;                    // Mid Portion 
    $showing_limit = $first_number+2;           // Pagination
  
    $next = $showing_limit + 1;               // Next page is page + 1
  
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
    // Previous button
    if ($page > 1) 
    {
      $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
      $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
    }
    else
    {
      $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
      $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;";
    }
    
    
    if ($page > $last_number)
    {
      for($i = $last_number; $i <= $last_number+2; $i++)
      {
        $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
      }
    }
    
    else
      {
        for($i = $first_number; $i <= $showing_limit; $i++)
        {
          $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
        }
      }
    
      // Next button
      if ($page < $last_number)
       {
          $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
      $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
       }
      else
      {
        $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<span class=\"disabled\">Last »|</span>";
      }
    
      
     $pagination.= "</div>\n";       
    }
  
    if(isset($_GET['tndrnum'])) // For Search
    {
          
      $tend_num = mysqli_real_escape_string($con,$_GET['tndrnum']); // Prevent SQL-Injection

      $result = mysqli_query($con,"SELECT x.*,y.`fullname`, x.`id` as t_id FROM `tend_techbid` x, `mstr_emp` y  WHERE x.`tndrnum` LIKE '%$tend_num%' AND x.`bidengg`=y.`id` AND x.`bidengg`='$_SESSION[ERP_SESS_ID]' AND x.`approval_stage`='4' AND x.`status`='1' ORDER BY X.`created_on` DESC");
        
    }

    else // For Normal
    {

    $result = mysqli_query($con, "SELECT x.*, y.`fullname`, x.`id` as t_id FROM `tend_techbid` x, `mstr_emp` y  WHERE x.`bidengg`=y.`id` AND x.`bidengg`='$_SESSION[ERP_SESS_ID]' AND x.`approval_stage`='4' AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit");
    }
          
    $total_results = mysqli_num_rows($result);
    
    if($total_results == 0) // Set For Record Not Found
    {
      $Error_message="NO RECORDS FOUND";
    }
   
    $i=$start;
    while($fetch=mysqli_fetch_object($result))
    {
?>
              <tr>
               <td><?php echo $i; ?></td>
                <td><?php echo $fetch->tndrnum; ?></td>
                <td><?php $bidnm= $fetch->bidengg;

                  $teqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$bidnm' AND `status`='1'");
                                            $fthce = mysqli_fetch_object($teqr);
                                            echo $fthce->fullname; ?></td>
                  <td><?php echo $fetch->compldt; ?></td>
                  <td>
                  <?php
                   if ($fetch->bid_status == 2){
                         echo "Bid Approved";
                       } else {

                       }
                  ?>
                </td>
                <td>
               <a href="vwtechbid.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View Tech Bid</b></a>
               <button type="button" class="btn btn-danger btn-xs" name="followup" id="followup<?php echo $fetch->id; ?>" style="float: right;">Follow up</button>
                </td>
              </tr>
  <?php 
                   $queryft= mysqli_query($con, "SELECT * FROM `tend_techbid_flowup` WHERE tech_id=$fetch->id");
                   $fetchtcf=mysqli_fetch_object($queryft);

                   ?>                   
<script>
// This Script is Dynamic Hide/Show for "Tracking Report" Table.
$(document).ready(function(){
    $("#frdetail<?php echo $fetch->t_id; ?>").hide();
  $("#followup<?php echo $fetch->t_id; ?>").click(function(){
    $("#frdetail<?php echo $fetch->t_id; ?>").show();
    <?php if(isset($fetchtcf->chktnd) && $fetchtcf->chktnd==3){ ?>
    $("#ss<?php echo $fetch->t_id; ?>").show();
 $("#tt<?php echo $fetch->t_id; ?>").show();
 $("#uu<?php echo $fetch->t_id; ?>").show();
  $(".ab").attr("readonly", true);
<?php } else{ ?>
<?php } ?>
  });
  $("#frmessage<?php echo $fetch->t_id; ?>").click(function(){
    $("#frdetail<?php echo $fetch->t_id; ?>").hide();
  });
  
});
</script>

  


<script>
  // FOR All Read only  when Open The page
    $(document).ready(function() {
            $(".dsblcls").attr("readonly", true);
            return true;   
    });

</script>
<script type="text/javascript">
  //For Techinacal checkbox
  $(document).on('click', ".checkt", function() {
 
  if ($(this).prop("checked")) {
    
   $(".dsblclstch").attr("readonly", false);
   $(".dsblclstch").attr("required", true);
            
  } else {
   $(".dsblclstch").attr("readonly", true);
  }
});
</script>
<script type="text/javascript">
  //For Financial checkBox
  $(document).on('click', ".checkf", function() {
 
  if ($(this).prop("checked")) {
    
   $(".dsblclsfnc").attr("readonly", false);
  $(".dsblclsfnc").attr("required", true);
     
        
  } else {
     $(".dsblclsfnc").attr("readonly", true);
  }
});
</script>
<script type="text/javascript">
  // FOR Tender checkBox
  $(document).on('click', ".chktnd<?php echo $fetch->t_id; ?>", function() {
  if ($(this).prop("checked")) {
     $("#ss<?php echo $fetch->t_id; ?>").show();
 $("#tt<?php echo $fetch->t_id; ?>").show();
 $("#uu<?php echo $fetch->t_id; ?>").show();
   $(".dsblclstnd").attr("readonly", false);
    $(".ab").attr("readonly", false);
    $(".dsblclstnd").attr("required", true);
    $(".ab").attr("required", true);
        
  } else {
     $("#ss<?php echo $fetch->t_id; ?>").hide();
 $("#tt<?php echo $fetch->t_id; ?>").hide();
 $("#uu<?php echo $fetch->t_id; ?>").hide();
     $(".dsblclstnd").attr("readonly", true);
      $(".ab").attr("readonly", true);
  }
});
</script>

<script type="text/javascript">
  //FOr Tender status
  $(document).ready(function(){
 $("#ss<?php echo $fetch->t_id; ?>").hide();
 $("#tt<?php echo $fetch->t_id; ?>").hide();
 $("#uu<?php echo $fetch->t_id; ?>").hide();
  });
</script>

<script type="text/javascript">
  // For All Date Fields
  $(document).ready(function(){
     $("#fincdate<?php echo $fetch->t_id; ?>").datepicker({

dateFormat:"yy-mm-dd",
});
     $("#tchdate<?php echo $fetch->t_id; ?>").datepicker({

dateFormat:"yy-mm-dd",
});
       $("#tndate<?php echo $fetch->t_id; ?>").datepicker({

dateFormat:"yy-mm-dd",
});

  });
</script>
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".addTendqufs<?php echo $fetch->t_id; ?>"); //Fields wrapper
    var add_button      = $(".addTqs<?php echo $fetch->t_id; ?>"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    alert(x);
        $(wrapper).append('<div class="col-lg-12" id="append"><input type="checkbox" id="chkbx" name="chkbx" class="check abc" value="'+x+'" style="margin-top:25px;float: left;"><div class="col-lg-2"><div class="form-group"><label></label><input type="text" name="lno[]" id="lno" value="L'+x+'" class="form-control" autocomplete="off" readonly></div></div><div class="col-lg-3"><div class="form-group"><label>Name</label><input type="text" name="tlname[]" id="tlname" placeholder="Name" class="form-control rqtp" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label>Value</label><input type="text" name="tlvalue[]" id="tlvalue" placeholder="Value" onkeypress="return validateNumber(event);" class="form-control rqtp" autocomplete="off"></div></div><button class="btn btn-danger remove_tend" style="margin-top: 20px;">X</button></div>');

      }
                  
                        var checktenders = $(".chktnd<?php echo $fetch->t_id; ?>:checked").length > 0;
                        //alert(checktenders);
                        var checkedbx = $(".check:checked").length > 0;
                             if (checkedbx && checktenders){
                              
                                     $(".rqtp").attr("required", true);
                                      return false;
                                                
                                            }
                                           
                                

    });

    $(wrapper).on("click",".remove_tend", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); x--;

    });
  });
</script>
<script>
$(document).on('click', ".check", function() {
 
  if ($(this).prop("checked")) {
    
    $('.check').prop("checked", false);
    $(this).prop("checked", true);
    var val=$(this).val();
  //for total
 
  } else {
     $('.check').prop("checked", false);
  }
});
</script>
<script type="text/javascript">
       $(document).ready(function(){
              $("#usrsbmt<?php echo $fetch->t_id; ?>").click(function(){           
                        var checktenders = $(".chktnd<?php echo $fetch->t_id; ?>:checked").length > 0;
                        var checkedbx = $(".check:checked").length > 0;
                             if (!checkedbx && checktenders){
                                   alert("Please check at least one checkbox");
                                     $(".rqtp").attr("required", true);
                                      return false;
                                                
                                            }
                                           
                                    });
          });
    </script>
<script type="text/javascript">
  function validateNumber(event) {
    var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
        return true;
    } else if ( key < 48 || key > 57 ) {
        return false;
    } else {
        return true;
    }
}
</script>
 

          


                              <tr> 
                      <td colspan='12'>
                      <table class="table table-striped" id="frdetail<?php echo $fetch->t_id; ?>" border='5' bordercolor="darkred">
                        <tr>

                        <td colspan='6'>

                        <form name="followup" method="post">
                      <input type="hidden" name="flw_id" value="<?php echo $fetch->id; ?>"> 
                        <input type="hidden" name="unq_id" value="<?php echo $fetch->unique_code; ?>"> 
                          <input type="hidden" name="tnd_num" value="<?php echo $fetch->tndrnum; ?>"> 
                         <input type="hidden" name="msg_by" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> 


                        <div class="col-lg-12">
                          <?php 
                          $qryftms= mysqli_query($con, "SELECT * FROM `tend_techbid_flowup` WHERE tech_id=$fetch->id AND `status`='1'");
                          $fetcmsg=mysqli_fetch_object($qryftms);
                          if(mysqli_num_rows($qryftms) == 0) {
                          
                            $complt=0;
                          }
                          else{
                            $complt=$fetcmsg->is_complete;
                          }

                          ?>
                          <?php if($complt !='1' ){ ?>
                        <div class="col-lg-4">
                          <div class="form-group">
                             <label for="chdate">Date</label>
                         <input type="text" name="chdate" id="chdate<?php echo $fetch->t_id; ?>" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php echo date('Y-m-d'); ?>" readonly>
                          </div>
                        </div>
                        <div id="msgf_r<?php echo $fetch->t_id; ?>" class="col-lg-4">
                             <div class="form-group">
                                  <label for="folw_msg">Message</label>
                                  <textarea name="folw_msg" id="folw_msg" class="form-control" rows="3"></textarea>
                              </div>
                      </div>
      <?php } ?>
                
                      <div class="col-lg-12">
                           <input type="checkbox" id="chkbxt" name="chkbxt" class="checkt abc" value="1" <?php if(isset($fetchtcf->chkbxt) && $fetchtcf->chkbxt==1){ echo 'checked disabled'; } ?>  style="margin-top:27px;float:left;">
                            <label style="float:left; margin-top:27px;margin-right:27px;color: #752c2c;">Technical Status:</label>
                        <div class="col-lg-4">
                          <div class="form-group">
                           <label for="qfist">Qualified Status</label>
                            <select class="form-control dsblcls dsblclstch" name="qfist" id="qfist">
                              <?php
                              if($fetchtcf->qfist != ""){
                                echo '<option value="'. $fetchtcf->qfist . '">' . $fetchtcf->qfist .'</option>';
                              }
                                ?>
                              <option value="">--- Select Qualified ---</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="form-group">
                             <label for="tchdate">Date</label>
                         <input type="text" name="tchdate" id="tchdate<?php echo $fetch->t_id; ?>" class="form-control dsblcls dsblclstch" value="<?php if(isset($fetchtcf->tchdate)){ echo $fetchtcf->tchdate;} ?>"  placeholder="YYYY-MM-DD" autocomplete="off">
                          </div>
                        </div>
                        
                      </div>
                      <div class="col-lg-12">
                          
                           <input type="checkbox" id="chkbxf" name="chkbxf" class="checkf abc" value="2" <?php if(isset($fetchtcf->chkbxf) && $fetchtcf->chkbxf==2){ echo 'checked disabled';} ?> style="margin-top:27px;float: left;">
                           <label style="float:left; margin-top:27px;margin-right:27px;color: #752c2c;">Financial Status:</label>
                        <div class="col-lg-4">
                          <div class="form-group">
                            
                           <label for="qfistf">Qualified Status</label>
                            <select class="form-control dsblcls dsblclsfnc" name="qfistf" id="qfistf">
                                <?php
                                if($fetchtcf->qfistf != ""){
                                echo '<option value="'. $fetchtcf->qfistf . '">' . $fetchtcf->qfistf .'</option>';
                              }
                                ?>
                              <option value="">--- Select Qualified ---</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="form-group">
                             <label for="fincdate">Date</label>
                         <input type="text" name="fincdate" id="fincdate<?php echo $fetch->t_id; ?>" class="form-control dsblcls dsblclsfnc" value="<?php if(isset($fetchtcf->fincdate)){ echo $fetchtcf->fincdate;}?>" placeholder="YYYY-MM-DD" autocomplete="off">
                          </div>
                        </div>
                        
                      </div>
                        <div class="col-lg-12">
                           <input type="checkbox" id="chktnd" name="chktnd" class="chktnd<?php echo $fetch->t_id; ?> abc" value="3" <?php if(isset($fetchtcf->chktnd) && $fetchtcf->chktnd==3){ echo 'checked disabled';} ?> style="margin-top:27px;float: left;">
                               <label style="float:left; margin-top:27px;margin-right:40px;color: #752c2c;">Tender Status:</label>

                        <div class="col-lg-4">
                          <div class="form-group">
                           <label for="qfistnd">Qualified Status</label>
                            <select class="form-control dsblcls dsblclstnd" name="qfistnd" id="qfistnd">
                               <?php
                              if($fetchtcf->qfistnd != ""){
                                echo '<option value="'. $fetchtcf->qfistnd . '">' . $fetchtcf->qfistnd .'</option>';
                              }
                                ?>
                              <option value="">--- Select Qualified ---</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="form-group">
                             <label for="tndate">Date</label>
                         <input type="text" name="tndate" id="tndate<?php echo $fetch->t_id; ?>" class="form-control dsblcls dsblclstnd" value="<?php if(isset($fetchtcf->tndate)){ echo $fetchtcf->tndate;} ?>" placeholder="YYYY-MM-DD" autocomplete="off">
                          </div>
                        </div>
                      </div>
                      <div id="ss<?php echo $fetch->t_id; ?>" class="col-lg-12" style="margin-left: 100px;">
                      <div class="addTendqufs<?php echo $fetch->t_id; ?>">
                         <?php if (!isset($fetchtcf->chktnd) || $fetchtcf->chktnd ==0) { ?>
                        <div class="col-lg-12">
                            <input type="checkbox" id="chkbx" name="chkbx" class="abc check" value="1" style="margin-top:25px;float: left;">
                              <div class="col-lg-2">  
                                <div class="form-group">
                                  <label></label>
                                  <input type="text" name="lno[]" id="lno" placeholder="" class="form-control" value="L1" autocomplete="off" readonly> 
                                </div>
                              </div>
                               <div class="col-lg-3">
                                <div class="form-group">
                                  <label>Name</label>
                                   <input type="text" name="tlname[]" id="tlname" placeholder="Name" class="form-control rqtp" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-3">
                              <div class="form-group">
                                 <label>Value</label>
                                    <input type="text" name="tlvalue[]" id="tlvalue" placeholder="Value" onkeypress="return validateNumber(event);" class="form-control rqtp" autocomplete="off">
                                  </div>
                              </div>
                          <div class="col-lg-3">
                             <div class="form-group">             
                              <button type="button" class="btn btn-primary btn-xs addTqs<?php echo $fetch->t_id; ?>" id="add" style="margin-top: 22px;"><strong>+</strong></button>
                             </div>
                          </div>
                        </div>
                      <?php } ?>
                        <?php if(isset($fetchtcf->chktnd) && $fetchtcf->chktnd==3) {
                            $quftndap = mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid_flowup` x, `tend_techbid_apnd_folwup` y WHERE x.`tnd_num`=y.`tend_numm` AND x.`id`= '$fetchtcf->id'");
                           
                          $count_tqfs = mysqli_num_rows($quftndap);
                          if($count_tqfs > 0) {
                              $x = 1;
                              while($gtqfs=mysqli_fetch_object($quftndap)) {
                             $checkvlue=$gtqfs->chkbxval;
                                ?>
                  <div id="append" class="col-lg-12">
                     <input type="checkbox" id="chkbx" name="chkbx" class="abc check" value="<?php echo $x;?>" <?php if($checkvlue==$x){ echo 'checked';} ?> style="margin-top:25px;float: left;">
                   <div class="col-lg-2">  
                      <div class="form-group">
                        <label></label>
                          <input type="text" name="lno[]" id="lno" placeholder="" class="form-control" value="<?php echo $gtqfs->lno; ?>" autocomplete="off" readonly> 
                      </div>
                  </div>
                   <div class="col-lg-3">
                     <div class="form-group">
                        <label>Name</label>
                           <input type="text" name="tlname[]" id="tlname" placeholder="Name" class="form-control" value="<?php echo $gtqfs->tlname; ?>" autocomplete="off" readonly>
                       </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                       <label>Value</label>
                        <input type="text" name="tlvalue[]" id="tlvalue" placeholder="Value" onkeypress="return validateNumber(event);" class="form-control" value="<?php echo $gtqfs->tlvalue ?>" autocomplete="off" readonly>
                      </div>
                 </div>

          
                </div>


                     <?php $x++; } } } ?>

                        </div>
                            <!--Append -->
                      </div>
                      <!--col-lg-12 -->


                      </div>
                  
                    <br><br>
 <?php if($complt !='1' ){ ?>
                   
<input type="submit" name="usrsbmt" id="usrsbmt<?php echo $fetch->t_id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
 
<?php } ?>
                        </form>
                        </td>
                        </tr>
                        <tr> 
                        <th>#</th> 
                        <th>Creation Date</th>
                         <th>Message By</th>
                        <th>Message</th> 
                        <th><button id="frmessage<?php echo $fetch->t_id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                        <th></th>

                        </tr>
                        
    
<?php   
$qryfolwpr = mysqli_query($con, "SELECT x.*, y.fullname, DATE(x.create_on) as cdate FROM `tend_techbid_followup_msg` x, `mstr_emp` y where x.msg_by = y.id AND `tech_id` =". $fetch->id." ORDER BY `id` DESC");
              

$p = 1;

 while($fch_flwup = mysqli_fetch_object($qryfolwpr))

   {

?>   

                        <tr> 
                        <td><?php echo $p; ?></td> 
                        <td><?php echo $fch_flwup->cdate; ?></td>
                        <td><?php echo $fch_flwup->fullname; ?></td>
                        <td><?php echo $fch_flwup->flowup_msg; ?></td>
                        <td></td>
                        <td>&nbsp;</td>                       
                        </tr> 

                        

 <?php $p++; }  ?> 

                        </table> 

                      </td>     

                    </tr> 
               
                 

<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
    }
?>
            </tbody>
        </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['tend_num']))
    {
   echo $pagination;
    } 
?>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->


                        </div>
                        <!-- /.panel -->
                    </div>              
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
