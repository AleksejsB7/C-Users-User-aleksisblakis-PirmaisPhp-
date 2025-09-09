<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1> Pirmais php web</h1>

    <form method="POST" action="form-submitted.php">
        <label for="name">First name:</label><br>
        <input type="text" id="name" name="name"><br>

        <label for="email">Email:</label><br>
        <input type="text" id="email" name="email"><br>

        <label for="review">Review:</label><br>
        <input type="text" id="review" name="review"><br><br>

        <input type="Submit" value="Send Data"><br><br><br>
    </form>

    <form method="POST" action="people.php">
        <input type="Submit" value="Request people"><br>
        <form>
</body>

</html>