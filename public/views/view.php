<?php
include './header.php';

require_once "../../app/classes/VehicleManager.php";

$vehicleManager = new VehicleManager("", "", "", "");

$vehicles = $vehicleManager -> getVehicles();

$id = $_GET['id'];

if ($id === null) {
    header("Location: ../index.php");
    exit;
}

// require "../index.php"

$vehicles = $vehicleManager -> getVehicles();
$vehicle = $vehicles[$id] ?? null;

if (!$vehicle) {
    header("Location: ../index.php");
    exit;
}

?>

<div class="my-4 container">
    <h1>Vehicle Listing</h1>
    <a href="./../public/views/add.php" class="mb-4 btn btn-success">Add Vehicle</a>
    <div class="row">
        <!-- Loop Go here -->
            <div class="col-md-4">
                <div class="card">
                    <img src=" <?= $vehicle['image'] ?> " class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"> <?= $vehicle['name'] ?> </h5> 
                         <p class="card-text">Type: <?= $vehicle['type'] ?> </p>
                        <p class="card-text">Price: $<?= $vehicle['price'] ?> </p>
                        <a href="./views/edit.php?id=<?= $id ?>" class="btn btn-primary">Edit</a>
                        <a href="./views/delete.php?id=<?= $id ?>" class="btn btn-danger">Delete</a>
                        <a href="../index.php" class="btn btn-secondary">Back To Home</a>
                    </div>
                </div>
            </div>
            
        <!-- Loop ends here -->
    </div>
</div>

</body>
</html>