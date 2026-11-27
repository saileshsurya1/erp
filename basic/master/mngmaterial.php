<?php require_once('../auth.php');
require_once('../config.php'); 
?>

<?php
if(isset($_POST['approvedata1'])){
	 $id=$_POST['approve1_id'];

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];
	
     $upqry="UPDATE prj_material SET status = '1' WHERE id =".$id;
    $sql1 = mysqli_query($con , $upqry);
if($sql1){
    $query1="INSERT INTO prj_material_message_history (meterial_id,message,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id',1)";
    $sql = mysqli_query($con , $query1);
}
}
	?>
<?php
if(isset($_POST['approvedata'])){

	$id=$_POST['approve_id2'];

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];
	
	$upqry="UPDATE prj_material SET status = '2' WHERE id =".$id;
    $sql1 = mysqli_query($con , $upqry);
    if($sql1){
        $query1="INSERT INTO prj_material_message_history (meterial_id,message,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id',2)";
        $sql = mysqli_query($con , $query1);
    }
	
}
	?>
<?php
if(isset($_POST['rejectdata'])){

	$id=$_POST['reject_id'];

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];

	$upqry="UPDATE prj_material SET status = '4' WHERE id =".$id;
    $sql1 = mysqli_query($con , $upqry);
    if($sql1){
        $query1="INSERT INTO prj_material_message_history (meterial_id,message,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id',4)";
        $sql = mysqli_query($con , $query1);
    }
	
}
	?>
	<?php
