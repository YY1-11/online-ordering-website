<?php
require_once 'layouts/header.php';

//return error messages
if(isset($_GET['error'])){
    $errors = explode(',', $_GET['error']);
    foreach($errors as $error){
        switch($error){
            case 'emptyinput':
                $errorEmpty =  "Please fill this in";
                break;

            case 'invalidemail':
                $errorEmail =  "Please fill in a valid email address";
                break;

            case 'invalidphone':
                $invalidPhone =  "Invalid phone number";
                break;  
            
            case 'invalidname':
                $invalidname =  "Name must only contain characters";
                break; 

        }
    }
    
}
?>

    <section id="page-header4">
        <h1>Contact Us</h1>
    
    </section>

    <section id="contact">
        <form id="contactForm" method="POST" action="sendEmail.php">
            <h2>Mail Form</h2>
                <input type="text" name="email" placeholder="Email (required)" required>
                <p style="color:red; margin-left: 367px;" class="error"><?php if(isset($errorEmpty)){echo $errorEmpty;}?></p>
                <p style="color:red;margin-left: 367px" class="error"><?php if(isset($errorEmail)){echo $errorEmail;}?></p>

                <input type="text" name="name" placeholder="Name (required)" required>
                <p style="color:red;margin-left: 367px" class="error"><?php if(isset($errorEmpty)){echo $errorEmpty;}?></p>
                <p style="color:red;margin-left: 367px" class="error"><?php if(isset($invalidname)){echo $invalidname;}?></p>


                <input type="text" name="company" placeholder="Company Name (if applicable)">
                <p style="color:red;margin-left: 367px" class="error"><?php if(isset($errorEmpty)){echo $errorEmpty;}?></p>

                <input type="tel" name="phone" placeholder="Phone Number (required)" required>
                <p style="color:red;margin-left: 367px" class="error"><?php if(isset($errorEmpty)){echo $errorEmpty;}?></p>
                <p style="color:red;margin-left: 367px" class="error"><?php if(isset($invalidPhone)){echo $invalidPhone;}?></p>

                <textarea name="message" placeholder="Message (required)" class="contact-inputs" required></textarea>
                <p style="color:red;margin-left: 367px" class="error"><?php if(isset($errorEmpty)){echo $errorEmpty;}?></p>

                <button type="submit" style="margin-bottom: 40px;">Submit</button>
        </form>
        
    </section>
    <?php require_once 'layouts/footer.html'?>
</body>
</html>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function(){
      setTimeout(function(){
          $(".error").fadeOut("slow");
      }, 7000);
  });
</script>