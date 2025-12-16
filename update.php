  <?php include "inc/header.php";
        $conn =mysqli_connect("localhost", "root", "", "todo_app");
        if (!$conn) {
           echo "Connection failed: " . mysqli_connect_error($conn);
        }
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
               $sql = "SELECT * FROM `tasks` WHERE id = $id";
               $result = mysqli_query($conn, $sql);
               $task = mysqli_fetch_assoc($result);
        }
  ?>
      <div class="container">
        <div class="row">
            <div class="col-8 mx-auto">
  <form action="handlers/edit-task.php?id=<?php echo $task['id']; ?>" method="POST" class="form border p-2 my-5">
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
       <input type="text" name="title" class="form-control my-3 border border-success" placeholder="add new todo" value="<?php echo isset($task['title']) ? $task['title'] : '' ; ?>">
       <input type="submit" value="Add" class="form-control btn btn-primary my-3 " placeholder="add new todo">
   </form>

            </div>
        </div>
    </div>  
<?php include "inc/footer.php";?>