<?php

    class Destination {
        
        ///////////////
        // Variables //
        ///////////////

        private int $id;
        private string $location;
        private int $price;
        private int $tourOperatorId;
        private ?string $imageData;
        private ?string $imageMimeType;
        private ?float $latitude;
        private ?float $longitude;

        ///////////////
        // Construct //
        ///////////////

        public function __construct(array $data) {

            $this->id = (int) $data['id'];
            $this->location = $data['location'];
            $this->price = (int) $data['price'];
            $this->tourOperatorId = (int) ($data['tour_operator_id'] ?? $data['tourOperatorId']);
            $this->imageData = $data['image_data'] ?? null;
            $this->imageMimeType = $data['image_mime_type'] ?? null;
            $this->latitude = isset($data['latitude']) ? (float) $data['latitude'] : null;
            $this->longitude = isset($data['longitude']) ? (float) $data['longitude'] : null;
            
        }

        /////////////////////////
        // Getters and Setters //
        /////////////////////////
    
        public function getId(): int {

            return $this->id;

        }

        public function getLocation(): string {

            return $this->location;

        }

        public function getPrice(): int {

            return $this->price;

        }

        public function getTourOperatorId(): int {

            return $this->tourOperatorId;

        }

        public function getImageData(): ?string {

            return $this->imageData;

        }

        public function getImageMimeType(): ?string {

            return $this->imageMimeType;

        }

        public function getLatitude(): ?float {

            return $this->latitude;

        }

        public function getLongitude(): ?float {

            return $this->longitude;

        }

    }

?>