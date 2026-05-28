<x-admin-layout title="Monitoring Jadwal Ruangan">

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">

    <style>
        /* FullCalendar — design-system overrides */
        .fc-toolbar-title {
            font-size: 15px !important;
            font-weight: 600 !important;
            color: var(--color-text-primary);
        }
        .fc-button, .fc-button-primary {
            background-color: transparent !important;
            color: var(--color-text-primary) !important;
            border: 0.5px solid var(--color-border) !important;
            border-radius: 8px !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            padding: 5px 12px !important;
            box-shadow: none !important;
            transition: background-color 150ms ease, border-color 150ms ease !important;
            text-transform: none !important;
        }
        .fc-button:hover, .fc-button-primary:hover {
            background-color: var(--color-bg-secondary) !important;
            border-color: #cbd5e1 !important;
        }
        .fc-button-primary:not(:disabled).fc-button-active,
        .fc-button-primary:not(:disabled):active {
            background-color: var(--color-bg-secondary) !important;
            border-color: #cbd5e1 !important;
            color: var(--color-primary) !important;
        }
        .fc-event {
            border-radius: 4px !important;
            font-size: 11px !important;
            padding: 2px 6px !important;
            border: none !important;
            cursor: pointer;
        }
        .fc-event.status-pending,
        .fc-event.status-pending .fc-event-main,
        .fc-event.status-pending .fc-event-title,
        .fc-event.status-pending .fc-event-time {
            background-color: #fef3c7 !important;
            color: #92400e !important;
            border-left: 3px solid #d97706 !important;
        }
        .fc-event.status-approved,
        .fc-event.status-approved .fc-event-main,
        .fc-event.status-approved .fc-event-title,
        .fc-event.status-approved .fc-event-time {
            background-color: #dcfce7 !important;
            color: #15803d !important;
            border-left: 3px solid #16a34a !important;
        }
        .fc-event.status-ongoing,
        .fc-event.status-ongoing .fc-event-main,
        .fc-event.status-ongoing .fc-event-title,
        .fc-event.status-ongoing .fc-event-time {
            background-color: #dbeafe !important;
            color: #1e40af !important;
            border-left: 3px solid #3b82f6 !important;
        }
        .fc-event.status-cancelled,
        .fc-event.status-cancelled .fc-event-main,
        .fc-event.status-cancelled .fc-event-title,
        .fc-event.status-cancelled .fc-event-time,
        .fc-event.status-rejected,
        .fc-event.status-rejected .fc-event-main,
        .fc-event.status-rejected .fc-event-title,
        .fc-event.status-rejected .fc-event-time {
            background-color: #f1f5f9 !important;
            color: #94a3b8 !important;
            border-left: 3px solid #cbd5e1 !important;
        }
        .fc-event.status-completed,
        .fc-event.status-completed .fc-event-main,
        .fc-event.status-completed .fc-event-title,
        .fc-event.status-completed .fc-event-time {
            background-color: #f1f5f9 !important;
            color: #64748b !important;
            border-left: 3px solid #94a3b8 !important;
        }
        .fc-day-today { background-color: #eff6ff !important; }
        .fc .fc-daygrid-day-frame { min-height: 80px; }
        .fc-event:focus { outline: none !important; box-shadow: none !important; }
    </style>

    <div class="max-w-7xl mx-auto">

        <div style="margin-bottom:20px;">
            <h1>Monitoring Jadwal Ruangan</h1>
            <p>Lihat jadwal peminjaman ruangan dalam tampilan kalender</p>
        </div>

        {{-- Filter bar --}}
        <div class="card-sm" style="margin-bottom:16px;">
            <form id="filter-form" style="display:flex; flex-wrap:wrap; align-items:flex-end; gap:10px;">
                <div>
                    <label class="form-label">Ruangan</label>
                    <select id="filter-room" class="form-select" style="width:200px;">
                        <option value="">Semua Ruangan</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Bulan / Tahun</label>
                    <input type="month" id="filter-month"
                           value="{{ now()->format('Y-m') }}"
                           class="form-input" style="width:160px;">
                </div>
                <button type="submit" class="btn-primary">Tampilkan</button>
            </form>
        </div>

        {{-- Calendar card (padding 0 — FullCalendar fills container) --}}
        <div class="card" style="padding:0; overflow:hidden; margin-bottom:16px;">
            <div id="calendar" style="padding:16px 16px 12px;"></div>
        </div>

        {{-- Legend --}}
        <div style="display:flex; flex-wrap:wrap; gap:16px; padding:0 2px;">
            @foreach([
                ['dot' => '#d97706', 'label' => 'Menunggu Persetujuan'],
                ['dot' => '#16a34a', 'label' => 'Disetujui'],
                ['dot' => '#3b82f6', 'label' => 'Sedang Berlangsung'],
                ['dot' => '#94a3b8', 'label' => 'Dibatalkan / Ditolak'],
                ['dot' => '#64748b', 'label' => 'Selesai'],
            ] as $item)
                <div style="display:flex; align-items:center; gap:6px;">
                    <span style="width:8px; height:8px; border-radius:9999px; background-color:{{ $item['dot'] }}; flex-shrink:0; display:inline-block;"></span>
                    <span style="font-size:11px; color:var(--color-text-muted);">{{ $item['label'] }}</span>
                </div>
            @endforeach
        </div>

    </div>

    {{-- Event detail modal --}}
    <div id="event-modal"
         class="hidden fixed inset-0 z-50 flex items-center justify-center p-4"
         role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-black/40" id="modal-backdrop"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md z-10">
            <div class="flex items-start justify-between px-6 pt-5 pb-4 border-b border-gray-100">
                <div>
                    <span id="modal-status-badge"
                          class="inline-block text-xs font-semibold px-2.5 py-0.5 rounded-full text-white mb-2"></span>
                    <h3 id="modal-title" class="text-base font-semibold text-gray-900 leading-snug"></h3>
                </div>
                <button id="modal-close"
                        class="text-gray-400 hover:text-gray-600 transition-colors ml-4 flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="px-6 py-4 space-y-3">
                <div class="flex gap-3">
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <div>
                        <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wide">Ruangan</p>
                        <p id="modal-room" class="text-sm text-gray-800"></p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wide">Waktu</p>
                        <p id="modal-time" class="text-sm text-gray-800"></p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <div>
                        <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wide">Keperluan</p>
                        <p id="modal-purpose" class="text-sm text-gray-800"></p>
                    </div>
                </div>
                <div class="flex gap-3" id="modal-facilities-row">
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                    <div>
                        <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wide">Fasilitas</p>
                        <p id="modal-facilities" class="text-sm text-gray-800"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script>
    (function () {
        const calendarEl = document.getElementById('calendar');
        const modal      = document.getElementById('event-modal');
        const backdrop   = document.getElementById('modal-backdrop');
        const btnClose   = document.getElementById('modal-close');

        function parseMonth(val) {
            if (!val) return null;
            const [y, m] = val.split('-');
            return { year: parseInt(y), month: parseInt(m) - 1 };
        }

        function buildUrl(start, end) {
            const roomId = document.getElementById('filter-room').value;
            let url = '{{ route('admin.bookings.calendar') }}?start=' + start + '&end=' + end;
            if (roomId) url += '&room_id=' + roomId;
            return url;
        }

        const badgeColors = {
            pending:   '#d97706',
            approved:  '#16a34a',
            ongoing:   '#3b82f6',
            cancelled: '#94a3b8',
            rejected:  '#ef4444',
            completed: '#64748b',
        };

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'id',
            headerToolbar: {
                left:   'prev,next today',
                center: 'title',
                right:  'dayGridMonth,timeGridWeek',
            },
            buttonText: {
                today: 'Hari ini',
                month: 'Bulan',
                week:  'Minggu',
            },
            height: 'auto',
            eventDisplay: 'block',
            events: function (info, successCallback, failureCallback) {
                const start = info.startStr.slice(0, 10);
                const end   = info.endStr.slice(0, 10);
                fetch(buildUrl(start, end))
                    .then(r => r.json())
                    .then(successCallback)
                    .catch(failureCallback);
            },
            eventClick: function (info) {
                const props = info.event.extendedProps;

                document.getElementById('modal-title').textContent =
                    props.borrower + ' — ' + props.room;

                const badge = document.getElementById('modal-status-badge');
                badge.textContent = props.status;
                badge.style.backgroundColor = badgeColors[props.status_key] || '#94a3b8';

                document.getElementById('modal-room').textContent    = props.room;
                document.getElementById('modal-purpose').textContent = props.purpose;

                const date  = info.event.startStr.slice(0, 10);
                const start = props.start_time ? props.start_time.slice(0, 5) : info.event.startStr.slice(11, 16);
                const end   = props.end_time   ? props.end_time.slice(0, 5)   : info.event.endStr.slice(11, 16);
                document.getElementById('modal-time').textContent =
                    formatDate(date) + ', ' + start + ' – ' + end;

                const facRow = document.getElementById('modal-facilities-row');
                if (props.facilities && props.facilities.length > 0) {
                    document.getElementById('modal-facilities').textContent = props.facilities.join(', ');
                    facRow.classList.remove('hidden');
                } else {
                    facRow.classList.add('hidden');
                }

                modal.classList.remove('hidden');
            },
        });

        calendar.render();

        function formatDate(str) {
            const d = new Date(str + 'T00:00:00');
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        }

        function closeModal() { modal.classList.add('hidden'); }
        backdrop.addEventListener('click', closeModal);
        btnClose.addEventListener('click', closeModal);
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

        document.getElementById('filter-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const monthVal = document.getElementById('filter-month').value;
            const parsed   = parseMonth(monthVal);
            if (parsed) {
                calendar.gotoDate(new Date(parsed.year, parsed.month, 1));
            }
            calendar.refetchEvents();
        });
    })();
    </script>

</x-admin-layout>
