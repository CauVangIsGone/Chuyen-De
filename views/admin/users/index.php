<main>
    <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h2 class="text-center" style="margin-top: 15px;">All Users</h2>
            </div>
            <div class="panel-body">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50px">User ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Address</th>
                            <th>Role</th>
                            <th>Update At</th>
                            <th width="50px"></th>
                            <th width="50px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $item): ?>
                            <tr>
                                <td><?= e($item['id']) ?></td>
                                <td><?= e($item['name']) ?></td>
                                <td><?= e($item['email']) ?></td>
                                <td><?= e($item['phone_number']) ?></td>
                                <td><?= e($item['address']) ?></td>
                                <td><?= e($item['role_name']) ?></td>
                                <td><?= e($item['updated_at']) ?></td>
                                <td>
                                    <a href="<?= e(url('/admin/users/' . (int) $item['id'] . '/edit')) ?>"><button class="btn btn-warning">Update</button></a>
                                </td>
                                <td>
                                    <form method="post" action="<?= e(url('/admin/users/' . (int) $item['id'] . '/delete')) ?>" onsubmit="return confirm('Delete?')"><?= csrf_field() ?>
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
