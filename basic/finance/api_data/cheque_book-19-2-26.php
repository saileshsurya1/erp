<!DOCTYPE html>
<html>
    <head>
        <title>Cheque book bill</title>
    </head>
    <body>
    
        <h3>Upload Cheque Book  Bill </h3>
        
        <input type="file" id="bill_image" name="bill_image" accept="image/*">
        <div id="response"></div>

        <script>
            document.getElementById("bill_image").addEventListener("change", function(){
                let file = this.files[0];
                if (!file) return;
        
                let formData = new FormData();
                formData.append("image", file);
        
                fetch("https://sieplindia.co.in/test_api/cheque_val_log/api.php", {
                    method: "POST",
                    headers: {
                        "X-API-KEY": "teamndisuryainternational019283"
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    
                    let result = "";
                    let responseDiv = document.getElementById("response");
                    if (data.status === "VALID") {
                        //result = "VALID CHECKBOOK\n\n" + data.message;
                        responseDiv.innerHTML = "<h2 style='color:green;'>VALID CHECKBOOK</h2>";
                    } else if (data.status === "INVALID") {
                        //result = "INVALID CHECKBOOK\n\n" + data.message;
                        responseDiv.innerHTML = "<h2 style='color:red;'> INVALID CHECKBOOK</h2>";
                    } else {
                        //result = "UNKNOWN RESPONSE\n\n" + JSON.stringify(data);
                        responseDiv.innerHTML = "<h2 style='color:yellow;'> UNKNOWN RESPONSE</h2>";
                    }
                    
                })
                .catch(error => {
                    console.error("Error:", error);
                    document.getElementById("response").innerHTML =
                        "<h3 style='color:red;'>Error: " + error + "</h3>";
                });
            });
        </script>
    
    </body>
</html>


<!--<!DOCTYPE html>
<html>
    <head>
        <title>Cheque Book Bill Upload</title>
    </head>
    <body>
    
        <h3>cheque book</h3>
        
        <input type="file" id="bill_image" name="bill_image" accept="image/*">
        <div id="response"></div>
    
        <script>
            document.getElementById("bill_image").addEventListener("change", function () {
            
                let file = this.files[0];
                if (!file) return;
            
                let formData = new FormData();
                formData.append("file", file);
            
                fetch("https://sieplindia.co.in/test_api/cheque_val_log/api.php", {
                    method: "POST",
                    headers: {
                        "x-api-key": "teamndisuryainternational019283"
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
            
                    let responseDiv = document.getElementById("response");
            
                    if (data.status === "success") {
            
                        if (data.raw_response.startsWith("VALID")) {
                            responseDiv.innerHTML =
                                "<h2 style='color:green;'> Automobile Bill Correct</h2>";
                        } 
                        else if (data.raw_response.startsWith("INVALID")) {
                            responseDiv.innerHTML =
                                "<h2 style='color:red;'> Not an Automobile Bill</h2>";
                        } 
                        else {
                            responseDiv.innerHTML =
                                "<h3 style='color:orange;'>Unknown Response</h3>";
                        }
            
                    } else {
                        responseDiv.innerHTML =
                            "<h3 style='color:orange;'>Error: " + data.message + "</h3>";
                    }
            
                })
                .catch(err => {
                    document.getElementById("response").innerHTML =
                        "<h3 style='color:red;'>Error: " + err + "</h3>";
                });
            
            });
        </script>
    
    </body>
</html>-->
