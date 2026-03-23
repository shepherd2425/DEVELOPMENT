<!DOCTYPE html>
<html>
<head>
    <title>Amazon College Students</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-top: 30px;
        }

        #loadData {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        #loadData:hover {
            background-color: #2980b9;
        }

        table {
            width: 90%;
            margin: 0 auto 30px auto;
            border-collapse: collapse;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            background-color: white;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            background-color: #2c3e50;
            color: white;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #d6eaf8;
        }

        td[colspan] {
            text-align: center;
            font-style: italic;
            color: #7f8c8d;
        }
    </style>
</head>
<body>

<h2>Amazon College Student List</h2>

<button id="loadData">Load Students</button>

<table border="1" cellpadding="5" cellspacing="0" id="studentTable">
    <thead>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Program</th>
            <th>Gender</th>
            <th>Registration Number</th>
        </tr>
    </thead>
    <tbody>
    </tbody>
</table>

<script>
$(document).ready(function(){

    $("#loadData").click(function(){

        $.ajax({
            url: "get_student.php",
            type: "GET",
            dataType: "json",
            success: function(response){

                if(!response || response.length === 0){
                    $("#studentTable tbody").html("<tr><td colspan='5'>No students found.</td></tr>");
                    return;
                }

                let tableBody = "";

                $.each(response, function(index, student){
                    tableBody += "<tr>";
                    tableBody += "<td>" + student.first_name + "</td>";
                    tableBody += "<td>" + student.last_name + "</td>";
                    tableBody += "<td>" + student.program + "</td>";
                    tableBody += "<td>" + student.gender + "</td>";
                    tableBody += "<td>" + student.registration_number + "</td>";
                    tableBody += "</tr>";
                });

                $("#studentTable tbody").html(tableBody);
            },
            error: function(xhr, status, error){
                console.error("AJAX Error:", status, error);
                alert("Error loading data. Check console for details.");
            }
        });

    });

});
</script>

</body>
</html>