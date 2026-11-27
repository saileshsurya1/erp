<?php require_once('../config.php'); ?>
<?php
if($_POST['lcnumid']!='')
{
  $lcnumid = $_POST['lcnumid'];
  $sql = "SELECT x.*, b.`bnkname`,b.`accnum`,y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id`and x.`id`='$lcnumid' and  x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1' ORDER BY x.`id` DESC";
  $res = mysqli_query($con, $sql);
  $cnt=mysqli_num_rows($res);
  if($cnt > 0)
  {
    $row = mysqli_fetch_object($res);
    $id=$row->id;
    $orgnm=$row->organisation;
    $orgid=$row->orgid;
    $bnknm=$row->bnkname;
    $bnkid=$row->issuebank;
    $accnm=$row->accnum;
    $accid=$row->accnoid;
    $dte=$row->issudt;
    $lcsplrnm=$row->supplier_name;
    $lcsplrid=$row->partyid;    
    $amnt=$row->amnt;
    $cday=$row->cday;
  }else{
    $orgid='';
    $orgnm='';
    $bnknm='';
    $bnkid='';
    $accid='';
    $accnm='';
    $dte='';
    $lcsplrid='';
    $lcsplrnm='';
    $amnt='';
    $cday='';
  }

  $sl=1; 
  $fin_lcasgn=mysqli_query($con,"SELECT * FROM fin_lcasgn WHERE lcnumid='".$lcnumid."' AND aprv_status='2' ");

  if ($fin_lcasgn->num_rows>0) 
  {
    while ( $data_fin_lcasgn=mysqli_fetch_object($fin_lcasgn) ) 
    {
      $sqlquery=mysqli_query($con,"SELECT Lcasgn_dtls.*, Prj_dis.inv_no, Prj_dis.invc_dte
                              FROM fin_lcasgn_dtls AS Lcasgn_dtls
                              LEFT JOIN `prj_dispatch` AS Prj_dis ON Lcasgn_dtls.`PO_uniq_id`=Prj_dis.`unique_id`
                              WHERE Lcasgn_dtls.lcasgnid='".$data_fin_lcasgn->id."' AND Lcasgn_dtls.rcrdstatus!='2' AND 
                              Lcasgn_dtls.id NOT IN (SELECT inv_no FROM fin_payment_entry_lc_inv_charg) 
                              ORDER BY Lcasgn_dtls.id DESC");
      $data=mysqli_fetch_object($sqlquery);
      if($sqlquery->num_rows>0)
      {
        echo "<tr><td><input type='checkbox' name='chkinv[]' id='chkinv' value='" . $data->id ."/". $data->invcamnt . "'></td>";
        echo "<td>" . $sl++ . "</td>";
        echo "<td>" . $data->inv_no . "</td>";
        echo "<td>" . $data->invc_dte . "</td>";
        echo "<td>" . $data->invcamnt . "</td></tr>";
      }
      else
      {
        echo "<tr> <td colspan='4' style='color:red; text-align:center;'>NO INVOICE FOUND</td> </tr>";
      }
    }
  }
  else
  {
    echo "<tr> <td colspan='4' style='color:red; text-align:center;'>NO INVOICE FOUND</td> </tr>";
  }

}

?>
<script type="text/javascript">
  $('input:checkbox').change(function ()
  {
    var total = 0;
    $('input:checkbox:checked').each(function(){
      var a = $(this).val();
      var b = a.split("/");
      // total += isNaN(parseInt(b[1])) ? 0 : parseInt(b[1]);
       total += parseFloat(b[1]);
    });


  $("#chkamt").val(total.toFixed(2));
    var test = document.getElementById('demo').value;
    if (test=='') 
    {
      var tstamt = 0;
    }
    else
    {
      var tstamt = test;
    }
    
    var chkamt = document.getElementById('chkamt').value;
    if (chkamt=='') {
      var chkamt1 = 0;
    }else{
      var chkamt1 = chkamt;
    }

    var fin_amt = parseFloat(tstamt)+parseFloat(chkamt1);
    $("#total_amt").val(fin_amt.toFixed(2));
  });
</script>