if(isset($_POST['recheckdata'])){

	$id=$_POST['recheck_id'];

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];

	$upqry="UPDATE prj_material SET status = 3 WHERE id =".$id;
    $sql1 = mysqli_query($con , $upqry);
    if($sql1){
        $query1="INSERT INTO prj_material_message_history (meterial_id,message,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id',3)";
        $sql = mysqli_query($con , $query1);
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

                        <h4 class="page-header">Manage Material Name</h4>
						
                    </div>

                    <div class="row">
					
					<div class="col-lg-12">

            		<div class="panel panel-default">
					
					<div class="panel-heading">

                                <span>
                                <button onClick='javascript:location.href="addmaterial.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD MATERIAL NAME</button>
								</span>
								

					</div>

							<!-- panel heading ends-->

						<div class="panel-body">
                        <?php
                          $total_item = mysqli_query($con, "SELECT * FROM prj_material");
                          $item_count=mysqli_num_rows($total_item);
                          $approved_item = mysqli_query($con, "SELECT * FROM prj_material WHERE status = '1'");
                          $approved_item_count=mysqli_num_rows($approved_item);
                          $item1p = mysqli_query($con, "SELECT * FROM prj_material WHERE update_status = 0 AND status = '0'");
                          $item1p_count=mysqli_num_rows($item1p);
                          $item2p = mysqli_query($con, "SELECT * FROM prj_material WHERE update_status = 1 AND status = '0'");
                          $item2p_count=mysqli_num_rows($item2p);
                          ?>
							<ul class="nav nav-tabs" style="margin:10px;">
							       <!---OD--->
								  
                                   <li class="active">
									<a href="#all" data-toggle="tab"><b>All List</b><br><center><small style="color:#f72f04"><?php echo $item_count;?></small></center></a>
                                    </li>
                                    
                                   
                                    <li>
									<a href='#all_cl' data-toggle='tab'><b>My Pending List</b><br><center><small style="color:#f72f04">
                                    <?php
                                    if(in_array($_SESSION['ERP_SESS_ID'], array("52"))){
                                       echo $item1p_count;
                                    }else if(in_array($_SESSION['ERP_SESS_ID'], array("82"))){
                                       echo $item2p_count;
                                    }
                                ?></small></center>
                                </a>
									
                                    </li>

                                    <li>
									<a href='#approved' data-toggle='tab'><b>Approved List</b><br><center><small style="color:#f72f04"><?php echo $approved_item_count;?></small></center></a>
									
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

<th>Sl.no</th>

<th>Material Name</th>

<!-- <th>Under</th> -->

<th>Unit Of Measurement</th>

<th>HSN</th>

<th>Last Purchased Price</th>

<th>Last Purchased Date</th>

<th>Last Purchased Vendor Name</th>

<th>Code</th>

<th>Created On</th>

<th>Created By</th>

<th>Status</th>

<th>Operations</th>

</th>  
        </tr>


										</thead> 
										

												<tbody id="all_data_show_new">
												<?php
												   
													  $result = mysqli_query($con,"SELECT * FROM `prj_material` ORDER BY `id` DESC"); 
													

// $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,z.id as unik FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$sub_id' ORDER BY z.`id` ASC"); 


$i=1; 

while($fetch=mysqli_fetch_object($result))

{	

?>

<tr> 

<td><?php echo $i; ?></td> 

<td><?php echo $fetch->material_name; ?></td>

<!-- <td> 

<?php 
// if(($fetch->subcategory_id) != ''){
// if(($fetch->subcategory_id) == 'Primary'){
//    echo  'Primary';

// }else{
//     $category = mysqli_query($con,"SELECT x.name FROM prj_subcategory x,prj_material y WHERE y.id = $fetch->id AND x.id = y.subcategory_id");
//     $category_s = mysqli_fetch_object($category);
//     echo $category_s->name;  
// }
// }


//category = mysqli_query($con,"SELECT x.name FROM prj_subcategory x,prj_material y WHERE y.id = $fetch->id AND x.id = y.subcategory_id");
  // $category_s = mysqli_fetch_object($category);
    // $category_s->name;  


//echo $result = ($fetch->subcategory_id  =='Primary') ? $category_s->name : '' ;
?>

</td>-->

<td><?php echo $fetch->uom; ?></td>

<td><?php echo $fetch->hsn_code; ?></td>

<td><?php echo $fetch->lpp; ?></td>

<td><?php echo $fetch->lpd; ?></td>

<td><?php echo $fetch->lpv; ?></td>

<td><?php echo $fetch->code; ?></td>

<td><?php echo $fetch->created_on; ?></td>

<td><?php 

$splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->created_by'");

            $fthst = mysqli_fetch_object($splyqr);

            echo $fthst->fullname;
?></td>
<td><?php 
if((($fetch->status) == '0') && (($fetch->update_status) == 0) ) { echo "<b style='color:#0b86f1'>Waiting For Approve</b>";}
else if((($fetch->update_status) == 1) && (($fetch->status) == '0') ) { echo "<b style='color:#fca10d'>Frist Stage Approved</b>" ;}
else if(($fetch->status) == '1' ) { echo "<b style='color:green'>All Stage Approved</b>" ;}
else if(($fetch->update_status) == 4 ) { echo "<b style='color:#fc0d37'>Reject</b>" ;}
else if(($fetch->update_status) == 3 ) { echo "<b style='color:#d5b406'>Recheck</b>" ;}
?></td>
<td nowrap="">
    
<?php if((($fetch->update_status) == 3) && (in_array($_SESSION['ERP_SESS_ID'], array("$fetch->created_by")))){?>	
	<a href="addmaterial.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Recheck</b></a>
	<?php }?>
 <a href="viewmaterial.php?p_id=<?php echo $fetch->id;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>view</b></a>


  <!--   <a href="mngmaterial.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->

</td>

 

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

<th>Sl.no</th>

<th>Material Name</th>

<!-- <th>Under</th> -->

<th>Unit Of Measurement</th>

<th>HSN</th>

<th>Last Purchased Price</th>

<th>Last Purchased Date</th>

<th>Last Purchased Vendor Name</th>

<th>Code</th>

<th>Created On</th>

<th>Created By</th>

<th>Operations</th>

</th>  
        </tr>

									

										</thead> 

										 <tbody>


										 <?php 
                           if(in_array($_SESSION['ERP_SESS_ID'], array("52"))){

                            $query = mysqli_query($con , "SELECT * FROM prj_material WHERE prj_material.update_status = 0 AND status = '0' ORDER BY prj_material.`id` ASC");
								 
						   }else if(in_array($_SESSION['ERP_SESS_ID'], array("82"))){	  

                            $query = mysqli_query($con , "SELECT * FROM prj_material WHERE prj_material.update_status = 1 AND status = '0' ORDER BY prj_material.`id` ASC");

						   }

										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
								<tr> 

<td><?php echo $i; ?></td> 

<td><?php echo $fetch->material_name; ?></td>
<!-- 
<td></td> -->

<td><?php echo $fetch->uom; ?></td>

<td><?php echo $fetch->hsn_code; ?></td>

<td><?php echo $fetch->lpp; ?></td>

<td><?php echo $fetch->lpd; ?></td>

<td><?php echo $fetch->lpv; ?></td>

<td><?php echo $fetch->code; ?></td>

<td><?php echo $fetch->created_on; ?></td>

<td><?php 

$splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->created_by'");

            $fthst = mysqli_fetch_object($splyqr);

            echo $fthst->fullname;
?></td>

<td><a href="viewmaterial.php?p_id=<?php echo $fetch->id;?>"style='text-decoration:none' class='btn btn-info btn-xs'><b>view</b></a>
<?php if((($fetch->update_status) == 0) && (($fetch->status) == '0')){?>
<button class="btn btn-warning btn-xs approve_stage1" data-type="<?php echo $fetch->id ?>">Approve</button>
<?php } else if((($fetch->update_status) == 1) && (($fetch->status) == '0')){?>
	<button class="btn btn-warning btn-xs approve_2nd" data-type="<?php echo $fetch->id ?>">Approve</button>
	<?php }?>
<button style="text-decoration:none;" data-type="<?php echo $fetch->id ?>" class="btn btn-success btn-xs recheck"><b>Recheck</b></button>
<button style="text-decoration:none;" data-type="<?php echo $fetch->id ?>" class="btn btn-danger btn-xs reject"><b>Reject</b></button>
<!-- <button class="btn btn-danger btn-xs" data-type="<?php echo $fetch->id; ?>" data-title="4" onclick = "reject(this)">Reject</button> -->
</td>

</tr>	

								<?php $i++; } ?>

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
						
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
    
				
    <!-- Approve 1st POP UP FORM (Bootstrap MODAL) -->
	<div class="modal fade" id="approve1modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="approve1_id" id="approve1_id">
						<div class="form-group">
                            <label>Message</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Message" required=""></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="approvedata1" name="approvedata1" class="btn btn-primary">Approve</button>
						<!-- <button type="submit" id="rejectdata" name="rejectdata" class="btn btn-danger">Reject</button> -->
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.approve_stage1').on('click', function () {

                $('#approve1modal').modal('show');

				var data = this.getAttribute('data-type');

                $('#approve1_id').val(data);
                
            });
        });
    </script>
 <!-- Approve 2st POP UP FORM (Bootstrap MODAL) -->
 <div class="modal fade" id="approvemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="approve_id2" id="approve_id2">
						<div class="form-group">
                            <label>Message</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Message" required=""></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="approvedata" name="approvedata" class="btn btn-primary">Approve</button>
						<!-- <button type="submit" id="rejectdata" name="rejectdata" class="btn btn-danger">Reject</button> -->
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.approve_2nd').on('click', function () {

                $('#approvemodal').modal('show');

				var data = this.getAttribute('data-type');

                console.log(data);

                $('#approve_id2').val(data);
                
            });
        });
    </script>
	<!-- Reject POP UP FORM (Bootstrap MODAL) -->
	<div class="modal fade" id="rejectmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="reject_id" id="reject_id">
						<div class="form-group">
                            <label>Message</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Message" required=""></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <!-- <button type="submit" id="approvedata" name="approvedata" class="btn btn-primary">Approve</button> -->
						<button type="submit" id="rejectdata" name="rejectdata" class="btn btn-danger">Reject</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.reject').on('click', function () {

                $('#rejectmodal').modal('show');

				var data = this.getAttribute('data-type');

                $('#reject_id').val(data);
                
            });
        });
    </script>	

	<!-- Recheck POP UP FORM (Bootstrap MODAL) -->
	<div class="modal fade" id="recheckmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="recheck_id" id="recheck_id">
						<div class="form-group">
                            <label>Message</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Message" required=""></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <!-- <button type="submit" id="approvedata" name="approvedata" class="btn btn-primary">Approve</button> -->
						<button type="submit" id="recheckdata" name="recheckdata" class="btn btn-success">Recheck</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.recheck').on('click', function () {

                $('#recheckmodal').modal('show');

                var data = this.getAttribute('data-type');

                $('#recheck_id').val(data);
                
            });
        });
    </script>	
