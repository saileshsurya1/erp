<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

  $id=$_GET['id'];

  $qry = mysqli_query($con,"SELECT a.*,b.*,c.*,a.created_on as created_dt,c.id as pid FROM `tend_complaints` a, `vw_locations` b, `fin_project` c WHERE a.`costcent`=c.`id` AND a.`sid`=b.`sid` AND a.`did`=b.`did` AND a.`bid`=b.`bid` AND a.`gpid`=b.`gpid` AND a.`vid`=b.`id` AND a.`status`='1' AND a.`id`=".$id);

  $fetch = mysqli_fetch_object($qry);
?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  if(isset($_POST['usrsbmt'])) // Add query
  { 
    $id = $_GET['id'];
    $ticket_number = $fetch->ticket_number;
    $complaint_by = $fetch->complaintby_id;
    $empid = $_SESSION['ERP_SESS_ID'];
    $empfname = $_SESSION['ERP_SESS_FULLNAME'];
    $costcent = $_POST['costcent'];
    $sid = $_POST['sid'];
    $did = $_POST['did'];
    $bid = $_POST['bid'];
    $gpid = $_POST['gpid'];
    $vid = $_POST['vid'];
    $geoloc = mysqli_real_escape_string($con,$_POST['geoloc']);
    $geotime = date("Y-m-d H:i:s", strtotime($_POST['geotime']));
    $sitereachtime = date("Y-m-d H:i:s", strtotime($_POST['sitereachtime']));
    $lstloc = mysqli_real_escape_string($con,$_POST['lstloc']);
    $comptime = date("Y-m-d H:i:s", strtotime($_POST['comptime']));
    $discvr = mysqli_real_escape_string($con,$_POST['discvr']);
    $wrntclm = $_POST['wrntclm'];
    $nowrntclm = mysqli_real_escape_string($con, $_POST['nowrntclm']);
    $dmgmatloc = mysqli_real_escape_string($con, $_POST['dmgmatloc']);
    $lbrexp = mysqli_real_escape_string($con, $_POST['lbrexp']);
    $fuelexp = mysqli_real_escape_string($con, $_POST['fuelexp']);
    $otherexp = mysqli_real_escape_string($con, $_POST['otherexp']);
    $otherexpdtls = mysqli_real_escape_string($con, $_POST['otherexpdtls']);
    $cuscntct = $_POST['cuscntct'];
    $wrkdtls = mysqli_real_escape_string($con, $_POST['wrkdtls']);
    $complaint_status = $_POST['complaint_status'];
    $created_on = date('Y-m-d H:i:s');
    $unique_id = rand(10000,1000000);

    $sitepic = $_FILES['sitepic'];
    $sitepic_name = $sitepic['name'];
    $sitepic_path = $sitepic['tmp_name'];

    $wrkpic = $_FILES['wrkpic'];
    $wrkpic_name = $wrkpic['name'];
    $wrkpic_path = $wrkpic['tmp_name'];

    // Check whether the file already exists or not
    if(file_exists('images/sites/'.$sitepic_name)){
      $i = 1;
      while(file_exists('images/sites/'.$i."_".$sitepic_name)){
        $i++;
      }
      $sitepic_name = $i."_".$sitepic_name;
    }

    if(file_exists('images/works/'.$wrkpic_name)){
      $i = 1;
      while(file_exists('images/works/'.$i."_".$wrkpic_name)){
        $i++;
      }
      $wrkpic_name = $i."_".$wrkpic_name;
    }

    if (move_uploaded_file($sitepic_path, 'images/sites/'.$sitepic_name) && move_uploaded_file($wrkpic_path, 'images/works/'.$wrkpic_name)) {

      $insquery = "INSERT INTO `tend_sitereports` (`complaint_id`, `complaint_by` , `ticket_number`, `empid`, `empfname`, `costcent`, `sid`, `did`, `bid`, `gpid`, `vid`, `geoloc`, `geotime`, `sitereachtime`, `lstloc`, `comptime`, `discvr`, `wrntclm`, `nowrntclm`, `dmgmatloc`, `lbrexp`, `fuelexp`, `otherexp`, `otherexpdtls`, `cuscntct`, `wrkdtls`, `sitepic`, `wrkpic`, `created_on`, `complaint_status`, `unique_id`, `status`) VALUES ('$id', '$complaint_by' , '$ticket_number', '$empid', '$empfname', '$costcent', '$sid', '$did', '$bid', '$gpid', '$vid', '$geoloc', '$geotime', '$sitereachtime', '$lstloc', '$comptime', '$discvr', '$wrntclm', '$nowrntclm', '$dmgmatloc', '$lbrexp', '$fuelexp', '$otherexp', '$otherexpdtls', '$cuscntct', '$wrkdtls', '$sitepic_name', '$wrkpic_name', '$created_on', '$complaint_status', '$unique_id', '1')";

      $sql = mysqli_query($con, $insquery);

      if ($sql) {

        $num_results = count($_POST['prblm']);

        for($i = 0; $i < $num_results; $i++) {
          $prblm = $_POST['prblm'][$i];
          $actiontkn = $_POST['actiontkn'][$i];
          
          $inquery = "INSERT INTO `tend_problems` (`prblm`, `actiontkn`, `unique_id`, `created_on`, `status`) VALUES ('$prblm', '$actiontkn', '$unique_id', '$created_on', '1')";

          $newsql = mysqli_query($con, $inquery);

        }

        $numresults = count($_POST['materials']);

        for($j = 0; $j < $numresults; $j++) {
          $materials = $_POST['materials'][$j];
          $matslno = $_POST['matslno'][$j];
          
          $query = "INSERT INTO `fin_materials_replaced` (`materials`, `matslno`, `unique_id`, `created_on`, `status`) VALUES ('$materials', '$matslno', '$unique_id', '$created_on', '1')";

          $que = mysqli_query($con, $query);
        }

        $up="UPDATE `tend_complaints` SET `complaint_status`='$complaint_status' WHERE `id`=".$id;

        $upsql = mysqli_query($con , $up);
        if($upsql) {
          $msg = "<p style='color:#1578a5;'><strong>Report submitted & Complaint status updated successfully</strong></p>";
          $history="-2";
        }
      }

      else {
        $msg = "<p style='color:#1578a5;'><strong>Report can't be submitted</strong></p>";
      }
    }

    else {
      $msg = "<p style='color:#1578a5;'><strong>Query Error</strong></p>";
    }
   }
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Add Site Report : Suryam Group</title>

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
        <!-- <script src="../js/bootstrap.min.js"></script> -->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
       <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script> -->
	   
       <script src="js/test.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
		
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
      
      var sitepic = $("#sitepic").val();
      var geoloc = $("#geoloc").val();
      var geotime = $("#geotime").val();
      var sitereachtime = $("#sitereachtime").val();
      var lstloc = $("#lstloc").val();
      var comptime = $("#comptime").val();
      var discvr = $("#discvr").val();
      var prblm = $("#prblm").val();
      var actiontkn = $("#actiontkn").val();
      var materials = $("#materials").val();
      var matslno = $("#matslno").val();
      var wrntclm = $("#wrntclm").val();
      var nowrntclm = $("#nowrntclm").val();
      var dmgmatloc = $("#dmgmatloc").val();
      var lbrexp = $("#lbrexp").val();
      var fuelexp = $("#fuelexp").val();
      var otherexp = $("#otherexp").val();
      var otherexpdtls = $("#otherexpdtls").val();
      var wrkdtls = $("#wrkdtls").val();
      var wrkpic = $("#wrkpic").val();
      var cuscntct = $("#cuscntct").val();
      var complaint_status = $("#complaint_status").val();

      // Checking for Blank Fields.
      var numbers = /^[0-9]+\.?[0-9]*$/;

      if( sitepic ==''){

        $('#sitepic').css("border","2px solid #ec1313");
        alert("Provide a photo of the site/location");
        $('#sitepic').focus();
        return false;
      }

      else if( geoloc ==''){
        $('#sitepic').css("border","1px solid #D3D3D3");

        $('#geoloc').css("border","2px solid #ec1313");
        alert("Provide the location where you started your work");
        $('#geoloc').focus();
        return false;
      }

      else if( geotime ==''){
        $('#sitepic, #geoloc').css("border","1px solid #D3D3D3");

        $('#geotime').css("border","2px solid #ec1313");
        alert("Provide the exact time when you started your journey");
        $('#geotime').focus();
        return false;
      }

      else if( sitereachtime ==''){
        $('#sitepic, #geoloc, #geotime').css("border","1px solid #D3D3D3");

        $('#sitereachtime').css("border","2px solid #ec1313");
        alert("Provide the exact time when you started your work at the site");
        $('#sitereachtime').focus();
        return false;
      }

      else if( lstloc ==''){
        $('#sitepic, #geoloc, #geotime, #sitereachtime').css("border","1px solid #D3D3D3");

        $('#lstloc').css("border","2px solid #ec1313");
        alert("Provide the last location where you finished your work at the end of the day");
        $('#lstloc').focus();
        return false;
      }

      else if( comptime ==''){
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc').css("border","1px solid #D3D3D3");

        $('#comptime').css("border","2px solid #ec1313");
        alert("Provide the exact time when you finished your work today");
        $('#comptime').focus();
        return false;
      }

      else if( discvr ==''){
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime').css("border","1px solid #D3D3D3");

        $('#discvr').css("border","2px solid #ec1313");
        alert("Provide the total distance you covered today");
        $('#discvr').focus();
        return false;
      }

      else if( prblm ==''){
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr').css("border","1px solid #D3D3D3");

        $('#prblm').css("border","2px solid #ec1313");
        alert("Mention the problems you faced today during your work");
        $('#prblm').focus();
        return false;
      }

      else if( actiontkn ==''){
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm').css("border","1px solid #D3D3D3");

        $('#actiontkn').css("border","2px solid #ec1313");
        alert("Describe what are the actions you took for the respected problem");
        $('#actiontkn').focus();
        return false;
      }

      // else if( materials ==''){
      //   $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn').css("border","1px solid #D3D3D3");

      //   $('#materials').css("border","2px solid #ec1313");
      //   alert("Select the material you replaced during your work");
      //   $('#materials').focus();
      //   return false;
      // }

      // else if( matslno ==''){
      //   $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials').css("border","1px solid #D3D3D3");

      //   $('#matslno').css("border","2px solid #ec1313");
      //   alert("Provide the Serial Number of the respected material you replaced");
      //   $('#matslno').focus();
      //   return false;
      // }

      else if( ( form.wrntclm[0].checked == false ) && ( form.wrntclm[1].checked == false ) ){
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #matslno').css("border","1px solid #D3D3D3");

        $('#wrntclm').css("border","2px solid #ec1313");
        alert("Please choose the warrenty claim field: Yes or No");
        return false;
      }

      // else if( nowrntclm ==''){
      //   $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm').css("border","1px solid #D3D3D3");

      //   $('#nowrntclm').css("border","2px solid #ec1313");
      //   alert("Mention the reason why the warrenty of the material was not claimeds");
      //   $('#nowrntclm').focus();
      //   return false;
      // }

      else if( dmgmatloc ==''){
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm').css("border","1px solid #D3D3D3");

        $('#dmgmatloc').css("border","2px solid #ec1313");
        alert("Provide the location where you kept the damaged material");
        $('#dmgmatloc').focus();
        return false;
      }

      else if( lbrexp ==''){
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm').css("border","1px solid #D3D3D3");

        $('#lbrexp').css("border","2px solid #ec1313");
        alert("Provide total labour expenses");
        $('#lbrexp').focus();
        return false;
      }

      else if (!lbrexp.match(numbers)) {
        $('#lbrexp').css("border","2px solid #ec1313");
        alert("Provide the labour amount in numbers");
        $('#lbrexp').focus();
        return false;
      }

      else if( fuelexp == ''){	
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp').css("border","1px solid #D3D3D3");

        $('#fuelexp').css("border","2px solid #ec1313");
        alert("Provide total fuel expenses");
        $('#fuelexp').focus();
        return false;
      }

      else if (!fuelexp.match(numbers)) {
        $('#fuelexp').css("border","2px solid #ec1313");
        alert("Provide the fuel amount in numbers");
        $('#fuelexp').focus();
        return false;
      }

      else if( otherexp == ''){  
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp').css("border","1px solid #D3D3D3");

        $('#otherexp').css("border","2px solid #ec1313");
        alert("Provide other expenses in total");
        $('#otherexp').focus();
        return false;
      }

      else if (!otherexp.match(numbers)) {
        $('#otherexp').css("border","2px solid #ec1313");
        alert("Provide other total amount in numbers");
        $('#otherexp').focus();
        return false;
      }

      else if( otherexpdtls == ''){  
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp').css("border","1px solid #D3D3D3");

        $('#otherexpdtls').css("border","2px solid #ec1313");
        alert("Mention other expenses briefly");
        $('#otherexpdtls').focus();
        return false;
      }

      else if( wrkdtls == ''){  
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp, #otherexpdtls').css("border","1px solid #D3D3D3");

        $('#wrkdtls').css("border","2px solid #ec1313");
        alert("Briefly describe your today's work details");
        $('#wrkdtls').focus();
        return false;
      }

      else if( wrkpic == ''){  
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #wrkdtls').css("border","1px solid #D3D3D3");

        $('#wrkpic').css("border","2px solid #ec1313");
        alert("Provide a pic during work time");
        $('#wrkpic').focus();
        return false;
      }

      else if( cuscntct == ''){  
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #wrkdtls, #wrkpic').css("border","1px solid #D3D3D3");

        $('#cuscntct').css("border","2px solid #ec1313");
        alert("Provide Customer's contact number");
        $('#cuscntct').focus();
        return false;
      }

      else if( complaint_status == ''){  
        $('#sitepic, #geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #wrkdtls, #wrkpic, #cuscntct').css("border","1px solid #D3D3D3");

        $('#complaint_status').css("border","2px solid #ec1313");
        alert("Select the status of the complaint by the end of the day");
        $('#complaint_status').focus();
        return false;
      }

      else {
        return true;
      }

    });
  });

