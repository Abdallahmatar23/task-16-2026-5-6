<?php
// require_once('../../inc/header.php');
// adminOnly();
// showMessage();
$product = $repo->find($_GET['id']);
?>

<div class="container py-5">
    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow-lg">

                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Update Product</h4>
                </div>

                <div class="card-body">

                    <form action="index.php?page=products" method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <input type="hidden" name="id" value="<?= $product['id'] ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" value="<?= $product['name'] ?>" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Price Before Discount</label>
                            <input type="number" name="price" value="<?= $product['price'] ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Discount</label>
                            <input type="number" name="discount" value="<?= $product['discount'] ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Brand</label>
                            <input type="text" name="brand" value="<?= $product['brand'] ?>" class="form-control">
                        </div>

                        <div class="mb-3">
                            <img src="<?= $product['image'] ?>" class="product-img">
                            <input type="text" name="image" value="<?= $product['image'] ?>" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?= $product['description'] ?></textarea>
                        </div>



                        <div class="d-grid">
                            <button class="btn btn-success btn-lg" name="update" type="submit">
                                Update Product
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>