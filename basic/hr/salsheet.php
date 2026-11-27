<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
          $id=$_GET['id'];
          $query = mysqli_query($con,"SELECT x.*,y.`fullname`  FROM `hr_salary_slip` x , `mstr_emp` y  WHERE  x.`employee_name_id`=y.`id` AND x.`id`=".$id);
          $fetch = mysqli_fetch_object($query);
        ?> 


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->

<!--//Clock-->

<script>

  $(document).ready(function() {
    // $("#employee_name_id").change(function() { 

      var employee = $("#emp").val();
      
      
      if(employee != "") {
        $.ajax({
          url:"check_salslip.php",
          data:{employee_id:employee},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            var str = resp;
            var empinfo = str.split("*");
           
            document.getElementById("com_emp_id").innerHTML = empinfo[0];
            document.getElementById("pan_no").innerHTML = empinfo[1];
            document.getElementById("pf_acc_no").innerHTML = empinfo[2];
            document.getElementById("uan_no").innerHTML = empinfo[3];
            document.getElementById("department").innerHTML = empinfo[4];
            document.getElementById("designation").innerHTML = empinfo[5];
            document.getElementById("location").innerHTML = empinfo[6];
            document.getElementById("join_date").innerHTML = empinfo[7];
            
           
            
            // alert(str);
          }
        });
      } 
           
    });
  // });
</script>

</head>
<body onload="word_amnt.innerHTML=convertNumberToWords(net_amnt.value)">
<!-- <div id="wrapper"> -->
  
        <!--     <div id="page-wrapper"> -->
              <div class="row">
                     <div class="col-lg-12">
                    
                        <span style="float:right;">
    <a  class="btn btn-warning btn-xs" onclick="javascript:window.print();" style="font-weight: bold;">Print</a>
    </span>
    
                    </div> 
                     
                    <!-- /.col-lg-12 -->
                </div>
     
                <!-- /.row -->
                <div class="container" >
                <!-- Body Starts Here -->    
      


   
                                    <table class="table table-bordered">
                                     
                                        
                                         <tr ><th style="text-align: center">SURYA INTERNATIONAL</th></tr>
                                         <tr ><th style="text-align: center">Pay Slip - <?php echo $fetch->month_name; ?></th></tr>
                                         
                                           <tr ><th  style="text-align: center"><?php echo $fetch->fullname; ?> </th></tr>

                                     
                                   
                                         
                                            </table>
                                 
          <input type="hidden" name="emp" id="emp" value="<?php echo $fetch->employee_name_id; ?>">

                                    <table class="table table-bordered">
                                   
                                        
                     <tr> 
                                               
                                                <td> <b>Employee ID :</b> <span name="com_emp_id" id="com_emp_id" ></span> </td> 
                                                <td> <b>Income Tax Number (PAN) :</b> <span name="pan_no" id="pan_no" ></span> </td>
                                                <td> <b>PF Account Number :</b> <span name="pf_acc_no" id="pf_acc_no" ></span> </td>
                                             <td> <b>Universal Account Number (UAN) :</b> <span name="uan_no" id="uan_no"  > </span></td></tr> 
                                              <tr>
                                                <td> <b>Department :</b> <span name="department" id="department"  ></span> </td>
                                                <td> <b>Designation :</b> <span name="designation" id="designation"  ></span> </td>
                                                <td> <b>Location :</b> <span name="location" id="location"  ></span> </td>
                                                <td> <b>Date Of Joining :</b> <span name="join_date" id="join_date"  > </span></td>
