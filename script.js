function loadPackage(x){
    var page = x;

    var form = new FormData();
    form.append("p", page);

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if ((request.readyState == 4) & (request.status == 200)) {
          var response = request.responseText;
    
          document.getElementById("cartid").innerHTML = response;
          //  alert(response);
        }
      };
    
    request.open("POST", "pageloadprocess.php", true);
    request.send(form);
}

function adminLogin(){
  var n = document.getElementById("adminUsername");
  var p = document.getElementById("adminPassword");
  var r = document.getElementById("adrememberMe");

  var form = new FormData();
  form.append("e", n.value);
  form.append("p", p.value);
  form.append("r", r.value);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if ((request.readyState == 4) & (request.status == 200)) {
      var response = request.responseText;

      //alert(response);

      if (response == "success") {
        window.location = "admindashbord.php";
      } else {
        alert(response);
        // document.getElementById("msg2").innerHTML = response;
        // document.getElementById("msgdiv2").className = "d-black";
      }
    }
  };

  request.open("POST", "adsigninprocess.php", true);
  request.send(form);
 
}


function addPackage() {
  // Collect form inputs
  const name = document.getElementById("packageName").value.trim();
  const overview = document.getElementById("Overview").value.trim();
  const destination = document.getElementById("destination").value.trim();
  const inclusions = document.getElementById("inclusions").value.trim();
  const itinerary1 = document.getElementById("Itinerary1").value.trim();
  const itinerary2 = document.getElementById("Itinerary2").value.trim();
  const itinerary3 = document.getElementById("Itinerary3").value.trim();
  const packagePrice = document.getElementById("packagePrice").value.trim();
  const description = document.getElementById("packageDescription").value.trim();
  const exclusions = document.getElementById("exclusions").value.trim();

  const headerImage = document.getElementById("headerImage").files[0];
  const packageImage1 = document.getElementById("packageImage1").files[0];
  const packageImage2 = document.getElementById("packageImage2").files[0];
  const packageImage3 = document.getElementById("packageImage3").files[0];

  // Validate required fields
  if (!name || !overview || !destination || !packagePrice || !description || !headerImage) {
    alert("Please fill in all required fields and upload the necessary files.");
    return;
  }

  // FormData for AJAX request
  const f = new FormData();
  f.append("n", name);
  f.append("o", overview);
  f.append("d", destination);
  f.append("i", inclusions);
  f.append("i1", itinerary1);
  f.append("i2", itinerary2);
  f.append("i3", itinerary3);
  f.append("p", packagePrice);
  f.append("pd", description);
  f.append("e", exclusions);
  f.append("hi", headerImage);
  f.append("pi", packageImage1);
  f.append("pii", packageImage2);
  f.append("piii", packageImage3);

  // Create XMLHttpRequest
  const r = new XMLHttpRequest();
  r.onreadystatechange = function () {
    if (r.readyState === 4) {
      document.querySelector("button.btn-primary").disabled = false; // Re-enable button
      if (r.status === 200) {
        const response = r.responseText.trim();
        if (response == "success") {
          alert("Package saved successfully!");
          // Optional redirection
          Window.location.reload();
        } else {
          alert(response);
          console.log(response);

        }
      } else {
        alert("Network error. Please try again.");
      }
    }
  };

  // Disable button to prevent multiple submissions
  document.querySelector("button.btn-primary").disabled = true;

  // Open and send the request
  r.open("POST", "addProductProcess.php", true);
  r.send(f);
}

function addtocart(id) {
   alert("ok");

  var quantity = document.getElementById("quantity");

  if (!quantity) {
    alert("Quantity input not found!");
    return;
  }

  var form = new FormData();
  form.append("q", quantity.value);

  var request = new XMLHttpRequest();

  request.open("POST", "addtocartProcess.php?id=" + id, true);

  request.onreadystatechange = function () {
    if (request.readyState === 4 && request.status === 200) {
      alert(request.responseText); // Debugging
    }
  };
  request.send(form);
}



function removeFromCart(productId) {
  if (!confirm("Are you sure you want to remove this item from the cart?")) {
    return;
  }

  fetch("remove_from_cart.php", {
    method: "POST",
    body: JSON.stringify({ productId: productId }),
    headers: {
      "Content-Type": "application/json",
    },
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        // Remove the item visually from the cart page
        document.getElementById(`cart-item-${productId}`).remove();
        alert("Item removed from the cart.");
      } else {
        alert("Failed to remove the item. Please try again.");
      }
    })
    .catch((error) => {
      console.error("Error:", error);
      alert("An error occurred while removing the item.");
    });
}



