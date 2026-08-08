function changeView() {
    var signUpBox = document.getElementById("signup");
    var signInBox = document.getElementById("signin");
  
    signUpBox.classList.toggle("d-none");
    signInBox.classList.toggle("d-none");
  }

  function signup(){
    var fname = document.getElementById("firstname");
    var lname = document.getElementById("lastname");
    var email = document.getElementById("emaill");
    var uname = document.getElementById("username");
    var pass = document.getElementById("passwordd");

    var form = new FormData();
    form.append("f",fname.value);
    form.append("l",lname.value);
    form.append("e",email.value);
    form.append("u",uname.value);
    form.append("p",pass.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if ((request.readyState == 4) & (request.status == 200)) {
            var response = request.responseText;
            
                if (response == "success") {
                    alert(response);
                    window.location.reload();

                }else{
                    alert(response);
                   
                }
        }

    }
    request.open("POST", "signUpProcess.php", true);
    request.send(form);

  }

  function signin() {
    var email = document.getElementById("email");
    var password = document.getElementById("password");
    var rememberme = document.getElementById("remember");

    var form = new FormData();
    form.append("e", email.value);
    form.append("p", password.value);
    form.append("r", rememberme.checked); // Use `.checked` for checkboxes

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            if (response.trim() == "success") {
                window.location = "home.php";
            } else {
                alert(response);
            }
        }
    };

    request.open("POST", "signinprocess.php", true);
    request.send(form);
}


function forgotPassword() {
    // alert("ok");
  
    var email = document.getElementById("email");
  
    var request = new XMLHttpRequest();
  
    request.onreadystatechange = function () {
      if (request.readyState == 4 && request.status == 200) {
        var response = request.responseText;
  
        if (response == "success") {
          alert("verification sending successfully. Please cheack your email");
          var model = document.getElementById("fpModal");
          forgotPasswordModal = new bootstrap.Modal(model);
          forgotPasswordModal.show();
        } else {
          alert(response);
        }
      }
    };
  
    request.open("GET", "fogotpasswordprocess.php?e=" + email.value, true);
    request.send();
  }

  function showPassword1() {
    var textfild = document.getElementById("np");
    var button = document.getElementById("npb");
  
    if (textfild.type == "password") {
      textfild.type = "text";
      button.innerHTML = "Hide";
    } else {
      textfild.type = "password";
      button.innerHTML = "show";
    }
  }
  
  function showPassword2() {
    var textfild = document.getElementById("nnp");
    var button = document.getElementById("nnpb");
  
    if (textfild.type == "password") {
      textfild.type = "text";
      button.innerHTML = "Hide";
    } else {
      textfild.type = "password";
      button.innerHTML = "show";
    }
  }

  
  function resetpw() {
    var emaill = document.getElementById("email");
    var newpassword = document.getElementById("np");
    var retypepassword = document.getElementById("nnp");
    var verificationcode = document.getElementById("vc");
  
    var f = new FormData();
    f.append("e", emaill.value);
    f.append("n", newpassword.value);
    f.append("r", retypepassword.value);
    f.append("v", verificationcode.value);
  
    var request = new XMLHttpRequest();
  
    request.onreadystatechange = function () {
      if (request.readyState == 4 && request.status == 200) {
        var response = request.responseText;
        // alert(response);
  
        if (response == "success") {
          alert("password reset success");
          forgotPasswordModal.hide();
  
          window.location.reload();
        } else {
          alert(response);
        }
      }
    };
  
    request.open("POST", "resetpasswordprocess.php", true);
    request.send(f);
  }



 