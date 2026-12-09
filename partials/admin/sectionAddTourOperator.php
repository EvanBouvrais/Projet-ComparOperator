<h2 class="text-xl mb-6">Ajouter un TourOperator</h2>

<form action="<?= htmlspecialchars($adminUrl, ENT_QUOTES, 'UTF-8') ?>" method="POST"
class="flex flex-col gap-5 max-w-md">

    <div class="flex flex-col gap-2">

        <label for="name">Nom du TourOperator :</label>
        <input type="text" id="name" name="name" required 
        class="bg-white text-black rounded-lg p-2 border-3 border-sky-500 w-110 h-11">

    </div>

    <div class="flex flex-col gap-2">

        <label for="link">Lien du TourOperator :</label>
        <input type="url" id="link" name="link" required 
        class="bg-white text-black rounded-lg p-2 border-3 border-sky-500 w-110 h-11">

    </div>

    <button type="submit" name="addTourOperator"
    class="bg-sky-600 border-sky-500 hover:bg-sky-700 
    hover:border-sky-600 border-3 rounded-lg p-3 w-110 h-13">

        Ajouter le TourOperator

    </button>

</form>