<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Student Info Form</title>
  <style>
    body {
        background-color: #dfe7d1ff;
    }
</style>
</head>
<body>
<center>
  <h1>Student Info Form</h1>
  <form method="POST" action="display.php">
    
    <table border="2px">
    <tr> 
    <th><h3> <label>Name: </label></th>
    <td><input type="text" name="name" required /><br /> </td>
    </tr>
    
    <tr>
        <th><h3><label>USN:</label> </th>
        <td> <input type="text" name="usn" required /> </td>
    </tr>

    <tr>
        <th> <h3><label>Semester:</label> </th>
        <td> <input type="number" name="semester" min="1" max="8" required /> </td>
    </tr>

    <tr>
        <th><label>Gender:</label><br /></th>
        <td><input type="radio" name="gender" value="Male" required /> Male
        <input type="radio" name="gender" value="Female" required /> Female<br /><br /></td>
    </tr>
    
    <tr align="center"> 
        <td colspan="2"><br><button type="submit">Submit</button><br></td>
    </tr>
    

    <tr align="center"> 
        <td colspan="2"><br><a href="list.php"><button type="button">View All Students
        </button></a><br></td>
    </tr>

    <tr align="center">
        <td colspan="2"><br><a href="manageById.php"><button type="button">
            Manage by ID (Find/Update/Delete)</button></a> <br> </td>
    </tr>

    </form>
</center>
</body>
</html>


