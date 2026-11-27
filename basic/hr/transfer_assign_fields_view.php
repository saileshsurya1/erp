<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

		<?php 
		  /*$viewid=$_GET['viewid'];
		  $sql1 = mysqli_query("SELECT `ref_id` FROM hr_employee_service_register_demo WHERE id='$viewid'");
		  $res1 = mysqli_fetch_object($sql1);*/
		  
		  if(isset($_GET['viewid'])){
			$viewid = $_GET['viewid'];
		  }
		  if(isset($_GET['type'])){
			$typee = $_GET['type']; 
          }
		  if($typee == 'old'){
		  $qry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, f.fullname, o.organisation FROM `hr_employee_service_register_demo_transfer` x, `hr_location` z, `hr_department` d, prj_organisation o,`mstr_emp` f WHERE x.`location_id` = z.`id` AND x.`department_id` = d.`id` AND x.`dept_head`=f.`id` AND x.`org_nm`=o.`id` AND x.`emp_name` = '$viewid'");
		  }
		  else if($typee == 'new'){
		  $qry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, f.fullname, o.organisation FROM `hr_employee_service_register_demo_transfer` x, `hr_location` z, `hr_department` d, prj_organisation o, `mstr_emp` f WHERE x.`location_id` = z.`id` AND x.`department_id` = d.`id` AND x.`dept_head`=f.`id` AND x.`org_nm`=o.`id` AND x.`ref_id` = '$viewid'");	  
		  }

          $fetch = mysqli_fetch_object($qry);
		?>  



