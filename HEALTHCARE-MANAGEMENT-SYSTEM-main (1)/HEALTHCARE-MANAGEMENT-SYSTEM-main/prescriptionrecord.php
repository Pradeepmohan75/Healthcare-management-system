<?php
include("adheader.php");
include("dbconnection.php");

if(isset($_GET['delid'])) {
    $sql = "DELETE FROM prescription_records WHERE prescription_record_id='$_GET[delid]'";
    $qsql = mysqli_query($con,$sql);
    if(mysqli_affected_rows($con) == 1) {
        echo "<script>window.location='prescriptionrecord.php?prescriptionid=$_GET[prescriptionid]&patientid=$_GET[patientid]&appid=$_GET[appid]';</script>";
    }
}

if(isset($_POST['submit'])) {
    // Validate inputs
    if(empty($_POST['medicineid']) || empty($_POST['unit']) || empty($_POST['select2'])) {
        echo "<script>alert('Please fill all required fields');</script>";
    } else {
        if(isset($_GET['editid'])) {
            $sql ="UPDATE prescription_records SET 
                  prescription_id='$_POST[prescriptionid]',
                  medicine_name='$_POST[medicineid]',
                  cost='$_POST[cost]',
                  unit='$_POST[unit]',
                  dosage='$_POST[select2]',
                  status='Active' 
                  WHERE prescription_record_id='$_GET[editid]'";
            if($qsql = mysqli_query($con,$sql)) {
                echo "<script>alert('Prescription record updated successfully...');</script>";
            } else {
                echo mysqli_error($con);
            }
        } else {
            $sql ="INSERT INTO prescription_records(
                  prescription_id,medicine_name,cost,unit,dosage,status) 
                  VALUES('$_POST[prescriptionid]',
                  '$_POST[medicineid]','$_POST[cost]',
                  '$_POST[unit]','$_POST[select2]','Active')";
            if($qsql = mysqli_query($con,$sql)) {
                $presamt = $_POST['cost'] * $_POST['unit'];
                $billtype = "Prescription update";
                $prescriptionid = $_POST['prescriptionid'];
                include("insertbillingrecord.php");
                
                // Stay on same page to add more medicines
                echo "<script>
                    alert('Medicine added successfully...');
                    window.location='prescriptionrecord.php?prescriptionid=$_GET[prescriptionid]&patientid=$_GET[patientid]&appid=$_GET[appid]';
                </script>";
            } else {
                echo mysqli_error($con);
            }
        }
    }
}

if(isset($_GET['editid'])) {
    $sql = "SELECT * FROM prescription_records WHERE prescription_record_id='$_GET[editid]'";
    $qsql = mysqli_query($con,$sql);
    $rsedit = mysqli_fetch_array($qsql);
}
?>

<style>
.prescription-header {
    background-color: #f8f9fa;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 4px;
}
.medicine-form {
    background-color: #fff;
    padding: 20px;
    border-radius: 4px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.12);
    margin-bottom: 20px;
}
.medicine-list {
    margin-top: 30px;
}
.medicine-list th {
    background-color: #f8f9fa;
}
.btn-primary {
    background-color: #2196F3;
    border-color: #2196F3;
}
.btn-primary:hover {
    background-color: #1976D2;
    border-color: #1976D2;
}
</style>

