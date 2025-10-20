<?php
include('config.php');
session_start();

if($_SERVER["REQUEST_METHOD"]=="POST"){
  $u = $_POST['username']; 
  $p = $_POST['password'];

  $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");
  
  if(mysqli_num_rows($res) > 0){
    $row = mysqli_fetch_assoc($res);
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['role'] = $row['role'];
    
    if($row['role'] == 'admin') 
        header("Location: admin_dashboard.php");
    else 
        header("Location: exam_list.php");
    exit();
  } else {
    $err = "Invalid username or password!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Online Exam Portal</title>
<link rel="stylesheet" href="css/style.css">
<style>
/* ----------- Background ---------- */
body {
  margin: 0;
  font-family: "Poppins", sans-serif;
  background: url('https://images.unsplash.com/photo-1557683316-973673baf926?auto=format&fit=crop&w=1950&q=80') no-repeat center center/cover;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

/* ----------- Glass Card ---------- */
.container {
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(15px);
  -webkit-backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 20px;
  padding: 40px 35px;
  text-align: center;
  color: #fff;
  width: 350px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

/* ----------- Heading ---------- */
h2 {
  margin-bottom: 25px;
  font-size: 24px;
  font-weight: 600;
  letter-spacing: 1px;
}

/* ----------- Inputs ---------- */
input[type="text"], input[type="password"] {
  width: 90%;
  padding: 12px;
  margin: 10px 0;
  border-radius: 8px;
  border: none;
  outline: none;
  background: rgba(255,255,255,0.2);
  color: #fff;
  font-size: 15px;
}

input::placeholder {
  color: #eee;
}

/* ----------- Button ---------- */
.btn {
  background: #00b4db;
  background: linear-gradient(135deg, #00b4db 0%, #0083b0 100%);
  border: none;
  color: white;
  padding: 12px 30px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 15px;
  margin-top: 10px;
  transition: 0.3s ease;
}

.btn:hover {
  transform: scale(1.05);
  box-shadow: 0 5px 15px rgba(0, 180, 219, 0.4);
}

/* ----------- Error Message ---------- */
.error {
  color: #ffb3b3;
  font-weight: 500;
}

/* ----------- Link ---------- */
a {
  color: #fff;
  text-decoration: none;
  font-weight: 500;
  transition: color 0.3s;
}

a:hover {
  color: #00b4db;
}

</style>
</head>
<body>
  <div class="container">
    <h2>Login to Continue</h2>
    <?php if(isset($err)) echo "<p class='error'>$err</p>"; ?>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit" class="btn">Login</button>
    </form>
    <p>New here? <a href="register.php">Register Now</a></p>
  </div>
</body>
</html>

