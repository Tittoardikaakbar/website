  <?php include 'header.php'; ?>
  <div class="vh-100" style="background-image: url('bg.jpg');
    background-position: center center;
    background-attachment: fixed;
    background-repeat: no-repeat;
    background-size: cover;">
    <div class="authincation h-100">
      <div class="container-fluid h-100">
        <div class="row justify-content-center h-100 align-items-center">
          <div class="col-md-6">
            <div class="authincation-content">
              <div class="row no-gutters">
                <div class="col-xl-12">
                  <div class="auth-form">
          <div class="text-center pb-3"><img src="images/pertiwi.PNG" style="width: 150px; height: auto;"></div>
                    <form action="cek-login.php" method="POST">
                      <div class="form-group">
                        <label><strong>NISN</strong></label>
                        <input type="text" name="username" class="form-control">
                      </div>
                      <div class="form-group">
                        <label><strong>Password</strong></label>
                        <input type="password" name="password" class="form-control">
                      </div>
                      <div class="text-center">
                        <button type="submit" name="submit" class="btn btn-outline-warning btn-block">Login</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php include 'footer.php'; ?>
  <?php if ($_GET['pesan'] == "gagal") { ?>
    <script type="text/javascript">
      alert ("Username & Password salah");
      window.location.href="index.php";
    </script>
  <?php }elseif ($_GET['pesan'] == "belum") { ?>
    <script type="text/javascript">
      alert ("Silahkan login untuk mengakses halaman admin");
      window.location.href="index.php";
    </script>
    <?php } ?>