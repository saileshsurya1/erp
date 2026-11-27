<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>


<?php                                                   //Approval Update
if(isset($_POST['addapproval'])){
    

 $req_id = $_POST['req_id'];

 $remark = mysqli_real_escape_string($con, $_POST['remark']);
	 
$superadminID = array("1","12","42"); // Setting Up the user id's for Super Admins.
  if (in_array($_SESSION['ERP_SESS_ID'], $superadminID))  
   
   {
$sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET sa_app = '2', sa_remark = '$remark' WHERE req_id='$req_id'");
   }
	
$tlsID = array("2","8","16","19","24","82","89","171","175"); // Setting Up the user id's for Team Leads.
  if (in_array($_SESSION['ERP_SESS_ID'], $tlsID)) 
   {
$sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET tl_app = '1', tl_remark = '$remark' WHERE req_id='$req_id'");
   }
	
$hrID = array("24","335"); // Setting Up the user id's for HR.
  if (in_array($_SESSION['ERP_SESS_ID'], $hrID)) {
    $bank_name = mysqli_real_escape_string($con, $_POST['bank_name']);
    $cheque_no = mysqli_real_escape_string($con, $_POST['cheque_no']);
		$approved_amount= $_POST['approved_amount'];
    $emi= $_POST['emi'];
    $tenure = $_POST['month'];
    $start_month = $_POST['start_month'];
    $end_month=$_POST['end_month'];
   
$sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET hr_app = '3' , hr_remark = '$remark' WHERE req_id='$req_id'");
        
        if($sql)
        {
            
            $insertbankdetails = mysqli_query($con, "INSERT INTO hr_advanceloan_cheque_details (req_id, bank_name,approved_amount, emi, tenure, cheque_no , start_month, end_month ,status) VALUES ('$req_id', '$bank_name', '$approved_amount', '$emi', '$tenure', '$cheque_no', '$start_month', '$end_month' , '1')");
        }
       
   }
	
IF($_SESSION['ERP_SESS_ID'] == '43')// Setting Up the user id's for Finance Head.
   {
$sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET f_app = '4' , f_remark = '$remark' WHERE req_id='$req_id'");
   }
	
	
if($sql){
	
$msg="Approval Added Successfully ";

}

else{$msg="Sorry couldn't Added Successfully ";
}

}
                                                                      //Approval Update End
?>  






<?php //Rejection Update--------------------------------------------------------------------
if(isset($_POST['addrejection'])){
    

 $req_id = $_POST['req_id'];

 $remark = mysqli_real_escape_string($con, $_POST['remark']);
      
    
$superadminID = array("1","12","42"); // Setting Up the user id's for Super Admins.
  if (in_array($_SESSION['ERP_SESS_ID'], $superadminID)) //ID'S FOR SUPER ADMIN CHK
   {
$sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET sa_app = '5' , sa_remark = '$remark' WHERE req_id='$req_id'");
   }
$tlsID = array("2","8","16","19","335","82","89","171","175"); // Setting Up the user id's for Team Leads.
   if (in_array($_SESSION['ERP_SESS_ID'], $tlsID)) //ID'S FOR TL CHK
   {
$sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET tl_app = '5' , tl_remark = '$remark' WHERE req_id='$req_id'");
   }
$hrID = array("335"); // Setting Up the user id's for HR.
    if (in_array($_SESSION['ERP_SESS_ID'], $hrID)) //ID'S FOR HR CHK
   {
$sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET hr_app = '5' , hr_remark = '$remark' WHERE req_id='$req_id'");
   }
IF($_SESSION['ERP_SESS_ID'] == '43')// Setting Up the user id's for Finance Head.
   {
$sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET f_app = '5' , f_remark = '$remark' WHERE req_id='$req_id'");
   }
if($sql){
	
$msg="Rejection of Approval Added Successfully ";

}
else{$msg="Sorry couldn't Added Successfully ";
}

}

?>

<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage Advance Loan Request: Suryam Group</title>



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
	<!-- CDN for Calculation-->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
        <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

<!--------------------------Script for emi calculation-------------------------------------------------->	
<script>
            

function monthDiff(d1, d2) {
    var months;
    months = (d2.getFullYear() - d1.getFullYear()) * 12;
    months -= d1.getMonth();
    months += d2.getMonth();
    return months <= 0 ? 0 : months;
}

function cal() {
d1 = new Date($( "#datepicker1" ).val());
d2 = new Date($( "#datepicker2").val());
    var months= monthDiff(d1, d2);
    
    var emi= ($( "#l_amount" ).val())/months;
	
     $("#emi").val(emi.toFixed());
     $("#month").val(months);

    
}
</script>

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock----------------------------------------------------------------->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>
<!-- For Adding Name Field with Search-->
<script type="text/javascript">
    $(function () {
        $("#cltrackselect").change(function () {
            if ($(this).val() !== "") {
                $("#cltrckfname").show();
            } else {
                $("#cltrckfname").hide();
            }
        });
    });                                       
