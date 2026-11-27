<?php 
require_once('../auth.php'); 
require_once('../config.php'); 
require_once('PHPExcel/Classes/PHPExcel.php'); 
require_once('mpdf/mpdf.php'); 


$whr = "";
$whr1 = "";
$whr_ei = "";
$whr1_ei = "";
$whr_coll = "";
$whr1_coll = "";
$dwnlod_link = '';
if(isset($_GET['frmdate']) && isset($_GET['todate']) && isset($_GET['organisation']))
{
    $frmdate=$_GET['frmdate'];
    $todate=$_GET['todate'];
    $org_id=$_GET['organisation'];



    if ($_GET['frmdate']!='' && $_GET['todate']!= "") 
    {
        $whr .= "AND x.`dated` BETWEEN '".$frmdate."' AND '".$todate."' ";
        $whr_ei .= "AND dtl_ei.`dated` BETWEEN '".$frmdate."' AND '".$todate."' ";
        $whr_coll .= "AND x.`created_date` BETWEEN '".$frmdate."' AND '".$todate."' ";
        $f_date=date('Y-m-d', strtotime('-1 day', strtotime($frmdate)));
        $l_date=date('Y-m-d', strtotime('-1 day', strtotime($todate)));
    }

    if ($_GET['organisation']!='') 
    {
        $whr1 .= "AND x.`orgn`='".$org_id."' ";
        $whr1_ei .= "AND dtl_ei.`org_id`='".$org_id."' ";
        $whr1_coll .= "AND y.`org_id`='".$org_id."' ";
    }
    $dwnlod_link .= "&frmdate=".$frmdate."&todate=".$todate."&org_id=".$org_id;
}else{
    $frmdate="";
    $todate="";
    $org_id="";
    $f_date=date('Y-m-01');
    $l_date=date('Y-m-t');
    $whr .= "AND x.`dated` BETWEEN '".$f_date."' AND '".$l_date."' ";
    $whr_ei .= "AND dtl_ei.`dated` BETWEEN '".$f_date."' AND '".$l_date."' ";
    $whr_coll .= "AND x.`created_date` BETWEEN '".$f_date."' AND '".$l_date."' ";
    $dwnlod_link .= "&frmdate=".$frmdate."&todate=".$todate."&org_id=".$org_id;
}

 