<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>View Details: Suryam Group</title>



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



		

		 <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../js/bootstrap.min.js"></script>

		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
		<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>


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
$('.backbtn').click(function() {
    //alert("hi"); 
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

                        <h4 class="page-header">Transfer Details</h4>

                        <span style="float:right;">

    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

    </span>

    

                    </div>

                     

                    <!-- /.col-lg-12 -->

                </div>

 	   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

		

<fieldset>

	           <legend><h5><b>Current Details:-</b></h5></legend>



	    <div class="col-lg-12">

			<div class="col-lg-4">				

				<div class="form-group">

				  <label for="employee_name">Employee Name: </label>

						<?php
						if($fetch->ref_id != 0){
							//echo "hii";
						 $qry1 = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `mstr_ref_id`='$fetch->ref_id'");	
						//$qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `mstr_ref_id` = '$fetch->ref_id'");
						$ftch = mysqli_fetch_object($qry1);
						echo $ftch->fullname;
						} else {
						$qry2 = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->emp_name'");
						$qry_res2 = mysqli_fetch_object($qry2);	
						echo $qry_res2->fullname;
						}
						?>

				</div>

		   </div>

			<div class="col-lg-4">	

                <div class="form-group">

                  <label for="department">Department: </label>

						<?php echo $fetch->dept_name; ?>

				</div>

			</div>

             <div class="col-lg-4"> 

              <div class="form-group">

                <label for="designation">Designation: </label>

                <?php echo $fetch->position; ?>

               </div>

             </div>

		</div>

        <div class="col-lg-12">

			<div class="col-lg-4">        

				<div class="form-group">

				  <label for="from_date">From Date: </label>

				  <?php echo $fetch->transfer_frm_dt; ?>

				</div>

           </div>
		<div class="col-lg-4">
			<div class="form-group">

               <label for="last_updated_dt">Last Update Date: </label>

               <?php echo $fetch->transfer_last_updt_dt; ?>

            </div>
		</div>
		<div class="col-lg-4">        

            <div class="form-group">

              <label for="dept_head">Department Head: </label>

              <?php echo $fetch->fullname; ?>

            </div>

           </div>
		</div>
		
		<div class="col-lg-12">
			<div class="col-lg-4">        

				<div class="form-group">

				  <label for="Location">Location: </label>

				  <?php echo $fetch->lname; ?>

				</div>

            </div>
			<div class="col-lg-4">        

				<div class="form-group">

				  <label for="Organisation">Organisation: </label>

				  <?php echo $fetch->organisation; ?>

				</div>

            </div>
			<div class="col-lg-4"> 

              <div class="form-group">

                <label for="approval_status">HR Approve/Reject Status: </label>

                <b color="red"><?php echo $fetch->transfer_last_status_hr; ?></b>

               </div>

            </div>

            
        </div>
		
		<div class="col-lg-12">
			
			<div class="col-lg-4"> 

              <div class="form-group">

                <label for="approve_date">HR Approval Date: </label>

                <?php echo $fetch->transfer_hr_apprv_rjctn_dt; ?>

               </div>

            </div>  


			<div class="col-lg-4">
			  <div class="form-group">

              <label for="hr_Apprv_reject_remark">HR Approve/Reject Remark: </label>

              <?php echo $fetch->transfer_hr_apprv_rjctn_msg; ?>

              </div>
		    </div>
			<div class="col-lg-4">
				<div class="form-group">

				  <label for="sadmin_Apprv_reject_status">SAdmin Approve/Reject Status: </label>

				  <?php echo $fetch->transfer_last_status_sadmin; ?>

				</div>
			</div>
		
		

        </div>
		
		<div class="col-lg-12">
		    <div class="col-lg-4">
				<div class="form-group">

				  <label for="sadmin_Apprv_reject_date">SAdmin Approve/Reject Date: </label>

				  <?php echo $fetch->transfer_sadmin_apprv_rjctn_dt; ?>

				</div>
			</div>	
		
			<div class="col-lg-4">
				<div class="form-group">

              <label for="sadmin_Apprv_reject_remark">SAdmin Approve/Reject Remark: </label>

              <?php echo $fetch->transfer_sadmin_apprv_rjctn_msg; ?>

				</div>
			</div>
			<div class="col-lg-4">
				<div class="form-group">
					<label for="vertical_head">Current Vertical Head: </label>
					<?php 
					  $gt_vhd = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->vert_head'");
					  $ftch_vhd = mysqli_fetch_object($gt_vhd);
					  echo $ftch_vhd->fullname;			  
					  ?>
				</div>
			</div> 
		</div>
		<div class="col-lg-12">
			<div class="col-lg-4">
				<div class="form-group">
					<label for="ctc">CTC: </label>
					<?php echo $fetch->total_ctc; ?>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="form-group">
					<label for="pf">PF: </label>
					<?php echo $fetch->pf; ?>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="form-group">
					<label for="esi">ESI: </label>
					<?php echo $fetch->esi; ?>
				</div>
			</div>
		</div>
		<div class="col-lg-12">
			<div class="col-lg-4">
				<div class="form-group">
					<label for="consolidated">Consolidated: </label>
					<?php echo $fetch->consolidated_or_not; ?>
				</div>
			</div>
		</div>
	</fieldset>

		
				<?php if(isset($_GET['page_id'])) {

			//$adminID = array("1","2","8", "12","16","18","19","24","42","53","74","82","89","174","175","312","427","215","216","329"); 
	
		  //if (in_array($_SESSION['ERP_SESS_ID'], $adminID) && $fetchview->status !== '0') { 
		  if($fetch->transfer_last_status_hr == 'Pending') {
			  if($typee == 'old'){ ?>
				  <button  class="btn btn-success btn-xs" style="font-weight: bold;" id="apprv<?php echo $fetch->emp_name;?>">Approve</button>
				  <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject<?php echo $fetch->emp_name;?>">Reject</button>
			  <?php } else if($typee == 'new'){ ?>
			      <button  class="btn btn-success btn-xs" style="font-weight: bold;" id="apprv<?php echo $fetch->ref_id;?>">Approve</button>
				  <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject<?php echo $fetch->ref_id;?>">Reject</button>
              <?php } ?>			  
			  <?php }}//}?>
		  
		  <?php if(isset($_GET['page_id2'])) {

			//$adminID = array("1","2","8", "12","16","18","19","24","42","53","74","82","89","174","175","312","427","215","216","329"); 
	
		  //if (in_array($_SESSION['ERP_SESS_ID'], $adminID) && $fetchview->status !== '0') { 
		  if($fetch->transfer_last_status_sadmin == 'Pending') {
			  if($typee == 'old'){
		  ?>       <button  class="btn btn-success btn-xs" style="font-weight: bold;" id="apprv2<?php echo $fetch->emp_name;?>">Approve</button>
				   <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject2<?php echo $fetch->emp_name;?>">Reject</button>
		  <?php } else if($typee == 'new'){?>
		           <button  class="btn btn-success btn-xs" style="font-weight: bold;" id="apprv2<?php echo $fetch->ref_id;?>">Approve</button>
				   <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject2<?php echo $fetch->ref_id;?>">Reject</button>
          <?php } ?>		  
		  <?php }}//}?>
	<?php if($typee == 'old'){ ?>	  
	<script>
    $(document).on('click', '#reject<?php echo $fetch->emp_name;?>', function(e) {
		//alert("hii");
            swal({
              title: 'Rejection Remark',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              /*preConfirm: (email) => {
                return new Promise((resolve) => {
                  setTimeout(() => {
                    if (email === 'example@email.com') {
                      swal.showValidationError(
                        'This email is already taken.'
                      )
                    }
                    resolve()
                  }, 2000)
                })
              },*/
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var rej_id = <?php echo $fetch->emp_name;?>;
							 var emp_typ = 'old';
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'transfer_check_apprv_reject_msg.php',
                                    data:{message:msg,reject_id:rej_id,type:emp_typ},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:red;'>Rejected Successfully!</b>",
                  html: 'Your Submitted Message: ' + result.value
                }).then(function() {
				location.reload();
	//window. location = "<?php echo SITE_URL; ?>/basic/hr/assign_fields_view.php?viewid=<?php echo $viewid;?>";
	});

              }
            });
        });
