    <?php
    require 'config.php';
    if(isset($_GET['delete'])){
        $users_id = $_GET['delete'];

        // Delete child records first
        $stmt = $pdo->prepare("DELETE FROM orders WHERE users_id = ?");
        $stmt->execute([$users_id]);

        // Then delete parent
        $stmt = $pdo->prepare("DELETE FROM users WHERE users_id = ?");
        $stmt->execute([$users_id]);
    }
    ?>