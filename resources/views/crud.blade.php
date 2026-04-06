<!DOCTYPE html>
<html>
<head>
    <title>Students Data</title>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

<div style="display:flex; gap:30px; padding:30px; font-family:Arial; align-items:stretch;">

    <!-- LEFT: FORM -->
    <div style="width:30%; padding:25px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); background:#f9f9f9;">

        <h2 style="text-align:center; margin-bottom:20px;">Student Form</h2>

        <p id="msg" style="color:green; text-align:center;"></p>

        <form id="userForm">
            @csrf

            <input type="hidden" id="id">

            <div style="margin-bottom:15px;">
                <label>Name</label>
                <input type="text" id="name" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
            </div>

            <div style="margin-bottom:15px;">
                <label>Email</label>
                <input type="email" id="email" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
            </div>

            <button type="submit"
                style="width:100%; padding:12px; background:linear-gradient(45deg,#007bff,#0056b3); color:white; border:none; border-radius:6px; cursor:pointer;">
                Submit / Update
            </button>
        </form>
    </div>


    <!-- RIGHT: TABLE -->
    <div style="width:70%; padding:20px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); background:#fff;">

        <h2 style="text-align:center; margin-bottom:20px;">Student Data</h2>

        <table style="width:100%; border-collapse:collapse;">
            
            <thead style="background:linear-gradient(45deg,#007bff,#0056b3); color:white;">
                <tr>
                    <th style="padding:12px;">Sr No.</th>
                    <th style="padding:12px;">Name</th>
                    <th style="padding:12px;">Email</th>
                    <th style="padding:12px;">Action</th>
                </tr>
            </thead>

            <tbody id="data"></tbody>

        </table>
    </div>

</div>


<script>
$(document).ready(function(){

    loadData();

    // ✅ INSERT + UPDATE
    $('#userForm').submit(function(e){
        e.preventDefault();

        let id = $('#id').val();

        let formData = {
            id: id,
            name: $('#name').val(),
            email: $('#email').val(),
            _token: $('input[name="_token"]').val()
        };

        let url = id ? "/update" : "/store";

        $.ajax({
            url: url,
            type: "POST",
            data: formData,

            success: function(response){
                $('#msg').text(response.message);

                $('#userForm')[0].reset();
                $('#id').val("");

                loadData();
            },

            error: function(xhr){
                let errors = xhr.responseJSON?.errors;

                if(errors){
                    let msg = "";
                    $.each(errors, function(k,v){
                        msg += v[0] + "\n";
                    });
                    alert(msg);
                }
            }
        });
    });

});


// ✅ LOAD DATA
function loadData(){
    $.ajax({
        url: "/students-data",
        type: "GET",

        success: function(response){

            let html = "";

            response.forEach(function(student, index){

                html += `
                <tr id="row_${student.id}" 
                    style="border-bottom:1px solid #eee; transition:0.2s;"
                    onmouseover="this.style.background='#f5f5f5'"
                    onmouseout="this.style.background='white'">

                    <td style="padding:10px; font-weight:bold;">
                        ${index + 1}
                    </td>

                    <td style="padding:10px;">
                        ${student.name}
                    </td>

                    <td style="padding:10px;">
                        ${student.email}
                    </td>

                    <td style="padding:10px; text-align:center;">
                        
                        <button onclick="editUser(${student.id}, '${student.name}', '${student.email}')"
                            style="background:#28a745; color:white; border:none; padding:6px 12px; border-radius:5px; margin-right:5px; cursor:pointer;">
                            Edit
                        </button>

                        <button onclick="del(${student.id})"
                            style="background:#dc3545; color:white; border:none; padding:6px 12px; border-radius:5px; cursor:pointer;">
                            Delete
                        </button>

                    </td>
                </tr>`;
            });

            $('#data').html(html);
        }
    });
}


// ✅ EDIT
function editUser(id, name, email){
    $('#id').val(id);
    $('#name').val(name);
    $('#email').val(email);
}

 function  del (id ){
    if(!confirm("Are you sure you want to delete this record?")) return;

    $.ajax({
         url : "/delete",
         type:"POST",
         data:{
            id:id,
            _token:"{{ csrf_token() }}"
          },
          success:function(response){
            alert(response.message);
            $('#row_'+id).remove();
          }
    })
 }
r
</script>

</body>
</html>