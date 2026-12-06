
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php

        $categories = ["Laptops", "Phones", "Accessories", "Audio"];

        echo implode(",", $categories) . "<br>";


        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];

        echo $product["name"];

        foreach ($product as $productKey => $productValue) {
            echo "{$productKey}: {$productValue}<br>";
        }


        // Exercise 3: Create product catalogue

        $products = [
            ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
            ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
            ["id" => 103, "name" => "Laptop", "category" => "Electronics", "price" => 65000, "stock" => 5],
            ["id" => 104, "name" => "Headphones", "category" => "Audio", "price" => 1500, "stock" => 10],
            ["id" => 105, "name" => "Keyboard", "category" => "Accessories", "price" => 1200, "stock" => 15]
        ];

        print_r($products[0]);


        // Exercise 4: Display products using foreach

        foreach ($products as $product) {

        echo "Name: " . $product["name"] . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "Price: " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br>";

    
        }
             // Exercise 5: Filter products with price greater than 500

        $filterProduct = array_filter($products, function($product) {
            return $product["price"] > 500;
        });

        echo "<h2>Products with Price Greater Than 500</h2>";

        foreach ($filterProduct as $product) {
            echo "Name: " . $product["name"] . "<br>";
            echo "Price: " . $product["price"] . "<br>";
        
        }

            // Exercise 6: Filter products with stock below 10

        $lowStock = array_filter($products, function($product) {
            return $product["stock"] < 10;
        });

        echo "<h2>Products with Stock Below 10</h2>";

        foreach ($lowStock as $product) {
            echo "Name: " . $product["name"] . "<br>";
            echo "Stock: " . $product["stock"] . "<br>";
        
        }

        //Exercise 10:
        $array_reduce


    ?>

</body>
</html>
