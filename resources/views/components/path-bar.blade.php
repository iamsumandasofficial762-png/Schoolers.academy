@props([
    'title' => 'Tests',
    'route' => 'main.tests',
])

<div class="tests-path-bar">
    <div class="container">
        <ul>
            <li><a href="{{ route('main.index') }}">Home</a></li>
            <li><a href="{{ route($route) }}">{{ $title }}</a></li>
        </ul>
    </div>
</div>
