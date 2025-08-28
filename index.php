<?php
session_start();
require_once "header.php";
 ?>


<div class="container">
  <div class="row">
    <div class="col-lg-8 m-auto">

      <!-- Main Card -->
      <div class="card p-5 mt-5">
        <h3 class="display-6 text-center mb-3">Momo(Dumpo) To-Do List</h3>

        <!-- Add Task Form -->
        <form class="mb-4" action="index_valid.php" method="post">
          <div class="input-group input-group-lg">
            <input type="text" class="form-control" name="textfield" placeholder="✍️ Enter your task" required>
            <div class="input-group-append">
              <button class="btn btn-success" type="submit" name="addtask">Add Task</button>
            </div>
          </div>
        </form>

        <!-- Alerts -->
        <?php if(isset($_SESSION['delete_success'])): ?>
          <div class="alert alert-danger text-center"><?= $_SESSION['delete_success']; ?></div>
          <?php unset($_SESSION['delete_success']); endif; ?>

        <?php if(isset($_SESSION['upadate_success'])): ?>
          <div class="alert alert-success text-center"><?= $_SESSION['upadate_success']; ?></div>
          <?php unset($_SESSION['upadate_success']); endif; ?>

        <!-- Task Table -->
        <div class="table-responsive mt-4">
          <table class="table table-hover text-center">
            <thead class="thead-dark">
              <tr>
                <th>#</th>
                <th>Task</th>
                <th>Date</th>
                <th>Time</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              require_once "db.php";
              $task_show_query = "SELECT * FROM task_table ORDER BY id DESC";
              $result = $dbcon->query($task_show_query);
              if($result->num_rows != 0):
                $serial = 1;
                foreach ($result as $row):
                  $temp_date_time = explode(' ', $row['added_tiime']);
                  $date = $temp_date_time[0];
                  $time = $temp_date_time[1];
              ?>
              <tr>
                <td><?= $serial++ ?></td>
                <td class="text-left"><?= htmlspecialchars($row['task_name']) ?></td>
                <td><?= $date ?></td>
                <td><?= $time ?></td>
                <td>
                  <div class="btn-group">
                    <a href="update.php?id=<?= base64_encode($row['id']); ?>" class="btn btn-sm btn-warning">✏️</a>
                    <a href="delete.php?id=<?= base64_encode($row['id']); ?>" class="btn btn-sm btn-danger">🗑️</a>
                  </div>
                </td>
              </tr>
              <?php endforeach; else: ?>
              <tr>
                <td colspan="5" class="text-center text-muted">✨ No tasks yet! Add one above.</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
      <!-- End Card -->

    </div>
  </div>
</div>


  </body>
</html>
