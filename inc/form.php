<?php
    $errors = [
        'firstnameerror' => '',
        'lastnameerror' => '',
        'emailerror' => ''
    ];

if (isset($_POST['submit']))
    {
    $firstname =  $_POST['firstname'];
    $lastname =  $_POST['lastname'];
    $email =  $_POST['email'];
    
    
    if(empty($firstname))
    {
        $errors['firstnameerror'] = "يرجي ادخال الاسم الاول";
    }

    if(empty($lastname))
    {
        $errors['lastnamererror'] = "يرجي ادخال الاسم الثاني";
    }
    
    if(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $errors['emailrerror'] = "يرجي ادخال ايميل صحيح";
    }
    else if(empty($email))
    {
        $errors['emailrerror'] = "يرجي ادخال الايميل";
    }

    if(!array_filter($errors))
    {
        $firstname =  mysqli_real_escape_string($conn, $_POST['firstname']);
        $lastname =  mysqli_real_escape_string($conn, $_POST['lastname']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $sql = "INSERT INTO users (firstname, lastname, email) VALUES ('$firstname', '$lastname', '$email')";
        if(mysqli_query($conn, $sql))
        {
            header('Location'. $_SERVER['PHP_SELF'] );
        }
        else
        {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>