</tr>

                                           

               
                                    
                                      
                                       <tr> <td><b>Attendance Details:-</b></td>
                                          <td><b>Total Days:</b> <?php echo $fetch->total_days; ?> Days</td>
                                            <td colspan="2"><b>Present Days:</b> <?php echo $fetch->present_days; ?> Days </td></tr>
                                       

                                            </table>


 
                                    <table class="table table-bordered">
                                       
                                            <tr> 
                                                
                                                <th>Earnings</th>
                                                <th>Gross Salary (In Rupees)</th>
                                                <th>Amount (In Rupees)</th>
                                               
                                                
                                            </tr> 
                                            
                                       
                                     
                                          <?php 
                      
                      $eduquery = mysqli_query($con , "SELECT x.`employee_name_id`,y.`emp_name_id`,z.* FROM `hr_salary_slip` x , `hr_salary_allocation` y,`hr_salary_earning` z WHERE y.unique_id = z.unique_id AND x.id = $id AND x.`employee_name_id` = y.emp_name_id AND z.status = '1'");
                          $i=1;
                while($row = mysqli_fetch_object($eduquery)){
                     ?>                  
                     <tr> 
                                                <td><?php echo $row->earning_type; ?></td> 
                                                <td class="sumadd" id="gross_earn<?php echo $i; ?>" >  <?php echo $row->gross_earning;  ?></td>
                                                <td  class="grossamt" id="gross_earn_amnt<?php echo $i; ?>"> </td>
                                                
                                                
                                        </tr> 

<script>
  $(document).ready(function(){
    
    var suma = 0;
    $(".sumadd").each(function(){
    suma += +$(this).html();
    });
    $(".totaladd").html(suma);

      var qtya = $("#gross_earn<?php echo $i; ?>").html();
       
            var ratea = '<?php echo $fetch->total_days; ?>';
            var prea = '<?php echo $fetch->present_days; ?>';
      
            var awarda = ((qtya/ratea)*prea).toFixed(2);

            $("#gross_earn_amnt<?php echo $i; ?>").html(awarda);

    });
</script>


<script>
  $(document).ready(function(){
    var sumsa = 0;
      $(".grossamt").each(function(){
        sumsa += +$(this).html();

      });
      $(".totalamt").html(sumsa.toFixed(2));
    });
</script>  


                                          <?php $i++;} ?>
                                          <td>Total Earning:</td>
                                          <td id="total_gross_earn" class="totaladd"></td>
                                          <td id="total_earn_amnt" class = "totalamt"></td>
                                           

                                     
                                            <tr> 
                                                
                                                <th>Deductions </th>
                                                <th>Gross Salary (In Rupees)</th>
                                                <th>Amount (In Rupees)</th>
                                               
                                                
                                            </tr> 
                                            
                                      
                                        
                                          <?php 
                      
                      $query = mysqli_query($con , "SELECT x.`employee_name_id`,y.`emp_name_id`,z.* FROM `hr_salary_slip` x , `hr_salary_allocation` y,`hr_salary_deduction` z WHERE y.unique_id = z.unique_id AND x.id = $id AND x.`employee_name_id` = y.emp_name_id AND z.status = '1'");
                          $i=1;
                while($ded = mysqli_fetch_object($query)){
                     ?>                  
                     <tr> 
                                                <td><?php echo $ded->deduction_type; ?></td> 
                                                <td class="grossdeduct" id="gross_deduct<?php echo $i; ?>" >  <?php echo $ded->gross_deduction;  ?></td>
                                                <td  class="deductamnt" id="gross_deduct_amnt<?php echo $i; ?>"> </td>
                                                
                                                
                                        </tr> 

<script>
  $(document).ready(function(){
    
    var sum = 0;
    $(".grossdeduct").each(function(){
    sum += +$(this).html();
    });
    $(".totalgross").html(sum);

      var qty = $("#gross_deduct<?php echo $i; ?>").html();
       
            var rate = '<?php echo $fetch->total_days; ?>';
            var pre = '<?php echo $fetch->present_days; ?>';
      
            var award = ((qty/rate)*pre).toFixed(2);

            $("#gross_deduct_amnt<?php echo $i; ?>").html(award);

    });
</script>


<script>
  $(document).ready(function(){
    var sums = 0;
      $(".deductamnt").each(function(){
        sums += +$(this).html();

      });
      $(".totaldeduct").html(sums.toFixed(2));
    });
</script>  


                                          <?php $i++;} ?>
                                          <td>Total Deduction:</td>
                                          <td id="total_gross_deduct" class="totalgross"></td>
                                          <td id="total_deduct_amnt" class = "totaldeduct"></td>
                                            
                                          
                                   

                                   
                                     
                     <tr> 
                                               <td ><b>Net Amount:-</b></td>
                                                <td> Gross Salary (In Rupees): <b><span class="net_gross_amnt" id="net_gross_amnt"> </span></b>  </td>
                                                <td > Amount (In Rupees): <b>
                                                 
                                                    <input type="text" name="net_amnt" id="net_amnt" style="border: none; background: white;" disabled>
                                                  </b> 
                                                </td>
                                                
                                                
                                        </tr>
                                        <tr> 
                                               <td  colspan="2"><b>Amount (In Words):</b> <span  class="word_amnt" id="word_amnt"> </span> Rupees Only</td>
                                                <td > <b>Authorised Signatory</b> </td>
                                                
                                                
                                        </tr>  