</script>

</head>

<body>

	<div id="wrapper">

   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../header.php'); // include Header Portion ?>
                                                                                       
               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>

        <div id="page-wrapper">

        	<div class="row">

                    <div class="col-lg-12">
<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                        <h4 class="page-header">Manage Advance Loan Request</h4> 
<?php echo $_SESSION['ERP_SESS_ID'];?>
                    </div>

                    <!-- /.col-lg-12 -->

                    <div class="row">

                    	<div class="col-lg-12">

                        <div class="panel panel-default">

<div class="panel-heading" style="height:70px;">

<div class="col-lg-12">
<div class="col-lg-3">
<span><button onClick='javascript:location.href="advanceloanrequest.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Request for Advance Loan</button>

								</span>
</div>		
<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">

<div class="col-lg-12">
	<!--Search Bar Design-------------------------------------------------------------------------->
    <form name='search' method='get'>
<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
    
            <select name='colname' class="form-control" id="cltrackselect">
                <option value="">--Select--</option>
                
                <option value="fullname">Name</option>
                <option value="organisation">Organisation</option>
                <option value="dept_name">Department</option>
                <option value="lname">Location</option>
				<option value="l_amount">Loan Amount</option>
                
                
            </select>
</div>		
<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" id="cltrckfname" style="display:none;">
            <input type='text' name='fname' id="fname" class="form-control" placeholder='Search' autocomplete='off'>
</div>

        
        <div style=":right;">
            <input name="submitdt" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/>
        </div>
        

<?php if(isset($_GET['colname']) || isset($_GET['fname']))	{ ?>

        <span>
        <button onClick='javascript:location.href="mngadvloanapply.php"' class="btn btn-primary btn-xs">Refresh</button>
        </span>

    <?php } ?>
		</form>
</div>
        
        
        

</div></div>

							</div>

							<!-- panel heading ends-->
