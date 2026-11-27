<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Unit Data Details : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <!-- MetisMenu CSS -->
      <link href="../../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -hhhhhhhh--->
      <link href="../../../css/bootstrap.min.css" rel="stylesheet">
      <!-- <script src="../../../js/jquery.min.js"></script>
      <script src="../../../js/bootstrap.min.js"></script> -->
      <!-- <link href="https://unpkg.com/bootstrap@3.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/> -->
      <script src="https://unpkg.com/jquery@3.3.1/dist/jquery.min.js"></script>
      <script src="https://unpkg.com/bootstrap@3.3.2/dist/js/bootstrap.min.js"></script>
     <!--  <script src="https://unpkg.com/bootstrap-multiselect@0.9.13/dist/js/bootstrap-multiselect.js"></script>
      <link href="https://unpkg.com/bootstrap-multiselect@0.9.13/dist/css/bootstrap-multiselect.css" rel="stylesheet"/> -->
      <!------------------------>

      <link rel="shortcut icon" href="../../../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->
      <!-- Custom CSS -->
      <link href="../../../css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../../../js/clock.js" type="text/javascript"></script>
      <!--Choosen typing select style-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">

      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- <script src="multiselect/jquery.multiselect.js"></script>
      <link rel="stylesheet" href="multiselect/jquery.multiselect.css"> -->
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
      
      <!--//Clock-->
      <script>
        $(document).ready(function() { 
          startclock ();
        })
      </script>

      <script>
        $(document).ready(function() {
          $('#maintain_table1,#maintain_table2,#maintain_table3').DataTable({
              responsive: true,
              pagingType: "full_numbers",
              
              "bDestroy": true
          });
        });
      </script>
      <script type="text/javascript">
        $(document).ready(function(){
          // var dataTable = $('#example').DataTable({
          //   // "processing" : true,
          //   // "serverSide" : true,
          //   paging: true,
          //   "order" : [],
          //   "ajax" : {
          //     url:"fetch.php",
          //     type:"POST"
          //   }
          // });
        
          $('#column_name').selectpicker();

          $('#column_name').change(function(){

            // var all_column = ["0", "1", "2", "3", "4"];
            //var all_column = $('#column_name option:selected').text();
            var all_column = $('#column_name').val();
            alert(all_column);
            var remove_column = $('#column_name').val();
            //var remove_column = $('#column_name option:selected').text();

            var remaining_column = all_column.filter(function(obj) { return remove_column.indexOf(obj) == -1; });

            dataTable.columns(remove_column).visible(false);

            dataTable.columns(remaining_column).visible(true);

          });

        }); 
      </script>
      <script>
        // $(function() {
        //   $('#column_name').multiselect({
        //     includeSelectAllOption: true
        //   });

        //   // $('#column_name').click(function() {
        //   //   alert($('#column_name').val());
        //   // });
        // });
      </script>
      <style>
        @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
      .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
      .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
      .content-quality{float:left;width:193px;}
      .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
      .content-quality p span{display:block;}
      .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
      .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
      .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
      .tabtop .active a:hover{color:#fff !important;}
      .tabtop .active a{background-color:#5cb85c !important;color:#FFF !important;}
      .margin-tops{margin-top:30px;}
      .tabtop li a:last-child{padding:10px 22px;}
      .thbada{padding:10px 28px !important;}
      section p{font-family:'Lato', sans-serif;}
      .margin-tops4{margin-top:20px;}
      .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
      .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
      .services a:hover{color:#000;}
      .services h1{margin-top:0px !important;}
      .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
      </style>
      <script>
        $(function(){
          $('#datepicker1, #datepicker2').datetimepicker({
            format:'YYYY-MM-DD',
          });
        });
        // function datsrch()
        // {
        //   var org = $("#org").val();
        //   var fdt=$("#fdt").val();
        //   var tdt = $("#tdt").val();
        //   //alert(" org = "+org+" fdt = "+fdt+" tdt = "+tdt);    
        //   //window.location='cheqduelist.php';
        //   if(org!='' && fdt!='' && tdt!='' ){
        //     //alert("booooyuuu");
        //     window.location='cheqduelist.php?org='+org+'&fdt='+fdt+"&tdt="+tdt;
        //   }else if(org!='' && fdt=='' && tdt=='' ){
        //     //alert("brtyyuuu");
        //     window.location='cheqduelist.php?org='+org;
        //   }else if(org=='' && fdt!='' && tdt!=''){
        //     //alert("hju");
        //     window.location='cheqduelist.php?fdt='+fdt+'&tdt='+tdt;
        //   }else{
        //     //alert("bhu");
        //     window.location='cheqduelist.php';
        //   }
        // }
      </script>
      <script>
        function GetDataFromDB(tab_type)
        {
         //alert(tab_type);
          var unit_key = '<?php echo $_GET['unit_key'] ?>';
          //alert(unit_key);
          $.post('get_unitwise_parmdtls.php',
          {
              tab_type: tab_type,
              unit_key:unit_key
          },
          function(data, status){
            //var response = JSON.parse(data);
            //$.each(response, function(key,value) {
            //   alert(value.aplicbl_date);
            // });
            //alert(data);
            $('#tab_default3').html(data);
          });
        }
      </script>
      </head>
      <body>
        <div id="wrapper">
          <!-- Navigation -->
          <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../../../header.php'); // include Header Portion ?>
            <?php require_once('../../../menu.php'); // include Menu Portion ?>
          </nav>

          <div id="page-wrapper">
            <div class="row">
              <div class="col-lg-12">
                
            </div>
          </div>
          <div class="panel-heading" style="height: 40px;">
            <span>
                  <button onClick='javascript:history.go(-1)' class="btn btn-warning" style="font-weight: bold; float: right;margin-top: 30px;">Back to List</button>
                </span>
          </div> 
          <!-- /.row -->
          <div class="row" style="margin-top:25px;">
            <?php //if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?> 
            <!-- Body Starts Here -->    
            <div class="tabbable-panel">
              <div class="tabbable-line">
                <ul class="nav nav-tabs tabtop">
                  <li class="active"><a href="#tab_default1" data-toggle="tab">DATA</a></li>
                  <li> <a href="#tab_default2" data-toggle="tab">Parameters</a></li>
                  <li> <a href="#tab_default3" data-toggle="tab" onclick="GetDataFromDB('details');">Details</a></li>
                </ul>
                <div class="tab-content margin-tops">
                  <!-- /.row -->
                  <div class="tab-pane fade in active" id="tab_default1">
                    <div class="col-lg-12">
                      <div class="panel panel-default">
                        <div class="panel-heading" style="height: 70px;">
                          <div class="col-lg-12">
                            <div class="col-lg-3">
                              <form name='search' method='POST'>
                                <select name="column_name[]" id="column_name" class="form-control" multiple="multiple">
                                  <?php 
                                  $get_untparm = mysqli_query($con, "SELECT * FROM `resco_trckso_parm` WHERE unitkey_id='".$_GET['unit_key']."'");
                                  while($fetch = mysqli_fetch_object($get_untparm))
                                  {
                                    
                                  ?>
                                  <!-- <a class="toggle-vis" data-column="0"><?php echo $fetch->paramere_nm; ?></a>  -->
                                  <option value='<?php echo $fetch->parm_nm; ?>'><?php echo $fetch->parm_nm; ?></option>
                                  
                                  <?php
                                  }   
                                  ?>
                                </select>
                              </form>
                            </div> 
                          </div>
                        </div>
                        <!-- <div class="panel-heading" style="height: 70px;"> -->
                          <?php 
                          // $adtn="";
                          // $finhdid = array("13","8","216");    // Financial Dept Approval IDs
                          //             // Sambit = 328  Aurobinda sir=13  Jems sir=8 43=samarendra sangram sir
                          // if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
                          //     $adtn=1;
                          //   }
                          ?>
                          <!-- <div class="row">
                            <div class="col-lg-12">
                              <div class="col-lg-3"></div>
                              <div class="col-lg-9">
                                <table>
                                  <tr>
                                    <form name='search' method='get'>
                                      <td><h5>Search</h5></td> 
                                      <td width="1%"></td>
                                      <td>                        
                                        <select name="org" id="org" class="form-control" onchange="datsrch()">
                                        <?php
                                        if(isset($_GET['org'])){
                                          $orgisatn=$_GET['org'];
                                          if($orgisatn!=''){
                                            $orgnm=mysqli_query($con,"select * from prj_organisation where `status`='1' and id='$orgisatn'");
                                            $orgdetl=mysqli_fetch_object($orgnm);
                                          echo "<option value='".$orgdetl->id."'>".$orgdetl->organisation."</option>";
                                          }
                                           
                                        } ?>
                                        <option value="">---SELECT ORGANISATION---</option>
                                        <?php
                                        $sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                                        while($rr = mysqli_fetch_object($sqll))
                                        { 
                                        $ids = $rr->id;
                                        $organisation = $rr->organisation;
                                        ?>
                                        <option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option>
                                        <?php } ?>
                                        </select>
                                      </td>
                                      <td width="1%"></td>
                                      <td><h5>From Date : </h5></td>
                                      <td width="1%"></td>
                                      <td>
                                        <div class="input-group"  id='datepicker1'>
                                          <input type="text" name="fdt" id="fdt" class="form-control" value="<?php if(isset($_GET['fdt']) || isset($_GET['tdt'])){ $fdt = $_GET['fdt'];  echo $fdt; } ?>" placeholder="From Date" autocomplete="off" required>
                                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                        </div>
                                      </td>
                                      <td width="1%"></td>
                                      <td><h5> Date To : </h5></td>
                                      <td width="1%"></td>
                                      <td>
                                        <div class="input-group"  id='datepicker2'>
                                          <input type="text" name="tdt" id="tdt" class="form-control" value="<?php if(isset($_GET['fdt']) || isset($_GET['tdt'])){ $tdt = $_GET['tdt']; echo $tdt; }?>" placeholder="To Date" autocomplete="off" required>
                                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                        </div>
                                      </td>
                                      <td width="1%"></td>
                                      <td>
                                        <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success" onclick="datsrch();">
                                      </td>
                                    </form>
                                    <?php 
                                    if(isset($_GET['fdt']) || isset($_GET['tdt']) || isset($_GET['org'])){ ?>
                                      <td style="text-align:center;" width="1%"></td>
                                      <td align="center">
                                        <button onclick="javascript:location.href='cheqduelist.php'" class="btn btn-primary">Refresh</button>
                                      </td>
                                    <?php 
                                    } ?>
                                  </tr>
                                </table>
                              </div>
                            </div>
                          </div>                
                        </div> -->
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                          <div class="table-responsive">
                            <table class="table table-striped" id="maintain_table2">
                              <thead> 
                                <?php
                                $get_untparm = mysqli_query($con, "SELECT * FROM `resco_trckso_parm` WHERE unitkey_id='".$_GET['unit_key']."'");
                                  while($fetch = mysqli_fetch_object($get_untparm))
                                  {
                                    $parm_nm = $fetch->parm_nm;
                                    $parm_nm1[] = str_replace(' ', '_', $parm_nm);
                                    
                                    
                                  }
                                  $columns = '`'.implode('`, `', $parm_nm1).'`';
                                  $columns1 = implode(', ', $parm_nm1);
                                  $count_field = count($parm_nm1)+1; 
                                  $d = mysqli_query($con, "SELECT `trackso_date`, $columns FROM `resco_trackso_untdatadetails` WHERE unitkey_id='".$_GET['unit_key']."' ");
                                  echo "SELECT `trackso_date`, $columns FROM `resco_trackso_untdatadetails` WHERE unitkey_id='".$_GET['unit_key']."' "; 
                                  $cnt = 0;
                                  while ($row = mysqli_fetch_array($d)) {
                                    if ($cnt == 0) {
                                        $columns12 = array_keys($row);
                                        // echo '<tr><th>' . implode('</th><th>', $columns12) . '</th></tr>';
                                        echo '<tr><th>' . implode('</th><th>', $columns12) . '</th></tr>';
                                    }

                                    $cnt++;
                                    echo '<tr>';
                                    foreach ($row as $name => $value) {
                                      if ( $value == "" ) $value="&nbsp;";
                                        echo '<td> '.$value.' </td>'; 
                                      }

                                    echo '</tr>'; 
                                    }
                                 
                                ?>

                                <!-- <tr>
                                  <th>Timestamp</th> 
                                  <?php 
                                  // $get_untparm = mysqli_query($con, "SELECT * FROM `resco_trckso_parm` WHERE unitkey_id='".$_GET['unit_key']."'");
                                  // while($fetch = mysqli_fetch_object($get_untparm))
                                  // {
                                    
                                  ?>
                                  <a class="toggle-vis" data-column="0"><?php echo $fetch->paramere_nm; ?></a>  -->
                                  <!-- <th><?php echo $fetch->parm_nm; ?></th> -->
                                  
                                  <?php
                                  //}   
                                  ?>
                                </tr>  -->
                              </thead> 
                              <tbody>
                                <tr>
                                <?php
                                // $table = 'resco_trackso_untdatadetails'; /// get column name of table 
                                // $sql = 'DESCRIBE '.$table;
                                // $result = mysqli_query($con, $sql);
                                // $rows = array();
                                // while($row = mysqli_fetch_assoc($result)) {
                                //   $field = $row['Field'];
                                //   $cols[] = str_replace(' ', '_', $field);
                                // }
                                // //print_r($cols); die;
                                // $columns = implode(', ', $cols);
                                // $get_untparm = mysqli_query($con, "SELECT * FROM `resco_trckso_parm` WHERE unitkey_id='".$_GET['unit_key']."'");
                                // while($fetch = mysqli_fetch_object($get_untparm))
                                // { 
                                //   $parm_nm = $fetch->parm_nm;
                                //   $parm_nm1 = str_replace(' ', '_', $parm_nm);
                                //   if($columns == $parm_nm1){
                                //     echo "dgrkg";
                                //   }
                                ?>
                                
                                 <!--  <td></td> -->
                                
                                <?php
                                //}
                                ?>
                                </tr>
                                <!-- <tr> -->

                                  <!-- <td>SNO.</td> 
                                  <td></td> -->
                                  <?php 
                                  // $table = 'resco_trackso_untdatadetails'; /// get column name of table 
                                  // $sql = 'DESCRIBE '.$table;
                                  // $result = mysqli_query($con, $sql);
                                  // $rows = array();
                                  // while($row = mysqli_fetch_assoc($result)) {
                                  //   $field = $row['Field'];
                                  //   $cols[] = str_replace(' ', '_', $field);
                                  // }
                                  // //print_r($cols); die;
                                  // $columns = implode(', ', $cols);
                                  // $get_untparm = mysqli_query($con, "SELECT * FROM `resco_trckso_parm` WHERE unitkey_id='".$_GET['unit_key']."'");
                                  // while($fetch = mysqli_fetch_object($get_untparm))
                                  // {
                                  //   $parm_nm = $fetch->parm_nm;
                                  //   $parm_nm1[] = str_replace(' ', '_', $parm_nm);
                                    
                                    
                                  // }
                                  // $columns = '`'.implode('`, `', $parm_nm1).'`';
                                  // $columns1 = implode(', ', $parm_nm1);
                                  // $count_field = count($parm_nm1)+1;   
                                  //$columns = implode(', ', $parm_nm1);
                                  //print_r($parm_nm1);
                                  ?>
                                  <!-- <a class="toggle-vis" data-column="0"><?php echo $fetch->paramere_nm; ?></a>  -->
                                  <?php
                                  // $d = mysqli_query($con, "SELECT `trackso_date`, $columns FROM `resco_trackso_untdatadetails` WHERE unitkey_id='".$_GET['unit_key']."' ");
                                  // echo "SELECT `trackso_date`, $columns FROM `resco_trackso_untdatadetails` WHERE unitkey_id='".$_GET['unit_key']."' ";
                                  // while($fieldinfo  = mysqli_fetch_array($d)) {
                                    //$cols1[] = $row['Field'];
                                  //}
                                    // if($columns ==)
                                    // {
                                    // for($i=0;$i<$count_field;$i++)
                                    // {
                                  ?>
                                  <tr>
                                    <!-- <td><?php echo $fieldinfo->trackso_date; ?></td>
                                    <td><?php echo $columns1; ?> </td> -->
                                    <?php
                                    // foreach ($fieldinfo as $name => $value) {
                                    //   if ( $value == "" ) $value="&nbsp;";
                                    //   echo '<td> '.$value.' </td>'; 
                                    // }
                                    ?>
                                  </tr>
                                  <?php
                                    //}
                                  //} 
                                  //$columns = implode(', ', $parm_nm1);
                                  // print_r($columns);
                                  // foreach($parm_nm1 as $val){
                                  //   //if($val->)
                                  //   $get_parmval = mysqli_query($con, "SELECT * FROM `resco_trackso_untdatadetails` WHERE unitkey_id='".$_GET['unit_key']."'");
                                  //   while($row = mysqli_fetch_object($get_parmval)){
                                  //     if($row->trackso_date)
                                  //   }
                                  // }
                                  ?>
                                <!-- </tr> -->
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane fade in" id="tab_default2">
                    <div class="col-lg-12">
                      <div class="panel panel-default">
                        <div class="panel-heading">
                                  
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                          <div class="table-responsive">
                            <table class="table table-striped" id="maintain_table1">
                              <thead> 
                                <tr> 
                                  <th>SlNO</th>
                                  <th>Parameter</th>
                                  <th>Abbreviation</th>
                                  <th>Data Type</th>
                                  <th>Unit of Measure</th>
                                  <th>Derived Expression</th>
                                  <th>Description</th>
                                </tr> 
                              </thead> 
                                <?php
                                $unit_key = $_GET['unit_key'];
                                $category = $_GET['category'];
                                $i =0;
                                $get_untdtls = mysqli_query($con, "SELECT * FROM `resco_trckso_parm` WHERE unitkey_id='$unit_key' ORDER BY parm_nm Asc");
                                while($fetch = mysqli_fetch_object($get_untdtls))
                                { 
                                  $i++;
                                  ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->parm_nm; ?></td>
                                    <td></td>
                                    <td><?php echo $fetch->datatype; ?></td>
                                    <td><?php echo $fetch->unit_of_measur;?></td>
                                    <td></td>
                                    <td><?php echo $fetch->description; ?></td>
                                  </tr>
                                <?php 
                                }      
                                ?>
                              <tbody>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane fade in" id="tab_default3">
                    <div class="col-lg-12">
                      <!--get unit details-->
                    </div>
                  </div> 
                  <!------------------------------>
                  <!-- <select name="langOpt[]" multiple id="langOpt">
                    <option value="C++">C++</option>
                    <option value="C#">C#</option>
                    <option value="Java">Java</option>
                    <option value="Objective-C">Objective-C</option>
                    <option value="JavaScript">JavaScript</option>
                    <option value="Perl">Perl</option>
                    <option value="PHP">PHP</option>
                    <option value="Ruby on Rails">Ruby on Rails</option>
                    <option value="Android">Android</option>
                    <option value="iOS">iOS</option>
                    <option value="HTML">HTML</option>
                    <option value="XML">XML</option>
                  </select>    

                  <script>
                    $('#langOpt').multiselect({
                      columns: 1,
                      placeholder: 'Select Languages',
                      search: true,
                      selectAll: true
                    });
                  </script> -->
                  <!------------------------------>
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
      <?php require_once('../../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../../js/startmin.js"></script>
      <script type="text/javascript">
        $(function(){    
        //$("#column_name").chosen();
        });
      </script>
    </body>
  </html>

    
