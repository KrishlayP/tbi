<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Mode</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            color: #333;
        }
        .container {
            text-align: center;
        }
        .container img {
            max-width: 150px; /* Adjust size of the symbol */
            margin-bottom: 20px; /* Space between image and heading */
        }
        .container h1 {
            font-size: 50px;
            margin-bottom: 20px;
            color: #333;
        }
        .container p {
            font-size: 20px;
            margin-bottom: 30px;
        }
        .container a {
            background-color: #1083d5;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        .container a:hover {
            background-color: #0c6ba6;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Add the symbol for server maintenance -->
        {{-- <img src="{{ asset('path_to_your_symbol_image.png') }}" alt="Server Maintenance Symbol"> --}}

        <h1>We’ll be back soon!</h1>
        <p>Sorry for the inconvenience but we’re performing some maintenance at the moment. We’ll be back online shortly!</p>
        <a href="{{ url('/') }}">Go to Home</a>
    </div>
</body>
</html>