<!-- panel body starts--><div class="panel-body">

 <!-- panel Navigation--><ul class="nav nav-tabs" style="margin:10px;">
							
 <?php //--------------------------------Section for panel navigation----------------------------------
							
							
		                                  $adminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","427"); // Setting Up the user id's who gonna access this.
		                                  if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
		                             { ?>
                                    <li class="active"><a href="#all" data-toggle="tab"><b>All</b></a>
                                    </li>
                                    <?php } ?>
                                    <li class="<?php if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
		                                { echo '';}else{echo 'active';} ?>"><a href="#my_request" data-toggle="tab"><b>My Request</b></a>
                                    </li>
                        <li><a href="#pendings" data-toggle="tab"><b>Pendings</b></a>
                                    </li>
                                    
                                </ul>

                                
        <!-- Tab panes --><div class="tab-content" style="margin:10px;">
                                    <div class="tab-pane fade in active" id="all">
                                        
                                        
                                        
                                        
                                        
                                        <!-- All tabs table start--><?php
                                     if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
		                           { ?>





<!-- All data table panel start--><div class="tab-pane fade in active" id="all">
								 <div class="table-responsive">

								 	<table class="table table-striped" id="all_request_table">

								 		<thead> 

											<tr> 

												<th>#</th>

												<th>Name</th>

												<th>DOJ</th>

												<th>Organisation</th>

												<th>Department</th>

												<th>Location</th>

												<th>Salary</th> 
                                                
                                                <th>Requested Amount</th> 

                                                <th>Approved Amount</th>
                                                
                                                <th>Status</th> 
                                                
                                                <th>Operations</th> 

											</tr> 

										</thead> 

										 <tbody>

										 	

<?php 

// ----------------------------------------All Task Table pagination

   $adminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","427");                      //ADMIN's ids
   if (in_array($_SESSION['ERP_SESS_ID'], $adminID))
      {
          $tlID = array("2","8","16","19","24","82","89","171","175");                                                  //Team Lead's ID                
   if (in_array($_SESSION['ERP_SESS_ID'], $tlID))                                  
          {
			     $session_id = $_SESSION['ERP_SESS_ID'];
       
                     $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
                     $res = mysqli_fetch_object($qry);
                     $a = $res->mstr_ref_id;
                      if($a == 0){
                           $result = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `emp_name`='$session_id'");
                           $deptfetch=mysqli_fetch_object($result);
			                     }  
			           else {
          
                            $result = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `ref_id`='$a'");
                            $deptfetch=mysqli_fetch_object($result);
	
   
                              }
                          $dept=$deptfetch->department_id;

                $query = mysqli_query($con , "SELECT COUNT(*) as num from `hr_advanceloan_request` WHERE department_id='$dept' ORDER BY id DESC");

        $pages = mysqli_fetch_array($query);
          }
          else{                                    
              
          $query = mysqli_query($con , "SELECT COUNT(*) as num from `hr_advanceloan_request`ORDER BY id DESC ");

          $pages = mysqli_fetch_array($query);
          }
      }
 
   
$pages = $pages['num'];

$limit = 5;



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

	

    $next = $showing_limit + 1;            		// Next page is page + 1

	

    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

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
//Pagination Ends.
//----------------------------------------------------Code for Search Bar.-------------------------------------------------------
//Code for Search Bar.
if(isset($_GET['submitdt'])) // For Search 
        {	 if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection					
                  if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection					
                  
                  $whr="";			  		
                  if(isset($select) && $select!== "" && isset($field_name) && $field_name!== ""){$whr .= "AND `$select` LIKE '%$field_name%' ";}
                  
                  			 
										  $tlID = array("2","8","16","19","24","82","89","171","175");     //Team Lead's ids
 
                    if (in_array($_SESSION['ERP_SESS_ID'], $tlID))
                       {
                       $dept=$deptfetch->department_id;
                 
                         $query = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND x.department_id='$dept'". $whr ." order by id desc");
                 
                       }
                  
                    else {
                 
                           $query = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND x.status='1' ". $whr ." order by id desc");
                 
                          }}
				  else // For Normal				  
                  {	
				   $tlID = array("2","8","16","19","82","89","171","175");     //Team Lead's ids
 
                    if (in_array($_SESSION['ERP_SESS_ID'], $tlID))
                       {
                       $dept=$deptfetch->department_id;
                 
                         $query = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND x.department_id='$dept' ORDER BY id DESC  limit $start,$limit");
                 
                       }
                  
                    else {
                 
                           $query = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND x.status='1' ORDER BY id DESC  limit $start,$limit");
                 
                          }
                  } 
				 
//Search Query Starts Ends       
                                         
 


					$total_results = mysqli_num_rows($query);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message1="NO RECORDS FOUND.";

						}



						$i=$start;

				    while($fetch1=mysqli_fetch_object($query))

					    {

				?>

	                                    <tr> 

												<td><?php echo $i; ?></td> 

												<td><?php echo $fetch1->fullname;  ?></td>

												<td><?php echo $fetch1->doj;  ?></td> 
                                            
                                                <td><?php echo $fetch1->organisation;  ?></td>
                                            
                                                 <td><?php echo $fetch1->dept_name;  ?></td>
                                            
                                                 <td><?php echo $fetch1->lname;  ?></td> 
                                            
                                                 <td>&#8377;<?php echo $fetch1->salary;  ?></td> 

												<td>&#8377; <?php echo $fetch1->l_amount;  ?></td>
                                                <td><?php 
					$req_id1= $fetch1->req_id;
					$reqidexist1 = mysqli_query($con, "SELECT req_id FROM hr_advanceloan_cheque_details WHERE req_id = '$req_id1' ");
					if(mysqli_num_rows($reqidexist1)>0)
					{
					
                      $approvedamountqry1 = mysqli_query($con , "SELECT approved_amount  FROM `hr_advanceloan_cheque_details`  WHERE req_id = '$req_id1'");

                           $appamountfetch1=mysqli_fetch_object($approvedamountqry1);
                           ?>
                              <?php if($appamountfetch1->approved_amount){echo $appamountfetch1->approved_amount;}else{echo'n/a';}}else{echo'n/a';}?></td>

												<td><?php if( $fetch1->tl_app == '0' && $fetch1->status == '1') { echo 'Pending';}
                                                if( $fetch1->tl_app == '1' && $fetch1->sa_app == '0') { echo 'Passed';}
                                                if( $fetch1->sa_app == '2' && $fetch1->hr_app== '0') { echo 'SA Passed';}
                                                if( $fetch1->hr_app == '3' && $fetch1->f_app== '0') { echo 'HR Passed';}
                                                if( $fetch1->f_app == '4' && $fetch1->status== '1') { echo 'Raised';}
                                                if( $fetch1->tl_app == '5') { echo 'TL Reject';}
                                                if( $fetch1->sa_app == '5') { echo 'SA Reject';}
                                                if( $fetch1->hr_app == '5') { echo 'HR Reject';}
                                                if( $fetch1->f_app == '5') { echo 'Finance Reject';}?></td>

												

												<td><a href="viewadvanceloan.php?id=<?php echo $fetch1->req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    
												    
												</td>
                                                                              
										</tr> 

<?php $i++; } ?>

