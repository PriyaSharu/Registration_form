<!DOCTYPE html>
<html>
<head>
    <title>Registration Success</title>
    <style>
        body {
            font-family: Arial;
            background: radial-gradient(circle, #43cea2, #185a9d);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .output-box {
            background: white;
            padding: 25px;
            border-radius: 15px;
            width: 420px;
            box-shadow: 0px 0px 20px rgba(0,0,0,0.3);
        }

        h2 {
            color: green;
            text-align: center;
        }

        p {
            font-size: 16px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 6px;
        }
    </style>
</head>
<body>

<div class="output-box">
    <h2>Registration Completed</h2>

    <p><b>Name:</b> <?php echo $_POST['name']; ?></p>
    <p><b>Email:</b> <?php echo $_POST['email']; ?></p>
    <p><b>Phone:</b> <?php echo $_POST['phone']; ?></p>
    <p><b>Gender:</b> <?php echo $_POST['gender']; ?></p>
    <p><b>DOB:</b> <?php echo $_POST['dob']; ?></p>
    <p><b>Address:</b> <?php echo $_POST['address']; ?></p>
</div>

</body>
</html>
