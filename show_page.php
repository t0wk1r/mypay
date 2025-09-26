<?php
require 'db/config.php';

// Pagination settings
$limit = 10;
$page = isset($_GET['page']) ? max((int)$_GET['page'], 1) : 1;
$start = ($page - 1) * $limit;

// Search query
$search = $_GET['search'] ?? '';
$search_sql = '';
$params = [];

if (!empty($search)) {
    $search_sql = "WHERE sender LIKE ? OR trxid LIKE ? OR sms LIKE ?";
    $like = "%" . $search . "%";
    $params = [$like, $like, $like];
}

// Count total rows
$count_sql = "SELECT COUNT(*) FROM bkash_payments " . $search_sql;
$stmt = $conn->prepare($count_sql);

if ($params) {
    $stmt->bind_param(str_repeat("s", count($params)), ...$params);
}
$stmt->execute();
$stmt->bind_result($total_rows);
$stmt->fetch();
$stmt->close();

$total_pages = ceil($total_rows / $limit);

// Fetch paginated data
$data_sql = "SELECT id, sender, trxid, amount, sms FROM bkash_payments " . $search_sql . " ORDER BY id DESC LIMIT ?, ?";
$stmt = $conn->prepare($data_sql);

if ($params) {
    $types = str_repeat("s", count($params)) . "ii";
    $params[] = $start;
    $params[] = $limit;
    $stmt->bind_param($types, ...$params);
} else {
    $stmt->bind_param("ii", $start, $limit);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All bKash Transactions</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            padding: 8px;
            border: 1px solid #aaa;
            text-align: left;
        }
        .pagination a {
            margin: 0 3px;
            padding: 4px 8px;
            border: 1px solid #aaa;
            text-decoration: none;
            color: #333;
        }
        .pagination a.active {
            font-weight: bold;
            background-color: #ddd;
        }
        .search-box {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h2>bKash Transaction Data</h2>

    <form method="get" class="search-box">
        <input type="text" name="search" placeholder="Search sender, trxid or sms" value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>SENDER</th>
                <th>TrxID</th>
                <th>Amount</th>
                <th>SMS</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['sender']) ?></td>
                    <td><?= htmlspecialchars($row['trxid']) ?></td>
                    <td><?= htmlspecialchars($row['amount']) ?></td>
                    <td><?= htmlspecialchars($row['sms']) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No data found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a class="<?= $i == $page ? 'active' : '' ?>" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
</body>
</html>

<?php $stmt->close(); $conn->close(); ?>