<?php // Error Message For Record Not Found.

  if(isset($Error_message1))

    {

  echo "<tr align='center'><td colspan='12'> $Error_message1</td></tr>";

    }

?>
											 
                                        </tbody>

                                    </table>

<?php 

//Displaying Pagination. 

 if(!isset($_GET['name_id']))

    {

   echo $pagination;

    } 

?>
                                 </div><!-- /.table-responsive -->
								 </div><?php } ?><!-- /.All Task Panel-->
                         </div>
                                  
                        
                        
                        
                        
<!-- Starting of My Request Table --> <div class="tab-pane fade <?php
                                     if (!in_array($_SESSION['ERP_SESS_ID'], $adminID))  
		                                { echo 'in active';} ?>" id="my_request">
                                        <div class="table-responsive">

								 	<table class="table table-striped" id="my_request_table">

								 		<thead> 

											<tr> 

												<th>#</th>

												<th>Name</th>

												<th>DOJ</th>

												<th>Organisation</th>

												<th>Department</th>

												<th>Location</th>

												<th>Salary</th> 
                                                
                                                <th>Requested Amount</th> 
                                                <th>Approved Amount</th>
                                                
                                                <th>Status</th> 
                                                <th>Operations</th> 

											</tr> 

										</thead> 

										 <tbody>

										 	

<?php 

// pagination

//$emplyID = array("1", "2", "24", "219","6");
 

$name_id = $_SESSION['ERP_SESS_ID'];

$query = mysqli_query($con , "SELECT COUNT(*) as num from `hr_advanceloan_request` where fullname_id='$name_id'");

$pages = mysqli_fetch_array($query);

$pages = $pages['num'];





$limit = 5;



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

	

    $next = $showing_limit + 1;            		// Next page is page + 1

	

    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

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
//Pagination End
//--------------------------------------------------------------------------------------------------------Code for Search Bar.
if(isset($_GET['submitdt'])) // For Search 
        {	 if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection					
                  if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection					
                  
                  $whr="";			  		
                  if(isset($select) && $select!== "" && isset($field_name) && $field_name!== ""){$whr .= "AND `$select` LIKE '%$field_name%' ";}
                  
                  			 
										  $session_id = $_SESSION['ERP_SESS_ID'];
       
                         
			   	$result = mysqli_query($con,"SELECT x.*, y.fullname, z.lname, k.dept_name,l.organisation FROM `hr_advanceloan_request` x, `mstr_emp` y, `hr_location` z, `hr_department` k, `prj_organisation` l WHERE x.`fullname_id`=y.`id` AND x.`location_id`=z.`id` AND x.`department_id`=k.`id` AND x.`org_id`=l.`id` AND x.fullname_id = '$session_id' ". $whr ." order by id desc");}
				  else // For Normal				  
                  {	
				    $session_id = $_SESSION['ERP_SESS_ID'];
       
                         
			   	$result = mysqli_query($con,"SELECT x.*, y.fullname, z.lname, k.dept_name,l.organisation FROM `hr_advanceloan_request` x, `mstr_emp` y, `hr_location` z, `hr_department` k, `prj_organisation` l WHERE x.`fullname_id`=y.`id` AND x.`location_id`=z.`id` AND x.`department_id`=k.`id` AND x.`org_id`=l.`id` AND x.fullname_id = '$session_id' ORDER BY id DESC  limit $start,$limit");
                  }
                           
       
			

					$total_results = mysqli_num_rows($result);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message2="NO RECORDS FOUND.";

						}



						$i=$start;

				    while($fetch=mysqli_fetch_object($result))

					    {

				?>

	                                    <tr> 

												<td><?php echo $i; ?></td> 

												<td><?php echo $fetch->fullname; ?></td>

												<td><?php echo $fetch->doj;  ?></td> 
                                            
                                                <td><?php echo $fetch->organisation;  ?></td>
                                            
                                                 <td><?php echo $fetch->dept_name;  ?></td>
                                            
                                                 <td><?php echo $fetch->lname;  ?></td> 
                                            
                                                 <td>&#8377;<?php echo $fetch->salary;  ?></td> 

												<td>&#8377; <?php echo $fetch->l_amount;  ?></td>
                                                <td><?php 
					$req_id2= $fetch->req_id;
					$reqidexist2 = mysqli_query($con, "SELECT req_id FROM hr_advanceloan_cheque_details WHERE req_id = '$req_id2' ");
					if(mysqli_num_rows($reqidexist2)>0)
					{
					
                      $approvedamountqry2 = mysqli_query($con , "SELECT approved_amount  FROM `hr_advanceloan_cheque_details`  WHERE req_id = '$req_id2'");

                           $appamountfetch2=mysqli_fetch_object($approvedamountqry2);
                           ?>
                              <?php if($appamountfetch2->approved_amount){echo $appamountfetch2->approved_amount;}else{echo'n/a';}}else{echo'n/a';}?></td>

												<td><?php if( $fetch->tl_app == '0' && $fetch->status == '1') { echo 'Pending';}
                                                if( $fetch->tl_app == '1' && $fetch->sa_app == '0') { echo 'Passed';}
                                                if( $fetch->sa_app == '2' && $fetch->hr_app== '0') { echo 'SA Passed';}
                                                if( $fetch->hr_app == '3' && $fetch->f_app== '0') { echo 'HR Passed';}
                                                if( $fetch->f_app == '4' && $fetch->status== '1') { echo 'Raised';}
                                                if( $fetch->tl_app == '5') { echo 'TL Reject';}
                                                if( $fetch->sa_app == '5') { echo 'SA Reject';}
                                                if( $fetch->hr_app == '5') { echo 'HR Reject';}
                                                if( $fetch->f_app == '5') { echo 'Finance Reject';}?></td>

												

												<td><a href="viewadvanceloan.php?id=<?php echo $fetch->req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    <?php if($fetch->tl_app == '0'){?>
													
													<a href="advanceloanrequest.php?id=<?php echo $fetch->req_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                    <?php }?>

												    
												</td>

										</tr> 

<?php $i++; } ?>

