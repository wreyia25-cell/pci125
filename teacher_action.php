<?php
if(!isset($conn)){ include 'db_connect.php'; }

if(isset($_GET['action'])){

    // 🔹 Insert teacher
    if($_GET['action'] == 'save_teacher'){
        $first_name = $conn->real_escape_string($_POST['first_name']);
        $last_name  = $conn->real_escape_string($_POST['last_name']);
        $email      = $conn->real_escape_string($_POST['email']);
        $phone      = $conn->real_escape_string($_POST['phone_number']);
        $hire_date  = !empty($_POST['hire_date']) ? $conn->real_escape_string($_POST['hire_date']) : NULL;
        $qualification = $conn->real_escape_string($_POST['qualification']);
        $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO teachers (first_name,last_name,email,password,phone_number,hire_date,qualification)
                VALUES ('$first_name','$last_name','$email','$password','$phone', ".($hire_date ? "'$hire_date'" : "NULL").", '$qualification')";
        if($conn->query($sql)){
            echo 1;
        } else {
            echo "Error: ".$conn->error;
        }
    }

    // 🔹 Update teacher
   if($_GET['action'] == 'update_teacher'){
    if(!isset($conn)) include 'db_connect.php';

    $teacher_id = intval($_POST['id']);
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name  = $conn->real_escape_string($_POST['last_name']);
    $email      = $conn->real_escape_string($_POST['email']);
    $phone      = $conn->real_escape_string($_POST['phone_number']);
    $hire_date  = !empty($_POST['hire_date']) ? $conn->real_escape_string($_POST['hire_date']) : NULL;
    $qualification = $conn->real_escape_string($_POST['qualification']);

    // Only update password if provided
    $password_sql = "";
    if(!empty($_POST['password'])){
        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $password_sql = ", password='$password_hash'";
    }

    $conn->begin_transaction();
    try {
        // 1. Update teacher
        $sql = "UPDATE teachers SET 
                    first_name='$first_name',
                    last_name='$last_name',
                    email='$email',
                    phone_number='$phone',
                    hire_date=".($hire_date ? "'$hire_date'" : "NULL").",
                    qualification='$qualification'
                    $password_sql
                WHERE id='$teacher_id'";
        if(!$conn->query($sql)) throw new Exception($conn->error);

        // 2. Update teacher_subject
        $conn->query("DELETE FROM teacher_subject WHERE teacher_id='$teacher_id'");
        if(isset($_POST['subject_id']) && is_array($_POST['subject_id'])){
            foreach($_POST['subject_id'] as $subject_id){
                $subject_id = $conn->real_escape_string($subject_id);
                if(!$conn->query("INSERT INTO teacher_subject (teacher_id, subject_id) VALUES ('$teacher_id','$subject_id')"))
                    throw new Exception($conn->error);
            }
        }

        // 3. Update teacher_class
        $conn->query("DELETE FROM teacher_class WHERE teacher_id='$teacher_id'");
        if(isset($_POST['class_id']) && is_array($_POST['class_id'])){
            foreach($_POST['class_id'] as $class_id){
                $class_id = $conn->real_escape_string($class_id);
                if(!$conn->query("INSERT INTO teacher_class (teacher_id, class_id) VALUES ('$teacher_id','$class_id')"))
                    throw new Exception($conn->error);
            }
        }

        $conn->commit();
        echo 1; // success
    } catch(Exception $e){
        $conn->rollback();
        echo "Error updating data: ".$e->getMessage();
    }
}


   // 🔹 Delete teacher
if($_GET['action'] == 'delete_teacher'){
    $id = intval($_POST['id']);
    $conn->begin_transaction();
    try{
        // 1. Delete teacher_subject entries
        $conn->query("DELETE FROM teacher_subject WHERE teacher_id=$id");
        // 2. Delete teacher_class entries
        $conn->query("DELETE FROM teacher_class WHERE teacher_id=$id");
        // 3. Delete teacher
        $conn->query("DELETE FROM teachers WHERE id=$id");

        $conn->commit();
        echo 1;
    } catch(Exception $e){
        $conn->rollback();
        echo "Error deleting teacher: ".$e->getMessage();
    }
}

}
?>
