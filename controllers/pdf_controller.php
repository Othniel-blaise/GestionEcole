
    <?php

    if ($_GET['CODE_ASSOCIATION']) {
        $CODE_ASSOCIATION = htmlspecialchars($_GET['CODE_ASSOCIATION']);
        $infoAssociation = Association::GET_BY_CODE_ASSOCIATION($CODE_ASSOCIATION);
    }
