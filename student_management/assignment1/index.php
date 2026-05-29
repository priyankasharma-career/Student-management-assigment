<!DOCTYPE html>
<html>

<head>
    <title>Student Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5 d-flex justify-content-center">
    <div class="col-md-6">

        <h2 class="mb-4">Add Student</h2>
        <form id="studentForm">
            <div class="mb-3">
                <label>Name</label>
                <input type="text"
                name="name"
                id="name"
                class="form-control">
            </div>

            <div class="mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Others">Others</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Standard</label>
                <input type="text"
                name="standard"
                id="standard"
                class="form-control">
            </div>

            <div class="mb-3">
                <label>Date Of Birth</label>
                <input type="date"
                name="dob"
                id="dob"
                class="form-control">
            </div>

            <div class="mb-3">
                <label>Age (In Years)</label>
                <input type="number"
                name="age"
                id="age"
                class="form-control"
                readonly>
            </div>

            <div class="mb-3">
                <label>Father Name</label>
                <input type="text"
                name="father_name"
                class="form-control">
            </div>

            <div class="mb-3">
                <label>Father Mobile</label>
                <input type="text"
                name="father_mobile"
                id="father_mobile"
                class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email"
                name="email"
                id="email"
                class="form-control">
            </div>
            <button type="submit"
            class="btn btn-primary">
                Save Student
            </button>
            <div id="message"></div>
        </form>
        <hr>
        <h3>Student List</h3>
        <div id="studentData"></div>
    </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/jquery.min.js"></script>
<script src="../assets/js/jquery.validate.min.js"></script>
<script src="script.js"></script>

</body>
</html>