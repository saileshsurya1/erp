<?php
error_reporting(0);

 require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../config.php'); ?>
 <?php

if(isset($_POST['sbmtenqry'])){

$enquiry_id = $_POST['enquiry_id'];

 $follow_msg = mysqli_real_escape_string($con, $_POST['follow_msg']);

 $new_follow_date = $_POST['new_follow_date'];

 $e_status = $_POST['e_status'];
 $cncl_reasn = $_POST['cncl_reasn'];

 $created_on = date('Y-m-d H:i:s');
 //Record insert for delays enquiry
 $date=date('Y-m-d');
 $sql_chk=mysqli_query($con, "SELECT * FROM crmwtp_enquiry_updates WHERE enquiry_id='$enquiry_id' order by id desc LIMIT 1");
 $num_chk=mysqli_num_rows($sql_chk);
 if($num_chk>0){
  $row_chk=mysqli_fetch_object($sql_chk);
   $pfollow_date=$row_chk->new_follow_date;

   $delays= ceil(abs(strtotime($date) - strtotime($pfollow_date)) / 86400);
   if($delays>0)
    {
    
     mysqli_query($con, "INSERT INTO crmwtp_enquiry_delays(enquiry_id,delay_date,delay_time,created_on,status)VALUES('$enquiry_id','$pfollow_date','$delays','$created_on','1')");
    }

 }
 //delays query end



$sql = mysqli_query($con, "INSERT INTO crmwtp_enquiry_updates(enquiry_id,follow_msg,new_follow_date,created_on,status)VALUES('$enquiry_id','$follow_msg','$new_follow_date','$created_on','1')");

if($sql){





    $insqry = mysqli_query($con, "UPDATE crmwtp_enquiry SET follow_date='$new_follow_date',enqry_status='$e_status',cncl_reasn='$cncl_reasn',enqry_follwup_dt='$created_on' WHERE id=".$enquiry_id);

}



if($sql){



$msg="Updated Enquiry Added Successfully ";

}
else{ 
$msg = "Enquiry Already Added";
}




}



 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Followup Report : Suryam Group</title>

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
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<style>
label{
    text-align: center;
}
.glyphicon{
    line-height: 0 !important;
}

.dropbtn {
  background-color: #3498DB;
  color: white;
  padding: 5px;
  font-size: 11px;
  border: none;
  cursor: pointer;
}

.dropbtn:hover, .dropbtn:focus {
  background-color: #2980B9;
}

