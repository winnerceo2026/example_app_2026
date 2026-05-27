<h1>testcontroller create view</h1>
<!DOCTYPE html>
<html>
<head>
    <title>Simple Laravel Form</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
        }

        .container{
            width:400px;
            margin:50px auto;
            background:#fff;
            padding:20px;
            border-radius:8px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        input, textarea{
            width:100%;
            padding:10px;
            margin-top:10px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            width:100%;
            padding:10px;
            background:#007bff;
            color:white;
            border:none;
            border-radius:5px;
            margin-top:15px;
            cursor:pointer;
        }

        button:hover{
            background:#0056b3;
        }

        .success{
            color:green;
            text-align:center;
            margin-bottom:10px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Contact Form</h2>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form action="" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Enter Name" required>

        <input type="email" name="email" placeholder="Enter Email" required>

        <textarea name="message" rows="5" placeholder="Enter Message"></textarea>

        <button type="submit">Submit</button>
    </form>

</div>

</body>
</html>