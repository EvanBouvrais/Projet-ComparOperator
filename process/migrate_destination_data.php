<?php

require_once __DIR__ . '/../utils/db_connect.php';

$columns = $db->query('SHOW COLUMNS FROM destination')->fetchAll(PDO::FETCH_COLUMN);
$requiredColumns = [
    'image_data' => 'LONGBLOB NULL',
    'image_mime_type' => 'VARCHAR(100) NULL',
    'latitude' => 'DECIMAL(10,7) NULL',
    'longitude' => 'DECIMAL(10,7) NULL'
];

foreach ($requiredColumns as $column => $definition) {
    if (!in_array($column, $columns, true)) {
        $db->exec("ALTER TABLE destination ADD COLUMN {$column} {$definition}");
    }
}

$destinations = [
    'Rome' => [
        'latitude' => 41.9028,
        'longitude' => 12.4964,
        'image' => 'italie.png'
    ],
    'Londres' => [
        'latitude' => 51.5072,
        'longitude' => -0.1276,
        'image' => 'USA.png'
    ],
    'Monaco' => [
        'latitude' => 43.7384,
        'longitude' => 7.4246,
        'image' => 'grece.png'
    ],
    'Tunis' => [
        'latitude' => 36.8065,
        'longitude' => 10.1815,
        'image' => 'maroc.png'
    ]
];

$findDestination = $db->prepare('SELECT id FROM destination WHERE location = :location');
$updateDestination = $db->prepare(
    'UPDATE destination
    SET latitude = :latitude,
        longitude = :longitude,
        image_data = :image_data,
        image_mime_type = :image_mime_type
    WHERE location = :location'
);
$migrationData = [];

foreach ($destinations as $location => $destination) {
    $imagePath = __DIR__ . '/../assets/images/' . $destination['image'];
    $imageData = file_get_contents($imagePath);

    if ($imageData === false) {
        throw new RuntimeException("Impossible de lire l'image : {$imagePath}");
    }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $imageMimeType = $fileInfo->file($imagePath);

    if ($imageMimeType === false || strpos($imageMimeType, 'image/') !== 0) {
        throw new RuntimeException("Le fichier n'est pas une image valide : {$imagePath}");
    }

    $findDestination->execute(['location' => $location]);
    $destinationIds = $findDestination->fetchAll(PDO::FETCH_COLUMN);

    if ($destinationIds === []) {
        throw new RuntimeException("Destination absente de la base : {$location}");
    }

    $migrationData[] = [
        'location' => $location,
        'latitude' => $destination['latitude'],
        'longitude' => $destination['longitude'],
        'image_data' => $imageData,
        'image_mime_type' => $imageMimeType
    ];
}

$db->beginTransaction();

foreach ($migrationData as $destination) {
    $updateDestination->bindValue(':latitude', (string) $destination['latitude'], PDO::PARAM_STR);
    $updateDestination->bindValue(':longitude', (string) $destination['longitude'], PDO::PARAM_STR);
    $updateDestination->bindValue(':image_data', $destination['image_data'], PDO::PARAM_LOB);
    $updateDestination->bindValue(':image_mime_type', $destination['image_mime_type']);
    $updateDestination->bindValue(':location', $destination['location']);
    $updateDestination->execute();
}

$db->commit();

echo "Images et coordonnées des destinations existantes mises à jour." . PHP_EOL;

