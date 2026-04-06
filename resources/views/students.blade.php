<!DOCTYPE html>
<html>
<head>
    <title>Students Data</title>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

<h2>Student Data (AJAX)</h2>

<button id="loadData">Load Data</button>

<table border="1" width="50%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody id="data"></tbody>
</table>

<script>
$(document).ready(function(){

    $('#loadData').click(function(){

        $.ajax({
            url: "/students-data",
            type: "GET",

            success: function(response){

                let html = "";

                response.forEach(function(student){

                    html += `
                        <tr>
                            <td>${student.id}</td>
                            <td>${student.name}</td>
                            <td>${student.email}</td>
                        </tr>
                    `;
                });

                $('#data').html(html);
            }
        });

    });

});
</script>

</body>
</html>