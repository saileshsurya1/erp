<?php 

require_once('../../config.php');
require_once('function.php'); 



$jobordno = $_GET['jobordno'];

$getproj =  mysqli_query($con,"SELECT * FROM `prj_joborder_req` WHERE `jon`='$jobordno'");

$get_proj = mysqli_fetch_object($getproj);

 $proj = $get_proj->proj_id;

 $uniqval = $get_proj->uniqval;

$sql = mysqli_query($con,"select * from `prj_joborder_req_dtls` where uniqcode = '$uniqval' AND status='1'") or die(mysqli_error($con));
$row = mysqli_fetch_object($sql);
$subproj = $row->sub_proj_id;

$projnm = getDtls($con,'pname','prj_project','id',$proj);


?>

           <div class="col-lg-12"> 	
			   <div class="col-lg-4">
			   <div class="form-group">
				<label><b>project name</b></label>
				<select name="proj_nm" id="proj" class="form-control">
				<option value="<?=$proj;?>"><?=$projnm?></option>			
				</select>
				</div>
				</div>	


				<div class="col-lg-4">
				<div class="form-group">
				<label><b>Sub project name</b></label>
				<select name="subproj"  class="form-control">
				<?php
				$sqlll = mysqli_query($con,"select * from prj_subproject where id='$subproj'") or die(mysqli_error($con));
				while($roe = mysqli_fetch_object($sqlll))
				{
					$spid = $roe->id;
					$spname = $roe->spname;
					?>
					<option value='<?php echo $spid; ?>'><?php echo $spname; ?></option>
					<?php
				}	
				?>
				</select>
				</div>
				</div>	

							 
	</div>
					