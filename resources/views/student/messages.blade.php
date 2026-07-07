
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Чат с менеджером</title>

    <style>
        body{
            margin:0;
            font-family:Arial,sans-serif;
            background:#f5f5f5;
        }

        .container{
            max-width:800px;
            margin:20px auto;
            background:#fff;
            border-radius:12px;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
            overflow:hidden;
        }

        .header{
            background:#2563eb;
            color:white;
            padding:15px;
            font-size:20px;
            font-weight:bold;
        }

        .messages{
            height:500px;
            overflow-y:auto;
            padding:20px;
        }

        .manager{
            background:#ececec;
            padding:10px;
            border-radius:10px;
            margin-bottom:10px;
            width:fit-content;
            max-width:70%;
        }

        .student{
            background:#2563eb;
            color:white;
            padding:10px;
            border-radius:10px;
            margin-bottom:10px;
            margin-left:auto;
            width:fit-content;
            max-width:70%;
        }

        form{
            padding:15px;
            border-top:1px solid #ddd;
        }

        textarea{
            width:100%;
            height:80px;
            padding:10px;
            border-radius:8px;
        }

        button{
            margin-top:10px;
            background:#2563eb;
            color:white;
            border:none;
            padding:10px 20px;
            border-radius:8px;
            cursor:pointer;
        }
    </style>
</head>

<body>

<div class="container">

<div class="header">
💬 Чат с менеджером
</div>

<div class="messages">

@foreach($messages as $message)

<div class="{{ $message->is_manager ? 'manager' : 'student' }}">
{{ $message->message }}
<br><small>{{ $message->created_at }}</small>
</div>

@endforeach

</div>

<form method="POST" action="{{ route('student.messages.store') }}">
@csrf

<textarea name="message" required></textarea>

<button type="submit">
Отправить
</button>

</form>

</div>

</body>
</html>