.dropdown2 {
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f1f1f1;
  min-width: auto;
  overflow: auto;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

.dropdown-content a {
  color: black;
  padding: 5px 5px;
  text-decoration: none;
  display: block;
}

.dropdown2 a:hover {background-color: #ddd;}

.show {display: block;}
</style>
        <!-- DATETIMEPICKER CDNs -->
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
       var setval=$('#from_date').val();
       if(setval!=''){
       var today = new Date(setval);
      $('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
        }
    //$('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
     $("#from_date").blur(function() {
      var setval=$('#from_date').val();
       var today = new Date(setval);
      $('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD',minDate:today,defaultDate:today});
        
    });

  });
   function myFunction(str) {
      document.getElementById("myDropdown"+str).classList.toggle("show");
    }

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
      if (!event.target.matches('.dropbtn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        var i;
        for (i = 0; i < dropdowns.length; i++) {
          var openDropdown = dropdowns[i];
          if (openDropdown.classList.contains('show')) {
            openDropdown.classList.remove('show');
          }
        }
      }
    }
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">
                         <a href="crmmaster_report.php" class="btn btn-info btn-xs">Master Data</a>  
                         <a href="allreports.php" class="btn btn-info btn-xs">Searched</a>  
                         <a href="followup_report.php" class="btn btn-default btn-md active">Follow up</a>
                     </h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right; padding-right:10px;">
                     <?php
                     $emplyID = array("1", "2","215","216","42","219","19","74","6","16","175","323","70"); 
                      if(isset($_REQUEST['empid'])) // Show only if `search` is made
                        {
                            //Dynamic Search Section start
                            $cond='';
                            $cond2='';
                            $search ='';
                            if($_REQUEST['empid']){
                                $empid=$_REQUEST['empid'];
                                if($empid=='ALL'){
                                    $cond='';
                                    $cond2="WHERE x.status='1'  ";
                                    $search='&empid='.$empid; 
                                }else{
                                   $cond="AND x.createdby_id='$empid' ";
                                    $cond2="WHERE x.status='1' and  x.createdby_id='$empid' ";
                                    $search='&empid='.$empid; 
                                }
                                
                            }else{
                                $id = $_SESSION['ERP_SESS_ID'];
                                $cond="AND x.`createdby_id`=".$id;
                                $cond2="WHERE x.status='1' and x.`createdby_id`=".$id;
                                $search ='';
                            }
                            if($_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')
                            {
                                $start_date=$_REQUEST['from_date'];
                                $end_date=$_REQUEST['to_date'];
                                $p_name=$_REQUEST['p_name'];
                                if($p_name=='followup')
                                {
                                 $cond.=" and DATE(z.`created_on`) between '$start_date' and '$end_date' ";
                                    $cond2.=" and DATE(z.`created_on`) between '$start_date' and '$end_date' "; 
                                }
                                else{
                                  
                                   $cond.=" and z.`new_follow_date` between '$start_date' and '$end_date' ";
                                  $cond2.=" and z.`new_follow_date` between '$start_date' and '$end_date' ";
                                }
                                   
                              
                                   
                                
                                $search.='&from_date='.$start_date.'&to_date='.$end_date;
                            }
                             if($_REQUEST['colname']!='' and $_REQUEST['p_name']!='')
                            {
                                $colname=$_REQUEST['colname'];
                                $p_name=$_REQUEST['p_name'];
                               
                                if($colname=='status'){
                                    $filed='x.enqry_status';
                                }
                              if($colname=='product'){
                                    $filed='y.prdct_id';
                                }
                                if($colname=='product_category'){
                                    $filed='y.sub_prdct_id';
                                }
                                if($colname=='stage'){
                                    $filed='x.sls_stg';
                                }
                                if($colname=='state'){
                                    $filed='x.state_id';
                                }
                                if($colname=='dist'){
                                    $filed='x.district_id';
                                }
                                if($colname=='date'){
                                    $filed='DATE(x.created_on)';
                                }
                                if($colname=='source'){
                                    $filed='x.portal_name';
                                }
                               

                                if($p_name=='ALL')
                                {
                                     $cond.=" ";
                                     $cond2.=" ";
                                }
                                else if($p_name=='TODAY'){
                                    $dte  = date('Y-m-d');
                                     $cond.="   AND x.`follow_date`='$dte' ";
                                     $cond2.="  AND x.`follow_date`='$dte'";
                                }
                                else if($p_name=='follwupsc'){
                                    $dte  = date('Y-m-d');
                                     $cond.=" ";
                                     $cond2.=" ";
                                }
                                else if($p_name=='notfollwup'){
                                    $dte  = date('Y-m-d');
                                     $cond.="  AND   x.`follow_date`<'$dte'  and x.enqry_status IN (1,2,3,6)";
                                     $cond2.="  AND  x.`follow_date`<'$dte' and x.enqry_status IN (1,2,3,6)";
                                }
                                else if($p_name=='followup'){
                                    $dte  = date('Y-m-d');
                                     $cond.="  AND DATE(z.`created_on`)<=  DATE(x.`enqry_follwup_dt`) ";
                                     $cond2.=" AND DATE(z.`created_on`)<=  DATE(x.`enqry_follwup_dt`)";
                                     

                                }
                                else{
                                     $cond.=" and $filed= '$p_name'";
                                     $cond2.=" and $filed= '$p_name'"; 
                                }
                                
                                $search.='&colname='.$colname.'&p_name='.$p_name;
                            }
                        

    //end dynamic search section

                      
                           if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){ ?>
                                 <div class="col-lg-4">
                                <form method="post" class="form-inline" action="crmfollowupprint_reprt.php?<?php echo $search?>" target="_blank"> 
                                    
                                    <input type="submit" name="smtprint_treport" value="Print" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                             <div class="col-lg-4">
                                <form method="post" class="form-inline" action="crmfollowuppdf_report.php?<?php echo $search; ?>" target="_blank"> 
                                    
                                    <input type="submit" name="smtpdf_treport" value="Pdf" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                             <div class="col-lg-4">
                                <form method="post" class="form-inline" action="crmfollowupdownld_reprt.php?<?php echo $search?>"> 
                                    
                                    <input type="submit" name="smtdown_treport" value="Download" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                            <?php } }
                            else{
                                $id = $_SESSION['ERP_SESS_ID'];
                                if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){
                                  $empid='ALL';
                                    $_REQUEST['empid']='ALL';
                                    $cond='';
                                    $cond2="WHERE x.status='1'  ";
                                    $search='&empid='.$empid;
                                }
                                else{
                                  $empid=$id;
                                  $_REQUEST['empid']=$_SESSION['ERP_SESS_ID'];
                                  $cond="AND x.createdby_id='$empid' ";
                                  $cond2="WHERE x.status='1' and  x.createdby_id='$empid' ";
                                  $search='&empid='.$empid; 
                                }
                                $start_date=date('Y-m-01');
                                $end_date=date('Y-m-d');
                               $cond.=" and z.`new_follow_date` between '$start_date' and '$end_date' ";
                              $cond2.=" and z.`new_follow_date` between '$start_date' and '$end_date' "; 
                              $search.='&from_date='.$start_date.'&to_date='.$end_date;
                             }

                            ?>
                                
                </span>  
				
			<form name="form" method="get" class="forms-sample">							
				<div class="col-lg-12">
                   
				   <div class="col-lg-4">	
					<div class="form-group">
                      <label for="empid">Employee Name</label>	
                        <select name="empid" id="empid" class="form-control" required>									
                            <option selected value="">Select Employee</option>
                            <?php if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){  ?>
                            <option  value="ALL" <?php if($_REQUEST['empid']=='ALL'){ echo 'selected';}?>>ALL</option>
                        <?php } ?>
                             <?php
                                    $eq = "SELECT *,x.id FROM `mstr_emp` x INNER JOIN crmwtp_enquiry y ON x.id=y.createdby_id WHERE x.`status`='1' group by y.createdby_id order by `fullname` ASC";
                                    $efq=mysqli_query($con,$eq); 

                                    while ($egq = mysqli_fetch_object($efq))
                                            { 
                                                $select='';
                                                if($egq->id==$_REQUEST['empid']){
                                                    $select='selected';
                                                }
                                        echo '<option value="'. $egq->id . '"'.$select.'>' . $egq->fullname .'('.$egq->designation.')</option>';
                                            }                                           
                                            ?>
                           	
                            					
                                     </select>
                                     <!-- //Manipulate Block END -->
                    </div>
					</div>
                    <div class="col-lg-3">   
                        <div class="form-group"> 
                            <label for="date">From Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                <input type="text" class="form-control" name="from_date" id="from_date"  placeholder="Select Date" value="<?php echo ($_REQUEST['from_date'])?$_REQUEST['from_date']:date('Y-m-01');?>" autocomplete="off">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>
                    </div>
                   <div class="col-lg-3">   
                        <div class="form-group"> 
                            <label for="date">To Date</label>
                            <div class='input-group date' id='datetimepicker2'>
                                <input type="text" class="form-control" name="to_date" id="to_date"  placeholder="Select Date" value="<?php echo ($_REQUEST['to_date'])?$_REQUEST['to_date']:date('Y-m-d');?>" autocomplete="off">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>
                    </div>
					<input type="hidden" name="colname" value="<?php echo $colname;?>">
          <input type="hidden" name="p_name" value="<?php echo $p_name;?>">
					
					<input type="submit" id="search" value="Get Details" class="btn btn-success btn-xs" style="margin-top:23px;">
												 
				</div>
			</form>	
