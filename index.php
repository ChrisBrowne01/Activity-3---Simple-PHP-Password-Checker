 <!-- Simple PHP Password Checker  -->
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Password Checker</title>
  </head>
  <body>
    <?php
      // A simple PHP password checker that uses PHP functions to manipulate the values of the password and output the results.
      
      # Declare a variable to store password
      $password = "Str0ngP@ssw0rd";

      # Declare a variable to calculate the string length
      $passwordLength = strlen($password);

      # Declare a varible to return the number of word found in password
      $wordCount = str_word_count($password);

      # Declare a variable to reverse password
      $reversedPassword = strrev($password);

      # Declare a varible to search for first occurrence of text within string 
      $charPosition = strpos($password, "0");

      # Output the value of manipulated  strlen() string
      echo "The length of the password is: $passwordLength <br>"; 

      # Output the value of manipulated  str_word_count() string
      echo "The word count of the password is: $wordCount <br>"; 

      # Output the value of manipulated strrev() string
      echo "The reversed password is: $reversedPassword <br>"; 

      # Output the value of manipulated strpos() string
      echo "The first occurrence of '0' in the password is: $charPosition <br>"; 

      // Commenting out the following line to explain the behavior when code is not executed
      // echo "The password is: $password. This line will not be displayed in the browser.";
      
    ?>
  </body>
</html>