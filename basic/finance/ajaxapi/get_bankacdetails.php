  <?php  
    require_once('../../config.php'); 
    ///print_r($_POST);

   /////////////////////////get bank account no.//////////////////////////////
       
        if($_POST['banknm']!='' && $_POST['orgs']!='')
        {
            $banknmid = $_POST['banknm'];
            $orgsid = $_POST['orgs'];
            //echo $orgs_id; 
            //$find=mysqli_query($con, "SELECT `accnum` FROM `fin_bank` WHERE `id`='$banknmdtls' AND `status`='1'");
            $find=mysqli_query($con, "SELECT id, `accnum` FROM `fin_bank` WHERE `orgname`='$orgsid' AND `nickname`='$banknmid' AND `status`='1' ");
            if(mysqli_num_rows($find) > 0)
            {
                echo "<option value=''>--Select Bank A/C No.--</option>";
                while($fetch=mysqli_fetch_object($find))
                {
                    echo "<option value='".$fetch->id."'>".$fetch->accnum."</option>";
                }

            }
            else
            {
                echo "<option>No Records Found</option>";
            }
        }
        
    ?>