<?php 
/*if(isset($_REQUEST['empid'])) // Show only if `search` is made
{
   */ 
  if($p_name=='followup'){ $fbtn='btn btn-default btn-md active';}else{$fbtn='btn btn-info btn-xs';}
  if($p_name=='follwupsc'){ $fsbtn='btn btn-default btn-md active';}else{$fsbtn='btn btn-success btn-xs';}
  if($p_name=='notfollwup'){ $nfbtn='btn btn-default btn-md active';}else{$nfbtn='btn btn-danger btn-xs';}
 ?>
    <div class="col-lg-12" style="margin-top: 25px;">

                    <div class="panel panel-default">

                        <div class="panel-heading">

                                <span> &nbsp;
                                    <a href="?colname=status&p_name=followup&empid=<?php echo $empid;?>&from_date=<?php echo $start_date;?>&to_date=<?php echo $end_date;?>"><input type='button' value='Followup' class="<?php echo $fbtn; ?>"></a>
                                     <a href="?colname=status&p_name=notfollwup&empid=<?php echo $empid;?>&from_date=<?php echo $start_date;?>&to_date=<?php echo $end_date;?>"><input type='button' value='Not Followup' class="<?php echo $nfbtn; ?>"></a>
                                     <a href="?colname=status&p_name=follwupsc&empid=<?php echo $empid;?>&from_date=<?php echo $start_date;?>&to_date=<?php echo $end_date;?>" ><input type='button' value='Followup Schedule' class="<?php echo $fsbtn; ?>"></a>
                                </span>

                                <span style="float:right;">

                            <!--    <form name='search' method='get'>

                                    <input type='text' name='p_name' placeholder='Search' autocomplete='off' title="Search Employee Name or Created Date or Follow Up Date or Customer Name or Status" style="width:150px;" required>

                                    <input type='submit' value='Search' class="btn btn-success btn-xs">

                                </form> -->

                                <form  name='search' method='get'>

                                    <select name='colname' id="colname" required style="width:150px;height: 23.5px;">
                                        <option value="">--Select--</option> 
                                        <option value="product">Product</option>
                                        <option value="product_category">Product Category</option>
                                        <option value="stage">Stage</option>
                                        <option value="state">State</option>
                                        <option value="dist">Dist</option>
                                        <option value="date">Date</option>
                                        <option value="source">Source</option>
                                        <option value="status" selected="">Status</option>
                                       
                                    </select>
                                    <span id="search_list">
                                      <input type='text' name='p_name' placeholder='Search' autocomplete='off' style="width:150px;" readonly="" required>  
                                    </span>
                                    
                                    <input type="hidden" name="empid" value="<?php echo $empid;?>">
                                    <input type="hidden" name="from_date" value="<?php echo $start_date;?>">
                                    <input type="hidden" name="to_date" value="<?php echo $end_date;?>">
                                    
                                    <input type='submit' value='Search' class="btn btn-success btn-xs">

                                </form>

                                </span>

                            <?php if(isset($_GET['p_name']))    { // Show Only if Search Action Performed ?>

                                <span style="float:right; padding-right:10px;">

                                    <button onClick='javascript:location.href="followup_report.php"' class="btn btn-primary btn-xs">Refresh</button>

                                </span>

                            <?php } ?>

                            </div>

                            <!-- panel heading ends-->

                            <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-striped">

                                        <thead> 

                                            <tr> 

                                                <th>#</th>
                                                <th><?php if($p_name=='followup'){ ?> Followup Date <?php }else{ ?> Schedule Date <?php } ?></th>
                                                <th>Followup By</th>
                                                <th>Customer Name</th>
                                                <th>Contact Person</th>
                                                <th>Number</th>
                                                <!-- <th>Email</th> -->
                                                <th>State</th>
                                                <th>District</th>
                                                <th>Segment</th>
                                                <!-- <th>Product</th> -->
                                                <th>Stage</th>
                                                <!-- <th>Source</th> -->
                                                <th>Enquiry Status</th>
                                                <th>Operations</th> 

                                            </tr> 

                                        </thead>

                                        <tbody>

                                            

