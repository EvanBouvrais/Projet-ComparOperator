<?php

    $destinationError = '';

    if (isset($_POST['addDestination'])) {

        $image = $_FILES['image'] ?? null;
        $maxImageSize = 5 * 1024 * 1024;
        $allowedImageTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $latitude = $_POST['latitude'] ?? '';
        $longitude = $_POST['longitude'] ?? '';

        if (
            !is_numeric($latitude) || (float) $latitude < -90 || (float) $latitude > 90
            || !is_numeric($longitude) || (float) $longitude < -180 || (float) $longitude > 180
        ) {
            $destinationError = 'Veuillez saisir une latitude et une longitude valides.';
        } elseif ($image === null || $image['error'] !== UPLOAD_ERR_OK) {
            $destinationError = 'Veuillez sélectionner une image valide.';
        } elseif ($image['size'] > $maxImageSize) {
            $destinationError = 'L’image ne doit pas dépasser 5 Mo.';
        } else {
            $fileInfo = new finfo(FILEINFO_MIME_TYPE);
            $imageMimeType = $fileInfo->file($image['tmp_name']);
            $imageDimensions = getimagesize($image['tmp_name']);

            if (!in_array($imageMimeType, $allowedImageTypes, true) || $imageDimensions === false) {
                $destinationError = 'Le format de l’image doit être JPEG, PNG, WebP ou GIF.';
            } else {
                $imageData = file_get_contents($image['tmp_name']);

                if ($imageData === false) {
                    $destinationError = 'L’image n’a pas pu être lue.';
                } else {
                    $destination = new Destination([
                        'id' => 0,
                        'location' => trim($_POST['location']),
                        'price' => (int) $_POST['price'],
                        'tour_operator_id' => (int) $_POST['tour_operator_id'],
                        'image_data' => $imageData,
                        'image_mime_type' => $imageMimeType,
                        'latitude' => (float) $latitude,
                        'longitude' => (float) $longitude
                    ]);

                    $manager->createDestination($destination);
                }
            }
        }

    }

?>