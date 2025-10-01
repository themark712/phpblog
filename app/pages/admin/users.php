<?php if ($action == 'add') : ?>
    <h1 class="h3 mb-3 fw-normal">Create user</h1>
    <div class="row">
        <form method="post" enctype="multipart/form-data">
            <?php if (!empty($errors)) : ?>
                <div class="alert alert-danger p-2 ps-3">
                    Registration failed:<br>
                </div>
            <?php endif; ?>
            <div class="my-2">
                <label class="d-block">
                    <img class="d-block image-preview-edit" src="<?= get_image('') ?>" style="cursor: pointer;width: 150px;height: 150px;object-fit: cover;">
                    <input onchange="display_image_edit(this.files[0])" type="file" name="image" class="d-none">
                </label>
                <?php if (!empty($errors['image'])) : ?>
                    <div class="text-danger"><?= $errors['image'] ?></div>
                <?php endif; ?>
                <script>
                    function display_image_edit(file) {
                        document.querySelector(".image-preview-edit").src = URL.createObjectURL(file);
                    }
                </script>
            </div>
            <div class="form-floating mt-2 col-6">
                <input name="username" type="text" class="form-control ps-5" id="username" placeholder="user name" maxlength="25" value="<?= old_value('username') ?>">
                <label for="username" class="ps-4">User name</label>
            </div>
            <?php if (!empty($errors['username'])) : ?>
                <div class="text-danger ms-2"><?= $errors['username'] ?></div>
            <?php endif; ?>
            <div class="form-floating mt-2 col-6">
                <input name="email" type="email" class="form-control" id="email" placeholder="name@example.com" value="<?= old_value('email') ?>">
                <label for="email" class="ps-4">Email address</label>
            </div>
            <?php if (!empty($errors['email'])) : ?>
                <div class="text-danger ms-2"><?= $errors['email'] ?></div>
            <?php endif; ?>
            <div class="form-floating mt-2 col-6">
                <select name="role" class="form-control form-select ps-4">
                    <option value="">--select--</option>
                    <option value="user">user</option>
                    <option value="admin">admin</option>
                </select>
                <label for="role" class="ps-4">Role</label>
            </div>
            <?php if (!empty($errors['role'])) : ?>
                <div class="text-danger ms-2"><?= $errors['role'] ?></div>
            <?php endif; ?>
            <div class="form-floating mt-2 col-6">
                <input name="password" type="password" class="form-control" id="password" placeholder="Password" maxlength="16">
                <label for="password" class="ps-4">Password</label>
            </div>
            <?php if (!empty($errors['password'])) : ?>
                <div class="text-danger ms-2"><?= $errors['password'] ?></div>
            <?php endif; ?>
            <div class="form-floating mt-2 col-6">
                <input name="passwordc" type="password" class="form-control" id="passwordc" placeholder="Confirm password">
                <label for="passwordc" class="ps-4">Confirm Password</label>
            </div>
            <?php if (!empty($errors['passwordc'])) : ?>
                <div class="text-danger ms-2"><?= $errors['passwordc'] ?></div>
            <?php endif; ?>

            <div class="form-floating mt-2 col-6">
                <button class="btn btn-primary w-50 py-2 mt-2 float-start" type="submit">Create Account</button>
                <a class="btn btn-secondary w-25 py-2 mt-2 float-end" href="<?= ROOT ?>/admin/users">Back</a>
            </div>
        </form>
    </div>
