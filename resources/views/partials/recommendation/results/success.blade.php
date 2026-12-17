
{{-- HALAMAN 7: HASIL REKOMENDASI AI --}}
<div class="recommendation-success-page" id="recommendationSuccessPage" style="display: none;">

    @include('partials.kiosk-header')

    <div class="recommendation-result-container">

        {{-- HEADER --}}
        <div class="recommendation-result-header">
            <span class="recommendation-result-label">✨ REKOMENDASI AI</span>

            <h1>Rekomendasi Makanan Untukmu</h1>

            <p>
                Berikut pilihan menu yang tersedia di HotMeal.
            </p>
        </div>

        {{-- RINGKASAN PREFERENSI --}}
        <div class="recommendation-preference-summary">
            <div>
                <span>Target Kalori</span>
                <strong id="resultCalorie">-</strong>
            </div>

            <div>
                <span>Prioritas Nutrisi</span>
                <strong id="resultNutrition">-</strong>
            </div>

            <div>
                <span>Alergi</span>
                <strong id="resultAllergy">-</strong>
            </div>
        </div>

        {{-- DAFTAR PRODUK DARI API --}}
        <div class="recommendation-result-list">

            @forelse($products as $item)

                <div class="recommendation-food-card">

                    <div class="recommendation-food-image">

                        @if(!empty($item['image']))
                            <img
                                src="{{ $item['image'] }}"
                                alt="{{ $item['name'] }}"
                            >
                        @endif

                    </div>

                    <div class="recommendation-food-info">

                        <h3>{{ $item['name'] }}</h3>

                        <p class="recommendation-food-description">
                            {{ $item['description'] ?: 'Menu makanan HotMeal.' }}
                        </p>

                        <div class="recommendation-food-bottom">

                            <strong>
                                Rp{{ number_format($item['price'], 0, ',', '.') }}
                            </strong>

                            <button
                                type="button"
                                class="recommendation-select-button"
                                data-product-id="{{ $item['id'] }}"
                            >
                                Pilih Makanan
                            </button>

                        </div>

                    </div>

                </div>

            @empty

                <div class="empty">
                    Belum ada produk yang tersedia.
                </div>

            @endforelse

        </div>

        {{-- TOMBOL KEMBALI --}}
        <div class="recommendation-result-footer">
            <button type="button" id="recommendationRepeatButton">
                Ulangi Preferensi
            </button>
        </div>

    </div>

</div>
