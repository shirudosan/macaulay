<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BondController extends Controller
{
    public function index()
    {
        return view('bond');
    }

    public function calculate(Request $request)
    {
        $data = [
            'coupon_rate' => $request->coupon_rate,
            'yield' => $request->yield,
            'face_value' => $request->face_value,
            'years' => $request->years
        ];

        $result = $this->computeDuration($data);

        return view('bond', ['result' => $result]);
    }

public function upload(Request $request)
{
    $file = $request->file('csv');
    $rows = array_map('str_getcsv', file($file->getRealPath()));
    $headers = array_map(fn($h) => strtolower(trim($h)), array_shift($rows)); // normalize headers

    $results = [];
    $portfolioValue = 0;

    foreach ($rows as $row) {
        if (count($row) != count($headers)) continue; // skip malformed rows
        $data = array_combine($headers, $row);

        // default-safe access
        $data = [
            'coupon_rate' => $data['coupon_rate'] ?? 0,
            'yield' => $data['yield'] ?? 0,
            'face_value' => $data['face_value'] ?? 0,
            'years' => $data['years'] ?? 0,
        ];

        $result = $this->computeDuration($data);
        $results[] = $result;
        $portfolioValue += $result['price'];
    }

    return view('bond', [
        'results' => $results,
        'portfolioValue' => round($portfolioValue, 2),
    ]);
}

    private function computeDuration($data)
    {
        $couponRate = $data['coupon_rate'] / 100;
        $yield = $data['yield'] / 100;
        $FV = $data['face_value'];
        $n = $data['years'];

        $coupon = $FV * $couponRate;
        $price = 0;
        $weightedPV = 0;

        for ($t = 1; $t <= $n; $t++) {
            $cf = ($t == $n) ? ($coupon + $FV) : $coupon;
            $pv = $cf / pow(1 + $yield, $t);
            $price += $pv;
            $weightedPV += $t * $pv;
        }

        $macaulay = $weightedPV / $price;
        $modified = $macaulay / (1 + $yield);

        return [
            'coupon_rate' => $data['coupon_rate'],
            'yield' => $data['yield'],
            'face_value' => $data['face_value'],
            'years' => $data['years'],
            'macaulay' => round($macaulay, 4),
            'modified' => round($modified, 4),
            'price' => round($price, 2),
        ];
    }
}

