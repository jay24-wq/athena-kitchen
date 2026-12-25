<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Daftar Penawaran · AthenaKitchen</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Fraunces:opsz,SOFT,WONK,wght@9..144,0,1,600&family=Google+Sans+Flex:opsz,wght@6..144,100..900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-open-quote-drawer="true" class="bg-bg text-ink font-body antialiased selection:bg-primary-tint selection:text-ink">
    @include('partials.navbar')

    <main id="top" class="flex min-h-[calc(100dvh-72px)] items-start justify-center bg-bg-subtle px-lg py-3xl">
        <div class="flex w-full max-w-[760px] flex-col items-start gap-sm rounded-xl border border-border-soft bg-bg-paper p-xl">
            <h1 data-design-text-token="title" class="font-title text-title text-ink">Daftar Penawaran Anda</h1>
            <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Pilih perangkat dari katalog untuk menyusunnya menjadi satu permintaan penawaran.</p>
            <a href="{{ route('hardware') }}#katalog-perangkat" class="inline-flex h-2xl items-center justify-center rounded-full bg-primary px-lg font-button text-button text-bg transition-colors hover:bg-primary-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">Buka katalog perangkat</a>
        </div>
    </main>

    @include('partials.footer')
</body>
</html>
