<?php require_once ('../../auth.php'); ?>
<?php require_once('../../config.php'); 
//include_once('../../workflownotif.php');
?>
<?php
error_reporting(0);
$slid = $_SESSION['ERP_SESS_ID'];
$qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");
$res = mysqli_fetch_object($qry);
$m_ref = $res->mstr_ref_id;
if($m_ref == 0){
  $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$slid'");                                           
}else {
  $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id AND y.ref_id='$m_ref'");
}
$afmstrdata =mysqli_fetch_object($ftchmstrdata);
$get_adminvalue=$user='';
if ( ($afmstrdata->loc_type=="office" && $afmstrdata->department_id==19) || ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '74')){
  $get_adminvalue=$_SESSION['ERP_SESS_ID'];
}
if (($afmstrdata->loc_type=="project") || ($_SESSION['ERP_SESS_ID'] == '610')){
  $user=$_SESSION['ERP_SESS_ID'];
}


if (isset($_POST['approve_btn'])) {
  $getid=$_POST['rescoid'];
  $query =mysqli_query($con, "UPDATE `resco_dpr` set `status`='1' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_approve']."' WHERE rescoID='$getid' ");
  $sqls=mysqli_query($con,"SELECT * FROM resco_dpr where rescoID=$getid");
  $data=mysqli_fetch_object($sqls);
  $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$data->projectID."'  ");
  $efq=mysqli_fetch_object($eq);
  $prj_name=$efq->pname;
  $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`='".$data->SubprojectID."' ");
  $efqs=mysqli_fetch_object($esq);
  $prj_names=$efqs->spname;
  $query_user_review = mysqli_query($con, "UPDATE `resco_dpr_review` set `read_status`='1'  WHERE rescoid = $getid AND userID='user' OR userID='admin' " );
  echo "<script>window.location.href = 'resco_dpr_list_new.php';</script>";
  $amount = "";
  $created_id = $get_adminvalue ;
  $apprv_id = $data->adminId;
  $created_date=$data->created_date;
  $msg = "This Request is Approved By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name  ." And SubProject ". $prj_names ." on ". $created_date ;
  $page_url = "resco/resco_panel/resco_dpr_list_new.php";
  sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);
  echo '<script>location.href="resco_dpr_list_new.php"</script>';
}
if (isset($_POST['review_btn'])){ //for admin
  $getid=$_POST['rescoid'];
  $query1 =mysqli_query($con, "UPDATE `resco_dpr` set `status`='2' WHERE rescoID= $getid ");
  $query_user_review = mysqli_query($con, "UPDATE `resco_dpr_review` set `read_status`='1'  WHERE rescoid =  $getid AND userID='user' " );
  $sqls=mysqli_query($con,"SELECT * FROM resco_dpr where rescoID=$getid");
  $data=mysqli_fetch_object($sqls);
  $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$data->projectID."'  ");
  $efq=mysqli_fetch_object($eq);
  $prj_name=$efq->pname;
  $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`='".$data->SubprojectID."' ");
  $efqs=mysqli_fetch_object($esq);
  $prj_names=$efqs->spname;
  $review_qry = mysqli_query($con,"INSERT INTO resco_dpr_review(rescoid,Reviewby,Reviewmsg,userID) VALUES ( $getid, '".$_SESSION['ERP_SESS_ID']."', '".$_POST['comment_review']."', 'admin')");
  if ($review_qry==true) {
    echo "<script>window.location.href = 'resco_dpr_list_new.php';</script>";
  }
  $amount = "";
  $created_id = $get_adminvalue ;
  $apprv_id = $data->adminId;
  $created_date=$data->created_date;
  $msg = "This Request is Rechecked By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name  ." And SubProject ". $prj_names ." on ". $created_date ;
  $page_url = "resco/resco_panel/resco_dpr_list_new.php";
  sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created_id);
  echo '<script>location.href="resco_dpr_list_new.php"</script>';
}

