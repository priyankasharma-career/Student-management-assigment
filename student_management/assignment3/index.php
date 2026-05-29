<!DOCTYPE html>
<html>
<head>

    <title>Assignment 3</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        .text-danger{
            color:red;
            font-size:14px;
        }
    </style>

</head>
<body>

<div class="container mt-5">
    <div class="card p-4">
        <h2>String Replace</h2>
        <form method="POST" id="replaceForm">
            <div class="mb-3">

                <label>Name</label>
                <input type="text" name="name" id="name">
                <span id="nameError" class="text-danger"></span>

            </div>

            <div class="mb-3">

                <label>Email</label>
                <input type="text" name="email" id="email">
                <span id="emailError" class="text-danger"></span>

            </div>

            <div class="mb-3">

                <label>Mobile</label>
                <input type="text" name="mobile" id="mobile">
                <span id="mobileError" class="text-danger"></span>

            </div>

            <div class="mb-3">

                <label>Designation</label>
                <input type="text" name="designation" id="designation">
                <span id="designationError" class="text-danger"></span>

            </div>

            <button type="submit"
                    class="btn btn-primary">Replace Text
            </button>
        </form>
    </div>
</div>
<script src="../assets/js/jquery.min.js"></script>
<script>
    $("#replaceForm").submit(function(e){

    let isValid = true;

    $(".text-danger").html("");

    let name = $("#name").val().trim();
    let email = $("#email").val().trim();
    let mobile = $("#mobile").val().trim();
    let designation = $("#designation").val().trim();

    // Name Validation

    if(name == ""){

        $("#nameError").html("Name is required");

        isValid = false;
    }
    else if(!/^[a-zA-Z0-9\s]+$/.test(name)){

        $("#nameError")
        .html("Special characters not allowed");

        isValid = false;
    }

    // Email Validation

    if(email == ""){

        $("#emailError")
        .html("Email is required");

        isValid = false;
    }
    else if(!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/
        .test(email)){

        $("#emailError")
        .html("Enter valid email");

        isValid = false;
    }

    // Mobile Validation

    if(mobile == ""){

        $("#mobileError")
        .html("Mobile is required");

        isValid = false;
    }
    else if(!/^[0-9]{10}$/.test(mobile)){

        $("#mobileError")
        .html("Enter valid 10 digit mobile");

        isValid = false;
    }

    // Designation Validation

    if(designation == ""){

        $("#designationError")
        .html("Designation is required");

        isValid = false;
    }
    else if(!/^[a-zA-Z0-9\s]+$/.test(designation)){

        $("#designationError")
        .html("Special characters not allowed");

        isValid = false;
    }

    if(!isValid){

        e.preventDefault();
    }

});

$("#mobile").on("input", function(){

    this.value = this.value.replace(/[^0-9]/g,'');

    if(this.value.length > 10){

        this.value = this.value.slice(0,10);
    }
});
</script>


</body>

</html>

<?php

if($_SERVER['REQUEST_METHOD']=='POST'){

    $string = '@Name@ ipsum dolor sit amet, consectetur adipiscing elit.
                Praesent in mollis magna. Donec eu elit pellentesque, maximus nisl vitae, cursus velit.
                Sed Loremnibh sed elit auctor tincidunt. Donec tempor est id nunc ullamcorper rhoncus.
                Phasellus nec arcu et dui varius ullamcorper commodo quis ligula.
                Etiam ultrices nisi @email@, ut euismod elit tempor sed.
                Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae.
                Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                Pellentesque auctor turpis vel nisi fermentum, a sodales magna egestas.
                Vestibulum lobortis elit sed neque rhoncus,
                sit amet @mobile@ magna blandit.
                @designation@ nec leo ac diam euismod fringilla.';

    $search = [
        '@Name@',
        '@email@',
        '@mobile@',
        '@designation@'
    ];

    $replace = [
        $_POST['name'],
        $_POST['email'],
        $_POST['mobile'],
        $_POST['designation']
    ];

    $result = str_replace(
        $search,
        $replace,
        $string
    );

    echo "<h3>Output</h3>";
    echo "<div style='padding:15px;border:1px solid #ddd;'>";
    echo nl2br($result);
    echo "</div>";
}
?>