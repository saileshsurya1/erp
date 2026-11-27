<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

$userid = $_POST['userid'];
$edt = date('Y-m-d');
$empidm = $_SESSION['ERP_SESS_ID'];

$sqw = mysqli_query($con,"select * from fin_voucher where id='$userid'") or die(mysqli_error($con));
while($rrsw=mysqli_fetch_array($sqw))
{
	$veniddr = $rrsw['id'];
	$descp_financed = $rrsw['descp_finance'];
}


?>


<!DOCTYPE html>
<html lang="en">
    <head>
<script>
	/*	    $(document).ready(function() {
		      $("#pr_id").change(function() { 
		        var prjid = $(this).val();
		        if(prjid != "") {
		          $.ajax({
		           	url:"getbm.php", 
		            data:{prid:prjid},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#bm").html(resp);
		            }
		          });
		        }
		      });
		    }); 
			    */
		  
</script>

<script>

	$(document).ready(function(){
		
	$("#updt").click(function(){
		

	var descp_finance = $("#descp_finance").val();
	

	if( descp_finance ==''){
	$('#descp_finance').css("border","1px solid #bb0000");
	alert("Enter Description ..........");
	$("#descp_finance").focus();
	return false;
	}
	else {
		return true;
	}


	});
	}); 

</script>


<style>
          .glyphicon{
            line-height: 0 !important;
          }
        </style>


   </head>
    <body>
        <div id="wrapper">
           
                <div class="row">

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form action="getdtl_vndr.php" name="form" method="post" class="forms-sample">
					<input type="hidden" name="venidd" id="venidd" value="<?php echo $veniddr; ?>">
					<input type="hidden" name="empid" id="empid" value="<?php echo $empidm; ?>">
					
                  <div class="col-lg-12">

							<div class="col-lg-12">
							 <div class="form-group">
							   <label for="descp_finance">Description</label>
	 <textarea name="descp_finance" id="descp_finance" class="form-control"><?php echo $descp_financed; ?></textarea>
							 </div>
							</div>

				<div class="col-lg-12" style="margin-left:190px;"><br>
				   <input type="submit" name="updt" id="updt" value="Save" class="btn btn-success">
				</div>  

				</div>  
			</form>
                </div>
                <!-- /.row -->
          
            <!-- /#page-wrapper -->

        </div>
        <!-- /#wrapper -->
    </body>
</html>