<?php // Error Message For Record Not Found.

  if(isset($Error_message2))

    {

  echo "<tr align='center'><td colspan='12'> $Error_message2 </td></tr>";

    }

	?>

                                        </tbody>

                                    </table>

<?php 

//Displaying Pagination. 

 if(!isset($_GET['name_id']))

    {

   echo $pagination;

    } 

?>
                                 </div><!-- /.table-responsive -->
                                </div><!-- Ending of My Request Table -->
                        
                        
                        
                        
                        
                        
<!--------------------------------------- Starting of pending table panel ---------------------------------------------------------------------->  
						
						
						
						<div class="tab-pane fade" id="pendings">
                               <div class="table-responsive">

								 	<table class="table table-striped" id="pending_request_table">

								 		<thead> 

											<tr> 

												<th>#</th>

												<th>Name</th>

												<th>DOJ</th>

												<th>Organisation</th>

												<th>Department</th>

												<th>Location</th>

												<th>Salary</th> 
                                                
                                                <th>Requested Amount</th> 
                                                <th>Approved Amount</th>
                                                <th>Status</th> 
                                                <th>Operations</th> 

											</tr> 

										</thead> 

										 <tbody>

<?php 

// --------------------------------------------------------------pagination of Pending Table-----------------------
											 //Condition for Admin's Pending
											
                    $adminid = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","427");               //Admin's ID.
                    $fullname_id = $_SESSION['ERP_SESS_ID'];
                    if(in_array($_SESSION['ERP_SESS_ID'], $adminid))
                        {                     
                          //Condition for TL's Pending  
				    $tlsID = array("2","8","16","19","82","89","171","175"); // Setting Up the user id's for Team Leads.
                             if (in_array($_SESSION['ERP_SESS_ID'], $tlsID)) 
                           
                                {
                                       $dept=$deptfetch->department_id;

                                       $result = mysqli_query($con , "SELECT COUNT(*) as num, x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.department_id = '$dept' AND x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND  tl_app='0' ORDER BY id DESC  limit $start,$limit ");

                                }
                          //Condition for Super Admin's Pending
                  
                     $superadminID = array("1","12","42"); // Setting Up the user id's for Super Admins.
                             if (in_array($_SESSION['ERP_SESS_ID'], $superadminID)) 
                                        {
   
                                     $result = mysqli_query($con,"SELECT COUNT(*) as num, x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND tl_app = '1' AND sa_app ='0' ORDER BY id DESC  limit $start,$limit");

                                        }
                          //Condition for HR Pending                                                                                    

                     $hrID = array("24","335"); // Setting Up the user id's for HR.
                             if (in_array($_SESSION['ERP_SESS_ID'], $hrID))
                                           {
                                    $result = mysqli_query($con,"SELECT COUNT(*) as num, x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND sa_app = '2' AND hr_app ='0' ORDER BY id DESC  limit $start,$limit");
        
                                          }
                          //Condition for Finance Pending                                                                                    

                      IF($_SESSION['ERP_SESS_ID'] == '43')// Setting Up the user id's for Finance Head.
                                           {
                                    $result = mysqli_query($con,"SELECT COUNT(*) as num, x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND hr_app = '3' AND f_app='0' ORDER BY id DESC  limit $start,$limit");
        
                                          }
                                     }
                 //Condition for Employee                                                                                   

                                else
                                           {
                                    
                                    $result = mysqli_query($con,"SELECT COUNT(*) as num, x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND x.fullname_id = '$fullname_id' AND x.status='1' ORDER BY id DESC  limit $start,$limit");
        
                                          }



