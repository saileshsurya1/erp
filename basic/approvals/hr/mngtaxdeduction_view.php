<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php 

		  
		  if(isset($_GET['id'])){
			$viewid = $_GET['id'];
		  }
		 
		 $qry = mysqli_query($con, "SELECT x.*, y.sname, z.subtypenm, a.fullname FROM `hr_tax_deduction_master_basic_info` x,`prj_state` y,`fin_grouping_subtype` z, `mstr_emp` a WHERE x.state=y.id AND x.subtype=z.id AND x.status='1' AND x.created_by=a.id AND x.id='$viewid' ORDER BY x.id DESC"); 
			
		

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

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">



		

		 <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
		<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>


		<link rel="shortcut icon" href="../../images/favicon.png" />

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

<script>
$('.backbtn').click(function() {
    //alert("hi"); 
});​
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

                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success fw-bolder p-3 text-center">
                        Details of Monthly/Yearly Tax Deduction According to Salary Range
                        <span class="pull-right">
                           
                           <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-lg"></i></a>
                        </span>
                     </h4>
                  </div>
                     

                    <!-- /.col-lg-12 -->

                </div>

 	   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

		

<fieldset>

	<legend><h4><b>Basic Information:-</b></h4></legend>



	    <div class="col-lg-12">

			<div class="col-lg-4">				

				<div class="form-group">

				  <label for="created_by">Created By: </label>

						<?php
						echo $fetch->fullname;
						?>

				</div>

		    </div>

			<div class="col-lg-4">	

                <div class="form-group">

                  <label for="state">State: </label>

                      <?php echo $fetch->sname; ?>

				</div>

			</div>

             <div class="col-lg-4"> 

              <div class="form-group">

                <label for="subtype">Sub Type: </label>

                <?php echo $fetch->subtypenm; ?>

               </div>

             </div>

		</div>

        <div class="col-lg-12">

          <div class="col-lg-4">        

            <div class="form-group">

              <label for="apprv_status">Approval Status: </label>

              <?php if($fetch->approve_status == '0'){
				  echo "Pending";
			  } else if($fetch->approve_status == '1'){
				 echo "Approved"; 
			  } else if($fetch->approve_status == '2'){
				 echo "Rejected"; 
			  }?>

            </div>

           </div>

		   <div class="col-lg-4"> 

              <div class="form-group">

                <label for="approval_by">Approval/Rejection By: </label>

                <?php
			    if($fetch->approve_by == '0'){
					echo "Not Applicable";
				} else {			
				$nmqry = mysqli_query($con,"SELECT x.fullname FROM mstr_emp x, hr_tax_deduction_master_basic_info y WHERE x.id=y.approve_by AND y.id='$viewid'");
				$nmqry_ftch = mysqli_fetch_object($nmqry);
				
				echo $nmqry_ftch->fullname; 
				}
				?>

               </div>

            </div>

             <div class="col-lg-4"> 

              <div class="form-group">

                <label for="approve_date">Approval/Rejection Date: </label>

                <?php echo $fetch->approve_date; ?>

               </div>

             </div>

        </div>
		<div class="col-lg-12">

			<div class="col-lg-4">        

            <div class="form-group">

              <label for="created_on">Created On: </label>

              <?php 
			   echo $fetch->created_on; 		  
			  ?>

            </div>

           </div>
		   <div class="col-lg-4">        

            <div class="form-group">

              <label for="apprv_rjct_msg">Approve/Reject Remark: </label>

              <?php 
			   echo $fetch->aprv_reject_msg; 		  
			  ?>

            </div>

           </div>
		 </div>
		
		</fieldset>
		<fieldset>
		   <legend><h4><b>Tax Deduction Information:-</b></h4></legend>
		      <div class="panel-body">

                <div class="table-responsive">

                    <table class="table table-bordered">

                                        <thead> 

                                            <tr style="background-color:light pink;"> 

                                                <th>#</th>

                                                <th>Range From</th>

                                                <th>range To</th>

                                                <th>Yearly Amount</th>

                                                <th>April</th>
												
												<th>May</th>
												
												<th>June</th>
												
												<th>July</th>
												
												<th>August</th>
												
												<th>September</th>
												
												<th>October</th>
												
												<th>November</th>
												
												<th>December</th>
												
												<th>January</th>
												
												<th>February</th>
												
												<th>March</th>
												
											</tr> 

                                        </thead> 

                                         <tbody>

                                          <?php 

                      $dataquery = mysqli_query($con , "SELECT y.* FROM `hr_tax_deduction_master` y, `hr_tax_deduction_master_basic_info` z WHERE z.id='$viewid' AND y.unique_id=z.unique_id AND z.status = '1' ORDER BY y.id DESC");
					   
					     $i=1;

						while($row = mysqli_fetch_object($dataquery)){

                     ?>                  

										<tr> 

											<td><?php echo $i; ?></td> 

											<td> <?php echo $row->range_from;  ?></td>

											<td><?php echo $row->range_to;  ?></td> 

											<td>&#8377;<?php echo $row->yearly_amount;  ?></td>
											
											<td>&#8377;<?php echo $row->april;  ?></td> 

											<td>&#8377;<?php echo $row->may;  ?></td>
											
											<td>&#8377; <?php echo $row->june;  ?></td>

											<td>&#8377;<?php echo $row->july;  ?></td> 

											<td> &#8377;<?php echo $row->august;  ?></td>
											
											<td>&#8377;<?php echo $row->september; ?></td>
											
											<td>&#8377;<?php echo $row->october; ?></td>
											
											<td>&#8377;<?php echo $row->november; ?></td>
											
											<td>&#8377;<?php echo $row->december; ?></td>
											
											<td>&#8377;<?php echo $row->january; ?></td>
											
											<td> &#8377;<?php echo $row->february;  ?></td>

											<td>&#8377;<?php echo $row->march;  ?></td> 

										</tr> 


											<?php $i++;} ?>

                                             </tbody>

                    </table>

                </div>

            </div>
		</fieldset>

		
				<?php if(isset($_GET['page_id2'])) {

		if($fetch->approve_status == '0') {
		           ?>
					<button  class="btn btn-success btn-xs" style="font-weight: bold;" id="apprv<?php echo $fetch->id;?>">Approve</button>
                    <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject<?php echo $fetch->id;?>">Reject</button>					
			<?php }}?>
	

	
