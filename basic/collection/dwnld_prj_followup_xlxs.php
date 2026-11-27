<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
if((isset($_GET['tab_type']))){

if($_GET['tab_type']=="all"){

$filename="all_prj_followup_list".date("Y-m-d").".xlsx";

}elseif($_GET['tab_type']=="today_followup"){

$filename="today_prj_followup_list".date("Y-m-d").".xlsx";

}elseif($_GET['tab_type']=="overdue"){

$filename="overdue_prj_followup_list".date("Y-m-d").".xlsx";

}elseif($_GET['tab_type']=="completed"){

$filename="completed_prj_followup_list".date("Y-m-d").".xlsx";

}

$file = fopen($filename,"w");
$sqlquery="";




      if ( $_GET['tab_type']=='all' || $_GET['tab_type']=='today_followup' || $_GET['tab_type']=='overdue' ) 

      {
      $search_id = $_GET['search_id'];

        if($search_id!=''){

            $ftqry = mysqli_query($con,"SELECT  bpr_ei.id, bpr_ei.project_id, bpr_ei.sp_id, bpr_ei.EI_inv_no AS inv, bpr_ei.followup_status, bpr_ei_dtl.dated, bpr_ei_dtl.unique_id, bpr_ei_dtl.ins_date, bpr_ei_dtl.collection_exe, bpr_ei_dtl.bill_type, 'EI' AS const_EP

                FROM prj_billprint_ei AS bpr_ei

                LEFT JOIN prj_billprint_ei_dtl AS bpr_ei_dtl ON bpr_ei.EI_inv_no=bpr_ei_dtl.EI_inv_no

                WHERE bpr_ei.approve_status='7' AND bpr_ei.EI_inv_no!='' AND bpr_ei_dtl.PI_inv_no='' AND bpr_ei.project_id=".$search_id."

                UNION

                SELECT bpr.id, bpr.project_id, bpr.sp_id, bpr.inv_no AS inv, bpr.followup_status, bpr.dated, bpr.unique_id, bpr.ins_date, bpr.collection_exe, bpr.bill_type, 'PI' AS const_EP 

                FROM prj_billprint AS bpr

                WHERE bpr.approve_status='7' AND bpr.inv_no!='' AND bpr.project_id=".$search_id." ");

        }else{

            $ftqry = mysqli_query($con,"SELECT  bpr_ei.id, bpr_ei.project_id, bpr_ei.sp_id, bpr_ei.EI_inv_no AS inv, bpr_ei.followup_status, bpr_ei_dtl.dated, bpr_ei_dtl.unique_id, bpr_ei_dtl.ins_date, bpr_ei_dtl.collection_exe, bpr_ei_dtl.bill_type, 'EI' AS const_EP

                FROM prj_billprint_ei AS bpr_ei

                LEFT JOIN prj_billprint_ei_dtl AS bpr_ei_dtl ON bpr_ei.EI_inv_no=bpr_ei_dtl.EI_inv_no

                WHERE bpr_ei.approve_status='7' AND bpr_ei.EI_inv_no!='' AND bpr_ei_dtl.PI_inv_no=''

                UNION

                SELECT bpr.id, bpr.project_id, bpr.sp_id, bpr.inv_no AS inv, bpr.followup_status, bpr.dated, bpr.unique_id, bpr.ins_date, bpr.collection_exe, bpr.bill_type, 'PI' AS const_EP 

                FROM prj_billprint AS bpr

                WHERE bpr.approve_status='7' AND bpr.inv_no!='' ");

        }

        

      }

      if ( $_GET['tab_type']=='completed' ) 

      {
        $search_id = $_GET['search_id'];

          if($search_id!=''){

              $ftqry = mysqli_query($con,"SELECT  bpr_ei.id, bpr_ei.project_id, bpr_ei.sp_id, bpr_ei.EI_inv_no AS inv, bpr_ei.followup_status, bpr_ei_dtl.dated, bpr_ei_dtl.unique_id, bpr_ei_dtl.ins_date, bpr_ei_dtl.collection_exe, bpr_ei_dtl.bill_type, 'EI' AS const_EP

                  FROM prj_billprint_ei AS bpr_ei

                  LEFT JOIN prj_billprint_ei_dtl AS bpr_ei_dtl ON bpr_ei.EI_inv_no=bpr_ei_dtl.EI_inv_no

                  WHERE bpr_ei.approve_status='7' AND bpr_ei.EI_inv_no!=''AND bpr_ei_dtl.PI_inv_no='' AND bpr_ei.followup_status='1' AND bpr_ei.project_id=".$search_id."

                  UNION

                  SELECT bpr.id, bpr.project_id, bpr.sp_id, bpr.inv_no AS inv, bpr.followup_status, bpr.dated, bpr.unique_id, bpr.ins_date, bpr.collection_exe, bpr.bill_type, 'PI' AS const_EP 

                  FROM prj_billprint AS bpr

                  WHERE bpr.approve_status='7' AND bpr.inv_no!='' AND bpr.followup_status='1' AND bpr.project_id=".$search_id." ");

          }else{

              $ftqry = mysqli_query($con,"SELECT  bpr_ei.id, bpr_ei.project_id, bpr_ei.sp_id, bpr_ei.EI_inv_no AS inv, bpr_ei.followup_status, bpr_ei_dtl.dated, bpr_ei_dtl.unique_id, bpr_ei_dtl.ins_date, bpr_ei_dtl.collection_exe, bpr_ei_dtl.bill_type, 'EI' AS const_EP

                  FROM prj_billprint_ei AS bpr_ei

                  LEFT JOIN prj_billprint_ei_dtl AS bpr_ei_dtl ON bpr_ei.EI_inv_no=bpr_ei_dtl.EI_inv_no

                  WHERE bpr_ei.approve_status='7' AND bpr_ei.EI_inv_no!=''AND bpr_ei_dtl.PI_inv_no='' AND bpr_ei.followup_status='1' 

                  UNION

                  SELECT bpr.id, bpr.project_id, bpr.sp_id, bpr.inv_no AS inv, bpr.followup_status, bpr.dated, bpr.unique_id, bpr.ins_date, bpr.collection_exe, bpr.bill_type, 'PI' AS const_EP 

                  FROM prj_billprint AS bpr

                  WHERE bpr.approve_status='7' AND bpr.inv_no!='' AND bpr.followup_status='1' ");

          }

      }
      $count=mysqli_num_rows($ftqry);
      if($count>0){
      $row=5;
      $i = 1;
      while ($fetch= mysqli_fetch_object($ftqry)) {

      $unique_id = $fetch->unique_id;



        $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='".$fetch->project_id."' ");

        $fetch_project = mysqli_fetch_object($sql_pr);

        $prj_name = $fetch_project->pname;



        $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='".$fetch->sp_id."' ");

        $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);

        $sub_prj_name = $fetch_sub_project->spname;



        $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch->collection_exe."' ");

        $fetch_coll = mysqli_fetch_object($sql_coll);

        $coll_exe = $fetch_coll->fullname;





        $sql_followup = mysqli_query($con,"SELECT * FROM coll_bill_followup_clear WHERE  inv_no ='".$fetch->inv."' ORDER BY id DESC LIMIT 1");

        if( $sql_followup->num_rows>0 )

        {

            $fetch_followup = mysqli_fetch_object($sql_followup);

            $followup_date = $fetch_followup->followup_date;

        }

        else

        {

            $followup_first = mysqli_query($con,"SELECT * FROM coll_bill_followup WHERE  inv_no ='".$fetch->inv."' ");

            if ($followup_first->num_rows>0 ) {

                $fetch_followup_first = mysqli_fetch_object($followup_first);



                $followup_date = $fetch_followup_first->next_followup;

            }

            else{

                $followup_date = "-NA-";

            }            

        }



        if ( $fetch->const_EP=='PI' ) 

        {            



            $tot_WS_value = mysqli_query($con,"SELECT SUM(amount) AS sum_amt_WS FROM prj_amt_details WHERE unique_id='".$unique_id."' ");

            $fetch_tot_WS_val = mysqli_fetch_object($tot_WS_value);



            $WS_tval = ( $fetch_tot_WS_val->sum_amt_WS!='' )? $fetch_tot_WS_val->sum_amt_WS : 0 ;



            $tot_trl_value = mysqli_query($con,"SELECT SUM(amount) AS sum_amt_trl FROM prj_amt_trial_details AS amt_det_trl WHERE unique_id='".$unique_id."' ");

            $fetch_tot_trl_val = mysqli_fetch_object($tot_trl_value);



            $Trial_tval = ( $fetch_tot_trl_val->sum_amt_trl!='' )? $fetch_tot_trl_val->sum_amt_trl : 0 ;

           

            $total_val = $WS_tval + $Trial_tval;



            $check_complete = mysqli_query($con,"SELECT  PI_inv_no FROM prj_billprint_ei_dtl WHERE PI_inv_no='".$fetch->inv."' AND bill_type='PI' ");
            if(mysqli_num_rows($check_complete)>0){
            $fetch_complete = mysqli_fetch_object($check_complete);

                $complet_followup = 'Completed';
            }
            else

            {

                $print_complete = mysqli_query($con,"SELECT followup_status, inv_no FROM coll_bill_followup WHERE inv_no='".$fetch->inv."' ");

                if(mysqli_num_rows($print_complete)>0){

                  $fetch_prnt_complete = mysqli_fetch_object($print_complete);



                  if( isset($fetch_prnt_complete->inv_no) )

                  {

                      $complet_followup = ($fetch_prnt_complete->followup_status=='1') ? "Completed" : '';

                  }

                  else

                  {

                       $complet_followup = '';

                  }
                }else{
                      $complet_followup = '';
                }

            }

        }



        if ( $fetch->const_EP=='EI' ) 

        {



            $tot_EI_value = mysqli_query($con,"SELECT tot_EI_amnt  FROM prj_billprint_ei WHERE EI_inv_no='".$fetch->inv."' ");

            $fetch_tot_EI_val = mysqli_fetch_object($tot_EI_value);

            $total_val = $fetch_tot_EI_val->tot_EI_amnt;



            $check_direct_EI = mysqli_query($con,"SELECT PI_inv_no, bill_type  FROM prj_billprint_ei_dtl WHERE EI_inv_no='".$fetch->inv."' ");

            $fetch_direct_EI = mysqli_fetch_object($check_direct_EI);



            $print_complete = mysqli_query($con,"SELECT followup_status, inv_no FROM coll_bill_followup WHERE inv_no='".$fetch->inv."' ");


            if(mysqli_num_rows($print_complete)>0){

              $fetch_prnt_complete = mysqli_fetch_object($print_complete);

              if( isset($fetch_prnt_complete->inv_no) )

              {

                  $complet_followup = ($fetch_prnt_complete->followup_status=='1') ? "Completed" : '';

              }

              else

              {

                   $complet_followup = '';

              }
            }else{
                  $complet_followup = '';
            }

        }





        $f_access_emp=mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id=z.id AND x.department_id='8' AND a.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id=z.id AND x.department_id='8')");

              

        if(mysqli_num_rows($f_access_emp)){

            $f_access_emp_array=array();

            while($f_access_emp_row=mysqli_fetch_object($f_access_emp)){

                $f_access_emp_array[]=$f_access_emp_row->empID;

            }

        }

        else{

            $f_access_emp_array=array();

        }
      
      $today=date('Y-m-d');
      if($_GET['tab_type']=='today_followup' && ($followup_date=="-NA-" || $followup_date==$today) && $complet_followup=='')

      {  
      //echo "hii";      
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->dated)
                                    ->setCellValue('C'.$row,$fetch->inv)
                                    ->setCellValue('D'.$row,$fetch->ins_date)
                                    ->setCellValue('E'.$row,$fetch->const_EP)
                                    ->setCellValue('F'.$row,$followup_date)
                                    ->setCellValue('G'.$row,$total_val)
                                    ->setCellValue('H'.$row,$prj_name)
                                    ->setCellValue('I'.$row,$sub_prj_name)
                                    ->setCellValue('j'.$row,$coll_exe);
      $i++;
      $row++;
      }
      elseif($_GET['tab_type']=='overdue' && $followup_date!="-NA-" && $followup_date<$today && $complet_followup=='')

      { 
      //echo "hii";       
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->dated)
                                    ->setCellValue('C'.$row,$fetch->inv)
                                    ->setCellValue('D'.$row,$fetch->ins_date)
                                    ->setCellValue('E'.$row,$fetch->const_EP)
                                    ->setCellValue('F'.$row,$followup_date)
                                    ->setCellValue('G'.$row,$total_val)
                                    ->setCellValue('H'.$row,$prj_name)
                                    ->setCellValue('I'.$row,$sub_prj_name)
                                    ->setCellValue('j'.$row,$coll_exe);
      $i++;
      $row++;
      }
      elseif($_GET['tab_type']=='completed' && $complet_followup=='Completed')
      { 
      //echo "hii";       
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->dated)
                                    ->setCellValue('C'.$row,$fetch->inv)
                                    ->setCellValue('D'.$row,$fetch->ins_date)
                                    ->setCellValue('E'.$row,$fetch->const_EP)
                                    ->setCellValue('F'.$row,$followup_date)
                                    ->setCellValue('G'.$row,$total_val)
                                    ->setCellValue('H'.$row,$prj_name)
                                    ->setCellValue('I'.$row,$sub_prj_name)
                                    ->setCellValue('j'.$row,$coll_exe);
      $i++;
      $row++;
      }
      elseif($_GET['tab_type']=='all')
      { 
      //echo "hii";       
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                    ->setCellValue('B'.$row,$fetch->dated)
                                    ->setCellValue('C'.$row,$fetch->inv)
                                    ->setCellValue('D'.$row,$fetch->ins_date)
                                    ->setCellValue('E'.$row,$fetch->const_EP)
                                    ->setCellValue('F'.$row,$followup_date)
                                    ->setCellValue('G'.$row,$total_val)
                                    ->setCellValue('H'.$row,$prj_name)
                                    ->setCellValue('I'.$row,$sub_prj_name)
                                    ->setCellValue('j'.$row,$coll_exe);
      $i++;
      $row++;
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
    

    $objPHPExcel->getActiveSheet()->setCellValue('A2', " List Of ALL Project Followup");

    }
    elseif(isset($_GET['tab_type']) && $_GET['tab_type']=="today_followup"){
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "List Of Today Project Followup");
    }
    elseif(isset($_GET['tab_type']) && $_GET['tab_type']=="overdue"){
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "List Of Overdue Project Followup");
    }
    elseif(isset($_GET['tab_type']) && $_GET['tab_type']=="completed"){
    $objPHPExcel->getActiveSheet()->setCellValue('A2', "List Of Completed Project Followup");
    }                       
  }else{
    $objPHPExcel->getActiveSheet()->setCellValue('A3', 'No data to show'); 
  }

}//exit;






  header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
  header("Content-Disposition: attachment; filename=".$filename);
  header('Cache-control: max-age=0');
   
  
  $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
  $file->save('PHP://output');
exit();
?>

