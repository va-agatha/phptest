<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Featured Products Catalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8 min-h-screen">

<?php
$json_data='[
    {"id": 1, "name": "Premium Wireless Headset", "description": "Experience crystal-clear audio with superior noise cancellation and all-day comfort.", "price": 1499.00, "imageUrl": "https://placehold.co/600x400/29323c/FFF?text=Headset"},
    {"id": 2, "name": "4K Portable Monitor", "description": "Ultra-slim, high-definition monitor perfect for travel and second screen productivity.", "price": 5499.00, "imageUrl": "https://placehold.co/600x400/10b981/FFF?text=Monitor"},
    {"id": 3, "name": "Ergonomic Mechanical Keyboard", "description": "Tactile keys, customizable backlighting, and a wrist rest for maximum comfort.", "price": 2999.00, "imageUrl": "https://placehold.co/600x400/3b82f6/FFF?text=Keyboard"},
    {"id": 4, "name": "Gaming Mouse Pad XXL", "description": "Oversized, anti-slip surface for professional gaming precision and comfort.", "price": 799.00, "imageUrl": "https://placehold.co/600x400/f59e0b/FFF?text=Mouse+Pad"},
    {"id": 5, "name": "Noise Cancelling Earbuds", "description": "Compact design with powerful sound and true wireless connectivity.", "price": 3200.00, "imageUrl": "https://placehold.co/600x400/ef4444/FFF?text=Earbuds"},
    {"id": 6, "name": "Webcam 1080p HD", "description": "High-definition video calling with auto-focus and built-in privacy shutter.", "price": 1250.00, "imageUrl": "https://placehold.co/600x400/8b5cf6/FFF?text=Webcam"},
    {"id": 7, "name": "Laptop Cooling Stand", "description": "Adjustable height stand with dual fans to prevent overheating during heavy use.", "price": 950.00, "imageUrl": "https://placehold.co/600x400/06b6d4/FFF?text=Cooler"},
    {"id": 8, "name": "Portable SSD 1TB", "description": "Blazing-fast external storage for backups and large media files.", "price": 4800.00, "imageUrl": "https://placehold.co/600x400/fbbf24/FFF?text=SSD"},
    {"id": 9, "name": "Smart Home Hub Gen 3", "description": "Central control unit for all connected devices and automation routines.", "price": 3500.00, "imageUrl": "https://placehold.co/600x400/a855f7/FFF?text=Hub"},
    {"id": 10, "name": "Premium Gaming Chair", "description": "Ergonomic design with lumbar support for extended gaming sessions.", "price": 8999.00, "imageUrl": "https://placehold.co/600x400/22c55e/FFF?text=Chair"},
    {"id": 11, "name": "E-Reader Paperwhite", "description": "Glare-free screen and adjustable light for comfortable reading day or night.", "price": 4500.00, "imageUrl": "https://placehold.co/600x400/10b981/FFF?text=E-Reader"},
    {"id": 12, "name": "Digital Drawing Tablet", "description": "High-pressure sensitivity for artists and graphic designers.", "price": 6200.00, "imageUrl": "https://placehold.co/600x400/3b82f6/FFF?text=Tablet"},
    {"id": 13, "name": "Portable Bluetooth Speaker", "description": "Waterproof design with 24-hour battery life and deep bass.", "price": 2100.00, "imageUrl": "https://placehold.co/600x400/ef4444/FFF?text=Speaker"},
    {"id": 14, "name": "USB-C Travel Dock", "description": "All-in-one hub with HDMI, USB 3.0, and PD charging pass-through.", "price": 1800.00, "imageUrl": "https://placehold.co/600x400/f59e0b/FFF?text=Dock"},
    {"id": 15, "name": "Privacy Screen Filter", "description": "Limits viewing angle to 60 degrees, protecting your confidential data.", "price": 1150.00, "imageUrl": "https://placehold.co/600x400/8b5cf6/FFF?text=Filter"},
    {"id": 16, "name": "Mesh Wi-Fi System (3-Pack)", "description": "Seamless, whole-home coverage with easy setup and high speeds.", "price": 7800.00, "imageUrl": "https://placehold.co/600x400/06b6d4/FFF?text=Mesh"},
    {"id": 17, "name": "Action Camera 4K", "description": "Rugged, submersible camera for capturing extreme sports and travel.", "price": 12500.00, "imageUrl": "https://placehold.co/600x400/fbbf24/FFF?text=Action+Cam"},
    {"id": 18, "name": "Wireless Charging Stand", "description": "Fast charge your phone and watch simultaneously with a sleek design.", "price": 1650.00, "imageUrl": "https://placehold.co/600x400/a855f7/FFF?text=Charger"},
    {"id": 19, "name": "VR Headset Entry Level", "description": "Affordable entry into virtual reality gaming and immersive experiences.", "price": 9999.00, "imageUrl": "https://placehold.co/600x400/22c55e/FFF?text=VR+Set"},
    {"id": 20, "name": "Smart Scale w/ BMI", "description": "Tracks weight, BMI, and body fat percentage via companion app.", "price": 1550.00, "imageUrl": "https://placehold.co/600x400/29323c/FFF?text=Scale"},
    {"id": 21, "name": "Portable Power Bank 20K mAh", "description": "High-capacity power bank with dual fast-charging ports for all-day power.", "price": 2850.00, "imageUrl": "https://placehold.co/600x400/10b981/FFF?text=Power+Bank"},
    {"id": 22, "name": "External Blu-ray Drive", "description": "USB 3.0 compatible drive for playing and burning Blu-ray discs.", "price": 1950.00, "imageUrl": "https://placehold.co/600x400/3b82f6/FFF?text=Blu-ray+Drive"},
    {"id": 23, "name": "LED Desk Lamp w/ Wireless Charge", "description": "Adjustable arm lamp with multiple color modes and integrated wireless charging.", "price": 2400.00, "imageUrl": "https://placehold.co/600x400/f59e0b/FFF?text=Desk+Lamp"},
    {"id": 24, "name": "Travel Laptop Backpack", "description": "Water-resistant, anti-theft design with separate compartments for 15-inch laptops.", "price": 1700.00, "imageUrl": "https://placehold.co/600x400/ef4444/FFF?text=Backpack"},
    {"id": 25, "name": "Video Doorbell Pro", "description": "See, hear, and speak to visitors from anywhere using your smartphone.", "price": 4900.00, "imageUrl": "https://placehold.co/600x400/8b5cf6/FFF?text=Doorbell"},
    {"id": 26, "name": "Mini Projector 1080p", "description": "Pocket-sized projector for home theater and presentations.", "price": 5800.00, "imageUrl": "https://placehold.co/600x400/06b6d4/FFF?text=Projector"},
    {"id": 27, "name": "Fitness Tracker Watch", "description": "Monitors heart rate, sleep, and steps with a long-lasting battery.", "price": 2900.00, "imageUrl": "https://placehold.co/600x400/fbbf24/FFF?text=Fitness+Watch"},
    {"id": 28, "name": "Smart Coffee Brewer", "description": "Program your morning brew time and strength from your mobile app.", "price": 3950.00, "imageUrl": "https://placehold.co/600x400/a855f7/FFF?text=Coffee+Brewer"},
    {"id": 29, "name": "4TB External Hard Drive", "description": "High-capacity storage for desktop archival and backup needs.", "price": 3100.00, "imageUrl": "https://placehold.co/600x400/22c55e/FFF?text=External+HDD"},
    {"id": 30, "name": "Noise Isolating Headphones", "description": "Over-ear headphones designed for studio-quality audio and comfort.", "price": 4700.00, "imageUrl": "https://placehold.co/600x400/29323c/FFF?text=Headphones"}
]';

