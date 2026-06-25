<?php
if (isset($_POST['submit'])) {
    if (isset($_POST['name']) && isset($_POST['lastname']) &&
        isset($_POST['age']) && isset($_POST['profession']) &&
        isset($_POST['email']) && isset($_POST['phone'])) {
        
        $username = $_POST['name'];
        $password = $_POST['lastname'];
        $gender = $_POST['age'];
        $email = $_POST['profession'];
        $phoneCode = $_POST['email'];
        $phone = $_POST['phone'];
        $host = "localhost";
        $dbUsername = "inbadc";
        $dbPassword = "Summer@001";
        $dbName = "wfxpro";
        $conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);
        if ($conn->connect_error) {
            die('Could not connect to the database.');
        }
        else {
            $Select = "SELECT email FROM register WHERE email = ? LIMIT 1";
            $Insert = "INSERT INTO register(name, lastname, age, profession, email, phone) values(?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($Select);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->bind_result($resultEmail);
            $stmt->store_result();
            $stmt->fetch();
            $rnum = $stmt->num_rows;
            if ($rnum == 0) {
                $stmt->close();
                $stmt = $conn->prepare($Insert);
                $stmt->bind_param("ssssss",$name, $lastname, $age, $profession, $email, $phone);
                if ($stmt->execute()) {
                    echo "New record inserted sucessfully.";
                }
                else {
                    echo $stmt->error;
                }
            }
            else {
                echo "Someone already registers using this email.";
            }
            $stmt->close();
            $conn->close();
        }
    }
    else {
        echo "All field are required.";
        die();
    }
}
else {
    echo "Submit button is not set";
}
?>