if (isset($_POST['review_user_submit'])){ //for user

  $getid=$_POST['rescoid_user'];
  $updt_read_sts = mysqli_query($con, "UPDATE `resco_dpr_review` set `read_status`='1'  WHERE rescoid = $getid AND userID='admin' " );
  $sqls=mysqli_query($con,"SELECT * FROM resco_dpr where rescoID=$getid");
  $data=mysqli_fetch_object($sqls);
  $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$data->projectID."'  ");
  $efq=mysqli_fetch_object($eq);
  $prj_name=$efq->pname;
  $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`='".$data->SubprojectID."' ");
  $efqs=mysqli_fetch_object($esq);
  $prj_names=$efqs->spname;
  $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='19' AND (x.location_id='1'||x.location_id='2'||x.location_id='3') UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='19' AND (x.location_id='1'||x.location_id='2'||x.location_id='3'))");
  while($rows = mysqli_fetch_object($ftchmstrdata)) {
    $get_data[] = $rows->empID;
  }
  $frstapprvr= implode(",",$get_data);
  $review_user_qry = mysqli_query($con,"INSERT INTO resco_dpr_review(rescoid,Reviewby,Reviewmsg,userID) VALUES ($getid, '".$_SESSION['ERP_SESS_ID']."', '".$_POST['user-review']."', 'user')");
  if ($review_user_qry==true) {
    echo "<script>window.location.href = 'resco_dpr_list_new.php';</script>";
  }
    $amount = "";
    $apprv_id = $frstapprvr;
    $created_id = $data->adminId;
    $created_date=$data->created_date;
    $msg = "This Request is Replyed By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name  ." And SubProject ". $prj_names ." on ". $created_date ;
    $page_url = "resco/resco_panel/resco_dpr_list_new.php";
    sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created_id);
    echo '<script>location.href="resco_dpr_list_new.php"</script>';
}
if (isset($_POST['cancel_btn'])) {
  $getid=$_POST['rescoid'];
  $query =mysqli_query($con, "UPDATE `resco_dpr` set `status`='3' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_cancel']."' WHERE rescoID=$getid ");
  $sqls=mysqli_query($con,"SELECT * FROM resco_dpr where rescoID=$getid");
  $data=mysqli_fetch_object($sqls);
  $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$data->projectID."'  ");
  $efq=mysqli_fetch_object($eq);
  $prj_name=$efq->pname;
  $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`='".$data->SubprojectID."' ");
  $efqs=mysqli_fetch_object($esq);
  $prj_names=$efqs->spname;
  $query_user_review = mysqli_query($con, "UPDATE `resco_dpr_review` set `read_status`='1'  WHERE rescoid = $getid AND userID='user' OR userID='admin' " );
  $amount = "";
  $created_id = $get_adminvalue ;
  $apprv_id = $data->adminId;
  $created_date=$data->created_date;
  $msg = "This Request is Cancelled By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name  ." And SubProject ". $prj_names ." on ". $created_date ;
  $page_url = "resco/resco_panel/resco_dpr_list_new.php";
  sendWfnotification($con,$msg,$getid,"Reject Message","",$amount,$apprv_id,$page_url,$created_id);
  echo '<script>location.href="resco_dpr_list_new.php"</script>';
}?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>RESCO DPR LIST : Suryam Group</title>

    <!-- Morris Charts CSS -->      <link href="../../css/morris.css" rel="stylesheet">
    <!-- Bootstrap Core CSS -->    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->        <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->        <link href="../../css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->         <link href="../../css/startmin.css" rel="stylesheet">
    <!-- Custom Fonts -->      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- jQuery -->              <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JS -->  <script src="../../js/bootstrap.min.js"></script>      


    <!-- jQuery -->                        <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->    <script src="../js/bootstrap.min.js"></script>

      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
       <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <!-- DATETIMEPICKER CDNs -->
     <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- Clock-->              
      <script src="../../js/clock.js" type="text/javascript"></script>
    <!-- // -->
    <!-- * -->
    <!-- * -->

    <!--  Clock  -->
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
          $('#spname').select2();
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
        th {
          white-space: nowrap;
        }
      </style>
  </head>

  <body>

    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php require_once('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php');   // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark alert-basic p-3" style="font-weight: 700; /* color:lightseagreen; */">
              <i class='fas fa-angle-double-right' style='font-size:25px'><strong>RESCO DPR LIST</strong></i>
            </h4>
          </div>          <!-- /.col-lg-12 -->
        </div>           <!-- /.row -->
        
        <div class="row">        <!-- Filter Head Row Starts Here -->
          <form name="search" method="GET">
            <div class="col-lg-12">
              <!-- DPR By -->
                <div class="col-lg-2">
                  <label for="dpr"><b>DPR By :</b></label>
                  <select name="dpr" id="dpr" class="form-control" >
                    <option value="">--Select Name.--</option>
                    <?php
                        $qry1 = "SELECT x.*,y.fullname,y.id as yid FROM resco_dpr x, mstr_emp y WHERE x.adminId=y.id GROUP BY y.id"; 
                        $srch_dpr=mysqli_query($con,$qry1);
                        while ($dpr = mysqli_fetch_object($srch_dpr)) 
                        { 
                          $selected='';
                          if( isset($_GET['dpr']) )
                          {
                            $selected = ( $dpr->yid==$_GET['dpr'] ? ' selected' : '' );
                          }
                          
                          echo '<option value="'.$dpr->yid.'" '.$selected.'>'.$dpr->fullname.'</option>';
                        }
                    ?>
                  </select>
                </div>
              <!--  From-Date  -->
                <div class="col-lg-2">      
                  <label for="date1"><b>From:</b></label>
                  <div class='input-group date' id='datepicker1'>
                    <input type="text" name="date1" id="date1" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                  </div>
                </div>
              <!--  To-Date  -->
                <div class="col-lg-2">      
                  <label for="date2"><b>To:</b></label>
                  <div class='input-group date' id='datepicker2'>
                    <input type="text" name="date2" id="date2" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                  </div>
                </div>
              <!-- Project name -->
                <div class="col-lg-2">
                  <label for="pname"><b>Project Name :</b></label>
                  <select name="pname" id="pname" class="form-control " autocomplete="off">
                    <option value="">--Select Project.--</option>
                    <?php
                      $qry2 = "SELECT x.*, y.pname, y.id as yid FROM resco_dpr x, prj_project y WHERE x.projectID=y.id GROUP BY y.id"; 
                      $srch_pname=mysqli_query($con,$qry2);
                      while ($pname = mysqli_fetch_object($srch_pname)) { 
                        $selected = ( $pname->yid==$_GET['pname'] ? ' selected' : '' );
                        echo '<option value="'.$pname->yid.'" '.$selected.'>'.$pname->pname.'</option>';
                      }
                    ?>
                  </select>
                </div>

              <!-- Sub-Project name -->
                <div class="col-lg-2">
                  <label for="spname"><b>Sub-Project Name :</b></label>
                  <select name="spname" id="spname" class="form-control " autocomplete="off">
                      <option value="">--Select Sub-Project.--</option>
                      <?php
                          $qry3 = "SELECT x.*, y.spname, y.id as yid FROM resco_dpr x, prj_subproject y WHERE x.subprojectID=y.id GROUP BY y.id ORDER BY y.id"; 
                          $srch_spname=mysqli_query($con,$qry3);
                          while ($spname = mysqli_fetch_object($srch_spname)) { 
                            $selected = ( $spname->yid==$_GET['spname'] ? ' selected' : '' );
                            echo '<option value="'.$spname->yid.'"'.$selected.'>'.$spname->spname.'</option>';
                          }
                      ?>
                  </select>
                </div>

              <!--  Search  -->    
                <div class="col-lg-1"> 
                  <button type="submit" id="srcbtn" class="btn btn-success btn-sm" name="search" style="width:100%; font-family:system-ui; margin-top: 23px; font-weight: bold; font-size:14px;">Search <i class="fa fa-search"></i></button>
                </div>
              <!--  Refresh  -->
                <div class="col-lg-1">
                  <a href="resco_dpr_list_new.php" type="button" class="btn btn-info btn-sm" style="margin-top: 23px; width:55%; padding: 4px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                </div>
            </div>         <!-- /.col-lg-12 -->
          </form>
        </div><br>          <!-- /Filter Head Row End -->


        <div class="row">         <!---------- Panel Row Starts Here ------------>
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" >
                <form method="post"> <!--------- Panel head tabs: all\pending\review\download --------->
                  <?php 
                  if($_SESSION['ERP_SESS_ID']==$get_adminvalue) {
                    ?>

                    <span>
                      <input type="submit" name="all_dpr" class="btn btn-warning btn-md" value="All"/>
                    </span>

                    <?php 
                      $pending_count=mysqli_query($con,"SELECT COUNT(rescoID) AS pndcnt FROM resco_dpr  WHERE  status='0' ");
                      $pending_count_admin = $pending_count->fetch_object();
                    ?>

                    <button class="btn btn-primary" type="submit" name="pending_dpr" >Pending
                      <span class="badge" style="background: red;margin-left: 5px;"><?php echo $pending_count_admin->pndcnt; ?></span>
                    </button>

                    <?php 
                    $review_count=mysqli_query($con,"SELECT COUNT(DISTINCT p.rescoid) AS rvnt FROM resco_dpr_review p LEFT JOIN resco_dpr v ON p.rescoid=v.rescoID WHERE  p.userID='user' AND p.read_status='0' ");
                    $review_count_admin = $review_count->fetch_object();
                    if ($review_count_admin->rvnt>0) 
                    {
                      ?>
                      <button class="btn btn-primary" type="submit" name="review_dpr_admin" >Review
                        <span class="badge" style="background: red;margin-left: 5px;"><?php echo $review_count_admin->rvnt; ?></span>
                      </button>
                    <?php }
                  } 

                  if($_SESSION['ERP_SESS_ID']==$user) {
                    ?>
                    <span><a href="resco_dpr.php" class="btn btn-success btn-md" style="font-weight: bold;">ADD RESCO DPR</a></span>

                    <?php
                    $review=mysqli_query($con,"SELECT COUNT(DISTINCT p.rescoid) AS rvnt,v.* FROM resco_dpr_review p LEFT JOIN resco_dpr v ON p.rescoid=v.rescoID WHERE v.adminId='".$_SESSION['ERP_SESS_ID']."' AND p.userID='admin' AND p.read_status='0' ");
                      $result_review_count = $review->fetch_object();
                    if ($result_review_count->rvnt>0 && $result_review_count->by_Approve_ID=='') {
                      ?>
                        <button class="btn btn-primary" type="submit" name="review_dpr" >Review<span class="badge" style="background: red;margin-left: 5px;"><?php echo $result_review_count->rvnt; ?></span></button>
                    <?php }
                  }?>
                </form>
              </div>        <!--------------------- /.panel-heading ------------------------------------------------------------------------------------------------------------------>

            <div class="panel-body">
              <div class="table-responsive">
                <table class="table table-dark table-striped" id="datatable">
                  <thead> 
                    <tr style="text-align: center;"> 
                      <th>SlNO</th>
                      <th style="text-align: center;">DPR by</th>
                      <th>DPR Date</th>
                      <th style="text-align: center;">Project</th>
                      <th style="text-align: center;">Sub Project</th>
                      <th>Work Type</th>
                      <th>No. of Unit</th>
                      <th style="text-align: center;">Notes</th>
                      <th>Status</th>
                      <th>DPR Submitted On</th>
                      <th>Operation</th>
                    </tr> 
                  </thead> 
                  <tbody>
                    <?php
                      //_______________________________________[  Column Filter Conditions  ]_________________________________________________________
                      if(isset($_GET['search'])){
                        $dpr = $_GET['dpr'];
                        $pname = $_GET['pname'];
                        $spname = $_GET['spname'];
                        $date1 = $_GET['date1'];    
                        $date2 = $_GET['date2'];
                        
                        if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != ""){
                          $date1=$_GET['date1'];
                          $date2=$_GET['date2'];
                          $dateS = "a.rdate BETWEEN '$date1' AND '$date2'"; 
                        }
                        else{$dateS = '1=1';}

                        if(isset($_GET['dpr']) && 
                          $_GET['dpr'] !=""){
                          $dpr=$_GET['dpr'];
                          $dprS = "a.adminId = '$dpr'"; 
                        }
                        else{$dprS = '1=1';}

                        if(isset($_GET['pname']) && $_GET['pname'] !=""){
                          $pname=$_GET['pname'];
                          $pnameS = "a.projectID = '$pname'"; 
                        }
                        else{$pnameS = '1=1';}

                        if(isset($_GET['spname']) && $_GET['spname'] !=""){
                          $spname=$_GET['spname'];
                          $spnameS = "a.subprojectID = '$spname'"; 
                        }
                        else{$spnameS = '1=1';}

                        // $ss=;
                        // echo $ss;

                        $result = mysqli_query($con,"SELECT a.*,g.fullname,h.pname,i.spname FROM `resco_dpr` a, `mstr_emp` g,`prj_project` h,`prj_subproject` i WHERE $dprS AND $pnameS AND $spnameS AND $dateS AND a.`adminId`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id` ORDER BY a.`rescoID` DESC");

                      }else{
                        $result = mysqli_query($con,"SELECT a.*,g.fullname,h.pname,i.spname FROM `resco_dpr` a, `mstr_emp` g,`prj_project` h,`prj_subproject` i WHERE a.`adminId`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id` ORDER BY a.`rescoID` DESC");
                      }?>

                      <!-- <<<<<<<<<<> File-Export <>>>>>>>>>> -->

                      <?php 
                      if($_SESSION['ERP_SESS_ID']==$get_adminvalue) {
                        if(isset($_GET['dpr'])!='' && isset($_GET['from_date'])!='' && isset($_GET['to_date'])!='' && isset($_GET['pname'])!='' && isset($_GET['spname'])!='') {
                          $dpr = $_GET['dpr'];
                          $pname = $_GET['pname'];
                          $spname = $_GET['spname'];
                          $date1 = date("Y-m-d", strtotime($_GET['date1']));    
                          $date2 = date("Y-m-d", strtotime($_GET['date2']));
                        } else {
                          $dpr = '';
                          $pname = '';
                          $spname = '';
                          $date1 = '';
                          $date2 = '';
                        } ?>
                        
                        <!-- <a href="resco_dpr_excel.php?fd=?=$formdate?>&td=?=$todate?>"> -->
                        <a href="resco_dpr_excel_new.php?fd=<?=$date1?>&td=<?=$date2?>&dpr=<?=$dpr?>&pn=<?=$pname?>&spn=<?=$spname?>"><button class="btn btn-success btn-m float-right" style="background-color:green;">
                          <i class="fa fa-download" aria-hidden="true">_</i>Save as Excel_<i class="fa fa-file-excel-o"></i></button>
                        </a>
                      <?php }
                        
                        
                      
                    //<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<< Pagination Start >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>

                      $query = mysqli_query($con, "SELECT COUNT(*) as `num`, a.*,g.fullname,h.pname,i.spname FROM `resco_dpr` a, `mstr_emp` g ,`prj_project` h,`prj_subproject` i WHERE a.`adminId`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id` ORDER BY a.`rescoID` DESC");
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
                      //$dprsearch = mysqli_real_escape_string($con,$_GET['dprsearch']); // Prevent SQL-Injection
                      $result = mysqli_query($con,"SELECT a.*,g.fullname,h.pname,i.spname FROM `resco_dpr` a, `mstr_emp` g,`prj_project` h,`prj_subproject` i WHERE $dprS AND $pnameS AND $spnameS AND $dateS AND a.`adminId`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id` ORDER BY a.`rescoID` DESC limit $start,$limit ");

                    } else { // For Normal

                      if ($_SESSION['ERP_SESS_ID']==$get_adminvalue) {
                        if (isset($_REQUEST['searchdpr'])) {
                          $result = mysqli_query($con, "SELECT * FROM `resco_dpr` WHERE DATE(rdate) BETWEEN '".$_REQUEST['from_date']."' AND '".$_REQUEST['to_date']."' GROUP BY rescoID limit $start,$limit ");
                        }elseif (isset($_POST['all_dpr'])) {
                          $result = mysqli_query($con, "SELECT * FROM `resco_dpr`  GROUP BY rescoID ORDER BY created_date DESC limit $start,$limit");
                        }elseif (isset($_POST['pending_dpr'])) {
                          $result = mysqli_query($con, "SELECT * FROM `resco_dpr`  WHERE status='0' GROUP BY rescoID ORDER BY created_date DESC limit $start,$limit");
                        }elseif (isset($_POST['review_dpr_admin'])) {
                          $result=mysqli_query($con,"SELECT DISTINCT p.*,v.rescoid FROM resco_dpr p LEFT JOIN resco_dpr_review v ON p.rescoID=v.rescoid WHERE  v.read_status='0' AND v.userID='user' limit $start,$limit");
                        }else{
                          $result = mysqli_query($con, "SELECT * FROM `resco_dpr`  GROUP BY rescoID ORDER BY created_date DESC limit $start,$limit");
                        }
                      }

                      if ($_SESSION['ERP_SESS_ID']==$user) {
                        if (isset($_REQUEST['searchdpr'])) {
                          $result = mysqli_query($con, "SELECT * FROM `resco_dpr`  WHERE `adminId`=".$_SESSION['ERP_SESS_ID']." AND DATE(rdate) BETWEEN '".$_REQUEST['from_date']."' AND '".$_REQUEST['to_date']."' GROUP BY rescoID limit $start,$limit ");
                        }elseif (isset($_POST['review_dpr'])) {
                          $result=mysqli_query($con,"SELECT DISTINCT p.*,v.rescoid FROM resco_dpr p LEFT JOIN resco_dpr_review v ON p.rescoID=v.rescoid WHERE p.adminId='".$_SESSION['ERP_SESS_ID']."' AND v.read_status='0' AND v.userID='admin' limit $start,$limit");
                        } else {
                          $result = mysqli_query($con, "SELECT * FROM `resco_dpr`  WHERE `adminId`=".$_SESSION['ERP_SESS_ID']."  ORDER BY created_date DESC limit $start,$limit");
                          // echo "SELECT * FROM `resco_dpr`  WHERE `adminId`=".$_SESSION['ERP_SESS_ID']."  ORDER BY created_date DESC";
                        }
                      }
                    }

                    $total_results = mysqli_num_rows($result);

                    if($total_results == 0) { // Set For Record Not Found
                      $Error_message="NO RECORDS FOUND";
                    }

                    $i=$start+1;
                    while($fetch=mysqli_fetch_object($result))
                    {
                      $rdate = date("Y-m-d", strtotime($fetch->rdate)); 
                      $result2 = mysqli_query($con,"SELECT x.* FROM `api_user_punchin` x WHERE  x.`date`='".$fetch->rdate."' AND   x.`user_id`='".$fetch->adminId."'");
                      $fetch2= mysqli_fetch_object($result2);
                      $result3 = mysqli_query($con,"SELECT x.* FROM `api_user_phone_details` x WHERE  x.`date`='".$fetch->rdate."' AND  x.`user_id`='".$fetch->adminId."'");
                      $fetch3= mysqli_fetch_object($result3);
                      ?>

                      <tr style="text-align: center;">
                        <td><?php echo $i;?></td>
                        <td style="white-space: nowrap;">
                          <?php
                            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch->adminId."' ");
                            $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                            echo $fetch_dpr_by->fullname;
                          ?>
                        </td>
                        <td style="white-space: nowrap;">
                          <?php echo $rdate = date("Y-m-d", strtotime($fetch->rdate));?>
                        </td>
                        <td>
                          <?php 
                            $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$fetch->projectID'");
                            $fetch_prj = mysqli_fetch_object($project);
                            echo $fetch_prj->pname;
                          ?>
                        </td>
                        <td>
                          <?php
                            $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$fetch->SubprojectID'");
                            $fetch_subprj = mysqli_fetch_object($sub_project);
                            echo $fetch_subprj->spname;
                          ?>
                        </td>
                        <td>
                          <?php
                            $worktype='';
                            if ($fetch->worktype==1) {
                              echo $worktype="Field";
                            }
                            if ($fetch->worktype==2) {
                              echo $worktype="Office";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            $countunits = mysqli_query($con,"SELECT COUNT(rescoID) as cnt FROM resco_detail_dpr WHERE rescoID='".$fetch->rescoID."' ");
                            $fetch_countunit= mysqli_fetch_object($countunits);
                            echo $fetch_countunit->cnt;
                          ?>
                        </td>
                        <td>
                          <?php echo $fetch->notes;?>
                        </td>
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
                          <?php
                            echo $date = date("Y-m-d", strtotime($fetch->created_date));
                          ?>
                        </td>
                        <td>
                          <a href="javascript:void(0);" data-toggle="modal" data-target="#DPRmodal<?php echo $fetch->rescoID;?>" data-id="<?php echo $fetch->rescoID;?>"  style="text-decoration:none;" class="btn btn-success btn-xs" ><b>View</b></a>
                        </td>
                      </tr>

                      <!-- view modal -->

                      <div class="modal fade" id="DPRmodal<?php echo $fetch->rescoID;?>" role="dialog">
                        <div class="modal-dialog modal-lg" role="document">
                          <div class="modal-content">        <!-- Modal content-->
                            <div class="modal-header" >
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                              <h4 class="modal-title"><?php echo $fetch_dpr_by->fullname." (".$rdate.")";?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tracking Report Available:
                                <button style="background-color:white; border:none;">
                                  <?php
                                    $status2='';
                                    if ($fetch2->status==0) {
                                      echo  $status2="<h3><span class='btn btn-danger'>NO</span></h3>";
                                    }else{
                                      echo  $status2="<h3><span class='btn btn-success'>YES</span></h3>";
                                    }
                                  ?>
                                </button>
                                <button type="button" id="track"  class="w3-button w3-circle w3-teal" onclick="myPopup ('<?php echo SITE_URL; ?>/basic/tracker/map.php?user_id=<?php echo $fetch->adminId;?>&date=<?php echo $rdate;?>&name=<?php echo $fetch_dpr_by->fullname;?>', 'web',1050, 500)" style="background-color:#2e4354 ; border-radius: 4px; border:none; margin-top:14px;width:30px;color:white; " data-toggle="modal" data-target="#DPRmodal" ><i class="fa fa-location-arrow fa-6"></i></button>
                              </h4>
                            </div>
                            <div class="modal-body">
                              <div class="row project_detail">
                                <div class="col-md-4"><b>Project: </b> <?php echo $fetch_prj->pname;?></div>
                                <div class="col-md-4"><b>Sub Project: </b> <?php echo $fetch_subprj->spname;?></div>
                                <div class="col-md-4"><b>Work Type: </b> <?php echo $worktype;?></div>
                                <div class="col-md-4" style="display: flex;"><b>Status: </b> <?php echo $status;?></div>
                                <div class="col-md-4"><b>Notes: </b> <?php echo $fetch->notes;?></div>
                                <div class="col-md-4"><b>DPR Submitted Date: </b> <?php echo $date;?></div> 
                              </div>
                              <div class="row heading_detail_unit">
                                <div class="col-md-4"><h4>Unit</h4></div>
                                <div class="col-md-4"><h4>Photo Before Work</h4></div>
                                <div class="col-md-4"><h4>Photo After Work</h4></div>
                              </div>
                              <div class="row detail_unit">
                                <?php
                                $unit_data = mysqli_query($con,"SELECT * FROM `resco_detail_dpr` WHERE  rescoID ='".$fetch->rescoID."' ");
                                while ($fetch_unit_data = mysqli_fetch_object($unit_data)) 
                                {
                                  ?>
                                  <div class="col-md-4">
                                    <?php 
                                      $result_unit_name = mysqli_query($con, "SELECT * FROM `resco_prjdetails` WHERE `id` = '$fetch_unit_data->unit' ");
                                      $sub_unit_name = mysqli_fetch_object($result_unit_name);
                                      echo $sub_unit_name->unit;
                                    ?>
                                  </div>
                                  <div class="col-md-4">
                                    <?php 
                                    $pbw=explode(',', $fetch_unit_data->pbw);
                                    foreach ($pbw as $key => $pbw_value) {
                                      if ($pbw_value!=='') {
                                        ?>
                                        <a href="other/resco_dpr/<?php echo $pbw_value;?>" target="_blank">
                                          <img src="other/resco_dpr/<?php echo $pbw_value;?>" id="<?php echo $pbw_value;?>" style="width: 60px; height:60px;">
                                        </a>
                                        <?php
                                      }else {
                                        echo "No Image";
                                      }
                                    }?>
                                  </div>
                                  <div class="col-md-4">
                                    <?php
                                      $paw=explode(',', $fetch_unit_data->paw);
                                      foreach ($paw as $key => $paw_value) {
                                        if ($paw_value!=='') {
                                          ?>
                                          <a href="other/resco_dpr/<?php echo $paw_value;?>" target="_blank">
                                            <img src="other/resco_dpr/<?php echo $paw_value;?>" style="width: 60px; height:60px;">
                                          </a>
                                        <?php }else{
                                          echo "No Image";
                                        }
                                      }
                                    ?>
                                  </div>
                                <?php } ?>
                              </div>
                              <?php
                              if (($_SESSION['ERP_SESS_ID']==$get_adminvalue) && ($_SESSION['ERP_SESS_ID'] != '1')&& ($_SESSION['ERP_SESS_ID'] != '74') ) //for admin
                              {
                                if ($fetch->status==0 || $fetch->status==2) 
                                {
                                  ?>
                                  <div class="row">
                                    <div class="col-md-12">
                                      <ul class="nav nav-tabs">
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#approve<?php echo $fetch->rescoID;?>">Approve</a></li>
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#recheck<?php echo $fetch->rescoID;?>">Review</a></li>
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#cancel<?php echo $fetch->rescoID;?>">Cancel</a></li>
                                      </ul>
                                      <div class="tab-content col-md-12">
                                        <form method="post">
                                          <input type="hidden" name="rescoid" value="<?php echo $fetch->rescoID;?>">
                                          <div id="approve<?php echo $fetch->rescoID;?>" class="tab-pane fade"><br>
                                            <label for="project">Reason of Approval<span>*</span></label>
                                          <textarea class="form-control" name="reason_approve"></textarea>
                                            <input type="submit" value="Approved" name="approve_btn" class="btn btn-success btn-md"/>
                                            </div>
                                          <div id="recheck<?php echo $fetch->rescoID;?>" class="tab-pane fade"><br>
                                            <label for="Reason of Recheck">Reason of Review<span>*</span></label>
                                            <textarea class="form-control" name="comment_review"></textarea>
                                            <input type="submit" value="Review" name="review_btn" class="btn btn-success btn-md"/>
                                          </div>
                                          <div id="cancel<?php echo $fetch->rescoID;?>" class="tab-pane fade"><br>
                                            <label for="project">Reason of Cancellation<span>*</span></label>
                                            <textarea class="form-control" name="reason_cancel"></textarea>
                                            <input type="submit" value="Cancelled" name="cancel_btn" class="btn btn-success btn-md"/>
                                          </div>
                                        </form>
                                      </div>
                                    </div>
                                  </div>
                                <?php } 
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
                              <?php }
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

                              <?php }
                              $getreview = mysqli_query($con, "SELECT * FROM `resco_dpr_review`  WHERE rescoid='".$fetch->rescoID."' ORDER BY rescoid ASC");
                              if ($getreview->num_rows>0)  {
                                echo "<h3><u>Reviews</u></h3>";
                                while ($fetchreview=mysqli_fetch_object($getreview)) 
                                {
                                  $admin_user_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchreview->Reviewby."' ");
                                  $fetch_au_name = mysqli_fetch_object($admin_user_name);
                                  echo "<div class='row'><div class='col-md-3'><b>".$fetch_au_name->fullname.":</b></div> <div class='col-md-3'>".$fetchreview->Reviewmsg."</div> <div class='col-md-3'>".date("Y-m-d", strtotime($fetchreview->created_date))."</div></div> <br>";
                                }
                                if ($_SESSION['ERP_SESS_ID']==$user) {
                                  if($fetch->status==2)  {
                                    ?>
                                    <form method="post">
                                      <input type="hidden" name="rescoid_user" value="<?php echo $fetch->rescoID; ?>">
                                      <textarea class="form-control" placeholder="Enter Review" name="user-review"></textarea>
                                      <input type="submit" name="review_user_submit" class="btn btn-success btn-md" value="Review Submit">
                                    </form>
                                  <?php }
                                }
                              }?>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              </div>
                            </div>          <!-- // modal-body -->
                          </div>           <!-- // modal-content -->
                        </div>            <!-- // modal-dialog -->
                      </div>             <!-- // modal fade -->

                    <?php $i++; } ?>
                    <?php // Error Message For Record Not Found.
                      if(isset($Error_message)){
                        echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
                      }
                    ?>
                  </tbody>
                </table>
                <?php   //Displaying Pagination.
                if(!isset($_GET['search']))  {
                  echo $pagination;
                }?>
              </div>      <!-- //.table-responsive -->
            </div>       <!-- //.panel-body -->
          </div>        <!-- //.panel -->
        </div>         <!-- //.Body Ends Here -->
      </div>          <!-- //.row -->
    </div>           <!-- //.#page-wrapper -->
    <?php require_once('../../footer.php'); ?>
  </div>           <!-- //.wrapper -->
  <!-- Metis Menu Plugin JavaScript -->        <script src="../../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->            <script src="../../js/startmin.js"></script>
</body>
</html>
