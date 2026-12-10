{{-- Komponen Toast Notification Alpine.js: membaca flash session Laravel & event 'selaras-toast' (pengganti alert()) --}}
@php
    $initialToasts = [];

    foreach (['success', 'error', 'warning', 'info'] as $flashKey) {
        if (session()->has($flashKey) && is_string(session($flashKey)) && trim(session($flashKey)) !== '') {
            $initialToasts[] = [
                'id' => $flashKey.'-'.uniqid(),
                'type' => $flashKey,
                'message' => session($flashKey),
            ];
        }
    }

    if (session()->has('status') && is_string(session('status')) && trim(session('status')) !== '') {
        $initialToasts[] = [
            'id' => 'status-'.uniqid(),
            'type' => 'info',
            'message' => session('status'),
        ];
    }
@endphp

<div
    x-data="{
        toasts: [],
        timers: {},
        styles: {
            success: {
                wrapper: 'bg-[#ECF6F2] border-[#B8DDD0] text-[#0F5132]',
                badge: 'text-[#0F5132]',
                ring: 'focus:ring-[#0F5132]',
            },
            error: {
                wrapper: 'bg-[#FDF2F2] border-[#F3C6C6] text-[#991B1B]',
                badge: 'text-[#991B1B]',
                ring: 'focus:ring-[#991B1B]',
            },
            warning: {
                wrapper: 'bg-[#FAF4E6] border-[#E6D3A3] text-[#92400E]',
                badge: 'text-[#92400E]',
                ring: 'focus:ring-[#92400E]',
            },
            info: {
                wrapper: 'bg-[#EEF3F8] border-[#CBD5E1] text-[#1E3A5F]',
                badge: 'text-[#1E3A5F]',
                ring: 'focus:ring-[#1E3A5F]',
            },
        },
        init() {
            const initial = @js($initialToasts);
            initial.forEach((item) => this.add(item.message, item.type, item.id));
        },
        add(message, type = 'info', customId = null) {
            if (!message) return;
            const normalizedType = this.styles[type] ? type : 'info';
            const id = customId || `${normalizedType}-${Date.now()}-${Math.random().toString(36).slice(2, 7)}`;
            this.toasts.push({ id, type: normalizedType, message });
            this.startTimer(id, normalizedType === 'error' ? 7000 : 5000);
        },
        startTimer(id, duration = 5000) {
            this.clearTimer(id);
            this.timers[id] = setTimeout(() => this.remove(id), duration);
        },
        clearTimer(id) {
            if (this.timers[id]) {
                clearTimeout(this.timers[id]);
                delete this.timers[id];
            }
        },
        remove(id) {
            this.clearTimer(id);
            this.toasts = this.toasts.filter((toast) => toast.id !== id);
        },
        removeLatest() {
            if (this.toasts.length > 0) {
                this.remove(this.toasts[this.toasts.length - 1].id);
            }
        },
    }"
    @selaras-toast.window="add($event.detail?.message ?? '', $event.detail?.type ?? 'info')"
    @keydown.escape.window="removeLatest()"
    class="pointer-events-none fixed top-4 inset-x-4 sm:inset-x-auto sm:right-4 z-50 sm:w-full sm:max-w-sm space-y-2.5"
    aria-live="polite"
    aria-atomic="false"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-2"
            x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @mouseenter="clearTimer(toast.id)"
            @mouseleave="startTimer(toast.id, toast.type === 'error' ? 7000 : 5000)"
            :role="toast.type === 'error' ? 'alert' : 'status'"
            :class="styles[toast.type]?.wrapper ?? styles.info.wrapper"
            class="pointer-events-auto flex items-start gap-3 rounded-xl border p-4 shadow-sm"
        >
            <div class="mt-0.5 shrink-0" :class="styles[toast.type]?.badge ?? styles.info.badge" aria-hidden="true">
                <template x-if="toast.type === 'success'">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                    </svg>
                </template>
                <template x-if="toast.type === 'error'">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                    </svg>
                </template>
                <template x-if="toast.type === 'warning'">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                    </svg>
                </template>
                <template x-if="toast.type === 'info'">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd" />
                    </svg>
                </template>
            </div>

            <p class="flex-1 text-sm font-medium leading-5" x-text="toast.message"></p>

            <button
                type="button"
                @click="remove(toast.id)"
                aria-label="Tutup notifikasi"
                :class="styles[toast.type]?.ring ?? styles.info.ring"
                class="shrink-0 rounded-md p-1 opacity-75 transition hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-offset-2"
            >
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                </svg>
            </button>
        </div>
    </template>
</div>
