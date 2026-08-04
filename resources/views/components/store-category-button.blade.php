@props([
    'categories' => collect(),
])

<x-store-offcanvas-menu :items="$categories" />
