<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Jadwalkan Demo · AthenaKitchen</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Fraunces:opsz,SOFT,WONK,wght@9..144,0,1,600&family=Google+Sans+Flex:opsz,wght@6..144,100..900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg text-ink font-body antialiased selection:bg-primary-tint selection:text-ink">
    @include('partials.navbar')

    <main id="top" class="flex-1">
      <svg aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden" xmlns="http://www.w3.org/2000/svg">
        <symbol id="icon-circle-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m16 9-5.5 5.5L8 12"/></symbol>
        <symbol id="icon-message-circle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.992 16.342a2 2 0 0 1 .094 1.167l-1.065 3.29a1 1 0 0 0 1.236 1.168l3.413-.998a2 2 0 0 1 1.099.092 10 10 0 1 0-4.777-4.719"/></symbol>
        <symbol id="icon-mail" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></symbol>
      </svg>

      <!-- 1. Hero Section -->
      <section id="features" class="relative overflow-hidden pt-2xl pb-2xl" style="background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 85%);">
        <div aria-hidden="true" class="pointer-events-none absolute -top-2xl left-1/4 w-[320px] h-[320px] rounded-full" style="background: rgba(2,99,34,0.18); filter: blur(70px);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-xl right-1/4 w-[280px] h-[280px] rounded-full" style="background: rgba(11,138,62,0.16); filter: blur(70px);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-sm left-1/2 -translate-x-1/2 w-[360px] h-[180px] rounded-full" style="background: rgba(2,99,34,0.10); filter: blur(70px);"></div>

        <div class="relative max-w-[1008px] mx-auto px-lg flex flex-col items-start gap-md">
          <span data-component-id="chip-action" data-component-type="chip" data-component-variant="action" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">
            <span data-design-text-token="eyebrow">JADWALKAN DEMO</span>
          </span>

          <h1 data-design-text-token="display" class="font-display text-display-mobile lg:text-display text-ink text-balance max-w-3xl">
            Lihat <span class="text-primary">Athena Kitchen POS</span> Berjalan Langsung.
          </h1>

          <p data-design-text-token="body-lead" class="font-body text-body-lead text-ink-soft text-pretty max-w-prose">
            Temukan bagaimana Athena Kitchen POS menyederhanakan pesanan, menghubungkan dapur Anda, dan membantu Anda mengelola restoran dengan percaya diri.
          </p>

          <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty max-w-prose">
            Ceritakan sedikit tentang bisnis Anda, dan tim kami akan membantu memperlihatkan bagaimana Athena Kitchen POS dapat mendukung operasional sehari-hari.
          </p>
        </div>
      </section>

      <!-- 2. Demo Request Form + 3. What You'll Get + 4. Direct Contact -->
      <section class="pt-md pb-4xl bg-bg">
        <div class="max-w-[1008px] mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-2xl items-start">

          <!-- Left Column: Demo Request Form -->
          <div class="lg:col-span-7">
            <div class="rounded-xl border border-border-soft bg-bg-paper p-xl flex flex-col gap-lg shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-col gap-xs">
                <h2 data-design-text-token="title" class="font-title text-title text-ink">Mari Kenali Bisnis Anda.</h2>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">Ceritakan sedikit tentang restoran Anda agar kami dapat menyesuaikan sesi demo dengan kebutuhan operasional Anda.</p>
              </div>

              <form id="demo-form" class="flex flex-col gap-md">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                  <div class="flex flex-col gap-2xs">
                    <label for="full-name" data-design-text-token="body-small" class="font-body text-body-small text-ink">Nama Lengkap <span class="text-primary">*</span></label>
                    <input id="full-name" name="fullName" type="text" autocomplete="name" required placeholder="Nama lengkap Anda" class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink placeholder:text-text-muted focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                  </div>

                  <div class="flex flex-col gap-2xs">
                    <label for="work-email" data-design-text-token="body-small" class="font-body text-body-small text-ink">Email Kantor <span class="text-primary">*</span></label>
                    <input id="work-email" name="workEmail" type="email" autocomplete="email" required placeholder="anda@restoran.com" class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink placeholder:text-text-muted focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                  </div>

                  <div class="flex flex-col gap-2xs">
                    <label for="whatsapp-number" data-design-text-token="body-small" class="font-body text-body-small text-ink">Nomor WhatsApp <span class="text-primary">*</span></label>
                    <input id="whatsapp-number" name="whatsappNumber" type="tel" autocomplete="tel" required placeholder="+62 8xx xxxx xxxx" class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink placeholder:text-text-muted focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary tabular-nums">
                  </div>

                  <div class="flex flex-col gap-2xs">
                    <label for="business-name" data-design-text-token="body-small" class="font-body text-body-small text-ink">Nama Bisnis <span class="text-primary">*</span></label>
                    <input id="business-name" name="businessName" type="text" autocomplete="organization" required placeholder="Nama restoran atau kafe Anda" class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink placeholder:text-text-muted focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                  </div>

                  <div class="flex flex-col gap-2xs">
                    <label for="business-type" data-design-text-token="body-small" class="font-body text-body-small text-ink">Jenis Bisnis <span class="text-primary">*</span></label>
                    <select id="business-type" name="businessType" required class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                      <option value="" disabled selected>Pilih jenis bisnis</option>
                      <option value="restoran">Restoran</option>
                      <option value="kafe">Kafe & Kedai Kopi</option>
                      <option value="cepat-saji">Makanan Cepat Saji</option>
                      <option value="bakery">Toko Roti & Kue (Bakery)</option>
                      <option value="food-court">Food Court</option>
                      <option value="lainnya">Lainnya</option>
                    </select>
                  </div>

                  <div class="flex flex-col gap-2xs">
                    <label for="outlet-count" data-design-text-token="body-small" class="font-body text-body-small text-ink">Jumlah Outlet <span class="text-primary">*</span></label>
                    <select id="outlet-count" name="outletCount" required class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                      <option value="" disabled selected>Pilih jumlah outlet</option>
                      <option value="1">1 Outlet</option>
                      <option value="2-3">2–3 Outlet</option>
                      <option value="4-10">4–10 Outlet</option>
                      <option value="10+">Lebih dari 10 Outlet</option>
                    </select>
                  </div>
                </div>

                <div class="flex flex-col gap-2xs">
                  <label for="additional-info" data-design-text-token="body-small" class="font-body text-body-small text-ink">Informasi Tambahan <span class="text-text-muted">(opsional)</span></label>
                  <textarea id="additional-info" name="additionalInfo" rows="3" placeholder="Ada hal yang perlu kami ketahui? Misalnya alur dapur atau waktu demo yang nyaman..." class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink placeholder:text-text-muted focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"></textarea>
                </div>

                <div class="pt-xs flex flex-col gap-sm">
                  <button type="submit" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="w-full inline-flex items-center justify-center gap-xs h-2xl px-lg rounded-full bg-primary text-bg font-button text-button hover:bg-primary-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-150">
                    <span data-design-text-token="button">Jadwalkan Demo →</span>
                  </button>
                  <p data-design-text-token="caption" class="font-caption text-caption text-text-muted text-center">Informasi Anda hanya digunakan untuk menghubungi Anda terkait permintaan demo ini. Tanpa spam.</p>
                </div>

                <!-- WhatsApp handoff confirmation -->
                <div id="demo-success" hidden role="status" aria-live="polite" class="rounded-lg border border-primary bg-primary-tint p-md flex items-start gap-sm">
                  <svg class="lucide lucide-circle-check text-primary text-title shrink-0" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-circle-check"/></svg>
                  <div class="flex flex-col gap-2xs">
                    <span data-design-text-token="body" class="font-body text-body text-ink">Pesan WhatsApp sudah disiapkan.</span>
                    <span data-design-text-token="caption" class="font-caption text-caption text-ink-soft">Kirim pesan di WhatsApp untuk menyelesaikan permintaan demo Anda.</span>
                    <a id="demo-whatsapp-link" href="#" target="_blank" rel="noopener noreferrer" class="mt-2xs inline-flex w-fit items-center gap-xs font-button text-button text-primary underline underline-offset-4">Buka WhatsApp</a>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Right Column: What You'll Get + Direct Contact -->
          <div class="lg:col-span-5 flex flex-col gap-xl">
            <div class="flex flex-col gap-md">
              <div class="flex flex-col items-start gap-xs">
                <span data-design-text-token="eyebrow" class="inline-flex items-center px-sm py-2xs rounded-full bg-primary-tint text-primary font-eyebrow text-eyebrow uppercase">YANG AKAN ANDA DAPATKAN</span>
                <h2 data-design-text-token="title-pill" class="font-headline text-title-pill text-ink text-balance">Gambaran Lebih Dekat Cara Kerjanya.</h2>
                <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">Lihat bagaimana Athena Kitchen POS dapat menyatu dengan operasional harian restoran Anda.</p>
              </div>

              <div class="flex flex-col gap-sm pt-xs">
                <div class="p-md rounded-lg border border-border-soft bg-bg-subtle flex items-start gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                  <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums shrink-0">01</span>
                  <div class="flex flex-col gap-2xs"><h3 data-design-text-token="body" class="font-body text-body text-ink">Tur Produk Langsung</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">Jelajahi tampilan POS, proses pesanan, dan pengelolaan operasional melalui demonstrasi sistem.</p></div>
                </div>
                <div class="p-md rounded-lg border border-border-soft bg-bg-subtle flex items-start gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                  <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums shrink-0">02</span>
                  <div class="flex flex-col gap-2xs"><h3 data-design-text-token="body" class="font-body text-body text-ink">Demonstrasi Alur Kerja Dapur</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">Lihat bagaimana pesanan diterima, diproses di dapur, dan diperbarui statusnya.</p></div>
                </div>
                <div class="p-md rounded-lg border border-border-soft bg-bg-subtle flex items-start gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                  <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums shrink-0">03</span>
                  <div class="flex flex-col gap-2xs"><h3 data-design-text-token="body" class="font-body text-body text-ink">Diskusi Kebutuhan Bisnis</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">Diskusikan kebutuhan bisnis, jumlah outlet, dan tantangan operasional yang sedang dihadapi.</p></div>
                </div>
                <div class="p-md rounded-lg border border-border-soft bg-bg-subtle flex items-start gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                  <span data-design-text-token="data" class="px-sm py-2xs rounded-full bg-primary-tint text-primary font-data text-data tabular-nums shrink-0">04</span>
                  <div class="flex flex-col gap-2xs"><h3 data-design-text-token="body" class="font-body text-body text-ink">Rekomendasi Paket yang Tepat</h3><p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">Dapatkan rekomendasi solusi dan paket yang sesuai dengan kebutuhan bisnis.</p></div>
                </div>
              </div>
            </div>

            <div class="rounded-xl border border-border-soft bg-bg-cream p-lg flex flex-col gap-md shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
              <div class="flex flex-col items-start gap-xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-on-cream">BUTUH BANTUAN?</span>
                <h2 data-design-text-token="title" class="font-title text-title text-ink">Lebih Suka Berbicara Langsung?</h2>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-on-cream text-pretty">Punya pertanyaan sebelum menjadwalkan demo? Kami siap membantu.</p>
              </div>

              <div class="flex flex-col gap-sm pt-xs border-t border-dashed border-border-dashed">
                <a href="https://wa.me/6283176959545" target="_blank" rel="noopener noreferrer" class="p-sm rounded-lg border border-border-soft bg-bg-paper hover:bg-primary-tint transition-colors duration-150 flex items-center justify-between gap-sm">
                  <div class="flex items-center gap-sm min-w-0">
                    <span class="w-xl h-xl rounded-full bg-primary-tint text-primary inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-message-circle text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-message-circle"/></svg></span>
                    <div class="flex flex-col min-w-0"><span data-design-text-token="caption" class="font-caption text-caption text-text-muted">WhatsApp</span><span data-design-text-token="data" class="font-data text-data text-ink tabular-nums">+62 831-7695-9545</span></div>
                  </div>
                  <span data-design-text-token="button" class="font-button text-button text-primary shrink-0">Chat tim kami →</span>
                </a>

                <a href="mailto:codebasedigitalsolutions@gmail.com" class="p-sm rounded-lg border border-border-soft bg-bg-paper hover:bg-primary-tint transition-colors duration-150 flex items-center justify-between gap-sm">
                  <div class="flex items-center gap-sm min-w-0">
                    <span class="w-xl h-xl rounded-full bg-primary-tint text-primary inline-flex items-center justify-center shrink-0"><svg class="lucide lucide-mail text-body" width="1em" height="1em" aria-hidden="true" focusable="false"><use href="#icon-mail"/></svg></span>
                    <div class="flex flex-col min-w-0"><span data-design-text-token="caption" class="font-caption text-caption text-text-muted">Email</span><span data-design-text-token="data" class="font-data text-data text-ink truncate">codebasedigitalsolutions@gmail.com</span></div>
                  </div>
                  <span data-design-text-token="button" class="font-button text-button text-primary shrink-0">Kirim email →</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    @include('partials.footer')
</body>
</html>
