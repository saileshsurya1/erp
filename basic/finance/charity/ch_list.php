<?php require_once('../../auth.php');
require_once('../../config.php'); 
?>



<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Tele: Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">

		<!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

		

		 <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

		<!-- Data tables start-->
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
		<!--  Data tables end// -->
		
		<!-- sweet alert cdn-->
		<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.28.2/sweetalert2.min.css">
		<script src="//cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.28.2/sweetalert2.all.js"></script>
		<!-- //-->
		
		<link rel="shortcut icon" href="../../images/favicon.png" />
		
	<link href="../../css/startmin.css" rel="stylesheet">	

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>
<script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
<!--//Clock-->

<!-- Custom CSS -->

        
<style>
.nav-tabs>li.active>a, .nav-tabs>li.active>a:focus, .nav-tabs>li.active>a:hover {
    color: #555;
    cursor: default;
    background-color: #f0ad4e;
    border: 1px solid #ddd;
    border-bottom-color: transparent;
}
.nav-tabs>li>a {
    margin-right: 2px;
    line-height: 1.42857143;
    border: 2px solid transparent;
    border-radius: 15px 15px 0 0;
}

</style>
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
</style>
<script>

$(document).ready(function() { 

  startclock ();

})

</script>

<script>
          $(document).ready(function() { 
            //startclock ();
            $('#all_request_table').DataTable();
			$('#my_request_table').DataTable();
			$('#pending_request_table').DataTable();
			$('#all_cl_request_table').DataTable();
			$('#my_request_cl_table').DataTable();
			$('#pending_cl_tl_request_table').DataTable();
			$('#pending_cl_hr_request_table').DataTable();
            $('#approvedii_table').DataTable();
            $('#recheck_table').DataTable();
            $('#close_table').DataTable();
			$('#pending_table').DataTable();
          })
</script>



</head>

<body>

	<div id="wrapper">

   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../../header.php'); // include Header Portion ?>

               

			   <?php require_once('../../menu.php'); // include Menu Portion ?>

              

            </nav>

        <div id="page-wrapper">

        	<div class="row">
                    <div class="col-lg-12">
					
                        <h4 class="page-header">Charity List</h4>
						
                    </div>
				
                    <!-- /.col-lg-12 -->

                    <div class="col-lg-12">
                        <div class="">
                            <div class="">
        

                                <span>
								<?php	if(in_array($_SESSION['ERP_SESS_ID'], array("87","74"))){ ?>
                                <a href='ch_add.php' class='btn btn-success btn-xs' style='font-weight: bold;'>Add Charity</a>
								<?php } ?>
								</span>
							
								<span style="float:right;">
                                <button class='btn btn-primary btn-xs' onclick="all_report()" style='font-weight: bold;'>Download CSV</button>
</span>
					</div>
								</div>

							<!-- panel heading ends-->

						<div class="panel-body">
                          
                        <ul class="nav nav-tabs tabtop" id="credit">
							       <!---OD--->
								  
                                    <li class="active" data-interest="1">
									<a href="#all" data-toggle="tab"><b>All</b></a>
                                    </li>
                                    
                                   
									<?php	if(in_array($_SESSION['ERP_SESS_ID'], array("43","1"))){ ?>
									<li data-interest="2">
									<a href='#all_cl' data-toggle='tab'><b>My Pending</b>
                                </a>
									
                                    </li>
									<?php }?>
									<?php	if(in_array($_SESSION['ERP_SESS_ID'], array("87"))){ ?>
									<li data-interest="3">
									<a href='#pending' data-toggle='tab'><b>Pending</b>
                                </a>
									
                                    </li>
									<?php }?>

                                    <li data-interest="4">
									<a href='#approved' data-toggle='tab'><b>Initially Approved</b></a>
									
                                    </li>
                                    <li data-interest="5">
									<a href='#approvedii' data-toggle='tab'><b>Approved</b>
                                </a>
									
                                    </li>

                                    <li data-interest="6">
									<a href='#recheck' data-toggle='tab'><b>Recheck</b></a>
									
                                    </li>

                                    <li data-interest="7">
									<a href='#close' data-toggle='tab'><b>Closed</b></a>
									
                                    </li>
                                    
                            </ul>
	
								<div class="tab-content" style="margin:10px;">
								
	<!--------------------------------------All tabs table --start--------------------------------------------------------------->							

							<div class="tab-pane fade in active" id="all">
                                        
        
								

						  <div class="tab-pane fade in active" id="all">



			
						







							
							<div class="table-responsive">

								 	<table class="table table-striped" id="my_request_table">

								 		<thead> 

										 <tr> 

