<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bond Duration Calculator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">
<div class="max-w-3xl mx-auto mt-10 p-8 bg-white shadow rounded-2xl">
    <h1 class="text-2xl font-semibold mb-6 text-center">Macaulay & Modified Duration Calculator</h1>

    <form method="POST" action="{{ route('calculate') }}" class="grid grid-cols-2 gap-4 mb-6">
        @csrf
        <input name="coupon_rate" type="number" step="0.01" placeholder="Coupon Rate (%)" required class="p-2 border rounded">
        <input name="yield" type="number" step="0.01" placeholder="Yield (%)" required class="p-2 border rounded">
        <input name="face_value" type="number" step="0.01" placeholder="Face Value" required class="p-2 border rounded">
        <input name="years" type="number" placeholder="Years to Maturity" required class="p-2 border rounded">
        <button type="submit" class="col-span-2 bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Calculate</button>
    </form>

    <form method="POST" action="{{ route('upload') }}" enctype="multipart/form-data" class="text-center mb-6">
        @csrf
        <input type="file" name="csv" accept=".csv" required class="mb-2">
        <button type="submit" class="bg-green-600 text-white p-2 rounded hover:bg-green-700">Upload CSV</button>
        <p class="text-sm text-gray-500 mt-1">CSV headers: coupon_rate,yield,face_value,years</p>
    </form>

    @if(isset($results))
        <table class="w-full mt-6 border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2">Coupon</th>
                    <th>Yield</th>
                    <th>Face</th>
                    <th>Years</th>
                    <th>Macaulay</th>
                    <th>Modified</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($results as $r)
                    <tr class="border-t text-center">
                        <td class="p-1">{{ $r['coupon_rate'] }}</td>
                        <td>{{ $r['yield'] }}</td>
                        <td>{{ $r['face_value'] }}</td>
                        <td>{{ $r['years'] }}</td>
                        <td>{{ $r['macaulay'] }}</td>
                        <td>{{ $r['modified'] }}</td>
                        <td>${{ $r['price'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if(isset($portfolioValue))
            <div class="bg-green-50 mt-4 p-4 rounded text-center">
                <h2 class="font-semibold">Portfolio Value: 
                    <span class="text-green-700">${{ $portfolioValue }}</span>
                </h2>
            </div>
    @endif
    @endif
</div>
</body>
</html>

