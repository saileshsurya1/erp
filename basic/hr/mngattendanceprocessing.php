<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: mngattendanceprocessing.php
            # About Page: This page is used for list view and management of monthly attendance processing details.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2021-02-17 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): attendanceprocessing.php
            # Database Tables: mstr_emp,hr_employee_service_register,hr_department,hr_location,hr_attendance_mstr,hr_attendance_monthly_details,hr_attendance_appr_details
-->

<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">
         
        <title>Manage Attendance Processing : Suryam Group</title>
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

        <script>
            $(document).ready(function() { 

  startclock ();

})
        </script>
        
        <!--//Clock-->
        <!----------------------CDN FOR DATATABLES---------------------------->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!----------------------CDN FOR DATATABLES---------------------------->
        
        <!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->
		

        <!-- Script for DateTimepickers -->
        <script>
   $(function () {
    $('#datetimepicker1').datetimepicker({
      format:'YYYY',
       
    });
       
    $('#datetimepicker2').datetimepicker({
      format:'M',
      
    });
  });
    
    
    $(document).ready(function(){
//var monthnm = ["January","February","March","April","May","June","July","August","September","October","November","December"];

var d = new Date();

var cmonth = d.getMonth()+1;
var currentMonth = d.toLocaleString('default', { month: 'long' });
var pmonth = d.setMonth(d.getMonth()-1);
var previousMonth = d.toLocaleString('default', { month: 'long' });

var cy = d.getFullYear();
        
var py = d.getFullYear()-1;
       //  $("#monthid").val(previousMonth); 
        $("#yearid").val(py);
        
/*if (cmonth == '1')
    {
        $("#yearid").val(py);
        $("#monthid").val(previousMonth);
        //alert('hi');
        
    }
else
   {
        $("#yearid").val(cy);
        $("#monthid").val(currentMonth); 
    }*/

    });
