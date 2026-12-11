<main>
    <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h2 class="text-center" style="margin-top: 15px;">All Products</h2>
            </div>
            <div class="panel-body">
                <a href="<?= e(url('/admin/products/create')) ?>">
                    <button class="btn btn-success" style="margin-bottom: 15px;">Add Products</button>
                </a>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50px">No</th>
                            <th>Thumbnail</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Discount</th>
                            <th>Category</th>
                            <th>Update At</th>
                            <th width="50px"></th>
                            <th width="50px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $i => $item): ?>
                            <tr>
                                <td><?= e($i + 1) ?></td>
                                <td><img src="<?= e($item['thumbnail']) ?>" alt="" style="max-width: 100px"></td>
                                <td><?= e($item['title']) ?></td>
                                <td><?= e(money((int) $item['price'])) ?></td>
                                <td><?= e(money((int) $item['discount'])) ?></td>
                                <td><?= e($item['category_name']) ?></td>
                                <td><?= e($item['updated_at']) ?></td>
                                <td>
                                    <a href="<?= e(url('/admin/products/' . (int) $item['id'] . '/edit')) ?>"><button class="btn btn-warning">Update</button></a>
                                </td>
                                <td>
                                    <form method="post" action="<?= e(url('/admin/products/' . (int) $item['id'] . '/delete')) ?><?= csrf_field() ?>" onsubmit="return confirm('Delete?')">
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
