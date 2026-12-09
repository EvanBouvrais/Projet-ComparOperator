<?php
/** @var array $operators */
?>

<h2 class="text-xl mb-6">Ajouter une destination</h2>

<?php if ($destinationError !== ''): ?>
    <p class="text-red-400 mb-4"><?= htmlspecialchars($destinationError, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form action="<?= htmlspecialchars($adminUrl, ENT_QUOTES, 'UTF-8') ?>" method="POST" enctype="multipart/form-data"
class="flex flex-col gap-5 w-full">

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 w-full">

        <div class="flex flex-col gap-2">

            <label for="location">Destination :</label>
            <input type="text" id="location" name="location" required
            class="bg-white text-black rounded-lg p-2 border-3 border-sky-500 w-full h-11">

        </div>

        <div class="flex flex-col gap-2">

            <label for="latitude">Latitude :</label>
            <input type="number" id="latitude" name="latitude" min="-90" max="90" step="any" required
            class="bg-white text-black rounded-lg p-2 border-3 border-sky-500 w-full h-11">

        </div>

        <div class="flex flex-col gap-2">

            <label for="longitude">Longitude :</label>
            <input type="number" id="longitude" name="longitude" min="-180" max="180" step="any" required
            class="bg-white text-black rounded-lg p-2 border-3 border-sky-500 w-full h-11">

        </div>

        <div class="flex flex-col gap-2">

            <label for="image">Image :</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif" required
            class="bg-white text-black rounded-lg p-2 border-3 border-sky-500 w-full h-11">

        </div>

        <div class="flex flex-col gap-2">

            <label for="price">Prix :</label>
            <input type="number" id="price" name="price" min="0" step="0.01" required
            class="bg-white text-black rounded-lg p-2 border-3 border-sky-500 w-full h-11">

        </div>

        <div class="flex flex-col gap-2">

            <label for="tour_operator_id">TourOperator :</label>
            <select id="tour_operator_id" name="tour_operator_id" required
            class="bg-white text-black rounded-lg p-2 border-3 border-sky-500 w-full h-11">

                <option value="">Choisir un TourOperator</option>

                <?php foreach ($operators as $operator): ?>

                    <option value="<?= $operator->getId() ?>">
                        <?= htmlspecialchars($operator->getName()) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>
    </div>

    <button type="submit" name="addDestination"
    class="bg-sky-600 border-sky-500 hover:bg-sky-700
    hover:border-sky-600 border-3 rounded-lg p-3 w-full h-13">

        Ajouter la destination

    </button>

</form>