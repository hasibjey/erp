<x-slot name="css">
    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 0.4cm;
            }

            /* Portrait single invoice per page */
            body {
                margin: 0;
            }

            .invoice-page {
                page-break-after: always;
            }

            .no-print {
                display: none;
            }

            footer {
                position: fixed;
                bottom: 5%;
                left: 0;
                right: 0;
            }
        }
    </style>
</x-slot>

@php
    // Example products
    $products = $purchase?->purchaseItems->toArray() ?? [];
    $items = 22;
    $everyPage = 21;
    $lastPage = 18;

    // Split products into multiple pages
    $pages = [];
    $index = 0;
    $total = count($products);

    while ($index < $total) {
        $remaining = $total - $index;
        $perPage = $remaining <= $lastPage ? $lastPage : $everyPage; // last page 16 items, others 20
        $pages[] = array_slice($products, $index, $perPage);
        $index += $perPage;
    }
@endphp

<div class="flex flex-col gap-4">
    @foreach ($pages as $pageIndex => $pageProducts)
        @php $isLastPage = $pageIndex === count($pages) - 1; @endphp

        <div class="invoice-page bg-white p-6 rounded-md w-[21cm] m-auto">

            <!-- Header -->
            <header class="border-b-2 border-gray-500 pb-2 mb-2">
                <section class="flex gap-2">
                    <div class="w-40">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="object-cover">
                    </div>
                    <div class="flex flex-col justify-end text-end w-[80%]">
                        <p class="border-b border-gray-300 pb-1 text-2xl">Powering the Next-Gen Shopping Experience
                        </p>
                        <div class="text-sm mt-2">
                            <p>Email: zarfcart@gmail.com</p>
                            <p>Hotline: 01945907007</p>
                        </div>
                    </div>
                </section>

                <section class="flex items-start gap-2 mt-3 text-sm">
                    <table class="text-gray-800 w-1/2">
                        <tr>
                            <th class="text-start w-[30%] pb-2">Name:</th>
                            <td>{{ $purchase->supplier->name }}</td>
                        </tr>
                        <tr>
                            <th class="text-start w-[30%] pb-2">Phone:</th>
                            <td>{{ $purchase->supplier->phone }}</td>
                        </tr>
                        <tr class="h-[80px]">
                            <th class="text-start w-[30%] pb-2 align-top">Address:</th>
                            <td class="align-top">
                                {{ $purchase->supplier->address }}
                            </td>
                        </tr>
                    </table>
                </section>
            </header>

            <!-- Table -->
            <main>
                <table class="w-full border border-black text-sm">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="border border-black px-2 py-1 text-left w-[5%]">#</th>
                            <th class="border border-black px-2 py-1 text-left w-[60%]">Product</th>
                            <th class="border border-black px-2 py-1 text-center w-[10%]">Qty</th>
                            <th class="border border-black px-2 py-1 text-right w-[10%]">Price</th>
                            <th class="border border-black px-2 py-1 text-right w-[15%]">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($purchase->purchaseItems as $key => $product)
                            <tr>
                                <td class="border border-black px-2 py-1">{{ $key + 1 + $pageIndex * $everyPage }}</td>
                                <td class="border border-black px-2 py-1">{{ $product->item->name }}</td>
                                <td class="border border-black px-2 py-1 text-center">{{ $product->quantity }}</td>
                                <td class="border border-black px-2 py-1 text-right">
                                    {{ number_format($product->rate, 2) }}
                                </td>
                                <td class="border border-black px-2 py-1 text-right">
                                    {{ number_format($product->price, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </main>

            <!-- Footer -->
            <footer class="border-t-2 mt-[22px] pt-1 text-center text-sm text-gray-500">
                <div class="flex justify-between">
                    <p>Authority Signature</p>
                    <p>Customer Signature</p>
                </div>
                Thank you for your business! | Hasib Corp © 2025
            </footer>

        </div>
    @endforeach
</div>
