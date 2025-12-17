<?php include 'db.php'; ?>  <!DOCTYPE html>
<html>
<head>
    <title>My PHP CRUD</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        input { padding: 8px; margin: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { background: #28a745; color: white; padding: 5px 10px; text-decoration: none; }
        .btn-del { background: #dc3545; }
    </style>
</head>
<body>

    <h2>User Management System</h2>

    <?php
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];

        // SQL Query (Node.js jaisa hi logic hai)
        $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";

        if ($conn->query($sql) === TRUE) {
            echo "<p style='color:green;'>New record created successfully!</p>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    ?>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <button type="submit" name="submit" class="btn">Add User</button>
    </form>

    <h3>All Users</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        
        <?php
        // Data fetch karna
        $sql = "SELECT * FROM users";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Loop chalana (Jaise array.map() karte hain React me)
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["id"] . "</td>
                        <td>" . $row["name"] . "</td>
                        <td>" . $row["email"] . "</td>
                        <td><a href='delete.php?id=" . $row["id"] . "' class='btn btn-del'>Delete</a></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No users found</td></tr>";
        }
        ?>
    </table>

</body>
</html>