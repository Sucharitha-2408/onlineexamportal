<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online Exam Portal</title>
<link rel="stylesheet" href="css/style.css">
<style>
/* ===== Global Style ===== */
body {
  margin: 0;
  font-family: "Poppins", sans-serif;
  background: linear-gradient(135deg, #74ABE2, #5563DE);
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #fff;
  overflow: hidden;
}

/* ===== Container ===== */
.container {
  text-align: center;
  padding: 50px;
  border-radius: 20px;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(15px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
  width: 450px;
  animation: fadeIn 1.2s ease-in-out;
}

/* ===== Header Text ===== */
h1 {
  font-size: 30px;
  margin-bottom: 30px;
  font-weight: 600;
  letter-spacing: 1px;
  text-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
}

/* ===== Buttons ===== */
.buttons {
  display: flex;
  flex-direction: column;
  gap: 20px;
  margin-top: 10px;
}

.btn {
  display: inline-block;
  background: linear-gradient(135deg, #00B4DB, #0083B0);
  color: white;
  text-decoration: none;
  padding: 14px 30px;
  border-radius: 10px;
  font-size: 16px;
  font-weight: 600;
  transition: all 0.3s ease;
}

.btn:hover {
  background: linear-gradient(135deg, #43C6AC, #191654);
  transform: translateY(-3px);
  box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
}

/* ===== Animation ===== */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}

/* ===== Floating Circles ===== */
.circle {
  position: absolute;
  border-radius: 50%;
  opacity: 0.25;
  animation: float 8s ease-in-out infinite;
}

.circle:nth-child(1) {
  width: 200px; height: 200px;
  background: #ffffff30;
  top: 10%; left: 5%;
  animation-delay: 0s;
}

.circle:nth-child(2) {
  width: 300px; height: 300px;
  background: #ffffff25;
  bottom: 10%; right: 5%;
  animation-delay: 2s;
}

@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-20px); }
}

/* ===== Responsive ===== */
@media (max-width: 500px) {
  .container {
    width: 90%;
    padding: 30px 20px;
  }
  h1 {
    font-size: 24px;
  }
}
</style>
</head>
<body>

<!-- Background Floating Circles -->
<div class="circle"></div>
<div class="circle"></div>

<div class="container center">
  <h1>Welcome to the <br> Online Exam Portal</h1>
  <div class="buttons">
    <a href="login.php" class="btn">🎓 Student Login</a>
    <a href="register.php" class="btn">📝 Register</a>
    <a href="admin_login.php" class="btn">⚙️ Admin Login</a>
  </div>
</div>

</body>
</html>