if(isset($_GET['type']) && $_GET['type']=="excel")
{
    $objPHPExcel= new PHPExcel();
    $filename="proj_summary_report".date("Y-m-d").".xlsx";
    $file = fopen($filename,"w");
      
    

    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Sl. No.')
                                  ->setCellValue('B5', 'ORGANISATION')
                                  ->setCellValue('C5', 'PROJECT')
                                  ->setCellValue('D5', 'SUB PROJECT')
                                  ->setCellValue('E5', 'OPENING AMOUNT')
                                  ->setCellValue('F5', 'BILLING AMOUNT')
                                  ->setCellValue('G5', 'COLLECTED RECEIVED AMOUNT')
                                  ->setCellValue('H5', 'COLLECTED DEDUCTION AMOUNT')
                                  ->setCellValue('I5', 'COLLECTED TOTAL AMOUNT')
                                  ->setCellValue('J5', 'OUTSTANDING');
    $p=0;
    $row=5;

    $subprj_sql=mysqli_query($con,"SELECT * FROM prj_subproject");
    
        while ($subprj_fetch = mysqli_fetch_object($subprj_sql)) 
        {
        
            $sql1 = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
            FROM prj_billprint AS x
            LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
            LEFT JOIN prj_project AS z ON x.project_id=z.id
            LEFT JOIN prj_organisation AS org ON x.orgn=org.id
            WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.dated <= '$f_date'");

            $sql_ei1= mysqli_query($con,"SELECT dtl_ei.*, y.spname, z.pname, org.organisation 
            FROM prj_billprint_ei AS x
            LEFT JOIN prj_billprint_ei_dtl AS dtl_ei ON dtl_ei.bill_id=x.id
            LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
            LEFT JOIN prj_project AS z ON x.project_id=z.id
            LEFT JOIN prj_organisation AS org ON x.org_id=org.id
            WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND dtl_ei.bill_type='EI' AND x.dtl_ei <= '$f_date'");

            $opening_proj=0;
            $opening_ei=0;
            $total_coll_amt1=0;
            $project_name="";
            $sub_project_name="";
            $organisation="";
            if(mysqli_num_rows($sql1)>0 || mysqli_num_rows($sql_ei1)>0) 
            {
            $sql = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
            FROM prj_billprint AS x
            LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
            LEFT JOIN prj_project AS z ON x.project_id=z.id
            LEFT JOIN prj_organisation AS org ON x.orgn=org.id
            WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.dated <= '$f_date'");

            $sql_ei= mysqli_query($con,"SELECT dtl_ei.*, y.spname, z.pname, org.organisation 
            FROM prj_billprint_ei AS x
            LEFT JOIN prj_billprint_ei_dtl AS dtl_ei ON dtl_ei.bill_id=x.id
            LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
            LEFT JOIN prj_project AS z ON x.project_id=z.id
            LEFT JOIN prj_organisation AS org ON x.org_id=org.id
            WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND dtl_ei.bill_type='EI' AND dtl_ei.dated <= '$f_date'");

                while ($fetch = mysqli_fetch_object($sql))
                {
                $unique_id = $fetch->unique_id;
                $project_name=$fetch->pname;
                $sub_project_name=$fetch->spname;
                $organisation=$fetch->organisation;
                
                $WS_amt_details = mysqli_query($con,"SELECT SUM(amount) AS WS_amnt FROM prj_amt_details  WHERE unique_id='".$unique_id."' ");
                if(mysqli_num_rows($WS_amt_details)>0){
                $fetch_WS_amt=mysqli_fetch_object($WS_amt_details);
                $proj_amt=$fetch_WS_amt->WS_amnt;
                }else{
                $proj_amt=0;   
                }

                $trial_amt_details = mysqli_query($con,"SELECT SUM(amount) AS trial_amnt FROM prj_amt_trial_details  WHERE unique_id='".$unique_id."' ");
                if(mysqli_num_rows($trial_amt_details)>0){
                $fetch_trial_amt=mysqli_fetch_object($trial_amt_details);
                $proj_trial_amnt=$fetch_trial_amt->trial_amnt;
                }else{
                $proj_trial_amnt=0;  
                }

                $opening_proj = $opening_proj+$proj_amt+$proj_trial_amnt;
                }
                
                while ($fetch_ei = mysqli_fetch_object($sql_ei))
                {
                $unique_id_ei = $fetch_ei->unique_id;
                $project_name=$fetch_ei->pname;
                $sub_project_name=$fetch_ei->spname;
                $organisation=$fetch_ei->organisation;

                $WS_amt_details_ei = mysqli_query($con,"SELECT SUM(amount) AS WS_amnt_ei FROM prj_amt_details_ei WHERE unique_id='".$unique_id_ei."' ");
                if(mysqli_num_rows($WS_amt_details_ei)>0){
                $fetch_WS_amt_ei=mysqli_fetch_object($WS_amt_details_ei);
                $proj_amt_ei=$fetch_WS_amt_ei->WS_amnt_ei;
                }else{
                $proj_amt_ei=0;   
                }

                $trial_amt_details_ei = mysqli_query($con,"SELECT SUM(amount) AS trial_amnt_ei FROM prj_amt_trial_details_ei  WHERE unique_id='".$unique_id_ei."' ");
                if(mysqli_num_rows($trial_amt_details_ei)>0){
                $fetch_trial_amt_ei=mysqli_fetch_object($trial_amt_details_ei);
                $proj_trial_amnt_ei=$fetch_trial_amt_ei->trial_amnt_ei;
                }else{
                $proj_trial_amnt_ei=0;  
                }

                $opening_ei = $opening_ei+$proj_amt_ei+$proj_trial_amnt_ei; 
                }

                $coll_sql1 = mysqli_query($con,"SELECT x.*, SUM(x.coll_amount) AS total_coll_amt1 FROM coll_collection AS x
                LEFT JOIN prj_billprint_ei AS y ON x.EI_invoice_no=y.EI_inv_no
                WHERE x.collection_approve NOT IN('3','6','9') AND x.collection_approve = '7' AND y.sp_id='$subprj_fetch->id'  AND x.created_date <= '$f_date'");
                
                $coll_fetch1=mysqli_fetch_object($coll_sql1);
                $total_coll_amt1=$coll_fetch1->total_coll_amt1;
                

            }else{
            $sql = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
            FROM prj_billprint AS x
            LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
            LEFT JOIN prj_project AS z ON x.project_id=z.id
            LEFT JOIN prj_organisation AS org ON x.orgn=org.id
            WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id'");

            $sql_ei= mysqli_query($con,"SELECT dtl_ei.*, y.spname, z.pname, org.organisation 
            FROM prj_billprint_ei AS x
            LEFT JOIN prj_billprint_ei_dtl AS dtl_ei ON dtl_ei.bill_id=x.id
            LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
            LEFT JOIN prj_project AS z ON x.project_id=z.id
            LEFT JOIN prj_organisation AS org ON x.org_id=org.id
            WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND dtl_ei.bill_type='EI'");
            }
        if(mysqli_num_rows($sql)>0 || mysqli_num_rows($sql_ei)>0)
        {
            while($row_fetch=mysqli_fetch_object($sql)){
                $project_name=$row_fetch->pname;
                $sub_project_name=$row_fetch->spname;
                $organisation=$row_fetch->organisation;
            }
            while($row_fetch1=mysqli_fetch_object($sql_ei)){
                $project_name=$row_fetch1->pname;
                $sub_project_name=$row_fetch1->spname;
                $organisation=$row_fetch1->organisation;
            }
            $proj_sql = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
            FROM prj_billprint AS x
            LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
            LEFT JOIN prj_project AS z ON x.project_id=z.id
            LEFT JOIN prj_organisation AS org ON x.orgn=org.id
            WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' $whr $whr1");

            $proj_sql_ei= mysqli_query($con,"SELECT dtl_ei.*, y.spname, z.pname, org.organisation 
            FROM prj_billprint_ei AS x
            LEFT JOIN prj_billprint_ei_dtl AS dtl_ei ON dtl_ei.bill_id=x.id
            LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
            LEFT JOIN prj_project AS z ON x.project_id=z.id
            LEFT JOIN prj_organisation AS org ON x.org_id=org.id
            WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND dtl_ei.bill_type='EI' $whr_ei $whr1_ei");

            $coll_sql = mysqli_query($con,"SELECT x.*, SUM(x.coll_amount) AS total_coll_amt,SUM(x.cash_rcv) AS tot_received_amt,SUM(x.deduction) AS tot_deduct_amt FROM coll_collection AS x
            LEFT JOIN prj_billprint_ei AS y ON x.EI_invoice_no=y.EI_inv_no
            WHERE x.collection_approve NOT IN('3','6','9') AND x.collection_approve = '7' AND y.sp_id='$subprj_fetch->id' $whr_coll");

            
            $p++;$row++;

            $total_WST_amnt=0;
            $total_WST_amnt_ei=0;
            
            
            if(mysqli_num_rows($proj_sql)>0){
                while ($proj_fetch = mysqli_fetch_object($proj_sql))
                {
                $unique_id = $proj_fetch->unique_id;
                $project_name=$proj_fetch->pname;
                $sub_project_name=$proj_fetch->spname;
                $organisation=$proj_fetch->organisation;

                $WS_amt_details = mysqli_query($con,"SELECT SUM(amount) AS WS_amnt FROM prj_amt_details  WHERE unique_id='".$unique_id."' ");
                if(mysqli_num_rows($WS_amt_details)>0){
                $fetch_WS_amt=mysqli_fetch_object($WS_amt_details);
                $proj_amt=$fetch_WS_amt->WS_amnt;
                }else{
                $proj_amt=0;   
                }

                $trial_amt_details = mysqli_query($con,"SELECT SUM(amount) AS trial_amnt FROM prj_amt_trial_details  WHERE unique_id='".$unique_id."' ");
                if(mysqli_num_rows($trial_amt_details)>0){
                $fetch_trial_amt=mysqli_fetch_object($trial_amt_details);
                $proj_trial_amnt=$fetch_trial_amt->trial_amnt;
                }else{
                $proj_trial_amnt=0;  
                }

                $total_WST_amnt = $total_WST_amnt+$proj_amt+$proj_trial_amnt;
                }
            }
            if(mysqli_num_rows($proj_sql_ei)>0){
                while ($proj_fetch_ei = mysqli_fetch_object($proj_sql_ei))
                {
                $unique_id_ei = $proj_fetch_ei->unique_id;
                $project_name=$proj_fetch_ei->pname;
                $sub_project_name=$proj_fetch_ei->spname;
                $organisation=$proj_fetch_ei->organisation;

                $WS_amt_details_ei = mysqli_query($con,"SELECT SUM(amount) AS WS_amnt_ei FROM prj_amt_details_ei WHERE unique_id='".$unique_id_ei."' ");
                if(mysqli_num_rows($WS_amt_details_ei)>0){
                $fetch_WS_amt_ei=mysqli_fetch_object($WS_amt_details_ei);
                $proj_amt_ei=$fetch_WS_amt_ei->WS_amnt_ei;
                }else{
                $proj_amt_ei=0;   
                }

                $trial_amt_details_ei = mysqli_query($con,"SELECT SUM(amount) AS trial_amnt_ei FROM prj_amt_trial_details_ei  WHERE unique_id='".$unique_id_ei."' ");
                if(mysqli_num_rows($trial_amt_details_ei)>0){
                $fetch_trial_amt_ei=mysqli_fetch_object($trial_amt_details_ei);
                $proj_trial_amnt_ei=$fetch_trial_amt_ei->trial_amnt_ei;
                }else{
                $proj_trial_amnt_ei=0;  
                }

                $total_WST_amnt_ei = $total_WST_amnt_ei+$proj_amt_ei+$proj_trial_amnt_ei;
                }
            }

           

            if(mysqli_num_rows($coll_sql)>0){
                $fetch_coll=mysqli_fetch_object($coll_sql);
                $total_coll_amt=$fetch_coll->total_coll_amt;
                $total_rcv_amt=$fetch_coll->tot_received_amt;
                $total_ded_amt=$fetch_coll->tot_deduct_amt;
            }else{
                $total_coll_amt=0;
                $total_rcv_amt=0;
                $total_ded_amt=0;
            }
            $opening=($opening_proj+$opening_ei)-$total_coll_amt1;
            $total_bill_amt = $total_WST_amnt+$total_WST_amnt_ei;
            $out_sta=($opening+$total_bill_amt)-$total_coll_amt;

        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$p)
                                    ->setCellValue('B'.$row,$organisation)
                                    ->setCellValue('C'.$row,$project_name)
                                    ->setCellValue('D'.$row,$sub_project_name)
                                    ->setCellValue('E'.$row,number_format($opening,2))
                                    ->setCellValue('F'.$row,number_format($total_bill_amt,2))
                                    ->setCellValue('G'.$row,number_format($total_rcv_amt,2))
                                    ->setCellValue('H'.$row,number_format($total_ded_amt,2))
                                    ->setCellValue('I'.$row,number_format($total_coll_amt,2))
                                    ->setCellValue('J'.$row,number_format($out_sta,2));
            }
        }

    if($p==0){
        $objPHPExcel->getActiveSheet()->setCellValue('A6', 'No data to show');
    }else{

    

        $objPHPExcel->getActiveSheet()->setCellValue('A2',"Monthly Summary");

        if(isset($_GET['organisation']) && $_GET['organisation']!="")
        {
            $org_id=$_GET['organisation'];
            $sql_org = mysqli_query($con,"SELECT organisation FROM  prj_organisation WHERE id='$org_id'");
            $getval = mysqli_fetch_object($sql_org);

            $objPHPExcel->getActiveSheet()->setCellValue('A3',"Organisation Name: $getval->organisation");
        }

        if(isset($_GET['frmdate']) && $_GET['frmdate']!= "" && isset($_GET['todate']) && $_GET['todate']!= "")
        {
            $frmdate=$_GET['frmdate'];
            $todate=$_GET['todate'];
            $objPHPExcel->getActiveSheet()->setCellValue('C2',"From Date:$frmdate To Date:$todate");
        }
    }
    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
    header("Content-Disposition: attachment; filename=".$filename);
    header('Cache-control: max-age=0');
       
    $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
    $file->save('PHP://output');
    exit();
}

if(isset($_GET['type']) && $_GET['type']=="pdf")
{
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
     
     // Define the Header/Footer before writing anything so they appear on the first page
    $mpdf->SetHTMLHeader('<h5 style="text-align:center;">Collection Summary Report</h5>');
    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}');    
    ob_start();   
  ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Collection Summary Report</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <script src="../js/jquery.min.js"></script>
        <script src="../js/bootstrap.min.js"></script>
    </head>
    <body>
        <table class="table table-striped table-hover table-bordered tbl">
            <thead>
                <tr>
                    <th>SL.NO.</th>
                    <th>ORGANISATION</th>
                    <th>PROJECT</th>
                    <th>SUB PROJECT</th>
                    <th>BILLING AMOUNT</th>
                    <th>COLLECTED AMOUNT</th>
                    <th>OUTSTANDING</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $p=0;
                 while ($proj_fetch = mysqli_fetch_object($proj_sql)) 
                 {
                    $p++;

                    $project_id = $proj_fetch->project_id;
                    $sub_proj_id = $proj_fetch->sp_id;
                    $unique_id = $proj_fetch->unique_id;

                    $sql_proj_val = mysqli_query($con,"SELECT * FROM prj_valuation  WHERE project_id='".$project_id."' AND subprj_id='".$sub_proj_id."' ORDER BY id ASC");                                                           
                    $fetch_proj_val=mysqli_fetch_object($sql_proj_val);

                    $WS_amt_details = mysqli_query($con,"SELECT SUM(amount) AS WS_amnt FROM prj_amt_details  WHERE unique_id='".$unique_id."' ");
                    $fetch_WS_amt=mysqli_fetch_object($WS_amt_details);

                    $trial_amt_details = mysqli_query($con,"SELECT SUM(amount) AS trial_amnt FROM prj_amt_trial_details  WHERE unique_id='".$unique_id."' ");
                    $fetch_trial_amt=mysqli_fetch_object($trial_amt_details);

                    $total_WST_amnt = $fetch_WS_amt->WS_amnt + $fetch_trial_amt->trial_amnt;
                    $out_sta = $fetch_proj_val->db_vlu-$total_WST_amnt;
                    ?>
                    <tr>
                        <td><?=$p ?></td>
                        <td><?php echo $proj_fetch->organisation;?></td>
                        <td><?php echo $proj_fetch->pname;?></td>
                        <td><?php echo $proj_fetch->spname;?></td>
                        <td><?php echo "Rs.". number_format($fetch_proj_val->db_vlu,2); ?></td>
                        <td><?php echo number_format($total_WST_amnt,2);?></td>
                        <td><?php echo number_format($out_sta,2);?></td>
                    </tr>
                    <?php
                 }
                ?>
            </tbody>
        </table>
    </body>
    </html>
  <?php
    $content = ob_get_contents();
    ob_end_clean();

    //call watermark content aand image
    $mpdf->SetWatermarkText('');
    $mpdf->showWatermarkText = true;
    $mpdf->watermarkTextAlpha = 0.1;
    $mpdf->WriteHTML($content);


    //save the file put which location you need folder/filname
    $mpdf->Output("$filename".date("Y-m-d").".pdf", 'I');

    //out put in browser below output function
    //$mpdf->Output();
}
?>