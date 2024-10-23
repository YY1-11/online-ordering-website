<?php
session_start();
require_once '../includes/dbh.inc.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['review_id'])) {
    $review_id = intval($_GET['review_id']);
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$review_id]);

    header("Location: admin_reviews.php?status=review_deleted");
    exit();
}

$stmt = $pdo->query("SELECT r.id, r.comment, r.rating, r.created_at, u.firstName, u.lastName, p.name as product_name
                    FROM reviews r
                    JOIN users u ON r.user_id = u.id
                    JOIN products p ON r.product_id = p.id
                    ORDER BY r.created_at ASC");
$reviews = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Reviews</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>



<h1>Manage Reviews</h1>

<?php if ($reviews): ?>

        <table>
            <thead>
                <tr>
                    <th>Review ID</th>
                    <th>Product</th>
                    <th>User</th>
                    <th>Review Text</th>
                    <th>Rating</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reviews as $review): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($review['id']); ?></td>
                        <td class="product-name"><?php echo htmlspecialchars($review['product_name']); ?></td>
                        <td><?php echo htmlspecialchars($review['firstName'] . ' ' . $review['lastName']); ?></td>
                        <td><?php echo htmlspecialchars($review['comment']); ?></td>
                        <td><?php echo htmlspecialchars($review['rating']); ?></td>
                        <td><?php echo htmlspecialchars($review['created_at']); ?></td>
                        <td class="actions">
                            <a class="delete-button" href="admin_reviews.php?action=delete&review_id=<?php echo $review['id']; ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

<?php else: ?>
    <p class="error-message">No reviews found!</p>
<?php endif; ?>
</body>
</html>
