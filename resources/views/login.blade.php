<!DOCTYPE html>
<html lang="en">
<head>
  <title>Login Page with API</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>

<div class="container">
<div class="row">
  <div class="col-sm-4"></div>
  <div class="col-sm-4">
    <h2>Login Form</h2>
    <form action="#" method="post">
      @csrf
      <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" class="form-control" id="email" placeholder="Enter email" name="email">
      </div>
      <div class="form-group">
        <label for="pwd">Password:</label>
        <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pswd">
      </div>
      <button type="submit" class="btn btn-default" id="submitBtn">Submit</button>
    </form>
  </div>
  <div class="col-sm-4"></div>
</div>

</div>
<script>
$(document).ready(function(){
  $("#submitBtn").click(function(event){
    event.preventDefault(); // Prevent the default form submission
    var email = $("#email").val();
    var password = $("#pwd").val();
    alert("Email: " + email + "\nPassword: " + password);

    $.ajax({
      url: '/api/login', // Change this to your actual login endpoint
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify({ email: email, password: password }),
      success: function(response) {
        localStorage.setItem("token", response.token);

        window.location.href ="/allposts";
      },
      error: function(xhr, status, error) {
        alert("Login failed: " + xhr.responseText);
        // Handle login failure (e.g., show error message)
      }
    });
  });
});
</script>
</body>
</html>
