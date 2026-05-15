<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] !== 1) {
    header("Location: index.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "rusagraphy_db");
if ($conn->connect_error) {
    die("Connection failed.");
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// ── Fetch messages sent via the contact form
$stmt = $conn->prepare("SELECT fullname, email, message, created_at FROM contacts ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
$messages = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total = count($messages);
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubutumwa — RUSAGRAPHY ROOM LIMITED</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Source+Sans+3:ital,wght@0,300;0,400;0,600;1,300;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="templatemo-parallax-starter.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #111;
            min-height: 100vh;
        }

        /* ── Top bar ───────────────────────────────── */
        .dashboard-nav {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(0,0,0,0.85);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .dashboard-nav .nav-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
        }
        .nav-logo {
            font-family: 'Oswald', sans-serif;
            font-size: 18px;
            letter-spacing: 4px;
            color: #fff;
            text-decoration: none;
        }
        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .nav-user {
            font-family: 'Source Sans 3', sans-serif;
            font-size: 14px;
            color: rgba(255,255,255,0.45);
        }
        .nav-user span {
            color: #fff;
            font-weight: 600;
        }
        .btn-logout {
            font-family: 'Oswald', sans-serif;
            font-size: 12px;
            letter-spacing: 3px;
            color: rgba(255,255,255,0.6);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 8px 22px;
            background: transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            text-decoration: none;
        }
        .btn-logout:hover {
            background: #fff;
            color: #111;
            border-color: #fff;
        }

        /* ── Main layout ───────────────────────────── */
        .dashboard-wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 110px 30px 60px;
        }

        /* ── Page title ────────────────────────────── */
        .page-heading {
            font-family: 'Oswald', sans-serif;
            font-weight: 300;
            font-size: clamp(32px, 5vw, 52px);
            letter-spacing: 8px;
            color: #fff;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .page-sub {
            font-family: 'Source Sans 3', sans-serif;
            font-size: 13px;
            letter-spacing: 4px;
            color: rgba(255,255,255,0.35);
            text-transform: uppercase;
            margin-bottom: 50px;
        }

        /* ── Stats strip ───────────────────────────── */
        .stats-strip {
            display: flex;
            gap: 20px;
            margin-bottom: 50px;
        }
        .stat-card {
            flex: 1;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.10);
            padding: 28px 24px;
        }
        .sc-label {
            font-family: 'Source Sans 3', sans-serif;
            font-size: 11px;
            letter-spacing: 3px;
            color: rgba(255,255,255,0.35);
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .sc-value {
            font-family: 'Oswald', sans-serif;
            font-size: 38px;
            font-weight: 300;
            color: #fff;
        }

        /* ── Section label ──────────────────────────── */
        .section-label {
            font-family: 'Oswald', sans-serif;
            font-size: 12px;
            font-weight: 400;
            letter-spacing: 4px;
            color: rgba(255,255,255,0.35);
            text-transform: uppercase;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        /* ── Messages table ─────────────────────────── */
        .msg-table-wrap {
            margin-bottom: 60px;
        }
        .msg-table {
            width: 100%;
            border-collapse: collapse;
        }
        .msg-table th {
            font-family: 'Oswald', sans-serif;
            font-size: 11px;
            letter-spacing: 3px;
            color: rgba(255,255,255,0.30);
            text-transform: uppercase;
            text-align: left;
            padding: 10px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .msg-table td {
            font-family: 'Source Sans 3', sans-serif;
            font-size: 14px;
            color: rgba(255,255,255,0.70);
            padding: 18px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            vertical-align: top;
            line-height: 1.65;
        }
        .msg-table tr:last-child td { border-bottom: none; }
        .msg-table tbody tr:hover td { background: rgba(255,255,255,0.025); }

        .msg-sender {
            font-weight: 600;
            color: #fff;
        }
        .msg-email {
            font-size: 12px;
            color: rgba(255,255,255,0.35);
            letter-spacing: 0.3px;
            margin-top: 3px;
        }
        .msg-date {
            font-size: 12px;
            color: rgba(255,255,255,0.30);
            white-space: nowrap;
        }
        .msg-preview { max-width: 420px; }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: rgba(255,255,255,0.20);
            font-family: 'Source Sans 3', sans-serif;
            font-size: 15px;
            letter-spacing: 1px;
        }

        /* ── Back link ──────────────────────────────── */
        .back-link {
            font-family: 'Oswald', sans-serif;
            font-size: 13px;
            letter-spacing: 3px;
            color: rgba(255,255,255,0.40);
            text-transform: uppercase;
            text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            padding-bottom: 2px;
            transition: color 0.3s;
        }
        .back-link:hover { color: #fff; }

        /* ── Footer ─────────────────────────────────── */
        .dashboard-footer {
            text-align: center;
            padding: 24px 20px;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 13px;
            color: rgba(255,255,255,0.18);
            letter-spacing: 1px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        /* ── Responsive ─────────────────────────────── */
        @media (max-width: 768px) {
            .stats-strip { flex-direction: column; }
            .msg-table th:nth-child(3),
            .msg-table td:nth-child(3) { display: none; }
            .nav-user { display: none; }
            .dashboard-wrap { padding: 90px 16px 40px; }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="dashboard-nav">
        <div class="nav-inner">
            <a href="index.php" class="nav-logo">RUSAGRAPHY ROOM LIMITED</a>
            <div class="nav-right">
                <span class="nav-user">Logged in as <span><?= htmlspecialchars($user_name) ?></span></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Dashboard -->
    <div class="dashboard-wrap">

        <h1 class="page-heading">Ubutumwa</h1>
        <p class="page-sub">Messages received via your portfolio contact form</p>

        <!-- Stats -->
        <div class="stats-strip">
            <div class="stat-card">
                <div class="sc-label">Total messages</div>
                <div class="sc-value"><?= $total ?></div>
            </div>
            <div class="stat-card">
                <div class="sc-label">Latest from</div>
                <div class="sc-value" style="font-size:20px; padding-top:10px;">
                    <?= $total > 0 ? htmlspecialchars($messages[0]['fullname']) : '—' ?>
                </div>
            </div>
            <div class="stat-card">
                <div class="sc-label">Portfolio</div>
                <div class="sc-value" style="font-size:16px; padding-top:14px;">
                    <a href="index.php" class="back-link">← Back to site</a>
                </div>
            </div>
        </div>

        <!-- Inbox -->
        <div class="msg-table-wrap">
            <div class="section-label">Inbox</div>

            <?php if ($total === 0): ?>
                <div class="empty-state">No messages yet. Share your portfolio to start receiving them.</div>
            <?php else: ?>
            <table class="msg-table">
                <thead>
                    <tr>
                        <th>From</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                    <tr>
                        <td>
                            <div class="msg-sender"><?= htmlspecialchars($msg['fullname']) ?></div>
                            <div class="msg-email"><?= htmlspecialchars($msg['email']) ?></div>
                        </td>
                        <td class="msg-preview"><?= nl2br(htmlspecialchars($msg['message'])) ?></td>
                        <td class="msg-date"><?= date('d M Y', strtotime($msg['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

    </div>

    <footer class="dashboard-footer">
        &copy; 2026 RUSAGRAPHY ROOM LIMITED &mdash; Private dashboard
    </footer>

</body>
</html>