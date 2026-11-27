<?php require_once('../auth.php');
require_once('../config.php'); 
?>

<?php
if(isset($_GET['p_id'])) // Fetch query w.r.t `id` 
{
$p_id = $_GET['p_id'];
}
?>
<?php
if(isset($_GET['sub_id'])) // Fetch query w.r.t `id` 
{
$sub_id = $_GET['sub_id'];
}
?>
<?php
if(isset($_POST['handover_ben'])){
	$assin_b = $_POST['assin_ben'];
	$crated_on = date('Y-m-d H:i:s');
	if(!empty($_POST['ben_update'])){
		foreach($_REQUEST["ben_update"] as $ben_updatekey=>$value){//------loop for checked data
  
			$row_id1 = $_REQUEST['ben_update'][$ben_updatekey];
			

	$query2_reject=mysqli_query($con,"UPDATE main_ben_project_subject_wish SET caller_id = $assin_b  WHERE id='$row_id1'");

	$query_update_data_insert="INSERT INTO `main_ben_assing_hist` (`ben_id`, `ap_id`, `created_on`,`status`) 
	VALUES ('$row_id1', '$assin_b', '$crated_on','1')";

$query_update_data = mysqli_query($con , $query_update_data_insert);
}
}else{
	$msg = "Select Data";
}
}
?>

<?php
if(isset($_POST['handover_contact'])){
	$assin_c = $_POST['assin_c']; 
	$crated_on = date('Y-m-d H:i:s');
	if(!empty($_POST['update'])){
		foreach($_REQUEST["update"] as $updatekey=>$value){//------loop for checked data
  
			$row_id = $_REQUEST['update'][$updatekey];
			

	$query4_update=mysqli_query($con,"UPDATE main_officer_contact SET caller_id = $assin_c  WHERE id=$row_id");

	$query_update_data_insert="INSERT INTO `main_officer_assing_hist` (`off_id`, `ap_id`, `crated_on`,`status`) 
	VALUES ('$row_id', '$assin_c', '$crated_on',1)";

$query_update_data = mysqli_query($con , $query_update_data_insert);
	
}
}else{
	$msg = "Select Data";
}
}
?>


<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Tele: Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../css/timeline.css" rel="stylesheet">

		<!-- Morris Charts CSS -->

        <link href="../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

		

		 <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../js/bootstrap.min.js"></script>

		<!-- Data tables start-->
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
		<!--  Data tables end// -->
		
		<!-- sweet alert cdn-->
		<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.28.2/sweetalert2.min.css">
		<script src="//cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.28.2/sweetalert2.all.js"></script>
		<!-- //-->
		
		<link rel="shortcut icon" href="../images/favicon.png" />
		
	<link href="../css/startmin.css" rel="stylesheet">	

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>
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
          })
</script>

<script>
$(document).ready(function() {
    $('#new').click(function() {
        var checked = this.checked;
        $('.new').each(function() {
        this.checked = checked;
    });
    })
});
</script>
<!-- <script>
function tom(){
	var checked = this.checked;
        $('input[type="checkbox"]').each(function() {
        this.checked = checked;
		});
}
	</script> -->
<script>
$(document).ready(function() {
    $('#old').click(function() {
        var checked = this.checked;
        $('.old').each(function() {
        this.checked = checked;
    });
    })
});
</script>
<script>
// Form Validation
$(document).ready(function(){
	
$("#handover_contact").click(function(){
	
var assign_c = $("#assign_c").val();
var co_name = $("#co_name").val();
var select_c = $("#contact_check").val();


// Checking for Blank Fields.

if(assign_c ==''){
$('#assign_c').css("border","2px solid #ec1313");
alert("Select");
$('#assign_c').focus();
return false;
}
else if(co_name ==''){
$('#co_name').css("border","2px solid #ec1313");
alert("Select");
$('#co_name').focus();
return false;
}
else if(co_name ==''){
$('#co_name,#assign_c').css("border","2px solid #ec1313");
alert("Select Data");
$('#co_name,#assign_c').focus();
return false;
}
else {
	return true;
}

});
});