</script>

<script>
  $(document).ready(function() {
    $("#sid").change(function() { 
      var state_id = $(this).val();
      if(state_id != "") {
        $.ajax({
          url:"district.php",
          data:{sid:state_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#did").html(resp);
          }
        });
      } else {
        $("#did").html("<option value=''>Select A State First</option>");
      }
    });
  });
</script>
<script>
  $(document).ready(function() {
    $("#did").change(function() { 
      var district_id = $(this).val();
      if(district_id != "") {
        $.ajax({
          url:"block.php",
          data:{did:district_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#bid").html(resp);
          }
        });
      } else {
        $("#bid").html("<option value=''>Select A District First</option>");
      }
    });
  });
</script>
<script>
  $(document).ready(function() {
    $("#bid").change(function() { 
      var block_id = $(this).val();
      if(block_id != "") {
        $.ajax({
          url:"gp.php",
          data:{bid:block_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#gpid").html(resp);
          }
        });
      } else {
        $("#gpid").html("<option value=''>Select A Block First</option>");
      }
    });
  });
</script>
<script>
  $(document).ready(function() {
    $("#gpid").change(function() { 
      var gp_id = $(this).val();
      if(gp_id != "") {
        $.ajax({
          url:"village.php",
          data:{gpid:gp_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#vid").html(resp);
          }
        });
      } else {
        $("#vid").html("<option value=''>Select A Gram Panchayat First</option>");
      }
    });
  });
