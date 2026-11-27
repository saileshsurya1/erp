<?php 
require_once("../../../config.php"); 
require_once("../../../mpdf/mpdf/mpdf.php"); 
//print_r($_POST); exit;

//$arr_mainid = $_POST['arr_mainid'];
$trail = $_POST['trail'];
$arr_mainid = explode(',', $_POST['arr_mainid']);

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
          <h3><center>ANNEXURE</center></h3>
        </td>
      </tr>
    </table>
    <table class="mb-1">
      <tr class="success border_round border-bottom-2">
        <th width="5%">Sl No.</th>
        <th width="8%">Date</th>
        <th>Organisation </th>
        <th>CH RN</th>
        <th>Purpose</th>
        <th>Project</th>
        <th>Party Name</th>
        <th>Cheque Type</th>
        <th>Amount</th>
        <th>No. of Cheques </th>
      </tr>
      <?php
      $j = 0;
      foreach($arr_mainid as $mainid){
      	$j++;
      	$data = mysqli_query($con,"SELECT * FROM `chq_rqentry` WHERE `id`='$mainid'");
      	$fetch = $data->fetch_object();
      	$id = $fetch->id;
      	$date = date('d-m-Y', strtotime($fetch->entrydate));
      	$cheq_no = $fetch->chquniqnm;
      	$cheq_type = $fetch->chqtyp;
      	$amount = $fetch->amount;
      	$no_ofchq = $fetch->noofchq;
      	// == orgnisation 
      	$orgisatn=$fetch->organisation;
        if($orgisatn=='' || $orgisatn==0){
          $org_name = "NA";
        }else{
          $orgnm=mysqli_query($con,"SELECT * from prj_organisation where `status`='1' and id='$orgisatn'");
          $orgdetl=mysqli_fetch_object($orgnm);
          $org_name = $orgdetl->organisation;
        }
        //== purpose
      	if($fetch->propstyp=='1') {
          $purps = "SUPPLY";
        }
        else
        {
          if($fetch->prpsnm==0)$purps ="OTHERS(SPECIFY DETAILS)";
          else if($fetch->prpsnm==2)$purps ="Insurance";
          else if($fetch->prpsnm==3)$purps ="Finance";                       
          else if($fetch->prpsnm==4)$purps ="New account Opening";                       
          else if($fetch->prpsnm==5)$purps ="For Unsecured Loan";                     
          else if($fetch->prpsnm==6)$purps ="DD";                       
          else if($fetch->prpsnm==7)$purps ="FD";                       
          else if($fetch->prpsnm==8)$purps ="Vendor";                       
          else if($fetch->prpsnm==9)$purps ="Transporter";                       
          else if($fetch->prpsnm==10)$purps ="Employee";                      
        }
        //==project name
        if($fetch->propstyp=='1') {
          $prjnm=mysqli_query($con,"SELECT x.chq_rqentryid,x.project,y.`id`, y.`pname` FROM `chq_rqentry_apnd` x,`prj_project` y WHERE x.`project`=y.`id` AND x.`chq_rqentryid`='$fetch->id' ORDER BY `x`.`project` ASC ");
          while($row = mysqli_fetch_object($prjnm)) { 
            $prjname = '<li>'.$row->pname.'</li>';
          }
        }
        else if($fetch->propstyp!='1' && $fetch->id=="") {
          $prjname ='NA';
        }
        else{
          $prjnm=mysqli_query($con,"SELECT `pname` FROM prj_project WHERE id='$fetch->prjct'");
          $prjdetl=mysqli_fetch_object($prjnm);
          $prjname = '<li>'.$prjdetl->pname.'</li>';
        }
        //== party name
        if($fetch->propstyp!='1'){
          $party_nm = $fetch->prtyother;
        }else{ 
          $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
          $fthsplr = mysqli_fetch_object($splrqr);
          $party_nm = $fthsplr->supplier_name;
        } 
        ?>
        <tr>
          <td><?php echo $j;?></td>
          <td><?php echo $date;;?></td>
          <td><?php echo $org_name;?></td>
          <td><?php echo $cheq_no;?></td>
          <td><?php echo $purps;?></td>
          <td><?php echo $prjname;?></td>
          <td><?php echo $party_nm; ?></td>
          <td><?php echo $cheq_type;?></td>
          <td><?php echo $amount;?></td>
          <td><?php echo $no_ofchq;?></td>
          <?php
          if($trail=='1'){
          	$sqlquery=mysqli_query($con,"SELECT x.*,y.`fullname` from chq_rqentry_aprvl x LEFT JOIN mstr_emp y ON x.`aprvr_id`=y.`id` WHERE x.`chq_rqentry_id`='$id' ORDER BY x.id DESC");
          	?>
	          <tr>
	          	<th class="bor-0"></th>
	          	<th class="bg-gray">Date</th>
	          	<th class="bg-gray">Approval Stage Status</th>
	          	<th colspan="3" class="bg-gray">Approved By</th>
	          	<th colspan="4" class="bg-gray">Message</th>
	          </tr>
	          <?php
	          while($data=$sqlquery->fetch_object()){
	          	$apvldate = date('d-m-Y', strtotime($data->updated_on));
	          	if($data->holdonstatus==1){
                $stats ="On Hold";
              }
              else{
                if($data->aprvr_stg==4 )$stats ="recheck";
                if($data->aprvr_stg==0 )$stats = "Raised"; 
                if($data->aprvr_stg==1)$stats = "Passed"; 
                if($data->aprvr_stg==2)$stats ="Approved";
                if($data->aprvr_stg==3)$stats ="Released"; 
              }
              $apvl_by = $data->fullname;
              $msg = $data->msg;
		          ?>
		          <tr>
		          	<td class="bor-0"></td>
		          	<td><?=$apvldate?></td>
		          	<td><?=$stats?></td>
		          	<td colspan="3"><?=$apvl_by?></td>
		          	<td colspan="4"><?=$msg?></td>
		          </tr>
		          <?php
	          }
	        }
	        ?>
        </tr>
        <?php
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
  $mpdf->Output("Chequest_list_report".date("Y-m-d").".pdf", 'I');

  //out put in browser below output function
  $mpdf->Output();
  exit;
  ?> 