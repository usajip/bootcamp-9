<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // $records = []; // Example array of records
        $products = [
            [
                'title' => 'Product 1',
                'description' => 'Description for Product 1',
                'image' => 'https://via.placeholder.com/150',
                'link' => '#'
            ],
            [
                'title' => 'Product 2',
                'description' => 'Description for Product 2',
                'image' => 'https://via.placeholder.com/150',
                'link' => '#'
            ],
            // Add more products as needed
        ];
        return view('home',
            compact('products')
        );

        // return view('home', [
        //     'products' => $products
        // ]);
    }

    public function finalSkor(Request $request)
    {
        $score = $request->input('score');

        // Validate the score input
        if (!is_numeric($score) || $score < 0 || $score > 100) {
            return redirect()->back()->withErrors(['score' => 'Please enter a valid score between 0 and 100.']);
        }

        // Determine the grade based on the score
        if($score < 50) {
            $score = 'E';
        } elseif($score < 60) {
            $score = 'D';
        } elseif($score < 70) {
            $score = 'C';
        } elseif($score < 80) {
            $score = 'B';
        } else {
            $score = 'A';
        }

        return $score;
    }
}
