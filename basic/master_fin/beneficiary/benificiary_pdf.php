<?php 
require_once("../../config.php"); 
require_once("../../mpdf/mpdf/mpdf.php"); 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 

$action = $_REQUEST['action'];
//== beneficiary account list filter
if($action == "beneficiary_accunt_list"){
  //print_r($_POST); exit;
  $subtyp_id = $_POST['subtyp_id'];
  $benificry_id = $_POST['benificry_id'];
  $accunt_type = $_POST['accunt_type'];
  $bnk_nm = $_POST['bnk_nm'];
  $branch_nm = $_POST['branch_nm'];
  $menuid = $_POST['menuid'];
  
  $where_con = '';
  //===
  $maintable = "fin_beneficiary_accuntdtls";
  $histrytable = "fin_beneficiary_accunt_apvl";
  $mainstatus = "apvl_status"; //= main table
  $mainstage = "stage_no"; //= main table
  $maincreated_by = "created_by";
  //===
  if($subtyp_id =='' || $subtyp_id =='NULL'){
      $where_con .= "";
  }else{
      $where_con .= " AND x.subtype='".$subtyp_id."'";
  }
  if($benificry_id =='' || $benificry_id =='NULL'){
      $where_con .= "";
  }else{
      $where_con .= " AND x.beneficiary_nm='".$benificry_id."'";
  }
  if($accunt_type =='' || $accunt_type =='NULL'){
      $where_con .= "";
  }else{
      $where_con .= " AND x.accunt_type='".$accunt_type."'";
  }

  if($bnk_nm =='' || $bnk_nm =='NULL'){
      $where_con .= "";
  }else{
      $where_con .= " AND x.banknm='".$bnk_nm."'";
  }
  if($branch_nm =='' || $branch_nm =='NULL'){
      $where_con .= "";
  }else{
      $where_con .= " AND x.branchnam='".$branch_nm."'";
  }
  

  //print_r($arr_mainid);
  $mpdf = $mpdf = new mPDF('c',    // mode - default ''
     '',    // format - A4, for example, default ''
     0,     // font size - default 0
     '',    // default font family
     15,    // margin_left
     15,    // margin right
     16,    // margin top
     16,    // margin bottom
     9,     // margin header
     9,     // margin footer
     'P');  // L - landscape, P - portrait

    $mpdf->setFooter('{PAGENO}');    
     ob_start();  
  ?>
  <style>
    *{
      margin: 0 !important;
      box-sizing: border-box;
      font-family: sans-serif;
    }
    table {
      font-size: 10px !important;
      font-family: sans-serif;
      vertical-align: top;
      border-collapse: collapse;
      text-align: left;
      width: 100%;
      border: 1px solid #000;
    }
    .bor-0{
      border: unset !important;
    }
    th ,td{
      border: 1px solid #000 ;
      text-align: left;
      padding: 5px;
    }
    .wid-50{width: 50%;}
    .text_center{text-align: center;}
    .border-bottom-2 {
      border-bottom: 1px solid #cbcbcb !important;
    }
    .bg-gray{
      background-color: #ccc !important;
    }
    .mb-1 {
      margin-bottom: 0.25rem!important;
    }
    .border-bottom-0 {
      border-bottom: 0!important;
    }
  </style> 
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <table class="mb-1">
      <tr class="success border_round border-bottom-2">
        <td class="bor-0 wid-50">
          <h3><center>Beneficiary Account List</center></h3>
        </td>
      </tr>
    </table>
    <table class="mb-1">
      <tr class="success border_round border-bottom-2">
        <th width="5%">Sl No.</th>
        <th>Beneficiary Name</th>
        <th>SubType</th>
        <th>Account Type</th>
        <th>Account Number</th>
        <th>Bank Name</th>
        <th>IFSC/SWIFT Code</th>
        <th>Branch Name</th>
        <th>From</th>
        <th>Status</th>
      </tr>
      <?php
      $j = 0;
      $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
        LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
        LEFT JOIN `mstr_emp` z ON x.created_by=z.id
        WHERE x.entry_stats='1' ".$where_con." ORDER BY x.id DESC");
      if($result->num_rows > 0){
        while($ftch_dtls = $result->fetch_object()){
        	$j++;
          $id = $ftch_dtls->id; 
          $subtype = $ftch_dtls->subtype; 
          $beneficiary_nmid = $ftch_dtls->beneficiary_nm;

          $subtype_name = $ftch_dtls->subtypenm;
          $account_type = $ftch_dtls->accunt_type;
          $account_no = $ftch_dtls->account_no;
          $banknm = $ftch_dtls->banknm;
          $branchnam = $ftch_dtls->branchnam;
          $apvl_status = $ftch_dtls->apvl_status;
          $stage_no = $ftch_dtls->stage_no;
          $created_by = $ftch_dtls->created_by;
          $creation_on = $ftch_dtls->creation_on;
          $deptid = getdeptid($con, $created_by);

          //== Benificiary name
          $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
          $res = $sql->fetch_object();
          $lnkwith=$res->lnkwith;
          $col_nm=$res->col_nm;

          $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
          $fthbnficiary = $gtbnficiary->fetch_object();
          $benificiary_name = $fthbnficiary->$col_nm;

          //==IFSC/Swift Code
          if($ftch_dtls->accunt_type == 'Domestic')$code = $ftch_dtls->domtic_ifsc;
          if($ftch_dtls->accunt_type == 'International')$code =$ftch_dtls->swift_code;
          
          //=pending with======
          $history_fornid = 'benficary_acunt_id'; //= history table foran id
          $histry_apvlid = 'aprvl_id'; //= history table
          $histry_act_status = 'act_status'; //= history table
          $histry_remrk = "remarks"; //history table 

          //= status
          if($apvl_status == '0'){
              $stat = 'Request Raised';
              $color = 'color:Orange';
          }else{
              $stat =  getstatus($con,$histrytable,$history_fornid,$id,$histry_remrk,$histry_act_status);
              $color = 'color:blue';
          }
          
            //-From where 
            $from_where = $ftch_dtls->from_where;
            if($from_where == '1'){
                $from_where_data = 'Operator';
            }else if($from_where == '2'){
                $from_where_data = 'Supplier';
            }else if($from_where == '4'){
                $from_where_data = 'Vendor';
            }else if($from_where == '5'){
                $from_where_data = 'Transporter';
            }else if($from_where == '6'){
                $from_where_data = 'Other';
            }else if($from_where == '7'){
                $from_where_data = 'Customer';
            }else{
                $from_where_data = '';
            }
          ?>
          <tr>
            <td><?php echo $j;?></td>
            <td><?php echo $benificiary_name;;?></td>
            <td><?php echo $subtype_name;?></td>
            <td><?php echo $account_type;?></td>
            <td><?php echo $account_no;?></td>
            <td><?php echo $banknm;?></td>
            <td><?php echo $code; ?></td>
            <td><?php echo $branchnam;?></td>
            <td><?php echo $from_where_data;?></td>
            <td><span style="<?php echo $color;?>"><b><?php echo $stat;?></b></span></td>
          </tr>
          <?php
        }
      }else{
        echo'<tr><td colspan="9" class="text_center">No Record Found</td></tr>';
      }
      ?>
    </table>
    <table>
  </div>
  <?php
  $content = ob_get_contents();
  ob_end_clean();
  $mpdf->WriteHTML($content);

  //save the file put which location you need folder/filname
  $mpdf->Output("Beneficiary_Account_List".date("Y-m-d").".pdf", 'D');

  //out put in browser below output function
  //$mpdf->Output();
  exit;
}