function paymentGetWay(id) {
  var priceElement = document.getElementById("totalPrice");
  var qtyElement = document.getElementById("totalQty");

  var price = priceElement.textContent || priceElement.innerText;
  var qty = qtyElement.textContent || qtyElement.innerText;

  // alert(price);
  // alert(qty);

  var r = new XMLHttpRequest();

  r.onreadystatechange = function () {
    if (r.readyState === 4) {
      try {
        var t = r.responseText;
        var obj = JSON.parse(t);
        var mail = obj["mail"];
        var amount = obj["amount"];
        var uid = obj["uid"];

        console.log(obj); // Debugging

        if (!obj || obj["id"] == null || obj["item"] == null || obj["amount"] == null || obj["mail"] == null) {
          console.error("Invalid response object:", obj);
          alert("Failed to retrieve payment details. Please try again.");
          return;
        }

        // Existing PayHere logic
        payhere.onCompleted = function onCompleted(orderId) {
          saveInvoice(orderId, id, mail, amount, qty, uid);
          console.log("Payment completed. OrderID:" + orderId);
        };

        payhere.onDismissed = function onDismissed() {
          console.log("Payment dismissed");
        };

        payhere.onError = function onError(error) {
          console.log("Error:" + error);
        };

        var payment = {
          sandbox: true,
          merchant_id: "1228935", 
          return_url: "http://localhost/Rajapaksha_jewellery/singleProduct.php?id=30",
          cancel_url: "http://localhost/Rajapaksha_jewellery/singleProduct.php?id=30",
          notify_url: "http://sample.com/notify",
          order_id: obj["id"],
          items: obj["item"],
          amount: obj["amount"],
          currency: "LKR",
          hash: obj["hash"],
          first_name: obj["fname"],
          last_name: obj["lname"],
          email: obj["mail"],
          phone: obj["mobile"],
          address: obj["address"],
          city: obj["city"],
          country: "Sri Lanka",
          delivery_address: obj["address"],
          delivery_city: obj["city"],
          delivery_country: "Sri Lanka",
          custom_1: "",
          custom_2: "",
        };

        payhere.startPayment(payment);

      } catch (e) {
        console.error("Error parsing response:", e);
        alert("An error occurred. Please try again.");
      }
    }
  };

  r.open("GET", "buyNowProcess.php?price=" + price + "&qty=" + qty + "&id=" + id, true);
  r.send();
}


function saveInvoice(orderId, id, mail, amount, qty, uid) {

  var f = new FormData();
  f.append("o", orderId);
  f.append("i", id);
  f.append("m", mail);
  f.append("a", amount);
  f.append("q", qty);
  f.append("u", uid);

  var r = new XMLHttpRequest();

  r.onreadystatechange = function () {
      if (r.readyState == 4) {
          var t = r.responseText;
          if (t == "1") {
              window.location = "invoice.php?id=" + orderId;
          } else {
              alert(t);
          }
      }
  };

  r.open("POST", "saveInvoice.php", true);
  r.send(f);

}

function printInvoice() {

  var body = document.body.innerHTML;
  var page = document.getElementById("page").innerHTML;
  document.body.innerHTML = page;
  window.print();
  document.body.innerHTML = body;

}

function signout() {
  // alert("ok");

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4) {
      var response = request.responseText;
      // alert(response);
      if (response == "sign out success fully") {
        alert(response);
        window.location = "index.php";
      } else {
        alert(response);
      }
    }
  };

  request.open("POST", "signoutprocess.php", true);
  request.send();
}


function updateprofilepic() {
  // alert("ok");
  var iid = document.getElementById("profileimg");

  var f = new FormData();

  f.append("i", iid.files[0]);

  //alert(iid.value);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if ((request.readyState == 4) & (request.status == 200)) {
      var response = request.responseText;

      if (response == "success") {
        alert("success");
        window.location.reload();
      } else {
        alert("please select profile image");
      }
    }
  };

  request.open("POST", "profileimgupdate.php", true);
  request.send(f);
}


function updateProfile() {
  var name = document.getElementById("inputName");
  var mobile = document.getElementById("inputPhone");

  var f = new FormData();
  f.append("f", name.value);
  f.append("m", mobile.value);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if ((request.readyState == 4) & (request.status == 200)) {
      var response = request.responseText;
      alert(response);
    }
  };

  request.open("POST", "profiledetailsupdate.php", true);
  request.send(f);
}

function adminsignout() {
  // alert("ok");

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4) {
      var response = request.responseText;
      // alert(response);
      if (response == "sign out success fully") {
        alert(response);
        window.location = "adminlogin.php";
      } else {
        alert(response);
      }
    }
  };

  request.open("POST", "adminsignoutprocess.php", true);
  request.send();
}


function changestatus() {
  var username = document.getElementById("uname");

  var f = new FormData();
  f.append("u", username.value);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if ((request.readyState == 4) & (request.status == 200)) {
      var response = request.responseText;

      if (response == "deactive") {
        alert("deactive success");

      
      } else if (response == "active") {
        alert("active success");
       
      } else {
        alert(response);
      }
    }
  };
  request.open("POST", "changestatusprocess.php", true);
  request.send(f);
}

function changeorderstatus(){

  var username = document.getElementById("uname");

  var f = new FormData();
  f.append("u", username.value);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if ((request.readyState == 4) & (request.status == 200)) {
      var response = request.responseText;

      if (response == "complete") {
        alert("complete success");

      
      } else if (response == "pending") {
        alert("pending success");
       
      } else {
        alert(response);
      }
    }
  };
  request.open("POST", "changeorderstatusprocess.php", true);
  request.send(f);
    
}


function productmanage() {
  // alert("ok")

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if ((request.readyState == 4) & (request.status == 200)) {
      var response = request.responseText;

      document.getElementById("ptb").innerHTML.response;
      // alert(response);
    }
  };

  request.open("POST", "productmanagement.php", true);
  request.send();
}


function updateproduct(pid) {
  window.location.href = "updateproduct.php?product_id=" + pid;
}


function deleteproduc(pid){
  window.location.href = "deleteproduct.php?product_id=" + pid;
}


