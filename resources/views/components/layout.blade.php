@props(['aside' => '', 'title' => ''])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body class="min-h-screen bg-white font-sans antialiased">

    <div class="flex bg-gray-100 h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-secondary border-r border-primary/10 flex flex-col fixed h-full">
            {{ $aside }}
        </aside>

        <div class="flex-1 ml-64 flex flex-col">
            <!-- Navbar -->
            <header
                class="h-16 bg-white border-b border-secondary flex items-center justify-between px-6 sticky top-0 z-10">
                <!-- Left side -->
                <div class="flex items-center gap-4">
                    <h2 class="text-lg font-semibold text-primary"></h2>
                </div>

                <!-- Right side -->
                <div class="flex items-center gap-4">

                    <!-- Notifications -->
                    <div class="relative" x-data="notificationsDropdown()" x-init="init()">

                        <!-- Bell Button -->
                        <button @click="toggle()"
                            class="relative p-2 text-primary/70 hover:text-primary hover:bg-secondary rounded-lg transition">
                            <x-icons name="bell" class="w-5 h-5" />
                            <span x-show="unreadCount > 0"
                                class="absolute top-1 right-1 w-2 h-2 bg-accent rounded-full animate-pulse"></span>
                        </button>

                        <!-- Dropdown Panel -->
                        <div x-cloak x-show="open" @click.outside="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-80 bg-white border border-secondary rounded-xl shadow-xl z-20 overflow-hidden">

                            <!-- Header -->
                            <div class="flex items-center justify-between px-4 py-3 border-b border-secondary/30">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-semibold text-primary">Notifications</span>
                                    <span x-show="unreadCount > 0"
                                        class="text-xs bg-accent text-white font-bold px-1.5 py-0.5 rounded-full"
                                        x-text="unreadCount"></span>
                                </div>
                                <button x-show="unreadCount > 0" @click="markAllRead()"
                                    class="text-xs text-accent hover:underline transition">
                                    Mark all as read
                                </button>
                            </div>

                            <!-- Notification List -->
                            <div class="max-h-80 overflow-y-auto divide-y divide-secondary/20">

                                <!-- Loading State -->
                                <template x-if="loading">
                                    <div class="flex items-center justify-center py-8 text-primary/40 text-sm gap-2">
                                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z">
                                            </path>
                                        </svg>
                                        Loading...
                                    </div>
                                </template>

                                <!-- Empty State -->
                                <template x-if="!loading && notifications.length === 0">
                                    <div class="flex flex-col items-center justify-center py-10 text-primary/40 gap-2">
                                        <x-icons name="bell" class="w-8 h-8" />
                                        <span class="text-sm">You're all caught up!</span>
                                    </div>
                                </template>

                                <!-- Notification Items -->
                                <template x-if="!loading && notifications.length > 0">
                                    <div>
                                        <template x-for="notif in notifications" :key="notif.id">

                                            <div @click="markRead(notif)"
                                                :class="notif.read_at ? 'bg-white' : 'bg-accent/5'"
                                                class="flex items-start gap-3 px-4 py-3 hover:bg-secondary/50 cursor-pointer transition group">

                                                <!-- Icon Badge -->
                                                <div
                                                    class="mt-0.5 flex-shrink-0 w-8 h-8 rounded-full bg-accent/10 flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-accent" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                    </svg>
                                                </div>

                                                <!-- Content -->
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm text-primary leading-snug"
                                                        x-text="notif.data.message">
                                                    </p>
                                                    <p class="text-xs text-primary/40 mt-1"
                                                        x-text="timeAgo(notif.created_at)">
                                                    </p>
                                                </div>

                                                <!-- Unread dot -->
                                                <div x-show="!notif.read_at"
                                                    class="mt-1.5 flex-shrink-0 w-2 h-2 rounded-full bg-accent">
                                                </div>
                                            </div>

                                        </template>
                                    </div>
                                </template>


                            </div>

                            <!-- Footer -->
                            <div class="border-t border-secondary/30 px-4 py-2.5 text-center">
                                <a href="{{ route('notifications.index') }}"
                                    class="text-xs text-accent hover:underline transition">
                                    View all notifications
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Account Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                            class="flex items-center gap-3 p-1.5 hover:bg-secondary rounded-lg transition">
                            <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=faculty" alt="Avatar"
                                class="w-8 h-8 rounded-full bg-secondary">
                            <div class="text-left">
                                @if (auth()->user()->role === 'teacher')
                                    <p class="text-sm font-medium text-primary">
                                        {{ auth()->user()->teacher->first_name . ' ' . auth()->user()->teacher->last_name ?? 'User' }}
                                    </p>
                                    <p class="text-xs text-accent">
                                        {{ auth()->user()->role === 'teacher' ? 'Faculty' : 'Teacher' }}</p>
                                @elseif (auth()->user()->role === 'admin')
                                    <p class="text-sm font-medium text-primary">
                                        {{ auth()->user()->student->name ?? 'User' }}
                                    </p>
                                    <p class="text-xs text-accent">
                                        {{ auth()->user()->role }}</p>
                                @else
                                    <p class="text-sm font-medium text-primary">
                                        {{ auth()->user()->student->first_name . ' ' . auth()->user()->student->last_name ?? 'User' }}
                                    </p>
                                    <p class="text-xs text-accent">
                                        {{ auth()->user()->role }}</p>
                                @endif

                            </div>
                            <x-icons name="chevron-down"
                                class="w-4 h-4 text-primary/70 transition-transform duration-200"
                                x-bind:class="open ? 'rotate-180' : ''" />
                        </button>

                        <div x-cloak x-show="open" @click.outside="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-48 bg-white border border-secondary rounded-lg shadow-lg z-20">
                            <div class="py-2">
                                <div class="px-4 py-2 border-b border-secondary/20">
                                    <p class="text-xs text-accent">Signed in as</p>
                                    <p class="text-sm font-medium text-primary">{{ auth()->user()->email }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-primary hover:bg-secondary transition">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto">
                {{ $slot }}
            </main>

        </div>

    </div>

    <script>
        function notificationsDropdown() {
            return {
                open: false,
                loading: false,
                notifications: [],
                unreadCount: 0,

                init() {
                    this.fetchNotifications();
                    // Poll every 60 seconds for new notifications
                    setInterval(() => this.fetchNotifications(), 60000);
                },

                toggle() {
                    this.open = !this.open;
                    if (this.open && this.notifications.length === 0) {
                        this.fetchNotifications();
                    }
                },

                async fetchNotifications() {
                    this.loading = true;
                    try {
                        const res = await fetch('/notifications/fetch', {
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });
                        const data = await res.json();
                        this.notifications = data.notifications;
                        this.unreadCount = data.unread_count;
                    } catch (e) {
                        console.error('Failed to fetch notifications', e);
                    } finally {
                        this.loading = false;
                    }
                },

                async markRead(notif) {
                    if (!notif.read_at) {
                        notif.read_at = new Date().toISOString();
                        this.unreadCount = Math.max(0, this.unreadCount - 1);
                        await fetch(`/notifications/${notif.id}/read`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });
                    }
                    if (notif.data.url) window.location.href = notif.data.url;
                },

                async markAllRead() {
                    this.notifications.forEach(n => n.read_at = n.read_at ?? new Date().toISOString());
                    this.unreadCount = 0;
                    await fetch('/notifications/read-all', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                },

                timeAgo(dateStr) {
                    const diff = Math.floor((Date.now() - new Date(dateStr)) / 1000);
                    if (diff < 60) return 'Just now';
                    if (diff < 3600) return `${Math.floor(diff / 60)}m ago`;
                    if (diff < 86400) return `${Math.floor(diff / 3600)}h ago`;
                    return `${Math.floor(diff / 86400)}d ago`;
                }
            }
        }
    </script>

</body>

</html>
