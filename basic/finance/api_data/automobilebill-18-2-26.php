<!DOCTYPE html>
<html>
    <head>
        <title>Automobile Bill Upload</title>
    </head>
    <body>
    
    <h3>Automobile Bill</h3>
    
    <input type="file" id="file" name="file" accept="image/*">
    <div id="response"></div>
    
        <script>
            document.getElementById("file").addEventListener("change", function () {
            
                let file = this.files[0];
                if (!file) return;
            
                let formData = new FormData();
                formData.append("image", file);
            
                fetch("https://sieplindia.co.in/test_api/automobile_log/api.php?key=auto_bill_secret_2026", {
                    method: "POST",
                    headers: {
                        "x-api-key": "auto_bill_secret_2026"
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    document.getElementById("response").innerHTML =
                        "<pre>" + JSON.stringify(data, null, 2) + "</pre>";
                    //console.log(data);
            
                    /*let responseDiv = document.getElementById("response");
            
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
                    }*/
            
                })
                .catch(err => {
                    document.getElementById("response").innerHTML =
                        "<h3 style='color:red;'>Error: " + err + "</h3>";
                });
            
            });
        </script>
    
    
    
    </body>
</html>