<?php 

// pagination

    if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){ 
  $query = mysqli_query($con , "SELECT COUNT(*) as num FROM  (SELECT COUNT(*) as num from crmwtp_enquiry x  INNER JOIN crmwtp_enquiry_updates z ON z.enquiry_id=x.id INNER JOIN crmwtp_enquiry_prdcts y ON x.unique_id=y.unique_id  where x.`status` ='1' $cond group by z.`enquiry_id`) x");

  }

  else{
      $id= $_SESSION['ERP_SESS_ID'];

      $query = mysqli_query($con , "SELECT COUNT(*) as num FROM (SELECT COUNT(*) as num from crmwtp_enquiry x  INNER JOIN crmwtp_enquiry_updates z ON z.enquiry_id=x.id  INNER JOIN crmwtp_enquiry_prdcts y ON x.unique_id=y.unique_id where x.`status` ='1' $cond group by z.`enquiry_id`) x");

  }



$pages = mysqli_fetch_array($query);

 $pages = $pages['num'];

$limit = 30;

 if (isset($_GET['page']))

  {

    $page = $_GET['page'];

  } else {

    $page = 0;

  }

  if($page) 

        $start = ($page - 1) * $limit;

    else

        $start = 0;

    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.

    $prev = $page - 1;                          // Previous page is page - 1


    $first_number = $prev+1;                    // Mid Portion 

    $showing_limit = $first_number+2;           // Pagination

    
    $next = $showing_limit + 1;                 // Next page is page + 1

    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)

    {   

        $pagination .= "<div class=\"pagination\">";

        // Previous button

        if ($page > 1) 

        {

            $pagination.= "<a href=\"?page=1$search\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link

            $pagination.= "<a href=\"?page=$prev$search\">« Previous</a> &nbsp;&nbsp;&nbsp;";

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

                  $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

                }

             }

        else

          {

                 for($i = $first_number; $i <= $showing_limit; $i++)

             

                {

                 $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

                }

          }

        

        // Next button

        if ($page < $last_number)

             {

            $pagination.= "<a href=\"?page=$next$search\">Next »</a> &nbsp;&nbsp;&nbsp;";

            $pagination.= "<a href=\"?page=$lastpage$search\">Last »|</a>";

             }

        else

           {

            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";

            $pagination.= "<span class=\"disabled\">Last »|</span>";

           }

       $pagination.= "</div>\n";       

    }