</script>		
    <script>

    $(document).on('click', '#apprv<?php echo $fetch->emp_name;?>', function(e) {
		//alert("hii");
            swal({
              title: 'Approval Remark',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              /*preConfirm: (email) => {
                return new Promise((resolve) => {
                  setTimeout(() => {
                    if (email === 'example@email.com') {
                      swal.showValidationError(
                        'This email is already taken.'
                      )
                    }
                    resolve()
                  }, 2000)
                })
              },*/
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var aprv_id = '<?php echo $fetch->emp_name;?>';
							 var emp_typ_aprv = 'old';
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'transfer_check_apprv_reject_msg.php',
                                    data:{aprv_msg:msg,aprv_id:aprv_id,apprv_type:emp_typ_aprv},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        //alert("sd");
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:red;'>Approved Successfully!</b>",
                  html: 'Your Submitted Message: ' + result.value
                }).then(function() {
				location.reload();
	//window. location = "<?php echo SITE_URL; ?>/basic/hr/assign_fields_view.php?viewid=<?php echo $viewid;?> & //page_id=pending";
	});

              }
            });
        });
</script>
    <?php } else if($typee == "new"){ ?>
	<script>
    $(document).on('click', '#reject<?php echo $fetch->ref_id;?>', function(e) {
		//alert("hii");
            swal({
              title: 'Rejection Remark',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              /*preConfirm: (email) => {
                return new Promise((resolve) => {
                  setTimeout(() => {
                    if (email === 'example@email.com') {
                      swal.showValidationError(
                        'This email is already taken.'
                      )
                    }
                    resolve()
                  }, 2000)
                })
              },*/
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var rej_id = '<?php echo $fetch->ref_id;?>';
							 var emp_typ = 'new';
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'transfer_check_apprv_reject_msg.php',
                                    data:{message:msg,reject_id:rej_id,type:emp_typ},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:red;'>Rejected Successfully!</b>",
                  html: 'Your Submitted Message: ' + result.value
                }).then(function() {
				location.reload();
	//window. location = "<?php echo SITE_URL; ?>/basic/hr/assign_fields_view.php?viewid=<?php echo $viewid;?>";
	});

              }
            });
        });
