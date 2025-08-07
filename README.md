# Activity 3: Simple PHP Password Checker

**Project Description:**

This mini-project is designed to help students at the beginning of their PHP programming studies gain hands-on experience with the fundamental concepts of PHP syntax. The objective is to create a simple PHP password checker that stores a string as a variable then uses various string functions to manipulate the string and output the results.

**Instructions:**

1. Create a New File:

    - Start by creating a new file with a .php extension, for example, index.php.
    - This file will serve as the main script for your project.
    - Add some standard HTML markup to your PHP file.
    - Use the opening `<?php` and closing `?>` tags to define a PHP code block in the `<body>` of your HTML.
    - This file will serve as the main script for your project.

2. Add a Description:

    - At the beginning of your PHP section, add a brief description as a PHP comment explaining the purpose of the script and what it aims to achieve. (e.g. `//` A simple PHP password checker that uses PHP functions to manipulate the values of the password and output the results. )

3. Demonstrate PHP Syntax:

    - Declare a variable called `$password` and assign an alphanumeric value to the variable as a string data type. (e.g. `$password = "Str0ngP@ssw0rd";`)
    - Declare another variable and assign the `strlen()` function to the variable. Pass in the `$password` variable as an argument of the function (e.g. `$passwordLength = strlen($password);`).
    - Declare another variable and assign the `str_word_count()` function to the variable. Pass in the $password variable as an argument of the function (e.g. `$wordCount = str_word_count($password);`).
    - Declare another variable and assign the `strrev()` function to the variable. Pass in the `$password` variable as an argument of the function (e.g. `$reversedPassword = strrev($password);`).
    - Declare another variable and assign the `strpos()` function to the variable. Pass in the `$password` variable as the first argument of the function as well as the numerical value as a string in the second argument of the function (e.g. `$charPosition = strpos($password, "0");`).
    - Declare another variable and assign the `str_replace()` function to the variable. Pass in the three arguments required to find and replace the characters in the `$password` variable (e.g. `$replacedPassword = str_replace("0", "*", $password,);`).
    - Use an echo statement for each of the variables to output the values of the manipulated strings as HTML markup. (e.g. `echo "The length of the password is: $passwordLength <br>";`)

4. Commenting:

    - Use single-line comments (`//` or `#`) to explain the purpose of each code block or section.
    - Utilize multi-line comments (`/* ... */`) to provide a more detailed explanation of the script's functionality.
    - Comment out a section of code and explain the behavior when that code is not executed.

5. Test your PHP:

    - Test your PHP files in a local server (e.g. XAMPP) or on a web server.

## Summary

By completing this mini-project, students will demonstrate their understanding of the basics of PHP syntax, including variable declarations, using echo to output variables to the web browser as HTML, using simple built in PHP functions to manipulate strings in PHP. They will create a simple PHP script that showcases these concepts and prepares them for more advanced PHP programming tasks. Additionally, they will gain experience in writing PHP code within a project structure, which can be shared on platforms like GitHub to showcase their skills.
