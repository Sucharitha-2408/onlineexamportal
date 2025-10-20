<?php include('config.php'); ?>
<?php
if($_SERVER['REQUEST_METHOD']=="POST"){
  $u = $_POST['username'];
  $p = $_POST['password'];

  mysqli_query($conn, "INSERT INTO users(username,password,role) VALUES('$u','$p','student')");
  echo "<script>alert('Registered Successfully!');window.location='login.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Online Exam Portal</title>
<link rel="stylesheet" href="css/style.css">
<style>
/* ----------- Background ---------- */
body {
  margin: 0;
  font-family: "Poppins", sans-serif;
  background: url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1950&q=80') no-repeat center center/cover;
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
  background: linear-gradient(135deg, #11998e, #38ef7d);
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
  box-shadow: 0 5px 15px rgba(56, 239, 125, 0.4);
}

/* ----------- Link ---------- */
a {
  color: #fff;
  text-decoration: none;
  font-weight: 500;
  transition: color 0.3s;
}

a:hover {
  color: #38ef7d;
}

</style>
</head>
<body>
  <div class="container">
    <h2>Student Registration</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit" class="btn">Register</button>
    </form>
    <p><a href="login.php">Already have an account?</a></p>
  </div>
</body>
</html>

