<?php require_once('../auth.php'); ?>

<?php require_once('../config.php');
/*
::Page Nomenclature::

            # Module Name: HR
            # Page Name: view_attendance_processing.php
            # About Page: This page is used to fetch employee' attendance details which are waiting for approval.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2022-02-18 

            # Modification By: Sradha Suman Behera
            # Modification Date: 2022-09-20

            # Linked Page(s): mngattendanceprocessing.php
            # Database Tables: mstr_emp,hr_employee_service_register,hr_attendance_monthly_details,hr_attendance_appr_details
*/
 ?>
<?php 
if(isset($_POST['rechecksubmit']))
{
    date_default_timezone_set('Asia/Kolkata');
    foreach($_REQUEST['r_id'] as $value){
     $r_id = $_REQUEST['r_id'][$value];
     $hamd_req_id = $_POST['hamd_req_id'];
    
     $l_id = $_POST['l_id'];
     $l_type = $_POST['l_type'];
     $year = $_POST['year'];
     $month = $_POST['month'];
     $c_msg = $_POST['c_msg'];
     $created_by = $_SESSION['ERP_SESS_ID'];
     $la = $_REQUEST['la'][$value];
     $ao = $_REQUEST['ao'][$value];
     $pd = $_REQUEST['pd'][$value];
  
     $created_on = date('Y-m-d h:i:s');
 //$hamd_req_id = $l_id.'-'.$l_type.'-'.$year.'-'.$month;
     
     $sql_update = mysqli_query($con,"UPDATE hr_attendance_monthly_details SET `la` ='$la', `ao` ='$ao', `pd`='$pd' WHERE id='$r_id'");

   
    }//ending of foreach loop.
     $selectrno = mysqli_query($con,"SELECT MAX(round_no) as rno FROM hr_attendance_appr_details WHERE hamd_req_id='$hamd_req_id'");
     $selectrnors = mysqli_fetch_object($selectrno);
     $round_no = $selectrnors->rno+1;
     $insertnewrw = "INSERT INTO `hr_attendance_appr_details`(`l_id`, `l_type`, `fyear`, `fmonth`, `hamd_req_id`, `round_no`, `hr_actn`, `f_actn`, `m_actn`, `c_msg`, `cmsg_by`, `cmsg_on`, `hr_msg`, `hrmsg_by`, `hrmsg_on`, `f_msg`, `fmsg_by`, `fmsg_on`, `m_msg`, `mmsg_by`, `mmsg_on`, `created_on`, `status`) VALUES ('$l_id','$l_type','$year','$month','$hamd_req_id ','$round_no','0','0','0','$c_msg','$created_by','$created_on','','','','','','','','','','$created_on',1)";
         
         $insertnewrw = mysqli_query($con, $insertnewrw);
    //echo mysqli_error($con);
    if($insertnewrw){
        echo "<script>window.location.href='mngattendanceprocessing.php';</script>";
    }
         
}//ending of if clause.
?>
<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

      

        <title>Details of Attendance Processing: Suryam Group</title>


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
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>
        <script>
