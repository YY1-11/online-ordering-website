<?php
require_once 'layouts/header.php';
?>

<div class="form">
        <form action="changePass.php" method="POST">
            <div class="input-group">
                <p class ="text-center" style="color:red"><?php if(isset($_GET['error'])){echo $_GET['error'];}?></p>
                <p class ="text-center" style="color:green"><?php if(isset($_GET['message'])){echo $_GET['message'];}?></p>
                <div class="input-field">
                    <input type="password" name="currPassword" id="currPassword" placeholder="Current Password">
                </div>
                <div class="input-field">
                    <input type="password" name="newPassword" id="newPassword" placeholder="New Password">
                </div>

                <div class="input-field">
                    <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Confirm Password">
                </div>

            </div>

            <div class="changePass-btn">
                <form action="includes/logout.inc.php" method="post" class="changePass" name="changePass">
                    <div class="btn-field">
                        <button id="changePass">Change Password</button>
                    </div>
                </form>
            </div>

        </form>
    </div>