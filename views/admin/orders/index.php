<main>
    <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h2 class="text-center" style="margin-top: 30px; margin-bottom: 40px">Orders</h2>
            </div>
            <div class="panel-body">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50px">No</th>
                            <th>User ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Address</th>
                            <th>Order Date</th>
                            <th>Status</th>
                            <th>Total Money</th>
                            <th width="50px"></th>
                            <th width="50px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $i => $item): ?>
                            <tr>
                                <td><?= e($i + 1) ?></td>
                                <td><?= e($item['user_id']) ?></td>
                                <td><?= e($item['fullname']) ?></td>
                                <td><?= e($item['email']) ?></td>
                                <td><?= e($item['phone_number']) ?></td>
                                <td><?= e($item['address']) ?></td>
                                <td><?= e($item['order_date']) ?></td>
                                <td><?= e($item['status']) ?></td>
                                <td><?= e(money((int) $item['total_money'])) ?></td>
                                <td>
                                    <a href="<?= e(url('/admin/orders/' . (int) $item['id'] . '/edit')) ?>"><button class="btn btn-warning">Update</button></a>
                                </td>
                                <td>
                                    <form method="post" action="<?= e(url('/admin/orders/' . (int) $item['id'] . '/delete')) ?><?= csrf_field() ?>" onsubmit="return confirm('Delete?')">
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
