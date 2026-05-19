<x-layout title="Notifications">

    <x-slot:aside>
        <!-- Sidebar -->
        <div class="h-16 flex items-center px-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <x-icons name="lightning" class="w-5 h-5 text-white" />
                </div>
                <span class="text-lg font-semibold text-primary">Faculty</span>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <h3 class="text-md font-semibold text-accent mb-4">Dashboard Menu</h3>

            <x-nav-link href="{{ route('faculty.dashboard') }}" icon="home">Home</x-nav-link>
            <x-nav-link href="{{ route('faculty.classes') }}" icon="classes">Classes</x-nav-link>

            <h3 class="text-md font-semibold text-accent mt-8 mb-4">Information Menu</h3>

            <x-nav-link href="{{ route('faculty.grades') }}" icon="chart-bar">Grades</x-nav-link>
            <x-nav-link href="{{ route('faculty.schedule') }}" icon="calendar">Schedule</x-nav-link>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-primary/10">
            <a href="#"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-primary/70 hover:bg-primary/5 hover:text-primary">
                <x-icons name="cog" class="w-5 h-5" />
                <span class="font-medium">Settings</span>
            </a>
        </div>
    </x-slot:aside>

    <!-- Page Header Banner -->
    <div>
        <div
            class="px-4 py-8 mt-6 ml-6 bg-linear-to-br from-accent to-primary/50 rounded-l-lg shadow-lg border border-secondary">
            <h2 class="text-secondary text-2xl font-bold">Notifications</h2>
            <p class="text-secondary/80 font-semibold">
                You have {{ $unreadCount }} unread notification{{ $unreadCount !== 1 ? 's' : '' }}.
            </p>
        </div>
    </div>

    <div class="m-6 space-y-6">

        <!-- Controls Row -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <!-- Filter tabs -->
                <a href="{{ route('notifications.index') }}" @class([
                    'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                    'bg-primary text-white' => !request('filter'),
                    'text-primary/70 hover:bg-secondary' => request('filter'),
                ])>
                    All
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" @class([
                    'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                    'bg-primary text-white' => request('filter') === 'unread',
                    'text-primary/70 hover:bg-secondary' => request('filter') !== 'unread',
                ])>
                    Unread
                    @if ($unreadCount > 0)
                        <span class="ml-1 bg-accent text-white text-xs font-bold px-1.5 py-0.5 rounded-full">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'read']) }}" @class([
                    'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                    'bg-primary text-white' => request('filter') === 'read',
                    'text-primary/70 hover:bg-secondary' => request('filter') !== 'read',
                ])>
                    Read
                </a>
            </div>

            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg border border-secondary text-sm font-medium text-primary hover:bg-secondary transition-colors">
                        <x-icons name="check-circle" class="w-4 h-4" />
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>

        <!-- Notifications List -->
        <div class="bg-white rounded-xl shadow-lg border border-secondary overflow-hidden">

            @if ($notifications->isEmpty())
                <!-- Empty State -->
                <div class="flex flex-col items-center justify-center py-20 text-primary/40 gap-3">
                    <div class="w-14 h-14 bg-secondary rounded-full flex items-center justify-center">
                        <x-icons name="bell" class="w-7 h-7 text-primary/30" />
                    </div>
                    <p class="text-base font-medium text-primary/50">You're all caught up!</p>
                    <p class="text-sm text-primary/30">No notifications to show.</p>
                </div>
            @else
                <div class="divide-y divide-secondary/50">
                    @foreach ($notifications as $notification)
                        <div @class([
                            'flex items-start gap-4 px-6 py-4 hover:bg-secondary/30 transition-colors group',
                            'bg-accent/5' => is_null($notification->read_at),
                        ])>
                            <!-- Icon -->
                            <div
                                class="mt-0.5 flex-shrink-0 w-10 h-10 rounded-full bg-accent/10 flex items-center justify-center">
                                <x-icons name="bell" class="w-5 h-5 text-accent" />
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-primary leading-snug">
                                    {{ $notification->data['message'] }}
                                </p>
                                <p class="text-xs text-primary/40 mt-1">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>

                            <!-- Right side: unread dot + actions -->
                            <div class="flex items-center gap-3 flex-shrink-0">
                                @if (is_null($notification->read_at))
                                    <span class="w-2 h-2 rounded-full bg-accent"></span>
                                @endif

                                <div
                                    class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    @if (is_null($notification->read_at))
                                        <form method="POST"
                                            action="{{ route('notifications.read', $notification->id) }}">
                                            @csrf
                                            <button type="submit" title="Mark as read"
                                                class="p-1.5 rounded-lg text-primary/50 hover:text-primary hover:bg-secondary transition-colors">
                                                <x-icons name="check-circle" class="w-4 h-4" />
                                            </button>
                                        </form>
                                    @endif

                                    @if (!empty($notification->data['url']))
                                        <a href="{{ $notification->data['url'] }}" title="Go to page"
                                            class="p-1.5 rounded-lg text-primary/50 hover:text-primary hover:bg-secondary transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if ($notifications->hasPages())
                    <div class="px-6 py-4 border-t border-secondary">
                        {{ $notifications->links() }}
                    </div>
                @endif
            @endif
        </div>

    </div>

</x-layout>
