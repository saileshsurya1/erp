<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['updatesbmt'])) // Add query      
{
   $id = $_GET['id'];
   $jrnlid= $id;
   $modify_by=$_SESSION['ERP_SESS_ID'];
   $dt = date('d-m-y H-i-s'); 
   $designation= mysqli_real_escape_string($con, $_POST['designation']);
   $totlamnt= mysqli_real_escape_string($con, $_POST['total_amount']);
   $expjrnlexpndtre=mysqli_query($con,"select expense_reasons from exp_journal_expenditure where journal_id='$jrnlid'"); 
   $countexpndtre=mysqli_num_rows($expjrnlexpndtre); 
   $rsn=0;


    for($i = 0; $i < $countexpndtre; $i++)
    {
      $expresrsn=  mysqli_real_escape_string($con, $_POST['expresi'][$i]); //1 //3
      $expjrnlexpndtre1=mysqli_query($con,"select expense_reasons from exp_journal_expenditure where journal_id='$jrnlid' AND expense_reasons = '$expresrsn'");
      $cnt=mysqli_num_rows($expjrnlexpndtre1);
      if($cnt==1)
      {
          $dta1=mysqli_fetch_object($expjrnlexpndtre1);
          $ftx = $dta1->expense_reasons;
           if($ftx!=$expresrsn)
           {
             $rsn=1;
           }
      }
    }

//////////////////// NEW SPACE CODE///////////////////
$totlamnt= mysqli_real_escape_string($con, $_POST['total_amount']);
   $appendentry=mysqli_query($con,"insert into exp_jrnl_hstry(`journal_id`,`total_amount`,`modify_by`,`designation`,`updt_on`) values ('$jrnlid','$totlamnt','$modify_by','$designation','$dt')");

   $last_id = mysqli_insert_id($con);
   $cntamount=count($_POST['amount']);
       //echo "<br><br>$last_id";
    if($rsn==1)
    {
      for($i = 0; $i < $cntamount; $i++)
      {
        // new data after modification
        $amount1=  mysqli_real_escape_string($con, $_POST['amount'][$i]);
        $expres1=  mysqli_real_escape_string($con, $_POST['expres'][$i]);
        $attach1=  mysqli_real_escape_string($con, $_POST['attach'][$i]);
        $resn=mysqli_query($con,"select id FROM `fin_grouping_subtype`  where `status`='1' and subtypenm='$expres1'");   // bring reason id from reason name

        $resnid=mysqli_fetch_object($resn);
        $appendentry=mysqli_query($con,"insert into exp_journal_append_hstry(`jid`,`jrnl_hsty_id`,`amnt`,`rsn`) values ('$jrnlid','$last_id','$amount1','$resnid->id')");
        $amntupdt=mysqli_query($con,"delete from exp_journal_expenditure where `journal_id`='$jrnlid'");

        $amntupdt=mysqli_query($con,"insert into exp_journal_expenditure(`journal_id`,`amount`,`expense_reasons`,`attachment`) values ('$jrnlid','$last_id','$amount1','$resnid->id')");
      }
    }else{
      for($i = 0; $i < $cntamount; $i++)
      {
      // new data after modification
      $amount1=  mysqli_real_escape_string($con, $_POST['amount'][$i]);
      $expres1=  mysqli_real_escape_string($con, $_POST['expres'][$i]);
      $attach1=  mysqli_real_escape_string($con, $_POST['attach'][$i]);
      $resn=mysqli_query($con,"select id FROM `fin_grouping_subtype`  where `status`='1' and subtypenm='$expres1'");   // bring reason id from reason name 

      $resnid=mysqli_fetch_object($resn);
      $appendentry=mysqli_query($con,"insert into exp_journal_append_hstry(`jid`,`jrnl_hsty_id`,`amnt`,`rsn`) values ('$jrnlid','$last_id','$amount1','$resnid->id')");
      $amntupdt=mysqli_query($con,"update exp_journal_expenditure set `amount`='$amount1' where expense_reasons='$resnid->id' and `attachment`='$attach1' and journal_id='$jrnlid'"); // update amount in exp_journal_expenditure     
      }
    } 

      $amntupdt=mysqli_query($con,"update `exp_journal_entry` set `total_amount`='$totlamnt' where id='$jrnlid'");          //exp_journal_entry   amount update
  //    -----------------      ----------- put here -------           ----------------------          --------------------------------------------------------------
      $sessionid=$_SESSION['ERP_SESS_ID'];
      $mainchk=mysqli_query($con,"SELECT * FROM `exp_journal_entry` WHERE `status`='1'  and id='$id'");
      $data=mysqli_fetch_object($mainchk);
      $approv=$data->apprvl_stg;
      $expfordetail=mysqli_query($con,"select * from mstr_emp_type where emp_id='$data->employee_name'");
      $mstrdata=mysqli_fetch_object($expfordetail);
      $emp_type=$mstrdata->emp_type; 
      $prj_co=$mstrdata->prj_co;
      $dept_head=$mstrdata->dept_head;
      if($approv==1 && $sessionid==$prj_co)
      {
        $prjco=1;
        $sql=mysqli_query($con,"select * from exp_journal_approval where journal_id='$id' and `pro_co_status`='0'");
        $cnt=mysqli_num_rows($sql);
        if($cnt==1)
        {
          $sqlupdt=mysqli_query($con,"update exp_journal_approval set `pro_co_status`='1' where journal_id='$id' and `pro_co_status`='0'");
          $jrnlupdt=mysqli_query($con,"update exp_journal_entry set apprvl_stg='2' where `status`='1'  and id='$id'");
        }
      }else if($approv==2 && $sessionid==$dept_head)
      {
        $depthead=1;
        $sql=mysqli_query($con,"select * from exp_journal_approval where journal_id='$id' and `pro_co_status`='1' and `depthd_status`='0'");
        $cnt=mysqli_num_rows($sql);
        if($cnt==1){
          $sqlupdt=mysqli_query($con,"update exp_journal_approval set `depthd_status`='1' where journal_id='$id' and `pro_co_status`='1' and `depthd_status`='0'");
          $jrnlupdt=mysqli_query($con,"update exp_journal_entry set apprvl_stg='3' where `status`='1'  and id='$id'");
        }
      }else if($approv==3)
      {
        $comm=1;
        $sql=mysqli_query($con,"select * from exp_journal_approval where journal_id='$id'  and `pro_co_status`='1' and `depthd_status`='1' and `comm_status`='0'");
        $cnt=mysqli_num_rows($sql);
          if($cnt==1)
          {
            $sqlupdt=mysqli_query($con,"update exp_journal_approval set `comm_status`='1' where journal_id='$id' and `pro_co_status`='1' and `depthd_status`='1' and `comm_status`='0'");
            $jrnlupdt=mysqli_query($con,"update exp_journal_entry set apprvl_stg='4' where `status`='1'  and id='$id'");
          }
      }else
      {
        $fin=1;
        $sql=mysqli_query($con,"select * from exp_journal_approval where journal_id='$id'  and `pro_co_status`='1' and `depthd_status`='1' and `comm_status`='1' and `fin_status`='0'");
        $cnt=mysqli_num_rows($sql);
        if($cnt==1)
        {
          $sqlupdt=mysqli_query($con,"update exp_journal_approval set `fin_status`='1' where journal_id='$id'   and `pro_co_status`='1' and `depthd_status`='1' and `comm_status`='1' and `fin_status`='0' ");
          $jrnlupdt=mysqli_query($con,"update exp_journal_entry set finl_aprvl='1' where  `status`='1'  and id='$id'");
        }
      }
      $msg=" Journal Expense modified ";
}
?>


