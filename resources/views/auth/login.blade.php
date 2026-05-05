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
        height: 470px;
 
        margin-top:100px;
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

    .glass-card{
        background-color: rgba(0, 109, 22, 0.2);
        border-radius: 10px;
        padding: 14px;
        width:90%;
        margin-bottom: 12px;
        color: #000000;
    }

    .button:hover{
        background-color: #0a7524;
        transform: scale(1.05);
        cursor: pointer;
    }

</style>
<body>
    
    <div class="id">
        
        <form method="POST" action="{{route('login')}}">
	@csrf
    <div class= form>
        <div class="glass-card shadow-lg">
                <div class="card-body text-center" id="weather">
                @if(isset($weather))
                    <h5>{{ $weather['city'] }}</h5>
                    <div style="font-size: 1.8rem; font-weight: bold;">
                        {{ $weather['temp'] }}°C
                    </div>
                    <div style="text-transform: capitalize;">
                        {{ $weather['description'] }}
                    </div>
                @else
                <div>Loading weather...</div>
                @endif
            </div>
        </div>
        <h1>Login</h1>
        @if ($errors->any())
            <div style="color: red; margin-bottom: 10px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="input-wrapper">
        <i class="fa fa-envelope"></i>
        <input type="email" class="textfields" name="email" placeholder="Email" value="{{ old('email') }}" required>
    </div>

    <div class="input-wrapper">
        <i class="fa fa-lock"></i>
        <input type="password" class="textfields" name="password" placeholder="Password" required>
    </div>
        <button type="submit" class="button">Login</button>

        <div class="link"> Don't have an account? <a href="{{route('register')}}">Register here</a></div>
    </div>
    </div>

    <script>
    async function loadWeather() {
        try {
            const res = await fetch('/weather');
            const data = await res.json();

            document.getElementById('weather').innerHTML =
            `<h5>${data.name}</h5>
            <div style="font-size:1.8rem;font-weight:bold;">
            ${data.main.temp}°C
            </div>
            <div style="text-transform: capitalize;">
            ${data.weather[0].description}
            </div>
            `;
        } catch (error) {
            console.error("Weather load failed", error);
        }
    }

    loadWeather();
    setInterval(loadWeather, 60000);
    </script>

</body>
</html>
