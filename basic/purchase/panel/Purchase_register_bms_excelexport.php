<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
 ?>
<?php require_once('../PHPExcel/Classes/PHPExcel.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<?php
$objPHPExcel= new PHPExcel();
$filename="purchase_Register_Report_Bms_Wise".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

                         
                            $prj_id = $_GET['prj_id'];
                            $date1 = date("Y-m-d", strtotime($_GET['date1']));
                            $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                            $edt = date('Y-m-d');
                            $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));

                            if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                                $date1=$_GET['date1'];
                                $date2=$_GET['date2'];
                                $dtstmt="AND DATE(z.created_on) BETWEEN '$date1' AND '$date2'";
                            }
                            else{
                                $date1=$bf1year;
                                $date2=$edt;	
                                $dtstmt="AND 1=1";
    
                            }
                            if(isset($_GET['prj_id']) && $_GET['prj_id']!=''){
                                $prj_id=$_GET['prj_id'];
                                $projectsearch="AND x.id=".$prj_id."";
                              }else $projectsearch="AND 1=1";

                            $test = "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id` as mtid, x.`id` as pjid,s.id as cid  FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a,prj_supplier s WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1' AND s.`id` = y.`client_name` AND z.`fnl_aprv` = '1' AND z.`first_aprv_status` = '1' AND z.`second_aprv_status` = '1' $projectsearch $dtstmt ORDER BY z.`id` DESC";

                            $result=mysqli_query($con,$test);
        
                    $count=mysqli_num_rows($result);
                    
                    if($count>0){
                    $row=6;
                    $i = 1;
                    while ($fth= mysqli_fetch_object($result)) {

                        $num_row_d=mysqli_num_rows($result);
                        if($num_row_d==0){
                        $num_row1=1; 
                        }else{
                        $num_row1 = $num_row_d;  
                        }
                           
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                                    ->setCellValue('B'.$row,$fth->pname)
                                                    ->setCellValue('C'.$row,$fth->created_on);
                                                                   
                            $vwb = "SELECT DISTINCT z.*,x.`project_name`,y.unique_id as unid,prj_bms_supply_mstr.bms_supply FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z,prj_bms_supply_mstr WHERE x.`id` = $fth->mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id` AND prj_bms_supply_mstr.id =z.main_bms_id";
                            $bmsqry=mysqli_query($con,$vwb);
                    
                                        while($row2=mysqli_fetch_object($bmsqry)){
                                        $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$row2->bms_supply);

                                        $ftqry = "SELECT y.*,a.`material_name`,a.`uom`,a.`id` as mtide,z.`supplier_name` FROM `prj_bill_material` x,`prj_material_info` y,`prj_material` a, `prj_supplier` z WHERE x.`id` = $fth->mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $row2->id AND y.`material_name` = a.`id` AND y.`supplier` = z.`id` AND y.`update_status` = '1'  ";
                                        $query3=mysqli_query($con,$ftqry);

                                        $sql_fetchm ="SELECT SUM(y.final_qty) as fnl FROM `prj_requisition` x, `prj_requisition_bom` y, `mstr_emp` b, `prj_material` c, `prj_req_approval` d WHERE x.project_name= $fth->pjid AND x.unique_id = y.unique_id AND x.unique_id = d.unique_id AND d.approve = '0' AND x.sub_work = $row2->id AND x.req_person = b.id AND y.material_name = $fth->mtid AND x.status='1'";

                                        $prjrqqry=mysqli_query($con,$sql_fetchm);
                                        $prjqty = mysqli_fetch_object($prjrqqry);

                                        $sql_fetchpo = "SELECT x.`quotn_id`,y.`material_name`,b.* FROM `pur_po_terms` x, `prj_quotation` a, `prj_quotation_material` b, `prj_material` y WHERE x.`prj_id` = $fth->pjid AND x.`quotn_id` =a.`quote_no` AND b.`unique_id` = $row2->unid AND b.`matid` = $fth->mtid AND b.`status`='1' ";
                                        $purchaseqqry=mysqli_query($con,$sql_fetchpo);
                                        $purchasedetails = mysqli_fetch_object($purchaseqqry);

                                        $dispatchdate = "SELECT x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b,WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=$fth->pjid AND x.unique_id=$row2->unid AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '1'  ORDER BY x.`id` DESC";
                                        $dispatchdatesql = mysqli_query($con,$dispatchdate); 
                                        $dispatchdateqry = mysqli_fetch_object($dispatchdatesql);

                                        $suppliermrn="SELECT x.*,y.`inventory_name`,z.`supplier_name` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z WHERE x.`suplr_name_id` =$fth->cid AND x.unique_id=$row2->unid  AND x.`godwn_id` = y.`id` ORDER BY x.`id` DESC";
                                        $suppliermrnsql = mysqli_query($con,$suppliermrn); 
                                        $suppliermrnqry = mysqli_fetch_object($suppliermrnsql);

                                        $inv_mtrl_qry="SELECT x.dispatched_qty FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE z.`status`='1' AND x.`unique_id`= $row2->unid" ;
                                        $inv_mtrlsql = mysqli_query($con,$inv_mtrl_qry); 
                                        $inv_mtrlqry = mysqli_fetch_object($inv_mtrlsql);

                            while($fetch=mysqli_fetch_object($query3)) {
                                $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$fetch->material_name)
                                                            ->setCellValue('F'.$row,$fetch->per_pc)
                                                            ->setCellValue('G'.$row,$fetch->uom)
                                                            ->setCellValue('H'.$row,$fetch->qty)
                                                            ->setCellValue('I'.$row,$fetch->total_pc)
                                                            ->setCellValue('J'.$row,$fetch->gst_percent)
                                                            ->setCellValue('K'.$row,$fetch->gst_value)
                                                            ->setCellValue('L'.$row,$fetch->total_amount)
                                                            ->setCellValue('M'.$row,$prjqty->fnl)
                                                            ->setCellValue('N'.$row,$purchasedetails->qty)
                                                            ->setCellValue('O'.$row,$purchasedetails->rate)
                                                            ->setCellValue('P'.$row,$prjqty->fnl-$purchasedetails->qty)
                                                            ->setCellValue('Q'.$row,"")
                                                            ->setCellValue('R'.$row,$dispatchdateqry->dispatch_date)
                                                            ->setCellValue('S'.$row,$suppliermrnqry->arrival_dte)
                                                            ->setCellValue('T'.$row,$inv_mtrlqry->dispatched_qty)
                                                            ->setCellValue('U'.$row,"")
                                                            ->setCellValue('V'.$row,"")
                                                            ->setCellValue('W'.$row,$amt=$purchasedetails->rate*$inv_mtrlqry->dispatched_qty)
                                                            ->setCellValue('X'.$row,$purchasedetails->gst_rate)
                                                            ->setCellValue('Y'.$row,$gstamt=$amt*$purchasedetails->gst_rate)
                                                            ->setCellValue('Z'.$row,$amt+$gstamt)
                                                            ->setCellValue('AA'.$row, $balqty=$purchasedetails->qty-$inv_mtrlqry->dispatched_qty)
                                                            ->setCellValue('AB'.$row, $fetch->total_pc+$balqty);
                                                            $row++; 
                             }
                    }

             
                    $i++;
                    $row=$row+$num_row1;
                    }

                    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(30);

                    $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Sl. No.')
                                                ->setCellValue('B5', 'PROJECT NAME')
                                                ->setCellValue('C5', 'DATE')
                                                ->setCellValue('D5', 'BMS')
                                                ->setCellValue('E5', 'MATERIAL NAME')
                                                ->setCellValue('F5', 'RATE')
                                                ->setCellValue('G5', 'UOM')
                                                ->setCellValue('H5', 'QTY')
                                                ->setCellValue('I5', 'AMT')
                                                ->setCellValue('J5', 'GST')
                                                ->setCellValue('K5', 'GST AMT')
                                                ->setCellValue('L5', 'TTL AMT')
                                                ->setCellValue('M5', 'REQUEST  QTY')
                                                ->setCellValue('N5', 'PO QTY')
                                                ->setCellValue('O5', 'RATE')
                                                ->setCellValue('P5', 'DIFFERENCE')
                                                ->setCellValue('Q5', 'DATE OF PURCHASE')
                                                ->setCellValue('R5', 'DATE OF DESPATCHED')
                                                ->setCellValue('S5', 'DATE OF RECEIVED')
                                                ->setCellValue('T5', 'RECVD QTY')
                                                ->setCellValue('U5', 'RECEIVED AT')
                                                ->setCellValue('V5', 'RECEIVED BY')
                                                ->setCellValue('W5', 'AMT')
                                                ->setCellValue('X5', 'GST')
                                                ->setCellValue('Y5', 'GST AMT')
                                                ->setCellValue('Z5', 'TTL AMT')
                                                ->setCellValue('AA5', 'BAL QTY')
                                                ->setCellValue('AB5', 'BAL AMT');
                

                
                $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of");
                $prj_id = $_GET['prj_id'];
                $date1 = date("Y-m-d", strtotime($_GET['date1']));
                $date2 = date("Y-m-d", strtotime($_GET['date2']));
                $prj = mysqli_query($con,"SELECT x.`pname` FROM `prj_project` x WHERE x.`id` = '$prj_id'");
                $prjname = mysqli_fetch_object($prj);
                 if(isset($_GET['prj_id'])&&$_GET['date1']==""&&$_GET['date2']=="" )
                {
                    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name: ($prjname->pname)");
                } 
                else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['prj_id']=="" ) 
                {
                "Displaying From Date : ($date1) To Date : ($date2) ";
                $objPHPExcel->getActiveSheet()->setCellValue('A2', "From date: ($date1) : To date: ($date2)");
                }
                else if(isset($_GET['prj_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
                $objPHPExcel->getActiveSheet()->setCellValue('A2', "Project Name:($prjname->pname) From date: ($date1) : To date: ($date2)");
                }
                else{
                    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Purchase register Report BMS WISE");
                }
                }
                else{
                $objPHPExcel->getActiveSheet()->setCellValue('A2', 'No data to show');
                }
                header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheets.sheet");
                header("Content-Disposition: attachment; filename=".$filename);
                header('Cache-control: max-age=0');
                
                $file = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel2007');
                $file->save('PHP://output');
                exit();
?>