</script>

<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addProblem"); //Fields wrapper
    var add_button      = $(".AddPrblm"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-4"><div class="form-group"> <label for="prblm">Problem</label><textarea name="prblm[]" id="prblm" class="form-control" rows="3" placeholder="Problem faced during work" style="resize: none;"></textarea></div></div><div class="col-lg-6"><div class="form-group"> <label for="actiontkn">Action Taken</label><textarea name="actiontkn[]" id="actiontkn" class="form-control" rows="3" placeholder="Actions taken for the problem" style="resize: none;"></textarea></div></div><label>Action</label><br><button class="btn btn-danger remove_problem" style="margin-top:5px;">Remove</button></div>'); //add input box

      }
    });

    $(wrapper).on("click",".remove_problem", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); x--;
    });
  });
</script>

<script type="text/javascript">
  $(document).ready(function() {
    var maxfields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addMaterial"); //Fields wrapper
    var addbtn      = $(".Add"); //Add button ID
   
    var i = 1; //initlal text box count
    $(addbtn).click(function(e){ //on add input button click
      e.preventDefault();
      if(i < maxfields){ //max input box allowed
        i++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-4"><div class="form-group"><label for="materials">Select Material</label><select class="form-control" name="materials[]" id="materials"><option value="">------ SELECT ------</option><?php $qry = "SELECT * FROM `fin_material` where `status`='1' ORDER BY `id`"; $fqry = mysqli_query($con, $qry); while ($getqry = mysqli_fetch_object($fqry)) { echo '<option value="'. $getqry->material_name . '">' . $getqry->material_name .'</option>'; }?></select></div></div><div class="col-lg-5"><div class="form-group"><label for="matslno">Material Serial No.</label><input type="text" class="form-control" name="matslno[]" id="matslno" autocomplete="off"></div></div><label>Action</label><br><button class="btn btn-danger remove_material">Remove</button></div>'); //add input box

      }
    });

    $(wrapper).on("click",".remove_material", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); i--;
    });
  });