</script>
        <!-- End of Script for DateTimepickers -->
        
        <script>
          function getVal()
           {
  
	var yr = document.getElementById("yearid").value;
    var mnth = document.getElementById("monthid").value;
        alert()''
        //alert(name);
 if(name)
 {
	 //alert(name);
  $.ajax({
  type: "post",
  url: "get_empdata_resign.php",
  data: {
   user_name:name,
  },
       dataType: "json",
  success: function (echo) {
    //We get the element having id of display_info and put the response inside it
      $('#srvc_reg_id').val(echo.srvcreg_id);
      //alert(echo.doj);
      $('#joindt').val(echo.doj);
	  $('#dept_id').val(echo.dept_id);
      
	  $('#loc_id').val(echo.loc_id);
	  $('#department').val(echo.department);
	  $('#location').val(echo.location);
  }
  });
 } 
else
 {
  $( '#display_info' ).html("Please Enter Some Words");
 }	        
      
        
    }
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
                        <h4 class="page-header">Manage Attendance Processing</h4>
                    </div> <!-- /.col-lg-12 -->
                 </div>

			     <?php
                        $slid = $_SESSION['ERP_SESS_ID'];
                        $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");
                        $res = mysqli_fetch_object($qry);
                        $m_ref = $res->mstr_ref_id;
                        if($m_ref == 0){
                             $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,y.hierarchy_level,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$slid'");
                        } 
                        else {
                            $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,y.hierarchy_level,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id AND y.ref_id='$m_ref'");
                            }
                        $afmstrdata =mysqli_fetch_object($ftchmstrdata);
                        $depts = $afmstrdata->department_id;
                        $h_levels = $afmstrdata->hierarchy_level;
                ?>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                          <div class="panel-heading">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-sx-12">
                                        <div class="col-lg-1 col-md-1 col-sm-1 col-sx-1">
                                            <?php 
                                            
                                            $adtnlid = array("287");
                                            if(in_array($_SESSION['ERP_SESS_ID'], $adtnlid) || ($depts == '9' && $h_levels == '1')){?>
                                             <span>
                                                  <button onClick='javascript:location.href="attendanceprocessing.php"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE</button>
                                            </span>
                                            <?php } ?>
                                        </div>
                                 
								     <div class="col-lg-11 col-md-11 col-sm-11 col-sx-11">

								           <!--<span style="">

    								          <form name='search' method='get'>
                                             
                                            
                                               <div class="col-lg-2 col-md-2 col-sm-2 col-sx-2">
                                                   <label for="year">Year</label>
    									      <div class="form-group">
                                                   
                                                       <div class='input-group date' id='datetimepicker1'>
                                                           <input type="text" name="year" id="yearid" class="form-control datepicker" placeholder="yyyy" autocomplete="off" value="" onblur="">
                                                           <span class="input-group-addon">
                                                            <span class="glyphicon glyphicon-calendar"></span>
                                                           </span>
                                                      </div> 
                                              </div>
                                               </div>
                                              <div class="col-lg-2 col-md-2 col-sm-2 col-sx-2">
                                              <div class="form-group">
                                                    <label for="month">Month</label>
                                                      
                                                        <div class='input-group date' id='datetimepicker2'>
                                                            <input type="text" name="month" id="monthid" class="form-control datepicker"  autocomplete="off" value="" onblur="getVal()">
                                                            <span class="input-group-addon">
                                                                <span class="glyphicon glyphicon-calendar"></span>
                                                            </span>
                                                        </div> 
                                             </div>
                                                  </div>
                                           

    								         </form>

								        </span>-->
                                    </div>

							            <?php if(isset($_GET['ename']))	{ // Show Only if Search Action Performed ?>

								                  <span style="float:right; padding-right:10px;">

								                     <button onClick='javascript:location.href="mng_resignation.php"' class="btn btn-primary btn-xs">Refresh</button>

								                 </span>
                                     
							            <?php } ?>
                                </div>
                               </div>

							</div><!-- /.panel-heading Ends -->
                          <div class="panel-body">
                                <ul class="nav nav-tabs" style="margin:10px;"><!-- panel Navigation-->
							        <li class="active"><a href="#all" data-toggle="tab"><b>ALL</b></a></li>
                                    <?php if($depts != '9'){?>
                                    <li><a href="#pending" data-toggle="tab"><b>PENDING</b></a></li>
                                    <?php } ?>
                                    <?php if($depts == '9' && $h_levels == '1'){?>
                                    <li><a href="#recheck" data-toggle="tab"><b>RECHECK</b></a></li>
                                    <?php }?>
                                </ul>
                                
                                <div class="tab-content" style="margin:10px;"><!-- Tab content of 1st pannel -->
                                     <div class="tab-pane fade in active" id="all"><!-- All data table panel start-->
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="alltbl">
                                                  <thead> 

											                                   <tr> 

												                                 <th># </th>
                                                                                   
                                                                                 <th>YEAR</th>
                                                                                   
                                                                                 <th>MONTH</th>

												                                 <th>LOCATION/DEPT NAME</th>

												                                 <th>LOCATION TYPE</th>
												
												                                 <th>ATD STATUS</th>
												 
												                                 <th>STATUS BY</th>
												 
												                                 <th>DT &amp; TM</th>
												 
												                                 <th>ACTION</th>

                                                                                  

											                                  </tr> 

										                                   </thead> 
                                                  <tbody>
                                                   <?php
                                                     $allresult = mysqli_query($con,"select * from hr_attendance_appr_details WHERE id IN (select MAX(id) from hr_attendance_appr_details group by hamd_req_id) ORDER BY created_on DESC");
				  
                                                     $a = 1;
			                                         while($allfetch=mysqli_fetch_object($allresult))
                                                      { ?>
                                                      <tr> 
                                                         <td><?php echo $a; ?></td> 
                                                         <td><?php echo $allfetch->fyear; ?></td> 
                                                         <td><?php $mall = $allfetch->fmonth;
                                                                                              $val = DateTime::createFromFormat('!m', $mall);
                                                                                              $month_name2 = $val->format('F');
                                                                                        echo $month_name2; ?></td>  
                                                         <td><?php 
					                                         if($allfetch->fyear >= '2023' && $allfetch->fmonth > '03' && $allfetch->l_type == 'office'){
					                                          $loc = $allfetch->l_id;
                                                              $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location where id='$loc'");
                                                              $ftchlocrs = mysqli_fetch_object($ftchloc);
                                                                 echo $ftchlocrs->lname;
                                                                  }
					                                           else if($allfetch->fyear >= '2023' && $allfetch->fmonth > '03' && $allfetch->l_type == 'project')
					                                               {
					                                                 $loc = $allfetch->l_id;
                                                                     $ftchloc = mysqli_query($con,"SELECT dept_name FROM hr_department where id='$loc'");
                                                                     $ftchlocrs = mysqli_fetch_object($ftchloc);
                                                                      echo $ftchlocrs->dept_name;
                                                                    }
					                                           else{
					                                                 $loc = $allfetch->l_id;
                                                                     $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location where id='$loc'");
                                                                      $ftchlocrs = mysqli_fetch_object($ftchloc);
                                                                           echo $ftchlocrs->lname;
                                                                    }
					                                              ?></td>
					
					                                       <td><?php echo $allfetch->l_type; ?></td>
					                                       <td><?php if($allfetch->hr_actn == '0' && $allfetch->f_actn == '0' && $allfetch->m_actn == '0')
                                                               { echo 'Pending';}
                                                            else if($allfetch->hr_actn == '1' && $allfetch->f_actn == '0' && $allfetch->m_actn == '0')
                                                              {
                                                                echo 'Raised';
                                                              }
                                                            else if($allfetch->hr_actn == '1' && $allfetch->f_actn == '1' && $allfetch->m_actn == '0')
                                                                {
                                                                 echo 'Passed';
                                                                }
                                                            else if($allfetch->hr_actn == '1' && $allfetch->f_actn == '1' && $allfetch->m_actn == '1')
                                                                {
                                                                  echo 'Approved';
                                                                }
                                                            else if($allfetch->hr_actn == '1' && $allfetch->f_actn == '2' && $allfetch->m_actn == '0')
                                                                 {
                                                                   echo 'Recheck';
                                                                  }
                                                             else if($allfetch->hr_actn == '2' && $allfetch->f_actn == '0' && $allfetch->m_actn == '0')
                                                                   {
                                                                    echo 'Recheck';
                                                                    }
                                                             else if($allfetch->hr_actn == '1' && $allfetch->f_actn == '1' && $allfetch->m_actn == '2')
                                                                    {
                                                                      echo 'Recheck';
                                                                     }
                                                                ?></td>
					
					                                           <td><?php 
                                                                       if($allfetch->mmsg_by)
                                                                         {
                                                                           $uid = $allfetch->mmsg_by;
                                                                         }
                                                                        else if($allfetch->fmsg_by)
                                                                          {
                                                                            $uid = $allfetch->fmsg_by;
                                                                           }
                                                                        else if($allfetch->hrmsg_by)  
                                                                            {
                                                                              $uid = $allfetch->hrmsg_by;
                                                                             }  
                                                                        else if($allfetch->cmsg_by)  
                                                                             {
                                                                               $uid = $allfetch->cmsg_by;
                                                                              }  
                                                                         else
                                                                              {
                                                                                $uid = 0;
                                                                              }
                                                                                           $ufullname = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$uid'");
                                                                                           $ufullnamers = mysqli_fetch_object($ufullname);
                                                                                           //echo $ufullnamers->fullname;
                                                                                           
                                                                                          if($uid != 0)
                                                                                           {
                                                                                              echo $ufullnamers->fullname; 
                                                                                           }
                                                                                           
                                                                                         
                                                                                        ?></td>

					                                                                <td><?php 
                                                                                         if($allfetch->mmsg_on && $allfetch->mmsg_on != '0000-00-00 00:00:00'){ echo $allfetch->mmsg_on;}
                                                                                         else if($allfetch->fmsg_on && $allfetch->fmsg_on != '0000-00-00 00:00:00'){ echo $allfetch->fmsg_on;}
                                                                                         else if($allfetch->hrmsg_on && $allfetch->hrmsg_on != '0000-00-00 00:00:00')
                                                                                        { echo $allfetch->hrmsg_on; }
                                                                                         else if($allfetch->cmsg_on && $allfetch->cmsg_on != '0000-00-00 00:00:00')
                                                                                        { echo $allfetch->cmsg_on; }
                                                                                         
                                                                                         ?></td>
					
					                                                              
					                                                                <td>
                        
						                  <a href="view_attendance_processing.php?year=<?php echo $allfetch->fyear;?>& month=<?php echo $allfetch->fmonth; ?>&loc_id=<?php echo $allfetch->l_id; ?>&loc_type=<?php echo $allfetch->l_type; ?>&tab_id=all" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
						
					                                                                </td>

			                                                                    </tr>
                                                    <?php $a++;    } ?>
                                                   </tbody>
                                            </table>
                                       </div><!-- Table responsive tab -->
                                     </div><!-- All data table panel end-->
