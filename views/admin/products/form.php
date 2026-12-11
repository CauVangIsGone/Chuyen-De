<?php $action = $product['id'] === null ? '/admin/products' : '/admin/products/' . (int) $product['id']; ?>
<main>
    <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h2 class="text-center" style="margin-top: 30px">Add And Update Products</h2>
            </div>
            <div class="panel-body">
                <form method="post" action="<?= e(url($action)) ?>"><?= csrf_field() ?>
                    <div class="form-group">
                        <label for="title">Product Name:</label>
                        <input required type="text" class="form-control" id="title" name="title" maxlength="250" value="<?= e($product['title']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="category_id">Choose Category:</label>
                        <select required class="form-control" id="category_id" name="category_id">
                            <option value="">--Choose Product's Category--</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= e($cat['id']) ?>"<?= (string) $cat['id'] === (string) $product['category_id'] ? ' selected' : '' ?>><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="price">Price:</label>
                        <input required type="number" min="0" class="form-control" id="price" name="price" value="<?= e($product['price']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="discount">Discount Price:</label>
                        <input required type="number" min="0" class="form-control" id="discount" name="discount" value="<?= e($product['discount']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="thumbnail">Thumbnail:</label>
                        <input type="text" class="form-control" id="thumbnail" name="thumbnail" maxlength="500" value="<?= e($product['thumbnail']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="description">Content:</label>
                        <textarea class="form-control" rows="5" id="description" name="description"><?= e($product['description']) ?></textarea>
                    </div>
                    <button class="btn btn-success">Save</button>
                </form>
            </div>
        </div>
    </div>
    <script>
        $(function () {
            $('#description').summernote({height: 250});
        });
    </script>
</main>
