<?php
require_once '../includes/core/auth.php';
require_login();
require_once '../includes/core/db.php';

// Fetch summary stats
$total_reservations = $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
$total_messages = $pdo->query("SELECT COUNT(*) FROM contact_submissions")->fetchColumn();
$total_bikes = $pdo->query("SELECT COUNT(*) FROM bikes")->fetchColumn();

// Fetch latest data
$reservations = $pdo->query("SELECT r.*, b.name as bike_name FROM reservations r LEFT JOIN bikes b ON r.bike_id = b.id ORDER BY created_at DESC LIMIT 10")->fetchAll();
$messages = $pdo->query("SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 10")->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | BikeTours Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <img src="../assets/img/logoT.png" alt="Logo" style="width: 120px; align-self: center;">
            <nav class="admin-nav">
                <a href="index.php" class="active">Dashboard</a>
                <a href="#reservations">Reservations</a>
                <a href="#messages">Messages</a>
                <a href="#">Manage Bikes</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </nav>
        </aside>

        <main class="main-content">
            <header style="margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 style="font-size: 2.5rem; letter-spacing: -1px;">Dashboard</h1>
                    <p style="color: var(--text-muted);">Welcome back, <?php echo $_SESSION['admin_username']; ?>.</p>
                </div>
                <div
                    style="background: var(--card-bg); padding: 10px 20px; border-radius: 12px; border: 1px solid var(--glass-border);">
                    <span style="font-size: 0.9rem;"><?php echo date('F j, Y'); ?></span>
                </div>
            </header>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Reservations</h3>
                    <div class="value"><?php echo $total_reservations; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Contact Messages</h3>
                    <div class="value"><?php echo $total_messages; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Available Bikes</h3>
                    <div class="value"><?php echo $total_bikes; ?></div>
                </div>
            </div>

            <section id="reservations" class="data-table-container">
                <div class="table-header">
                    <h2>Recent Reservations</h2>
                    <a href="#"
                        style="color: var(--primary-color); font-size: 0.85rem; font-weight: 600; text-decoration: none;">View
                        All</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Bike</th>
                            <th>Customer Email</th>
                            <th>Phone</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservations as $row):
                            $clean_phone = preg_replace('/[^0-9]/', '', $row['user_phone']);
                            ?>
                            <tr>
                                <td style="font-weight: 600;">
                                    <?php echo htmlspecialchars($row['bike_name'] ?? 'Unknown'); ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['user_email']); ?></td>
                                <td><?php echo htmlspecialchars($row['user_phone']); ?></td>
                                <td style="color: var(--text-muted); font-size: 0.8rem;">
                                    <?php echo date('M d, H:i', strtotime($row['created_at'])); ?>
                                </td>
                                <td><span id="status-badge-<?php echo $row['id']; ?>"
                                        class="badge badge-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></span>
                                </td>
                                <td>
                                    <a href="https://wa.me/<?php echo $clean_phone; ?>" target="_blank"
                                        class="action-btn whatsapp-link" title="Contact on WhatsApp">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                                            <path
                                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                        </svg>
                                    </a>
                                    <button class="action-btn"
                                        onclick="toggleStatus(<?php echo $row['id']; ?>, '<?php echo $row['status']; ?>')">Edit
                                        Status</button>
                                    <button class="action-btn delete"
                                        onclick="deleteItem(<?php echo $row['id']; ?>, 'reservation', this)">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>

            <section id="messages" class="data-table-container">
                <div class="table-header">
                    <h2>Recent Messages</h2>
                    <a href="#"
                        style="color: var(--primary-color); font-size: 0.85rem; font-weight: 600; text-decoration: none;">View
                        All</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Subject</th>
                            <th>Email</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                            <tr>
                                <td style="font-weight: 600;"><?php echo htmlspecialchars($msg['name']); ?></td>
                                <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                <td style="color: var(--text-muted); font-size: 0.8rem;">
                                    <?php echo date('M d, H:i', strtotime($msg['created_at'])); ?>
                                </td>
                                <td>
                                    <button class="action-btn"
                                        onclick="alert('Message Content:\n\n<?php echo str_replace(["\r", "\n"], "\\n", addslashes(htmlspecialchars($msg['message']))); ?>')">Read</button>
                                    <button class="action-btn delete"
                                        onclick="deleteItem(<?php echo $msg['id']; ?>, 'message', this)">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <script>
        // Smooth scroll and active state
        document.querySelectorAll('.admin-nav a').forEach(link => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                if (href.startsWith('#')) {
                    e.preventDefault();
                    document.querySelector(href).scrollIntoView({ behavior: 'smooth' });

                    // Update active class
                    document.querySelectorAll('.admin-nav a').forEach(l => l.classList.remove('active'));
                    link.classList.add('active');
                } else if (href === '#') {
                    e.preventDefault();
                    alert('This feature (Manage Bikes) is coming soon!');
                }
            });
        });

        async function toggleStatus(id, currentStatus) {
            const nextStatus = currentStatus === 'pending' ? 'confirmed' : 'pending';
            if (!confirm(`Switch status to ${nextStatus.toUpperCase()}?`)) return;

            const formData = new FormData();
            formData.append('action', 'update_status');
            formData.append('id', id);
            formData.append('type', 'reservation');
            formData.append('status', nextStatus);

            try {
                const response = await fetch('actions.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    const badge = document.getElementById(`status-badge-${id}`);
                    badge.className = `badge badge-${nextStatus}`;
                    badge.innerText = nextStatus;

                    // Update the onclick for toggle
                    const btn = badge.closest('tr').querySelector('button[onclick^="toggleStatus"]');
                    btn.setAttribute('onclick', `toggleStatus(${id}, '${nextStatus}')`);
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Connection error.');
            }
        }

        async function deleteItem(id, type, btn) {
            if (!confirm(`Are you sure you want to delete this ${type}?`)) return;

            const row = btn.closest('tr');
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            formData.append('type', type);

            try {
                const response = await fetch('actions.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    row.style.transition = '0.3s';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(20px)';
                    setTimeout(() => row.remove(), 300);
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Connection error. Please try again.');
            }
        }
    </script>
</body>

</html>