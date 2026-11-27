<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
	//require_once('function.php');
    error_reporting(E_ERROR | E_PARSE);

	$report_id = $_SESSION['ERP_SESS_ID'];
	$prj_id = $_GET['prj_id'];
	$projecttype = $_GET['ptype'];
	$sub_prj_id = $_GET['sub_prj_id'];
	$unique_val = $_GET['unique_val'];
	$uniq_id = $_GET['uniq_id'];

?>
 <?php require_once('../../workflownotif.php'); ?>

<?php

$history = "-1";

if (isset($_GET['del_id'])){
    $delid=$_GET['del_id'];
    $id=$_GET['id'];
    $uniq_id=$_GET['uniq_id'];

    $sql="DELETE FROM prj_adj_job_sitepic WHERE id='$delid'";
    if(mysqli_query($con,$sql))
    {
        $msg7="Data Deleted Successfully";
        header("Location:edit_additional_daily_report.php?id=$id&uniq_id=$uniq_id");
    }
}
if(isset($_POST['dailyupdt'])) // Add query
{
	$report = $_SESSION['ERP_SESS_ID'];
    $uniq_id=$_GET['uniq_id'];

	$created_on = date('Y-m-d H:i:s');
	$random = date("Ymdhis");
	include_once('../../approvalmatrixfunction.php');
	$menulink = "project/panel/all_approval_job_order_list.php";
	$menudlt="SELECT `id`,`menu_link` FROM master_menu WHERE menu_link ='".$menulink."'";
	$menudetails = mysqli_query($con,$menudlt);
	$menudetls=mysqli_fetch_object($menudetails);
	$menuid =  $menudetls->id;
	$query = mysqli_query($con,"SELECT * FROM module_approval_matrix  WHERE menu_id ='$menuid'");
	$fetch = mysqli_fetch_object($query);
	$parentmatrixid = $fetch->id;

	$totalstage="SELECT * FROM module_approval_matrix_details  WHERE parent_id ='$parentmatrixid'";
	$querydtls = mysqli_query($con,$totalstage);
	$totalaprstages = mysqli_num_rows($querydtls);
    $uptqry = mysqli_query($con, "UPDATE `prj_adj_job_dpr_work` SET `status`='0',`totalapprovalstage`='$totalaprstages',`currentapprovalstage`='0',`nextapprovalstage`='1' WHERE `unique_id`=" . $uniq_id);

            if ($uptqry) {

                $sub = count($_POST['project_name']);
                for($j=0;$j<$sub;$j++){
                $work_remark = mysqli_real_escape_string($con,$_POST['work_remark'][$j]);
                $project_name = $_POST['project_name'][$j];
                $sp_id = $_POST['sub_project'][$j];
                $did = $_POST['did'][$j];
                $bid = $_POST['bid'][$j];
                $gid = $_POST['gid'][$j];
                $vid = $_POST['vid'][$j];
                $habitat = $_POST['habitat'][$j];
            $sqld = mysqli_query($con, "UPDATE `prj_adj_job_subwork` SET `work_remark`='$work_remark' WHERE `unique_id`=" . $uniq_id);


                // File upload configuration
                $targetDir = "sitepic/";
                $allowTypes = array('jpg','png','jpeg','gif');
                
                $statusMsg = $errorMsg = $insertValuesSQL = $errorUpload = $errorUploadType = '';
            
                if(!empty(array_filter($_FILES['site_pic'.$j]['name']))){
                    foreach($_FILES['site_pic'.$j]['name'] as $key=>$val){
                        // File upload path
                        $fileName = basename($_FILES['site_pic'.$j]['name'][$key]);
                        $targetFilePath = $targetDir . $fileName;
                        
                        // Check whether file type is valid
                        $fileType = pathinfo($targetFilePath,PATHINFO_EXTENSION);
                        $file_name = time().rand(10000,99999).'.'.$fileType;
                        if(in_array($fileType, $allowTypes)){
                            // Upload file to server
                            if(move_uploaded_file($_FILES["site_pic".$j]["tmp_name"][$key], 'sitepic/'.$file_name)){
                                // Image db insert sql
                            // $insertValuesSQL .= "('".$fileName."', NOW()),";
                            
                                $insertFile = $file_name;
                            }else{
                                $errorUpload .= $_FILES['site_pic'.$j]['name'][$key].', ';
                            }
                        }else{
                            $errorUploadType .= $_FILES['site_pic'.$j]['name'][$key].', ';
                        }
                    
                    if(!empty($insertFile)){
                        $insertFile = trim($insertFile,',');
                                $insert = "INSERT INTO `prj_adj_job_sitepic`(`project_name`,`site_name`,`site_pic`, `created_on`,`unique_id`,`status`) VALUES ('$project_name','$habitat','$insertFile','$created_on','$uniq_id','1')";
                                $insrtpic=mysqli_query($con,$insert);
                    
                        if($insert){
                            $errorUpload = !empty($errorUpload)?'Upload Error: '.$errorUpload:'';
                            $errorUploadType = !empty($errorUploadType)?'File Type Error: '.$errorUploadType:'';
                            $errorMsg = !empty($errorUpload)?'<br/>'.$errorUpload.'<br/>'.$errorUploadType:'<br/>'.$errorUploadType;
                            $statusMsg = "Files are uploaded successfully.".$errorMsg;
                            echo '<script>
                            function myFunction() {
                            location.replace("additional_job_order_list_user.php")
                            }
                            </script>' ;

                        }else{
                            $statusMsg = "Sorry, there was an error uploading your file.";
                        }
                    }
                    
                } 
            } 
            else{
                    $statusMsg = 'Please select a file to upload.';
                }	
            }
        }

    $appvlsql = mysqli_query($con, "UPDATE `prj_dpr_approval` SET `status`='0' WHERE `unique_id`=" . $uniq_id);

		if ($appvlsql) {
			$msg="Daily Progress Report Updated Successfully.";
			$history = "-2";
			//header( "refresh:2;url=view_report.php" );
		}
    }
	?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Daily Progress Report :"; } else { echo "Daily Progress Report :" ;} ?> : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <link href='jquery-ui.css' rel='stylesheet' type='text/css'>
        <!-- <script src='jquery-3.2.1.min.js' type='text/javascript'></script> -->
        <script src='jquery-ui.js' type='text/javascript'></script>
        <script src='script.js' type='text/javascript'></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->
		
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->





		


