<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Collection Module <Module name for which is it used>
# Page Name: bill_conversion.php <self page name>
# About Page: This page is used for bill conversion of project and cmc.
        
# Creation By: Ashutosh Mohanty <who created the page>
# Creation Date: 2020-10-15 <page creation date>

# Modification By: Ashutosh Mohanty <who recently modified this page>
# Modification Date: 2021-08-10 <page modification date>

# Linked Page(s): check.php, check1.php,check_cmc.php <pages name that link with this page>
# Database Tables: prj_project,prj_subproject <tables name that link with this page>

-->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Bill Coversion : Suryam Group</title>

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
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>


<style>
/* panel */ 
.panel {margin-top: 25px;}
.panel .panel-heading { padding: 5px 5px 0 5px;}
.panel .nav-tabs {border-bottom: none;}

/* inactive tabs */ 
.ss > li > a               { background-color: #f5f5f5; color: #676767; border-color: #dddddd; border-width: 1px; padding: 5px 15px; line-height: 2; -webkit-transition: all 0.75s; -moz-transition: all 0.75s; transition: all 0.75s; }} 
.ss > li > a:active        { background-color: #f5f5f5; color: #676767;}
.ss > li > a:focus         { background-color: #f5f5f5; color: #676767;} 
.ss > li > a:hover         { background-color: #eeeeee; color: #676767; border-color: #dddddd;} 

/* active tabs */ 
.nav > li.active > a:hover  {color: #222222;} 


/* buttons */ 
/*.btn-default.btn-outline:active,
.btn-default.btn-outline:focus, 
.btn-default.btn-outline        { color: #676767; border-color: #676767; background-color: transparent; border-width: 2px; -webkit-transition: all 0.25s; -moz-transition: all 0.25s; transition: all 0.25s;}   
.btn-default.btn-outline:hover  { color: #000000; border-color: #000000; background-color: transparent; border-width: 2px; -webkit-transition: all 0.75s; -moz-transition: all 0.75s; transition: all 0.75s; } */


    </style>
    
    </head>
    <body>
<script>
        $(document).ready(function(){
            $('#proj').change(function(){
                project = $(this).val();
                //alert(project);
                if(project != ''){
                    $.ajax({
                        url:'check.php',
                        data:{pro_id:project},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            $('#ss').html(sd);
                          
                        }

                    });
                }
            });

            
        });
    </script>
    <script>
        $(document).ready(function(){
            $('#proj1').change(function(){
                project = $(this).val();
                //alert(project);
                if(project != ''){
                    $.ajax({
                        url:'check.php',
                        data:{pro_id:project},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            $('#ss1').html(sd);
                          
                        }

                    });
                }
            });

            
        });
    </script>
        <script>
        $(document).ready(function(){
            //$('#proj1').change(function(){ for 
                project1 = '<?php echo $_GET['project'];?>';
                //alert(project);
                if(project1 != ''){
                    $.ajax({
                        url:'check.php',
                        data:{pro_id:project1},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            $('#ss1').html(sd);
                          
                        }

                    });
                }
            //});

            
        });
    </script>
           <script>
        $(document).ready(function(){
            //$('#proj1').change(function(){ for 
                project = '<?php echo $_GET['prj'];?>';
                //alert(project);
                if(project != ''){
                    $.ajax({
                        url:'check.php',
                        data:{pro_id:project},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            $('#ss').html(sd);
                          
                        }

                    });
                }
            //});

            
        });
    </script>
            <script>
        $(document).ready(function(){
            //$('#proj1').change(function(){
                project1 = '<?php echo $_GET['projectpro'];?>';
               subproject1 = '<?php echo $_GET['subprojectpro'];?>';
               
                 //$('#ss1').val(subproject);
                 //$('#ss1 option[value=subproject]').attr('selected','selected');
                if(project1 != ''){
                    $.ajax({
                        url:'check.php',
                        data:{pro_id:project1},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            $('#ss1').html(sd);
                            //alert(sd);
                            $('#ss1').val(subproject1)
                           //alert($('#ss1').val());
                        }

                    });
                }
            //});

            
        });
    </script>
