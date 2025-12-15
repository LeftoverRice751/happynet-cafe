<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Net Team - Glory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        neutral: {
                            50: '#fafafa',
                            100: '#f5f5f5',
                            200: '#e5e5e5',
                            300: '#d4d4d4',
                            400: '#a3a3a3',
                            500: '#737373',
                            600: '#525252',
                            700: '#404040',
                            800: '#262626',
                            900: '#171717',
                            950: '#0a0a0a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(115, 115, 115, 0.3); }
            50% { box-shadow: 0 0 40px rgba(115, 115, 115, 0.5); }
        }
        .glow { animation: pulse-glow 2s ease-in-out infinite; }
    </style>
</head>
<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] min-h-screen text-neutral-900 dark:text-neutral-100">
    <!-- Header -->
    <header class="py-8 text-center border-b border-neutral-200 dark:border-neutral-700">
        <div class="max-w-4xl mx-auto px-4">
            <!-- Logo Icon -->
            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gradient-to-br from-neutral-100 to-neutral-200 dark:from-neutral-800 dark:to-neutral-700 flex items-center justify-center border border-neutral-300 dark:border-neutral-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" class="w-10 h-10 text-neutral-700 dark:text-neutral-300">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                </svg>
            </div>
            <h1 class="text-5xl font-bold text-neutral-900 dark:text-white">
                Happy Net Team
            </h1>
            <p class="mt-2 text-xl text-neutral-600 dark:text-neutral-300">Glory Professional Esports Team</p>
            <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">Practice Schedule Portal</p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 py-8">
        <!-- Current Time -->
        <div class="text-center mb-8">
            <p class="text-sm text-neutral-500 dark:text-neutral-400">Current Time</p>
            <p id="current-time" class="text-3xl font-mono text-neutral-900 dark:text-white"></p>
            <p id="current-date" class="text-sm text-neutral-600 dark:text-neutral-300"></p>
        </div>

        <!-- Schedules -->
        <div class="space-y-4" id="schedules-container">
            <div class="text-center py-8">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-neutral-500 mx-auto"></div>
                <p class="mt-4 text-neutral-500">Loading schedules...</p>
            </div>
        </div>

        <!-- No Schedules Message (hidden by default) -->
        <div id="no-schedules" class="hidden text-center py-12">
            <p class="text-6xl mb-4">📅</p>
            <p class="text-xl text-neutral-600 dark:text-neutral-300">No upcoming practice sessions</p>
            <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-2">Check back later for updates!</p>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-6 text-center text-neutral-500 dark:text-neutral-400 text-sm border-t border-neutral-200 dark:border-neutral-700">
        <p>Happy Net Internet Café • Glory Division</p>
        <p class="mt-1">🔗 Share this link with your team!</p>
    </footer>

    <script>
        // Check for dark mode preference
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        }

        // Update current time
        function updateTime() {
            const now = new Date();
            document.getElementById('current-time').textContent = now.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            });
            document.getElementById('current-date').textContent = now.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }
        updateTime();
        setInterval(updateTime, 1000);

        // Load schedules
        async function loadSchedules() {
            try {
                const response = await fetch('/api/team/schedules');
                const schedules = await response.json();
                
                const container = document.getElementById('schedules-container');
                const noSchedules = document.getElementById('no-schedules');
                
                if (schedules.length === 0) {
                    container.innerHTML = '';
                    noSchedules.classList.remove('hidden');
                    return;
                }
                
                noSchedules.classList.add('hidden');
                
                container.innerHTML = schedules.map((schedule, index) => {
                    const isToday = schedule.scheduled_date === new Date().toISOString().split('T')[0];
                    const isFirst = index === 0;
                    
                    return `
                        <div class="rounded-xl bg-white dark:bg-neutral-800 border ${isFirst ? 'border-neutral-400 dark:border-neutral-500 glow' : 'border-neutral-200 dark:border-neutral-700'} p-6 shadow-sm">
                            ${isToday ? '<div class="flex justify-end mb-2"><span class="bg-emerald-500 text-white text-xs px-3 py-1 rounded-full animate-pulse">TODAY</span></div>' : ''}
                            
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="text-xl font-bold text-neutral-900 dark:text-white">${schedule.title}</h3>
                                    <p class="text-neutral-600 dark:text-neutral-300 mt-1">📅 ${schedule.date}</p>
                                    <p class="text-neutral-900 dark:text-white text-lg font-mono mt-1">⏰ ${schedule.time}</p>
                                    ${schedule.description ? `<p class="text-neutral-500 dark:text-neutral-400 text-sm mt-2">${schedule.description}</p>` : ''}
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                        ${schedule.status === 'upcoming' ? 'bg-neutral-100 dark:bg-neutral-700 text-neutral-600 dark:text-neutral-300' : ''}
                                        ${schedule.status === 'ongoing' ? 'bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-400' : ''}">
                                        ${schedule.status.toUpperCase()}
                                    </span>
                                    ${schedule.pc_numbers && schedule.pc_numbers.length > 0 ? 
                                        `<p class="text-xs text-neutral-500 dark:text-neutral-400 mt-2">PCs: ${schedule.pc_numbers.join(', ')}</p>` : ''}
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
                
            } catch (error) {
                console.error('Failed to load schedules:', error);
                document.getElementById('schedules-container').innerHTML = `
                    <div class="text-center py-8 text-red-500">
                        <p>Failed to load schedules. Please refresh the page.</p>
                    </div>
                `;
            }
        }

        // Load on page load
        loadSchedules();
        
        // Refresh every 30 seconds
        setInterval(loadSchedules, 30000);
    </script>
</body>
</html>