</script>		
    <script>

    $(document).on('click', '#apprv<?php echo $fetch->ref_id;?>', function(e) {
		//alert("hii");
            swal({
              title: 'Approval Remark',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              /*preConfirm: (email) => {
                return new Promise((resolve) => {
                  setTimeout(() => {
                    if (email === 'example@email.com') {
                      swal.showValidationError(
                        'This email is already taken.'
                      )
                    }
                    resolve()
                  }, 2000)
                })
              },*/
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var aprv_id = '<?php echo $fetch->ref_id;?>';
							 var emp_typ_aprv = 'new';
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'transfer_check_apprv_reject_msg.php',
                                    data:{aprv_msg:msg,aprv_id:aprv_id,apprv_type:emp_typ_aprv},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:red;'>Approved Successfully!</b>",
                  html: 'Your Submitted Message: ' + result.value
                }).then(function() {
				location.reload();
	//window. location = "<?php echo SITE_URL; ?>/basic/hr/assign_fields_view.php?viewid=<?php echo $viewid;?> & //page_id=pending";
	});

              }
            });
        });
</script>
<?php } ?>


<!--for sadmin approval and rejection-->
<?php if($typee == 'old'){ ?>

<script>

    $(document).on('click', '#reject2<?php echo $fetch->emp_name;?>', function(e) {
		//alert("hii");
            swal({
              title: 'Rejection Remark',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              /*preConfirm: (email) => {
                return new Promise((resolve) => {
                  setTimeout(() => {
                    if (email === 'example@email.com') {
                      swal.showValidationError(
                        'This email is already taken.'
                      )
                    }
                    resolve()
                  }, 2000)
                })
              },*/
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var rej_id = '<?php echo $fetch->emp_name;?>';
							 var emp_typ2 = 'old';
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'transfer_check_apprv_reject_msg_sadmin.php',
                                    data:{message:msg,reject_id:rej_id,type2:emp_typ2},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:red;'>Rejected Successfully!</b>",
                  html: 'Your Submitted Message: ' + result.value
                }).then(function() {
				location.reload();
	//window. location = "<?php echo SITE_URL; ?>/basic/hr/assign_fields_view.php?viewid=<?php echo $viewid;?>";
	});

              }
            });
        });
</script>		

<script>

    $(document).on('click', '#apprv2<?php echo $fetch->emp_name;?>', function(e) {
		//alert("hii");
            swal({
              title: 'Approval Remark',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              /*preConfirm: (email) => {
                return new Promise((resolve) => {
                  setTimeout(() => {
                    if (email === 'example@email.com') {
                      swal.showValidationError(
                        'This email is already taken.'
                      )
                    }
                    resolve()
                  }, 2000)
                })
              },*/
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var aprv_id = '<?php echo $fetch->emp_name;?>';
							 var emp_typ_aprv2 = 'old';
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'transfer_check_apprv_reject_msg_sadmin.php',
                                    data:{aprv_msg:msg,aprv_id:aprv_id,apprv_type2:emp_typ_aprv2},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        alert(sd);
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:red;'>Approved Successfully!</b>",
                  html: 'Your Submitted Message: ' + result.value
                }).then(function() {
				location.reload();
	//window. location = "<?php echo SITE_URL; ?>/basic/hr/assign_fields_view.php?viewid=<?php echo $viewid;?> & //page_id=pending";
	});

              }
            });
        });