<!--  Approval  without modifications -->
<?php
if(isset($_GET['id']) && isset($_GET['sessionid'])) 
{
  $id=$_GET['id'];
  $sid=$_GET['sessionid'];
  $mainchk=mysqli_query($con,"SELECT * FROM `exp_journal_entry` WHERE `status`='1'  and id='$id'");
  $data=mysqli_fetch_object($mainchk);
  $approv=$data->apprvl_stg;

  $commid = array("330");
  $finid = array("329");
  $dt = date('d-m-y H-i-s');

  $expfordetail=mysqli_query($con,"select * from mstr_emp_type where emp_id='$data->employee_name'");
  $mstrdata=mysqli_fetch_object($expfordetail);
  $emp_type=$mstrdata->emp_type; 
  $prj_co=$mstrdata->prj_co;
  $dept_head=$mstrdata->dept_head;
  $modify_by=$_SESSION['ERP_SESS_ID'];
  if($approv==1 && $sid==$prj_co)
  {
    $test=1;
    $designation="Project Coordinator";
    $sql=mysqli_query($con,"select * from exp_journal_approval where journal_id='$id'  and `pro_co_status`='0'");
    $cnt=mysqli_num_rows($sql);
    if($cnt==1)
    {
      $sqlupdt=mysqli_query($con,"update exp_journal_approval set `pro_co_status`='1' where journal_id='$id' ");
      $jrnlupdt=mysqli_query($con,"update exp_journal_entry set apprvl_stg='2' where `status`='1'  and id='$id'");
    }
  }else if($approv==2 && $sid==$dept_head)
  {
   $test=2;
   $designation="Department head";
  $sql=mysqli_query($con,"select * from exp_journal_approval where journal_id='$id' and `pro_co_status`='1' and `depthd_status`='0'");
  $cnt=mysqli_num_rows($sql);
  if($cnt==1){
    $sqlupdt=mysqli_query($con,"update exp_journal_approval set `depthd_status`='1' where journal_id='$id' and `pro_co_status`='1'");
    $jrnlupdt=mysqli_query($con,"update exp_journal_entry set apprvl_stg='3' where `status`='1'  and id='$id'");
  }
  }else if($approv==3)
  {
   $test=3;
   $designation="Commercial Department";
    $sql=mysqli_query($con,"select * from exp_journal_approval where journal_id='$id' and `pro_co_status`='1' and `depthd_status`='1' and `comm_status`='0'");
    $cnt=mysqli_num_rows($sql);
    if($cnt==1)
    {
      $sqlupdt=mysqli_query($con,"update exp_journal_approval set `comm_status`='1' where journal_id='$id' and `pro_co_status`='1' and `depthd_status`='1' and `comm_status`='0'");
      $jrnlupdt=mysqli_query($con,"update exp_journal_entry set apprvl_stg='4' where `status`='1'  and id='$id'");
    }
  }else
  {   $test=4;
    $designation="Finance Department";
    $sql=mysqli_query($con,"select * from exp_journal_approval where journal_id='$id' and `pro_co_status`='1' and `depthd_status`='1' and `comm_status`='1' and `fin_status`='0'");
    $cnt=mysqli_num_rows($sql);
    if($cnt==1)
    {
      $sqlupdt=mysqli_query($con,"update exp_journal_approval set `fin_status`='1' where journal_id='$id'  and `pro_co_status`='1' and `depthd_status`='1' and `comm_status`='1' and `fin_status`='0' ");
      $jrnlupdt=mysqli_query($con,"update exp_journal_entry set finl_aprvl='1' where  `status`='1'  and id='$id'");
    }
  }

  
  $msg="Journal expense approved.";
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Expenses : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png"/>
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script type="text/javascript">
    function calc() {
   //   alert("boom");
      var totalsum= 0;
      $(".sum").each(function() 
      {
        totalsum += +$(this).val();
      });
      $("#total_amount").val(totalsum);
    }
  </script>
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
					    <h4 class="page-header">View Details</h4>
						
                    </div><!-- 
                    <?php //if(isset($msg)) { echo $msg; } ?> -->
                </div>   

            <?php    $id=$_GET['id'];
            // echo "$id";

          $query = mysqli_query($con,"select x.*, b.pname from `exp_journal_entry` x, `prj_project` b where x.project=b.id AND x.id='$id'");

          $fetch = mysqli_fetch_object($query);
          ?>
                <!-- /.row -->
                <div class="row">
                  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <span style="float:right;">
                    <?php if(isset($msg)) {  ?>
                       <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                     <?php }else{?>
                      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                    <?php } ?>
                   </span>    
					<div class="col-lg-12">
             <legend><h5><b>Basic Info:-</b></h5></legend>
              <div class="panel-body">
                <div class="table-responsive">
                   <div class="col-lg-12">
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Reference No. : </label>
                            <?php echo $fetch->ref_no; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Created On. : </label>
                            <?php echo $fetch->created_on; ?>
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Entered by : </label>
                       <?php     
                        $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$fetch->entered_by'");
                        $fetchqwerty=mysqli_fetch_object($sqlqwerty);   ?>
                            <?php echo "$fetchqwerty->fullname"; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                               <label>Entered By Empcode : </label>
                                <?php if($fetch->entered_by_empcode=='0'){ echo "NA";}else{ echo "$fetch->entered_by_empcode";} ?>
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Expense For :  </label>
                           <?php     
                        $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$fetch->employee_name'");
                        $fetchqwerty=mysqli_fetch_object($sqlqwerty);   ?>
                            <?php echo "$fetchqwerty->fullname"; ?>
                         
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                             <label>Expense For Employee Code : </label>
                             <?php if($fetch->enteredfor_empcode=='0'){ echo "NA";}else{ echo "$fetch->enteredfor_empcode";} ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                             <label>Employee Type :  </label>
                    <?php     $expfordetail=mysqli_query($con,"select * from mstr_emp_type where emp_id='$fetch->employee_name'"); 
                              $mstrdata=mysqli_fetch_object($expfordetail);
                              $emp_type=$mstrdata->emp_type; 
                              $prj_co=$mstrdata->prj_co;
                              $dept_head=$mstrdata->dept_head; ?>
                             <?php if($emp_type=='0'){ echo "Office Employee"; }else{ echo "Site Employee"; } ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Project Coordinator:  </label>
                           <?php     
                            if($prj_co!=0){
                          $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$prj_co'");
                        $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                          echo "$fetchqwerty->fullname";
                        }else{
                          echo "NA";
                        }  ?>
                         
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                             <label>Department Head :  </label>
                       <?php    
                       if($dept_head!=0){ 
                              $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$dept_head'");
                              $fetchqwerty=mysqli_fetch_object($sqlqwerty);   
                               echo "$fetchqwerty->fullname";
                              }else{
                                echo "NA";
                              }  ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Project name : </label>
                           <?php echo $fetch->pname; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                              <label>  Sub Project Name :  </label>
                              <?php  $subprojectid=$fetch->subproject;
                                      if($subprojectid==0){ ?>
                                        <td> <?php echo "NA"; ?></td>
                                    <?php       } else{
                                 $sqlsubprojnm=mysqli_query($con,"select spname from `prj_subproject` where id=$subprojectid");
                                 $fetchsubprojnm=mysqli_fetch_object($sqlsubprojnm);
                                 ?>
                                <?php echo $fetchsubprojnm->spname; ?> 
                                <?php } ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                               <label>Bill Milestone :  </label>
                                <?php
                               $billmilestoneid=$fetch->billing_milestone;
                               if($billmilestoneid==0){ ?>
                                  <?php echo "NA"; ?>
                     <?php       }else{  
                               $sqlbill=mysqli_query($con,"select sub_bms from `prj_sub_bms` where id=$billmilestoneid");
                               $fetchbillmilestone=mysqli_fetch_object($sqlbill); ?>
                              <?php echo $fetchbillmilestone->sub_bms; ?>
                              <?php } ?>
                            </div>
                        </div>
                    </div>
                    </div>
                    <legend><h5><b>Expense Info:-</b></h5></legend>
                    <table class="table table-bordered">
                      <thead>
                        
                        <tr>    
                          <th><label>Expense Reasons :</label></th>
                          <th><label>Expense Sub Reasons :</label></th>
                          <th><label>Amount : </label></th>
                          <th colspan="3"><label>Attachment :</label></th>
                        </tr>
                        <?php
                        $jrnlid=$fetch->id;                      
                        $expenditure = mysqli_query($con,"select x.*,y.* from exp_journal_expenditure x ,fin_grouping_subtype y where journal_id='$jrnlid' and y.id=x.expense_reasons ORDER BY x.id ");
                        while($expendituredata = mysqli_fetch_object($expenditure)) {  ?>
                      <tr>
                        <?php
                        $column=$expendituredata->col_nm;
                        if($expendituredata->expense_reasons_subgroup==0){
                          $subrsn='NA';
                        }else{
                          $subqry=mysqli_query($con,"select $column  from $expendituredata->lnkwith where id='$expendituredata->expense_reasons_subgroup'");
                          $submitdt=mysqli_fetch_object($subqry);
                          $subrsn=$submitdt->$column;
                        }
                        ?>
                        <td> <?php echo $expendituredata->subtypenm; ?></td>
                        <td><?php echo $subrsn; ?></td>
                        <td>&#x20B9; <?php  echo $expendituredata->amount; ?></td>
                        <td colspan="3">
                          <?php if($expendituredata->attachment!=''){ ?> <a href="dwnload_file.php?download_file=<?php echo $expendituredata->attachment; ?>"><?php  echo $expendituredata->attachment; ?><b> (Click to download)</b></a>
                          <?php }else{
                            echo "NO ATTACHMENT FOUND";
                          } ?>
                        </td>
                      </tr>
                      <?php } ?>
                      <tr>
                        <td>&nbsp;</td>
                        <td> <?php echo "Total Amount" ?></td> 
                        <td> &#x20B9; <?php echo $fetch->total_amount; ?></td> 
                        <td colspan="3">&nbsp;</td>
                      </tr>
                      <tr>
                        <th colspan="6">Modification Details :</th>
                      </tr>
                      <tr>
                        <th>Designation :</th>
                        <th>Modify By :</th>
                        <th>Reason :</th>
                        <th>Sub Reason :</th>
                        <th>Amount :</th>
                        <th>Total Amount :</th>
                      </tr>
<?php
  $hstry_details=mysqli_query($con,"select * from exp_jrnl_hstry where journal_id='$id'");
 // echo "select * from exp_jrnl_hstry where journal_id='$id'";
  $cnthsty=mysqli_num_rows($hstry_details);
 //echo "$cnthsty";
  if($cnthsty!=0){  ?>

    <?php 
  $hstry_details=mysqli_query($con,"select x.*,y.fullname from exp_jrnl_hstry x, mstr_emp y where x.journal_id='$id' and x.modify_by=y.id");
  
  while($hstydata=mysqli_fetch_object($hstry_details)){
    ?>
                 <tr>
                    <td><?php echo $hstydata->designation; ?></td>
                    <td><?php echo $hstydata->fullname; ?></td>
<?php
                   $hstry_append=mysqli_query($con,"select x.*,y.* from exp_journal_append_hstry x,fin_grouping_subtype y where x.jid='$id' and x.jrnl_hsty_id='$hstydata->id' and  x.rsn=y.id");
                            ?>
                    <td><?php while($appenddata=mysqli_fetch_object($hstry_append)){ echo "<li>" .$appenddata->subtypenm."</li>"; } ?>
                      
                    </td>                  
                    <td>
                        <?php 
                        $hstry_append=mysqli_query($con,"select x.*,y.* from exp_journal_append_hstry x,fin_grouping_subtype y where x.jid='$id' and x.jrnl_hsty_id='$hstydata->id' and  x.rsn=y.id");
                       while($appenddata=mysqli_fetch_object($hstry_append)){          
                        $column=$appenddata->col_nm;
                        if($appenddata->sub_rsn==0){ 
                          echo "<li> NA </li>";
                           }else{
                        $subqry=mysqli_query($con,"select $column  from $appenddata->lnkwith where id='$expendituredata->expense_reasons_subgroup'");
                       $submitdt=mysqli_fetch_object($subqry);  
                         echo "<li>" .$submitdt->$column."</li>"; ?>
                        <?php    } } ?>
                    </td>
                    <td><?php 
                                $hstry_append=mysqli_query($con,"select x.*,y.* from exp_journal_append_hstry x,fin_grouping_subtype y where x.jid='$id' and x.jrnl_hsty_id='$hstydata->id' and  x.rsn=y.id");
                               while($appenddata=mysqli_fetch_object($hstry_append)){ 

                                echo "<li>".$appenddata->amnt."</li>";}?>          
                    </td>
                    <td><?php echo $hstydata->total_amount; ?></td>
                  </tr>
<?php } }else{ ?>
                  <tr>
                        <td colspan="6" align='center'><b>No Modification Made</b>  </td>
                      </tr>

<?php }
?>

<!-- only when approval needed ... !!! -->                      
<?php
$sessionid=$_SESSION['ERP_SESS_ID'];
$mainchk=mysqli_query($con,"SELECT * FROM `exp_journal_entry` WHERE `status`='1'  and id='$id'");
$data=mysqli_fetch_object($mainchk);
$approv=$data->apprvl_stg;
$commid = array("330");
$finid = array("329");
//echo "select * from exp_journal_approval where journal_id='$id' and `pro_co_status`='1' and `depthd_status`='1' and `comm_status`='0'";
if($approv==1 && $prj_co==$sessionid){
$test=1;

$sql=mysqli_query($con,"select * from exp_journal_approval where journal_id='$id' and `pro_co_status`='0'");
$cnt=mysqli_num_rows($sql);
}else if($approv==2 && $dept_head==$sessionid){
$test=2;
$sql=mysqli_query($con,"select * from exp_journal_approval where journal_id='$id' and `pro_co_status`='1' and `depthd_status`='0'");
$cnt=mysqli_num_rows($sql);
}else if($approv==3 && in_array($_SESSION['ERP_SESS_ID'], $commid)){
  $test=3;
$sql=mysqli_query($con,"select * from exp_journal_approval where journal_id='$id' and `pro_co_status`='1' and `depthd_status`='1' and `comm_status`='0'");
$cnt=mysqli_num_rows($sql);
}else  if($approv==4 && in_array($_SESSION['ERP_SESS_ID'], $finid)){
$test=4;
  $sql=mysqli_query($con,"select * from exp_journal_approval where journal_id='$id'  and `pro_co_status`='1' and `depthd_status`='1' and `comm_status`='1' and `fin_status`='0'");
  $cnt=mysqli_num_rows($sql);
}else{
  $cnt=0;
  $test=0;
}
  if($cnt==1){ ?>
 <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <th colspan='2'>
      <button id="track<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs"><strong>Modify</strong></button>
      <a href="viewjournalentry.php?id=<?php echo $id; ?>&sessionid=<?php echo $sessionid; ?>" onClick="return confirm('Are You Sure You Want to Approve?');"><button class="btn btn-success btn-xs"><strong>APPROVE</strong></button></a>
      <!-- <button id="strack<?php// echo $fetch->id; ?>" class="btn btn-primary btn-xs"><strong>SHOW ALL CHANGES MADE</strong></button> -->
    </th>
  </tr>
<script>
// This Script is Dynamic Hide/Show for "Tracking Report" Table.
$(document).ready(function(){
  $("#showtrack<?php echo $fetch->id; ?>").hide();
    $("#track<?php echo $fetch->id; ?>").click(function(){
        $("#showtrack<?php echo $fetch->id; ?>").show();
    });
    $("#ctrack<?php echo $fetch->id; ?>").click(function(){
        $("#showtrack<?php echo $fetch->id; ?>").hide();
    });
});
</script>
<tr  id="showtrack<?php echo $fetch->id; ?>">
  <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
    <!-- for designation   -->
    <?php 
    if($test=='1'){ ?>
     <input type="hidden" id="designation" name="designation" value="<?php echo "Project Coordinator";?>">
   <?php }else if($test=='2'){ ?>
    <input type="hidden" id="designation" name="designation" value="<?php echo "Department head"; ?>">
  <?php }else if($test=='3'){ ?>
    <input type="hidden" id="designation" name="designation" value="<?php echo "Commercial Department"; ?>">
  <?php }else if($test=='4'){ ?>
    <input type="hidden" id="designation" name="designation" value="<?php echo "Finance Department"; ?>">
  <?php } ?>
          <td colspan='12'>
          <table class="table table-striped" border='5' bordercolor="<?php echo $color; ?>">
          <tr>
              <th>#</th>
              <th><label>Expense Reasons :</label></th>
              <th><label>sub expense  Reasons :</label></th>
              <th><label>Amount : </label></th>
              <th><label>Attachment :</label></th>
          </tr>
        <?php
              $jrnlid=$fetch->id;
              $k=1;
//  select x.*,y.subtypenm from exp_journal_expenditure x ,fin_grouping_subtype y where journal_id='$jrnlid' and y.id=x.expense_reasons ORDER BY x.id
              $expenditure = mysqli_query($con,"select x.*,y.subtypenm from exp_journal_expenditure x ,fin_grouping_subtype y where journal_id='$jrnlid' and y.id=x.expense_reasons ORDER BY x.id ");
            while($expendituredata = mysqli_fetch_object($expenditure)) { 
        ?>  
          <tr> 
          <td><?php echo $k; ?></td> 
              <td>            
                  <input type="text" step="0.01" class="form-control" id="expres" name="expres[]" value="<?php echo $expendituredata->subtypenm; ?>" placeholder="Amount Expense for" readonly>
                  <input type="hidden" step="0.01" class="form-control" id="expresi" name="expresi[]" value="<?php echo $expendituredata->expense_reasons; ?>" placeholder="Amount Expense for" readonly>            
             </td>
             <td>            
                  <input type="text" step="0.01" class="form-control" id="expres" name="expres[]" value="<?php echo $expendituredata->subtypenm; ?>" placeholder="Amount Expense for" readonly>
                  <input type="hidden" step="0.01" class="form-control" id="expresi" name="expresi[]" value="<?php echo $expendituredata->expense_reasons; ?>" placeholder="Amount Expense for" readonly>            
             </td>
             <td>
                <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="number" step="0.01" class="form-control sum" id="amnt" name="amount[]" value="<?php echo $expendituredata->amount; ?>" placeholder="Amount Expense for " autocomplete="off" onkeyup="calc();" >
                  </div>
                </td>
             <td>
                  <input type="text" class="form-control" name="attach[]" id="attach" value="<?php echo $expendituredata->attachment; ?>" placeholder="attachment" readonly>
            </td>
        </tr>                      
<?php $k++; } ?>      
        <tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="updatesbmt" id="updatesbmt" value="SUBMIT AND APPROVE" class="btn btn-primary">            
          </td>
          <th>&nbsp;</th>
          <th>Total Amount
              <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                   <input type="text" class="form-control" name="total_amount" id="total_amount" placeholder="Total amount here"  value="<?php  if(isset($_GET['id'])) { echo $fetch->total_amount; } ?>" readonly>
              </div>
            </div>
          </th>
          <td><button id="ctrack<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></td>
        </tr>
      </form>
          </table> 
        </td>
        </tr>
<?php }   ?>
										          </thead> 
                                        <tbody>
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
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
    </body>
</html>
