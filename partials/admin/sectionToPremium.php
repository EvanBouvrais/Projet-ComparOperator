<?php
/** @var array $operators */
?>

<h2 class="text-xl mb-6">Passer un TourOperator en Premium</h2>

<form action="<?= htmlspecialchars($adminUrl, ENT_QUOTES, 'UTF-8') ?>" method="POST"
class="flex flex-col gap-5 max-w-md">

    <div class="flex flex-col gap-2">

        <label for="operatorPremium">Choisir un TourOperator :</label>

        <select id="operatorPremium" name="operatorId" required
        class="bg-white text-black rounded-lg p-2 border-3 border-sky-500 w-110 h-11">

            <option value="">Choisir un TourOperator</option>

            <?php foreach ($operators as $operator): ?>

                <option value="<?= $operator->getId() ?>">
                    <?= htmlspecialchars($operator->getName()) ?>
                </option>

            <?php endforeach; ?>

        </select>

    </div>

    <button type="submit" name="toPremium"
    class="bg-sky-600 border-sky-500 hover:bg-sky-700
    hover:border-sky-600 border-3 rounded-lg p-3 w-110 h-13">

        Passer en Premium

    </button>

</form>