<?php
session_start();
include('includes/config.php');

// Check if the admin table exists, if not, create it
$sqlCheckTable = "SHOW TABLES LIKE 'tbladmin'";
$queryCheckTable = $dbh->query($sqlCheckTable);
$tableExists = $queryCheckTable->rowCount() > 0;

if (!$tableExists) {
    $sqlCreateTable = "CREATE TABLE tbladmin (
        id INT AUTO_INCREMENT PRIMARY KEY,
        UserName VARCHAR(255) NOT NULL,
        Password VARCHAR(255) NOT NULL
    )";
    $queryCreateTable = $dbh->exec($sqlCreateTable);

    // Insert default admin user
    $hashedPassword = md5('admin_password'); // Change 'admin_password' to your desired password
    $sqlInsertAdmin = "INSERT INTO tbladmin (UserName, Password) VALUES ('admin', '$hashedPassword')";
    $queryInsertAdmin = $dbh->exec($sqlInsertAdmin);

    if (!$queryInsertAdmin) {
        exit("Error inserting admin into tbladmin table");
    }
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $sql = "SELECT UserName, Password FROM tbladmin WHERE UserName=:username AND Password=:password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':username', $username, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    if ($query->rowCount() > 0) {
        $_SESSION['alogin'] = $_POST['username'];
        echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
    } else {
        echo "<script>alert('Invalid Details');</script>";
    }
}
?>

<!doctype html>
<html lang="en" class="no-js">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>BloodBank & Donor Management System | Admin Login</title>
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style1.css">
</head>

<body>

    <div class="login-page">
        <div class="form-content">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-md-offset-3">
                        <h1 class="text-center text-bold text-light mt-4x">HemOrgBlend Network</h1><h1><center>Sign in</h1></center>
                        <div class="well row pt-2x pb-3x bk-light">
                            <div class="col-md-8 col-md-offset-2">
                                <form method="post">

                                    <label for="" class="text-uppercase text-sm">Your Username </label>
                                    <input type="text" placeholder="Username" name="username" class="form-control mb">

                                    <label for="" class="text-uppercase text-sm">Password</label>
                                    <input type="password" placeholder="Password" name="password" class="form-control mb">

                                    <button class="btn btn-primary btn-block" name="login" type="submit">LOGIN</button>
                                    <a href="forgot-password.php">Forgot Password</a>
                                </form>
                                <div class="card-footer text-center" style="padding-top: 30px;">
                                    <div class="small"><a href="../index.php" class="btn btn-primary">Back to Home</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Loading Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap-select.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap.min.js"></script>
    <script src="js/Chart.min.js"></script>
    <script src="js/fileinput.js"></script>
    <script src="js/chartData.js"></script>
    <script src="js/main.js"></script>

</body>

</html>
