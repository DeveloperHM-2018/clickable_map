<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>India Map with Clickable States and Cities</title>
    <script src="https://apis.google.com/js/api.js"></script>
    <style>
        body { text-align: center; font-family: Arial, sans-serif; }
        #data-container { margin-top: 20px; }
        svg { width: 800px; cursor: pointer; }
        path { fill: #b3d9ff; stroke: #333; stroke-width: 1px; }
        path:hover { fill: #ff9800; }
    </style>
</head>
<body>
    <h2>Interactive India Map</h2>
    <p>Click on a state/city to see details</p>
    
    <svg viewBox="0 0 1000 1000">
        <path id="maharashtra" d="M 100 400 L 300 400 L 300 600 L 100 600 Z" fill="#ffcc00" onclick="fetchData('Maharashtra', 'Mumbai')"></path>
        <path id="delhi" d="M 450 150 L 550 150 L 550 250 L 450 250 Z" fill="#ff6666" onclick="fetchData('Delhi', 'New Delhi')"></path>
        <path id="karnataka" d="M 200 500 L 400 500 L 400 700 L 200 700 Z" fill="#99cc33" onclick="fetchData('Karnataka', 'Bangalore')"></path>
        <path id="tamilnadu" d="M 250 700 L 450 700 L 450 900 L 250 900 Z" fill="#ff9966" onclick="fetchData('Tamil Nadu', 'Chennai')"></path>
        <path id="gujarat" d="M 50 300 L 250 300 L 250 500 L 50 500 Z" fill="#6699ff" onclick="fetchData('Gujarat', 'Ahmedabad')"></path>
        <path id="westbengal" d="M 700 200 L 900 200 L 900 400 L 700 400 Z" fill="#ff99cc" onclick="fetchData('West Bengal', 'Kolkata')"></path>
        <path id="rajasthan" d="M 100 100 L 300 100 L 300 300 L 100 300 Z" fill="#cc9966" onclick="fetchData('Rajasthan', 'Jaipur')"></path>
        <path id="uttarpradesh" d="M 400 100 L 600 100 L 600 300 L 400 300 Z" fill="#66cccc" onclick="fetchData('Uttar Pradesh', 'Lucknow')"></path>
    </svg>
    
    <div id="data-container"></div>
    
    <script>
        const SPREADSHEET_ID = '14Pvq0pJyfIZk_i3QS9_qUz4AYlM_ukU5bgPYLzuxQfA';
        const RANGE = 'Sheet1';
        const API_KEY = 'YOUR_GOOGLE_SHEETS_API_KEY';

        function initClient() {
            gapi.client.init({ apiKey: API_KEY, discoveryDocs: ["https://sheets.googleapis.com/$discovery/rest?version=v4"] })
                .then(() => console.log("Google Sheets API Loaded"))
                .catch(error => console.error("Error loading API", error));
        }

        function fetchData(state, city) {
            gapi.client.sheets.spreadsheets.values.get({
                spreadsheetId: SPREADSHEET_ID,
                range: RANGE
            }).then(response => {
                const data = response.result.values;
                if (!data) return;
                
                let filteredData = data.filter(row => row[0] === state && row[1] === city);
                displayData(filteredData);
            });
        }

        function displayData(data) {
            let container = document.getElementById("data-container");
            container.innerHTML = "<h3>Filtered Data</h3>" +
                data.map(row => `<p>${row.join(' | ')}</p>`).join('');
        }

        gapi.load("client", initClient);
    </script>
</body>
</html>
