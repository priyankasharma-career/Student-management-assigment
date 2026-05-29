<!DOCTYPE html>
<html>
<head>

    <title>Assignment 6</title>

    <link rel="stylesheet"
          href="../assets/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

    <div class="card p-4">

        <h2>Triplet Sum Finder</h2>

        <form method="POST" id="tripletForm">

            <div class="mb-3">

                <label>Array Values</label>

                <input type="text"
                       name="array"
                       id="array"
                       class="form-control"
                       placeholder="12,3,4,1,6,9">

                <small id="arrayError"
                       class="text-danger"></small>

            </div>

            <div class="mb-3">

                <label>Target Sum</label>

                <input type="number"
                       name="sum"
                       id="sum"
                       class="form-control">

                <small id="sumError"
                       class="text-danger"></small>

            </div>

            <button type="submit"
                    class="btn btn-primary">

                Find Triplet

            </button>

        </form>

    </div>

</div>

<script src="../assets/js/jquery.min.js"></script>

<script>

$("#tripletForm").submit(function(e){

    let valid = true;

    $("#arrayError").html("");
    $("#sumError").html("");

    if($("#array").val().trim()==""){

        $("#arrayError")
        .html("Array values required");

        valid = false;
    }

    if($("#sum").val().trim()==""){

        $("#sumError")
        .html("Target sum required");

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

    $array =
    explode(",", $_POST['array']);

    $sum =
    $_POST['sum'];

    $count =
    count($array);

    $found = false;

    for($i=0;$i<$count-2;$i++){

        for($j=$i+1;$j<$count-1;$j++){

            for($k=$j+1;$k<$count;$k++){

                if(

                    $array[$i] +
                    $array[$j] +
                    $array[$k]

                    == $sum

                ){

                    echo '

                    <div class="alert alert-success mt-3">

                    Triplet Found :

                    '.$array[$i].' + '.
                    $array[$j].' + '.
                    $array[$k].' = '.
                    $sum.'

                    </div>';

                    $found = true;

                    break 3;
                }

            }

        }

    }

    if(!$found){

        echo '

        <div class="alert alert-danger mt-3">

        No Triplet Found

        </div>';
    }

}

?>