<!------------------------- Ending of All table panel --------------------------------------------------------->  
<!------------------------- Starting of Pending table panel --------------------------------------------------->  
						             <div class="tab-pane fade" id="pending">
                                               <div class="table-responsive">

                                                 <table class="table table-striped" id="pendingtbl">

                                                    <thead> 

											            <tr> 

												       <th>#</th>
                                                                                 <th>YEAR</th>
                                                                                 
                                                                                 <th>MONTH</th>
                                                            
												                                 <th>LOCATION/DEPT </th>

												                                 <th>LOCATION TYPE</th>
												
												                                 <th>ATD STATUS</th>
												 
												                                 <th>STATUS BY</th>
												 
												                                 <th>DT &amp; TM</th>
												 
												                                 <th>ACTION</th>


											            </tr> 

										         </thead> 

                                                 <tbody>

<?php
    $sesid = array("1","42","12");
// Condition for Commertial. 
/*if($depts == '9' && $h_levels == '1')
{
    $result = mysqli_query($con,"select * from (select MAX(id) from hr_attendance_appr_details WHERE (hr_actn='2' OR f_actn='2' OR m_actn='2') order by hamd_req_id,id desc LIMIT 1) x group by hamd_req_id");

}*/
//Condition for HR.
if($depts == 11 && $h_levels == 1)
{
    $result = mysqli_query($con,"SELECT MAX(`id`),`fyear`,`fmonth`,`l_id`,`l_type`,`hr_actn`,`f_actn`,`m_actn`,`hr_msg`,`f_msg`,`m_msg`,`hrmsg_on`,`fmsg_on`,`mmsg_on`,`hrmsg_by`,`fmsg_by`,`mmsg_by` FROM `hr_attendance_appr_details` WHERE (`hr_actn`='0' AND `f_actn`='0' AND `m_actn`='0') GROUP BY `hamd_req_id` order by `id` ");
    
}   
//Condition for Finance.      
else if($depts == 2 && $h_levels == 1)
{
    
    //$result = mysqli_query($con,"select * from (select MAX(id) from hr_attendance_appr_details WHERE (hr_actn='1' OR f_actn='0' OR m_actn='0') order by hamd_req_id,id desc LIMIT 1) x group by hamd_req_id");
    $result = mysqli_query($con,"select MAX(`id`),`fyear`,`fmonth`,`l_id`,`l_type`,`hr_actn`,`f_actn`,`m_actn`,`hr_msg`,`f_msg`,`m_msg`,`hrmsg_on`,`fmsg_on`,`mmsg_on`,`hrmsg_by`,`fmsg_by`,`mmsg_by` FROM `hr_attendance_appr_details` WHERE (`hr_actn`='1' AND `f_actn`='0' AND `m_actn`='0') GROUP BY `hamd_req_id` order by `id`");
   
}
//Condition for Super Admin.

