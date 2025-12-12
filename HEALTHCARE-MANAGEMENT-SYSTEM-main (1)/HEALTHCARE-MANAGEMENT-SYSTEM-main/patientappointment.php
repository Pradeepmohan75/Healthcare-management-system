<?php
include("adheader.php");
include("dbconnection.php");
?>
<style>
.appointment-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    margin-bottom: 40px;
    overflow: hidden;
}

.appointment-card .header {
    background: linear-gradient(60deg, #2196F3, #42A5F5);
    padding: 25px 30px;
    position: relative;
}

.appointment-card .header h2 {
    color: #fff;
    font-size: 24px;
    font-weight: 500;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.appointment-card .header small {
    color: rgba(255,255,255,0.9);
    font-size: 14px;
    display: block;
    margin-top: 5px;
}

.form-section {
    padding: 35px;
}

.section-title {
    font-size: 18px;
    font-weight: 500;
    color: #333;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #eee;
    margin-top: 40px;
}

.mt-4 {
    margin-top: 2rem;
}

.form-group {
    margin-bottom: 30px;
    position: relative;
}

.form-line {
    position: relative;
    margin-bottom: 15px;
}

.form-control {
    height: 42px;
    width: 100%;
    border: none;
    border-bottom: 2px solid #ddd;
    border-radius: 0;
    padding: 8px 10px;
    font-size: 15px;
    background: transparent;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #2196F3;
    box-shadow: 0 0 5px rgba(33, 150, 243, 0.2);
    outline: none;
}

textarea.form-control {
    min-height: 80px;
    padding: 10px;
    margin-top: 20px;
    resize: vertical;
    border: 1px solid #ddd;
    border-radius: 4px;
    background: #fff;
    transition: all 0.3s ease;
}

textarea.form-control:focus {
    border-color: #2196F3;
    border-width: 2px;
    box-shadow: 0 0 5px rgba(33, 150, 243, 0.2);
}

textarea.form-control + .form-label {
    background: #fff;
    padding: 0 5px;
    top: -10px;
    left: 10px;
    font-size: 13px;
}

.form-label {
    position: absolute;
    top: 12px;
    left: 10px;
    color: #757575;
    font-size: 15px;
    pointer-events: none;
    transition: 0.2s ease all;
}

.form-control:focus ~ .form-label,
.form-control:valid ~ .form-label,
.form-control.filled ~ .form-label {
    top: -20px;
    font-size: 13px;
    color: #2196F3;
}

select.form-control {
    cursor: pointer;
    height: 42px;
    padding: 8px 10px;
    border: none;
    border-bottom: 2px solid #ddd;
    border-radius: 0;
    background-color: transparent;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-image: url("data:image/svg+xml;utf8,<svg fill='%23757575' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>");
    background-repeat: no-repeat;
    background-position: right 5px center;
    padding-right: 30px;
    color: #757575;
}

select.form-control:not([value=""]) {
    color: #333;
}

select.form-control option {
    color: #333;
    background: #fff;
}

select.form-control:focus {
    color: #333;
}

/* Hide placeholder text when value is selected */
select.form-control option[value=""][disabled] {
    display: none;
}

/* Label positioning for select, date and time inputs */
.form-line select.form-control + .form-label,
.form-line input[type="date"].form-control + .form-label,
.form-line input[type="time"].form-control + .form-label {
    position: absolute;
    top: -20px;
    left: 0;
    font-size: 13px;
    color: #757575;
    transition: 0.2s ease all;
}

.form-line select.form-control:focus + .form-label,
.form-line input[type="date"].form-control:focus + .form-label,
.form-line input[type="time"].form-control:focus + .form-label {
    color: #2196F3;
    font-weight: 500;
}

input[type="date"].form-control,
input[type="time"].form-control {
    padding: 8px 10px;
    border: none;
    border-bottom: 2px solid #ddd;
    border-radius: 0;
    background-color: transparent;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
}

/* Hide default placeholder for date/time inputs */
input[type="date"].form-control::-webkit-datetime-edit-fields-wrapper,
input[type="time"].form-control::-webkit-datetime-edit-fields-wrapper {
    color: transparent;
}

input[type="date"].form-control:focus::-webkit-datetime-edit-fields-wrapper,
input[type="time"].form-control:focus::-webkit-datetime-edit-fields-wrapper,
input[type="date"].form-control:valid::-webkit-datetime-edit-fields-wrapper,
input[type="time"].form-control:valid::-webkit-datetime-edit-fields-wrapper {
    color: inherit;
}

input[type="date"].form-control::-webkit-calendar-picker-indicator,
input[type="time"].form-control::-webkit-calendar-picker-indicator {
    opacity: 0.5;
}

input[type="date"].form-control::placeholder,
input[type="time"].form-control::placeholder {
    color: #757575;
}

.required-field:after {
    content: "*";
    color: #f44336;
    margin-left: 4px;
    font-size: 14px;
}

.form-actions {
    margin-top: 40px;
    text-align: center;
}

.btn-appointment {
    display: inline-flex;
    align-items: center;
    padding: 12px 30px;
    font-size: 15px;
    font-weight: 500;
    border-radius: 50px;
    text-transform: uppercase;
    margin: 0 10px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-appointment:not(.btn-outline) {
    background: linear-gradient(60deg, #2196F3, #42A5F5);
    color: white;
    box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
}

.btn-appointment.btn-outline {
    background: transparent;
    color: #2196F3;
    border: 2px solid #2196F3;
    transition: all 0.3s ease;
}

.btn-appointment i {
    margin-right: 8px;
    font-size: 18px;
}

.btn-appointment:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(33, 150, 243, 0.4);
}

.btn-appointment.btn-outline:hover {
    background: #2196F3;
    color: white;
}

.appointment-heading {
    text-align: center;
    margin-bottom: 35px;
    color: #333;
    font-weight: 300;
    font-size: 32px;
}

/* Error States */
.form-control.is-invalid {
    border-color: #f44336;
}

.form-control.is-invalid ~ .form-label {
    color: #f44336;
}

.invalid-feedback {
    display: none;
    margin-top: 5px;
    font-size: 12px;
    color: #f44336;
}

.form-control.is-invalid ~ .invalid-feedback {
    display: block;
}
</style>
<style>
.card {
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    margin-bottom: 30px;
    transition: 0.3s;
}
.card:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}
.card .header {
    padding: 20px;
    border-bottom: 1px solid rgba(204, 204, 204, 0.35);
}
.card .header h2 {
    margin: 0;
    font-size: 24px;
    color: #fff;
    text-transform: uppercase;
}
.card .header small {
    display: block;
    margin-top: 5px;
    color: rgba(255,255,255,0.8);
}
.form-group.form-float .form-line {
    position: relative;
    padding-bottom: 25px;
}
.form-group.form-float .form-line.focused:after {
    transform: scaleX(1);
}
.form-group.form-float .form-line:after {
    content: '';
    position: absolute;
    left: 0;
    width: 100%;
    height: 2px;
    background: #00BCD4;
    transform: scaleX(0);
    transition: 0.3s;
}
.form-group.form-float .form-control {
    border: none;
    border-bottom: 1px solid #ddd;
    border-radius: 0;
    box-shadow: none;
    padding-left: 0;
}
.form-control:focus {
    border-color: #00BCD4;
}
.btn.waves-effect {
    position: relative;
    overflow: hidden;
    transform: translate3d(0,0,0);
}
.form-group.form-float .form-line.focused .form-label {
    top: -15px;
    left: 0;
    font-size: 12px;
    color: #00BCD4;
}
</style>
<?php

if(!isset($_SESSION['patientid'])) {
    echo "<script>alert('Please login first to book an appointment.');</script>";
    echo "<script>window.location='patientlogin.php';</script>";
    exit();
}

if(isset($_POST['submit']))
{  
	if(isset($_SESSION['patientid']))
	{
		$lastinsid =$_SESSION['patientid'];
	}
	else
	{
		$dt = date("Y-m-d");
		$tim = date("h:i:s A");
		$sql ="INSERT INTO patient(patientname,admissiondate,admissiontime,address,city,mobileno,loginid,password,gender,dob,status) values('$_POST[patiente]','$dt','$tim','$_POST[textarea]','$_POST[city]','$_POST[mobileno]','$_POST[loginid]','$_POST[password]','$_POST[select6]','$_POST[dob]','Active')";
		if($qsql = mysqli_query($con,$sql))
		{
			 echo "<script>alert('patient record inserted successfully...');</script>"; 
		}
		else
		{
			echo mysqli_error($con);
		}
		$lastinsid = mysqli_insert_id($con);
	}
	
	$sqlappointment="SELECT * FROM appointment WHERE appointmentdate='$_POST[appointmentdate]' AND appointmenttime='$_POST[appointmenttime]' AND doctorid='$_POST[doct]' AND status='Approved'";
	$qsqlappointment = mysqli_query($con,$sqlappointment);
	if(mysqli_num_rows($qsqlappointment) >= 1)
	{
		echo "<script>alert('Appointment already scheduled for this time..');</script>";
	}
	else
	{
		$sql ="INSERT INTO appointment(appointmenttype,patientid,appointmentdate,appointmenttime,app_reason,status,departmentid,doctorid) values('ONLINE','$lastinsid','$_POST[appointmentdate]','$_POST[appointmenttime]','$_POST[app_reason]','Pending','$_POST[department]','$_POST[doct]')";
		if($qsql = mysqli_query($con,$sql))
		{
			echo "<script>alert('Appointment record inserted successfully...');</script>";
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
if(isset($_GET['editid']))
{
	$sql="SELECT * FROM appointment WHERE appointmentid='$_GET[editid]' ";
	$qsql = mysqli_query($con,$sql);
	$rsedit = mysqli_fetch_array($qsql);
	
}
if(isset($_SESSION['patientid']))
{
    $sqlpatient = "SELECT * FROM patient WHERE patientid='$_SESSION[patientid]'";
    $qsqlpatient = mysqli_query($con,$sqlpatient);
    $rspatient = mysqli_fetch_array($qsqlpatient);
    $readonly = " readonly";
}
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

<div class="wrapper col4">
    <div id="container">

        <?php
        if(isset($_POST['submit']))
        {
           if(mysqli_num_rows($qsqlappointment) >= 1)
           {		
             echo "<h2>Appointment already scheduled for ". date("d-M-Y", strtotime($_POST['appointmentdate'])) . " " . date("h:i A", strtotime($_POST['appointmenttime'])) . " .. </h2>";
         }
         else
         {
          if(isset($_SESSION['patientid']))
          {
             echo "<h2 class='text-center'>Appointment taken successfully.. </h2>";
             echo "<p class='text-center'>Appointment record is in pending process. Kindly check the appointment status. </p>";
             echo "<p class='text-center'> <a href='viewappointment.php'>View Appointment record</a> | <a href='patientaccount.php'>Back to Dashboard</a></p>";			
         }
         else
         {
             echo "<h2 class='text-center'>Appointment taken successfully.. </h2>";
             echo "<p class='text-center'>Appointment record is in pending process. Please wait for confirmation message.. </p>";
             echo "<p class='text-center'> <a href='patientlogin.php'>Click here to Login</a>. </p>";	
         }
     }
 }
 else
 {
   ?>
        <!-- Content -->
<div class="container-fluid">
    <h1 class="appointment-heading">Book Appointment</h1>
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="appointment-card">
                <div class="header">
                    <h2><i class="zmdi zmdi-calendar-check"></i> Book New Appointment</h2>
                    <small>Fill in the form below to schedule your appointment</small>
                </div>
                <div class="form-section">
                    <form method="post" action="" name="frmpatapp" onSubmit="return validateform()" class="appointment-form">
                        <!-- Personal Information Section -->
                        <div class="section-title">Personal Information</div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" required name="patiente" id="patiente"
                                            value="<?php echo $rspatient['patientname']; ?>" <?php echo $readonly; ?>>
                                        <label class="form-label required-field">Full Name</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="tel" class="form-control" required name="mobileno" id="mobileno"
                                            value="<?php echo $rspatient['mobileno']; ?>" <?php echo $readonly; ?>>
                                        <label class="form-label required-field">Contact Number</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="textarea" id="textarea"
                                            value="<?php echo $rspatient['address']; ?>" <?php if(isset($_SESSION['patientid']) && $rspatient['address'] != "") { echo $readonly; } ?>>
                                        <label class="form-label">Address</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="city" id="city"
                                            value="<?php echo $rspatient['city']; ?>" <?php echo $readonly; ?>>
                                        <label class="form-label">City</label>
                                    </div>
                                </div>
                            </div>
                            <?php if(!isset($_SESSION['patientid'])) { ?>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="email" class="form-control" required name="loginid" id="loginid"
                                            value="<?php echo $rspatient['loginid']; ?>">
                                        <label class="form-label required-field">Login ID (Email)</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="password" class="form-control" required name="password" id="password"
                                            value="<?php echo $rspatient['password']; ?>">
                                        <label class="form-label required-field">Password</label>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                            <div class="col-sm-6">
                                <?php if(isset($_SESSION['patientid'])) { ?>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" readonly
                                                value="<?php echo $rspatient['gender']; ?>">
                                            <label class="form-label">Gender</label>
                                        </div>
                                    </div>
                                <?php } else { ?>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <select name="select6" id="select6" class="form-control" required>
                                                <option value="" selected disabled>Select Gender</option>
                                                <?php
                                                $arr = array("Male","Female");
                                                foreach($arr as $val) {
                                                    echo "<option value='$val'>$val</option>";
                                                }
                                                ?>
                                            </select>
                                            <label class="form-label required-field">Gender</label>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="date" class="form-control" required name="dob" id="dob"
                                            value="<?php echo $rspatient['dob']; ?>" <?php echo $readonly; ?>
                                            max="<?php echo date("Y-m-d"); ?>">
                                        <label class="form-label required-field">Date of Birth</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Appointment Details Section -->
                        <div class="section-title mt-4">Appointment Details</div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="department" id="department" class="form-control" required
                                            onChange="getDoctors(this.value)">
                                            <option value="" selected disabled></option>
                                            <?php
                                            $sqldept = "SELECT * FROM department WHERE status='Active'";
                                            $qsqldept = mysqli_query($con,$sqldept);
                                            while($rsdept = mysqli_fetch_array($qsqldept))
                                            {
                                                echo "<option value='$rsdept[departmentid]'>$rsdept[departmentname]</option>";
                                            }
                                            ?>
                                        </select>
                                        <label class="form-label required-field">Department</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="doct" id="doct" class="form-control" required>
                                            <option value="" selected disabled></option>
                                        </select>
                                        <label class="form-label required-field">Doctor</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="date" class="form-control" required name="appointmentdate"
                                            id="appointmentdate" min="<?php echo date("Y-m-d"); ?>"
                                            placeholder="dd-mm-yyyy">
                                        <label class="form-label required-field">Appointment Date</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="time" class="form-control" required name="appointmenttime"
                                            id="appointmenttime" placeholder="--:--">
                                        <label class="form-label required-field">Appointment Time</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <div class="form-line">
                                        <textarea class="form-control" name="app_reason" id="app_reason" rows="3"
                                            required></textarea>
                                        <label class="form-label required-field">Reason for Appointment</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="submit" id="submit" class="btn btn-appointment waves-effect">
                                <i class="zmdi zmdi-calendar-check"></i> Book Appointment
                            </button>
                            <button type="reset" class="btn btn-appointment btn-outline waves-effect">
                                <i class="zmdi zmdi-close"></i> Clear
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
}
?>

<script>
function validateform() {
    let isValid = true;
    const requiredFields = document.querySelectorAll('[required]');
    
    // Reset previous validation states
    document.querySelectorAll('.form-control').forEach(field => {
        field.classList.remove('is-invalid');
        const feedback = field.parentElement.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.remove();
        }
    });

    // Validate each required field
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            const feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            feedback.textContent = 'This field is required';
            field.parentElement.appendChild(feedback);
            isValid = false;
        }
    });

    // Validate email format
    const emailField = document.getElementById('loginid');
    if (emailField && emailField.value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(emailField.value)) {
            emailField.classList.add('is-invalid');
            const feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            feedback.textContent = 'Please enter a valid email address';
            emailField.parentElement.appendChild(feedback);
            isValid = false;
        }
    }

    // Validate phone number
    const phoneField = document.getElementById('mobileno');
    if (phoneField && phoneField.value) {
        const phoneRegex = /^\d{10}$/;
        if (!phoneRegex.test(phoneField.value.replace(/[^0-9]/g, ''))) {
            phoneField.classList.add('is-invalid');
            const feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            feedback.textContent = 'Please enter a valid 10-digit phone number';
            phoneField.parentElement.appendChild(feedback);
            isValid = false;
        }
    }

    // Validate appointment date
    const dateField = document.getElementById('appointmentdate');
    if (dateField && dateField.value) {
        const selectedDate = new Date(dateField.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            dateField.classList.add('is-invalid');
            const feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            feedback.textContent = 'Appointment date cannot be in the past';
            dateField.parentElement.appendChild(feedback);
            isValid = false;
        }
    }

    // Validate appointment time
    const timeField = document.getElementById('appointmenttime');
    if (timeField && timeField.value) {
        const [hours, minutes] = timeField.value.split(':');
        const selectedTime = new Date();
        selectedTime.setHours(hours, minutes, 0);

        // Validate business hours (8 AM to 6 PM)
        if (hours < 8 || hours >= 18) {
            timeField.classList.add('is-invalid');
            const feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            feedback.textContent = 'Please select a time between 8:00 AM and 6:00 PM';
            timeField.parentElement.appendChild(feedback);
            isValid = false;
        }
    }

    return isValid;
}

// Handle floating labels
document.addEventListener('DOMContentLoaded', function() {
    const formControls = document.querySelectorAll('.form-control');
    
    formControls.forEach(control => {
        // Set initial state for pre-filled fields
        if (control.value) {
            control.classList.add('filled');
        }

        // Handle input events
        control.addEventListener('input', function() {
            if (this.value) {
                this.classList.add('filled');
            } else {
                this.classList.remove('filled');
            }
        });

        // Handle focus events
        control.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });

        control.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
            if (!this.value) {
                this.classList.remove('filled');
            }
        });
    });
});

