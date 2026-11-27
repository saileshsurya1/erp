  <?php  
    require_once('../../config.php'); 
    ///print_r($_POST);

   /////////////////////////get bank account no.//////////////////////////////
        if($_POST['banknm_id']!='' && $_POST['orgid']!='')
        {
            $banknm_id = $_POST['banknm_id'];
             $orgid = $_POST['orgid'];
            //echo $orgs_id; 
            //$find=mysqli_query($con, "SELECT * FROM `chq_bkentry` WHERE `orgs`='$orgid' AND `banknm`='$banknm_id' AND `apvl_status`='1'  GROUP BY `bankacno`");
            $find=mysqli_query($con, "SELECT x.bankacno, y.accnum FROM `chq_bkentry` x, `fin_bank` y WHERE x.bankacno=y.id AND x.`orgs`='$orgid' AND x.`banknm`='$banknm_id' AND x.`apvl_status`='1' GROUP BY x.`bankacno`");
            if(mysqli_num_rows($find) > 0)
            {
                echo "<option value=''>--Select Bank A/C No.--</option>";
                while($fetch=mysqli_fetch_object($find))
                {
                    echo "<option value='".$fetch->bankacno."'>".$fetch->accnum."</option>";
                }

            }
            else
            {
                echo "<option>No Records Found</option>";
            }
        }
        
    ?>
