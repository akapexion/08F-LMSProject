<?php
session_start();
include("base/header.php");

 if(!isset($_SESSION['email'])){
     echo "<script>
        location.assign('login.php'); 
    </script>";
  }

if (isset($_POST['update_user'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $gender = $_POST['gender'];

    $update_query = "UPDATE users SET user_fullname = '$fullname', user_email = '$email', user_role = '$role', user_gender = '$gender' WHERE user_id = $_GET[id]";
    $execute = mysqli_query($connection_ref, $update_query);

    echo "<script>
        location.assign('all_users.php');
    </script>";
}


?>


<main class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        <div class="d-flex justify-content-between mb-5">
            <h3>Update User</h3>

            <a href="all_users.php" class="btn btn-primary btn-sm" type="button"><i class="bi bi-file-earmark-plus" aria-hidden="true"></i> All Users</a>
        </div>

        <div class="col-12 col-xl-7">
            <?php
            $select_query = "SELECT * FROM users WHERE user_id = $_GET[id]";
            $execute = mysqli_query($connection_ref, $select_query);

            $display = mysqli_fetch_array($execute);
            ?>
            <form class="panel needs-validation" novalidate method="POST">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label" for="formName">Full name</label>

                        <input class="form-control" required name="fullname" value="<?php echo $display['user_fullname'] ?>">

                        <div class="invalid-feedback">Full name is required.</div>
                    </div>
                    <div class="col-md-6"><label class="form-label" for="formEmail">Email</label>

                        <input class="form-control" name="email" type="email" required value="<?php echo $display['user_email'] ?>">

                        <div class="invalid-feedback">Valid email is required.</div>
                    </div>
                    <div class="col-md-6"><label class="form-label" for="formPlan">Role</label>

                        <select class="form-select" name="role" required>

                            <?php
                            if (isset($execute)) {
                            ?>
                                <option value="<?php echo $display['user_role']?>"><?php echo $display['user_role']?></option>
                            <?php
                            } else {
                            ?>
                                <option value="">Choose role</option>
                                <option>Student</option>
                                <option>Instructor</option>
                                <option>Admin</option>
                            <?php
                            }

                            ?>
                        </select>
                        <div class="invalid-feedback">Choose a role.</div>
                    </div>
                    <div class="col-md-6"><label class="form-label" for="formBudget">Gender</label>

                        <input class="form-control" name="gender" type="text" min="1" required value="<?php echo $display['user_gender']?>">
                        <div class="invalid-feedback">Enter a valid Gender.</div>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">

                    <button class="btn btn-primary" type="submit" name="update_user"><i class="bi bi-send" aria-hidden="true"></i> ADD</button>

                </div>
            </form>
        </div>
    </div>
</main>






<?php
include("base/footer.php");
?>