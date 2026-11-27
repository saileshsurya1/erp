<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: rate_rqst.php <self page name>
# About Page: This page is used to raise Vendor rate request.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-10-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-11

# Linked Page(s): getbm.php, getvndr_sub.php, getbms_all.php
# Database Tables: prj_rate_rqst_prjct, prj_rate_rqst_sp, prj_rate_rqst

-->

<?php

if(isset($_POST['ratesbmt'])) // Add query
{
	$project_name = $_POST['project_name'];
	$unit = $_POST['unit'];
	$gstl = $_POST['gstl'];
	$ttlamt = $_POST['ttlamt'];
	$terms = $_POST['terms'];
	$created_on = date('Y-m-d H:i:s');
	$random = date('Ymdhis');

	$prj_qry = mysqli_query($con,"INSERT INTO `prj_rate_rqst_prjct` (`prj_id`, `total_unit_price`, `total_gst_value`, `total_amnt`, `terms`, `unique_id`, `created_on`, `status`) VALUES ('$project_name', '$unit', '$gstl', '$ttlamt', '$terms', '$random' ,'$created_on', '1')");
	$last_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose

	if($prj_qry){

		$sp_nm = count($_POST['sp_name']);

		for ($i=0; $i <$sp_nm ; $i++) { 
			$sp_name = $_POST['sp_name'][$i];
			
			$sp_qry = mysqli_query($con,"INSERT INTO `prj_rate_rqst_sp` (`sp_id`,`unique_id`) VALUES ('$sp_name','$random')");
		}

		if(isset($_POST['choose_mat'])){
  			$nm = count($_POST['choose_mat']);
  			for ($j=0; $j <$nm ; $j++) {  
  				$numat = $_POST['choose_mat'][$j];

  				$bms_id = $_POST["bms_id$numat"];
  				$wrk_desc = $_POST["wrk_desc$numat"];
  				$uom = $_POST["uom$numat"];
  				$unit_rate = $_POST["unit_rate$numat"];
  				$cgst = $_POST["cgstn$numat"];
  				$sgst = $_POST["sgstn$numat"];
  				$igst = $_POST["igstn$numat"];
  				$gst_value = $_POST["gst_value$numat"];
  				$total_value = $_POST["total_value$numat"];

  				$bms_query = mysqli_query($con,"INSERT INTO `prj_rate_rqst` (`unique_id`,`bms_id`,`wrk_desc`,`uom`,`unit_rate`,`cgst`,`sgst`,`igst`,`gst_value`,`total_value`) VALUES ('$random','$bms_id','$wrk_desc','$uom','$unit_rate','$cgst','$sgst','$igst','$gst_value','$total_value')");
  			}
  		}
	}


	if ($prj_qry) {
		$msg="Rate Request Submitted Successfully.";
		include_once('Telegram/server/RateRqstTlgrm.php'); // Telegram Notification
		//header( "refresh:3;url=view_orders.php" );
	}
}
?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Vendor Rate Request :"; } else { echo "Vendor Rate Request :" ;} ?>  Suryam Group</title>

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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery-3.2.1.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
		
		<link rel="shortcut icon" href="images/favicon.png" />
		

		<style>
			label{
				text-align: center;
			}
		</style>
		

		
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>

