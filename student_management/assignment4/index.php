<!DOCTYPE html>
<html>
<head>

    <title>Assignment 4</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

    <div class="card p-4">
        <h2>Date Difference Calculator</h2>

        <form method="POST" id="dateForm">
            <div class="mb-3">

                <label>Date 1</label>
                <input type="date" name="date1" id="date1" class="form-control">
                <small id="date1Error" class="text-danger"></small>

            </div>

            <div class="mb-3">

                <label>Date 2</label>
                <input type="date" name="date2" id="date2" class="form-control">
                <small id="date2Error" class="text-danger"></small>

            </div>

            <button type="submit" class="btn btn-primary"> Calculate</button>

        </form>

    </div>

</div>
<script src="../assets/js/jquery.min.js"></script>
</body>
</html>

<?php

if($_SERVER['REQUEST_METHOD']=='POST'){

    $date1 = new DateTime($_POST['date1']);
    $date2 = new DateTime($_POST['date2']);
    $difference = $date1->diff($date2);
    $days = $difference->days;
    $formatter = new NumberFormatter("en", NumberFormatter::SPELLOUT);
    $words = $formatter->format($days);

?>

<div class="alert alert-success mt-3">
    <h4>
        <?php echo $days; ?>Days
    </h4>
    <h5>
        <?php echo ucfirst($words); ?>Days
    </h5>
</div>
<?php } ?>

<script>

$("#dateForm").submit(function(e){

    let valid = true;
    $("#date1Error").html("");
    $("#date2Error").html("");
    if($("#date1").val() == ""){
        $("#date1Error").html("Date 1 is required");
        valid = false;
    }

    if($("#date2").val() == ""){
        $("#date2Error").html("Date 2 is required");
        valid = false;
    }

    if(!valid){
        e.preventDefault();
    }

});

</script>