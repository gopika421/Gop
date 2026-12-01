<?php 
echo "<h2>Student Registration Form</h2>"; 

if(isset($_POST['submit'])) { 
    $name = htmlspecialchars($_POST['name']); 
    $age = htmlspecialchars($_POST['age']); 
    $course = htmlspecialchars($_POST['course']); 
    $email = htmlspecialchars($_POST['email']); 
    
    echo "<h3>Registration Successful!</h3>"; 
    echo "Name: $name <br>"; 
    echo "Age: $age <br>"; 
    echo "Course: $course <br>"; 
    echo "Email: $email"; 
} else { 
    echo "<form method='post'>"; 
    echo "Name: <input type='text' name='name' required><br><br>"; 
    echo "Age: <input type='number' name='age' required><br><br>"; 
    
    echo "Course: <select name='course' required>";
    echo "<option value=''>-- Select a Course --</option>";
    echo "<option value='MCA'>MCA</option>";
    echo "<option value='Information Technology'>Information Technology</option>";
    echo "<option value='Business Administration'>Business Administration</option>";
    echo "<option value='Mechanical Engineering'>Mechanical Engineering</option>";
    echo "</select><br><br>"; 
    
    echo "Email: <input type='email' name='email' required><br><br>"; 
    echo "<input type='submit' name='submit' value='Register'>"; 
    echo "</form>"; 
} 
?>
