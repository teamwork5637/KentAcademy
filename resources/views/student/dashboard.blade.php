<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Личный кабинет</title>

<form method="POST"
      action="{{ route('student.logout') }}">
@csrf

<button type="submit">
Выйти
</button>

</form>

<style>

body{
    background:#021857;
    color:white;
    font-family:Arial,sans-serif;
    margin:0;
    padding:30px;
}

.container{
    max-width:1000px;
    margin:auto;
}

.header{
    margin-bottom:30px;
}

.grid{
    display:grid;
    gap:20px;
}

.card{
    background:rgba(255,255,255,.06);
    border:1px solid rgba(255,255,255,.08);
    backdrop-filter:blur(15px);
    border-radius:20px;
    padding:25px;
}

.status{
    display:inline-block;
    padding:8px 16px;
    border-radius:999px;
    background:#f5a623;
    color:#021857;
    font-weight:700;
}

h1,h2,h3{
    margin-top:0;
}

.status-uploaded{
    background:#6c757d;
    color:white;
}

.status-review{
    background:#f5a623;
    color:#021857;
}

.status-fix{
    background:#dc3545;
    color:white;
}

.status-ready{
    background:#0d6efd;
    color:white;
}

.status-submitted{
    background:#17a2b8;
    color:white;
}

.status-waiting{
    background:#6f42c1;
    color:white;
}

.status-success{
    background:#28a745;
    color:white;
}

.status-rejected{
    background:#7a0000;
    color:white;
}

</style>

</head>
<body>

<div class="container">

<div class="header">
    <h1>Личный кабинет студента</h1>
</div>

<div style="margin:20px 0;">

    <a href="#student-chat"
       style="
            background:#2563eb;
            color:white;
            text-decoration:none;
            padding:10px 18px;
            border-radius:8px;
            font-weight:bold;
            display:inline-block;
       ">
        <span style="display:flex;align-items:center;gap:8px;">
    <span>💬 Сообщения</span>

    @if($student->unreadMessages()->count())
        <span style="
            background:#ef4444;
            color:white;
            border-radius:999px;
            min-width:22px;
            height:22px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:12px;
            font-weight:bold;
            padding:0 6px;
        ">
            {{ $student->unreadMessages()->count() }}
        </span>
    @endif
</span>

    </a>

</div>

<div class="grid">


<div class="card">
    <h2>{{ $student->full_name }}</h2>
    <p>Email: {{ $student->email }}</p>
    <p>Телефон: {{ $student->phone }}</p>
</div>

<div class="card">
    <h3>Информация о поступлении</h3>

    <p><strong>Университет:</strong> {{ $student->university }}</p>

    <p>
        <strong>Статус:</strong>
<span class="status

@if($student->status == 'Документы загружены')
status-uploaded

@elseif($student->status == 'На проверке менеджером')
status-review

@elseif($student->status == 'Требуются исправления')
status-fix

@elseif($student->status == 'Документы приняты')
status-ready

@elseif($student->status == 'Подано в университет')
status-submitted

@elseif($student->status == 'Ожидание решения')
status-waiting

@elseif($student->status == 'Зачислен')
status-success

@elseif($student->status == 'Отказ')
status-rejected

@endif

">
{{ $student->status }}
</span>
    </p>
</div>

<div class="card" style="margin-top:20px;">
    <h3>Прогресс поступления</h3>

    <div style="line-height: 2;">
        @php
$steps = [
    'Ожидается загрузка документов',
    'Документы загружены',
    'На проверке менеджером',
    'Документы приняты',
    'Подано в университет',
    'Ожидание решения',
                'Зачислен'
            ];

            $currentIndex = array_search($student->status, $steps);
        @endphp

        @foreach($steps as $index => $step)

            @if($index < $currentIndex)
                <div style="color:green;">✓ {{ $step }}</div>

            @elseif($index == $currentIndex)
                <div style="color:orange;font-weight:bold;">
                    ➜ {{ $step }}
                </div>

            @else
                <div style="color:#999;">
                    ○ {{ $step }}
                </div>
            @endif

        @endforeach
    </div>
</div>

@if($student->manager_comment)

<div class="card">

<h3>Сообщение от Kent Academy</h3>

<p>
{{ $student->manager_comment }}
</p>

</div>

@endif

<div class="card">
    <h3>Документы</h3>

    <form method="POST"
          action="{{ route('student.upload.document') }}"
          enctype="multipart/form-data">

        @csrf

        <input type="file"
               name="document"
               required>

        <br><br>

        <button type="submit">
            Загрузить документ
        </button>

    </form>

    @if ($errors->has('document'))
        <p style="color:red">
            {{ $errors->first('document') }}
        </p>
    @endif

    @if (session('success'))
        <p style="color:lime">
            {{ session('success') }}
        </p>
    @endif
</div>

@if($student->studentDocuments->count())

<h4>Загруженные документы</h4>

<table style="
width:100%;
border-collapse:collapse;
margin-top:15px;
">

@foreach($student->studentDocuments as $document)

<tr style="border-bottom:1px solid rgba(255,255,255,.15);">

<td style="padding:12px;">

{{ $document->file_name }}

</td>

<td style="width:120px;padding:12px;">

<a href="{{ route('student.document', $document->id) }}"
   target="_blank"
   style="
   background:#2d7ef7;
   color:white;
   text-decoration:none;
   padding:8px 14px;
   border-radius:8px;
   display:inline-block;
">

Открыть

</a>

</td>

<td style="width:120px;padding:12px;">

<form method="POST"
      action="{{ route('student.delete.document', $document->id) }}">

@csrf

<button
type="submit"
onclick="return confirm('Удалить документ?')"
style="
background:#dc3545;
color:white;
border:none;
padding:8px 14px;
border-radius:8px;
cursor:pointer;
">

Удалить

</button>

</form>

</td>

</tr>

@endforeach

</table>

@endif

<div id="student-chat">

    <livewire:student-chat :student="$student" />

</div>

</div>

</div>

</body>
</html>
