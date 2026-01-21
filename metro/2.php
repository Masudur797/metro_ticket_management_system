<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🗺️ MRT Line 6 Interactive Map</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
    .header-container { background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); padding: 20px; text-align: center; color: white; }
    .controls { display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; padding: 20px; }
    .btn { background: rgba(255,255,255,0.2); color: white; border: 2px solid rgba(255,255,255,0.3); padding: 12px 20px; border-radius: 25px; cursor: pointer; backdrop-filter: blur(10px); transition: all 0.3s; font-weight: bold; }
    .btn:hover, .btn.active { background: rgba(16,185,129,0.8); border-color: #10b981; transform: scale(1.05); }
    .map-container { max-width: 1000px; margin: 20px auto; padding: 20px; background: rgba(255,255,255,0.1); border-radius: 20px; backdrop-filter: blur(20px); box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
    svg { width: 100%; height: 500px; background: linear-gradient(to bottom, rgba(255,255,255,0.1), rgba(255,255,255,0.05)); border-radius: 15px; }
    .station { cursor: pointer; transition: all 0.3s ease; }
    .station:hover { r: 15 !important; filter: drop-shadow(0 0 10px #10b981); }
    .station.active { r: 12 !important; fill: #10b981 !important; stroke: #059669 !important; stroke-width: 4px !important; filter: drop-shadow(0 0 20px #10b981); }
    #info-panel { background: rgba(0,0,0,0.3); padding: 20px; border-radius: 15px; margin-top: 20px; text-align: center; color: white; }
    .stations-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px; }
    .station-card { background: rgba(255,255,255,0.1); padding: 15px; border-radius: 12px; cursor: pointer; transition: all 0.3s; border: 1px solid rgba(255,255,255,0.2); }
    .station-card:hover { background: rgba(16,185,129,0.2); border-color: #10b981; transform: translateY(-5px); }
  </style>
</head>
<body>
  <header>
    <div class="header-container">
      <h1>🗺️ MRT Line 6 Interactive Route Map</h1>
      <p>13 Stations | 20.1 KM | Click stations for details</p>
    </div>
  </header>

  <div class="controls">
    <button class="btn active" onclick="setView('full')">🟠 Full Route</button>
    <button class="btn" onclick="setView('north')">🟢 Uttara North</button>
    <button class="btn" onclick="setView('central')">🟡 Central</button>
    <button class="btn" onclick="setView('south')">🔴 Motijheel</button>
  </div>

  <div class="map-container">
    <svg viewBox="0 0 1400 600">
      <!-- Track -->
      <path d="M 150 300 Q 350 250 550 280 Q 750 310 950 290 Q 1150 320 1300 300" 
            stroke="#ffffff" stroke-width="25" stroke-linecap="round" fill="none" 
            stroke-dasharray="10,5" opacity="0.8"/>
      
      <!-- Stations -->
      <circle cx="150" cy="300" r="8" class="station active" data-id="0" fill="#dc2626"/>
      <circle cx="350" cy="250" r="8" class="station" data-id="1" fill="#f97316"/>
      <circle cx="550" cy="280" r="8" class="station" data-id="2" fill="#eab308"/>
      <circle cx="750" cy="310" r="8" class="station" data-id="3" fill="#84cc16"/>
      <circle cx="900" cy="290" r="8" class="station" data-id="4" fill="#22c55e"/>
      <circle cx="1000" cy="300" r="8" class="station" data-id="5" fill="#16a34a"/>
      <circle cx="1080" cy="310" r="8" class="station" data-id="6" fill="#06b6d4"/>
      <circle cx="1150" cy="320" r="8" class="station" data-id="7" fill="#0ea5e9"/>
      <circle cx="1200" cy="305" r="8" class="station" data-id="8" fill="#3b82f6"/>
      <circle cx="1230" cy="310" r="8" class="station" data-id="9" fill="#6366f1"/>
      <circle cx="1260" cy="300" r="8" class="station" data-id="10" fill="#8b5cf6"/>
      <circle cx="1280" cy="290" r="8" class="station" data-id="11" fill="#ec4899"/>
      <circle cx="1300" cy="300" r="12" class="station" data-id="12" fill="#dc2626"/>
    </svg>

    <div id="info-panel">
      <h3>📍 Uttara North (Terminal)</h3>
      <p>Northern starting point | Bus connectivity</p>
    </div>

    <div class="stations-grid" id="stations-grid"></div>
  </div>

  <script>
    const stations = [
      'Uttara North - Terminal', 'Uttara Center - Sector 12', 'Pallabi - Residential', 
      'Mirpur 11 - Education', 'Mirpur 10 - Mixed', 'Kazipara - Residential', 
      'Shewrapara - Stadium', 'Agargaon - Govt', 'Bijoy Sarani - Shahbagh', 
      'Farmgate - Bus terminal', 'Kawran Bazar - Market', 'Shahbagh - Cultural', 
      'Motijheel - Financial hub'
    ];

    // Station click
    document.querySelectorAll('.station').forEach(station => {
      station.addEventListener('click', function() {
        document.querySelectorAll('.station').forEach(s => s.classList.remove('active'));
        this.classList.add('active');
        
        const id = this.dataset.id;
        document.querySelector('#info-panel h3').textContent = `📍 ${stations[id].split(' - ')[0]}`;
        document.querySelector('#info-panel p').textContent = stations[id].split(' - ')[1];
      });
    });

    // Load station cards
    function loadStations() {
      let html = '';
      stations.forEach((station, i) => {
        html += `<div class="station-card" onclick="selectStation(${i})">${station}</div>`;
      });
      document.getElementById('stations-grid').innerHTML = html;
    }

    function selectStation(id) {
      document.querySelector(`[data-id="${id}"]`).click();
    }

    function setView(type) {
      document.querySelectorAll('.btn').forEach(btn => btn.classList.remove('active'));
      event.target.classList.add('active');
      
      // SVG zoom effect (CSS transform)
      const svg = document.querySelector('svg');
      const views = {
        full: 'scale(1)',
        north: 'translate(0, -50px) scale(1.2)',
        central: 'translate(300px, 0) scale(1.1)',
        south: 'translate(600px, 50px) scale(1.3)'
      };
      svg.style.transform = views[type] || views.full;
    }

    loadStations();
  </script>
</body>
</html>



