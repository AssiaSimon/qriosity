    <div class="container-fluid px-5 py-5">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php if(isset($titre)) {echo $titre; }?></h1>
        </div>
        <br \>

        <div class="col-xl-6 col-md-6 mb-4 shadow p-4 bg-white rounded">
            <p class="text-gray-800">Session ouverte ! </p>
            <p class="text-gray-800">Bienvenue 
                <b class="text-info">
                <?php
                    $session=session();
                    echo $session->get('uSer');
                ?> !
                </b>
            </p>
        </div>
