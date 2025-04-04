<?php
include("../../database/config.php");

if (isset($_POST['submit'])) {
    $website = $_POST['Website'];
    $companyname = $_POST['companyname'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $jobtitle = $_POST['jobtittle'];
    $workemail = $_POST['workemail'];
    $country = $_POST['country'];
    $category_id = $_POST['category']; // Category ID
    $subcategory_id = $_POST['subcategory']; // Subcategory ID
    $number = $_POST['number'];
    $annualrevenue = $_POST['annualrevenue'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure password hashing

    // Check if the email or website already exists
    $checkQuery = "SELECT * FROM register WHERE workemail = ? OR website = ?";
    $checkStmt = $con->prepare($checkQuery);
    $checkStmt->bind_param("ss", $workemail, $website);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        // If the email or website already exists
        echo "<script>alert('This email or website is already registered!'); window.location.href='Register.php';</script>";
    } else {
        // Proceed with insert
        $sql = "INSERT INTO register (website, companyname, firstname, lastname, jobtitle, workemail, country, category_id, subcategory_id, number, annualrevenue, password) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ssssssssisss", $website, $companyname, $firstname, $lastname, $jobtitle, $workemail, $country, $category_id, $subcategory_id, $number, $annualrevenue, $password);
        
        if ($stmt->execute()) {
            echo "<script>alert('Registration Successful!'); window.location.href='Register.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    $checkStmt->close();
    $conn->close();
}
?>
