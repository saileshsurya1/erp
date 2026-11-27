<?php 
      require_once('../../auth.php');
      require_once('../../config.php');
       date_default_timezone_set("Asia/Kolkata");
      require_once('../../new_header.php');
 ?>  
 <?php
  //FOR COUNTING.....
     $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';
     $all= $total_results;
  ?>



  <?php
    if (isset($_POST['updateemi'])) {//------check the Submit Event.
          //--------Loop Starts here.
          if(!empty($_POST['update'])){//---- Check for checked data.
                  for ($i=0; $i < count($_REQUEST['update']) ; $i++) {//------loop for checked data
                              $id=$_REQUEST['update'][$i];
                              $amount=$_REQUEST['amount'][$i];
                              $check=1;      //status for payment pass.    
                               //------Fetching  pay_status for checking pay status.
                               $fetch_emial = mysqli_query($con,"SELECT emi_amount, pay_status, loan_id from `hr_advloan_emi_month_details` WHERE id='$id'");
                             $fetchemial = mysqli_fetch_object($fetch_emial);
                   
                              $pay_statusal=$fetchemial->pay_status;
                                $lid = $fetchemial->loan_id;
                                //---------------Condition for pending paystatus(priviously) or first update.
                              if($pay_statusal == '0'){//if pay status pending.
                                 //$emi1=$fetchemial->emi_amount;
                                 $update_on = date('Y-m-d H:i:s');
                                    $update1al=mysqli_query($con,"UPDATE `hr_advloan_emi_month_details` SET `pay_status`='$check',`amount_paid`='$amount',`update_on` = '$update_on' WHERE id='$id'");
                              }
                                 //---------------Condition for second updation of paystatus for previously canceled row.
                              else{
                                    //$emi1=$fetchemial->emi_amount;
                                    $update_on = date('Y-m-d H:i:s');
                                    $update2al=mysqli_query($con,"UPDATE `hr_advloan_emi_month_details` SET `pay_status`='$check',`amount_paid`='$amount',`update_on` = '$update_on' WHERE id='$id'");
                                        //---------------Condition for after actions of second update.
                                        if($update2al){
                                          //---------------Fetching id of last row for delete .
                                          $fetchlrowal=mysqli_query($con,"SELECT id FROM `hr_advloan_emi_month_details` where loan_id= '$lid'AND id IN ( SELECT max(id) FROM `hr_advloan_emi_month_details` group by loan_id );");
                                            $fetchdata1=mysqli_fetch_object($fetchlrowal);
                                          $idfrdelete=$fetchdata1->id;
                                           //---------------Delete last row .
                                          $deletelrow1al=mysqli_query($con,"DELETE FROM hr_advloan_emi_month_details WHERE id='$idfrdelete'");
           
                                        }
                                  }
                        
                                  //updating active close status here.........                   
                                  header("Location:loanadv_emi_req.php");  
                                          
                                //updating active close ends here.........
                        
                    }
                    //------------------------------------------Loop Ends Here
                        
                    //Updation of unchecked row starts here.        
                 
                   $uncheck=array();//--------------create array
                      $uncheck=$_REQUEST['update'];
                    $org_id=$_POST['org_id'];
                    //echo $org_id;
                    $my_details=$_POST['my_details'];
                    //echo $my_details;
                    //---------------Fetching ids.
                   $query="SELECT x.id FROM `hr_advloan_emi_month_details` x, `hr_advanceloan_request` y WHERE x.loan_id = y.loan_id AND y.org_id= '$org_id' AND x.my_details = '$my_details' AND x.id NOT IN(".implode(',',array_map('intval',$uncheck)).")";
                   $result=mysqli_query($con,$query);

                   while($ro=mysqli_fetch_array($result)){
                      $id1=$ro['id'];
                     
                     $fetch_paystatus = mysqli_query($con,"SELECT  pay_status, loan_id from `hr_advloan_emi_month_details` WHERE id='$id1'");
                        $fetchpaystatus = mysqli_fetch_object($fetch_paystatus);
                     if($fetchpaystatus->pay_status == '0')
                     {
                          $update_on1=date('Y-m-d H:i:s');
                          //----update emi as passed
                          $update2=mysqli_query($con,"UPDATE `hr_advloan_emi_month_details` SET `amount_paid`='0', `pay_status`='2',`update_on` = '$update_on1' WHERE id='$id1'");
                          if($update2){
                              //----------------Fetching loan id of cancelec data.
                              $fetchloan_id=mysqli_query($con,"SELECT loan_id FROM `hr_advloan_emi_month_details` where  id='$id1'");
                              $fetchloan_id1=mysqli_fetch_object($fetchloan_id);
                                $loan_id=$fetchloan_id1->loan_id;
                              //----------------fetching last id of cancelled months loan id.
                             $fetchlrowal=mysqli_query($con,"SELECT * FROM `hr_advloan_emi_month_details` where loan_id= '$loan_id'AND id IN ( SELECT max(id) FROM `hr_advloan_emi_month_details` group by loan_id )");

                              if($fetchldata=mysqli_fetch_object($fetchlrowal)){
                                  $req_id=$fetchldata->req_id;
                                  $loan_id2=$fetchldata->loan_id;
                                    //echo $loan_id2;
                                  $my_details1=$fetchldata->my_details;
                                  $my_details=date('Y-m', strtotime($my_details1. ' + 1 month')); // adding one more month to the cancellec month
                                  $months=date('F', strtotime($my_details));
                                  $emi_amount=$fetchldata->emi_amount;
                                 
                                  $pay_status='0';
                                  $created_on=date('Y-m-d H:i:s');
                                  $status='1';
                                  //------------insert new month for the cancelation of emi
                                    $addrowal=mysqli_query($con,"INSERT INTO `hr_advloan_emi_month_details` (req_id, loan_id, my_details, months, emi_amount, amount_paid, pay_status, created_on,status) VALUES('$req_id','$loan_id2','$my_details','$months','$emi_amount','0','$pay_status','$created_on','$status')");
                                    
                                }
                                if($addrowal){
                                 header("Location:loanadv_emi_req.php");
                                 }
                          }
                     } 
                   }
          }
          else{
            $echomsg='Please select atleast one';
          }
    }
  ?>



  <?php 
    if(isset($_GET['org_id']) && ($_GET['my_details'])){
        $org=$_GET['org_id'];
        $date=$_GET['my_details'];
        $year=date('Y', strtotime($date)); 
        $month=date('F', strtotime($date)); 
        $fetch_org=mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='$org'");
        $org_result=mysqli_fetch_object($fetch_org);  
  ?>
    <!-- Data tables start-->
      <!-- jQuery Data Table CDN -->
      <link href="../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">
      <!-- DataTables Responsive CSS -->
      <link href="../css/dataTables/dataTables.responsive.css" rel="stylesheet">
    <!--  Data tables end// -->
   <style type="text/css">
      #table thead{
        top: 0px;
      }
      .toggles {
      display: flex;
      flex-direction: column;
      position: absolute;
      background: #efefef;
      min-width: 200px;
      padding: 10px 20px;
      border-radius: 10px;
      right: 0;
      box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
      }
      .table_column_filter{
      right: 0;
      padding: 0;
      box-shadow: unset;
      border: unset;
      top: 60px;
      position: absolute;
      z-index: 9999;
      display: none;
      }
      .table_column_filter.open{
      display:block;
      }
      #table th.actv,
      #table td.actv {
      display: table-cell;
      }
      /**.table_column_filter */
      .table_column_filter .toggles input {
      margin: 0;
      margin-right: 10px;
      }
      .table_column_filter .toggles span {
      font-size: 12px;
      }
      /*Deenabandhu*/
      .dropdown-filter-dropdown {
      position:relative;
      display:inline-block;
      }
      .dropdown-filter-icon:hover {
      cursor:pointer;
      }
      .checkbox-container {
      max-height: 400px;
      overflow-y: scroll;
      }
      .dropdown-filter-content {
      display: none;
      position: absolute;
      background-color: #f9f9f9;
      min-width: 160px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1;
      padding-bottom:5px;
      padding-top:5px;
      padding-right:5px;
      padding-left:5px;
      top: 26px;
      }
      .dropdown-filter-content div {
      margin-top:5px;
      margin-left:5px;
      margin-right:5px;
      margin-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-search {
      margin-bottom:10px;
      margin-top:10px;
      }
      .dropdown-filter-content div.dropdown-filter-sort {
      padding-top:5px;
      padding-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-sort:hover {
      background-color:#e1e5e7;
      cursor:pointer;
      }
      .dropdown-filter-content div.dropdown-filter-sort span {
      margin-right:5px;
      margin-left:5px;
      margin-top:5px;
      margin-bottom:5px;
      color:#000000;
      }
      .pagination > li {
      float:left;
      list-style-type: none;
      cursor: pointer;
      }
      @media (min-width: 320px) and (max-width: 480px){
      #table thead{
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
      }
       .top-sec {
            margin-top: 30%;
        }
      }
      .side {
        display: flex; 
        justify-content: flex-end;
      }
      th#act {
          width: 7%;
      }
      .yranimate {
      background-color: white;
      animation-name: example;
      animation-duration: 2s;
      }
     #tab-info-1 .table-responsive {
        overflow-x: auto;
      }
   </style>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        <ul class="nav nav-tabs" id="tab">
                          <!-- <li class="<?php echo ($lo_type == 'all') ? 'active' : ''; ?>">
                              <a href="leave_rpt.php?lo_type=all" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a>
                          </li> -->
                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">Loan Advance EMI Request</h5>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-3">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type']?>">
                           
                          <a href="emi_request_raise.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                        <?php if(isset($msg_update)) { echo "<i style=color:#33D15B;>".$msg_update."</i>"; } ?>
                        <?php if(isset($echomsg)) { echo "<i style=color:#33D15B;>".$echomsg."</i>"; } ?>
                        </div>
                     </div>
                  </div>  
                  <!--...... table.... --> 
                  <div class="panel-body p-0">
                     <div class="tab-content"> 
                           <div class="panel-heading">
                              <div class="row">
                                 <form class="" name="search" method="get" action=""> 
                                    <div class="form-row">
                                       <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                          <div class="form-group">
                                             <div class="strtdate"><b style="font-size:12px;">ORGANISATION :</b><b style="font-size:15px;color:#2e6da4;"><?php echo $org_result->organisation;?></b>
                                            </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-4 col-xs-6">
                                          <div class="form-group">
                                             <div class="strtdate"><b style="font-size:12px;">YEAR :</b><b style="font-size:15px;color:#2e6da4;"><?php echo $year;?></b>
                                            </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-4 col-xs-6">
                                          <div class="form-group">
                                             <div class="strtdate"><b style="font-size:12px;">MONTH :</b><b style="font-size:15px;color:#2e6da4;"><?php echo $month;}?></b>
                                            </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                          <div class="pull-right">
                                             <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                             <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                             <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                             </span>
                                             <div class="table_column_filter">
                                                <div class="toggles">
                                                   <label>
                                                   <input type="checkbox" value="all" >
                                                   <span>All</span>
                                                   </label>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </form>
                              </div>
                           </div>
                           <div class="panel-body p-0" id="resultDetails">
                              <div class="tab-content">
                                 <div class="tab-pane fade active in" id="tab-info-1">
                                    <div class="table-responsive">
                                      <form name="frmpage"  method="post" action="">
                                       <table class="table table-striped table-bordered table-hover w-100" id="table">
                                          <thead class="bg-dark">
                                             <tr> 
                                              <th> <input type="checkbox" id="select-all"> &nbsp;All</th>
                                              <th>#</th>
                                              <th>Req ID</th>
                                              <th>Loan ID</th>
                                              <th>Employee</th>
                                              <th>Location</th>
                                              <th>Amount</th>
                                              <th>Status</th>
                                             </tr> 
                                          </thead>
                                          <tbody>
                                            <?php 
                                               if(isset($_GET['getemi'])) // For Search
                                                {
                                                    $org_id = $_GET['org_id'];
                                                    $my_details = $_GET['my_details'];
                                                      function monthExist($con,$my_details)
                                                      {
                                                        $mnth = $my_details;
                                                          $spexist =  mysqli_query($con,"SELECT COUNT(*) AS num FROM hr_employee_salary_processing WHERE month='$mnth' AND org_nm='$org_id' ");
                                                       $spexistrs =  mysqli_fetch_object($spexist);
                                                       $num = $spexistrs->num;
                                                          return $num;
                                                      }
                                                  
                                                 $updateexist= mysqli_query($con,"SELECT x.update_on FROM `hr_advloan_emi_month_details` x, `hr_advanceloan_request` y WHERE x.req_id=y.req_id AND  x.my_details='$my_details' AND y.org_id='$org_id' AND x.update_on!='0000-00-00 00:00:00'");
                                                   
                                                 $updateexist_rs=mysqli_fetch_object($updateexist);
                                                   $updateexistrw=mysqli_num_rows($updateexist);
                                                   if($updateexistrw>0)
                                                   {
                                                     if($updateexist_rs->update_on !='0000-00-00 00:00:00'){
                                                          //Checking wheather salary is processed or not for this month.
                                                         if(monthExist($con,$my_details)>0){
                                                            $result = mysqli_query($con,"SELECT x.id,x.req_id,x.loan_id, y.fullname, k.lname, x.emi_amount, x.status FROM `hr_advloan_emi_month_details` x ,`mstr_emp` y, `hr_location` k, `hr_employee_salary_processing` a, `hr_advanceloan_request` z LEFT JOIN `hr_employee_salary_report` b ON z.fullname_id=b.emp_id WHERE x.req_id=z.req_id AND z.fullname_id= y.id AND z.location_id= k.id AND x.pay_status='2' AND x.my_details='$my_details' AND z.org_id='$org_id' AND x.my_details=a.month AND a.id=b.unique_id AND (a.status='0' OR a.status is null) ORDER BY id DESC");
                                                          }else{ 
                                                            $result = mysqli_query($con,"SELECT x.id,x.req_id,x.loan_id, y.fullname, k.lname, x.emi_amount, x.status FROM `hr_advloan_emi_month_details` x, `mstr_emp` y, `hr_advanceloan_request` z, `hr_location` k WHERE x.req_id=z.req_id AND z.fullname_id= y.id AND z.location_id= k.id AND x.my_details='$my_details' AND z.org_id='$org_id' AND x.pay_status='2' ORDER BY id DESC");
                                                                  
                                                          }
                                                      }
                                                   }else{ 
                                                   
                                                        if(monthExist($con,$my_details)>0){
                                                            $result = mysqli_query($con,"SELECT x.id,x.req_id,x.loan_id, y.fullname, k.lname, x.emi_amount, x.status FROM `hr_advloan_emi_month_details` x ,`mstr_emp` y, `hr_location` k, `hr_employee_salary_processing` a, `hr_advanceloan_request` z LEFT JOIN `hr_employee_salary_report` b ON z.fullname_id=b.emp_id WHERE x.req_id=z.req_id AND z.fullname_id= y.id AND z.location_id= k.id AND x.pay_status='0' AND x.my_details='$my_details' AND z.org_id='$org_id' AND x.my_details=a.month AND a.id=b.unique_id AND (a.status='0' OR a.status is null) ORDER BY id DESC");
                                                        }else{
                                                           $result = mysqli_query($con,"SELECT x.id,x.req_id,x.loan_id, y.fullname, k.lname, x.emi_amount, x.status FROM `hr_advloan_emi_month_details` x, `mstr_emp` y, `hr_advanceloan_request` z, `hr_location` k WHERE x.req_id=z.req_id AND z.fullname_id= y.id AND z.location_id= k.id AND x.my_details='$my_details' AND z.org_id='$org_id' AND x.pay_status='0' ORDER BY id DESC" );
                                                        }
                                                    }
                                                  
                                                    $total_results = mysqli_num_rows($result);

                                                      if($total_results == 0){
                                                        $Error_message="NO RECORDS FOUND.";
                                                      }

                                                      $i=1;

                                                      while($fetch=mysqli_fetch_object($result)){                
                                                        //Here we calculate emi for month   after disburse and balance calculation 
                                                        // Fetching sum of total debit amount which is disburse amount.
                                                        $disbursamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as disburseamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");
                                                         $disbursamtrw = mysqli_num_rows($disbursamt);
                                                         $disbursamtrs = mysqli_fetch_object($disbursamt);
                                                         $disbursamount = $disbursamtrs->disburseamount;

                                                        // Fetching sum of total credit amount.
                                                         $creditamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as creditamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
                                                         $creditamtrw = mysqli_num_rows($creditamt);
                                                         $creditamtrs = mysqli_fetch_object($creditamt);
                                                         $creditamount = $creditamtrs->creditamount;

                                                        // Fetching sum of total paid amount from monthly EMI payment.
                                                         $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_advloan_emi_month_details` WHERE `loan_id`='$fetch->loan_id' AND `pay_status`='3'");
                                                         $emipaidamtrw = mysqli_num_rows($emipaidamt);
                                                         $emipaidamtrs = mysqli_fetch_object($emipaidamt);
                                                         $emipaidamount = $emipaidamtrs->emipaidamount;
                                                        
                                                        // Fetching Approved amount .
                                                         $paidmount = $creditamount+$emipaidamount;
                                                         $pendingamt = $disbursamount-$paidmount;
                                                          if($disbursamtrw>0 && $disbursamount != $paidmount){
                                                             if($pendingamt>=$fetch->emi_amount){
                                                                 $amount = $fetch->emi_amount;
                                                             }else{
                                                                 $amount = $pendingamt;
                                                             }
                                                              
                                                          }else{
                                                               $amount = 0;
                                                           }

                                                    if (!empty($disbursamount))
                                                     {
                                            ?>
                                            <tr> 
                                              <td>
                                                <input type="hidden" name="my_details" class="form-check-input" value="<?php echo $_GET['my_details'];?>">
                                                <input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org_id'];?>">
                                                <input type="checkbox" name="update[]" class="form-check-input" value="<?php echo $fetch->id; ?>" <?php if($disbursamtrw<=0){ echo 'disabled';}?>>
                                              
                                              </td>
                                              <td><?php echo $i; ?></td> 
                                              <td><?php echo $fetch->req_id;  ?></td>
                                              <td><?php echo $fetch->loan_id;  ?></td>
                                              <td><?php echo $fetch->fullname;  ?></td> 
                                              <td> <?php echo $fetch->lname;  ?></td>
                                              <td>&#8377; <?php echo $amount; ?>
                                                 <input type="hidden" name="amount[]" value="<?php echo $amount; ?>">
                                              </td>
                                              <td><?php if($fetch->status == '1'){echo 'Active';}else{echo 'Clossed';} ?> </td>
                                            </tr> 

                                            <?php 
                                                } //closing of inner if.
                                                  $i++; 
                                                    }// Closing of while.
                                                  }//Closing of Outer If  ?>
                                        </tbody>
                                       </table>

                                      <span><input type="submit" name="updateemi" value="Submit" class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-bottom:15px;" ></span> 
                                    </form>
                                       <!-- <div id="rows_count"></div> -->
                                    </div>
                                 </div>
                                
                              </div>
                           </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
   <!-- /#page-wrapper -->
 <?php require_once('../../new_footer.php'); ?>
   <script>
        //tooltip mouseover PDF / xsl
        $(function () {
           $('[data-toggle="tooltip"]').tooltip()
        });
        // Table column filter dynamic 
        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#table th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK ALL CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter .toggles :checkbox').prop('checked', true);
        
          let $form = $('.table_column_filter .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
              if (status){
                $('#table td, #table th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
              } else {
                $('#table td, #table th').hide();
                $('.table_column_filter .toggles :checkbox').prop('checked', false);
              }
              $('#table td, #table th').toggle(status);
            } else {
              $('#table td:nth-child(' + (th.indexOf(value) + 1) + '), #table th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });
        
        $(".table_filtericon").click("on", function(){
            $(".table_column_filter").toggleClass("open");
        });
        $(document).on('click',function(e){
            // $(".table_column_filter").removeClass("open");
        });     
  </script>

   

<script>
    $(document).ready(function() {
        $('#select-all').click(function() {
            var checked = this.checked;
            $('input[type="checkbox"]').each(function() {
            this.checked = checked;
        });
        });
    });
</script>
<!-- DataTables JavaScript -->
        <script src="../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>
  
<!-- All Request Tables - call -->
        <script>
            $(document).ready(function() {
        
                $('#table').DataTable();
        
            })
        </script>
   






