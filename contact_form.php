<?php
            $link = mysqli_connect("localhost", "root", "", "multiblog");
            if($link === false)
            {
                die("error: could not connect". mysqli_connect_error());
            }
            $sql = "INSERT INTO contact_form(name, email, subject, message) VALUES (?,?,?,?)";
            if($stmt = mysqli_prepare ($link, $sql))
            {
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $message);
                $name = $_POST['name'];
                $email = $_POST['email'];
                $subject = $_POST['subject'];
                $message = $_POST['message'];
                
                
                mysqli_stmt_execute($stmt);
                header("location: contact.php");                
            }
            else
            {
                echo "error: could not connect $sql." . mysqli_error($link);
            }
            mysqli_stmt_close($stmt);
            mysqli_close ($link);
?>