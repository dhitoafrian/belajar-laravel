<div id="skills" class="tab-content">
    <div class="content-section">
        <h2>💻 Keahlian</h2>
        <div class="skills-grid">
            <div class="skill-box">
                <h4>⚡ Yang Sudah Bisa</h4>
                <ul>
                    @foreach ($skills_sudah as $skill )
                        <li>{{ $skill }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="skill-box">
                <h4>📖 Sedang Belajar</h4>
                <ul>
                    @foreach($skills_belajar as $skill)
                        <li>{{ $skill }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
