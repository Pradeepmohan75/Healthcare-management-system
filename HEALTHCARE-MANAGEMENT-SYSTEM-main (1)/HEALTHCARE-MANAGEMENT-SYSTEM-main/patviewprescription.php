<?php include("adheader.php");


include("dbconnection.php");
if(isset($_GET['delid']))
{
	$sql ="DELETE FROM prescription WHERE prescriptionid='$_GET[delid]'";
	$qsql=mysqli_query($con,$sql);
	if(mysqli_affected_rows($con) == 1)
	{
		echo "<script>alert('prescription deleted successfully..');</script>";
	}
}
?>

<div class="container-fluid">
  <div class="block-header">
    <h2 class="text-center">View Prescription Record</h2>

  </div>


    <?php
          $sql ="SELECT * FROM prescription where patientid='$_SESSION[patientid]'";
          $qsql = mysqli_query($con,$sql);
          while($rs = mysqli_fetch_array($qsql))
          {
            $sqlpatient = "SELECT * FROM patient WHERE patientid='$rs[patientid]'";
            $qsqlpatient = mysqli_query($con,$sqlpatient);
            $rspatient = mysqli_fetch_array($qsqlpatient);

            $sqldoctor = "SELECT * FROM doctor WHERE doctorid='$rs[doctorid]'";
            $qsqldoctor = mysqli_query($con,$sqldoctor);
            $rsdoctor = mysqli_fetch_array($qsqldoctor);
            ?>
    <div class="card" style="padding: 10px">

  <section class="container">
    <table class="table table-bordered table-striped table-hover js-basic-example dataTable ">

        <thead>
           <tr>
              <td width="71"	scope="col"><strong>Doctor</strong></td>
              <td width="71"	scope="col"><strong>Patient</strong></td>
              <td width="71"	scope="col"><strong>Prescription Date</strong></td>
              <td width="71"	scope="col"><strong>Status</strong></td>
            </tr>
        </thead>
        <tbody>
          

            <?php
            echo "<tr>
            <td>&nbsp;$rsdoctor[doctorname]</td>
            <td>&nbsp;$rspatient[patientname]</td>
            <td>&nbsp;$rs[prescriptiondate]</td>
            <td>&nbsp;$rs[status]</td>
            
            </tr>";

            ?>
          </tbody>
        </table>
        <br>
        <br>
        <br>
        
        <table class="table table-bordered table-striped table-hover js-basic-example dataTable ">
          <thead>
             <tr>
              <td>Medicine</td>
              <td>Cost</td>
              <td>Unit</td>
              <td>Dosage</td>
            </tr>
          </thead>
          <tbody>
           
            <?php
            $sqlprescription_records ="SELECT * FROM prescription_records LEFT JOIN medicine ON prescription_records.medicine_name=medicine.medicineid WHERE prescription_records.prescription_id='$rs[0]'";
            $qsqlprescription_records = mysqli_query($con,$sqlprescription_records);
            while($rsprescription_records = mysqli_fetch_array($qsqlprescription_records))
            {
              echo "<tr>
              <td>&nbsp;$rsprescription_records[medicinename]</td>
              <td>&nbsp;₹$rsprescription_records[cost]</td>
              <td>&nbsp;$rsprescription_records[unit]</td>
              <td>&nbsp;$rsprescription_records[dosage]</td>

              </tr>";
            }
            ?>
            
          </tbody>
        </table>
        <input type="submit" class="btn btn-lg" name="print" id="print" value="Print" onclick="printPrescription('<?php echo $rs[0]; ?>', '<?php echo $rsdoctor['doctorname']; ?>', '<?php echo $rspatient['patientname']; ?>', '<?php echo $rs['prescriptiondate']; ?>', '<?php echo $rs['status']; ?>')"/>
      </div>    
      
      <?php
    }
    ?>        <p>&nbsp;</p>
  </div>
</div>
</div>
<div class="clear"></div>
</div>
</div>

<!-- Hidden printable area that will only be visible when printing -->
<div id="printableArea" style="display: none;"></div>

<?php include("adfooter.php"); ?>

<script>
  function printPrescription(prescriptionId, doctorName, patientName, prescriptionDate, status) {
    // Create a new window for printing
    var printWindow = window.open('', '_blank');
    
    // Clone the entire card content exactly as it appears on screen
    var prescriptionCard = document.querySelector('.card[style="padding: 10px"]');
    var clonedContent = prescriptionCard.cloneNode(true);
    
    // Get button element to remove it from print
    var printButton = clonedContent.querySelector('#print');
    if (printButton) {
      printButton.remove();
    }
    
    // Create a simple HTML document with the exact same format as shown on screen
    printWindow.document.write(`
      <!DOCTYPE html>
      <html>
      <head>
        <title>View Prescription Record</title>
        <style>
          /* Light theme for prescription UI */
          body { 
            font-family: Arial, sans-serif; 
            padding: 20px; 
            background-color: #ffffff; 
            color: #000000;
          }
          table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px;
            background-color: #ffffff;
            color: #000000;
          }
          th, td { 
            border: 1px solid #cccccc; 
            padding: 8px; 
            text-align: left;
            background-color: #ffffff;
            color: #000000;
          }
          thead tr {
            background-color: #f8f9fa;
          }
          h2 { 
            text-align: center; 
            margin-bottom: 20px;
            color: #000000;
          }
          .container { 
            max-width: 900px; 
            margin: 0 auto;
            background-color: #ffffff;
          }
          
          /* Light theme for DataTables styling */
          .dataTables_length, .dataTables_filter { margin-bottom: 10px; color: #000000; }
          .dataTables_length { float: left; }
          .dataTables_filter { float: right; }
          .dataTables_info { float: left; padding-top: 10px; color: #000000; }
          .dataTables_paginate { float: right; padding-top: 10px; }
          .dataTables_paginate a { 
            margin: 0 5px; 
            cursor: pointer;
            color: #000000; 
          }
          .dataTables_paginate a.current {
            background-color: #007bff;
            color: #ffffff;
            padding: 2px 5px;
            border-radius: 3px;
          }
          .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9f9f9;
          }
          .clear { clear: both; }
          
          /* Print specific styles */
          @media print {
            .no-print { display: none; }
            body, table, th, td {
              background-color: #ffffff !important;
              color: #000000 !important;
              border-color: #000000 !important;
            }
          }
        </style>
        <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="assets/css/main.css" rel="stylesheet">
      </head>
      <body>
        <div class="container">
          <h2>View Prescription Record</h2>
          
          ${clonedContent.innerHTML}
        </div>
        
        <div class="no-print" style="text-align: center; margin-top: 20px;">
          <button onclick="window.print()" class="btn btn-primary" style="background-color: #007bff; color: #fff; font-weight: bold; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">Print</button>
          <button onclick="window.close()" class="btn btn-secondary" style="background-color: #6c757d; color: #fff; padding: 8px 16px; border: none; border-radius: 4px; margin-left: 10px; cursor: pointer;">Close</button>
        </div>
      </body>
      </html>
    `);
    
    // Wait for content to load then print
    printWindow.document.close();
    printWindow.onload = function() {
      printWindow.focus();
      // Don't automatically print, let the user click the print button
    };
  }
</script>