<th>Sl No</th>

<th>Date</th>

<th>Name</th>

<th>Location</th>

<th>Charity Type</th>

<th>Charity Amount</th>

<th>From Date</th>

<th>To Date</th>

<th>Status</th>

<th>Pending With</th>

<th>Operation</th>

</tr> 


										</thead> 
										

												<tbody id="all_data_show_new">
												<?php
												   
													  $result = mysqli_query($con,"SELECT * FROM fin_charity_details ORDER BY `id` DESC"); 
													

// $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,z.id as unik FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$sub_id' ORDER BY z.`id` ASC"); 


$i=1; 

while($fetch=mysqli_fetch_object($result))

{	

?>

													<tr>

												<td><?php echo $i; ?></td> 
												
                                                <td><?php 
												$new_date_created_on = date('d-m-Y g:i A', strtotime($fetch->created_on)); 
												echo $new_date_created_on ?>
											</td>
<td>
    <?php 
$t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = $fetch->creditor_id");

$fetct_cre= mysqli_fetch_object($t_data);

echo $fetct_cre->companynm ;?>

</td>

<td><?php echo $fetct_cre->bilattn?></td>

<td>
<?php if(($fetch->charity_type) == 1){ echo "Regular Charity" ;}else if(($fetch->charity_type)== 2){echo "Irregular Charity" ;} ?>
(<?php if(($fetch->charity_subtype) == 1){ echo "Infinity" ;}else if(($fetch->charity_subtype)== 2){echo "Fixed" ;} ?>)
</td>

<td><?php echo $fetch->amount?></td>

<td><?php 
if(($fetch->from_date) != '0000-00-00'){
	$newDate = date("d-m-Y", strtotime($fetch->from_date));  
   echo $newDate;
}?>
</td>

<td><?php 
if(($fetch->to_date) != '0000-00-00'){
	$newDate2 = date("d-m-Y", strtotime($fetch->to_date));  
   echo $newDate2;
}?></td>


<td><?php 
if(($fetch->status) == 0 ) { echo "<b style='color:orange'>Pending</b>";}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 0 )) { echo "<b style='color:green'>Approved</b>" ;}
else if(($fetch->status) == 2 ) { echo "<b style='color:brown'>Initially Approved</b>" ;}
else if(($fetch->status) == 4 ) { echo "<b style='color:#337ab7'>Recheck</b>" ;}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed</b>" ;}
else if(($fetch->status) == 3 ) { echo "<b style='color:red'>Cancelled</b>";}
else if((($fetch->status) == 0 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed(pending)</b>" ;}
else if((($fetch->status) == 2 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:brown'>Closed(Initially Approved)</b>" ;}
?></td>

<td>
<?php 
if(($fetch->status) == 0 ) { 
    $prj_name = mysqli_query($con,"SELECT * FROM mstr_emp  WHERE id = 43");
    $f_prj_name = mysqli_fetch_object($prj_name);
    echo $f_prj_name->fullname;
}
else if(($fetch->status) == 2 ) { 
    $prj_name = mysqli_query($con,"SELECT * FROM mstr_emp  WHERE id = 1");
    $f_prj_name = mysqli_fetch_object($prj_name);
    echo $f_prj_name->fullname;

}
?>

</td>

<td>
<!-- <?php if((($fetch->status) == 0) && (in_array($_SESSION['ERP_SESS_ID'], array("$fetch->created_by")))){?>	
	<a href='ch_add.php?id=<?php echo $fetch->id ;?>' class='btn btn-warning btn-xs' style='font-weight: bold;'>Edit</a>
	<?php } ?> -->
 <a href="ch_view.php?p_id=<?php echo $fetch->id;?>&from=1"
  style='text-decoration:none' class='btn btn-success btn-xs'><b>view</b></a></td>

		</tr>


		<?php $i++; } ?>


	   </tbody>

										
											</table>

                            </div><!-- /.table-responsive -->
						</div>
								 
				    </div>
							
	<!--------------------------------------All tabs table --end----------------------------------------------------------------->
	
	
	
	
	
	
	<!--------------------------------------All_cl tabs table --start----------------------------------------------------->							
									

						<div class="tab-pane fade" id="all_cl">
							<div class="table-responsive">

								 	<table class="table table-striped" id="all_cl_request_table">

								 		<thead> 

										 <tr> 

<th>Sl No</th>

<th>Date</th>

<th>Name</th>

<th>Location</th>

<th>Charity Type</th>

<th>Charity Amount</th>

<th>From Date</th>

<th>To Date</th>

<th>Status</th>

<th>Operation</th>

</tr> 

									

										</thead> 

										 <tbody>


										 <?php 
                           if(in_array($_SESSION['ERP_SESS_ID'], array("43"))){

								$query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 0 ORDER BY `id` DESC");
								 
						   }else if(in_array($_SESSION['ERP_SESS_ID'], array("1"))){	  

                            $query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 2 ORDER BY `id` DESC");

						   }

										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
									<tr>

<td><?php echo $i; ?></td> 

<td><?php 
												$new_date_created_on = date('d-m-Y g:i A', strtotime($fetch->created_on)); 
												echo $new_date_created_on ?>
											</td>
<td>
<?php 
$t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = $fetch->creditor_id");

$fetct_cre= mysqli_fetch_object($t_data);

echo $fetct_cre->companynm ;?>

</td>

<td><?php echo $fetct_cre->bilattn?></td>

<td>
<?php if(($fetch->charity_type) == 1){ echo "Regular Charity" ;}else if(($fetch->charity_type)== 2){echo "Irregular Charity" ;} ?>
(<?php if(($fetch->charity_subtype) == 1){ echo "Infinity" ;}else if(($fetch->charity_subtype)== 2){echo "Fixed" ;} ?>)
</td>

<td><?php echo $fetch->amount?></td>

<td><?php 
if(($fetch->from_date) != '0000-00-00'){
	$pnewDate = date("d-m-Y", strtotime($fetch->from_date));  
   echo $pnewDate;
}?>
</td>

<td><?php 
if(($fetch->to_date) != '0000-00-00'){
	$pnewDate2 = date("d-m-Y", strtotime($fetch->to_date));  
   echo $pnewDate2;
}?></td>


<td><?php 
if(($fetch->status) == 0 ) { echo "<b style='color:orange'>Pending</b>";}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 0 )) { echo "<b style='color:green'>Approved</b>" ;}
else if(($fetch->status) == 2 ) { echo "<b style='color:brown'>Initially Approved</b>" ;}
else if(($fetch->status) == 4 ) { echo "<b style='color:#blue'>Recheck</b>" ;}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed</b>" ;}
else if(($fetch->status) == 3 ) { echo "<b style='color:red'>Cancelled</b>";}
else if((($fetch->status) == 0 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed(pending)</b>" ;}
else if((($fetch->status) == 2 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:brown'>Closed(Initially Approved)</b>" ;}
?></td>

<td>
<a href="ch_view.php?p_id=<?php echo $fetch->id;?>&from=1"
style='text-decoration:none' class='btn btn-success btn-xs'><b>view</b></a></td>

</tr>


								<?php $i++; } ?>

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
						
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
    
						<!--------------------------------------Pending table --start----------------------------------------------------->							
									

						<div class="tab-pane fade" id="pending">
							<div class="table-responsive">

								 	<table class="table table-striped" id="pending_table">

								 		<thead> 

										 <tr> 

<th>Sl o</th>

<th>Date</th>

<th>Name</th>

<th>Location</th>

<th>Charity Type</th>

<th>Charity Amount</th>

<th>From Date</th>

<th>To Date</th>

<th>Status</th>

<th>Operation</th>

</tr> 

									

										</thead> 

										 <tbody>


										 <?php 
                           if(in_array($_SESSION['ERP_SESS_ID'], array("87"))){

								$query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 0 ORDER BY `id` DESC");
								 
						   }

										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
									<tr>

<td><?php echo $i; ?></td> 

<td><?php 
												$new_date_created_on = date('d-m-Y g:i A', strtotime($fetch->created_on)); 
												echo $new_date_created_on ?>
											</td>
<td>
<?php 
$t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = $fetch->creditor_id");

$fetct_cre= mysqli_fetch_object($t_data);

echo $fetct_cre->companynm ;?>

</td>

<td><?php echo $fetct_cre->bilattn?></td>

<td>
<?php if(($fetch->charity_type) == 1){ echo "Regular Charity" ;}else if(($fetch->charity_type)== 2){echo "Irregular Charity" ;} ?>
(<?php if(($fetch->charity_subtype) == 1){ echo "Infinity" ;}else if(($fetch->charity_subtype)== 2){echo "Fixed" ;} ?>)
</td>

<td><?php echo $fetch->amount?></td>

<td><?php 
if(($fetch->from_date) != '0000-00-00'){
	$newDate = date("d-m-Y", strtotime($fetch->from_date));  
   echo $newDate;
}?>
</td>

<td><?php 
if(($fetch->to_date) != '0000-00-00'){
	$newDate2 = date("d-m-Y", strtotime($fetch->to_date));  
   echo $newDate2;
}?></td>


<td><?php 
if(($fetch->status) == 0 ) { echo "<b style='color:orange'>Pending</b>";}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 0 )) { echo "<b style='color:green'>Approved</b>" ;}
else if(($fetch->status) == 2 ) { echo "<b style='color:brown'>Initially Approved</b>" ;}
else if(($fetch->status) == 4 ) { echo "<b style='color:#blue'>Recheck</b>" ;}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed</b>" ;}
else if(($fetch->status) == 3 ) { echo "<b style='color:red'>Cancelled</b>";}
else if((($fetch->status) == 0 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed(pending)</b>" ;}
else if((($fetch->status) == 2 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:brown'>Closed(Initially Approved)</b>" ;}
?></td>

<td>
<?php if((($fetch->status) == 0) && (in_array($_SESSION['ERP_SESS_ID'], array("$fetch->created_by")))){?>	
	<a href='ch_add.php?id=<?php echo $fetch->id ;?>' class='btn btn-primary btn-xs' style='font-weight: bold;'>Edit</a>
	<?php } ?>
<a href="ch_view.php?p_id=<?php echo $fetch->id;?>&from=1"
style='text-decoration:none' class='btn btn-success btn-xs'><b>view</b></a></td>

</tr>


								<?php $i++; } ?>

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
						
						<!--------------------------------------Pending tabs table --end----------------------------------------------------------------->
    
				
   
<!--------------------------------------All_cl tabs table --start----------------------------------------------------->							
									

<div class="tab-pane fade" id="approved">
							<div class="table-responsive">

								 	<table class="table table-striped" id="pending_cl_hr_request_table">

								 		<thead> 

                                         <tr> 

<th>Sl No</th>

<th>Date</th>

<th>Name</th>

<th>Location</th>

<th>Charity Type</th>

<th>Charity Amount</th>

<th>From Date</th>

<th>To Date</th>

<th>Status</th>

<th>Operation</th>

</tr> 

									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 2 ORDER BY `id` DESC");
								 
										  

								


										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
			
			<tr>

												<td><?php echo $i; ?></td> 
												
                                                <td><?php 
												$new_date_created_on = date('d-m-Y g:i A', strtotime($fetch->created_on)); 
												echo $new_date_created_on ?>
											</td>
<td>
    <?php 
$t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = $fetch->creditor_id");

$fetct_cre= mysqli_fetch_object($t_data);

echo $fetct_cre->companynm ;?>

</td>

<td><?php echo $fetct_cre->bilattn?></td>

<td>
<?php if(($fetch->charity_type) == 1){ echo "Regular Charity" ;}else if(($fetch->charity_type)== 2){echo "Irregular Charity" ;} ?>
(<?php if(($fetch->charity_subtype) == 1){ echo "Infinity" ;}else if(($fetch->charity_subtype)== 2){echo "Fixed" ;} ?>)
</td>

<td><?php echo $fetch->amount?></td>

<td><?php 
if(($fetch->from_date) != '0000-00-00'){
	$newDate = date("d-m-Y", strtotime($fetch->from_date));  
   echo $newDate;
}?>
</td>

<td><?php 
if(($fetch->to_date) != '0000-00-00'){
	$newDate2 = date("d-m-Y", strtotime($fetch->to_date));  
   echo $newDate2;
}?></td>
<td><?php 
if(($fetch->status) == 0 ) { echo "<b style='color:orange'>Pending</b>";}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 0 )) { echo "<b style='color:green'>Approved</b>" ;}
else if(($fetch->status) == 2 ) { echo "<b style='color:brown'>Initially Approved</b>" ;}
else if(($fetch->status) == 4 ) { echo "<b style='color:#blue'>Recheck</b>" ;}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed</b>" ;}
else if(($fetch->status) == 3 ) { echo "<b style='color:red'>Cancelled</b>";}
else if((($fetch->status) == 0 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed(pending)</b>" ;}
else if((($fetch->status) == 2 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:brown'>Closed(Initially Approved)</b>" ;}
?></td>
<td>
 <a href="ch_view.php?p_id=<?php echo $fetch->id;?>&from=1"
  style='text-decoration:none' class='btn btn-success btn-xs'><b>view</b></a></td>

		</tr>


								<?php $i++; } ?>

										 	

									

								

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
						
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
    

<!--------------------------------------approvedii tabs table --start----------------------------------------------------->							
									

<div class="tab-pane fade" id="approvedii">
							<div class="table-responsive">

								 	<table class="table table-striped" id="approvedii_table">

								 		<thead> 

										 <tr> 

<th>Sl No</th>

<th>Date</th>

<th>Name</th>

<th>Location</th>

<th>Charity Type</th>

<th>Charity Amount</th>

<th>From Date</th>

<th>To Date</th>

<th>Status</th>

<th>Operation</th>

</tr> 

									

										</thead> 

										 <tbody>


										 <?php 
							$query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 1 AND is_close = 0 ORDER BY `id` DESC");
								 
										  

								


										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
			
            <tr>

<td><?php echo $i; ?></td> 

<td><?php 
												$new_date_created_on = date('d-m-Y g:i A', strtotime($fetch->created_on)); 
												echo $new_date_created_on ?>
											</td>
<td>
<?php 
$t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = $fetch->creditor_id");

$fetct_cre= mysqli_fetch_object($t_data);

echo $fetct_cre->companynm ;?>

</td>

<td><?php echo $fetct_cre->bilattn?></td>

<td>
<?php if(($fetch->charity_type) == 1){ echo "Regular Charity" ;}else if(($fetch->charity_type)== 2){echo "Irregular Charity" ;} ?>
(<?php if(($fetch->charity_subtype) == 1){ echo "Infinity" ;}else if(($fetch->charity_subtype)== 2){echo "Fixed" ;} ?>)
</td>

<td><?php echo $fetch->amount?></td>

<td><?php 
if(($fetch->from_date) != '0000-00-00'){
	$newDate = date("d-m-Y", strtotime($fetch->from_date));  
   echo $newDate;
}?>
</td>

<td><?php 
if(($fetch->to_date) != '0000-00-00'){
	$newDate2 = date("d-m-Y", strtotime($fetch->to_date));  
   echo $newDate2;
}?></td>


<td><?php 
if(($fetch->status) == 0 ) { echo "<b style='color:orange'>Pending</b>";}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 0 )) { echo "<b style='color:green'>Approved</b>" ;}
else if(($fetch->status) == 2 ) { echo "<b style='color:brown'>Initially Approved</b>" ;}
else if(($fetch->status) == 4 ) { echo "<b style='color:#blue'>Recheck</b>" ;}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed</b>" ;}
else if(($fetch->status) == 3 ) { echo "<b style='color:red'>Cancelled</b>";}
else if((($fetch->status) == 0 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed(pending)</b>" ;}
else if((($fetch->status) == 2 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:brown'>Closed(Initially Approved)</b>" ;}
?></td>

<td>
<?php if((($fetch->status) == 1) && (in_array($_SESSION['ERP_SESS_ID'], array("$fetch->created_by")))){?>	
	<a href='ch_add_approved.php?id=<?php echo $fetch->id ;?>' class='btn btn-danger btn-xs' style='font-weight: bold;'>Modify</a>
	<?php } ?>
<a href="ch_view.php?p_id=<?php echo $fetch->id;?>&from=1"
style='text-decoration:none' class='btn btn-success btn-xs'><b>view</b></a></td>

</tr>



								<?php $i++; } ?>

										 	

									

								

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
						
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
    
	<!--------------------------------------recheck tabs table --start----------------------------------------------------->							
									

<div class="tab-pane fade" id="recheck">
							<div class="table-responsive">

								 	<table class="table table-striped" id="recheck_table">

								 		<thead> 

                                         <tr> 

<th>Sl No</th>

<th>Date</th>

<th>Name</th>

<th>Location</th>

<th>Charity Type</th>

<th>Charity Amount</th>

<th>From Date</th>

<th>To Date</th>

<th>Status</th>

<th>Operation</th>

</tr> 

									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 4 ORDER BY `id` DESC");
										  

								


										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
			
            <tr>

<td><?php echo $i; ?></td> 

<td><?php 
												$new_date_created_on = date('d-m-Y g:i A', strtotime($fetch->created_on)); 
												echo $new_date_created_on ?>
											</td>
<td>
<?php 
$t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = $fetch->creditor_id");

$fetct_cre= mysqli_fetch_object($t_data);

echo $fetct_cre->companynm ;?>

</td>

<td><?php echo $fetct_cre->bilattn?></td>

<td>
<?php if(($fetch->charity_type) == 1){ echo "Regular Charity" ;}else if(($fetch->charity_type)== 2){echo "Irregular Charity" ;} ?>
(<?php if(($fetch->charity_subtype) == 1){ echo "Infinity" ;}else if(($fetch->charity_subtype)== 2){echo "Fixed" ;} ?>)
</td>

<td><?php echo $fetch->amount?></td>

<td><?php 
if(($fetch->from_date) != '0000-00-00'){
	$newDate = date("d-m-Y", strtotime($fetch->from_date));  
   echo $newDate;
}?>
</td>

<td><?php 
if(($fetch->to_date) != '0000-00-00'){
	$newDate2 = date("d-m-Y", strtotime($fetch->to_date));  
   echo $newDate2;
}?></td>


<td><?php 
if(($fetch->status) == 0 ) { echo "<b style='color:orange'>Pending</b>";}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 0 )) { echo "<b style='color:green'>Approved</b>" ;}
else if(($fetch->status) == 2 ) { echo "<b style='color:brown'>Initially Approved</b>" ;}
else if(($fetch->status) == 4 ) { echo "<b style='color:#blue'>Recheck</b>" ;}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed</b>" ;}
else if(($fetch->status) == 3 ) { echo "<b style='color:red'>Cancelled</b>";}
else if((($fetch->status) == 0 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed(pending)</b>" ;}
else if((($fetch->status) == 2 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:brown'>Closed(Initially Approved)</b>" ;}
?></td>

<td>
<?php if((($fetch->status) == 4) && (in_array($_SESSION['ERP_SESS_ID'], array("$fetch->created_by")))){?>	
	<a href='ch_add.php?id=<?php echo $fetch->id ;?>' class='btn btn-primary btn-xs' style='font-weight: bold;'>Recheck</a>
	<?php } ?>
<a href="ch_view.php?p_id=<?php echo $fetch->id;?>&from=1"
style='text-decoration:none' class='btn btn-success btn-xs'><b>view</b></a></td>

</tr>



								<?php $i++; } ?>

										 	

									

								

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
						
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
    
	<!--------------------------------------close tabs table --start----------------------------------------------------->							
									

<div class="tab-pane fade" id="close">
							<div class="table-responsive">

								 	<table class="table table-striped" id="close_table">

								 		<thead> 

                                         <tr> 

<th>Sl No</th>

<th>Date</th>

<th>Name</th>

<th>Location</th>

<th>Charity Type</th>

<th>Charity Amount</th>

<th>From Date</th>

<th>To Date</th>

<th>Status</th>

<th>Operation</th>

</tr> 

									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 1 AND is_close = 1 ORDER BY `id` DESC");
								 
										  

								


										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
			
            <tr>

<td><?php echo $i; ?></td> 

<td><?php 
												$new_date_created_on = date('d-m-Y g:i A', strtotime($fetch->created_on)); 
												echo $new_date_created_on ?>
											</td>
<td>
<?php 
$t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = $fetch->creditor_id");

$fetct_cre= mysqli_fetch_object($t_data);

echo $fetct_cre->companynm ;?>

</td>

<td><?php echo $fetct_cre->bilattn?></td>

<td>
<?php if(($fetch->charity_type) == 1){ echo "Regular Charity" ;}else if(($fetch->charity_type)== 2){echo "Irregular Charity" ;} ?>
(<?php if(($fetch->charity_subtype) == 1){ echo "Infinity" ;}else if(($fetch->charity_subtype)== 2){echo "Fixed" ;} ?>)
</td>

<td><?php echo $fetch->amount?></td>

<td><?php 
if(($fetch->from_date) != '0000-00-00'){
	$newDate = date("d-m-Y", strtotime($fetch->from_date));  
   echo $newDate;
}?>
</td>

<td><?php 
if(($fetch->to_date) != '0000-00-00'){
	$newDate2 = date("d-m-Y", strtotime($fetch->to_date));  
   echo $newDate2;
}?></td>


<td><?php 
if(($fetch->status) == 0 ) { echo "<b style='color:orange'>Pending</b>";}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 0 )) { echo "<b style='color:green'>Approved</b>" ;}
else if(($fetch->status) == 2 ) { echo "<b style='color:brown'>Initially Approved</b>" ;}
else if(($fetch->status) == 4 ) { echo "<b style='color:#blue'>Recheck</b>" ;}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed</b>" ;}
else if(($fetch->status) == 3 ) { echo "<b style='color:red'>Cancelled</b>";}
else if((($fetch->status) == 0 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed(pending)</b>" ;}
else if((($fetch->status) == 2 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:brown'>Closed(Initially Approved)</b>" ;}
?></td>

<td>
<?php if((($fetch->status) == 1) && (($fetch->is_close) == 1) && (in_array($_SESSION['ERP_SESS_ID'], array("$fetch->created_by")))){?>	
	<a href='ch_add_approved.php?id=<?php echo $fetch->id ;?>' class='btn btn-danger btn-xs' style='font-weight: bold;'>Modify</a>
	<?php } ?>
<a href="ch_view.php?p_id=<?php echo $fetch->id;?>&from=1"
style='text-decoration:none' class='btn btn-success btn-xs'><b>view</b></a></td>

</tr>

								<?php $i++; } ?>

										 	

									

								

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
						
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
    
	
	
	
				    </div>
							
	
								<!-- /.table-responsive -->

							</div>	

							</div>

							<!-- panel body ends-->

						</div>
						</div>
						</div>
						</div>
						</div>

					<!-- /#page-wrapper -->
			<?php require_once('../../footer.php'); ?>
			<input type="hidden" id="user_id" value="<?php echo $_SESSION['ERP_SESS_ID']?>">
			</div>
			<script>    
        function all_report()
  {
	var id = $('ul#credit').find('li.active').data('interest');

	var user_id = $('#user_id').val();

$.ajax({

url:"report_ajax.php",

data:{id:id,user_id:user_id},

type:'POST',

	success:function(response) {
		
		var downloadLink = document.createElement("a");
              var fileData = ['\ufeff'+response];

              var blobObject = new Blob(fileData,{
                 type: "text/csv;charset=utf-8;"
               });

              var url = URL.createObjectURL(blobObject);
              downloadLink.href = url;
              downloadLink.download = "Charity_Report.csv";

              
              document.body.appendChild(downloadLink);
              downloadLink.click();
              document.body.removeChild(downloadLink);
	}

  });
        } 
</script>
			<!-- /#wrapper -->

			<!-- Metis Menu Plugin JavaScript -->

					<script src="../../js/metisMenu.min.js"></script>

			  <!-- Custom Theme JavaScript -->

					<script src="../../js/startmin.js"></script>

</body>

</html>
<!-- 
            ::Page Nomenclature::

            # Module Name: Charity
            # Page Name: ch_list.php
            # About Page: all kind of Charity show list page.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2023-02-01 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): ch_add.php,ch_view.php
            # Database Tables: fin_charity_details,
        -->