//== beneficiary list filter
if($action == "benificiary_listdtls"){
  //print_r($_POST); exit;
  $subtyp_id = $_GET['subtyp_id'];
  $benificry_id = $_GET['benificry_id'];
  $accunt_type = $_GET['accunt_type'];
  $bnk_nm = $_GET['bnk_nm'];
  $branch_nm = $_GET['branch_nm'];
  $accountno_or_code = $_GET['accountno_or_code'];
  $menuid = $_GET['menuid'];
  
  $where_con = '';
  //===
  $maintable = "fin_beneficiary_accuntdtls";
  $histrytable = "fin_beneficiary_accunt_apvl";
  $mainstatus = "apvl_status"; //= main table
  $mainstage = "stage_no"; //= main table
  $maincreated_by = "created_by";
  //===
  if($subtyp_id =='' || $subtyp_id =='NULL'){
    $where_con .= "";
  }else{
    $where_con .= " AND x.subtype='".$subtyp_id."'";
  }
  if($benificry_id =='' || $benificry_id =='NULL'){
    $where_con .= "";
  }else{
    $where_con .= " AND x.beneficiary_nm='".$benificry_id."'";
  }
  if($accunt_type =='' || $accunt_type =='NULL'){
    $where_con .= "";
  }else{
    $where_con .= " AND x.accunt_type='".$accunt_type."'";
  }

  if($bnk_nm =='' || $bnk_nm =='NULL'){
    $where_con .= "";
  }else{
    $where_con .= " AND x.banknm='".$bnk_nm."'";
  }
  if($branch_nm =='' || $branch_nm =='NULL'){
    $where_con .= "";
  }else{
    $where_con .= " AND x.branchnam='".$branch_nm."'";
  }
  if($accountno_or_code =='' || $accountno_or_code =='NULL'){
      $where_con .= "";
  }else{
      $where_con .= " AND (x.`account_no` LIKE '%" .$accountno_or_code."%' OR x.`domtic_ifsc` LIKE '%".$accountno_or_code."%' OR x.`swift_code` LIKE '%".$accountno_or_code."%')";
  }
  

  //print_r($arr_mainid);
  $mpdf = $mpdf = new mPDF('c',    // mode - default ''
     '',    // format - A4, for example, default ''
     0,     // font size - default 0
     '',    // default font family
     15,    // margin_left
     15,    // margin right
     16,    // margin top
     16,    // margin bottom
     9,     // margin header
     9,     // margin footer
     'P');  // L - landscape, P - portrait

    $mpdf->setFooter('{PAGENO}');    
     ob_start();  
  ?>
  <style>
    *{
      margin: 0 !important;
      box-sizing: border-box;
      font-family: sans-serif;
    }
    table {
      font-size: 10px !important;
      font-family: sans-serif;
      vertical-align: top;
      border-collapse: collapse;
      text-align: left;
      width: 100%;
      border: 1px solid #000;
    }
    .bor-0{
      border: unset !important;
    }
    th ,td{
      border: 1px solid #000 ;
      text-align: left;
      padding: 5px;
    }
    .wid-50{width: 50%;}
    .text_center{text-align: center;}
    .border-bottom-2 {
      border-bottom: 1px solid #cbcbcb !important;
    }
    .bg-gray{
      background-color: #ccc !important;
    }
    .mb-1 {
      margin-bottom: 0.25rem!important;
    }
    .border-bottom-0 {
      border-bottom: 0!important;
    }
  </style> 
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <table class="mb-1">
      <tr class="success border_round border-bottom-2">
        <td class="bor-0 wid-50">
          <h3><center>Beneficiary Account List</center></h3>
        </td>
      </tr>
    </table>
    <table class="mb-1">
      <tr class="success border_round border-bottom-2">
        <th width="5%">Sl No.</th>
        <th>Beneficiary Name</th>
        <th>SubType</th>
        <th>Account Type</th>
        <th>Account Number</th>
        <th>Bank Name</th>
        <th>IFSC/SWIFT Code</th>
        <th>Branch Name</th>
      </tr>
      <?php
      $j = 0;
      $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
        LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
        LEFT JOIN `mstr_emp` z ON x.created_by=z.id
        WHERE x.entry_stats='1' AND x.`apvl_status`='1' ".$where_con." ORDER BY x.id DESC");
      if($result->num_rows > 0){
        while($ftch_dtls = $result->fetch_object()){
          $j++;
          $id = $ftch_dtls->id; 
          $subtype = $ftch_dtls->subtype; 
          $beneficiary_nmid = $ftch_dtls->beneficiary_nm;

          $subtype_name = $ftch_dtls->subtypenm;
          $account_type = $ftch_dtls->accunt_type;
          $account_no = $ftch_dtls->account_no;
          $banknm = $ftch_dtls->banknm;
          $branchnam = $ftch_dtls->branchnam;
          $apvl_status = $ftch_dtls->apvl_status;
          $stage_no = $ftch_dtls->stage_no;
          $created_by = $ftch_dtls->created_by;
          $creation_on = $ftch_dtls->creation_on;
          $deptid = getdeptid($con, $created_by);

          //== Benificiary name
          $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
          $res = $sql->fetch_object();
          $lnkwith=$res->lnkwith;
          $col_nm=$res->col_nm;

          $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
          $fthbnficiary = $gtbnficiary->fetch_object();
          $benificiary_name = $fthbnficiary->$col_nm;

          //==IFSC/Swift Code
          if($ftch_dtls->accunt_type == 'Domestic')$code = $ftch_dtls->domtic_ifsc;
          if($ftch_dtls->accunt_type == 'International')$code =$ftch_dtls->swift_code;
          
          //=pending with======
          $history_fornid = 'benficary_acunt_id'; //= history table foran id
          $histry_apvlid = 'aprvl_id'; //= history table
          $histry_act_status = 'act_status'; //= history table
          $histry_remrk = "remarks"; //history table 
          ?>
          <tr>
            <td><?php echo $j;?></td>
            <td><?php echo $benificiary_name;;?></td>
            <td><?php echo $subtype_name;?></td>
            <td><?php echo $account_type;?></td>
            <td><?php echo $account_no;?></td>
            <td><?php echo $banknm;?></td>
            <td><?php echo $code; ?></td>
            <td><?php echo $branchnam;?></td>
          </tr>
          <?php
        }
      }
      else{
        echo '<tr><td colspan="8" class="text_center">No Record found</td></tr>';
      }
      ?>
    </table>
    <table>
  </div>
  <?php
  $content = ob_get_contents();
  ob_end_clean();
  $mpdf->WriteHTML($content);

  //save the file put which location you need folder/filname
  $mpdf->Output("Beneficiary_List".date("Y-m-d").".pdf", 'D');

  //out put in browser below output function
  //$mpdf->Output();
  exit;
}
?>

  