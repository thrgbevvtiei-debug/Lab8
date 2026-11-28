<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-900">
                    Вітаємо, <strong>{{ $user->name }}</strong>!
                </p>
                <p class="text-gray-600 text-sm mt-1">
                    {{ $user->email }} · з нами з {{ $user->created_at->format('d.m.Y') }}
                </p>
                <p class="text-gray-700 mt-3">
                    Додано вами автомобілів: <strong>{{ $cars->total() }}</strong>
                </p>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Мої автомобілі</h3>
                    <a href="{{ route('cars.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-700">
                        + Додати авто
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="px-3 py-2">#</th>
                            <th class="px-3 py-2">Авто</th>
                            <th class="px-3 py-2">Назва ({{ strtoupper(app()->getLocale()) }})</th>
                            <th class="px-3 py-2">Рік</th>
                            <th class="px-3 py-2">Ціна, $</th>
                            <th class="px-3 py-2">Опцій</th>
                            <th class="px-3 py-2">Дії</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($cars as $car)
                            <tr class="border-b">
                                <td class="px-3 py-2">{{ $cars->firstItem() + $loop->index }}</td>
                                <td class="px-3 py-2">
                                    <a href="{{ route('cars.show', $car) }}" class="text-indigo-600 hover:underline">
                                        {{ $car->brand }} {{ $car->model }}
                                    </a>
                                </td>
                                <td class="px-3 py-2">{{ $car->title }}</td>
                                <td class="px-3 py-2">{{ $car->year }}</td>
                                <td class="px-3 py-2">{{ number_format($car->price, 0, '.', ' ') }}</td>
                                <td class="px-3 py-2">{{ $car->features_count }}</td>
                                <td class="px-3 py-2">
                                    <a href="{{ route('cars.edit', $car) }}" class="text-indigo-600 hover:underline">Редагувати</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-3 py-4 text-center text-gray-500">
                                    Ви ще не додали жодного авто.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $cars->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
