<main>
    <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h2 class="text-center" style="margin-top: 15px;">Categories</h2>
            </div>
            <div class="panel-body">
                <a href="<?= e(url('/admin/categories/create')) ?>">
                    <button class="btn btn-success" style="margin-bottom: 15px;">Add Category</button>
                </a>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50px">No</th>
                            <th>Category Name</th>
                            <th width="50px"></th>
                            <th width="50px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $i => $item): ?>
                            <tr>
                                <td><?= e($i + 1) ?></td>
                                <td><?= e($item['name']) ?></td>
                                <td>
                                    <a href="<?= e(url('/admin/categories/' . (int) $item['id'] . '/edit')) ?>"><button class="btn btn-warning">Update</button></a>
                                </td>
                                <td>
                                    <form method="post" action="<?= e(url('/admin/categories/' . (int) $item['id'] . '/delete')) ?>" onsubmit="return confirm('Delete?')"><?= csrf_field() ?>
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