</script>

<script type="text/javascript">
  $(function () {
    $("#matcheck").click(function () {
      if ($(this).is(":checked")) {
        $("#materials").removeAttr("disabled");
        $("#matslno").removeAttr("disabled");
        $("#add").removeAttr("disabled");
        $("#materials").focus();
      }
      else {
        $("#materials").attr("disabled", "disabled");
        $("#matslno").attr("disabled", "disabled");
        $("#add").attr("disabled", "disabled");
        $("#materials").val("");
        $("#matslno").val("");
        $("#materials").removeAttr("style");
        $("#matslno").removeAttr("style");
       // $("#delete").trigger( "click" ); 
        $('.newMaterial').css('display','none');

      }
    });
  });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $("input[type='radio']").change(function(){
      if($(this).val()=="No"){
        $("#displayreason").show();
      }
      else {
        $("#displayreason").hide();
      }
      });
  });
</script>

<script>
   $(function () {
      $('#datetimepicker1,#datetimepicker2,#datetimepicker3').datetimepicker({
          format:'DD-MM-YYYY LT',
           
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
                    <h3 class="page-header" style="font-weight: bolder; color: #7c8788;">Add Site Report For Complaint Ticket Number: <?php echo $fetch->ticket_number; ?></h3>
                </div>
                <!-- /.col-lg-12 -->
				      </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
		            <span style="float:right;">
                  <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-danger btn-xs" style="font-weight: bold;">Back</button>
        				</span>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

            <!-- START OF WORKING-PROJECT -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Project You Are Working Under:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-6">
                  <div class="form-group">
                      <label for="costcent">Cost Center</label>
                      <select name="costcent" id="costcent" class="form-control">
                        <option value="<?php echo $fetch->pid; ?>"><?php echo $fetch->pname; ?></option>
                      </select>
                  </div>
                </div>
              </div>
            </fieldset>
            <!-- END OF WORKING-PROJECT -->

            <!-- START OF SITE-DETAILS -->
    				<fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Site Details:</b></h5></legend>
    				  <div class="col-lg-12">
                <div class="col-lg-4">
    				      <div class="form-group">
                      <label for="sname">State</label>
                      <select name="sid" id="sid" class="form-control" required>
                        <option value="<?php echo $fetch->sid; ?>"><?php echo $fetch->State; ?></option>
                      </select>
                  </div>
    				    </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="dname">District</label>
                      <select name="did" id="did" class="form-control" required>
                        <option value="<?php echo $fetch->did; ?>"><?php echo $fetch->District; ?></option>
                      </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="bname">Block</label>
                      <select name="bid" id="bid" class="form-control" required>
                        <option value="<?php echo $fetch->bid; ?>"><?php echo $fetch->Block; ?></option>
                      </select>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="gpname">Gram Panchayat</label>
                    <select name="gpid" id="gpid" class="form-control" required>
                      <option value="<?php echo $fetch->gpid; ?>"><?php echo $fetch->Gram_Panchayat; ?></option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="vname">Village</label>
                    <select name="vid" id="vid" class="form-control" required>
                      <option value="<?php echo $fetch->vid; ?>"><?php echo $fetch->Village; ?></option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="sitepic">Site Photo</label>
                    <input type="file" name="sitepic" id="sitepic" class="form-control">
                  </div>
                </div>
              </div>
    				</fieldset>
            <!-- END OF SITE-DETAILS -->

            <!-- START OF WORK-DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Work Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="geoloc">Journey Started From</label>
                    <input type="text" name="geoloc" id="geoloc" class="form-control" placeholder="Location" autocomplete="off">
                  </div>  
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="geotime">Starting Time With Date</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type='text' class="form-control" name="geotime" id="geotime" />
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>  
                  </div>
                </div>  
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="sitereachtime">Reached Site At</label>
                    <div class='input-group date' id='datetimepicker2'>
                      <input type='text' class="form-control" name="sitereachtime" id="sitereachtime" />
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="lstloc">Last Location</label>
                    <input type="text" name="lstloc" id="lstloc" class="form-control" placeholder="Last Worked Place" autocomplete="off">
                  </div>  
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="comptime">Closure/Completion Time</label>
                    <div class='input-group date' id='datetimepicker3'>
                      <input type='text' class="form-control" name="comptime" id="comptime" />
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>  
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="discvr">Distance Covered</label>
                    <div class="input-group">
                      <input type="text" name="discvr" id="discvr" class="form-control" placeholder="in kms" autocomplete="off">
                      <span class="input-group-addon"><b>KMs</b></span>
                    </div>
                  </div>  
                </div>
              </div>

              <!-- START OF ADD-PROBLEM -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Problems Faced During Work</b></h6></legend>
                    <div class="addProblem">
                      <div class="col-lg-12">
                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="prblm">Problem</label>
                            <textarea name="prblm[]" id="prblm" class="form-control" rows="3" placeholder="Problem faced during work" style="resize: none;"></textarea>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label for="actiontkn">Action Taken</label>
                            <textarea name="actiontkn[]" id="actiontkn" class="form-control" rows="3" placeholder="Actions taken for the problem" style="resize: none;"></textarea>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label>Add More Issues</label>
                            <div id="AddPrblm">
                              <button class="btn btn-primary AddPrblm" id="addprblm">Add</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                  </fieldset>
                </div>
              </div>
              <!-- END OF ADD-PROBLEM -->         

              <!-- START OF MATERIAL-REPLACEMENT -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Material Replaced ?</b></h6></legend>
                    <div class="col-lg-12">
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="matcheck">Check If Any Materials Replaced</label><br>
                          <input type="checkbox" name="matcheck" id="matcheck">
                        </div>
                      </div>
                      <div class="col-lg-9">
                        <div class="addMaterial">
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                              <div class="form-group">
                                <label for="materials">Select Material</label>
                                <select class="form-control" name="materials[]" id="materials" disabled="disabled">
                                  <option value="">------ SELECT ------</option>
                                  <?php

                                    $qry = "SELECT * FROM `fin_material` where `status`='1' ORDER BY `id`";
                                    $fqry = mysqli_query($con, $qry);

                                    while ($getqry = mysqli_fetch_object($fqry)) {
                                      echo '<option value="'. $getqry->material_name . '">' . $getqry->material_name .'</option>';
                                    }
                                  ?>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-5">
                              <div class="form-group">
                                <label for="matslno">Material Serial No.</label>
                                <input type="text" class="form-control" name="matslno[]" id="matslno" disabled="disabled">
                              </div>
                            </div>
                            <div class="col-lg-3">
                              <div class="form-group">
                                <label>Add More Material</label>
                                <div id="Add">
                                  <a href="javascript:void(0)" class="btn btn-primary Add" id="add" disabled="disabled">Add</a>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </fieldset>
                </div>
              </div>
              <!-- END OF MATERIAL-REPLACEMENT -->

              <!-- START OF MATERIAL-WARRENTY-STATUS -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Material Warrenty Status</b></h6></legend>
                    <div class="col-lg-12">
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="wrntclm">Material Warranty Claimed Or Not?</label><br>
                          <input type="radio" name="wrntclm" id="wrntclm" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="wrntclm" id="wrntclm" value="No"> No
                        </div>
                      </div>
                      <div class="col-lg-9" id="displayreason" style="display: none;">
                        <div class="form-group">
                          <label for="nowrntclm">If No, Mention Why?</label>
                          <textarea name="nowrntclm" id="nowrntclm" class="form-control" rows="2" placeholder="Mention properly why the material warrenty was not claimed" style="resize: none;"></textarea>
                        </div>
                      </div>
                    </div>
                  </fieldset>
                </div>
              </div>
              <!-- END OF MATERIAL-WARRENTY-STATUS -->

              <!-- START OF DAMAGED-MATERIAL-STORAGE -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Damaged Material Storage</b></h6></legend>
                    <div class="col-lg-12">
                      <div class="col-lg-6">
                        <div class="form-group">
                          <label for="dmgmatloc">Storage Location Of The Damaged Material</label>
                          <input type="text" name="dmgmatloc" id="dmgmatloc" class="form-control" placeholder=" Location where the damaged material has been kept" autocomplete="off">
                        </div>
                      </div>
                    </div>
                  </fieldset>
                </div>
              </div>
              <!-- END OF DAMAGED-MATERIAL-STORAGE -->

              <!-- START OF EXPENSES -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                  <legend><h6><b style="color: #ce2727;">Expenses Made:</b></h6></legend>
                  <div class="col-lg-12">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="lbrexp">Labour Expenses</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="lbrexp" id="lbrexp" class="form-control" placeholder="9699.99" autocomplete="off">
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="fuelexp">Fuel Expenses</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="fuelexp" id="fuelexp" class="form-control" placeholder="9699.99" autocomplete="off">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="col-lg-5">
                      <div class="form-group">
                        <label for="otherexp">Other Expenses</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="otherexp" id="otherexp" class="form-control" placeholder="9699.99" autocomplete="off">
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-7">
                      <div class="form-group">
                        <label for="otherexpdtls">Mention Briefly About Other Expenses</label>
                        <textarea class="form-control" rows="3" name="otherexpdtls" id="otherexpdtls" style="resize: none;" placeholder="Mention in details about the other expenses"></textarea>
                      </div>
                    </div>
                  </div>
                </fieldset>
                </div>
              </div>

              <!-- END OF EXPENSES -->
              <div class="col-lg-12">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="wrkdtls">Work Details In Brief</label>
                    <textarea class="form-control" rows="4" name="wrkdtls" id="wrkdtls" style="resize: none;" placeholder="Describe your today's work in details"></textarea>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="wrkpic">Photo During Work</label>
                    <input type="file" name="wrkpic" id="wrkpic" class="form-control">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="cuscntct">Customer's Contact Number</label>
                    <input type="text" name="cuscntct" id="cuscntct" class="form-control">
                  </div>
                </div> 
              </div>   
            </fieldset>
            <!-- END OF WORK-DETAILS -->

            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Complaint Status:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="complaint_status">Complaint Status By The End Of The Day</label>
                    <select class="form-control" name="complaint_status" id="complaint_status">
                      <?php
                        $sql = mysqli_query($con, "SELECT * FROM mstr_status");
                        while ($result = mysqli_fetch_object($sql)) {
                      ?>
                      <option value="<?php echo $result->id; ?>"><?php echo $result->sname; ?></option>
                      <?php } ?>
                    </select>
                </div>
              </div>
            </fieldset>

            <div class="col-lg-12">
    				   <input type="submit" name="usrsbmt" id="usrsbmt" value="ADD REPORT" class="btn btn-success mr-2" style="float:right;">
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
