<?php 
require_once('../auth.php'); 
require_once('../config.php');  
require_once('../project/PHPExcel/Classes/PHPExcel.php'); 
require_once("../tender/mpdf/mpdf.php");

if ( $_GET['dwn_type']=="inner_excel" || $_GET['dwn_type']=="inner_pdf" ) 
{
    $prj_id = $_GET['prj_id'];
    $subprj_id = $_GET['sub_prj_id'];
    $dwnld_type = $_GET['dwn_type']; //excel or pdf
    $type = $_GET['type']; //PI or EI or collec
    $tot_bill_raise = $_GET['tot_bill_raise']; 

    $sql_direct_ei = mysqli_query($con,"SELECT pbr_ei.* ,pbr_ei_dtl.unique_id as unique_id,pbr_ei_dtl.dated as dated FROM prj_billprint_ei AS pbr_ei
                                LEFT JOIN prj_billprint_ei_dtl AS pbr_ei_dtl ON pbr_ei.EI_inv_no=pbr_ei_dtl.EI_inv_no
                                WHERE pbr_ei.approve_status='7' AND pbr_ei.EI_inv_no!='' AND pbr_ei.project_id='".$prj_id."' AND pbr_ei.sp_id='".$subprj_id."' ");         

    if(isset($_GET['dwn_type']) && $_GET['dwn_type']=="inner_excel")
    {
        $objPHPExcel= new PHPExcel();
        $filename="regular_unexecutive_order_report".date("Y-m-d").".xlsx";
        $file = fopen($filename,"w");

        $objPHPExcel->getActiveSheet()->setCellValue('A4',"TOTAL BILL RAISE: ".number_format($tot_bill_raise,2));

        if($_GET['prj_id']!="")
        {
            $prj_id=$_GET['prj_id'];
            $sql_prj = mysqli_query($con,"SELECT p.pname FROM  prj_project p WHERE p.id='".$prj_id."' ");
            $getval = mysqli_fetch_object($sql_prj);

            $objPHPExcel->getActiveSheet()->setCellValue('A2',"Project Name: $getval->pname");
        }

        if($_GET['sub_prj_id']!="")
        {      
            $sql_sprj = mysqli_query($con,"SELECT s.spname FROM prj_subproject s WHERE s.id='".$subprj_id."' ");
            $getval1 = mysqli_fetch_object($sql_sprj);

            $objPHPExcel->getActiveSheet()->setCellValue('A3',"Sub Project Name: $getval1->spname");
        }

        if ( $_GET['type']=='PI' || $_GET['type']=='EI')
        {        
            $pi=0; $row=6;

            $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Sl. No.')
                                        ->setCellValue('B5', 'BILL TYPE')
                                        ->setCellValue('C5', 'BILL NO')
                                        ->setCellValue('D5', 'DATE')
                                        ->setCellValue('E5', 'VALUE');

            if ( $_GET['type']=='PI' )
            {
                $objPHPExcel->getActiveSheet()->setCellValue('A1',"UNEXECUTED ORDER PI DETAILS"); 

                $sql_pi = mysqli_query($con,"SELECT * FROM prj_billprint WHERE approve_status='7' AND inv_no!='' AND project_id='".$prj_id."' AND sp_id='".$subprj_id."' ");  

                while( $fetch_pi = mysqli_fetch_object($sql_pi) )
                {
                    $pi++; $row++;

                    $pi_unique_id = $fetch_pi->unique_id;

                    $WS_amt = mysqli_query($con,"SELECT SUM(amount) AS ws_amt FROM prj_amt_details WHERE unique_id='".$pi_unique_id."' ");
                    $fetch_WS_amt = mysqli_fetch_object($WS_amt);

                    $trl_amt = mysqli_query($con,"SELECT SUM(amount) AS trial_amt FROM prj_amt_trial_details WHERE unique_id='".$pi_unique_id."' ");
                    $fetch_trl_amt = mysqli_fetch_object($trl_amt);

                    $total_val_pi = $fetch_WS_amt->ws_amt + $fetch_trl_amt->trial_amt;

                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$pi)
                                            ->setCellValue('B'.$row,"PI")
                                            ->setCellValue('C'.$row,$fetch_pi->inv_no)
                                            ->setCellValue('D'.$row,$fetch_pi->dated)
                                            ->setCellValue('E'.$row,number_format($total_val_pi,2));
                }

                while ($fetch_direct_ei = mysqli_fetch_object($sql_direct_ei)) 
                {
                    $pi++;$row++;
                    $dei_unique_id = $fetch_direct_ei->unique_id;

                    $WS_amt_dei = mysqli_query($con,"SELECT SUM(amount) AS ws_amt_dei FROM prj_amt_details_ei WHERE unique_id='".$dei_unique_id."' ");
                    $fetch_WS_amt_dei = mysqli_fetch_object($WS_amt_dei);

                    $trl_amt_dei = mysqli_query($con,"SELECT SUM(amount) AS trial_amt_dei FROM prj_amt_trial_details_ei WHERE unique_id='".$dei_unique_id."' ");
                    $fetch_trl_amt_dei = mysqli_fetch_object($trl_amt_dei);

                    $dir_total_val = $fetch_WS_amt_dei->ws_amt_dei + $fetch_trl_amt_dei->trial_amt_dei;

                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$pi)
                                            ->setCellValue('B'.$row,"Direct EI")
                                            ->setCellValue('C'.$row,$fetch_direct_ei->EI_inv_no)
                                            ->setCellValue('D'.$row,$fetch_direct_ei->dated)
                                            ->setCellValue('E'.$row,number_format($dir_total_val,2));
                }
            }

            if ( $_GET['type']=='EI' )
            {
                $objPHPExcel->getActiveSheet()->setCellValue('A1',"UNEXECUTED ORDER EI DETAILS"); 

                $ei=0; 
                $sql_cei = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE approve_status='7' AND EI_inv_no!='' AND project_id='".$prj_id."' AND sp_id='".$subprj_id."' ");
                while( $fetch_cei = mysqli_fetch_object($sql_cei) )
                {
                    $ei++;
                    $ei_unique_id = $fetch_cei->unique_id;

                    $WS_amt = mysqli_query($con,"SELECT SUM(amount) AS ws_amt FROM prj_amt_details_ei WHERE unique_id='".$ei_unique_id."' ");
                    $fetch_WS_amt = mysqli_fetch_object($WS_amt);

                    $trl_amt = mysqli_query($con,"SELECT SUM(amount) AS trial_amt FROM prj_amt_trial_details_ei WHERE unique_id='".$ei_unique_id."' ");
                    $fetch_trl_amt = mysqli_fetch_object($trl_amt);

                    $total_val_cei = $fetch_WS_amt->ws_amt + $fetch_trl_amt->trial_amt;

                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$ei)
                                            ->setCellValue('B'.$row,"Converted EI")
                                            ->setCellValue('C'.$row,$fetch_cei->EI_inv_no)
                                            ->setCellValue('D'.$row,$fetch_cei->dated)
                                            ->setCellValue('E'.$row,number_format($total_val_cei,2));
                }

                while ($fetch_direct_ei = mysqli_fetch_object($sql_direct_ei)) 
                {
                    $ei++;
                    $dei_unique_id = $fetch_direct_ei->unique_id;

                    $WS_amt_dei = mysqli_query($con,"SELECT SUM(amount) AS ws_amt_dei FROM prj_amt_details_ei WHERE unique_id='".$dei_unique_id."' ");
                    $fetch_WS_amt_dei = mysqli_fetch_object($WS_amt_dei);

                    $trl_amt_dei = mysqli_query($con,"SELECT SUM(amount) AS trial_amt_dei FROM prj_amt_trial_details_ei WHERE unique_id='".$dei_unique_id."' ");
                    $fetch_trl_amt_dei = mysqli_fetch_object($trl_amt_dei);

                    $dir_total_val = $fetch_WS_amt_dei->ws_amt_dei + $fetch_trl_amt_dei->trial_amt_dei;

                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$pi)
                                            ->setCellValue('B'.$row,"Direct EI")
                                            ->setCellValue('C'.$row,$fetch_direct_ei->EI_inv_no)
                                            ->setCellValue('D'.$row,$fetch_direct_ei->dated)
                                            ->setCellValue('E'.$row,number_format($dir_total_val,2));
                }
            }

        }

        if ( $_GET['type']=='collec' )
        {
            $cl=0; $row=6;

            $objPHPExcel->getActiveSheet()->setCellValue('A1',"UNEXECUTED ORDER COLLECTION DETAILS");

            $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Sl. No.')
                                        ->setCellValue('B5', 'BILL NO')
                                        ->setCellValue('C5', 'DATE')
                                        ->setCellValue('D5', 'VALUE');

            $sql_all_ei = mysqli_query($con,"SELECT EI_inv_no FROM prj_billprint_ei WHERE approve_status='7' AND EI_inv_no!='' AND project_id='".$prj_id."' AND sp_id='".$subprj_id."' AND collection_approve IN ('0','1','3','5') ");
            while( $fetch_all_ei = mysqli_fetch_object($sql_all_ei) )
            {
                $sql_total_coll = mysqli_query($con,"SELECT id, EI_invoice_no, coll_amount, non_collt_total, collt_total,coll_date FROM coll_collection WHERE EI_invoice_no='".$fetch_all_ei->EI_inv_no."' AND collection_approve IN ('0','1','3','5')");
                while($fetch_total_coll = mysqli_fetch_object($sql_total_coll))
                {
                    $cl++;
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$cl)
                                            ->setCellValue('B'.$row,$fetch_total_coll->EI_invoice_no)
                                            ->setCellValue('C'.$row,$fetch_total_coll->coll_date)
                                            ->setCellValue('D'.$row,$fetch_total_coll->coll_amount);
                }
            }
                                
        }

        header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
        header("Content-Disposition: attachment; filename=".$filename);
        header('Cache-control: max-age=0');
           
        $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
        $file->save('PHP://output');
        exit();
    }

    if(isset($_GET['dwn_type']) && $_GET['dwn_type']=="inner_pdf")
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
        $mpdf->SetHTMLHeader('');
        // Set a simple Footer including the page number
        $mpdf->setFooter('{PAGENO}');    
        ob_start();   
      ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Unexecutive Collection Report</title>

            <!-- Bootstrap Core CSS -->
            <link href="../css/bootstrap.min.css" rel="stylesheet">
            <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
            <script src="../js/jquery.min.js"></script>
            <script src="../js/bootstrap.min.js"></script>
        </head>
        <body>
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header" style="text-align: center;">
                        <?php 
                        if ($type=='PI') 
                        {
                            echo "UNEXECUTED ORDER PI DETAILS";
                        }

                        if ($type=='EI') 
                        {
                            echo "UNEXECUTED ORDER EI DETAILS";
                        }

                        if ($type=='collec') 
                        {
                            echo "UNEXECUTED ORDER COLLECTION DETAILS";
                        }
                        ?>                        
                    </h4>
                    <?php 
                        if( isset($_GET['prj_id']) )
                        {                            
                            $sql_prj = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='".$prj_id."' ");
                            $fetch_prj = mysqli_fetch_object($sql_prj);
                        ?>
                            <h5 style="text-align:center">Project Name:<?= $fetch_prj->pname;?></h5>
                        <?php
                        }

                        if( isset($_GET['sub_prj_id']) )
                        {                      
                            $sql_subprj = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='".$subprj_id."' ");
                            $fetch_subprj = mysqli_fetch_object($sql_subprj);
                        ?>
                            <h5 style="text-align:center">Sub Project Name:<?= $fetch_subprj->spname;?></h5>
                        <?php
                        }
                    ?>
                </div>
            </div>

            <table class="table table-bordered"  id="tblid">
                <?php 
                if ($type=='PI' || $type=='EI') 
                {
                ?>
                    <thead> 
                        <tr>  
                            <th>SL NO.</th>
                            <th>BILL TYPE</th>
                            <th>BILL NO</th>
                            <th>DATE</th>
                            <th>VALUE</th>  
                        </tr> 
                    </thead> 
                    <tbody>
                    <?php
                        if ($type=='PI') 
                        {
                            $pi=0; 
                            $sql_pi = mysqli_query($con,"SELECT * FROM prj_billprint WHERE approve_status='7' AND inv_no!='' AND project_id='".$prj_id."' AND sp_id='".$subprj_id."' ");
                            while( $fetch_pi = mysqli_fetch_object($sql_pi) )
                            {
                                $pi++;
                                $pi_unique_id = $fetch_pi->unique_id;

                                $WS_amt = mysqli_query($con,"SELECT SUM(amount) AS ws_amt FROM prj_amt_details WHERE unique_id='".$pi_unique_id."' ");
                                $fetch_WS_amt = mysqli_fetch_object($WS_amt);

                                $trl_amt = mysqli_query($con,"SELECT SUM(amount) AS trial_amt FROM prj_amt_trial_details WHERE unique_id='".$pi_unique_id."' ");
                                $fetch_trl_amt = mysqli_fetch_object($trl_amt);

                                $total_val_pi = $fetch_WS_amt->ws_amt + $fetch_trl_amt->trial_amt;
                                ?>
                                <tr>
                                    <td><?= $pi;?></td>
                                    <td>PI</td>
                                    <td><?= $fetch_pi->inv_no;?></td>
                                    <td><?= $fetch_pi->dated;?></td>
                                    <td><?= number_format($total_val_pi,2);?></td>
                                </tr>
                                <?php
                            }

                            while ($fetch_direct_ei = mysqli_fetch_object($sql_direct_ei)) 
                            {
                                $pi++;
                                 $dei_unique_id = $fetch_direct_ei->unique_id;

                                $WS_amt_dei = mysqli_query($con,"SELECT SUM(amount) AS ws_amt_dei FROM prj_amt_details_ei WHERE unique_id='".$dei_unique_id."' ");
                                $fetch_WS_amt_dei = mysqli_fetch_object($WS_amt_dei);

                                $trl_amt_dei = mysqli_query($con,"SELECT SUM(amount) AS trial_amt_dei FROM prj_amt_trial_details_ei WHERE unique_id='".$dei_unique_id."' ");
                                $fetch_trl_amt_dei = mysqli_fetch_object($trl_amt_dei);

                                $dir_total_val = $fetch_WS_amt_dei->ws_amt_dei + $fetch_trl_amt_dei->trial_amt_dei;
                                ?>
                                <tr>
                                    <td><?= $pi;?></td>
                                    <td>Direct EI</td>
                                    <td><?= $fetch_direct_ei->EI_inv_no;?></td>
                                    <td><?= $fetch_direct_ei->dated;?></td>
                                    <td><?= number_format($dir_total_val,2);?></td>
                                </tr>
                                <?php
                            }
                        } 

                        if ($type=='EI') 
                        {
                            $ei=0; 
                            $sql_cei = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE approve_status='7' AND EI_inv_no!='' AND project_id='".$prj_id."' AND sp_id='".$subprj_id."' ");
                            while( $fetch_cei = mysqli_fetch_object($sql_cei) )
                            {
                                $ei++;
                                $ei_unique_id = $fetch_cei->unique_id;

                                $WS_amt = mysqli_query($con,"SELECT SUM(amount) AS ws_amt FROM prj_amt_details_ei WHERE unique_id='".$ei_unique_id."' ");
                                $fetch_WS_amt = mysqli_fetch_object($WS_amt);

                                $trl_amt = mysqli_query($con,"SELECT SUM(amount) AS trial_amt FROM prj_amt_trial_details_ei WHERE unique_id='".$ei_unique_id."' ");
                                $fetch_trl_amt = mysqli_fetch_object($trl_amt);

                                $total_val_cei = $fetch_WS_amt->ws_amt + $fetch_trl_amt->trial_amt;
                                ?>
                                <tr>
                                    <td><?= $ei;?></td>
                                    <td>Converted EI</td>
                                    <td><?= $fetch_cei->EI_inv_no;?></td>
                                    <td><?= $fetch_cei->dated;?></td>
                                    <td><?= number_format($total_val_cei,2);?></td>
                                </tr>
                                <?php
                            }

                            while ($fetch_direct_ei = mysqli_fetch_object($sql_direct_ei)) 
                            {
                                $ei++;
                                $dei_unique_id = $fetch_direct_ei->unique_id;

                                $WS_amt_dei = mysqli_query($con,"SELECT SUM(amount) AS ws_amt_dei FROM prj_amt_details_ei WHERE unique_id='".$dei_unique_id."' ");
                                $fetch_WS_amt_dei = mysqli_fetch_object($WS_amt_dei);

                                $trl_amt_dei = mysqli_query($con,"SELECT SUM(amount) AS trial_amt_dei FROM prj_amt_trial_details_ei WHERE unique_id='".$dei_unique_id."' ");
                                $fetch_trl_amt_dei = mysqli_fetch_object($trl_amt_dei);

                                $dir_total_val = $fetch_WS_amt_dei->ws_amt_dei + $fetch_trl_amt_dei->trial_amt_dei;
                                ?>
                                <tr>
                                    <td><?= $ei;?></td>
                                    <td>Direct EI</td>
                                    <td><?= $fetch_pi->EI_inv_no;?></td>
                                    <td><?= $fetch_pi->dated;?></td>
                                    <td><?= number_format($dir_total_val,2);?></td>
                                </tr>
                                <?php
                            }
                        }                            
                    ?> 
                    </tbody>
                <?php
                } 

                if ($type=='collec')
                {
                    $cl = 0;                            
                    ?>
                    <thead> 
                        <tr>  
                            <th>SL NO.</th>
                            <th>BILL NO</th>
                            <th>DATE</th>
                            <th>VALUE</th>  
                        </tr> 
                    </thead> 
                    <tbody>
                    <?php 
                    $sql_all_ei = mysqli_query($con,"SELECT EI_inv_no FROM prj_billprint_ei WHERE approve_status='7' AND EI_inv_no!='' AND project_id='".$prj_id."' AND sp_id='".$subprj_id."' AND collection_approve IN ('0','1','3','5') ");
                    while( $fetch_all_ei = mysqli_fetch_object($sql_all_ei) )
                    {
                        $sql_total_coll = mysqli_query($con,"SELECT id, EI_invoice_no, coll_amount, non_collt_total, collt_total,coll_date FROM coll_collection WHERE EI_invoice_no='".$fetch_all_ei->EI_inv_no."' AND collection_approve IN ('0','1','3','5')");
                        while($fetch_total_coll = mysqli_fetch_object($sql_total_coll))
                        {
                            $cl++;
                            ?>
                            <tr>
                                <td><?= $cl ?></td>
                                <td><?= $fetch_total_coll->EI_invoice_no;?></td>
                                <td><?= $fetch_total_coll->coll_date;?></td>
                                <td>
                                    <?php 
                                    $total_coll =   $fetch_total_coll->coll_amount; 
                                    echo $total_coll;
                                    ?>                                                
                                </td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                    </tbody>
                    <?php
                }
                ?>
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
}


if ( $_GET['dwn_type']=="main_excel" || $_GET['dwn_type']=="main_pdf" )
{
    $total_coll_pending = $_GET['total_coll_pending']; 
    $tot_bill_pending = $_GET['tot_bill_pending'];

    if(isset($_GET['dwn_type']) && $_GET['dwn_type']=="main_excel")
    {
        $objPHPExcel= new PHPExcel();
        $filename="unexecutive_order_report".date("Y-m-d").".xlsx";
        $file = fopen($filename,"w");

        $objPHPExcel->getActiveSheet()->setCellValue('A1',"UNEXECUTED ORDER DETAILS"); 
        $objPHPExcel->getActiveSheet()->setCellValue('A2',"TOTAL BILL PENDING: ".number_format($tot_bill_pending,2));
        $objPHPExcel->getActiveSheet()->setCellValue('A3',"TOTAL COLLECTION PENDING: ".number_format($total_coll_pending,2));

        $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Sl. No.')
                                        ->setCellValue('B5', 'PROJECT')
                                        ->setCellValue('C5', 'SUB PROJECT')
                                        ->setCellValue('D5', 'PROJECT VALUE')
                                        ->setCellValue('E5', 'PI VALUE')
                                        ->setCellValue('F5', 'PI PENDING')
                                        ->setCellValue('G5', 'EI VALUE')
                                        ->setCellValue('H5', 'EI PENDING')
                                        ->setCellValue('I5', 'COLLECTION')
                                        ->setCellValue('J5', 'COLLECTION PENDING');
        $prj=1; $row=5;

        $tot_proj_pending=0;
        $tot_proj_coll_pending=0;

        $sql_proj_val = mysqli_query($con,"SELECT prj_val.*, proj.pname, sub_proj.spname FROM prj_valuation AS prj_val 
            LEFT JOIN prj_project AS proj ON prj_val.project_id = proj.id 
            LEFT JOIN prj_subproject AS sub_proj ON prj_val.subprj_id = sub_proj.id 
            WHERE proj.id!='' AND sub_proj.id!=''
            ORDER BY prj_val.id ASC"); 
        while ( $fetch_proj_val = mysqli_fetch_object($sql_proj_val) ) 
        {
            $prj++; $row++;

            $project_id = $fetch_proj_val->project_id;
            $subproj_id = $fetch_proj_val->subprj_id;
            $proj_val = $fetch_proj_val->db_vlu;

            $PI_WS_rsd = mysqli_query($con,"SELECT SUM(amt_det.amount) AS WS_PI_amts
                    FROM prj_billprint AS pbr
                    LEFT JOIN prj_amt_details AS amt_det ON pbr.unique_id=amt_det.unique_id
                    WHERE pbr.approve_status='7' AND pbr.inv_no!='' AND pbr.project_id='".$project_id."' AND pbr.sp_id='".$subproj_id."' ");
            $fetch_PI_WS_rsd = mysqli_fetch_object($PI_WS_rsd);

            $PI_trl_rsd = mysqli_query($con,"SELECT SUM(trl_amt_det.amount) AS trl_PI_amts
                    FROM prj_billprint AS pbr
                    LEFT JOIN prj_amt_trial_details AS trl_amt_det ON pbr.unique_id=trl_amt_det.unique_id
                    WHERE pbr.approve_status='7' AND pbr.inv_no!='' AND pbr.project_id='".$project_id."' AND pbr.sp_id='".$subproj_id."' ");
            $fetch_PI_trl_rsd = mysqli_fetch_object($PI_trl_rsd);

            $direct_EI_sql = mysqli_query($con,"SELECT tot_EI_amnt 
                    FROM prj_billprint_ei AS pbr_ei
                    LEFT JOIN prj_billprint_ei_dtl AS pbr_ei_dtl ON pbr_ei.EI_inv_no=pbr_ei_dtl.EI_inv_no
                    WHERE pbr_ei.approve_status='7' AND pbr_ei_dtl.PI_inv_no='' AND pbr_ei.project_id='".$project_id."' AND pbr_ei.sp_id='".$subproj_id."' ");
            $fetch_direct_EI = mysqli_fetch_object($direct_EI_sql);

            $direct_EI = ($direct_EI_sql->num_rows>0) ? $fetch_direct_EI->tot_EI_amnt : 0 ;

            $convrt_EI_rsd = mysqli_query($con,"SELECT tot_EI_amnt 
                    FROM prj_billprint_ei AS pbr_ei
                    LEFT JOIN prj_billprint_ei_dtl AS pbr_ei_dtl ON pbr_ei.EI_inv_no=pbr_ei_dtl.EI_inv_no
                    WHERE pbr_ei.approve_status='7' AND pbr_ei_dtl.PI_inv_no!='' AND pbr_ei.project_id='".$project_id."' AND pbr_ei.sp_id='".$subproj_id."' ");
            $fetch_convrt_EI = mysqli_fetch_object($convrt_EI_rsd);
            $cnvrt_EI = ($convrt_EI_rsd->num_rows>0) ? $fetch_convrt_EI->tot_EI_amnt : 0 ;

            $total_EI_val = $cnvrt_EI + $direct_EI;

            if ($total_EI_val==0) 
            {
                $tot_PI_rsd = $fetch_PI_WS_rsd->WS_PI_amts + $fetch_PI_trl_rsd->trl_PI_amts + $direct_EI;                                                         
            }
            else
            {
                $tot_PI_rsd = $total_EI_val;
            }

            $PI_pendng = $proj_val - $tot_PI_rsd;
            $EI_pendng = $tot_PI_rsd - $total_EI_val;

            $tot_collection_sql = mysqli_query($con,"SELECT SUM(coll.coll_amount) AS collec_amt 
                FROM coll_collection AS coll
                LEFT JOIN prj_billprint_ei AS pbr_ei ON coll.EI_invoice_no=pbr_ei.EI_inv_no
                WHERE coll.collection_approve IN ('0','1','3','5') AND pbr_ei.project_id='".$project_id."' AND pbr_ei.sp_id='".$subproj_id."' ");
            $fetch_total_coll = mysqli_fetch_object($tot_collection_sql); 

            $total_collection = ($fetch_total_coll->collec_amt=='') ? $fetch_total_coll->collec_amt : 0 ;
            $coll_pending = $total_EI_val-$total_collection;

            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$prj)
                                            ->setCellValue('B'.$row,$fetch_proj_val->pname)
                                            ->setCellValue('C'.$row,$fetch_proj_val->spname)
                                            ->setCellValue('D'.$row,$proj_val)
                                            ->setCellValue('E'.$row,number_format($tot_PI_rsd,2))
                                            ->setCellValue('F'.$row,number_format($PI_pendng,2))
                                            ->setCellValue('G'.$row,number_format($total_EI_val,2))
                                            ->setCellValue('H'.$row,number_format($EI_pendng,2))
                                            ->setCellValue('I'.$row,number_format($total_collection,2))
                                            ->setCellValue('J'.$row,number_format($coll_pending,2));
        }

        header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
        header("Content-Disposition: attachment; filename=".$filename);
        header('Cache-control: max-age=0');
           
        $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
        $file->save('PHP://output');
        exit();
    }

    if(isset($_GET['dwn_type']) && $_GET['dwn_type']=="main_pdf")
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
        $mpdf->SetHTMLHeader('<h5>Unexecutive Order Report</h5>');
        // Set a simple Footer including the page number
        $mpdf->setFooter('{PAGENO}');    
        ob_start();   
      ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Unexecutive Order Report</title>

            <!-- Bootstrap Core CSS -->
            <link href="../css/bootstrap.min.css" rel="stylesheet">
            <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
            <script src="../js/jquery.min.js"></script>
            <script src="../js/bootstrap.min.js"></script>
        </head>
        <body>
            <table class="table table-bordered"  id="tblid">
                <thead> 
                    <tr>  
                        <th>Sl.no</th>
                        <th>PROJECT</th>
                        <th>SUB PROJECT</th>
                        <th>PROJECT VALUE</th>
                        <th>PI VALUE</th>
                        <th>PI PENDING</th>
                        <th>EI VALUE</th>
                        <th>EI PENDING</th>
                        <th>COLLECTION</th>
                        <th>COLLECTION PENDING</th>
                    </tr> 
                </thead> 
                <tbody>
                <?php
                $prj=1; 

                $tot_proj_pending=0;
                $tot_proj_coll_pending=0;

                $sql_proj_val = mysqli_query($con,"SELECT prj_val.*, proj.pname, sub_proj.spname FROM prj_valuation AS prj_val 
                    LEFT JOIN prj_project AS proj ON prj_val.project_id = proj.id 
                    LEFT JOIN prj_subproject AS sub_proj ON prj_val.subprj_id = sub_proj.id 
                    WHERE proj.id!='' AND sub_proj.id!=''
                    ORDER BY prj_val.id ASC"); 
                while ( $fetch_proj_val = mysqli_fetch_object($sql_proj_val) ) 
                {
                    $project_id = $fetch_proj_val->project_id;
                    $subproj_id = $fetch_proj_val->subprj_id;
                    $proj_val = $fetch_proj_val->db_vlu;

                    $PI_WS_rsd = mysqli_query($con,"SELECT SUM(amt_det.amount) AS WS_PI_amts
                            FROM prj_billprint AS pbr
                            LEFT JOIN prj_amt_details AS amt_det ON pbr.unique_id=amt_det.unique_id
                            WHERE pbr.approve_status='7' AND pbr.inv_no!='' AND pbr.project_id='".$project_id."' AND pbr.sp_id='".$subproj_id."' ");
                    $fetch_PI_WS_rsd = mysqli_fetch_object($PI_WS_rsd);

                    $PI_trl_rsd = mysqli_query($con,"SELECT SUM(trl_amt_det.amount) AS trl_PI_amts
                            FROM prj_billprint AS pbr
                            LEFT JOIN prj_amt_trial_details AS trl_amt_det ON pbr.unique_id=trl_amt_det.unique_id
                            WHERE pbr.approve_status='7' AND pbr.inv_no!='' AND pbr.project_id='".$project_id."' AND pbr.sp_id='".$subproj_id."' ");
                    $fetch_PI_trl_rsd = mysqli_fetch_object($PI_trl_rsd);

                    $direct_EI_sql = mysqli_query($con,"SELECT tot_EI_amnt 
                            FROM prj_billprint_ei AS pbr_ei
                            LEFT JOIN prj_billprint_ei_dtl AS pbr_ei_dtl ON pbr_ei.EI_inv_no=pbr_ei_dtl.EI_inv_no
                            WHERE pbr_ei.approve_status='7' AND pbr_ei_dtl.PI_inv_no='' AND pbr_ei.project_id='".$project_id."' AND pbr_ei.sp_id='".$subproj_id."' ");
                    $fetch_direct_EI = mysqli_fetch_object($direct_EI_sql);

                    $direct_EI = ($direct_EI_sql->num_rows>0) ? $fetch_direct_EI->tot_EI_amnt : 0 ;

                    $convrt_EI_rsd = mysqli_query($con,"SELECT tot_EI_amnt 
                            FROM prj_billprint_ei AS pbr_ei
                            LEFT JOIN prj_billprint_ei_dtl AS pbr_ei_dtl ON pbr_ei.EI_inv_no=pbr_ei_dtl.EI_inv_no
                            WHERE pbr_ei.approve_status='7' AND pbr_ei_dtl.PI_inv_no!='' AND pbr_ei.project_id='".$project_id."' AND pbr_ei.sp_id='".$subproj_id."' ");
                    $fetch_convrt_EI = mysqli_fetch_object($convrt_EI_rsd);
                    $cnvrt_EI = ($convrt_EI_rsd->num_rows>0) ? $fetch_convrt_EI->tot_EI_amnt : 0 ;

                    $total_EI_val = $cnvrt_EI + $direct_EI;

                    if ($total_EI_val==0) 
                    {
                        $tot_PI_rsd = $fetch_PI_WS_rsd->WS_PI_amts + $fetch_PI_trl_rsd->trl_PI_amts + $direct_EI;                                                         
                    }
                    else
                    {
                        $tot_PI_rsd = $total_EI_val;
                    }

                    $PI_pendng = $proj_val - $tot_PI_rsd;
                    $EI_pendng = $tot_PI_rsd - $total_EI_val;

                    $tot_collection_sql = mysqli_query($con,"SELECT SUM(coll.coll_amount) AS collec_amt 
                        FROM coll_collection AS coll
                        LEFT JOIN prj_billprint_ei AS pbr_ei ON coll.EI_invoice_no=pbr_ei.EI_inv_no
                        WHERE coll.collection_approve IN ('0','1','3','5') AND pbr_ei.project_id='".$project_id."' AND pbr_ei.sp_id='".$subproj_id."' ");
                    $fetch_total_coll = mysqli_fetch_object($tot_collection_sql); 

                    $total_collection = ($fetch_total_coll->collec_amt=='') ? $fetch_total_coll->collec_amt : 0 ;
                    $coll_pending = $total_EI_val-$total_collection;
                    ?>
                    <tr>
                        <td><?= $prj++ ?></td>
                        <td><?= $fetch_proj_val->pname;?></td>
                        <td><?= $fetch_proj_val->spname;?></td>
                        <td><?= $proj_val; ?></td>
                        <td><?= number_format($tot_PI_rsd,2); ?></td>
                        <td><?= number_format($PI_pendng,2); ?></td>
                        <td><?= number_format($total_EI_val,2); ?></td>
                        <td><?= number_format($EI_pendng,2); ?></td>
                        <td><?= number_format($total_collection,2); ?></td>
                        <td><?= number_format($coll_pending,2); ?></td>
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
}
?>