else if(in_array($_SESSION['ERP_SESS_ID'], $sesid))
{
    //$result = mysqli_query($con,"select * from (select MAX(id) from hr_attendance_appr_details WHERE (hr_actn='1' OR f_actn='1' OR m_actn='0') order by hamd_req_id,id desc LIMIT 1) x group by hamd_req_id");
    $result = mysqli_query($con,"select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='1' AND f_actn='1' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1");
    //echo '3';
}
                                                     

		   $b = 1;

    while($fetch=mysqli_fetch_object($result))

	    {

?>
                                                         <tr> 

					                                     <td><?php echo $b; ?></td>
                                                             
                                                         <td><?php echo $fetch->fyear; ?></td>
                                                            
                                                         <td><?php $m = $fetch->fmonth;
                                                                   $val2 = DateTime::createFromFormat('!m', $m);
                                                                   $month_name = $val2->format('F');
                                                                   echo $month_name;
                                                             
                                                             ?></td>

					                                     <td><?php  if($fetch->fyear >= '2023' && $fetch->fmonth > '03' && $fetch->l_type == 'office'){
					                                                      $loc = $fetch->l_id;
                                                                          $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location where id='$loc'");
                                                                          $ftchlocrs = mysqli_fetch_object($ftchloc);
                                                                          echo $ftchlocrs->lname;
                                                                         
					                                                     }
					                                                 else if($fetch->fyear >= '2023' && $fetch->fmonth > '03' && $fetch->l_type == 'project')
					                                                     {
					                                                      $loc = $fetch->l_id;
                                                                          $ftchloc = mysqli_query($con,"SELECT dept_name FROM hr_department where id='$loc'");
                                                                          $ftchlocrs = mysqli_fetch_object($ftchloc);
                                                                          echo $ftchlocrs->dept_name;
                                                                         
					                                                     }
					                                                 else{
					                                                      $loc = $fetch->l_id;
                                                                          $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location where id='$loc'");
                                                                          $ftchlocrs = mysqli_fetch_object($ftchloc);
                                                                          echo $ftchlocrs->lname;
                                                                         
					                                                     }
					                                                                
                                                              ?></td>
					
					                                     <td><?php echo $fetch->l_type; ?></td>
					
					                                     <td><?php if($fetch->hr_actn == '0' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
                                                                       { echo 'Pending';}
                                                                   else if($fetch->hr_actn == '1' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
                                                                       {
                                                                          echo 'Raised';
                                                                       }
                                                                   else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '0')
                                                                       {
                                                                          echo 'Passed';
                                                                       }
                                                                   else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '1')
                                                                       {
                                                                           echo 'Approved';
                                                                       }
                                                                   else if($fetch->hr_actn == '1' && $fetch->f_actn == '2' && $fetch->m_actn == '0')
                                                                       {
                                                                          echo 'Recheck';
                                                                        }
                                                                   else if($fetch->hr_actn == '2' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
                                                                        {
                                                                           echo 'Recheck';
                                                                        }
                                                                   else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '2')
                                                                        {
                                                                           echo 'Recheck';
                                                                        }
                                                                      ?></td>
					
					                                   <td><?php 
                                                                   if($fetch->mmsg_by)
                                                                       {
                                                                          $uid2 = $fetch->mmsg_by;
                                                                       }
                                                                   else if($fetch->fmsg_by)
                                                                       {
                                                                          $uid2 = $fetch->fmsg_by;
                                                                       }
                                                                   else if($fetch->hrmsg_by)  
                                                                      {
                                                                        $uid2 = $fetch->hrmsg_by;
                                                                       }  
                                                                   else if($fetch->cmsg_by)  
                                                                      {
                                                                         $uid2 = $fetch->cmsg_by;
                                                                      }  
                                                                   else
                                                                      {
                                                                         $uid2 = 0;
                                                                      }
                                                                   $ufullname2 = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$uid2'");
                                                                   $ufullnamers2 = mysqli_fetch_object($ufullname2);
                                                                      if($uid2!=0)
                                                                        {
                                                                          echo $ufullnamers2->fullname; 
                                                                        }
                                                                         ?></td>
                                                       <td><?php 
                                                                    if($fetch->mmsg_on && $fetch->mmsg_on != '0000-00-00 00:00:00'){ echo $fetch->mmsg_on;}
                                                                    else if($fetch->fmsg_on && $fetch->fmsg_on != '0000-00-00 00:00:00'){ echo $fetch->fmsg_on;}
                                                                    else if($fetch->hrmsg_on && $fetch->hrmsg_on != '0000-00-00 00:00:00'){ echo $fetch->hrmsg_on; }
                                                                    else if($fetch->cmsg_on && $fetch->cmsg_on != '0000-00-00 00:00:00'){ echo $fetch->cmsg_on; }
                                                                   ?></td>
					
					                                                              
					                                  <td>
                                                                   <a href="view_attendance_processing.php?year=<?php echo $fetch->fyear;?>&month=<?php echo $fetch->fmonth; ?>&loc_id=<?php echo $fetch->l_id; ?>&loc_type=<?php echo $fetch->l_type; ?>&tab_id=pen" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
						
					                                    </td>
                                                         
			                                             </tr>

<?php $b++; } ?>

                                                   </tbody>

                                                  </table>
                                    
                                                </div><!-- Table responsive tag-->
								


                                             </div><!-- Tab Content of pending panel Ends-->
