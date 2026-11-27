<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['smtdown_treport'])){

if(isset($_POST['orgn'])){

	$orgns = $_POST['orgn'];
	
}
	$filename = "collection_report.csv";

	$file = fopen($filename,"w");

	$lineData = array("Sl No.","Employee Name","Employee Code","Amount","Total Credit","Total Debit");

    fputcsv($file,$lineData);


	$sql = mysqli_query($con,"select DISTINCT employee_name from exp_journal_entry where organisation='$orgns'");
	
	 $total_results = mysqli_num_rows($sql);
	 $i=1;
	 	while($row=mysqli_fetch_object($sql)){

				$slno=$i;  $i++;  //slno
		
		$fnmsql=mysqli_query($con,"select fullname from mstr_emp where id='$row->employee_name'");
		$fnm=mysqli_fetch_object($fnmsql);
		  
		  		$fullname=$fnm->fullname; //fullname  

		$empcode=mysqli_query($con,"select emp_cre_id from hr_assign_department where empname_id ='$row->employee_name' and status='1'");
		$rows=mysqli_num_rows($empcode);
		if($rows>0){
			$empcode=mysqli_fetch_object($empcode);
			$empcode=$empcode->emp_cre_id;
		}else{
			$empcode="NA";
		}

				 $empcode=$empcode;  // empcode
			 
		$ext=mysqli_query($con,"select * from fin_opening_balance where seltypname='$row->employee_name' and orgnsn='$orgns'");
		if(mysqli_num_rows($ext)>0){
			$dta=mysqli_fetch_object($ext);
			$amount=$dta->opnbalamt;
		}else{
			$amount=0;
		}
				
				 $amount= $amount; //amount 
		
		$sqlamount=mysqli_query($con,"select y.amount from exp_journal_entry x,exp_journal_expenditure y where x.`organisation`='$orgns' and x.employee_name='$row->employee_name' and x.id=y.journal_id  order by x.id desc");
		$rows=mysqli_num_rows($sqlamount);
		$ttldebit=0;
		while($dataamount=mysqli_fetch_object($sqlamount)){ 
				$debit=$dataamount->amount;
				$ttldebit=$ttldebit+$debit;
		}   
		$ttlcredit="0"; 
		
					$totalcredit=$ttlcredit; //totalcredit
		
					$totaldebit=$ttldebit; //totaldebit
		
		$bal=$amount-$ttldebit+$ttlcredit; 
		
					$balance=$bal;  //balance

		$lineData = array($slno,$fullname,$empcode,$amount,$totalcredit,$totaldebit,$balance);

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