<x-layout>
    <x-slot:navActions>
        <span class="text-sm text-gray-600 hidden sm:inline">{{ Auth::user()->name }}</span>
        <a href="{{ route('profile.show') }}"
           class="w-8 h-8 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold text-sm hover:bg-orange-600 transition">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="text-sm bg-red-50 text-red-600 hover:bg-red-100 px-4 py-2 rounded-lg font-semibold transition">
                Log Out
            </button>
        </form>
    </x-slot:navActions>

    <div class="max-w-2xl mx-auto w-full">

        @if (session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">My Subscriptions</h1>
            <a href="{{ route('subscriptions.create') }}"
               class="flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                <span>+</span>
                <span class="hidden sm:inline">Add Subscription</span>
                <span class="sm:hidden">Add</span>
            </a>
        </div>

        {{-- Tabs --}}
        @php $tab = request('tab', 'due'); @endphp
        <div class="flex border-b border-gray-200 mb-5">
           <a href="{{ route('subscriptions.index', array_merge(request()->query(), ['tab' => 'due'])) }}"
            class="px-5 py-2.5 text-sm font-semibold border-b-2 transition
                    {{ $tab === 'due' ? 'border-orange-500 text-orange-500' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Subs Due
            </a>
            <a href="{{ route('subscriptions.index', array_merge(request()->query(), ['tab' => 'saved'])) }}"
            class="px-5 py-2.5 text-sm font-semibold border-b-2 transition
                    {{ $tab === 'saved' ? 'border-orange-500 text-orange-500' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Subs Saved
            </a>
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('subscriptions.index') }}" class="mb-5">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="search" name="q" value="{{ request('q') }}"
                   placeholder="Search subscriptions…"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
        </form>

        {{-- List --}}
        @if ($subscriptions->isEmpty())
            <div class="text-center py-16 text-gray-400">
                @if ($tab === 'due')
                    <p class="text-base font-medium">No subscriptions due within 7 days.</p>
                    <p class="text-sm mt-1">You're all caught up!</p>
                @else
                    <p class="text-base font-medium">No subscriptions yet.</p>
                    <p class="text-sm mt-1">Tap <strong>Add Subscription</strong> to get started.</p>
                @endif
            </div>
        @else
            <ul class="space-y-2">
                @foreach ($subscriptions as $sub)
                <li class="flex items-center gap-3 p-4 bg-white rounded-xl border shadow-sm transition
                    {{ $tab === 'due'
                        ? 'border-l-4 border-l-orange-400 border-gray-200 hover:border-l-orange-500'
                        : 'border-gray-200 hover:border-orange-300' }}">

                    @if ($tab === 'due')
                        <form method="POST" action="{{ route('subscriptions.destroy', $sub) }}" class="flex-shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                onclick="this.classList.add('bg-orange-500','border-orange-500'); setTimeout(() => this.closest('form').submit(), 300)"
                                class="w-5 h-5 rounded-full border-2 border-gray-300 hover:border-orange-500 cursor-pointer transition flex-shrink-0 bg-white">
                            </button>
                        </form>
                    @endif

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <div class="font-semibold text-gray-900 text-sm truncate">{{ $sub->name }}</div>
                            @if ($tab === 'due' && $sub->next_billing_date)
                            @php
                                $today = now()->startOfDay();
                                $billingDay = $sub->next_billing_date->copy()->startOfDay();
                                $daysLeft = (int) $today->diffInDays($billingDay, false);
                                $dueTime = $sub->next_billing_date->copy()->endOfDay()->format('g:ia');
                            @endphp
                            @if ($daysLeft <= 0)
                                <span class="text-xs font-semibold bg-red-100 text-red-600 px-2 py-0.5 rounded-full">Due by {{ $dueTime }} today</span>
                            @elseif ($daysLeft === 1)
                                <span class="text-xs font-semibold bg-orange-100 text-orange-600 px-2 py-0.5 rounded-full">Due by {{ $dueTime }} tomorrow</span>
                            @else
                                <span class="text-xs font-semibold bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full">Due {{ $sub->next_billing_date->format('M j') }}</span>
                            @endif
                        @endif
                        </div>
                        <div class="text-xs text-gray-500 mt-0.5">
                            {{ ucfirst($sub->billing_cycle) }}
                            @if ($sub->category) · {{ $sub->category }} @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3 flex-shrink-0">
                        <span class="font-bold text-gray-900 text-sm">${{ number_format($sub->cost, 2) }}</span>
                        <a href="{{ route('subscriptions.edit', $sub) }}"
                        class="text-sm text-orange-500 hover:text-orange-600 font-semibold">Edit</a>
                    </div>
                </li>
                @endforeach
            </ul>

            {{-- Pagination --}}
            @if ($subscriptions->hasPages())
                <div class="mt-6">{{ $subscriptions->appends(request()->query())->links() }}</div>
            @endif

            {{-- Total --}}
            <div class="mt-5 flex items-center justify-between bg-white rounded-xl border border-gray-200 px-5 py-4 shadow-sm">
                <span class="font-bold text-gray-900">Monthly Total</span>
                <span class="text-lg font-bold text-orange-500">${{ number_format($totalPerMonth, 2) }}</span>
            </div>
        @endif
    </div>
</x-layout>