<?php include 'db_connect.php'; ?>
<div class="col-lg-12">
  <div class="card card-outline card-primary">
    <div class="card-header">
      <h5 class="card-title">Teacher List</h5>
      <div class="card-tools">
        <a href="index.php?page=new_teacher" class="btn btn-sm btn-primary">Add New Teacher</a>
      </div>
    </div>
    <div class="card-body">
      <table class="table table-hover table-bordered" id="teacher_list">
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Hire Date</th>
            <th>Qualification</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          $qry = $conn->query("SELECT * FROM teachers ORDER BY id ASC");
          while($row = $qry->fetch_assoc()):
          ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= ucwords($row['first_name'].' '.$row['last_name']) ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['phone_number'] ?></td>
            <td><?= $row['hire_date'] ?></td>
            <td><?= $row['qualification'] ?></td>
            <td>
              <a href="index.php?page=new_teacher&id=<?= $row['id'] ?>" class="btn btn-sm btn-info">Edit</a>
              <button class="btn btn-sm btn-danger delete_teacher" data-id="<?= $row['id'] ?>">Delete</button>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
$(document).ready(function(){
  $('#teacher_list').DataTable();

  $(document).on('click', '.delete_teacher', function(){
    if(confirm("Are you sure you want to delete this teacher?")){
      var id = $(this).data('id');
      $.ajax({
        url: 'teacher_action.php?action=delete_teacher',
        type: 'POST',
        data: {id: id},
        success: function(resp){
          if(resp == 1){
            alert('Teacher deleted successfully!');
            location.reload();
          } else {
            alert(resp);
          }
        }
      });
    }
  });
});
</script>
