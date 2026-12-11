<?php $action = $category['id'] === null ? '/admin/categories' : '/admin/categories/' . (int) $category['id']; ?>
<main>
    <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h2 class="text-center" style="margin-top: 30px">Add And Update Categories</h2>
            </div>
            <div class="panel-body">
                <form method="post" action="<?= e(url($action)) ?><?= csrf_field() ?>">
                    <div class="form-group">
                        <label for="name">Category Name:</label>
                        <input required type="text" class="form-control" id="name" name="name" maxlength="100" value="<?= e($category['name']) ?>">
                    </div>
                    <button class="btn btn-success">Save</button>
                </form>
            </div>
        </div>
    </div>
</main>