</script>
<script>
// Form Validation
$(document).ready(function(){
	
$("#handover_ben").click(function(){
	
var assign_b = $("#assin_ben").val();
var b_name = $("#b_name").val();
var select_b = $("#ben_check").val();


// Checking for Blank Fields.

if(assign_b ==''){
$('#assin_ben').css("border","2px solid #ec1313");
alert("Select");
$('#assin_ben').focus();
return false;
}
else if(b_name ==''){
$('#b_name').css("border","2px solid #ec1313");
alert("Select");
$('#b_name').focus();
return false;
}
else if(select_b ==''){
$('#assign_b,#b_name').css("border","2px solid #ec1313");
alert("Select Data");
$('#assign_b,#b_name').focus();
return false;
}
else {
	return true;
}

});
});

</script>
</head>

<body>
<!-- <?php include("../../includes/loader.php"); ?> -->
	<div id="wrapper">

   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>

        <div id="page-wrapper">

        	<div class="row">
                    <div class="col-lg-12">

                        <h4 class="page-header">ASSIGN Handover</h4>
						
                    </div>

					<?php if(isset($msg)) { echo "<i style=color:#33D15B; id='massage_view'>".$msg."</i>"; } ?>
					<?php if(isset($msg1)) { echo "<i style=color:#red; id='massage_view'>".$msg1."</i>"; } ?>
                    <!-- /.col-lg-12 -->

                    <div class="row">
					
					<div class="col-lg-12">

            		<div class="panel panel-default">
					
					<div class="panel-heading">

        <!--                       <span>-->
								
        <!--                        <a href='' class='btn btn-success btn-xs' style='font-weight: bold;'>Assign</a>-->
								<!--</span>-->
							 <span>
								 <form method="post" class="form-inline" action="download_detailsreport.php"> 
                            <input type="submit" name="contact_hv" value="Download Excel" class="btn btn-warning btn-xs" style="margin:5px;"> 
                        </form> 
								</span>

					</div>

							<!-- panel heading ends-->

						<div class="panel-body">
							
							<ul class="nav nav-tabs" style="margin:10px;">
							       
								  
                                    <li class="active">
									<a href="#all" data-toggle="tab"><b>Officer Contact hand over</b></a>
                                    </li>
                                    
                                   
									<li>
									<a href='#all_cl' data-toggle='tab'><b>Beneficiary hand over</b></a>
									
                                    </li>
								
                                    
                            </ul>
	
								<div class="tab-content" style="margin:10px;">
								
	<!--------------------------------------All tabs table --start--------------------------------------------------------------->							

							<div class="tab-pane fade in active" id="all">
                                        
                          
								

						  <div class="tab-pane fade in active" id="all">
							
							<div class="table-responsive">
							<form name=""  method="post">
                            <div class="col-lg-12">            

<div class="panel panel-default">            	

    <div class="panel-heading">                    

        <div class="row">						

    

<div class="col-lg-5">
<label for="status">Hand Over From :</label>
    

<select name="co_name" id="co_name" class="form-control" onchange="showlist_contact()">

<option value="">Select Telecaller</option>

<?php 

$sq = mysqli_query($con,"SELECT x.*,y.* FROM mstr_emp x,main_officer_contact y WHERE x.status='1' AND x.id = y.caller_id GROUP BY y.caller_id") or die(mysqli_error($con));

while($co = mysqli_fetch_object($sq)){

$ids = $co->caller_id;

$name = $co->fullname;

?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	

} ?>			



</select>

                            



    </div>
	<div class="col-lg-5">
<label for="status">Hand Over To :</label>
    

<select name="assin_c" id="assign_c" class="form-control">

<option value="">Select Telecaller</option>

<?php 

$sqll = mysqli_query($con,"SELECT x.* FROM mstr_emp x WHERE x.status='1'  order by x.fullname ASC") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->id;

$position_name = $rr->fullname;

?><option value="<?php echo $ids; ?>"><?php echo $position_name; ?></option><?php	

} ?>			



</select>

                            



    </div>
    <div class="col-lg-2">
<label for="status"></label>
		

			<input type="submit" name="handover_contact" id="handover_contact"  class="form-control" style="background-color:green;color:white"/>

