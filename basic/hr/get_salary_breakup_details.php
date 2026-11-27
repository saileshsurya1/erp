<?php require_once('../auth.php');
include("../config.php"); ?>

<style>
    .table-responsive {
      overflow: scroll;
      height: 40em;
    }
.table-responsive th {
      position: sticky;
      top: 0;
      white-space: nowrap;
    }
    thead tr th {
       background-color:#a2fc8b;
       padding: 10px 40px;
       z-index: 10;
     }
      
     .table-responsive td {      
       white-space: nowrap;
    }
.table-responsive .stickones th{  
   position: sticky;
   top: 0px;
   z-index: 10;
}
 .notfound{
            display: none;
          }
          .table-responsive tfoot th {
      position: sticky;
      bottom: 0;
      white-space: nowrap;
      background: #d43f3a;
      font-weight: 600;
    color: #fff;
    }
  
</style>
<script>
            $(document).ready(function() {

              $('table thead tr th').each(function(i) {
              if(i>7){
                calculateColumn(i);
              }              
            }); 
              
                $('#emp_nm').keyup(function(){                  
                    var search = $(this).val();                    
                    $('table tbody tr').hide();
                   
                    var len = $('table tbody tr:not(.notfound) td:nth-child(2):contains("'+search+'")').length; 
                                                        
                    if(len > 0){
                      $('table tbody tr:not(.notfound) td:contains("'+search+'")').each(function(){
                          $(this).closest('tr').show();
                      });
                    }else{
                      $('.notfound').show();
                    }                    
                });                
            $.expr[":"].contains = $.expr.createPseudo(function(arg) {
                return function( elem ) {
                    return $(elem).text().toUpperCase().indexOf(arg.toUpperCase()) >= 0;
                };
            });
            });           
        function calculateColumn(index) {              
            var total = 0;        
            $('table tbody tr:not(.notfound)').each(function() {         
                var value = $('td', this).eq(index).text(); 
                if (!isNaN(index)) {      
                    price = parseFloat(value.replace(/,/g, ''));                                                           
                    total += price;                                       
                }
            }); 
            $('table tfoot tr th').eq(index).text(total.toFixed(2));           
        } 
     
          </script>

          
                <div class="container-fluid">
                <!-- Body Starts Here -->
                
                <?php
                           $whr=''; 
                           if( isset($_POST['orgntn'])){
                          $orgntn = $_POST['orgntn'];
                          if($orgntn!='' && $orgntn!=0){
                            $whr.=" AND `org_nm` = $orgntn ";
                            
                          }
                        }
                        if( isset($_POST['loc'])){
                          $loc = $_POST['loc'];
                          if($loc!=''){
                            $whr.=" AND `location_id` = $loc ";
                           
                          }
                        }    
                                         
                        $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE `addnl_lst_wrking_dt`='0000-00-00' AND `emp_srvc_reg_update` = '1' $whr"); 
                        
                                     ?>
                
                    <div class="row">
                        <div class="panel panel-default">
                          <form method="post" class="form-inline" action="empsalarybreakupdownld_reprt.php"> 
                                    <input type="hidden" name="org" value="<?php echo $_POST['orgntn'];?>" />
                                    <input type="hidden" name="loc" value="<?php echo $_POST['loc'];?>" />
                                                               
                            <!-- /.panel-heading --> 
                                                      
                            <div class="panel-body" id="empsalprocessdiv" style="padding:0;">
                                <div class="table-responsive">
                      <table class="table table-striped table-bordered table-hover">                        
                        <thead>
                          
                          <tr class="stickones"style="background-color:#a2fc8b;"> 
                            
                            
                          
                            <th scope="col">Sl. No</th>                            
                            <th scope="col">EMPLOYEE NAME</th>
                            <th scope="col">EMP ID</th>
                            <th scope="col">ORGANISATION</th>
                            <th scope="col">LOCATION</th>                            
                            <th scope="col">CONSOL</th>
                            <th scope="col">PF</th>
                            <th scope="col">ESI</th>
                            <th scope="col">CTC</th>
                            
                            <th scope="col">BASIC</th>
                            <th scope="col">HRA</th>
                            <th scope="col">CA</th>
                            <th scope="col">MA</th>
                            <th scope="col">SP</th>
                            <th scope="col">GROSS</th>
                            <th scope="col">ESI EMYE</th>
                            <th scope="col">EPF EMYE</th>
                            <th scope="col">ESI EMPR</th>
                            <th scope="col">EPF EMPR</th>
                            
                            
                            <th scope="col">NET</th>                                                      
                          </tr>
                        </thead>
                        <tbody>
                         
                        <?php
                        
                          $i = 1;
                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) {
                              

                            if($fetchm->ref_id==0) {
                          $emp_id = $fetchm->emp_name;                          
                          } else {
                          $query6 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `mstr_ref_id` = '$fetchm->ref_id'");
                          $exp6 = mysqli_fetch_object($query6);
                          $emp_id = $exp6->id;
                          } 
  
         $basic = (int)str_replace(',', '',$fetchm->basic); 
         $ca = (int)str_replace(',', '',$fetchm->ca); 
         $ma = (int)str_replace(',', '',$fetchm->ma);
         $hra = (int)str_replace(',', '',$fetchm->hra);
         $ctc = (int)str_replace(',', '',$fetchm->total_ctc);
         $epf4 = (int)str_replace(',', '',$fetchm->epf_empr);
         $consolidated=$fetchm->consolidated_or_not;  
       
                                                                          
                          if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                            $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' ORDER BY `id` DESC");
                          $exp1 = mysqli_fetch_object($query1);
                          $epf_rate = $exp1->value;
                         $epf = $basic*$epf_rate/100;                           
                          $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' ORDER BY `id` DESC");
                          $exp2 = mysqli_fetch_object($query2);
                          $esi_rate = $exp2->value;                         
                          $gross =  ($ctc - $epf) * 100 / (100 + $esi_rate);
                          $gross2 = $ctc - $epf;
                          $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO'  ORDER BY `id` DESC");
                          $exp3 = mysqli_fetch_object($query3);
                          $esi_upto = $exp3->value;
                          if($gross2>$esi_upto) {                            
                            $total_gross = $gross2;
                            $esi_appli = 'No';
                            $esi_emye = 0;
                            $esi_empr=0;
                          }  else {
                            $total_gross = $gross;
                            $esi_appli = 'Yes';
                            $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' ORDER BY `id` DESC");
                          $exp4 = mysqli_fetch_object($query4);
                          $esi_emye = $total_gross * $exp4->value/100;
                          $esi_empr = $gross*$esi_rate/100;         
                          }
                          } else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }
                          
                          $sp = $total_gross - ( $basic + $hra + $ca + $ma );
                           $net = $total_gross - ($esi_emye + $epf);
                                                                                                   
                                                     
                           ?>  
                           
                                <tr> 
                                                           
                                  
                                 
                                  <td><?php echo $i; ?></td>                                                                    
                                  <td>
                                    <?php 
                                      if (isset($fetchm->emp_name)){
                                      if($fetchm->ref_id==0) {
                                        $emp_name = $fetchm->emp_name;
                                        $query5 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$emp_name'");
                                        $exp5 = mysqli_fetch_object($query5);
                                        echo $exp5->fullname;
                                      } else {
                                        echo $fetchm->emp_name;
                                      } 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->employee_id)){ 
                                        echo $fetchm->employee_id; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php
                                    
         $orgn_nm = $fetchm->org_nm;  
        
                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$orgn_nm'");
                                       $ftporg= mysqli_fetch_object($orgp);                                      
                                       echo $ftporg->organisation; 
                                     ?>
                                  </td>
                                  <td>
                                    <?php 
                                    
         $loc = $fetchm->location_id;  
        
                                    $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$loc'");
                                       $ftploc= mysqli_fetch_object($locp);                                      
                                       echo $ftploc->lname; 
                                    ?>
                                  </td>                                  
                                  <td>
                                    <?php if (isset($consolidated)) { 
                                      echo $consolidated; 
                                      } 
                                    ?>
                                  </td> 
                                  <td>
                                    <?php if ($consolidated=='No' || $consolidated=='n/a') { 
                                      echo 'Yes'; 
                                      } else {
                                      echo 'No';
                                      }
                                    ?>
                                  </td>
                                  <td>
                                    <?php if ($consolidated=='Yes') { 
                                      echo 'NA'; 
                                      } else { 
                                      echo $esi_appli;                                       
                                      }
                                    ?>
                                  </td>
                                  <td align="right">
                                    <?php echo $ctc;?>
                                  </td>
                                  
                                  <td align="right"><?php echo $basic;?></td>
                                  <td align="right"><?php echo $hra;?></td>                                  
                                  <td align="right"><?php echo $ca;?></td>
                                  <td align="right"><?php echo $ma;?></td>
                                  <td align="right"><?php echo round($sp);?></td>
                                  <td align="right"><?php echo round($total_gross);?></td>                                  
                                  <td align="right"><?php echo round($esi_emye);?></td>
                                  <td align="right"><?php echo round($epf);?></td>
                                  <td align="right"><?php echo round($esi_empr);?></td>
                                  <td align="right"><?php echo round($epf);?></td>
                                  
                                  
                                  <td align="right"><?php echo round($net);?></td>                                                                  
                                </tr>                                
                          <?php
                            $i++; 
                            }?>
                            <tr class='notfound'>
                                <td colspan='30'><center>No Record Found</center></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr style="background-color:#ed7b88;">
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                                                       
                            <th align="right"><strong>0.00</strong></th>
                            <th align="right"><strong>0.00</strong></th>
                            <th align="right"><strong>0.00</strong></th>
                            <th align="right"><strong>0.00</strong></th>
                            <th align="right"><strong>0.00</strong></th>
                            <th align="right"><strong>0.00</strong></th>
                            <th align="right"><strong>0.00</strong></th>
                            <th align="right"><strong>0.00</strong></th>
                            <th align="right"><strong>0.00</strong></th>
                            <th align="right"><strong>0.00</strong></th>
                            <th align="right"><strong>0.00</strong></th>
                            <th align="right"><strong>0.00</strong></th>

                            
                          </tr>
                            </tfoot>   
                          </table>
                          </div>                                                
                                <!-- /.table-responsive -->                                
                            </div>
                            <!-- /.panel-body -->
                           
                    </form>    
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->