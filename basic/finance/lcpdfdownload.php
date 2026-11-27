<?php
  error_reporting(0);
  require_once('html2pdf/html2pdf.class.php');
  //require_once 'PHPMailer-master/class.phpmailer.php';
  require_once('../auth.php');
  require_once('../config.php');
  include "dbFunctions.php";
  $db = new Dbfunctions($con);
  if(isset($_POST['action'])){
    $orgns = $_REQUEST['organisation_id'];
    $from_date = $_REQUEST['from_date'];
    $to_date = $_REQUEST['t_date'];
    $status = $_REQUEST['expstatus'];
    $fmfd=date("Y-m-d",strtotime($from_date));
    $fmtd=date("Y-m-d",strtotime($to_date));

    $sl=0;
    $msgg='';
    $msgg.="
    <html>
      <head>
        <style type='text/css'>
        table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
        .alright{text-align: right;}
        .addrs{width: 240px;word-wrap: break-word;vertical-align: top;}
        .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
        .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
        .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
        .rpimg{padding-top:2px;}
        </style>
      </head>
      <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
      $msgg.="
        <table>
          <thead>
            <tr style='background-color: #d9edf7';> 
              <th>Sl. No.</th>
              <th>LC Number</th>
              <th>Issuing Bank</th>
              <th>Acc No.</th>
              <th>Date</th>
              <th>Amount</th>
              <th>Used</th>
              <th>LC Balance</th>
              <th>Paid</th>
              <th>Balance</th>
              <th>Limit Used</th>
              <th>Client</th>
            </tr> 
          </thead>
          <tbody>";
          echo "SELECT DISTINCT x.`lcnumid` , x.`orgid`, y.`lcnum`, y.`aprv_status`,x.`lcamnt`, z.`bnkname`, z.`id` AS bankid, z.`accnum`, a.`supplier_name` FROM `fin_lcasgn_stmt` x ,fin_lce y,`fin_bank` z,`prj_supplier` a WHERE x.`bnkid`=z.`id` and x.`splrid`=a.`id` and x.`orgid`='$orgns' and x.`lcnumid`=y.`id` and y.`aprv_status`='$status' and x.`invcdt` >= '$fmfd' AND x.`invcdt` <= '$fmtd' ORDER BY x.`invcdt` DESC";
            $result = mysqli_query($con,"SELECT DISTINCT x.`lcnumid` , x.`orgid`, y.`lcnum`, y.`aprv_status`,x.`lcamnt`, z.`bnkname`, z.`id` AS bankid, z.`accnum`, a.`supplier_name` FROM `fin_lcasgn_stmt` x ,fin_lce y,`fin_bank` z,`prj_supplier` a WHERE x.`bnkid`=z.`id` and x.`splrid`=a.`id` and x.`orgid`='$orgns' and x.`lcnumid`=y.`id` and y.`aprv_status`='$status' and x.`invcdt` >= '$fmfd' AND x.`invcdt` <= '$fmtd' ORDER BY x.`invcdt` DESC");

            $total_results = mysqli_num_rows($result); 
            $st=1;
            while($fetch=mysqli_fetch_object($result))
            { 
            $amount=$fetch->lcamnt;
            $lcbal=$amount-$used;
            $balance=$used-$paidshow; 
            $id=$fetch->id; 

            $rslt = mysqli_query($con,"SELECT `lcisuedt` FROM `fin_lcasgn`  WHERE lcnumid='$fetch->lcnumid'");
            $fth=mysqli_fetch_object($rslt);
            $lcdte=$fth->lcisuedt;
            $usedshow=0;
            $rsltusd = mysqli_query($con,"SELECT sum(invcamnt) as suminvcamnt FROM `fin_lcasgn_stmt` WHERE `orgid`='$fetch->orgid' AND `bnkid`='$fetch->bankid' AND `lcnumid`='$fetch->lcnumid' and typ='invc'");
            $fthusd=mysqli_fetch_object($rsltusd);
            $used=$fthusd->suminvcamnt;
            if($used!=''){
            $usedshow=$used;
            }

            $paidshow=0;
            $rsltpaid = mysqli_query($con,"SELECT sum(invcamnt) as paidsum FROM `fin_lcasgn_stmt` WHERE `orgid`='$fetch->orgid' AND `bnkid`='$fetch->bankid' AND `lcnumid`='$fetch->lcnumid' and typ<>'invc'");
            $fthpaid=mysqli_fetch_object($rsltpaid);
            $paid=$fthpaid->paidsum;
            if($paid!=''){
            $paidshow=$paid;
            }
            if($usedshow==$paidshow){  
            $limitused=$amount-$paidshow-$lcbal;
            $ttllimitused=$ttllimitused+$limitused;
            }else{  
            $limitused=$amount-$paidshow;
            $ttllimitused=$ttllimitused+$limitused;
            } 
          $msgg.="
            <tr>
              <td>$st</td>
              <td>$fetch->lcnum</td>
              <td>$fetch->bnkname</td>
              <td>$fetch->accnum</td>
              <td>$lcdte</td>
              <td>amount</td>
              <td>$usedshow</td>
              <td>$lcbal</td>
              <td>$paidshow</td>
              <td>$balance</td>
              <td>$limitused</td>
              <td>$fetch->supplier_name</td>
            </tr>";
            $st++; }
            $msgg.="
          </tbody>
        </table>
      </body>
    </html>";
    $pdfname="lc_report".time(); 
  }

if(isset($msgg) && isset($pdfname)){
  try{
    $html2pdf = new HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(5, 5, 5, 5));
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