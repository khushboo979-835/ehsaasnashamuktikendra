<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'common/config.php'; // DB connection file

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        echo "<script>alert('Please fill all fields');</script>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format');</script>";
    } else {
        // Sabse pehle check karein ki email pehle se to nahi hai
        // Table name hum 'user' use kar rahe hain
        $check = $conn->prepare("SELECT id FROM user WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "<script>alert('Email already registered');</script>";
        } else {
            // Password ko hash karna zaroori hai login match karne ke liye
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO user (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);

            if ($stmt->execute()) {
                echo "<script>alert('Registration successful!'); window.location.href='login.php';</script>";
            } else {
                echo "<script>alert('Error: " . $stmt->error . "');</script>";
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide" dir="ltr" data-theme="theme-default">
<?php include 'common/head.php'; ?>
<body>
  <div class="container-xxl">
    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
      <div class="col-md-5">
        <div class="card">
          <div class="card-body">
            <h4 class="mb-2 text-center">Create Account 🚀</h4>
            <form id="formAuthentication" class="mb-3" method="POST">
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username" placeholder="Enter username" required autofocus />
              </div>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" placeholder="Enter email" required />
              </div>
              <div class="mb-3 form-password-toggle">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="············" required />
              </div>
              <button class="btn btn-primary d-grid w-100" type="submit" name="submit">Sign up</button>
            </form>
            <p class="text-center">Already have an account? <a href="login.php">Sign in instead</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php include 'common/footer.php'; ?>
</body>
</html>