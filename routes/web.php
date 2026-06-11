<?php

use Illuminate\Support\Facades\Route;

$menus = [
    ['name' => 'Aren Latte', 'description' => 'Espresso lembut, susu segar, dan gula aren premium.', 'price' => 'Rp28.000', 'category' => 'Coffee', 'image' => 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?auto=format&fit=crop&w=640&q=70'],
    ['name' => 'Cappuccino', 'description' => 'Espresso klasik dengan foam susu yang halus dan creamy.', 'price' => 'Rp26.000', 'category' => 'Coffee', 'image' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?auto=format&fit=crop&w=640&q=70'],
    ['name' => 'Manual Brew', 'description' => 'Seduhan filter dengan karakter kopi yang bersih dan aromatik.', 'price' => 'Rp30.000', 'category' => 'Coffee', 'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=640&q=70'],
    ['name' => 'Matcha Latte', 'description' => 'Matcha premium dengan susu segar, manis seimbang.', 'price' => 'Rp29.000', 'category' => 'Non Coffee', 'image' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=640&q=70'],
    ['name' => 'Chocolate Signature', 'description' => 'Cokelat pekat dengan tekstur creamy dan aroma hangat.', 'price' => 'Rp27.000', 'category' => 'Non Coffee', 'image' => 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?auto=format&fit=crop&w=640&q=70'],
    ['name' => 'Lychee Tea', 'description' => 'Teh segar dengan aroma leci dan aftertaste ringan.', 'price' => 'Rp24.000', 'category' => 'Non Coffee', 'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=640&q=70'],
];

$gallery = [
    'https://images.unsplash.com/photo-1507914372368-b2b085b925a1?auto=format&fit=crop&w=640&q=70',
    'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=640&q=70',
    'https://images.unsplash.com/photo-1521017432531-fbd92d768814?auto=format&fit=crop&w=640&q=70',
    'https://images.unsplash.com/photo-1493857671505-72967e2e2760?auto=format&fit=crop&w=640&q=70',
    'https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=640&q=70',
    'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=640&q=70',
    'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=640&q=70',
    'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=640&q=70',
];

Route::get('/', fn () => view('home', [
    'menus' => array_slice($menus, 0, 3),
    'gallery' => array_slice($gallery, 0, 4),
]))->name('home');

Route::get('/menu', fn () => view('menu', ['menus' => $menus]))->name('menu');
Route::get('/galeri', fn () => view('galeri', ['gallery' => $gallery]))->name('galeri');