// Dynamic doctor loading
function getDoctors(departmentId) {
    if (!departmentId) return;

    const doctorSelect = document.getElementById('doct');
    doctorSelect.innerHTML = '<option value="" selected disabled>Loading doctors...</option>';

    // AJAX call to get doctors
    fetch(`get_doctors.php?departmentid=${departmentId}`)
        .then(response => response.json())
        .then(doctors => {
            doctorSelect.innerHTML = '<option value="" selected disabled>Select Doctor</option>';
            doctors.forEach(doctor => {
                const option = document.createElement('option');
                option.value = doctor.doctorid;
                option.textContent = doctor.doctorname;
                doctorSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error loading doctors:', error);
            doctorSelect.innerHTML = '<option value="" selected disabled>Error loading doctors</option>';
        });
}
</script>
<?php include("adfooter.php"); ?>
<script type="application/javascript">
var alphaExp = /^[a-zA-Z]+$/; //Variable to validate only alphabets
var alphaspaceExp = /^[a-zA-Z\s]+$/; //Variable to validate only alphabets and space
var numericExpression = /^[0-9]+$/; //Variable to validate only numbers
var alphanumericExp = /^[0-9a-zA-Z]+$/; //Variable to validate numbers and alphabets
var emailExp = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/; //Variable to validate Email ID 

function validateform() {
    if (document.frmpatapp.patiente.value == "") {
        alert("Patient name should not be empty..");
        document.frmpatapp.patiente.focus();
        return false;
    } else if (!document.frmpatapp.patiente.value.match(alphaspaceExp)) {
        alert("Patient name not valid..");
        document.frmpatapp.patiente.focus();
        return false;
    } else if (document.frmpatapp.textarea.value == "") {
        alert("Address should not be empty..");
        document.frmpatapp.textarea.focus();
        return false;
    } else if (document.frmpatapp.city.value == "") {
        alert("City should not be empty..");
        document.frmpatapp.city.focus();
        return false;
    } else if (!document.frmpatapp.city.value.match(alphaspaceExp)) {
        alert("City name not valid..");
        document.frmpatapp.city.focus();
        return false;
    } else if (document.frmpatapp.mobileno.value == "") {
        alert("Mobile number should not be empty..");
        document.frmpatapp.mobileno.focus();
        return false;
    } else if (!document.frmpatapp.mobileno.value.match(numericExpression)) {
        alert("Mobile number not valid..");
        document.frmpatapp.mobileno.focus();
        return false;
    } else if (document.getElementById('loginid') && document.frmpatapp.loginid.value == "") {
        alert("login ID should not be empty..");
        document.frmpatapp.loginid.focus();
        return false;
    } else if (document.getElementById('loginid') && !document.frmpatapp.loginid.value.match(emailExp)) {
        alert("login ID not valid..");
        document.frmpatapp.loginid.focus();
        return false;
    } else if (document.getElementById('password') && document.frmpatapp.password.value == "") {
        alert("Password should not be empty..");
        document.frmpatapp.password.focus();
        return false;
    } else if (document.getElementById('password') && document.frmpatapp.password.value.length < 8) {
        alert("Password length should be more than 8 characters...");
        document.frmpatapp.password.focus();
        return false;
    } else if (document.getElementById('select6') && document.frmpatapp.select6.value == "") {
        alert("Gender should not be empty..");
        document.frmpatapp.select6.focus();
        return false;
    } else if (document.frmpatapp.dob.value == "") {
        alert("Date Of Birth should not be empty..");
        document.frmpatapp.dob.focus();
        return false;
    } else if (document.frmpatapp.appointmentdate.value == "") {
        alert("Appointment date should not be empty..");
        document.frmpatapp.appointmentdate.focus();
        return false;
    } else if (document.frmpatapp.appointmenttime.value == "") {
        alert("Appointment time should not be empty..");
        document.frmpatapp.appointmenttime.focus();
        return false;
    } else {
        return true;
    }
}

function loaddoctor(deptid) {
    if (window.XMLHttpRequest) {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("divdoc").innerHTML = this.responseText;
        }
    };
    xmlhttp.open("GET", "departmentDoctor.php?deptid=" + deptid, true);
    xmlhttp.send();
}
</script>