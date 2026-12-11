<main>
    <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h2 class="text-center" style="margin-top: 30px; margin-bottom: 40px">Feedbacks</h2>
            </div>
            <div class="panel-body">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50px">No</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Subject Name</th>
                            <th width="300px">Note</th>
                            <th width="50px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($feedback as $i => $item): ?>
                            <tr>
                                <td><?= e($i + 1) ?></td>
                                <td><?= e($item['firstname']) ?></td>
                                <td><?= e($item['lastname']) ?></td>
                                <td><?= e($item['email']) ?></td>
                                <td><?= e($item['phone_number']) ?></td>
                                <td><?= e($item['subject_name']) ?></td>
                                <td><?= e($item['note']) ?></td>
                                <td>
                                    <form method="post" action="<?= e(url('/admin/feedback/' . (int) $item['id'] . '/delete')) ?>" onsubmit="return confirm('Delete?')"><?= csrf_field() ?>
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
