<?php
  require_once('../../auth.php');
  require_once('../../config.php'); 
  require_once("../mpdf/mpdf.php");
?>

<?php
  if(isset($_POST['action'])){
    $fdt = $_REQUEST['fdt'];
    $tdt = $_REQUEST['tdt'];
    $fmfd=date("Y-m-d",strtotime($fdt));
    $fmtd=date("Y-m-d",strtotime($tdt));
    $whr ='';
    $whrdeflt ="";
    $prasentdt=date("Y-m-d");
    if ($fdt!="" AND $tdt!="") {
      $whr .= " AND  x.validfrom BETWEEN '$fmfd' AND '$fmtd'";
      $whrdeflt .= " AND  x.validfrom <= '$prasentdt' AND  x.validfrom BETWEEN '$fmfd' AND '$fmtd'";
      }
    // else{
    //   $whr .= " AND  x.validfrom between DATE_FORMAT(current_date() ,'%Y-%m-01') and current_date()";
    //   }
      if ($fdt=="" AND $tdt=="") {
      $whr .= " AND  x.validfrom between DATE_FORMAT(current_date() ,'%Y-%m-01') and current_date()";
      $whrdeflt .= " AND  x.validfrom <= '$prasentdt' AND  x.validfrom between DATE_FORMAT(current_date() ,'%Y-%m-01') and current_date()";
      }
  }
    $sl=0;
    $output='';
    $ms='';
    $output.="
    <html>
      <head>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet'>
        <style type='text/css'>
          table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
         
        </style>
      </head>
      <body>";
      $output.="
        <table class='table table-hover table-bordered'>
          <thead>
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
            $result = mysqli_query($con,"SELECT y.`chquniqnm`,x.*,z.`bankname`,b.`fullname`,c.`organisation` as orgstn, d.`no_ofchq`, a.accnum FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`mstr_emp` b ,prj_organisation c, `chq_bkno_list` d, `fin_bank` a WHERE x.`organisation`=c.`id` AND x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=d.`id` and x.`bnkacountno`=a.`id` and (x.`approvestatus`='4' OR x.`approvestatus`='2' OR x.`approvestatus`='6') ".$whr." ORDER BY x.`id` desc ");
            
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
            // if($fetch->approvestatus=='6'){ 
            //   $status = "Live";
            // }
            if($fetch->approvestatus=='6'){ 
              //$status = "Live";
              if(isset($_REQUEST['fdt']) || isset($_REQUEST['tdt'])){
                $fdt = $_REQUEST['fdt'];
                $tdt = $_REQUEST['tdt'];
                if($prasentdt >= $fetch->validfrom){
                  $status = "<span style='color:red'>Live</span>/ Due";
                }else{
                  $status = "<span style='color:red'>Live</span>";
                }
              }
            }elseif ($fetch->approvestatus=='4') {
              $status = "Completed";
            }elseif($fetch->approvestatus=='2'){
              $status = "Cancelled";
            }
            //elseif ($fetch->approvestatus=='6') {
              //if($prasentdt >= $fetch->validfrom){ 
               // $status = "Due";
              //}
              // if(isset($_REQUEST['fdt']) || isset($_REQUEST['tdt'])){
              //   $fdt = $_REQUEST['fdt'];
              //   $tdt = $_REQUEST['tdt'];
              //   if($fdt > $fetch->validfrom){
              //     echo "Due/Live";
              //   }else{
              //     echo "<span style='color:red'>Live</span>";
              //   }
              // }else{
              //   if($prasentdt > $fetch->validfrom){
              //     echo "Due/Live";
              //   }else{
              //     echo "<span style='color:red'>Live</span>";
              //   }
              // }
            //}
          $output.="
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
            $output.="
          </tbody>
        </table>
      </body>
    </html>";
   $pdfname="Cheque_report".time(); 

    //////////////////////////////////////////////////////////////////////////////////////
    $mpdf = new mPDF('c',    // mode - default ''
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
       
      // Define the Header/Footer before writing anything so they appear on the first page
      $mpdf->SetHTMLHeader('
      <div style="text-align: center; font-weight: bold;">
          Cheque Report list 
      </div>');
       // Set a simple Footer including the page number
      $mpdf->setFooter('{PAGENO}');    
      ob_start();  
      
      

      // //call watermark content and image
      // $content = ob_get_contents();
      //$mpdf->SetWatermarkText('Surya International');
      $mpdf->showWatermarkText = true;
      $mpdf->watermarkTextAlpha = 0.1;
      $mpdf->WriteHTML($output);
      $pdffilename = "$pdfname.pdf";
      ob_end_clean();

      //save the file put which location you need folder/filname
      $pdfString =$mpdf->Output($pdffilename, 'D');
      //$pdfString =$mpdf->Output("Cheque_report".date("Y-m-d").".pdf", 'D');

      exit(); 
?>