<?php elseif ($action == 'edit') : ?>
    <h1 class="h3 mb-3 fw-normal">Edit user</h1>
    <div class="row">
        <form method="post" enctype="multipart/form-data">
            <?php if (!empty($row)) : ?>
                <?php if (!empty($errors)) : ?>
                    <div class="alert alert-danger p-2 ps-3">
                        Update failed: 
                    </div>
                <?php endif; ?>
                <div class="my-2">
                    <label class="d-block">
                        <img class="d-block image-preview-edit" src="<?= get_image($row['image']) ?>" style="cursor:pointer;width:150px;height:150px;object-fix:cover;">
                        <input type="file" name="image" class="d-none" onchange="display_image_edit(this.files[0]);">
                    </label>
                <?php if (!empty($errors['image'])) : ?>
                    <div class="text-danger"><?= $errors['image'] ?></div>
                <?php endif; ?>
                    <script>
                        function display_image_edit(file) {
                            document.querySelector(".image-preview-edit").src = URL.createObjectURL(file);
                        }
                    </script>
                </div>
                <div class="form-floating mt-2 col-6">
                    <input name="username" type="text" class="form-control" id="username" placeholder="user name" maxlength="25" value=<?= old_value('username', $row['username']) ?>>
                    <label for="username" class="ps-4">User name</label>
                </div>
                <?php if (!empty($errors['username'])) : ?>
                    <div class="text-danger ms-2"><?= $errors['username'] ?></div>
                <?php endif; ?>
                <div class="form-floating mt-2 col-6">
                    <input name="email" type="email" class="form-control" id="email" placeholder="name@example.com" value=<?= old_value('email', $row['email']) ?>>
                    <label for="email" class="ps-4">Email address</label>
                </div>
                <?php if (!empty($errors['email'])) : ?>
                    <div class="text-danger ms-2"><?= $errors['email'] ?></div>
                <?php endif; ?>
                <div class="form-floating mt-2 col-6">
                    <select name="role" class="form-control form-select ps-4">
                        <option value="">--select--</option>
                        <option value="user" <?=old_select('role','user',$row['role'])?>>user</option>
                        <option value="admin" <?=old_select('role','admin',$row['role'])?>>admin</option>
                    </select>
                    <label for="role" class="ps-4">Role</label>
                </div>
                <?php if (!empty($errors['role'])) : ?>
                    <div class="text-danger ms-2"><?= $errors['role'] ?></div>
                <?php endif; ?>
                <div class="form-floating mt-2 col-6">
                    <input name="password" type="password" class="form-control" id="password" placeholder="Password" maxlength="16" value="<?= old_value('password') ?>">
                    <label for="password" class="ps-4">Password</label>
                </div>
                <?php if (!empty($errors['password'])) : ?>
                    <div class="text-danger ms-2"><?= $errors['password'] ?></div>
                <?php endif; ?>
                <div class="form-floating mt-2 col-6">
                    <input name="passwordc" type="password" class="form-control" id="passwordc" placeholder="Confirm password" value="<?= old_value('password') ?>">
                    <label for="passwordc" class="ps-4">Confirm Password</label>
                </div>
                <?php if (!empty($errors['passwordc'])) : ?>
                    <div class="text-danger ms-2"><?= $errors['passwordc'] ?></div>
                <?php endif; ?>

                <div class="form-floating mt-3 col-6">
                    <button class="btn btn-primary w-50 float-start" type="submit">Save</button>
                    <a class="btn btn-secondary  w-25 float-end" href="<?= ROOT ?>/admin/users">Back</a>
                </div>
            <?php else : ?>
                <div class="alert alert-danger">User record not found</div>
            <?php endif; ?>
        </form>
    </div>
<?php elseif ($action == 'delete') : ?>
    <h1 class="h3 mb-3 fw-normal">Delete user</h1>
    <div class="row">
        <form method="post">
            <?php if (!empty($row)) : ?>
                <div class="form-floating py-0 mt-2 col-6">
                    <div class="form-control p-3" id="id"><?= $id ?></div>
                </div>
                <div class="form-floating p-0 mt-2 col-6">
                    <div class="form-control p-3" id="username"><?= old_value('username', $row['username']) ?></div>
                </div>
                <div class="form-floating p-0 mt-2 col-6">
                    <div class="form-control p-3" id="email"><?= old_value('email', $row['email']) ?></div>
                </div>
                <div class="form-floating mt-3 col-6">
                    <button class="btn btn-danger w-50 float-start" type="submit">Delete</button>
                    <a class="btn btn-secondary  w-25 float-end" href="<?= ROOT ?>/admin/users">Back</a>
                </div>
            <?php else : ?>
                <div class="alert alert-danger">User record not found</div>
            <?php endif; ?>
        </form>
    </div>

<?php else : ?>
    <h4>Users <a class="btn btn-primary sub" href="<?= ROOT ?>/admin/users/add">Add New</a></h4>

    <div class="table-responsive">
        <table class="table">
            <tr>
                <th>User ID</th>
                <th>User Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Image</th>
                <th>Date</th>
                <th>Action</th>
            </tr>

            <?php
                $limit = 10;
                $offset = ($PAGE['page_number'] - 1) * $limit;

                $query = "SELECT * FROM blog_users ORDER BY username limit $limit offset $offset";
                $rows = query($query);
            ?>

            <?php if (!empty($rows)) : ?>
                <?php foreach ($rows as $row) : ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= esc($row['username']) ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['role'] ?></td>
                        <td><img src="<?= get_image($row['image']) ?>" class="rounded-circle" style="width:30px;height:30px;object-fix:cover;"></td>
                        <td><?= date("j F Y", strtotime($row['date'])) ?></td>
                        <td>
                            <a class="btn btn-success sub me-1" href="<?= ROOT ?>/admin/users/edit/<?= $row['id'] ?>"><i class="bi bi-pencil"></i></button>
                                <a class="btn btn-danger sub ms-1" href="<?= ROOT ?>/admin/users/delete/<?= $row['id'] ?>"><i class="bi bi-trash-fill"></i></button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
    <div class="row">
        <div class="col-6">
            <a class="btn btn-primary sub" href="<?= $PAGE['first_link'] ?>">First Page</a>
        </div>
        <div class="col-3">
            <a class="btn btn-primary sub float-end" href="<?= $PAGE['prev_link'] ?>">Previous Page</a>
        </div>
        <div class="col-3">
            <a class="btn btn-primary sub float-end" href="<?= $PAGE['next_link'] ?>">Next Page</a>
        </div>
    </div>
<?php endif; ?>