<?php
	$report_id = $_SESSION['ERP_SESS_ID'];
	//$sit_id = $_GET['unique_id'];
	$sel = "SELECT DISTINCT y.`pname`,y.`id` as prid FROM `prj_order` x, `prj_project` y, `prj_supervisor_assign` z, `prj_manpower` a WHERE z.`company_supervisor`= $report_id AND a.`prj_id` = x.`id` AND a.`unique_id` = z.`unique_id` AND x.`project_name` = y.`id` ";
	$res = mysqli_query($con,$sel); 
					
?>



<style>
.notes {
  background-color: lightgrey;
  width: 800px;
  border: 3px solid red;
  padding: 5px;
  margin: 5px;
  font-style: italic;
}
</style>
   </head>
    <body>
        <span style="color:red;"><b><?php echo @$_GET['msg7'];?></b></span>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Update Additional Job Order Work :</h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the form data.</span><br>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">

				<span style="float:right;">
					<a href="all_job_order_list.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></a>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
				?>

			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset>
					<legend><h5 style="color: darkred;"><b>Work Details</b></h5></legend>

				</fieldset>
				<div id="shw_err"></div>
				<?php
					$report_id = $_SESSION['ERP_SESS_ID'];

                    $qry="SELECT prj_adj_job_subwork.*,prj_vendor.vendor_name as vendname,prj_project.pname,prj_subproject.spname,prj_sub_bms_rate.sub_bms,mstr_emp.fullname,prj_adj_job_dpr_work.status aprvsts,prj_adj_job_dpr_work.currentapprovalstage,prj_adj_job_dpr_work.totalapprovalstage,prj_adj_job_dpr_work.nextapprovalstage FROM prj_adj_job_subwork
                    LEFT JOIN prj_adj_job_dpr_work ON prj_adj_job_dpr_work.unique_id = prj_adj_job_subwork.unique_id 
                    LEFT JOIN mstr_emp ON mstr_emp.id = prj_adj_job_dpr_work.report_submit_by 
                    LEFT JOIN prj_vendor ON prj_vendor.id = prj_adj_job_subwork.vendor_name 
                    LEFT JOIN prj_project ON prj_project.id = prj_adj_job_subwork.project_name 
                    LEFT JOIN prj_subproject ON prj_subproject.id = prj_adj_job_subwork.sub_prj_id 
                    LEFT JOIN prj_sub_bms_rate ON prj_sub_bms_rate.id = prj_adj_job_subwork.sub_work 
                    WHERE prj_adj_job_subwork.unique_id='$uniq_id' ";
					$res = mysqli_query($con,$qry);
					$pgq = mysqli_fetch_object($res);
				?>

				<?php 
					// $new = $_GET['value'];
					// if($new == 'yes'){
				?>

				<div class="newAdd">
					<div class="col-lg-12" style="border: 3px double darkgrey;padding: 10px;border-radius: 15px 30px;">

				<!-- <div class="col-lg-12"> -->
				    <input type="hidden" name="pmid[]" id="pmid" class="form-control">
					<div class="col-lg-12">
						<div class="col-lg-2">
						<div class="form-group">
							<label for="project_name">Project</label>
							<select name="project_name[]" id="project_name" readonly="" class="form-control">
							<?php
								if(isset($_GET['prj_id'])){
									$selected = ( $pgq->proj_id==$_GET['prj_id'] ? ' selected' : '' );
									echo '<option value="'.$pgq->proj_id.'"'.$selected.'>'.$pgq->pname.'</option>';
									
								}
								else{
									echo '<option value="'.$pgq->proj_id.'">'.$pgq->pname.'</option>';
								}
								
							?>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="sub_project">Sub Project</label>
							<select name="sub_project[]" id="sub_project" readonly="" class="form-control">
								<?php
									
									if(isset($_GET['sub_prj_id'])){
										$selected = ( $pgq->sub_proj_id==$_GET['sub_prj_id'] ? ' selected' : '' );
										echo '<option value="'.$pgq->sub_proj_id.'"'.$selected.'>'.$pgq->spname.'</option>';
									}
									else{
										echo '<option value="'.$pgq->sub_proj_id.'">'.$pgq->spname.'</option>';
									}
									
							?>
								
							</select>
						</div>
					</div>
				
					<div class="col-lg-2" id="sub_work_block">
						<div class="form-group">
							<label for="sub_work">Sub Work</label>
							<select name="sub_work[]" id="sub_work" readonly=""  class="form-control">
								<?php
									echo '<option value="'.$pgq->bm.'">'.$pgq->sub_bms.'</option>';
							    ?>
							</select>
						</div>
					</div>
                    <div class="col-lg-2" id="vendor_name_block">
						<div class="form-group">
							<label for="jo_no">Job order No</label>
							<input type="text" name="jo_no[]" id="jo_no" value="<?php echo $pgq->jo_no; ?>" class="form-control" readonly>
						</div>
					</div>
					<div class="col-lg-2" id="vendor_name_block">
						<div class="form-group">
							<label for="vendor_name">Vendor Name</label>
							<select name="vendor_name[]" id="vendor_name" readonly="" class="form-control">
								<?php
										if(isset($_GET['vend'])){
											$selected = ( $pgq->vendor==$_GET['vend'] ? ' selected' : '' );
											echo '<option value="'.$pgq->vendor.'"'.$selected.'>'.$pgq->vendname.'</option>';
										}
										else{
											echo '<option value="'.$pgq->vendor.'">'.$pgq->spname.'</option>';
										}
								?>
								<?php //echo '<option value="'.$pgq->vendor.'">'.$pgq->vendname.'</option>'; ?>
							</select>
						</div>
					</div>
					

				
					<div class="col-lg-2">
						<div class="form-group" id="assign" style="display:none;">
							<label for="asgnd_unit">Assigned Unit</label>
							<input type="text" name="asgnd_unit[]" id="asgnd_unit" class="form-control" readonly>
							<input type="hidden" name="unit_prcnt" id="unit_prcnt" readonly class="form-control">
						</div>
					</div>
                    <div class="col-lg-2">
						<div class="form-group">
							<label for="total_unit">Total Unit</label>
							<input type="text" name="total_unit[]" id="total_unit" value="<?php echo $pgq->total_unit; ?>" class="form-control" readonly>
							<input type="hidden" name="work_percent1" id="work_percent1">
						</div>
					</div>

					<div class="col-lg-2">
						<div class="form-group">
							<label for="activity">Achievement</label>
							<select name="activity[]" id="activity" readonly="" class="form-control">
								<option value="Completed">Completed</option>
								
							</select>
						</div>
					</div>
					
					<div class="col-lg-2 content1">
						<div class="form-group">
							<label for="wrkng_unit">Working Unit</label>
							<input type="text" name="wrkng_unit[]" id="wrkng_unit" value="<?php echo $pgq->cmplt_unit; ?>" class="form-control wrkng" readonly>
						</div>
					</div>

					
					
		<div class="col-lg-2">
			<div class="form-group">
				<label for="work_percent">% of Work<span style="color: green;font-weight: bold;">(Compltd = <span><?php echo $pgq->work_percent; ?> </span>%)</span></label>
				<input type="text" name="work_percent[]" id="work_percent" class="form-control" value="<?php echo $pgq->work_percent; ?>" readonly placeholder="Enter Percent Of Work" onkeypress="ValidateNumberOnly();">
				<input type="hidden" name="shw_pctn" id="shw_pctn">
			</div>
		</div>

		<div class="col-lg-2" id="worktotal" style="display:none">
			<div class="form-group">
				<label for="work_percent">% of Worktotal<span style="color: green;font-weight: bold;">(Compltd = <span id="shw_pcts"></span>%)</label>
				<input type="text" name="totalwork_percent[]" id="totalwork_percent" class="form-control" onkeypress="ValidateNumberOnly();" readonly>
			<input type="hidden" name="shw_pctsn" id="shw_pctsn">
			</div>
		</div>
		<div class="col-lg-2">
			<div class="form-group">
				<label for="work_value">Value<span style="color: green;font-weight: bold;">(Completed = <span><?php echo $pgq->work_value; ?></span>)</span></label>
				<input type="text" name="work_value[]" id="work_value" class="form-control" value="<?php echo $pgq->work_value; ?>" placeholder="Enter Total  Value" readonly>
			</div>
		</div>

					<input type="hidden" name="test_vlu" id="test_vlu">
					<div id="vendor_block">
						<div class="col-lg-2">
							<div class="form-group">
								<label for="no_of_labour">No of Labour Used</label>
								<input type="text" name="no_of_labour[]" id="no_of_labour" class="form-control" value="<?php echo $pgq->no_of_labour; ?>" placeholder="Enter No of Labour" readonly>
							</div>
						</div>
					</div>
				
					<div class="col-lg-2">
						<div class="form-group">
							<label for="site_pic">Site Picture</label>
							<?php $i = 0; ?>
							<input type="file" name="site_pic<?php echo $i;?>[]" id="site_pic" class="form-control-file" multiple>
                            
                            <?php $sql2 = "SELECT x.* FROM `prj_adj_job_sitepic` x  WHERE x.`unique_id`='$pgq->unique_id' ";
                                $res2 = mysqli_query($con, $sql2);
                                while($row2 = mysqli_fetch_object($res2)){ 
                                if($row2->site_pic!=''){
                                ?>
                                    <a href="sitepic/<?php echo $row2->site_pic;?>" target="_blank">
                                   <?php //echo $pgq->id; ?>
                                    <?php echo $row2->site_pic; ?></a><a href="edit_additional_daily_report.php?del_id=<?php echo $row2->id;?>&id=<?=$pgq->id;?>&uniq_id=<?php echo $pgq->unique_id;?>" onclick="return confirm('Are you sure you want to delete this item?');"><button type="button" style="font-size: 7px;" class="btn btn-danger" >X</button></a><br><br>
                                <?php
                                     }
                                }
                                ?>
						</div>
					</div>
						<div id="pmid">
							
						</div>
					</div>
					<div class="col-lg-12">
						<div class="col-lg-4" style="margin-top: 20px;">
							<div class="form-group">
								<label for="work_remark">Remarks</label>
								<textarea name="work_remark[]" id="work_remark" class="form-control"><?php echo $pgq->work_remark; ?></textarea>
							</div>
						</div>
					</div>

					<div class="fieldGroup" style="margin-top: 30px;">
						<div class="col-lg-12" id="show_percent">
							
						</div>
					</div>

					</div><br>

				</div>




					



