<?php
include "../config/db.php";

if(isset($_GET['id'])){
    $id = (int) $_GET['id'];

    // Get image name first
    $getImg = "SELECT image FROM products WHERE product_id = $id";
    $imgRes = mysqli_query($conn, $getImg);

    if(mysqli_num_rows($imgRes) > 0){
        $imgRow = mysqli_fetch_assoc($imgRes);

        if(!empty($imgRow['image'])){
            $imgPath = "../assets/img/menu-list/" . $imgRow['image'];
            if(file_exists($imgPath)){
                unlink($imgPath); // image delete
            }
        }
    }

    // Delete product
    $sql = "DELETE FROM products WHERE product_id = $id";

    if(mysqli_query($conn, $sql)){
        header("Location: ../admin/products_view.php?deleted=1");
        exit;
    } else {
        echo "Delete failed!";
    }
} else {
    echo "Invalid request!";
}
