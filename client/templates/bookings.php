<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Appointments</h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Doctor Name</th>
                            <th>Patient Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $pid;
                            $query = null;
                            if (isset($_SESSION['patient_id'])){
                                $pid = $_SESSION['patient_id'];
                                $query = "SELECT * FROM `appointments` WHERE `pid` = '$pid'";
                            } else {
                                $query = "SELECT * FROM `appointments`";
                            }

                            $result = mysqli_query($conn, $query);

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $query = "SELECT name from `doctors` WHERE `id` = '$row[did]'";
                                    $result2 = mysqli_query($conn, $query);
                                    $data1 = mysqli_fetch_assoc($result2);

                                    $query = "SELECT name from `patients` WHERE `id` = '$row[pid]'";
                                    $result3 = mysqli_query( $conn, $query);
                                    $data2 = mysqli_fetch_assoc($result3);

                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($data1['name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($data2['name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['date']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['time']) . "</td>";
                                     echo "<td>" . "<button class=' btn-danger'>Cancel</button>" . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo '<tr><td colspan="4" class="text-center text-muted py-3">No appointments found</td></tr>';
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
