<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Expenses : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png"/>
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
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




  <!-- JS CHECK on submit starts ###### -->
  <script>
// Form Validation
$(document).ready(function(){
          
    $("#updatesbmt").click(function()
    {
    var empnm = $("#orgnstn").val();    
    // Checking for Blank Fields.
    if( empnm ==''){ 
    $('#orgnstn').css("border","2px solid red");
    alert("Choose Organisation");
    $('#orgnstn').focus();
    return false;
    }
    
    });
});

</script>

  <!-- JS CHECK on submit ends ##### -->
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
					    <h4 class="page-header">View Details</h4>
						
                    </div><!-- 
                    <?php //if(isset($msg)) { echo $msg; } ?> -->
                </div>   

            <?php    $id=$_GET['id'];
            // echo "$id";

          $query = mysqli_query($con,"select x.*, b.pname from `exp_journal_entry` x, `prj_project` b where x.project=b.id AND x.id='$id'");
          $fetch = mysqli_fetch_object($query); ?>
                <!-- /.row -->
                <div class="row">
                  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <span style="float:right;">
                    <?php if(isset($msg)){ ?>
                       <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                     <?php }else{ ?>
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
                              $dept_head=$mstrdata->dept_head;
                              if($emp_type=='0'){ echo "Site Employee"; }else{ echo "Office Employee"; } ?>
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
                        <div class="col-lg-6">
                            <div class="form-group">
                               <label>Status :  </label>
          <?php       
                         if($fetch->apprvl_stg=='1'){
                         echo '<b>Pending</b>(Project Coordinator)'; 
                         }else if($fetch->apprvl_stg=='2' && $fetch->finl_aprvl=='0')
                         {
                             echo '<b>Pending</b>(Department Head)';
                         }else if($fetch->apprvl_stg=='3' && $fetch->finl_aprvl=='0')
                          {
                               echo "<b>Pending</b>(Commercial Department)";
                         }else if($fetch->apprvl_stg=='4' && $fetch->finl_aprvl=='0')
                         {
                            echo "<b>Pending</b>(Finance Department)";
                         }else if($fetch->finl_aprvl=='1'){
                          echo "<b>Approved</b>";  
                         }  ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                               <label> Organisation : </label>
                              <?php   if($fetch->organisation==''){
                                echo "NA";
                              }else{
                              $orgnm=mysqli_query($con,"select * from prj_organisation where `status`='1' and id='$fetch->organisation'");
                              $orgdetl=mysqli_fetch_object($orgnm);
                              echo $orgdetl->organisation;
                              }     ?>
                            </div>
                        </div>
                    </div>
                    </div>
                    <legend><h5><b>Expense Info:-</b></h5></legend>
                    <table class="table table-bordered">
                        
                        <tr>    
                          <th><label>Expense Reasons :</label></th>
                          <th><label>Reason Sub Category :</label></th>
                          <th><label>Amount : </label></th>
                          <th><label>Attachment :</label></th>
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
                        <td>
                          <?php if($expendituredata->attachment!=''){ ?> <a href="dwnload_file.php?download_file=<?php echo $expendituredata->attachment; ?>"><?php  echo $expendituredata->attachment; ?></a>
                          <?php }else{
                            echo "NA";
                          } ?>
                        </td>
                      </tr>
                      <?php } ?>
                      <tr>
                        <th colspan="2"> <?php echo "Total Amount" ?></th> 
                        <th colspan="2"> &#x20B9; <?php echo $fetch->total_amount; ?></td>
                      </tr>
                      </table>

<legend><h5><b>Modification Details : </b></h5></legend>

<table class="table table-bordered">
                <thead>
                      <tr>
                        <th>Designation</th>
                        <th>Modify By</th>
                        <th>Expense Reason</th>
                        <th>Reason Sub Category</th>
                        <th>Amount</th>
                        <th>Total Amount</th>
                        <th>Modify On</th>
                      </tr>
                      </thead>
                      <tbody>
                    <?php
                      $hstry_details=mysqli_query($con,"select * from exp_jrnl_hstry where journal_id='$id'");
                      $cnthsty=mysqli_num_rows($hstry_details);
                      if($cnthsty!=0){ 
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
                       // echo $column.$appenddata->lnkwith.$hstydata->expense_reasons_subgroup;
                        if($appenddata->sub_rsn==0){ 
                          echo "<li> NA </li>";
                           }else{
                        $subqry=mysqli_query($con,"select $column  from $appenddata->lnkwith where id='$appenddata->sub_rsn'");

                       $submitdt=mysqli_fetch_object($subqry);  
                         echo "<li>" .$submitdt->$column."</li>"; ?>
                        <?php    } } ?>
                    </td>
                    <td><?php 
                          $hstry_append=mysqli_query($con,"select x.*,y.* from exp_journal_append_hstry x,fin_grouping_subtype y where x.jid='$id' and x.jrnl_hsty_id='$hstydata->id' and  x.rsn=y.id");
                         while($appenddata=mysqli_fetch_object($hstry_append)){
                          echo "<li>".$appenddata->amnt."</li>";
                        }
                        ?>          
                    </td>
                    <td><?php echo $hstydata->total_amount; ?></td>
                    <td><?php echo $hstydata->updt_on; ?></td>
                  </tr>
<?php } }else{ ?>
                  <tr>
                        <td colspan="7" align='center'><b>No Modification Made Yet !!!</b></td>
                      </tr>

<?php 
}
?>
</tbody>
</table>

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
        <!-- #################################################### -->
        <script type="text/javascript">
             
        </script>
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
    </body>
</html>
