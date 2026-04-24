<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hingpit</title>
</head>
<style>
    body{
        align-items:center;
        justify-items:center;
        background-color: #edf5f7;
        font-family:'Roboto';

    }

    .id{
        justify-items:center;
        box-shadow: 0 4px 8px 0 rgba( 0, 0, 0 ,0.2);
        padding: 20px;
 
        margin-top:200px;
    }

    .name{
        font-weight:bold;
        font-size: 19px;
    }

    a{
        color: #f1f1f1;
        line: none;
        text-decoration: none;
        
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
</style>
<body>
    <div class="id">
        <h1>Student Information</h1>
        <p class="name">name: Marjun M. Hingpit</p>
        <p>course: BSIT</p>
        <p>year: 3rd Year</p>
        <p>section: A</p>

        <button class="button">
        <a href="{{route ('notes.index')}}">       Return</a>
            </button>
    </div>

</body>
</html>