<!--------------------------------------All_cl tabs table --start----------------------------------------------------->							
									

<div class="tab-pane fade" id="approved">
							<div class="table-responsive">

								 	<table class="table table-striped" id="pending_cl_hr_request_table">

								 		<thead> 

                                         <tr> 

<th>Sl.no</th>

<th>Material Name</th>

<!-- <th>Under</th>
 -->
<th>Unit Of Measurement</th>

<th>HSN</th>

<th>Last Purchased Price</th>

<th>Last Purchased Date</th>

<th>Last Purchased Vendor Name</th>

<th>Code</th>

<th>Created On</th>

<th>Created By</th>

<th>Operations</th>

</th>  
        </tr>

									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT * FROM prj_material WHERE prj_material.status = '1' ORDER BY prj_material.`id` ASC");
								 
										  

								


										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
			
            <tr> 

<td><?php echo $i; ?></td> 

<td><?php echo $fetch->material_name; ?></td>

<!-- <td></td>
 -->
<td><?php echo $fetch->uom; ?></td>

<td><?php echo $fetch->hsn_code; ?></td>

<td><?php echo $fetch->lpp; ?></td>

<td><?php echo $fetch->lpd; ?></td>

<td><?php echo $fetch->lpv; ?></td>

<td><?php echo $fetch->code; ?></td>

<td><?php echo $fetch->created_on; ?></td>

<td><?php 

$splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->created_by'");

            $fthst = mysqli_fetch_object($splyqr);

            echo $fthst->fullname;
?></td>

<td><a href="viewmaterial.php?p_id=<?php echo $fetch->id;?>"style='text-decoration:none' class='btn btn-info btn-xs'><b>view</b></a>

</td>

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
			<?php require_once('../footer.php'); ?>

			</div>

			<!-- /#wrapper -->

			<!-- Metis Menu Plugin JavaScript -->

					<script src="../js/metisMenu.min.js"></script>

			  <!-- Custom Theme JavaScript -->

					<script src="../js/startmin.js"></script>

</body>

</html>
<!-- 
            ::Page Nomenclature::

            # Module Name: Project  Master
            # Page Name: mngcategory.php
            # About Page: Category List view show.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-12-28 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: prj_category,
        --> 