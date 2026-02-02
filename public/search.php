<?php
require_once "../config/db.php";

$type = $_POST['type'] ?? '';
$expiry = $_POST['expiry'] ?? '';

$sql = "SELECT member_name, email, membership_type, expiry_date FROM members WHERE 1=1";
$params = [];
$types = "";

if ($type !== "") {
    $sql .= " AND membership_type = ?";
    $params[] = $type;
    $types .= "s";
}

if ($expiry !== "") {
    $sql .= " AND expiry_date <= ?";
    $params[] = $expiry;
    $types .= "s";
}

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

echo "<table>
<tr><th>Name</th><th>Email</th><th>Membership</th><th>Expiry</th></tr>";

while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>".htmlspecialchars($row['member_name'])."</td>
    <td>".htmlspecialchars($row['email'])."</td>
    <td>".htmlspecialchars($row['membership_type'])."</td>
    <td>".htmlspecialchars($row['expiry_date'])."</td>
    </tr>";
}

echo "</table>";
