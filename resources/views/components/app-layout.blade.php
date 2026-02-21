<div class="min-h-screen bg-gray-100">

    <header class="bg-white shadow p-4">
        {{ $header ?? '' }}
    </header>

    <main class="py-6">
        {{ $slot }}
    </main>

</div>