<?php
	$ftch_prj = mysqli_query($con,"SELECT DISTINCT y.`pname`,y.`id` FROM `prj_order` x, `prj_project` y WHERE x.`project_name` = y.`id` AND x.`status` = '1' "); 
	
?>

<?php
	$ftch_prj = mysqli_query($con,"SELECT DISTINCT y.`pname`,y.`id` FROM `prj_order` x, `prj_project` y WHERE x.`project_name` = y.`id` AND x.`status` = '1' "); 
	
?>


				<div class="col-lg-12">
				   <input type="submit" name="dailyupdt" id="dailyupdt" value="UPDATE" class="btn btn-success mr-2" style="float:right;">
				</div>                              
			</form>
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
                <div id="popover_html" style="display:none;">  
					<p><label>Total Unit :</label>p_ttl</p>  
					<p><label>Completed Unit : </label>p_cmplt</p>
					<p><label>No of Unit Left: </label>p_left</p>
				</div>
            </div>
            <!-- /#page-wrapper -->


        <?php require_once('../../footer.php'); ?>
        </div>

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

<script type="text/javascript">
	 function ValidateNumberOnly()
    {
    if ((event.keyCode < 48 || event.keyCode > 57)) 
    {
       event.returnValue = false;
    }
    }
</script>

    </body>
</html>
