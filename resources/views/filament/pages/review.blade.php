<x-filament::page>
    <div class="space-y-6">

        <!-- Header -->
        <x-filament::section>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="font-semibold">Agrovet:</span>
                    {{ $record->agrovet->name }}
                </div>

                <div>
                    <span class="font-semibold">Requested By:</span>
                    {{ $record->requester->name }}
                </div>

                <div>
                    <span class="font-semibold">Status:</span>
                    {{ ucfirst(str_replace('_', ' ', $record->status)) }}
                </div>

                <div>
                    <span class="font-semibold">Requested On:</span>
                    {{ $record->created_at->format('d M Y H:i') }}
                </div>
            </div>
        </x-filament::section>

        <!-- Items Table -->
        <x-filament::section>
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 text-left border">Item</th>
                            <th class="px-3 py-2 text-right border">Qty</th>
                            <th class="px-3 py-2 text-right border">Base Price</th>
                            <th class="px-3 py-2 text-right border">Negotiated Price</th>
                            <th class="px-3 py-2 text-right border">Line Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($record->items as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 border">
                                    {{ $item->inventoryItem->name }}
                                </td>

                                <td class="px-3 py-2 border text-right">
                                    {{ $item->quantity_requested }}
                                </td>

                                <td class="px-3 py-2 border text-right">
                                    KES {{ number_format($item->base_price, 2) }}
                                </td>

                                <td class="px-3 py-2 border text-right">
                                    KES {{ number_format($item->negotiated_price, 2) }}
                                </td>

                                <td class="px-3 py-2 border text-right font-semibold">
                                    KES {{ number_format($item->line_total, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 text-right font-bold">
                Total Value:
                <span class="text-lg">
                    KES {{ number_format($record->total_amount, 2) }}
                </span>
            </div>
        </x-filament::section>

    </div>
</x-filament::page>
