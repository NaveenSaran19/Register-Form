<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Register Form</title>
</head>
<body>
    <div class="container">
        <h1>Register Form</h1>
        <form action="config.php" method="post">
            <div class="form-group">
                <label for="firstname">First Name:</label>
                <input type="text" id="firstname" name="firstName" required>
            </div>
            <div class="form-group">
                <label for="lastname">Last Name:</label>
                <input type="text" id="lastname" name="lastname" required>
            </div>
            <div class="form-group">
                <label>Gender:</label><br>
                <input type="radio" name="gender" value="m" id="male" required>
                <label for="male">Male</label>
                <input type="radio" name="gender" value="f" id="female">
                <label for="female">Female</label>
                <input type="radio" name="gender" value="o" id="other">
                <label for="other">Other</label>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="number">Phone Number:</label>
                <input type="text" id="number" name="number" required> <!-- Changed to text for phone number -->
            </div>
            <div class="form-group">
                <button type="submit">Register</button>
            </div>
        </form>
        <footer>
            <small>&copy; Naveen</small>
        </footer>
    </div>
</body>
</html>