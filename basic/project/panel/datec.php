<html>
	<head>

		
		
	</head>
	<body>
		
			Invoice Date <input type="date" id="invoiceDate"> <br><br> 

			Add Days <select id="days">
			  <option value="30">30days</option>
			  <option value="60">60 days</option>
			  <option value="90">90 days</option>
			</select> <br><br>

			<button id="addDays">Add Days</button> <br><br> 

			Due Date <input type="date" id="dueDate">


		<script>
			document.querySelector("#addDays").addEventListener("click", function() {
			  var invoiceDate = document.querySelector("#invoiceDate").value;
			  var days = Number(document.querySelector("#days").value);
			  var dueDateElement = document.querySelector("#dueDate");

			  if (!isNaN(days) && invoiceDate.length) {
			    invoiceDate = invoiceDate.split("-");
			    invoiceDate = new Date(invoiceDate[0], invoiceDate[1] - 1, invoiceDate[2]);
			    invoiceDate.setDate(invoiceDate.getDate() + days);
			    dueDateElement.valueAsDate = null;
			    dueDateElement.valueAsDate = invoiceDate;
			    //console.log(invoiceDate, dueDateElement.value);
			  }
			});
		</script>


	</body>
</html>