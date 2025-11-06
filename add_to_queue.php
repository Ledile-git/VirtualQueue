<?php
include 'database.php';

$conn = new mysqli($servername, $username, $password, "queue_db");

// create table if not exists
$sql = "CREATE TABLE IF NOT EXISTS queue (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    status ENUM('waiting','serving','done') DEFAULT 'waiting',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'queue' ready!";
} else {
    echo "Error creating table: " . $conn->error;
}


if (isset($_POST['name']))
{
    $name = $_POST['name'];

    //prepare statement
    $stmt = $conn->prepare("INSERT INTO queue (name) VALUES (?)");
    $stmt->bind_param("s", $name);

    if ($stmt->execute())
    {
        echo "You have joined the queue!";
    }
    else
    {
        echo "Oh oh! Something went wrong:" . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}

?>