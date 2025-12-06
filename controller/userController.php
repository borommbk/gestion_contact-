<?php

       //Conecter un utilisateur
       if(isset($_POST['btnlogin']))
{
          $mail = $_POST['email'];
          $password = $_POST['password'];
 
 
 
           var_dump($email);
           var_dump($password);
         //Validaion des donnees
         if(!(filer_var($email,filer_alidate_email)))
        {
            $error = "format mail invalide";
            header("location:login?error=$error");
        }

        if(strlen($password) <8)
        {
            //mot de passe invalide 
            $error = "invalide_password";
            header("location:login?error=$error");
        }
        else
        {//TODO : Authentifié user dans la BD

        header("location:../public/vitrine/forms/contact.php");
        }


}








?>