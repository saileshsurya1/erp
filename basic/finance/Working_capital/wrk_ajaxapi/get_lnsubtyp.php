<?php
  require_once('../../../auth.php'); 
  require_once('../../../config.php'); 
  ?>
  <?php 
  if($_POST['captl_loan_id'] != '' && $_POST['hide_sanc_id'] != '')
  {
     // print_r($_POST);
    ?>
    <div class="form-group">
      <label for="Loan Sub Type">Loan Sub Type</label>
      <select class="form-control select2" name="loansub_typ" id="loansub_typ" onChange="load_Sbtylmt(this.value)">
        <option value="">--- Select ---</option>
        
        <?php
          $getlntyp1 = mysqli_query($con, "SELECT * FROM `fin_work_capital` WHERE `id`='".$_POST['captl_loan_id']."' AND  `sanctnid`='".$_POST['hide_sanc_id']."' ");
          $getlntyp1 = mysqli_fetch_object($getlntyp1);
          
          $getlntyp = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='".$_POST['hide_sanc_id']."' ORDER BY loan_type ASC");
         $selected= "selected";
          while ($fthlntyp = mysqli_fetch_object($getlntyp)) 
          {
            if($_POST['captl_loan_id'] !=='' && $_POST['hide_sanc_id'] !=='')
            {
              if($fthlntyp->loan_type != '' && $fthlntyp->loan_type != 'BG' && $fthlntyp->loan_type != 'LC') 
              {
            ?>
              <option value="<?php echo $fthlntyp->loan_type; ?>" <?php if($getlntyp1->loansub_typ == $fthlntyp->loan_type){ echo $selected;}?> ><?php echo $fthlntyp->loan_type;?> </option>
            <?php 
              }
            }
            // else
            // {
            //   if($fthlntyp->loan_type != '') 
            //     {
            //       echo '<option value="'.$fthlntyp->loan_type.'">'.$fthlntyp->loan_type.'</option>';
            //     }
            // }
          }
        ?>
      </select>
    </div>
  <?php
  }
  else
  {
    $id = $_POST['sancid'];
  ?>
    <div class="form-group">
      <label for="Loan Sub Type">Loan Sub Type</label>
      <select class="form-control select2" name="loansub_typ" id="loansub_typ" onChange="load_Sbtylmt(this.value)">
        <option value="">--- Select ---</option>
        <?php
          $get_sanction_name = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE sanc_id='".$_POST['sanctionid_name']."' ORDER BY id DESC LIMIT 1");
          $res_sanction_name = mysqli_fetch_object($get_sanction_name);

          $getlntyp = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE fin_loan_type.loan_sanc_id='".$res_sanction_name->id."' AND NOT EXISTS (SELECT * FROM `fin_work_capital` WHERE fin_loan_type.loan_type = fin_work_capital.loansub_typ AND fin_work_capital.sanction_name='".$_POST['sanctionid_name']."')");

          while ($fthlntyp = mysqli_fetch_object($getlntyp)) 
          {
            if($fthlntyp->loan_type != '' && $fthlntyp->loan_type != 'BG' && $fthlntyp->loan_type != 'LC') 
            {
              echo '<option value="'.$fthlntyp->loan_type.'">'.$fthlntyp->loan_type.'</option>';
            }
          }

          ?>
      </select>
    </div>
  <?php
   
  }
   
  ?>
    
