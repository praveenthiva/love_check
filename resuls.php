<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "love_calculator";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$sql = "SELECT * FROM results ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Love Results</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #ff9a9e, #fad0c4);
        color: white;
        text-align: center;
        padding: 30px;
    }
    table {
        margin: auto;
        border-collapse: collapse;
        width: 80%;
        background-color: rgba(255,255,255,0.1);
        border-radius: 10px;
        overflow: hidden;
    }
    th, td {
        padding: 12px;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }
    th {
        background-color: rgba(255,255,255,0.2);
    }
    tr:hover {
        background-color: rgba(255,255,255,0.15);
    }
</style>
</head>
<body>

<h1>💖 Love Calculator Results 💖</h1>
<table>
    <tr>
        <th>ID</th>
        <th>Name 1</th>
        <th>Name 2</th>
        <th>Score</th>
        <th>Date</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name1']}</td>
                <td>{$row['name2']}</td>
                <td>{$row['score']}%</td>
                <td>{$row['created_at']}</td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No results yet!</td></tr>";
    }
    ?>
</table>

</body>
</html>
<?php $conn->close(); ?>