$pages = mysqli_fetch_array($result);

$pages = $pages['num'];





$limit = 5;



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

	

    $next = $showing_limit + 1;            		// Next page is page + 1

	

    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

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
//Pagination Ends.
//---------------------------------------------------Pending Table Search Coding.----------------------------------------------                                            
                          
         //Code for Search Bar.
if(isset($_GET['submitdt'])) // For Search 
        {	 if(isset($_GET['colname'])) { $select = mysqli_real_escape_string($con,$_GET['colname']); } // Prevent SQL-Injection					
                  if(isset($_GET['fname'])) { $field_name  = mysqli_real_escape_string($con,$_GET['fname']); } // Prevent SQL-Injection					
                  
                  $whr="";			  		
                  if(isset($select) && $select!== "" && isset($field_name) && $field_name!== ""){$whr .= "AND `$select` LIKE '%$field_name%' ";}
                  
                  			 
										  $tlID = array("2","8","16","19","24","82","89","171","175");     //Team Lead's ids
 
                    //Condition for Admin's Pending
											
                    $adminid = array(Admin-"1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","427");               //Admin's ID.
                    $fullname_id = $_SESSION['ERP_SESS_ID'];
                    if(in_array($_SESSION['ERP_SESS_ID'], $adminid))
                        {                     
                          //Condition for TL's Pending  
						$tlsID = array("2","8","16","19","24","82","89","171","175"); // Setting Up the user id's for Team Leads.
                            if (in_array($_SESSION['ERP_SESS_ID'], $tlsID)) 
                           
                                {
                                       $dept=$deptfetch->department_id;

                                       $result = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.department_id = '$dept' AND x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND  tl_app='0' ". $whr ." order by id desc ");

                                }
                          //Condition for Super Admin's Pending
                  
                         $superadminID = array("1","12","42"); // Setting Up the user id's for Super Admins.
                             if (in_array($_SESSION['ERP_SESS_ID'], $superadminID))  
                                        {
   
                                     $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND tl_app = '1' AND sa_app ='0'". $whr ." order by id desc ");

                                        }
                          //Condition for HR Pending                                                                                    

                         $hrID = array("24","335"); // Setting Up the user id's for HR.
                             if (in_array($_SESSION['ERP_SESS_ID'], $hrID))
                                           {
                                    $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND sa_app = '2' AND hr_app ='0' ". $whr ." order by id desc ");
        
                                          }
                          //Condition for Finance Pending                                                                                    

                             IF($_SESSION['ERP_SESS_ID'] == '43')// Setting Up the user id's for Finance Head.
                                           {
                                    $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND hr_app = '3' AND f_app='0' ". $whr ." order by id desc");
        
                                          }
                                     }
                 //Condition for Employee                                                                                   

                                else
                                           {
                                    
                                    $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND x.fullname_id = '$fullname_id' AND x.status='1' ". $whr ." order by id desc ");
        
                                          }}
// For Normal------------------------------------------------------------------------------------------------------------------------------		 
				  else				  
                  {	
				   //Condition for Admin's Pending
											
                    $adminid = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","335");               //Admin's ID.
                    
                    if(in_array($_SESSION['ERP_SESS_ID'], $adminid))
                        {                     
                          //Condition for TL's Pending  
				    $tlsID = array("2","8","16","19","82","89","171","175"); // Setting Up the user id's for Team Leads.
                             if (in_array($_SESSION['ERP_SESS_ID'], $tlsID)) 
                           
                                {
                                       $dept=$deptfetch->department_id;

                                       $result = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.department_id = '$dept' AND x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND  tl_app='0' ORDER BY x.id DESC  limit $start,$limit ");

                                }
                          //Condition for Super Admin's Pending
                  
                     $superadminID = array("1","12","42"); // Setting Up the user id's for Super Admins.
                             if (in_array($_SESSION['ERP_SESS_ID'], $superadminID)) 
                                        {
   
                                     $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND tl_app = '1' AND sa_app ='0' ORDER BY x.id DESC  limit $start,$limit");

                                        }
                          //Condition for HR Pending                                                                                    

                     $hrID = array("24","335"); // Setting Up the user id's for HR.
                             if (in_array($_SESSION['ERP_SESS_ID'], $hrID))
                                           {
                                    $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND sa_app = '2' AND hr_app ='0' ORDER BY x.id DESC  limit $start,$limit");
        
                                          }
                          //Condition for Finance Pending                                                                                    

                      IF($_SESSION['ERP_SESS_ID'] == '43')// Setting Up the user id's for Finance Head.
                                           {
                                    $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND hr_app = '3' AND f_app='0' ORDER BY x.id DESC  limit $start,$limit");
        
                                          }
                                     }
                 //Condition for Employee                                                                                   

                                else
                                           {
                                    $fullname_id = $_SESSION['ERP_SESS_ID'];
                                    $result = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND X.location_id=l.id AND x.fullname_id ='$fullname_id' AND x.status='1' ORDER BY x.id DESC limit $start,$limit");
        
                                          }
                  } 
				 
			
