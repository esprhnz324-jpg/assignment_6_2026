<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Enrollment Page</title>
    <style>
        h1{
            font-size: 40px;
            text-align: center;
            background-color: black;
            color: white;
        }
        .card{
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        p{
            font-size: 30px;
        }
    </style>
</head>
<body>
    <h1> Course Enrollment Page </h1>

    <div class="card">
        <p> Course: {{ $course }} </p>
        <p> Year Level: {{ $year }} </p>
    </div>
</body>
</html>