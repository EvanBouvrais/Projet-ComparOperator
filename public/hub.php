<?php
require_once __DIR__ . '/../utils/autoloader.php';
require_once __DIR__ . '/../utils/db_connect.php';

$manager = new Manager($db);
$destinations = $manager->getDestinationsForHub();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../styles/output.css" rel="stylesheet">
    <style>@import url('https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@300;400;500;600;700&display=swap');</style>
    <title>ComparOperator</title>
    <link rel="icon" type="image/png" href="../assets/images/ComparOperator-icon.png">
</head>

<body class="font-['Anton'] bg-[url('../assets/backgrounds/ciel.png')] bg-cover bg-center bg-no-repeat bg-fixed min-h-screen">

    <main class="bg-[#f5f5f5] m-4 md:m-10 xl:m-25 rounded-[35px] border-15 border-[#EDE9E9]/40 bg-clip-padding">

        <header>

            <nav class="flex flex-wrap items-center justify-between gap-5 p-6 border-b border-gray-300">

                <a href="hub.php">
                    <img src="../assets/images/Logo.png" alt="Logo" class="w-50">
                </a>

                <input type="text" id="search-bar" placeholder="Recherchez votre destination..." autocomplete="off"
                class="bg-white w-100 max-w-full h-10 shadow-[0_0_24px_rgba(0,0,0,0.15)] rounded-2xl text-center font-['Inter'] text-sm">

                <div class="flex gap-5 font-['Inter'] text-sm">

                    <a href="hub.php" class="hover:text-gray-500">Accueil</a>

                    <a href="#destinations" class="hover:text-gray-500">Destinations</a>

                    <a href="#a-propos" class="hover:text-gray-500">À propos</a>

                </div>

            </nav>

        </header>

        <div class="m-6 p-4" id="destinations">

            <h1 class="text-4xl">
                VOTRE PROCHAIN VOYAGE COMMENCE ICI.
            </h1>

            <p class="font-['Inter'] text-gray-500 mt-3">
                Comparez les offres et trouvez votre destination idéale.
            </p>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-[3fr_2fr] gap-4 m-6 p-4">

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

                <?php foreach ($destinations as $destination): ?>
                    <a href="operateur.php?location=<?= rawurlencode($destination->getLocation()) ?>"
                    class="destination-card flex flex-col cursor-pointer"
                    data-lat="<?= htmlspecialchars((string) $destination->getLatitude(), ENT_QUOTES, 'UTF-8') ?>"
                    data-lon="<?= htmlspecialchars((string) $destination->getLongitude(), ENT_QUOTES, 'UTF-8') ?>">
                        <?php if ($destination->getImageData() !== null && $destination->getImageMimeType() !== null): ?>
                            <img
                                src="data:<?= htmlspecialchars($destination->getImageMimeType(), ENT_QUOTES, 'UTF-8') ?>;base64,<?= base64_encode($destination->getImageData()) ?>"
                                alt="<?= htmlspecialchars($destination->getLocation(), ENT_QUOTES, 'UTF-8') ?>"
                                class="rounded-xl h-40 w-full object-cover hover:scale-105 transition duration-300">
                        <?php else: ?>
                            <div class="bg-gray-200 rounded-xl h-40 p-4"></div>
                        <?php endif; ?>
                        <h2 class="text-center text-3xl mt-2">
                            <?= htmlspecialchars(mb_strtoupper($destination->getLocation(), 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>
                        </h2>
                    </a>
                <?php endforeach; ?>

            </div>

            <div class="rounded-xl h-full overflow-hidden">

                <iframe
                    id="map"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=130%2C-5%2C145%2C60&layer=mapnik"
                    class="w-full h-full"
                    loading="lazy"
                    title="Carte des destinations">
                </iframe>

            </div>

        </div>

        <footer id="a-propos" class="bg-[#E8E8E8] rounded-b-[20px] p-10 mt-10">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <div class="flex flex-col gap-4 ">


                    <p class="font-['Inter'] text-sm text-gray-600">
                        Votre prochain voyage au meilleur prix.
                        Découvrez le monde et comparez les offres de nos tour-opérateurs.
                    </p>

                </div>

                <div class="flex flex-col gap-3">

                    <h2 class="text-2xl">NAVIGATION</h2>

                    <a href="hub.php" class="font-['Inter'] text-sm hover:underline">Accueil</a>

                    <a href="#destinations" class="font-['Inter'] text-sm hover:underline">Destinations</a>

                    <a href="operateur.php" class="font-['Inter'] text-sm hover:underline">Tour-opérateurs</a>

                </div>

                <div class="flex flex-col gap-3">

                    <h2 class="text-2xl">À PROPOS</h2>

                    <p class="font-['Inter'] text-sm text-gray-600">
                        DESTINÉTION est un comparateur de voyages qui vous aide à trouver les meilleures offres pour votre prochaine aventure.
                    </p>

                </div>

            </div>

            <div class="border-t border-gray-300 mt-8 pt-5">

                <p class="font-['Inter'] text-sm text-gray-500 text-center">
                    © 2026 DESTINÉTION - Tous droits réservés.
                </p>

            </div>

        </footer>

    </main>

<script src="../scripts/hub.js"></script>
<script src="../scripts/OpenStreetMap.js"></script>
</body>
</html>