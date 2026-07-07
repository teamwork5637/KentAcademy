<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Вход в кабинет</title>

<style>

body{
background:#021857;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
font-family:Arial,sans-serif;
margin:0;
}

.card{
width:400px;
background:white;
padding:40px;
border-radius:20px;
}

h2{
text-align:center;
margin-bottom:25px;
}

input{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ddd;
border-radius:10px;
}

button{
width:100%;
padding:12px;
background:#f5a623;
border:none;
border-radius:10px;
font-weight:bold;
cursor:pointer;
}

.error{
color:red;
margin-bottom:15px;
}

</style>

</head>

<body>

<div class="card">

<h2>Личный кабинет студента</h2>

@if ($errors->any())
<div class="error">
{{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('student.login.post') }}">
@csrf

<input type="email" name="email" placeholder="Email">

<input type="password" name="password" placeholder="Пароль">

<button type="submit">
Войти
</button>

</form>

</div>

</body>
</html>
