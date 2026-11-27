<?php 
require_once('../auth.php'); 
require_once('../config.php'); 
require_once('PHPExcel/Classes/PHPExcel.php'); 

echo "hii";
$whr = "";
$whr1 = "";
$whr_ei = "";
$whr1_ei = "";
$whr_coll = "";
$whr1_coll = "";
if(isset($_GET['frmdate']) && isset($_GET['todate']) && isset($_GET['org_id']))
{
    $frmdate=$_GET['frmdate'];
    $todate=$_GET['todate'];
    $org_id=$_GET['org_id'];



    if ($_GET['frmdate']!='' && $_GET['todate']!= "") 
    {
        $whr .= "AND x.`dated` BETWEEN '".$frmdate."' AND '".$todate."' ";
        $whr_ei .= "AND x.`dated` BETWEEN '".$frmdate."' AND '".$todate."' ";
        $whr_coll .= "AND x.`created_date` BETWEEN '".$frmdate."' AND '".$todate."' ";
        $f_date=date('Y-m-d', strtotime('-1 day', strtotime($frmdate)));
        $l_date=date('Y-m-d', strtotime('-1 day', strtotime($todate)));
    }

    if ($_GET['org_id']!='') 
    {
        $whr1 .= "AND x.`orgn`='".$org_id."' ";
        $whr1_ei .= "AND x.`orgn`='".$org_id."' ";
        $whr1_coll .= "AND y.`org_id`='".$org_id."' ";
    }
}else{
    $frmdate="";
    $todate="";
    $org_id="";
    $f_date=date('Y-m-01');
    $l_date=date('Y-m-t');
    $whr .= "AND x.`dated` BETWEEN '".$f_date."' AND '".$l_date."' ";
    $whr_ei .= "AND x.`dated` BETWEEN '".$f_date."' AND '".$l_date."' ";
    $whr_coll .= "AND x.`created_date` BETWEEN '".$f_date."' AND '".$l_date."' ";
}
echo "hii";
if(isset($_GET['type']) && $_GET['type']=="excel")
{
    
    $objPHPExcel= new PHPExcel();
    $filename="CMC_summary_report".date("Y-m-d").".xlsx";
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
    $i=0;
    $row=5;
    $subprj_sql=mysqli_query($con,"SELECT * FROM prj_subproject");
                                                                
    while ($subprj_fetch = mysqli_fetch_object($subprj_sql)) 
    {

        $sql1 = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
        FROM coll_cmc_billprint AS x
        LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
        LEFT JOIN prj_project AS z ON x.project_id=z.id
        LEFT JOIN prj_organisation AS org ON x.orgn=org.id
        WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.bill_type='PI' AND x.dated <= '$f_date'");

        $sql_ei1= mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
        FROM coll_cmc_billprint_ei AS x
        LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
        LEFT JOIN prj_project AS z ON x.project_id=z.id
        LEFT JOIN prj_organisation AS org ON x.orgn=org.id
        WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.ei_type='2' AND x.dated <= '$f_date'");

        $opening_cmc=0;
        $opening_cmc_ei=0;
        $total_coll_amt1=0;
        $project_name="";
        $sub_project_name="";
        $organisation="";

        if(mysqli_num_rows($sql1)>0 || mysqli_num_rows($sql_ei1)>0) 
        {
            
        $sql = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
        FROM coll_cmc_billprint AS x
        LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
        LEFT JOIN prj_project AS z ON x.project_id=z.id
        LEFT JOIN prj_organisation AS org ON x.orgn=org.id
        WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.bill_type='PI' AND x.dated <= '$f_date'");

        $sql_ei= mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
        FROM coll_cmc_billprint_ei AS x
        LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
        LEFT JOIN prj_project AS z ON x.project_id=z.id
        LEFT JOIN prj_organisation AS org ON x.orgn=org.id
        WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.ei_type='2' AND x.dated <= '$f_date'");

            while ($fetch=mysqli_fetch_object($sql)) {
                $unique_id = $fetch->unique_id;
                $project_name=$fetch->pname;
                $sub_project_name=$fetch->spname;
                $organisation=$fetch->organisation;

                $cmc_amt_details = mysqli_query($con,"SELECT SUM(amount) AS cmc_amnt FROM coll_cmc_amt_details  WHERE unique_id='".$unique_id."' ");
                if(mysqli_num_rows($cmc_amt_details)>0){
                $fetch_cmc_amt=mysqli_fetch_object($cmc_amt_details);
                $cmc_amt=$fetch_cmc_amt->cmc_amnt;
                }else{
                $cmc_amt=0;   
                }

                $opening_cmc = $opening_cmc+$cmc_amt;
            }

            while ($fetch_ei=mysqli_fetch_object($sql_ei)) {
                $unique_id_ei = $fetch_ei->unique_id;
                $project_name=$fetch_ei->pname;
                $sub_project_name=$fetch_ei->spname;
                $organisation=$fetch_ei->organisation;

                $cmc_amt_details_ei = mysqli_query($con,"SELECT SUM(amount) AS cmc_amnt_ei FROM coll_cmc_amt_details_ei  WHERE unique_id='".$unique_id_ei."' ");
                if(mysqli_num_rows($cmc_amt_details_ei)>0){
                $fetch_cmc_amt_ei=mysqli_fetch_object($cmc_amt_details_ei);
                $cmc_amt_ei=$fetch_cmc_amt_ei->cmc_amnt_ei;
                }else{
                $cmc_amt_ei=0;   
                }

                $opening_cmc_ei = $opening_cmc_ei+$cmc_amt_ei;
            }

            $coll_sql1 = mysqli_query($con,"SELECT x.*, SUM(x.coll_amount) AS total_coll_amt1 FROM coll_collection AS x
            LEFT JOIN coll_cmc_billprint_ei AS y ON x.EI_invoice_no=y.EI_inv_no
            WHERE x.collection_approve NOT IN('3','6','9') AND x.collection_approve = '7' AND y.sp_id='$subprj_fetch->id' AND x.created_date <= '$f_date'");

            $coll_fetch1=mysqli_fetch_object($coll_sql1);
            $total_coll_amt1=$coll_fetch1->total_coll_amt1;
            //echo $project_name;


        }else{
        $sql = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
        FROM coll_cmc_billprint AS x
        LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
        LEFT JOIN prj_project AS z ON x.project_id=z.id
        LEFT JOIN prj_organisation AS org ON x.orgn=org.id
        WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.bill_type='PI'");

        $sql_ei= mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
        FROM coll_cmc_billprint_ei AS x
        LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
        LEFT JOIN prj_project AS z ON x.project_id=z.id
        LEFT JOIN prj_organisation AS org ON x.orgn=org.id
        WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.ei_type='2'"); 
        }

        if(mysqli_num_rows($sql)>0 || mysqli_num_rows($sql_ei)>0) 
        {
            echo "SELECT x.*, y.spname, z.pname, org.organisation 
            FROM coll_cmc_billprint AS x
            LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
            LEFT JOIN prj_project AS z ON x.project_id=z.id
            LEFT JOIN prj_organisation AS org ON x.orgn=org.id
            WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.bill_type='PI' $whr $whr1";echo "<br>";
        $cmc_sql = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
        FROM coll_cmc_billprint AS x
        LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
        LEFT JOIN prj_project AS z ON x.project_id=z.id
        LEFT JOIN prj_organisation AS org ON x.orgn=org.id
        WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.bill_type='PI' $whr $whr1");

        $cmc_sql_ei= mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
        FROM coll_cmc_billprint_ei AS x
        LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
        LEFT JOIN prj_project AS z ON x.project_id=z.id
        LEFT JOIN prj_organisation AS org ON x.orgn=org.id
        WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.ei_type='2' $whr_ei $whr1_ei");

        $coll_sql = mysqli_query($con,"SELECT x.*, SUM(x.coll_amount) AS total_coll_amt,SUM(x.cash_rcv) AS tot_received_amt,SUM(x.deduction) AS tot_deduct_amt FROM coll_collection AS x
        LEFT JOIN coll_cmc_billprint_ei AS y ON x.EI_invoice_no=y.EI_inv_no
        WHERE x.collection_approve NOT IN('3','6','9') AND x.collection_approve = '7' AND y.sp_id='$subprj_fetch->id' $whr_coll");

        $i++;$row++;
        $total_cmc_amnt=0;
        $total_cmc_amnt_ei=0;
        

        if(mysqli_num_rows($cmc_sql)>0){
            while ($cmc_fetch = mysqli_fetch_object($cmc_sql))
            {
            $unique_id = $cmc_fetch->unique_id;
            $project_name=$cmc_fetch->pname;
            $sub_project_name=$cmc_fetch->spname;
            $organisation=$cmc_fetch->organisation;

            $cmc_amt_details = mysqli_query($con,"SELECT SUM(amount) AS cmc_amnt FROM coll_cmc_amt_details  WHERE unique_id='".$unique_id."' ");
            if(mysqli_num_rows($cmc_amt_details)>0){
            $fetch_cmc_amt=mysqli_fetch_object($cmc_amt_details);
            $cmc_amt=$fetch_cmc_amt->cmc_amnt;
            }else{
            $cmc_amt=0;   
            }
            $total_cmc_amnt=$total_cmc_amnt+$cmc_amt;
            }
        }
        if(mysqli_num_rows($cmc_sql_ei)>0){
            while ($cmc_fetch_ei = mysqli_fetch_object($cmc_sql_ei))
            {
            $unique_id_ei = $cmc_fetch_ei->unique_id;
            $project_name=$cmc_fetch_ei->pname;
            $sub_project_name=$cmc_fetch_ei->spname;
            $organisation=$cmc_fetch_ei->organisation;

            $cmc_amt_details_ei = mysqli_query($con,"SELECT SUM(amount) AS cmc_amnt_ei FROM coll_cmc_amt_details_ei  WHERE unique_id='".$unique_id_ei."' ");
            if(mysqli_num_rows($cmc_amt_details_ei)>0){
            $fetch_cmc_amt_ei=mysqli_fetch_object($cmc_amt_details_ei);
            $cmc_amt_ei=$fetch_cmc_amt_ei->cmc_amnt_ei;
            }else{
            $cmc_amt_ei=0;   
            }

            $total_cmc_amnt_ei=$total_cmc_amnt_ei+$cmc_amt_ei;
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
        $opening=($opening_cmc+$opening_cmc_ei)-$total_coll_amt1;
        $total_bill_amt = $total_cmc_amnt+$total_cmc_amnt_ei;
        echo $out_sta=($opening+$total_bill_amt)-$total_coll_amt;echo "<br>";

        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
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

        if(isset($_GET['org_id']) && $_GET['org_id']!="")
        {
            $org_id=$_GET['org_id'];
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
    }exit;
    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
    header("Content-Disposition: attachment; filename=".$filename);
    header('Cache-control: max-age=0');
       
    $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
    $file->save('PHP://output');
    exit();
}
?>