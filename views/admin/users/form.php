<main>
    <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h2 class="text-center" style="margin-top: 30px">Update User Info</h2>
            </div>
            <div class="panel-body">
                <form method="post" action="<?= e(url('/admin/users/' . (int) $user['id'])) ?>"><?= csrf_field() ?>
                    <div class="form-group">
                        <label for="name">User Name:</label>
                        <input required type="text" class="form-control" id="name" name="name" maxlength="50" value="<?= e($user['name']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="role_id">Choose Role:</label>
                        <select required class="form-control" id="role_id" name="role_id">
                            <option value="">--Choose Role--</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= e($role['id']) ?>"<?= (string) $role['id'] === (string) $user['role_id'] ? ' selected' : '' ?>><?= e($role['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input required type="text" class="form-control" id="email" name="email" maxlength="150" value="<?= e($user['email']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone_number">Phone Number:</label>
                        <input required type="text" class="form-control" id="phone_number" name="phone_number" maxlength="20" value="<?= e($user['phone_number']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="address">Address:</label>
                        <input required type="text" class="form-control" id="address" name="address" maxlength="200" value="<?= e($user['address']) ?>">
                    </div>
                    <button class="btn btn-success">Save</button>
                </form>
            </div>
        </div>
    </div>
</main>
