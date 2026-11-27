
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

       <title>Monthly Visit Summary : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    

     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->

         <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<!-- tavle -->
     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <link href="../../css/startmin.css" rel="stylesheet">
  <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>
 <script>//serach option in select box
   $(document).ready(function () {
      $("#month,#yearpicker").selectize({
         
      });
  });
</script>
  <script>
$(document).ready(function() {
   $('#pro_id').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
} );
</script>

    </head>

    <body>

        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
        <div class="row">
                    <div class="col-lg-12">
                       <h4 class="page-header">Monthly Visit Summary </h4>
                          <span style="float:right;">
    <a href="mng_visitor_dtls.php" class="btn btn-warning btn-xs" style="font-weight: bold;">BACK</a>
        </span><br><br>
                    </div>
                    <!-- /.col-lg-12 -->



                 <form name="search" method="POST">

                                          <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                                  <label for="mon">Select Month</label>
               
                             <select  class='form-control' name='month'  id='month'  required=''>";
                              
                                                   <option value="">--Select--</option>
                                                    <option value="01">January</option>
                                                    <option value="02">February</option>
                                                    <option value="03">March</option>
                                                    <option value="04">April</option>
                                                    <option value="05">May</option>
                                                    <option value="06">June</option>
                                                    <option value="07">July</option>
                                                    <option value="08">August</option>
                                                    <option value="09">September</option>
                                                    <option value="10">October</option>
                                                    <option value="11">November</option>
                                                    <option value="12">December</option>
                
                                                </select>

                                              
                                           </div>  
                                    

          
                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                              <label for="year">Select Year</label>
                        
                                             <select name='yearpicker' class='form-control' id='yearpicker'  > 
                                                   <option value="">--Select--</option>

                                                    <script type="text/javascript">
                                                      for (i = new Date().getFullYear(); i > 2000; i--)
                                                       {
                                                         $('#yearpicker').append($('<option />').val(i).html(i));
                                              
                                                       }
                                                    
                                                       </script>
                                                </select>
                                </div>
                                      
                                              
                         <div id="btn" class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="display: none;">
                                                
                                             <button type="button" value="find" class="btn btn-success btn-xs" id="search">Search</button>
                    

                                             <!--To show the Search Button-->
                          <script>

                           $(document).ready(function() {
                             $("#yearpicker").change(function() { 
                                   var yearpicker = $(this).val();
                                   var mnth = $("#month").val();
                                  //alert(yearpicker);
                                  if(mnth=="")
                                  {
                                    alert("First Select Month");
                                  }
                               if(yearpicker != "" && mnth !="") {
                                  $("#btn").show();
                                 }
                               });
                             });

                    
                         </script>  



<!-- To get the searched results -->

                          </div>
                         <script>
                  $(document).ready(function(){
                      $("#search").click(function(){

                           
                           
                          $("#emp1").show();
                          $("#refresh").show();
                          $("#btn").hide();
                              $('.selectize-control').css("pointer-events","none");
                           //$('#yearpicker').css("pointer-events","none"); 

                          //getting data using ajax for month and year
                          var mon_th = $("#month").val();
                           //alert(mon_th);
                           var ye_ar =$("#yearpicker").val();
                          // alert(ye_ar);
        //if(final != "") {//
                              $.ajax({
                                url:"searchresult.php",
                                data:{mon:mon_th,year:ye_ar},
                                type:'POST',
                                success:function(response) {
                                  var resp = $.trim(response);
                                  $("#result").html(resp);
                                }
                              });
                       // }
                        
                      });
                  });
                 </script>

                
<script>//getting data using ajax for month, year and employee
$(document).ready(function(){
                     $("#emp").change(function(){ 
                       var emp_val=$("#emp").val();
                      // alert(emp_val);
                       var mon_th = $("#month").val();
                           //alert(mon_th);
                           var ye_ar =$("#yearpicker").val();
                          // alert(ye_ar);
                          if(emp_val!="") {
                              $.ajax({
                                url:"searchresult_employee.php",
                                data:{employee:emp_val,mon:mon_th,year:ye_ar},
                                type:'POST',
                                success:function(response) {
                                  var resp = $.trim(response);
                                  $("#result").html(resp);
                                             }
                              });
                            }

                  });
                  });
          </script>

                        
                <div id="emp1" class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="display: none;">
                                              <label for="year">Select Employee</label>
                                             <select name="emp" class="form-control" id="emp">
                                                    <option value="">---Select Employee---</option>
                                                      <?php 
                $sql = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE status='1' ");

                        while ($fetch = mysqli_fetch_object($sql)) {
                           echo "<option value='" . $fetch->id."'>" . $fetch->fullname."</option>"; 
                         }
                           ?>
                                                </select>
                 </div>
                

                 

               <span style="float:right; " >
    <button style="display: none;" type="button" id="refresh"  onClick='javascript:location.href="visitor_dtls.php"' class="btn btn-primary btn-xs">Refresh</button>
               </span>
                          

                </form>
                    
  
                           

 </div><br><br>


                                     
           <div class="col-lg-12"> 
            <div class="panel panel-default">

           <div class="panel-body" id="result">

            <!--FOR PRESENT MONTH AND YEAR-->
             <div class="table-responsive"><!-- Default value -->
                                     <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>
       <p>

  <span><b>MONTH :</b> <?php 

  $year_val = date('Y');
  $month_val =date('m');
  echo $month_val; ?></span>

  <span><b>  YEAR :</b>
<?php 

  echo $year_val; ?></span>
  </p>
        
                                        <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                                 <th>Sl.No.</th>
                                               <th>Visit Date</th>
                                                <th>No of firms/visitors</th>
                                               
                                                <th>Operation</th>

                                                  
                                            </tr> 
                                        </thead> 
                                         <tbody >                                       
                          <?php
                          

                       $query= mysqli_query($con,"SELECT visitor_id, id ,DATE(visitor_date) as mydate, count(*) as `No_Of_Visitors` FROM rtl_add_visitor WHERE MONTH(DATE(visitor_date))='$month_val' AND YEAR(DATE(visitor_date))='$year_val'  Group By mydate order by mydate desc");
   // $fetch=mysqli_fetch_object($query);
                            
                                      $i=1;
                                      //echo $query;

                                      while($fetch=mysqli_fetch_object($query)){
                                       ?>


                                        <tr style="background-color:#f5f0f4;" > 

                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $fetch->mydate; ?></td>
                                                    <td><?php echo $fetch->No_Of_Visitors; ?></td>
                                                    
                                                    <td><a href="view_visitor_dtls_by_date.php?date=<?php echo $fetch->mydate; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a><!--&visitor_id=<?php //echo $fetch->visitor_id; ?>-->

                                            </td>
                            
                    
                                        </tr> 
                              <?php $i++; }  
                            ?>
                                  </tbody>
                                    </table>
                        </div>
                       
          
           </div>
         </div>


           </div>
    <!-- /#page-wrapper -->
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>