<script>
		    $(document).ready(function() {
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
		  
</script>

<?php
	$mat = "SELECT * FROM `prj_material` WHERE `status`= '1'";
	$ftchmat = mysqli_query($con,$mat); 
?>





<script>
	// Form Validation
	$(document).ready(function(){
		
	$("#ratesbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var pr_id = $("#pr_id").val();
	var sp_id = $("#sp_id").val();
	var bm = $("#bm").val();
	var matid = $("#matid").val();
	

	// Checking for Blank Fields.

	if( project_name ==''){
	$("#project_name").css("border","2px solid #ec1313");
	alert("Enter Project Name");
	$("#project_name").focus();
	return false;
	}
	else if( pr_id ==''){
	$('#site_name').css("border","1px solid #D3D3D3");

	$("#pr_id").css("border","2px solid #ec1313");
	alert("Select Cost Centre");
	$("#pr_id").focus();
	return false;
	}
	else if( sp_id ==''){
	$('#site_name,#pr_id').css("border","1px solid #D3D3D3");

	$("#sp_id").css("border","2px solid #ec1313");
	alert("Select Sub Project");
	$("#sp_id").focus();
	return false;
	}
	else if( bm ==''){
	$('#site_name,#pr_id,#sp_id').css("border","1px solid #D3D3D3");

	$("#bm").css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$("#bm").focus();
	return false;
	}
	else if( matid ==''){
	$('#site_name,#pr_id,#sp_id,#bm').css("border","1px solid #D3D3D3");

	$("#matid").css("border","2px solid #ec1313");
	alert("Enter Rate");
	$("#matid").focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<script>
	$(document).ready(function () {
		$('#matid,#project_name').selectize({
		    sortField: 'text'
		});
	});
</script>

<script>
    $(function () {
        $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var p_id = $(this).val();
        if(p_id != "") {
          $.ajax({
            url:"getvndr_sub.php",
            data:{prid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sp_name").html(resp);
            }
          });
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("#sp_name").change(function() { 
        var p_id = $("#project_name").val();
        var spi = $("#sp_name").val();
        //alert(p_id);
        if(p_id != "") {
          $.ajax({
            url:"getbms_all.php",
            data:{prid:p_id,spr_id:spi},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vw_all").html(resp);
            }
          });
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

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Vendor Rate Request :"; } else { echo "Vendor Rate Request :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>

                <?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br><br>

				
			<form name="form" method="post" class="forms-sample">
				<?php
					if(isset($_GET['id'])){
					$prid = $_GET['id'];

					$mix = mysqli_query($con, "SELECT SUM(y.`qty`) as mix FROM `prj_order` x, `prj_order_add` y WHERE x.`id`=$prid AND x.`unique_id`=y.`unique_id` ");
					$fetchmix = mysqli_fetch_object($mix);
				}
				?>

				<script>
					$(document).on("keyup", ".totalqty", function() {
						var sum = 0;
						$(".totalqty").each(function(){
						   sum += +$(this).val();
						});
						$("#cntqty").val(sum);
					});
				</script>
				
					<div class="fieldVendor">
						<?php if(!isset($_GET['id'])){ ?>
						<div class="col-lg-12">
							<div class="col-lg-3">
								<div class="form-group">
									<label for="project_name">Project Name</label>
									<?php
			                            $mat = "SELECT * FROM `prj_project` WHERE `status`= '1'";
			                            $ftchmat = mysqli_query($con,$mat); 
			                        ?>
			                        <select name="project_name" id="project_name" class="form-control">
			                            <option value="">Select Project</option>
			                            <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
			                            <?php echo "<option value='" . $rowm->id ."'>" . $rowm->pname."</option>";
			                            } ?>
			                        </select>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
                    <div id="spnm">
                    	<label for="sp_name">Sub Project Name</label>
                    	<select name="sp_name[]" id="sp_name" data-placeholder="Choose a Sub Project..." class="form-control">
                    		<option value="">--------------------</option>
                    	</select>
                    </div>
								</div>
							</div>
						</div>

						<div class="col-lg-12" id="vw_all" style="margin-top: 20px;">
							
						</div>
					<?php } ?>

					<?php if(isset($_GET['id'])){ ?>
						<div class="col-lg-12">
							<div class="col-lg-3">
								<div class="form-group">
									<label for="project_name">Project Name</label>
									<?php
										$ed_id = $_GET['id'];
										$prjqry = mysqli_query($con,"SELECT y.* FROM `prj_rate_rqst_prjct` x, `prj_project` y WHERE x.`id` = $ed_id AND x.`prj_id` = y.`id` ");
										$ftchprj = mysqli_fetch_object($prjqry);
			                            
			                        ?>
			                        <select name="project_name" id="project_name" class="form-control" <?php if(isset($_GET['id'])){echo 'readonly';} ?>>
			                        	<?php echo "<option value='" . $ftchprj->id ."'>" . $ftchprj->pname."</option>";
			                            ?>
			                        </select>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="sp_name">Sub Project Name</label>
	                  <div id="spnm">
                      <?php 
                      	$idnew = $_GET['id'];
                      	$subqry = mysqli_query($con,"SELECT z.* FROM `prj_rate_rqst_prjct` x, `prj_rate_rqst_sp` y, `prj_subproject` z WHERE x.`id` = $idnew AND x.`unique_id` = y.`unique_id` AND y.`sp_id` = z.`id`");

									  		while($ftchsb = mysqli_fetch_object($subqry)) {
									 		?>
									  	
									  	<select name="sp_name[]" id="sp_name" data-placeholder="Choose a Sub Project..." class="form-control">
										  	<?php	
									      	echo "<option value='".$ftchsb->id."'>".$ftchsb->spname."</option>";
									      	echo "<option value=''>------- Select --------</option>";

									      	$sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $ftchprj->id";
									  			$res = mysqli_query($con, $sql);
									      	while($row = mysqli_fetch_object($res)) {
									      		echo "<option value='".$row->id."'>".$row->spname."</option>";
									    		}
										  	?>
										  </select>
									  	<br>
											<?php } ?>
	                	</div>
									</div>
							</div>
						</div>

						<div class="col-lg-12" id="vw_all" style="margin-top: 20px;">
							<table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th style="width: 100px;">
                            	 BMS Name
                            </th>
                            <th style="width: 200px;">Work Desc</th>                            
                            <th>UOM</th>
                            <th>Unit Rate</th>
                            <th>CGST</th>
                            <th>SGST</th>
                            <th>IGST</th>
                            <th>GST Value</th>
                            <th>Total Value</th>
                          </tr>
                        </thead>

	<?php

    $new_id = $_GET['id'];                
    $sql_fetchs = mysqli_query($con,"SELECT y.*,z.`sub_bms` FROM `prj_rate_rqst_prjct` x, `prj_rate_rqst` y, `prj_sub_bms` z WHERE x.`id` = $new_id AND x.`unique_id` = y.`unique_id` AND y.`bms_id` = z.`id`");

    $i=1;
    
    while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
        
  ?>
	
	<tbody>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
            	<input type="hidden" name="bms_id<?php echo $i; ?>" id="bms_id<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->bms_id; ?>" readonly required>
            	<?php echo $fetchs->sub_bms; ?>
            </td>
            <td>
                <textarea name="wrk_desc<?php echo $i; ?>" id="wrk_desc<?php echo $i; ?>" class="form-control" readonly><?php echo $fetchs->wrk_desc; ?></textarea>
            </td>                                  
            <td>
            	<input type="text" name="uom<?php echo $i; ?>" id="uom<?php echo $i; ?>" class="form-control" required autocomplete='off' value="<?php echo $fetchs->uom; ?>">
            </td>
            <td>
            	<input type="text" name="unit_rate<?php echo $i; ?>" id="unit_rate<?php echo $i; ?>" class="form-control unitadd" required autocomplete='off' value="<?php echo $fetchs->unit_rate; ?>">
            </td>
            <td>
            	<input type="text" name="cgst<?php echo $i; ?>" id="cgst<?php echo $i; ?>" class="form-control"  required autocomplete='off' value="<?php echo $fetchs->cgst; ?>">
                <input type="hidden" name="cgstn<?php echo $i; ?>" id="cgstn<?php echo $i; ?>" class="form-control" required value="<?php echo $fetchs->cgst; ?>">
            </td>
            <td>
            	<input type="text" name="sgst<?php echo $i; ?>" id="sgst<?php echo $i; ?>" class="form-control unitsg" required autocomplete='off' value="<?php echo $fetchs->sgst; ?>">
                <input type="hidden" name="sgstn<?php echo $i; ?>" id="sgstn<?php echo $i; ?>" class="form-control" required value="<?php echo $fetchs->sgst; ?>">
            </td>
            <td>
            	<input type="text" name="igst<?php echo $i; ?>" id="igst<?php echo $i; ?>" class="form-control" required autocomplete='off' value="<?php echo $fetchs->igst; ?>">
                <input type="hidden" name="igstn<?php echo $i; ?>" id="igstn<?php echo $i; ?>" class="form-control" required value="<?php echo $fetchs->igst; ?>">
            </td>
            <td>
            	<input type="text" name="gst_value<?php echo $i; ?>" id="gst_value<?php echo $i; ?>" class="form-control unitgst" required value="<?php echo $fetchs->gst_value; ?>">
            </td>
            <td>
                <input type="text" name="total_value<?php echo $i; ?>" id="total_value<?php echo $i; ?>" class="form-control unitttl" required value="<?php echo $fetchs->total_value; ?>">
            </td>
            
        </tr>

    </tbody>

    <script>
        $('#choose_mat<?php echo $i; ?>').click(function(){
            if ($("#choose_mat<?php echo $i; ?>").is(":checked")) {
                $('#uom<?php echo $i; ?>').removeAttr('readonly');
                $('#unit_rate<?php echo $i; ?>').removeAttr('readonly');
                $('#cgst<?php echo $i; ?>').removeAttr('readonly');
                $('#sgst<?php echo $i; ?>').removeAttr('readonly');
                $('#igst<?php echo $i; ?>').removeAttr('readonly');
                
            }else{
                $('#uom<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#unit_rate<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#cgst<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#sgst<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#igst<?php echo $i; ?>').attr('readonly', 'readonly');
                
            }
        });
    </script>

<script>
    $("#sgst<?php echo $i; ?>").blur(function(){

        var sg = $("#sgst<?php echo $i; ?>").val();
        if(sg != ''){
            $("#igst<?php echo $i; ?>").prop('disabled', true);
            $("#igst<?php echo $i; ?>").val('0');
        }

        var unit_rate = $("#unit_rate<?php echo $i; ?>").val();
        var cgst = parseInt($("#cgst<?php echo $i; ?>").val());
        var sgst = parseInt($("#sgst<?php echo $i; ?>").val());
        var mix = +(cgst+sgst);
        var gstv = (unit_rate*mix)/100;
        var ttl = +unit_rate+gstv;

        $("#gst_value<?php echo $i; ?>").val(gstv);
        $("#total_value<?php echo $i; ?>").val(ttl);

    });
</script>

<script>
  $("#igst<?php echo $i; ?>").blur(function(){

    var ig = $("#igst<?php echo $i; ?>").val();
    if(ig != ''){
      $("#cgst<?php echo $i; ?>").prop('disabled', true);
      $("#sgst<?php echo $i; ?>").prop('disabled', true);
      $("#cgst<?php echo $i; ?>").val('0');
      $("#sgst<?php echo $i; ?>").val('0');
    }

    var unit_ratev = $("#unit_rate<?php echo $i; ?>").val();
    var igst = $("#igst<?php echo $i; ?>").val();
    var gstvi = (unit_ratev*igst)/100;
    var ttliv = +unit_ratev+gstvi;

    $("#gst_value<?php echo $i; ?>").val(gstvi);
    $("#total_value<?php echo $i; ?>").val(ttliv);

  });
</script>

<script>
  $("#igst<?php echo $i; ?>").keyup(function(){
      var b = $("#igst<?php echo $i; ?>").val();
      $("#igstn<?php echo $i; ?>").val(b);
  });
  $("#cgst<?php echo $i; ?>").keyup(function(){
      var b = $("#cgst<?php echo $i; ?>").val();
      $("#cgstn<?php echo $i; ?>").val(b);
  });
  $("#sgst<?php echo $i; ?>").keyup(function(){
      var b = $("#sgst<?php echo $i; ?>").val();
      $("#sgstn<?php echo $i; ?>").val(b);
  });
</script>

<script>
  $(document).ready(function() {
    	$('#choose_all_mat').click(function() {
      	$(this.form.elements).filter(':checkbox').prop('checked', this.checked);
      	$('#uom<?php echo $i; ?>').removeAttr('readonly');
        	$('#unit_rate<?php echo $i; ?>').removeAttr('readonly');
        	$('#cgst<?php echo $i; ?>').removeAttr('readonly');
        	$('#sgst<?php echo $i; ?>').removeAttr('readonly');
        	$('#igst<?php echo $i; ?>').removeAttr('readonly');
    	});
  });
</script>

	
            <?php
                $i++; 
                } 
            ?>
            <tr>
            	<?php
            		$ftch_id = $_GET['id'];
            		$sql_fetch = mysqli_query($con,"SELECT * FROM `prj_rate_rqst_prjct` WHERE id = $ftch_id ");
            		$qry1 = mysqli_fetch_object($sql_fetch); 
            	?>
                <td colspan="4"><b><button type="button" class="btn btn-success" id="ttl">CLICK TO CALCULATE TOTAL</button></b></td>
                <td><input type="text" name="unit" id="unit" class="form-control" readonly  value="<?php echo $qry1->total_unit_price; ?>"></td>
                <td colspan="3"></td>
                <td><input type="text" name="gstl" id="gstl" class="form-control" readonly value="<?php echo $qry1->total_gst_value; ?>"></td>
                <td><input type="text" name="ttlamt" id="ttlamt" class="form-control" readonly value="<?php echo $qry1->total_amnt; ?>"></td>
            </tr>
            <tr>
                <td colspan="4"><b>STANDARD TERMS AND CONDITIONS</b></td>
                <td colspan="6">
                    <textarea name="terms" id="terms" placeholder="Enter Terms and Conditions" class="form-control"><?php echo $qry1->terms; ?></textarea>
                </td>
            </tr>
        </table>
						</div>

						

    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitadd").each(function(){
                sum += +$(this).val();

            });
            $("#unit").val(sum);
        });
    </script>

    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitgst").each(function(){
                sum += +$(this).val();

            });
            $("#gstl").val(sum);
        });
    </script>

    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitttl").each(function(){
                sum += +$(this).val();

            });
            $("#ttlamt").val(sum);
        });
    </script>
					<?php } ?>

			<?php if(isset($_GET['id'])){ ?>

					

<?php 
							
		$ide = $_GET['id'];
		$fetch = mysqli_query($con,"SELECT * FROM `prj_rate_rqst_prjct` WHERE id =$ide AND `status` = '1'");
								
		$fetchall = mysqli_fetch_object($fetch);
?>
		<div class="col-lg-12 append">
			<input type="hidden" name="uniid" id="uniid" value="<?php echo $fetchall-> unique_id;  ?>">
		</div>

			<?php } ?>
					</div>

				<div class="col-lg-12"><br>
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "upratesbmt";} else{echo "ratesbmt";}?>" id="ratesbmt"
				   value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
				</div>                              
			</form>
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

        <script>
        	var netamt = 0;
					function getValues()
					{
			      var qty = 0;
			      var rate = 0;
						var vendor_total=0;
						var gst_percent=0;
						var gst_value=0;
			      var obj = document.getElementsByTagName("input");
			      for(var i=0; i<obj.length; i++)
			      {
			        if(obj[i].name == "bm[]"){var qty = obj[i].value;}
			        if(obj[i].name == "matid[]"){var rate = obj[i].value;}
					 		if(obj[i].name == "vendor_total[]")
					 		{
					 			if(qty > 0 && rate > 0) {

					 				obj[i].value = (qty*rate).toFixed(2);netamt+=eval((obj[i].value*1));
					 				var vendor_total = obj[i].value;
					 			}
			          else {
			          	obj[i].value = 0;netamt+=(obj[i].value*1);
			          }
					 		}
			    	}
			        
			      netamt=0;
			    }
        </script>

        

    </body>
</html>