//-----------------------------------------------------------------------------------------------------------------------------------------------
					$total_results = mysqli_num_rows($result);

		

					if($total_results == 0) // Set For Record Not Found 

						{

							$Error_message3="NO RECORDS FOUND.";

						}

						$i=$start;

				    while($fetch=mysqli_fetch_object($result))

					    {

				?>
                          
              
	                                    <tr> 

												<td><?php echo $i; ?></td> 

												<td><?php echo $fetch->fullname;  ?></td>

												<td><?php echo $fetch->doj;  ?></td> 
                                            
                                                <td><?php echo $fetch->organisation;  ?></td>
                                            
                                                 <td><?php echo $fetch->dept_name;  ?></td>
                                            
                                                 <td><?php echo $fetch->lname;  ?></td> 
                                            
                                                 <td>&#8377; <?php echo $fetch->salary;  ?></td> 

												<td>&#8377; <?php echo $fetch->l_amount;  ?></td>
                                                <td><?php 
					$req_id3= $fetch->req_id;
					$reqidexist3 = mysqli_query($con, "SELECT req_id FROM hr_advanceloan_cheque_details WHERE req_id = '$req_id3' ");
					if(mysqli_num_rows($reqidexist3)>0)
					{
					
                      $approvedamountqry3 = mysqli_query($con , "SELECT approved_amount  FROM `hr_advanceloan_cheque_details`  WHERE req_id = '$req_id3'");

                           $appamountfetch3=mysqli_fetch_object($approvedamountqry3);
                           ?>
                              <?php if($appamountfetch3->approved_amount){echo $appamountfetch3->approved_amount;}else{echo'n/a';}}else{echo'n/a';}?></td>
												<td><?php if( $fetch->tl_app == '0' && $fetch->status== '1') { echo 'Pending';}
                                                if( $fetch->tl_app == '1' && $fetch->sa_app == '0') { echo 'Passed';}
                                                if( $fetch->sa_app == '2' && $fetch->hr_app== '0') { echo 'SA Passed';}
                                                if( $fetch->hr_app == '3' && $fetch->f_app== '0') { echo 'HR Passed';}
                                                if( $fetch->f_app == '4' && $fetch->status== '1') { echo 'Raised';}
                                                if( $fetch->tl_app == '5') { echo 'TL Reject';}
                                                if( $fetch->sa_app == '5') { echo 'SA Reject';}
                                                if( $fetch->hr_app == '5') { echo 'HR Reject';}
                                                if( $fetch->f_app == '5') { echo 'Finance Reject';}?></td>

												

												<td><a href="viewadvanceloan.php?id=<?php echo $fetch->req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    <?php
                                                     $adminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","335"); // Setting Up the user id's who gonna access this.
                                                
		                                  if (in_array($_SESSION['ERP_SESS_ID'], $adminID) && $fetch->status !== '0') { ?>
													<button id="follow_up<?php echo $fetch->req_id; ?>" class="btn btn-success btn-xs"><strong>Approve</strong></button>
                                                    <button id="reject<?php echo $fetch->req_id; ?>" class="btn btn-danger btn-xs"><strong>Reject</strong></button>
                                                    <?php }?>

												   
												</td>

										</tr> 
<!--Script for Approve Form-->
                                             
                                             <script>

$(document).ready(function(){

	$("#showdetail<?php echo $fetch->req_id; ?>").hide();

	

    $("#follow_up<?php echo $fetch->req_id; ?>").click(function(){

        $("#showdetail<?php echo $fetch->req_id; ?>").show();

    });

    $("#cmessage<?php echo $fetch->req_id; ?>").click(function(){

        $("#showdetail<?php echo $fetch->req_id; ?>").hide();

    });

});

</script>
                                             
                                             
                                             
  <!-- Approve Form-->
                                                                                         
                                             
                                             <tr> 

								<td colspan='12'>

												<table class="table table-striped" id="showdetail<?php echo $fetch->req_id; ?>" border='5' bordercolor="darkred">

												<tr>

								<td colspan='6'>

									<form  method="post">
									
									    <input type="hidden" name="req_id" value="<?php echo $fetch->req_id; ?>"> 
                                         


										<div class="col-lg-12">

                                            
                                            <?php IF($_SESSION['ERP_SESS_ID'] == '24')
                                                 {?>
                                            <div class="col-lg-2">
                                                
                                                    
                                                         <div class="form-group">

                                              	               <label for="bank_name">Bank Name</label>
												 
												                <input type="text" name="bank_name"class="form-control" required> 
												
											              </div>
										            
                                                     
                                                        
                                                         
                                                    
                                                <div class="form-group">

                                              	               <label for="emi">EMI</label>
												
												                <input type="text" name="emi" id="emi" class="form-control" required> 
												
											              </div>
                                                          <div class="form-group">

                                              	               <label for="tenure">Tenure</label>
												
												                <input type="text" name="month" id="month" class="form-control" required> 
												
											              </div>
										             
										               
                                                
                                                
                                                </div>
                                                <div class="col-lg-2">
                                                    

                                                         <div class="form-group">

                                              	               <label for="remark">Cheque No</label>
												
												                <input type="text" name="cheque_no" max="6" class="form-control" required> 
												
												
											              </div>

                                                         <div class="form-group">

                                              	               <label for="remark">From Month</label>
												
												                <input type="month" name="start_month" id="datepicker1" class="form-control" required> 
												
												
											              </div>
                                                        
                                                        <div class="form-group">

                                              	               <label for="remark">To Month</label>
												
												                <input type="month" name="end_month" id="datepicker2" oninput="cal()" class="form-control" required> 
												
												
											              </div>
										               </div>
                                                       <div class="col-lg-2">
                                                    

                                                           <div class="form-group">

                                                            <label for="remark">Approved Amount</label>
                                           
                                                           <input type="text" name="approved_amount" id="l_amount" class="form-control" required> 
                                                        </div>
                                                  </div>
                                       
											<?php }?>
											
											
											
                                            <div class="col-lg-6">

                                              <div class="form-group">

                                              	<label for="remark">Remarks</label>
												
												<textarea name="remark" id="follow_msg" class="form-control" rows="3" required></textarea>
												
											</div>
										    </div>
                                                
                                                
                                                
                                            </div>


										
										<button id="cmessage<?php echo $fetch->req_id; ?>" style="float:right;" class="btn btn-danger mr-2"><strong>CLOSE</strong></button>
										<input type="submit" name="addapproval" style="float:right;" value="SUBMIT" class="btn btn-success mr-2" style="margin-top:5px;">
										
									</form>

												</td>

												</tr>

												</table> 

								</td>			

							</tr> 
                                            
                                             
<!--Script for Reject Form-->
                                             
                                             <script>

$(document).ready(function(){

	$("#showdetails<?php echo $fetch->req_id; ?>").hide();

	

    $("#reject<?php echo $fetch->req_id; ?>").click(function(){

        $("#showdetails<?php echo $fetch->req_id; ?>").show();

    });

    $("#cmessage1<?php echo $fetch->req_id; ?>").click(function(){

        $("#showdetails<?php echo $fetch->req_id; ?>").hide();

    });

});

</script>
                                             
                                             
                                             <!-- Reject Form-->
                                                                                         
                                             
                                             <tr> 

								<td colspan='12'>

												<table class="table table-striped" id="showdetails<?php echo $fetch->req_id; ?>" border='5' bordercolor="darkred">

												<tr>

								<td colspan='6'>

									<form name="follow_up" method="post">
									
									    <input type="hidden" name="req_id" value="<?php echo $fetch->req_id; ?>"> 

										<div class="col-lg-12">

                                            <div class="col-lg-4">

                                              <div class="form-group">

                                              	<label for="remark">Remarks</label>
												
												
												<textarea name="remark" id="follow_msg" class="form-control" rows="3" required=""></textarea>
												
											</div>

										    </div>

										</div>
										
										<input type="submit" name="addrejection" id="sbmtenqry" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
                                        <button id="cmessage1<?php echo $fetch->req_id; ?>" class="btn btn-danger mr-2"><strong>Close</strong></button>
										
									</form>

												</td>

												</tr>

												


												</table> 

								</td>			

							</tr> 
							

<?php $i++; } ?>

<?php // Error Message For Record Not Found.

  if(isset($Error_message3))

    {

  echo "<tr align='center'><td colspan='12'> $Error_message3 </td></tr>";

    }

					?>

                                        </tbody>

                                    </table>

<?php 

//Displaying Pagination. 

 if(!isset($_GET['name_id']))

    {

   echo $pagination;

    } 

?>
                                 </div><!-- /.table-responsive -->
                                    </div><!-- /Pending Panel ends -->

                                    
                                </div>
								

							</div>

							<!-- panel body ends-->

                     </div>

                </div>

                    </div>

            </div>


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