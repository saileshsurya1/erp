<?php include("../config.php"); ?>

<?php if(isset($_POST['chkdept'])){

	$deptc= $_POST['chkdept'];

	if($deptc == 'Finance'){

                      echo "<option value=''>"."---Select---"."</option>";   
		$slctbnk = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `status`='1'");

		 while($ftchbnkdtl = mysqli_fetch_object($slctbnk))
                    {
                     echo '<option value="'.$ftchbnkdtl->bnkname.'">'.$ftchbnkdtl->bnkname.'</option>';
                    }

	}

	elseif($deptc == 'Purchase') {

                  echo "<option value=''>"."---Select---"."</option>";   
		$slctsup = mysqli_query($con, "SELECT `supplier_name` FROM `prj_supplier` WHERE `status`='1'");

		 while($ftchsupd = mysqli_fetch_object($slctsup))
                    {
                     echo '<option value="'.$ftchsupd->supplier_name.'">'.$ftchsupd->supplier_name.'</option>';
                    }
		
	
	}

 elseif($deptc == 'Project'){
                           
                            echo "<option value=''>"."---Select---"."</option>";   

 	$slctvnd = mysqli_query($con, "SELECT `vendor_name` FROM `prj_vendor` WHERE `status`='1'");

		 while($ftchvnd = mysqli_fetch_object($slctvnd))
                    {
                     echo '<option value="'.$ftchvnd->vendor_name.'">'.$ftchvnd->vendor_name.'</option>';
                    }

 }
 elseif($deptc == 'Tender'){


 	        echo "<option value=''>"."---Select---"."</option>";   
       

       $slctdpt = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `status`='1'");

		 while($ftchsdept = mysqli_fetch_object($slctdpt))
                    {
                     echo '<option value="'.$ftchsdept->department.'">'.$ftchsdept->department.'</option>';
                    }

 }



} ?>