</script>
<?php } else if($typee == 'new'){ ?>
<script>

    $(document).on('click', '#reject2<?php echo $fetch->ref_id;?>', function(e) {
		//alert("hii");
            swal({
              title: 'Rejection Remark',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              /*preConfirm: (email) => {
                return new Promise((resolve) => {
                  setTimeout(() => {
                    if (email === 'example@email.com') {
                      swal.showValidationError(
                        'This email is already taken.'
                      )
                    }
                    resolve()
                  }, 2000)
                })
              },*/
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var rej_id = '<?php echo $fetch->ref_id;?>';
							 var emp_typ2 = 'new';
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'transfer_check_apprv_reject_msg_sadmin.php',
                                    data:{message:msg,reject_id:rej_id,type2:emp_typ2},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:red;'>Rejected Successfully!</b>",
                  html: 'Your Submitted Message: ' + result.value
                }).then(function() {
				location.reload();
	//window. location = "<?php echo SITE_URL; ?>/basic/hr/assign_fields_view.php?viewid=<?php echo $viewid;?>";
	});

              }
            });
        });
</script>		

<script>

    $(document).on('click', '#apprv2<?php echo $fetch->ref_id;?>', function(e) {
		//alert("hii");
            swal({
              title: 'Approval Remark',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              /*preConfirm: (email) => {
                return new Promise((resolve) => {
                  setTimeout(() => {
                    if (email === 'example@email.com') {
                      swal.showValidationError(
                        'This email is already taken.'
                      )
                    }
                    resolve()
                  }, 2000)
                })
              },*/
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var aprv_id = '<?php echo $fetch->ref_id;?>';
							 var emp_typ_aprv2 = 'new';
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'transfer_check_apprv_reject_msg_sadmin.php',
                                    data:{aprv_msg:msg,aprv_id:aprv_id,apprv_type2:emp_typ_aprv2},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        alert(sd);
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:red;'>Approved Successfully!</b>",
                  html: 'Your Submitted Message: ' + result.value
                }).then(function() {
				location.reload();
	//window. location = "<?php echo SITE_URL; ?>/basic/hr/assign_fields_view.php?viewid=<?php echo $viewid;?> & //page_id=pending";
	});

              }
            });
        });