<div class="container-fluid">
    <div class="block-header prescription-header">
        <h2>Add New Prescription Record</h2>
    </div>
    <div class="card medicine-form">
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <td><strong>Doctor</strong></td>
                    <td><strong>Patient</strong></td>
                    <td><strong>Prescription Date</strong></td>
                    <td><strong>Status</strong></td>
                </tr>
                <?php
                $sql ="SELECT * FROM prescription WHERE prescriptionid='$_GET[prescriptionid]'";
                $qsql = mysqli_query($con,$sql);
                while($rs = mysqli_fetch_array($qsql)) {
                    $sqlpatient = "SELECT * FROM patient WHERE patientid='$rs[patientid]'";
                    $qsqlpatient = mysqli_query($con,$sqlpatient);
                    $rspatient = mysqli_fetch_array($qsqlpatient);
                    
                    $sqldoctor = "SELECT * FROM doctor WHERE doctorid='$rs[doctorid]'";
                    $qsqldoctor = mysqli_query($con,$sqldoctor);
                    $rsdoctor = mysqli_fetch_array($qsqldoctor);
                    
                    echo "<tr>
                        <td>&nbsp;$rsdoctor[doctorname]</td>
                        <td>&nbsp;$rspatient[patientname]</td>
                        <td>&nbsp;$rs[prescriptiondate]</td>
                        <td>&nbsp;$rs[status]</td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <div class="card medicine-form">
        <?php
        if(!isset($_SESSION['patientid'])) {
        ?>  
        <form method="post" action="" name="frmpresrecord" onSubmit="return validateform()"> 
            <input type="hidden" name="prescriptionid" value="<?php echo $_GET['prescriptionid']; ?>"  />
            <table class="table table-striped">
                <tbody>
                    <tr>
                        <td width="34%">Medicine</td>
                        <td width="66%">
                            <select class="form-control show-tick" name="medicineid" id="medicineid" onchange="loadmedicine(this.value)" required>
                                <option value="">Select Medicine</option>
                                <?php
                                $sqlmedicine ="SELECT * FROM medicine WHERE status='Active'";
                                $qsqlmedicine = mysqli_query($con,$sqlmedicine);
                                while($rsmedicine = mysqli_fetch_array($qsqlmedicine)) {
                                    echo "<option value='$rsmedicine[medicineid]'>$rsmedicine[medicinename] ( ₹ $rsmedicine[medicinecost] )</option>";
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Cost</td>
                        <td><input class="form-control" type="text" name="cost" id="cost" value="<?php echo $rsmedicine['medicinecost']; ?>" readonly style="background-color:pink;" /></td>
                    </tr>
                    <tr>
                        <td>Unit</td>
                        <td><input class="form-control" type="number" min="1" name="unit" id="unit" value="1" onkeyup="calctotalcost(cost.value,this.value)" onchange="" required /></td>
                    </tr>
                    <tr>
                        <td>Total Cost</td>
                        <td><input class="form-control" type="text" name="totcost" id="totcost" value="<?php echo $rsedit['cost']; ?>" readonly style="background-color:pink;" /></td>
                    </tr>
                    <tr>
                        <td>Dosage</td>
                        <td>
                            <select class="form-control show-tick" name="select2" id="select2" required>
                                <option value="">Select</option>
                                <?php
                                $arr = array("0-0-1","0-1-1","1-0-1","1-1-1","1-1-0","0-1-0","1-0-0");
                                foreach($arr as $val) {
                                    if($val == $rsedit['dosage']) {
                                        echo "<option value='$val' selected>$val</option>";
                                    } else {
                                        echo "<option value='$val'>$val</option>";
                                    }
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center">
                            <button class="btn btn-primary" type="submit" name="submit" id="submit" value="addmedicine">Add Medicine</button>
                            <a href='patientreport.php?patientid=<?php echo $_GET['patientid']; ?>&appointmentid=<?php echo $_GET['appid']; ?>' class="btn btn-default">Back to Patient Report</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </form>
        <?php
        }
        ?>
    </div>
    <div class="block-header prescription-header">
        <h2>View Prescription record</h2>
    </div>
    
    <div class="card" style="padding:10px">
        <div class="table-responsive">
            <table class="table table-hover table-striped table-bordered">
                <thead>
                    <tr>
                        <th><strong>Medicine</strong></th>
                        <th><strong>Dosage</strong></th>
                        <th><strong>Cost Per Unit</strong></th>
                        <th><strong>Units</strong></th>
                        <th><strong>Total</strong></th>
                        <?php if(!isset($_SESSION['patientid'])) { ?>
                            <th><strong>Action</strong></th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $gtotal = 0;
                    $sql = "SELECT * FROM prescription_records 
                            LEFT JOIN medicine on prescription_records.medicine_name=medicine.medicineid 
                            WHERE prescription_id='$_GET[prescriptionid]'
                            ORDER BY prescription_record_id DESC";
                    $qsql = mysqli_query($con,$sql);
                    while($rs = mysqli_fetch_array($qsql)) {
                        $total = $rs['cost'] * $rs['unit'];
                        echo "<tr>
                            <td>$rs[medicinename]</td>
                            <td>$rs[dosage]</td>
                            <td>₹$rs[cost]</td>
                            <td>$rs[unit]</td>
                            <td class='text-right'>₹$total</td>";
                        if(!isset($_SESSION['patientid'])) {
                            echo "<td>
                                <a href='prescriptionrecord.php?delid=$rs[prescription_record_id]&prescriptionid=$_GET[prescriptionid]&patientid=$_GET[patientid]&appid=$_GET[appid]' 
                                   class='btn btn-sm btn-danger' 
                                   onclick='return confirm(\"Are you sure you want to delete this medicine?\")'>
                                    <i class='fa fa-trash'></i> Delete
                                </a>
                            </td>";
                        }
                        echo "</tr>";
                        $gtotal += $total;
                    }
                    ?>
                    <tr>
                        <th colspan="4" class="text-right">Grand Total </th>
                        <th class="text-right">₹<?php echo number_format($gtotal, 2); ?></th>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-4">
            <input type="button" class="btn btn-info" name="print" id="print" value="Print Prescription" onclick="myFunction()"/>
            <a href='patientreport.php?patientid=<?php echo $_GET['patientid']; ?>&appointmentid=<?php echo $_GET['appid']; ?>' 
               class="btn btn-default">Back to Patient Report</a>
        </div>
    </div>
</div>
</div>
<div class="clear"></div>
</div>
</div>
<?php
include("adfooter.php");
?>
<script type="application/javascript">
function loadmedicine(medicineid)
{
    if (window.XMLHttpRequest) 
    {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("totcost").value = this.responseText;
            document.getElementById("cost").value = this.responseText;
            document.getElementById("unit").value = 1;
        } 
    };
    xmlhttp.open("GET","ajaxmedicine.php?medicineid="+medicineid,true);
    xmlhttp.send();
}

function calctotalcost(cost,qty)
{
     document.getElementById("totcost").value = parseFloat(cost) * parseFloat(qty);
} 

function validateform() {
    if(document.frmpresrecord.prescriptionid.value == "") {
        alert("Error retrieving prescription details.");
        return false;
    }
    else if(document.frmpresrecord.medicineid.value == "") {
        alert("Please select a medicine");
        document.frmpresrecord.medicineid.focus();
        return false;
    }
    else if(document.frmpresrecord.cost.value == "") {
        alert("Cost should not be empty..");
        return false;
    }
    else if(document.frmpresrecord.unit.value == "" || document.frmpresrecord.unit.value < 1) {
        alert("Please enter a valid quantity");
        document.frmpresrecord.unit.focus();
        return false;
    }
    else if(document.frmpresrecord.select2.value == "") {
        alert("Please select a dosage");
        document.frmpresrecord.select2.focus();
        return false;
    }
    return true;
}
function myFunction() {
    window.print();
}
</script>