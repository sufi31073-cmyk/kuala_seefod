@extends('layouts.frontend')

@section('title', 'Reservasi Meja — Kuala Seafood')
@section('meta_description', 'Pesan meja makan Anda secara online di Kuala Seafood Restoran untuk santapan istimewa bersama keluarga.')

@push('styles')
<style>
  .res-container {
    max-width: 1080px;
    margin: 0 auto;
  }

  .res-card {
    background: var(--color-surface);
    border: 1px solid var(--color-neutral-200);
    border-radius: var(--radius-2xl);
    padding: var(--space-8);
    box-shadow: var(--shadow-md);
  }

  .res-grid-step1 {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--space-6);
  }
  @media (min-width: 768px) {
    .res-grid-step1 {
      grid-template-columns: repeat(3, 1fr);
    }
  }

  .res-grid-step2 {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--space-8);
    align-items: start;
  }
  @media (min-width: 1024px) {
    .res-grid-step2 {
      grid-template-columns: 1fr 340px;
    }
  }

  .res-input {
    width: 100%;
    background: var(--color-bg-section);
    border: 1.5px solid var(--color-neutral-200);
    border-radius: var(--radius-lg);
    padding: 12px 16px;
    font-family: var(--font-body);
    font-size: var(--text-sm);
    color: var(--color-neutral-900);
    outline: none;
    transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
  }
  .res-input:focus {
    border-color: var(--color-primary);
    box-shadow: 0 0 0 4px var(--color-primary-glow);
    background: var(--color-white);
  }

  .table-option-card {
    border: 1.5px solid var(--color-neutral-200);
    border-radius: var(--radius-xl);
    padding: var(--space-4);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    cursor: pointer;
    transition: all var(--transition-fast);
    position: relative;
    background: var(--color-surface);
  }
  .table-option-card:hover {
    border-color: var(--color-primary);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
  }
  .table-option-card.selected {
    border-color: var(--color-primary);
    background: var(--color-primary-light);
  }
</style>
@endpush