<!------------------------- Ending of Pending table panel ----------------------------------------------------->  
<!------------------------- Starting of Recheck table panel --------------------------------------------------->  

                                     <div class="tab-pane fade" id="recheck">
                                                 <div class="table-responsive">

                                                     <table class="table table-striped" id="rechecktbl">

                                                         <thead> 

											                   <tr> 

												                 <th>#1</th>
                                                                                 <th>YEAR</th>
                                                                                 
                                                                                 <th>MONTH</th>
                                                                   
												                                 <th>LOCATION/DEPT</th>

												                                 <th>LOCATION TYPE</th>
												
												                                 <th>ATD STATUS</th>
												 
												                                 <th>STATUS BY</th>
												 
												                                 <th>DT &amp; TM</th>
												 
												                                 <th>VIEW</th>

											                   </tr> 

										                  </thead> 

                                                          <tbody>



<?php

        $result = mysqli_query($con,"SELECT MAX(id) AS id, hr_attendance_appr_details.* FROM hr_attendance_appr_details GROUP BY hamd_req_id ORDER BY id DESC");
                                                         

	
		
                     $c=1;                               

    while($fetch=mysqli_fetch_object($result))

	    {
	        if($fetch->hr_actn == '2' || $fetch->f_actn == '2' || $fetch->m_actn == '2')
              {
                 
?>

                                                              <tr> 

					                                     <td><?php echo $c=$c; ?></td> 
                                                                                    <td><?php echo $fetch->fyear; ?></td>
                                                                                    <td><?php $mnthnm = $fetch->fmonth;
                                                                                        $val3 = DateTime::createFromFormat('!m', $mnthnm);
                                                                                        $monthfname = $val3->format('F');
                                                                                        echo $monthfname;
                                                                                        
                                                                                        ?></td>
					                                                                 <td><?php  if($fetch->fyear >= '2023' && $fetch->fmonth > '03' && $fetch->l_type == 'office'){
					                                                                                $loc = $fetch->l_id;
                                                                                                    $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location where id='$loc'");
                                                                                                    $ftchlocrs = mysqli_fetch_object($ftchloc);
                                                                                                    echo $ftchlocrs->lname;
                                                                         
					                                                                              }
					                                                                            else if($fetch->fyear >= '2023' && $fetch->fmonth > '03' && $fetch->l_type == 'project')
					                                                                               {
					                                                                                 $loc = $fetch->l_id;
                                                                                                     $ftchloc = mysqli_query($con,"SELECT dept_name FROM hr_department where id='$loc'");
                                                                                                     $ftchlocrs = mysqli_fetch_object($ftchloc);
                                                                                                     echo $ftchlocrs->dept_name;
                                                                         
					                                                                               }
					                                                                            else{
					                                                                                  $loc = $fetch->l_id;
                                                                                                      $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location where id='$loc'");
                                                                                                      $ftchlocrs = mysqli_fetch_object($ftchloc);
                                                                                                      echo $ftchlocrs->lname;
                                                                                                }
					                                                                   ?></td>
					
					                                                                <td><?php echo $fetch->l_type; ?></td>
					
					                                                                <td><?php if($fetch->hr_actn == '0' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
                                                                                        { echo 'Pending';}
                                                                                        else if($fetch->hr_actn == '1' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
                                                                                        {
                                                                                            echo 'Raised';
                                                                                        }
                                                                                        else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '0')
                                                                                        {
                                                                                            echo 'Passed';
                                                                                        }
                                                                                        else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '1')
                                                                                        {
                                                                                            echo 'Approved';
                                                                                        }
                                                                                        else if($fetch->hr_actn == '1' && $fetch->f_actn == '2' && $fetch->m_actn == '0')
                                                                                        {
                                                                                            echo 'Recheck';
                                                                                        }
                                                                                        else if($fetch->hr_actn == '2' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
                                                                                        {
                                                                                            echo 'Recheck';
                                                                                        }
                                                                                        else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '2')
                                                                                        {
                                                                                            echo 'Recheck';
                                                                                        }
                                                                                        ?></td>
					
					                                                                <td><?php 
                                                                                        if($fetch->mmsg_by)
                                                                                        {
                                                                                            $uid3 = $fetch->mmsg_by;
                                                                                        }
                                                                                        else if($fetch->fmsg_by)
                                                                                        {
                                                                                            $uid3 = $fetch->fmsg_by;
                                                                                        }
                                                                                        else if($fetch->hrmsg_by)  
                                                                                        {
                                                                                            $uid3 = $fetch->hrmsg_by;
                                                                                        }  
                                                                                         else if($fetch->cmsg_by)  
                                                                                        {
                                                                                            $uid3 = $fetch->cmsg_by;
                                                                                        }  
                                                                                        else
                                                                                        {
                                                                                            $uid3 = 0;
                                                                                        }
                                                                                           $ufullname3 = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$uid3'");
                                                                                           $ufullnamers3 = mysqli_fetch_object($ufullname3);
                                                                                           //echo $ufullnamers->fullname;
                                                                                           
                                                                                          if($uid3 != 0)
                                                                                           {
                                                                                              echo $ufullnamers3->fullname; 
                                                                                           }
                                                                                           
                                                                                         
                                                                                        ?></td>

					                                                                <td><?php 
                                                                                         if($fetch->mmsg_on && $fetch->mmsg_on != '0000-00-00 00:00:00'){ echo $fetch->mmsg_on;}
                                                                                         else if($fetch->fmsg_on && $fetch->fmsg_on != '0000-00-00 00:00:00'){ echo $fetch->fmsg_on;}
                                                                                         else if($fetch->hrmsg_on && $fetch->hrmsg_on != '0000-00-00 00:00:00')
                                                                                        { echo $fetch->hrmsg_on; }
                                                                                         else if($fetch->cmsg_on && $fetch->cmsg_on != '0000-00-00 00:00:00')
                                                                                        { echo $fetch->cmsg_on; }
                                                                                         
                                                                                         ?></td>
					
					                                                              
					                                                                <td>
                        
						                                                               <a href="view_attendance_processing.php?year=<?php echo $fetch->fyear;?>&month=<?php echo $fetch->fmonth; ?>&loc_id=<?php echo $fetch->l_id; ?>&loc_type=<?php echo $fetch->l_type; ?>&tab_id=recheck" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
						
					                                                                </td>
                                                         
			                                             </tr>
<?php 
$c++;
}
        } 
?>
                                                            </tbody>

                                                           </table>

                                                        </div><!-- Table responsive tag-->

                                                    </div><!-- Tab Contentof 3rd panel Ends-->


                                </div><!-- /.tab Content -->

                         </div><!--Panel body-->
                        </div><!--end of panel default------>
                    </div><!--col-12-->
                </div><!--Row-->

            </div>     <!-- /#page-wrapper -->

            <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
<!--------------Script for Data Tables------------------------------->
        <script>
    $(document).ready(function() {
        $('#alltbl').DataTable();
        $('#pendingtbl').DataTable();
        $('#rechecktbl').DataTable();
    } );
</script>

    </body>

</html>

