<?php include "connection.php"; ?>

<!DOCTYPE html>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>sign-in </title>

    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="signin.css" rel="stylesheet" />
    <link rel="icon" href="Resources/Logo/Raja.png" />
</head>

<body class="signinbody">
    <!-- signinbox -->
    <div class="signinbox mt-2 " id="signin">

        <div class="row">
            <div class="imgdiv">
                <img src="Resources/Logo/Raja.png" class="img">
                <h5 class="mt-5 20  font-color">RAJAPAKSHA TOUR</h5>
            </div>
        </div>
        <div>
            <h1 class="text-center font-color">Sign In</h1>
        </div>



        <div class="mt-2">
            <label for="form-label" class="text-light">email</label>
            <input type="email" class="form-control" id="email">
        </div>
        <div class="mt-2">
            <label for="form-label" class="text-light">password</label>
            <input type="password" class="form-control" id="password">
        </div>
        <div class="row col-12">
            <div class="mt-2 col-6">

                <input type="checkbox" class="form-check-input" id="remember">
                <label for="form-label" class="text-light">remember me</label>
            </div>
            <div class="col-6 mt-2">
                <a href="#" class="link-light" onclick="forgotPassword();">Forgot Password</a>
            </div>

        </div>

        <div class="mt-2 ">
            <button class="btn btn-outline-light col-12" onclick="signin();">signin</button>
        </div>
        <div class="mt-2 d-none" id="msgdiv2">
            <div class="alert alert-danger" id="msg2">

            </div>
        </div>
        <!-- <div class="mt-2 ">
            <button class="btn btn-secondary col-12" onclick="viewchange();">all ready signup</button>
        </div> -->

        <div class="row col-12 justify-content-center gap-2">
            <div class="row d-flex col-6 mt-4 justify-content-end">
                <button type="button" class="btn btn-info text-light" onclick="changeView();">signup Page</button>


            </div>

            <div class="row d-flex col-6 mt-4 justify-content-end">
                <!-- <button type="button" class="btn btn-info text-light" onclick="changeView();">Admin Page</button> -->
                <a type="button" class="btn btn-info text-light" href="adminlogin.php">Admin Page</a>

            </div>
        </div>
    </div>


    <!-- signinbox -->

    <!-- signupbox -->

    <!-- <div class="signupbox d-none" id="signup">

        <div class="row">
            <div class="  imgdiv">
                <img src="resource/logo.png" class="img">
                <h5 class="mt-5 20">Rajapaksha Jewellery</h5>
            </div>
        </div>
        <div>
            <h2 class="text-center">sign up</h2>
        </div>
       

        <div class="mt-2">
            <label for="form-label" class="text-light">email</label>
            <input type="email" class="form-control" id="address">
        </div>

        <div class="mt-2">
            <label for="form-label"class="text-light">user name</label>
            <input type="text" class="form-control" id="username">
        </div>

        <div class="mt-2 ">
            <label for="form-label"class="text-light">password</label>
            <input type="password" class="form-control" id="pass">
        </div>

        <div class="mt-2 ">
            <label for="form-label"class="text-light">comferm password</label>
            <input type="password" class="form-control" id="Confirm password">
        </div>
       
        
        <div class="mt-2 mb-2">
            <button class="btn btn-outline-info text-light col-12" onclick="signup();">signup</button>
        </div>
        <div class=" d-none" id="msgdiv1">
            <div class="alert alert-danger" role="alert" id="msg1"> </div>


        </div>
        <div class="mt-2 ">
            <button class="btn btn-primary col-12" onclick="changeView();">all ready signin</button>
        </div>

    </div> -->




    <!-- Updated Signup Form -->
    <div class="container-fluid d-none signupbody" id="signup">


        <div class="row justify-content-center align-items-center">

            <div class="col-12 text-center mb-4">
                <img src="Resources/Logo/Raja.png" alt="Company Logo" class="img mb-3">
                <h5 class="text-light">RAJAPAKSHA TOUR</h5>
            </div>
            <!-- SVG Image Section -->
            <div class="col-md-5 col-lg-4  d-md-flex justify-content-center align-items-center svg-container">
           
                <img src="Resources/Logo/svg1.png" alt="Illustration" class="img-fluid svg-image">
            </div>

            <!-- Signup Form Section -->
            <div class="col-md-7 col-lg-6 col-sm-12 signupbox">
            <h3 class="text-light text-center mb-4">Create New Account</h3>


                <!-- Name Fields -->
                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label for="firstname" class="form-label text-light">First Name</label>
                        <input type="text" class="form-control" id="firstname" placeholder="Enter your first name">
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="lastname" class="form-label text-light">Last Name</label>
                        <input type="text" class="form-control" id="lastname" placeholder="Enter your last name">
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="emaill" class="form-label text-light">Email</label>
                    <input type="email" class="form-control" id="emaill" placeholder="Enter your email">
                </div>

                <!-- Username -->
                <div class="mb-3">
                    <label for="username" class="form-label text-light">Username</label>
                    <input type="text" class="form-control" id="username" placeholder="Choose a username">
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="passwordd" class="form-label text-light">Password</label>
                    <input type="password" class="form-control" id="passwordd" placeholder="Enter your password">
                </div>

              

                <!-- Signup Button -->
                <div class="mb-3">
                    <button class="btn btn-outline-info text-light col-12" onclick="signup();">Sign Up</button>
                </div>

                <!-- Error Message -->
                <div class="d-none" id="msgdiv1">
                    <div class="alert alert-danger" role="alert" id="msg1"></div>
                </div>

                <!-- Already Signed In -->
                <div class="text-center">
                    <button class="btn btn-primary col-12" onclick="changeView();">Already Signed In?</button>
                </div>
            </div>
        </div>
    </div>


    <!-- signupbox -->

    <!-- model -->

    <div class="modal" tabindex="-1" id="fpModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">

                        <div class="clo-6">
                            <label class="form-label">New Password</label>
                            <div class="input-group mb-3">
                                <input type="password" class="form-control" id="np">
                                <button class="btn btn-outline-secondary" type="button" id="npb" onclick="showPassword1();"><i id="e1" class="bi bi-eye-slash-fill">show</i></button>
                            </div>

                        </div>
                        <div class="col-6">
                            <label class="form-label">Re-type Password</label>
                            <div class="input-group mb-3">
                                <input type="password" class="form-control" id="nnp">
                                <button class="btn btn-outline-secondary" type="button" id="nnpb" onclick="showPassword2();"><i id="e2" class="bi bi-eye-slash-fill"></i>show</button>
                            </div>

                        </div>
                        <div class="col-12">
                            <label class="form-label">Verification Code</label>
                            <input type="text" class="form-control" id="vc" />

                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="resetpw();">Reset Password</button>
                </div>
            </div>
        </div>
    </div>




    <!-- model -->

    <script src="signin.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</body>

</html>