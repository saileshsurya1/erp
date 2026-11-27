<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php include('../conditionsformatrix.php'); ?>

<?php include('../functions.php'); ?>

<?php require_once('../../workflownotif.php'); ?>


<?php
if(isset($_POST['approvedata1'])){
	$id=$_POST['approve1_id'];

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];
	
    $upqry="UPDATE prj_subcategory SET status = '1' WHERE id =".$id;
    $sql1 = mysqli_query($con , $upqry);
    if($sql1){
        $query1="INSERT INTO prj_subcategory_message_history (subcategory_id,message,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id',1)";
        $sql = mysqli_query($con , $query1);


       $created_by = $_SESSION['ERP_SESS_ID'];
        $req_no = $id;
        $apprv_id = 82;
        $created_id = $_SESSION['ERP_SESS_ID'];
        $stge = 'First Stage Approved';
        $type_name = "Sub Category Approved.";
        $amount = "NA";
        $last_id = 0;
        
        // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
        $msg = "Sub Category First Stage Approved by ".$_SESSION['ERP_SESS_FULLNAME']." for ".$stge."of Sub Category";
        // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
        $page_url = "master/mngsub_category.php";
      
        sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
        
        
        // Notification send code

?>
        <script>window.location ='<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php'</script>
        <?php
    }
	
}
	?>
<?php
if(isset($_POST['approvedata'])){
	$id=$_POST['approve_id'];

    $approval = 'Approved';

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];
	
	$upqry="UPDATE prj_subcategory SET status = '2' WHERE id =".$id;
    $sql1 = mysqli_query($con , $upqry);
    if($sql1){
        $query1="INSERT INTO prj_subcategory_message_history (subcategory_id,message,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id',2)";
        $sql = mysqli_query($con , $query1);

        $result = mysqli_query($con , "SELECT * FROM prj_subcategory WHERE id = $id");
        $fetch=mysqli_fetch_object($result);

        $created_by = $_SESSION['ERP_SESS_ID'];
        $req_no = $id;
        $apprv_id = $fetch->created_by;
        $created_id = $_SESSION['ERP_SESS_ID'];
        $stge = 'All Stage';
        $type_name = "Sub Category Approved.";
        $amount = "NA";
        $last_id = 0;
        
        // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
        $msg = "Sub Category All Stage Approved by ".$_SESSION['ERP_SESS_FULLNAME'];
        // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
        $page_url = "master/mngsub_category.php";
      
        sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
        
        
        // Notification send code
        ?>
        <script>window.location ='<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php'</script>
        <?php
    }

}
	?>
<?php
if(isset($_POST['rejectdata'])){
	$id=$_POST['reject_id'];

    $approval = 'Cancelled';

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];

	$upqry="UPDATE prj_subcategory SET status = '4' WHERE id =".$id;
    $sql1 = mysqli_query($con , $upqry);
    if($sql1){
        $query1="INSERT INTO prj_subcategory_message_history (subcategory_id,message,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id',4)";
        $sql = mysqli_query($con , $query1);


        $result = mysqli_query($con , "SELECT * FROM prj_subcategory WHERE id = $id");
        $fetch=mysqli_fetch_object($result);

        $created_by = $_SESSION['ERP_SESS_ID'];
        $req_no = $id;
        $apprv_id = $fetch->created_by;
        $created_id = $_SESSION['ERP_SESS_ID'];
        $stge = 'Reject';
        $type_name = "Sub Category Reject.";
        $amount = "NA";
        $last_id = 0;
        
        // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
        $msg = "Sub Category Reject by ".$_SESSION['ERP_SESS_FULLNAME'];
        // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
        $page_url = "master/mngsub_category.php";
      
        sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
        
        
        // Notification send code
        ?>
        <script>window.location ='<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php'</script>
        <?php
    }
	
}
	?>
	<?php
if(isset($_POST['recheckdata'])){
	$id=$_POST['recheck_id'];

    $approval = 'Recheck';

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];

	$upqry="UPDATE prj_subcategory SET status = 3 WHERE id =".$id;
    $sql1 = mysqli_query($con , $upqry);
    if($sql1){
        $query1="INSERT INTO prj_subcategory_message_history (subcategory_id,message,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id',3)";
        $sql = mysqli_query($con , $query1);

        $result = mysqli_query($con , "SELECT * FROM prj_subategory WHERE id = $id");
        $fetch=mysqli_fetch_object($result);

        $created_by = $_SESSION['ERP_SESS_ID'];
        $req_no = $id;
        $apprv_id = $fetch->created_by;
        $created_id = $_SESSION['ERP_SESS_ID'];
        $stge = 'Recheck';
        $type_name = "Sub Category Recheck.";
        $amount = "NA";
        $last_id = 0;
        
        // New techbid added by Sangeeta Sahoo with tender no. 2021_MES_481845_2  for 1st stage approval.
        $msg = "Sub Category Recheck by ".$_SESSION['ERP_SESS_FULLNAME'];
        // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
        $page_url = "master/addsub_category.php";
      
        sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
        
        
        // Notification send code
        ?>
        <script>window.location ='<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php'</script>
        <?php
    }
	
}
	?>
