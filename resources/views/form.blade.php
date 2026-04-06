<!DOCTYPE html>
<html>
<head>
    <title>AJAX Form</title>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
</head>

<body>

<h2>AJAX User Form</h2>

<p id="msg" style="color:green"></p>

<form id="userForm">
    @csrf

    <div>
        <label>Name</label>
        <input type="text" name="name" id="name">
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" id="email">
    </div>

    <div>
        <label>Password</label>
        <input type="password" name="password" id="password">
    </div>

    <button type="submit">Submit</button>
</form>

<script>
$(document).ready(function(){

    $('#userForm').submit(function(e){
        e.preventDefault(); // page reload stop

        let formData = {
            name: $('#name').val(),
            email: $('#email').val(),
            password: $('#password').val(),
            _token: $('input[name="_token"]').val()
        };

        $.ajax({
            url: "/store",
            type: "POST",
            data: formData,

            success: function(response){
                $('#msg').text("Data Stored Successfully ✅");

                // clear form
                $('#userForm')[0].reset();
            },

            error: function(xhr){
                let errors = xhr.responseJSON.errors;
                console.log(errors);

                alert("Validation error!");
            }
        });

    });

});
</script>

</body>
</html>