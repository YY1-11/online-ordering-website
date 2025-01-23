<?php


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require_once 'includes/config_session.inc.php';
require_once 'includes/signup_view.inc.php';
require_once 'includes/login_view.inc.php';
require_once 'layouts/header.php';



if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

//get orders
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ?");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['change_password'])){
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $user_email = $_SESSION['user_email'];

    if($password !== $confirmPassword){
        header('location: logout.php?error=passwords do not match');
        exit();

    }
    if(strlen($password)< 6){
        header('location: logout.php?error=password must be at least 6 characters');
        exit();
    }
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try{
        $stmt = $pdo->prepare("UPDATE users SET pwd=? WHERE email=? ");
        $stmt->execute([$hashedPassword, $user_email]);
        header("location: logout.php?message=password changed");
        exit();


    }catch(PDOException $e){
        die("error updating password: " . $e-> getMessage());

    }

}


?>




    <h2>Account info</h2>
    <p>Name: <?php if(isset($_SESSION['user_firstName'])) {echo $_SESSION['user_firstName'];}?></p>
    <p>Email: <?php if(isset($_SESSION['user_email'])) {echo $_SESSION['user_email'];}?></p>
    <p>Your orders</p>

    <table class="mt-5 pt-5">
            <tr>
                <th>Order id</th>
                <th>Order cost</th>
                <th>Order status</th>
                <th>Date of order</th>
                <th>Order Details</th>
            </tr>

            <?php foreach ($orders as $row): ?>

           
            <tr>

                <td>
                    <span><?php echo $row['order_id']?></span>
                </td>
                
                <td>
                    <span>$<?php echo $row['order_cost']?></span>
                </td>
                <td>
                    <span><?php echo $row['order_status']?></span>

                </td>
                <td>
                    <span><?php echo $row['order_date']?></span>
                </td>

                <td>
                    <form method="POST" action="order_details.php">
                        <input type="hidden" value="<?php echo $row['order_id'];?> " name="order_id"/>
                        <input class="normal" type="submit" value="Details" name="order_details_btn"/>
                    </form>
                </td>
                    
            </tr>   
            
        <?php endforeach ?>

                
    </table>

    <div class="form">
        <form action="logout.php" method="POST">
            <div class="input-group">
                <p class ="text-center" style="color:red"><?php if(isset($_GET['error'])){echo $_GET['error'];}?></p>
                <p class ="text-center" style="color:green"><?php if(isset($_GET['message'])){echo $_GET['message'];}?></p>
                <div class="input-field">
                    <input type="password" name="password" id="account-password" placeholder="Change Password">
                </div>

                <div class="input-field">
                    <input type="password" name="confirmPassword" placeholder="Confirm Password">
                </div>

            </div>

            <div class="btn-field">
                <input type="submit" id="change-pass-btn" class="btn" name="change_password" value="Change Password">
            </div>

        </form>
    </div>
    

        <form action="includes/logout.inc.php" method="post" class="logout-form" name="logoutForm">
        <div class="btn-field">
            <button id="logoutBtn">Log out</button>
        </div>
        
        </form>
    

    <?php
    check_login_errors();
    ?>

    
</body>

</html>