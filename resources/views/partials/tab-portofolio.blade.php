 <div id="portfolio" class="tab-content">
    <div class="section-content">
        <h2>🎨 Portfolio</h2>
        <div class="portfolio-grid">
            @foreach ( $portfolio as $item )
                <div class="portfolio-item" onclick="focusImage(this)">
                    <div class="portfolio-image">
                            <img src="{{ asset('images/' . $item['image']) }}" alt="{{ $item['title'] }}">
                        <div class="overlay">
                            <span>Klik untuk melihat</span>
                        </div>
                    </div>
                    <div class="portfolio-info">
                        <h4>{{ $item['title'] }}</h4>
                        <p>{{ $item['description'] }}</p>
                        <a href="{{ $item['link'] }}" class="portfolio-link">Lihat Website →</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

