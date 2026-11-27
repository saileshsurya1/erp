 <?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
// include_once('../workflownotif.php');    find to unlock
?>
<?php
  error_reporting(0);
  // phpinfo();5.6.40
  $erpid = $_SESSION['ERP_SESS_ID'];
  $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$erpid'");
  $res = mysqli_fetch_object($qry);
  $m_ref = $res->mstr_ref_id;
  // echo "SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$erpid'";
  // exit();
  if($m_ref == 0){
    $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$erpid'");
  } else {
    $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id  AND y.ref_id='$m_ref'");
  }

  $afmstrdata =mysqli_fetch_object($ftchmstrdata);
  $get_adminvalue=$user='';
  if ( ($afmstrdata->loc_type=="office" && $afmstrdata->department_id==7) || ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '610' || $_SESSION['ERP_SESS_ID'] == '74')){
    $get_adminvalue =$_SESSION['ERP_SESS_ID']; 
  }
  if (($afmstrdata->loc_type=="project")|| ($_SESSION['ERP_SESS_ID'] == '554')){
    $user=$_SESSION['ERP_SESS_ID'];
  } 


  // if (isset($_POST['approve_btn'])) {
  //   $getid=$_POST['id'];
  //   $query =mysqli_query($con, "UPDATE `main_dpr` set `status`='1' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_approve']."' WHERE id='$getid' ");
  //   $sqls=mysqli_query($con,"SELECT * FROM main_dpr where id=$getid");
  //   $data=mysqli_fetch_object($sqls);
  //   $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$data->projectID."'  ");
  //   $efq=mysqli_fetch_object($eq);
  //   $prj_name=$efq->pname;
  //   $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`='".$data->subprojectID."' ");
  //   $efqs=mysqli_fetch_object($esq);
  //   $prj_names=$efqs->spname;
  //   $query_user_reviews = mysqli_query($con, "UPDATE `main_dpr_admin_review` set `read_status`='1'  WHERE dpr_id = '$getid' AND userID='user' OR userID='admin' " );
  //   $amount = "";
  //   $created_id = $get_adminvalue ;
  //   $apprv_id = $data->created_by;
  //   $msg = "This Request is Approved By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name  ." And SubProject ". $prj_names ;
  //   $page_url = "maintenance/alldpr_rpt.php";
  //   sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);
  //   echo '<script>location.href="alldpr_rpt.php"</script>';
  // }
  // if (isset($_POST['review_btn'])) //for admin
    // {
    //   $getid=$_POST['id'];
    //   $query1 =mysqli_query($con, "UPDATE `main_dpr` set `status`='2' WHERE id='$getid' ");
    //   $query_user_review = mysqli_query($con, "UPDATE `main_dpr_admin_review` set `read_status`='1'  WHERE dpr_id = '$getid' AND userID='user' " );
    //   $sqls=mysqli_query($con,"SELECT * FROM main_dpr where id=$getid");
    //   $data=mysqli_fetch_object($sqls);
    //   $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$data->projectID."'  ");
    //   $efq=mysqli_fetch_object($eq);
    //   $prj_name=$efq->pname;
    //   $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`='".$data->subprojectID."' ");
    //   $efqs=mysqli_fetch_object($esq);
    //   $prj_names=$efqs->spname;
    //   $review_qry = mysqli_query($con,"INSERT INTO main_dpr_admin_review(dpr_id,Reviewby,Reviewmsg,userID) VALUES ('$getid', '".$_SESSION['ERP_SESS_ID']."', '".$_POST['comment_review']."', 'admin') ");
    //   $amount = "";
    //   $created_id = $get_adminvalue ;
    //   $apprv_id = $data->created_by;
    //   $msg = "This Request is Reviewed By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name  ." And SubProject ". $prj_names ;
    //   $page_url = "maintenance/alldpr_rpt.php";
    //   sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created_id);

    //   if ($review_qry==true) {
    //     echo "<script>window.location.href = 'alldpr_rpt.php';</script>";
    //   }        
    // }

    // if (isset($_POST['review_user_submit'])) //for user
    // {
    //   $getid=$_POST['main_user'];
    //   $updt_read_sts = mysqli_query($con, "UPDATE `main_dpr_admin_review` set `read_status`='1'  WHERE dpr_id = '$getid' AND userID='admin' " );
    //   $sqls=mysqli_query($con,"SELECT * FROM main_dpr where id=$getid");
    //   $data=mysqli_fetch_object($sqls);
    //   $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$data->projectID."'  ");
    //   $efq=mysqli_fetch_object($eq);
    //   $prj_name=$efq->pname;
    //   $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`='".$data->subprojectID."' ");
    //   $efqs=mysqli_fetch_object($esq);
    //   $prj_names=$efqs->spname;
    //   $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7' AND (x.location_id='1'||x.location_id='2'||x.location_id='3') UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND (x.location_id='1'||x.location_id='2'||x.location_id='3'))");
    //   while($rows = mysqli_fetch_object($ftchmstrdata))    {
    //     $get_data[] = $rows->empID;
    //   }
    //   $frstapprvr= implode(",",$get_data);
    //   $review_user_qry = mysqli_query($con,"INSERT INTO main_dpr_admin_review(dpr_id,Reviewby,Reviewmsg,userID) VALUES ('$getid','".$_SESSION['ERP_SESS_ID']."', '".$_POST['user-review']."', 'user') ");
    //   $amount = "";
    //   $apprv_id = $frstapprvr;
    //   $created_id = $data->created_by;
    //   $msg = "This Request is Replayed By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name  ." And SubProject ". $prj_names ;
    //   $page_url = "maintenance/alldpr_rpt.php";
    //   sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created_id);
    //   if ($review_user_qry==true) {
    //     echo "<script>window.location.href = 'maintenance/alldpr_rpt.php';</script>";
    //   }
    // }

    // if (isset($_POST['cancel_btn'])) {
    //   $getid=$_POST['id'];
    //   $query =mysqli_query($con, "UPDATE `main_dpr` set `status`='3' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_cancel']."' WHERE id='$getid' ");
    //   $sqls=mysqli_query($con,"SELECT * FROM main_dpr where id=$getid");
    //   $data=mysqli_fetch_object($sqls);
    //   $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$data->projectID."'  ");
    //   $efq=mysqli_fetch_object($eq);
    //   $prj_name=$efq->pname;
    //   $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`='".$data->subprojectID."' ");
    //   $efqs=mysqli_fetch_object($esq);
    //   $prj_names=$efqs->spname;
    //   $query_user_reviews = mysqli_query($con, "UPDATE `main_dpr_admin_review` set `read_status`='1'  WHERE dpr_id = '$getid' AND userID='user' OR userID='admin' " );
    //   $amount = "";
    //   $created_id = $get_adminvalue ;
    //   $apprv_id = $data->created_by;
    //   $msg = "This Request is Rejected By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name  ." And SubProject ". $prj_names ;
    //   $page_url = "maintenance/alldpr_rpt.php";
    //   sendWfnotification($con,$msg,$getid,"Reject Message","",$amount,$apprv_id,$page_url,$created_id);
    // }
  if (isset($_POST['approve_btn'])) {
    $getid=$_POST['id'];
    $query =mysqli_query($con, "UPDATE `main_dpr` set `status`='1' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_approve']."' WHERE id='$getid' ");
    $sqls=mysqli_query($con,"SELECT * FROM main_dpr where id=$getid");
    $data=mysqli_fetch_object($sqls);
    $created_id=$data->created_by;
    $pdate=$data->pdate;
    $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$data->projectID."'  ");
    $efq=mysqli_fetch_object($eq);
    $prj_name=$efq->pname;
    $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`='".$data->subprojectID."' ");
    $efqs=mysqli_fetch_object($esq);
    $prj_names=$efqs->spname;
    $query_user_reviews = mysqli_query($con, "UPDATE `main_dpr_admin_review` set `read_status`='1'  WHERE dpr_id = '$getid' AND userID='user' OR userID='admin' " );
      // echo "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='1' , `out_status`='1' , `out_app_status`='1' WHERE mstr_emp_id='$created_id' AND pdate='$pdate'";exit;
    $sss = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='1' , `out_status`='1' , `out_app_status`='1' WHERE mstr_emp_id='$created_id' AND pdate='$pdate' ");
      // $sss = "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='1' , `out_status`='1' , `out_app_status`='1' WHERE mstr_emp_id='$created_id' AND pdate='$pdate'";
    $amount = "";
    $created_id = $get_adminvalue ;
    $apprv_id = $data->created_by;
    $msg = "This Request is Approved By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name  ." And SubProject ". $prj_names ;
    $page_url = "maintenance/alldpr_rpt.php";
    sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);
           // $_SESSION['ERP_SESS_ID'] != '1'
    if (($_GET['dprsearch']==NULL)){    
      echo '<script>location.href="alldpr_rpt.php"</script>';
    }
  }

  if (isset($_POST['review_btn'])) { //for admin
  
    $getid=$_POST['id'];
  $query1 =mysqli_query($con, "UPDATE `main_dpr` set `status`='2' WHERE id='$getid' ");
   $query_user_review = mysqli_query($con, "UPDATE `main_dpr_admin_review` set `read_status`='1'  WHERE dpr_id = '$getid' AND userID='user' " );
     $sqls=mysqli_query($con,"SELECT * FROM main_dpr where id=$getid");
      $data=mysqli_fetch_object($sqls);
      $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$data->projectID."'  ");
           $efq=mysqli_fetch_object($eq);
           $prj_name=$efq->pname;
           $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`='".$data->subprojectID."' ");
           $efqs=mysqli_fetch_object($esq);
           $prj_names=$efqs->spname;
       $review_qry = mysqli_query($con,"INSERT INTO main_dpr_admin_review(dpr_id,Reviewby,Reviewmsg,userID) VALUES ('$getid', '".$_SESSION['ERP_SESS_ID']."', '".$_POST['comment_review']."', 'admin') ");
        $amount = "";
           $created_id = $get_adminvalue ;
           $apprv_id = $data->created_by;
                 $msg = "This Request is Reviewed By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name  ." And SubProject ". $prj_names ;
           $page_url = "maintenance/alldpr_rpt.php";
           sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created_id);
           if (($_GET['dprsearch']==NULL) && ($review_qry==true)){    
     echo '<script>location.href="alldpr_rpt.php"</script>';
  }
        // if ($review_qry==true) {
        //  echo "<script>window.location.href = 'alldpr_rpt.php';</script>";
        // }
            
  }
  
  if (isset($_POST['review_user_submit'])) //for user
  {
      $getid=$_POST['main_user'];
       $updt_read_sts = mysqli_query($con, "UPDATE `main_dpr_admin_review` set `read_status`='1'  WHERE dpr_id = '$getid' AND userID='admin' " );
    $sqls=mysqli_query($con,"SELECT * FROM main_dpr where id=$getid");
      $data=mysqli_fetch_object($sqls);
      $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$data->projectID."'  ");
           $efq=mysqli_fetch_object($eq);
           $prj_name=$efq->pname;
           $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`='".$data->subprojectID."' ");
           $efqs=mysqli_fetch_object($esq);
           $prj_names=$efqs->spname;
      $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7' AND (x.location_id='1'||x.location_id='2'||x.location_id='3') UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND (x.location_id='1'||x.location_id='2'||x.location_id='3'))");
      while($rows = mysqli_fetch_object($ftchmstrdata))
      {
         $get_data[] = $rows->empID;
      }
      $frstapprvr= implode(",",$get_data);
       $review_user_qry = mysqli_query($con,"INSERT INTO main_dpr_admin_review(dpr_id,Reviewby,Reviewmsg,userID) VALUES ('$getid','".$_SESSION['ERP_SESS_ID']."', '".$_POST['user-review']."', 'user') ");
           $amount = "";
           $apprv_id = $frstapprvr;
           $created_id = $data->created_by;
                 $msg = "This Request is Replayed By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name  ." And SubProject ". $prj_names ;
           $page_url = "maintenance/alldpr_rpt.php";
           sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created_id);
           if (($_GET['dprsearch']==NULL) && ($review_user_qry==true)){    
     echo '<script>location.href="alldpr_rpt.php"</script>';
  }
      // if ($review_user_qry==true) {
      //    echo "<script>window.location.href = 'alldpr_rpt.php';</script>";
      //   }
  
  }
  
  if (isset($_POST['cancel_btn'])) 
  {
      $getid=$_POST['id'];
  
      $query =mysqli_query($con, "UPDATE `main_dpr` set `status`='3' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_cancel']."' WHERE id='$getid' ");
      $sqls=mysqli_query($con,"SELECT * FROM main_dpr where id=$getid");
      $data=mysqli_fetch_object($sqls);
      $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$data->projectID."'  ");
           $efq=mysqli_fetch_object($eq);
           $prj_name=$efq->pname;
           $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`='".$data->subprojectID."' ");
           $efqs=mysqli_fetch_object($esq);
           $prj_names=$efqs->spname;
      $query_user_reviews = mysqli_query($con, "UPDATE `main_dpr_admin_review` set `read_status`='1'  WHERE dpr_id = '$getid' AND userID='user' OR userID='admin' " );
           $amount = "";
           $created_id = $get_adminvalue ;
           $apprv_id = $data->created_by;
                 $msg = "This Request is Rejected By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name  ." And SubProject ". $prj_names ;
           $page_url = "maintenance/alldpr_rpt.php";
           sendWfnotification($con,$msg,$getid,"Reject Message","",$amount,$apprv_id,$page_url,$created_id);
            if (($_GET['dprsearch']==NULL)){    
     echo '<script>location.href="alldpr_rpt.php"</script>';
  }
  }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> All DPR : Suryam Group </title>

    <!-- Morris Charts CSS -->      <link href="../css/morris.css" rel="stylesheet">
    <!-- Bootstrap Core CSS -->    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->        <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->        <link href="../css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->         <link href="../css/startmin.css" rel="stylesheet">
    <!-- Custom Fonts -->      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- jQuery -->              <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JS -->  <script src="../js/bootstrap.min.js"></script>      
    <!-- Clock-->              <script src="../js/clock.js" type="text/javascript"></script>


       <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
       <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- // -->
      <!-- * -->
      <!-- * -->

    <!-- Clock  -->
      <script>
        $(document).ready(function() { 
          startclock ();
        })
      </script>
    
    <!-- Popup window -->
      <script>
        function myPopup(myURL, title, myWidth, myHeight) {
            var left = (screen.width - myWidth) / 2;
            var top = (screen.height - myHeight) / 4;
            var myWindow = window.open(myURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + myWidth + ', height=' + myHeight + ', top=' + top + ', left=' + left);
        }
      </script>

    <!-- ColumnSearch -->
      <script>
        $(document).ready(function() {
          $('#dpr').select2();
        });
        $(document).ready(function() {
          $('#pname').select2();
        });
        $(document).ready(function() {
          $('#sname').select2();
        });
      </script>

    <!-- Date Picker -->
      <script>
        $(function() {
          $('#datepicker1, #datepicker2').datetimepicker({
          format:'YYYY-MM-DD',
          });
        });
      </script>

    <!-- Export file -->
      <script>
        function gettype(){
          var attributeValue=  document.getElementById("livetab").getAttribute("href");
          if(attributeValue == "#tab-primary-1"){
            $("#type").val(attributeValue);
            $("#type2").val(attributeValue);
          }            
        }
        function gettype2(){
          var attributeValue=  document.getElementById("closetab").getAttribute("href");
          if(attributeValue == "#tab-primary-99"){
            $("#type").val(attributeValue);
            $("#type2").val(attributeValue);
          }
        }
      </script>
      

    <!-- Style CSS -->
      <style type="text/css">
        input[type="submit"]
        {
          
          color: #fff;
          font-weight: bold;
          text-transform: uppercase;
        }

        b{
          color: #000;
          letter-spacing: 1px;
          font-size: 13px;
        }
        .project_detail>div
        {
          margin: 5px auto;
        }
        .project_detail h5
        {
          margin: 0 5px;
        }
        .project_detail
        {
          background: #d7d5d682;
        }
        .heading_detail_unit
        {
          background: #800000;
        }
        .project_detail, .heading_detail_unit, .detail_unit
        {
          margin: 10px auto;
        }
        .detail_unit>div
        {
        margin: 10px auto; 
        }
        .heading_detail_unit h4
        {
          font-size: 16px;
          font-weight: 500;
          letter-spacing: 1px;
          color: #fff;
        }
        #closebtn
        {
          background: red;
          opacity: 1;
          padding: 5px;
          border-radius: 3px;
        }
        /*#track
        {
          background: blue;
          opacity: 1;
          padding: 5px;
          border-radius: 3px;
        }*/
      </style>
  </head>

  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php');  // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark alert-basic p-3" style="font-weight: 700; /* color:lightseagreen; */">
              <i class='fas fa-angle-double-right' style='font-size:25px'><strong>Daily Progress Report (DPR) :-</strong></i>
            </h4>
          </div>          <!-- /.col-lg-12 -->
        </div>           <!-- /.row -->
        
        <div class="row">        <!-- Filter Head Row Starts Here -->
          <div class="col-lg-10 col-md-10 col-sm-10">
            <form name="search" method="GET">
              <!-- DPR By -->
                <div class="col-lg-3">
                  <label for="dpr"><b>DPR By :</b></label>
                  <select name="dpr" id="dpr" class="form-control" placeholder="Report By...">
                    <option value="">--Select Name.--</option>
                    <?php
                        $qry1 = "SELECT x.*,y.fullname,y.id as yid FROM main_dpr x, mstr_emp y WHERE x.created_by=y.id GROUP BY y.id"; 
                        $srch_dpr=mysqli_query($con,$qry1);
                        while ($dpr = mysqli_fetch_object($srch_dpr)) { 
                          $selected = ( $dpr->yid==$_GET['dpr'] ? ' selected' : '' );
                          echo '<option value="'.$dpr->yid.'"'.$selected.'>'.$dpr->fullname.'</option>';
                        }
                    ?>
                  </select>
                </div>
              <!-- Project name -->
                <div class="col-lg-3">
                  <label for="pname"><b>Project Name :</b></label>
                  <select name="pname" id="pname" class="form-control ">
                    <option value="">--Select Project.--</option>
                    <?php
                        $qry1 = "SELECT id, pname FROM prj_project"; 
                        $srch_pname=mysqli_query($con,$qry1);
                        while ($pname = mysqli_fetch_object($srch_pname)) { 
                          $selected = ( $pname->pname==$_GET['pname'] ? ' selected' : '' );
                          echo '<option value="'.$pname->pname.'"'.$selected.'>'.$pname->pname.'</option>';
                        }
                    ?>
                  </select>
                </div>
              <!--  From-Date  -->
                <div class="col-lg-3">      
                  <label for="date1"><b>From:</b></label>
                  <div class='input-group date' id='datepicker1'>
                    <input type="text" name="date1" id="date1" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                  </div>
                </div>
              <!--  To-Date  -->
                <div class="col-lg-3">      
                  <label for="date2"><b>To:</b></label>
                  <div class='input-group date' id='datepicker2'>
                    <input type="text" name="date2" id="date2" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                  </div>
                </div>
              <!-- State name -->
                <div class="col-lg-3">
                  <label for="sname"><b>State Name :</b></label>
                  <select name="sname" id="sname" class="form-control ">
                      <option value="">--Select Project.--</option>
                      <?php
                          $qry1 = "SELECT id, sname FROM prj_state"; 
                          $srch_sname=mysqli_query($con,$qry1);
                          while ($sname = mysqli_fetch_object($srch_sname)) { 
                            $selected = ( $sname->sname==$_GET['sname'] ? ' selected' : '' );
                            echo '<option value="'.$sname->sname.'"'.$selected.'>'.$sname->sname.'</option>';
                          }
                      ?>
                  </select>
                </div>
              <!--  Search  -->    
                <div class="col-lg-2"> 
                  <button type="submit" id="srcbtn" class="btn btn-success btn-sm" name="search" style="width:100%; font-family:system-ui; margin-top: 23px; font-weight: bold; font-size:14px;">Search <i class="fa fa-search"></i></button>
                </div>
              <!--  Refresh  -->
                <div class="col-lg-1">
                  <a href="alldpr_rpt.php" type="button" class="btn btn-info btn-sm" style="margin-top: 23px; width:55%; padding: 4px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                </div>
            </form>
          </div>          <!-- /.col-lg-12 -->
        </div><br>          <!-- /Filter Head Row End -->



        <div class="row">                       <!---------- Panel Row Starts Here ------------>
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                <form method="post">
                  <?php 
                  if($_SESSION['ERP_SESS_ID']==$get_adminvalue) 
                  {
                    ?>
                    <span> 
                      <input type="submit" name="all_dpr" class="btn btn-success btn-md" value="All"/>
                    </span>

                    <?php 
                    $pending_count=mysqli_query($con,"SELECT COUNT(id) AS pndcnt FROM main_dpr  WHERE  status='0' ");
                    $pending_count_admin = $pending_count->fetch_object();
                    ?>

                    <button class="btn btn-primary" type="submit" name="pending_dpr" >Pending<span class="badge" style="background: red;margin-left: 5px;"><?php echo 

                    $pending_count_admin->pndcnt; ?></span></button> 
                    <?php 
                    $review_count=mysqli_query($con,"SELECT COUNT(DISTINCT p.dpr_id) AS rvnt FROM main_dpr_admin_review p LEFT JOIN main_dpr v ON p.dpr_id=v.id WHERE  p.userID='user' AND p.read_status='0' ");

                    $review_count_admin = $review_count->fetch_object();
                        // print_r($review_count_admin);
                      // die();
                    if ($review_count_admin->rvnt>0) 
                    {
                      ?>
                      <button class="btn btn-primary" type="submit" name="review_dpr_admin" >Review<span class="badge" style="background: red;margin-left: 5px;"><?php echo $review_count_admin->rvnt; ?></span></button>
                      <?php
                    }
                  } 

                  if($_SESSION['ERP_SESS_ID']==$user) {
                    ?>
                    <span>
                      <a href="adddpr.php" class="btn btn-success btn-md" style="font-weight: bold;">ADD MAINTENANCE DPR</a>
                    </span>
                    
                    <?php
                    $review=mysqli_query($con,"SELECT COUNT(DISTINCT p.dpr_id) AS rvnt,v.* FROM main_dpr_admin_review p LEFT JOIN main_dpr v ON p.dpr_id=v.id WHERE v.created_by='".$_SESSION['ERP_SESS_ID']."' AND p.userID='admin' AND p.read_status='0' ");
                      // print_r($_SESSION['ERP_SESS_ID']);
                      // die();
                    $result_review_count = $review->fetch_object();
                    if ($result_review_count->rvnt>0 && $result_review_count->by_Approve_ID=='') {
                      // print_r($_SESSION['by_Approve_ID']);
                      // die();
                    
                      ?>
                        <button class="btn btn-primary" type="submit" name="review_dpr" >Review<span class="badge" style="background: red;margin-left: 5px;"><?php echo $result_review_count->rvnt; ?></span></button>
                
                      <?php
                      //  print_r($_SESSION['by_Approve_ID']);
                      //  die();
                    }
                  }
                  ?>
                </form>
                            
                
              </div>     <!--------------------- /.panel-heading ------------------------------------------------------------------------------------------------------------------>


              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped" id="datatable">
                    <thead>
                      <tr>
                        <th>Sl.No.</th>
                        <th>DPR By</th>
                        <th>DPR Date</th>
                        <th>Project</th>
                        <th>Subproject</th>
                        <th>State</th>
                        <th>District</th>
                        <th>Block</th>
                        <th>Gram Panchayat</th>
                        <th>Village</th>
                        <th>DPR Submitted On</th>
                        <th>Status</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      //_______________________________________[  Column Filter Conditions  ]_________________________________________________________
                      if(isset($_GET['search'])){
                        $dpr = $_GET['dpr'];
                        $pname = $_GET['pname'];
                        $sname = $_GET['sname'];
                        $date1 = $_GET['date1'];    
                        $date2 = $_GET['date2'];
                        
                        if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != ""){
                          $date1=$_GET['date1'];
                          $date2=$_GET['date2'];
                          $dateS = "a.pdate BETWEEN '$date1' AND '$date2'"; 
                        }
                        else{$dateS = '1=1';}

                        if(isset($_GET['dpr']) && 
                          $_GET['dpr'] !=""){
                          $dpr=$_GET['dpr'];
                          $dprS = "a.created_by = '$dpr'"; 
                        }
                        else{$dprS = '1=1';}

                        if(isset($_GET['pname']) && $_GET['pname'] !=""){
                          $pname=$_GET['pname'];
                          $pnameS = "h.pname = '$pname'"; 
                        }
                        else{$pnameS = '1=1';}

                        if(isset($_GET['sname']) && $_GET['sname'] !=""){
                          $sname=$_GET['sname'];
                          $snameS = "b.sname = '$sname'"; 
                        }
                        else{$snameS = '1=1';}

                        // $ss=;
                        // echo $ss;

                        $result = mysqli_query($con,"SELECT a.*,b.sname,c.distname,d.blockname,e.gpname,f.villagename,g.fullname,h.pname,i.spname FROM `main_dpr` a, `prj_state` b, `prj_district` c, `prj_block` d, `prj_gpanchayat` e, `prj_village` f, `mstr_emp` g,`prj_project` h,`prj_subproject` i WHERE $dprS AND $pnameS AND $snameS AND $dateS AND a.`sid`= b.`id` AND a.`did`= c.`id` AND a.`bid`= d.`id` AND a.`gid`= e.`id` AND a.`vid`= f.`id` AND a.`created_by`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id` ORDER BY a.`id` DESC");

                      }else{
                        $result = mysqli_query($con,"SELECT a.*,b.sname,c.distname,d.blockname,e.gpname,f.villagename,g.fullname,h.pname,i.spname FROM `main_dpr` a, `prj_state` b, `prj_district` c, `prj_block` d, `prj_gpanchayat` e, `prj_village` f, `mstr_emp` g,`prj_project` h,`prj_subproject` i WHERE a.`sid`= b.`id` AND a.`did`= c.`id` AND a.`bid`= d.`id` AND a.`gid`= e.`id` AND a.`vid`= f.`id` AND a.`created_by`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id` ORDER BY a.`id` DESC");
                      }?>

                      <!-- <<<<<<<<<<> File-Export <>>>>>>>>>> -->

                      <?php 
                      if($_SESSION['ERP_SESS_ID']==$get_adminvalue) {
                        if(isset($_GET['dpr'])!='' && isset($_GET['date1'])!='' && isset($_GET['date2'])!='' && isset($_GET['pname'])!='' && isset($_GET['sname'])!='') {
                          $dpr = $_GET['dpr'];
                          $pname = $_GET['pname'];
                          $sname = $_GET['sname'];
                          $date1 = date("Y-m-d", strtotime($_GET['date1']));    
                          $date2 = date("Y-m-d", strtotime($_GET['date2']));
                        } else {
                          $dpr = '';
                          $pname = '';
                          $sname = '';
                          $date1 = '';
                          $date2 = '';
                        } ?>
                        
                        <!-- <a href="resco_dpr_excel.php?fd=?=$formdate?>&td=?=$todate?>"> -->
                        <a href="main_dpr_excel.php?fd=<?=$date1?>&td=<?=$date2?>&dpr=<?=$dpr?>&pn=<?=$pname?>&sn=<?=$sname?>"><button class="btn btn-success btn-m float-right" style="background-color:green;">
                          <i class="fa fa-download" aria-hidden="true">_</i>Save as Excel_<i class="fa fa-file-excel-o"></i></button>
                        </a>
                      <?php }


                        //<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<< Pagination Start >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>

                          $query = mysqli_query($con, "SELECT COUNT(*) as `num`, a.*,b.sname,c.distname,d.blockname,e.gpname,f.villagename,g.fullname,h.pname,i.spname FROM `main_dpr` a, `prj_state` b, `prj_district` c, `prj_block` d, `prj_gpanchayat` e, `prj_village` f, `mstr_emp` g ,`prj_project` h,`prj_subproject` i WHERE a.`sid`= b.`id` AND a.`did`= c.`id` AND a.`bid`= d.`id` AND a.`gid`= e.`id` AND a.`vid`= f.`id` AND a.`created_by`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id` ORDER BY a.`id` DESC");

                          $total_pages = mysqli_fetch_array($query);
                          $total_pages = $total_pages['num'];
                          $limit = 30;                                 // How many items to show per page    

                          if(isset($_GET['page'])) {
                            $page = $_GET['page'];
                          } else {
                            $page = 0;
                          }    

                          if($page)
                            $start = ($page - 1) * $limit;                 // First item to display on this page
                          else
                            $start = 0;                                  // If no page var is given, set start to  
                          /* Setup page vars for display. */
                          if ($page == 0) $page = 1;                   // If no page var is given, default to 1.
                          $prev = $page - 1;                          // Previous page is page - 1    
                          $first_number = $prev+1;                   // Mid Portion
                          $showing_limit = $first_number+2;         // Pagination
                          $next = $showing_limit + 1;              // Next page is page + 1
                          $lastpage = ceil($total_pages/$limit);  // Lastpage is = total pages / items per page, rounded up.
                          $last_number = $lastpage-2;
                          $pagination = "";

                          if($lastpage > 1){
                            $pagination .= "<div class=\"pagination\">";       
                            // Previous button
                            if ($page > 1){
                              $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                              $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                            }else{
                              $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
                              $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;";
                            }

                            if ($page > $last_number){
                              for($i = $last_number; $i <= $last_number+2; $i++) {
                                $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                              }
                            }else{
                              for($i = $first_number; $i <= $showing_limit; $i++) {
                                $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                              }
                            }
                            // Next button
                            if ($page < $last_number){
                              $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
                              $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
                            } else{
                              $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                              $pagination.= "<span class=\"disabled\">Last »|</span>";
                            }
                            $pagination.= "</div>\n";       
                          }
                          
                        //<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<< Pagination End >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>

                        if(isset($_GET['search'])){ // For Search
                          //$dprsearch = mysqli_real_escape_string($con,$_GET['search']); // Prevent SQL-Injection

                          $result = mysqli_query($con,"SELECT a.*,b.sname,c.distname,d.blockname,e.gpname,f.villagename,g.fullname,h.pname,i.spname FROM `main_dpr` a, `prj_state` b, `prj_district` c, `prj_block` d, `prj_gpanchayat` e, `prj_village` f, `mstr_emp` g,`prj_project` h,`prj_subproject` i WHERE $dprS AND $pnameS AND $snameS AND $dateS AND a.`sid`= b.`id` AND a.`did`= c.`id` AND a.`bid`= d.`id` AND a.`gid`= e.`id` AND a.`vid`= f.`id` AND a.`created_by`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id` ORDER BY a.`id` DESC limit $start,$limit ");
                        }

                        else{ // For Normal
                          if ($_SESSION['ERP_SESS_ID']==$get_adminvalue) {
                            if (isset($_REQUEST['searchdpr'])) {
                            $result = mysqli_query($con, "SELECT * FROM `main_dpr` WHERE DATE(pdate) BETWEEN '".$_REQUEST['from_date']."' AND '".$_REQUEST['to_date']."' GROUP BY id limit $start,$limit");
                            //  $current_url = explode('?', $current_url);
                            // echo $current_url[0];
                            }elseif (isset($_POST['all_dpr'])) {
                                $result = mysqli_query($con, "SELECT * FROM `main_dpr`  GROUP BY id ORDER BY created_on DESC limit $start,$limit");
                            }elseif (isset($_POST['pending_dpr'])) {
                                $result = mysqli_query($con, "SELECT * FROM `main_dpr`  WHERE status='0' GROUP BY id ORDER BY created_on DESC limit $start,$limit");
                            }elseif (isset($_POST['review_dpr_admin'])) {
                                $result=mysqli_query($con,"SELECT DISTINCT p.*,v.dpr_id FROM main_dpr p LEFT JOIN main_dpr_admin_review v ON p.id=v.dpr_id WHERE  v.read_status='0' AND v.userID='user' limit $start,$limit");
                            }else{
                                $result = mysqli_query($con, "SELECT * FROM `main_dpr`  GROUP BY id ORDER BY created_on DESC limit $start,$limit");
                            }
                          }

                          if ($_SESSION['ERP_SESS_ID']==$user) {
                            if (isset($_REQUEST['searchdpr'])) {
                            $result = mysqli_query($con, "SELECT * FROM `main_dpr`  WHERE `created_by`=".$_SESSION['ERP_SESS_ID']." AND DATE(pdate) BETWEEN '".$_REQUEST['from_date']."' AND '".$_REQUEST['to_date']."' GROUP BY id limit $start,$limit");
                            }elseif (isset($_POST['review_dpr'])) {
                                $result=mysqli_query($con,"SELECT DISTINCT p.*,v.dpr_id FROM main_dpr p LEFT JOIN main_dpr_admin_review v ON p.id=v.dpr_id WHERE p.created_by='".$_SESSION['ERP_SESS_ID']."' AND v.read_status='0' AND v.userID='admin' limit $start,$limit");
                            }else{
                                $result = mysqli_query($con, "SELECT * FROM `main_dpr`  WHERE `created_by`=".$_SESSION['ERP_SESS_ID']."  ORDER BY created_on DESC limit $start,$limit");
                                                        
                            }
                          }

                          // $result = mysqli_query($con,"SELECT a.*,b.sname,c.distname,d.blockname,e.gpname,f.villagename,g.fullname,h.pname,i.spname FROM `main_dpr` a, `prj_state` b, `prj_district` c, `prj_block` d, `prj_gpanchayat` e, `prj_village` f, `mstr_emp` g ,`prj_project` h,`prj_subproject` i WHERE a.`sid`= b.`id` AND a.`did`= c.`id` AND a.`bid`= d.`id` AND a.`gid`= e.`id` AND a.`vid`= f.`id` AND a.`created_by`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id`AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id` ORDER BY a.`id` DESC limit $start,$limit");
                        }

                        $total_results = mysqli_num_rows($result);

                        if($total_results == 0) { // Set For Record Not Found
                          $Error_message="NO RECORDS FOUND";
                        }

                        $i=$start+1;
                        while($fetch=mysqli_fetch_object($result))
                        {
                          $ldate = date("Y-m-d", strtotime($fetch->pdate)); 
                          $result2 = mysqli_query($con,"SELECT x.* FROM `api_user_punchin` x WHERE  x.`date`='".$fetch->pdate."' AND   x.`user_id`='".$fetch->created_by."'");
                          $fetch2= mysqli_fetch_object($result2);

                          $result3 = mysqli_query($con,"SELECT x.* FROM `api_user_phone_details` x WHERE  x.`date`='".$fetch->pdate."' AND  x.`user_id`='".$fetch->created_by."'");
                          $fetch3= mysqli_fetch_object($result3);
                          ?>
                          <tr>
                            <td><?php echo $i; ?></td>
                            <td>
                                <?php
                                  $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch->created_by."' ");
                                  $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                  echo $fetch_dpr_by->fullname;
                                ?> 
                            </td>
                            <td><?php echo $ldate = date("Y-m-d", strtotime($fetch->pdate));?></td>
                            <td>
                              <?php 
                                $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$fetch->projectID'");
                                $fetch_prj = mysqli_fetch_object($project);
                                echo $fetch_prj->pname;
                              ?>
                            </td>
                            <td>
                              <?php
                                $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$fetch->subprojectID'");
                                $fetch_subprj = mysqli_fetch_object($sub_project);
                                echo $fetch_subprj->spname;
                              ?>                               
                            </td>
                            <td>
                              <?php
                                $state_by = mysqli_query($con, "SELECT sname FROM `prj_state`  WHERE id='".$fetch->sid."' ");
                                $fetch_dpr_state=mysqli_fetch_object($state_by);
                                echo $fetch_dpr_state->sname;
                              ?>                             
                            </td>
                            <td>
                              <?php 
                                $dist_by = mysqli_query($con, "SELECT distname FROM `prj_district`  WHERE id='".$fetch->did."' ");
                                $fetch_dpr_dist=mysqli_fetch_object($dist_by);
                                echo $fetch_dpr_dist->distname;
                              ?>
                            </td>
                            <td>
                              <?php 
                                $block_by = mysqli_query($con, "SELECT blockname FROM `prj_block`  WHERE id='".$fetch->bid."' ");
                                $fetch_dpr_block=mysqli_fetch_object($block_by);
                                echo $fetch_dpr_block->blockname; 
                              ?>
                            </td>
                            <td>
                              <?php 
                                $gp_by = mysqli_query($con, "SELECT gpname FROM `prj_gpanchayat`  WHERE id='".$fetch->gid."' ");
                                $fetch_dpr_gp=mysqli_fetch_object($gp_by);
                                echo $fetch_dpr_gp->gpname;
                              ?>
                            </td>
                            <td>
                              <?php 
                                $v_by = mysqli_query($con, "SELECT villagename FROM `prj_village`  WHERE id='".$fetch->vid."' ");
                                $fetch_dpr_v=mysqli_fetch_object($v_by);
                                echo $fetch_dpr_v->villagename; 
                              ?>
                            </td>
                            <td><?php echo $date = date("Y-m-d", strtotime($fetch->created_on));  ?></td>
                            <td>
                              <?php
                                  $status='';
                                if ($fetch->status==0) {
                                  echo  $status="<h5><span class='label label-default'>Pending</span></h5>";
                                }
                                if ($fetch->status==1) {
                                  echo  $status="<h5><span class='label label-info'>Approved</span></h5>";
                                }
                                if ($fetch->status==2) {
                                  echo  $status="<h5><span class='label label-warning'>Review</span></h5>";
                                }
                                if ($fetch->status==3) {
                                  echo  $status="<h5><span class='label label-danger'>Cancelled</span></h5>";
                                }
                              ?>
                            </td>
                            <td>
                              <a href="javascript:void(0);" data-toggle="modal" data-target="#DPRmodal<?php echo $fetch->id;?>" data-id="<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>View</b></a>
                              <!-- <a href="vwdpr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a> -->
                            </td>
                          </tr>

                          <!---------------------------------------- view modal ---------------------------------------------------------------->

                          <div class="modal fade" id="DPRmodal<?php echo $fetch->id;?>" role="dialog">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">                          <!-- Modal content-->
                                <div class="modal-header" >
                                  <button type="button" id="closebtn" class="close" data-dismiss="modal">&times;</button>
                                  <h4 class="modal-title"><?php echo $fetch_dpr_by->fullname." (".$ldate.")";?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tracking Report Available:
                                    <button style="background-color:white; border:none;"><?php
                                      $status2='';
                                      if ($fetch2->status==0) {
                                        echo  $status2="<h3><span class='btn btn-danger'>NO</span></h3>";
                                      }else{
                                        echo  $status2="<h3><span class='btn btn-success'>YES</span></h3>";
                                      }
                                      ?>
                                    </button>
                                    <button type="button" id="track"  class="w3-button w3-circle w3-teal" onclick="myPopup ('<?php echo SITE_URL; ?>/basic/tracker/map.php?user_id=<?php echo $fetch->created_by;?>&date=<?php echo $ldate;?>&name=<?php echo $fetch_dpr_by->fullname;?>', 'web',1050, 500)" style="background-color:#2e4354 ; border-radius: 4px; border:none; margin-top:14px;width:30px;color:white; " data-toggle="modal" data-target="#DPRmodal" ><i class="fa fa-location-arrow fa-6"></i></button>
                                  </h4>
                                </div>
                                <div class="modal-body">
                                  <div class="row project_detail">
                                    <div class="col-md-4"><b>Project: </b> <?php echo $fetch_prj->pname;?></div>
                                    <div class="col-md-4"><b>SubProject: </b> <?php echo $fetch_subprj->spname;?></div>
                                    <div class="col-md-4"><b>State: </b> <?php echo $fetch_dpr_state->sname; ?></div>
                                    <div class="col-md-4"><b>District: </b> <?php echo $fetch_dpr_dist->distname; ?></div> 
                                    <div class="col-md-4"><b>Block: </b> <?php echo $fetch_dpr_block->blockname; ?></div> 
                                    <div class="col-md-4"><b>Gramapanchayat: </b> <?php echo $fetch_dpr_gp->gpname; ?></div>
                                    <div class="col-md-4"><b>Village: </b> <?php echo $fetch_dpr_v->villagename; ?></div>  
                                    <div class="col-md-4" style="display: flex;"><b>Status: </b> <?php echo $status;?></div>
                                    <div class="col-md-4"><b>Created On: </b> <?php echo $date;?></div>
                                    <!--  <a href="map.php?user_id=<?php echo $fetch->id; ?>&date=<?php echo $date; ?>&name=<?php echo $fetch->fullname; ?>" style="text-decoration:none;" ><i class="fa fa-location-arrow fa-6"></i></a> -->
                                  </div>
                                  <div class="row heading_detail_unit">
                                    <div class="col-md-6"><h4>Work Details</h4></div>
                                    <div class="col-md-3"><h4>Photo Before Work</h4></div>
                                    <div class="col-md-3"><h4>Photo After Work</h4></div>
                                  </div>
                                  <div class="row detail_unit">
                                    <div class="col-md-6"><b> <p> <?php echo $fetch->workdtls;?></p></b></div>
                                    <div class="col-md-3">
                                      <?php 
                                        if ($fetch->bfrwrkpic != '') {
                                      ?>
                                      <a href="images/dpr/<?php echo $fetch->bfrwrkpic; ?>" target="_blank">
                                        <img src="images/dpr/<?php echo $fetch->bfrwrkpic; ?>" width="100px" height="100px">
                                      </a>
                                      <?php
                                        }else{
                                          echo "No Image";
                                        }
                                      ?>
                                    </div>
                                    <div class="col-md-3">
                                      <?php
                                        if ($fetch->aftrwrkpic != '') {
                                      ?>
                                      <a href="images/dpr/<?php echo $fetch->aftrwrkpic; ?>" target="_blank">
                                        <img src="images/dpr/<?php echo $fetch->aftrwrkpic; ?>" width="100px" height="100px">
                                      </a>
                                      <?php
                                        }else{
                                          echo "No Image";
                                        }
                                      ?>
                                    </div>
                                  </div>
                                  <?php
                                  if ($_SESSION['ERP_SESS_ID']==$get_adminvalue){ //for admin
                                    If($fetch->status==0 || $fetch->status==2) {
                                      ?>
                                      <div class="row">
                                        <div class="col-md-12">
                                          <ul class="nav nav-tabs">
                                            <li class="nav-item">
                                              <a class="nav-link" data-toggle="tab" href="#approve<?php echo $fetch->id;?>">Approve</a>
                                            </li>
                                            <li class="nav-item">
                                              <a class="nav-link" data-toggle="tab" href="#recheck<?php echo $fetch->id;?>">Review</a>
                                            </li>
                                            <li class="nav-item">
                                              <a class="nav-link" data-toggle="tab" href="#cancel<?php echo $fetch->id;?>">Cancel</a>
                                            </li>
                                          </ul>
                                          <div class="tab-content col-md-12">
                                            <form method="post">
                                              <input type="hidden" name="id" value="<?php echo $fetch->id;?>">
                                              <div id="approve<?php echo $fetch->id;?>" class="tab-pane fade"><br>
                                                <label for="project">Reason of Approval<span>*</span></label>
                                                  <textarea class="form-control" name="reason_approve"></textarea>
                                                  <input type="submit" value="Approve" name="approve_btn" class="btn btn-success btn-md"/>
                                              </div>
                                              <div id="recheck<?php echo $fetch->id;?>" class="tab-pane fade"><br>
                                                <label for="Reason of Recheck">Reason of Review<span>*</span></label>
                                                <textarea class="form-control" name="comment_review"></textarea>
                                                <input type="submit" value="Review" name="review_btn" class="btn btn-success btn-md"/>
                                              </div>
                                              <div id="cancel<?php echo $fetch->id;?>" class="tab-pane fade"><br>
                                                <label for="project">Reason of Cancelation<span>*</span></label>
                                                <textarea class="form-control" name="reason_cancel"></textarea>
                                                <input type="submit" value="Cancel" name="cancel_btn" class="btn btn-success btn-md"/>
                                              </div>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                      <?php
                                    }
                                  }
                                  if ($fetch->status==1) {
                                    $apprv_by_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch->by_Approve_ID."' ");
                                    $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);
                                    ?>
                                    <div class="row">
                                      <div class="col-md-12">
                                        <h3><u>Approval Details</u></h3>
                                        <p><b>Approved By:</b> <?php echo $fetch_apprv_name->fullname;?></p>
                                        <p><b>Reason of Approval:</b> <?php echo $fetch->approve_reason;?></p>
                                      </div>
                                    </div>
                                    <?php
                                  }
                                  if ($fetch->status==3) {
                                    $apprv_by_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch->by_Approve_ID."' ");
                                    $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);
                                    ?>
                                    <div class="row">
                                      <div class="col-md-12">
                                        <h3><u>Cancellation Details</u></h3>
                                        <p><b>Cancelled By:</b> <?php echo $fetch_apprv_name->fullname;?></p>
                                        <p><b>Reason of Cancellation:</b> <?php echo $fetch->approve_reason;?></p>
                                      </div>
                                    </div>
                                    <?php
                                  }
                                  $getreview = mysqli_query($con, "SELECT * FROM `main_dpr_admin_review`  WHERE dpr_id='".$fetch->id."' ORDER BY dpr_id ASC");

                                  if ($getreview->num_rows>0)  {
                                    echo "<h3><u>Reviews</u></h3>";
                                    while ($fetchreview=mysqli_fetch_object($getreview)) {
                                      $admin_user_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchreview->Reviewby."' ");
                                      $fetch_au_name = mysqli_fetch_object($admin_user_name);
                                      echo "<div class='row'><div class='col-md-3'><b>".$fetch_au_name->fullname.":</b></div> <div class='col-md-3'>".$fetchreview->Reviewmsg."</div> <div class='col-md-3'>".date("Y-m-d", strtotime($fetchreview->created_date))."</div></div> <br>";
                                    }
                                      
                                    if ($_SESSION['ERP_SESS_ID']==$user) {//for user
                                      
                                      if($fetch->status==2) {
                                        ?>
                                        <form method="post">
                                          <input type="hidden" name="main_user" value="<?php echo $fetch->id; ?>">
                                          <textarea class="form-control" placeholder="Enter Review" name="user-review"></textarea>
                                          <input type="submit" name="review_user_submit" class="btn btn-success btn-md" value="Review Submit">
                                        </form>
                                        <?php
                                      }
                                    }
                                  }
                                  ?>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                  </div>
                                </div>          <!-- // modal-body -->
                              </div>           <!-- // modal-content -->
                            </div>            <!-- // modal-dialog -->
                          </div>             <!-- // modal fade -->

                        <?php $i++; } ?>
                        <?php // Error Message For Record Not Found.
                          if(isset($Error_message)) {
                            echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
                          }
                        ?>
                    </tbody>
                  </table>
                  <?php          //Displaying Pagination.
                    if(!isset($_GET['search'])) {
                      echo $pagination;
                    }
                  ?>
                </div>      <!-- //.table-responsive -->
              </div>       <!-- //.panel-body -->
            </div>        <!-- //.panel -->
          </div>         <!-- //.Body Ends Here -->
        </div>          <!-- //.row -->
      </div>           <!-- //.#page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>           <!-- //.wrapper -->

    <!-- Metis Menu Plugin JavaScript -->    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->        <script src="../js/startmin.js"></script>

  </body>
</html>

