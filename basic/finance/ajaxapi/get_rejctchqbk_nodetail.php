    <?php  
    require_once('../../config.php'); 
    //print_r($_POST);
    ////////////////////////get Cheque Book No.//////////////////////////////////////
    if(isset($_POST['bank_acno']))
	    {
		    $bank_acno = $_POST['bank_acno'];
		    //echo $orgs_id; 
		    $find=mysqli_query($con, "SELECT * FROM `chq_bkentry` WHERE `bankacno`='$bank_acno' AND `apvl_status`='1'");
            if(mysqli_num_rows($find) > 0)
            {   echo "<option value=''>--Select Cheque Book No.--</option>";
            	while($row=mysqli_fetch_object($find))
			    {
			       echo "<option value='".$row->id."'>".$row->chkbk_no."</option>";
			    }

            }
            else
            {
                echo "<option>No Records Found</option>";
            }
        
		}
    ?>