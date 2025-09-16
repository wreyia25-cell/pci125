<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
include('./db_connect.php');
ob_start();
$system = $conn->query("SELECT * FROM system_settings")->fetch_array();
foreach($system as $k => $v){
  $_SESSION['system'][$k] = $v;
}
ob_end_flush();

if(isset($_SESSION['login_id']))
  header("location:index.php?page=home");
?>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | <?php echo $_SESSION['system']['name'] ?></title>
  <?php include('./header.php'); ?>
  <style>
    /* BODY & ANIMATED BACKGROUND */
    html, body {
      margin: 0;
      padding: 0;
      width: 100%;
      height: 100%;
      font-family: 'Segoe UI', sans-serif;
      overflow: hidden;
      background: #1f1f2e;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    /* Animated background */
    body::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle at 20% 20%, #00d8ff, transparent 25%),
                  radial-gradient(circle at 80% 80%, #0077ff, transparent 25%);
      background-size: cover;
      animation: moveBg 20s linear infinite;
      z-index: -1;
    }

    @keyframes moveBg {
      0% { transform: rotate(0deg) scale(1); }
      50% { transform: rotate(180deg) scale(1.2); }
      100% { transform: rotate(360deg) scale(1); }
    }

    /* LOGIN CARD */
    .login-card {
      position: relative;
      z-index: 10;
      background-color: rgba(30, 30, 50, 0.95);
      padding: 50px 35px;
      border-radius: 20px;
      width: 50%; /* نصف الشاشة */
      max-width: 500px;
      min-width: 320px;
      text-align: center;
      color: #fff;
      box-shadow: 0 20px 50px rgba(0,0,0,0.7);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .login-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 25px 60px rgba(0,0,0,0.8);
    }

    /* ICON */
    .login-card img.icon {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      margin-bottom: 25px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.6);
      transition: transform 0.4s ease;
    }
    .login-card img.icon:hover {
      transform: rotate(15deg);
    }

    /* TITLE */
    .login-card h4 {
      margin-bottom: 35px;
      font-weight: 700;
      font-size: 22px;
      color: #00d8ff;
      text-shadow: 0 0 8px rgba(0,216,255,0.6);
    }

    /* FORM CONTROLS */
    .login-card .form-control {
      width: 100%;
      border-radius: 15px;
      padding: 14px 16px;
      margin-bottom: 20px;
      background-color: #2e2e50;
      border: 1px solid #555;
      color: #fff;
      font-size: 15px;
      transition: all 0.3s ease;
    }
    .login-card .form-control:focus {
      border-color: #00d8ff;
      box-shadow: 0 0 12px rgba(0,216,255,0.7);
      outline: none;
      background-color: #2e2e50;
    }

    /* BUTTON */
    .login-card .btn {
      width: 100%;
      padding: 14px;
      border-radius: 15px;
      font-weight: bold;
      font-size: 16px;
      color: #fff;
      background: linear-gradient(45deg, #00d8ff, #0077ff);
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .login-card .btn:hover {
      background: linear-gradient(45deg, #0077ff, #00d8ff);
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(0,0,0,0.6);
    }

    /* ALERT */
    .login-card .alert {
      margin-bottom: 15px;
      border-radius: 12px;
      padding: 12px;
      font-size: 14px;
    }

    /* RESPONSIVE */
    @media(max-width: 768px){
      .login-card {
        width: 70%;
        padding: 40px 25px;
      }
      .login-card h4 {
        font-size: 20px;
      }
      .login-card img.icon {
        width: 80px;
        height: 80px;
      }
    }

    @media(max-width: 480px){
      .login-card {
        width: 90%;
        padding: 35px 20px;
      }
      .login-card h4 {
        font-size: 18px;
      }
      .login-card img.icon {
        width: 70px;
        height: 70px;
      }
    }
  </style>
</head>

<body>
  <div class="login-card">
    <img src="assets/brayan-icon.jpg" class="icon" alt="Logo">
    <h4><?php echo $_SESSION['system']['name'] ?> - Admin Login</h4>
    <form id="login-form">
      <input type="text" id="username" name="username" class="form-control" placeholder="Username" required>
      <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
      <button type="submit" class="btn btn-primary">Login</button>
    </form>
  </div>

<?php include 'footer.php' ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  // Admin login
  $('#login-form').submit(function(e){
      e.preventDefault();
      $('#login-form .alert').remove();
      $.ajax({
          url:'ajax.php?action=login',
          method:'POST',
          data:$(this).serialize(),
          success:function(resp){
              if(resp == 1){
                  location.href ='index.php?page=home';
              } else {
                  $('#login-form').prepend('<div class="alert alert-danger">Username or password is incorrect.</div>')
              }
          }
      });
  });
</script>
</body>
</html>
