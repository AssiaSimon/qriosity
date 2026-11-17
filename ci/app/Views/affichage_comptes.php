<div class="container-fluid px-5 py-5">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?php echo $titre; ?></h1>
    </div>
    <br \>

    <!-- Content -->
    <div class="row justify-content-center shadow p-4 bg-white rounded">
        <div class="col-xl-3 col-md-6 mb-4">
            <h5 class="font-weight-bold text-info">Nombres de comptes : <?php echo esc($nombre->nombre); ?></h5>
            <br \>
            <ul>
<?php
if (! empty($logins) && is_array($logins))
{
    foreach ($logins as $pseudos)
    {
        echo '<li>' . esc($pseudos["com_pseudo"]) . '</li>';
    }
}
else {
    echo("<h3>Aucun compte pour le moment</h3>");
}
?>
            </ul>
        </div>
    </div>
</div>