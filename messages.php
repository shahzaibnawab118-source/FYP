<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminAuth();

$message = '';
$messageType = '';
$single = null;

// Mark single message as read when viewing
$viewId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    // ensure messages table exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        subject VARCHAR(255) DEFAULT '',
        message TEXT NOT NULL,
        is_read TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    if ($viewId > 0) {
        $stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
        $stmt->execute([$viewId]);
        $single = $stmt->fetch();

        if ($single) {
            // mark as read
            $upd = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?");
            $upd->execute([$viewId]);
        }
    }

    $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
    $messages = $stmt->fetchAll();
} catch (PDOException $e) {
    $messages = [];
}
?>

<style>
.admin-layout {
    display: flex;
    min-height: 100vh;
}

.admin-sidebar {
    width: 250px;
    background: #2c3e50;
    color: #fff;
    padding: 20px;
}

.admin-sidebar h2 {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #34495e;
}

.admin-sidebar ul {
    list-style: none;
}

.admin-sidebar li {
    margin-bottom: 10px;
}

.admin-sidebar a {
    color: #ecf0f1;
    text-decoration: none;
    padding: 10px 15px;
    display: block;
    border-radius: 5px;
    transition: background 0.3s;
}

.admin-sidebar a:hover,
.admin-sidebar a.active {
    background: #34495e;
}

.admin-content {
    flex: 1;
    padding: 30px;
    background: #ecf0f1;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.admin-header h1 {
    color: #2c3e50;
}

.admin-header p {
    color: #4b5563;
    margin: 0;
}

.messages-table {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.messages-table table {
    width: 100%;
    border-collapse: collapse;
}

.messages-table th,
.messages-table td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #ecf0f1;
}

.messages-table th {
    background: #f8f9fa;
    color: #2c3e50;
}

.unread {
    font-weight: 700;
    background: #fdf9e6;
}

.view-link {
    display: inline-block;
    padding: 8px 12px;
    background: #4f46e5;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.2s ease;
}

.view-link:hover {
    background: #4338ca;
}

.message-card {
    margin-top: 20px;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
}

.message-card h3 {
    margin-top: 0;
    color: #2c3e50;
}

.message-card p {
    color: #34495e;
    line-height: 1.6;
}
</style>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="add_doctor.php">Add Doctor</a></li>
            <li><a href="doctors_list.php">Doctors List</a></li>
            <li><a href="appointments.php">All Appointments</a></li>
            <li><a href="messages.php" class="active">Messages</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>
    <main class="admin-content">
        <div class="admin-header">
            <h1>Messages</h1>
        </div>

        <div class="messages-table">
            <?php if (empty($messages)): ?>
                <p>No messages yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr><th>From</th><th>Subject</th><th>Message</th><th>Received</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $m): ?>
                            <tr class="<?php echo $m['is_read'] ? '' : 'unread'; ?>">
                                <td><?php echo htmlspecialchars($m['name']); ?><br><small><?php echo htmlspecialchars($m['email']); ?></small></td>
                                <td><?php echo htmlspecialchars($m['subject']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars(substr($m['message'],0,120))); ?><?php echo strlen($m['message'])>120 ? '...' : ''; ?></td>
                                <td><?php echo htmlspecialchars($m['created_at']); ?></td>
                                <td><a class="view-link" href="messages.php?id=<?php echo $m['id']; ?>">View</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <?php if (!empty($single)): ?>
            <div class="message-card">
                <h3>Message from <?php echo htmlspecialchars($single['name']); ?> &lt;<?php echo htmlspecialchars($single['email']); ?>&gt;</h3>
                <p><strong>Subject:</strong> <?php echo htmlspecialchars($single['subject']); ?></p>
                <p><?php echo nl2br(htmlspecialchars($single['message'])); ?></p>
                <p style="color:#666; font-size:13px;">Received: <?php echo htmlspecialchars($single['created_at']); ?></p>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