$(document).ready(function() { 
   
  startclock ();
  
});
</script>
    
        <!------------------------------------------Script for Show and Hide side menu bar -->
        <script>
            function myFunction() {
              var x = document.getElementById("myDIV");
              var y = document.getElementById("page-wrapper");
            if (x.style.display === "none") {
                x.style.display = "block";
                y.style.marginLeft = "";
               } 
            else {
                x.style.display = "none";
                y.style.marginLeft = "0";
               }
            }
         </script>
         <style>
     @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
  .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
  .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
  .content-quality{float:left;width:193px;}
  .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
  .content-quality p span{display:block;}
  .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
  .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
  .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
  .tabtop .active a:hover{color:#fff !important;}
  .tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}
  .margin-tops{margin-top:30px;}
  .tabtop li a:last-child{padding:10px 22px;}
  .thbada{padding:10px 28px !important;}
  section p{font-family:'Lato', sans-serif;}
  .margin-tops4{margin-top:20px;}
  .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
  .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
  .services a:hover{color:#000;}
  .services h1{margin-top:0px !important;}
  .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
        
        
         
      
       .table-responsive {
      overflow: scroll;
      height: 40em;
    }
.table-responsive th {
      position: sticky;
      top: 0;
      white-space: nowrap;
    }
    thead tr th {
       background-color:#a2fc8b;
       padding: 10px 40px;
       z-index: 10;
     }
      thead tr:first-child th {
       background-color:#ed7b88;       
     }
     .table-responsive td {      
       white-space: nowrap;
    }
.table-responsive .stickones th{  
   position: sticky;
   top: 0px;
   z-index: 10;
}
 .notfound{
            display: none;
          }

</style>
    
   
</head>

<body>

	<div id="wrapper">

   	      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               <?php require_once('../header.php'); // include Header Portion ?>
               <div id="myDIV">
			   <?php require_once('../menu.php'); // include Menu Portion ?>
               </div>
          </nav>
<?php
//-----------------------------------------fetching month year and location details from privious Page.
                                     $year = $_GET['year'];
                                     //echo $empid;
                                     $month = $_GET['month'];
                                     $locationid = $_GET['loc_id'];
                                     $loc_type = $_GET['loc_type'];
                                     $tab = $_GET['tab_id'];
                                    if(isset($_GET['pgid']))
                                    {
                                        $pid= $_GET['pgid'];
                                    }
                                    else
                                    {
                                        $pid= ' ';
                                    }
 
?>
        <div id="page-wrapper">

        	<div class="row">
                 <div class="col-lg-12">
                      <h4 class="page-header">Attendance Report For The month </h4>
                 </div>
                   <div class="row">
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                         <span style="float:right;margin-bottom:20px;">
                            <button onClick='javascript:location.href="mngattendanceprocessing.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
                         </span>
                         <span style="float:left;">
                            <button onclick="myFunction()"><i class="fa fa fa-arrows-h" aria-hidden="true"></i></button>
                         </span>
                      </div>
                   </div>
                   <div class="row">
                     <?php if($tab == 'all')
                           { ?>
                          <div class="col-lg-12">
                              <div class="panel panel-default">
                                  <div class="panel-heading" style="height:100%;background-color:#BDC3C7;">

                                     <div class="row">
                                 <!-- Here are the abbriviation used in attendance details table--->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                  
                                     <?php /*if(isset($_GET['loc_id'])){ 
                                            $location_id = $_GET['loc_id'];
                                            $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location WHERE id='$location_id'");
                                            $ftchlocrs = mysqli_fetch_object($ftchloc);}*/ ?>
                                     <!-- <div class="col-lg-2 col-md-2 col-sm-2">
                                          <p><span><b>Location:</b></span>&nbsp;&nbsp;<b><span id="location"><?php //echo $ftchlocrs->lname; ?></span></b></p>
                                       </div>-->
                                       <!--<div class="col-lg-2 col-md-2 col-sm-2">
                                          <p><span><b>Location Type:</b></span>&nbsp;&nbsp;<b><span id="location_type"><?php //if(isset($_GET['loc_type'])){ echo $_GET['loc_type'];} ?></span></b></p>
                                       </div>-->
                                   
                                        <p><span style="background-color:white;"><b>OD:-</b></span>&nbsp;<b><span id="department">Out Station Duty.</span></b>&nbsp;&nbsp;
                                            <span style="background-color:white;"><b>FL:-</b></span>&nbsp;<b><span id="department">Full Leave.</span></b>&nbsp;&nbsp;
                                             <span style="background-color:white;"><b>HL:-</b></span>&nbsp;<b><span id="department">Half Leave.</span></b>&nbsp;&nbsp;
                                             <span style="background-color:white;"><b>AP:-</b></span>&nbsp;<b><span id="department">Actual Present.</span></b>&nbsp;&nbsp;
                                             <span style="background-color:white;"><b>AB:-</b></span>&nbsp;<b><span id="department">Actual Absent.</span></b>&nbsp;&nbsp;
                                             </p>
                                   
                                </div>
                                <!--Second Row--->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                       
                                    <!--<div class="col-lg-2 col-md-2 col-sm-2">
                                          <p><span><b>Month:</b></span>&nbsp;&nbsp;<b><span id="position"><?php //if(isset($_GET['month'])){ echo $_GET['month'];} ?></span></b></p>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-2">
                                          <p><span><b>Year:</b></span>&nbsp;&nbsp;<b><span id="department"><?php //if(isset($_GET['year'])){ echo $_GET['year'];} ?></span></b></p>
                                       </div>-->
                                    
                                        
                                       <p>
                                           <span style="background-color:white;"><b>AO:-</b></span>&nbsp;<b><span id="department">Additional Off.</span></b>&nbsp;&nbsp;
                                        <span style="background-color:white;"><b>LA:-</b></span>&nbsp;<b><span id="department">Leave Adjustment.</span></b></p>
                                    
                                    
                                </div>
                                  <form method="post" class="form-inline" action="download_attendance_details2.php" style="float:right;padding-bottom:10px;margin-right:5px;"> 
                                         
							      <input type="hidden" name="year" value="<?php echo $year; ?>">
                                  <input type="hidden" name="month" value="<?php echo $month; ?>">
                                  <input type="hidden" name="locationid" value="<?php echo $locationid; ?>">
                                  <input type="hidden" name="loc_type" value="<?php echo $loc_type; ?>">
							 
						                
                               <div class='input-group date' id=''>		
                                    <input type="submit" name="attendance_raise_report" value="Download Details" class="btn btn-warning btn-xs"> 
                                </div>
                                 </form> 
                            </div>
                                  </div><!-- panel heading -->

		                          <div class="panel-body">
								      <div class="table-responsive" id="xyz">
                                        <form  method="post">
                                          <table class="table table-striped table-bordered table-hover" style="margin-left:5px;margin-right:5px;margin-top:10px;">
                                           <thead>
                                             <tr>
                                                <th scope="col" colspan="5">EMPLOYEE DETAILS</th>
                                                <th scope="col" colspan="4">LATE</th>
                                                <th scope="col" colspan="4">EARLY</th>
                                                <th scope="col" colspan="4">REPORT</th>
                                                <th scope="col" colspan="9">ADJUSTMNET</th>
                                                <th scope="col" colspan="2">FINAL RPT</th>
                                             </tr>
                                             <tr>
                                                 <th scope="col">SL. NO.</th>
                                                 <th scope="col">EMP CODE</th>
                                                 <th scope="col">EMP NAME</th>
                                                 <th scope="col">LOCATION</th>
                                                 <th scope="col">DEPARTMENT</th>
                                                 <th scope="col">1ST</th>
                                                 <th scope="col">2ND</th>
                                                 <th scope="col">3RD</th>
                                                 <th scope="col">4TH</th>
                                                 <th scope="col">1ST</th>
                                                 <th scope="col">2ND</th>
                                                 <th scope="col">3RD</th>
                                                 <th scope="col">4TH</th>
                                                 <th scope="col">PRESENT</th>
                                                 <th scope="col">ABSENT</th>
                                                 <th scope="col">OFF DAYS</th>
                                                 <th scope="col">OD</th>
                                                 <th scope="col">TOTAL</th>
                                                 
                                                 <th scope="col">FL</th>
                                                 <th scope="col">HL</th>
                                                 <th scope="col">AP</th>
                                                 <th scope="col">AB</th>
                                                 <th scope="col">LV BALANCE(OB)</th>
                                                 <th scope="col">LA</th>
                                                 <th scope="col">AO</th>
                                                 <th scope="col">LD</th>
                                                 <th scope="col">LV BALANCE(CB)</th>
                                                 <th scope="col">PRESENT DAYS</th>
                                                 
                                           </tr>
      
                                          </thead>
                                           <tbody>
                                            
      <?php 
      
      // Here we fetch attendance aparocessing details as per year, month, location id and location_type.
      $ftchttlemp = mysqli_query($con,"Select x.*,y.lname FROM `hr_attendance_monthly_details` x, `hr_location` y WHERE x.l_id=y.id AND x.pyear='$year' AND x.pmonth='$month' AND x.l_id='$locationid' AND x.l_type = '$loc_type' AND x.id IN (SELECT MAX(id) FROM hr_attendance_monthly_details GROUP BY unique_id,mstr_id)");
       
      $ftchttlemprw = mysqli_num_rows($ftchttlemp);//total no of employees
      //$ftchttlemprs = mysqli_fetch_assoc($ftchttlemp);
    $i=1;
    while($ftchttlemprs = mysqli_fetch_object($ftchttlemp))
    {
     ?><tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $ftchttlemprs->emp_id; ?></td>
                                            <td><?php echo $ftchttlemprs->emp_name; ?></td>
                                            <td><?php echo $ftchttlemprs->lname; ?></td>
                                            <td><?php 
                                                     $yrmntharray = array($year,$month);
                                                     $yrmnth= implode('-',$yrmntharray);
                                                     $lday = date("Y-m-t", strtotime($yrmnth));
                                                     $ftchdpt = mysqli_query($con,"SELECT y.dept_name FROM `hr_attendance_mstr` x, `hr_department` y WHERE x.dept=y.id AND x.`mstr_emp_id`='$ftchttlemprs->mstr_id' AND x.`pdate`='$lday'");
                                                     $ftchdptrs =  mysqli_fetch_object($ftchdpt);
                                                     $ftchdptrw = mysqli_num_rows($ftchdpt);
                                                     echo $ftchdptrs->dept_name;
                                              
                                             ?></td>
                                            <td><?php echo $ftchttlemprs->flentry; ?></td>
                                            <td><?php echo $ftchttlemprs->slentry; ?></td>
                                            <td><?php echo $ftchttlemprs->tlentry; ?></td>
                                            <td><?php echo $ftchttlemprs->frthlentry; ?></td>
                                            <td><?php echo $ftchttlemprs->feleave; ?></td>
                                            <td><?php echo $ftchttlemprs->seleave; ?></td>
                                            <td><?php echo $ftchttlemprs->teleave; ?></td>
                                            <td><?php echo $ftchttlemprs->frtheleave; ?></td>
                                            <td><?php echo $ftchttlemprs->present; ?></td>
                                            <td><?php echo $ftchttlemprs->ttlabsent; ?></td>
                                            <td><?php echo $ftchttlemprs->offday; ?></td>
                                            <td><?php echo $ftchttlemprs->od; ?></td>
                                            <td><?php echo $ftchttlemprs->totalrpt; ?></td>
                                            
                                            <td><?php echo $ftchttlemprs->fl; ?></td>
                                            <td><?php echo $ftchttlemprs->hl; ?></td>
                                            <td><?php echo $ftchttlemprs->ap; ?></td>
                                            <td><?php echo $ftchttlemprs->ab; ?></td>
                                            <td><?php echo $ftchttlemprs->lb; ?></td>
                                            <td><?php echo $ftchttlemprs->la; ?></td>
                                            <td><?php echo $ftchttlemprs->ao; ?></td>
                                            <td><?php echo $ftchttlemprs->ld; ?></td>
                                            <td><?php 
                                                     $lvcb = ($ftchttlemprs->lb - $ftchttlemprs->la);
        
        
        
                                                   echo $lvcb; ?></td>
                                            <td><?php echo $ftchttlemprs->pd; ?></td>
    
    </tr>
     <?php $i++; } ?>     
  </tbody>
                                          </table>
                                          <!--<input type="submit" name="adddetails" value="SUBMIT" class="btn btn-success mr-2" style="float:right;margin-right:10px;">
                                          <input type="reset" name="resetdetails" value="RESET" class="btn btn-warning mr-2" style="float:right;margin-right:5px;">-->
                                         </form>
				                      </div>
                                  </div><!-- panel body -->
                              </div><!-- panel default -->
                          </div><!-- col-lg-12 -->
                    <?php } else{ ?>
                          <div class="col-lg-12">
                              <div class="panel panel-default">
                                <div class="panel-heading" style="height:100%;background-color:#BDC3C7;">

                            <div class="row">
                                 <!-- Here are the abbriviation used in attendance details table--->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                  
                                     <?php /*if(isset($_GET['loc_id'])){ 
                                            $location_id = $_GET['loc_id'];
                                            $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location WHERE id='$location_id'");
                                            $ftchlocrs = mysqli_fetch_object($ftchloc);}*/ ?>
                                     <!-- <div class="col-lg-2 col-md-2 col-sm-2">
                                          <p><span><b>Location:</b></span>&nbsp;&nbsp;<b><span id="location"><?php //echo $ftchlocrs->lname; ?></span></b></p>
                                       </div>-->
                                       <!--<div class="col-lg-2 col-md-2 col-sm-2">
                                          <p><span><b>Location Type:</b></span>&nbsp;&nbsp;<b><span id="location_type"><?php //if(isset($_GET['loc_type'])){ echo $_GET['loc_type'];} ?></span></b></p>
                                       </div>-->
                                   
                                        <p><span style="background-color:white;"><b>OD:-</b></span>&nbsp;<b><span id="department">Out Station Duty.</span></b>&nbsp;&nbsp;
                                            <span style="background-color:white;"><b>FL:-</b></span>&nbsp;<b><span id="department">Full Leave.</span></b>&nbsp;&nbsp;
                                             <span style="background-color:white;"><b>HL:-</b></span>&nbsp;<b><span id="department">Half Leave.</span></b>&nbsp;&nbsp;
                                             <span style="background-color:white;"><b>AP:-</b></span>&nbsp;<b><span id="department">Actual Present.</span></b>&nbsp;&nbsp;
                                             <span style="background-color:white;"><b>AB:-</b></span>&nbsp;<b><span id="department">Actual Absent.</span></b>&nbsp;&nbsp;
                                             </p>
                                   
                                </div>
                                <!--Second Row--->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                       
                                    <!--<div class="col-lg-2 col-md-2 col-sm-2">
                                          <p><span><b>Month:</b></span>&nbsp;&nbsp;<b><span id="position"><?php //if(isset($_GET['month'])){ echo $_GET['month'];} ?></span></b></p>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-2">
                                          <p><span><b>Year:</b></span>&nbsp;&nbsp;<b><span id="department"><?php //if(isset($_GET['year'])){ echo $_GET['year'];} ?></span></b></p>
                                       </div>-->
                                    
                                        
                                       <p>
                                           <span style="background-color:white;"><b>AO:-</b></span>&nbsp;<b><span id="department">Additional Off.</span></b>&nbsp;&nbsp;
                                        <span style="background-color:white;"><b>LA:-</b></span>&nbsp;<b><span id="department">Leave Adjustment.</span></b></p>
                                    
                                    
                                </div>
                            </div>
                                <!--<span><button onClick='javascript:location.href="applyleave.php"' class="btn btn-success 
				       </div><!-- panel heading -->
                                <div class="panel-body">
								 <div class="table-responsive" id="xyz">
                        <form action="" method="post">
                                    <table class="table table-striped table-bordered table-hover" style="margin-left:5px;margin-right:5px;margin-top:10px;">
                                        <thead>
                                             <tr>
                                                <th scope="col" colspan="5">EMPLOYEE DETAILS</th>
                                                <th scope="col" colspan="4">LATE</th>
                                                <th scope="col" colspan="4">EARLY</th>
                                                <th scope="col" colspan="4">REPORT</th>
                                                <th scope="col" colspan="9">ADJUSTMNET</th>
                                                <th scope="col" colspan="2">FINAL RPT</th>
                                             </tr>
                                             <tr>
                                                 <th scope="col">SL. NO.</th>
                                                 <th scope="col">EMP CODE</th>
                                                 <th scope="col">EMP NAME</th>
                                                 <th scope="col">LOCATION</th>
                                                 <th scope="col">DEPARTMENT</th>
                                                 <th scope="col">1ST</th>
                                                 <th scope="col">2ND</th>
                                                 <th scope="col">3RD</th>
                                                 <th scope="col">4TH</th>
                                                 <th scope="col">1ST</th>
                                                 <th scope="col">2ND</th>
                                                 <th scope="col">3RD</th>
                                                 <th scope="col">4TH</th>
                                                 <th scope="col">PRESENT</th>
                                                 <th scope="col">ABSENT</th>
                                                 <th scope="col">OFF DAYS</th>
                                                 <th scope="col">OD</th>
                                                 <th scope="col">TOTAL</th>
                                                 <th scope="col">FL</th>
                                                 <th scope="col">HL</th>
                                                 <th scope="col">AP</th>
                                                 <th scope="col">AB</th>
                                                 <th scope="col">LV BALANCE(OB)</th>
                                                 <th scope="col">LA</th>
                                                 <th scope="col">AO</th>
                                                  <th scope="col">LD</th>
                                                  <th scope="col">LV BALANCE(CB)</th>
                                                 <th scope="col">PRESENT DAYS</th>
                                                 
      
                                           </tr>
                                        </thead>
                                        <tbody>
                                            
     
      <?php 
      
      // Here we fetch attendance aparocessing details as per year, month, location id and location_type.
      $ftchttlemp = mysqli_query($con,"Select x.*,y.lname FROM `hr_attendance_monthly_details` x, `hr_location` y WHERE x.`l_id`=y.`id` AND x.`pyear`='$year' AND x.`pmonth`='$month' AND x.`l_id`='$locationid' AND x.`l_type` = '$loc_type' AND x.`id` IN (SELECT MAX(id) FROM hr_attendance_monthly_details GROUP BY unique_id,mstr_id)");
      //echo "Select x.*,y.lname FROM `hr_attendance_monthly_details` x, `hr_location` y WHERE x.`loc_id`=y.`id` AND x.`pyear`='$year' AND x.`pmonth`='$month' AND x.`l_id`='$locationid' AND x.`l_type` = '$loc_type' AND x.`id` IN (SELECT MAX(id) FROM hr_attendance_monthly_details GROUP BY unique_id,mstr_id)";
      $ftchttlemprw = mysqli_num_rows($ftchttlemp);//total no of employees
      //$ftchttlemprs = mysqli_fetch_assoc($ftchttlemp);
    $j=1;
    while($ftchttlemprs = mysqli_fetch_object($ftchttlemp))
    {
     ?><tr>
                                            <td><?php echo $j; ?></td>
                                            <!---------------Employee Details---------------------->
                                            <td><?php echo $ftchttlemprs->emp_id; ?>
                                                 <input type="hidden" name="r_id[<?php echo $ftchttlemprs->id; ?>]" id="r_id" value="<?php echo $ftchttlemprs->id; ?>">
                                                 <input type="hidden" name="l_id" id="l_id" value="<?php echo $ftchttlemprs->l_id; ?>">
                                                 <input type="hidden" name="l_type" id="l_type" value="<?php echo $ftchttlemprs->l_type; ?>">
                                                 <input type="hidden" name="year" id="year" value="<?php echo $ftchttlemprs->pyear; ?>">
                                                 <input type="hidden" name="month" id="month" value="<?php echo $ftchttlemprs->pmonth; ?>">
                                                 <input type="hidden" name="hamd_req_id" id="hamd_req_id" value="<?php echo $ftchttlemprs->unique_id; ?>"></td>
                                            <td><?php echo $ftchttlemprs->emp_name; ?></td>
                                            <td><?php echo $ftchttlemprs->lname; ?></td>
                                            <td><?php 
                                                     $yrmntharray = array($year,$month);
                                                     $yrmnth= implode('-',$yrmntharray);
                                                     $lday = date("Y-m-t", strtotime($yrmnth));
                                                     $ftchdpt = mysqli_query($con,"SELECT y.dept_name FROM `hr_attendance_mstr` x, `hr_department` y WHERE x.dept=y.id AND x.`mstr_emp_id`='$ftchttlemprs->mstr_id' AND x.`pdate`='$lday'");
                                                     $ftchdptrs =  mysqli_fetch_object($ftchdpt);
                                                     $ftchdptrw = mysqli_num_rows($ftchdpt);
                                                     echo $ftchdptrs->dept_name;
                                              
                                             ?></td>
                                            <!---------------Late Entry Details---------------------->
                                            <td><?php echo $ftchttlemprs->flentry; ?></td>
                                            <td><?php echo $ftchttlemprs->slentry; ?></td>
                                            <td><?php echo $ftchttlemprs->tlentry; ?></td>
                                            <td><?php echo $ftchttlemprs->frthlentry; ?></td>
                                            <!---------------Early Go Details---------------------->
                                            <td><?php echo $ftchttlemprs->feleave; ?></td>
                                            <td><?php echo $ftchttlemprs->seleave; ?></td>
                                            <td><?php echo $ftchttlemprs->teleave; ?></td>
                                            <td><?php echo $ftchttlemprs->frtheleave; ?></td>
                                            <!---------------Present Days---------------------->
                                            <td><?php echo $ftchttlemprs->present; ?></td>
                                            <!---------------Total Absent---------------------->
                                            <td><?php echo $ftchttlemprs->ttlabsent; ?></td>
                                            <!---------------Totral Off Days---------------------->
                                            <td><?php echo $ftchttlemprs->offday; ?></td>
                                            <!---------------OD Details---------------------->
                                            <td><?php echo $ftchttlemprs->od; ?></td>
                                            <!---------------Total Report---------------------->
                                            <td><?php echo $ftchttlemprs->totalrpt; ?></td>
                                            
                                            
                                            <!---------------Full Leave Details---------------------->
                                            <td><?php echo $ftchttlemprs->fl; ?>
                                            <input type="hidden" name="fl[<?php echo $ftchttlemprs->id;?>]" id="fl" value="<?php echo $ftchttlemprs->fl; ?>" class="fl<?php echo $j; ?>" style="width:70px;" ></td>
                                            
                                            <!---------------Half Leave Details---------------------->
                                            <td><?php echo $ftchttlemprs->hl; ?>
                                            <input type="hidden" name="hl[<?php echo $ftchttlemprs->id;?>]" id="hl" value="<?php echo $ftchttlemprs->hl; ?>" class="hl<?php echo $j; ?>" style="width:70px;" ></td>
                                            
                                            <!---------------Actual Present Details---------------------->
                                            <td><?php echo $ftchttlemprs->ap; ?>
                                            <input type="hidden" name="ap[<?php echo $ftchttlemprs->id;?>]" id="ap" value="<?php echo $ftchttlemprs->ap; ?>" class="ap<?php echo $j; ?>" style="width:70px;" ></td>
                                            
                                            <!---------------Actual Absent Details---------------------->
                                            <td><?php echo $ftchttlemprs->ab; ?></td>
                                            
                                            
                                            <!---------------Leave Balance Details---------------------->
                                            <td><?php echo $ftchttlemprs->lb; ?>
                                            <input type="hidden" name="lb[<?php echo $ftchttlemprs->id;?>]" id="lb" value="<?php echo $ftchttlemprs->lb; ?>" class="lb<?php echo $j; ?>" style="width:70px;" ></td>
                                            
                                            
                                            <!---------------Leave Adjustment Details---------------------->
                                            <td class="las<?php echo $j; ?>"><?php echo $ftchttlemprs->la; ?>
                                                
                                            </td>
                                            <input type="hidden" name="la[<?php echo $ftchttlemprs->id;?>]" value="<?php echo $ftchttlemprs->la; ?>" class="la<?php echo $j; ?>" style="width:70px;" >
                                            <!---------------AO Details---------------------->
                                            <?php if($tab == 'pen'){?>
                                            <td style="background-color:#B3B6B7;"><?php echo $ftchttlemprs->ao; ?></td>
                                            <?php }
                                            else{?>
                                            <td><input type="hidden" name="ao[<?php echo $ftchttlemprs->id;?>]" id="aod<?php echo $j; ?>" value="<?php echo $ftchttlemprs->ao; ?>" class="form-control adoff<?php echo $j; ?>" style="width:70px;" ></td>
                                           <?php } ?>
                                            
                                           <!---------------Late Come Early Go deduction---------------------->
                                            <td class="lds<?php echo $j; ?>"><?php echo $ftchttlemprs->ld; ?>
                                                
                                            </td>
                                            <input type="hidden" name="ld[<?php echo $ftchttlemprs->id;?>]" value="<?php echo $ftchttlemprs->ld; ?>" class="ld<?php echo $j; ?>" style="width:70px;" >
                                            <!---------------Leave Closing Balance Details---------------------->
                                            <td class="lvcb<?php echo $j; ?>"><?php 
                                                   if($tab == 'pen'){
                                                     $rlcb = ($ftchttlemprs->lb - $ftchttlemprs->la + $ftchttlemprs->ao);
                                                   }
                                                  else{
                                                       $rlcb = ($ftchttlemprs->lb - $ftchttlemprs->la);
        
                                                  }
        
        
                                                     echo $rlcb; ?>
                                           </td>
                                            
                                            <!---------------Present Days Details---------------------->
                                            <td class="pdays<?php echo $j; ?>"><?php echo $ftchttlemprs->pd; ?>
                                            </td>
                                            <input type="hidden" name="pd[<?php echo $ftchttlemprs->id;?>]" class="pd<?php echo $j; ?>" value="<?php echo $ftchttlemprs->pd; ?>" style="width:70px;" >
    
    </tr>
                                            
                                            <script>
                                               $('#aod<?php echo $j; ?>').on('keyup',function() {
                                                   //alert('i');
                                                   var fl = parseInt($(".fl<?php echo $j; ?>").val());// previously calculated full leave.
                                                   if (isNaN(fl)) fl = 0;
                                                   var hl = parseFloat($(".hl<?php echo $j; ?>").val());//Previously calculated half leave.
                                                   if (isNaN(hl)) hl = 0;
                                                   var ap = parseFloat($(".ap<?php echo $j; ?>").val());//previously counted actual present.
                                                   if (isNaN(ap)) ap = 0;
                                                  // var lb = parseFloat($(".lb<?php echo $j; ?>").val());//fetched leave balance.
                                                  // if (isNaN(lb)) lb = 0;
                                                   var ao = parseFloat($(".adoff<?php echo $j; ?>").val());
                                                   if (isNaN(ao)) ao = 0;
                                                   var ld = parseFloat($(".ld<?php echo $j; ?>").val());
                                                   if (isNaN(ld)) ld = 0;
                                                   //Old calculation....
                                                   // var ladjustmentcal = fl+hl+ao;
                                                   
                                                   //var pdayscal = ap+ladjustmentcal;
                                                   //var pd=ap+fl+hl;
                                                   // alert(pd);
                                                   //if (isNaN(ladjustmentcal)) ladjustmentcal = 0;
                                                   //Old calculation....
                                                   
                                                   
                                                   
                                                   
                                                   //New Calculation...
                                                   var ladjustmentcal;
                                                   // Condition for leave adjustment calculations...
                                                  // var aocut = lb + ao - ld;
                                                   //if (isNaN(aocut)) aocut = 0;
                      
                                                   //alert(aocut);
                                                   var lv = fl+hl;
                                                   if (isNaN(lv)) lv = 0;
                                                   //alert(lv);
                                                   if((fl+hl)<aocut)
                                                    {
                                                     ladjustmentcal = fl+hl;
                                                    }
                                                   else{
                                                     ladjustmentcal = aocut;             
                                                    }
                                                   //var ladjustmentcal = fl+hl+ao;
                                                   var pdayscal = ap+ladjustmentcal;
                                                   //alert(pdayscal);
                                                   //var pd=ap+fl+hl;
                                                   var lvcb;
                                                if(ao == 0){
            
            
                                                 var lbalance = parseFloat($(".lb<?php echo $j; ?>").val());//fetched leave balance.
                                                     if (isNaN(lbalance)) lbalance = 0;
                                                 var aocut = lbalance + 0 - ld;
                                                     if (isNaN(aocut)) aocut = 0;
                      
                                                 //alert(aocut);
                                                 var lv = fl+hl;
                                                     if (isNaN(lv)) lv = 0;
                                                //alert(lv);
                                                if((fl+hl)<aocut)
                                                     {
                                                       ladjustmentcal = fl+hl;
                                                     }
                                                else{
                                                       ladjustmentcal = aocut;             
                                                    }
                                               //var ladjustmentcal = fl+hl+ao;
                                                var pdayscal = ap+ladjustmentcal;
                                                 lvcb = aocut-ladjustmentcal;
            
            
            
                                                 }
                                              else{
                                                  var lbalance = parseFloat($(".lb<?php echo $j; ?>").val());//fetched leave balance.
                                                       if (isNaN(lbalance)) lbalance = 0;
                                                  var aocut = lbalance + ao - ld;
                                                       if (isNaN(aocut)) aocut = 0;
                      
                                                      //alert(aocut);
                                                  var lv = fl+hl;
                                                      if (isNaN(lv)) lv = 0;
                                                       //alert(lv);
                                                  if((fl+hl)<aocut)
                                                    {
                                                      ladjustmentcal = fl+hl;
                                                     }
                                                  else{
                                                       ladjustmentcal = aocut;             
                                                      }
                                                   //var ladjustmentcal = fl+hl+ao;
                                                    var pdayscal = ap+ladjustmentcal;
                                                     lvcb = aocut-ladjustmentcal;
         
         
         
                                                    }
                                                    $(".la<?php echo $j; ?>").val(ladjustmentcal); 
                                                   //if (isNaN(pdayscal)) pdayscal = pd;
                                                    $(".pd<?php echo $j; ?>").val(pdayscal);
                                                   //if (isNaN(ladjustmentcal)) ladjustmentcal = 0;
                                                    $(".las<?php echo $j; ?>").html(ladjustmentcal);
                                                   //if (isNaN(pdayscal)) pdayscal = pd;
                                                    $(".pdays<?php echo $j; ?>").html(pdayscal);
                                                   $(".lvcb<?php echo $j; ?>").html(lvcb);
                       
                                                  //startclock ();
  
                                                });
                                            </script>
     <?php $j++; } ?>     
  </tbody>
                                       
   
</table>
                            
                             
                            <?php 
                            $ftchttlemp1 = mysqli_query($con,"Select unique_id FROM hr_attendance_monthly_details WHERE pyear='$year' AND pmonth='$month' AND l_id='$locationid' AND l_type = '$loc_type' ");
                            $ftchttlemprs1  = mysqli_fetch_object($ftchttlemp1);?>
                            <?php if($tab == 'pen'){?>
                            <input type="hidden" name="unq_id" id="uniq_id" class="uid" value="<?php echo $ftchttlemprs1->unique_id; ?>">
                            <!--<div id="hjk"></div>-->
                            <input type="button" name="resetdetails" value="RECHECK" class="btn btn-warning mr-2" onclick="recheck(this.event)" style="float:right;margin-right:5px;margin-bottom:5px;">
                            <input type="button" name="adddetails" value="APPROVE" class="btn btn-success mr-2" id="approve" onclick="vali(this.event)" style="float:right;margin-right:10px;margin-bottom:5px;">
                            <?php }
                            else{ ?>
                             <textarea row="5" col="5" name="c_msg" placeholder="Type Your Message Here..." class="form-control" style="width:600px;height:100px;margin-left:15px;"></textarea>
                            <input type="submit" name="rechecksubmit" value="SUBMIT" class="btn btn-success mr-2" style="float:right;margin-right:15px;margin-bottom:15px;">
                            <?php }
                            
                            ?>
                                     </form>
				 </div>
                         </div><!-- panel body -->
                              </div><!-- panel default -->
                         </div><!-- col-lg-12 -->
                    <?php } ?>
                  </div>
            </div>
            <div class="row">
<!------------------ Status and Remark Table--------------------------------------------->
    
                  <div class="col-lg-12">
                        
                        
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span><b><h4>Status &amp; Remarks</h4></b></span>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive" style="margin:10px;">
                                    <table class="table table-striped table-bordered table-hover" >
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>STATUS</th>
                                                <th>COMMENTS</th>
                                                <th>BY</th>
                                                <th>DT &amp; TM</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        
                                        <?php 
                                            
                                         $ftchrmrk = mysqli_query($con,"SELECT * FROM `hr_attendance_appr_details` WHERE l_id='$locationid' AND l_type='$loc_type' AND fyear='$year' AND fmonth='$month' ORDER BY `id` ASC ");
                                            
                                            
                                          
                                         
                                        $j = 1;
                                        while($ftchrmrkrs = mysqli_fetch_object($ftchrmrk))
                                         {
                                            if($ftchrmrkrs->c_msg == '' && $ftchrmrkrs->hr_msg == '' && $ftchrmrkrs->f_msg == '' && $ftchrmrkrs->m_msg == '')
                                            {
                                                
                                                 $Error_message="NO REMARKS FOUND.";
                                                echo '<tr align="center"><td colspan="5">'.$Error_message.'</td></tr>';
                                            }
                                            else{
                                                if($ftchrmrkrs->c_msg != '')
                                                {
                                        ?>
                                        
                                            <tr>
                                                <td><?php echo $j;?></td>
                                                <td><?php echo 'pending';
                                                         
                                                        ?></td>
                                                <td><?php echo $ftchrmrkrs->c_msg; ?></td>
                                                <td><?php  $ftchnm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$ftchrmrkrs->cmsg_by'");
                                                $ftchnmrs = mysqli_fetch_object($ftchnm);
                                                $fullname =$ftchnmrs->fullname;
                                                echo $fullname; ?></td>
                                                <td><?php echo $ftchrmrkrs->cmsg_on; ?></td>
                                            </tr>
                                            <?php }
                                            if($ftchrmrkrs->hr_msg != '')
                                            { ?>
                                                <tr>
                                                <td><?php echo $j=$j+1;?></td>
                                                <td><?php if($ftchrmrkrs->hr_actn == '2' && $ftchrmrkrs->f_actn == '0' && $ftchrmrkrs->m_actn == '0')
                                                            { echo 'Recheck';}
                                                          else
                                                            {
                                                                echo 'Raised';
                                                            }
                                                         
                                                        ?></td>
                                                <td><?php echo $ftchrmrkrs->hr_msg; ?></td>
                                                <td><?php $ftchnm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$ftchrmrkrs->hrmsg_by'");
                                                $ftchnmrs = mysqli_fetch_object($ftchnm);
                                                $fullname =$ftchnmrs->fullname;
                                                echo $fullname; ?></td>
                                                <td><?php echo $ftchrmrkrs->hrmsg_on; ?></td>
                                            </tr>
                                            <?php }
                                              if($ftchrmrkrs->f_msg != '')
                                              { ?>
                                                
                                                <tr>
                                                <td><?php echo $j=$j+1;?></td>
                                                <td><?php if($ftchrmrkrs->hr_actn == '1' && $ftchrmrkrs->f_actn == '2' && $ftchrmrkrs->m_actn == '0')
                                                            { echo 'Recheck';}
                                                          
                                                         else
                                                            {
                                                                echo 'Passed';
                                                            }
                                                         
                                                        ?></td>
                                                <td><?php echo $ftchrmrkrs->f_msg; ?></td>
                                                <td><?php $ftchnm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$ftchrmrkrs->fmsg_by'");
                                                $ftchnmrs = mysqli_fetch_object($ftchnm);
                                                $fullname =$ftchnmrs->fullname;
                                                echo $fullname; ?></td>
                                                <td><?php echo $ftchrmrkrs->fmsg_on; ?></td>
                                            </tr>
                                            <?php }
                                            if($ftchrmrkrs->m_msg != '')
                                              {
                                            ?>
                                                 <tr>
                                                <td><?php echo $j=$j+1;?></td>
                                                <td><?php if($ftchrmrkrs->hr_actn == '1' && $ftchrmrkrs->f_actn == '1' && $ftchrmrkrs->m_actn == '2')
                                                            { echo 'Recheck';}
                                                          else
                                                            {
                                                                echo 'Approved';
                                                            }
                                                        
                                                        ?></td>
                                                <td><?php echo $ftchrmrkrs->m_msg; ?></td>
                                                <td><?php $ftchnm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$ftchrmrkrs->mmsg_by'");
                                                $ftchnmrs = mysqli_fetch_object($ftchnm);
                                                $fullname =$ftchnmrs->fullname;
                                                echo $fullname; ?></td>
                                                <td><?php echo $ftchrmrkrs->mmsg_on; ?></td>
                                            </tr>
                                            <? } ?>
                                                
                                              
                                            
                                            <?php } $j++; }  ?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                  
                    </div> 
</div>
        </div>

        <!-- /#page-wrapper -->

<?php require_once('../footer.php'); ?>

   </div>

<!-- /#wrapper -->

 <!-- Metis Menu Plugin JavaScript -->
<!--
     <script>
         function myPopup(myURL, title, myWidth, myHeight) {
            
            var left = (screen.width - myWidth) / 2;
            var top = (screen.height - myHeight) / 4;
            var myWindow = window.open(myURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + myWidth + ', height=' + myHeight + ', top=' + top + ', left=' + left);
         }
      </script>
-->
     

        <script src="../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>
    
    <script>
        function vali(e)
        {
             
            if (confirm("Do you want to approve it?") == true) {
                
               
     swal({
              title: 'Message',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              
              allowOutsideClick: false
                
         
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var app_id = $(".uid").val();
                             //$('.uid2').val(msg);
                                
                  if(msg != ''){
                         $.ajax({
                               url:'approve_attendance_processing.php',
                               type: 'post',
                               data: {message:msg,approve_id:app_id},
                               success: function(response){
                               $('#hjk').text('message : ' + response);
                                   console(response);
                               }
                               });
                  }
                            /*if(msg != ''){
                                $.ajax({
                                    url:'approve_attendance_processing.php',
                                    data:{message:msg,approve_id:app_id},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        $('.uid2').html(sd);
                                      //alert(sd);
                                    }

                                });
                            }
            */

                swal({
                  type: 'success',
                  title: "<b style='color:green;'>Attendance Approved Successfully!</b>",
                  
                }). then(function() {
                    <?php if($pid == 'pndapp'){ ?>
                      window. location = "../approvals/pendingapprovals.php";
                    <?php }else{ ?>
                    window. location = "mngattendanceprocessing.php";
                    <?php } ?>
});
            
              }
            });
                 
            
        }
            else{
                
                 swal({
                  type: 'success',
                  title: "<b style='color:red;'>Leave Cancel Successfully Rejected!</b>",
                  html: 'Your Submitted Message: ' + result.value
                });

            }
           e.preventDefault();    
        }
    </script>
    <!-----------SCRIPT FOR RECHECK SWEET ALERT--------------------->
    <script>
        function recheck(e)
        {
             
            if (confirm("Do you want to apply for recheck it?") == true) {
                
               
     swal({
              title: 'Message',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              
              allowOutsideClick: false
                
         
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var rchk_id = $(".uid").val();
                             //$('.uid2').val(msg);
                                
                  if(msg != ''){
                         $.ajax({
                               url:'approve_attendance_processing.php',
                               type: 'post',
                               data: {message:msg,recheck_id:rchk_id},
                               success: function(response){
                               //$('#hjk').text('message : ' + response);
                               }
                               });
                  }
                           
                swal({
                 
                    type: 'success',
                  title: "<b style='color:orange;'>Successfully Applied for Recheck!</b>",
                  
                }). then(function() {
<?php if($pid == 'pndapp'){ ?>
                      window. location = "../approvals/pendingapprovals.php";
                    <?php }else{ ?>
                    window. location = "mngattendanceprocessing.php";
                    <?php } ?>
});
            
              }
            });
                 
            
        }
            else{
                
                 swal({
                  type: 'success',
                  title: "<b style='color:red;'>Leave Cancel Successfully Rejected!</b>",
                  html: 'Your Submitted Message: ' + result.value
                });

            }
           e.preventDefault();    
        }
    </script>
</body>

</html>