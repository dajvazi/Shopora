<?php 
include('../config/dbcon.php');

if (isset($_POST['query'])) {
    $search = mysqli_real_escape_string($con, $_POST['query']);

    $search_query = "
        SELECT id, name, selling_price, image, slug
        FROM products
        WHERE name LIKE '%$search%' 
           OR description LIKE '%$search%' 
        LIMIT 6
    ";

    $result = mysqli_query($con, $search_query);

    if (mysqli_num_rows($result) > 0) {
        echo '<div class="list-group">'; 

        while ($row = mysqli_fetch_assoc($result)) { ?>
            
            <a href="/phpecom/product-view.php?product=<?= urlencode($row['slug']); ?>" 
               class="list-group-item list-group-item-action d-flex align-items-center py-2">
               
                <!-- Image -->
                <img src="/phpecom/uploads/<?= htmlspecialchars($row['image']); ?>" 
                     alt="<?= htmlspecialchars($row['name']); ?>" 
                     class="rounded me-3" style="width:60px; height:60px; object-fit:cover;">
                
                <!-- Product Info -->
                <div class="flex-grow-1">
                    <div class="fw-bold"><?= htmlspecialchars($row['name']); ?></div>
                    <small class="text-success fw-bold"><?= number_format($row['selling_price'], 2); ?> €</small>
                </div>

                <!-- Button -->
                <div>
                    <button class="btn btn-sm btn-transparent" style="color:#8b5cf6">View -></button>
                </div>
            </a>

        <?php }
        echo '</div>';
    } else {
        echo '<div class="p-2 text-muted text-center">Asnjë produkt nuk u gjet.</div>';
    }
}
?>
