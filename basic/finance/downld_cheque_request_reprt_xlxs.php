<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

  
<?php
$filename="Cheque_request_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

			$enteredid=$_SESSION['ERP_SESS_ID'];
			$fdt = $_GET['fromdt'];
            $tdt = $_GET['todt'];
            $fmfd=date("Y-m-d",strtotime($fdt));
            $fmtd=date("Y-m-d",strtotime($tdt));
            $whr ='';
            $prasentdt=date("Y-m-d");
            if ($fdt!="" AND $tdt!="") {
            $whr .= " AND  x.entrydate BETWEEN '$fmfd' AND '$fmtd'";
            }
            if ($fdt=="" AND $tdt=="") {
                $whr .= "";
            }
            
            $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.enteredby=y.id ".$whr." ORDER BY x.`id` DESC");
    
    $lineData = array("#","Date","Cheques Request Number","Purpose","Cheque Type","Amount","Status");


fputcsv($file,$lineData);
 
	$i=1;      
	while($fetch=mysqli_fetch_object($result))
	{    
        		$a = $fetch->entrydate;
				$b=$fetch->chquniqnm;
                if($fetch->propstyp=='1') {
                     $prp= "SUPPLY";
                    }
                    else
                    {
                    if($fetch->prpsnm==0) {
                        $prp= "OTHERS(SPECIFY DETAILS)";
                    }else if($fetch->prpsnm==2){  
                        $prp= "Insurance";
                    }else if($fetch->prpsnm==3){  
                        $prp= "Finance";                       
                    }else if($fetch->prpsnm==4){  
                        $prp= "New account Opening";                       
                    }else if($fetch->prpsnm==5){  
                        $prp= "For Unsecured Loan";                     
                    }else if($fetch->prpsnm==6){  
                        $prp= "DD";                       
                    }else if($fetch->prpsnm==7){  
                        $prp= "FD";                       
                    }else if($fetch->prpsnm==8){  
                        $prp= "Vendor";                       
                    }else if($fetch->prpsnm==9){  
                        $prp= "Transporter";                       
                    }else if($fetch->prpsnm==10){ 
                        $prp= "Employee";                      
                    }
                    } 
				$c=$prp;
				$d=$fetch->chqtyp;
				$e=$fetch->amount;
                $holdstatus=$fetch->holdstatus;
                    if($holdstatus=='1'){             
                     $sts="On Hold";
                    }else{ 
                    $aprv=$fetch->aprvl_status;
                    if($aprv=='0'){ 
                    $sts="Raised";
                      } 
                    if($aprv=='1'){
                    $sts="Passed";
                      } 
                    if($aprv=='2'){ 
                    $sts="Approved";
                    } 
                    if($aprv=='3'){
                    $sts="Released";
                      }
                    if($aprv=='4'){ 
                    $sts="Cancel";
                     }
                    } 
				$f=$sts;

              	$lineData = array($i,$a,$b,$c,$d,$e,$f);
				  

	fputcsv($file,$lineData); 
	$i++; 
			}
    fclose($file);
	header("Content-Description: File Transfer");
	header("Content-Disposition: attachment; filename=".$filename);
	if ($fdt!="" AND $tdt!="") {
        $msg= "Displaying Data Of From Date :($fmfd) To :($fmtd)";
        }
        if ($fdt=="" AND $tdt=="") {
            $msg= "Displaying All Date Record";
        }
	$contents = "$msg \t \n";
	header("Content-Type: application/csv"); 
	header("Content-Type: text/html");
	echo $contents;
	readfile($filename); 
	unlink($filename);
	
exit();
?>

