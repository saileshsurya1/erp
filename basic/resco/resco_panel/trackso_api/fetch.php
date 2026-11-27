<?php
// require_once('../../../auth.php');
// require_once('../../../config.php');
// //fetch.php


// $column = ;

// $query = "SELECT * FROM customer_table ";

// if(isset($_POST["search"]["value"]))
// {
// 	$query .= '
// 	WHERE customer_id LIKE "%'.$_POST["search"]["value"].'%" 
// 	OR customer_first_name LIKE "%'.$_POST["search"]["value"].'%" 
// 	OR customer_last_name LIKE "%'.$_POST["search"]["value"].'%" 
// 	OR customer_email LIKE "%'.$_POST["search"]["value"].'%" 
// 	OR customer_gender LIKE "%'.$_POST["search"]["value"].'%" 
// 	';
// }

// if(isset($_POST["order"]))
// {
// 	$query .= 'ORDER BY '.$column[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].' ';
// }
// else
// {
// 	$query .= 'ORDER BY customer_id DESC ';
// }

// $query1 = '';

// if($_POST["length"] != -1)
// {
// 	$query1 = 'LIMIT ' . $_POST['start'] . ', ' . $_POST['length'];
// }

// $statement = $connect->prepare($query);

// $statement->execute();

// $number_filter_row = $statement->rowCount();

// $result = $connect->query($query . $query1);

// $data = array();

// foreach($result as $row)
// {
// 	$sub_array = array();
// 	$sub_array[] = $row['customer_id'];
// 	$sub_array[] = $row['customer_first_name'];
// 	$sub_array[] = $row['customer_last_name'];
// 	$sub_array[] = $row['customer_email'];
// 	$sub_array[] = $row['customer_gender'];
// 	$data[] = $sub_array;
// }

// function count_all_data($connect)
// {
// 	$query = "SELECT * FROM customer_table";

// 	$statement = $connect->prepare($query);

// 	$statement->execute();

// 	return $statement->rowCount();
// }

// $output = array(
// 	"draw"		=>	intval($_POST["draw"]),
// 	"recordsTotal"	=>	count_all_data($connect),
// 	"recordsFiltered"	=>	$number_filter_row,
// 	"data"	=>	$data
// );

// echo json_encode($output);

?>
<!-- <script type="text/javascript">
var expanded = false;

function showCheckboxes() {
  var checkboxes = document.getElementById("checkboxes");
  if (!expanded) {
    checkboxes.style.display = "block";
    expanded = true;
  } else {
    checkboxes.style.display = "none";
    expanded = false;
  }
}
</script>
<style type="text/css">
.multiselect {
  width: 200px;
}

.selectBox {
  position: relative;
}

.selectBox select {
  width: 100%;
  font-weight: bold;
}

.overSelect {
  position: absolute;
  left: 0;
  right: 0;
  top: 0;
  bottom: 0;
}

#checkboxes {
  display: none;
  border: 1px #dadada solid;
}

#checkboxes label {
  display: block;
}

#checkboxes label:hover {
  background-color: #1e90ff;
}
</style>
<form>
  <div class="multiselect">
    <div class="selectBox" onclick="showCheckboxes()">
      <select>
        <option>Select an option</option>
      </select>
      <div class="overSelect"></div>
    </div>
    <div id="checkboxes">
      <label for="one">
        <input type="checkbox" id="one" />First checkbox</label>
      <label for="two">
        <input type="checkbox" id="two" />Second checkbox</label>
      <label for="three">
        <input type="checkbox" id="three" />Third checkbox</label>
    </div>
  </div>
</form> -->

<!-- <html>
<head>

<title>jQuery Multi Select Dropdown with Checkboxes</title>

<link href="https://unpkg.com/bootstrap@3.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<script src="https://unpkg.com/jquery@3.3.1/dist/jquery.min.js"></script>
<script src="https://unpkg.com/bootstrap@3.3.2/dist/js/bootstrap.min.js"></script>
<script src="https://unpkg.com/bootstrap-multiselect@0.9.13/dist/js/bootstrap-multiselect.js"></script>
<link href="https://unpkg.com/bootstrap-multiselect@0.9.13/dist/css/bootstrap-multiselect.css" rel="stylesheet"/>

</head>

<body>

<form id="form1">

<div style="padding:20px">

<select id="chkveg" multiple="multiple">
    
    <option value="cheese">Cheese</option>
    <option value="tomatoes">Tomatoes</option>
    <option value="mozarella">Mozzarella</option>
    <option value="mushrooms">Mushrooms</option>
    <option value="pepperoni">Pepperoni</option>
    <option value="onions">Onions</option>

</select>

<br /><br />

<input type="button" id="btnget" value="Get Selected Values" />

<script type="text/javascript">

$(function() {

  $('#chkveg').multiselect({
    includeSelectAllOption: true
  });

  $('#btnget').click(function() {
    alert($('#chkveg').val());
  });
});

</script>
<style type="text/css">
	.multiselect-container>li>a>label {
  padding: 4px 20px 3px 20px;
}
</style>
</div>

</form>

</body>
</html>
 -->

   <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
  <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css">


<div class="">
  <strong>Select Language:</strong>
    <select id="multiple-checkboxes" multiple="multiple">
        <option value="php">PHP</option>
        <option value="javascript">JavaScript</option>
        <option value="java">Java</option>
        <option value="sql">SQL</option>
        <option value="jquery">Jquery</option>
        <option value=".net">.Net</option>
    </select>
</div>
<script type="text/javascript">
   $(document).ready(function() {
        $('#multiple-checkboxes').multiselect({
          includeSelectAllOption: true,
        });
    });
</script>