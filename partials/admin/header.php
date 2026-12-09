<?php
    /** @var string $logoutUrl */
?>

<div class="flex justify-between items-center">

    <h1 class="text-2xl">Bienvenu sur la page admin</h1>

    <a href="<?= htmlspecialchars($logoutUrl, ENT_QUOTES, 'UTF-8') ?>"
    class="flex justify-center items-center bg-sky-600 border-3 border-sky-500
    hover:bg-sky-700 hover:border-sky-600 h-10 m-5 w-40 rounded-[10px]">

        Déconnexion

    </a>

</div>

<nav class="mt-10 flex items-center">

    <p>Ce que vous souhaitez modifier :</p>

    <button id="buttonAddTourOperator" data-target="sectionAddTourOperator"
    class="bg-sky-600 h-10 m-5 w-40 border-3 border-sky-500 hover:bg-sky-700 hover:border-sky-600 rounded-[10px]">

        Add TourOperator

    </button>

    <button id="ButtonAddDestination" data-target="sectionAddDestination"
    class="bg-sky-600 h-10 m-5 w-40 border-3 border-sky-500 hover:bg-sky-700 hover:border-sky-600 rounded-[10px]">

        Add destination

    </button>

    <button id="ButtonToPremium" data-target="sectionToPremium"
    class="bg-sky-600 h-10 m-5 w-40 border-3 border-sky-500 hover:bg-sky-700 hover:border-sky-600 rounded-[10px]">
        
        To Premium

    </button>

</nav>