<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Outgoing Payment Register : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <!-- DATETIMEPICKER CDNs -->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href=
"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
    <script>
         $(document).ready(function() {
         $('#srch_org_id').select2();
         });
        $(document).ready(function() {
        $('#dept_id').select2();
        });
        $(document).ready(function() {
        $('#prj_id').select2();
        });
        $(document).ready(function() {
        $('#sub_id').select2();
        });
    </script>
    <script>
  $(function()
  {
    $('#datepicker1, #datepicker2').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
     <script>
      $(document).ready(function() {
        $('#bnkaccs').DataTable({
          dom: 'lBfrtip',
              scrollY: 300,
              scrollX: true,
              buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
              {extend: 'print',
                  customize: function(win) {
                      $(win.document.body).addClass('white-bg');
                      $(win.document.body).css('font-size', '10px');
                      $(win.document.body).find('table')
                              .addClass('compact')
                              .css('font-size', 'inherit');
          }
            }
        ]
        }); 
        });
    </script>

  </head>
  
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../header.php'); // include Header Portion ?>
      <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark  alert-success p-3">Outgoing  Payment Register Report</h4>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12">
              
                <form name='search' method='get'>
                    <div class="form-group  col-sm-12 col-lg-3">
                      <label for="pid"><b>Organisation</b></label>
                          <select name="srch_org_id" id="srch_org_id" class="form-control ">
                          <option value="">--All Organisation--</option>
                          <?php
                          $pq = "SELECT id,organisation FROM prj_organisation"; 
                          $pfq=mysqli_query($con,$pq); 
                          
                          while ($pgq = mysqli_fetch_object($pfq))
                                  { 
                              $selected = ( $pgq->id==$_GET['srch_org_id'] ? ' selected' : '' );
                              echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->organisation.'</option>';
                              // echo '<option value="'. $pgq->id . '">' . $pgq->organisation .'</option>';
                                  }
                          ?>
                      </select>
                    </div>
                    
                    <!-- <div class="form-group  col-sm-12 col-lg-4">
                      <label for="pid"><b>Project</b></label>
                          <select name="prj_id" id="prj_id" class="form-control ">
                          <option value="">--Select Project--</option>
                          <?php
                          $qry3 = "SELECT id,pname FROM prj_project"; 
                          $prj2=mysqli_query($con,$qry3); 
                          
                          while ($prj = mysqli_fetch_object($prj2))
                                  { 
                              $selected = ( $prj->id==$_GET['prj_id'] ? ' selected' : '' );
                              echo '<option value="'.$prj->id.'"'.$selected.'>'.$prj->pname.'</option>';
                              // echo '<option value="'. $sup->id . '">' . $pgq->organisation .'</option>';
                                  }
                          ?>
                      </select>
                    </div> -->
                    <!-- <div class="form-group  col-sm-12 col-lg-4">
                      <label for="pid"><b>Sub Project</b></label>
                          <select name="sub_id" id="sub_id" class="form-control ">
                          <option value="">--Select Sub Project--</option>
                          <?php
                          $sub = "SELECT id,spname FROM prj_subproject"; 
                          $sub2=mysqli_query($con,$sub); 
                          
                          while ($subprj = mysqli_fetch_object($sub2))
                                  { 
                              $selected = ( $subprj->id==$_GET['sub_id'] ? ' selected' : '' );
                              echo '<option value="'.$subprj->id.'"'.$selected.'>'.$subprj->spname.'</option>';
                                  }
                          ?>
                      </select>
                    </div> -->
                  
                  <div class="form-group col-sm-12 col-lg-3">
                 
                    <label for="pid"><b>From Date</b></label>
                    <div class='input-group date' id='datepicker1'>
                    <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                  
                  </div>
                  <div class="form-group col-sm-12 col-lg-3">
                  
                  <label for="pid"><b>To Date</b></label>
                    <div class='input-group date' id='datepicker2'>
                    <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                
                  </div>
                  <!-- <div class="form-group  col-sm-12 col-lg-2">
                      <label for="pid"><b>Department</b></label>
                          <select name="dept_id" id="dept_id" class="form-control ">
                          <option value="">--Select Siupplier--</option>
                          <?php
                          $su = "SELECT id,supplier_name FROM prj_supplier"; 
                          $su2=mysqli_query($con,$su); 
                          
                          while ($sup = mysqli_fetch_object($su2))
                                  { 
                              $selected = ( $sup->id==$_GET['dept_id'] ? ' selected' : '' );
                              echo '<option value="'.$sup->id.'"'.$selected.'>'.$sup->supplier_name.'</option>';
                                  }
                          ?>
                      </select>
                    </div> -->
                  <div class="col-sm-12 col-lg-2">
                  <input type="submit" id="srcbtn" value="Search" class="btn btn-success" style="margin-top: 20px;">
                  </div>
                  <div class="col-sm-12 col-lg-1">
                    <a href="outgoing_payment_register_report.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                  </div>
                </form>
              </div>
          <!-- /.col-lg-12 -->
        </div>
        
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 40px;">
              <?php 
                          if(isset($_GET['srch_org_id'])){ 

                              $status = $_GET['status'];
                              $emid = $_GET['srch_org_id'];
                              $dept_id = $_GET['dept_id'];
                              $prj_id = $_GET['prj_id'];
                              $sub_id = $_GET['sub_id'];
                              $date_1 = $_GET['date1'];
                              $date_2 = $_GET['date2']; 
                              $edt = date('Y-m-d');
                              $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));
                      ?>    

                      <form method="post" class="form-inline" action="outgoing_register_pdfdownload.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&dept_id=<?php echo $dept_id ?>&prj_id=<?php echo $prj_id ?>&sub_id=<?php echo $sub_id ?>"> 
                          <input type="hidden" id="type" value="#tab-primary-1" name="type">
                          <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                      </form>
                      <form method="post" class="form-inline" action="outgoing_register_excelexport.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&dept_id=<?php echo $dept_id ?>&prj_id=<?php echo $prj_id ?>&sub_id=<?php echo $sub_id ?>"> 
                          <input type="hidden" id="type2" value="#tab-primary-1" name="type2">
                          <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                      </form>
                  <?php } ?>  
              </div>

              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped table-bordered" id="bnkaccs">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>TXN DATE</th>
                        <th>DESCRIPTION</th>
                        <th>REF NO./CHEQUE NO.</th>
                        <th>DEBIT</th>
                        <th>TRASACTION TYPE</th>
                        <th>Request For</th>
                        <th>PROJECT NAME</th>
                        <th>SUBPROJECT NAME</th>
                        <th>DEPARTMENT/CLIENT</th>
                        <th>Reason Of Payment</th>
                        <th>Approved By</th>
                        <th>COMPANY NAME</th>
                        <th>Bank NAME</th>
                        <th>ACCOUNT NUMBER</th>
                        
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                      
                      $srch_org_id = $_GET['srch_org_id'];
                      $dept_id = $_GET['dept_id'];
                      $prj_id = $_GET['prj_id'];
                      $sub_id = $_GET['sub_id'];
                      $status = $_GET['status'];
                      //echo $sup_id;exit;
                      $date1 = date("Y-m-d", strtotime($_GET['date1']));
                      $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                      $edt = date('Y-m-d');
                      $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));


                      if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                        //echo "hii";exit;
                        $date1=$_GET['date1'];
                        $date2=$_GET['date2'];
                      }else{
                        $date1=$bf1year;
                        $date2=$edt;	
                      }
                      $dtstmt="AND DATE(y.transac_dt) BETWEEN '$date1' AND '$date2'";

                      if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
                        $srch_org_id=$_GET['srch_org_id'];
                        $orgstmt="AND x.orgnsn_name=".$srch_org_id."";
                      }else $orgstmt="AND 1=1";
                      
                      if(isset($_GET['dept_id']) && $_GET['dept_id']!=''){
                        $dept_id=$_GET['dept_id'];
                        $suphead="AND c.party_name=".$dept_id."";
                      }else $suphead="AND 1=1";
                      
                      if(isset($_GET['prj_id']) && $_GET['prj_id']!=''){
                        $prj_id=$_GET['prj_id'];
                        $projectsearch="AND e.id=".$prj_id."";
                      }else $projectsearch="AND 1=1";

                      if(isset($_GET['sub_id']) && $_GET['sub_id']!=''){
                        $sub_id=$_GET['sub_id'];
                        $subprj="AND c.sub_prj=$sub_id";
                      }else $subprj="AND 1=1";
                      
                      
                      $result = mysqli_query($con, "SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.*,Org.organisation,bnk.accnm,bnk.accntnum FROM `fin_payment_entry` x
                      LEFT JOIN fin_banking_imports y ON x.bnkimprt_id = y.id
                      LEFT JOIN fin_statement_preview z ON x.statement_id = z.id
                      LEFT JOIN prj_organisation Org ON x.orgnsn_name = Org.id
                      LEFT JOIN fin_bankaccount bnk ON x.bankacc_id = bnk.id
                      WHERE x.`pay_approval_stat`='2' AND z.`status`='1' AND x.`trnsc_type`='Debit'
                      $orgstmt $dtstmt
                      ORDER BY y.`transac_dt` ASC");
                      
                      
                        
                     $i=1;
                     while($fth=mysqli_fetch_object($result))
                     {      
                     ?>             
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fth->transac_dt; ?></td>
                        <td><?php echo $fth->payee_name; ?></td>
                        <td><?php echo $fth->reference; ?></td>
                        <td><?php echo $fth->transac_amt; ?></td>
                        <td><?php echo $fth->transac_type; ?></td>
                        <td><?php echo $fth->trnscto; ?></td>
                        <?php 
                          if ($fth->trnscto == "Supplier") {
                            $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname,a.spname FROM `fin_payment_entry_supplier` x, `prj_supplier` y, `prj_project` z,prj_subproject a WHERE x.`suplrnm`=y.`id` AND x.`prj_name`=z.`id` AND x.`payent_id`='$fth->payentid' AND x.`subprj_nm`= a.`id`");
                            $fthsplr = mysqli_fetch_object($splrqr);
                            $cre_to = $fthsplr->supplier_name;
                            $prjname = $fthsplr->pname;
                            $subprjname=$fthsplr->spname;
                          }
                          elseif ($fth->trnscto == "Vendor") {
                            $vnqr =  mysqli_query($con, "SELECT x.*,y.vendor_name,z.pname,a.spname FROM `fin_payment_entry_vendor` x, `prj_vendor` y, `prj_project` z,prj_subproject a WHERE x.`vndrnm`=y.`id` AND x.`prjct_name`=z.`id` AND x.`payent_id`='$fth->payentid' AND x.`subprjct_nm`= a.`id`");
                            $fthvndrs = mysqli_fetch_object($vnqr);
                            $cre_to = $fthvndrs->vendor_name;
                            $prjname = $fthvndrs->pname;
                            $subprjname=$fthvndrs->spname;
                          }
                          elseif ($fth->trnscto == "Bank Transfer") {
                            $vnqr =  mysqli_query($con, "SELECT x.*, y.bnkname FROM `fin_payment_entry_lc` x, `fin_bank` y WHERE x.`bnkaccnt`=y.`id`  AND x.`payent_id`='$fth->payentid' ");

                            $fthvndrs = mysqli_fetch_object($vnqr);
                            $cre_to = $fthvndrs->bnkname;
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }
                          elseif ($fth->trnscto == "LC Processing") {
                            $vnqr =  mysqli_query($con, "SELECT x.*, y.supplier_name FROM `fin_payment_entry_bank_trans` x, `prj_supplier` y WHERE x.`client_id`=y.`id`  AND x.`payent_id`='$fth->payentid' ");
                            $fthvndrs = mysqli_fetch_object($vnqr);
                            $cre_to = $fthvndrs->supplier_name;
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }
                          elseif ($fth->trnscto == "Loan Advance") {
                            $vnqr =  mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payment_entry_loan_adv` x, `mstr_emp` y WHERE x.`fullname_id`=y.`id`  AND x.`payent_id`='$fth->payentid' ");
                            $fthvndrs = mysqli_fetch_object($vnqr);
                            $cre_to = $fthvndrs->fullname;
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }
                          elseif ($fth->trnscto == "Transporter") {
                            $vnqr =  mysqli_query($con, "SELECT x.*,y.transport_name,z.pname,a.spname FROM `fin_payment_entry_transporter` x, `prj_transport` y, `prj_project` z,prj_subproject a WHERE x.`trnsprtrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payent_id`='$fth->payentid' AND x.`subprjnm`= a.`id`");
                            $fthvndrs = mysqli_fetch_object($vnqr);
                            $cre_to = $fthvndrs->transport_name;
                            $prjname = $fthvndrs->pname;
                            $subprjname=$fthvndrs->spname;

                          }
                          elseif ($fth->trnscto == "GST") {
                            $cre_to = "Not Available";
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }elseif ($fth->trnscto == "Withdraw") {
                            $cre_to = "Not Available";
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }
                          elseif ($fth->trnscto == "Collection") {
                            $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_entry_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`clientnm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payent_id`='$fth->payentid'");
                            $fthcln = mysqli_fetch_object($clnqr);
                            $cre_to = $fthcln->companynm;
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }
                          elseif ($fth->trnscto == "Rent") {
                          $rentprtqr = mysqli_query($con, "SELECT x.*,y.supplier_name, z.pname, a.spname FROM `fin_payment_entry_rent` x, `prj_project` z, `prj_subproject` a,`prj_supplier` y  WHERE  x.`prjct`= z.`id` AND x.`sub_prj`= a.`id` AND x.`client`= y.`id` AND x.`payent_id`='$fth->payentid'");
                          
                            $fthtrns = mysqli_fetch_object($rentprtqr);
                            $cre_to = $fthtrns->supplier_name;
                            $prjname = $fthtrns->pname;
                            $subprjname=$fthtrns->spname;
                          }
                          elseif ($fth->trnscto == "Others") {
                            
                          $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_entry_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhd`=y.`id` AND x.`payent_id`='$fth->payentid'");

                          $fthothr = mysqli_fetch_object($othrqr);
                              if ($fthothr->prtclr != 0) {
                                $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                                $res = mysqli_fetch_object($sql);
                                $lnkwith=$res->lnkwith;
                                $col_nm=$res->col_nm;
                                $prclrid = $fthothr->prtclr;
                                $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                                $fthprtclr = mysqli_fetch_object($gtprtclr);
                            $cre_to = $fthprtclr->$col_nm;
                              }
                            else {
                              $cre_to = "Not Available";
                              $prjname = "Not Available";
                              $subprjname="Not Available";
                            }
                            $prjname = $fthothr->pname ? $fthothr->pname : "Not Available";
                            $subprjname="Not Available";
                          }else{
                            $cre_to = "Not Available";
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }
                        ?>
                        <td> <?php echo $prjname; ?></td>
                        <td><?php echo $subprjname; ?></td>
                        <td><?php echo $cre_to; ?></td>
                        <td><?php echo $fth->dscrptn; ?></td>
                        <?php
                        $sql1=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fth->frst_apprv' and status='1'");
                        $sql2=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fth->sec_apprv' and status='1'");
                        $approver_1=mysqli_fetch_object($sql1);
                        $approver_2=mysqli_fetch_object($sql2);
                        ?>
                        <td>
                        <?php
                        if($fth->frst_apprv != 0 && $fth->sec_apprv == 0 ){
                            echo $approver_1->fullname;
                        }elseif($fth->frst_apprv != 0 && $fth->sec_apprv != 0){
                            echo $approver_2->fullname;
                        }else{
                            echo "Not Yet Approved";
                        }
                        ?>
                        </td>
                        <td><?php echo $fth->organisation; ?></td>
                        <td><?php echo $fth->accnm; ?></td>
                        <td><?php echo $fth->accntnum; ?></td>
                       
          
                        </tr>
               <?php  $i++;}  ?>
                    
                    </tbody>
                  </table>
                </div>
                <!-- /.table-responsive -->
              </div>
              <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
          </div>
        <!-- //Body Ends Here -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->
  <?php require_once('../footer.php'); ?>
  </div>
  <!-- /#wrapper -->

  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>

  <!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>

  </body>
</html>
