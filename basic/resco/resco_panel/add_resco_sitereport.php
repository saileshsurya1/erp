<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>


<?php
error_reporting(0);

  $id=$_GET['id'];

  $qry = mysqli_query($con,"SELECT a.*,b.pname,c.spname,d.sname as status,a.created_on as created_dt,i.unit FROM `main_complaints` a,  `prj_project` b,`prj_subproject` c, `mstr_status` d ,`resco_prjdetails` i WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`complaint_status`=d.`id` AND a.`status`='2' AND a.`hid`=i.`unit` AND a.`id`=".$id." GROUP BY a.`ticket_number` ");

  $fetch = mysqli_fetch_object($qry);
?>

<?php
            $history="-1"; // Variable set for History back to just 1 recent page.
            $wrntclm = '';
            $nowrntclm='';
            $dmgmatloc='';
            $prblm = '';
            $actiontkn='';
            $organisation='';
            $godown = '';
            $materials='';
            $matslno='';
         function uploadImage($file,$folderpath)
               {
                 $info = getimagesize($file['tmp_name']);
                     if (isset($info['mime'])) 
                     {
                        if ($info['mime'] == "image/jpeg")
                         {
                           $img = imagecreatefromjpeg($file['tmp_name']);
                         } elseif ($info['mime'] == "image/png") 
                         {
                            $img = imagecreatefrompng($file['tmp_name']);
                         } else 
                         {
                             return "Only select jpg or png image";
                         }
                        if (isset($img)) 
                        {
                          $output_image = time() . '.jpg';
                          $output_path = $folderpath . $output_image;
                          if (move_uploaded_file($file['tmp_name'], $output_path)) 
                          {
                            imagejpeg($img, $output_path, 40);
                            return $output_image;
                          }
                        }
                     } else 
                     {
                       return "Only select jpg or png image";
                     }
                }
  if(isset($_POST['usrsbmt'])) // Add query
  { 
            $id = $_GET['id'];
            $ticket_number = $fetch->ticket_number;
            $complaint_by = $fetch->complaintby_id;
            $hid = $fetch->unit;
            $empid = $_SESSION['ERP_SESS_ID'];
            $empfname = $_SESSION['ERP_SESS_FULLNAME'];
            $costcent = $_POST['costcent'];
            $sub_proj = $_POST['sub_proj'];
            $sid ="";
            $did = "";
            $bid = "";
            $gpid = "";
            $vid = "";
            $geoloc = mysqli_real_escape_string($con,$_POST['geoloc']);
            $geotime = date("Y-m-d H:i:s", strtotime($_POST['geotime']));
            $sitereachtime = date("Y-m-d H:i:s", strtotime($_POST['sitereachtime']));
            $lstloc = mysqli_real_escape_string($con,$_POST['lstloc']);
            $comptime = date("Y-m-d H:i:s", strtotime($_POST['comptime']));
            $discvr = mysqli_real_escape_string($con,$_POST['discvr']);
            $wrntclm = mysqli_real_escape_string($con,$_POST['wrntclm']);
            $nowrntclm = mysqli_real_escape_string($con, $_POST['nowrntclm']);
            $dmgmatloc = mysqli_real_escape_string($con, $_POST['dmgmatloc']);
            $lbrexp = mysqli_real_escape_string($con, $_POST['lbrexp']);
            $fuelexp = mysqli_real_escape_string($con, $_POST['fuelexp']);
            $otherexp = mysqli_real_escape_string($con, $_POST['otherexp']);
            $otherexpdtls = mysqli_real_escape_string($con, $_POST['otherexpdtls']);
            // $cuscntct = $_POST['cuscntct'];
            $wrkdtls = mysqli_real_escape_string($con, $_POST['wrkdtls']);
            $complaint_status = $_POST['complaint_status'];
            $created_on = date('Y-m-d H:i:s');
            $unique_id = rand(10000,1000000);
            $sitepic_name = uploadImage($_FILES['sitepic'],'images/sites/');
            $befrpic_name = uploadImage($_FILES['befrpic'],'images/beforewrk/');
            $wrkpic_name = uploadImage($_FILES['wrkpic'],'images/works/');
            $aftrpic_name = uploadImage($_FILES['aftrpic'],'images/afterwrk/');
            $lbrpic_name = uploadImage($_FILES['lbrpic'],'images/labourpics/');
            $fuelpic_name = uploadImage($_FILES['fuelpic'],'images/fuelpics/');
            $insquery = "INSERT INTO `main_sitereports` (`unique_id`, `complaint_id`, `complaint_by`, `ticket_number`, `empid`, `empfname`, `costcent`,  `sub_proj`,`sid`, `did`, `bid`, `gpid`, `vid`,`hid`, `geoloc`, `geotime`, `sitereachtime`, `lstloc`, `comptime`, `discvr`, `wrntclm`, `nowrntclm`, `dmgmatloc`, `lbrexp`, `fuelexp`, `otherexp`, `otherexpdtls`, `sitepic`, `befrpic`, `wrkpic`, `aftrpic`, `lbrpic`, `fuelpic`, `wrkdtls`, `cuscntct`, `created_on`, `complaint_status`, `status`) VALUES ('$unique_id', '$id', '$complaint_by' , '$ticket_number', '$empid', '$empfname', '$costcent', '$sub_proj','$sid', '$did', '$bid', '$gpid', '$vid','$hid', '$geoloc', '$geotime', '$sitereachtime', '$lstloc', '$comptime', '$discvr', '$wrntclm', '$nowrntclm', '$dmgmatloc', '$lbrexp', '$fuelexp', '$otherexp', '$otherexpdtls', '$sitepic_name', '$befrpic_name', '$wrkpic_name', '$aftrpic_name', '$lbrpic_name', '$fuelpic_name', '$wrkdtls', '', '$created_on', '$complaint_status', '1')";
             $sql = mysqli_query($con, $insquery);
             $last_id = mysqli_insert_id($con);
             $insertValuesSQL = uploadImage($_FILES['othrpics'],'images/otherpics/');
              // Insert image file name into database
              $insert = mysqli_query($con,"INSERT INTO main_sitereports_otherpics (unique_id,ticket_number,othrpics,created_on,status) VALUES ('$unique_id','$ticket_number','$insertValuesSQL','$created_on','1')");
              if($insert){
                $errorUpload = !empty($errorUpload)?'Upload Error: '.$errorUpload:'';
                $errorUploadType = !empty($errorUploadType)?'File Type Error: '.$errorUploadType:'';
                $errorMsg = !empty($errorUpload)?'<br/>'.$errorUpload.'<br/>'.$errorUploadType:'<br/>'.$errorUploadType;
                $statusMsg = "Files are uploaded successfully.".$errorMsg;
              }
              else {
                $statusMsg = "Sorry, there was an error uploading your file.";
              }
              if($sql){
                $num_results = count($_POST['prblm']);
                       for($i = 0; $i < $num_results; $i++) 
                       {
                             $prblm = $_POST['prblm'][$i];
                             $actiontkn = $_POST['actiontkn'][$i];
                             $inquery = "INSERT INTO `main_problems` (`prblm`, `actiontkn`, `unique_id`, `created_on`, `status`) VALUES ('$prblm', '$actiontkn', '$unique_id', '$created_on', '1')";
                             $newsql = mysqli_query($con, $inquery);
                       }
              if($sql){
          $numresults = count($_POST['materials']);
                   for($j = 0; $j < $numresults; $j++) 
                   {
                       $organisation = $_POST['organisation'][$j];
                       $godown = $_POST['godown'][$j];
                       $materials = $_POST['materials'][$j];
                       $matslno = $_POST['matslno'][$j];
                       $query = "INSERT INTO `main_materials_replaced` (`organisation`,`godown`,`materials`,`matslno`, `unique_id`, `created_on`, `status`) VALUES ('$organisation','$godown','$materials','$matslno', '$unique_id', '$created_on', '1')";
                       $que = mysqli_query($con, $query);
                    }
                   }         
           $up="UPDATE `main_complaints` SET `complaint_status`='$complaint_status' WHERE `id`=".$id;
           $upsql = mysqli_query($con , $up);
              if($upsql)
               {
                   $msg = "<p style='color:#1578a5;'><strong>Report submitted & Complaint status updated successfully</strong></p>";
                   $history="-2";
               }
           else
              {
                $msg = "<p style='color:#1578a5;'><strong>Report can't be submitted</strong></p>";
              }
           }
         else 
         {
                $msg = "<p style='color:#1578a5;'><strong>Your Report Has Already Been Submitted</strong></p>";
         }
        $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$empid' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$empid'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
         $fetchsql=mysqli_fetch_object($ftchmstrdata);
         $nam=$fetchsql->dept_head;
         $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$costcent);
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;
         $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`=".$sub_proj);
         $efqs=mysqli_fetch_object($esq);
         $sprj_name=$efqs->spname;
         $amount = "";
         $apprv_id ="$complaint_by, $nam";
         $created_id = $empid;
         $msg = "Site Report Of  ticket number  ".  $ticket_number . " is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for Project ". $prj_name  . " and Subproject " . $sprj_name ;
         $page_url = "resco/resco_panel/all_resco_complain.php";
         sendWfnotification($con,$msg,$last_id,"Resco Site Report Message",$ticket_number,$amount,$apprv_id,$page_url,$created_id);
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
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>
      <script>
     // Form Validation ce2727  ce2727
      $(document).ready(function(){
      $("#usrsbmt").click(function(){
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
      var dmgmatloc = $("#dmgmatloc").val();
      var lbrexp = $("#lbrexp").val();
      var fuelexp = $("#fuelexp").val();
      var otherexp = $("#otherexp").val();
      var otherexpdtls = $("#otherexpdtls").val();
      var sitepic = $("#sitepic").val();
      var befrpic = $("#befrpic").val();
      var wrkpic = $("#wrkpic").val();
      var aftrpic = $("#aftrpic").val();
      var lbrpic = $("#lbrpic").val();
      var fuelpic = $("#fuelpic").val();
      var othrpics = $("#othrpics").val();
      var wrkdtls = $("#wrkdtls").val();
      // var cuscntct = $("#cuscntct").val();
      var complaint_status = $("#complaint_status").val();
      // Checking for Blank Fields.
      var numbers = /^[0-9]+\.?[0-9]*$/;

      if( geoloc ==''){

        $('#geoloc').css("border","2px solid #ec1313");
        alert("Provide the location where you started your work");
        $('#geoloc').focus();
        return false;
      }

      else if( geotime ==''){
        $('#geoloc').css("border","1px solid #D3D3D3");

        $('#geotime').css("border","2px solid #ec1313");
        alert("Provide the exact time when you started your journey");
        $('#geotime').focus();
        return false;
      }

      else if( sitereachtime ==''){
        $('#geoloc, #geotime').css("border","1px solid #D3D3D3");

        $('#sitereachtime').css("border","2px solid #ec1313");
        alert("Provide the exact time when you started your work at the site");
        $('#sitereachtime').focus();
        return false;
      }

      else if( lstloc ==''){
        $('#geoloc, #geotime, #sitereachtime').css("border","1px solid #D3D3D3");

        $('#lstloc').css("border","2px solid #ec1313");
        alert("Provide the last location where you finished your work at the end of the day");
        $('#lstloc').focus();
        return false;
      }

      else if( comptime ==''){
        $('#geoloc, #geotime, #sitereachtime, #lstloc').css("border","1px solid #D3D3D3");

        $('#comptime').css("border","2px solid #ec1313");
        alert("Provide the exact time when you finished your work today");
        $('#comptime').focus();
        return false;
      }

      else if( discvr ==''){
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime').css("border","1px solid #D3D3D3");

        $('#discvr').css("border","2px solid #ec1313");
        alert("Provide the total distance you covered today");
        $('#discvr').focus();
        return false;
      }
      else if( sitepic ==''){
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp, #otherexpdtls').css("border","1px solid #D3D3D3");

        $('#sitepic').css("border","2px solid #ec1313");
        alert("Provide a photo of the site/location");
        $('#sitepic').focus();
        return false;
      }
      else if( befrpic ==''){
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic').css("border","1px solid #D3D3D3");

        $('#befrpic').css("border","2px solid #ec1313");
        alert("Provide a photo of the material before repairing");
        $('#befrpic').focus();
        return false;
      }
       else if( wrkpic == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic, #befrpic').css("border","1px solid #D3D3D3");

        $('#wrkpic').css("border","2px solid #ec1313");
        alert("Provide a pic during work time");
        $('#wrkpic').focus();
        return false;
      }
       else if( aftrpic == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic, #befrpic, #wrkpic').css("border","1px solid #D3D3D3");

        $('#aftrpic').css("border","2px solid #ec1313");
        alert("Provide a photo after repairing the material or installing the new material");
        $('#aftrpic').focus();
        return false;
      }
      else if( wrkdtls == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic, #befrpic, #wrkpic, #aftrpic').css("border","1px solid #D3D3D3");

        $('#wrkdtls').css("border","2px solid #ec1313");
        alert("Briefly describe your today's work details");
        $('#wrkdtls').focus();
        return false;
      }
      else if( complaint_status == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp, #otherexpdtls,  #sitepic, #befrpic, #wrkpic, #aftrpic, #wrkdtls, #cuscntct').css("border","1px solid #D3D3D3");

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
        $("#godown").change(function() { 
          var gdwn_id = $(this).val();
          if(gdwn_id != "") {
            $.ajax({
              url:"get_resco_materials.php",
              data:{godown_id:gdwn_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                   $("#materials").html(resp);
              }
            });
          }
          else {
        $("#materials").html("<option value=''>Select A Godown First</option>");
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
    
        $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-4"><div class="form-group"> <label for="prblm">Problem</label><textarea name="prblm[]" id="prblm" class="form-control" rows="3" placeholder="Problem faced during work" style="resize: none;" required></textarea></div></div><div class="col-lg-6"><div class="form-group"> <label for="actiontkn">Action Taken</label><textarea name="actiontkn[]" id="actiontkn" class="form-control" rows="3" placeholder="Actions taken for the problem" style="resize: none;" required></textarea></div></div><label>Action</label><br><button class="btn btn-danger remove_problem" style="margin-top:5px;">Remove</button></div>'); //add input box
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
    var z = 2;
    $(addbtn).click(function(e){ //on add input button click
      e.preventDefault();
      if(i < maxfields){ //max input box allowed
        i++; //text box increment
                   // var item = i;

        $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-3"><div class="form-group"><label for="organisation">Select Organisation</label><select class="form-control" name="organisation[]" id="organisation'+i+'" required><option value="">------ SELECT ------</option><?php $qry = "SELECT * FROM prj_organisation WHERE status = '1'"; $fqry = mysqli_query($con, $qry); while ($getqry = mysqli_fetch_object($fqry)) { echo '<option value="'. $getqry->id. '">' . $getqry->organisation .'</option>'; }?></select></div></div><div class="col-lg-3"><div class="form-group"><label for="godown">Select Godown</label><select class="form-control" name="godown[]" id="godown'+i+'" required><option value="">------ SELECT ------</option><?php $qry = "SELECT * FROM prj_inventory WHERE status = '1' "; $fqry = mysqli_query($con, $qry); while ($getqry = mysqli_fetch_object($fqry)) { echo '<option value="'. $getqry->id . '">' . $getqry->inventory_name .'</option>'; }?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="materials">Select Material</label><select class="form-control" name="materials[]" id="materials'+i+'" required><option value="">------ No Data ------</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="qty">Quantity</label><input type="number" name="matslno[]" id="qty'+i+'" class="form-control" placeholder="Enter Required Quantity" > </div></div><label>Action</label><br><button class="btn btn-danger remove_material">Remove</button></div>'); //add input box

      }
     // $('#Add').on('click',function() {

        $("#godown"+z).change(function() { 
                

          var gdwn_id = $(this).val();

          if(gdwn_id != "") {

            $.ajax({
                                     

              url:"get_materials.php",
              data:{godown_id:gdwn_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                   $("#materials"+i).html(resp);
              }
            });
          }
          else {
        $("#materials"+i).html("<option value=''>Select A Godown First</option>");
      }
        });
     z++;
    });

    $(wrapper).on("click",".remove_material", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); i--;
    });
  });


</script>
<script type="text/javascript">
$(document).ready(function(){
$(".details").hide();
  $("#btndlt").click(function(){
    $(".details").toggle();
  });
});
</script>
<script type="text/javascript">
$(document).ready(function(){
$(".addbtndlts").hide();
  $("#btndlts").click(function(){
    $(".addbtndlts").toggle();
  });
});
</script>
<script type="text/javascript">
  $(function () {
    $("#matcheck").click(function () {
      if ($(this).is(":checked")) {
        $(".addMaterial").show();

        $("#materials").removeAttr("disabled");
        $("#matslno").removeAttr("disabled");
        $("#add").removeAttr("disabled");
        $("#materials").focus();
      }
      else {
         $(".addMaterial").hide();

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
$(".statusdetails").hide();
  $("#stacheck").click(function(){
    $(".statusdetails").toggle();
  });
});
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $("input[name='wrntclm']").change(function(){
      if($(this).val()=="No"){
        $("#nowrntclm").attr("required",true);
        $("#displayreason").show();
      }
      else {
        $("#displayreason").hide();
      }
      });
  });
</script>
<script type="text/javascript">
  $(document).ready(function(){
    $("input[name='storlclm']").change(function(){
      if($(this).val()=="Yes"){
        $("#dmgmatloc").attr("required",true);
        $("#displaysloc").show();
      }
      else {
        $("#displaysloc").hide();
      }
      });
  });
</script>
<script type="text/javascript">
  $(document).ready(function(){
    $("input[name='procheck']").change(function(){
      if($(this).val()=="Yes"){
        $("#prblm").attr("required",true);
        $("#actiontkn").attr("required",true);

        $(".addProblem").show();
      }
      else {
        $(".addProblem").hide();
      }
      });
  });
</script>
<script type="text/javascript">
  $(document).ready(function(){
    $("input[name='matcheck']").change(function(){
      if($(this).val()=="Yes"){
        $("#organisation").attr("required",true);
        $("#godown").attr("required",true);
        $("#materials").attr("required",true);
        $("#qty").attr("required",true);
        $(".addMaterials").show();
      }
      else {
        $(".addMaterials").hide();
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
               
          <?php require_once('../../header.php'); // include Header Portion ?>
                 
          <?php require_once('../../menu.php'); // include Menu Portion ?>
              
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
                <?php if(isset($statusMsg)) { echo "<i style=color:#33D15B;>".$statusMsg."</i>"; } ?>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
          <legend><h5><b style="color: #ce2727;">Projects & Site Details You Are Working Under:<input type="checkbox" name="btndlt" id="btndlt"></b> </h5></legend>
              <div class="details" >

            <!-- START OF WORKING-PROJECT -->
            <fieldset style="margin-left: 10px;">
              <!-- <legend><h5><b style="color: #ce2727;">Project & Subproject Details:</b> </h5></legend> -->
               <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="costcent">Project Name</label>
                      <select name="costcent" id="costcent" class="form-control" readonly >
                        <option value="<?php echo $fetch->costcent; ?>"><?php echo $fetch->pname; ?></option>
                      </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="costcent">SubProject Name</label>
                      <select name="sub_proj" id="sub_proj" class="form-control" readonly>
                        <option value="<?php echo $fetch->sub_proj; ?>"><?php echo $fetch->spname; ?></option>
                      </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="sname">Unit</label>
                      <select name="sid" id="sid" class="form-control" required readonly>
                        <option value="<?php echo $fetch->unit; ?>"><?php echo $fetch->unit; ?></option>
                      </select>
                  </div>
                </div>
              </div>
            </fieldset>
          </div>
            <!-- END OF SITE-DETAILS -->

            <!-- START OF WORK-DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #ce2727;">Work Details:</b></h5></legend>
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
                      <input type='text' class="form-control" name="geotime" id="geotime" autocomplete="off">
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
                      <input type='text' class="form-control" name="sitereachtime" id="sitereachtime" autocomplete="off">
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
                      <input type='text' class="form-control" name="comptime" id="comptime" autocomplete="off">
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
                      <input type="text" name="discvr" id="discvr" class="form-control" onkeypress="return validateNumber(event);" placeholder="in kms" autocomplete="off">
                      <span class="input-group-addon"><b>KMs</b></span>
                    </div>
                  </div>  
                </div>
              </div>
 <!-- START OF WORK DETAILS IN BRIEF -->

            <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Work Details In Brief <span>*</span>: <input type="checkbox" name="btndlts" id="btndlts"></b></h6></legend>
                 <div class="addbtndlts" style="display: none;">
                    <div class="col-lg-12">
                      <div class="col-lg-8">
                        <div class="form-group">
                          <label for="wrkdtls">Work Details In Brief</label>
                          <textarea class="form-control" rows="3" name="wrkdtls" id="wrkdtls" style="resize: none;" placeholder="Describe your today's work in details"></textarea>
                        </div>
                      </div>
                    </div>
                  </div>
                  </fieldset>
                </div>
              </div>
     <!-- END OF WORK DETAILS IN BRIEF -->
              <!-- START OF ADD-PROBLEM -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Problems Faced During Work <label for="procheck">Click On Yes If Any Problem Faced During Work</label>
                        <input type="radio" name="procheck" id="procheck" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="procheck" id="procheck" value="No"> No</b></b></h6></legend>
                    <div class="addProblem" style="display: none;">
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
                          <input type="text" name="lbrexp" id="lbrexp" class="form-control" onkeypress="return validateNumber(event);" placeholder="9699.99" autocomplete="off">
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                          <label for="lbrpic">Photo With All Labours</label>
                          <input type="file" name="lbrpic" id="lbrpic" class="form-control">
                        </div>
                      </div>
                   </div>
                  <div class="col-lg-12">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="fuelexp">Fuel Expenses</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="fuelexp" id="fuelexp" class="form-control" onkeypress="return validateNumber(event);" placeholder="9699.99" autocomplete="off">
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                          <label for="fuelpic">Photo Proof of Fuel Expenses</label>
                          <input type="file" name="fuelpic" id="fuelpic" class="form-control">
                        </div>
                      </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="col-lg-3">
                      <div class="form-group">
                        <label for="otherexp">Other Expenses</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="otherexp" id="otherexp" class="form-control" placeholder="9699.99" onkeypress="return validateNumber(event);" autocomplete="off">
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                          <label for="othrpics">Photo Proofs of Other Expenses</label>
                          <input type="file" name="othrpics" id="othrpics" class="form-control" multiple>
                        </div>
                      </div>
                    <div class="col-lg-6">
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
              <!-- PHOTOS GALLERY -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Photos Gallery:</b><small style="color: #ce2727; padding-left: 20px; font-weight: bolder; font-size: 11px;"></small></h6></legend>                    
                    <div class="col-lg-12">
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="sitepic">Site Photo <span>*</span> :</label>
                          <input type="file" name="sitepic" id="sitepic" class="form-control">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="befrpic">Before Repair Photo <span>*</span> :</label>
                          <input type="file" name="befrpic" id="befrpic" class="form-control">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="wrkpic">Photo During Work/Repair <span>*</span> :</label>
                          <input type="file" name="wrkpic" id="wrkpic" class="form-control">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="aftrpic">After Repair Photo <span>*</span> :</label>
                          <input type="file" name="aftrpic" id="aftrpic" class="form-control">
                        </div>
                      </div>
                    </div>
                
                  </fieldset>
                </div>
              </div>
              <!-- END OF PHOTOS GALLERY -->
            </fieldset>
            <!-- END OF WORK-DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #ce2727;">Current Status:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="complaint_status">Complaint Status By The End Of The Day</label>
                  <select class="form-control" name="complaint_status" id="complaint_status">
                      <?php
                        $sql = mysqli_query($con, "SELECT * FROM mstr_status where  id=2||id=3|| id=4||id=5 ||id=8");
                        while ($result = mysqli_fetch_object($sql)) {
                      ?>
                      <option value="<?php echo $result->id; ?>"><?php echo $result->sname; ?></option>
                      <?php } ?>
                    </select>
                </div>
              </div>
            </div>
            </fieldset>
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #ce2727;">Closure Status:Click on the checkbox If the Work Status is Completed Or Closed <input type="radio" name="stacheck" id="stacheck" value="check"> &nbsp; &nbsp;</b></h5></legend>
            <div class="statusdetails" >
           <!-- START OF MATERIAL-REPLACEMENT -->
              <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Material Replaced ?<label for="matcheck">Check If Any Materials Replaced</label>
                        <input type="radio" name="matcheck" id="matcheck" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="matcheck" id="matcheck" value="No"> No</b></h6></legend>
                    <div class="addMaterials" style="display: none;">
                        <div class="addMaterial" style="display: none;">
                          <div class="col-lg-12">
                            <div class="col-lg-3">
                              <div class="form-group">
                                <label for="organisation">Select Organisation</label>
                                <select name="organisation[]" id="organisation" class="form-control">
                  <option value="">Select Organisation</option>
                  <?php
                    $qryorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' ");
                  
                    while ($rorg = mysqli_fetch_object($qryorg)) { 
                      echo "<option value='". $rorg->id."'>" . $rorg->organisation."</option>";
                    }
                  ?>
                </select>
                              </div>
                            </div>
                            <div class="col-lg-3">
                              <div class="form-group">
                                <label for="godown">Select Godown</label>
                                <select name="godown[]" id="godown" class="form-control">
                  <option value="">Select Godown</option>
                  <?php
                    $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' ");
                    
                      while ($rorg = mysqli_fetch_object($qryorg)) { 
                        echo "<option value='". $rorg->id."'>" . $rorg->inventory_name."</option>";
                      }
                  ?>
                </select>
                              </div>
                            </div>
                            <div class="col-lg-2">
                              <div class="form-group">
                                <label for="materials">Select Material</label>
                                <select name="materials[]" id="materials" class="form-control">
                             <option value="">---No Data---</option>
                  
                              </select>
                              </div>
                            </div>
                            <div class="col-lg-2">
                      <div class="form-group">
                       <label for="qty">Quantity</label>
                        <input type="number" name="matslno[]" id="qty" class="form-control" placeholder="Enter Required Quantity" >
                      </div>
                     </div>
                            <div class="col-lg-2">
                              <div class="form-group">
                                <label>Add More Material</label>
                                <div id="Add">
                                  <a href="javascript:void(0)" class="btn btn-primary Add" id="Add">Add</a>
                                </div>
                              </div>
                            </div>
                          </div>
                    </div>
              <!-- END OF MATERIAL-REPLACEMENT -->
              <!-- START OF MATERIAL-WARRENTY-STATUS -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Material Warranty Status :: <label for="wrntclm">Material Warranty Claimed Or Not?</label>
                          <input type="radio" name="wrntclm" id="wrntclm" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="wrntclm" id="wrntclm" value="No"> No</b></h6></legend>
                    <div class="col-lg-12">
                      <div class="col-lg-10" id="displayreason" style="display: none;">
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
                    <legend><h6><b style="color: #ce2727;">Damaged Material Storage:: <label for="storlclm">Storage Location Used Or Not?</label>
                          <input type="radio" name="storlclm" id="storlclm" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="storlclm" id="storlclm" value="No"> No</b></h6></legend>
                    <div class="col-lg-12">
                      <div class="col-lg-6" id="displaysloc" style="display: none;">
                        <div class="form-group">
                          <label for="dmgmatloc">Storage Location Of The Damaged Material</label>
                          <select name="dmgmatloc" id="dmgmatloc" class="form-control">
                            <option value="">Select Godown</option>
                            <?php
                              $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' ");
                              
                                while ($rorg = mysqli_fetch_object($qryorg)) { 
                                  echo "<option value='". $rorg->id."'>" . $rorg->inventory_name."</option>";
                                }
                            ?>
                          </select>
                        </div>
                      </div>
                    </div>
                  </fieldset>
                </div>
              </div>
            </div>
           </fieldset>
            </div>
          </div>
        </fieldset>

              <!-- END OF DAMAGED-MATERIAL-STORAGE -->
            <div class="col-lg-12">
               <input type="submit" name="usrsbmt" id="usrsbmt" value="ADD REPORT" class="btn btn-success mr-2" style="float:right;">
            </div>                   
                    
          </form>
        
        <p style="padding-top:20px;">&nbsp;</p>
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
  };
    </script>
         <!-- //Body Ends Here -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->      

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
