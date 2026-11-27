<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFun.php";
$table="mstr_emp";


	$createdby = $_SESSION['ERP_SESS_ID'];
	$my_date = date("Y-m-d H:i:s");




if(isset($_POST['submit'])){
	$id=$_POST['id'];
	
if ($_POST['category'] == 1) {

// $total_qnty=$_POST['total_qnty'];
// $phy_total_tr_wt=$_POST['phy_total_tr_wt'];
// $total_ach_qty=$_POST['total_ach_qty'];
// $total_ach=$_POST['total_ach'];
// $total_wai_achivment=$_POST['total_wai_achivment'];

// if(isset($_POST['achived_id'])){$total=mysqli_query($con,"UPDATE `target_totals` SET `ach_qty`='$total_ach_qty',`phy_ach_cent`='$total_ach',`phy_wt_ach_cent`='$total_wai_achivment' WHERE tar_id='$id'");}
// else{$total=mysqli_query($con,"INSERT INTO `target_totals`(`tar_id`,`tar_qty`,`phy_tar_wt_cent`,`ach_qty`,`phy_ach_cent`, `phy_wt_ach_cent`) VALUES ('$id','$total_qnty','$phy_total_tr_wt','$total_ach_qty','$total_ach','$total_wai_achivment')");}

// if($total){
// 	echo "total updated successfully";
// }

	$num_results = count($_POST['target_detls']);
    $tar_dtls_id_p=$_POST['target_detls_p'];
		for ($i = 0; $i < $num_results; $i++) {

		// $tar_dtls_id=$_POST['target_detls'][$i];
		$p_ach_qty = $_POST['p_ach_qty'][$i];
		$p_ach_uom = $_POST['p_ach_uom'][$i];
		$p_ach_date = $_POST['p_ach_date'][$i];
	    $p_ach = $_POST['p_ach'][$i];
	    $p_wt_ach_cent = $_POST['p_wt_ach_cent'][$i];
    


echo $sql5 = "INSERT INTO `target_achieved`(`tar_id`, `tar_dtls_id`, `qnty`, `uom`, `date`, `ach_cent`,`wt_ach_cent`,`created`,`created_by` ) VALUES ('$id','$tar_dtls_id_p','$p_ach_qty','$p_ach_uom','$p_ach_date','$p_ach','$p_wt_ach_cent','$createdby','$my_date')";

			$result2 = mysqli_query($con, $sql5);

            if($result2){
                echo "thank you";
            }
		}


    }

if ($_POST['category'] == 2) {
      
		// $total_tr_f_amnt=$_POST['total_tr_f_amnt'];
		// $total_f_wt=$_POST['total_f_wt'];
		// $total_f_ach_amnt=$_POST['total_f_ach_amnt'];
		// $total_f_ach_Weightage=$_POST['total_f_ach_Weightage'];
		// $total_f_wai_achivment=$_POST['total_f_wai_achivment'];
		
		// if(isset($_POST['achived_id'])){$sql12=mysqli_query($con,"UPDATE `target_totals` SET `ach_amnt`='$total_f_ach_amnt',`fin_ach_cent`='$total_f_ach_Weightage',`fin_wt_ach_cent`='$total_f_wai_achivment' WHERE tar_id='$id'");}

		// else{$sql12=mysqli_query($con,"INSERT INTO `target_totals`(`tar_id`,`tar_amnt`,`fin_tar_wt_cent`,`ach_amnt`,`fin_ach_cent`, `fin_wt_ach_cent`) VALUES ('$id','$total_tr_f_amnt','$total_f_wt','$total_f_ach_amnt','$total_f_ach_Weightage','$total_f_wai_achivment')");} 

		// if($sql12){echo"good done";}
		
		$num_results = count($_POST['target_detls_id']);
       
		$tar_dtls_id_f=$_POST['target_detls_f'];
		for ($i = 0; $i < $num_results; $i++) {
        
		// $tar_dtls_id=$_POST['target_detls_id'][$i];
		$amnt = $_POST['amnt'][$i];
		$f_ach_date = $_POST['f_ach_date'][$i];
	    $f_achiv = $_POST['f_achiv'][$i];
	    $f_wt_ach_cent = $_POST['f_wt_ach_cent'][$i];
    
        $a = $__POST['a'];


echo $sql5 = "INSERT INTO `target_achieved`(`tar_id`, `tar_dtls_id`, `amnt`,  `date`, `ach_cent`,`wt_ach_cent`,`created`,`created_by` ) VALUES ('$id','$tar_dtls_id_f','$amnt','$f_ach_date','$f_achiv','$f_wt_ach_cent','$createdby','$my_date')";

			$result2 = mysqli_query($con, $sql5);

            if($result2){
                echo "thank you";
            }

		}



    }

else if($_POST['category'] == 4){


// $total_qnty=$_POST['total_qnty'];
// $phy_total_tr_wt=$_POST['phy_total_tr_wt'];
// $total_ach_qty=$_POST['total_ach_qty'];
// $total_ach=$_POST['total_ach'];
// $total_wai_achivment=$_POST['total_wai_achivment'];

// if(isset($_POST['achived_id'])){$total=mysqli_query($con,"UPDATE `target_totals` SET `ach_qty`='$total_ach_qty',`phy_ach_cent`='$total_ach',`phy_wt_ach_cent`='$total_wai_achivment' WHERE tar_id='$id'");}
// else{$total=mysqli_query($con,"INSERT INTO `target_totals`(`tar_id`,`tar_qty`,`phy_tar_wt_cent`,`ach_qty`,`phy_ach_cent`, `phy_wt_ach_cent`) VALUES ('$id','$total_qnty','$phy_total_tr_wt','$total_ach_qty','$total_ach','$total_wai_achivment')");}
// if($total){
// 	echo "total updated successfully";
// }

	$num_results = count($_POST['p_ach_qty']);
	echo $num_results;
    
	$tar_dtls_id_p=$_POST['target_detls_p'];
		for ($i = 0; $i < $num_results; $i++) {

		$p_ach_qty = $_POST['p_ach_qty'][$i];
		$p_ach_uom = $_POST['p_ach_uom'][$i];
		$p_ach_date = $_POST['p_ach_date'][$i];
	    $p_ach = $_POST['p_ach'][$i];
	    $p_wt_ach_cent = $_POST['p_wt_ach_cent'][$i];
    


echo $sql5 = "INSERT INTO `target_achieved`(`tar_id`, `tar_dtls_id`, `qnty`, `uom`, `date`, `ach_cent`,`wt_ach_cent`,`created`,`created_by` ) VALUES ('$id','$tar_dtls_id_p','$p_ach_qty','$p_ach_uom','$p_ach_date','$p_ach','$p_wt_ach_cent','$createdby','$my_date')";

			$result2 = mysqli_query($con, $sql5);

            if($result2){
                echo "thank you";
            }
			else{echo "not found";}
		}

		// $total_tr_f_amnt=$_POST['total_tr_f_amnt'];
		// $total_f_wt=$_POST['total_f_wt'];
		// $total_f_ach_amnt=$_POST['total_f_ach_amnt'];
		// $total_f_ach_Weightage=$_POST['total_f_ach_Weightage'];
		// $total_f_wai_achivment=$_POST['total_f_wai_achivment'];
		
		// if(isset($_POST['achived_id'])){$sql12=mysqli_query($con,"UPDATE `target_totals` SET `ach_amnt`='$total_f_ach_amnt',`fin_ach_cent`='$total_f_ach_Weightage',`fin_wt_ach_cent`='$total_f_wai_achivment' WHERE tar_id='$id'");}

		// else{$sql12=mysqli_query($con,"INSERT INTO `target_totals`(`tar_id`,`tar_amnt`,`fin_tar_wt_cent`,`ach_amnt`,`fin_ach_cent`, `fin_wt_ach_cent`) VALUES ('$id','$total_tr_f_amnt','$total_f_wt','$total_f_ach_amnt','$total_f_ach_Weightage','$total_f_wai_achivment')");} 
		// if($sql12){echo"good done";}

		
		$num_results1 = count($_POST['amnt']);
       
		echo $num_results1;
		$tar_dtls_id_f=$_POST['target_detls_f'];
		for ($i = 0; $i < $num_results; $i++) {
        
		$amnt = $_POST['amnt'][$i];
		$f_ach_date = $_POST['f_ach_date'][$i];
	    $f_achiv = $_POST['f_achiv'][$i];
	    $f_wt_ach_cent = $_POST['f_wt_ach_cent'][$i];
    
        $a = $__POST['a'];


echo $sql5 = "INSERT INTO `target_achieved`(`tar_id`, `tar_dtls_id`, `amnt`,  `date`, `ach_cent`,`wt_ach_cent`,`created`,`created_by` ) VALUES ('$id','$tar_dtls_id_f','$amnt','$f_ach_date','$f_achiv','$f_wt_ach_cent','$createdby','$my_date')";

			$result2 = mysqli_query($con, $sql5);

            if($result2){
                echo "thank you";
            }
			else{
				echo "not notified";
			}

		}


    

}
if($_POST['category'] == 4){
	$total_qnty=$_POST['total_qnty'];
	$phy_total_tr_wt=$_POST['phy_total_tr_wt'];
	$total_ach_qty=$_POST['total_ach_qty'];
	$total_ach=$_POST['total_ach'];
	$total_wai_achivment=$_POST['total_wai_achivment'];
	$total_tr_f_amnt=$_POST['total_tr_f_amnt'];
	$total_f_wt=$_POST['total_f_wt'];
	$total_f_ach_amnt=$_POST['total_f_ach_amnt']; 
	$total_f_ach_Weightage=$_POST['total_f_ach_Weightage'];
	$total_f_wai_achivment=$_POST['total_f_wai_achivment'];

	if(isset($_POST['achived_id'])){
		$total=mysqli_query($con,"UPDATE `target_totals` SET `ach_qty`='$total_ach_qty',`phy_ach_cent`='$total_ach',`phy_wt_ach_cent`='$total_wai_achivment',`ach_amnt`='$total_f_ach_amnt',`fin_ach_cent`='$total_f_ach_Weightage',`fin_wt_ach_cent`='$total_f_wai_achivment' WHERE tar_id='$id'");}
	
	else{$total=mysqli_query($con,"INSERT INTO `target_totals`(`tar_id`,`tar_qty`,`phy_tar_wt_cent`,`ach_qty`,`phy_ach_cent`, `phy_wt_ach_cent`,`tar_amnt`,`fin_tar_wt_cent`,`ach_amnt`,`fin_ach_cent`, `fin_wt_ach_cent`) VALUES ('$id','$total_qnty','$phy_total_tr_wt','$total_ach_qty','$total_ach','$total_wai_achivment','$total_tr_f_amnt','$total_f_wt','$total_f_ach_amnt','$total_f_ach_Weightage','$total_f_wai_achivment')");}
}
else if($_POST['category'] == 2){	
	$total_tr_f_amnt=$_POST['total_tr_f_amnt'];
	$total_f_wt=$_POST['total_f_wt'];
	$total_f_ach_amnt=$_POST['total_f_ach_amnt'];
	$total_f_ach_Weightage=$_POST['total_f_ach_Weightage'];
	$total_f_wai_achivment=$_POST['total_f_wai_achivment'];
	
	if(isset($_POST['achived_id'])){$sql12=mysqli_query($con,"UPDATE `target_totals` SET `ach_amnt`='$total_f_ach_amnt',`fin_ach_cent`='$total_f_ach_Weightage',`fin_wt_ach_cent`='$total_f_wai_achivment' WHERE tar_id='$id'");}

	else{$sql12=mysqli_query($con,"INSERT INTO `target_totals`(`tar_id`,`tar_amnt`,`fin_tar_wt_cent`,`ach_amnt`,`fin_ach_cent`, `fin_wt_ach_cent`) VALUES ('$id','$total_tr_f_amnt','$total_f_wt','$total_f_ach_amnt','$total_f_ach_Weightage','$total_f_wai_achivment')");} 
}
else if($_POST['category'] == 1){
	$total_qnty=$_POST['total_qnty'];
$phy_total_tr_wt=$_POST['phy_total_tr_wt'];
$total_ach_qty=$_POST['total_ach_qty'];
$total_ach=$_POST['total_ach'];
$total_wai_achivment=$_POST['total_wai_achivment'];

if(isset($_POST['achived_id'])){$total=mysqli_query($con,"UPDATE `target_totals` SET `ach_qty`='$total_ach_qty',`phy_ach_cent`='$total_ach',`phy_wt_ach_cent`='$total_wai_achivment' WHERE tar_id='$id'");}
else{$total=mysqli_query($con,"INSERT INTO `target_totals`(`tar_id`,`tar_qty`,`phy_tar_wt_cent`,`ach_qty`,`phy_ach_cent`, `phy_wt_ach_cent`) VALUES ('$id','$total_qnty','$phy_total_tr_wt','$total_ach_qty','$total_ach','$total_wai_achivment')");}

}

}

if($result2){header('Location: target_list.php');}

?>