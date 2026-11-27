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

                            while($fetch=mysqli_fetch_object($query3)) {
                                $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$fetch->material_name)
                                                            ->setCellValue('F'.$row,$fetch->per_pc)
                                                            ->setCellValue('G'.$row,$fetch->uom)
                                                            ->setCellValue('H'.$row,$fetch->qty)
                                                            ->setCellValue('I'.$row,$fetch->total_pc);
                                                           $row++; 
                             }
                             
                          
                    }
                    $qry4="SELECT c.sub_work,c.req_date,c.created_on,c.reqno,c.placed_by,c.sp_id,c.id as reqid FROM prj_requisition c
                                             WHERE  c.`project_name` = $fth->pjid
                                             AND c.sub_work = $fetchbms->id"; 
                             $reqdata=mysqli_query($con,$qry4);
                             $reqquery=mysqli_fetch_object($reqdata);

                             $qryrq="SELECT m.fullname FROM mstr_emp m
                            WHERE  m.`id` = $reqquery->placed_by";
                            $reqempby=mysqli_query($con,$qryrq);
                            $reqempbyquery=mysqli_fetch_object($reqempby);

                            $ft_apv = mysqli_query($con,"SELECT a.`fullname`,x.approval_date FROM `prj_req_approval` x, `mstr_emp` a WHERE x.`reqno` = $reqquery->reqno AND x.`approved_by` = a.`id` ");
                            $aprvd = mysqli_fetch_object($ft_apv);

                            $sql3="SELECT x.*,y.`pname`,a.`fullname`,b.cs_status FROM prj_cs_approval x
                            LEFT JOIN prj_project y ON x.prjct_id = y.id
                            LEFT JOIN prj_cs_quotation z ON x.rfq_no = z.rfq_no
                            LEFT JOIN mstr_emp a ON x.raised_by_id = a.id
                            LEFT JOIN prj_cs_approval_msg b ON x.rfq_no = b.rfq_no
                            WHERE x.prjct_id = $fth->pjid";
                            
                        $newpp=mysqli_query($con,$sql3);
                        $fetchpurchase = mysqli_fetch_object($newpp);
                        $csstatus=$fetchpurchase->cs_status;
                              if($csstatus == 1){
                              $newpp2 = mysqli_query($con,"SELECT a.`fullname` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='1'");

                                  $aprvd1 = mysqli_fetch_object($newpp2);
                                  $approver1=$aprvd1->fullname;
                                  }else{
                                    $approver1="";
                                  }   
                              if($csstatus == 2){
                                  $newpp2 = mysqli_query($con,"SELECT a.`fullname` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='2'");
                                      $aprvd2 = mysqli_fetch_object($newpp2);
                                      $approver2=$aprvd2->fullname;
                                }else{
                                    $approver2="";
                                } 
                               if($csstatus == 3){
                                  $newpp2 = mysqli_query($con,"SELECT a.`fullname` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='3 '");
                                   $aprvd3 = mysqli_fetch_object($newpp2);
                                   $approver3=$aprvd3->fullname;
                              } else{
                                $approver3="";
                              }
                              if($csstatus == 1){
                                $newpp2 = mysqli_query($con,"SELECT b.`status_dt` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='1'");
                                 $aprvd4 = mysqli_fetch_object($newpp2);
                                 $approver4=$aprvd4->status_dt;
                              }  
                              else{
                                $approver4="";
                              }
                            if($csstatus == 2){
                                $newpp2 = mysqli_query($con,"SELECT b.`status_dt` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='2'");
                                 $aprvd5 = mysqli_fetch_object($newpp2);
                                 $approver5=$aprvd5->status_dt;
                              }else{
                                $approver5="";
                              }
                              if($csstatus == 3){
                                $newpp2 = mysqli_query($con,"SELECT b.`status_dt` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='3 '");
                                 $aprvd6 = mysqli_fetch_object($newpp2);
                                 $approver6=$aprvd6->status_dt;
                                  }else{
                                    $approver6="";
                                  }

                                  $result2 = mysqli_query($con,"SELECT y.po_no,DATE(y.created_on) as apprv_date  FROM `prj_po_order` y WHERE y.`prj_id` = $fth->pjid");
                                  $fetch3 = mysqli_fetch_object($result2);
                                  $qrypay="SELECT f.payreq_dt,f.payreq_by_id as payby,f.pay_request_id as payreq FROM fin_all_pay_request f,fin_payment_request_supplier s
                                  WHERE s.payreq_id = $reqquery->reqid AND  S.`prjctnm` = $fth->pjid ";
                                  $payreqdata=mysqli_query($con,$qrypay);
                                  $payreqquery=mysqli_fetch_object($payreqdata);
                                  $sql5 = "SELECT a.`fullname` FROM  `mstr_emp` a WHERE a.`id`='$payreqquery->payby'";
                                  $qry5=mysqli_query($con,$sql5);
                                  $reqby = mysqli_fetch_object($qry5);
                                  
                                  $sql6 = "SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq'";
                                  $qry5=mysqli_query($con,$sql6);
                                  $fetch4 = mysqli_fetch_object($qry5);
            
                                  $sql6 = "SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq'";
                                  $qry5=mysqli_query($con,$sql6);
                                  $fetch4 = mysqli_fetch_object($qry5);
                         
                                    if($fetch4->reqaprvstg == 1){
                                    $qry6 = mysqli_query($con,"SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq' AND a.`reqaprvstg`='1'");
                                    $apprv_st = mysqli_fetch_object($qry6);
                                    $aprvsts=$apprv_st->created_on;
                                    $apdate = date('Y:m:d', strtotime($aprvsts));
                                    }else{
                                        $apdate=""; 
                                    } 
                                   if($fetch4->reqaprvstg == 2){
                                  $qry6 = mysqli_query($con,"SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq' AND a.`reqaprvstg`='2'");
                                   $apprv_st = mysqli_fetch_object($qry6);
                                   $aprvsts=$apprv_st->created_on;
                                   $apdate2 = date('Y:m:d', strtotime($aprvsts));
                                    }else{
                                        $apdate2="";
                                    }
                                    if($fetch4->reqaprvstg == 3){
                                    $qry6 = mysqli_query($con,"SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq' AND a.`reqaprvstg`='3'");
                                    $apprv_st = mysqli_fetch_object($qry6);
                                    $aprvsts=$apprv_st->created_on;
                                    $apdate3 = date('Y:m:d', strtotime($aprvsts));
                                        }else{
                                            $apdate3="";
                                        }
                                $qry7 = mysqli_query($con,"SELECT x.* FROM `prj_dispatch` x,`prj_supplier` y,`prj_inventory` z , `prj_organisation` a WHERE  x.`suplr_name_id`='$fth->cid' AND x.`godwn_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`status`='1' GROUP BY x.`unique_id`");
                                $dispatch = mysqli_fetch_object($qry7);
                                $ft_apv = mysqli_query($con,"SELECT a.`fullname`,x.approval_date FROM `prj_req_approval` x, `mstr_emp` a WHERE x.`reqno` = $reqquery->reqno AND x.`approved_by` = a.`id` ");
                                $aprvd = mysqli_fetch_object($ft_apv);
                    

                      $objPHPExcel->getActiveSheet()->setCellValue('J'.$row,$reqquery->req_date)
                      ->setCellValue('K'.$row,$reqquery->reqno)
                      ->setCellValue('L'.$row," ")
                      ->setCellValue('M'.$row,$reqquery->created_on)
                      ->setCellValue('N'.$row,$reqempbyquery->fullname)
                      ->setCellValue('O'.$row,$aprvd->approval_date)
                      ->setCellValue('P'.$row,$aprvd->fullname)
                      ->setCellValue('Q'.$row,$fetchpurchase->req_date)
                      ->setCellValue('R'.$row,$fetchpurchase->fullname)
                      ->setCellValue('S'.$row," ")
                      ->setCellValue('T'.$row,$approver1)
                      ->setCellValue('U'.$row,$approver2)
                      ->setCellValue('V'.$row,$approver3)
                      ->setCellValue('W'.$row," ")
                      ->setCellValue('X'.$row,$approver4)
                      ->setCellValue('Y'.$row,$approver5)
                      ->setCellValue('Z'.$row,$approver6)
                      ->setCellValue('AA'.$row,$fetch3->apprv_date)
                      ->setCellValue('AB'.$row,$fetch3->po_no)
                      ->setCellValue('AC'.$row," ")
                      ->setCellValue('AD'.$row,$payreqquery->payreq_dt)
                      ->setCellValue('AE'.$row,$reqby->fullname)
                      ->setCellValue('AF'.$row,$apdate)
                      ->setCellValue('AG'.$row,$apdate2)
                      ->setCellValue('AH'.$row,$apdate3)
                      ->setCellValue('AI'.$row,"")
                      ->setCellValue('AJ'.$row,$dispatch->dispatch_date)
                      ->setCellValue('AK'.$row,$dispatch->arrval_date);
                  
                      $sql7=mysqli_query($con,"SELECT a.inv_no FROM prj_dispatch a
                      LEFT JOIN prj_project y ON a.prj_id = y.id
                      WHERE a.prj_id = '$fth->pjid'
                      GROUP BY a.prj_id"); 
                      $mrn=mysqli_fetch_object($sql7);

                      $sql10="SELECT a.mrn_status FROM prj_mrn a
                      WHERE a.inv_no = '$mrn->inv_no'";
                      $mrnst=mysqli_query($con,$sql10);
                      $mrn_status = mysqli_fetch_object($mrnst);
                         
                      $sql8="SELECT a.mrn_no FROM prj_mrn a
                      WHERE a.inv_no = '$mrn->inv_no'
                      Group BY a.inv_no";
                      $mrnname=mysqli_query($con,$sql8);

                     $sql9="SELECT y.inventory_name FROM prj_mrn a
                      LEFT JOIN prj_inventory y ON a.godwn_id = y.id
                      WHERE a.inv_no = '$mrn->inv_no'
                      Group BY a.inv_no";
                      $godownname=mysqli_query($con,$sql9);

                  $st2=$row;
                  while($fetchmrn=mysqli_fetch_object($mrnname)){
                  $objPHPExcel->getActiveSheet()->setCellValue('AL'.$row,$fetchmrn->mrn_no);
                  $st2++;
                  }
                  $st3=$row;
                  while($fetchgdwn=mysqli_fetch_object($godownname)){
                  $objPHPExcel->getActiveSheet()->setCellValue('AM'.$row,$fetchgdwn->inventory_name);
                  $st3++;
                  }
                  if ($mrn_status->mrn_status == '0')
                  { $sts= 'No';} else if($mrn_status->mrn_status ==  1) { $sts= 'Recheck';}else if($mrn_status->mrn_status ==  2){$sts= 'Submitted';} else{ $sts= 'Approved';}
                  $objPHPExcel->getActiveSheet()->setCellValue('AN'.$row," ")
                                                ->setCellValue('AO'.$row," ")
                                                ->setCellValue('AP'.$row,$sts);

             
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
                                                ->setCellValue('J5', 'PROCUREMENT REQUEST(DATE)')
                                                ->setCellValue('K5', 'COMPANY PR NO')
                                                ->setCellValue('L5', 'PROJECT PR NO')
                                                ->setCellValue('M5', 'REQUEST DT(ENTRY DT)')
                                                ->setCellValue('N5', 'REQUEST BY')
                                                ->setCellValue('O5', 'STG APV DT')
                                                ->setCellValue('P5', 'STG APV BY')
                                                ->setCellValue('Q5', 'CS REQUEST DT')
                                                ->setCellValue('R5', 'CS REQUEST BY')
                                                ->setCellValue('S5', 'WARRANTY PERIOD')
                                                ->setCellValue('T5', 'STG-1 APV')
                                                ->setCellValue('U5', 'STG-2 APV')
                                                ->setCellValue('V5', 'FINAL APV')
                                                ->setCellValue('W5', 'PO TERM')
                                                ->setCellValue('X5', 'STG-1 APV DT')
                                                ->setCellValue('Y5', 'STG-2 APV DT')
                                                ->setCellValue('Z5', 'STG-3 APV DT')
                                                ->setCellValue('AA5', 'PO DATE')
                                                ->setCellValue('AB5', 'PO NO')
                                                ->setCellValue('AC5', 'PO ACCEPTANCE DT')
                                                ->setCellValue('AD5', 'PAY REQ DT')
                                                ->setCellValue('AE5', 'PAY REQ BY')
                                                ->setCellValue('AF5', 'STG-1 APV DATE')
                                                ->setCellValue('AG5', 'STG-2 APV DATE')
                                                ->setCellValue('AH5', 'STG-3 APV DATE')
                                                ->setCellValue('AI5', 'PR OFF DT')
                                                ->setCellValue('AJ5', 'MAT DESPATCH DT')
                                                ->setCellValue('AK5', 'MATERIAL REACHED DT')
                                                ->setCellValue('AL5', 'MRN')
                                                ->setCellValue('AM5', 'GODOWN NAME')
                                                ->setCellValue('AN5', 'TAT')
                                                ->setCellValue('AO5', 'AGE')
                                                ->setCellValue('AP5', 'SUPPLIER INVOICE PROCESSING');
                

                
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

