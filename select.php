    <?php
    require 'config.php';
    
    $stmt = $pdo->query("SELECT * FROM orders JOIN users ON orders.users_id = users.users_id");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>