<script>
	$(document).on('click', '#reject<?php echo $fetch->id;?>', function(e) {
		//alert("hii");
            swal({
              title: 'Rejection Remark',
              input: 'textarea',
			  inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var rej_id = <?php echo $fetch->id;?>;
							if(msg != ''){
                                $.ajax({
                                    url:'mngtaxdeduction_aprvreject_msg.php',
                                    data:{message:msg,reject_id:rej_id},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        //alert(sd);
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:red;'>Rejected Successfully!</b>",
                  html: 'Your Submitted Message: ' + result.value
                }).then(function() {
				location.reload();
	});

              }
            });
        });
</script>

<script>

    $(document).on('click', '#apprv<?php echo $fetch->id;?>', function(e) {
		//alert("hii");
            swal({
              title: 'Approval Remark',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var aprv_id = <?php echo $fetch->id;?>;
							 if(msg != ''){
                                $.ajax({
                                    url:'mngtaxdeduction_aprvreject_msg.php',
                                    data:{aprv_msg:msg,aprv_id:aprv_id},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                      //alert(sd);  
                                    }

                                });
                            }
                swal({
                  type: 'success',
                  title: "<b style='color:red;'>Approved Successfully!</b>",
                  html: 'Your Submitted Message: ' + result.value
                }).then(function() {
				location.reload();
			});

              }
            });
        });
</script>


	</div>
<!--row ends here-->
</div>
<!-- /# page wrapper -->
<?php require_once('../../footer.php'); ?>
</div> 
<!-- /#wrapper -->
<!-- Metis Menu Plugin JavaScript -->
<script src="../../js/metisMenu.min.js"></script>
<!-- Custom Theme JavaScript -->
<script src="../../js/startmin.js"></script>

</body>

</html>