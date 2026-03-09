<?php
session_start();
include "config.php";

// 1. Security Check: Only admins can view this page
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}

include 'header.php';

// 2. Fetch Enquiries
// We use a LEFT JOIN to get the current title from the properties table, 
// falling back to the stored property_title if the listing was deleted.
$query = "SELECT e.*, p.title as latest_title 
          FROM enquiries e 
          LEFT JOIN properties p ON e.property_id = p.id 
          ORDER BY e.created_at DESC";

$stmt = $pdo->query($query);
$enquiries = $stmt->fetchAll();
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<main class="admin-container">
    <div class="admin-header">
        <div class="admin-title-section">
            <h1 class="luxury-title">Client Enquiries</h1>
            <p class="gold-subtitle">Leads for your premium listings</p>
        </div>
        <a href="admin_dashboard.php" class="btn-back-admin">
            <i class="fas fa-arrow-left"></i> Dashboard
        </a>
    </div>

    

    <div class="enquiry-table-wrapper">
        <?php if (count($enquiries) > 0): ?>
            <table class="luxury-table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Client Details</th>
                        <th>Property</th>
                        <th>Message</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($enquiries as $row): ?>
                        <tr>
                            <td class="date-cell">
                                <span style="color: #c7a17a; font-weight: bold;">
                                    <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                </span><br>
                                <small style="opacity: 0.5;"><?php echo date('h:i A', strtotime($row['created_at'])); ?></small>
                            </td>
                            <td>
                                <strong style="color: #fff; font-size: 1.1rem; display: block; margin-bottom: 5px;">
                                    <?php echo htmlspecialchars($row['user_name']); ?>
                                </strong>
                                <a href="mailto:<?php echo $row['user_email']; ?>" class="email-link">
                                    <i class="far fa-envelope" style="margin-right: 5px;"></i><?php echo htmlspecialchars($row['user_email']); ?>
                                </a>
                            </td>
                            <td>
                                <a href="property_detail.php?id=<?php echo $row['property_id']; ?>" class="prop-link">
                                    <?php echo htmlspecialchars($row['latest_title'] ?? $row['property_title']); ?>
                                </a>
                            </td>
                            <td class="message-cell">
                                <div class="message-scroll">
                                    <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                                </div>
                            </td>
                            <td>
                                <div class="action-btns">
                                   
                                    <button onclick="deleteEnquiry(<?php echo $row['id']; ?>)" class="btn-delete-enq" title="Delete lead">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-data-state">
                <i class="fas fa-envelope-open"></i>
                <h3>No leads yet</h3>
                <p>New enquiries will appear here automatically.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<style>
    .admin-container { padding: 120px 40px 60px; background-color: #050505; min-height: 100vh; color: white; }
    .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 50px; }
    .luxury-title { font-size: 2.5rem; font-weight: 900; letter-spacing: -1px; margin: 0; }
    .gold-subtitle { color: #c7a17a; text-transform: uppercase; letter-spacing: 2px; font-size: 11px; font-weight: 700; }
    
    .enquiry-table-wrapper { background: #111; border: 1px solid #222; border-radius: 12px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
    .luxury-table { width: 100%; border-collapse: collapse; }
    .luxury-table th { background: #181818; color: #c7a17a; text-align: left; padding: 20px; font-size: 12px; text-transform: uppercase; border-bottom: 2px solid #222; }
    .luxury-table td { padding: 25px 20px; border-bottom: 1px solid #1a1a1a; vertical-align: middle; }
    
    .email-link { color: #c7a17a; text-decoration: none; font-size: 0.85rem; transition: 0.2s; }
    .email-link:hover { color: #fff; }

    .prop-link { color: #fff; text-decoration: none; font-weight: 600; border-left: 3px solid #c7a17a; padding-left: 10px; }
    .prop-link:hover { color: #c7a17a; }

    .message-scroll { max-height: 70px; overflow-y: auto; font-size: 13px; color: #888; line-height: 1.5; padding-right: 10px; }

    .action-btns { display: flex; gap: 12px; }
    .btn-reply { background: #c7a17a; color: #000; width: 42px; height: 42px; border-radius: 8px; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.3s; }
    .btn-reply:hover { background: #fff; transform: translateY(-2px); }
    
    .btn-delete-enq { background: #222; color: #666; width: 42px; height: 42px; border: none; border-radius: 8px; cursor: pointer; transition: 0.3s; }
    .btn-delete-enq:hover { background: #e50914; color: #fff; transform: translateY(-2px); }

    .btn-back-admin { background: transparent; border: 1px solid #333; color: #888; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-size: 14px; }
    .btn-back-admin:hover { border-color: #c7a17a; color: #fff; }

    .no-data-state { text-align: center; padding: 100px; color: #333; }
    .no-data-state i { font-size: 4rem; margin-bottom: 20px; }
</style>

<script>
function deleteEnquiry(id) {
    if(confirm("Permanently remove this lead from your records?")) {
        window.location.href = `delete_enquiry.php?id=${id}`;
    }
}
</script>

<?php include 'footer.php'; ?>