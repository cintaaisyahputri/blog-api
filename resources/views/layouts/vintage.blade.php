<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Vintage Blog')</title>
    <style>
        :root {
            --ash-grey: #cdd1bf;
            --beige: #e8ead9;
            --ivory: #faf9ec;
            --old-lace: #f3edde;
            --khaki-beige: #bea892;
            --text-dark: #3e3832;
            --text-muted: #7a7068;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            background-color: var(--ivory);
            color: var(--text-dark);
            line-height: 1.7;
            background-image: radial-gradient(circle at 20% 50%, rgba(190,168,146,0.08) 0%, transparent 50%);
        }

        /* Navbar */
        .vintage-nav {
            background-color: var(--old-lace);
            border-bottom: 3px double var(--khaki-beige);
            padding: 1.2rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--text-dark);
            text-decoration: none;
            letter-spacing: 1px;
        }

        .brand span {
            color: var(--khaki-beige);
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            margin-left: 2rem;
            font-size: 0.95rem;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--text-dark);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--khaki-beige);
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Container */
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        /* Typography */
        h1, h2, h3 {
            font-weight: normal;
            letter-spacing: -0.5px;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 2rem;
            border-bottom: 1px solid var(--ash-grey);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 0.6rem 1.2rem;
            border: 1px solid var(--khaki-beige);
            background: var(--beige);
            color: var(--text-dark);
            text-decoration: none;
            font-family: inherit;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn:hover {
            background: var(--khaki-beige);
            color: var(--ivory);
        }

        .btn-dark {
            background: var(--text-dark);
            color: var(--ivory);
            border-color: var(--text-dark);
        }

        .btn-danger {
            background: #8b4513;
            color: var(--ivory);
            border-color: #8b4513;
        }

        /* Cards */
        .vintage-card {
            background: var(--old-lace);
            border: 1px solid var(--ash-grey);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .vintage-card::before {
            content: '';
            position: absolute;
            top: 4px;
            left: 4px;
            right: 4px;
            bottom: 4px;
            border: 1px solid rgba(190,168,146,0.3);
            pointer-events: none;
        }

        .card-title {
            font-size: 1.3rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .card-meta {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-style: italic;
            margin-bottom: 1rem;
            border-bottom: 1px dashed var(--ash-grey);
            padding-bottom: 0.5rem;
        }

        /* Form */
        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.75rem;
        }

        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid var(--ash-grey);
            background: var(--ivory);
            font-family: inherit;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: var(--khaki-beige);
            background: var(--old-lace);
        }

        textarea {
            min-height: 200px;
            resize: vertical;
        }

        /* Alert */
        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid var(--ash-grey);
            background: var(--beige);
        }

        .alert-error {
            border-color: #8b4513;
            background: rgba(139,69,19,0.08);
        }

        /* Footer */
        .vintage-footer {
            text-align: center;
            padding: 2rem;
            border-top: 3px double var(--khaki-beige);
            margin-top: 3rem;
            color: var(--text-muted);
            font-size: 0.85rem;
            font-style: italic;
        }

        /* Utilities */
        .text-right {
            text-align: right;
        }

        .mb-2 {
            margin-bottom: 1rem;
        }

        .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .slug-text {
            font-family: 'Courier New', monospace;
            font-size: 0.8rem;
            color: var(--khaki-beige);
        }

        img.preview {
            max-width: 100%;
            border: 4px solid var(--old-lace);
            outline: 1px solid var(--ash-grey);
            margin-top: 1rem;
        }
        
        /* Dark Mode Override */
[data-theme="dark"] {
    --ivory: #1c1515;
    --old-lace: #2a1f1f;
    --beige: #3e2e2e;
    --ash-grey: #5a0303;
    --khaki-beige: #bea892;
    --text-dark: #f5f0eb;
    --text-muted: #a89f91;
}

[data-theme="dark"] .btn-dark {
    background: var(--beige);
    color: var(--text-dark);
    border-color: var(--ash-grey);
}

[data-theme="dark"] .alert {
    background: var(--beige);
    border-color: var(--ash-grey);
}

[data-theme="dark"] .alert-error {
    background: rgba(112, 12, 12, 0.15);
    border-color: #700c0c;
}

[data-theme="dark"] input,
[data-theme="dark"] textarea,
[data-theme="dark"] input[type="file"] {
    background: var(--ivory);
    color: var(--text-dark);
    border-color: var(--ash-grey);
}

[data-theme="dark"] input:focus,
[data-theme="dark"] textarea:focus {
    background: var(--old-lace);
    border-color: var(--khaki-beige);
}
    </style>
</head>
<script>
    (function() {
        const html = document.documentElement;
        const saved = localStorage.getItem('theme') || 'light';
        html.setAttribute('data-theme', saved);
        
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('theme-toggle');
            if (!btn) return;
            
            const updateIcon = () => {
                btn.textContent = html.getAttribute('data-theme') === 'dark' ? '☀️' : '🌙';
            };
            updateIcon();
            
            btn.addEventListener('click', function() {
                const current = html.getAttribute('data-theme');
                const next = current === 'dark' ? 'light' : 'dark';
                html.setAttribute('data-theme', next);
                localStorage.setItem('theme', next);
                updateIcon();
            });
        });
    })();
    </script>
<body>

    @include('partials._navbar')

    <main class="container">
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin-left: 1.2rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @include('partials._footer')

</body>

</html>