<?php
include("adformheader.php");
include("dbconnection.php");
?>
<div class="container-fluid">
  <div class="block-header">
    <h2 class="text-center">Patient List</h2>
  </div>

  <div class="card">
    <section class="container">
      <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
        <thead>
          <tr>
            <th>Patient Name</th>
            <th>Gender</th>
            <th>Contact Number</th>
            <th>Blood Group</th>
            <th>Date of Birth</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT * FROM patient";
          $qsql = mysqli_query($con,$sql);
          while($rs = mysqli_fetch_array($qsql))
          {
            echo "<tr>
              <td>$rs[patientname]</td>
              <td>$rs[gender]</td>
              <td>$rs[mobileno]</td>
              <td>$rs[bloodgroup]</td>
              <td>" . date("d-M-Y", strtotime($rs['dob'])) . "</td>
              <td>$rs[status]</td>
              <td class='text-center'>
                <a href='patientreport.php?patientid=$rs[patientid]' class='btn btn-raised bg-cyan'>View Details</a>";
                if(isset($_SESSION['adminid'])) {
                  echo " <a href='patient.php?editid=$rs[patientid]' class='btn btn-raised bg-green'>Edit</a>";
                }
              echo "</td>
            </tr>";
          }
          ?>
        </tbody>
      </table>
    </section>
  </div>
</div>

<?php
include("adformfooter.php");
?>
