<?php
// use Abdallah\Pms\Classes\Database;
// use Abdallah\Pms\Classes\ProductRepository;

// $pdo = (new Database())->connect();
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $repo->delete($id);
    echo "Product Delete Successfully.";
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $repo->update($id, $_POST);
    echo "Product Updated Successfully.";
}
if (isset($_POST['create'])) {
    $data = $_POST;
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $imageName = time() . '_' . $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp, $uploadDir . $imageName);

        $data['image'] = $imageName;
    }
    $repo->create($data);
    echo "Product created Successfully.";
}


$products = $repo->getAllProducts();
?>

<header class="bg-dark py-5">
    <div class="container text-center text-white">
        <h1 class="display-4 fw-bold">Products</h1>
    </div>
</header>

<section class="py-5">

    <div class="container">

        <div class="card shadow">

            <div class="card-body">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Product Name</th>
                            <th>Price Before Discount</th>
                            <!-- <th>Price After Discount</th> -->
                            <th>Product Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        foreach ($products as $product):
                        ?>

                            <tr>

                                <td><?= $product['id'] ?></td>

                                <td class="fw-semibold"> <?= $product['name'] ?> </td>

                                <td>$<?= $product['price'] ?></td>

                                <td><img class="card-img-top" src="<?= $product['image'] ?>" alt="<?= $product['name']  ?>" style="height:20px; object-fit:cover;"></td>

                                <!-- <td>$<? //= $product['newPrice'] 
                                            ?></td> -->


                                <td>


                                    <div class="action-group">
                                        <a href="index.php?page=edit-product&id=<?= $product['id'] ?>" class="btn btn-primary btn-sm">
                                            Edit
                                        </a>

                                        <form method="POST" action="index.php?page=products">
                                            <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                            <button type="submit" name="delete" class="btn btn-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <tr>


                            <td colspan="2" class="fw-bold">Number of Products</td>

                            <td colspan="2" class="text-success fw-bold">
                                <?= count($products); 
                                ?>
                            </td>

                            <td>
                                <a href="index.php?page=create-product"
                                    class="btn btn-primary">
                                    Add Product
                                </a>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>
        </div>

    </div>

</section>