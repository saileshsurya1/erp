  <?php
  require_once('../../auth.php'); 
  require_once('../../config.php'); 
    // print_r($_POST);  
    if ($_POST['captl_loan_id']==''  && $_POST['hide_sanc_id']=='') 
    {
      $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `org_id`='".$_POST['orgname']."' AND ((`firstg_apv`='1' AND `scndstg_apv`='2') AND (`firstg_cancl`='0' AND `scndstg_cancl`='0')) ORDER BY sanc_id ASC");
      while ($fthsanc = mysqli_fetch_object($getsanc)) 
      {
        echo "<option value='".$fthsanc->id."'>".$fthsanc->sanc_id."</option>";
      }
     
    }
    if ($_POST['captl_loan_id']!='' && $_POST['hide_sanc_id']!='') 
    {
      //$arr=array();
      // $fin_work_capital = mysqli_query($con, "SELECT sanctnid FROM `fin_work_capital` WHERE id='".$_POST['captl_loan_id']."' AND sanctnid='".$_POST['hide_sanc_id']."' ");
      // $work_capital = mysqli_fetch_object($fin_work_capital);

      $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `org_id`='".$_POST['orgname']."' AND ((`firstg_apv`='1' AND `scndstg_apv`='2') AND (`firstg_cancl`='0' AND `scndstg_cancl`='0')) ORDER BY sanc_id ASC");
      $selected = "selected";
      
      while ($fthsanc = mysqli_fetch_object($getsanc)) 
      {

        ?>
        <option value='<?=$fthsanc->id?>' <?php if ($_POST['hide_sanc_id']==$fthsanc->id) { echo $selected;}?> ><?=$fthsanc->sanc_id?></option>
        <?php
      }
    }

  ?>
