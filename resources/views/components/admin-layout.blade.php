@props(['title' => 'Panel Admin', 'header' => null])

@include('admin.layout', [
    'title' => $title,
    'header' => $header,
    'slot' => $slot,
])