@section('content')
  <section class="section" style="padding-top: var(--space-8); padding-bottom: var(--space-16);">
    <div class="res-container">

      <!-- Page Header -->
      <div class="section-header" style="margin-bottom: var(--space-8); text-align: center;">
        <span style="font-size: 11px; font-weight: var(--fw-bold); color: var(--color-primary); text-transform: uppercase; letter-spacing: 0.1em; background: var(--color-primary-light); padding: 4px 12px; border-radius: var(--radius-full); display: inline-block; margin-bottom: 8px;">
          Layanan Online Booking
        </span>
        <h1 class="section-title" style="font-size: var(--text-3xl);">Reservasi Meja Restoran</h1>
        <p style="font-size: var(--text-sm); color: var(--color-neutral-500); margin-top: 4px;">
          Pesan meja makan Anda terlebih dahulu untuk jamuan istimewa di Kuala Seafood
        </p>
      </div>

      @if(!$searched)
        <!-- STEP 1: Search Form -->
        <div class="res-card">
          <h2 style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-neutral-900); text-transform: uppercase; letter-spacing: 0.1em; border-bottom: 1px solid var(--color-neutral-100); padding-bottom: var(--space-3); margin-top: 0; margin-bottom: var(--space-6);">
            Langkah 1: Pilih Jadwal & Jam Kedatangan
          </h2>

          <form action="/reservation" method="GET">
            <div class="res-grid-step1">
              <div>
                <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-600); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 6px;">
                  Tanggal Kunjungan
                </label>
                <input type="date" name="reservation_date" min="{{ date('Y-m-d') }}" required class="res-input" />
              </div>

              <div>
                <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-600); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 6px;">
                  Jam Datang
                </label>
                <input type="time" name="reservation_time" required class="res-input" />
              </div>

              <div>
                <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-600); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 6px;">
                  Jumlah Tamu (Orang)
                </label>
                <input type="number" name="guest_count" min="1" required placeholder="Contoh: 4" class="res-input" />
              </div>
            </div>

            <div style="margin-top: var(--space-6);">
              <button type="submit" class="btn btn--primary btn--lg" style="width: 100%; border-radius: var(--radius-xl); cursor: pointer; text-transform: uppercase;">
                Cari Meja Makan Kosong →
              </button>
            </div>
          </form>
        </div>
      @else
        <!-- STEP 2: Table Selection & Registration -->
        <div class="res-grid-step2">

          <!-- Left Column -->
          <div class="res-card">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--color-neutral-100); padding-bottom: var(--space-3); margin-bottom: var(--space-5);">
              <h2 style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-neutral-900); text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">
                Langkah 2: Pilih Nomor Meja
              </h2>
              <a href="/reservation" style="font-size: var(--text-xs); color: var(--color-primary); font-weight: var(--fw-bold); text-decoration: none; text-transform: uppercase;">
                ↺ Ganti Jadwal
              </a>
            </div>

            <div style="background: var(--color-primary-light); border: 1px solid rgba(232, 84, 26, 0.2); border-radius: var(--radius-lg); padding: var(--space-4); margin-bottom: var(--space-6); font-size: var(--text-xs); color: var(--color-primary-dark); line-height: var(--lh-relaxed);">
              Menampilkan meja kosong untuk tanggal <strong>{{ date('d M Y', strtotime($date)) }}</strong> pukul <strong>{{ $time }} WIB</strong> (Kapasitas &ge; <strong>{{ $guests }} Orang</strong>).
            </div>

            <form action="/reservation/store" method="POST" id="bookingForm">
              @csrf
              <input type="hidden" name="reservation_date" value="{{ $date }}">
              <input type="hidden" name="reservation_time" value="{{ $time }}">
              <input type="hidden" name="guest_count" value="{{ $guests }}">

              <!-- Grid Meja -->
              <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: var(--space-4); margin-bottom: var(--space-6);">
                @forelse($availableTables as $table)
                  @php
                    $tNum = Str::startsWith($table->table_number, 'Meja') ? $table->table_number : 'Meja ' . $table->table_number;
                  @endphp
                  <label class="table-option-card">
                    <input type="radio" name="table_id" value="{{ $table->id }}" required style="position: absolute; opacity: 0;" class="radio-table" />
                    <div style="width: 36px; height: 36px; border-radius: var(--radius-lg); background: var(--color-bg-section); display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                      <svg viewBox="0 0 24 24" width="18" height="18" stroke="var(--color-primary)" fill="none" stroke-width="2"><path d="M3 2l2 18h14l2-18H3z"/><path d="M8 2v3"/><path d="M16 2v3"/></svg>
                    </div>
                    <span style="font-family: var(--font-heading); font-size: var(--text-sm); font-weight: var(--fw-bold); color: var(--color-neutral-900);">
                      {{ $tNum }}
                    </span>
                    <span style="font-size: 10px; color: var(--color-neutral-500); margin-top: 2px;">
                      {{ $table->capacity }} Kursi
                    </span>
                    <span style="font-size: 9px; font-weight: var(--fw-bold); background: var(--color-bg-section); color: var(--color-neutral-700); padding: 2px 8px; border-radius: var(--radius-full); margin-top: 6px;">
                      {{ $table->location ?? 'Lantai 1 Utama' }}
                    </span>
                  </label>
                @empty
                  <div style="grid-column: 1 / -1; text-align: center; padding: var(--space-10) 0; color: var(--color-neutral-500);">
                    <p style="font-size: var(--text-sm); font-weight: var(--fw-bold); color: var(--color-neutral-900);">Maaf, Tidak Ada Meja Kosong</p>
                    <p style="font-size: var(--text-xs); margin-top: 4px;">Seluruh meja untuk {{ $guests }} orang pada jam tersebut telah dipesan. Silakan ganti jam atau tanggal lain.</p>
                  </div>
                @endforelse
              </div>

              <!-- Customer Info Block -->
              @if($availableTables->isNotEmpty())
                <div style="border-top: 1px solid var(--color-neutral-100); padding-top: var(--space-6);">
                  <h3 style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-neutral-900); text-transform: uppercase; letter-spacing: 0.1em; margin-top: 0; margin-bottom: var(--space-4);">
                    Langkah 3: Form Data Pemesan
                  </h3>

                  @guest
                    <div style="background: var(--color-bg-section); border: 1px solid var(--color-neutral-200); border-radius: var(--radius-lg); padding: var(--space-5); text-align: center; font-size: var(--text-xs);">
                      Silakan <a href="/login" style="color: var(--color-primary); font-weight: var(--fw-bold); text-decoration: none;">Masuk Akun</a> atau <a href="/register" style="color: var(--color-primary); font-weight: var(--fw-bold); text-decoration: none;">Daftar Akun Baru</a> untuk menyelesaikan reservasi.
                    </div>
                  @else
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4);">
                      <div>
                        <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-500); text-transform: uppercase; margin-bottom: 4px;">Nama Pemesan</label>
                        <input type="text" value="{{ $user->name }}" readonly style="width: 100%; background: var(--color-bg-section); border: 1px solid var(--color-neutral-200); border-radius: var(--radius-lg); padding: 10px 14px; font-size: var(--text-xs); color: var(--color-neutral-600); outline: none; cursor: not-allowed;" />
                      </div>

                      <div>
                        <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-500); text-transform: uppercase; margin-bottom: 4px;">Nomor WhatsApp</label>
                        <input type="text" value="{{ $user->phone }}" readonly style="width: 100%; background: var(--color-bg-section); border: 1px solid var(--color-neutral-200); border-radius: var(--radius-lg); padding: 10px 14px; font-size: var(--text-xs); color: var(--color-neutral-600); outline: none; cursor: not-allowed;" />
                      </div>

                      <div style="grid-column: 1 / -1;">
                        <label style="display: block; font-size: 10px; font-weight: var(--fw-bold); color: var(--color-neutral-500); text-transform: uppercase; margin-bottom: 4px;">Catatan Khusus (Opsional)</label>
                        <textarea name="notes" rows="3" placeholder="Contoh: Meja dekat jendela, siapkan kursi bayi (baby chair)..." class="res-input" style="resize: none;"></textarea>
                      </div>
                    </div>

                    <button type="submit" class="btn btn--primary btn--lg" style="width: 100%; margin-top: var(--space-6); border-radius: var(--radius-xl); cursor: pointer; text-transform: uppercase;">
                      Selesaikan Reservasi Meja →
                    </button>
                  @endguest
                </div>
              @endif
            </form>
          </div>

          <!-- Right Column Summary -->
          <div class="res-card" style="position: sticky; top: 6rem;">
            <h2 style="font-family: var(--font-heading); font-size: var(--text-xs); font-weight: var(--fw-bold); color: var(--color-neutral-900); text-transform: uppercase; letter-spacing: 0.1em; border-bottom: 1px solid var(--color-neutral-100); padding-bottom: var(--space-3); margin-top: 0; margin-bottom: var(--space-4);">
              Ringkasan Reservasi
            </h2>

            <div style="display: flex; flex-direction: column; gap: var(--space-3); font-size: var(--text-xs); color: var(--color-neutral-600);">
              <div style="display: flex; justify-content: space-between;">
                <span>Tanggal:</span>
                <strong style="color: var(--color-neutral-900);">{{ date('d M Y', strtotime($date)) }}</strong>
              </div>
              <div style="display: flex; justify-content: space-between;">
                <span>Jam Datang:</span>
                <strong style="color: var(--color-neutral-900);">{{ $time }} WIB</strong>
              </div>
              <div style="display: flex; justify-content: space-between;">
                <span>Jumlah Tamu:</span>
                <strong style="color: var(--color-neutral-900);">{{ $guests }} Orang</strong>
              </div>

              <div style="border-top: 1px solid var(--color-neutral-200); padding-top: var(--space-3); margin-top: 4px; display: flex; justify-content: space-between; align-items: center; font-size: var(--text-sm);">
                <span style="font-weight: var(--fw-bold); color: var(--color-neutral-900);">Meja Terpilih:</span>
                <strong id="summaryMejaVal" style="color: var(--color-primary); font-weight: var(--fw-bold); font-size: var(--text-base);">-</strong>
              </div>
            </div>
          </div>

        </div>

        <script>
          document.querySelectorAll('.radio-table').forEach(radio => {
            radio.addEventListener('change', function() {
              document.querySelectorAll('.table-option-card').forEach(card => {
                card.classList.remove('selected');
              });
              if (this.checked) {
                const card = this.closest('label');
                card.classList.add('selected');
                const num = card.querySelector('span').textContent.trim();
                document.getElementById('summaryMejaVal').textContent = num;
              }
            });
          });
        </script>
      @endif

    </div>
  </section>
@endsection