<!-- /.col-lg-12 -->
</div>

</div>
                            </div>
</div>
							
								 	<table class="table table-striped" id="">

								 		<thead> 

										 <tr> 
                                         <th><input type="checkbox" id="new"> &nbsp;All</th>
										 <!-- <th></th> -->
<th>Sl No</th>
<th>Name</th>
<th>Email ID</th>
<th>Contact</th>
<th>Alt Contact</th>


</tr> 


										</thead> 
										

												<tbody id="show_data_contact">
												


	   </tbody>

										
											</table>
                                                    

					

    


								

 
</form>
		</div>



</div>
                            </div>
						</div>
								 
				   
							
	<!--------------------------------------All tabs table --end----------------------------------------------------------------->
	
	
	<div class="tab-pane fade" id="all_cl">
							<div class="table-responsive">
							<form name=""  method="post">
                            <div class="col-lg-12">            

<div class="panel panel-default">            	

    <div class="panel-heading">                    

        <div class="row">						

    

<div class="col-lg-5">
<label for="status">Hand Over From :</label>
    

<select name="b_name" id="b_name" class="form-control" onchange="showlist_ben()">

<option value="">Select Telecaller</option>

<?php 

$sqll = mysqli_query($con,"SELECT x.*,y.* FROM mstr_emp x,main_ben_project_subject_wish y WHERE x.status='1' AND x.id = y.caller_id GROUP BY y.caller_id") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->caller_id;

$name_b = $rr->fullname;

?><option value="<?php echo $ids; ?>"><?php echo $name_b; ?></option><?php	

} ?>			



</select>


</div>                         
<div class="col-lg-5">
<label for="status">Hand Over To :</label>
    

<select name="assin_ben" id="assin_ben" class="form-control">

<option value="">Select Telecaller</option>

<?php 

$sqls = mysqli_query($con,"SELECT x.* FROM mstr_emp x WHERE x.status='1'  order by x.fullname ASC") or die(mysqli_error($con));

while($r = mysqli_fetch_object($sqls)){

$idd = $r->id;

$name_ben = $r->fullname;

?><option value="<?php echo $idd; ?>"><?php echo $name_ben; ?></option><?php	

} ?>			



</select>

                            



    </div>
    <div class="col-lg-2">
<label for="status"></label>
		

			<input type="submit" name="handover_ben" id="handover_ben"  class="form-control" style="background-color:green;color:white"/>



<!-- /.col-lg-12 -->

</div>

</div>
                            </div>
</div>
								 	<table class="table table-striped" id="">

								 		<thead> 

                                         <tr> 
										 <th><input type="checkbox" id="old"> &nbsp;All</th>
										 
										 <th>Sl No</th>
<th>Name</th>
<th>Contact</th>
<th>Alt Contact</th>





</tr> 

									

										</thead> 

										 <tbody id = "show_data_b">




										 	

									

								

												</tbody>

											</table>
                                         

    



								
</form>
 

		</div>
<!-- /.col-lg-12 -->


                            </div><!-- /.table-responsive -->
						</div>
						
	
	
	
	
    
				
	
	
	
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
			<?php require_once('../footer.php'); ?>

			</div>
		
            <script>
function showlist_contact(){

    var contact_hv = $('#co_name').val();

  $.ajax({

	url:"hand_over_ajax.php",

	data:{contact_hv : contact_hv },

	type:'POST',

	success:function(response) {
		var resp = $.trim(response);                  

		$("#show_data_contact").html(resp);

	}

  });

}

</script>
<script>
function showlist_ben(){
    
    var beneficiary_hv = $('#b_name').val();

$.ajax({

  url:"hand_over_ajax2.php",

  data:{beneficiary_hv : beneficiary_hv },

  type:'POST',

  success:function(response) {
      var resp = $.trim(response);                  

      $("#show_data_b").html(resp);

  }

});

}

</script>
			<!-- /#wrapper -->

			<!-- Metis Menu Plugin JavaScript -->

					<script src="../js/metisMenu.min.js"></script>

			  <!-- Custom Theme JavaScript -->

					<script src="../js/startmin.js"></script>

</body>

</html>