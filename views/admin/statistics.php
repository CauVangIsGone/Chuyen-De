<main>
    <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h2 class="text-center" style="margin-top: 35px; margin-bottom: 35px;"><?= e($label) ?></h2>
            </div>
            <div class="panel-body">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50px">No</th>
                            <th>Order ID</th>
                            <th>Order Date</th>
                            <th>Total Money</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $i => $item): ?>
                            <tr>
                                <td><?= e($i + 1) ?></td>
                                <td><?= e($item['id']) ?></td>
                                <td><?= e($item['order_date']) ?></td>
                                <td><?= e(money((int) $item['total_money'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p style="font-size: 30px; color: red">
                    Total Revenue: <?= e(money($total)) ?>
                </p>
            </div>
        </div>
    </div>
</main>
