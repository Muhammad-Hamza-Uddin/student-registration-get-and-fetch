<?php
$ServerName = "localhost";
$UserName = "root";
$Password = "";
$DatabaseName = "studentinformation";
$conn = mysqli_connect($ServerName, $UserName, $Password, $DatabaseName);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $gender = $_POST['gender'] ?? ''; // use lowercase
    $course = $_POST['course'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $address = $_POST['address'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("INSERT INTO students (name, email, phone, gender, course, dob, address, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssssssss", $name, $email, $phone, $gender, $course, $dob, $address, $password);

        if ($stmt->execute()) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Prepare failed: " . $conn->error;
    }
}
$conn->close();
?>

<?php
$ServerName = "localhost";
$UserName = "root";
$Password = "";
$DatabaseName = "studentinformation";
$conn = mysqli_connect($ServerName, $UserName, $Password, $DatabaseName);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT id, name, email, phone, gender, course, dob, address FROM students";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student List</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f7f8;
      padding: 20px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    }
    table th, table td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: center;
    }
    table th {
      background: #0066cc;
      color: white;
    }
    tr:nth-child(even) {
      background: #f2f2f2;
    }
  </style>
</head>
<body>
  <h2>Registered Students</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Full Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Gender</th>
      <th>Course</th>
      <th>Date of Birth</th>
      <th>Address</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["name"]."</td>
                <td>".$row["email"]."</td>
                <td>".$row["phone"]."</td>
                <td>".$row["gender"]."</td>
                <td>".$row["course"]."</td>
                <td>".$row["dob"]."</td>
                <td>".$row["address"]."</td>
              </tr>";
      }
    } else {
      echo "<tr><td colspan='8'>No students found</td></tr>";
    }
    ?>
  </table>
</body>
</html>
<?php
$conn->close();
?>