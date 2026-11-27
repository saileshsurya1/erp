<?php 
require_once('../../auth.php');
require_once('../../config.php');

$inid=$_GET['id']; 

$query = "SELECT * FROM `fin_customers` WHERE `id`='$inid'";

$fetchsql=mysqli_query($con,$query);
$fetchdataobj=mysqli_fetch_object($fetchsql);


    $fullname=$fetchdataobj->prmcontnm;
    $cust_id=$inid;
    $contact=$fetchdataobj->workph;
    $uname=$fetchdataobj->workph;
    $utype= 0;
    $uemail=$fetchdataobj->cusmail;
    $password=md5('password');
    $cpassword=md5($_POST['confirmPassword']);
	$defaultpassword=md5('password');
	
	$firm_type = $_GET['firm_type'] ?? '';
    $firm_type_query = "SELECT `pan_no` FROM `rtl_add_retailer` WHERE `conversion_cust_id`='$cust_id'";
    $firm_type_result = mysqli_query($con, $firm_type_query);
    $firm_type_row = mysqli_fetch_assoc($firm_type_result);
    $pan_no = $firm_type_row['pan_no'] ?? '';
    if (!empty($pan_no)) {
        $check = mysqli_query($con, "select * from  customer_login LEFT JOIN rtl_add_retailer ON customer_login.cust_id = rtl_add_retailer.conversion_cust_id where customer_login.contact='$contact' and rtl_add_retailer.pan_no='$pan_no'");
    } else {
        $check = mysqli_query($con, "select * from  customer_login where contact='$contact'");
    }               

// 	$check=mysqli_query($con,"select * from  customer_login where contact='$contact'");
    $checkrows=mysqli_num_rows($check);
	if($checkrows>0) {
	    if (!empty($pan_no)) {
		 echo "<script>
            alert('Already Registered Mobile Number with Pan No.');
            window.history.back();
          </script>";
	    } else {
	      echo "<script>
            alert('Already Registered Mobile Number');
            window.history.back();
          </script>";  
	    }
	}
	else{
        $checkid=mysqli_query($con,"select * from customer_login ORDER BY id DESC LIMIT 1");
        $checkidrows=mysqli_num_rows($checkid);
        $checkrs=mysqli_fetch_object($checkid);
		$created_on = date('Y-m-d H:i:s');
		$sqlfst = "INSERT INTO `customer_login` (`cust_id`,`fullname`,`contact`,`uemail`,`upass`,`masterpass`,`status`,`created_on`,`utype`,`uname`, `firm_type`,`entry_type`) VALUES ('$cust_id','$fullname','$contact','$uemail','$password','$defaultpassword','1','$created_on','$utype','$contact', '$firm_type', 'existing')";
        
		$query2=mysqli_query($con,$sqlfst);
		if ($query2)
		{
           echo "<script>
                alert('Assigned Successfully Please Login');
                window.history.back();
                </script>";
		   mysqli_close($con);
		}
	}


?>