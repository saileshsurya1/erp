<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
if((isset($_GET['tab_type']))){

if($_GET['tab_type']=="all"){

$filename="all_cmc_followup_list".date("Y-m-d").".xlsx";

}elseif($_GET['tab_type']=="today_followup"){

$filename="today_cmc_followup_list".date("Y-m-d").".xlsx";

}elseif($_GET['tab_type']=="overdue"){

$filename="overdue_cmc_followup_list".date("Y-m-d").".xlsx";

}elseif($_GET['tab_type']=="completed"){

$filename="completed_cmc_followup_list".date("Y-m-d").".xlsx";

}

$file = fopen($filename,"w");
$sqlquery="";




      if ( $_GET['tab_type']=='all') 

      {
      $search_id = $_GET['search_id'];

        $ftqry = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE approve_status='7' ORDER BY id DESC");

        $total_results = mysqli_num_rows($ftqry);

        if($total_results == 0) // Set For Record Not Found 
        {
        $Error_message="No View Details(s) Found";
        }

        $count=mysqli_num_rows($ftqry);
        if($count>0){
            $row=5;
            $i = 1;
            while ($fetch= mysqli_fetch_object($ftqry)) {

                if($fetch->bill_type!='PI'){
                $sql_ei = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE unique_id='$fetch->unique_id'");
                $all_ftch_ei=mysqli_fetch_object($sql_ei);
                $inv_no=$all_ftch_ei->EI_inv_no;
                }else{
                $inv_no=$fetch->inv_no;
                }

                if($fetch->followup_date!=NULL){
                $followup_date=$fetch->followup_date;
                }else{
                $followup_date="-NA-";
                }
                //echo $inv_no;echo "hii";
                if($inv_no!=""){

                    if($fetch->bill_type=='PI'){
                    $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");

                    $fetch_total = mysqli_fetch_object($sql_total);
                    //echo $fetch_total->sum_amt;
                    $flwup_sts=0;
                    }else{

                    $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details_ei x,coll_cmc_billprint_ei y WHERE x.unique_id='$fetch->unique_id'");

                    $fetch_total = mysqli_fetch_object($sql_total);
                    //echo $fetch_total->sum_amt;

                    $sq="SELECT SUM(cash_rcv) AS tot_cashrcv_EI, SUM(deduction) AS tot_deduction_EI FROM coll_collection WHERE EI_invoice_no='$inv_no' AND collection_approve != '2' AND collection_approve!='4' AND collection_approve='6'";
                        $EI_collect =  mysqli_query($con,$sq);
                        if(mysqli_num_rows($EI_collect)>0){
                        $res_collect_EI = mysqli_fetch_object($EI_collect);

                        $tot_deduct_collec = $res_collect_EI->tot_deduction_EI;
                        $tot_cashrcv_collec = $res_collect_EI->tot_cashrcv_EI;

                        $tot_collection = $tot_deduct_collec + $tot_cashrcv_collec;
                        }else{
                        $tot_collection = 0;    
                        }

                        if($fetch_total->sum_amt==$tot_collection){
                        $flwup_sts=1;
                        }else{
                        $flwup_sts=0;
                        }
                    }

                    $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
                    $fetch_project = mysqli_fetch_object($sql_pr);

                    $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
                    $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);

                    $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
                    $fetch_coll = mysqli_fetch_object($sql_coll);

                    $today=date('Y-m-d');

                    //echo "hii";      
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                ->setCellValue('B'.$row,$fetch->dated)
                                ->setCellValue('C'.$row,$inv_no)
                                ->setCellValue('D'.$row,$fetch->ins_date)
                                ->setCellValue('E'.$row,$fetch->bill_type)
                                ->setCellValue('F'.$row,$followup_date)
                                ->setCellValue('G'.$row,$fetch_total->sum_amt)
                                ->setCellValue('H'.$row,$fetch_project->pname)
                                ->setCellValue('I'.$row,$fetch_sub_project->spname)
                                ->setCellValue('j'.$row,$fetch_coll->fullname);
                    $i++;
                    $row++;
                }
            }
            if($i==1){
            $Error_message="No Data Found";
            $objPHPExcel->getActiveSheet()->setCellValue('A5', $Error_message);
            }
        }else{
            $Error_message="No Data Found";
            $objPHPExcel->getActiveSheet()->setCellValue('A5', $Error_message);
        }

    }

    if ( $_GET['tab_type']=='today_followup') 

    {
      $search_id = $_GET['search_id'];

        $ftqry = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE approve_status='7' ORDER BY id DESC");

        $total_results = mysqli_num_rows($ftqry);

        if($total_results == 0) // Set For Record Not Found 
        {
        $Error_message="No View Details(s) Found";
        }

        $count=mysqli_num_rows($ftqry);
        if($count>0){
            $row=5;
            $i = 1;
            while ($fetch= mysqli_fetch_object($ftqry)) {

                if($fetch->bill_type!='PI'){
                $sql_ei = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE unique_id='$fetch->unique_id'");
                $all_ftch_ei=mysqli_fetch_object($sql_ei);
                    $inv_no=$all_ftch_ei->EI_inv_no;
                }else{
                    $inv_no=$fetch->inv_no;
                }

                if($fetch->followup_date!=NULL){
                    $followup_date=$fetch->followup_date;
                }else{
                    $followup_date="-NA-";
                }
                $today_date = date('Y-m-d');
                if($inv_no!="" && ($fetch->followup_date==NULL || $followup_date==$today_date) && $fetch->coll_status!=1){

                if($fetch->bill_type=='PI'){
                $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
                
                }else{

                $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details_ei x,coll_cmc_billprint_ei y WHERE x.unique_id='$fetch->unique_id'");
                }

                $fetch_total = mysqli_fetch_object($sql_total);

                $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
                $fetch_project = mysqli_fetch_object($sql_pr);

                $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
                $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);

                $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
                $fetch_coll = mysqli_fetch_object($sql_coll);

                    //echo "hii";      
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                ->setCellValue('B'.$row,$fetch->dated)
                                ->setCellValue('C'.$row,$inv_no)
                                ->setCellValue('D'.$row,$fetch->ins_date)
                                ->setCellValue('E'.$row,$fetch->bill_type)
                                ->setCellValue('F'.$row,$followup_date)
                                ->setCellValue('G'.$row,$fetch_total->sum_amt)
                                ->setCellValue('H'.$row,$fetch_project->pname)
                                ->setCellValue('I'.$row,$fetch_sub_project->spname)
                                ->setCellValue('j'.$row,$fetch_coll->fullname);
                    $i++;
                    $row++;
                }
            }
            if($i==1){
            $Error_message="No Data Found";
            $objPHPExcel->getActiveSheet()->setCellValue('A5', $Error_message);
            }
        }else{
        $Error_message="No Data Found";
        $objPHPExcel->getActiveSheet()->setCellValue('A5', $Error_message);
        }

    }

    if ( $_GET['tab_type']=='overdue') 

    {
      $search_id = $_GET['search_id'];

        $ftqry = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE approve_status='7' ORDER BY id DESC");

        $total_results = mysqli_num_rows($ftqry);

        if($total_results == 0) // Set For Record Not Found 
        {
        $Error_message="No View Details(s) Found";
        }

                        
                        
        $count=mysqli_num_rows($ftqry);
        if($count>0){
            $row=5;
            $i = 1;
            while ($fetch= mysqli_fetch_object($ftqry)) {

                if($fetch->bill_type!='PI'){
                $sql_ei = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE unique_id='$fetch->unique_id'");
                $all_ftch_ei=mysqli_fetch_object($sql_ei);
                    $inv_no=$all_ftch_ei->EI_inv_no;
                }else{
                    $inv_no=$fetch->inv_no;
                }

                if($fetch->followup_date!=NULL){
                    $followup_date=$fetch->followup_date;
                }else{
                    $followup_date="-NA-";
                }
                $today_date = date('Y-m-d');
                if($inv_no!="" && $fetch->followup_date!=NULL && $followup_date<$today_date && $fetch->coll_status!=1){

                if($fetch->bill_type=='PI'){
                $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
                
                }else{

                $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details_ei x,coll_cmc_billprint_ei y WHERE x.unique_id='$fetch->unique_id'");
                }
                
                $fetch_total = mysqli_fetch_object($sql_total);

                $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
                $fetch_project = mysqli_fetch_object($sql_pr);

                $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
                $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);

                $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
                $fetch_coll = mysqli_fetch_object($sql_coll);

                    //echo "hii";      
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                ->setCellValue('B'.$row,$fetch->dated)
                                ->setCellValue('C'.$row,$inv_no)
                                ->setCellValue('D'.$row,$fetch->ins_date)
                                ->setCellValue('E'.$row,$fetch->bill_type)
                                ->setCellValue('F'.$row,$followup_date)
                                ->setCellValue('G'.$row,$fetch_total->sum_amt)
                                ->setCellValue('H'.$row,$fetch_project->pname)
                                ->setCellValue('I'.$row,$fetch_sub_project->spname)
                                ->setCellValue('j'.$row,$fetch_coll->fullname);
                    $i++;
                    $row++;
                }
            }
            if($i==1){
                $Error_message="No Data Found";
                $objPHPExcel->getActiveSheet()->setCellValue('A5', $Error_message);
            }
        }else{
        $Error_message="No Data Found";
        $objPHPExcel->getActiveSheet()->setCellValue('A5', $Error_message);
        }

    } 

    if ( $_GET['tab_type']=='completed') 

    {
      $search_id = $_GET['search_id'];

        $ftqry = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE approve_status='7' ORDER BY id DESC");

        $total_results = mysqli_num_rows($ftqry);

        if($total_results == 0) // Set For Record Not Found 
        {
        $Error_message="No View Details(s) Found";
        }

                        
                        
        $count=mysqli_num_rows($ftqry);
        if($count>0){
            $row=5;
            $i = 1;
            while ($fetch= mysqli_fetch_object($ftqry)) {

                if($fetch->bill_type!='PI'){
                $sql_ei = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE unique_id='$fetch->unique_id'");
                $all_ftch_ei=mysqli_fetch_object($sql_ei);
                    $inv_no=$all_ftch_ei->EI_inv_no;
                }else{
                    $inv_no=$fetch->inv_no;
                }

                if($fetch->followup_date!=NULL){
                    $followup_date=$fetch->followup_date;
                }else{
                    $followup_date="-NA-";
                }
                $today_date = date('Y-m-d');
                if($inv_no!="" && $fetch->coll_status==1){
                    if($fetch->bill_type=='PI'){
                        $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");

                        $fetch_total = mysqli_fetch_object($sql_total);
                        //echo $fetch_total->sum_amt;
                        $flwup_sts=0;
                    }else{

                        $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details_ei x,coll_cmc_billprint_ei y WHERE x.unique_id='$fetch->unique_id'");

                        $fetch_total = mysqli_fetch_object($sql_total);
                        //echo $fetch_total->sum_amt;

                        $sq="SELECT SUM(cash_rcv) AS tot_cashrcv_EI, SUM(deduction) AS tot_deduction_EI FROM coll_collection WHERE EI_invoice_no='$inv_no' AND collection_approve != '2' AND collection_approve!='4' AND collection_approve='6'";
                        $EI_collect =  mysqli_query($con,$sq);
                        if(mysqli_num_rows($EI_collect)>0){
                        $res_collect_EI = mysqli_fetch_object($EI_collect);

                        $tot_deduct_collec = $res_collect_EI->tot_deduction_EI;
                        $tot_cashrcv_collec = $res_collect_EI->tot_cashrcv_EI;

                        $tot_collection = $tot_deduct_collec + $tot_cashrcv_collec;
                        }else{
                        $tot_collection = 0;    
                        }
                        if($fetch_total->sum_amt==$tot_collection){
                        $flwup_sts=1;
                        }else{
                        $flwup_sts=0;
                        }
                    }

                    $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
                    $fetch_project = mysqli_fetch_object($sql_pr);

                    $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
                    $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);

                    $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
                    $fetch_coll = mysqli_fetch_object($sql_coll);

                    //echo "hii";      
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                ->setCellValue('B'.$row,$fetch->dated)
                                ->setCellValue('C'.$row,$inv_no)
                                ->setCellValue('D'.$row,$fetch->ins_date)
                                ->setCellValue('E'.$row,$fetch->bill_type)
                                ->setCellValue('F'.$row,$followup_date)
                                ->setCellValue('G'.$row,$fetch_total->sum_amt)
                                ->setCellValue('H'.$row,$fetch_project->pname)
                                ->setCellValue('I'.$row,$fetch_sub_project->spname)
                                ->setCellValue('j'.$row,$fetch_coll->fullname);
                    $i++;
                    $row++;
                }
            }
            if($i==1){
                $Error_message="No Data Found";
                $objPHPExcel->getActiveSheet()->setCellValue('A5', $Error_message);
            }
        }else{
        $Error_message="No Data Found";
        $objPHPExcel->getActiveSheet()->setCellValue('A5', $Error_message);
        }

    }
      
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(30);

    $objPHPExcel->getActiveSheet()->setCellValue('A4', 'SL.NO.')
                                  ->setCellValue('B4', 'DATE')
                                  ->setCellValue('C4', 'BILL NO')
                                  ->setCellValue('D4', 'INSTRUMENT DATE')
                                  ->setCellValue('E4', 'BILL TYPE')
                                  ->setCellValue('F4', 'FOLLOWUP DATE')
                                  ->setCellValue('G4', 'VALUE')
                                  ->setCellValue('H4', 'PROJ')
                                  ->setCellValue('I4', 'SUB PROJ')
                                  ->setCellValue('j4', 'COLL EXE');

  

// $date1 = date("Y-m-d", strtotime($from_dt));
// $to_date = date('Y-m-d');
// $date2 = date("Y-m-d", strtotime($to_date));
  

    if(isset($_GET['tab_type']) && $_GET['tab_type']=="all")
    {
    

    $objPHPExcel->getActiveSheet()->setCellValue('A2', " List Of ALL CMC Followup");

    }
    elseif(isset($_GET['tab_type']) && $_GET['tab_type']=="today_followup"){
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "List Of Today CMC Followup");
    }
    elseif(isset($_GET['tab_type']) && $_GET['tab_type']=="overdue"){
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "List Of Overdue CMC Followup");
    }
    elseif(isset($_GET['tab_type']) && $_GET['tab_type']=="completed"){
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "List Of Completed CMC Followup");
    }                       
  

}//exit;






  header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
  header("Content-Disposition: attachment; filename=".$filename);
  header('Cache-control: max-age=0');
   
  
  $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
  $file->save('PHP://output');
exit();
?>

