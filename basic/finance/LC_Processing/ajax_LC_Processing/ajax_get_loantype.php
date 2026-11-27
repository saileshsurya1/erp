
<?php require_once('../../../config.php'); 
// print_r($_POST);
$html_primary_limit='';$html='';
$lc_checked=$wcdl_checked=$cc_checked=$bg_checked='';

if ($_POST['sanction_id']!=='' && $_POST['orgid']!=='') 
{

  //for edit part
  $finance_all_limit = array();
  if ($_POST['rcrdid']!=='') 
  {
    $sql_all_limits=mysqli_query($con, "SELECT x.orgid, y.* FROM fin_lclimit x, lclimitentry_type y WHERE x.sanc_id_name=y.sanc_id_name AND x.sanc_id_name='".$_POST['sanctionid_name']."' AND  x.orgid='".$_POST['orgid']."' ORDER BY id ASC");

    if (  $sql_all_limits->num_rows > 0 ) 
    {
      while ( $res_all_limits = mysqli_fetch_object($sql_all_limits) ) 
      {
        $finance_all_limit['limits'][]=$res_all_limits->limits;
        $finance_all_limit['fin_bankacc_id'][$res_all_limits->limits]=$res_all_limits->fin_bankacc_id;
      }
      // echo "<pre>";print_r($finance_all_limit);

      //for edit part
      if ( in_array("LC", $finance_all_limit['limits']) )
      {
        $lc_checked="checked";
      }

      if ( in_array("WCDL", $finance_all_limit['limits']) )
      {
        $wcdl_checked="checked";
      }

      if ( in_array("CC", $finance_all_limit['limits']) )
      {
        $cc_checked="checked";
      }

      if ( in_array("BG", $finance_all_limit['limits']) )
      {
        $bg_checked="checked";
      }

    }

  }

  $get_all_limit_sanction= mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `sanc_id`='".$_POST['sanctionid_name']."'  ORDER BY id DESC LIMIT 1");
  $res_all_limit_sanction= mysqli_fetch_object($get_all_limit_sanction);

  $res_all_workingcap=array();

  $fin_work= mysqli_query($con, "SELECT id,loansub_typ,bnkaccno FROM `fin_work_capital` WHERE  `sanction_name`='".$_POST['sanctionid_name']."' AND `org_id`='".$_POST['orgid']."'  ORDER BY id ASC");
  foreach ($fin_work as $key => $res_fin_work) 
  {
    $loan_type=$res_fin_work['loansub_typ'];

    $res_all_workingcap['wrk_cap_id'][]=$res_fin_work['id'];
    $res_all_workingcap['loan_type'][]=$loan_type;
    $res_all_workingcap['bank_accno'][$loan_type]=$res_fin_work['bnkaccno'];
  }
  // echo "<pre>";print_r($res_all_workingcap);

  //for limit LC only
  $html_primary_limit.='<div class="col-lg-12">
            <div class="form-group col-lg-4"><h5><b>Primary Limit</b></h5></div>
            <div class="form-group col-lg-4"><h5><b>Account Number</b></h5></div>
            <div class="form-group col-lg-4"><h5><b>Limit</b></h5></div>
          </div>
          <div class="col-lg-12" id="primary_limit">';

  $check_LC= mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='".$res_all_limit_sanction->id."' AND `loan_type`='LC'  ORDER BY id ASC");
  $res_check_LC = mysqli_fetch_object($check_LC);

  if ($check_LC->num_rows > 0) 
  {
    if ( array_key_exists('loan_type', $res_all_workingcap) && in_array("CC", $res_all_workingcap['loan_type'])) 
    {
      $html_primary_limit.='<div class="form-group col-lg-4"> 
                                <label for="LC"> <input type="checkbox" name="primary_checked_limit" class="checked_limit" id="LC" name="LC" value="LC" '.$lc_checked.'>LC </label> 
                              </div>
                              <div class="form-group col-lg-4"> <input type="text" name="bank_primary_account_num" class="form-control" value="'.$res_all_workingcap['bank_accno']['CC'].'" readonly/> </div> 
                              <div class="form-group col-lg-4"> <input type="text" class="form-control lc_limit" name="bank_primary_amt_lc_limit" value="'.$res_check_LC->loan_limit.'" readonly/> </div>';
    }
    else
    {
      $html_primary_limit.='<div class="form-group col-lg-4"> 
                              <label for="LC"> <input type="checkbox" name="primary_checked_limit" class="checked_limit" id="LC" name="LC" value="LC" '.$lc_checked.'>LC </label> 
                            </div> 
                            <div class="form-group col-lg-4"> 
                              <select class="form-control select2" name="bank_primary_account_num"> 
                                <option value="">--Select Bank Account--</option>';
                                //else fetch bank account in dropdown
                                $bank_account = mysqli_query($con,"SELECT * FROM `fin_bankaccount` WHERE `orgid`='".$_POST['orgid']."' AND `status`='1' ORDER BY `accnm` ASC");
                                foreach ($bank_account as $key => $bankacc) 
                                {
                                  if ($_POST['rcrdid']!=='') 
                                  {
                                    //for edit part
                                    if ( array_key_exists('fin_bankacc_id', $finance_all_limit) ) 
                                    {

                                      if ( array_key_exists('LC', $finance_all_limit['fin_bankacc_id']) && ($bankacc['id']==$finance_all_limit['fin_bankacc_id']['LC']) ) 
                                      {
                                        $lc_selected="selected";
                                      }
                                      else
                                      {
                                        $lc_selected="";  
                                      }
                                      $html_primary_limit.='<option value="'.$bankacc['id'].'" '.$lc_selected.'>'.$bankacc['accnm'].' ( '.$bankacc['accntnum'].' )</option>';
                                    }
                                  }
                                  else
                                  {
                                    $html_primary_limit.='<option value="'.$bankacc['id'].'">'.$bankacc['accnm'].' ( '.$bankacc['accntnum'].' )</option>';
                                  }
                                }
        $html_primary_limit.='</select> 
                            </div> 
                            <div class="form-group col-lg-4"> <input type="text" class="form-control lc_limit" name="bank_primary_amt_lc_limit" value="'.$res_check_LC->loan_limit.'" readonly/> </div>';
    }

    $html_primary_limit.='<input type="hidden" name="primary_lc_limit" value="'.$res_check_LC->id.'"/> <input type="hidden" class="form-control" name="bank_primary_amt_lc_limit" value="'.$res_check_LC->loan_limit.'"/>';

  }
  else
  {
    $html_primary_limit.='<div style="color:red;text-align: center;">NO PRIMARY LIMIT</div>';
  }

  $html_primary_limit.=' </div>'; //end of primary limit

  //for sub limit WCDL, CC
  $html.='<div class="col-lg-12">
            <div class="form-group col-lg-4"><h5><b>Sub Limit</b></h5></div>
            <div class="form-group col-lg-4"><h5><b>Account Number</b></h5></div>
            <div class="form-group col-lg-4"><h5><b>LC Limit</b></h5></div>
          </div>';

  if ( array_key_exists('loan_type', $res_all_workingcap) ) 
  {
    if ( in_array("WCDL", $res_all_workingcap['loan_type']) ) 
    {
      //for wcdl_lc limit
      $fin_loan_type_wcdl_lc= mysqli_query($con, "SELECT * FROM `fin_loan_type_wcdl_lc` WHERE `loan_sanc_id`='".$_POST['sanction_id']."' ORDER BY id ASC");
      $res_loan_type_wcdl_lc = mysqli_fetch_object($fin_loan_type_wcdl_lc);

      if ( $fin_loan_type_wcdl_lc->num_rows > 0 )
      {
        $html.='<div class="col-lg-12"> 
                  <div class="form-group col-lg-4"> 
                    <label for="WCDL"> <input type="checkbox" class="checked_limit" id="WCDL" name="sub_limit[]" value="WCDL" '.$wcdl_checked.' >WCDL</label> 
                  </div> 
                  <div class="form-group col-lg-4"> 
                    <input type="text" name="sub_limit_accno_WCDL" class="form-control" value="'.$res_all_workingcap['bank_accno']['WCDL'].'" readonly/> 
                  </div> 
                  <div class="form-group col-lg-4"> 
                    <input type="text" class="form-control lc_limit" name="lc_limit_amnt_WCDL" value="'.$res_loan_type_wcdl_lc->wcdl_lc_limit.'" readonly/> 
                  </div> 
                </div>';

        $html.='<input type="hidden" name="lc_limit_WCDL" value="'.$res_loan_type_wcdl_lc->id.'"/>';
      }
    }

    if ( in_array("CC", $res_all_workingcap['loan_type']) ) 
    {
      //for cc_lc limit
      $fin_loan_type_cc_lc= mysqli_query($con, "SELECT * FROM `fin_loan_type_cc_lc` WHERE `loan_sanc_id`='".$_POST['sanction_id']."' ORDER BY id ASC");
      $res_loan_type_cc_lc = mysqli_fetch_object($fin_loan_type_cc_lc);

      if ( $fin_loan_type_cc_lc->num_rows > 0 )
      {
        $html.='<div class="col-lg-12"> 
                  <div class="form-group col-lg-4"> 
                    <label for="CC"><input type="checkbox" class="checked_limit" id="CC" name="sub_limit[]" value="CC" '.$cc_checked.' >CC</label> 
                  </div> 
                  <div class="form-group col-lg-4"> 
                    <input type="text" name="sub_limit_accno_CC" class="form-control" value="'.$res_all_workingcap['bank_accno']['CC'].'" readonly/> 
                  </div> 
                  <div class="form-group col-lg-4"> 
                    <input type="text" class="form-control lc_limit" name="lc_limit_amnt_CC" value="'.$res_loan_type_cc_lc->cc_lc_limit.'" readonly/> 
                  </div> 
                </div>';

        $html.='<input type="hidden" name="lc_limit_CC" value="'.$res_loan_type_cc_lc->id.'"/>';

      }
    }
  }

  //for sub limit BG 
  $fin_loan_type_bg_lc= mysqli_query($con, "SELECT * FROM `fin_loan_type_bg_lc` WHERE `loan_sanc_id`='".$_POST['sanction_id']."' AND bg_lc_limit!='' ORDER BY id ASC"); 
  $res_loan_type_bg_lc = mysqli_fetch_object($fin_loan_type_bg_lc);

  if($fin_loan_type_bg_lc->num_rows > 0)
  {

    if ( array_key_exists('loan_type', $res_all_workingcap) && in_array("CC", $res_all_workingcap['loan_type']) ) 
    {
      $html.='<div class="col-lg-12"> 
                  <div class="form-group col-lg-4"> 
                    <label for="BG">  <input type="checkbox" class="checked_limit" id="BG" name="sub_limit[]" value="BG" '.$bg_checked.'>BG</label> 
                  </div> 
                  <div class="form-group col-lg-4"> <input type="text" name="sub_limit_accno_BG" class="form-control" value="'.$res_all_workingcap['bank_accno']['CC'].'" readonly/> </div> 
                  <div class="form-group col-lg-4"> <input type="text" class="form-control lc_limit" name="lc_limit_amnt_BG" value="'.$res_loan_type_bg_lc->bg_lc_limit.'" readonly/> </div> 
                </div>';
    }
    else
    {
      $html.='<div class="col-lg-12"> 
                <div class="form-group col-lg-4"> 
                  <label for="BG"><input type="checkbox" class="checked_limit" id="BG" name="sub_limit[]" value="BG" '.$bg_checked.'>BG</label> 
                </div> 
                <div class="form-group col-lg-4"> 
                  <select class="form-control select2" name="sub_limit_bank_accno_BG"> 
                    <option value="">--Select Bank Account--</option>';
                    //else fetch bank account in dropdown
                    $bank_account = mysqli_query($con,"SELECT * FROM `fin_bankaccount` WHERE `orgid`='".$_POST['orgid']."' AND `status`='1' ORDER BY `accnm` ASC");
                    foreach ($bank_account as $key => $bankacc) 
                    {
                      if ($_POST['rcrdid']!=='') 
                      {
                        //for edit part
                        if ( array_key_exists('fin_bankacc_id', $finance_all_limit) ) 
                        {
                          if ( array_key_exists('BG', $finance_all_limit['fin_bankacc_id']) && ($bankacc['id']==$finance_all_limit['fin_bankacc_id']['BG']) ) 
                          {
                            $bg_selected="selected";
                          }
                          else
                          {
                            $bg_selected="";  
                          }
                          
                          $html.='<option value="'.$bankacc['id'].'" '.$bg_selected.'>'.$bankacc['accnm'].'( '.$bankacc['accntnum'].' )</option>';
                        }
                      }
                      else
                      {
                        $html.='<option value="'.$bankacc['id'].'">'.$bankacc['accnm'].'( '.$bankacc['accntnum'].' )</option>';
                      }
                    }
          $html.='</select> 
                </div> 
                <div class="form-group col-lg-4">  
                  <input type="text" class="form-control lc_limit" name="lc_limit_amnt_BG" value="'.$res_loan_type_bg_lc->bg_lc_limit.'" readonly/> 
                </div> 
              </div>';
    }

    $html.='<input type="hidden" name="lc_limit_BG" value="'.$res_loan_type_bg_lc->id.'"/>';

  }

  echo $html_primary_limit.$html;
}

?>

<script type="text/javascript">
  $(document).ready(function () {

    $("input[type='checkbox']").click(function (e)
    {
        var total = 0;
        $('input:checkbox:checked').each(function(){
          let limit_val=$(this).closest("div").siblings(".form-group").find(".lc_limit").val();
          total += isNaN(parseInt( limit_val )) ? 0 : parseInt( limit_val );
        });   

        $("#lmt").val(total);

    });

    var total_checked = 0;
    $('input:checkbox:checked').each(function(){
      let limit_val=$(this).closest("div").siblings(".form-group").find(".lc_limit").val();
      total_checked += isNaN(parseInt( limit_val )) ? 0 : parseInt( limit_val );
    });   

    $("#lmt").val(total_checked);

  });
</script>



          
            