</table>

<script>
  
function convertNumberToWords(amount) {
    var words = new Array();
    words[0] = '';
    words[1] = 'One';
    words[2] = 'Two';
    words[3] = 'Three';
    words[4] = 'Four';
    words[5] = 'Five';
    words[6] = 'Six';
    words[7] = 'Seven';
    words[8] = 'Eight';
    words[9] = 'Nine';
    words[10] = 'Ten';
    words[11] = 'Eleven';
    words[12] = 'Twelve';
    words[13] = 'Thirteen';
    words[14] = 'Fourteen';
    words[15] = 'Fifteen';
    words[16] = 'Sixteen';
    words[17] = 'Seventeen';
    words[18] = 'Eighteen';
    words[19] = 'Nineteen';
    words[20] = 'Twenty';
    words[30] = 'Thirty';
    words[40] = 'Forty';
    words[50] = 'Fifty';
    words[60] = 'Sixty';
    words[70] = 'Seventy';
    words[80] = 'Eighty';
    words[90] = 'Ninety';
    amount = amount.toString();
    var atemp = amount.split(".");
    var number = atemp[0].split(",").join("");
    var n_length = number.length;
    var words_string = "";
    if (n_length <= 9) {
        var n_array = new Array(0, 0, 0, 0, 0, 0, 0, 0, 0);
        var received_n_array = new Array();
        for (var i = 0; i < n_length; i++) {
            received_n_array[i] = number.substr(i, 1);
        }
        for (var i = 9 - n_length, j = 0; i < 9; i++, j++) {
            n_array[i] = received_n_array[j];
        }
        for (var i = 0, j = 1; i < 9; i++, j++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                if (n_array[i] == 1) {
                    n_array[j] = 10 + parseInt(n_array[j]);
                    n_array[i] = 0;
                }
            }
        }
        value = "";
        for (var i = 0; i < 9; i++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                value = n_array[i] * 10;
            } else {
                value = n_array[i];
            }
            if (value != 0) {
                words_string += words[value] + " ";
            }
            if ((i == 1 && value != 0) || (i == 0 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Crores ";
            }
            if ((i == 3 && value != 0) || (i == 2 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Lakhs ";
            }
            if ((i == 5 && value != 0) || (i == 4 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Thousand ";
            }
            if (i == 6 && value != 0 && (n_array[i + 1] != 0 && n_array[i + 2] != 0)) {
                words_string += "Hundred and ";
            } else if (i == 6 && value != 0) {
                words_string += "Hundred ";
            }
        }
        words_string = words_string.split("  ").join(" ");
    }
    return words_string;
}

</script>
<script>
     $(document).ready(function() {
    // $("#present_days").click(function() {  

  
         var a = $("#total_gross_earn").html();
      var b =  $("#total_earn_amnt").html();
       var c = $("#total_gross_deduct").html();
      var d =  $("#total_deduct_amnt").html();
// alert (d);
      var e = (b-d).toFixed(2);
      var f = (a-c).toFixed(2);
      document.getElementById("net_gross_amnt").innerHTML=f;
        document.getElementById("net_amnt").value=e;

//     }); 


 });
    

</script>
<!-- <script>
    $(document).ready(function() {
   var n = $("#net_amnt").html();
   
   function withDecimal(n) {
     
   
     var whole = convertNumberToWords(n[0])
     if (n.length == 2) {
         var fraction = convertNumberToWords(n[1])
         return whole + 'and ' + fraction;
     } else {
         return whole;
     }
 }
alert(whole);
 });
</script> -->
</fieldset>

 </div>

 <!--row ends here-->
       <!--      </div> -->
            <!-- /# page wrapper -->
  



<!-- </div>  -->
<!-- /#wrapper -->

</body>
</html>