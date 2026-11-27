  <?php  
    require_once('../../config.php'); 
    //print_r($_POST);
    ////////////////////////get bank name//////////////////////////////////////
        if($_POST['orgs']!='')
        {
            $orgs_id = $_POST['orgs'];
            //echo $orgs_id; 
            //$find=mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `orgname`='$orgs_id' AND `status`='1' GROUP BY nickname ORDER BY nickname ASC");
            $find=mysqli_query($con, "SELECT x.*, y.bankname FROM `fin_bank`x, `fin_bankname` y WHERE x.`orgname`='$orgs_id' AND x.`nickname`=y.`id` AND x.`status`='1' GROUP BY x.nickname ORDER BY x.nickname ASC ");
            if(mysqli_num_rows($find) > 0)
            {
                echo "<option value=''>--Select Bank--</option>";
                while($row=mysqli_fetch_object($find))
                {
                  // $row1['bankname']=$row->bnkname;
                  // $row1['branchname']=$row->branch;
                    echo "<option value='".$row->nickname."'>".$row->bankname."</option>";
                }

            }
            else
            {
                echo "<option value=''>No Records Found</option>";
            }
        }
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////
        // if($_POST['hidnidchqbk'] !='' && $_POST['orgs'] !='')
        // {
        //     ///echo "<option value='dfgfghf'> dfgfghf </option>";
        //     $getdtls = mysqli_query($con, "SELECT * FROM `chq_bkentry` WHERE `id`='".$_POST['hidnidchqbk']."' AND `orgs`='".$_POST['orgs']."'");
        //     $row = mysqli_fetch_object($getdtls);
        //     //echo "SELECT * FROM `chq_bkentry` WHERE `id`='".$_POST['hidnidchqbk']."' AND `orgs`='".$_POST['orgs']."'";
        //     $find=mysqli_query($con, "SELECT DISTINCT `bnkname` FROM `fin_bank` WHERE `orgname`='".$_POST['orgs']."' AND `status`='1'");
        //     //echo "SELECT DISTINCT `bnkname` FROM `fin_bank` WHERE `orgname`='".$_POST['orgs']."' AND `status`='1'";
        //     $selected = "selected";
        //     if(mysqli_num_rows($find) > 0)
        //     {
        //         echo "<option value=''>--Select Bank--</option>";
        //         while($fetch=mysqli_fetch_object($find))
        //         {
        //           // $row1['bankname']=$row->bnkname;
        //           // $row1['branchname']=$row->branch;
                 
        //             ?>
                       <!-- <option value="<?php //echo $fetch->bnkname;?>" <?php //if($row->banknm == $fetch->bnkname){ //echo $selected; }?> ><?php //echo $fetch->bnkname;?></option> -->
                <?php    
                    
        //         }

        //     }
        // }


		
    ?>