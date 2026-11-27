<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['smtdown_treport'])){

if(isset($_POST['orgn'])){

	$org_id = $_POST['orgn'];
	
}
	$filename = "collection_report.csv";

	$file = fopen($filename,"w");

	$lineData = array("COLLECTION DATE","BILL VALUE","BASIC","GST","COLL AMT","DEDUCTION","NCD","CD","BILL NO.","DATE","INSTRUMENT DATE","PROJECT","SUB PROJECT");

    fputcsv($file,$lineData);

  								
                        	$whr = "";
                        	 if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                        	 	  $whr .= "AND x.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                  				}
                        	$sql = mysqli_query($con,"SELECT y.*,x.id AS ids,x.unique_id AS coll_unique,x.bill_id,x.coll_date,x.amount,x.basi_value,x.gst_value,x.coll_amount,x.deduction,x.bank,x.paymode,x.chq_no,x.non_collt_total,x.collt_total FROM prj_billprint y,coll_collection x WHERE y.orgn = '$org_id' AND y.coll_status ='1' $whr");


                        	while ($fetch = mysqli_fetch_object($sql)) {

								$coll_date = $fetch->coll_date;                       		

								if($fetch->bill_type != '3'){

	    				$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
	    				//echo "SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'";
	    			}else{
	    				$sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_trial_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
	    			}
	    				$fetch_total = mysqli_fetch_object($sql_total);
	    				$value =  $fetch_total->sum_amt;
	    				$basi_value	=	$fetch->basi_value;
	    				$gst_value	=	$fetch->gst_value;
	    				$coll_amount = $fetch->coll_amount;
	    				$deduction	=	$fetch->deduction;
	    				$non_collt_total = $fetch->non_collt_total;
	    				$collt_total = $fetch->collt_total;
	    				$bill_no = $fetch->id;
	    				$date = $fetch->dated;
	    				$ins_date = $fetch->ins_date;

	    				$sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
												$fetch_project = mysqli_fetch_object($sql_pr);
												//echo $fetch_project->pname;
												$pname = $fetch_project->pname;

						$sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
												$fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
												//echo $fetch_sub_project->spname;
												$spname = $fetch_sub_project->spname;

		$lineData = array($coll_date,$value,$basi_value,$gst_value,$coll_amount,$deduction,$non_collt_total,$collt_total,$bill_no,$date,$ins_date,$pname,$spname);

		fputcsv($file,$lineData);											

                        	}
        fclose($file);

        header("Content-Description: File Transfer");

header("Content-Disposition: attachment; filename=".$filename);

header("Content-Type: application/csv"); 



readfile($filename);



// deleting file

//unlink($filename);

exit();

}
?>