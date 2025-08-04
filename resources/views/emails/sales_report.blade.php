<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; }
    </style>
</head>
<body>
    <h2>Sales Report for {{ $tenantName }}</h2>

   <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Business</th>
                <th>Products Sold</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $index => $sale)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $sale->visit?->visit?->business_name ?? 'N/A' }}</td>
                    <td>
                    <ul>
                    @foreach($sale->saleProducts as $product)
                        @php
                            $unitPrice = $product->product->price ?? 0;
                            $quantity = $product->quantity ?? 0;
                            $total = $unitPrice * $quantity;
                        @endphp
                    <li>
                        {{ $product->product->product_name ?? 'N/A' }}<br>
                        Qty: {{ $quantity }}<br>
                        Price: {{ number_format($unitPrice) }}<br>
                        Amount: {{ number_format($total) }}
                    </li>
                    @endforeach
                    </ul>
                    </td>
                    <td>{{ $sale->created_at->format('Y-m-d') }}</td>
                </tr>
            @endforeach

        </tbody>
    </table>
</body>
</html>