<script>
        $(document).ready(function(){
            //$('#proj1').change(function(){
                project = '<?php echo $_GET['prjpro'];?>';
               subproject = '<?php echo $_GET['sub_pro'];?>';
               
                 //$('#ss1').val(subproject);
                 //$('#ss1 option[value=subproject]').attr('selected','selected');
                if(project != ''){
                    $.ajax({
                        url:'check.php',
                        data:{pro_id:project},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            $('#ss').html(sd);
                            //alert(sd);
                            $('#ss').val(subproject)
                           //alert($('#ss1').val());
                        }

                    });
                }
            //});

            
        });
    </script>
    <script>
        $(document).ready(function(){
            $('#proj').change(function(){
                project = $(this).val();
                if($('li.item1').hasClass('active')){
                    var tab_item  = $('li.item1').attr('class');
                    var rem = tab_item.slice(0,5);
                   //alert(rem);
                }
                if(project != ''){
                    $.ajax({
                        url:'check1.php',
                        data:{pro_id:project,tab_type:rem},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            
                            $('#ssd').html(sd);
                        }

                    });
                }
            });

            
        });
    </script>
    <script>
        $(document).ready(function(){
            $('#proj1').change(function(){
                project = $(this).val();
                if($('li.item2').hasClass('active')){
                    var tab_item  = $('li.item2').attr('class');
                    var rem = tab_item.slice(0,5);
                   //alert(rem);
                }
                //alert(project);
                if(project != ''){
                    $.ajax({
                        url:'check_cmc.php',
                        data:{pro_id:project,tab_type:rem},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            
                            $('#ssd1').html(sd);
                        }

                    });
                }
            });

            
        });
    </script>
    <script>
        $(document).ready(function(){
            $('#ss').change(function(){
                subproject = $(this).val();
                project = $('#proj').val();
                //alert(project);
                 if($('li.item1').hasClass('active')){
                    var tab_item  = $('li.item1').attr('class');
                    var rem = tab_item.slice(0,5);
                   //alert(rem);
                }
                if(subproject != ''){
                    $.ajax({
                        url:'check1.php',
                        data:{sub_id:subproject,prj_id:project,tab_type:rem},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            
                            $('#ssd').html(sd);
                        }

                    });
                }
            });

            
        });
    </script>
    <script>
        $(document).ready(function(){
            $('#ss1').change(function(){
                subproject = $(this).val();
                project1 = $('#proj1').val();
                if($('li.item2').hasClass('active')){
                    var tab_item  = $('li.item2').attr('class');
                    var rem = tab_item.slice(0,5);
                   //alert(rem);
                }
                if(subproject != ''){
                    $.ajax({
                        url:'check_cmc.php',
                        data:{sub_id:subproject,prj_id:project1,tab_type:rem},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            
                            $('#ssd1').html(sd);
                        }

                    });
                }
            });

            
        });
    </script>


        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Bill Conversion</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
			

            
                <div class="col-md-12"> 
                        
                    <div class="panel panel-default panel-fade">
                    
                        <div class="panel-heading">
                       
                            <span class="panel-title">
                            
                                <div class="pull-left">
                                
                                <ul class="nav nav-tabs ss">
                                    <li class="item1 active"><a href="#project" data-toggle="tab"><i class="fa fa-briefcase fa-fw"></i>PROJECT</a></li>
                                    <li class="item2"><a href="#cmc" data-toggle="tab"><span class="glyphicon glyphicon-cog"></span></i>CMC</a></li>
                                   <!--  <li><a href="#resco" data-toggle="tab"><i class="glyphicon glyphicon-list"></i>RESCO</a></li> -->
                                </ul>
                                    
                                </div>
                                <script>
                                    $(document).ready(function(){
                                       
                                     var tabname = '<?php echo $_GET['tab'];?>'; //for project
                                     var project = '<?php echo $_GET['project'];?>';
                                     var subproject = '<?php echo $_GET['subproject'];?>';
                                             
                                     var tab =  '<?php echo "." .$_GET['tab'];?>';
                                        if(tabname == 'item2'){
                                           
                                            $('li.active').removeClass('active'); 
                                            $(tab).addClass('active');
                                            $('#project').removeClass('active');
                                             $('#cmc').addClass('active in');

                                           
                                            //$('#ss1').val('');
                                            if(project != ''){

                                                $.ajax({
                                                    url:'check_cmc.php',
                                                    data:{pro_id:project,tab_type:tabname},
                                                    type:'POST',
                                                    success:function(bat){
                                                        var sd = $.trim(bat);
                                                        
                                                        $('#ssd1').html(sd);
                                                    }

                                                });
                                                  $('#proj1').val(project);
                                               }
                                              

                                        }
                                       // alert(project)
                                       //  $('.tab').addClass('active');

                                    });
                                </script>
                                <script>
                                    $(document).ready(function(){
                                       
                                     var tabname = '<?php echo $_GET['tabn'];?>'; //for project
                                     var project = '<?php echo $_GET['prj'];?>';
                                    var subproject = '<?php echo $_GET['subprj'];?>';
                                             
                                    var tab =  '<?php echo "." .$_GET['tabn'];?>';
                                        if(tabname == 'item1'){
                                          $('#proj').val(project);
                                           
                                            //$('#ss1').val('');
                                            if(project != ''){

                                                $.ajax({
                                                    url:'check1.php',
                                                    data:{pro_id:project,tab_type:tabname},
                                                    type:'POST',
                                                    success:function(bat){
                                                        var sd = $.trim(bat);
                                                        
                                                        $('#ssd').html(sd);
                                                    }

                                                });
                                                  
                                               }
                                              

                                        }
                                       // alert(project)
                                       //  $('.tab').addClass('active');

                                    });
                                </script>
                                    <script>
                                    $(document).ready(function(){
                                       
                                     var tabname = '<?php echo $_GET['tabpro'];?>'; //for sub project
                                     var project = '<?php echo $_GET['projectpro'];?>';
                                    var subproject = '<?php echo $_GET['subprojectpro'];?>';
                                             
                                    var tab =  '<?php echo "." .$_GET['tabpro'];?>';
                                        if(tabname == 'item2'){
                                           
                                            $('li.active').removeClass('active'); 
                                            $(tab).addClass('active');
                                            $('#project').removeClass('active');
                                             $('#cmc').addClass('active in');

                                          
                                            if(subproject != ''){
                                                     $('#proj1').val(project);
                                                     //$('#ss1').val(subproject);
                                                $.ajax({
                                                    url:'check_cmc.php',
                                                    data:{prj_id:project,tab_type:tabname,sub_id:subproject},
                                                    type:'POST',
                                                    success:function(bat){
                                                        var sd = $.trim(bat);
                                                        
                                                        $('#ssd1').html(sd);
                                                    }

                                                });
                                                 
                                               }
                                              

                                        }
                                       // alert(project)
                                       //  $('.tab').addClass('active');

                                    });
                                </script>
                                     <script>
                                    $(document).ready(function(){
                                       
                                     var tabname = '<?php echo $_GET['tabnpro'];?>'; //for sub project of project tab
                                     var project = '<?php echo $_GET['prjpro'];?>';
                                    var subproject = '<?php echo $_GET['sub_pro'];?>';
                                             
                                    var tab =  '<?php echo "." .$_GET['tabnpro'];?>';
                                        if(tabname == 'item1'){
                                           
                                            // $('li.active').removeClass('active'); 
                                            // $(tab).addClass('active');
                                            // $('#project').removeClass('active');
                                            //  $('#cmc').addClass('active in');
                                            if(subproject != ''){
                                                     $('#proj').val(project);
                                                     //$('#ss1').val(subproject);
                                                $.ajax({
                                                    url:'check1.php',
                                                    data:{prj_id:project,tab_type:tabname,sub_id:subproject},
                                                    type:'POST',
                                                    success:function(bat){
                                                        var sd = $.trim(bat);
                                                        
                                                        $('#ssd').html(sd);
                                                    }

                                                });
                                                 
                                               }
                                              

                                        }
                                       // alert(project)
                                       //  $('.tab').addClass('active');

                                    });
                                </script>
                                
                                <div class="btn-group pull-right">
                                    <div class="btn-group">
                                        <a href="#" class="btn  dropdown-toggle" data-toggle="dropdown">
                                            <span class="glyphicon glyphicon-refresh" onclick="window.location.href='bill_conversion.php'"></span>
                                        </a>
                                      
                                    </div>
                                </div>

                                <div class="clearfix"></div>

                            </span>
                            
                        </div>

                        <div class="panel-body">
                        
                                    
                            <div class="tab-content">
                            
                                               

        
                                 <div class="tab-pane fade in active" id="project">
                                    <h3>Project</h3>
                                  <div class="row">
                                      <div class="col-md-4">
                                         Project: <select name="project" id="proj" class="form-control">
                                <option value="">SELECT PROJECT</option>
                                <?php
                                $sql = "SELECT * FROM prj_project WHERE status='1' ORDER BY pname ASC";
                                $res = mysqli_query($con,$sql);
                                while($row = mysqli_fetch_object($res)) { ?>
                                <option value="<?php echo $row->id;?>"><?php echo $row->pname;?></option>
                                <?php 
                            }
                                ?>
                            </select><br><br>
                                      </div>
                                      <div class="col-md-4">
                                        SubProject:<select id="ss" class="form-control">
                                            
                                        </select>
                                          
                                      </div>
                                  </div>
                                    <div class="panel-body">
                                <div class="table-responsive" id="ssd">
                                    


                                </div>
                                <!-- /.table-responsive -->
                            </div>
                                </div>
                            
                                                    
                                    <div class="tab-pane fade" id="cmc">
                                <h3>CMC</h3>                              
                                <div class="row">
                                      <div class="col-md-4">
                                         Project: <select name="project" id="proj1" class="form-control">
                                <option value="">SELECT PROJECT</option>
                                <?php
                                $sql = "SELECT * FROM prj_project WHERE status='1' ORDER BY pname ASC";
                                $res = mysqli_query($con,$sql);
                                while($row = mysqli_fetch_object($res)) { ?>
                                <option value="<?php echo $row->id;?>"><?php echo $row->pname;?></option>
                                <?php 
                            }
                                ?>
                            </select><br><br>
                                      </div>
                                      <div class="col-md-4">
                                        SubProject:<select id="ss1" class="form-control">
                                            
                                        </select>
                                          
                                      </div>
                                  </div>
                                         <div class="panel-body">
                                <div class="table-responsive" id="ssd1">
                                    


                                </div>
                                <!-- /.table-responsive -->
                            </div>
                                </div>
                                
                           <!--      <div class="tab-pane fade" id="resco">
                                <h3>RESCO</h3>                                    
                                 <FORM ACTION="" METHOD="post">
                                    <INPUT TYPE="hidden" NAME="FormName" VALUE="PrintLetters">
                                    <TABLE class="table table-striped">
                                    <THEAD>
                                        <TR><TH>Print</TH><TH style="text-align:left">Subscription</TH><TH style="text-align:left">Venue</TH><TH>Date/Time</TH><TH>Quantity</TH></TR>
                                    </THEAD>
                                    <TBODY>
                                        <TR><TD><INPUT TYPE="checkbox" NAME="EventCode" VALUE=588031></TD><TD>Season Subscription (Winter)</TD><TD>Downtown Theater</TD><TD>1/1/2015 12:00 PM</TD><TD>8</TD></TR>
                                        <TR><TD><INPUT TYPE="checkbox" NAME="EventCode" VALUE=588031></TD><TD>Season Subscription (Spring)</TD><TD>Downtown Theater</TD><TD>1/1/2015 12:00 PM</TD><TD>8</TD></TR>
                                        <TR><TD><INPUT TYPE="checkbox" NAME="EventCode" VALUE=588031></TD><TD>Season Subscription (Summer)</TD><TD>Downtown Theater</TD><TD>1/1/2015 12:00 PM</TD><TD>8</TD></TR>
                                        <TR><TD><INPUT TYPE="checkbox" NAME="EventCode" VALUE=588031></TD><TD>Season Subscription (Fall)</TD><TD>Downtown Theater</TD><TD>1/1/2015 12:00 PM</TD><TD>8</TD></TR>
                                    </TBODY>
                                    </TABLE>
                                    Select events and click below<BR><BR>
                                    <INPUT TYPE="submit" CLASS="btn btn-outline btn-default" VALUE="Submit">
                                </FORM>
                                </div> -->

                            </div>
                            
                        </div>

                    </div>
                        
                </div>
                        
    
            

            
            <footer>
            
                <!--#INCLUDE VIRTUAL="FooterInclude.asp"--> 
                
               <!--  <script src="https://code.jquery.com/jquery-1.9.1.js" type="text/javascript" ></script>
                <script src="https://netdna.bootstrapcdn.com/bootstrap/3.1.1/js/bootstrap.min.js"></script>
                <script src="http://cdn.jsdelivr.net/jquery.easytabs/3.2.0/jquery.easytabs.min.js" type="text/javascript"></script> -->
                
                <script>
 
$('a.btn.btn-default').hover(function(e) {
$('a.btn.dropdown-toggle').trigger(e.type);
})
                </script>
                
                <script type="text/javascript">
                $(".display-fade").delay(25).animate({"opacity": "1"}, 800);
                $(".table-fade").delay(25).animate({"opacity": "1"}, 800);
                </script>
                
                <script type="text/javascript">
                var def="black";
                function showNotification(color)
                {
                    $( "#notification" ).removeClass(def);
                    $( "#notification" ).addClass(color);
                    def=color;
                    $( "#notification" ).fadeIn( "slow" );
                    //alert('hi');
                    $(".win8-notif-button").click(function()
                    {
                    //alert('hi');
                    $(".notification").fadeOut("slow");
                    });
                
                }
                </script>
                
            </footer>

        </body>
        					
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
