<?php
    require_once('../../auth.php'); 
    require_once('../../config.php'); 
  ?> 
  <?php
  //////////////////////////////////////////////////////////////////////////////////////////////////
    // if(isset($_POST['isuebnknm']) && isset($_POST['orgid']))
    // {
    //   $getdtls = mysqli_query($con, "SELECT id,banknm FROM `chq_bkentry` WHERE `orgs`= '".$_POST['orgid']."' AND `banknm`= '".$_POST['isuebnknm']."' AND `apvl_status`='1' Group BY banknm ");
    //   //echo "SELECT id,banknm FROM `chq_bkentry` WHERE `orgs`= '".$_POST['orgid']."' AND `banknm`= '".$_POST['isuebnknm']."' AND `apvl_status`='1' Group BY banknm";
    //   if(mysqli_num_rows($getdtls) > 0){
    //     while($ftch_dtls = mysqli_fetch_object($getdtls)){
         
    //       $getchqno = mysqli_query($con, "SELECT no_ofchq FROM `chq_bkno_list` WHERE `chqbkenty_id`='$ftch_dtls->id' AND `status`='1' Group BY no_ofchq");
    //       //echo "SELECT * FROM `chq_bkno_list` WHERE `chqbkenty_id`='$id' AND `status`='1'";

    //       while ($ftch_chqno = mysqli_fetch_object($getchqno)) {
    //         echo "<option value='".$ftch_chqno->id."'>".$ftch_chqno->no_ofchq."</option>";
    //       }

    //     }
    //   }
    // }
    ///////////////////////////////////////////////////////////////////////////////////////////
    if($_POST['isuebnknm']!='' && $_POST['orgid']!='' && $_POST['bnkacountnoid']!='')
    {
      $isuebnknmid = $_POST['isuebnknm'];
      $orgid = $_POST['orgid'];
      $bnkacountnoid = $_POST['bnkacountnoid'];
      $getdtls = mysqli_query($con, "SELECT n.* FROM (SELECT x.no_ofchq,x.id,x.chqbkenty_id FROM chq_bkno_list x, chq_bkentry y WHERE x.chqbkenty_id = y.id AND x.status='1') AS n JOIN (SELECT id,banknm,orgs,bankacno FROM `chq_bkentry` WHERE `orgs`= '$orgid' AND `banknm`= '$isuebnknmid' AND `bankacno`='$bnkacountnoid' AND `apvl_status`='1') AS m ON n.chqbkenty_id=m.id ORDER BY n.no_ofchq ASC ");
      if(mysqli_num_rows($getdtls) > 0)
      {
        echo "<option value=''>--Select Cheque Number--</option>";
        while($ftch_dtls = mysqli_fetch_object($getdtls))
        {
          echo "<option value='".$ftch_dtls->id."'>".$ftch_dtls->no_ofchq."</option>";
        }
      }
      else{
        echo "<option value=''>No Records Found</option>";
      }
    }
 ?>