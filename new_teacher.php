<?php
include 'db_connect.php';

$teacher_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$teacher = null;
$subjects_ids = [];
$classes_ids = [];

if($teacher_id > 0){
    $tqry = $conn->query("SELECT * FROM teachers WHERE id='$teacher_id'");
    $teacher = $tqry->fetch_assoc();

    // Get subjects
    $sub = $conn->query("SELECT subject_id FROM teacher_subject WHERE teacher_id='$teacher_id'");
    while($r = $sub->fetch_assoc()) $subjects_ids[] = $r['subject_id'];

    // Get classes
    $cls = $conn->query("SELECT class_id FROM teacher_class WHERE teacher_id='$teacher_id'");
    while($r = $cls->fetch_assoc()) $classes_ids[] = $r['class_id'];
}
?>

<div class="col-lg-12">
  <div class="card card-outline card-primary">
    <div class="card-header">
      <h5 class="card-title"><?= $teacher_id ? 'Edit Teacher' : 'Add New Teacher' ?></h5>
    </div>
    <div class="card-body">
      <form id="manage-teacher">
        <input type="hidden" name="id" value="<?= $teacher_id ?>">

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>First Name</label>
              <input type="text" name="first_name" class="form-control" required value="<?= $teacher['first_name'] ?? '' ?>">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Last Name</label>
              <input type="text" name="last_name" class="form-control" required value="<?= $teacher['last_name'] ?? '' ?>">
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>Email</label>
              <input type="email" name="email" class="form-control" required value="<?= $teacher['email'] ?? '' ?>">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Phone Number</label>
              <input type="text" name="phone_number" class="form-control" value="<?= $teacher['phone_number'] ?? '' ?>">
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>Hire Date</label>
              <input type="date" name="hire_date" class="form-control" value="<?= $teacher['hire_date'] ?? '' ?>">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Qualification</label>
              <input type="text" name="qualification" class="form-control" value="<?= $teacher['qualification'] ?? '' ?>">
            </div>
          </div>
        </div>

        <div class="form-group">
          <label>Password <?= $teacher_id ? '(leave blank to keep current)' : '' ?></label>
          <input type="password" name="password" class="form-control" <?= $teacher_id ? '' : 'required' ?>>
        </div>

        <div class="form-group">
          <label>Subject Specialization</label>
          <select name="subject_id[]" class="form-control select2" multiple required>
            <?php
            $subs = $conn->query("SELECT * FROM subjects");
            while($r = $subs->fetch_assoc()):
            ?>
              <option value="<?= $r['id'] ?>" <?= in_array($r['id'], $subjects_ids) ? 'selected' : '' ?>><?= $r['subject'] ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Assign Classes</label>
          <select name="class_id[]" class="form-control select2" multiple required>
            <?php
            $cls = $conn->query("SELECT * FROM classes ORDER BY level, section");
            while($r = $cls->fetch_assoc()):
            ?>
              <option value="<?= $r['id'] ?>" <?= in_array($r['id'], $classes_ids) ? 'selected' : '' ?>><?= $r['level'].' - '.$r['section'] ?></option>
            <?php endwhile; ?>
          </select>
          <small class="text-muted">Hold CTRL to select multiple</small>
        </div>

        <div class="form-group text-center">
          <button class="btn btn-primary btn-flat"><?= $teacher_id ? 'Update' : 'Save' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$('#manage-teacher').submit(function(e){
    e.preventDefault();
    start_load();
    $.ajax({
        url:'teacher_action.php?action=<?= $teacher_id ? 'update_teacher' : 'save_teacher' ?>',
        data: new FormData($(this)[0]),
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        success:function(resp){
            end_load();
            if(resp == 1){
                alert_toast('Teacher successfully <?= $teacher_id ? 'updated' : 'added' ?>','success');
                setTimeout(function(){
                    location.href='index.php?page=teacher_list';
                },1500);
            } else {
                alert_toast(resp,'error');
            }
        },
        error: function(xhr,status,error){
            end_load();
            alert_toast(error,'error');
        }
    });
});
</script>