</script>
<?php } ?>	
<!--for sadmin approval and rejection-->
		
		<?php
		if($typee == 'new'){
        $chkqry = mysqli_query($con,"SELECT * FROM `hr_assignment_promotion_archive` WHERE promo_new_emp_id = '$viewid'");
		} else if($typee == 'old'){
		$chkqry = mysqli_query($con,"SELECT * FROM `hr_assignment_promotion_archive` WHERE employee_name = '$viewid'");	
		}
        $countdta = mysqli_num_rows($chkqry);
		if($countdta>0){
		?>
        <fieldset><legend><h5><b>Previous Details:-</b></h5></legend>

           

            <div class="panel-body">

                <div class="table-responsive">

                    <table class="table table-bordered">

                                        <thead> 

                                            <tr style="background-color:#a99595bd;"> 

                                                <th>#</th>

                                                <th>Employee Name</th>

                                                <th>From Date</th>
												
												<!--<th>Grade</th>-->
												
												<th>Department</th>
												
												<th>Designation</th>
												
												<th>Department Head</th>
												
												<th>Location</th>
												
												<th>Organisation</th>
												
												<th>Last Updated Date</th>
												
												<th>HR Approval/Rejection Status</th>
												
												<th>HR Approval/Rejection Date</th>
												
												<th>HR Remark(Approval/Rejection)</th>
												
												<th>SAdmin Approval/Rejection Status</th>
												
												<th>SAdmin Approval/Rejection Date</th>
												
												<th>SAdmin Remark(Approval/Rejection)</th>
												
												<th>Former Vertical Head</th>
											</tr> 

                                        </thead> 

                                         <tbody>

                                          <?php 

                      
					  if($typee == 'new'){
                      $olddataquery = mysqli_query($con , "SELECT y.*, a.fullname, o.organisation, c.dept_name, d.lname  FROM `prj_organisation` o, `hr_department` c, `hr_location` d, `mstr_emp` a, `hr_assignment_promotion_archive` y WHERE y.`org_nm`=o.`id` AND y.`department`=c.`id` AND y.`dept_head` = a.`id` AND y.`location` = d.`id` AND y.`promo_new_emp_id` = '$viewid' AND y.`status` = '1' AND y.form_type='T' ORDER BY created_on DESC");
                          
					  } else if($typee == 'old'){
					  $olddataquery = mysqli_query($con , "SELECT y.*, a.fullname, o.organisation, c.dept_name, d.lname  FROM `prj_organisation` o, `hr_department` c, `hr_location` d, `mstr_emp` a, `hr_assignment_promotion_archive` y WHERE y.`org_nm`=o.`id` AND y.`department`=c.`id` AND y.`dept_head` = a.`id` AND y.`location` = d.`id` AND y.`employee_name` = '$viewid' AND y.`status` = '1' AND y.form_type='T' ORDER BY created_on DESC");	 
                         
					  }
                          $i=1;

						while($row = mysqli_fetch_object($olddataquery)){

                     ?>                  

										<tr> 

											<td><?php echo $i; ?></td> 

											<td>
											<?php 
											if($typee == 'old') {
											$qry = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE id = '$row->employee_name'");
											} else if($typee == 'new'){
											$qry = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE mstr_ref_id = '$row->promo_new_emp_id'");	
											}
											$res = mysqli_fetch_object($qry);
											echo $res->fullname;  
											?>
											</td>

											<td><?php echo $row->from_dt;  ?></td>
											
											<!--<td> <?php //echo $row->grade_name;  ?></td>-->

											<td><?php echo $row->dept_name;  ?></td> 

											<td><?php echo $row->designation;  ?></td>
											
											<td> <?php echo $row->fullname;  ?></td>

											<td><?php echo $row->lname;  ?></td> 
											
											<td><?php echo $row->organisation;  ?></td>
											
											<!--<td> &#8377;<?php// echo $row->ctc;  ?></td>-->

											<!--<td> <?php //echo $row->consolidated_or_not;  ?></td>

											<td><?php //echo $row->pf;?></td> 

											<td><?php //echo $row->esi;?></td>-->
											
											<td><?php echo $row->promotion_last_updt_dt;  ?></td>
											
											<td><?php echo $row->promotion_last_status_hr;  ?></td>
											
											<td><?php echo $row->promotion_hr_apprv_rjctn_dt;  ?></td>
											
											<th><?php echo $row->promotion_hr_apprv_rjctn_msg;  ?></th>
											
											<td><?php echo $row->promotion_last_status_sadmin;  ?></td>
											
											<td><?php echo $row->promotion_sadmin_apprv_rjctn_dt;  ?></td>
											
											<td><?php echo $row->promotion_sadmin_apprv_rjctn_msg;  ?></td>
											
											<td><?php 
											$vtclhdid = $row->vertical_hd;
											$dta_qry = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id` = '$vtclhdid'");
											$ftch_qry = mysqli_fetch_object($dta_qry);
											echo $ftch_qry->fullname;
											?></td>


                                        </tr> 


											<?php $i++;} ?>

                                             </tbody>

                    </table>

                </div>

            </div>

        </fieldset>
<?php } else { ?>
	<fieldset><legend><h5><b>Previous Details:-</b></h5></legend>
	<h4 style="color:red;"><b><i>No Previous Data has been Updated Yet!!! ll be Updated after Final Approval...</i></b></h4>
	</fieldset>
<?php } ?>
        
	</div>



			<!--row ends here-->

            </div>

            <!-- /# page wrapper -->

	



		<?php require_once('../footer.php'); ?>



		</div> 

		<!-- /#wrapper -->
		<!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>

</body>

</html>