<?php include 'header.php';?>
  <!-- Hero Section with Blue Design -->
  <section style="background-color: #007bff; padding: 80px 0; text-align: center;">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <h1 style="color: #ffffff; font-size: 48px; margin-bottom: 20px; font-weight: 700;">HEALTHCARE MANAGEMENT SYSTEM</h1>
          <h2 style="color: #ffffff; font-size: 32px; margin-bottom: 30px;">We care about your health</h2>
          <button type="button" class="btn btn-light btn-lg" data-toggle="modal" data-target="#patientRegistrationModal">
            Patient Registration
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- Patient Registration Modal -->
  <div class="modal fade" id="patientRegistrationModal" tabindex="-1" role="dialog" aria-labelledby="registrationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="registrationModalLabel">Patient Registration</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <?php
          if(isset($_POST['register']))
          {
              include("dbconnection.php");
              $dt = date("Y-m-d");
              $tim = date("h:i:s A");
              
              // Server-side validation for Login ID
              $loginid = $_POST['loginid'];
              if(!preg_match('/^[0-9a-zA-Z]+$/', $loginid)) {
                  echo "<div class='alert alert-danger'>
                          Login ID not valid. Only alphanumeric characters are allowed.
                      </div>";
              } else {
                  $sql ="INSERT INTO patient(patientname,admissiondate,admissiontime,address,mobileno,city,pincode,loginid,password,bloodgroup,gender,dob,status) values
                  ('$_POST[patientname]','$dt','$tim','$_POST[address]','$_POST[mobilenumber]','$_POST[city]',
                  '$_POST[pincode]','$_POST[loginid]','$_POST[password]','$_POST[bloodgroup]','$_POST[gender]','$_POST[dob]','Active')";
                  if($qsql = mysqli_query($con,$sql))
                  {
                      echo "<div class='alert alert-success'>
                              Registration successful! You can now <a href='patientlogin.php'>login to your dashboard</a> to book appointments and access other services.
                          </div>";
                  }
                  else
                  {
                      echo "<div class='alert alert-danger'>
                              Registration failed! " . mysqli_error($con) . "
                          </div>";
                  }
              }
          }
          ?>
          <form method="post" action="" name="frmpatient" onSubmit="return validateform()" style="background: white; padding: 20px;">
              <div class="form-group">
                  <label>Patient Name</label>
                  <input class="form-control" type="text" name="patientname" id="patientname" />
              </div>

              <div class="form-group">
                  <label>Address</label>
                  <textarea class="form-control" name="address" id="address" rows="3"></textarea>
              </div>

              <div class="form-group">
                  <label>Mobile Number</label>
                  <input class="form-control" type="text" name="mobilenumber" id="mobilenumber" />
              </div>

              <div class="form-group">
                  <label>City</label>
                  <input class="form-control" type="text" name="city" id="city" />
              </div>

              <div class="form-group">
                  <label>PIN Code</label>
                  <input class="form-control" type="text" name="pincode" id="pincode" />
              </div>

              <div class="form-group">
                  <label>Login ID</label>
                  <input class="form-control" type="text" name="loginid" id="loginid" />
              </div>

              <div class="form-group">
                  <label>Password</label>
                  <input class="form-control" type="password" name="password" id="password" />
              </div>

              <div class="form-group">
                  <label>Blood Group</label>
                  <select class="form-control" name="bloodgroup" id="bloodgroup">
                      <option value="">Select</option>
                      <?php
                      $arr = array("A+","A-","B+","B-","O+","O-","AB+","AB-");
                      foreach($arr as $val)
                      {
                          echo "<option value='$val'>$val</option>";
                      }
                      ?>
                  </select>
              </div>

              <div class="form-group">
                  <label>Gender</label>
                  <select class="form-control" name="gender" id="gender">
                      <option value="">Select</option>
                      <option value="Male">Male</option>
                      <option value="Female">Female</option>
                  </select>
              </div>

              <div class="form-group">
                  <label>Date Of Birth</label>
                  <input class="form-control" type="date" name="dob" id="dob" max="<?php echo date("Y-m-d"); ?>" />
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" name="register" class="btn btn-primary">Register</button>
              </div>                    <p class="text-center">
                  Already have an account? <a href="patientlogin.php">Login to your patient dashboard</a>
              </p>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
  function validateform() {
      if (document.frmpatient.patientname.value == "") {
          alert("Patient name should not be empty..");
          document.frmpatient.patientname.focus();
          return false;
      } else if (!document.frmpatient.patientname.value.match(/^[a-zA-Z\s]+$/)) {
          alert("Patient name not valid..");
          document.frmpatient.patientname.focus();
          return false;
      } else if (document.frmpatient.address.value == "") {
          alert("Address should not be empty..");
          document.frmpatient.address.focus();
          return false;
      } else if (document.frmpatient.mobilenumber.value == "") {
          alert("Mobile number should not be empty..");
          document.frmpatient.mobilenumber.focus();
          return false;
      } else if (!document.frmpatient.mobilenumber.value.match(/^[0-9]{10}$/)) {
          alert("Mobile number must be exactly 10 digits..");
          document.frmpatient.mobilenumber.focus();
          return false;
      } else if (document.frmpatient.city.value == "") {
          alert("City should not be empty..");
          document.frmpatient.city.focus();
          return false;
      } else if (!document.frmpatient.city.value.match(/^[a-zA-Z\s]+$/)) {
          alert("City not valid..");
          document.frmpatient.city.focus();
          return false;
      } else if (document.frmpatient.pincode.value == "") {
          alert("Pincode should not be empty..");
          document.frmpatient.pincode.focus();
          return false;
      } else if (!document.frmpatient.pincode.value.match(/^[0-9]+$/)) {
          alert("Pincode not valid..");
          document.frmpatient.pincode.focus();
          return false;
      } else if (document.frmpatient.loginid.value == "") {
          alert("Login ID should not be empty..");
          document.frmpatient.loginid.focus();
          return false;
      } else if (!document.frmpatient.loginid.value.match(/^[0-9a-zA-Z]+$/)) {
          alert("Login ID not valid. Please use only letters and numbers without spaces or special characters.");
          document.frmpatient.loginid.focus();
          return false;
      } else if (document.frmpatient.password.value == "") {
          alert("Password should not be empty..");
          document.frmpatient.password.focus();
          return false;
      } else if (document.frmpatient.password.value.length < 8) {
          alert("Password length should be more than 8 characters...");
          document.frmpatient.password.focus();
          return false;
      } else if (document.frmpatient.bloodgroup.value == "") {
          alert("Blood Group should not be empty..");
          document.frmpatient.bloodgroup.focus();
          return false;
      } else if (document.frmpatient.gender.value == "") {
          alert("Gender should not be empty..");
          document.frmpatient.gender.focus();
          return false;
      } else if (document.frmpatient.dob.value == "") {
          alert("Date Of Birth should not be empty..");
          document.frmpatient.dob.focus();
          return false;
      } else {
          return true;
      }
  }
  </script>

  <!-- Content --> 
  <div id="content">
  </div>
  
  <!-- Footer -->
<?php include 'footer.php';?>