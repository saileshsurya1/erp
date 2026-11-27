<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>
<?php error_reporting(0);?>
<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  if(isset($_POST['usrsbmt'])) // Add query
  {
      if($_SESSION['ChkGPS'] == 0 && $_SESSION['ChkInter'] == 0 && $_SESSION['ChkStop'] == 0){  
    $uniquecd = date("YmdHmis");
    $dpr_date =$_POST['dpr_date'];
    function compressAndMoveImage($sourcePath, $destinationPath)
                      {
                          $info = getimagesize($sourcePath);

                          if (isset($info['mime'])) {
                              $img = null;

                              if ($info['mime'] == "image/jpeg") {
                                  $img = imagecreatefromjpeg($sourcePath);
                              } elseif ($info['mime'] == "image/png") {
                                  $img = imagecreatefrompng($sourcePath);
                              } 
                              if (isset($img)) {
                                  imagejpeg($img, $destinationPath, 20);

                                  // Move the compressed image to the destination folder
                                  return true;
                              }
                          }
                      }
    $total =count($_POST['project']);
      for($i=0 ; $i<$total ; $i++)
      {
    $project =$_POST['project'][$i];
    $sub_project =$_POST['sub_proj'][$i];
    $in_time=$_POST['in_time'][$i];
    $out_time=$_POST['out_time'][$i];
    $workdtls = mysqli_real_escape_string($con, $_POST['workdtls'][$i]);
    $prjproblemss = mysqli_real_escape_string($con, $_POST['prjproblemss'][$i]);
    $empid = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    try {
                            if ($_FILES['bfrwrkpic']['name'][$i] != '') {
                                $bflnm = pathinfo($_FILES['bfrwrkpic']['name'][$i], PATHINFO_FILENAME);
                                $bextn = pathinfo($_FILES['bfrwrkpic']['name'][$i], PATHINFO_EXTENSION);
                                $bdocs = $_FILES['bfrwrkpic']['name'][$i];
                                $newFileName = $uniquecd . '.' . $bdocs;
                                $output_path = 'images/dpr/' . $newFileName;
                                // Process and compress the "before work" image
                                $compressedBeforeWorkImage = compressAndMoveImage($_FILES["bfrwrkpic"]["tmp_name"][$i], $output_path);
                            }

                            // Additional code for handling other image uploads and database insertions...

                        } catch (Exception $e) {
                            echo "Error: " . $e->getMessage();
                            // You may want to redirect the user, display an error message, or handle it accordingly.
                        }
     try {
                            if ($_FILES['aftrwrkpic']['name'][$i] != '') {
                                $aflnm = pathinfo($_FILES['aftrwrkpic']['name'][$i], PATHINFO_FILENAME);
                                $aextn = pathinfo($_FILES['aftrwrkpic']['name'][$i], PATHINFO_EXTENSION);
                                $adocs = $_FILES['aftrwrkpic']['name'][$i];
                                $newFileNamess = $uniquecd . '.' . $adocs;
                                $output_path = 'images/dpr/' . $newFileNamess;

                                // Process and compress the "after work" image
                                $compressedAfterWorkImage = compressAndMoveImage($_FILES["aftrwrkpic"]["tmp_name"][$i], $output_path);
                            }

                            // Additional code for handling other image uploads and database insertions...

                        } catch (Exception $e) {
                            echo "Error: " . $e->getMessage();
                            // You may want to redirect the user, display an error message, or handle it accordingly.
                        }
    $mtwhm = $_POST['mtwhm'][$i];
    $discussion = $_POST['discussion'][$i]; 
    $asset_no = $_POST['asset_no'];
    $asset_name = $_POST['vechilename'];
    $vechileno = $_POST['vechileno'];
    $project_site = $_POST['projectst'];
    $date = $_POST['date'];
    $preading = $_POST['pr_reading'];
    $reading = $_POST['reading'];
    $id = $_POST['asset_id'];
    $updated_by = $_SESSION['ERP_SESS_ID'];
    $created_time = date('Y-m-d H:i:s');
     try {
    if ($_FILES['today_image']['name'] != '') {
        $bflnm = pathinfo($_FILES['today_image']['name'], PATHINFO_FILENAME);
        $bextn = pathinfo($_FILES['today_image']['name'], PATHINFO_EXTENSION);
        $bdocsss = $_FILES['today_image']['name'];
        $newFileNamesst = $uniquecd . '.' . $bdocsss;
        $output_path = 'images/dpraset/' . $newFileNamesst;
        // Process and compress the "before work" image
        $compressedBeforeWorkImage = compressAndMoveImage($_FILES["today_image"]["tmp_name"], $output_path);
    }

    // Additional code for handling other image uploads and database insertions...

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    // You may want to redirect the user, display an error message, or handle it accordingly.
}
    $insquery = "INSERT INTO `coll_dpr` (`dpr_date`,`projectID`,`subprojectID`,`in_time`, `out_time`, `workdtls`, `bfrwrkpic`, `aftrwrkpic`,`prjproblemss`, `created_by`, `created_on`) VALUES ('$dpr_date','$project','$sub_project','$in_time', '$out_time', '$workdtls', '$newFileName', '$newFileNamess','$prjproblemss', '$empid', '$created_on')";
    $sql = mysqli_query($con, $insquery);
    $last_insert = mysqli_insert_id($con);
   
    
      $inquery = mysqli_query($con,"INSERT INTO `coll_detail_dpr` (`mtwhm`, `discussion`,`id`, `created_on`) VALUES ('$mtwhm', '$discussion', '$last_insert', '$created_on')");

     if($prjproblemss!= '')
              {
                $created_date=date('Y-m-d H:i:s');
                $raised_by = $_SESSION['ERP_SESS_ID'];
                $sql3="INSERT INTO coll_dpr_problem (`dpr_id`,`raised_by`, `created_on`,`status`) VALUES ('$last_insert','$raised_by', '$created_date', '0')";
                $sql4 = mysqli_query($con, $sql3);  
              }
               if($_POST['pr_reading']!= '')
              {
               $sql31="INSERT INTO aset_vehicle_report (`aset_no`,`vname`, `vserial`,`date`,`location`,`pr_reading`,`reading`,`updated_by`, `asset_id`,`status`,`created_time`,`today_image`) VALUES ('$asset_no', '$asset_name','$vechileno', '$date', '$project_site', '$preading', '$reading','$updated_by','$id', '1','$created_time','$newFileNamesst')";
              $sql41 = mysqli_query($con, $sql31); 
              }

         $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$project);
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;
    if ($sql) {
      $msg = "<p style='color:#1578a5;'><strong>Daily Report has been submitted</strong></p>";
       echo '<script>location.href="view_col_dpr.php"</script>';
    }
    else {
      $msg = "<p style='color:#1578a5;'><strong>Daily Report can't be submitted</strong></p>";
    }
    }
    $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name ,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='8'  AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='8' AND  x.location_id=z.id AND z.loc_type='office')");
   while($rows = mysqli_fetch_object($ftchmstrdata))
    {
       $get_data[] = $rows->empID;
    }
              $frstapprvr= implode(",",$get_data);
              $status_type = "Added";
              $notmsg = "New DPR ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'] ." For Project " . $prj_name . " ";
   sendWfnotification($con,$notmsg,$last_insert,"CMC Add DPR",$project ,"",$frstapprvr,"collection/view_col_dpr.php",$empid);
    if($prjproblemss!= ''){
             $notmsg = "A new DPR Problem ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name;
             sendWfnotification($con,$notmsg,$last_id,"COLLECTION DPR PROBLEMS",$project ,"",$frstapprvr,"collection/view_problem_dpr.php",$empid);
                         }
}else{
     echo '<script>location.href="collection_dpr.php"
        alert("Please Give the GPS/Internet off and Unplanned Stoppage Details First");
     </script>'; 
      }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>Add Collection DPR : Suryam Group</title>
      <link rel="stylesheet" type="text/css" href="../css/custom-menu.css">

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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
 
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
  function sum()
 {
  var from_date = document.getElementById('datepicker').value;
  if(from_date != '')
      {
         $.ajax({
                  url:"daily_travel.php",
                  data:{s_d:from_date},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#vn2").html(sd);
         }
        });
      }
    }
 </script>
  
