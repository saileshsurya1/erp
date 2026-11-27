<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
 ?>
<?php require_once('PHPExcel/Classes/PHPExcel.php'); ?>
<?php
$objPHPExcel= new PHPExcel();
$filename="lc_Register_report".date("Y-m-d").".xlsx";
$file = fopen($filename,"w");
$sqlquery="";

                         
                  $srch_org_id = $_GET['srch_org_id'];
                  $sup_id = $_GET['sup_id'];
                  //echo $sup_id;exit;
                  $prj_id = $_GET['prj_id'];
                  $status = $_GET['status'];
                  //echo $sup_id;exit;
                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                  $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                  $edt = date('Y-m-d');
                  $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));


                  if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                    //echo "hii";exit;
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                  }else{
                    $date1=$bf1year;
                    $date2=$edt;	
                  }
                  $dtstmt="AND DATE(A.issudt) BETWEEN '$date1' AND '$date2'";

                  if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
                    $srch_org_id=$_GET['srch_org_id'];
                    $orgstmt=" A.orgid=".$srch_org_id."";
                  }else $orgstmt="1=1";

                  if(isset($_GET['sup_id']) && $_GET['sup_id']!=''){
                    $sup_id=$_GET['sup_id'];
                    $suphead="AND B.splrid=".$sup_id."";
                  }else $suphead="AND 1=1";

                  if(isset($_GET['prj_id']) && $_GET['prj_id']!=''){
                    $prj_id=$_GET['prj_id'];
                    $projectsearch="AND F.id=".$prj_id."";
                  }else $projectsearch="AND 1=1";
                  if(isset($_GET['status']) && $_GET['status']!=''){
                    $status=$_GET['status'];
                    $stsstmt="AND A.status=$status";
                  }else $stsstmt="AND 1=1";

                   $mainsql="SELECT A.*,Supl.supplier_name,Org.organisation,Bank.bnkname as bannkname,A.issudt as issuedate,A.lcnum,A.amnt,F.pname,F.id as prjid,H.material_name as materailname,H.id as materialid
                   FROM fin_lce A
                   LEFT JOIN fin_bank Bank ON A.issuebank = Bank.id
                   LEFT JOIN prj_supplier Supl ON A.partyid = Supl.id
                   LEFT JOIN prj_organisation Org ON A.orgid = Org.id
                   LEFT JOIN fin_lcr C ON A.lcrreqnum = C.id
                   LEFT JOIN fin_lcr_po_dtls D ON A.id = D.lcr_id
                   LEFT JOIN prj_po_order E ON D.po_no = E.id
                   LEFT JOIN prj_project F ON E.prj_id = F.id
                   LEFT JOIN prj_quote_material_vitual_table G ON E.prj_id = G.pr_no
                   LEFT JOIN prj_material H ON G.material_id = H.id
                   WHERE $orgstmt $suphead $projectsearch $dtstmt
                   GROUP BY F.pname
                   ORDER BY A.id DESC";

                  $live_result = mysqli_query($con,$mainsql);

                  $result=mysqli_fetch_object($live_result);
        
                    $count=mysqli_num_rows($live_result);  
                    
                    if($count>0){
                    $row=6;
                    $i = 1;

                    $date1=date_create(date("Y-m-d"));
                    $date2=date_create($result->exprdt);
                    $diff=date_diff($date1,$date2);
                    $expirediff=$diff->format("%R%a");
                    $finstatus=$result->status;
                    $datecalc=date("Y-m-d");

                    if(isset($_GET['status']) && $_GET['status']== "Live" ) { 
                      $datecalc = date('Y-m-d');
                      $subsql1="SELECT A.*,Supl.supplier_name,Org.organisation,Bank.bnkname as bannkname,A.issudt as issuedate,A.lcnum,A.amnt,F.pname,F.id as prjid,H.material_name as materailname,H.id as materialid
                      FROM fin_lce A
                      LEFT JOIN fin_bank Bank ON A.issuebank = Bank.id
                      LEFT JOIN prj_supplier Supl ON A.partyid = Supl.id
                      LEFT JOIN prj_organisation Org ON A.orgid = Org.id
                      LEFT JOIN fin_lcr C ON A.lcrreqnum = C.id
                      LEFT JOIN fin_lcr_po_dtls D ON A.id = D.lcr_id
                      LEFT JOIN prj_po_order E ON D.po_no = E.id
                      LEFT JOIN prj_project F ON E.prj_id = F.id
                      LEFT JOIN prj_quote_material_vitual_table G ON E.prj_id = G.pr_no
                      LEFT JOIN prj_material H ON G.material_id = H.id
                      WHERE $orgstmt $suphead $projectsearch $dtstmt AND A.`exprdt` >= '$datecalc'
                      GROUP BY F.pname
                      ORDER BY A.id DESC";

                      $sub1 = mysqli_query($con,$subsql1);
                        
                      while ($nwobj= mysqli_fetch_object($sub1)) {
    
                      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                                      ->setCellValue('B'.$row,$nwobj->supplier_name)
                                                      ->setCellValue('C'.$row,$nwobj->organisation)
                                                      ->setCellValue('D'.$row,$nwobj->bannkname)
                                                      ->setCellValue('E'.$row,$nwobj->issudt)
                                                      ->setCellValue('F'.$row,$nwobj->lcnum)
                                                      ->setCellValue('G'.$row,$nwobj->amnt)
                                                      ->setCellValue('H'.$row,$nwobj->pname);
                                                                     
                    
                      $qry = "SELECT H.material_name as materailname From prj_quote_material_vitual_table A
                      LEFT JOIN prj_material H ON A.material_id = H.id
                      WHERE A.pr_no='$nwobj->prjid'
                      ORDER BY A.id DESC";
                      $sql=mysqli_query($con,$qry);
  
                      // $st=$row;
                      // while($row2=mysqli_fetch_object($sql)){
                      // $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,$row2->materailname);
                      // $st++;
                      // }

                      if($nwobj->status == 0){
                        $sts= "Completed";
                      }
                      if($nwobj->status == 1){
                        $sts= "Process";
                      }
                      if($nwobj->status == 2){
                        $sts= "Cancelled";
                      }
  
                      $objPHPExcel->getActiveSheet() ->setCellValue('I'.$row,$nwobj->exprdt)
                                                      ->setCellValue('J'.$row,$nwobj->cday)
                                                      ->setCellValue('K'.$row,"LIVE");    
  
                      $i++;
                      $row=$row+1;
                      }
                      
                    }
                    if(isset($_GET['status']) && $_GET['status']== "Expired" ) { 
       
                          $row=6;
                          $i=1;
                          $datecalc = date('Y-m-d');
                          $subsql2="SELECT A.*,Supl.supplier_name,Org.organisation,Bank.bnkname as bannkname,A.issudt as issuedate,A.lcnum,A.amnt,F.pname,F.id as prjid,H.material_name as materailname,H.id as materialid
                          FROM fin_lce A
                          LEFT JOIN fin_bank Bank ON A.issuebank = Bank.id
                          LEFT JOIN prj_supplier Supl ON A.partyid = Supl.id
                          LEFT JOIN prj_organisation Org ON A.orgid = Org.id
                          LEFT JOIN fin_lcr C ON A.lcrreqnum = C.id
                          LEFT JOIN fin_lcr_po_dtls D ON A.id = D.lcr_id
                          LEFT JOIN prj_po_order E ON D.po_no = E.id
                          LEFT JOIN prj_project F ON E.prj_id = F.id
                          LEFT JOIN prj_quote_material_vitual_table G ON E.prj_id = G.pr_no
                          LEFT JOIN prj_material H ON G.material_id = H.id
                          WHERE $orgstmt $suphead $projectsearch $dtstmt AND A.`exprdt` < '$datecalc'
                          GROUP BY F.pname
                          ORDER BY A.id DESC";
                        //  $result = $con -> query($subsql2);
                        //  $rs = $result -> fetch_all(MYSQLI_ASSOC);
                        //  print_r($rs);exit;

                          $sub2 = mysqli_query($con,$subsql2);

                          while ($nwobj= mysqli_fetch_object($sub2)) {

                            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                                      ->setCellValue('B'.$row,$nwobj->supplier_name)
                                                      ->setCellValue('C'.$row,$nwobj->organisation)
                                                      ->setCellValue('D'.$row,$nwobj->bannkname)
                                                      ->setCellValue('E'.$row,$nwobj->issudt)
                                                      ->setCellValue('F'.$row,$nwobj->lcnum)
                                                      ->setCellValue('G'.$row,$nwobj->amnt)
                                                      ->setCellValue('H'.$row,$nwobj->pname);
                                                                     
                    
                            $qry = "SELECT H.material_name as materailname From prj_quote_material_vitual_table A
                            LEFT JOIN prj_material H ON A.material_id = H.id
                            WHERE A.pr_no='$nwobj->prjid'
                            ORDER BY A.id DESC";
                            $sql=mysqli_query($con,$qry);
        
                            // $st=$row;
                            // while($row2=mysqli_fetch_object($sql)){
                            //   $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,$row2->materailname);
                            //   $st++;
                            // }
                           
                            if($nwobj->status == 0){
                              $sts= "Completed";
                            }
                            if($nwobj->status == 1){
                              $sts= "Process";
                            }
                            if($nwobj->status == 2){
                              $sts= "Cancelled";
                            }
  
                            $objPHPExcel->getActiveSheet() ->setCellValue('I'.$row,$nwobj->exprdt)
                                                      ->setCellValue('J'.$row,$nwobj->cday)
                                                      ->setCellValue('K'.$row,"Expired");    
  
                              $i++;
                              $row=$row+1;
                          }
                        
                    }
                    if(isset($_GET['status']) && $_GET['status']== "Cancelled" ) { 
                       
                        $subsql3="SELECT A.*,Supl.supplier_name,Org.organisation,Bank.bnkname as bannkname,A.issudt as issuedate,A.lcnum,A.amnt,F.pname,F.id as prjid,H.material_name as materailname,H.id as materialid
                        FROM fin_lce A
                        LEFT JOIN fin_bank Bank ON A.issuebank = Bank.id
                        LEFT JOIN prj_supplier Supl ON A.partyid = Supl.id
                        LEFT JOIN prj_organisation Org ON A.orgid = Org.id
                        LEFT JOIN fin_lcr C ON A.lcrreqnum = C.id
                        LEFT JOIN fin_lcr_po_dtls D ON A.id = D.lcr_id
                        LEFT JOIN prj_po_order E ON D.po_no = E.id
                        LEFT JOIN prj_project F ON E.prj_id = F.id
                        LEFT JOIN prj_quote_material_vitual_table G ON E.prj_id = G.pr_no
                        LEFT JOIN prj_material H ON G.material_id = H.id
                          WHERE $orgstmt $suphead $projectsearch $dtstmt AND A.`status` = '2' 
                          GROUP BY F.pname
                          ORDER BY A.id DESC";

                          $sub3 = mysqli_query($con,$subsql3);
                        while ($nwobj= mysqli_fetch_object($sub3)) {
                      
  
                             
                      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                                      ->setCellValue('B'.$row,$nwobj->supplier_name)
                                                      ->setCellValue('C'.$row,$nwobj->organisation)
                                                      ->setCellValue('D'.$row,$nwobj->bannkname)
                                                      ->setCellValue('E'.$row,$nwobj->issudt)
                                                      ->setCellValue('F'.$row,$nwobj->lcnum)
                                                      ->setCellValue('G'.$row,$nwobj->amnt)
                                                      ->setCellValue('H'.$row,$nwobj->pname);
                                                                     
                    
                      $qry = "SELECT H.material_name as materailname From prj_quote_material_vitual_table A
                      LEFT JOIN prj_material H ON A.material_id = H.id
                      WHERE A.pr_no='$nwobj->prjid'
                      ORDER BY A.id DESC";
                      $sql=mysqli_query($con,$qry);
  
                      // $st=$row;
                      // while($row2=mysqli_fetch_object($sql)){
                      // $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,$row2->materailname);
                      // $st++;
                      // }
                      $objPHPExcel->getActiveSheet() ->setCellValue('I'.$row,$nwobj->exprdt)
                                                      ->setCellValue('J'.$row,$nwobj->cday)
                                                      ->setCellValue('K'.$row,"Cancelled");    
  
                      $i++;
                      $row=$row+1;
                      }
                      
                    }

                    if(isset($_GET['status']) && $_GET['status']== "ALL" ) { 
                       
                      $subsql3="SELECT A.*,Supl.supplier_name,Org.organisation,Bank.bnkname as bannkname,A.issudt as issuedate,A.lcnum,A.amnt,F.pname,F.id as prjid,H.material_name as materailname,H.id as materialid
                      FROM fin_lce A
                      LEFT JOIN fin_bank Bank ON A.issuebank = Bank.id
                      LEFT JOIN prj_supplier Supl ON A.partyid = Supl.id
                      LEFT JOIN prj_organisation Org ON A.orgid = Org.id
                      LEFT JOIN fin_lcr C ON A.lcrreqnum = C.id
                      LEFT JOIN fin_lcr_po_dtls D ON A.id = D.lcr_id
                      LEFT JOIN prj_po_order E ON D.po_no = E.id
                      LEFT JOIN prj_project F ON E.prj_id = F.id
                      LEFT JOIN prj_quote_material_vitual_table G ON E.prj_id = G.pr_no
                      LEFT JOIN prj_material H ON G.material_id = H.id
                        WHERE $orgstmt $suphead $projectsearch $dtstmt 
                        GROUP BY F.pname
                        ORDER BY A.id DESC";

// $result = $con -> query($subsql3);
// $rs = $result -> fetch_all(MYSQLI_ASSOC);
// print_r($rs);exit;
                        $sub3 = mysqli_query($con,$subsql3);
                      while ($nwobj= mysqli_fetch_object($sub3)) {
                    

                           
                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$i)
                                                    ->setCellValue('B'.$row,$nwobj->supplier_name)
                                                    ->setCellValue('C'.$row,$nwobj->organisation)
                                                    ->setCellValue('D'.$row,$nwobj->bannkname)
                                                    ->setCellValue('E'.$row,$nwobj->issudt)
                                                    ->setCellValue('F'.$row,$nwobj->lcnum)
                                                    ->setCellValue('G'.$row,$nwobj->amnt)
                                                    ->setCellValue('H'.$row,$nwobj->pname);
                                                                   
                  
                    $qry = "SELECT H.material_name as materailname From prj_quote_material_vitual_table A
                    LEFT JOIN prj_material H ON A.material_id = H.id
                    WHERE A.pr_no='$nwobj->prjid'
                    ORDER BY A.id DESC";
                    $sql=mysqli_query($con,$qry);

                    // $st=$row;
                    // while($row2=mysqli_fetch_object($sql)){
                    // $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,$row2->materailname);
                    // $st++;
                    // }
                    if($nwobj->status == 0){
                      $sts= "Completed";
                    }
                    if($nwobj->status == 1){
                      $sts= "Process";
                    }
                    if($nwobj->status == 2){
                      $sts= "Cancelled";
                    }
                    $objPHPExcel->getActiveSheet() ->setCellValue('I'.$row,$nwobj->exprdt)
                                                    ->setCellValue('J'.$row,$nwobj->cday)
                                                    ->setCellValue('K'.$row,$sts);    

                    $i++;
                    $row=$row+1;
                    }
                    
                  }
                    

                    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(30);
                    $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(30);

                    $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Sl. No.')
                                                ->setCellValue('B5', 'Supplier Name')
                                                ->setCellValue('C5', 'Organisation')
                                                ->setCellValue('D5', 'Bank Name')
                                                ->setCellValue('E5', 'Date')
                                                ->setCellValue('F5', 'LC Number')
                                                ->setCellValue('G5', 'LC Amount')
                                                ->setCellValue('H5', 'Project')
                                                // ->setCellValue('I5', 'Material')
                                                ->setCellValue('I5', 'Due date')
                                                ->setCellValue('J5', 'Credit Days')
                                                ->setCellValue('K5', 'Status');
                
                
                $objPHPExcel->getActiveSheet()->setCellValue('A1', "Displaying Data Of");

                $srch_org_id = $_GET['srch_org_id'];
                $date1 = date("Y-m-d", strtotime($_GET['date1']));
                $date2 = date("Y-m-d", strtotime($_GET['date2']));

                $org = mysqli_query($con,"SELECT x.`organisation` FROM `prj_organisation` x WHERE x.`id` = '$srch_org_id'");
                $orgname = mysqli_fetch_object($org);
                 if(isset($_GET['srch_org_id'])&&$_GET['date1']==""&&$_GET['date2']=="" )
                {
                    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Organisation Name: ($orgname->organisation)");
                } 
                else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['srch_org_id']=="" ) 
                {
                "Displaying From Date : ($date1) To Date : ($date2) ";
                $objPHPExcel->getActiveSheet()->setCellValue('A2', "From date: ($date1) : To date: ($date2)");
                }
                else if(isset($_GET['srch_org_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
                $objPHPExcel->getActiveSheet()->setCellValue('A2', "Organisation Name:($orgname->organisation) From date: ($date1) : To date: ($date2)");
                }
                else{
                    $objPHPExcel->getActiveSheet()->setCellValue('A2', "Lc register Report");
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

