<?php
// if(isset($_POST['year'])){
//     $year = intval($_POST['year']);

//     // Create a DateTime object for the first day of the year
//     $date = new DateTime($year . '-01-01');

//     // Create an array to store Sundays
//     $sundays = array();

//     // Loop through each day of the year
//     while ($date->format('Y') == $year) {
//         // Check if the current day is a Sunday
//         if ($date->format('l') == 'Sunday') {
//             // Add the Sunday to the array
//             $sundays[] = $date->format('Y-m-d');
//         }

//         // Move to the next day
//         $date->modify('+1 day');
//     }

//     // Output the Sundays
//     foreach ($sundays as $sunday) {
//         echo $sunday . '<br>';
//     }
// } else {
//     // If the 'year' parameter is not set in the POST request
//     echo 'Please provide a valid year.';
// }
?>
<?php
// if(isset($_POST['year'])){
//     $year = intval($_POST['year']);

//     // Create a DateTime object for the first day of the year
//     $date = new DateTime($year . '-01-01');

//     // Create an array to store Sundays
//     $sundays = array();

//     // Loop through each day of the year
//     while ($date->format('Y') == $year) {
//         // Check if the current day is a Sunday
//         if ($date->format('l') == 'Sunday') {
//             // Add the Sunday to the array
//             $sundays[] = $date->format('Y-m-d');
//         }

//         // Move to the next day
//         $date->modify('+1 day');
//     }

//     // Output the Sundays as buttons
//     foreach ($sundays as $sunday) {
//         echo '<button class="sunday-btn" data-date="' . $sunday . '">' . $sunday . '</button>';
//     }
// } else {
//     // If the 'year' parameter is not set in the POST request
//     echo 'Please provide a valid year.';
// }
?>
<?php
// if(isset($_POST['year'])){
//     $year = intval($_POST['year']);

//     // Create a DateTime object for the first day of the year
//     $date = new DateTime($year . '-01-01');

//     // Create an array to store Sundays
//     $sundays = array();

//     // Loop through each day of the year
//     while ($date->format('Y') == $year) {
//         // Check if the current day is a Sunday
//         if ($date->format('l') == 'Sunday') {
//             // Add the Sunday to the array
//             $sundays[] = $date->format('Y-m-d');
//         }

//         // Move to the next day
//         $date->modify('+1 day');
//     }

//     // Output the Sundays in a table
//     echo '<table class="sunday-table">';
//     echo '<thead><tr><th>Sunday Date</th></tr></thead>';
//     echo '<tbody>';
//     foreach ($sundays as $sunday) {
//         echo '<tr><td>' . $sunday . '</td></tr>';
//     }
//     echo '</tbody>';
//     echo '</table>';
// } else {
//     // If the 'year' parameter is not set in the POST request
//     echo 'Please provide a valid year.';
// }
?>

<?php
// if(isset($_POST['year'])){
//     $year = intval($_POST['year']);

//     // Create a DateTime object for the first day of the year
//     $date = new DateTime($year . '-01-01');

//     // Create an array to store Sundays
//     $sundays = array();

//     // Loop through each day of the year
//     while ($date->format('Y') == $year) {
//         // Check if the current day is a Sunday
//         if ($date->format('l') == 'Sunday') {
//             // Add the Sunday to the array
//             $sundays[] = $date->format('Y-m-d');
//         }

//         // Move to the next day
//         $date->modify('+1 day');
//     }

//     // Output the Sundays in two side-by-side td elements
//     echo '<div class="table-responsive">';
//     echo '<table class="table table-bordered">';
//     echo '<thead><tr class="bg-dark"><th>Sunday Date 1</th><th>Sunday Date 2</th></tr></thead>';
//     echo '<tbody>';

//     // Iterate through the Sundays, displaying two dates per row
//     for ($i = 0; $i < count($sundays); $i += 2) {
//         echo '<tr>';
//         echo '<td>' . $sundays[$i] . '</td>';

//         // Check if there is another Sunday for the second td
//         if ($i + 1 < count($sundays)) {
//             echo '<td>' . $sundays[$i + 1] . '</td>';
//         } else {
//             // If there is no second Sunday, add an empty td
//             echo '<td></td>';
//         }

//         echo '</tr>';
//     }

//     echo '</tbody>';
//     echo '</table>';
//     echo '</div>';
// } else {
//     // If the 'year' parameter is not set in the POST request
//     echo 'Please provide a valid year.';
// }
?>
<?php
// if(isset($_POST['year'])){
//     $year = intval($_POST['year']);

//     // Create a DateTime object for the first day of the year
//     $date = new DateTime($year . '-01-01');

//     // Create an array to store Sundays
//     $sundays = array();

//     // Loop through each day of the year
//     while ($date->format('Y') == $year) {
//         // Check if the current day is a Sunday
//         if ($date->format('l') == 'Sunday') {
//             // Add the Sunday to the array
//             $sundays[] = $date->format('Y-m-d');
//         }

//         // Move to the next day
//         $date->modify('+1 day');
//     }

//     // Output the Sundays in a nested div structure
//     echo '<div class="sundays-container">';

//     // Iterate through the Sundays, displaying two dates per row
//     for ($i = 0; $i < count($sundays); $i += 2) {
//         echo '<div class="sundays-row">';
//         echo '<div class="sunday-date">' . $sundays[$i] . '</div>';

//         // Check if there is another Sunday for the second div
//         if ($i + 1 < count($sundays)) {
//             echo '<div class="sunday-date">' . $sundays[$i + 1] . '</div>';
//         }

//         echo '</div>';
//     }

//     echo '</div>';
// } else {
//     // If the 'year' parameter is not set in the POST request
//     echo 'Please provide a valid year.';
// }
?>
<?php
if(isset($_POST['year'])){
    $year = intval($_POST['year']);

    // Create a DateTime object for the first day of the year
    $date = new DateTime($year . '-01-01');

    // Create an array to store Sundays
    $sundays = array();

    // Loop through each day of the year
    while ($date->format('Y') == $year) {
        // Check if the current day is a Sunday
        if ($date->format('l') == 'Sunday') {
            // Add the Sunday to the array
            $sundays[] = $date->format('d-m-Y');
        }

        // Move to the next day
        $date->modify('+1 day');
    }

    // Output the Sundays in four side-by-side td elements
    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered">';
    echo '<thead>
	    		<tr class="bg-dark">
					<th class="text-center">Sunday Date 1</th>
					<th class="text-center">Sunday Date 2</th>
					<th class="text-center">Sunday Date 3</th>
					<th class="text-center">Sunday Date 4</th>
				</tr>
			</thead>';
    echo '<tbody class="text-center">';

    // Iterate through the Sundays, displaying four dates per row
    for ($i = 0; $i < count($sundays); $i += 4) {
        echo '<tr>';
        for ($j = 0; $j < 4; $j++) {
            if ($i + $j < count($sundays)) {
                echo '<td>' . $sundays[$i + $j] . '</td>';
            } else {
                // If there is no Sunday, add an empty td
                echo '<td></td>';
            }
        }
        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
} else {
    // If the 'year' parameter is not set in the POST request
    echo 'Please provide a valid year.';
}
?>