$products=json_decode($json_data, true);

$products_per_page=6;
$total_products=count($products);
$total_pages=ceil($total_products / $products_per_page);

$current_page=isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($current_page < 1) $current_page=1;
if ($current_page > $total_pages) $current_page=$total_pages;

$offset=($current_page - 1) * $products_per_page;

$current_products=array_slice($products, $offset, $products_per_page);
?>

<div class="max-w-7xl mx-auto">
    <h1 class="text-4xl font-extrabold text-gray-900 mb-10 text-center">Featured Product Catalog</h1>
    <div id="product-grid" class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
        
        <?php
        if (empty($current_products)) {
            echo "<p class='col-span-full text-center text-gray-500 text-lg'>No products found for this page.</p>";
        }
        
        foreach ($current_products as $product) {
            $formatted_price=number_format($product['price'], 2);

            $name=htmlspecialchars($product['name']);
            $description=htmlspecialchars($product['description']);
            $imageUrl=htmlspecialchars($product['imageUrl']);
            
            echo '<div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">';
            echo '    <img src="' . $imageUrl . '" alt="' . $name . '" class="w-full h-48 object-cover">';
            echo '    <div class="p-6 flex flex-col flex-grow">';
            echo '        <h3 class="text-xl font-bold text-gray-900 mb-2">' . $name . '</h3>';
            echo '        <p class="text-gray-700 text-sm mb-4 flex-grow">' . $description . '</p>';
            echo '        <div class="text-lg font-semibold text-indigo-600 mt-auto">';
            echo '            &#8369; ' . $formatted_price;
            echo '        </div>';
            echo '        <button class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 font-semibold">Add to Cart</button>';
            echo '    </div>';
            echo '</div>';
        }
        ?>

    </div>

    <div class="flex justify-center items-center space-x-2 mt-10">

        <?php if ($current_page > 1): ?>
            <a href="?page=<?php echo $current_page - 1; ?>" class="px-4 py-2 text-sm font-medium text-indigo-600 border border-indigo-600 rounded-lg hover:bg-indigo-50">
                &larr; Previous
            </a>
        <?php else: ?>
            <span class="px-4 py-2 text-sm font-medium text-gray-400 border border-gray-300 rounded-lg cursor-not-allowed">
                &larr; Previous
            </span>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <?php 
                $active_class = ($i == $current_page)
                    ? 'bg-indigo-600 text-white shadow-md'
                    : 'text-gray-700 hover:bg-indigo-100 border border-transparent';
            ?>
            <a href="?page=<?php echo $i; ?>" class="px-4 py-2 text-sm font-medium rounded-lg <?php echo $active_class; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($current_page < $total_pages): ?>
            <a href="?page=<?php echo $current_page + 1; ?>" class="px-4 py-2 text-sm font-medium text-indigo-600 border border-indigo-600 rounded-lg hover:bg-indigo-50">
                Next &rarr;
            </a>
        <?php else: ?>
            <span class="px-4 py-2 text-sm font-medium text-gray-400 border border-gray-300 rounded-lg cursor-not-allowed">
                Next &rarr;
            </span>
        <?php endif; ?>
    </div>
</div>

</body>
</html>