$dte = date('Y-m-d');

                  if($p_name=='followup')
                  {
                    $order_by='ORDER BY z.`created_on` DESC';
                  }
                  else{
                    $order_by='ORDER BY x.`follow_date` DESC';
                  }
                
                   if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){  // For Super Admin
                $result = mysqli_query($con,"SELECT x.*,z.new_follow_date FROM `crmwtp_enquiry` x  INNER JOIN crmwtp_enquiry_updates z ON z.enquiry_id=x.id LEFT JOIN crmwtp_enquiry_prdcts y ON x.unique_id=y.unique_id $cond2 group by z.`enquiry_id` $order_by limit $start,$limit ");

                  } 

                  else {

                    $result = mysqli_query($con,"SELECT x.*,z.new_follow_date FROM `crmwtp_enquiry` x INNER JOIN crmwtp_enquiry_updates z ON z.enquiry_id=x.id LEFT JOIN crmwtp_enquiry_prdcts y ON x.unique_id=y.unique_id $cond2 group by z.`enquiry_id` $order_by limit $start,$limit");

                  }
                   


                  

                    $total_results = mysqli_num_rows($result);

        

                    if($total_results == 0) // Set For Record Not Found 

                        {

                            $Error_message="NO RECORDS FOUND.";

                        }



                        $i=1;

                    while($fetch=mysqli_fetch_object($result))

                        {
                           $result2 = mysqli_query($con,"SELECT x.* FROM `crmwtp_enquiry_delays` x WHERE x.enquiry_id='$fetch->id'  ORDER BY x.`id` DESC");
                           $fetch2=mysqli_fetch_object($result2);
                           $cond4='';
                           if($start_date!='' and $end_date!='')
                           {
                            $cond4=" and DATE(created_on)  between '$start_date' and '$end_date' ";
                           }
                           $result3 = mysqli_query($con, "SELECT * FROM `crmwtp_enquiry_updates` WHERE `status` = '1' AND `enquiry_id` =". $fetch->id." $cond4  ORDER BY `id` DESC LIMIT 1");
                           $fetch3=mysqli_fetch_object($result3);

                            $uid = $fetch->unique_id;
                        //print_r($fetch) ;exit();
                            $produts='';
                            $subproduts='';
                            $sql_prd="SELECT x.*,y.`prdct_name`,z.`sub_prdct_nme`,a.`model_name`,a.`price`  FROM `crmwtp_enquiry_prdcts` x,`crmwtp_prdct_ctg` y,`crmwtp_subprdct` z,`crmwtp_product_details` a WHERE x.`prdct_id`=y.`id` AND x.`sub_prdct_id`=z.`id` AND x.`model_id`=a.`id` AND x.`unique_id`=".$uid." AND x.`status`='1' group by x.`prdct_id` ";
                            $res_prd = mysqli_query($con, $sql_prd);
                            while($fetch_prd = mysqli_fetch_object($res_prd)) {
                                $produts.=$fetch_prd->prdct_name.'<br>';
                                $subproduts.=$fetch_prd->sub_prdct_nme.'<br>';
                            }



                ?>
                <?php $d = $fetch->follow_date;
                                                if($d < $dte){
                                                    ?>

                                        <tr style="color: red;font-weight: bold;"> 
                                        <?php } else {?>

                                            <tr>
                                            <?php } ?>

                                                    <td><?php echo $i+$start; ?></td> 
                                                    <td><?php 
                                                    if($p_name=='followup'){
                                                      $dt=new DateTime($fetch3->created_on);
                                                    }
                                                    else{
                                                      $dt=new DateTime($fetch->follow_date);
                                                    }
                                                    
                                                    echo $dt->format('Y-m-d'); ?></td> 

                                                    <td><?php echo getUserName($con,$fetch->createdby_id);  ?></td>
                                                    <td><?php echo $fetch->com_name;  ?></td>
                                                    <td><?php echo $fetch->custmr_name;  ?></td>
                                                    <td><?php echo $fetch->mob_no; ?></td>
                                                    <!-- <td><?php //echo $fetch->email_id; ?></td> -->

                                                    <td><?php echo getStateName($con,$fetch->state_id);  ?></td>
                                                    <td><?php echo getDistName($con,$fetch->district_id); ?></td>


                                                    <td><?php echo $produts; ?></td> 

                                                   <!--  <td> <?php //echo $subproduts; ?></td> -->
                                                    <td> <?php echo $fetch->sls_stg; ?></td>
                                                    <!-- <td> <?php //echo $fetch->portal_name; ?></td> -->
                                                     <td> <?php echo getStatus($con,$fetch->enqry_status); ?></td>



                                                <td>

                                                    <div class="dropdown2">
                                                    <button class="btn btn-primary dropbtn" onclick="myFunction(<?php echo $i ?>);" type="button">Action
                                                    <span class="caret"></span></button>
                                                    <div id="myDropdown<?php echo $i ?>" class="dropdown-content">
                                                      <a href="viewenqry.php?id=<?php echo $fetch->id; ?>" ><b>View</b></a>
                                                     
                                                      
                                                       <a id="follow_up<?php echo $fetch->id; ?>"><strong>Follow Up</strong></a>
                                                       
                                                    </div>
                                                  </div>


                                                </td> 

                                        </tr> 
                                             








<script>

// This Script is Dynamic Hide/Show for "Message Box" Table.

$(document).ready(function(){

    $("#showdetail<?php echo $fetch->id; ?>").hide();

    
  $("#follow_up<?php echo $fetch->id; ?>").click(function(){

        $("#showdetail<?php echo $fetch->id; ?>").show();

    });
   

    $("#cmessage<?php echo $fetch->id; ?>").click(function(){

        $("#showdetail<?php echo $fetch->id; ?>").hide();

    });

});

</script>

        <tr> 

                                            <td colspan='12'>

                                                <table class="table table-striped" id="showdetail<?php echo $fetch->id; ?>" border='5' bordercolor="darkred">


                                                <tr> 

                                                <th>#</th>
                                                <th>Creation Date</th> 

                                                <th>Message</th> 

                                                <th>Follow Up Date</th>

                

                                        

                                                <th><button id="cmessage<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>

                                                </th>

                                                </tr>

<?php       

$qry_chat = mysqli_query($con, "SELECT * FROM `crmwtp_enquiry_updates` WHERE `status` = '1' AND `enquiry_id` =". $fetch->id." ORDER BY `id` DESC");

                            

$p = 1;

    while($fch_chat = mysqli_fetch_object($qry_chat))

        {
          $style='';
          if($start_date<$fch_chat->created_on and $fch_chat->created_on < $end_date)
          {
            $style='font-weight:bold;';
          }
          if($p_name=='notfollwup' and $fch_chat->new_follow_date ==$fetch2->delay_date){
            $style.='color:red;';
          }
?>   

                                                 <tr style="<?php echo $style; ?>" > 

                                                <td><?php echo $p; ?></td> 
                                                <td ><?php echo $fch_chat->created_on; ?></td>

                                                <td ><?php echo $fch_chat->follow_msg; ?></td>

                                                <td><?php echo $fch_chat->new_follow_date; ?></td>

                                                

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

  echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";

    }

?>

                                        </tbody>

                                    </table>

<?php 

//Displaying Pagination. 



   echo $pagination;


?>

                                 </div>

                                <!-- /.table-responsive -->

                                

                            </div>

                            <!-- panel body ends-->



                     </div>



                </div>
            <?php //} ?>
				

                                <!-- /.table-responsive -->
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php 
        require_once('../footer.php');
        function getStateName($con,$stateid)
        {
            $sql="Select * from `crmwtp_state`  WHERE `status`='1' and  `id`=".$stateid;
            $res = mysqli_query($con , $sql);
            $row=mysqli_fetch_object($res);
            return $row->sname;
         
        }
        function getDistName($con,$distid)
        {
            $sql="Select * from `crmwtp_district`  WHERE `status`='1' and  `id`=".$distid;
            $res = mysqli_query($con , $sql);
            $row=mysqli_fetch_object($res);
            return $row->distname;
         
        }
        function getUserName($con,$cretdid)
        {
            $sql="Select * from `mstr_emp`  WHERE `status`='1' and  `id`=".$cretdid;
            $res = mysqli_query($con , $sql);
            $row=mysqli_fetch_object($res);
            return $row->fullname;
         
        }
         function getStatus($con,$status)
        {
            $sql="Select * from `mstr_status`  WHERE `status`='1' and  `id`=".$status;
            $res = mysqli_query($con , $sql);
            $row=mysqli_fetch_object($res);
            return $row->sname;
         
        }
        ?>
        </div>
        <!-- /#wrapper -->

       <script type="text/javascript">
        $(document).ready(function(){
           getStatus();
        });
   
     $("#colname").change(function() { 
        getStatus();
        
    });
     function getStatus()
     {
        var sub = $('#colname').val();
        //alert(sub);
        if(sub != "") {
          $.ajax({
            url:"get_searchdata.php",
            data:{su_id:sub},
            type:'POST',
            beforeSend: function() {
                 $('#search_list').html('Loading...');
              },
            success:function(response) {
              var resp = $.trim(response);
              $("#search_list").html(resp);
               if(sub=='date'){
              $('#p_name').datetimepicker({format:'YYYY-MM-DD'});
              }
             
            }
          });
        } 
     }
</script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
