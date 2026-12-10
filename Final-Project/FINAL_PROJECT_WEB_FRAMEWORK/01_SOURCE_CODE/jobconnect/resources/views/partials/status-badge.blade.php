<span class="badge rounded-pill text-bg-{{ \App\Models\Application::COLORS[$status] ?? 'secondary' }}">{{ \App\Models\Application::STATUSES[$status] ?? $status }}</span>
