<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../includes/functions.php";
include __DIR__ . "/../includes/header.php";
$sql = "SELECT m.*, t.trainer_name 
        FROM members m 
        LEFT JOIN trainers t ON m.trainer_id = t.id
        ORDER BY m.id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>

<div class="container">

    <h2>👥 Members Management</h2>

    <!-- Back & Add Member Buttons -->
    <a href="dashboard.php" class="btn back-btn">⬅ Back</a>
    <a class="btn" href="add_member.php">➕ Add Member</a>

    <hr>

    <!-- Advanced Search -->
    <h3>🔍 Smart Member Finder </h3>
    <select id="type">
        <option value="">All</option>
        <option value="Monthly">Monthly</option>
        <option value="Quarterly">Quarterly</option>
        <option value="Yearly">Yearly</option>
    </select>

    <input type="date" id="expiry">
    <button id="searchBtn" class="btn secondary">Search</button>

    <div id="searchResult"></div>

    <hr>

    <!-- Check Membership -->
    <h3>🔎Membership Status Checker </h3>
    <input type="email" id="email" placeholder="Enter member email">
    <button id="checkBtn" class="btn">Check</button>
    <div id="result"></div>

    <hr>

    <!-- Members Table -->
    <h3>📋 All Members</h3>
    <div id="membersTable">
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th> <!-- new column -->
                <th>Membership</th>
                <th>Expiry</th>
                <th>Trainer</th>
                <th>Actions</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= e($row['member_name']) ?></td>
                <td><?= e($row['email']) ?></td>
                <td><?= e($row['phone'] ?? '') ?></td> <!-- show phone -->
                <td><?= e($row['membership_type']) ?></td>
                <td><?= e($row['expiry_date']) ?></td>
                <td><?= e($row['trainer_name'] ?? "None") ?></td>
                <td>
                    <a href="edit_member.php?id=<?= $row['id'] ?>" class="btn">✏ Edit</a>
                    <a href="delete_member.php?id=<?= $row['id'] ?>" class="btn secondary" onclick="return confirm('Delete member?')">❌ Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <footer>© <?= date('Y') ?> Fitness Club Management System</footer>

</div>

<!-- AJAX Scripts -->
<script>
    // Check Membership AJAX
    document.getElementById("checkBtn").addEventListener("click", function() {
        let email = document.getElementById("email").value.trim();
        if(email === ""){
            alert("Please enter member email!");
            return;
        }

        fetch("../ajax/check_membership.php?email=" + encodeURIComponent(email))
            .then(res => res.text())
            .then(data => {
                document.getElementById("result").innerHTML = data;
            })
            .catch(err => {
                console.error(err);
                document.getElementById("result").innerHTML = "<span class='expired'>AJAX ERROR</span>";
            });
    });

    // Advanced Search AJAX
    document.getElementById("searchBtn").addEventListener("click", function() {
        let type = document.getElementById("type").value;
        let expiry = document.getElementById("expiry").value;

        let formData = new URLSearchParams();
        formData.append("type", type);
        formData.append("expiry", expiry);

        fetch("../ajax/search_members.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(data => {
            document.getElementById("searchResult").innerHTML = data || "<p class='expired'>No results found.</p>";
        })
        .catch(err => {
            console.error(err);
            document.getElementById("searchResult").innerHTML = "<p class='expired'>AJAX ERROR</p>";
        });
    });
</script>