<script type="text/javascript">
// $(document).ready(function(){
function loadSubProject(project)
{
    let subprojhtml=''; 
  if(project != '')
  {
      $.ajax({
          url:"col_subprj.php",
          data:{s_id:project},
          dataType: "json",
          type:'POST',
          success:function(data) 
          {
              subprojhtml+='<option value="">--SELECT SUB PROJECT--</option>';
              $.each(data.arr_subproj_all, function() 
          {
                if(this.nody == "1")
                {
            subprojhtml+='<option value="'+this.subproj_id+'">'+this.subproj_name+'</option>';
                }

                if(this.nody == "0")
                {
                  subprojhtml+='<option value="">No Data Found...</option>';
                }
          });
              $('#sub_proj').html(subprojhtml);
      }
      });
  }
}
</script>
<script>
  $(document).ready(function(){
    $("#prjproblems").click(function(){
      if($("#prjproblems").is(":checked")){
        $("#prjproble").show(); 
      }
      else {
        $("#prjproble").hide();

      }
      });
  });
</script>
<script type="text/javascript">
  $(document).ready(function() {
    var maxfields      = 15; //Maximum input boxes allowed
    var wrapper         = $(".addMaterial"); //Fields wrapper
    var addbtn      = $(".Add"); //Add button ID
   
    var i = 1; //initlal text box count
    var z = 2;
    $(addbtn).click(function(e){ //on add input button click
      e.preventDefault();
      if(i < maxfields){ //max input box allowed
        i++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-3"><div class="form-group"><label for="project">Select Project</label><select name="project[]" id="project'+i+'"  data-id="'+i+'" class="form-control project"><option value="">------ SELECT ------</option><?php $efq=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1'AND `ptype`='EPC' OR `ptype`='RESCO'");  while ($getqry = mysqli_fetch_object($efq)) { echo '<option value="'. $getqry->id . '">' . $getqry->pname .'</option>'; }?></select></div></div><div class="col-lg-3"><div class="form-group" id="sub" ><label for="sub_project">Sub Project</label><select name="sub_proj[]" id="sub_proj'+i+'" data-id="'+i+'" class="form-control"><option value="">--No Data--</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="intime">In time</label><input type="time" id="intime" name="in_time[]" class="form-control"></div></div> <div class="col-lg-3"><div class="form-group"><label for="bfrwrkpic">Photo During Intime</label><input type="file" name="bfrwrkpic[]" id="bfrwrkpic" class="form-control"></div></div><label>Action</label><br><button class="btn btn-danger remove_material">X</button><div class="col-lg-3"><div class="form-group"><label for="intime">Out time</label><input type="time" id="outtime" name="out_time[]" class="form-control"></div></div><div class="col-lg-3"><div class="form-group"><label for="aftrwrkpic">Photo During Outtime</label><input type="file"name="aftrwrkpic[]" id="aftrwrkpic" class="form-control"></div></div><div class="col-lg-3"><div class="form-group"><label for="intime">Meet With Whom</label><input type="text" name="mtwhm[]" id="mtwhm" class="form-control" placeholder= "Mention the name whom you meet"></div></div><div class="col-lg-3"><div class="form-group"><label for="Discussion">Discussion about What</label><textarea class="form-control" name="discussion[]" id="discussion" rows="2" autocomplete="off" placeholder="Mention the discussion in brief" style="resize: none;"></textarea></div></div>  <div class="row"><div class="col-lg-5"><div class="form-group"><label for="workdtls">Description</label><textarea class="form-control" name="workdtls[]" id="workdtls" rows="3" autocomplete="off" placeholder="Mention the result of the total discussion" style="resize: none;"></textarea></div></div></div><div class="col-lg-12" style=" color: red;"><label for="prjproblems">Having any payment related issue or material issue or any other problems(If Yes):</label><input type="checkbox" class="form-check-input" id="prjproblems'+i+'" data-id="'+i+'" name="prjproblems[]"></div> <div class="col-lg-12" id="prjproble'+i+'"  style="display: none;"><div class="form-group"><label for="prjproblemss"></label><textarea name="prjproblemss[]" rows="3" autocomplete="off" id="prjproblemss'+i+'" data-id="'+i+'" placeholder="Enter Problems" class="form-control" ></textarea></div></div></div></div>'); //add input box

      }
     $("#project"+z).change(function() { 
       var dataId = $(this).attr("data-id");
       var project = $("#project"+dataId).val();
        let subprojhtml=''; 
  if(project != '')
  {
      $.ajax({
          url:"col_subprj.php",
          data:{s_id:project},
          dataType: "json",
          type:'POST',
          success:function(data) 
          {
              subprojhtml+='<option value="">--SELECT SUB PROJECT--</option>';
              $.each(data.arr_subproj_all, function() 
          {
                if(this.nody == "1")
                {
            subprojhtml+='<option value="'+this.subproj_id+'">'+this.subproj_name+'</option>';
                }

                if(this.nody == "0")
                {
                  subprojhtml+='<option value="">No Data Found...</option>';
                }
          });
              $('#sub_proj'+dataId).html(subprojhtml);
      }
      });
  }
}); 
  $(document).ready(function(){
    $("#prjproblems"+z).click(function(){
      var clck = $(this).attr("data-id");
      if($("#prjproblems"+clck).is(":checked")){
        $("#prjproble"+clck).show(); 
      }
      else {
        $("#prjproble"+clck).hide();

      }
      });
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
                    $(document).ready(function () {
                        $("#wsmt").hide();
                        $("#vechilenameed").change(function(){
                          var name = $("#vechilenameed").val();
                          console.log(name);
                          if(name != '1')
                          {
                            $.ajax({
                                  url:"vechilereportdata.php",
                                  data:{s_id:name},
                                  type:'POST',
                                  success:function(data) {
                                  var sd = $.trim(data);
                                  $("#used_details_data").html(sd);
                                  $("#wsmt").show();
                                  }
                                });
                          }
                          else{
                            $("#used_details_data").html('');
                             $("#wsmt").hide();
                          }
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
            <h3 class="page-header" style="font-weight: bolder; color: #7c8788; text-align: center;">ADD COLLECTION DPR</h3>
          </div>
        </div>
        <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->
           <span style="float:right;">
             <a href="view_col_dpr.php" class="btn btn-danger btn-xs" style="font-weight: bold;">Back</a>
           </span>
          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
              <div class="col-lg-12">
             <?php   
               $slid = $_SESSION['ERP_SESS_ID'];
               $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");
               $res = mysqli_fetch_object($qry);
               $m_ref = $res->mstr_ref_id;
               if($m_ref == 0){
                           $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'");
               }else{
                         $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");
                     }
                $afmstrdata =mysqli_fetch_object($ftchmstrdata);
                $loc_id = $afmstrdata->location_id; 
                $dept_id = $afmstrdata->department_id;
                $location_type = $afmstrdata->loc_type;
                $doj= $afmstrdata->date_of_joining;
                $curmonth = date('m');
                $lastmonth = date('m', strtotime('-1 month'));
                  if ($curmonth == '01') {
                      $current_year = date('Y') - 1;
                  } else {
                      $current_year = date('Y');
                  }                // $unique_id= $dept_id.'-'.$location_type.'-'.$current_year.'-'.$lastmonth;
                 $ftchatdmonth = mysqli_query($con,"SELECT x.id, x.fyear, x.fmonth,y.unique_id FROM hr_attendance_appr_details x, hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND y.mstr_id='$_SESSION[ERP_SESS_ID]' AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1");

                // $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE hamd_req_id='$unique_id' AND (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
                $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                 if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
                {
                  $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                   $month;
                  $date = new DateTime($month);
                  $date->modify('last day of this month');
                  $ldt1 = $date->format('Y-m-d');
                  $ldt = $ldt1;
                }
                else{
                    $ldt = '2020-12-31';
                }
                       $disable_date = array();
                       $att_date = array();
                       $resultarr= array();
                       // echo"SELECT x.created_by,y.pdate FROM prj_dpr x,hr_attendance_mstr y WHERE y.mstr_emp_id='$_SESSION[ERP_SESS_ID]' AND y.mstr_emp_id=x.created_by AND y.loc_type='office'";
                        $link_attendance=mysqli_query($con,"SELECT pdate FROM hr_attendance_mstr WHERE mstr_emp_id='$_SESSION[ERP_SESS_ID]' AND loc_type='office' ");
                             while($fetch_link_attendance = mysqli_fetch_object($link_attendance)){
                                  $att_date[] = $fetch_link_attendance->pdate;
                                }

                       $sql_disble_date = mysqli_query($con,"SELECT * FROM `coll_dpr` WHERE created_by='$_SESSION[ERP_SESS_ID]' AND status !='3'  GROUP BY dpr_date");
                       $allowed_ids = ['140', '139'];
                       if (mysqli_num_rows($sql_disble_date) >= 0 && !in_array($_SESSION['ERP_SESS_ID'], $allowed_ids)) {
                       while($fetch_disble_date = mysqli_fetch_object($sql_disble_date)){
                          $disable_date[] = $fetch_disble_date->dpr_date;
                           }
                        $resultarr = array_merge($att_date, $disable_date);
   
                      ?>
                      <script>
                           $(document).ready(function(){
                            var dates = <?php echo json_encode($resultarr); ?>;
                            var doj = new Date("<?php echo $doj; ?>");
                            var dojTimestamp = doj.getTime();
                            // Calculate minDate as one day before the joining date
                             var minDate1 = new Date(dojTimestamp);
                                  minDate1.setDate(minDate1.getDate() - 1);

                                  // Calculate minDate as 5 days before the current date
                                  var currentDate = new Date();
                                  var minDate2 = new Date(currentDate);
                                  minDate2.setDate(currentDate.getDate() - 5);

                                  // Choose the larger of the two minDates
                                  var minDate = new Date(Math.max(minDate1, minDate2, new Date('<?php echo $ldt;?>')));

                            $('.date1').datetimepicker({
                              format: 'YYYY-MM-DD',
                              disabledDates: dates,
                              minDate: minDate,
                              maxDate: new Date(),
                              useCurrent: false
                            });
                               $('.date1 input').on('keydown', function(event) {
                    event.preventDefault();
                    this.blur(); // Remove focus from the input
                    return false;
                 });
                          });
                       </script>
                       <?php
                          }elseif(in_array($_SESSION['ERP_SESS_ID'], $allowed_ids)){
                           while (
                               $fetch_disble_date = mysqli_fetch_object(
                                   $sql_disble_date
                               )
                           ) {
                               $disable_date[] =
                                   $fetch_disble_date->dpr_date;
                           }

                           $resultarr = array_merge(
                               $att_date,
                               $disable_date
                           );
                           ?>
                            <script>
                $(document).ready(function(){
                  var dates = <?php echo json_encode($resultarr);?>;
                  var doj = new Date("<?php echo $doj; ?>");
                  var dojTimestamp = doj.getTime();
                  // Calculate minDate as one day before the joining date
                  var minDate1 = new Date(dojTimestamp);
                  minDate1.setDate(minDate1.getDate() - 1);

                  // Calculate minDate as 5 days before the current date
                  // var currentDate = new Date();
                  // var minDate2 = new Date(currentDate);
                  // minDate2.setDate(currentDate.getDate() - 5);

                  // Choose the larger of the two minDates
                  var minDate = new Date(Math.max(minDate1, new Date('<?php echo $ldt;?>')));

                  $('.date1').datetimepicker({
                    format: 'YYYY-MM-DD',
                    disabledDates: dates,
                    minDate: minDate,
                    maxDate: new Date(),
                    useCurrent: false
                  });
                     $('.date1 input').on('keydown', function(event) {
                    event.preventDefault();
                    this.blur(); // Remove focus from the input
                    return false;
                 });
                });

                                </script>
                      <?php
                      }else{
                        $resultarr[] = '';
                        ?>
                        <script>
                 $(document).ready(function(){
                  var doj = new Date("<?php echo $doj; ?>");
                  var dojTimestamp = doj.getTime();
                  // Calculate minDate as one day before the joining date
                   var minDate1 = new Date(dojTimestamp);
                                minDate1.setDate(minDate1.getDate() - 1);
                                var currentDate = new Date();
                                var minDate2 = new Date(currentDate);
                                minDate2.setDate(currentDate.getDate() - 5);
                               var minDate = new Date(Math.max(minDate1, minDate2, new Date('<?php echo $ldt;?>')));

                 $('.date1').datetimepicker({format:'YYYY-MM-DD', minDate: minDate, maxDate: new Date(),useCurrent: false });   
                    $('.date1 input').on('keydown', function(event) {
                    event.preventDefault();
                    this.blur(); // Remove focus from the input
                     return false;
                         });        
                      });
                </script>
                      <script> 
                      $(function() {
                          $( "#datepicker" ).datepicker({   format: 'mm-dd-yyyy',
                              endDate: '+0d',
                              autoclose: true });
                        });
                      </script> 
                      <?php }
                      ?>
            <!-- START OF SITE-DETAILS -->
                  <fieldset style="margin-left: 10px;">
                     <?php
$today = date('Y-m-d');
$twoDaysAgo = date('Y-m-d', strtotime('-2 days', strtotime($today)));

// Fetch MRNs
$mrn_block = mysqli_query($con, "SELECT id, arrival_dte FROM prj_mrn WHERE status='1' AND rspnb_prsn_id='$_SESSION[ERP_SESS_ID]' AND ((mrn_status= '0' AND arrival_dte < '$twoDaysAgo') OR mrn_status= '1')");
$mrn_block_count = mysqli_num_rows($mrn_block);

if ($mrn_block_count == 0) {
    // Allow DPR submission
    ?>
                       <div class="container-fluid">
                         <div class="row">
                             <div class="col-lg-3 alert-info p-3">  
                                <div class="form-group"> 
                                   <label>
                                        DPR Date:
                                    </label>
                                 <div class='input-group date1'>
                                    <input type="text" id="datepicker" name="dpr_date" required class="form-control" autocomplete="off" placeholder="DPR Date" onblur="sum()">
                                    <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                 </div>
                               </div>
                            </div>
                        </div>
                      </div>
                      <?php
} elseif ($mrn_block_count > 0) {
    $mrndate = mysqli_fetch_object($mrn_block);
     $mrndate_count = $mrndate->arrival_dte;
    ?>
    <!-- Display error message -->
    <div class="col-lg-12">
        <div class="bg-danger border form-group mb-0 mt-1 p-1">
            <h5><p class="fw-bolder text-danger"><i>You have not submitted the MRN, and it's pending with you since <?php echo $mrndate_count; ?>. Provide all pending MRNs, then you will be able to submit your DPR</i></p></h5>
            <input type="hidden" id="datepicker" name="dpr_date" required class="form-control" placeholder="DPR Date" onblur="sum()">
    </div>
    </div>
<?php
}
?>
                    <div class="col-lg-12" style="border: 3px double #07bef5;border-radius: 15px 30px;">
                        <div class="panel-heading">
                            <h4><i><b>Site Details</b></i></h4>
                        </div>
                        <legend><h5><b style="color: #752c2c;">Work Details:</b></h5></legend>
                        <div class="addMaterial"> 
                           <div class="row">  
                             <div class="col-lg-3">
                               <div class="form-group">
                                 <label for="project">Project <span>*</span></label>
                                    <select name="project[]" id="project" class="form-control project" onchange="return loadSubProject(this.value);">
                                      <option value=''>--SELECT PROJECT--</option>
                                       <?php
                                         $efq=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1'AND `ptype`='EPC' OR `ptype`='RESCO' ");   //for all project in loop
                                            while($egq = mysqli_fetch_object($efq))
                                            {
                                         ?>
                                          <option value="<?php echo $egq->id ?>" ><?php echo $egq->pname ?></option>
                                            <?php
                                          }
                                      ?>
                                     </select> 
                                  </div>
                               </div>
                               <div class="col-lg-3">  
                                  <div class="form-group" id="sub" > 
                                     <label for="sub_project">Sub Project</label>
                                        <select name="sub_proj[]" id="sub_proj" class="form-control">
                                            <option value="">--No Data--</option>
                                        </select> 
                                  </div>
                               </div>
                                <div class="col-lg-2">
                                  <div class="form-group">
                                      <label for="intime">In time</label>
                                      <input type="time" id="intime" name="in_time[]" class="form-control">
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                    <label for="bfrwrkpic">Photo During Intime</label>
                                    <input type="file" name="bfrwrkpic[]" id="bfrwrkpic" class="form-control">
                                  </div>
                                </div>
                                <div class="col-lg-1">
                                  <div class="form-group">
                                      <label>Add</label>
                                        <div id="Add">
                                         <a href="javascript:void(0)" class="btn btn-primary Add" id="Add">+</a>
                                        </div>
                                  </div>
                                </div>
                             </div>
                              <div class="row">
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="outtime">Out time</label>
                                      <input type="time" id="outtime" name="out_time[]" class="form-control">
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                    <label for="aftrwrkpic">Photo During Outtime</label>
                                    <input type="file" name="aftrwrkpic[]" id="aftrwrkpic" class="form-control">
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="mtwhm">Meet With Whom</label>
                                      <input type="text" name="mtwhm[]" id="mtwhm" class="form-control" placeholder= "Mention the name whom you meet">
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                    <label for="discussion">Discussion about What</label>
                                    <textarea class="form-control" name="discussion[]" id="discussion" rows="2" autocomplete="off" placeholder="Mention the discussion in brief" style="resize: none;"></textarea> 
                                  </div>
                                </div>
                              </div>
                                <div class="row">
                                <div class="col-lg-5">
                                  <div class="form-group">
                                     <label for="workdtls">Description</label>
                                    <textarea class="form-control" name="workdtls[]" id="workdtls" rows="3" autocomplete="off" placeholder="Mention the result of the total discussion" style="resize: none;"></textarea>
                                  </div>
                                </div>
                              </div>
                               <div class="col-lg-12" style=" color: red;">
                                  <label for="prjproblems">Having any payment related issue or material issue or any other problems(If Yes):</label>
                                  <input type="checkbox" class="form-check-input" id="prjproblems" name="prjproblems">
                              </div>
                              <div class="col-lg-12" id="prjproble"  style="display: none;">
                                <div class="form-group">
                                  <label for="prjproblemss"></label>
                                  <textarea name="prjproblemss[]" rows="3" autocomplete="off" id="prjproblemss" placeholder="Enter Problems" class="form-control" ></textarea>
                                </div>
                              </div>
                            </div>
                            <div class="row">
             <div class="col-lg-12" >
                 <legend><h5><b style="color: #752c2c;">Asset Performance:</b></h5></legend>
                 <!-- <form name="form" method="post" class="forms-sample"> -->
                <fieldset>
                   <!--  <legend><h5><b>&nbsp;</b></h5></legend>   -->
                    <?php
                    $user_id =  $_SESSION['ERP_SESS_ID'];
                        $query = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading  FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to =  '$user_id' AND x.status = '1' AND x.asset_no = y.auto_serial AND y.item_name = z.id  AND x.id = w.asset_no_id AND z.sub_type = '6' ORDER BY x.id ");
                              if(mysqli_num_rows($query) > 0)
                      {
                  ?>
                  <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                          <label for="vechilename">Vehicle Name:</label>
                            <select name="vechilenameed" id="vechilenameed" class="form-control" >
                                <option value="1">--SELECT--</option>
                                    <?php
                                        $abs = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading  FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to =  '$user_id' AND x.status = '1' AND x.asset_no = y.auto_serial AND y.item_name = z.id  AND x.id = w.asset_no_id AND z.sub_type = '6' ORDER BY x.id ");
                                      while ($ftab = mysqli_fetch_object($abs))
                                      {
                                        $auto_serial = $ftab->auto_serial;
                                        $query1 = mysqli_query($con,"SELECT * FROM `aset_stock_assaignment` WHERE  `asset_no` = '$auto_serial' ORDER BY `id`DESC LIMIT 1");
                                        while($fetch_id = mysqli_fetch_object($query1))
                                        {
                                            if($user_id == $fetch_id->assaign_to)
                                            {
                                            echo "<option value='".$ftab->auto_serial."'>".$ftab->ydesc."</option>";
                                            }
                                        }
                                      }
                              ?>
                            </select>
                        </div>
                      </div> 
                    </div>
                    <div id="used_details_data"></div> 
                    <?php
                        }
                    else{
                           echo "<i style=color:#D71313;>NO VEHICLE ALLOTTED</i>";
                        }
                        ?>                         
                      </fieldset>  
                   </div>
                  </div>
                          </div>
                        </fieldset>
                            <div id="vn2"></div>
                            <div class="col-lg-12">
                              <input type="submit" name="usrsbmt" id="usrsbmt" value="ADD" class="btn btn-success mr-2" style="float:right;">
                            </div>  
                          </form>
                    </div>
              <p style="padding-top:20px;">&nbsp;</p>
         <!-- //Body Ends Here -->
            </div>
            </div>
            <!-- /.row -->
          </div>
          <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper --> 
        <script>
  function validateImageType(filename) {
    var allowedExtensions = ['jpg', 'jpeg', 'png'];
    var fileExtension = filename.split('.').pop().toLowerCase();
    return allowedExtensions.indexOf(fileExtension) !== -1;
}
</script>
        <script>
    // Form Validation
    $(document).ready(function(){
      
      $("#usrsbmt").click(function(){
                var date = $("#datepicker").val();

        var project = $("#project").val();
        var sub_porj = $("#sub_porj").val();
        var intime = $("#intime").val();
        var outtime = $("#outtime").val();
        var mtwhm = $("#mtwhm").val();
        var discussion = $("#discussion").val();
        var workdtls = $("#workdtls").val();
        var bfrwrkpic = $("#bfrwrkpic").val();
        var aftrwrkpic = $("#aftrwrkpic").val();

        // Checking for Blank Fields.
        if( date ==''){

          $('#datepicker').css("border","2px solid #ec1313");
          alert("Enter DPR Date");
          $('#datepicker').focus();
          return false;
        }
         else if( project ==''){
         $('#datepicker').css("border","1px solid #D3D3D3");

          $('#project').css("border","2px solid #ec1313");
          alert("Select Project");
          $('#project').focus();
          return false;
        }
         else if( sub_porj ==''){
          $('#datepicker,#project').css("border","1px solid #D3D3D3");

          $('#sub_porj').css("border","2px solid #ec1313");
          alert("Select Subproject");
          $('#sub_porj').focus();
          return false;
        }

        else if( intime ==''){
          $('#datepicker,#project,#sub_porj').css("border","1px solid #D3D3D3");

          $('#intime').css("border","2px solid #ec1313");
          alert("Please provide the Intime");
          $('#intime').focus();
          return false;
        }
        else if( bfrwrkpic ==''){
          $('#datepicker,#project,#sub_porj,#intime').css("border","1px solid #D3D3D3");

          $('#bfrwrkpic').css("border","2px solid #ec1313");
          alert("Provide The Photo During Intime");
          $('#bfrwrkpic').focus();
          return false;
        } else if (!validateImageType($('#bfrwrkpic').val())) {
    $('#datepicker, #project, #sub_porj, #intime,#bfrwrkpic').css("border", "1px solid #D3D3D3");
    $('#bfrwrkpic').css("border", "2px solid #ec1313");
    alert("Only JPG or PNG images are allowed for Before Work Image");
    $('#bfrwrkpic').val(''); // Clear the file input
    $('#bfrwrkpic').focus();
    return false;
}

        else if( outtime ==''){
          $('#datepicker,#project,#sub_porj,#intime,#bfrwrkpic').css("border","1px solid #D3D3D3");

          $('#outtime').css("border","2px solid #ec1313");
          alert("Please provide the Outtime");
          $('#outtime').focus();
          return false;
        }

        else if( aftrwrkpic ==''){
          $('#datepicker,#project,#sub_porj,#intime,#bfrwrkpic,#outtime').css("border","1px solid #D3D3D3");

          $('#aftrwrkpic').css("border","2px solid #ec1313");
          alert("Provide The Photo During Outtime");
          $('#aftrwrkpic').focus();
          return false;
        }else if (!validateImageType($('#aftrwrkpic').val())) {
    $('#datepicker, #project, #sub_porj, #intime,#bfrwrkpic').css("border", "1px solid #D3D3D3");
    $('#aftrwrkpic').css("border", "2px solid #ec1313");
    alert("Only JPG or PNG images are allowed for Before Work Image");
    $('#aftrwrkpic').val(''); // Clear the file input
    $('#aftrwrkpic').focus();
    return false;
}
        else if( mtwhm ==''){
          $('#datepicker,#project,#sub_porj,#intime,#bfrwrkpic, #outtime,#aftrwrkpic').css("border","1px solid #D3D3D3");

          $('#mtwhm').css("border","2px solid #ec1313");
          alert("Write the name of the person whom you meet");
          $('#mtwhm').focus();
          return false;
        }

        else if( discussion ==''){
          $('#datepicker,#project,#sub_porj,#intime,#bfrwrkpic, #outtime,#mtwhm,#aftrwrkpic').css("border","1px solid #D3D3D3");

          $('#discussion').css("border","2px solid #ec1313");
          alert("Please write in brief about the discussion");
          $('#discussion').focus();
          return false;
        }
          else if( workdtls ==''){
          $('#datepicker,#project,#sub_porj,#intime,#bfrwrkpic, #outtime,#mtwhm,#aftrwrkpic,#discussion').css("border","1px solid #D3D3D3");

          $('#workdtls').css("border","2px solid #ec1313");
          alert("Provide The Overall Details In Brief");
          $('#workdtls').focus();
          return false;
        }else if ($('#vechilenameed').val()=='1') {
                $('#vechilenameed').css("border", "1px solid #D3D3D3"); 
                alert("Please give the vehicle details");
                $('#vechilenameed').focus();
                return false;
            }

        else {
          return true;
        }

      });
    });

  </script>     
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
    </body>
</html>
