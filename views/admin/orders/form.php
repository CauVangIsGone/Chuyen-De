<main>
    <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h2 class="text-center">Update Order Form</h2>
            </div>
            <div class="panel-body">
                <form method="post" action="<?= e(url('/admin/orders/' . (int) $order['id'])) ?><?= csrf_field() ?>">
                    <div class="form-group">
                        <label for="fullname">Full Name:</label>
                        <input required type="text" class="form-control" id="fullname" name="fullname" maxlength="50" value="<?= e($order['fullname']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input required type="text" class="form-control" id="email" name="email" maxlength="150" value="<?= e($order['email']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone_number">Phone Number:</label>
                        <input required type="text" class="form-control" id="phone_number" name="phone_number" maxlength="20" value="<?= e($order['phone_number']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="address">Address:</label>
                        <input required type="text" class="form-control" id="address" name="address" maxlength="200" value="<?= e($order['address']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="status">Choose Status:</label>
                        <select class="form-control" id="status" name="status">
                            <option value="">--Choose Status--</option>
                            <?php foreach ($statuses as $s): ?>
                                <option value="<?= e($s) ?>"<?= $s === $order['status'] ? ' selected' : '' ?>><?= e($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button class="btn btn-success">Save</button>
                </form>

                <h3 style="margin-top: 30px">Order Lines</h3>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lines as $line): ?>
                            <tr>
                                <td><?= e($line['title']) ?></td>
                                <td><?= e(money((int) $line['price'])) ?></td>
                                <td><?= e($line['num']) ?></td>
                                <td><?= e(money((int) $line['total_money'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
