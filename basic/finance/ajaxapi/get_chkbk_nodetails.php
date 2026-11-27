    <?php  
    require_once('../../config.php'); 
    //print_r($_POST);
    ////////////////////////get bank accountn no//////////////////////////////////////
    if(isset($_POST['bankacno']))
	    {
		    $bankacno = $_POST['bankacno'];
		    //echo $orgs_id; 
		    $find=mysqli_query($con, "SELECT COUNT(bankacno) as acno FROM `chq_bkentry` WHERE `bankacno`='$bankacno' AND `status`='1'");
            if(mysqli_num_rows($find) > 0)
            {
            	while($row=mysqli_fetch_object($find))
			    {
			       echo $row->acno+1;
			      // $row1['branchname']=$row->branch;
			    }

            }
        
		}
    ?>