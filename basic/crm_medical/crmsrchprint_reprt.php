<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['smtprint_treport']))
{
	$cond2='';
    $prdsrch='';
    $groupby='';
	$empid=$_REQUEST['empid'];
    if($empid=='ALL'){
        $cond2="WHERE x.status='1'  ";
    }else{
        $cond2="WHERE x.status='1' and  x.createdby_id='$empid' ";
    }
 if($_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')
    {
        $start_date=$_REQUEST['from_date'];
        $end_date=$_REQUEST['to_date'];
        $cond2.=" and DATE(x.`created_on`) between '$start_date' and '$end_date' ";
        
    }
    if($_REQUEST['colname']!='' and $_REQUEST['p_name']!='')
    {
        $colname=$_REQUEST['colname'];
        $p_name=$_REQUEST['p_name'];
        if($colname=='product'){
            $filed='y.prdct_id';
            $prdsrch="INNER JOIN crmmed_enquiry_prdcts y ON x.unique_id=y.unique_id";
            $groupby="group by y.`unique_id`";
        }
        if($colname=='product_category'){
            $filed='y.sub_prdct_id';
            $prdsrch="INNER JOIN crmmed_enquiry_prdcts y ON x.unique_id=y.unique_id";
            $groupby="group by y.`unique_id`";
        }
        if($colname=='stage'){
            $filed='x.sls_stg';
        }
        if($colname=='state'){
            $filed='x.state_id';
        }
        if($colname=='dist'){
            $filed='x.district_id';
        }
        if($colname=='date'){
            $filed='DATE(x.created_on)';
        }
        if($colname=='source'){
            $filed='x.portal_name';
        }

        $cond2.=" and $filed= '$p_name'";
    }
?>
<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       

        <title>Searched MIS : Suryam Group</title>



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

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

        <![endif]-->

        

         <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

        

        <link rel="shortcut icon" href="images/favicon.png" />



        <style>

            label{

                text-align: center;

            }

            .glyphicon{

                line-height: 0 !important;

            }

        </style>

        

<!-- DATETIMEPICKER CDNs -->

    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<!-- DATETIMEPICKER CDNs -->

        

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->



<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
</head>
<body onload="window.print();">
    <div class="panel-body">

         <div class="table-responsive">

            <table class="table table-striped">

                <thead> 

                    <tr> 

                        <th>#</th>
                        <th>Date</th>
                        <th>Searched By</th>
                        <th>Customer Name</th>
                        <th>Contact Person</th>
                        <th>Number</th>
                        <th>State</th>
                        <th>District</th>
                        <th>Segment</th>
                        <!-- <th>Product</th> -->
                        <th>Stage</th>
                        <th>Source</th>
                        <!-- <th>Enquiry Status</th> -->

                    </tr> 

                </thead>

                <tbody>

<?php
 $result = mysqli_query($con,"SELECT x.* FROM `crmmed_enquiry` x $prdsrch $cond2 $groupby ORDER BY x.`id` DESC ");
 $total_results = mysqli_num_rows($result);
   $i=1;

                    while($fetch=mysqli_fetch_object($result))

                        {
                            $uid = $fetch->unique_id;
                        //print_r($fetch) ;exit();
                            $produts='';
                            $subproduts='';
                            $sql_prd="SELECT x.*,y.`prdct_name`,z.`sub_prdct_nme`,a.`model_name`,a.`price`  FROM `crmmed_enquiry_prdcts` x,`crmmed_prdct_ctg` y,`crmmed_subprdct` z,`crmmed_product_details` a WHERE x.`prdct_id`=y.`id` AND x.`sub_prdct_id`=z.`id` AND x.`model_id`=a.`id` AND x.`unique_id`=".$uid." AND x.`status`='1' group by x.`prdct_id` ";
                            $res_prd = mysqli_query($con, $sql_prd);
                            while($fetch_prd = mysqli_fetch_object($res_prd)) {
                                $produts.=$fetch_prd->prdct_name.'<br>';
                                $subproduts.=$fetch_prd->sub_prdct_nme.'<br>';
                            }
?>
                <tr>

                    <td><?php echo $i; ?></td> 
                    <td><?php 
                    $dt=new DateTime($fetch->created_on);
                    echo $dt->format('Y-m-d'); ?></td> 

                    <td><?php echo getUserName($con,$fetch->createdby_id);  ?></td>
                    <td><?php echo $fetch->com_name;  ?></td>
                    <td><?php echo $fetch->custmr_name;  ?></td>
                    <td><?php echo $fetch->mob_no; ?></td>

                    <td><?php echo getStateName($con,$fetch->state_id);  ?></td>
                    <td><?php echo getDistName($con,$fetch->district_id); ?></td>


                    <td><?php echo $produts; ?></td> 

                    <!-- <td> <?php //echo $subproduts; ?></td> -->
                    <td> <?php echo $fetch->sls_stg; ?></td>
                    <td> <?php echo $fetch->portal_name; ?></td>
                </tr>
            <?php $i++; } ?>
            </tbody>

         </table>
     </div>
 </div>
 </body>

</html>
<?php

}
function getStateName($con,$stateid)
    {
        $sql="Select * from `crmwtp_state`  WHERE `status`='1' and  `id`=".$stateid;
        $res = mysqli_query($con , $sql);
        $row=mysqli_fetch_object($res);
        return $row->sname;
     
    }
    function getDistName($con,$distid)
    {
        $sql="Select * from `crmwtp_district`  WHERE `status`='1' and  `id`=".$distid;
        $res = mysqli_query($con , $sql);
        $row=mysqli_fetch_object($res);
        return $row->distname;
     
    }
    function getUserName($con,$cretdid)
    {
        $sql="Select * from `mstr_emp`  WHERE `status`='1' and  `id`=".$cretdid;
        $res = mysqli_query($con , $sql);
        $row=mysqli_fetch_object($res);
        return $row->fullname;
     
    }
?>