<script>

  $(document).ready(function() {

    $('#telecaller_table').DataTable({

      pagingType: "full_numbers",

      stateSave: true

    });

  });

</script>
<?php session_start(); ?>


<div class="table-responsive">
  <table class="table table-striped table-bordered" id="telecaller_table">
    <thead>
    <tr style="background:#a3b345"> 

<th>Sl No</th>

<th>Name</th>

<th>Under</th>

<th>Sub Category Code</th>

<th>Created on</th>

<th>Action</th>

</tr> 
		</thead> 
    <tbody>
		<?php
			
              			
		
            if(in_array($_SESSION['ERP_SESS_ID'], array("594"))){

                $query = mysqli_query($con , "SELECT * FROM prj_subcategory WHERE prj_subcategory.status = 0 ORDER BY prj_subcategory.`id` ASC");
                 
           }else if(in_array($_SESSION['ERP_SESS_ID'], array("82"))){	  

            $query = mysqli_query($con , "SELECT * FROM prj_subcategory WHERE prj_subcategory.status = 1 ORDER BY prj_subcategory.`id` ASC");

           }

										  
										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
											<tr>

<td><?php echo $i; ?></td> 


<td><?php echo $fetch->name?></td>

<td><?php 
if(($fetch->category_id) == 'Primary'){
   echo  'Primary';

}else{
    $category = mysqli_query($con,"SELECT x.name FROM prj_category x,prj_subcategory y WHERE y.id = $fetch->id AND x.id = y.category_id");
    $category_s = mysqli_fetch_object($category);
    echo $category_s->name;  
}
?></td>

<td><?php echo $fetch->code?></td>

<td><?php echo $fetch->created_on?></td>

<td><a onclick="window.open('<?php echo SITE_URL; ?>/basic/approvals/master/viewsubcategory.php?p_id=<?php echo $fetch->id; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>view</b></a>
<?php if(($fetch->status) == 0){?>
<button class="btn btn-warning btn-xs approve_stage1" data-type="<?php echo $fetch->id ?>">Approve</button>
<?php } else if(($fetch->status) == 1){?>
	<button class="btn btn-warning btn-xs approve" data-type="<?php echo $fetch->id ?>">Approve</button>
	<?php }?>
<button style="text-decoration:none;" data-type="<?php echo $fetch->id ?>" class="btn btn-success btn-xs recheck"><b>Recheck</b></button>
<button style="text-decoration:none;" data-type="<?php echo $fetch->id ?>" class="btn btn-danger btn-xs reject"><b>Reject</b></button>
<!-- <button class="btn btn-danger btn-xs" data-type="<?php echo $fetch->id; ?>" data-title="4" onclick = "reject(this)">Reject</button> -->
</td>

</tr>	
                                        <?php $i++; } ?>

			
                                        </tbody>

                                        </table>
                                      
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

                <form action="<?php echo SITE_URL; ?>/basic/approvals/master/mngsubcategory.php" method="POST">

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

                // $tr = $(this).closest('tr');

                // var data = $tr.children("td").map(function () {
                //     return $(this).text();
                // }).get();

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

                <form action="<?php echo SITE_URL; ?>/basic/approvals/master/mngsubcategory.php" method="POST">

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

                // $tr = $(this).closest('tr');

                // var data = $tr.children("td").map(function () {
                //     return $(this).text();
                // }).get();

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

                <form action="<?php echo SITE_URL; ?>/basic/approvals/master/mngsubcategory.php" method="POST">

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

                // $tr = $(this).closest('tr');

                // var data = $tr.children("td").map(function () {
                //     return $(this).text();
                // }).get();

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

                <form action="<?php echo SITE_URL; ?>/basic/approvals/master/mngsubcategory.php" method="POST">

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

    <!-- 
            ::Page Nomenclature::

            # Module Name: Master Project(Pending Approvel)
            # Page Name: mngsubcategory.php
            # About Page: 
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2023-1-18

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: prj_subcategory
        -->