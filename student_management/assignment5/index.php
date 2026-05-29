<!DOCTYPE html>
<html>
<head>

    <title>Assignment 5</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

</head>
<body>

<div class="container mt-5">

    <div class="card p-4">
        <h2>HTML Find & Replace</h2>
        <form method="POST" id="replaceForm">
            <div class="mb-3">
                <label>Company Name</label>
                <input type="text"
                       name="company"
                       id="company"
                       class="form-control">

                <small id="companyError"
                       class="text-danger"></small>
            </div>

            <div class="mb-3">
                <label>Office Address</label>
                <input type="text"
                       name="address"
                       id="address"
                       class="form-control">

                <small id="addressError"
                       class="text-danger"></small>

            </div>

            <button type="submit" class="btn btn-primary">Replace Content</button>
        </form>
    </div>
</div>

<script src="../assets/js/jquery.min.js"></script>
<script>

$("#replaceForm").submit(function(e){

    let valid = true;

    $("#companyError").html("");
    $("#addressError").html("");

    let company = $("#company").val().trim();
    let address = $("#address").val().trim();

    if(company == ""){

        $("#companyError")
        .html("Company Name Required");

        valid = false;
    }

    if(address == ""){

        $("#addressError")
        .html("Address Required");

        valid = false;
    }

    if(!valid){

        e.preventDefault();
    }

});

</script>

</body>
</html>

<?php


if($_SERVER['REQUEST_METHOD']=="POST"){

    $html = '<div class="alert alert-info">
        <h4>PARTY2NAME</h4>
        <p>
            Welcome to PARTY2NAME.
            Our office is located at
            P1OFFICEADD.
        </p>
    </div>';

    $company = $_POST['company'];
    $address = $_POST['address'];
    

    $search = [
        'PARTY2NAME',
        'P1OFFICEADD'
    ];

    $replace = [
        $company,
        $address
    ];

    $result = str_replace(
        $search,
        $replace,
        $html
    );

    echo "<hr>";
    echo "<h3>Output</h3>";
    echo $result;
}
?>