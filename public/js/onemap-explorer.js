(function () {
  'use strict';

  function startExplorer() {
    const mapElement = document.getElementById('onemap-map');
    const statusElement = document.getElementById('onemap-map-status');
    const data = window.ONE_MAP_EXPLORER_DATA;
    if (!mapElement || mapElement.dataset.initialized === 'true') return;

    if (!window.L || !data) {
      if (statusElement) statusElement.textContent = 'The interactive map could not be loaded. Please check your internet connection and reload this page.';
      return;
    }

    mapElement.dataset.initialized = 'true';

    const categoryList = document.getElementById('onemap-category-list');
    const searchForm = document.getElementById('onemap-search-form');
    const searchInput = document.getElementById('onemap-location-search');
    const resultsElement = document.getElementById('onemap-search-results');
    const categories = new Map(data.categories.map(category => [category.id, category]));
    const markers = new Map();
    const markerLayer = L.layerGroup();
    const activeCategories = new Set(categories.keys());
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    data.categories.forEach(category => {
      const label = document.createElement('label');
      label.className = 'onemap-category-option';
      const checkbox = document.createElement('input');
      checkbox.type = 'checkbox';
      checkbox.value = category.id;
      checkbox.checked = true;
      checkbox.setAttribute('aria-label', `Show ${category.label} on the map`);
      checkbox.addEventListener('change', () => {
        if (checkbox.checked) activeCategories.add(category.id);
        else activeCategories.delete(category.id);
        applyCategoryFilters();
        updateSearchResults();
      });

      const swatch = document.createElement('span');
      swatch.className = 'onemap-category-swatch';
      swatch.style.setProperty('--category-color', category.color);
      swatch.setAttribute('aria-hidden', 'true');

      const name = document.createElement('span');
      name.textContent = category.label;
      label.append(checkbox, swatch, name);
      categoryList.append(label);
    });

    const map = L.map(mapElement, {
      zoomControl: true,
      keyboard: true,
      scrollWheelZoom: false
    }).setView(data.center, data.zoom);

    L.tileLayer(data.tileUrl, {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a> contributors',
      updateWhenIdle: true
    }).addTo(map);
    markerLayer.addTo(map);

    function markerIcon(category) {
      return L.divIcon({
        className: 'onemap-marker-icon',
        html: `<span class="onemap-map-pin" style="--marker-color:${category.color}"><span></span></span>`,
        iconSize: [28, 36],
        iconAnchor: [14, 32],
        popupAnchor: [0, -30]
      });
    }

    function popupContent(location, category) {
      const card = document.createElement('div');
      card.className = 'onemap-popup-card';
      const categoryLabel = document.createElement('span');
      categoryLabel.className = 'onemap-popup-category';
      categoryLabel.style.setProperty('--category-color', category.color);
      categoryLabel.textContent = category.label;
      const title = document.createElement('strong');
      title.textContent = location.name;
      const description = document.createElement('p');
      description.textContent = location.description;
      const area = document.createElement('small');
      area.textContent = location.area;
      card.append(categoryLabel, title, description, area);
      return card;
    }

    data.locations.forEach(location => {
      const category = categories.get(location.category);
      if (!category) return;
      const marker = L.marker([location.lat, location.lng], {
        icon: markerIcon(category),
        title: `${location.name} — ${category.label}`,
        alt: location.name,
        riseOnHover: true
      }).bindPopup(popupContent(location, category), { maxWidth: 280, minWidth: 200 });

      marker.on('popupopen', () => marker.getElement()?.classList.add('is-selected'));
      marker.on('popupclose', () => marker.getElement()?.classList.remove('is-selected'));
      location.marker = marker;
      markers.set(location.id, marker);
      marker.addTo(markerLayer);
    });

    function applyCategoryFilters() {
      data.locations.forEach(location => {
        const marker = markers.get(location.id);
        if (!marker) return;
        if (activeCategories.has(location.category)) markerLayer.addLayer(marker);
        else markerLayer.removeLayer(marker);
      });
    }

    function updateSearchResults() {
      const query = searchInput.value.trim().toLocaleLowerCase();
      resultsElement.replaceChildren();
      if (!query) {
        resultsElement.hidden = true;
        return;
      }

      const matches = data.locations.filter(location => location.name.toLocaleLowerCase().includes(query));
      resultsElement.hidden = false;
      if (!matches.length) {
        const empty = document.createElement('p');
        empty.className = 'onemap-search-empty';
        empty.textContent = 'No matching sample locations found.';
        resultsElement.append(empty);
        return;
      }

      const heading = document.createElement('span');
      heading.className = 'onemap-results-heading';
      heading.textContent = `${matches.length} matching ${matches.length === 1 ? 'location' : 'locations'}`;
      const list = document.createElement('div');
      list.className = 'onemap-results-list';
      matches.forEach(location => {
        const category = categories.get(location.category);
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'onemap-result-item';
        button.dataset.locationId = location.id;
        const name = document.createElement('strong');
        name.textContent = location.name;
        const details = document.createElement('small');
        details.textContent = `${category.label} · ${location.area}`;
        button.append(name, details);
        list.append(button);
      });
      resultsElement.append(heading, list);
    }

    function selectLocation(id) {
      const location = data.locations.find(item => item.id === id);
      const marker = markers.get(id);
      if (!location || !marker) return;

      if (!activeCategories.has(location.category)) {
        activeCategories.add(location.category);
        const checkbox = categoryList.querySelector(`input[value="${CSS.escape(location.category)}"]`);
        if (checkbox) checkbox.checked = true;
        applyCategoryFilters();
      }

      const targetZoom = Math.max(map.getZoom(), 15);
      if (reducedMotion) map.setView([location.lat, location.lng], targetZoom);
      else map.flyTo([location.lat, location.lng], targetZoom, { duration: 0.65 });
      marker.openPopup();
      mapElement.focus({ preventScroll: true });
    }

    searchInput.addEventListener('input', updateSearchResults);
    searchForm.addEventListener('submit', event => {
      event.preventDefault();
      updateSearchResults();
      const firstResult = resultsElement.querySelector('[data-location-id]');
      if (firstResult) selectLocation(firstResult.dataset.locationId);
    });
    resultsElement.addEventListener('click', event => {
      const result = event.target.closest('[data-location-id]');
      if (result) selectLocation(result.dataset.locationId);
    });

    const Control = L.Control.extend({
      options: { position: 'topright' },
      onAdd() {
        const wrapper = L.DomUtil.create('div', 'leaflet-bar onemap-map-controls');
        const reset = L.DomUtil.create('button', 'onemap-map-control', wrapper);
        reset.type = 'button';
        reset.setAttribute('aria-label', 'Reset map view');
        reset.title = 'Reset map view';
        reset.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11a8 8 0 1 1 2.2 5.5M4 5v6h6"/></svg>';
        L.DomEvent.on(reset, 'click', event => {
          L.DomEvent.stop(event);
          map.setView(data.center, data.zoom);
        });

        if (document.fullscreenEnabled && mapElement.requestFullscreen) {
          const fullscreen = L.DomUtil.create('button', 'onemap-map-control', wrapper);
          fullscreen.type = 'button';
          fullscreen.setAttribute('aria-label', 'Enter fullscreen map');
          fullscreen.setAttribute('aria-pressed', 'false');
          fullscreen.title = 'Enter fullscreen map';
          fullscreen.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 4H4v4m12-4h4v4M4 16v4h4m12-4v4h-4"/></svg>';
          L.DomEvent.on(fullscreen, 'click', async event => {
            L.DomEvent.stop(event);
            try {
              if (document.fullscreenElement === mapElement) await document.exitFullscreen();
              else await mapElement.requestFullscreen();
            } catch (_) {
              fullscreen.title = 'Fullscreen is unavailable in this browser';
            }
          });
          document.addEventListener('fullscreenchange', () => {
            const isFullscreen = document.fullscreenElement === mapElement;
            fullscreen.setAttribute('aria-pressed', String(isFullscreen));
            fullscreen.setAttribute('aria-label', isFullscreen ? 'Exit fullscreen map' : 'Enter fullscreen map');
            fullscreen.title = isFullscreen ? 'Exit fullscreen map' : 'Enter fullscreen map';
            requestAnimationFrame(() => map.invalidateSize({ pan: false }));
          });
        }

        L.DomEvent.disableClickPropagation(wrapper);
        L.DomEvent.disableScrollPropagation(wrapper);
        return wrapper;
      }
    });
    map.addControl(new Control());

    const refreshMapSize = () => {
      if (mapElement.clientWidth && mapElement.clientHeight) map.invalidateSize({ pan: false, debounceMoveend: true });
    };
    if ('ResizeObserver' in window) new ResizeObserver(refreshMapSize).observe(mapElement);
    if ('IntersectionObserver' in window) {
      const visibilityObserver = new IntersectionObserver(entries => {
        if (entries.some(entry => entry.isIntersecting)) refreshMapSize();
      });
      visibilityObserver.observe(mapElement);
    }
    window.addEventListener('resize', refreshMapSize, { passive: true });
    requestAnimationFrame(() => {
      refreshMapSize();
      if (statusElement) statusElement.hidden = true;
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', startExplorer, { once: true });
  else startExplorer();
})();
