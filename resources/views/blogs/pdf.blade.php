<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $blog->title }}</title>
    <style>
        body {
            font-family: 'Georgia', serif;
            color: #3e3832;
            line-height: 1.7;
            padding: 40px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #bea892;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .title {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .meta {
            font-size: 12px;
            color: #7a7068;
            font-style: italic;
        }
        .content {
            text-align: justify;
            font-size: 14px;
        }
        .slug {
            font-family: 'Courier New', monospace;
            color: #bea892;
            font-size: 11px;
            text-align: center;
            margin-top: 5px;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 11px;
            color: #7a7068;
            border-top: 1px solid #cdd1bf;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ $blog->title }}</div>
        <div class="meta">
            Oleh {{ $blog->user->name ?? 'Anonim' }} &mdash; {{ $blog->created_at->format('d F Y') }}
        </div>
        <div class="slug">/{{ $blog->slug }}</div>
    </div>

    <div class="content">
        {!! nl2br(e($blog->description)) !!}
    </div>

    <div class="footer">
        ~ Diarsipkan dari The Chronicle ~<<br>
        {{ date('Y') }} &mdash; Cinta Aisyah Putri
    </div>
</body>
</html>