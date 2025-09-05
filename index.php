<?php
$gameDetails = [
    'id' => 'tower-of-hanoi',
    'title' => 'Tower of Hanoi',
    'description' => 'Move all the disks from one rod to another following specific rules.',
    'image' => './tower-of-hanoi.png',
    'link' => './index.php',
    'technologies' => ['JavaScript', 'HTML5', 'CSS3'],
    'difficulty' => 'Intermediate',
    'rating' => 5,
    'category' => 'puzzle',
    'tags' => ['Logic', 'Strategy'],
    'features' => [
        'Multiple Disk Levels',
        'Step Counter',
        'Responsive Design'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($gameDetails['title']); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($gameDetails['description']); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars(implode(', ', $gameDetails['tags'])); ?>">
    <meta name="author" content="RSK World">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($gameDetails['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($gameDetails['description']); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($gameDetails['image']); ?>">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="twitter:title" content="<?php echo htmlspecialchars($gameDetails['title']); ?>">
    <meta property="twitter:description" content="<?php echo htmlspecialchars($gameDetails['description']); ?>">
    <meta property="twitter:image" content="<?php echo htmlspecialchars($gameDetails['image']); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="favicon.ico">
    
    <!-- CSS -->
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php /*
    Support, licensing, and custom development:
    Email: help@rskworld.in
    Phone/WhatsApp: +91 9330539277
    Website: RSK World
    Business Inquiries: help@rskworld.in
    🤝 Contributing
    */ ?>
    <?php include 'index.html'; ?>
    
    <!-- Game Metadata for JavaScript -->
    <script>
        const gameConfig = <?php echo json_encode($gameDetails); ?>;
        console.log('Game loaded:', gameConfig);
        
        // You can access game configuration in JavaScript like this:
        // console.log('Game title:', gameConfig.title);
        // console.log('Difficulty:', gameConfig.difficulty);
    </script>
    
    <!-- JavaScript is included via index.html -->
    
    <!-- Google Analytics (optional) -->
    <!--
    <script async src="https://www.googletagmanager.com/gtag/js?id=YOUR-GA-ID"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'YOUR-GA-ID');
    </script>
    -->
</body>
</html>
