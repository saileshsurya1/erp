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
            
                fetch("https://sieplindia.co.in/test_api/automobile_log/validate.php", {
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
                    console.log(data);
            
                    /*let responseDiv = document.getElementById("response");
                    if (data.status === "success" && data.result == 1){
                        responseDiv.innerHTML = "<h2 style='color:green;'> Automobile Bill Correct</h2>";
                    }else{
                        responseDiv.innerHTML = "<h2 style='color:red;'> Not an Automobile Bill</h2>";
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

