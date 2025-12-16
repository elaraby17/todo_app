<?php include "inc/header.php";?>
    <div class="container">
        <div class="row">
            <div class="col-8 mx-auto">
                <form action="handlers/store-task.php" method="POST" class="form border p-2 my-5">
                    <?php if(isset($_SESSION['success'])):?>
                    <div class="alert alert-success text-center">
                        <?php
                          echo $_SESSION['success'];
                          unset( $_SESSION['success']);
                          ?>
                    </div>
                        <?php endif;?>
                        <?php if(isset($_SESSION['errors'])):?>
                    <div class="alert alert-danger text-center">
                        <?php
                          echo $_SESSION['errors'];
                          unset( $_SESSION['errors']);
                          ?>
                    </div>
                        <?php endif;?>
                        <input type="text" name="title" class="form-control my-3 border border-success"
                            placeholder="add new todo">
                        <input type="submit" value="Add" class="form-control btn btn-primary my-3 "
                            placeholder="add new todo">
                </form>
            </div>
            <div class="col-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Task</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($task = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $task['id']; ?></td>
                            <td><?php echo $task['title']; ?></td>
                            <td>
                                <a href="handlers/delete-task.php?id=<?php echo $task['id']; ?>" class="btn btn-danger"><i class="fa-solid fa-trash-can"></i> </a>
                                <a href="update.php?id=<?php echo $task['id']; ?>" class="btn btn-info"><i class="fa-solid fa-edit"></i> </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php include "inc/footer.php";?>