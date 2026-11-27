<?php
 require_once('../../auth.php'); 
 require_once('../../config.php'); 
if(isset($_POST['sb_no'])){
	    $sbm = $_POST['sb_no'];
		$spj = $_POST['spj'];
		$projectname = $_POST['prjname'];
	} 

$getbmsdetails = mysqli_query($con,"SELECT main_bms_id from prj_sub_bms where id ='$sbm'");
$resbm = mysqli_fetch_object($getbmsdetails);
$bm = $resbm->main_bms_id;


$getqty = mysqli_query($con,"SELECT bmqty_allvill,allbill_smqty,id from prj_village_qty where project_id='$projectname' and subprj_id='$spj'and first_stage_aprrove='1' and second_stage_aprrove='1'");

 $countvillage = mysqli_num_rows($getqty);
 if($countvillage>0)
   {
	 $res = mysqli_fetch_object($getqty);
	 $bmqtyallv = $res->bmqty_allvill;
	 $bmqtyallb = $res->allbill_smqty;

   if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){

 	 $qty= 1;
    }
	elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
		$get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$bm' AND bm_type='Supply'");
	$res_qty  = mysqli_fetch_object($get_same);
	$qty= $res_qty->tot_qty;
	}
	elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
    $qty ='1';
	}
	elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
    $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$bm' AND bm_type='Supply'");
	$res_qty  = mysqli_fetch_object($get_same);
	$qty= $res_qty->tot_qty;
	}
  } else {
	$qty=1;
}

?>






<div class="col-lg-12" id="collapse1" style="margin-top: 30px;">				

   <input type="text" name="matsupply[]" id="matsupply" class="form-control"  readonly placeholder="Enter Qty" value=<?=$qty;?>>
											
	
	</div>
<!-- </div> -->


