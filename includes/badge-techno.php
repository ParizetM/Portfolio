<a href="index.php?page=projets&techno=<?= $nom_techno ?>"
    class="puce liquid-btn flex justify-center items-center gap-1 w-fit"
    <?= !empty($isActive) ? 'aria-current="true"' : '' ?> title="Afficher les projets utilisant <?= $nom_techno ?>">
<img src="assets/icons/technos/<?= $nom_techno ?>.svg" alt="" class="w-6 h-6">
<?= $nom_techno ?>
</a>
