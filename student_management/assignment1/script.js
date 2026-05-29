//assignment 1----------------------
$(document).ready(function(){

    loadStudents();
     $.validator.addMethod(
        "fullname",
        function (value, element) {

            return this.optional(element) || /^[A-Za-z]+(?:\s[A-Za-z]+)+$/.test(value);

        },
        "Please enter your full name and valid name"
    );

    $.validator.addMethod(
        "lettersOnly",
        function(value, element){
            return this.optional(element) || /^[a-zA-Z0-9\s]+$/.test(value);
        },
        "Special characters are not allowed"
    );

    $.validator.addMethod(
        "mobileFirstDigit",
        function(value, element){
            return this.optional(element) || /^[6-9][0-9]{9}$/.test(value);
        },
        "Please enter valid mobile number"
    );

    $.validator.addMethod(
        "noFutureDate",
        function(value, element){
            let selectedDate = new Date(value);
            let today = new Date();
            today.setHours(0,0,0,0);
            return selectedDate <= today;
        },
        "Future date is not allowed"
    );

    $("#studentForm").validate({

        rules:{

            name:{
                required:true,
                fullname:true
            },

            gender:{
                required:true
            },

            standard:{
                required:true,
                lettersOnly:true
            },

            dob:{
                required:true,
                noFutureDate:true
            },

            father_mobile:{
                required:true,
                digits:true,
                minlength:10,
                maxlength:10,
                mobileFirstDigit:true
            },

            father_name:{
                required:true,
                fullname:true
            },

            email:{
                required:true,
                email:true
            }
        },

        messages:{

            name:{
                required:"Name is required"
            },

            standard:{
                required:"Standard is required"
            },

            dob:{
                required:"DOB is required"
            },

            father_mobile:{
                required:"Mobile is required",
                digits:"Only numbers allowed",
                minlength:"Must be 10 digits",
                maxlength:"Must be 10 digits"
            },

            email:{
                required:"Email is required",
                email:"Enter valid email"
            }
        },

        submitHandler:function(form){

            $.ajax({
                url:"save_student.php",
                type:"POST",
                data:$(form).serialize(),
                success:function(response){
                    $("#message").html("<p style='color:green;'>Student added successfully</p>");
                    $("#studentForm")[0].reset();
                    loadStudents();
                },

                error:function(){
                    $("#message").html('<div class="alert alert-success">Student added successfully</div>');
                }
            });
            return false;
        }

    });

});

$("#father_mobile").on("input", function(){
    this.value = this.value.replace(/[^0-9]/g, '');
    if(this.value.length > 10){
        this.value = this.value.slice(0,10);
    }
});

function loadStudents(){

    $.ajax({
        url:"fetch_students.php",
        type:"GET",
        success:function(data){
            $("#studentData").html(data);
        }
    });
}

$(document).ready(function(){

    $("#dob").change(function(){
        let dob = new Date($(this).val());
        let today = new Date();
        let age = today.getFullYear() - dob.getFullYear();

        let monthDifference = today.getMonth() - dob.getMonth();

        if(monthDifference < 0 || (monthDifference === 0 && today.getDate() < dob.getDate())){
            age--;
        }
        $("#age").val(age);
    });

});