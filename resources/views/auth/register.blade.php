<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Hingpit</title>
</head>
<style>
    body{
        align-items:center;
        justify-items:center;
        background-color: #edf5f7;
        font-family:'Roboto', 'sans serif';

    }

    .form{
        justify-items:center;
        box-shadow: 0 4px 8px 0 rgba( 0, 0, 0 ,0.2);
        padding: 20px;

        border-radius: 10px;

        width: 320px;
        height: 450px;
 
        margin-top:200px;
    }

   .textfields{
        display: flex;
        flex-direction: column;
        margin: 10px;
        width: 250px;
        height: 30px;

        padding:5px;

        border-radius: 10px;

        background-color: #edf5f7;
   }

    .link{
        
        line: none;
        text-decoration: none;

        margin-top: 15px;
        font-size: 14px;

        padding: 5px;
        
    }

    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-wrapper i {
        position: absolute;
        left: 25px;
        color: #999;
    }

    .input-wrapper input {
        padding-left: 35px;
    }

    .button{
        align-self: center;
        justify-content: center;
        align-content: center;
        display:flex;

        margin-top:25px;
        padding: 6px;
        background-color: #00530e;
        border-radius:10px;

        height: 30px;
        width: 100px;

        font-size: 16px;
        color: #f1f1f1;
    }

    .button:hover{
        background-color: #0a7524;
        transform: scale(1.05);
        cursor: pointer;
    }

</style>
<body>
    <div class="id">
        <form method="POST" action="{{route('register.store')}}">
	@csrf
    <div class= form>
        <h1>Register</h1>
        <div class="input-wrapper">
        <i class="fa fa-user"></i>
        <input type="text" class="textfields" name="name" placeholder="Name" required>
    </div>
    <div class="input-wrapper">
        <i class="fa fa-envelope"></i>
        <input type="email" class="textfields" name="email" placeholder="Email" required>
    </div>
    <div class="input-wrapper">
        <i class="fa fa-lock"></i>
        <input type="password" class="textfields" name="password" placeholder="Password" required>
    </div>
    <div class="input-wrapper">
        <i class="fa fa-key"></i>
        <input type="text" class="textfields" name="admin_key" placeholder="Enter admin key if you have one">
    </div>
        <button type="submit" class="button">Register</button>

        <div class="link">Already have an account? <a href="{{route('login')}}">Login here</a></div>
    </div>
    </div>

</body>
</html>