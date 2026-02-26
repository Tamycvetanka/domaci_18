<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-indigo-900 to-sky-900 text-white">

<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-2xl">
        <div class="rounded-3xl border border-white/10 bg-white/10 backdrop-blur-xl shadow-2xl overflow-hidden">
            <div class="p-8">
                <div class="flex items-start justify-between gap-6">
                    <div>
                        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">Weather App</h1>
                        <p class="text-white/70 mt-2">Search any city and see local time, temperature and details.</p>
                    </div>

                    <div class="hidden sm:block text-right">
                        <div id="badge" class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm text-white/80">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            Live
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <input
                        id="city"
                        type="text"
                        placeholder="Type city (e.g. Skopje, Madrid, London)"
                        class="w-full rounded-2xl bg-white/10 border border-white/10 px-5 py-4 outline-none focus:ring-2 focus:ring-sky-300/60"
                    />
                    <button
                        id="btn"
                        onclick="getWeather()"
                        class="rounded-2xl bg-sky-400/90 hover:bg-sky-300 text-slate-900 font-semibold px-6 py-4 transition"
                    >
                        Get Weather
                    </button>
                </div>

                <div class="mt-4 flex items-center justify-between text-sm text-white/70">
                    <p>Tip: press <span class="px-2 py-1 rounded-lg bg-white/10">Enter</span> to search.</p>
                    <p id="status" class="text-white/70"></p>
                </div>
            </div>

            <div class="border-t border-white/10 p-8">
                <div id="errorBox" class="hidden rounded-2xl border border-rose-300/20 bg-rose-500/10 p-4 text-rose-100">
                    <p class="font-semibold">Oops</p>
                    <p id="errorText" class="text-sm mt-1"></p>
                </div>

                <div id="card" class="hidden">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                        <div>
                            <h2 id="place" class="text-2xl font-bold"></h2>
                            <p id="time" class="text-white/70 mt-1"></p>
                        </div>

                        <div class="flex items-center gap-4">
                            <img id="icon" alt="icon" class="w-14 h-14 drop-shadow" />
                            <div class="text-right">
                                <p id="temp" class="text-4xl font-extrabold leading-none"></p>
                                <p id="cond" class="text-white/80 mt-1"></p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                            <p class="text-xs text-white/60">Feels like</p>
                            <p id="feels" class="text-lg font-semibold mt-1"></p>
                        </div>
                        <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                            <p class="text-xs text-white/60">Humidity</p>
                            <p id="hum" class="text-lg font-semibold mt-1"></p>
                        </div>
                        <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                            <p class="text-xs text-white/60">Wind</p>
                            <p id="wind" class="text-lg font-semibold mt-1"></p>
                        </div>
                        <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                            <p class="text-xs text-white/60">Pressure</p>
                            <p id="press" class="text-lg font-semibold mt-1"></p>
                        </div>
                    </div>

                    <div class="mt-6 text-xs text-white/60">
                        Updated: <span id="updated"></span>
                    </div>
                </div>

                <div class="mt-6 text-center text-xs text-white/50">
                    Made with Laravel + WeatherAPI
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const cityInput = document.getElementById('city');
    const btn = document.getElementById('btn');
    const statusEl = document.getElementById('status');

    const card = document.getElementById('card');
    const errorBox = document.getElementById('errorBox');
    const errorText = document.getElementById('errorText');

    cityInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') getWeather();
    });

    function setLoading(isLoading) {
        btn.disabled = isLoading;
        btn.classList.toggle('opacity-70', isLoading);
        btn.classList.toggle('cursor-not-allowed', isLoading);
        statusEl.textContent = isLoading ? 'Loading...' : '';
    }

    function showError(message) {
        card.classList.add('hidden');
        errorBox.classList.remove('hidden');
        errorText.textContent = message;
    }

    function hideError() {
        errorBox.classList.add('hidden');
        errorText.textContent = '';
    }

    async function getWeather() {
        const city = cityInput.value.trim();
        hideError();

        if (!city) {
            showError('Please enter a city name.');
            return;
        }

        try {
            setLoading(true);

            const res = await fetch(`/api/weather?city=${encodeURIComponent(city)}`);
            const data = await res.json();

            if (!res.ok) {
                showError(data?.error || 'Something went wrong.');
                return;
            }

            card.classList.remove('hidden');

            document.getElementById('place').textContent = `${data.location.name}, ${data.location.country}`;
            document.getElementById('time').textContent = `Local time: ${data.location.localtime} (${data.location.tz_id})`;

            document.getElementById('temp').textContent = `${data.current.temp_c}°C`;
            document.getElementById('cond').textContent = data.current.condition.text;

            const iconUrl = data.current.condition.icon.startsWith('//')
                ? `https:${data.current.condition.icon}`
                : data.current.condition.icon;

            document.getElementById('icon').src = iconUrl;

            document.getElementById('feels').textContent = `${data.current.feelslike_c}°C`;
            document.getElementById('hum').textContent = `${data.current.humidity}%`;
            document.getElementById('wind').textContent = `${data.current.wind_kph} km/h ${data.current.wind_dir}`;
            document.getElementById('press').textContent = `${data.current.pressure_mb} mb`;
            document.getElementById('updated').textContent = data.current.last_updated;

        } catch (e) {
            showError('Network error. Try again.');
        } finally {
            setLoading(false);
        }
    }
</script>

</body>
</html>
