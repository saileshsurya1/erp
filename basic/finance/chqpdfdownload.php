<?php
  require_once('html2pdf/html2pdf.class.php');
  require_once('../auth.php');
  require_once('../config.php');
  if(isset($_POST['action'])){
    $fdt = $_REQUEST['fdt'];
    $tdt = $_REQUEST['tdt'];
    $fmfd=date("Y-m-d",strtotime($fdt));
    $fmtd=date("Y-m-d",strtotime($tdt));
    $whr ='';
    $prasentdt=date("Y-m-d");
    if ($fdt!="" AND $tdt!="") {
      $whr .= " AND  x.validfrom BETWEEN '$fmfd' AND '$fmtd' AND ((x.`approvestatus`='1' AND x.validupto >= '$prasentdt') OR (x.`approvestatus`='1' AND p.pay_approval_stat='2' AND x.`recvdstatus`='2') OR (x.`approvestatus`='2'))";
      }
      if ($fdt=="" AND $tdt=="") {
      $whr .= " AND MONTH(x.validfrom)=MONTH(now()) AND YEAR(x.validfrom)=YEAR(now()) AND (x.`approvestatus` IN ('1','2') OR p.pay_approval_stat='2')";
      }
  }
    $sl=0;
    $msgg='';
    $msgg.="
    <html>
      <head>
        <style type='text/css'>
        table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
        table {
              table-layout: fixed;
              width:650px;
          }

          table td {
              word-wrap: break-word;      
              overflow-wrap: break-word;    
          }
        </style>
      </head>
      <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
      $msgg.="
        <table align='center' style='background-color:#EFEFEF;>
          <thead>
            <tr><td colspan='11' align='center'><strong><h3>Cheque Report</h3></strong></td></tr>
            <tr> 
              <th>Sl.No.</th>
              <th>Organisation</th>
              <th>Cheque No.</th>
              <th>Cheque Date</th>
              <th>Amount</th>
              <th>Bank</th>
              <th>Account No</th>
              <th>Benificiary Bame</th>
              <th>Project</th>
              <th>Due Date</th>
              <th>Status</th>
            </tr> 
          </thead>
          <tbody>";
            $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`accnum`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,p.sec_apprv_date, q.chqno,d.`organisation` as orgstn FROM `chqissueentry` x 
              LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno 
              LEFT JOIN fin_payment_entry p ON p.id=q.payent_id 
              LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id`
              LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
              LEFT JOIN `fin_bank` a ON x.`bnkacountno`=a.`id` 
              LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
              LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`
              LEFT JOIN prj_organisation d ON x.`organisation`=d.`id`  
              WHERE x.`status`='1' ".$whr." ORDER BY d.organisation DESC"); 

            $total_results = mysqli_num_rows($result); 
            $st=1;
            while($fetch=mysqli_fetch_object($result))
            { 
              if($fetch->prps_typ=='0' ){
              $supname = $fetch->party_other_nm;
              }else{
              $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
              $res = mysqli_query($con, $sql);
              $fthsplr = mysqli_fetch_object($res);
              $supname = $fthsplr->supplier_name;
              }
              $get_chunqid=mysqli_query($con,"SELECT * FROM `chq_rqentry` where `status`='1' AND `id`='$fetch->reqno' AND `organisation`='$fetch->organisation' AND `aprvl_status`='3'");
              if(mysqli_num_rows($get_chunqid) > 0)
              { 
                $ftch_chunqid=mysqli_fetch_object($get_chunqid); 
                $sqlquery=mysqli_query($con,"SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='$ftch_chunqid->id' and x.`project`=y.`id` "); 
                if(mysqli_num_rows($sqlquery)>0)
                {
                  $prjdata=mysqli_fetch_object($sqlquery);
                  $prjnm = $prjdata->pname;                                
                }
              }
              if($fetch->approvestatus=='1'){ 
                if(isset($_REQUEST['fdt']) || isset($_REQUEST['tdt'])){
                  $fdt = $_REQUEST['fdt'];
                  $tdt = $_REQUEST['tdt'];
                  if($prasentdt >= $fetch->validfrom){
                    $status = "<span style='color:green'>Live</span>/ Due";
                  }else{
                    if($fetch->approvestatus=='1' && $fetch->pay_approval_stat!='2' && $fetch->validupto >= $prasentdt){ $status= "<span style='color:green'>Live</span>"; } 
                  }
                }
              }   
              //if($fetch->approvestatus=='1' && $fetch->pay_approval_stat!='2' && $fetch->validupto >= $prasentdt){ $status= "<span style='color:green'>Live</span>"; } 
              if($fetch->approvestatus=='2'){ $status= "<span style='color:red'>Cancelled</span>"; }
              if($fetch->approvestatus=='1' && $fetch->pay_approval_stat=='2'){ $status= "<span style='color:green'> Completed </span>"; }
              
          $msgg.="
            <tr>
              <td>$st</td>
              <td>$fetch->orgstn</td>
              <td>$fetch->no_ofchq</td>
              <td>$fetch->issuedate</td>
              <td>$fetch->amount</td>
              <td>$fetch->bankname</td>
              <td>$fetch->accnum</td>
              <td>$supname</td>
              <td>$prjnm</td>
              <td>$fetch->validfrom</td>
              <td>$status</td>
            </tr>";
            $st++; }
            $msgg.="
          </tbody>
        </table>
      </body>
    </html>";
    $pdfname="Cheque_report".time(); 
 

if(isset($msgg) && isset($pdfname)){
  try{
    $html2pdf = new HTML2PDF('P', 'A2', 'en', true, 'UTF-8', 0);
    $html2pdf->setDefaultFont("dejavuserif");
    $html2pdf->setTestTdInOnePage(false);
    $html2pdf->pdf->SetDisplayMode('real','continuous');
    //$html2pdf->pdf->SetDisplayMode('fullpage');
    $html2pdf->writeHTML($msgg);
    $pdffilename = "$pdfname.pdf";
    ob_end_clean();
    $html2pdf->Output($pdffilename,'D');//Download Without Saving.
  }catch(HTML2PDF_exception $e){ echo $e; exit; }
}
?>