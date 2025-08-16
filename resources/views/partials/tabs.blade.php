<div class="tabs">
    <button class="tab-btn {{ Request::routeIs('portfolio.biodata') ? 'active' : '' }}" onclick="showTab('biodata')">Biodata</button>
    <button class="tab-btn {{ Request::routeIs('portfolio.hobi') ? 'active' : '' }}" onclick="showTab('hobi')">Hobi</button>
    <button class="tab-btn {{ Request::routeIs('portfolio.skills') ? 'active' : '' }}" onclick="showTab('skills')">Skills</button>
    <button class="tab-btn {{ Request::routeIs('portfolio.portfolio') ? 'active' : '' }}" onclick="showTab('portfolio')">Portfolio</button>
</div>
