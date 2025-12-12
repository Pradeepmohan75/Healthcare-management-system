<?php
include("adheader.php");
include("dbconnection.php");
if(!isset($_SESSION['patientid']))
{
	echo "<script>window.location='patientlogin.php';</script>";
}

$sqlpatient = "SELECT * FROM patient WHERE patientid='$_SESSION[patientid]' ";
$qsqlpatient = mysqli_query($con,$sqlpatient);
$rspatient = mysqli_fetch_array($qsqlpatient);

$sqlpatientappointment = "SELECT * FROM appointment WHERE patientid='$_SESSION[patientid]' order by appointmentid DESC limit 1";
$qsqlpatientappointment = mysqli_query($con,$sqlpatientappointment);
$rspatientappointment = mysqli_fetch_array($qsqlpatientappointment);
?>
<div class=" container-fluid">
    <div class="block-header">
        <h2>Dashboard</h2>
    </div>




    <div class="card">
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="card">
                    <div class="header">
                        <div class="alert bg-teal">
                            <h3>Welcome , <?php echo $rspatient['patientname']; ?>! </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row clearfix">
            <div class="col-sm-12 col-md-12 col-lg-12">
                <!-- Nav tabs -->
                <ul class="nav nav-tabs">
                    <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#home_animation_1"
                            aria-expanded="true">Registration History</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#profile_animation_1"
                            aria-expanded="false">Appointment</a></li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content" style="padding: 10px">
                    <div role="tabpanel" class="tab-pane animated flipInX active" id="home_animation_1"
                        aria-expanded="true"> <b>Registration History</b>
                        <h3>You are with us from <?php echo $rspatient['admissiondate']; ?>
                            <?php echo $rspatient['admissiontime']; ?></h3>
                    </div>
                    <div role="tabpanel" class="tab-pane animated flipInX" id="profile_animation_1"
                        aria-expanded="false">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="appointment-status">
                                    <h3><b>Appointment Status</b></h3>
                                    <?php
                                    if(mysqli_num_rows($qsqlpatientappointment) == 0)
                                    {
                                        ?>
                                    <p class="text-muted">No appointments found</p>
                                    <?php
                                    }
                                    else
                                    {
                                        ?>
                                    <p>Last appointment on: <strong><?php echo date("d-M-Y", strtotime($rspatientappointment['appointmentdate'])); ?>
                                        at <?php echo date("h:i A", strtotime($rspatientappointment['appointmenttime'])); ?></strong></p>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <div class="appointment-actions mt-4">
                                    <a href="patientappointment.php" class="btn btn-primary">Book New Appointment</a>
                                    <a href="viewappointment.php" class="btn btn-info">View All Appointments</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>


    </div>
</div>

<?php
include("adfooter.php");
?>